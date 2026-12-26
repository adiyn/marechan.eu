/* music widget updater */
(() => {
    const widget = document.getElementById('mod-music');
    if (!widget) return;

    const headerEl = widget.querySelector('h3');
    const coverEl = widget.querySelector('.music-card img');
    const titleEl = widget.querySelector('.music-meta a');
    const artistEl = widget.querySelector('.music-meta .artist');
    const albumEl = widget.querySelector('.music-meta .album');
    const countEl = widget.querySelector('.music-count');

    const ACTIVE_WINDOW_SEC = 900;
    const FAST_POLL_MS = 3000;
    const SLOW_POLL_MS = 15000;

    let lastUpdated = null;
    let lastHeaderState = '';
    let timerId = null;

    function scheduleNext(delay) {
        clearTimeout(timerId);
        if (!document.hidden) {
            timerId = setTimeout(updateNowPlaying, delay);
        }
    }

    async function updateNowPlaying() {
        if (document.hidden) return;

        let nextDelay = SLOW_POLL_MS;

        try {
            const res = await fetch('/now-playing.json', { cache: 'no-cache' });
            if (!res.ok) return;

            const data = await res.json();
            const np = data.now_playing;
            if (!np) return;

            const isRecent = Boolean(np.updated_at) && (Date.now() / 1000 - np.updated_at) < ACTIVE_WINDOW_SEC;
            const isLive = Boolean(np.is_playing) && isRecent;

            nextDelay = isLive ? FAST_POLL_MS : SLOW_POLL_MS;

            const currentHeader = isLive ? '[ LISTENING TO ]' : '[ LAST PLAYED ]';
            if (currentHeader !== lastHeaderState) {
                headerEl.textContent = currentHeader;
                lastHeaderState = currentHeader;
            }

            if (np.updated_at === lastUpdated) return;
            lastUpdated = np.updated_at;

            if (np.cover) {
                coverEl.src = np.cover;
                coverEl.alt = `${np.title || 'track'} cover`;
                coverEl.hidden = false;
            } else {
                coverEl.hidden = true;
                coverEl.removeAttribute('src');
                coverEl.alt = '';
            }

            titleEl.textContent = np.title || 'Unknown';
            titleEl.title = np.title || '';
            if (np.url) {
                titleEl.href = np.url;
            } else {
                titleEl.removeAttribute('href');
            }

            artistEl.textContent = np.artist || 'Unknown';
            artistEl.title = np.artist || '';

            albumEl.textContent = np.album || '';
            albumEl.title = np.album || '';

            const trackListens = np.play_count ?? 0;
            const totalListens = data.total_listens ?? 0;
            countEl.textContent = `track listens: ${trackListens} | total: ${totalListens}`;
        } catch (err) {
            console.debug('Music widget error:', err);
        } finally {
            scheduleNext(nextDelay);
        }
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            clearTimeout(timerId);
        } else {
            updateNowPlaying();
        }
    });

    updateNowPlaying();
})();

/* draggable mods (desktop only) & mobile arrow scroll */
(() => {
    const sockets = document.querySelectorAll('.socket');
    const mods = document.querySelectorAll('.mod');
    const mobileArrow = document.querySelector('.mobile-arrow');
    const isMobile = () => window.matchMedia('(max-width: 900px), (pointer: coarse)').matches;

    let draggedMod = null;
    let originSocket = null;

    if (mobileArrow) {
        mobileArrow.addEventListener('click', (e) => {
            const firstMod = document.querySelector('.mod');
            if (firstMod) {
                e.preventDefault();
                firstMod.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    function syncDraggable() {
        const disabled = isMobile();
        mods.forEach(mod => {
            mod.draggable = !disabled;
        });
    }

    function loadLayout() {
        try {
            const saved = JSON.parse(localStorage.getItem('marechan-mods') || '{}');
            for (const [modId, slotId] of Object.entries(saved)) {
                const mod = document.getElementById(modId);
                const targetSlot = document.querySelector(`.socket[data-slot="${slotId}"]`);
                if (mod && targetSlot && !targetSlot.querySelector('.mod')) {
                    targetSlot.appendChild(mod);
                }
            }
        } catch {
            // ignore storage errors
        }
    }

    function saveLayout() {
        try {
            const layout = {};
            sockets.forEach(socket => {
                const mod = socket.querySelector('.mod');
                if (mod && mod.id) {
                    layout[mod.id] = socket.dataset.slot;
                }
            });
            localStorage.setItem('marechan-mods', JSON.stringify(layout));
        } catch {
            // ignore storage errors
        }
    }

    mods.forEach(mod => {
        mod.addEventListener('dragstart', (e) => {
            if (isMobile()) {
                e.preventDefault();
                return;
            }
            draggedMod = mod;
            originSocket = mod.parentElement;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', mod.id);
            setTimeout(() => mod.classList.add('dragging'), 0);
        });

        mod.addEventListener('dragend', () => {
            mod.classList.remove('dragging');
            sockets.forEach(s => s.classList.remove('drag-over'));
            draggedMod = null;
            originSocket = null;
        });
    });

    sockets.forEach(socket => {
        socket.addEventListener('dragover', (e) => {
            if (!draggedMod) return;
            e.preventDefault();
            socket.classList.add('drag-over');
        });

        socket.addEventListener('dragleave', (e) => {
            if (!socket.contains(e.relatedTarget)) {
                socket.classList.remove('drag-over');
            }
        });

        socket.addEventListener('drop', (e) => {
            e.preventDefault();
            socket.classList.remove('drag-over');
            if (!draggedMod || socket === originSocket) return;

            const existingMod = socket.querySelector('.mod');
            if (existingMod) {
                originSocket.appendChild(existingMod);
            }

            socket.appendChild(draggedMod);
            saveLayout();
        });
    });

    loadLayout();
    syncDraggable();
    window.addEventListener('resize', syncDraggable);
})();

/* noise for blobs of light */
(() => {
    const grain = document.querySelector('.bg-grain');
    if (!grain) return;

    const size = 300;
    const dpr = Math.min(Math.round(window.devicePixelRatio || 1), 3);
    const canvas = document.createElement('canvas');
    canvas.width = canvas.height = size;
    const ctx = canvas.getContext('2d');
    const img = ctx.createImageData(size, size);
    const data = img.data;

    for (let i = 0; i < data.length; i += 4) {
        const v = (Math.random() * 255) | 0;
        data[i] = data[i + 1] = data[i + 2] = v;
        data[i + 3] = 255;
    }

    ctx.putImageData(img, 0, 0);
    grain.style.backgroundImage = `url(${canvas.toDataURL('image/png')})`;
    grain.style.backgroundSize = `${size / dpr}px ${size / dpr}px`;
})();

