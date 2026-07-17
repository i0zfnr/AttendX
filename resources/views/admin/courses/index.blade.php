<x-layouts.app title="Courses - AttendX">
    <div class="ax-page-heading">
        <div>
            <span class="ax-kicker">Academic Setup</span>
            <h1 class="mt-3 text-2xl font-black">Courses</h1>
            <p class="mt-2 max-w-2xl text-sm font-medium" style="color: var(--ax-text-soft)">
                Organise programmes, semesters, classes, and subjects before attendance sessions are opened.
            </p>
        </div>
        <a class="ax-button" href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>

    <p class="ax-section-label">Course Workflow</p>
    <section class="ax-action-grid">
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Step 1</p>
            <h2 class="mt-3 text-lg font-black">Programme</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Maintain course code, duration, and programme details.</p>
        </div>
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Step 2</p>
            <h2 class="mt-3 text-lg font-black">Semester</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Set academic year dates and active semester status.</p>
        </div>
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Step 3</p>
            <h2 class="mt-3 text-lg font-black">Subjects</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Attach subjects to semesters and lecturer assignments.</p>
        </div>
    </section>
</x-layouts.app>
