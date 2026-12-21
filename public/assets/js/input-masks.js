(() => {
    'use strict';
    const selector = 'input[data-mask="cnic"], input[data-mask="phone"]';
    const initialized = new WeakSet();
    const settings = {
        cnic: { limit: 13, length: 15, groups: [5, 7, 1], placeholder: '00000-0000000-0' },
        phone: { limit: 11, length: 12, groups: [4, 7], placeholder: '0300-1234567' },
    };
    const digits = value => value.replace(/\D/g, '');
    function format(value, config) {
        let remaining = digits(value).slice(0, config.limit);
        const groups = [];
        for (const size of config.groups) {
            if (!remaining) break;
            groups.push(remaining.slice(0, size));
            remaining = remaining.slice(size);
        }
        return groups.join('-');
    }
    function caretFor(value, count) {
        if (!count) return 0;
        let seen = 0;
        for (let index = 0; index < value.length; index++) {
            if (/\d/.test(value[index]) && ++seen === count) return index + 1;
        }
        return value.length;
    }
    function initialize(input) {
        if (!(input instanceof HTMLInputElement) || initialized.has(input) || !settings[input.dataset.mask]) return;
        initialized.add(input);
        const config = settings[input.dataset.mask];
        input.maxLength = config.length;
        input.inputMode = 'numeric';
        if (!input.placeholder) input.placeholder = config.placeholder;
        // Keep legacy international, alphanumeric, and over-length values intact until edited.
        if (/^[\d\s()-]*$/.test(input.value) && digits(input.value).length <= config.limit) input.value = format(input.value, config);
    }
    function initializeWithin(root) {
        if (root instanceof Element && root.matches(selector)) initialize(root);
        root.querySelectorAll?.(selector).forEach(initialize);
    }
    function update(input, value, digitPosition) {
        const formatted = format(value, settings[input.dataset.mask]);
        input.value = formatted;
        const position = caretFor(formatted, digitPosition);
        input.setSelectionRange(position, position);
    }
    document.addEventListener('input', event => {
        const input = event.target;
        if (!(input instanceof HTMLInputElement) || !input.matches(selector) || event.isComposing) return;
        initialize(input);
        const caret = input.selectionStart ?? input.value.length;
        update(input, input.value, digits(input.value.slice(0, caret)).length);
    });
    document.addEventListener('beforeinput', event => {
        const input = event.target;
        if (!(input instanceof HTMLInputElement) || !input.matches(selector) || input.selectionStart !== input.selectionEnd) return;
        const pos = input.selectionStart;
        if (event.inputType === 'deleteContentBackward' && pos > 1 && input.value[pos - 1] === '-') {
            event.preventDefault(); input.setRangeText('', pos - 2, pos, 'end'); input.dispatchEvent(new Event('input', { bubbles: true }));
        } else if (event.inputType === 'deleteContentForward' && input.value[pos] === '-' && pos + 1 < input.value.length) {
            event.preventDefault(); input.setRangeText('', pos, pos + 2, 'end'); input.dispatchEvent(new Event('input', { bubbles: true }));
        }
    });
    document.addEventListener('paste', event => {
        const input = event.target;
        if (!(input instanceof HTMLInputElement) || !input.matches(selector) || !event.clipboardData) return;
        const pasted = event.clipboardData.getData('text');
        if (!pasted) return;
        event.preventDefault(); initialize(input);
        const start = input.selectionStart ?? 0, end = input.selectionEnd ?? start;
        const before = input.value.slice(0, start), after = input.value.slice(end);
        update(input, before + pasted + after, digits(before + pasted).length);
        input.dispatchEvent(new Event('input', { bubbles: true }));
    });
    const start = () => {
        initializeWithin(document);
        new MutationObserver(changes => changes.forEach(change => change.addedNodes.forEach(node => {
            if (node.nodeType === Node.ELEMENT_NODE) initializeWithin(node);
        }))).observe(document.body, { childList: true, subtree: true });
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
    else start();
})();
