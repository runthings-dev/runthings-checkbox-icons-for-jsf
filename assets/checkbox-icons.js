(() => {
    const filterSelector = '.jet-checkboxes-list[data-smart-filter="checkboxes"][data-filter-id]';
    const itemSelector = '.jet-checkboxes-list__item';
    const dataSelector = 'template[data-runthings-checkbox-icons]';
    const widgetSelector = '.elementor-widget-jet-smart-filters-checkboxes';
    const layoutSelector = 'template[data-runthings-checkbox-layout]';
    const iconClass = 'runthings-jsf-checkbox-icon';
    const placeholderClass = `${iconClass}--placeholder`;
    const filterIcons = new Map();
    const widgetLayouts = new WeakMap();
    const renderedIcons = new WeakMap();
    const rowTermClasses = new WeakMap();

    function readIconData(marker) {
        const id = marker.dataset.runthingsCheckboxIcons;
        const { icons, editorStyles = [] } = JSON.parse(marker.dataset.icons);
        const current = filterIcons.get(id);

        filterIcons.set(id, {
            icons: { ...current?.icons, ...icons },
        });

        if (editorStyles.length) {
            loadEditorStyles(editorStyles);
        }
    }

    function loadEditorStyles(urls) {
        const loaded = new Set(Array.from(document.querySelectorAll('link[rel="stylesheet"]'), (link) => link.href));
        for (const url of urls) {
            const href = new URL(url, document.baseURI).href;
            if (loaded.has(href)) {
                continue;
            }

            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = href;
            document.head.append(link);
            loaded.add(href);
        }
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

        const button = item.querySelector(':scope > .jet-checkboxes-list__button');
        const label = button?.querySelector(':scope > .jet-checkboxes-list__label');
        if (!input || !label) {
            return;
        }

        const icon = Object.hasOwn(data.icons, input.value) ? data.icons[input.value] : null;
        const existing = button.querySelector(`:scope > .${iconClass}, :scope > .jet-checkboxes-list__label > .${iconClass}`);
        const marker = filter.closest(widgetSelector)?.querySelector(layoutSelector);

        if (!marker) {
            renderIcon(label, existing, icon);
            return;
        }

        if (!widgetLayouts.has(marker)) {
            widgetLayouts.set(marker, JSON.parse(marker.dataset.runthingsCheckboxLayout));
        }

        renderLayout(button, input, label, existing, icon, widgetLayouts.get(marker));
    }

    function renderLayout(button, input, label, existing, icon, layout) {
        const checkbox = button.querySelector(':scope > .jet-checkboxes-list__decorator');
        const counter = button.querySelector(':scope > .jet-filters-counter');
        const checkboxPosition = layout.components.indexOf('checkbox');
        const labelPosition = layout.components.indexOf('label');
        const iconPosition = layout.components.indexOf('icon');
        const showCheckbox = checkboxPosition !== -1 && Boolean(checkbox);
        const showLabel = labelPosition !== -1 || (!showCheckbox && (iconPosition === -1 || !icon));
        const labelOrder = labelPosition === -1 ? layout.components.length * 2 : labelPosition * 2;

        button.classList.add('runthings-jsf-checkbox-layout');
        button.classList.toggle('runthings-jsf-checkbox-layout--no-checkbox', !showCheckbox);
        if (!input.hasAttribute('tabindex')) {
            input.tabIndex = 0;
        }

        if (checkbox) {
            checkbox.classList.toggle('runthings-jsf-checkbox-component-hidden', !showCheckbox);
            checkbox.style.order = checkboxPosition * 2;
        }
        label.classList.toggle('runthings-jsf-checkbox-component-hidden', !showLabel);
        label.classList.toggle('runthings-jsf-checkbox-label--fill', layout.fillLabel);
        label.style.order = labelOrder;
        if (counter) {
            counter.style.order = labelOrder + 1;
        }

        const showIcon = iconPosition !== -1;
        const wrapper = renderIcon(button, existing, showIcon ? icon : null, showIcon && layout.reserveIconSpace);
        if (wrapper) {
            const iconOrder = iconPosition * 2;
            const hasFollowingComponent = (showLabel && labelOrder > iconOrder) ||
                (showCheckbox && checkboxPosition > iconPosition) ||
                (counter && labelOrder + 1 > iconOrder);

            wrapper.style.order = iconOrder;
            wrapper.classList.toggle('runthings-jsf-checkbox-icon--trailing', !hasFollowingComponent);
        }
    }

    function renderIcon(container, existing, icon, reserveSpace = false) {
        const placeholder = reserveSpace && !icon;
        if (existing?.parentElement === container && renderedIcons.get(existing) === icon &&
            existing.classList.contains(placeholderClass) === placeholder) {
            return existing;
        }

        existing?.remove();
        if (!icon && !placeholder) {
            return;
        }

        const wrapper = document.createElement('span');
        wrapper.classList.add(iconClass);
        wrapper.setAttribute('aria-hidden', 'true');

        if (placeholder) {
            wrapper.classList.add(placeholderClass);
        } else if (icon.url) {
            const image = document.createElement('img');
            image.alt = '';
            image.src = icon.url;
            wrapper.append(image);
        } else {
            const glyph = document.createElement('span');
            glyph.classList.add(...icon.classes);
            wrapper.append(glyph);
        }

        renderedIcons.set(wrapper, icon);
        container.prepend(wrapper);
        return wrapper;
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
