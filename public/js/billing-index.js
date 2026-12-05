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

    // Live Server Clock
    const clockEl = document.getElementById('live-server-clock');
    function updateClock() {
        if (!clockEl) return;
        const now = new Date();
        const hrs = String(now.getHours()).padStart(2, '0');
        const mins = String(now.getMinutes()).padStart(2, '0');
        const secs = String(now.getSeconds()).padStart(2, '0');
        clockEl.textContent = `${hrs}:${mins}:${secs}`;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Tactical Arena Multi-Criteria Filter & Search
    const rigItems = document.querySelectorAll('[data-rig-item]');
    const statusFilterButtons = document.querySelectorAll('[data-filter-status]');
    const categoryFilterButtons = document.querySelectorAll('[data-filter-category]');
    const rigSearchInput = document.getElementById('rigSearchInput');
    const arenaEmptyState = document.getElementById('arenaEmptyFilterState');
    const resetArenaFiltersBtn = document.querySelector('[data-action="reset-arena-filters"]');

    let activeStatusFilter = 'all';
    let activeCategoryFilter = 'all';

    function applyArenaFilters() {
        if (rigItems.length === 0) return;

        const searchTerm = (rigSearchInput ? rigSearchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        rigItems.forEach((item) => {
            const itemStatus = item.dataset.rigStatus || '';
            const itemCategory = item.dataset.rigCategory || '';
            const itemSearch = item.dataset.rigSearch || '';

            const matchesStatus = activeStatusFilter === 'all' || itemStatus === activeStatusFilter;
            const matchesCategory = activeCategoryFilter === 'all' || itemCategory === String(activeCategoryFilter);
            const matchesSearch = !searchTerm || itemSearch.includes(searchTerm);

            if (matchesStatus && matchesCategory && matchesSearch) {
                item.classList.remove('d-none');
                visibleCount += 1;
            } else {
                item.classList.add('d-none');
            }
        });

        if (arenaEmptyState) {
            arenaEmptyState.classList.toggle('d-none', visibleCount > 0);
        }
    }

    statusFilterButtons.forEach((button) => {
        button.addEventListener('click', function () {
            activeStatusFilter = this.dataset.filterStatus || 'all';
            statusFilterButtons.forEach((btn) => btn.classList.remove('is-active'));
            this.classList.add('is-active');
            applyArenaFilters();
        });
    });

    categoryFilterButtons.forEach((button) => {
        button.addEventListener('click', function () {
            activeCategoryFilter = this.dataset.filterCategory || 'all';
            categoryFilterButtons.forEach((btn) => btn.classList.remove('is-active'));
            this.classList.add('is-active');
            applyArenaFilters();
        });
    });

    if (rigSearchInput) {
        rigSearchInput.addEventListener('input', applyArenaFilters);
    }

    if (resetArenaFiltersBtn) {
        resetArenaFiltersBtn.addEventListener('click', function () {
            activeStatusFilter = 'all';
            activeCategoryFilter = 'all';
            if (rigSearchInput) {
                rigSearchInput.value = '';
            }

            statusFilterButtons.forEach((btn) => {
                btn.classList.toggle('is-active', btn.dataset.filterStatus === 'all');
            });
            categoryFilterButtons.forEach((btn) => {
                btn.classList.toggle('is-active', btn.dataset.filterCategory === 'all');
            });

            applyArenaFilters();
        });
    }

    // Start Session Modal & Live Tariff Preview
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
    const modalTariffPreview = document.getElementById('modalTariffPreview');
    const modalTariffSubtitle = document.getElementById('modalTariffSubtitle');
    const modalTariffAmount = document.getElementById('modalTariffAmount');
    const modalMemberDiscountBadge = document.getElementById('modalMemberDiscountBadge');

    let currentCategoryId = '';
    let currentRegularRate = 0;
    let currentMemberRate = 0;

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
            const regularPrice = Number(pkg.price || 0);
            const memberPrice = Number(pkg.member_price === undefined ? regularPrice : pkg.member_price);
            option.value = pkg.id;
            option.dataset.rate = String(regularPrice);
            option.dataset.memberRate = String(memberPrice);
            option.dataset.price = String(regularPrice);
            option.dataset.duration = pkg.duration_minutes;
            option.dataset.name = pkg.name;
            const memberPriceLabel = memberPrice < regularPrice
                ? ' / Member ' + formatRupiah(memberPrice)
                : '';
            option.textContent = pkg.name + ' (' + pkg.duration_minutes + ' menit - Reguler ' + formatRupiah(regularPrice) + memberPriceLabel + ')';
            selectBillingPackage.appendChild(option);
        });
    }

    function updateMemberDiscountBadge(customerType, regularPrice, memberPrice) {
        if (!modalMemberDiscountBadge) return;

        const discount = regularPrice > 0 && memberPrice < regularPrice
            ? Math.round(((regularPrice - memberPrice) / regularPrice) * 100)
            : 0;
        const showDiscount = customerType === 'member' && discount > 0;

        modalMemberDiscountBadge.classList.toggle('d-none', !showDiscount);
        if (showDiscount) {
            modalMemberDiscountBadge.textContent = `Diskon Member ${discount}% • Hemat ${formatRupiah(regularPrice - memberPrice)}`;
        }
    }

    function updateModalTariffPreview() {
        if (!modalTariffPreview || !modalTariffSubtitle || !modalTariffAmount) return;

        const customerRadio = document.querySelector('[data-customer-type-toggle]:checked');
        const customerType = customerRadio ? customerRadio.value : 'guest';
        const billingRadio = document.querySelector('[data-billing-type-toggle]:checked');
        const billingType = billingRadio ? billingRadio.value : 'open';

        if (billingType === 'package') {
            const selectedOpt = selectBillingPackage ? selectBillingPackage.selectedOptions[0] : null;
            if (selectedOpt && selectedOpt.value) {
                const regularPrice = Number(selectedOpt.dataset.rate || selectedOpt.dataset.price || 0);
                const memberPrice = Number(selectedOpt.dataset.memberRate || regularPrice);
                const pkgPrice = customerType === 'member' ? memberPrice : regularPrice;
                const pkgDuration = Number(selectedOpt.dataset.duration || 0);
                const pkgName = selectedOpt.dataset.name || 'Paket Waktu';
                modalTariffSubtitle.textContent = `${pkgName} • ${pkgDuration} menit • ${customerType === 'member' ? 'Harga Member' : 'Harga Reguler'}`;
                modalTariffAmount.textContent = formatRupiah(pkgPrice);
                updateMemberDiscountBadge(customerType, regularPrice, memberPrice);
            } else {
                modalTariffSubtitle.textContent = 'Mode Paket Waktu';
                modalTariffAmount.textContent = 'Pilih paket';
                updateMemberDiscountBadge('guest', 0, 0);
            }
            return;
        }

        const activeRate = customerType === 'member' ? currentMemberRate : currentRegularRate;
        updateMemberDiscountBadge(customerType, currentRegularRate, currentMemberRate);
        const rateLabel = customerType === 'member' ? 'Tarif Khusus Member' : 'Tarif Reguler';
        modalTariffSubtitle.textContent = `Open Billing • ${rateLabel}`;
        modalTariffAmount.textContent = `${formatRupiah(activeRate)} / jam`;
    }

    function syncCustomerTypeUI() {
        const checked = document.querySelector('[data-customer-type-toggle]:checked');
        const type = checked ? checked.value : 'guest';
        if (!guestCustomerField || !memberCustomerField || !inputCustomerName || !selectMemberId) return;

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
        updateModalTariffPreview();
    }

    function syncBillingTypeUI() {
        const checked = document.querySelector('[data-billing-type-toggle]:checked');
        const type = checked ? checked.value : 'open';
        if (!openBillingInfo || !packageBillingField || !selectBillingPackage) return;

        if (type === 'package') {
            openBillingInfo.classList.add('d-none');
            packageBillingField.classList.remove('d-none');
            selectBillingPackage.required = true;
        } else {
            openBillingInfo.classList.remove('d-none');
            packageBillingField.classList.add('d-none');
            selectBillingPackage.required = false;
        }
        updateModalTariffPreview();
    }

    document.querySelectorAll('[data-action="open-start-modal"]').forEach((button) => {
        button.addEventListener('click', function () {
            currentCategoryId = this.dataset.categoryId || '';
            currentRegularRate = Number(this.dataset.rate || this.dataset.regularRate || 0);
            currentMemberRate = Number(this.dataset.memberRate || currentRegularRate);

            if (modalComputerId) modalComputerId.value = this.dataset.pcId;
            if (modalPcTitle) modalPcTitle.textContent = this.dataset.pcNumber;
            if (modalCategoryName) modalCategoryName.textContent = this.dataset.categoryName;
            if (modalRegularRate) modalRegularRate.textContent = formatRupiah(currentRegularRate);
            if (modalMemberRate) modalMemberRate.textContent = formatRupiah(currentMemberRate);

            populatePackages(currentCategoryId);
            syncCustomerTypeUI();
            syncBillingTypeUI();
            updateModalTariffPreview();
        });
    });

    document.querySelectorAll('[data-customer-type-toggle]').forEach((radio) => {
        radio.addEventListener('change', syncCustomerTypeUI);
    });
    document.querySelectorAll('[data-billing-type-toggle]').forEach((radio) => {
        radio.addEventListener('change', syncBillingTypeUI);
    });
    if (selectBillingPackage) {
        selectBillingPackage.addEventListener('change', updateModalTariffPreview);
    }

    syncCustomerTypeUI();
    syncBillingTypeUI();

    // Live Rig Timers, Cost Argometer & Progress Bar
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
            const progressEl = card.querySelector('[data-live-progress]');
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

            if (pcCostEl) pcCostEl.textContent = formatRupiah(pcCost);
            if (totalEl) totalEl.textContent = formatRupiah(pcCost + fnbTotal);
        });
    }

    if (liveSessionCards.length > 0) {
        updateLiveSessions();
        setInterval(updateLiveSessions, 1000);
    }
});
