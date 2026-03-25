<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Support\Facades\File;
    
    class ComboOffersController extends Controller{

        public function index(){
            $locale = app()->getLocale();
            $categoryData = DB::table('category')
                ->where('status', 1)
                ->select('id', DB::raw("COALESCE(category_{$locale},category_en) as category"))
                ->get();
            return view('admin.comboOffers.comboOffers', compact('categoryData'));
        }

        # COMBO OFFERS DATATABLE
        public function datatable(Request $request){
            if($request->ajax()){
                $locale = app()->getLocale();
                $data   = DB::table('combo_offers')
                    ->select(
                        'id',
                        DB::raw("COALESCE(combo_name_{$locale}, combo_name_en) as combo_name"),
                        'combo_price',
                        'original_total_price',
                        'discount_percentage',
                        'is_active',
                        'valid_from',
                        'valid_to',
                        'image'
                    )
                    ->whereNull('deleted_at')
                    ->orderBy('id', 'desc');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('products_count', function ($row) {
                        return DB::table('combo_products')
                            ->where('combo_id', $row->id)
                            ->count();
                    })
                    ->editColumn('discount_percentage', function ($row) {
                        return $row->discount_percentage . '%';
                    })
                    ->editColumn('status', function ($row) {
                        $now = now();
                        $isActive = $row->is_active;
                        $isValid = true;
                        
                        if ($row->valid_from && $now < $row->valid_from) {
                            $isValid = false;
                        }
                        if ($row->valid_to && $now > $row->valid_to) {
                            $isValid = false;
                        }
                        
                        $status = $isActive && $isValid ? 'Active' : 'Inactive';
                        $color = $isActive && $isValid ? 'green' : 'red';
                        
                        return "<span class='px-2 py-1 text-xs rounded-full bg-{$color}-100 text-{$color}-600'>{$status}</span>";
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <div class="relative">
                                <button class="text-gray-700 focus:outline-none action-btn" id="combo-action-' . $row->id . '">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                    </svg>
                                </button>
                                <div id="combo-actions-' . $row->id . '" class="action-dropdown hidden">
                                    <a href="javascript:void(0);" onclick="editComboOffer(' . $row->id . ')" class="flex items-center gap-2 px-4 py-2 text-sm text-blue-600 hover:bg-blue-100">
                                        Edit
                                    </a>
                                    <a href="javascript:void(0);" onclick="deleteComboOffer(' . $row->id . ')" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-blue-100">
                                        Delete
                                    </a>
                                </div>
                            </div>
                        ';
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
        }

        # SAVE COMBO OFFER
        public function save(Request $request){
            try{
                $locale   = app()->getLocale();
                $userId   = session('logged_id');
                $isUpdate = $request->filled('combo_id');
                $rules    = [
                    'combo_id' => 'nullable|integer|exists:combo_offers,id',
                    'combo_name_en' => 'required|string|max:255',
                    'combo_name_ar' => 'required|string|max:255',
                    'description_en' => 'nullable|string',
                    'description_ar' => 'nullable|string',
                    'combo_price' => 'required|numeric|min:0',
                    'original_total_price' => 'required|numeric|min:0',
                    'valid_from' => 'nullable|date',
                    'valid_to' => 'nullable|date|after_or_equal:valid_from',
                    'combo_image' => $isUpdate 
                        ? 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
                        : 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                    'combo_products' => 'required|array|min:2',
                    'combo_products.*.product_id' => 'required|integer|exists:products,id',
                    'combo_products.*.variant_id' => 'required|integer|exists:product_variants,id',
                    'combo_products.*.size_id' => 'required|integer|exists:sizes,id',
                    'combo_products.*.quantity' => 'required|integer|min:1',
                ];
                // Custom validation messages
                $messages = [
                    'combo_name_en.required' => __('messages.combo_name_en_required'),
                    'combo_name_ar.required' => __('messages.combo_name_ar_required'),
                    'combo_price.required' => __('messages.combo_price_required'),
                    'combo_price.numeric' => __('messages.combo_price_numeric'),
                    'combo_price.min' => __('messages.combo_price_min'),
                    'original_total_price.required' => __('messages.original_price_required'),
                    'original_total_price.numeric' => __('messages.original_price_numeric'),
                    'original_total_price.min' => __('messages.original_price_min'),
                    'valid_to.after_or_equal' => __('messages.valid_to_after_from'),
                    'combo_image.required' => __('messages.combo_image_required'),
                    'combo_image.image' => __('messages.combo_image_must_be_image'),
                    'combo_image.mimes' => __('messages.combo_image_invalid_format'),
                    'combo_image.max' => __('messages.combo_image_max_size'),
                    'combo_products.required' => __('messages.combo_products_required'),
                    'combo_products.min' => __('messages.combo_products_min'),
                    'combo_products.*.product_id.required' => __('messages.product_id_required'),
                    'combo_products.*.product_id.exists' => __('messages.product_not_found'),
                    'combo_products.*.variant_id.required' => __('messages.variant_required'),
                    'combo_products.*.variant_id.exists' => __('messages.variant_not_found'),
                    'combo_products.*.size_id.required' => __('messages.size_required'),
                    'combo_products.*.size_id.exists' => __('messages.size_not_found'),
                    'combo_products.*.quantity.required' => __('messages.quantity_required'),
                    'combo_products.*.quantity.integer' => __('messages.quantity_must_be_integer'),
                    'combo_products.*.quantity.min' => __('messages.quantity_min'),
                ];
                $validator = Validator::make($request->all(), $rules, $messages);
                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'errors' => $validator->errors()
                    ], 422);
                }
                
                // Validate stock availability for each product-variant-size combination
                foreach ($request->combo_products as $product) {
                    $stock = DB::table('product_storage')
                        ->where('product_id', $product['product_id'])
                        ->where('variant_id', $product['variant_id'])
                        ->where('size_id', $product['size_id'])
                        ->value('current_quantity');
                    
                    if ($stock === null || $stock < $product['quantity']) {
                        $productName = DB::table('products')
                            ->where('id', $product['product_id'])
                            ->value("products_{$locale}");
                        $colorName = DB::table('product_variants')
                            ->join('colors', 'product_variants.color_id', '=', 'colors.id')
                            ->where('product_variants.id', $product['variant_id'])
                            ->value("colors.color_name_{$locale}");
                        $sizeName = DB::table('sizes')
                            ->where('id', $product['size_id'])
                            ->value('size');
                        
                        return response()->json([
                            'success' => false,
                            'message' => "Insufficient stock for {$productName} - {$colorName} (Size: {$sizeName}). Available: " . ($stock ?? 0) . ", Required: {$product['quantity']}"
                        ], 422);
                    }
                }
                
                // Calculate discount
                $originalPrice = $request->original_total_price;
                $comboPrice = $request->combo_price;
                $discountAmount = $originalPrice - $comboPrice;
                $discountPercentage = $originalPrice > 0 ? ($discountAmount / $originalPrice) * 100 : 0;
                
                // Handle image upload
                $imagePath = null;
                if ($request->hasFile('combo_image')) {
                    $file = $request->file('combo_image');
                    $filename = uniqid() . '-combo.' . $file->getClientOriginalExtension();
                    $destination = public_path('images/combos');
                    File::ensureDirectoryExists($destination);
                    $file->move($destination, $filename);
                    $imagePath = $filename;
                }
                
                DB::beginTransaction();
                
                $comboData = [
                    'combo_name_en' => $request->combo_name_en,
                    'combo_name_ar' => $request->combo_name_ar,
                    'description_en' => $request->description_en,
                    'description_ar' => $request->description_ar,
                    'combo_price' => $comboPrice,
                    'original_total_price' => $originalPrice,
                    'discount_amount' => $discountAmount,
                    'discount_percentage' => round($discountPercentage, 2),
                    'valid_from' => $request->valid_from,
                    'valid_to' => $request->valid_to,
                    'updated_at' => now(),
                    'updated_by' => $userId,
                ];
                
                if ($imagePath) {
                    $comboData['image'] = $imagePath;
                }
                
                if ($request->filled('combo_id')) {
                    // Update existing combo
                    $comboId = $request->combo_id;
                    DB::table('combo_offers')->where('id', $comboId)->update($comboData);
                    DB::table('combo_products')->where('combo_id', $comboId)->delete();
                    $message = __('messages.combo_updated');
                } else {
                    // Create new combo
                    $comboData['created_at'] = now();
                    $comboData['created_by'] = $userId;
                    $comboId = DB::table('combo_offers')->insertGetId($comboData);
                    $message = __('messages.combo_created');
                }

                // Insert combo products with variant and size information
                $comboProducts = [];
                foreach ($request->combo_products as $product) {
                    $comboProducts[] = [
                        'combo_id' => $comboId,
                        'product_id' => $product['product_id'],
                        'variant_id' => $product['variant_id'],
                        'size_id' => $product['size_id'],
                        'quantity' => $product['quantity'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                DB::table('combo_products')->insert($comboProducts);
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'error' => $e->getMessage()
                ], 500);
            }
        }

        # EDIT COMBO OFFER
        public function edit(Request $request){
            try {
                $locale = app()->getLocale();
                
                $combo = DB::table('combo_offers')
                    ->where('id', $request->id)
                    ->whereNull('deleted_at')
                    ->first();
                    
                if (!$combo) {
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.combo_not_found')
                    ], 404);
                }
                
                // Fetch products with variant, size, and color information
                $products = DB::table('combo_products')
                    ->leftJoin('products', 'combo_products.product_id', '=', 'products.id')
                    ->leftJoin('product_variants', 'combo_products.variant_id', '=', 'product_variants.id')
                    ->leftJoin('colors', 'product_variants.color_id', '=', 'colors.id')
                    ->leftJoin('sizes', 'combo_products.size_id', '=', 'sizes.id')
                    ->where('combo_products.combo_id', $combo->id)
                    ->select(
                        'combo_products.product_id',
                        'combo_products.variant_id',
                        'combo_products.quantity',
                        'combo_products.size_id',
                        'products.category',
                        'products.subCategory',
                        'sizes.size as size_name',
                        DB::raw("COALESCE(products.products_{$locale}, products.products_en) as product_name"),
                        DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                        'colors.color_code'
                    )
                    ->get();
                
                // Determine the most common category and subcategory
                $categories = $products->pluck('category')->filter()->unique();
                $subcategories = $products->pluck('subCategory')->filter()->unique();
                
                $selectedCategory = $categories->first();
                $selectedSubcategory = $subcategories->first();
                
                // Format products array
                $combo->products = $products->map(function ($p) {
                    return [
                        'product_id' => $p->product_id,
                        'variant_id' => $p->variant_id,
                        'quantity' => $p->quantity,
                        'size_id' => $p->size_id,
                        'size_name' => $p->size_name,
                        'color_name' => $p->color_name,
                        'color_code' => $p->color_code,
                        'product_name' => $p->product_name ?? 'Product ' . $p->product_id
                    ];
                })->toArray();
                
                return response()->json([
                    'success' => true,
                    'data' => $combo,
                    'filter_category' => $selectedCategory,
                    'filter_subcategory' => $selectedSubcategory
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'error' => $e->getMessage()
                ], 500);
            }
        }

        # DELETE COMBO OFFER
        public function delete(Request $request){
            try {
                DB::table('combo_offers')
                    ->where('id', $request->id)
                    ->update(['deleted_at' => now()]);

                return response()->json([
                    'success' => true,
                    'message' => __('messages.combo_deleted')
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        # CATEGORY BASED SUBCATEGORIES
        public function getSubcategories(Request $request){
            $locale = app()->getLocale();
            $subs   = DB::table('subCategory')
                ->where('category', $request->category_id)
                ->where('status', 1)
                ->select('id', DB::raw("COALESCE(subCategory_{$locale}, subCategory_en) as name"))
                ->get();
            return response()->json($subs);
        }

        # PRODUCTS BASED ON CATEGORY AND SUBCATEGORY
        public function productsFiltered(Request $request){
            $locale = app()->getLocale();
            $query = DB::table('products')
                ->where('status', 1)
                ->select('id', DB::raw("COALESCE(products_{$locale}, products_en) as name"));
            
            if ($request->filled('category_id')) {
                $query->where('category', $request->category_id);
            }
            if ($request->filled('subcategory_id')) {
                $query->where('subCategory', $request->subcategory_id);
            }
            if ($request->filled('search')) {
                $query->whereRaw("COALESCE(products_{$locale}, products_en) LIKE ?", ['%'.$request->search.'%']);
            }
            
            return response()->json(['products' => $query->limit(50)->get()]);
        }
        
        # GET COLOR VARIANTS FOR A PRODUCT
        public function getProductVariants(Request $request){
            try {
                $locale = app()->getLocale();
                $productId = $request->product_id;
                
                // Get color variants for this product
                $variants = DB::table('product_variants')
                    ->join('colors', 'product_variants.color_id', '=', 'colors.id')
                    ->where('product_variants.parent_product_id', $productId)
                    ->where('product_variants.status', 1)
                    ->where('colors.status', 1)
                    ->select(
                        'product_variants.id as variant_id',
                        DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                        'colors.color_code'
                    )
                    ->orderBy('product_variants.id')
                    ->get();
                
                return response()->json([
                    'success' => true,
                    'variants' => $variants
                ]);
                
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'error' => $e->getMessage()
                ], 500);
            }
        }
        
        # GET AVAILABLE SIZES FOR A SPECIFIC VARIANT
        public function getVariantSizes(Request $request){
            try {
                $variantId = $request->variant_id;
                
                // Get available sizes with stock for this specific variant
                $sizes = DB::table('product_storage')
                    ->join('sizes', 'product_storage.size_id', '=', 'sizes.id')
                    ->where('product_storage.variant_id', $variantId)
                    ->where('product_storage.current_quantity', '>', 0)
                    ->where('sizes.status', 1)
                    ->select(
                        'sizes.id as size_id',
                        'sizes.size as size_name',
                        'product_storage.current_quantity'
                    )
                    ->orderBy('sizes.id')
                    ->get();
                
                return response()->json([
                    'success' => true,
                    'sizes' => $sizes
                ]);
                
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                    'error' => $e->getMessage()
                ], 500);
            }
        }
    }
?>