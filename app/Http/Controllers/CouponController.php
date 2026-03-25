<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Exception;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.coupon.coupon');
    }

    # DATATABLE
    public function datatable(Request $request)
    {
        try {
            if ($request->ajax()) {
                $locale = app()->getLocale();
                $data = DB::table('coupon')
                    ->select(
                        'id',
                        DB::raw("COALESCE(coupon_name_{$locale}, coupon_name_en) as coupon_name"),
                        DB::raw("COALESCE(coupon_code_{$locale}, coupon_code_en) as coupon_code"),
                        'discount_type',
                        'percentage',
                        'fixed_amount',
                        'max_discount_amount',
                        'min_order_value',
                        'usage_limit',
                        'usage_count',
                        'valid_from',
                        'valid_until',
                        'applicable_for'   // NEW
                    )
                    ->where('status', 1)
                    ->orderBy('id', 'desc');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('discount', function ($row) {
                        if ($row->discount_type === 'percentage') {
                            $discount = $row->percentage . '%';
                            if ($row->max_discount_amount) {
                                $discount .= '<br><small class="text-gray-500">Max: ' . number_format($row->max_discount_amount, 2) . '</small>';
                            }
                        } else {
                            $discount = number_format($row->fixed_amount, 2);
                        }
                        return $discount;
                    })
                    // NEW — applicable_for badge column
                    ->addColumn('applicable_for', function ($row) {
                        $platform = $row->applicable_for ?? 'all';
                        switch ($platform) {
                            case 'mobile':
                                return '<span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800 font-medium">📱 Mobile Only</span>';
                            case 'web':
                                return '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 font-medium">🌐 Web Only</span>';
                            default:
                                return '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700 font-medium">All Platforms</span>';
                        }
                    })
                    ->addColumn('min_order', function ($row) {
                        return $row->min_order_value ? number_format($row->min_order_value, 2) : '-';
                    })
                    ->addColumn('usage', function ($row) {
                        if ($row->usage_limit) {
                            return $row->usage_count . ' / ' . $row->usage_limit;
                        }
                        return $row->usage_count . ' / ∞';
                    })
                    ->addColumn('validity', function ($row) {
                        $now      = now();
                        $validity = '';

                        if ($row->valid_from && $row->valid_until) {
                            $from  = \Carbon\Carbon::parse($row->valid_from);
                            $until = \Carbon\Carbon::parse($row->valid_until);

                            if ($now < $from) {
                                $validity = '<span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">Upcoming</span>';
                            } elseif ($now > $until) {
                                $validity = '<span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">Expired</span>';
                            } else {
                                $validity = '<span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Active</span>';
                            }
                            $validity .= '<br><small class="text-gray-500">' . $from->format('Y-m-d') . ' to ' . $until->format('Y-m-d') . '</small>';
                        } elseif ($row->valid_from) {
                            $from = \Carbon\Carbon::parse($row->valid_from);
                            if ($now < $from) {
                                $validity = '<span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">Upcoming</span>';
                            } else {
                                $validity = '<span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Active</span>';
                            }
                            $validity .= '<br><small class="text-gray-500">From: ' . $from->format('Y-m-d') . '</small>';
                        } elseif ($row->valid_until) {
                            $until = \Carbon\Carbon::parse($row->valid_until);
                            if ($now > $until) {
                                $validity = '<span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">Expired</span>';
                            } else {
                                $validity = '<span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Active</span>';
                            }
                            $validity .= '<br><small class="text-gray-500">Until: ' . $until->format('Y-m-d') . '</small>';
                        } else {
                            $validity = '<span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Always Active</span>';
                        }

                        return $validity;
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
                            </div>
                        ';
                    })
                    ->rawColumns(['discount', 'applicable_for', 'min_order', 'usage', 'validity', 'action'])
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

    # ADD/UPDATE
    public function save(Request $request)
    {
        try {
            $locale = app()->getLocale();

            $rules = [
                'coupon_id'           => 'nullable|integer|exists:coupon,id',
                'coupon_name_en'      => 'required|string|max:255',
                'coupon_name_ar'      => 'required|string|max:255',
                'coupon_code_en'      => 'required|string|max:255',
                'coupon_code_ar'      => 'required|string|max:255',
                'discount_type'       => 'required|in:percentage,fixed',
                'percentage'          => 'required_if:discount_type,percentage|nullable|numeric|min:0|max:99',
                'fixed_amount'        => 'required_if:discount_type,fixed|nullable|numeric|min:0',
                'max_discount_amount' => 'nullable|numeric|min:0',
                'min_order_value'     => 'nullable|numeric|min:0',
                'usage_limit'         => 'nullable|integer|min:1',
                'per_user_limit'      => 'required|integer|min:1',
                'applicable_for'      => 'required|in:all,mobile,web',   // NEW
                'valid_from'          => 'nullable|date',
                'valid_until'         => 'nullable|date|after_or_equal:valid_from',
            ];

            $messages = $locale === 'ar' ? [
                'coupon_id.integer'          => 'معرف الكوبون يجب أن يكون عددًا صحيحًا.',
                'coupon_id.exists'           => 'الكوبون غير موجود.',
                'coupon_name_en.required'    => 'اسم الكوبون بالإنجليزية مطلوب.',
                'coupon_name_ar.required'    => 'اسم الكوبون بالعربية مطلوب.',
                'coupon_code_en.required'    => 'كود الكوبون بالإنجليزية مطلوب.',
                'coupon_code_ar.required'    => 'كود الكوبون بالعربية مطلوب.',
                'discount_type.required'     => 'نوع الخصم مطلوب.',
                'discount_type.in'           => 'نوع الخصم غير صالح.',
                'percentage.required_if'     => 'النسبة المئوية مطلوبة عند اختيار نوع الخصم نسبة مئوية.',
                'percentage.numeric'         => 'النسبة المئوية يجب أن تكون رقمًا.',
                'percentage.max'             => 'النسبة المئوية يجب ألا تتجاوز 99.',
                'fixed_amount.required_if'   => 'المبلغ الثابت مطلوب عند اختيار نوع الخصم مبلغ ثابت.',
                'fixed_amount.numeric'       => 'المبلغ الثابت يجب أن يكون رقمًا.',
                'max_discount_amount.numeric' => 'الحد الأقصى للخصم يجب أن يكون رقمًا.',
                'min_order_value.numeric'    => 'الحد الأدنى للطلب يجب أن يكون رقمًا.',
                'usage_limit.integer'        => 'حد الاستخدام يجب أن يكون عددًا صحيحًا.',
                'per_user_limit.required'    => 'حد الاستخدام لكل مستخدم مطلوب.',
                'per_user_limit.integer'     => 'حد الاستخدام لكل مستخدم يجب أن يكون عددًا صحيحًا.',
                'applicable_for.required'    => 'يرجى تحديد المنصة المطلوبة.',
                'applicable_for.in'          => 'المنصة المحددة غير صالحة.',
                'valid_from.date'            => 'تاريخ البداية غير صالح.',
                'valid_until.date'           => 'تاريخ الانتهاء غير صالح.',
                'valid_until.after_or_equal' => 'تاريخ الانتهاء يجب أن يكون بعد أو يساوي تاريخ البداية.',
            ] : [
                'coupon_id.integer'          => 'Coupon ID must be an integer.',
                'coupon_id.exists'           => 'Coupon does not exist.',
                'coupon_name_en.required'    => 'Coupon name in English is required.',
                'coupon_name_ar.required'    => 'Coupon name in Arabic is required.',
                'coupon_code_en.required'    => 'Coupon code in English is required.',
                'coupon_code_ar.required'    => 'Coupon code in Arabic is required.',
                'discount_type.required'     => 'Discount type is required.',
                'discount_type.in'           => 'Invalid discount type.',
                'percentage.required_if'     => 'Percentage is required when discount type is percentage.',
                'percentage.numeric'         => 'Percentage must be a number.',
                'percentage.max'             => 'Percentage must not exceed 99.',
                'fixed_amount.required_if'   => 'Fixed amount is required when discount type is fixed.',
                'fixed_amount.numeric'       => 'Fixed amount must be a number.',
                'max_discount_amount.numeric' => 'Maximum discount amount must be a number.',
                'min_order_value.numeric'    => 'Minimum order value must be a number.',
                'usage_limit.integer'        => 'Usage limit must be an integer.',
                'per_user_limit.required'    => 'Per user limit is required.',
                'per_user_limit.integer'     => 'Per user limit must be an integer.',
                'applicable_for.required'    => 'Please select the applicable platform.',
                'applicable_for.in'          => 'Invalid platform selected.',
                'valid_from.date'            => 'Valid from date is invalid.',
                'valid_until.date'           => 'Valid until date is invalid.',
                'valid_until.after_or_equal' => 'Valid until date must be after or equal to valid from date.',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.validation_failed'),
                    'errors'  => $validator->errors()
                ], 422);
            }

            $validatedData = $validator->validated();
            $userId        = Auth::id();

            $data = [
                'coupon_name_en'      => $validatedData['coupon_name_en'],
                'coupon_name_ar'      => $validatedData['coupon_name_ar'],
                'coupon_code_en'      => $validatedData['coupon_code_en'],
                'coupon_code_ar'      => $validatedData['coupon_code_ar'],
                'discount_type'       => $validatedData['discount_type'],
                'percentage'          => $validatedData['discount_type'] === 'percentage' ? $validatedData['percentage'] : null,
                'fixed_amount'        => $validatedData['discount_type'] === 'fixed' ? $validatedData['fixed_amount'] : null,
                'max_discount_amount' => $validatedData['max_discount_amount'] ?? null,
                'min_order_value'     => $validatedData['min_order_value'] ?? null,
                'usage_limit'         => $validatedData['usage_limit'] ?? null,
                'per_user_limit'      => $validatedData['per_user_limit'],
                'applicable_for'      => $validatedData['applicable_for'],   // NEW
                'valid_from'          => $validatedData['valid_from'] ?? null,
                'valid_until'         => $validatedData['valid_until'] ?? null,
                'updated_at'          => now(),
            ];

            if (!empty($validatedData['coupon_id'])) {
                $data['updated_by'] = $userId;
                DB::table('coupon')
                    ->where('id', $validatedData['coupon_id'])
                    ->update($data);
                $message = __('messages.coupon_updated');
            } else {
                $data['created_by']  = $userId;
                $data['created_at']  = now();
                $data['usage_count'] = 0;
                DB::table('coupon')->insert($data);
                $message = __('messages.coupon_saved');
            }

            return response()->json(['success' => true, 'message' => $message], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }

    # EDIT
    public function edit(Request $request)
    {
        try {
            $item = DB::table('coupon')
                ->select(
                    'id',
                    'coupon_name_en',
                    'coupon_name_ar',
                    'coupon_code_en',
                    'coupon_code_ar',
                    'discount_type',
                    'percentage',
                    'fixed_amount',
                    'max_discount_amount',
                    'min_order_value',
                    'usage_limit',
                    'per_user_limit',
                    'applicable_for',   // NEW
                    'valid_from',
                    'valid_until'
                )
                ->where('id', $request->id)
                ->first();

            if (!$item) {
                return response()->json(['success' => false, 'message' => __('messages.coupon_not_found')], 404);
            }

            // Format dates for datetime-local input
            if ($item->valid_from) {
                $item->valid_from = date('Y-m-d\TH:i', strtotime($item->valid_from));
            }
            if ($item->valid_until) {
                $item->valid_until = date('Y-m-d\TH:i', strtotime($item->valid_until));
            }

            // Default applicable_for if NULL (for old records before migration)
            if (empty($item->applicable_for)) {
                $item->applicable_for = 'all';
            }

            return response()->json(['success' => true, 'data' => $item]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }

    # DELETE
    public function delete(Request $request)
    {
        try {
            $item = DB::table('coupon')->where('id', $request->id)->first();

            if (!$item) {
                return response()->json(['success' => false, 'message' => __('messages.coupon_not_found')], 404);
            }

            DB::table('coupon')->where('id', $request->id)->update([
                'status'     => 0,
                'deleted_at' => now(),
            ]);

            return response()->json(['success' => true, 'message' => __('messages.coupon_deleted')]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('messages.something_went_wrong')
            ], 500);
        }
    }
}