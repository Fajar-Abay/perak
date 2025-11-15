<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderanController extends Controller
{
     public function index()
    {
        $orders = Order::withCount('orderItems')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);
        return response()->json($order);
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:pending,proses,selesai'
            ]);

            $order = Order::findOrFail($id);


            $order->status = $request->status;
            $order->save();

            return back()->with('success', 'Status order berhasil diupdate');

        } catch (\Exception $e) {
            Log::error('Error updating order status: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengupdate status order: ' . $e->getMessage());
        }
    }
}
