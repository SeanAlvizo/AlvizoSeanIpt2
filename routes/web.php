<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserSettingsController;
use App\Models\Department;
use App\Models\Course;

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

// Add a simple login page using the uploaded background image
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Redirect root to the login page so the app opens on login
Route::get('/', function () {
    return redirect('/login');
});

// Auth routes
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
    Route::get('/dashboard/faculty', function () {
        $departments = Department::orderBy('name')->get();
        return view('sections.faculty', compact('departments'));
    })->name('dashboard.faculty');

    Route::get('/dashboard/students', function () {
        $departments = Department::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();
        return view('sections.students', compact('departments','courses'));
    })->name('dashboard.students');
    Route::get('/dashboard/reports', function () { return view('sections.reports'); })->name('dashboard.reports');
    Route::get('/dashboard/settings', function () {
        // pass current lists so other pages can pick them up after changes
        $departments = Department::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();
        return view('sections.settings', compact('departments','courses'));
    })->name('dashboard.settings');

    // Web POST fallbacks for forms (server-side save) so Save works even if JS is not available
    Route::post('/dashboard/settings/courses', function (\Illuminate\Http\Request $request) {
        $data = $request->validate([
            'code' => ['required','string','max:50','unique:courses,code'],
            'name' => ['required','string','max:255'],
            'department' => ['nullable','string','max:255'],
        ]);
        $data['status'] = 'active';
        \App\Models\Course::create($data);
        return redirect()->back();
    })->name('dashboard.settings.course.store');

    Route::post('/dashboard/settings/departments', function (\Illuminate\Http\Request $request) {
        $data = $request->validate([
            'code' => ['required','string','max:50','unique:departments,code'],
            'name' => ['required','string','max:255'],
        ]);
        $data['status'] = 'active';
        \App\Models\Department::create($data);
        return redirect()->back();
    })->name('dashboard.settings.department.store');

    Route::post('/dashboard/settings/academic-years', function (\Illuminate\Http\Request $request) {
        $data = $request->validate([
            'year' => ['required','string','max:50','unique:academic_years,year'],
        ]);
        $data['status'] = 'active';
        \App\Models\AcademicYear::create($data);
        return redirect()->back();
    })->name('dashboard.settings.academic.store');

    // User settings
    Route::post('/dashboard/profile', [UserSettingsController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/dashboard/password', [UserSettingsController::class, 'updatePassword'])->name('user.password.update');
});
