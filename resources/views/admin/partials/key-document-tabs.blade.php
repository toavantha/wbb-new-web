<div class="flex flex-wrap gap-2">
    <a href="{{ route('admin.publications.index') }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ request()->routeIs('admin.publications.*') ? 'bg-wbb-800 text-white shadow-xs' : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
        Documents
    </a>
    <a href="{{ route('admin.downloads.index') }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ request()->routeIs('admin.downloads.*') ? 'bg-wbb-800 text-white shadow-xs' : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
        Forms & Handbooks
    </a>
</div>
