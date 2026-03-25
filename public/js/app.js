// Translations fallback
const translations = window.translations || {
    please_select_size      : 'Please select a size before adding to the cart.',
    something_went_wrong    : 'Something went wrong. Please try again later!',
    go_to_cart              : 'Go to Cart',
    generic_error           : 'An error occurred. Please try again.',
    searching               : 'Searching...',
    no_results_found        : 'No results found for ":query"',
    error_fetching_results  : 'Error fetching results. Please try again.',
    please_enter_search_term: 'Please enter a search term.',
    search_error            : 'An error occurred while searching. Please try again.',
    invalid_phone           : 'Please enter a valid 10-digit phone number',
    invalid_email           : 'Please enter a valid email address',
    send_otp                : 'Send OTP',
    verify_continue         : 'Verify & Continue',
    sending                 : 'Sending',
    verifying               : 'Verifying',
    otp_sent_phone          : 'OTP sent to your phone!',
    otp_sent_email          : 'OTP sent to your email!',
    otp_resent              : 'OTP resent!',
    invalid_otp             : 'Please enter a valid 4-digit OTP',
    verification_failed     : 'Verification failed. Please try again.',
    invalid_otp_code        : 'Invalid OTP code. Please try again.',
    otp_verified            : 'OTP verified successfully! Redirecting...',
    verify_first            : 'Please verify your phone number or email first.',
    failed_send_otp         : 'Failed to send OTP. Please try again.'
};

// URL fallbacks
const cartUrl                 = $('meta[name="go-to-cart"]').attr('content') || '/cart';
const wishlistUrl             = $('meta[name="wishlist-url"]').attr('content') || '/addTowish';
const cartUrlMeta             = $('meta[name="cart-url"]').attr('content') || '/addToCart';
const searchUrl               = $('meta[name="search-url"]').attr('content') || '/search';
const storeOtpSessionUrl      = $('meta[name="store-otp-session-url"]').attr('content') || '/store-otp-session';
const storeOtpSessionEmailUrl = $('meta[name="store-otp-session-email-url"]').attr('content') || '/store-otp-session-email';
const sendOtpMailUrl          = $('meta[name="send-otp-mail-url"]').attr('content') || '/sendOtpMail';
const checkOtpMailUrl         = $('meta[name="check-otp-mail-url"]').attr('content') || '/checkOtpMail';
const checkOtpSessionUrl      = $('meta[name="check-otp-session-url"]').attr('content') || '/check-otp-session';

