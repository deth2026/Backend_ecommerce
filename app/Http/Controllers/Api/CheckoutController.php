<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(
        Request $request,
        TelegramService $telegram
    ) {
        $user = $request->user();

        $cartItems = Cart::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Cart is empty'
            ], 422);
        }

        DB::beginTransaction();

        try {

            $total = 0;

            // Calculate total and check stock
            foreach ($cartItems as $item) {

                if ($item->quantity > $item->product->stock) {

                    DB::rollBack();

                    return response()->json([
                        'status' => false,
                        'message' => $item->product->name . ' stock not enough'
                    ], 422);
                }

                $total += (
                    $item->product->price *
                    $item->quantity
                );
            }

            // Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $total,
                'status' => 'pending'
            ]);

            // Create Order Items and update stock
            foreach ($cartItems as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price
                ]);

                $item->product->decrement(
                    'stock',
                    $item->quantity
                );
            }

            // Clear cart
            Cart::where(
                'user_id',
                $user->id
            )->delete();

            DB::commit();

            /*
            |--------------------------------------------------------------------------
            | Telegram Notification
            |--------------------------------------------------------------------------
            */

            $order = Order::with([
                'user',
                'items.product'
            ])->find($order->id);

            $message = "";

            $message .= "🛒 NEW ORDER RECEIVED\n\n";

            $message .= "━━━━━━━━━━━━━━━━━━━━━━\n";

            $message .= "🆔 Order #{$order->id}\n\n";

            $message .= "👤 Customer\n";
            $message .= "Name : {$order->user->name}\n";
            $message .= "Email : {$order->user->email}\n\n";

            $message .= "━━━━━━━━━━━━━━━━━━━━━━\n\n";

            $message .= "🛍 Products\n\n";

            $index = 1;

            foreach ($order->items as $item) {

                $subtotal = (
                    $item->price *
                    $item->quantity
                );

                $message .= "{$index}. {$item->product->name}\n";
                $message .= "Qty : {$item->quantity}\n";
                $message .= "Price : $" . number_format($item->price, 2) . "\n";
                $message .= "Subtotal : $" . number_format($subtotal, 2) . "\n\n";

                $index++;
            }

            $message .= "━━━━━━━━━━━━━━━━━━━━━━\n";

            $message .= "💰 Total : $" .
                number_format($order->total_amount, 2);

            $message .= "\n";

            $message .= "📌 Status : " .
                ucfirst($order->status);

            $message .= "\n";

            $message .= "🕒 Order Time : " .
                now()->format('Y-m-d H:i:s');

            // Send Telegram Message
            $telegram->sendMessage($message);


            

            return response()->json([
                'status' => true,
                'message' => 'Order created successfully',
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
