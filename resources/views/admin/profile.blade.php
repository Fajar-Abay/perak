@extends('layouts.admin')

@section('title', 'Profile Perusahaan')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Profile Perusahaan</h1>
        <p class="text-gray-600 mt-2">Kelola informasi dan identitas perusahaan Anda</p>
    </div>

    <!-- Profile Form -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <form action="{{ route('admin.profile.update', $profile->id) }}" method="POST" enctype="multipart/form-data" x-data="{ logoPreview: '{{ $profile->logo ? asset('storage/logo/' . $profile->logo) : '' }}' }">
            @csrf
            @method('PUT')

            <!-- Logo Section -->
            <div class="border-b border-gray-200 px-6 py-6">
                <div class="flex flex-col md:flex-row md:items-center md:space-x-6">
                    <!-- Logo Preview -->
                    <div class="flex-shrink-0 mb-4 md:mb-0">
                        <div class="relative">
                            <div class="w-32 h-32 rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 flex items-center justify-center overflow-hidden">
                                <template x-if="logoPreview">
                                    <img :src="logoPreview" alt="Logo Preview" class="w-full h-full object-contain">
                                </template>
                                <template x-if="!logoPreview">
                                    <div class="text-center text-gray-400">
                                        <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span class="text-xs mt-1 block">No Logo</span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Logo Upload -->
                    <div class="flex-1">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Logo Perusahaan</h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Upload logo perusahaan Anda. Format yang didukung: JPG, PNG, GIF. Maksimal 2MB.
                        </p>
                        <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                            <label class="relative cursor-pointer">
                                <input
                                    type="file"
                                    name="logo"
                                    class="hidden"
                                    accept="image/*"
                                    @change="
                                        const file = $event.target.files[0];
                                        if (file) {
                                            if (file.size > 2048 * 1024) {
                                                alert('File terlalu besar. Maksimal 2MB.');
                                                $event.target.value = '';
                                                return;
                                            }
                                            logoPreview = URL.createObjectURL(file);
                                        }
                                    "
                                >
                                <span class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 transition-colors duration-200 text-sm font-medium">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                    Pilih Logo
                                </span>
                            </label>
                            <span x-text="$refs.logoInput?.files[0]?.name || 'Belum ada file dipilih'" class="text-sm text-gray-500"></span>
                        </div>
                        @error('logo')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Fields -->
            <div class="px-6 py-6 space-y-6">
                <!-- Nama Perusahaan -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan *</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $profile->nama) }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors duration-200 @error('nama') border-red-500 @enderror"
                        placeholder="Masukkan nama perusahaan"
                    >
                    @error('nama')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email & No HP Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $profile->email) }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors duration-200 @error('email') border-red-500 @enderror"
                            placeholder="email@perusahaan.com"
                        >
                        @error('email')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No HP -->
                    <div>
                        <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">No. Telepon *</label>
                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            value="{{ old('no_hp', $profile->no_hp) }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors duration-200 @error('no_hp') border-red-500 @enderror"
                            placeholder="Contoh: 081234567890"
                        >
                        @error('no_hp')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">Alamat *</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="3"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors duration-200 @error('alamat') border-red-500 @enderror"
                        placeholder="Masukkan alamat lengkap perusahaan"
                    >{{ old('alamat', $profile->alamat) }}</textarea>
                    @error('alamat')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tentang Kami -->
                <div>
                    <label for="tentang_kami" class="block text-sm font-medium text-gray-700 mb-2">Tentang Kami *</label>
                    <textarea
                        id="tentang_kami"
                        name="tentang_kami"
                        rows="5"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors duration-200 @error('tentang_kami') border-red-500 @enderror"
                        placeholder="Deskripsikan perusahaan Anda secara lengkap"
                    >{{ old('tentang_kami', $profile->tentang_kami) }}</textarea>
                    @error('tentang_kami')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-4 space-y-3 sm:space-y-0">
                    <!-- Cancel Button -->
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200"
                    >
                        Batal
                    </a>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="inline-flex justify-center items-center px-6 py-3 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors duration-200 shadow-sm"
                    >
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Profile
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Current Info Card -->
    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Saat Ini</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
                <div>
                    <span class="text-sm font-medium text-gray-500">Nama Perusahaan</span>
                    <p class="text-gray-900">{{ $profile->nama ?: '-' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">Email</span>
                    <p class="text-gray-900">{{ $profile->email ?: '-' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">No. Telepon</span>
                    <p class="text-gray-900">{{ $profile->no_hp ?: '-' }}</p>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <span class="text-sm font-medium text-gray-500">Alamat</span>
                    <p class="text-gray-900">{{ $profile->alamat ?: '-' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">Terakhir Diupdate</span>
                    <p class="text-gray-900">{{ $profile->updated_at ? $profile->updated_at->format('d M Y H:i') : '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-resize textarea
    function autoResize(textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = textarea.scrollHeight + 'px';
    }

    // Initialize auto-resize for textareas
    document.addEventListener('DOMContentLoaded', function() {
        const textareas = document.querySelectorAll('textarea');
        textareas.forEach(textarea => {
            autoResize(textarea);
            textarea.addEventListener('input', function() {
                autoResize(this);
            });
        });
    });
</script>
@endpush
