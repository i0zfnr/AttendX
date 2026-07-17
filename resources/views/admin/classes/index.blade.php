<x-layouts.app title="Classes - AttendX">
    <div class="ax-page-heading">
        <div>
            <span class="ax-kicker">Academic Setup</span>
            <h1 class="mt-3 text-2xl font-black">Classes</h1>
            <p class="mt-2 max-w-2xl text-sm font-medium" style="color: var(--ax-text-soft)">
                Review class groups, enrolment capacity, subject mapping, and lecturer ownership.
            </p>
        </div>
        <a class="ax-button" href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>

    <p class="ax-section-label">Class Operations</p>
    <section class="ax-action-grid">
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Enrolments</p>
            <h2 class="mt-3 text-lg font-black">Student Class Lists</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Keep students attached to their active class and semester.</p>
        </div>
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Assignments</p>
            <h2 class="mt-3 text-lg font-black">Class Subjects</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Map subjects to classes and the responsible lecturer.</p>
        </div>
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Attendance</p>
            <h2 class="mt-3 text-lg font-black">Session Readiness</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Prepare the data needed before QR sessions are opened.</p>
        </div>
    </section>
</x-layouts.app>
