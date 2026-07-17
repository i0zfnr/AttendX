<x-layouts.app title="Student Attendance - AttendX">
    <div class="mx-auto max-w-xl">
        <div class="ax-card p-5">
            <span class="ax-kicker">Student QR</span>
            <h1 class="mt-4 text-xl font-black">Record Attendance</h1>
            <p class="mt-1 text-sm font-medium" style="color: var(--ax-text-soft)">Scan the lecturer QR from the installed PWA. If a one-time token was issued, submit it here before it expires.</p>

            <form class="mt-5 space-y-4" method="POST" action="{{ route('student.attendance.store') }}" x-data="{ token: @js(session('issuedToken', '')) }" x-init="if (token) $nextTick(() => $refs.form.submit())" x-ref="form">
                @csrf
                <div>
                    <label class="ax-label">One-Time Attendance Token</label>
                    <input class="ax-input mt-1" name="token" x-model="token" required>
                </div>
                <button class="ax-button w-full" type="submit">Submit Attendance</button>
            </form>
        </div>
    </div>
</x-layouts.app>
