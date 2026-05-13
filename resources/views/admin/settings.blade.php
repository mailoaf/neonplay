<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
        .glow-btn-purple { box-shadow: 0 0 20px rgba(168, 85, 247, 0.4); }
        .active-link { 
            background: linear-gradient(90deg, rgba(168, 85, 247, 0.15) 0%, transparent 100%); 
            border-left: 4px solid #a855f7; 
            box-shadow: -15px 0 30px -15px #a855f7;
        }
        .gaming-card {
            background: rgba(14, 14, 18, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }
        .gaming-card:hover {
            border-color: rgba(168, 85, 247, 0.3);
        }
        .bg-grid {
            background-image: radial-gradient(rgba(168, 85, 247, 0.15) 1px, transparent 1px);
            background-size: 50px 50px;
        }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen flex overflow-hidden bg-grid">

    <x-admin-sidebar />

    <!-- Main Content -->
    <main class="flex-grow p-10 lg:p-16 overflow-y-auto z-10 relative">
        
        @if(session('success'))
        <div class="mb-12 p-5 bg-cyan-500/10 border border-cyan-500/20 rounded-2xl text-neonCyan text-[10px] font-black uppercase tracking-widest flex items-center gap-3">
            <span class="w-2 h-2 bg-neonCyan rounded-full animate-ping"></span>
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            <!-- Header -->
            <header class="flex justify-between items-center mb-16 relative">
                <div class="absolute -left-10 top-1/2 -translate-y-1/2 w-1 h-12 bg-neonPurple shadow-[0_0_15px_#a855f7]"></div>
                <div>
                    <h1 class="text-5xl font-black tracking-tighter mb-2 uppercase glow-purple italic text-neonPurple">SETTINGS <span class="text-white/20">SYSTEM</span></h1>
                    <p class="text-[11px] font-bold text-gray-500 tracking-[0.4em] uppercase">MANAGE STORE PROFILE & PAYMENTS</p>
                </div>
                <button type="submit" class="bg-neonPurple text-white px-10 py-4 rounded-2xl text-[10px] font-black tracking-widest uppercase glow-btn-purple hover:scale-[1.05] transition-all flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    SAVE CONFIGURATION
                </button>
            </header>

            <div class="space-y-8 max-w-5xl">
                <!-- Store Profile -->
                <div class="gaming-card rounded-[40px] p-12">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-neonPurple">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <h3 class="text-sm font-black tracking-[0.3em] uppercase text-white">STORE PROFILE</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="col-span-1">
                            <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">STORE NAME</label>
                            <input type="text" name="store_name" value="{{ $settings['store_name'] ?? '' }}" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl px-6 py-5 text-xs font-bold text-gray-300 focus:outline-none focus:border-neonPurple transition-all">
                        </div>
                        <div class="col-span-1">
                            <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">CONTACT EMAIL</label>
                            <input type="email" name="store_email" value="{{ $settings['store_email'] ?? '' }}" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl px-6 py-5 text-xs font-bold text-gray-300 focus:outline-none focus:border-neonPurple transition-all">
                        </div>
                        <div class="col-span-1">
                            <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">PHONE / WHATSAPP</label>
                            <input type="text" name="store_phone" value="{{ $settings['store_phone'] ?? '' }}" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl px-6 py-5 text-xs font-bold text-gray-300 focus:outline-none focus:border-neonPurple transition-all">
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">OFFLINE STORE ADDRESS</label>
                            <textarea name="store_address" rows="3" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl px-6 py-5 text-xs font-bold text-gray-300 focus:outline-none focus:border-neonPurple transition-all">{{ $settings['store_address'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Settings -->
                <div class="gaming-card rounded-[40px] p-12">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-neonCyan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <h3 class="text-sm font-black tracking-[0.3em] uppercase text-white">PAYMENT & FEE SETTINGS</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-1">
                            <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">PLATFORM TAX (%)</label>
                            <input type="text" name="tax_rate" value="{{ $settings['tax_rate'] ?? '' }}" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl px-6 py-5 text-xs font-bold text-gray-300 focus:outline-none focus:border-neonCyan transition-all">
                        </div>
                        <div class="lg:col-span-1">
                            <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">DELIVERY FEE (RP)</label>
                            <input type="text" name="delivery_fee" value="{{ $settings['delivery_fee'] ?? '' }}" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl px-6 py-5 text-xs font-bold text-gray-300 focus:outline-none focus:border-neonCyan transition-all">
                        </div>
                    </div>

                    <div class="mt-12 pt-10 border-t border-white/5">
                        <h4 class="text-[11px] font-black tracking-widest uppercase mb-8 text-neonCyan italic">BANK TRANSFER DETAILS</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div>
                                <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">BANK NAME</label>
                                <input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}" placeholder="e.g. BANK BCA" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl px-6 py-5 text-xs font-bold text-gray-300 focus:outline-none focus:border-neonCyan transition-all">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">ACCOUNT NUMBER</label>
                                <input type="text" name="bank_account" value="{{ $settings['bank_account'] ?? '' }}" placeholder="e.g. 12345678" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl px-6 py-5 text-xs font-bold text-gray-300 focus:outline-none focus:border-neonCyan transition-all">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">ACCOUNT HOLDER</label>
                                <input type="text" name="bank_holder" value="{{ $settings['bank_holder'] ?? '' }}" placeholder="e.g. JOHN DOE" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl px-6 py-5 text-xs font-bold text-gray-300 focus:outline-none focus:border-neonCyan transition-all">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </main>

</body>
</html>
