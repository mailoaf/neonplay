<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Neon Play</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        darkBg: '#0b0b0f',
                        cardBg: '#121217',
                        inputBg: '#18181e',
                        neonPurple: '#8a2be2',
                        neonCyan: '#00e5ff',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-darkBg text-white h-screen w-full overflow-hidden relative selection:bg-neonPurple selection:text-white">

    <div class="absolute top-[20%] left-[10%] w-[600px] h-[600px] bg-purple-600/20 rounded-full blur-[150px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-5%] w-[500px] h-[500px] bg-cyan-600/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="relative z-10 flex h-full max-w-[1400px] mx-auto px-6 md:px-16">
        
        <div class="hidden md:flex flex-col justify-center w-1/2 pr-10">
            <div class="flex items-center gap-2 border border-gray-700/60 bg-gray-900/40 rounded-full px-4 py-1.5 w-fit mb-6">
                <svg class="w-3 h-3 text-neonCyan" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"></path></svg>
                <span class="text-xs font-semibold tracking-wider text-gray-300">NEON-PLAY</span>
            </div>

            <h1 class="text-[64px] font-extrabold leading-[1.1] tracking-tight">
                JOIN <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-neonCyan to-neonPurple uppercase">THE NETWORK</span> <br>
                TODAY.
            </h1>

            <p class="text-gray-400 mt-6 max-w-[420px] text-sm leading-relaxed">
                Create an account to experience the ultimate gaming weekend. Premium PlayStation consoles await.
            </p>
        </div>

        <div class="w-full md:w-1/2 flex items-center justify-center lg:justify-end">
            <div class="bg-cardBg/80 backdrop-blur-xl border border-gray-800 rounded-3xl p-10 w-full max-w-[450px] shadow-2xl relative" x-data="{ showPassword: false }">
                
                <div class="mx-auto w-16 h-16 bg-[#1a1a24] border border-gray-700/50 rounded-2xl flex items-center justify-center mb-6 relative">
                    <div class="absolute inset-0 rounded-2xl border border-neonCyan/30 mix-blend-overlay"></div>
                    <svg class="w-8 h-8 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4v-2m-2-2h4"></path></svg>
                </div>

                <h2 class="text-2xl font-bold text-center tracking-wide uppercase">CREATE ACCOUNT</h2>
                <div class="flex justify-center items-center gap-1.5 mt-2 mb-8 text-gray-400 text-xs italic">
                    <svg class="w-3 h-3 text-neonPurple" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"></path></svg>
                    <span>Register to start renting</span>
                </div>

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-500/20 border border-red-500/50 rounded-lg">
                        <ul class="text-[10px] text-red-400 list-none text-center font-bold uppercase">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" autocomplete="off">
                    @csrf
                    
                    <div class="relative mb-4">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="FULL NAME" autocomplete="off"
                            class="w-full bg-inputBg border border-gray-800 text-sm text-white rounded-xl py-3.5 pl-12 pr-4 focus:outline-none focus:border-neonPurple focus:ring-1 focus:ring-neonPurple transition-all placeholder-gray-600">
                    </div>

                    <div class="relative mb-4">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="INPUT GMAIL" autocomplete="off"
                            class="w-full bg-inputBg border border-gray-800 text-sm text-white rounded-xl py-3.5 pl-12 pr-4 focus:outline-none focus:border-neonPurple focus:ring-1 focus:ring-neonPurple transition-all placeholder-gray-600">
                    </div>

                    <div class="relative mb-4">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required placeholder="INPUT PASSWORD" autocomplete="off"
                            class="w-full bg-inputBg border border-gray-800 text-sm text-white rounded-xl py-3.5 pl-12 pr-12 focus:outline-none focus:border-neonPurple focus:ring-1 focus:ring-neonPurple transition-all placeholder-gray-600">
                        
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-600 hover:text-neonCyan transition-colors">
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>
                        </button>
                    </div>

                    <div class="relative mb-6">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required placeholder="CONFIRM PASSWORD" autocomplete="off"
                            class="w-full bg-inputBg border border-gray-800 text-sm text-white rounded-xl py-3.5 pl-12 pr-12 focus:outline-none focus:border-neonPurple focus:ring-1 focus:ring-neonPurple transition-all placeholder-gray-600">
                    </div>

                    <input type="hidden" name="role" value="user">

                    <button type="submit" class="w-full bg-[#7000FF] hover:bg-[#5b00e5] text-white font-black text-xs py-4 rounded-xl transition-all shadow-[0_0_20px_rgba(112,0,255,0.4)] tracking-[0.2em] uppercase">
                        INITIALIZE REGISTER
                    </button>

                    <div class="text-center mt-8 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                        Already in the network? 
                        <a href="{{ route('login') }}" class="text-neonCyan font-black hover:underline ml-1">LOGIN NOW</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>