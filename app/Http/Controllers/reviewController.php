<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Validator;
    use Carbon\Carbon;
    use App\Models\Review;
    class ReviewController extends Controller{

        public function index(){
            return view('admin.review.review');
        }

        public function datatable(Request $request){
            if($request->ajax()){
                $locale = app()->getLocale();
                $data   = DB::table('product_reviews as pr')
                    ->join('users as u', 'u.id', '=', 'pr.user_id')
                    ->join('products as p', function ($join) use ($locale) {
                        $join->on('p.id', '=', 'pr.product_id');
                    })
                    ->select(
                        'pr.id',
                        'pr.rating',
                        'pr.title',
                        'pr.review_text',
                        'pr.images',
                        'pr.status',
                        'pr.created_at',
                        'u.name as user_name',
                        DB::raw("COALESCE(p.products_{$locale}, p.products_en) as product_name")
                    )
                    ->whereNull('pr.deleted_at');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('rating', function ($row) {
                        $stars = '';
                        for ($i = 1; $i <= 5; $i++) {
                            $stars .= $i <= $row->rating ? '<i class="text-yellow-400 fas fa-star"></i>' : '<i class="text-gray-300 fas fa-star"></i>';
                        }
                        return $stars;
                    })
                    ->editColumn('images', function ($row) {
                        if ($row->images) {
                            $imgs = json_decode($row->images);
                            $html = '';
                            foreach ($imgs as $img) {
                                $html .= '<img src="' . asset('images/reviews/' . $img) . '" class="w-12 h-12 object-cover rounded mr-1" />';
                            }
                            return $html;
                        }
                        return '-';
                    })
                    ->editColumn('status', function ($row) {
                        $badge = $row->status == 1 ? 'bg-green-100 text-green-800' : ($row->status == 2 ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800');
                        $text = $row->status == 1 ? 'Approved' : ($row->status == 2 ? 'Rejected' : 'Pending');
                        return '<span class="px-2 py-1 text-xs font-medium rounded-full ' . $badge . '">' . $text . '</span>';
                    })
                    ->editColumn('created_at', function ($row) {
                        return \Carbon\Carbon::parse($row->created_at)->format('d M Y');
                    })
                    ->addColumn('action', function ($row) {
                        $approveBtn = $row->status != 1 ? '<a href="javascript:void(0);" class="approve-review text-green-600 hover:text-green-900 mr-3" data-id="' . $row->id . '">Approve</a>' : '';
                        $rejectBtn = $row->status != 2 ? '<a href="javascript:void(0);" class="reject-review text-red-600 hover:text-red-900 mr-3" data-id="' . $row->id . '">Reject</a>' : '';
                        return $approveBtn . $rejectBtn;
                    })
                    ->rawColumns(['rating', 'images', 'status', 'action'])
                    ->make(true);
            }
        }

        public function approve(Request $request){
            $id = $request->id;
            $review = DB::table('product_reviews')->where('id', $id)->first();
            if (!$review) {
                return response()->json(['success' => false, 'message' => 'Review not found'], 404);
            }
            DB::table('product_reviews')->where('id', $id)->update(['status' => 1, 'updated_at' => now()]);
            ReviewController::updateProductRatingStats($review->product_id);
            return response()->json(['success' => true, 'message' => 'Review approved successfully']);
        }

        public function reject(Request $request){
            $id = $request->id;
            $review = DB::table('product_reviews')->where('id', $id)->first();
            if (!$review) {
                return response()->json(['success' => false, 'message' => 'Review not found'], 404);
            }
            DB::table('product_reviews')->where('id', $id)->update(['status' => 2, 'updated_at' => now()]);
            // Optionally recalc stats (removes from averages)
            ReviewController::updateProductRatingStats($review->product_id);
            return response()->json(['success' => true, 'message' => 'Review rejected']);
        }


        public function checkExistingReviews(Request $request){
            $productIds = $request->product_ids;
            $reviewedProducts = DB::table('product_reviews')
                ->where('user_id', Auth::id())
                ->where('order_id', $request->order_id)
                ->whereIn('product_id', $productIds)
                ->whereNull('deleted_at')
                ->pluck('product_id')
                ->toArray();
            return response()->json([
                'success' => true,
                'reviewed_products' => $reviewedProducts
            ]);
        }

        # Store a new review
        public function store(Request $request){
            $validator = Validator::make($request->all(), [
                'product_id'  => 'required|exists:products,id',
                'order_id'    => 'nullable|exists:orders,id',
                'rating'      => 'required|integer|min:1|max:5',
                'title'       => 'nullable|string|max:255',
                'review_text' => 'required|string|min:10|max:1000',
                'images.*'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);
            if($validator->fails()){
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            try{
                // Check if user already reviewed this product
                $existingReview = DB::table('product_reviews')
                    ->where('user_id', Auth::id())
                    ->where('product_id', $request->product_id)
                    ->whereNull('deleted_at')
                    ->first();
                if($existingReview){
                    return response()->json([
                        'success' => false,
                        'message' => 'You have already reviewed this product'
                    ], 400);
                }
                // Check if verified purchase
                $isVerifiedPurchase = 0;
                if ($request->order_id) {
                    $orderItem = DB::table('order_items')
                        ->join('orders', 'orders.id', '=', 'order_items.order_id')
                        ->where('orders.id', $request->order_id)
                        ->where('orders.user_id', Auth::id())
                        ->where('order_items.product_id', $request->product_id)
                        ->where('orders.admin_order_sts', 4) // Delivered
                        ->first();
                    if ($orderItem) {
                        $isVerifiedPurchase = 1;
                    }
                }
                // Handle image uploads
                $images = [];
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        $filename = uniqid() . '-' . time() . '.' . $image->getClientOriginalExtension();
                        $image->move(public_path('images/reviews'), $filename);
                        $images[] = $filename;
                    }
                }
                // Insert review
                $reviewId = DB::table('product_reviews')->insertGetId([
                    'user_id' => Auth::id(),
                    'product_id' => $request->product_id,
                    'order_id' => $request->order_id,
                    'rating' => $request->rating,
                    'title' => $request->title,
                    'review_text' => $request->review_text,
                    'images' => !empty($images) ? json_encode($images) : null,
                    'is_verified_purchase' => $isVerifiedPurchase,
                    'status' => 0, // Pending approval
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                return response()->json([
                    'success' => true,
                    'message' => 'Review submitted successfully! It will be visible after admin approval.',
                    'review_id' => $reviewId
                ]);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => 'Error submitting review: ' . $e->getMessage()
                ], 500);
            }
        }

        # Get reviews for a product
        public function getProductReviews($productId, Request $request){
            $perPage = $request->get('per_page', 10);
            $sortBy = $request->get('sort_by', 'recent'); // recent, helpful, rating_high, rating_low
            $ratingFilter = $request->get('rating_filter', null);
            $query = DB::table('product_reviews')
                ->join('users', 'users.id', '=', 'product_reviews.user_id')
                ->where('product_reviews.product_id', $productId)
                ->where('product_reviews.status', 1) // Approved only
                ->whereNull('product_reviews.deleted_at')
                ->select(
                    'product_reviews.*',
                    'users.name as user_name',
                    'users.first_name',
                    'users.last_name'
                );
            if ($ratingFilter) {
                $query->where('product_reviews.rating', $ratingFilter);
            }
            switch ($sortBy) {
                case 'helpful':
                    $query->orderBy('helpful_count', 'desc');
                    break;
                case 'rating_high':
                    $query->orderBy('rating', 'desc');
                    break;
                case 'rating_low':
                    $query->orderBy('rating', 'asc');
                    break;
                default:
                    $query->orderBy('product_reviews.created_at', 'desc');
            }
            $reviews = $query->paginate($perPage);
            // Get rating statistics
            $stats = DB::table('product_reviews')
                ->where('product_id', $productId)
                ->where('status', 1)
                ->whereNull('deleted_at')
                ->select(
                    DB::raw('COUNT(*) as total_reviews'),
                    DB::raw('AVG(rating) as average_rating'),
                    DB::raw('SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star'),
                    DB::raw('SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star'),
                    DB::raw('SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star'),
                    DB::raw('SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star'),
                    DB::raw('SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star')
                )
                ->first();
            return response()->json([
                'success' => true,
                'reviews' => $reviews,
                'statistics' => $stats
            ]);
        }

        # Mark review as helpful
        public function markHelpful($reviewId, Request $request){
            try {
                $userId = Auth::id();
                // Check if already marked
                $existing = DB::table('review_helpful')
                    ->where('review_id', $reviewId)
                    ->where('user_id', $userId)
                    ->first();
                if ($existing) {
                    // Toggle or remove
                    DB::table('review_helpful')
                        ->where('id', $existing->id)
                        ->delete();
                    DB::table('product_reviews')
                        ->where('id', $reviewId)
                        ->decrement('helpful_count');
                    return response()->json([
                        'success' => true,
                        'message' => 'Feedback removed',
                        'action' => 'removed'
                    ]);
                }
                // Add helpful mark
                DB::table('review_helpful')->insert([
                    'review_id' => $reviewId,
                    'user_id' => $userId,
                    'is_helpful' => 1,
                    'created_at' => now()
                ]);
                DB::table('product_reviews')
                    ->where('id', $reviewId)
                    ->increment('helpful_count');
                return response()->json([
                    'success' => true,
                    'message' => 'Marked as helpful',
                    'action' => 'added'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ], 500);
            }
        }

        # Get user's reviews
        public function getUserReviews(){
            $reviews = DB::table('product_reviews')
                ->join('products', 'products.id', '=', 'product_reviews.product_id')
                ->where('product_reviews.user_id', Auth::id())
                ->whereNull('product_reviews.deleted_at')
                ->select(
                    'product_reviews.*',
                    'products.products_en',
                    'products.image as product_image'
                )
                ->orderBy('product_reviews.created_at', 'desc')
                ->get();
            return response()->json([
                'success' => true,
                'reviews' => $reviews
            ]);
        }

        # Update review
        public function update($reviewId, Request $request){
            $validator = Validator::make($request->all(), [
                'rating' => 'required|integer|min:1|max:5',
                'title' => 'nullable|string|max:255',
                'review_text' => 'required|string|min:10|max:1000'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            try {
                $review = DB::table('product_reviews')
                    ->where('id', $reviewId)
                    ->where('user_id', Auth::id())
                    ->first();
                if (!$review) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Review not found'
                    ], 404);
                }
                DB::table('product_reviews')
                    ->where('id', $reviewId)
                    ->update([
                        'rating' => $request->rating,
                        'title' => $request->title,
                        'review_text' => $request->review_text,
                        'status' => 0, // Reset to pending for re-approval
                        'updated_at' => now()
                    ]);
                return response()->json([
                    'success' => true,
                    'message' => 'Review updated successfully'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating review: ' . $e->getMessage()
                ], 500);
            }
        }

        # Delete review
        public function destroy($reviewId){
            try{
                $review = DB::table('product_reviews')
                    ->where('id', $reviewId)
                    ->where('user_id', Auth::id())
                    ->first();
                if(!$review){
                    return response()->json([
                        'success' => false,
                        'message' => 'Review not found'
                    ], 404);
                }
                DB::table('product_reviews')
                    ->where('id', $reviewId)
                    ->update(['deleted_at' => now()]);
                return response()->json([
                    'success' => true,
                    'message' => 'Review deleted successfully'
                ]);
            }catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting review: ' . $e->getMessage()
                ], 500);
            }
        }

        # Update product rating statistics
        public static function updateProductRatingStats($productId){
            $stats = DB::table('product_reviews')
                ->where('product_id', $productId)
                ->where('status', 1)
                ->whereNull('deleted_at')
                ->select(
                    DB::raw('COUNT(*) as total_reviews'),
                    DB::raw('AVG(rating) as average_rating'),
                    DB::raw('SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star'),
                    DB::raw('SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star'),
                    DB::raw('SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star'),
                    DB::raw('SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star'),
                    DB::raw('SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star')
                )
                ->first();
            $distribution = [
                '5' => $stats->five_star ?? 0,
                '4' => $stats->four_star ?? 0,
                '3' => $stats->three_star ?? 0,
                '2' => $stats->two_star ?? 0,
                '1' => $stats->one_star ?? 0
            ];
            DB::table('products')
                ->where('id', $productId)
                ->update([
                    'average_rating' => round($stats->average_rating ?? 0, 2),
                    'total_reviews' => $stats->total_reviews ?? 0,
                    'rating_distribution' => json_encode($distribution)
                ]);
        }
    }
?>