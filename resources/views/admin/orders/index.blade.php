@extends('layouts.admin')

@section('title', 'Kelola Orders')

@section('content')
<div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6">
    <div class="flex justify-between items-center mb-4 sm:mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Kelola Orders</h1>
    </div>

    <!-- Notification Toast -->
    <div id="notification" class="fixed top-4 right-4 z-50 hidden max-w-sm w-full">
        <div class="bg-white rounded-lg shadow-lg border p-4 transform transition-all duration-300 ease-in-out">
            <div class="flex items-start">
                <div id="notificationIcon" class="flex-shrink-0"></div>
                <div class="ml-3 flex-1">
                    <p id="notificationText" class="text-sm font-medium"></p>
                </div>
                <button onclick="hideNotification()" class="ml-4 flex-shrink-0 text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Customer</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Email</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">No HP</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Tanggal</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-3 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">#{{ $order->id }}</div>
                            <div class="text-xs text-gray-500 sm:hidden">{{ $order->nama }}</div>
                            <div class="text-xs text-gray-500 sm:hidden">{{ $order->email }}</div>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900 hidden sm:table-cell">
                            <div class="font-medium">{{ $order->nama }}</div>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900 hidden md:table-cell">{{ $order->email }}</td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900 hidden lg:table-cell">{{ $order->no_hp }}</td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $order->order_items_count }} items
                            </span>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap">
                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline" id="statusForm{{ $order->id }}">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="updateStatus({{ $order->id }})"
                                    class="text-xs font-medium px-2 py-1 rounded-full border focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors duration-200
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800 border-yellow-300 hover:bg-yellow-200
                                    @elseif($order->status == 'proses') bg-blue-100 text-blue-800 border-blue-300 hover:bg-blue-200
                                    @else bg-green-100 text-green-800 border-green-300 hover:bg-green-200 @endif">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="proses" {{ $order->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900 hidden sm:table-cell">
                            <div>{{ $order->created_at->format('d/m/Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $order->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-1">
                                <button onclick="showOrderDetail({{ $order->id }})"
                                    class="bg-amber-500 hover:bg-amber-600 text-white p-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center"
                                    title="Detail Order">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="hidden sm:inline ml-1">Detail</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-3 py-8 text-center">
                            <div class="text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <p class="mt-2 text-sm font-medium">Tidak ada order yang ditemukan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="mt-4 sm:mt-6">
        {{ $orders->links() }}
    </div>
    @endif
</div>

<!-- Loading Spinner -->
<div id="loadingSpinner" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-48 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-amber-100">
                <svg class="animate-spin h-6 w-6 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Memperbarui...</h3>
        </div>
    </div>
</div>

<!-- Modal Detail Order -->
<div id="orderDetailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
        <div class="flex justify-between items-center p-4 sm:p-6 border-b">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800">Detail Order #<span id="modalOrderId"></span></h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors duration-200 p-1">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="p-4 sm:p-6 overflow-y-auto max-h-[calc(90vh-140px)]">
            <!-- Customer Information -->
            <div class="mb-6">
                <h4 class="text-base sm:text-lg font-semibold text-gray-800 mb-3">Informasi Customer</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Nama</label>
                        <p id="customerName" class="mt-1 text-sm text-gray-900"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Email</label>
                        <p id="customerEmail" class="mt-1 text-sm text-gray-900"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">No HP</label>
                        <p id="customerPhone" class="mt-1 text-sm text-gray-900"></p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-600">Alamat</label>
                        <p id="customerAddress" class="mt-1 text-sm text-gray-900"></p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="mb-6">
                <h4 class="text-base sm:text-lg font-semibold text-gray-800 mb-3">Items Order</h4>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">QR Code</th>
                            </tr>
                        </thead>
                        <tbody id="orderItemsBody" class="bg-white divide-y divide-gray-200">
                            <!-- Order items will be populated here -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- QR Customer -->
            <div class="mt-6" id="qrCustomerSection">
                <h4 class="text-base sm:text-lg font-semibold text-gray-800 mb-3">QR Code Customer</h4>
                <div id="qrCustomerImage" class="flex flex-col items-center">
                    <!-- QR Customer image will be populated here -->
                </div>
            </div>
        </div>

        <div class="flex justify-end p-4 sm:p-6 border-t bg-gray-50">
            <button onclick="closeModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 sm:px-6 py-2 rounded-lg font-medium transition-colors duration-200">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Notification functions
function showNotification(message, type = 'success') {
    const notification = document.getElementById('notification');
    const notificationIcon = document.getElementById('notificationIcon');
    const notificationText = document.getElementById('notificationText');

    // Set icon and color based on type
    if (type === 'success') {
        notificationIcon.innerHTML = `
            <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
        `;
        notification.classList.remove('bg-red-50', 'border-red-200');
        notification.classList.add('bg-green-50', 'border-green-200');
    } else {
        notificationIcon.innerHTML = `
            <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
        `;
        notification.classList.remove('bg-green-50', 'border-green-200');
        notification.classList.add('bg-red-50', 'border-red-200');
    }

    notificationText.textContent = message;
    notification.classList.remove('hidden');
    notification.classList.add('flex');

    // Auto hide after 5 seconds
    setTimeout(hideNotification, 5000);
}

function hideNotification() {
    const notification = document.getElementById('notification');
    notification.classList.add('hidden');
    notification.classList.remove('flex');
}

// Status update function
async function updateStatus(orderId) {
    const form = document.getElementById('statusForm' + orderId);
    const select = form.querySelector('select');
    const originalValue = select.dataset.originalValue;

    // Show loading spinner
    document.getElementById('loadingSpinner').classList.remove('hidden');

    try {
        const formData = new FormData(form);

        const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        if (!response.ok) {
            throw new Error('Network response was not ok');
        }

        // Show success notification
        showNotification('Status order berhasil diperbarui!', 'success');

        // Hide loading spinner
        document.getElementById('loadingSpinner').classList.add('hidden');

        // Reload page after short delay to show updated status
        setTimeout(() => {
            window.location.reload();
        }, 1000);

    } catch (error) {
        console.error('Error updating status:', error);

        // Revert select value
        select.value = originalValue;

        // Show error notification
        showNotification('Gagal memperbarui status. Silakan coba lagi.', 'error');

        // Hide loading spinner
        document.getElementById('loadingSpinner').classList.add('hidden');
    }
}

// Store original values when page loads
document.addEventListener('DOMContentLoaded', function() {
    const selects = document.querySelectorAll('select[name="status"]');
    selects.forEach(select => {
        select.dataset.originalValue = select.value;
    });
});

// Modal functions
function showOrderDetail(orderId) {
    // Show loading state
    document.getElementById('orderItemsBody').innerHTML = `
        <tr>
            <td colspan="3" class="px-3 py-4 text-center text-sm text-gray-500">
                Memuat data...
            </td>
        </tr>
    `;

    // Fetch order details
    fetch(`/admin/orders/${orderId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(order => {
            // Populate modal with order data
            document.getElementById('modalOrderId').textContent = order.id;
            document.getElementById('customerName').textContent = order.nama;
            document.getElementById('customerEmail').textContent = order.email;
            document.getElementById('customerPhone').textContent = order.no_hp;
            document.getElementById('customerAddress').textContent = order.alamat;

            // Populate order items
            const orderItemsBody = document.getElementById('orderItemsBody');
            if (order.order_items && order.order_items.length > 0) {
                let itemsHtml = '';
                order.order_items.forEach(item => {
                    const harga = new Intl.NumberFormat('id-ID').format(item.harga);
                    itemsHtml += `
                        <tr>
                            <td class="px-3 py-2 text-sm text-gray-900">Product #${item.product_id}</td>
                            <td class="px-3 py-2 text-sm text-gray-900">Rp ${harga}</td>
                            <td class="px-3 py-2 text-sm text-gray-900">
                                ${item.qr_path ?
                                    `<div class="flex flex-col sm:flex-row sm:items-center space-y-1 sm:space-y-0 sm:space-x-2">
                                        <a href="/storage/${item.qr_path}" target="_blank" class="text-amber-600 hover:text-amber-700 underline text-xs">Lihat QR</a>
                                        <a href="/storage/${item.qr_path}" download="qr_product_${item.product_id}.png" class="text-green-600 hover:text-green-700 underline text-xs">Download QR</a>
                                    </div>` :
                                    '<span class="text-gray-400 text-xs">Tidak ada QR</span>'
                                }
                            </td>
                        </tr>
                    `;
                });
                orderItemsBody.innerHTML = itemsHtml;
            } else {
                orderItemsBody.innerHTML = `
                    <tr>
                        <td colspan="3" class="px-3 py-4 text-center text-sm text-gray-500">
                            Tidak ada items untuk order ini.
                        </td>
                    </tr>
                `;
            }

            // Handle QR Customer
            const qrCustomerSection = document.getElementById('qrCustomerSection');
            const qrCustomerImage = document.getElementById('qrCustomerImage');
            if (order.qr_customer_path) {
                qrCustomerImage.innerHTML = `
                    <div class="text-center">
                        <img src="/storage/${order.qr_customer_path}" alt="QR Customer" class="max-w-xs border rounded-lg mx-auto mb-2">
                        <div class="flex flex-col sm:flex-row justify-center space-y-1 sm:space-y-0 sm:space-x-2">
                            <a href="/storage/${order.qr_customer_path}" target="_blank" class="text-amber-600 hover:text-amber-700 underline text-sm">Lihat QR</a>
                            <a href="/storage/${order.qr_customer_path}" download="qr_customer_${order.id}.png" class="text-green-600 hover:text-green-700 underline text-sm">Download QR</a>
                        </div>
                    </div>
                `;
                qrCustomerSection.classList.remove('hidden');
            } else {
                qrCustomerSection.classList.add('hidden');
            }

            // Show modal
            document.getElementById('orderDetailModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error fetching order details:', error);
            document.getElementById('orderItemsBody').innerHTML = `
                <tr>
                    <td colspan="3" class="px-3 py-4 text-center text-sm text-red-500">
                        Gagal memuat data order.
                    </td>
                </tr>
            `;
        });
}

function closeModal() {
    document.getElementById('orderDetailModal').classList.add('hidden');
}

// Close modal when clicking outside or pressing Escape
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('orderDetailModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
});
</script>
@endpush
