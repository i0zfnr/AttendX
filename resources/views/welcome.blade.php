<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2563EB">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>AttendX</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="min-h-screen p-6">
        <section class="mx-auto grid min-h-[calc(100vh-3rem)] max-w-6xl items-center gap-8 lg:grid-cols-[1.05fr_.95fr]">
            <div class="ax-hero">
                <span class="ax-kicker">Student Attendance Management</span>
                <h1 class="mt-6 text-5xl font-black tracking-normal sm:text-6xl">AttendX</h1>
                <p class="mt-5 max-w-2xl text-lg font-medium text-white/75">
                    Secure QR attendance for lecturers and students with one-time tokens, PWA support, and real-time monitoring.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a class="ax-button" href="{{ route('login') }}">Login</a>
                    <a class="ax-button-secondary" href="/manifest.webmanifest">PWA Manifest</a>
                </div>
            </div>
            <div class="grid gap-4">
                <div class="ax-card p-6">
                    <p class="ax-stat-label">Security</p>
                    <h2 class="mt-2 text-2xl font-black">One-time attendance tokens</h2>
                    <p class="mt-3 text-sm font-medium" style="color: var(--ax-text-soft)">Tokens are unique, short-lived, and tied to each authenticated student.</p>
                </div>
                <div class="ax-card p-6">
                    <p class="ax-stat-label">Experience</p>
                    <h2 class="mt-2 text-2xl font-black">Installable mobile PWA</h2>
                    <p class="mt-3 text-sm font-medium" style="color: var(--ax-text-soft)">Students can scan classroom QR codes from a phone-first interface.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
