<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendOrderConfirmationEmail;

class OrderController extends Controller
{
    /**
     * Store a new order
     */
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'order_number' => 'required|string|unique:orders,order_number',
            'status' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
            'shipping_address' => 'required|string|max:500',
            'payment_method' => 'required|string|in:cash,credit_card,debit_card,online_payment',
        ]);

        try {
            DB::beginTransaction();

            // Create the order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $validated['order_number'],
                'status' => $validated['status'],
                'total_amount' => $validated['total_amount'],
                'shipping_address' => $validated['shipping_address'],
                'payment_method' => $validated['payment_method'],
                // order_date, created_at, updated_at are handled automatically
            ]);

            DB::commit();

            // Dispatch email with 30 second delay
            SendOrderConfirmationEmail::dispatch($order)
                ->delay(now()->addSeconds(30));

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'order' => $order,
                'order_number' => $order->order_number
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create order. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}