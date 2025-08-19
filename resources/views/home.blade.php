@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="pharmacy-dashboard">
    <!-- Header with User Info -->
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Welcome to ePharma</h1>
            <div class="header-actions">
                <div class="search-bar">
                    <form action="{{ route('search') }}" method="GET">
                        <input type="text" name="query" placeholder="Search medications, health records...">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="notifications">
                    <a href="{{ route('notifications') }}">
                        <i class="fas fa-bell"></i>
                        @if($unreadNotificationsCount > 0)
                            <span class="badge">{{ $unreadNotificationsCount }}</span>
                        @endif
                    </a>
                </div>
                <div class="user-info">
                    <span class="welcome-message">Welcome, {{ Auth::user()->name }}</span>
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="dropdown-menu">
                        <a href="{{ route('profile.index') }}">Profile</a>
                        <a href="{{ route('profile.settings') }}">Settings</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="dashboard-content">
        <!-- Navigation Sidebar -->
        <nav class="dashboard-sidebar" aria-label="Main navigation">
            <ul class="nav flex-column" role="menu">
                <li class="nav-item" role="none">
                    <a class="nav-link active" href="{{ route('home') }}" aria-current="page" role="menuitem">
                        <i class="fas fa-home" aria-hidden="true"></i> Home
                    </a>
                </li>
                
                @can('view-orders')
                <li class="nav-item" role="none">
                    <a class="nav-link" href="{{ route('orders.index') }}" role="menuitem">
                        <i class="fas fa-clipboard-list" aria-hidden="true"></i> 
                        {{ Auth::user()->hasRole('customer') ? 'My Orders' : 'Manage Orders' }}
                    </a>
                </li>
                @endcan
                
                <li class="nav-item" role="none">
                    <a class="nav-link" href="{{ route('prescriptions.index') }}" role="menuitem">
                        <i class="fas fa-prescription-bottle-alt" aria-hidden="true"></i> 
                        {{ Auth::user()->hasRole('customer') ? 'My Prescriptions' : 'Manage Prescriptions' }}
                    </a>
                </li>
                
                @role('customer')
                <li class="nav-item" role="none">
                    <a class="nav-link" href="{{ route('favorites.index') }}" role="menuitem">
                        <i class="fas fa-heart" aria-hidden="true"></i> Favorites
                    </a>
                </li>
                
                <li class="nav-item" role="none">
                    <a class="nav-link" href="{{ route('reminders.index') }}" role="menuitem">
                        <i class="fas fa-bell" aria-hidden="true"></i> Refill Reminders
                    </a>
                </li>
                @endrole
                
                @can('view-health-records')
                <li class="nav-item" role="none">
                    <a class="nav-link" href="{{ route('health-records') }}" role="menuitem">
                        <i class="fas fa-file-medical" aria-hidden="true"></i> Health Records
                    </a>
                </li>
                @endcan
                
                @can('approve-prescriptions')
                <li class="nav-item" role="none">
                    <a class="nav-link" href="{{ route('prescriptions.pending') }}" role="menuitem">
                        <i class="fas fa-check-circle" aria-hidden="true"></i> Pending Approvals
                    </a>
                </li>
                @endcan
            </ul>
        </nav>

        <!-- Dashboard Widgets -->
        <div class="dashboard-main">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Quick Stats Row -->
            <div class="widgets-row">
                @can('view-orders')
                <div class="card widget-card" onclick="window.location='{{ route('orders.index') }}'">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="card-content">
                            <h5 class="card-title">
                                {{ Auth::user()->hasRole('customer') ? 'My Orders' : 'Total Orders' }}
                            </h5>
                            <h2 class="card-value">{{ $currentOrdersCount }}</h2>
                            <p class="card-text">{{ Auth::user()->hasRole('customer') ? 'Track your medication orders' : 'All customer orders' }}</p>
                        </div>
                        <div class="card-link">
                            View all <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
                @endcan

                <div class="card widget-card" onclick="window.location='{{ route('prescriptions.index') }}'">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-prescription-bottle-alt"></i>
                        </div>
                        <div class="card-content">
                            <h5 class="card-title">
                                {{ Auth::user()->hasRole('customer') ? 'Active Prescriptions' : 'Prescriptions' }}
                            </h5>
                            <h2 class="card-value">{{ $activePrescriptionsCount }}</h2>
                            <p class="card-text">
                                {{ Auth::user()->hasRole('customer') ? 'Manage your prescriptions' : 'All prescriptions' }}
                            </p>
                        </div>
                        <div class="card-link">
                            {{ Auth::user()->hasRole('customer') ? 'Manage' : 'Review' }}
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>

                @role('customer')
                <div class="card widget-card warning" onclick="window.location='{{ route('reminders.index') }}'">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="card-content">
                            <h5 class="card-title">Refill Reminders</h5>
                            <h2 class="card-value">{{ $refillRemindersCount }}</h2>
                            <p class="card-text">Medications needing refills</p>
                        </div>
                        <div class="card-link">
                            Set Up <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
                @endrole

                @can('approve-prescriptions')
                <div class="card widget-card danger" onclick="window.location='{{ route('prescriptions.pending') }}'">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="card-content">
                            <h5 class="card-title">Pending Approvals</h5>
                            <h2 class="card-value">{{ $pendingApprovalsCount }}</h2>
                            <p class="card-text">Prescriptions to review</p>
                        </div>
                        <div class="card-link">
                            Review <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
                @endcan
            </div>

            <!-- Recent Activity Section -->
            <div class="recent-activity">
                <div class="section-header">
                    <h3>Recent Activity</h3>
                    <a href="{{ route('user-activities.index') }}" class="view-all">View All</a>
                </div>
                <div class="activity-list">
                    @forelse($recentActivities as $activity)
                    <div class="activity-item">
                        <div class="activity-icon">
                            @switch($activity->type)
                                @case('order')<i class="fas fa-shopping-basket"></i>@break
                                @case('prescription')<i class="fas fa-prescription-bottle-alt"></i>@break
                                @case('reminder')<i class="fas fa-bell"></i>@break
                                @default<i class="fas fa-info-circle"></i>
                            @endswitch
                        </div>
                        <div class="activity-content">
                            <p class="activity-message">{{ $activity->description }}</p>
                            <span class="activity-time">{{ $activity->created_at->diffForHumans() }}</span>
                            @if($activity->action_url)
                                <a href="{{ $activity->action_url }}" class="activity-action">View</a>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="fas fa-info-circle"></i>
                        <p>No recent activity found</p>
                    </div>
                    @endforelse
                </div>
            </div>

            @role('customer')
            <!-- Health Tips Section -->
            <div class="health-tips">
                <div class="section-header">
                    <h3>Health Tips</h3>
                </div>
                <div class="tips-grid">
                    <div class="tip-card">
                        <div class="tip-icon">
                            <i class="fas fa-pills"></i>
                        </div>
                        <h4>Medication Safety</h4>
                        <p>Always store medications properly and take them as prescribed by your doctor.</p>
                    </div>
                    <div class="tip-card">
                        <div class="tip-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h4>Wellness Check</h4>
                        <p>Regular health check-ups can help detect potential health issues early.</p>
                    </div>
                    <div class="tip-card">
                        <div class="tip-icon">
                            <i class="fas fa-water"></i>
                        </div>
                        <h4>Stay Hydrated</h4>
                        <p>Proper hydration helps your medications work effectively and maintains overall health.</p>
                    </div>
                </div>
            </div>
            @endrole
        </div>
    </div>

    <!-- Footer -->
    <div class="minimal-footer">
        <div class="footer-content">
            <div class="footer-links">
                <a href="#">About Us</a>
                <a href="#">Contact</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                @role('admin')
                <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                @endrole
            </div>
            <div class="copyright">
                <span>Attariya Pharmacy © {{ date('Y') }}</span>
            </div>
        </div>
    </div>
</div>

<!-- [Rest of your existing CSS and JavaScript remains exactly the same] -->
@endsection
