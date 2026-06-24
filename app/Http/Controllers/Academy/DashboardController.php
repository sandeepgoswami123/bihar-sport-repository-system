<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $academy = Auth::guard('academy')->user();
        
        $athletesCount = \App\Models\AcademyAthlete::where('academy_id', $academy->id)->count();
        $coachesCount = \App\Models\AcademyCoach::where('academy_id', $academy->id)->count();
        $scientistsCount = \App\Models\AcademyScientist::where('academy_id', $academy->id)->count();
    
        $recentAthletes = \App\Models\AcademyAthlete::where('academy_id', $academy->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    
        // Category-wise data for scientists
        $categoryData = [];
        if (\App\Models\AcademyScientist::count() > 0) {
            $categories = ['Anthropometry', 'Biochemical', 'Biomechanics', 'Nutrition', 'Physiology', 'Psychology', 'Strength and Conditioning', 'Physiotherapy', 'Masseur/Masseuse'];
            foreach ($categories as $category) {
                $count = \App\Models\AcademyScientist::where('academy_id', $academy->id)
                    ->where('category', $category)
                    ->count();
                if ($count > 0) {
                    $categoryData[] = [
                        'category' => $category,
                        'count' => $count
                    ];
                }
            }
        }
    
        // Sports-wise data
        $sportsData = [];
        $sportsList = [
            'football' => 'Football',
            'cricket' => 'Cricket',
            'basketball' => 'Basketball',
            'volleyball' => 'Volleyball',
            'badminton' => 'Badminton',
            'tennis' => 'Tennis',
            'hockey' => 'Hockey',
            'athletics' => 'Athletics',
            'swimming' => 'Swimming',
            'wrestling' => 'Wrestling',
            'boxing' => 'Boxing',
            'kabaddi' => 'Kabaddi',
            'kho_kho' => 'Kho Kho',
            'table_tennis' => 'Table Tennis',
            'chess' => 'Chess',
            'archery' => 'Archery'
        ];
        
        if ($academy->sports_list && is_array($academy->sports_list)) {
            foreach ($academy->sports_list as $index => $sportKey) {
                $sportName = $sportsList[$sportKey] ?? ucfirst(str_replace('_', ' ', $sportKey));
                
                $sportAthletes = \App\Models\AcademyAthlete::where('academy_id', $academy->id)
                    ->where(function($q) use ($sportKey, $index) {
                        $q->where('discipline', 'like', '%"' . $sportKey . '"%')
                          ->orWhere('discipline', 'like', '%"' . $index . '"%');
                    })
                    ->count();
                    
                $sportCoaches = \App\Models\AcademyCoach::where('academy_id', $academy->id)
                    ->where(function($q) use ($sportKey, $index) {
                        $q->where('discipline', 'like', '%"' . $sportKey . '"%')
                          ->orWhere('discipline', 'like', '%"' . $index . '"%');
                    })
                    ->count();
                    
                $sportScientists = \App\Models\AcademyScientist::where('academy_id', $academy->id)
                    ->where(function($q) use ($sportKey, $index) {
                        $q->where('discipline', 'like', '%"' . $sportKey . '"%')
                          ->orWhere('discipline', 'like', '%"' . $index . '"%');
                    })
                    ->count();
                
                $sportsData[] = [
                    'sport' => $sportName,
                    'athletes' => $sportAthletes,
                    'coaches' => $sportCoaches,
                    'scientists' => $sportScientists
                ];
            }
        }
        
        return view('academy.dashboard', compact('academy', 'athletesCount', 'coachesCount', 'scientistsCount', 'recentAthletes', 'sportsData', 'categoryData'));
    }

    public function profile()
    {
        $academy = Auth::guard('academy')->user();
        return view('academy.profile', compact('academy'));
    }

    public function viewAthlete($id)
    {
        $academy = Auth::guard('academy')->user();
        $athlete = \App\Models\AcademyAthlete::with(['state', 'transferredFromAcademy'])->where('academy_id', $academy->id)->findOrFail($id);
        return view('academy.athletes.view', compact('academy', 'athlete'));
    }

    public function viewCoach($id)
    {
        $academy = Auth::guard('academy')->user();
        $coach = \App\Models\AcademyCoach::where('academy_id', $academy->id)->findOrFail($id);
        return view('academy.coaches.view', compact('academy', 'coach'));
    }

    public function viewScientist($id)
    {
        $academy = Auth::guard('academy')->user();
        $scientist = \App\Models\AcademyScientist::where('academy_id', $academy->id)->findOrFail($id);
        return view('academy.sports-scientists.view', compact('academy', 'scientist'));
    }

    public function athletes(Request $request)
    {
        $academy = Auth::guard('academy')->user();
        $states = \App\Models\State::orderBy('name')->get();
        
        $query = \App\Models\AcademyAthlete::where('academy_id', $academy->id)->with(['state', 'transferredFromAcademy']);
        
        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('unique_id', 'like', '%' . $request->search . '%')
                  ->orWhere('mobile', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $academyAthletes = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('academy.athletes.index', compact('academy', 'states', 'academyAthletes'));
    }

    public function coaches(Request $request)
    {
        $academy = Auth::guard('academy')->user();
        $states = \App\Models\State::orderBy('name')->get();
        
        $query = \App\Models\AcademyCoach::where('academy_id', $academy->id)->with(['state', 'transferredFromAcademy']);
        
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('unique_id', 'like', '%' . $request->search . '%')
                  ->orWhere('mobile', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $academyCoaches = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('academy.coaches.index', compact('academy', 'states', 'academyCoaches'));
    }

    public function sportsScientists(Request $request)
    {
        $academy = Auth::guard('academy')->user();
        $states = \App\Models\State::orderBy('name')->get();
        
        $query = \App\Models\AcademyScientist::where('academy_id', $academy->id)->with(['state', 'transferredFromAcademy']);
        
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('unique_id', 'like', '%' . $request->search . '%')
                  ->orWhere('mobile', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $academyScientists = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('academy.sports-scientists.index', compact('academy', 'states', 'academyScientists'));
    }

    public function storeCoach(Request $request)
    {
        $request->validate([
            'unique_id' => 'required|string',
            'name' => 'required|string|max:255',
            'mobile' => ['required', 'string', new \App\Rules\UniqueMobile(null, 'academy_coaches')],
            'discipline' => 'required|array',
            'gender' => 'required|in:male,female,other',
            'state' => 'required|exists:states,id',
            'doj' => 'required|date',
            'period_upto' => 'required|date|after:doj',
            'academy_type' => 'required|in:residential,non-residential',
            'location_category' => 'required|in:urban,rural,others',
            'status' => 'required|in:active,inactive,suspended'
        ]);
        
        try {
            $academy = Auth::guard('academy')->user();
            
            \App\Models\AcademyCoach::create([
                'academy_id' => $academy->id,
                'unique_id' => $request->unique_id,
                'name' => $request->name,
                'discipline' => $request->discipline,
                'gender' => $request->gender,
                'mobile' => $request->mobile,
                'state_id' => $request->state,
                'doj' => $request->doj,
                'period_upto' => $request->period_upto,
                'academy_type' => $request->academy_type,
                'location_category' => $request->location_category,
                'status' => $request->status
            ]);

            return response()->json(['success' => true, 'message' => 'Coach added successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function editCoach($id)
    {
        $academy = Auth::guard('academy')->user();
        $coach = \App\Models\AcademyCoach::where('academy_id', $academy->id)->findOrFail($id);
        $states = \App\Models\State::orderBy('name')->get();
        
        return response()->json(['success' => true, 'coach' => $coach, 'states' => $states]);
    }

    public function updateCoach(Request $request, $id)
    {
        $request->validate([
            'unique_id' => 'required|string',
            'name' => 'required|string|max:255',
            'mobile' => ['required', 'string', new \App\Rules\UniqueMobile($id, 'academy_coaches')],
            'discipline' => 'required|array',
            'gender' => 'required|in:male,female,other',
            'state' => 'required|exists:states,id',
            'doj' => 'required|date',
            'period_upto' => 'required|date|after:doj',
            'academy_type' => 'required|in:residential,non-residential',
            'location_category' => 'required|in:urban,rural,others',
            'status' => 'required|in:active,inactive,suspended'
        ]);
        
        try {
            $academy = Auth::guard('academy')->user();
            $coach = \App\Models\AcademyCoach::where('academy_id', $academy->id)->findOrFail($id);
            
            $coach->update([
                'unique_id' => $request->unique_id,
                'name' => $request->name,
                'discipline' => $request->discipline,
                'gender' => $request->gender,
                'mobile' => $request->mobile,
                'state_id' => $request->state,
                'doj' => $request->doj,
                'period_upto' => $request->period_upto,
                'academy_type' => $request->academy_type,
                'location_category' => $request->location_category,
                'status' => $request->status
            ]);

            return response()->json(['success' => true, 'message' => 'Coach updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function deleteCoach($id)
    {
        try {
            $academy = Auth::guard('academy')->user();
            $coach = \App\Models\AcademyCoach::where('academy_id', $academy->id)->findOrFail($id);
            $coach->delete();

            return response()->json(['success' => true, 'message' => 'Coach deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function storeScientist(Request $request)
    {
        $request->validate([
            'unique_id' => 'required|string',
            'name' => 'required|string|max:255',
            'mobile' => ['required', 'string', new \App\Rules\UniqueMobile(null, 'academy_scientists')],
            'discipline' => 'required|array',
            'category' => 'required|string',
            'gender' => 'required|in:male,female,other',
            'state' => 'required|exists:states,id',
            'doj' => 'required|date',
            'period_upto' => 'required|date|after:doj',
            'academy_type' => 'required|in:residential,non-residential',
            'location_category' => 'required|in:urban,rural,others',
            'status' => 'required|in:active,inactive,suspended'
        ]);
        
        try {
            $academy = Auth::guard('academy')->user();
            
            \App\Models\AcademyScientist::create([
                'academy_id' => $academy->id,
                'unique_id' => $request->unique_id,
                'name' => $request->name,
                'discipline' => $request->discipline,
                'category' => $request->category,
                'gender' => $request->gender,
                'mobile' => $request->mobile,
                'state_id' => $request->state,
                'doj' => $request->doj,
                'period_upto' => $request->period_upto,
                'academy_type' => $request->academy_type,
                'location_category' => $request->location_category,
                'status' => $request->status
            ]);

            return response()->json(['success' => true, 'message' => 'Sports Scientist added successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function editScientist($id)
    {
        $academy = Auth::guard('academy')->user();
        $scientist = \App\Models\AcademyScientist::where('academy_id', $academy->id)->findOrFail($id);
        $states = \App\Models\State::orderBy('name')->get();
        
        return response()->json(['success' => true, 'scientist' => $scientist, 'states' => $states]);
    }

    public function updateScientist(Request $request, $id)
    {
        $request->validate([
            'unique_id' => 'required|string',
            'name' => 'required|string|max:255',
            'mobile' => ['required', 'string', new \App\Rules\UniqueMobile($id, 'academy_scientists')],
            'discipline' => 'required|array',
            'category' => 'required|string',
            'gender' => 'required|in:male,female,other',
            'state' => 'required|exists:states,id',
            'doj' => 'required|date',
            'period_upto' => 'required|date|after:doj',
            'academy_type' => 'required|in:residential,non-residential',
            'location_category' => 'required|in:urban,rural,others',
            'status' => 'required|in:active,inactive,suspended'
        ]);
        
        try {
            $academy = Auth::guard('academy')->user();
            $scientist = \App\Models\AcademyScientist::where('academy_id', $academy->id)->findOrFail($id);
            
            $scientist->update([
                'unique_id' => $request->unique_id,
                'name' => $request->name,
                'discipline' => $request->discipline,
                'category' => $request->category,
                'gender' => $request->gender,
                'mobile' => $request->mobile,
                'state_id' => $request->state,
                'doj' => $request->doj,
                'period_upto' => $request->period_upto,
                'academy_type' => $request->academy_type,
                'location_category' => $request->location_category,
                'status' => $request->status
            ]);

            return response()->json(['success' => true, 'message' => 'Sports Scientist updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function deleteScientist($id)
    {
        try {
            $academy = Auth::guard('academy')->user();
            $scientist = \App\Models\AcademyScientist::where('academy_id', $academy->id)->findOrFail($id);
            $scientist->delete();

            return response()->json(['success' => true, 'message' => 'Sports Scientist deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function storeAthlete(Request $request)
    {
        $request->validate([
            'unique_id' => 'required|string',
            'name' => 'required|string|max:255',
            'mobile' => ['required', 'string', new \App\Rules\UniqueMobile(null, 'academy_athletes')],
            'discipline' => 'required|array',
            'gender' => 'required|in:male,female,other',
            'state' => 'required|exists:states,id',
            'doj' => 'required|date',
            'period_upto' => 'required|date|after:doj',
            'academy_type' => 'required|in:residential,non-residential',
            'location_category' => 'required|in:urban,rural,others',
            'status' => 'required|in:active,inactive,suspended',
            'source' => 'required|in:mashal,open_trial',
            'mashal_id' => 'required_if:source,mashal|nullable|string'
        ]);
        
        try {
            $academy = Auth::guard('academy')->user();
            
            \App\Models\AcademyAthlete::create([
                'academy_id' => $academy->id,
                'unique_id' => $request->unique_id,
                'name' => $request->name,
                'discipline' => $request->discipline,
                'gender' => $request->gender,
                'mobile' => $request->mobile,
                'state_id' => $request->state,
                'doj' => $request->doj,
                'period_upto' => $request->period_upto,
                'academy_type' => $request->academy_type,
                'location_category' => $request->location_category,
                'status' => $request->status,
                'source' => $request->source ?? 'open_trial',
                'mashal_id' => $request->mashal_id
            ]);

            return response()->json(['success' => true, 'message' => 'Athlete added successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function editAthlete($id)
    {
        $academy = Auth::guard('academy')->user();
        $athlete = \App\Models\AcademyAthlete::where('academy_id', $academy->id)->findOrFail($id);
        $states = \App\Models\State::orderBy('name')->get();
        
        return response()->json([
            'success' => true,
            'athlete' => $athlete,
            'states' => $states
        ]);
    }

    public function updateAthlete(Request $request, $id)
    {
        $request->validate([
            'unique_id' => 'required|string',
            'name' => 'required|string|max:255',
            'mobile' => ['required', 'string', new \App\Rules\UniqueMobile($id, 'academy_athletes')],
            'discipline' => 'required|array',
            'gender' => 'required|in:male,female,other',
            'state' => 'required|exists:states,id',
            'doj' => 'required|date',
            'period_upto' => 'required|date|after:doj',
            'academy_type' => 'required|in:residential,non-residential',
            'location_category' => 'required|in:urban,rural,others',
            'status' => 'required|in:active,inactive,suspended',
            'source' => 'required|in:mashal,open_trial',
            'mashal_id' => 'required_if:source,mashal|nullable|string'
        ]);
        
        try {
            $academy = Auth::guard('academy')->user();
            $athlete = \App\Models\AcademyAthlete::where('academy_id', $academy->id)->findOrFail($id);
            
            $athlete->update([
                'unique_id' => $request->unique_id,
                'name' => $request->name,
                'discipline' => $request->discipline,
                'gender' => $request->gender,
                'mobile' => $request->mobile,
                'state_id' => $request->state,
                'doj' => $request->doj,
                'period_upto' => $request->period_upto,
                'academy_type' => $request->academy_type,
                'location_category' => $request->location_category,
                'status' => $request->status,
                'source' => $request->source ?? 'open_trial',
                'mashal_id' => $request->mashal_id
            ]);

            return response()->json(['success' => true, 'message' => 'Athlete updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function deleteAthlete($id)
    {
        try {
            $academy = Auth::guard('academy')->user();
            $athlete = \App\Models\AcademyAthlete::where('academy_id', $academy->id)->findOrFail($id);
            $athlete->delete();

            return response()->json(['success' => true, 'message' => 'Athlete deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function transferAthlete(Request $request, $id)
    {
        try {
            $academy = Auth::guard('academy')->user();
            $athlete = \App\Models\AcademyAthlete::where('academy_id', $academy->id)->findOrFail($id);
            
            $athlete->transferred_from_academy_id = $academy->id;
            $athlete->academy_id = $request->to_academy_id;
            $athlete->transferred_at = now();
            $athlete->save();

            return response()->json(['success' => true, 'message' => 'Athlete transferred successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function transferCoach(Request $request, $id)
    {
        try {
            $academy = Auth::guard('academy')->user();
            $coach = \App\Models\AcademyCoach::where('academy_id', $academy->id)->findOrFail($id);
            
            $coach->transferred_from_academy_id = $academy->id;
            $coach->academy_id = $request->to_academy_id;
            $coach->transferred_at = now();
            $coach->save();

            return response()->json(['success' => true, 'message' => 'Coach transferred successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function transferScientist(Request $request, $id)
    {
        try {
            $academy = Auth::guard('academy')->user();
            $scientist = \App\Models\AcademyScientist::where('academy_id', $academy->id)->findOrFail($id);
            
            $scientist->transferred_from_academy_id = $academy->id;
            $scientist->academy_id = $request->to_academy_id;
            $scientist->transferred_at = now();
            $scientist->save();

            return response()->json(['success' => true, 'message' => 'Scientist transferred successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function transferHistory()
    {
        $academy = Auth::guard('academy')->user();
        
        $transferredAthletes = \App\Models\AcademyAthlete::where('transferred_from_academy_id', $academy->id)
            ->with(['academy', 'state'])
            ->orderBy('transferred_at', 'desc')
            ->get();
        
        $transferredCoaches = \App\Models\AcademyCoach::where('transferred_from_academy_id', $academy->id)
            ->with(['academy', 'state'])
            ->orderBy('transferred_at', 'desc')
            ->get();
        
        $transferredScientists = \App\Models\AcademyScientist::where('transferred_from_academy_id', $academy->id)
            ->with(['academy', 'state'])
            ->orderBy('transferred_at', 'desc')
            ->get();
        
        return view('academy.transfer-history', compact('academy', 'transferredAthletes', 'transferredCoaches', 'transferredScientists'));
    }
}