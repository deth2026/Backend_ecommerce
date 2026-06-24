<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Display all orders
     */
    public function index()
    {
        $orders = Order::with(['user', 'orderItems'])
            ->latest()
            ->get();

        return view('admin.order.index', compact('orders'));
    }

    /**
     * Display single order details
     */
    public function show($id)
    {
        $order = Order::with([
            'user',
            'orderItems.product',
        ])->findOrFail($id);

        return view('admin.order.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $order = Order::findOrFail($id);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Order status updated successfully');
    }
}
