@extends('layouts.admin')

@section('title', $heading)
@section('page_title', $heading)

@section('content')
<div class="mx-auto max-w-5xl">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <div class="mb-6 border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-slate-900">Edit {{ $heading }}</h2>
            <p class="mt-1 text-xs text-slate-500">English is required. Leave Sinhala or Tamil blank to show the English text in that language.</p>
        </div>

        <form action="{{ route('admin.legal.update', $legalPage->slug) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            @foreach(['en' => 'English', 'si' => 'Sinhala', 'ta' => 'Tamil'] as $locale => $language)
                @php($titleField = $locale === 'en' ? 'title' : 'title_'.$locale)
                @php($bodyField = $locale === 'en' ? 'body' : 'body_'.$locale)
                <fieldset class="space-y-4 rounded-xl border border-slate-200 p-4">
                    <legend class="px-2 text-xs font-bold uppercase tracking-wider text-wbb-800">{{ $language }}</legend>
                    <div>
                        <label for="{{ $titleField }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Title{{ $locale === 'en' ? ' *' : '' }}</label>
                        <input type="text" name="{{ $titleField }}" id="{{ $titleField }}" value="{{ old($titleField, $legalPage->{$titleField}) }}" @required($locale === 'en') maxlength="191" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                        @error($titleField)<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="{{ $bodyField }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Page text{{ $locale === 'en' ? ' *' : '' }}</label>
                        <textarea name="{{ $bodyField }}" id="{{ $bodyField }}" rows="10" @required($locale === 'en') maxlength="20000" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">{{ old($bodyField, $legalPage->{$bodyField}) }}</textarea>
                        @error($bodyField)<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </fieldset>
            @endforeach

            <div class="flex items-center justify-end border-t border-slate-100 pt-4">
                <button type="submit" class="rounded-xl bg-wbb-800 px-6 py-2.5 text-xs font-bold text-white shadow-md hover:bg-wbb-700">Save {{ $heading }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
