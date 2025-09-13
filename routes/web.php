<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{TicketController,DispositionController,Admin\UserAdminController,Admin\ReportController};
use App\Http\Controllers\Admin\TicketActionController;
use App\Http\Controllers\StatsExportController;
use App\Http\Controllers\Head\TicketHeadController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Front\LandingController;
use App\Http\Controllers\AttachmentController;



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

Route::match(['GET','POST'], '/', [LandingController::class, 'index'])->name('welcome');

Route::get('/', function () {
    return view('welcome');
});

/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');*/

// routes/web.php
Route::middleware(['auth'])->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/attachments/{attachment}/view', [AttachmentController::class, 'view'])
        ->name('attachments.view');
    // (opsional) unduh eksplisit
    Route::get('/attachments/{attachment}/download', [AttachmentController::class, 'download'])
        ->name('attachments.download');
});

// Publik: lacak tiket tanpa login
Route::get('/lacak', [\App\Http\Controllers\PublicControlller::class,'track'])->name('public.track');

Route::middleware('auth')->group(function(){
    Route::middleware('role:pengadu')->group(function(){
        Route::resource('tickets', TicketController::class)->only(['create','store','index','show']);
        // profil boleh ditambah nanti
    });

    Route::middleware('role:admin')->group(function(){
        Route::post('tickets/{ticket}/dispositions/propose',[DispositionController::class,'propose'])->name('dispositions.propose');
        Route::get('admin/tickets', [\App\Http\Controllers\Admin\TicketAdminController::class,'index'])->name('admin.tickets.index');
        Route::get('admin/export/{type}', [\App\Http\Controllers\Admin\ReportController::class,'export'])->name('admin.export'); // pdf|excel
        Route::post('tickets/{ticket}/start',   [TicketActionController::class,'start'])->name('tickets.start');
        Route::post('tickets/{ticket}/resolve', [TicketActionController::class,'resolve'])->name('tickets.resolve');
        Route::post('tickets/{ticket}/close',   [TicketActionController::class,'close'])->name('tickets.close');
        Route::resource('admin/users', UserAdminController::class)->names('admin.users');;
        Route::post('admin/users/{user}/reset-password', [UserAdminController::class,'resetPassword'])->name('admin.users.reset_password');
        Route::post('tickets/{ticket}/priority', [TicketActionController::class,'updatePriority'])->name('tickets.priority');
        Route::get('admin/statistik', [\App\Http\Controllers\Admin\StatsController::class,'index'])->name('admin.stats');
        Route::post('admin/statistik/export-pdf', [StatsExportController::class,'export'])->name('admin.stats.export');
    });

    Route::middleware('role:kepala_dinas')->group(function(){
        Route::post('tickets/{ticket}/dispositions/decide',[DispositionController::class,'decide'])->name('dispositions.decide');
        Route::get('kepala/statistik', [\App\Http\Controllers\Head\DashboardController::class,'index'])->name('head.stats');
        Route::get('kepala/export/{type}', [\App\Http\Controllers\Head\ReportController::class,'export'])->name('head.export');
        Route::get('kepala/disposisi', [\App\Http\Controllers\Head\DispositionController::class,'index'])->name('head.dispositions.index');
        Route::get('kepala/terlambat', [\App\Http\Controllers\Head\LateTicketsController::class,'index'])->name('head.late.index');
        Route::post('kepala/statistik/export-pdf', [StatsExportController::class,'export'])->name('head.stats.export');
        Route::get('kepala/tickets', [TicketHeadController::class,'index'])->name('head.tickets.index');
        Route::get('kepala/tickets/{ticket}', [TicketHeadController::class,'show'])->name('head.tickets.show');
    });
});

require __DIR__.'/auth.php';
