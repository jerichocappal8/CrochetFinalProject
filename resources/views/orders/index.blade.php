@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/orders/orders.css') }}">
<style>

</style>
@endpush

@php
  use Illuminate\Support\Facades\Storage;
  use Illuminate\Support\Str;
@endphp

@section('content')
<div id="cancel-modal" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="modal-panel" role="document" aria-labelledby="cancel-modal-title">
    <h3 id="cancel-modal-title">Why are you cancelling this order?</h3>
    <p class="small">Please choose a reason. This will be sent to the admin.</p>

    <label for="cancel-reason-select" style="display:block;font-weight:600;margin-bottom:8px;">Choose a reason</label>
    <select id="cancel-reason-select" aria-label="Reason for cancellation" style="margin-bottom:8px;">
      <option value="">Select a reason</option>
      <option value="Ordered by mistake">Ordered by mistake</option>
      <option value="Found a cheaper price elsewhere">Found a cheaper price elsewhere</option>
      <option value="Shipping is too slow">Shipping is too slow</option>
      <option value="Changed my mind">Changed my mind</option>
      <option value="Item unavailable / out of stock">Item unavailable / out of stock</option>
      <option value="Payment issue">Payment issue</option>
      <option value="I entered the wrong delivery address">I entered the wrong delivery address</option>
      <option value="Other">Other (write your reason)</option>
    </select>

    <div id="cancel-reason-text-wrap" style="margin-top:8px;display:none;">
      <label for="cancel-reason-text" style="display:block;font-weight:600;margin-bottom:8px;">Please tell us more</label>
      <textarea id="cancel-reason-text" rows="5" placeholder="Tell us why you want to cancel..."></textarea>
    </div>

    <div class="modal-actions">
      <button id="cancel-modal-close" type="button" class="btn btn-outline" style="padding:8px 14px;">Back</button>
      <button id="cancel-modal-submit" type="button" class="btn btn-primary" style="padding:8px 14px;background:#2e8b57;color:#fff;border-radius:8px;border:0;">Submit & Cancel Order</button>
    </div>

    <p id="cancel-modal-error" class="error" aria-live="assertive"></p>
  </div>
</div>

