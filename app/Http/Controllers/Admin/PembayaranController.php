<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Order;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('order')->paginate(10);
        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with('order')->findOrFail($id);
        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function verifyPayment(Request $request, $id)
    {
        try {
            $pembayaran = Pembayaran::with('order')->findOrFail($id);

            // Debug: Cek data sebelum update
            \Log::info('Before update - Order ID: ' . $pembayaran->order_id);
            \Log::info('Before update - Order Status: ' . $pembayaran->order->status);

            // Update status order menjadi selesai
            $updated = Order::where('id', $pembayaran->order_id)->update([
                'status' => 'selesai'
            ]);

            // Debug: Cek hasil update
            \Log::info('Update result: ' . $updated);

            // Reload data untuk memastikan
            $pembayaran->refresh();
            $pembayaran->load('order');

            \Log::info('After update - Order Status: ' . $pembayaran->order->status);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diverifikasi dan status order diubah menjadi selesai',
                'order_status' => $pembayaran->order->status
            ]);
        } catch (\Exception $e) {
            \Log::error('Error verifying payment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Method untuk melihat detail pembayaran
    public function detail($id)
    {
        $pembayaran = Pembayaran::with('order')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $pembayaran,
            'order' => $pembayaran->order
        ]);
    }
}
