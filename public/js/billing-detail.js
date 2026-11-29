document.addEventListener('DOMContentLoaded', function () {
    const monitorEl = document.getElementById('session-detail-monitor');
    if (monitorEl && monitorEl.dataset.sessionStatus === 'active') {
        const startMs = new Date(monitorEl.dataset.startTime).getTime();
        const billingType = monitorEl.dataset.billingType;
        const hourlyRate = Number(monitorEl.dataset.hourlyRate || 0);
        const durationMinutes = Number(monitorEl.dataset.durationMinutes || 0);
        const packagePrice = Number(monitorEl.dataset.packagePrice || 0);
        const fnbTotal = Number(monitorEl.dataset.fnbTotal || 0);
        const timerEl = document.getElementById('detail-live-timer');
        const elapsedMinutesEl = document.getElementById('detail-elapsed-minutes');
        const pcCostEl = document.getElementById('detail-pc-cost');
        const grandTotalEl = document.getElementById('detail-grand-total');

        function formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        }

        function formatDuration(totalSeconds) {
            const hrs = Math.floor(totalSeconds / 3600);
            const mins = Math.floor((totalSeconds % 3600) / 60);
            const secs = totalSeconds % 60;
            return [hrs, mins, secs].map((value) => String(value).padStart(2, '0')).join(':');
        }

        function updateDetailArgometer() {
            const diffSeconds = Math.max(0, Math.floor((Date.now() - startMs) / 1000));
            const elapsedMinutes = Math.max(1, Math.ceil(diffSeconds / 60));
            if (elapsedMinutesEl) elapsedMinutesEl.textContent = elapsedMinutes + ' menit';
            let pcCost = packagePrice;

            if (billingType === 'open') {
                timerEl.textContent = formatDuration(diffSeconds);
                timerEl.classList.remove('bg-danger');
                timerEl.classList.add('bg-dark', 'text-white');
                const rawCost = (Math.max(15, elapsedMinutes) / 60) * hourlyRate;
                pcCost = Math.ceil(rawCost / 500) * 500;
            } else {
                const remainingSeconds = (durationMinutes * 60) - diffSeconds;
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
            if (pcCostEl) pcCostEl.textContent = formatRupiah(pcCost);
            if (grandTotalEl) grandTotalEl.textContent = formatRupiah(pcCost + fnbTotal);
        }
        updateDetailArgometer();
        setInterval(updateDetailArgometer, 1000);
    }

    const checkoutForm = document.getElementById('checkout-billing-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (event) {
            if (!window.confirm(this.dataset.confirmMessage || 'Konfirmasi checkout dan selesaikan tagihan?')) {
                event.preventDefault();
            }
        });
    }
});
