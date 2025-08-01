@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="user-home">
    <!-- Header with User Info -->
    <div class="home-header">
        <div class="header-content">
            <h1>Welcome to ePharma</h1>
            <div class="header-actions">
                <div class="search-bar">
                    <form action="{{ route('search') }}" method="GET">
                        <input type="text" name="query" placeholder="Search">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="notifications">
                    <i class="fas fa-bell"></i>
                    @if($unreadNotificationsCount > 0)
                        <span class="badge">{{ $unreadNotificationsCount }}</span>
                    @endif
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="dropdown-menu">
                        <a href="{{ route('profile') }}">My Profile</a>
                        <a href="{{ route('settings') }}">Account Settings</a>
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
    <div class="home-content">
        <!-- Quick Access Menu -->
        <div class="quick-access">
            <div class="access-item" onclick="window.location='{{ route('orders.index') }}'">
                <div class="access-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <span>My Orders</span>
            </div>
            <div class="access-item" onclick="window.location='{{ route('prescriptions.index') }}'">
                <div class="access-icon">
                    <i class="fas fa-prescription-bottle-alt"></i>
                </div>
                <span>Prescriptions</span>
            </div>
            <div class="access-item" onclick="window.location='{{ route('favorites.index') }}'">
                <div class="access-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <span>Favorites</span>
            </div>
            <div class="access-item" onclick="window.location='{{ route('health-records') }}'">
                <div class="access-icon">
                    <i class="fas fa-file-medical"></i>
                </div>
                <span>Health Records</span>
            </div>
        </div>

        <!-- Status Overview -->
        <div class="status-overview">
            <div class="status-card">
                <h3>Current Orders</h3>
                <div class="status-value">{{ $currentOrdersCount }}</div>
                <a href="{{ route('orders.index') }}">View All</a>
            </div>
            <div class="status-card">
                <h3>Active Prescriptions</h3>
                <div class="status-value">{{ $activePrescriptionsCount }}</div>
                <a href="{{ route('prescriptions.index') }}">Manage</a>
            </div>
            <div class="status-card alert">
                <h3>Refill Reminders</h3>
                <div class="status-value">{{ $refillRemindersCount }}</div>
                <a href="{{ route('reminders') }}">Set Up</a>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="recent-activity">
            <div class="section-header">
                <h2>Recent Activity</h2>
                <a href="{{ route('activity') }}" class="view-all">View All</a>
            </div>
            
            <div class="activity-list">
                @forelse($recentActivities as $activity)
                <div class="activity-item">
                    <div class="activity-icon">
                        @switch($activity->type)
                            @case('order')
                                <i class="fas fa-shopping-basket"></i>
                                @break
                            @case('prescription')
                                <i class="fas fa-prescription-bottle-alt"></i>
                                @break
                            @case('reminder')
                                <i class="fas fa-bell"></i>
                                @break
                            @default
                                <i class="fas fa-info-circle"></i>
                        @endswitch
                    </div>
                    <div class="activity-details">
                        <p>{{ $activity->description }}</p>
                        <span class="activity-time">{{ $activity->created_at->diffForHumans() }}</span>
                    </div>
                    @if($activity->action_url)
                    <div class="activity-action">
                        <a href="{{ $activity->action_url }}" class="btn-action">View</a>
                    </div>
                    @endif
                </div>
                @empty
                <div class="empty-activity">
                    <i class="fas fa-info-circle"></i>
                    <p>No recent activity to show</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Health Tips Section -->
        <div class="health-tips">
            <h2>Health Tips</h2>
            <div class="tips-container">
                <div class="tip-card">
                    <i class="fas fa-pills"></i>
                    <h3>Medication Safety</h3>
                    <p>Always store medications properly and take them as prescribed by your doctor.</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-heartbeat"></i>
                    <h3>Wellness Check</h3>
                    <p>Regular health check-ups can help detect potential health issues early.</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-water"></i>
                    <h3>Stay Hydrated</h3>
                    <p>Proper hydration helps your medications work effectively and maintains overall health.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="home-footer">
        <div class="footer-links">
            <a href="#">About Us</a>
            <a href="#">Contact</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
        <div class="copyright">
            &copy; {{ date('Y') }} Attariya Pharmacy. All rights reserved.
        </div>
    </div>
</div>

