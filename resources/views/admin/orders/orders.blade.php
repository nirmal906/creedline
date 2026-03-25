@extends('admin.layouts.app')
@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
    #ordersTable_wrapper .dataTables_length,
    #ordersTable_wrapper .dataTables_filter,
    #ordersTable_wrapper .dataTables_info,
    #ordersTable_wrapper .dataTables_paginate {
        padding: 10px;
    }
    #ordersTable_wrapper .dataTables_filter input {
        margin-left: 0.5em;
        padding: 5px 10px;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.25rem 0.75rem;
        margin: 0 2px;
        border-radius: 0.375rem;
        border: 1px solid #d1d5db;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #3b82f6 !important;
        color: white !important;
        border-color: #3b82f6 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #e5e7eb !important;
        color: #1f2937 !important;
        border-color: #d1d5db !important;
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-2" @if(app()->getLocale() == 'ar') dir="rtl" @endif>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Header with stats -->
        <div class="px-6 py-4 bg-gradient-to-r to-indigo-50 border-b flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ __('messages.orders_management') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('messages.manage_orders') }}</p>
            </div>
            <div class="flex flex-wrap gap-4 mt-4 md:mt-0">
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-500">{{ __('messages.this_week_orders') }}</p>
                    <p class="text-xl font-bold text-blue-600">{{ $thisWeekOrders }}</p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-500">{{ __('messages.pending') }}</p>
                    <p class="text-xl font-bold text-amber-500">{{ $pendingOrders }}</p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-500">{{ __('messages.completed') }}</p>
                    <p class="text-xl font-bold text-green-600">{{ $completedOrders }}</p>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-gradient-to-r to-indigo-50 border-b rounded-lg shadow-sm">
            <div class="bg-white p-4 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <!-- Status -->
                    <div class="transition-all duration-200 rounded-lg p-3 border border-gray-100">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ __('messages.status') }}
                        </label>
                        <div class="relative">
                            <select class="form-select w-full py-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:outline-none bg-white pl-3 pr-10 appearance-none cursor-pointer" id="statusFilter" @if(app()->getLocale() == 'ar') dir="rtl" @endif>
                                <option value="">{{ __('messages.all_statuses') }}</option>
                                <option value="0">{{ __('messages.not_confirmed') }}</option>
                                <option value="1">{{ __('messages.confirmed') }}</option>
                                <option value="2">{{ __('messages.processing') }}</option>
                                <option value="3">{{ __('messages.shipped') }}</option>
                                <option value="4">{{ __('messages.delivered') }}</option>
                                <option value="5">{{ __('messages.return') }}</option>
                                <option value="6">{{ __('messages.refund') }}</option>
                                <option value="7">{{ __('messages.cancelled') }}</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Date From -->
                    <div class="transition-all duration-200 rounded-lg p-3 border border-gray-100">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ __('messages.date_range') }} (From)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input type="date" id="dateFrom" class="form-input pl-10 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:outline-none py-2">
                        </div>
                    </div>

                    <!-- Date To -->
                    <div class="transition-all duration-200 rounded-lg p-3 border border-gray-100">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ __('messages.date_range') }} (To)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input type="date" id="dateTo" class="form-input pl-10 w-full rounded-md border-gray-300 shadow-sm focus:outline-none py-2">
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 mt-6">
                    <button id="resetFiltersBtn" class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-md font-medium transition-all duration-200 hover:shadow flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        {{ __('messages.reset') }}
                    </button>

                    <div class="ml-auto flex gap-2">
                        <button id="exportCsvBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md font-medium transition-all duration-200 transform hover:-translate-y-1 hover:shadow-lg flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            {{ __('messages.export_csv') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto p-4">
            <table class="min-w-full bg-white text-sm display" id="ordersTable" style="width:100%">
                <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-4 py-3 text-center">{{ __('messages.order_number') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('messages.customer') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('messages.products_sku') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('messages.amount') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('messages.date') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('messages.status') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('messages.payment_status') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    var table = $('#ordersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.orders.table') }}",
            type: 'POST',
            data: function(d) {
                d._token = '{{ csrf_token() }}';
                d.status = $('#statusFilter').val();
                d.date_from = $('#dateFrom').val();
                d.date_to = $('#dateTo').val();
            },
            error: function(xhr, error, code) {
                console.error('DataTable Error:', error);
                console.error('Response:', xhr.responseText);
            }
        },
        columns: [
            { 
                data: 'order_number', 
                name: 'orders.order_number',   // ✅ real column
                orderable: true, 
                searchable: true,
                className: 'text-center align-middle'
            },
            { 
                data: 'customer_details', 
                name: 'customer_details',       // ✅ matches filterColumn() key in controller
                orderable: false,               // can't ORDER BY a CONCAT alias safely
                searchable: true,
                className: 'text-center align-middle'
            },
            { 
                data: 'products_sku', 
                name: 'products_sku',
                orderable: false, 
                searchable: false,
                className: 'text-center align-middle'
            },
            { 
                data: 'amount', 
                name: 'orders.final_amount',
                orderable: true, 
                searchable: false,
                className: 'text-center align-middle'
            },
            { 
                data: 'date', 
                name: 'orders.created_at',
                orderable: true, 
                searchable: false,
                className: 'text-center align-middle'
            },
            { 
                data: 'status', 
                name: 'orders.admin_order_sts',
                orderable: true, 
                searchable: false,
                className: 'text-center align-middle'
            },
            { 
                data: 'payment_status', 
                name: 'orders.payment_status',
                orderable: true, 
                searchable: false,
                className: 'text-center align-middle'
            },
            { 
                data: 'actions', 
                name: 'actions',
                orderable: false, 
                searchable: false,
                className: 'text-center align-middle'
            }
        ],
        order: [[4, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        responsive: true,
        scrollX: true,
        language: {
            processing: '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x text-blue-500"></i><p class="mt-2">Loading...</p></div>',
            search: 'Search:',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty: 'Showing 0 to 0 of 0 entries',
            infoFiltered: '(filtered from _MAX_ total entries)',
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            },
            emptyTable: 'No orders available',
            zeroRecords: 'No matching orders found'
        }
    });

    // Filter change handlers
    $('#statusFilter, #dateFrom, #dateTo').on('change', function() {
        table.ajax.reload();
    });

    // Reset filters
    $('#resetFiltersBtn').on('click', function() {
        $('#statusFilter').val('');
        $('#dateFrom').val('');
        $('#dateTo').val('');
        table.ajax.reload();
    });

    // Export CSV
    $('#exportCsvBtn').on('click', function() {
        var params = new URLSearchParams({
            status: $('#statusFilter').val(),
            date_from: $('#dateFrom').val(),
            date_to: $('#dateTo').val(),
            export: 'csv',
            _token: '{{ csrf_token() }}'
        });
        window.location.href = "{{ route('admin.orders.export') }}?" + params.toString();
    });
});
</script>
@endsection