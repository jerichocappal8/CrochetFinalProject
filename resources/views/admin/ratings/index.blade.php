<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Ratings — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/admin/ratings/ratings-index.css') }}">
</head>
<body>
  @php
    use Illuminate\Support\Facades\Storage;
  @endphp

  <div class="layout" id="appLayout">
    <aside class="side" id="sidebar" aria-label="Main sidebar">
      <div class="brand" role="banner">
        <div class="brand-logo"><img src="{{ asset('/images/things/Logo1.png') }}" alt="CrochetByRea"></div>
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
          <div class="brand-logo" style="margin-left:6px"><img src="{{ asset('/images/things/Logo1.png') }}" alt="logo"></div>
          <h1 class="page-title">Customer Ratings</h1>
        </div>
      </header>

      <div class="shell" id="shell">
        <div class="page-head">
          <h2>Customer Ratings</h2>
          <form class="filter" method="get">
            <select class="pill" name="stars" onchange="this.form.submit()" style="padding:8px 12px;border-radius:999px;border:1px solid rgba(20,16,12,0.04);background:linear-gradient(180deg,rgba(255,255,255,0.6),var(--panel));">
              <option value="0" @selected((int)($stars ?? 0) === 0)>Filter: All</option>
              @for($i=5;$i>=1;$i--)
                <option value="{{ $i }}" @selected((int)($stars ?? 0) === $i)>{{ $i }} star{{ $i>1?'s':'' }}</option>
              @endfor
            </select>
          </form>
        </div>

        <div class="ad-grid" role="region" aria-label="Ratings overview and reviews">
          {{-- LEFT: Summary --}}
          <div>
            <section class="ad-card ratings-summary" aria-labelledby="ratingsSummaryTitle">
              <h3 id="ratingsSummaryTitle" class="ad-title">Ratings Summary</h3>

              <div class="ratings-score" role="note" aria-label="Average rating">
                <div class="big" aria-hidden="true">{{ number_format($avg ?? 0, 1) }}</div>
                <div>
                  <div class="small-muted">/ 5</div>
                  <div class="small-muted" style="margin-top:6px">{{ number_format($totalReviews ?? 0) }} reviews</div>
                </div>
              </div>

              <div style="margin-top:12px">
                @foreach($dist ?? [] as $d)
                  <div class="dist-row" role="group" aria-label="{{ $d['stars'] }} star distribution">
                    <div class="muted" style="font-weight:600">{{ $d['stars'] }}★</div>
                    <div class="bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int)($d['percent'] ?? 0) }}">
                      <span style="width:{{ max(0,min(100, (int)($d['percent'] ?? 0))) }}%"></span>
                    </div>
                    <div class="muted" style="text-align:right">{{ $d['count'] ?? 0 }}</div>
                  </div>
                @endforeach
              </div>
            </section>
          </div>

          {{-- RIGHT: Reviews list --}}
          <div class="right-column">
            <section class="ad-card reviews-card" aria-labelledby="reviewsTitle">
              <div class="reviews-head">
                <div id="reviewsTitle" style="font-weight:700">Reviews</div>
                <div class="ad-muted" aria-hidden="true">
                  {{ method_exists($reviews, 'total') ? number_format($reviews->total()) : number_format(count($reviews)) }} shown
                </div>
              </div>

              <div class="reviews-body" id="reviews-body" role="list">
                @forelse($reviews as $r)
                  <div class="review-item" role="listitem" aria-label="Review by {{ $r->customer->name ?? 'Anonymous' }}">
                    <div class="review-left">
                      <div class="review-name">{{ $r->customer->name ?? 'Anonymous' }}</div>
                      <div class="ad-muted" style="margin-top:4px">{{ $r->product->name ?? '—' }}</div>

                      <div class="stars" aria-hidden="true" style="margin-top:8px">
                        @for($i=1;$i<=5;$i++)
                          {!! $i <= (int)$r->rating ? '★' : '☆' !!}
                        @endfor
                      </div>

                      @if($r->comment)
                        <div class="ad-muted" style="margin-top:8px">{{ $r->comment }}</div>
                      @endif

                      @if($r->photos && $r->photos->count())
                        <div class="review-photos">
                          @foreach($r->photos as $photo)
                            <img
                              src="{{ Storage::url($photo->file_path) }}"
                              alt="Review photo"
                              class="review-photo-thumb"
                              loading="lazy"
                              data-full="{{ Storage::url($photo->file_path) }}"
                            />
                          @endforeach
                        </div>
                      @endif
                    </div>

                    <div style="text-align:right;min-width:96px">
                      <div class="ad-muted" style="font-size:13px">{{ optional($r->created_at)->toFormattedDateString() }}</div>
                      <div class="rating-num" style="font-weight:800;font-size:18px;margin-top:8px">
                        {{ (int)$r->rating }} <span class="ad-muted" style="font-weight:600">/ 5</span>
                      </div>
                    </div>
                  </div>
                @empty
                  <div class="review-item">No reviews.</div>
                @endforelse
              </div>

              <div class="reviews-footer">
                @if(method_exists($reviews, 'links'))
                  {{ $reviews->appends(request()->only(['stars']))->links() }}
                @endif
              </div>
            </section>
          </div>
        </div>
      </div>
    </main>
  </div>

  <div id="offcanvas-backdrop" class="offcanvas-backdrop" aria-hidden="true"></div>
  <div id="image-lightbox" class="image-lightbox" style="display:none;position:fixed;inset:0;background:var(--overlay-warm);z-index:9999;justify-content:center;align-items:center;">
    <div style="position:relative;max-width:90%;max-height:90%;">
      <button type="button" id="lightbox-close" aria-label="Close preview" style="position:absolute;top:-10px;right:-10px;width:36px;height:36px;border-radius:999px;background:rgba(0,0,0,0.7);color:#fff;border:0;cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center;z-index:10000">✕</button>
      <img id="lightbox-img" style="max-width:100%;max-height:90vh;border-radius:12px;box-shadow:0 18px 50px rgba(0,0,0,0.45);display:block;background:#fff" src="" alt="Review photo preview" />
    </div>
  </div>

  <script src="{{ asset('js/admin/ratings-index.js') }}"></script>
</body>
</html>
