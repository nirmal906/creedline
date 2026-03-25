<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Http;
class PincodeOfferController extends Controller{
    public function index(Request $request){
        try{
            return view('admin.pincodeOffer.pincodeOffer');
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
            if ($request->ajax()) {
                $locale = app()->getLocale();
                $data   = DB::table('pincode_offers')
                    ->select(
                        'id',
                        'title_en',
                        'title_ar',
                        'description_en',
                        'description_ar',
                        'pincodes',
                        'offer_type',
                        'offer_value',
                        'min_order_amount',
                        'max_discount',
                        'start_date',
                        'end_date',
                        'display_order',
                        'is_active'
                    )
                    ->where('status', 1)
                    ->orderBy('display_order', 'asc')
                    ->orderBy('id', 'desc');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('title', function ($row) use ($locale) {
                        return $locale === 'ar' ? ($row->title_ar ?? $row->title_en) : ($row->title_en ?? $row->title_ar);
                    })
                    ->editColumn('description', function ($row) use ($locale) {
                        $desc = $locale === 'ar' ? ($row->description_ar ?? $row->description_en) : ($row->description_en ?? $row->description_ar);
                        return strlen($desc) > 50 ? substr($desc, 0, 50) . '...' : $desc;
                    })
                    ->editColumn('pincodes', function ($row) {
                        $pincodes = json_decode($row->pincodes, true);
                        $count    = count($pincodes);
                        $display  = implode(', ', array_slice($pincodes, 0, 3));
                        return $count > 3 ? $display . ' <span class="text-blue-600">+' . ($count - 3) . ' more</span>' : $display;
                    })
                    ->editColumn('offer_value', function ($row) {
                        if ($row->offer_type === 'percentage') {
                            return $row->offer_value . '%';
                        }
                        return '₹' . number_format($row->offer_value, 2);
                    })
                    ->editColumn('validity', function ($row) {
                        if ($row->start_date && $row->end_date) {
                            return date('d M Y', strtotime($row->start_date)) . ' - ' . date('d M Y', strtotime($row->end_date));
                        }
                        return '-';
                    })
                    ->editColumn('is_active', function ($row) {
                        $checked = $row->is_active ? 'checked' : '';
                        return '<label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer toggle-status" data-id="' . $row->id . '" ' . $checked . '>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[\'\'] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>';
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
                                        </svg>
                                        ' . __('messages.edit') . '
                                    </a>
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
                    ->rawColumns(['pincodes', 'is_active', 'action'])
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

    # SEARCH PINCODE FROM API
    public function searchPincode(Request $request)
    {
        try {
            $pincode = $request->pincode;
            
            if (!$pincode || !preg_match('/^\d{6}$/', $pincode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PIN code. Must be 6 digits.'
                ], 400);
            }
            
            // Try multiple methods to fetch data
            $response = $this->fetchPincodeData($pincode);
            
            if (!$response) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch PIN code details'
                ], 500);
            }
            
            $apiData = json_decode($response, true);
            $apiData = $apiData[0] ?? null;
            
            if (!$apiData || $apiData['Status'] === 'Error' || empty($apiData['PostOffice'])) {
                return response()->json([
                    'success' => false,
                    'message' => $apiData['Message'] ?? 'No data found for this PIN code'
                ], 404);
            }
            
            $postOffices = collect($apiData['PostOffice'])->map(function ($po) use ($pincode) {
                return [
                    'name' => $po['Name'] ?? '',
                    'pincode' => $pincode,
                    'branchType' => $po['BranchType'] ?? '',
                    'deliveryStatus' => $po['DeliveryStatus'] ?? '',
                    'district' => $po['District'] ?? '',
                    'state' => $po['State'] ?? '',
                    'region' => $po['Region'] ?? '',
                    'circle' => $po['Circle'] ?? '',
                    'country' => $po['Country'] ?? 'India'
                ];
            });
            
            return response()->json([
                'success' => true,
                'message' => $apiData['Message'] ?? 'PIN code found',
                'data' => $postOffices
            ]);
            
        } catch (Exception $e) {
            Log::error('Pincode Search Error', [
                'pincode' => $request->pincode ?? null,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }
    
    /**
     * Fetch pincode data using multiple methods with fallback
     */
    private function fetchPincodeData($pincode)
    {
        $url = "https://api.postalpincode.in/pincode/{$pincode}";
        
        // Method 1: Try Laravel HTTP with relaxed settings
        try {
            $response = Http::withOptions([
                'verify' => false,
                'timeout' => 10,
                'connect_timeout' => 5,
            ])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'Accept' => 'application/json',
            ])
            ->get($url);
            
            if ($response->successful()) {
                return $response->body();
            }
        } catch (Exception $e) {
            Log::warning('Laravel HTTP failed, trying cURL', ['error' => $e->getMessage()]);
        }
        
        // Method 2: Try cURL directly
        try {
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_HTTPHEADER => [
                    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Accept: application/json',
                ],
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200 && $response) {
                return $response;
            }
        } catch (Exception $e) {
            Log::warning('cURL failed, trying file_get_contents', ['error' => $e->getMessage()]);
        }
        
        // Method 3: Try file_get_contents as last resort
        try {
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => "User-Agent: Mozilla/5.0\r\nAccept: application/json\r\n",
                    'timeout' => 10,
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ]
            ]);
            
            $response = @file_get_contents($url, false, $context);
            
