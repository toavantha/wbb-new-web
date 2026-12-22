@extends('layouts.admin')

@section('title', 'RTI Regulations')
@section('page_title', 'RTI Regulations')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-slate-900">Add a regulation</h2>
            <p class="mt-1 text-xs text-slate-500">Upload one PDF at a time. Each language can have more than one document. Visitors see the documents for their language.</p>
        </div>

        <form action="{{ route('admin.rti.regulations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="locale" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Language *</label>
                <select name="locale" id="locale" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm">
                    @foreach(['en' => 'English', 'si' => 'Sinhala', 'ta' => 'Tamil'] as $locale => $language)
                        <option value="{{ $locale }}" @selected(old('locale', 'en') === $locale)>{{ $language }}</option>
                    @endforeach
                </select>
                @error('locale')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="title" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Title *</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required maxlength="200" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm">
                <p class="mt-1 text-[11px] text-slate-500">Shown on the public regulations page. Use the language selected above.</p>
                @error('title')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="file" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">PDF *</label>
                <input type="file" name="file" id="file" accept="application/pdf,.pdf" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-wbb-800 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                <p class="mt-1 text-[11px] text-slate-500">PDF up to 20 MB.</p>
                @error('file')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end border-t border-slate-100 pt-4">
                <button type="submit" class="rounded-xl bg-wbb-800 px-6 py-2.5 text-xs font-bold text-white shadow-md hover:bg-wbb-700">Add Document</button>
            </div>
        </form>
    </div>

    @foreach(['en' => 'English', 'si' => 'Sinhala', 'ta' => 'Tamil'] as $locale => $language)
        @php
            $localeDocuments = $documents->get($locale, collect());
        @endphp
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <h2 class="text-base font-bold text-slate-900">{{ $language }}</h2>
            @if($localeDocuments->isEmpty())
                <p class="mt-2 text-xs text-slate-500">No {{ $language }} documents yet.</p>
            @else
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach($localeDocuments as $document)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $document->title }}</p>
                                <p class="truncate text-[11px] text-slate-500">{{ basename($document->file_path) }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-1">
                                @if(\App\Support\StoredFileAccess::allows(auth()->user(), $document->file_path))
                                    <a href="{{ route('admin.files.show', ['path' => $document->file_path]) }}" target="_blank" rel="noopener noreferrer" class="rounded p-1.5 text-slate-400 transition hover:text-wbb-700" title="View">
                                        <i data-lucide="external-link" class="h-4 w-4"></i>
                                    </a>
                                @endif
                                <form action="{{ route('admin.rti.regulations.destroy', $document) }}" method="POST" data-confirm="Remove this regulation document?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded p-1.5 text-slate-400 transition hover:text-rose-600" title="Remove">
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endforeach
</div>
@endsection
