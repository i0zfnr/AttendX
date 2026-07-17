<x-layouts.app title="Reports - AttendX">
    <div class="ax-page-heading">
        <div>
            <span class="ax-kicker">Reporting</span>
            <h1 class="mt-3 text-2xl font-black">Attendance Reports</h1>
            <p class="mt-2 max-w-2xl text-sm font-medium" style="color: var(--ax-text-soft)">
                Monitor session participation, attendance percentages, and excused attendance decisions.
            </p>
        </div>
        <a class="ax-button" href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>

    <p class="ax-section-label">Report Views</p>
    <section class="ax-action-grid">
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Class</p>
            <h2 class="mt-3 text-lg font-black">Class Attendance</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Compare attendance totals across subjects and sessions.</p>
        </div>
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Student</p>
            <h2 class="mt-3 text-lg font-black">Student Percentage</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Review automatically calculated attendance percentages.</p>
        </div>
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Audit</p>
            <h2 class="mt-3 text-lg font-black">Activity Logs</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Track changes, QR usage, and administrative actions.</p>
        </div>
    </section>
</x-layouts.app>
