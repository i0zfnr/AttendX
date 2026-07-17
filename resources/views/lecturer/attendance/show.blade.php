<x-layouts.app title="Attendance QR - AttendX">
    <div class="grid gap-6 lg:grid-cols-[380px_1fr]">
        <section class="ax-card p-5">
            <span class="ax-kicker">Live QR</span>
            <h1 class="mt-4 text-xl font-black">{{ $session->title }}</h1>
            <p class="mt-1 text-sm font-medium" style="color: var(--ax-text-soft)">{{ $session->classSubject->academicClass->course->code }} - {{ $session->classSubject->academicClass->name }} - {{ $session->classSubject->subject->code }}</p>
            <canvas class="mx-auto mt-6 rounded-2xl border bg-white p-3" style="border-color: var(--ax-border)" id="attendance-qr"></canvas>
            <p class="mt-4 break-all text-xs font-medium" style="color: var(--ax-text-muted)">{{ $qrPayload }}</p>
            @if ($session->isOpen())
                <form class="mt-4" method="POST" action="{{ route('lecturer.attendance.close', $session) }}">
                    @csrf
                    @method('PATCH')
                    <button class="ax-button-secondary w-full" type="submit">Close Session</button>
                </form>
            @endif
        </section>

        <section class="ax-card overflow-hidden">
            <div class="border-b p-5" style="border-color: var(--ax-border)">
                <h2 class="font-black">Recorded Attendance</h2>
            </div>
            <div class="divide-y" style="border-color: var(--ax-border)">
                @forelse ($session->records as $record)
                    <div class="p-5">
                        <p class="font-bold">{{ $record->student->full_name }}</p>
                        <p class="text-sm font-medium" style="color: var(--ax-text-soft)">{{ $record->check_in_time?->format('d M Y H:i:s') }}</p>
                    </div>
                @empty
                    <p class="p-5 text-sm font-medium" style="color: var(--ax-text-soft)">No records yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.dispatchEvent(new CustomEvent('attendx:render-qr', {
                detail: { target: '#attendance-qr', payload: @js($qrPayload) },
            }));
        });
    </script>
</x-layouts.app>