<div class="orders-page container">
    <div class="orders-header">
        <div class="orders-header-content">
            <div class="orders-icon">
                <img src="{{ asset('images/things/Logo1.png') }}" alt="Orders Icon">
            </div>
            <div>
                <h2 class="orders-title">My Orders</h2>
                <p class="orders-sub">Keep track of your crochet creations — pending, completed, or cancelled.</p>
            </div>
        </div>
        <div class="orders-divider"></div>
    </div>

    @if($orders->isEmpty())
        <div class="orders-empty">You have no orders yet.</div>
    @else
        <div class="orders-list">
            @foreach($orders as $order)
                @php
                    $items = $order->items ?? collect();
                    $computedTotal = $items->reduce(
                        fn($sum, $it) => $sum + ((($it->price_cents ?? 0)/100) * (int)$it->quantity),
                        0.0
                    );
                    $cancellableStatuses = ['pending','processing'];
                    $orderStatusKey = Str::lower($order->status ?? '');
                    $isCancellable = in_array($orderStatusKey, $cancellableStatuses);
                @endphp

                <article class="order-card" id="order-{{ $order->id }}" tabindex="0" data-order-id="{{ $order->id }}">
                    <header class="order-card-head">
                        <div class="order-head-left">
                            <span class="order-label">Order</span>
                            <span class="order-number">#{{ $order->id }}</span>
                            <span class="order-date">Order placed: {{ optional($order->created_at)->format('M j, Y') }}</span>
                        </div>
                        <div class="order-head-right">
                        </div>
                    </header>

                    <div class="order-card-body">
                        <div class="order-items">
                            @foreach($items as $it)
                                @php
                                    $imgUrl = null;

                                    if (!empty($it->product)) {
                                        $images = $it->product->images->sortByDesc('is_primary')->values();
                                        $firstImage = $images->first();
                                        if ($firstImage && !empty($firstImage->path)) {
                                            $imgUrl = preg_match('~^https?://~', $firstImage->path)
                                                ? $firstImage->path
                                                : Storage::url($firstImage->path);
                                        } elseif (!empty($it->product->image_url)) {
                                            $imgUrl = preg_match('~^https?://~', $it->product->image_url)
                                                ? $it->product->image_url
                                                : Storage::url($it->product->image_url);
                                        }
                                    }

                                    if (!$imgUrl && !empty($it->product_thumbnail)) {
                                        $imgUrl = preg_match('~^https?://~', $it->product_thumbnail)
                                            ? $it->product_thumbnail
                                            : asset($it->product_thumbnail);
                                    }

                                    if (!$imgUrl) {
                                        $imgUrl = 'https://picsum.photos/seed/'.$it->id.'/200/200';
                                    }
                                    $product    = $it->product ?? null;
                                    $productName = $product->name
                                        ?? ($it->name ?? ('Item #'.$it->id));
                                    $colorName = null;
                                    $colorHex  = null;

                                    if (!empty($it->color_id) && $product) {
                                        $byId = $product->colors->firstWhere('id', $it->color_id);
                                        if ($byId) {
                                            $colorName = $byId->name;
                                            $colorHex  = $byId->hex ?: null;
                                        }
                                    }

                                    if (!$colorName) {
                                        if (!empty($it->color)) {
                                            $colorName = $it->color;
                                        } elseif (!empty($it->color_name)) {
                                            $colorName = $it->color_name;
                                        }
                                    }

                                    if (!empty($it->color_hex)) {
                                        $colorHex = $it->color_hex;
                                    }

                                    if ($colorName && !$colorHex && $product) {
                                        $found = $product->colors->firstWhere('name', $colorName)
                                              ?: $product->colors->firstWhere('name', ucfirst($colorName));
                                        if ($found) {
                                            $colorHex = $found->hex ?: null;
                                        }
                                    }

                                    if (!$colorName && $product && $product->colors->isNotEmpty()) {
                                        $firstColor = $product->colors->first();
                                        $colorName  = $firstColor->name;
                                        $colorHex   = $firstColor->hex ?: null;
                                    }
                                @endphp

                                <div class="order-item">
                                    <div class="item-thumb">
                                        <img src="{{ $imgUrl }}" alt="{{ $productName }}">
                                    </div>
                                    <div class="item-meta">
                                        <div class="item-title">{{ $productName }}</div>
                                        <div class="item-sub">By: {{ $it->vendor_name ?? 'CrochetByRea' }}</div>

                                        <div class="item-opts">
                                            Qty: {{ $it->quantity }}
                                            @if($colorName)
                                                <span class="item-color">
                                                    • Color:
                                                    @if($colorHex)
                                                        <span class="color-swatch"
                                                              style="display:inline-block;width:14px;height:14px;border-radius:4px;margin:0 4px;border:1px solid rgba(0,0,0,0.1);background:{{ $colorHex }};">
                                                        </span>
                                                    @endif
                                                    <span>{{ $colorName }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="order-summary">
                            <div class="order-status">
                                <small class="status-label">Status</small>
                                <div class="status-value {{ Str::slug($order->status ?? 'unknown') }}" data-order-status>
                                    {{ $order->status_label ?? ucfirst($order->status) }}
                                </div>
                            </div>

                            <div class="order-total">
                                <small class="total-label">Total</small>
                                <div class="total-value">₱{{ number_format($computedTotal, 2) }}</div>
                            </div>
                        </div>
                    </div>

                    <footer class="order-card-foot">
                        <div class="foot-left">
                            <a href="{{ route('orders.chat.show', $order) }}" class="btn btn-outline">Open Chat</a>
                        </div>

                        <div class="foot-right" data-order-actions>
                            @if($order->status === \App\Models\Order::COMPLETED)
                                <a href="{{ route('customer.ratings.create', $order) }}" class="btn btn-primary">Rate</a>
                            @endif
                            @if($isCancellable)
                              <button
                                class="cancel-btn"
                                type="button"
                                data-cancel-url="{{ route('orders.cancel', $order) }}"
                                aria-label="Cancel order #{{ $order->id }}"
                              >
                                Cancel
                              </button>
                            @endif

                            <div class="order-inline-msg" role="status" aria-live="polite"></div>
                        </div>
                    </footer>
                </article>
            @endforeach
        </div>

        <div class="orders-pagination">
            {{ $orders->onEachSide(1)->links('vendor.pagination.simple-links') }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
  <script src="{{ asset('js/hover-order.js') }}"></script>
  <script src="{{ asset('js/orders-cancel.js') }}"></script>
@endpush
