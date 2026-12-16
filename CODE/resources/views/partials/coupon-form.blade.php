{{-- Coupon box (members only). Works without JavaScript; with JavaScript it is applied via AJAX. --}}
<div class="coupon-box mb-3" data-coupon-box>
    <label for="coupon-code" class="form-label fw-semibold">A little extra savings</label>

    @auth
        <form method="POST" action="{{ route('coupon.apply') }}" data-coupon-form
              class="input-group {{ $summary->coupon ? 'd-none' : '' }}">
            @csrf
            <input type="text" name="code" id="coupon-code" class="form-control" placeholder="Enter a discount code" maxlength="50" autocomplete="off">
            <button class="btn btn-outline-bn" type="submit">Apply</button>
        </form>

        <div class="alert alert-success py-2 mb-0 d-flex justify-content-between align-items-center {{ $summary->coupon ? '' : 'd-none' }}" data-coupon-applied>
            <span>Code <strong data-summary="coupon_code">{{ $summary->coupon?->code }}</strong> applied</span>
            <form method="POST" action="{{ route('coupon.remove') }}" data-coupon-remove>
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-link text-danger p-0" type="submit">Remove</button>
            </form>
        </div>

        <div class="small mt-1 text-danger d-none" data-coupon-error role="alert"></div>
        @if ($summary->couponNotice)
            <div class="small mt-1 text-warning-emphasis">{{ $summary->couponNotice }}</div>
        @endif
    @php
    $welcome = \App\Models\Coupon::query()
        ->where('code', config('booknest.welcome_coupon'))
        ->where('is_active', true)
        ->first();
    @endphp
    @if ($welcome && ! $summary->coupon && ! $welcome->hasBeenUsedBy(auth()->user()))
        <div class="small mt-2 text-success">
            <span aria-hidden="true">🎁</span> Your welcome voucher: <strong>{{ $welcome->code }}</strong>
        </div>
    @endif
    @else
        <div class="alert alert-light border py-2 mb-0 small">
            <span aria-hidden="true">🎁</span> Register now to receive a welcome voucher.
            <a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">register</a>.
        </div>
    @endauth
</div>