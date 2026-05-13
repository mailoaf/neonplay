<aside class="w-[280px] bg-sidebarBg/80 backdrop-blur-xl border-r border-white/5 flex flex-col p-8 z-20">
    <div class="flex items-center gap-3 mb-16">
        <div class="w-10 h-10 bg-neonCyan rounded-xl flex items-center justify-center shadow-[0_0_20px_rgba(0,229,255,0.3)]">
            <svg class="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16.5C21 16.88 20.79 17.21 20.47 17.38L12.57 21.82C12.41 21.94 12.21 22 12 22C11.79 22 11.59 21.94 11.43 21.82L3.53 17.38C3.21 17.21 3 16.88 3 16.5V7.5C3 7.12 3.21 6.79 3.53 6.62L11.43 2.18C11.59 2.06 11.79 2 12 2C12.21 2 12.41 2.06 12.57 2.18L20.47 6.62C20.79 6.79 21 7.12 21 7.5V16.5Z"></path></svg>
        </div>
        <span class="text-xl font-black tracking-tighter uppercase italic">NEON <span class="text-neonPurple">PLAY</span></span>
    </div>
 
    <nav class="flex-grow space-y-3">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl text-[10px] font-black tracking-widest {{ request()->routeIs('admin.dashboard') ? 'active-link text-white' : 'text-gray-500 hover:text-white hover:bg-white/5' }} transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            DASHBOARD
        </a>
        <a href="{{ route('admin.products') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl text-[10px] font-black tracking-widest {{ request()->routeIs('admin.products') ? 'active-link text-white' : 'text-gray-500 hover:text-white hover:bg-white/5' }} transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            PRODUCTS
        </a>
        <a href="{{ route('admin.orders') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl text-[10px] font-black tracking-widest {{ request()->routeIs('admin.orders') ? 'active-link text-white' : 'text-gray-500 hover:text-white hover:bg-white/5' }} transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            ORDERS
        </a>
        <a href="{{ route('admin.settings') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl text-[10px] font-black tracking-widest {{ request()->routeIs('admin.settings') ? 'active-link text-white' : 'text-gray-500 hover:text-white hover:bg-white/5' }} transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            SETTINGS
        </a>

        <div class="pt-8 border-t border-white/5">
            <form method="POST" action="{{ route('admin.logout') }}" id="logout-form" class="hidden">
                @csrf
            </form>
            <button onclick="document.getElementById('logout-form').submit();" class="flex items-center gap-4 px-6 py-4 rounded-2xl text-[10px] font-black tracking-widest text-red-500/60 hover:text-red-500 hover:bg-red-500/5 transition-all w-full text-left group">
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                LOGOUT
            </button>
        </div>
    </nav>
</aside>
