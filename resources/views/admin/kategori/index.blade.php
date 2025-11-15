@extends('layouts.admin')

@section('content')
<div
    x-data="{
        openModal: false,
        editMode: false,
        id: null,
        nama_kategori: '',
        openCreate() {
            this.editMode = false;
            this.nama_kategori = '';
            this.id = null;
            this.openModal = true;
        },
        openEdit(kategori) {
            this.editMode = true;
            this.id = kategori.id;
            this.nama_kategori = kategori.nama_kategori;
            this.openModal = true;
        }
    }"
    class="py-4 px-4 font-[Poppins]"
>
    <!-- Header -->
    <div class="flex flex-col space-y-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Kategori</h2>
        <button @click="openCreate"
            class="bg-yellow-600 text-white px-4 py-3 rounded-lg shadow hover:bg-yellow-700 transition-all duration-300 font-semibold w-full sm:w-auto">
            + Tambah Kategori
        </button>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <!-- Mobile Card View -->
        <div class="block sm:hidden">
            @foreach ($kategoris as $kategori)
            <div class="border-b p-4 hover:bg-yellow-50 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <div class="font-medium text-gray-900">{{ $kategori->nama_kategori }}</div>
                    <div class="text-sm text-gray-500">#{{ $loop->iteration }}</div>
                </div>
                <div class="flex space-x-3 pt-2">
                    <button
                        @click="openEdit({ id: {{ $kategori->id }}, nama_kategori: '{{ addslashes($kategori->nama_kategori) }}' })"
                        class="text-blue-600 hover:text-blue-800 font-medium text-sm transition-colors flex-1 text-center py-1 border border-blue-600 rounded">
                        Edit
                    </button>
                    <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus kategori ini?')"
                            class="text-red-600 hover:text-red-800 font-medium text-sm transition-colors w-full py-1 border border-red-600 rounded">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Desktop Table View -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-yellow-50 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="border-b p-3 text-left">#</th>
                        <th class="border-b p-3 text-left">Nama Kategori</th>
                        <th class="border-b p-3 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach ($kategoris as $kategori)
                    <tr class="hover:bg-yellow-50 transition-colors">
                        <td class="border-b p-3">{{ $loop->iteration }}</td>
                        <td class="border-b p-3">{{ $kategori->nama_kategori }}</td>
                        <td class="border-b p-3 text-center space-x-2">
                            <button
                                @click="openEdit({ id: {{ $kategori->id }}, nama_kategori: '{{ addslashes($kategori->nama_kategori) }}' })"
                                class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                Edit
                            </button>
                            <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus kategori ini?')"
                                    class="text-red-600 hover:text-red-800 font-medium transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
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
            class="bg-white rounded-xl w-full max-w-md p-6 shadow-lg"
        >
            <h3 class="text-xl font-semibold mb-5 text-gray-800" x-text="editMode ? 'Edit Kategori' : 'Tambah Kategori'"></h3>

            <form
                :action="editMode
                    ? '{{ url('admin/kategori') }}/' + id
                    : '{{ route('admin.kategori.store') }}'"
                method="POST"
            >
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="mb-5">
                    <label class="block mb-2 text-sm font-medium text-gray-700">Nama Kategori</label>
                    <input type="text" name="nama_kategori" x-model="nama_kategori"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition"
                        placeholder="Masukkan nama kategori" required>
                </div>

                <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-3">
                    <button type="button" @click="openModal = false"
                        class="px-4 py-3 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition font-medium order-2 sm:order-1">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-3 rounded-lg bg-yellow-600 text-white hover:bg-yellow-700 transition font-semibold order-1 sm:order-2"
                        x-text="editMode ? 'Perbarui' : 'Simpan'">
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
