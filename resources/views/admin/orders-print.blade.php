<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Income Report - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        @media print {
            .no-print { display: none; }
            body { background: white !important; color: black !important; padding: 0 !important; }
            .print-container { width: 100% !important; max-width: 100% !important; margin: 0 !important; padding: 20mm !important; border: none !important; shadow: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-10 rounded-2xl shadow-sm print-container">
        <!-- Header -->
        <div class="flex justify-between items-center border-b-2 border-gray-100 pb-8 mb-8">
            <div>
                <h1 class="text-2xl font-black uppercase tracking-tighter">NEON <span class="text-purple-600">PLAY</span></h1>
                <p class="text-[10px] text-gray-500 font-bold tracking-widest uppercase">Income Report & Financial Summary</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold text-gray-400 uppercase">Generated On</p>
                <p class="text-sm font-bold text-gray-900">{{ date('d M Y, H:i') }}</p>
            </div>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-3 gap-8 mb-10">
            <div class="border-l-4 border-purple-600 pl-4 bg-purple-50/30 py-4 rounded-r-xl">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Income</p>
                <p class="text-2xl font-bold text-purple-700">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            </div>
            <div class="border-l-4 border-blue-500 pl-4 bg-blue-50/30 py-4 rounded-r-xl">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Active Orders</p>
                <p class="text-xl font-bold text-blue-700">Rp {{ number_format($activeIncome, 0, ',', '.') }}</p>
            </div>
            <div class="border-l-4 border-green-500 pl-4 bg-green-50/30 py-4 rounded-r-xl">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Completed Orders</p>
                <p class="text-xl font-bold text-green-700">Rp {{ number_format($completedIncome, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Filters Info -->
        @if(request('search') || (request('status') && request('status') != 'all'))
        <div class="bg-gray-50 p-4 rounded-xl mb-8 flex flex-wrap gap-x-8 gap-y-2 text-[10px] font-bold text-gray-500 uppercase border border-gray-100">
            <span class="text-gray-400">Report Filters:</span>
            @if(request('search')) <span>Search: <span class="text-gray-900">"{{ request('search') }}"</span></span> @endif
            @if(request('status') && request('status') != 'all') <span>Status: <span class="text-gray-900">{{ strtoupper(request('status')) }}</span></span> @endif
        </div>
        @endif

        <!-- Table -->
        <div class="overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                        <th class="py-4">Order ID</th>
                        <th class="py-4">Customer</th>
                        <th class="py-4">Product</th>
                        <th class="py-4">Date</th>
                        <th class="py-4 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="text-xs divide-y divide-gray-50">
                    @forelse($orders as $order)
                    <tr>
                        <td class="py-4 font-bold text-purple-600">#ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 font-bold uppercase text-gray-900">{{ $order->user->name }}</td>
                        <td class="py-4 text-gray-600 uppercase">{{ $order->product ? $order->product->name : '-' }}</td>
                        <td class="py-4 text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="py-4 text-right font-black text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-gray-400 uppercase font-bold tracking-widest">No transactions found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="mt-20 pt-8 border-t border-gray-100 flex justify-between items-center text-[9px] font-bold text-gray-400 uppercase tracking-[0.2em]">
            <p>&copy; {{ date('Y') }} NEON PLAY RENTAL SYSTEM</p>
            <p>Page 1 of 1</p>
        </div>

        <div class="mt-12 text-center no-print">
            <button onclick="window.print()" class="bg-purple-600 text-white px-10 py-4 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-purple-700 hover:shadow-lg hover:shadow-purple-500/20 transition-all">
                Print This Report
            </button>
        </div>
    </div>
</body>
</html>
