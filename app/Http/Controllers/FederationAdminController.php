<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class FederationAdminController extends Controller
{
    public function dashboard()
    {
        $userId = \App\Services\AuthService::user()->id;
        
        // Get proposals statistics for current state admin
        $query = \App\Models\Proposal::where('state_admin_id', $userId);
        
        $stats = [
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            'return' => (clone $query)->where('status', 'return')->count(),
            'total' => (clone $query)->count(),
            'proposed_amount' => (clone $query)->sum('proposed_budget'),
            'approved_amount' => \App\Models\OfficerProposal::join('proposals', 'officer_proposals.original_proposal_id', '=', 'proposals.id')
                ->where('proposals.state_admin_id', $userId)
                ->where('proposals.status', 'approved')
                ->sum('officer_proposals.proposed_budget'),
            'categories' => \App\Models\Category::where('state_admin_id', $userId)->count(),
            'tournaments' => \App\Models\Tournament::where('state_admin_id', $userId)->count()
        ];
        
        // Add chart data for tournaments by year
        $tournamentsByYear = \App\Models\Tournament::where('state_admin_id', $userId)
            ->selectRaw('year, COUNT(*) as count')
            ->groupBy('year')
            ->orderBy('year')
            ->get();
        
        $chartData = [
            'tournament_years' => $tournamentsByYear->pluck('year')->toArray(),
            'tournament_counts' => $tournamentsByYear->pluck('count')->toArray()
        ];
        
        return view('federation-admin.dashboard', compact('stats', 'chartData'));
    }

    public function profile()
    {
        $user = \App\Services\AuthService::user();
        
        if (\App\Services\AuthService::isStateAdmin() && $user instanceof \App\Models\StateAdmin) {
            $user->load('role.permissions');
        }
        
        return view('federation-admin.profile.show', compact('user'));
    }

    public function editProfile()
    {
        $user = \App\Services\AuthService::user();
        
        if ($user instanceof \App\Models\StateAdmin) {
            $user->load('role.permissions');
        }
        
        return view('federation-admin.profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = \App\Services\AuthService::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed'
        ]);

        if ($request->filled('password')) {
            if (!\Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }
        }

        $data = ['name' => $request->name];

        if ($request->filled('password')) {
            $data['password'] = \Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('federation-admin.profile')->with('success', 'Profile updated successfully.');
    }

    public function categories()
    {
        return redirect()->route('federation-admin.categories.create');
    }

    public function createCategory()
    {
        $categories = [
            'Senior' => 'Senior',
            'Junior' => 'Junior',
            'Sub-Junior' => 'Sub-Junior',
            'Youth' => 'Youth',
            'Open' => 'Open'
        ];
        
        $query = \App\Models\Category::with('stateAdmin');
        if (\App\Services\AuthService::isStateAdmin()) {
            $query->where('state_admin_id', \App\Services\AuthService::user()->id);
        }
        $existingCategories = $query->orderBy('created_at', 'desc')->get();
        
        return view('federation-admin.categories.create', compact('categories', 'existingCategories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'age_category_id' => 'required|string',
            'name' => 'required|string|max:255',
        ]);

        $data = $request->only(['age_category_id', 'name']);
        $data['state_admin_id'] = \App\Services\AuthService::user()->id;

        \App\Models\Category::create($data);

        return redirect()->route('federation-admin.categories.create')->with('success', 'Category created successfully.');
    }

    public function editCategory($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        
        if (\App\Services\AuthService::isStateAdmin() && $category->state_admin_id != \App\Services\AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        $categories = [
            'Senior' => 'Senior',
            'Junior' => 'Junior',
            'Sub-Junior' => 'Sub-Junior',
            'Youth' => 'Youth',
            'Open' => 'Open'
        ];
        return view('federation-admin.categories.edit', compact('category', 'categories'));
    }

    public function updateCategory(Request $request, $id)
    {
        $category = \App\Models\Category::findOrFail($id);
        
        if (\App\Services\AuthService::isStateAdmin() && $category->state_admin_id != \App\Services\AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'age_category_id' => 'required|string',
            'name' => 'required|string|max:255',
        ]);

        $data = $request->only(['age_category_id', 'name']);
        $category->update($data);

        return redirect()->route('federation-admin.categories.create')->with('success', 'Category updated successfully.');
    }

    public function destroyCategory($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        
        if (\App\Services\AuthService::isStateAdmin() && $category->state_admin_id != \App\Services\AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }

        $category->delete();

        return response()->json(['success' => true, 'message' => 'Category deleted successfully.']);
    }

    public function tournaments()
    {
        return redirect()->route('federation-admin.tournaments.create');
    }

    public function createTournament(Request $request)
    {
        $query = \App\Models\Tournament::with('stateAdmin');
        
        if (\App\Services\AuthService::isStateAdmin()) {
            $query->where('state_admin_id', \App\Services\AuthService::user()->id);
        }
        
        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('unique_id', 'like', '%' . $search . '%')
                  ->orWhere('sports', 'like', '%' . $search . '%')
                  ->orWhere('city', 'like', '%' . $search . '%');
            });
        }
        
        // Type filter
        if ($request->filled('type')) {
            $query->where('tournament_type', $request->type);
        }
        
        // Year filter
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        
        // Sport filter
        if ($request->filled('sport')) {
            $query->where('sports', $request->sport);
        }
        
        $existingTournaments = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        
        $user = \App\Services\AuthService::user();
        $sports = $user->sports_mapping ?? [];
        
        $categories = \App\Models\Category::where('state_admin_id', \App\Services\AuthService::user()->id)
            ->orderBy('age_category_id')
            ->get()
            ->groupBy('age_category_id');
        
        // Get unique years for filter
        $years = \App\Models\Tournament::where('state_admin_id', \App\Services\AuthService::user()->id)
            ->distinct()
            ->pluck('year')
            ->sort()
            ->values();
        
        return view('federation-admin.tournaments.create', compact('existingTournaments', 'sports', 'categories', 'years'));
    }

    public function storeTournament(Request $request)
    {
        $request->validate([
            'tournament_type' => 'required|in:national,international',
            'name' => 'required|string|max:255',
            'edition' => 'nullable|string|max:255',
            'year' => 'required|integer|min:1900|max:2100',
            'sports' => 'required|string',
            'category' => 'required|string',
            'age_category' => 'required|array',
            'age_category.*' => 'string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'country' => 'required|string',
            'state' => 'required|string',
            'city' => 'required|string',
        ]);

        $data = $request->all();
        $data['state_admin_id'] = \App\Services\AuthService::user()->id;

        \App\Models\Tournament::create($data);

        return redirect()->route('federation-admin.tournaments.create')->with('success', 'Tournament created successfully.');
    }

    public function editTournament($id)
    {
        $tournament = \App\Models\Tournament::findOrFail($id);
        
        if (\App\Services\AuthService::isStateAdmin() && $tournament->state_admin_id != \App\Services\AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        $user = \App\Services\AuthService::user();
        $sports = $user->sports_mapping ?? [];
        
        $categories = \App\Models\Category::where('state_admin_id', \App\Services\AuthService::user()->id)
            ->orderBy('age_category_id')
            ->get()
            ->groupBy('age_category_id');
        
        return view('federation-admin.tournaments.edit', compact('tournament', 'sports', 'categories'));
    }

    public function updateTournament(Request $request, $id)
    {
        $tournament = \App\Models\Tournament::findOrFail($id);
        
        if (\App\Services\AuthService::isStateAdmin() && $tournament->state_admin_id != \App\Services\AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'tournament_type' => 'required|in:national,international',
            'name' => 'required|string|max:255',
            'edition' => 'nullable|string|max:255',
            'year' => 'required|integer|min:1900|max:2100',
            'sports' => 'required|string',
            'category' => 'required|string',
            'age_category' => 'required|array',
            'age_category.*' => 'string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'country' => 'required|string',
            'state' => 'required|string',
            'city' => 'required|string',
        ]);

        $tournament->update($request->all());

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Tournament updated successfully.']);
        }

        return redirect()->route('federation-admin.tournaments.create')->with('success', 'Tournament updated successfully.');
    }

    public function destroyTournament($id)
    {
        $tournament = \App\Models\Tournament::findOrFail($id);
        
        if (\App\Services\AuthService::isStateAdmin() && $tournament->state_admin_id != \App\Services\AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }

        $tournament->delete();

        return response()->json(['success' => true, 'message' => 'Tournament deleted successfully.']);
    }

    public function proposals()
    {
        $query = \App\Models\Proposal::where('state_admin_id', \App\Services\AuthService::user()->id);
        
        $stats = [
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            'return' => (clone $query)->where('status', 'return')->count(),
            'total' => (clone $query)->count(),
            'proposed_amount' => (clone $query)->sum('proposed_budget'),
            'approved_amount' => \App\Models\OfficerProposal::join('proposals', 'officer_proposals.original_proposal_id', '=', 'proposals.id')
                ->where('proposals.state_admin_id', \App\Services\AuthService::user()->id)
                ->where('proposals.status', 'approved')
                ->sum('officer_proposals.proposed_budget'),
        ];
        
        $proposals = $query->with('budgetDetails')->orderBy('created_at', 'desc')->paginate(10);
        
        $officerProposals = \App\Models\OfficerProposal::whereIn('original_proposal_id', $proposals->pluck('id'))
            ->get()
            ->keyBy('original_proposal_id');
        
        return view('federation-admin.proposals.index', compact('proposals', 'stats', 'officerProposals'));
    }

    public function proposalsList()
    {
        $query = \App\Models\Proposal::where('state_admin_id', \App\Services\AuthService::user()->id);
        
        $stats = [
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            'return' => (clone $query)->where('status', 'return')->count(),
            'total' => (clone $query)->count(),
            'proposed_amount' => (clone $query)->sum('proposed_budget'),
            'approved_amount' => \App\Models\OfficerProposal::join('proposals', 'officer_proposals.original_proposal_id', '=', 'proposals.id')
                ->where('proposals.state_admin_id', \App\Services\AuthService::user()->id)
                ->where('proposals.status', 'approved')
                ->sum('officer_proposals.proposed_budget'),
        ];
        
        $proposals = $query->with('budgetDetails')->orderBy('created_at', 'desc')->paginate(10);
        
        $officerProposals = \App\Models\OfficerProposal::with('officer')
            ->whereIn('original_proposal_id', $proposals->pluck('id'))
            ->get()
            ->keyBy('original_proposal_id');
        
        return view('federation-admin.proposals.list', compact('proposals', 'stats', 'officerProposals'));
    }

    public function createProposal()
    {
        $tournaments = \App\Models\Tournament::where('state_admin_id', \App\Services\AuthService::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $user = \App\Services\AuthService::user();
        $sports = $user->sports_mapping ?? [];
        
        $categories = \App\Models\Category::where('state_admin_id', \App\Services\AuthService::user()->id)
            ->orderBy('age_category_id')
            ->get()
            ->groupBy('age_category_id');
        
        return view('federation-admin.proposals.create', compact('tournaments', 'sports', 'categories'));
    }

    public function storeProposal(Request $request)
    {
        // Store current session data
        $sessionData = session()->all();
        
        $response = app(\App\Http\Controllers\Admin\ProposalController::class)->store($request);
        
        // Restore session data
        session()->put($sessionData);
        
        // If it's a redirect response, update the route
        if ($response instanceof \Illuminate\Http\RedirectResponse) {
            return redirect()->route('federation-admin.proposals.list')
                ->with('success', 'Proposal created successfully!');
        }
        
        return $response;
    }

    public function showProposal($id)
    {
        $proposal = \App\Models\Proposal::with(['stakeholders.athlete', 'budgetDetails', 'tournament'])->findOrFail($id);
        
        if ($proposal->state_admin_id != \App\Services\AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        if (request()->expectsJson() || request()->ajax()) {
            // Get officer proposal for stakeholder changes
            $officerProposal = \App\Models\OfficerProposal::where('original_proposal_id', $proposal->id)->first();
            
            // Format original stakeholders data (always show federation admin's original proposal)
            $stakeholders = $proposal->stakeholders->map(function($stakeholder) {
                return [
                    'type' => ucfirst($stakeholder->stakeholder_type === 'scientist' ? 'manager' : $stakeholder->stakeholder_type),
                    'unique_id' => $stakeholder->athlete->unique_id ?? 'N/A',
                    'name' => $stakeholder->athlete->name ?? 'N/A',
                    'scheme' => $stakeholder->scheme ?? 'cost_to_government'
                ];
            });
            
            // Format budget details
            $budgetDetails = $proposal->budgetDetails->map(function($budget) {
                return [
                    'budget_head' => $budget->budget_head,
                    'total_players' => $budget->total_players,
                    'total_days' => $budget->total_days,
                    'currency' => $budget->currency,
                    'rate_per_day' => number_format($budget->rate_per_day, 2),
                    'conversion_rate' => number_format($budget->conversion_rate, 2),
                    'total_amount' => number_format($budget->total_amount, 2),
                    'section' => $budget->section ?? 'athlete'
                ];
            });
            
            // Get tournament events
            $tournamentEvents = [];
            if ($proposal->tournament_id) {
                $tEvent = \App\Models\TEvent::where('tournament_id', $proposal->tournament_id)->first();
                if ($tEvent && $tEvent->events) {
                    $tournamentEvents = $tEvent->events;
                }
            }
            
            // Get approved budget from officer proposal
            $officerProposal = \App\Models\OfficerProposal::where('original_proposal_id', $proposal->id)->first();
            $approvedBudget = $officerProposal ? number_format($officerProposal->proposed_budget, 2) : null;
            
            // Get approved budget details
            $approvedBudgetDetails = [];
            if ($officerProposal && $officerProposal->budget_details_data) {
                $approvedBudgetDetails = collect($officerProposal->budget_details_data)->map(function($budget) {
                    return [
                        'budget_head' => $budget['budget_head'],
                        'total_players' => $budget['total_players'],
                        'total_days' => $budget['total_days'],
                        'currency' => $budget['currency'],
                        'rate_per_day' => number_format($budget['rate_per_day'], 2),
                        'conversion_rate' => number_format($budget['conversion_rate'], 2),
                        'total_amount' => number_format($budget['total_amount'], 2),
                        'section' => $budget['section'] ?? 'athlete'
                    ];
                });
            }
            
            // Format officer stakeholders data
            $officerStakeholders = [];
            if ($officerProposal && $officerProposal->stakeholders_data) {
                foreach ($officerProposal->stakeholders_data as $officerStakeholder) {
                    // Find matching original stakeholder for athlete details
                    $originalStakeholder = $proposal->stakeholders->firstWhere('athlete_id', $officerStakeholder['athlete_id']);
                    if ($originalStakeholder) {
                        $officerStakeholders[] = [
                            'type' => $officerStakeholder['type'] === 'scientist' ? 'manager' : $officerStakeholder['type'],
                            'unique_id' => $originalStakeholder->athlete->unique_id ?? 'N/A',
                            'name' => $originalStakeholder->athlete->name ?? 'N/A',
                            'scheme' => $officerStakeholder['scheme']
                        ];
                    }
                }
            }
            
            return response()->json([
                'success' => true,
                'proposal' => [
                    'proposal_id' => $proposal->proposal_id,
                    'proposal_head_name' => $proposal->proposal_head_name,
                    'category' => $proposal->category ?? 'N/A',
                    'tournament_name' => $proposal->tournament_name ?? 'N/A',
                    'sport' => $proposal->sport ? ucfirst(str_replace('-', ' ', $proposal->sport)) : 'N/A',
                    'start_date' => $proposal->start_date ? $proposal->start_date->format('M d, Y') : 'N/A',
                    'end_date' => $proposal->end_date ? $proposal->end_date->format('M d, Y') : 'N/A',
                    'proposed_budget' => number_format($proposal->proposed_budget, 2),
                    'approved_budget' => $approvedBudget,
                    'status' => ucfirst($proposal->status),
                    'tournament_brochure' => $proposal->tournament_brochure ? asset('storage/' . $proposal->tournament_brochure) : null,
                    'step1_comments' => $proposal->step1_comments,
                    'step2_comments' => $proposal->step2_comments,
                    'step3_comments' => $proposal->step3_comments,
                    'budget_comments' => $proposal->budget_comments,
                    'admin_session_content' => $proposal->admin_session_content,
                    'stakeholders' => $stakeholders,
                    'officer_stakeholders' => $officerStakeholders,
                    'budget_details' => $budgetDetails,
                    'approved_budget_details' => $approvedBudgetDetails,
                    'tournament_events' => $tournamentEvents,
                    'venue' => $proposal->tournament ? $proposal->tournament->venue : null,
                    'kit_details' => $proposal->tournament ? $proposal->tournament->kit_details : null
                ]
            ]);
        }
        
        return app(\App\Http\Controllers\Admin\ProposalController::class)->show($id);
    }

    public function editProposal($id)
    {
        $proposal = \App\Models\Proposal::with(['stakeholders.athlete', 'budgetDetails', 'tournament'])->findOrFail($id);
        
        if ($proposal->state_admin_id != \App\Services\AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        $tournaments = \App\Models\Tournament::where('state_admin_id', \App\Services\AuthService::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $user = \App\Services\AuthService::user();
        $sports = $user->sports_mapping ?? [];
        
        $categories = \App\Models\Category::where('state_admin_id', \App\Services\AuthService::user()->id)
            ->orderBy('age_category_id')
            ->get()
            ->groupBy('age_category_id');
        
        return view('federation-admin.proposals.edit', compact('proposal', 'tournaments', 'sports', 'categories'));
    }

    public function updateProposal(Request $request, $id)
    {
        $response = app(\App\Http\Controllers\Admin\ProposalController::class)->update($request, $id);
        
        // If it's a redirect response, update the route
        if ($response instanceof \Illuminate\Http\RedirectResponse) {
            $url = $response->getTargetUrl();
            if (str_contains($url, '/admin/proposals')) {
                return redirect()->route('federation-admin.proposals.index')
                    ->with($response->getSession()->all());
            }
        }
        
        return $response;
    }

    public function destroyProposal($id)
    {
        return app(\App\Http\Controllers\Admin\ProposalController::class)->destroy($id);
    }

    public function athletes()
    {
        $superAdminController = app(SuperAdminController::class);
        $response = $superAdminController->index(request());
        
        // Extract data from response and use federation-admin view
        $data = $response->getData();
        return view('federation-admin.athlete-management.athletes', $data);
    }

    public function applications()
    {
        $superAdminController = app(SuperAdminController::class);
        $response = $superAdminController->approvals();
        
        $data = $response->getData();
        return view('federation-admin.applications.pending', $data);
    }

    public function approvedApplications()
    {
        $superAdminController = app(SuperAdminController::class);
        $response = $superAdminController->approvedApplications();
        
        $data = $response->getData();
        return view('federation-admin.applications.approved', $data);
    }

    public function rejectedApplications()
    {
        $superAdminController = app(SuperAdminController::class);
        $response = $superAdminController->rejectedApplications();
        
        $data = $response->getData();
        return view('federation-admin.applications.rejected', $data);
    }

    public function kycDashboard()
    {
        $kycController = app(\App\Http\Controllers\KYCController::class);
        $response = $kycController->dashboard();
        
        $data = $response->getData();
        return view('federation-admin.kyc.dashboard', $data);
    }

    public function kycPending()
    {
        $kycController = app(\App\Http\Controllers\KYCController::class);
        $response = $kycController->pending();
        
        $data = $response->getData();
        return view('federation-admin.kyc.pending', $data);
    }

    public function kycVerified()
    {
        $kycController = app(\App\Http\Controllers\KYCController::class);
        $response = $kycController->verified();
        
        $data = $response->getData();
        return view('federation-admin.kyc.verified', $data);
    }

    public function kycFailed()
    {
        $kycController = app(\App\Http\Controllers\KYCController::class);
        $response = $kycController->failed();
        
        $data = $response->getData();
        return view('federation-admin.kyc.failed', $data);
    }

    // Additional proposal methods
    public function getTournament($id)
    {
        return app(\App\Http\Controllers\Admin\ProposalController::class)->getTournament($id);
    }

    public function getStakeholders($type)
    {
        return app(\App\Http\Controllers\Admin\ProposalController::class)->getStakeholders($type);
    }

    public function getStakeholderDetails($id)
    {
        return app(\App\Http\Controllers\Admin\ProposalController::class)->getStakeholderDetails($id);
    }

    public function searchStakeholder(Request $request)
    {
        return app(\App\Http\Controllers\Admin\ProposalController::class)->searchStakeholder($request);
    }

    public function budgetComparison($proposalId, $officerProposalId)
    {
        return app(\App\Http\Controllers\Admin\ProposalController::class)->budgetComparison($proposalId, $officerProposalId);
    }

    public function getReturnComments($id)
    {
        return app(\App\Http\Controllers\Admin\ProposalController::class)->getReturnComments($id);
    }

    // Tournament methods
    public function getAgeCategories()
    {
        return app(\App\Http\Controllers\Admin\TournamentController::class)->getAgeCategories();
    }

    public function mapEvents(Request $request, $id)
    {
        return app(\App\Http\Controllers\Admin\TournamentController::class)->mapEvents($request, $id);
    }

    public function getEvents($id)
    {
        return app(\App\Http\Controllers\Admin\TournamentController::class)->getEvents($id);
    }

    public function getTournamentEvents($tournamentId)
    {
        try {
            $tournament = \App\Models\Tournament::findOrFail($tournamentId);
            $tEvent = \App\Models\TEvent::where('tournament_id', $tournamentId)->first();
            
            return response()->json([
                'success' => true,
                'events' => $tEvent ? $tEvent->events : [],
                'tournament_name' => $tournament->name,
                'message' => $tEvent ? 'Events found' : 'No events mapped for this tournament'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'events' => [],
                'message' => 'Error fetching tournament events: ' . $e->getMessage()
            ]);
        }
    }
}