document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const themeButtons = document.querySelectorAll('[data-theme-toggle]');
    const themeLabels = document.querySelectorAll('[data-theme-label]');

    const syncThemeUi = () => {
        const isLight = root.dataset.theme === 'light';
        themeLabels.forEach((label) => {
            label.textContent = isLight ? 'Темна тема' : 'Світла тема';
        });
        themeButtons.forEach((button) => {
            button.setAttribute('aria-pressed', isLight ? 'true' : 'false');
        });
    };

    themeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const next = root.dataset.theme === 'light' ? 'dark' : 'light';
            root.dataset.theme = next;
            try {
                localStorage.setItem('wot-theme', next);
            } catch (error) {
                // Ignore storage errors in private mode.
            }
            syncThemeUi();
        });
    });

    syncThemeUi();

    const menuBtn = document.querySelector('[data-mobile-menu-button]');
    const menu = document.querySelector('[data-mobile-menu]');
    if (menuBtn && menu) {
        menuBtn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            menuBtn.setAttribute('aria-expanded', menu.classList.contains('hidden') ? 'false' : 'true');
        });
    }

    document.querySelectorAll('[data-tabs]').forEach((tabs) => {
        const buttons = Array.from(tabs.querySelectorAll('[data-tab-button]')).filter((btn) => btn.closest('[data-tabs]') === tabs);
        const panels = Array.from(tabs.querySelectorAll('[data-tab-panel]')).filter((panel) => panel.closest('[data-tabs]') === tabs);

        const activate = (button) => {
            const target = button.dataset.tabButton;
            buttons.forEach((b) => {
                b.classList.remove('bg-orange-500/20', 'text-orange-200', 'border-orange-500/50');
                b.classList.add('text-zinc-300', 'border-line/70');
            });
            button.classList.add('bg-orange-500/20', 'text-orange-200', 'border-orange-500/50');
            button.classList.remove('text-zinc-300', 'border-line/70');
            panels.forEach((p) => p.classList.toggle('hidden', p.dataset.tabPanel !== target));
        };

        buttons.forEach((btn) => btn.addEventListener('click', () => activate(btn)));
    });

    document.querySelectorAll('[data-filter-root]').forEach((root) => {
        const buttons = root.querySelectorAll('[data-filter-key]');
        const items = root.querySelectorAll('[data-filter-item]');
        const countEl = root.querySelector('[data-filter-count]');
        const emptyEl = root.querySelector('[data-filter-empty]');
        const state = {};

        const apply = () => {
            let visible = 0;
            items.forEach((item) => {
                const show = Object.entries(state).every(([key, value]) => value === 'all' || item.dataset[key] === value);
                item.classList.toggle('hidden', !show);
                if (show) visible += 1;
            });
            if (countEl) countEl.textContent = visible;
            if (emptyEl) emptyEl.classList.toggle('hidden', visible !== 0);
        };

        const setKey = (key, value) => {
            state[key] = value;
            root.querySelectorAll('[data-filter-key="' + key + '"]').forEach((b) => {
                b.classList.toggle('filter-btn-active', b.dataset.filterValue === value);
            });
        };

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                setKey(btn.dataset.filterKey, btn.dataset.filterValue);
                apply();
            });
        });

        const reset = root.querySelector('[data-filter-reset]');
        if (reset) {
            reset.addEventListener('click', () => {
                buttons.forEach((btn) => setKey(btn.dataset.filterKey, 'all'));
                apply();
            });
        }

        apply();
    });

    const accountTypes = document.querySelectorAll('[data-account-type]');
    const adminCodeField = document.querySelector('[data-admin-code]');
    const syncAccountType = () => {
        if (!adminCodeField) return;
        const selected = document.querySelector('[data-account-type]:checked');
        const isAdmin = selected && selected.value === 'admin';
        adminCodeField.classList.toggle('hidden', !isAdmin);
        const input = adminCodeField.querySelector('input');
        if (input) {
            input.required = isAdmin;
            if (!isAdmin) input.value = '';
        }
    };
    accountTypes.forEach((radio) => radio.addEventListener('change', syncAccountType));
    syncAccountType();

    const orderDialog = document.querySelector('[data-order-dialog]');
    const orderForm = document.querySelector('[data-order-form]');

    if (orderDialog && orderForm) {
        const packageMap = JSON.parse(orderForm.dataset.orderPackages || '{}');
        const typeSelect = orderForm.querySelector('[name="box_type"]');
        const quantitySelect = orderForm.querySelector('[name="quantity"]');
        const summary = orderDialog.querySelector('[data-order-summary]');
        const shopLink = orderDialog.querySelector('[data-order-shop-link]');
        const oldType = orderForm.dataset.oldType;
        const oldQuantity = orderForm.dataset.oldQuantity;

        const buildQuantities = (preferred) => {
            const pkg = packageMap[typeSelect.value];
            if (!pkg) return;

            quantitySelect.innerHTML = '';
            Object.entries(pkg.quantities).forEach(([quantity, details]) => {
                const option = document.createElement('option');
                option.value = quantity;
                option.textContent = quantity + ' коробок · знижка −' + details.discount + '%';
                option.dataset.url = details.url;
                option.dataset.discount = details.discount;
                quantitySelect.appendChild(option);
            });

            if (preferred && pkg.quantities[preferred]) {
                quantitySelect.value = preferred;
            }
        };

        const syncOrderSummary = () => {
            const pkg = packageMap[typeSelect.value];
            const option = quantitySelect.selectedOptions[0];
            if (!pkg || !option) return;

            summary.textContent = pkg.label + ' · ' + option.value + ' коробок · знижка −' + option.dataset.discount + '%';
            if (shopLink && option.dataset.url) {
                shopLink.href = option.dataset.url;
            }
        };

        document.querySelectorAll('[data-order-open]').forEach((button) => {
            button.addEventListener('click', () => {
                typeSelect.value = button.dataset.orderType || 'all-four';
                buildQuantities(button.dataset.orderQuantity);
                syncOrderSummary();

                if (typeof orderDialog.showModal === 'function') {
                    orderDialog.showModal();
                } else {
                    orderDialog.setAttribute('open', 'open');
                }
            });
        });

        typeSelect.addEventListener('change', () => {
            buildQuantities();
            syncOrderSummary();
        });
        quantitySelect.addEventListener('change', syncOrderSummary);

        orderDialog.querySelectorAll('[data-order-close]').forEach((button) => {
            button.addEventListener('click', () => orderDialog.close());
        });

        orderDialog.addEventListener('click', (event) => {
            if (event.target === orderDialog) {
                orderDialog.close();
            }
        });

        if (orderForm.dataset.autoopen === '1') {
            typeSelect.value = oldType || 'all-four';
            buildQuantities(oldQuantity);
            syncOrderSummary();
            if (typeof orderDialog.showModal === 'function') {
                orderDialog.showModal();
            } else {
                orderDialog.setAttribute('open', 'open');
            }
        }
    }

    const reveal = () => {
        document.querySelectorAll('[data-count]').forEach((el) => {
            if (el.dataset.done) return;
            const rect = el.getBoundingClientRect();
            if (rect.top > window.innerHeight) return;
            el.dataset.done = '1';
            const target = parseInt(el.dataset.count, 10) || 0;
            let current = 0;
            const step = Math.max(1, Math.ceil(target / 40));
            const timer = setInterval(() => {
                current += step;
                if (current >= target) { current = target; clearInterval(timer); }
                el.textContent = current.toLocaleString('uk-UA');
            }, 25);
        });
    };
    reveal();
    window.addEventListener('scroll', reveal, { passive: true });
});
