<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    class ModelController extends Controller{
        public function index(Request $request){
            $productData = DB::table('products')->where('status', 1)->get();
            return view('admin.model.model', compact('productData'));
        }

        public function datatable(Request $request){
            if($request->ajax()){
                $data = DB::table('model')
                    ->join('products', 'products.id', '=', 'model.productId')
                    ->select(
                        'model.*',
                        'products.image as productImage',
                        'products.id as product_id',
                        'products.products as productName',
                    )
                    ->where('products.status', 1)
                    ->where('model.status', 1)
                    ->orderBy('model.id', 'desc');
                    return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('productImage', function ($row){
                        if($row->productImage){
                            return '<img src="' . asset('images/products/' . $row->productImage) . '" class="w-10 h-10 rounded object-cover" />';
                        }
                        return null;
                    })
                    ->addColumn('action', function ($row){
                        return '
                            <div class="relative">
                                <button class="text-gray-700 focus:outline-none" id="action-' . $row->id . '">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <circle cx="12" cy="5" r="1.5" />
                                        <circle cx="12" cy="12" r="1.5" />
                                        <circle cx="12" cy="19" r="1.5" />
                                    </svg>
                                </button>
                                <div id="actions-' . $row->id . '" class="absolute right-0 mt-2 hidden bg-white border border-gray-200 rounded shadow-lg z-50 min-w-[120px]">
                                    <a href="javascript:void(0);" onclick="editItem(' . $row->id . ')" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                        </svg>
                                    </a>
                                    <a href="javascript:void(0);" onclick="deleteItem(' . $row->id . ')" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m5 0V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" />
                                            <line x1="10" y1="11" x2="10" y2="17" />
                                            <line x1="14" y1="11" x2="14" y2="17" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        ';
                    })
                    ->rawColumns(['productImage', 'action'])
                    ->make(true);
            }
            abort(403, 'Unauthorized');
        }

        public function save(Request $request){
            $rules = [
                'id'          => 'nullable|integer|exists:products,id',
                'productId'   => 'required|string|max:255',
                'description' => 'nullable|string|max:255',
                'quantity'    => 'required|integer',
                'size'        => 'required|max:255',
                'rating'      => 'required|string|max:255',
                'price'       => 'required|numeric',
                'discount'    => 'nullable|numeric',
                'actualPrice' => 'required|numeric',
                'color'       => 'required|string|max:255',
            ];
            $validated        = $request->validate($rules);
            $validated['size']= $request->filled('size') ? implode(',', $request->size) : null;
            $modelNo          = 'MDN'.rand(100000, 999999);

            # Before inserting or updating, check if the modelNo already exists
            $existingModelNo = DB::table('model')->where('modelNo', $modelNo)->first();
            if ($existingModelNo) {
                $modelNo     = 'MDN'.rand(100000, 999999);
            }
            $validated['modelNo'] = $modelNo;

            $productId       = $validated['productId'];
            $quantity        = $validated['quantity'];
            # Check the quantity in the products table for the given productId
            $product         = DB::table('products')->where('id', $productId)->first();
            if ($product) {
                if ($quantity > $product->quantity) {
                    return response()->json(['error' => 'Insufficient quantity in product table']);
                }
            } else {
                return response()->json(['error' => 'Product not found']);
            }

            # Check the quantity in the model table for the given productId
            $existingModel = DB::table('model')
                ->where('productId', $productId)
                ->first();
            if($existingModel){
                if(($existingModel->quantity + $quantity) > $product->quantity){
                    return response()->json([
                        'error' => 'Insufficient quantity in model table'
                    ]);
                }
            }
            if(!empty($validated['id'])){
                $updateData               = array_filter($validated);
                $updateData['updated_at'] = now();
                DB::table('model')->where('id', $validated['id'])->update($updateData);
                return response()->json(['success' => 'Updated successfully']);
            }else{
                $insertData = array_filter($validated);
                $insertData['created_at'] = now();
                $insertData['updated_at'] = now();
                DB::table('model')->insert($insertData);
                return response()->json(['success' => 'Saved successfully']);
            }
        }

        public function edit(Request $request){
            $item = DB::table('model')->find($request->id);
            if(!$item){
                return response()->json(['error' => 'Not found'], 404);
            }
            return response()->json(['success' => true, 'data' => $item]);
        }

        public function delete(Request $request){
            DB::table('model')->where('id', $request->id)->update([
                'status' => 0,
                'deleted_at' => now(),
            ]);
            return response()->json(['success' => 'Deleted successfully']);
        }
    }
?>