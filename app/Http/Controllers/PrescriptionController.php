<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Doctor;
use App\Models\Medication;
use App\Models\PrescriptionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    /**
     * Display a listing of prescriptions based on user role.
     */
    public function index()
    {
        $this->authorize('viewAny', Prescription::class);

        if (auth()->user()->isAdmin() || auth()->user()->isPharmacist()) {
            $prescriptions = Prescription::with(['user', 'doctor', 'items.medication'])
                            ->latest()
                            ->get();
        } else {
            $prescriptions = auth()->user()->prescriptions()
                            ->with(['doctor', 'items.medication'])
                            ->latest()
                            ->get();
        }

        return view('prescriptions.index', compact('prescriptions'));
    }

    /**
     * Show the form for creating a new prescription (for customers only).
     */
    public function create()
    {
        $this->authorize('create', Prescription::class);

        $doctors = Doctor::all();
        $medications = Medication::all();

        return view('prescriptions.create', compact('doctors', 'medications'));
    }

    /**
     * Store a newly created prescription in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Prescription::class);

        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'prescription_date' => 'required|date',
            'expiry_date' => 'required|date|after:prescription_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.medication_id' => 'required|exists:medications,id',
            'items.*.dosage' => 'required|string',
            'items.*.frequency' => 'required|string',
            'items.*.duration' => 'required|string',
            'items.*.instructions' => 'nullable|string',
        ]);

        // Create prescription
        $prescription = Prescription::create([
            'user_id' => auth()->id(),
            'doctor_id' => $validated['doctor_id'],
            'prescription_date' => $validated['prescription_date'],
            'expiry_date' => $validated['expiry_date'],
            'notes' => $validated['notes'],
            'status' => 'pending',
        ]);

        // Add prescription items
        foreach ($validated['items'] as $item) {
            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                'medication_id' => $item['medication_id'],
                'dosage' => $item['dosage'],
                'frequency' => $item['frequency'],
                'duration' => $item['duration'],
                'instructions' => $item['instructions'],
            ]);
        }

        return redirect()->route('prescriptions.show', $prescription)
            ->with('success', 'Prescription created successfully!');
    }

    /**
     * Display the specified prescription with proper authorization.
     */
    public function show(Prescription $prescription)
    {
        $this->authorize('view', $prescription);

        $prescription->load(['user', 'doctor', 'items.medication']);

        return view('prescriptions.show', compact('prescription'));
    }

    /**
     * Show the form for editing the prescription (admin/pharmacist only).
     */
    public function edit(Prescription $prescription)
    {
        $this->authorize('update', $prescription);

        $doctors = Doctor::all();
        $medications = Medication::all();
        $prescription->load('items');

        return view('prescriptions.edit', compact('prescription', 'doctors', 'medications'));
    }

    /**
     * Update the specified prescription in storage.
     */
    public function update(Request $request, Prescription $prescription)
    {
        $this->authorize('update', $prescription);

        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'prescription_date' => 'required|date',
            'expiry_date' => 'required|date|after:prescription_date',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected,expired',
            'items' => 'required|array|min:1',
            'items.*.id' => 'sometimes|exists:prescription_items,id',
            'items.*.medication_id' => 'required|exists:medications,id',
            'items.*.dosage' => 'required|string',
            'items.*.frequency' => 'required|string',
            'items.*.duration' => 'required|string',
            'items.*.instructions' => 'nullable|string',
        ]);

        // Update prescription
        $prescription->update([
            'doctor_id' => $validated['doctor_id'],
            'prescription_date' => $validated['prescription_date'],
            'expiry_date' => $validated['expiry_date'],
            'notes' => $validated['notes'],
            'status' => $validated['status'],
        ]);

        // Sync prescription items
        $existingIds = $prescription->items->pluck('id')->toArray();
        $updatedIds = [];

        foreach ($validated['items'] as $item) {
            if (isset($item['id'])) {
                // Update existing item
                PrescriptionItem::where('id', $item['id'])
                    ->update([
                        'medication_id' => $item['medication_id'],
                        'dosage' => $item['dosage'],
                        'frequency' => $item['frequency'],
                        'duration' => $item['duration'],
                        'instructions' => $item['instructions'],
                    ]);
                $updatedIds[] = $item['id'];
            } else {
                // Create new item
                $newItem = PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'medication_id' => $item['medication_id'],
                    'dosage' => $item['dosage'],
                    'frequency' => $item['frequency'],
                    'duration' => $item['duration'],
                    'instructions' => $item['instructions'],
                ]);
                $updatedIds[] = $newItem->id;
            }
        }

        // Delete removed items
        $toDelete = array_diff($existingIds, $updatedIds);
        if (!empty($toDelete)) {
            PrescriptionItem::whereIn('id', $toDelete)->delete();
        }

        return redirect()->route('prescriptions.show', $prescription)
            ->with('success', 'Prescription updated successfully!');
    }

    /**
     * Remove the specified prescription from storage.
     */
    public function destroy(Prescription $prescription)
    {
        $this->authorize('delete', $prescription);

        $prescription->delete();

        return redirect()->route('prescriptions.index')
            ->with('success', 'Prescription deleted successfully!');
    }

    /**
     * Customer's view of their prescriptions.
     */
    public function myPrescriptions()
    {
        $this->authorize('viewOwn', Prescription::class);

        $prescriptions = auth()->user()->prescriptions()
                        ->with(['doctor', 'items.medication'])
                        ->latest()
                        ->get();

        return view('prescriptions.my-prescriptions', compact('prescriptions'));
    }
}