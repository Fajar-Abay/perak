@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div x-data="{
        openModal: false,
        editMode: false,
        id: null,
        nama: '',
        harga_id: '',
        stok: '',
        kategori_id: '',
        deskripsi: '',
        gambar: '',
        openCreate() {
            this.editMode = false;
            this.id = null;
            this.nama = '';
            this.harga_id = '';
            this.stok = '';
            this.kategori_id = '';
            this.deskripsi = '';
            this.gambar = '';
            this.openModal = true;
        },
        openEdit(product) {
            this.editMode = true;
            this.id = product.id;
            this.nama = product.nama;
            this.harga_id = product.harga_id;
            this.stok = product.stok;
            this.kategori_id = product.kategori_id;
            this.deskripsi = product.deskripsi;
            this.gambar = product.gambar;
            this.openModal = true;
        }
    }"
    class="py-4 px-4"
>
    <!-- Header -->
    <div class="flex flex-col space-y-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Products</h2>
        <button @click="openCreate"
            class="bg-yellow-600 text-white px-4 py-3 rounded-lg hover:bg-yellow-700 transition-colors font-semibold w-full sm:w-auto">
            + Tambah Product
        </button>
    </div>

    <!-- Mobile Card View -->
    <div class="block sm:hidden space-y-4">
        @foreach ($products as $product)
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
            <div class="flex justify-between items-start mb-3">
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900 text-lg">{{ $product->nama }}</h3>
                    <p class="text-yellow-600 font-medium mt-1">Rp {{ number_format($product->harga->harga_jual ?? 0, 0, ',', '.') }}</p>
                </div>
                <div class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded">#{{ $loop->iteration }}</div>
            </div>

            <div class="grid grid-cols-2 gap-2 text-sm text-gray-600 mb-3">
                <div>
                    <span class="font-medium">Stok:</span> {{ $product->stok }}
                </div>
                <div>
                    <span class="font-medium">Kategori:</span> {{ $product->kategori->nama_kategori ?? '-' }}
                </div>
            </div>

            @if($product->gambar)
            <div class="mb-3">
                <img src="{{ asset('storage/'.$product->gambar) }}" alt="gambar" class="w-20 h-20 object-cover rounded border">
            </div>
            @endif

            <div class="flex space-x-2 pt-2 border-t">
                <button
                    @click="openEdit({
                        id: {{ $product->id }},
                        nama: '{{ addslashes($product->nama) }}',
                        harga_id: '{{ $product->harga_id }}',
                        stok: '{{ $product->stok }}',
                        kategori_id: '{{ $product->kategori_id }}',
                        deskripsi: '{{ addslashes($product->deskripsi) }}',
                        gambar: '{{ $product->gambar }}'
                    })"
                    class="flex-1 text-center py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                    Edit
                </button>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin hapus product ini?')"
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
                    <th class="border-b p-3 text-left">#</th>
                    <th class="border-b p-3 text-left">Nama</th>
                    <th class="border-b p-3 text-left">Harga</th>
                    <th class="border-b p-3 text-left">Stok</th>
                    <th class="border-b p-3 text-left">Kategori</th>
                    <th class="border-b p-3 text-left">Gambar</th>
                    <th class="border-b p-3 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="border-b p-3">{{ $loop->iteration }}</td>
                    <td class="border-b p-3 font-medium">{{ $product->nama }}</td>
                    <td class="border-b p-3">Rp {{ number_format($product->harga->harga_jual ?? 0, 0, ',', '.') }}</td>
                    <td class="border-b p-3">{{ $product->stok }}</td>
                    <td class="border-b p-3">{{ $product->kategori->nama_kategori ?? '-' }}</td>
                    <td class="border-b p-3">
                        @if($product->gambar)
                            <img src="{{ asset('storage/'.$product->gambar) }}" alt="gambar" class="w-16 h-16 object-cover rounded">
                        @else
                            -
                        @endif
                    </td>
                    <td class="border-b p-3 text-center space-x-2">
                        <button
                            @click="openEdit({
                                id: {{ $product->id }},
                                nama: '{{ addslashes($product->nama) }}',
                                harga_id: '{{ $product->harga_id }}',
                                stok: '{{ $product->stok }}',
                                kategori_id: '{{ $product->kategori_id }}',
                                deskripsi: '{{ addslashes($product->deskripsi) }}',
                                gambar: '{{ $product->gambar }}'
                            })"
                            class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                            Edit
                        </button>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus product ini?')"
                                class="text-red-600 hover:text-red-800 font-medium transition-colors ml-2">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Modal --}}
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
            class="bg-white rounded-xl w-full max-w-md max-h-[90vh] overflow-y-auto"
        >
            <div class="p-6 border-b">
                <h3 class="text-xl font-semibold text-gray-800" x-text="editMode ? 'Edit Product' : 'Tambah Product'"></h3>
            </div>

            <form
                :action="editMode
                    ? '{{ url('admin/products') }}/' + id
                    : '{{ route('admin.products.store') }}'"
                method="POST"
                enctype="multipart/form-data"
                class="p-6"
            >
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="space-y-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Nama Product</label>
                        <input type="text" name="nama" x-model="nama"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition"
                            placeholder="Masukkan nama product" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Harga</label>
                            <select name="harga_id" x-model="harga_id" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition">
                                <option value="">-- Pilih Harga --</option>
                                @foreach(\App\Models\Harga::all() as $harga)
                                    <option value="{{ $harga->id }}">Rp {{ number_format($harga->harga_jual, 0, ',', '.') }} ({{ $harga->gram }} gram) </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Stok</label>
                            <input type="number" name="stok" x-model="stok"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition"
                                placeholder="0" required>
                        </div>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Kategori</label>
                        <select name="kategori_id" x-model="kategori_id" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea name="deskripsi" x-model="deskripsi"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition"
                            rows="3" placeholder="Masukkan deskripsi product"></textarea>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Gambar</label>
                        <input type="file" name="gambar"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition">
                        <template x-if="editMode && gambar">
                            <div class="mt-3">
                                <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                                <img :src="'/storage/' + gambar" class="w-32 h-32 object-cover rounded border">
                            </div>
                        </template>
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
