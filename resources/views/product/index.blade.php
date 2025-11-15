@extends("layouts.app")

@section("content")

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="pt-16 pb-20 px-4" x-data="productFilter()">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">
                <i class="fa-solid fa-gem text-yellow-500 mr-2"></i>Produk Kami
            </h1>
            <p class="text-sm sm:text-base text-gray-600">Temukan perhiasan perak terbaik untuk Anda ✨</p>
        </div>

        <!-- Search & Filter -->
        <div class="mb-6 space-y-3">
            <!-- Search -->
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3.5 text-gray-400 text-sm"></i>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Cari produk..."
                    class="w-full pl-10 pr-4 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 text-sm sm:text-base"
                >
            </div>

            <!-- Kategori -->
            <select
                x-model="selectedCategory"
                class="w-full px-3 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 bg-white text-sm sm:text-base"
            >
                <option value="">Semua Kategori</option>
                <template x-for="category in categories" :key="category.id">
                    <option :value="category.id" x-text="category.nama_kategori"></option>
                </template>
            </select>

            <!-- Jumlah hasil -->
            <div class="text-xs sm:text-sm text-gray-600 text-right" x-show="search || selectedCategory">
                <i class="fa-solid fa-box-open mr-1"></i>
                <span x-text="filteredProducts.length"></span> produk ditemukan
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 mt-4">
            <template x-for="product in filteredProducts" :key="product.id">
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
                    <div class="relative aspect-w-16 aspect-h-12 bg-gray-100">
                        <template x-if="product.gambar">
                            <img :src="'{{ asset('storage/') }}/' + product.gambar" :alt="product.nama" class="w-full h-56 object-contain rounded-md mb-4">
                        </template>
                        <template x-if="!product.gambar">
                            <div class="w-full h-56 flex items-center justify-center text-gray-400">
                                <i class="fa-solid fa-image text-3xl"></i>
                            </div>
                        </template>

                        <div class="absolute top-2 right-2">
                            <span x-text="product.stok <= 0 ? 'HABIS' : product.stok + ' tersedia'"
                                class="text-xs px-2 py-1 rounded-full font-semibold"
                                :class="product.stok <= 0 ? 'bg-red-500 text-white' : 'bg-green-500 text-white'">
                            </span>
                        </div>
                    </div>

                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 text-base sm:text-lg mb-1" x-text="product.nama"></h3>

                        <div class="mb-2">
                            <template x-for="category in categories" :key="category.id">
                                <span x-show="product.kategori_id == category.id"
                                    class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full"
                                    x-text="category.nama_kategori">
                                </span>
                            </template>
                        </div>

                        <p class="text-base sm:text-lg font-bold text-yellow-600 mb-2 sm:mb-3"
                        x-text="product.harga ? 'Rp ' + formatNumber(product.harga.harga_jual) : 'Harga tidak tersedia'"></p>

                        <p class="text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4 line-clamp-2"
                        x-text="product.deskripsi || 'Tidak ada deskripsi'"></p>

                        <button @click="addToCart(product)"
                                :disabled="product.stok <= 0"
                                class="w-full py-2 sm:py-2.5 rounded-lg flex items-center justify-center font-medium transition text-sm sm:text-base"
                                :class="product.stok <= 0 ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-yellow-500 hover:bg-yellow-600 text-white'">
                            <template x-if="product.stok <= 0">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-ban"></i>
                                    <span>Stok Habis</span>
                                </div>
                            </template>
                            <template x-if="product.stok > 0">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-cart-plus "></i>
                                </div>
                            </template>
                        </button>
                    </div>
                </div>
            </template>

            <div x-show="filteredProducts.length === 0" class="col-span-full text-center py-8 text-gray-500">
                <i class="fa-regular fa-face-frown text-4xl mb-2"></i><br>
                <span class="text-base">Tidak ada produk yang ditemukan</span>
            </div>
        </div>


        <!-- Pagination -->
        <div class="mt-6 sm:mt-8">
            {{ $products->links() }}
        </div>
    </div>

    <!-- Tombol Keranjang - Mobile Optimized -->
    <button
        @click="showCart = true"
        class="fixed bottom-20 sm:bottom-6 right-4 bg-yellow-500 hover:bg-yellow-600 text-white rounded-full shadow-2xl p-3 sm:p-4 flex items-center justify-center transition-transform duration-300 hover:scale-110 z-40"
    >
        <i class="fa-solid fa-cart-shopping text-lg sm:text-2xl"></i>
        <span
            x-show="cartCount > 0"
            x-text="cartCount"
            class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center shadow-md font-semibold"
        ></span>
    </button>

    <!-- Sidebar Keranjang - Mobile Full Screen -->
    <div
        x-show="showCart"
        x-transition:enter="transition transform ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-0 bg-white z-50 flex flex-col sm:inset-y-0 sm:right-0 sm:w-96 sm:left-auto"
    >
        <!-- Header -->
        <div class="bg-yellow-500 text-white p-4 flex justify-between items-center sticky top-0 z-10">
            <h3 class="font-bold text-lg"><i class="fa-solid fa-basket-shopping mr-2"></i>Keranjang</h3>
            <button @click="showCart = false" class="hover:text-gray-200 p-1">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-4 space-y-3 pb-24 sm:pb-4">
            <template x-if="cart.length === 0">
                <div class="text-center py-12 text-gray-500">
                    <i class="fa-solid fa-cart-shopping text-4xl mb-3 opacity-50"></i>
                    <p class="text-base">Keranjang kosong</p>
                </div>
            </template>

            <template x-for="item in cart" :key="item.id">
                <div class="flex justify-between items-center border-b pb-3">
                    <div class="flex-1 min-w-0 mr-3">
                        <p class="font-semibold text-sm truncate" x-text="item.name"></p>
                        <p class="text-xs text-gray-500 mt-1" x-text="'Rp ' + formatNumber(item.price)"></p>
                        <!-- Tampilkan stok tersisa -->
                        <p class="text-xs text-red-500 mt-1"
                           x-show="getProductStock(item.id) <= 0">Stok habis!</p>
                        <p class="text-xs text-orange-500 mt-1"
                           x-show="getProductStock(item.id) > 0 && getProductStock(item.id) < 5">
                            Stok tinggal: <span x-text="getProductStock(item.id)"></span>
                        </p>
                    </div>
                    <div class="flex items-center space-x-3 flex-shrink-0">
                        <button
                            @click="decreaseQuantity(item.id)"
                            class="w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-full text-gray-600 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="item.quantity <= 1"
                        >
                            <i class="fa-solid fa-minus text-xs"></i>
                        </button>
                        <span class="font-semibold text-sm min-w-4 text-center" x-text="item.quantity"></span>
                        <button
                            @click="increaseQuantity(item.id)"
                            class="w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-full text-gray-600 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="getProductStock(item.id) <= item.quantity"
                        >
                            <i class="fa-solid fa-plus text-xs"></i>
                        </button>
                        <button
                            @click="removeFromCart(item.id)"
                            class="w-8 h-8 flex items-center justify-center bg-red-50 hover:bg-red-100 rounded-full text-red-500 transition ml-1"
                        >
                            <i class="fa-solid fa-trash text-xs"></i>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Footer - Sticky di Mobile -->
        <div class="border-t bg-white p-4 sticky bottom-0 shadow-lg sm:shadow-none">
            <div class="flex justify-between items-center mb-3">
                <span class="font-semibold text-gray-700">Total:</span>
                <span class="font-bold text-yellow-600 text-lg" x-text="'Rp ' + formatNumber(total)"></span>
            </div>
            <button
                class="w-full bg-green-500 hover:bg-green-600 text-white py-3 rounded-lg font-semibold transition flex items-center justify-center disabled:bg-gray-300 disabled:cursor-not-allowed disabled:text-gray-500"
                :disabled="cart.length === 0 || hasOutOfStockItems"
                @click="showCheckoutForm = true"
            >
                <i class="fa-solid fa-credit-card mr-2"></i>
                <span x-text="hasOutOfStockItems ? 'Ada stok habis' : 'Checkout'"></span>
            </button>
        </div>
    </div>

    <!-- Modal Form Checkout - Mobile Optimized -->
    <div
        x-show="showCheckoutForm"
        x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4"
    >
        <div
            @click.outside="showCheckoutForm = false"
            class="bg-white rounded-t-2xl sm:rounded-xl w-full h-[90vh] sm:h-auto sm:max-h-[90vh] sm:max-w-md overflow-y-auto"
        >
            <!-- Header Sticky -->
            <div class="bg-yellow-500 text-white p-4 flex justify-between items-center sticky top-0 z-10">
                <h3 class="font-bold text-lg"><i class="fa-solid fa-truck mr-2"></i>Informasi Pengiriman</h3>
                <button @click="showCheckoutForm = false" class="hover:text-gray-200 p-1">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <form @submit.prevent="processCheckout" class="p-4 space-y-4 pb-6">
                <!-- Nama -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-user mr-1"></i>Nama Lengkap
                    </label>
                    <input
                        type="text"
                        x-model="checkoutForm.nama"
                        required
                        class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 text-sm sm:text-base"
                        placeholder="Masukkan nama lengkap"
                    >
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-envelope mr-1"></i>Email
                    </label>
                    <input
                        type="email"
                        x-model="checkoutForm.email"
                        required
                        class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 text-sm sm:text-base"
                        placeholder="nama@email.com"
                    >
                </div>

                <!-- No HP -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-phone mr-1"></i>Nomor HP
                    </label>
                    <input
                        type="tel"
                        x-model="checkoutForm.no_hp"
                        required
                        class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 text-sm sm:text-base"
                        placeholder="08xxxxxxxxxx"
                    >
                </div>

                <!-- Alamat -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-location-dot mr-1"></i>Alamat Lengkap
                    </label>
                    <textarea
                        x-model="checkoutForm.alamat"
                        required
                        rows="3"
                        class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 text-sm sm:text-base resize-none"
                        placeholder="Masukkan alamat lengkap pengiriman"
                    ></textarea>
                </div>

                <!-- Ringkasan Pesanan -->
                <div class="border-t pt-4">
                    <h4 class="font-semibold text-gray-700 mb-3">Ringkasan Pesanan</h4>
                    <div class="space-y-2 text-sm">
                        <template x-for="item in cart" :key="item.id">
                            <div class="flex justify-between">
                                <span class="truncate mr-2" x-text="item.name + ' x' + item.quantity"></span>
                                <span class="flex-shrink-0" x-text="'Rp ' + formatNumber(item.price * item.quantity)"></span>
                            </div>
                        </template>
                        <div class="border-t pt-2 font-semibold flex justify-between text-base">
                            <span>Total:</span>
                            <span x-text="'Rp ' + formatNumber(total)"></span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex space-x-3 pt-4 sticky bottom-0 bg-white pb-2">
                    <button
                        type="button"
                        @click="showCheckoutForm = false"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-lg font-semibold transition text-sm sm:text-base"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="isProcessing || hasOutOfStockItems"
                        class="flex-1 bg-green-500 hover:bg-green-600 text-white py-3 rounded-lg font-semibold transition text-sm sm:text-base flex items-center justify-center disabled:bg-gray-300 disabled:cursor-not-allowed"
                    >
                        <i class="fa-solid fa-paper-plane mr-2"></i>
                        <span x-text="isProcessing ? 'Memproses...' : (hasOutOfStockItems ? 'Ada stok habis' : 'Konfirmasi')"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal QR Code -->
    <div
        x-show="showQRModal"
        x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4"
    >
        <div
            @click.outside="showQRModal = false"
            class="bg-white rounded-xl shadow-lg w-full max-w-sm p-6 text-center relative"
        >
            <button
                @click="showQRModal = false"
                class="absolute top-3 right-3 text-gray-500 hover:text-gray-700"
            >
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-qrcode text-yellow-500 mr-2"></i>
                QR Code Pesananmu
            </h3>

            <template x-if="qrImageUrl">
                <img
                    :src="qrImageUrl"
                    alt="QR Code"
                    class="mx-auto mb-4 w-48 h-48 object-contain border border-gray-200 rounded-lg shadow-sm"
                >
            </template>

            <p class="text-sm text-gray-600 mb-4">
                Scan QR code ini untuk melihat detail pesananmu.
            </p>

            <a
                :href="qrImageUrl"
                download="qrcode_pesanan.png"
                class="inline-flex items-center justify-center w-full bg-green-500 hover:bg-green-600 text-white py-2.5 rounded-lg font-semibold transition"
            >
                <i class="fa-solid fa-download mr-2"></i> Download QR Code
            </a>
        </div>
    </div>

    <!-- Overlay -->
    <div
        x-show="showCart || showCheckoutForm"
        @click="showCart = false; showCheckoutForm = false"
        x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 z-40"
    ></div>

    <!-- Toast - Mobile Position -->
    <div
        x-show="showToast"
        x-transition.opacity
        class="fixed bottom-24 left-4 right-4 sm:left-auto sm:right-6 px-4 py-3 rounded-lg shadow-lg flex items-center space-x-2 z-50 max-w-sm mx-auto sm:mx-0"
        :class="toastType === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'"
    >
        <i :class="toastType === 'success' ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-exclamation'"></i>
        <span class="text-sm" x-text="toastMessage"></span>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('productFilter', () => ({
        search: '',
        selectedCategory: '',
        categories: @json($categories),
        allProducts: @json($products->items()),

        showCart: false,
        showCheckoutForm: false,
        showToast: false,
        toastMessage: '',
        toastType: 'success',
        isProcessing: false,
        showQRModal: false,
        qrImageUrl: '',

        cart: JSON.parse(localStorage.getItem('cart')) || [],

        checkoutForm: {
            nama: '',
            email: '',
            no_hp: '',
            alamat: ''
        },

        // Computed properties
        get filteredProducts() {
            return this.allProducts.filter(product => {
                const searchMatch = product.nama.toLowerCase().includes(this.search.toLowerCase()) ||
                    (product.deskripsi && product.deskripsi.toLowerCase().includes(this.search.toLowerCase()));
                const categoryMatch = !this.selectedCategory || product.kategori_id == this.selectedCategory;
                return searchMatch && categoryMatch;
            });
        },

        get cartCount() {
            return this.cart.reduce((sum, item) => sum + item.quantity, 0);
        },

        get total() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },

        get hasOutOfStockItems() {
            return this.cart.some(item => {
                const product = this.allProducts.find(p => p.id === item.id);
                return !product || product.stok <= 0;
            });
        },

        // Methods
        addToCart(product) {
            // Cek stok sebelum menambahkan
            if (product.stok <= 0) {
                this.showErrorToast('Stok produk habis!');
                return;
            }

            const price = product.harga ? product.harga.harga_jual : 0;
            const existing = this.cart.find(i => i.id === product.id);

            if (existing) {
                // Cek stok tersedia untuk quantity yang diminta
                if (existing.quantity >= product.stok) {
                    this.showErrorToast('Stok tidak mencukupi!');
                    return;
                }
                existing.quantity++;
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.nama,
                    price: price,
                    quantity: 1
                });
            }

            this.saveCart();
            this.showSuccessToast(`${product.nama} ditambahkan ke keranjang!`);
        },

        getProductStock(productId) {
            const product = this.allProducts.find(p => p.id === productId);
            return product ? parseInt(product.stok) : 0;
        },

        increaseQuantity(id) {
            const item = this.cart.find(i => i.id === id);
            const stock = this.getProductStock(id);

            if (item && item.quantity < stock) {
                item.quantity++;
                this.saveCart();
            } else {
                this.showErrorToast('Stok tidak mencukupi!');
            }
        },

        decreaseQuantity(id) {
            const item = this.cart.find(i => i.id === id);
            if (item.quantity > 1) {
                item.quantity--;
                this.saveCart();
            } else {
                this.removeFromCart(id);
            }
        },

        removeFromCart(id) {
            this.cart = this.cart.filter(i => i.id !== id);
            this.saveCart();
            this.showSuccessToast('Produk dihapus dari keranjang');
        },

        async processCheckout() {
            // Validasi stok terlebih dahulu
            for (const item of this.cart) {
                const stock = this.getProductStock(item.id);
                if (stock <= 0) {
                    this.showErrorToast(`Produk ${item.name} sudah habis!`);
                    return;
                }
                if (item.quantity > stock) {
                    this.showErrorToast(`Stok ${item.name} tidak mencukupi!`);
                    return;
                }
            }

            this.isProcessing = true;

            try {
                const response = await axios.post('/checkout', {
                    ...this.checkoutForm,
                    cart: this.cart,
                    total: this.total
                });

                if (response.data.success) {
                    this.cart = [];
                    this.saveCart();
                    this.showCheckoutForm = false;
                    this.showCart = false;
                    this.resetCheckoutForm();

                    this.qrImageUrl = response.data.qr_customer_download_url;
                    this.showQRModal = true;

                    this.showSuccessToast('Pesanan berhasil dibuat!');
                } else {
                    throw new Error(response.data.message || 'Checkout gagal');
                }
            } catch (error) {
                console.error('Checkout error:', error);
                this.showErrorToast(error.response?.data?.message || 'Checkout gagal. Silakan coba lagi.');
            } finally {
                this.isProcessing = false;
            }
        },

        resetCheckoutForm() {
            this.checkoutForm = {
                nama: '',
                email: '',
                no_hp: '',
                alamat: ''
            };
        },

        saveCart() {
            localStorage.setItem('cart', JSON.stringify(this.cart));
        },

        formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        },

        showSuccessToast(message) {
            this.toastMessage = message;
            this.toastType = 'success';
            this.showToast = true;
            setTimeout(() => (this.showToast = false), 3000);
        },

        showErrorToast(message) {
            this.toastMessage = message;
            this.toastType = 'error';
            this.showToast = true;
            setTimeout(() => (this.showToast = false), 3000);
        },
    }));
});
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Pastikan pagination mobile friendly */
.pagination {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.25rem;
}

.pagination .page-item .page-link {
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
}

/* Improve touch targets for mobile */
button,
input,
select,
textarea {
    font-size: 16px; /* Prevent zoom on iOS */
}

/* Style untuk button disabled */
button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

button:disabled:hover {
    transform: none !important;
}

@media (max-width: 640px) {
    .pagination .page-item .page-link {
        padding: 0.375rem 0.5rem;
        font-size: 0.75rem;
        min-width: 2.5rem;
    }
}
</style>

@endsection
