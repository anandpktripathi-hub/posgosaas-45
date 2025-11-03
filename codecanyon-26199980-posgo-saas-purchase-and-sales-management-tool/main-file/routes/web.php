<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\NotificationTemplatesController;
use App\Http\Controllers\IyziPayController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__ . '/auth.php';
// Cache Clearfhomes
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    //Artisan::call('view:clear');
    //Artisan::call('cache:clear');
    //Artisan::call('route:clear');
    //Artisan::call('config:clear');
    //Artisan::call('config:cache');
    Artisan::call('optimize:clear');
    //Artisan::call('cache:clear');

    return redirect()->back()->with('success', __('Cache cleared successfully.'));
})->name('cache');


Route::get('/purchase/invoice/{id}/', [ReportController::class, 'purchaseLink'])->name('purchase.link.copy');
Route::get('/sale/invoice/{id}/', [ReportController::class, 'saleLink'])->name('sale.link.copy');


Route::get('/', [HomeController::class, 'index'])->name('homes')->middleware(['XSS']);

Route::get('/verify-email/{lang?}', [EmailVerificationPromptController::class, 'showverifyform'])->middleware(['XSS', 'auth'])
    ->name('verifications.notice');

Route::group(['middleware' => ['verified']], function () {

    Route::get('/dashboard', [HomeController::class, 'index'])->name('home')->middleware(['XSS']);


    Route::get('/change/mode', ['as' => 'change.mode', 'uses' => 'HomeController@changeMode']);

    // Webhook
    Route::resource('webhook', WebhookController::class);


    Route::resource('roles', RoleController::class)->middleware(['auth', 'XSS']);


    // Route::resource('permissions', 'PermissionController')->middleware(['auth', 'XSS']);
    Route::resource('permissions', PermissionController::class)->middleware(['auth', 'XSS']);


    Route::get('checkusertype', [UserController::class, 'checkUserType'])->name('user.type')->middleware(['auth', 'XSS']);
    Route::get('profile', [UserController::class, 'displayProfile'])->name('profile.display')->middleware(['auth', 'XSS']);
    Route::post('upload', [UserController::class, 'uploadProfile'])->name('profile.upload')->middleware(['auth', 'XSS']);
    Route::post('update-password', [UserController::class, 'updatePassword'])->name('update.password')->middleware(['auth', 'XSS']);
    Route::delete('deleteprofile', [UserController::class, 'deleteProfile'])->name('profile.delete')->middleware(['auth', 'XSS']);
    Route::patch('changeuserstatus/{id}', [UserController::class, 'changeUserStatus'])->name('user.status')->middleware(['auth', 'XSS']);

    Route::get('user/{id}/plan', [UserController::class, 'upgradePlan'])->name('plan.upgrade')->middleware(['auth', 'XSS']);
    Route::get('user/{id}/plan/{pid}', [UserController::class, 'activePlan'])->name('plan.active')->middleware(['auth', 'XSS']);



    Route::resource('users', UserController::class)->middleware(['auth', 'XSS']);

    Route::get('search-customers/{search?}', [CustomerController::class, 'searchCustomers'])->name('search.customers')->middleware(['auth', 'XSS']);
    Route::get('get-customer-email/{search?}', [CustomerController::class, 'getCustomerEmail'])->name('get.customer.email')->middleware(['auth', 'XSS']);

    // Route::get('search-customers/{search?}', 'CustomerController@searchCustomers')->name('search.customers')->middleware(['auth', 'XSS']);
    // Route::get('get-customer-email/{search?}', 'CustomerController@getCustomerEmail')->name('get.customer.email')->middleware(['auth', 'XSS']);

    Route::resource('customers', CustomerController::class)->middleware(['auth', 'XSS']);

    Route::get('search-vendors/{search?}', [VendorController::class, 'searchVendors'])->name('search.vendors')->middleware(['auth', 'XSS']);
    // Route::get('search-vendors/{search?}', 'VendorController@searchVendors')->name('search.vendors')->middleware(['auth', 'XSS']);
    Route::resource('vendors', VendorController::class)->middleware(['auth', 'XSS']);

    Route::get('get-branches', [BranchController::class, 'getBranches'])->name('get.branches')->middleware(['auth', 'XSS']);
    // Route::get('get-branches', 'BranchController@getBranches')->name('get.branches')->middleware(['auth', 'XSS']);
    Route::resource('branches', BranchController::class)->middleware(['auth', 'XSS']);

    Route::resource('branchsalestargets', BranchSalesTargetController::class)->middleware(['auth', 'XSS']);

    Route::resource('taxes', TaxController::class)->middleware(['auth', 'XSS']);

    Route::resource('units', UnitController::class)->middleware(['auth', 'XSS']);

    Route::get('add-to-cart/{id}/{session}', [ProductController::class, 'addToCart'])->middleware(['XSS']);
    Route::patch('update-cart', [ProductController::class, 'updateCart'])->middleware(['XSS']);
    Route::delete('remove-from-cart', [ProductController::class, 'removeFromCart'])->middleware(['XSS']);
    Route::post('empty-cart', [ProductController::class, 'emptyCart'])->name('empty-cart')->middleware(['XSS']);
    Route::get('name-search-products', [ProductController::class, 'searchProductsByName'])->name('name.search.products')->middleware(['XSS']);
    Route::get('search-products', [ProductController::class, 'searchProducts'])->name('search.products')->middleware(['XSS']);
    Route::get('search-products-sku', [ProductController::class, 'searchProductsSku'])->name('search.products.sku')->middleware(['XSS']);


    //barcode
    Route::get('setting/product', [ProductController::class, 'setting'])->name('product.setting')->middleware(['auth', 'XSS']);
    Route::post('barcode/settings', [ProductController::class, 'BarcodesettingStore'])->name('barcode.setting');
    Route::any('product-receipt', [ProductController::class, 'receipt'])->name('product.receipt')->middleware(['auth', 'XSS']);
    Route::get('print/product', [ProductController::class, 'printBarcode'])->name('product.print')->middleware(['auth', 'XSS']);



    // Route::get('add-to-cart/{id}/{session}', 'ProductController@addToCart')->middleware(['auth', 'XSS']);
    // Route::patch('update-cart', 'ProductController@updateCart')->middleware(['auth', 'XSS']);
    // Route::delete('remove-from-cart', 'ProductController@removeFromCart')->middleware(['auth', 'XSS']);
    // Route::post('empty-cart', 'ProductController@emptyCart')->middleware(['auth', 'XSS']);
    // Route::get('name-search-products', 'ProductController@searchProductsByName')->name('name.search.products')->middleware(['auth', 'XSS']);
    // Route::get('search-products', 'ProductController@searchProducts')->name('search.products')->middleware(['auth', 'XSS']);

    Route::get('product-categories', [CategoryController::class, 'getProductCategories'])->name('product.categories')->middleware(['XSS']);
    // Route::get('product-categories', 'CategoryController@getProductCategories')->name('product.categories')->middleware(['auth', 'XSS']);

    Route::resource('products', ProductController::class)->middleware(['auth', 'XSS']);


    Route::resource('categories', CategoryController::class)->middleware(['auth', 'XSS']);

    Route::resource('brands', BrandController::class)->middleware(['auth', 'XSS']);


    Route::get('purchased-invoice/{id}', [PurchaseController::class, 'purchasedInvoice'])->name('purchased.invoice');
    Route::get('purchased-invoices/preview/{template}/{color}', [PurchaseController::class, 'previewPurchasedInvoice'])->name('purchased.invoice.preview')->middleware(['auth', 'XSS']);
    Route::get('purchased-invoices/{id}/get_invoice', [PurchaseController::class, 'printPurchaseInvoice'])->name('get.purchased.invoice');

    Route::get('purchased-items', [PurchaseController::class, 'purchasedItems'])->name('purchased.items')->middleware(['auth', 'XSS']);


    Route::resource('purchases', PurchaseController::class)->middleware(['auth', 'XSS']);

    Route::get('selled-invoice/{id}', [SaleController::class, 'selledInvoice'])->name('selled.invoice');
    Route::get('selled-invoices/preview/{template}/{color}', [SaleController::class, 'previewSelledInvoice'])->name('selled.invoice.preview')->middleware(['auth', 'XSS']);

    Route::get('sales-invoices/{id}/get_invoice', [SaleController::class, 'printSaleInvoice'])->name('get.sales.invoice')->middleware(['XSS']);
    Route::get('sales-items', [SaleController::class, 'salesItems'])->name('sales.items')->middleware(['auth', 'XSS']);

    Route::resource('sales', SaleController::class)->middleware(['auth', 'XSS']);




    //sale payment print
    Route::get('print/sale', [SaleController::class, 'print'])->name('sale.print')->middleware(['auth', 'XSS']);
    //Route::get('sale_receipt', [SaleController::class, 'receipt'])->name('sale.receipt')->middleware(['auth', 'XSS']);


    Route::get('returned-items', [ProductsReturnController::class, 'returnedItems'])->name('returned.items')->middleware(['auth', 'XSS']);
    // Route::get('returned-items', 'ProductsReturnController@returnedItems')->name('returned.items')->middleware(['auth', 'XSS']);
    Route::resource('productsreturn', ProductsReturnController::class)->middleware(['auth', 'XSS']);


    Route::get('quotation-items', [QuotationController::class, 'quotationItems'])->name('quotation.items')->middleware(['auth', 'XSS']);
    Route::get('quotation-invoice/{id}', [QuotationController::class, 'quotationInvoice'])->name('quotation.invoice');
    Route::get('quotation-invoices/{id}/get_invoice', [QuotationController::class, 'printQuotationInvoice'])->name('get.quotation.invoice')->middleware(['auth', 'XSS']);
    Route::patch('changequotationstatus/{id}', [QuotationController::class, 'changeQuotationStatus'])->name('update.quotation.status')->middleware(['auth', 'XSS']);
    Route::patch('resendquotation', [QuotationController::class, 'resendQuotation'])->name('resend.quotation')->middleware(['auth', 'XSS']);
    Route::get('quotation-invoices/preview/{template}/{color}', [QuotationController::class, 'previewQuotationInvoice'])->name('quotation.invoice.preview')->middleware(['auth', 'XSS']);
    Route::resource('quotations', QuotationController::class)->middleware(['auth', 'XSS']);



    Route::get(
        '/invoice/pay/{invoice}',
        [
            'as' => 'pay.invoice',
            'uses' => 'PurchaseController@payinvoice',
        ]
    );

    Route::get('invoice-filter', [ReportController::class, 'invoiceFilter'])->name('invoice.filter')->middleware(['auth', 'XSS']);
    // Route::get('invoice-filter', 'ReportController@invoiceFilter')->name('invoice.filter')->middleware(['auth', 'XSS']);

    Route::get('show-purchase-invoice/{id}', [ReportController::class, 'showPurchaseInvoice'])->name('show.purchase.invoice')->middleware(['auth', 'XSS']);
    // Route::get('show-purchase-invoice/{id}', 'ReportController@showPurchaseInvoice')->name('show.purchase.invoice')->middleware(['auth', 'XSS']);
    Route::get('purchase-invoice/{id}/edit', [ReportController::class, 'editPurchaseInvoice'])->name('edit.purchase.invoice')->middleware(['auth', 'XSS']);
    // Route::get('purchase-invoice/{id}/edit', 'ReportController@editPurchaseInvoice')->name('edit.purchase.invoice')->middleware(['auth', 'XSS']);
    Route::get('reports/purchases', [ReportController::class, 'reportsPurchases'])->name('reports.purchases')->middleware(['auth', 'XSS']);


    Route::get('show-sell-invoice/{id}', [ReportController::class, 'showSellInvoice'])->name('show.sell.invoice')->middleware(['auth', 'XSS']);
    // Route::get('show-sell-invoice/{id}', 'ReportController@showSellInvoice')->name('show.sell.invoice')->middleware(['auth', 'XSS']);
    Route::get('sale-invoice/{id}/edit', [ReportController::class, 'editSaleInvoice'])->name('edit.sale.invoice')->middleware(['auth', 'XSS']);
    // Route::get('sale-invoice/{id}/edit', 'ReportController@editSaleInvoice')->name('edit.sale.invoice')->middleware(['auth', 'XSS']);
    Route::get('reports/sales', [ReportController::class, 'reportsSales'])->name('reports.sales')->middleware(['auth', 'XSS']);
    // Route::get('reports/sales', [ReportController::class,'reportsSales'])->name('reports.sales')->middleware(['auth','XSS']);

    Route::get('product-stock-analysis', [ReportController::class, 'productStockAnalysisView'])->name('product.stock.analysis')->middleware(['auth', 'XSS']);
    Route::get('filter-stock-analysis', [ReportController::class, 'productStockAnalysisFilter'])->name('product.stock.analysis.filter')->middleware(['auth', 'XSS']);

    Route::get('product-category-analysis', [ReportController::class, 'productCategoryAnalysisView'])->name('product.category.analysis')->middleware(['auth', 'XSS']);
    Route::get('filter-category-analysis', [ReportController::class, 'productCategoryAnalysisFilter'])->name('product.category.analysis.filter')->middleware(['auth', 'XSS']);

    Route::get('product-brand-analysis', [ReportController::class, 'productBrandAnalysisView'])->name('product.brand.analysis')->middleware(['auth', 'XSS']);
    Route::get('filter-brand-analysis', [ReportController::class, 'productBrandAnalysisFilter'])->name('product.brand.analysis.filter')->middleware(['auth', 'XSS']);

    Route::get('product-tax-analysis', [ReportController::class, 'productTaxAnalysisView'])->name('product.tax.analysis')->middleware(['auth', 'XSS']);
    Route::get('filter-purchase-tax-analysis', [ReportController::class, 'productPurchaseTaxAnalysisFilter'])->name('product.purchase.tax.analysis.filter')->middleware(['auth', 'XSS']);

    Route::get('ilter-sale-tax-analysis', [ReportController::class, 'productSaleTaxAnalysisFilter'])->name('product.sale.tax.analysis.filter')->middleware(['auth', 'XSS']);

    Route::get('expense-analysis', [ReportController::class, 'expenseAnalysisView'])->name('expense.analysis')->middleware(['auth', 'XSS']);
    Route::get('filter-expense-analysis', [ReportController::class, 'expenseAnalysisFilter'])->name('expense.analysis.filter')->middleware(['auth', 'XSS']);


    Route::get('customer-sales-analysis', [ReportController::class, 'customerSalesAnalysisView'])->name('customer.sales.analysis')->middleware(['auth', 'XSS']);
    Route::get('filter-customer-sales-analysis', [ReportController::class, 'customerSalesAnalysisFilter'])->name('customer.sales.analysis.filter')->middleware(['auth', 'XSS']);

    Route::get('vendor-purchased-analysis', [ReportController::class, 'vendorPurchasedAnalysisView'])->name('vendor.purchased.analysis')->middleware(['auth', 'XSS']);
    Route::get('filter-vendor-purchased-analysis', [ReportController::class, 'vendorPurchasedAnalysisFilter'])->name('vendor.purchased.analysis.filter')->middleware(['auth', 'XSS']);


    Route::get('purchased-daily-analysis', [ReportController::class, 'purchasedDailyAnalysisView'])->name('purchased.daily.analysis')->middleware(['auth', 'XSS']);
    Route::get('purchased-monthly-analysis', [ReportController::class, 'purchasedMonthlyAnalysisView'])->name('purchased.monthly.analysis')->middleware(['auth', 'XSS']);
    Route::get('filter-purchased-daily-chart', [ReportController::class, 'purchasedDailyChartFilter'])->name('purchased.daily.chart.filter')->middleware(['auth', 'XSS']);
    Route::get('filter-purchased-monthly-chart', [ReportController::class, 'purchasedMonthlyChartFilter'])->name('purchased.monthly.chart.filter')->middleware(['auth', 'XSS']);




    Route::get('sold-daily-analysis', [ReportController::class, 'soldDailyAnalysisView'])->name('sold.daily.analysis')->middleware(['auth', 'XSS']);
    Route::get('sold-monthly-analysis', [ReportController::class, 'soldMonthlyAnalysisView'])->name('sold.monthly.analysis')->middleware(['auth', 'XSS']);
    Route::get('filter-sold-daily-chart', [ReportController::class, 'soldDailyChartFilter'])->name('sold.daily.chart.filter')->middleware(['auth', 'XSS']);
    Route::get('filter-sold-monthly-chart', [ReportController::class, 'soldMonthlyChartFilter'])->name('sold.monthly.chart.filter')->middleware(['auth', 'XSS']);




    Route::patch('update-payment-status/{slug}/{id}', [ReportController::class, 'updatePaymentStatus'])->name('update.payment.status')->middleware(['auth', 'XSS']);
    // Route::patch('update-payment-status/{slug}/{id}', 'ReportController@updatePaymentStatus')->name('update.payment.status')->middleware(['auth', 'XSS']);

    Route::resource('reports', ReportController::class)->middleware(['auth', 'XSS']);


    Route::get('get-cash-registers', [CashRegisterController::class, 'getCashRegisters'])->name('get.cash.registers')->middleware(['auth', 'XSS']);
    Route::resource('cashregisters', CashRegisterController::class)->middleware(['auth', 'XSS']);

    Route::resource('expenses', ExpenseController::class)->middleware(['auth', 'XSS']);
    Route::resource('expensecategories', ExpenseCategoryController::class)->middleware(['auth', 'XSS']);

    Route::resource('calendars', CalendarController::class)->middleware(['auth', 'XSS']);
    Route::get('calendars/show/event/{id}', 'CalendarController@show')->name('Calendar.show')->middleware(['auth', 'XSS']);
    Route::any('calendars/get_event_data', [CalendarController::class, 'get_event_data'])->name('event.get_event_data')->middleware(['auth', 'XSS']);

    // Route::get('calendars/show/event/{id}', [CalendarController::class,'show'])->name('Calendar.show')->middleware(['auth', 'XSS']);

    //Google calendar
    Route::post('setting/google-calender', [SystemController::class, 'saveGoogleCalenderSettings'])->name('google.calender.settings');

    // meta tags
    Route::post('setting/meta-tags-setting', [SystemController::class, 'saveSeoSettings'])->name('meta.tags.setting')->middleware(['auth', 'XSS']);

    // Cookie
    Route::post('cookie-setting', [SystemController::class, 'saveCookieSettings'])->name('cookie.setting')->middleware(['auth', 'XSS']);
    Route::any('/cookie-consent', [SystemController::class, 'CookieConsent'])->name('cookie-consent')->middleware(['auth', 'XSS']);


    Route::patch('change-notificationstatus/{id}', 'NotificationController@changeNotificationStatus')->name('update.notification.status')->middleware(['auth']);
    Route::resource('notifications', NotificationController::class)->middleware(['auth', 'XSS']);

    Route::patch('changetodotatus/{id}', [TodoController::class, 'changeTodoStatus'])->name('todo.status')->middleware(['auth']);

    // Route::patch('changetodotatus/{id}', 'TodoController@changeTodoStatus')->name('todo.status')->middleware(['auth']);
    Route::resource('todos', TodoController::class)->middleware(['auth', 'XSS']);

    Route::get('/apply-coupon', [CouponController::class, 'applyCoupon'])->name('apply.coupon')->middleware(['auth', 'XSS']);

    Route::resource('coupons', CouponController::class)->middleware(['auth', 'XSS']);

    Route::get('plans/plans-trial/{id}', [PlanController::class, 'PlanTrial'])->name('plans.trial')->middleware(['auth', 'XSS']);
    Route::post('plan-disable', [PlanController::class, 'planDisable'])->name('plan.disable')->middleware(['auth', 'XSS']);
    Route::resource('plans', PlanController::class)->middleware(['auth', 'XSS']);
    // Route::post('/purchase-plan', [PlanController::class, 'purchasePlan'])->name('purchase.plan');

    Route::group(
        [
            'middleware' => [
                'auth',
                'XSS',
            ],
        ],
        function () {
            Route::resource('plan_request', PlanRequestController::class);
        }
    );




    Route::group(
        [
            'middleware' => [
                'auth',
                'XSS',
            ],
        ],
        function () {

            Route::get('change-language/{lang}', [LanguageController::class, 'changeLanguage'])->name('change.language')->middleware(['auth', 'XSS']);
            Route::get('manage-language/{lang}', [LanguageController::class, 'manageLanguage'])->name('manage.language')->middleware(['auth', 'XSS']);
            Route::post('store-language-data/{lang}', [LanguageController::class, 'storeLanguageData'])->name('store.language.data')->middleware(['auth', 'XSS']);
            Route::get('create-language', [LanguageController::class, 'createLanguage'])->name('create.language')->middleware(['auth', 'XSS']);
            Route::post('store-language', [LanguageController::class, 'storeLanguage'])->name('store.language')->middleware(['auth', 'XSS']);
            Route::delete('lang/{lang}', [LanguageController::class, 'destroyLang'])->name('lang.destroy')->middleware(['auth', 'XSS']);
        }
    );


    Route::post('disable-language', [LanguageController::class, 'disableLang'])->name('disablelanguage')->middleware(['auth', 'XSS']);



    Route::group(
        [
            'middleware' => [
                'auth',
                'XSS',
            ],
        ],
        function () {

            Route::post('/test', [SystemController::class, 'testEmail'])->name('test.email');
            Route::post('/test/send', [SystemController::class, 'testEmailSend'])->name('test.email.send');

            // Route::post('/test', ['as' => 'test.email', 'uses' => 'SystemController@testEmail']);
            // Route::post('/test/send', ['as' => 'test.email.send', 'uses' => 'SystemController@testEmailSend']);

            Route::resource('settings', SystemController::class);


            Route::post('system-settings', [SystemController::class, 'saveSystemSettings'])->name('system.settings');

            Route::post('general-settings', [SystemController::class, 'saveGeneralSettings'])->name('general.settings');
            Route::post('payment-settings', [SystemController::class, 'savePaymentSettings'])->name('payment.settings');
            Route::post('invoice-footer-settings', [SystemController::class, 'saveInvoiceFooterSettings'])->name('invoice.footer.settings');

            Route::post('template-settings', [SystemController::class, 'saveTemplateSettings'])->name('template.settings');

            Route::post('twilio-settings', [SystemController::class, 'saveTwilioSettings'])->name('twilio.setting');

            Route::post('storage-settings', [SystemController::class, 'storageSettingStore'])->name('storage.setting.store')->middleware(['auth', 'XSS']);
        }
    );


    // create customer show any error so remove following both Route
    Route::get('notification_templates/{id?}/{lang?}/', [NotificationTemplatesController::class, 'index'])->name('notification_templates.index')->middleware('auth', 'XSS');

    Route::resource('notification-templates', NotificationTemplatesController::class)->middleware(
        [
            'auth',
            'XSS',
        ]
    );

    Route::get('notification_templates_lang/{id}/{lang?}', [NotificationTemplatesController::class, 'manageNotificationLang'])->name('manage.notification.language')->middleware(['auth','XSS']);

    //================================= ChatGPT ====================================//
    Route::post('chatgptkey', [SystemController::class, 'chatgptkey'])->name('settings.chatgptkey');
    Route::get('generate/{template_name}', [AiTemplateController::class, 'create'])->name('generate');
    Route::post('generate/keywords/{id}', [AiTemplateController::class, 'getKeywords'])->name('generate.keywords');
    Route::post('generate/response', [AiTemplateController::class, 'AiGenerate'])->name('generate.response');


    //================================= Grammer ChatGPT ====================================//
    // Route::get('grammar/{template}',[TemplateController::class,'grammar'])->name('grammar')->middleware(['auth','XSS']);
    // Route::post('grammar/response',[TemplateController::class,'grammarProcess'])->name('grammar.response')->middleware(['auth','XSS']);


    //================================= Custom Landing Page ====================================//

    Route::get('/landingpage', 'LandingPageSectionController@index')->name('custom_landing_page.index')->middleware(['auth', 'XSS']);
    Route::get('/LandingPage/show/{id}', 'LandingPageSectionController@show');
    Route::post('/LandingPage/setConetent', 'LandingPageSectionController@setConetent')->middleware(['auth', 'XSS']);
    Route::get('/get_landing_page_section/{name}', function ($name) {
        $plans = \DB::table('plans')->get();
        return view('custom_landing_page.' . $name, compact('plans'));
    });
    Route::post('/LandingPage/removeSection/{id}', 'LandingPageSectionController@removeSection')->middleware(['auth', 'XSS']);
    Route::post('/LandingPage/setOrder', 'LandingPageSectionController@setOrder')->middleware(['auth', 'XSS']);
    Route::post('/LandingPage/copySection', 'LandingPageSectionController@copySection')->middleware(['auth', 'XSS']);



    //================================= Referral Page ====================================//

    Route::resource('referralpage', ReferralController::class)->middleware(['XSS']);
    Route::resource('referral_request', RequestController::class)->middleware(['XSS']);
    Route::any('/payout-requests/{id}/approve', [RequestController::class, 'approve'])->name('payout-requests.approve');
    Route::any('/payout-requests/{id}', [RequestController::class, 'reject'])->name('payout-requests.reject');
    Route::resource('payout_request', PayOutRequestController::class)->middleware(['XSS']);
    // Route::resource('referral_setting', ReferralSettingsController::class)->middleware(['XSS']);
    Route::resource('referral', ReferralSettingsController::class)->middleware(['XSS']);




    //================================= Plan Payment Gateways  ====================================//
    Route::post('/plan-pay-with-paystack', [PaystackPaymentController::class, 'planPayWithPaystack'])->name('plan.pay.with.paystack')->middleware(['auth', 'XSS']);
    Route::get('/plan/paystack/{pay_id}/{plan_id}', [PaystackPaymentController::class, 'getPaymentStatus'])->name('plan.paystack');

    Route::post('/plan-pay-with-flaterwave', [FlutterwavePaymentController::class, 'planPayWithFlutterwave'])->name('plan.pay.with.flaterwave')->middleware(['auth', 'XSS']);
    Route::get('/plan/flaterwave/{txref}/{plan_id}', [FlutterwavePaymentController::class, 'getPaymentStatus'])->name('plan.flaterwave');

    Route::post('/plan-pay-with-razorpay', [RazorpayPaymentController::class, 'planPayWithRazorpay'])->name('plan.pay.with.razorpay')->middleware(['auth', 'XSS']);
    Route::get('/plan/razorpay/{txref}/{plan_id}', [RazorpayPaymentController::class, 'getPaymentStatus'])->name('plan.razorpay');

    Route::post('/plan-pay-with-paytm', [PaytmPaymentController::class, 'planPayWithPaytm'])->name('plan.pay.with.paytm')->middleware(['auth', 'XSS']);
    Route::post('/plan/paytm/{plan}/{coupon?}', [PaytmPaymentController::class, 'getPaymentStatus'])->name('plan.paytm');

    Route::post('/plan-pay-with-mercado', [MercadoPaymentController::class, 'planPayWithMercado'])->name('plan.pay.with.mercado')->middleware(['auth', 'XSS']);
    Route::get('/plan/mercado/{plan}', [MercadoPaymentController::class, 'getPaymentStatus'])->name('plan.mercado');

    Route::post('/plan-pay-with-mollie', [MolliePaymentController::class, 'planPayWithMollie'])->name('plan.pay.with.mollie')->middleware(['auth', 'XSS']);
    Route::get('/plan/mollie/{plan}', [MolliePaymentController::class, 'getPaymentStatus'])->name('plan.mollie');

    Route::post('/plan-pay-with-skril', [SkrillPaymentController::class, 'planPayWithSkrill'])->name('plan.pay.with.skrill')->middleware(['auth', 'XSS']);
    Route::get('/plan/skrill/{plan}', [SkrillPaymentController::class, 'getPaymentStatus'])->name('plan.skrill');

    Route::post('/plan-pay-with-coingate', [CoingatePaymentController::class, 'planPayWithCoingate'])->name('plan.pay.with.coingate')->middleware(['auth', 'XSS']);
    Route::get('/plan/coingate/{plan}/{coupons}', [CoingatePaymentController::class, 'getPaymentStatus'])->name('plan.coingate');

    Route::post('paymentwall', [PaymentWallPaymentController::class, 'paymentwall'])->name('paymentwall');
    Route::post('plan-pay-with-paymentwall/{plan}', [PaymentWallPaymentController::class, 'planPayWithPaymentwall'])->name('plan.pay.with.paymentwall');
    Route::any('/plan/{flag}', [PaymentWallPaymentController::class, 'paymenterror'])->name('callback.error');

    Route::post('plan/toyyibpay/payment', [ToyyibpayController::class, 'charge'])->name('plan.toyyibpaypayment');
    Route::get('plan/status/{planId}/{getAmount}/{couponCode}', [ToyyibpayController::class, 'status'])->name('plan.status');

    // plan payfast
    Route::post('payfast-plan', [PayfastController::class, 'index'])->name('payfast.payment')->middleware(['auth']);
    Route::get('payfast-plan/{success}', [PayfastController::class, 'success'])->name('payfast.payment.success')->middleware(['auth']);

    // Iyzipay Route
    Route::post('iyzipay/prepare', [IyziPayController::class, 'initiatePayment'])->name('iyzipay.payment.init')->middleware(['auth']);
    Route::post('iyzipay/callback/plan/{id}/{amount}/{coupan_code?}', [IyzipayController::class, 'iyzipayCallback'])->name('iyzipay.payment.callback')->middleware(['auth']);

    // Sspay Route
    Route::post('/sspay', [SspayController::class, 'SspayPaymentPrepare'])->name('plan.sspaypayment');
    Route::get('sspay-payment-plan/{plan_id}/{amount}/{couponCode}', [SspayController::class, 'SspayPlanGetPayment'])->middleware(['auth'])->name('plan.sspay.callback');

    // Paytab
    Route::post('plan-pay-with-paytab', [PaytabController::class, 'planPayWithpaytab'])->middleware(['auth'])->name('plan.pay.with.paytab');
    Route::any('paytab-success/plan', [PaytabController::class, 'PaytabGetPayment'])->middleware(['auth'])->name('plan.paytab.success');

    // Benefit
    Route::any('/payment/initiate', [BenefitPaymentController::class, 'initiatePayment'])->name('benefit.initiate');
    Route::any('call_back', [BenefitPaymentController::class, 'call_back'])->name('benefit.call_back');

    //Cashfree
    Route::post('cashfree/payments/store', [CashfreeController::class, 'cashfreePaymentStore'])->name('cashfree.payment');
    Route::any('cashfree/payments/success', [CashfreeController::class, 'cashfreePaymentSuccess'])->name('cashfreePayment.success');

    //Aamarpay
    Route::post('/aamarpay/payment', [AamarpayController::class, 'pay'])->name('pay.aamarpay.payment');
    Route::any('/aamarpay/success/{data}', [AamarpayController::class, 'aamarpaysuccess'])->name('pay.aamarpay.success');

    // PayTR
    Route::post('/paytr/payment', [PaytrController::class, 'PlanpayWithPaytr'])->name('pay.paytr.payment');
    Route::get('/paytr/sussess/', [PaytrController::class, 'paytrsuccess'])->name('pay.paytr.success');

    // Yookassa
    Route::any('/plan/yookassa/payment', [YooKassaController::class, 'planPayWithYooKassa'])->name('plan.pay.with.yookassa');
    Route::get('/plan/yookassa/{plan}', [YooKassaController::class, 'planGetYooKassaStatus'])->name('plan.get.yookassa.status');

    // Midtrans
    Route::any('/midtrans', [MidtransController::class, 'planPayWithMidtrans'])->name('plan.get.midtrans');
    Route::any('/midtrans/callback', [MidtransController::class, 'planGetMidtransStatus'])->name('plan.get.midtrans.status');

    // Xendit
    Route::any('/xendit/payment', [XenditPaymentController::class, 'planPayWithXendit'])->name('plan.xendit.payment');
    Route::any('/xendit/payment/status', [XenditPaymentController::class, 'planGetXenditStatus'])->name('plan.xendit.status');

    //Paiement
    Route::any('/paiement/payment', [PaiementController::class, 'planPayWithPaiement'])->name('plan.paiement.payment');
    Route::any('/paiement/payment/status/{plan_id}', [PaiementController::class, 'planGetPaiementStatus'])->name('plan.paiement.status');

    //Nepalste
    Route::post('/nepalste/payment', [NepalstePaymentController::class, 'planPayWithnepalste'])->name('plan.pay.with.nepalste');
    Route::get('nepalste/status/', [NepalstePaymentController::class, 'planGetNepalsteStatus'])->name('nepalste.status');
    Route::get('nepalste/cancel/', [NepalstePaymentController::class, 'planGetNepalsteCancel'])->name('nepalste.cancel');

    //Cinetpay
    Route::any('/cinetpay/payment', [CinetpayPaymentController::class, 'planPayWithcinetpay'])->name('plan.cinetpay.payment');
    Route::any('/cinetpay-payment-status/{plan_id}', [CinetpayPaymentController::class, 'planGetCinetpayStatus'])->name('plan.cinetpay.status');

    //Fedapay
    Route::post('/fedapay/payment', [FedapayPaymentController::class, 'planPaywithfedapay'])->name('plan.pay.with.fedapay');
    Route::any('fedapay-payment-status/{plan_id}', [FedapayPaymentController::class, 'planGetFedapayStatus'])->name('plan.get.fedapay.status');

    //PayHere
    Route::post('/payhere/payment', [PayHerePaymentController::class, 'planPayWithPayHere'])->name('plan.pay.with.payhere');
    Route::any('payhere-payment-status/{plan_id}/{amount}', [PayHerePaymentController::class, 'planGetPayHereStatus'])->name('plan.get.payhere.status');

    // Tap Payment
    Route::post('plan-pay-with-tap', [TapPaymentController::class, 'planPayWithTap'])->name('plan.pay.with.tap');
    Route::any('plan-get-tap-status/{plan_id}', [TapPaymentController::class, 'planGetTapStatus'])->name('plan.get.tap.status');


    // AuthorizeNet Payment
    Route::post('plan-pay-with-authorizenet', [AuthorizeNetController::class, 'planPayWithAuthorizeNet'])->name('plan.pay.with.authorizenet');
    Route::any('plan-get-authorizenet-status', [AuthorizeNetController::class, 'planGetAuthorizeNetStatus'])->name('plan.get.authorizenet.status');

    // Khalti Payment
    Route::post('plan-pay-with-khalti', [KhaltiPaymentController::class, 'planPayWithKhalti'])->name('plan.pay.with.khalti');
    Route::any('plan-get-khalti-status', [KhaltiPaymentController::class, 'planGetKhaltiStatus'])->name('plan.get.khalti.status');

    //Ozow Payment
    Route::post('plan-pay-with/ozow', [OzowController::class, 'planPayWithOzow'])->name('plan.pay.with.ozow');
    Route::get('plan-get-ozow-status/{plan_id}',[OzowController::class,'planGetOzowStatus'])->name('plan.get.ozow.status');




    Route::group(
        [
            'middleware' => [
                'auth',
                'XSS',
            ],
        ],
        function () {
            Route::resource('orders', StripePaymentController::class);
            Route::get('orders', [StripePaymentController::class, 'index'])->name('order.index');
            Route::get('/refund/{id}/{user_id}', [StripePaymentController::class, 'refund'])->name('order.refund');
            Route::get('/stripe/{code}', [StripePaymentController::class, 'stripe'])->name('stripe');
            Route::post('/stripe/{ref?}', [StripePaymentController::class, 'stripePost'])->name('stripe.post');
        }
    );

    // Bank Transfer Payment Gateway
    Route::post('/bank', [BankTransferController::class, 'stripePost'])->name('bank.post')->middleware(['auth', 'XSS']);
    Route::post('/PaymentApproval/{order}', [BankTransferController::class, 'bankPaymentApproval'])->name('bankPaymentApproval.response')->middleware(['auth', 'XSS']);
    // Route::get('/response/{id}', [BankTransferController::class, 'acceptRequest'])->name('bank.accept')->middleware(['auth', 'XSS']);
    // Route::get('cancel/{id}', [BankTransferController::class, 'cancelRequest'])->name('bank.cancel')->middleware(['auth', 'XSS']);


    Route::post('plan-pay-with-paypal', [PaypalController::class, 'planPayWithPaypal'])->name('plan.pay.with.paypal')->middleware(['auth', 'XSS']);

    Route::get('{id}/plan-get-payment-status/{amount}/{coupon}', [PaypalController::class, 'planGetPaymentStatus'])->name('plan.get.payment.status')->middleware(['auth', 'XSS']);



    Route::get('plan_request', [PlanRequestController::class, 'index'])->name('plan_request.index')->middleware(['auth', 'XSS',]);
    Route::get('request_frequency/{id}', [PlanRequestController::class, 'requestView'])->name('request.view')->middleware(['auth', 'XSS',]);
    Route::get('request_send/{id}', [PlanRequestController::class, 'userRequest'])->name('send.request')->middleware(['auth', 'XSS',]);
    Route::get('request_response/{id}/{response}', [PlanRequestController::class, 'acceptRequest'])->name('response.request')->middleware(['auth', 'XSS',]);
    Route::get('request_cancel/{id}', [PlanRequestController::class, 'cancelRequest'])->name('request.cancel')->middleware(['auth', 'XSS',]);

    // -------------------------------------------------------------------------------------------------------

    Route::post('csv/import', [ImportController::class, 'fileImport'])->name('csv.import');
    Route::get('import/csv/modal/', [ImportController::class, 'fileImportModal'])->name('csv.import.modal');
    // -------------------------------------import export------------------------------

    Route::get('export/customer', [CustomerController::class, 'export'])->name('customer.export');
    Route::get('import/customer/file', [CustomerController::class, 'importFile'])->name('customer.file.import');
    // Route::post('import/customer', [CustomerController::class, 'import'])->name('customers.import');
    Route::post('import/customer', [CustomerController::class, 'customerImportdata'])->name('customer.import.data');
    // ============================================================================================================

    Route::get('export/stockanalysis', [ReportController::class, 'stockanalysisexport'])->name('stockanalysis.export');
    Route::get('export/categoryreport', [ReportController::class, 'categoryreportexport'])->name('categoryreport.export');
    Route::get('export/brandreport', [ReportController::class, 'brandreportexport'])->name('brandreport.export');
    Route::get('export/purchasetaxreport', [ReportController::class, 'purchasesexport'])->name('purchases.export');
    Route::get('export/saletaxreport', [ReportController::class, 'salesexport'])->name('sales.export');
    Route::get('export/expensereport', [ReportController::class, 'expensereportexport'])->name('expensereport.export');
    Route::get('export/customerreport', [ReportController::class, 'customerreportexport'])->name('customerreport.export');
    Route::get('export/vendorreport', [ReportController::class, 'vendorreportexport'])->name('vendorreport.export');


    // Route::get('export/customer', 'CustomerController@export')->name('customer.export');
    // Route::get('import/customer/file', 'CustomerController@importFile')->name('customer.file.import');
    // Route::post('import/customer', 'CustomerController@import')->name('customers.import');

    Route::get('export/vender', [VendorController::class, 'export'])->name('vendors.export');
    Route::get('import/vender/file', [VendorController::class, 'importFile'])->name('vendors.file.import');
    // Route::post('import/vender', [VendorController::class, 'import'])->name('vendors.import');
    Route::post('import/vender', [VendorController::class, 'vendorImportdata'])->name('vendors.import.data');

    // Route::get('export/vender', 'VendorController@export')->name('vendors.export');
    // Route::get('import/vender/file', 'VendorController@importFile')->name('vendors.file.import');
    // Route::post('import/vender', 'VendorController@import')->name('vendors.import');

    Route::get('export/Quotation', [QuotationController::class, 'export'])->name('Quotation.export');
    Route::get('export/ProductsReturn', [ProductsReturnController::class, 'export'])->name('productsreturns.export');

    // Route::get('export/Quotation', 'QuotationController@export')->name('Quotation.export');
    // Route::get('export/ProductsReturn', 'ProductsReturnController@export')->name('productsreturns.export');

    Route::get('export/Sale', [SaleController::class, 'export'])->name('Sale.export');
    Route::get('export/Purchase', [PurchaseController::class, 'export'])->name('Purchase.export');
    Route::get('export/Expense', [ExpenseController::class, 'export'])->name('Expense.export');
    Route::get('export/Product', [ProductController::class, 'export'])->name('Product.export');

    // Route::get('export/Sale', 'SaleController@export')->name('Sale.export');
    // Route::get('export/Purchase', 'PurchaseController@export')->name('Purchase.export');
    // Route::get('export/Expense', 'ExpenseController@export')->name('Expense.export');
    // Route::get('export/Product', 'ProductController@export')->name('Product.export');

    // recaptcha
    Route::post('/recaptcha-settings', [SystemController::class, 'recaptchaSettingStore'])->name('recaptcha.settings.store')->middleware(['auth', 'XSS',]);

    // Route::post('/recaptcha-settings', ['as' => 'recaptcha.settings.store', 'uses' => 'SystemController@recaptchaSettingStore'])->middleware(['auth', 'XSS']);

    // user reset password
    Route::get('user-login/{id}', [UserController::class, 'LoginManage'])->name('user.login');
    Route::any('user-reset-password/{id}', [UserController::class, 'userPassword'])->name('user.reset');
    Route::post('user-reset-password/{id}', [UserController::class, 'userPasswordReset'])->name('user.password.update');

    // Route::any('user-reset-password/{id}', 'UserController@userPassword')->name('user.reset');
    // Route::post('user-reset-password/{id}', 'UserController@userPasswordReset')->name('user.password.update');

    // copy link for purchase/sale
    // Route::get('/purchase/invoice/{id}/', [ReportController::class,'purchaseLink'])->name('purchase.link.copy');
    // Route::get('/sale/invoice/{id}/', [ReportController::class,'saleLink'])->name('sale.link.copy');

    // Route::get('/purchase/invoice/{id}/', 'ReportController@purchaseLink')->name('purchase.link.copy');
    // Route::get('/sale/invoice/{id}/', 'ReportController@saleLink')->name('sale.link.copy');



    // Email Templates
    Route::get('email_template_lang/{id}/{lang?}', [EmailTemplateController::class, 'manageEmailLang'])->name('manage.email.language')->middleware(['auth', 'XSS']);

    Route::post('email_template_store/{pid}', [EmailTemplateController::class, 'storeEmailLang'])->name('store.email.language')->middleware(['auth']);

    Route::post('email_template_status/{id}', [EmailTemplateController::class, 'updateStatus'])->name('status.email.language')->middleware(['auth']);

    Route::resource('email_template', EmailTemplateController::class)->middleware(
        [
            'auth',
            // 'XSS',
            // 'revalidate',
        ]
    );

    Route::resource('email_template_lang', EmailTemplateLangController::class)->middleware(['auth', 'XSS', 'revalidate',]);
    // Route::resource('email_template_lang', 'EmailTemplateLangController')->middleware(
    //     [
    //         'auth',
    //         'XSS',
    //         'revalidate',
    //     ]
    // );

    // Company Login (Admin Side)
    Route::get('users/{id}/login-with-owner', [UserController::class, 'LoginWithOwner'])->middleware('XSS', 'auth')->name('login.with.owner');
    Route::get('login-with-owner/exit', [UserController::class, 'ExitOwner'])->middleware('XSS', 'auth')->name('exit.owner');

    Route::get('owner-info/{id}', [UserController::class, 'OwnerInfo'])->name('owner.info');
    Route::post('user-unable', [UserController::class, 'UserUnable'])->name('user.unable');

    // cache
    Route::get('/config-cache', function () {
        Artisan::call('cache:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        Artisan::call('optimize:clear');
        return redirect()->back()->with('success', 'Cache Clear Successfully');
    })->name('config.cache');
});
