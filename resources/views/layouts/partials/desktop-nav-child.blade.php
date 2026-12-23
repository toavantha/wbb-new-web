@php
    $depth = $depth ?? 0;
    $itemPadding = match ($depth) {
        0 => 'px-4 py-2',
        1 => 'py-1.5 pr-4 pl-7',
        default => 'py-1.5 pr-4 pl-10',
    };
    $itemSize = match (true) {
        $depth >= 2 && $isTamilNav => 'text-[10px] leading-tight xl:text-[11px]',
        $depth >= 2 => 'text-[11px] leading-tight xl:text-xs',
        $isTamilNav => 'text-[11px] leading-tight xl:text-xs',
        $isSinhalaNav => 'text-[10px] leading-tight xl:text-[11px]',
        default => 'text-xs xl:text-[13px]',
    };
    $itemWeight = ! empty($childLink['active']) ? 'font-bold' : ($depth >= 1 ? 'font-normal' : '');
@endphp
<a href="{{ $childLink['href'] }}"
    @if(! empty($childLink['external'])) target="_blank" rel="noopener noreferrer" @endif
    class="flex items-center justify-between gap-3 whitespace-normal text-left {{ $itemPadding }} {{ $itemSize }} {{ $itemWeight }} {{ ! empty($childLink['active']) ? 'bg-blue-50 text-wbb-700' : 'text-slate-700 hover:bg-slate-50 hover:text-wbb-700' }}">
    <span>{{ $childLink['label'] }}</span>
    @if(! empty($childLink['external']))
        <i data-lucide="external-link" class="h-3.5 w-3.5 shrink-0 text-slate-400"></i>
    @endif
</a>
@foreach($childLink['children'] ?? [] as $nestedLink)
    @include('layouts.partials.desktop-nav-child', ['childLink' => $nestedLink, 'depth' => $depth + 1])
@endforeach
