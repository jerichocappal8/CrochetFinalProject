<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Order #{{ $order->id ?? '—' }} — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/admin/orders/order-show.css') }}">
</head>
<body>
  @php use Illuminate\Support\Facades\Storage; @endphp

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
          <button type="submit" title="Logout" aria-label="Log out" class="btn" style="padding:12px 14px;border-radius:10px;display:flex;align-items:center;gap:8px;">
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
          <button id="hamburger" class="hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="sidebar" title="Open menu">
            <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <rect width="20" height="2" rx="1" fill="currentColor"/>
              <rect y="6" width="20" height="2" rx="1" fill="currentColor"/>
              <rect y="12" width="20" height="2" rx="1" fill="currentColor"/>
            </svg>
          </button>
          <div class="brand-logo" style="margin-left:6px"><img src="{{ asset('/images/things/Logo1.png') }}" alt="logo"></div>
          <h1 class="page-title">Order #{{ $order->id ?? '—' }}</h1>
        </div>
      </header>

      <div class="shell" id="shell" role="main">
        @php
          $items = $order->items ?? collect();
          $itemsTotal = $items->reduce(fn($sum,$it) => $sum + ((($it->price_cents ?? 0)/100) * (int)$it->quantity), 0.0);
          $orderTotal = ($order->total_cents ?? 0) / 100;
          $shippingFee = max(0, $orderTotal - $itemsTotal);
          $payment = $order->payment ?? null;
          $proofs = $payment && $payment->relationLoaded('proofs') ? $payment->proofs : ($payment?->proofs ?? collect());
          $firstProof = $proofs->first();
          $gcashRef = $order->gcash_reference ?? ($firstProof->reference ?? null);
          $paymentMethod = $order->payment_method ?? ($payment->payment_method ?? null);
        @endphp

        <div class="order-layout" role="region" aria-label="Order details and chat">
          <aside class="panel" aria-labelledby="order-heading">
            <div class="panel-head">
              <h2 id="order-heading">Order #{{ $order->id ?? '—' }}</h2>
              <div id="adminOrderStatusWrap" data-status-url="{{ route('admin.orders.status.api', $order) }}">
                <span id="adminStatusBadge" class="badge">{{ $order?->status_label ?? ucfirst($order->status ?? 'pending') }}</span>
              </div>
            </div>

            <div class="panel-body">
              <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="status-form" aria-label="Update order status" style="display:flex;gap:10px;align-items:center;margin-bottom:12px;">
                @csrf @method('PATCH')
                <label for="status" style="min-width:64px;color:var(--muted)">Status</label>
                <select id="status" name="status" style="padding:8px 10px;border-radius:8px;border:1px solid rgba(20,16,12,0.06);background:#fff">
                  @foreach([
                    \App\Models\Order::PENDING=>'Pending',
                    \App\Models\Order::PAID=>'Paid',
                    \App\Models\Order::SHIPPED=>'Shipped',
                    \App\Models\Order::IN_TRANSIT=>'In transit',
                    \App\Models\Order::COMPLETED=>'Completed',
                    \App\Models\Order::CANCELED=>'Canceled',
                  ] as $value=>$label)
                    <option value="{{ $value }}" @selected($order->status===$value)>{{ $label }}</option>
                  @endforeach
                </select>
                <button class="btn" type="submit" style="padding:8px 12px;border-radius:8px;border:0;background:var(--accent-600);color:#fff;cursor:pointer">Update</button>
              </form>

              <div aria-labelledby="details">
                <div id="details" style="font-weight:700;margin-bottom:8px">Details</div>

                @if(!empty($order->cancellation_reason))
                  <div class="kv" style="align-items:flex-start;">
                    <span style="margin-top:2px;">Cancellation reason</span>
                    <div style="font-weight:700; white-space:pre-wrap; color:#b00020; max-width:260px;">
                      {{ $order->cancellation_reason }}
                    </div>
                  </div>
                @endif

                @if(!empty($order->canceled_by) || !empty($order->canceled_at))
                  <div class="kv" style="align-items:flex-start;">
                    <span style="margin-top:2px;">Cancelled info</span>
                    <div style="font-weight:700; max-width:260px;">
                      @if($order->canceled_by)
                        @php $canceler = \App\Models\User::find($order->canceled_by); @endphp
                        By: {{ $canceler?->name ?? 'User #'.$order->canceled_by }}
                      @endif

                      @if($order->canceled_at)
                        <br>
                        At: {{ $order->canceled_at?->format('M j, Y h:i A') }}
                      @endif
                    </div>
                  </div>
                @endif

                <div class="kv"><span>Customer</span><b>{{ $order->customer->name ?? '—' }}</b></div>
                <div class="kv"><span>Date</span><b>{{ $order->created_at?->toFormattedDateString() ?? '—' }}</b></div>
                <div class="kv"><span>House / Unit #</span><b>{{ $order->house_number ?? '—' }}</b></div>
                <div class="kv"><span>Street</span><b>{{ $order->street ?? '—' }}</b></div>
                <div class="kv"><span>Barangay</span><b>{{ $order->barangay ?? '—' }}</b></div>
                <div class="kv"><span>City / Municipality</span><b>{{ $order->city ?? '—' }}</b></div>
                <div class="kv"><span>Province</span><b>{{ $order->province ?? '—' }}</b></div>
                <div class="kv"><span>Postal Code</span><b>{{ $order->postal_code ?? '—' }}</b></div>

                @if($order->shipping_address)
                  <div class="kv"><span>Full Address</span><b style="font-weight:700">{{ $order->shipping_address }}</b></div>
                @endif

                <div class="kv"><span>Payment method</span><b>{{ $paymentMethod ? ucfirst($paymentMethod) : '—' }}</b></div>

                @if(!empty($gcashRef))
                  <div class="kv" id="gcashRow">
                    <span>Gcash reference</span>
                    <div style="display:flex;gap:8px;align-items:center;">
                      <b id="gcashValue" style="font-family:monospace;">{{ $gcashRef }}</b>
                      <button type="button" class="copy-btn" id="copyGcash" style="background:var(--panel);border:1px solid rgba(20,16,12,0.04);padding:6px 8px;border-radius:8px;cursor:pointer">Copy</button>
                    </div>
                  </div>
                @endif

                @if($proofs->isNotEmpty())
                  <div class="kv">
                    <span>Payment proof</span>
                    <div>
                      @foreach($proofs as $proof)
                        @if($proof->file_path)
                          @php $url = Storage::url($proof->file_path); @endphp
                          <a href="{{ $url }}" target="_blank" style="display:inline-block;margin:0 6px 6px 0;">
                            <img src="{{ $url }}" alt="Payment proof" style="max-width:140px;max-height:140px;border-radius:8px;border:1px solid rgba(20,16,12,0.04);">
                          </a>
                        @endif
                      @endforeach
                    </div>
                  </div>
                @endif

                <div class="kv"><span>Items total</span><b class="price">₱{{ number_format($itemsTotal, 2) }}</b></div>

                @if($shippingFee > 0)
                  <div class="kv"><span>Shipping fee</span><b class="price">₱{{ number_format($shippingFee, 2) }}</b></div>
                @endif

                <div class="kv"><span>Grand total (items + shipping)</span><b class="price">₱{{ number_format($orderTotal, 2) }}</b></div>
              </div>

              <div style="margin-top:14px" aria-labelledby="items-title">
                <h4 id="items-title" style="margin:12px 0 8px 0;font-size:15px">Items</h4>

                @if($items->isEmpty())
                  <div class="ad-muted">No items</div>
                @else
                  <table class="items" role="table" aria-label="Order items">
                    <thead>
                      <tr>
                        <th>Item</th>
                        <th>Color</th>
                        <th class="qty">Qty</th>
                        <th class="money">Unit</th>
                        <th class="money">Subtotal</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($items as $it)
                        @php
                          $unit = (($it->price_cents ?? 0)/100);
                          $qty  = (int) $it->quantity;
                          $sub  = $unit * $qty;

                          $colorName = null;
                          $colorHex = null;
                          $colorId = null;

                          if (isset($it->color_id) && $it->color_id) $colorId = (int)$it->color_id;
                          elseif (is_array($it->meta ?? null) && isset($it->meta['color_id'])) $colorId = (int)$it->meta['color_id'];
                          elseif (is_object($it->meta ?? null) && data_get($it,'meta.color_id')) $colorId = (int) data_get($it,'meta.color_id');

                          if ($colorId && ($it->product ?? null)) {
                              $foundById = $it->product->colors->firstWhere('id',$colorId);
                              if ($foundById) { $colorName = $foundById->name; $colorHex = $foundById->hex ?: null; }
                          }

                          if (!$colorName) {
                              if (!empty($it->color)) $colorName = $it->color;
                              elseif (!empty($it->color_name)) $colorName = $it->color_name;
                              elseif (is_array($it->options ?? null) && !empty($it->options['color'])) $colorName = $it->options['color'];
                              elseif (is_array($it->meta ?? null) && !empty($it->meta['color'])) $colorName = $it->meta['color'];
                              elseif (is_object($it->options ?? null) && data_get($it,'options.color')) $colorName = data_get($it,'options.color');
                              elseif (is_object($it->meta ?? null) && data_get($it,'meta.color')) $colorName = data_get($it,'meta.color');
                          }

                          if (isset($it->color_hex) && $it->color_hex) $colorHex = $it->color_hex;
                          elseif (isset($it->colorHex) && $it->colorHex) $colorHex = $it->colorHex;
                          elseif (is_array($it->options ?? null) && !empty($it->options['color_hex'])) $colorHex = $it->options['color_hex'];
                          elseif (is_array($it->meta ?? null) && !empty($it->meta['color_hex'])) $colorHex = $it->meta['color_hex'];
                          elseif (is_object($it->options ?? null) && data_get($it,'options.color_hex')) $colorHex = data_get($it,'options.color_hex');
                          elseif (is_object($it->meta ?? null) && data_get($it,'meta.color_hex')) $colorHex = data_get($it,'meta.color_hex');

                          if (!$colorHex && $colorName && ($it->product ?? null)) {
                              $found = $it->product->colors->firstWhere('name',$colorName) ?? $it->product->colors->firstWhere('name',ucfirst($colorName));
                              if ($found) { $colorHex = $found->hex ?: $colorHex; if (!$colorName) $colorName = $found->name; }
                          }

                          if ((!$colorName) && ($it->product ?? null)) {
                              $firstColor = $it->product->colors->first();
                              if ($firstColor) { $colorName = $firstColor->name; $colorHex = $firstColor->hex ?: $colorHex; }
                          }
                        @endphp

                        <tr>
                          <td class="name">{{ $it->product->name ?? ('Item #'.$it->id) }}</td>
                          <td>
                            @if($colorName)
                              <div class="order-color" title="{{ $colorName }}">
                                @if($colorHex)
                                  <span class="swatch" style="background:{{ $colorHex }};"></span>
                                @else
                                  <span class="nohex" aria-hidden="true"></span>
                                @endif
                                <span>{{ $colorName }}</span>
                              </div>
                            @else
                              <span class="ad-muted">—</span>
                            @endif
                          </td>
                          <td class="qty">{{ $qty }}</td>
                          <td class="money">₱{{ number_format($unit, 2) }}</td>
                          <td class="money">₱{{ number_format($sub, 2) }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                    <tfoot>
                      <tr>
                        <td colspan="4" class="money" style="text-align:right;font-weight:700">Items total</td>
                        <td class="money" style="font-weight:700">₱{{ number_format($itemsTotal, 2) }}</td>
                      </tr>
                    </tfoot>
                  </table>
                @endif
              </div>
            </div>
          </aside>

          <section class="panel chat" aria-labelledby="messages-heading">
            <div class="panel-head">
              <div class="chat-hdr" id="messages-heading">Messages</div>
            </div>

            <div class="panel-body chat-body" id="thread"
                 role="log" aria-live="polite"
                 data-fetch-url="{{ route('admin.orders.chat.messages', $order) }}"
                 data-post-url="{{ route('admin.orders.chat.store', $order) }}">
              @forelse($order->messages as $m)
                <div class="msg {{ $m->from_admin ? 'me' : 'them' }}">
                  <div class="bubble">
                    @if($m->body)
                      <p>{{ $m->body }}</p>
                    @endif

                    @foreach($m->images as $img)
                      @php $imgUrl = Storage::url($img->path); @endphp
                      <div class="chat-attachment">
                        <img src="{{ $imgUrl }}" alt="Attachment" class="chat-image" style="max-width:200px;max-height:200px;border-radius:8px;cursor:pointer;">
                      </div>
                    @endforeach

                    <time datetime="{{ optional($m->created_at)->toIso8601String() }}">{{ optional($m->created_at)->diffForHumans() }}</time>
                  </div>
                </div>
              @empty
                <div class="ad-muted">No messages</div>
              @endforelse
            </div>

            <div class="panel-foot">
              <form method="POST" action="{{ route('admin.orders.chat.store', $order) }}" class="composer" id="composer-form" enctype="multipart/form-data" aria-label="Send message">
                @csrf
                <button type="button" class="composer-attach-btn" id="composer-attach-btn" title="Attach image" aria-label="Attach image">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l10.6-10.6a4 4 0 015.66 5.66l-9.19 9.19a2 2 0 01-2.83-2.83l8.49-8.49"/>
                  </svg>
                </button>

                <input id="composer-attachment" type="file" name="attachment" accept="image/*" hidden>

                <input id="composer-input" type="text" name="body" placeholder="Type a message" maxlength="2000" autocomplete="off">

                <button type="submit" class="btn" style="background:var(--accent-600);color:#fff;border-radius:10px;padding:10px 12px">Send</button>
              </form>

              <div class="composer-preview" id="composer-preview">
                <span class="composer-preview-name" id="composer-preview-name"></span>
                <button type="button" class="composer-preview-remove" id="composer-preview-remove" aria-label="Remove attachment" style="border:none;background:transparent;color:var(--danger);cursor:pointer">✕</button>
              </div>
            </div>
          </section>
        </div>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>

  <div id="image-lightbox" class="lightbox" aria-hidden="true" role="dialog" aria-label="Image preview">
    <img id="lightbox-img" src="" alt="Preview">
  </div>

  <script src="{{ asset('js/admin/order-show.js') }}"></script>
</body>
</html>
