<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\File;
    use Yajra\DataTables\DataTables;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Validator;
    class sizeTypeController extends Controller{
        public function index(){
            return view('admin.sizeType.index');
        }

        public function datatable(Request $request){
            if($request->ajax()){
                $locale = app()->getLocale();
                $data = DB::table('size_types')
                    ->select('id', DB::raw("COALESCE(name_{$locale}, name_en) as name"))
                    ->where('status', 1);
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
                                    <a href="' . route('admin.size.index', $row->id) . '" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-blue-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                        </svg> ' . __('messages.manage_sizes') . '
                                    </a>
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

        public function save(Request $request){
            $rules = [
                'id' => 'nullable|integer|exists:size_types,id',
                'name_en' => 'required|string|max:255|unique:size_types,name_en' . ($request->id ? ',' . $request->id : ''),
                'name_ar' => 'required|string|max:255|unique:size_types,name_ar' . ($request->id ? ',' . $request->id : ''),
                'measurement_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'size_chart_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ];
            $validator = Validator::make($request->all(), $rules);
            if($validator->fails()){
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            $data = [
                'name_en' => $request->name_en,
                'name_ar' => $request->name_ar,
                'slug' => Str::slug($request->name_en),
                'status' => 1,
                'updated_at' => now(),
            ];
            // Get existing data if updating
            $existingData = null;
            if($request->id){
                $existingData = DB::table('size_types')->where('id', $request->id)->first();
            }
            // Handle measurement image upload
            if($request->hasFile('measurement_image')){
                $file = $request->file('measurement_image');
                $filename = uniqid() . '-' . Str::slug($request->name_en) . '-measurement.' . $file->getClientOriginalExtension();
                $destination = public_path('images/size_types');
                // Create directory if it doesn't exist
                if(!File::exists($destination)){
                    File::makeDirectory($destination, 0755, true);
                }
                // Delete old measurement image if exists
                if($existingData && $existingData->measurement_image){
                    $oldImagePath = public_path('images/size_types/' . $existingData->measurement_image);
                    if(File::exists($oldImagePath)){
                        File::delete($oldImagePath);
                    }
                }
                $file->move($destination, $filename);
                $data['measurement_image'] = $filename;
            }
            // Handle size chart image upload
            if($request->hasFile('size_chart_image')){
                $file = $request->file('size_chart_image');
                $filename = uniqid() . '-' . Str::slug($request->name_en) . '-chart.' . $file->getClientOriginalExtension();
                $destination = public_path('images/size_types');
                // Create directory if it doesn't exist
                if(!File::exists($destination)){
                    File::makeDirectory($destination, 0755, true);
                }
                // Delete old size chart image if exists
                if($existingData && $existingData->size_chart_image){
                    $oldImagePath = public_path('images/size_types/' . $existingData->size_chart_image);
                    if(File::exists($oldImagePath)){
                        File::delete($oldImagePath);
                    }
                }
                $file->move($destination, $filename);
                $data['size_chart_image'] = $filename;
            }
            // Insert or Update
            if(!$request->id){
                $data['created_at'] = now();
                DB::table('size_types')->insert($data);
                $message = __('messages.size_type_added');
            }else{
                DB::table('size_types')->where('id', $request->id)->update($data);
                $message = __('messages.size_type_updated');
            }
            return response()->json(['success' => true, 'message' => $message]);
        }

        public function edit(Request $request){
            $item = DB::table('size_types')->where('id', $request->id)->first();
            if(!$item){
                return response()->json(['success' => false, 'message' => __('messages.size_type_not_found')], 404);
            }
            return response()->json(['success' => true, 'data' => $item]);
        }

        public function delete(Request $request){
            $item = DB::table('size_types')->where('id', $request->id)->first();
            if(!$item){
                return response()->json(['success' => false, 'message' => __('messages.size_type_not_found')], 404);
            }
            // Optionally delete images when deleting size type
            if($item->measurement_image){
                $measurementImagePath = public_path('images/size_types/' . $item->measurement_image);
                if(File::exists($measurementImagePath)){
                    File::delete($measurementImagePath);
                }
            }
            if($item->size_chart_image){
                $chartImagePath = public_path('images/size_types/' . $item->size_chart_image);
                if(File::exists($chartImagePath)){
                    File::delete($chartImagePath);
                }
            }
            // Soft delete by setting status to 0
            DB::table('size_types')->where('id', $request->id)->update([
                'status' => 0,
                'updated_at' => now()
            ]);
            return response()->json(['success' => true, 'message' => __('messages.size_type_deleted')]);
        }
    }
?>