// ------------------------------------------
// Main Document Ready
// ------------------------------------------
$(document).ready(function(){

    // ==============================================
    // Helper function to update cart badge count
    // ==============================================
    function updateCartBadge(count){
        // Update all cart badge instances (desktop, mobile)
        const $cartBadges = $('a[href*="cart"] span.bg-green-500, button.open-login-modal + a span.bg-green-500');
        if(count > 0){
            $cartBadges.each(function(){
                $(this).text(count).show();
            });
            // If badge doesn't exist, create it
            $('a[href*="cart"]').each(function(){
                if($(this).find('span.bg-green-500').length === 0){
                    $(this).css('position', 'relative').append(`
                        <span class="absolute top-[-4px] right-[-4px] bg-green-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center" style="font-size: 10px;">
                            ${count}
                        </span>
                    `);
                }
            });
        }else{
            $cartBadges.hide();
        }
    }

    // ==============================================
    // Helper function to update wishlist badge count
    // ==============================================
    function updateWishlistBadge(count){
        // Update all wishlist badge instances (desktop, mobile)
        const $wishlistBadges = $('a[href*="wishlist"] span.bg-red-500, button.open-login-modal span.bg-red-500');
        if(count > 0){
            $wishlistBadges.each(function(){
                $(this).text(count).show();
            });
            // If badge doesn't exist, create it
            $('a[href*="wishlist"]').each(function(){
                if($(this).find('span.bg-red-500').length === 0){
                    $(this).css('position', 'relative').append(`
                        <span class="absolute top-[-4px] right-[-4px] bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center" style="font-size: 10px;">
                            ${count}
                        </span>
                    `);
                }
            });
        }else{
            $wishlistBadges.hide();
        }
    }

    // ==============================================
    // Wishlist Functionality
    // ==============================================
    function addToWishlist(productId){
        $.ajax({
            url: wishlistUrl,
            type: 'POST',
            data: { productId },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function(response){
                const $wishlistBtn = $(`button.stop-link[data-product-id="${productId}"]`);
                const $heartIcon   = $wishlistBtn.find('svg');
                if(response.success){
                    if(response.wish === 1){
                        $heartIcon.removeClass('text-gray-400').addClass('text-red-500 fill-current');
                    }else{
                        $heartIcon.removeClass('text-red-500 fill-current').addClass('text-gray-400');
                        $(`#wishlistBtn_${productId}`).parent().hide();
                        $('#headCount').html((i, html) => parseInt(html) - 1);
                        if (parseInt($('#headCount').text()) <= 0) {
                            $('#wishlistSection').hide();
                            $('#emptyWishlist').show();
                        }
                    }
                    // Update wishlist badge count in header
                    updateWishlistBadge(response.wishlistCount);
                }else{
                    toastr.error(response.message || translations.generic_error);
                }
            },
            error: function(){
                toastr.error(translations.something_went_wrong);
            }
        });
    }

    // ==============================================
    // Add to Cart Functionality
    // ==============================================
    function addToCart(productId, selectedSize, variantId){
        $.ajax({
            url: cartUrlMeta,
            type: 'POST',
            data: { productId, selectedSize, variantId },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function(response){
                const $cartBtn = $(`button.add-to-bag-btn[data-product-id="${productId}"]`);
                if(response.success){
                    const goToCartButton = `
                        <button
                            type="button"
                            onclick="event.stopPropagation(); event.preventDefault(); window.location.href='${cartUrl}';"
                            class="stop-link go-to-cart flex-1 border border-gray-800 text-gray-800 text-[10px] font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-1 px-2 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            ${translations.go_to_cart}
                        </button>
                    `;
                    $cartBtn.replaceWith(goToCartButton);
                    
                    // Update cart badge count in header
                    updateCartBadge(response.cartlistcount);
                    
                    // Show success message
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Product added to cart successfully!');
                    }
                }else{
                    toastr.error(response.message || translations.generic_error);
                }
            },
            error: function(){
                toastr.error(translations.something_went_wrong);
            }
        });
    }

    // ------------------------------------------
    // Cart & Wishlist Click Handlers
    // ------------------------------------------
    $('.go-to-cart').on('click', function(e){
        e.preventDefault();
        const baseUrl = window.location.origin + window.location.pathname.split('/').slice(0, 3).join('/');
        window.location.href = baseUrl + '/cart';
    });

    $('.stop-link').on('click', function(e){
        e.preventDefault(); e.stopPropagation();
    });

    $('.add-to-bag-btn').on('click', function(e){
        e.preventDefault(); e.stopPropagation();
        const productId         = $(this).data('product-id');
        const defaultVariantId  = $(this).data('default-variant-id');
        const selectedSizeInput = $(`input[name="size_${productId}"]:checked`);
        const selectedSize      = selectedSizeInput.length ? selectedSizeInput.val() : null;
        const selectedVariantId = selectedSizeInput.length ? selectedSizeInput.data('variant-id') : defaultVariantId;
        let variantIdToSend     = selectedVariantId || defaultVariantId;
        if(!variantIdToSend){
            toastr.error("No variant available for this product");
            return;
        }
        if(!selectedSize){
            toastr.error(translations.please_select_size);
            return;
        }
        addToCart(productId, selectedSize, variantIdToSend);
    });

    $('.wishlist-btn').on('click', function(e){
        e.preventDefault(); e.stopPropagation();
        const productId = $(this).data('product-id');
        addToWishlist(productId);
    });

    // ------------------------------------------
    // Login Functionality 
    // ------------------------------------------
    const $signupModal            = $('#signupModal');
    const $closeModalBtn          = $('#closeModal');
    const $otpSection             = $('#otpSection');
    const $otpVerificationSection = $('#otpVerificationSection');
    const $phoneInput             = $('#phone');
    const $emailInput             = $('#email');
    const $phoneInputSection      = $('#phoneInputSection');
    const $emailInputSection      = $('#emailInputSection');
    const $phoneTabBtn            = $('#phoneTabBtn');
    const $emailTabBtn            = $('#emailTabBtn');
    const $otpSentTo              = $('#otpSentTo');
    const $actionBtn              = $('#actionBtn');
    const $resendOtpBtn           = $('#resendOtpBtn');

    let isOtpSent = false;
    let activeTab = 'phone'; // default

    // Open / Close modal
    $('.open-login-modal').on('click', function(e){
        e.preventDefault();
        $signupModal.removeClass('hidden');
        resetForm();
    });

    $closeModalBtn.on('click', function(){
        $signupModal.addClass('hidden');
        resetForm();
    });

    // Tab switching
    $phoneTabBtn.on('click', function(){
        if(activeTab === 'email'){
            activeTab = 'phone';
            $phoneTabBtn.removeClass('bg-white text-gray-700').addClass('bg-black text-white');
            $emailTabBtn.removeClass('bg-black text-white').addClass('bg-white text-gray-700');
            $phoneInputSection.removeClass('hidden');
            $emailInputSection.addClass('hidden');
            updateActionButton();
        }
    });

    $emailTabBtn.on('click', function(){
        if(activeTab === 'phone'){
            activeTab = 'email';
            $emailTabBtn.removeClass('bg-white text-gray-700').addClass('bg-black text-white');
            $phoneTabBtn.removeClass('bg-black text-white').addClass('bg-white text-gray-700');
            $emailInputSection.removeClass('hidden');
            $phoneInputSection.addClass('hidden');
            updateActionButton();
        }
    });

    // OTP input handling (6 digits)
    $('.otp-input').on('input', function(){
        $(this).val($(this).val().replace(/[^0-9]/g, ''));
        if($(this).val() && $(this).next('.otp-input').length){
            $(this).next('.otp-input').focus();
        }
        updateFullOtp();
        updateActionButton();
    });

    $('.otp-input').on('keydown', function(e){
        if(e.key === 'Backspace' && !$(this).val() && $(this).prev('.otp-input').length){
            $(this).prev('.otp-input').focus();
        }
    });

    function updateFullOtp(){
        let otp = '';
        $('.otp-input').each(function(){
            otp += $(this).val();
        });
        $('#fullOtp').val(otp);
    }

    function updateActionButton(){
        if(!isOtpSent){
            $actionBtn.text(translations.send_otp)
                      .prop('disabled', false)
                      .removeClass('bg-gray-500')
                      .addClass('bg-black');
        }else{
            const otp = $('#fullOtp').val();
            if(otp.length === 6){
                $actionBtn.text(translations.verify_continue)
                          .prop('disabled', false)
                          .removeClass('bg-gray-500')
                          .addClass('bg-black');
            }else{
                $actionBtn.text(translations.verify_continue)
                          .prop('disabled', false)
                          .removeClass('bg-black')
                          .addClass('bg-gray-500');
            }
        }
    }

    // Main action button
    $actionBtn.on('click', function(){
        if(!isOtpSent){
            sendOtp();
        }else{
            verifyOtp();
        }
    });

    // Send OTP
    function sendOtp(){
        if(activeTab === 'phone'){
            const phone = $phoneInput.val().trim();
            if(!/^\d{10}$/.test(phone)){
                toastr.error(translations.invalid_phone);
                return;
            }
            $actionBtn.text(translations.sending).prop('disabled', true);
            $.ajax({
                url: '/auth/send-otp',
                method: 'POST',
                data: { mobile: phone },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res){
                    if(res.success){
                        switchToVerification(phone, '+91 ' + phone);
                        toastr.success(translations.otp_sent_phone);
                    }else{
                        toastr.error(res.message || translations.failed_send_otp);
                        $actionBtn.text(translations.send_otp).prop('disabled', false);
                    }
                },
                error: function(){
                    toastr.error(translations.failed_send_otp);
                    $actionBtn.text(translations.send_otp).prop('disabled', false);
                }
            });

        }else{ // email
            const email = $emailInput.val().trim();
            if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
                toastr.error(translations.invalid_email);
                return;
            }
            $actionBtn.text(translations.sending).prop('disabled', true);
            $.ajax({
                url: sendOtpMailUrl, // sendOtpMail
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ email: email }),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res){
                    if(res.success){
                        switchToVerification(email, email);
                        toastr.success(translations.otp_sent_email);
                    }else{
                        toastr.error(res.message || translations.failed_send_otp);
                        $actionBtn.text(translations.send_otp).prop('disabled', false);
                    }
                },
                error: function(){
                    toastr.error(translations.failed_send_otp);
                    $actionBtn.text(translations.send_otp).prop('disabled', false);
                }
            });
        }
    }

    // Switch UI to OTP verification step
    function switchToVerification(identifier, displayText){
        isOtpSent = true;
        $otpSection.addClass('hidden');
        $otpVerificationSection.removeClass('hidden');
        $otpSentTo.text(displayText);
        updateActionButton();
        $('.otp-input:first').focus();
    }

    // Verify OTP
    function verifyOtp(){
        const otp = $('#fullOtp').val().trim();
        if(otp.length !== 6){
            toastr.error(translations.invalid_otp);
            return;
        }
        $actionBtn.text(translations.verifying).prop('disabled', true);
        if(activeTab === 'phone'){ // PHONE FLOW 
            const phone = $phoneInput.val().trim();
            $.ajax({
                url: '/auth/verify-otp',
                method: 'POST',
                data: { mobile: phone, otp: otp },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res){
                    if(res.success){
                        $.ajax({
                            url: storeOtpSessionUrl,
                            method: 'POST',
                            data: { mobile: phone, otp: otp },
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            success: function(){
                                toastr.success(translations.otp_verified);
                                setTimeout(() => location.reload(), 1000);
                            },
                            error: function(){
                                toastr.error('Failed to store session. Please try again.');
                                $actionBtn.text(translations.verify_continue).prop('disabled', false);
                            }
                        });
                    }else{
                        toastr.error(res.message || translations.invalid_otp_code);
                        $actionBtn.text(translations.verify_continue).prop('disabled', false);
                        updateActionButton();
                    }
                },
                error: function(){
                    toastr.error(translations.verification_failed);
                    $actionBtn.text(translations.verify_continue).prop('disabled', false);
                    updateActionButton();
                }
            });
        }else{ // EMAIL FLOW 
            const email = $emailInput.val().trim();
            $.ajax({
                url: checkOtpMailUrl,
                method: 'POST',
                contentType: 'application/json',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: JSON.stringify({ email: email, otp: otp }),
                success: function(response) {
                    if(response.success){
                        $.ajax({
                            url: storeOtpSessionEmailUrl,
                            type: 'POST',
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            data: { email: email, otp: otp },
                            success: function(response) {
                                toastr.success(translations.otp_verified);
                                setTimeout(function(){
                                    window.location.reload();
                                }, 1000);
                            },
                            error: function(xhr) {
                                $actionBtn.text(translations.verify_continue).prop('disabled', false);
                                toastr.error(xhr.responseJSON?.message || translations.verification_failed);
                            }
                        });
                    }else{
                        $actionBtn.text(translations.verify_continue).prop('disabled', false);
                        toastr.error(response.message || translations.invalid_otp_code);
                    }
                },
                error: function(xhr) {
                    $actionBtn.text(translations.verify_continue).prop('disabled', false);
                    toastr.error(xhr.responseJSON?.message || translations.verification_failed);
                }
            });
        }
    }

    // Resend OTP function (replace in your existing code)
    $resendOtpBtn.on('click', function(){
        $resendOtpBtn.prop('disabled', true).text(translations.sending);
        $('.otp-input').val('');
        updateFullOtp();
        updateActionButton();
        if(activeTab === 'phone'){
            const phone = $phoneInput.val().trim();
            $.ajax({
                url: '/auth/resend-otp',
                method: 'POST',
                data: { mobile: phone },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res){
                    if(res.success) toastr.success(translations.otp_resent);
                    else toastr.error(res.message);
                },
                error: function(){
                    toastr.error('Failed to resend OTP');
                },
                complete: function(){
                    $resendOtpBtn.prop('disabled', false).text('Resend OTP');
                    $('.otp-input:first').focus();
                }
            });
        }else{ // EMAIL RESEND
            const email = $emailInput.val().trim();
            $.ajax({
                url: sendOtpMailUrl, // /sendOtpMail
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ email: email }),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res){
                    if(res.success) toastr.success(translations.otp_resent);
                    else toastr.error(res.message || 'Failed to resend OTP');
                },
                error: function(){
                    toastr.error('Failed to resend OTP');
                },
                complete: function(){
                    $resendOtpBtn.prop('disabled', false).text('Resend OTP');
                    $('.otp-input:first').focus();
                }
            });
        }
    });

    // Reset everything when modal closes
    function resetForm(){
        isOtpSent = false;
        activeTab = 'phone';
        $phoneInput.val('');
        $emailInput.val('');
        $('.otp-input').val('');
        $('#fullOtp').val('');
        $otpSection.removeClass('hidden');
        $otpVerificationSection.addClass('hidden');
        $phoneInputSection.removeClass('hidden');
        $emailInputSection.addClass('hidden');
        $phoneTabBtn.removeClass('bg-white text-gray-700').addClass('bg-black text-white');
        $emailTabBtn.removeClass('bg-black text-white').addClass('bg-white text-gray-700');
        updateActionButton();
    }

    // ------------------------------------------
    // Search Initialization
    // ------------------------------------------

    const searchUrlVar = $('meta[name="search-url"]').attr('content') || searchUrl;
    const messages = {
        searching: translations.searching,
        no_results_found: translations.no_results_found,
        error_fetching_results: translations.error_fetching_results,
        please_enter_search_term: translations.please_enter_search_term,
        search_error: translations.search_error
    };

    // Format search results
    function formatSearchResults(results, $resultsContainer) {
        $resultsContainer.empty().addClass('max-h-80 overflow-y-auto rounded-md shadow-lg');
        if (Array.isArray(results) && results.length > 0) {
            results.forEach(function(product) {
                const price = product.price 
                    ? `<span class="font-semibold text-gray-900 ${$('html').attr('dir') === 'rtl' ? 'mr-2' : 'ml-2'}">₹${product.price}</span>` 
                    : '';
                const imageUrl = product.image 
                    ? `${window.assetPaths.searchImages}/${product.image}` 
                    : window.assetPaths.placeholderImage;
                const productUrl = `${window.assetPaths.baseUrl}/${product.category_slug}/${product.subcategory_slug}/${product.product_slug}`;
                $resultsContainer.append(`
                    <a href="${productUrl}"
                    class="flex items-center py-3 px-4 hover:bg-gray-50 border-b border-gray-100 last:border-b-0 ${$('html').attr('dir') === 'rtl' ? 'flex-row-reverse' : ''}">
                        <img src="${imageUrl}"
                            alt="${product.product_name || 'Product'}"
                            class="w-12 h-12 object-cover rounded ${$('html').attr('dir') === 'rtl' ? 'ml-3' : 'mr-3'} border border-gray-200">
                        <span class="flex-1 font-medium text-sm text-gray-800 truncate">${product.product_name || 'Product'}</span>
                        ${price}
                    </a>
                `);  
            });
            $resultsContainer.removeClass('hidden');
        }else{
            const query = $('#searchQuery').val() || $('#mobileSearchQuery').val();
            $resultsContainer.html(`
                <div class="py-4 text-center text-gray-500 text-sm">
                    ${messages.no_results_found.replace(':query', query || '')}
                </div>
            `).removeClass('hidden');
        }
    }

    $(`form[action="${searchUrlVar}"]`).on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const query = $form.find('input[name="query"]').val().trim();
        if(query){
            try{
                window.location.href = `${searchUrlVar}?query=${encodeURIComponent(query)}`;
            }catch(error){
                toastr.error(messages.search_error);
            }
        }else{
            toastr.error(messages.please_enter_search_term);
        }
    });

    // Search and clear icon handlers
    $('.search-icon').on('click', function(){
        $(this).closest('form').submit();
    });

    $('.clear-search-icon').on('click', function(){
        const $input = $(this).siblings('input[name="query"]');
        $input.val('');
        $('#searchResults, #mobileSearchResults').empty().addClass('hidden');
        $(this).addClass('hidden');
    });

    // Toggle clear icon visibility
    $('input[name="query"]').on('input', function(){
        const $clearIcon = $(this).siblings('.clear-search-icon');
        $(this).val().trim() ? $clearIcon.removeClass('hidden') : $clearIcon.addClass('hidden');
    });

    // Autocomplete handler
    function handleAutocomplete($input, $results){
        const query = $input.val().trim();
        if(query.length >= 3){
            $results.html(`<div class="py-4 text-center text-gray-500 text-sm">${messages.searching}</div>`).removeClass('hidden');
            $.ajax({
                url: searchUrlVar,
                method: 'GET',
                data: { query: query },
                success: function(response){
                    let results = response;
                    if(typeof response === 'string'){
                        try{
                            results = JSON.parse(response);
                        }catch(e){
                            console.error('Error parsing response:', e);
                            results = [];
                        }
                    }
                    formatSearchResults(results, $results);
                },
                error: function(){
                    $results.html(`
                        <div class="py-4 text-center text-gray-500 text-sm">${messages.error_fetching_results}</div>
                    `).removeClass('hidden');
                }
            });
        }else{
            $results.empty().addClass('hidden');
        }
    }

    // Autocomplete for desktop and mobile
    $('#searchQuery').on('input', debounce(function(){
        handleAutocomplete($(this), $('#searchResults'));
    }, 300));

    $('#mobileSearchQuery').on('input', debounce(function(){
        handleAutocomplete($(this), $('#mobileSearchResults'));
    }, 300));

    // Close search results on outside click
    $(document).on('click', function(e){
        if(!$(e.target).closest('#searchQuery, #searchResults, #mobileSearchQuery, #mobileSearchResults, .search-icon, .clear-search-icon').length){
            $('#searchResults, #mobileSearchResults').empty().addClass('hidden');
        }
    });

    // Clear input on Escape key
    $('input[name="query"]').on('keydown', function(e){
        if(e.key === 'Escape'){
            $(this).val('');
            $('#searchResults, #mobileSearchResults').empty().addClass('hidden');
            $(this).siblings('.clear-search-icon').addClass('hidden');
        }
    });

    // ------------------------------------------
    // Shimmer Functionality
    // ------------------------------------------

    // Debounce utility function
    function debounce(func, wait){
        let timeout;
        return function (...args){
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    // Flags to prevent multiple toggles and flickering
    let isLoadingStateActive = false;
    let hasShownShimmer = false;

    // Section-specific loading state management
    function toggleSectionLoading(sectionId, isLoading){
        if(window.innerWidth < 768 && !isLoadingStateActive){ // Mobile only
            isLoadingStateActive      = true;
            const sectionLoadingState = document.getElementById(`${sectionId}-loading-state`);
            const sectionContent      = document.getElementById(`${sectionId}-content`);
            if(sectionLoadingState && sectionContent){
                sectionLoadingState.style.display = isLoading ? 'block' : 'none';
                sectionContent.style.display = isLoading ? 'none' : 'block';
            }
            setTimeout(() => {
                isLoadingStateActive = false;
            }, 100); // Reset flag after a short delay
        }
    }

    // Global loading state for initial page load (main and footer only)
    const toggleGlobalLoading = debounce(function(isLoading) {
        if(window.innerWidth < 768 && !isLoadingStateActive && (!isLoading || !hasShownShimmer)){ // Mobile only
            isLoadingStateActive = true;
            if(isLoading) hasShownShimmer = true;
            const mainLoadingState   = document.getElementById('loading-state');
            const mainContent        = document.getElementById('main-content');
            const footerLoadingState = document.getElementById('footer-loading-state');
            const footerContent      = document.getElementById('footer-content');
            if(mainLoadingState && mainContent){
                mainLoadingState.style.display = isLoading ? 'block' : 'none';
                mainContent.style.display = isLoading ? 'none' : 'block';
            }
            setTimeout(() => {
                isLoadingStateActive = false;
            }, 100); // Reset flag after a short delay
        }else 
        if(window.innerWidth >= 768){
            // On desktop, show content immediately
            const mainContent = document.getElementById('main-content');
            const footerContent = document.getElementById('footer-content');
            if (mainContent) mainContent.style.display = 'block';
            if (footerContent) footerContent.style.display = 'block';
        }
    }, 100); // Debounce for 100ms

    // Search shimmer template (mobile only)
    function renderSearchShimmer(count = 3){
        if(window.innerWidth < 768){
            const shimmerHtml = `
                <div class="w-full p-4 shimmer rounded-lg mb-2 md:hidden">
                    <div class="flex items-center">
                        <div class="w-16 h-16 shimmer rounded-lg mr-4"></div>
                        <div class="flex-1">
                            <div class="w-3/4 h-4 shimmer rounded mb-2"></div>
                            <div class="w-1/2 h-4 shimmer rounded"></div>
                        </div>
                    </div>
                </div>
            `;
            return Array(count).fill(shimmerHtml).join('');
        }
        return '';
    }

    // Detect when all images are loaded
    function checkImagesLoaded(callback){
        const images      = document.querySelectorAll('img.lazy');
        let loadedImages  = 0;
        const totalImages = images.length;
        if(totalImages === 0){
            callback();
            return;
        }
        function onImageLoad(){
            loadedImages++;
            if(loadedImages === totalImages){
                callback();
                // Clean up event listeners
                images.forEach((img) => {
                    img.removeEventListener('load', onImageLoad);
                    img.removeEventListener('error', onImageLoad);
                });
            }
        }
        images.forEach((img) => {
            if(img.complete){
                onImageLoad();
            }else{
                img.addEventListener('load', onImageLoad);
                img.addEventListener('error', onImageLoad); // Handle broken images
            }
        });
    }

    // Reset shimmer flag on page load
    $(window).on('load',function(){
        hasShownShimmer = false;
        toggleGlobalLoading(false); // Show main and footer content
    });

    // AJAX request handling
    const originalFetch = window.fetch;
    window.fetch = function (...args){
        if(window.innerWidth < 768 && !hasShownShimmer){
            toggleGlobalLoading(true); // Show shimmer for main and footer on mobile
        }
        return originalFetch
        .apply(this, args)
        .then((response) => {
            checkImagesLoaded(function(){
                toggleGlobalLoading(false); // Hide shimmer after images load
            });
            return response;
        })
        .catch((error) =>{
            toggleGlobalLoading(false);
            throw error;
        });
    };

    // ------------------------------------------
    // Swiper Initialization
    // ------------------------------------------
    if(typeof Swiper !== 'undefined'){

        // Desktop Category Swiper
        const desktopCategorySwiper = new Swiper('.category-swiper-desktop', {
            slidesPerView: 'auto',
            spaceBetween: 32,
            freeMode: true,
            grabCursor: true,
            touchRatio: 1,
            freeModeMomentum: true,
            mousewheel: { enabled: true, forceToAxis: true },
            direction: 'horizontal',
            rtl: document.querySelector('html').getAttribute('dir') === 'rtl'
        });
        
        // Mobile Category Swiper
        const mobileCategorySwiper = new Swiper('.category-swiper', {
            slidesPerView: 'auto',
            spaceBetween: 16,
            freeMode: true,
            grabCursor: true,
            touchRatio: 1,
            freeModeMomentum: true,
            mousewheel: { enabled: true, forceToAxis: true },
            direction: 'horizontal',
            rtl: document.querySelector('html').getAttribute('dir') === 'rtl'
        });
    
        // Product Swiper Initialization
        $('.product-swiper').each(function(){
            const $swiperEl = $(this);
            const swiperId  = $swiperEl.data('swiper-id');
            new Swiper(`[data-swiper-id="${swiperId}"]`,{
                slidesPerView: 2,
                spaceBetween: 16,
                breakpoints: {
                    640: { slidesPerView: 3, spaceBetween: 20 },
                    768: { slidesPerView: 4, spaceBetween: 24 },
                    1024: { slidesPerView: 5, spaceBetween: 24 }
                },
                navigation: {
                    nextEl: `.product-swiper[data-swiper-id="${swiperId}"] .swiper-button-next`,
                    prevEl: `.product-swiper[data-swiper-id="${swiperId}"] .swiper-button-prev`
                },
                pagination: {
                    el: `.product-swiper[data-swiper-id="${swiperId}"] .swiper-pagination`,
                    clickable: true
                },
                direction: 'horizontal',
                rtl: $('html').attr('dir') === 'rtl',
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: true
                }
            });
        });

        // Reels Swiper
        $('.reels-swiper').each(function(){
            const $swiperEl = $(this);
            const swiperId  = $swiperEl.data('swiper-id');
            new Swiper(`[data-swiper-id="${swiperId}"]`,{
                slidesPerView: 2,
                spaceBetween: 16,
                breakpoints: {
                    640: { slidesPerView: 3, spaceBetween: 20 },
                    768: { slidesPerView: 4, spaceBetween: 24 },
                    1024: { slidesPerView: 5, spaceBetween: 24 }
                },
                pagination: {
                    el: `.reels-swiper[data-swiper-id="${swiperId}"] .swiper-pagination-reels`,
                    clickable: true
                },
                direction: 'horizontal',
                rtl: $('html').attr('dir') === 'rtl',
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: true
                }
            });
        });

        // Reel Video Click Handler
        $('.reel-video-container').on('click', function() {
            const link = $(this).find('[data-link]').data('link');
            if(link){
                window.location.href = link;
            }
        });
    }else{
        console.error('Swiper.js is not loaded.');
    }

    // ------------------------------------------
    // UI Toggles & Dropdowns
    // ------------------------------------------

    $('#mobileSearchToggle').on('click', function(e){
        e.preventDefault();
        $('#mobileSearch').toggleClass('hidden');
    });

    $('.group').hover(
        function(){ $(this).find('.category-dropdown').removeClass('hidden'); },
        function(){ $(this).find('.category-dropdown').addClass('hidden'); }
    );

    $('#languageDropdownButton').on('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        $('#profileDropdownMenu').addClass('hidden');
        $('#languageDropdownMenu').toggleClass('hidden');
    });

    $('#profileDropdownButton').on('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        $('#languageDropdownMenu').addClass('hidden');
        $('#profileDropdownMenu').toggleClass('hidden');
    });

    // Close both dropdowns when clicking outside
    $(document).on('click', function(e){
        if(!$(e.target).closest('#languageDropdownButton, #languageDropdownMenu').length){
            $('#languageDropdownMenu').addClass('hidden');
        }
        if(!$(e.target).closest('#profileDropdownButton, #profileDropdownMenu').length){
            $('#profileDropdownMenu').addClass('hidden');
        }
    });
});

