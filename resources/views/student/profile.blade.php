<x-layouts.app title="Student Profile - AttendX">
    <div class="ax-page-heading">
        <div>
            <span class="ax-kicker">Student</span>
            <h1 class="mt-3 text-2xl font-black">Profile</h1>
            <p class="mt-2 max-w-2xl text-sm font-medium" style="color: var(--ax-text-soft)">
                Your AttendX identity is linked to your matric number and enrolled class.
            </p>
        </div>
        <a class="ax-button" href="{{ route('student.attendance.scanner') }}">Scan QR</a>
    </div>

    <p class="ax-section-label">Personal Details</p>
    <section class="ax-card p-5">
        <dl class="ax-meta-list">
            <div class="ax-meta-item">
                <dt class="ax-meta-label">Name</dt>
                <dd class="ax-meta-value">{{ auth()->user()->name }}</dd>
            </div>
            <div class="ax-meta-item">
                <dt class="ax-meta-label">Email</dt>
                <dd class="ax-meta-value">{{ auth()->user()->email }}</dd>
            </div>
            <div class="ax-meta-item">
                <dt class="ax-meta-label">Matric Number</dt>
                <dd class="ax-meta-value">{{ auth()->user()->student?->matric_number ?? 'Not assigned' }}</dd>
            </div>
            <div class="ax-meta-item">
                <dt class="ax-meta-label">Status</dt>
                <dd class="ax-meta-value">{{ ucfirst(auth()->user()->status) }}</dd>
            </div>
        </dl>
    </section>
</x-layouts.app>
