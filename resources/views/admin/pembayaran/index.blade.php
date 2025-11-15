@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran')

@section('content')
<div x-data="pembayaranApp()">
    <!-- Page Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Pembayaran</h2>
        <p class="text-gray-600">Kelola dan verifikasi pembayaran dari customer</p>
    </div>

    <!-- Alert Notification -->
    <div x-show="alert.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform translate-y-2"
         :class="alert.type === 'success' ? 'bg-green-100 border-l-4 border-green-500 text-green-700' : 'bg-red-100 border-l-4 border-red-500 text-red-700'"
         class="p-4 rounded mb-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i :class="alert.type === 'success' ? 'fas fa-check-circle text-green-500' : 'fas fa-exclamation-circle text-red-500'" class="mr-2"></i>
                <span class="font-medium" x-text="alert.message"></span>
            </div>
            <button @click="alert.show = false" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode Pembayaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nominal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Pembayaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pembayaran as $item)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $loop->iteration + ($pembayaran->currentPage() - 1) * $pembayaran->perPage() }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            #{{ $item->order_id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $item->order->nama ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $item->metode_pembayaran }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">
                            {{ $item->kode_pembayaran }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($item->order->status == 'selesai') bg-green-100 text-green-800
                                @elseif($item->order->status == 'proses') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800 @endif">
                                <span x-text="getStatusText('{{ $item->order->status }}')"></span>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <!-- Toggle Verify Button -->
                            @if($item->order->status != 'selesai')
                            <button @click="verifyPayment({{ $item->id }})"
                                class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                                <i class="fas fa-check mr-1"></i>
                                Verifikasi
                            </button>
                            @else
                            <span class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-gray-400 cursor-not-allowed">
                                <i class="fas fa-check-double mr-1"></i>
                                Terverifikasi
                            </span>
                            @endif

                            <!-- View Details Button -->
                            <button @click="showDetail({{ $item->id }})"
                                class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors duration-200">
                                <i class="fas fa-eye mr-1"></i>
                                Detail
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">
                            <div class="flex flex-col items-center justify-center py-8">
                                <i class="fas fa-receipt text-4xl text-gray-300 mb-3"></i>
                                <p class="text-gray-500">Belum ada data pembayaran</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pembayaran->hasPages())
        <div class="bg-white px-6 py-3 border-t border-gray-200">
            {{ $pembayaran->links() }}
        </div>
        @endif
    </div>

    <!-- Verification Modal -->
    <div x-show="modal.verify.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Verifikasi Pembayaran
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                Apakah Anda yakin ingin memverifikasi pembayaran ini?
                                Status order akan diubah menjadi <span class="font-semibold text-green-600">Selesai</span>.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                    <button @click="confirmVerify()" type="button"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors duration-200">
                        <i class="fas fa-check mr-2"></i>
                        Ya, Verifikasi
                    </button>
                    <button @click="modal.verify.show = false" type="button"
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 sm:mt-0 sm:w-auto sm:text-sm transition-colors duration-200">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div x-show="modal.detail.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                                Detail Pembayaran
                            </h3>

                            <div x-show="modal.detail.loading" class="text-center py-8">
                                <i class="fas fa-spinner fa-spin text-2xl text-yellow-500 mb-2"></i>
                                <p class="text-gray-500">Memuat data...</p>
                            </div>

                            <div x-show="!modal.detail.loading && modal.detail.data">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Order Information -->
                                    <div>
                                        <h4 class="text-md font-medium text-gray-900 mb-3">Informasi Order</h4>
                                        <dl class="space-y-2">
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Order ID</dt>
                                                <dd class="text-sm text-gray-900" x-text="'#' + modal.detail.data.order_id"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Nama Customer</dt>
                                                <dd class="text-sm text-gray-900" x-text="modal.detail.data.order?.nama || 'N/A'"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                                <dd class="text-sm text-gray-900" x-text="modal.detail.data.order?.email || 'N/A'"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">No. HP</dt>
                                                <dd class="text-sm text-gray-900" x-text="modal.detail.data.order?.no_hp || 'N/A'"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Alamat</dt>
                                                <dd class="text-sm text-gray-900" x-text="modal.detail.data.order?.alamat || 'N/A'"></dd>
                                            </div>
                                        </dl>
                                    </div>

                                    <!-- Payment Information -->
                                    <div>
                                        <h4 class="text-md font-medium text-gray-900 mb-3">Informasi Pembayaran</h4>
                                        <dl class="space-y-2">
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Metode Pembayaran</dt>
                                                <dd class="text-sm text-gray-900" x-text="modal.detail.data.metode_pembayaran"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Nominal</dt>
                                                <dd class="text-lg font-semibold text-green-600" x-text="'Rp ' + formatCurrency(modal.detail.data.nominal)"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Kode Pembayaran</dt>
                                                <dd class="text-sm font-mono text-gray-900" x-text="modal.detail.data.kode_pembayaran"></dd>
                                            </div>
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Status Order</dt>
                                                <dd>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                                          :class="getStatusClass(modal.detail.data.order?.status)">
                                                        <span x-text="getStatusText(modal.detail.data.order?.status)"></span>
                                                    </span>
                                                </dd>
                                            </div>
                                            <div>
                                                <dt class="text-sm font-medium text-gray-500">Tanggal</dt>
                                                <dd class="text-sm text-gray-900" x-text="formatDate(modal.detail.data.created_at)"></dd>
                                            </div>
                                        </dl>
                                    </div>
                                </div>

                                <!-- Bukti Pembayaran -->
                                <div x-show="modal.detail.data.bukti_pembayaran" class="mt-6 pt-6 border-t border-gray-200">
                                    <h4 class="text-md font-medium text-gray-900 mb-3">Bukti Pembayaran</h4>
                                    <img :src="'{{ asset('storage/') }}/' + modal.detail.data.bukti_pembayaran"
                                         alt="Bukti Pembayaran"
                                         class="rounded-lg shadow-sm border border-gray-200 max-w-xs">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button @click="modal.detail.show = false" type="button"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-yellow-600 text-base font-medium text-white hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors duration-200">
                        <i class="fas fa-times mr-2"></i>
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function pembayaranApp() {
    return {
        alert: {
            show: false,
            type: 'success',
            message: ''
        },
        modal: {
            verify: {
                show: false,
                paymentId: null
            },
            detail: {
                show: false,
                loading: false,
                data: null
            }
        },

        getStatusText(status) {
            const statusMap = {
                'pending': 'Pending',
                'proses': 'Proses',
                'selesai': 'Selesai'
            };
            return statusMap[status] || status;
        },

        getStatusClass(status) {
            const classMap = {
                'selesai': 'bg-green-100 text-green-800',
                'proses': 'bg-yellow-100 text-yellow-800',
                'pending': 'bg-gray-100 text-gray-800'
            };
            return classMap[status] || 'bg-gray-100 text-gray-800';
        },

        formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID').format(amount);
        },

        formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        showAlert(type, message) {
            this.alert.type = type;
            this.alert.message = message;
            this.alert.show = true;

            setTimeout(() => {
                this.alert.show = false;
            }, 5000);
        },

        verifyPayment(paymentId) {
            this.modal.verify.paymentId = paymentId;
            this.modal.verify.show = true;
        },

        async showDetail(paymentId) {
            this.modal.detail.show = true;
            this.modal.detail.loading = true;
            this.modal.detail.data = null;

            try {
                const response = await fetch(`/admin/pembayaran/${paymentId}/detail`);
                const data = await response.json();

                if (data.success) {
                    this.modal.detail.data = data.data;
                } else {
                    this.showAlert('error', 'Gagal memuat detail pembayaran');
                    this.modal.detail.show = false;
                }
            } catch (error) {
                this.showAlert('error', 'Terjadi kesalahan saat memuat detail');
                this.modal.detail.show = false;
            } finally {
                this.modal.detail.loading = false;
            }
        },

        async confirmVerify() {
            try {
                this.modal.verify.show = false;

                const response = await fetch(`/admin/pembayaran/${this.modal.verify.paymentId}/verify`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showAlert('success', data.message);
                    // Reload page after 2 seconds to see changes
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    this.showAlert('error', data.message);
                }
            } catch (error) {
                this.showAlert('error', 'Terjadi kesalahan saat memverifikasi pembayaran');
                console.error('Error:', error);
            }
        }
    }
}
</script>
@endsection
