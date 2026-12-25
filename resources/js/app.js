import { startAccessibilityTools } from './accessibility';
import { refreshIcons } from './icons';
import { startImageUploadPreviews } from './image-upload-preview';
import { startVideoGallery } from './video-gallery';

refreshIcons();
startAccessibilityTools();
startImageUploadPreviews();

document.getElementById('mobile-menu-btn')?.addEventListener('click', () => {
    document.getElementById('mobile-menu')?.classList.toggle('hidden');
});

const topGovernmentBar = document.getElementById('top-government-bar');
const sideLanguageSwitcher = document.getElementById('side-language-switcher');

if (topGovernmentBar instanceof HTMLElement && sideLanguageSwitcher instanceof HTMLElement) {
    const updateSideLanguageSwitcher = (isTopBarVisible) => {
        const shouldShow = !isTopBarVisible && topGovernmentBar.getBoundingClientRect().bottom <= 0;

        sideLanguageSwitcher.classList.toggle('is-visible', shouldShow);
        sideLanguageSwitcher.setAttribute('aria-hidden', String(!shouldShow));
        sideLanguageSwitcher.inert = !shouldShow;
    };

    const topBarObserver = new IntersectionObserver(([entry]) => {
        updateSideLanguageSwitcher(entry.isIntersecting);
    });

    topBarObserver.observe(topGovernmentBar);
}

document.getElementById('sidebar-toggle')?.addEventListener('click', () => {
    document.getElementById('admin-sidebar')?.classList.toggle('-translate-x-full');
});

document.querySelectorAll('[data-important-information-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const section = button.closest('#important-information');

        if (!(section instanceof HTMLElement)) {
            return;
        }

        const isPaused = button.getAttribute('aria-pressed') !== 'true';
        const label = isPaused ? button.dataset.resumeLabel : button.dataset.pauseLabel;

        section.classList.toggle('is-paused', isPaused);
        button.setAttribute('aria-pressed', String(isPaused));

        if (label) {
            button.textContent = label;
            button.setAttribute('aria-label', label);
        }
    });
});

document.querySelectorAll('[data-password-visibility-toggle]').forEach((button) => {
    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    const passwordInputId = button.getAttribute('aria-controls');
    const passwordInput = passwordInputId ? document.getElementById(passwordInputId) : null;

    if (!(passwordInput instanceof HTMLInputElement)) {
        return;
    }

    const passwordLabel = button.dataset.passwordLabel ?? 'password';

    button.addEventListener('click', () => {
        const isPasswordVisible = passwordInput.type === 'password';
        const action = isPasswordVisible ? 'Hide' : 'Show';

        passwordInput.type = isPasswordVisible ? 'text' : 'password';
        button.textContent = isPasswordVisible ? 'Hide' : 'Show';
        button.setAttribute('aria-label', `${action} ${passwordLabel}`);
        button.setAttribute('aria-pressed', String(isPasswordVisible));
    });
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm ?? '')) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('input[data-digit-limit]').forEach((input) => {
    input.addEventListener('input', () => {
        const digitLimit = Number(input.dataset.digitLimit);
        input.value = input.value.replace(/\D/g, '').slice(0, digitLimit);
    });
});

document.querySelectorAll('[data-open-extend-modal]').forEach((button) => {
    button.addEventListener('click', () => {
        const modal = document.getElementById('extend-modal');
        const form = document.getElementById('extend-form');
        const title = document.getElementById('extend-notice-title');
        const currentDeadline = document.getElementById('extend-current-deadline');
        const deadlineInput = document.getElementById('new_deadline_date');

        if (!(modal instanceof HTMLElement)
            || !(form instanceof HTMLFormElement)
            || !(title instanceof HTMLElement)
            || !(currentDeadline instanceof HTMLElement)
            || !(deadlineInput instanceof HTMLInputElement)) {
            return;
        }

        const deadline = button.dataset.deadline ?? '';
        const displayDeadline = deadline.replace(/^(\d{4})-(\d{2})-(\d{2})$/, '$3/$2/$1');
        const extendUrl = button.dataset.extendUrl
            ?? (button.dataset.procurementId
                ? `/admin/procurements/${encodeURIComponent(button.dataset.procurementId)}/extend-deadline`
                : '');

        if (extendUrl === '') {
            return;
        }

        form.action = extendUrl;
        title.textContent = button.dataset.title ?? '';
        currentDeadline.textContent = displayDeadline || 'None';
        deadlineInput.value = deadline || deadlineInput.defaultValue;
        modal.classList.remove('hidden');
    });
});

