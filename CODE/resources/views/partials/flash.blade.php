@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show store-alert" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show store-alert" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if (session('warning'))
    <div class="alert alert-warning alert-dismissible fade show store-alert" role="alert">
        {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('welcome_voucher'))
    @php($v = session('welcome_voucher'))
    <div class="alert alert-warning alert-dismissible fade show store-alert" role="alert">
        <span aria-hidden="true">🎁</span>
        Your welcome voucher: <strong>{{ $v['code'] }}</strong>
        ({{ \App\Support\Money::vnd($v['discount']) }} off orders from {{ \App\Support\Money::vnd($v['min']) }}).
        Enter it in your cart to use it.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif