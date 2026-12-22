@extends('layouts.admin')

@section('title', 'Video Gallery')
@section('page_title', 'Video Gallery')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between gap-4">
        <p class="text-xs text-slate-500">Manage the videos shown on the public Video Gallery. English is required. Leave Sinhala or Tamil blank to show the English text in that language.</p>
        <a href="{{ route('admin.videos.create') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-wbb-800 px-4 py-2 text-xs font-bold text-white transition hover:bg-wbb-700">
            <i data-lucide="plus" class="h-4 w-4 text-amber-400"></i>
            <span>Add Video</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="border-b border-slate-200 bg-slate-50 text-[10px] font-bold uppercase text-slate-700">
                    <tr>
                        <th class="px-6 py-4">Title</th>
                        <th class="px-4 py-4">Uploaded</th>
                        <th class="px-4 py-4">Video link</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($videos as $video)
                        <tr class="hover:bg-slate-50">
                            <td class="max-w-md px-6 py-4">
                                <p class="line-clamp-2 font-semibold text-slate-900">{{ $video->title }}</p>
                                <p class="mt-1 line-clamp-1 text-slate-400">{{ $video->description }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">{{ $video->uploaded_at?->format('d/m/Y') }}</td>
                            <td class="max-w-xs px-4 py-4">
                                <p class="truncate">{{ $video->video_url }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-2 py-1 text-[10px] font-bold {{ $video->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $video->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.videos.edit', $video) }}" class="rounded p-1.5 text-slate-500 transition hover:text-wbb-700" title="Edit video">
                                        <i data-lucide="edit-3" class="h-4 w-4"></i>
                                    </a>
                                    <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" data-confirm="Delete this video?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded p-1.5 text-slate-500 transition hover:text-rose-600" title="Delete video">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">No videos created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($videos->hasPages())
            <div class="border-t border-slate-200 p-4">
                {{ $videos->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
