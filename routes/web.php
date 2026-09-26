<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EntertainmentController;
use App\Http\Controllers\AdminController;


// ===== AUTH =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect()->route('entertainment.index');
    });

    // ===== PROFILE =====
    Route::get('/profile', [EntertainmentController::class, 'profile'])->name('profile');
    Route::post('/profile/password', [EntertainmentController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/update-password', [EntertainmentController::class, 'updatePassword'])->name('entertainment.updatePassword');
    Route::post('/users/{id}/reset-password', [EntertainmentController::class, 'resetPassword'])->name('users.resetPassword');

    // ===== REPORT & EXPORT (WAJIB sebelum route {id}) =====
    Route::get('/entertainment/report', [EntertainmentController::class, 'report'])->name('entertainment.report');
    Route::get('/entertainment/export', [EntertainmentController::class, 'export'])->name('entertainment.export');

    // ===== ENTERTAINMENT =====
    Route::get('/entertainment', [EntertainmentController::class, 'index'])->name('entertainment.index');
    Route::get('/entertainment/create', [EntertainmentController::class, 'create'])->name('entertainment.create');
    Route::post('/entertainment', [EntertainmentController::class, 'store'])->name('entertainment.store');
    Route::get('/entertainment/{id}', [EntertainmentController::class, 'show'])->name('entertainment.show');
    Route::get('/entertainment/{id}/edit', [EntertainmentController::class, 'edit'])->name('entertainment.edit');
    Route::put('/entertainment/{id}', [EntertainmentController::class, 'update'])->name('entertainment.update');
    Route::get('/entertainment/{id}/cetak', [EntertainmentController::class, 'cetak'])->name('entertainment.cetak');
    Route::post('/entertainment/{id}/approve', [EntertainmentController::class, 'approve'])->name('entertainment.approve');
    Route::post('/entertainment/{id}/reject', [EntertainmentController::class, 'reject'])->name('entertainment.reject');

        // ===== ADMIN AREA =====
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::post('/users/{id}/reset-password', [AdminController::class, 'resetUserPassword'])->name('users.reset');
        Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });

    // ===== EMAIL PREVIEW (DEV & VERIFICATION - LOCAL ONLY) =====
    if (app()->environment('local')) {
        Route::get('/email-preview/new-request', function () {
            $requestItem = \App\Models\EntertainmentRequest::with('user')->latest('id')->first();
            if (!$requestItem) {
                $requestItem = new \App\Models\EntertainmentRequest([
                    'id' => 1,
                    'request_no' => 'REQ/CS/09/26/0001',
                    'request_date' => date('Y-m-d'),
                    'company' => 'Sample Company',
                    'guest_name' => 'Sample Guest',
                    'department' => 'Legran',
                    'entertainer' => 'Sample Entertainer',
                    'status' => 'Pending',
                    'items_order' => "1. Executive Lounge Dinner for 4 Pax\n2. Fine Wine & Beverages Package",
                    'purpose' => 'Jamuan makan malam bersama klien.',
                ]);
            } else {
                $requestItem = clone $requestItem;
                $requestItem->status = 'Pending';
            }

            $hodUser = \App\Models\User::where('role', 'Head of Department')
                ->where('department', $requestItem->department)
                ->first();
            $targetName = $hodUser ? $hodUser->name : ($requestItem->user ? $requestItem->user->name : 'Head of Department');
            $targetGender = $hodUser ? ($hodUser->gender ?? 'Male') : 'Male';

            return new \App\Mail\NewRequestMail($requestItem, $targetName, 'Head of Department', $targetGender);
        })->name('email.preview.new');

        Route::get('/email-preview/approval', function () {
            $requestItem = \App\Models\EntertainmentRequest::with('user')->latest('id')->first();
            if (!$requestItem) {
                $requestItem = new \App\Models\EntertainmentRequest([
                    'id' => 1,
                    'request_no' => 'REQ/CS/09/26/0001',
                    'request_date' => date('Y-m-d'),
                    'company' => 'Sample Company',
                    'guest_name' => 'Sample Guest',
                    'department' => 'Legran',
                    'entertainer' => 'Sample Entertainer',
                    'status' => 'Acknowledged',
                    'items_order' => "1. Executive Lounge Dinner for 4 Pax\n2. Fine Wine & Beverages Package",
                    'purpose' => 'Jamuan makan malam bersama klien.',
                ]);
            } else {
                $requestItem = clone $requestItem;
                $requestItem->status = 'Acknowledged';
            }

            $fcUser = \App\Models\User::where('role', 'Financial Controller')->first();
            $targetName = $fcUser ? $fcUser->name : 'Financial Controller';
            $targetGender = $fcUser ? ($fcUser->gender ?? 'Male') : 'Male';

            return new \App\Mail\ApprovalNotificationMail($requestItem, 'Financial Controller', 'approved by the Head of Department (HOD)', $targetName, $targetGender);
        })->name('email.preview.approval');
    }

    Route::get('/', function () {
        if (auth()->check() && auth()->user()->role === 'Admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('entertainment.index');
    });
});