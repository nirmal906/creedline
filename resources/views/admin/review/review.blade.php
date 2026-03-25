@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.reviews') }}</h1>
    </div>

    <!-- Reviews Table -->
    <div class="bg-white shadow border border-white rounded-lg">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="reviewsDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function(){
    // Set CSRF token for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    const config = {
        table: '{{ route("admin.reviews.table") }}',
        approve: '{{ route("admin.reviews.approve") }}',
        reject: '{{ route("admin.reviews.reject") }}',
    };

    const table = $('#reviewsDataTable').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        ajax: {
            url: config.table,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        },
        columns: [
            { title: '#', data: 'DT_RowIndex', orderable: false, searchable: false },
            { title: '{{ __("messages.product") }}', data: 'product_name' },
            { title: '{{ __("messages.user") }}', data: 'user_name' },
            { title: '{{ __("messages.rating") }}', data: 'rating' },
            { title: '{{ __("messages.title") }}', data: 'title' },
            { title: '{{ __("messages.review") }}', data: 'review_text' },
            { title: '{{ __("messages.images") }}', data: 'images' },
            { title: '{{ __("messages.status") }}', data: 'status' },
            { title: '{{ __("messages.date") }}', data: 'created_at' },
            { title: '{{ __("messages.action") }}', data: 'action', orderable: false, searchable: false }
        ],
        columnDefs: [{ className: 'text-center', targets: '_all' }]
    });

    // Approve
    $(document).on('click', '.approve-review', function(){
        let id = $(this).data('id');
        $.post(config.approve, { id: id }, function(res){
            if(res.success){
                toastr.success(res.message);
                table.ajax.reload();
            } else {
                toastr.error(res.message || 'Failed to approve review');
            }
        }).fail(function(){
            toastr.error('Request failed. Please try again.');
        });
    });

    // Reject
    $(document).on('click', '.reject-review', function(){
        let id = $(this).data('id');
        $.post(config.reject, { id: id }, function(res){
            if(res.success){
                toastr.success(res.message);
                table.ajax.reload();
            } else {
                toastr.error(res.message || 'Failed to reject review');
            }
        }).fail(function(){
            toastr.error('Request failed. Please try again.');
        });
    });
});
</script>
@endsection