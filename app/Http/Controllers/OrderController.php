<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $order = DB::transaction(function () use ($request) {

            $totalAmount = 0;

            // Calculate total
            foreach ($request->items as $item) {

                $product = Product::findOrFail($item['product_id']);

                if ($product->quantity < $item['quantity']) {
                    throw new \Exception(
                        "Insufficient quantity for {$product->name}"
                    );
                }

                $total = $product->price * $item['quantity'];

                $totalAmount += $total;
            }

            // Create Order
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            // Create Order Items
            foreach ($request->items as $item) {

                $product = Product::findOrFail($item['product_id']);

                $quantity = $item['quantity'];

                $itemTotal = $product->price * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'total' => $itemTotal,
                ]);

                // Reduce product quantity
                $product->decrement('quantity', $quantity);
            }

            return $order;
        });

        return response()->json([
            'message' => 'Order placed successfully',
            'order' => $order->load('items.product'),
        ], 201);
    }
}
