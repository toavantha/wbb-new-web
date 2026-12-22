<div
    id="accessibility-tools"
    class="fixed bottom-6 left-4 flex flex-col items-start"
    data-text-size-template="{{ __('site.accessibility.text_size') }}"
    data-reading-label="{{ __('site.accessibility.reading') }}"
    data-speech-unavailable="{{ __('site.accessibility.speech_unavailable') }}"
>
    <p id="accessibility-status" class="sr-only" aria-live="polite"></p>

    <div
        id="accessibility-panel"
        role="dialog"
        aria-modal="false"
        aria-labelledby="accessibility-title"
        hidden
        class="mb-3 flex max-h-[min(70vh,32rem)] w-[min(18.5rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-2xl bg-wbb-950 text-white shadow-2xl ring-1 ring-white/15"
    >
        <div class="flex items-center justify-between gap-3 border-b border-white/10 px-4 py-3">
            <h2 id="accessibility-title" class="text-base font-bold">{{ __('site.accessibility.title') }}</h2>
            <button
                type="button"
                id="accessibility-close"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-white transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400"
                aria-label="{{ __('site.accessibility.close') }}"
            >
                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
            </button>
        </div>

        <div class="flex flex-col gap-2 overflow-y-auto p-3">
            <button type="button" data-a11y-action="increase" class="flex w-full items-center gap-3 rounded-xl bg-wbb-800 px-4 py-3 text-left text-sm font-semibold transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">
                <i data-lucide="a-arrow-up" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>{{ __('site.accessibility.increase_text') }}</span>
            </button>
            <button type="button" data-a11y-action="decrease" class="flex w-full items-center gap-3 rounded-xl bg-wbb-800 px-4 py-3 text-left text-sm font-semibold transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">
                <i data-lucide="a-arrow-down" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>{{ __('site.accessibility.decrease_text') }}</span>
            </button>
            <button type="button" data-a11y-toggle="grayscale" aria-pressed="false" class="flex w-full items-center gap-3 rounded-xl bg-wbb-800 px-4 py-3 text-left text-sm font-semibold transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400 aria-pressed:bg-amber-400 aria-pressed:text-wbb-950">
                <i data-lucide="sun" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>{{ __('site.accessibility.grayscale') }}</span>
            </button>
            <button type="button" data-a11y-toggle="contrast" aria-pressed="false" class="flex w-full items-center gap-3 rounded-xl bg-wbb-800 px-4 py-3 text-left text-sm font-semibold transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400 aria-pressed:bg-amber-400 aria-pressed:text-wbb-950">
                <i data-lucide="contrast" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>{{ __('site.accessibility.high_contrast') }}</span>
            </button>
            <button type="button" data-a11y-toggle="negative" aria-pressed="false" class="flex w-full items-center gap-3 rounded-xl bg-wbb-800 px-4 py-3 text-left text-sm font-semibold transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400 aria-pressed:bg-amber-400 aria-pressed:text-wbb-950">
                <i data-lucide="eye" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>{{ __('site.accessibility.negative') }}</span>
            </button>
            <button type="button" data-a11y-toggle="light" aria-pressed="false" class="flex w-full items-center gap-3 rounded-xl bg-wbb-800 px-4 py-3 text-left text-sm font-semibold transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400 aria-pressed:bg-amber-400 aria-pressed:text-wbb-950">
                <i data-lucide="sun-medium" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>{{ __('site.accessibility.light_background') }}</span>
            </button>
            <button type="button" data-a11y-toggle="links" aria-pressed="false" class="flex w-full items-center gap-3 rounded-xl bg-wbb-800 px-4 py-3 text-left text-sm font-semibold transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400 aria-pressed:bg-amber-400 aria-pressed:text-wbb-950">
                <i data-lucide="link" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>{{ __('site.accessibility.underline_links') }}</span>
            </button>
            <button type="button" data-a11y-toggle="readable" aria-pressed="false" class="flex w-full items-center gap-3 rounded-xl bg-wbb-800 px-4 py-3 text-left text-sm font-semibold transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400 aria-pressed:bg-amber-400 aria-pressed:text-wbb-950">
                <i data-lucide="type" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>{{ __('site.accessibility.readable_font') }}</span>
            </button>

            <div class="grid grid-cols-3 gap-2">
                <button type="button" data-a11y-action="read" aria-pressed="false" class="flex flex-col items-center justify-center gap-1 rounded-xl bg-wbb-800 px-2 py-3 text-center text-xs font-semibold leading-tight transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400 aria-pressed:bg-amber-400 aria-pressed:text-wbb-950">
                    <i data-lucide="volume-2" class="h-4 w-4" aria-hidden="true"></i>
                    <span>{{ __('site.accessibility.read_page') }}</span>
                </button>
                <button type="button" data-a11y-action="stop" class="flex flex-col items-center justify-center gap-1 rounded-xl bg-wbb-800 px-2 py-3 text-center text-xs font-semibold leading-tight transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">
                    <i data-lucide="circle-stop" class="h-4 w-4" aria-hidden="true"></i>
                    <span>{{ __('site.accessibility.stop') }}</span>
                </button>
                <button type="button" data-a11y-action="reset" class="flex flex-col items-center justify-center gap-1 rounded-xl bg-wbb-800 px-2 py-3 text-center text-xs font-semibold leading-tight transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">
                    <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                    <span>{{ __('site.accessibility.reset') }}</span>
                </button>
            </div>
        </div>
    </div>

    <button
        type="button"
        id="accessibility-open"
        class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-wbb-500 text-white shadow-lg ring-1 ring-white/30 transition hover:bg-wbb-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400"
        aria-expanded="false"
        aria-controls="accessibility-panel"
        aria-label="{{ __('site.accessibility.open') }}"
    >
        <i data-lucide="accessibility" class="h-7 w-7" aria-hidden="true"></i>
    </button>
</div>