// ==============================================
// Helpers
// ==============================================

// Highlight selected size option
function selectSize(input){
    const $container = $(input).closest('.relative');
    const $sizes = $container.find('.size-option');
    $sizes.removeClass('bg-green-600 text-white');
    $(input).closest('label').addClass('bg-green-600 text-white');
}

// ------------------------------------------
// Offers Popup 
// ------------------------------------------
let currentSlide = 0;
let totalSlides  = 0;
let offersData   = [];
let autoAdvanceInterval = null;

// Function to show offers popup
window.showOffersPopup = function(){
    const offersPopupElement = document.getElementById('offersPopup');
    if(!offersPopupElement) return;
    
    // Don't check sessionStorage anymore - always show popup on page load
    // The popup will only be hidden when user manually closes it
    
    // Fetch active offers
    const offersActiveRoute = $('meta[name="offers-active-route"]').attr('content') || '/offers/active';
    fetch(offersActiveRoute, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data && data.data.length > 0) {
            offersData = data.data;
            totalSlides = offersData.length;
            renderSlides();
            offersPopupElement.classList.remove('hidden');
            
            // Start auto-advance if multiple slides
            if (totalSlides > 1) {
                startAutoAdvance();
            }
        }
    })
    .catch(error => {
        console.error('Error fetching offers:', error);
    });
}

