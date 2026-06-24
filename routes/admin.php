<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\AthleteDashboardController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\SuperAdminProfileController;
use App\Http\Controllers\StateAdminController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\KYCController;
use App\Http\Controllers\ProfileUpdateController;
use App\Http\Middleware\CheckRejectedAthlete;
use App\Http\Middleware\CheckSuspendedAthlete;
use App\Http\Middleware\CheckUserStatus;
use App\Http\Middleware\FirstTimeLoginMiddleware;
use App\Http\Middleware\PermissionMiddleware;

// Admin Login (Unified for all admin types)
Route::get('admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('admin/login', [AdminLoginController::class, 'login'])->name('admin.login');
Route::post('admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// Password Reset - Admin
Route::get('admin/password/forgot', [PasswordResetController::class, 'showAdminForgotForm'])->name('admin.password.request');
Route::post('admin/password/email', [PasswordResetController::class, 'sendAdminResetLink'])->name('admin.password.email');

// Athlete Dashboard Routes (authenticated athlete routes)
Route::middleware(['auth', 'check.user.status', CheckRejectedAthlete::class, CheckSuspendedAthlete::class, \App\Http\Middleware\CheckEmailChanged::class])->group(function(){
    // Athlete Dashboard Routes
    Route::middleware(['verified.athlete', FirstTimeLoginMiddleware::class])->group(function() {
        Route::get('athlete/dashboard', [AthleteDashboardController::class, 'index'])->name('athlete.dashboard');
        Route::get('athlete/profile', [AthleteDashboardController::class, 'profile'])->name('athlete.profile');
        Route::put('athlete/profile', [AthleteDashboardController::class, 'updateProfile'])->name('athlete.profile.update');
        Route::get('athlete/achievements', [AthleteDashboardController::class, 'achievements'])->name('athlete.achievements');
        Route::get('athlete/academy', [AthleteDashboardController::class, 'academy'])->name('athlete.academy');
        Route::get('athlete/coach', [AthleteDashboardController::class, 'coach'])->name('athlete.coach');
        Route::get('athlete/events', [AthleteDashboardController::class, 'events'])->name('athlete.events');
        
        // AJAX route for getting coaches by academy
        Route::get('athlete/api/coaches-by-academy', [AthleteDashboardController::class, 'getCoachesByAcademy'])->name('athlete.api.coaches-by-academy');
    });
    
    // Legacy dashboard route for backward compatibility
    Route::get('dashboard', function() {
        // Regular athletes go to athlete dashboard
        return redirect()->route('athlete.dashboard');
    })->name('dashboard');
    

});

// Federation Admin Routes (State Admin Only)
Route::middleware(['auth:state_admin', \App\Http\Middleware\CheckSuspendedStateAdmin::class])->prefix('federation-admin')->name('federation-admin.')->group(function(){
    Route::get('/', [\App\Http\Controllers\FederationAdminController::class, 'dashboard'])->name('dashboard');
    
    // Profile Management
    Route::get('/profile', [\App\Http\Controllers\FederationAdminController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [\App\Http\Controllers\FederationAdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\FederationAdminController::class, 'updateProfile'])->name('profile.update');
    
    // Categories Management
    Route::get('/categories', [\App\Http\Controllers\FederationAdminController::class, 'categories'])->name('categories.index');
    Route::get('/categories/create', [\App\Http\Controllers\FederationAdminController::class, 'createCategory'])->name('categories.create');
    Route::post('/categories', [\App\Http\Controllers\FederationAdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{id}/edit', [\App\Http\Controllers\FederationAdminController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/{id}', [\App\Http\Controllers\FederationAdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [\App\Http\Controllers\FederationAdminController::class, 'destroyCategory'])->name('categories.destroy');
    
    // Tournaments Management
    Route::get('/tournaments', [\App\Http\Controllers\FederationAdminController::class, 'tournaments'])->name('tournaments.index');
    Route::get('/tournaments/create', [\App\Http\Controllers\FederationAdminController::class, 'createTournament'])->name('tournaments.create');
    Route::post('/tournaments', [\App\Http\Controllers\FederationAdminController::class, 'storeTournament'])->name('tournaments.store');
    Route::get('/tournaments/{id}/edit', [\App\Http\Controllers\FederationAdminController::class, 'editTournament'])->name('tournaments.edit');
    Route::put('/tournaments/{id}', [\App\Http\Controllers\FederationAdminController::class, 'updateTournament'])->name('tournaments.update');
    Route::delete('/tournaments/{id}', [\App\Http\Controllers\FederationAdminController::class, 'destroyTournament'])->name('tournaments.destroy');
    Route::get('/tournaments/get-age-categories', [\App\Http\Controllers\FederationAdminController::class, 'getAgeCategories'])->name('tournaments.get-age-categories');
    Route::post('/tournaments/{id}/map-events', [\App\Http\Controllers\FederationAdminController::class, 'mapEvents'])->name('tournaments.map-events');
    Route::get('/tournaments/{id}/get-events', [\App\Http\Controllers\FederationAdminController::class, 'getEvents'])->name('tournaments.get-events');
    Route::get('/tournaments/{id}/events', [\App\Http\Controllers\FederationAdminController::class, 'getTournamentEvents'])->name('tournaments.events');
    
    // Proposals Management
    Route::get('/proposals', function() {
        return redirect()->route('federation-admin.proposals.list');
    });
    Route::get('/proposals/list', [\App\Http\Controllers\FederationAdminController::class, 'proposalsList'])->name('proposals.list');
    Route::get('/proposals/create', [\App\Http\Controllers\FederationAdminController::class, 'createProposal'])->name('proposals.create');
    Route::post('/proposals', [\App\Http\Controllers\FederationAdminController::class, 'storeProposal'])->name('proposals.store');
    Route::get('/proposals/{id}', [\App\Http\Controllers\FederationAdminController::class, 'showProposal'])->name('proposals.show');
    Route::get('/proposals/{id}/edit', [\App\Http\Controllers\FederationAdminController::class, 'editProposal'])->name('proposals.edit');
    Route::put('/proposals/{id}', [\App\Http\Controllers\FederationAdminController::class, 'updateProposal'])->name('proposals.update');
    Route::delete('/proposals/{id}', [\App\Http\Controllers\FederationAdminController::class, 'destroyProposal'])->name('proposals.destroy');
    
    // Additional proposal routes
    Route::get('/proposals/tournament/{id}', [\App\Http\Controllers\FederationAdminController::class, 'getTournament'])->name('proposals.get-tournament');
    Route::get('/proposals/stakeholders/{type}', [\App\Http\Controllers\FederationAdminController::class, 'getStakeholders'])->name('proposals.get-stakeholders');
    Route::get('/proposals/stakeholder/{id}/details', [\App\Http\Controllers\FederationAdminController::class, 'getStakeholderDetails'])->name('proposals.get-stakeholder-details');
    Route::get('/proposals/stakeholder/search', [\App\Http\Controllers\FederationAdminController::class, 'searchStakeholder'])->name('proposals.stakeholder-search');
    Route::get('/proposals/budget-comparison/{proposalId}/{officerProposalId}', [\App\Http\Controllers\FederationAdminController::class, 'budgetComparison'])->name('proposals.budget-comparison');
    Route::get('/proposals/{id}/return-comments', [\App\Http\Controllers\FederationAdminController::class, 'getReturnComments'])->name('proposals.return-comments');
    
    // Athletes Management
    Route::get('/athletes', [\App\Http\Controllers\FederationAdminController::class, 'athletes'])->name('athletes.index');
    
    // Applications Management
    Route::get('/applications', [\App\Http\Controllers\FederationAdminController::class, 'applications'])->name('applications.pending');
    Route::get('/applications/approved', [\App\Http\Controllers\FederationAdminController::class, 'approvedApplications'])->name('applications.approved');
    Route::get('/applications/rejected', [\App\Http\Controllers\FederationAdminController::class, 'rejectedApplications'])->name('applications.rejected');
    
    // KYC Management
    Route::get('/kyc', [\App\Http\Controllers\FederationAdminController::class, 'kycDashboard'])->name('kyc.dashboard');
    Route::get('/kyc/pending', [\App\Http\Controllers\FederationAdminController::class, 'kycPending'])->name('kyc.pending');
    Route::get('/kyc/verified', [\App\Http\Controllers\FederationAdminController::class, 'kycVerified'])->name('kyc.verified');
    Route::get('/kyc/failed', [\App\Http\Controllers\FederationAdminController::class, 'kycFailed'])->name('kyc.failed');
    
    // Session keep-alive
    Route::post('/keep-alive', function() {
        return response()->json(['status' => 'alive', 'time' => now()]);
    });
});

// Admin routes with role-based access
Route::middleware(['admin', \App\Http\Middleware\CheckSuspendedStateAdmin::class])->group(function(){
    Route::get('admin', [SuperAdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('admin/analytics', [SuperAdminController::class, 'analytics'])->name('admin.analytics');
    Route::get('admin/logs', [LogController::class, 'superAdminLogs'])->middleware('super.admin.only')->name('admin.logs');
    Route::get('admin/logs/federation-admins', [LogController::class, 'stateAdminLogs'])->middleware('super.admin.only')->name('admin.logs.federation-admins');
    Route::get('admin/logs/athletes', [LogController::class, 'athleteLogs'])->middleware('super.admin.only')->name('admin.logs.athletes');
    Route::get('admin/logs/system-activity', [LogController::class, 'systemActivity'])->middleware('super.admin.only')->name('admin.logs.system-activity');
    
    // Log deletion routes (Super Admin Only)
    Route::delete('admin/logs/super-admin/{id}', [LogController::class, 'deleteSuperAdminLog'])->middleware('super.admin.only')->name('admin.logs.super-admin.delete');
    Route::delete('admin/logs/federation-admin/{id}', [LogController::class, 'deleteStateAdminLog'])->middleware('super.admin.only')->name('admin.logs.federation-admin.delete');
    Route::delete('admin/logs/athlete/{id}', [LogController::class, 'deleteAthleteLog'])->middleware('super.admin.only')->name('admin.logs.athlete.delete');
    Route::delete('admin/logs/system/{id}', [LogController::class, 'deleteSystemLog'])->middleware('super.admin.only')->name('admin.logs.system.delete');
    
    // Bulk log deletion routes (Super Admin Only)
    Route::post('admin/logs/super-admin/bulk-delete', [LogController::class, 'bulkDeleteSuperAdminLogs'])->middleware('super.admin.only')->name('admin.logs.super-admin.bulk-delete');
    Route::post('admin/logs/federation-admin/bulk-delete', [LogController::class, 'bulkDeleteStateAdminLogs'])->middleware('super.admin.only')->name('admin.logs.federation-admin.bulk-delete');
    Route::post('admin/logs/athlete/bulk-delete', [LogController::class, 'bulkDeleteAthleteLogs'])->middleware('super.admin.only')->name('admin.logs.athlete.bulk-delete');
    Route::post('admin/logs/system/bulk-delete', [LogController::class, 'bulkDeleteSystemLogs'])->middleware('super.admin.only')->name('admin.logs.system.bulk-delete');
    
    // Super Admin Profile Management
    Route::prefix('admin/profile')->name('admin.profile.')->group(function() {
        Route::get('/', [SuperAdminProfileController::class, 'show'])->name('show');
        Route::get('edit', [SuperAdminProfileController::class, 'edit'])->name('edit');
        Route::put('update', [SuperAdminProfileController::class, 'update'])->name('update');
    });
    
    // Categories Management (State Admin Only)
    Route::prefix('admin/categories')->name('admin.categories.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('index');
        Route::get('create', [\App\Http\Controllers\Admin\CategoryController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('store');
        Route::get('{id}/edit', [\App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('edit');
        Route::put('{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('update');
        Route::delete('{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('destroy');
    });
    
    // Tournaments Management (State Admin Only)
    Route::prefix('admin/tournaments')->name('admin.tournaments.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\TournamentController::class, 'index'])->name('index');
        Route::get('create', [\App\Http\Controllers\Admin\TournamentController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\TournamentController::class, 'store'])->name('store');
        Route::get('{id}/edit', [\App\Http\Controllers\Admin\TournamentController::class, 'edit'])->name('edit');
        Route::put('{id}', [\App\Http\Controllers\Admin\TournamentController::class, 'update'])->name('update');
        Route::delete('{id}', [\App\Http\Controllers\Admin\TournamentController::class, 'destroy'])->name('destroy');
        Route::get('get-age-categories', [\App\Http\Controllers\Admin\TournamentController::class, 'getAgeCategories'])->name('get-age-categories');
        Route::post('{id}/map-events', [\App\Http\Controllers\Admin\TournamentController::class, 'mapEvents'])->name('map-events');
        Route::get('{id}/get-events', [\App\Http\Controllers\Admin\TournamentController::class, 'getEvents'])->name('get-events');
    });
    
    // ACTC Proposals (State Admin Only)
    Route::prefix('admin/proposals')->name('admin.proposals.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\ProposalController::class, 'index'])->name('index');
        Route::get('create', [\App\Http\Controllers\Admin\ProposalController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\ProposalController::class, 'store'])->name('store');
        Route::get('{id}/edit', [\App\Http\Controllers\Admin\ProposalController::class, 'edit'])->name('edit');
        Route::get('{id}', [\App\Http\Controllers\Admin\ProposalController::class, 'show'])->name('show');
        Route::put('{id}', [\App\Http\Controllers\Admin\ProposalController::class, 'update'])->name('update');
        Route::delete('{id}', [\App\Http\Controllers\Admin\ProposalController::class, 'destroy'])->name('destroy');
        Route::get('tournament/{id}', [\App\Http\Controllers\Admin\ProposalController::class, 'getTournament'])->name('get-tournament');
        Route::get('stakeholders/{type}', [\App\Http\Controllers\Admin\ProposalController::class, 'getStakeholders'])->name('get-stakeholders');
        Route::get('stakeholder/{id}/details', [\App\Http\Controllers\Admin\ProposalController::class, 'getStakeholderDetails'])->name('get-stakeholder-details');
        Route::get('stakeholder/search', [\App\Http\Controllers\Admin\ProposalController::class, 'searchStakeholder'])->name('stakeholder-search');
        Route::get('budget-comparison/{proposalId}/{officerProposalId}', [\App\Http\Controllers\Admin\ProposalController::class, 'budgetComparison'])->name('budget-comparison');
    });
    
    // Officers Management (Super Admin Only)
    Route::prefix('admin/officers')->name('admin.officers.')->middleware('super.admin.only')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\OfficerController::class, 'index'])->name('index');
        Route::get('create', [\App\Http\Controllers\Admin\OfficerController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\OfficerController::class, 'store'])->name('store');
        Route::get('{id}', [\App\Http\Controllers\Admin\OfficerController::class, 'show'])->name('show');
        Route::get('{id}/edit', [\App\Http\Controllers\Admin\OfficerController::class, 'edit'])->name('edit');
        Route::put('{id}', [\App\Http\Controllers\Admin\OfficerController::class, 'update'])->name('update');
        Route::delete('{id}', [\App\Http\Controllers\Admin\OfficerController::class, 'destroy'])->name('destroy');
        Route::get('federation/{federationAdminId}/sports', [\App\Http\Controllers\Admin\OfficerController::class, 'getFederationSports'])->name('federation.sports');
    });
    
    // State Admin Management (Super Admin Only)
    Route::prefix('admin/federation-admins')->name('admin.federation-admins.')->middleware('super.admin.only')->group(function() {
        Route::get('/', [StateAdminController::class, 'index'])->name('index');
        Route::get('create', [StateAdminController::class, 'create'])->name('create');
        Route::post('/', [StateAdminController::class, 'store'])->name('store');
        Route::get('{stateAdmin}', [StateAdminController::class, 'show'])->name('show');
        Route::get('{stateAdmin}/edit', [StateAdminController::class, 'edit'])->name('edit');
        Route::put('{stateAdmin}', [StateAdminController::class, 'update'])->name('update');
        Route::delete('{stateAdmin}', [StateAdminController::class, 'destroy'])->name('destroy');
        
        // API endpoint for real-time role updates
        Route::put('api/{stateAdmin}/role', [StateAdminController::class, 'updateRole'])->name('api.update-role');
        Route::post('{stateAdmin}/toggle-status', [StateAdminController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('{stateAdmin}/suspend', [StateAdminController::class, 'suspendStateAdmin'])->name('suspend');
        Route::post('{stateAdmin}/unsuspend', [StateAdminController::class, 'unsuspendStateAdmin'])->name('unsuspend');
        Route::get('logs', [StateAdminController::class, 'logs'])->name('logs');
        Route::get('documents/{document}/download', [StateAdminController::class, 'downloadDocument'])->name('documents.download');
        Route::delete('documents/{document}', [StateAdminController::class, 'deleteDocument'])->name('documents.delete');
        Route::post('{stateAdmin}/documents/{document}/replace', [StateAdminController::class, 'replaceDocument'])->name('documents.replace');
    });
    
    // Athlete & Access Management
    Route::prefix('admin/athlete-management')->name('admin.athlete-management.')->group(function() {
        Route::get('athletes', [SuperAdminController::class, 'index'])->middleware(PermissionMiddleware::class . ':athletes.view')->name('athletes');
        Route::get('/', [SuperAdminController::class, 'index'])->middleware(PermissionMiddleware::class . ':athletes.view')->name('index');
        
        // API route for getting coaches by academy
        Route::get('api/coaches-by-academy', [AthleteDashboardController::class, 'getCoachesByAcademy'])->name('api.coaches-by-academy');
        
        // Super Admin Only Routes
        Route::middleware('super.admin.only')->group(function() {
            Route::get('import-export', function() { return view('admin.athlete-management.import-export'); })->name('import-export');
            Route::get('athletes/create', [SuperAdminController::class, 'create'])->name('athletes.create');
            Route::post('athletes', [SuperAdminController::class, 'store'])->name('athletes.store');
            Route::delete('athletes/{athlete}', [SuperAdminController::class, 'destroy'])->name('athletes.destroy');
            Route::get('athletes/export', [ExcelController::class, 'export'])->name('athletes.export');

            Route::post('athletes/export-selected', [ExcelController::class, 'exportSelected'])->name('athletes.export-selected');
            Route::post('athletes/import', [ExcelController::class, 'import'])->name('athletes.import');
            Route::get('athletes/template', [ExcelController::class, 'template'])->name('athletes.template');
        });
        
        // View athlete (requires athletes.view permission)
        Route::get('athletes/{athlete}', [SuperAdminController::class, 'show'])
            ->middleware(['state.access', 'permission:athletes.view'])
            ->name('athletes.show');
            
        // Edit/Update athlete (requires athletes.manage permission)
        Route::get('athletes/{athlete}/edit', [SuperAdminController::class, 'edit'])
            ->middleware(['state.access', 'permission:athletes.manage'])
            ->name('athletes.edit');
        Route::put('athletes/{athlete}', [SuperAdminController::class, 'update'])
            ->middleware(['state.access', 'permission:athletes.manage'])
            ->name('athletes.update');
        
        Route::get('athletes/import-export', function() { return view('admin.athlete-management.import-export'); })->name('athletes.import-export');
        Route::post('bulk-action', [SuperAdminController::class, 'bulkAction'])->middleware('permission:athletes.manage')->name('bulk-action');
        
        // Athlete toggle status (requires athletes.manage permission)
        Route::post('athletes/{athlete}/toggle-status', [SuperAdminController::class, 'toggleStatus'])
            ->middleware(['state.access', 'permission:athletes.manage'])
            ->name('athletes.toggle-status');
        Route::post('athletes/{athlete}/suspend', [SuperAdminController::class, 'suspendAthlete'])
            ->middleware(['state.access', 'permission:athletes.manage'])
            ->name('athletes.suspend');
        Route::post('athletes/{athlete}/unsuspend', [SuperAdminController::class, 'unsuspendAthlete'])
            ->middleware(['state.access', 'permission:athletes.manage'])
            ->name('athletes.unsuspend');
        Route::post('athletes/{athlete}/update-role', [SuperAdminController::class, 'updateUserRole'])
            ->middleware('super.admin.only')
            ->name('athletes.update-role');
        Route::get('athletes/logs', [SuperAdminController::class, 'athleteLogs'])
            ->middleware('permission:athletes.view')
            ->name('athletes.logs');
    });
    
    // State Admin Roles & Permissions Management (Super Admin Only)
    Route::prefix('admin/roles')->name('admin.roles.')->middleware('super.admin.only')->group(function() {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('create', [RoleController::class, 'create'])->name('create');
        Route::post('/', [RoleController::class, 'store'])->name('store');
        Route::get('{role}/edit', [RoleController::class, 'edit'])->name('edit');
        Route::put('{role}', [RoleController::class, 'update'])->name('update');
        Route::delete('{role}', [RoleController::class, 'destroy'])->name('destroy');
        Route::get('permissions', [RoleController::class, 'permissions'])->name('permissions');
    });
    
    // Permissions Management (Super Admin Only)
    Route::prefix('admin/permissions')->name('admin.permissions.')->middleware('super.admin.only')->group(function() {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::get('create', [PermissionController::class, 'create'])->name('create');
        Route::post('/', [PermissionController::class, 'store'])->name('store');
        Route::get('{permission}/edit', [PermissionController::class, 'edit'])->name('edit');
        Route::put('{permission}', [PermissionController::class, 'update'])->name('update');
        Route::delete('{permission}', [PermissionController::class, 'destroy'])->name('destroy');
    });
    
    // Registration Applications
    Route::prefix('admin/applications')->name('admin.applications.')->group(function() {
        Route::get('pending', [SuperAdminController::class, 'approvals'])->middleware('permission:athletes.view')->name('pending');
        Route::get('approved', [SuperAdminController::class, 'approvedApplications'])->middleware('permission:athletes.view')->name('approved');
        Route::delete('approved/{id}', [SuperAdminController::class, 'deleteApprovedAthlete'])->middleware(['state.access', 'permission:athletes.manage'])->name('approved.delete');
        Route::post('approved/bulk-delete', [SuperAdminController::class, 'bulkDeleteApprovedAthletes'])->middleware('permission:athletes.manage')->name('approved.bulk-delete');
        Route::get('rejected', [SuperAdminController::class, 'rejectedApplications'])->middleware('permission:athletes.view')->name('rejected');
        Route::get('rejected/{id}', [SuperAdminController::class, 'showRejectedAthlete'])->middleware(['state.access', 'permission:athletes.view'])->name('rejected.show');
        Route::delete('rejected/{id}', [SuperAdminController::class, 'deleteRejectedAthlete'])->middleware(['state.access', 'permission:athletes.manage'])->name('rejected.delete');
        Route::post('rejected/bulk-delete', [SuperAdminController::class, 'bulkDeleteRejectedAthletes'])->middleware('permission:athletes.manage')->name('rejected.bulk-delete');
        Route::post('approve/{athlete}', [SuperAdminController::class, 'approve'])->middleware(['state.access', 'permission:athletes.approve'])->name('approve');
        Route::post('reject/{athlete}', [SuperAdminController::class, 'reject'])->middleware(['state.access', 'permission:athletes.approve'])->name('reject');
        Route::post('bulk-approve', [SuperAdminController::class, 'bulkApprove'])->middleware('permission:athletes.approve')->name('bulk-approve');
        
        // GET redirects to prevent MethodNotAllowedHttpException
        Route::get('approve/{athlete}', function() {
            return redirect()->route('admin.applications.pending')->with('error', 'Invalid request method. Please use the proper form to approve athletes.');
        });
        Route::get('reject/{athlete}', function() {
            return redirect()->route('admin.applications.pending')->with('error', 'Invalid request method. Please use the proper form to reject athletes.');
        });
    });
    
    // KYC Management (with state-based access control)
    Route::prefix('admin/kyc')->name('admin.kyc.')->group(function() {
        Route::get('/', [KYCController::class, 'dashboard'])->middleware('permission:kyc.view')->name('dashboard');
        Route::get('pending', [KYCController::class, 'pending'])->middleware('permission:kyc.view')->name('pending');
        Route::get('verified', [KYCController::class, 'verified'])->middleware('permission:kyc.view')->name('verified');
        Route::get('failed', [KYCController::class, 'failed'])->middleware('permission:kyc.view')->name('failed');
        
        // View KYC (requires kyc.view permission)
        Route::get('athlete/{athlete}', [KYCController::class, 'show'])
            ->middleware(['state.access', 'permission:kyc.view'])
            ->name('show');
            
        // Manage KYC (requires kyc.manage permission)
        Route::post('verify/{athlete}', [KYCController::class, 'verify'])
            ->middleware(['state.access', 'permission:kyc.manage'])
            ->name('verify');
        Route::post('reject/{athlete}', [KYCController::class, 'reject'])
            ->middleware(['state.access', 'permission:kyc.manage'])
            ->name('reject');
        Route::post('reset/{athlete}', [KYCController::class, 'reset'])
            ->middleware(['state.access', 'permission:kyc.manage'])
            ->name('reset');
        
        Route::post('bulk-action', [KYCController::class, 'bulkAction'])->middleware('permission:kyc.manage')->name('bulk-action');
    });
    
    // Profile Updates Management
    Route::prefix('admin/profile-updates')->name('admin.profile-updates.')->group(function() {
        Route::get('/', [ProfileUpdateController::class, 'index'])->middleware('permission:athletes.view')->name('index');
        Route::post('{update}/approve-fields', [ProfileUpdateController::class, 'approveFields'])->middleware('permission:athletes.manage')->name('approve-fields');
        Route::post('{update}/reject-fields', [ProfileUpdateController::class, 'rejectFields'])->middleware('permission:athletes.manage')->name('reject-fields');
        Route::post('{update}/update-status', [ProfileUpdateController::class, 'updateRequestStatus'])->middleware('permission:athletes.manage')->name('update-status');
        Route::post('bulk-approve', [ProfileUpdateController::class, 'bulkApprove'])->middleware('permission:athletes.manage')->name('bulk-approve');
        
        // Profile update deletion routes
        Route::delete('{update}', [ProfileUpdateController::class, 'delete'])->middleware('permission:athletes.manage')->name('delete');
        Route::post('bulk-delete', [ProfileUpdateController::class, 'bulkDelete'])->middleware('permission:athletes.manage')->name('bulk-delete');
        
        // GET redirects to prevent MethodNotAllowedHttpException
        Route::get('{update}/approve-fields', function() {
            return redirect()->route('admin.profile-updates.index')->with('error', 'Invalid request method. Please use the proper form to approve fields.');
        });
        Route::get('{update}/reject-fields', function() {
            return redirect()->route('admin.profile-updates.index')->with('error', 'Invalid request method. Please use the proper form to reject fields.');
        });
    });
});