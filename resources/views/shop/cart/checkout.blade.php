@extends('layouts.app')

@php
  use Illuminate\Support\Facades\Storage;
  use App\Models\PaymentMethod;

  $methods = PaymentMethod::whereIn('key', ['gcash','cod'])->where('active', true)->get()->keyBy('key');
  $gcashMethod = $methods->get('gcash');
  $codMethod   = $methods->get('cod');

  // money stuff
  $itemsSubtotalCents = $cartItems->sum(function ($item) {
      return $item->quantity * ($item->product->price_cents ?? 0);
  });
  $itemsSubtotal = $itemsSubtotalCents / 100;

  $shippingFeeCents = $shippingFeeCents ?? 0;
  $shippingFee      = $shippingFeeCents / 100;
  $shippingType     = $shippingType ?? 'pickup';

  if ($shippingType === 'pickup') {
      $shippingLabel = 'Pickup (Free)';
  } else {
      $shippingLabel = 'Delivery: ₱' . number_format($shippingFee, 2);
  }

  $orderTotal = $itemsSubtotal + $shippingFee;
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/orders/checkout.css') }}">
@endpush

@section('content')
<div class="checkout-container">
  <header class="checkout-header">
    <h1>Checkout</h1>
    <p class="muted">Secure payment · Fast delivery</p>
  </header>

  <main class="checkout-grid">
    <section class="checkout-form card">
      <form
        id="checkoutForm"
        action="{{ route('cart.checkout') }}"
        method="POST"
        enctype="multipart/form-data"
      >
        @csrf

        <fieldset class="group">
          <legend>Customer Information</legend>

          <label for="name">Full name</label>
          <input type="text" id="name" name="name" value="{{ $customer->name }}" required>

          <label for="phone">Phone number</label>
          <input type="tel" id="phone" name="phone"
                 value="{{ $customer->phone ?? '' }}"
                 pattern="[0-9+\-() ]{6,20}" inputmode="tel" required>

          <div class="row two-cols">
            <div>
              <label for="house_number">House / Unit #</label>
              <input type="text" id="house_number" name="house_number"
                    value="{{ old('house_number', $customer->house_number ?? '') }}" required>
            </div>
            <div>
              <label for="postal_code">Postal code</label>
              <input type="text" id="postal_code" name="postal_code"
                    value="{{ old('postal_code', $customer->postal_code ?? '') }}">
            </div>
          </div>

          <label for="street">Street</label>
          <input type="text" id="street" name="street"
                value="{{ old('street', $customer->street ?? '') }}" required>

          <div class="row two-cols">
            <div>
              <label for="barangay">Barangay</label>
              <input type="text" id="barangay" name="barangay"
                    value="{{ old('barangay', $barangayName) }}"
                    readonly required>
            </div>
            <div>
              <label for="city">City / Municipality</label>
              <input type="text" id="city" name="city"
                    value="{{ old('city', $cityName) }}"
                    readonly required>
            </div>
          </div>

          <label for="province">Province</label>
          <input type="text" id="province" name="province"
                value="{{ old('province', $provinceName) }}"
                readonly required>
          <p style="color:#888; font-size:0.9rem; margin-top:6px;">
            If this address is incorrect, please update it in your profile settings.
          </p>

          <input type="hidden" name="shipping_address" id="shipping_address"
                value="{{ old('shipping_address') }}">
        </fieldset>

        <fieldset class="group">
          <legend>Payment method</legend>

          {{-- If shipping is pickup, restrict to COD only --}}
          @if($shippingType === 'pickup')
            {{-- show a readonly notice and set hidden payment_method to cod --}}
            <div class="muted" style="margin-bottom:8px;">
              Pickup selected — in-person payment only. (Cash on delivery / Pay at pickup)
            </div>
            <input type="hidden" name="payment_method" value="cod" />
            <div class="payment-options" role="radiogroup" aria-label="Payment method">
              <label style="font-weight:600;">
                <input type="radio" name="payment_method_visible" value="cod" checked disabled>
                Cash on Delivery
              </label>
            </div>
          @else
            {{-- shipping is delivery: show both payment options when available --}}
            <div class="payment-options" role="radiogroup" aria-label="Payment method">
              @if($gcashMethod)
                <label>
                  <input type="radio" name="payment_method" value="gcash"
                    {{ old('payment_method', 'gcash') === 'gcash' ? 'checked' : '' }}
                    required>
                  Gcash
                </label>
              @endif

              <label style="margin-left:1rem;">
              </label>
            </div>
          @endif
          <div id="gcashQrWrap" style="margin-top:12px; display:none;">
            <p>Scan this QR to pay with Gcash:</p>

            @if($gcashMethod && $gcashMethod->qrUrl())
              <img id="gcashQrImage" src="{{ $gcashMethod->qrUrl() }}" alt="Gcash QR" style="max-width:260px; height:auto; border:1px solid #eee; padding:10px;">
            @else
              <div style="padding:12px; border:1px dashed #ccc; max-width:260px;">
                <em>Gcash QR not set. Admin must upload a QR code in the admin panel.</em>
              </div>
            @endif

            <div style="margin-top:10px;">
              <label for="gcash_reference">Gcash transaction reference (Optional)</label>
              <input type="text" id="gcash_reference" name="gcash_reference"
                    value="{{ old('gcash_reference') }}"
                    placeholder="Enter transaction ref or last 4 digits"
                    autocomplete="off" maxlength="64" aria-describedby="gcashHelp">
              <div id="gcashHelp" class="form-note">
                After paying, paste the transaction reference here so we can confirm the payment faster.
              </div>
            </div>

            <div style="margin-top:12px;">
              <label for="gcash_proof">Upload Gcash payment screenshot (Optional)</label>
              <input
                type="file"
                id="gcash_proof"
                name="gcash_proof"
                accept="image/*"
              >
              <div class="form-note">
                You can upload a screenshot of your Gcash receipt so we can verify your payment faster.
              </div>
            </div>
          </div>

        </fieldset>

        <div class="form-actions" style="margin-top:16px;">
          <button type="button" id="reviewBtn" class="btn primary">Review order</button>
        </div>

      </form>
    </section>

    <aside class="summary card" id="orderSummary">
      <div class="summary-inner">
        <h3>Order summary</h3>

        {{-- high level amounts --}}
        <ul class="summary-list">
          <li>Subtotal: <strong id="checkout-subtotal">₱{{ number_format($itemsSubtotal, 2) }}</strong></li>
          <li>Shipping: <strong id="checkout-shipping-text">{{ $shippingLabel }}</strong></li>
          <li class="total">Total: <strong id="checkout-total-amount">₱{{ number_format($orderTotal, 2) }}</strong></li>
        </ul>

        <button type="button" id="checkoutBtn" class="btn full primary">Complete purchase</button>

        {{-- items breakdown --}}
        <details class="items-breakdown">
          <summary>View items</summary>
          <ul class="items-list">
            @foreach($cartItems as $item)
              @php
                $product    = $item->product;
                $initialImg = null;

                if (isset($product->images) && $product->images->isNotEmpty()) {
                    $images = $product->images->sortByDesc('is_primary')->values();
                    $first  = $images->first();
                    if ($first && !empty($first->path)) {
                        $initialImg = preg_match('~^https?://~', $first->path)
                            ? $first->path
                            : Storage::url($first->path);
                    }
                }

                if (!$initialImg && !empty($product->image_url)) {
                    $initialImg = preg_match('~^https?://~', $product->image_url)
                        ? $product->image_url
                        : Storage::url($product->image_url);
                }

                if (!$initialImg) {
                    $initialImg = asset('images/placeholder.png');
                }
              @endphp

              <li class="item">
                <img
                  src="{{ $initialImg }}"
                  alt="{{ $product->name }}"
                  loading="lazy"
                  width="64"
                  height="64"
                  onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}';"
                >
                <div>
                  <div class="name">{{ $product->name }}</div>
                  <div class="meta">{{ $item->quantity }} × ₱{{ number_format(($product->price_cents ?? 0) / 100, 2) }}</div>
                </div>
              </li>
            @endforeach
          </ul>
        </details>
      </div>
    </aside>
  </main>

  <!-- Lightweight confirmation modal -->
  <div id="confirmModal" class="modal" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <h2 id="modalTitle">Confirm Purchase</h2>
      <p id="modalSummary">Please review your details and confirm to complete the purchase.</p>

      <div class="modal-actions" style="display:flex; gap:8px; justify-content:flex-end; margin-top:12px;">
        <button id="modalCancel" class="btn">Cancel</button>
        <button id="modalConfirm" class="btn primary">Confirm purchase</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // elements
  const qrWrap        = document.getElementById('gcashQrWrap');
  const checkoutBtn   = document.getElementById('checkoutBtn');
  const form          = document.getElementById('checkoutForm');
  const reviewBtn     = document.getElementById('reviewBtn');
  const confirmModal  = document.getElementById('confirmModal');
  const modalConfirm  = document.getElementById('modalConfirm');
  const modalCancel   = document.getElementById('modalCancel');
  const gcashRefInput = document.getElementById('gcash_reference');
  const gcashProof    = document.getElementById('gcash_proof');

  // Data from server
  const shippingLabel = @json($shippingLabel);
  const orderTotal    = @json('₱' . number_format($orderTotal, 2));
  const shippingType  = @json($shippingType);

  // determine current payment selection (if radios exist)
  function getSelectedPayment() {
    const sel = document.querySelector('input[name="payment_method"]:checked');
    return sel ? sel.value : (shippingType === 'pickup' ? 'cod' : null);
  }

  // Show GCASH area only when:
  // - shippingType !== 'pickup'
  // - AND payment_method === 'gcash'
  function toggleQr() {
    // if server-side pickup, never show GCASH
    if (shippingType === 'pickup') {
      if (qrWrap) qrWrap.style.display = 'none';
      return;
    }

    const selected = getSelectedPayment();
    if (selected === 'gcash') {
      if (qrWrap) qrWrap.style.display = 'block';
    } else {
      if (qrWrap) qrWrap.style.display = 'none';
    }
  }

  // wire up change events for payment radios if they exist
  const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
  paymentRadios.forEach(r => r.addEventListener('change', toggleQr));

  // initial call
  toggleQr();

  // Modal & review summary
  function buildSummaryText() {
    // determine visible method, account for server-side pickup forcing cod
    const selected = getSelectedPayment() || (shippingType === 'pickup' ? 'cod' : 'none');
    let txt = 'Payment method: ' + selected.toUpperCase() + '. ';
    txt += 'Shipping: ' + shippingLabel + '. ';
    txt += 'Order total: ' + orderTotal + '. ';

    if (selected === 'gcash') {
      const ref = (gcashRefInput && gcashRefInput.value || '').trim();
      if (ref.length) {
        txt += 'GCash reference: ' + ref + '. ';
      } else {
        txt += 'No GCash reference provided. ';
      }

      if (gcashProof && gcashProof.files.length > 0) {
        txt += 'Proof screenshot attached: ' + gcashProof.files[0].name + '.';
      } else {
        txt += 'No proof screenshot attached.';
      }
    }

    if (shippingType === 'pickup') {
      txt += 'Note: Pickup selected — pay at pickup.';
    }

    return txt;
  }

  // Review -> open modal
  if (reviewBtn) {
    reviewBtn.addEventListener('click', function () {
      document.getElementById('modalSummary').textContent = buildSummaryText();
      confirmModal.style.display = 'flex';
      confirmModal.setAttribute('aria-hidden', 'false');
    });
  }

  // Complete purchase button -> same modal
  if (checkoutBtn) {
    checkoutBtn.addEventListener('click', function () {
      document.getElementById('modalSummary').textContent = buildSummaryText();
      confirmModal.style.display = 'flex';
      confirmModal.setAttribute('aria-hidden', 'false');
    });
  }

  if (modalCancel) modalCancel.addEventListener('click', function () {
    confirmModal.style.display = 'none';
    confirmModal.setAttribute('aria-hidden', 'true');
  });

  if (modalConfirm) modalConfirm.addEventListener('click', function () {
    modalConfirm.disabled = true;
    modalConfirm.textContent = 'Processing…';
    form.submit();
  });

  // Accessibility: close on ESC
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && confirmModal.style.display === 'flex') {
      confirmModal.style.display = 'none';
      confirmModal.setAttribute('aria-hidden', 'true');
    }
  });
});
</script>

<script src="{{ asset('js/checkout.js') }}" defer></script>
@endpush
