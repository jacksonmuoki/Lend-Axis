
{{-- resources/views/partials/dashboard-filters.blade.php --}}

@php
    // A dropdown appears only after its parent is selected.
    $parents = [
        'region' => null,
        'area' => 'region',
        'branch' => 'area',
        'officer' => 'branch',
        'cashier' => 'branch',
    ];

    $levels = [
        'region' => 1,
        'area' => 2,
        'branch' => 3,
        'officer' => 4,
        'cashier' => 4,
    ];

    $isShown = function ($name) use (&$isShown, $parents, $filters) {
        $parent = $parents[$name] ?? null;

        // Skip parent filters unavailable to the current role.
        while ($parent && ! isset($filters['fields'][$parent])) {
            $parent = $parents[$parent] ?? null;
        }

        return ! $parent
            || (
                isset($filters['selected'][$parent])
                && $isShown($parent)
            );
    };
@endphp

@if(count($filters['fields']))

    <style>
        /* =========================================================
           LENDAXIS DASHBOARD FILTERS
        ========================================================= */

        .dash-filters {
            --df-navy: #1e3a8a;
            --df-navy-hover: #172f70;
            --df-bg: #ffffff;
            --df-text: #172033;
            --df-muted: #64748b;
            --df-border: #d6dfed;
            --df-menu-hover: #eef3fc;
            --df-selected: #e8efff;
            --df-check: #1e3a8a;

            container-type: inline-size;
            width: 100%;
            position: relative;
            z-index: 20;
        }

        .dark .dash-filters,
        [data-theme="dark"] .dash-filters {
            --df-navy: #8eaff0;
            --df-navy-hover: #b3cbf9;
            --df-bg: #172033;
            --df-text: #e5eaf3;
            --df-muted: #94a3b8;
            --df-border: #334155;
            --df-menu-hover: #26344b;
            --df-selected: #293c5b;
            --df-check: #a9c5ff;
        }

        .dash-filters form {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: .75rem;
            align-items: start;
            overflow: visible;
        }

        .dash-filters .dash-filter-field {
            display: block;
            min-width: 0;
            width: 100%;
            color: var(--df-muted);
            font-size: .75rem;
            font-weight: 600;
            line-height: 1.4;
        }

        .dash-filters .dash-select-wrap {
            position: relative;
            display: block;
            width: 100%;
            min-width: 0;
            margin-top: .375rem;
        }

        /* Native select remains in the form to preserve GET submission. */
        .dash-filters .dash-native-select {
            position: absolute !important;
            width: 1px !important;
            height: 1px !important;
            min-height: 1px !important;
            padding: 0 !important;
            margin: -1px !important;
            overflow: hidden !important;
            clip: rect(0, 0, 0, 0) !important;
            white-space: nowrap !important;
            border: 0 !important;
            opacity: 0 !important;
            pointer-events: none !important;
        }

        .dash-filters .dash-select-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .625rem;
            box-sizing: border-box;
            width: 100%;
            min-height: 2.75rem;
            padding: .625rem .75rem;
            border: 1px solid var(--df-border);
            border-bottom: 1px solid var(--df-border);
            border-radius: 8px;
            background: var(--df-bg);
            color: var(--df-text);
            font-family: inherit;
            font-size: .875rem;
            font-weight: 500;
            line-height: 1.25rem;
            text-align: left;
            cursor: pointer;
            outline: none;
            transition: border-color .15s ease;
        }

        .dash-filters .dash-select-trigger:hover {
            border-color: var(--df-navy);
        }

        .dash-filters .dash-select-trigger:focus-visible,
        .dash-filters .dash-select-trigger.is-open {
            border-color: var(--df-navy);
            border-bottom: 2px solid var(--df-navy);
            outline: none;
            box-shadow: none;
        }

        .dash-filters .dash-select-trigger:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .dash-filters .dash-select-value {
            display: block;
            min-width: 0;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .dash-filters .dash-select-placeholder {
            color: var(--df-muted);
        }

        .dash-filters .dash-select-chevron {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            color: var(--df-muted);
            transition: transform .15s ease;
        }

        .dash-filters .dash-select-trigger.is-open .dash-select-chevron {
            transform: rotate(180deg);
        }

        .dash-filters .dash-select-menu {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            z-index: 9999;
            display: none;
            box-sizing: border-box;
            width: 100%;
            max-height: 260px;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding: 5px;
            border: 1px solid var(--df-border);
            border-radius: 8px;
            background: var(--df-bg);
            color: var(--df-text);
        }

        .dash-filters .dash-select-menu.is-open {
            display: block;
        }

        .dash-filters .dash-select-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .625rem;
            width: 100%;
            min-height: 36px;
            box-sizing: border-box;
            padding: .5rem .625rem;
            border: 0;
            border-radius: 5px;
            background: transparent;
            color: var(--df-text);
            font-family: inherit;
            font-size: .8125rem;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
        }

        .dash-filters .dash-select-option:hover,
        .dash-filters .dash-select-option:focus-visible {
            background: var(--df-menu-hover);
            outline: none;
        }

        .dash-filters .dash-select-option.is-selected {
            background: var(--df-selected);
            color: var(--df-navy);
        }

        .dash-filters .dash-select-option:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .dash-filters .dash-select-option-label {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dash-filters .dash-select-check {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            color: var(--df-check);
            opacity: 0;
        }

        .dash-filters .dash-select-option.is-selected .dash-select-check {
            opacity: 1;
        }

        .dash-filters .dash-clear {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
            min-height: 2.75rem;
            padding: .625rem 1rem;
            border-radius: 8px;
            font-size: .8125rem;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .dash-filters .dash-clear:hover {
            color: var(--df-navy-hover);
        }

        @container (min-width: 36rem) {
            .dash-filters form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dash-filters .dash-clear {
                justify-self: end;
                padding-inline: 1.5rem;
            }
        }

        @container (min-width: 62rem) {
            .dash-filters form {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .dash-filters .dash-select-trigger,
            .dash-filters .dash-select-chevron {
                transition: none;
            }
        }
    </style>

    <div class="dash-filters no-print">
        <form method="GET"
              action="{{ url()->current() }}"
              class="app-card p-4"
              autocomplete="off">

            @foreach($filters['fields'] as $name => $field)
                @continue(! $isShown($name))

                <label class="dash-filter-field">
                    {{ $field['label'] }}

                    <select
                        name="{{ $name }}"
                        data-level="{{ $levels[$name] ?? 4 }}"
                        data-placeholder="{{ count($field['options']) ? 'All' : 'None available' }}"
                        onchange="this.form.querySelectorAll('select').forEach(s => { if (+s.dataset.level > +this.dataset.level) s.value = ''; }); this.form.submit();"
                        class="app-surface app-text app-border mt-1 rounded-md border px-3"
                    >
                        <option value="">
                            {{ count($field['options']) ? 'All' : 'None available' }}
                        </option>

                        @foreach($field['options'] as $id => $label)
                            <option
                                value="{{ $id }}"
                                @selected(($filters['selected'][$name] ?? null) == $id)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </label>
            @endforeach

            @if(count($filters['selected']))
                <a href="{{ url()->current() }}"
                   class="app-btn dash-clear text-xs">
                    Clear filters
                </a>
            @endif

        </form>
    </div>

    <script>
        (() => {
            const initDashboardFilters = () => {
                document.querySelectorAll('.dash-filters select').forEach(select => {
                    if (select.dataset.customized === 'true') return;

                    select.dataset.customized = 'true';

                    const wrapper = document.createElement('div');
                    wrapper.className = 'dash-select-wrap';

                    const trigger = document.createElement('button');
                    trigger.type = 'button';
                    trigger.className = 'dash-select-trigger';
                    trigger.setAttribute('aria-haspopup', 'listbox');
                    trigger.setAttribute('aria-expanded', 'false');

                    const valueDisplay = document.createElement('span');
                    valueDisplay.className = 'dash-select-value';

                    const chevron = document.createElement('span');
                    chevron.className = 'dash-select-chevron';
                    chevron.setAttribute('aria-hidden', 'true');
                    chevron.innerHTML = `
                        <svg viewBox="0 0 20 20"
                             width="16"
                             height="16"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="m5 7.5 5 5 5-5"></path>
                        </svg>
                    `;

                    trigger.append(valueDisplay, chevron);

                    const menu = document.createElement('div');
                    menu.className = 'dash-select-menu';
                    menu.setAttribute('role', 'listbox');

                    const options = Array.from(select.options);

                    options.forEach(option => {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = 'dash-select-option';
                        item.setAttribute('role', 'option');
                        item.dataset.value = option.value;
                        item.disabled = option.disabled;

                        const optionLabel = document.createElement('span');
                        optionLabel.className = 'dash-select-option-label';
                        optionLabel.textContent = option.textContent.trim();

                        const check = document.createElement('span');
                        check.className = 'dash-select-check';
                        check.setAttribute('aria-hidden', 'true');
                        check.innerHTML = `
                            <svg viewBox="0 0 20 20"
                                 width="16"
                                 height="16"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="m4 10 4 4 8-8"></path>
                            </svg>
                        `;

                        item.append(optionLabel, check);

                        item.addEventListener('click', () => {
                            if (option.disabled) return;

                            select.value = option.value;

                            // Keep native form values and existing onchange behavior.
                            select.dispatchEvent(new Event('change', {
                                bubbles: true
                            }));

                            updateDropdown();
                            closeDropdown();
                        });

                        menu.appendChild(item);
                    });

                    select.parentNode.insertBefore(wrapper, select);
                    wrapper.append(trigger, menu, select);

                    select.classList.add('dash-native-select');
                    select.setAttribute('tabindex', '-1');
                    select.setAttribute('aria-hidden', 'true');

                    const updateDropdown = () => {
                        const selectedOption = select.options[select.selectedIndex];
                        const placeholder = select.dataset.placeholder || 'All';

                        valueDisplay.textContent = selectedOption
                            ? selectedOption.textContent.trim()
                            : placeholder;

                        valueDisplay.classList.toggle(
                            'dash-select-placeholder',
                            !select.value
                        );

                        menu.querySelectorAll('.dash-select-option').forEach(item => {
                            const selected = item.dataset.value === select.value;

                            item.classList.toggle('is-selected', selected);
                            item.setAttribute('aria-selected', selected ? 'true' : 'false');
                        });

                        trigger.disabled = select.disabled;
                    };

                    const openDropdown = () => {
                        document.querySelectorAll('.dash-filters .dash-select-menu.is-open')
                            .forEach(openMenu => {
                                if (openMenu !== menu) {
                                    openMenu.classList.remove('is-open');

                                    const otherTrigger = openMenu
                                        .previousElementSibling;

                                    if (otherTrigger) {
                                        otherTrigger.classList.remove('is-open');
                                        otherTrigger.setAttribute('aria-expanded', 'false');
                                    }
                                }
                            });

                        menu.classList.add('is-open');
                        trigger.classList.add('is-open');
                        trigger.setAttribute('aria-expanded', 'true');
                    };

                    const closeDropdown = () => {
                        menu.classList.remove('is-open');
                        trigger.classList.remove('is-open');
                        trigger.setAttribute('aria-expanded', 'false');
                    };

                    trigger.addEventListener('click', () => {
                        if (menu.classList.contains('is-open')) {
                            closeDropdown();
                        } else {
                            openDropdown();
                        }
                    });

                    trigger.addEventListener('keydown', event => {
                        if (event.key === 'Escape') {
                            closeDropdown();
                        }

                        if (event.key === 'ArrowDown') {
                            event.preventDefault();
                            openDropdown();

                            const firstEnabled = menu.querySelector(
                                '.dash-select-option:not(:disabled)'
                            );

                            firstEnabled?.focus();
                        }
                    });

                    menu.addEventListener('keydown', event => {
                        const items = Array.from(
                            menu.querySelectorAll('.dash-select-option:not(:disabled)')
                        );

                        const currentIndex = items.indexOf(document.activeElement);

                        if (event.key === 'Escape') {
                            event.preventDefault();
                            closeDropdown();
                            trigger.focus();
                        }

                        if (event.key === 'ArrowDown') {
                            event.preventDefault();
                            items[Math.min(currentIndex + 1, items.length - 1)]?.focus();
                        }

                        if (event.key === 'ArrowUp') {
                            event.preventDefault();
                            items[Math.max(currentIndex - 1, 0)]?.focus();
                        }

                        if (event.key === 'Home') {
                            event.preventDefault();
                            items[0]?.focus();
                        }

                        if (event.key === 'End') {
                            event.preventDefault();
                            items[items.length - 1]?.focus();
                        }
                    });

                    select.addEventListener('change', updateDropdown);

                    document.addEventListener('click', event => {
                        if (!wrapper.contains(event.target)) {
                            closeDropdown();
                        }
                    });

                    updateDropdown();
                });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initDashboardFilters);
            } else {
                initDashboardFilters();
            }
        })();
    </script>

@endif
