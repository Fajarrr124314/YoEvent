/**
 * Yogya Grand Karawang - Live Event Countdown Timer Engine
 * Automatically handles countdowns for upcoming openings and closing deadlines.
 */
(function() {
    function initCountdowns() {
        const countdownElements = document.querySelectorAll('[data-countdown]');
        if (!countdownElements.length) return;

        function updateAll() {
            const now = new Date().getTime();
            let shouldReload = false;

            countdownElements.forEach(el => {
                const targetIso = el.getAttribute('data-countdown');
                if (!targetIso) return;

                const targetTime = new Date(targetIso).getTime();
                if (isNaN(targetTime)) return;

                const diff = targetTime - now;
                const type = el.getAttribute('data-countdown-type') || 'closes';

                const daysEl = el.querySelector('.countdown-days');
                const hoursEl = el.querySelector('.countdown-hours');
                const minsEl = el.querySelector('.countdown-minutes');
                const secsEl = el.querySelector('.countdown-seconds');
                const textEl = el.querySelector('.countdown-text');

                if (diff <= 0) {
                    if (daysEl) daysEl.textContent = '00';
                    if (hoursEl) hoursEl.textContent = '00';
                    if (minsEl) minsEl.textContent = '00';
                    if (secsEl) secsEl.textContent = '00';

                    if (textEl) {
                        textEl.textContent = type === 'opens' ? 'Pendaftaran Dibuka!' : 'Pendaftaran Ditutup';
                    }

                    if (!el.dataset.expiredTriggered) {
                        el.dataset.expiredTriggered = 'true';
                        // Auto-refresh page once if timer hits 0 on detailed page
                        if (daysEl) {
                            shouldReload = true;
                        }
                    }
                    return;
                }

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                if (daysEl) daysEl.textContent = String(days).padStart(2, '0');
                if (hoursEl) hoursEl.textContent = String(hours).padStart(2, '0');
                if (minsEl) minsEl.textContent = String(minutes).padStart(2, '0');
                if (secsEl) secsEl.textContent = String(seconds).padStart(2, '0');

                if (textEl) {
                    if (days > 0) {
                        textEl.textContent = `${days}h ${hours}j ${minutes}m ${seconds}d`;
                    } else {
                        textEl.textContent = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                    }
                }
            });

            if (shouldReload) {
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            }
        }

        updateAll();
        setInterval(updateAll, 1000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCountdowns);
    } else {
        initCountdowns();
    }
})();

