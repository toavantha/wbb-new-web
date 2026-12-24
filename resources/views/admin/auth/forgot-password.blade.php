<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Forgot Password | Welfare Benefits Board</title>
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
            <h2 class="text-lg font-bold text-slate-900 mb-1">Reset your password</h2>
            <p class="text-xs text-slate-500 mb-6">Enter the email address registered for your CMS account. If it matches an account, we will send a password reset link.</p>

            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-300 text-emerald-800 px-3 py-2 rounded-lg text-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-rose-50 border border-rose-300 text-rose-800 px-3 py-2 rounded-lg text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.password.email') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Officer Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="username" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-wbb-600 focus:border-wbb-600">
                </div>
                <button type="submit" class="w-full bg-wbb-800 hover:bg-wbb-700 text-white font-bold py-3 px-4 rounded-xl text-sm shadow-md transition">Send password reset link</button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
                <a href="{{ route('admin.login') }}" class="hover:text-wbb-700 font-semibold inline-flex items-center justify-center gap-1">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Return to sign in</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
