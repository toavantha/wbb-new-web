@extends('layouts.admin')

@section('title', 'Homepage Slideshow')
@section('page_title', 'Homepage Slideshow')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-xs text-slate-500">Add or remove the photographs in the homepage hero. Each active photograph plays with its Ken Burns effect, in display order.</p>
        <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex items-center gap-1.5 self-start rounded-xl bg-wbb-800 px-4 py-2 text-xs font-bold text-white transition hover:bg-wbb-700">
            <i data-lucide="plus" class="h-4 w-4 text-amber-400"></i>
            <span>Add Photograph</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="border-b border-slate-200 bg-slate-50 text-[10px] font-bold uppercase text-slate-700">
                    <tr>
                        <th class="px-6 py-4">Photograph</th>
                        <th class="px-4 py-4">Ken Burns effect</th>
                        <th class="px-4 py-4">Visibility</th>
                        <th class="px-4 py-4">Order</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($slides as $slide)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($slide->imageUrl())
                                        <img src="{{ $slide->imageUrl() }}" alt="" class="h-16 w-28 rounded-xl object-cover">
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-900">{{ basename($slide->image_path) }}</div>
                                        @if($slide->isUploadedFile() && $photoUploaders->has($slide->id))
                                            <span class="mt-1 inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">
                                                Photo by {{ $photoUploaders->get($slide->id) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">{{ $slide->motionLabel() }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded px-2 py-1 text-[10px] font-bold {{ $slide->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $slide->is_active ? 'Published' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="px-4 py-4">{{ $slide->sort_order }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="rounded p-1.5 text-slate-400 transition hover:text-wbb-700" title="Edit photograph">
                                        <i data-lucide="edit-3" class="h-4 w-4"></i>
                                    </a>
                                    <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" data-confirm="Remove this homepage photograph?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded p-1.5 text-slate-400 transition hover:text-rose-600" title="Remove photograph">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">No homepage photographs have been added.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($slides->hasPages())
            <div class="border-t border-slate-200 p-4">{{ $slides->links() }}</div>
        @endif
    </div>
</div>
@endsection
