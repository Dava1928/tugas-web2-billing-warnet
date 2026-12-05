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

    const widthStepClasses = Array.from({ length: 21 }, (_, idx) => `nz-w-${idx * 5}`);

    function applyProgressBar(barEl, remainingSeconds, totalSeconds) {
        if (!barEl || totalSeconds <= 0) return;

        const ratio = Math.max(0, Math.min(1, remainingSeconds / totalSeconds));
        const percent = ratio * 100;
        const snapped = Math.round(percent / 5) * 5;

        barEl.classList.remove(...widthStepClasses, 'is-warning', 'is-critical');
        barEl.classList.add(`nz-w-${snapped}`);

        if (remainingSeconds <= 300) {
            barEl.classList.add('is-critical');
        } else if (percent <= 25) {
            barEl.classList.add('is-warning');
        }
    }

    // 1. Live Timer, Argometer PC, Progress Bar & Sinkronisasi Grand Total
    const monitorEl = document.getElementById('session-detail-monitor');
    const cashReceivedInput = document.getElementById('cashReceivedInput');
    const cashChangeOutput = document.getElementById('cashChangeOutput');
    const cashExactBtn = document.querySelector('[data-cash-exact]');
    const cashPresetBtns = document.querySelectorAll('[data-cash-preset]');

    let currentGrandTotal = monitorEl
        ? Number(monitorEl.dataset.packagePrice || 0) + Number(monitorEl.dataset.fnbTotal || 0)
        : 0;

    function updateCashCalculator() {
        if (!cashReceivedInput || !cashChangeOutput) return;

        const rawVal = cashReceivedInput.value.trim();
        cashChangeOutput.classList.remove('is-change-positive', 'is-change-short');

        if (rawVal === '') {
            cashChangeOutput.textContent = 'Masukkan nominal';
            return;
        }

        const cashReceived = Number(rawVal);
        if (Number.isNaN(cashReceived) || cashReceived < 0) {
            cashChangeOutput.textContent = 'Nominal tidak valid';
            cashChangeOutput.classList.add('is-change-short');
            return;
        }

        const diff = cashReceived - currentGrandTotal;
        if (diff >= 0) {
            cashChangeOutput.textContent = formatRupiah(diff);
            cashChangeOutput.classList.add('is-change-positive');
        } else {
            cashChangeOutput.textContent = 'Kurang ' + formatRupiah(Math.abs(diff));
            cashChangeOutput.classList.add('is-change-short');
        }
    }

    if (monitorEl && monitorEl.dataset.sessionStatus === 'active') {
        const startMs = new Date(monitorEl.dataset.startTime).getTime();
        const billingType = monitorEl.dataset.billingType;
        const hourlyRate = Number(
            monitorEl.dataset.customerType === 'member'
                ? monitorEl.dataset.memberRate
                : monitorEl.dataset.rate
        );
        const durationMinutes = Number(monitorEl.dataset.durationMinutes || 0);
        const packagePrice = Number(monitorEl.dataset.packagePrice || 0);
        const fnbTotal = Number(monitorEl.dataset.fnbTotal || 0);
        const timerEl = document.getElementById('detail-live-timer');
        const elapsedMinutesEl = document.getElementById('detail-elapsed-minutes');
        const pcCostEl = document.getElementById('detail-pc-cost');
        const grandTotalEl = document.getElementById('detail-grand-total');
        const progressEl = document.getElementById('detail-progress-bar');

        function updateDetailArgometer() {
            const diffSeconds = Math.max(0, Math.floor((Date.now() - startMs) / 1000));
            const elapsedMinutes = Math.max(1, Math.ceil(diffSeconds / 60));
            if (elapsedMinutesEl) elapsedMinutesEl.textContent = elapsedMinutes + ' menit';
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
                const totalPackageSeconds = durationMinutes * 60;
                const remainingSeconds = totalPackageSeconds - diffSeconds;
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
                applyProgressBar(progressEl, remainingSeconds, totalPackageSeconds);
            }

            currentGrandTotal = pcCost + fnbTotal;
            if (pcCostEl) pcCostEl.textContent = formatRupiah(pcCost);
            if (grandTotalEl) grandTotalEl.textContent = formatRupiah(currentGrandTotal);
            updateCashCalculator();
        }

        updateDetailArgometer();
        setInterval(updateDetailArgometer, 1000);
    }

    // 2. Cashier Cash Tender Calculator Controls
    if (cashReceivedInput) {
        cashReceivedInput.addEventListener('input', function () {
            cashPresetBtns.forEach((btn) => btn.classList.remove('is-active'));
            if (cashExactBtn) cashExactBtn.classList.remove('is-active');
            updateCashCalculator();
        });
    }

    if (cashExactBtn && cashReceivedInput) {
        cashExactBtn.addEventListener('click', function () {
            cashPresetBtns.forEach((btn) => btn.classList.remove('is-active'));
            this.classList.add('is-active');
            cashReceivedInput.value = String(currentGrandTotal);
            updateCashCalculator();
        });
    }

    cashPresetBtns.forEach((button) => {
        button.addEventListener('click', function () {
            if (!cashReceivedInput) return;
            cashPresetBtns.forEach((btn) => btn.classList.remove('is-active'));
            if (cashExactBtn) cashExactBtn.classList.remove('is-active');
            this.classList.add('is-active');
            cashReceivedInput.value = String(Number(this.dataset.cashPreset || 0));
            updateCashCalculator();
        });
    });

    // 3. Copy Kode Invoice Cepat
    document.querySelectorAll('[data-copy-invoice]').forEach((button) => {
        const labelSpan = button.querySelector('span');
        const defaultLabel = labelSpan ? labelSpan.textContent : 'Salin Kode';
        let copyTimer = null;

        button.addEventListener('click', function () {
            const invoiceCode = this.dataset.copyInvoice || '';
            if (!invoiceCode) return;

            const markCopied = () => {
                if (labelSpan) labelSpan.textContent = 'Tersalin!';
                this.classList.remove('btn-outline-secondary');
                this.classList.add('btn-outline-success');

                if (copyTimer) clearTimeout(copyTimer);
                copyTimer = setTimeout(() => {
                    if (labelSpan) labelSpan.textContent = defaultLabel;
                    this.classList.remove('btn-outline-success');
                    this.classList.add('btn-outline-secondary');
                }, 1800);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(invoiceCode).then(markCopied).catch(() => {});
            } else {
                const tempInput = document.createElement('input');
                tempInput.value = invoiceCode;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                tempInput.remove();
                markCopied();
            }
        });
    });

    // 4. F&B Preview, Category Filter & Quantity Stepper
    const fnbItemSelect = document.getElementById('fnbItemSelect');
    const fnbQuantityInput = document.getElementById('fnbQuantityInput');
    const fnbPreviewSubtotal = document.getElementById('fnbPreviewSubtotal');
    const fnbStockHint = document.getElementById('fnbStockHint');
    const fnbCategoryFilterBtns = document.querySelectorAll('[data-fnb-category-filter]');
    const fnbQtyStepBtns = document.querySelectorAll('[data-qty-step]');

    function updateFnbPreview() {
        if (!fnbItemSelect || !fnbQuantityInput || !fnbPreviewSubtotal || !fnbStockHint) return;

        const selectedOption = fnbItemSelect.selectedOptions[0];
        const quantity = Math.max(0, Number.parseInt(fnbQuantityInput.value, 10) || 0);

        if (!selectedOption || !selectedOption.value) {
            fnbQuantityInput.max = '50';
            fnbPreviewSubtotal.textContent = formatRupiah(0);
            fnbStockHint.textContent = '';
            return;
        }

        const price = Number(selectedOption.dataset.price || 0);
        const stock = Number(selectedOption.dataset.stock || 0);
        const maxQty = Math.max(1, Math.min(50, stock));
        fnbQuantityInput.max = String(maxQty);
        fnbPreviewSubtotal.textContent = formatRupiah(price * quantity);
        fnbStockHint.textContent = quantity > stock
            ? `Stok tidak mencukupi (tersisa ${stock}).`
            : `Stok tersedia: ${stock} (sisa setelah pesanan: ${stock - quantity}).`;
    }

    if (fnbItemSelect && fnbQuantityInput) {
        fnbItemSelect.addEventListener('change', updateFnbPreview);
        fnbQuantityInput.addEventListener('input', updateFnbPreview);
        updateFnbPreview();
    }

    fnbCategoryFilterBtns.forEach((button) => {
        button.addEventListener('click', function () {
            if (!fnbItemSelect) return;

            const targetCategory = this.dataset.fnbCategoryFilter || 'all';
            fnbCategoryFilterBtns.forEach((btn) => btn.classList.remove('is-active'));
            this.classList.add('is-active');

            Array.from(fnbItemSelect.options).forEach((option) => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }
                const itemCategory = option.dataset.category || '';
                const visible = targetCategory === 'all' || itemCategory === targetCategory;
                option.hidden = !visible;
            });

            const currentOption = fnbItemSelect.selectedOptions[0];
            if (currentOption && currentOption.hidden) {
                fnbItemSelect.value = '';
                updateFnbPreview();
            }
        });
    });

    fnbQtyStepBtns.forEach((button) => {
        button.addEventListener('click', function () {
            if (!fnbQuantityInput) return;

            const delta = Number.parseInt(this.dataset.qtyStep || '0', 10);
            const minQty = Number.parseInt(fnbQuantityInput.min || '1', 10) || 1;
            const maxQty = Number.parseInt(fnbQuantityInput.max || '50', 10) || 50;
            const currentQty = Number.parseInt(fnbQuantityInput.value, 10) || minQty;
            const nextQty = Math.max(minQty, Math.min(maxQty, currentQty + delta));

            fnbQuantityInput.value = String(nextQty);
            updateFnbPreview();
        });
    });

    // 5. Konfirmasi Aksi (Checkout / Batal Pesanan)
    document.querySelectorAll('[data-confirm-message]').forEach((form) => {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(this.dataset.confirmMessage)) {
                event.preventDefault();
            }
        });
    });
});
