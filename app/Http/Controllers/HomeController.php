<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Prescription;
use App\Models\ActivityLog;
use App\Models\Notification;

class HomeController extends Controller
{
    /**
     * Show the user dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get counts for status cards
        $currentOrdersCount = Order::where('user_id', $user->id)
            ->whereIn('status', ['processing', 'shipped'])
            ->count();
            
        $activePrescriptionsCount = Prescription::where('user_id', $user->id)
            ->count();
            
        $refillRemindersCount = $user->reminders()
            ->where('is_active', true)
            ->where('next_refill_date', '<=', now()->addDays(7))
            ->count();
            
        // NEW: Count pending prescriptions awaiting approval
        $pendingApprovalsCount = Prescription::where('status', 'pending')
            ->count();
            // Optional: Restrict to assigned user (e.g., for pharmacists/admins)
            // ->where('assigned_to', $user->id)
            
        // Get recent activities (last 5)
        $recentActivities = \App\Models\UserActivity::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        // Get unread notifications count
        $unreadNotificationsCount = $user->unreadNotifications()->count();

        return view('home', [
            'currentOrdersCount' => $currentOrdersCount,
            'activePrescriptionsCount' => $activePrescriptionsCount,
            'refillRemindersCount' => $refillRemindersCount,
            'pendingApprovalsCount' => $pendingApprovalsCount, // Added
            'recentActivities' => $recentActivities,
            'unreadNotificationsCount' => $unreadNotificationsCount,
        ]);
    }

    /**
     * Handle search functionality.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $query = $request->input('query');
        
        // Implement your search logic here
        // This would typically search across medications, orders, etc.
        
        return view('search.results', [
            'query' => $query,
            'results' => [], // Your search results would go here
        ]);
    }
}