<style>
    .user-home {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .home-header {
        background-color: #4a6baf;
        color: white;
        padding: 1rem 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .header-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .search-bar {
        position: relative;
    }

    .search-bar input {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        border: none;
        width: 200px;
        transition: width 0.3s;
    }

    .search-bar input:focus {
        width: 250px;
        outline: none;
    }

    .search-bar button {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #4a6baf;
        cursor: pointer;
    }

    .notifications {
        position: relative;
        cursor: pointer;
    }

    .badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: #e74c3c;
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .user-info {
        position: relative;
        cursor: pointer;
    }

    .user-avatar {
        font-size: 2rem;
        color: white;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        background: white;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        min-width: 180px;
        z-index: 100;
    }

    .dropdown-menu a, .dropdown-menu button {
        display: block;
        padding: 0.75rem 1rem;
        color: #333;
        text-decoration: none;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
    }

    .dropdown-menu button {
        color: #e74c3c;
    }

    .dropdown-menu a:hover, .dropdown-menu button:hover {
        background-color: #f5f5f5;
    }

    .user-info:hover .dropdown-menu {
        display: block;
    }

    .home-content {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1rem;
        width: 100%;
    }

    .quick-access {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .access-item {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: transform 0.3s, box-shadow 0.3s;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .access-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .access-icon {
        font-size: 2rem;
        color: #4a6baf;
        margin-bottom: 0.5rem;
    }

    .access-item span {
        font-weight: 500;
        color: #333;
    }

    .status-overview {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .status-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .status-card.alert {
        border-top: 3px solid #e74c3c;
    }

    .status-card h3 {
        color: #666;
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }

    .status-value {
        font-size: 2rem;
        font-weight: bold;
        color: #4a6baf;
        margin: 0.5rem 0;
    }

    .status-card a {
        color: #4a6baf;
        text-decoration: none;
        font-size: 0.9rem;
        display: inline-block;
        margin-top: 0.5rem;
    }

    .recent-activity {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .section-header h2 {
        color: #333;
        font-size: 1.25rem;
    }

    .view-all {
        color: #4a6baf;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .activity-item {
        display: flex;
        align-items: center;
        padding: 1rem;
        border-radius: 8px;
        background: #f8f9fa;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e8f0fe;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: #4a6baf;
        flex-shrink: 0;
    }

    .activity-details {
        flex: 1;
    }

    .activity-details p {
        margin: 0;
        color: #333;
    }

    .activity-time {
        font-size: 0.8rem;
        color: #666;
    }

    .activity-action {
        margin-left: 1rem;
    }

    .btn-action {
        padding: 0.5rem 1rem;
        background: #4a6baf;
        color: white;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.9rem;
        transition: background 0.3s;
    }

    .btn-action:hover {
        background: #3a5a9f;
    }

    .empty-activity {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        color: #666;
    }

    .empty-activity i {
        font-size: 2rem;
        margin-bottom: 1rem;
        color: #ccc;
    }

    .health-tips {
        margin-bottom: 2rem;
    }

    .health-tips h2 {
        color: #333;
        margin-bottom: 1.5rem;
    }

    .tips-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .tip-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .tip-card i {
        font-size: 1.5rem;
        color: #4a6baf;
        margin-bottom: 1rem;
        display: inline-block;
    }

    .tip-card h3 {
        color: #333;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    .tip-card p {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .home-footer {
        background: #f1f3f6;
        padding: 1.5rem;
        margin-top: auto;
    }

    .footer-links {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .footer-links a {
        color: #666;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .footer-links a:hover {
        color: #4a6baf;
    }

    .copyright {
        text-align: center;
        color: #666;
        font-size: 0.8rem;
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 1rem;
        }

        .header-actions {
            width: 100%;
            justify-content: space-between;
        }

        .search-bar input {
            width: 150px;
        }

        .quick-access {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 480px) {
        .quick-access {
            grid-template-columns: 1fr;
        }

        .status-overview {
            grid-template-columns: 1fr;
        }

        .activity-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .activity-icon {
            margin-bottom: 1rem;
        }

        .activity-action {
            margin-left: 0;
            margin-top: 1rem;
            width: 100%;
        }

        .btn-action {
            display: block;
            text-align: center;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dropdown functionality
        const userInfo = document.querySelector('.user-info');
        if (userInfo) {
            userInfo.addEventListener('click', function(e) {
                e.stopPropagation();
                const dropdown = this.querySelector('.dropdown-menu');
                dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
            });
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            const dropdowns = document.querySelectorAll('.dropdown-menu');
            dropdowns.forEach(dropdown => {
                dropdown.style.display = 'none';
            });
        });

        // Notification bell click
        const notificationBell = document.querySelector('.notifications');
        if (notificationBell) {
            notificationBell.addEventListener('click', function() {
                window.location.href = "{{ route('notifications') }}";
            });
        }

        // Quick access items animation
        const accessItems = document.querySelectorAll('.access-item');
        accessItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });
    });
</script>
@endsection