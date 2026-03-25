<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class CartController extends Controller{
    public function index(Request $request){
        if(!Auth::check()){
            return redirect()->route('login')->with('error', 'Please login to view your cart.');
        }
        
        $userId = Auth::id();
        $locale = app()->getLocale();
        $companyDetails = DB::table('companyInformation')->first();
        
        // Normal products in cart with color variants (simplified query)
        $normalItems = DB::table('cart')
            ->join('products', 'cart.product_id', '=', 'products.id')
            ->join('category', 'products.category', '=', 'category.id')
            ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
            ->leftJoin('product_variants', 'cart.variant_id', '=', 'product_variants.id')
            ->leftJoin('colors', 'product_variants.color_id', '=', 'colors.id')
            ->where('cart.user_id', $userId)
            ->where('cart.is_combo', 0)
            ->whereNotNull('cart.product_id')
            ->where('products.status', 1)
            ->select(
                'cart.id as cart_id',
                'products.id',
                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                'products.image',
                'products.price',
                'products.actualPrice',
                'products.slug as product_slug',
                'category.slug as category_slug',
                'subCategory.slug as subcategory_slug',
                'cart.cart_quantity',
                'cart.size as cart_size',
                'cart.variant_id',
                DB::raw("COALESCE(product_variants.variant_image, products.image) as variant_image"),
                DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                'colors.color_code',
                'colors.id as color_id'
            )
            ->get();
        
        // Get available sizes and colors for each product separately
        foreach ($normalItems as $item) {
            // Get available sizes for the selected variant
            $sizes = DB::table('product_storage')
                ->join('sizes', 'product_storage.size_id', '=', 'sizes.id')
                ->where('product_storage.product_id', $item->id)
                ->where('product_storage.variant_id', $item->variant_id)
                ->where('product_storage.current_quantity', '>', 0)
                ->where('product_storage.status', 1)
                ->orderBy('sizes.size')
                ->pluck('sizes.size')
                ->unique()
                ->implode(',');
            
            $item->sizes = $sizes;
            
            // Get all available color variants for this product
            $availableColors = DB::table('product_variants')
                ->join('colors', 'product_variants.color_id', '=', 'colors.id')
                ->where('product_variants.parent_product_id', $item->id)
                ->where('product_variants.status', 1)
                ->select(
                    'product_variants.id as variant_id',
                    'colors.id as color_id',
                    DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                    'colors.color_code',
                    DB::raw("COALESCE(product_variants.variant_image, '{$item->image}') as variant_image")
                )
                ->get()
                ->map(function($color) {
                    return [
                        'variant_id' => $color->variant_id,
                        'color_id' => $color->color_id,
                        'color_name' => $color->color_name,
                        'color_code' => $color->color_code,
                        'variant_image' => $color->variant_image
                    ];
                })
                ->toArray();
            
            $item->available_colors = $availableColors;
            $item->item_type = 'normal';
            $item->combo_id = null;
            $item->combo_name = null;
            $item->combo_image = null;
        }
        
        // Combo items in cart (unchanged)
        $comboItems = DB::table('cart')
            ->join('combo_offers', 'cart.combo_id', '=', 'combo_offers.id')
            ->where('cart.user_id', $userId)
            ->where('cart.is_combo', 1)
            ->where('combo_offers.is_active', 1)
            ->select(
                'combo_offers.id as combo_id',
                DB::raw("COALESCE(combo_offers.combo_name_{$locale}, combo_offers.combo_name_en) as combo_name"),
                'combo_offers.combo_price as price',
                'combo_offers.original_total_price as actualPrice',
                'combo_offers.image as combo_image'
            )
            ->get();
        
        // Add required fields to combo items
        foreach ($comboItems as $item) {
            $item->cart_quantity = 1;
            $item->item_type = 'combo';
            $item->cart_id = null;
            $item->id = null;
            $item->products = null;
            $item->product_slug = null;
            $item->category_slug = null;
            $item->subcategory_slug = null;
            $item->cart_size = null;
            $item->sizes = null;
            $item->variant_id = null;
            $item->variant_image = null;
            $item->color_name = null;
            $item->color_code = null;
            $item->color_id = null;
            $item->available_colors = null;
        }
        
        // Merge both collections
        $cartItems = $normalItems->merge($comboItems);
        
        // Calculate totals
        $subtotal = 0;
        $discount = 0;
        
        foreach ($normalItems as $item) {
            $subtotal += $item->price * $item->cart_quantity;
            $discount += ($item->actualPrice - $item->price) * $item->cart_quantity;
        }
        
        foreach ($comboItems as $item) {
            $subtotal += $item->price;
            $discount += ($item->actualPrice - $item->price);
        }
        
        $total = $subtotal;
        
        return view('cart.cart', compact('cartItems', 'subtotal', 'discount', 'total', 'companyDetails'));
    }

    public function changeVariant(Request $request){
        if(!Auth::check()){
            return response()->json(['success' => false, 'message' => 'Please login first']);
        }
        
        $cartId = $request->cartId;
        $variantId = $request->variantId;
        $productId = $request->productId;
        $locale = app()->getLocale();
        
        // Update cart with new variant
        DB::table('cart')
            ->where('id', $cartId)
            ->where('user_id', Auth::id())
            ->update([
                'variant_id' => $variantId,
                'size' => null, // Reset size when changing color
                'updated_at' => now()
            ]);
        
        // Get variant details
        $variant = DB::table('product_variants')
            ->join('colors', 'product_variants.color_id', '=', 'colors.id')
            ->where('product_variants.id', $variantId)
            ->select(
                'product_variants.variant_image',
                DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name")
            )
            ->first();
        
        // Get available sizes for this variant
        $sizes = DB::table('product_storage')
            ->join('sizes', 'product_storage.size_id', '=', 'sizes.id')
            ->where('product_storage.product_id', $productId)
            ->where('product_storage.variant_id', $variantId)
            ->where('product_storage.current_quantity', '>', 0)
            ->where('product_storage.status', 1)
            ->orderBy('sizes.size')
            ->pluck('sizes.size')
            ->unique()
            ->toArray();
        
        return response()->json([
            'success' => true,
            'variant_image' => $variant->variant_image ?? '',
            'color_name' => $variant->color_name ?? '',
            'sizes' => $sizes,
            'message' => 'Color variant changed successfully'
        ]);
    }

    # Update size for cart item (cart page specific)
    public function updateCartSize(Request $request){
        $userId    = Auth::id();
        $cartId    = $request->input('cartId');
        $productId = $request->input('productId');
        $variantId = $request->input('variantId');
        $newSize   = $request->input('size');
        
        if(!$userId || !$cartId || !$newSize){
            return response()->json([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }
        
        // Get cart item
        $cartItem = DB::table('cart')
            ->where('id', $cartId)
            ->where('user_id', $userId)
            ->first();
        
        if(!$cartItem){
            return response()->json([
                'success' => false,
                'message' => 'Item not found in cart'
            ]);
        }
        
        // Check stock availability for the selected variant and size
        $stock = DB::table('product_storage')
            ->join('sizes', 'product_storage.size_id', '=', 'sizes.id')
            ->where('product_storage.product_id', $productId)
            ->where('product_storage.variant_id', $variantId)
            ->where('sizes.size', $newSize)
            ->where('product_storage.status', 1)
            ->select('product_storage.current_quantity')
            ->first();
        
        if(!$stock || $stock->current_quantity < $cartItem->cart_quantity){
            return response()->json([
                'success' => false,
                'message' => 'Selected size is out of stock'
            ]);
        }
        
        // Update size in cart
        DB::table('cart')
            ->where('id', $cartId)
            ->where('user_id', $userId)
            ->update([
                'size' => $newSize,
                'updated_at' => now()
            ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Size updated successfully'
        ]);
    }

    # Update quantity for cart item
    public function addQuantitycart(Request $request){
        $userId    = Auth::id();
        $cartId    = $request->input('cartId');
        $productId = $request->input('productId');
        $variantId = $request->input('variantId');
        $size      = $request->input('size');
        $action    = $request->input('action');
        if(!$userId || !$cartId || !$size){
            return response()->json([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }
        # Get cart item
        $cartItem = DB::table('cart')
            ->where('id', $cartId)
            ->where('user_id', $userId)
            ->first();
        if(!$cartItem){
            return response()->json([
                'success' => false,
                'message' => 'Item not found in cart'
            ]);
        }
        $currentQuantity = $cartItem->cart_quantity;
        $newQuantity     = $currentQuantity;
        if($action === 'increase'){
            $newQuantity = $currentQuantity + 1;
        }else
        if($action === 'decrease' && $currentQuantity > 1){
            $newQuantity = $currentQuantity - 1;
        }else{
            return response()->json([
                'success' => false,
                'message' => 'Invalid action or minimum quantity reached'
            ]);
        }
        # Check stock availability for variant + size combination
        $stock = DB::table('product_storage')
            ->join('sizes', 'product_storage.size_id', '=', 'sizes.id')
            ->where('product_storage.product_id', $productId)
            ->where('product_storage.variant_id', $variantId)
            ->where('sizes.size', $size)
            ->where('product_storage.status', 1)
            ->select('product_storage.current_quantity')
            ->first();
        if(!$stock || $stock->current_quantity < $newQuantity){
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock available'
            ]);
        }
        # Update quantity
        DB::table('cart')
            ->where('id', $cartId)
            ->where('user_id', $userId)
            ->update([
                'cart_quantity' => $newQuantity,
                'updated_at' => now()
            ]);
        # Recalculate cart totals
        $cartSummary = $this->calculateCartSummary($userId);
        $cartlistcount = DB::table('cart')->where('user_id', $userId)->count();
        return response()->json([
            'success' => true,
            'message' => 'Quantity updated',
            'subtotal' => $cartSummary['subtotal'],
            'discount' => $cartSummary['discount'],
            'total' => $cartSummary['total'],
            'cartlistcount' => $cartlistcount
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
}
?>