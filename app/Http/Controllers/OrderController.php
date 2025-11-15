<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Kategori;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class OrderController extends Controller
{
    public function index(){
        $products = Product::with('kategori', 'harga')->paginate(12);
        $categories = Kategori::all();

        return view('product.index', compact('products', 'categories'));
    }

    public function show(){
        return;
    }

    public function checkout(Request $request)
    {

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'cart' => 'required|array',
        ]);

        try {
            DB::beginTransaction();

            // Simpan data order utama
            $order = Order::create([
                'nama' => $request->nama,
                'email' => $request->email,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);


            $orderTotal = 0;
            Storage::disk('public')->makeDirectory('qrcodes/items');
            Storage::disk('public')->makeDirectory('qrcodes/customers');

            foreach ($request->cart as $item) {
                $product = Product::findOrFail($item['id']);
                $harga_jual = $product->harga->harga_jual;
                $orderTotal += $harga_jual * $item['quantity'];

                // Loop setiap unit untuk QR individual
                for ($i = 1; $i <= $item['quantity']; $i++) {
                    $orderItem = OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'harga' => $harga_jual,
                    ]);

                    $itemData = "Order #{$order->id}\n"
                        . "Item #{$orderItem->id}\n"
                        . "Produk: {$product->nama}\n"
                        . "Unit: {$i}\n"
                        . "Harga: Rp " . number_format($harga_jual, 0, ',', '.');

                    $itemQRPath = "qrcodes/items/order_{$order->id}_item_{$orderItem->id}.png";

                    try {
                        $qrCode = QrCode::format('png')->size(250)->margin(10)->generate($itemData);
                        Storage::disk('public')->put($itemQRPath, $qrCode);

                        $orderItem->update(['qr_path' => $itemQRPath]);

                    } catch (\Exception $e) {
                        throw $e;
                    }
                }
            }

            // Generate QR customer
            $customerQRData = url("/orders/{$order->id}");
            $customerQRPath = "qrcodes/customers/order_{$order->id}_customer.png";

            try {
                $customerQRCode = QrCode::format('png')->size(300)->margin(10)->generate($customerQRData);
                Storage::disk('public')->put($customerQRPath, $customerQRCode);

                $order->update([
                    'total' => $orderTotal,
                    'qr_customer_path' => $customerQRPath
                ]);

            } catch (\Exception $e) {
                throw $e;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil dibuat',
                'order_id' => $order->id,
                'total' => $orderTotal,
                'qr_customer_download_url' => asset('storage/' . $customerQRPath),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }


// Tambahkan method-method berikut ke OrderController
public function checkOrderPage()
{
    return view('order.check');
}

// Tambahkan method ini di OrderController
    public function checkOrder(Request $request)
    {
        Log::info('Check Order process started', ['request_data' => $request->all()]);

        $request->validate([
            'search_type' => 'required|in:qr,name,email,phone,qr_upload',
            'search_value' => 'required_if:search_type,!=,qr_upload|string|max:255',
            'qr_image' => 'required_if:search_type,qr_upload|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $searchType = $request->search_type;
            $searchValue = $request->search_value ?? null;

            Log::info('Search parameters', [
                'search_type' => $searchType,
                'search_value' => $searchValue,
                'has_qr_image' => $request->hasFile('qr_image')
            ]);

            $ordersQuery = Order::with(['orderItems.product']);

            switch ($searchType) {
                case 'qr':
                    if ($searchValue && str_contains($searchValue, '/orders/')) {
                        preg_match('/\/orders\/(\d+)/', $searchValue, $matches);
                        $orderId = $matches[1] ?? $searchValue;
                        $ordersQuery->where('id', $orderId);
                        Log::info('Searching by QR URL', ['order_id' => $orderId]);
                    } else {
                        $ordersQuery->where('id', $searchValue);
                        Log::info('Searching by QR ID', ['order_id' => $searchValue]);
                    }
                    break;

                case 'qr_upload':
                    if ($request->hasFile('qr_image')) {
                        $orderId = $this->scanQRFromImage($request->file('qr_image'));
                        if (!$orderId) {
                            Log::warning('QR image could not be read', ['filename' => $request->file('qr_image')->getClientOriginalName()]);
                            return view('order.results', ['orders' => collect(), 'error' => 'Tidak dapat membaca QR code. Pastikan nama file masih asli.']);
                        }
                        $ordersQuery->where('id', $orderId);
                        Log::info('Searching by uploaded QR', ['order_id' => $orderId]);
                    }
                    break;

                case 'name':
                    $ordersQuery->where('nama', 'like', "%{$searchValue}%");
                    Log::info('Searching by name', ['name' => $searchValue]);
                    break;

                case 'email':
                    $ordersQuery->where('email', $searchValue);
                    Log::info('Searching by email', ['email' => $searchValue]);
                    break;

                case 'phone':
                    $ordersQuery->where('no_hp', $searchValue);
                    Log::info('Searching by phone', ['phone' => $searchValue]);
                    break;
            }

            $orders = $ordersQuery->orderBy('created_at', 'desc')->get();

            Log::info('Orders fetched', ['count' => $orders->count()]);

            if ($orders->isEmpty()) {
                Log::info('No orders found for given criteria', [
                    'search_type' => $searchType,
                    'search_value' => $searchValue
                ]);
                return view('order.results', ['orders' => $orders, 'error' => 'Pesanan tidak ditemukan.']);
            }

            return view('order.results', compact('orders'));

        } catch (\Exception $e) {
            Log::error('Error searching orders', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return view('order.results', ['orders' => collect(), 'error' => 'Terjadi kesalahan saat mencari pesanan: ' . $e->getMessage()]);
        }
    }



    public function orderDetail($id, Request $request)
{
    try {
        $order = Order::with(['orderItems.product'])->findOrFail($id);

        // Tangkap item ID dari QR item (opsional)
        $highlightItem = $request->query('item'); // bisa null

        return view('order.detail', compact('order', 'highlightItem'));

    } catch (\Exception $e) {
        Log::error('Error fetching order detail: ' . $e->getMessage());
        abort(404, 'Pesanan tidak ditemukan.');
    }
}

    public function itemCheck($id)
    {
        try {
            // Cari order item beserta relasi product
            $orderItem = OrderItem::with('product')->findOrFail($id);

            // Cari order beserta semua order items dan produk
            $order = Order::with(['orderItems.product'])->findOrFail($orderItem->order_id);

            return view('order.item-check', [
                'order' => $order,
                'item' => $orderItem
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Jika order item atau order tidak ditemukan
            return redirect()->back()->with('error', 'Order atau item tidak ditemukan.');
        } catch (\Exception $e) {
            // Untuk error lain
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }




}
