@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.sizes') }} - {{ $sizeType->name_en }}</h1>
        <div class="flex gap-3">
            <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200">
                {{ __('messages.add_size') }}
            </button>
            <a href="{{ route('admin.sizetypes.index') }}" class="bg-gradient-to-r from-gray-600 to-gray-800 text-white px-3 py-2 rounded-lg shadow hover:bg-gray-700 transition duration-200">
                {{ __('messages.back_to_size_types') }}
            </a>
        </div>
    </div>
    <div id="sizeFormContainer" class="hidden bg-white shadow-lg rounded-xl p-4 border border-gray-200 mb-6">
        <form id="sizeForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="id" name="id">
            <input type="hidden" name="size_type_id" value="{{ $sizeType->id }}">
            <div class="grid md:grid-cols-1 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.size_name') }}</label>
                    <input type="text" name="size" id="size" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_size_name') }}" required>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="toggleForm('cancel')" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm">
                    {{ __('messages.cancel') }}
                </button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow hover:bg-blue-700 transition duration-200 text-sm">
                    {{ __('messages.submit') }}
                </button>
            </div>
        </form>
    </div>
    <div class="bg-white shadow border border-white rounded-lg" id="sizeTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="sizeDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        table : '{{ route("admin.size.table") }}',
        save  : '{{ route("admin.size.save") }}',
        edit  : '{{ route("admin.size.edit") }}',
        delete: '{{ route("admin.size.delete") }}',
    };

    const table = $('#sizeDataTable').DataTable({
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
            data: { size_type_id: '{{ $sizeType->id }}' },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        },
        columns: [
            { title: '#', data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { title: '{{ __('messages.size_name') }}', data: 'size', name: 'size' },
            { title: '{{ __('messages.action') }}', data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        columnDefs: [{ className: 'text-center', targets: '_all' }],
        drawCallback: function(){ setupActionButtons(); }
    });

    $('#sizeForm').submit(function(e){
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
                    $('#sizeForm')[0].reset();
                    $('#id').val('');
                    toggleForm('cancel');
                    table.ajax.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.error_occurred") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save") }}';
                if(xhr.responseJSON && xhr.responseJSON.errors){
                    errorMessage = Object.values(xhr.responseJSON.errors)[0][0];
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    window.toggleForm = function(action){
        const form  = $('#sizeFormContainer');
        const table = $('#sizeTable');
        if(action === 'add'){
            form.removeClass('hidden');
            table.addClass('hidden');
            $("#toggleBtn").hide();
        }else{
            $('#sizeForm')[0].reset();
            $('#id').val('');
            form.addClass('hidden');
            table.removeClass('hidden');
            $("#toggleBtn").show();
        }
    };

    window.editItem = function(id){
        $.ajax({
            url: config.edit,
            type: 'POST',
            data: { id: id },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(res){
                if(res.success){
                    $('#id').val(res.data.id);
                    $('#size').val(res.data.size);
                    toggleForm('add');
                }else{
                    toastr.error('{{ __("messages.failed_to_retrieve") }}');
                }
            },
            error: function(){
                toastr.error('{{ __("messages.something_went_wrong") }}');
            }
        });
    };

    window.deleteItem = function(id){
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_size") }}',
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
                            success: function(res){
                                if(res.success){
                                    toastr.success(res.message);
                                    table.ajax.reload();
                                }else{
                                    toastr.error(res.message || '{{ __("messages.failed_to_delete") }}');
                                }
                            },
                            error: function(){
                                toastr.error('{{ __("messages.something_went_wrong") }}');
                            }
                        });
                    }
                },
                cancel: { text: '{{ __("messages.cancel") }}', btnClass: 'btn-default' }
            }
        });
    };

    $('body').append('<div id="dropdown-container" class="fixed z-50"></div>');
    $(document).on('click', function(event){
        if(!$(event.target).closest('.action-btn, #dropdown-container').length){
            $('#dropdown-container').html('');
        }
    });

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
                    .append(`<div id="floating-actions-${id}" class="bg-white border border-gray-200 rounded shadow-lg min-w-[70px]">${dropdownContent}</div>`)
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
});
</script>
@endsection