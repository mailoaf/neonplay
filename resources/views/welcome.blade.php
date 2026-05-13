<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Neon Play</title>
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
        .glow-purple { text-shadow: 0 0 30px rgba(168, 85, 247, 0.6); }
        .glow-cyan { text-shadow: 0 0 30px rgba(0, 229, 255, 0.6); }
        .card-glow-purple:hover { box-shadow: 0 0 40px rgba(168, 85, 247, 0.2); border-color: rgba(168, 85, 247, 0.4); }
        .card-glow-cyan:hover { box-shadow: 0 0 40px rgba(0, 229, 255, 0.2); border-color: rgba(0, 229, 255, 0.4); }
        .bg-grid { background-image: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 30px 30px; }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen flex flex-col items-center justify-center p-6 relative overflow-hidden bg-grid">

    <!-- Decorative Glows -->
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-neonPurple/10 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-neonCyan/10 rounded-full blur-[120px]"></div>

    <!-- Logo -->
    <div class="mb-16 animate-bounce">
        <div class="flex items-center gap-4 justify-center">
            <div class="w-12 h-12 bg-neonCyan rounded-2xl flex items-center justify-center rotate-12 shadow-[0_0_30px_rgba(0,229,255,0.3)]">
                <svg class="w-7 h-7 text-black" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16.5C21 16.88 20.79 17.21 20.47 17.38L12.57 21.82C12.41 21.94 12.21 22 12 22C11.79 22 11.59 21.94 11.43 21.82L3.53 17.38C3.21 17.21 3 16.88 3 16.5V7.5C3 7.12 3.21 6.79 3.53 6.62L11.43 2.18C11.59 2.06 11.79 2 12 2C12.21 2 12.41 2.06 12.57 2.18L20.47 6.62C20.79 6.79 21 7.12 21 7.5V16.5Z"></path></svg>
            </div>
            <h1 class="text-5xl font-black italic tracking-tighter">NEON <span class="text-neonPurple glow-purple">PLAY</span></h1>
        </div>
    </div>

    <!-- Main Section -->
    <div class="text-center mb-12">
        <h2 class="text-2xl font-bold tracking-widest uppercase mb-2">Choose Your <span class="text-neonCyan glow-cyan italic">Portal</span></h2>
        <p class="text-gray-500 text-sm font-medium tracking-wide">SELECT YOUR ROLE TO CONTINUE THE JOURNEY</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-5xl z-10">
        
        <!-- User Portal Card -->
        <div class="group relative">
            <div class="absolute -inset-1 bg-gradient-to-r from-neonCyan to-blue-500 rounded-[40px] blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative bg-black/60 border border-white/5 p-12 rounded-[40px] flex flex-col items-center text-center backdrop-blur-xl transition-all duration-300 card-glow-cyan h-full">
                <div class="w-20 h-20 bg-neonCyan/10 rounded-3xl flex items-center justify-center mb-8 border border-neonCyan/20">
                    <svg class="w-10 h-10 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                </div>
                <h3 class="text-3xl font-black tracking-tight mb-4 uppercase italic">PLAYER <span class="text-neonCyan">PORTAL</span></h3>
                <p class="text-gray-400 text-sm mb-10 leading-relaxed font-medium">Rent high-performance consoles, track your rentals, and level up your gaming experience instantly.</p>
                
                <div class="flex flex-col gap-4 w-full mt-auto">
                    <a href="{{ route('login') }}" class="w-full bg-neonCyan text-black py-4 rounded-2xl font-black text-xs tracking-[0.2em] uppercase hover:scale-[1.02] active:scale-[0.98] transition-all shadow-[0_0_20px_rgba(0,229,255,0.2)]">LOGIN AS PLAYER</a>
                    <a href="{{ route('register') }}" class="w-full bg-white/5 border border-white/10 py-4 rounded-2xl font-bold text-xs tracking-[0.2em] uppercase hover:bg-white/10 transition-all">CREATE ACCOUNT</a>
                </div>
            </div>
        </div>

        <!-- Admin Portal Card -->
        <div class="group relative">
            <div class="absolute -inset-1 bg-gradient-to-r from-neonPurple to-pink-500 rounded-[40px] blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative bg-black/60 border border-white/5 p-12 rounded-[40px] flex flex-col items-center text-center backdrop-blur-xl transition-all duration-300 card-glow-purple h-full">
                <div class="w-20 h-20 bg-neonPurple/10 rounded-3xl flex items-center justify-center mb-8 border border-neonPurple/20">
                    <svg class="w-10 h-10 text-neonPurple" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <h3 class="text-3xl font-black tracking-tight mb-4 uppercase italic">ADMIN <span class="text-neonPurple">PORTAL</span></h3>
                <p class="text-gray-400 text-sm mb-10 leading-relaxed font-medium">Control inventory, manage orders, monitor revenue growth, and system configuration in one place.</p>
                
                <div class="flex flex-col gap-4 w-full mt-auto">
                    <a href="{{ route('admin.login') }}" class="w-full bg-neonPurple text-white py-4 rounded-2xl font-black text-xs tracking-[0.2em] uppercase hover:scale-[1.02] active:scale-[0.98] transition-all shadow-[0_0_20px_rgba(168,85,247,0.2)]">LOGIN AS ADMIN</a>
                    <p class="text-[10px] text-gray-600 font-bold tracking-widest uppercase py-4">ADMIN ACCESS RESTRICTED</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="mt-16 text-[10px] font-bold text-gray-600 tracking-[0.5em] uppercase">
        © 2026 NEON PLAY SYSTEMS. ALL RIGHTS RESERVED.
    </div>

</body>
</html>
