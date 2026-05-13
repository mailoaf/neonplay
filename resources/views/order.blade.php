<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        darkBg: '#0b0b0f',
                        cardBg: '#101015',
                        inputBg: '#15151b',
                        neonPurple: '#8a2be2',
                        neonCyan: '#00e5ff',
                    }
                }
            }
        }
    </script>
    <style>
        .glow-text-cyan { text-shadow: 0 0 15px rgba(0, 229, 255, 0.6), 0 0 30px rgba(0, 229, 255, 0.4); }
        .glow-btn-cyan { box-shadow: 0 0 20px rgba(0, 229, 255, 0.4); }
        .glow-panel-cyan { box-shadow: 0 0 40px rgba(0, 229, 255, 0.05); }
    </style>
</head>
<body class="bg-darkBg text-white min-h-screen w-full relative selection:bg-neonCyan selection:text-black p-6 md:p-10">

    <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-cyan-600/10 rounded-full blur-[150px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] left-[-5%] w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[150px] pointer-events-none z-0"></div>

    <div class="relative z-10 max-w-[1300px] mx-auto"
         x-data="{
             deliveryType: 'pickup',
             deliveryFee: 0,
             basePrice: {{ $rental->product->price_per_day }},
             duration: '{{ $rental->duration }}',
             
             getSubtotal() { 
                const multipliers = { '12h': 0.6, '24h': 1, '3d': 2.5, '1w': 5 };
                return this.basePrice * (multipliers[this.duration] || 1);
             },
             getTotal() { return this.getSubtotal() + this.deliveryFee; },
             formatRupiah(number) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number).replace('Rp', 'Rp '); }
         }">
        
        <header class="mb-8 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-300">Cart</h1>
            
            <form action="{{ route('order.cancel', $rental->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 bg-[#1a1a24] hover:bg-gray-800 border border-gray-700/50 rounded-full px-5 py-2 text-xs font-semibold text-gray-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    CONTINUE BROWSING
                </button>
            </form>
        </header>

        <div class="flex flex-col lg:flex-row gap-8 items-start">
            
            <div class="w-full lg:w-2/3 space-y-8">
                
                <div class="bg-[#0e0e12] border border-gray-800/80 rounded-3xl p-6 lg:p-8">
                    <h2 class="flex items-center gap-2 text-white text-[11px] font-bold tracking-widest mb-6">
                        <svg class="w-3.5 h-3.5 text-neonPurple" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"></path></svg>
                        CURRENT RIG SETUP
                    </h2>
                    
                    <div class="bg-[#15151c] border border-gray-800 rounded-2xl p-4 flex flex-col sm:flex-row items-center gap-6 relative">
                        <div class="w-full sm:w-[180px] h-[100px] rounded-xl overflow-hidden flex-shrink-0 bg-black">
                            @if($rental->product->image)
                                <img src="{{ asset('storage/' . $rental->product->image) }}" class="w-full h-full object-cover opacity-90">
                            @else
                                <img src="https://images.unsplash.com/photo-1606813907291-d86efa9b94db?q=80&w=800" class="w-full h-full object-cover opacity-90">
                            @endif
                        </div>
                        <div class="flex-grow w-full">
                            <h3 class="text-lg font-bold text-white mb-3">{{ $rental->product->name }}</h3>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-1.5 bg-black/40 border border-gray-700/50 rounded-md px-3 py-1.5">
                                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-[10px] font-bold text-gray-300 tracking-wider uppercase">{{ str_replace(['h', 'd', 'w'], [' HOURS', ' DAYS', ' WEEK'], $rental->duration) }}</span>
                                </div>
                                <div class="text-xl font-bold text-neonCyan glow-text-cyan" x-text="formatRupiah(getSubtotal())"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-[#0e0e12] border border-gray-800/80 rounded-3xl p-6 lg:p-8">
                    
                    <h2 class="flex items-center gap-2 text-white text-[11px] font-bold tracking-widest mb-6 uppercase">
                        <svg class="w-4 h-4 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                        LOGISTICS & VERIFICATION
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-10">
                        <button @click="deliveryType = 'pickup'; deliveryFee = 0" 
                                :class="deliveryType === 'pickup' ? 'border-neonCyan bg-cyan-900/10' : 'border-gray-800 bg-[#15151c] hover:border-gray-600'"
                                class="rounded-2xl border p-6 flex flex-col items-center justify-center transition-all group">
                            <div :class="deliveryType === 'pickup' ? 'glow-btn-cyan text-neonCyan bg-cyan-900/40 border-cyan-500/50' : 'text-gray-500 bg-gray-900/50 border-gray-700'" class="p-3 rounded-full border mb-4 transition-all">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <h3 class="font-bold text-white text-sm mb-1 uppercase tracking-wide">STORE PICKUP</h3>
                            <p class="text-[10px] text-gray-500 uppercase tracking-widest">FREE • SAME DAY</p>
                        </button>

                        <button @click="deliveryType = 'delivery'; deliveryFee = 35000" 
                                :class="deliveryType === 'delivery' ? 'border-neonCyan bg-cyan-900/10' : 'border-gray-800 bg-[#15151c] hover:border-gray-600'"
                                class="rounded-2xl border p-6 flex flex-col items-center justify-center transition-all group">
                            <div :class="deliveryType === 'delivery' ? 'glow-btn-cyan text-neonCyan bg-cyan-900/40 border-cyan-500/50' : 'text-gray-500 bg-gray-900/50 border-gray-700'" class="p-3 rounded-full border mb-4 transition-all">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                            </div>
                            <h3 class="font-bold text-white text-sm mb-1 uppercase tracking-wide">HOME DELIVERY</h3>
                            <p class="text-[10px] text-gray-500 uppercase tracking-widest">+Rp 35.000 • NEXT DAY</p>
                        </button>
                    </div>

                    <div class="flex justify-between items-end mb-4 border-t border-gray-800/80 pt-8">
                        <h2 class="flex items-center gap-2 text-white text-[11px] font-bold tracking-widest uppercase">
                            <svg class="w-3.5 h-3.5 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            GUARANTEE VERIFICATION
                        </h2>
                        <span class="text-[9px] text-gray-600 font-bold uppercase tracking-widest">REQUIRED</span>
                    </div>

                    <form id="verificationForm" action="/verification/upload" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="rental_id" value="{{ $rental->id }}">
                        
                        <div id="dropZone" class="border-2 border-dashed border-purple-500/30 rounded-2xl bg-purple-900/5 hover:bg-purple-900/10 transition-colors p-10 flex flex-col items-center justify-center cursor-pointer relative overflow-hidden group">
                            <div class="absolute bottom-[-20%] right-[-10%] w-[150px] h-[150px] bg-cyan-500/20 blur-[50px] rounded-full"></div>
                            <div class="absolute top-[-20%] left-[-10%] w-[150px] h-[150px] bg-purple-500/20 blur-[50px] rounded-full"></div>
                            
                            <input type="file" id="fileInput" name="verification_file" class="hidden" accept="image/*">
                            
                            <svg class="w-8 h-8 text-white mb-3 group-hover:-translate-y-1 transition-transform relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            <p class="text-white text-xs font-semibold mb-1 tracking-wide relative z-10"><span class="font-bold text-neonCyan">Click to upload</span> or drag and drop</p>
                            <p class="text-[9px] text-gray-500 uppercase tracking-widest font-semibold relative z-10">VALID ID, KTP, OR DRIVER'S LICENSE</p>

                            <img id="imagePreview" src="" alt="Image Preview" class="absolute inset-0 w-full h-full object-cover hidden rounded-2xl z-20">
                            
                            <div id="uploadSuccess" class="absolute inset-0 bg-green-500/90 hidden items-center justify-center flex-col z-30 rounded-2xl backdrop-blur-sm">
                                <svg class="w-10 h-10 text-white mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span class="text-white font-bold text-sm tracking-widest">UPLOADED SUCCESSFULLY</span>
                            </div>
                        </div>
                    </form>

                    <p class="text-[8px] text-gray-600 mt-4 leading-relaxed tracking-wider">
                        Your ID is securely encrypted and held strictly as a guarantee during the rental period. It will be permanently wiped from our servers once the console is returned.
                    </p>
                </div>
            </div>

            <div class="w-full lg:w-1/3">
                <div class="bg-[#0b0b0e] border border-gray-800 rounded-3xl p-8 sticky top-10 glow-panel-cyan z-20">
                    <h2 class="text-white text-sm font-black tracking-widest uppercase mb-8 border-b border-gray-800 pb-4">
                        ORDER SUMMARY
                    </h2>

                    <div class="space-y-4 text-xs font-semibold text-gray-400 tracking-wide mb-8">
                        <div class="flex justify-between items-center">
                            <span>SUBTOTAL (1 ITEM)</span>
                            <span class="text-white" x-text="formatRupiah(getSubtotal())"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>DELIVERY FEE</span>
                            <span class="text-white" x-text="deliveryFee === 0 ? 'Free' : formatRupiah(deliveryFee)"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>DEPOSIT GUARANTEE</span>
                            <span class="text-neonCyan" id="depositStatus">Pending Upload</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-800 pt-6 mb-8 flex justify-between items-end">
                        <span class="text-[10px] text-gray-500 font-bold tracking-widest uppercase mb-1">TOTAL AMOUNT</span>
                        <span class="text-3xl font-black text-neonCyan glow-text-cyan" x-text="formatRupiah(getTotal())"></span>
                    </div>

                    <form action="/checkout/{{ $rental->id }}" method="POST">
                        @csrf
                        <input type="hidden" name="delivery_type" :value="deliveryType">
                        <input type="hidden" name="delivery_fee" :value="deliveryFee">
                        <input type="hidden" name="final_total" :value="getTotal()">

                        <button type="button" id="btnCheckout" onclick="alert('Please upload your ID verification first!')" class="block w-full bg-gray-700 text-gray-400 font-black text-sm py-4 rounded-xl text-center uppercase tracking-wider transition-all mb-6 cursor-not-allowed">
                            PROCEED TO PAYMENT >
                        </button>
                    </form>

                    <div class="flex items-center justify-center gap-3 text-[8px] text-gray-500 font-bold uppercase tracking-widest">
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            256-BIT ENCRYPTED
                        </span>
                        <span>•</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            INSTANT PROCESSING
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const form = document.getElementById('verificationForm');
        const imagePreview = document.getElementById('imagePreview');
        const uploadSuccess = document.getElementById('uploadSuccess');
        const depositStatus = document.getElementById('depositStatus');
        const btnCheckout = document.getElementById('btnCheckout');

        // Klik untuk memilih file
        dropZone.addEventListener('click', () => fileInput.click());

        // Saat file dipilih
        fileInput.addEventListener('change', () => uploadFile(fileInput.files[0]));

        // Efek visual saat Drag
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('bg-purple-900/20', 'border-neonCyan');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('bg-purple-900/20', 'border-neonCyan');
        });

        // Saat file di-drop
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('bg-purple-900/20', 'border-neonCyan');
            const file = e.dataTransfer.files[0];
            uploadFile(file);
        });

        // Fungsi Upload Asynchronous
        async function uploadFile(file) {
            if (!file || !file.type.startsWith('image/')) {
                alert('Silakan upload file berupa gambar (JPG/PNG).');
                return;
            }

            // Tampilkan pratinjau gambar
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);

            // Siapkan form data
            const formData = new FormData();
            formData.append('verification_file', file);
            formData.append('rental_id', '{{ $rental->id }}');
            formData.append('_token', '{{ csrf_token() }}');

            try {
                // Ganti tulisan jadi loading
                depositStatus.innerText = 'Uploading...';
                
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' },
                });

                const result = await response.json();

                if (response.ok) {
                    // Berhasil! Tampilkan layar hijau sukses
                    uploadSuccess.classList.remove('hidden');
                    uploadSuccess.classList.add('flex');
                    depositStatus.innerText = 'Verified via ID';
                    
                    // Aktifkan tombol Checkout
                    btnCheckout.classList.remove('bg-gray-700', 'text-gray-400', 'cursor-not-allowed');
                    btnCheckout.classList.add('bg-neonCyan', 'hover:bg-[#00cce5]', 'text-black', 'glow-btn-cyan');
                    btnCheckout.onclick = null; // Hapus alert
                    btnCheckout.type = "submit"; // Jadikan tombol submit betulan
                } else {
                    alert('Gagal mengunggah file: ' + (result.error || 'Cek ukuran/format file.'));
                    imagePreview.classList.add('hidden');
                    depositStatus.innerText = 'Upload Failed';
                }
            } catch (error) {
                alert('Terjadi kesalahan jaringan.');
                imagePreview.classList.add('hidden');
                depositStatus.innerText = 'Network Error';
            }
        }
    </script>
</body>
</html>