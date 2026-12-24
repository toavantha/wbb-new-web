<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Choose a New Password | Welfare Benefits Board</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/welfare-benefits-board-vacancies.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-slate-800 font-sans antialiased flex items-center justify-center min-h-screen p-4">
    <main class="w-full max-w-md">
        <div class="text-center mb-8">
            <img src="https://wbb.gov.lk/assets/img/gov.png" alt="Emblem" class="h-16 w-auto mx-auto mb-3">
            <h1 class="text-xl font-extrabold text-white">WELFARE BENEFITS BOARD</h1>
            <p class="text-xs text-amber-400 font-medium tracking-wider uppercase mt-1">Website Content Management System</p>
        </main>

        <div class="bg-white rounded-2xl shadow-2xl p-8 border border-slate-700">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Choose a new password</h2>
            <p class="text-xs text-slate-500 mb-6">Use at least 12 characters with upper- and lowercase letters, a number, and a symbol. Passwords found in known breaches are rejected.</p>

            @if($errors->any())
                <div class="mb-4 bg-rose-50 border border-rose-300 text-rose-800 px-3 py-2 rounded-lg text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.password.reset.submit') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Officer Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $email) }}" required autocomplete="username" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-wbb-600 focus:border-wbb-600">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">New Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required minlength="12" autocomplete="new-password" class="w-full pl-3 pr-16 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-wbb-600 focus:border-wbb-600">
                        <button type="button" id="toggle-password-visibility" aria-controls="password" aria-label="Show password" aria-pressed="false" data-password-visibility-toggle data-password-label="password" class="absolute inset-y-0 right-3 flex items-center text-xs font-semibold text-wbb-700 hover:text-wbb-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-wbb-600 rounded">Show</button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="12" autocomplete="new-password" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-wbb-600 focus:border-wbb-600">
                </div>

                <button type="submit" class="w-full bg-wbb-800 hover:bg-wbb-700 text-white font-bold py-3 px-4 rounded-xl text-sm shadow-md transition">Save new password</button>
            </form>
        </div>
    </div>
</body>
</html>
