<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Dynamic Title --}}
    <title>@yield('title', 'Admin Panel')</title>

    @if(View::hasSection('favicon'))
    @yield('favicon')
    @else
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" type="image/x-icon">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    @endif


   

    {{-- Fonts & CSS --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"
        crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        /* 1. Variables */
        :root {
            --primary-bg: #f8faff;
            --secondary-bg: #ffffff;
            --sidebar-bg: #ffffff;
            --accent-primary: #4f46e5;
            /* Indigo */
            --accent-secondary: #c084fc;
            /* Purple */
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --text-muted: #9ca3af;
            --border-color: #e5e7eb;
            --hover-bg: #f3f4f6;
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
            --sidebar-width: 260px;
            --sidebar-width-mini: 80px;
            --border-radius: 10px;
            --border-radius-sm: 6px;
            --transition-duration: 0.3s;
        }

        /* 2. Global Styles & Transitions - Minimalist "Cut" Style */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--primary-bg);
            color: var(--text-primary);
            font-size: 14px;
            line-height: 1.5;
            transition: background-color var(--transition-duration) ease, color var(--transition-duration) ease;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* 3. Layout: Sidebar & Content */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            border-right: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
            transition: all var(--transition-duration) cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        /* Reduce Style */
        #sidebar.mini {
            width: var(--sidebar-width-mini);
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid var(--border-color);
            transition: border-color var(--transition-duration) ease;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar-header h4 {
            margin: 0;
            position: relative;
        }

        #sidebar.mini .sidebar-header h4 span {
            display: none;
        }

        #sidebar.mini .sidebar-header h4 {
            justify-content: center;
        }

        .sidebar-header h4 a {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-primary);
            transition: color var(--transition-duration) ease;
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .gradient-text {
            background-image: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        .sidebar-menu {
            padding: 1rem;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-menu-item {
            margin-bottom: 0.25rem;
        }

        .sidebar-menu-item a {
            display: flex;
            align-items: center;
            padding: 0.8rem 1rem;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            transition: all 0.2s ease;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-menu-item a:hover {
            color: var(--text-primary);
            background: var(--hover-bg);
        }

        .sidebar-menu-item a.active {
            color: var(--accent-primary);
            font-weight: 600;
            background: rgba(79, 70, 229, 0.1);
        }

        .sidebar-menu-item i {
            margin-right: 1rem;
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        /* Reduce Style Sidebar Link Icon Only */
        #sidebar.mini .sidebar-menu-item a {
            padding: 0.8rem;
            justify-content: center;
        }

        #sidebar.mini .sidebar-menu-item span {
            display: none;
        }

        #sidebar.mini .sidebar-menu-item i {
            margin-right: 0;
        }

        #content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left var(--transition-duration) cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--primary-bg);
            width: 100%;
        }

        /* Content shift for Mini Sidebar */
        #sidebar.mini~#content {
            margin-left: var(--sidebar-width-mini);
        }

        /* 4. Components: Top Nav, Toggle, Dropdowns */
        .top-nav {
            background: var(--secondary-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 99;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .sidebar-toggle {
            background: var(--hover-bg);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            padding: 0.5rem 0.75rem;
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 1rem;
        }

        .sidebar-toggle:hover {
            background: var(--border-color);
            color: var(--text-primary);
        }

        .profile-img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid var(--accent-primary);
            cursor: pointer;
            object-fit: cover;
            transition: border-color 0.3s ease;
        }

        .welcome-text {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .welcome-text strong {
            color: var(--accent-primary);
            font-weight: 600;
        }

        .dropdown-menu {
            background: var(--secondary-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            padding: 0.5rem;
            margin-top: 0.5rem;
            min-width: 200px;
            animation: fadeIn 0.2s ease-out;
        }

        .dropdown-item {
            color: var(--text-secondary);
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius-sm);
            font-size: 0.9rem;
        }

        .dropdown-item:hover {
            background: var(--hover-bg);
            color: var(--text-primary);
        }

        .dropdown-item i {
            margin-right: 0.75rem;
            width: 16px;
        }


        /* 5. Modals & Utilities */
        .main-content {
            padding: 2rem;
            max-width: 100%;
        }

        .modal-content {
            background: var(--secondary-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
        }

        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary-bg);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 1;
            visibility: visible;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .spinner-border {
            color: var(--accent-primary);
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--primary-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* 7. Responsiveness */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
            }

            #sidebar.active {
                transform: translateX(0);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            }

            #sidebar.mini {
                width: var(--sidebar-width);
            }

            #sidebar.mini~#content {
                margin-left: 0;
            }

            #content {
                margin-left: 0;
            }

            .main-content {
                padding: 1rem;
            }

            .top-nav {
                padding: 1rem;
            }

            .sidebar-toggle {
                display: block;
            }

            .welcome-text {
                display: none !important;
            }

            body.sidebar-open {
                overflow: hidden;
            }

            .mobile-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.6);
                z-index: 999;
                opacity: 0;
                visibility: hidden;
                transition: opacity 0.3s ease, visibility 0.3s ease;
            }

            .mobile-backdrop.show {
                opacity: 1;
                visibility: visible;
            }
        }
    </style>

