@extends('layouts.admin')

@section('title', 'Events')
@section('page_title', 'Events')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-xs text-slate-500">Publish events in English, Sinhala, and Tamil. Each event needs a date, name, venue, description, and image.</p>
        <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-1.5 self-start rounded-xl bg-wbb-800 px-4 py-2 text-xs font-bold text-white transition hover:bg-wbb-700">
            <i data-lucide="plus" class="h-4 w-4 text-amber-400"></i>
            <span>Add Event</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="border-b border-slate-200 bg-slate-50 text-[10px] font-bold uppercase text-slate-700">
                    <tr>
                        <th class="px-6 py-4">Event</th>
                        <th class="px-4 py-4">Date of Event</th>
                        <th class="px-4 py-4">Venue</th>
                        <th class="px-4 py-4">Languages</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($events as $event)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($event->imageUrl('en'))
                                        <img src="{{ $event->imageUrl('en') }}" alt="" class="h-14 w-20 rounded-xl object-cover">
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $event->name }}</div>
                                        <div class="mt-0.5 text-[11px] text-slate-500">{{ $event->name_si }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $event->name_ta }}</div>
                                        @if($photoUploaders->has($event->id))
                                            <span class="mt-1 inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">
                                                Image by {{ $photoUploaders->get($event->id) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">{{ $event->event_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-4">{{ $event->venue }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded bg-slate-100 px-2 py-1 text-[10px] font-bold text-slate-700">EN SI TA</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.events.edit', $event) }}" class="rounded p-1.5 text-slate-400 transition hover:text-wbb-700" title="Edit event">
                                        <i data-lucide="edit-3" class="h-4 w-4"></i>
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" data-confirm="Remove this event?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded p-1.5 text-slate-400 transition hover:text-rose-600" title="Remove event">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">No events have been published.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($events->hasPages())
            <div class="border-t border-slate-200 p-4">{{ $events->links() }}</div>
        @endif
    </div>
</div>
@endsection
