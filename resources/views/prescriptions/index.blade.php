@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Page Header with conditional title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            @role('customer') My Prescriptions @endrole
            @role('pharmacist') Prescriptions to Review @endrole
            @role('admin') All Prescriptions @endrole
        </h1>
        
        <!-- Create New button - only for customers -->
        @can('create', App\Models\Prescription::class)
        <a href="{{ route('prescriptions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Prescription
        </a>
        @endcan
        
        <!-- Export button - for admins/pharmacists -->
        @can('export-prescriptions')
        <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exportModal">
            <i class="fas fa-file-export"></i> Export
        </button>
        @endcan
    </div>

    <!-- Prescriptions Table -->
    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <!-- Show patient column only for staff -->
                        @role('pharmacist|admin')
                        <th>Patient</th>
                        @endrole
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prescriptions as $prescription)
                    <tr>
                        <td>{{ $prescription->id }}</td>
                        
                        <!-- Patient name - only for staff -->
                        @role('pharmacist|admin')
                        <td>{{ $prescription->user->name }}</td>
                        @endrole
                        
                        <td>{{ $prescription->doctor->name }}</td>
                        <td>{{ $prescription->prescription_date->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $prescription->status === 'approved' ? 'success' : ($prescription->status === 'rejected' ? 'danger' : 'warning') }}">
                                {{ ucfirst($prescription->status) }}
                            </span>
                        </td>
                        <td>
                            <!-- View button - always visible -->
                            <a href="{{ route('prescriptions.show', $prescription) }}" 
                               class="btn btn-sm btn-outline-primary"
                               title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            <!-- Edit button - for staff or prescription owner -->
                            @can('update', $prescription)
                            <a href="{{ route('prescriptions.edit', $prescription) }}" 
                               class="btn btn-sm btn-outline-secondary"
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            
                            <!-- Approve/Reject buttons - for pharmacists/admin -->
                            @can('approve', $prescription)
                            @if($prescription->status === 'pending')
                            <form action="{{ route('prescriptions.approve', $prescription) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <form action="{{ route('prescriptions.reject', $prescription) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger" title="Reject">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            @endif
                            @endcan
                            
                            <!-- Delete button - for admin or prescription owner -->
                            @can('delete', $prescription)
                            <form action="{{ route('prescriptions.destroy', $prescription) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"
                                    onclick="return confirm('Are you sure you want to delete this prescription?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if($prescriptions->hasPages())
    <div class="mt-3">
        {{ $prescriptions->links() }}
    </div>
    @endif
    
    <!-- Export Modal - for staff only -->
    @can('export-prescriptions')
    <div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Export Prescriptions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('prescriptions.export') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Date Range</label>
                            <div class="input-group">
                                <input type="date" name="start_date" class="form-control">
                                <span class="input-group-text">to</span>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Format</label>
                            <select name="format" class="form-select">
                                <option value="csv">CSV</option>
                                <option value="pdf">PDF</option>
                                <option value="excel">Excel</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Export</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endcan
</div>
@endsection