@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.categories') }}</h1>
        <nav class="flex items-center text-sm text-gray-500 whitespace-nowrap overflow-x-auto">
            <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200 w-full sm:w-auto">
                {{ __('messages.add_category') }}
            </button>
        </nav>
    </div>
    <!-- Add Category Form -->
    <div id="categoryForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-4 border border-gray-200 mb-6">
        <form id="addCategoryForm" enctype="multipart/form-data">
            @csrf
            <div class="grid md:grid-cols-2 gap-4">
                <input type="hidden" id="category_id" name="category_id">
                <!-- Category Name (English) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.category_name_en') }}</label>
                    <input type="text" name="category_en" id="category_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_category_name_en') }}" required>
                </div>
                <!-- Category Name (Arabic) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.category_name_ar') }}</label>
                    <input type="text" name="category_ar" id="category_ar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_category_name_ar') }}" required dir="rtl">
                </div>
                <!-- Description (English) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_en') }}</label>
                    <textarea name="description_en" id="description_en" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_description_en') }}"></textarea>
                </div>
                <!-- Description (Arabic) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_ar') }}</label>
                    <textarea name="description_ar" id="description_ar" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_description_ar') }}" dir="rtl"></textarea>
                </div>
            </div>
            <!-- Category Image and Buttons in a Single Row -->
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.category_image') }}</label>
                <div class="flex items-center gap-4">
                    <!-- Category Image Input -->
                    <div class="flex w-[50%]">
                        <div class="flex-grow bg-[#F5F5F5] border border-gray-300 rounded-lg px-3 py-2 flex items-center relative">
                            <span class="text-sm text-gray-500 overflow-hidden whitespace-nowrap text-ellipsis" id="fileNameDisplay">{{ __('messages.choose_file') }}</span>
                            <input type="file" name="category_image" id="category_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <button type="button" class="browse-btn ml-auto px-3 py-1 bg-gray-200 rounded-md text-xs text-gray-700 relative z-20">{{ __('messages.browse') }}</button>
                        </div>
                        <div class="ml-3 w-16 h-16 border rounded-md bg-gray-100 flex items-center justify-center overflow-hidden">
                            <img id="imagePreview" class="w-full h-full object-cover" src="" style="display: none;">
                            <span id="noImageText" class="text-xs text-gray-400">{{ __('messages.no_image') }}</span>
                        </div>
                    </div>
                    <!-- Submit and Cancel Buttons -->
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
    <!-- Category Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="categoryTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="categoryDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        table   : '{{ route("admin.category.table") }}',
        save    : '{{ route("admin.category.save") }}',
        edit    : '{{ route("admin.category.edit") }}',
        delete  : '{{ route("admin.category.delete") }}',
    };
    
    // Initialize DataTable
    const table = $('#categoryDataTable').DataTable({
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
            { title: '{{ __('messages.name') }}', data: 'category', name: 'category' },
            { title: '{{ __('messages.thumbnail') }}', data: 'category_image', name: 'category_image', orderable: false, searchable: false },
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
        $('#category_image').click();
    });
    
    // Form submission
    $('#addCategoryForm').submit(function(e){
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
                    $('#addCategoryForm')[0].reset();
                    $('#category_id').val('');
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
        const form    = document.getElementById('categoryForm');
        const table   = document.getElementById('categoryTable');
        if(action === 'add'){
            $(form).removeClass('hidden');
            $(table).addClass('hidden'); 
            $("#toggleBtn").hide();
        }else{
            $('#category_id').val('');
            $('#addCategoryForm')[0].reset();
            $('#imagePreview').hide();
            $('#noImageText').show();
            $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
            $(form).addClass('hidden');
            $(table).removeClass('hidden'); 
            $("#toggleBtn").show();
        }
    };
    
    // Edit category function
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
                    $('#category_id').val(data.id);
                    $('#category_en').val(data.category_en);
                    $('#category_ar').val(data.category_ar);
                    $('#description_en').val(data.description_en);
                    $('#description_ar').val(data.description_ar);
                    if(data.category_image){
                        $('#imagePreview')
                            .attr('src', '{{ asset("images/category") }}/' + data.category_image)
                            .show(); 
                        $('#noImageText').hide();  
                        $('#fileNameDisplay').text(data.category_image);
                    }else{
                        $('#imagePreview').hide();
                        $('#noImageText').show();
                        $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
                    }
                    toggleForm('add');
                }else{
                    toastr.error('{{ __("messages.failed_to_retrieve_category") }}');
                }
            },
            error: function(xhr){
                toastr.error('{{ __("messages.something_went_wrong") }}');
            }
        });
    };
    
    // Delete category function 
    window.deleteItem = function(id){
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_category") }}',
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
                                    toastr.error(response.message || '{{ __("messages.failed_to_delete_category") }}');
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
        // Preview image
        const preview       = document.getElementById('imagePreview');
        const noImageText   = document.getElementById('noImageText');
        if(input.files && input.files[0]){
            const reader    = new FileReader();
            reader.onload   = function(e){
                preview.src = e.target.result;
                preview.style.display     = 'block';
                noImageText.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }else{
            preview.style.display     = 'none';
            noImageText.style.display = 'block';
        }
    }

    // Attach event listener for file input
    $('#category_image').on('change', function(){
        updateFileName(this);
    });

    // Handle action dropdown toggling with improved positioning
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
                // Move dropdown to the container
                $('#dropdown-container').html('')
                    .append(`<div id="floating-actions-${id}" class="bg-white border border-gray-200 rounded shadow-lg min-w-[70px]">${dropdownContent}</div>`)
                    .css({
                        'position': 'absolute',
                        'top': btnPos.top + $(this).outerHeight() + 5,
                        'left': btnPos.left,
                    })
                    .removeClass('hidden');
                // Attach event handlers to the new dropdown items
                $(`#floating-actions-${id} .edit-item`).on('click', function(){
                    editItem($(this).data('id'));
                    $('#dropdown-container').html(''); // Hide dropdown after action
                });
                $(`#floating-actions-${id} .delete-item`).on('click', function(){
                    deleteItem($(this).data('id'));
                    $('#dropdown-container').html(''); // Hide dropdown after action
                });
            }else{
                $('#dropdown-container').html('');
            }
        });
    }
});
</script>
@endsection