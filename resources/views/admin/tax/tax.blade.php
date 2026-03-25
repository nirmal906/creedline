@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.taxes') }}</h1>
        <nav class="flex items-center text-sm text-gray-500 whitespace-nowrap overflow-x-auto">
            <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200 w-full sm:w-auto">
                {{ __('messages.add_tax') }}
            </button>
        </nav>
    </div>
    <!-- Add Tax Form -->
    <div id="taxForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-4 border border-gray-200 mb-6">
        <form id="addtaxForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="tax_id" name="tax_id">
            <div class="grid md:grid-cols-3 gap-4">
                <!-- Tax Name (English) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.tax_name_en') }}</label>
                    <input type="text" name="tax_name_en" id="tax_name_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_tax_name_en') }}" required>
                </div>
                <!-- Tax Name (Arabic) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.tax_name_ar') }}</label>
                    <input type="text" name="tax_name_ar" id="tax_name_ar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_tax_name_ar') }}" required dir="rtl">
                </div>
                <!-- Tax Type -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.tax_type') }}</label>
                    <select name="tax_type" id="tax_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" onchange="toggleTaxInput()">
                        <option value="percentage">{{ __('messages.percentage') }}</option>
                        <option value="price">{{ __('messages.price') }}</option>
                    </select>
                </div>
                <!-- Percentage -->
                <div id="percentage_div">
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.percentage') }}</label>
                    <input type="number" name="percentage" id="percentage" max="99" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_percentage') }}">
                </div>
                <!-- Price (hidden by default) -->
                <div id="price_div" class="hidden">
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.price') }}</label>
                    <input type="number" name="price" id="price" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_price') }}">
                </div>
                <!-- Active Status -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.active_status') }}</label>
                    <select name="active_status" id="active_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                        <option value="1">{{ __('messages.active') }}</option>
                        <option value="0">{{ __('messages.inactive') }}</option>
                    </select>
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
    <!-- Tax Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="taxTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="taxDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        table   : '{{ route("admin.tax.table") }}',
        save    : '{{ route("admin.tax.save") }}',
        edit    : '{{ route("admin.tax.edit") }}',
        delete  : '{{ route("admin.tax.delete") }}',
    };

    // Initialize DataTable
    const table = $('#taxDataTable').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        language: {
            "emptyTable": "{{ __('messages.no_data_available') }}",
            "search": "",
            "searchPlaceholder": "{{ __('messages.search') }}"
        },
        ajax: {
            url: config.table,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        columns: [
            { title: '#', data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { title: '{{ __('messages.tax_name') }}', data: 'tax_name', name: 'tax_name' },
            { title: '{{ __('messages.percentage') }}', data: 'percentage', name: 'percentage' },
            { title: '{{ __('messages.price') }}', data: 'price', name: 'price' },
            { title: '{{ __('messages.tax_type') }}', data: 'tax_type', name: 'tax_type' },
            { title: '{{ __('messages.active_status') }}', data: 'active_status', name: 'active_status' },
            { title: '{{ __('messages.action') }}', data: 'action', name: 'action', orderable: false, searchable: false }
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
    $('#addtaxForm').submit(function(e){
        e.preventDefault();
        let formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __('messages.processing') }}');
        $.ajax({
            url: config.save,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message);
                    $('#addtaxForm')[0].reset();
                    $('#tax_id').val('');
                    toggleForm('cancel');
                    table.ajax.reload();
                }else{
                    toastr.error(res.message || '{{ __('messages.error_occurred') }}');
                }
            },
            error: function(xhr){
                let errorMessage     = '{{ __("messages.failed_to_save_category") }}';
                if(xhr.responseJSON && xhr.responseJSON.errors){
                    const errorObj   = xhr.responseJSON.errors;
                    const firstField = Object.keys(errorObj)[0];
                    if(firstField && errorObj[firstField][0]) {
                        errorMessage = errorObj[firstField][0];
                    }
                }else 
                if(xhr.responseJSON && xhr.responseJSON.message){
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
        const form    = document.getElementById('taxForm');
        const table   = document.getElementById('taxTable');
        if(action === 'add'){
            $(form).removeClass('hidden');
            $(table).addClass('hidden');
            $("#toggleBtn").hide();
        } else {
            $('#tax_id').val('');
            $('#addtaxForm')[0].reset();
            $(form).addClass('hidden');
            $(table).removeClass('hidden');
            $("#toggleBtn").show();
            toggleTaxInput(); // Reset tax input visibility
        }
    };

    // Edit Tax
    window.editItem = function(id){
        $.ajax({
            url: config.edit,
            type: 'POST',
            data: { id: id },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json',
            success: function(response){
                if(response.success){
                    const data = response.data;
                    $('#tax_id').val(data.id);
                    $('#tax_name_en').val(data.tax_name_en);
                    $('#tax_name_ar').val(data.tax_name_ar);
                    $('#tax_type').val(data.tax_type);
                    $('#price').val(data.price);
                    $('#active_status').val(data.active_status);
                    $('#percentage').val(data.percentage);
                    toggleTaxInput(); // Update input visibility based on tax_type
                    toggleForm('add');
                }else{
                    toastr.error('{{ __('messages.failed_to_retrieve_tax') }}');
                }
            },
            error: function(xhr){
                toastr.error('{{ __('messages.something_went_wrong') }}');
            }
        });
    };

    // Delete Tax
    window.deleteItem = function(id){
        $.confirm({
            title: '{{ __('messages.delete_confirmation') }}',
            content: '{{ __('messages.confirm_delete_tax') }}',
            type: 'blue',
            useBootstrap: false,
            buttons: {
                delete: {
                    text: '{{ __('messages.delete') }}',
                    btnClass: 'btn-blue',
                    action: function(){
                        $.ajax({
                            url: config.delete,
                            type: 'POST',
                            data: { id: id },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response){
                                if(response.success){
                                    toastr.success(response.message);
                                    $('button[onclick*="toggleForm(\'cancel\')"]').trigger('click');
                                    table.ajax.reload();
                                }else{
                                    toastr.error(response.message || '{{ __('messages.failed_to_delete_tax') }}');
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
                    text: '{{ __('messages.cancel') }}',
                    btnClass: 'btn-default'
                }
            }
        });
    };

    // Handle action dropdown
    function setupActionButtons(){
        $(document).off('click', '.action-btn');
        $(document).on('click', '.action-btn', function(e){
            e.stopPropagation();
            const id = $(this).attr('id').split('-')[1];
            const dropdown = $('#actions-' + id);
            $('.action-dropdown').addClass('hidden');
            if(dropdown.hasClass('hidden')){
                const btnPos = $(this).offset();
                const dropdownContent = dropdown.html();
                $('#dropdown-container').html('')
                    .append(`<div id="floating-actions-${id}" class="bg-white border border-gray-200 rounded shadow-lg min-w-[120px]">${dropdownContent}</div>`)
                    .css({
                        'position': 'absolute',
                        'top': btnPos.top + $(this).outerHeight() + 5,
                        'left': btnPos.left,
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

    // Toggle tax input fields based on tax type
    function toggleTaxInput() {
        const type = document.getElementById('tax_type').value;
        document.getElementById('percentage_div').classList.toggle('hidden', type !== 'percentage');
        document.getElementById('price_div').classList.toggle('hidden', type !== 'price');
    }

    // Trigger on load in case of edit form prefill
    window.addEventListener('DOMContentLoaded', toggleTaxInput);
});
</script>
@endsection