<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Admin Dashboard — CrochetByRea</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
</head>
<body>
  <div class="layout" id="appLayout">
    <aside class="side" id="sidebar" aria-label="Main sidebar">
      <div class="brand" role="banner">
        <div class="brand-logo"><img src="{{ asset('/images/things/Logo1.png') }}" alt="CrochetByRea"></div>
        <div><strong>CrochetByRea</strong><div class="brand-sub">Admin</div></div>
      </div>

      <nav class="nav" role="navigation" aria-label="Primary">
        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url()->current() }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M3 3h8v8H3V3zM13 3h8v5h-8V3zM13 10h8v11h-8V10zM3 13h8v8H3v-8z" stroke="currentColor" stroke-width="2"/></svg><span>Dashboard</span>
        </a>

        <a href="{{ Route::has('admin.inventory.index') ? route('admin.inventory.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M3 7l9-4 9 4v10l-9 4-9-4V7z" stroke="currentColor" stroke-width="2"/></svg><span>Inventory</span>
        </a>

        <a href="{{ Route::has('admin.sales.index') ? route('admin.sales.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M3 17l6-6 4 4 7-7" stroke="currentColor" stroke-width="2"/></svg><span>Sales</span>
        </a>

        <a href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg><span>Orders</span>
        </a>

        <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
          <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2" />
          <path d="M5 19c0-3 3-5 7-5s7 2 7 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg><span>Customers</span>