// Function to render slides
function renderSlides(){
    const slidesContainer         = document.getElementById('slidesContainer');
    const indicatorsContainer     = document.getElementById('slideIndicators');
    if(!slidesContainer || !indicatorsContainer) return;
    slidesContainer.innerHTML     = '';
    indicatorsContainer.innerHTML = '';
    const imagesBasePath = $('meta[name="offers-images-path"]').attr('content') || '/images/offers';
    offersData.forEach((offer, index) => {
        // Create slide
        const slide = document.createElement('div');
        slide.className = 'min-w-full flex-shrink-0';
        slide.innerHTML = `
            <div class="relative">
                <img src="${imagesBasePath}/${offer.offer_image}" 
                    alt="${offer.title}" 
                    class="w-full h-64 md:h-96 object-cover">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                    <h3 class="text-white text-2xl font-bold mb-2">${offer.title}</h3>
                    ${offer.description ? `<p class="text-white text-sm">${offer.description}</p>` : ''}
                </div>
            </div>
        `;
        slidesContainer.appendChild(slide);
        // Create indicator
        const indicator     = document.createElement('button');
        indicator.className = `w-2 h-2 rounded-full transition-all ${index === 0 ? 'bg-white w-8' : 'bg-white bg-opacity-50'}`;
        indicator.onclick   = () => goToSlide(index);
        indicatorsContainer.appendChild(indicator);
    });
    
    // Show/hide navigation arrows based on number of slides
    if(totalSlides > 1){
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        if (prevBtn) prevBtn.classList.remove('hidden');
        if (nextBtn) nextBtn.classList.remove('hidden');
    }
}

