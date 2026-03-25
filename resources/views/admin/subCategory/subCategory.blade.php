@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.subcategories') }}</h1>
        <nav class="flex items-center text-sm text-gray-500 whitespace-nowrap overflow-x-auto">
            <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200 w-full sm:w-auto">
                {{ __('messages.add_subcategory') }}
            </button>
        </nav>
    </div>
    <!-- Add SubCategory Form -->
    <div id="subCategoryForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-6 border border-gray-200 mb-6">
        <form id="addSubCategoryForm" enctype="multipart/form-data">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <input type="hidden" id="sub_category_id" name="sub_category_id">
                <!-- SubCategory Name (English) -->
                <div>
                    <label for="subCategory_en" class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.subcategory_name_en') }}</label>
                    <input type="text" name="subCategory_en" id="subCategory_en" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50" placeholder="{{ __('messages.enter_subcategory_name_en') }}" required>
                </div>
                <!-- SubCategory Name (Arabic) -->
                <div>
                    <label for="subCategory_ar" class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.subcategory_name_ar') }}</label>
                    <input type="text" name="subCategory_ar" id="subCategory_ar" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50" placeholder="{{ __('messages.enter_subcategory_name_ar') }}" required dir="rtl">
                </div>
                <!-- Select Category -->
                <div>
                    <label for="category" class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.select_category') }}</label>
                    <select name="category" id="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50" required>
                        <option value="">{{ __('messages.select_category_placeholder') }}</option>
                        @foreach($categoryData as $category)
                            <option value="{{ $category->id }}">{{ $category->category }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Size Type -->
                <div>
                    <label for="size_type_id" class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.size_type') }}</label>
                    <select name="size_type_id" id="size_type_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50" required>
                        <option value="">{{ __('messages.select_size_type') }}</option>
                        @foreach($sizeTypes as $sizeType)
                            <option value="{{ $sizeType->id }}">{{ $sizeType->name_en }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Description (English) -->
                <div>
                    <label for="subCategoryDesc_en" class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_en') }}</label>
                    <textarea name="description_en" id="subCategoryDesc_en" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50" placeholder="{{ __('messages.enter_description_en') }}"></textarea>
                </div>
                <!-- Description (Arabic) -->
                <div>
                    <label for="subCategoryDesc_ar" class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_ar') }}</label>
                    <textarea name="description_ar" id="subCategoryDesc_ar" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50" placeholder="{{ __('messages.enter_description_ar') }}" dir="rtl"></textarea>
                </div>
                <!-- SubCategory Image -->
                <div>
                    <label for="subCategoryImg" class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.subcategory_image') }}</label>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 border border-gray-300 rounded-md bg-gray-100 flex items-center justify-center overflow-hidden">
                            <img id="imagePreview" class="w-full h-full object-cover hidden" src="">
                            <span id="noImageText" class="text-xs text-gray-400">{{ __('messages.no_image') }}</span>
                        </div>
                        <div class="flex-grow bg-gray-50 border border-gray-300 rounded-lg px-4 py-2 flex items-center relative">
                            <span class="text-sm text-gray-500 overflow-hidden whitespace-nowrap text-ellipsis flex-grow" id="fileNameDisplay">{{ __('messages.choose_file') }}</span>
                            <input type="file" name="image" id="subCategoryImg" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <button type="button" class="browse-btn px-4 py-1 bg-gray-200 rounded-md text-xs text-gray-700 relative z-20">{{ __('messages.browse') }}</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Buttons -->
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="event.preventDefault(); event.stopPropagation(); toggleForm('cancel');" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm transition duration-200">
                    {{ __('messages.cancel') }}
                </button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow hover:bg-blue-700 text-sm transition duration-200">
                    {{ __('messages.submit') }}
                </button>
            </div>
        </form>
    </div>
    <!-- SubCategory Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="subCategoryTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="subCategoryDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){   
    const config = {
        table   : '{{ route("admin.subCategory.table") }}',
        save    : '{{ route("admin.subCategory.save") }}',
        edit    : '{{ route("admin.subCategory.edit") }}',
        delete  : '{{ route("admin.subCategory.delete") }}',
    };
    
    // Initialize DataTable
    const table = $('#subCategoryDataTable').DataTable({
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
            { title: '{{ __('messages.name') }}', data: 'subCategory', name: 'subCategory' },
            { title: '{{ __('messages.size_type') }}', data: 'size_type', name: 'size_type', searchable: false },
            { title: '{{ __('messages.thumbnail') }}', data: 'image', name: 'image', orderable: false, searchable: false },
            { title: '{{ __('messages.action') }}', data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        columnDefs: [
            { className: 'text-center', targets: '_all' }
        ],
        drawCallback: function(){
            setupActionButtons();
        }
    });
    
    // Add a div for dropdown container outside the table
    $('body').append('<div id="dropdown-container" class="fixed z-50"></div>');
    
    // Hide dropdowns when clicking elsewhere
    $(document).on('click',function(event){
        if(!$(event.target).closest('.action-btn, #dropdown-container').length){
            $('#dropdown-container').html('');
        }
    });

    $('.browse-btn').on('click', function(){
        $('#subCategoryImg').click();
    });
    
    // Form submission
    $('#addSubCategoryForm').submit(function(e){
        e.preventDefault();
        let formData       = new FormData(this);
        const submitBtn    = $(this).find('button[type="submit"]');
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
                    $('#addSubCategoryForm')[0].reset();
                    $('#sub_category_id').val('');
                    $('#size_type_id').val('');
                    $('#imagePreview').hide();
                    $('#noImageText').show();
                    $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
                    toggleForm('cancel');
                    table.ajax.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.error_occurred") }}');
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
        const form = document.getElementById('subCategoryForm');
        const table = document.getElementById('subCategoryTable');
        if(action === 'add'){
            $(form).removeClass('hidden');
            $(table).addClass('hidden'); 
            $("#toggleBtn").hide();
        }else{
            $('#sub_category_id').val('');
            $('#addSubCategoryForm')[0].reset();
            $('#size_type_id').val('');
            $('#imagePreview').hide();
            $('#noImageText').show();
            $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
            $(form).addClass('hidden');
            $(table).removeClass('hidden'); 
            $("#toggleBtn").show();
        }
    };
    
    // Edit subcategory function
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
                    $('#sub_category_id').val(data.id);
                    $('#subCategory_en').val(data.subCategory_en);
                    $('#subCategory_ar').val(data.subCategory_ar);
                    $('#subCategoryDesc_en').val(data.description_en);
                    $('#subCategoryDesc_ar').val(data.description_ar);
                    $('#category').val(data.category).trigger('change');
                    $('#size_type_id').val(data.size_type_id);
                    if(data.image){
                        $('#imagePreview')
                            .attr('src', '{{ asset("images/subCategory") }}/' + data.image)
                            .show(); 
                        $('#noImageText').hide();  
                        $('#fileNameDisplay').text(data.image);
                    }else{
                        $('#imagePreview').hide();
                        $('#noImageText').show();
                        $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
                    }
                    toggleForm('add');
                }else{
                    toastr.error('{{ __("messages.failed_to_retrieve_subcategory") }}');
                }
            },
            error: function(xhr){
                toastr.error('{{ __("messages.something_went_wrong") }}');
            }
        });
    };
    
    // Delete subcategory function 
    window.deleteItem = function(id){
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_subcategory") }}',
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
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response){
                                if(response.success){
                                    toastr.success(response.message);
                                    $('button[onclick*="toggleForm(\'cancel\')"]').trigger('click');
                                    table.ajax.reload();
                                }else{
                                    toastr.error(response.message || '{{ __("messages.failed_to_delete_subcategory") }}');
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
                cancel: {
                    text: '{{ __("messages.cancel") }}',
                    btnClass: 'btn-default'
                }
            }
        });
    };

    // Update file name and preview image
    function updateFileName(input) {
        const fileName = input.files[0]?.name || '{{ __("messages.choose_file") }}';
        document.getElementById('fileNameDisplay').textContent = fileName;
        const preview = document.getElementById('imagePreview');
        const noImageText = document.getElementById('noImageText');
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

    $('#subCategoryImg').on('change', function(){
        updateFileName(this);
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