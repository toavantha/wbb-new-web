<form action="{{ $action }}" method="POST" class="space-y-5">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    <p class="text-xs text-slate-500">The English title is required. Short description is optional. Leave Sinhala or Tamil blank to show the English text in that language. Use a YouTube, Vimeo, or Dailymotion link, or a direct https link to an MP4, WebM, OGG, or MOV file.</p>

    @foreach(['en' => 'English', 'si' => 'Sinhala', 'ta' => 'Tamil'] as $locale => $language)
        @php
            $titleField = $locale === 'en' ? 'title' : 'title_'.$locale;
            $descriptionField = $locale === 'en' ? 'description' : 'description_'.$locale;
        @endphp
        <fieldset class="space-y-3 rounded-xl border border-slate-200 p-4">
            <legend class="px-2 text-xs font-extrabold uppercase tracking-wider text-wbb-800">{{ $language }}</legend>
            <div>
                <label for="{{ $titleField }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Title{{ $locale === 'en' ? ' *' : '' }}</label>
                <input type="text" name="{{ $titleField }}" id="{{ $titleField }}" maxlength="191" value="{{ old($titleField, $video?->getAttribute($titleField)) }}" @required($locale === 'en') class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                @error($titleField)
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="{{ $descriptionField }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Short description</label>
                <textarea name="{{ $descriptionField }}" id="{{ $descriptionField }}" rows="3" maxlength="1000" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">{{ old($descriptionField, $video?->getAttribute($descriptionField)) }}</textarea>
                @error($descriptionField)
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </fieldset>
    @endforeach

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="uploaded_at" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Date uploaded *</label>
            <x-date-input name="uploaded_at" id="uploaded_at" :value="old('uploaded_at', $video?->uploaded_at)" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600" />
            @error('uploaded_at')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="video_url" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Video URL *</label>
            <input type="url" name="video_url" id="video_url" maxlength="2048" value="{{ old('video_url', $video?->video_url) }}" required placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
            @error('video_url')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $video?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-wbb-600">
        <span>Active and visible on the Video Gallery</span>
    </label>

    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
        <a href="{{ route('admin.videos.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-xl bg-wbb-800 px-6 py-2.5 text-xs font-bold text-white shadow-md hover:bg-wbb-700">
            {{ $method === 'PUT' ? 'Save Changes' : 'Add Video' }}
        </button>
    </div>
</form>
