@extends('admin.layouts.app')

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
    #stockTable_wrapper .dataTables_length,
    #stockTable_wrapper .dataTables_filter,
    #stockTable_wrapper .dataTables_info,
    #stockTable_wrapper .dataTables_paginate {
        padding: 10px;
    }
    #stockTable_wrapper .dataTables_filter input {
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
    tr.out-of-stock { background-color: #fef2f2; }
    tr.out-of-stock:hover { background-color: #fee2e2 !important; }
    tr.low-stock { background-color: #fefce8; }
    tr.low-stock:hover { background-color: #fef9c3 !important; }
</style>
@endsection

@section('content')
<div class="container-fluid py-2" @if(app()->getLocale() == 'ar') dir="rtl" @endif>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">

        {{-- ── Header ─────────────────────────────────────────────────────── --}}
        <div class="px-6 py-4 bg-gradient-to-r to-indigo-50 border-b flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Stock Monitor</h2>
                <p class="text-gray-600 mt-1">Live inventory status across all products, colors &amp; sizes</p>
            </div>
            <div class="flex flex-wrap gap-4 mt-4 md:mt-0">
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-500">Total SKUs</p>
                    <p class="text-xl font-bold text-blue-600" id="cardTotalSkus">—</p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm border border-red-100 cursor-pointer hover:shadow-md transition"
                     onclick="setStatusFilter('out')">
                    <p class="text-xs text-red-500">Out of Stock</p>
                    <p class="text-xl font-bold text-red-600" id="cardOutStock">—</p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm border border-yellow-100 cursor-pointer hover:shadow-md transition"
                     onclick="setStatusFilter('low')">
                    <p class="text-xs text-yellow-600">Low Stock</p>
                    <p class="text-xl font-bold text-yellow-600" id="cardLowStock">—</p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm border border-green-100 cursor-pointer hover:shadow-md transition"
                     onclick="setStatusFilter('ok')">
                    <p class="text-xs text-green-600">In Stock</p>
                    <p class="text-xl font-bold text-green-600" id="cardInStock">—</p>
                </div>
            </div>
        </div>

        {{-- ── Filters ─────────────────────────────────────────────────────── --}}
        <div class="bg-gradient-to-r to-indigo-50 border-b rounded-lg shadow-sm">
            <div class="bg-white p-4 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

                    {{-- Category --}}
                    <div class="transition-all duration-200 rounded-lg p-3 border border-gray-100">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            Category
                        </label>
                        <div class="relative">
                            <select id="categoryFilter"
                                class="form-select w-full py-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:outline-none bg-white pl-3 pr-10 appearance-none cursor-pointer">
                                <option value="">All Categories</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="transition-all duration-200 rounded-lg p-3 border border-gray-100">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Status
                        </label>
                        <div class="relative">
                            <select id="statusFilter"
                                class="form-select w-full py-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:outline-none bg-white pl-3 pr-10 appearance-none cursor-pointer">
                                <option value="all">All Status</option>
                                <option value="out">Out of Stock</option>
                                <option value="low">Low Stock</option>
                                <option value="ok">In Stock</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Low Stock Threshold --}}
                    <div class="transition-all duration-200 rounded-lg p-3 border border-gray-100">
                        <label class="block text-sm font-medium text-gray-700 mb-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                            Low Stock ≤ <span id="thresholdDisplay" class="font-bold text-blue-600 ml-1">5</span>
                        </label>
                        <input type="range" id="thresholdSlider" min="1" max="20" value="5"
                            class="w-full accent-blue-600">
                    </div>

                    {{-- Export --}}
                    <div class="transition-all duration-200 rounded-lg p-3 border border-gray-100 flex items-end">
                        <button id="exportCsvBtn"
                            class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md font-medium transition-all duration-200 hover:shadow-lg flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Export CSV
                        </button>
                    </div>
                </div>

                {{-- Reset button row --}}
                <div class="flex flex-wrap items-center gap-3 mt-4">
                    <button id="resetFiltersBtn"
                        class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-md font-medium transition-all duration-200 hover:shadow flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Reset
                    </button>
                    <span class="text-xs text-gray-400 ml-auto" id="lastUpdated"></span>
                </div>
            </div>
        </div>

        {{-- ── Table ───────────────────────────────────────────────────────── --}}
        <div class="overflow-x-auto p-4">
            <table class="min-w-full bg-white text-sm display" id="stockTable" style="width:100%">
                <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-4 py-3 text-center">#</th>
                        <th class="px-4 py-3 text-center">Product</th>
                        <th class="px-4 py-3 text-center">SKU</th>
                        <th class="px-4 py-3 text-center">Color</th>
                        <th class="px-4 py-3 text-center">Size</th>
                        <th class="px-4 py-3 text-center text-white">Initial</th>
                        <th class="px-4 py-3 text-center text-white">Sold</th>
                        <th class="px-4 py-3 text-center text-white">Reserved</th>
                        <th class="px-4 py-3 text-center">Available</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Fill %</th>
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
$(document).ready(function () {

    // ── Load categories into dropdown ─────────────────────────────────────────
    $.get('{{ route("admin.stock-monitor.categories") }}', function (res) {
        let opts = '<option value="">All Categories</option>';
        res.forEach(c => opts += `<option value="${c.id}">${c.name}</option>`);
        $('#categoryFilter').html(opts);
    });

    // ── Threshold slider live label ───────────────────────────────────────────
    $('#thresholdSlider').on('input', function () {
        $('#thresholdDisplay').text(this.value);
    });

    // ── Init DataTable (server-side via Yajra) ────────────────────────────────
    var table = $('#stockTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("admin.stock-monitor.data") }}',
            type: 'POST',
            data: function (d) {
                d._token      = '{{ csrf_token() }}';
                d.threshold   = $('#thresholdSlider').val();
                d.filter      = $('#statusFilter').val();
                d.category_id = $('#categoryFilter').val();
            },
            dataSrc: function (json) {
                // Piggy-back summary card data from the same response
                if (json.summary) {
                    $('#cardTotalSkus').text(json.summary.total_skus  || 0);
                    $('#cardOutStock').text(json.summary.out_of_stock  || 0);
                    $('#cardLowStock').text(json.summary.low_stock     || 0);
                    $('#cardInStock').text(json.summary.in_stock       || 0);
                }
                return json.data;
            },
            error: function (xhr) {
                console.error('Stock DataTable error:', xhr.responseText);
            }
        },
        columns: [
            {
                // Row number (not from server, calculated client-side)
                data: null,
                name: 'row_number',
                orderable: false,
                searchable: false,
                className: 'text-center align-middle text-gray-400 text-xs',
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: 'product_name',
                name: 'p.products_en',
                orderable: true,
                searchable: true,
                className: 'text-center align-middle',
                render: function (data, type, row) {
                    const img = row.variant_image
                        ? `<img src="/images/variants/${row.variant_image}" class="w-9 h-9 rounded object-cover border border-gray-200">`
                        : row.product_image
                            ? `<img src="/images/products/${row.product_image}" class="w-9 h-9 rounded object-cover border border-gray-200">`
                            : `<div class="w-9 h-9 rounded bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-400 text-xs">N/A</div>`;
                    return `<div class="flex items-center gap-2 min-w-[160px]">
                                ${img}
                                <div class="text-left">
                                    <div class="font-medium text-gray-800 text-sm leading-tight max-w-[180px] truncate" title="${data}">${data}</div>
                                    <div class="text-xs text-gray-400 mt-0.5">${row.category_name || ''}</div>
                                </div>
                            </div>`;
                }
            },
            {
                data: 'product_sku',
                name: 'p.sku',
                orderable: true,
                searchable: true,
                className: 'text-center align-middle',
                render: function (data, type, row) {
                    return `<div class="text-xs text-gray-500">${data || '—'}</div>
                            ${row.variant_sku ? `<div class="text-xs text-blue-500 mt-0.5">${row.variant_sku}</div>` : ''}`;
                }
            },
            {
                data: 'color_name',
                name: 'c.color_name_en',
                orderable: true,
                searchable: true,
                className: 'text-center align-middle',
                render: function (data, type, row) {
                    return `<div class="flex items-center justify-center gap-1.5">
                                <span class="w-4 h-4 rounded-full border border-gray-300 inline-block flex-shrink-0"
                                      style="background-color:${row.color_code}"></span>
                                <span class="text-xs">${data}</span>
                            </div>`;
                }
            },
            {
                data: 'size_name',
                name: 's.size',
                orderable: true,
                searchable: false,
                className: 'text-center align-middle',
                render: function (data) {
                    return `<span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 text-xs font-medium">${data}</span>`;
                }
            },
            {
                data: 'stock_quantity',
                name: 'ps.stock_quantity',
                orderable: true,
                searchable: false,
                className: 'text-center align-middle font-medium text-gray-700'
            },
            {
                data: 'sold_quantity',
                name: 'sold_quantity',
                orderable: false,
                searchable: false,
                className: 'text-center align-middle text-gray-500'
            },
            {
                data: 'reserved_quantity',
                name: 'ps.reserved_quantity',
                orderable: true,
                searchable: false,
                className: 'text-center align-middle text-gray-500'
            },
            {
                data: 'current_quantity',
                name: 'ps.current_quantity',
                orderable: true,
                searchable: false,
                className: 'text-center align-middle',
                render: function (data, type, row) {
                    const cls = data == 0
                        ? 'text-red-600'
                        : row.status === 'low' ? 'text-yellow-600' : 'text-green-600';
                    return `<span class="text-lg font-bold ${cls}">${data}</span>`;
                }
            },
            {
                data: 'status_label',
                name: 'status_label',
                orderable: false,
                searchable: false,
                className: 'text-center align-middle',
                render: function (data, type, row) {
                    return `<span class="inline-block w-28 text-center px-3 py-1 rounded-full text-xs font-medium ${row.status_class}">${data}</span>`;
                }
            },
            {
                // Fill % bar — calculated from stock_quantity + current_quantity
                data: 'current_quantity',
                name: 'fill_pct',
                orderable: false,
                searchable: false,
                className: 'text-center align-middle',
                render: function (data, type, row) {
                    const pct = row.stock_quantity > 0
                        ? Math.round((data / row.stock_quantity) * 100)
                        : 0;
                    const bar = pct === 0 ? 'bg-red-400' : pct <= 30 ? 'bg-yellow-400' : 'bg-green-400';
                    return `<div class="flex items-center gap-2 min-w-[80px]">
                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="${bar} h-2 rounded-full" style="width:${pct}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 w-7">${pct}%</span>
                            </div>`;
                }
            }
        ],
        order: [[8, 'asc']],   // Available ASC — most critical first
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        responsive: true,
        scrollX: true,
        language: {
            processing: '<div class="text-center py-4 text-gray-500">Loading stock data…</div>',
            emptyTable: '<div class="py-10 text-gray-400 text-center">No stock records match your filters</div>',
            zeroRecords: 'No matching records found',
            search: 'Search:',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty: 'Showing 0 to 0 of 0 entries',
            infoFiltered: '(filtered from _MAX_ total entries)',
            paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' }
        },
        // Colour rows by stock status
        createdRow: function (row, data) {
            if (data.status === 'out') {
                $(row).addClass('out-of-stock');
            } else if (data.status === 'low') {
                $(row).addClass('low-stock');
            }
        },
        drawCallback: function () {
            $('#lastUpdated').text('Last updated: ' + new Date().toLocaleTimeString());
        }
    });

    // ── External filter triggers ──────────────────────────────────────────────
    $('#statusFilter, #categoryFilter').on('change', function () {
        table.ajax.reload();
    });

    // Threshold: update label live, reload on mouse release
    $('#thresholdSlider').on('change', function () {
        table.ajax.reload();
    });

    // ── Reset ─────────────────────────────────────────────────────────────────
    $('#resetFiltersBtn').on('click', function () {
        $('#categoryFilter').val('');
        $('#statusFilter').val('all');
        $('#thresholdSlider').val(5);
        $('#thresholdDisplay').text(5);
        table.search('').ajax.reload();
    });

    // ── Summary card quick-filter ─────────────────────────────────────────────
    window.setStatusFilter = function (val) {
        $('#statusFilter').val(val);
        table.ajax.reload();
    };

    // ── Export CSV (all rows matching current filters, all pages) ─────────────
    $('#exportCsvBtn').on('click', function () {
        const headers = ['Product', 'Product SKU', 'Variant SKU', 'Category', 'Color', 'Size', 'Initial Stock', 'Sold', 'Reserved', 'Available', 'Status'];
        const csvRows = [headers.join(',')];

        table.rows({ search: 'applied' }).data().each(function (row) {
            csvRows.push([
                `"${(row.product_name || '').replace(/"/g, '""')}"`,
                row.product_sku    || '',
                row.variant_sku    || '',
                row.category_name  || '',
                row.color_name     || '',
                row.size_name      || '',
                row.stock_quantity  || 0,
                row.sold_quantity   || 0,
                row.reserved_quantity || 0,
                row.current_quantity  || 0,
                row.status_label   || '',
            ].join(','));
        });

        const blob = new Blob([csvRows.join('\n')], { type: 'text/csv' });
        const url  = URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href     = url;
        a.download = 'stock_report_' + new Date().toISOString().slice(0, 10) + '.csv';
        a.click();
        URL.revokeObjectURL(url);
    });
});
</script>
@endsection