</a>
        <a href="{{ Route::has('admin.ratings.index') ? route('admin.ratings.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M12 3l2.5 5.1 5.6.8-4 4 1 5.8-5-2.6-5 2.6 1-5.8-4-4 5.6-.8L12 3z" stroke="currentColor" stroke-width="2"/></svg><span>Ratings</span>
        </a>

        <a href="{{ Route::has('admin.reports.index') ? route('admin.reports.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg><span>Reports</span>
        </a>

        <a href="{{ route('admin.payment_methods.edit', 'gcash') }}" class="{{ request()->routeIs('admin.payment_methods.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M12 3l9 4v10l-9 4-9-4V7l9-4z" stroke="currentColor" stroke-width="2"/></svg><span>QR Setup</span>
        </a>

        <div class="separator" aria-hidden="true"></div>

        <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : url()->current() }}" class="logout-inline" aria-label="Logout form">
          @csrf
          <button type="submit" title="Logout" aria-label="Log out" class="btn" style="padding:12px 14px;border-radius:10px;">
            <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M13 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="btn-text" style="font-size:16px;font-weight:700">Logout</span>
          </button>
        </form>
      </nav>
    </aside>

    <main class="main" id="main">
      <header class="topbar" role="banner">
        <div class="topbar-left">
          <button id="hamburger" class="hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="sidebar">
            <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="20" height="2" rx="1" fill="currentColor"/><rect y="6" width="20" height="2" rx="1" fill="currentColor"/><rect y="12" width="20" height="2" rx="1" fill="currentColor"/></svg>
          </button>
          <div class="brand-logo" style="margin-left:6px"><img src="{{ asset('/images/things/Logo1.png') }}" alt="logo"></div>
          <h1 class="page-title">Dashboard</h1>
        </div>
      </header>

      <div class="shell" id="shell">
        <main class="ad-main" id="adminDashboard" role="main" aria-live="polite">
          <div class="ad-grid">

            <div>
              <section class="ad-card ad-stock" aria-labelledby="stockTitle">
                <h3 id="stockTitle" class="ad-title">Stock Monitoring</h3>
                <div class="table-wrap" role="region" aria-label="Stock table">
                  <table class="ad-table" role="table" aria-describedby="stockTitle">
                    <thead>
                      <tr><th>Product Name</th><th>Stock Left</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                      @php $stock = $stock ?? [['name'=>'Pastel Garden Crochet Bouquet','left'=>11]]; @endphp
                      @foreach($stock as $s)
                        @php
                          $left=(int)($s['left'] ?? 0);
                          $cls=$left<=0?'badge-bad':($left<10?'badge-warn':'badge-good');
                          $dot=$left<=0?'red':($left<10?'yellow':'green');
                          $txt=$left<=0?'Out of Stock':($left<10?'Low Stock':'In Stock');
                        @endphp
                        <tr>
                          <td data-label="Product Name">{{ $s['name'] }}</td>
                          <td data-label="Stock Left">{{ $left }}</td>
                          <td data-label="Status" class="{{ $cls }}"><span class="dot {{ $dot }}"></span>{{ $txt }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </section>

              <section class="ad-card ad-recent" aria-labelledby="recentTitle" style="margin-top:18px">
                <h3 id="recentTitle" class="ad-title">Recent Orders</h3>
                <div class="table-wrap" role="region" aria-label="Recent orders">
                  <table class="ad-table" id="orders-table" role="table">
                    <thead>
                      <tr><th>Order ID</th><th>Customer</th><th>Status</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                      @php
                        $recent = $recentOrders ?? [
                          ['id'=>2,'name'=>'jericho pausal cappal','status'=>'pending','date'=>'Nov 26, 2025'],
                          ['id'=>1,'name'=>'jericho pausal cappal','status'=>'pending','date'=>'Nov 26, 2025'],
                        ];
                      @endphp
                      @foreach($recent as $o)
                        @php
                          $r = is_array($o)?$o:(array)$o;
                          $key  = strtolower(str_replace(' ','_', $r['status'] ?? 'pending'));
                          $cust = $r['customer'] ?? $r['name'] ?? '—';
                          $date = $r['date'] ?? (isset($r['created_at']) ? \Illuminate\Support\Carbon::parse($r['created_at'])->toFormattedDateString() : '—');
                          $url  = isset($r['id']) ? route('admin.orders.show', $r['id']) : '#';
                        @endphp
                        <tr onclick="location.href='{{ $url }}'" style="cursor:pointer" tabindex="0" aria-label="Open order {{ $r['id'] ?? '—' }}">
                          <td data-label="Order ID"><a href="{{ $url }}" class="link">#{{ $r['id'] ?? $r['order_id'] ?? '—' }}</a></td>
                          <td data-label="Customer">{{ $cust }}</td>
                          <td data-label="Status"><span class="ad-chip chip-{{ $key }}">{{ ucfirst(str_replace('_',' ',$key)) }}</span></td>
                          <td data-label="Date" class="ad-muted">{{ $date }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </section>
            </div>

            <div class="right-column">
              <aside class="ad-card ad-totals" aria-labelledby="totalsTitle">
                <div id="totalsTitle" class="ad-muted">Total Sales</div>
                @php $total = isset($totalSales) ? (float)$totalSales : 0; @endphp
                <div class="ad-kpi" id="kpi-total">₱ {{ number_format($total,0) }}</div>
                <canvas
                  id="sparkline"
                  class="sparkline"
                  aria-hidden="true"
                  style="height:56px;width:100%"
                  data-spark='@json($sparkline ?? array_fill(0,7,0))'
                ></canvas>
                <div class="ad-muted" style="margin-top:8px;font-size:13px">Last 7 days</div>
              </aside>

              <aside class="ad-card ad-rightbox" aria-labelledby="pendingTitle">
                <h3 id="pendingTitle" class="ad-title">Pending Deliveries</h3>
                <div class="list-wrap">
                  <div class="list" role="list" aria-live="polite">
                    @php
                      $pending = $pendingDeliveries ?? [
                        ['id'=>2,'status'=>'pending'],
                        ['id'=>1,'status'=>'pending'],
                        ['id'=>3,'status'=>'in_transit'],
                      ];
                    @endphp
                    @foreach($pending as $pd)
                      @php
                        $row = is_array($pd)?$pd:(array)$pd;
                        $id  = $row['id'] ?? null;
                        $orderNo = $row['order'] ?? $row['order_no'] ?? ($id ? '#'.$id : '—');
                        $label = ucfirst(str_replace('_',' ', strtolower($row['status'] ?? 'pending')));
                        $url   = $id ? route('admin.orders.show',$id) : '#';
                      @endphp
                      <div class="row">
                        <a href="{{ $url }}" class="link">Order {{ $orderNo }}</a>
                        <span class="ad-muted">{{ $label }}</span>
                      </div>
                    @endforeach
                  </div>
                </div>
              </aside>

              <aside class="ad-card" aria-labelledby="ratingsTitle">
                <h4 id="ratingsTitle" class="ad-title">Customer Ratings</h4>
                @php
                  $rating = $rating ?? ['name'=>'John Doe','product'=>'Product Name','score'=>0,'avg'=>0,'review'=>'No reviews yet.'];
                  $stars = (int)($rating['avg'] ?? $rating['score'] ?? 0);
                @endphp
                <div class="rating-block">
                  <div class="stars" aria-hidden="true" style="font-size:18px;color:var(--accent-400)">
                    @for($i=1;$i<=5;$i++) {!! $i <= $stars ? '★' : '☆' !!} @endfor
                  </div>
                  <div style="font-size:14px;font-weight:700;margin-top:6px">{{ (int)$rating['score'] }} <span class="ad-muted">/ 5</span></div>
                  <div class="small" style="margin-top:10px">
                    <div class="ad-muted">{{ $rating['name'] }}</div>
                    <div><strong>{{ $rating['product'] }}</strong></div>
                    <div class="ad-muted">{{ $rating['review'] }}</div>
                  </div>
                </div>
              </aside>

              <aside class="ad-card ad-products" aria-labelledby="productsTitle">
                <h3 id="productsTitle" class="ad-title">Products Sold</h3>
                <div class="table-wrap">
                  <table class="ad-table" role="table">
                    <thead>
                      <tr><th>Product Name</th><th>Units Sold</th><th>Revenue</th></tr>
                    </thead>
                    <tbody>
                      @php
                        $sold = $productsSold ?? [
                          ['name'=>'Headband','units'=>15,'revenue_cents'=>750000],
                          ['name'=>'Bracelet','units'=>8,'revenue_cents'=>330000],
                          ['name'=>'Keychain','units'=>5,'revenue_cents'=>180000],
                          ['name'=>'Brooch','units'=>2,'revenue_cents'=>90000],
                        ];
                      @endphp
                      @foreach($sold as $p)
                        @php
                          $row = is_array($p)?$p:(array)$p;
                          $name  = $row['name'] ?? $row['product'] ?? '—';
                          $units = (int)($row['units'] ?? $row['units_sold'] ?? 0);
                          $pesos = isset($row['revenue_cents']) ? $row['revenue_cents']/100 : (float)($row['revenue'] ?? 0);
                        @endphp
                        <tr>
                          <td data-label="Product Name">{{ $name }}</td>
                          <td data-label="Units Sold">{{ $units }}</td>
                          <td data-label="Revenue">₱ {{ number_format($pesos,0) }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </aside>
            </div>

          </div>
        </main>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>

  <script src="{{ asset('js/admin/dashboard.js') }}"></script>
</body>
</html>
