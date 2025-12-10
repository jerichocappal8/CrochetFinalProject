<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use App\Notifications\OrderCancelledByCustomer;
use App\Models\User;
use App\Notifications\OrderStatusChanged;

class OrdersController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));

        $orders = Order::query()
            ->with(['customer:id,name'])
            ->when($q, function ($qq) use ($q) {
                $qq->where(fn($w) =>
                    $w->where('id', (int) $q)
                      ->orWhere('status', 'like', "%$q%")
                      ->orWhere('gcash_reference', 'like', "%$q%")
                      ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%$q%"))
                );
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', ['orders' => $orders, 'q' => $q]);
    }

    public function show(Order $order)
    {
        // include images for admin chat and payment proofs
        $order->load(['customer', 'items', 'payment', 'messages.images', 'payment.proofs']);

        $statuses = [
            Order::PENDING    => 'Pending',
            Order::PAID       => 'Paid',
            Order::SHIPPED    => 'Shipped',
            Order::IN_TRANSIT => 'In transit',
            Order::COMPLETED  => 'Completed',
            Order::CANCELED   => 'Canceled',
        ];

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    /**
     * Create an order (API-friendly). Accepts payment_method and gcash_reference.
     */
    public function create(Request $request)
    {
        $data = $request->validate([
            'customer_id'      => 'required|exists:customers,id',
            'status'           => 'required|in:' . implode(',', [
                Order::PENDING,
                Order::PAID,
                Order::SHIPPED,
                Order::COMPLETED,
                Order::IN_TRANSIT,
                Order::CANCELED,
            ]),
            'shipping_address' => 'required|string|max:255',
            'total_cents'      => 'required|integer|min:0',

            'payment_method'   => ['nullable', 'string', 'max:50'],
            'gcash_reference'  => ['nullable', 'string', 'max:255'],
        ]);

        $gcashRef = $data['gcash_reference'] ?? null;
        if ($gcashRef !== null) {
            $gcashRef = trim(strip_tags($gcashRef));
            if ($gcashRef === '') {
                $gcashRef = null;
            }
        }

        $payload = [
            'customer_id'      => $data['customer_id'],
            'status'           => $data['status'],
            'shipping_address' => $data['shipping_address'],
            'total_cents'      => $data['total_cents'],
            'payment_method'   => $data['payment_method'] ?? null,
            'gcash_reference'  => $gcashRef,
        ];

        $order = Order::create($payload);

        return response()->json(['order' => $order], 201);
    }

    /**
     * Update order status (admin form).
     * Returns back() for normal form submit or JSON for AJAX requests.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    Order::PENDING,
                    Order::PAID,
                    Order::SHIPPED,
                    Order::IN_TRANSIT,
                    Order::COMPLETED,
                    Order::CANCELED,
                ]),
            ],
        ]);

        // capture previous status before changing
        $oldStatus = $order->getOriginal('status');

        $wasPaid = ($oldStatus === Order::PAID);

        $order->status = $data['status'];

        // treat both PAID and COMPLETED as "now paid"
        $nowPaid = in_array($order->status, [Order::PAID, Order::COMPLETED], true);

        if (!$wasPaid && $nowPaid) {
            if ($order->isFillable('paid_at')) {
                $order->paid_at = now();
            }
            if (method_exists($order, 'recalcItemsTotal')) {
                $order->recalcItemsTotal(); // optional safer method (see model below)
            }
        }

        $order->save();

        // send a notification to the customer after save (best-effort)
        try {
            if ($order->customer) {
                Log::info('NOTIFY: OrderStatusChanged firing', [
                    'order_id' => $order->id,
                    'old_status' => $oldStatus,
                    'new_status' => $order->status,
                ]);

                $order->customer->notify(new OrderStatusChanged($order, $oldStatus));
            } else {
                Log::warning('NOTIFY: order has no customer to notify', ['order_id' => $order->id]);
            }
        } catch (\Throwable $e) {
            Log::error('NOTIFY: failed to send status change notification: '.$e->getMessage(), [
                'order_id' => $order->id,
            ]);
        }

        // Respond JSON for AJAX callers (admin UI), else redirect back
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(data: [
                'id' => $order->id,
                'status' => $order->status,
                'status_label' => $order->status_label ?? ucfirst($order->status),
                'message' => 'Status updated',
            ]);
        }

        return back();
    }

    /**
     * Lightweight API for admin page polling to get the latest order status and key metadata.
     * Route example: GET /admin/orders/{order}/status -> name: admin.orders.api.status
     */
    public function statusApi(Request $request, Order $order): JsonResponse
    {
        // ensure payment proofs are loaded
        if (! $order->relationLoaded('payment')) {
            $order->load('payment.proofs');
        } elseif (! $order->payment->relationLoaded('proofs')) {
            $order->payment->load('proofs');
        }

        $proofUrls = [];
        if ($order->payment && $order->payment->relationLoaded('proofs') && $order->payment->proofs->isNotEmpty()) {
            foreach ($order->payment->proofs as $p) {
                if (!empty($p->file_path)) {
                    $proofUrls[] = Storage::url($p->file_path);
                }
            }
        }

        return response()->json([
            'id' => $order->id,
            'status' => $order->status,
            'status_label' => $order->status_label ?? ucfirst($order->status),
            'payment_method' => $order->payment_method ?? ($order->payment->payment_method ?? null),
            'gcash_reference' => $order->gcash_reference ?? null,
            'proofs' => $proofUrls,
        ]);
    }

    /**
     * Cancel an order. This endpoint is usable by:
     *  - authenticated customer who owns the order; OR
     *  - an admin user (Gate::allows('access-admin')).
     *
     * Route: POST /orders/{order}/cancel -> name: orders.cancel
     *
     * If cancelled by the customer, a required 'reason' must be present and admins will be notified.
     * If cancelled by an admin, 'reason' is optional (admin note).
     */
    public function cancel(Request $request, Order $order): JsonResponse
    {
        $user = $request->user();

        // Authorization: allow if owner or admin
        $isOwner = $user && $order->customer_id === ($user->id ?? null);
        $isAdmin = Gate::allows('access-admin');

        if (! $isOwner && ! $isAdmin) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Only allow cancellation for statuses you consider cancellable.
        // By default we allow only pending here. Adjust as needed.
        $cancellable = [
            Order::PENDING,
        ];

        if (! in_array($order->status, $cancellable, true)) {
            return response()->json(['message' => 'Order not cancellable'], 422);
        }

        // Validation:
        if ($isOwner) {
            // customer -> reason required
            $data = $request->validate([
                'reason' => ['required', 'string', 'min:5', 'max:1000'],
            ]);
        } else {
            // admin -> reason optional
            $data = $request->validate([
                'reason' => ['nullable', 'string', 'max:1000'],
            ]);
        }

        // mark canceled
        $order->status = Order::CANCELED;

        // Save cancellation reason if provided
        if (isset($data['reason'])) {
            if ($order->isFillable('cancellation_reason')) {
                $order->cancellation_reason = $data['reason'];
            } else {
                // If not fillable, set attribute directly
                $order->setAttribute('cancellation_reason', $data['reason']);
            }
        }

        // optional bookkeeping if model supports these attributes
        if ($order->isFillable('canceled_by') && $user) {
            $order->canceled_by = $user->id;
        }
        if ($order->isFillable('canceled_at')) {
            $order->canceled_at = now();
        }

        $order->save();

        // If cancelled by customer, notify admins with the reason (best-effort)
        if ($isOwner) {
            try {
                // Option A: notify configured admin email
                if (config('mail.admin_address')) {
                    Notification::route('mail', config('mail.admin_address'))
                        ->notify(new OrderCancelledByCustomer($order));
                } else {
                    // Option B: notify users marked as admin in DB
                    $admins = User::where('is_admin', true)->get();
                    if ($admins->isNotEmpty()) {
                        Notification::send($admins, new OrderCancelledByCustomer($order));
                    }
                }
            } catch (\Throwable $e) {
                Log::error('Failed to notify admins of customer cancellation: ' . $e->getMessage(), [
                    'order_id' => $order->id,
                ]);
            }
        }

        // optional: dispatch domain event or additional notifications here
        // event(new \App\Events\OrderCancelled($order));

        return response()->json([
            'id' => $order->id,
            'status' => $order->status,
            'status_label' => $order->status_label ?? ucfirst($order->status),
            'message' => 'Order cancelled successfully.',
        ]);
    }
}
