<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
    <div class="sm:col-span-2">
        <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Title *</label>
        <input type="text" name="title" id="title" value="{{ old('title', isset($award) ? $award->title : '') }}" required maxlength="191" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-wbb-600">
        @error('title')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="published_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Published Date *</label>
        <x-date-input name="published_date" id="published_date" :value="old('published_date', isset($award) ? $award->published_date : now())" required class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-wbb-600" />
        @error('published_date')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="document" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Document {{ isset($award) ? '' : '*' }}</label>
        <input type="file" name="document" id="document" accept=".pdf,.docx,.zip,application/pdf" @required(! isset($award)) class="w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-wbb-800 file:px-3 file:py-2 file:text-xs file:font-bold file:text-white">
        @if(isset($award) && $award->file_path)
            <p class="mt-1 text-[11px] text-slate-500">Current: {{ basename($award->file_path) }} ({{ $award->file_size }})</p>
        @endif
        @error('document')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<fieldset class="space-y-4 rounded-xl border-2 border-slate-200 p-5 bg-white">
    <legend class="px-2 text-xs font-black uppercase tracking-wider text-wbb-800">Optional translations</legend>
    <div>
        <label for="title_si" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Sinhala title</label>
        <input type="text" name="title_si" id="title_si" value="{{ old('title_si', isset($award) ? $award->title_si : '') }}" maxlength="191" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-wbb-600">
        @error('title_si')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="title_ta" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tamil title</label>
        <input type="text" name="title_ta" id="title_ta" value="{{ old('title_ta', isset($award) ? $award->title_ta : '') }}" maxlength="191" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-wbb-600">
        @error('title_ta')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</fieldset>

<label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', isset($award) ? $award->is_active : true) ? 'checked' : '' }} class="w-4 h-4 text-wbb-800 rounded border-slate-300 focus:ring-wbb-600">
    Show on the public site
</label>
