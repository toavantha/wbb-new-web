@extends('layouts.admin')

@section('title', 'Publication of Contract Awards')
@section('page_title', 'Publication of Contract Awards')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-xs text-slate-500">Upload contract award documents with the title and the date they were published.</p>
        <a href="{{ route('admin.contract-awards.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-wbb-800 hover:bg-wbb-700 text-white font-bold text-xs shadow-xs transition shrink-0">
            <i data-lucide="plus" class="w-4 h-4 text-amber-400"></i>
            <span>Upload Document</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 font-bold">Title</th>
                        <th class="px-4 py-3 font-bold">Published Date</th>
                        <th class="px-4 py-3 font-bold">Document</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                        <th class="px-4 py-3 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($awards as $award)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $award->title }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $award->published_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                <a href="{{ route('contract-awards.view', $award) }}" target="_blank" rel="noopener" class="font-bold text-wbb-700 hover:underline">
                                    View
                                </a>
                                <span class="text-slate-400">({{ $award->file_size ?: 'file' }})</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $award->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $award->is_active ? 'Published' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.contract-awards.edit', $award) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Edit</a>
                                    <form action="{{ route('admin.contract-awards.destroy', $award) }}" method="POST" data-confirm="Are you sure you want to delete this contract award document?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">No contract award documents have been uploaded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($awards->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $awards->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
