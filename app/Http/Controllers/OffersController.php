<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Facades\Validator;
    use Exception;
    class OffersController extends Controller{
        public function index(Request $request){
            try{
                return view('admin.offers.offers');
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
                    $data   = DB::table('offers')
                        ->select(
                            'id',
                            DB::raw("COALESCE(title_{$locale}, title_en) as title"),
                            DB::raw("COALESCE(description_{$locale}, description_en) as description"),
                            'offer_image',
                            'is_active',
                            'display_order'
                        )
                        ->where('status', 1)
                        ->orderBy('display_order', 'asc')
                        ->orderBy('id', 'desc');
                    return DataTables::of($data)
                        ->addIndexColumn()
                        ->editColumn('offer_image', function($row){
                            if($row->offer_image){
                                return '<img src="' . asset('images/offers/' . $row->offer_image) . '" class="w-10 h-10 rounded-lg object-cover" />';
                            }else{
                                return null;
                            }
                        })
                        ->editColumn('is_active', function($row){
                            $checked = $row->is_active ? 'checked' : '';
                            return '<label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer toggle-status" data-id="'.$row->id.'" '.$checked.'>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[\'\'] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>';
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
                        ->rawColumns(['offer_image', 'is_active', 'action'])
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
        public function save(Request $request){
            try {
                $locale = app()->getLocale();
                $rules = [
                    'offer_id' => 'nullable|integer|exists:offers,id',
                    'title_en' => 'required|string|max:255',
                    'title_ar' => 'required|string|max:255',
                    'description_en' => 'nullable|string',
                    'description_ar' => 'nullable|string',
                    'display_order' => 'nullable|integer|min:0',
                    'is_active' => 'nullable',
                ];
                if(!$request->filled('offer_id')) {
                    $rules['offer_image'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                }else{
                    $rules['offer_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                }
                $messages = $locale === 'ar' ? [
                    'offer_id.integer' => 'معرف العرض يجب أن يكون عددًا صحيحًا.',
                    'offer_id.exists' => 'العرض غير موجود.',
                    'title_en.required' => 'عنوان العرض بالإنجليزية مطلوب.',
                    'title_en.string' => 'عنوان العرض بالإنجليزية يجب أن يكون نصًا.',
                    'title_en.max' => 'عنوان العرض بالإنجليزية يجب ألا يتجاوز 255 حرفًا.',
                    'title_ar.required' => 'عنوان العرض بالعربية مطلوب.',
                    'title_ar.string' => 'عنوان العرض بالعربية يجب أن يكون نصًا.',
                    'title_ar.max' => 'عنوان العرض بالعربية يجب ألا يتجاوز 255 حرفًا.',
                    'description_en.string' => 'الوصف بالإنجليزية يجب أن يكون نصًا.',
                    'description_ar.string' => 'الوصف بالعربية يجب أن يكون نصًا.',
                    'display_order.integer' => 'ترتيب العرض يجب أن يكون عددًا صحيحًا.',
                    'display_order.min' => 'ترتيب العرض يجب أن يكون صفر أو أكثر.',
                    'offer_image.required' => 'صورة العرض مطلوبة عند إنشاء عرض جديد.',
                    'offer_image.image' => 'يجب أن تكون صورة العرض صورة صالحة.',
                    'offer_image.mimes' => 'صورة العرض يجب أن تكون بصيغة jpeg، png، jpg، gif، أو svg.',
                    'offer_image.max' => 'صورة العرض يجب ألا تتجاوز 2 ميجابايت.',
                ] : [
                    'offer_id.integer' => 'Offer ID must be an integer.',
                    'offer_id.exists' => 'Offer does not exist.',
                    'title_en.required' => 'Offer title in English is required.',
                    'title_en.string' => 'Offer title in English must be a string.',
                    'title_en.max' => 'Offer title in English must not exceed 255 characters.',
                    'title_ar.required' => 'Offer title in Arabic is required.',
                    'title_ar.string' => 'Offer title in Arabic must be a string.',
                    'title_ar.max' => 'Offer title in Arabic must not exceed 255 characters.',
                    'description_en.string' => 'Description in English must be a string.',
                    'description_ar.string' => 'Description in Arabic must be a string.',
                    'display_order.integer' => 'Display order must be an integer.',
                    'display_order.min' => 'Display order must be zero or greater.',
                    'offer_image.required' => 'Offer image is required when creating a new offer.',
                    'offer_image.image' => 'Offer image must be a valid image.',
                    'offer_image.mimes' => 'Offer image must be of type jpeg, png, jpg, gif, or svg.',
                    'offer_image.max' => 'Offer image must not exceed 2MB.',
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
                # Handle image upload
                if ($request->hasFile('offer_image') && $request->file('offer_image')->isValid()) {
                    $file = $request->file('offer_image');
                    $filename = uniqid() . '-' . Str::slug($validatedData['title_en']) . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path('images/offers');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0775, true);
                    }
                    $file->move($destinationPath, $filename);
                    $imagePath = $filename;
                }
                # Update or insert offer
                if (!empty($validatedData['offer_id'])) {
                    $updateData = [
                        'title_en' => $validatedData['title_en'],
                        'title_ar' => $validatedData['title_ar'],
                        'description_en' => $validatedData['description_en'] ?? null,
                        'description_ar' => $validatedData['description_ar'] ?? null,
                        'display_order' => $validatedData['display_order'] ?? 0,
                        'is_active' => $request->has('is_active') ? 1 : 0,
                        'updated_at' => now(),
                    ];
                    if ($imagePath) {
                        $updateData['offer_image'] = $imagePath;
                    }
                    DB::table('offers')->where('id', $validatedData['offer_id'])->update($updateData);
                    return response()->json([
                        'success' => true,
                        'message' => __('messages.offer_updated')
                    ], 200);
                } else {
                    DB::table('offers')->insert([
                        'title_en' => $validatedData['title_en'],
                        'title_ar' => $validatedData['title_ar'],
                        'description_en' => $validatedData['description_en'] ?? null,
                        'description_ar' => $validatedData['description_ar'] ?? null,
                        'offer_image' => $imagePath,
                        'display_order' => $validatedData['display_order'] ?? 0,
                        'is_active' => $request->has('is_active') ? 1 : 0,
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    return response()->json([
                        'success' => true,
                        'message' => __('messages.offer_saved')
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
                $offer = DB::table('offers')
                    ->select('id', 'title_en', 'title_ar', 'description_en', 'description_ar', 'offer_image', 'display_order', 'is_active')
                    ->where('id', $id)
                    ->first();
                if(!$offer){
                    return response()->json(['success' => false, 'message' => __('messages.offer_not_found')], 404);
                }
                return response()->json(['success' => true, 'data' => $offer]);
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
                $offer = DB::table('offers')->where('id', $id)->first();
                if(!$offer){
                    return response()->json(['success' => false, 'message' => __('messages.offer_not_found')], 404);
                }
                DB::table('offers')->where('id', $id)->update([
                    'status' => 0,
                    'deleted_at' => now(),
                ]);
                return response()->json([
                    'success' => true, 
                    'message' => __('messages.offer_deleted')
                ]);
            }catch(Exception $e){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        # TOGGLE STATUS
        public function toggleStatus(Request $request){
            try{
                $id = $request->id;
                $offer = DB::table('offers')->where('id', $id)->first();
                if(!$offer){
                    return response()->json(['success' => false, 'message' => __('messages.offer_not_found')], 404);
                }
                $newStatus = $offer->is_active ? 0 : 1;
                DB::table('offers')->where('id', $id)->update([
                    'is_active' => $newStatus,
                    'updated_at' => now(),
                ]);
                return response()->json([
                    'success' => true, 
                    'message' => __('messages.status_updated')
                ]);
            }catch(Exception $e){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        # GET ACTIVE OFFERS FOR POPUP
        public function getActiveOffers(Request $request){
            try{
                $locale = app()->getLocale();
                $offers = DB::table('offers')
                    ->select(
                        'id',
                        DB::raw("COALESCE(title_{$locale}, title_en) as title"),
                        DB::raw("COALESCE(description_{$locale}, description_en) as description"),
                        'offer_image'
                    )
                    ->where('status', 1)
                    ->where('is_active', 1)
                    ->orderBy('display_order', 'asc')
                    ->get();
                
                return response()->json([
                    'success' => true,
                    'data' => $offers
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