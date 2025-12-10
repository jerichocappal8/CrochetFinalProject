<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Add Product — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/admin/inventory/add-product.css') }}">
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
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M3 3h8v8H3V3zM13 3h8v5h-8V3zM13 10h8v11h-8V10zM3 13h8v8H3v-8z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Dashboard</span>
        </a>

        <a href="{{ Route::has('admin.inventory.index') ? route('admin.inventory.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M3 7l9-4 9 4v10l-9 4-9-4V7z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Inventory</span>
        </a>

        <a href="{{ Route::has('admin.sales.index') ? route('admin.sales.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M3 17l6-6 4 4 7-7" stroke="currentColor" stroke-width="2"/></svg>
          <span>Sales</span>
        </a>

        <a href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Orders</span>
        </a>

        <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18">
          <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2" />
          <path d="M5 19c0-3 3-5 7-5s7 2 7 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg><span>Customers</span>
</a>

        <a href="{{ Route::has('admin.ratings.index') ? route('admin.ratings.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M12 3l2.5 5.1 5.6.8-4 4 1 5.8-5-2.6-5 2.6 1-5.8-4-4 5.6-.8L12 3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Ratings</span>
        </a>

        <a href="{{ Route::has('admin.reports.index') ? route('admin.reports.index') : route('admin.dashboard') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Reports</span>
        </a>

        <a href="{{ route('admin.payment_methods.edit', 'gcash') }}" class="{{ request()->routeIs('admin.payment_methods.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M12 3l9 4v10l-9 4-9-4V7l9-4z" stroke="currentColor" stroke-width="2"/></svg>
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
          <h1 class="page-title">Add Product</h1>
        </div>
      </header>

      <div class="shell" id="shell">
        <main class="ad-main" id="adminAddProduct" role="main" aria-live="polite">
          <section class="card" aria-labelledby="addProductTitle">
            <h2 id="addProductTitle" class="page-heading">Add Product</h2>
            <p class="page-sub">Create a new inventory item and configure its colors and images.</p>

            <div class="box">
              <form id="create-product-form" method="POST" action="{{ route('admin.inventory.store') }}" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="grid">
                  <div>
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required>
                    @error('name')<div class="err">{{ $message }}</div>@enderror
                  </div>

                  <div>
                    <label for="sku">SKU</label>
                    <input id="sku" name="sku" type="text" value="{{ old('sku') }}">
                    @error('sku')<div class="err">{{ $message }}</div>@enderror
                  </div>

                  <div>
                    <label for="category">Category</label>
                    <select id="category" name="category">
                      <option value="">— None —</option>
                      @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                      @endforeach
                    </select>
                    @error('category')<div class="err">{{ $message }}</div>@enderror
                  </div>

                  <div>
                    <label for="price">Price (₱)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" required>
                    @error('price')<div class="err">{{ $message }}</div>@enderror
                  </div>

                  <div>
                    <label for="stock_level">Stock Qty</label>
                    <input id="stock_level" name="stock_level" type="number" min="0" value="{{ old('stock_level',0) }}" required>
                    @error('stock_level')<div class="err">{{ $message }}</div>@enderror
                  </div>

                  {{-- Available colors + per-color images --}}
                  <div class="full">
                    <label>Available Colors <span class="hint">(select one or more)</span></label>
                    <div class="colors-section card" style="padding:12px; border-radius:10px;">
                      <div class="color-controls">
                        <div class="color-search" style="flex:1">
                          <input id="color-filter" type="text" placeholder="Search colors (e.g. blue, pink)" aria-label="Filter colors">
                          <div style="width:12px"></div>
                        </div>

                        <div class="color-add" role="group" aria-label="Add custom color">
                          <input id="custom_color_name" type="text" placeholder="Name (e.g. Sky Blue)" aria-label="Custom color name">
                          <input id="custom_color_hex" type="text" placeholder="#hex (optional)" aria-label="Custom color hex" style="width:100px">
                          <button id="custom_add_btn" type="button" class="add-btn">Add</button>
                        </div>
                      </div>

                      {{-- Palette grid --}}
                      <div id="palette" class="palette" role="list" aria-label="Color palette">
                        {{-- JS will render tiles here --}}
                      </div>

                      {{-- Selected chips --}}
                      <div id="selected-chips" class="selected-chips" aria-live="polite" style="margin-top:10px"></div>

                      {{-- Per-color image uploaders --}}
                      <div id="color-image-fields" class="color-image-fields"></div>

                      <div class="hint" style="margin-top:8px">
                        Selected colors will be submitted as <code>available_colors[]</code>.<br>
                        Any images below will be grouped by color as <code>color_images[color][]</code>.
                      </div>
                    </div>

                    @error('available_colors')<div class="err">{{ $message }}</div>@enderror
                  </div>

                  <div>
                    <label for="images">General Images <span class="hint">(optional, up to 8)</span></label>
                    <input id="images" type="file" name="images[]" accept="image/*" multiple>
                    @error('images')<div class="err">{{ $message }}</div>@enderror
                    @error('images.*')<div class="err">{{ $message }}</div>@enderror
                    <div id="new-images-preview" aria-live="polite"></div>
                  </div>

                  <div class="full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description') }}</textarea>
                  </div>
                </div>

                {{-- Hidden inputs container for color names --}}
                <div id="hidden-color-inputs"></div>

                <div class="row">
                  <a class="btn btn-gray" href="{{ route('admin.inventory.index') }}">Cancel</a>
                  <button class="btn btn-primary" type="submit">Save</button>
                </div>
              </form>
            </div>
          </section>
        </main>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>

  <script>
    window.CBR_COLORS = {!! json_encode($colors ?? []) !!};
    window.CBR_INITIAL_AVAILABLE_COLORS = {!! json_encode(old('available_colors', [])) !!};
  </script>

  <script src="{{ asset('js/admin/add-product.js') }}"></script>
</body>
</html>
