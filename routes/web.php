<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AttendanceImportController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\LeaveCategoryController;
use App\Http\Controllers\Admin\MonthlyRecapController;
use App\Http\Controllers\Admin\ProdiEventController;
use App\Http\Controllers\Dosen\DashboardController;
use App\Http\Controllers\Dosen\LeaveRequestController;
use App\Http\Controllers\Dosen\ReplacementActivityController;
use App\Http\Controllers\Guest\PublicBoardController;
use App\Http\Controllers\Kaprodi\ApprovalController;
use App\Http\Controllers\Kaprodi\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicBoardController::class, 'index'])->name('guest.index');

Route::get('/__preview/{role}', function (Request $request, string $role) {
    abort_unless(app()->environment('local'), 404);
    $user = \App\Models\User::where('role', $role)->firstOrFail();
    Auth::login($user);
    $to = $request->query('to', match ($role) {
        'admin' => '/admin/employees',
        'kaprodi' => '/kaprodi/approvals',
        'dosen' => '/dosen/dashboard',
        default => abort(404),
    });
    abort_unless(str_starts_with($to, '/'), 400);

    return redirect($to);
});

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([...$credentials, 'is_active' => true], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak valid.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return match ($request->user()->role) {
            'admin' => redirect()->intended(route('admin.employees.index')),
            'kaprodi' => redirect()->intended(route('kaprodi.approvals.index')),
            default => redirect()->intended(route('dosen.dashboard')),
        };
    })->name('login.store');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('guest.index');
})->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('leaves', LeaveRequestController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['leaves' => 'leave']);
    Route::get('/replacement-activities', [ReplacementActivityController::class, 'index'])->name('replacements.index');
    Route::post('/replacement-activities', [ReplacementActivityController::class, 'store'])->name('replacements.store');
});

Route::middleware(['auth', 'role:kaprodi'])->prefix('kaprodi')->name('kaprodi.')->group(function () {
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::get('/approvals/{leave}', [ApprovalController::class, 'show'])->name('approvals.show');
    Route::patch('/approvals/{leave}', [ApprovalController::class, 'update'])->name('approvals.update');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('employees', EmployeeController::class)->except(['show']);
    Route::resource('categories', LeaveCategoryController::class)->except(['show']);
    Route::get('/attendances', [AttendanceImportController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/import', [AttendanceImportController::class, 'create'])->name('attendances.import');
    Route::post('/attendances/import', [AttendanceImportController::class, 'store'])->name('attendances.store');
    Route::resource('events', ProdiEventController::class)->except(['show']);
    Route::get('/events/{event}/attendance', [ProdiEventController::class, 'attendance'])->name('events.attendance');
    Route::post('/events/{event}/attendance', [ProdiEventController::class, 'recordAttendance'])->name('events.attendance.store');
    Route::resource('announcements', AnnouncementController::class)->except(['show']);
    Route::get('/recap', [MonthlyRecapController::class, 'index'])->name('recap.index');
});
