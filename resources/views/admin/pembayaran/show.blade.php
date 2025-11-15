@extends('layouts.admin')

@section('title', 'Detail Pembayaran - ' . $pembayaran->kode_pembayaran)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detail Pembayaran</h2>
        <p class="text-gray-600">Kode: {{ $pembayaran->kode_pembayaran }}</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Informasi Pembayaran</h3>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    @if($pembayaran->order->status == 'selesai') bg-green-100 text-green-800
                    @elseif($pembayaran->order->status == 'proses') bg-yellow-100 text-yellow-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst($pembayaran->order->status) }}
                </span>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Order Information -->
                <div>
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Informasi Order</h4>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Order ID</dt>
                            <dd class="text-sm text-gray-900">#{{ $pembayaran->order_id }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nama Customer</dt>
                            <dd class="text-sm text-gray-900">{{ $pembayaran->order->nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="text-sm text-gray-900">{{ $pembayaran->order->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">No. HP</dt>
                            <dd class="text-sm text-gray-900">{{ $pembayaran->order->no_hp }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Alamat</dt>
                            <dd class="text-sm text-gray-900">{{ $pembayaran->order->alamat }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Payment Information -->
                <div>
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Informasi Pembayaran</h4>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Metode Pembayaran</dt>
                            <dd class="text-sm text-gray-900">{{ $pembayaran->metode_pembayaran }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nominal</dt>
                            <dd class="text-lg font-semibold text-green-600">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Kode Pembayaran</dt>
                            <dd class="text-sm font-mono text-gray-900">{{ $pembayaran->kode_pembayaran }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Pembayaran</dt>
                            <dd class="text-sm text-gray-900">{{ $pembayaran->created_at->format('d M Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Bukti Pembayaran -->
            @if($pembayaran->bukti_pembayaran)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h4 class="text-lg font-medium text-gray-900 mb-4">Bukti Pembayaran</h4>
                <div class="max-w-xs">
                    <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                         alt="Bukti Pembayaran"
                         class="rounded-lg shadow-sm border border-gray-200">
                </div>
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <a href="{{ route('admin.pembayaran.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>

                @if($pembayaran->order->status != 'selesai')
                <button onclick="verifyPayment({{ $pembayaran->id }})"
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                    <i class="fas fa-check mr-2"></i>
                    Verifikasi Pembayaran
                </button>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
async function verifyPayment(paymentId) {
    if (confirm('Apakah Anda yakin ingin memverifikasi pembayaran ini? Status order akan diubah menjadi Selesai.')) {
        try {
            const response = await fetch(`/admin/pembayaran/${paymentId}/verify`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            const data = await response.json();

            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        } catch (error) {
            alert('Terjadi kesalahan saat memverifikasi pembayaran');
            console.error('Error:', error);
        }
    }
}
</script>
@endsection
