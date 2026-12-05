(() => {
    const sockets = document.querySelectorAll('.socket');
    const mods = document.querySelectorAll('.mod');
    let draggedMod = null;
    let originSocket = null;

    function loadLayout() {
        try {
            const saved = JSON.parse(localStorage.getItem('marechan-mods') || '{}');
            for (const [modId, slotId] of Object.entries(saved)) {
                const mod = document.getElementById(modId);
                const targetSlot = document.querySelector(`.socket[data-slot="${slotId}"]`);
                if (mod && targetSlot && targetSlot.children.length === 0) {
                    targetSlot.appendChild(mod);
                }
            }
        } catch {
            // ignore storage errors if private browsing blocks localStorage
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
})();
