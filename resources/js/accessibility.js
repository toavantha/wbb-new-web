const STORAGE_KEY = 'wbb-accessibility';
const TEXT_SCALE_MIN = -2;
const TEXT_SCALE_MAX = 4;
const TEXT_SCALE_STEP = 12.5;
const TOGGLE_KEYS = ['grayscale', 'contrast', 'negative', 'light', 'links', 'readable'];
const SPEECH_LANG = {
    en: 'en-US',
    si: 'si-LK',
    ta: 'ta-IN',
};

/**
 * @typedef {Object} AccessibilitySettings
 * @property {number} textScale
 * @property {boolean} grayscale
 * @property {boolean} contrast
 * @property {boolean} negative
 * @property {boolean} light
 * @property {boolean} links
 * @property {boolean} readable
 */

export function startAccessibilityTools() {
    const root = document.getElementById('accessibility-tools');

    if (!(root instanceof HTMLElement)) {
        return;
    }

    const panel = document.getElementById('accessibility-panel');
    const openButton = document.getElementById('accessibility-open');
    const closeButton = document.getElementById('accessibility-close');
    const status = document.getElementById('accessibility-status');

    if (!(panel instanceof HTMLElement) || !(openButton instanceof HTMLButtonElement) || !(closeButton instanceof HTMLButtonElement)) {
        return;
    }

    const readButton = root.querySelector('[data-a11y-action="read"]');
    const stopButton = root.querySelector('[data-a11y-action="stop"]');
    let speechToken = 0;
    let keepAliveId = 0;

    const applySettings = (settings, announceTextSize = false) => {
        const scale = clampedScale(settings.textScale);

        document.documentElement.style.fontSize = scale === 0 ? '' : `${100 + (scale * TEXT_SCALE_STEP)}%`;

        TOGGLE_KEYS.forEach((key) => {
            document.documentElement.classList.toggle(`a11y-${key}`, settings[key] === true);
        });

        root.querySelectorAll('[data-a11y-toggle]').forEach((button) => {
            if (!(button instanceof HTMLButtonElement)) {
                return;
            }

            button.setAttribute('aria-pressed', String(settings[button.dataset.a11yToggle] === true));
        });

        if (announceTextSize && status instanceof HTMLElement) {
            status.textContent = textSizeMessage(root, scale);
        }
    };

    const persist = (settings, announceTextSize = false) => {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(settings));
        applySettings(settings, announceTextSize);
    };

    const closePanel = () => {
        panel.hidden = true;
        openButton.setAttribute('aria-expanded', 'false');
        openButton.focus();
    };

    const openPanel = () => {
        panel.hidden = false;
        openButton.setAttribute('aria-expanded', 'true');
        closeButton.focus();
    };

    applySettings(readSettings(), false);

    const raiseAboveChat = () => {
        if (document.body.lastElementChild !== root) {
            document.body.append(root);
        }
    };

    raiseAboveChat();
    new MutationObserver(raiseAboveChat).observe(document.body, { childList: true });

    openButton.addEventListener('click', () => {
        if (panel.hidden) {
            openPanel();

            return;
        }

        closePanel();
    });

    closeButton.addEventListener('click', closePanel);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && ! panel.hidden) {
            closePanel();
        }
    });

    document.addEventListener('click', (event) => {
        if (panel.hidden || !(event.target instanceof Node) || root.contains(event.target)) {
            return;
        }

        panel.hidden = true;
        openButton.setAttribute('aria-expanded', 'false');

        if (panel.contains(document.activeElement)) {
            openButton.focus();
        }
    });

    root.querySelectorAll('[data-a11y-action="increase"], [data-a11y-action="decrease"]').forEach((button) => {
        button.addEventListener('click', () => {
            const settings = readSettings();
            const direction = button.getAttribute('data-a11y-action') === 'increase' ? 1 : -1;

            settings.textScale = clampedScale(settings.textScale + direction);
            persist(settings, true);
        });
    });

    root.querySelectorAll('[data-a11y-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const key = button.getAttribute('data-a11y-toggle');

            if (! TOGGLE_KEYS.includes(key)) {
                return;
            }

            const settings = readSettings();
            settings[key] = settings[key] !== true;

            if (key === 'contrast' && settings.contrast) {
                settings.light = false;
            }

            if (key === 'light' && settings.light) {
                settings.contrast = false;
            }

            persist(settings);
        });
    });

    root.querySelector('[data-a11y-action="reset"]')?.addEventListener('click', () => {
        stopReading();
        persist(defaultSettings(), true);
    });

    if (readButton instanceof HTMLButtonElement) {
        readButton.addEventListener('click', () => {
            startReading();
        });
    }

    if (stopButton instanceof HTMLButtonElement) {
        stopButton.addEventListener('click', () => {
            stopReading();
        });
    }

    function startReading() {
        stopReading();

        if (! ('speechSynthesis' in window) || typeof SpeechSynthesisUtterance === 'undefined') {
            if (status instanceof HTMLElement) {
                status.textContent = root.dataset.speechUnavailable ?? '';
            }

            return;
        }

        const text = readablePageText();

        if (text === '') {
            return;
        }

        const token = speechToken;
        const parts = speechChunks(text);
        let index = 0;
        const locale = document.documentElement.lang || 'en';
        const language = SPEECH_LANG[locale] ?? 'en-US';

        const speakNext = (voice) => {
            if (token !== speechToken || index >= parts.length) {
                if (token === speechToken) {
                    setReadingState(false);
                    window.clearInterval(keepAliveId);
                }

                return;
            }

            const utterance = new SpeechSynthesisUtterance(parts[index]);
            utterance.lang = language;

            if (voice) {
                utterance.voice = voice;
            }

            utterance.onend = () => {
                index += 1;
                speakNext(voice);
            };

            utterance.onerror = (event) => {
                if (token !== speechToken || event.error === 'interrupted' || event.error === 'canceled') {
                    return;
                }

                setReadingState(false);
                window.clearInterval(keepAliveId);
            };

            window.speechSynthesis.speak(utterance);
        };

        setReadingState(true);

        voicesReady().then((voices) => {
            if (token !== speechToken) {
                return;
            }

            window.speechSynthesis.cancel();
            window.setTimeout(() => {
                if (token !== speechToken) {
                    return;
                }

                speakNext(matchingVoice(voices, language));
            }, 50);
        });

        keepAliveId = window.setInterval(() => {
            if (token !== speechToken || ! window.speechSynthesis.speaking) {
                return;
            }

            window.speechSynthesis.pause();
            window.speechSynthesis.resume();
        }, 10000);
    }

    function stopReading() {
        speechToken += 1;
        window.clearInterval(keepAliveId);
        window.speechSynthesis?.cancel();
        setReadingState(false);
    }

    function setReadingState(isReading) {
        if (! (readButton instanceof HTMLButtonElement)) {
            return;
        }

        readButton.setAttribute('aria-pressed', String(isReading));

        if (status instanceof HTMLElement && isReading) {
            status.textContent = root.dataset.readingLabel ?? '';
        }
    }
}

