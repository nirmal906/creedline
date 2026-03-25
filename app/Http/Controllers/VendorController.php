<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Validation\Rule;
    use Illuminate\Support\Facades\Validator;
    class VendorController extends Controller{
        public function index(Request $request){
            return view('admin.vendor.vendor');
        }

        # DATATABLE
        public function datatable(Request $request){
            try{
                if($request->ajax()){
                    $locale = app()->getLocale(); 
                    $data = DB::table('vendor')
                        ->select('id',
                            DB::raw("COALESCE(vendorName_{$locale}, vendorName_en) as vendorName"),
                            'mobile','email','vendorImage'
                        )
                        ->where('status', 1)
                        ->where('role', 2)
                        ->orderBy('id', 'desc');
                    return DataTables::of($data)
                        ->addIndexColumn()
                        ->editColumn('vendorImage', function ($row){
                            if($row->vendorImage){
                                return '<img src="' . asset('images/vendor/' . $row->vendorImage) . '" class="w-10 h-10 rounded-full object-cover" />';
                            }
                            return '<span class="text-gray-400">' . __('messages.no_image') . '</span>';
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
                        ->rawColumns(['vendorImage', 'action'])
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

        # ADD/UPDATE
        public function save(Request $request){
            try{
                $locale = app()->getLocale();
                $rules  = [
                    'id' => 'nullable|integer|exists:vendor,id',
                    'vendorName_en' => 'required|string|max:255',
                    'vendorName_ar' => 'required|string|max:255',
                    'mobile' => [
                        'required',
                        'string',
                        'max:255',
                        Rule::unique('vendor', 'mobile')->ignore($request->input('id')),
                    ],
                    'email' => [
                        'required',
                        'email',
                        'max:255',
                        Rule::unique('vendor', 'email')->ignore($request->input('id')),
                    ],
                    'dateOfBirth' => 'required|date',
                    'role' => 'required|in:2',
                ];

                if(!$request->filled('id')){
                    $rules['vendorImage'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                }else{
                    $rules['vendorImage'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                }

                # Define localized validation messages
                $messages = $locale === 'ar' ? [
                    'id.integer'             => 'معرف البائع يجب أن يكون عددًا صحيحًا.',
                    'id.exists'              => 'البائع غير موجود.',
                    'vendorName_en.required' => 'اسم البائع بالإنجليزية مطلوب.',
                    'vendorName_en.string'   => 'اسم البائع بالإنجليزية يجب أن يكون نصًا.',
                    'vendorName_en.max'      => 'اسم البائع بالإنجليزية يجب ألا يتجاوز 255 حرفًا.',
                    'vendorName_ar.required' => 'اسم البائع بالعربية مطلوب.',
                    'vendorName_ar.string'   => 'اسم البائع بالعربية يجب أن يكون نصًا.',
                    'vendorName_ar.max'      => 'اسم البائع بالعربية يجب ألا يتجاوز 255 حرفًا.',
                    'mobile.required'        => 'رقم الهاتف مطلوب.',
                    'mobile.string'          => 'رقم الهاتف يجب أن يكون نصًا.',
                    'mobile.max'             => 'رقم الهاتف يجب ألا يتجاوز 255 حرفًا.',
                    'mobile.unique'          => 'رقم الهاتف مستخدم بالفعل.',
                    'email.required'         => 'البريد الإلكتروني مطلوب.',
                    'email.email'            => 'البريد الإلكتروني يجب أن يكون صالحًا.',
                    'email.max'              => 'البريد الإلكتروني يجب ألا يتجاوز 255 حرفًا.',
                    'email.unique'           => 'البريد الإلكتروني مستخدم بالفعل.',
                    'dateOfBirth.required'   => 'تاريخ الميلاد مطلوب.',
                    'dateOfBirth.date'       => 'تاريخ الميلاد يجب أن يكون تاريخًا صالحًا.',
                    'role.required'          => 'الدور مطلوب.',
                    'role.in'                => 'الدور يجب أن يكون 2.',
                    'vendorImage.required'   => 'صورة البائع مطلوبة عند إنشاء بائع جديد.',
                    'vendorImage.image'      => 'صورة البائع يجب أن تكون صورة صالحة.',
                    'vendorImage.mimes'      => 'صورة البائع يجب أن تكون بصيغة jpeg، png، jpg، gif، أو svg.',
                    'vendorImage.max'        => 'صورة البائع يجب ألا تتجاوز 2 ميجابايت.',
                ] : [
                    'id.integer'             => 'Vendor ID must be an integer.',
                    'id.exists'              => 'Vendor does not exist.',
                    'vendorName_en.required' => 'Vendor name in English is required.',
                    'vendorName_en.string'   => 'Vendor name in English must be a string.',
                    'vendorName_en.max'      => 'Vendor name in English must not exceed 255 characters.',
                    'vendorName_ar.required' => 'Vendor name in Arabic is required.',
                    'vendorName_ar.string'   => 'Vendor name in Arabic must be a string.',
                    'vendorName_ar.max'      => 'Vendor name in Arabic must not exceed 255 characters.',
                    'mobile.required'        => 'Mobile number is required.',
                    'mobile.string'          => 'Mobile number must be a string.',
                    'mobile.max'             => 'Mobile number must not exceed 255 characters.',
                    'mobile.unique'          => 'Mobile number is already in use.',
                    'email.required'         => 'Email is required.',
                    'email.email'            => 'Email must be a valid email address.',
                    'email.max'              => 'Email must not exceed 255 characters.',
                    'email.unique'           => 'Email is already in use.',
                    'dateOfBirth.required'   => 'Date of birth is required.',
                    'dateOfBirth.date'       => 'Date of birth must be a valid date.',
                    'role.required'          => 'Role is required.',
                    'role.in'                => 'Role must be 2.',
                    'vendorImage.required'   => 'Vendor image is required when creating a new vendor.',
                    'vendorImage.image'      => 'Vendor image must be a valid image.',
                    'vendorImage.mimes'      => 'Vendor image must be of type jpeg, png, jpg, gif, or svg.',
                    'vendorImage.max'        => 'Vendor image must not exceed 2MB.',
                ];

                # Validate the request
                $validator = Validator::make($request->all(), $rules, $messages);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.validation_failed'),
                        'errors'  => $validator->errors()
                    ], 422);
                }

                $validatedData = $validator->validated();
                $imagePath     = null;
                $userId        = Auth::id();

                # Handle image upload if it exists
                if($request->hasFile('vendorImage') && $request->file('vendorImage')->isValid()){
                    $file        = $request->file('vendorImage');
                    $filename    = uniqid() . '.' . $file->getClientOriginalExtension();
                    $destination = public_path('images/vendor');
                    if(!File::exists($destination)){
                        File::makeDirectory($destination, 0775, true);
                    }
                    $file->move($destination, $filename);
                    $imagePath = $filename;
                }

                # Generate password from vendorName_en (first 4 characters in lowercase) and year from dateOfBirth
                $namePart  = substr(strtolower($validatedData['vendorName_en']), 0, 4);
                $birthYear = date('Y', strtotime($validatedData['dateOfBirth']));
                $pass      = "$namePart$birthYear";
                $password  = Hash::make($pass);
                if(!empty($validatedData['id'])){
                    # Update vendor if ID exists
                    $updateData = [
                        'vendorName_en' => $validatedData['vendorName_en'],
                        'vendorName_ar' => $validatedData['vendorName_ar'],
                        'mobile'        => $validatedData['mobile'],
                        'email'         => $validatedData['email'],
                        'dateOfBirth'   => $validatedData['dateOfBirth'],
                        'role'          => $validatedData['role'],
                        'password'      => $password,
                        'updated_at'    => now(),
                        'updated_by'    => $userId,
                    ];
                    if($imagePath){
                        # Delete old image if it exists
                        $oldVendor = DB::table('vendor')->where('id', $validatedData['id'])->first();
                        if($oldVendor && $oldVendor->vendorImage){
                            $oldImagePath = public_path('images/vendor/' . $oldVendor->vendorImage);
                            if(File::exists($oldImagePath)){
                                File::delete($oldImagePath);
                            }
                        }
                        $updateData['vendorImage'] = $imagePath;
                    }
                    DB::table('vendor')->where('id', $validatedData['id'])->update($updateData);
                    return response()->json(['success' => true, 'message' => __('messages.vendor_updated')], 200);
                }else{
                    # Insert new vendor
                    $insertData = [
                        'vendorName_en' => $validatedData['vendorName_en'],
                        'vendorName_ar' => $validatedData['vendorName_ar'],
                        'mobile'        => $validatedData['mobile'],
                        'email'         => $validatedData['email'],
                        'dateOfBirth'   => $validatedData['dateOfBirth'],
                        'role'          => $validatedData['role'],
                        'password'      => $password,
                        'vendorImage'   => $imagePath,
                        'created_by'    => $userId,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ];
                    DB::table('vendor')->insert($insertData);
                    return response()->json(['success' => true, 'message' => __('messages.vendor_saved')], 200);
                }
            }catch(Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        # EDIT
        public function edit(Request $request){
            try{
                $item = DB::table('vendor')
                    ->select(
                        'id','vendorName_en','vendorName_ar',
                        'mobile','email','dateOfBirth',
                        'role','vendorImage'
                    )
                    ->where('id', $request->id)
                    ->first();
                if(!$item){
                    return response()->json(['success' => false, 'message' => __('messages.vendor_not_found')], 404);
                }
                return response()->json(['success' => true, 'data' => $item]);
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
                $item = DB::table('vendor')->where('id', $request->id)->first();
                if(!$item){
                    return response()->json(['success' => false, 'message' => __('messages.vendor_not_found')], 404);
                }
                # Delete image if it exists
                if($item->vendorImage){
                    $imagePath = public_path('images/vendor/' . $item->vendorImage);
                    if(File::exists($imagePath)){
                        File::delete($imagePath);
                    }
                }
                DB::table('vendor')->where('id', $request->id)->update([
                    'status' => 0,
                    'deleted_at' => now(),
                ]);
                return response()->json(['success' => true, 'message' => __('messages.vendor_deleted')]);
            }catch(Exception $e){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }
    }