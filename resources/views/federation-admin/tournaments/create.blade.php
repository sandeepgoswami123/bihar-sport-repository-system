@extends('layouts.federation-admin')
@section('title', 'Add Tournament')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: var(--text-color);">Add Tournament</h1>
            <p class="mb-0" style="color: var(--text-muted);">Create a new tournament</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);">Tournament Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('federation-admin.tournaments.store') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tournament_type" class="form-label">Tournament Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('tournament_type') is-invalid @enderror" 
                                            id="tournament_type" name="tournament_type" required>
                                        <option value="">Select Type</option>
                                        <option value="national" {{ old('tournament_type') == 'national' ? 'selected' : '' }}>National</option>
                                        <option value="international" {{ old('tournament_type') == 'international' ? 'selected' : '' }}>International</option>
                                    </select>
                                    @error('tournament_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Tournament Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" placeholder="Enter tournament name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="edition" class="form-label">Edition</label>
                                    <input type="text" class="form-control @error('edition') is-invalid @enderror" 
                                           id="edition" name="edition" value="{{ old('edition') }}" placeholder="e.g., 1st, 2nd, 3rd">
                                    @error('edition')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                           id="year" name="year" value="{{ old('year', date('Y')) }}" min="1900" max="2100" required>
                                    @error('year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="sports" class="form-label">Sports <span class="text-danger">*</span></label>
                                    <select class="form-select @error('sports') is-invalid @enderror" 
                                            id="sports" name="sports" required>
                                        <option value="">Select Sport</option>
                                        @foreach($sports as $sport)
                                            <option value="{{ $sport }}" {{ old('sports') == $sport ? 'selected' : '' }}>
                                                {{ ucfirst(str_replace('-', ' ', $sport)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('sports')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                    <select class="form-select @error('category') is-invalid @enderror" 
                                            id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $key => $items)
                                            <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>{{ $key }}</option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="age_category" class="form-label">Age Category <span class="text-danger">*</span></label>
                                    <select class="form-select @error('age_category') is-invalid @enderror" 
                                            id="age_category" name="age_category[]" multiple required disabled size="5">
                                        <option value="" disabled>Select category first</option>
                                    </select>
                                    <small class="text-muted">Hold Ctrl (Cmd on Mac) to select multiple age categories</small>
                                    @error('age_category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                           id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                           id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                                    <select class="form-select @error('country') is-invalid @enderror" 
                                            id="country" name="country" required>
                                        <option value="">Select Country</option>
                                        <option value="India" {{ old('country') == 'India' ? 'selected' : '' }}>India</option>
                                    </select>
                                    @error('country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="state" class="form-label">State <span class="text-danger">*</span></label>
                                    <select class="form-select @error('state') is-invalid @enderror" 
                                            id="state" name="state" required disabled>
                                        <option value="">Select country first</option>
                                    </select>
                                    @error('state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                                    <select class="form-select @error('city') is-invalid @enderror" 
                                            id="city" name="city" required disabled>
                                        <option value="">Select state first</option>
                                    </select>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="venue" class="form-label">Venue/Stadium Name</label>
                                    <input type="text" class="form-control @error('venue') is-invalid @enderror" 
                                           id="venue" name="venue" value="{{ old('venue') }}" placeholder="Enter venue or stadium name">
                                    @error('venue')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-tshirt me-2"></i>Kit & Equipment Details</h6>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Kit & Equipment</label>
                                <div id="kitContainer">
                                    @php
                                        $kitDetails = old('kit_details', []);
                                        if (empty($kitDetails)) $kitDetails = [[]];
                                    @endphp
                                    @foreach($kitDetails as $index => $kit)
                                    <div class="kit-item border rounded p-3 mb-2" data-index="{{ $index }}">
                                        <div class="row g-2">
                                            <div class="col-md-3">
                                                <input type="text" class="form-control" name="kit_details[{{ $index }}][item]" 
                                                       value="{{ $kit['item'] ?? '' }}" placeholder="e.g., Jersey, Shoes, Gloves">
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control" name="kit_details[{{ $index }}][size]" 
                                                       value="{{ $kit['size'] ?? '' }}" placeholder="e.g., M, L, 42">
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control" name="kit_details[{{ $index }}][brand]" 
                                                       value="{{ $kit['brand'] ?? '' }}" placeholder="e.g., Nike, Adidas">
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" name="kit_details[{{ $index }}][notes]" 
                                                       value="{{ $kit['notes'] ?? '' }}" placeholder="Color, condition, or other details">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-kit" {{ $index == 0 ? 'style=display:none;' : '' }}>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addKit">
                                    <i class="fas fa-plus me-1"></i>Add Kit Item
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Tournament
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @if($existingTournaments->total() > 0 || request()->has('search') || request()->has('type') || request()->has('year') || request()->has('sport'))
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);">Existing Tournaments</h5>
                </div>
                <div class="card-body">
                    <!-- Search and Filter Form -->
                    <form method="GET" action="{{ route('federation-admin.tournaments.create') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control" placeholder="Search by name, ID, sport, city" value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <select name="type" class="form-select">
                                    <option value="">All Types</option>
                                    <option value="national" {{ request('type') == 'national' ? 'selected' : '' }}>National</option>
                                    <option value="international" {{ request('type') == 'international' ? 'selected' : '' }}>International</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="year" class="form-select">
                                    <option value="">All Years</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="sport" class="form-select">
                                    <option value="">All Sports</option>
                                    @foreach($sports as $sport)
                                        <option value="{{ $sport }}" {{ request('sport') == $sport ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $sport)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ route('federation-admin.tournaments.create') }}" class="btn btn-secondary">
                                    <i class="fas fa-redo"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>
                    
                    @if($existingTournaments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Unique ID</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Sports</th>
                                    <th>Year</th>
                                    <th>Location</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($existingTournaments as $tournament)
                                <tr>
                                    <td>{{ $tournament->unique_id }}</td>
                                    <td><span class="badge bg-{{ $tournament->tournament_type == 'national' ? 'success' : 'primary' }}">{{ ucfirst($tournament->tournament_type) }}</span></td>
                                    <td>{{ $tournament->name }}</td>
                                    <td>{{ ucfirst(str_replace('-', ' ', $tournament->sports)) }}</td>
                                    <td>{{ $tournament->year }}</td>
                                    <td>{{ $tournament->city }}, {{ $tournament->state }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="showPreview({{ $tournament->id }})">
                                            <i class="fas fa-eye"></i> Preview
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info" onclick="showMapEventModal({{ $tournament->id }})">
                                            <i class="fas fa-calendar-plus"></i> Map Event
                                        </button>
                                        <a href="{{ route('federation-admin.tournaments.edit', $tournament->id) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteTournament({{ $tournament->id }})">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Showing {{ $existingTournaments->firstItem() ?? 0 }} to {{ $existingTournaments->lastItem() ?? 0 }} of {{ $existingTournaments->total() }} tournaments
                        </div>
                        <div>
                            {{ $existingTournaments->links() }}
                        </div>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No tournaments found matching your criteria.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tournament Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Event Modal -->
<div class="modal fade" id="mapEventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Map Events to Tournament</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="mapEventForm">
                    <input type="hidden" id="event_tournament_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tournament Name</label>
                        <input type="text" class="form-control" id="event_tournament_name" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sport</label>
                        <input type="text" class="form-control" id="event_sport" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Add Events</label>
                        <div id="eventsContainer">
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="events[]" placeholder="Enter event name">
                                <button type="button" class="btn btn-outline-danger" onclick="removeEventField(this)" style="display:none;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addEventField()">
                            <i class="fas fa-plus"></i> Add More Events
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveEvents()">
                    <i class="fas fa-save"></i> Save Events
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const tournaments = @json($existingTournaments->items());
const categoriesData = @json($categories);

// Category to Age Category mapping
document.getElementById('category').addEventListener('change', function() {
    const category = this.value;
    const ageCategorySelect = document.getElementById('age_category');
    
    ageCategorySelect.innerHTML = '';
    
    if (category && categoriesData[category]) {
        ageCategorySelect.disabled = false;
        categoriesData[category].forEach(item => {
            const option = document.createElement('option');
            option.value = item.name;
            option.textContent = item.name;
            ageCategorySelect.appendChild(option);
        });
    } else {
        ageCategorySelect.disabled = true;
        ageCategorySelect.innerHTML = '<option value="" disabled>Select category first</option>';
    }
});

// Country to State mapping
const indianStates = {
    'India': ['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 'Delhi', 'Jammu & Kashmir', 'Ladakh', 'Chandigarh', 'Dadra & Nagar Haveli', 'Daman & Diu', 'Lakshadweep', 'Puducherry', 'Andaman & Nicobar Islands']
};

const stateCities = {
    'Bihar': ['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia', 'Arrah', 'Begusarai', 'Katihar', 'Munger', 'Chhapra', 'Saharsa', 'Sasaram', 'Hajipur', 'Dehri', 'Siwan', 'Motihari', 'Nawada', 'Bagaha', 'Buxar', 'Kishanganj', 'Sitamarhi', 'Jamalpur', 'Jehanabad', 'Aurangabad'],
    'Delhi': ['New Delhi', 'Central Delhi', 'North Delhi', 'South Delhi', 'East Delhi', 'West Delhi', 'North East Delhi', 'North West Delhi', 'South East Delhi', 'South West Delhi', 'Shahdara'],
    'Maharashtra': ['Mumbai', 'Pune', 'Nagpur', 'Thane', 'Nashik', 'Aurangabad', 'Solapur', 'Kolhapur', 'Amravati', 'Nanded']
};

document.getElementById('country').addEventListener('change', function() {
    const country = this.value;
    const stateSelect = document.getElementById('state');
    const citySelect = document.getElementById('city');
    
    stateSelect.innerHTML = '<option value="">Select state</option>';
    citySelect.innerHTML = '<option value="">Select state first</option>';
    citySelect.disabled = true;
    
    if (country && indianStates[country]) {
        stateSelect.disabled = false;
        indianStates[country].forEach(state => {
            const option = document.createElement('option');
            option.value = state;
            option.textContent = state;
            stateSelect.appendChild(option);
        });
    } else {
        stateSelect.disabled = true;
    }
});

document.getElementById('state').addEventListener('change', function() {
    const state = this.value;
    const citySelect = document.getElementById('city');
    
    citySelect.innerHTML = '<option value="">Select city</option>';
    
    if (state && stateCities[state]) {
        citySelect.disabled = false;
        stateCities[state].forEach(city => {
            const option = document.createElement('option');
            option.value = city;
            option.textContent = city;
            citySelect.appendChild(option);
        });
    } else {
        citySelect.disabled = false;
        citySelect.innerHTML = '<option value="">Enter city manually</option>';
    }
});

function showPreview(id) {
    const tournament = tournaments.find(t => t.id === id);
    if (!tournament) return;
    
    const content = `
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Unique ID</label>
                    <p class="form-control-plaintext">${tournament.unique_id}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tournament Type</label>
                    <p class="form-control-plaintext"><span class="badge bg-${tournament.tournament_type == 'national' ? 'success' : 'primary'}">${tournament.tournament_type.charAt(0).toUpperCase() + tournament.tournament_type.slice(1)}</span></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Name</label>
                    <p class="form-control-plaintext">${tournament.name}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Edition</label>
                    <p class="form-control-plaintext">${tournament.edition || 'N/A'}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Year</label>
                    <p class="form-control-plaintext">${tournament.year}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Sports</label>
                    <p class="form-control-plaintext">${tournament.sports.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase())}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Category</label>
                    <p class="form-control-plaintext">${tournament.category}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Age Category</label>
                    <p class="form-control-plaintext">${Array.isArray(tournament.age_category) ? tournament.age_category.join(', ') : tournament.age_category}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Start Date</label>
                    <p class="form-control-plaintext">${new Date(tournament.start_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">End Date</label>
                    <p class="form-control-plaintext">${new Date(tournament.end_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Location</label>
                    <p class="form-control-plaintext">${tournament.city}, ${tournament.state}, ${tournament.country}</p>
                </div>
                ${tournament.venue ? `
                <div class="mb-3">
                    <label class="form-label fw-bold">Venue</label>
                    <p class="form-control-plaintext">${tournament.venue}</p>
                </div>
                ` : ''}
            </div>
        </div>
        ${tournament.kit_details && tournament.kit_details.length > 0 ? `
        <div class="row mt-3">
            <div class="col-12">
                <h6 class="fw-bold text-primary"><i class="fas fa-tshirt me-2"></i>Kit & Equipment Details</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Size</th>
                                <th>Brand</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${tournament.kit_details.map(kit => `
                                <tr>
                                    <td>${kit.item || '-'}</td>
                                    <td>${kit.size || '-'}</td>
                                    <td>${kit.brand || '-'}</td>
                                    <td>${kit.notes || '-'}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        ` : ''}
    `;
    
    document.getElementById('previewContent').innerHTML = content;
    new bootstrap.Modal(document.getElementById('previewModal')).show();
}

function deleteTournament(id) {
    if (!confirm('Are you sure you want to delete this tournament?')) return;
    
    fetch(`/federation-admin/tournaments/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Failed to delete tournament');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error deleting tournament');
    });
}

function showMapEventModal(tournamentId) {
    fetch(`/federation-admin/tournaments/${tournamentId}/get-events`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('event_tournament_id').value = tournamentId;
            document.getElementById('event_tournament_name').value = data.tournament_name;
            document.getElementById('event_sport').value = data.sport.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase());
            
            const container = document.getElementById('eventsContainer');
            container.innerHTML = '';
            
            if (data.events && data.events.length > 0) {
                data.events.forEach(event => {
                    addEventField(event);
                });
            } else {
                addEventField();
            }
            
            new bootstrap.Modal(document.getElementById('mapEventModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading event data');
        });
}

function addEventField(value = '') {
    const container = document.getElementById('eventsContainer');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input type="text" class="form-control" name="events[]" placeholder="Enter event name" value="${value}">
        <button type="button" class="btn btn-outline-danger" onclick="removeEventField(this)">
            <i class="fas fa-times"></i>
        </button>
    `;
    container.appendChild(div);
    updateRemoveEventButtons();
}

function removeEventField(button) {
    button.closest('.input-group').remove();
    updateRemoveEventButtons();
}

function updateRemoveEventButtons() {
    const fields = document.querySelectorAll('#eventsContainer .input-group');
    fields.forEach((field, index) => {
        const removeBtn = field.querySelector('.btn-outline-danger');
        if (fields.length > 1) {
            removeBtn.style.display = 'block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}

function saveEvents() {
    const tournamentId = document.getElementById('event_tournament_id').value;
    const eventInputs = document.querySelectorAll('#eventsContainer input[name="events[]"]');
    const events = Array.from(eventInputs)
        .map(input => input.value.trim())
        .filter(value => value !== '');
    
    if (events.length === 0) {
        alert('Please add at least one event');
        return;
    }
    
    fetch(`/federation-admin/tournaments/${tournamentId}/map-events`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ events: events })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('mapEventModal')).hide();
        } else {
            alert('Failed to save events');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error saving events');
    });
}

// Kit & Equipment Management
let kitIndex = {{ count(old('kit_details', [])) > 0 ? count(old('kit_details', [])) : 1 }};

document.getElementById('addKit').addEventListener('click', function() {
    const container = document.getElementById('kitContainer');
    const newItem = document.createElement('div');
    newItem.className = 'kit-item border rounded p-3 mb-2';
    newItem.setAttribute('data-index', kitIndex);
    newItem.innerHTML = `
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" class="form-control" name="kit_details[${kitIndex}][item]" placeholder="e.g., Jersey, Shoes, Gloves">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="kit_details[${kitIndex}][size]" placeholder="e.g., M, L, 42">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="kit_details[${kitIndex}][brand]" placeholder="e.g., Nike, Adidas">
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" name="kit_details[${kitIndex}][notes]" placeholder="Color, condition, or other details">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-kit">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    kitIndex++;
    updateRemoveKitButtons();
});

document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-kit')) {
        e.target.closest('.kit-item').remove();
        updateRemoveKitButtons();
    }
});

function updateRemoveKitButtons() {
    const kitItems = document.querySelectorAll('.kit-item');
    kitItems.forEach((item, index) => {
        const removeBtn = item.querySelector('.remove-kit');
        if (kitItems.length > 1) {
            removeBtn.style.display = 'inline-block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}
</script>
@endsection