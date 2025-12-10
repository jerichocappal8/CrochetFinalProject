<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Edit Payment Method — {{ ucfirst($method->key ?? 'Method') }} — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/admin/qr/payment-edit.css') }}">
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
          <div class="brand-logo" style="margin-left:6px"><img src="{{ asset('/images/things/Logo1.png') }}" alt="logo"></div>
          <h1 class="page-title">Payment Method — {{ ucfirst($method->key ?? 'Method') }}</h1>
        </div>
      </header>

      <div class="shell" id="shell">
        <div class="obox">
          <div class="otop">
            <div style="font-weight:700;font-size:16px">Edit {{ ucfirst($method->key ?? 'Method') }}</div>
            <div style="display:flex;gap:8px;align-items:center;">
              <a href="{{ route('admin.dashboard') }}" class="muted" style="font-size:14px;text-decoration:none;color:var(--accent)">← Back to dashboard</a>
            </div>
          </div>

          @if(session('success'))
            <div class="card" style="border-left:4px solid #16a34a;padding:12px;margin-bottom:12px;background:#ECFFED;color:#166534">
              {{ session('success') }}
            </div>
          @endif

          @if($errors->any())
            <div class="card" style="border-left:4px solid var(--danger);padding:12px;margin-bottom:12px;background:#FFF4F4;color:#991B1B">
              <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form class="card" action="{{ route('admin.payment_methods.update', $method->key) }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:12px">
            @csrf
            @method('PUT')

            <div class="row" style="align-items:flex-end">
              <div class="col">
                <label for="name">Display name</label>
                <input id="name" name="name" class="form-control" value="{{ old('name', $method->name) }}" required>
              </div>

              <div style="min-width:220px;align-self:flex-end">
                <label style="display:block;margin-bottom:6px;font-weight:600;color:var(--text)">Status</label>
                <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer">
                  <input type="checkbox" id="active" name="active" value="1" class="form-check-input" {{ $method->active ? 'checked' : '' }}>
                  <span style="font-size:14px;color:var(--muted)">{{ $method->active ? 'Active' : 'Disabled' }}</span>
                </label>
              </div>
            </div>

            <div>
              <label for="qr_image">Gcash QR Image (jpg/png)</label>

              <div id="uploader" style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap;">
                <div class="file-card" aria-live="polite">
                  <div style="font-size:13px;color:var(--muted);margin-bottom:8px">Current QR</div>

                  @if($method->qr_path)
                    <img
                      id="currentQr"
                      src="{{ preg_match('~^https?://~', $method->qr_path) ? $method->qr_path : (Storage::exists($method->qr_path) ? Storage::url($method->qr_path) : asset($method->qr_path)) }}"
                      alt="QR"
                      style="width:100%;height:auto;border-radius:8px;box-shadow:var(--shadow);border:1px solid rgba(20,16,12,0.03)"
                    >
                  @else
                    <div
                      id="noQr"
                      style="padding:20px;border-radius:8px;background:#fbfcfe;border:1px dashed rgba(20,16,12,0.04);color:var(--muted);text-align:center;"
                    >
                      No QR uploaded yet.
                    </div>
                  @endif
                </div>

                <div style="flex:1;min-width:260px">
                  <div style="display:flex;flex-direction:column;gap:8px">
                    <div style="display:flex;gap:10px;align-items:center">
                      <input type="file" id="qr_image" name="qr_image" accept="image/png,image/jpeg" style="display:none;">
                      <button type="button" id="chooseBtn" class="btn-white" style="padding:10px 14px;border-radius:10px;cursor:pointer">Choose file</button>

                      <div id="fileName" class="muted" style="font-size:13px">No file chosen</div>
                    </div>

                    <div id="previewWrap" style="display:none;margin-top:6px">
                      <div style="font-size:13px;color:var(--muted);margin-bottom:6px">Preview</div>
                      <img id="previewImg" src="" alt="preview" class="preview-img">
                      <div style="margin-top:8px">
                        <button type="button" id="removeFile" class="btn-white" style="padding:8px 10px;border-radius:8px;cursor:pointer">Remove</button>
                      </div>
                    </div>

                    <div id="clientError" class="error" role="alert" aria-live="assertive"></div>

                    <div class="note">Upload a new QR to replace the current one. Allowed: jpg, png. Max 5MB.</div>
                  </div>
                </div>
              </div>
            </div>

            <div style="display:flex;gap:12px;align-items:center;margin-top:6px">
              <button type="submit" class="btn-primary">Save</button>

              <a href="{{ url()->previous() }}" class="btn-white" style="padding:10px 14px;border-radius:10px;text-decoration:none;color:var(--text)">
                Cancel
              </a>

              @if($method->qr_path)
                <button type="button" id="deleteQr" class="btn-danger" style="margin-left:auto;">Remove current QR</button>
              @endif
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>

  <script src="{{ asset('js/admin/payment-edit.js') }}"></script>
</body>
</html>