/**
 * @returns {AccessibilitySettings}
 */
function defaultSettings() {
    return {
        textScale: 0,
        grayscale: false,
        contrast: false,
        negative: false,
        light: false,
        links: false,
        readable: false,
    };
}

/**
 * @returns {AccessibilitySettings}
 */
function readSettings() {
    const settings = defaultSettings();

    try {
        const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) ?? '{}');
        settings.textScale = clampedScale(saved.textScale);

        TOGGLE_KEYS.forEach((key) => {
            settings[key] = saved[key] === true;
        });
    } catch {
        return defaultSettings();
    }

    if (settings.contrast && settings.light) {
        settings.light = false;
    }

    return settings;
}

/**
 * @param {unknown} value
 */
function clampedScale(value) {
    const scale = Number(value);

    if (! Number.isFinite(scale)) {
        return 0;
    }

    return Math.min(TEXT_SCALE_MAX, Math.max(TEXT_SCALE_MIN, Math.round(scale)));
}

/**
 * @param {HTMLElement} root
 * @param {number} scale
 */
function textSizeMessage(root, scale) {
    const template = root.dataset.textSizeTemplate ?? '';
    const percent = String(100 + (scale * TEXT_SCALE_STEP));

    return template.replace(':percent', percent);
}

function readablePageText() {
    const pieces = [];
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
        acceptNode(node) {
            const parent = node.parentElement;

            if (! parent || parent.closest('#accessibility-tools, script, style, noscript, [aria-hidden="true"], [hidden]')) {
                return NodeFilter.FILTER_REJECT;
            }

            return NodeFilter.FILTER_ACCEPT;
        },
    });

    while (walker.nextNode()) {
        const value = walker.currentNode.textContent?.replace(/\s+/g, ' ').trim();

        if (value) {
            pieces.push(value);
        }
    }

    return pieces.join(' ');
}

/**
 * @param {string} text
 * @returns {string[]}
 */
function speechChunks(text) {
    const chunks = [];
    let remaining = text;

    while (remaining.length > 0) {
        if (remaining.length <= 220) {
            chunks.push(remaining);
            break;
        }

        let cut = remaining.lastIndexOf(' ', 220);

        if (cut < 80) {
            cut = 220;
        }

        chunks.push(remaining.slice(0, cut).trim());
        remaining = remaining.slice(cut).trim();
    }

    return chunks;
}

function voicesReady() {
    const existing = window.speechSynthesis.getVoices();

    if (existing.length > 0) {
        return Promise.resolve(existing);
    }

    return new Promise((resolve) => {
        const finish = () => resolve(window.speechSynthesis.getVoices());

        window.speechSynthesis.addEventListener('voiceschanged', finish, { once: true });
        window.setTimeout(finish, 400);
    });
}

/**
 * @param {SpeechSynthesisVoice[]} voices
 * @param {string} language
 */
function matchingVoice(voices, language) {
    const prefix = language.slice(0, 2).toLowerCase();

    return voices.find((voice) => voice.lang.toLowerCase().startsWith(prefix)) ?? null;
}
