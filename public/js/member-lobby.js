document.addEventListener('DOMContentLoaded', function () {
    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function formatDuration(totalSeconds) {
        const hrs = Math.floor(totalSeconds / 3600);
        const mins = Math.floor((totalSeconds % 3600) / 60);
        const secs = totalSeconds % 60;
        return [hrs, mins, secs].map((value) => String(value).padStart(2, '0')).join(':');
    }

    // 1. Member Active Session Live Timer
    const activeSessionCards = document.querySelectorAll('[data-live-session]');

    function updateMemberActiveSessions() {
        const nowMs = Date.now();

        activeSessionCards.forEach((card) => {
            const startMs = new Date(card.dataset.startTime).getTime();
            const billingType = card.dataset.billingType || 'open';
            const hourlyRate = Number(card.dataset.hourlyRate || 0);
            const durationMinutes = Number(card.dataset.durationMinutes || 0);
            const packagePrice = Number(card.dataset.packagePrice || 0);
            const fnbTotal = Number(card.dataset.fnbTotal || 0);

            const timerEl = card.querySelector('[data-live-timer]');
            const totalEl = card.querySelector('[data-live-total]');

            const diffSeconds = Math.max(0, Math.floor((nowMs - startMs) / 1000));
            const elapsedMinutes = Math.max(1, Math.ceil(diffSeconds / 60));
            let pcCost = packagePrice;

            if (billingType === 'open') {
                if (timerEl) {
                    timerEl.textContent = formatDuration(diffSeconds);
                    timerEl.classList.remove('bg-danger');
                    timerEl.classList.add('bg-dark', 'text-white');
                }
                const rawCost = (Math.max(15, elapsedMinutes) / 60) * hourlyRate;
                pcCost = Math.ceil(rawCost / 500) * 500;
            } else {
                const remainingSeconds = (durationMinutes * 60) - diffSeconds;
                if (timerEl) {
                    if (remainingSeconds <= 0) {
                        timerEl.textContent = 'WAKTU HABIS';
                        timerEl.classList.remove('bg-dark');
                        timerEl.classList.add('bg-danger', 'text-white');
                    } else {
                        timerEl.textContent = formatDuration(remainingSeconds);
                        timerEl.classList.remove('bg-danger');
                        timerEl.classList.add('bg-dark', 'text-white');
                    }
                }
            }

            if (totalEl) {
                totalEl.textContent = formatRupiah(pcCost + fnbTotal);
            }
        });
    }

    if (activeSessionCards.length > 0) {
        updateMemberActiveSessions();
        setInterval(updateMemberActiveSessions, 1000);
    }

    // 2. Member Session Search & Filter
    const searchInput = document.querySelector('[data-table-search]');
    const filterButtons = document.querySelectorAll('[data-table-filter]');
    const rows = document.querySelectorAll('[data-console-row]');
    const countBadge = document.querySelector('[data-table-count]');
    const emptyRow = document.querySelector('[data-table-empty]');

    if (rows.length > 0 && (searchInput || filterButtons.length > 0)) {
        let activeFilter = 'all';

        function applyMemberFilters() {
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach((row) => {
                const searchText = (row.dataset.searchText || '').toLowerCase();
                const filterVal = row.dataset.filterValue || '';

                const matchesSearch = !query || searchText.includes(query);
                const matchesFilter = activeFilter === 'all' || filterVal === activeFilter;

                if (matchesSearch && matchesFilter) {
                    row.classList.remove('d-none');
                    visibleCount += 1;
                } else {
                    row.classList.add('d-none');
                }
            });

            if (countBadge) {
                countBadge.textContent = `${visibleCount} / ${rows.length} sesi`;
            }

            if (emptyRow) {
                emptyRow.classList.toggle('d-none', visibleCount > 0);
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyMemberFilters);
        }

        filterButtons.forEach((button) => {
            button.addEventListener('click', function () {
                activeFilter = this.dataset.tableFilter || 'all';
                filterButtons.forEach((btn) => btn.classList.remove('is-active'));
                this.classList.add('is-active');
                applyMemberFilters();
            });
        });

        applyMemberFilters();
    }
});
