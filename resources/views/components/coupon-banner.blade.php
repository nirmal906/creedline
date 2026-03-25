@if($availableCoupons && $availableCoupons->count() > 0)
    <div class="bg-black text-white rounded-lg p-4 my-6 overflow-hidden">
        <div class="flex items-center justify-between gap-4">
            <!-- Animated Coupon Codes Container -->
            <div class="flex-1 overflow-hidden relative">
                <div class="coupon-marquee-container">
                    <div class="coupon-marquee flex gap-3 animate-marquee">
                        @foreach($availableCoupons as $coupon)
                            <div class="coupon-item bg-white text-black rounded px-4 py-2 flex items-center gap-2 cursor-pointer hover:bg-gray-100 transition whitespace-nowrap"
                                 onclick="copyCouponCode('{{ app()->getLocale() == 'ar' ? $coupon->coupon_code_ar : $coupon->coupon_code_en }}')">
                                <span class="bg-black text-white font-bold px-3 py-1 rounded text-sm whitespace-nowrap">
                                    {{ app()->getLocale() == 'ar' ? $coupon->coupon_code_ar : $coupon->coupon_code_en }}
                                </span>
                                @if($coupon->discount_type === 'percentage')
                                    <span class="text-sm font-semibold whitespace-nowrap">
                                        {{ $coupon->percentage }}% {{ __('messages.off') }}
                                    </span>
                                @else
                                    <span class="text-sm font-semibold whitespace-nowrap">
                                        {{ $companyDetails->price_type }}{{ $coupon->fixed_amount }} {{ __('messages.off') }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                        <!-- Duplicate content for seamless infinite loop -->
                        @foreach($availableCoupons as $coupon)
                            <div class="coupon-item bg-white text-black rounded px-4 py-2 flex items-center gap-2 cursor-pointer hover:bg-gray-100 transition whitespace-nowrap"
                                 onclick="copyCouponCode('{{ app()->getLocale() == 'ar' ? $coupon->coupon_code_ar : $coupon->coupon_code_en }}')">
                                <span class="bg-black text-white font-bold px-3 py-1 rounded text-sm whitespace-nowrap">
                                    {{ app()->getLocale() == 'ar' ? $coupon->coupon_code_ar : $coupon->coupon_code_en }}
                                </span>
                                @if($coupon->discount_type === 'percentage')
                                    <span class="text-sm font-semibold whitespace-nowrap">
                                        {{ $coupon->percentage }}% {{ __('messages.off') }}
                                    </span>
                                @else
                                    <span class="text-sm font-semibold whitespace-nowrap">
                                        {{ $companyDetails->price_type }}{{ $coupon->fixed_amount }} {{ __('messages.off') }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                        <!-- Duplicate content for seamless infinite loop -->
                        @foreach($availableCoupons as $coupon)
                            <div class="coupon-item bg-white text-black rounded px-4 py-2 flex items-center gap-2 cursor-pointer hover:bg-gray-100 transition whitespace-nowrap"
                                 onclick="copyCouponCode('{{ app()->getLocale() == 'ar' ? $coupon->coupon_code_ar : $coupon->coupon_code_en }}')">
                                <span class="bg-black text-white font-bold px-3 py-1 rounded text-sm whitespace-nowrap">
                                    {{ app()->getLocale() == 'ar' ? $coupon->coupon_code_ar : $coupon->coupon_code_en }}
                                </span>
                                @if($coupon->discount_type === 'percentage')
                                    <span class="text-sm font-semibold whitespace-nowrap">
                                        {{ $coupon->percentage }}% {{ __('messages.off') }}
                                    </span>
                                @else
                                    <span class="text-sm font-semibold whitespace-nowrap">
                                        {{ $companyDetails->price_type }}{{ $coupon->fixed_amount }} {{ __('messages.off') }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- View All Button - Fixed on Right -->
            <button onclick="toggleCouponList()"
                    class="bg-white text-black px-6 py-2 rounded text-sm font-semibold hover:bg-gray-200 transition whitespace-nowrap flex-shrink-0">
                {{ __('messages.view_all') }}
            </button>
        </div>
    </div>
    <!-- All Coupons Modal -->
    <div id="couponListModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[85vh] overflow-hidden">
            <div class="bg-black text-white p-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold">{{ __('messages.available_coupons') }}</h2>
                <button onclick="toggleCouponList()" class="text-white hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="overflow-y-auto max-h-[calc(85vh-80px)] p-4 space-y-3">
                @foreach($availableCoupons as $coupon)
                <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-black transition">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2 flex-wrap">
                                <span class="bg-black text-white font-bold px-3 py-1 rounded text-sm">
                                    {{ app()->getLocale() == 'ar' ? $coupon->coupon_code_ar : $coupon->coupon_code_en }}
                                </span>
                                @if($coupon->discount_type === 'percentage')
                                    <span class="bg-gray-200 text-black px-2 py-1 rounded text-sm font-semibold">
                                        {{ $coupon->percentage }}% OFF
                                    </span>
                                @else
                                    <span class="bg-gray-200 text-black px-2 py-1 rounded text-sm font-semibold">
                                        {{ $companyDetails->price_type }}{{ $coupon->fixed_amount }} OFF
                                    </span>
                                @endif
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">
                                {{ app()->getLocale() == 'ar' ? $coupon->coupon_name_ar : $coupon->coupon_name_en }}
                            </h3>
                            <div class="text-sm text-gray-600 space-y-1">
                                @if($coupon->min_order_value)
                                <p>• Min Order: {{ $companyDetails->price_type }}{{ number_format($coupon->min_order_value, 2) }}</p>
                                @endif
                                @if($coupon->max_discount_amount && $coupon->discount_type === 'percentage')
                                <p>• Max Discount: {{ $companyDetails->price_type }}{{ number_format($coupon->max_discount_amount, 2) }}</p>
                                @endif
                                @if($coupon->valid_until)
                                <p>• Valid Until: {{ \Carbon\Carbon::parse($coupon->valid_until)->format('d M Y') }}</p>
                                @endif
                                @if($coupon->usage_limit)
                                <p>• {{ $coupon->usage_limit - $coupon->usage_count }} uses left</p>
                                @endif
                            </div>
                        </div>
                        <button onclick="applyCouponCode('{{ app()->getLocale() == 'ar' ? $coupon->coupon_code_ar : $coupon->coupon_code_en }}')"
                                class="bg-black text-white px-4 py-2 rounded font-medium hover:bg-gray-800 transition whitespace-nowrap text-sm">
                            {{ __('messages.apply') }}
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
<style>
    .coupon-marquee-container {
        width: 100%;
        overflow: hidden;
    }

    .coupon-marquee {
        display: flex;
        will-change: transform;
    }

    .coupon-item {
        flex-shrink: 0;
    }

    .animate-marquee {
        animation: marquee-right-to-left 28s linear infinite;
    }

    .animate-marquee:hover {
        animation-play-state: paused;
    }

    @keyframes marquee-right-to-left {
        from {
            transform: translateX(0);
        }
        to {
            transform: translateX(-50%);
        }
    }

    /* Hide scrollbar for cleaner look */
    .coupon-marquee-container::-webkit-scrollbar {
        display: none;
    }
    .coupon-marquee-container {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    /* Optional: slower on mobile if needed */
    @media (max-width: 640px) {
        .animate-marquee {
            animation-duration: 35s;
        }
    }
</style>
<script>
function toggleCouponList() {
    const modal = document.getElementById('couponListModal');
    modal.style.display = modal.style.display === 'none' || !modal.style.display ? 'flex' : 'none';
}
function copyCouponCode(code) {
    navigator.clipboard.writeText(code).then(() => {
        document.getElementById('couponCode').value = code;
        if (typeof toastr !== 'undefined') {
            toastr.success('Coupon code copied! Click Apply to use it.');
        }
    }).catch(err => {
        console.error('Could not copy text: ', err);
    });
}
function applyCouponCode(code) {
    document.getElementById('couponCode').value = code;
    toggleCouponList();
    // Make sure this function exists in your main JS
    if (typeof applyCoupon === 'function') {
        applyCoupon();
    }
}
</script>