<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel | Panatomics')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #fafaf9;
            color: #1c1917;
        }

        .heading-font { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ================================================================
           SIDEBAR — Dark base + Orange + White accents
        ================================================================ */
        .sidebar {
            background: linear-gradient(180deg, #171412 0%, #1c1917 100%);
            border-right: 1px solid rgba(255,255,255,.05);
            transition: width .28s cubic-bezier(.4,0,.2,1);
        }

        .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(251,146,60,.2) transparent;
        }
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(251,146,60,.2);
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(251,146,60,.4);
        }

        /* ---------- Collapsed state ---------- */
        .sidebar.collapsed { width: 76px; }
        .sidebar.collapsed .menu-label,
        .sidebar.collapsed .menu-title,
        .sidebar.collapsed .menu-arrow,
        .sidebar.collapsed .menu-badge,
        .sidebar.collapsed .brand-text,
        .sidebar.collapsed .profile-info,
        .sidebar.collapsed .profile-logout,
        .sidebar.collapsed .search-wrap { display: none; }

        .sidebar.collapsed .menu-button {
            justify-content: center;
            padding: 10px;
        }

        .sidebar.collapsed .menu-icon { margin: 0; }

        .sidebar.collapsed .submenu { display: none !important; }

        .sidebar.collapsed .sidebar-logo { justify-content: center; padding-left: 0; padding-right: 0; }

        .sidebar.collapsed .profile-card { padding: 8px; display: flex; justify-content: center; }

        /* ---------- Section title ---------- */
        .menu-title {
            padding: 18px 16px 8px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: #78716c;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity .2s ease;
        }

        /* ---------- Base menu item ---------- */
        .menu-button {
            position: relative;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 12px;
            margin-bottom: 2px;
            border-radius: 9px;
            color: #a8a29e;
            font-size: 13px;
            font-weight: 500;
            transition: color .18s ease, background .18s ease;
            text-decoration: none;
            cursor: pointer;
            border: none;
            background: transparent;
            text-align: left;
            white-space: nowrap;
            overflow: hidden;
        }

        .menu-button:hover {
            color: #fff;
            background: rgba(255,255,255,.06);
        }

        /* Active — orange + white glow */
        .menu-button.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(249,115,22,.22), rgba(249,115,22,.05));
            box-shadow:
                inset 0 1px 0 rgba(255,255,255,.06),
                0 4px 16px rgba(249,115,22,.10);
        }

        /* NO line — sirf soft glow */
        .menu-button.active::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 9px;
            background: radial-gradient(circle at 0% 50%, rgba(251,146,60,.28), transparent 65%);
            pointer-events: none;
        }

        /* Orange dot indicator on active icon */
        .menu-button.active .menu-icon::after {
            content: "";
            position: absolute;
            right: -3px;
            top: -3px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #fb923c;
            box-shadow: 0 0 8px rgba(251,146,60,.9);
        }

        /* ---------- Icon ---------- */
        .menu-icon {
            position: relative;
            z-index: 1;
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #78716c;
            transition: color .18s ease;
        }

        .menu-icon svg {
            width: 17px;
            height: 17px;
            stroke-width: 1.9;
        }

        .menu-button:hover .menu-icon { color: #fb923c; }
        .menu-button.active .menu-icon { color: #fb923c; }

        /* ---------- Label ---------- */
        .menu-label {
            position: relative;
            z-index: 1;
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ---------- Arrow ---------- */
        .menu-arrow {
            position: relative;
            z-index: 1;
            flex-shrink: 0;
            width: 14px;
            height: 14px;
            color: #57534e;
            transition: transform .25s ease, color .18s ease;
        }

        .menu-button:hover .menu-arrow { color: #a8a29e; }
        .menu-button.open .menu-arrow { transform: rotate(180deg); color: #fb923c; }

        /* ---------- Badge ---------- */
        .menu-badge {
            position: relative;
            z-index: 1;
            font-size: 9.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #fff;
            letter-spacing: .03em;
            line-height: 1.4;
            box-shadow: 0 2px 6px rgba(249,115,22,.35);
        }

        .menu-badge.warn {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #1c1917;
        }

        .menu-badge.danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        /* ---------- Submenu — NO LINE, clean indent, WHITE active ---------- */
        .submenu {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-height .32s cubic-bezier(.4,0,.2,1), opacity .22s ease;
        }

        .submenu.open {
            max-height: 700px;
            opacity: 1;
        }

        .submenu-inner {
            margin: 2px 0 8px 22px;
            padding: 0;
            border: none;
        }

        .submenu a {
            display: block;
            padding: 7px 14px;
            margin-bottom: 1px;
            border-radius: 7px;
            color: #78716c;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: color .15s ease, background .15s ease, padding-left .15s ease;
        }

        .submenu a:hover {
            color: #fff;
            background: rgba(255,255,255,.05);
            padding-left: 18px;
        }

        /* Active submenu — WHITE text + subtle orange bg */
        .submenu a.active {
            color: #fff;
            background: rgba(249,115,22,.12);
            font-weight: 600;
        }

        /* ---------- Search ---------- */
        .search-wrap {
            padding: 12px 12px 4px;
            transition: opacity .2s ease;
        }

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-box svg {
            position: absolute;
            left: 10px;
            width: 14px;
            height: 14px;
            color: #57534e;
            pointer-events: none;
            transition: color .15s ease;
        }

        .search-box input {
            width: 100%;
            padding: 8px 10px 8px 32px;
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 8px;
            color: #e7e5e4;
            font-size: 12px;
            font-family: inherit;
            outline: none;
            transition: all .18s ease;
        }

        .search-box input::placeholder { color: #57534e; }

        .search-box input:focus {
            border-color: rgba(249,115,22,.5);
            background: rgba(249,115,22,.06);
            box-shadow: 0 0 0 3px rgba(249,115,22,.10);
        }

        .search-box input:focus + svg { color: #fb923c; }

        /* ---------- Profile ---------- */
        .profile-card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 12px;
            padding: 10px;
            transition: all .2s ease;
        }

        .profile-card:hover {
            background: rgba(255,255,255,.06);
            border-color: rgba(249,115,22,.25);
        }

        /* ---------- Collapse toggle button ---------- */
        .collapse-btn {
            position: absolute;
            right: -12px;
            top: 88px;
            z-index: 60;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #292524;
            border: 1px solid rgba(255,255,255,.08);
            color: #a8a29e;
            cursor: pointer;
            transition: all .2s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,.4);
        }

        .collapse-btn:hover {
            color: #fff;
            background: #f97316;
            border-color: #fb923c;
            transform: scale(1.08);
        }

        .collapse-btn svg { transition: transform .3s ease; }

        .sidebar.collapsed .collapse-btn svg { transform: rotate(180deg); }

        /* ---------- Tooltip (collapsed mode) ---------- */
        .sidebar.collapsed .menu-button::after {
            content: attr(data-tooltip);
            position: absolute;
            left: calc(100% + 12px);
            top: 50%;
            transform: translateY(-50%) scale(.95);
            padding: 6px 10px;
            background: #292524;
            color: #fff;
            font-size: 12px;
            font-weight: 500;
            border-radius: 6px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity .18s ease, transform .18s ease;
            box-shadow: 0 8px 24px rgba(0,0,0,.5);
            border: 1px solid rgba(249,115,22,.25);
            z-index: 100;
        }

        .sidebar.collapsed .menu-button:hover::after {
            opacity: 1;
            transform: translateY(-50%) scale(1);
        }

        /* ---------- Mobile ---------- */
        .mobile-overlay { transition: opacity .25s ease; }

        @media (max-width: 1023px) {
            .sidebar-mobile {
                transform: translateX(-100%);
                transition: transform .3s ease;
            }
            .sidebar-mobile.show { transform: translateX(0); }
            .collapse-btn { display: none; }
            .sidebar.collapsed { width: 280px; }
            .sidebar.collapsed .menu-label,
            .sidebar.collapsed .menu-title,
            .sidebar.collapsed .menu-arrow,
            .sidebar.collapsed .menu-badge,
            .sidebar.collapsed .brand-text,
            .sidebar.collapsed .profile-info,
            .sidebar.collapsed .profile-logout,
            .sidebar.collapsed .search-wrap { display: block; }
            .sidebar.collapsed .menu-button { justify-content: flex-start; padding: 9px 12px; }
            .sidebar.collapsed .submenu { display: block !important; }
        }

        /* ================================================================
           MAIN CONTENT — White + Orange
        ================================================================ */
        .main-content { transition: margin-left .28s cubic-bezier(.4,0,.2,1); }

        main .form-section,
        main .lead-form-card,
        main .card {
            background: #fff;
            border: 1px solid #f5f5f4;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(28,25,23,.04);
            margin-bottom: 20px;
        }

        main .form-section,
        main .lead-form-card { padding: 22px; }

        main form label,
        main .form-label {
            display: block;
            margin-bottom: 7px;
            color: #44403c;
            font-size: 13px;
            font-weight: 600;
        }

        main .form-control,
        main .form-select {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            color: #1c1917;
            background: #fff;
            border: 1px solid #e7e5e4;
            border-radius: 9px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            box-shadow: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        main textarea.form-control { min-height: 110px; resize: vertical; }

        main .form-control:focus,
        main .form-select:focus {
            border-color: #fb923c;
            outline: 0;
            box-shadow: 0 0 0 3px rgba(249,115,22,.12);
        }

        main .btn {
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
            transition: all .15s ease;
        }

        main .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #f97316, #ea580c);
            border-color: #f97316;
            box-shadow: 0 4px 12px rgba(249,115,22,.25);
        }

        main .btn-primary:hover {
            background: linear-gradient(135deg, #ea580c, #c2410c);
            border-color: #ea580c;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(249,115,22,.35);
        }

        main .table { vertical-align: middle; }

        @media (max-width: 767px) {
            main .form-section,
            main .lead-form-card { padding: 16px; }
        }
    </style>
</head>

<body>

<div class="min-h-screen">

    {{-- Mobile overlay --}}
    <div id="overlay"
         onclick="closeSidebar()"
         class="mobile-overlay fixed inset-0 z-40 hidden bg-stone-950/60 backdrop-blur-sm lg:hidden">
    </div>

    {{-- ============ SIDEBAR ============ --}}
    <aside id="sidebar"
           class="sidebar sidebar-mobile fixed left-0 top-0 z-50 flex h-screen w-[280px] flex-col lg:translate-x-0">

        {{-- Collapse toggle (desktop only) --}}
        <button type="button"
                onclick="toggleCollapse()"
                class="collapse-btn hidden lg:flex"
                title="Toggle sidebar">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </button>

        {{-- Logo --}}
        <div class="sidebar-logo flex h-[72px] shrink-0 items-center border-b border-white/[0.05] px-5">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-orange-500 to-orange-600 text-sm font-bold text-white shadow-lg shadow-orange-500/25">
                    P
                </div>
                <div class="brand-text">
                    <h1 class="heading-font text-[14px] font-bold text-white leading-tight tracking-tight">
                        Panatomics
                    </h1>
                    <p class="text-[9.5px] uppercase tracking-[.16em] text-stone-500 mt-0.5">
                        Agency Platform
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeSidebar()"
                    class="ml-auto flex h-8 w-8 items-center justify-center rounded-lg text-stone-400 hover:bg-white/10 hover:text-white lg:hidden">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Search --}}
        <div class="search-wrap">
            <div class="search-box">
                <input type="text" id="sidebarSearch" placeholder="Search menu...">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>
            </div>
        </div>

        {{-- Navigation --}}
        <div class="sidebar-scroll flex-1 overflow-y-auto px-3 py-2" id="sidebarNav">

            {{-- Overview --}}
            <div class="menu-section">
                <div class="menu-title">Overview</div>

                <a href="{{ url('/dashboard') }}"
                   data-tooltip="Dashboard"
                   class="menu-button">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="9" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="5" rx="1.5"/>
                            <rect x="14" y="12" width="7" height="9" rx="1.5"/>
                            <rect x="3" y="16" width="7" height="5" rx="1.5"/>
                        </svg>
                    </span>
                    <span class="menu-label">Dashboard</span>
                </a>
            </div>

            {{-- Master --}}
            <div class="menu-section">
                <div class="menu-title">Master</div>

                <button type="button"
                        onclick="toggleMenu('userMenu', this)"
                        data-tooltip="User Management"
                        class="menu-button"
                        aria-expanded="false">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </span>
                    <span class="menu-label">User Management</span>
                    <svg class="menu-arrow" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div id="userMenu" class="submenu">
                    <div class="submenu-inner">
                        <a href="{{ url('/admin/users') }}">All Users</a>
                        <a href="{{ url('/admin/users/create') }}">Create User</a>
                    </div>
                </div>
            </div>

            {{-- Business --}}
            <div class="menu-section">
                <div class="menu-title">Business</div>

                {{-- Leads --}}
                <button type="button"
                        onclick="toggleMenu('leadMenu', this)"
                        data-tooltip="Leads"
                        class="menu-button"
                        aria-expanded="false">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="m19 9-5 5-4-4-3 3"/>
                        </svg>
                    </span>
                    <span class="menu-label">Leads</span>
                    <span class="menu-badge">12</span>
                    <svg class="menu-arrow" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div id="leadMenu" class="submenu">
                    <div class="submenu-inner">
                        <a href="{{ url('/admin/leads') }}">All Leads</a>
                        <a href="{{ url('/admin/leads/create') }}">Create Lead</a>
                        <a href="{{ url('/admin/leads/sources') }}">Lead Sources</a>
                    </div>
                </div>

                {{-- Projects --}}
                <button type="button"
                        onclick="toggleMenu('projectMenu', this)"
                        data-tooltip="Projects"
                        class="menu-button" aria-expanded="false">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                        </svg>
                    </span>
                    <span class="menu-label">Projects</span>
                    <svg class="menu-arrow" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div id="projectMenu" class="submenu">
                 <div class="submenu-inner">
    <a href="{{ route('admin.projects.index') }}">All Projects</a>
    <a href="{{ route('admin.projects.create') }}">Create Project</a>
</div>
                </div>

                {{-- Invoices --}}
                <button type="button"
                        onclick="toggleMenu('invoiceMenu', this)"
                        data-tooltip="Invoices"
                        class="menu-button" aria-expanded="false">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <path d="M2 10h20"/>
                        </svg>
                    </span>
                    <span class="menu-label">Invoices</span>
                    <span class="menu-badge warn">3</span>
                    <svg class="menu-arrow" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div id="invoiceMenu" class="submenu">
                    <div class="submenu-inner">
                        <a href="{{ url('/admin/invoices') }}">All Invoices</a>
                        <a href="{{ url('/admin/invoices/create') }}">Create Invoice</a>
                        <a href="{{ url('/admin/invoices/pending') }}">Pending Invoices</a>
                        <a href="{{ url('/admin/invoices/paid') }}">Paid Invoices</a>
                    </div>
                </div>

                {{-- Services --}}
                <button type="button"
                        onclick="toggleMenu('serviceMenu', this)"
                        data-tooltip="Services"
                        class="menu-button" aria-expanded="false">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                        </svg>
                    </span>
                    <span class="menu-label">Services</span>
                    <svg class="menu-arrow" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div id="serviceMenu" class="submenu">
                    <div class="submenu-inner">
                        <a href="{{ url('/admin/services') }}">All Services</a>
                        <a href="{{ url('/admin/services/categories') }}">Service Categories</a>
                        <a href="{{ url('/admin/services/pricing') }}">Pricing Plans</a>
                        <a href="{{ url('/admin/services/packages') }}">Packages</a>
                    </div>
                </div>
            </div>

            {{-- Analytics --}}
            <div class="menu-section">
                <div class="menu-title">Analytics</div>

                <button type="button"
                        onclick="toggleMenu('reportMenu', this)"
                        data-tooltip="Reports & Analytics"
                        class="menu-button" aria-expanded="false">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <rect x="7" y="12" width="3" height="6" rx="1"/>
                            <rect x="12" y="8" width="3" height="10" rx="1"/>
                            <rect x="17" y="5" width="3" height="13" rx="1"/>
                        </svg>
                    </span>
                    <span class="menu-label">Reports & Analytics</span>
                    <svg class="menu-arrow" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div id="reportMenu" class="submenu">
                    <div class="submenu-inner">
                        <a href="{{ url('/admin/reports') }}">Business Overview</a>
                        <a href="{{ url('/admin/reports/sales') }}">Sales Reports</a>
                        <a href="{{ url('/admin/reports/revenue') }}">Revenue Reports</a>
                        <a href="{{ url('/admin/reports/leads') }}">Lead Analytics</a>
                        <a href="{{ url('/admin/reports/projects') }}">Project Analytics</a>
                    </div>
                </div>
            </div>

            {{-- System --}}
            <div class="menu-section">
                <div class="menu-title">System</div>

                <button type="button"
                        onclick="toggleMenu('settingMenu', this)"
                        data-tooltip="Settings"
                        class="menu-button" aria-expanded="false">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                        </svg>
                    </span>
                    <span class="menu-label">Settings</span>
                    <svg class="menu-arrow" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div id="settingMenu" class="submenu">
                    <div class="submenu-inner">
                        <a href="{{ url('/admin/settings') }}">General Settings</a>
                        <a href="{{ url('/admin/settings/company') }}">Company Profile</a>
                        <a href="{{ url('/admin/settings/notifications') }}">Notifications</a>
                        <a href="{{ url('/admin/settings/security') }}">Security</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- User Profile --}}
        <div class="shrink-0 border-t border-white/[0.05] p-3">
            <div class="profile-card">
                <div class="flex items-center gap-3 justify-center">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-orange-500 to-orange-600 text-xs font-bold text-white shadow-md shadow-orange-500/20">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="profile-info min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-white">
                            {{ auth()->user()->name ?? 'Admin' }}
                        </p>
                        <p class="truncate text-[10px] text-stone-500">
                            {{ auth()->user()->email ?? 'admin@panatomics.com' }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ url('/logout') }}" class="profile-logout mt-3">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 rounded-lg border border-white/[0.08] px-3 py-2 text-xs font-medium text-stone-300 transition hover:border-red-500/30 hover:bg-red-500/5 hover:text-red-400">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ============ MAIN CONTENT ============ --}}
    <main id="mainContent" class="main-content min-h-screen lg:ml-[280px]">

        <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between border-b border-stone-200/80 bg-white/90 px-5 backdrop-blur-xl sm:px-7 lg:px-9">
            <div class="flex items-center gap-3">
                <button type="button" onclick="openSidebar()"
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-stone-200 bg-white text-stone-600 transition hover:border-orange-300 hover:text-orange-600 lg:hidden">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[.12em] text-orange-500">
                        @yield('page-subtitle', 'Overview')
                    </p>
                    <h2 class="heading-font mt-0.5 text-lg font-bold text-stone-900 sm:text-xl">
                        @yield('page-title', 'Dashboard')
                    </h2>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="button"
                        class="hidden sm:flex h-9 w-9 items-center justify-center rounded-xl border border-stone-200 bg-white text-stone-500 hover:border-orange-300 hover:text-orange-600 transition">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                    </svg>
                </button>

                <div class="hidden text-right sm:block">
                    <p class="text-xs font-semibold text-stone-800">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </p>
                    <p class="text-[10px] font-medium uppercase tracking-wider text-orange-500">
                        {{ auth()->user()->role ?? 'admin' }}
                    </p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 text-sm font-bold text-white shadow-md shadow-orange-500/20">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <section class="px-5 py-6 sm:px-7 lg:px-9">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </section>
    </main>