// Function to start auto-advance
function startAutoAdvance(){
    // Clear any existing interval
    if (autoAdvanceInterval) {
        clearInterval(autoAdvanceInterval);
    }
    
    // Auto-advance slides every 5 seconds
    autoAdvanceInterval = setInterval(() => {
        const offersPopupElement = document.getElementById('offersPopup');
        if(offersPopupElement && !offersPopupElement.classList.contains('hidden') && totalSlides > 1){
            nextSlide();
        }
    }, 5000);
}

// Function to stop auto-advance
function stopAutoAdvance(){
    if (autoAdvanceInterval) {
        clearInterval(autoAdvanceInterval);
        autoAdvanceInterval = null;
    }
}

// Function to go to specific slide
function goToSlide(index){
    currentSlide = index;
    const slidesContainer = document.getElementById('slidesContainer');
    if (slidesContainer) {
        slidesContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
        updateIndicators();
    }
}

// Function to go to next slide
window.nextSlide = function(){
    currentSlide = (currentSlide + 1) % totalSlides;
    goToSlide(currentSlide);
}

// Function to go to previous slide
window.previousSlide = function(){
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    goToSlide(currentSlide);
}

// Function to update indicators
function updateIndicators(){
    const indicators = document.querySelectorAll('#slideIndicators button');
    indicators.forEach((indicator, index) => {
        if(index === currentSlide){
            indicator.classList.add('bg-white', 'w-8');
            indicator.classList.remove('bg-opacity-50');
        }else{
            indicator.classList.remove('w-8');
            indicator.classList.add('bg-opacity-50');
        }
    });
}

// Function to close popup
window.closeOffersPopup = function(){
    const offersPopupElement = document.getElementById('offersPopup');
    if(!offersPopupElement) return;
    
    // Stop auto-advance
    stopAutoAdvance();
    
    // Check if user is authenticated
    const isAuthenticated = document.querySelector('meta[name="user-authenticated"]')?.content === 'true';
    
    if (isAuthenticated) {
        // For authenticated users - remember they closed it (won't show again until logout)
        sessionStorage.setItem('offersPopupShown', 'true');
    }
    // For guests - don't store anything, popup will show again on next home page visit
    
    offersPopupElement.classList.add('hidden');
    currentSlide = 0;
}