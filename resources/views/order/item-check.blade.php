@extends("layouts.app")

@section("content")
<div class="container mx-auto px-4 py-8">
    <div class="max-w-lg mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6" x-data="{ showQR: true }">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Detail Item Produk</h1>

        <!-- Grid untuk pembeli & produk -->
        <div class="grid grid-cols-1 gap-6">
            <!-- Data Pembeli -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h2 class="text-lg font-semibold mb-3">Data Pembeli</h2>
                <p><strong>Nama:</strong> {{ $order->nama }}</p>
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>Alamat:</strong> {{ $order->alamat }}</p>
                <p><strong>No HP:</strong> {{ $order->no_hp }}</p>
            </div>

            <!-- Detail Produk -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h2 class="text-lg font-semibold mb-3">Detail Produk</h2>
                <p><strong>Order ID:</strong> {{ $order->id }}</p>
                <p><strong>Produk:</strong> {{ $item->product->nama }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                <p><strong>Qty:</strong> {{ $item->quantity ?? 1 }}</p>

                <!-- Toggle QR -->
                <button @click="showQR = !showQR"
                        class="mt-3 w-full bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded transition flex justify-between items-center">
                    <span>QR Produk</span>
                    <i :class="showQR ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'"></i>
                </button>

                <div x-show="showQR" x-transition class="mt-3 text-center">
                    @if($item->qr_path)
                        <img src="{{ asset('storage/' . $item->qr_path) }}" alt="QR {{ $item->product->nama }}"
                             class="mx-auto mb-4 w-40 h-40 sm:w-48 sm:h-48 object-contain rounded-md">
                        <a href="{{ asset('storage/' . $item->qr_path) }}" download="item_{{$item->id}}_qr.png"
                           class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded transition inline-block">Download QR</a>
                    @else
                        <p class="text-gray-500 mt-2">QR tidak tersedia</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
