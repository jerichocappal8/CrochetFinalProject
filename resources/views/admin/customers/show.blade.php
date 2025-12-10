<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Customer — {{ $customer->name ?? 'Customer' }} — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/admin/customers/customers-show.css') }}">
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
            <svg width="20" height="14" viewBox="0 0 20 14" fill="none" aria-hidden="true">
              <rect width="20" height="2" rx="1" fill="currentColor"/>
              <rect y="6" width="20" height="2" rx="1" fill="currentColor"/>
              <rect y="12" width="20" height="2" rx="1" fill="currentColor"/>
            </svg>
          </button>
          <div class="brand-logo" style="margin-left:6px"><img src="{{ asset('/images/things/Logo1.png') }}" alt="logo"></div>
          <h1 class="page-title">Customer Details</h1>
        </div>
      </header>

      <div class="shell" id="shell">
        <main class="ad-main" id="adminCustomer" role="main" aria-live="polite">
          <div class="ad-grid">

            <div>
              <section class="ad-card" aria-labelledby="custTitle">
                <h3 id="custTitle" class="ad-title">{{ $customer->name }}</h3>

                <div class="panel-body" style="padding:0">
                  <div style="padding:16px">
                    <div class="meta">
                      <div><span class="pill">Email</span> {{ $customer->email ?? '—' }}</div>

                      @php
                        $provName = null;
                        $cityName = null;
                        $brgyName = null;

                        if (! empty($customer->province_id)) {
                            $prov = \App\Models\Province::find($customer->province_id);
                            $provName = $prov ? $prov->name : null;
                        }
                        $provName = $provName ?: ($customer->province ?? null);

                        if (! empty($customer->city_id)) {
                            $ct = \App\Models\City::find($customer->city_id);
                            $cityName = $ct ? $ct->name : null;
                        }
                        $cityName = $cityName ?: ($customer->city ?? null);

                        if (! empty($customer->barangay_id)) {
                            $bg = \App\Models\Barangay::find($customer->barangay_id);
                            $brgyName = $bg ? $bg->name : null;
                        }
                        $brgyName = $brgyName ?: ($customer->barangay ?? null);

                        $parts = [
                            $customer->house_number ?? null,
                            $customer->street ?? null,
                            $brgyName,
                            $cityName,
                            $provName,
                            $customer->postal_code ?? null,
                        ];
                        $parts = array_filter(array_map(fn($p) => trim((string)$p), $parts));
                        $address = $parts ? implode(', ', $parts) : ($customer->address ?? null);
                      @endphp

                      <div><span class="pill">Address</span> {{ $address ?: '—' }}</div>
                      <div><span class="pill">Joined</span> {{ optional($customer->created_at)->toFormattedDateString() }}</div>

                      <div style="margin-top:12px;display:flex;gap:8px;align-items:center">
                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn" style="background:linear-gradient(180deg,rgba(255,255,255,0.6),var(--panel));border:1px solid rgba(20,16,12,0.04);">Edit</a>

                        <div style="margin-top:0;display:flex;gap:8px;align-items:center">
                          @if(!$customer->isArchived())
                            <form method="POST"
                                  action="{{ route('admin.customers.destroy', $customer) }}"
                                  onsubmit="return confirm('Archive this customer?')"
                                  style="margin:0;">
                              @csrf
                              @method('DELETE')
                              <button class="btn" type="submit" style="background:#f59e0b;color:#fff">
                                Archive
                              </button>
                            </form>
                          @else
                            <form method="POST"
                                  action="{{ route('admin.customers.restore', $customer->id) }}"
                                  style="margin:0;">
                              @csrf
                              <button class="btn" type="submit" style="background:#4ade80;color:#000">
                                Restore
                              </button>
                            </form>

                            <form method="POST"
                                  action="{{ route('admin.customers.force-delete', $customer->id) }}"
                                  onsubmit="return confirm('Permanently delete this customer? This cannot be undone.')"
                                  style="margin:0;">
                              @csrf
                              @method('DELETE')
                              <button class="btn" type="submit" style="background:var(--danger);color:#fff">
                                Delete Permanently
                              </button>
                            </form>
                          @endif
                        </div>
                      </div>
                    </div>

                    <h4 class="section-title" style="margin-top:18px">Order History</h4>

                    <div class="table-wrap">
                      <table class="ad-table orders" role="table" aria-label="Order history">
                        <thead>
                          <tr>
                            <th style="width:120px">Order ID</th>
                            <th style="width:200px">Date</th>
                            <th>Status</th>
                            <th style="width:150px">Amount</th>
                          </tr>
                        </thead>
                        <tbody>
                          @forelse($orders as $o)
                            @php
                              $status = strtolower(str_replace(' ','_', $o->status ?? 'pending'));
                              $label  = ucfirst(str_replace('_',' ', $status));
                              $chip   = match($status){
                                'shipped','in_transit','delivered' => 'chip-shipped',
                                'canceled','cancelled' => 'chip-canceled',
                                default => 'chip-pending',
                              };

                              $amount = 0.0;
                              $toPesos = function ($val) {
                                if (!is_numeric($val)) return 0.0;
                                $val = (float) $val;
                                if ($val >= 1000 && floor($val) == $val) {
                                  return $val / 100;
                                }
                                return $val;
                              };

                              if (isset($o->payment) && $o->payment) {
                                if (isset($o->payment->payment_amount) && is_numeric($o->payment->payment_amount)) {
                                  $amount = $toPesos($o->payment->payment_amount);
                                } elseif (isset($o->payment->amount_cents) && is_numeric($o->payment->amount_cents)) {
                                  $amount = (float) $o->payment->amount_cents / 100;
                                } elseif (isset($o->payment->amount) && is_numeric($o->payment->amount)) {
                                  $amount = $toPesos($o->payment->amount);
                                }
                              } else {
                                if (isset($o->total_cents) && is_numeric($o->total_cents)) {
                                  $amount = (float) $o->total_cents / 100;
                                } elseif (isset($o->total) && is_numeric($o->total)) {
                                  $amount = (float) $o->total;
                                }
                              }
                              $amount = round($amount, 2);
                            @endphp

                            <tr tabindex="0" onclick="location.href='{{ route('admin.orders.show', $o) }}'" style="cursor:pointer">
                              <td data-label="Order ID">#{{ $o->id }}</td>
                              <td data-label="Date">{{ optional($o->created_at)->toFormattedDateString() }}</td>
                              <td data-label="Status"><span class="ad-chip {{ $chip }}">{{ $label }}</span></td>
                              <td data-label="Amount" class="ad-muted">₱ {{ number_format($amount, 2) }}</td>
                            </tr>
                          @empty
                            <tr><td colspan="4">No orders.</td></tr>
                          @endforelse
                        </tbody>
                      </table>
                    </div>

                    <div style="margin-top:12px">
                      @if(method_exists($orders, 'links'))
                        {{ $orders->appends(request()->only(['q']))->links() }}
                      @endif
                    </div>
                  </div>
                </div>
              </section>
            </div>

            <div class="right-column">
              <aside class="ad-card ad-rightbox" aria-labelledby="summaryTitle">
                <h3 id="summaryTitle" class="ad-title">Summary</h3>

                <div class="ad-card" style="margin-top:8px;padding:12px">
                  @php
                    $qualStatuses = [
                      \App\Models\Order::PAID,
                      \App\Models\Order::SHIPPED,
                      \App\Models\Order::IN_TRANSIT,
                      \App\Models\Order::COMPLETED,
                    ];

                    $ordersCount = \App\Models\Order::where('customer_id', $customer->id)
                        ->whereIn('status', $qualStatuses)
                        ->count();

                    $totalCents = (int) \App\Models\Order::where('customer_id', $customer->id)
                        ->whereIn('status', $qualStatuses)
                        ->sum('total_cents');

                    if ($totalCents <= 0) {
                        $paymentSumCents = (int) \App\Models\Order::where('orders.customer_id', $customer->id)
                            ->whereIn('orders.status', $qualStatuses)
                            ->leftJoin('payments', 'payments.order_id', '=', 'orders.id')
                            ->sum(\DB::raw('COALESCE(payments.payment_amount, 0) * 100'));

                        if ($paymentSumCents > 0) {
                            $totalCents = $paymentSumCents;
                        }
                    }

                    $totalSpent = round($totalCents / 100, 2);
                  @endphp

                  <div style="display:flex;flex-direction:column;gap:12px">
                    <div style="background:var(--panel);border-radius:10px;padding:14px;box-shadow:var(--shadow);border:1px solid rgba(20,16,12,0.03)">
                      <div class="ad-muted">Total Orders</div>
                      <div class="ad-kpi">{{ number_format($ordersCount) }}</div>
                    </div>

                    <div style="background:var(--panel);border-radius:10px;padding:14px;box-shadow:var(--shadow);border:1px solid rgba(20,16,12,0.03)">
                      <div class="ad-muted">Total Spent</div>
                      <div class="ad-kpi">₱ {{ number_format($totalSpent, 2) }}</div>
                    </div>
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

  <script src="{{ asset('js/admin/customers-show.js') }}"></script>
</body>
</html>
