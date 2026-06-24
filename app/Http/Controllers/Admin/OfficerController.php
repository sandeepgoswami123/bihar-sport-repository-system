<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Officer;
use App\Models\StateAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\OfficerCredentials;

class OfficerController extends Controller
{
    public function index()
    {
        $officers = Officer::with('federationAdmin')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.officers.index', compact('officers'));
    }

    public function create()
    {
        $federationAdmins = StateAdmin::where('status', 'active')
            ->whereNotNull('sports_mapping')
            ->get(['id', 'name', 'sports_mapping']);
            
        return view('admin.officers.create', compact('federationAdmins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'federation_admin_id' => 'required|exists:state_admins,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'sports' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'required|email|unique:officers,email',
            'designation' => 'required|string|max:255',
            'password' => 'required|min:8|confirmed',
            'status' => 'required|in:active,inactive,suspended'
        ]);

        $data = $request->only(['federation_admin_id', 'name', 'phone', 'sports', 'email', 'designation', 'password', 'status']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('uploads/officers', 'public');
        }

        Officer::create($data);

        // Send login credentials email
        try {
            Mail::to($data['email'])->send(new OfficerCredentials(Officer::where('email', $data['email'])->first(), $request->password));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send Officer credentials email', [
                'officer_email' => $data['email'],
                'error' => $e->getMessage()
            ]);
        }

        return redirect()->route('admin.officers.index')->with('success', 'Officer created successfully and login credentials sent via email');
    }

    public function show($id)
    {
        $officer = Officer::findOrFail($id);
        return view('admin.officers.show', compact('officer'));
    }

    public function edit($id)
    {
        $officer = Officer::findOrFail($id);
        $federationAdmins = StateAdmin::where('status', 'active')
            ->whereNotNull('sports_mapping')
            ->get(['id', 'name', 'sports_mapping']);
            
        return view('admin.officers.edit', compact('officer', 'federationAdmins'));
    }

    public function update(Request $request, $id)
    {
        $officer = Officer::findOrFail($id);

        $request->validate([
            'federation_admin_id' => 'required|exists:state_admins,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'sports' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'required|email|unique:officers,email,' . $id,
            'designation' => 'required|string|max:255',
            'password' => 'nullable|min:8|confirmed',
            'status' => 'required|in:active,inactive,suspended'
        ]);

        $data = $request->only(['federation_admin_id', 'name', 'phone', 'sports', 'email', 'designation', 'status']);

        if ($request->hasFile('photo')) {
            if ($officer->photo && Storage::disk('public')->exists($officer->photo)) {
                Storage::disk('public')->delete($officer->photo);
            }
            $data['photo'] = $request->file('photo')->store('uploads/officers', 'public');
        }

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $officer->update($data);

        return redirect()->route('admin.officers.index')->with('success', 'Officer updated successfully.');
    }

    public function destroy($id)
    {
        $officer = Officer::findOrFail($id);

        if ($officer->photo && Storage::disk('public')->exists($officer->photo)) {
            Storage::disk('public')->delete($officer->photo);
        }

        $officer->delete();

        return response()->json(['success' => true, 'message' => 'Officer deleted successfully.']);
    }

    public function getFederationSports($federationAdminId)
    {
        $federationAdmin = StateAdmin::findOrFail($federationAdminId);
        $sports = $federationAdmin->sports_mapping ?? [];
        
        return response()->json([
            'success' => true,
            'sports' => $sports,
            'federation_name' => $federationAdmin->name
        ]);
    }
}
