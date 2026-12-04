const THEME_STORAGE_KEY = 'theme';

function getCurrentTheme() {
    const saved = localStorage.getItem(THEME_STORAGE_KEY);
    if (saved === 'dark' || saved === 'light') {
        return saved;
    }

    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function updateThemeControls(theme) {
    const isDark = theme === 'dark';

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(isDark));
        button.setAttribute(
            'aria-label',
            isDark ? 'Переключить на светлую тему' : 'Переключить на тёмную тему'
        );
        button.setAttribute(
            'title',
            isDark ? 'Включить светлую тему' : 'Включить тёмную тему'
        );

        const sunIcon = button.querySelector('[data-theme-icon="sun"]');
        const moonIcon = button.querySelector('[data-theme-icon="moon"]');
        if (sunIcon) sunIcon.classList.toggle('hidden', !isDark);
        if (moonIcon) moonIcon.classList.toggle('hidden', isDark);
    });

    document.querySelectorAll('[data-theme-set]').forEach((button) => {
        const isActive = button.dataset.themeSet === theme;
        button.setAttribute('aria-pressed', String(isActive));

        button.classList.toggle('border-primary', isActive);
        button.classList.toggle('bg-primary', isActive);
        button.classList.toggle('text-white', isActive);

        button.classList.toggle('border-gray-200', !isActive);
        button.classList.toggle('dark:border-neutral-700', !isActive);
        button.classList.toggle('bg-white', !isActive);
        button.classList.toggle('dark:bg-neutral-800', !isActive);
        button.classList.toggle('text-neutral-700', !isActive);
        button.classList.toggle('dark:text-neutral-200', !isActive);
        button.classList.toggle('hover:border-gray-300', !isActive);
        button.classList.toggle('dark:hover:border-neutral-600', !isActive);
    });
}

function applyTheme(theme, persist = true) {
    const normalized = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.classList.toggle('dark', normalized === 'dark');
    document.documentElement.dataset.theme = normalized;

    if (persist) {
        localStorage.setItem(THEME_STORAGE_KEY, normalized);
    }

    updateThemeControls(normalized);
}

function initThemeSwitcher() {
    applyTheme(getCurrentTheme(), false);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            applyTheme(nextTheme);
        });
    });

    document.querySelectorAll('[data-theme-set]').forEach((button) => {
        button.addEventListener('click', () => {
            applyTheme(button.dataset.themeSet);
        });
    });

    window.addEventListener('storage', (event) => {
        if (event.key === THEME_STORAGE_KEY && (event.newValue === 'dark' || event.newValue === 'light')) {
            applyTheme(event.newValue, false);
        }
    });

    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    mediaQuery.addEventListener('change', (event) => {
        const saved = localStorage.getItem(THEME_STORAGE_KEY);
        if (saved !== 'dark' && saved !== 'light') {
            applyTheme(event.matches ? 'dark' : 'light', false);
        }
    });
}

