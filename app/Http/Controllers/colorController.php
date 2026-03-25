<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Exception;
class colorController extends Controller{
    public function index(Request $request){
        try {
            return view('admin.colors.colors');
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }

    public function datatable(Request $request){
        try {
            if ($request->ajax()) {
                $locale = app()->getLocale();
                $data = DB::table('colors')
                    ->select(
                        'id',
                        'color_name_en',
                        'color_name_ar',
                        'color_code',
                        'slug',
                        'status'
                    )
                    ->where('status', '!=', 0)
                    ->orderBy('id', 'desc');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('color_name', function ($row) use ($locale) {
                        return $locale === 'ar' ? $row->color_name_ar : $row->color_name_en;
                    })
                    ->addColumn('color_preview', function ($row) {
                        return '<div class="w-10 h-10 rounded-full mx-auto border border-gray-300 shadow-sm" style="background-color: ' . e($row->color_code) . '"></div>';
                    })
                    ->editColumn('status', function ($row) {
                        $checked = $row->status ? 'checked' : '';
                        return '<label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer toggle-status" data-id="' . $row->id . '" ' . $checked . '>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[\'\'] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>';
                    })
                    ->addColumn('action', function ($row) {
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
                            </div>';
                    })
                    ->rawColumns(['color_preview', 'status', 'action'])
                    ->make(true);
            }
            abort(403, 'Unauthorized');
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }

    public function save(Request $request){
        try {
            $locale = app()->getLocale();

            $rules = [
                'color_id'      => 'nullable|integer|exists:colors,id',
                'color_name_en' => 'required|string|max:100',
                'color_name_ar' => 'required|string|max:100',
                'color_code'    => 'required|string|size:7|regex:/^#[0-9A-Fa-f]{6}$/',
                'slug'          => 'required|string|max:100|regex:/^[a-z0-9-]+$/', 
                'status'        => 'nullable',
            ];

            $messages = $locale === 'ar' ? [
                // ... same as your original Arabic messages ...
                'color_name_en.required' => 'اسم اللون بالإنجليزية مطلوب',
                'color_name_ar.required' => 'اسم اللون بالعربية مطلوب',
                'color_code.regex'       => 'كود اللون يجب أن يكون hex صالح (#RRGGBB)',
                'slug.regex'             => 'Slug يجب أن يحتوي على حروف صغيرة، أرقام وشرطة فقط',
            ] : [
                // ... English messages ...
                'color_name_en.required' => 'English color name is required',
                'color_name_ar.required' => 'Arabic color name is required',
                'color_code.regex'       => 'Color code must be a valid hex code (#RRGGBB)',
                'slug.regex'             => 'Slug must contain only lowercase letters, numbers and hyphens',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.validation_failed'),
                    'errors'  => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();

            $data = [
                'color_name_en' => $validated['color_name_en'],
                'color_name_ar' => $validated['color_name_ar'],
                'color_code'    => strtoupper($validated['color_code']),
                'slug'          => Str::slug($validated['slug']),
                'status'        => $request->has('status') ? 1 : 0,
                'updated_at'    => now(),
            ];

            if ($request->filled('color_id')) {
                DB::table('colors')->where('id', $validated['color_id'])->update($data);
                return response()->json([
                    'success' => true,
                    'message' => __('messages.color_updated')
                ], 200);
            }

            $data['created_at'] = now();
            DB::table('colors')->insert($data);

            return response()->json([
                'success' => true,
                'message' => __('messages.color_saved')
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.error_occurred'),
                'errors'  => [$e->getMessage()]
            ], 500);
        }
    }

    public function edit(Request $request){
        try {
            $id = $request->id;
            $color = DB::table('colors')
                ->select('id', 'color_name_en', 'color_name_ar', 'color_code', 'slug', 'status')
                ->where('id', $id)
                ->first();

            if (!$color) {
                return response()->json(['success' => false, 'message' => __('messages.color_not_found')], 404);
            }

            return response()->json(['success' => true, 'data' => $color]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }

    public function delete(Request $request){
        try {
            $id = $request->id;
            $color = DB::table('colors')->where('id', $id)->first();

            if (!$color) {
                return response()->json(['success' => false, 'message' => __('messages.color_not_found')], 404);
            }

            DB::table('colors')->where('id', $id)->update([
                'status'     => 0,
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => __('messages.color_deleted')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }

    public function toggleStatus(Request $request)
    {
        try {
            $id = $request->id;
            $color = DB::table('colors')->where('id', $id)->first();

            if (!$color) {
                return response()->json(['success' => false, 'message' => __('messages.color_not_found')], 404);
            }

            $newStatus = $color->status ? 0 : 1;

            DB::table('colors')->where('id', $id)->update([
                'status'     => $newStatus,
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => __('messages.status_updated')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }
}