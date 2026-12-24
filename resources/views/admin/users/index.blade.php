@extends('layouts.admin')

@section('title', 'User Registrations')
@section('page_title', 'Pending CMS Registrations')

@section('content')
<div class="space-y-6">
    <p class="text-xs text-slate-500">New requests appear here immediately. Applicants must verify their email before an administrator can approve CMS access and assign an admin or editor role; rejected requests are deleted.</p>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="border-b border-slate-200 bg-slate-50 text-[10px] font-bold uppercase text-slate-700">
                    <tr>
                        <th class="px-6 py-4">Applicant</th>
                        <th class="px-4 py-4">Requested</th>
                        <th class="px-6 py-4 text-right">Review</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pendingUsers as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $user->name }}</div>
                                <div class="mt-0.5 text-slate-500">{{ $user->email }}</div>
                                @if(! $user->hasVerifiedEmail())
                                    <span class="mt-2 inline-flex rounded-full bg-amber-50 px-2 py-1 text-[10px] font-bold text-amber-800">Awaiting email verification</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-slate-500">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if($user->hasVerifiedEmail())
                                        <form action="{{ route('admin.users.approve', $user) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <label for="role-{{ $user->id }}" class="sr-only">Role for {{ $user->name }}</label>
                                            <select name="role" id="role-{{ $user->id }}" required class="rounded-lg border border-slate-300 bg-white px-2 py-2 font-medium text-slate-700">
                                                <option value="editor" @selected($user->role === 'editor')>Editor</option>
                                                <option value="admin" @selected($user->role === 'admin')>Administrator</option>
                                            </select>
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-2 font-bold text-white transition hover:bg-emerald-700">Approve</button>
                                        </form>
                                    @else
                                        <button type="button" disabled title="Email verification is required before approval." class="cursor-not-allowed rounded-lg bg-slate-200 px-3 py-2 font-bold text-slate-500">Awaiting verification</button>
                                    @endif
                                    <form action="{{ route('admin.users.reject', $user) }}" method="POST" data-confirm="Reject and delete this registration request?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-2 font-bold text-rose-700 transition hover:bg-rose-50">Reject</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-12 text-center text-slate-400">There are no pending registration requests.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendingUsers->hasPages())
            <div class="border-t border-slate-200 p-4">{{ $pendingUsers->links() }}</div>
        @endif
    </div>
</div>
@endsection
