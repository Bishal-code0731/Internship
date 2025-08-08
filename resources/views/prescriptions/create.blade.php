@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create New Prescription</h1>
    
    <form action="{{ route('prescriptions.store') }}" method="POST">
        @csrf
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="doctor_id" class="form-label">Doctor</label>
                    <select name="doctor_id" id="doctor_id" class="form-select" required>
                        <option value="">Select Doctor</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialization }})</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="prescription_date" class="form-label">Prescription Date</label>
                    <input type="date" name="prescription_date" id="prescription_date" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label for="expiry_date" class="form-label">Expiry Date</label>
                    <input type="date" name="expiry_date" id="expiry_date" class="form-control" required>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="4"></textarea>
                </div>
            </div>
        </div>
        
        <h4 class="mt-4">Medications</h4>
        
        <div id="medication-items">
            <div class="medication-item card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5">
                            <label class="form-label">Medication</label>
                            <select name="items[0][medication_id]" class="form-select" required>
                                <option value="">Select Medication</option>
                                @foreach($medications as $medication)
                                    <option value="{{ $medication->id }}">{{ $medication->name }} ({{ $medication->strength }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Dosage</label>
                            <input type="text" name="items[0][dosage]" class="form-control" placeholder="e.g. 1 tablet" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Frequency</label>
                            <input type="text" name="items[0][frequency]" class="form-control" placeholder="e.g. 3 times daily" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Duration</label>
                            <input type="text" name="items[0][duration]" class="form-control" placeholder="e.g. 7 days" required>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-danger remove-item">×</button>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="form-label">Instructions</label>
                            <input type="text" name="items[0][instructions]" class="form-control" placeholder="Special instructions">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <button type="button" id="add-medication" class="btn btn-secondary mb-3">Add Another Medication</button>
        
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Submit Prescription</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add new medication item
    document.getElementById('add-medication').addEventListener('click', function() {
        const container = document.getElementById('medication-items');
        const index = container.children.length;
        const newItem = container.children[0].cloneNode(true);
        
        // Update all names and IDs
        newItem.innerHTML = newItem.innerHTML.replace(/items\[0\]/g, `items[${index}]`);
        
        // Clear values
        newItem.querySelectorAll('input').forEach(input => input.value = '');
        newItem.querySelector('select').selectedIndex = 0;
        
        container.appendChild(newItem);
    });
    
    // Remove medication item
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            if (document.getElementById('medication-items').children.length > 1) {
                e.target.closest('.medication-item').remove();
            } else {
                alert('You must have at least one medication item.');
            }
        }
    });
});
</script>
@endsection