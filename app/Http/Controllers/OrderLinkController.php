<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Order;

class OrderLinkController extends Controller
{
    /**
     * Resolve a safe orders/{id} link to the real customer-facing order page.
     * If a named route exists (orders.show, customer.orders.show, admin.orders.show),
     * redirect there. Otherwise fallback to orders.index.
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        // find the order; abort 404 if not found or not owned by user (security)
        $order = Order::find($id);
        if (! $order) {
            abort(404, 'Order not found.');
        }

        // If the current user is not the owner and not admin, forbid viewing details.
        // Adjust this logic to match your app's admin check (Gate or is_admin).
        $isOwner = $user && $order->customer_id === ($user->id ?? null);
        $isAdmin = $user && (method_exists($user, 'is_admin') ? $user->is_admin : ($user->is_admin ?? false));
        if (! $isOwner && ! $isAdmin) {
            abort(403, 'Unauthorized to view this order.');
        }

        // Try several plausible named routes in order of preference.
        $candidates = [
            'orders.show',
            'customer.orders.show',
            'order.show',
            'admin.orders.show',
            'orders.view',
        ];

        foreach ($candidates as $routeName) {
            if (Route::has($routeName)) {
                // If route expects a model, you may pass $order; otherwise pass id
                try {
                    return redirect()->route($routeName, $order);
                } catch (\Throwable $e) {
                    // Some routes may expect id instead of model; try id
                    try {
                        return redirect()->route($routeName, $order->id);
                    } catch (\Throwable $_) {
                        // ignore and try next candidate
                    }
                }
            }
        }

        // Fallback: if you have an orders.index route, send them there so they don't get 404
        if (Route::has('orders.index')) {
            return redirect()->route('orders.index')->with('info', 'Order link redirected to your orders list.');
        }

        // Last fallback: redirect to homepage
        return redirect(url('/'))->with('info', 'Order link redirected to homepage.');
    }
}
