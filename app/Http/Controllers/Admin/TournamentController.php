<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\Category;
use App\Services\AuthService;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.tournaments.create');
    }

    public function create(Request $request)
    {
        $query = Tournament::with('stateAdmin');
        
        if (AuthService::isStateAdmin()) {
            $query->where('state_admin_id', AuthService::user()->id);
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
        
        $user = AuthService::user();
        $sports = $user->sports_mapping ?? [];
        
        $categories = Category::where('state_admin_id', AuthService::user()->id)
            ->orderBy('age_category_id')
            ->get()
            ->groupBy('age_category_id');
        
        // Get unique years for filter
        $years = Tournament::where('state_admin_id', AuthService::user()->id)
            ->distinct()
            ->pluck('year')
            ->sort()
            ->values();
        
        return view('admin.tournaments.create', compact('existingTournaments', 'sports', 'categories', 'years'));
    }

    public function store(Request $request)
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
            'venue' => 'nullable|string|max:255',
            'kit_details' => 'nullable|array',
            'kit_details.*.item' => 'nullable|string|max:255',
            'kit_details.*.size' => 'nullable|string|max:50',
            'kit_details.*.brand' => 'nullable|string|max:100',
            'kit_details.*.notes' => 'nullable|string|max:500',
        ]);

        $data = $request->all();
        $data['state_admin_id'] = AuthService::user()->id;
        
        // Filter out empty kit details
        if (isset($data['kit_details'])) {
            $data['kit_details'] = array_filter($data['kit_details'], function($kit) {
                return !empty($kit['item']) || !empty($kit['size']) || !empty($kit['brand']) || !empty($kit['notes']);
            });
        }

        Tournament::create($data);

        return redirect()->route('admin.tournaments.create')->with('success', 'Tournament created successfully.');
    }

    public function edit($id)
    {
        $tournament = Tournament::findOrFail($id);
        
        if (AuthService::isStateAdmin() && $tournament->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        $user = AuthService::user();
        $sports = $user->sports_mapping ?? [];
        
        $categories = Category::where('state_admin_id', AuthService::user()->id)
            ->orderBy('age_category_id')
            ->get()
            ->groupBy('age_category_id');
        
        return view('admin.tournaments.edit', compact('tournament', 'sports', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $tournament = Tournament::findOrFail($id);
        
        if (AuthService::isStateAdmin() && $tournament->state_admin_id != AuthService::user()->id) {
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
            'venue' => 'nullable|string|max:255',
            'kit_details' => 'nullable|array',
            'kit_details.*.item' => 'nullable|string|max:255',
            'kit_details.*.size' => 'nullable|string|max:50',
            'kit_details.*.brand' => 'nullable|string|max:100',
            'kit_details.*.notes' => 'nullable|string|max:500',
        ]);

        $data = $request->all();
        
        // Filter out empty kit details
        if (isset($data['kit_details'])) {
            $data['kit_details'] = array_filter($data['kit_details'], function($kit) {
                return !empty($kit['item']) || !empty($kit['size']) || !empty($kit['brand']) || !empty($kit['notes']);
            });
        }

        $tournament->update($data);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Tournament updated successfully.']);
        }

        return redirect()->route('admin.tournaments.create')->with('success', 'Tournament updated successfully.');
    }

    public function destroy($id)
    {
        $tournament = Tournament::findOrFail($id);
        
        if (AuthService::isStateAdmin() && $tournament->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }

        $tournament->delete();

        return response()->json(['success' => true, 'message' => 'Tournament deleted successfully.']);
    }
    
    public function getAgeCategories(Request $request)
    {
        $category = $request->input('category');
        
        $ageCategories = Category::where('state_admin_id', AuthService::user()->id)
            ->where('age_category_id', $category)
            ->pluck('name', 'id');
        
        return response()->json($ageCategories);
    }
    
    public function mapEvents(Request $request, $id)
    {
        $tournament = Tournament::findOrFail($id);
        
        if (AuthService::isStateAdmin() && $tournament->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        $request->validate([
            'events' => 'required|array',
            'events.*' => 'string',
        ]);
        
        \App\Models\TEvent::updateOrCreate(
            ['tournament_id' => $tournament->id],
            [
                'tournament_name' => $tournament->name,
                'sport' => $tournament->sports,
                'events' => $request->events,
            ]
        );
        
        return response()->json(['success' => true, 'message' => 'Events mapped successfully']);
    }
    
    public function getEvents($id)
    {
        $tournament = Tournament::findOrFail($id);
        
        if (AuthService::isStateAdmin() && $tournament->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        $tEvent = \App\Models\TEvent::where('tournament_id', $id)->first();
        
        return response()->json([
            'tournament_name' => $tournament->name,
            'sport' => $tournament->sports,
            'events' => $tEvent ? $tEvent->events : []
        ]);
    }
}
