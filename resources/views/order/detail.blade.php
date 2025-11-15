@extends("layouts.app")

@section("content")
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mt-16 mx-auto bg-white rounded-lg shadow-md overflow-hidden" x-data="{ showPayment: false }">
        <div class="p-6">

            <!-- Header -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Detail Pesanan #{{ $order->id }}</h1>
                <p class="text-gray-600">{{ $order->created_at->format('d M Y H:i') }}</p>
            </div>

            <!-- Info Pembeli -->
            <div class="mb-6 border rounded-lg p-4 bg-gray-50">
                <p><strong>Nama:</strong> {{ $order->nama }}</p>
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>No HP:</strong> {{ $order->no_hp }}</p>
                <p><strong>Alamat:</strong> {{ $order->alamat }}</p>
                <p>
                    <strong>Status:</strong>
                    @if($order->status == 'pending')
                        <span class="text-yellow-500 font-semibold">Pending</span>
                    @elseif($order->status == 'proses')
                        <span class="text-blue-500 font-semibold">Proses</span>
                    @else
                        <span class="text-green-500 font-semibold">Selesai</span>
                    @endif
                </p>
                @if($order->qr_customer_path)
                    <a href="{{ asset('storage/' . $order->qr_customer_path) }}" download="order_{{$order->id}}_customer.png"
                       class="inline-block mt-2 bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                       Download QR Customer
                    </a>
                @endif

                <!-- Tombol Lanjutkan Pembayaran -->
                @if($order->status == 'pending')
                <button @click="showPayment = true"
                        class="mt-4 bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
                    Lanjutkan Pembayaran
                </button>
                @endif
            </div>

            <!-- Order Items -->
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Items Pesanan</h3>
            <div class="border rounded-lg overflow-hidden mb-6">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Produk</th>
                            <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">Qty</th>
                            <th class="px-4 py-3 text-right text-sm font-medium text-gray-700">Harga</th>
                            <th class="px-4 py-3 text-right text-sm font-medium text-gray-700">Subtotal</th>
                            <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">QR Produk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @php $grandTotal = 0; @endphp
                        @foreach($order->orderItems as $item)
                        @php
                            $subtotal = $item->harga * ($item->quantity ?? 1);
                            $grandTotal += $subtotal;
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $item->product->nama }}</td>
                            <td class="px-4 py-3 text-center text-gray-700">{{ $item->quantity ?? 1 }}</td>
                            <td class="px-4 py-3 text-right text-gray-700">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center" x-data="{ open: false }">
                                @if($item->qr_path)
                                <button @click="open = true" class="inline-flex items-center px-2 py-1 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600 transition">
                                    <i class="fas fa-qrcode mr-1"></i>Check Barang
                                </button>
                                <div x-show="open" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                                    <div class="bg-white rounded-lg p-6 relative max-w-sm w-full">
                                        <button @click="open = false" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>
                                        <h2 class="text-lg font-semibold mb-2">QR {{ $item->product->nama }}</h2>
                                        <p class="text-sm mb-2">
                                            Order #{{ $order->id }}<br>
                                            Item #{{ $item->id }}<br>
                                            Produk: {{ $item->product->nama }}<br>
                                            Harga: Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </p>
                                        <img src="{{ asset('storage/' . $item->qr_path) }}" alt="QR {{ $item->product->nama }}" class="mb-4 mx-auto">
                                        <a href="{{ asset('storage/' . $item->qr_path) }}" download="product_{{$item->id}}_qr.png"
                                           class="block text-center bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                                           Download QR
                                        </a>
                                    </div>
                                </div>
                                @else
                                <span class="text-gray-400 text-xs">Tidak ada</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-semibold text-gray-700">Total:</td>
                            <td colspan="2" class="px-4 py-3 text-right font-bold text-lg text-gray-900">
                                Rp {{ number_format($grandTotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Modal Pembayaran -->
        <div x-show="showPayment" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md relative">
                <button @click="showPayment = false" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>
                <h2 class="text-lg font-semibold mb-4 text-center">Upload Bukti Pembayaran</h2>
                <form action="{{ route('payment.submit') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="w-full border border-gray-300 rounded px-3 py-2">
                            <option value="transfer">Transfer</option>
                            <option value="ovo">OVO</option>
                            <option value="gopay">GoPay</option>
                            <option value="dana">DANA</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Nominal</label>
                        <input type="number" name="nominal" value="{{ $grandTotal }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Bukti Pembayaran</label>
                        <input type="file" name="bukti" class="w-full border border-gray-300 rounded px-3 py-2" accept="image/*" required>
                    </div>
                    <button type="submit" class="w-full bg-yellow-500 text-white py-2 rounded hover:bg-yellow-600 transition">Kirim Pembayaran</button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
