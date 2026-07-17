<x-layouts.app title="Excuse Letters - AttendX">
    <div class="ax-hero mb-6">
        <span class="ax-kicker">Excuse Letters</span>
        <h1 class="mt-4 text-3xl font-black">Submit and Track Excuse Letters</h1>
        <p class="mt-3 max-w-2xl text-sm font-medium text-white/75">Upload supporting documents for late or absent attendance records.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-[380px_1fr]">
        <form class="ax-card p-5" method="POST" action="{{ route('student.excuses.store') }}" enctype="multipart/form-data">
            @csrf
            <h1 class="text-xl font-black">Submit Excuse Letter</h1>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="ax-label">Attendance Record</label>
                    <select class="ax-input mt-1" name="attendance_record_id" required>
                        @foreach ($attendanceRecords as $record)
                            <option value="{{ $record->id }}">{{ $record->attendanceSession->classSubject->subject->code }} - {{ ucfirst($record->status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ax-label">Reason</label>
                    <textarea class="ax-input mt-1 min-h-32" name="reason" required></textarea>
                </div>
                <div>
                    <label class="ax-label">Attachment</label>
                    <input class="ax-input mt-1" name="attachment" type="file" accept=".pdf,.jpg,.jpeg,.png">
                </div>
                <button class="ax-button w-full" type="submit">Submit</button>
            </div>
        </form>

        <div class="ax-card overflow-hidden">
            <div class="border-b p-5" style="border-color: var(--ax-border)"><h2 class="font-black">My Excuse Letters</h2></div>
            <div class="divide-y" style="border-color: var(--ax-border)">
                @forelse ($letters as $letter)
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-bold">{{ $letter->attendanceRecord->attendanceSession->classSubject->subject->code }}</p>
                                <p class="text-sm font-medium" style="color: var(--ax-text-soft)">{{ $letter->file_name }} - {{ $letter->created_at->format('d M Y') }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-black uppercase" style="background: var(--ax-primary-soft); color: var(--ax-primary-strong)">{{ ucfirst($letter->status) }}</span>
                        </div>
                    </div>
                @empty
                    <p class="p-5 text-sm font-medium" style="color: var(--ax-text-soft)">No excuse letters submitted.</p>
                @endforelse
            </div>
            <div class="p-5">{{ $letters->links() }}</div>
        </div>
    </div>
</x-layouts.app>
