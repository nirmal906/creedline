@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.coupons') }}</h1>
        <nav class="flex items-center text-sm text-gray-500 whitespace-nowrap overflow-x-auto">
            <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200 w-full sm:w-auto">
                {{ __('messages.add_coupon') }}
            </button>
        </nav>
    </div>

    <!-- Add/Edit Coupon Form -->
    <div id="couponForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-4 border border-gray-200 mb-6">
        <form id="addCouponForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="coupon_id" name="coupon_id">

            <div class="grid md:grid-cols-3 gap-4">
                <!-- Coupon Name (English) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.coupon_name_en') }}</label>
                    <input type="text" name="coupon_name_en" id="coupon_name_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_coupon_name_en') }}" required>
                </div>

                <!-- Coupon Name (Arabic) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.coupon_name_ar') }}</label>
                    <input type="text" name="coupon_name_ar" id="coupon_name_ar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_coupon_name_ar') }}" required dir="rtl">
                </div>

                <!-- Coupon Code (English) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.coupon_code_en') }}</label>
                    <input type="text" name="coupon_code_en" id="coupon_code_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_coupon_code_en') }}" required>
                </div>

                <!-- Coupon Code (Arabic) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.coupon_code_ar') }}</label>
                    <input type="text" name="coupon_code_ar" id="coupon_code_ar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_coupon_code_ar') }}" required dir="rtl">
                </div>

                <!-- Discount Type -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.discount_type') }}</label>
                    <select name="discount_type" id="discount_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" required>
                        <option value="percentage">{{ __('messages.percentage') }}</option>
                        <option value="fixed">{{ __('messages.fixed_amount') }}</option>
                    </select>
                </div>

                <!-- Percentage -->
                <div id="percentage_field">
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.percentage') }}</label>
                    <input type="number" name="percentage" id="percentage" max="99" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_percentage') }}">
                </div>

                <!-- Fixed Amount -->
                <div id="fixed_amount_field" class="hidden">
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.fixed_amount') }}</label>
                    <input type="number" name="fixed_amount" id="fixed_amount" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_fixed_amount') }}">
                </div>

                <!-- Max Discount Amount -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.max_discount_amount') }} ({{ __('messages.optional') }})</label>
                    <input type="number" name="max_discount_amount" id="max_discount_amount" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_max_discount') }}">
                </div>

                <!-- Min Order Value -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.min_order_value') }} ({{ __('messages.optional') }})</label>
                    <input type="number" name="min_order_value" id="min_order_value" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_min_order') }}">
                </div>

                <!-- Usage Limit -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.usage_limit') }} ({{ __('messages.optional') }})</label>
                    <input type="number" name="usage_limit" id="usage_limit" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_usage_limit') }}">
                </div>

                <!-- Per User Limit -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.per_user_limit') }}</label>
                    <input type="number" name="per_user_limit" id="per_user_limit" min="1" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_per_user_limit') }}" required>
                </div>

                <!-- Applicable For (NEW) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.applicable_for') }}</label>
                    <select name="applicable_for" id="applicable_for" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" required>
                        <option value="all">{{ __('messages.all_platforms') }}</option>
                        <option value="mobile">{{ __('messages.mobile_app_only') }}</option>
                        <option value="web">{{ __('messages.web_only') }}</option>
                    </select>
                </div>

                <!-- Valid From -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.valid_from') }} ({{ __('messages.optional') }})</label>
                    <input type="datetime-local" name="valid_from" id="valid_from" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                </div>

                <!-- Valid Until -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.valid_until') }} ({{ __('messages.optional') }})</label>
                    <input type="datetime-local" name="valid_until" id="valid_until" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-4">
                <div class="flex items-center gap-4">
                    <div class="flex w-[50%]"></div>
                    <div class="flex w-[50%] justify-end gap-3">
                        <button type="button" onclick="event.preventDefault(); event.stopPropagation(); toggleForm('cancel');" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm">
                            {{ __('messages.cancel') }}
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow hover:bg-blue-700 transition duration-200 text-sm">
                            {{ __('messages.submit') }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Coupon Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="couponTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="couponDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        table  : '{{ route("admin.coupon.table") }}',
        save   : '{{ route("admin.coupon.save") }}',
        edit   : '{{ route("admin.coupon.edit") }}',
        delete : '{{ route("admin.coupon.delete") }}',
    };

    // Toggle discount type fields
    $('#discount_type').on('change', function(){
        const type = $(this).val();
        if(type === 'percentage'){
            $('#percentage_field').removeClass('hidden');
            $('#percentage').prop('required', true);
            $('#fixed_amount_field').addClass('hidden');
            $('#fixed_amount').prop('required', false).val('');
        } else {
            $('#percentage_field').addClass('hidden');
            $('#percentage').prop('required', false).val('');
            $('#fixed_amount_field').removeClass('hidden');
            $('#fixed_amount').prop('required', true);
        }
    });

    // Initialize DataTable
    const table = $('#couponDataTable').DataTable({
        processing : true,
        serverSide : true,
        scrollX    : true,
        language   : {
            "emptyTable"        : "{{ __('messages.no_data_available') }}",
            "search"            : "",
            "searchPlaceholder" : "{{ __('messages.search') }}"
        },
        ajax: {
            url     : config.table,
            type    : 'POST',
            headers : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        },
        columns: [
            { title: '#',                                          data: 'DT_RowIndex',    name: 'DT_RowIndex',    orderable: false, searchable: false },
            { title: '{{ __('messages.coupon_name') }}',          data: 'coupon_name',    name: 'coupon_name' },
            { title: '{{ __('messages.coupon_code') }}',          data: 'coupon_code',    name: 'coupon_code' },
            { title: '{{ __('messages.discount') }}',             data: 'discount',       name: 'discount' },
            { title: '{{ __('messages.applicable_for') }}',       data: 'applicable_for', name: 'applicable_for' },
            { title: '{{ __('messages.min_order') }}',            data: 'min_order',      name: 'min_order' },
            { title: '{{ __('messages.usage') }}',                data: 'usage',          name: 'usage' },
            { title: '{{ __('messages.validity') }}',             data: 'validity',       name: 'validity' },
            { title: '{{ __('messages.action') }}',               data: 'action',         name: 'action', orderable: false, searchable: false }
        ],
        columnDefs: [
            { className: 'text-center', targets: '_all' }
        ],
        drawCallback: function(){
            setupActionButtons();
        }
    });

    // Add dropdown container
    $('body').append('<div id="dropdown-container" class="fixed z-50"></div>');

    // Hide dropdowns when clicking elsewhere
    $(document).on('click', function(event){
        if(!$(event.target).closest('.action-btn, #dropdown-container').length){
            $('#dropdown-container').html('');
        }
    });

    // Form submission
    $('#addCouponForm').submit(function(e){
        e.preventDefault();
        let formData       = new FormData(this);
        const submitBtn    = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __('messages.processing') }}');

        $.ajax({
            url         : config.save,
            method      : 'POST',
            data        : formData,
            contentType : false,
            processData : false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message);
                    $('#addCouponForm')[0].reset();
                    $('#coupon_id').val('');
                    $('#discount_type').trigger('change');
                    toggleForm('cancel');
                    table.ajax.reload();
                }else{
                    toastr.error(res.message || '{{ __('messages.error_occurred') }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_coupon") }}';
                if(xhr.responseJSON && xhr.responseJSON.errors){
                    const errorObj   = xhr.responseJSON.errors;
                    const firstField = Object.keys(errorObj)[0];
                    if(firstField && errorObj[firstField][0]) {
                        errorMessage = errorObj[firstField][0];
                    }
                } else if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Toggle form visibility
    window.toggleForm = function(action){
        const form  = document.getElementById('couponForm');
        const table = document.getElementById('couponTable');
        if(action === 'add'){
            $(form).removeClass('hidden');
            $(table).addClass('hidden');
            $("#toggleBtn").hide();
        } else {
            $('#coupon_id').val('');
            $('#addCouponForm')[0].reset();
            $('#discount_type').val('percentage').trigger('change');
            $('#applicable_for').val('all');
            $(form).addClass('hidden');
            $(table).removeClass('hidden');
            $("#toggleBtn").show();
        }
    };

    // Edit coupon
    window.editItem = function(id){
        $.ajax({
            url      : config.edit,
            type     : 'POST',
            data     : { id: id },
            headers  : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType : 'json',
            success: function(response){
                if(response.success){
                    const data = response.data;
                    $('#coupon_id').val(data.id);
                    $('#coupon_name_en').val(data.coupon_name_en);
                    $('#coupon_name_ar').val(data.coupon_name_ar);
                    $('#coupon_code_en').val(data.coupon_code_en);
                    $('#coupon_code_ar').val(data.coupon_code_ar);
                    $('#discount_type').val(data.discount_type).trigger('change');
                    $('#percentage').val(data.percentage);
                    $('#fixed_amount').val(data.fixed_amount);
                    $('#max_discount_amount').val(data.max_discount_amount);
                    $('#min_order_value').val(data.min_order_value);
                    $('#usage_limit').val(data.usage_limit);
                    $('#per_user_limit').val(data.per_user_limit);
                    $('#applicable_for').val(data.applicable_for || 'all'); // NEW
                    $('#valid_from').val(data.valid_from);
                    $('#valid_until').val(data.valid_until);
                    toggleForm('add');
                }else{
                    toastr.error('{{ __('messages.failed_to_retrieve_coupon') }}');
                }
            },
            error: function(){
                toastr.error('{{ __('messages.something_went_wrong') }}');
            }
        });
    };

    // Delete coupon
    window.deleteItem = function(id){
        $.confirm({
            title   : '{{ __('messages.delete_confirmation') }}',
            content : '{{ __('messages.confirm_delete_coupon') }}',
            type    : 'blue',
            useBootstrap: false,
            buttons : {
                delete: {
                    text     : '{{ __('messages.delete') }}',
                    btnClass : 'btn-blue',
                    action   : function(){
                        $.ajax({
                            url     : config.delete,
                            type    : 'POST',
                            data    : { id: id },
                            headers : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            success: function(response){
                                if(response.success){
                                    toastr.success(response.message);
                                    $('button[onclick*="toggleForm(\'cancel\')"]').trigger('click');
                                    table.ajax.reload();
                                }else{
                                    toastr.error(response.message || '{{ __('messages.failed_to_delete_coupon') }}');
                                }
                            },
                            error: function(xhr){
                                let errorMessage = '{{ __('messages.something_went_wrong') }}';
                                if(xhr.responseJSON && xhr.responseJSON.message){
                                    errorMessage = xhr.responseJSON.message;
                                }
                                toastr.error(errorMessage);
                            }
                        });
                    }
                },
                cancel: {
                    text     : '{{ __('messages.cancel') }}',
                    btnClass : 'btn-default'
                }
            }
        });
    };

    // Handle action dropdown
    function setupActionButtons(){
        $(document).off('click', '.action-btn');
        $(document).on('click', '.action-btn', function(e){
            e.stopPropagation();
            const id       = $(this).attr('id').split('-')[1];
            const dropdown = $('#actions-' + id);
            $('.action-dropdown').addClass('hidden');
            if(dropdown.hasClass('hidden')){
                const btnPos        = $(this).offset();
                const dropdownContent = dropdown.html();
                $('#dropdown-container').html('')
                    .append(`<div id="floating-actions-${id}" class="bg-white border border-gray-200 rounded shadow-lg min-w-[120px]">${dropdownContent}</div>`)
                    .css({
                        'position' : 'absolute',
                        'top'      : btnPos.top + $(this).outerHeight() + 5,
                        'left'     : btnPos.left,
                    })
                    .removeClass('hidden');
                $(`#floating-actions-${id} .edit-item`).on('click', function(){
                    editItem($(this).data('id'));
                    $('#dropdown-container').html('');
                });
                $(`#floating-actions-${id} .delete-item`).on('click', function(){
                    deleteItem($(this).data('id'));
                    $('#dropdown-container').html('');
                });
            }else{
                $('#dropdown-container').html('');
            }
        });
    }
});
</script>
@endsection