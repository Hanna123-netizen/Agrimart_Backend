<?php

namespace App\Http\Controllers\API;  // Make sure your CheckoutController is inside API folder

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function placeOrder(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'phone'          => 'required|string|max:50',
            'address'        => 'required|string|max:500',
            'city'           => 'required|string|max:100',
            'state'          => 'required|string|max:100',
            'zip'            => 'required|string|max:20',
            'payment_method' => 'required|string',
            'amount'         => 'required|numeric',
            'items'          => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.price'      => 'required|numeric|min:0',
        ]);

        try {
            // Create the order
            $order = Order::create([
                'amount'         => $request->amount,
                'order_status'   => 'pending',
                'customer_id'    => 1, // Adjust if you have logged-in users
                'address_id'     => null, // Optional
                'payment_method' => $request->payment_method, // Now safe, column exists
            ]);

            // Save order items
            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ]);
            }

            // Return success response
            return response()->json([
                'success'  => true,
                'message'  => 'Your order has been placed successfully!',
                'order_id' => $order->id,
            ]);

        } catch (\Exception $e) {
            // Return detailed error for debugging
            return response()->json([
                'success' => false,
                'message' => 'Failed to place order: '.$e->getMessage()
            ], 500);
        }
    }
}