</div>

<script>
(function () {
    'use strict';

    /* ---------- Menu toggle ---------- */
    function toggleMenu(id, button) {
        const menu = document.getElementById(id);
        if (!menu || !button) return;

        const sidebar = document.getElementById('sidebar');
        if (sidebar.classList.contains('collapsed')) return;

        const wasOpen = menu.classList.contains('open');

        // Close ALL submenus
        document.querySelectorAll('.submenu').forEach(m => m.classList.remove('open'));
        document.querySelectorAll('.menu-button').forEach(b => {
            b.classList.remove('open');
            b.setAttribute('aria-expanded', 'false');
        });

        // Open the clicked one (if it was closed)
        if (!wasOpen) {
            menu.classList.add('open');
            button.classList.add('open');
            button.setAttribute('aria-expanded', 'true');
        }
    }

    /* ---------- Mobile sidebar ---------- */
    function openSidebar() {
        document.getElementById('sidebar')?.classList.add('show');
        document.getElementById('overlay')?.classList.remove('hidden');
    }

    function closeSidebar() {
        document.getElementById('sidebar')?.classList.remove('show');
        document.getElementById('overlay')?.classList.add('hidden');
    }

    /* ---------- Collapse (desktop) ---------- */
    function toggleCollapse() {
        const sidebar = document.getElementById('sidebar');
        const main = document.getElementById('mainContent');
        if (!sidebar) return;

        sidebar.classList.toggle('collapsed');

        const isCollapsed = sidebar.classList.contains('collapsed');

        localStorage.setItem('sidebar-collapsed', isCollapsed ? '1' : '0');

        if (window.innerWidth >= 1024) {
            main.style.marginLeft = isCollapsed ? '76px' : '280px';
        }
    }

    /* ---------- Active route detection ----------
       - Refresh par KOI submenu auto-open NAHI hoga
       - Sirf current route ka parent button active hoga (orange bg)
       - Submenu band rahega (user manually click kare tabhi khule)
    ------------------------------------------------ */
    function initializeMenus() {
        const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';

        // STEP 1: Reset all — remove active/open from everything
        document.querySelectorAll('.submenu').forEach(m => m.classList.remove('open'));
        document.querySelectorAll('.menu-button').forEach(b => {
            b.classList.remove('open', 'active');
            b.setAttribute('aria-expanded', 'false');
        });
        document.querySelectorAll('.submenu a').forEach(a => a.classList.remove('active'));

        // STEP 2: Direct link (Dashboard) — active only
        document.querySelectorAll('a.menu-button[href]').forEach(link => {
            try {
                const linkPath = new URL(link.href, window.location.origin)
                    .pathname.replace(/\/+$/, '') || '/';

                if (linkPath === currentPath) {
                    link.classList.add('active');
                }
            } catch (e) {}
        });

        // STEP 3: Submenu links — mark active, but keep parent closed
        document.querySelectorAll('.submenu').forEach(menu => {
            let hasActiveLink = false;

            menu.querySelectorAll('a[href]').forEach(link => {
                const href = link.getAttribute('href');
                if (!href || href === '#') return;

                try {
                    const linkPath = new URL(link.href, window.location.origin)
                        .pathname.replace(/\/+$/, '') || '/';

                    const isActive =
                        linkPath === currentPath ||
                        (linkPath !== '/' && currentPath.startsWith(linkPath + '/'));

                    if (isActive) {
                        link.classList.add('active');
                        hasActiveLink = true;
                    }
                } catch (e) {}
            });

            // Mark parent button active, but DON'T open submenu
            if (hasActiveLink) {
                const btn = document.querySelector('[onclick*="' + menu.id + '"]');
                if (btn) {
                    btn.classList.add('active');
                    btn.setAttribute('aria-expanded', 'false');
                    // NOTE: intentionally NOT adding 'open' class
                }
            }
        });
    }

    /* ---------- Search filter ---------- */
    function initializeSearch() {
        const input = document.getElementById('sidebarSearch');
        if (!input) return;

        input.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();

            // If search cleared → reset everything and re-run active detection
            if (!q) {
                document.querySelectorAll('.menu-section').forEach(s => s.style.display = '');
                document.querySelectorAll('.menu-button').forEach(b => b.style.display = '');
                document.querySelectorAll('.submenu a').forEach(a => a.style.display = '');
                initializeMenus();
                return;
            }

            document.querySelectorAll('.menu-section').forEach(section => {
                let anyVisible = false;

                section.querySelectorAll('.menu-button').forEach(btn => {
                    const label = btn.querySelector('.menu-label');
                    const text = (label ? label.textContent : btn.textContent).toLowerCase();
                    const match = text.includes(q);

                    btn.style.display = match ? '' : 'none';
                    if (match) anyVisible = true;
                });

                section.querySelectorAll('.submenu').forEach(sub => {
                    let subVisible = false;
                    sub.querySelectorAll('a').forEach(a => {
                        const text = a.textContent.toLowerCase();
                        const match = text.includes(q);
                        a.style.display = match ? '' : 'none';
                        if (match) subVisible = true;
                    });

                    if (subVisible) {
                        sub.classList.add('open');
                    } else {
                        sub.classList.remove('open');
                    }
                });

                section.style.display = anyVisible ? '' : 'none';
            });
        });
    }

    /* ---------- Restore collapsed state ---------- */
    function restoreCollapsed() {
        if (window.innerWidth < 1024) return;
        const collapsed = localStorage.getItem('sidebar-collapsed') === '1';
        if (collapsed) {
            document.getElementById('sidebar')?.classList.add('collapsed');
            const main = document.getElementById('mainContent');
            if (main) main.style.marginLeft = '76px';
        }
    }

    /* ---------- Keyboard shortcut (Ctrl/Cmd + B) ---------- */
    function initializeShortcut() {
        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
                e.preventDefault();
                if (window.innerWidth >= 1024) toggleCollapse();
            }
        });
    }

    /* ---------- Resize handler ---------- */
    function initializeResize() {
        let t;
        window.addEventListener('resize', function () {
            clearTimeout(t);
            t = setTimeout(() => {
                const main = document.getElementById('mainContent');
                const sidebar = document.getElementById('sidebar');
                if (window.innerWidth >= 1024) {
                    const collapsed = sidebar.classList.contains('collapsed');
                    main.style.marginLeft = collapsed ? '76px' : '280px';
                } else {
                    main.style.marginLeft = '0';
                }
            }, 100);
        });
    }

    /* ---------- Expose globals ---------- */
    window.toggleMenu = toggleMenu;
    window.openSidebar = openSidebar;
    window.closeSidebar = closeSidebar;
    window.toggleCollapse = toggleCollapse;

    /* ---------- Init ---------- */
    function init() {
        initializeMenus();
        initializeSearch();
        restoreCollapsed();
        initializeShortcut();
        initializeResize();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
