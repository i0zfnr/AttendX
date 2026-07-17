<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2563EB">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>{{ $title ?? 'AttendX' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @auth
        @php
            $role = auth()->user()->roleName();
            $nav = match ($role) {
                'administrator' => [
                    ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'DB'],
                    ['label' => 'Users', 'href' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*'), 'icon' => 'US'],
                    ['label' => 'Courses', 'href' => route('admin.courses.index'), 'active' => request()->routeIs('admin.courses.*'), 'icon' => 'CO'],
                    ['label' => 'Classes', 'href' => route('admin.classes.index'), 'active' => request()->routeIs('admin.classes.*'), 'icon' => 'CL'],
                    ['label' => 'Reports', 'href' => route('admin.reports.index'), 'active' => request()->routeIs('admin.reports.*'), 'icon' => 'RP'],
                ],
                'lecturer' => [
                    ['label' => 'Dashboard', 'href' => route('lecturer.dashboard'), 'active' => request()->routeIs('lecturer.dashboard'), 'icon' => 'DB'],
                    ['label' => 'Attendance', 'href' => route('lecturer.attendance.index'), 'active' => request()->routeIs('lecturer.attendance.*'), 'icon' => 'AT'],
                ],
                default => [
                    ['label' => 'Dashboard', 'href' => route('student.dashboard'), 'active' => request()->routeIs('student.dashboard'), 'icon' => 'DB'],
                    ['label' => 'Scan QR', 'href' => route('student.attendance.scanner'), 'active' => request()->routeIs('student.attendance.*'), 'icon' => 'QR'],
                    ['label' => 'Excuse Letters', 'href' => route('student.excuses.index'), 'active' => request()->routeIs('student.excuses.*'), 'icon' => 'EX'],
                    ['label' => 'Profile', 'href' => route('student.profile'), 'active' => request()->routeIs('student.profile'), 'icon' => 'PR'],
                ],
            };
        @endphp

        <div class="ax-app">
            <aside class="ax-sidebar">
                <div class="ax-sidebar-head">
                    <a class="ax-brand" href="{{ route('dashboard') }}">
                        <span class="ax-brand-mark">AX</span>
                        <span class="min-w-0">
                            <span class="block text-lg font-black leading-tight">AttendX</span>
                            <span class="block text-xs font-bold uppercase tracking-widest text-white/70">Attendance PWA</span>
                        </span>
                    </a>
                </div>

                <div class="ax-sidebar-user">
                    <div class="ax-card p-4">
                        <p class="truncate text-sm font-black">{{ auth()->user()->name }}</p>
                        <p class="mt-1 truncate text-xs font-bold uppercase tracking-widest" style="color: var(--ax-text-muted)">{{ ucfirst($role ?? 'user') }}</p>
                    </div>
                </div>

                <nav class="ax-nav">
                    <div class="ax-nav-label">Main</div>
                    @foreach ($nav as $item)
                        <a class="ax-nav-link {{ $item['active'] ? 'is-active' : '' }} {{ $item['label'] === 'Scan QR' ? 'is-scan' : '' }}" href="{{ $item['href'] }}">
                            <span class="ax-nav-icon" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="ax-sidebar-foot">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="ax-button-secondary w-full" type="submit">Logout</button>
                    </form>
                </div>
            </aside>

            <div class="ax-main">
                <header class="ax-topbar">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-black uppercase tracking-widest" style="color: var(--ax-text-muted)">Student Attendance Management</p>
                        <h1 class="truncate text-lg font-black">{{ $title ?? 'AttendX' }}</h1>
                    </div>
                    <a class="ax-button-secondary hidden sm:inline-flex" href="{{ route('dashboard') }}">Dashboard</a>
                </header>

                <main class="ax-page">
                    @include('partials.flash')
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        {{ $slot }}
    @endauth

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => navigator.serviceWorker.register('/service-worker.js'));
        }
    </script>
</body>
</html>
