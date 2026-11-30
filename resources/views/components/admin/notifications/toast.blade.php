<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function () {
    // Cegah dobel inisialisasi (wire:navigate / render ulang layout)
    if (window.__notifInit) return;
    window.__notifInit = true;

    const URL_CHECK   = @js(route('admin.notifications.check'));
    const INTERVAL    = 5000;
    const MAX_ITEMS   = 10;
    const STORAGE_KEY = 'lastInvoiceId';

    let lastId = sessionStorage.getItem(STORAGE_KEY);
    lastId = lastId === null ? null : parseInt(lastId, 10);

    let timer = null;
    let buffer = [];
    let toastOpen = false;

    // ===== FUNGSI SUARA BEEP =====
    function playBeep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = 'sine';
            osc.frequency.value = 800;

            gain.gain.setValueAtTime(0.1, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.2);

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.start();
            osc.stop(ctx.currentTime + 0.2);
        } catch (e) {
            console.log('Audio error:', e);
        }
    }

    // Escape HTML
    const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));

    const Toast = Swal.mixin({
        toast: true,
        position: 'bottom-end',
        showConfirmButton: false,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (el) => {
            el.addEventListener('mouseenter', Swal.stopTimer);
            el.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    function render() {
        const list = buffer.map((i) => `
            <div style="margin-top:4px;font-size:12px;">
                <b>${esc(i.nama)}</b> (${esc(i.tipe)})
            </div>`).join('');

        return `
            <div style="text-align:left;margin-top:10px;">
                <p style="margin-bottom:8px;">Ada <b>${buffer.length}</b> pengajuan baru masuk.</p>
                <hr style="margin:8px 0;border-top:1px solid #eee;">
                <div style="max-height:220px;overflow-y:auto;">${list}</div>
            </div>`;
    }

    function showToast(items) {
        // Bunyikan suara beep setiap kali ada notifikasi baru
        playBeep();

        buffer = [...items].reverse().concat(buffer).slice(0, MAX_ITEMS);

        if (toastOpen && Swal.isVisible()) {
            Swal.update({ html: render() });
            Swal.resetTimer();
            return;
        }

        toastOpen = true;
        Toast.fire({
            icon: 'info',
            title: 'Ada Pengajuan Baru!',
            html: render(),
            didClose: () => {
                toastOpen = false;
                buffer = [];
            }
        });
    }

    async function check() {
        try {
            const params = new URLSearchParams({ t: Date.now() });
            if (lastId !== null) params.set('after_id', lastId);

            const res = await fetch(`${URL_CHECK}?${params}`, {
                cache: 'no-store',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            if (data.items.length > 0) showToast(data.items);

            lastId = data.latest_id;
            sessionStorage.setItem(STORAGE_KEY, lastId);
        } catch (e) {
            console.error('Gagal mengambil notifikasi:', e);
        }
    }

    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(async () => {
            if (!document.hidden) await check();
            schedule();
        }, INTERVAL);
    }

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) { check(); schedule(); }
    });

    check();
    schedule();
})();
</script>