document.querySelectorAll('[data-close-extend-modal]').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById('extend-modal')?.classList.add('hidden');
    });
});

const contactMap = document.getElementById('contact-office-map');
const contactMapStatus = document.getElementById('contact-office-map-status');

const showMapConsentMessage = () => {
    if (!(contactMap instanceof HTMLElement) || !(contactMapStatus instanceof HTMLElement)) {
        return;
    }

    if (!contactMap.dataset.googleMapsApiKey) {
        return;
    }

    const message = contactMap.dataset.optionalCookieMessage;

    if (typeof message === 'string' && message !== '') {
        contactMapStatus.textContent = message;
    }
};

const loadContactMap = () => {
    if (!(contactMap instanceof HTMLElement) || !(contactMapStatus instanceof HTMLElement)) {
        return;
    }

    if (document.getElementById('wbb-google-maps')) {
        return;
    }

    window.publicContactMapLoadError = () => {
        contactMapStatus.textContent = 'Google Maps could not be loaded. Use the Google Maps link below to view the office location.';
    };

    window.gm_authFailure = window.publicContactMapLoadError;

    window.initPublicContactMap = () => {
        if (!window.google?.maps) {
            window.publicContactMapLoadError();
            return;
        }

        const position = {
            lat: Number(contactMap.dataset.latitude),
            lng: Number(contactMap.dataset.longitude),
        };

        if (!Number.isFinite(position.lat) || !Number.isFinite(position.lng)) {
            contactMapStatus.textContent = 'The office map location is unavailable.';
            return;
        }

        const map = new window.google.maps.Map(contactMap, {
            center: position,
            zoom: 16,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: true,
        });

        new window.google.maps.Marker({
            map,
            position,
            title: 'Welfare Benefits Board headquarters',
        });

        contactMapStatus.textContent = '';
    };

    const googleMapsApiKey = contactMap.dataset.googleMapsApiKey;

    if (!googleMapsApiKey) {
        return;
    }

    const mapsScript = document.createElement('script');
    const mapsUrl = new URL('https://maps.googleapis.com/maps/api/js');

    mapsUrl.searchParams.set('key', googleMapsApiKey);
    mapsUrl.searchParams.set('callback', 'initPublicContactMap');
    mapsUrl.searchParams.set('loading', 'async');
    mapsScript.id = 'wbb-google-maps';
    mapsScript.src = mapsUrl.toString();
    mapsScript.async = true;
    mapsScript.addEventListener('error', window.publicContactMapLoadError);
    document.head.append(mapsScript);
};

const scrollToTopButton = document.getElementById('scroll-to-top');

if (scrollToTopButton instanceof HTMLButtonElement) {
    const revealScrollToTopButton = () => {
        const isVisible = window.scrollY > 400;

        scrollToTopButton.classList.toggle('hidden', ! isVisible);
        scrollToTopButton.classList.toggle('inline-flex', isVisible);
    };

    revealScrollToTopButton();
    window.addEventListener('scroll', revealScrollToTopButton, { passive: true });

    scrollToTopButton.addEventListener('click', () => {
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        window.scrollTo({
            top: 0,
            behavior: prefersReducedMotion ? 'auto' : 'smooth',
        });
    });
}

