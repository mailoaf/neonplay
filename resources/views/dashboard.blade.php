<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        darkBg: '#0b0b0f',
                        cardBg: '#121217',
                        cardHover: '#18181e',
                        neonPurple: '#a855f7',
                        neonCyan: '#00e5ff',
                    }
                }
            }
        }
    </script>
    <style>
        .glow-text-cyan { text-shadow: 0 0 15px rgba(0, 229, 255, 0.6), 0 0 30px rgba(0, 229, 255, 0.4); }
        .glow-text-purple { text-shadow: 0 0 15px rgba(168, 85, 247, 0.6), 0 0 30px rgba(168, 85, 247, 0.4); }
        ::-webkit-scrollbar { display: none; }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        .float-1 { animation: float 3s ease-in-out infinite; }
        .float-2 { animation: float 3s ease-in-out 1s infinite; }
        .float-3 { animation: float 3s ease-in-out 2s infinite; }
        .carousel-track { transition: transform 0.7s cubic-bezier(.4,0,.2,1); }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen w-full relative selection:bg-neonPurple selection:text-white pb-16">

    <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-cyan-600/10 rounded-full blur-[150px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] left-[-5%] w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[120px] pointer-events-none z-0"></div>

    <div class="relative z-10 max-w-[1200px] mx-auto px-6 md:px-10 pt-6">

        <!-- ===== HEADER ===== -->
        <header class="flex justify-between items-center mb-10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-neonCyan rounded-xl flex items-center justify-center shadow-[0_0_20px_rgba(0,229,255,0.3)]">
                    <svg class="w-5 h-5 text-black" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16.5C21 16.88 20.79 17.21 20.47 17.38L12.57 21.82C12.41 21.94 12.21 22 12 22C11.79 22 11.59 21.94 11.43 21.82L3.53 17.38C3.21 17.21 3 16.88 3 16.5V7.5C3 7.12 3.21 6.79 3.53 6.62L11.43 2.18C11.59 2.06 11.79 2 12 2C12.21 2 12.41 2.06 12.57 2.18L20.47 6.62C20.79 6.79 21 7.12 21 7.5V16.5Z"></path></svg>
                </div>
                <span class="text-lg font-black tracking-tighter uppercase italic">NEON <span class="text-neonPurple">PLAY</span></span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-400 hidden md:block">Selamat Datang, <span class="text-neonCyan font-bold">{{ Auth::user()->name }}</span></span>
                <a href="{{ route('notifications') }}" class="relative p-2.5 bg-cardBg border border-gray-700 hover:border-neonPurple rounded-xl transition-all group">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-neonPurple transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    @if($unreadCount > 0)
                    <span class="absolute -top-1.5 -right-1.5 bg-neonPurple text-white text-[9px] font-black w-5 h-5 flex items-center justify-center rounded-full shadow-[0_0_12px_rgba(168,85,247,0.6)] animate-pulse">{{ $unreadCount }}</span>
                    @endif
                </a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="p-2.5 bg-cardBg border border-gray-700 hover:border-red-500/50 rounded-xl transition-all group">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-red-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </header>

        <!-- ===== AUTO CAROUSEL ===== -->
        <div x-data="{
                current: 0,
                total: 4,
                init() { setInterval(() => { this.current = (this.current + 1) % this.total }, 4000) }
            }" class="mb-12 relative overflow-hidden rounded-[32px] border border-white/5 bg-cardBg">
            <div class="carousel-track flex" :style="'transform: translateX(-' + (current * 100) + '%)'">

                {{-- Slide 1: Hero --}}
                <div class="w-full flex-shrink-0 relative p-10 md:p-14 min-h-[280px] flex items-center" style="background: linear-gradient(135deg, #0d0d12 0%, #1a0a2e 100%)">
                    <div class="absolute right-0 top-0 h-full w-1/2 bg-gradient-to-l from-purple-900/30 to-transparent"></div>
                    <div class="relative z-10 w-full md:w-2/3">
                        <div class="flex items-center gap-2 border border-neonPurple/50 bg-neonPurple/10 rounded-full px-4 py-1.5 w-fit mb-5">
                            <svg class="w-3 h-3 text-neonPurple" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"></path></svg>
                            <span class="text-[10px] font-bold tracking-widest text-neonPurple uppercase">NEON PLAY PREMIUM</span>
                        </div>
                        <h2 class="text-4xl md:text-5xl font-black leading-[1.1] tracking-tight mb-3">
                            <span class="text-white glow-text-cyan">NEXT-GEN</span><br>
                            <span class="text-neonPurple glow-text-purple">CONSOLE RENTAL</span>
                        </h2>
                        <p class="text-gray-400 text-sm max-w-[380px] leading-relaxed">Sewa konsol gaming premium tanpa ribet. Dari PS3 sampai PS5, semua tersedia untukmu.</p>
                    </div>
                </div>

                {{-- Slide 2: Delivery --}}
                <div class="w-full flex-shrink-0 relative p-10 md:p-14 min-h-[280px] flex items-center" style="background: linear-gradient(135deg, #0d0d12 0%, #0a1e2e 100%)">
                    <div class="absolute right-0 bottom-0 w-[300px] h-[300px] bg-cyan-500/5 rounded-full blur-[80px]"></div>
                    <div class="relative z-10 w-full md:w-2/3">
                        <div class="w-14 h-14 bg-cyan-500/10 border border-cyan-500/20 rounded-2xl flex items-center justify-center mb-5">
                            <svg class="w-7 h-7 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-black tracking-tight mb-2 uppercase">
                            <span class="text-neonCyan glow-text-cyan">FREE</span> <span class="text-white">DELIVERY</span>
                        </h2>
                        <p class="text-gray-400 text-sm max-w-[400px] leading-relaxed">Pilih Home Delivery untuk pengiriman ke rumah, atau ambil langsung di toko kami tanpa biaya tambahan.</p>
                    </div>
                </div>

                {{-- Slide 3: Guarantee --}}
                <div class="w-full flex-shrink-0 relative p-10 md:p-14 min-h-[280px] flex items-center" style="background: linear-gradient(135deg, #0d0d12 0%, #0a2e15 100%)">
                    <div class="absolute right-0 bottom-0 w-[300px] h-[300px] bg-green-500/5 rounded-full blur-[80px]"></div>
                    <div class="relative z-10 w-full md:w-2/3">
                        <div class="w-14 h-14 bg-green-500/10 border border-green-500/20 rounded-2xl flex items-center justify-center mb-5">
                            <svg class="w-7 h-7 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-black tracking-tight mb-2 uppercase">
                            <span class="text-green-400">FULL</span> <span class="text-white">GUARANTEE</span>
                        </h2>
                        <p class="text-gray-400 text-sm max-w-[400px] leading-relaxed">Garansi penuh selama masa sewa. Jika terjadi kerusakan di luar kesalahan penyewa, kami yang tanggung.</p>
                    </div>
                </div>

                {{-- Slide 4: Support --}}
                <div class="w-full flex-shrink-0 relative p-10 md:p-14 min-h-[280px] flex items-center" style="background: linear-gradient(135deg, #0d0d12 0%, #2e1a0a 100%)">
                    <div class="absolute right-0 bottom-0 w-[300px] h-[300px] bg-amber-500/5 rounded-full blur-[80px]"></div>
                    <div class="relative z-10 w-full md:w-2/3">
                        <div class="w-14 h-14 bg-amber-500/10 border border-amber-500/20 rounded-2xl flex items-center justify-center mb-5">
                            <svg class="w-7 h-7 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-black tracking-tight mb-2 uppercase">
                            <span class="text-amber-400">24/7</span> <span class="text-white">SUPPORT</span>
                        </h2>
                        <p class="text-gray-400 text-sm max-w-[400px] leading-relaxed">Tim support kami siap membantu kapan saja. Hubungi lewat WhatsApp untuk respon cepat dalam hitungan menit.</p>
                    </div>
                </div>
            </div>

            {{-- Dots --}}
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                <template x-for="i in total" :key="i">
                    <button @click="current = i - 1" :class="current === i - 1 ? 'w-8 bg-neonPurple' : 'w-2 bg-white/20 hover:bg-white/40'" class="h-2 rounded-full transition-all duration-300"></button>
                </template>
            </div>
        </div>

        <!-- ===== SECTION TITLE ===== -->
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-sm font-black tracking-[0.2em] text-white uppercase flex items-center gap-3">
                <span class="w-8 h-[2px] bg-neonPurple rounded-full"></span>
                OUR CONSOLES
            </h2>
            <span class="text-[10px] font-bold text-gray-600 tracking-widest uppercase bg-white/5 border border-white/5 px-4 py-1.5 rounded-full">{{ count($products) }} AVAILABLE</span>
        </div>

        <!-- ===== PRODUCT GRID (Centered, Equal Size) ===== -->
        <div class="flex justify-center">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 w-full max-w-[960px]">
                @forelse($products as $product)
                <a href="{{ route('product.detail', $product->id) }}" class="group bg-[#101015] border border-gray-800/80 rounded-[28px] p-4 hover:border-neonPurple/40 hover:bg-cardHover transition-all block hover:shadow-[0_0_40px_rgba(168,85,247,0.06)]">
                    <div class="relative aspect-[4/3] rounded-2xl overflow-hidden mb-5 bg-gray-900">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-800 text-gray-600">
                                <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3 bg-black/70 backdrop-blur-md rounded-lg px-3 py-1.5 text-[9px] font-black text-white uppercase tracking-widest">{{ $product->category }}</div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="absolute bottom-3 right-3 bg-neonPurple p-2.5 rounded-xl opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0 shadow-[0_0_20px_rgba(168,85,247,0.4)]">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                    <div class="px-2 pb-2">
                        <h3 class="font-black text-white text-lg mb-1 leading-tight uppercase italic group-hover:text-neonPurple transition-colors">{{ $product->name }}</h3>
                        <p class="text-[9px] text-gray-500 font-bold tracking-[0.2em] uppercase mb-3">MULAI DARI / HARI</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-black text-neonCyan glow-text-cyan italic">Rp {{ number_format($product->price_per_day, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </a>
                @empty
                <div class="col-span-full py-20 text-center text-gray-600 uppercase tracking-widest font-black italic">
                    No consoles available at the moment.
                </div>
                @endforelse
            </div>
        </div>

        <!-- ===== HOW IT WORKS ===== -->
        <div class="mt-16 mb-12">
            <h2 class="text-sm font-black tracking-[0.2em] text-white uppercase flex items-center gap-3 mb-8">
                <span class="w-8 h-[2px] bg-neonCyan rounded-full"></span>
                HOW IT WORKS
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="bg-cardBg border border-white/5 rounded-[24px] p-6 text-center hover:border-neonPurple/30 transition-all group">
                    <div class="w-12 h-12 bg-neonPurple/10 border border-neonPurple/20 rounded-2xl flex items-center justify-center mx-auto mb-4 float-1">
                        <span class="text-neonPurple font-black text-lg">1</span>
                    </div>
                    <h4 class="text-xs font-black text-white uppercase tracking-wider mb-1">PILIH KONSOL</h4>
                    <p class="text-[10px] text-gray-500 font-bold leading-relaxed">Pilih konsol dan durasi sewa sesuai kebutuhan</p>
                </div>
                <div class="bg-cardBg border border-white/5 rounded-[24px] p-6 text-center hover:border-neonCyan/30 transition-all group">
                    <div class="w-12 h-12 bg-cyan-500/10 border border-cyan-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4 float-2">
                        <span class="text-neonCyan font-black text-lg">2</span>
                    </div>
                    <h4 class="text-xs font-black text-white uppercase tracking-wider mb-1">VERIFIKASI ID</h4>
                    <p class="text-[10px] text-gray-500 font-bold leading-relaxed">Upload KTP sebagai jaminan keamanan</p>
                </div>
                <div class="bg-cardBg border border-white/5 rounded-[24px] p-6 text-center hover:border-green-500/30 transition-all group">
                    <div class="w-12 h-12 bg-green-500/10 border border-green-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4 float-3">
                        <span class="text-green-400 font-black text-lg">3</span>
                    </div>
                    <h4 class="text-xs font-black text-white uppercase tracking-wider mb-1">BAYAR & KONFIRMASI</h4>
                    <p class="text-[10px] text-gray-500 font-bold leading-relaxed">Bayar via QRIS, Bank, atau E-Wallet</p>
                </div>
                <div class="bg-cardBg border border-white/5 rounded-[24px] p-6 text-center hover:border-amber-500/30 transition-all group">
                    <div class="w-12 h-12 bg-amber-500/10 border border-amber-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4 float-1">
                        <span class="text-amber-400 font-black text-lg">4</span>
                    </div>
                    <h4 class="text-xs font-black text-white uppercase tracking-wider mb-1">MAINKAN!</h4>
                    <p class="text-[10px] text-gray-500 font-bold leading-relaxed">Konsol siap diantar atau diambil di toko</p>
                </div>
            </div>
        </div>

        <!-- ===== FOOTER ===== -->
        <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <span class="text-[9px] font-bold text-gray-500 tracking-widest uppercase">SECURE PAYMENT</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-neonPurple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span class="text-[9px] font-bold text-gray-500 tracking-widest uppercase">INSTANT PROCESSING</span>
                </div>
            </div>
            <p class="text-[9px] font-bold text-gray-600 tracking-widest uppercase">&copy; 2026 NEON PLAY &bull; ALL RIGHTS RESERVED</p>
        </div>
    </div>
</body>
</html>