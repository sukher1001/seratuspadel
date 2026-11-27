<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KokiAdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CourtTypeController;
use App\Http\Controllers\OperatingHourController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalFacilityController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\Guest\CheckoutController;
use App\Http\Controllers\Guest\HistoryController;
use App\Http\Controllers\Guest\InvoicePdfController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Halaman pengunjung: lihat jadwal & booking tanpa login.
Route::get('/', [GuestController::class, 'index'])->name('home');
Route::get('/guest/jadwal', [GuestController::class, 'jadwal'])
    ->name('guest.jadwal')
    ->middleware('throttle:30,1'); // max 30 request per menit per IP
Route::post('/guest/booking', [GuestController::class, 'store'])->name('guest.booking');

// Data rental & menu untuk guest (tanpa auth)
Route::get('/guest/rental-facilities/data', [RentalFacilityController::class, 'data'])->name('guest.rental-facilities.data');
Route::get('/guest/menus/data', [MenuController::class, 'data'])->name('guest.menus.data');

// Checkout booking guest (langsung ke database, tidak ada session cart)
Route::post('/checkout', [CheckoutController::class, 'store'])->name('guest.checkout');

// History & invoice guest
Route::get('/history', [HistoryController::class, 'index'])->name('guest.history');
Route::get('/guest/history/data', [HistoryController::class, 'data'])
    ->name('guest.history.data')
    ->middleware('throttle:30,1');
Route::get('/invoice/{invoice_code}/pdf', [InvoicePdfController::class, 'download'])
    ->name('guest.invoice.pdf')
    ->middleware('throttle:30,1');
Route::post('/invoice/{invoice_code}/cancel', [HistoryController::class, 'cancel'])
    ->name('guest.invoice.cancel')
    ->middleware('throttle:30,1');
Route::get('/invoice/{invoice_code}', [HistoryController::class, 'show'])->name('guest.invoice');

// Admin login (guest login will be added later).
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::get('/dashboard', [BookingController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Notifikasi booking (topbar dashboard).
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::put('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::put('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Riwayat transaksi / laporan (AJAX + PDF).
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/data', [TransactionController::class, 'data'])->name('transactions.data');
    Route::get('/transactions/pdf', [TransactionController::class, 'report'])->name('transactions.pdf');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::put('/transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transactions.status');

    Route::get('/booking/jadwal', [BookingController::class, 'jadwal'])->name('booking.jadwal');
    Route::get('/booking/jadwal/admin', [BookingController::class, 'jadwalAdmin'])->name('booking.jadwal.admin');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::put('/booking/{booking}', [BookingController::class, 'update'])->name('booking.update');
    Route::put('/booking/{booking}/status', [BookingController::class, 'updateStatus'])->name('booking.status');
    Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])->name('booking.destroy');

    // Master data: jenis lapangan (CRUD via modal).
    Route::get('/court-types', [CourtTypeController::class, 'index'])->name('court-types.index');
    Route::get('/court-types/data', [CourtTypeController::class, 'data'])->name('court-types.data');
    Route::post('/court-types', [CourtTypeController::class, 'store'])->name('court-types.store');
    Route::put('/court-types/{courtType}', [CourtTypeController::class, 'update'])->name('court-types.update');
    Route::delete('/court-types/{courtType}', [CourtTypeController::class, 'destroy'])->name('court-types.destroy');

    // Master data: perlengkapan tambahan (CRUD via modal).
    Route::get('/rental-facilities', [RentalFacilityController::class, 'index'])->name('rental-facilities.index');
    Route::get('/rental-facilities/data', [RentalFacilityController::class, 'data'])->name('rental-facilities.data');
    Route::post('/rental-facilities', [RentalFacilityController::class, 'store'])->name('rental-facilities.store');
    Route::put('/rental-facilities/{rentalFacility}', [RentalFacilityController::class, 'update'])->name('rental-facilities.update');
    Route::delete('/rental-facilities/{rentalFacility}', [RentalFacilityController::class, 'destroy'])->name('rental-facilities.destroy');

    // Master data: jam operasional + hari libur (CRUD via modal).
    Route::get('/operating-hours', [OperatingHourController::class, 'index'])->name('operating-hours.index');
    Route::get('/operating-hours/data', [OperatingHourController::class, 'data'])->name('operating-hours.data');
    Route::post('/operating-hours', [OperatingHourController::class, 'store'])->name('operating-hours.store');
    Route::put('/operating-hours/{operatingHour}', [OperatingHourController::class, 'update'])->name('operating-hours.update');
    Route::delete('/operating-hours/{operatingHour}', [OperatingHourController::class, 'destroy'])->name('operating-hours.destroy');

    Route::get('/holidays/data', [HolidayController::class, 'data'])->name('holidays.data');
    Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::put('/holidays/{holiday}', [HolidayController::class, 'update'])->name('holidays.update');
    Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

    // Master data: customer (CRUD tanpa modal).
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/data', [CustomerController::class, 'data'])->name('customers.data');
    Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    // Master data: menu makanan & minuman (CRUD tanpa modal).
    Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
    Route::get('/menus/data', [MenuController::class, 'data'])->name('menus.data');
    Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
    Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
    Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
});

Route::controller(KokiAdminController::class)->group(function () {
    Route::get('/index','dashboard');
    Route::get('/analytics','analytics');
    Route::get('/review','review');
    Route::get('/order','order');
    Route::get('/order-list','order_list');
    Route::get('/customer-list','customer_list');
    Route::get('/app-profile','app_profile');
    Route::match(['get','post'],'/post-details','post_details');
    Route::get('/app-calender','app_calender');
    Route::get('/email-compose','email_compose');
    Route::get('/email-inbox','email_inbox');
    Route::get('/email-read','email_read');
    Route::get('/ecom-product-grid','ecom_product_grid');
    Route::get('/ecom-product-list','ecom_product_list');
    Route::get('/ecom-product-detail','ecom_product_detail');
    Route::get('/ecom-product-order','ecom_product_order');
    Route::get('/ecom-checkout','ecom_checkout');
    Route::get('/ecom-invoice','ecom_invoice');
    Route::get('/ecom-customers','ecom_customers');
    Route::get('/chart-flot','chart_flot');
    Route::get('/chart-morris','chart_morris');
    Route::get('/chart-chartjs','chart_chartjs');
    Route::get('/chart-chartist','chart_chartist');
    Route::get('/chart-sparkline','chart_sparkline');
    Route::get('/chart-peity','chart_peity');
    Route::get('/ui-accordion','ui_accordion');
    Route::get('/ui-alert','ui_alert');
    Route::get('/ui-badge','ui_badge');
    Route::get('/ui-button','ui_button');
    Route::get('/ui-modal','ui_modal');
    Route::get('/ui-button-group','ui_button_group');
    Route::get('/ui-list-group','ui_list_group');
    Route::get('/ui-media-object','ui_media_object');
    Route::get('/ui-card','ui_card');
    Route::get('/ui-carousel','ui_carousel');
    Route::get('/ui-dropdown','ui_dropdown');
    Route::get('/ui-popover','ui_popover');
    Route::get('/ui-progressbar','ui_progressbar');
    Route::get('/ui-tab','ui_tab');
    Route::get('/ui-typography','ui_typography');
    Route::get('/ui-pagination','ui_pagination');
    Route::get('/ui-grid','ui_grid');
    Route::get('/uc-select2','uc_select2');
    Route::get('/uc-nestable','uc_nestable');
    Route::get('/uc-noui-slider','uc_noui_slider');
    Route::get('/uc-sweetalert','uc_sweetalert');
    Route::get('/uc-toastr','uc_toastr');
    Route::get('/map-jqvmap','map_jqvmap');
    Route::get('/uc-lightgallery','uc_lightgallery');
    Route::get('/widget-basic','widget_basic');
    Route::get('/flat-icons','flat_icons');
    Route::get('/svg-icons','svg_icons');
    Route::get('/form-element','form_element');
    Route::get('/form-wizard','form_wizard');
    Route::get('/form-ckeditor','form_ckeditor');
    Route::get('/form-pickers','form_pickers');
    Route::get('/form-validation-jquery','form_validation_jquery');
    Route::get('/table-bootstrap-basic','table_bootstrap_basic');
    Route::get('/table-datatable-basic','table_datatable_basic');
    Route::get('/page-register','page_register');
    Route::get('/page-login','page_login');
    Route::get('/page-error-400','page_error_400');
    Route::get('/page-error-403','page_error_403');
    Route::get('/page-error-404','page_error_404');
    Route::get('/page-error-500','page_error_500');
    Route::get('/page-error-503','page_error_503');
    Route::get('/page-lock-screen','page_lock_screen');
    Route::get('/page-forgot-password','page_forgot_password');


    Route::post('/best-menus','best_menus');
    Route::post('/loyal-customers','loyal_customers');
});