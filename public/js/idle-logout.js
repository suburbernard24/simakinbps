(function () {
    'use strict';

    const IDLE_LIMIT_MS = 45 * 60 * 1000; // 45 menit (2.700.000 ms)
    const ACTIVITY_KEY = 'simakin_last_activity_ts';
    const LOGOUT_KEY = 'simakin_force_logout_ts';

    let lastRecorded = Date.now();
    let isLoggingOut = false;

    function getLastActivity() {
        const stored = parseInt(localStorage.getItem(ACTIVITY_KEY) || '0', 10);
        return Math.max(stored || 0, lastRecorded);
    }

    function recordActivity() {
        if (isLoggingOut) return;
        const now = Date.now();
        if (now - lastRecorded < 3000) return; // Throttle event beruntun
        lastRecorded = now;
        try {
            localStorage.setItem(ACTIVITY_KEY, String(now));
        } catch (e) {}
    }

    function performAutoLogout(fromOtherTab) {
        if (isLoggingOut) return;
        isLoggingOut = true;

        const cfg = window.SimakinIdleConfig || {};
        const logoutUrl = cfg.logoutUrl || '/logout';
        const homeUrl = cfg.homeUrl || '/?session_expired=1';
        const csrfToken = cfg.csrfToken || (document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');

        if (!fromOtherTab) {
            try {
                localStorage.setItem(LOGOUT_KEY, String(Date.now()));
            } catch (e) {}
        }

        if (fromOtherTab) {
            window.location.href = homeUrl;
            return;
        }

        fetch(logoutUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'idle_timeout=1',
            credentials: 'same-origin'
        }).finally(() => {
            window.location.href = homeUrl;
        });
    }

    // Inisialisasi timestamp aktivitas awal
    try {
        localStorage.setItem(ACTIVITY_KEY, String(lastRecorded));
    } catch (e) {}

    // Pantau aktivitas pengguna (tidak menghitung polling latar belakang atau gerakan mouse pasif)
    ['click', 'keydown', 'input', 'change', 'submit', 'touchstart', 'scroll'].forEach((evt) => {
        window.addEventListener(evt, recordActivity, { passive: true });
    });

    // Sinkronisasi antar-tab
    window.addEventListener('storage', (e) => {
        if (e.key === ACTIVITY_KEY && e.newValue) {
            const ts = parseInt(e.newValue, 10);
            if (ts > lastRecorded) lastRecorded = ts;
        } else if (e.key === LOGOUT_KEY && e.newValue) {
            performAutoLogout(true);
        }
    });

    function checkIdle() {
        if (isLoggingOut) return;
        const idleElapsed = Date.now() - getLastActivity();
        if (idleElapsed >= IDLE_LIMIT_MS) {
            performAutoLogout(false);
        }
    }

    // Cek segera saat tab kembali aktif
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            checkIdle();
        }
    });

    // Cek batas tidak aktif setiap 10 detik
    setInterval(checkIdle, 10000);
})();
