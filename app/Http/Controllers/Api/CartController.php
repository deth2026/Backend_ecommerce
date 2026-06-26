<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    /**
     * View Cart
     */
    public function index(Request $request)
    {
        $cartItems = Cart::with('product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $total = 0;

        foreach ($cartItems as $item) {
            if ($item->product) {
                $total += $item->product->price * $item->quantity;
            }
        }

        return response()->json([
            'status' => true,
            'total' => $total,
            'data' => $cartItems,
        ]);
    }

    /**
     * Add To Cart
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $product = Product::find($request->product_id);

        if (! $product || $product->stock <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Product is out of stock',
            ], 409);
        }

        $cart = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $request->product_id)
            ->first();

        $requestedQuantity = ($cart?->quantity ?? 0) + (int) $request->quantity;

        if ($requestedQuantity > $product->stock) {
            return response()->json([
                'status' => false,
                'message' => 'Requested quantity exceeds available stock',
            ], 409);
        }

        if ($cart) {

            $cart->increment('quantity', $request->quantity);

        } else {

            Cart::create([
                'user_id' => $request->user()->id,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Product added to cart',
        ]);
    }

    /**
     * Update Quantity
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $cart = Cart::where('user_id', $request->user()->id)
            ->with('product')
            ->find($id);

        if (! $cart) {
            return response()->json([
                'status' => false,
                'message' => 'Cart item not found',
            ], 404);
        }

        if (! $cart->product || $cart->product->stock <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Product is out of stock',
            ], 409);
        }

        if ((int) $request->quantity > $cart->product->stock) {
            return response()->json([
                'status' => false,
                'message' => 'Requested quantity exceeds available stock',
            ], 409);
        }

        $cart->update([
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Cart updated successfully',
        ]);
    }

    /**
     * Remove Cart Item
     */
    public function destroy(Request $request, $id)
    {
        $cart = Cart::where('user_id', $request->user()->id)
            ->find($id);

        if (! $cart) {
            return response()->json([
                'status' => false,
                'message' => 'Cart item not found',
            ], 404);
        }

        $cart->delete();

        return response()->json([
            'status' => true,
            'message' => 'Removed from cart',
        ]);
    }
}
