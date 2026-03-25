@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.offers') }}</h1>
        <nav class="flex items-center text-sm text-gray-500 whitespace-nowrap overflow-x-auto">
            <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200 w-full sm:w-auto">
                {{ __('messages.add_offer') }}
            </button>
        </nav>
    </div>
    <!-- Add Offer Form -->
    <div id="offerForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-4 border border-gray-200 mb-6">
        <form id="addOfferForm" enctype="multipart/form-data">
            @csrf
            <div class="grid md:grid-cols-2 gap-4">
                <input type="hidden" id="offer_id" name="offer_id">
                
                <!-- Title (English) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.title_en') }}</label>
                    <input type="text" name="title_en" id="title_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_title_en') }}" required>
                </div>
                
                <!-- Title (Arabic) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.title_ar') }}</label>
                    <input type="text" name="title_ar" id="title_ar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_title_ar') }}" required dir="rtl">
                </div>
                
                <!-- Description (English) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_en') }}</label>
                    <textarea name="description_en" id="description_en" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_description_en') }}"></textarea>
                </div>
                
                <!-- Description (Arabic) -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_ar') }}</label>
                    <textarea name="description_ar" id="description_ar" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_description_ar') }}" dir="rtl"></textarea>
                </div>
                
                <!-- Display Order -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.display_order') }}</label>
                    <input type="number" name="display_order" id="display_order" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_display_order') }}">
                </div>
                
                <!-- Active Status -->
                <div class="flex items-center mt-6">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" id="is_active" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">{{ __('messages.active_status') }}</span>
                    </label>
                </div>
            </div>
            
            <!-- Offer Image and Buttons in a Single Row -->
            <div class="mt-4">
                <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.offer_image') }}</label>
                <div class="flex items-center gap-4">
                    <!-- Offer Image Input -->
                    <div class="flex w-[50%]">
                        <div class="flex-grow bg-[#F5F5F5] border border-gray-300 rounded-lg px-3 py-2 flex items-center relative">
                            <span class="text-sm text-gray-500 overflow-hidden whitespace-nowrap text-ellipsis" id="fileNameDisplay">{{ __('messages.choose_file') }}</span>
                            <input type="file" name="offer_image" id="offer_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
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
    <!-- Offers Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="offerTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="offerDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        table        : '{{ route("admin.offers.table") }}',
        save         : '{{ route("admin.offers.save") }}',
        edit         : '{{ route("admin.offers.edit") }}',
        delete       : '{{ route("admin.offers.delete") }}',
        toggleStatus : '{{ route("admin.offers.toggle") }}',
    };
    
    // Initialize DataTable
    const table = $('#offerDataTable').DataTable({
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
            { title: '{{ __('messages.title') }}', data: 'title', name: 'title' },
            { title: '{{ __('messages.description') }}', data: 'description', name: 'description' },
            { title: '{{ __('messages.image') }}', data: 'offer_image', name: 'offer_image', orderable: false, searchable: false },
            { title: '{{ __('messages.order') }}', data: 'display_order', name: 'display_order' },
            { title: '{{ __('messages.status') }}', data: 'is_active', name: 'is_active', orderable: false, searchable: false },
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
    
    // Add a div for dropdown container outside the table
    $('body').append('<div id="dropdown-container" class="fixed z-50"></div>');
    
    // Hide dropdowns when clicking elsewhere
    $(document).on('click', function(event){
        if(!$(event.target).closest('.action-btn, #dropdown-container').length){
            $('#dropdown-container').html('');
        }
    });

    $('.browse-btn').on('click', function(){
        $('#offer_image').click();
    });
    
    // Form submission
    $('#addOfferForm').submit(function(e){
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
                    $('#addOfferForm')[0].reset();
                    $('#offer_id').val('');
                    toggleForm('cancel');
                    table.ajax.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.error_occurred") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_offer") }}';
                if(xhr.responseJSON && xhr.responseJSON.errors){
                    const errorObj   = xhr.responseJSON.errors;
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
    
    // Toggle form visibility
    window.toggleForm = function(action){
        const form  = document.getElementById('offerForm');
        const table = document.getElementById('offerTable');
        if(action === 'add'){
            $(form).removeClass('hidden');
            $(table).addClass('hidden'); 
            $("#toggleBtn").hide();
        }else{
            $('#offer_id').val('');
            $('#addOfferForm')[0].reset();
            $('#imagePreview').hide();
            $('#noImageText').show();
            $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
            $('#is_active').prop('checked', true);
            $(form).addClass('hidden');
            $(table).removeClass('hidden'); 
            $("#toggleBtn").show();
        }
    };
    
    // Edit offer function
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
                    $('#offer_id').val(data.id);
                    $('#title_en').val(data.title_en);
                    $('#title_ar').val(data.title_ar);
                    $('#description_en').val(data.description_en);
                    $('#description_ar').val(data.description_ar);
                    $('#display_order').val(data.display_order);
                    $('#is_active').prop('checked', data.is_active == 1);
                    
                    if(data.offer_image){
                        $('#imagePreview')
                            .attr('src', '{{ asset("images/offers") }}/' + data.offer_image)
                            .show(); 
                        $('#noImageText').hide();  
                        $('#fileNameDisplay').text(data.offer_image);
                    }else{
                        $('#imagePreview').hide();
                        $('#noImageText').show();
                        $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
                    }
                    toggleForm('add');
                }else{
                    toastr.error('{{ __("messages.failed_to_retrieve_offer") }}');
                }
            },
            error: function(xhr){
                toastr.error('{{ __("messages.something_went_wrong") }}');
            }
        });
    };
    
    // Delete offer function 
    window.deleteItem = function(id){
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_offer") }}',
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
                                    toastr.error(response.message || '{{ __("messages.failed_to_delete_offer") }}');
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

    // Toggle status function
    function setupToggleStatus(){
        $(document).off('change', '.toggle-status');
        $(document).on('change', '.toggle-status', function(){
            const id = $(this).data('id');
            const checkbox = $(this);
            
            $.ajax({
                url: config.toggleStatus,
                type: 'POST',
                data: { id: id },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response){
                    if(response.success){
                        toastr.success(response.message);
                    }else{
                        checkbox.prop('checked', !checkbox.prop('checked'));
                        toastr.error(response.message || '{{ __("messages.status_update_failed") }}');
                    }
                },
                error: function(xhr){
                    checkbox.prop('checked', !checkbox.prop('checked'));
                    toastr.error('{{ __("messages.something_went_wrong") }}');
                }
            });
        });
    }

    // Update file name and preview image
    function updateFileName(input) {
        const fileName = input.files[0]?.name || '{{ __("messages.choose_file") }}';
        document.getElementById('fileNameDisplay').textContent = fileName;
        const preview     = document.getElementById('imagePreview');
        const noImageText = document.getElementById('noImageText');
        if(input.files && input.files[0]){
            const reader  = new FileReader();
            reader.onload = function(e){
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
    $('#offer_image').on('change', function(){
        updateFileName(this);
    });

    // Handle action dropdown toggling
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