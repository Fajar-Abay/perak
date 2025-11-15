<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function payment(Request $request)
    {
        $request->validate([
            'bukti' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order_id' => 'required|exists:orders,id',
            'metode_pembayaran' => 'required|string',
            'nominal' => 'required|integer'
        ]);

        // Simpan file bukti pembayaran
        $path = $request->file('bukti')->store('bukti_pembayaran', 'public');

        // Buat kode unik pembayaran: "PAY" + id auto increment atau timestamp
        $lastPayment = Pembayaran::latest()->first();
        $number = $lastPayment ? $lastPayment->id + 1 : 1;
        $kodePembayaran = 'Order' . str_pad($number, 3, '0', STR_PAD_LEFT);

        // Simpan data pembayaran
        Pembayaran::create([
            'order_id' => $request->order_id,
            'metode_pembayaran' => $request->metode_pembayaran,
            'nominal' => $request->nominal,
            'bukti_pembayaran' => $path,
            'kode_pembayaran' => $kodePembayaran
        ]);

        Order::where('id', $request->order_id)->update(['status' => 'proses']);

        return redirect()->back()->with('success', 'Pembayaran berhasil dikirim.');
    }

}
