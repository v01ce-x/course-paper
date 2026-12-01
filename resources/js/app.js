document.addEventListener('DOMContentLoaded', () => {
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
                    item.classList.toggle('text-primary', isSelected);
                    item.classList.toggle('font-medium', isSelected);
                    item.classList.toggle('text-neutral-700', !isSelected);
                    item.classList.toggle('hover:bg-gray-50', !isSelected);
                    item.classList.toggle('hover:text-text-main', !isSelected);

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
                toggle.classList.toggle('text-primary', isCustom);
                toggle.classList.toggle('font-medium', isCustom);
                toggle.classList.toggle('border-gray-200', !isCustom);
                toggle.classList.toggle('bg-white', !isCustom);
                toggle.classList.toggle('text-gray-600', !isCustom);
                toggle.classList.toggle('hover:border-gray-300', !isCustom);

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
});
