
@extends('layouts.admin')

@section('title', 'Admin Dashboard | Panatomics')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview')

@section('content')

<style>
    .dashboard-wrapper {
        --primary: #4f46e5;
        --muted: #64748b;
        color: #0f172a;
        animation: dashboardFade .4s ease-out;
    }

    .dashboard-wrapper *,
    .dashboard-wrapper *::before,
    .dashboard-wrapper *::after {
        box-sizing: border-box;
    }

    .dashboard-welcome {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 28px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(115deg, #312e81, #4f46e5 58%, #818cf8);
        box-shadow: 0 12px 32px rgba(79, 70, 229, .15);
    }

    .dashboard-welcome::before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 230px;
        height: 230px;
        right: -50px;
        top: -135px;
        border: 1px solid rgba(255,255,255,.17);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(255,255,255,.04),
                    0 0 0 50px rgba(255,255,255,.025);
        pointer-events: none;
    }

    .dashboard-welcome::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 110px;
        height: 110px;
        right: 145px;
        bottom: -85px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        pointer-events: none;
    }

    .welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        color: #e0e7ff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .welcome-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #6ee7b7;
        box-shadow: 0 0 0 4px rgba(110,231,183,.15);
    }

    .welcome-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 12px;
        background: rgba(255,255,255,.1);
        color: #fff;
        font-size: 11px;
        font-weight: 600;
    }

    .welcome-description {
        max-width: 520px;
        margin-top: 9px;
        color: rgba(255,255,255,.78);
        font-size: 12px;
        line-height: 1.9;
    }

    .welcome-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 15px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 11px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: background .2s, transform .2s;
    }

    .welcome-button:hover {
        background: rgba(255,255,255,.23);
        transform: translateY(-2px);
    }

    .dashboard-card {
        min-width: 0;
        border: 1px solid #e9edf5;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(15,23,42,.025);
        transition: border-color .25s, box-shadow .25s, transform .25s;
    }

    .dashboard-card:hover {
        border-color: #dce3f0;
        box-shadow: 0 12px 28px rgba(15,23,42,.055);
    }

    .stat-card {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 20px;
    }

    .stat-card::after {
        position: absolute;
        z-index: -1;
        right: -32px;
        bottom: -48px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: var(--soft);
        content: "";
        opacity: .7;
        transition: transform .3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--accent);
    }

    .stat-card:hover::after {
        transform: scale(1.2);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .stat-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 650;
    }

    .stat-icon {
        display: flex;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: var(--soft);
        color: var(--accent);
        font-size: 20px;
        transition: transform .25s;
    }

    .stat-card:hover .stat-icon {
        transform: rotate(-5deg) scale(1.08);
    }

    .stat-number {
        margin-top: 21px;
        color: #0f172a;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -1px;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .stat-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 13px;
    }

    .stat-description {
        color: #94a3b8;
        font-size: 10px;
    }

    .stat-tag {
        padding: 5px 8px;
        border-radius: 7px;
        background: var(--soft);
        color: var(--accent);
        font-size: 9px;
        font-weight: 800;
    }

    .section-title {
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.3px;
    }

    .section-description {
        margin-top: 5px;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.7;
    }

    .dashboard-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        flex-shrink: 0;
        padding: 9px 12px;
        border-radius: 10px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        transition: background .2s, transform .2s;
    }

    .dashboard-link:hover {
        background: #e0e7ff;
        transform: translateY(-1px);
    }

    .primary-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 16px;
        border-radius: 11px;
        background: #4f46e5;
        color: #fff;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        box-shadow: 0 5px 12px rgba(79,70,229,.15);
        transition: transform .2s, background .2s, box-shadow .2s;
    }

    .primary-button:hover {
        transform: translateY(-2px);
        background: #4338ca;
        box-shadow: 0 8px 18px rgba(79,70,229,.2);
    }

    .secondary-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        background: #fff;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: border-color .2s, color .2s, background .2s;
    }

    .secondary-button:hover {
        border-color: #c7d2fe;
        background: #f8faff;
        color: #4f46e5;
    }

    .empty-icon {
        display: flex;
        width: 65px;
        height: 65px;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 1px solid #e0e7ff;
        border-radius: 19px;
        background: linear-gradient(135deg, #eef2ff, #f5f3ff);
        color: #4f46e5;
        font-size: 30px;
        box-shadow: 0 8px 20px rgba(79,70,229,.08);
    }

    .quick-action {
        display: flex;
        width: 100%;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px solid #edf0f6;
        border-radius: 13px;
        background: #fff;
        text-align: left;
        text-decoration: none;
        transition: border-color .2s, background .2s, transform .2s,
                    box-shadow .2s;
    }

    .quick-action:hover {
        transform: translateX(3px);
        border-color: #c7d2fe;
        background: #f8faff;
        box-shadow: 0 5px 14px rgba(15,23,42,.035);
    }

    .quick-icon {
        display: flex;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 18px;
        transition: transform .2s;
    }

    .quick-action:hover .quick-icon {
        transform: scale(1.08);
    }

    .quick-title {
        color: #1e293b;
        font-size: 11px;
        font-weight: 800;
    }

    .quick-description {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 10px;
        line-height: 1.5;
    }

    .quick-arrow {
        margin-left: auto;
        color: #cbd5e1;
        transition: transform .2s, color .2s;
    }

    .quick-action:hover .quick-arrow {
        transform: translateX(3px);
        color: #4f46e5;
    }

    .dashboard-divider {
        height: 1px;
        margin: 20px 0;
        border: 0;
        background: #f1f5f9;
    }

    .dashboard-tip {
        border: 1px solid #e0e7ff;
        border-radius: 13px;
        background: #f5f7ff;
        padding: 14px;
    }

    .dashboard-tip p {
        font-size: 10px;
        line-height: 1.8;
        color: #6366a5;
    }

    .dashboard-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid #e9edf5;
        padding-top: 17px;
        color: #94a3b8;
        font-size: 10px;
    }

    .status-indicator {
        display: inline-block;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 4px #d1fae5;
    }

    .dashboard-wrapper a:focus-visible {
        outline: 3px solid rgba(99,102,241,.4);
        outline-offset: 3px;
    }

    @keyframes dashboardFade {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 640px) {
        .dashboard-welcome {
            padding: 21px 18px;
            border-radius: 17px;
        }

        .stat-card {
            padding: 16px;
            border-radius: 15px;
        }

        .stat-number {
            font-size: 26px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-wrapper *,
        .dashboard-wrapper *::before,
        .dashboard-wrapper *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="dashboard-wrapper space-y-6">

    {{-- Welcome Banner --}}
    <section class="dashboard-welcome">
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-5">
            <div>
                <div class="welcome-label">
                    <span class="welcome-dot"></span>
                    ADMIN WORKSPACE
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Good morning, {{ auth()->user()->name ?? 'Admin' }}!
                </h1>

                <p class="welcome-description">
                    Welcome back to Panatomics. Manage your leads, clients,
                    projects and business performance from one place.
                </p>
            </div>

            <div class="flex flex-col items-start gap-3 sm:items-end">
                <div class="welcome-date">
                    <span aria-hidden="true">◷</span>
                    <span>{{ now()->format('D, d M Y') }}</span>
                </div>

                <a href="{{ route('admin.projects.create') }}"
                   class="welcome-button">
                    <span>+</span>
                    Start New Project
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Business Statistics --}}
    <section>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="section-title">Business Overview</h2>
                <p class="section-description">
                    A snapshot of your agency's performance.
                </p>
            </div>

            <span class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-semibold text-slate-500">
                All-time overview
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Leads --}}
            <a href="{{ route('admin.leads.index') }}"
               class="dashboard-card stat-card block"
               style="--accent:#4f46e5;--soft:#eef2ff;">
                <div class="stat-top">
                    <p class="stat-label">Total Leads</p>
                    <div class="stat-icon" aria-hidden="true">♧</div>
                </div>

                <p class="stat-number"
                   data-count="{{ $totalLeads ?? 0 }}">0</p>

                <div class="stat-bottom">
                    <p class="stat-description">Business enquiries</p>
                    <span class="stat-tag">LEADS ↗</span>
                </div>
            </a>

            {{-- Active Clients --}}
            <a href="{{ route('admin.users.index') }}"
               class="dashboard-card stat-card block"
               style="--accent:#059669;--soft:#ecfdf5;">
                <div class="stat-top">
                    <p class="stat-label">Active Clients</p>
                    <div class="stat-icon" aria-hidden="true">♙</div>
                </div>

                <p class="stat-number"
                   data-count="{{ $activeClients ?? 0 }}">0</p>

                <div class="stat-bottom">
                    <p class="stat-description">Current clients</p>
                    <span class="stat-tag">CLIENTS ↗</span>
                </div>
            </a>

            {{-- Active Projects --}}
            <a href="{{ route('admin.projects.index') }}"
               class="dashboard-card stat-card block"
               style="--accent:#d97706;--soft:#fffbeb;">
                <div class="stat-top">
                    <p class="stat-label">Active Projects</p>
                    <div class="stat-icon" aria-hidden="true">▣</div>
                </div>

                <p class="stat-number"
                   data-count="{{ $activeProjects ?? 0 }}">0</p>

                <div class="stat-bottom">
                    <p class="stat-description">Projects in progress</p>
                    <span class="stat-tag">PROJECTS ↗</span>
                </div>
            </a>

            {{-- Revenue --}}
            <div class="dashboard-card stat-card"
                 style="--accent:#7c3aed;--soft:#f5f3ff;">
                <div class="stat-top">
                    <p class="stat-label">Total Revenue</p>
                    <div class="stat-icon" aria-hidden="true">₹</div>
                </div>

                <p class="stat-number"
                   data-count="{{ $totalRevenue ?? 0 }}"
                   data-prefix="₹"
                   data-currency="true">₹0</p>

                <div class="stat-bottom">
                    <p class="stat-description">Collected revenue</p>
                    <span class="stat-tag">REVENUE</span>
                </div>
            </div>

        </div>
    </section>

    {{-- Main Content --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Recent Projects --}}
        <section class="dashboard-card min-w-0 p-5 sm:p-6 xl:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="section-title">Recent Projects</h2>
                    <p class="section-description">
                        Monitor your latest client work and project progress.
                    </p>
                </div>

                <a href="{{ route('admin.projects.index') }}"
                   class="dashboard-link">
                    View all <span>→</span>
                </a>
            </div>

            <hr class="dashboard-divider">

            @if(isset($recentProjects) && $recentProjects->count() > 0)

                <div class="space-y-3">
                    @foreach($recentProjects as $project)
                        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-100 p-4 transition hover:border-indigo-200 hover:bg-slate-50/70">
                            <div class="min-w-0">
                                <a href="{{ route('admin.projects.show', $project->id) }}"
                                   class="block truncate text-sm font-bold text-slate-800 hover:text-indigo-600">
                                    {{ $project->name }}
                                </a>

                                <p class="mt-1 text-xs text-slate-400">
                                    Updated
                                    {{ $project->updated_at?->diffForHumans() ?? 'Recently' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.projects.tasks.index', $project->id) }}"
                                   class="dashboard-link">
                                    Tasks →
                                </a>

                                <a href="{{ route('admin.projects.show', $project->id) }}"
                                   class="secondary-button">
                                    Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

            @else

                <div class="flex min-h-[260px] flex-col items-center justify-center px-3 py-8 text-center">
                    <div class="empty-icon" aria-hidden="true">+</div>

                    <h3 class="mt-5 text-sm font-extrabold text-slate-800">
                        Your workspace is ready
                    </h3>

                    <p class="mt-2 max-w-sm text-xs leading-6 text-slate-500">
                        No projects to display yet. Create your first project
                        to organize tasks, manage milestones and track progress.
                    </p>

                    <div class="mt-5 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('admin.projects.create') }}"
                           class="primary-button">
                            <span>+</span>
                            Create Project
                        </a>

                        <a href="{{ route('admin.projects.index') }}"
                           class="secondary-button">
                            View Projects
                        </a>
                    </div>
                </div>

            @endif
        </section>

        {{-- Quick Actions --}}
        <section id="quick-actions" class="dashboard-card min-w-0 p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="section-title">Quick Actions</h2>
                    <p class="section-description">
                        Shortcuts to manage your agency.
                    </p>
                </div>

                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-lg text-indigo-600">
                    ⚡
                </div>
            </div>

            <div class="mt-5 space-y-3">

                {{-- Add Lead --}}
                <a href="{{ route('admin.leads.create') }}"
                   class="quick-action">
                    <span class="quick-icon bg-amber-50 text-amber-600">+</span>

                    <span class="min-w-0">
                        <span class="quick-title block">Add Lead</span>
                        <span class="quick-description block">
                            Capture a new opportunity
                        </span>
                    </span>

                    <span class="quick-arrow">→</span>
                </a>

                {{-- Manage Leads --}}
                <a href="{{ route('admin.leads.index') }}"
                   class="quick-action">
                    <span class="quick-icon bg-orange-50 text-orange-600">↗</span>

                    <span class="min-w-0">
                        <span class="quick-title block">Manage Leads</span>
                        <span class="quick-description block">
                            View and update enquiries
                        </span>
                    </span>

                    <span class="quick-arrow">→</span>
                </a>

                {{-- Create Project --}}
                <a href="{{ route('admin.projects.create') }}"
                   class="quick-action">
                    <span class="quick-icon bg-violet-50 text-violet-600">+</span>

                    <span class="min-w-0">
                        <span class="quick-title block">New Project</span>
                        <span class="quick-description block">
                            Start a new client project
                        </span>
                    </span>

                    <span class="quick-arrow">→</span>
                </a>

                {{-- View Projects --}}
                <a href="{{ route('admin.projects.index') }}"
                   class="quick-action">
                    <span class="quick-icon bg-indigo-50 text-indigo-600">▣</span>

                    <span class="min-w-0">
                        <span class="quick-title block">Manage Projects</span>
                        <span class="quick-description block">
                            Track projects and milestones
                        </span>
                    </span>

                    <span class="quick-arrow">→</span>
                </a>

                {{-- Add User --}}
                <a href="{{ route('admin.users.create') }}"
                   class="quick-action">
                    <span class="quick-icon bg-emerald-50 text-emerald-600">♙</span>

                    <span class="min-w-0">
                        <span class="quick-title block">Add User</span>
                        <span class="quick-description block">
                            Create a new user account
                        </span>
                    </span>

                    <span class="quick-arrow">→</span>
                </a>

                {{-- Manage Users --}}
                <a href="{{ route('admin.users.index') }}"
                   class="quick-action">
                    <span class="quick-icon bg-sky-50 text-sky-600">☷</span>

                    <span class="min-w-0">
                        <span class="quick-title block">Manage Users</span>
                        <span class="quick-description block">
                            View and manage accounts
                        </span>
                    </span>

                    <span class="quick-arrow">→</span>
                </a>

            </div>

            <hr class="dashboard-divider">

            <div class="dashboard-tip">
                <div class="flex items-start gap-3">
                    <span class="text-base text-indigo-600" aria-hidden="true">i</span>

                    <div>
                        <h3 class="text-xs font-extrabold text-indigo-900">
                            Dashboard tip
                        </h3>

                        <p class="mt-1">
                            Keep your leads and projects updated to maintain
                            a clear overview of your agency's performance.
                        </p>
                    </div>
                </div>
            </div>
        </section>

    </div>

    {{-- Footer --}}
    <footer class="dashboard-footer">
        <p>© {{ now()->year }} Panatomics. All rights reserved.</p>

        <p class="flex items-center gap-2">
            <span class="status-indicator"></span>
            Admin workspace
        </p>
    </footer>

</div>

{{-- Animated statistics --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll(
        '.dashboard-wrapper .stat-number[data-count]'
    );

    counters.forEach(function (counter) {
        const target = Number(counter.dataset.count || 0);

        if (!Number.isFinite(target)) {
            return;
        }

        const prefix = counter.dataset.prefix || '';
        const currency = counter.dataset.currency === 'true';
        const duration = 650;

        function formatValue(value) {
            if (currency) {
                return prefix + Math.round(value).toLocaleString('en-IN');
            }

            return Math.round(value).toLocaleString('en-IN');
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            counter.textContent = formatValue(target);
            return;
        }

        const start = performance.now();

        function animate(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = target * eased;

            counter.textContent = formatValue(value);

            if (progress < 1) {
                requestAnimationFrame(animate);
            } else {
                counter.textContent = formatValue(target);
            }
        }

        requestAnimationFrame(animate);
    });
});
</script>

@endsection
