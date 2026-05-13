<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
        @keyframes slideIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide-in { animation: slideIn 0.5s ease-out forwards; }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen w-full relative selection:bg-neonPurple selection:text-white pb-10">

    <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-cyan-600/10 rounded-full blur-[150px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] left-[-5%] w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[120px] pointer-events-none z-0"></div>

    <div class="relative z-10 max-w-[900px] mx-auto px-6 md:px-10 pt-6">
        
        <!-- Header -->
        <header class="flex justify-between items-center mb-10">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-gray-500 hover:text-white transition-all group">
                <div class="p-2 bg-cardBg border border-gray-700 group-hover:border-neonPurple rounded-xl transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </div>
                <span class="text-xs font-black tracking-widest uppercase">BACK TO DASHBOARD</span>
            </a>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-neonPurple/20 border border-neonPurple/30 rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4 text-neonPurple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <span class="text-sm font-black text-gray-400 uppercase tracking-widest">Notifications</span>
            </div>
        </header>

        <!-- Title Section -->
        <div class="mb-10">
            <h1 class="text-4xl md:text-5xl font-black italic tracking-tight mb-3 uppercase">
                <span class="text-white">MY</span> <span class="text-neonPurple glow-text-purple">ORDERS</span>
            </h1>
            <p class="text-[10px] font-bold text-gray-500 tracking-[0.4em] uppercase">TRACK ALL YOUR RENTAL TRANSACTIONS</p>
        </div>

        <!-- Orders List -->
        <div class="space-y-5">
            @forelse($rentals as $index => $rental)
            <div class="animate-slide-in bg-cardBg border rounded-[28px] p-6 md:p-8 relative overflow-hidden transition-all hover:bg-cardHover group
                {{ $rental->status === 'confirmed' && !$rental->user_notified_at ? 'border-neonPurple/40 shadow-[0_0_30px_rgba(168,85,247,0.1)]' : 'border-white/5' }}"
                style="animation-delay: {{ $index * 0.08 }}s">
                
                {{-- NEW badge for freshly confirmed --}}
                @if($rental->status === 'confirmed' && !$rental->user_notified_at)
                <div class="absolute top-0 right-0">
                    <div class="bg-neonPurple text-white text-[8px] font-black tracking-widest px-4 py-1.5 rounded-bl-2xl rounded-tr-[28px] shadow-[0_0_20px_rgba(168,85,247,0.4)]">
                        NEW
                    </div>
                </div>
                @endif

                <div class="flex flex-col md:flex-row md:items-center gap-6">
                    <!-- Left: Order info -->
                    <div class="flex-grow space-y-4">
                        <div class="flex items-center gap-4">
                            <span class="text-[9px] font-black text-neonPurple tracking-widest uppercase bg-neonPurple/10 border border-neonPurple/20 px-3 py-1 rounded-lg">#ORD-{{ str_pad($rental->id, 4, '0', STR_PAD_LEFT) }}</span>
                            
                            @if($rental->status === 'confirmed')
                                <div class="flex items-center gap-1.5 bg-cyan-500/10 text-neonCyan px-3 py-1 rounded-lg border border-cyan-500/20">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[8px] font-black uppercase tracking-widest">CONFIRMED</span>
                                </div>
                            @elseif($rental->status === 'pending')
                                <div class="flex items-center gap-1.5 bg-orange-500/10 text-orange-400 px-3 py-1 rounded-lg border border-orange-500/20">
                                    <svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-[8px] font-black uppercase tracking-widest">PENDING</span>
                                </div>
                            @elseif($rental->status === 'returning')
                                <div class="flex items-center gap-1.5 bg-purple-500/10 text-neonPurple px-3 py-1 rounded-lg border border-neonPurple/20">
                                    <svg class="w-3 h-3 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3"></path></svg>
                                    <span class="text-[8px] font-black uppercase tracking-widest">RETURNING</span>
                                </div>
                            @elseif($rental->status === 'completed')
                                <div class="flex items-center gap-1.5 bg-green-500/10 text-green-400 px-3 py-1 rounded-lg border border-green-500/20">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[8px] font-black uppercase tracking-widest">COMPLETED</span>
                                </div>
                            @else
                                <div class="flex items-center gap-1.5 bg-red-500/10 text-red-400 px-3 py-1 rounded-lg border border-red-500/20">
                                    <span class="text-[8px] font-black uppercase tracking-widest">{{ strtoupper($rental->status) }}</span>
                                </div>
                            @endif
                        </div>

                        <h3 class="text-lg font-black text-white italic uppercase">{{ $rental->product->name }}</h3>

                        <div class="flex flex-wrap gap-x-8 gap-y-2">
                            <div>
                                <span class="text-[9px] font-black text-gray-600 tracking-widest uppercase block">DURATION</span>
                                <span class="text-xs font-bold text-gray-300 uppercase">{{ $rental->duration }}</span>
                            </div>
                            <div>
                                <span class="text-[9px] font-black text-gray-600 tracking-widest uppercase block">PAYMENT</span>
                                <span class="text-xs font-bold text-gray-300 uppercase">{{ $rental->payment_method ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[9px] font-black text-gray-600 tracking-widest uppercase block">DATE</span>
                                <span class="text-xs font-bold text-gray-300">{{ $rental->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div>
                                <span class="text-[9px] font-black text-gray-600 tracking-widest uppercase block">TOTAL</span>
                                <span class="text-xs font-black text-neonCyan italic">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Action -->
                    <div class="flex-shrink-0 w-full md:w-auto">
                        @if($rental->status === 'confirmed')
                        <div class="flex flex-col gap-3">
                            <a href="{{ route('order.receipt', $rental->id) }}" class="flex items-center justify-center gap-2 bg-neonCyan text-black w-full md:w-auto px-8 py-3.5 rounded-xl font-black text-[10px] tracking-widest uppercase hover:bg-white transition-all shadow-[0_0_20px_rgba(0,229,255,0.25)]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                PRINT RECEIPT
                            </a>
                            <form action="{{ route('order.return', $rental->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="flex items-center justify-center gap-2 bg-neonPurple/10 border border-neonPurple/30 text-neonPurple w-full md:w-auto px-8 py-3.5 rounded-xl font-black text-[10px] tracking-widest uppercase hover:bg-neonPurple hover:text-white transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3"></path></svg>
                                    RETURN CONSOLE
                                </button>
                            </form>
                        </div>
                        @elseif($rental->status === 'returning')
                        <div class="flex items-center justify-center gap-2 bg-white/5 border border-white/10 text-gray-500 w-full md:w-auto px-8 py-3.5 rounded-xl font-black text-[10px] tracking-widest uppercase cursor-default">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            RETURNING...
                        </div>
                        @elseif($rental->status === 'pending')
                        <div class="flex items-center justify-center gap-2 bg-white/5 border border-white/10 text-gray-500 w-full md:w-auto px-8 py-3.5 rounded-xl font-black text-[10px] tracking-widest uppercase cursor-default">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            AWAITING ADMIN
                        </div>
                        @elseif($rental->status === 'completed')
                        <div class="flex items-center justify-center gap-2 bg-green-500/10 border border-green-500/20 text-green-400 w-full md:w-auto px-8 py-3.5 rounded-xl font-black text-[10px] tracking-widest uppercase cursor-default">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            DONE
                        </div>
                        @else
                        <div class="flex items-center justify-center gap-2 bg-red-500/10 border border-red-500/20 text-red-400 w-full md:w-auto px-8 py-3.5 rounded-xl font-black text-[10px] tracking-widest uppercase cursor-default">
                            CANCELLED
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <!-- Empty State -->
            <div class="text-center py-32">
                <div class="w-20 h-20 bg-white/5 border border-white/10 rounded-full flex items-center justify-center mx-auto mb-8">
                    <svg class="w-10 h-10 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <h3 class="text-xl font-black italic text-gray-600 uppercase tracking-wider mb-3">NO ORDERS YET</h3>
                <p class="text-[10px] font-bold text-gray-700 tracking-[0.3em] uppercase mb-8">START RENTING TO SEE YOUR ORDERS HERE</p>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-neonPurple/10 border border-neonPurple/20 text-neonPurple px-8 py-3 rounded-xl text-[10px] font-black tracking-widest uppercase hover:bg-neonPurple hover:text-white transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    BROWSE CONSOLES
                </a>
            </div>
            @endforelse
        </div>
    </div>

</body>
</html>
