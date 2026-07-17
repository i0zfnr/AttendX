<x-layouts.app title="Attendance Sessions - AttendX">
    <div class="ax-hero mb-6">
        <span class="ax-kicker">QR Attendance</span>
        <h1 class="mt-4 text-3xl font-black">Open and Monitor Sessions</h1>
        <p class="mt-3 max-w-2xl text-sm font-medium text-white/75">Create secure attendance sessions and display QR payloads for students to request one-time tokens.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-[380px_1fr]">
        <form class="ax-card p-5" method="POST" action="{{ route('lecturer.attendance.store') }}">
            @csrf
            <h1 class="text-xl font-black">Open Attendance Session</h1>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="ax-label">Class Subject</label>
                    <select class="ax-input mt-1" name="class_subject_id" required>
                        @foreach ($classSubjects as $classSubject)
                            <option value="{{ $classSubject->id }}">{{ $classSubject->academicClass->course->code }} - {{ $classSubject->academicClass->name }} - {{ $classSubject->subject->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ax-label">Title</label>
                    <input class="ax-input mt-1" name="title" required>
                </div>
                <div>
                    <label class="ax-label">Start Time</label>
                    <input class="ax-input mt-1" name="start_time" type="datetime-local" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                </div>
                <div>
                    <label class="ax-label">End Time</label>
                    <input class="ax-input mt-1" name="end_time" type="datetime-local" value="{{ now()->addHour()->format('Y-m-d\TH:i') }}" required>
                </div>
                <button class="ax-button w-full" type="submit">Open Session</button>
            </div>
        </form>

        <div class="ax-card overflow-hidden">
            <div class="border-b p-5" style="border-color: var(--ax-border)">
                <h2 class="font-black">Sessions</h2>
            </div>
            <div class="divide-y" style="border-color: var(--ax-border)">
                @forelse ($sessions as $session)
                    <a class="block p-5 transition hover:translate-x-1" href="{{ route('lecturer.attendance.show', $session) }}">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-bold">{{ $session->title }}</p>
                                <p class="text-sm font-medium" style="color: var(--ax-text-soft)">{{ $session->classSubject->subject->code }} - {{ $session->start_time->format('d M Y H:i') }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-black uppercase" style="background: var(--ax-primary-soft); color: var(--ax-primary-strong)">{{ $session->status->value }}</span>
                        </div>
                    </a>
                @empty
                    <p class="p-5 text-sm font-medium" style="color: var(--ax-text-soft)">No sessions yet.</p>
                @endforelse
            </div>
            <div class="p-5">{{ $sessions->links() }}</div>
        </div>
    </div>
</x-layouts.app>
