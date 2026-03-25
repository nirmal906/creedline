@extends('layouts.app')
@section('content')
<div class="min-h-screen flex flex-col ">
    <!-- Container for centering content -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl flex-grow">
        <div class="py-8">
            <div class="sm:p-8 mb-8">
                
                <!-- Heading -->
                <div class="flex items-center mb-6">
                    <img src="https://cdn-icons-png.flaticon.com/512/1250/1250592.png" 
                         alt="Contact Icon" 
                         class="w-10 h-10 mr-4">
                    <h1 class="text-3xl font-bold text-gray-800">{{ __('messages.contact_us') }}</h1>
                </div>
                
                <!-- Intro text -->
                <p class="mb-8 text-gray-600 leading-relaxed">
                    {{ __("messages.contact_intro") }}
                </p>
                
                <!-- Contact -->
                <div class="md:col-span-2">
                    <form id="contactForm" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Name Field -->
                        <div class="flex flex-col">
                            <label for="name" class="mb-2 font-medium text-gray-800">{{ __("messages.full_name") }}</label>
                            <input type="text" id="name" name="name" placeholder="i.e Nirmal"
                                   class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                   required>
                        </div>
                        
                        <!-- Email Field -->
                        <div class="flex flex-col">
                            <label for="email" class="mb-2 font-medium text-gray-800">{{ __("messages.email_address") }}</label>
                            <input type="email" id="email" name="email" placeholder="i.e example@gmail.com"
                                   class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                   required>
                        </div>
                        
                        <!-- Phone Field -->
                        <div class="flex flex-col">
                            <label for="phone" class="mb-2 font-medium text-gray-800">{{ __("messages.phone_number") }}</label>
                            <input type="tel" id="phone" name="phone" placeholder="i.e 6381455279"
                                   class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <!-- Subject Field (Full Width) -->
                        <div class="flex flex-col">
                            <label for="subject" class="mb-2 font-medium text-gray-800">{{ __("messages.subject") }}</label>
                            <input type="text" id="subject" name="subject" placeholder="i.e 6381455279"
                                   class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                   required>
                        </div>
                        
                        <!-- Message Field (Full Width) -->
                        <div class="flex flex-col sm:col-span-2">
                            <label for="message" class="mb-2 font-medium text-gray-800">{{ __("messages.message") }}</label>
                            <textarea id="message" name="message" rows="5" placeholder="i.e 6381455279"
                                      class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                      required></textarea>
                        </div>
                        
                        <!-- Satisfaction Guarantee (Full Width) -->
                        <div class="sm:col-span-2">
                            <div class="bg-blue-50 rounded-lg p-4 flex items-center">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-800 mb-1">{{ __("messages.satisfaction_guarantee") }}</h4>
                                    <p class="text-gray-600">{{ __("messages.satisfaction_guarantee_text") }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit Button (Full Width) -->
                        <div class="sm:col-span-2">
                            <button type="submit" class="flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors">
                                {{ __("messages.send_message") }}
                            </button>
                        </div>
                    </form>
                </div>
                    
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    // Handle subcategory form submission
    $('#contactForm').submit(function(e){
        e.preventDefault();
        let formData       = new FormData(this);
        const submitBtn    = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.saving") }}');
        $.ajax({
            url: '{{ route("submitContactus") }}',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    toastr.success(res.message || '{{ __("messages.contact_saved") }}');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.something_went_wrong") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
</script>
@endsection