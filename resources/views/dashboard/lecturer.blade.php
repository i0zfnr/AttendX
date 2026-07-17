<x-layouts.app title="Lecturer Dashboard - AttendX">
    <div class="ax-hero">
        <span class="ax-kicker">Lecturer</span>
        <div class="mt-5 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
        <div>
                <h1 class="text-3xl font-black leading-tight">Class Attendance Console</h1>
                <p class="mt-3 max-w-2xl text-sm font-medium text-white/75">Open sessions, show QR codes, and monitor submitted attendance records for assigned subjects.</p>
        </div>
        <a class="ax-button" href="{{ route('lecturer.attendance.index') }}">Attendance</a>
        </div>
    </div>

    <p class="ax-section-label">Teaching Workspace</p>
    <section class="grid gap-4 lg:grid-cols-2">
        <div class="ax-card p-5">
            <h2 class="font-black">Assigned Class Subjects</h2>
            <div class="mt-4 divide-y" style="border-color: var(--ax-border)">
                @forelse ($classSubjects as $classSubject)
                    <div class="py-3">
                        <p class="font-bold">{{ $classSubject->academicClass->course->code }} - {{ $classSubject->academicClass->name }}</p>
                        <p class="text-sm font-medium" style="color: var(--ax-text-soft)">{{ $classSubject->subject->code }} - {{ $classSubject->subject->name }}</p>
                    </div>
                @empty
                    <p class="text-sm" style="color: var(--ax-text-soft)">No assigned class subjects yet.</p>
                @endforelse
            </div>
        </div>
        <div class="ax-card p-5">
            <h2 class="font-black">Open Sessions</h2>
            <div class="mt-4 divide-y" style="border-color: var(--ax-border)">
                @forelse ($openSessions as $session)
                    <a class="block py-3 transition hover:translate-x-1" href="{{ route('lecturer.attendance.show', $session) }}">
                        <p class="font-bold">{{ $session->title }}</p>
                        <p class="text-sm font-medium" style="color: var(--ax-text-soft)">{{ $session->classSubject->subject->code }} - {{ $session->start_time->format('d M Y H:i') }}</p>
                    </a>
                @empty
                    <p class="text-sm" style="color: var(--ax-text-soft)">No open sessions.</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.app>
