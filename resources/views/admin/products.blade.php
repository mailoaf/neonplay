<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Neon Play</title>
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
        .bg-grid {
            background-image: radial-gradient(rgba(168, 85, 247, 0.15) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen flex overflow-hidden bg-grid" x-data="{ addModal: false, editModal: false, currentProduct: {} }">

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
        <header class="flex justify-between items-center mb-16 relative">
            <div class="absolute -left-10 top-1/2 -translate-y-1/2 w-1 h-12 bg-neonCyan shadow-[0_0_15px_#00e5ff]"></div>
            <div>
                <h1 class="text-5xl font-black tracking-tighter mb-2 uppercase glow-cyan italic text-neonCyan">PRODUCTS <span class="text-white/20">VAULT</span></h1>
                <p class="text-[11px] font-bold text-gray-500 tracking-[0.4em] uppercase">MANAGE INVENTORY & PRICING</p>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="SEARCH VAULT..." class="bg-sidebarBg/50 border border-white/5 rounded-2xl py-4 pl-12 pr-6 text-[10px] font-black tracking-widest text-gray-400 focus:outline-none focus:border-neonCyan transition-all w-[300px] uppercase">
                </div>
                <button @click="addModal = true" class="bg-neonPurple text-white px-8 py-4 rounded-2xl text-[10px] font-black tracking-widest uppercase glow-btn-purple hover:scale-[1.05] transition-all flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    INITIALIZE NEW PRODUCT
                </button>
            </div>
        </header>

        <!-- Products Table -->
        <div class="gaming-card rounded-[40px] overflow-hidden relative border-white/[0.03]">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-black text-gray-500 tracking-[0.3em] uppercase border-b border-white/5">
                        <th class="p-10">CORE SPECIFICATIONS</th>
                        <th class="p-10 text-center">CATEGORY</th>
                        <th class="p-10 text-center">CREDITS / DAY</th>
                        <th class="p-10 text-center">STOCK UNITS</th>
                        <th class="p-10 text-center">STATUS</th>
                        <th class="p-10 text-center">SYSTEM ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-bold divide-y divide-white/[0.02]">
                    @foreach($products as $product)
                    <tr class="group hover:bg-white/[0.02] transition-colors">
                        <td class="p-10">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 bg-sidebarBg rounded-2xl overflow-hidden flex items-center justify-center border border-white/5 group-hover:border-neonCyan/30 transition-all shadow-xl">
                                    @if($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-500">
                                    @else
                                        <svg class="w-8 h-8 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    @endif
                                </div>
                                <span class="text-xs font-black uppercase tracking-widest text-white">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="p-10 text-center">
                            <span class="text-[10px] font-black text-gray-500 tracking-[0.2em] uppercase bg-white/5 px-4 py-2 rounded-lg">{{ $product->category }}</span>
                        </td>
                        <td class="p-10 text-center text-neonCyan italic font-black text-base glow-cyan tracking-tight">Rp {{ number_format($product->price_per_day, 0, ',', '.') }}</td>
                        <td class="p-10 text-center">
                            <span class="text-xs font-black text-white bg-white/5 w-10 h-10 inline-flex items-center justify-center rounded-xl border border-white/5">{{ $product->stock }}</span>
                        </td>
                        <td class="p-10 text-center">
                            @if($product->status === 'active')
                                <div class="inline-flex items-center gap-2 bg-green-500/10 text-green-400 px-4 py-2 rounded-xl border border-green-500/20">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                                    <span class="text-[9px] font-black uppercase tracking-widest">SYSTEM ONLINE</span>
                                </div>
                            @elseif($product->status === 'low stock')
                                <div class="inline-flex items-center gap-2 bg-orange-500/10 text-orange-400 px-4 py-2 rounded-xl border border-orange-500/20">
                                    <span class="text-[9px] font-black uppercase tracking-widest">LOW RESERVE</span>
                                </div>
                            @else
                                <div class="inline-flex items-center gap-2 bg-red-500/10 text-red-400 px-4 py-2 rounded-xl border border-red-500/20">
                                    <span class="text-[9px] font-black uppercase tracking-widest">DEPLETED</span>
                                </div>
                            @endif
                        </td>
                        <td class="p-10 text-center">
                            <div class="flex items-center justify-center gap-4">
                                <button @click="editModal = true; currentProduct = {{ $product->toJson() }}" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-500 hover:bg-neonPurple hover:text-white transition-all border border-white/5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('WARNING: Are you sure you want to delete this product from the vault?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-gray-500 hover:bg-red-500 hover:text-white transition-all border border-white/5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

    <!-- Add Modal -->
    <div x-show="addModal" x-cloak 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/95 backdrop-blur-xl">
        <div @click.away="addModal = false" class="gaming-card w-full max-w-2xl rounded-[50px] p-12 overflow-hidden relative shadow-2xl border-white/10">
            <h2 class="text-4xl font-black italic tracking-tighter mb-10 uppercase glow-purple text-neonPurple">NEW <span class="text-white">DEPLOYMENT</span></h2>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                <div class="grid grid-cols-2 gap-8">
                    <div class="col-span-2">
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">PRODUCT NAME</label>
                        <input type="text" name="name" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all uppercase tracking-widest">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">CATEGORY TYPE</label>
                        <select name="category" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all appearance-none cursor-pointer">
                            <option value="PlayStation 5">PLAYSTATION 5</option>
                            <option value="PlayStation 4">PLAYSTATION 4</option>
                            <option value="Accessories">ACCESSORIES</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">INITIAL STOCK</label>
                        <input type="number" name="stock" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">PRICE / DAY (RP)</label>
                        <input type="number" name="price_per_day" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">SYSTEM STATUS</label>
                        <select name="status" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all appearance-none cursor-pointer">
                            <option value="active">SYSTEM ONLINE</option>
                            <option value="low stock">LOW RESERVE</option>
                            <option value="out of stock">DEPLETED</option>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">VISUAL ASSET (IMAGE)</label>
                        <input type="file" name="image" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all">
                    </div>
                </div>
                <div class="flex gap-6 mt-12">
                    <button type="button" @click="addModal = false" class="flex-1 py-5 text-[10px] font-black tracking-[0.3em] uppercase text-gray-600 hover:text-white transition-all">ABORT OPERATION</button>
                    <button type="submit" class="flex-1 bg-neonPurple py-5 rounded-2xl text-[10px] font-black tracking-[0.3em] uppercase glow-btn-purple text-white hover:scale-[1.02] transition-all">FINALIZE DEPLOYMENT</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="editModal" x-cloak 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/95 backdrop-blur-xl">
        <div @click.away="editModal = false" class="gaming-card w-full max-w-2xl rounded-[50px] p-12 overflow-hidden relative shadow-2xl border-white/10">
            <h2 class="text-4xl font-black italic tracking-tighter mb-10 uppercase glow-purple text-neonPurple">MODIFY <span class="text-white">PRODUCT</span></h2>
            <form :action="'/admin/products/' + currentProduct.id" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                <div class="grid grid-cols-2 gap-8">
                    <div class="col-span-2">
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">PRODUCT NAME</label>
                        <input type="text" name="name" x-model="currentProduct.name" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all uppercase tracking-widest">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">CATEGORY TYPE</label>
                        <select name="category" x-model="currentProduct.category" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all appearance-none cursor-pointer">
                            <option value="PlayStation 5">PLAYSTATION 5</option>
                            <option value="PlayStation 4">PLAYSTATION 4</option>
                            <option value="Accessories">ACCESSORIES</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">STOCK UNITS</label>
                        <input type="number" name="stock" x-model="currentProduct.stock" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">PRICE / DAY (RP)</label>
                        <input type="number" name="price_per_day" x-model="currentProduct.price_per_day" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">SYSTEM STATUS</label>
                        <select name="status" x-model="currentProduct.status" required class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple appearance-none cursor-pointer">
                            <option value="active">SYSTEM ONLINE</option>
                            <option value="low stock">LOW RESERVE</option>
                            <option value="out of stock">DEPLETED</option>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-3 block">UPDATE VISUAL ASSET</label>
                        <input type="file" name="image" class="w-full bg-sidebarBg/50 border border-white/5 rounded-2xl py-5 px-8 text-xs font-bold text-white focus:outline-none focus:border-neonPurple transition-all">
                    </div>
                </div>
                <div class="flex gap-6 mt-12">
                    <button type="button" @click="editModal = false" class="flex-1 py-5 text-[10px] font-black tracking-[0.3em] uppercase text-gray-600 hover:text-white transition-all">CANCEL EDIT</button>
                    <button type="submit" class="flex-1 bg-neonPurple py-5 rounded-2xl text-[10px] font-black tracking-[0.3em] uppercase glow-btn-purple text-white hover:scale-[1.02] transition-all">APPLY MODIFICATIONS</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
