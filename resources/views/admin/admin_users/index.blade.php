<x-layouts.app title="Admin Users - AttendX">
    <div class="ax-page-heading">
        <div>
            <span class="ax-kicker">Administrator</span>
            <h1 class="mt-3 text-2xl font-black">User Directory</h1>
            <p class="mt-2 max-w-2xl text-sm font-medium" style="color: var(--ax-text-soft)">
                Manage administrator, lecturer, and student access from the AttendX role model.
            </p>
        </div>
        <a class="ax-button" href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>

    <p class="ax-section-label">Account Areas</p>
    <section class="ax-action-grid">
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Administrators</p>
            <h2 class="mt-3 text-lg font-black">System Access</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Create and audit staff accounts with full system permissions.</p>
        </div>
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Lecturers</p>
            <h2 class="mt-3 text-lg font-black">Teaching Staff</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Maintain NRIC login identities and class subject assignments.</p>
        </div>
        <div class="ax-card p-5">
            <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">Students</p>
            <h2 class="mt-3 text-lg font-black">Student Records</h2>
            <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Manage matric number login identities and active enrolments.</p>
        </div>
    </section>
</x-layouts.app>
