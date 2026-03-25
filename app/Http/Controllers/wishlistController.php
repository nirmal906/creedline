<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $locale = app()->getLocale();

        # Fetch products from the database that are in the user's wishlist
        $products = DB::table('wishlist')
            ->join('products', 'wishlist.product_id', '=', 'products.id')
            ->join('category', 'products.category', '=', 'category.id')
            ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
            ->select(
                'products.id',
                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                'products.image',
                'products.price',
                'products.discount',
                'products.actualPrice',
                'products.color',
                'products.slug as product_slug',
                'category.slug as category_slug',
                'subCategory.slug as subcategory_slug',
                DB::raw("(
                    SELECT GROUP_CONCAT(DISTINCT sizes.size ORDER BY sizes.size)
                    FROM product_storage
                    JOIN sizes ON product_storage.size_id = sizes.id
                    WHERE product_storage.product_id = products.id
                    AND product_storage.status = 1
                ) as sizes") // Dynamic available sizes for the product
            )
            ->where('wishlist.user_id', $userId)
            ->where('products.status', 1)
            ->where('category.status', 1)
            ->where('subCategory.status', 1)
            ->get();

        # Fetch company details for price type and other settings
        $companyDetails = DB::table('companyInformation')
            ->select('price_type')
            ->where('status', 1)
            ->first();

        return view('wishlist.wishlist', compact('products', 'companyDetails'));
    }
}