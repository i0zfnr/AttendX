<x-layouts.app title="Forgot Password - AttendX">
    <div class="mx-auto max-w-md ax-card p-6">
        <h1 class="text-2xl font-bold">Forgot Password</h1>
        <p class="mt-2 text-sm text-zinc-600">Password reset mail transport will use Laravel's configured mail driver.</p>
        <form class="mt-6 space-y-4">
            <input class="ax-input" type="email" placeholder="Email address">
            <button class="ax-button w-full" type="button">Request Reset Link</button>
        </form>
    </div>
</x-layouts.app>
