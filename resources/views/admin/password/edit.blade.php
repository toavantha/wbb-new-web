@extends('layouts.admin')

@section('title', 'Change Password')
@section('page_title', 'Change Your Password')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-slate-900">Update Account Password</h2>
            <p class="mt-1 text-xs text-slate-500">
                @if(auth()->user()->must_change_password)
                    Your administrator set a temporary password. Change it now to continue using the CMS.
                @else
                    Confirm your current password before choosing a new one.
                @endif
            </p>
        </div>

        <form action="{{ route('admin.password.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Current Password</label>
                <div class="relative">
                    <input type="password" name="current_password" id="current_password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 pr-16 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                    <button type="button" aria-controls="current_password" aria-label="Show current password" aria-pressed="false" data-password-visibility-toggle data-password-label="current password" class="absolute inset-y-0 right-3 flex items-center text-xs font-semibold text-wbb-700 hover:text-wbb-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-wbb-600 rounded">Show</button>
                </div>
                @error('current_password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">New Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 pr-16 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                    <button type="button" aria-controls="password" aria-label="Show new password" aria-pressed="false" data-password-visibility-toggle data-password-label="new password" class="absolute inset-y-0 right-3 flex items-center text-xs font-semibold text-wbb-700 hover:text-wbb-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-wbb-600 rounded">Show</button>
                </div>
                <p class="mt-1 text-xs text-slate-500">At least 12 characters with upper- and lowercase letters, a number, and a symbol. It must differ from your current password and must not appear in known breaches.</p>
                @error('password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Confirm New Password</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 pr-16 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                    <button type="button" aria-controls="password_confirmation" aria-label="Show password confirmation" aria-pressed="false" data-password-visibility-toggle data-password-label="password confirmation" class="absolute inset-y-0 right-3 flex items-center text-xs font-semibold text-wbb-700 hover:text-wbb-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-wbb-600 rounded">Show</button>
                </div>
            </div>

            <div class="flex justify-end border-t border-slate-100 pt-4">
                <button type="submit" class="rounded-xl bg-wbb-800 px-6 py-2.5 text-xs font-bold text-white shadow-md transition hover:bg-wbb-700">
                    Change Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
