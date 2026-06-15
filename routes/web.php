<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\ReclamationController as AdminReclamationController;
use App\Http\Controllers\Agent\ReclamationController as AgentReclamationController;
use App\Http\Controllers\Client\ReclamationController as ClientReclamationController;

// Page d'accueil (Landing Page)
Route::get('/', function () {
    return view('welcome');
})->name('home');


// ─── Auth ─────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Dashboard Global Redirect ──────────────────────────
Route::middleware('auth')->get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin'  => redirect()->route('admin.dashboard'),
        'agent'  => redirect()->route('agent.reclamations.index'),
        default  => redirect()->route('client.reclamations.index'),
    };
});

// ─── Admin ────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Utilisateurs
    Route::resource('users', UserController::class);

    // Catégories
    Route::get('/categories',              [CategorieController::class, 'index'])->name('categories.index');
    Route::post('/categories',             [CategorieController::class, 'store'])->name('categories.store');
    Route::put('/categories/{categorie}',  [CategorieController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');

    // Réclamations
    Route::get('/reclamations',                              [AdminReclamationController::class, 'index'])->name('reclamations.index');
    Route::get('/reclamations/{reclamation}',                [AdminReclamationController::class, 'show'])->name('reclamations.show');
    Route::post('/reclamations/{reclamation}/assigner',      [AdminReclamationController::class, 'assignerAgent'])->name('reclamations.assigner');
    Route::post('/reclamations/{reclamation}/statut',        [AdminReclamationController::class, 'changerStatut'])->name('reclamations.statut');
    Route::post('/reclamations/{reclamation}/commenter',     [AdminReclamationController::class, 'commenter'])->name('reclamations.commenter');
    Route::delete('/reclamations/{reclamation}',             [AdminReclamationController::class, 'destroy'])->name('reclamations.destroy');
});

// ─── Agent ────────────────────────────────────────────
Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/reclamations',                              [AgentReclamationController::class, 'index'])->name('reclamations.index');
    Route::get('/reclamations/{reclamation}',                [AgentReclamationController::class, 'show'])->name('reclamations.show');
    Route::post('/reclamations/{reclamation}/statut',        [AgentReclamationController::class, 'changerStatut'])->name('reclamations.statut');
    Route::post('/reclamations/{reclamation}/prendre',       [AgentReclamationController::class, 'prendreEnCharge'])->name('reclamations.prendre');
    Route::post('/reclamations/{reclamation}/commenter',     [AgentReclamationController::class, 'commenter'])->name('reclamations.commenter');
    
    // Accès aux catégories pour les agents
    Route::get('/categories', [\App\Http\Controllers\Agent\CategoryController::class, 'index'])->name('categories.index');
});

// ─── Client ───────────────────────────────────────────
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/reclamations',                          [ClientReclamationController::class, 'index'])->name('reclamations.index');
    Route::get('/reclamations/create',                   [ClientReclamationController::class, 'create'])->name('reclamations.create');
    Route::post('/reclamations',                         [ClientReclamationController::class, 'store'])->name('reclamations.store');
    Route::get('/reclamations/{reclamation}',            [ClientReclamationController::class, 'show'])->name('reclamations.show');
    Route::post('/reclamations/{reclamation}/commenter', [ClientReclamationController::class, 'commenter'])->name('reclamations.commenter');
});

// Notifications
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-as-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAsRead');
});
