<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Tournament;
use App\Services\AuthService;
use Illuminate\Http\Request;
use App\Models\OfficerProposal;
use App\Models\ProposalBudgetDetail;

class ProposalController extends Controller
{
    public function index()
    {
        $query = Proposal::where('state_admin_id', AuthService::user()->id);
        
        // Get statistics
        $stats = [
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            'return' => (clone $query)->where('status', 'return')->count(),
            'total' => (clone $query)->count(),
            'proposed_amount' => (clone $query)->sum('proposed_budget'),
            'approved_amount' => \App\Models\OfficerProposal::join('proposals', 'officer_proposals.original_proposal_id', '=', 'proposals.id')
                ->where('proposals.state_admin_id', AuthService::user()->id)
                ->where('proposals.status', 'approved')
                ->sum('officer_proposals.proposed_budget'),
        ];
        
        $proposals = $query->with('budgetDetails')->orderBy('created_at', 'desc')->paginate(10);
        
        // Get officer proposals for comparison
        $officerProposals = \App\Models\OfficerProposal::whereIn('original_proposal_id', $proposals->pluck('id'))
            ->get()
            ->keyBy('original_proposal_id');
        
        return view('admin.proposals.index', compact('proposals', 'stats', 'officerProposals'));
    }

    public function create()
    {
        $tournaments = Tournament::where('state_admin_id', AuthService::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $user = AuthService::user();
        $sports = $user->sports_mapping ?? [];
        
        $categories = \App\Models\Category::where('state_admin_id', AuthService::user()->id)
            ->orderBy('age_category_id')
            ->get()
            ->groupBy('age_category_id');
        
        return view('admin.proposals.create', compact('tournaments', 'sports', 'categories'));
    }

    public function getTournament($id)
    {
        $tournament = Tournament::findOrFail($id);
        
        if ($tournament->state_admin_id != AuthService::user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        return response()->json($tournament);
    }

    public function store(Request $request)
    {
        \Log::info('=== PROPOSAL STORE METHOD CALLED ===');
        \Log::info('Request data:', $request->all());
        
        try {
            $validated = $request->validate([
                'proposal_head_name' => 'required|string|max:255',
                'tournament_id' => 'required|exists:tournaments,id',
                'category' => 'nullable|string',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'proposed_budget' => 'required|numeric|min:0',
                'tournament_name' => 'nullable|string|max:255',
                'sport' => 'nullable|string',
                'status' => 'required|in:pending,in_progress,approved,rejected',
                'stakeholders' => 'required|json',
                'budget_details' => 'required|json',
                'budget_comments' => 'nullable|string|max:1000',
                'step1_comments' => 'nullable|string|max:1000',
                'step2_comments' => 'nullable|string|max:1000',
                'step3_comments' => 'nullable|string|max:1000',
                'tournament_brochure' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
            
            \Log::info('Validation passed');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed:', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        }

        \DB::beginTransaction();
        try {
            \Log::info('Creating proposal...');
            
            // Handle tournament brochure upload
            $brochurePath = null;
            if ($request->hasFile('tournament_brochure')) {
                $brochurePath = $request->file('tournament_brochure')->store('proposals/brochures', 'public');
                \Log::info('Tournament brochure uploaded: ' . $brochurePath);
            }
            
            // Create proposal
            $proposal = Proposal::create([
                'state_admin_id' => AuthService::user()->id,
                'tournament_id' => $request->tournament_id,
                'proposal_head_name' => $request->proposal_head_name,
                'category' => $request->category ?: null,
                'start_date' => $request->start_date ?: null,
                'end_date' => $request->end_date ?: null,
                'proposed_budget' => $request->proposed_budget,
                'tournament_name' => $request->tournament_name ?: null,
                'sport' => $request->sport ?: null,
                'tournament_brochure' => $brochurePath,
                'status' => $request->status,
                'budget_comments' => $request->budget_comments,
                'step1_comments' => $request->step1_comments,
                'step2_comments' => $request->step2_comments,
                'step3_comments' => $request->step3_comments,
            ]);
            
            \Log::info('Proposal created with ID: ' . $proposal->id);

            // Save stakeholders
            $stakeholders = json_decode($request->stakeholders, true);
            \Log::info('Saving ' . count($stakeholders) . ' stakeholders...');
            
            foreach ($stakeholders as $stakeholder) {
                \App\Models\ProposalStakeholder::create([
                    'proposal_id' => $proposal->id,
                    'athlete_id' => $stakeholder['athlete_id'],
                    'stakeholder_type' => $stakeholder['type'],
                    'scheme' => $stakeholder['scheme'] ?? 'cost_to_government',
                ]);
            }
            
            \Log::info('Stakeholders saved');

            // Save budget details
            $budgetDetails = json_decode($request->budget_details, true);
            \Log::info('Saving ' . count($budgetDetails) . ' budget details...');
            
            foreach ($budgetDetails as $detail) {
                \App\Models\ProposalBudgetDetail::create([
                    'proposal_id' => $proposal->id,
                    'section' => $detail['section'] ?? 'athlete',
                    'stakeholder_type' => $detail['stakeholder_type'] ?? null,
                    'unique_id' => $detail['unique_id'] ?? null,
                    'budget_head' => $detail['budget_head'],
                    'total_players' => $detail['total_players'],
                    'total_days' => $detail['total_days'],
                    'currency' => $detail['currency'],
                    'rate_per_day' => $detail['rate_per_day'],
                    'conversion_rate' => $detail['conversion_rate'],
                    'total_amount' => $detail['total_amount'],
                ]);
            }
            
            \Log::info('Budget details saved');

            \DB::commit();
            \Log::info('Transaction committed successfully');
            
            return redirect()->route('admin.proposals.index')->with('success', 'Proposal created successfully with ID: ' . $proposal->proposal_id);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Failed to create proposal: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return back()->withErrors(['error' => 'Failed to create proposal: ' . $e->getMessage()])->withInput();
        }
    }

    public function show($id)
    {
        $proposal = Proposal::with(['stakeholders.athlete', 'budgetDetails', 'tournament'])->findOrFail($id);
        
        if ($proposal->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        // Get admin session content from officer proposal if exists
        $adminSessionContent = null;
        $officerProposal = \App\Models\OfficerProposal::where('original_proposal_id', $proposal->id)->first();
        if ($officerProposal && $officerProposal->admin_session_content) {
            $adminSessionContent = $officerProposal->admin_session_content;
        }
        
        return response()->json([
            'success' => true,
            'proposal' => [
                'id' => $proposal->id,
                'proposal_id' => $proposal->proposal_id,
                'proposal_head_name' => $proposal->proposal_head_name,
                'category' => $proposal->category ?? 'N/A',
                'start_date' => $proposal->start_date ? $proposal->start_date->format('M d, Y') : 'N/A',
                'end_date' => $proposal->end_date ? $proposal->end_date->format('M d, Y') : 'N/A',
                'proposed_budget' => number_format($proposal->proposed_budget, 2),
                'tournament_name' => $proposal->tournament_name ?? 'N/A',
                'sport' => $proposal->sport ? ucfirst(str_replace('-', ' ', $proposal->sport)) : 'N/A',
                'status' => ucfirst($proposal->status),
                'tournament_brochure' => $proposal->tournament_brochure ? asset('storage/' . $proposal->tournament_brochure) : null,
                'admin_session_content' => $adminSessionContent,
                'stakeholders' => $proposal->stakeholders->map(function($stakeholder) {
                    return [
                        'type' => ucfirst($stakeholder->stakeholder_type),
                        'unique_id' => $stakeholder->athlete->unique_id ?? 'N/A',
                        'name' => $stakeholder->athlete->name ?? 'N/A',
                        'scheme' => ucfirst(str_replace('_', ' ', $stakeholder->scheme))
                    ];
                }),
                'budget_details' => $proposal->budgetDetails->map(function($detail) {
                    return [
                        'budget_head' => $detail->budget_head,
                        'total_players' => $detail->total_players,
                        'total_days' => $detail->total_days,
                        'currency' => $detail->currency,
                        'rate_per_day' => number_format($detail->rate_per_day, 2),
                        'conversion_rate' => number_format($detail->conversion_rate, 2),
                        'total_amount' => number_format($detail->total_amount, 2),
                        'section' => $detail->section ?? 'athlete'
                    ];
                })
            ]
        ]);
    }

    public function edit($id)
    {
        $proposal = Proposal::with(['stakeholders.athlete', 'budgetDetails', 'tournament'])->findOrFail($id);
        
        if ($proposal->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        $tournaments = Tournament::where('state_admin_id', AuthService::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $user = AuthService::user();
        $sports = $user->sports_mapping ?? [];
        
        $categories = \App\Models\Category::where('state_admin_id', AuthService::user()->id)
            ->orderBy('age_category_id')
            ->get()
            ->groupBy('age_category_id');
        
        return view('admin.proposals.edit', compact('proposal', 'tournaments', 'sports', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $proposal = Proposal::findOrFail($id);
        
        if ($proposal->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }

        try {
            $validated = $request->validate([
                'proposal_head_name' => 'required|string|max:255',
                'tournament_id' => 'required|exists:tournaments,id',
                'category' => 'nullable|string',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'proposed_budget' => 'required|numeric|min:0',
                'tournament_name' => 'nullable|string|max:255',
                'sport' => 'nullable|string',
                'status' => 'required|in:pending,in_progress,approved,rejected,return',
                'stakeholders' => 'required|json',
                'budget_details' => 'required|json',
                'budget_comments' => 'nullable|string|max:1000',
                'step1_comments' => 'nullable|string|max:1000',
                'step2_comments' => 'nullable|string|max:1000',
                'step3_comments' => 'nullable|string|max:1000',
                'tournament_brochure' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        \DB::beginTransaction();
        try {
            // Handle tournament brochure upload
            $brochurePath = $proposal->tournament_brochure;
            if ($request->hasFile('tournament_brochure')) {
                // Delete old brochure if exists
                if ($brochurePath && \Storage::disk('public')->exists($brochurePath)) {
                    \Storage::disk('public')->delete($brochurePath);
                }
                $brochurePath = $request->file('tournament_brochure')->store('proposals/brochures', 'public');
            }
            
            // Update proposal - preserve existing data if not provided
            $proposal->update([
                'tournament_id' => $request->tournament_id,
                'proposal_head_name' => $request->proposal_head_name,
                'category' => $request->category ?: $proposal->category,
                'start_date' => $request->start_date ?: $proposal->start_date,
                'end_date' => $request->end_date ?: $proposal->end_date,
                'proposed_budget' => $request->proposed_budget,
                'tournament_name' => $request->tournament_name ?: $proposal->tournament_name,
                'sport' => $request->sport ?: $proposal->sport,
                'tournament_brochure' => $brochurePath,
                'status' => 'pending',
                'budget_comments' => $request->budget_comments,
                'step1_comments' => $request->step1_comments,
                'step2_comments' => $request->step2_comments,
                'step3_comments' => $request->step3_comments,
            ]);

            // Delete existing stakeholders and budget details
            $proposal->stakeholders()->delete();
            $proposal->budgetDetails()->delete();

            // Save new stakeholders
            $stakeholders = json_decode($request->stakeholders, true);
            foreach ($stakeholders as $stakeholder) {
                \App\Models\ProposalStakeholder::create([
                    'proposal_id' => $proposal->id,
                    'athlete_id' => $stakeholder['athlete_id'],
                    'stakeholder_type' => $stakeholder['type'],
                    'scheme' => $stakeholder['scheme'] ?? 'cost_to_government',
                ]);
            }

            // Save new budget details
            $budgetDetails = json_decode($request->budget_details, true);
            foreach ($budgetDetails as $detail) {
                \App\Models\ProposalBudgetDetail::create([
                    'proposal_id' => $proposal->id,
                    'section' => $detail['section'] ?? 'athlete',
                    'stakeholder_type' => $detail['stakeholder_type'] ?? null,
                    'unique_id' => $detail['unique_id'] ?? null,
                    'budget_head' => $detail['budget_head'],
                    'total_players' => $detail['total_players'],
                    'total_days' => $detail['total_days'],
                    'currency' => $detail['currency'],
                    'rate_per_day' => $detail['rate_per_day'],
                    'conversion_rate' => $detail['conversion_rate'],
                    'total_amount' => $detail['total_amount'],
                ]);
            }

            \DB::commit();
            
            return redirect()->route('admin.proposals.index')->with('success', 'Proposal updated successfully.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update proposal: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        $proposal = Proposal::findOrFail($id);
        
        if ($proposal->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }

        $proposal->delete();

        return response()->json(['success' => true, 'message' => 'Proposal deleted successfully.']);
    }

    public function getStakeholders($type)
    {
        $validTypes = ['athlete', 'coach', 'manager', 'scientist'];
        
        if (!in_array($type, $validTypes)) {
            return response()->json(['error' => 'Invalid type'], 400);
        }
        
        $stakeholders = \App\Models\Athlete::where('user_role', $type)
            ->where('is_approved', 1)
            ->select('id', 'unique_id', 'name', 'dob', 'gender', 'state_id')
            ->orderBy('name')
            ->get()
            ->map(function($item) {
                $age = null;
                if ($item->dob) {
                    $dob = \Carbon\Carbon::parse($item->dob);
                    $age = $dob->age;
                }
                
                return [
                    'id' => $item->id,
                    'unique_id' => $item->unique_id ?? 'N/A',
                    'name' => $item->name,
                    'age' => $age ?? 'N/A',
                    'gender' => ucfirst($item->gender ?? 'N/A'),
                    'sport' => 'General',
                    'state' => $item->getStateName()
                ];
            });
        
        return response()->json($stakeholders);
    }

    public function getStakeholderDetails($id)
    {
        $stakeholder = \App\Models\Athlete::find($id);
        
        if (!$stakeholder) {
            return response()->json(null);
        }
        
        $age = null;
        if ($stakeholder->dob) {
            $age = \Carbon\Carbon::parse($stakeholder->dob)->age;
        }
        
        $details = [
            'id' => $stakeholder->id,
            'unique_id' => $stakeholder->unique_id ?? 'N/A',
            'name' => $stakeholder->name,
            'email' => $stakeholder->email,
            'phone' => $stakeholder->phone ?? 'N/A',
            'dob' => $stakeholder->dob ? $stakeholder->dob->format('d-m-Y') : 'N/A',
            'age' => $age ?? 'N/A',
            'gender' => ucfirst($stakeholder->gender ?? 'N/A'),
            'blood_group' => $stakeholder->blood_group ?? 'N/A',
            'father_name' => $stakeholder->father_name ?? 'N/A',
            'state' => $stakeholder->getStateName(),
            'user_role' => ucfirst($stakeholder->user_role),
            'status' => ucfirst($stakeholder->status),
            'photo' => $stakeholder->photo ? asset('storage/' . $stakeholder->photo) : null,
            'bio' => $stakeholder->bio ?? 'N/A'
        ];
        
        return response()->json($details);
    }

    public function searchStakeholder(Request $request)
    {
        $uniqueId = $request->input('unique_id');
        $type = $request->input('type');
        
        \Log::info('Search request received', ['unique_id' => $uniqueId, 'type' => $type]);
        
        if (!$uniqueId || !$type) {
            return response()->json(['success' => false, 'message' => 'Missing parameters']);
        }
        
        $validTypes = ['athlete', 'coach', 'manager', 'scientist'];
        if (!in_array($type, $validTypes)) {
            return response()->json(['success' => false, 'message' => 'Invalid type']);
        }
        
        \Log::info('Searching with', ['unique_id' => $uniqueId, 'type' => $type]);
        
        $stakeholder = \App\Models\Athlete::where('unique_id', $uniqueId)
            ->where('user_role', $type)
            ->where('is_approved', 1)
            ->first();
        
        \Log::info('Search result', ['found' => $stakeholder ? true : false]);
        
        if (!$stakeholder) {
            return response()->json(['success' => false, 'message' => 'No ' . $type . ' found with Unique ID: ' . $uniqueId]);
        }
        
        $age = null;
        if ($stakeholder->dob) {
            $age = \Carbon\Carbon::parse($stakeholder->dob)->age;
        }
        
        $data = [
            'id' => $stakeholder->id,
            'unique_id' => $stakeholder->unique_id ?? 'N/A',
            'name' => $stakeholder->name,
            'age' => $age ?? 'N/A',
            'gender' => ucfirst($stakeholder->gender ?? 'N/A'),
            'sport' => 'General',
            'state' => $stakeholder->getStateName()
        ];
        
        \Log::info('Returning data', $data);
        
        return response()->json(['success' => true, 'stakeholder' => $data]);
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

    public function getReturnComments($id)
    {
        $proposal = Proposal::findOrFail($id);
        
        if ($proposal->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        $comments = \App\Models\ProposalReturnComment::with('officer')
            ->where('proposal_id', $id)
            ->orderBy('returned_at', 'desc')
            ->get()
            ->map(function($comment) {
                return [
                    'step_number' => $comment->step_number,
                    'comments' => $comment->comments,
                    'returned_at' => $comment->returned_at->toISOString(),
                    'officer_name' => $comment->officer->name ?? 'Unknown Officer'
                ];
            });
        
        return response()->json([
            'success' => true,
            'comments' => $comments
        ]);
    }
}
