document.addEventListener('DOMContentLoaded', function () {
    // 1. Instant Multi-Criteria Table Filter
    const consoleContainers = document.querySelectorAll('[data-console-wrapper]');

    function setupConsoleFilter(scopeEl) {
        const searchInput = scopeEl.querySelector('[data-table-search]');
        const filterButtons = scopeEl.querySelectorAll('[data-table-filter]');
        const rows = scopeEl.querySelectorAll('[data-console-row]');
        const countBadge = scopeEl.querySelector('[data-table-count]');
        const emptyRow = scopeEl.querySelector('[data-table-empty]');
        const resetBtn = scopeEl.querySelector('[data-action="reset-console-filter"]');

        if (rows.length === 0) {
            if (countBadge) {
                countBadge.textContent = '0 tampil';
            }
            return;
        }

        let activeFilter = 'all';

        function applyFilters() {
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
                countBadge.textContent = `${visibleCount} / ${rows.length} data`;
            }

            if (emptyRow) {
                emptyRow.classList.toggle('d-none', visibleCount > 0);
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        filterButtons.forEach((button) => {
            button.addEventListener('click', function () {
                activeFilter = this.dataset.tableFilter || 'all';
                filterButtons.forEach((btn) => btn.classList.remove('is-active'));
                this.classList.add('is-active');
                applyFilters();
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                activeFilter = 'all';
                if (searchInput) searchInput.value = '';
                filterButtons.forEach((btn) => {
                    btn.classList.toggle('is-active', btn.dataset.tableFilter === 'all');
                });
                applyFilters();
            });
        }

        applyFilters();
    }

    if (consoleContainers.length > 0) {
        consoleContainers.forEach(setupConsoleFilter);
    } else if (document.querySelector('[data-console-row]')) {
        setupConsoleFilter(document);
    }

    // 2. Financial Date Preset Controller (Local Time YYYY-MM-DD)
    const datePresetButtons = document.querySelectorAll('[data-date-preset]');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    function formatLocalDate(dateObj) {
        const year = dateObj.getFullYear();
        const month = String(dateObj.getMonth() + 1).padStart(2, '0');
        const day = String(dateObj.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    if (datePresetButtons.length > 0 && startDateInput && endDateInput) {
        datePresetButtons.forEach((button) => {
            button.addEventListener('click', function () {
                const preset = this.dataset.datePreset;
                const now = new Date();
                let startDate = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                let endDate = new Date(now.getFullYear(), now.getMonth(), now.getDate());

                if (preset === '7days') {
                    startDate.setDate(startDate.getDate() - 6);
                } else if (preset === 'month') {
                    startDate = new Date(now.getFullYear(), now.getMonth(), 1);
                } else if (preset === 'last_month') {
                    startDate = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                    endDate = new Date(now.getFullYear(), now.getMonth(), 0);
                }

                startDateInput.value = formatLocalDate(startDate);
                endDateInput.value = formatLocalDate(endDate);

                datePresetButtons.forEach((btn) => btn.classList.remove('is-active'));
                this.classList.add('is-active');
            });
        });
    }

    // 3. Unified Delete Confirmation
    document.querySelectorAll('[data-confirm-message]').forEach((form) => {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(this.dataset.confirmMessage)) {
                event.preventDefault();
            }
        });
    });

    // 4. Unified Delete Confirmation Modal Populator
    document.querySelectorAll('[data-delete-modal]').forEach((modal) => {
        modal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const form = modal.querySelector('[data-delete-form]');
            const nameEl = modal.querySelector('[data-delete-name]');
            const action = trigger.dataset.action || '';
            const label = trigger.dataset.name || trigger.dataset.number || '';

            if (form && action) {
                form.setAttribute('action', action);
            }
            if (nameEl) {
                nameEl.textContent = label;
            }
        });
    });

    // 5. Password Visibility Toggle (Operator & Member Create/Edit)
    document.querySelectorAll('[data-action="toggle-password"]').forEach((button) => {
        button.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const targetInput = targetId ? document.getElementById(targetId) : null;
            const icon = this.querySelector('i');

            if (!targetInput) return;

            const isPassword = targetInput.type === 'password';
            targetInput.type = isPassword ? 'text' : 'password';

            if (icon) {
                if (isPassword) {
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            }
        });
    });

    // 6. Billing Package Duration Shortcut & Price Preview (Create/Edit)
    const durationInput = document.getElementById('duration_minutes');
    const durationPreview = document.getElementById('duration_preview');
    const priceInput = document.getElementById('price');
    const pricePreview = document.getElementById('price_preview');
    const categorySelect = document.getElementById('pc_category_id');

    if (durationInput && durationPreview && priceInput && pricePreview && categorySelect) {
        function getHourlyRate() {
            const opt = categorySelect.options[categorySelect.selectedIndex];
            return opt ? Number.parseInt(opt.dataset.rate || '0', 10) : 0;
        }

        function updatePricePreview() {
            const mins = Number.parseInt(durationInput.value, 10);
            const price = Number.parseInt(priceInput.value, 10);
            const rate = getHourlyRate();

            if (!mins || !rate) {
                pricePreview.textContent = '';
                return;
            }

            const regularCost = Math.round((mins / 60) * rate);
            if (!price) {
                pricePreview.className = 'form-text text-secondary mt-1';
                pricePreview.textContent = 'Tarif reguler untuk durasi ini: Rp ' + regularCost.toLocaleString('id-ID');
                return;
            }

            const saving = regularCost - price;
            if (saving > 0) {
                pricePreview.className = 'form-text text-success fw-semibold mt-1';
                pricePreview.textContent = 'Hemat Rp ' + saving.toLocaleString('id-ID') + ' dibanding tarif reguler (Rp ' + regularCost.toLocaleString('id-ID') + ')';
            } else if (saving < 0) {
                pricePreview.className = 'form-text text-danger mt-1';
                pricePreview.textContent = 'Harga paket lebih mahal Rp ' + Math.abs(saving).toLocaleString('id-ID') + ' dari tarif reguler (Rp ' + regularCost.toLocaleString('id-ID') + ')';
            } else {
                pricePreview.className = 'form-text text-secondary mt-1';
                pricePreview.textContent = 'Sama dengan tarif reguler (Rp ' + regularCost.toLocaleString('id-ID') + ')';
            }
        }

        function updateDurationPreview() {
            const mins = Number.parseInt(durationInput.value, 10);
            if (!mins || mins < 1) {
                durationPreview.textContent = '';
                updatePricePreview();
                return;
            }

            const hours = Math.floor(mins / 60);
            const rem = mins % 60;
            let label = `${mins} menit`;
            if (hours > 0 && rem === 0) {
                label += ` = ${hours} jam`;
            } else if (hours > 0) {
                label += ` = ${hours} jam ${rem} menit`;
            }
            durationPreview.textContent = 'Durasi terkonversi: ' + label;
            updatePricePreview();
        }

        document.querySelectorAll('[data-duration-minutes]').forEach((btn) => {
            btn.addEventListener('click', function () {
                durationInput.value = this.dataset.durationMinutes || '';
                updateDurationPreview();
            });
        });

        durationInput.addEventListener('input', updateDurationPreview);
        priceInput.addEventListener('input', updatePricePreview);
        categorySelect.addEventListener('change', updatePricePreview);

        updateDurationPreview();
    }
});
