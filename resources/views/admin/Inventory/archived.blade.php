<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Archived Products — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/admin/inventory/inventory-archived.css') }}">
</head>
<body>
  <div class="layout" id="appLayout">
    <aside class="side" id="sidebar" aria-label="Main sidebar">
      <div class="brand" role="banner">
        <div class="brand-logo"><img src="{{ asset('/images/things/Logo1.png') }}" alt="CrochetByRea"></div>
        <div>
          <strong>CrochetByRea</strong>
          <div class="brand-sub">Admin</div>
        </div>
      </div>

      <nav class="nav" role="navigation" aria-label="Primary">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M3 3h8v8H3V3zM13 3h8v5h-8V3zM13 10h8v11h-8V10zM3 13h8v8H3v-8z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.inventory.index') }}" class="{{ request()->routeIs('admin.inventory.index') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M3 7l9-4 9 4v10l-9 4-9-4V7z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Inventory</span>
        </a>

        <a href="{{ route('admin.sales.index') }}" class="{{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M3 17l6-6 4 4 7-7" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Sales</span>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Orders</span>
        </a>

        <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
          <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2" />
          <path d="M5 19c0-3 3-5 7-5s7 2 7 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg><span>Customers</span>
</a>

        <a href="{{ route('admin.ratings.index') }}" class="{{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M12 3l2.5 5.1 5.6.8-4 4 1 5.8-5-2.6-5 2.6 1-5.8-4-4 5.6-.8L12 3z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Ratings</span>
        </a>

        <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Reports</span>
        </a>

        <a href="{{ route('admin.payment_methods.edit', 'gcash') }}" class="{{ request()->routeIs('admin.payment_methods.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" width="18" height="18">
            <path d="M12 3l9 4v10l-9 4-9-4V7l9-4z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>QR Setup</span>
        </a>

        <div class="separator" aria-hidden="true"></div>

        <form method="POST" action="{{ route('admin.logout') }}" class="logout-inline" aria-label="Logout form">
          @csrf
          <button type="submit" title="Logout" aria-label="Log out" class="btn" style="padding:12px 14px;border-radius:10px;">
            <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
              <path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M13 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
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
          <div class="brand-logo" style="margin-left:6px">
            <img src="{{ asset('/images/things/Logo1.png') }}" alt="logo">
          </div>
          <h1 class="page-title">Archived Products</h1>
        </div>
      </header>

      <div class="shell" id="shell">
        <section class="ad-card" aria-labelledby="archivedTitle">
          <div class="search-row">
            <h1 id="archivedTitle" class="archived-heading">Archived Products</h1>

            <div class="search-row-right">
              <form method="GET" action="{{ route('admin.inventory.archived') }}">
                <input type="text" name="q" value="{{ $q }}" placeholder="Search name or SKU…">
                <button class="btn" type="submit">Search</button>
              </form>
            </div>
          </div>

          <div style="margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
            <a href="{{ route('admin.inventory.index') }}" class="pill-link">← Back to active inventory</a>
            <span class="hint" style="font-size:13px;color:var(--muted);">
            </span>
          </div>

          <div class="table-wrap">
            <table class="ad-table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>SKU</th>
                  <th>Category</th>
                  <th>Price</th>
                  <th>Stock</th>
                  <th>Archived at</th>
                  <th style="text-align:right;">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($items as $item)
                  <tr>
                    <td data-label="Name">
                      <div style="display:flex;flex-direction:column;gap:2px">
                        <span>{{ $item->name }}</span>
                        @if($item->primaryImage)
                          <span style="font-size:11px;color:var(--muted);">ID: {{ $item->id }}</span>
                        @endif
                      </div>
                    </td>
                    <td data-label="SKU">{{ $item->sku ?? '—' }}</td>
                    <td data-label="Category">{{ $item->category ?? '—' }}</td>
                    <td data-label="Price">₱{{ number_format(($item->price_cents ?? 0)/100, 2) }}</td>
                    <td data-label="Stock">{{ $item->inventory->stock_level ?? 0 }}</td>
                    <td data-label="Archived at">
                      <span class="badge">
                        {{ optional($item->deleted_at)->format('Y-m-d H:i') ?? '—' }}
                      </span>
                    </td>
                    <td data-label="Actions" style="text-align:right;">
                      <div style="display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                        <form method="POST" action="{{ route('admin.inventory.restore', $item->id) }}">
                          @csrf
                          <button type="submit" class="btn btn-primary" onclick="return confirm('Restore this product?');">
                            Restore
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" style="text-align:center;padding:18px 8px;color:var(--muted);">
                      No archived products found.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if($items->hasPages())
            <div class="pagination">
              {{ $items->onEachSide(1)->links() }}
            </div>
          @endif
        </section>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>

  <script src="{{ asset('js/admin/inventory-archived.js') }}"></script>
</body>
</html>
