<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\OfficerProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ProposalBudgetDetail;
use Carbon\Carbon;
use App\Models\Tournament;

class OfficerDashboardController extends Controller
{
    public function index()
    {
        $officer = Auth::guard('officer')->user();
        
        // Get proposals filtered by officer's sport
        $query = Proposal::where('sport', $officer->sports);
        
        // Get statistics
        $stats = [
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            'return' => (clone $query)->where('status', 'return')->count(),
            'total' => (clone $query)->count(),
            'proposed_amount' => (clone $query)->sum('proposed_budget'),
            'approved_amount' => OfficerProposal::join('proposals', 'officer_proposals.original_proposal_id', '=', 'proposals.id')
                ->where('proposals.status', 'approved')
                ->where('proposals.sport', $officer->sports)
                ->sum('officer_proposals.proposed_budget'),
        ];
        
        // Get chart data (filtered by officer's sport)
        $chartData = [
            'status' => [
                'labels' => ['Pending', 'In Progress', 'Approved', 'Rejected'],
                'data' => [$stats['pending'], $stats['in_progress'], $stats['approved'], $stats['rejected']],
                'colors' => ['#ffc107', '#17a2b8', '#28a745', '#dc3545']
            ],
            'sports' => [$officer->sports => $stats['total']], // Only officer's sport
            'monthly' => Proposal::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                ->where('sport', $officer->sports)
                ->whereYear('created_at', date('Y'))
                ->groupBy('month')
                ->pluck('count', 'month')
                ->toArray()
        ];
        
        return view('officer.dashboard', compact('officer', 'stats', 'chartData'));
    }

    public function profile()
    {
        $officer = Auth::guard('officer')->user();
        return view('officer.profile', compact('officer'));
    }

    public function previewProposal($id)
    {
        $officer = Auth::guard('officer')->user();
        $proposal = Proposal::with(['stakeholders.athlete', 'budgetDetails', 'tournament'])
            ->where('sport', $officer->sports) // Only allow access to officer's sport
            ->findOrFail($id);
        
        // Get tournaments and categories for the form
        $tournaments = \App\Models\Tournament::all();
        $categories = \App\Models\Category::orderBy('age_category_id')
            ->get()
            ->groupBy('age_category_id');
        
        return view('officer.proposals.preview', compact('proposal', 'tournaments', 'categories'));
    }

