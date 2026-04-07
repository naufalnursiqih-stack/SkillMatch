<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MatchingController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\PortfolioController;

/*
|--------------------------------------------------------------------------
| Web Routes - SKILLMATCH COMPLETE
|--------------------------------------------------------------------------
*/

// ============================================
// LANDING PAGE & AUTH
// ============================================

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// ============================================
// AUTHENTICATED ROUTES
// ============================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [MatchingController::class, 'dashboard'])->name('dashboard');
    Route::post('/projects/{projectId}/kick/{memberId}', [ProjectController::class, 'kickMember'])->name('projects.kick');

    // ============================================
    // PROFILE ROUTES (UPDATED)
    // ============================================

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password');
        Route::post('/skills', [ProfileController::class, 'updateSkills'])->name('skills');
    });

    // Public Profile View
    Route::get('/user/{userId}', [ProfileController::class, 'show'])->name('user.profile');

    // ============================================
    // PORTFOLIO ROUTES (NEW)
    // ============================================

    Route::prefix('portfolio')->name('portfolio.')->group(function () {
        Route::post('/store', [ProfileController::class, 'storePortfolio'])->name('store');
        Route::delete('/{id}', [ProfileController::class, 'deletePortfolio'])->name('destroy');
    });

    // ============================================
    // EXPERIENCE ROUTES (NEW)
    // ============================================

    Route::prefix('experience')->name('experience.')->group(function () {
        Route::post('/store', [ProfileController::class, 'storeExperience'])->name('store');
        Route::delete('/{id}', [ProfileController::class, 'deleteExperience'])->name('destroy');
    });

    // ============================================
    // INTERESTS ROUTES (NEW)
    // ============================================

    Route::post('/profile/interests', [ProfileController::class, 'updateInterests'])->name('interests.update');

    // ============================================
    // SKILLS ROUTES
    // ============================================

    Route::prefix('skills')->name('skills.')->group(function () {
        Route::get('/', [SkillController::class, 'index'])->name('index');
        Route::post('/store', [SkillController::class, 'store'])->name('store');
        Route::delete('/{id}', [SkillController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // PROJECT ROUTES (UPDATED)
    // ============================================

    Route::prefix('projects')->name('projects.')->group(function () {
        // List & Create
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/store', [ProjectController::class, 'store'])->name('store');

        // My Projects
        Route::get('/my-projects', [ProjectController::class, 'myProjects'])->name('my');

        // Project Details
        Route::get('/{id}', [ProjectController::class, 'detail'])->name('detail');

        // Join Project (with contribution form)
        Route::post('/{id}/join', [ProjectController::class, 'join'])->name('join');

        Route::post('/{id}/leave', [ProjectController::class, 'leave'])->name('leave');

        // Project Workspace (NEW)
        Route::get('/{id}/workspace', [ProjectController::class, 'workspace'])->name('workspace');

        // Update Status
        Route::post('/{id}/status', [ProjectController::class, 'updateStatus'])->name('status');

        // Update Progress (NEW)
        Route::post('/{id}/update-progress', [ProjectController::class, 'updateProgress'])->name('updateProgress');

        // Member Management (Owner Only)
        Route::post('/{projectId}/accept/{memberId}', [ProjectController::class, 'acceptMember'])->name('accept');
        Route::post('/{projectId}/reject/{memberId}', [ProjectController::class, 'rejectMember'])->name('reject');
        Route::delete('/{projectId}/remove/{memberId}', [ProjectController::class, 'removeMember'])->name('removeMember');
    });

    // ============================================
    // TASK ROUTES (NEW)
    // ============================================

    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/project/{projectId}', [TaskController::class, 'index'])->name('index');
        Route::post('/project/{projectId}', [TaskController::class, 'store'])->name('store');
        Route::put('/{id}', [TaskController::class, 'update'])->name('update');
        Route::delete('/{id}', [TaskController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // CHAT ROUTES (NEW)
    // ============================================
    Route::prefix('chat')->name('chat.')->group(function () {
        // Chat Group Project
        Route::get('/project/{projectId}', [ChatController::class, 'index'])->name('index');
        Route::post('/project/{projectId}', [ChatController::class, 'send'])->name('send');

        // Chat Pribadi (Personal)
        Route::get('/user/{userId}', [ChatController::class, 'personalIndex'])->name('personal');
        Route::post('/user/{userId}/send', [ChatController::class, 'personalSend'])->name('personal.send');
        Route::post('/{id}/delete', [ChatController::class, 'destroy'])->name('delete');
    });
    // ============================================
    // NOTIFICATION ROUTES (NEW)
    // ============================================

    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('readAll');
    });

    Route::middleware(['auth'])->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
        Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
        Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
        Route::delete('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clearAll');
        Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    });

    // ============================================
    // RATING ROUTES (NEW)
    // ============================================

    Route::prefix('rating')->name('rating.')->group(function () {
        Route::get('/project/{projectId}', [RatingController::class, 'create'])->name('create');
        Route::post('/project/{projectId}/user/{userId}', [RatingController::class, 'store'])->name('store');
    });

    // ============================================
    // ADVANCED SEARCH & MATCHING
    // ============================================

    Route::get('/search/skill/{skillId}', [MatchingController::class, 'searchBySkill'])->name('search.skill');
    Route::get('/search/advanced', [MatchingController::class, 'advancedSearch'])->name('search.advanced');
});
