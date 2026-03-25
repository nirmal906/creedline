@extends('admin.layouts.app')
@section('content')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
@section('styles')
<style>
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }
    .active { color: #2563eb !important; border-bottom-color: #2563eb !important; }
    .quill-editor { min-height: 200px; }
</style>
@endsection
<div class="container-fluid">
    <!-- Header -->
    <div class="flex flex-row justify-between items-center my-6">
        <h1 class="text-2xl font-bold">Configuration</h1>
    </div>
    <!-- Tabs Navigation -->
    <div class="mb-6">
        <ul class="flex border-b border-gray-200">
            <li class="mr-1">
                <a class="inline-block py-2 px-4 text-sm font-medium text-center text-blue-600 border-b-2 border-blue-600"
                   href="#general-settings" data-tab="general-settings">General Settings</a>
            </li>
            <li class="mr-1">
                <a class="inline-block py-2 px-4 text-sm font-medium text-center text-gray-500 border-b-2 border-transparent"
                   href="#privacy-policy" data-tab="privacy-policy">Privacy Policy</a>
            </li>
            <li class="mr-1">
                <a class="inline-block py-2 px-4 text-sm font-medium text-center text-gray-500 border-b-2 border-transparent"
                   href="#refund-policy" data-tab="refund-policy">Refund Policy</a>
            </li>
            <li class="mr-1">
                <a class="inline-block py-2 px-4 text-sm font-medium text-center text-gray-500 border-b-2 border-transparent"
                   href="#terms-conditions" data-tab="terms-conditions">Terms & Conditions</a>
            </li>
            <li class="mr-1">
                <a class="inline-block py-2 px-4 text-sm font-medium text-center text-gray-500 border-b-2 border-transparent"
                   href="#about-us" data-tab="about-us">About Us</a>
            </li>
        </ul>
    </div>
    <!-- Tab Content -->
    <div class="tab-content">
        <!-- General Settings Tab -->
        <div id="general-settings" class="tab-pane active">
            <div id="configurationFormDiv" class="relative transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-6 border border-gray-200 mb-6">
                <button
                    id="editBtn"
                    type="button"
                    class="absolute top-4 right-4 text-gray-400 hover:text-blue-600 transition"
                    onclick="toggleEditMode()"
                    title="Edit"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                    </svg>
                </button>
                <form id="configurationForm" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-3">
                        <!-- Time Zone -->
                        <div>
                            <label for="time_zone" class="block text-sm font-medium text-gray-700 mb-2">Time Zone</label>
                            <select
                                name="time_zone"
                                id="time_zone"
                                class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                required
                                disabled
                            >
                                <option value="Asia/Kolkata" {{ $companyDetails->time_zone == 'Asia/Kolkata' ? 'selected' : '' }}>
                                    India (UTC+05:30)
                                </option>
                                <option value="Asia/Qatar" {{ $companyDetails->time_zone == 'Asia/Qatar' ? 'selected' : '' }}>
                                    Qatar (UTC+03:00)
                                </option>
                            </select>
                        </div>
                        <!-- Currency -->
                        <div>
                            <label for="price_type" class="block text-sm font-medium text-gray-700 mb-2">Currency</label>
                            <select
                                name="price_type"
                                id="price_type"
                                class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                required
                                disabled
                            >
                                <option value="₹" {{ ($companyDetails->price_type ?? '') == '₹' ? 'selected' : '' }}>Rupees (₹)</option>
                                <option value="د.إ" {{ ($companyDetails->price_type ?? '') == 'د.إ' ? 'selected' : '' }}>UAE Dirham (د.إ)</option>
                                <option value="﷼" {{ ($companyDetails->price_type ?? '') == '﷼' ? 'selected' : '' }}>Qatari Riyal (﷼)</option>
                            </select>
                        </div>
                        <!-- Country -->
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-2">Country</label>
                            <select
                                name="country[]"
                                id="country"
                                class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                multiple
                                required
                                disabled
                            >
                                <option value="1" {{ in_array('1', (array) $companyDetails->country) ? 'selected' : '' }}>
                                    India
                                </option>
                                <option value="2" {{ in_array('2', (array) $companyDetails->country) ? 'selected' : '' }}>
                                    Qatar
                                </option>
                                <option value="3" {{ in_array('3', (array) $companyDetails->country) ? 'selected' : '' }}>
                                    Greece
                                </option>
                            </select>
                        </div>
                        <!-- Pickup Address Name for RapidShyp -->
                        <div>
                            <label for="rapidshyp_pickup_address_name" class="block text-sm font-medium text-gray-700 mb-2">
                                RapidShyp Pickup Address Name
                                <span class="text-red-500 text-xs ml-1">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    type="text"
                                    name="rapidshyp_pickup_address_name"
                                    id="rapidshyp_pickup_address_name"
                                    class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 px-3 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                    placeholder="e.g. Warehouse Koramangala"
                                    value="{{ $companyDetails->rapidshyp_pickup_address_name ?? '' }}"
                                    required
                                    disabled
                                >
                                <p class="mt-1 text-xs text-gray-500">
                                    Exact name of the pickup address as saved in your RapidShyp dashboard → Settings → Pickup Addresses
                                </p>
                            </div>
                        </div>
                        <!-- Email fields -->
                        <div>
                            <label for="email_host" class="block text-sm font-medium text-gray-700 mb-2">Email Host</label>
                            <input
                                type="text"
                                name="email_host"
                                id="email_host"
                                class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 px-3 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                placeholder="e.g., smtp.gmail.com"
                                value="{{ $companyDetails->email_host ?? '' }}"
                                required
                                disabled
                            >
                        </div>
                        <div>
                            <label for="email_smtpauth" class="block text-sm font-medium text-gray-700 mb-2">SMTP Auth</label>
                            <input
                                type="text"
                                name="email_smtpauth"
                                id="email_smtpauth"
                                class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 px-3 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                placeholder="true / false"
                                value="{{ $companyDetails->email_smtpauth ?? '' }}"
                                required
                                disabled
                            >
                        </div>
                        <div>
                            <label for="email_username" class="block text-sm font-medium text-gray-700 mb-2">Email Username</label>
                            <input
                                type="text"
                                name="email_username"
                                id="email_username"
                                class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 px-3 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                placeholder="e.g., your@email.com"
                                value="{{ $companyDetails->email_username ?? '' }}"
                                required
                                disabled
                            >
                        </div>
                        <div x-data="{ show: false }" x-init="$el.querySelector('input').type = 'password'">
                            <label for="email_password" class="block text-sm font-medium text-gray-700 mb-2">Email Password</label>
                            <div class="relative">
                                <input
                                    :type="show ? 'text' : 'password'"
                                    name="email_password"
                                    id="email_password"
                                    class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                    placeholder="Password"
                                    value="{{ $companyDetails->email_password ?? '' }}"
                                    required
                                    disabled
                                >
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-blue-500 cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-all duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="smtp_secure" class="block text-sm font-medium text-gray-700 mb-2">SMTP Secure</label>
                            <input
                                type="text"
                                name="smtp_secure"
                                id="smtp_secure"
                                class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 px-3 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                placeholder="tls / ssl"
                                value="{{ $companyDetails->smtp_secure ?? '' }}"
                                required
                                disabled
                            >
                        </div>
                        <div>
                            <label for="port" class="block text-sm font-medium text-gray-700 mb-2">Port</label>
                            <input
                                type="number"
                                name="port"
                                id="port"
                                class="block w-full rounded-md border-gray-300 bg-[#F5F5F5] py-2 px-3 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                placeholder="e.g., 587"
                                value="{{ $companyDetails->port ?? ''}}"
                                required
                                disabled
                            >
                        </div>
                    </div>
                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button
                            id="submitBtn"
                            type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition"
                            disabled
                        >
                            <svg id="submitSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span id="submitBtnText">Save changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Privacy Policy Tab -->
        <div id="privacy-policy" class="tab-pane hidden">
            <div class="relative transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-6 border border-gray-200 mb-6">
                <button
                    id="editPrivacyBtn"
                    type="button"
                    class="absolute top-4 right-4 text-gray-400 hover:text-blue-600 transition"
                    onclick="togglePrivacyEditMode()"
                    title="Edit"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                    </svg>
                </button>
                <form id="privacyPolicyForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6">
                        <label for="privacy_policy" class="block text-sm font-medium text-gray-700 mb-2">Privacy Policy Content</label>
                        <div id="quill-editor-privacy" class="border border-gray-300 rounded-md quill-editor">{!! $companyDetails->privacy_policy ?? '' !!}</div>
                        <textarea name="privacy_policy" id="privacy_policy" class="hidden">{!! $companyDetails->privacy_policy ?? '' !!}</textarea>
                    </div>
                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button
                            id="privacySubmitBtn"
                            type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition"
                            disabled
                        >
                            <svg id="privacySubmitSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span id="privacySubmitBtnText">Save changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Refund Policy Tab -->
        <div id="refund-policy" class="tab-pane hidden">
            <div class="relative transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-6 border border-gray-200 mb-6">
                <button
                    id="editRefundBtn"
                    type="button"
                    class="absolute top-4 right-4 text-gray-400 hover:text-blue-600 transition"
                    onclick="toggleRefundEditMode()"
                    title="Edit"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                    </svg>
                </button>
                <form id="refundPolicyForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6">
                        <label for="refund_policy" class="block text-sm font-medium text-gray-700 mb-2">Refund Policy Content</label>
                        <div id="quill-editor-refund" class="border border-gray-300 rounded-md quill-editor">{!! $companyDetails->refund_policy ?? '' !!}</div>
                        <textarea name="refund_policy" id="refund_policy" class="hidden">{!! $companyDetails->refund_policy ?? '' !!}</textarea>
                    </div>
                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button
                            id="refundSubmitBtn"
                            type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition"
                            disabled
                        >
                            <svg id="refundSubmitSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span id="refundSubmitBtnText">Save changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Terms & Conditions Tab -->
        <div id="terms-conditions" class="tab-pane hidden">
            <div class="relative transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-6 border border-gray-200 mb-6">
                <button
                    id="editTermsBtn"
                    type="button"
                    class="absolute top-4 right-4 text-gray-400 hover:text-blue-600 transition"
                    onclick="toggleTermsEditMode()"
                    title="Edit"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                    </svg>
                </button>
                <form id="termsConditionsForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6">
                        <label for="terms_conditions" class="block text-sm font-medium text-gray-700 mb-2">Terms & Conditions Content</label>
                        <div id="quill-editor-terms" class="border border-gray-300 rounded-md quill-editor">{!! $companyDetails->terms_conditions ?? '' !!}</div>
                        <textarea name="terms_conditions" id="terms_conditions" class="hidden">{!! $companyDetails->terms_conditions ?? '' !!}</textarea>
                    </div>
                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button
                            id="termsSubmitBtn"
                            type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition"
                            disabled
                        >
                            <svg id="termsSubmitSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span id="termsSubmitBtnText">Save changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- About Us Tab -->
        <div id="about-us" class="tab-pane hidden">
            <div class="relative transition duration-300 ease-in-out bg-white shadow-lg rounded-xl p-6 border border-gray-200 mb-6">
                <button
                    id="editAboutBtn"
                    type="button"
                    class="absolute top-4 right-4 text-gray-400 hover:text-blue-600 transition"
                    onclick="toggleAboutEditMode()"
                    title="Edit"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                    </svg>
                </button>
                <form id="aboutUsForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6">
                        <label for="about_us" class="block text-sm font-medium text-gray-700 mb-2">About Us Content</label>
                        <div id="quill-editor-about" class="border border-gray-300 rounded-md quill-editor">{!! $companyDetails->about_us ?? '' !!}</div>
                        <textarea name="about_us" id="about_us" class="hidden">{!! $companyDetails->about_us ?? '' !!}</textarea>
                    </div>
                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button
                            id="aboutSubmitBtn"
                            type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition"
                            disabled
                        >
                            <svg id="aboutSubmitSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span id="aboutSubmitBtnText">Save changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        save: '{{ route("admin.configuration.save") }}',
        savePrivacy: '{{ route("admin.configuration.privacy-policy") }}',
        saveRefund: '{{ route("admin.configuration.refund-policy") }}',
        saveTerms: '{{ route("admin.configuration.terms") }}',
        saveAbout: '{{ route("admin.configuration.aboutus") }}',
    };

    // Initialize Quill Editors
    var quillPrivacy = new Quill('#quill-editor-privacy', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline'],
                ['link'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['clean']
            ]
        },
        readOnly: true
    });

    var quillRefund = new Quill('#quill-editor-refund', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline'],
                ['link'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['clean']
            ]
        },
        readOnly: true
    });

    var quillTerms = new Quill('#quill-editor-terms', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline'],
                ['link'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['clean']
            ]
        },
        readOnly: true
    });

    var quillAbout = new Quill('#quill-editor-about', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline'],
                ['link'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['clean']
            ]
        },
        readOnly: true
    });

    // Sync Quill content with hidden textareas
    quillPrivacy.on('text-change', function(){
        document.querySelector('#privacy_policy').value = quillPrivacy.root.innerHTML;
    });
    quillRefund.on('text-change', function(){
        document.querySelector('#refund_policy').value = quillRefund.root.innerHTML;
    });
    quillTerms.on('text-change', function(){
        document.querySelector('#terms_conditions').value = quillTerms.root.innerHTML;
    });
    quillAbout.on('text-change', function(){
        document.querySelector('#about_us').value = quillAbout.root.innerHTML;
    });

    // Tab Navigation
    $('[data-tab]').on('click', function(e){
        e.preventDefault();
        const tabId = $(this).attr('data-tab');
        $('.tab-pane').removeClass('active').addClass('hidden');
        $('#' + tabId).removeClass('hidden').addClass('active');
        $('[data-tab]').removeClass('text-blue-600 border-blue-600').addClass('text-gray-500 border-transparent');
        $(this).removeClass('text-gray-500 border-transparent').addClass('text-blue-600 border-blue-600');
    });

    // General Settings Form Submission
    $('#configurationForm').on('submit', function(e){
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: config.save,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function(){
                $('#submitBtn').prop('disabled', true);
                $('#submitSpinner').removeClass('hidden');
            },
            success: function(response){
                toastr.success(response.message);
                $('#submitBtn').prop('disabled', false);
                $('#submitSpinner').addClass('hidden');
                $('#configurationForm input, #configurationForm select').prop('disabled', true);
                $('#submitBtn').prop('disabled', true);
            },
            error: function(xhr, status, error){
                console.error("Error: ", error);
                $('#submitBtn').prop('disabled', false);
                $('#submitSpinner').addClass('hidden');
            }
        });
    });

    // Privacy Policy Form Submission
    $('#privacyPolicyForm').on('submit', function(e){
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: config.savePrivacy,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function(){
                $('#privacySubmitBtn').prop('disabled', true);
                $('#privacySubmitSpinner').removeClass('hidden');
            },
            success: function(response){
                toastr.success(response.message);
                $('#privacySubmitBtn').prop('disabled', false);
                $('#privacySubmitSpinner').addClass('hidden');
                quillPrivacy.enable(false);
                $('#privacySubmitBtn').prop('disabled', true);
            },
            error: function(xhr, status, error){
                console.error("Error: ", error);
                $('#privacySubmitBtn').prop('disabled', false);
                $('#privacySubmitSpinner').addClass('hidden');
            }
        });
    });

    // Refund Policy Form Submission
    $('#refundPolicyForm').on('submit', function(e){
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: config.saveRefund,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function(){
                $('#refundSubmitBtn').prop('disabled', true);
                $('#refundSubmitSpinner').removeClass('hidden');
            },
            success: function(response){
                toastr.success(response.message);
                $('#refundSubmitBtn').prop('disabled', false);
                $('#refundSubmitSpinner').addClass('hidden');
                quillRefund.enable(false);
                $('#refundSubmitBtn').prop('disabled', true);
            },
            error: function(xhr, status, error){
                console.error("Error: ", error);
                $('#refundSubmitBtn').prop('disabled', false);
                $('#refundSubmitSpinner').addClass('hidden');
            }
        });
    });

    // Terms & Conditions Form Submission
    $('#termsConditionsForm').on('submit', function(e){
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: config.saveTerms,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function(){
                $('#termsSubmitBtn').prop('disabled', true);
                $('#termsSubmitSpinner').removeClass('hidden');
            },
            success: function(response){
                toastr.success(response.message);
                $('#termsSubmitBtn').prop('disabled', false);
                $('#termsSubmitSpinner').addClass('hidden');
                quillTerms.enable(false);
                $('#termsSubmitBtn').prop('disabled', true);
            },
            error: function(xhr, status, error){
                console.error("Error: ", error);
                $('#termsSubmitBtn').prop('disabled', false);
                $('#termsSubmitSpinner').addClass('hidden');
            }
        });
    });

    // About Us Form Submission
    $('#aboutUsForm').on('submit', function(e){
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: config.saveAbout,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function(){
                $('#aboutSubmitBtn').prop('disabled', true);
                $('#aboutSubmitSpinner').removeClass('hidden');
            },
            success: function(response){
                toastr.success(response.message);
                $('#aboutSubmitBtn').prop('disabled', false);
                $('#aboutSubmitSpinner').addClass('hidden');
                quillAbout.enable(false);
                $('#aboutSubmitBtn').prop('disabled', true);
            },
            error: function(xhr, status, error){
                console.error("Error: ", error);
                $('#aboutSubmitBtn').prop('disabled', false);
                $('#aboutSubmitSpinner').addClass('hidden');
            }
        });
    });
});

