@extends('layouts.admin')

@section('title', 'Newsletters')
@section('page_title', 'Newsletters')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-xs text-slate-500">Upload newsletters in English, Sinhala, and Tamil. Each issue needs a date, title, description, and PDF.</p>
        <a href="{{ route('admin.newsletters.create') }}" class="inline-flex items-center gap-1.5 self-start rounded-xl bg-wbb-800 px-4 py-2 text-xs font-bold text-white transition hover:bg-wbb-700">
            <i data-lucide="plus" class="h-4 w-4 text-amber-400"></i>
            <span>Add Newsletter</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="border-b border-slate-200 bg-slate-50 text-[10px] font-bold uppercase text-slate-700">
                    <tr>
                        <th class="px-6 py-4">Newsletter</th>
                        <th class="px-4 py-4">Issue date</th>
                        <th class="px-4 py-4">Files</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($newsletters as $newsletter)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $newsletter->title }}</div>
                                <div class="mt-0.5 text-[11px] text-slate-500">{{ $newsletter->title_si }}</div>
                                <div class="text-[11px] text-slate-500">{{ $newsletter->title_ta }}</div>
                                @if($fileUploaders->has($newsletter->id))
                                    <span class="mt-1 inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">
                                        File by {{ $fileUploaders->get($newsletter->id) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4">{{ $newsletter->published_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded bg-slate-100 px-2 py-1 text-[10px] font-bold text-slate-700">
                                    EN{{ $newsletter->hasOwnFile('si') ? ' SI' : '' }}{{ $newsletter->hasOwnFile('ta') ? ' TA' : '' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.newsletters.edit', $newsletter) }}" class="rounded p-1.5 text-slate-400 transition hover:text-wbb-700" title="Edit newsletter">
                                        <i data-lucide="edit-3" class="h-4 w-4"></i>
                                    </a>
                                    <form action="{{ route('admin.newsletters.destroy', $newsletter) }}" method="POST" data-confirm="Remove this newsletter?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded p-1.5 text-slate-400 transition hover:text-rose-600" title="Remove newsletter">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">No newsletters have been published.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($newsletters->hasPages())
            <div class="border-t border-slate-200 p-4">{{ $newsletters->links() }}</div>
        @endif
    </div>
</div>
@endsection
