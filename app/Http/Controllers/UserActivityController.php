<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserActivity; // Assuming you have a UserActivity model

class UserActivityController extends Controller
{
    /**
     * Display a listing of user activities.
     */
    public function index()
    {
        $activities = UserActivity::latest()->paginate(10);
        return view('user-activities.index', compact('activities'));
    }

    /**
     * Show the form for creating a new activity.
     */
    public function create()
    {
        return view('user-activities.create');
    }

    /**
     * Store a newly created activity.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'activity_type' => 'required|string',
            'description' => 'required|string',
        ]);

        UserActivity::create($validated);

        return redirect()->route('user-activities.index')
                         ->with('success', 'Activity logged successfully');
    }

    /**
     * Display the specified activity.
     */
    public function show(UserActivity $userActivity)
    {
        return view('user-activities.show', compact('userActivity'));
    }

    /**
     * Show the form for editing the specified activity.
     */
    public function edit(UserActivity $userActivity)
    {
        return view('user-activities.edit', compact('userActivity'));
    }

    /**
     * Update the specified activity.
     */
    public function update(Request $request, UserActivity $userActivity)
    {
        $validated = $request->validate([
            'activity_type' => 'required|string',
            'description' => 'required|string',
        ]);

        $userActivity->update($validated);

        return redirect()->route('user-activities.index')
                         ->with('success', 'Activity updated successfully');
    }

    /**
     * Remove the specified activity.
     */
    public function destroy(UserActivity $userActivity)
    {
        $userActivity->delete();

        return redirect()->route('user-activities.index')
                         ->with('success', 'Activity deleted successfully');
    }
}