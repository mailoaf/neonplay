<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Instructions - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
        .glow-purple { box-shadow: 0 0 40px rgba(168, 85, 247, 0.2); }
        .bg-gradient-purple { background: linear-gradient(135deg, #a855f7 0%, #7e22ce 100%); }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <div class="fixed top-[-10%] left-[-10%] w-[600px] h-[600px] bg-purple-600/5 rounded-full blur-[150px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-cyan-600/5 rounded-full blur-[150px] pointer-events-none z-0"></div>

    <div class="relative z-10 w-full max-w-[500px]">
        
        <header class="text-center mb-10">
            <h1 class="text-2xl font-black tracking-[0.2em] italic uppercase mb-2">PAYMENT <span class="text-neonPurple">PENDING</span></h1>
            <p class="text-[10px] text-gray-500 font-bold tracking-widest uppercase">PLEASE COMPLETE YOUR TRANSACTION</p>
        </header>

        <div class="bg-cardBg border border-white/5 rounded-[40px] p-10 shadow-2xl relative overflow-hidden text-center">
            
            <div class="mb-8">
                <p class="text-[10px] text-gray-400 font-bold tracking-widest uppercase mb-4">SELECTED METHOD</p>
                <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 rounded-full px-6 py-2">
                    <span class="text-neonCyan font-black text-xs uppercase">{{ $data['payment_method'] }}</span>
                </div>
            </div>

            <div class="mb-10 bg-white p-6 rounded-3xl inline-block glow-purple">
                @if($data['payment_method'] === 'qris')
                    <!-- QRIS Placeholder -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=NeonPlay-Payment-{{ $rental->id }}" alt="QRIS Code" class="w-[200px] h-[200px] mx-auto">
                    <p class="text-black font-black text-[10px] mt-4 tracking-widest">SCAN TO PAY</p>
                @elseif($data['payment_method'] === 'bank')
                    <div class="text-black py-4">
                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-2">BANK VIRTUAL ACCOUNT</p>
                        <p class="text-2xl font-black tracking-widest">8839 0812 3456 78</p>
                        <p class="text-[10px] font-bold text-gray-500 uppercase mt-2">BCA - NEON PLAY RENTALS</p>
                    </div>
                @else
                    <div class="text-black py-4">
                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-2">E-WALLET NUMBER</p>
                        <p class="text-2xl font-black tracking-widest">0812-3456-7890</p>
                        <p class="text-[10px] font-bold text-gray-500 uppercase mt-2">OVO / GO-PAY / DANA</p>
                    </div>
                @endif
            </div>

            <div class="mb-10">
                <p class="text-gray-400 text-xs font-medium mb-1">Total Amount to Pay</p>
                <p class="text-3xl font-black text-white italic">Rp {{ number_format($data['final_amount'], 0, ',', '.') }}</p>
            </div>

            <form action="{{ route('checkout.confirm', $rental->id) }}" method="POST">
                @csrf
                <input type="hidden" name="subtotal" value="{{ $data['subtotal'] }}">
                <input type="hidden" name="delivery_fee" value="{{ $data['delivery_fee'] }}">
                <input type="hidden" name="tax" value="{{ $data['tax'] }}">
                <input type="hidden" name="final_amount" value="{{ $data['final_amount'] }}">
                <input type="hidden" name="payment_method" value="{{ $data['payment_method'] }}">

                <button type="submit" class="w-full bg-gradient-purple py-5 rounded-2xl font-black text-sm tracking-[0.2em] uppercase glow-purple hover:scale-[1.02] active:scale-[0.98] transition-all">
                    I HAVE PAID, NEXT >
                </button>
            </form>

            <p class="text-[8px] text-gray-600 mt-8 uppercase font-bold tracking-widest">
                AUTOMATICALLY VERIFIED IN 1-3 MINUTES
            </p>

        </div>

    </div>

</body>
</html>
