<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'HomeVista') }} - Admin</title>
    
    <!-- Tailwind CSS (via CDN for immediate fix) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#111827',
                        secondary: '#374151',
                        accent: '#d97706',
                    }
                }
            }
        }
    </script>
    
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body>
    
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <!-- Logo Section -->
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fas fa-home"></i>
            </div>
            <span class="brand-text">HomeVista</span>
            <span class="brand-badge">Admin</span>
        </div>
        
        <!-- Navigation -->
        <nav class="sidebar-nav">
            <!-- Main Menu -->
            <div class="nav-section">
                <div class="nav-section-title">Main</div>
                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <div class="nav-icon"><i class="fas fa-th-large"></i></div>
                            <span>Dashboard</span>
                            @if(request()->routeIs('admin.dashboard'))
                                <div class="nav-indicator"></div>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Management Menu -->
            <div class="nav-section">
                <div class="nav-section-title">Management</div>
                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('admin.properties.index') }}" class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
                            <div class="nav-icon"><i class="fas fa-building"></i></div>
                            <span>Properties</span>
                            @if(request()->routeIs('admin.properties.*'))
                                <div class="nav-indicator"></div>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.inquiries.index') }}" class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                            <div class="nav-icon"><i class="fas fa-envelope"></i></div>
                            <span>Inquiries</span>
                            @if(request()->routeIs('admin.inquiries.*'))
                                <div class="nav-indicator"></div>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <div class="nav-icon"><i class="fas fa-users"></i></div>
                            <span>Users</span>
                            @if(request()->routeIs('admin.users.*'))
                                <div class="nav-indicator"></div>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Settings Menu -->
            <div class="nav-section">
                <div class="nav-section-title">Preferences</div>
                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                            <div class="nav-icon"><i class="fas fa-cog"></i></div>
                            <span>Settings</span>
                            @if(request()->routeIs('profile.edit'))
                                <div class="nav-indicator"></div>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- User Section & Logout -->
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar">
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="admin-main">
        <header class="admin-topbar">
             <div class="user-dropdown" x-data="{ open: false }">
                 <div @click="open = !open" @click.away="open = false" style="display: flex; align-items: center; gap: 0.5rem;">
                     <span>{{ Auth::user()->name }} (Admin)</span>
                     <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                 </div>
                 
                 <!-- Dropdown -->
                <div x-show="open" style="position: absolute; top: 100%; right: 0; background: white; min-width: 150px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 4px; overflow: hidden; z-index: 100; display: none; border: 1px solid #e2e8f0; margin-top: 5px;">
                    <a href="{{ route('profile.edit') }}" style="display: block; padding: 0.5rem 1rem; color: #333; text-decoration: none; border-bottom: 1px solid #eee;">
                         Profile
                    </a>
                </div>
             </div>
        </header>

        <main class="admin-content">
            {{ $slot }}
        </main>
    </div>

</body>
</html>
