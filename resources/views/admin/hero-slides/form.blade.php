@php
    $isEditing = isset($heroSlide);
    $selectedMotion = old('motion', $isEditing ? $heroSlide->motion : ($suggestedMotion ?? 'zoom-in'));
@endphp

<form action="{{ $isEditing ? route('admin.hero-slides.update', $heroSlide) : route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if($isEditing)
        @method('PUT')
    @endif

    <p class="text-xs text-slate-500">Use a wide photograph. The homepage slowly zooms or pans it.</p>

    @if($isEditing && $heroSlide->imageUrl())
        <img src="{{ $heroSlide->imageUrl() }}" alt="" class="h-40 w-full rounded-xl object-cover">
    @endif

    <div>
        <label for="image" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
            Photograph {{ $isEditing ? '' : '*' }}
        </label>
        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" @required(! $isEditing) class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-wbb-800 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
        <p class="mt-1 text-[11px] text-slate-500">JPG, PNG, or WebP up to 4 MB.{{ $isEditing ? ' Leave this empty to keep the current photograph.' : '' }}</p>
        @error('image')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="motion" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Ken Burns effect *</label>
            <select name="motion" id="motion" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                @foreach(\App\Models\HeroSlide::MOTIONS as $motion => $label)
                    <option value="{{ $motion }}" @selected($selectedMotion === $motion)>{{ $label }}</option>
                @endforeach
            </select>
            @error('motion')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="sort_order" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Display order *</label>
            <input type="number" name="sort_order" id="sort_order" min="0" max="999999" value="{{ old('sort_order', $isEditing ? $heroSlide->sort_order : ($nextSortOrder ?? 1)) }}" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
            @error('sort_order')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $isEditing ? $heroSlide->is_active : true)) class="h-4 w-4 rounded border-slate-300 text-wbb-600">
        <span>Active and visible on the homepage</span>
    </label>

    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
        <a href="{{ route('admin.hero-slides.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-xl bg-wbb-800 px-6 py-2.5 text-xs font-bold text-white shadow-md hover:bg-wbb-700">
            {{ $isEditing ? 'Save Changes' : 'Add Photograph' }}
        </button>
    </div>
</form>