document.querySelectorAll('[data-hero-slideshow]').forEach((slideshow) => {
    if (!(slideshow instanceof HTMLElement)) {
        return;
    }

    const slides = [...slideshow.querySelectorAll('[data-hero-slide]')];
    const dots = [...slideshow.querySelectorAll('[data-hero-dot]')];
    const pauseButton = slideshow.querySelector('[data-hero-pause]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const intervalMs = 8000;
    let activeIndex = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
    let timerId = null;
    let isPaused = prefersReducedMotion;

    const restartKenBurns = (slide) => {
        const image = slide.querySelector('.hero-slideshow__image');

        if (!(image instanceof HTMLElement) || prefersReducedMotion) {
            return;
        }

        image.style.animation = 'none';
        void image.offsetWidth;
        image.style.removeProperty('animation');
    };

    const showSlide = (nextIndex) => {
        const boundedIndex = (nextIndex + slides.length) % slides.length;

        if (boundedIndex === activeIndex || slides.length === 0) {
            return;
        }

        slides.forEach((slide, index) => {
            if (!(slide instanceof HTMLElement)) {
                return;
            }

            if (index === boundedIndex) {
                slide.classList.remove('is-leaving');
                slide.classList.add('is-active');
                slide.setAttribute('aria-hidden', 'false');
                restartKenBurns(slide);

                return;
            }

            if (slide.classList.contains('is-active')) {
                slide.classList.remove('is-active');
                slide.classList.add('is-leaving');
                slide.setAttribute('aria-hidden', 'true');
                slide.addEventListener('transitionend', (event) => {
                    if (event.target === slide && event.propertyName === 'opacity') {
                        slide.classList.remove('is-leaving');
                    }
                }, { once: true });

                return;
            }

            slide.classList.remove('is-active', 'is-leaving');
            slide.setAttribute('aria-hidden', 'true');
        });

        dots.forEach((dot, index) => {
            if (!(dot instanceof HTMLButtonElement)) {
                return;
            }

            const isActive = index === boundedIndex;
            dot.classList.toggle('is-active', isActive);

            if (isActive) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }
        });

        activeIndex = boundedIndex;
    };

    const stopAutoplay = () => {
        window.clearInterval(timerId);
        timerId = null;
    };

    const startAutoplay = () => {
        stopAutoplay();

        if (isPaused || slides.length < 2) {
            return;
        }

        timerId = window.setInterval(() => {
            showSlide(activeIndex + 1);
        }, intervalMs);
    };

    slideshow.querySelector('[data-hero-prev]')?.addEventListener('click', () => {
        showSlide(activeIndex - 1);
        startAutoplay();
    });

    slideshow.querySelector('[data-hero-next]')?.addEventListener('click', () => {
        showSlide(activeIndex + 1);
        startAutoplay();
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            if (!(dot instanceof HTMLButtonElement)) {
                return;
            }

            showSlide(Number(dot.dataset.heroDot));
            startAutoplay();
        });
    });

    if (pauseButton instanceof HTMLButtonElement) {
        if (prefersReducedMotion) {
            slideshow.classList.add('is-paused');
            pauseButton.setAttribute('aria-pressed', 'true');

            if (pauseButton.dataset.resumeLabel) {
                pauseButton.setAttribute('aria-label', pauseButton.dataset.resumeLabel);
            }
        }

        pauseButton.addEventListener('click', () => {
            isPaused = pauseButton.getAttribute('aria-pressed') !== 'true';
            slideshow.classList.toggle('is-paused', isPaused);
            pauseButton.setAttribute('aria-pressed', String(isPaused));

            const label = isPaused ? pauseButton.dataset.resumeLabel : pauseButton.dataset.pauseLabel;

            if (label) {
                pauseButton.setAttribute('aria-label', label);
            }

            if (isPaused) {
                stopAutoplay();

                return;
            }

            startAutoplay();
        });
    }

    startAutoplay();
});

const backgroundVideo = document.querySelector('[data-background-video]');

if (backgroundVideo instanceof HTMLVideoElement) {
    const sourceUrl = backgroundVideo.dataset.videoSrc ?? '';
    const connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    const slowConnectionTypes = new Set(['slow-2g', '2g']);
    const reducedDataQuery = window.matchMedia('(prefers-reduced-data: reduce)');

    const isLowBandwidth = () => {
        if (reducedDataQuery.matches) {
            return true;
        }

        if (!connection) {
            return false;
        }

        if (connection.saveData) {
            return true;
        }

        return slowConnectionTypes.has(connection.effectiveType);
    };

    const enableBackgroundVideo = () => {
        backgroundVideo.hidden = false;
        backgroundVideo.muted = true;
        backgroundVideo.loop = true;
        backgroundVideo.playsInline = true;

        if (backgroundVideo.dataset.videoEnabled === 'true') {
            backgroundVideo.play().catch(() => {});

            return;
        }

        backgroundVideo.dataset.videoEnabled = 'true';
        backgroundVideo.src = sourceUrl;
        backgroundVideo.play().catch(() => {});
    };

    const disableBackgroundVideo = () => {
        backgroundVideo.dataset.videoEnabled = 'false';
        backgroundVideo.pause();
        backgroundVideo.removeAttribute('src');
        backgroundVideo.load();
        backgroundVideo.hidden = true;
    };

    const syncBackgroundVideo = () => {
        if (sourceUrl === '' || isLowBandwidth()) {
            disableBackgroundVideo();

            return;
        }

        enableBackgroundVideo();
    };

    syncBackgroundVideo();
    connection?.addEventListener('change', syncBackgroundVideo);
    reducedDataQuery.addEventListener('change', syncBackgroundVideo);
}

