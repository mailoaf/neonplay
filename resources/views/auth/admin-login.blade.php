<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
        .bg-grid { background-image: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 30px 30px; }
        .input-glow:focus { box-shadow: 0 0 20px rgba(168, 85, 247, 0.2); }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen flex items-center justify-center p-6 relative overflow-hidden bg-grid">

    <!-- Decorative Glow -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-neonPurple/10 rounded-full blur-[150px] pointer-events-none"></div>

    <div class="w-full max-w-md z-10">
        
        <!-- Logo -->
        <div class="flex flex-col items-center mb-10">
            <div class="w-16 h-16 bg-neonPurple rounded-2xl flex items-center justify-center shadow-[0_0_40px_rgba(168,85,247,0.4)] mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h1 class="text-3xl font-black italic tracking-tighter">ADMIN <span class="text-neonPurple glow-purple">ACCESS</span></h1>
            <p class="text-[10px] font-bold text-gray-500 tracking-[0.4em] uppercase mt-2">SYSTEM MANAGEMENT PORTAL</p>
        </div>

        <!-- Login Form -->
        <div class="bg-black/60 border border-white/5 p-10 rounded-[40px] backdrop-blur-2xl relative" x-data="{ showPassword: false }">
            
            <div class="mb-6 p-4 bg-neonPurple/5 border border-neonPurple/20 rounded-2xl text-center">
                <p class="text-[9px] font-black text-neonPurple tracking-[0.2em] uppercase mb-1">PREDEFINED ADMIN ACCESS</p>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wide">Email: neonplayadmin@gmail.com</p>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wide">Pass: 12345678</p>
            </div>

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6" autocomplete="off">
                @csrf
                
                <!-- Anti-Autocomplete Dummy Fields -->
                <input type="text" name="dummy_email" class="hidden" autocomplete="off">
                <input type="password" name="dummy_password" class="hidden" autocomplete="off">
                
                @if ($errors->any())
                    <div class="p-4 bg-red-500/10 border border-red-500/20 rounded-2xl">
                        @foreach ($errors->all() as $error)
                            <p class="text-[10px] text-red-400 font-bold uppercase tracking-wider text-center">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="space-y-2">
                    <label class="text-[9px] font-black text-gray-500 tracking-widest uppercase ml-4">Admin Email</label>
                    <div class="relative">
                        <svg class="w-5 h-5 absolute left-5 top-1/2 -translate-y-1/2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <input type="email" name="email" required placeholder="INPUT GMAIL" autocomplete="off"
                            readonly onfocus="this.removeAttribute('readonly');"
                            class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-14 pr-6 text-sm font-bold text-gray-300 focus:outline-none focus:border-neonPurple input-glow transition-all">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[9px] font-black text-gray-500 tracking-widest uppercase ml-4">Security Password</label>
                    <div class="relative">
                        <svg class="w-5 h-5 absolute left-5 top-1/2 -translate-y-1/2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <input :type="showPassword ? 'text' : 'password'" name="password" required placeholder="INPUT PASSWORD" autocomplete="new-password"
                            readonly onfocus="this.removeAttribute('readonly');"
                            class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-14 pr-14 text-sm font-bold text-gray-300 focus:outline-none focus:border-neonPurple input-glow transition-all">
                        
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-5 top-1/2 -translate-y-1/2 text-gray-600 hover:text-neonPurple transition-colors">
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between px-2">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-white/10 bg-white/5 text-neonPurple focus:ring-neonPurple">
                        <span class="text-[10px] font-bold text-gray-500 group-hover:text-gray-400 transition-all uppercase tracking-widest">Remember Device</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-neonPurple text-white py-5 rounded-2xl font-black text-xs tracking-[0.3em] uppercase hover:scale-[1.02] active:scale-[0.98] transition-all shadow-[0_0_30px_rgba(168,85,247,0.3)] mt-4">
                    INITIALIZE ACCESS
                </button>
            </form>
        </div>

        <!-- Back to Portal -->
        <a href="/" class="flex items-center justify-center gap-2 mt-8 text-[10px] font-black text-gray-600 hover:text-neonPurple tracking-[0.3em] uppercase transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            BACK TO PORTAL CHOICE
        </a>
    </div>

</body>
</html>
