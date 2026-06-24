@extends('layouts.federation-admin')
@section('title', 'Edit Tournament')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: var(--text-color);">Edit Tournament</h1>
            <p class="mb-0" style="color: var(--text-muted);">Update tournament information</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);">Tournament Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('federation-admin.tournaments.update', $tournament->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tournament_type" class="form-label">Tournament Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('tournament_type') is-invalid @enderror" 
                                            id="tournament_type" name="tournament_type" required>
                                        <option value="">Select Type</option>
                                        <option value="national" {{ old('tournament_type', $tournament->tournament_type) == 'national' ? 'selected' : '' }}>National</option>
                                        <option value="international" {{ old('tournament_type', $tournament->tournament_type) == 'international' ? 'selected' : '' }}>International</option>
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
                                           id="name" name="name" value="{{ old('name', $tournament->name) }}" placeholder="Enter tournament name" required>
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
                                           id="edition" name="edition" value="{{ old('edition', $tournament->edition) }}" placeholder="e.g., 1st, 2nd, 3rd">
                                    @error('edition')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                           id="year" name="year" value="{{ old('year', $tournament->year) }}" min="1900" max="2100" required>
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
                                            <option value="{{ $sport }}" {{ old('sports', $tournament->sports) == $sport ? 'selected' : '' }}>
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
                                            <option value="{{ $key }}" {{ old('category', $tournament->category) == $key ? 'selected' : '' }}>{{ $key }}</option>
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
                                            id="age_category" name="age_category[]" multiple required size="5">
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
                                           id="start_date" name="start_date" value="{{ old('start_date', $tournament->start_date->format('Y-m-d')) }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                           id="end_date" name="end_date" value="{{ old('end_date', $tournament->end_date->format('Y-m-d')) }}" required>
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
                                        <option value="India" {{ old('country', $tournament->country) == 'India' ? 'selected' : '' }}>India</option>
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
                                            id="state" name="state" required>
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
                                            id="city" name="city" required>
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
                                           id="venue" name="venue" value="{{ old('venue', $tournament->venue) }}" placeholder="Enter venue or stadium name">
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
                                        $kitDetails = old('kit_details', $tournament->kit_details ?? []);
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
                                <i class="fas fa-save me-2"></i>Update Tournament
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const categoriesData = @json($categories);
const tournamentData = @json($tournament);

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

// Initialize form with existing data
document.addEventListener('DOMContentLoaded', function() {
    // Populate age categories based on selected category
    const categorySelect = document.getElementById('category');
    const selectedCategory = categorySelect.value;
    
    if (selectedCategory && categoriesData[selectedCategory]) {
        const ageCategorySelect = document.getElementById('age_category');
        ageCategorySelect.disabled = false;
        ageCategorySelect.innerHTML = '';
        
        const selectedAgeCategories = Array.isArray(tournamentData.age_category) ? tournamentData.age_category : [tournamentData.age_category];
        
        categoriesData[selectedCategory].forEach(item => {
            const option = document.createElement('option');
            option.value = item.name;
            option.textContent = item.name;
            if (selectedAgeCategories.includes(item.name)) {
                option.selected = true;
            }
            ageCategorySelect.appendChild(option);
        });
    }
    
    // Populate states based on selected country
    const countrySelect = document.getElementById('country');
    const selectedCountry = countrySelect.value;
    
    if (selectedCountry && indianStates[selectedCountry]) {
        const stateSelect = document.getElementById('state');
        stateSelect.disabled = false;
        stateSelect.innerHTML = '<option value="">Select state</option>';
        
        indianStates[selectedCountry].forEach(state => {
            const option = document.createElement('option');
            option.value = state;
            option.textContent = state;
            if (state === tournamentData.state) {
                option.selected = true;
            }
            stateSelect.appendChild(option);
        });
        
        // Populate cities based on selected state
        const selectedState = stateSelect.value;
        if (selectedState) {
            const citySelect = document.getElementById('city');
            citySelect.disabled = false;
            
            if (stateCities[selectedState]) {
                citySelect.innerHTML = '<option value="">Select city</option>';
                stateCities[selectedState].forEach(city => {
                    const option = document.createElement('option');
                    option.value = city;
                    option.textContent = city;
                    if (city === tournamentData.city) {
                        option.selected = true;
                    }
                    citySelect.appendChild(option);
                });
            } else {
                citySelect.innerHTML = `<option value="${tournamentData.city}" selected>${tournamentData.city}</option>`;
            }
        }
    }
});

// Kit & Equipment Management
let kitIndex = {{ count(old('kit_details', $tournament->kit_details ?? [])) > 0 ? count(old('kit_details', $tournament->kit_details ?? [])) : 1 }};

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