@extends("layouts.app")

@section("content")
<div class="min-h-screen flex flex-col items-center justify-center bg-gray-100 pt-28 pb-16 px-4 space-y-8">

    <!-- Toggle Customer QR -->
    <button id="toggleCustomer" class="w-full max-w-md bg-yellow-500 text-white py-2 rounded-lg">
        Scan QR Customer
    </button>
    <div id="customerSection" class="hidden bg-white shadow-lg rounded-2xl p-8 w-full max-w-md border-t-4 border-yellow-500">
        <div id="qr-customer" class="w-full rounded-lg border border-gray-200 overflow-hidden mb-4"></div>
        <input type="file" id="qr-customer-file" accept="image/*" class="mb-4 w-full border border-gray-300 p-2 rounded-lg">
        <p id="customer-result" class="text-center text-green-700 font-semibold"></p>
        <button id="startCustomerBtn" class="mt-2 w-full bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg">Mulai Scan Customer</button>
    </div>

    <!-- Toggle Item QR -->
    <button id="toggleItem" class="w-full max-w-md bg-blue-500 text-white py-2 rounded-lg">
        Scan QR Item Produk
    </button>
    <div id="itemSection" class="hidden bg-white shadow-lg rounded-2xl p-8 w-full max-w-md border-t-4 border-blue-500">
        <div id="qr-item" class="w-full rounded-lg border border-gray-200 overflow-hidden mb-4"></div>
        <input type="file" id="qr-item-file" accept="image/*" class="mb-4 w-full border border-gray-300 p-2 rounded-lg">
        <p id="item-result" class="text-center text-green-700 font-semibold"></p>
        <button id="startItemBtn" class="mt-2 w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg">Mulai Scan Item</button>
    </div>

</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle sections
    const toggleCustomerBtn = document.getElementById('toggleCustomer');
    const toggleItemBtn = document.getElementById('toggleItem');
    const customerSection = document.getElementById('customerSection');
    const itemSection = document.getElementById('itemSection');

    toggleCustomerBtn.addEventListener('click', () => customerSection.classList.toggle('hidden'));
    toggleItemBtn.addEventListener('click', () => itemSection.classList.toggle('hidden'));

    // Customer QR
    const html5QrCustomer = new Html5Qrcode("qr-customer");
    const customerResult = document.getElementById('customer-result');
    const startCustomerBtn = document.getElementById('startCustomerBtn');
    const customerFileInput = document.getElementById('qr-customer-file');

    function goToOrderDetail(url) {
        const match = url.match(/\/orders\/(\d+)/);
        if(match) window.location.href = `/orders/${match[1]}`;
        else alert("QR tidak valid.");
    }

    startCustomerBtn.addEventListener('click', () => {
        Html5Qrcode.getCameras().then(cameras => {
            if(cameras && cameras.length){
                html5QrCustomer.start(
                    cameras[0].id,
                    { fps: 10, qrbox: 250 },
                    qrMessage => {
                        customerResult.textContent = "QR Customer terdeteksi: " + qrMessage;
                        html5QrCustomer.stop();
                        goToOrderDetail(qrMessage);
                    }
                );
            }
        });
    });

    customerFileInput.addEventListener('change', e => {
        const file = e.target.files[0];
        if(!file) return;
        html5QrCustomer.scanFile(file, true)
            .then(qrMessage => {
                customerResult.textContent = "QR Customer dari file: " + qrMessage;
                goToOrderDetail(qrMessage);
            })
            .catch(() => alert("Gagal membaca QR Customer"));
    });

    // Item QR
    const html5QrItem = new Html5Qrcode("qr-item");
    const itemResult = document.getElementById('item-result');
    const startItemBtn = document.getElementById('startItemBtn');
    const itemFileInput = document.getElementById('qr-item-file');

    function goToItemCheck(itemId) {
        window.location.href = `/orders/item-check/${itemId}`;
    }

    startItemBtn.addEventListener('click', () => {
        Html5Qrcode.getCameras().then(cameras => {
            if(cameras && cameras.length){
                html5QrItem.start(
                    cameras[0].id,
                    { fps: 10, qrbox: 250 },
                    qrMessage => {
                        itemResult.textContent = "QR Item terdeteksi: " + qrMessage;
                        html5QrItem.stop();
                        const itemMatch = qrMessage.match(/Item #(\d+)/);
                        if(itemMatch) goToItemCheck(itemMatch[1]);
                        else alert("QR Item tidak valid.");
                    }
                );
            }
        });
    });

    itemFileInput.addEventListener('change', e => {
        const file = e.target.files[0];
        if(!file) return;
        html5QrItem.scanFile(file, true)
            .then(qrMessage => {
                itemResult.textContent = "QR Item dari file: " + qrMessage;
                const itemMatch = qrMessage.match(/Item #(\d+)/);
                if(itemMatch) goToItemCheck(itemMatch[1]);
                else alert("QR Item tidak valid.");
            })
            .catch(() => alert("Gagal membaca QR Item"));
    });
});
</script>
@endsection
