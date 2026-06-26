<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Checkout
     */
    public function checkout(Request $request)
    {
        $cartItems = Cart::with('product')
            ->where('user_id', $request->user()->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Cart is empty',
            ], 400);
        }

        try {
            $order = DB::transaction(function () use ($cartItems, $request) {
                $productQuantities = $cartItems
                    ->groupBy('product_id')
                    ->map(fn ($items) => $items->sum('quantity'));

                $productIds = $productQuantities->keys()->values();

                $products = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($productQuantities as $productId => $quantity) {
                    $product = $products->get($productId);

                    if (! $product) {
                        throw new \RuntimeException('One or more products in the cart were not found');
                    }

                    if ($product->stock < $quantity) {
                        throw new \RuntimeException("{$product->name} is out of stock");
                    }
                }

                $totalAmount = 0;

                foreach ($cartItems as $item) {
                    $product = $products->get($item->product_id);
                    $totalAmount += $product->price * $item->quantity;
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                ]);

                foreach ($cartItems as $item) {
                    $product = $products->get($item->product_id);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $product->price,
                    ]);

                    $product->decrement('stock', $item->quantity);
                }

                Cart::where('user_id', $request->user()->id)->delete();

                return $order;
            });

            return response()->json([
                'status' => true,
                'message' => 'Order created successfully',
                'order_id' => $order->id,
            ]);

        } catch (\RuntimeException $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 409);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Order history
     */
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'data' => $orders,
        ]);
    }

    /**
     * Order detail
     */
    public function show(Request $request, $id)
    {
        $order = Order::with('orderItems.product')
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (! $order) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $order,
        ]);
    }
}