const conferbotWidgetId = document.body.dataset.conferbotWidget;
const conferbotSource = document.body.dataset.conferbotSrc;
const conferbotIntegrity = document.body.dataset.conferbotIntegrity;

const loadConferbot = () => {
    if (!conferbotWidgetId || !conferbotSource || !conferbotIntegrity || document.getElementById('conferbot-js')) {
        return;
    }

    const conferbotScript = document.createElement('script');

    conferbotScript.id = 'conferbot-js';
    conferbotScript.src = conferbotSource;
    conferbotScript.integrity = conferbotIntegrity;
    conferbotScript.crossOrigin = 'anonymous';
    conferbotScript.async = true;
    conferbotScript.addEventListener('load', () => {
        window.ConferbotWidget?.(conferbotWidgetId, 'live_chat');
    });
    document.head.append(conferbotScript);
};

const cookieConsentName = 'wbb_cookie_consent';
const cookieConsentLifetimeSeconds = 60 * 60 * 24 * 365;

const readCookieConsent = () => {
    const prefix = `${cookieConsentName}=`;
    const stored = document.cookie
        .split('; ')
        .find((part) => part.startsWith(prefix));

    if (stored) {
        const value = decodeURIComponent(stored.slice(prefix.length));

        if (value === 'all' || value === 'essential') {
            return value;
        }
    }

    try {
        if (window.sessionStorage.getItem(cookieConsentName) === 'none') {
            return 'none';
        }
    } catch {
        // Ignore storage errors when cookies/storage are restricted.
    }

    return null;
};

const writeCookieConsent = (value) => {
    const secure = window.location.protocol === 'https:' ? '; Secure' : '';

    if (value === 'none') {
        document.cookie = `${cookieConsentName}=; Max-Age=0; Path=/; SameSite=Lax${secure}`;

        try {
            window.sessionStorage.setItem(cookieConsentName, 'none');
        } catch {
            // Ignore storage errors when cookies/storage are restricted.
        }

        return;
    }

    try {
        window.sessionStorage.removeItem(cookieConsentName);
    } catch {
        // Ignore storage errors when cookies/storage are restricted.
    }

    document.cookie = `${cookieConsentName}=${encodeURIComponent(value)}; Max-Age=${cookieConsentLifetimeSeconds}; Path=/; SameSite=Lax${secure}`;
};

const loadOptionalCookies = () => {
    loadConferbot();
    loadContactMap();
};

const cookieBanner = document.getElementById('cookie-banner');

const showCookieBanner = () => {
    if (!(cookieBanner instanceof HTMLElement)) {
        return;
    }

    cookieBanner.hidden = false;
    cookieBanner.classList.remove('hidden');
};

const hideCookieBanner = () => {
    if (!(cookieBanner instanceof HTMLElement)) {
        return;
    }

    cookieBanner.hidden = true;
    cookieBanner.classList.add('hidden');
};

const applyCookieConsent = (value) => {
    const previous = readCookieConsent();

    writeCookieConsent(value);

    if (previous === 'all' && value !== 'all') {
        window.location.reload();

        return;
    }

    hideCookieBanner();

    if (value === 'all') {
        loadOptionalCookies();

        return;
    }

    showMapConsentMessage();
};

if (cookieBanner instanceof HTMLElement) {
    cookieBanner.querySelectorAll('[data-cookie-choice]').forEach((button) => {
        button.addEventListener('click', () => {
            const choice = button.getAttribute('data-cookie-choice');

            if (choice === 'all' || choice === 'essential' || choice === 'none') {
                applyCookieConsent(choice);
            }
        });
    });
}

document.querySelectorAll('[data-cookie-settings]').forEach((button) => {
    button.addEventListener('click', () => {
        showCookieBanner();
        cookieBanner?.querySelector('button')?.focus();
    });
});

const storedCookieConsent = readCookieConsent();

if (storedCookieConsent === 'all') {
    loadOptionalCookies();
} else {
    showMapConsentMessage();

    if (storedCookieConsent === null) {
        showCookieBanner();
    }
}

startVideoGallery();
