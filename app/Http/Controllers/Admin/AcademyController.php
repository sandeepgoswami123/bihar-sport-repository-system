<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Academy;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\AcademyCredentials;

class AcademyController extends Controller
{
    public function create()
    {
        $states = State::orderBy('name')->get();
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

        return view('admin.eklavya.academy.create', compact('states', 'sportsList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:20', new \App\Rules\UniqueMobile(null, 'academies')],
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'state_id' => 'required|exists:states,id',
            'district' => 'required|string|max:255',
            'sports_list' => 'required|array|min:1',
            'sports_list.*' => 'string',
            'email' => ['required', 'email', new \App\Rules\UniqueEmail(null, 'academies')],
            'password' => 'required|min:8|confirmed'
        ]);

        $data = $request->only(['name', 'phone', 'state_id', 'district', 'sports_list', 'email', 'password']);
        
        // Generate unique ID
        $lastAcademy = Academy::orderBy('id', 'desc')->first();
        $nextId = $lastAcademy ? ($lastAcademy->id + 1) : 1;
        $data['unique_id'] = 'ACA' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('uploads/academies/logos', 'public');
            $data['logo'] = $logoPath;
        }

        $academy = Academy::create($data);

        // Send login credentials email
        try {
            Mail::to($academy->email)->send(new AcademyCredentials($academy, $request->password));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send Academy credentials email', [
                'academy_email' => $academy->email,
                'error' => $e->getMessage()
            ]);
        }

        return redirect()->route('admin.eklavya.academy.view')->with('success', 'Academy created successfully and login credentials sent via email');
    }

    public function index(Request $request)
    {
        try {
            $query = Academy::with('state')
                ->withCount(['athletes', 'coaches', 'scientists']);
            
            // Add search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('unique_id', 'LIKE', "%{$search}%")
                      ->orWhere('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            }
            
            $academies = $query->orderBy('created_at', 'desc')
                ->paginate(15)
                ->appends($request->query());
            
            return view('admin.eklavya.academy.index', compact('academies'));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Academy index error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'Unable to load academies.');
        }
    }

    public function getDistricts(Request $request)
    {
        $stateId = $request->state_id;
        
        // Get state code to determine districts
        $state = State::find($stateId);
        if (!$state) {
            return response()->json([]);
        }
        
        $districts = [];
        
        // Bihar districts
        if ($state->code === 'bihar') {
            $districts = [
                'Araria', 'Arwal', 'Aurangabad', 'Banka', 'Begusarai', 'Bhagalpur', 'Bhojpur', 'Buxar', 
                'Darbhanga', 'East Champaran', 'Gaya', 'Gopalganj', 'Jamui', 'Jehanabad', 'Kaimur', 
                'Katihar', 'Khagaria', 'Kishanganj', 'Lakhisarai', 'Madhepura', 'Madhubani', 'Munger', 
                'Muzaffarpur', 'Nalanda', 'Nawada', 'Patna', 'Purnia', 'Rohtas', 'Saharsa', 'Samastipur', 
                'Saran', 'Sheikhpura', 'Sheohar', 'Sitamarhi', 'Siwan', 'Supaul', 'Vaishali', 'West Champaran'
            ];
        }
        // Add more states as needed
        elseif ($state->code === 'uttar-pradesh') {
            $districts = [
                'Agra', 'Aligarh', 'Allahabad', 'Ambedkar Nagar', 'Amethi', 'Amroha', 'Auraiya', 'Azamgarh',
                'Baghpat', 'Bahraich', 'Ballia', 'Balrampur', 'Banda', 'Barabanki', 'Bareilly', 'Basti',
                'Bhadohi', 'Bijnor', 'Budaun', 'Bulandshahr', 'Chandauli', 'Chitrakoot', 'Deoria', 'Etah',
                'Etawah', 'Faizabad', 'Farrukhabad', 'Fatehpur', 'Firozabad', 'Gautam Buddha Nagar', 'Ghaziabad',
                'Ghazipur', 'Gonda', 'Gorakhpur', 'Hamirpur', 'Hapur', 'Hardoi', 'Hathras', 'Jalaun',
                'Jaunpur', 'Jhansi', 'Kannauj', 'Kanpur Dehat', 'Kanpur Nagar', 'Kasganj', 'Kaushambi',
                'Kheri', 'Kushinagar', 'Lalitpur', 'Lucknow', 'Maharajganj', 'Mahoba', 'Mainpuri', 'Mathura',
                'Mau', 'Meerut', 'Mirzapur', 'Moradabad', 'Muzaffarnagar', 'Pilibhit', 'Pratapgarh', 'Raebareli',
                'Rampur', 'Saharanpur', 'Sambhal', 'Sant Kabir Nagar', 'Shahjahanpur', 'Shamli', 'Shravasti',
                'Siddharthnagar', 'Sitapur', 'Sonbhadra', 'Sultanpur', 'Unnao', 'Varanasi'
            ];
        }
        // Default: return empty array for other states
        else {
            $districts = ['District 1', 'District 2', 'District 3']; // Placeholder
        }

        return response()->json($districts);
    }

    public function edit($id)
    {
        $academy = Academy::findOrFail($id);
        $states = State::orderBy('name')->get();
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

        return view('admin.eklavya.academy.edit', compact('academy', 'states', 'sportsList'));
    }

    public function update(Request $request, $id)
    {
        $academy = Academy::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:20', new \App\Rules\UniqueMobile($id, 'academies')],
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'state_id' => 'required|exists:states,id',
            'district' => 'required|string|max:255',
            'sports_list' => 'required|array|min:1',
            'sports_list.*' => 'string',
            'email' => ['required', 'email', new \App\Rules\UniqueEmail($id, 'academies')],
            'password' => 'nullable|min:8|confirmed'
        ]);

        $data = $request->only(['name', 'phone', 'state_id', 'district', 'sports_list', 'email']);

        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($academy->logo && Storage::disk('public')->exists($academy->logo)) {
                Storage::disk('public')->delete($academy->logo);
            }
            $logoPath = $request->file('logo')->store('uploads/academies/logos', 'public');
            $data['logo'] = $logoPath;
        }

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $academy->update($data);

        return redirect()->route('admin.eklavya.academy.view')->with('success', 'Academy updated successfully.');
    }

    public function destroy($id)
    {
        $academy = Academy::findOrFail($id);

        // Delete logo if exists
        if ($academy->logo && Storage::disk('public')->exists($academy->logo)) {
            Storage::disk('public')->delete($academy->logo);
        }

        $academy->delete();

        return redirect()->route('admin.eklavya.academy.view')->with('success', 'Academy deleted successfully.');
    }
}