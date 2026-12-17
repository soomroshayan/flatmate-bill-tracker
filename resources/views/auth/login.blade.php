<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Flatmate Bill Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
        <div class="mb-6">
            <span class="inline-block text-xs font-semibold uppercase tracking-wider px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                Shared Household Ledger
            </span>
            <h1 class="text-2xl font-bold mt-3 text-white">Welcome back</h1>
            <p class="text-sm text-slate-400 mt-1">Sign in to manage your bills and view monthly settlements.</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-sm text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-rose-500/10 border border-rose-500/30 px-4 py-3 text-sm text-rose-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-400">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-1">Password</label>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-400">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-slate-800 border-slate-600 text-emerald-500 focus:ring-0">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('register') }}" class="text-emerald-400 hover:text-emerald-300 font-medium">
                    New flatmate? Register
                </a>
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold py-2.5 text-sm transition">
                Sign In
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-800 text-xs text-slate-400 space-y-1.5">
            <p class="font-semibold text-slate-300">Seeded Test Accounts (Password: <span class="text-emerald-400">password123</span>)</p>
            <p><span class="text-slate-300">House Lead (Admin):</span> admin@flat.com</p>
            <p><span class="text-slate-300">Flatmates:</span> ali@flat.com, bilal@flat.com, usman@flat.com, hamza@flat.com</p>
        </div>
    </div>
</body>
</html>