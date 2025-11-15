@extends('layouts.admin')

@section('content')
<div
    x-data="{
        openModal: false,
        editMode: false,
        id: null,
        kategori_id: '',
        gram: '',
        harga_beli: '',
        harga_jual: '',
        openCreate() {
            this.editMode = false;
            this.nama = '';
            this.kategori_id = '';
            this.gram = '';
            this.harga_beli = '';
            this.harga_jual = '';
            this.openModal = true;
        },
        openEdit(harga) {
            this.editMode = true;
            this.id = harga.id;
            this.nama = harga.nama;
            this.kategori_id = harga.kategori_id;
            this.gram = harga.gram;
            this.harga_beli = harga.harga_beli;
            this.harga_jual = harga.harga_jual;
            this.openModal = true;
        }
    }"
    class="py-4 px-4"
>
    <!-- Header -->
    <div class="flex flex-col space-y-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Harga</h1>
        <button @click="openCreate"
            class="bg-yellow-600 text-white px-4 py-3 rounded-lg hover:bg-yellow-700 transition-colors font-semibold w-full sm:w-auto">
            + Tambah Harga
        </button>
    </div>

    <!-- Mobile Card View -->
    <div class="block sm:hidden space-y-4">
        @foreach($hargas as $harga)
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
            <div class="flex justify-between items-start mb-3">
                <div class="flex-1">
                    <p class="text-gray-600 text-sm mt-1">Kategori: {{ $harga->kategori_id }}</p>
                </div>
                <div class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $harga->gram }}g</div>
            </div>

            <div class="grid grid-cols-2 gap-3 text-sm mb-3">
                <div>
                    <span class="font-medium text-gray-700">Harga Beli:</span>
                    <p class="text-green-600 font-semibold">Rp {{ number_format($harga->harga_beli, 0, ',', '.') }}</p>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Harga Jual:</span>
                    <p class="text-red-600 font-semibold">Rp {{ number_format($harga->harga_jual, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="flex space-x-2 pt-3 border-t">
                <button
                    @click="openEdit({
                        id: {{ $harga->id }},
                        kategori_id: '{{ $harga->kategori_id }}',
                        gram: '{{ $harga->gram }}',
                        harga_beli: '{{ $harga->harga_beli }}',
                        harga_jual: '{{ $harga->harga_jual }}'
                    })"
                    class="flex-1 text-center py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                    Edit
                </button>
                <a href="{{ route('admin.harga.riwayat', $harga->id) }}"
                    class="flex-1 text-center py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm font-medium">
                    Riwayat
                </a>
                <form action="{{ route('admin.harga.destroy', $harga->id) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus harga?')"
                        class="w-full py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Desktop Table View -->
    <div class="hidden sm:block bg-white rounded-lg shadow border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm text-gray-700">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="border-b p-4 text-left">Kategori</th>
                    <th class="border-b p-4 text-left">Gram</th>
                    <th class="border-b p-4 text-left">Harga Beli</th>
                    <th class="border-b p-4 text-left">Harga Jual</th>
                    <th class="border-b p-4 text-center w-48">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hargas as $harga)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="border-b p-4">{{ $harga->kategori->nama_kategori }}</td>
                    <td class="border-b p-4">{{ $harga->gram }}g</td>
                    <td class="border-b p-4 text-green-600 font-semibold">Rp {{ number_format($harga->harga_beli, 0, ',', '.') }}</td>
                    <td class="border-b p-4 text-red-600 font-semibold">Rp {{ number_format($harga->harga_jual, 0, ',', '.') }}</td>
                    <td class="border-b p-4 text-center space-x-2">
                        <button
                            @click="openEdit({
                                id: {{ $harga->id }},
                                kategori_id: '{{ $harga->kategori_id }}',
                                gram: '{{ $harga->gram }}',
                                harga_beli: '{{ $harga->harga_beli }}',
                                harga_jual: '{{ $harga->harga_jual }}'
                            })"
                            class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors text-sm font-medium">
                            Edit
                        </button>
                        <a href="{{ route('admin.harga.riwayat', $harga->id) }}"
                            class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition-colors text-sm font-medium">
                            Riwayat
                        </a>
                        <form action="{{ route('admin.harga.destroy', $harga->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus harga?')"
                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition-colors text-sm font-medium">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div
        x-show="openModal"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
    >
        <div
            @click.away="openModal = false"
            class="bg-white rounded-xl w-full max-w-md"
        >
            <div class="p-6 border-b">
                <h3 class="text-xl font-semibold text-gray-800" x-text="editMode ? 'Edit Harga' : 'Tambah Harga'"></h3>
            </div>

           <form
                method="POST"
                class="p-6"
                x-bind:action="editMode ? '{{ url('admin/harga') }}/' + id : '{{ route('admin.harga.store') }}'"
            >
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="space-y-4">

                    <div>
                        <label for="kategori" class="block mb-2 text-sm font-medium text-gray-700">Kategori</label>
                        <select
                            name="kategori_id"
                            id="kategori"
                            x-model="kategori_id"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition"
                        >
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Gram</label>
                        <input type="text" name="gram" x-model="gram"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition"
                            placeholder="Masukkan gram" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Harga Beli</label>
                            <input type="number" step="0.01" name="harga_beli" x-model="harga_beli"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition"
                                placeholder="0" required>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Harga Jual</label>
                            <input type="number" step="0.01" name="harga_jual" x-model="harga_jual"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition"
                                placeholder="0" required>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-3 mt-6 pt-4 border-t">
                    <button type="button" @click="openModal = false"
                        class="px-5 py-3 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition-colors font-medium order-2 sm:order-1">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-3 rounded-lg bg-yellow-600 text-white hover:bg-yellow-700 transition-colors font-semibold order-1 sm:order-2"
                        x-text="editMode ? 'Perbarui' : 'Simpan'">
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
