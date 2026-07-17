<x-layouts.app title="Administrator Dashboard - AttendX">
    <div class="ax-hero">
        <span class="ax-kicker">Administrator</span>
        <div class="mt-5 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div>
                <h1 class="text-3xl font-black leading-tight">Attendance Operations</h1>
                <p class="mt-3 max-w-2xl text-sm font-medium text-white/75">
                    Manage users, academic structures, attendance reports, and system activity from one operational view.
                </p>
            </div>
            <p class="text-sm font-bold text-white/70">{{ now()->format('d M Y') }}</p>
        </div>
    </div>

    <p class="ax-section-label">System Summary</p>
    <div class="ax-stat-grid">
        <div class="ax-card ax-stat"><p class="ax-stat-label">Users</p><p class="ax-stat-value">{{ $totalUsers }}</p></div>
        <div class="ax-card ax-stat"><p class="ax-stat-label">Classes</p><p class="ax-stat-value">{{ $totalClasses }}</p></div>
        <div class="ax-card ax-stat"><p class="ax-stat-label">Open Sessions</p><p class="ax-stat-value">{{ $openSessions }}</p></div>
        <div class="ax-card ax-stat"><p class="ax-stat-label">Records</p><p class="ax-stat-value">{{ $attendanceRecords }}</p></div>
    </div>

    <p class="ax-section-label">Quick Access</p>
    <div class="grid gap-4 md:grid-cols-4">
        <a class="ax-card block p-5 font-black transition hover:-translate-y-1" href="{{ route('admin.users.index') }}">Admin Users<p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Manage staff and accounts</p></a>
        <a class="ax-card block p-5 font-black transition hover:-translate-y-1" href="{{ route('admin.courses.index') }}">Courses<p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Maintain programmes</p></a>
        <a class="ax-card block p-5 font-black transition hover:-translate-y-1" href="{{ route('admin.classes.index') }}">Classes<p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Review class groups</p></a>
        <a class="ax-card block p-5 font-black transition hover:-translate-y-1" href="{{ route('admin.reports.index') }}">Reports<p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Attendance insights</p></a>
    </div>
</x-layouts.app>
