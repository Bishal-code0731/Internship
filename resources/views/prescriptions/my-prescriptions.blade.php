@extends('layouts.app')

@section('content')
<div class="container">
    <h1>My Prescriptions</h1>
    
    @can('create', App\Models\Prescription::class)
        <div class="mb-3">
            <a href="{{ route('prescriptions.create') }}" class="btn btn-primary">New Prescription</a>
        </div>
    @endcan

    <div class="list-group">
        @foreach($prescriptions as $prescription)
        <div class="list-group-item">
            <div class="d-flex justify-content-between">
                <div>
                    <h5>Prescription #{{ $prescription->id }}</h5>
                    <p class="mb-1">Doctor: {{ $prescription->doctor->name }}</p>
                    <small>Date: {{ $prescription->prescription_date->format('d M Y') }}</small>
                </div>
                <div class="text-end">
                    <span class="badge bg-{{ $prescription->status === 'approved' ? 'success' : ($prescription->status === 'rejected' ? 'danger' : 'warning') }}">
                        {{ ucfirst($prescription->status) }}
                    </span>
                    <div class="mt-2">
                        <a href="{{ route('prescriptions.show', $prescription) }}" class="btn btn-sm btn-primary">View</a>
                        @can('delete', $prescription)
                            <form action="{{ route('prescriptions.destroy', $prescription) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection