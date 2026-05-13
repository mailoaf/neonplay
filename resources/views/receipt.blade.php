<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background-color: white !important; color: black !important; padding: 0 !important; }
            .receipt-card { border: none !important; box-shadow: none !important; margin: 0 !important; width: 100% !important; max-width: none !important; }
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 150px;
            font-weight: 900;
            color: rgba(34, 197, 94, 0.1);
            pointer-events: none;
            z-index: 0;
            letter-spacing: 0.2em;
        }
    </style>
</head>
<body class="bg-[#050505] text-white min-h-screen flex flex-col items-center justify-center p-6 lg:p-10">

    <div class="receipt-card bg-white text-black w-full max-w-[650px] rounded-[40px] shadow-2xl overflow-hidden relative">
        
        <!-- Watermark -->
        <div class="watermark">{{ strtoupper($rental->status === 'returning' ? 'DELIVERED' : ($rental->status === 'completed' ? 'DONE' : 'PAID')) }}</div>

        <!-- Header -->
        <div class="p-10 lg:p-14 border-b border-gray-100 flex justify-between items-start relative z-10">
            <div>
                <h1 class="text-3xl font-black tracking-tight mb-1">NEON PLAY</h1>
                <p class="text-[10px] font-bold text-gray-400 tracking-widest uppercase mb-4">PREMIUM CONSOLE RENTALS</p>
                <p class="text-[9px] text-gray-500 uppercase leading-relaxed">Jakarta, Indonesia</p>
            </div>
            <div class="text-right">
                <h2 class="text-2xl font-black text-gray-200 mb-2">RECEIPT</h2>
                <div class="text-[9px] font-bold uppercase space-y-1">
                    <p><span class="text-gray-400">Order ID:</span> #PS{{ str_pad($rental->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p><span class="text-gray-400">Date:</span> {{ $rental->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="p-10 lg:p-14 space-y-10 relative z-10">
            
            <!-- Customer Details -->
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                <h3 class="text-[9px] font-black text-gray-400 tracking-widest uppercase mb-4">CUSTOMER DETAILS</h3>
                <div class="space-y-1">
                    <p class="font-bold text-lg">{{ $rental->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $rental->user->email }}</p>
                </div>
            </div>

            <!-- Item Table -->
            <div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[9px] font-black text-gray-400 tracking-widest uppercase border-b border-gray-100 pb-4">
                            <th class="pb-4">ITEM DESCRIPTION</th>
                            <th class="pb-4 text-center">QTY</th>
                            <th class="pb-4 text-right">AMOUNT</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-bold">
                        <tr class="border-b border-gray-50">
                            <td class="py-6">
                                {{ $rental->product ? strtoupper($rental->product->name) : 'CONSOLE RENTAL' }}
                                <span class="block text-[10px] text-gray-400 font-medium mt-1">{{ $rental->duration }} RENTAL</span>
                            </td>
                            <td class="py-6 text-center">1</td>
                            <td class="py-6 text-right">Rp {{ number_format($rental->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Summary -->
            <div class="flex justify-between items-end">
                <div class="flex items-center gap-3 bg-green-50 text-green-700 px-5 py-4 rounded-2xl border border-green-100">
                    <div class="bg-green-500 text-white p-1 rounded-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="text-[9px] font-black tracking-widest uppercase">{{ $rental->status === 'returning' ? 'ITEM DELIVERED' : ($rental->status === 'completed' ? 'RENTAL COMPLETED' : 'PAYMENT VERIFIED') }}</p>
                        <p class="text-[10px] font-medium opacity-80">{{ $rental->status === 'returning' ? 'Handed over to courier/admin via' : ($rental->status === 'completed' ? 'Fully finalized via' : 'Paid securely via') }} {{ strtoupper($rental->payment_method) }}</p>
                    </div>
                </div>
                <div class="w-1/2 space-y-3">
                    <div class="flex justify-between text-[10px] font-bold text-gray-400 uppercase">
                        <span>SUBTOTAL</span>
                        <span>Rp {{ number_format($rental->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[10px] font-bold text-gray-400 uppercase">
                        <span>DELIVERY</span>
                        <span>Rp {{ number_format($rental->delivery_fee, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[10px] font-bold text-gray-400 uppercase">
                        <span>TAX (10%)</span>
                        <span>Rp {{ number_format($rental->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-end border-t border-gray-100 pt-4">
                        <span class="text-xs font-black uppercase">TOTAL</span>
                        <span class="text-2xl font-black">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 p-8 text-center">
            <p class="text-[9px] font-bold text-gray-400 tracking-[0.2em] uppercase">THANK YOU FOR CHOOSING NEON PLAY</p>
        </div>
    </div>

    <!-- Actions -->
    <div class="no-print flex gap-4 mt-10">
        <button onclick="window.print()" class="bg-white text-black px-10 py-4 rounded-xl font-black text-[10px] tracking-widest uppercase flex items-center gap-2 hover:bg-gray-100 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            PRINT
        </button>
        <a href="{{ route('order.thankyou', $rental->id) }}" class="bg-white/5 border border-white/10 text-white px-10 py-4 rounded-xl font-black text-[10px] tracking-widest uppercase flex items-center gap-2 hover:bg-white/10 transition-all">
            NEXT >
        </a>
    </div>

</body>
</html>
