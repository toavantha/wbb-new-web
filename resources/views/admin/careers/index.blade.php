@extends('layouts.admin')

@section('title', 'Manage Careers & Vacancies')
@section('page_title', 'Job Vacancies & Opportunities')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs text-slate-500">Post open job advertisements, qualifications, closing dates, and TOR documents. Expired vacancies move to the expired tab automatically.</p>
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.careers.index', ['status' => 'current']) }}" class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ $status === 'current' ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Open Vacancies ({{ $currentCount }})
                </a>
                <a href="{{ route('admin.careers.index', ['status' => 'expired']) }}" class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ $status === 'expired' ? 'bg-rose-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Expired Vacancies ({{ $expiredCount }})
                </a>
            </div>
        </div>
        <a href="{{ route('admin.careers.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-wbb-800 hover:bg-wbb-700 text-white font-bold text-xs transition shrink-0">
            <i data-lucide="plus" class="w-4 h-4 text-amber-400"></i>
            <span>Add Vacancy</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="py-4 px-6">Job Title</th>
                        <th class="py-4 px-4">Department</th>
                        <th class="py-4 px-4">Type</th>
                        <th class="py-4 px-4">Location</th>
                        <th class="py-4 px-4">Closing Date</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($careers as $job)
                        <tr class="hover:bg-slate-50">
                            <td class="py-4 px-6">
                                <div class="flex flex-wrap items-center gap-2">
                                    <div class="font-bold text-slate-900 text-sm">{{ $job->title }}</div>
                                    @if($job->isExtended())
                                        <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-900">
                                            <i data-lucide="clock-alert" class="h-3 w-3"></i>
                                            Extended
                                        </span>
                                    @endif
                                </div>
                                @if($job->salary_scale)
                                    <div class="text-[11px] text-amber-700 font-medium">{{ $job->salary_scale }}</div>
                                @endif
                                @if($uploaders->has($job->id))
                                    <span class="mt-1 inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">
                                        Documents uploaded by {{ $uploaders->get($job->id) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-700">
                                {{ $job->department }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-wbb-800 uppercase">
                                    {{ $job->employment_type }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-slate-500">
                                {{ $job->location }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-mono text-slate-500">
                                {{ $job->closing_date ? $job->closing_date->format('d/m/Y') : 'Open' }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $job->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $job->is_active ? 'Active' : 'Closed' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button"
                                            data-open-extend-modal
                                            data-extend-url="{{ route('admin.careers.extend-deadline', $job) }}"
                                            data-title="{{ $job->title }}"
                                            data-deadline="{{ $job->closing_date?->format('Y-m-d') }}"
                                            class="p-1.5 rounded text-amber-600 transition hover:bg-amber-50 hover:text-amber-800"
                                            title="Extend closing date">
                                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                                    </button>
                                    <a href="{{ route('admin.careers.edit', $job->id) }}" class="p-1.5 text-slate-400 hover:text-wbb-700 rounded transition" title="Edit">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.careers.destroy', $job->id) }}" method="POST" data-confirm="Delete this vacancy?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded transition" title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">No vacancies posted.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($careers->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $careers->links() }}
            </div>
        @endif
    </div>
</div>

<div id="extend-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-md space-y-4 rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="flex items-center gap-2 text-sm font-bold text-slate-900">
                <i data-lucide="calendar-plus" class="h-4 w-4 text-amber-600"></i>
                <span>Extend Vacancy Closing Date</span>
            </h3>
            <button type="button" data-close-extend-modal class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>
        <form id="extend-form" action="" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <p id="extend-notice-title" class="text-xs font-semibold text-slate-700"></p>
            <div class="text-[11px] text-slate-500">
                Current closing date: <span id="extend-current-deadline" class="font-bold text-slate-800"></span>
            </div>
            <div>
                <label for="new_deadline_date" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-700">New closing date *</label>
                <x-date-input name="new_deadline_date" id="new_deadline_date" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm focus:ring-2 focus:ring-wbb-600" />
                <p class="mt-1 text-[11px] text-slate-400">The vacancy is marked Extended and returns to Open Vacancies when the new date is today or later.</p>
            </div>
            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-2">
                <button type="button" data-close-extend-modal class="rounded-xl px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100">Cancel</button>
                <button type="submit" class="rounded-xl bg-amber-500 px-4 py-2 text-xs font-bold text-slate-950 shadow-xs hover:bg-amber-400">Confirm Extension</button>
            </div>
        </form>
    </div>
</div>
@endsection
