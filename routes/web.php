<?php

use App\Http\Controllers\Admin\AdminTicketController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SparePartController;
use App\Http\Controllers\Admin\SubItemController;
use App\Http\Controllers\Admin\TechnicianController;
use App\Http\Controllers\Admin\TicketSparePartController;
use App\Http\Controllers\Admin\UserAssetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Technician\SparePartRequestController;
use App\Http\Controllers\Technician\TechnicianTicketController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\User\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'user' => redirect()->route('user.tickets.index'),
            'technician' => redirect()->route('technician.tickets.index'),
            default => redirect()->route('dashboard'),
        };
    }

    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

    // Redirect otomatis sesuai role
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/theme', [ThemeController::class, 'update'])->name('theme.update');

    // ===== ROUTE KHUSUS USER =====
    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->middleware('throttle:reply')->name('tickets.reply');
        Route::post('/tickets/{ticket}/resubmit', [TicketController::class, 'resubmit'])->middleware('throttle:reply')->name('tickets.resubmit');
    });

    // ===== ROUTE KHUSUS ADMIN =====
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])
            ->middleware('throttle:admin-crud')
            ->name('settings.update');

        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/report', [AdminTicketController::class, 'report'])->name('tickets.report');
        Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/assign', [AdminTicketController::class, 'assign'])->middleware('throttle:admin-action')->name('tickets.assign');
        Route::post('/tickets/{ticket}/reply', [AdminTicketController::class, 'reply'])->middleware('throttle:reply')->name('tickets.reply');
        Route::post('/tickets/{ticket}/approve', [AdminTicketController::class, 'approve'])->middleware('throttle:admin-action')->name('tickets.approve');
        Route::post('/tickets/{ticket}/reject', [AdminTicketController::class, 'reject'])->middleware('throttle:admin-action')->name('tickets.reject');
        Route::post('/tickets/{ticket}/spare-parts/{sparePartRequest}/approve', [TicketSparePartController::class, 'approve'])->middleware('throttle:admin-action')->name('tickets.spare-parts.approve');
        Route::post('/tickets/{ticket}/spare-parts/{sparePartRequest}/reject', [TicketSparePartController::class, 'reject'])->middleware('throttle:admin-action')->name('tickets.spare-parts.reject');

        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('categories', [CategoryController::class, 'store'])->middleware('throttle:admin-crud')->name('categories.store');
        Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('categories/{category}', [CategoryController::class, 'update'])->middleware('throttle:admin-crud')->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->middleware('throttle:admin-crud')->name('categories.destroy');

        Route::get('sub-items', [SubItemController::class, 'index'])->name('sub-items.index');
        Route::get('sub-items/create', [SubItemController::class, 'create'])->name('sub-items.create');
        Route::post('sub-items', [SubItemController::class, 'store'])->middleware('throttle:admin-crud')->name('sub-items.store');
        Route::get('sub-items/{sub_item}/edit', [SubItemController::class, 'edit'])->name('sub-items.edit');
        Route::put('sub-items/{sub_item}', [SubItemController::class, 'update'])->middleware('throttle:admin-crud')->name('sub-items.update');
        Route::delete('sub-items/{sub_item}', [SubItemController::class, 'destroy'])->middleware('throttle:admin-crud')->name('sub-items.destroy');

        Route::get('brands', [BrandController::class, 'index'])->name('brands.index');
        Route::get('brands/create', [BrandController::class, 'create'])->name('brands.create');
        Route::post('brands', [BrandController::class, 'store'])->middleware('throttle:admin-crud')->name('brands.store');
        Route::get('brands/{brand}/edit', [BrandController::class, 'edit'])->name('brands.edit');
        Route::put('brands/{brand}', [BrandController::class, 'update'])->middleware('throttle:admin-crud')->name('brands.update');
        Route::delete('brands/{brand}', [BrandController::class, 'destroy'])->middleware('throttle:admin-crud')->name('brands.destroy');

        Route::get('user-assets', [UserAssetController::class, 'index'])->name('user-assets.index');
        Route::get('user-assets/create', [UserAssetController::class, 'create'])->name('user-assets.create');
        Route::get('user-assets/sub-items', [UserAssetController::class, 'getSubItems'])
            ->middleware('throttle:ajax')
            ->name('user-assets.sub-items');
        Route::get('user-assets/brands', [UserAssetController::class, 'getBrands'])
            ->middleware('throttle:ajax')
            ->name('user-assets.brands');
        Route::post('user-assets', [UserAssetController::class, 'store'])
            ->middleware('throttle:admin-crud')
            ->name('user-assets.store');
        Route::get('user-assets/{user_asset}/edit', [UserAssetController::class, 'edit'])
            ->name('user-assets.edit');
        Route::put('user-assets/{user_asset}', [UserAssetController::class, 'update'])
            ->middleware('throttle:admin-crud')
            ->name('user-assets.update');
        Route::delete('user-assets/{user_asset}', [UserAssetController::class, 'destroy'])
            ->middleware('throttle:admin-crud')
            ->name('user-assets.destroy');

        Route::get('spare-parts', [SparePartController::class, 'index'])->name('spare-parts.index');
        Route::get('spare-parts/create', [SparePartController::class, 'create'])->name('spare-parts.create');
        Route::post('spare-parts', [SparePartController::class, 'store'])->middleware('throttle:admin-crud')->name('spare-parts.store');
        Route::get('spare-parts/{spare_part}/edit', [SparePartController::class, 'edit'])->name('spare-parts.edit');
        Route::put('spare-parts/{spare_part}', [SparePartController::class, 'update'])->middleware('throttle:admin-crud')->name('spare-parts.update');
        Route::delete('spare-parts/{spare_part}', [SparePartController::class, 'destroy'])->middleware('throttle:admin-crud')->name('spare-parts.destroy');

        Route::get('locations', [LocationController::class, 'index'])->name('locations.index');
        Route::get('locations/create', [LocationController::class, 'create'])->name('locations.create');
        Route::post('locations', [LocationController::class, 'store'])->middleware('throttle:admin-crud')->name('locations.store');
        Route::get('locations/{location}/edit', [LocationController::class, 'edit'])->name('locations.edit');
        Route::put('locations/{location}', [LocationController::class, 'update'])->middleware('throttle:admin-crud')->name('locations.update');
        Route::delete('locations/{location}', [LocationController::class, 'destroy'])->middleware('throttle:admin-crud')->name('locations.destroy');

        Route::get('technicians', [TechnicianController::class, 'index'])->name('technicians.index');
        Route::get('technicians/create', [TechnicianController::class, 'create'])->name('technicians.create');
        Route::post('technicians', [TechnicianController::class, 'store'])->middleware('throttle:admin-crud')->name('technicians.store');
        Route::get('technicians/{technician}/edit', [TechnicianController::class, 'edit'])->name('technicians.edit');
        Route::put('technicians/{technician}', [TechnicianController::class, 'update'])->middleware('throttle:admin-crud')->name('technicians.update');
        Route::patch('technicians/{technician}/toggle-active', [TechnicianController::class, 'toggleActive'])->middleware('throttle:admin-action')->name('technicians.toggle-active');
    });

    // ===== ROUTE KHUSUS TEKNISI =====
    Route::middleware('role:technician')->prefix('technician')->name('technician.')->group(function () {
        Route::get('/tickets', [TechnicianTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [TechnicianTicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/spare-parts', [SparePartRequestController::class, 'store'])->middleware('throttle:technician-action')->name('tickets.spare-parts.store');
        Route::post('/tickets/{ticket}/start', [TechnicianTicketController::class, 'start'])->middleware('throttle:technician-action')->name('tickets.start');
        Route::post('/tickets/{ticket}/resolve', [TechnicianTicketController::class, 'resolve'])->middleware('throttle:technician-action')->name('tickets.resolve');
        Route::post('/tickets/{ticket}/reply', [TechnicianTicketController::class, 'reply'])->middleware('throttle:reply')->name('tickets.reply');
    });
});

require __DIR__.'/auth.php';