            if ($response) {
                return $response;
            }
        } catch (Exception $e) {
            Log::error('All methods failed', ['error' => $e->getMessage()]);
        }
        
        return null;
    }

    # SAVE FUNCTION
    public function save(Request $request){
        try{
            $locale = app()->getLocale();
            $rules = [
                'pincode_id' => 'nullable|integer|exists:pincode_offers,id',
                'title_en' => 'required|string|max:255',
                'title_ar' => 'nullable|string|max:255',
                'description_en' => 'nullable|string',
                'description_ar' => 'nullable|string',
                'pincodes' => 'required|array|min:1',
                'pincodes.*' => 'required|string|regex:/^\d{6}$/',
                'offer_type' => 'required|in:percentage,flat',
                'offer_value' => 'required|numeric|min:0',
                'min_order_amount' => 'nullable|numeric|min:0',
                'max_discount' => 'nullable|numeric|min:0',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'display_order' => 'nullable|integer|min:0',
            ];
            $messages = $locale === 'ar' ? [
                'title_en.required' => 'عنوان العرض بالإنجليزية مطلوب.',
                'pincodes.required' => 'يجب تحديد رمز بريدي واحد على الأقل.',
                'pincodes.*.regex' => 'يجب أن يكون الرمز البريدي مكونًا من 6 أرقام.',
                'offer_type.required' => 'نوع العرض مطلوب.',
                'offer_type.in' => 'نوع العرض يجب أن يكون نسبة مئوية أو مبلغ ثابت.',
                'offer_value.required' => 'قيمة العرض مطلوبة.',
                'offer_value.min' => 'قيمة العرض يجب أن تكون أكبر من أو تساوي 0.',
                'end_date.after_or_equal' => 'تاريخ الانتهاء يجب أن يكون بعد أو يساوي تاريخ البدء.',
            ] : [
                'title_en.required' => 'Offer title in English is required.',
                'pincodes.required' => 'At least one pincode must be selected.',
                'pincodes.*.regex' => 'Pincode must be 6 digits.',
                'offer_type.required' => 'Offer type is required.',
                'offer_type.in' => 'Offer type must be either percentage or flat amount.',
                'offer_value.required' => 'Offer value is required.',
                'offer_value.min' => 'Offer value must be greater than or equal to 0.',
                'end_date.after_or_equal' => 'End date must be after or equal to start date.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if($validator->fails()){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.validation_failed'),
                    'errors'  => $validator->errors()
                ], 422);
            }
            $validatedData = $validator->validated();
            $data = [
                'title_en' => $validatedData['title_en'],
                'title_ar' => $validatedData['title_ar'] ?? null,
                'description_en' => $validatedData['description_en'] ?? null,
                'description_ar' => $validatedData['description_ar'] ?? null,
                'pincodes' => json_encode($validatedData['pincodes']),
                'offer_type' => $validatedData['offer_type'],
                'offer_value' => $validatedData['offer_value'],
                'min_order_amount' => $validatedData['min_order_amount'] ?? null,
                'max_discount' => $validatedData['max_discount'] ?? null,
                'start_date' => $validatedData['start_date'] ?? null,
                'end_date' => $validatedData['end_date'] ?? null,
                'display_order' => $validatedData['display_order'] ?? 0,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'status' => 1,
                'updated_at' => now(),
            ];
            if(!empty($validatedData['pincode_id'])){
                DB::table('pincode_offers')->where('id', $validatedData['pincode_id'])->update($data);
                return response()->json([
                    'success' => true,
                    'message' => __('messages.offer_updated')
                ], 200);
            }else{
                $data['created_at'] = now();
                DB::table('pincode_offers')->insert($data);
                return response()->json([
                    'success' => true,
                    'message' => __('messages.offer_saved')
                ], 200);
            }
        }catch(Exception $e){
            return response()->json([
                'success' => false,
                'message' => __('messages.error_occurred'),
                'errors' => [$e->getMessage()]
            ], 500);
        }
    }

    # EDIT
    public function edit(Request $request)
    {
        try {
            $id = $request->id;
            $offer = DB::table('pincode_offers')
                ->select(
                    'id',
                    'title_en',
                    'title_ar',
                    'description_en',
                    'description_ar',
                    'pincodes',
                    'offer_type',
                    'offer_value',
                    'min_order_amount',
                    'max_discount',
                    'start_date',
                    'end_date',
                    'display_order',
                    'is_active'
                )
                ->where('id', $id)
                ->first();

            if (!$offer) {
                return response()->json(['success' => false, 'message' => __('messages.offer_not_found')], 404);
            }

            $offer->pincodes = json_decode($offer->pincodes, true);

            return response()->json(['success' => true, 'data' => $offer]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }

    # DELETE
    public function delete(Request $request)
    {
        try {
            $id = $request->id;
            $offer = DB::table('pincode_offers')->where('id', $id)->first();

            if (!$offer) {
                return response()->json(['success' => false, 'message' => __('messages.offer_not_found')], 404);
            }

            DB::table('pincode_offers')->where('id', $id)->update([
                'status' => 0,
                'deleted_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => __('messages.offer_deleted')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }

    # TOGGLE STATUS
    public function toggleStatus(Request $request)
    {
        try {
            $id = $request->id;
            $offer = DB::table('pincode_offers')->where('id', $id)->first();

            if (!$offer) {
                return response()->json(['success' => false, 'message' => __('messages.offer_not_found')], 404);
            }

            $newStatus = $offer->is_active ? 0 : 1;
            DB::table('pincode_offers')->where('id', $id)->update(['is_active' => $newStatus]);

            return response()->json([
                'success' => true,
                'message' => __('messages.status_updated')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }
}