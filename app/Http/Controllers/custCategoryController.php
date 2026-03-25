<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class custCategoryController extends Controller{
    public function index(Request $request){
        $locale = app()->getLocale();
        # Fetch categories with their slugs, localized names, and images
        $categoryData = DB::table('category')
            ->select(
                'id',
                DB::raw("COALESCE(category_{$locale}, category_en) as category"),
                'slug as category_slug',
                'category_image'
            )
            ->where('status', 1)
            ->get();

        # Fetch subcategories for each category with their slugs and localized names
        foreach($categoryData as $category){
            $category->subcategories = DB::table('subCategory')
                ->select(
                    DB::raw("COALESCE(subCategory_{$locale}, subCategory_en) as subCategory"),
                    'slug as subcategory_slug'
                )
                ->where('status', 1)
                ->where('category', $category->id)
                ->get();
        }
        return view('category.category', compact('categoryData'));
    }

    # PRODUCT DETAILS
    public function productDetails($categorySlug, $subcategorySlug, $productSlug){
        $locale  = app()->getLocale();
        $product = DB::table('products')
            ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
            ->join('category', 'subCategory.category', '=', 'category.id')
            ->leftJoin('size_types', 'subCategory.size_type_id', '=', 'size_types.id')
            ->select(
                'products.id',
                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                'products.slug as product_slug',
                'products.subCategory',
                'products.image',
                'products.product_images',
                'products.price',
                'products.discount',
                'products.actualPrice',
                DB::raw("COALESCE(subCategory.subCategory_{$locale}, subCategory.subCategory_en) as subCategory"),
                'subCategory.slug as subcategory_slug',
                DB::raw("COALESCE(category.category_{$locale}, category.category_en) as category"),
                'category.slug as category_slug',
                'size_types.measurement_image',
                'size_types.size_chart_image',
                DB::raw("COALESCE(size_types.name_{$locale}, size_types.name_en) as size_type_name")
            )
            ->where('products.slug', $productSlug)
            ->where('subCategory.slug', $subcategorySlug)
            ->where('category.slug', $categorySlug)
            ->where('products.status', 1)
            ->where('subCategory.status', 1)
            ->where('category.status', 1)
            ->first();
        
        if(!$product){
            abort(404, __('messages.product_not_found'));
        }
        
        // Fetch color variants with their details
        $colorVariants = DB::table('product_variants as pv')
            ->join('colors as c', 'pv.color_id', '=', 'c.id')
            ->where('pv.parent_product_id', $product->id)
            ->where('pv.status', 1)
            ->where('c.status', 1)
            ->select(
                'pv.id as variant_id',
                'c.id as color_id',
                DB::raw("COALESCE(c.color_name_{$locale}, c.color_name_en) as color_name"),
                'c.color_code',
                'c.slug as color_slug',
                'pv.variant_image',
                'pv.variant_images',
                'pv.price',
                'pv.actualPrice',
                'pv.discount',
                'pv.is_default',
                'pv.is_primary_image'
            )
            ->orderByRaw('pv.is_primary_image DESC, pv.is_default DESC, pv.id ASC')
            ->get();
        
        // Get available sizes for each variant with stock info
        foreach($colorVariants as $variant) {
            $variant->sizes = DB::table('product_storage as ps')
                ->join('sizes as s', 'ps.size_id', '=', 's.id')
                ->where('ps.product_id', $product->id)
                ->where('ps.variant_id', $variant->variant_id)
                ->where('ps.status', 1)
                ->select(
                    's.id as size_id',
                    's.size',
                    'ps.current_quantity',
                    'ps.stock_quantity'
                )
                ->orderByRaw("
                    CASE 
                        WHEN s.size REGEXP '^[0-9]+$' THEN CAST(s.size AS UNSIGNED)
                        ELSE 999
                    END ASC,
                    FIELD(s.size, 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL')
                ")
                ->get()
                ->toArray();
        }
        
        // Related products with default variant
        $relatedProducts = DB::table('products')
            ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
            ->join('category', 'subCategory.category', '=', 'category.id')
            ->leftJoin('product_variants as pv', function($join) {
                $join->on('products.id', '=', 'pv.parent_product_id')
                    ->where('pv.is_default', '=', 1)
                    ->where('pv.status', '=', 1);
            })
            ->select(
                'products.id',
                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                'products.slug as product_slug',
                'products.subCategory',
                DB::raw("COALESCE(pv.variant_image, products.image) as image"),
                DB::raw("COALESCE(pv.price, products.price) as price"),
                DB::raw("COALESCE(pv.discount, products.discount) as discount"),
                DB::raw("COALESCE(pv.actualPrice, products.actualPrice) as actualPrice"),
                'pv.id as default_variant_id',
                'subCategory.slug as subcategory_slug',
                'category.slug as category_slug'
            )
            ->where('subCategory.id', $product->subCategory)
            ->where('products.id', '!=', $product->id)
            ->where('products.status', 1)
            ->where('subCategory.status', 1)
            ->where('category.status', 1)
            ->limit(8)
            ->get();
        
        // Get sizes for each related product
        foreach($relatedProducts as $relatedProduct) {
            $relatedProduct->sizes = DB::table('product_storage as ps')
                ->join('sizes as s', 'ps.size_id', '=', 's.id')
                ->where('ps.product_id', $relatedProduct->id)
                ->where(function($query) use ($relatedProduct) {
                    if ($relatedProduct->default_variant_id) {
                        $query->where('ps.variant_id', $relatedProduct->default_variant_id);
                    } else {
                        $query->whereNull('ps.variant_id');
                    }
                })
                ->where('ps.status', 1)
                ->where('ps.current_quantity', '>', 0)
                ->select('s.size')
                ->distinct()
                ->pluck('size')
                ->implode(',');
        }
        
        // Fetch active combo offers
        $activeCombos = DB::table('combo_offers as co')
            ->join('combo_products as cp', 'co.id', '=', 'cp.combo_id')
            ->where('co.is_active', 1)
            ->whereNull('co.deleted_at')
            ->where('cp.product_id', $product->id)
            ->where(function ($query) {
                $now = now();
                $query->whereNull('co.valid_from')
                    ->orWhere('co.valid_from', '<=', $now);
            })
            ->where(function ($query) {
                $now = now();
                $query->whereNull('co.valid_to')
                    ->orWhere('co.valid_to', '>=', $now);
            })
            ->select(
                'co.id',
                'co.combo_name_en',
                'co.combo_name_ar',
                'co.combo_price',
                'co.original_total_price',
                'co.discount_percentage',
                'co.image'
            )
            ->distinct()
            ->get();
        
        foreach ($activeCombos as $combo) {
            // Fetch combo products with variant, size, and navigation information
            $comboProducts = DB::table('combo_products as cp')
                ->join('products as p', 'cp.product_id', '=', 'p.id')
                ->join('subCategory as sc', 'p.subCategory', '=', 'sc.id')
                ->join('category as cat', 'sc.category', '=', 'cat.id')
                ->leftJoin('product_variants as pv', 'cp.variant_id', '=', 'pv.id')
                ->leftJoin('colors as c', 'pv.color_id', '=', 'c.id')
                ->leftJoin('sizes as s', 'cp.size_id', '=', 's.id')
                ->where('cp.combo_id', $combo->id)
                ->select(
                    'p.id',
                    DB::raw("COALESCE(p.products_{$locale}, p.products_en) as name"),
                    DB::raw("COALESCE(pv.variant_image, p.image) as image"),
                    'cp.quantity',
                    'cp.variant_id',
                    'cp.size_id',
                    DB::raw("COALESCE(c.color_name_{$locale}, c.color_name_en) as color_name"),
                    'c.color_code',
                    's.size as size_name',
                    // Add slug fields for navigation
                    'p.slug as product_slug',
                    'sc.slug as subcategory_slug',
                    'cat.slug as category_slug'
                )
                ->get();
            $combo->products = $comboProducts;
        }
                
        // Fetch active pincode offers
        $pincodeOffers = DB::table('pincode_offers')
            ->where('is_active', 1)
            ->where('status', 1)
            ->where(function ($query) {
                $now = now();
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) {
                $now = now();
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->orderBy('display_order', 'asc')
            ->select(
                'id',
                DB::raw("COALESCE(title_{$locale}, title_en) as title"),
                DB::raw("COALESCE(description_{$locale}, description_en) as description"),
                'pincodes',
                'offer_type',
                'offer_value',
                'min_order_amount',
                'max_discount',
                'start_date',
                'end_date'
            )
            ->get();

        # Fetch available coupons (active, valid, and applicable)
        $now = now();
        $availableCoupons = DB::table('coupon')
            ->select(
                'id',
                "coupon_name_en",
                "coupon_name_ar",
                "coupon_code_en",
                "coupon_code_ar",
                'discount_type',
                'percentage',
                'fixed_amount',
                'max_discount_amount',
                'min_order_value',
                'usage_limit',
                'usage_count',
                'per_user_limit',
                'valid_from',
                'valid_until'
            )
            ->where('status', 1)
            ->where(function($query) use ($now){
                $query->whereNull('valid_from')
                    ->orWhere('valid_from', '<=', $now);
            })
            ->where(function($query) use ($now){
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', $now);
            })
            ->where(function($query){
                $query->whereNull('usage_limit')
                    ->orWhereRaw('usage_count < usage_limit');
            })
            ->orderBy('discount_type', 'desc')
            ->orderBy('percentage', 'desc')
            ->orderBy('fixed_amount', 'desc')
            ->limit(10)
            ->get();

        $refundPolicy = DB::table('companyInformation')
            ->where('status', 1)
            ->value('refund_policy');
        
        return view('category.productDetails', compact(
            'product', 
            'colorVariants',
            'relatedProducts', 
            'activeCombos', 
            'pincodeOffers',
            'refundPolicy',
            'availableCoupons'
        ));
    }

    # CATEGORY
    public function show($categorySlug){
        $locale   = app()->getLocale();
        $category = DB::table('category')
            ->select(
                'id',
                DB::raw("COALESCE(category_{$locale}, category_en) as category"),
                'slug',
                'status'
            )
            ->where('slug', $categorySlug)
            ->where('status', 1)
            ->first();
        if(!$category){
            abort(404, __('messages.category_not_found'));
        }
        $subCategory = DB::table('subCategory')
            ->select(
                'id',
                DB::raw("COALESCE(subCategory_{$locale}, subCategory_en) as subCategory"),
                'slug',
                'category',
                'image'
            )
            ->where('category', $category->id)
            ->where('status', 1)
            ->get();
        $products = DB::table('products')
            ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
            ->join('category', 'subCategory.category', '=', 'category.id')
            ->leftJoin('product_variants as pv', function($join) {
                $join->on('products.id', '=', 'pv.parent_product_id')
                    ->where('pv.is_default', '=', 1);
            })
            ->select(
                'products.id',
                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                'products.slug as product_slug',
                'products.subCategory',
                DB::raw("COALESCE( products.image, pv.variant_image) as image"),
                'pv.id as variant_id',
                DB::raw("COALESCE(pv.price, products.price) as price"),
                DB::raw("COALESCE(pv.discount, products.discount) as discount"),
                DB::raw("COALESCE(pv.actualPrice, products.actualPrice) as actualPrice"),
                DB::raw("(
                    SELECT GROUP_CONCAT(DISTINCT sizes.size ORDER BY sizes.size)
                    FROM product_storage
                    JOIN sizes ON product_storage.size_id = sizes.id
                    WHERE product_storage.product_id = products.id
                    AND product_storage.status = 1
                ) as sizes"),
                'subCategory.slug as subcategory_slug',
                'category.slug as category_slug'
            )
            ->where('subCategory.category', $category->id)
            ->where('products.status', 1)
            ->where('subCategory.status', 1)
            ->where('category.status', 1)
            ->get();
        $categoryId = $category->id;
        return view('category.show', compact('category', 'subCategory', 'products', 'categoryId'));
    }

    # SUBCATEGORY
    public function specific($categorySlug, $subcategorySlug){
        $categorySlug    = trim((string) $categorySlug);
        $subcategorySlug = trim((string) $subcategorySlug);
        $locale          = app()->getLocale();
        $category        = DB::table('category')
            ->select(
                'id',
                DB::raw("COALESCE(category_{$locale}, category_en) as category"),
                'slug'
            )
            ->where('slug', $categorySlug)
            ->where('status', 1)
            ->first();
        if(!$category){
            abort(404, 'Category not found');
        }
        $subCategory = DB::table('subCategory')
            ->select(
                'id',
                DB::raw("COALESCE(subCategory_{$locale}, subCategory_en) as subCategory"),
                'slug',
                'category'
            )
            ->where('slug', $subcategorySlug)
            ->where('category', $category->id)
            ->where('status', 1)
            ->first();
        if(!$subCategory){
            abort(404, 'Subcategory not found');
        }
        $products = DB::table('products')
            ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
            ->join('category', 'subCategory.category', '=', 'category.id')
            ->leftJoin('product_variants as pv', function($join){
                $join->on('products.id', '=', 'pv.parent_product_id')
                    ->where('pv.is_default', '=', 1);
            })
            ->select(
                'products.id',
                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                'products.slug',
                'products.subCategory',
                DB::raw("COALESCE( products.image, pv.variant_image) as image"),
                'pv.id as variant_id',
                'products.image',
                'products.price',
                'products.actualPrice',
                'products.discount',
                DB::raw("(
                    SELECT GROUP_CONCAT(DISTINCT sizes.size ORDER BY sizes.size)
                    FROM product_storage
                    JOIN sizes ON product_storage.size_id = sizes.id
                    WHERE product_storage.product_id = products.id
                    AND product_storage.status = 1
                ) as sizes"),
                'products.status',
                'category.slug as category_slug',
                'subCategory.slug as subcategory_slug'
            )
            ->where('products.subCategory', $subCategory->id)
            ->where('subCategory.category', $category->id)
            ->where('products.status', 1)
            ->where('subCategory.status', 1)
            ->where('category.status', 1)
            ->get();
        return view('category.specific', compact('category', 'subCategory', 'products'));
    }

    # PRODUCTS
    public function products($id){
        $locale   = app()->getLocale();
        $products = DB::table('products')
            ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
            ->join('category', 'subCategory.category', '=', 'category.id')
            ->select(
                'products.id',
                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                'products.image',
                'products.price',
                'products.discount',
                'products.actualPrice',
                DB::raw("(
                    SELECT GROUP_CONCAT(DISTINCT sizes.size ORDER BY sizes.size)
                    FROM product_storage
                    JOIN sizes ON product_storage.size_id = sizes.id
                    WHERE product_storage.product_id = products.id
                    AND product_storage.status = 1
                ) as sizes"),
                'products.status',
                'subCategory.slug as subcategory_slug',
                'category.slug as category_slug'
            )
            ->where('subCategory.category', $id)
            ->where('products.status', 1)
            ->where('subCategory.status', 1)
            ->where('category.status', 1)
            ->get();
        return view('category.products', compact('products'));
    }

    # ADD TO WISHLIST
    public function addToWishlist(Request $request){
        $productId = $request->input('productId');
        $userId    = Auth::id();
        if(!$userId){
            return response()->json([
                'success' => false,
                'message' => __('messages.login_required')
            ]);
        }
        $product = DB::table('products')->where('id', $productId)->first();
        if(!$product){
            return response()->json([
                'success' => false,
                'message' => __('messages.product_not_found')
            ]);
        }
        $existingWishlistItem = DB::table('wishlist')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
        if($existingWishlistItem){
            DB::table('wishlist')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->delete();
            $wishlistProductIds = session('wishlist_product_ids', []);
            $wishlistProductIds = array_filter($wishlistProductIds, fn($id) => $id != $productId);
            session(['wishlist_product_ids' => $wishlistProductIds]);
            $wishlistCount = DB::table('wishlist')->where('user_id', $userId)->count();
            return response()->json([
                'success'       => true,
                'wish'          => 0,
                'message'       => __('messages.removed_from_wishlist'),
                'wishlistCount' => $wishlistCount
            ]);
        }else{
            DB::table('wishlist')
                ->insert([
                    'user_id' => $userId,
                    'product_id' => $productId
                ]);
            session()->push('wishlist_product_ids', $productId);
            $wishlistCount = DB::table('wishlist')->where('user_id', $userId)->count();
            return response()->json([
                'success' => true,
                'wish' => 1,
                'message' => __('messages.added_to_wishlist'),
                'wishlistCount' => $wishlistCount
            ]);
        }
    }

    # SUBCATEGORY DETAILS
    public function getSubCategory(Request $request){
        $locale = app()->getLocale();
        $subcategories = DB::table('subCategory')
            ->select(
                '*',
                DB::raw("COALESCE(subCategory_{$locale}, subCategory_en) as subCategory")
            )
            ->where('category', $request->category_id)
            ->where('status', 1)
            ->get();
        return response()->json($subcategories);
    }

    # GET PRODUCT DETAILS
    public function getProductDetails(Request $request){
        $locale = app()->getLocale();
        $product = DB::table('products')
            ->select(
                'products.*',
                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                DB::raw("(
                    SELECT GROUP_CONCAT(DISTINCT sizes.size ORDER BY sizes.size)
                    FROM product_storage
                    JOIN sizes ON product_storage.size_id = sizes.id
                    WHERE product_storage.product_id = products.id
                    AND product_storage.status = 1
                ) as sizes")
            )
            ->where('products.id', $request->product_id)
            ->where('products.status', 1)
            ->first();
        return response()->json($product);
    }

    # ADD TO CART
    public function addToCart(Request $request){
        $productId = $request->input('productId');
        $variantId = $request->input('variantId');
        $size      = $request->input('selectedSize');
        $action    = $request->input('action') ?? '';
        $userId    = Auth::id();
        if(!$userId){
            return response()->json([
                'success' => false,
                'message' => __('messages.login_required')
            ]);
        }
        $product = DB::table('products')->where('id', $productId)->first();
        if(!$product){
            return response()->json([
                'success' => false,
                'message' => __('messages.product_not_found')
            ]);
        }
        // Check stock availability
        $storage = DB::table('product_storage')
            ->join('sizes', 'product_storage.size_id', '=', 'sizes.id')
            ->where('product_storage.product_id', $productId)
            ->where('product_storage.variant_id', $variantId)
            ->where('sizes.size', $size)
            ->where('product_storage.status', 1)
            ->first();
        // Check if item already exists in cart
        $existingCartItem = DB::table('cart')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('variant_id', $variantId)
            ->where('size', $size)
            ->first();
        if($existingCartItem){
            // Remove from cart
            DB::table('cart')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('variant_id', $variantId)
                ->where('size', $size)
                ->delete();
            $cartProductIds = session('cart_product_ids', []);
            $cartKey        = $productId . '_' . $variantId;
            $cartProductIds = array_filter($cartProductIds, fn($id) => $id != $cartKey);
            session(['cart_product_ids' => array_values($cartProductIds)]);
        }else{
            if($action !== 'remove'){
                if(!$storage || $storage->current_quantity <= 0){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.out_of_stock', ['size' => $size])
                    ]);
                }
                DB::table('cart')->insert([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'size' => $size,
                    'cart_quantity' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $cartKey = $productId . '_' . $variantId;
                session()->push('cart_product_ids', $cartKey);
            }
        }
        $cartlistcount = DB::table('cart')->where('user_id', $userId)->count();
        // Calculate totals with variant prices
        $cartItems = DB::table('cart')
            ->join('products', 'cart.product_id', '=', 'products.id')
            ->leftJoin('product_variants as pv', 'cart.variant_id', '=', 'pv.id')
            ->where('cart.user_id', $userId)
            ->where('products.status', 1)
            ->select(
                'products.*',
                'cart.cart_quantity',
                'cart.size',
                DB::raw('COALESCE(pv.price, products.price) as final_price'),
                DB::raw('COALESCE(pv.actualPrice, products.actualPrice) as final_actual_price')
            )
            ->get();
        $subtotal = $cartItems->sum(fn($item) => $item->final_price * $item->cart_quantity);
        $discount = $cartItems->sum(fn($item) => ($item->final_actual_price - $item->final_price) * $item->cart_quantity);
        $total    = $subtotal;
        return response()->json([
            'success'       => true,
            'incart'        => $existingCartItem ? 0 : 1,
            'message'       => $existingCartItem ? __('messages.removed_from_cart') : __('messages.added_to_cart'),
            'cartlistcount' => $cartlistcount,
            'subtotal'      => $subtotal,
            'discount'      => $discount,
            'total'         => $total
        ]);
    }

    # ADD QUANTITY TO CART
    public function addQuantitycart(Request $request){
        $userId    = Auth::id();
        $productId = $request->input('itemId');
        $action    = $request->input('action');
        $size      = $request->input('size');
        if(!$userId || !$productId || !$size || !in_array($action, ['increase', 'decrease'])){
            return response()->json([
                'success' => false,
                'message' => __('messages.invalid_request')
            ]);
        }
        $cartItem = DB::table('cart')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('size', $size)
            ->first();
        if(!$cartItem){
            return response()->json([
                'success' => false,
                'message' => __('messages.item_not_found_in_cart')
            ]);
        }
        $storage = DB::table('product_storage')
            ->join('sizes', 'product_storage.size_id', '=', 'sizes.id')
            ->where('product_storage.product_id', $productId)
            ->where('sizes.size', $size)
            ->where('product_storage.status', 1)
            ->first();
        if(!$storage){
            return response()->json([
                'success' => false,
                'message' => __('messages.stock_information_not_found')
            ]);
        }
        $availableQuantity = $storage->current_quantity;
        $quantity          = $cartItem->cart_quantity;
        if($action === 'increase'){
            if((int)$quantity < (int)$availableQuantity){
                $quantity += 1;
            }else{
                return response()->json([
                    'success' => false,
                    'message' => __('messages.maximum_stock_reached')
                ]);
            }
        }else 
        if($action === 'decrease' && $quantity > 1){
            $quantity -= 1;
        }
        DB::table('cart')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('size', $size)
            ->update(['cart_quantity' => $quantity]);
        $cartItems = DB::table('cart')
            ->join('products', 'cart.product_id', '=', 'products.id')
            ->where('cart.user_id', $userId)
            ->where('products.status', 1)
            ->select('products.*', 'cart.cart_quantity', 'cart.size')
            ->get();
        if($cartItems->isEmpty()){
            return response()->json([
                'success'  => true,
                'quantity' => $quantity
            ]);
        }
        $subtotal = $cartItems->sum(fn($item) => $item->price * $item->cart_quantity);
        $discount = $cartItems->sum(fn($item) => ($item->actualPrice - $item->price) * $item->cart_quantity);
        $total    = $subtotal;
        return response()->json([
            'success'  => true,
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total'    => $total
        ]);
    }

    # ADD SIZE
    public function addSize(Request $request){
        $userId    = Auth::id();
        $productId = $request->input('id');
        $newSize   = $request->input('size');
        if(!$userId || !$productId || !$newSize){
            return response()->json([
                'success' => false,
                'message' => __('messages.invalid_request')
            ]);
        }
        $cartItem = DB::table('cart')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
        if(!$cartItem){
            return response()->json([
                'success' => false,
                'message' => __('messages.item_not_found_in_cart')
            ]);
        }
        $stock = DB::table('product_storage')
            ->join('sizes', 'product_storage.size_id', '=', 'sizes.id')
            ->where('product_storage.product_id', $productId)
            ->where('sizes.size', $newSize)
            ->where('product_storage.status', 1)
            ->first();
        if(!$stock || $stock->current_quantity < $cartItem->cart_quantity){
            return response()->json([
                'success' => false,
                'message' => __('messages.out_of_stock', ['size' => $newSize])
            ]);
        }
        DB::table('cart')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->update(['size' => $newSize]);
        return response()->json([
            'success' => true,
            'message' => __('messages.size_updated_successfully')
        ]);
    }

    # REMOVE FROM CART
    public function removeCart(Request $request){
        $cartId    = $request->input('cartId');
        $productId = $request->input('productId');
        $variantId = $request->input('variantId');
        $size      = $request->input('size'); 
        $userId    = Auth::id();
        if(!$userId){
            return response()->json([
                'success' => false,
                'message' => __('messages.login_required')
            ]);
        }
        # Verify product exists
        $product = DB::table('products')->where('id', $productId)->first();
        if(!$product){
            return response()->json([
                'success' => false,
                'message' => __('messages.product_not_found')
            ]);
        }
        # Check if item exists with product_id, variant_id AND size
        $existingCartItem = DB::table('cart')
            ->where('id', $cartId)
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('variant_id', $variantId)
            ->where('size', $size) 
            ->first();
        if($existingCartItem){
            // Delete the specific cart item by cart_id
            DB::table('cart')
                ->where('id', $cartId)
                ->where('user_id', $userId)
                ->delete();
            // Only remove from session if NO other instances of this product exist
            // (checking if same product with ANY variant/size combination exists)
            $remainingItems = DB::table('cart')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->count();
            if($remainingItems == 0){
                $cartProductIds = session('cart_product_ids', []);
                $cartProductIds = array_filter($cartProductIds, fn($id) => $id != $productId);
                session(['cart_product_ids' => array_values($cartProductIds)]);
            }
        }
        // Get updated cart count
        $cartlistcount = DB::table('cart')->where('user_id', $userId)->count();
        // Recalculate cart totals using the helper method
        $cartSummary = $this->calculateCartSummary($userId);
        return response()->json([
            'success'       => true,
            'incart'        => 0,
            'message'       => __('messages.removed_from_cart'),
            'cartlistcount' => $cartlistcount,
            'subtotal'      => $cartSummary['subtotal'],
            'discount'      => $cartSummary['discount'],
            'total'         => $cartSummary['total']
        ]);
    }

       # Calculate cart summary (helper method)
    private function calculateCartSummary($userId){
        $locale = app()->getLocale();
        
        // Normal items
        $normalItems = DB::table('cart')
            ->join('products', 'cart.product_id', '=', 'products.id')
            ->where('cart.user_id', $userId)
            ->where('cart.is_combo', 0)
            ->whereNotNull('cart.product_id')
            ->where('products.status', 1)
            ->select('products.price', 'products.actualPrice', 'cart.cart_quantity')
            ->get();
        
        // Combo items
        $comboItems = DB::table('cart')
            ->join('combo_offers', 'cart.combo_id', '=', 'combo_offers.id')
            ->where('cart.user_id', $userId)
            ->where('cart.is_combo', 1)
            ->where('combo_offers.is_active', 1)
            ->select('combo_offers.combo_price as price', 'combo_offers.original_total_price as actualPrice')
            ->get();
        
        $subtotal = 0;
        $discount = 0;
        
        foreach($normalItems as $item){
            $subtotal += $item->price * $item->cart_quantity;
            $discount += ($item->actualPrice - $item->price) * $item->cart_quantity;
        }
        
        foreach($comboItems as $item){
            $subtotal += $item->price;
            $discount += ($item->actualPrice - $item->price);
        }
        
        $total = $subtotal;
        
        return [
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'discount' => number_format($discount, 2, '.', ''),
            'total' => number_format($total, 2, '.', '')
        ];
    }

    # FILTER
    public function filterProducts(Request $request){
        try{
            $locale        = app()->getLocale();
            $minPrice      = $request->min_price;
            $maxPrice      = $request->max_price;
            $categoryId    = $request->categoryId;
            $sort          = $request->sort;
            $subCategories = $request->input('subCategory', []);
            if(!$categoryId){
                return response()->json([
                    'success' => false,
                    'message' => 'Category ID is required'
                ], 400);
            }
            $query = DB::table('products')
                ->join('category', 'products.category', '=', 'category.id')
                ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
                ->leftJoin('product_variants as pv', function($join){
                    $join->on('products.id', '=', 'pv.parent_product_id')
                        ->where('pv.is_default', '=', 1)
                        ->where('pv.status', 1);
                })
                ->select(
                    'products.id',
                    DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                    DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                    DB::raw("COALESCE(products.image,pv.variant_image) as image"),
                    DB::raw("COALESCE(pv.price, products.price) as price"),
                    'products.actualPrice',
                    'products.discount',
                    'pv.id as variant_id',
                    DB::raw("(
                        SELECT GROUP_CONCAT(DISTINCT sizes.size ORDER BY sizes.id)
                        FROM product_storage ps
                        JOIN sizes ON ps.size_id = sizes.id
                        WHERE ps.product_id = products.id
                        AND ps.variant_id = pv.id
                        AND ps.current_quantity > 0
                        AND ps.status = 1
                    ) as sizes"),
                    'products.slug as product_slug',
                    'subCategory.slug as subcategory_slug',
                    'category.slug as category_slug'
                )
                ->where('products.status', 1)
                ->where('subCategory.status', 1)
                ->where('category.status', 1);
            // Filters
            if($categoryId){
                $query->where('products.category', $categoryId);
            }
            if(!empty($subCategories)){
                $query->whereIn('products.subCategory', $subCategories);
            }
            if($minPrice || $maxPrice){
                $minPrice = $minPrice ?? 0;
                $maxPrice = $maxPrice ?? PHP_INT_MAX;
                $query->whereBetween(DB::raw("COALESCE(pv.price, products.price)"), [$minPrice, $maxPrice]);
            }
            // Sorting
            switch ($sort) {
                case '1': // Newest
                    $query->orderBy('products.created_at', 'desc');
                    break;
                case '2': // Price: Low to High
                    $query->orderBy(DB::raw("COALESCE(pv.price, products.price)"), 'asc');
                    break;
                case '3': // Price: High to Low
                    $query->orderBy(DB::raw("COALESCE(pv.price, products.price)"), 'desc');
                    break;
                default:
                    $query->orderBy('products.created_at', 'desc');
            }
            $products = $query->get();
            $wishlistProductIds = session('wishlist_product_ids', []);
            $cartProductIds     = session('cart_product_ids', []);
            return response()->json([
                'success'            => true,
                'products'           => $products,
                'wishlistProductIds' => $wishlistProductIds,
                'cartProductIds'     => $cartProductIds
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong'),
                'errors'  => [$e->getMessage()]
            ], 500);
        }
    }
    
    # Add Combo to Cart 
    public function addComboToCart(Request $request){
        $comboId = $request->input('comboId');
        $userId  = Auth::id();
        if(!$userId){
            return response()->json([
                'success' => false, 
                'message' => __('messages.login_required')
            ]);
        }
        
        // Validate combo exists and is active
        $combo = DB::table('combo_offers')
            ->where('id', $comboId)
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->where(function ($query) {
                $now = now();
                $query->whereNull('valid_from')
                    ->orWhere('valid_from', '<=', $now);
            })
            ->where(function ($query) {
                $now = now();
                $query->whereNull('valid_to')
                    ->orWhere('valid_to', '>=', $now);
            })
            ->first();
        
        if(!$combo){
            return response()->json([
                'success' => false, 
                'message' => 'Combo offer is not available'
            ]);
        }
        
        // Check if combo already in cart
        $exists = DB::table('cart')
            ->where('user_id', $userId)
            ->where('combo_id', $comboId)
            ->where('is_combo', 1)
            ->exists();
        
        if($exists){
            return response()->json([
                'success' => false, 
                'message' => 'This combo is already in your cart'
            ]);
        }
        
        // Insert combo into cart
        DB::table('cart')->insert([
            'user_id'       => $userId,
            'product_id'    => null, // No product_id for combos
            'combo_id'      => $comboId,
            'is_combo'      => 1,
            'size'          => null, // No size for combos
            'cart_quantity' => 1,
            'status'        => 1,
            'created_at'    => now(),
            'updated_at'    => now()
        ]);
        
        // Update session
        $cartProductIds = session('cart_product_ids', []);
        $cartProductIds[] = 'combo_' . $comboId; // Add combo with prefix
        session(['cart_product_ids' => array_values(array_unique($cartProductIds))]);
        
        // Recalculate totals
        $totals = $this->getCartTotals($userId);
        
        return response()->json([
            'success'       => true,
            'message'       => __('messages.combo_added_to_cart'),
            'cartlistcount' => $totals['count'],
            'subtotal'      => $totals['subtotal'],
            'discount'      => $totals['discount'],
            'total'         => $totals['total']
        ]);
    }

    # Remove Combo from Cart 
    public function removeComboFromCart(Request $request){
        $comboId = $request->input('comboId');
        $userId  = Auth::id();
        if(!$userId){
            return response()->json([
                'success' => false,
                'message' => __('messages.login_required')
            ]);
        }
        // Delete combo from cart
        $deleted = DB::table('cart')
            ->where('user_id', $userId)
            ->where('combo_id', $comboId)
            ->where('is_combo', 1)
            ->delete();
        
        if(!$deleted){
            return response()->json([
                'success' => false,
                'message' => 'Combo not found in cart'
            ]);
        }
        
        // Update session
        $cartProductIds = session('cart_product_ids', []);
        $cartProductIds = array_filter($cartProductIds, fn($id) => $id !== 'combo_' . $comboId);
        session(['cart_product_ids' => array_values($cartProductIds)]);
        
        // Recalculate totals
        $totals = $this->getCartTotals($userId);
        
        return response()->json([
            'success'       => true,
            'message'       => __('messages.combo_removed_from_cart'),
            'cartlistcount' => $totals['count'],
            'subtotal'      => $totals['subtotal'],
            'discount'      => $totals['discount'],
            'total'         => $totals['total']
        ]);
    }

    # Helper: Get cart totals including combos
    private function getCartTotals($userId){
        // Get regular products
        $regularItems = DB::table('cart')
            ->join('products', 'cart.product_id', '=', 'products.id')
            ->where('cart.user_id', $userId)
            ->where('cart.status', 1)
            ->where(function($query) {
                $query->where('cart.is_combo', 0)
                    ->orWhereNull('cart.is_combo');
            })
            ->whereNotNull('cart.product_id')
            ->select(
                'products.price', 
                'products.actualPrice', 
                'cart.cart_quantity'
            )
            ->get();
        
        // Get combo offers
        $comboItems = DB::table('cart')
            ->join('combo_offers', 'cart.combo_id', '=', 'combo_offers.id')
            ->where('cart.user_id', $userId)
            ->where('cart.status', 1)
            ->where('cart.is_combo', 1)
            ->whereNotNull('cart.combo_id')
            ->select(
                'combo_offers.combo_price as price', 
                'combo_offers.original_total_price as actualPrice', 
                'cart.cart_quantity'
            )
            ->get();
        
        $subtotal = 0;
        $discount = 0;
        
        // Calculate regular items
        foreach($regularItems as $item){
            $itemPrice = floatval($item->price);
            $itemActualPrice = floatval($item->actualPrice ?? $item->price);
            $quantity = intval($item->cart_quantity);
            
            $subtotal += $itemPrice * $quantity;
            if($itemActualPrice > $itemPrice){
                $discount += ($itemActualPrice - $itemPrice) * $quantity;
            }
        }
        
        // Calculate combo items
        foreach($comboItems as $item){
            $comboPrice = floatval($item->price);
            $originalPrice = floatval($item->actualPrice);
            $quantity = intval($item->cart_quantity);
            
            $subtotal += $comboPrice * $quantity;
            if($originalPrice > $comboPrice){
                $discount += ($originalPrice - $comboPrice) * $quantity;
            }
        }
        
        $total = $subtotal;
        
        // Get total count of items (both regular and combo)
        $count = DB::table('cart')
            ->where('user_id', $userId)
            ->where('status', 1)
            ->count();
        
        return [
            'subtotal' => number_format($subtotal, 2),
            'discount' => number_format($discount, 2),
            'total'    => number_format($total, 2),
            'count'    => $count
        ];
    }
}