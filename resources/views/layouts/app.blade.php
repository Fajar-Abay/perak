<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $profile->nama }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Cara 3: Simple dengan default -->
    <link rel="shortcut icon" href="{{ $profile->logo ? asset('storage/logo/' . $profile->logo) : asset('images/logo.png') }}" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  @stack("styles")

  <style>
        body { font-family: 'Poppins', sans-serif; }
    .gold { color: #D4AF37; }
    .bg-silver { background-color: #f8f8f8; }
    .bg-dark { background-color: #1F1F1F; }
  </style>

</head>

<body class="bg-silver text-gray-800 font-[Poppins]">

    <!-- HEADER -->
    <header class="fixed w-full bg-white shadow-md z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-5 py-3">
            <!-- Logo & Nama Perusahaan -->
            <div class="flex items-center space-x-3">
                @if($profile->logo)
                    <img src="{{ asset('storage/logo/' . $profile->logo) }}"
                        alt="{{ $profile->nama }}"
                        class="w-10 rounded-full h-10 object-contain">
                @else
                    <!-- Default Logo Placeholder -->
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                @endif
                <h1 class="text-xl font-bold text-yellow-600">{{ $profile->nama ?? 'PT Mentari Perak Indonesia' }}</h1>
            </div>

            <!-- Desktop Menu -->
            <nav class="space-x-6 hidden md:flex items-center">
                <a href="{{ route('home') }}#home" class="hover:text-yellow-600 transition-colors duration-200">Home</a>
                <a href="{{ route('home') }}#about" class="hover:text-yellow-600 transition-colors duration-200">About</a>
                <a href="{{ route('home') }}#grafik-harga" class="hover:text-yellow-600 transition-colors duration-200">Grafik</a>
                <a href="{{ route('home') }}#update-harga" class="hover:text-yellow-600 transition-colors duration-200">Update Harga</a>
                <a href="{{ url('products') }}" class="hover:text-yellow-600 transition-colors duration-200">Product</a>
                <a href="{{ url('check-order') }}" class="hover:text-yellow-600 transition-colors duration-200">Cek Keaslian</a>
                <a href="{{ route('home') }}#contact" class="hover:text-yellow-600 transition-colors duration-200">Kontak</a>

                <!-- Contact Info (Desktop) -->
                <div class="flex items-center space-x-4 ml-4 pl-4 border-l border-gray-300">
                    @if($profile->no_hp)
                        <a href="https://wa.me/{{ $profile->no_hp }}"
                        class="flex items-center space-x-1 text-green-600 hover:text-green-700 transition-colors duration-200"
                        target="_blank">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.262-6.209-3.55-8.496"/>
                            </svg>
                            <span class="text-sm hidden lg:inline">WhatsApp</span>
                        </a>
                    @endif
                    @if($profile->email)
                        <a href="mailto:{{ $profile->email }}"
                        class="flex items-center space-x-1 text-blue-600 hover:text-blue-700 transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-sm hidden lg:inline">Email</span>
                        </a>
                    @endif
                </div>
            </nav>

            <!-- Hamburger -->
            <div class="md:hidden hamburger cursor-pointer w-8 h-6 relative flex flex-col justify-between items-center group">
                <span class="bar w-8 h-[3px] bg-gray-800 rounded transition-all duration-300"></span>
                <span class="bar w-8 h-[3px] bg-gray-800 rounded transition-all duration-300"></span>
                <span class="bar w-8 h-[3px] bg-gray-800 rounded transition-all duration-300"></span>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div>
            <nav class="nav-menu gap-2 pb-2 px-5 bg-white shadow-md md:hidden flex flex-col transition-all duration-500 ease-in-out overflow-hidden max-h-0 opacity-0">
                <a href="{{ route('home') }}#home" class="hover:text-yellow-600 py-2 transition-colors duration-200">Home</a>
                <a href="{{ route('home') }}#about" class="hover:text-yellow-600 py-2 transition-colors duration-200">About</a>
                <a href="{{ route('home') }}#grafik-harga" class="hover:text-yellow-600 py-2 transition-colors duration-200">Grafik</a>
                <a href="{{ route('home') }}#update-harga" class="hover:text-yellow-600 py-2 transition-colors duration-200">Update Harga</a>
                <a href="{{ url('products') }}" class="hover:text-yellow-600 py-2 transition-colors duration-200">Product</a>
                <a href="{{ url('check-order') }}" class="hover:text-yellow-600 py-2 transition-colors duration-200">Cek Keaslian</a>
                <a href="{{ route('home') }}#contact" class="hover:text-yellow-600 py-2 transition-colors duration-200">Kontak</a>

                <!-- Contact Info Mobile -->
                <div class="pt-2 mt-2 border-t border-gray-200 space-y-2">
                    @if($profile->no_hp)
                        <a href="https://wa.me/{{ $profile->no_hp }}"
                        class="flex items-center space-x-2 text-green-600 hover:text-green-700 py-1 transition-colors duration-200"
                        target="_blank">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.262-6.209-3.55-8.496"/>
                            </svg>
                            <span>WhatsApp: {{ $profile->no_hp }}</span>
                        </a>
                    @endif
                    @if($profile->email)
                        <a href="mailto:{{ $profile->email }}"
                        class="flex items-center space-x-2 text-blue-600 hover:text-blue-700 py-1 transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span>Email: {{ $profile->email }}</span>
                        </a>
                    @endif
                    @if($profile->alamat)
                        <div class="flex items-start space-x-2 text-gray-600 py-1">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-sm">{{ Str::limit($profile->alamat, 50) }}</span>
                        </div>
                    @endif
                </div>
            </nav>
        </div>
    </header>



  <!-- MAIN CONTENT -->
  <main>
    @yield("content")
  </main>

  <!-- FOOTER -->
  <footer class="bg-[#1b120f] text-gray-200 py-12 px-8 md:px-16 border-t border-[#3a2a20] mt-16">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 items-start">

      <!-- ALAMAT -->
      <div>
        <h4 class="text-yellow-500 font-semibold text-lg mb-3 uppercase tracking-wide">Alamat</h4>
        <p class="text-sm leading-relaxed text-gray-300">
          {{ $profile->alamat }}
        </p>

        <h4 class="text-yellow-500 font-semibold text-lg mt-5 mb-1 uppercase tracking-wide">E-Mail</h4>
        <p class="text-sm text-gray-300">info@mentariperak.co.id</p>
      </div>

      <!-- LOGO / COPYRIGHT -->
      <div class="flex flex-col items-center text-center">
        <div class="mb-4">
          <div class="text-2xl font-bold text-yellow-500 tracking-wide"> {{ $profile->nama }} </div>
        </div>
        <p class="text-xs text-gray-400">
          All rights reserved © <span class="text-yellow-500 font-medium">{{ $profile->nama }}</span> | 2025
        </p>
      </div>

      <!-- SOSIAL MEDIA -->
      <div class="md:text-right">
        <h4 class="text-yellow-500 font-semibold text-lg mb-3 uppercase tracking-wide">Keep In Touch</h4>
        <div class="flex md:justify-end justify-start space-x-3">
          <a href="#" class="bg-[#2b1f19] text-yellow-500 rounded-full p-2 hover:bg-yellow-500 hover:text-[#1b120f] transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M10 15.5v-7l6 3.5-6 3.5z"/></svg>
          </a>
          <a href="#" class="bg-[#2b1f19] text-yellow-500 rounded-full p-2 hover:bg-yellow-500 hover:text-[#1b120f] transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2A5.75 5.75 0 0 0 2 7.75v8.5A5.75 5.75 0 0 0 7.75 22h8.5A5.75 5.75 0 0 0 22 16.25v-8.5A5.75 5.75 0 0 0 16.25 2h-8.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm6.5.25a1.25 1.25 0 1 1-2.5 0 1.25 1.25 0 0 1 2.5 0zM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/></svg>
          </a>
          <a href="#" class="bg-[#2b1f19] text-yellow-500 rounded-full p-2 hover:bg-yellow-500 hover:text-[#1b120f] transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.478 2 12c0 4.99 3.657 9.129 8.438 9.878v-6.992H8.898v-2.886h1.54V9.845c0-1.522.906-2.365 2.293-2.365.665 0 1.36.12 1.36.12v1.493h-.766c-.757 0-.994.47-.994.95v1.142h1.692l-.27 2.886h-1.422v6.992C18.343 21.13 22 16.991 22 12c0-5.522-4.478-10-10-10z"/></svg>
          </a>
          <a href="#" class="bg-[#2b1f19] text-yellow-500 rounded-full p-2 hover:bg-yellow-500 hover:text-[#1b120f] transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M21.944 7.653c-.794.352-1.646.588-2.543.695a4.481 4.481 0 0 0 1.964-2.474 8.987 8.987 0 0 1-2.846 1.088 4.477 4.477 0 0 0-7.63 4.083A12.717 12.717 0 0 1 3.149 6.17a4.475 4.475 0 0 0 1.385 5.972 4.48 4.48 0 0 1-2.027-.56v.057a4.477 4.477 0 0 0 3.59 4.39 4.507 4.507 0 0 1-2.021.077 4.48 4.48 0 0 0 4.183 3.112A8.977 8.977 0 0 1 2 19.54a12.657 12.657 0 0 0 6.86 2.011c8.233 0 12.74-6.823 12.74-12.743 0-.195-.004-.389-.013-.582A9.074 9.074 0 0 0 22 7.1a8.936 8.936 0 0 1-2.056.553z"/></svg>
          </a>
        </div>
      </div>
    </div>
  </footer>

  <!-- SCRIPT -->
  <script>
    const hamburger = document.querySelector(".hamburger");
    const navMenu = document.querySelector(".nav-menu");
    const bars = document.querySelectorAll(".bar");

    hamburger.addEventListener("click", () => {
      // Animasi menu
      navMenu.classList.toggle("max-h-0");
      navMenu.classList.toggle("opacity-0");
      navMenu.classList.toggle("max-h-[500px]");
      navMenu.classList.toggle("opacity-100");

      // Ubah hamburger jadi silang
      bars[0].classList.toggle("rotate-45");
      bars[0].classList.toggle("translate-y-[10px]");
      bars[1].classList.toggle("opacity-0");
      bars[2].classList.toggle("-rotate-45");
      bars[2].classList.toggle("-translate-y-[10px]");
    });
  </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  @stack("scripts")
</body>
</html>
