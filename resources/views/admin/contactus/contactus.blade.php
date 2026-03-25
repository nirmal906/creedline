@extends('admin.layouts.app')
@section('content')
<div class="container-fluid" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">{{ __('messages.contact_us') }}</h1>
    </div>
    <!-- Contact Us Table -->
    <div class="bg-white shadow border border-white rounded-lg" id="contactusTable">
        <div class="p-4">
            <div class="overflow-x-auto">
                <table id="contactusDataTable" class="min-w-full text-gray-600"></table>
            </div>
        </div>
    </div>
    <!-- Modal for Contact Details -->
    <div id="contactDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 max-w-lg w-full">
            <h2 class="text-xl font-bold mb-4 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">{{ __('messages.contact_details') }}</h2>
            <div class="space-y-4">
                <div>
                    <strong class="{{ app()->getLocale() === 'ar' ? 'float-right' : 'float-left' }} mr-2">{{ __('messages.full_name') }}:</strong>
                    <span id="modal-name"></span>
                </div>
                <div>
                    <strong class="{{ app()->getLocale() === 'ar' ? 'float-right' : 'float-left' }} mr-2">{{ __('messages.email_address') }}:</strong>
                    <span id="modal-email"></span>
                </div>
                <div>
                    <strong class="{{ app()->getLocale() === 'ar' ? 'float-right' : 'float-left' }} mr-2">{{ __('messages.phone_number') }}:</strong>
                    <span id="modal-phone"></span>
                </div>
                <div>
                    <strong class="{{ app()->getLocale() === 'ar' ? 'float-right' : 'float-left' }} mr-2">{{ __('messages.subject') }}:</strong>
                    <span id="modal-subject"></span>
                </div>
                <div>
                    <strong class="{{ app()->getLocale() === 'ar' ? 'float-right' : 'float-left' }} mr-2">{{ __('messages.message') }}:</strong>
                    <p id="modal-message" class="mt-1"></p>
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button id="closeModal" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">{{ __('messages.close') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    // Initialize DataTable
    const table = $('#contactusDataTable').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        language: {
            "emptyTable": "{{ __('messages.no_data_available') }}",
            "search": "",
            "searchPlaceholder": "{{ __('messages.search') }}"
        },
        ajax: {
            url: '{{ route("admin.contactus.table") }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        columns: [
            { title: '#', data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { title: '{{ __('messages.full_name') }}', data: 'name', name: 'name' },
            { title: '{{ __('messages.email_address') }}', data: 'email', name: 'email' },
            { title: '{{ __('messages.phone_number') }}', data: 'phone', name: 'phone' },
            { title: '{{ __('messages.subject') }}', data: 'subject', name: 'subject' },
            { title: '{{ __('messages.message') }}', data: 'message', name: 'message' },
            { title: '{{ __('messages.action') }}', data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        columnDefs: [
            { className: 'text-center', targets: '_all' },
            { width: '20%', targets: 5 } // Limit message column width
        ]
    });

    // Handle View Details button click
    $(document).on('click', '.view-details-btn',function(){
        const id = $(this).data('id');
        $.ajax({
            url: '{{ route("admin.contactus.details") }}',
            type: 'POST',
            data: { id: id },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response){
                if(response.success){
                    const data = response.data;
                    $('#modal-name').text(data.name);
                    $('#modal-email').text(data.email);
                    $('#modal-phone').text(data.phone || '-');
                    $('#modal-subject').text(data.subject);
                    $('#modal-message').text(data.message);
                    $('#contactDetailsModal').removeClass('hidden');
                }else{
                    toastr.error(response.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(){
                toastr.error('{{ __("messages.something_went_wrong") }}');
            }
        });
    });

    // Close modal
    $('#closeModal').on('click', function(){
        $('#contactDetailsModal').addClass('hidden');
    });

    // Close modal on outside click
    $(document).on('click', function(event){
        if($(event.target).is('#contactDetailsModal')){
            $('#contactDetailsModal').addClass('hidden');
        }
    });
});
</script>
@endsection