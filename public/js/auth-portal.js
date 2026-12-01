document.addEventListener('DOMContentLoaded', function () {
    // 1. 1-Click Demo Role Switcher (Login)
    const demoSwitcher = document.getElementById('demoRoleSwitcher');
    const demoButtons = document.querySelectorAll('[data-demo-role]');
    const demoBanner = document.getElementById('demoCredentialBanner');
    const demoBannerText = document.getElementById('demoCredentialText');
    const clearDemoBtn = document.querySelector('[data-action="clear-demo"]');
    const loginEmailInput = document.getElementById('email');
    const loginPasswordInput = document.getElementById('password');
    const defaultBannerText = demoBannerText ? demoBannerText.textContent : '';

    if (demoSwitcher && demoButtons.length > 0 && loginEmailInput && loginPasswordInput) {
        demoButtons.forEach((button) => {
            button.addEventListener('click', function () {
                const roleLabel = this.dataset.demoRole || '';
                const demoEmail = this.dataset.demoEmail || '';
                const demoPassword = this.dataset.demoPassword || '';

                demoButtons.forEach((btn) => {
                    btn.classList.remove('is-active');
                    btn.setAttribute('aria-pressed', 'false');
                });

                this.classList.add('is-active');
                this.setAttribute('aria-pressed', 'true');

                loginEmailInput.value = demoEmail;
                loginPasswordInput.value = demoPassword;
                loginEmailInput.dispatchEvent(new Event('input', { bubbles: true }));
                loginPasswordInput.dispatchEvent(new Event('input', { bubbles: true }));

                if (demoBanner && demoBannerText) {
                    demoBanner.classList.add('is-filled');
                    demoBannerText.textContent = `Kredensial demo ${roleLabel.toUpperCase()} (${demoEmail}) siap digunakan.`;
                }

                if (clearDemoBtn) {
                    clearDemoBtn.classList.remove('d-none');
                }
            });
        });

        if (clearDemoBtn) {
            clearDemoBtn.addEventListener('click', function () {
                loginEmailInput.value = '';
                loginPasswordInput.value = '';
                loginEmailInput.dispatchEvent(new Event('input', { bubbles: true }));
                loginPasswordInput.dispatchEvent(new Event('input', { bubbles: true }));

                demoButtons.forEach((btn) => {
                    btn.classList.remove('is-active');
                    btn.setAttribute('aria-pressed', 'false');
                });

                if (demoBanner && demoBannerText) {
                    demoBanner.classList.remove('is-filled');
                    demoBannerText.textContent = defaultBannerText;
                }

                clearDemoBtn.classList.add('d-none');
                loginEmailInput.focus();
            });
        }
    }

    // 2. Password Visibility Toggle
    document.querySelectorAll('[data-action="toggle-password"]').forEach((button) => {
        button.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const targetInput = targetId ? document.getElementById(targetId) : null;
            const icon = this.querySelector('i');

            if (!targetInput) {
                return;
            }

            const isPassword = targetInput.type === 'password';
            targetInput.type = isPassword ? 'text' : 'password';

            if (icon) {
                if (isPassword) {
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            }

            this.setAttribute('aria-pressed', String(isPassword));
        });
    });

    // 3. Real-Time Password Strength & Match Checker (Register)
    const regPassword = document.getElementById('regPassword');
    const regPasswordConfirm = document.getElementById('regPasswordConfirm');
    const strengthBar = document.getElementById('passwordStrengthBar');
    const strengthLabel = document.getElementById('passwordStrengthLabel');
    const matchStatus = document.getElementById('passwordMatchStatus');

    const widthClasses = ['nz-w-0', 'w-25', 'w-50', 'w-75', 'w-100'];
    const levelClasses = ['is-weak', 'is-fair', 'is-good', 'is-strong'];
    const labelColorClasses = ['text-muted', 'text-danger', 'text-warning', 'text-info', 'text-success'];

    function evaluateStrength(value) {
        if (!value) {
            return {
                width: 'nz-w-0',
                level: '',
                textClass: 'text-muted',
                text: 'Kekuatan sandi: belum diisi (minimal 8 karakter)',
            };
        }

        let score = 0;
        if (value.length >= 8) score += 1;
        if (value.length >= 12) score += 1;
        if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score += 1;
        if (/\d/.test(value)) score += 1;
        if (/[^A-Za-z0-9]/.test(value)) score += 1;

        if (value.length < 8 || score <= 1) {
            return {
                width: 'w-25',
                level: 'is-weak',
                textClass: 'text-danger',
                text: 'Kekuatan sandi: Lemah (minimal 8 karakter & kombinasi huruf/angka)',
            };
        }

        if (score === 2) {
            return {
                width: 'w-50',
                level: 'is-fair',
                textClass: 'text-warning',
                text: 'Kekuatan sandi: Cukup (tambahkan huruf besar, angka, atau simbol)',
            };
        }

        if (score === 3 || score === 4) {
            return {
                width: 'w-75',
                level: 'is-good',
                textClass: 'text-info',
                text: 'Kekuatan sandi: Baik (sandi sudah memenuhi standar aman)',
            };
        }

        return {
            width: 'w-100',
            level: 'is-strong',
            textClass: 'text-success',
            text: 'Kekuatan sandi: Sangat Kuat (proteksi akun optimal)',
        };
    }

    function updatePasswordMatch() {
        if (!regPassword || !regPasswordConfirm || !matchStatus) {
            return;
        }

        const confirmVal = regPasswordConfirm.value;
        matchStatus.classList.remove('text-muted', 'text-success', 'text-danger');

        if (!confirmVal) {
            matchStatus.textContent = '';
            return;
        }

        if (confirmVal === regPassword.value) {
            matchStatus.classList.add('text-success');
            matchStatus.textContent = 'Konfirmasi password cocok.';
        } else {
            matchStatus.classList.add('text-danger');
            matchStatus.textContent = 'Konfirmasi password belum cocok.';
        }
    }

    if (regPassword && strengthBar && strengthLabel) {
        regPassword.addEventListener('input', function () {
            const result = evaluateStrength(this.value);

            strengthBar.classList.remove(...widthClasses, ...levelClasses);
            strengthBar.classList.add(result.width);
            if (result.level) {
                strengthBar.classList.add(result.level);
            }

            strengthLabel.classList.remove(...labelColorClasses);
            strengthLabel.classList.add(result.textClass);
            strengthLabel.textContent = result.text;

            updatePasswordMatch();
        });
    }

    if (regPasswordConfirm) {
        regPasswordConfirm.addEventListener('input', updatePasswordMatch);
    }

    // 4. Submit Loading Guard
    document.querySelectorAll('[data-auth-form]').forEach((form) => {
        form.addEventListener('submit', function (event) {
            const submitButton = form.querySelector('[data-submit-btn]');
            if (!submitButton) {
                return;
            }

            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';
            submitButton.disabled = true;

            const loadingText = submitButton.dataset.loadingText || 'MEMPROSES...';
            submitButton.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>${loadingText}</span>`;
        });
    });
});
