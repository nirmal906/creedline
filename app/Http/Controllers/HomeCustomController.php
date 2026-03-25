<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Support\Facades\File;
    class HomeCustomController extends Controller{
        public function index(){
            # Company Information
            $company = DB::table('companyInformation')
                ->select('*')
                ->where('status', 1)
                ->first();

            # Fetch all stores
            $stores = DB::table('stores')
                ->where('status', 1)
                ->get();

            # Hero slides
            $heroSlides = DB::table('heroSlides')
                ->where('status', 1)
                ->first();

            # Get all products
            $products = DB::table('products')
                ->where('status', '1')
                ->get();

            # Get all product sections, ordered by sort_order
            $productSections = DB::table('productsectionsform')
                ->where('status', '1')
                ->orderBy('sort_order', 'asc')
                ->get();

            # Banner slides
            $bannerContent = DB::table('bannerSlides')
                ->first();

            # Reels Slides
            $reelsContent = DB::table('reelsSlides')
                ->first();

            # Categories
            $categories = DB::table('category')
                ->where('status', '1')
                ->select(
                    'id',
                    DB::raw('IF("' . app()->getLocale() . '" = "ar", category_ar, category_en) as name')
                )
                ->get();

            # Subcategories
            $subcategories = DB::table('subCategory')
                ->where('status', '1')
                ->select(
                    'id',
                    'category',
                    DB::raw('IF("' . app()->getLocale() . '" = "ar", subCategory_ar, subCategory_en) as subCategory'),
                    'image'
                )
                ->get();

            # Selected Categories
            $selectedCategories  = DB::table('headercategoryform')
                ->select('id','headerCategory as name')
                ->first();

            # Selected Subcategories
            $selectedSubcategories  = DB::table('circleSubcategoryForm')
                ->select('id','circleSubcategory as name')
                ->first();

            # social media
            $socialmediaContent = DB::table('socialmedia')
                ->first();

            # Home page order
            $homepageSections = DB::table('homepage_sections')
                ->orderBy('order_position')->get();

            return view('admin.custom.home', compact('company', 'stores','heroSlides','products','productSections','bannerContent','reelsContent','categories','subcategories','selectedCategories','selectedSubcategories','socialmediaContent','homepageSections'));
        }

        # Save or update store details
        public function saveStore(Request $request){
            try{
                $validator = Validator::make($request->all(), [
                    'name'                 => 'required|string|max:255',
                    'email'                => 'required|email|max:255',
                    'address'              => 'required|string',
                    'working_hours'        => 'required|string|max:255',
                    'google_location_link' => 'required|url|max:255',
                    'contact_person'       => 'required|string|max:255',
                    'storeId'              => 'nullable|exists:stores,id',
                ], [], [
                    'name'                 => __('messages.store_name'),
                    'email'                => __('messages.email'),
                    'address'              => __('messages.address'),
                    'working_hours'        => __('messages.working_hours'),
                    'google_location_link' => __('messages.google_location'),
                    'contact_person'       => __('messages.contact_person'),
                ]);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                    ], 422);
                }
                DB::beginTransaction();
                $data = [
                    'name'                 => $request->name,
                    'email'                => $request->email,
                    'address'              => $request->address,
                    'working_hours'        => $request->working_hours,
                    'google_location_link' => $request->google_location_link,
                    'contact_person'       => $request->contact_person,
                    'status'               => 1,
                    'updated_at'           => now(),
                ];
                if($request->filled('storeId')){
                    # Update existing store
                    DB::table('stores')
                        ->where('id', $request->storeId)
                        ->update($data);
                    $message = __('messages.store_updated');
                }else{
                    # Insert new store
                    $data['created_at'] = now();
                    DB::table('stores')->insert($data);
                    $message = __('messages.store_added');
                }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => $message,
                ], 200);
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Get store for editing
        public function getStore($id){
            try{
                $store = DB::table('stores')
                    ->where('id', $id)
                    ->where('status', 1)
                    ->first();
                if(!$store){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.store_not_found'),
                    ], 404);
                }
                return response()->json([
                    'success' => true,
                    'data'    => [
                        'id'                   => $store->id,
                        'name'                 => $store->name,
                        'email'                => $store->email,
                        'address'              => $store->address,
                        'working_hours'        => $store->working_hours,
                        'google_location_link' => $store->google_location_link,
                        'contact_person'       => $store->contact_person,
                    ],
                ], 200);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Delete store
        public function deleteStore(Request $request, $id){
            try{
                DB::beginTransaction();
                DB::table('stores')
                    ->where('id', $id)
                    ->delete();
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => __('messages.store_deleted'),
                ], 200);
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Save or update company information
        public function saveCompanyInformation(Request $request){
            try{
                DB::beginTransaction();
                $rules = [
                    'id' => 'nullable|integer|exists:companyInformation,id',
                    'companyName_en'          => 'required|string|max:255',
                    'companyName_ar'          => 'required|string|max:255',
                    'description_en'          => 'nullable',
                    'description_ar'          => 'nullable',
                    'companyLogo'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                    'favicon'                 => 'nullable|image|mimes:jpeg,png,jpg,gif,ico|max:2048',
                    'removeLogoFlag'          => 'nullable|string',
                    'removeFaviconFlag'       => 'nullable|string',
                    'whatsappLink'            => $request->input('displayWhatsapp') == 'Yes' ? 'required|string' : 'nullable|string',
                    'emailLink'               => $request->input('displayWhatsapp') == 'Yes' ? 'required|string' : 'nullable|string',
                    'displayWhatsapp'         => 'required|in:Yes,No',
                    'addToBagBackgroundColor' => 'required|string',
                    'addToBagTextColor'       => 'required|string',
                ];
                $messages = [
                    'companyName_en.required'          => __('messages.company_name_en_required'),
                    'companyName_ar.required'          => __('messages.company_name_ar_required'),
                    'whatsappLink.required'            => __('messages.whatsapp_link_required'),
                    'emailLink.required'               => __('messages.whatsapp_link_required'),
                    'addToBagBackgroundColor.required' => __('messages.add_to_bag_background_color_required'),
                    'addToBagBackgroundColor.regex'    => __('messages.add_to_bag_background_color_invalid'),
                    'addToBagTextColor.required'       => __('messages.add_to_bag_text_color_required'),
                    'addToBagTextColor.regex'          => __('messages.add_to_bag_text_color_invalid'),
                ];
                $validator = Validator::make($request->all(), $rules, $messages);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                    ], 422);
                }
                $destination = public_path('images/customization/company');
                if(!File::exists($destination)){
                    File::makeDirectory($destination, 0775, true);
                }
                $data = [
                    'companyName_en'              => $request->companyName_en,
                    'companyName_ar'              => $request->companyName_ar,
                    'description_en'              => $request->description_en,
                    'description_ar'              => $request->description_ar,
                    'whatsappLink'                => $request->whatsappLink,
                    'emailLink'                   => $request->emailLink,
                    'displayWhatsapp'             => $request->displayWhatsapp,
                    'add_to_bag_background_color' => $request->addToBagBackgroundColor,
                    'add_to_bag_text_color'       => $request->addToBagTextColor,
                    'updated_at'                  => now(),
                ];

                # Handle logo removal
                if($request->input('removeLogoFlag') === 'true' && $request->filled('id')){
                    $oldItem = DB::table('companyInformation')->find($request->id);
                    if($oldItem->companyLogo && File::exists(public_path('images/customization/company/' . $oldItem->companyLogo))){
                        File::delete(public_path('images/customization/company/' . $oldItem->companyLogo));
                    }
                    $data['companyLogo'] = null;
                }

                # Handle favicon removal
                if($request->input('removeFaviconFlag') === 'true' && $request->filled('id')){
                    $oldItem = DB::table('companyInformation')->find($request->id);
                    if($oldItem->favicon && File::exists(public_path('images/customization/company/' . $oldItem->favicon))){
                        File::delete(public_path('images/customization/company/' . $oldItem->favicon));
                    }
                    $data['favicon'] = null;
                }

                # Handle logo upload
                if($request->hasFile('companyLogo')){
                    $file            = $request->file('companyLogo');
                    $extension       = $file->getClientOriginalExtension();
                    $companyLogoPath = 'logo.' . $extension;
                    $existingFiles   = glob($destination . '/logo.*');
                    foreach($existingFiles as $existingFile){
                        if(File::exists($existingFile)){
                            File::delete($existingFile);
                        }
                    }
                    $file->move($destination, $companyLogoPath);
                    $data['companyLogo'] = $companyLogoPath;
                }

                # Handle favicon upload
                if($request->hasFile('favicon')){
                    $file          = $request->file('favicon');
                    $extension     = $file->getClientOriginalExtension();
                    $faviconPath   = 'favicon.' . $extension;
                    $existingFiles = glob($destination . '/favicon.*');
                    foreach($existingFiles as $existingFile){
                        if(File::exists($existingFile)){
                            File::delete($existingFile);
                        }
                    }
                    $file->move($destination, $faviconPath);
                    $data['favicon'] = $faviconPath;
                }
                if($request->filled('id')){
                    DB::table('companyInformation')
                        ->where('id', $request->id)
                        ->update($data);
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => __('messages.company_updated'),
                    ]);
                }else{
                    $data['status'] = 1;
                    $data['created_at'] = now();
                    DB::table('companyInformation')->insert($data);
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => __('messages.company_saved'),
                    ]);
                }
            }catch(\Exception $e){
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Update the order of homepage sections using DB facade.
        public function updateHomepageSectionOrder(Request $request){
            $validator = Validator::make($request->all(), [
                'order' => 'required|array',
                'order.*' => 'exists:homepage_sections,id',
            ]);
            if($validator->fails()){
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }
            try{
                DB::beginTransaction();
                $order = $request->input('order');
                foreach ($order as $index => $sectionId) {
                    DB::table('homepage_sections')
                        ->where('id', $sectionId)
                        ->update(['order_position' => $index + 1]);
                }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => __('messages.section_order_updated'),
                ]);
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.failed_to_update_section_order'),
                ], 500);
            }
        }

        # Toggle the status of a homepage section using DB facade.
        public function toggleSectionStatus(Request $request){
            $validator = Validator::make($request->all(), [
                'section_id' => 'required|exists:homepage_sections,id',
                'is_enabled' => 'required|in:0,1',
            ]);
            if($validator->fails()){
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }
            try{
                DB::beginTransaction();
                DB::table('homepage_sections')
                    ->where('id', $request->section_id)
                    ->update(['is_enabled' => $request->is_enabled]);
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => __('messages.section_status_updated'),
                ]);
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.failed_to_update_section_status'),
                ], 500);
            }
        }

        # Save or update footer
        public function saveFooterSection(Request $request){
            try{
                $rules = [
                    'social_facebook_url'    => $request->has('social_facebook_active') ? 'required' : 'nullable',
                    'social_instagram_url'   => $request->has('social_instagram_active') ? 'required' : 'nullable',
                    'social_linkedin_url'    => $request->has('social_linkedin_active') ? 'required' : 'nullable',
                    'social_twitter_url'     => $request->has('social_twitter_active') ? 'required' : 'nullable',
                    'social_youtube_url'     => $request->has('social_youtube_active') ? 'required' : 'nullable',
                    'social_pinterest_url'   => $request->has('social_pinterest_active') ? 'required' : 'nullable',
                    'social_tiktok_url'      => $request->has('social_tiktok_active') ? 'required' : 'nullable',
                    'social_whatsapp_number' => $request->has('social_whatsapp_active') ? 'required|string' : 'nullable|string',
                    'social_playstore_url'   => $request->has('social_playstore_active') ? 'required' : 'nullable',
                    'social_ios_url'         => $request->has('social_ios_active') ? 'required' : 'nullable',
                    'footer_background'      => 'required|string',
                    'footer_text_color'      => 'required|string',
                ];
                $validator = Validator::make($request->all(), $rules);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                    ], 422);
                }
                $data = [
                    'social_facebook_active'  => $request->has('social_facebook_active') ? 1 : 0,
                    'social_facebook_url'     => $request->social_facebook_url,
                    'social_instagram_active' => $request->has('social_instagram_active') ? 1 : 0,
                    'social_instagram_url'    => $request->social_instagram_url,
                    'social_linkedin_active'  => $request->has('social_linkedin_active') ? 1 : 0,
                    'social_linkedin_url'     => $request->social_linkedin_url,
                    'social_twitter_active'   => $request->has('social_twitter_active') ? 1 : 0,
                    'social_twitter_url'      => $request->social_twitter_url,
                    'social_youtube_active'   => $request->has('social_youtube_active') ? 1 : 0,
                    'social_youtube_url'      => $request->social_youtube_url,
                    'social_pinterest_active' => $request->has('social_pinterest_active') ? 1 : 0,
                    'social_pinterest_url'    => $request->social_pinterest_url,
                    'social_whatsapp_active'  => $request->has('social_whatsapp_active') ? 1 : 0,
                    'social_whatsapp_number'  => $request->social_whatsapp_number,
                    'social_tiktok_active'    => $request->has('social_tiktok_active') ? 1 : 0,
                    'social_tiktok_url'       => $request->social_tiktok_url,
                    'social_playstore_active' => $request->has('social_playstore_active') ? 1 : 0,
                    'social_playstore_url'    => $request->social_playstore_url,
                    'social_ios_active'       => $request->has('social_ios_active') ? 1 : 0,
                    'social_ios_url'          => $request->social_ios_url,
                    'show_social_links'       => $request->has('show_social_links') ? 1 : 0,
                    'footer_background'       => $request->footer_background,
                    'footer_text_color'       => $request->footer_text_color,
                ];
                \DB::table('socialmedia')->updateOrInsert(
                    ['id' => 1],
                    $data
                );
                return response()->json([
                    'success' => true,
                    'message' => __('messages.footer_settings_saved_successfully'),
                ]);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Save or update category
        public function saveCategorySection(Request $request){
            try{
                DB::beginTransaction();
                $validator = Validator::make($request->all(), [
                    'headerCategories'   => 'required|array',
                    'headerCategories.*' => 'exists:category,id',
                ]);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                    ], 422);
                }
                $data = [
                    'headerCategory' => implode(',', $request->headerCategories),
                    'status' => 1,
                ];
                $existing = DB::table('headercategoryform')->first();
                if($existing){
                    DB::table('headercategoryform')
                        ->where('id', $existing->id)
                        ->update($data);
                    $message = __('messages.categories_updated_successfully');
                }else{
                    DB::table('headercategoryform')->insert($data);
                    $message = __('messages.categories_saved_successfully');
                }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => $message,
                ]);
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Save or Update subcategory
        public function saveSubcategorySection(Request $request){
            try{
                DB::beginTransaction();
                $validator = Validator::make($request->all(), [
                    'headerSubcategories'   => 'required|array',
                    'headerSubcategories.*' => 'exists:subCategory,id',
                ]);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                    ], 422);
                }
                $data = [
                    'circleSubcategory' => implode(',', $request->headerSubcategories),
                    'status' => 1,
                ];
                $existing = DB::table('circleSubcategoryForm')->first();
                if($existing){
                    DB::table('circleSubcategoryForm')
                        ->where('id', $existing->id)
                        ->update($data);
                    $message = __('messages.subcategories_updated_successfully');
                }else{
                    DB::table('circleSubcategoryForm')->insert($data);
                    $message = __('messages.subcategories_saved_successfully');
                }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => $message,
                ]);
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Save or update hero section
        public function saveHeroSection(Request $request){
            try{
                DB::beginTransaction();
                $rules = [
                    'id'                           => 'nullable|integer|exists:heroSlides,id',
                    'heroTitle_en'                 => 'nullable|string|max:255',
                    'heroTitle_ar'                 => 'nullable|string|max:255',
                    'heroSubtitle_en'              => 'nullable|string',
                    'heroSubtitle_ar'              => 'nullable|string',
                    'heroCTAText_en'               => 'nullable|string|max:100',
                    'heroCTAText_ar'               => 'nullable|string|max:100',
                    'ctaLink'                      => 'nullable|string|max:255',
                    'showHeroTitle'                => 'required|boolean',
                    'showHeroCTA'                  => 'required|boolean',
                    'enableHeroSlider'             => 'required|boolean',
                    'heroBackgroundDesktop'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
                    'heroBackgroundMobile'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
                    'heroSliderImages.*'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
                    'heroMobileSliderImages.*'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
                    'bannerLink'                   => 'nullable|string|max:255',
                    'removeDesktopBackgroundFlag'  => 'nullable|string',
                    'removeMobileBackgroundFlag'   => 'nullable|string',
                    'removeSliderImagesFlag'       => 'nullable|string',
                    'removeMobileSliderImagesFlag' => 'nullable|string',
                ];
                $validator = Validator::make($request->all(), $rules);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                    ], 422);
                }
                $destination = public_path('images/customization/hero');
                if(!File::exists($destination)){
                    File::makeDirectory($destination, 0775, true);
                }

                # Fetch existing record if updating
                $heroSlide = $request->filled('id') ? DB::table('heroSlides')->find($request->id) : null;
                $data = [
                    'heroTitle_en'        => $request->heroTitle_en,
                    'heroTitle_ar'        => $request->heroTitle_ar,
                    'heroSubtitle_en'     => $request->heroSubtitle_en,
                    'heroSubtitle_ar'     => $request->heroSubtitle_ar,
                    'heroCTAText_en'      => $request->heroCTAText_en,
                    'heroCTAText_ar'      => $request->heroCTAText_ar,
                    'heroCTALink'         => $request->ctaLink,
                    'showHeroTitle'       => $request->showHeroTitle,
                    'showHeroCTA'         => $request->showHeroCTA,
                    'enableHeroSlider'    => $request->enableHeroSlider,
                    'heroLink'            => $request->bannerLink,
                    'updated_at'          => now(),
                ];

                # Initialize existing data from the record
                $existingSliderImages       = $heroSlide && $heroSlide->heroSliderImages ? json_decode($heroSlide->heroSliderImages, true) : [];
                $existingMobileSliderImages = $heroSlide && $heroSlide->heroMobileSliderImages ? json_decode($heroSlide->heroMobileSliderImages, true) : [];
                $desktopBackground          = $heroSlide ? $heroSlide->heroBackgroundDesktop : null;
                $mobileBackground           = $heroSlide ? $heroSlide->heroBackgroundMobile : null;

                # Helper function to delete a file
                $deleteFile = function ($filename) use ($destination){
                    $path = $destination . '/' . $filename;
                    if($filename && File::exists($path)){
                        File::delete($path);
                    }
                };

                # Handle slider images (Desktop)
                if($request->enableHeroSlider){
                    # Handle removal of specific desktop slider images
                    if($request->removeSliderImagesFlag){
                        $removeIndices = array_map('intval', explode(',', $request->removeSliderImagesFlag));
                        foreach($removeIndices as $index){
                            if(isset($existingSliderImages[$index])){
                                $deleteFile($existingSliderImages[$index]);
                                unset($existingSliderImages[$index]);
                            }
                        }
                        $existingSliderImages = array_values($existingSliderImages); // Reindex array
                    }

                    # Handle new desktop slider images
                    if($request->hasFile('heroSliderImages')){
                        $newImages = [];
                        $files = $request->file('heroSliderImages');
                        if(count($existingSliderImages) + count($files) > 5){
                            DB::rollback();
                            return response()->json([
                                'success' => false,
                                'message' => __('messages.max_5_desktop_slider_images'),
                            ], 422);
                        }
                        foreach($files as $file){
                            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                            $file->move($destination, $filename);
                            $newImages[] = $filename;
                        }
                        $existingSliderImages = array_merge($existingSliderImages, $newImages);
                    }

                    # Handle removal of specific mobile slider images
                    if($request->removeMobileSliderImagesFlag){
                        $removeIndices = array_map('intval', explode(',', $request->removeMobileSliderImagesFlag));
                        foreach($removeIndices as $index){
                            if(isset($existingMobileSliderImages[$index])){
                                $deleteFile($existingMobileSliderImages[$index]);
                                unset($existingMobileSliderImages[$index]);
                            }
                        }
                        $existingMobileSliderImages = array_values($existingMobileSliderImages); // Reindex array
                    }

                    # Handle new mobile slider images
                    if($request->hasFile('heroMobileSliderImages')){
                        $newMobileImages = [];
                        $files = $request->file('heroMobileSliderImages');
                        if(count($existingMobileSliderImages) + count($files) > 5){
                            DB::rollback();
                            return response()->json([
                                'success' => false,
                                'message' => __('messages.max_5_mobile_slider_images'),
                            ], 422);
                        }
                        foreach($files as $file){
                            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                            $file->move($destination, $filename);
                            $newMobileImages[] = $filename;
                        }
                        $existingMobileSliderImages = array_merge($existingMobileSliderImages, $newMobileImages);
                    }
                    # Validate that at least one slider image exists for both desktop and mobile if slider is enabled
                    if(empty($existingSliderImages) && empty($existingMobileSliderImages)){
                        DB::rollback();
                        return response()->json([
                            'success' => false,
                            'message' => __('messages.slider_image_required'),
                        ], 422);
                    }
                    $data['heroSliderImages'] = json_encode($existingSliderImages);
                    $data['heroMobileSliderImages'] = json_encode($existingMobileSliderImages);
                }else{
                    if(!empty($existingSliderImages)){
                        $data['heroSliderImages'] = json_encode($existingSliderImages);
                    }
                    if(!empty($existingMobileSliderImages)){
                        $data['heroMobileSliderImages'] = json_encode($existingMobileSliderImages);
                    }
                }

                # Handle desktop background
                if ($request->input('removeDesktopBackgroundFlag') === 'true') {
                    $deleteFile($desktopBackground);
                    $data['heroBackgroundDesktop'] = null;
                } elseif ($request->hasFile('heroBackgroundDesktop')) {
                    $file = $request->file('heroBackgroundDesktop');
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $file->move($destination, $filename);
                    $data['heroBackgroundDesktop'] = $filename;
                    $deleteFile($desktopBackground); # Delete old file
                } elseif ($desktopBackground) {
                    $data['heroBackgroundDesktop'] = $desktopBackground;
                }

                # Handle mobile background
                if ($request->input('removeMobileBackgroundFlag') === 'true') {
                    $deleteFile($mobileBackground);
                    $data['heroBackgroundMobile'] = null;
                } elseif ($request->hasFile('heroBackgroundMobile')) {
                    $file = $request->file('heroBackgroundMobile');
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $file->move($destination, $filename);
                    $data['heroBackgroundMobile'] = $filename;
                    $deleteFile($mobileBackground); # Delete old file
                } elseif ($mobileBackground) {
                    $data['heroBackgroundMobile'] = $mobileBackground;
                }

                # Save or update the record
                if ($request->filled('id')) {
                    DB::table('heroSlides')
                        ->where('id', $request->id)
                        ->update($data);
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => __('messages.hero_section_updated'),
                    ]);
                } else {
                    $data['status'] = 1;
                    $data['created_at'] = now();
                    DB::table('heroSlides')->insert($data);
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => __('messages.hero_section_saved'),
                    ]);
                }
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Save or update banner section
        public function saveBannerSection(Request $request){
            try{
                DB::beginTransaction();
                $rules = [
                    'id'                          => 'nullable|integer|exists:bannerSlides,id',
                    'bannerTitle_en'              => 'nullable|string|max:255',
                    'bannerTitle_ar'              => 'nullable|string|max:255',
                    'bannerSubtitle_en'           => 'nullable|string',
                    'bannerSubtitle_ar'           => 'nullable|string',
                    'bannerCTAText_en'            => 'nullable|string|max:255',
                    'bannerCTAText_ar'            => 'nullable|string|max:255',
                    'bannerLink'                  => 'nullable|string|max:255',
                    'showBannerTitle'             => 'required|boolean',
                    'showBannerCTA'               => 'required|boolean',
                    'bannerBackgroundDesktop'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
                    'bannerBackgroundMobile'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
                    'removeDesktopBackgroundFlag' => 'nullable|string',
                    'removeMobileBackgroundFlag'  => 'nullable|string',
                ];
                $validator = Validator::make($request->all(), $rules);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                    ], 422);
                }
                $destination = public_path('images/customization/banner');
                if(!File::exists($destination)){
                    File::makeDirectory($destination, 0775, true);
                }
                $data = [
                    'bannerTitle_en'     => $request->bannerTitle_en,
                    'bannerTitle_ar'     => $request->bannerTitle_ar,
                    'bannerSubtitle_en'  => $request->bannerSubtitle_en,
                    'bannerSubtitle_ar'  => $request->bannerSubtitle_ar,
                    'bannerCTAText_en'   => $request->bannerCTAText_en,
                    'bannerCTAText_ar'   => $request->bannerCTAText_ar,
                    'bannerLink'         => $request->bannerLink,
                    'showBannerTitle'    => $request->showBannerTitle,
                    'showBannerCTA'      => $request->showBannerCTA,
                    'updated_at'         => now(),
                ];

                # Fetch existing record if updating
                $bannerSlide = $request->filled('id') ? DB::table('bannerSlides')->find($request->id) : null;

                # Helper function to delete a file
                $deleteFile = function ($filename) use ($destination){
                    $path = $destination . '/' . $filename;
                    if($filename && File::exists($path)){
                        File::delete($path);
                    }
                };

                # Handle desktop background
                if($request->input('removeDesktopBackgroundFlag') === 'true' && $bannerSlide){
                    $deleteFile($bannerSlide->bannerBackgroundDesktop);
                    $data['bannerBackgroundDesktop'] = null;
                }
                if($request->hasFile('bannerBackgroundDesktop')){
                    $file = $request->file('bannerBackgroundDesktop');
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $file->move($destination, $filename);
                    $data['bannerBackgroundDesktop'] = $filename;
                    if($bannerSlide && $bannerSlide->bannerBackgroundDesktop){
                        $deleteFile($bannerSlide->bannerBackgroundDesktop);
                    }
                }

                # Handle mobile background
                if($request->input('removeMobileBackgroundFlag') === 'true' && $bannerSlide){
                    $deleteFile($bannerSlide->bannerBackgroundMobile);
                    $data['bannerBackgroundMobile'] = null;
                }
                if($request->hasFile('bannerBackgroundMobile')){
                    $file = $request->file('bannerBackgroundMobile');
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $file->move($destination, $filename);
                    $data['bannerBackgroundMobile'] = $filename;
                    if ($bannerSlide && $bannerSlide->bannerBackgroundMobile) {
                        $deleteFile($bannerSlide->bannerBackgroundMobile);
                    }
                }

                # Save or update the record
                if($request->filled('id')){
                    DB::table('bannerSlides')
                        ->where('id', $request->id)
                        ->update($data);
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => 'Banner section updated successfully.'
                    ]);
                }else{
                    $data['created_at'] = now();
                    DB::table('bannerSlides')->insert($data);
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => 'Banner section saved successfully.'
                    ]);
                }
            }catch(\Exception $e){
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later!',
                    'error' => $e->getMessage()
                ], 500);
            }
        }

        # Insert or update product section
        public function saveProductSection(Request $request){
            try{
                $validator = Validator::make($request->all(), [
                    'sectionTitle_en' => 'required|string|max:255',
                    'sectionTitle_ar' => 'required|string|max:255',
                    'products'        => 'required|array',
                    'products.*'      => 'exists:products,id',
                    'sectionId'       => 'nullable|exists:productsectionsform,id',
                ], [], [
                    'sectionTitle_en' => __('messages.section_title_en'),
                    'sectionTitle_ar' => __('messages.section_title_ar'),
                    'products'        => __('messages.products'),
                ]);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                    ], 422);
                }
                DB::beginTransaction();
                if($request->filled('sectionId')){
                    # Update existing section
                    DB::table('productsectionsform')
                        ->where('id', $request->sectionId)
                        ->update([
                            'sectionTitle_en' => $request->sectionTitle_en,
                            'sectionTitle_ar' => $request->sectionTitle_ar,
                            'products'        => implode(',', $request->products),
                        ]);
                    $message = __('messages.section_updated');
                }else{
                    # Insert new section
                    $maxSortOrder = DB::table('productsectionsform')->max('sort_order') ?? 0;
                    DB::table('productsectionsform')->insert([
                        'sectionTitle_en' => $request->sectionTitle_en,
                        'sectionTitle_ar' => $request->sectionTitle_ar,
                        'products'        => implode(',', $request->products),
                        'status'          => 1,
                        'sort_order'      => $maxSortOrder + 1,
                    ]);
                    $message = __('messages.section_added');
                }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => $message,
                ], 200);
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Update section order
        public function updateSectionOrder(Request $request){
            try{
                $sectionOrder = $request->input('order', []);
                DB::beginTransaction();
                foreach($sectionOrder as $index => $sectionId){
                    DB::table('productsectionsform')
                        ->where('id', $sectionId)
                        ->update(['sort_order' => $index + 1]);
                }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => __('messages.section_order_updated'),
                ], 200);
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Get section for editing
        public function getSection($id){
            try{
                $section = DB::table('productsectionsform')
                    ->where('id', $id)
                    ->where('status', 1)
                    ->first();
                if(!$section){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.section_not_found'),
                    ], 404);
                }
                return response()->json([
                    'success' => true,
                    'data' => [
                        'sectionTitle_en' => $section->sectionTitle_en,
                        'sectionTitle_ar' => $section->sectionTitle_ar,
                        'products'        => explode(',', $section->products),
                    ],
                ], 200);
            }catch (\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Delete section
        public function deleteSection(Request $request, $id){
            try{
                DB::beginTransaction();
                DB::table('productsectionsform')
                    ->where('id', $id)
                    ->delete();
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => __('messages.section_deleted'),
                ], 200);
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong'),
                ], 500);
            }
        }

        # Reels Section
        public function saveReelsSection(Request $request){
            try{
                $validator = Validator::make($request->all(), [
                    'id' => 'nullable|integer',
                    'reelsVideos.*'         => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo|max:102400', // Max 100MB per video
                    'removeReelsVideosFlag' => 'nullable|string',
                    'brand_title_en'        => 'nullable|string|max:255', // English brand title
                    'brand_title_ar'        => 'nullable|string|max:255', // Arabic brand title
                    'description_en'        => 'nullable|string',         // English description
                    'description_ar'        => 'nullable|string',         // Arabic description
                    'reelLinks.*'           => 'nullable|string',         // Links validation
                ]);
                if($validator->fails()){
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                    ], 422);
                }
                DB::beginTransaction();
                $data = $validator->validated();

                # Get existing reels content if ID is provided
                $reelsContent   = isset($data['id']) ? DB::table('reelsSlides')->where('id', $data['id'])->first() : null;
                $existingVideos = $reelsContent && $reelsContent->reels_videos ? json_decode($reelsContent->reels_videos, true) : [];
                $existingLinks  = $reelsContent && $reelsContent->reels_links ? json_decode($reelsContent->reels_links, true) : [];

                # Track uploaded files for cleanup on failure
                $uploadedFiles = [];

                # Handle video removals
                if(!empty($data['removeReelsVideosFlag'])){
                    $removeIndices = array_filter(explode(',', $data['removeReelsVideosFlag']), function ($val) {
                        return is_numeric($val) && $val >= 0;
                    });
                    # Sort indices in descending order to safely remove from the end first
                    rsort($removeIndices);
                    foreach($removeIndices as $index){
                        if(isset($existingVideos[$index])){
                            $filePath = public_path('videos/reels/' . $existingVideos[$index]);
                            if (file_exists($filePath)) {
                                unlink($filePath);
                            }
                            # Remove both video and link at this index
                            array_splice($existingVideos, $index, 1);

                            # Only remove link if it exists at this index
                            if(isset($existingLinks[$index])){
                                array_splice($existingLinks, $index, 1);
                            }
                        }
                    }
                }

                # Handle new video uploads
                if($request->hasFile('reelsVideos')){
                    $uploadPath = public_path('videos/reels');
                    if(!file_exists($uploadPath)){
                        mkdir($uploadPath, 0755, true);
                    }
                    foreach($request->file('reelsVideos') as $video){
                        # Check if we've hit the limit
                        if(count($existingVideos) >= 10){
                            throw new \Exception(__('messages.reels_video_limit_exceeded'));
                        }

                        # Generate a unique filename
                        $filename    = time() . '_' . uniqid() . '.' . $video->getClientOriginalExtension();
                        $destination = $uploadPath . '/' . $filename;

                        # Move file with error handling
                        if(!$this->moveUploadedFileWithStreams($video->getRealPath(), $destination)){
                            throw new \Exception(__('messages.failed_to_move_video'));
                        }

                        # Add to existing videos
                        $existingVideos[] = $filename;
                        $uploadedFiles[]  = $destination; // Track for cleanup

                        # Initialize empty link for new video
                        $existingLinks[] = '';
                    }
                }

                # Update links for all videos
                $newLinks = $request->input('reelLinks', []);

                # Process all links by their index
                foreach($newLinks as $index => $link){
                    # Only set links for indices that exist in videos array
                    if (isset($existingVideos[$index])) {
                        # Ensure links start with http:// or https://
                        if(!empty($link) && !preg_match('/^https?:\/\//i', $link)){
                            $link = 'https://' . $link;
                        }
                        $existingLinks[$index] = $link;
                    }
                }

                # Make sure links array is the same length as videos array
                while(count($existingLinks) < count($existingVideos)){
                    $existingLinks[] = '';
                }

                # Trim the links array if it's longer than videos array
                if(count($existingLinks) > count($existingVideos)){
                    $existingLinks = array_slice($existingLinks, 0, count($existingVideos));
                }

                $reelsData = [
                    'reels_videos' => json_encode(array_values($existingVideos)), // Reindex array
                    'reels_links'  => json_encode(array_values($existingLinks)),  // Reindex array
                    'updated_at'   => now(),
                ];

                if($reelsContent){
                    DB::table('reelsSlides')->where('id', $reelsContent->id)->update($reelsData);
                }else{
                    $reelsData['created_at'] = now();
                    DB::table('reelsSlides')->insert($reelsData);
                }

                # Update company information with multilingual fields
                $companyData = [
                    'brand_heading_en' => $data['brand_title_en'],
                    'brand_heading_ar' => $data['brand_title_ar'],
                    'brand_description_en' => $data['description_en'],
                    'brand_description_ar' => $data['description_ar'],
                    'updated_at' => now(),
                ];

                $companyInformation = DB::table('companyInformation')->first();
                if($companyInformation){
                    DB::table('companyInformation')->where('id', $companyInformation->id)->update($companyData);
                }else{
                    $companyData['created_at'] = now();
                    DB::table('companyInformation')->insert($companyData);
                }

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => __('messages.reels_updated_successfully'),
                ]);

            }catch(\Exception $e){
                DB::rollBack();
                foreach($uploadedFiles as $file){
                    if(file_exists($file)){
                        unlink($file);
                    }
                }
                return response()->json([
                    'success' => false,
                    'message' => __('messages.something_went_wrong') . ': ' . $e->getMessage(),
                ], 500);
            }
        }
        
        # Move uploaded file using streams for better memory management with large files
        private function moveUploadedFileWithStreams($sourcePath, $destinationPath){
            try{
                $source = fopen($sourcePath, 'rb');
                if(!$source){
                    throw new \Exception('Failed to open source file');
                }
                $destination = fopen($destinationPath, 'wb');
                if(!$destination){
                    fclose($source);
                    throw new \Exception('Failed to open destination file');
                }
                $chunkSize    = 8 * 1024 * 1024; // 8MB chunks
                $totalWritten = 0;
                while(!feof($source)){
                    $chunk = fread($source, $chunkSize);
                    if($chunk === false){
                        throw new \Exception('Error reading from source file');
                    }
                    $written = fwrite($destination, $chunk);
                    if($written === false){
                        throw new \Exception('Error writing to destination file');
                    }
                    $totalWritten += $written;
                }
                fclose($source);
                fclose($destination);
                # Verify file was copied completely
                if($totalWritten === 0){
                    throw new \Exception('Zero bytes were written');
                }
                return true;
            }catch(\Exception $e){
                if(isset($source) && is_resource($source)){
                    fclose($source);
                }
                if(isset($destination) && is_resource($destination)){
                    fclose($destination);
                }
                # If destination file was created but incomplete, remove it
                if(file_exists($destinationPath)){
                    unlink($destinationPath);
                }
                return false;
            }
        }
    }
?>