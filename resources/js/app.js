(() => {
    let initialized = false;
    let announcer = null;
    let announceTimer = null;
    let announcedField = null;
    const flagged = new WeakSet();
    const announced = new WeakSet();
    const dirtyState = new WeakMap();
    const supportsUserInvalid = typeof CSS !== 'undefined' && CSS.supports?.('selector(:user-invalid)');

    function ensureAnnouncer() {
        if (announcer && document.body.contains(announcer)) {
            return announcer;
        }
        announcer = document.getElementById('a11y-form-announcer');
        if (!announcer) {
            announcer = document.createElement('div');
            announcer.id = 'a11y-form-announcer';
            announcer.setAttribute('aria-live', 'polite');
            announcer.className = 'visually-hidden';
            document.body.append(announcer);
        }
        return announcer;
    }

    function linkError(input, shown) {
        const errorId = input.dataset.error;
        if (!errorId) return;
        const ids = (input.getAttribute('aria-describedby') || '')
            .split(/\s+/)
            .filter((id) => id && id !== errorId);
        if (shown) ids.push(errorId);
        if (ids.length) input.setAttribute('aria-describedby', ids.join(' '));
        else input.removeAttribute('aria-describedby');
    }

    function buildClientErrorMessage(input) {
        if (input.validity.customError && input.validationMessage) {
            return input.validationMessage;
        }
        if (input.validity.valueMissing) {
            return input.dataset.msgRequired || 'Kolom ini wajib diisi.';
        }
        if (input.validity.typeMismatch && input.type === 'email') {
            return input.dataset.msgType || 'Masukkan format email yang valid, contoh: nama@domain.com.';
        }
        if (input.validity.tooShort) {
            return input.dataset.msgMinlength || `Password minimal ${input.minLength} karakter.`;
        }
        return input.validationMessage || 'Nilai yang dimasukkan belum sesuai.';
    }

    function validateMatchField(input) {
        const targetId = input.dataset.matchField;
        if (!targetId) return;
        const target = document.getElementById(targetId);
        if (!target) return;

        if (input.value !== '' && input.value !== target.value) {
            input.setCustomValidity(input.dataset.msgMismatch || 'Ulangi password harus sama dengan password.');
        } else {
            input.setCustomValidity('');
        }
    }

    function announceFieldError(input) {
        const errorEl = document.getElementById(input.dataset.error || '');
        if (!errorEl) return;
        const label = input.labels?.[0]?.textContent?.trim();
        const prefix = label ? `${label}: ` : '';
        const live = ensureAnnouncer();
        clearTimeout(announceTimer);
        live.textContent = '';
        announcedField = input;
        announceTimer = setTimeout(() => {
            live.textContent = prefix + errorEl.textContent.trim();
        }, 400);
    }

    function syncFieldAria(input, announce = false) {
        if (!input.matches?.('.auth-input')) return;
        validateMatchField(input);

        const isInvalid = supportsUserInvalid
            ? input.matches(':user-invalid') || input.classList.contains('user-invalid-fallback')
            : input.classList.contains('user-invalid-fallback');
        const errorEl = document.getElementById(input.dataset.error || '');
        const hasServerError = input.getAttribute('data-server-invalid') === 'true';

        if (isInvalid && !input.validity.valid) {
            if (errorEl) {
                const textEl = errorEl.querySelector('[data-error-text]') || errorEl;
                textEl.textContent = buildClientErrorMessage(input);
                errorEl.removeAttribute('data-server-error');
            }
            if (announce && !announced.has(input)) {
                announceFieldError(input);
                announced.add(input);
            }
            input.setAttribute('aria-invalid', 'true');
            linkError(input, true);
            flagged.add(input);
        } else if (!hasServerError && (flagged.has(input) || input.getAttribute('aria-invalid') !== 'true')) {
            input.classList.remove('user-invalid-fallback');
            if (errorEl) {
                const textEl = errorEl.querySelector('[data-error-text]') || errorEl;
                textEl.textContent = '';
                errorEl.removeAttribute('data-server-error');
            }
            input.setAttribute('aria-invalid', 'false');
            linkError(input, false);
            flagged.delete(input);
            announced.delete(input);
            if (announcedField === input && announcer) {
                clearTimeout(announceTimer);
                announcer.textContent = '';
            }
        }
    }

    function initAuthFields() {
        document.querySelectorAll('[data-auth-form]').forEach((form) => {
            form.setAttribute('novalidate', '');
            const submitBtn = form.querySelector('[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = false;
                if (submitBtn.dataset.originalLabel) {
                    submitBtn.textContent = submitBtn.dataset.originalLabel;
                }
            }
        });

        document.querySelectorAll('.auth-input').forEach((input) => {
            if (!input.hasAttribute('aria-invalid')) {
                input.setAttribute('aria-invalid', 'false');
            }
        });
    }

    function setActiveTab(tab) {
        const tablist = tab.closest('[role="tablist"]');
        if (!tablist) return;
        const tabs = [...tablist.querySelectorAll('[role="tab"]')];

        tabs.forEach((item) => {
            const selected = item === tab;
            item.setAttribute('aria-selected', selected ? 'true' : 'false');
            item.setAttribute('tabindex', selected ? '0' : '-1');

            const panelId = item.getAttribute('aria-controls');
            const panel = panelId ? document.getElementById(panelId) : null;
            if (panel) {
                panel.hidden = !selected;
            }
        });
    }

    function closeMobileMenu(returnFocus = false) {
        const toggle = document.querySelector('[data-mobile-menu-toggle]');
        const menu = document.querySelector('[data-mobile-menu]');
        if (!toggle || !menu || menu.hidden) return;
        menu.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        if (returnFocus) {
            toggle.focus();
        }
    }

    function bindGlobalEvents() {
        if (initialized) return;
        initialized = true;

        document.addEventListener('click', (event) => {
            const mobileToggle = event.target.closest('[data-mobile-menu-toggle]');
            if (mobileToggle) {
                const menu = document.querySelector('[data-mobile-menu]');
                if (!menu) return;
                const willOpen = menu.hidden;
                menu.hidden = !willOpen;
                mobileToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                if (willOpen) {
                    const firstLink = menu.querySelector('a, button');
                    firstLink?.focus();
                }
                return;
            }

            if (event.target.closest('[data-mobile-menu] a')) {
                closeMobileMenu(false);
                return;
            }

            const tab = event.target.closest('[role="tab"][data-auth-tab]');
            if (tab) {
                setActiveTab(tab);
                return;
            }

            const toggleBtn = event.target.closest('[data-password-toggle]');
            if (toggleBtn) {
                const targetId = toggleBtn.getAttribute('aria-controls');
                const input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;

                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                toggleBtn.setAttribute('aria-pressed', show ? 'true' : 'false');
                toggleBtn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');

                const showIcon = toggleBtn.querySelector('[data-icon-show]');
                const hideIcon = toggleBtn.querySelector('[data-icon-hide]');
                if (showIcon && hideIcon) {
                    showIcon.classList.toggle('hidden', show);
                    hideIcon.classList.toggle('hidden', !show);
                }
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMobileMenu(true);
                return;
            }

            const tab = event.target.closest?.('[role="tab"][data-auth-tab]');
            if (!tab) return;
            const tablist = tab.closest('[role="tablist"]');
            if (!tablist) return;
            const tabs = [...tablist.querySelectorAll('[role="tab"]')];
            const index = tabs.indexOf(tab);
            if (index === -1) return;

            let nextIndex = null;
            if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
            else if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
            else if (event.key === 'Home') nextIndex = 0;
            else if (event.key === 'End') nextIndex = tabs.length - 1;

            if (nextIndex !== null) {
                event.preventDefault();
                setActiveTab(tabs[nextIndex]);
                tabs[nextIndex].focus();
            }
        });

        document.addEventListener('input', (event) => {
            const input = event.target;
            if (!input.matches?.('.auth-input')) return;

            input.removeAttribute('data-server-invalid');
            const errorEl = document.getElementById(input.dataset.error || '');
            if (errorEl?.hasAttribute('data-server-error')) {
                errorEl.removeAttribute('data-server-error');
                const textEl = errorEl.querySelector('[data-error-text]') || errorEl;
                textEl.textContent = '';
            }

            if (input.id) {
                document.querySelectorAll(`[data-match-field="${input.id}"]`).forEach((dependent) => {
                    validateMatchField(dependent);
                    if (flagged.has(dependent)) {
                        syncFieldAria(dependent, false);
                    }
                });
            }

            const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
            state.hasInteracted = true;
            dirtyState.set(input, state);
            validateMatchField(input);
            if (state.hasBlurred) {
                input.classList.toggle('user-invalid-fallback', !input.validity.valid);
            }

            syncFieldAria(input, false);
        });

        document.addEventListener(
            'blur',
            (event) => {
                const input = event.target;
                if (!input.matches?.('.auth-input')) return;
                validateMatchField(input);

                const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
                state.hasBlurred = true;
                dirtyState.set(input, state);
                if (state.hasInteracted || input.value !== '') {
                    input.classList.toggle('user-invalid-fallback', !input.validity.valid);
                }

                syncFieldAria(input, true);
            },
            true,
        );

        document.addEventListener(
            'invalid',
            (event) => {
                const input = event.target;
                if (!input.matches?.('.auth-input')) return;

                dirtyState.set(input, { hasInteracted: true, hasBlurred: true });
                input.classList.add('user-invalid-fallback');
                announced.add(input);
                syncFieldAria(input, false);
            },
            true,
        );

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!form.matches?.('[data-auth-form]')) return;

            form.querySelectorAll('[data-match-field]').forEach((input) => validateMatchField(input));
            if (!form.checkValidity()) {
                event.preventDefault();
                form.querySelectorAll('.auth-input').forEach((input) => {
                    validateMatchField(input);
                    if (!input.validity.valid) {
                        dirtyState.set(input, { hasInteracted: true, hasBlurred: true });
                        input.classList.add('user-invalid-fallback');
                    }
                    syncFieldAria(input, false);
                });
                const firstInvalid = form.querySelector('.auth-input:invalid');
                firstInvalid?.focus();
                return;
            }

            const submitBtn = form.querySelector('[type="submit"]');
            if (submitBtn) {
                if (!submitBtn.dataset.originalLabel) {
                    submitBtn.dataset.originalLabel = submitBtn.textContent.trim();
                }
                submitBtn.disabled = true;
                submitBtn.textContent = submitBtn.dataset.loadingLabel || 'Memproses...';
            }
        });

        window.addEventListener('pageshow', initAuthFields);
        document.addEventListener('livewire:navigated', initAuthFields);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            bindGlobalEvents();
            initAuthFields();
        });
    } else {
        bindGlobalEvents();
        initAuthFields();
    }
})();
