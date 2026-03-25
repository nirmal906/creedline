<?php
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\{homeController, StockMonitorController, actionController, paymentController, colorController, rapidShypWebhookController, sizeController,sizeTypeController, comboOffersController, wishlistController, cartController, checkoutController, custCategoryController, HomeCustomController, AuthController, ModuleController, categoryController, SubCategoryController, ProductsController, CompanyInformationController, ModelController, VendorController, subProductsController, CouponController, TaxController, OrdersController ,configurationController, OffersController, PincodeOfferController, reviewController};
    use Illuminate\Support\Facades\{DB, Auth};

    # ADMIN LOGIN ROUTES
    Route::get('/admin', [authController::class, 'loginVerify'])->name('admin.dashboard');
    Route::post('/admin/login', [authController::class, 'login'])->name('admin.login');
    Route::get('/search-products', [ProductsController::class, 'search'])->name('search.products');
    Route::post('/language/switch', [actionController::class, 'switch'])->name('language.switch');
    Route::get('/offers/active', [OffersController::class, 'getActiveOffers'])->name('offers.active');
    Route::post('/auth/send-otp', [AuthController::class, 'sendMobileOtp'])->name('auth.send-otp');
    Route::post('/auth/verify-otp', [AuthController::class, 'verifyOtp'])->name('auth.verify-otp');
    Route::post('/auth/resend-otp', [AuthController::class, 'resendOtp'])->name('auth.resend-otp');

    # PROTECTED ADMIN ROUTES
    Route::middleware(['AdminMiddleware'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [actionController::class, 'dashboardView'])->name('admin.dashboard.view');
        Route::get('/login', [authController::class, 'logout'])->name('admin.logout');

        // Combo Offers Routes
        Route::get('/combo-offers', [comboOffersController::class, 'index'])->name('admin.combo.offers');
        Route::post('/combo-offers/table', [comboOffersController::class, 'datatable'])->name('admin.combo-offers.table');
        Route::post('/combo-offers/save', [comboOffersController::class, 'save'])->name('admin.combo-offers.save');
        Route::post('/combo-offers/edit', [comboOffersController::class, 'edit'])->name('admin.combo-offers.edit');
        Route::post('/combo-offers/delete', [comboOffersController::class, 'delete'])->name('admin.combo-offers.delete');
        Route::get('/combo-offers/subcategories', [comboOffersController::class, 'getSubcategories'])->name('admin.combo.subcategories');
        Route::get('/combo-offers/products-filtered', [comboOffersController::class, 'productsFiltered'])->name('admin.combo.products.filtered');
        Route::get('/combo/product/variants', [comboOffersController::class, 'getProductVariants'])->name('admin.combo.product.variants');
        Route::get('/combo/variant/sizes', [comboOffersController::class, 'getVariantSizes'])->name('admin.combo.variant.sizes');
 
        # Reviews Management
        Route::get('/reviews', [reviewController::class, 'index'])->name('admin.reviews');
        Route::post('/reviews/table', [reviewController::class, 'datatable'])->name('admin.reviews.table');
        Route::post('/reviews/approve', [reviewController::class, 'approve'])->name('admin.reviews.approve');
        Route::post('/reviews/reject', [reviewController::class, 'reject'])->name('admin.reviews.reject');

        # Offers
        Route::get('/offers', [OffersController::class, 'index'])->name('admin.offers');
        Route::post('/offers/table', [OffersController::class, 'datatable'])->name('admin.offers.table');
        Route::post('/offers/save', [OffersController::class, 'save'])->name('admin.offers.save');
        Route::post('/offers/edit', [OffersController::class, 'edit'])->name('admin.offers.edit');
        Route::post('/offers/delete', [OffersController::class, 'delete'])->name('admin.offers.delete');
        Route::post('/offers/toggle', [OffersController::class, 'toggleStatus'])->name('admin.offers.toggle');

        // Pincode Offers
        Route::get('/pincode-offers', [PincodeOfferController::class, 'index'])->name('admin.pincode.offers');
        Route::post('/pincode-offers/table', [PincodeOfferController::class, 'datatable'])->name('admin.pincode.offers.table');
        Route::post('/pincode-offers/save', [PincodeOfferController::class, 'save'])->name('admin.pincode.offers.save');
        Route::post('/pincode-offers/edit', [PincodeOfferController::class, 'edit'])->name('admin.pincode.offers.edit');
        Route::post('/pincode-offers/delete', [PincodeOfferController::class, 'delete'])->name('admin.pincode.offers.delete');
        Route::post('/pincode-offers/toggle', [PincodeOfferController::class, 'toggleStatus'])->name('admin.pincode.offers.toggle');
        Route::get('/pincode-offers/search', [PincodeOfferController::class, 'searchPincode'])->name('admin.pincode.offers.search');

        // colors 
        Route::get('/colors', [colorController::class, 'index'])  ->name('admin.colors.index');
        Route::post('/colors/table', [colorController::class, 'datatable'])->name('admin.colors.table');
        Route::post('/colors/save', [colorController::class, 'save'])     ->name('admin.colors.save');
        Route::post('/colors/edit', [colorController::class, 'edit'])     ->name('admin.colors.edit');
        Route::post('/colors/delete', [colorController::class, 'delete'])   ->name('admin.colors.delete');
        Route::post('/colors/toggle',[colorController::class, 'toggleStatus'])   ->name('admin.colors.toggleStatus');

        Route::get('/size-types', [sizeTypeController::class, 'index'])->name('admin.sizetypes.index');
        Route::post('/size-types/table', [sizeTypeController::class, 'datatable'])->name('admin.sizetypes.table');
        Route::post('/size-types/save', [sizeTypeController::class, 'save'])->name('admin.sizetypes.save');
        Route::post('/size-types/edit', [sizeTypeController::class, 'edit'])->name('admin.sizetypes.edit');
        Route::post('/size-types/delete', [sizeTypeController::class, 'delete'])->name('admin.sizetypes.delete');

        # Sizes
        Route::get('/size-types/{sizeType}/sizes', [sizeController::class, 'index'])->name('admin.size.index');
        Route::post('/size/table', [sizeController::class, 'datatable'])->name('admin.size.table');
        Route::post('/size/save', [sizeController::class, 'save'])->name('admin.size.save');
        Route::post('/size/edit', [sizeController::class, 'edit'])->name('admin.size.edit');
        Route::post('/size/delete', [sizeController::class, 'delete'])->name('admin.size.delete');

        # Category
        Route::get('/category', [categoryController::class, 'index'])->name('admin.category');
        Route::post('/category/table', [categoryController::class, 'datatable'])->name('admin.category.table');
        Route::post('/category/save', [categoryController::class, 'save'])->name('admin.category.save');
        Route::post('/category/edit', [categoryController::class, 'edit'])->name('admin.category.edit');
        Route::post('/category/delete', [categoryController::class, 'delete'])->name('admin.category.delete');

        # Subcategory
        Route::get('/subCategory', [SubCategoryController::class, 'index'])->name('admin.subCategory');
        Route::post('/subCategory/table', [SubCategoryController::class, 'datatable'])->name('admin.subCategory.table');
        Route::post('/subCategory/save', [SubCategoryController::class, 'save'])->name('admin.subCategory.save');
        Route::post('/subCategory/edit', [SubCategoryController::class, 'edit'])->name('admin.subCategory.edit');
        Route::post('/subCategory/delete', [SubCategoryController::class, 'delete'])->name('admin.subCategory.delete');

        # Contactus
        Route::get('/contactus',function(){
            return view('admin.contactus.contactus');
        })->name('admin.contactus');
        Route::post('/contactus/table', [actionController::class, 'contactusDatatable'])->name('admin.contactus.table');
        Route::post('/contactus/details', [actionController::class, 'getContactDetails'])->name('admin.contactus.details');

        # Products
        Route::get('/products', [ProductsController::class, 'index'])->name('admin.products');
        Route::post('/products/get-subcategory', [ProductsController::class, 'getSubCategory'])->name('get.subcategory');
        Route::post('/products/table', [ProductsController::class, 'datatable'])->name('admin.products.table');
        Route::post('/products/save', [ProductsController::class, 'save'])->name('admin.products.save');
        Route::post('/products/edit', [ProductsController::class, 'edit'])->name('admin.products.edit');
        Route::post('/products/delete', [ProductsController::class, 'delete'])->name('admin.products.delete');
        Route::post('/products/colors-sizes', [ProductsController::class, 'getColorsAndSizes'])->name('admin.products.colors-sizes');
        Route::post('/products/bulk-upload', [ProductsController::class, 'bulkUpload'])->name('admin.products.bulk-upload');
        Route::post('/products/remove-product-image', [ProductsController::class, 'removeProductImage'])->name('admin.products.remove-product-image');
        Route::post('/products/remove-variant-image', [ProductsController::class, 'removeVariantImage'])->name('admin.products.remove-variant-image');

        # StockMonitor
        Route::get('/stock-monitor',[StockMonitorController::class, 'index'])->name('admin.stock-monitor.index');
        Route::post('/stock-monitor/data',[StockMonitorController::class, 'getData'])->name('admin.stock-monitor.data');
        Route::get('/stock-monitor/categories',[StockMonitorController::class, 'getCategories'])->name('admin.stock-monitor.categories');

        # Model
        Route::get('/model', [ModelController::class, 'index'])->name('admin.model');
        Route::post('/model/table', [ModelController::class, 'datatable'])->name('admin.model.table');
        Route::post('/model/save', [ModelController::class, 'save'])->name('admin.model.save');
        Route::post('/model/edit', [ModelController::class, 'edit'])->name('admin.model.edit');
        Route::post('/model/delete', [ModelController::class, 'delete'])->name('admin.model.delete');

        # Vendors
        Route::get('/vendor', [VendorController::class, 'index'])->name('admin.vendor');
        Route::post('/vendor/table', [VendorController::class, 'datatable'])->name('admin.vendor.table');
        Route::post('/vendor/save', [VendorController::class, 'save'])->name('admin.vendor.save');
        Route::post('/vendor/edit', [VendorController::class, 'edit'])->name('admin.vendor.edit');
        Route::post('/vendor/delete', [VendorController::class, 'delete'])->name('admin.vendor.delete');

        # Subproducts
        Route::get('/subProducts', [subProductsController::class, 'index'])->name('admin.subProducts');
        Route::post('/subProducts/table', [subProductsController::class, 'datatable'])->name('admin.subProducts.table');
        Route::post('/subProducts/save', [subProductsController::class, 'save'])->name('admin.subProducts.save');
        Route::post('/subProducts/edit', [subProductsController::class, 'edit'])->name('admin.subProducts.edit');
        Route::post('/subProducts/delete', [subProductsController::class, 'delete'])->name('admin.subProducts.delete');

        # Coupon
        Route::get('/coupon', [CouponController::class, 'index'])->name('admin.coupon');
        Route::post('/coupon/table', [CouponController::class, 'datatable'])->name('admin.coupon.table');
        Route::post('/coupon/save', [CouponController::class, 'save'])->name('admin.coupon.save');
        Route::post('/coupon/edit', [CouponController::class, 'edit'])->name('admin.coupon.edit');
        Route::post('/coupon/delete', [CouponController::class, 'delete'])->name('admin.coupon.delete');

        # Tax
        Route::get('/tax', [TaxController::class, 'index'])->name('admin.tax');
        Route::post('/tax/table', [TaxController::class, 'datatable'])->name('admin.tax.table');
        Route::post('/tax/save', [TaxController::class, 'save'])->name('admin.tax.save');
        Route::post('/tax/edit', [TaxController::class, 'edit'])->name('admin.tax.edit');
        Route::post('/tax/delete', [TaxController::class, 'delete'])->name('admin.tax.delete');

        # Orders
        Route::get('/orders', [OrdersController::class,'index'])->name('admin.orders');
        Route::get('/ordersDetail/{id}', [OrdersController::class,'orderDetails'])->name('admin.orders.detail');
        Route::post('/markAsPaid', [OrdersController::class,'markAsPaid'])->name('admin.orders.markAsPaid');
        Route::post('/confirmOrder', [OrdersController::class,'confirmOrder'])->name('admin.orders.confirmOrder');
        Route::post('/orders/change-status', [OrdersController::class, 'changeOrderStatus'])->name('admin.orders.changeOrderStatus');
        Route::get('/orders/{order_id}/invoice', [OrdersController::class, 'downloadInvoice'])->name('admin.orders.invoice');
        Route::post('/orders/table', [OrdersController::class,'datatable'])->name('admin.orders.table');
        Route::get('/orders/export', [OrdersController::class, 'exportOrders'])->name('admin.orders.export');
                
        # Configuration
        Route::get('/configuration', [ConfigurationController::class, 'index'])->name('admin.configuration');
        Route::post('/configuration/save', [ConfigurationController::class, 'save'])->name('admin.configuration.save');
        Route::post('/configuration/save-privacy', [ConfigurationController::class, 'savePrivacy'])->name('admin.configuration.privacy-policy');
        Route::post('/configuration/refund-privacy', [ConfigurationController::class, 'saveRefund'])->name('admin.configuration.refund-policy');
        Route::post('/configuration/terms', [ConfigurationController::class, 'saveTerms'])->name('admin.configuration.terms');
        Route::post('/configuration/aboutus', [ConfigurationController::class, 'saveAbout'])->name('admin.configuration.aboutus');

        # Customize home page
        Route::get('/home-configuration', [HomeCustomController::class, 'index'])->name('home.config');
        Route::post('/home-configuration/company', [HomeCustomController::class, 'saveCompanyInformation'])->name('updateCompanyData');
        Route::post('/home-configuration/update-hero', [HomeCustomController::class, 'saveHeroSection'])->name('updateHeroSection');
        Route::post('/home-configuration/sections/save', [HomeCustomController::class, 'saveProductSection'])->name('updateProductSection');
        Route::post('/home-configuration/sections/update-order', [HomeCustomController::class, 'updateSectionOrder'])->name('updateSectionOrder');
        Route::delete('/home-configuration/sections/delete/{id}', [HomeCustomController::class, 'deleteSection'])->name('deleteSection');
        Route::get('/home-configuration/sections/{id}', [HomeCustomController::class, 'getSection'])->name('getSection');
        Route::post('/home-configuration/update-banner', [HomeCustomController::class, 'saveBannerSection'])->name('updateBannerSection');
        Route::post('/home-configuration/update-reels', [HomeCustomController::class, 'saveReelsSection'])->name('updateReelsSection');
        Route::post('/home-configuration/update-category', [HomeCustomController::class, 'saveCategorySection'])->name('updateCategorySection');
        Route::post('/home-configuration/update-subcategory', [HomeCustomController::class, 'saveSubcategorySection'])->name('updateSubcategorySection');
        Route::post('/home-configuration/update-footer', [HomeCustomController::class, 'saveFooterSection'])->name('updateFooterSection');
        Route::post('/home-configuration/update-homepage-section-order', [HomeCustomController::class, 'updateHomepageSectionOrder'])->name('updateHomepageSectionOrder');
        Route::post('/home-configuration/toggle-section-status', [HomeCustomController::class, 'toggleSectionStatus'])->name('toggleSectionStatus');
        Route::post('/home-configuration/save-store', [HomeCustomController::class, 'saveStore'])->name('saveStore');
        Route::get('/home-configuration/get-store/{id}', [HomeCustomController::class, 'getStore'])->name('getStore');
        Route::delete('/home-configuration/delete-store/{id}', [HomeCustomController::class, 'deleteStore'])->name('deleteStore');
    });

    # MODULE ROUTES
    Route::get('/modules/create', [ModuleController::class, 'create'])->name('modules.create');
    Route::post('/modules', [ModuleController::class, 'store'])->name('modules.store');
    Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');

    // WebView hits this URL FIRST when the app opens.
    // It sets session(['app_source' => 'mobile']) and redirects to home.
    // Your mobile team just needs to change the WebView's start URL to this.
    Route::get('/set-app-source', [checkoutController::class, 'setAppSource'])->name('set.app.source');

    // Optional: clear the mobile session flag (e.g., on logout or WebView destroy)
    Route::get('/clear-app-source', [checkoutController::class, 'clearAppSource'])->name('clear.app.source');


    # PAYMENT ROUTES (RAZORPAY)
    Route::middleware(['auth'])->group(function(){
        # Account deletion with OTP verification
        Route::post('/account/delete/request', [AuthController::class, 'requestAccountDeletion'])->name('account.delete.request');
        Route::post('/account/delete/verify', [AuthController::class, 'verifyAndDeleteAccount'])->name('account.delete.verify');
        Route::post('/payment/initiate', [paymentController::class, 'initiatePayment'])->name('payment.initiate');
        Route::post('/payment/verify', [paymentController::class, 'verifyPayment'])->name('payment.verify');
        Route::post('/order/complete-razorpay', [checkoutController::class, 'completeRazorpayOrder'])->name('order.complete.razorpay');
    });

    // RAZORPAY WEBHOOK 
    Route::post('/rapidshyp/webhook/tracking', [rapidShypWebhookController::class, 'handleTrackingUpdate'])->name('rapidshyp.webhook.tracking');

    # CUSTOMER ROUTES
    Route::post('/reviews/submit', [reviewController::class, 'store'])->name('reviews.submit');
    Route::post('/reviews/{id}/helpful', [reviewController::class, 'markHelpful'])->name('reviews.helpful');
    Route::get('/reviews/product/{id}', [reviewController::class, 'getProductReviews'])->name('reviews.product');
    Route::get('/reviews/user', [reviewController::class, 'getUserReviews'])->name('reviews.user');
    Route::put('/reviews/{id}', [reviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{id}', [reviewController::class, 'destroy'])->name('reviews.delete');
    Route::post('/reviews/check-existing', [reviewController::class, 'checkExistingReviews'])->name('reviews.check.existing');

    Route::get('/privacy-policy', [actionController::class, 'privacyPolicy'])->name('privacy-policy');
    Route::get('/refund-policy', [actionController::class, 'saveRefund'])->name('refund-policy');
    Route::get('/terms', [actionController::class, 'saveTerms'])->name('terms');
    Route::get('/aboutus', [actionController::class, 'showAbout'])->name('aboutus');
    Route::get('/stores', [actionController::class, 'stores'])->name('stores');
    Route::post('/contactus', [actionController::class, 'saveContactus'])->name('submitContactus');
    Route::get('/contactus',function(){
        return view('contactus');
    })->name('contactus');
    Route::get('/', [homeController::class, 'index'])->name('home');
    Route::get('/home/profile', [actionController::class, 'custProfile'])->name('custProfile');
    Route::post('/home/custSubmit', [actionController::class, 'custSubmit'])->name('custSubmit');
    Route::get('/wishlist', [wishlistController::class, 'index'])->name('wishlist');
    Route::get('/cart', [cartController::class, 'index'])->name('cart');
    Route::post('/cart/update-size', [CartController::class, 'updateCartSize'])->name('cart.updateSize');
    Route::post('/cart/update-quantity', [CartController::class, 'addQuantitycart'])->name('cart.addQuantitycart');
    Route::post('/cart/change-variant', [cartController::class, 'changeVariant'])->name('cart.changeVariant');
    Route::post('/addQuantitycart',[custCategoryController::class, 'addQuantitycart'])->name('addQuantitycart');
    // Combo offer routes
    Route::post('/combo/add-to-cart', [custCategoryController::class, 'addComboToCart'])->name('combo.addToCart');
    Route::post('/combo/remove-from-cart', [custCategoryController::class, 'removeComboFromCart'])->name('combo.removeFromCart');
    Route::post('/addSize',[custCategoryController::class, 'addSize'])->name('addSize');
    Route::get('/checkout', [checkoutController::class, 'index'])->name('checkout');
    Route::get('/filter-products', [custCategoryController::class, 'filterProducts'])->name('filter.products');
    Route::post('/address/update', [actionController::class, 'updateAddress'])->name('address.update');
    Route::post('/address/edit', [actionController::class, 'editAddress'])->name('address.edit');
    Route::post('/address/delete', [actionController::class, 'deleteAddress'])->name('address.delete');
    Route::post('/order/place', [checkoutController::class, 'orderPlacement'])->name('order.place');
    Route::post('/order/pincode/offer', [checkoutController::class, 'checkPincodeOffer'])->name('check.pincode.offer');
    Route::get('/order/details/{id}', [actionController::class, 'getOrderDetails'])->name('order.details');
    Route::post('/apply-coupon', [checkoutController::class, 'applyCoupon'])->name('apply.coupon');
    Route::get('/category', [custCategoryController::class, 'index'])->name('category');
    Route::get('/home/hero-slides', function () {
        $slides = DB::table('heroslidesform')->where('status', 1)->get()->map(fn($slide) => [
            'device' => $slide->device,
            'path' => asset('images/hero/' . $slide->path)
        ]);
        return response()->json($slides);
    });
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
    Route::post('/store-otp-session', [AuthController::class, 'storeOtpMobile'])->name('otp.store');
    Route::post('/store-otp-session-email', [AuthController::class, 'storeOtpEmail'])->name('otp.storeEmail');
    Route::post('/send-otp', [AuthController::class, 'sendOtp']);
    Route::post('sendOtpMail', [AuthController::class, 'sendOtpMail'])->name('sendOtpMail');
    Route::post('checkOtpMail', [AuthController::class, 'checkOtpMail'])->name('checkOtpMail');
    Route::post('/addToCart', [custCategoryController::class, 'addToCart'])->name('product.addToCart');
    Route::post('/removeCart', [custCategoryController::class, 'removeCart'])->name('product.removeCart');
    Route::post('/addTowish', [custCategoryController::class, 'addToWishlist'])->name('product.addToWishlist');
    Route::get('/{category}', [CustCategoryController::class, 'show'])->name('category.show');
    Route::get('/{category}/{subcategory}', [CustCategoryController::class, 'specific'])->name('subcategory.specific');
    Route::get('/{category}/{subcategory}/{product}', [CustCategoryController::class, 'productDetails'])->name('category.productDetails');
?>