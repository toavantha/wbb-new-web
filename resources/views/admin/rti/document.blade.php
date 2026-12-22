@extends('layouts.admin')

@section('title', $sectionLabel)
@section('page_title', $sectionLabel)

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-slate-900">{{ $sectionLabel }}</h2>
            <p class="mt-1 text-xs text-slate-500">Upload the PDF shown on the public page. English is required. Sinhala and Tamil files are optional and replace the English PDF for those languages.</p>
        </div>

        <form action="{{ route('admin.rti.documents.update', $section) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            @foreach(['en' => 'English', 'si' => 'Sinhala', 'ta' => 'Tamil'] as $locale => $language)
                @php
                    $field = $locale === 'en' ? 'file' : 'file_'.$locale;
                    $fileAttribute = $locale === 'en' ? 'file_path' : 'file_path_'.$locale;
                    $hasFile = $rtiDocument instanceof \App\Models\RtiDocument && $rtiDocument->hasOwnFile($locale);
                    $storedName = $hasFile ? basename((string) $rtiDocument->getAttribute($fileAttribute)) : null;
                @endphp
                <div>
                    <label for="{{ $field }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">{{ $language }} PDF {{ $locale === 'en' && ! $hasFile ? '*' : '' }}</label>
                    @if($hasFile)
                        <p class="mb-2 text-xs font-semibold text-slate-600">Current file: {{ $storedName }}</p>
                    @endif
                    <input type="file" name="{{ $field }}" id="{{ $field }}" accept="application/pdf,.pdf" @required($locale === 'en' && ! $hasFile) class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-wbb-800 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <p class="mt-1 text-[11px] text-slate-500">PDF up to 20 MB.@if($locale !== 'en') Leave empty to show the English PDF on the {{ $language }} page.@endif</p>
                    @error($field)
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div class="flex items-center justify-end border-t border-slate-100 pt-4">
                <button type="submit" class="rounded-xl bg-wbb-800 px-6 py-2.5 text-xs font-bold text-white shadow-md hover:bg-wbb-700">Save Document</button>
            </div>
        </form>
    </div>
</div>
@endsection
