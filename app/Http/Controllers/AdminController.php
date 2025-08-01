<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard
     */
    public function dashboard()
    {
        // Get authenticated admin
        $admin = Auth::guard('admin')->user();
        
        // Sample dashboard data (customize as needed)
        $stats = [
            'total_users' => \App\Models\User::count(),
            'new_users' => \App\Models\User::where('created_at', '>', now()->subDays(7))->count(),
            'active_admins' => \App\Models\Admin::where('last_active_at', '>', now()->subDay())->count()
        ];

        return view('admin.dashboard', [
            'admin' => $admin,
            'stats' => $stats
        ]);
    }
}