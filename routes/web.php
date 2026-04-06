<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BookCopyController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SchoolYearController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Library management — admin & librarian only
    Route::middleware('role:admin,librarian')->group(function () {
        Route::resource('books', BookController::class);
        Route::post('/books/{book}/copies', [BookCopyController::class, 'store'])->name('books.copies.store');
        Route::get('/copies/{copy}/edit', [BookCopyController::class, 'edit'])->name('copies.edit');
        Route::put('/copies/{copy}', [BookCopyController::class, 'update'])->name('copies.update');
        Route::put('/copies/{copy}/status', [BookCopyController::class, 'updateStatus'])->name('copies.status');
        Route::delete('/copies/{copy}', [BookCopyController::class, 'destroy'])->name('copies.destroy');

        Route::resource('students', StudentController::class);
        Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
        Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');

        // Borrowing
        Route::get('/borrowing', [BorrowingController::class, 'index'])->name('borrowing.index');
        Route::get('/borrowing/search-book', [BorrowingController::class, 'searchBook'])->name('borrowing.search-book');
        Route::get('/borrowing/search-borrower', [BorrowingController::class, 'searchBorrower'])->name('borrowing.search-borrower');
        Route::post('/borrowing/checkout', [BorrowingController::class, 'checkout'])->name('borrowing.checkout');
        Route::post('/borrowing/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowing.return');
        Route::get('/borrowing/active', [BorrowingController::class, 'active'])->name('borrowing.active');
        Route::get('/borrowing/overdue', [BorrowingController::class, 'overdue'])->name('borrowing.overdue');
        Route::get('/borrowing/{borrowing}/overdue-notice', [BorrowingController::class, 'overdueNotice'])->name('borrowing.overdue-notice');
        Route::get('/borrowing/history', [BorrowingController::class, 'history'])->name('borrowing.history');

        // Fines
        Route::get('/fines', [FineController::class, 'index'])->name('fines.index');
        Route::post('/fines/{fine}/pay', [FineController::class, 'pay'])->name('fines.pay');
        Route::post('/fines/{fine}/waive', [FineController::class, 'waive'])->name('fines.waive');

        // Reservations
        Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
        Route::get('/reservations/search-book', [ReservationController::class, 'searchBook'])->name('reservations.search-book');
        Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
        Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
        Route::post('/reservations/{reservation}/fulfill', [ReservationController::class, 'fulfill'])->name('reservations.fulfill');

        // Donors
        Route::resource('donors', DonorController::class)->except(['show']);

        // Donations
        Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
        Route::get('/donations/create', [DonationController::class, 'create'])->name('donations.create');
        Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');
        Route::get('/donations/{donation}', [DonationController::class, 'show'])->name('donations.show');
        Route::get('/donations/{donation}/acknowledgment', [DonationController::class, 'acknowledgment'])->name('donations.acknowledgment');
        Route::post('/donations/{donation}/acknowledge', [DonationController::class, 'markAcknowledged'])->name('donations.acknowledge');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
        Route::get('/reports/circulation', [ReportController::class, 'circulation'])->name('reports.circulation');
        Route::get('/reports/overdue', [ReportController::class, 'overdue'])->name('reports.overdue');
        Route::get('/reports/popular', [ReportController::class, 'popular'])->name('reports.popular');
        Route::get('/reports/donations', [ReportController::class, 'donations'])->name('reports.donations');
        Route::get('/reports/annual', [ReportController::class, 'annual'])->name('reports.annual');
    });

    // Teacher — my borrowings
    Route::middleware('role:teacher')->group(function () {
        Route::get('/my-borrowings', [BorrowingController::class, 'myBorrowings'])->name('borrowing.my');
    });

    // Admin only
    Route::middleware('role:admin')->group(function () {
        // Users
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
        Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

        // School Years
        Route::get('/school-years', [SchoolYearController::class, 'index'])->name('school-years.index');
        Route::post('/school-years', [SchoolYearController::class, 'store'])->name('school-years.store');
        Route::patch('/school-years/{schoolYear}/set-current', [SchoolYearController::class, 'setCurrent'])->name('school-years.set-current');
        Route::patch('/school-years/{schoolYear}/archive', [SchoolYearController::class, 'archive'])->name('school-years.archive');
    });
});

require __DIR__.'/auth.php';
