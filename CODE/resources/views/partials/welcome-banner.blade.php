@guest
    @php
        $welcomeCoupon = \App\Models\Coupon::query()
            ->where('code', config('booknest.welcome_coupon'))
            ->where('is_active', true)
            ->first();
    @endphp

    @if ($welcomeCoupon)
        <section class="welcome-poster mb-4" aria-label="New member offer">
            <div>
                <span class="eyebrow"><span aria-hidden="true">🎁</span> New member offer</span>
                <h2>Register today and get a {{ \App\Support\Money::vnd($welcomeCoupon->discount_value) }} voucher</h2>
                <p>
                    Valid on orders from {{ \App\Support\Money::vnd($welcomeCoupon->min_order_value) }}.
                    Plus member prices on every book.
                </p>
            </div>
            <a href="{{ route('register') }}" class="btn btn-light fw-semibold">Register now</a>
        </section>
    @endif
@endguest