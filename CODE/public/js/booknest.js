/**
- BookNest customer-side AJAX:
-  - add to cart (any page)        -> updates the navbar badge
-  - cart quantity update / remove -> updates line totals and the price summary
-  - coupon apply / remove         -> updates discount, delivery fee and total
- All forms also work without JavaScript (the controllers fall back to redirects).
 */
(function () {
    'use strict';

    var csrf = document.querySelector('meta[name="csrf-token"]');
    var token = csrf ? csrf.getAttribute('content') : '';

    function toast(message, type) {
        var area = document.getElementById('toast-area');
        if (!area) { return; }
        var el = document.createElement('div');
        el.className = 'alert alert-' + (type || 'success') + ' shadow-sm py-2 mb-2';
        el.setAttribute('role', 'alert');
        el.textContent = message;
        area.appendChild(el);
        setTimeout(function () { el.remove(); }, 3500);
    }

    function setLoading(container, active, activeButton) {
        if (container) {
            container.classList.toggle('is-loading', active);
            container.setAttribute('aria-busy', active ? 'true' : 'false');
            container.querySelectorAll('button').forEach(function (btn) {
                btn.disabled = active;
            });
        }
        if (activeButton) {
            activeButton.classList.toggle('is-loading', active);
            activeButton.disabled = active;
        }
    }

    function send(form, overrides) {
        var body = new FormData(form);
        Object.keys(overrides || {}).forEach(function (k) { body.set(k, overrides[k]); });
        return fetch(form.action, {
            method: 'POST', // Laravel reads _method (PATCH / DELETE) from the form data
            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: body,
            credentials: 'same-origin'
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) {
                if (!res.ok) {
                    var msg = data.message || 'Something went wrong. Please try again.';
                    if (data.errors) { msg = Object.values(data.errors)[0][0]; }
                    var err = new Error(msg);
                    throw err;
                }
                return data;
            });
        });
    }

    function setText(selector, value) {
        document.querySelectorAll(selector).forEach(function (el) { el.textContent = value; });
    }

    function toggle(selector, show) {
        document.querySelectorAll(selector).forEach(function (el) { el.classList.toggle('d-none', !show); });
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-password-toggle]');
        if (!button) { return; }

        var input = document.getElementById(button.getAttribute('data-password-toggle'));
        if (!input) { return; }

        var showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(showPassword));
        button.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        button.querySelector('.password-toggle-show').classList.toggle('d-none', showPassword);
        button.querySelector('.password-toggle-hide').classList.toggle('d-none', !showPassword);
    });

    function applySummary(data) {
        var badge = document.getElementById('cart-count');
        if (badge && typeof data.count !== 'undefined') { badge.textContent = data.count; }
        if (typeof data.subtotal === 'undefined') { return; }

        ['subtotal', 'discount', 'delivery_fee', 'total'].forEach(function (k) {
            setText('[data-summary="' + k + '"]', data[k]);
        });
        toggle('[data-summary-row="discount"]', data.has_discount);
        setText('[data-summary="coupon_code_label"]', data.coupon_code ? '(' + data.coupon_code + ')' : '');
        setText('[data-summary="coupon_code"]', data.coupon_code || '');

        document.querySelectorAll