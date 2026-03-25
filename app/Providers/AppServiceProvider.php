<?php
    namespace App\Providers;
    use Illuminate\Support\ServiceProvider;
    use Illuminate\Support\Facades\View;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\App;
    class AppServiceProvider extends ServiceProvider{
        # Register any application services.
        public function register(){
        }

        # Bootstrap any application services.
        public function boot(){
            View::composer('*', function ($view){
                # Get the current language (default to English)
                $locale = session('locale', 'en');
                App::setLocale($locale);
                $langSuffix = $locale === 'ar' ? '_ar' : '_en';

                # Modules (no language-specific fields assumed)
                $modules = DB::table('modules')->get();

                # Company Information
                $companyDetails = DB::table('companyInformation')
                    ->select(
                        '*',
                        'id',
                        DB::raw("companyName$langSuffix as companyName"),
                        DB::raw("description$langSuffix as description"),
                        DB::raw("brand_heading$langSuffix as brand_heading"),
                        DB::raw("brand_description$langSuffix as brand_description"),
                        'company_email',
                        'company_mobile',
                        'companyLogo',
                        'email_host',
                        'favicon',
                        'privacy_policy',
                        'refund_policy',
                        'terms_conditions',
                        'about_us',
                        'price_type',
                        'time_zone',
                        'whatsappLink',
                        'emailLink',
                        'displayWhatsapp',
                        'status'
                    )
                    ->where('status', 1)
                    ->first();

                # Categories for Header Navigation (headCat)
                $headCat = DB::table('category')
                    ->join('headercategoryform', function ($join) {
                        $join->whereRaw("FIND_IN_SET(category.id, headercategoryform.headerCategory) > 0");
                    })
                    ->where('category.status', 1)
                    ->select(
                        'category.id as cid',
                        DB::raw("category.category$langSuffix as category"),
                        'category.slug',
                        'category.status'
                    )
                    ->get();

                # Get subcategories for each main category
                foreach($headCat as $category){
                    $category->subcategories = DB::table('subCategory')
                        ->select(
                            'id',
                            DB::raw("subCategory$langSuffix as subCategory"),
                            'category',
                            DB::raw("description$langSuffix as description"),
                            'image',
                            'slug',
                            'status'
                        )
                        ->where('category', $category->cid)
                        ->where('status', 1)
                        ->get();
                }

                # Categories (limited to 5)
                $categories = DB::table('category')
                    ->select(
                        'id',
                        DB::raw("category$langSuffix as category"),
                        'slug',
                        'status'
                    )
                    ->where('status', 1)
                    ->limit(5)
                    ->get();

                # First and Second Category
                $firstCategory  = $categories->get(0);
                $secondCategory = $categories->get(1);

                # Subcategories for First and Second Category
                $firstCategorySubcategories  = collect();
                $secondCategorySubcategories = collect();
                if($firstCategory){
                    $firstCategorySubcategories = DB::table('subCategory')
                    ->select(
                        'id',
                        DB::raw("subCategory$langSuffix as subCategory"),
                        'category',
                        DB::raw("description$langSuffix as description"),
                        'image',
                        'slug',
                        'status'
                    )
                    ->where('category', $firstCategory->id)
                    ->get();
                }
                if($secondCategory){
                    $secondCategorySubcategories = DB::table('subCategory')
                        ->select(
                            'id',
                            DB::raw("subCategory$langSuffix as subCategory"),
                            'category',
                            DB::raw("description$langSuffix as description"),
                            'image',
                            'slug',
                            'status'
                        )
                        ->where('category', $secondCategory->id)
                        ->get();
                }

                # Social Media (no language-specific fields assumed)
                $socialmedia = DB::table('socialmedia')
                    ->first();

                # Share data with all views
                $view->with([
                    'modules'                     => $modules,
                    'headCat'                     => $headCat,
                    'socialmedia'                 => $socialmedia,
                    'companyDetails'              => $companyDetails,
                    'categories'                  => $categories,
                    'firstCategory'               => $firstCategory,
                    'secondCategory'              => $secondCategory,
                    'firstCategorySubcategories'  => $firstCategorySubcategories,
                    'secondCategorySubcategories' => $secondCategorySubcategories,
                ]);
            });
        }
    }
?>