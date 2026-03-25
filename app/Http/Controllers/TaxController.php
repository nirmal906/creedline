<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Validator;
    class TaxController extends Controller{
        public function index(Request $request){
            return view('admin.tax.tax');
        }

        # DATATABLE
        public function datatable(Request $request){
            try{
                if($request->ajax()){
                    $locale = app()->getLocale(); 
                    $data   = DB::table('tax')
                        ->select('id',DB::raw("COALESCE(tax_name_{$locale}, tax_name_en) as tax_name"),
                            'percentage',
                            'price',
                            'tax_type',
                            'active_status'
                        )
                        ->where('status', 1)
                        ->orderBy('id', 'desc');
                    return DataTables::of($data)
                        ->addIndexColumn()
                        ->editColumn('tax_type', function ($row){
                            return ucfirst($row->tax_type);
                        })
                        ->editColumn('active_status', function ($row){
                            return $row->active_status ? __('messages.active') : __('messages.inactive');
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
                        ->rawColumns(['action'])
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
                    'tax_id'        => 'nullable|integer|exists:tax,id',
                    'tax_name_en'   => 'required|string|max:255',
                    'tax_name_ar'   => 'required|string|max:255',
                    'tax_type'      => 'required|in:percentage,price',
                    'percentage'    => 'nullable|numeric|min:0|max:99',
                    'price'         => 'nullable|numeric|min:0',
                    'active_status' => 'required|in:0,1',
                ];

                # Define localized validation messages
                $messages = $locale === 'ar' ? [
                    'tax_id.integer'         => 'معرف الضريبة يجب أن يكون عددًا صحيحًا.',
                    'tax_id.exists'          => 'الضريبة غير موجودة.',
                    'tax_name_en.required'   => 'اسم الضريبة بالإنجليزية مطلوب.',
                    'tax_name_en.string'     => 'اسم الضريبة بالإنجليزية يجب أن يكون نصًا.',
                    'tax_name_en.max'        => 'اسم الضريبة بالإنجليزية يجب ألا يتجاوز 255 حرفًا.',
                    'tax_name_ar.required'   => 'اسم الضريبة بالعربية مطلوب.',
                    'tax_name_ar.string'     => 'اسم الضريبة بالعربية يجب أن يكون نصًا.',
                    'tax_name_ar.max'        => 'اسم الضريبة بالعربية يجب ألا يتجاوز 255 حرفًا.',
                    'tax_type.required'      => 'نوع الضريبة مطلوب.',
                    'tax_type.in'            => 'نوع الضريبة يجب أن يكون إما نسبة مئوية أو سعر ثابت.',
                    'percentage.required'    => 'النسبة المئوية مطلوبة عندما يكون نوع الضريبة نسبة مئوية.',
                    'percentage.numeric'     => 'النسبة المئوية يجب أن تكون رقمًا.',
                    'percentage.min'         => 'النسبة المئوية يجب ألا تقل عن 0.',
                    'percentage.max'         => 'النسبة المئوية يجب ألا تتجاوز 99.',
                    'price.required'         => 'السعر مطلوب عندما يكون نوع الضريبة سعر ثابت.',
                    'price.numeric'          => 'السعر يجب أن يكون رقمًا.',
                    'price.min'              => 'السعر يجب ألا يقل عن 0.',
                    'active_status.required' => 'حالة التفعيل مطلوبة.',
                    'active_status.in'       => 'حالة التفعيل يجب أن تكون إما مفعل أو غير مفعل.',
                ] : [
                    'tax_id.integer'         => 'Tax ID must be an integer.',
                    'tax_id.exists'          => 'Tax does not exist.',
                    'tax_name_en.required'   => 'Tax name in English is required.',
                    'tax_name_en.string'     => 'Tax name in English must be a string.',
                    'tax_name_en.max'        => 'Tax name in English must not exceed 255 characters.',
                    'tax_name_ar.required'   => 'Tax name in Arabic is required.',
                    'tax_name_ar.string'     => 'Tax name in Arabic must be a string.',
                    'tax_name_ar.max'        => 'Tax name in Arabic must not exceed 255 characters.',
                    'tax_type.required'      => 'Tax type is required.',
                    'tax_type.in'            => 'Tax type must be either percentage or price.',
                    'percentage.required'    => 'Percentage is required when tax type is percentage.',
                    'percentage.numeric'     => 'Percentage must be a number.',
                    'percentage.min'         => 'Percentage must be at least 0.',
                    'percentage.max'         => 'Percentage must not exceed 99.',
                    'price.required'         => 'Price is required when tax type is price.',
                    'price.numeric'          => 'Price must be a number.',
                    'price.min'              => 'Price must be at least 0.',
                    'active_status.required' => 'Active status is required.',
                    'active_status.in'       => 'Active status must be either active or inactive.',
                ];
                $validator = Validator::make($request->all(), $rules, $messages);
                # Custom validation for tax_type dependencies
                $validator->after(function ($validator) use ($request){
                    $taxType = $request->input('tax_type');
                    if($taxType === 'percentage' && is_null($request->input('percentage'))){
                        $validator->errors()->add('percentage', __('messages.percentage_required', [], app()->getLocale()));
                    }
                    if($taxType === 'price' && is_null($request->input('price'))){
                        $validator->errors()->add('price', __('messages.price_required', [], app()->getLocale()));
                    }
                });

                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.validation_failed'),
                        'errors'  => $validator->errors()
                    ], 422);
                }

                $validatedData = $validator->validated();
                $userId = Auth::id();

                # Set percentage or price to null based on tax_type
                if($validatedData['tax_type'] === 'percentage'){
                    $validatedData['price'] = null;
                }else{
                    $validatedData['percentage'] = null;
                }
                if(!empty($validatedData['tax_id'])){
                    $updateData = [
                        'tax_name_en'   => $validatedData['tax_name_en'],
                        'tax_name_ar'   => $validatedData['tax_name_ar'],
                        'tax_type'      => $validatedData['tax_type'],
                        'percentage'    => $validatedData['percentage'],
                        'price'         => $validatedData['price'],
                        'active_status' => $validatedData['active_status'],
                        'updated_at'    => now(),
                        'updated_by'    => $userId,
                    ];
                    DB::table('tax')
                        ->where('id', $validatedData['tax_id'])
                        ->update($updateData);
                    $message = __('messages.tax_updated');
                }else{
                    $insertData = [
                        'tax_name_en'   => $validatedData['tax_name_en'],
                        'tax_name_ar'   => $validatedData['tax_name_ar'],
                        'tax_type'      => $validatedData['tax_type'],
                        'percentage'    => $validatedData['percentage'],
                        'price'         => $validatedData['price'],
                        'active_status' => $validatedData['active_status'],
                        'created_by'    => $userId,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ];
                    DB::table('tax')->insert($insertData);
                    $message = __('messages.tax_saved');
                }
                return response()->json(['success' => true, 'message' => $message], 200);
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
                $item = DB::table('tax')
                    ->select('id','tax_name_en','tax_name_ar',
                        'tax_type','percentage','price','active_status'
                    )
                    ->where('id', $request->id)
                    ->first();
                if(!$item){
                    return response()->json(['success' => false, 'message' => __('messages.tax_not_found')], 404);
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
                $item = DB::table('tax')->where('id', $request->id)->first();
                if(!$item){
                    return response()->json(['success' => false, 'message' => __('messages.tax_not_found')], 404);
                }
                DB::table('tax')->where('id', $request->id)->update([
                    'status' => 0,
                    'deleted_at' => now(),
                ]);
                return response()->json(['success' => true, 'message' => __('messages.tax_deleted')]);
            }catch(Exception $e){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }
    }
?>