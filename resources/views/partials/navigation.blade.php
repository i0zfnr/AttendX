<nav class="border-b border-zinc-200 bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        <a class="text-lg font-bold text-teal-800" href="{{ route('dashboard') }}">AttendX</a>
        <div class="flex items-center gap-4 text-sm">
            <span class="text-zinc-600">{{ auth()->user()->name }} - {{ ucfirst(auth()->user()->roleName() ?? 'user') }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="font-semibold text-zinc-800 hover:text-teal-700" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>