</head>

<body>
    {{-- Page Loader for Smooth Splash Effect --}}
    <div class="page-loader" id="pageLoader">
        <div class="spinner-border" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <div class="d-flex">

        <nav id="sidebar">
            <div class="sidebar-header">
                <h4 class="mb-1 ms-2 d-flex align-items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="gradient-text d-flex align-items-center gap-2">
                        <i class="fas fa-exchange-alt"></i> <!-- Icon added -->
                        <span>TRANSACTIONS</span>
                    </a>
                </h4>
            </div>

            <div class="sidebar-menu">
                <ul class="list-unstyled">
                    {{-- Dashboard --}}
                    <li class="sidebar-menu-item">
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    {{-- Incoming Transaction --}}
                    <li class="sidebar-menu-item">
                        <a href="{{ route('incomming') }}" class="{{ request()->routeIs('incomming') ? 'active' : '' }}" title="Incoming Transaction">
                            <i class="fas fa-arrow-circle-down"></i>
                            <span>Incoming Transaction</span>
                        </a>
                    </li>

                    {{-- Outgoing Transaction --}}
                    <li class="sidebar-menu-item">
                        <a href="#" class="{{ request()->routeIs('outgoing') ? 'active' : '' }}" title="Outgoing Transaction">
                            <i class="fas fa-arrow-circle-up"></i>
                            <span>Outgoing Transaction</span>
                        </a>
                    </li>

                    {{-- Incoming Report --}}
                    <li class="sidebar-menu-item">
                        <a href="{{ route('incommingReport') }}"
                            class="{{ request()->routeIs('incommingReport') ? 'active' : '' }}" title="Incoming Report">
                            <i class="fas fa-file-alt"></i>
                            <span>Incoming Report</span>
                        </a>
                    </li>

                    {{-- Settings --}}
                    <li class="sidebar-menu-item">
                        <a href="#" class="{{ request()->routeIs('settings') ? 'active' : '' }}" title="Settings">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                </ul>

                {{-- Logout Button --}}
                <ul class="list-unstyled pt-3 border-top mt-4 border-color">
                    <li class="sidebar-menu-item">
                        <form action="{{ route('logout') }}" method="POST" id="sidebar-logout-form">
                            @csrf
                            <a href="#" class="text-danger" title="Logout"
                                onclick="event.preventDefault();document.getElementById('sidebar-logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </form>
                    </li>
                </ul>
            </div>

        </nav>

        <div id="content" class="flex-fill">
            <nav class="top-nav d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars" id="sidebarToggleIcon"></i>
                    </button>

                    {{-- Logo/Title visible on mobile when sidebar is closed --}}
                    <h4 class="d-block d-md-none mb-0"><a href="{{ route('dashboard') }}" class="gradient-text"
                            style="text-decoration: none; font-size:1.1rem; font-weight:700;">Admin Panel</a></h4>
                </div>

                <div class="d-flex align-items-center gap-3">

                    <span class="welcome-text d-none d-md-block">
                        Welcome back, <strong>{{ auth()->user()->name }}</strong> 👋
                    </span>

                    <div class="dropdown">
                        @php
                        $user = auth()->user();
                        $name = $user->name;
                        $initials = collect(explode(' ', $name))->map(fn($n)=>strtoupper(substr($n,0,1)))->join('');
                        $avatarUrl = $user->profile_photo_url ?? "https://ui-avatars.com/api/?name={$initials}&background=4f46e5&color=fff&size=128&font-size=0.6";
                        @endphp
                        <img src="{{ $avatarUrl }}" alt="Profile" class="profile-img" data-bs-toggle="dropdown" title="Profile Menu">
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#userModal">
                                    <i class="fas fa-user"></i> Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                    data-bs-target="#updateProfileModal">
                                    <i class="fas fa-edit"></i> Update Name
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" id="top-nav-logout-form">
                                    @csrf
                                    <a class="dropdown-item text-danger" href="#"
                                        onclick="event.preventDefault();document.getElementById('top-nav-logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </div>


                </div>
            </nav>

            <main class="main-content">
                @yield('content')
            </main>
        </div>

        {{-- Mobile Backdrop --}}
        <div class="mobile-backdrop d-md-none" id="mobileBackdrop"></div>
    </div>

    {{-- Modals remain the same --}}
    @foreach (['user' => 'User Profile', 'settings' => 'Settings', 'notifications' => 'Notifications'] as $id => $title)
    <div class="modal fade" id="{{ $id }}Modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($id === 'user')
                    <div class="text-center mb-4">
                        <img src="{{ $avatarUrl }}" alt="User Avatar"
                            class="rounded-circle mb-3 profile-img-lg shadow-lg"
                            style="width: 100px; height: 100px; object-fit: cover;">
                        <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
                        <p class="text-muted">{{ auth()->user()->email }}</p>
                    </div>
                    <ul class="list-unstyled">
                        <li class="d-flex align-items-center mb-2">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            <span class="text-muted">Joined:</span>
                            <span class="ms-auto">{{ auth()->user()->created_at->format('M d, Y') }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <i class="fas fa-id-card me-2 text-primary"></i>
                            <span class="text-muted">User ID:</span>
                            <span class="ms-auto">{{ auth()->user()->id }}</span>
                        </li>
                        @if (auth()->user()->last_login_at)
                        <li class="d-flex align-items-center">
                            <i class="fas fa-clock me-2 text-primary"></i>
                            <span class="text-muted">Last Login:</span>
                            <span class="ms-auto">{{ auth()->user()->last_login_at->diffForHumans() }}</span>
                        </li>
                        @endif
                    </ul>
                    @else
                    <p>{{ $title }} content goes here.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updateProfileModal" tabindex="-1" aria-labelledby="updateProfileModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateProfileModalLabel">Update Name</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body text-center">
                        @php
                        $user = auth()->user();
                        $name = $user->name;
                        $initials = collect(explode(' ', $name))->map(fn($n)=>strtoupper(substr($n,0,1)))->join('');
                        $avatarUrl = $user->profile_photo_url ?? "https://ui-avatars.com/api/?name={$initials}&background=4f46e5&color=fff&size=128&font-size=0.6";
                        @endphp
                        <img src="{{ $avatarUrl }}" alt="Avatar"
                            class="rounded-circle mb-3 profile-img-lg shadow-lg"
                            style="width:100px; height:100px; object-fit:cover;">

                        <div class="mb-3">
                            <label for="name" class="form-label text-start d-block">Name</label>
                            <input type="text" name="name" class="form-control" id="name"
                                value="{{ $user->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label text-start d-block">Email</label>
                            <input type="email" class="form-control" id="email" value="{{ $user->email }}"
                                readonly>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        class DashboardController {
            constructor() {
                document.addEventListener('DOMContentLoaded', this.init.bind(this));
            }

            init() {
                this.setupSidebarToggle();
                this.setupScrollEffects();
                this.hideLoader();
            }

            // Hides the splash screen
            hideLoader() {
                const pageLoader = document.getElementById('pageLoader');
                if (pageLoader) {
                    pageLoader.classList.add('hidden');
                    // Remove from DOM after transition
                    setTimeout(() => pageLoader.remove(), 500);
                }
            }

            setupSidebarToggle() {
                const sidebarToggle = document.getElementById('sidebarToggle');
                const sidebar = document.getElementById('sidebar');
                const backdrop = document.getElementById('mobileBackdrop');

                if (!sidebarToggle) return;

                const isMobile = () => window.innerWidth <= 768;

                // Load saved mini state only on desktop
                if (!isMobile() && localStorage.getItem('sidebarMini') === 'true') {
                    sidebar.classList.add('mini');
                    sidebarToggle.querySelector('i').classList.replace('fa-bars', 'fa-angle-double-left');
                }

                const toggleSidebar = () => {
                    if (isMobile()) {
                        // Mobile: Full open/close (toggles 'active' class)
                        const isActive = sidebar.classList.toggle('active');
                        document.body.classList.toggle('sidebar-open', isActive);
                        backdrop.classList.toggle('show', isActive);
                    } else {
                        // Desktop: Full/Mini mode (toggles 'mini' class)
                        const isMini = sidebar.classList.toggle('mini');
                        localStorage.setItem('sidebarMini', isMini);

                        // Change icon for Mini mode
                        const icon = sidebarToggle.querySelector('i');
                        if (isMini) {
                            icon.classList.replace('fa-bars', 'fa-angle-double-left');
                        } else {
                            icon.classList.replace('fa-angle-double-left', 'fa-bars');
                        }
                    }
                };

                // Click handler for both mobile toggle and desktop mini-mode
                sidebarToggle.addEventListener('click', toggleSidebar);

                // Backdrop click closes mobile sidebar
                backdrop.addEventListener('click', () => {
                    if (isMobile()) {
                        toggleSidebar(); // Uses toggleSidebar to close it
                    }
                });

                // Handle resize: ensure classes are correct on mobile/desktop switch
                window.addEventListener('resize', () => {
                    if (window.innerWidth > 768) {
                        // Desktop view
                        sidebar.classList.remove('active');
                        document.body.classList.remove('sidebar-open');
                        backdrop.classList.remove('show');

                        // Restore desktop mini state if saved
                        if (localStorage.getItem('sidebarMini') === 'true') {
                            sidebar.classList.add('mini');
                            sidebarToggle.querySelector('i').classList.replace('fa-bars', 'fa-angle-double-left');
                        } else {
                            sidebar.classList.remove('mini');
                            sidebarToggle.querySelector('i').classList.replace('fa-angle-double-left', 'fa-bars');
                        }
                    } else {
                        // Mobile view: ensure mini class is off
                        sidebar.classList.remove('mini');
                        sidebarToggle.querySelector('i').classList.replace('fa-angle-double-left', 'fa-bars');
                    }
                });
            }

            setupScrollEffects() {
                const topNav = document.querySelector('.top-nav');
                if (!topNav) return;

                let lastScrollTop = 0;

                window.addEventListener('scroll', () => {
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                    if (scrollTop > lastScrollTop && scrollTop > 100) {
                        // Scrolling down, hide nav
                        topNav.style.transform = 'translateY(-100%)';
                    } else {
                        // Scrolling up, show nav
                        topNav.style.transform = 'translateY(0)';
                    }

                    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
                });
            }
        }

        // Initialize the controller
        new DashboardController();
    </script>
</body>

</html>