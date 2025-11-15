@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Hasil Pencarian Pesanan</h2>

    @foreach($orders as $order)
        <div class="card mb-3">
            <div class="card-header">
                <strong>Order #{{ $order->id }}</strong> - {{ $order->nama }}
            </div>
            <div class="card-body">
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>Phone:</strong> {{ $order->no_hp }}</p>
                <p><strong>Alamat:</strong> {{ $order->alamat }}</p>
                <p><strong>QR Customer:</strong>
                    @if($order->qr_customer_path)
                        <a href="{{ asset('storage/' . $order->qr_customer_path) }}" target="_blank">Download</a>
                    @endif
                </p>

                <h5>Produk:</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Quantity</th>
                            <th>Harga</th>
                            <th>QR Item</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product->nama }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->harga,0,',','.') }}</td>
                            <td>
                                @if($item->qr_path)
                                    <a href="{{ asset('storage/' . $item->qr_path) }}" target="_blank">Download</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>
@endsection
