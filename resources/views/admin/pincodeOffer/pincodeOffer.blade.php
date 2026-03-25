@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.pincode_offers') }}</h1>
        <nav class="flex items-center text-sm text-gray-500 whitespace-nowrap overflow-x-auto">
            <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200 w-full sm:w-auto">
                {{ __('messages.add_pincode_offer') }}
            </button>
        </nav>
    </div>

    <!-- Add Pincode Offer Form -->
    <div id="pincodeForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-4 border border-gray-200 mb-6">
        <form id="addPincodeForm">
            @csrf
            <div class="grid md:grid-cols-2 gap-4">
                <input type="hidden" id="pincode_id" name="pincode_id">
                
                <!-- Title English -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_en') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="title_en" id="title_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <!-- Title Arabic -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_ar') }}</label>
                    <input type="text" name="title_ar" id="title_ar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Description English -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.description_en') }}</label>
                    <textarea name="description_en" id="description_en" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <!-- Description Arabic -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.description_ar') }}</label>
                    <textarea name="description_ar" id="description_ar" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <!-- Pincode Search & Selection -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.pincodes') }} <span class="text-red-500">*</span></label>
                    <div class="flex gap-2 mb-2">
                        <input type="text" id="pincodeSearch" placeholder="Enter 6-digit pincode" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" maxlength="6" pattern="\d{6}">
                        <button type="button" onclick="searchPincode()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-search"></i> {{ __('messages.search') }}
                        </button>
                    </div>
                    <div id="pincodeSearchResults" class="mb-2 p-3 bg-gray-50 rounded-lg hidden">
                        <p class="text-sm text-gray-600 mb-2"><strong>{{ __('messages.found_locations') }}:</strong></p>
                        <div id="pincodeLocationsList" class="text-sm"></div>
                    </div>
                    <select id="pincodes" name="pincodes[]" class="w-full select2-pincode" multiple="multiple" required>
                    </select>
                    <p class="mt-1 text-sm text-gray-500">{{ __('messages.pincode_instruction') }}</p>
                </div>

                <!-- Offer Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.offer_type') }} <span class="text-red-500">*</span></label>
                    <select name="offer_type" id="offer_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required onchange="updateOfferValueLabel()">
                        <option value="percentage">{{ __('messages.percentage') }}</option>
                        <option value="flat">{{ __('messages.flat_amount') }}</option>
                    </select>
                </div>

                <!-- Offer Value -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <span id="offerValueLabel">{{ __('messages.offer_value_percentage') }}</span> <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="offer_value" id="offer_value" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <!-- Min Order Amount -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.min_order_amount') }}</label>
                    <input type="number" name="min_order_amount" id="min_order_amount" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Max Discount -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.max_discount') }}</label>
                    <input type="number" name="max_discount" id="max_discount" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="mt-1 text-xs text-gray-500">{{ __('messages.max_discount_note') }}</p>
                </div>

                <!-- Start Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.start_date') }}</label>
                    <input type="date" name="start_date" id="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- End Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.end_date') }}</label>
                    <input type="date" name="end_date" id="end_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Display Order -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.display_order') }}</label>
                    <input type="number" name="display_order" id="display_order" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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

            <div class="mt-4">
                <div class="flex items-center gap-4">
                    <div class="flex w-full justify-end gap-3">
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

    <!-- Pincode Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="pincodeTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="pincodeDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function(){

    const config = {
        table        : '{{ route("admin.pincode.offers.table") }}',
        save         : '{{ route("admin.pincode.offers.save") }}',
        edit         : '{{ route("admin.pincode.offers.edit") }}',
        delete       : '{{ route("admin.pincode.offers.delete") }}',
        toggleStatus : '{{ route("admin.pincode.offers.toggle") }}',
        searchPincode: '{{ route("admin.pincode.offers.search") }}',
    };

    // Initialize Select2 for pincodes
    $('.select2-pincode').select2({
        placeholder: '{{ __("messages.select_pincodes") }}',
        allowClear: true,
        tags: true,
        tokenSeparators: [','],
        createTag: function(params) {
            const term = $.trim(params.term);
            if (term === '' || !/^\d{6}$/.test(term)) {
                return null;
            }
            return {
                id: term,
                text: term,
                newTag: true
            };
        }
    });
    
    // Initialize DataTable
    const table = $('#pincodeDataTable').DataTable({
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
            { title: '{{ __('messages.pincodes') }}', data: 'pincodes', name: 'pincodes', orderable: false },
            { title: '{{ __('messages.offer_value') }}', data: 'offer_value', name: 'offer_value' },
            { title: '{{ __('messages.validity') }}', data: 'validity', name: 'validity', orderable: false },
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
    
    // Add dropdown container
    $('body').append('<div id="dropdown-container" class="fixed z-50"></div>');
    
    // Hide dropdowns when clicking elsewhere
    $(document).on('click', function(event){
        if(!$(event.target).closest('.action-btn, #dropdown-container').length){
            $('#dropdown-container').html('');
        }
    });
    
    // Form submission
    $('#addPincodeForm').submit(function(e){
        e.preventDefault();
        
        const selectedPincodes = $('#pincodes').val();
        if (!selectedPincodes || selectedPincodes.length === 0) {
            toastr.error('{{ __("messages.select_at_least_one_pincode") }}');
            return;
        }
        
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
                    $('#addPincodeForm')[0].reset();
                    $('#pincode_id').val('');
                    $('.select2-pincode').val(null).trigger('change');
                    toggleForm('cancel');
                    table.ajax.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.error_occurred") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_offer") }}';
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
    
    // Toggle form visibility
    window.toggleForm = function(action){
        const form = document.getElementById('pincodeForm');
        const table = document.getElementById('pincodeTable');
        if(action === 'add'){
            $(form).removeClass('hidden');
            $(table).addClass('hidden'); 
            $("#toggleBtn").hide();
        }else{
            $('#pincode_id').val('');
            $('#addPincodeForm')[0].reset();
            $('#is_active').prop('checked', true);
            $('.select2-pincode').val(null).trigger('change');
            $('#pincodeSearchResults').addClass('hidden');
            $(form).addClass('hidden');
            $(table).removeClass('hidden'); 
            $("#toggleBtn").show();
        }
    };
    
    // Search Pincode
    window.searchPincode = function(){
        const pincode = $('#pincodeSearch').val().trim();
        
        if (!pincode || !/^\d{6}$/.test(pincode)) {
            toastr.error('{{ __("messages.enter_valid_pincode") }}');
            return;
        }
        
        $.ajax({
            url: config.searchPincode,
            type: 'GET',
            data: { pincode: pincode },
            beforeSend: function(){
                $('#pincodeSearchResults').removeClass('hidden').html('<p class="text-sm text-gray-500">{{ __("messages.searching") }}...</p>');
            },
            success: function(response){
                if(response.success && response.data.length > 0){
                    let html = '<div class="space-y-1">';
                    response.data.forEach(function(location){
                        html += `<div class="text-xs">
                            <strong>${location.name}</strong> - ${location.district}, ${location.state}
                        </div>`;
                    });
                    html += '</div>';
                    html += `<button type="button" onclick="addPincode('${pincode}')" class="mt-2 px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                        <i class="fas fa-plus"></i> {{ __("messages.add_this_pincode") }}
                    </button>`;
                    
                    $('#pincodeSearchResults').html('<p class="text-sm text-gray-600 mb-2"><strong>{{ __("messages.found_locations") }}:</strong></p>' + html);
                }else{
                    $('#pincodeSearchResults').html('<p class="text-sm text-red-600">{{ __("messages.no_location_found") }}</p>');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_search_pincode") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                $('#pincodeSearchResults').html(`<p class="text-sm text-red-600">${errorMessage}</p>`);
            }
        });
    };
    
    // Add Pincode to Select2
    window.addPincode = function(pincode){
        const select = $('#pincodes');
        const currentValues = select.val() || [];
        
        if (!currentValues.includes(pincode)) {
            const newOption = new Option(pincode, pincode, true, true);
            select.append(newOption);
            currentValues.push(pincode);
            select.val(currentValues).trigger('change');
            toastr.success('{{ __("messages.pincode_added") }}');
            $('#pincodeSearch').val('');
            $('#pincodeSearchResults').addClass('hidden');
        } else {
            toastr.info('{{ __("messages.pincode_already_added") }}');
        }
    };
    
    // Update Offer Value Label
    window.updateOfferValueLabel = function(){
        const offerType = $('#offer_type').val();
        if(offerType === 'percentage'){
            $('#offerValueLabel').text('{{ __("messages.offer_value_percentage") }}');
        }else{
            $('#offerValueLabel').text('{{ __("messages.offer_value_amount") }}');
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
                    $('#pincode_id').val(data.id);
                    $('#title_en').val(data.title_en);
                    $('#title_ar').val(data.title_ar);
                    $('#description_en').val(data.description_en);
                    $('#description_ar').val(data.description_ar);
                    $('#offer_type').val(data.offer_type);
                    $('#offer_value').val(data.offer_value);
                    $('#min_order_amount').val(data.min_order_amount);
                    $('#max_discount').val(data.max_discount);
                    $('#start_date').val(data.start_date);
                    $('#end_date').val(data.end_date);
                    $('#display_order').val(data.display_order);
                    $('#is_active').prop('checked', data.is_active == 1);
                    
                    // Set pincodes in select2
                    const select = $('#pincodes');
                    select.empty();
                    if(data.pincodes && Array.isArray(data.pincodes)){
                        data.pincodes.forEach(function(pincode){
                            const newOption = new Option(pincode, pincode, true, true);
                            select.append(newOption);
                        });
                        select.trigger('change');
                    }
                    
                    updateOfferValueLabel();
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