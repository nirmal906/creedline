@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow mt-10">
    <h2 class="text-2xl font-semibold mb-6">Create New Module</h2>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif


    <form id="moduleForm">
        @csrf

        <!-- Module Name -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Module Name</label>
            <input type="text" id="name" name="name" placeholder="Enter module name"
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- Table Name -->
        <div class="mb-4">
            <label for="table_name" class="block text-sm font-medium text-gray-700 mb-1">Controller Name</label>
            <input type="text" id="table_name" name="table_name" placeholder="Enter table name"
            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- Route Name -->
        <div class="mb-4">
            <label for="route_name" class="block text-sm font-medium text-gray-700 mb-1">Route Name</label>
            <input type="text" id="route_name" name="route_name" placeholder="e.g., admin.products"
            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- SVG Icon -->
        <div class="mb-6">
            <label for="svg" class="block text-sm font-semibold text-gray-700 mb-2">SVG Icon</label>
            <textarea name="svg" id="svg" rows="5" placeholder='<svg xmlns="..." class="..." ...>...</svg>'
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            ></textarea>
        </div>

        <!-- Module For (Admin/Customer) -->
        <div class="mb-4">
            <label for="module_for" class="block text-sm font-medium text-gray-700 mb-1">Module For</label>
            <select id="module_for" name="module_for"
            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="1">Admin</option>
                <option value="2">Customer</option>
            </select>
        </div>

        <!-- Dynamic Fields -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Fields</label>
            <div id="fields-container" class="space-y-4">
                <div class="flex items-center space-x-4 field-row">
                    <input type="text" name="fields[0][name]" placeholder="Field Name"
                    class="flex-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <select name="fields[0][type]"
                    class="flex-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="string">String</option>
                        <option value="text">Text</option>
                        <option value="integer">Integer</option>
                        <option value="boolean">Boolean</option>
                        <option value="date">Date</option>
                        <option value="datetime">Datetime</option>
                        <option value="decimal">Decimal</option>
                    </select>
                    <button type="button" class="remove-field text-red-600 hover:text-red-800">
                        &times;
                    </button>
                </div>
            </div>
            <button type="button" id="add-field" class="mt-4 inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-sm font-medium rounded">
                Add Field
            </button>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
            Create Module
        </button>
    </form>
</div>

<!-- JavaScript for Dynamic Fields -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let fieldIndex = 1;

        document.getElementById('add-field').addEventListener('click', function () {
            const container = document.getElementById('fields-container');
            const newField = document.createElement('div');
            newField.classList.add('flex', 'items-center', 'space-x-4', 'field-row');
            newField.innerHTML = `
                <input type="text" name="fields[${fieldIndex}][name]" placeholder="Field Name"
                       class="flex-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <select name="fields[${fieldIndex}][type]"
                        class="flex-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="string">String</option>
                    <option value="text">Text</option>
                    <option value="integer">Integer</option>
                    <option value="boolean">Boolean</option>
                    <option value="date">Date</option>
                    <option value="datetime">Datetime</option>
                    <option value="decimal">Decimal</option>
                </select>
                <button type="button" class="remove-field text-red-600 hover:text-red-800">
                    &times;
                </button>
            `;
            container.appendChild(newField);
            fieldIndex++;
        });

        //  REMOVE FIELD
        document.getElementById('fields-container').addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('remove-field')) {
                e.target.closest('.field-row').remove();
            }
        });

        $('#moduleForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('modules.store') }}",
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('input[name="_token"]').val()
                },
                success: function (response) {
                    if (response.success) {
                        toastr.success('Module created successfully!');
                        $('#moduleForm')[0].reset();
                        $('#fields-container').html('');
                        fieldIndex = 1;
                        location.reload();
                    } else {
                        toastr.error(response.message || 'Something went wrong.');
                    }
                },
                error: function (xhr) {
                    const res = xhr.responseJSON;
                    if (res && res.errors) {
                        let messages = Object.values(res.errors).flat().join('<br>');
                        toastr.error(messages);
                    } else {
                        toastr.error('An error occurred while submitting the form.');
                    }
                }
            });
        });
    });
</script>
@endsection
