<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
class HomeController extends Controller{
    public function index(Request $request){
        # Get the current language (default to English)
        $locale = $request->session()->get('locale', 'en');
        App::setLocale($locale);
        # Company Information
        $companyDetails = DB::table('companyInformation')
            ->select(
                'id',
                DB::raw("COALESCE(companyName_{$locale}, companyName_en) as companyName"),
                DB::raw("COALESCE(description_{$locale}, description_en) as description"),
                DB::raw("COALESCE(brand_heading_{$locale}, brand_heading_en) as brand_heading"),
                DB::raw("COALESCE(brand_description_{$locale}, brand_description_en) as brand_description"),
                'company_email',
                'company_mobile',
                'companyLogo',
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
                'add_to_bag_background_color',
                'add_to_bag_text_color',
                'status'
            )
            ->where('status', 1)
            ->first();
        # Hero Slides
        $heroSlides = DB::table('heroSlides')
            ->select(
                'id',
                DB::raw("COALESCE(heroTitle_{$locale}, heroTitle_en) as heroTitle"),
                DB::raw("COALESCE(heroSubtitle_{$locale}, heroSubtitle_en) as heroSubtitle"),
                DB::raw("COALESCE(heroCTAText_{$locale}, heroCTAText_en) as heroCTAText"),
                'heroCTALink',
                'showHeroTitle',
                'showHeroCTA',
                'enableHeroSlider',
                'heroBackgroundDesktop',
                'heroBackgroundMobile',
                'heroSliderImages',
                'heroMobileSliderImages',
                'heroLink',
                'status'
            )
            ->where('status', 1)
            ->first();
        # Banner Slides
        $bannerSlides = DB::table('bannerSlides')
            ->select(
                'id',
                DB::raw("COALESCE(bannerTitle_{$locale}, bannerTitle_en) as bannerTitle"),
                DB::raw("COALESCE(bannerSubtitle_{$locale}, bannerSubtitle_en) as bannerSubtitle"),
                DB::raw("COALESCE(bannerCTAText_{$locale}, bannerCTAText_en) as bannerCTAText"),
                'bannerCTALink',
                'bannerBackgroundDesktop',
                'bannerBackgroundMobile',
                'bannerLink',
                'showBannerTitle',
                'showBannerCTA'
            )
            ->first();
        # Reels Slides
        $reelsSlides = DB::table('reelsSlides')
            ->select(
                'id',
                'reels_videos',
                'reels_links'
            )
            ->first();
        # Subcategories (circle slider)
        $subcategories = collect();
        $circleSlides  = DB::table('circleSubcategoryForm')
            ->where('status', 1)
            ->first();
        if($circleSlides && !empty($circleSlides->circleSubcategory)){
            $subcategoryIds = explode(',', $circleSlides->circleSubcategory);
            $subcategoryIds = array_filter(array_map('intval', $subcategoryIds));
            if(!empty($subcategoryIds)){
                $subcategories = DB::table('subCategory')
                    ->join('category', 'subCategory.category', '=', 'category.id')
                    ->select(
                        'subCategory.id',
                        DB::raw("COALESCE(subCategory.subCategory_{$locale}, subCategory.subCategory_en) as subCategory"),
                        'subCategory.category',
                        DB::raw("COALESCE(subCategory.description_{$locale}, subCategory.description_en) as description"),
                        'subCategory.image',
                        'subCategory.status',
                        'subCategory.slug',
                        'category.slug as category_slug'
                    )
                    ->whereIn('subCategory.id', $subcategoryIds)
                    ->where('subCategory.status', 1)
                    ->where('category.status', 1)
                    ->get();
            }
        }
        # Homepage Sections
        $homepageSections = DB::table('homepage_sections')
            ->select(
                'id',
                'section_type',
                'order_position',
                'is_enabled'
            )
            ->where('is_enabled', 1)
            ->orderBy('order_position', 'asc')
            ->get();
        # Product Sections
        $sectionSlides = DB::table('productsectionsform')
            ->select(
                'id',
                DB::raw("COALESCE(sectionTitle_{$locale}, sectionTitle_en) as sectionTitle"),
                'products',
                'sort_order',
                'status'
            )
            ->where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->get();
        # Process Product Sections – FIXED QUERY
        $sectionedProducts = [];
        foreach($sectionSlides as $section){
            $productIds = explode(',', $section->products);
            $productIds = array_filter(array_map('intval', $productIds));
            if(!empty($productIds)){
                $products = DB::table('products')
                    ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
                    ->join('category', 'subCategory.category', '=', 'category.id')
                    ->leftJoin('product_variants as pv', function ($join) {
                        $join->on('products.id', '=', 'pv.parent_product_id')
                             ->where('pv.is_default', '=', 1)
                             ->where('pv.status', '=', 1);
                    })
                    ->select(
                        'products.id',
                        DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                        DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                        'products.subCategory',
                        DB::raw("COALESCE(products.image, pv.variant_image) as image"),
                        'products.product_images',
                        'products.quantity',
                        DB::raw("COALESCE(pv.price, products.price) as price"),
                        DB::raw("COALESCE(pv.actualPrice, products.actualPrice) as actualPrice"),
                        DB::raw("COALESCE(pv.discount, products.discount) as discount"),
                        'products.ratings',
                        'products.wishlist',
                        'products.cart',
                        'products.status',
                        'products.slug',
                        'category.slug as category_slug',
                        'subCategory.slug as subcategory_slug',
                        'pv.id as variant_id'
                    )
                    ->whereIn('products.id', $productIds)
                    ->where('products.status', 1)
                    ->where('subCategory.status', 1)
                    ->where('category.status', 1)
                    ->get();
                // Now fetch sizes for each product
                foreach($products as $product) {
                    // Get sizes for the default variant (or all variants if no default)
                    $sizes = DB::table('product_storage as ps')
                        ->join('sizes as s', 'ps.size_id', '=', 's.id')
                        ->where('ps.product_id', $product->id)
                        ->where('ps.status', 1)
                        ->where('ps.current_quantity', '>', 0)
                        ->when($product->variant_id, function($query) use ($product) {
                            // If variant exists, get sizes for that variant
                            return $query->where('ps.variant_id', $product->variant_id);
                        }, function($query) {
                            // If no variant, get sizes where variant_id is null
                            return $query->whereNull('ps.variant_id');
                        })
                        ->select('s.size')
                        ->distinct()
                        ->orderByRaw("
                            CASE 
                                WHEN s.size REGEXP '^[0-9]+$' THEN CAST(s.size AS UNSIGNED)
                                ELSE 999
                            END ASC,
                            FIELD(s.size, 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL')
                        ")
                        ->pluck('size')
                        ->implode(',');
                    
                    $product->sizes = $sizes;
                }
                $sectionedProducts[$section->id] = [
                    'name'     => $section->sectionTitle,
                    'products' => $products,
                ];
            }
        }
        return view('home.home', compact(
            'companyDetails',
            'heroSlides',
            'subcategories',
            'sectionedProducts',
            'bannerSlides',
            'reelsSlides',
            'homepageSections'
        ));
    }
}