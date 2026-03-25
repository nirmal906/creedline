@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.colors') }}</h1>
        <nav class="flex items-center text-sm text-gray-500 whitespace-nowrap overflow-x-auto">
            <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200 w-full sm:w-auto">
                {{ __('messages.add_color') }}
            </button>
        </nav>
    </div>
    <!-- Add/Edit Color Form -->
    <div id="colorForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-4 border border-gray-200 mb-6">
        <form id="addColorForm">
            @csrf
            <input type="hidden" id="color_id" name="color_id">

            <div class="grid md:grid-cols-2 gap-4">

                <!-- Color Name English -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.color_name_en') }}</label>
                    <input type="text" name="color_name_en" id="color_name_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_color_name_en') }}" required>
                </div>

                <!-- Color Name Arabic -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.color_name_ar') }}</label>
                    <input type="text" name="color_name_ar" id="color_name_ar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_color_name_ar') }}" required dir="rtl">
                </div>

                <!-- Color Code -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.color_code') }}</label>
                    <div class="flex items-center gap-3">
                        <input type="text" name="color_code" id="color_code" maxlength="7" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5] font-mono" placeholder="#FF0000" required>
                        <div id="colorPreview" class="w-10 h-10 rounded-full border border-gray-300 shadow-sm"></div>
                    </div>
                </div>

                <!-- Slug -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.slug') }}</label>
                    <input type="text" name="slug" id="slug" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5] font-mono" placeholder="red" required>
                </div>

                <!-- Active Status -->
                <div class="flex items-center mt-6">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="status" id="status" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">{{ __('messages.active_status') }}</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="toggleForm('cancel')" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm">
                    {{ __('messages.cancel') }}
                </button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow hover:bg-blue-700 transition duration-200 text-sm">
                    {{ __('messages.submit') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Colors Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="colorTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="colorDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        table        : '{{ route("admin.colors.table") }}',
        save         : '{{ route("admin.colors.save") }}',
        edit         : '{{ route("admin.colors.edit") }}',
        delete       : '{{ route("admin.colors.delete") }}',
        toggleStatus : '{{ route("admin.colors.toggleStatus") }}',   // note: route name should match your web.php
    };

    // Initialize DataTable
    const table = $('#colorDataTable').DataTable({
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
            { title: '{{ __('messages.color') }}', data: 'color_name', name: 'color_name' },
            { title: '{{ __('messages.color_code') }}', data: 'color_preview', name: 'color_code', orderable: false, searchable: false },
            { title: '{{ __('messages.slug') }}', data: 'slug', name: 'slug' },
            { title: '{{ __('messages.status') }}', data: 'status', name: 'status', orderable: false, searchable: false },
            { title: '{{ __('messages.action') }}', data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        columnDefs: [
            { className: 'text-center', targets: '_all' }
        ],
        drawCallback: function(){
            setupActionButtons();
            setupToggleStatus();
        }
    });

    // Floating dropdown container
    $('body').append('<div id="dropdown-container" class="fixed z-50"></div>');

    // Hide dropdowns when clicking outside
    $(document).on('click', function(event){
        if(!$(event.target).closest('.action-btn, #dropdown-container').length){
            $('#dropdown-container').html('');
        }
    });

    // Live color preview
    $('#color_code').on('input', function() {
        let val = $(this).val().trim().toUpperCase();
        if (/^#[0-9A-F]{6}$/.test(val)) {
            $('#colorPreview').css('background-color', val);
        } else {
            $('#colorPreview').css('background-color', '#ffffff');
        }
    });

    // Form submission
    $('#addColorForm').submit(function(e){
        e.preventDefault();
        let formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();

        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.processing") }}');

        $.ajax({
            url: config.save,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message);
                    $('#addColorForm')[0].reset();
                    $('#color_id').val('');
                    $('#colorPreview').css('background-color', '#ffffff');
                    toggleForm('cancel');
                    table.ajax.reload();
                } else {
                    toastr.error(res.message || '{{ __("messages.error_occurred") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save") }}';
                if(xhr.responseJSON && xhr.responseJSON.errors){
                    const errorObj = xhr.responseJSON.errors;
                    const firstField = Object.keys(errorObj)[0];
                    errorMessage = errorObj[firstField][0] || errorMessage;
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
        const form  = document.getElementById('colorForm');
        const table = document.getElementById('colorTable');
        if(action === 'add'){
            $(form).removeClass('hidden');
            $(table).addClass('hidden');
            $("#toggleBtn").hide();
        } else {
            $('#color_id').val('');
            $('#addColorForm')[0].reset();
            $('#colorPreview').css('background-color', '#ffffff');
            $('#status').prop('checked', true);
            $(form).addClass('hidden');
            $(table).removeClass('hidden');
            $("#toggleBtn").show();
        }
    };

    // Edit color
    window.editColor = function(id){
        $.ajax({
            url: config.edit,
            type: 'POST',
            data: { id: id },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                if(response.success){
                    const data = response.data;
                    $('#color_id').val(data.id);
                    $('#color_name_en').val(data.color_name_en);
                    $('#color_name_ar').val(data.color_name_ar);
                    $('#color_code').val(data.color_code).trigger('input');
                    $('#slug').val(data.slug);
                    $('#status').prop('checked', data.status == 1);
                    toggleForm('add');
                } else {
                    toastr.error(response.message || '{{ __("messages.color_not_found") }}');
                }
            },
            error: function(){
                toastr.error('{{ __("messages.something_went_wrong") }}');
            }
        });
    };

    // Delete color
    window.deleteColor = function(id){
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_color") }}',
            type: 'blue',
            useBootstrap: false,
            buttons: {
                delete: {
                    text: '{{ __("messages.delete") }}',
                    btnClass: 'btn-blue',
                    action: function(){
                        $.ajax({
                            url: config.delete,
                            type: 'POST',
                            data: { id: id },
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            success: function(response){
                                if(response.success){
                                    toastr.success(response.message);
                                    table.ajax.reload();
                                } else {
                                    toastr.error(response.message);
                                }
                            },
                            error: function(){
                                toastr.error('{{ __("messages.something_went_wrong") }}');
                            }
                        });
                    }
                },
                cancel: {
                    text: '{{ __("messages.cancel") }}',
                    btnClass: 'btn-default'
                }
            }
        });
    };

    // Toggle status
    function setupToggleStatus(){
        $(document).off('change', '.toggle-status');
        $(document).on('change', '.toggle-status', function(){
            const id = $(this).data('id');
            const checkbox = $(this);

            $.ajax({
                url: config.toggleStatus,
                type: 'POST',
                data: { id: id },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response){
                    if(response.success){
                        toastr.success(response.message);
                    } else {
                        checkbox.prop('checked', !checkbox.prop('checked'));
                        toastr.error(response.message || '{{ __("messages.status_update_failed") }}');
                    }
                },
                error: function(){
                    checkbox.prop('checked', !checkbox.prop('checked'));
                    toastr.error('{{ __("messages.something_went_wrong") }}');
                }
            });
        });
    }

    // Action dropdown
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
                    .append(`<div id="floating-actions-${id}" class="bg-white border border-gray-200 rounded shadow-lg min-w-[140px]">${dropdownContent}</div>`)
                    .css({
                        'position': 'absolute',
                        'top': btnPos.top + $(this).outerHeight() + 5,
                        'left': btnPos.left,
                    });

                $(`#floating-actions-${id} .edit-item`).on('click', function(){
                    editColor($(this).data('id'));
                    $('#dropdown-container').html('');
                });

                $(`#floating-actions-${id} .delete-item`).on('click', function(){
                    deleteColor($(this).data('id'));
                    $('#dropdown-container').html('');
                });
            } else {
                $('#dropdown-container').html('');
            }
        });
    }
});
</script>
@endsection