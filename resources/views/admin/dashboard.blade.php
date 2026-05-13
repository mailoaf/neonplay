<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        darkBg: '#050505',
                        sidebarBg: '#0a0a0e',
                        cardBg: '#0e0e12',
                        neonPurple: '#a855f7',
                        neonCyan: '#00e5ff',
                    }
                }
            }
        }
    </script>
    <style>
        .glow-cyan { text-shadow: 0 0 20px rgba(0, 229, 255, 0.6); }
        .glow-purple { text-shadow: 0 0 20px rgba(168, 85, 247, 0.6); }
        .active-link { 
            background: linear-gradient(90deg, rgba(168, 85, 247, 0.15) 0%, transparent 100%); 
            border-left: 4px solid #a855f7; 
            box-shadow: -15px 0 30px -15px #a855f7;
        }
        .gaming-card {
            background: rgba(14, 14, 18, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .gaming-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transition: 0.5s;
        }
        .gaming-card:hover::before {
            left: 100%;
        }
        .gaming-card:hover {
            border-color: rgba(0, 229, 255, 0.3);
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7), 0 0 20px -5px rgba(0, 229, 255, 0.2);
        }
        .bg-grid {
            background-image: radial-gradient(rgba(168, 85, 247, 0.15) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        @keyframes orbit {
            from { transform: rotate(0deg) translateX(100px) rotate(0deg); }
            to { transform: rotate(360deg) translateX(100px) rotate(-360deg); }
        }
        .orb {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.15;
        }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen flex overflow-hidden bg-grid relative">
    
    <!-- Decorative Elements -->
    <div class="orb bg-neonPurple top-[-150px] left-[-150px] opacity-20 animate-pulse"></div>
    <div class="orb bg-neonCyan bottom-[-150px] right-[-150px] opacity-10"></div>

    <x-admin-sidebar />

    <!-- Main Content -->
    <main class="flex-grow p-10 lg:p-16 overflow-y-auto z-10 relative">
        
        <!-- Header -->
        <header class="mb-16 relative">
            <div class="absolute -left-10 top-1/2 -translate-y-1/2 w-1 h-12 bg-neonCyan shadow-[0_0_15px_#00e5ff]"></div>
            <h1 class="text-5xl font-black tracking-tighter mb-2 uppercase glow-cyan italic">DASHBOARD <span class="text-white/20">SYSTEM</span></h1>
            <p class="text-[11px] font-bold text-gray-500 tracking-[0.4em] uppercase">REAL-TIME PERFORMANCE MONITORING</p>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <!-- Revenue Card -->
            <div class="gaming-card rounded-[35px] p-8 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-8">
                    <div class="w-12 h-12 bg-neonCyan/10 rounded-2xl flex items-center justify-center text-neonCyan shadow-[0_0_15px_rgba(0,229,255,0.2)]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-green-500 bg-green-500/10 px-3 py-1.5 rounded-full border border-green-500/20">+12.5%</span>
                </div>
                <div>
                    <h3 class="text-gray-500 text-[10px] font-black tracking-[0.2em] uppercase mb-1">TOTAL REVENUE</h3>
                    <p class="text-2xl font-black text-neonCyan glow-cyan italic">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Active Rentals Card -->
            <div class="gaming-card rounded-[35px] p-8 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-8">
                    <div class="w-12 h-12 bg-neonPurple/10 rounded-2xl flex items-center justify-center text-neonPurple shadow-[0_0_15px_rgba(168,85,247,0.2)]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-neonPurple bg-purple-500/10 px-3 py-1.5 rounded-full border border-purple-500/20">+4</span>
                </div>
                <div>
                    <h3 class="text-gray-500 text-[10px] font-black tracking-[0.2em] uppercase mb-1">ACTIVE RENTALS</h3>
                    <p class="text-2xl font-black text-neonPurple glow-purple italic">{{ $activeRentals }}</p>
                </div>
            </div>

            <!-- Users Card -->
            <div class="gaming-card rounded-[35px] p-8 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-8">
                    <div class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center text-white/40">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-white bg-white/10 px-3 py-1.5 rounded-full border border-white/5">+156</span>
                </div>
                <div>
                    <h3 class="text-gray-500 text-[10px] font-black tracking-[0.2em] uppercase mb-1">TOTAL USERS</h3>
                    <p class="text-2xl font-black italic text-white">{{ $totalUsers > 1000 ? number_format($totalUsers/1000, 1) . 'k' : $totalUsers }}</p>
                </div>
            </div>

            <!-- Consoles Card -->
            <div class="gaming-card rounded-[35px] p-8 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-8">
                    <div class="w-12 h-12 bg-cyan-500/10 rounded-2xl flex items-center justify-center text-cyan-400 shadow-[0_0_15px_rgba(34,211,238,0.1)]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-red-500 bg-red-500/10 px-3 py-1.5 rounded-full border border-red-500/20">-2%</span>
                </div>
                <div>
                    <h3 class="text-gray-500 text-[10px] font-black tracking-[0.2em] uppercase mb-1">CONSOLES OUT</h3>
                    <p class="text-2xl font-black text-cyan-400 italic">{{ $consolesOut }}%</p>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="gaming-card rounded-[50px] p-12 relative overflow-hidden border-white/[0.03]">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h2 class="text-2xl font-black tracking-widest uppercase italic mb-1">REVENUE <span class="text-neonCyan">ANALYTICS</span></h2>
                    <p class="text-[9px] text-gray-500 font-bold tracking-[0.4em] uppercase">SYSTEM PERFORMANCE FOR THE LAST 7 DAYS</p>
                </div>
                <div class="bg-cyan-500/10 text-neonCyan text-[10px] font-black px-6 py-3 rounded-2xl border border-cyan-500/20 tracking-widest flex items-center gap-3">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-neonCyan opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-neonCyan"></span>
                    </span>
                    GROWING OPTIMAL
                </div>
            </div>
            
            <div class="h-[400px] w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Recent Activity Placeholder -->
        <div class="mt-12 grid grid-cols-1 gap-8">
            <div class="gaming-card rounded-[40px] p-10">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-xl font-black tracking-widest uppercase italic">RECENT <span class="text-neonPurple">TRANSACTIONS</span></h2>
                    <a href="{{ route('admin.orders') }}" class="text-[10px] font-black text-neonCyan hover:text-white transition-all uppercase tracking-widest">View All ↗</a>
                </div>
                <div class="space-y-4">
                    @php
                        $recentOrders = \App\Models\Rental::with(['user', 'product'])->latest()->take(5)->get();
                    @endphp
                    @foreach($recentOrders as $recent)
                    <div class="flex justify-between items-center p-5 rounded-2xl bg-white/[0.02] border border-white/5 hover:border-white/10 transition-all group">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-neonPurple/10 flex items-center justify-center text-neonPurple font-black text-sm">
                                {{ strtoupper(substr($recent->user->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-sm font-black uppercase text-white">{{ $recent->user->name }}</p>
                                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mt-0.5">{{ $recent->product->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-neonCyan italic">Rp {{ number_format($recent->total_price, 0, ',', '.') }}</p>
                            <p class="text-[9px] text-gray-600 font-black uppercase tracking-tighter mt-0.5">{{ $recent->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </main>

    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        // Gradient for line
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(0, 229, 255, 0.2)');
        gradient.addColorStop(0.5, 'rgba(0, 229, 255, 0.05)');
        gradient.addColorStop(1, 'rgba(0, 229, 255, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Revenue',
                    data: {!! json_encode($chartValues) !!},
                    borderColor: '#00e5ff',
                    borderWidth: 5,
                    pointBackgroundColor: '#00e5ff',
                    pointBorderColor: '#0e0e12',
                    pointBorderWidth: 4,
                    pointRadius: 6,
                    pointHoverRadius: 10,
                    pointHoverBorderWidth: 4,
                    tension: 0.45,
                    fill: true,
                    backgroundColor: gradient,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(14, 14, 18, 0.9)',
                        titleFont: { size: 12, weight: 'bold', family: 'Poppins' },
                        bodyFont: { size: 14, weight: 'black', family: 'Poppins' },
                        padding: 15,
                        displayColors: false,
                        borderColor: 'rgba(0, 229, 255, 0.3)',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.03)', drawBorder: false },
                        ticks: { 
                            color: '#4b5563', 
                            font: { size: 11, weight: '600' },
                            callback: function(value) {
                                if (value >= 1000000) return (value/1000000).toFixed(1) + 'M';
                                if (value >= 1000) return (value/1000).toFixed(0) + 'K';
                                return value;
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#4b5563', font: { size: 11, weight: '600' } }
                    }
                }
            }
        });
    </script>

</body>
</html>
