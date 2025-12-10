<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CustomersController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $show = $r->get('show', 'active'); // 'active' or 'archived'

        // Build base query with active/archived filter and optional search
        $query = Customer::query()
            ->when($show === 'active', fn($qv) => $qv->active())
            ->when($show === 'archived', fn($qv) => $qv->archived())
            ->when($q, fn($qq) => $qq->where(fn($w) =>
                $w->where('name', 'like', "%$q%")
                  ->orWhere('email', 'like', "%$q%")
            ))
            ->orderBy('name');

        $customers = $query->paginate(12)->withQueryString();

        // If you created a dedicated archived view file, render it; otherwise render index
        if ($show === 'archived' && view()->exists('admin.customers.archived')) {
            return view('admin.customers.archived', compact('customers', 'q', 'show'));
        }

        return view('admin.customers.index', compact('customers', 'q', 'show'));
    }

    public function show(Customer $customer)
    {
        // Paginated orders for table
        $orders = Order::with('payment')
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(12);

        // Qualifying statuses
        $qualStatuses = [
            Order::PAID,
            Order::SHIPPED,
            Order::IN_TRANSIT,
            Order::COMPLETED,
        ];

        // Count qualifying orders
        $ordersCount = Order::where('customer_id', $customer->id)
            ->whereIn('status', $qualStatuses)
            ->count();

        // Main sum via total_cents
        $totalCents = (int) Order::where('customer_id', $customer->id)
            ->whereIn('status', $qualStatuses)
            ->sum('total_cents');

        // Fallback: sum payment_amount (pesos → cents)
        if ($totalCents <= 0) {
            $paymentSumCents = (int) Payment::whereHas('order', fn($q) =>
                $q->where('customer_id', $customer->id)
                  ->whereIn('status', $qualStatuses)
            )->sum('payment_amount') * 100;

            if ($paymentSumCents > 0) {
                $totalCents = $paymentSumCents;
            }
        }

        $totalSpent = round($totalCents / 100, 2);

        // Build smart address
        $parts = [
            $customer->house_number,
            $customer->street,
            $customer->barangay,
            $customer->city,
            $customer->province,
            $customer->postal_code,
        ];

        $parts = array_filter(array_map(fn($p) => trim((string)$p), $parts));
        $address = $parts ? implode(', ', $parts) : null;

        // fallback
        $address = $address
            ?? $customer->address
            ?? Order::where('customer_id', $customer->id)->latest()->value('shipping_address');

        return view('admin.customers.show', compact(
            'customer', 'orders', 'ordersCount', 'totalSpent', 'address'
        ));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $r, Customer $customer)
    {
        $data = $r->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255', Rule::unique('customers')->ignore($customer->id)],
            'password'     => ['nullable', 'string', 'min:6'],
            'phone'        => ['nullable', 'string', 'max:40'],
            'address'      => ['nullable', 'string', 'max:500'],
            'house_number' => ['nullable', 'string', 'max:255'],
            'street'       => ['nullable', 'string', 'max:255'],
            'barangay'     => ['nullable', 'string', 'max:255'],
            'city'         => ['nullable', 'string', 'max:255'],
            'province'     => ['nullable', 'string', 'max:255'],
            'postal_code'  => ['nullable', 'string', 'max:20'],
        ]);

        $customer->fill($data);

        if (!empty($data['password'])) {
            $customer->password = Hash::make($data['password']);
        }

        $customer->save();

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Archive the customer (soft "delete" behaviour)
     */
    public function destroy(Customer $customer)
    {
        // Example business rule you can enable:
        // if ($customer->orders()->whereIn('status', ['pending','processing'])->exists()) {
        //     return back()->withErrors('Cannot archive customer with open orders.');
        // }

        // Archive instead of deleting
        $customer->archive();

        return redirect()->route('admin.customers.index')->with('success', 'Customer archived.');
    }

    /**
     * Restore a previously archived customer.
     * Route: POST admin/customers/{customer}/restore
     */
    public function restore($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->restoreFromArchive();

        // send admin back to archived listing so they can see other archived customers
        return redirect()->route('admin.customers.index', ['show' => 'archived'])
            ->with('success', 'Customer restored.');
    }

    /**
     * Permanently delete a customer (use with caution).
     * Route: DELETE admin/customers/{customer}/force-delete
     */
    public function forceDelete($id)
    {
        $customer = Customer::findOrFail($id);

        // If you need to handle related data, do it here (orders, addresses, etc).
        $customer->delete(); // change to forceDelete() if using SoftDeletes

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer permanently deleted.');
    }
}
