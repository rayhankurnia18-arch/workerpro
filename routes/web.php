<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BenefitController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JaminanPaymentController;
use App\Http\Controllers\AiChatController;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/verify-email', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::post('/resend-verification', [AuthController::class, 'resendVerificationLink'])->name('verification.resend');

    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('forgot.post');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
});

Route::get('/verify-email/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware('signed')
    ->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/beranda', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | AI Chat
    |--------------------------------------------------------------------------
    */
    Route::get('/ai-chat', [AiChatController::class, 'index'])->name('ai.chat');
    Route::post('/ai-chat', [AiChatController::class, 'ask'])->name('ai.chat.ask');

    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/lowongan', [AdminController::class, 'jobs'])->name('admin.jobs');
    Route::get('/admin/lowongan/tambah', [AdminController::class, 'createJob'])->name('admin.jobs.create');
    Route::post('/admin/lowongan/tambah', [AdminController::class, 'storeJob'])->name('admin.jobs.store');

    Route::get('/admin/lamaran', [AdminController::class, 'applications'])->name('admin.applications');
    Route::post('/admin/lamaran/{application}/status', [AdminController::class, 'updateApplicationStatus'])->name('admin.applications.status');

    Route::get('/admin/bpjs', [AdminController::class, 'benefitClaims'])->name('admin.benefit.claims');
    Route::post('/admin/bpjs/{claim}/status', [AdminController::class, 'updateBenefitClaimStatus'])->name('admin.benefit.claims.status');

    /*
    |--------------------------------------------------------------------------
    | Pelatihan
    |--------------------------------------------------------------------------
    */
    Route::get('/pelatihan-ai/assessment', [CourseController::class, 'assessment'])->name('courses.assessment');
    Route::post('/pelatihan-ai/assessment', [CourseController::class, 'saveAssessment'])->name('courses.assessment.save');

    Route::get('/pelatihan-ai/modul', [CourseController::class, 'modules'])->name('courses.modules');
    Route::get('/pelatihan-ai/modul/{moduleSlug}/pelajaran/{lessonNumber}', [CourseController::class, 'lesson'])->name('courses.lesson');
    Route::post('/pelatihan-ai/modul/{moduleSlug}/pelajaran/{lessonNumber}/selesai', [CourseController::class, 'completeLesson'])->name('courses.lesson.complete');

    Route::get('/pelatihan-ai/kuis', [CourseController::class, 'quiz'])->name('courses.quiz');
    Route::post('/pelatihan-ai/kuis', [CourseController::class, 'submitQuiz'])->name('courses.quiz.submit');
    Route::get('/pelatihan-ai/hasil-kuis/{attempt}', [CourseController::class, 'quizResult'])->name('courses.quiz.result');
    Route::get('/pelatihan-ai/sertifikat', [CourseController::class, 'certificate'])->name('courses.certificate');

    /*
    |--------------------------------------------------------------------------
    | Cari Kerja
    |--------------------------------------------------------------------------
    */
    Route::get('/cari-pekerjaan', [JobController::class, 'index'])->name('jobs.index');
    Route::post('/cari-pekerjaan/skill', [JobController::class, 'addSkill'])->name('jobs.skill.add');
    Route::get('/cari-pekerjaan/lamar', [JobController::class, 'applyForm'])->name('jobs.apply.form');
    Route::post('/cari-pekerjaan/lamar', [JobController::class, 'apply'])->name('jobs.apply');
    Route::get('/lamaran-saya', [JobController::class, 'applications'])->name('jobs.applications');

    /*
    |--------------------------------------------------------------------------
    | Jaminan Sosial / BPJS
    |--------------------------------------------------------------------------
    */
    Route::get('/jaminan', [BenefitController::class, 'index'])->name('benefits.index');
    Route::post('/jaminan/klaim', [BenefitController::class, 'claim'])->name('benefits.claim');

    /*
    |--------------------------------------------------------------------------
    | Payment Jaminan Sosial - Midtrans
    |--------------------------------------------------------------------------
    */
    Route::get('/jaminan/pembayaran', [JaminanPaymentController::class, 'create'])
        ->name('benefits.payment');

    Route::post('/jaminan/pembayaran', [JaminanPaymentController::class, 'create'])
        ->name('benefits.pay');

    Route::get('/jaminan/payment', [JaminanPaymentController::class, 'create'])
        ->name('jaminan.payment');

    /*
    |--------------------------------------------------------------------------
    | Profil
    |--------------------------------------------------------------------------
    */
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil/edit', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/skill', [ProfileController::class, 'addSkill'])->name('profile.skill.add');
});