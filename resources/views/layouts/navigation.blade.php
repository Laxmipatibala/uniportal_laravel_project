<nav x-data="{ mobileOpen: false, profileOpen: false }" class="uniportal-nav">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

        .uniportal-nav {
            font-family: 'DM Sans', sans-serif;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 62px;
        }

        /* Brand */
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .nav-brand-logo {
            width: 34px;
            height: 34px;
            background: #0f172a;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.5px;
        }
        .nav-brand-name {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.3px;
        }

        /* Desktop nav links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 2px;
            margin: 0 1.5rem;
        }
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .nav-link:hover {
            background: #f8fafc;
            color: #0f172a;
            border-color: #e2e8f0;
        }
        .nav-link.active {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 600;
            border-color: #e2e8f0;
        }
        .nav-link svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }
        .nav-link-badge {
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            border-radius: 99px;
            min-width: 17px;
            height: 17px;
            padding: 0 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Admin link special style */
        .nav-link.admin-link {
            background: #faf5ff;
            color: #7c3aed;
            border-color: #ede9fe;
        }
        .nav-link.admin-link:hover {
            background: #ede9fe;
            color: #6d28d9;
            border-color: #ddd6fe;
        }
        .nav-link.admin-link.active {
            background: #ede9fe;
            color: #6d28d9;
            border-color: #ddd6fe;
        }

        /* Right side */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        /* Auth buttons (logged out) */
        .btn-login {
            padding: 7px 16px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            background: #fff;
            transition: all 0.15s;
        }
        .btn-login:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .btn-register {
            padding: 7px 16px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            background: #0f172a;
            border: 1px solid #0f172a;
            transition: all 0.15s;
        }
        .btn-register:hover {
            background: #1e293b;
            border-color: #1e293b;
        }

        /* Profile dropdown */
        .profile-wrap {
            position: relative;
            z-index: 60;
        }
        .profile-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 10px 5px 5px;
            border-radius: 11px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.15s;
            font-family: 'DM Sans', sans-serif;
        }
        .profile-btn:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }
        .profile-avatar {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #0f172a;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .profile-name {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .profile-role {
            font-size: 10.5px;
            color: #94a3b8;
            display: block;
            margin-top: -1px;
            text-align: left;
            text-transform: capitalize;
        }
        .profile-chevron {
            width: 14px;
            height: 14px;
            color: #94a3b8;
            transition: transform 0.2s ease;
            flex-shrink: 0;
        }
        .profile-chevron.rotated { transform: rotate(180deg); }

        /* Dropdown */
        .profile-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            min-width: 210px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1), 0 2px 8px rgba(0,0,0,0.06);
            overflow: hidden;
            z-index: 100;
            display: none;
        }
        .profile-dropdown.show {
            display: block;
        }
        .dropdown-header {
            padding: 12px 14px 10px;
            background: #f8fafc;
            border-bottom: 1px solid #f1f5f9;
        }
        .dropdown-header-name {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
        }
        .dropdown-header-email {
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 1px;
        }
        .dropdown-header-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 6px;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 99px;
        }
        .status-approved { background: #f0fdf4; color: #16a34a; }
        .status-pending  { background: #fffbeb; color: #d97706; }
        .status-rejected { background: #fef2f2; color: #dc2626; }
        .status-dot-sm {
            width: 5px; height: 5px; border-radius: 50%;
            display: inline-block;
        }
        .status-approved .status-dot-sm { background: #22c55e; }
        .status-pending  .status-dot-sm { background: #f59e0b; }
        .status-rejected .status-dot-sm { background: #ef4444; }

        .dropdown-section { padding: 6px; }
        .dropdown-sep {
            height: 1px;
            background: #f1f5f9;
            margin: 0;
        }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 10px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            transition: all 0.12s;
            width: 100%;
            border: none;
            background: none;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            text-align: left;
        }
        .dropdown-item:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .dropdown-item.danger:hover {
            background: #fef2f2;
            color: #dc2626;
        }
        .dropdown-item svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            color: #94a3b8;
        }
        .dropdown-item:hover svg { color: inherit; }
        .dropdown-item.danger:hover svg { color: #dc2626; }

        /* Divider */
        .nav-divider {
            width: 1px;
            height: 22px;
            background: #e2e8f0;
        }

        /* Mobile toggle */
        .mobile-toggle {
            display: none;
            padding: 7px;
            border-radius: 9px;
            background: none;
            border: 1px solid #e2e8f0;
            color: #64748b;
            cursor: pointer;
            transition: all 0.15s;
        }
        .mobile-toggle:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .mobile-toggle svg { width: 18px; height: 18px; display: block; }

        /* Mobile menu */
        .mobile-menu {
            background: #fff;
            border-top: 1px solid #f1f5f9;
            padding: 10px 1rem 1rem;
            display: none;
        }
        .mobile-menu.open { display: block; }

        .mobile-user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 10px 12px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 8px;
        }
        .mobile-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #0f172a;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mobile-user-name { font-size: 14px; font-weight: 700; color: #0f172a; }
        .mobile-user-email { font-size: 11.5px; color: #94a3b8; margin-top: 1px; }

        .mobile-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 10px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            transition: all 0.12s;
        }
        .mobile-link:hover, .mobile-link.active {
            background: #f1f5f9;
            color: #0f172a;
        }
        .mobile-link svg { width: 17px; height: 17px; flex-shrink: 0; }
        .mobile-link.admin-link { color: #7c3aed; }
        .mobile-link.admin-link:hover { background: #faf5ff; }

        .mobile-logout {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 10px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            color: #ef4444;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            width: 100%;
            text-align: left;
            transition: all 0.12s;
        }
        .mobile-logout:hover { background: #fef2f2; }
        .mobile-logout svg { width: 17px; height: 17px; }

        .mobile-auth-row {
            display: flex;
            gap: 8px;
            padding: 6px 0;
        }
        .mobile-auth-row .btn-login,
        .mobile-auth-row .btn-register {
            flex: 1;
            text-align: center;
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .mobile-toggle { display: flex; align-items: center; }
            .profile-name, .profile-role { display: none; }
            .nav-divider { display: none; }
        }
    </style>

    <div class="nav-container">

        {{-- Brand --}}
        <a href="/" class="nav-brand">
            <div class="nav-brand-logo">{{ strtoupper(substr(($site_name ?? 'U'),0,1)) }}</div>
            <span class="nav-brand-name">{{ $site_name ?? 'UniPortal' }}</span>
        </a>

        {{-- Desktop Links --}}
        <div class="nav-links">
            @auth

                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                @if(Auth::user()->approval_status === 'approved')

                    <a href="{{ route('discover.events') }}"
                       class="nav-link {{ request()->routeIs('discover.events') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                        </svg>
                        Discover Events
                    </a>

                    @if(Auth::user()->isEventOrganizer())
                        <a href="{{ route('events.index') }}"
                           class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            My Events
                        </a>
                    @endif

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link admin-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Admin Panel
                        </a>
                    @endif

                @endif

            @endauth
        </div>

        {{-- Right side --}}
        <div class="nav-right">

            @auth

                {{-- Profile dropdown --}}
                <div class="profile-wrap" x-data="{ open: false }">
                    <button id="profileDropdownToggle" class="profile-btn" aria-expanded="false" @click="open = !open" @click.outside="open = false">
                        <div class="profile-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div>
                            <span class="profile-name">{{ Auth::user()->name }}</span>
                            <span class="profile-role">{{ Auth::user()->role }}</span>
                        </div>
                        <svg class="profile-chevron" :class="{ 'rotated': open }"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="profileDropdownMenu" class="profile-dropdown"
                         x-show="open"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1">

                        {{-- Header --}}
                        <div class="dropdown-header">
                            <div class="dropdown-header-name">{{ Auth::user()->name }}</div>
                            <div class="dropdown-header-email">{{ Auth::user()->email }}</div>
                            <div>
                                @php $status = Auth::user()->approval_status ?? 'pending'; @endphp
                                <span class="dropdown-header-status status-{{ $status }}">
                                    <span class="status-dot-sm"></span>
                                    {{ ucfirst($status) }}
                                </span>
                            </div>
                        </div>

                        {{-- Menu items --}}
                        <div class="dropdown-section">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                My Profile
                            </a>
                            <a href="{{ route('dashboard') }}" class="dropdown-item">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                Dashboard
                            </a>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="dropdown-item"
                                   style="color:#7c3aed;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                                         style="color:#7c3aed;">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    Admin Panel
                                </a>
                            @endif
                        </div>

                        <div class="dropdown-sep"></div>

                        <div class="dropdown-section">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item danger">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>

                    </div>
                </div>

            @else

                <a href="/login" class="btn-login">Login</a>
                <a href="/register" class="btn-register">Register</a>

            @endauth

            {{-- Mobile toggle --}}
            <button class="mobile-toggle" @click="mobileOpen = !mobileOpen" aria-label="Toggle menu">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round"
                          d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

        </div>
    </div>

    {{-- Mobile menu --}}
    <div class="mobile-menu" :class="{ 'open': mobileOpen }">

        @auth

            {{-- User card --}}
            <div class="mobile-user-card">
                <div class="mobile-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div>
                    <div class="mobile-user-name">{{ Auth::user()->name }}</div>
                    <div class="mobile-user-email">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
               class="mobile-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            @if(Auth::user()->approval_status === 'approved')

                <a href="{{ route('discover.events') }}"
                   class="mobile-link {{ request()->routeIs('discover.events') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                    Discover Events
                </a>

                @if(Auth::user()->isEventOrganizer())
                    <a href="{{ route('events.index') }}"
                       class="mobile-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        My Events
                    </a>
                @endif

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="mobile-link admin-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Admin Panel
                    </a>
                @endif

            @endif

            <a href="{{ route('profile.edit') }}" class="mobile-link">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                My Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="mobile-logout">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Sign Out
                </button>
            </form>

        @else

            <div class="mobile-auth-row">
                <a href="/login" class="btn-login">Login</a>
                <a href="/register" class="btn-register">Register</a>
            </div>

        @endauth

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('profileDropdownToggle');
            const menu = document.getElementById('profileDropdownMenu');
            if (!toggle || !menu) return;

            toggle.addEventListener('click', function (event) {
                menu.classList.toggle('show');
                const expanded = menu.classList.contains('show');
                toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            });

            document.addEventListener('click', function (event) {
                if (!toggle.contains(event.target) && !menu.contains(event.target)) {
                    if (menu.classList.contains('show')) {
                        menu.classList.remove('show');
                        toggle.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        });
    </script>

</nav>