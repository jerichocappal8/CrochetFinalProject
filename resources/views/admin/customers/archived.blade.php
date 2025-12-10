<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Customers — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/admin/customers/archived.css') }}">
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
          <h1 class="page-title">Customers</h1>
        </div>

        <div style="display:flex;gap:8px;align-items:center">
          <form method="GET" action="{{ route('admin.customers.index') }}" style="display:flex;gap:8px;align-items:center">
            <input type="hidden" name="show" value="{{ $show ?? 'active' }}">
            <input type="search" name="q" placeholder="Search customers" value="{{ $q ?? '' }}" style="padding:8px 10px;border-radius:8px;border:1px solid rgba(20,16,12,0.06);width:240px">
            <button class="btn" type="submit">Search</button>
          </form>
        </div>
      </header>

      <div class="shell" id="shell">
        <main class="ad-main" id="adminCustomers" role="main" aria-live="polite">
          <div class="ad-grid">

            <div>
              <section class="ad-card" aria-labelledby="listTitle">
                <h3 id="listTitle" class="ad-title">Customer List</h3>

                <div class="tabs" role="tablist" aria-label="Customer view">
                  @php $cur = $show ?? 'active'; @endphp
                  <a href="{{ route('admin.customers.index', array_merge(request()->except('page'), ['show'=>'active'])) }}" class="tab {{ $cur === 'active' ? 'active' : '' }}">Active</a>
                  <a href="{{ route('admin.customers.index', array_merge(request()->except('page'), ['show'=>'archived'])) }}" class="tab {{ $cur === 'archived' ? 'active' : '' }}">Archived</a>
                </div>

                <div class="table-wrap">
                  <table class="ad-table" role="table" aria-label="Customers table">
                    <thead>
                      <tr>
                        <th style="width:40%">Name</th>
                        <th style="width:30%">Email</th>
                        <th style="width:15%">Status</th>
                        <th style="width:15%">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($customers as $c)
                        @php
                          $isArchived = method_exists($c, 'isArchived') ? $c->isArchived() : (!is_null($c->archived_at));
                        @endphp
                        <tr tabindex="0">
                          <td data-label="Name">
                            <a href="{{ route('admin.customers.show', $c) }}" class="link">{{ $c->name ?? ($c->email ?? '—') }}</a>
                            <div class="muted-xs">Joined: {{ optional($c->created_at)->toFormattedDateString() }}</div>
                          </td>
                          <td data-label="Email">{{ $c->email ?? '—' }}</td>
                          <td data-label="Status">
                            @if($isArchived)
                              <span class="ad-chip chip-archived">Archived</span>
                            @else
                              <span class="ad-chip chip-active">Active</span>
                            @endif
                          </td>
                          <td data-label="Actions">
                            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                              <a href="{{ route('admin.customers.edit', $c) }}" class="btn">Edit</a>

                              @if(!$isArchived)
                                <form method="POST" action="{{ route('admin.customers.destroy', $c) }}" onsubmit="return confirm('Archive this customer?')" style="margin:0">
                                  @csrf @method('DELETE')
                                  <button class="btn" type="submit" style="background:#f59e0b;color:#fff">Archive</button>
                                </form>
                              @else
                                <form method="POST" action="{{ route('admin.customers.restore', $c->id) }}" style="margin:0">
                                  @csrf
                                  <button class="btn" type="submit" style="background:#4ade80;color:#000">Restore</button>
                                </form>

                                <form method="POST" action="{{ route('admin.customers.force-delete', $c->id) }}" onsubmit="return confirm('Permanently delete this customer? This cannot be undone.')" style="margin:0">
                                  @csrf @method('DELETE')
                                  <button class="btn" type="submit" style="background:var(--danger);color:#fff">Delete</button>
                                </form>
                              @endif
                            </div>
                          </td>
                        </tr>
                      @empty
                        <tr><td colspan="4">No customers found.</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                <div style="margin-top:12px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
                  <div class="muted-xs">Showing {{ $customers->firstItem() ?? 0 }}–{{ $customers->lastItem() ?? 0 }} of {{ $customers->total() ?? 0 }}</div>
                  <div>
                    @if(method_exists($customers,'links'))
                      {{ $customers->appends(request()->only(['q','show']))->links() }}
                    @endif
                  </div>
                </div>

              </section>
            </div>

            <div class="right-column">
              <aside class="ad-card ad-rightbox" aria-labelledby="summaryTitle">
                <h3 id="summaryTitle" class="ad-title">Summary</h3>
                <div style="display:flex;flex-direction:column;gap:12px">
                  <div style="background:var(--panel);border-radius:10px;padding:14px;box-shadow:var(--shadow);border:1px solid rgba(20,16,12,0.03)">
                    <div class="ad-muted">Total Customers</div>
                    <div class="ad-kpi">{{ number_format(\App\Models\Customer::count()) }}</div>
                  </div>

                  <div style="background:var(--panel);border-radius:10px;padding:14px;box-shadow:var(--shadow);border:1px solid rgba(20,16,12,0.03)">
                    <div class="ad-muted">Archived</div>
                    <div class="ad-kpi">{{ number_format(\App\Models\Customer::whereNotNull('archived_at')->count()) }}</div>
                  </div>
                </div>
              </aside>
            </div>

          </div>
        </main>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>

  <script src="{{ asset('js/admin/archived.js') }}"></script>
</body>
</html>
