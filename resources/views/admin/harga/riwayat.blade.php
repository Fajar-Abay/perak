@extends('layouts.admin')

@section('content')
<div class="py-6 px-4">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Riwayat Harga</h1>
            <p class="text-gray-600 mt-1">
                {{ $harga->nama }} —
                <span class="text-sm text-gray-500">
                    Kategori: {{ $harga->kategori?->nama_kategori ?? $harga->kategori_id }}
                </span>
            </p>
        </div>
        <a href="{{ route('admin.harga.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors">
            ← Kembali
        </a>
    </div>

    <!-- Riwayat Table -->
    <div class="bg-white shadow border border-gray-200 rounded-lg overflow-x-auto">
        <table class="w-full text-sm text-gray-700">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="border-b p-4 text-left">Tanggal</th>
                    <th class="border-b p-4 text-left">Harga Beli Lama</th>
                    <th class="border-b p-4 text-left">Harga Jual Lama</th>
                    <th class="border-b p-4 text-left">Bulan</th>
                    <th class="border-b p-4 text-left">Tahun</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayats as $riwayat)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="border-b p-4">
                            {{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d M Y') }}
                        </td>
                        <td class="border-b p-4 text-green-600 font-semibold">
                            Rp {{ number_format($riwayat->harga_beli, 0, ',', '.') }}
                        </td>
                        <td class="border-b p-4 text-red-600 font-semibold">
                            Rp {{ number_format($riwayat->harga_jual, 0, ',', '.') }}
                        </td>
                        <td class="border-b p-4">{{ $riwayat->bulan }}</td>
                        <td class="border-b p-4">{{ $riwayat->tahun }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 p-6">
                            Belum ada riwayat harga untuk item ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- Pagination -->
        <div class="mt-4">
            {{ $riwayats->links('pagination::tailwind') }}
        </div>
    </div>
</div>
@endsection
