@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.combo_offers') }}</h1>
        <button onclick="toggleForm('add')" id="toggleBtn"
                class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200">
            {{ __('messages.add_combo_offer') }}
        </button>
    </div>
    <!-- Add/Edit Form -->
    <div id="comboForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-6 border border-gray-200 mb-8">
        <form id="comboOfferForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="combo_id" id="combo_id">
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Combo Name -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.combo_name_en') }}</label>
                    <input type="text" name="combo_name_en" id="combo_name_en" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                           placeholder="{{ __('messages.enter_combo_name_en') }}">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.combo_name_ar') }}</label>
                    <input type="text" name="combo_name_ar" id="combo_name_ar" required dir="rtl"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                           placeholder="{{ __('messages.enter_combo_name_ar') }}">
                </div>
                <!-- Description -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_en') }}</label>
                    <textarea name="description_en" id="description_en" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"></textarea>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_ar') }}</label>
                    <textarea name="description_ar" id="description_ar" rows="3" dir="rtl"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"></textarea>
                </div>
                <!-- Prices -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.original_total_price') }}</label>
                    <input type="number" step="0.01" name="original_total_price" id="original_total_price" required min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.combo_price') }}</label>
                    <input type="number" step="0.01" name="combo_price" id="combo_price" required min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                </div>
                <!-- Dates -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.valid_from') }}</label>
                    <input type="date" name="valid_from" id="valid_from"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.valid_to') }}</label>
                    <input type="date" name="valid_to" id="valid_to"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                </div>
            </div>
            <!-- Category & Subcategory Filter -->
            <div class="grid md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.category') }}</label>
                    <select id="filter_category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                        <option value="">{{ __('messages.all_categories') }}</option>
                        @foreach($categoryData as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.subcategory') }}</label>
                    <select id="filter_subcategory" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                        <option value="">{{ __('messages.all_subcategories') }}</option>
                    </select>
                </div>
            </div>
            <!-- Product Selection -->
            <div class="mt-6">
                <label class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.select_products') }} <span class="text-red-500">*</span></label>
                <select id="productSelect" class="w-full" multiple="multiple"></select>

                <div id="selectedProducts" class="mt-4 space-y-3"></div>
            </div>
            <!-- Image Upload -->
            <div class="mt-6">
                <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.combo_image') }}</label>
                <div class="flex items-center gap-4">
                    <div class="flex-grow bg-[#F5F5F5] border border-gray-300 rounded-lg px-3 py-2 flex items-center relative">
                        <span class="text-sm text-gray-500 overflow-hidden whitespace-nowrap text-ellipsis" id="fileNameDisplay">{{ __('messages.choose_file') }}</span>
                        <input type="file" name="combo_image" id="combo_image" accept="image/*"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <button type="button" class="browse-btn ml-auto px-3 py-1 bg-gray-200 rounded-md text-xs text-gray-700 z-20">{{ __('messages.browse') }}</button>
                    </div>
                    <div class="w-20 h-20 border rounded-md bg-gray-100 flex items-center justify-center overflow-hidden">
                        <img id="imagePreview" class="w-full h-full object-cover hidden">
                        <span id="noImageText" class="text-xs text-gray-400">{{ __('messages.no_image') }}</span>
                    </div>
                </div>
            </div>
            <!-- Buttons -->
            <div class="flex justify-end gap-4 mt-8">
                <button type="button" onclick="toggleForm('cancel')"
                        class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                    {{ __('messages.cancel') }}
                </button>
                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow hover:bg-blue-700">
                    {{ __('messages.submit') }}
                </button>
            </div>
        </form>
    </div>
    <!-- Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="comboTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="comboDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function() {
    const config = {
        tableUrl: '{{ route("admin.combo-offers.table") }}',
        saveUrl: '{{ route("admin.combo-offers.save") }}',
        editUrl: '{{ route("admin.combo-offers.edit") }}',
        deleteUrl: '{{ route("admin.combo-offers.delete") }}',
        subcatUrl: '{{ route("admin.combo.subcategories") }}',
        productsUrl: '{{ route("admin.combo.products.filtered") }}',
        productVariantsUrl: '{{ route("admin.combo.product.variants") }}',
        variantSizesUrl: '{{ route("admin.combo.variant.sizes") }}'
    };

    // DataTable
    const table = $('#comboDataTable').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        ajax: { url: config.tableUrl, type: 'POST', headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } },
        language: { emptyTable: "{{ __('messages.no_data_available') }}", search: "", searchPlaceholder: "{{ __('messages.search') }}" },
        columns: [
            { title: '#', data: 'DT_RowIndex', orderable: false, searchable: false },
            { title: '{{ __("messages.combo_name_en") }}', data: 'combo_name' },
            { title: '{{ __("messages.products") }}', data: 'products_count', className: 'text-center' },
            { title: '{{ __("messages.original_price") }}', data: 'original_total_price', className: 'text-center' },
            { title: '{{ __("messages.combo_price") }}', data: 'combo_price', className: 'text-center' },
            { title: '{{ __("messages.discount") }}', data: 'discount_percentage', className: 'text-center' },
            { title: '{{ __("messages.status") }}', data: 'status', className: 'text-center' },
            { title: '{{ __("messages.action") }}', data: 'action', orderable: false, searchable: false }
        ],
        rawColumns: ['image', 'status', 'action'],
        drawCallback: setupActionButtons
    });

    // Category → Subcategory
    $('#filter_category').on('change', function() {
        const catId = $(this).val();
        $('#filter_subcategory').empty().append('<option value="">{{ __('messages.all_subcategories') }}</option>');
        $('#productSelect').val(null).trigger('change');

        if (catId) {
            $.getJSON(config.subcatUrl, { category_id: catId }, function(data) {
                data.forEach(sub => {
                    $('#filter_subcategory').append(`<option value="${sub.id}">${sub.name}</option>`);
                });
            });
        }
    });

    // Subcategory change → refresh product select
    $('#filter_subcategory').on('change', function() {
        $('#productSelect').val(null).trigger('change');
    });

    // Product Select2 with filters
    $('#productSelect').select2({
        placeholder: "{{ __('messages.search_products') }}",
        allowClear: true,
        multiple: true,
        ajax: {
            url: config.productsUrl,
            dataType: 'json',
            delay: 300,
            data: params => ({
                search: params.term,
                category_id: $('#filter_category').val(),
                subcategory_id: $('#filter_subcategory').val()
            }),
            processResults: data => ({ results: data.products.map(p => ({ id: p.id, text: p.name })) }),
            cache: true
        }
    });

    // Add selected product with variant → size → quantity selection
    $('#productSelect').on('select2:select', function(e) {
        const p = e.params.data;
        const uniqueId = Date.now() + '_' + p.id;
        
        // Fetch available variants (colors) for this product
        $.getJSON(config.productVariantsUrl, { product_id: p.id }, function(data) {
            if (data.variants && data.variants.length > 0) {
                let variantOptions = data.variants.map(v => 
                    `<option value="${v.variant_id}" data-color-code="${v.color_code}">${v.color_name}</option>`
                ).join('');
                
                const html = `
                    <div class="p-4 bg-gray-50 rounded border" data-product-id="${p.id}" data-unique-id="${uniqueId}">
                        <div class="flex items-start justify-between mb-3">
                            <span class="font-medium text-gray-800">${p.text}</span>
                            <button type="button" class="text-red-600 hover:text-red-800 remove-product text-xl leading-none">✕</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <!-- Variant Selection -->
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Color/Variant <span class="text-red-500">*</span></label>
                                <select name="combo_products[${uniqueId}][variant_id]" class="variant-select w-full px-2 py-2 border rounded text-sm" required>
                                    <option value="">Select Color</option>
                                    ${variantOptions}
                                </select>
                            </div>
                            <!-- Size Selection -->
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Size <span class="text-red-500">*</span></label>
                                <select name="combo_products[${uniqueId}][size_id]" class="size-select w-full px-2 py-2 border rounded text-sm bg-gray-100" required disabled>
                                    <option value="">Select Variant First</option>
                                </select>
                            </div>
                            <!-- Quantity -->
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Quantity <span class="text-red-500">*</span></label>
                                <input type="number" name="combo_products[${uniqueId}][quantity]" value="1" min="1" required
                                       class="qty-input w-full px-2 py-2 border rounded text-sm bg-gray-100" disabled>
                            </div>
                            <!-- Color Preview -->
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">Preview</label>
                                <div class="color-preview w-full h-[38px] border rounded flex items-center justify-center text-xs text-gray-400">
                                    Select color
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="combo_products[${uniqueId}][product_id]" value="${p.id}">
                    </div>`;
                $('#selectedProducts').append(html);
            } else {
                toastr.error('No color variants available for this product');
            }
        }).fail(function() {
            toastr.error('Failed to fetch product variants');
        });
        
        $(this).val(null).trigger('change');
    });

    // When variant is selected, load sizes for that variant
    $(document).on('change', '.variant-select', function() {
        const variantId = $(this).val();
        const colorCode = $(this).find('option:selected').data('color-code');
        const colorName = $(this).find('option:selected').text();
        const container = $(this).closest('[data-unique-id]');
        const sizeSelect = container.find('.size-select');
        const qtyInput = container.find('.qty-input');
        const colorPreview = container.find('.color-preview');
        
        // Update color preview
        if (variantId && colorCode) {
            colorPreview.css('background-color', colorCode)
                .text('')
                .attr('title', colorName);
        } else {
            colorPreview.css('background-color', 'transparent')
                .text('Select color')
                .attr('title', '');
        }
        
        // Reset size and quantity
        sizeSelect.html('<option value="">Loading...</option>').prop('disabled', true);
        qtyInput.val(1).prop('disabled', true);
        
        if (variantId) {
            // Fetch sizes for this specific variant
            $.getJSON(config.variantSizesUrl, { variant_id: variantId }, function(data) {
                if (data.sizes && data.sizes.length > 0) {
                    let sizeOptions = '<option value="">Select Size</option>';
                    sizeOptions += data.sizes.map(s => 
                        `<option value="${s.size_id}" data-stock="${s.current_quantity}">${s.size_name} (Stock: ${s.current_quantity})</option>`
                    ).join('');
                    
                    sizeSelect.html(sizeOptions).prop('disabled', false).removeClass('bg-gray-100');
                } else {
                    sizeSelect.html('<option value="">No sizes available</option>');
                    toastr.warning('No sizes available for this variant');
                }
            }).fail(function() {
                sizeSelect.html('<option value="">Error loading sizes</option>');
                toastr.error('Failed to fetch sizes');
            });
        } else {
            sizeSelect.html('<option value="">Select Variant First</option>').prop('disabled', true);
        }
    });

    // When size is selected, enable quantity and set max
    $(document).on('change', '.size-select', function() {
        const stock = parseInt($(this).find('option:selected').data('stock')) || 0;
        const qtyInput = $(this).closest('[data-unique-id]').find('.qty-input');
        
        if ($(this).val()) {
            qtyInput.prop('disabled', false)
                .removeClass('bg-gray-100')
                .attr('max', stock);
            if (parseInt(qtyInput.val()) > stock) {
                qtyInput.val(stock);
                toastr.warning(`Quantity adjusted to available stock: ${stock}`);
            }
        } else {
            qtyInput.prop('disabled', true).addClass('bg-gray-100');
        }
    });

    // Validate quantity on input
    $(document).on('input', '.qty-input', function() {
        const sizeSelect = $(this).closest('[data-unique-id]').find('.size-select');
        const stock = parseInt(sizeSelect.find('option:selected').data('stock')) || 999;
        const value = parseInt($(this).val()) || 1;
        
        if (value > stock) {
            $(this).val(stock);
            toastr.warning(`Maximum available quantity is ${stock}`);
        } else if (value < 1) {
            $(this).val(1);
        }
    });

    // Remove product
    $(document).on('click', '.remove-product', function() {
        $(this).closest('[data-unique-id]').remove();
    });

    // Image handling
    $('.browse-btn').on('click', () => $('#combo_image').click());
    $('#combo_image').on('change', function() {
        const file = this.files[0];
        if (file) {
            $('#fileNameDisplay').text(file.name);
            const reader = new FileReader();
            reader.onload = e => {
                $('#imagePreview').attr('src', e.target.result).removeClass('hidden');
                $('#noImageText').addClass('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    // Form submit
    $('#comboOfferForm').on('submit', function(e) {
        e.preventDefault();
        
        // Validation
        if ($('#selectedProducts [data-unique-id]').length < 2) {
            toastr.error('{{ __('messages.at_least_two_products') }}');
            return;
        }
        
        // Check if all products have variant, size, and quantity selected
        let allComplete = true;
        let errorMsg = '';
        
        $('#selectedProducts [data-unique-id]').each(function() {
            const variantVal = $(this).find('.variant-select').val();
            const sizeVal = $(this).find('.size-select').val();
            const qtyVal = $(this).find('.qty-input').val();
            
            if (!variantVal) {
                allComplete = false;
                errorMsg = 'Please select color/variant for all products';
                return false;
            }
            if (!sizeVal) {
                allComplete = false;
                errorMsg = 'Please select size for all products';
                return false;
            }
            if (!qtyVal || qtyVal < 1) {
                allComplete = false;
                errorMsg = 'Please enter valid quantity for all products';
                return false;
            }
        });
        
        if (!allComplete) {
            toastr.error(errorMsg);
            return;
        }
        
        const submitBtn = $(this).find('button[type="submit"]');
        const origText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.processing") }}');
        
        const fd = new FormData(this);
        
        $.ajax({
            url: config.saveUrl,
            method: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            success: res => {
                if (res.success) {
                    toastr.success(res.message);
                    toggleForm('cancel');
                    table.ajax.reload();
                } else {
                    toastr.error(res.message || '{{ __("messages.error_occurred") }}');
                }
            },
            error: xhr => {
                let msg = '{{ __("messages.something_went_wrong") }}';
                if (xhr.responseJSON?.errors) {
                    msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                toastr.error(msg);
            },
            complete: () => submitBtn.prop('disabled', false).text(origText)
        });
    });

    // Toggle form
    window.toggleForm = function(action) {
        $('#comboForm')[action === 'add' ? 'removeClass' : 'addClass']('hidden');
        $('#comboTable')[action === 'add' ? 'addClass' : 'removeClass']('hidden');
        $('#toggleBtn')[action === 'add' ? 'hide' : 'show']();
        if (action === 'cancel') clearForm();
    };

    function clearForm() {
        $('#comboOfferForm')[0].reset();
        $('#combo_id').val('');
        $('#selectedProducts').empty();
        $('#productSelect').val(null).trigger('change');
        $('#filter_category, #filter_subcategory').val('').trigger('change');
        $('#imagePreview').addClass('hidden');
        $('#noImageText').removeClass('hidden');
        $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
    }

    // Edit
    window.editComboOffer = function(id) {
        $.post(config.editUrl, { id: id, _token: $('meta[name="csrf-token"]').attr('content') })
            .done(res => {
                if (!res.success) {
                    toastr.error(res.message);
                    return;
                }
                const d = res.data;
                
                // Fill basic combo fields
                $('#combo_id').val(d.id);
                $('#combo_name_en').val(d.combo_name_en);
                $('#combo_name_ar').val(d.combo_name_ar);
                $('#description_en').val(d.description_en);
                $('#description_ar').val(d.description_ar);
                $('#original_total_price').val(d.original_total_price);
                $('#combo_price').val(d.combo_price);
                $('#valid_from').val(d.valid_from);
                $('#valid_to').val(d.valid_to);
                
                // Handle image preview
                if (d.image) {
                    const imageUrl = '/images/combos/' + d.image;
                    $('#imagePreview').attr('src', imageUrl).removeClass('hidden');
                    $('#noImageText').addClass('hidden');
                    $('#fileNameDisplay').text(d.image);
                } else {
                    $('#imagePreview').addClass('hidden');
                    $('#noImageText').removeClass('hidden');
                    $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
                }
                
                // Clear selected products first
                console.log("=== EDIT COMBO STARTED ===");
                console.log("Combo ID:", id);
                $('#selectedProducts').empty();
                
                // Load products with proper async handling
                if (d.products && d.products.length > 0) {
                    // Create promises array to track all async operations
                    const loadPromises = d.products.map((p, index) => {
                        return new Promise((resolve) => {
                            const uniqueId = 'edit_' + id + '_' + index;
                            const productName = p.product_name || 'Product ' + p.product_id;
                            
                            // Fetch variants for this product
                            $.getJSON(config.productVariantsUrl, { product_id: p.product_id })
                                .done(function(variantData) {
                                    let variantOptions = variantData.variants.map(v => 
                                        `<option value="${v.variant_id}" ${v.variant_id == p.variant_id ? 'selected' : ''} data-color-code="${v.color_code}">${v.color_name}</option>`
                                    ).join('');
                                    
                                    const selectedVariant = variantData.variants.find(v => v.variant_id == p.variant_id);
                                    const colorCode = selectedVariant ? selectedVariant.color_code : '';
                                    const colorName = selectedVariant ? selectedVariant.color_name : p.color_name;
                                    
                                    const html = `
                                        <div class="p-4 bg-gray-50 rounded border" data-product-id="${p.product_id}" data-unique-id="${uniqueId}">
                                            <div class="flex items-start justify-between mb-3">
                                                <span class="font-medium text-gray-800">${productName}</span>
                                                <button type="button" class="text-red-600 hover:text-red-800 remove-product text-xl leading-none">✕</button>
                                            </div>
                                            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                                <div>
                                                    <label class="block text-xs text-gray-600 mb-1">Color/Variant <span class="text-red-500">*</span></label>
                                                    <select name="combo_products[${uniqueId}][variant_id]" class="variant-select w-full px-2 py-2 border rounded text-sm" required>
                                                        <option value="">Select Color</option>
                                                        ${variantOptions}
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-600 mb-1">Size <span class="text-red-500">*</span></label>
                                                    <select name="combo_products[${uniqueId}][size_id]" class="size-select w-full px-2 py-2 border rounded text-sm" required>
                                                        <option value="">Loading...</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-600 mb-1">Quantity <span class="text-red-500">*</span></label>
                                                    <input type="number" name="combo_products[${uniqueId}][quantity]" value="${p.quantity}" min="1" required
                                                           class="qty-input w-full px-2 py-2 border rounded text-sm">
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-600 mb-1">Preview</label>
                                                    <div class="color-preview w-full h-[38px] border rounded" style="background-color: ${colorCode || '#ccc'}" title="${colorName || ''}"></div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="combo_products[${uniqueId}][product_id]" value="${p.product_id}">
                                        </div>`;
                                    
                                    $('#selectedProducts').append(html);
                                    
                                    // Load sizes for the selected variant
                                    if (p.variant_id) {
                                        $.getJSON(config.variantSizesUrl, { variant_id: p.variant_id })
                                            .done(function(sizeData) {
                                                const container = $(`[data-unique-id="${uniqueId}"]`);
                                                const sizeSelect = container.find('.size-select');
                                                
                                                let sizeOptions = '<option value="">Select Size</option>';
                                                sizeOptions += sizeData.sizes.map(s => 
                                                    `<option value="${s.size_id}" ${s.size_id == p.size_id ? 'selected' : ''} data-stock="${s.current_quantity}">${s.size_name} (Stock: ${s.current_quantity})</option>`
                                                ).join('');
                                                
                                                sizeSelect.html(sizeOptions);
                                                resolve();
                                            })
                                            .fail(() => {
                                                const container = $(`[data-unique-id="${uniqueId}"]`);
                                                container.find('.size-select').html('<option value="">Error loading sizes</option>');
                                                resolve();
                                            });
                                    } else {
                                        resolve();
                                    }
                                })
                                .fail(() => {
                                    resolve();
                                });
                        });
                    });
                    
                    // Wait for all products to load before showing the form
                    Promise.all(loadPromises).then(() => {
                        console.log('All products loaded successfully');
                    });
                }
                
                // Restore filters
                $('#filter_category').val('').trigger('change');
                $('#filter_subcategory').empty().append('<option value="">{{ __('messages.all_subcategories') }}</option>');
                if (res.filter_category) {
                    $('#filter_category').val(res.filter_category);
                    $.getJSON(config.subcatUrl, { category_id: res.filter_category }, function(data) {
                        $('#filter_subcategory').empty().append('<option value="">{{ __('messages.all_subcategories') }}</option>');
                        data.forEach(sub => {
                            $('#filter_subcategory').append(`<option value="${sub.id}">${sub.name}</option>`);
                        });
                        if (res.filter_subcategory) {
                            $('#filter_subcategory').val(res.filter_subcategory);
                        }
                    });
                }
                
                toggleForm('add');
            })
            .fail(() => {
                toastr.error('{{ __("messages.something_went_wrong") }}');
            });
    };

    // Delete
    window.deleteComboOffer = function(id) {
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_combo") }}',
            type: 'red',
            buttons: {
                confirm: { text: '{{ __("messages.delete") }}', btnClass: 'btn-red', action: () => {
                    $.post(config.deleteUrl, { id: id, _token: $('meta[name="csrf-token"]').attr('content') })
                        .done(res => res.success ? (toastr.success(res.message), table.ajax.reload()) : toastr.error(res.message));
                }},
                cancel: { text: '{{ __("messages.cancel") }}' }
            }
        });
    };

    // Append dropdown container
    $('body').append('<div id="dropdown-container" class="fixed z-50"></div>');

    $(document).on('click', function(event) {
        if(!$(event.target).closest('.action-btn, #dropdown-container').length) {
            $('#dropdown-container').html('');
        }
    });

    // Setup action buttons
    function setupActionButtons() {
        $(document).off('click', '.action-btn');
        $(document).on('click', '.action-btn', function(e) {
            e.stopPropagation();
            e.preventDefault();
            
            const id = $(this).attr('id').split('-').pop();
            const dropdown = $('#combo-actions-' + id);
            $('.action-dropdown').addClass('hidden');
            
            if (dropdown.hasClass('hidden')) {
                const btnPos = $(this).offset();
                const dropdownContent = dropdown.html();
                $('#dropdown-container').html('')
                    .append(`<div id="floating-actions-${id}" class="bg-white border border-gray-200 rounded shadow-lg min-w-[100px] py-1">${dropdownContent}</div>`)
                    .css({
                        position: 'absolute',
                        top: btnPos.top + $(this).outerHeight() + 8,
                        left: btnPos.left,
                        zIndex: 1000
                    })
                    .removeClass('hidden');
                
                // CRITICAL FIX: Remove onclick attribute and use jQuery handler only
                $(`#floating-actions-${id} a[onclick*="editComboOffer"]`)
                    .removeAttr('onclick')  
                    .off('click')     
                    .on('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        editComboOffer(id);
                        $('#dropdown-container').html('');
                    });
                    
                $(`#floating-actions-${id} a[onclick*="deleteComboOffer"]`)
                    .removeAttr('onclick')  
                    .off('click')           
                    .on('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        deleteComboOffer(id);
                        $('#dropdown-container').html('');
                    });
            } else {
                $('#dropdown-container').html('');
            }
        });
    }

    table.on('draw', setupActionButtons);
    setupActionButtons();
});
</script>
@endsection