    public function saveProposal(Request $request, $id)
    {
        \Log::info('=== OFFICER SAVE PROPOSAL CALLED ===');
        \Log::info('Request data:', $request->all());
        
        $officer = Auth::guard('officer')->user();
        $originalProposal = Proposal::with(['stakeholders.athlete', 'budgetDetails'])
            ->where('sport', $officer->sports) // Only allow access to officer's sport
            ->findOrFail($id);

        // Process stakeholders data
        $stakeholdersData = [];
        if ($request->has('stakeholders') && $request->stakeholders) {
            $stakeholders = json_decode($request->stakeholders, true) ?: [];
            \Log::info('Stakeholders JSON decoded:', $stakeholders);
            foreach ($stakeholders as $stakeholder) {
                $stakeholdersData[] = [
                    'type' => $stakeholder['type'],
                    'athlete_id' => $stakeholder['athlete_id'],
                    'scheme' => $stakeholder['scheme'] ?? 'cost_to_government'
                ];
            }
        }
        \Log::info('Processed stakeholders data:', $stakeholdersData);

        // Process budget details data
        $budgetDetailsData = [];
        if ($request->has('budget_details') && $request->budget_details) {
            $budgetDetails = json_decode($request->budget_details, true) ?: [];
            \Log::info('Budget details JSON decoded:', $budgetDetails);
            foreach ($budgetDetails as $budget) {
                $budgetDetailsData[] = [
                    'section' => $budget['section'] ?? 'athlete',
                    'stakeholder_type' => $budget['stakeholder_type'] ?? null,
                    'unique_id' => $budget['unique_id'] ?? null,
                    'budget_head' => $budget['budget_head'],
                    'total_players' => $budget['total_players'],
                    'total_days' => $budget['total_days'],
                    'currency' => $budget['currency'],
                    'rate_per_day' => $budget['rate_per_day'],
                    'conversion_rate' => $budget['conversion_rate'],
                    'total_amount' => $budget['total_amount']
                ];
            }
        }
        \Log::info('Processed budget details data:', $budgetDetailsData);

        try {
            // Create officer proposal
            $officerProposal = OfficerProposal::create([
                'original_proposal_id' => $originalProposal->id,
                'officer_id' => $officer->id,
                'proposal_head_name' => $request->proposal_head_name ?: $originalProposal->proposal_head_name,
                'category' => $request->category ?: $originalProposal->category,
                'start_date' => $request->start_date ?: $originalProposal->start_date,
                'end_date' => $request->end_date ?: $originalProposal->end_date,
                'proposed_budget' => $request->approved_budget ?: $request->proposed_budget ?: $originalProposal->proposed_budget,
                'tournament_name' => $request->tournament_name ?: $originalProposal->tournament_name,
                'sport' => $request->sport ?: $originalProposal->sport,
                'tournament_id' => $request->tournament_id ?: $originalProposal->tournament_id,
                'stakeholders_data' => $stakeholdersData,
                'budget_details_data' => $budgetDetailsData,
                'admin_session_content' => $request->admin_session_content,
                'officer_remarks' => $request->officer_remarks ?: $request->admin_session_content ?: 'Final submission by officer'
            ]);
            
            \Log::info('Officer proposal created with ID:', [$officerProposal->id]);
            
            // Note: Original proposal stakeholder schemes are kept unchanged
            // Officer changes are stored only in officer_proposals table
            
            // Update original proposal status to approved
            $originalProposal->update(['status' => 'approved']);
            \Log::info('Original proposal status updated to approved');

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Proposal approved successfully',
                    'toast_type' => 'success',
                    'toast_title' => 'Success'
                ]);
            }
            
            return redirect()->route('officer.proposals.list')->with('success', 'Proposal approved and saved successfully with ID: ' . $officerProposal->officer_proposal_id);
        } catch (\Exception $e) {
            \Log::error('Error saving officer proposal:', [$e->getMessage()]);
            \Log::error('Stack trace:', [$e->getTraceAsString()]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Failed to save proposal: ' . $e->getMessage(),
                    'toast_type' => 'error',
                    'toast_title' => 'Error'
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Failed to save proposal: ' . $e->getMessage()])->withInput();
        }
    }

    public function proposalsList(Request $request)
    {
        $officer = Auth::guard('officer')->user();
        
        // Get proposals filtered by officer's sport
        $query = Proposal::where('sport', $officer->sports);
        
        // Apply search filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('proposal_id', 'like', "%{$search}%")
                  ->orWhere('proposal_head_name', 'like', "%{$search}%")
                  ->orWhere('tournament_name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('proposal_head')) {
            $query->where('proposal_head_name', $request->proposal_head);
        }
        
        // Get statistics (filtered by officer's sport)
        $statsQuery = Proposal::where('sport', $officer->sports);
        $stats = [
            'pending' => (clone $statsQuery)->where('status', 'pending')->count(),
            'in_progress' => (clone $statsQuery)->where('status', 'in_progress')->count(),
            'approved' => (clone $statsQuery)->where('status', 'approved')->count(),
            'rejected' => (clone $statsQuery)->where('status', 'rejected')->count(),
            'return' => (clone $statsQuery)->where('status', 'return')->count(),
            'total' => (clone $statsQuery)->count(),
            'proposed_amount' => (clone $statsQuery)->sum('proposed_budget'),
            'approved_amount' => OfficerProposal::join('proposals', 'officer_proposals.original_proposal_id', '=', 'proposals.id')
                ->where('proposals.status', 'approved')
                ->where('proposals.sport', $officer->sports)
                ->sum('officer_proposals.proposed_budget'),
        ];
        
        $proposals = $query->with('budgetDetails')->orderBy('created_at', 'desc')->paginate(15)->appends($request->query());
        
        // Get officer proposals for comparison with budget details (filtered by sport)
        $officerProposals = OfficerProposal::with(['originalProposal.budgetDetails', 'officer'])
            ->whereHas('originalProposal', function($q) use ($request, $officer) {
                $q->where('sport', $officer->sports); // Filter by officer's sport
                if ($request->filled('search')) {
                    $search = $request->search;
                    $q->where(function($subQ) use ($search) {
                        $subQ->where('proposal_id', 'like', "%{$search}%")
                             ->orWhere('proposal_head_name', 'like', "%{$search}%")
                             ->orWhere('tournament_name', 'like', "%{$search}%")
                             ->orWhere('category', 'like', "%{$search}%");
                    });
                }
                if ($request->filled('status')) {
                    $q->where('status', $request->status);
                }
                if ($request->filled('proposal_head')) {
                    $q->where('proposal_head_name', $request->proposal_head);
                }
            })
            ->get()
            ->keyBy('original_proposal_id');
        
        // Get filter options (filtered by officer's sport)
        $sports = [$officer->sports]; // Only officer's sport
        $proposalHeads = Proposal::where('sport', $officer->sports)->distinct()->pluck('proposal_head_name')->filter()->sort();
        
        return view('officer.proposals.list', compact('officer', 'proposals', 'stats', 'sports', 'proposalHeads', 'officerProposals'));
    }

    public function viewOfficerProposal($id)
    {
        $officerProposal = OfficerProposal::with('originalProposal.stakeholders.athlete', 'originalProposal.budgetDetails')->findOrFail($id);
        return view('officer.proposals.view', compact('officerProposal'));
    }

    public function rejectProposal(Request $request, $id)
    {
        $officer = Auth::guard('officer')->user();
        $proposal = Proposal::where('sport', $officer->sports)->findOrFail($id);
        
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);
        
        $proposal->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'rejected_by' => $officer->id,
            'rejected_at' => now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Proposal rejected successfully',
            'toast_type' => 'success',
            'toast_title' => 'Success'
        ]);
    }

    public function returnProposal(Request $request, $id)
    {
        \Log::info('Return proposal called', ['id' => $id, 'data' => $request->all()]);
        
        $request->validate([
            'comments' => 'required|string|max:1000',
            'step' => 'required|integer|min:1|max:4'
        ]);
        
        $officer = Auth::guard('officer')->user();
        $proposal = Proposal::where('sport', $officer->sports)->findOrFail($id);
        
        \Log::info('Updating proposal', [
            'proposal_id' => $proposal->id,
            'comments' => $request->comments,
            'step' => $request->step,
            'officer_id' => $officer->id
        ]);
        
        // Store step-wise comment in new table
        \App\Models\ProposalReturnComment::create([
            'proposal_id' => $proposal->id,
            'officer_id' => $officer->id,
            'step_number' => $request->step,
            'comments' => $request->comments,
            'returned_at' => now()
        ]);
        
        $proposal->update([
            'status' => 'return',
            'return_comments' => $request->comments,
            'return_step' => $request->step,
            'returned_by' => $officer->id,
            'returned_at' => now()
        ]);
        
        \Log::info('Proposal updated successfully', ['proposal_id' => $proposal->id]);
        
        return response()->json([
            'success' => true,
            'message' => 'Proposal returned for modification successfully',
            'toast_type' => 'success',
            'toast_title' => 'Success'
        ]);
    }

    public function budgetComparison($proposalId, $officerProposalId)
    {
        $originalProposal = Proposal::with('budgetDetails')->findOrFail($proposalId);
        $officerProposal = OfficerProposal::findOrFail($officerProposalId);
        
        return response()->json([
            'success' => true,
            'original' => [
                'proposed_budget' => $originalProposal->proposed_budget,
                'budget_details' => $originalProposal->budgetDetails
            ],
            'officer' => [
                'proposed_budget' => $officerProposal->proposed_budget,
                'budget_details_data' => $officerProposal->budget_details_data
            ]
        ]);
    }

    public function getProposalData($id)
    {
        $officer = Auth::guard('officer')->user();
        $proposal = Proposal::with(['budgetDetails', 'stakeholders.athlete', 'tournament'])
            ->where('sport', $officer->sports) // Only allow access to officer's sport
            ->findOrFail($id);
        $officerProposal = OfficerProposal::where('original_proposal_id', $id)->with('officer')->first();
        
        // Get tournament events
        $tournamentEvents = [];
        if ($proposal->tournament_id) {
            $tEvent = \App\Models\TEvent::where('tournament_id', $proposal->tournament_id)->first();
            if ($tEvent && $tEvent->events) {
                $tournamentEvents = $tEvent->events;
            }
        }
        
        $responseData = [
            'proposal_id' => $proposal->proposal_id,
            'proposal_head_name' => $proposal->proposal_head_name,
            'tournament_name' => $proposal->tournament_name,
            'sport' => $proposal->sport,
            'category' => $proposal->category,
            'start_date' => $proposal->start_date,
            'end_date' => $proposal->end_date,
            'proposed_budget' => $proposal->proposed_budget,
            'budget_details' => $proposal->budgetDetails,
            'stakeholders' => $proposal->stakeholders->map(function($stakeholder) {
                return (object) [
                    'id' => $stakeholder->id,
                    'athlete_id' => $stakeholder->athlete_id,
                    'stakeholder_type' => $stakeholder->stakeholder_type,
                    'type' => $stakeholder->stakeholder_type,
                    'scheme' => $stakeholder->scheme ?? 'cost_to_government',
                    'athlete' => $stakeholder->athlete
                ];
            }),
            'status' => $proposal->status,
            'step1_comments' => $proposal->step1_comments,
            'step2_comments' => $proposal->step2_comments,
            'step3_comments' => $proposal->step3_comments,
            'budget_comments' => $proposal->budget_comments,
            'admin_session_content' => $proposal->admin_session_content,
            'events' => $tournamentEvents,
            'venue' => $proposal->tournament ? $proposal->tournament->venue : null,
            'kit_details' => $proposal->tournament ? $proposal->tournament->kit_details : null
        ];
        
        if ($officerProposal) {
            $responseData['officer_data'] = [
                'approved_budget' => $officerProposal->proposed_budget,
                'budget_details_data' => $officerProposal->budget_details_data,
                'stakeholders_data' => $officerProposal->stakeholders_data,
                'officer_remarks' => $officerProposal->officer_remarks ?: $officerProposal->admin_session_content,
                'approved_by' => $officerProposal->officer->name ?? 'Officer'
            ];
            
            // Note: Original stakeholders data is kept separate from officer modifications
        }
        
        return response()->json([
            'success' => true,
            'proposal' => $responseData
        ]);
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

    public function getTournamentDetails($tournamentId)
    {
        $tournament = Tournament::findOrFail($tournamentId);
        
        return response()->json($tournament);
    }

    public function searchStakeholder(Request $request)
    {
        return app(\App\Http\Controllers\Admin\ProposalController::class)->searchStakeholder($request);
    }
}