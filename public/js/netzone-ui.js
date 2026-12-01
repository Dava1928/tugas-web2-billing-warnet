document.addEventListener('DOMContentLoaded', function () {
    const STORAGE_KEY = 'nz_sidebar_collapsed';
    const sidebar = document.getElementById('nzSidebar');
    const toggleButtons = document.querySelectorAll('[data-action="toggle-sidebar"]');

    function applySidebarState(collapsed) {
        if (!sidebar) {
            return;
        }

        sidebar.classList.toggle('is-collapsed', collapsed);
        toggleButtons.forEach((button) => {
            button.setAttribute('aria-expanded', String(!collapsed));
        });
    }

    function toggleSidebar() {
        if (!sidebar) {
            return;
        }

        const nextCollapsed = !sidebar.classList.contains('is-collapsed');
        applySidebarState(nextCollapsed);

        try {
            localStorage.setItem(STORAGE_KEY, nextCollapsed ? '1' : '0');
        } catch (error) {
            // Abaikan jika penyimpanan lokal dibatasi browser
        }
    }

    if (sidebar) {
        try {
            const savedState = localStorage.getItem(STORAGE_KEY) === '1';
            applySidebarState(savedState);
        } catch (error) {
            applySidebarState(false);
        }

        toggleButtons.forEach((button) => {
            button.addEventListener('click', toggleSidebar);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key !== '[' || event.ctrlKey || event.altKey || event.metaKey) {
                return;
            }

            const activeEl = document.activeElement;
            if (activeEl) {
                const tag = activeEl.tagName;
                if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || activeEl.isContentEditable) {
                    return;
                }
            }

            event.preventDefault();
            toggleSidebar();
        });
    }

    // Live Telemetry Clock (HH:MM:SS)
    const clockEl = document.getElementById('shell-live-clock');

    function updateTelemetryClock() {
        if (!clockEl) {
            return;
        }

        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        clockEl.textContent = `${hours}:${minutes}:${seconds}`;
    }

    if (clockEl) {
        updateTelemetryClock();
        setInterval(updateTelemetryClock, 1000);
    }

    // Smart HUD Toast Manager
    const toastElements = document.querySelectorAll('[data-auto-dismiss]');

    toastElements.forEach((toast) => {
        const totalDuration = Math.max(1000, Number.parseInt(toast.dataset.autoDismiss || '4500', 10) || 4500);
        let remaining = totalDuration;
        let startedAt = Date.now();
        let timeoutId = null;
        let dismissed = false;

        function dismissToast() {
            if (dismissed) {
                return;
            }
            dismissed = true;
            if (timeoutId) {
                clearTimeout(timeoutId);
            }
            toast.classList.add('is-leaving');
            setTimeout(() => {
                toast.remove();
            }, 260);
        }

        function startTimer() {
            if (dismissed) {
                return;
            }
            startedAt = Date.now();
            timeoutId = setTimeout(dismissToast, remaining);
        }

        function pauseTimer() {
            if (dismissed || !timeoutId) {
                return;
            }
            clearTimeout(timeoutId);
            timeoutId = null;
            remaining = Math.max(0, remaining - (Date.now() - startedAt));
        }

        toast.addEventListener('mouseenter', pauseTimer);
        toast.addEventListener('mouseleave', startTimer);

        const closeButton = toast.querySelector('[data-dismiss-toast]');
        if (closeButton) {
            closeButton.addEventListener('click', dismissToast);
        }

        startTimer();
    });
});
