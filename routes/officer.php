<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Officer\OfficerAuthController;
use App\Http\Controllers\Officer\OfficerDashboardController;

// Officer Authentication Routes - Redirect to unified login
Route::get('officer/login', function() {
    return redirect()->route('admin.login');
})->name('officer.login');
Route::post('officer/logout', [\App\Http\Controllers\AdminLoginController::class, 'logout'])->name('officer.logout');

// Officer Dashboard Routes (Protected)
Route::middleware(['officer'])->group(function() {
    Route::get('officer/dashboard', [OfficerDashboardController::class, 'index'])->name('officer.dashboard');
    Route::get('officer/profile', [OfficerDashboardController::class, 'profile'])->name('officer.profile');
    Route::get('officer/proposals/list', [OfficerDashboardController::class, 'proposalsList'])->name('officer.proposals.list');
    Route::get('officer/proposals/{id}/preview', [OfficerDashboardController::class, 'previewProposal'])->name('officer.proposals.preview');
    Route::post('officer/proposals/{id}/save', [OfficerDashboardController::class, 'saveProposal'])->name('officer.proposals.save');
    Route::get('officer/proposals/{id}/view', [OfficerDashboardController::class, 'viewOfficerProposal'])->name('officer.proposals.view');
    Route::get('officer/proposals/{id}/data', [OfficerDashboardController::class, 'getProposalData'])->name('officer.proposals.data');
    Route::get('officer/proposals/budget-comparison/{proposalId}/{officerProposalId}', [OfficerDashboardController::class, 'budgetComparison'])->name('officer.proposals.budget.comparison');
    Route::post('officer/proposals/{id}/reject', [OfficerDashboardController::class, 'rejectProposal'])->name('officer.proposals.reject');
    Route::post('officer/proposals/{id}/return', [OfficerDashboardController::class, 'returnProposal'])->name('officer.proposals.return');
    Route::get('officer/tournaments/{id}/events', [OfficerDashboardController::class, 'getTournamentEvents'])->name('officer.tournaments.events');
    Route::get('officer/tournaments/{id}', [OfficerDashboardController::class, 'getTournamentDetails'])->name('officer.tournaments.details');
    Route::get('officer/proposals/stakeholder/search', [OfficerDashboardController::class, 'searchStakeholder'])->name('officer.proposals.stakeholder.search');
});