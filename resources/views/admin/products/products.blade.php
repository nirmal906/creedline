@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.products') }}</h1>
        <nav class="flex items-center text-sm text-gray-500 whitespace-nowrap overflow-x-auto">
            <button onclick="toggleForm('add')" id="toggleBtn" class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-3 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200 w-full sm:w-auto">
            {{ __('messages.add_product') }}
            </button>
            <!-- <button onclick="toggleBulkUpload()" class="ml-2 bg-gradient-to-r from-gray-600 to-gray-800 text-white px-3 py-2 rounded-lg shadow hover:bg-gray-700 transition duration-200 w-full sm:w-auto">
            {{ __('messages.bulk_upload') }}
            </button> -->
        </nav>
    </div>
    
    <!-- Bulk Upload Modal -->
    <div id="bulkUploadModal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 overflow-y-auto overflow-x-hidden flex items-center justify-center bg-gray-800 bg-opacity-75 p-4">
        <div class="relative w-full max-w-4xl max-h-full">
            <div class="relative bg-white rounded-xl shadow-2xl">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800">{{ __('messages.bulk_upload_products') }}</h2>
                    <button type="button" onclick="toggleBulkUpload()" class="text-gray-500 hover:text-gray-700 transition duration-200" aria-label="Close">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-6">
                    <form id="bulkUploadForm" enctype="multipart/form-data">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-6 mb-3">
                            <div>
                                <label for="bulkUploadFile" class="block mb-2 text-base font-medium text-gray-800">{{ __('messages.upload_excel') }}</label>
                                <div class="relative">
                                    <input type="file" name="file" id="bulkUploadFile" accept=".xlsx,.xls" class="w-full bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" required>
                                    <a href="{{ asset('templates/products_sample.xlsx') }}" download class="absolute right-1 top-1/2 transform -translate-y-1/2 text-blue-600 hover:text-blue-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div>
                                <label for="bulkUploadImages" class="block mb-2 text-base font-medium text-gray-800">{{ __('messages.upload_images_zip') }}</label>
                                <input type="file" name="images" id="bulkUploadImages" accept=".zip" class="w-full bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" required>
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6 mb-3">
                            <div>
                                <label for="start_row" class="block mb-2 text-base font-medium text-gray-800">{{ __('messages.start_row') }}</label>
                                <input type="number" name="start_row" id="start_row" min="5" value="5" class="w-full bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" required>
                            </div>
                            <div>
                                <label for="end_row" class="block mb-2 text-base font-medium text-gray-800">{{ __('messages.end_row') }}</label>
                                <input type="number" name="end_row" id="end_row" min="5" class="w-full bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="{{ __('messages.leave_blank_for_last') }}">
                            </div>
                        </div>
                        <div id="notesSection" class="bg-amber-50 p-5 rounded-lg border border-amber-100 mb-6">
                            <h3 class="text-base font-medium text-gray-800 mb-3 flex items-center">
                                <svg class="h-5 w-5 mr-2 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ __('messages.note') }}
                            </h3>
                            <ul class="list-disc list-inside text-sm text-gray-700 space-y-2 ml-1">
                                <li>{{ __('messages.note_sizes_desc') }}</li>
                                <li>{{ __('messages.note_images_desc') }}</li>
                                <li>{{ __('messages.note_product_images_desc') }}</li>
                                <li>{{ __('messages.note_product_limit_desc') }}</li>
                            </ul>
                        </div>
                        <div id="bulkUploadFeedback" class="hidden mb-6">
                            <div id="errorTableContainer" class="hidden overflow-x-auto rounded-lg border border-red-200">
                                <table class="min-w-full bg-white">
                                    <thead class="bg-red-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">{{ __('messages.row') }}</th>
                                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">{{ __('messages.error') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody id="errorTableBody" class="divide-y divide-gray-200"></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="flex justify-end gap-4">
                            <button type="button" onclick="toggleBulkUpload()" class="px-6 py-3 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium transition duration-200 cancel-btn">{{ __('messages.cancel') }}</button>
                            <button type="submit" class="px-8 py-3 rounded-lg bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-medium shadow-lg hover:shadow-xl transition duration-200 flex items-center submit-btn">
                                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                {{ __('messages.upload') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add Product Form -->
    <div id="productForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-4 border border-gray-200 mb-6">
        <form id="addProductForm" enctype="multipart/form-data">
        @csrf
            <input type="hidden" id="product_id" name="id">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.product_name_en') }}</label>
                    <input type="text" name="products_en" id="products_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_product_name_en') }}" required>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.product_name_ar') }}</label>
                    <input type="text" name="products_ar" id="products_ar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_product_name_ar') }}" required dir="rtl">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_en') }}</label>
                    <textarea name="description_en" id="description_en" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_description_en') }}"></textarea>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.description_ar') }}</label>
                    <textarea name="description_ar" id="description_ar" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_description_ar') }}" dir="rtl"></textarea>
                </div>
            </div>
            <div class="grid md:grid-cols-5 gap-4 mt-4">
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.category') }}</label>
                    <select name="category" id="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" required>
                        <option value="">{{ __('messages.select_category_placeholder') }}</option>
                        @foreach($categoryData as $category)
                        <option value="{{ $category->id }}">{{ $category->category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.subcategory') }}</label>
                    <select name="subCategory" id="subCategory" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" required>
                        <option value="">{{ __('messages.select_subcategory_placeholder') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        {{ __('messages.sku') }} 
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                        name="sku" 
                        id="sku" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5] uppercase" 
                        placeholder="{{ __('messages.enter_sku') }}" 
                        pattern="[A-Z0-9\-]+"
                        title="{{ __('messages.sku_format_hint') }}"
                        maxlength="100"
                        required>
                    <p class="text-xs text-gray-500 mt-1">{{ __('messages.sku_format_example') }}</p>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.actual_price') }}</label>
                    <input type="number" name="actualPrice" id="actualPrice" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_actual_price') }}" required>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.price') }}</label>
                    <input type="number" name="price" id="price" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_price') }}" required>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.discount') }}</label>
                    <input type="number" name="discount" id="discount" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.calculated_discount') }}" readonly>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.ratings') }}</label>
                    <select name="ratings" id="ratings" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]">
                        <option value="">{{ __('messages.select_rating') }}</option>
                        <option value="1">⭐</option>
                        <option value="2">⭐⭐</option>
                        <option value="3">⭐⭐⭐</option>
                        <option value="4">⭐⭐⭐⭐</option>
                        <option value="5">⭐⭐⭐⭐⭐</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.weight') }} (kg)</label>
                    <input type="number" step="0.01" name="weight" id="weight" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_weight') }}">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.length') }} (cm)</label>
                    <input type="number" step="0.01" name="length" id="length" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_length') }}">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.breadth') }} (cm)</label>
                    <input type="number" step="0.01" name="breadth" id="breadth" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_breadth') }}">
                </div>   
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.height') }} (cm)</label>
                    <input type="number" step="0.01" name="height" id="height" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]" placeholder="{{ __('messages.enter_height') }}">
                </div>
            </div>
            
            <!-- Combined Color-Size Quantity Matrix -->
            <div class="py-5 border-t mt-4">
                <label class="block mb-4 text-sm font-semibold text-gray-800">{{ __('messages.color_size_inventory') }}</label>
                
                <div id="colorSizeMatrix" class="mb-4">
                    <p class="text-gray-500">{{ __('messages.select_subcategory_to_load_colors_sizes') }}</p>
                </div>
                
                <!-- Total Quantity Display -->
                <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">{{ __('messages.total_quantity') }}:</span>
                        <span id="totalQuantityDisplay" class="text-2xl font-bold text-blue-600">0</span>
                    </div>
                    <input type="hidden" name="quantity" id="quantity" value="0">
                    <p class="text-xs text-gray-600 mt-1">{{ __('messages.sum_of_all_color_size_combinations') }}</p>
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.product_image') }}</label>
                    <div class="flex items-center gap-4">
                        <div class="flex w-full">
                            <div class="mr-3 w-16 h-16 border rounded-md bg-gray-100 flex items-center justify-center overflow-hidden">
                                <img id="imagePreview" class="w-full h-full object-cover" src="" style="display: none;">
                                <span id="noImageText" class="text-xs text-gray-400">{{ __('messages.no_image') }}</span>
                            </div>
                            <div class="flex-grow bg-[#F5F5F5] border border-gray-300 rounded-lg px-3 py-2 flex items-center relative">
                                <span class="text-sm text-gray-500 overflow-hidden whitespace-nowrap text-ellipsis" id="fileNameDisplay">{{ __('messages.choose_file') }}</span>
                                <input type="file" name="image" id="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <button type="button" class="browse-btn ml-auto px-3 py-1 bg-gray-200 rounded-md text-xs text-gray-700 relative z-20">{{ __('messages.browse') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Multiple Product Images -->
            <div class="mt-4">
                <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('messages.product_images_multiple') }}</label>
                <div class="flex items-center gap-4">
                    <div class="flex w-full">
                        <div class="flex-grow bg-[#F5F5F5] border border-gray-300 rounded-lg px-3 py-2 flex items-center relative">
                            <span class="text-sm text-gray-500 overflow-hidden whitespace-nowrap text-ellipsis" id="multiFileNameDisplay">{{ __('messages.choose_files') }}</span>
                            <input type="file" name="product_images[]" id="product_images" accept="image/*" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <button type="button" class="browse-btn ml-auto px-3 py-1 bg-gray-200 rounded-md text-xs text-gray-700 relative z-20">{{ __('messages.browse') }}</button>
                        </div>
                    </div>
                </div>
                <div id="imagePreviewContainer" class="mt-2 flex gap-3 flex-wrap"></div>
            </div>
            
            <!-- Submit and Cancel Buttons -->
            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="event.preventDefault(); event.stopPropagation(); toggleForm('cancel');" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm">
                {{ __('messages.cancel') }}
                </button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow hover:bg-blue-700 transition duration-200 text-sm">
                {{ __('messages.submit') }}
                </button>
            </div>
        </form>
    </div>
    
    <!-- Product Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="productTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="productDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        table: '{{ route("admin.products.table") }}',
        save: '{{ route("admin.products.save") }}',
        edit: '{{ route("admin.products.edit") }}',
        delete: '{{ route("admin.products.delete") }}',
        subcategories: '{{ route("get.subcategory") }}',
        bulkUpload: '{{ route("admin.products.bulk-upload") }}',
        colorsSizes: '{{ route("admin.products.colors-sizes") }}',
        removeProductImage: '{{ route("admin.products.remove-product-image") }}',
        removeVariantImage: '{{ route("admin.products.remove-variant-image") }}'
    };

    // Initialize Flowbite modal
    const bulkUploadModal = new Modal(document.getElementById('bulkUploadModal'));

    window.toggleBulkUpload = function(){
        bulkUploadModal.toggle();
        $('#bulkUploadFeedback').addClass('hidden');
        $('#notesSection').removeClass('hidden');
        $('#errorTableContainer').addClass('hidden');
        $('#errorTableBody').empty();
        $('#bulkUploadForm')[0].reset();
        $('#start_row').val(5);
        $('#end_row').val('');
        $('.submit-btn').prop('disabled', false).html('<svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>{{ __("messages.upload") }}');
        $('.cancel-btn').prop('disabled', false);
        $('#bulkUploadFile, #bulkUploadImages, #start_row, #end_row').prop('disabled', false);
    };

    // Handle bulk upload form submission
    $('#bulkUploadForm').submit(function(e){
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = $(this).find('.submit-btn');
        const originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.processing") }}');
        $('.cancel-btn').prop('disabled', true);
        $('#bulkUploadFile, #bulkUploadImages, #start_row, #end_row').prop('disabled', true);
        
        $.ajax({
            url: config.bulkUpload,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message);
                    $('#notesSection').removeClass('hidden');
                    table.ajax.reload();
                    setTimeout(() => toggleBulkUpload(), 2000);
                }else{
                    toastr.error(res.message);
                    $('#notesSection').addClass('hidden');
                    $('#bulkUploadFeedback').removeClass('hidden');
                    if(res.errors && res.errors.length > 0){
                        $('#errorTableContainer').removeClass('hidden');
                        $('#errorTableBody').empty();
                        res.errors.forEach(error => {
                            const [row, message] = error.split(': ', 2);
                            $('#errorTableBody').append(`
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-600">${row}</td>
                                    <td class="px-4 py-2 text-sm text-gray-600">${message}</td>
                                </tr>
                            `);
                        });
                    }
                    $('#bulkUploadFile').val('');
                    $('#bulkUploadImages').val('');
                    $('.submit-btn').prop('disabled', false).html(originalText);
                    $('.cancel-btn').prop('disabled', false);
                    $('#bulkUploadFile, #bulkUploadImages, #start_row, #end_row').prop('disabled', false);
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_process_file") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
                $('#notesSection').addClass('hidden');
                $('#bulkUploadFeedback').removeClass('hidden');
                if(xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.length > 0){
                    $('#errorTableContainer').removeClass('hidden');
                    $('#errorTableBody').empty();
                    xhr.responseJSON.errors.forEach(error => {
                        const [row, message] = error.split(': ', 2);
                        $('#errorTableBody').append(`
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-600">${row}</td>
                                <td class="px-4 py-2 text-sm text-gray-600">${message}</td>
                            </tr>
                        `);
                    });
                }
                $('#bulkUploadFile').val('');
                $('.submit-btn').prop('disabled', false).html(originalText);
                $('.cancel-btn').prop('disabled', false);
                $('#bulkUploadFile, #bulkUploadImages, #start_row, #end_row').prop('disabled', false);
            }
        });
    });

    // Initialize DataTable
    const table = $('#productDataTable').DataTable({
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
            { title: '{{ __('messages.name') }}', data: 'products', name: 'products' },
            { title: '{{ __('messages.sku') }}', data: 'sku', name: 'sku' },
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

    // Load subcategories dynamically based on category
    $('#category').on('change', function(){
        const categoryId = $(this).val();
        loadSubCategories(categoryId);
        $('#subCategory').val('').trigger('change'); 
    });

    // Load colors and sizes dynamically based on subcategory
    $('#subCategory').on('change', function(){
        const subCategoryId = $(this).val();
        if(subCategoryId){
            loadColorsAndSizes(subCategoryId);
        } else {
            $('#colorSizeMatrix').html('<p class="text-gray-500">{{ __("messages.select_subcategory_to_load_colors_sizes") }}</p>');
            $('#totalQuantityDisplay').text('0');
            $('#quantity').val(0);
        }
    });

    // Function to load subcategories
    function loadSubCategories(categoryId) {
        $('#subCategory').html('<option value="">{{ __("messages.loading") }}</option>');
        if(!categoryId){
            $('#subCategory').html('<option value="">{{ __("messages.select_subcategory_placeholder") }}</option>');
            $('#colorSizeMatrix').html('<p class="text-gray-500">{{ __("messages.select_subcategory_to_load_colors_sizes") }}</p>');
            $('#quantity').val(0);
            return;
        }
        $.ajax({
            url: config.subcategories,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                category_id: categoryId
            },
            success: function(response){
                let options = '<option value="">{{ __("messages.select_subcategory_placeholder") }}</option>';
                response.forEach(function(subcategory){
                    options += `<option value="${subcategory.id}">${subcategory.subCategory}</option>`;
                });
                $('#subCategory').html(options);
            },
            error: function(){
                $('#subCategory').html('<option value="">{{ __("messages.failed_to_load") }}</option>');
            }
        });
    }

    // Function to load colors and sizes
    function loadColorsAndSizes(subCategoryId){
        $('#colorSizeMatrix').html('<p class="text-gray-500"><i class="fas fa-spinner fa-spin"></i> {{ __("messages.loading") }}</p>');
        
        $.ajax({
            url: config.colorsSizes,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                sub_category_id: subCategoryId
            },
            success: function(response){
                renderColorSizeMatrix(response.colors, response.sizes);
            },
            error: function(){
                $('#colorSizeMatrix').html('<p class="text-red-500">{{ __("messages.failed_to_load") }}</p>');
            }
        });
    }

    // Store for tracking images to remove
    let imagesToRemove        = [];
    let variantImagesToRemove = [];
    let existingProductImages = [];
    let existingVariantData   = {};
    function renderColorSizeMatrix(colors, sizes){
        if(colors.length === 0 || sizes.length === 0){
            $('#colorSizeMatrix').html('<div class="bg-yellow-50 border border-yellow-200 rounded p-4"><p class="text-yellow-700">{{ __("messages.no_colors_or_sizes_available") }}</p></div>');
            return;
        }
        let html = '<div class="overflow-x-auto border rounded-lg">';
        html += '<table class="min-w-full divide-y divide-gray-200">';
        // Header row
        html += '<thead class="bg-gradient-to-r from-blue-600 to-indigo-700">';
        html += '<tr>';
        html += '<th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">{{ __("messages.color") }}</th>';
        html += '<th class="px-4 py-3 text-center text-xs font-semibold text-white uppercase w-20">{{ __("messages.select") }}</th>';
        html += '<th class="px-4 py-3 text-center text-xs font-semibold text-white uppercase w-48">{{ __("messages.variant_sku") }}</th>';
        html += '<th class="px-4 py-3 text-center text-xs font-semibold text-white uppercase w-16">{{ __("messages.primary") }}</th>';
        html += '<th class="px-4 py-3 text-center text-xs font-semibold text-white uppercase w-48">{{ __("messages.images") }}</th>';
        sizes.forEach(size => {
            html += `<th class="px-4 py-3 text-center text-xs font-semibold text-white uppercase w-24">${size.size}</th>`;
        });
        html += '</tr></thead>';
        // Body rows
        html += '<tbody class="bg-white divide-y divide-gray-200">';
        colors.forEach((color, index) => {
            const rowBg = index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
            html += `<tr class="color-row ${rowBg} hover:bg-blue-50 transition" data-color-id="${color.id}">`;
            // Color name with swatch
            html += '<td class="px-4 py-3 whitespace-nowrap">';
            html += '<div class="flex items-center gap-2">';
            html += `<div class="w-8 h-8 rounded-full border-2 border-gray-300 shadow-sm" style="background-color: ${color.color_code}"></div>`;
            html += `<span class="font-medium text-gray-900">${color.color_name_en}</span>`;
            html += '</div></td>';
            // Select checkbox
            html += '<td class="px-4 py-3 text-center">';
            html += `<input type="checkbox" name="colors[]" value="${color.id}" 
                    id="color-${color.id}" 
                    class="color-checkbox w-5 h-5 text-blue-600 rounded focus:ring-2 focus:ring-blue-500">`;
            html += '</td>';
            // Variant SKU input
            html += '<td class="px-4 py-3">';
            html += `<input type="text" 
                    name="variant_skus[${color.id}]" 
                    id="variant-sku-${color.id}"
                    class="variant-sku-input w-full px-2 py-2 border border-gray-300 rounded-md text-center text-sm uppercase focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                    placeholder="SKU-${color.color_name_en.substring(0,3).toUpperCase()}"
                    pattern="[A-Z0-9\-]+"
                    maxlength="100"
                    disabled>`;
            html += '</td>';
            // Primary image radio button
            html += '<td class="px-4 py-3 text-center">';
            html += `<input type="radio" name="primary_variant_image" value="${color.id}" 
                    id="primary-${color.id}" 
                    class="primary-image-radio w-5 h-5 text-blue-600 focus:ring-2 focus:ring-blue-500"
                    disabled>`;
            html += '</td>';
            // Image upload with preview
            html += '<td class="px-4 py-3">';
            html += '<div class="flex flex-col gap-2">';
            html += `<input type="file" name="variant_images[${color.id}][]" 
                    accept="image/*" multiple 
                    class="variant-image-input text-xs w-full file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" 
                    data-color-id="${color.id}"
                    disabled>`;
            html += `<div id="variant-preview-${color.id}" class="flex gap-1 flex-wrap"></div>`;
            html += `<p class="text-xs text-gray-500">Max 4 images</p>`;
            html += '</div></td>';
            // Size quantity inputs
            sizes.forEach(size => {
                html += '<td class="px-4 py-3">';
                html += `<input type="number" 
                        name="color_size_qty[${color.id}][${size.id}]" 
                        min="0" value="0" 
                        class="w-full px-2 py-2 border border-gray-300 rounded-md text-center size-qty-input focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                        data-color="${color.id}" 
                        data-size="${size.id}" 
                        placeholder="0"
                        disabled>`;
                html += '</td>';
            });
            html += '</tr>';
        });
        html += '</tbody></table></div>';
        html += '<div class="mt-3 bg-amber-50 border border-amber-200 rounded-lg p-3">';
        html += '<p class="text-sm text-amber-800">';
        html += '<strong>{{ __("messages.note") }}:</strong> ';
        html += '{{ __("messages.check_color_enter_sku_quantities_upload_images") }}';
        html += '<br><strong>{{ __("messages.primary_image") }}:</strong> ';
        html += '{{ __("messages.select_which_color_image_shows_first") }}';
        html += '</p></div>';
        $('#colorSizeMatrix').html(html);
        bindColorSizeEvents();
    }

    function bindColorSizeEvents(){
        // Color checkbox change
        $('.color-checkbox').on('change', function(){
            const colorId   = $(this).val();
            const isChecked = $(this).is(':checked');
            const row       = $(this).closest('.color-row');
            // Enable/disable inputs
            row.find('.size-qty-input').prop('disabled', !isChecked);
            row.find('.variant-image-input').prop('disabled', !isChecked);
            row.find('.variant-sku-input').prop('disabled', !isChecked);
            row.find('.primary-image-radio').prop('disabled', !isChecked);
            // Visual feedback
            if(isChecked){
                row.addClass('ring-2 ring-blue-300');
                // If this is the first checked color, make it primary
                if($('.color-checkbox:checked').length === 1){
                    $(`#primary-${colorId}`).prop('checked', true);
                }
            }else{
                row.removeClass('ring-2 ring-blue-300');
                row.find('.size-qty-input').val(0);
                row.find('.variant-image-input').val('');
                row.find('.variant-sku-input').val('');
                $(`#variant-preview-${colorId}`).empty();
                // If unchecking the primary, select another
                if($(`#primary-${colorId}`).is(':checked')){
                    const firstChecked = $('.color-checkbox:checked').first().val();
                    if(firstChecked){
                        $(`#primary-${firstChecked}`).prop('checked', true);
                    }
                }
            }
            updateTotalQuantity();
        });
        
        // Variant SKU auto-uppercase
        $('.variant-sku-input').on('input', function(){
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9\-]/g, '');
        });
        
        // Quantity input change
        $('.size-qty-input').on('input', function(){
            updateTotalQuantity();
        });
        
        // Track existing images
        let existingProductImages = [];
        let existingVariantImages = {};
        // Variant image preview 
        $('.variant-image-input').on('change', function(){
            const colorId = $(this).data('color-id');
            const files = this.files;
            const previewContainer = $(`#variant-preview-${colorId}`);
            // Count existing images (not newly added)
            const existingCount = previewContainer.find('.variant-image-preview:not([data-new="true"])').length;
            const newCount = files.length;
            if(existingCount + newCount > 4){
                toastr.warning(`{{ __("messages.max_4_images_per_color") }}. Current: ${existingCount}, Trying to add: ${newCount}`);
                this.value = '';
                return;
            }
            // Add new image previews
            Array.from(files).forEach((file, index) => {
                if(file.type.startsWith('image/')){
                    const reader = new FileReader();
                    reader.onload = function(e){
                        const imageNumber = existingCount + index + 1;
                        const previewDiv = $(`
                            <div class="relative variant-image-preview" data-new="true" data-temp-id="${Date.now()}-${index}">
                                <img src="${e.target.result}" class="w-12 h-12 object-cover rounded border border-gray-300">
                                <span class="absolute -top-1 -right-1 bg-blue-600 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">${imageNumber}</span>
                                <button type="button" class="remove-temp-variant-image absolute -top-2 -left-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center hover:bg-red-600 transition">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        `);
                        previewContainer.append(previewDiv);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });

        // Remove temporary variant image (not yet uploaded)
        $(document).on('click', '.remove-temp-variant-image', function(){
            const $preview = $(this).closest('.variant-image-preview');
            const colorId = $preview.closest('.color-row').data('color-id');
            $preview.remove();
            // Clear the file input to allow re-selection
            $(`.variant-image-input[data-color-id="${colorId}"]`).val('');
            // Renumber remaining images
            renumberVariantImages(colorId);
        });
    }

    function renumberVariantImages(colorId){
        const previewContainer = $(`#variant-preview-${colorId}`);
        previewContainer.find('.variant-image-preview').each(function(index){
            $(this).find('span').text(index + 1);
        });
    }

    // Remove temporary product image (not yet uploaded)
    $(document).on('click', '.remove-temp-product-image', function(){
        $(this).closest('.product-image-preview').remove();
        $('#product_images').val('');
        renumberProductImages();
    });

    // Function to renumber product images
    function renumberProductImages(){
        $('#imagePreviewContainer').find('.product-image-preview').each(function(index){
            $(this).find('span').text(index + 1);
        });
    }

    function updateTotalQuantity(){
        let total = 0;
        $('.color-checkbox:checked').each(function(){
            const colorId = $(this).val();
            $(`.size-qty-input[data-color="${colorId}"]`).each(function(){
                const qty = parseInt($(this).val()) || 0;
                total += qty;
            });
        });
        
        $('#totalQuantityDisplay').text(total);
        $('#quantity').val(total);
    }

    // Browse button handlers
    $('.browse-btn').on('click', function(){
        $(this).closest('.flex').find('input[type="file"]').click();
    });

    // Discount calculation
    $('#actualPrice, #price').on('input', function(){
        let actualPrice = parseFloat($('#actualPrice').val()) || 0;
        let price = parseFloat($('#price').val()) || 0;
        let discount = actualPrice - price;
        $('#discount').val(discount > 0 ? discount.toFixed(2) : 0);
    });

    // Form submission
    $('#addProductForm').submit(function(e){
        e.preventDefault();
        
        // Validate at least one color is selected
        const selectedColors = $('.color-checkbox:checked');
        if (selectedColors.length === 0) {
            toastr.error('{{ __("messages.select_at_least_one_color") }}');
            return false;
        }
        
        // Validate variant SKUs for selected colors
        let missingVariantSKUs = [];
        selectedColors.each(function(){
            const colorId = $(this).val();
            const colorName = $(this).closest('.color-row').find('.font-medium').text();
            const variantSKU = $(`#variant-sku-${colorId}`).val();
            
            if(!variantSKU || variantSKU.trim() === ''){
                missingVariantSKUs.push(colorName);
            }
        });
        
        if(missingVariantSKUs.length > 0){
            toastr.error('{{ __("messages.variant_sku_required_for") }}: ' + missingVariantSKUs.join(', '));
            return false;
        }
        
        // Validate quantities for selected colors
        let hasQuantity = false;
        let hasImages = false;
        const isEditMode = $('#product_id').val() !== '';
        const missingQuantities = [];
        const missingImages = [];
        
        selectedColors.each(function(){
            const colorId = $(this).val();
            const colorName = $(this).closest('.color-row').find('.font-medium').text();
            
            // Check quantities
            let colorHasQuantity = false;
            $(`.size-qty-input[data-color="${colorId}"]`).each(function(){
                const qty = parseInt($(this).val()) || 0;
                if (qty > 0) {
                    colorHasQuantity = true;
                    hasQuantity = true;
                }
            });
            
            if (!colorHasQuantity) {
                missingQuantities.push(colorName);
            }
            
            // Check images (for new products or if no existing images)
            const existingImages = $(`#variant-preview-${colorId} .variant-image-preview[data-existing="true"]`).length;
            const newImages = $(`input[name="variant_images[${colorId}][]"]`)[0]?.files?.length || 0;
            
            if (!isEditMode) {
                // For new products, require images
                if (newImages === 0) {
                    missingImages.push(colorName);
                } else {
                    hasImages = true;
                }
            } else {
                // For edit mode, images are required only if none exist
                if (existingImages === 0 && newImages === 0) {
                    missingImages.push(colorName);
                } else {
                    hasImages = true;
                }
            }
        });
        
        // Show errors if validation fails
        if (!hasQuantity) {
            toastr.error('{{ __("messages.enter_quantities_for_selected_colors") }}');
            return false;
        }
        
        if (missingQuantities.length > 0) {
            toastr.error('{{ __("messages.missing_quantities_for") }}: ' + missingQuantities.join(', '));
            return false;
        }
        
        if (missingImages.length > 0) {
            toastr.error('{{ __("messages.missing_images_for") }}: ' + missingImages.join(', '));
            return false;
        }
        
        // Validate total quantity matches
        const totalQty = parseInt($('#quantity').val()) || 0;
        if (totalQty === 0) {
            toastr.error('{{ __("messages.total_quantity_must_be_greater_than_zero") }}');
            return false;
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
                    resetForm();
                    toggleForm('cancel');
                    table.ajax.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.error_occurred") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_product") }}';
                if(xhr.responseJSON && xhr.responseJSON.errors){
                    const errorObj = xhr.responseJSON.errors;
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

    // Reset form function
    function resetForm(){
        $('#addProductForm')[0].reset();
        $('#product_id').val('');
        $('#imagePreview').hide();
        $('#sku').val('');
        $('#noImageText').show();
        $('#imagePreviewContainer').empty();
        $('#fileNameDisplay').text('{{ __("messages.choose_file") }}');
        $('#multiFileNameDisplay').text('{{ __("messages.choose_files") }}');
        $('#category').val('');
        $('#subCategory').html('<option value="">{{ __("messages.select_subcategory_placeholder") }}</option>');
        $('#colorSizeMatrix').html('<p class="text-gray-500">{{ __("messages.select_subcategory_to_load_colors_sizes") }}</p>');
        $('#totalQuantityDisplay').text('0');
        $('#quantity').val(0);
        $('#weight, #length, #breadth, #height').val('');
    }

    // Toggle form visibility
    window.toggleForm = function(action){
        const form = document.getElementById('productForm');
        const table = document.getElementById('productTable');
        if(action === 'add'){
            $(form).removeClass('hidden');
            $(table).addClass('hidden');
            $("#toggleBtn").hide();
        }else{
            resetForm();
            $(form).addClass('hidden');
            $(table).removeClass('hidden');
            $("#toggleBtn").show();
        }
    };

    // Auto-convert SKU to uppercase as user types
    $('#sku').on('input', function(){
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9\-]/g, '');
    });

    // Edit product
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
                    $('#product_id').val(data.id);
                    $('#products_en').val(data.products_en);
                    $('#products_ar').val(data.products_ar);
                    $('#sku').val(data.sku); // Product SKU
                    $('#description_en').val(data.description_en);
                    $('#description_ar').val(data.description_ar);
                    $('#category').val(data.category).trigger('change');
                    
                    setTimeout(() => {
                        $('#subCategory').val(data.subCategory).trigger('change');
                        setTimeout(() => {
                            // Load color variants and quantities
                            if(data.variants && data.variants.length > 0){
                                data.variants.forEach(function(variant){
                                    $(`#color-${variant.color_id}`).prop('checked', true).trigger('change');
                                    
                                    // Set variant SKU
                                    $(`#variant-sku-${variant.color_id}`).val(variant.variant_sku);
                                    
                                    // Set primary image
                                    if(variant.is_primary_image == 1){
                                        $(`#primary-${variant.color_id}`).prop('checked', true);
                                    }
                                    
                                    // Show existing variant images
                                    const previewContainer = $(`#variant-preview-${variant.color_id}`);
                                    previewContainer.empty();
                                    // Add SKU display before images
                                    if(variant.variant_sku){
                                        previewContainer.append(`
                                            <div class="mb-2 text-xs bg-blue-50 border border-blue-200 rounded px-2 py-1">
                                                <span class="font-semibold text-blue-800">SKU:</span> 
                                                <span class="text-blue-600">${variant.variant_sku}</span>
                                            </div>
                                        `);
                                    }
                                    let imageIndex = 1;
                                    
                                    // Main variant image
                                    if(variant.variant_image){
                                        previewContainer.append(`
                                            <div class="relative variant-image-preview" data-existing="true">
                                                <img src="{{ asset('images/variants') }}/${variant.variant_image}" class="w-12 h-12 object-cover rounded border border-gray-300">
                                                <span class="absolute -top-1 -right-1 bg-green-600 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">${imageIndex}</span>
                                                <button type="button" class="remove-variant-image absolute -top-2 -left-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center hover:bg-red-600 transition" 
                                                        data-variant-id="${variant.id}" 
                                                        data-image="${variant.variant_image}"
                                                        data-is-main="1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        `);
                                        imageIndex++;
                                    }
                                    
                                    // Additional variant images
                                    if(variant.variant_images && variant.variant_images.length > 0){
                                        variant.variant_images.forEach(function(image){
                                            previewContainer.append(`
                                                <div class="relative variant-image-preview" data-existing="true">
                                                    <img src="{{ asset('images/variants') }}/${image}" class="w-12 h-12 object-cover rounded border border-gray-300">
                                                    <span class="absolute -top-1 -right-1 bg-green-600 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">${imageIndex}</span>
                                                    <button type="button" class="remove-variant-image absolute -top-2 -left-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center hover:bg-red-600 transition" 
                                                            data-variant-id="${variant.id}" 
                                                            data-image="${image}"
                                                            data-is-main="0">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            `);
                                            imageIndex++;
                                        });
                                    }
                                });
                            }
                            
                            // Load color-size quantities
                            if(data.color_size_quantities){
                                Object.keys(data.color_size_quantities).forEach(colorId => {
                                    Object.keys(data.color_size_quantities[colorId]).forEach(sizeId => {
                                        const qty = data.color_size_quantities[colorId][sizeId];
                                        $(`input[name="color_size_qty[${colorId}][${sizeId}]"]`).val(qty);
                                    });
                                });
                            }
                            
                            updateTotalQuantity();
                        }, 800);
                    }, 500);
                    
                    $('#actualPrice').val(data.actualPrice);
                    $('#price').val(data.price);
                    $('#discount').val(data.discount);
                    $('#quantity').val(data.quantity);
                    $('#ratings').val(data.ratings);
                    $('#weight').val(data.weight || '');
                    $('#length').val(data.length || '');
                    $('#breadth').val(data.breadth || '');
                    $('#height').val(data.height || '');
                    
                    // Main product image
                    if(data.image){
                        $('#imagePreview')
                            .attr('src', '{{ asset("images/products") }}/' + data.image)
                            .show();
                        $('#noImageText').hide();
                        $('#fileNameDisplay').text(data.image);
                    }
                    
                    // Multiple product images
                    const previewContainer = $('#imagePreviewContainer');
                    previewContainer.empty();
                    existingProductImages = []; // Reset
                    
                    if(data.product_images && data.product_images.length > 0){
                        existingProductImages = data.product_images;
                        $.each(data.product_images, function(index, image){
                            const imgDiv = $(`
                                <div class="relative product-image-preview" data-existing="true">
                                    <img src="{{ asset('images/product_images') }}/${image}" alt="Product Image ${index + 1}" class="w-20 h-20 object-cover rounded border-2 border-gray-300">
                                    <span class="absolute -bottom-1 -right-1 bg-green-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">${index + 1}</span>
                                    <button type="button" class="remove-existing-image absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition" data-image="${image}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            `);
                            previewContainer.append(imgDiv);
                        });
                        $('#multiFileNameDisplay').text(data.product_images.length + ' {{ __("messages.existing_files") }}');
                    }
                    
                    toggleForm('add');
                }else{
                    toastr.error('{{ __("messages.failed_to_retrieve_product") }}');
                }
            },
            error: function(xhr){
                toastr.error('{{ __("messages.something_went_wrong") }}');
            }
        });
    };

    // Delete product
    window.deleteItem = function(id){
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_product") }}',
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
                                    table.ajax.reload();
                                }else{
                                    toastr.error(response.message || '{{ __("messages.failed_to_delete_product") }}');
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

    // Update file name and preview for single image
    $('#image').on('change', function(){
        const fileName = this.files[0]?.name || '{{ __("messages.choose_file") }}';
        $('#fileNameDisplay').text(fileName);
        const preview = $('#imagePreview');
        const noImageText = $('#noImageText');
        if(this.files && this.files[0]){
            const reader = new FileReader();
            reader.onload = function(e){
                preview.attr('src', e.target.result).show();
                noImageText.hide();
            }
            reader.readAsDataURL(this.files[0]);
        }else{
            preview.hide();
            noImageText.show();
        }
    });

    // Update multiple images preview 
    $('#product_images').on('change', function(){
        const files = this.files;
        const previewContainer = $('#imagePreviewContainer');
        // Count existing images (not newly added)
        const existingCount = previewContainer.find('.product-image-preview:not([data-new="true"])').length;
        const newCount = files.length;
        if(existingCount + newCount > 4){
            toastr.warning(`{{ __("messages.max_4_images_allowed") }}. Current: ${existingCount}, Trying to add: ${newCount}`);
            this.value = '';
            return;
        }
        const fileNames = Array.from(files).map(file => file.name).join(', ');
        if(fileNames){
            $('#multiFileNameDisplay').text(fileNames);
        }
        if(files && files.length > 0){
            $.each(files, function(index, file){
                if(file && file.type.startsWith('image/')){
                    const reader = new FileReader();
                    reader.onload = function(e){
                        const imageNumber = existingCount + index + 1;
                        const imgDiv = $(`
                            <div class="relative product-image-preview" data-new="true" data-temp-id="${Date.now()}-${index}">
                                <img src="${e.target.result}" alt="Preview" class="w-20 h-20 object-cover rounded border-2 border-gray-300">
                                <span class="absolute -bottom-1 -right-1 bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">${imageNumber}</span>
                                <button type="button" class="remove-temp-product-image absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        `);
                        previewContainer.append(imgDiv);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });

    // Handle remove new product image (not yet uploaded)
    $(document).on('click', '.remove-new-image', function(){
        $(this).closest('.product-image-preview').remove();
        $('#product_images').val('');
    });

    // Handle remove existing product image
    $(document).on('click', '.remove-existing-image', function(){
        const imageName = $(this).data('image');
        const productId = $('#product_id').val();
        const $imageDiv = $(this).closest('.product-image-preview');
        $.confirm({
            title: '{{ __("messages.confirm") }}',
            content: '{{ __("messages.confirm_remove_image") }}',
            type: 'red',
            useBootstrap: false,
            buttons: {
                remove: {
                    text: '{{ __("messages.remove") }}',
                    btnClass: 'btn-red',
                    action: function(){
                        $.ajax({
                            url: config.removeProductImage,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                product_id: productId,
                                image_name: imageName
                            },
                            success: function(response){
                                if(response.success){
                                    toastr.success(response.message);
                                    $imageDiv.fadeOut(300, function(){ 
                                        $(this).remove(); 
                                        renumberProductImages();
                                    });
                                } else {
                                    toastr.error(response.message);
                                }
                            },
                            error: function(xhr){
                                toastr.error('{{ __("messages.failed_to_remove_image") }}');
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
    });

    // Handle remove existing variant image
    $(document).on('click', '.remove-variant-image', function(){
        const imageName = $(this).data('image');
        const variantId = $(this).data('variant-id');
        const isMain    = $(this).data('is-main');
        const colorId   = $(this).closest('.color-row').data('color-id');
        const $imageDiv = $(this).closest('.variant-image-preview');
        $.confirm({
            title: '{{ __("messages.confirm") }}',
            content: '{{ __("messages.confirm_remove_image") }}',
            type: 'red',
            useBootstrap: false,
            buttons: {
                remove: {
                    text: '{{ __("messages.remove") }}',
                    btnClass: 'btn-red',
                    action: function(){
                        $.ajax({
                            url: config.removeVariantImage,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                variant_id: variantId,
                                image_name: imageName,
                                is_main: isMain
                            },
                            success: function(response){
                                if(response.success){
                                    toastr.success(response.message);
                                    $imageDiv.fadeOut(300, function(){ 
                                        $(this).remove(); 
                                        renumberVariantImages(colorId);
                                    });
                                } else {
                                    toastr.error(response.message);
                                }
                            },
                            error: function(xhr){
                                toastr.error('{{ __("messages.failed_to_remove_image") }}');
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
    });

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
    
    // Add dropdown container
    $('body').append('<div id="dropdown-container" class="fixed z-50"></div>');
    
    // Hide dropdowns when clicking elsewhere
    $(document).on('click', function(event){
        if(!$(event.target).closest('.action-btn, #dropdown-container').length){
            $('#dropdown-container').html('');
        }
    });
});
</script>
@endsection