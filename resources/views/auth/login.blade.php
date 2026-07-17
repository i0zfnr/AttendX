<x-layouts.app title="Login - AttendX">
    <div class="auth-shell">
        <div class="auth-panel">
            <section class="auth-brand">
                <span class="ax-kicker w-fit">System Active</span>
                <h1 class="mt-6 text-4xl font-black leading-tight">AttendX</h1>
                <p class="mt-4 max-w-sm text-sm font-medium leading-6 text-white/75">
                    Secure QR attendance, one-time tokens, and real-time class monitoring for Politeknik attendance workflows.
                </p>
                <div class="mt-10 grid gap-3 text-sm font-bold text-white/85">
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur">PWA-ready mobile scanning</div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur">Role-based dashboards</div>
                </div>
            </section>

            <section class="auth-form">
                <h2 class="text-2xl font-black">Welcome back</h2>
                <p class="mt-2 text-sm font-medium" style="color: var(--ax-text-soft)">Select your role and sign in to continue.</p>

                @if ($errors->any())
                    <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

            <form
                class="mt-6 space-y-4"
                method="POST"
                action="{{ route('login.store') }}"
                x-data="{ role: @js(old('role', 'student')) }"
            >
                @csrf
                <div>
                    <label class="ax-label" for="role">Role</label>
                    <div class="role-toggle mt-2">
                        <input id="role-student" name="role" type="radio" value="student" x-model="role">
                        <label for="role-student">Student</label>
                        <input id="role-lecturer" name="role" type="radio" value="lecturer" x-model="role">
                        <label for="role-lecturer">Lecturer</label>
                        <input id="role-admin" name="role" type="radio" value="administrator" x-model="role">
                        <label for="role-admin">Admin</label>
                    </div>
                </div>

                <div>
                    <label class="ax-label" for="login_id" x-text="role === 'student' ? 'Matric Number' : (role === 'lecturer' ? 'NRIC' : 'Email / NRIC')"></label>
                    <input
                        class="ax-input mt-1"
                        id="login_id"
                        name="login_id"
                        type="text"
                        value="{{ old('login_id') }}"
                        required
                    >
                </div>

                <div>
                    <label class="ax-label" for="password" x-text="role === 'student' ? 'NRIC' : 'Password'"></label>
                    <input class="ax-input mt-1" id="password" name="password" type="password" required>
                </div>

                <label class="flex items-center gap-2 text-sm text-zinc-700">
                    <input class="rounded border-zinc-300" name="remember" type="checkbox" value="1">
                    Remember me
                </label>
                <button class="ax-button w-full" type="submit">Login</button>
                <a class="block text-center text-sm font-bold" style="color: var(--ax-primary)" href="{{ route('password.request') }}">Forgot password?</a>
            </form>
            </section>
        </div>
    </div>
</x-layouts.app>
