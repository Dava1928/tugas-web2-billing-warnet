document.addEventListener('DOMContentLoaded', function () {
    const dataEl = document.getElementById('billing-packages-data');
    const packagesByCategory = dataEl ? JSON.parse(dataEl.textContent) : {};

    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function formatDuration(totalSeconds) {
        const hrs = Math.floor(totalSeconds / 3600);
        const mins = Math.floor((totalSeconds % 3600) / 60);
        const secs = totalSeconds % 60;
        return [hrs, mins, secs].map((value) => String(value).padStart(2, '0')).join(':');
    }

    const clockEl = document.getElementById('live-server-clock');
    function updateClock() {
        if (clockEl) clockEl.textContent = new Date().toLocaleTimeString('id-ID', { hour12: false });
    }
    updateClock();
    setInterval(updateClock, 1000);

    const modalComputerId = document.getElementById('modalComputerId');
    const modalPcTitle = document.getElementById('modalPcTitle');
    const modalCategoryName = document.getElementById('modalCategoryName');
    const modalRegularRate = document.getElementById('modalRegularRate');
    const modalMemberRate = document.getElementById('modalMemberRate');
    const selectBillingPackage = document.getElementById('selectBillingPackage');
    const packageEmptyNotice = document.getElementById('packageEmptyNotice');
    const guestCustomerField = document.getElementById('guestCustomerField');
    const memberCustomerField = document.getElementById('memberCustomerField');
    const inputCustomerName = document.getElementById('inputCustomerName');
    const selectMemberId = document.getElementById('selectMemberId');
    const openBillingInfo = document.getElementById('openBillingInfo');
    const packageBillingField = document.getElementById('packageBillingField');

    function populatePackages(categoryId) {
        if (!selectBillingPackage) return;
        const packages = packagesByCategory[String(categoryId)] || [];
        selectBillingPackage.innerHTML = '<option value="">-- Pilih Paket --</option>';
        if (packages.length === 0) {
            if (packageEmptyNotice) packageEmptyNotice.textContent = 'Belum ada paket aktif untuk kategori PC ini. Gunakan mode Open Billing.';
            return;
        }
        if (packageEmptyNotice) packageEmptyNotice.textContent = '';
        packages.forEach((pkg) => {
            const option = document.createElement('option');
            option.value = pkg.id;
            option.textContent = pkg.name + ' (' + pkg.duration_minutes + ' menit - ' + formatRupiah(pkg.price) + ')';
            selectBillingPackage.appendChild(option);
        });
    }

    function syncCustomerTypeUI() {
        const checked = document.querySelector('[data-customer-type-toggle]:checked');
        const type = checked ? checked.value : 'guest';
        if (type === 'member') {
            guestCustomerField.classList.add('d-none');
            memberCustomerField.classList.remove('d-none');
            inputCustomerName.required = false;
            selectMemberId.required = true;
        } else {
            guestCustomerField.classList.remove('d-none');
            memberCustomerField.classList.add('d-none');
            inputCustomerName.required = true;
            selectMemberId.required = false;
        }
    }

    function syncBillingTypeUI() {
        const checked = document.querySelector('[data-billing-type-toggle]:checked');
        const type = checked ? checked.value : 'open';
        if (type === 'package') {
            openBillingInfo.classList.add('d-none');
            packageBillingField.classList.remove('d-none');
            selectBillingPackage.required = true;
        } else {
            openBillingInfo.classList.remove('d-none');
            packageBillingField.classList.add('d-none');
            selectBillingPackage.required = false;
        }
    }

    document.querySelectorAll('[data-action="open-start-modal"]').forEach((button) => {
        button.addEventListener('click', function () {
            modalComputerId.value = this.dataset.pcId;
            modalPcTitle.textContent = this.dataset.pcNumber;
            modalCategoryName.textContent = this.dataset.categoryName;
            modalRegularRate.textContent = formatRupiah(Number(this.dataset.regularRate || 0));
            modalMemberRate.textContent = formatRupiah(Number(this.dataset.memberRate || 0));
            populatePackages(this.dataset.categoryId);
            syncCustomerTypeUI();
            syncBillingTypeUI();
        });
    });
    document.querySelectorAll('[data-customer-type-toggle]').forEach((radio) => radio.addEventListener('change', syncCustomerTypeUI));
    document.querySelectorAll('[data-billing-type-toggle]').forEach((radio) => radio.addEventListener('change', syncBillingTypeUI));
    syncCustomerTypeUI();
    syncBillingTypeUI();

    const liveSessionCards = document.querySelectorAll('[data-live-session]');
    function updateLiveSessions() {
        const nowMs = Date.now();
        liveSessionCards.forEach((card) => {
            const startMs = new Date(card.dataset.startTime).getTime();
            const billingType = card.dataset.billingType;
            const hourlyRate = Number(card.dataset.hourlyRate || 0);
            const durationMinutes = Number(card.dataset.durationMinutes || 0);
            const packagePrice = Number(card.dataset.packagePrice || 0);
            const fnbTotal = Number(card.dataset.fnbTotal || 0);
            const timerEl = card.querySelector('[data-live-timer]');
            const pcCostEl = card.querySelector('[data-live-pc-cost]');
            const totalEl = card.querySelector('[data-live-total]');
            const diffSeconds = Math.max(0, Math.floor((nowMs - startMs) / 1000));
            const elapsedMinutes = Math.max(1, Math.ceil(diffSeconds / 60));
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
            if (totalEl) totalEl.textContent = formatRupiah(pcCost + fnbTotal);
        });
    }
    if (liveSessionCards.length > 0) {
        updateLiveSessions();
        setInterval(updateLiveSessions, 1000);
    }
});
