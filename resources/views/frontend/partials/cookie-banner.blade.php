<div
    id="cookie-banner"
    class="fixed inset-x-0 bottom-0 z-[60] hidden border-t border-white/10 bg-wbb-900 text-slate-100 shadow-2xl"
    role="region"
    aria-labelledby="cookie-banner-title"
    hidden
>
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:px-8">
        <div class="min-w-0 flex-1">
            <h2 id="cookie-banner-title" class="text-sm font-bold text-white">{{ __('site.cookies.title') }}</h2>
            <p class="mt-1 text-sm leading-relaxed text-slate-200">{{ __('site.cookies.message') }}</p>
            <a href="{{ route('legal.privacy') }}" class="mt-2 inline-flex text-sm font-semibold text-amber-300 underline decoration-amber-400/60 underline-offset-2 hover:text-amber-200">{{ __('site.cookies.privacy') }}</a>
        </div>
        <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
            <button
                type="button"
                data-cookie-choice="none"
                class="rounded-xl border border-white/30 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400"
            >{{ __('site.cookies.reject') }}</button>
            <button
                type="button"
                data-cookie-choice="essential"
                class="rounded-xl border border-amber-400/50 bg-wbb-800 px-4 py-2.5 text-sm font-bold text-amber-200 transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400"
            >{{ __('site.cookies.essential') }}</button>
            <button
                type="button"
                data-cookie-choice="all"
                class="rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-amber-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
            >{{ __('site.cookies.accept') }}</button>
        </div>
    </div>
</div>
