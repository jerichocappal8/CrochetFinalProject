<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Edit Product — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/admin/inventory/edit-product.css') }}">
</head>
<body>
  @php
    $colorImagesByColor = [];
    if (isset($product) && isset($product->colorImages)) {
        foreach ($product->colorImages as $img) {
            $color = $img->color ?? ($img->pivot->color ?? null);
            if (!$color) continue;
            $colorImagesByColor[$color][] = [
                'id'  => $img->id,
                'url' => asset('storage/'.$img->path),
            ];
        }
    }
  @endphp

  <div class="layout" id="appLayout">
    <aside class="side" id="sidebar" aria-label="Main sidebar">
      <div class="brand" role="banner">
        <div class="brand-logo">
          <img src="{{ asset('/images/things/Logo1.png') }}" alt="Brand Logo">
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
          <h1 class="page-title">Edit Product</h1>
        </div>
      </header>

      <div class="shell" id="shell">
        <div class="card">
          <h1>Edit Product</h1>

          <div class="box">
            <form id="edit-product-form" method="POST"
                  action="{{ route('admin.inventory.update', $product) }}"
                  enctype="multipart/form-data" novalidate>
              @csrf
              @method('PUT')

              <div class="grid">
                <div>
                  <label for="name">Name</label>
                  <input id="name" name="name" type="text" value="{{ old('name',$product->name) }}" required>
                  @error('name')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="sku">SKU</label>
                  <input id="sku" name="sku" type="text" value="{{ old('sku',$product->sku) }}">
                  @error('sku')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="category">Category</label>
                  <select id="category" name="category">
                    <option value="">— None —</option>
                    @foreach($categories as $cat)
                      <option value="{{ $cat }}" {{ old('category',$product->category) === $cat ? 'selected' : '' }}>
                        {{ $cat }}
                      </option>
                    @endforeach
                  </select>
                  @error('category')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="price">Price (₱)</label>
                  <input id="price" name="price" type="number" step="0.01" min="0"
                         value="{{ old('price', ($product->price_cents ?? 0)/100) }}" required>
                  @error('price')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="stock_level">Stock Qty</label>
                  <input id="stock_level" name="stock_level" type="number" min="0"
                         value="{{ old('stock_level', $product->inventory->stock_level ?? 0) }}" required>
                  @error('stock_level')<div class="err">{{ $message }}</div>@enderror
                </div>

                {{-- Colors UI --}}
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

                    <div id="palette" class="palette" role="list" aria-label="Color palette"></div>
                    <div id="selected-chips" class="selected-chips" aria-live="polite" style="margin-top:10px"></div>
                    <div id="color-image-fields" class="color-image-fields"></div>
                  </div>

                  @error('available_colors')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="images">Images</label>
                  <input id="images" type="file" name="images[]" accept="image/*" multiple>
                  @error('images')<div class="err">{{ $message }}</div>@enderror
                  @error('images.*')<div class="err">{{ $message }}</div>@enderror
                  <div id="new-images-preview" aria-live="polite"></div>
                </div>

                @if($product->images->isNotEmpty())
                  <div class="full">
                    <label>Existing Images</label>
                    <div class="images-wrap">
                      @foreach($product->images as $img)
                        <div class="img-card" data-image-id="{{ $img->id }}">
                          <img src="{{ asset('storage/'.$img->path) }}" alt="Product image">
                          <div class="img-actions">
                            <label>
                              <input type="radio" name="primary_image_id" value="{{ $img->id }}"
                                {{ (string) old('primary_image_id', $product->images->firstWhere('is_primary', true)->id ?? '') === (string) $img->id ? 'checked' : '' }}>
                              Primary
                            </label>

                            <button type="button" class="btn img-delete-btn"
                                    data-id="{{ $img->id }}"
                                    data-name="{{ $product->name }}">
                              Delete
                            </button>
                          </div>
                        </div>
                      @endforeach
                    </div>
                  </div>
                @endif

                <div class="full">
                  <label for="description">Description</label>
                  <textarea id="description" name="description">{{ old('description',$product->description) }}</textarea>
                </div>
              </div>

              <div id="hidden-color-inputs"></div>

              <div class="row">
                <a class="btn btn-gray" href="{{ route('admin.inventory.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Update</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- offcanvas backdrop for mobile sidebar -->
  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>

  <!-- image delete modal -->
  <div id="img-modal-backdrop" class="modal-backdrop" aria-hidden="true" style="display:none">
    <div class="modal" role="dialog" aria-labelledby="img-modal-title">
      <h3 id="img-modal-title">Delete image</h3>
      <p id="img-modal-text">Are you sure you want to delete this image? This action cannot be undone.</p>
      <div class="row">
        <button id="img-modal-cancel" class="btn btn-cancel">Cancel</button>
        <button id="img-modal-confirm" class="btn btn-confirm">Delete</button>
      </div>
    </div>
  </div>

  {{-- Server data for JS --}}
  <script>
    window.CBR_EDIT_COLORS = {!! json_encode($colors ?? []) !!};
    window.CBR_EDIT_COLOR_IMAGES = {!! json_encode($colorImagesByColor ?? []) !!};
    window.CBR_EDIT_INITIAL_COLORS = {!! json_encode(old('available_colors', $product->colors->pluck('name')->all())) !!};
  </script>

  {{-- Scripts --}}
  <script src="{{ asset('js/admin/edit-product.js') }}"></script>
</body>
</html>
