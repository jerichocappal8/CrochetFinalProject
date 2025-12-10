@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Route;
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/notification.css') }}">
@endpush

<div class="notifications-page">
  <div class="notifications-wrap">
    <div class="notifications-header">
      <div class="notifications-title-row">
        <div class="notifications-title">
          <span class="notifications-title-icon">🔔</span>
          Notifications
        </div>
        <div class="notifications-subtext">
          Unread:
          <span class="unread-count" id="unread-count">{{ $unreadCount }}</span>
        </div>
      </div>

      <div class="notifications-actions">
        <form method="POST" action="{{ route('notifications.mark-read') }}" style="display:inline;">
          @csrf
          <button type="submit" class="btn btn-primary">Mark all as read</button>
        </form>

        <a href="{{ url('/') }}" class="btn btn-ghost">Back to shop</a>
      </div>
    </div>

    @if($notifications->isEmpty())
      <div class="notifications-empty">
        <div class="notifications-empty-icon">🧶</div>
        <div>No notifications yet. We’ll keep you posted on your orders and updates here.</div>
      </div>
    @else
      <div id="notifications-list">
        @foreach ($notifications as $n)
          @php
            $isUnread = is_null($n->read_at);
            $data = (array) $n->data;

            $orderId = $data['order_id'] ?? null;
            $fullMessage = $data['message'] ?? ($data['body'] ?? 'You have a notification');
            $isAdminNotification = Str::contains($n->type ?? '', 'AdminSentMessage');

            $excerptText = $isAdminNotification
                            ? Str::limit($fullMessage, 25, '…')
                            : (isset($data['body']) ? Str::limit($data['body'], 80) : '');
            $orderUrl = $data['_order_url'] ?? null;
            if (!$orderUrl && $orderId) {
                if (Route::has('orders.show')) {
                    $orderUrl = route('orders.show', $orderId);
                } elseif (Route::has('orders.chat.show')) {
                    $orderUrl = route('orders.chat.show', $orderId);
                } elseif (Route::has('orders.index')) {
                    $orderUrl = route('orders.index');
                } else {
                    $orderUrl = url('/orders/'.$orderId);
                }
            }
          @endphp

          <div
            id="notif-{{ $n->id }}"
            class="notif-card {{ $isUnread ? 'notif-unread' : 'notif-read' }}"
            data-notif-id="{{ $n->id }}"
            data-notif-unread="{{ $isUnread ? '1' : '0' }}"
            data-notif-type="{{ $n->type ?? '' }}"
          >
            <div class="notif-marker" aria-hidden="true"></div>

            <div class="notif-body">
              <div class="notif-title" title="{{ e($fullMessage) }}">
                @if($isUnread)
                  <span class="notif-new-chip">New</span>
                @endif
                {{ $fullMessage }}
              </div>

              @if($excerptText)
                <div class="notif-excerpt">{{ $excerptText }}</div>
              @endif

              <div class="notif-meta">
                @if($orderId)
                  @if($orderUrl)
                    <a
                      href="{{ $orderUrl }}"
                      class="notif-order-link"
                      data-order-url="{{ $orderUrl }}"
                    >
                      Order #{{ $orderId }}
                    </a>
                  @else
                    <span>Order #{{ $orderId }}</span>
                  @endif
                  <span class="notif-dot-separator">·</span>
                @endif

                <span title="{{ $n->created_at }}">{{ $n->created_at->diffForHumans() }}</span>
              </div>
            </div>

            <div class="notif-actions">
              @if($isUnread)
                <button
                  data-id="{{ $n->id }}"
                  class="btn btn-ghost mark-read-btn"
                  type="button"
                >
                  Mark as read
                </button>
              @else
                <span class="notif-read-label">Read</span>
              @endif
            </div>
          </div>
        @endforeach
      </div>

      <div class="notifications-pagination">
        {{ $notifications->links() }}
      </div>
    @endif
  </div>
</div>

@push('scripts')
<script>
  window.NOTIF_CONFIG = {
    markUrl: "{{ url('/notifications/mark-as-read') }}",
    apiUrl: "{{ route('notifications.json') }}",
    pollInterval: 8000,
  };
</script>
<script src="{{ asset('js/notification.js') }}"></script>
@endpush
@endsection
