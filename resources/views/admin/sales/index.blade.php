<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Sales — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/admin/sales/sales-index.css') }}">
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
            <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <rect width="20" height="2" rx="1" fill="currentColor"/>
              <rect y="6" width="20" height="2" rx="1" fill="currentColor"/>
              <rect y="12" width="20" height="2" rx="1" fill="currentColor"/>
            </svg>
          </button>
          <div class="brand-logo" style="margin-left:6px"><img src="{{ asset('/images/things/Logo1.png') }}" alt="logo"></div>
          <h1 class="page-title">Sales</h1>
        </div>
      </header>

      <div class="shell" id="shell">
        <main class="sales-main" role="main" aria-live="polite">
          <section class="sales-box" role="region" aria-label="Sales summary">
            <div class="stats">
              <div>
                <div class="val"><span class="peso">₱</span>{{ number_format($totalSales ?? 0, 0) }}</div>
                <div class="label">Total Sales</div>
              </div>

              <div class="sep" aria-hidden="true"></div>

              <div>
                <div class="val">{{ number_format($ordersCount ?? 0) }}</div>
                <div class="label">Orders</div>
              </div>
            </div>
          </section>

          <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;flex-wrap:wrap;">
            <div class="controls">
              <input id="product-search" class="search" placeholder="Search products..." type="search" aria-label="Search products">
              <button id="export-csv" class="btn secondary" title="Export visible products to CSV">Export CSV</button>
              <button id="clear-search" class="btn secondary" title="Clear search">Clear</button>
            </div>

            <div class="small-muted" style="white-space:nowrap"></div>
          </div>

          <section class="products-card" role="region" aria-label="Products sold">
            <h3>Products Sold</h3>

            @php $ps = collect($productsSold ?? []); @endphp

            @if($ps->isEmpty())
              <div class="small-muted">No products sold yet.</div>
            @else
              <table id="products-table" class="products" role="table" aria-label="Products sold table">
                <thead>
                  <tr>
                    <th class="col-name sortable" data-key="name">Product Name</th>
                    <th class="col-units sortable text-right" data-key="units">Units Sold</th>
                    <th class="col-rev sortable text-right" data-key="revenue">Revenue</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($ps as $prod)
                    @php
                      $name = $prod['name'] ?? $prod->name ?? '—';
                      $units = (int) ($prod['units'] ?? $prod->units ?? $prod['units_sold'] ?? $prod->units_sold ?? 0);
                      $revenue_cents = (int) ($prod['revenue_cents'] ?? $prod->revenue_cents ?? 0);
                      $revenue_pesos = $revenue_cents / 100;
                    @endphp
                    <tr data-name="{{ strtolower($name) }}" data-units="{{ $units }}" data-revenue="{{ $revenue_pesos }}">
                      <td class="col-name">{{ $name }}</td>
                      <td class="col-units text-right">{{ number_format($units) }}</td>
                      <td class="col-rev text-right">₱ {{ number_format($revenue_pesos, 0) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            @endif
          </section>
        </main>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>

  <script src="{{ asset('js/admin/sales-index.js') }}"></script>
</body>
</html>
