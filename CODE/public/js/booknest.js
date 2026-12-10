/**
 * BookNest customer-side AJAX and password visibility.
 */
(function () {
    'use strict';

    var csrf = document.querySelector('meta[name="csrf-token"]');
    var token = csrf ? csrf.getAttribute('content') : '';

    function toast(message, type) {
        var area = document.getElementById('toast-area');
        if (!area) return;

        var el = document.createElement('div');
        el.className = 'alert alert-' + (type || 'success') + ' shadow-sm py-2 mb-2';
        el.setAttribute('role', 'alert');
        el.textContent = message;
        area.appendChild(el);

        setTimeout(function () {
            el.remove();
        }, 3500);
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

        Object.keys(overrides || {}).forEach(function (k) {
            body.set(k, overrides[k]);
        });

        return fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: body,
            credentials: 'same-origin'
        }).then(function (res) {
            return res.json().catch(function () {
                return {};
            }).then(function (data) {
                if (!res.ok) {
                    var msg = data.message || 'Something went wrong. Please try again.';

                    if (data.errors) {
                        msg = Object.values(data.errors)[0][0];
                    }

                    throw new Error(msg);
                }

                return data;
            });
        });
    }

    function setText(selector, value) {
        document.querySelectorAll(selector).forEach(function (el) {
            el.textContent = value;
        });
    }

    function toggle(selector, show) {
        document.querySelectorAll(selector).forEach(function (el) {
            el.classList.toggle('d-none', !show);
        });
    }

    // Show / Hide Password
    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-password-toggle]');

        if (!button) return;

        var input = document.getElementById(
            button.getAttribute('data-password-toggle')
        );

        if (!input) return;

        var showPassword = input.type === 'password';

        input.type = showPassword ? 'text' : 'password';

        button.setAttribute('aria-pressed', String(showPassword));

        button.setAttribute(
            'aria-label',
            showPassword ? 'Hide password' : 'Show password'
        );

        var showIcon = button.querySelector('.password-toggle-show');
        var hideIcon = button.querySelector('.password-toggle-hide');

        if (showIcon) {
            showIcon.classList.toggle('d-none', showPassword);
        }

        if (hideIcon) {
            hideIcon.classList.toggle('d-none', !showPassword);
        }
    });

    // Update cart summary
    function applySummary(data) {
        var badge = document.getElementById('cart-count');

        if (badge && typeof data.count !== 'undefined') {
            badge.textContent = data.count;
        }

        if (typeof data.subtotal === 'undefined') return;

        ['subtotal', 'discount', 'delivery_fee', 'total'].forEach(function (k) {
            setText('[data-summary="' + k + '"]', data[k]);
        });

        toggle('[data-summary-row="discount"]', data.has_discount);

        setText(
            '[data-summary="coupon_code_label"]',
            data.coupon_code ? '(' + data.coupon_code + ')' : ''
        );

        setText('[data-summary="coupon_code"]', data.coupon_code || '');

        document.querySelectorAll('[data-coupon-form]').forEach(function (f) {
            f.classList.toggle('d-none', !!data.coupon_code);
        });

        toggle('[data-coupon-applied]', !!data.coupon_code);

        if (data.lines) {
            document.querySelectorAll('[data-line]').forEach(function (row) {
                var lineId = row.getAttribute('data-line');
                var line = data.lines[lineId];

                if (!line) {
                    row.remove();
                    return;
                }

                var qty = row.querySelector('input[name="quantity"]');

                if (qty) {
                    qty.value = line.quantity;
                }

                setText(
                    '[data-line="' + lineId + '"] [data-line-field="unit_price"]',
                    line.unit_price
                );

                setText(
                    '[data-line="' + lineId + '"] [data-line-field="line_total"]',
                    line.line_total
                );
            });

            if (data.count === 0 && document.getElementById('cart-content')) {
                document.getElementById('cart-content').remove();

                var empty = document.getElementById('cart-empty');

                if (empty) {
                    empty.classList.remove('d-none');
                }
            }
        }

        if (data.coupon_notice) {
            toast(data.coupon_notice, 'warning');
        }
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;

        // Add to cart / Buy now
        if (form.matches('[data-add-to-cart]')) {
            e.preventDefault();

            var buyNow = e.submitter &&
                e.submitter.matches('[data-buy-now]');

            var request = send(form, buyNow ? { buy_now: '1' } : {});

            setLoading(form, true, e.submitter);

            request.then(function (data) {
                applySummary(data);

                if (buyNow && form.dataset.checkoutUrl) {
                    window.location.assign(form.dataset.checkoutUrl);
                } else {
                    toast(data.message, 'success');
                }
            }).catch(function (err) {
                toast(err.message, 'danger');
            }).finally(function () {
                setLoading(form, false, e.submitter);
            });
        }

        // Update quantity
        if (form.matches('[data-qty-form]')) {
            e.preventDefault();

            var input = form.querySelector('input[name="quantity"]');
            var previous = input.defaultValue;
            var request = send(form);

            setLoading(form, true, e.submitter);

            request.then(function (data) {
                applySummary(data);
                input.defaultValue = input.value;
                toast(data.message, 'success');
            }).catch(function (err) {
                input.value = previous;
                toast(err.message, 'danger');
            }).finally(function () {
                setLoading(form, false, e.submitter);
            });
        }

        // Remove item
        if (form.matches('[data-remove-form]')) {
            e.preventDefault();

            var request = send(form);

            setLoading(form, true, e.submitter);

            request.then(function (data) {
                applySummary(data);
                toast(data.message, 'success');
            }).catch(function (err) {
                toast(err.message, 'danger');
            }).finally(function () {
                setLoading(form, false, e.submitter);
            });
        }

        // Apply / Remove coupon
        if (
            form.matches('[data-coupon-form]') ||
            form.matches('[data-coupon-remove]')
        ) {
            e.preventDefault();

            var box = form.closest('[data-coupon-box]');
            var errorEl = box.querySelector('[data-coupon-error]');

            errorEl.classList.add('d-none');

            var request = send(form);

            setLoading(form, true, e.submitter);

            request.then(function (data) {
                applySummary(data);

                var codeInput = box.querySelector('input[name="code"]');

                if (codeInput) {
                    codeInput.value = '';
                }

                toast(data.message, 'success');
            }).catch(function (err) {
                errorEl.textContent = err.message;
                errorEl.classList.remove('d-none');
            }).finally(function () {
                setLoading(form, false, e.submitter);
            });
        }

        // Prevent double submission
        if (form.id === 'checkout-form') {
            var place = document.getElementById('place-order-btn');

            if (place) {
                setTimeout(function () {
                    place.disabled = true;
                    place.textContent = 'Placing order…';
                }, 0);
            }
        }
    });
})();