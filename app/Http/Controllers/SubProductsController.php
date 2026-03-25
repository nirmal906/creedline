<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Facades\File;
    class SubProductsController extends Controller{
        public function index(Request $request){
            return view('admin/subProducts.subProducts');
        }

        public function datatable(Request $request){
            if($request->ajax()){
                $data = DB::table('subProducts')
                    ->where('status', 1)
                    ->orderBy('id', 'desc');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('productId', function($row){
                        if($row->productId){
                            return '<img src="' . asset('images/subProducts/' . $row->productId) . '" class="w-10 h-10 rounded-full object-cover" />';
                        }
                        return null;
                    })
                    ->addColumn('action', function($row){
                        return '
                            <button onclick="editItem(' . $row->id . ')" class="text-blue-600">Edit</button>
                            <button onclick="deleteItem(' . $row->id . ')" class="text-red-600">Delete</button>
                        ';
                    })
                    ->rawColumns(['productId', 'action'])
                    ->make(true);
            }

            abort(403, 'Unauthorized');
        }

        # INSERT AND UPDATE
        public function save(Request $request){
            $validated = $request->validate([
                'id'             => 'nullable|integer|exists:subProducts,id',
                'productId'      => 'nullable|string|max:255',
                'subProductName' => 'nullable|string|max:255',
                'productId'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            $imagePath = null;
            if($request->hasFile('productId')){
                $file        = $request->file('productId');
                $filename    = uniqid() . '.' . $file->getClientOriginalExtension();
                $destination = public_path('images/subProducts');
                if(!File::exists($destination)){
                    File::makeDirectory($destination, 0775, true);
                }
                $file->move($destination, $filename);
                $imagePath = $filename;
            }
            if(!empty($validated['id'])){
                $updateData = array_filter($validated);
                if($imagePath){
                    $updateData['productId'] = $imagePath;
                }
                $updateData['updated_at'] = now();
                DB::table('subProducts')->where('id', $validated['id'])->update($updateData);
                return response()->json(['success' => 'Updated successfully']);
            }else{
                $insertData = array_filter($validated);
                $insertData['productId'] = $imagePath;
                $insertData['created_at'] = now();
                $insertData['updated_at'] = now();
                DB::table('subProducts')->insert($insertData);
                return response()->json(['success' => 'Saved successfully']);
            }
        }

        # EDIT
        public function edit(Request $request){
            $item = DB::table('subProducts')->find($request->id);
            if (!$item) {
                return response()->json(['error' => 'Not found'], 404);
            }
            return response()->json(['success' => true, 'data' => $item]);
        }

        # DELETE
        public function delete(Request $request){
            DB::table('subProducts')->where('id', $request->id)->update([
                'status' => 0,
                'deleted_at' => now(),
            ]);
            return response()->json(['success' => 'Deleted successfully']);
        }
    }
?>         