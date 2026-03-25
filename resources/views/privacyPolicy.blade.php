@extends('layouts.app')
@section('content')
<div class="min-h-screen flex flex-col">
    <!-- Container for centering content -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl flex-grow">
        <!-- Header -->
        <div class="text-center mb-10 pt-16 sm:pt-20 md:pt-24 lg:pt-28">
            <h1 class="text-2xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4 tracking-tight">
                Privacy Policy
            </h1>
            <div class="mx-auto w-20 h-1 bg-blue-600 rounded-full"></div>
        </div>
        <!-- Privacy Policy Content -->
        <div class="p-6 sm:p-8 mb-12">
            @if($privacyPolicy)
                <div class="prose prose-lg max-w-none text-gray-700">
                    <div class="space-y-2">
                        {!! $privacyPolicy !!}
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-16">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="text-gray-500 text-lg font-medium">No privacy policy content available at this time.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection