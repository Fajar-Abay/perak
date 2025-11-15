@extends("layouts.app")

@push("styles")
<style>

    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

    /* Tab Styles */
    .tab-btn { transition: all 0.3s ease; }
    .active-tab { background-color: #dc2626; color: white; }
</style>
@endpush

@section("content")
<!-- HERO SLIDER -->
<section id="home" class="relative h-screen overflow-hidden bg-dark text-white">
    <!-- Slider Wrapper -->
    <div id="heroSlider" class="relative w-full h-full">
        <!-- Slide 1 -->
        <div class="slide absolute inset-0 flex flex-col justify-center items-center text-center bg-[url('https://images.unsplash.com/photo-1605559424843-9a0f21d06c17?auto=format&fit=crop&w=1600&q=80')] bg-cover bg-center opacity-100 transition-opacity duration-1000">
            <div class="bg-black/60 absolute inset-0"></div>
            <div class="relative z-10 px-4">
                <h2 class="text-4xl md:text-5xl font-semibold mb-4">Investasi Aman, Nilai Mewah</h2>
                <p class="text-lg mb-6 max-w-2xl mx-auto">PT Mentari Perak Indonesia bergerak di bidang jual beli perak murni dengan sistem kemitraan agen terpercaya.</p>
                <a href="#products" class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 transition">Lihat Produk</a>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="slide absolute inset-0 flex flex-col justify-center items-center text-center bg-[url('https://images.unsplash.com/photo-1605792657660-596af9009a3d?auto=format&fit=crop&w=1600&q=80')] bg-cover bg-center opacity-0 transition-opacity duration-1000">
            <div class="bg-black/60 absolute inset-0"></div>
            <div class="relative z-10 px-4">
                <h2 class="text-4xl md:text-5xl font-semibold mb-4">Kemurnian 99.9% Fine Silver</h2>
                <p class="text-lg mb-6 max-w-2xl mx-auto">Setiap produk Mentari Silver dijamin keasliannya, dengan sertifikat resmi dan standar internasional.</p>
                <a href="#grafik-harga" class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 transition">Lihat Grafik</a>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="slide absolute inset-0 flex flex-col justify-center items-center text-center bg-[url('https://images.unsplash.com/photo-1606904825840-0e3b47b02a94?auto=format&fit=crop&w=1600&q=80')] bg-cover bg-center opacity-0 transition-opacity duration-1000">
            <div class="bg-black/60 absolute inset-0"></div>
            <div class="relative z-10 px-4">
                <h2 class="text-4xl md:text-5xl font-semibold mb-4">Bangun Aset, Raih Masa Depan</h2>
                <p class="text-lg mb-6 max-w-2xl mx-auto">Gabung bersama kami dan nikmati keuntungan investasi perak yang stabil dan menguntungkan.</p>
                <a href="#products" class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 transition">Gabung Sekarang</a>
            </div>
        </div>
    </div>

    <!-- Navigation Dots -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex space-x-3 z-20">
        <button class="dot w-3 h-3 rounded-full bg-gray-400 hover:bg-yellow-400 transition" data-index="0"></button>
        <button class="dot w-3 h-3 rounded-full bg-gray-400 hover:bg-yellow-400 transition" data-index="1"></button>
        <button class="dot w-3 h-3 rounded-full bg-gray-400 hover:bg-yellow-400 transition" data-index="2"></button>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-16 px-6 md:px-12 bg-white">
    <div class="max-w-5xl mx-auto text-center">
        <h3 class="text-3xl font-semibold mb-6">Tentang Kami</h3>
        <p class="text-gray-600 leading-relaxed mb-4">
            {{ $profile->tentang_kami }}
        </p>
    </div>
</section>

<!-- GRAFIK HARGA -->
<section id="grafik-harga" class="py-16 bg-white px-6 md:px-12">
    <div class="max-w-6xl mx-auto text-center">
        <h3 class="text-3xl font-semibold mb-10">Grafik Harga Perak (Bulanan)</h3>
        @foreach($kategoris as $kategori)
            @if(isset($chartData[$kategori->id]) && count($chartData[$kategori->id]['labels']) > 0)
            <div class="bg-gray-900 text-white rounded-2xl p-6 shadow-lg mb-10">
                <h4 class="text-2xl font-semibold mb-4 text-yellow-400">
                    Harga {{ $chartData[$kategori->id]['kategori'] }} ({{ $chartData[$kategori->id]['gram'] }} gram)
                </h4>
                <div class="relative h-64 md:h-80">
                    <canvas id="chart{{ $kategori->id }}"></canvas>
                </div>
                <p class="text-sm text-gray-300 mt-2">
                    Menampilkan {{ count($chartData[$kategori->id]['labels']) }} bulan data untuk {{ $chartData[$kategori->id]['gram'] }} gram
                </p>
            </div>
            @else
            <div class="bg-gray-100 rounded-2xl p-6 shadow-lg mb-10">
                <h4 class="text-2xl font-semibold mb-4 text-gray-600">Harga {{ $kategori->nama_kategori }}</h4>
                <div class="relative h-64 md:h-80 flex items-center justify-center">
                    <div class="text-center">
                        <p class="text-gray-500 text-lg mb-2">Data grafik bulanan belum tersedia</p>
                        <p class="text-gray-400 text-sm">
                            @php
                                $hasHarga = \App\Models\Harga::where('kategori_id', $kategori->id)->exists();
                                $hasRiwayat = \App\Models\Riwayat::whereHas('harga', function($q) use ($kategori) {
                                    $q->where('kategori_id', $kategori->id);
                                })->exists();
                            @endphp

                            @if(!$hasHarga)
                            • Belum ada data harga untuk kategori ini
                            @elseif(!$hasRiwayat)
                            • Belum ada riwayat harga
                            @else
                            • Data bulanan tidak ditemukan
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>
</section>

<!-- DAILY UPDATE (TAB STYLE) -->
<section id="update-harga" class="py-16 px-6 md:px-12 bg-silver">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-10">
            <h3 class="text-3xl font-bold text-red-700 tracking-wide">DAILY UPDATE HARGA PERAK</h3>
            <p class="text-gray-700 font-medium mt-2">{{ now()->translatedFormat('l, d M Y') }}</p>
        </div>

        <!-- TAB BUTTONS -->
        <div class="flex justify-center mb-6 overflow-x-auto">
            @foreach($kategoris as $index => $kategori)
            <button
                id="tab{{ $kategori->id }}"
                class="tab-btn px-6 py-2 font-semibold border border-red-700 text-red-700 {{ $index === 0 ? 'rounded-l-lg active-tab bg-red-700 text-white' : '' }} {{ $index === count($kategoris) - 1 ? 'rounded-r-lg' : 'border-r-0' }} hover:bg-red-700 hover:text-white transition whitespace-nowrap"
                data-kategori="{{ $kategori->id }}"
            >
                {{ $kategori->nama_kategori }}
            </button>
            @endforeach
        </div>

        <!-- TAB CONTENT -->
        @foreach($kategoris as $kategori)
        <div
            id="content{{ $kategori->id }}"
            class="tab-content bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200 {{ $loop->first ? '' : 'hidden' }}"
        >
            <div class="bg-gradient-to-r from-red-800 to-red-700 text-white text-center py-3 font-semibold text-lg uppercase tracking-wide">
                {{ $kategori->nama_kategori }}
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-center border-collapse border border-gray-300">
                    <thead class="bg-gray-100 text-gray-800 uppercase text-sm font-semibold border-b border-gray-300">
                        <tr>
                            <th class="py-3 px-4 border border-gray-300">Gramasi</th>
                            <th class="py-3 px-4 border border-gray-300">Konsumen (Jual)</th>
                            <th class="py-3 px-4 border border-gray-300">Buyback (Beli)</th>
                            <th class="py-3 px-4 border border-gray-300">Update Terakhir</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm">
                        @if(isset($dailyUpdates[$kategori->id]['hargas']) && count($dailyUpdates[$kategori->id]['hargas']) > 0)
                            @foreach($dailyUpdates[$kategori->id]['hargas'] as $harga)
                            <tr class="hover:bg-gray-50 transition {{ $loop->even ? 'bg-gray-50' : '' }}">
                                <td class="py-3 border border-gray-300 font-medium">{{ $harga['gram'] }} gr</td>
                                <td class="border border-gray-300 font-semibold text-green-600">Rp {{ number_format($harga['harga_jual'], 0, ',', '.') }}</td>
                                <td class="border border-gray-300 font-semibold text-blue-600">Rp {{ number_format($harga['harga_beli'], 0, ',', '.') }}</td>
                                <td class="border border-gray-300 text-gray-500 text-xs">{{ $harga['tanggal_update'] }}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="py-4 text-gray-500">Data harga belum tersedia</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach

        <p class="text-sm text-gray-600 mt-10 italic text-center">
            *Harga dapat berubah sesuai fluktuasi pasar logam mulia
        </p>
    </div>
</section>

<!-- PRODUCTS -->
<section id="products" class="py-16 bg-silver px-6 md:px-12">
    <div class="max-w-7xl mx-auto text-center">
        <h3 class="text-3xl font-semibold mb-10">Produk Kami</h3>

        @foreach($kategoris as $kategori)
            @if(isset($productsByCategory[$kategori->id]) && $productsByCategory[$kategori->id]->count() > 0)
            <div class="mb-12">
                <div class="flex justify-between items-center mb-6">
                    <h4 class="text-2xl font-semibold text-gray-800">{{ $kategori->nama_kategori }}</h4>
                    <a href="{{ route('order.index', ['kategori' => $kategori->id]) }}"
                       class="flex items-center gap-2 text-red-600 hover:text-red-700 font-semibold transition">
                        Lihat Selengkapnya
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <div class="flex md:grid md:grid-cols-5 md:gap-6 overflow-x-auto md:overflow-visible space-x-6 md:space-x-0 pb-4 snap-x snap-mandatory scrollbar-hide">
                    @foreach($productsByCategory[$kategori->id] as $product)
                    <div class="w-64 md:w-auto bg-white shadow-lg rounded-xl p-4 snap-start flex-shrink-0 flex flex-col justify-between">
                        <img
                            src="{{ $product->gambar ? asset('storage/' . $product->gambar) : 'https://via.placeholder.com/200x200/FFD700/FFFFFF?text=' . $product->nama }}"
                            class="rounded-md mb-4 w-full h-56 object-contain"
                            alt="{{ $product->nama }}"
                        >
                        <h4 class="font-semibold text-lg">{{ $product->nama }}</h4>
                        <p class="text-gray-500 mt-1 mb-3">Kemurnian 99.9%</p>
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('order.index') }}" class="bg-yellow-500 text-white py-2 rounded-lg hover:bg-yellow-600 transition">
                                Beli Sekarang
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach

        <!-- Tombol Lihat Semua Produk -->
        <div class="mt-8">
            <a href="{{ route('order.index') }}"
               class="inline-flex items-center gap-2 bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-semibold">
                Lihat Semua Produk
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <p class="mt-4 text-sm text-gray-500 italic md:hidden">Geser ke samping untuk melihat produk lainnya →</p>
    </div>
</section>

<!-- INFO KONTAK -->
<section id="contact" class="py-16 bg-white px-6 md:px-12">
    <div class="max-w-4xl mx-auto text-center">
        <h3 class="text-3xl font-semibold mb-6">Hubungi Kami</h3>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-gray-50 p-6 rounded-lg">
                <h4 class="text-xl font-semibold mb-4">Informasi Kontak</h4>
                <p class="text-gray-600 mb-2">📞 {{ $profile->no_hp }}</p>
                <p class="text-gray-600 mb-2">📧 {{ $profile->email }}</p>
                <p class="text-gray-600">📍 {{ $profile->alamat }}</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-lg">
                <h4 class="text-xl font-semibold mb-4">Jam Operasional</h4>
                <p class="text-gray-600 mb-2">Senin - Jumat: 08:00 - 17:00</p>
                <p class="text-gray-600 mb-2">Sabtu: 08:00 - 15:00</p>
                <p class="text-gray-600">Minggu: Tutup</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push("scripts")
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data chart dari controller
    const chartData = @json($chartData);

    // Inisialisasi semua chart
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize charts hanya jika ada data
        if (Object.keys(chartData).length === 0) {
            return;
        }

        for (const [kategoriId, data] of Object.entries(chartData)) {
            const canvas = document.getElementById('chart' + kategoriId);

            const ctx = canvas.getContext('2d');

            // Validasi data sebelum membuat chart
            if (!data || !data.labels || !data.harga_beli || !data.harga_jual ||
                data.labels.length === 0 || data.harga_beli.length === 0) {
                continue;
            }

            try {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                label: 'Harga Beli (Rp)',
                                data: data.harga_beli,
                                borderColor: '#ef4444',
                                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                borderWidth: 3,
                                pointBackgroundColor: '#ef4444',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                fill: true,
                                tension: 0.4
                            },
                            {
                                label: 'Harga Jual (Rp)',
                                data: data.harga_jual,
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                borderWidth: 3,
                                pointBackgroundColor: '#10b981',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                fill: true,
                                tension: 0.4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.1)'
                                },
                                ticks: {
                                    color: '#fff',
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString();
                                    }
                                }
                            },
                            x: {
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.1)'
                                },
                                ticks: {
                                    color: '#fff'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#fff',
                                    font: {
                                        size: 12
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                borderColor: '#D4AF37',
                                borderWidth: 1,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        label += 'Rp ' + context.raw.toLocaleString();
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            } catch (error) {
            }
        }

        // Tab functionality
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const kategoriId = this.getAttribute('data-kategori');

                // Remove active class from all buttons
                tabButtons.forEach(btn => {
                    btn.classList.remove('active-tab', 'bg-red-700', 'text-white');
                    btn.classList.add('text-red-700');
                });

                // Add active class to clicked button
                this.classList.add('active-tab', 'bg-red-700', 'text-white');
                this.classList.remove('text-red-700');

                // Hide all tab contents
                tabContents.forEach(content => {
                    content.classList.add('hidden');
                });

                // Show selected tab content
                document.getElementById('content' + kategoriId).classList.remove('hidden');
            });
        });
    });

    // SLIDER SCRIPT (tetap sama)
    const slides = document.querySelectorAll("#heroSlider .slide");
    const dots = document.querySelectorAll(".dot");
    let current = 0;

    function showSlide(index) {
        slides.forEach((s, i) => {
            s.style.opacity = i === index ? "1" : "0";
        });
        dots.forEach((d, i) => {
            d.classList.toggle("bg-yellow-500", i === index);
            d.classList.toggle("bg-gray-400", i !== index);
        });
        current = index;
    }

    function nextSlide() {
        const next = (current + 1) % slides.length;
        showSlide(next);
    }

    dots.forEach(dot => {
        dot.addEventListener("click", e => {
            showSlide(parseInt(e.target.dataset.index));
        });
    });

    // Auto slide every 5 seconds
    setInterval(nextSlide, 5000);

    // Initialize
    showSlide(0);
</script>
@endpush
