<nav style="background:#C92127;padding:10px 16px;font-family:Arial,sans-serif;display:flex;flex-wrap:wrap;gap:6px 18px;align-items:center">
    <strong style="color:#fff">BookNest Admin</strong>

    @foreach ([
        'admin.dashboard'       => ['Dashboard', 'admin/dashboard'],
        'admin.products.index'  => ['Products', 'admin/products*'],
        'admin.categories.index' => ['Categories', 'admin/categories*'],
        'admin.orders.index'    => ['Orders', 'admin/orders*'],
        'admin.coupons.index'   => ['Coupons', 'admin/coupons*'],
        'admin.customers.index' => ['Customers', 'admin/customers*'],
        'admin.reports.revenue'      => ['Revenue Report', 'admin/reports/revenue*'],
        'admin.reports.best-sellers' => ['Best Sellers', 'admin/reports/best-sellers*'],
    ] as $route => [$label, $pattern])

        <a href="{{ route($route) }}"
           style="color:#fff;text-decoration:{{ request()->is($pattern) ? 'underline' : 'none' }};font-weight:{{ request()->is($pattern) ? '700' : '400' }}">
            {{ $label }}
        </a>

    @endforeach

    <a href="{{ route('home') }}" style="color:#fff;margin-left:auto">
        View store
    </a>

    <form method="POST" action="{{ route('logout') }}" style="margin:0">
        @csrf

        <button type="submit" style="background:none;border:1px solid #fff;color:#fff;padding:2px 10px;border-radius:4px;cursor:pointer">
            Log out
        </button>
    </form>
</nav>