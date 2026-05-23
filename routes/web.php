<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

Route::get('/', [\App\http\Controllers\Frontend\HomepageController::class,'index'])->name('homepage');
Route::get('daftar-mobil', [\App\http\Controllers\Frontend\CarController::class,'index'])->name('car.index');
Route::get('daftar-mobil/{car}', [\App\http\Controllers\Frontend\CarController::class,'show'])->name('car.show');
Route::post('daftar-mobil', [\App\http\Controllers\Frontend\CarController::class,'store'])->name('car.store');
Route::get('blog', [\App\http\Controllers\Frontend\BlogController::class,'index'])->name('blog.index');
Route::get('blog/{blog:slug}', [\App\http\Controllers\Frontend\BlogController::class,'show'])->name('blog.show');
Route::get('tentang-kami',[\App\http\Controllers\Frontend\AboutController::class,'index']);
Route::get('kontak', [\App\http\Controllers\Frontend\ContactController::class,'index']);
Route::post('kontak', [\App\http\Controllers\Frontend\ContactController::class,'store'])->name('contact.store');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['middleware' => ['auth','is_admin'],'prefix' => 'admin','as' => 'admin.'],function () {
    Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');

    Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::resource('cars', \App\Http\Controllers\Admin\CarController::class);
    Route::resource('car_documents', \App\Http\Controllers\Admin\CarDocumentController::class);
    Route::resource('types', \App\Http\Controllers\Admin\TypeController::class);
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class);
    Route::resource('teams', \App\Http\Controllers\Admin\TeamController::class);
    Route::resource('settings', \App\Http\Controllers\Admin\SettingController::class)->only(['index','store','update']);
    Route::resource('contacts', \App\Http\Controllers\Admin\ContactController::class)->only(['index','destroy']);
    
    // Customers & Blacklist
    Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class);
    Route::post('customers/{customer}/blacklist', [\App\Http\Controllers\Admin\CustomerController::class, 'toggleBlacklist'])->name('customers.blacklist');

    // Drivers
    Route::resource('drivers', \App\Http\Controllers\Admin\DriverController::class);

    // Bookings & Invoice
    Route::resource('bookings', \App\Http\Controllers\Admin\BookingController::class);
    Route::get('bookings/{booking}/invoice', [\App\Http\Controllers\Admin\BookingController::class, 'invoice'])->name('bookings.invoice');

    // Returns
    Route::get('returns', [\App\Http\Controllers\Admin\ReturnController::class, 'index'])->name('returns.index');
    Route::get('returns/{booking}/create', [\App\Http\Controllers\Admin\ReturnController::class, 'create'])->name('returns.create');
    Route::post('returns/{booking}', [\App\Http\Controllers\Admin\ReturnController::class, 'store'])->name('returns.store');

    // Payments
    Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class);

    // Services & Operational Expenses
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
    Route::resource('expenses', \App\Http\Controllers\Admin\ExpenseController::class);

    // Reports
    Route::get('reports/financial', [\App\Http\Controllers\Admin\ReportController::class, 'financial'])->name('reports.financial');
    Route::get('reports/rental', [\App\Http\Controllers\Admin\ReportController::class, 'rental'])->name('reports.rental');
    Route::get('reports/financial/export-pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportPdf'])->name('reports.financial.pdf');
    Route::get('reports/financial/export-excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportExcel'])->name('reports.financial.excel');

    // Promos, Banners, and Backups
    Route::resource('promos', \App\Http\Controllers\Admin\PromoController::class);
    Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class);
    Route::get('backup', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backup.index');
    Route::post('backup/run', [\App\Http\Controllers\Admin\BackupController::class, 'run'])->name('backup.run');
    Route::get('backup/download/{filename}', [\App\Http\Controllers\Admin\BackupController::class, 'download'])->name('backup.download');

    // Blogs
    Route::resource('blogs', \App\Http\Controllers\Admin\BlogController::class);
    
    // Dashboard & Activity Logs
    Route::get('dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('activity-logs', [\App\Http\Controllers\Admin\DashboardController::class, 'activityLogs'])->name('activity-logs');
});
