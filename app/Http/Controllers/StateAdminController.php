<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Models\StateAdmin;
use App\Models\SuperAdmin;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\StateAdminCredentials;

class StateAdminController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255|regex:/^[\w\s@._-]+$/u',
            'status' => 'nullable|in:active,inactive,suspended',
            'role' => 'nullable|exists:roles,id',
            'state' => 'nullable|string',
            'per_page' => 'nullable|integer|min:1|max:100000'
        ]);
        
        $query = StateAdmin::select(['id', 'name', 'email', 'phone', 'state_id', 'status', 'is_suspended', 'role_id', 'unique_id', 'created_at', 'state_logo'])
            ->where('email', '!=', 'superadmin@bsr.in');

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = trim($request->input('search'));
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('email', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'suspended') {
                $query->where('is_suspended', true);
            } else {
                $query->where('status', $request->status)->where('is_suspended', false);
            }
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role_id', $request->role);
        }

        // Filter by state
        if ($request->filled('state')) {
            $query->where('state_id', $request->state);
        }
        
        $perPage = $request->input('per_page', 15);
        $stateAdmins = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
        
        // Get filter options
        $roles = Role::all();
        $statuses = ['active', 'inactive', 'suspended'];
        $states = \App\Models\Federation::orderBy('name')->pluck('name', 'id')->toArray();
        
        return view('admin.state-admins.index', compact('stateAdmins', 'roles', 'statuses', 'states'));
    }

    public function create()
    {
        $allStates = [
            'andhra-pradesh' => 'Andhra Pradesh',
            'arunachal-pradesh' => 'Arunachal Pradesh',
            'assam' => 'Assam',
            'bihar' => 'Bihar',
            'chhattisgarh' => 'Chhattisgarh',
            'goa' => 'Goa',
            'gujarat' => 'Gujarat',
            'haryana' => 'Haryana',
            'himachal-pradesh' => 'Himachal Pradesh',
            'jharkhand' => 'Jharkhand',
            'karnataka' => 'Karnataka',
            'kerala' => 'Kerala',
            'madhya-pradesh' => 'Madhya Pradesh',
            'maharashtra' => 'Maharashtra',
            'manipur' => 'Manipur',
            'meghalaya' => 'Meghalaya',
            'mizoram' => 'Mizoram',
            'nagaland' => 'Nagaland',
            'odisha' => 'Odisha',
            'punjab' => 'Punjab',
            'rajasthan' => 'Rajasthan',
            'sikkim' => 'Sikkim',
            'tamil-nadu' => 'Tamil Nadu',
            'telangana' => 'Telangana',
            'tripura' => 'Tripura',
            'uttar-pradesh' => 'Uttar Pradesh',
            'uttarakhand' => 'Uttarakhand',
            'west-bengal' => 'West Bengal',
            'delhi' => 'Delhi',
            'jammu-kashmir' => 'Jammu & Kashmir',
            'ladakh' => 'Ladakh',
            'chandigarh' => 'Chandigarh',
            'dadra-nagar-haveli' => 'Dadra & Nagar Haveli',
            'daman-diu' => 'Daman & Diu',
            'lakshadweep' => 'Lakshadweep',
            'puducherry' => 'Puducherry',
            'andaman-nicobar' => 'Andaman & Nicobar Islands'
        ];
        
        // Get states that already have Federation Admins
        $assignedStates = StateAdmin::pluck('state_id')->toArray();
        
        $states = $allStates;
        
        $roles = Role::all();
        $permissions = \App\Models\Permission::orderBy('module')->orderBy('name')->get()->groupBy('module');
        $federations = \App\Models\Federation::orderBy('name')->get();
        
        // Get existing federation admins with their federation info
        $existingFederationAdmins = StateAdmin::with('federation')
            ->whereNotNull('federation_id')
            ->get()
            ->keyBy('federation_id');
        
        return view('admin.state-admins.create', compact('states', 'roles', 'assignedStates', 'permissions', 'federations', 'existingFederationAdmins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'federation_id' => 'required|exists:federations,id',
            'state' => 'nullable|string',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:state_admins',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,suspended',
            'role_id' => 'nullable|exists:roles,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'state_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documents.*' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'document_types.*' => 'nullable|string'
        ]);
        
        // Global validation check
        $validationErrors = \App\Services\GlobalValidationService::validateContacts(
            $request->only(['email', 'phone']), 
            'state_admins'
        );
        
        if (!empty($validationErrors)) {
            return back()->withErrors($validationErrors)->withInput();
        }
        
        // Validate that either role or permissions are provided
        if (!$request->role_id && (!$request->permissions || count($request->permissions) === 0)) {
            return back()->withErrors(['permissions' => 'Either select a predefined role or choose individual permissions.'])->withInput();
        }
        
        // Check if state already has a Federation Admin
        if (StateAdmin::where('state_id', '=', $request->state)->exists()) {
            return back()->withErrors(['state' => 'This state already has a Federation Admin assigned.'])->withInput();
        }

        // Use the provided name with proper title case formatting
        $formattedName = ucwords(strtolower(trim($request->name)));

        // Get current super admin ID
        $superAdminId = \App\Services\AuthService::isSuperAdmin() ? \App\Services\AuthService::id() : null;
        
        // Handle role vs individual permissions logic
        $roleId = null;
        $customPermissions = null;
        
        if ($request->role_id) {
            // Using predefined role - clear individual permissions
            $roleId = $request->role_id;
            $customPermissions = null;
        } elseif ($request->permissions && count($request->permissions) > 0) {
            // Using individual permissions - clear role
            $roleId = null;
            $customPermissions = $request->permissions;
        } else {
            // Neither role nor permissions provided - assign default role
            $defaultRole = Role::where('name', '=', 'state_admin_limited')->first();
            $roleId = $defaultRole ? $defaultRole->id : null;
            $customPermissions = null;
        }
        
        $federation = \App\Models\Federation::find($request->federation_id);
        $sportsMapping = $federation ? self::mapFederationToSports($federation->name) : null;
        
        $data = [
            'super_admin_id' => $superAdminId,
            'name' => $formattedName,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'state_id' => $request->state ?: $request->federation_id,
            'federation_id' => $request->federation_id,
            'phone' => $request->phone,
            'status' => $request->status,
            'role_id' => $roleId,
            'email_verified_at' => now(),
            'unique_id' => 'STA' . str_pad((StateAdmin::count() + 1), 6, '0', STR_PAD_LEFT),
            'permissions' => $customPermissions,
            'sports_mapping' => $sportsMapping
        ];

        // Handle state logo upload
        if ($request->hasFile('state_logo')) {
            $logoPath = $request->file('state_logo')->store('uploads/state-admins/logos', 'public');
            $data['state_logo'] = $logoPath;
        }

        $stateAdmin = StateAdmin::create($data);

        // Log state admin creation - log to both Super Admin logs and Federation Admin logs
        \App\Services\ActivityLogService::logSuperAdmin(
            \App\Services\AuthService::id(),
            \App\Services\AuthService::user()->name,
            'create',
            'state_admin',
            $stateAdmin->id,
            "Created Federation Admin: {$stateAdmin->name} for " . self::getStateName($stateAdmin->state_id)
        );
        
        // Also log to Federation Admin logs
        \App\Models\StateAdminLog::create([
            'user_id' => $stateAdmin->id,
            'action' => 'create',
            'target_entity' => 'state_admin',
            'target_id' => $stateAdmin->id,
            'entity_type' => 'state_admin',
            'entity_id' => $stateAdmin->id,
            'entity_name' => $stateAdmin->name,
            'description' => "Federation Admin created by Super Admin: {$stateAdmin->name} for " . self::getStateName($stateAdmin->state_id),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);

        // Handle documents upload
        if ($request->hasFile('documents')) {
            $documentTypes = $request->input('document_types', []);
            foreach ($request->file('documents') as $index => $file) {
                $documentType = $documentTypes[$index] ?? 'other';
                $path = $file->store('uploads/state-admins/documents', 'public');
                
                \App\Models\StateAdminDocument::create([
                    'state_admin_id' => $stateAdmin->id,
                    'document_type' => $documentType,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType()
                ]);
            }
        }

        // Send login credentials email
        try {
            Mail::to($stateAdmin->email)->send(new StateAdminCredentials($stateAdmin, $request->password));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send Federation Admin credentials email', [
                'state_admin_email' => $stateAdmin->email,
                'error' => $e->getMessage()
            ]);
        }

        return redirect()->route('admin.federation-admins.index')->with('success', 'Federation Admin created successfully and login credentials sent via email');
    }

    private static function mapFederationToSports($federationName)
    {
        $mapping = [
            'All India Chess Federation' => ['chess'],
            'All India Football Federation' => ['football'],
            'All India Tennis Association' => ['tennis'],
            'Amateur Baseball Federation of India' => ['baseball'],
            'Amateur Kabaddi Federation of India' => ['kabaddi'],
            'Athletic Federation of India' => ['athletics'],
            'Badminton Association of India' => ['badminton'],
            'Basketball Federation of India' => ['basketball'],
            'Boxing Federation of India' => ['boxing'],
            'Cycling Federation of India' => ['cycling'],
            'Handball Federation of India' => ['handball'],
            'Hockey India' => ['hockey'],
            'Judo Federation of India' => ['judo'],
            'Karate Association of India' => ['karate'],
            'Kho-Kho Federation of India' => ['kho-kho'],
            'Swimming Federation of India' => ['swimming'],
            'Table Tennis Federation of India' => ['table-tennis'],
            'Volleyball Federation of India' => ['volleyball'],
            'Wrestling Federation of India' => ['wrestling'],
        ];
        
        return $mapping[$federationName] ?? null;
    }
    
    private static function getStateName($stateKey)
    {
        $states = [
            'andhra-pradesh' => 'Andhra Pradesh',
            'arunachal-pradesh' => 'Arunachal Pradesh',
            'assam' => 'Assam',
            'bihar' => 'Bihar',
            'chhattisgarh' => 'Chhattisgarh',
            'goa' => 'Goa',
            'gujarat' => 'Gujarat',
            'haryana' => 'Haryana',
            'himachal-pradesh' => 'Himachal Pradesh',
            'jharkhand' => 'Jharkhand',
            'karnataka' => 'Karnataka',
            'kerala' => 'Kerala',
            'madhya-pradesh' => 'Madhya Pradesh',
            'maharashtra' => 'Maharashtra',
            'manipur' => 'Manipur',
            'meghalaya' => 'Meghalaya',
            'mizoram' => 'Mizoram',
            'nagaland' => 'Nagaland',
            'odisha' => 'Odisha',
            'punjab' => 'Punjab',
            'rajasthan' => 'Rajasthan',
            'sikkim' => 'Sikkim',
            'tamil-nadu' => 'Tamil Nadu',
            'telangana' => 'Telangana',
            'tripura' => 'Tripura',
            'uttar-pradesh' => 'Uttar Pradesh',
            'uttarakhand' => 'Uttarakhand',
            'west-bengal' => 'West Bengal',
            'delhi' => 'Delhi',
            'jammu-kashmir' => 'Jammu & Kashmir',
            'ladakh' => 'Ladakh',
            'chandigarh' => 'Chandigarh',
            'dadra-nagar-haveli' => 'Dadra & Nagar Haveli',
            'daman-diu' => 'Daman & Diu',
            'lakshadweep' => 'Lakshadweep',
            'puducherry' => 'Puducherry',
            'andaman-nicobar' => 'Andaman & Nicobar Islands'
        ];
        
        return $states[$stateKey] ?? $stateKey;
    }

    public function edit($id)
    {
        $stateAdmin = StateAdmin::with('stateAdminDocuments')->findOrFail($id);

        $states = [
            'andhra-pradesh' => 'Andhra Pradesh',
            'arunachal-pradesh' => 'Arunachal Pradesh',
            'assam' => 'Assam',
            'bihar' => 'Bihar',
            'chhattisgarh' => 'Chhattisgarh',
            'goa' => 'Goa',
            'gujarat' => 'Gujarat',
            'haryana' => 'Haryana',
            'himachal-pradesh' => 'Himachal Pradesh',
            'jharkhand' => 'Jharkhand',
            'karnataka' => 'Karnataka',
            'kerala' => 'Kerala',
            'madhya-pradesh' => 'Madhya Pradesh',
            'maharashtra' => 'Maharashtra',
            'manipur' => 'Manipur',
            'meghalaya' => 'Meghalaya',
            'mizoram' => 'Mizoram',
            'nagaland' => 'Nagaland',
            'odisha' => 'Odisha',
            'punjab' => 'Punjab',
            'rajasthan' => 'Rajasthan',
            'sikkim' => 'Sikkim',
            'tamil-nadu' => 'Tamil Nadu',
            'telangana' => 'Telangana',
            'tripura' => 'Tripura',
            'uttar-pradesh' => 'Uttar Pradesh',
            'uttarakhand' => 'Uttarakhand',
            'west-bengal' => 'West Bengal',
            'delhi' => 'Delhi',
            'jammu-kashmir' => 'Jammu & Kashmir',
            'ladakh' => 'Ladakh',
            'chandigarh' => 'Chandigarh',
            'dadra-nagar-haveli' => 'Dadra & Nagar Haveli',
            'daman-diu' => 'Daman & Diu',
            'lakshadweep' => 'Lakshadweep',
            'puducherry' => 'Puducherry',
            'andaman-nicobar' => 'Andaman & Nicobar Islands'
        ];
        
        // Get states that already have Federation Admins (excluding current admin)
        $assignedStates = StateAdmin::where('id', '!=', $stateAdmin->id)
            ->pluck('state_id')->toArray();
        
        $roles = Role::all();
        $permissions = \App\Models\Permission::orderBy('module')->orderBy('name')->get()->groupBy('module');
        $federations = \App\Models\Federation::orderBy('name')->get();
        // Get current permissions for display
        $adminPermissions = $stateAdmin->getPermissionIds();
        
        // Determine if using individual permissions (no role_id but has permissions)
        $usingIndividualPermissions = !$stateAdmin->role_id && !empty($stateAdmin->permissions);
        
        // Get existing federation admins with their federation info (excluding current admin)
        $existingFederationAdmins = StateAdmin::with('federation')
            ->whereNotNull('federation_id')
            ->where('id', '!=', $stateAdmin->id)
            ->get()
            ->keyBy('federation_id');
        
        return view('admin.state-admins.edit', compact('stateAdmin', 'states', 'assignedStates', 'roles', 'permissions', 'adminPermissions', 'usingIndividualPermissions', 'federations', 'existingFederationAdmins'));
    }

    public function update(Request $request, $id)
    {
        $stateAdmin = StateAdmin::findOrFail($id);
        
        $request->validate([
            'federation_id' => 'required|exists:federations,id',
            'state' => 'nullable|string',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:state_admins,email,' . $stateAdmin->id,
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,suspended',
            'role_id' => 'nullable|exists:roles,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'password' => 'nullable|min:8|confirmed',
            'state_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documents.*' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120'
        ]);
        
        // Global validation check for changed fields only
        $fieldsToValidate = [];
        if ($request->filled('email') && $request->email !== $stateAdmin->email) {
            $fieldsToValidate['email'] = $request->email;
        }
        if ($request->filled('phone') && $request->phone !== $stateAdmin->phone) {
            $fieldsToValidate['phone'] = $request->phone;
        }
        
        if (!empty($fieldsToValidate)) {
            $validationErrors = \App\Services\GlobalValidationService::validateContacts(
                $fieldsToValidate, 
                'state_admins', 
                $stateAdmin->id
            );
            
            if (!empty($validationErrors)) {
                return back()->withErrors($validationErrors)->withInput();
            }
        }
        
        // Validate that either role or permissions are provided
        if (!$request->role_id && (!$request->permissions || count($request->permissions) === 0)) {
            return back()->withErrors(['permissions' => 'Either select a predefined role or choose individual permissions.'])->withInput();
        }

        // Handle role vs individual permissions logic
        $roleId = null;
        $customPermissions = null;
        
        if ($request->role_id) {
            // Using predefined role - clear individual permissions
            $roleId = $request->role_id;
            $customPermissions = null;
        } elseif ($request->permissions && count($request->permissions) > 0) {
            // Using individual permissions - clear role
            $roleId = null;
            $customPermissions = $request->permissions;
        } else {
            // Keep existing settings if neither provided
            $roleId = $stateAdmin->role_id;
            $customPermissions = $stateAdmin->permissions;
        }
        
        $federation = \App\Models\Federation::find($request->federation_id);
        $sportsMapping = $federation ? self::mapFederationToSports($federation->name) : null;
        
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'state_id' => $request->state ?: $request->federation_id,
            'federation_id' => $request->federation_id,
            'status' => $request->status,
            'role_id' => $roleId,
            'permissions' => $customPermissions,
            'sports_mapping' => $sportsMapping
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle state logo upload
        if ($request->hasFile('state_logo')) {
            // Delete old logo if exists
            if ($stateAdmin->state_logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($stateAdmin->state_logo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($stateAdmin->state_logo);
            }
            
            $logoPath = $request->file('state_logo')->store('uploads/state-admins/logos', 'public');
            $data['state_logo'] = $logoPath;
        }

        // Handle documents upload
        if ($request->hasFile('documents')) {
            $documentTypes = $request->input('document_types', []);
            foreach ($request->file('documents') as $index => $file) {
                $documentType = $documentTypes[$index] ?? 'other';
                $path = $file->store('uploads/state-admins/documents', 'public');
                
                \App\Models\StateAdminDocument::create([
                    'state_admin_id' => $stateAdmin->id,
                    'document_type' => $documentType,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType()
                ]);
            }
        }

        $stateAdmin->update($data);
        
        // Clear permission cache
        if (function_exists('app') && app()->bound('cache')) {
            app('cache')->forget('spatie.permission.cache');
        }
        
        // Skip logging for better performance

        return redirect()->route('admin.federation-admins.index')
            ->with('success', 'Federation Admin updated successfully.');
    }
    
    public function destroy($id)
    {
        $stateAdmin = StateAdmin::findOrFail($id);
        
        // Log state admin deletion - log to both Super Admin logs and Federation Admin logs
        \App\Services\ActivityLogService::logSuperAdmin(
            \App\Services\AuthService::id(),
            \App\Services\AuthService::user()->name,
            'delete',
            'state_admin',
            $stateAdmin->id,
            "Deleted Federation Admin: {$stateAdmin->name} from " . self::getStateName($stateAdmin->state_id)
        );
        
        // Also log to Federation Admin logs before deletion
        \App\Models\StateAdminLog::create([
            'user_id' => $stateAdmin->id,
            'action' => 'delete',
            'target_entity' => 'state_admin',
            'target_id' => $stateAdmin->id,
            'entity_type' => 'state_admin',
            'entity_id' => $stateAdmin->id,
            'entity_name' => $stateAdmin->name,
            'description' => "Federation Admin deleted by Super Admin: {$stateAdmin->name} from " . self::getStateName($stateAdmin->state_id),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        // Model deletion will automatically trigger file cleanup via boot() method
        $stateAdmin->delete();
        
        return redirect()->route('admin.federation-admins.index')
            ->with('success', 'Federation Admin deleted successfully');
    }
    
    // API endpoint for real-time role updates
    public function updateRole(Request $request, $id)
    {
        $stateAdmin = StateAdmin::findOrFail($id);
        
        $request->validate([
            'role_id' => 'required|exists:roles,id'
        ]);
        
        $oldRole = $stateAdmin->role ? $stateAdmin->role->name : 'none';
        
        // Update role and clear JSON permissions
        $stateAdmin->update([
            'role_id' => $request->role_id,
            'permissions' => null
        ]);
        
        // Refresh the model to get updated role
        $stateAdmin->refresh();
        $stateAdmin->load('role.permissions');
        
        $newRole = $stateAdmin->role->name;
        
        \Illuminate\Support\Facades\Log::info('Federation Admin role updated via API', [
            'super_admin' => \App\Services\AuthService::user()->email,
            'state_admin' => $stateAdmin->email,
            'old_role' => $oldRole,
            'new_role' => $newRole,
            'permissions' => $stateAdmin->role->permissions->pluck('name')->toArray()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => "Role updated to {$newRole} successfully",
            'role' => [
                'id' => $stateAdmin->role->id,
                'name' => $stateAdmin->role->name,
                'display_name' => $stateAdmin->role->display_name,
                'permissions' => $stateAdmin->role->permissions->pluck('name')
            ]
        ]);
    }
    
    public function toggleStatus(Request $request, $id)
    {
        $stateAdmin = StateAdmin::findOrFail($id);
        
        $request->validate(['reason' => 'required|string|max:500']);

        $currentStatus = $stateAdmin->status;
        $newStatus = $currentStatus === 'active' ? 'inactive' : 'active';
        $action = $newStatus === 'active' ? 'enabled' : 'disabled';

        $stateAdmin->update(['status' => $newStatus]);
        
        // Minimal logging for system tracking
        try {
            \App\Services\ActivityLogService::logSuperAdmin(
                \App\Services\AuthService::id(),
                \App\Services\AuthService::user()->name,
                $action,
                'state_admin',
                $stateAdmin->id,
                "Federation Admin {$action}: {$stateAdmin->name}",
                null,
                null,
                $request->input('reason')
            );
            
            // Also log to StateAdminLog
            \App\Models\StateAdminLog::create([
                'user_id' => $stateAdmin->id,
                'action' => $action,
                'target_entity' => 'state_admin',
                'target_id' => $stateAdmin->id,
                'description' => "Federation Admin {$action}: {$stateAdmin->name}",
                'reason' => $request->input('reason'),
                'admin_type' => 'super_admin',
                'admin_id' => \App\Services\AuthService::id(),
                'admin_name' => \App\Services\AuthService::user()->name,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {}

        return response()->json([
            'success' => true,
            'status' => $newStatus,
            'message' => "Federation Admin has been {$action} successfully.",
            'badge' => $stateAdmin->status_badge
        ]);
    }
    
    public function suspendStateAdmin(Request $request, $id)
    {
        $stateAdmin = StateAdmin::findOrFail($id);
        
        $request->validate(['reason' => 'required|string|max:500']);

        if ($stateAdmin->is_suspended) {
            return response()->json(['success' => false, 'message' => 'Already suspended.']);
        }

        $stateAdmin->update(['is_suspended' => true]);

        // Minimal logging for system tracking
        try {
            \App\Services\ActivityLogService::logSuperAdmin(
                \App\Services\AuthService::id(),
                \App\Services\AuthService::user()->name,
                'suspend',
                'state_admin',
                $stateAdmin->id,
                "Federation Admin suspended: {$stateAdmin->name}",
                null,
                null,
                $request->input('reason')
            );
            
            // Also log to StateAdminLog
            \App\Models\StateAdminLog::create([
                'user_id' => $stateAdmin->id,
                'action' => 'suspend',
                'target_entity' => 'state_admin',
                'target_id' => $stateAdmin->id,
                'description' => "Federation Admin suspended: {$stateAdmin->name}",
                'reason' => $request->input('reason'),
                'admin_type' => 'super_admin',
                'admin_id' => \App\Services\AuthService::id(),
                'admin_name' => \App\Services\AuthService::user()->name,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {}

        return response()->json([
            'success' => true,
            'message' => "Federation Admin has been suspended.",
            'is_suspended' => true
        ]);
    }

    public function unsuspendStateAdmin(Request $request, $id)
    {
        $stateAdmin = StateAdmin::findOrFail($id);
        
        $request->validate(['reason' => 'required|string|max:500']);

        if (!$stateAdmin->is_suspended) {
            return response()->json(['success' => false, 'message' => 'Not suspended.']);
        }

        $stateAdmin->update(['is_suspended' => false]);

        // Minimal logging for system tracking
        try {
            \App\Services\ActivityLogService::logSuperAdmin(
                \App\Services\AuthService::id(),
                \App\Services\AuthService::user()->name,
                'unsuspend',
                'state_admin',
                $stateAdmin->id,
                "Federation Admin unsuspended: {$stateAdmin->name}",
                null,
                null,
                $request->input('reason')
            );
            
            // Also log to StateAdminLog
            \App\Models\StateAdminLog::create([
                'user_id' => $stateAdmin->id,
                'action' => 'unsuspend',
                'target_entity' => 'state_admin',
                'target_id' => $stateAdmin->id,
                'description' => "Federation Admin unsuspended: {$stateAdmin->name}",
                'reason' => $request->input('reason'),
                'admin_type' => 'super_admin',
                'admin_id' => \App\Services\AuthService::id(),
                'admin_name' => \App\Services\AuthService::user()->name,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {}

        return response()->json([
            'success' => true,
            'message' => "Federation Admin has been unsuspended.",
            'is_suspended' => false
        ]);
    }
    
    public function show($id)
    {
        $stateAdmin = StateAdmin::with(['role.permissions', 'stateAdminDocuments'])->findOrFail($id);
        return view('admin.state-admins.show', compact('stateAdmin'));
    }
    
    public function downloadDocument($documentId)
    {
        $document = \App\Models\StateAdminDocument::findOrFail($documentId);
        
        // Validate file path to prevent directory traversal
        $safePath = str_replace(['../', '..\\'], '', $document->file_path);
        $filePath = storage_path('app/public/' . $safePath);
        
        if (!file_exists($filePath) || !str_starts_with(realpath($filePath), storage_path('app/public'))) {
            abort(404, 'File not found');
        }
        
        return response()->download($filePath, $document->file_name);
    }
    
    public function deleteDocument($documentId)
    {
        $document = \App\Models\StateAdminDocument::findOrFail($documentId);
        
        // Delete file from storage with path validation
        $safePath = str_replace(['../', '..\\'], '', $document->file_path);
        $filePath = storage_path('app/public/' . $safePath);
        if (file_exists($filePath) && str_starts_with(realpath($filePath), storage_path('app/public'))) {
            unlink($filePath);
        }
        
        // Delete database record
        $document->delete();
        
        return response()->json(['success' => true, 'message' => 'Document deleted successfully']);
    }
    
    public function replaceDocument(Request $request, $stateAdminId, $documentId)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpeg,png,jpg|max:5120'
        ]);
        
        $document = \App\Models\StateAdminDocument::findOrFail($documentId);
        
        // Delete old file with path validation
        $safePath = str_replace(['../', '..\\'], '', $document->file_path);
        $oldFilePath = storage_path('app/public/' . $safePath);
        if (file_exists($oldFilePath) && str_starts_with(realpath($oldFilePath), storage_path('app/public'))) {
            unlink($oldFilePath);
        }
        
        // Store new file
        $file = $request->file('file');
        $newPath = $file->store('uploads/state-admins/documents', 'public');
        
        // Update document record
        $document->update([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $newPath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Document replaced successfully',
            'document' => [
                'id' => $document->id,
                'file_name' => $document->file_name,
                'document_type_name' => $document->document_type_name,
                'view_url' => asset('storage/' . $document->file_path),
                'download_url' => route('admin.state-admins.documents.download', $document->id)
            ]
        ]);
    }
}