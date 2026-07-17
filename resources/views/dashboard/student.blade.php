<x-layouts.app title="Student Dashboard - AttendX">
    <div class="ax-hero">
        <span class="ax-kicker">Student</span>
        <div class="mt-5 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
        <div>
                <h1 class="text-3xl font-black leading-tight">Welcome, {{ auth()->user()->student?->full_name ?? auth()->user()->name }}</h1>
                <p class="mt-3 max-w-2xl text-sm font-medium text-white/75">Track attendance percentages and submit secure QR attendance tokens from your installed PWA.</p>
        </div>
        <a class="ax-button" href="{{ route('student.attendance.scanner') }}">Scan QR</a>
        </div>
    </div>

    <p class="ax-section-label">My Classes</p>
    <div class="grid gap-4 md:grid-cols-2">
        @forelse ($classes as $row)
            <div class="ax-card p-5">
                <p class="text-xs font-black uppercase tracking-widest" style="color: var(--ax-primary)">{{ $row['class']->course->code }}</p>
                <h2 class="mt-2 font-black">{{ $row['class']->course->name }}</h2>
                <p class="text-sm font-medium" style="color: var(--ax-text-soft)">{{ $row['class']->name }} - {{ $row['class']->semester->academic_year }}</p>
                <div class="mt-5 h-3 overflow-hidden rounded-full" style="background: var(--ax-surface-muted)">
                    <div class="h-3 rounded-full" style="width: {{ min($row['percentage'], 100) }}%; background: linear-gradient(90deg, var(--ax-primary-strong), var(--ax-accent));"></div>
                </div>
                <p class="mt-3 text-sm font-black">{{ $row['percentage'] }}% attendance</p>
            </div>
        @empty
            <div class="ax-card p-5 text-sm font-medium" style="color: var(--ax-text-soft)">No class enrolments yet.</div>
        @endforelse
    </div>
</x-layouts.app>
