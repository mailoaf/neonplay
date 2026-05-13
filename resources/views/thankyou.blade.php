<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $rental->status === 'confirmed' ? 'Thank You' : 'Order Received' }} - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        darkBg: '#050505',
                        neonPurple: '#a855f7',
                        neonCyan: '#00e5ff',
                    }
                }
            }
        }
    </script>
    <style>
        .glow-cyan { text-shadow: 0 0 30px rgba(0, 229, 255, 0.8), 0 0 60px rgba(0, 229, 255, 0.4); }
        .glow-green { text-shadow: 0 0 30px rgba(34, 197, 94, 0.8), 0 0 60px rgba(34, 197, 94, 0.4); }
        .glow-box-cyan { box-shadow: 0 0 50px rgba(0, 229, 255, 0.3); }
        .glow-box-green { box-shadow: 0 0 50px rgba(34, 197, 94, 0.3); }
        .glow-purple-blur { filter: blur(120px); background: rgba(168, 85, 247, 0.15); }
        .glow-cyan-blur { filter: blur(120px); background: rgba(0, 229, 255, 0.15); }
        .glow-green-blur { filter: blur(120px); background: rgba(34, 197, 94, 0.15); }
        @keyframes confetti1 { 0% { transform: translateY(0) rotate(0); opacity: 1; } 100% { transform: translateY(400px) rotate(720deg); opacity: 0; } }
        @keyframes confetti2 { 0% { transform: translateY(0) rotate(0); opacity: 1; } 100% { transform: translateY(350px) rotate(-540deg); opacity: 0; } }
        .confetti-1 { animation: confetti1 3s ease-in infinite; }
        .confetti-2 { animation: confetti2 2.5s ease-in 0.5s infinite; }
        .confetti-3 { animation: confetti1 3.5s ease-in 1s infinite; }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen flex items-center justify-center relative overflow-hidden">

    @if($rental->status === 'confirmed')
    {{-- ==================== CONFIRMED / PAYMENT SUCCESSFUL ==================== --}}

    <!-- Background Glows (Green theme) -->
    <div class="absolute left-[-10%] top-1/2 -translate-y-1/2 w-[500px] h-[500px] rounded-full glow-green-blur"></div>
    <div class="absolute right-[-10%] top-1/2 -translate-y-1/2 w-[500px] h-[500px] rounded-full glow-green-blur"></div>
    <div class="absolute left-1/2 top-1/4 -translate-x-1/2 w-[300px] h-[300px] rounded-full glow-cyan-blur"></div>

    <!-- Confetti Particles -->
    <div class="absolute top-0 left-[15%] w-3 h-3 bg-green-400 rounded-sm confetti-1"></div>
    <div class="absolute top-0 left-[35%] w-2 h-2 bg-neonCyan rounded-full confetti-2"></div>
    <div class="absolute top-0 left-[55%] w-3 h-3 bg-neonPurple rounded-sm confetti-3"></div>
    <div class="absolute top-0 left-[75%] w-2 h-2 bg-amber-400 rounded-full confetti-1"></div>
    <div class="absolute top-0 left-[85%] w-3 h-3 bg-green-400 rounded-sm confetti-2"></div>
    <div class="absolute top-0 left-[25%] w-2 h-2 bg-pink-400 rounded-full confetti-3"></div>

    <div class="relative z-10 text-center flex flex-col items-center px-6">
        
        <!-- Animated Checkmark -->
        <div class="w-24 h-24 rounded-full bg-green-500/10 border-4 border-green-400 flex items-center justify-center mb-8 glow-box-green">
            <svg class="w-12 h-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <!-- Success Title -->
        <h1 class="text-5xl md:text-6xl font-black italic tracking-tighter mb-3 glow-green uppercase leading-[1.1] text-green-400">
            THANK YOU!
        </h1>
        <p class="text-xl md:text-2xl font-black text-white uppercase tracking-wider mb-2">Payment Confirmed</p>
        <p class="text-[10px] font-bold text-gray-400 tracking-[0.4em] uppercase mb-10">YOUR TRANSACTION HAS BEEN VERIFIED SUCCESSFULLY</p>

        <!-- Order Summary Card -->
        <div class="bg-white/5 border border-white/10 backdrop-blur-xl rounded-[28px] px-10 py-8 mb-10 text-center max-w-[380px] w-full">
            <span class="text-green-400 font-black tracking-[0.2em] text-sm uppercase block mb-4">
                #ORD-{{ str_pad($rental->id, 5, '0', STR_PAD_LEFT) }}
            </span>
            <div class="space-y-3 text-left">
                <div class="flex justify-between text-[10px] font-bold">
                    <span class="text-gray-500 uppercase tracking-wider">Product</span>
                    <span class="text-white uppercase">{{ $rental->product->name }}</span>
                </div>
                <div class="flex justify-between text-[10px] font-bold">
                    <span class="text-gray-500 uppercase tracking-wider">Duration</span>
                    <span class="text-white uppercase">{{ $rental->duration }}</span>
                </div>
                <div class="flex justify-between text-[10px] font-bold">
                    <span class="text-gray-500 uppercase tracking-wider">Payment</span>
                    <span class="text-white uppercase">{{ $rental->payment_method }}</span>
                </div>
                <div class="flex justify-between text-[10px] font-bold border-t border-white/10 pt-3 mt-3">
                    <span class="text-gray-400 uppercase tracking-wider">Total Paid</span>
                    <span class="text-green-400 font-black text-sm italic">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="/dashboard" class="flex items-center justify-center gap-3 bg-green-500 hover:bg-green-400 text-black rounded-2xl px-10 py-4 transition-all min-w-[200px] shadow-[0_0_30px_rgba(34,197,94,0.3)]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="text-xs font-black tracking-[0.2em] uppercase">GO TO DASHBOARD</span>
            </a>
        </div>

        <p class="text-[8px] text-gray-600 font-bold tracking-[0.3em] uppercase mt-10">ENJOY YOUR GAMING EXPERIENCE • NEON PLAY</p>
    </div>

    @else
    {{-- ==================== PENDING / ORDER RECEIVED ==================== --}}

    <!-- Background Glows (Cyan/Purple theme) -->
    <div class="absolute left-[-10%] top-1/2 -translate-y-1/2 w-[500px] h-[500px] rounded-full glow-purple-blur"></div>
    <div class="absolute right-[-10%] top-1/2 -translate-y-1/2 w-[500px] h-[500px] rounded-full glow-purple-blur"></div>
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] rounded-full glow-cyan-blur"></div>

    <div class="relative z-10 text-center flex flex-col items-center px-6">
        
        <!-- Clock/Waiting Icon -->
        <div class="w-20 h-20 rounded-full border-4 border-neonCyan flex items-center justify-center mb-8 glow-box-cyan">
            <svg class="w-10 h-10 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>

        <!-- Text -->
        <h1 class="text-5xl md:text-6xl font-black italic tracking-tighter mb-4 glow-cyan uppercase leading-[1.1]">
            ORDER <br> RECEIVED!
        </h1>
        
        <p class="text-gray-400 font-bold text-[10px] uppercase tracking-[0.4em] mb-8">WAITING FOR ADMIN CONFIRMATION</p>

        <!-- Order ID -->
        <div class="inline-block border-2 border-neonPurple/50 bg-purple-900/10 rounded-2xl px-8 py-5 mb-12 text-center max-w-[300px]">
            <span class="text-neonPurple font-black tracking-[0.2em] text-sm uppercase block mb-2">
                #ORD-{{ str_pad($rental->id, 5, '0', STR_PAD_LEFT) }}
            </span>
            <p class="text-[9px] text-gray-500 font-bold uppercase leading-relaxed tracking-wider">
                Our admin will verify your payment soon. Once confirmed, you can download your receipt from the notifications page.
            </p>
        </div>

        <!-- Button -->
        <div class="flex flex-col md:flex-row gap-4">
            <a href="/dashboard" class="flex items-center justify-center gap-3 bg-white/5 border border-white/10 hover:bg-white/10 rounded-2xl px-10 py-4 transition-all group min-w-[200px]">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-neonCyan transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="text-xs font-black tracking-[0.2em] uppercase">GO TO DASHBOARD</span>
            </a>
        </div>
    </div>
    @endif

</body>
</html>
