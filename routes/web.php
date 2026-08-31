<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\OptionController;
use App\Http\Controllers\Admin\ReservationAdminController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Actions\Bookings\LinkGuestBookingsToUserAction;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/reservation', [ReservationController::class, 'create'])->name('reservation.create');
Route::post('/reservation/confirm', [ReservationController::class, 'confirm'])->name('reservation.confirm');
Route::post('/reservation', [ReservationController::class, 'store'])->name('reservation.store');
Route::get('/reservation/success/{id}', [ReservationController::class, 'success'])->name('reservation.success');
Route::get('/ticket/{passengerId}/download', [ReservationController::class, 'downloadTicketPdf'])->name('ticket.download');
Route::get('/api/seats/booked/{scheduleId}', [ReservationController::class, 'bookedSeatsJson'])->name('api.seats.booked');

// Authentication routes
Route::get('/login', function () {
    return view('auth.login'); })->name('login');
Route::get('/register', function () {
    return view('auth.register'); })->name('register');

Route::post('/register', function (\Illuminate\Http\Request $request, LinkGuestBookingsToUserAction $linkAction) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'customer',
    ]);

    Illuminate\Support\Facades\Auth::login($user);
    $linkAction->execute($user);

    return redirect()->route('customer.dashboard');
});

Route::post('/login', function (\Illuminate\Http\Request $request, LinkGuestBookingsToUserAction $linkAction) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Illuminate\Support\Facades\Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $user = auth()->user();
        $linkAction->execute($user);

        if ($user->role === 'admin') {
            return redirect()->intended('admin/dashboard');
        }
        return redirect()->intended('customer/dashboard');
    }

    return back()->withErrors(['email' => 'The provided credentials do not match our records.'])->onlyInput('email');
});

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');


// Customer Portal
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings', [\App\Http\Controllers\CustomerController::class, 'bookings'])->name('bookings');
});

// Admin Panel Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Schedule Trash Module
    Route::get('schedules/trash', [ScheduleController::class, 'trash'])->name('schedules.trash');
    Route::post('schedules/{id}/restore', [ScheduleController::class, 'restore'])->name('schedules.restore');
    Route::delete('schedules/{id}/force-delete', [ScheduleController::class, 'forceDelete'])->name('schedules.force-delete');
    Route::resource('schedules', ScheduleController::class);

    Route::resource('options', OptionController::class);
    Route::resource('users', UserController::class);

    Route::get('reservations', [ReservationAdminController::class, 'index'])->name('reservations.index');
    Route::get('reservations/{id}', [ReservationAdminController::class, 'show'])->name('reservations.show');
    Route::patch('reservations/{id}/status', [ReservationAdminController::class, 'updateStatus'])->name('reservations.updateStatus');
    Route::delete('reservations/{id}', [ReservationAdminController::class, 'destroy'])->name('reservations.destroy');
    Route::post('reservations/{id}/restore', [ReservationAdminController::class, 'restore'])->name('reservations.restore');

    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('transactions/{id}/tickets/download', [TransactionController::class, 'downloadTicket'])->name('transactions.download-ticket');

    Route::get('tickets', [ReservationAdminController::class, 'tickets'])->name('tickets.index');
    Route::get('tickets/verify/{code}', [ReservationAdminController::class, 'verifyTicket'])
        ->where('code', '[A-Za-z0-9\-]+')
        ->name('tickets.verify');
    Route::patch('tickets/{id}/checkin', [ReservationAdminController::class, 'checkinTicket'])->name('tickets.checkin');
});
