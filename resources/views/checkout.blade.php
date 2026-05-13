<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout - Neon Play</title>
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
                        cardBg: '#0e0e12',
                        neonPurple: '#a855f7',
                        neonCyan: '#00e5ff',
                    }
                }
            }
        }
    </script>
    <style>
        .glow-text-purple { text-shadow: 0 0 20px rgba(168, 85, 247, 0.7), 0 0 40px rgba(168, 85, 247, 0.4); }
        .glow-purple { box-shadow: 0 0 30px rgba(168, 85, 247, 0.3); }
        .bg-gradient-purple { background: linear-gradient(135deg, #a855f7 0%, #7e22ce 100%); }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <!-- Background Glows -->
    <div class="fixed top-[-10%] left-[-10%] w-[600px] h-[600px] bg-purple-600/10 rounded-full blur-[150px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-cyan-600/10 rounded-full blur-[150px] pointer-events-none z-0"></div>

    <div class="relative z-10 w-full max-w-[700px]">
        
        <!-- Header -->
        <header class="flex justify-between items-center mb-10">
            <a href="/order/{{ $rental->id }}" class="flex items-center gap-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg px-4 py-2 text-[10px] font-bold tracking-widest transition-all">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                BACK
            </a>
            <h1 class="text-lg font-black tracking-[0.2em] italic">SECURE <span class="text-neonPurple">CHECKOUT</span></h1>
        </header>

        <!-- Main Checkout Card -->
        <div class="bg-cardBg border border-white/5 rounded-[40px] p-10 lg:p-14 shadow-2xl relative overflow-hidden" x-data="{ paymentMethod: 'qris' }">
            
            <!-- Summary Section -->
            <div class="mb-12">
                <h2 class="flex items-center gap-2 text-gray-500 text-[10px] font-bold tracking-[0.15em] mb-8 uppercase">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    ORDER SUMMARY BREAKDOWN
                </h2>

                <div class="space-y-5 text-sm font-medium">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Rig Subtotal</span>
                        <span class="text-neonPurple font-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Home Delivery Fee</span>
                        <span class="text-neonPurple font-bold">Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">ID Verification Guarantee</span>
                        <span class="text-neonPurple font-bold">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Platform Tax (10%)</span>
                        <span class="text-neonPurple font-bold">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Final Amount -->
            <div class="flex justify-between items-end mb-16 border-t border-white/5 pt-10">
                <div>
                    <h3 class="text-gray-500 text-[10px] font-bold tracking-[0.15em] mb-1 uppercase">FINAL AMOUNT</h3>
                </div>
                <div class="text-4xl md:text-5xl font-black text-neonPurple glow-text-purple italic">
                    Rp {{ number_format($finalAmount, 0, ',', '.') }}
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="mb-10">
                <h2 class="flex items-center gap-2 text-gray-500 text-[10px] font-bold tracking-[0.15em] mb-6 uppercase">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    SELECT PAYMENT METHOD
                </h2>

                <div class="grid grid-cols-3 gap-4">
                    <button @click="paymentMethod = 'qris'" :class="paymentMethod === 'qris' ? 'border-neonCyan bg-cyan-500/5' : 'border-white/10 bg-white/5 hover:border-white/20'" class="flex flex-col items-center justify-center p-6 rounded-2xl border transition-all group">
                        <div :class="paymentMethod === 'qris' ? 'text-neonCyan' : 'text-gray-600'" class="mb-3 transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-widest uppercase" :class="paymentMethod === 'qris' ? 'text-neonCyan' : 'text-gray-500'">QRIS</span>
                    </button>

                    <button @click="paymentMethod = 'bank'" :class="paymentMethod === 'bank' ? 'border-neonCyan bg-cyan-500/5' : 'border-white/10 bg-white/5 hover:border-white/20'" class="flex flex-col items-center justify-center p-6 rounded-2xl border transition-all group">
                        <div :class="paymentMethod === 'bank' ? 'text-neonCyan' : 'text-gray-600'" class="mb-3 transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-widest uppercase" :class="paymentMethod === 'bank' ? 'text-neonCyan' : 'text-gray-500'">BANK TRANSFER</span>
                    </button>

                    <button @click="paymentMethod = 'ewallet'" :class="paymentMethod === 'ewallet' ? 'border-neonCyan bg-cyan-500/5' : 'border-white/10 bg-white/5 hover:border-white/20'" class="flex flex-col items-center justify-center p-6 rounded-2xl border transition-all group">
                        <div :class="paymentMethod === 'ewallet' ? 'text-neonCyan' : 'text-gray-600'" class="mb-3 transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-bold tracking-widest uppercase" :class="paymentMethod === 'ewallet' ? 'text-neonCyan' : 'text-gray-500'">E-WALLET</span>
                    </button>
                </div>
            </div>

            <!-- Pay Now Button -->
            <form action="{{ route('checkout.payment', $rental->id) }}" method="POST">
                @csrf
                <input type="hidden" name="subtotal" value="{{ $subtotal }}">
                <input type="hidden" name="delivery_fee" value="{{ $deliveryFee }}">
                <input type="hidden" name="tax" value="{{ $tax }}">
                <input type="hidden" name="final_amount" value="{{ $finalAmount }}">
                <input type="hidden" name="payment_method" :value="paymentMethod">

                <button type="submit" class="w-full bg-gradient-purple py-6 rounded-2xl font-black text-sm tracking-[0.2em] uppercase glow-purple hover:scale-[1.02] active:scale-[0.98] transition-all mb-8">
                    PAY NOW
                </button>
            </form>

            <!-- Footer -->
            <div class="flex items-center justify-center gap-2 text-[9px] text-gray-600 font-bold tracking-widest uppercase">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                PAYMENTS ARE SSL ENCRYPTED & SECURED
            </div>

        </div>

    </div>

</body>
</html>
