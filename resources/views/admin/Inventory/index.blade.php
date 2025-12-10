<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Inventory — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/admin/inventory/inventory.css') }}">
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
          <h1 class="page-title">Inventory</h1>
        </div>
      </header>

      <div class="shell" id="shell" role="main">
        <main class="ad-main" aria-live="polite">
          <section class="ad-card inv-card" aria-labelledby="inventory-heading">
            <h2 id="inventory-heading" class="ad-title" style="margin-bottom:10px;">Inventory</h2>

            <div class="inv-header">
              <form class="inv-search" method="get" action="{{ route('admin.inventory.index') }}" role="search" aria-label="Search products">
                <input id="search-input" type="search" name="q" value="{{ $q ?? '' }}" placeholder="Search product name..." autocomplete="off" />
              </form>

              <div style="display:flex;gap:10px;align-items:center;">
                <a class="btn-edit" href="{{ route('admin.inventory.archived') }}">
                  Archived Products
                </a>
                <a class="btn-primary" href="{{ route('admin.inventory.create') }}">Add Product +</a>
              </div>
            </div>

            <div class="table-wrap">
              <table class="ad-table inv-table" role="table" aria-labelledby="inventory-heading">
                <thead>
                  <tr>
                    <th scope="col">Product Name</th>
                    <th scope="col" style="width:90px;text-align:right;padding-right:18px">Qty</th>
                    <th scope="col" style="width:120px;text-align:right;padding-right:18px">Price</th>
                    <th scope="col" style="width:160px;text-align:right;padding-right:6px"></th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($items as $p)
                    <tr data-id="{{ $p->id }}">
                      <td data-label="Product Name">
                        <div style="font-weight:600">{{ $p->name }}</div>
                        @if(!empty($p->sku))
                          <div class="row-sku">{{ $p->sku }}</div>
                        @endif
                      </td>
                      <td data-label="Qty" style="text-align:right;padding-right:18px">
                        {{ $p->inventory->stock_level ?? 0 }}
                      </td>
                      <td data-label="Price" class="price" style="text-align:right;padding-right:18px">
                        ₱ {{ number_format((($p->price_cents ?? 0) / 100), 0) }}
                      </td>
                      <td data-label="Actions">
                        <div class="act">
                          <a class="btn-edit" href="{{ route('admin.inventory.edit', $p) }}" aria-label="Edit {{ $p->name }}">Edit</a>
                          <form method="POST" action="{{ route('admin.inventory.destroy', $p) }}" class="del-form" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button
                              type="button"
                              class="btn-delete"
                              data-name="{{ $p->name }}"
                              data-action="{{ route('admin.inventory.destroy', $p) }}"
                            >
                              Archive
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4">No products.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            <div class="pagination" aria-hidden="true">
              {{ $items->appends(['q' => $q ?? ''])->links() }}
            </div>
          </section>
        </main>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>

  <div id="confirm-modal-backdrop" class="modal-backdrop" aria-hidden="true" role="dialog" aria-labelledby="confirm-modal-title" style="display:none">
    <div class="modal" role="document">
      <h3 id="confirm-modal-title">Archive product</h3>
      <p id="confirm-modal-text">Are you sure you want to archive this product? You can still restore it later.</p>
      <div class="row" style="display:flex;gap:10px;justify-content:flex-end;margin-top:14px">
        <button id="modal-cancel" class="btn btn-cancel" type="button" style="padding:8px 12px;border-radius:8px;background:transparent;border:1px solid rgba(20,16,12,0.06)">Cancel</button>
        <button id="modal-confirm" class="btn btn-confirm" type="button" style="padding:8px 12px;border-radius:8px;background:var(--danger);color:#fff;border:0">Archive</button>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/admin/inventory.js') }}"></script>
</body>
</html>
