<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\App;
    use Yajra\DataTables\DataTables;
    use Carbon\Carbon;
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use Illuminate\Support\Facades\Validator;
    class actionController extends Controller{

        # CONTACT US DATATABLE
        public function contactusDatatable(Request $request){
            try{
                if($request->ajax()){
                    $data = DB::table('contact_us')
                        ->select('id', 'name', 'email', 'phone', 'subject', 'message')
                        ->orderBy('id', 'desc');
                    return DataTables::of($data)
                        ->addIndexColumn()
                        ->editColumn('message', function ($row) {
                            return \Str::limit($row->message, 50, '...'); // Truncate message to 50 characters
                        })
                        ->addColumn('action', function ($row) {
                            return '
                                <button class="view-details-btn text-blue-600 hover:text-blue-800" data-id="' . $row->id . '">
                                    ' . __('messages.view_details') . '
                                </button>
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

        # GET DETAILS
        public function getContactDetails(Request $request){
            try{
                $id = $request->id;
                $contact = DB::table('contact_us')
                    ->select('name', 'email', 'phone', 'subject', 'message')
                    ->where('id', $id)
                    ->first();
                if(!$contact){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.contact_not_found')
                    ], 404);
                }
                return response()->json([
                    'success' => true,
                    'data' => $contact
                ]);
            }catch(Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong')
                ], 500);
            }
        }

        # ADD/UPDATE CONTACT US
        public function saveContactus(Request $request){
            $validator = Validator::make($request->all(), [
                'name'    => 'required|string|max:255',
                'email'   => 'required|email|max:255',
                'phone'   => 'nullable|string|max:20',
                'subject' => 'required|string|max:255',
                'message' => 'required|string',
            ]);
            if($validator->fails()){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.validation_error'),
                    'errors'  => $validator->errors(),
                ], 422);
            }
            try{
                DB::table('contact_us')->insert([
                    'name'       => $request->name,
                    'email'      => $request->email,
                    'phone'      => $request->phone,
                    'subject'    => $request->subject,
                    'message'    => $request->message,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                return response()->json([
                    'success' => true,
                    'message' => __('messages.contact_saved'),
                ]);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # PRIVACY POLICY
        public function privacyPolicy(Request $request){
            $privacyPolicy = DB::table('companyInformation')
                ->where('status', 1)
                ->value('privacy_policy');
            return view('privacyPolicy', compact('privacyPolicy'));
        }

        # REFUND POLICY
        public function saveRefund(Request $request){
            $refundPolicy = DB::table('companyInformation')
                ->where('status', 1)
                ->value('refund_policy');
            return view('refundPolicy', compact('refundPolicy'));
        }

        # TERMS AND CONDITION
        public function saveTerms(Request $request){
            $terms = DB::table('companyInformation')
                ->where('status', 1)
                ->value('terms_conditions');
            return view('terms', compact('terms'));
        }

        # ABOUT US
        public function showAbout(Request $request){
            $aboutus = DB::table('companyInformation')
                ->where('status', 1)
                ->value('about_us') ?? 'No content available';
            return view('aboutus', compact('aboutus'));
        }

        # STORES
        public function stores(Request $request){
            $stores = DB::table('stores')
                ->where('status', 1)
                ->get() ?? 'No stores available';
            return view('stores', compact('stores'));
        }

        # LANGUAGE
        public function switch(Request $request){
            $locale = $request->input('locale');
            if(in_array($locale, ['en', 'ar'])){
                App::setLocale($locale);
                session()->put('locale', $locale);
            }
            return redirect()->back();
        }

        # DASHBOARD
        public function dashboardView(Request $request){
            if(!$request->session()->has('admin_logged_in')){
                return redirect()->route('admin.dashboard');
            }
            $orders = DB::table('orders')
                ->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->select(
                    'orders.id as order_id',
                    'orders.order_number',
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) as customer_name"),
                    'orders.admin_order_sts',
                    DB::raw('SUM(order_items.price * order_items.quantity) as total_amount'),
                    'orders.created_at as order_date'
                )
                ->groupBy(
                    'orders.id',
                    'orders.order_number',
                    'users.first_name',
                    'users.last_name',
                    'orders.admin_order_sts',
                    'orders.created_at'
                )
                ->orderBy('orders.created_at', 'desc')
                ->limit(10) 
                ->get();
            $products = DB::table('products')
                ->join('category', 'products.category', '=', 'category.id')
                ->where('products.status', '1')
                ->select(
                    'products.id',
                    'products.products_en as product_name',
                    'products.products_ar as product_name_ar',
                    'products.image',
                    'category.category_en as category_name',
                    'category.category_ar as category_name_ar', 
                    'products.price',
                    'products.status'
                )
                ->orderBy('products.created_at', 'desc')
                ->limit(5)
                ->get();
            $totalOrders    = DB::table('orders')->where('status', '1')->count();
            $totalProducts  = DB::table('products')->where('status', '1')->count();
            $totalUsers     = DB::table('users')->count();
            $totalSales     = DB::table('orders')
                ->where('status', 1)
                ->sum('final_amount');
            $companyDetails = (object) ['price_type' => ''];
            return view('admin.dashboard', compact('orders', 'products', 'totalOrders', 'totalProducts', 'totalUsers', 'totalSales', 'companyDetails'));
        }

        # USER PROFILE
        public function custProfile(Request $request){
            $userId  = auth()->id(); // Get the authenticated user ID
            $user    = DB::table('users')->where('id', $userId)->first(); 
            $address = DB::table('custAddress')->where('user_id', $userId)
                ->where('status','1')
                ->get();
            $orders  = DB::table('orders')->where('user_id',$userId)
                ->where('status','1')
                ->orderBy('orders.id', 'desc')
                ->get();
            return view('profile.profile', compact('user' , 'address' ,'orders'));
        }

        # ORDER DETAILS
        public function getOrderDetails($id){
            $order = DB::table('orders')->find($id);
            if(!$order){
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ]);
            }
            $locale = app()->getLocale();
            // Fetch all order items including both regular products and combos
            $orderItems = DB::table('order_items')
                ->where('order_items.order_id', $id)
                ->where('order_items.status', 1)
                ->get();
            $products = [];
            foreach($orderItems as $item){
                if($item->combo_id){
                    // Handle combo item
                    $combo = DB::table('combo_offers')
                        ->where('id', $item->combo_id)
                        ->first();
                    if($combo){
                        // Get combo products
                        $comboProducts = DB::table('combo_products')
                            ->join('products', 'combo_products.product_id', '=', 'products.id')
                            ->where('combo_products.combo_id', $item->combo_id)
                            ->select(
                                'products.id',
                                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                                'products.image',
                                'products.price',
                                'combo_products.quantity'
                            )
                            ->get();
                        $comboNameField = "combo_name_{$locale}";
                        $comboDescField = "description_{$locale}";
                        $comboName      = $combo->$comboNameField ?? $combo->combo_name_en;
                        $comboDesc      = $combo->$comboDescField ?? $combo->description_en;
                        $products[] = [
                            'id' => $combo->id,
                            'is_combo' => true,
                            'combo_id' => $combo->id,
                            'products' => $comboName,
                            'description' => $comboDesc,
                            'image' => $combo->image,
                            'price' => $combo->combo_price,
                            'discount' => $combo->discount_amount,
                            'actualPrice' => $combo->original_total_price,
                            'color' => null,
                            'color_code' => null,
                            'variant_image' => null,
                            'slug' => null,
                            'orderSize' => null,
                            'orderPrice' => $item->price,
                            'orderQuantity' => $item->quantity,
                            'combo_products' => $comboProducts
                        ];
                    }
                }
                else if($item->product_id){
                    // Handle regular product with variant info
                    $product = DB::table('products')
                        ->leftJoin('product_variants', function($join) use ($item) {
                            $join->on('product_variants.parent_product_id', '=', 'products.id')
                                ->where('product_variants.id', '=', $item->variant_id);
                        })
                        ->leftJoin('colors', 'product_variants.color_id', '=', 'colors.id')
                        ->where('products.id', $item->product_id)
                        ->select(
                            'products.id',
                            DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                            DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                            'products.image',
                            'products.price',
                            'products.discount',
                            'products.actualPrice',
                            'products.slug',
                            // Variant information
                            DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                            'colors.color_code',
                            DB::raw("COALESCE(product_variants.variant_image, products.image) as variant_image")
                        )
                        ->first();
                    if($product){
                        // Get additional info from item options if available
                        $options = $item->options ? json_decode($item->options, true) : [];
                        $products[] = [
                            'id' => $product->id,
                            'is_combo' => false,
                            'combo_id' => null,
                            'products' => $product->products,
                            'description' => $product->description,
                            'image' => $product->variant_image ?? $product->image, 
                            'price' => $product->price,
                            'discount' => $product->discount,
                            'actualPrice' => $product->actualPrice,
                            'color' => $item->color ?? $product->color_name,
                            'color_code' => $options['color_code'] ?? $product->color_code,
                            'variant_image' => $product->variant_image,
                            'slug' => $product->slug,
                            'orderSize' => $item->size,
                            'orderPrice' => $item->price,
                            'orderQuantity' => $item->quantity,
                            'combo_products' => null
                        ];
                    }
                }
            }
            return response()->json([
                'success' => true,
                'data' => [
                    'order_number'   => $order->order_number,
                    'status'         => $order->order_status,
                    'total'          => $order->total,
                    'final_amt'      => $order->final_amount,
                    'date'           => Carbon::parse($order->created_at)->format('d M Y'),
                    'payment_method' => $order->payment_method,
                    'notes'          => $order->notes,
                    'products'       => $products
                ]
            ]);
        }

        # UPDATE PROFILE
        public function custSubmit(Request $request){
            $request->validate([
                'email'          => 'nullable|string|max:255',
                'first_name'     => 'nullable|string|max:255',
                'last_name'      => 'nullable|string|max:255',
                'gender'         => 'nullable|in:1,2',
                'date_of_birth'  => 'nullable',
                'mobile'         => 'nullable|string|max:20',
            ]);
            $userId = auth()->id();
            DB::table('users')->where('id', $userId)->update([
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'email'         => $request->email,
                'gender'        => $request->gender,
                'date_of_birth' => $request->date_of_birth,
                'mobile'        => $request->mobile,
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully'
            ],);
        }

        # UPDATE ADDRESS
        public function updateAddress(Request $request){
            $userId = auth()->id();
            $rules  = [
                'hiddenAddId'        => 'nullable|integer|exists:custAddress,id,user_id,' . $userId,
                'name'               => 'required|string|max:255',
                'email'              => 'required|email|max:100',
                'mobile'             => 'required|string|max:20',
                'country_code'       => 'required|in:+91,+974,+30',
                'country'            => 'required|in:India,Qatar,Greece',
                'street_name'        => 'required|string|max:255',
                'type'               => 'required|in:1,2,3',
                'default_add'        => 'nullable|in:1,2',
                'special_directives' => 'nullable|string|max:65535',
                'area_locality'      => 'required_if:country,India,Greece|nullable|string|max:255',
                'city'               => 'required_if:country,India,Greece|nullable|string|max:100',
                'state'              => 'required_if:country,India|nullable|string|max:100',
                'pin_code'           => 'required_if:country,India,Greece|nullable|string|max:20',
                'zone_no'            => 'required_if:country,Qatar|nullable|string|max:100',
                'house_no'           => 'required_if:type,1|nullable|string|max:100',
                'building_name'      => 'required_if:type,2,3|nullable|string|max:255',
                'floor'              => 'nullable|string|max:100',
                'apartment_no'       => 'required_if:type,3|nullable|string|max:100',
                'office_no'          => 'required_if:type,2|nullable|string|max:100',
            ];
            $messages = [
                'name.required'             => 'Please enter your name.',
                'email.required'            => 'Please enter your email address.',
                'email.email'               => 'Please enter a valid email address.',
                'mobile.required'           => 'Please enter your mobile number.',
                'country_code.required'     => 'Please select a country code.',
                'country_code.in'           => 'Invalid country code selected.',
                'country.required'          => 'Please select your country.',
                'country.in'                => 'Invalid country selected.',
                'street_name.required'      => 'Please enter your street name.',
                'type.required'             => 'Please select address type (Home/Office/Apartment).',
                'type.in'                   => 'Invalid address type selected.',
                'default_add.required'      => 'Please specify if this is the default address.',
                'area_locality.required_if' => 'Area/locality is required for India and Greece addresses.',
                'city.required_if'          => 'City is required for India and Greece addresses.',
                'state.required_if'         => 'State is required for India addresses.',
                'pin_code.required_if'      => 'Postal code is required for India and Greece addresses.',
                'zone_no.required_if'       => 'Zone number is required for Qatar addresses.',
                'house_no.required_if'      => 'House number is required for Home addresses.',
                'building_name.required_if' => 'Building name is required for Office or Apartment addresses.',
                'apartment_no.required_if'  => 'Apartment number is required for Apartment addresses.',
                'office_no.required_if'     => 'Office number is required for Office addresses.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if($validator->fails()){
                return response()->json([
                    'success' => false,
                    'errors'  => $validator->errors()
                ], 422);
            }

            # Ensure country and country_code match
            $countryCodeMap = [
                'India'  => '+91',
                'Qatar'  => '+974',
                'Greece' => '+30'
            ];
            if(!isset($countryCodeMap[$request->country]) || $countryCodeMap[$request->country] !== $request->country_code){
                return response()->json([
                    'success' => false,
                    'errors'  => ['country_code' => 'Country code does not match the selected country.']
                ], 422);
            }

            # Ensure country is allowed based on $companyDetails->country
            $companyDetails      = DB::table('companyInformation')->first();
            $allowedCountries    = json_decode($companyDetails->country, true) ?? [];
            $countryMap          = ['1' => 'India', '2' => 'Qatar', '3' => 'Greece'];
            $allowedCountryNames = array_map(fn($code) => $countryMap[$code] ?? null, $allowedCountries);
            if(!in_array($request->country, $allowedCountryNames)){
                return response()->json([
                    'success' => false,
                    'errors'  => ['country' => 'Selected country is not allowed for this company.']
                ], 422);
            }
            $addressData = [
                'user_id'            => $userId,
                'name'               => $request->name,
                'email'              => $request->email,
                'mobile'             => $request->mobile,
                'country_code'       => $request->country_code,
                'country'            => $request->country,
                'street_name'        => $request->street_name,
                'type'               => $request->type,
                'default_add'        => $request->has('default_add') ? 1 : 2,
                'special_directives' => $request->special_directives,
                'house_no'           => $request->house_no,
                'area_locality'      => $request->area_locality,
                'city'               => $request->city,
                'state'              => $request->state,
                'pin_code'           => $request->pin_code,
                'zone_no'            => $request->zone_no,
                'building_name'      => $request->building_name,
                'floor'              => $request->floor,
                'apartment_no'       => $request->apartment_no,
                'office_no'          => $request->office_no,
                'status'             => 1,
                'updated_at'         => now(),
            ];

            # If default_add is set to 1, unset default_add for other addresses
            if($request->default_add == 1){
                DB::table('custAddress')
                    ->where('user_id', $userId)
                    ->where('default_add', 1)
                    ->update(['default_add' => 2]);
            }

            # Update or insert address
            if($request->hiddenAddId){
                DB::table('custAddress')
                    ->where('id', $request->hiddenAddId)
                    ->where('user_id', $userId)
                    ->update($addressData);
            }else{
                $addressData['created_at'] = now();
                $request->hiddenAddId = DB::table('custAddress')->insertGetId($addressData);
            }

            # Fetch updated address list
            $addressList = DB::table('custAddress')
                ->where('status', 1)
                ->where('user_id', $userId)
                ->get();
            return response()->json([
                'success'     => true,
                'message'     => 'Address updated successfully',
                'addressData' => $addressList
            ]);
        }

        # FETCH ADDRESS
        public function editAddress(Request $request){
            $addId   = $request->addId;
            $address = DB::table('custAddress')->where('id', $addId)
                ->where('status','1')
                ->first();
            return response()->json([
                'success'     => true,
                'addressData' => $address
            ],);
        }

        # DELETE ADDRESS
        public function deleteAddress(Request $request){
            $deleteId = $request->deleteId;
            $updated  = DB::table('custAddress')
                ->where('id', $deleteId)
                ->update(['status' => 0]);
            if($updated){
                return response()->json([
                    'success' => true,
                    'message' => 'Address status updated to deleted.'
                ]);
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Address not found or could not be updated.'
                ]);
            }
        }
    }
?>