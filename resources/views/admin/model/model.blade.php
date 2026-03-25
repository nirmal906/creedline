@extends('admin.layouts.app')
@section('content')
<div class="container mx-auto px-4">
    <!-- Add Button -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Model Creation</h2>
        <button onclick="toggleForm('add')" id="toggleBtn" class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700 transition duration-200">
            +
        </button>
    </div>

    <!-- Add Model Form -->
    <div id="modelForm" class="hidden transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-6 border border-gray-200 mb-6">
        <form id="addModelForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="id" name="id">

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Product Dropdown -->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Product</label>
                    <select name="productId" id="productId" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Product</option>
                        @foreach($productData as $product)
                            <option value="{{ $product->id }}">{{ $product->products }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Size (Checkbox Multi-Select) -->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Available Sizes</label>
                    <div class="flex flex-wrap gap-3">
                        @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size)
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="size[]" value="{{ $size }}" class="form-checkbox text-blue-600">
                                <span class="ml-2 text-gray-700">{{ $size }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Actual Price -->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Actual Price</label>
                    <input type="number" name="actualPrice" id="actualPrice" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Price -->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Price</label>
                    <input type="number" name="price" id="price" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Discount -->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Discount (price)</label>
                    <input type="number" name="discount" id="discount" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" readonly>
                </div>

                <!-- Color -->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Color</label>
                    <input type="text" name="color" id="color" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Quantity</label>
                    <input type="number" name="quantity" id="quantity" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Rating -->
                <div>
                    <label class="block mb-2 font-medium text-gray-700">Rating</label>
                    <select name="rating" id="rating" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Rating</option>
                        <option value="1">⭐</option>
                        <option value="2">⭐⭐</option>
                        <option value="3">⭐⭐⭐</option>
                        <option value="4">⭐⭐⭐⭐</option>
                        <option value="5">⭐⭐⭐⭐⭐</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block mb-2 font-medium text-gray-700">Description</label>
                    <input type="text" name="description" id="description" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="mt-6 flex justify-end gap-4">
                <button type="button" onclick="toggleForm()" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition duration-200">
                    Submit
                </button>
            </div>
        </form>
    </div>

    <!-- Model Table -->
    <div id="modelTable" class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-x-auto">
        <table id="modelDataTable" class="min-w-full text-sm">
            <thead class="text-gray-600 bg-gray-100">
                <tr class="text-left text-gray-700 font-semibold">
                    <th class="text-left px-4 py-2">#</th>
                    <th class="text-left px-4 py-2">Product Name</th>
                    <th class="text-left px-4 py-2">Product</th>
                    <th class="text-left px-4 py-2">Model No</th>
                    <th class="text-left px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                <!-- DataTable fills this -->
            </tbody>
        </table>
    </div>
</div>

<!-- Scripts -->
<script>
    const config = {
        table   : '{{ route("admin.model.table") }}',
        save    : '{{ route("admin.model.save") }}',
        edit    : '{{ route("admin.model.edit") }}',
        delete  : '{{ route("admin.model.delete") }}',
    };

    $(document).ready(function() {

        const table = $('#modelDataTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: config.table,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            },
            columns: [
                { data: 'DT_RowIndex' , name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'productName' , name: 'productName' },
                { data: 'productImage', name: 'productImage', orderable: false, searchable: false },
                { data: 'modelNo'     , name: 'modelNo' },
                { data: 'action'      , name: 'action', orderable: false, searchable: false }
            ]
        });

        // Handle "three dots" action toggle
        $(document).on('click', '[id^="action-"]', function(e) {
            e.stopPropagation();
            const id = $(this).attr('id').split('-')[1];
            $('#actions-' + id).toggleClass('hidden');
        });

        // Hide action menus on click outside
        $(document).on('click', function(event) {
            if (!$(event.target).closest('[id^="action-"], [id^="actions-"]').length) {
                $('[id^="actions-"]').addClass('hidden');
            }
        });

        // Discount calculation
        $('#actualPrice, #price').on('input', function () {
            let actualPrice = parseFloat($('#actualPrice').val()) || 0;
            let price = parseFloat($('#price').val()) || 0;
            let discount = actualPrice - price;

            $('#discount').val(discount > 0 ? discount.toFixed(2) : 0);
        });

        // Submit form via AJAX
        $('#addModelForm').submit(function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: config.save,
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    console.log(res);
                    toastr.success('Model added successfully');
                    $('#addModelForm')[0].reset();
                    $('#imagePreview').addClass('hidden');
                    toggleForm();
                    table.ajax.reload();
                },
                error: function(err) {
                    toastr.error('Failed to add model');
                }
            });
        });
    });

    function toggleForm( add = null ) {
        if(add == 'add'){
            $('form').get(0).reset();
        }
        const form = document.getElementById('modelForm');
        const table = document.getElementById('modelTable');
        const toggleBtn = document.getElementById('toggleBtn');
        const isHidden = form.classList.contains('hidden');

        form.classList.toggle('hidden', !isHidden);
        table.classList.toggle('hidden', isHidden);
        toggleBtn.innerText = isHidden ? '-' : '+';
    }

    // EDIT
    function editItem(id) {
        $.ajax({
            url: config.edit,
            type: 'POST',
            data: { id: id },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    $('#id').val(data.id);
                    $('#description').val(data.description);
                    $('#productId').val(data.productId);
                    $('#quantity').val(data.quantity);
                    $('#color').val(data.color);
                    $('#rating').val(data.rating);
                    $('#actualPrice').val(data.actualPrice);
                    $('#price').val(data.price);
                    $('#discount').val(data.discount);

                    // Reset all checkboxes
                    $('input[name="size[]"]').prop('checked', false);
                    if (data.size) {
                        const selectedSizes = data.size.split(',');
                        $('input[name="size[]"]').each(function () {
                            $(this).prop('checked', selectedSizes.includes($(this).val()));
                        });
                    }
                    // Show the modal or form for editing
                    toggleForm();
                } else {
                    alert('Failed to retrieve model data.');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('An error occurred while fetching the model data.');
            }
        });
    }

    //  DELETE
    function deleteItem(id) {
        if (confirm('Are you sure you want to delete this model?')) {
            $.ajax({
                url: config.delete,
                type: 'POST',
                data: { id: id },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success('Model deleted successfully');
                        $('#modelDataTable').DataTable().ajax.reload();
                    } else {
                        toastr.error('Failed to delete model');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    toastr.error('An error occurred while deleting the model');
                }
            });
        }
    }
</script>
@endsection
