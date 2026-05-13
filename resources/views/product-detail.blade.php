<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Neon Play</title>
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
                        cardBg: '#0d0d11',
                        inputBg: '#15151b',
                        neonPurple: '#8a2be2',
                        neonCyan: '#00e5ff',
                    }
                }
            }
        }
    </script>
    <style>
        .glow-text-cyan { text-shadow: 0 0 15px rgba(0, 229, 255, 0.6), 0 0 30px rgba(0, 229, 255, 0.4); }
        .glow-btn-purple { box-shadow: 0 0 20px rgba(138, 43, 226, 0.5); }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen w-full relative selection:bg-neonPurple selection:text-white p-6 md:p-10">
    <div class="fixed top-[-20%] left-[-10%] w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[150px] pointer-events-none z-0"></div>
    <div class="relative z-10 max-w-[1200px] mx-auto">
        
        <header class="mb-10">
            <a href="/dashboard" class="inline-flex items-center gap-2 bg-[#1a1a24] hover:bg-gray-800 border border-gray-700/50 rounded-full px-5 py-2 text-xs font-semibold text-gray-300 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                BACK TO BROWSE
            </a>
        </header>

        <div class="flex flex-col lg:flex-row gap-12 items-center lg:items-start" 
             x-data="{ 
                 duration: '24h', 
                 prices: { 
                    '12h': {{ $product->price_per_day * 0.6 }}, 
                    '24h': {{ $product->price_per_day }}, 
                    '3d': {{ $product->price_per_day * 2.5 }}, 
                    '1w': {{ $product->price_per_day * 5 }} 
                 },
                 formatRupiah(number) {
                     return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number).replace('Rp', 'Rp ');
                 }
             }">
            
            <!-- Left: Image & Glow -->
            <div class="w-full lg:w-1/2 relative flex justify-center items-center py-10">
                <div class="absolute w-[350px] h-[350px] border border-cyan-500/30 rounded-full"></div>
                <div class="absolute w-[300px] h-[300px] bg-cyan-500/20 rounded-full blur-[80px]"></div>
                <div class="relative z-10 w-full max-w-[400px] rounded-xl overflow-hidden shadow-2xl">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto object-cover border border-cyan-500/20 rounded-xl">
                    @else
                        <img src="https://images.unsplash.com/photo-1606813907291-d86efa9b94db?q=80&w=800" class="w-full h-auto object-cover border border-cyan-500/20 rounded-xl">
                    @endif
                    <div class="absolute top-4 right-4 bg-black/60 backdrop-blur-md border border-cyan-500/30 rounded-full px-3 py-1.5 flex items-center gap-1.5 shadow-[0_0_10px_rgba(0,229,255,0.2)]">
                        <svg class="w-3 h-3 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span class="text-[10px] font-bold text-white tracking-wide">INSURED</span>
                    </div>
                </div>
            </div>

            <!-- Right: Content -->
            <div class="w-full lg:w-1/2 bg-cardBg border border-gray-800 rounded-3xl p-8 lg:p-10 shadow-2xl">
                <div class="border border-purple-500/50 bg-purple-900/20 text-neonPurple text-[9px] font-bold tracking-widest px-3 py-1 rounded-full w-fit mb-6">PREMIUM CONSOLE</div>
                
                <h1 class="text-5xl font-black text-neonCyan glow-text-cyan tracking-wide mb-6 uppercase italic">{{ $product->name }}</h1>
                
                <p class="text-gray-400 text-xs leading-relaxed mb-8 border-b border-gray-800 pb-8">
                    {{ $product->description }}
                </p>

                <!-- Dynamic Sections -->
                <div class="grid grid-cols-2 gap-8 mb-10">
                    <!-- Hardware Specs -->
                    <div>
                        <h3 class="flex items-center gap-2 text-neonPurple text-[10px] font-bold tracking-wider mb-4">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"></path></svg>
                            HARDWARE SPECS
                        </h3>
                        <div class="space-y-4">
                            @if($product->specs)
                                @foreach($product->specs as $key => $val)
                                    <div class="flex items-start gap-3">
                                        <div class="p-1.5 bg-gray-900 rounded border border-gray-800 mt-0.5">
                                            <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-[8px] text-gray-500 font-bold tracking-wider uppercase">{{ $key }}</p>
                                            <p class="text-[11px] text-white">{{ $val }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <!-- Pre-installed Games -->
                    <div>
                        <h3 class="flex items-center gap-2 text-neonPurple text-[10px] font-bold tracking-wider mb-4">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            PRE-INSTALLED GAMES
                        </h3>
                        <ul class="space-y-3">
                            @if($product->games)
                                @foreach($product->games as $game)
                                    <li class="flex items-center gap-2 text-[11px] text-gray-300">
                                        <svg class="w-3.5 h-3.5 text-neonCyan flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ $game }}
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>

                <!-- Select Duration -->
                <div class="mb-6">
                    <h3 class="flex items-center gap-2 text-white text-[10px] font-bold tracking-wider mb-3">
                        <svg class="w-3 h-3 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        SELECT DURATION
                    </h3>
                    <div class="flex flex-wrap gap-3">
                        <button @click="duration = '12h'" :class="duration === '12h' ? 'border-neonCyan text-neonCyan bg-cyan-900/10' : 'border-gray-800 text-gray-400 hover:border-gray-600'" class="px-5 py-2.5 rounded-xl border text-xs font-semibold transition-all">12 HOURS</button>
                        <button @click="duration = '24h'" :class="duration === '24h' ? 'border-neonCyan text-neonCyan bg-cyan-900/10' : 'border-gray-800 text-gray-400 hover:border-gray-600'" class="px-5 py-2.5 rounded-xl border text-xs font-semibold transition-all">24 HOURS</button>
                        <button @click="duration = '3d'" :class="duration === '3d' ? 'border-neonCyan text-neonCyan bg-cyan-900/10' : 'border-gray-800 text-gray-400 hover:border-gray-600'" class="px-5 py-2.5 rounded-xl border text-xs font-semibold transition-all">3 DAYS</button>
                        <button @click="duration = '1w'" :class="duration === '1w' ? 'border-neonCyan text-neonCyan bg-cyan-900/10' : 'border-gray-800 text-gray-400 hover:border-gray-600'" class="px-5 py-2.5 rounded-xl border text-xs font-semibold transition-all">1 WEEK</button>
                    </div>
                </div>

                <!-- Price Breakdown -->
                <div class="bg-[#0b0b0e] border border-gray-800 rounded-2xl p-5 flex justify-between items-center mb-6">
                    <div>
                        <p class="text-[9px] text-gray-500 font-bold tracking-wider mb-1 uppercase">TOTAL ESTIMATION</p>
                        <div class="text-3xl font-black text-neonCyan glow-text-cyan" x-text="formatRupiah(prices[duration])"></div>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] text-gray-500 font-bold tracking-wider mb-1 uppercase">BASE RATE</p>
                        <p class="text-xs text-white font-medium">Rp {{ number_format($product->price_per_day, 0, ',', '.') }} / 24h</p>
                    </div>
                </div>

                <!-- Action Button -->
                <form action="{{ route('rental.initiate') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product" value="{{ $product->id }}">
                    <input type="hidden" name="duration" :value="duration">
                    <input type="hidden" name="price" :value="prices[duration]">
                    <button type="submit" class="w-full bg-[#7000FF] hover:bg-[#5b00e5] text-white font-bold text-sm py-4 rounded-xl transition-all flex justify-center items-center gap-2 glow-btn-purple">
                        INITIATE RENTAL NOW
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"></path></svg>
                    </button>
                </form>

                <p class="text-center text-[8px] text-gray-600 tracking-widest font-semibold uppercase mt-4">Requires valid ID verification upon delivery</p>
            </div>
        </div>
    </div>

</body>
</html>