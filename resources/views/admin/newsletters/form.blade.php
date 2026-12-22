@php
    $isEditing = isset($newsletter);
    $fieldSuffix = fn (string $locale): string => $locale === 'en' ? '' : '_'.$locale;
@endphp

<form action="{{ $isEditing ? route('admin.newsletters.update', $newsletter) : route('admin.newsletters.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if($isEditing)
        @method('PUT')
    @endif

    <div>
        <label for="published_date" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Issue date *</label>
        <x-date-input name="published_date" id="published_date" :value="old('published_date', $isEditing ? $newsletter->published_date : now())" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600" />
        @error('published_date')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    @foreach(['en' => 'English', 'si' => 'Sinhala', 'ta' => 'Tamil'] as $locale => $language)
        @php($suffix = $fieldSuffix($locale))
        <fieldset class="space-y-4 rounded-xl border border-slate-200 p-4">
            <legend class="px-2 text-sm font-extrabold uppercase tracking-wider text-wbb-800">{{ $language }}{{ $locale === 'en' ? ' *' : '' }}</legend>

            <div>
                <label for="title{{ $suffix }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Title *</label>
                <input type="text" name="title{{ $suffix }}" id="title{{ $suffix }}" value="{{ old('title'.$suffix, $isEditing ? $newsletter->getAttribute('title'.$suffix) : '') }}" @required($locale === 'en') maxlength="191" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                @error('title'.$suffix)
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description{{ $suffix }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Description *</label>
                <textarea name="description{{ $suffix }}" id="description{{ $suffix }}" rows="5" @required($locale === 'en') class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">{{ old('description'.$suffix, $isEditing ? $newsletter->getAttribute('description'.$suffix) : '') }}</textarea>
                @error('description'.$suffix)
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="file{{ $suffix }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Newsletter PDF {{ $locale === 'en' && ! $isEditing ? '*' : '' }}</label>
                @if($isEditing && $newsletter->hasOwnFile($locale))
                    <p class="mb-2 text-xs font-semibold text-slate-600">Current file: {{ basename($newsletter->getAttribute($locale === 'en' ? 'file_path' : 'file_path'.$suffix)) }}</p>
                @endif
                <input type="file" name="file{{ $suffix }}" id="file{{ $suffix }}" accept="application/pdf,.pdf" @required($locale === 'en' && ! $isEditing) class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-wbb-800 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                <p class="mt-1 text-[11px] text-slate-500">
                    PDF up to 20 MB.
                    @if($locale === 'en')
                        {{ $isEditing ? 'Leave this empty to keep the current English newsletter.' : 'This file is offered when a language does not have its own PDF.' }}
                    @else
                        Optional. Leave empty to offer the English PDF on the {{ $language }} page.
                    @endif
                </p>
                @error('file'.$suffix)
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </fieldset>
    @endforeach

    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
        <a href="{{ route('admin.newsletters.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-xl bg-wbb-800 px-6 py-2.5 text-xs font-bold text-white shadow-md hover:bg-wbb-700">
            {{ $isEditing ? 'Save Changes' : 'Publish Newsletter' }}
        </button>
    </div>
</form>
