import { refreshIcons } from './icons';

const rewindSeconds = 10;

const readPlaylist = () => {
    const data = document.getElementById('video-gallery-data');

    if (!data) {
        return [];
    }

    try {
        const playlist = JSON.parse(data.textContent || '[]');

        return Array.isArray(playlist) ? playlist : [];
    } catch {
        return [];
    }
};

const isSafeSource = (item) => {
    if (!item || typeof item.source !== 'string' || typeof item.provider !== 'string') {
        return false;
    }

    if (item.provider === 'youtube') {
        return /^[A-Za-z0-9_-]{11}$/.test(item.source);
    }

    if (item.provider === 'vimeo') {
        return /^\d{5,12}$/.test(item.source);
    }

    if (item.provider === 'dailymotion') {
        return /^x[a-z0-9]+$/i.test(item.source);
    }

    return item.provider === 'file' && item.source.startsWith('https://');
};

export function startVideoGallery() {
    const gallery = document.getElementById('video-gallery');
    const dialog = document.getElementById('video-player');

    if (!(gallery instanceof HTMLElement) || !(dialog instanceof HTMLElement)) {
        return;
    }

    const playlist = readPlaylist().filter(isSafeSource);

    if (playlist.length === 0) {
        return;
    }

    const stage = dialog.querySelector('#video-player-stage');
    const title = dialog.querySelector('#video-player-title');
    const description = dialog.querySelector('#video-player-description');
    const date = dialog.querySelector('#video-player-date');
    const playButton = dialog.querySelector('[data-video-play]');
    const playLabel = dialog.querySelector('[data-video-play-label]');
    const rewindButton = dialog.querySelector('[data-video-rewind]');
    const previousButton = dialog.querySelector('[data-video-previous]');
    const nextButton = dialog.querySelector('[data-video-next]');
    const seek = dialog.querySelector('[data-video-seek]');
    const muteButton = dialog.querySelector('[data-video-mute]');
    const muteLabel = dialog.querySelector('[data-video-mute-label]');
    const muteIcon = dialog.querySelector('[data-video-mute-icon]');
    const volume = dialog.querySelector('[data-video-volume]');

    if (!(stage instanceof HTMLElement) || !(playButton instanceof HTMLButtonElement) || !(seek instanceof HTMLInputElement) || !(volume instanceof HTMLInputElement) || !(muteButton instanceof HTMLButtonElement)) {
        return;
    }

    let index = 0;
    let frame = null;
    let file = null;
    let playing = false;
    let muted = false;
    let volumeLevel = 1;
    let currentTime = 0;
    let duration = 0;
    let clock = 0;
    let previousFocus = null;

    const setText = (element, value) => {
        if (element) {
            element.textContent = value;
        }
    };

    const postYouTube = (func, args = []) => {
        frame?.contentWindow?.postMessage(JSON.stringify({
            event: 'command',
            func,
            args,
        }), '*');
    };

    const postVimeo = (method, value) => {
        const message = value === undefined ? { method } : { method, value };
        frame?.contentWindow?.postMessage(JSON.stringify(message), 'https://player.vimeo.com');
    };

    const postDailymotion = (command, parameters = []) => {
        frame?.contentWindow?.postMessage(JSON.stringify({ command, parameters }), '*');
    };

    const paintTransport = () => {
        const playText = playing ? playButton.dataset.pauseLabel : playButton.dataset.playLabel;
        const muteText = muted || volumeLevel === 0 ? muteButton.dataset.unmuteLabel : muteButton.dataset.muteLabel;

        playButton.setAttribute('aria-label', playText || '');
        setText(playLabel, playText || '');
        const playIcon = playButton.querySelector('i');

        if (playIcon) {
            playIcon.setAttribute('data-lucide', playing ? 'pause' : 'play');
        }

        muteButton.setAttribute('aria-label', muteText || '');
        setText(muteLabel, muteText || '');

        if (muteIcon) {
            muteIcon.setAttribute('data-lucide', muted || volumeLevel === 0 ? 'volume-x' : 'volume-2');
        }

        refreshIcons();

        if (duration > 0) {
            seek.max = '1000';
            seek.value = String(Math.round((currentTime / duration) * 1000));
            seek.disabled = false;
        }
    };

    const stopClock = () => {
        window.clearInterval(clock);
        clock = 0;
    };

    const startClock = () => {
        stopClock();
        clock = window.setInterval(() => {
            if (!playing || file) {
                return;
            }

            currentTime += 0.25;

            if (duration > 0) {
                currentTime = Math.min(currentTime, duration);
            }

            paintTransport();
        }, 250);
    };

    const applyVolume = () => {
        if (file) {
            file.volume = volumeLevel;
            file.muted = muted;
        }

        const item = playlist[index];

        if (item?.provider === 'youtube') {
            postYouTube('setVolume', [Math.round(volumeLevel * 100)]);
            postYouTube(muted || volumeLevel === 0 ? 'mute' : 'unMute');
        }

        if (item?.provider === 'vimeo') {
            postVimeo('setVolume', muted ? 0 : volumeLevel);
        }

        if (item?.provider === 'dailymotion') {
            postDailymotion('volume', [muted ? 0 : volumeLevel]);
        }

        volume.value = String(Math.round(volumeLevel * 100));
        paintTransport();
    };

    const seekTo = (seconds) => {
        currentTime = Math.max(0, duration > 0 ? Math.min(seconds, duration) : seconds);
        const item = playlist[index];

        if (file) {
            file.currentTime = currentTime;
        } else if (item?.provider === 'youtube') {
            postYouTube('seekTo', [currentTime, true]);
        } else if (item?.provider === 'vimeo') {
            postVimeo('setCurrentTime', currentTime);
        } else if (item?.provider === 'dailymotion') {
            postDailymotion('seek', [currentTime]);
        }

        paintTransport();
    };

    const setPlaying = (nextPlaying) => {
        playing = nextPlaying;
        const item = playlist[index];

        if (file) {
            if (playing) {
                file.play().catch(() => {
                    playing = false;
                    paintTransport();
                });
            } else {
                file.pause();
            }
        } else if (item?.provider === 'youtube') {
            postYouTube(playing ? 'playVideo' : 'pauseVideo');
        } else if (item?.provider === 'vimeo') {
            postVimeo(playing ? 'play' : 'pause');
        } else if (item?.provider === 'dailymotion') {
            postDailymotion(playing ? 'play' : 'pause');
        }

        if (playing && !file) {
            startClock();
        } else {
            stopClock();
        }

        paintTransport();
    };

    const render = (nextIndex) => {
        index = (nextIndex + playlist.length) % playlist.length;
        const item = playlist[index];
        stopClock();
        playing = false;
        currentTime = 0;
        duration = 0;
        seek.disabled = true;
        seek.value = '0';
        stage.replaceChildren();
        frame = null;
        file = null;
        setText(title, item.title || '');
        setText(description, item.description || '');
        description?.classList.toggle('hidden', ! item.description);
        setText(date, item.date || '');

        if (item.provider === 'file') {
            const video = document.createElement('video');
            video.className = 'h-full w-full';
            video.playsInline = true;
            video.src = item.source;
            video.volume = volumeLevel;
            video.muted = muted;
            video.addEventListener('loadedmetadata', () => {
                duration = Number.isFinite(video.duration) ? video.duration : 0;
                paintTransport();
            });
            video.addEventListener('timeupdate', () => {
                currentTime = video.currentTime;
                paintTransport();
            });
            video.addEventListener('play', () => {
                playing = true;
                paintTransport();
            });
            video.addEventListener('pause', () => {
                playing = false;
                stopClock();
                paintTransport();
            });
            video.addEventListener('ended', () => {
                playing = false;
                currentTime = 0;
                paintTransport();
            });
            stage.append(video);
            file = video;
            video.play().then(() => {
                playing = true;
                paintTransport();
            }).catch(() => {
                playing = false;
                paintTransport();
            });
        } else {
            const iframe = document.createElement('iframe');
            iframe.className = 'h-full w-full';
            iframe.title = item.title || '';
            iframe.allowFullscreen = true;
            iframe.allow = 'autoplay; fullscreen; picture-in-picture; encrypted-media';
            iframe.referrerPolicy = 'strict-origin-when-cross-origin';

            if (item.provider === 'youtube') {
                const origin = encodeURIComponent(window.location.origin);
                iframe.src = `https://www.youtube-nocookie.com/embed/${item.source}?rel=0&modestbranding=1&enablejsapi=1&autoplay=1&origin=${origin}`;
            } else if (item.provider === 'vimeo') {
                iframe.src = `https://player.vimeo.com/video/${item.source}?autoplay=1&title=0&byline=0&portrait=0`;
            } else {
                iframe.src = `https://www.dailymotion.com/embed/video/${item.source}?autoplay=1`;
            }

            stage.append(iframe);
            frame = iframe;
            playing = true;
            startClock();
        }

        paintTransport();
        applyVolume();
    };

    const open = (nextIndex) => {
        previousFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;
        dialog.classList.remove('hidden');
        dialog.hidden = false;
        document.body.classList.add('overflow-hidden');
        render(nextIndex);
        playButton.focus();
    };

    const close = () => {
        stopClock();
        file?.pause();
        stage.replaceChildren();
        frame = null;
        file = null;
        dialog.classList.add('hidden');
        dialog.hidden = true;
        document.body.classList.remove('overflow-hidden');
        previousFocus?.focus();
    };

    gallery.addEventListener('click', (event) => {
        const button = event.target instanceof Element ? event.target.closest('[data-video-open]') : null;

        if (!(button instanceof HTMLElement)) {
            return;
        }

        open(Number(button.dataset.videoOpen) || 0);
    });

    dialog.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;

        if (target?.closest('[data-video-close]')) {
            close();
        }
    });

    playButton.addEventListener('click', () => setPlaying(!playing));
    rewindButton?.addEventListener('click', () => seekTo(currentTime - rewindSeconds));
    previousButton?.addEventListener('click', () => render(index - 1));
    nextButton?.addEventListener('click', () => render(index + 1));
    seek.addEventListener('input', () => {
        if (duration <= 0) {
            return;
        }

        seekTo((Number(seek.value) / 1000) * duration);
    });
    muteButton.addEventListener('click', () => {
        muted = !muted;
        applyVolume();
    });
    volume.addEventListener('input', () => {
        volumeLevel = Number(volume.value) / 100;
        muted = volumeLevel === 0;
        applyVolume();
    });

    document.addEventListener('keydown', (event) => {
        if (dialog.hidden || event.key !== 'Escape') {
            return;
        }

        close();
    });

    window.addEventListener('message', (event) => {
        if (dialog.hidden) {
            return;
        }

        let data = event.data;

        if (typeof data === 'string') {
            try {
                data = JSON.parse(data);
            } catch {
                return;
            }
        }

        if (!data || typeof data !== 'object') {
            return;
        }

        if (event.origin === 'https://player.vimeo.com' && typeof data.currentTime === 'number') {
            currentTime = data.currentTime;
        }

        if (typeof data.info?.currentTime === 'number') {
            currentTime = data.info.currentTime;
        }

        if (typeof data.info?.duration === 'number') {
            duration = data.info.duration;
            seek.disabled = false;
        }

        paintTransport();
    });
}
