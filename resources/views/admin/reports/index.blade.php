<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Reports — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/admin/reports/reports-index.css') }}">
</head>
<body>
  <div class="layout" id="appLayout">
    <aside class="side" id="sidebar" aria-label="Main sidebar">
      <div class="brand" role="banner">
        <div class="brand-logo">
          <img src="{{ asset('/images/things/Logo1.png') }}" alt="CrochetByRea">
        </div>
        <div>
          <strong>CrochetByRea</strong>
          <div class="brand-sub">Admin</div>
        </div>
      </div>

      <nav class="nav" role="navigation" aria-label="Primary">
        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url()->current() }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M3 3h8v8H3V3zM13 3h8v5h-8V3zM13 10h8v11h-8V10zM3 13h8v8H3v-8z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Dashboard</span>
        </a>

        <a href="{{ Route::has('admin.inventory.index') ? route('admin.inventory.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M3 7l9-4 9 4v10l-9 4-9-4V7z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Inventory</span>
        </a>

        <a href="{{ Route::has('admin.sales.index') ? route('admin.sales.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M3 17l6-6 4 4 7-7" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Sales</span>
        </a>

        <a href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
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

        <a href="{{ Route::has('admin.ratings.index') ? route('admin.ratings.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
            <path d="M12 3l2.5 5.1 5.6.8-4 4 1 5.8-5-2.6-5 2.6 1-5.8-4-4 5.6-.8L12 3z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>Ratings</span>
        </a>

        <a href="{{ Route::has('admin.reports.index') ? route('admin.reports.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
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

        <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : url()->current() }}" class="logout-inline" aria-label="Logout form">
          @csrf
          <button
            type="submit"
            title="Logout"
            aria-label="Log out"
            class="btn"
            style="padding:12px 14px;border-radius:10px;"
          >
            <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
              <path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M13 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="btn-text" style="font-size:16px;font-weight:700">Logout</span>
          </button>
        </form>

        <div class="spacer" aria-hidden="true"></div>
      </nav>
    </aside>

    <main class="main" id="main">
      <header class="topbar" role="banner">
        <div class="topbar-left">
          <button
            id="hamburger"
            class="hamburger"
            aria-label="Open menu"
            aria-expanded="false"
            aria-controls="sidebar"
          >
            <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <rect width="20" height="2" rx="1" fill="currentColor"/>
              <rect y="6" width="20" height="2" rx="1" fill="currentColor"/>
              <rect y="12" width="20" height="2" rx="1" fill="currentColor"/>
            </svg>
          </button>
          <div class="brand-logo" style="margin-left:6px">
            <img src="{{ asset('/images/things/Logo1.png') }}" alt="logo">
          </div>
          <h1 class="page-title">Reports</h1>
        </div>
      </header>

      <div class="shell" id="shell">
        <div class="obox">
          <section class="card" aria-labelledby="reportsTitle">
            <div class="reports-head">
              <h1 id="reportsTitle" class="reports-title">Reports</h1>

              <form class="generate-form" method="POST" action="{{ route('admin.reports.generate') }}">
                @csrf
                <label for="type">Type</label>
                <select name="type" id="type" aria-label="Report type">
                  <option value="daily">Daily</option>
                  <option value="weekly" selected>Weekly</option>
                  <option value="monthly">Monthly</option>
                </select>
                <button type="submit">Generate</button>
              </form>
            </div>

            <div class="table-wrap" role="table" aria-label="Reports table">
              <div class="table-head">
                Generated reports
              </div>

              <div class="table-body" id="reports-table-body">
                <table class="ad-table" role="table" aria-label="Reports list">
                  <thead>
                    <tr>
                      <th>Type</th>
                      <th>Period</th>
                      <th>Orders</th>
                      <th>Revenue</th>
                      <th>Created</th>
                    </tr>
                  </thead>

                  <tbody id="reports-tbody">
                    @forelse($reports as $r)
                      <tr tabindex="0">
                        <td data-label="Type">
                          {{ ucfirst($r->report_type ?? ($r['report_type'] ?? '—')) }}
                        </td>
                        <td data-label="Period">
                          @php
                            $start = $r->period_start ?? ($r['period_start'] ?? null);
                            $end   = $r->period_end   ?? ($r['period_end'] ?? null);
                          @endphp
                          {{ $start ? \Illuminate\Support\Carbon::parse($start)->toFormattedDateString() : '—' }}
                           –
                          {{ $end ? \Illuminate\Support\Carbon::parse($end)->toFormattedDateString() : '—' }}
                        </td>
                        <td data-label="Orders">
                          {{ $r->data['orders_count'] ?? ($r['data']['orders_count'] ?? 0) }}
                        </td>
                        <td data-label="Revenue">
                          ₱{{ number_format($r->data['revenue'] ?? ($r['data']['revenue'] ?? 0), 2) }}
                        </td>
                        <td data-label="Created">
                          {{ isset($r->created_at) ? \Illuminate\Support\Carbon::parse($r->created_at)->toDayDateTimeString() : '—' }}
                        </td>
                      </tr>
                    @empty
                      <tr><td colspan="5">No reports yet.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>

              <div class="pager">
                @if(method_exists($reports, 'links'))
                  <div style="display:none">{{ $reports->links() }}</div>
                @endif
              </div>
            </div>
          </section>
        </div>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop"></div>

  <script src="{{ asset('js/admin/reports-index.js') }}"></script>
</body>
</html>
