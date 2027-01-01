<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\LmsController;
use App\Http\Controllers\EpsPaymentController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Amar Bangla Academy - LMS Routes
|--------------------------------------------------------------------------
*/

// Serve academy logo cleanly if requested directly via /storage/AmarBanglaAcademy.png
Route::get('/storage/AmarBanglaAcademy.png', function () {
    $path = storage_path('AmarBanglaAcademy.png');
    if (file_exists($path)) {
        return response()->file($path, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
    abort(404);
});

// LMS Landing Page (Flagship Course Showcase, Curriculum, Instructors, Fees, Supports)
Route::get('/', [LmsController::class, 'index'])->name('home');

// Dedicated Public Demo Class Recording Landing Page
Route::get('/demo-class', [LmsController::class, 'demoClass'])->name('demo.class');

// Course Detail Showcase
Route::get('/courses/{slug}', [LmsController::class, 'courseDetail'])->name('courses.show');

// Online Payment & Checkout
Route::get('/courses/{slug}/checkout', [LmsController::class, 'checkout'])->name('courses.checkout');
Route::post('/courses/{slug}/enroll', [LmsController::class, 'processPayment'])->name('courses.enroll');
Route::get('/enrollment/success/{id}', [LmsController::class, 'paymentSuccess'])->name('payment.success');

// EPS Easy Payment System Gateway Routes (bKash, Nagad, Rocket, Cards)
Route::post('/courses/{slug}/eps-pay', [EpsPaymentController::class, 'pay'])->name('eps.pay');
Route::match(['get', 'post'], '/payment/eps/success', [EpsPaymentController::class, 'success'])->name('eps.success');
Route::match(['get', 'post'], '/payment/eps/fail', [EpsPaymentController::class, 'fail'])->name('eps.fail');
Route::match(['get', 'post'], '/payment/eps/cancel', [EpsPaymentController::class, 'cancel'])->name('eps.cancel');

// Live Classrooms & Exams Showcase
Route::get('/live-classes', [LmsController::class, 'liveClasses'])->name('live.classes');
Route::get('/exams', [LmsController::class, 'exams'])->name('exams.index');

// Public Certificate Verification & Printable Showcase
Route::get('/certificates/verify/{certificate_number?}', [CertificateController::class, 'verify'])->name('certificates.verify');
Route::get('/certificates/{certificate_number}/download', [CertificateController::class, 'download'])->name('certificates.download');
Route::get('/certificates/{certificate_number}', [CertificateController::class, 'show'])->name('certificates.show');

// Student Authentication
Route::get('/login', [StudentAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [StudentAuthController::class, 'login'])->name('login.post');
Route::get('/student/login', [StudentAuthController::class, 'showLoginForm'])->name('student.login');
Route::post('/student/logout', [StudentAuthController::class, 'logout'])->name('student.logout');
Route::get('/student/logout', [StudentAuthController::class, 'logout']);
Route::get('/logout', [StudentAuthController::class, 'logout'])->name('logout');

// Forgot Password via SMS OTP (voice.adibarta.com)
Route::get('/forgot-password', [StudentAuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [StudentAuthController::class, 'sendPasswordOtp'])->name('password.send-otp');
Route::get('/reset-password', [StudentAuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [StudentAuthController::class, 'resetPasswordWithOtp'])->name('password.update');

// Public Support Desk
Route::get('/support', [SupportController::class, 'publicIndex'])->name('support.index');
Route::post('/support', [SupportController::class, 'publicStore'])->name('support.store');

// Student LMS Portal
Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/classroom', [StudentController::class, 'classroom'])->name('classroom');
    Route::get('/live-class', [StudentController::class, 'joinLiveClass'])->name('live-class');
    Route::get('/recordings/{meeting}', [StudentController::class, 'watchRecording'])->name('recordings.watch');
    Route::get('/materials/{material}/view', [StudentController::class, 'viewMaterial'])->name('materials.view');
    Route::get('/materials/{material}/download', [StudentController::class, 'downloadMaterial'])->name('materials.download');
    Route::get('/certificate', [StudentController::class, 'certificate'])->name('certificate');

    // Student Support Tickets
    Route::get('/support', [SupportController::class, 'studentIndex'])->name('support.index');
    Route::post('/support', [SupportController::class, 'studentStore'])->name('support.store');
    Route::get('/support/{ticket}', [SupportController::class, 'studentShow'])->name('support.show');
    Route::post('/support/{ticket}/reply', [SupportController::class, 'studentReply'])->name('support.reply');
});

// Admin Panel Authentication & Student Management
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminController::class, 'login'])->name('login.post');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.students'))->name('dashboard');
        Route::get('/students', [AdminController::class, 'students'])->name('students');
        Route::post('/students/store', [AdminController::class, 'storeStudent'])->name('students.store');

        // Batch Management (Dynamic Batches with Shared Course Content)
        Route::get('/batches', [AdminController::class, 'batchesIndex'])->name('batches.index');
        Route::post('/batches', [AdminController::class, 'storeBatch'])->name('batches.store');
        Route::put('/batches/{batch}', [AdminController::class, 'updateBatch'])->name('batches.update');
        Route::post('/batches/{batch}/toggle-enrollment', [AdminController::class, 'toggleBatchEnrollment'])->name('batches.toggle-enrollment');
        Route::delete('/batches/{batch}', [AdminController::class, 'destroyBatch'])->name('batches.destroy');

        Route::get('/live-meetings', [AdminController::class, 'liveMeetings'])->name('live-meetings');
        Route::post('/meetings', [AdminController::class, 'storeMeeting'])->name('meetings.store');
        Route::put('/meetings/{meeting}', [AdminController::class, 'updateMeeting'])->name('meetings.update');
        Route::post('/meetings/{meeting}/recording', [AdminController::class, 'updateRecording'])->name('meetings.recording.update');
        Route::delete('/meetings/{meeting}/recording', [AdminController::class, 'removeRecording'])->name('meetings.recording.destroy');
        Route::post('/meetings/{meeting}/toggle-public-recording', [AdminController::class, 'togglePublicRecording'])->name('meetings.toggle-public-recording');
        Route::post('/meetings/{meeting}/toggle-live', [AdminController::class, 'toggleMeetingLive'])->name('meetings.toggle-live');
        Route::delete('/meetings/{meeting}', [AdminController::class, 'destroyMeeting'])->name('meetings.destroy');

        // Course Materials Management under each class/meeting
        Route::get('/meetings/{meeting}/materials', [AdminController::class, 'getMeetingMaterials'])->name('meetings.materials.index');
        Route::post('/meetings/{meeting}/materials', [AdminController::class, 'uploadMeetingMaterial'])->name('meetings.materials.store');
        Route::delete('/materials/{material}', [AdminController::class, 'destroyMaterial'])->name('materials.destroy');
        Route::get('/materials/{material}/download', [AdminController::class, 'downloadMaterial'])->name('materials.download');
        Route::get('/materials/{material}/view', [AdminController::class, 'viewMaterial'])->name('materials.view');

        Route::get('/students/export', [AdminController::class, 'exportCsv'])->name('students.export');
        Route::get('/students/whatsapp-group-data', [AdminController::class, 'whatsappGroupData'])->name('students.whatsapp-group-data');
        Route::get('/students/whatsapp-contacts-csv', [AdminController::class, 'exportWhatsappContactsCsv'])->name('students.whatsapp-contacts-csv');
        Route::post('/batches/{batch}/whatsapp-link', [AdminController::class, 'saveBatchWhatsappLink'])->name('batches.whatsapp-link');
        Route::post('/students/clean-duplicates', [AdminController::class, 'cleanDuplicates'])->name('students.clean-duplicates');
        Route::patch('/payments/{payment}/status', [AdminController::class, 'updateStatus'])->name('payments.update-status');
        Route::delete('/payments/{payment}', [AdminController::class, 'destroyPayment'])->name('payments.destroy');
        Route::post('/payments/{payment}/verify-eps', [AdminController::class, 'verifyEps'])->name('payments.verify-eps');
        Route::post('/courses/{course}/update-meeting', [AdminController::class, 'updateMeetingLink'])->name('courses.update-meeting');
        Route::post('/students/{enrollment}/credentials', [AdminController::class, 'manageStudentAccount'])->name('students.credentials');

        // Live Class Attendance Management
        Route::get('/attendance', [AdminController::class, 'attendanceIndex'])->name('attendance.index');
        Route::post('/attendance/sessions', [AdminController::class, 'storeAttendanceSession'])->name('attendance.sessions.store');
        Route::get('/attendance/sessions/{session}', [AdminController::class, 'showAttendanceSession'])->name('attendance.session');
        Route::post('/attendance/sessions/{session}/toggle', [AdminController::class, 'toggleAttendance'])->name('attendance.toggle');
        Route::post('/attendance/sessions/{session}/mark-all-present', [AdminController::class, 'markAllPresent'])->name('attendance.mark-all-present');
        Route::delete('/attendance/sessions/{session}', [AdminController::class, 'destroyAttendanceSession'])->name('attendance.sessions.destroy');
        Route::get('/attendance/students', [AdminController::class, 'attendanceStudents'])->name('attendance.students');

        // Course Completion Certificates Management
        Route::get('/certificates', [AdminController::class, 'certificates'])->name('certificates.index');
        Route::post('/certificates/issue', [AdminController::class, 'issueCertificate'])->name('certificates.issue');
        Route::post('/certificates/{certificate}/revoke', [AdminController::class, 'revokeCertificate'])->name('certificates.revoke');
        Route::post('/certificates/{certificate}/reissue', [AdminController::class, 'reissueCertificate'])->name('certificates.reissue');
        Route::delete('/certificates/{certificate}', [AdminController::class, 'destroyCertificate'])->name('certificates.destroy');

        // Website Visitors Log
        Route::get('/visitors', [AdminController::class, 'visitors'])->name('visitors.index');
        Route::delete('/visitors/clear', [AdminController::class, 'clearVisitors'])->name('visitors.clear');

        // Support System Management
        Route::get('/support', [AdminController::class, 'supportIndex'])->name('support.index');
        Route::get('/support/{ticket}', [AdminController::class, 'supportShow'])->name('support.show');
        Route::post('/support/{ticket}/reply', [AdminController::class, 'supportReply'])->name('support.reply');
        Route::patch('/support/{ticket}/status', [AdminController::class, 'supportUpdateStatus'])->name('support.status');

        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        Route::get('/logout', [AdminController::class, 'logout']); // allow GET logout
    });
});

