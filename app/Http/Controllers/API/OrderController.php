<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Address;
use App\Models\OrderItem; // <-- bagong model
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // List all orders with related customer, address, and items
    public function index()
    {
        return Order::with(['customer', 'address', 'items'])->get();
    }

    // Show a single order with related customer, address, and items
    public function show($id)
    {
        return Order::with(['customer', 'address', 'items'])->findOrFail($id);
    }

    // Store a new order with items
    public function store(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'email'      => 'required|email',
        'phone'      => 'required|string|max:50',
        'address'    => 'required|string',
        'apartment'  => 'nullable|string',
        'city'       => 'required|string',
        'state'      => 'required|string',
        'zip'        => 'required|string',
        'items'      => 'required|array|min:1',
        'items.*.product_id' => 'required|integer',
        'items.*.quantity'   => 'required|integer|min:1',
        'items.*.price'      => 'required|numeric',
        'payment_method' => 'nullable|string'
    ]);

    DB::beginTransaction();

    try {
        $customer = Customer::create([
    'first_name' => $validated['first_name'],
    'last_name'  => $validated['last_name'],
    'email'      => $validated['email'],
    'phone'      => $validated['phone'],
    'address'    => $validated['address'], // ✅ FIX DITO
    'password'   => bcrypt('default123'),
]);


        $address = Address::create([
            'customer_id' => $customer->id,
            'address'     => $validated['address'],
            'apartment'   => $validated['apartment'] ?? null,
            'city'        => $validated['city'],
            'state'       => $validated['state'],
            'zip'         => $validated['zip'],
        ]);

        $total = collect($validated['items'])->sum(function($item) {
            return $item['price'] * $item['quantity'];
        });

        $order = Order::create([
            'customer_id'  => $customer->id,
            'address_id'   => $address->id,
            'amount'       => $total,
            'order_status' => 'pending',
            'payment_method' => $validated['payment_method'] ?? null,
        ]);

        foreach ($validated['items'] as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        DB::commit();

        return response()->json([
            'message' => 'Order placed successfully',
            'order' => $order->load('customer', 'address', 'items')
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'message' => 'Checkout failed',
            'error' => $e->getMessage()
        ], 500);
    }
}

    // Update order status or amount
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'order_status' => 'nullable|string',
            'amount'       => 'nullable|numeric',
        ]);

        $order->update($validated);

        return $order->load('customer', 'address', 'items');
    }

    // Delete an order with items
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->items()->delete(); // delete items first
        $order->delete();

        return response()->json(['message' => 'Order deleted successfully']);
    }
}