function initSortDropdowns() {
    const dropdowns = document.querySelectorAll('[data-sort-dropdown]');

    if (!dropdowns.length) {
        return;
    }

    const closeDropdown = (dropdown) => {
        const toggle = dropdown.querySelector('[data-sort-toggle]');
        const menu = dropdown.querySelector('[data-sort-menu]');
        const chevron = dropdown.querySelector('[data-sort-chevron]');

        if (menu) menu.classList.add('hidden');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.classList.remove('rotate-180');
    };

    const closeAll = (except = null) => {
        dropdowns.forEach((dropdown) => {
            if (dropdown !== except) {
                closeDropdown(dropdown);
            }
        });
    };

    dropdowns.forEach((dropdown) => {
        const toggle = dropdown.querySelector('[data-sort-toggle]');
        const menu = dropdown.querySelector('[data-sort-menu]');
        const chevron = dropdown.querySelector('[data-sort-chevron]');
        const currentLabel = dropdown.querySelector('[data-sort-current]');
        const options = dropdown.querySelectorAll('[data-sort-option]');

        if (!toggle || !menu) {
            return;
        }

        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isHidden = menu.classList.contains('hidden');

            closeAll(dropdown);

            if (isHidden) {
                menu.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
                if (chevron) chevron.classList.add('rotate-180');
            } else {
                closeDropdown(dropdown);
            }
        });

        options.forEach((option) => {
            option.addEventListener('click', () => {
                const value = option.dataset.sortOption;
                const label = option.dataset.sortLabel || 'Сортировка';

                options.forEach((item) => {
                    const isSelected = item === option;
                    const check = item.querySelector('[data-sort-check]');

                    item.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                    item.classList.toggle('bg-primary-light', isSelected);
                    item.classList.toggle('dark:bg-primary/20', isSelected);
                    item.classList.toggle('text-primary', isSelected);
                    item.classList.toggle('dark:text-[#A99BFF]', isSelected);
                    item.classList.toggle('font-medium', isSelected);
                    item.classList.toggle('text-neutral-700', !isSelected);
                    item.classList.toggle('dark:text-neutral-200', !isSelected);
                    item.classList.toggle('hover:bg-gray-50', !isSelected);
                    item.classList.toggle('dark:hover:bg-neutral-800', !isSelected);
                    item.classList.toggle('hover:text-text-main', !isSelected);
                    item.classList.toggle('dark:hover:text-white', !isSelected);

                    if (check) {
                        check.classList.toggle('hidden', !isSelected);
                    }
                });

                if (currentLabel) {
                    currentLabel.textContent = value === 'default' ? 'Сортировка' : label;
                }

                const isCustom = value !== 'default';
                toggle.classList.toggle('border-primary', isCustom);
                toggle.classList.toggle('bg-primary-light/50', isCustom);
                toggle.classList.toggle('dark:bg-primary/20', isCustom);
                toggle.classList.toggle('text-primary', isCustom);
                toggle.classList.toggle('dark:text-[#A99BFF]', isCustom);
                toggle.classList.toggle('font-medium', isCustom);
                toggle.classList.toggle('border-gray-200', !isCustom);
                toggle.classList.toggle('dark:border-neutral-700', !isCustom);
                toggle.classList.toggle('bg-white', !isCustom);
                toggle.classList.toggle('dark:bg-[#161926]', !isCustom);
                toggle.classList.toggle('text-gray-600', !isCustom);
                toggle.classList.toggle('dark:text-neutral-300', !isCustom);
                toggle.classList.toggle('hover:border-gray-300', !isCustom);
                toggle.classList.toggle('dark:hover:border-neutral-600', !isCustom);

                closeDropdown(dropdown);
            });
        });
    });

    document.addEventListener('click', (event) => {
        dropdowns.forEach((dropdown) => {
            if (!dropdown.contains(event.target)) {
                closeDropdown(dropdown);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            dropdowns.forEach((dropdown) => {
                const menu = dropdown.querySelector('[data-sort-menu]');
                const toggle = dropdown.querySelector('[data-sort-toggle]');
                const wasOpen = menu && !menu.classList.contains('hidden');

                closeDropdown(dropdown);

                if (wasOpen && toggle) {
                    toggle.focus();
                }
            });
        }
    });
}

function initMobileMenu() {
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    const menu = document.getElementById('mobile-menu');

    if (!toggle || !menu) {
        return;
    }

    const openIcon = toggle.querySelector('[data-menu-icon="open"]');
    const closeIcon = toggle.querySelector('[data-menu-icon="close"]');

    const setOpen = (isOpen) => {
        menu.classList.toggle('hidden', !isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Закрыть меню' : 'Открыть меню');
        if (openIcon) openIcon.classList.toggle('hidden', isOpen);
        if (closeIcon) closeIcon.classList.toggle('hidden', !isOpen);
    };

    toggle.addEventListener('click', (event) => {
        event.stopPropagation();
        setOpen(menu.classList.contains('hidden'));
    });

    document.addEventListener('click', (event) => {
        if (!menu.classList.contains('hidden') && !menu.contains(event.target) && !toggle.contains(event.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.classList.contains('hidden')) {
            setOpen(false);
            toggle.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768 && !menu.classList.contains('hidden')) {
            setOpen(false);
        }
    });
}

function initCatalogFiltersToggle() {
    const toggle = document.querySelector('[data-filters-toggle]');
    const panel = document.querySelector('[data-filters-panel]');
    const chevron = document.querySelector('[data-filters-chevron]');

    if (!toggle || !panel) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isHidden = panel.classList.contains('hidden');
        panel.classList.toggle('hidden', !isHidden);
        panel.classList.toggle('flex', isHidden);
        toggle.setAttribute('aria-expanded', String(isHidden));
        if (chevron) chevron.classList.toggle('rotate-180', isHidden);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initThemeSwitcher();
    initSortDropdowns();
    initMobileMenu();
    initCatalogFiltersToggle();
});
