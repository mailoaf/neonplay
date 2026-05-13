<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Neon Play</title>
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
        .glow-purple { text-shadow: 0 0 20px rgba(168, 85, 247, 0.6); }
        .glow-cyan { text-shadow: 0 0 20px rgba(0, 229, 255, 0.6); }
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
        .bg-grid {
            background-image: radial-gradient(rgba(168, 85, 247, 0.15) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen flex overflow-hidden bg-grid" x-data="{ detailModal: false, currentOrder: {} }">

    <x-admin-sidebar />

    <!-- Main Content -->
    <main class="flex-grow p-10 lg:p-16 overflow-y-auto z-10 relative">
        
        @if(session('success'))
        <div class="mb-12 p-5 bg-cyan-500/10 border border-cyan-500/20 rounded-2xl text-neonCyan text-[10px] font-black uppercase tracking-widest flex items-center gap-3">
            <span class="w-2 h-2 bg-neonCyan rounded-full animate-ping"></span>
            {{ session('success') }}
        </div>
        @endif

        <!-- Header -->
        <header class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-6 mb-16 relative">
            <div class="absolute -left-10 top-1/2 -translate-y-1/2 w-1 h-12 bg-neonPurple shadow-[0_0_15px_#a855f7]"></div>
            <div>
                <h1 class="text-5xl font-black tracking-tighter mb-2 uppercase glow-purple text-neonPurple italic">ORDERS <span class="text-white/20">SYSTEM</span></h1>
                <p class="text-[11px] font-bold text-gray-500 tracking-[0.4em] uppercase">MANAGE ACTIVE & PAST RENTALS</p>
            </div>
            <form action="{{ route('admin.orders') }}" method="GET" class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="SEARCH ORDERS..." class="bg-sidebarBg/50 border border-white/5 rounded-2xl py-4 pl-12 pr-6 text-[10px] font-black tracking-widest text-gray-400 focus:outline-none focus:border-neonPurple transition-all w-[250px] lg:w-[320px] uppercase">
                </div>
                <div class="relative">
                    <select name="status" onchange="this.form.submit()" class="bg-sidebarBg/50 border border-white/5 rounded-2xl py-4 px-6 text-[10px] font-black tracking-widest text-gray-400 focus:outline-none focus:border-neonPurple appearance-none cursor-pointer min-w-[180px]">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>ALL STATUS</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>ACTIVE / PAID</option>
                        <option value="returning" {{ request('status') == 'returning' ? 'selected' : '' }}>RETURNING / DELIVERED</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>PENDING</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>COMPLETED</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>CANCELLED</option>
                    </select>
                    <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
                @if(request('search') || (request('status') && request('status') != 'all'))
                <a href="{{ route('admin.orders') }}" class="text-[10px] font-black text-red-500/60 hover:text-red-500 uppercase tracking-widest transition-all">
                    CLEAR
                </a>
                @endif
            </form>
        </header>
        
        <!-- Revenue Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="gaming-card rounded-[35px] p-8 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-6 opacity-5 group-hover:opacity-10 transition-opacity">
                    <svg class="w-16 h-16 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-[10px] font-black text-gray-500 tracking-[0.3em] uppercase mb-1">TOTAL SYSTEM INCOME</p>
                <p class="text-3xl font-black text-neonCyan italic glow-cyan">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                <div class="mt-6">
                    <a href="{{ route('admin.orders.print', request()->all()) }}" target="_blank" class="inline-flex items-center gap-3 bg-neonPurple/10 text-neonPurple px-5 py-3 rounded-xl border border-neonPurple/20 text-[10px] font-black tracking-widest hover:bg-neonPurple hover:text-white transition-all uppercase">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        GENERATE REPORT
                    </a>
                </div>
            </div>
            <div class="gaming-card rounded-[35px] p-8">
                <p class="text-[10px] font-black text-gray-500 tracking-[0.3em] uppercase mb-1">ACTIVE ORDERS</p>
                <p class="text-2xl font-black text-white italic">Rp {{ number_format($activeIncome, 0, ',', '.') }}</p>
                <div class="mt-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-[9px] text-gray-500 font-bold uppercase tracking-widest">PAID & IN PROGRESS</span>
                </div>
            </div>
            <div class="gaming-card rounded-[35px] p-8">
                <p class="text-[10px] font-black text-gray-500 tracking-[0.3em] uppercase mb-1">COMPLETED REVENUE</p>
                <p class="text-2xl font-black text-white italic">Rp {{ number_format($completedIncome, 0, ',', '.') }}</p>
                <div class="mt-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-neonCyan rounded-full"></span>
                    <span class="text-[9px] text-gray-500 font-bold uppercase tracking-widest">FULLY REALIZED CASH</span>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="gaming-card rounded-[40px] overflow-hidden relative border-white/[0.03]">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-black text-gray-500 tracking-[0.3em] uppercase border-b border-white/5">
                        <th class="p-10">ORDER ID</th>
                        <th class="p-10">CUSTOMER / PRODUCT</th>
                        <th class="p-10 text-center">TIMESTAMP</th>
                        <th class="p-10 text-center">TOTAL AMOUNT</th>
                        <th class="p-10 text-center">STATUS</th>
                        <th class="p-10 text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-bold divide-y divide-white/[0.02]">
                    @forelse($orders as $order)
                    <tr class="group hover:bg-white/[0.02] transition-colors">
                        <td class="p-10">
                            <span class="text-xs text-neonPurple font-black glow-purple tracking-widest">#ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="p-10">
                            <div class="flex flex-col">
                                <span class="text-xs uppercase text-white font-black tracking-wider">{{ $order->user->name }}</span>
                                <span class="text-[10px] text-gray-500 font-black uppercase tracking-widest mt-1">
                                    {{ $order->product ? $order->product->name : 'Unknown Product' }}
                                </span>
                            </div>
                        </td>
                        <td class="p-10 text-center">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest">{{ $order->created_at->format('d M Y') }}</span>
                                <span class="text-[9px] text-gray-600 font-black uppercase tracking-[0.3em] mt-1">{{ $order->created_at->format('H:i') }}</span>
                            </div>
                        </td>
                        <td class="p-10 text-center text-neonCyan italic font-black text-base glow-cyan">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="p-10 text-center">
                            @if($order->status === 'confirmed')
                                <div class="inline-flex items-center gap-1.5 bg-cyan-500/10 text-neonCyan px-5 py-2.5 rounded-xl border border-cyan-500/20">
                                    <span class="w-1.5 h-1.5 bg-neonCyan rounded-full animate-pulse"></span>
                                    <span class="text-[9px] font-black uppercase tracking-widest">ACTIVE / PAID</span>
                                </div>
                            @elseif($order->status === 'returning')
                                <div class="inline-flex items-center gap-1.5 bg-purple-500/10 text-neonPurple px-5 py-2.5 rounded-xl border border-purple-500/20">
                                    <span class="w-1.5 h-1.5 bg-neonPurple rounded-full animate-pulse shadow-[0_0_10px_#a855f7]"></span>
                                    <span class="text-[9px] font-black uppercase tracking-widest">RETURNING...</span>
                                </div>
                            @elseif($order->status === 'pending')
                                <div class="inline-flex items-center gap-1.5 bg-orange-500/10 text-orange-400 px-5 py-2.5 rounded-xl border border-orange-500/20">
                                    <span class="text-[9px] font-black uppercase tracking-widest">PENDING</span>
                                </div>
                            @elseif($order->status === 'completed')
                                <div class="inline-flex items-center gap-1.5 bg-green-500/10 text-green-400 px-5 py-2.5 rounded-xl border border-green-500/20">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[9px] font-black uppercase tracking-widest">COMPLETED</span>
                                </div>
                            @else
                                <div class="inline-flex items-center gap-1.5 bg-red-500/10 text-red-400 px-5 py-2.5 rounded-xl border border-red-500/20">
                                    <span class="text-[9px] font-black uppercase tracking-widest">{{ strtoupper($order->status) }}</span>
                                </div>
                            @endif
                        </td>
                        <td class="p-10 text-center">
                            <button @click="detailModal = true; 
                                            currentOrder = {{ $order->toJson() }}; 
                                            currentOrder.user_name = '{{ $order->user->name }}'; 
                                            currentOrder.product_name = '{{ $order->product ? $order->product->name : 'Unknown' }}';
                                            currentOrder.formatted_date = '{{ $order->created_at->format('d M Y, H:i') }}';
                                            currentOrder.delivery_label = '{{ $order->delivery_type === 'pickup' ? 'STORE PICKUP' : 'HOME DELIVERY' }}'" 
                                class="text-[10px] font-black tracking-widest text-white/40 hover:text-white uppercase transition-all bg-white/5 hover:bg-neonPurple px-5 py-3 rounded-xl border border-white/5 hover:border-neonPurple">
                                VIEW DETAILS
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-32 text-center text-gray-600 uppercase tracking-[0.5em] font-black italic text-xs">
                            No rental transactions found in system
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- Detail Modal -->
    <div x-show="detailModal" x-cloak 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/95 backdrop-blur-xl">
        
        <div @click.away="detailModal = false" class="gaming-card w-full max-w-5xl rounded-[50px] p-12 overflow-hidden relative shadow-2xl flex gap-12 border-white/10">
            
            <!-- Close Button -->
            <button @click="detailModal = false" class="absolute top-10 right-10 text-gray-500 hover:text-white transition-all">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Left: Verification Image -->
            <div class="w-5/12">
                <h3 class="text-[10px] font-black text-gray-500 tracking-[0.4em] uppercase mb-6 italic">VERIFICATION DATA</h3>
                <div class="aspect-[4/5] bg-sidebarBg rounded-[40px] overflow-hidden border border-white/5 flex items-center justify-center relative group">
                    <template x-if="currentOrder.verification_path">
                        <img :src="'/storage/' + currentOrder.verification_path" class="w-full h-full object-cover group-hover:scale-105 transition-all duration-700">
                    </template>
                    <template x-if="!currentOrder.verification_path">
                        <div class="text-center p-10">
                            <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="text-[10px] font-black text-gray-600 uppercase tracking-[0.3em]">No Document Attached</span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Right: Details & Actions -->
            <div class="w-7/12 flex flex-col justify-between py-4">
                <div>
                    <div class="mb-10">
                        <h2 class="text-5xl font-black italic tracking-tighter uppercase glow-purple text-white">ORDER <span class="text-neonPurple" x-text="'#' + String(currentOrder.id).padStart(3, '0')"></span></h2>
                        <p class="text-[11px] font-black text-gray-500 tracking-[0.5em] uppercase mt-2">ENCRYPTED TRANSACTION DATA</p>
                    </div>

                    <div class="grid grid-cols-2 gap-y-10 gap-x-8">
                        <div>
                            <p class="text-[10px] font-black text-gray-600 tracking-widest uppercase mb-1">CUSTOMER IDENTITY</p>
                            <p class="text-base font-black text-white uppercase tracking-tight" x-text="currentOrder.user_name"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-600 tracking-widest uppercase mb-1">EQUIPMENT RENTED</p>
                            <p class="text-base font-black text-neonCyan uppercase tracking-tight" x-text="currentOrder.product_name"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-600 tracking-widest uppercase mb-1">TIMESTAMP</p>
                            <p class="text-sm font-black text-white uppercase tracking-widest" x-text="currentOrder.formatted_date"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-600 tracking-widest uppercase mb-1">FULFILLMENT</p>
                            <p class="text-sm font-black text-neonCyan uppercase tracking-widest" x-text="currentOrder.delivery_label"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-600 tracking-widest uppercase mb-1">PAYMENT PROVIDER</p>
                            <p class="text-sm font-black text-white uppercase tracking-widest" x-text="currentOrder.payment_method"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-600 tracking-widest uppercase mb-1">RENTAL DURATION</p>
                            <p class="text-sm font-black text-white uppercase tracking-widest" x-text="currentOrder.duration + ' SETUP SESSION'"></p>
                        </div>
                    </div>

                    <div class="mt-12 bg-sidebarBg/50 rounded-[35px] p-8 border border-white/5 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-5">
                            <svg class="w-12 h-12 text-neonCyan" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16.5C21 16.88 20.79 17.21 20.47 17.38L12.57 21.82C12.41 21.94 12.21 22 12 22C11.79 22 11.59 21.94 11.43 21.82L3.53 17.38C3.21 17.21 3 16.88 3 16.5V7.5C3 7.12 3.21 6.79 3.53 6.62L11.43 2.18C11.59 2.06 11.79 2 12 2C12.21 2 12.41 2.06 12.57 2.18L20.47 6.62C20.79 6.79 21 7.12 21 7.5V16.5Z"></path></svg>
                        </div>
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">SUBTOTAL</span>
                            <span class="text-xs font-black text-white" x-text="'Rp ' + Number(currentOrder.subtotal).toLocaleString('id-ID')"></span>
                        </div>
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">SERVICE FEE</span>
                            <span class="text-xs font-black text-white" x-text="'Rp ' + Number(currentOrder.delivery_fee).toLocaleString('id-ID')"></span>
                        </div>
                        <div class="flex justify-between items-center pt-6 border-t border-white/10">
                            <span class="text-xs font-black text-white uppercase tracking-[0.3em]">TOTAL REVENUE</span>
                            <span class="text-2xl font-black text-neonCyan italic glow-cyan" x-text="'Rp ' + Number(currentOrder.total_price).toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                </div>

                <!-- Status Update Actions -->
                <div class="mt-12">
                    <div class="grid grid-cols-2 gap-6">
                        <form :action="'/admin/orders/' + currentOrder.id + '/status'" method="POST" class="col-span-1">
                            @csrf
                            <input type="hidden" name="status" value="confirmed">
                            <button type="submit" class="w-full bg-cyan-500/10 border border-cyan-500/20 text-neonCyan py-5 rounded-2xl text-[10px] font-black tracking-widest uppercase hover:bg-neonCyan hover:text-black transition-all">CONFIRM PAID</button>
                        </form>
                        <form :action="'/admin/orders/' + currentOrder.id + '/status'" method="POST" class="col-span-1">
                            @csrf
                            <input type="hidden" name="status" value="returning">
                            <button type="submit" class="w-full bg-purple-500/10 border border-purple-500/20 text-neonPurple py-5 rounded-2xl text-[10px] font-black tracking-widest uppercase hover:bg-neonPurple hover:text-white transition-all">SET RETURNING</button>
                        </form>
                        <form :action="'/admin/orders/' + currentOrder.id + '/status'" method="POST" class="col-span-1">
                            @csrf
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" :class="currentOrder.status === 'returning' ? 'bg-green-500 text-black shadow-[0_0_30px_rgba(34,197,94,0.4)]' : 'bg-green-500/10 border border-green-500/20 text-green-400'" class="w-full py-5 rounded-2xl text-[10px] font-black tracking-widest uppercase hover:bg-green-500 hover:text-black transition-all">SET COMPLETE</button>
                        </form>
                        <form :action="'/admin/orders/' + currentOrder.id + '/status'" method="POST" class="col-span-2">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="w-full bg-red-500/10 border border-red-500/20 text-red-400 py-5 rounded-2xl text-[10px] font-black tracking-widest uppercase hover:bg-red-500 hover:text-white transition-all">CANCEL TRANSACTION</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
