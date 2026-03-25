<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Validator;
    class SubCategoryController extends Controller{
        public function index(Request $request){
            try{
                $locale = app()->getLocale();
                $categoryData = DB::table('category')
                    ->where('status', 1)
                    ->select('id', DB::raw("COALESCE(category_{$locale},category_en) as category"))
                    ->get();
                $sizeTypes = DB::table('size_types')
                    ->where('status', 1)
                    ->select('id', DB::raw("COALESCE(name_{$locale}, name_en) as name_en"))
                    ->get();
                return view('admin.subCategory.subCategory', compact('categoryData', 'sizeTypes'));
            }catch(Exception $e){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        # DATATABLE
        public function datatable(Request $request){
            try {
                if ($request->ajax()) {
                    $locale = app()->getLocale();
                    $data = DB::table('subCategory')
                        ->leftJoin('size_types', 'subCategory.size_type_id', '=', 'size_types.id')
                        ->select(
                            'subCategory.id',
                            DB::raw("COALESCE(subCategory.subCategory_{$locale}, subCategory.subCategory_en) as subCategory"),
                            DB::raw("COALESCE(size_types.name_{$locale}, size_types.name_en) as size_type"),
                            'subCategory.image',
                            'subCategory.category'
                        )
                        ->where('subCategory.status', 1)
                        ->orderBy('subCategory.id', 'desc');
                    return DataTables::of($data)
                        ->addIndexColumn()
                        ->editColumn('image', function ($row) {
                            if ($row->image) {
                                return '<img src="' . asset('images/subCategory/' . $row->image) . '" class="w-10 h-10 rounded-full object-cover" />';
                            }
                            return null;
                        })
                        ->addColumn('action', function ($row) {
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
                        ->rawColumns(['image', 'action'])
                        ->make(true);
                }
                abort(403, 'Unauthorized');
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        public function save(Request $request)
        {
            try {
                $locale = app()->getLocale();
                $rules = [
                    'sub_category_id' => 'nullable|integer|exists:subCategory,id',
                    'subCategory_en' => [
                        'required',
                        'string',
                        'max:255',
                        function ($attribute, $value, $fail) use ($request, $locale) {
                            $baseSlug = Str::slug($value ?? $request->subCategory_ar ?? 'subcategory-' . time());
                            $query = DB::table('subCategory')->where('slug', $baseSlug);
                            if ($request->filled('sub_category_id')) {
                                $query->where('id', '!=', $request->sub_category_id);
                            }
                            if ($query->exists()) {
                                $message = $locale === 'ar'
                                    ? 'اسم الفئة الفرعية بالإنجليزية ينتج عنه رابط غير فريد. الرجاء اختيار اسم مختلف.'
                                    : 'The subcategory name in English results in a non-unique slug. Please choose a different name.';
                                $fail($message);
                            }
                        },
                    ],
                    'subCategory_ar' => 'required|string|max:255',
                    'description_en' => 'nullable|string|max:255',
                    'description_ar' => 'nullable|string|max:255',
                    'category' => 'required|integer|exists:category,id',
                    'size_type_id' => 'required|integer|exists:size_types,id',
                ];
                if (!$request->filled('sub_category_id')) {
                    $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                } else {
                    $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                }
    
                $messages = $locale === 'ar' ? [
                    'sub_category_id.integer' => 'معرف الفئة الفرعية يجب أن يكون عددًا صحيحًا.',
                    'sub_category_id.exists' => 'الفئة الفرعية غير موجودة.',
                    'subCategory_en.required' => 'اسم الفئة الفرعية بالإنجليزية مطلوب.',
                    'subCategory_en.string' => 'اسم الفئة الفرعية بالإنجليزية يجب أن يكون نصًا.',
                    'subCategory_en.max' => 'اسم الفئة الفرعية بالإنجليزية يجب ألا يتجاوز 255 حرفًا.',
                    'subCategory_ar.required' => 'اسم الفئة الفرعية بالعربية مطلوب.',
                    'subCategory_ar.string' => 'اسم الفئة الفرعية بالعربية يجب أن يكون نصًا.',
                    'subCategory_ar.max' => 'اسم الفئة الفرعية بالعربية يجب ألا يتجاوز 255 حرفًا.',
                    'description_en.string' => 'الوصف بالإنجليزية يجب أن يكون نصًا.',
                    'description_en.max' => 'الوصف بالإنجليزية يجب ألا يتجاوز 255 حرفًا.',
                    'description_ar.string' => 'الوصف بالعربية يجب أن يكون نصًا.',
                    'description_ar.max' => 'الوصف بالعربية يجب ألا يتجاوز 255 حرفًا.',
                    'category.required' => 'الفئة مطلوبة.',
                    'category.integer' => 'معرف الفئة يجب أن يكون عددًا صحيحًا.',
                    'category.exists' => 'الفئة المحددة غير موجودة.',
                    'size_type_id.required' => 'نوع المقاس مطلوب.',
                    'size_type_id.integer' => 'معرف نوع المقاس يجب أن يكون عددًا صحيحًا.',
                    'size_type_id.exists' => 'نوع المقاس المحدد غير موجود.',
                    'image.required' => 'صورة الفئة الفرعية مطلوبة عند إنشاء فئة فرعية جديدة.',
                    'image.image' => 'يجب أن تكون صورة الفئة الفرعية صورة صالحة.',
                    'image.mimes' => 'صورة الفئة الفرعية يجب أن تكون بصيغة jpeg، png، jpg، gif، أو svg.',
                    'image.max' => 'صورة الفئة الفرعية يجب ألا تتجاوز 2 ميجابايت.',
                ] : [
                    'sub_category_id.integer' => 'Subcategory ID must be an integer.',
                    'sub_category_id.exists' => 'Subcategory does not exist.',
                    'subCategory_en.required' => 'Subcategory name in English is required.',
                    'subCategory_en.string' => 'Subcategory name in English must be a string.',
                    'subCategory_en.max' => 'Subcategory name in English must not exceed 255 characters.',
                    'subCategory_ar.required' => 'Subcategory name in Arabic is required.',
                    'subCategory_ar.string' => 'Subcategory name in Arabic must be a string.',
                    'subCategory_ar.max' => 'Subcategory name in Arabic must not exceed 255 characters.',
                    'description_en.string' => 'Description in English must be a string.',
                    'description_en.max' => 'Description in English must not exceed 255 characters.',
                    'description_ar.string' => 'Description in Arabic must be a string.',
                    'description_ar.max' => 'Description in Arabic must not exceed 255 characters.',
                    'category.required' => 'Category is required.',
                    'category.integer' => 'Category ID must be an integer.',
                    'category.exists' => 'Selected category does not exist.',
                    'size_type_id.required' => 'Size type is required.',
                    'size_type_id.integer' => 'Size type ID must be an integer.',
                    'size_type_id.exists' => 'Selected size type does not exist.',
                    'image.required' => 'Subcategory image is required when creating a new subcategory.',
                    'image.image' => 'Subcategory image must be a valid image.',
                    'image.mimes' => 'Subcategory image must be of type jpeg, png, jpg, gif, or svg.',
                    'image.max' => 'Subcategory image must not exceed 2MB.',
                ];
    
                $validator = Validator::make($request->all(), $rules, $messages);
                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.validation_failed'),
                        'errors' => $validator->errors()
                    ], 422);
                }
    
                $validatedData = $validator->validated();
                $imagePath = null;
    
                if ($request->hasFile('image') && $request->file('image')->isValid()) {
                    $file = $request->file('image');
                    $filename = uniqid() . '-' . Str::slug($validatedData['subCategory_en']) . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path('images/subCategory');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0775, true);
                    }
                    $file->move($destinationPath, $filename);
                    $imagePath = $filename;
                }
    
                $slug = Str::slug($validatedData['subCategory_en'] ?? $validatedData['subCategory_ar'] ?? 'subcategory-' . time());
    
                if (!empty($validatedData['sub_category_id'])) {
                    $updateData = [
                        'subCategory_en' => $validatedData['subCategory_en'],
                        'subCategory_ar' => $validatedData['subCategory_ar'],
                        'description_en' => $validatedData['description_en'] ?? null,
                        'description_ar' => $validatedData['description_ar'] ?? null,
                        'category' => $validatedData['category'],
                        'size_type_id' => $validatedData['size_type_id'],
                        'slug' => $slug,
                        'updated_at' => now(),
                    ];
                    if ($imagePath) {
                        $updateData['image'] = $imagePath;
                    }
                    DB::table('subCategory')->where('id', $validatedData['sub_category_id'])->update($updateData);
                    return response()->json(['success' => true, 'message' => __('messages.subcategory_updated')], 200);
                } else {
                    DB::table('subCategory')->insert([
                        'subCategory_en' => $validatedData['subCategory_en'],
                        'subCategory_ar' => $validatedData['subCategory_ar'],
                        'description_en' => $validatedData['description_en'] ?? null,
                        'description_ar' => $validatedData['description_ar'] ?? null,
                        'category' => $validatedData['category'],
                        'size_type_id' => $validatedData['size_type_id'],
                        'image' => $imagePath,
                        'slug' => $slug,
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    return response()->json(['success' => true, 'message' => __('messages.subcategory_saved')], 200);
                }
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.error_occurred'),
                    'errors' => [$e->getMessage()]
                ], 500);
            }
        }
    
        public function edit(Request $request)
        {
            try {
                $id = $request->id;
                $subCategory = DB::table('subCategory')
                    ->select('id', 'subCategory_en', 'subCategory_ar', 'description_en', 'description_ar', 'image', 'category', 'size_type_id')
                    ->where('id', $id)
                    ->first();
                if (!$subCategory) {
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.subcategory_not_found')
                    ], 404);
                }
                return response()->json([
                    'success' => true,
                    'data' => $subCategory
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.error_occurred'),
                    'errors' => [$e->getMessage()]
                ], 500);
            }
        }
    
        public function delete(Request $request)
        {
            try {
                $id = $request->id;
                $subCategory = DB::table('subCategory')->where('id', $id)->first();
                if (!$subCategory) {
                    return response()->json(['success' => false, 'message' => __('messages.subcategory_not_found')], 404);
                }
                DB::table('subCategory')->where('id', $id)->update([
                    'status' => 0,
                    'deleted_at' => now(),
                ]);
                return response()->json(['success' => true, 'message' => __('messages.subcategory_deleted')]);
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }
    }
?>