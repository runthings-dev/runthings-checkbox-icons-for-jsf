(() => {
    const filterSelector = '.jet-checkboxes-list[data-smart-filter="checkboxes"][data-filter-id]';
    const itemSelector = '.jet-checkboxes-list__item';
    const dataSelector = 'template[data-runthings-checkbox-icons]';
    const iconClass = 'runthings-jsf-checkbox-icon';
    const filterIcons = new Map();
    const renderedIcons = new WeakMap();
    const rowTermClasses = new WeakMap();

    function readIconData(marker) {
        const id = marker.dataset.runthingsCheckboxIcons;
        const { placement, icons } = JSON.parse(marker.dataset.icons);
        const current = filterIcons.get(id);

        filterIcons.set(id, {
            placement,
            icons: { ...current?.icons, ...icons },
        });
    }

    function renderItem(item) {
        const filter = item.closest(filterSelector);
        const data = filterIcons.get(filter?.dataset.filterId);
        if (!data) {
            return;
        }

        const input = item.querySelector('.jet-checkboxes-list__input');
        const row = item.closest('.jet-checkboxes-list__row');
        if (row) {
            const termId = input?.value;
            const termClass = /^[1-9][0-9]*$/.test(termId) ? `runthings-jsf-checkbox-term-${termId}` : null;
            const previousClass = rowTermClasses.get(row);

            if (previousClass && previousClass !== termClass) {
                row.classList.remove(previousClass);
                rowTermClasses.delete(row);
            }
            if (termClass) {
                row.classList.add(termClass);
                rowTermClasses.set(row, termClass);
            }
        }

        const label = item.querySelector('.jet-checkboxes-list__label');
        if (!input || !label) {
            return;
        }

        const icon = Object.hasOwn(data.icons, input.value) ? data.icons[input.value] : null;
        const existing = label.querySelector(`:scope > .${iconClass}`);
        const rendered = renderedIcons.get(existing);
        if (rendered && rendered.icon === icon && rendered.placement === data.placement) {
            return;
        }

        existing?.remove();
        if (!icon) {
            return;
        }

        const wrapper = document.createElement('span');
        wrapper.classList.add(iconClass, `${iconClass}--${data.placement}`);
        wrapper.setAttribute('aria-hidden', 'true');

        if (icon.url) {
            const image = document.createElement('img');
            image.alt = '';
            image.src = icon.url;
            wrapper.append(image);
        } else {
            const glyph = document.createElement('span');
            glyph.classList.add(...icon.classes);
            wrapper.append(glyph);
        }

        renderedIcons.set(wrapper, { icon, placement: data.placement });
        if (data.placement === 'end') {
            label.append(wrapper);
        } else {
            label.prepend(wrapper);
        }
    }

    document.querySelectorAll(dataSelector).forEach(readIconData);
    document.querySelectorAll(`${filterSelector} ${itemSelector}`).forEach(renderItem);

    // JetSmartFilters can replace rows without reloading the page or the add-on's script.
    const observer = new MutationObserver((records) => {
        const items = new Set();
        const updatedFilters = new Set();

        for (const record of records) {
            const targetItem = record.target.closest(itemSelector);
            if (targetItem) {
                items.add(targetItem);
            }

            for (const node of record.addedNodes) {
                if (!(node instanceof Element)) {
                    continue;
                }

                const markers = node.matches(dataSelector) ? [node] : node.querySelectorAll(dataSelector);
                for (const marker of markers) {
                    readIconData(marker);
                    updatedFilters.add(marker.dataset.runthingsCheckboxIcons);
                }

                const item = node.closest(itemSelector);
                if (item) {
                    items.add(item);
                }
                node.querySelectorAll(itemSelector).forEach((child) => items.add(child));
            }
        }

        if (updatedFilters.size) {
            for (const filter of document.querySelectorAll(filterSelector)) {
                if (updatedFilters.has(filter.dataset.filterId)) {
                    filter.querySelectorAll(itemSelector).forEach((item) => items.add(item));
                }
            }
        }

        items.forEach(renderItem);
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: ['value'],
    });
})();
