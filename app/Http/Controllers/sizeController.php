<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Facades\Validator;
    class SizeController extends Controller{
        public function index($sizeType){
            $sizeType = DB::table('size_types')->where('id', $sizeType)->first();
            if(!$sizeType){
                abort(404, 'Size Type Not Found');
            }
            return view('admin.size.index', compact('sizeType'));
        }

        # Datatable
        public function datatable(Request $request){
            if($request->ajax()){
                $data = DB::table('sizes')
                    ->where('size_type_id', $request->size_type_id)
                    ->where('status', 1)
                    ->select('id', 'size');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        return '
                            <div class="relative">
                                <button class="text-gray-700 focus:outline-none action-btn" id="action-' . $row->id . '">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                    </svg>
                                </button>
                                <div id="actions-' . $row->id . '" class="action-dropdown hidden">
                                    <a href="javascript:void(0);" class="edit-item flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-blue-100" data-id="' . $row->id . '">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                        </svg> ' . __('messages.edit') . '
                                    </a>
                                    <a href="javascript:void(0);" class="delete-item flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-blue-100" data-id="' . $row->id . '">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m5 0V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" />
                                            <line x1="10" y1="11" x2="10" y2="17" />
                                            <line x1="14" y1="11" x2="14" y2="17" />
                                        </svg> ' . __('messages.delete') . '
                                    </a>
                                </div>
                            </div>
                        ';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            abort(403, 'Unauthorized');
        }

        # Add/Update
        public function save(Request $request){
            $rules = [
                'id'           => 'nullable|integer|exists:sizes,id',
                'size_type_id' => 'required|integer|exists:size_types,id',
                'size'         => 'required|string|max:50|unique:sizes,size' . ($request->id ? ',' . $request->id . ',id,size_type_id,' . $request->size_type_id : ',NULL,id,size_type_id,' . $request->size_type_id),
            ];
            $messages = [
                'size.unique'           => __('messages.size_en_already_taken'),
                'size.required'         => __('messages.size_en_required'),
                'size.string'           => __('messages.size_en_must_be_string'),
                'size.max'              => __('messages.size_en_max_length'),
                'size_type_id.required' => __('messages.size_type_required'),
                'size_type_id.exists'   => __('messages.size_type_not_found'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if($validator->fails()){
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            $data = [
                'size_type_id' => $request->size_type_id,
                'size'         => $request->size,
                'status'       => 1,
                'updated_at'   => now(),
            ];
            if(!$request->id){
                $data['created_at'] = now();
                DB::table('sizes')->insert($data);
                $message = __('messages.size_added');
            }else{
                DB::table('sizes')->where('id', $request->id)->update($data);
                $message = __('messages.size_updated');
            }
            return response()->json([
                'success' => true, 
                'message' => $message
            ]);
        }

        # Edit
        public function edit(Request $request){
            $item = DB::table('sizes')->where('id', $request->id)->first();
            if(!$item){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.size_not_found')
                ], 404);
            }
            return response()->json([
                'success' => true, 
                'data' => $item]
            );
        }

        # Delete
        public function delete(Request $request){
            $item = DB::table('sizes')->where('id', $request->id)->first();
            if(!$item){
                return response()->json([
                    'success' => false, 
                    'message' => __('messages.size_not_found')
                ], 404);
            }
            DB::table('sizes')->where('id', $request->id)->update(['status' => 0, 'updated_at' => now()]);
            return response()->json([
                'success' => true, 
                'message' => __('messages.size_deleted')
            ]);
        }
    }
?>