// Toggle Edit Mode for General Settings
function toggleEditMode(){
    toastr.success('Edit Mode Activated!');
    $('#configurationForm input, #configurationForm select').prop('disabled', false);
    $('#submitBtn').prop('disabled', false);
}

// Toggle Edit Mode for Privacy Policy
function togglePrivacyEditMode(){
    toastr.success('Privacy Policy Edit Mode Activated!');
    var quill = Quill.find(document.querySelector('#quill-editor-privacy'));
    quill.enable(true);
    $('#privacySubmitBtn').prop('disabled', false);
}

// Toggle Edit Mode for Refund Policy
function toggleRefundEditMode(){
    toastr.success('Refund Policy Edit Mode Activated!');
    var quill = Quill.find(document.querySelector('#quill-editor-refund'));
    quill.enable(true);
    $('#refundSubmitBtn').prop('disabled', false);
}

// Toggle Edit Mode for Terms & Conditions
function toggleTermsEditMode(){
    toastr.success('Terms & Conditions Edit Mode Activated!');
    var quill = Quill.find(document.querySelector('#quill-editor-terms'));
    quill.enable(true);
    $('#termsSubmitBtn').prop('disabled', false);
}

// Toggle Edit Mode for About Us
function toggleAboutEditMode(){
    toastr.success('About Us Edit Mode Activated!');
    var quill = Quill.find(document.querySelector('#quill-editor-about'));
    quill.enable(true);
    $('#aboutSubmitBtn').prop('disabled', false);
}
</script>
@endsection