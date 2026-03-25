@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.size_types') }}</h1>
        <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200">
            {{ __('messages.add_size_type') }}
        </button>
    </div>
    <div id="sizeTypeFormContainer" class="hidden bg-white shadow-lg rounded-xl p-4 border border-gray-200 mb-6">
        <form id="sizeTypeForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="id" name="id">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.size_type_name_en') }}</label>
                    <input type="text" name="name_en" id="name_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_size_type_name_en') }}" required>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.size_type_name_ar') }}</label>
                    <input type="text" name="name_ar" id="name_ar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_size_type_name_ar') }}" required dir="rtl">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.measurement_image') }} <span class="text-xs text-gray-500">({{ __('messages.how_to_measure_guide') }})</span></label>
                    <div class="flex items-center gap-4">
                        <div class="flex w-full">
                            <div class="mr-3 w-16 h-16 border rounded-md bg-gray-100 flex items-center justify-center overflow-hidden">
                                <img id="measurementPreview" class="w-full h-full object-cover" src="" style="display: none;">
                                <span id="noMeasurementText" class="text-xs text-gray-400">{{ __('messages.no_image') }}</span>
                            </div>
                            <div class="flex-grow bg-[#F5F5F5] border border-gray-300 rounded-lg px-3 py-2 flex items-center relative">
                                <span class="text-sm text-gray-500 overflow-hidden whitespace-nowrap text-ellipsis" id="measurementFileName">{{ __('messages.choose_file') }}</span>
                                <input type="file" name="measurement_image" id="measurement_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <button type="button" class="browse-btn ml-auto px-3 py-1 bg-gray-200 rounded-md text-xs text-gray-700 relative z-20">{{ __('messages.browse') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.size_chart_image') }} <span class="text-xs text-gray-500">({{ __('messages.size_chart_table') }})</span></label>
                    <div class="flex items-center gap-4">
                        <div class="flex w-full">
                            <div class="mr-3 w-16 h-16 border rounded-md bg-gray-100 flex items-center justify-center overflow-hidden">
                                <img id="chartPreview" class="w-full h-full object-cover" src="" style="display: none;">
                                <span id="noChartText" class="text-xs text-gray-400">{{ __('messages.no_image') }}</span>
                            </div>
                            <div class="flex-grow bg-[#F5F5F5] border border-gray-300 rounded-lg px-3 py-2 flex items-center relative">
                                <span class="text-sm text-gray-500 overflow-hidden whitespace-nowrap text-ellipsis" id="chartFileName">{{ __('messages.choose_file') }}</span>
                                <input type="file" name="size_chart_image" id="size_chart_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <button type="button" class="browse-btn ml-auto px-3 py-1 bg-gray-200 rounded-md text-xs text-gray-700 relative z-20">{{ __('messages.browse') }}</button>
                            </div>
                        </div>
                    </div>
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
    <div class="bg-white shadow border border-white rounded-lg" id="sizeTypeTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="sizeTypeDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        table: '{{ route("admin.sizetypes.table") }}',
        save: '{{ route("admin.sizetypes.save") }}',
        edit: '{{ route("admin.sizetypes.edit") }}',
        delete: '{{ route("admin.sizetypes.delete") }}',
    };

    const table = $('#sizeTypeDataTable').DataTable({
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
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        },
        columns: [
            { title: '#', data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { title: '{{ __('messages.size_type_name') }}', data: 'name', name: 'name' },
            { title: '{{ __('messages.action') }}', data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        columnDefs: [{ className: 'text-center', targets: '_all' }],
        drawCallback: function(){ setupActionButtons(); }
    });

    // Browse button handlers
    $('.browse-btn').on('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        $(this).closest('.flex').find('input[type="file"]').click();
    });

    // Handle measurement image file selection and preview
    $('#measurement_image').on('change', function(){
        updateImagePreview(this, 'measurementPreview', 'noMeasurementText', 'measurementFileName');
    });

    // Handle size chart image file selection and preview
    $('#size_chart_image').on('change', function(){
        updateImagePreview(this, 'chartPreview', 'noChartText', 'chartFileName');
    });

    // Function to update image preview
    function updateImagePreview(input, previewId, noImageTextId, fileNameDisplayId){
        const fileName = input.files[0]?.name || '{{ __("messages.choose_file") }}';
        document.getElementById(fileNameDisplayId).textContent = fileName;
        
        const preview = document.getElementById(previewId);
        const noImageText = document.getElementById(noImageTextId);
        
        if(input.files && input.files[0]){
            const reader = new FileReader();
            reader.onload = function(e){
                preview.src = e.target.result;
                preview.style.display = 'block';
                noImageText.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }else{
            preview.style.display = 'none';
            noImageText.style.display = 'block';
        }
    }

    // Form submission
    $('#sizeTypeForm').submit(function(e){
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
                    $('#sizeTypeForm')[0].reset();
                    $('#id').val('');
                    resetImagePreviews();
                    toggleForm('cancel');
                    table.ajax.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.error_occurred") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save") }}';
                if(xhr.responseJSON && xhr.responseJSON.errors){
                    const errorObj = xhr.responseJSON.errors;
                    const firstField = Object.keys(errorObj)[0];
                    if(firstField && errorObj[firstField][0]) {
                        errorMessage = errorObj[firstField][0];
                    }
                }else if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Function to reset image previews
    function resetImagePreviews(){
        // Reset measurement image
        $('#measurementPreview').hide();
        $('#noMeasurementText').show();
        $('#measurementFileName').text('{{ __("messages.choose_file") }}');
        
        // Reset size chart image
        $('#chartPreview').hide();
        $('#noChartText').show();
        $('#chartFileName').text('{{ __("messages.choose_file") }}');
    }

    // Toggle form visibility
    window.toggleForm = function(action){
        const form = $('#sizeTypeFormContainer');
        const table = $('#sizeTypeTable');
        if(action === 'add'){
            form.removeClass('hidden');
            table.addClass('hidden');
            $("#toggleBtn").hide();
        }else{
            $('#sizeTypeForm')[0].reset();
            $('#id').val('');
            resetImagePreviews();
            form.addClass('hidden');
            table.removeClass('hidden');
            $("#toggleBtn").show();
        }
    };

    // Edit size type
    window.editItem = function(id){
        $.ajax({
            url: config.edit,
            type: 'POST',
            data: { id: id },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(res){
                if(res.success){
                    const data = res.data;
                    $('#id').val(data.id);
                    $('#name_en').val(data.name_en);
                    $('#name_ar').val(data.name_ar);
                    // Load measurement image if exists
                    if(data.measurement_image){
                        $('#measurementPreview')
                            .attr('src', '{{ asset("images/size_types") }}/' + data.measurement_image)
                            .show();
                        $('#noMeasurementText').hide();
                        $('#measurementFileName').text(data.measurement_image);
                    }else{
                        $('#measurementPreview').hide();
                        $('#noMeasurementText').show();
                        $('#measurementFileName').text('{{ __("messages.choose_file") }}');
                    }
                    // Load size chart image if exists
                    if(data.size_chart_image){
                        $('#chartPreview')
                            .attr('src', '{{ asset("images/size_types") }}/' + data.size_chart_image)
                            .show();
                        $('#noChartText').hide();
                        $('#chartFileName').text(data.size_chart_image);
                    }else{
                        $('#chartPreview').hide();
                        $('#noChartText').show();
                        $('#chartFileName').text('{{ __("messages.choose_file") }}');
                    }
                    toggleForm('add');
                }else{
                    toastr.error('{{ __("messages.failed_to_retrieve") }}');
                }
            },
            error: function(xhr){
                toastr.error('{{ __("messages.something_went_wrong") }}');
            }
        });
    };

    // Delete size type
    window.deleteItem = function(id){
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_size_type") }}',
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
                            error: function(xhr){
                                let errorMessage = '{{ __("messages.something_went_wrong") }}';
                                if(xhr.responseJSON && xhr.responseJSON.message){
                                    errorMessage = xhr.responseJSON.message;
                                }
                                toastr.error(errorMessage);
                            }
                        });
                    }
                },
                cancel: { text: '{{ __("messages.cancel") }}', btnClass: 'btn-default' }
            }
        });
    };

    // Setup action dropdown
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