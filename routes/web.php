<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// Public routes (tidak perlu login)
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('welcome');

// Authentication Routes (manual)
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
// Override default password email to custom request controller
Route::post('password/email', [\App\Http\Controllers\PasswordResetRequestController::class, 'store'])->name('password.email');
// Remove these as we don't use token based reset anymore
// Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
// Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Protected routes (perlu login)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    
    // Debug routes (hanya untuk development)
    Route::get('/debug/webcam/{document}', [DocumentController::class, 'debugWebcamFiles'])
        ->name('debug.webcam');
    
    Route::post('/debug/fix-webcam/{document}', [DocumentController::class, 'fixWebcamFiles'])
        ->name('fix.webcam');
    
    // Quick debug endpoint for JS
    Route::get('/api/check-file/{id}', function($id) {
        $file = \App\Models\DocumentFile::find($id);
        if (!$file) {
            return response()->json(['error' => 'File not found'], 404);
        }
        
        $exists = \Illuminate\Support\Facades\Storage::disk('public')->exists($file->file_path);
        
        return response()->json([
            'id' => $file->id,
            'original_name' => $file->original_name,
            'file_path' => $file->file_path,
            'exists' => $exists,
            'full_path' => $exists ? \Illuminate\Support\Facades\Storage::disk('public')->path($file->file_path) : null,
            'url' => $exists ? \Illuminate\Support\Facades\Storage::disk('public')->url($file->file_path) : null,
            'category' => $file->category,
        ]);
    });
    
    // Custom routes custom must be before resource to avoid masking
    Route::get('documents/download-all-zip', [DocumentController::class, 'downloadAllZip'])
        ->name('documents.download-all-zip');
    Route::get('documents/export/excel', [DocumentController::class, 'exportExcel'])
        ->name('documents.export');
        
    // Documents Routes
    Route::resource('documents', DocumentController::class);
    
    // Custom routes untuk documents
    Route::get('documents/{document}/view', [DocumentController::class, 'viewFile'])
        ->name('documents.view');
    Route::get('documents/{document}/download', [DocumentController::class, 'downloadFile'])
        ->name('documents.download');
    Route::get('documents/{document}/zip', [DocumentController::class, 'downloadZip'])
        ->name('documents.download-zip');
    Route::get('documents/file/{id}/view', [DocumentController::class, 'viewDocumentFile'])
        ->name('documents.view-file');
    Route::get('documents/file/{id}', [DocumentController::class, 'downloadDocumentFile'])
        ->name('documents.download-file');
    Route::delete('documents/file/{id}', [DocumentController::class, 'destroyFile'])
        ->name('documents.delete-file');

    // Self Change Password (All Users)
    Route::get('/change-password', [\App\Http\Controllers\ChangePasswordController::class, 'showForm'])->name('password.change.form');
    Route::put('/change-password', [\App\Http\Controllers\ChangePasswordController::class, 'update'])->name('password.change.update');

    // User Management Routes (Super Admin only)
    // User Management Routes (Super Admin only)
    Route::middleware(['isSuperAdmin'])->prefix('admin')->group(function () {
        // User Password Management
        Route::get('/reset-password', [\App\Http\Controllers\UserPasswordController::class, 'resetPasswordIndex'])->name('users.reset-password');
        Route::put('/reset-password/{user}', [\App\Http\Controllers\UserPasswordController::class, 'resetPassword'])->name('users.reset');

        // Resource default routes (Wildcards LAST)
        // Note: Resource routes are typically plural /users. 
        // We keep them here but they are NOT prefixed with 'admin' in the user's original request implies only reset-password was 'admin'.
        // BUT the user asked to ensure the group has prefix 'admin'.
        // Creating a sub-group or just putting reset-password here?
        // Let's follow the user's explicit code snippet for the reset password part.
    });
    
    // Legacy generic users resource (keep as is or move? User only specified the reset password part).
    // Let's keep the resource route separate to avoid breaking other user management features if they expect /users
    Route::middleware(['can:super_admin'])->group(function () {
        Route::resource('users', UserController::class);
    });

    // Password Request Management
    // Password Reset Request (Legacy/Notifications)
    Route::put('/admin/password-requests/{id}', [\App\Http\Controllers\PasswordResetRequestController::class, 'update'])->name('admin.password-requests.update');
    Route::delete('/admin/password-requests/{id}', [\App\Http\Controllers\PasswordResetRequestController::class, 'destroy'])->name('admin.password-requests.destroy');
});