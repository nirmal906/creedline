<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Facades\Validator;
    use Exception;
    class categoryController extends Controller{
        public function index(Request $request){
            try{
                return view('admin.category.category');
            }catch(Exception $e){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        # DATATABLE
        public function datatable(Request $request){
            try{
                if($request->ajax()){
                    $locale = app()->getLocale();
                    $data   = DB::table('category')
                        ->select('id',DB::raw("COALESCE(category_{$locale}, category_en) as category"),DB::raw("COALESCE(description_{$locale}, description_en) as description"),'category_image')
                        ->where('status', 1)
                        ->orderBy('id', 'desc');
                    return DataTables::of($data)
                        ->addIndexColumn()
                        ->editColumn('category_image', function($row){
                            if($row->category_image){
                                return '<img src="' . asset('images/category/' . $row->category_image) . '" class="w-10 h-10 rounded-full object-cover" />';
                            }else{
                                return null;
                            }
                        })
                        ->addColumn('action', function ($row){
                            return '
                                <div class="relative">
                                    <button class="text-gray-700 focus:outline-none action-btn" id="action-' . $row->id . '">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                        </svg>
                                    </button>
                                    <div id="actions-' . $row->id . '" class="action-dropdown hidden">
                                        <!-- Edit Action -->
                                        <a href="javascript:void(0);" class="edit-item flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-blue-100" data-id="' . $row->id . '">
                                             <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                            </svg> ' . __('messages.edit') . '
                                        </a>
                                        <!-- Delete Action -->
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
                        ->rawColumns(['category_image', 'action'])
                        ->make(true);
                }
                abort(403, 'Unauthorized');
            }catch(Exception $e){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        # SAVE FUNCTION
        public function save(Request $request)
        {
            try {
                $locale = app()->getLocale();
                $rules = [
                    'category_id' => 'nullable|integer|exists:category,id',
                    'category_en' => [
                        'required',
                        'string',
                        'max:255',
                        function ($attribute, $value, $fail) use ($request, $locale) {
                            $baseSlug = Str::slug($value ?? $request->category_ar ?? 'category-' . time());
                            $query = DB::table('category')->where('slug', $baseSlug);
                            if ($request->filled('category_id')) {
                                $query->where('id', '!=', $request->category_id);
                            }
                            if ($query->exists()) {
                                // Use the message directly from the $messages array
                                $message = $locale === 'ar' 
                                    ? 'اسم الفئة بالإنجليزية ينتج عنه رابط غير فريد. الرجاء اختيار اسم مختلف.'
                                    : 'The category name in English results in a non-unique slug. Please choose a different name.';
                                $fail($message);
                            }
                        },
                    ],
                    'category_ar' => 'required|string|max:255',
                    'description_en' => 'nullable|string|max:255',
                    'description_ar' => 'nullable|string|max:255',
                ];
                if (!$request->filled('category_id')) {
                    $rules['category_image'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                } else {
                    $rules['category_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                }
        
                # Define localized validation messages
                $messages = $locale === 'ar' ? [
                    'category_id.integer' => 'معرف الفئة يجب أن يكون عددًا صحيحًا.',
                    'category_id.exists' => 'الفئة غير موجودة.',
                    'category_en.required' => 'اسم الفئة بالإنجليزية مطلوب.',
                    'category_en.string' => 'اسم الفئة بالإنجليزية يجب أن يكون نصًا.',
                    'category_en.max' => 'اسم الفئة بالإنجليزية يجب ألا يتجاوز 255 حرفًا.',
                    'category_ar.required' => 'اسم الفئة بالعربية مطلوب.',
                    'category_ar.string' => 'اسم الفئة بالعربية يجب أن يكون نصًا.',
                    'category_ar.max' => 'اسم الفئة بالعربية يجب ألا يتجاوز 255 حرفًا.',
                    'description_en.string' => 'الوصف بالإنجليزية يجب أن يكون نصًا.',
                    'description_en.max' => 'الوصف بالإنجليزية يجب ألا يتجاوز 255 حرفًا.',
                    'description_ar.string' => 'الوصف بالعربية يجب أن يكون نصًا.',
                    'description_ar.max' => 'الوصف بالعربية يجب ألا يتجاوز 255 حرفًا.',
                    'category_image.required' => 'صورة الفئة مطلوبة عند إنشاء فئة جديدة.',
                    'category_image.image' => 'يجب أن تكون صورة الفئة صورة صالحة.',
                    'category_image.mimes' => 'صورة الفئة يجب أن تكون بصيغة jpeg، png، jpg، gif، أو svg.',
                    'category_image.max' => 'صورة الفئة يجب ألا تتجاوز 2 ميجابايت.',
                    'category_en_not_unique' => 'اسم الفئة بالإنجليزية ينتج عنه رابط غير فريد. الرجاء اختيار اسم مختلف.', // Still defined for other rules
                ] : [
                    'category_id.integer' => 'Category ID must be an integer.',
                    'category_id.exists' => 'Category does not exist.',
                    'category_en.required' => 'Category name in English is required.',
                    'category_en.string' => 'Category name in English must be a string.',
                    'category_en.max' => 'Category name in English must not exceed 255 characters.',
                    'category_ar.required' => 'Category name in Arabic is required.',
                    'category_ar.string' => 'Category name in Arabic must be a string.',
                    'category_ar.max' => 'Category name in Arabic must not exceed 255 characters.',
                    'description_en.string' => 'Description in English must be a string.',
                    'description_en.max' => 'Description in English must not exceed 255 characters.',
                    'description_ar.string' => 'Description in Arabic must be a string.',
                    'description_ar.max' => 'Description in Arabic must not exceed 255 characters.',
                    'category_image.required' => 'Category image is required when creating a new category.',
                    'category_image.image' => 'Category image must be a valid image.',
                    'category_image.mimes' => 'Category image must be of type jpeg, png, jpg, gif, or svg.',
                    'category_image.max' => 'Category image must not exceed 2MB.',
                    'category_en_not_unique' => 'The category name in English results in a non-unique slug. Please choose a different name.', // Still defined for other rules
                ];
        
                # Validate the request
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
        
                # Handle image upload
                if ($request->hasFile('category_image') && $request->file('category_image')->isValid()) {
                    $file = $request->file('category_image');
                    $filename = uniqid() . '-' . Str::slug($validatedData['category_en']) . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path('images/category');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0775, true);
                    }
                    $file->move($destinationPath, $filename);
                    $imagePath = $filename;
                }
        
                # Generate slug (no counter, uniqueness enforced by validation)
                $slug = Str::slug($validatedData['category_en'] ?? $validatedData['category_ar'] ?? 'category-' . time());
        
                # Update or insert category
                if (!empty($validatedData['category_id'])) {
                    $updateData = [
                        'category_en' => $validatedData['category_en'],
                        'category_ar' => $validatedData['category_ar'],
                        'description_en' => $validatedData['description_en'] ?? null,
                        'description_ar' => $validatedData['description_ar'] ?? null,
                        'slug' => $slug,
                        'updated_at' => now(),
                    ];
                    if ($imagePath) {
                        $updateData['category_image'] = $imagePath;
                    }
                    DB::table('category')->where('id', $validatedData['category_id'])->update($updateData);
                    return response()->json([
                        'success' => true,
                        'message' => __('messages.category_updated')
                    ], 200);
                } else {
                    DB::table('category')->insert([
                        'category_en' => $validatedData['category_en'],
                        'category_ar' => $validatedData['category_ar'],
                        'description_en' => $validatedData['description_en'] ?? null,
                        'description_ar' => $validatedData['description_ar'] ?? null,
                        'category_image' => $imagePath,
                        'slug' => $slug,
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    return response()->json([
                        'success' => true,
                        'message' => __('messages.category_saved')
                    ], 200);
                }
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.error_occurred'),
                    'errors' => [$e->getMessage()]
                ], 500);
            }
        }

        # EDIT
        public function edit(Request $request){
            try{
                $id = $request->id;
                $category = DB::table('category')
                    ->select('id', 'category_en', 'category_ar', 'description_en', 'description_ar', 'category_image')
                    ->where('id', $id)
                    ->first();
                if(!$category){
                    return response()->json(['success' => false, 'message' => __('messages.category_not_found')], 404);
                }
                return response()->json(['success' => true, 'data' => $category]);
            }catch(Exception $e){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        # DELETE
        public function delete(Request $request){
            try{
                $id = $request->id;
                $category = DB::table('category')->where('id', $id)->first();
                if(!$category){
                    return response()->json(['success' => false, 'message' => __('messages.category_not_found')], 404);
                }
                DB::table('category')->where('id', $id)->update([
                    'status' => 0,
                    'deleted_at' => now(),
                ]);
                return response()->json([
                    'success' => true, 
                    'message' => __('messages.category_deleted')
                ]);
            }catch(Exception $e){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }
    }
?>