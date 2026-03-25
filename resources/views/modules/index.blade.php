@extends('admin.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Modules List</h2>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 text-left text-sm font-medium text-gray-700">
                <tr>
                    <th class="px-6 py-3">Module Name</th>
                    <th class="px-6 py-3">Table Name</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-900">
                @forelse($modules as $module)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $module->name }}</td>
                        <td class="px-6 py-4">{{ $module->table_name }}</td>
                        <td class="px-6 py-4">
                            <!-- Add action buttons like Edit, Delete here -->
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">No modules found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
