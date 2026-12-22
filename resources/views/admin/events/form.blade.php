@php
    $isEditing = isset($event);
    $fieldSuffix = fn (string $locale): string => $locale === 'en' ? '' : '_'.$locale;
@endphp

<form action="{{ $isEditing ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if($isEditing)
        @method('PUT')
    @endif

    <div>
        <label for="event_date" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Date of Event *</label>
        <x-date-input name="event_date" id="event_date" :value="old('event_date', $isEditing ? $event->event_date : now())" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600" />
        @error('event_date')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    @foreach(['en' => 'English', 'si' => 'Sinhala', 'ta' => 'Tamil'] as $locale => $language)
        @php($suffix = $fieldSuffix($locale))
        <fieldset class="space-y-4 rounded-xl border border-slate-200 p-4">
            <legend class="px-2 text-sm font-extrabold uppercase tracking-wider text-wbb-800">{{ $language }}{{ $locale === 'en' ? ' *' : '' }}</legend>

            <div>
                <label for="name{{ $suffix }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Name of Event *</label>
                <input type="text" name="name{{ $suffix }}" id="name{{ $suffix }}" value="{{ old('name'.$suffix, $isEditing ? $event->getAttribute('name'.$suffix) : '') }}" @required($locale === 'en') maxlength="191" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                @error('name'.$suffix)
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="venue{{ $suffix }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Venue *</label>
                <input type="text" name="venue{{ $suffix }}" id="venue{{ $suffix }}" value="{{ old('venue'.$suffix, $isEditing ? $event->getAttribute('venue'.$suffix) : '') }}" @required($locale === 'en') maxlength="191" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                @error('venue'.$suffix)
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description{{ $suffix }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Description *</label>
                <textarea name="description{{ $suffix }}" id="description{{ $suffix }}" rows="5" @required($locale === 'en') class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">{{ old('description'.$suffix, $isEditing ? $event->getAttribute('description'.$suffix) : '') }}</textarea>
                @error('description'.$suffix)
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image{{ $suffix }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Image {{ $locale === 'en' && ! $isEditing ? '*' : '' }}</label>
                @if($isEditing && $event->storedImageUrl($locale))
                    <img src="{{ $event->storedImageUrl($locale) }}" alt="" class="mb-3 h-36 w-full rounded-xl object-cover">
                @endif
                <input type="file" name="image{{ $suffix }}" id="image{{ $suffix }}" accept="image/jpeg,image/png,image/webp" @required($locale === 'en' && ! $isEditing) class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-wbb-800 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                <p class="mt-1 text-[11px] text-slate-500">
                    JPG, PNG, or WebP up to 4 MB.
                    @if($locale === 'en')
                        {{ $isEditing ? 'Leave this empty to keep the current English image.' : 'This image is shown when a language does not have its own image.' }}
                    @else
                        Optional. Leave empty to show the English image on the {{ $language }} page.
                    @endif
                </p>
                @error('image'.$suffix)
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </fieldset>
    @endforeach

    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
        <a href="{{ route('admin.events.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-xl bg-wbb-800 px-6 py-2.5 text-xs font-bold text-white shadow-md hover:bg-wbb-700">
            {{ $isEditing ? 'Save Changes' : 'Publish Event' }}
        </button>
    </div>
</form>
