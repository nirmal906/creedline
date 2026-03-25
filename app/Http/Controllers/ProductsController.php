<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Cache;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Validator;
    use Maatwebsite\Excel\Facades\Excel;
    use Illuminate\Support\Facades\Log;
    use ZipArchive;
    class ProductsController extends Controller{
        public function index(Request $request){
            $locale       = app()->getLocale();
            $categoryData = DB::table('category')
                ->where('status', 1)
                ->select('id', DB::raw("COALESCE(category_{$locale}, category_en) as category"))
                ->get();
            $subCategoryData = DB::table('subCategory')
                ->where('status', 1)
                ->select('id', DB::raw("COALESCE(subCategory_{$locale}, subCategory_en) as subCategory"))
                ->get();
            return view('admin.products.products', compact('categoryData', 'subCategoryData'));
        }
    
        # SEARCH
        public function search(Request $request){
            $query    = $request->input('query');
            $locale   = app()->getLocale();
            $products = DB::table('products')
                ->leftJoin('category', 'products.category', '=', 'category.id')
                ->leftJoin('subCategory', 'products.subCategory', '=', 'subCategory.id')
                ->select(
                    'products.id',
                    'products.slug as product_slug',
                    DB::raw("COALESCE(products.products_{$locale}, products.products_en) as product_name"),
                    DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                    'products.price',
                    'products.image',
                    // Category fields
                    'category.id as category_id',
                    'category.slug as category_slug',
                    DB::raw("COALESCE(category.category_{$locale}, category.category_en) as category_name"),
                    // Subcategory fields
                    'subCategory.id as subcategory_id',
                    'subCategory.slug as subcategory_slug',
                    DB::raw("COALESCE(subCategory.subCategory_{$locale}, subCategory.subCategory_en) as subcategory_name")
                )
                ->where('products.status', 1)
                ->when($query, function ($queryBuilder) use ($query, $locale){
                    return $queryBuilder->where(function($q) use ($query, $locale) {
                        $q->where("products.products_{$locale}", 'like', '%' . $query . '%')
                        ->orWhere('products.products_en', 'like', '%' . $query . '%')
                        ->orWhere("category.category_{$locale}", 'like', '%' . $query . '%')
                        ->orWhere('category.category_en', 'like', '%' . $query . '%')
                        ->orWhere("subCategory.subCategory_{$locale}", 'like', '%' . $query . '%')
                        ->orWhere('subCategory.subCategory_en', 'like', '%' . $query . '%')
                        ->orWhere('products.sku', 'like', '%' . $query . '%');
                    });
                })
                ->limit(10)
                ->get();
            return response()->json($products);
        }

        # SUBCATEGORY
        public function getSubCategory(Request $request){
            $locale = app()->getLocale();
            $subCategoryData = DB::table('subCategory')
                ->where('status', 1)
                ->where('category', $request->category_id)
                ->select('id', DB::raw("COALESCE(subCategory_{$locale}, subCategory_en) as subCategory"))
                ->get();
            return response()->json($subCategoryData);
        }

        # COLORS AND SIZES
        public function getColorsAndSizes(Request $request){
            $subCategoryId = $request->input('sub_category_id');
            $sizeTypeId = DB::table('subCategory')
                ->where('id', $subCategoryId)
                ->value('size_type_id');
            $sizes = [];
            if($sizeTypeId){
                $sizes = DB::table('sizes')
                    ->where('size_type_id', $sizeTypeId)
                    ->where('status', 1)
                    ->select('id', 'size')
                    ->get();
            }
            $colors = DB::table('colors')
                ->where('status', 1)
                ->select('id', 'color_name_en', 'color_name_ar', 'color_code')
                ->get();
            return response()->json([
                'colors' => $colors,
                'sizes' => $sizes
            ]);
        }

        # DATATABLE
        public function datatable(Request $request){
            try{
                $userId = session('logged_id');
                if($request->ajax()){
                    $locale = app()->getLocale();
                    
                    // Build base query
                    $query = DB::table('products')
                        ->select('id',
                            DB::raw("COALESCE(products_{$locale}, products_en) as products"),
                            'sku',
                            'image',
                            'subCategory',
                            'description_en',
                            'description_ar',
                            'actualPrice',
                            'price',
                            'discount',
                            'quantity',
                            'ratings',
                            'product_images',
                            'weight',
                            'length',
                            'breadth',
                            'height'
                        )
                        ->where('status', 1);
                    
                    if($userId != 1){
                        $query->where('created_by', $userId);
                    }
                    
                    $query->orderBy('id', 'desc');
                    
                    return DataTables::of($query)
                        ->addIndexColumn()
                        ->editColumn('image', function ($row){
                            if($row->image){
                                return '<img src="' . asset('images/products/' . $row->image) . '" class="w-10 h-10 rounded-full object-cover" />';
                            }
                            return null;
                        })
                        ->addColumn('sku', function($row){
                            return $row->sku ?? '<span class="text-gray-400">-</span>';
                        })
                        ->addColumn('action', function($row){
                            return '
                                <div class="relative">
                                    <button class="text-gray-700 focus:outline-none action-btn" id="action-' . $row->id . '">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                        </svg>
                                    </button>
                                    <div id="actions-' . $row->id . '" class="action-dropdown hidden">
                                        <a href="javascript:void(0);" class="edit-item flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-blue-100" data-id="' . $row->id . '">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                            </svg> ' . __('messages.edit') . '
                                        </a>
                                        <a href="javascript:void(0);" class="delete-item flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-blue-100" data-id="' . $row->id . '">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6" />
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m5 0V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" />
                                                <line x1="10" y1="11" x2="10" y2="17" />
                                                <line x1="14" y1="11" x2="14" y2="17" />
                                            </svg> ' . __('messages.delete') . '
                                        </a>
                                    </div>
                                </div>
                            ';
                        })
                        // CRITICAL FIX: Custom filter for search
                        ->filterColumn('products', function($query, $keyword) use ($locale) {
                            $query->whereRaw("LOWER(COALESCE(products_{$locale}, products_en)) LIKE ?", ["%{$keyword}%"]);
                        })
                        ->filterColumn('sku', function($query, $keyword) {
                            $query->where('sku', 'like', "%{$keyword}%");
                        })
                        ->rawColumns(['image', 'sku', 'action'])
                        ->make(true);
                }
                abort(403, 'Unauthorized');
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'error' => $e->getMessage()  // Add error for debugging
                ], 500);
            }
        }

        # ADD/UPDATE
        public function save(Request $request){
            try{
                $locale = app()->getLocale();
                $userId = session('logged_id');
                
                // Check total active products
                $totalProducts = DB::table('products')->where('status', 1)->count();
                if($totalProducts >= 200 && !$request->filled('id')){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar'
                            ? 'تم الوصول إلى الحد الأقصى للمنتجات وهو 200 منتج. يرجى التواصل مع المسؤول.'
                            : 'Maximum product limit of 200 reached. Please contact the admin.'
                    ], 422);
                }
                
                // Validation rules
                $rules = [
                    'id' => 'nullable|integer|exists:products,id',
                    'sku' => [
                        'required',
                        'string',
                        'max:100',
                        'regex:/^[A-Z0-9\-]+$/',
                        function($attribute, $value, $fail) use ($request, $locale){
                            $query = DB::table('products')->where('sku', $value);
                            if($request->filled('id')){
                                $query->where('id', '!=', $request->id);
                            }
                            if($query->exists()){
                                $message = $locale === 'ar'
                                    ? 'رمز SKU موجود بالفعل. الرجاء اختيار رمز مختلف.'
                                    : 'SKU already exists. Please choose a different SKU.';
                                $fail($message);
                            }
                        },
                    ],
                    'products_en' => [
                        'required',
                        'string',
                        'max:255',
                        function($attribute, $value, $fail) use ($request, $locale){
                            $name = $value ?? $request->products_ar ?? 'product-' . time();
                            $shortName = implode(' ', array_slice(explode(' ', $name), 0, 3));
                            $baseSlug = Str::slug(Str::limit($shortName, 50));
                            $query = DB::table('products')->where('slug', $baseSlug);
                            if($request->filled('id')){
                                $query->where('id', '!=', $request->id);
                            }
                            if($query->exists()){
                                $message = $locale === 'ar'
                                    ? 'اسم المنتج بالإنجليزية ينتج عنه رابط غير فريد. الرجاء اختيار اسم مختلف.'
                                    : 'The product name in English results in a non-unique slug. Please choose a different name.';
                                $fail($message);
                            }
                        },
                    ],
                    'products_ar' => 'required|string|max:255',
                    'category' => 'required|integer|exists:category,id',
                    'subCategory' => 'required|integer|exists:subCategory,id',
                    'description_en' => 'nullable|string',
                    'description_ar' => 'nullable|string',
                    'quantity' => 'required|integer|min:1',
                    'ratings' => 'required|string|max:255',
                    'price' => 'required|numeric',
                    'discount' => 'nullable|numeric',
                    'actualPrice' => 'required|numeric',
                    'weight' => 'nullable|numeric|min:0',
                    'length' => 'nullable|numeric|min:0',
                    'breadth' => 'nullable|numeric|min:0',
                    'height' => 'nullable|numeric|min:0',
                    'colors' => 'required|array|min:1',
                    'colors.*' => 'integer|exists:colors,id',
                    'color_size_qty' => 'required|array',
                    'primary_variant_image' => 'nullable|integer|exists:colors,id',
                ];
                
                if(!$request->filled('id')){
                    $rules['image'] = 'required|image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048';
                    $rules['product_images'] = 'nullable|array|max:4';
                    $rules['product_images.*'] = 'image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048';
                } else {
                    $rules['image'] = 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048';
                    $rules['product_images'] = 'nullable|array|max:4';
                    $rules['product_images.*'] = 'image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048';
                }
                
                $messages = $locale === 'ar' ? [
                    'sku.required' => 'رمز SKU مطلوب.',
                    'sku.string' => 'رمز SKU يجب أن يكون نصًا.',
                    'sku.max' => 'رمز SKU يجب ألا يتجاوز 100 حرف.',
                    'sku.regex' => 'رمز SKU يجب أن يحتوي فقط على أحرف كبيرة وأرقام وشرطات.',
                    'id.integer' => 'معرف المنتج يجب أن يكون عددًا صحيحًا.',
                    'id.exists' => 'المنتج المحدد غير موجود.',
                    'products_en.required' => 'اسم المنتج بالإنجليزية مطلوب.',
                    'products_en.string' => 'اسم المنتج بالإنجليزية يجب أن يكون نصًا.',
                    'products_en.max' => 'اسم المنتج بالإنجليزية يجب ألا يتجاوز 255 حرفًا.',
                    'products_ar.required' => 'اسم المنتج بالعربية مطلوب.',
                    'products_ar.string' => 'اسم المنتج بالعربية يجب أن يكون نصًا.',
                    'products_ar.max' => 'اسم المنتج بالعربية يجب ألا يتجاوز 255 حرفًا.',
                    'category.required' => 'الفئة مطلوبة.',
                    'category.integer' => 'الفئة يجب أن تكون عددًا صحيحًا.',
                    'category.exists' => 'الفئة المحددة غير موجودة.',
                    'subCategory.required' => 'الفئة الفرعية مطلوبة.',
                    'subCategory.integer' => 'الفئة الفرعية يجب أن تكون عددًا صحيحًا.',
                    'subCategory.exists' => 'الفئة الفرعية المحددة غير موجودة.',
                    'quantity.required' => 'كمية المنتج مطلوبة.',
                    'quantity.integer' => 'كمية المنتج يجب أن تكون عددًا صحيحًا.',
                    'quantity.min' => 'كمية المنتج يجب أن تكون 1 على الأقل.',
                    'price.required' => 'سعر المنتج مطلوب.',
                    'price.numeric' => 'سعر المنتج يجب أن يكون رقمًا.',
                    'discount.numeric' => 'الخصم يجب أن يكون رقمًا.',
                    'actualPrice.required' => 'السعر الفعلي للمنتج مطلوب.',
                    'actualPrice.numeric' => 'السعر الفعلي يجب أن يكون رقمًا.',
                    'weight.numeric' => 'الوزن يجب أن يكون رقمًا.',
                    'weight.min' => 'الوزن يجب أن يكون 0 أو أكثر.',
                    'length.numeric' => 'الطول يجب أن يكون رقمًا.',
                    'length.min' => 'الطول يجب أن يكون 0 أو أكثر.',
                    'breadth.numeric' => 'العرض يجب أن يكون رقمًا.',
                    'breadth.min' => 'العرض يجب أن يكون 0 أو أكثر.',
                    'height.numeric' => 'الارتفاع يجب أن يكون رقمًا.',
                    'height.min' => 'الارتفاع يجب أن يكون 0 أو أكثر.',
                    'colors.required' => 'يجب اختيار لون واحد على الأقل.',
                    'colors.array' => 'الألوان يجب أن تكون مصفوفة.',
                    'colors.min' => 'يجب اختيار لون واحد على الأقل.',
                    'colors.*.integer' => 'معرف اللون يجب أن يكون عددًا صحيحًا.',
                    'colors.*.exists' => 'اللون المحدد غير موجود.',
                    'color_size_qty.required' => 'يجب إدخال الكميات للألوان والمقاسات.',
                    'color_size_qty.array' => 'كميات الألوان والمقاسات يجب أن تكون مصفوفة.',
                    'image.required' => 'الصورة الرئيسية مطلوبة عند إنشاء منتج جديد.',
                    'image.image' => 'الملف المرفوع يجب أن يكون صورة.',
                    'image.mimes' => 'الصورة الرئيسية يجب أن تكون بأحد التنسيقات التالية: JPEG, JPG, PNG, GIF, SVG, WEBP.',
                    'image.max' => 'حجم الصورة الرئيسية يجب ألا يتجاوز 2 ميجابايت.',
                    'product_images.array' => 'صور المنتج يجب أن تكون مصفوفة.',
                    'product_images.max' => 'يمكنك تحميل 4 صور كحد أقصى للمنتج.',
                    'product_images.*.image' => 'جميع الملفات المرفوعة يجب أن تكون صور.',
                    'product_images.*.mimes' => 'صور المنتج يجب أن تكون بأحد التنسيقات التالية: JPEG, JPG, PNG, GIF, SVG, WEBP.',
                    'product_images.*.max' => 'حجم كل صورة يجب ألا يتجاوز 2 ميجابايت.',
                    'ratings.required' => 'التقييم مطلوب.',
                    'ratings.string' => 'التقييم يجب أن يكون نصًا.',
                ] : [
                    'sku.required' => 'SKU is required.',
                    'sku.string' => 'SKU must be text.',
                    'sku.max' => 'SKU must not exceed 100 characters.',
                    'sku.regex' => 'SKU must contain only uppercase letters, numbers, and hyphens.',
                    'id.integer' => 'Product ID must be an integer.',
                    'id.exists' => 'Selected product does not exist.',
                    'products_en.required' => 'Product name in English is required.',
                    'products_en.string' => 'Product name in English must be text.',
                    'products_en.max' => 'Product name in English must not exceed 255 characters.',
                    'products_ar.required' => 'Product name in Arabic is required.',
                    'products_ar.string' => 'Product name in Arabic must be text.',
                    'products_ar.max' => 'Product name in Arabic must not exceed 255 characters.',
                    'category.required' => 'Category is required.',
                    'category.integer' => 'Category must be a number.',
                    'category.exists' => 'Selected category does not exist.',
                    'subCategory.required' => 'Subcategory is required.',
                    'subCategory.integer' => 'Subcategory must be a number.',
                    'subCategory.exists' => 'Selected subcategory does not exist.',
                    'quantity.required' => 'Product quantity is required.',
                    'quantity.integer' => 'Product quantity must be a whole number.',
                    'quantity.min' => 'Product quantity must be at least 1.',
                    'price.required' => 'Product price is required.',
                    'price.numeric' => 'Product price must be a number.',
                    'discount.numeric' => 'Discount must be a number.',
                    'actualPrice.required' => 'Actual product price is required.',
                    'actualPrice.numeric' => 'Actual price must be a number.',
                    'weight.numeric' => 'Weight must be a number.',
                    'weight.min' => 'Weight must be 0 or greater.',
                    'length.numeric' => 'Length must be a number.',
                    'length.min' => 'Length must be 0 or greater.',
                    'breadth.numeric' => 'Breadth must be a number.',
                    'breadth.min' => 'Breadth must be 0 or greater.',
                    'height.numeric' => 'Height must be a number.',
                    'height.min' => 'Height must be 0 or greater.',
                    'colors.required' => 'At least one color must be selected.',
                    'colors.array' => 'Colors must be an array.',
                    'colors.min' => 'At least one color must be selected.',
                    'colors.*.integer' => 'Color ID must be a number.',
                    'colors.*.exists' => 'Selected color does not exist.',
                    'color_size_qty.required' => 'Quantities for colors and sizes are required.',
                    'color_size_qty.array' => 'Color-size quantities must be an array.',
                    'image.required' => 'Main product image is required when creating a new product.',
                    'image.image' => 'The uploaded file must be an image.',
                    'image.mimes' => 'Main product image must be one of the following formats: JPEG, JPG, PNG, GIF, SVG, WEBP.',
                    'image.max' => 'Main product image size must not exceed 2MB.',
                    'product_images.array' => 'Product images must be an array.',
                    'product_images.max' => 'You can upload a maximum of 4 product images.',
                    'product_images.*.image' => 'All uploaded files must be images.',
                    'product_images.*.mimes' => 'Product images must be one of the following formats: JPEG, JPG, PNG, GIF, SVG, WEBP.',
                    'product_images.*.max' => 'Each product image size must not exceed 2MB.',
                    'ratings.required' => 'Rating is required.',
                    'ratings.string' => 'Rating must be text.',
                ];

                $validator = Validator::make($request->all(), $rules, $messages);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'errors' => $validator->errors()
                    ], 422);
                }

                $validated = $validator->validated();
                
                $productSKU = strtoupper(trim($validated['sku']));
                $colorSizeQuantities = $request->input('color_size_qty', []);

                if(empty($validated['colors']) || count($validated['colors']) === 0){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' 
                            ? 'يجب اختيار لون واحد على الأقل مع الكميات والصور.'
                            : 'At least one color must be selected with quantities and images.'
                    ], 422);
                }

                $variantSKUs = $request->input('variant_skus', []);
                foreach($validated['colors'] as $colorId){
                    if(empty($variantSKUs[$colorId])){
                        $colorName = DB::table('colors')->where('id', $colorId)->value('color_name_' . $locale) 
                                ?? DB::table('colors')->where('id', $colorId)->value('color_name_en');
                        return response()->json([
                            'success' => false,
                            'message' => $locale === 'ar'
                                ? "رمز SKU مطلوب للون: {$colorName}"
                                : "Variant SKU required for color: {$colorName}"
                        ], 422);
                    }
                    
                    $variantSKU = strtoupper(trim($variantSKUs[$colorId]));
                    
                    if(!preg_match('/^[A-Z0-9\-]+$/', $variantSKU)){
                        $colorName = DB::table('colors')->where('id', $colorId)->value('color_name_' . $locale) 
                                ?? DB::table('colors')->where('id', $colorId)->value('color_name_en');
                        return response()->json([
                            'success' => false,
                            'message' => $locale === 'ar'
                                ? "رمز SKU للمتغير '{$colorName}' يجب أن يحتوي فقط على أحرف كبيرة وأرقام وشرطات."
                                : "Variant SKU for '{$colorName}' must contain only uppercase letters, numbers, and hyphens."
                        ], 422);
                    }
                }

                $hasValidQuantity = false;
                foreach($validated['colors'] as $colorId){
                    if(isset($colorSizeQuantities[$colorId])){
                        foreach($colorSizeQuantities[$colorId] as $sizeId => $qty){
                            if((int)$qty > 0){
                                $hasValidQuantity = true;
                                break 2;
                            }
                        }
                    }
                }

                if(!$hasValidQuantity){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar'
                            ? 'يجب إدخال كمية واحدة على الأقل للألوان المحددة.'
                            : 'At least one quantity must be entered for selected colors.'
                    ], 422);
                }

                if(!$request->filled('id')){
                    $missingImages = [];
                    foreach($validated['colors'] as $colorId){
                        if(!$request->hasFile("variant_images.{$colorId}")){
                            $colorName = DB::table('colors')->where('id', $colorId)->value('color_name_en');
                            $missingImages[] = $colorName ?? "Color ID {$colorId}";
                        }
                    }
                    if(!empty($missingImages)){
                        return response()->json([
                            'success' => false,
                            'message' => $locale === 'ar'
                                ? 'يجب تحميل صور للألوان التالية: ' . implode(', ', $missingImages)
                                : 'Images required for colors: ' . implode(', ', $missingImages)
                        ], 422);
                    }
                }
                
                $subCategoryCategoryId = DB::table('subCategory')
                    ->where('id', $validated['subCategory'])
                    ->value('category');
                if($subCategoryCategoryId != $validated['category']){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' 
                            ? 'الفئة الفرعية لا تتطابق مع الفئة المحددة.'
                            : 'Subcategory does not match the selected category.'
                    ], 422);
                }
                
                $totalQuantity = 0;
                $validSizes    = [];
                $sizeTypeId    = DB::table('subCategory')
                    ->where('id', $validated['subCategory'])
                    ->value('size_type_id');
                $validSizeIds  = DB::table('sizes')
                    ->where('size_type_id', $sizeTypeId)
                    ->where('status', 1)
                    ->pluck('id')
                    ->toArray();
                
                foreach($colorSizeQuantities as $colorId => $sizes){
                    if(!in_array($colorId, $validated['colors'])) continue;
                    foreach($sizes as $sizeId => $qty){
                        $qty = (int)$qty;
                        if(!in_array($sizeId, $validSizeIds)){
                            return response()->json([
                                'success' => false,
                                'message' => $locale === 'ar'
                                    ? "المقاس المحدد غير صالح للفئة الفرعية المختارة."
                                    : "Invalid size for the selected subcategory."
                            ], 422);
                        }
                        if($qty > 0){
                            $totalQuantity += $qty;
                            $validSizes[]   = [
                                'color_id' => $colorId,
                                'size_id'  => $sizeId,
                                'quantity' => $qty
                            ];
                        }
                    }
                }
                
                if($totalQuantity != $validated['quantity']){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar'
                            ? "الكمية الإجمالية ({$validated['quantity']}) لا تتطابق مع مجموع الكميات المدخلة ($totalQuantity)."
                            : "Total quantity ({$validated['quantity']}) does not match sum of entered quantities ($totalQuantity)."
                    ], 422);
                }
                
                if(empty($validSizes)){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar'
                            ? 'يجب إدخال كمية واحدة على الأقل للون والمقاس.'
                            : 'At least one quantity must be entered for color and size.'
                    ], 422);
                }
                
                // Process variant images
                $colorVariantImages = [];
                foreach($validated['colors'] as $colorId){
                    $variantImages = [];
                    
                    if($request->filled('id')){
                        $existingVariant = DB::table('product_variants')
                            ->where('parent_product_id', $request->id)
                            ->where('color_id', $colorId)
                            ->first();
                        
                        if($existingVariant){
                            if($existingVariant->variant_image){
                                $variantImages[] = $existingVariant->variant_image;
                            }
                            if($existingVariant->variant_images){
                                $existingImages = json_decode($existingVariant->variant_images, true);
                                if(is_array($existingImages)){
                                    $variantImages = array_merge($variantImages, $existingImages);
                                }
                            }
                        }
                    }
                    
                    if($request->hasFile("variant_images.{$colorId}")){
                        $files = $request->file("variant_images.{$colorId}");
                        
                        if(count($variantImages) + count($files) > 4){
                            return response()->json([
                                'success' => false,
                                'message' => $locale === 'ar'
                                    ? "الحد الأقصى 4 صور لكل لون. اللون رقم {$colorId} لديه " . count($variantImages) . " صور موجودة."
                                    : "Maximum 4 images per color. Color {$colorId} already has " . count($variantImages) . " images."
                            ], 422);
                        }
                        
                        foreach($files as $file){
                            $filename    = uniqid() . '-color' . $colorId . '.' . $file->getClientOriginalExtension();
                            $destination = public_path('images/variants');
                            File::ensureDirectoryExists($destination);
                            $file->move($destination, $filename);
                            $variantImages[] = $filename;
                        }
                    }
                    
                    $colorVariantImages[$colorId] = $variantImages;
                }
                
                // Handle main product image
                $imagePath = null;
                if($request->hasFile('image')){
                    $file      = $request->file('image');
                    $filename  = uniqid() . '-' . Str::slug($validated['products_en']) . '.' . $file->getClientOriginalExtension();
                    $destination = public_path('images/products');
                    File::ensureDirectoryExists($destination);
                    $file->move($destination, $filename);
                    $imagePath = $filename;
                }
                
                // Handle multiple product images
                $productImages = [];
                if($request->filled('id')){
                    $existingProduct = DB::table('products')->where('id', $request->id)->first();
                    if($existingProduct && $existingProduct->product_images){
                        $existingImages = json_decode($existingProduct->product_images, true);
                        if(is_array($existingImages)){
                            $productImages = $existingImages;
                        }
                    }
                }
                
                if($request->hasFile('product_images')){
                    $newFiles = $request->file('product_images');
                    if(count($productImages) + count($newFiles) > 4){
                        return response()->json([
                            'success' => false,
                            'message' => $locale === 'ar'
                                ? "الحد الأقصى 4 صور للمنتج. لديك " . count($productImages) . " صور موجودة بالفعل."
                                : "Maximum 4 product images. You already have " . count($productImages) . " images."
                        ], 422);
                    }
                    foreach($newFiles as $file){
                        $filename    = uniqid() . '-' . Str::slug($validated['products_en']) . '-' . rand(1, 1000) . '.' . $file->getClientOriginalExtension();
                        $destination = public_path('images/product_images');
                        File::ensureDirectoryExists($destination);
                        $file->move($destination, $filename);
                        $productImages[] = $filename;
                    }
                }
                
                // Generate slug
                $name      = $validated['products_en'] ?? $validated['products_ar'] ?? 'product-' . time();
                $shortName = implode(' ', array_slice(explode(' ', $name), 0, 3));
                $slug      = Str::slug(Str::limit($shortName, 50));
                
                DB::beginTransaction();
                try{
                    if(!empty($validated['id'])){
                        $productId  = $validated['id'];
                        $oldProduct = DB::table('products')->where('id', $productId)->first();
                        
                        DB::table('product_storage')->where('product_id', $productId)->delete();
                        DB::table('product_variants')->where('parent_product_id', $productId)->delete();
                        
                        $updateData = [
                            'products_en'    => $validated['products_en'],
                            'products_ar'    => $validated['products_ar'],
                            'description_en' => $validated['description_en'] ?? null,
                            'description_ar' => $validated['description_ar'] ?? null,
                            'category'       => $validated['category'],
                            'subCategory'    => $validated['subCategory'],
                            'quantity'       => $validated['quantity'],
                            'ratings'        => $validated['ratings'],
                            'price'          => $validated['price'],
                            'discount'       => $validated['discount'],
                            'actualPrice'    => $validated['actualPrice'],
                            'weight'         => $validated['weight'] ?? null,
                            'length'         => $validated['length'] ?? null,
                            'breadth'        => $validated['breadth'] ?? null,
                            'height'         => $validated['height'] ?? null,
                            'slug'           => $slug,
                            'sku'            => $productSKU,
                            'updated_at'     => now(),
                            'updated_by'     => $userId,
                        ];
                        
                        if($imagePath){
                            $updateData['image'] = $imagePath;
                            if($oldProduct->image){
                                $oldImagePath = public_path('images/products/' . $oldProduct->image);
                                if(File::exists($oldImagePath)) File::delete($oldImagePath);
                            }
                        }
                        
                        if(!empty($productImages)){
                            $updateData['product_images'] = json_encode($productImages);
                        }
                        
                        DB::table('products')->where('id', $productId)->update($updateData);
                        $message = __('messages.product_updated');

                    } else {
                        $insertData = [
                            'products_en'    => $validated['products_en'],
                            'products_ar'    => $validated['products_ar'],
                            'description_en' => $validated['description_en'] ?? null,
                            'description_ar' => $validated['description_ar'] ?? null,
                            'category'       => $validated['category'],
                            'subCategory'    => $validated['subCategory'],
                            'quantity'       => $validated['quantity'],
                            'ratings'        => $validated['ratings'],
                            'price'          => $validated['price'],
                            'discount'       => $validated['discount'],
                            'actualPrice'    => $validated['actualPrice'],
                            'weight'         => $validated['weight'] ?? null,
                            'length'         => $validated['length'] ?? null,
                            'breadth'        => $validated['breadth'] ?? null,
                            'height'         => $validated['height'] ?? null,
                            'image'          => $imagePath,
                            'product_images' => !empty($productImages) ? json_encode($productImages) : null,
                            'slug'           => $slug,
                            'sku'            => $productSKU,
                            'created_at'     => now(),
                            'updated_at'     => now(),
                            'created_by'     => $userId,
                        ];
                        $productId = DB::table('products')->insertGetId($insertData);
                        $message   = __('messages.product_saved');
                    }
                    
                    // ─── PRIMARY VARIANT LOGIC (THE FIX) ───────────────────────────
                    // Get admin's primary variant selection
                    $primaryVariantColorId = $request->input('primary_variant_image');

                    // If admin didn't select a primary, default to the first color
                    if(empty($primaryVariantColorId) || !in_array($primaryVariantColorId, $validated['colors'])){
                        $primaryVariantColorId = $validated['colors'][0];
                    }
                    // ────────────────────────────────────────────────────────────────

                    // Insert color variants and storage records
                    foreach($validated['colors'] as $colorId){
                        $variantImages = $colorVariantImages[$colorId] ?? [];
                        $variantSKU    = strtoupper(trim($variantSKUs[$colorId]));

                        // ← THE FIX: both is_default and is_primary_image
                        //   follow the admin's primary selection — NOT just $isFirst
                        $isPrimary = ($primaryVariantColorId == $colorId) ? 1 : 0;

                        $variantData = [
                            'parent_product_id' => $productId,
                            'color_id'          => $colorId,
                            'variant_sku'       => $variantSKU,
                            'variant_image'     => $variantImages[0] ?? null,
                            'variant_images'    => count($variantImages) > 1 ? json_encode(array_slice($variantImages, 1)) : null,
                            'is_default'        => $isPrimary,  // ← same as primary
                            'is_primary_image'  => $isPrimary,  // ← same as primary
                            'status'            => 1,
                            'created_at'        => now(),
                            'updated_at'        => now()
                        ];
                        
                        $variantId = DB::table('product_variants')->insertGetId($variantData);
                        
                        foreach($validSizes as $sizeData){
                            if($sizeData['color_id'] == $colorId){
                                DB::table('product_storage')->insert([
                                    'product_id'       => $productId,
                                    'variant_id'       => $variantId,
                                    'size_id'          => $sizeData['size_id'],
                                    'stock_quantity'   => $sizeData['quantity'],
                                    'current_quantity' => $sizeData['quantity'],
                                    'status'           => 1,
                                    'created_at'       => now(),
                                    'updated_at'       => now()
                                ]);
                            }
                        }
                    }
                    
                    DB::commit();
                    
                    return response()->json([
                        'success' => true,
                        'message' => $message,
                    ]);
                    
                } catch(\Exception $e){
                    DB::rollBack();
                    throw $e;
                }
                
            } catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'errors'  => [$e->getMessage()]
                ], 500);
            }
        }

        # EDIT
        public function edit(Request $request){
            try{
                $item = DB::table('products')
                    ->select('id', 'products_en', 'products_ar', 'description_en', 
                            'description_ar', 'category' ,'subCategory', 'quantity', 
                            'ratings', 'price', 'discount', 'actualPrice', 
                            'weight', 'length', 'breadth', 'height',  
                            'image', 'product_images', 'sku')
                    ->where('id', $request->id)
                    ->first();
                if(!$item){
                    return response()->json(['success' => false, 'message' => __('messages.product_not_found')], 404);
                }
                $item->product_images = !empty($item->product_images) ? json_decode($item->product_images, true) : [];
                # Get color variants with all images
                $item->variants = DB::table('product_variants')
                    ->where('parent_product_id', $item->id)
                    ->where('status', 1)
                    ->select('id', 'color_id', 'variant_image', 'variant_images', 'is_primary_image', 'variant_sku')
                    ->get()
                    ->map(function($variant){
                        $variant->variant_images = !empty($variant->variant_images) 
                            ? json_decode($variant->variant_images, true) 
                            : [];
                        return $variant;
                    })
                    ->toArray();
                # Get color-size quantities from product_storage
                $colorSizeQty = DB::table('product_storage as ps')
                    ->join('product_variants as pv', 'ps.variant_id', '=', 'pv.id')
                    ->where('ps.product_id', $item->id)
                    ->where('ps.status', 1)
                    ->select('pv.color_id', 'ps.size_id', 'ps.stock_quantity')
                    ->get();
                # Transform to nested array: [colorId][sizeId] = quantity
                $item->color_size_quantities = [];
                foreach($colorSizeQty as $entry){
                    if(!isset($item->color_size_quantities[$entry->color_id])){
                        $item->color_size_quantities[$entry->color_id] = [];
                    }
                    $item->color_size_quantities[$entry->color_id][$entry->size_id] = $entry->stock_quantity;
                }
                return response()->json(['success' => true, 'data' => $item]);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'errors'  => [$e->getMessage()]
                ], 500);
            }
        }

        # DELETE
        public function delete(Request $request){
            try{
                $item = DB::table('products')->where('id', $request->id)->first();
                if(!$item){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.product_not_found')
                    ], 404);
                }
                DB::table('products')->where('id', $request->id)->update([
                    'status'     => 0,
                    'deleted_at' => now(),
                ]);
                return response()->json(['success' => true, 'message' => __('messages.product_deleted')]);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'errors'  => [$e->getMessage()]
                ], 500);
            }
        }

        # Method to handle image removal
        public function removeProductImage(Request $request){
            try{
                $validator = Validator::make($request->all(), [
                    'product_id' => 'required|integer|exists:products,id',
                    'image_name' => 'required|string'
                ]);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.invalid_request')
                    ], 422);
                }
                $product = DB::table('products')->where('id', $request->product_id)->first();
                if(!$product){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.product_not_found')
                    ], 404);
                }
                $productImages = json_decode($product->product_images, true) ?? [];
                $imageIndex    = array_search($request->image_name, $productImages);
                if($imageIndex !== false){
                    # Remove from array
                    unset($productImages[$imageIndex]);
                    $productImages = array_values($productImages); // Re-index array
                    # Delete physical file
                    $imagePath = public_path('images/product_images/' . $request->image_name);
                    if(File::exists($imagePath)){
                        File::delete($imagePath);
                    }
                    # Update database
                    DB::table('products')->where('id', $request->product_id)->update([
                        'product_images' => !empty($productImages) ? json_encode($productImages) : null,
                        'updated_at' => now()
                    ]);
                    return response()->json([
                        'success' => true,
                        'message' => __('messages.image_removed_successfully')
                    ]);
                }
                return response()->json([
                    'success' => false,
                    'message' => __('messages.image_not_found')
                ], 404);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'error' => $e->getMessage()
                ], 500);
            }
        }

        # Method to handle variant image removal
        public function removeVariantImage(Request $request){
            try{
                $validator = Validator::make($request->all(), [
                    'variant_id' => 'required|integer|exists:product_variants,id',
                    'image_name' => 'required|string',
                    'is_main'    => 'required|boolean'
                ]);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.invalid_request')
                    ], 422);
                }
                $variant = DB::table('product_variants')->where('id', $request->variant_id)->first();
                if(!$variant){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.variant_not_found')
                    ], 404);
                }
                $imagePath = public_path('images/variants/' . $request->image_name);
                if($request->is_main){
                    # Removing main variant image
                    if($variant->variant_image === $request->image_name){
                        if(File::exists($imagePath)){
                            File::delete($imagePath);
                        }
                        DB::table('product_variants')->where('id', $request->variant_id)->update([
                            'variant_image' => null,
                            'updated_at' => now()
                        ]);
                        return response()->json([
                            'success' => true,
                            'message' => __('messages.image_removed_successfully')
                        ]);
                    }
                }else{
                    # Removing from variant_images array
                    $variantImages = json_decode($variant->variant_images, true) ?? [];
                    $imageIndex    = array_search($request->image_name, $variantImages);
                    if($imageIndex !== false){
                        unset($variantImages[$imageIndex]);
                        $variantImages = array_values($variantImages);
                        if(File::exists($imagePath)){
                            File::delete($imagePath);
                        }
                        DB::table('product_variants')->where('id', $request->variant_id)->update([
                            'variant_images' => !empty($variantImages) ? json_encode($variantImages) : null,
                            'updated_at' => now()
                        ]);
                        return response()->json([
                            'success' => true,
                            'message' => __('messages.image_removed_successfully')
                        ]);
                    }
                }
                return response()->json([
                    'success' => false,
                    'message' => __('messages.image_not_found')
                ], 404);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'error'   => $e->getMessage()
                ], 500);
            }
        }

        # Generate unique SKU for product variant (color variant)
        private function generateVariantSKU($productSKU, $colorId, $variantId = null){
            $colorCode   = DB::table('colors')
                ->where('id', $colorId)
                ->value('color_name_en');
            $colorPrefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $colorCode), 0, 3));
            # Variant SKU format: PRODUCT-SKU-COLOR-XX
            $baseSKU     = "{$productSKU}-{$colorPrefix}";
            # Find the next available number
            $counter     = 1;
            do{
                $sku     = sprintf("%s-%02d", $baseSKU, $counter);
                $query   = DB::table('product_variants')->where('variant_sku', $sku);
                if($variantId){
                    $query->where('id', '!=', $variantId);
                }
                $exists  = $query->exists();
                $counter++;
            }while($exists);
            return $sku;
        }

        # Generate unique SKU for product
        private function generateProductSKU($productName, $categoryId, $subCategoryId, $productId = null){
            $categoryCode = DB::table('category')
                ->where('id', $categoryId)
                ->value('category_en');
            $subCategoryCode = DB::table('subCategory')
                ->where('id', $subCategoryId)
                ->value('subCategory_en');
            # Create base SKU from first 3 letters of category, subcategory, and product name
            $catPrefix  = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $categoryCode), 0, 3));
            $subPrefix  = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $subCategoryCode), 0, 3));
            $prodPrefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $productName), 0, 3));
            # Base SKU format: CAT-SUB-PROD-XXXX
            $baseSKU    = "{$catPrefix}-{$subPrefix}-{$prodPrefix}";
            $counter    = 1;
            do{
                $sku    = sprintf("%s-%04d", $baseSKU, $counter);
                $query  = DB::table('products')->where('sku', $sku);
                if($productId){
                    $query->where('id', '!=', $productId);
                }
                $exists = $query->exists();
                $counter++;
            }while($exists);
            return $sku;
        }

        # BULK UPLOAD
        public function bulkUpload(Request $request){
            $locale   = app()->getLocale();
            $userId   = session('logged_id');
            $uploadId = $request->input('upload_id');
            $tempDir  = storage_path('app/temp/' . $uploadId);
            try{
                # Validate request
                $request->validate([
                    'file'      => 'required|mimes:xlsx,xls|max:2048',
                    'images'    => 'required|mimes:zip|max:10240',
                    'start_row' => 'required|integer|min:5',
                    'end_row'   => 'nullable|integer|min:5|gte:start_row',
                    'upload_id' => 'required|string',
                ],[
                    'file.required'      => $locale === 'ar' ? 'ملف Excel مطلوب.' : 'An Excel file is required.',
                    'file.mimes'         => $locale === 'ar' ? 'يجب أن يكون الملف بصيغة Excel (.xlsx أو .xls).' : 'The file must be an Excel file (.xlsx or .xls).',
                    'file.max'           => $locale === 'ar' ? 'يجب ألا يتجاوز حجم الملف 2048 كيلوبايت.' : 'The file must not exceed 2048 kilobytes.',
                    'images.required'    => $locale === 'ar' ? 'ملف ZIP للصور مطلوب.' : 'A ZIP file for images is required.',
                    'images.mimes'       => $locale === 'ar' ? 'يجب أن يكون ملف الصور بصيغة ZIP.' : 'The images file must be a ZIP file.',
                    'images.max'         => $locale === 'ar' ? 'يجب ألا يتجاوز حجم ملف ZIP 10240 كيلوبايت.' : 'The ZIP file must not exceed 10240 kilobytes.',
                    'start_row.required' => $locale === 'ar' ? 'رقم السطر الأول مطلوب.' : 'Start row is required.',
                    'start_row.integer'  => $locale === 'ar' ? 'يجب أن يكون رقم السطر الأول عددًا صحيحًا.' : 'Start row must be an integer.',
                    'start_row.min'      => $locale === 'ar' ? 'يجب أن يكون رقم السطر الأول 5 أو أكثر.' : 'Start row must be 5 or greater.',
                    'end_row.integer'    => $locale === 'ar' ? 'يجب أن يكون رقم السطر الأخير عددًا صحيحًا.' : 'End row must be an integer.',
                    'end_row.min'        => $locale === 'ar' ? 'يجب أن يكون رقم السطر الأخير 5 أو أكثر.' : 'End row must be 5 or greater.',
                    'end_row.gte'        => $locale === 'ar' ? 'يجب أن يكون رقم السطر الأخير أكبر من أو يساوي رقم السطر الأول.' : 'End row must be greater than or equal to start row.',
                    'upload_id.required' => $locale === 'ar' ? 'معرف التحميل مطلوب.' : 'Upload ID is required.',
                ]);
    
                # Read the Excel file
                $file     = $request->file('file');
                $fileHash = hash_file('sha256', $file->getRealPath());
                $fileName = $file->getClientOriginalName();
                $rows     = Excel::toArray(new \stdClass(), $file)[0];
                if(empty($rows) || count($rows) < 5){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' ? 'ملف Excel فارغ.' : 'Excel file is empty.'
                    ], 422);
                }
    
                # Check total active products and available slots
                $totalProducts = DB::table('products')->where('status', 1)->count();
                $totalRows = count(array_slice($rows, 1));
                if($totalProducts >= 200){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' ? 'وصلت للحد الأقصى (200 منتج). تواصل مع الإدارة.' : 'Reached product limit (200). Contact admin.',
                    ], 422);
                }
                if($totalProducts + $totalRows > 200){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' ? 'عدد المنتجات يتجاوز الحد (200). قلل عدد المنتجات.' : 'Too many products (max 200). Reduce number.',
               ], 422);
                }
    
                # Extract and validate ZIP file
                $zipFile = $request->file('images');
                $zip     = new ZipArchive();
                File::makeDirectory($tempDir, 0755, true, true);
                if(!is_writable($tempDir)){
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' ? 'خطأ في النظام. حاول لاحقًا.' : 'System error. Try again later.',
                    ], 500);
                }
    
                if($zip->open($zipFile->getRealPath()) !== true){
                    File::deleteDirectory($tempDir);
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' ? 'ملف ZIP تالف.' : 'Invalid ZIP file.',
                    ], 422);
                }
    
                $zip->extractTo($tempDir);
                $zip->close();
    
                # Collect image filenames from ZIP
                $availableImages = collect(File::files($tempDir))
                    ->map(fn($file) => strtolower($file->getFilename()))
                    ->toArray();
    
                # Check if images are valid
                foreach(File::files($tempDir) as $file){
                    $mime = mime_content_type($file->getPathname());
                    if(!in_array($mime, ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml'])){
                        File::deleteDirectory($tempDir);
                        return response()->json([
                            'success' => false,
                            'message' => $locale === 'ar' ? "صورة '{$file->getFilename()}' غير مدعومة." : "Image '{$file->getFilename()}' not supported.",
                        ], 422);
                    }
                }
    
                # Check for duplicate upload
                $existingUpload = DB::table('excel_uploads')
                    ->where('file_hash', $fileHash)
                    ->where('user_id', $userId)
                    ->first();
    
                if($existingUpload && $existingUpload->status === 'completed'){
                    File::deleteDirectory($tempDir);
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' ? 'هذا الملف تم تحميله من قبل.' : 'File already uploaded.',
                    ], 422);
                }
    
                # Store or update upload metadata
                $totalRows = count(array_slice($rows, 1));
                if(!$existingUpload){
                    DB::table('excel_uploads')->insert([
                        'user_id'        => $userId,
                        'upload_id'      => $uploadId,
                        'file_hash'      => $fileHash,
                        'file_name'      => $fileName,
                        'uploaded_at'    => now(),
                        'status'         => 'processing',
                        'total_rows'     => $totalRows,
                        'processed_rows' => 0,
                    ]);
                }else{
                    DB::table('excel_Uploads')
                        ->where('id', $existingUpload->id)
                        ->update([
                            'status'         => 'processing',
                            'upload_id'      => $uploadId,
                            'uploaded_at'    => now(),
                            'processed_rows' => 0,
                            'total_rows'     => $totalRows,
                        ]);
                }
    
                # Extract headers and data
                $headers = array_map('trim', array_map('strval', $rows[0]));
                $records = array_slice($rows, 1);
    
                # Define header mapping
                $headerMapping = [
                    'PRODUCT NAME ENGLISH' => 'products_en',
                    'PRODUCT NAME ARABIC'  => 'products_ar',
                    'DESCRIPTION ENGLISH'  => 'description_en',
                    'DESCRIPTION ARABIC'   => 'description_ar',
                    'CATEGORY'             => 'category_id',
                    'SUBCATEGORY'          => 'subcategory_id',
                    'ACTUAL PRICE'         => 'actual_price',
                    'PRICE'                => 'price',
                    'RATINGS'              => 'ratings',
                    'QUANTITY'             => 'quantity',
                    'SIZES'                => 'sizes',
                    'IMAGE'                => 'image',
                    'PRODUCT IMAGES'       => 'product_images',
                    'WEIGHT'               => 'weight',        
                    'LENGTH'               => 'length',       
                    'BREADTH'              => 'breadth',   
                    'HEIGHT'               => 'height',    
                ];
    
                # Validate headers
                $expectedUserHeaders = array_keys($headerMapping);
                $missingHeaders      = array_diff($expectedUserHeaders, $headers);
                if(!empty($missingHeaders) || !empty($unknownHeaders)){
                    File::deleteDirectory($tempDir);
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' ? 'رأس الملف غير صحيح. استخدم النموذج.' : 'Incorrect file header. Use the template.',
                    ], 422);
                }
    
                # Get row range
                $startRow = (int)$request->input('start_row');
                $endRow   = $request->input('end_row') ? (int)$request->input('end_row') : count($records) + 1;
                if($endRow < $startRow || $startRow > count($records) + 1){
                    File::deleteDirectory($tempDir);
                    return response()->json([
                        'success' => false,
                        'message' => $locale === 'ar' ? 'نطاق الصفوف غير صحيح.' : 'Invalid row range.',
                    ], 422);
                }
    
                $errors       = [];
                $successCount = 0;
                $failedCount  = 0;
                $rowNumber    = $startRow;
                $rules        = [
                    'products_en'    => 'required|string|max:255',
                    'products_ar'    => 'required|string|max:255',
                    'description_en' => 'nullable|string',
                    'description_ar' => 'nullable|string',
                    'category_id'    => 'required|integer|exists:category,id',
                    'subcategory_id' => 'required|integer|exists:subCategory,id',
                    'actual_price'   => 'required|numeric|min:0',
                    'price'          => 'required|numeric|min:0',
                    'ratings'        => 'required|integer|min:1|max:5',
                    'quantity'       => 'required|integer|min:1',
                    'sizes'          => 'required|string',
                    'image'          => 'required|string|max:255',
                    'product_images' => 'nullable|string',
                    'weight'         => 'nullable|numeric|min:0',   // NEW
                    'length'         => 'nullable|numeric|min:0',   // NEW
                    'breadth'        => 'nullable|numeric|min:0',   // NEW
                    'height'         => 'nullable|numeric|min:0',   // NEW
                ];
    
                # Process rows
                for($i = $startRow - 2; $i <= min($endRow - 2, count($records) - 1); $i++){
                    $excelRow     = array_map('strval', $records[$i]);
                    $excelRowData = array_combine($headers, $excelRow);
    
                    # Map headers to DB columns
                    $record = [];
                    foreach($headerMapping as $userHeader => $dbColumn){
                        $record[$dbColumn] = trim($excelRowData[$userHeader] ?? '');
                    }
    
                    # Normalize empty strings
                    $record = [
                        'products_en'    => $record['products_en'] ?: null,
                        'products_ar'    => $record['products_ar'] ?: null,
                        'description_en' => $record['description_en'] ?: null,
                        'description_ar' => $record['description_ar'] ?: null,
                        'category_id'    => $record['category_id'] ?: null,
                        'subcategory_id' => $record['subcategory_id'] ?: null,
                        'actual_price'   => $record['actual_price'] ?: null,
                        'price'          => $record['price'] ?: null,
                        'ratings'        => $record['ratings'] ?: null,
                        'quantity'       => $record['quantity'] ?: null,
                        'sizes'          => $record['sizes'] ?: null,
                        'image'          => $record['image'] ?: null,
                        'product_images' => $record['product_images'] ?: null,
                        'weight'         => $record['weight'] ?: null,    // NEW
                        'length'         => $record['length'] ?: null,    // NEW
                        'breadth'        => $record['breadth'] ?: null,   // NEW
                        'height'         => $record['height'] ?: null,    // NEW
                    ];
    
                    # Validate images exist in ZIP
                    if(!in_array(strtolower($record['image']), $availableImages)){
                        $errors[] = $locale === 'ar'
                            ? "Row $rowNumber: الصورة الرئيسية '{$record['image']}' غير موجودة في ملف ZIP. يرجى التحقق من اسم الملف في ملف ZIP وملف Excel (مطابقة الحروف الكبيرة والصغيرة)."
                            : "Row $rowNumber: Main image '{$record['image']}' not found in ZIP file. Please verify the file name in both the ZIP and Excel file (case-sensitive).";
                        $failedCount++;
                        $rowNumber++;
                        $this->updateProgress($uploadId, $rowNumber, $startRow, $totalRows);
                        continue;
                    }
    
                    # Validate product images (max 4)
                    if($record['product_images']){
                        $productImages = array_map('trim', explode(',', $record['product_images']));
                        if(count($productImages) > 4){
                            $errors[] = $locale === 'ar' ? "الصف $rowNumber: الحد الأقصى 4 صور." : "Row $rowNumber: Max 4 images allowed.";
                            $failedCount++;
                            $rowNumber++;
                            $this->updateProgress($uploadId, $rowNumber, $startRow, $totalRows);
                            continue;
                        }
                        foreach($productImages as $image){
                            if(!in_array(strtolower($image), $availableImages)){
                                $errors[] = $locale === 'ar' ? "الصف $rowNumber: الصورة '$image' غير موجودة." : "Row $rowNumber: Image '$image' not found.";
                                $failedCount++;
                                $rowNumber++;
                                continue 2;
                            }
                        }
                    }
    
                    # Handle category and subcategory conversion
                    if($record['category_id'] && !is_numeric($record['category_id'])){
                        $categoryId = DB::table('category')
                            ->where('category_en', 'like', "%{$record['category_id']}%")
                            ->orWhere('category_ar', 'like', "%{$record['category_id']}%")
                            ->value('id');
                        $record['category_id'] = $categoryId ?: null;
                    }
    
                    if($record['subcategory_id'] && !is_numeric($record['subcategory_id'])){
                        $subcategoryId = DB::table('subCategory')
                            ->where('subCategory_en', 'like', "%{$record['subcategory_id']}%")
                            ->orWhere('subCategory_ar', 'like', "%{$record['subcategory_id']}%")
                            ->value('id');
                        $record['subcategory_id'] = $subcategoryId ?: null;
                    }
    
                    # Check if product exists
                    $existingProduct = DB::table('products')
                        ->where('products_en', $record['products_en'])
                        ->orWhere('products_ar', $record['products_ar'])
                        ->first();
    
                    # Validate record
                    $validator = Validator::make($record, $rules, [
                        'products_en.required'    => $locale === 'ar' ? "اسم المنتج بالإنجليزية مطلوب." : "Product name in English is required.",
                        'products_ar.required'    => $locale === 'ar' ? "اسم المنتج بالعربية مطلوب." : "Product name in Arabic is required.",
                        'category_id.required'    => $locale === 'ar' ? "معرف الفئة مطلوب." : "Category ID is required.",
                        'category_id.exists'      => $locale === 'ar' ? "معرف الفئة غير موجود." : "Category ID does not exist.",
                        'subcategory_id.required' => $locale === 'ar' ? "معرف الفئة الفرعية مطلوب." : "Subcategory ID is required.",
                        'subcategory_id.exists'   => $locale === 'ar' ? "معرف الفئة الفرعية غير موجود." : "Subcategory ID does not exist.",
                        'actual_price.required'   => $locale === 'ar' ? "السعر الأصلي مطلوب." : "Actual price is required.",
                        'actual_price.numeric'    => $locale === 'ar' ? "يجب أن يكون السعر الأصلي رقمًا." : "Actual price must be a number.",
                        'price.required'          => $locale === 'ar' ? "السعر مطلوب." : "Price is required.",
                        'price.numeric'           => $locale === 'ar' ? "يجب أن يكون السعر رقمًا." : "Price must be a number.",
                        'ratings.required'        => $locale === 'ar' ? "التقييم مطلوب." : "Ratings is required.",
                        'ratings.integer'         => $locale === 'ar' ? "يجب أن يكون التقييم عددًا صحيحًا." : "Ratings must be an integer.",
                        'ratings.min'             => $locale === 'ar' ? "يجب أن يكون التقييم 1 أو أكثر." : "Ratings must be at least 1.",
                        'ratings.max'             => $locale === 'ar' ? "يجب أن يكون التقييم 5 أو أقل." : "Ratings must be 5 or less.",
                        'quantity.required'       => $locale === 'ar' ? "الكمية مطلوبة." : "Quantity is required.",
                        'quantity.integer'        => $locale === 'ar' ? "يجب أن تكون الكمية عددًا صحيحًا." : "Quantity must be an integer.",
                        'sizes.required'          => $locale === 'ar' ? "المقاسات مطلوبة." : "Sizes are required.",
                        'image.required'          => $locale === 'ar' ? "الصورة الرئيسية مطلوبة." : "Main image is required.",
                        'weight.numeric' => $locale === 'ar' ? "يجب أن يكون الوزن رقمًا." : "Weight must be a number.",
                        'weight.min' => $locale === 'ar' ? "يجب أن يكون الوزن 0 أو أكثر." : "Weight must be 0 or greater.",
                        'length.numeric' => $locale === 'ar' ? "يجب أن يكون الطول رقمًا." : "Length must be a number.",
                        'length.min' => $locale === 'ar' ? "يجب أن يكون الطول 0 أو أكثر." : "Length must be 0 or greater.",
                        'breadth.numeric' => $locale === 'ar' ? "يجب أن يكون العرض رقمًا." : "Breadth must be a number.",
                        'breadth.min' => $locale === 'ar' ? "يجب أن يكون العرض 0 أو أكثر." : "Breadth must be 0 or greater.",
                        'height.numeric' => $locale === 'ar' ? "يجب أن يكون الارتفاع رقمًا." : "Height must be a number.",
                        'height.min' => $locale === 'ar' ? "يجب أن يكون الارتفاع 0 أو أكثر." : "Height must be 0 or greater.",
                    ]);
    
                    if($validator->fails()){
                        foreach ($validator->errors()->all() as $error){
                            $errors[] = "Row $rowNumber: $error";
                        }
                        $failedCount++;
                        $rowNumber++;
                        continue;
                    }
    
                    # Validate subcategory
                    $subCategoryCategoryId = DB::table('subCategory')
                        ->where('id', $record['subcategory_id'])
                        ->value('category');
                    if($subCategoryCategoryId != $record['category_id']){
                        $errors[] = $locale === 'ar' ? "الصف $rowNumber: الفئة الفرعية لا تتطابق." : "Row $rowNumber: Subcategory does not match category.";
                        $failedCount++;
                        $rowNumber++;
                        continue;
                    }
    
                    # Validate sizes
                    $sizeTypeId = DB::table('subCategory')
                        ->where('id', $record['subcategory_id'])
                        ->value('size_type_id');
                    $validSizeIds = DB::table('sizes')
                        ->where('size_type_id', $sizeTypeId)
                        ->pluck('id')
                        ->toArray();
                    $sizeNameToId = DB::table('sizes')
                        ->where('size_type_id', $sizeTypeId)
                        ->pluck('id', 'size')
                        ->toArray();
    
                    $sizes = [];
                    $totalQuantity = 0;
                    foreach(explode(',', $record['sizes']) as $sizeEntry){
                        [$sizeName, $quantity] = array_pad(explode(':', trim($sizeEntry)), 2, null);
                        $sizeId = $sizeName;
                        if(!is_numeric($sizeName) && isset($sizeNameToId[$sizeName])){
                            $sizeId = $sizeNameToId[$sizeName];
                        }
                        if(!is_numeric($sizeId) || !in_array((int)$sizeId, $validSizeIds)){
                            $errors[] = $locale === 'ar'
                                ? "Row $rowNumber: معرف المقاس $sizeName غير صالح."
                                : "Row $rowNumber: Size ID $sizeName is invalid.";
                            $failedCount++;
                            $rowNumber++;
                            continue 2;
                        }
                        if(!is_numeric($quantity) || $quantity < 1){
                            $errors[] = $locale === 'ar'
                                ? "Row $rowNumber: الكمية للمقاس $sizeName غير صالحة."
                                : "Row $rowNumber: Quantity for size $sizeName is invalid.";
                            $failedCount++;
                            $rowNumber++;
                            continue 2;
                        }
                        $sizes[] = ['size_id' => (int)$sizeId, 'quantity' => (int)$quantity];
                        $totalQuantity += (int)$quantity;
                    }
    
                    if($totalQuantity != $record['quantity']){
                        $errors[] = $locale === 'ar'
                            ? "Row $rowNumber: الكمية الإجمالية لا تتطابق مع مجموع كميات المقاسات."
                            : "Row $rowNumber: Total quantity does not match the sum of size quantities.";
                        $failedCount++;    
                        $rowNumber++;
                        continue;
                    }
    
                    # Move main image
                    $mainImage            = $record['image'];
                    $mainImageExtension   = pathinfo($mainImage, PATHINFO_EXTENSION);
                    $mainImageFilename    = uniqid() . '-' . Str::slug($record['products_en']) . '.' . $mainImageExtension;
                    $mainImagePath        = 'images/products/' . $mainImageFilename;
                    $mainImageDestination = public_path($mainImagePath);
                    $sourcePath           = $tempDir . '/' . $mainImage;
    
                    if(!File::exists($sourcePath)){
                        $errors[] = $locale === 'ar' ? "الصف $rowNumber: الصورة '$mainImage' غير موجودة." : "Row $rowNumber: Image '$mainImage' not found.";
                        $failedCount++;
                        $rowNumber++;
                        continue;
                    }
    
                    File::ensureDirectoryExists(dirname($mainImageDestination));
                    if(!File::copy($sourcePath, $mainImageDestination)){
                        $errors[] = $locale === 'ar' ? "الصف $rowNumber: فشل نسخ الصورة '$mainImage'." : "Row $rowNumber: Failed to copy image '$mainImage'.";
                        $failedCount++;
                        $rowNumber++;
                        continue;
                    }
    
                    # Move additional images
                    $productImageFilenames = [];
                    if($record['product_images']){
                        $productImages = array_map('trim', explode(',', $record['product_images']));
                        if(count($productImages) > 4){
                            $errors[] = $locale === 'ar' ? "الصف $rowNumber: الحد الأقصى 4 صور." : "Row $rowNumber: Max 4 images allowed.";
                            $failedCount++;
                            $rowNumber++;
                            continue;
                        }
                        foreach($productImages as $image){
                            $productImageExtension   = pathinfo($image, PATHINFO_EXTENSION);
                            $productImageFilename    = uniqid() . '-' . Str::slug($record['products_en']) . '-' . rand(1, 1000) . '.' . $productImageExtension;
                            $productImagePath        = 'images/product_images/' . $productImageFilename;
                            $productImageDestination = public_path($productImagePath);
                            $sourcePath = $tempDir . '/' . $image;
                            if(!File::exists($sourcePath)){
                                $errors[] = $locale === 'ar' ? "الصف $rowNumber: الصورة '$image' غير موجودة." : "Row $rowNumber: Image '$image' not found.";
                                $failedCount++;
                                $rowNumber++;
                                continue;
                            }
                            File::ensureDirectoryExists(dirname($productImageDestination));
                            if(!File::copy($sourcePath, $productImageDestination)){
                                $errors[] = $locale === 'ar' ? "الصف $rowNumber: فشل نسخ الصورة '$image'." : "Row $rowNumber: Failed to copy image '$image'.";
                                $failedCount++;
                                $rowNumber++;
                                continue;
                            }
                            $productImageFilenames[] = $productImageFilename;
                        }
                    }
    
                    # Generate slug
                    $name      = $record['products_en'] ?? $record['products_ar'] ?? 'product-' . time();
                    $shortName = implode(' ', array_slice(explode(' ', $name), 0, 3));
                    $slug      = Str::slug(Str::limit($shortName, 50));
    
                    # Prepare product data
                    $productData = [
                        'products_en'    => $record['products_en'],
                        'products_ar'    => $record['products_ar'],
                        'description_en' => $record['description_en'] ?? null,
                        'description_ar' => $record['description_ar'] ?? null,
                        'category'       => $record['category_id'],
                        'subCategory'    => $record['subcategory_id'],
                        'actualPrice'    => $record['actual_price'],
                        'price'          => $record['price'],
                        'discount'       => $record['actual_price'] - $record['price'],
                        'quantity'       => $record['quantity'],
                        'ratings'        => $record['ratings'],
                        'weight'         => $record['weight'],      // NEW
                        'length'         => $record['length'],      // NEW
                        'breadth'        => $record['breadth'],     // NEW
                        'height'         => $record['height'],      // NEW
                        'image'          => $mainImageFilename,
                        'product_images' => !empty($productImageFilenames) ? json_encode($productImageFilenames) : null,
                        'slug'           => $slug,
                        'updated_at'     => now(),
                        'updated_by'     => $userId,
                    ];
    
                    # Insert or update product
                    DB::transaction(function () use ($productData, $sizes, $existingProduct, $userId, &$productId) {
                        if($existingProduct){
                            $productId = $existingProduct->id;
                            DB::table('products')->where('id', $productId)->update($productData);
                            DB::table('product_storage')->where('product_id', $productId)->update(['status' => 0]);
                        }else{
                            $productData['created_at'] = now();
                            $productData['created_by'] = $userId;
                            $productId = DB::table('products')->insertGetId($productData);
                        }
    
                        # Insert sizes
                        $storageInsert = [];
                        foreach($sizes as $size){
                            $storageInsert[] = [
                                'product_id' => $productId,
                                'size_id' => $size['size_id'],
                                'stock_quantity' => $size['quantity'],
                                'current_quantity' => $size['quantity'],
                                'status' => 1
                            ];
                        }
                        if(!empty($storageInsert)){
                            DB::table('product_storage')->insert($storageInsert);
                        }
                    });
    
                    $successCount++;
                    $rowNumber++;
    
                    # Update upload metadata
                    DB::table('excel_uploads')
                        ->where('upload_id', $uploadId)
                        ->update([
                            'processed_rows' => $successCount,
                            'status' => 'processing',
                            'updated_at' => now(),
                        ]);
                }
    
                # Clean up temp directory
                File::deleteDirectory($tempDir);
    
                # Update upload status
                $status = empty($errors) ? 'completed' : 'failed';
                DB::table('excel_uploads')
                    ->where('upload_id', $uploadId)
                    ->update([
                        'status'         => $status,
                        'processed_rows' => $successCount,
                        'updated_at'     => now(),
                    ]);
    
                # Calculate failed rows
                $processedRows = $successCount + $failedCount;
                $totalProcessedRows = min($endRow, count($records) + 1) - $startRow + 1;

                if ($successCount > 0 && empty($errors)) {
                    return response()->json([
                        'success' => true,
                        'message' => $locale === 'ar' ? "تم إضافة $successCount منتج بنجاح." : "Added $successCount products successfully.",
                    ]);
                } elseif ($successCount > 0) {
                    $message = $locale === 'ar'
                        ? "تم إضافة $successCount منتج، لكن $failedCount صف فشل. افحص الأخطاء."
                        : "Added $successCount products, but $failedCount row" . ($failedCount > 1 ? 's' : '') . " failed. Check errors.";
                    return response()->json([
                        'success' => false,
                        'message' => $message,
                        'errors' => $errors,
                    ], 422);
                } else {
                    $message = $locale === 'ar'
                        ? "فشل تحميل $failedCount صف. افحص الأخطاء."
                        : "Failed to upload $failedCount row" . ($failedCount > 1 ? 's' : '') . ". Check errors.";
                    return response()->json([
                        'success' => false,
                        'message' => $message,
                        'errors' => $errors,
                    ], 422);
                }
            }catch(\Exception $e){
                File::deleteDirectory($tempDir);
                DB::table('excel_Uploads')
                    ->where('upload_id', $uploadId)
                    ->update([
                        'status' => 'failed',
                        'updated_at' => now(),
                    ]);
                return response()->json([
                    'success' => false,
                    'message' => $locale === 'ar' ? 'خطأ في الملف. حاول مرة أخرى.' : 'File error. Try again.',
                    'errors' => [$e->getMessage()],
                ], 500);
            }
        }
    }
?>