<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Neon Play</title>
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
                PLAY <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-neonCyan to-neonPurple uppercase">WITHOUT</span> <br>
                LIMITS.
            </h1>

            <p class="text-gray-400 mt-6 max-w-[420px] text-sm leading-relaxed">
                Experience the ultimate gaming weekend. Premium PlayStation consoles delivered straight to your setup.
            </p>
        </div>

        <div class="w-full md:w-1/2 flex items-center justify-center lg:justify-end">
            <div class="bg-cardBg/80 backdrop-blur-xl border border-gray-800 rounded-3xl p-10 w-full max-w-[450px] shadow-2xl relative" x-data="{ showPassword: false }">
                
                <div class="mx-auto w-16 h-16 bg-[#1a1a24] border border-gray-700/50 rounded-2xl flex items-center justify-center mb-6 relative">
                    <div class="absolute inset-0 rounded-2xl border border-neonCyan/30 mix-blend-overlay"></div>
                    <svg class="w-8 h-8 text-neonCyan" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4v-2m-2-2h4"></path></svg>
                </div>

                <h2 class="text-2xl font-bold text-center tracking-wide uppercase">WELCOME BACK</h2>
                <div class="flex justify-center items-center gap-1.5 mt-2 mb-8 text-gray-400 text-xs italic">
                    <svg class="w-3 h-3 text-neonPurple" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"></path></svg>
                    <span>Level up your gaming weekend</span>
                </div>

                <form action="{{ route('login') }}" method="POST" autocomplete="off">
                    @csrf 
                    
                    <!-- Anti-Autocomplete Dummy Fields -->
                    <input type="text" name="dummy_email" class="hidden" autocomplete="off">
                    <input type="password" name="dummy_password" class="hidden" autocomplete="off">
                    <div class="relative mb-5">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="email" name="email" id="email" required placeholder="INPUT GMAIL" autocomplete="off"
                            readonly onfocus="this.removeAttribute('readonly');"
                            class="w-full bg-inputBg border border-gray-800 text-sm text-white rounded-xl py-3.5 pl-12 pr-4 focus:outline-none focus:border-neonPurple focus:ring-1 focus:ring-neonPurple transition-all placeholder-gray-600">
                    </div>

                    <div class="relative mb-4">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required placeholder="INPUT PASSWORD" autocomplete="new-password"
                            readonly onfocus="this.removeAttribute('readonly');"
                            class="w-full bg-inputBg border border-gray-800 text-sm text-white rounded-xl py-3.5 pl-12 pr-12 focus:outline-none focus:border-neonPurple focus:ring-1 focus:ring-neonPurple transition-all placeholder-gray-600">
                        
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-600 hover:text-neonCyan transition-colors">
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>
                        </button>
                    </div>

                    <div class="text-right mb-6">
                        <a href="#" class="text-[11px] text-gray-500 hover:text-white transition-colors uppercase italic font-bold">Forgot Access Code?</a>
                    </div>

                    <button type="submit" class="w-full bg-[#7000FF] hover:bg-[#5b00e5] text-white font-black text-xs py-4 rounded-xl transition-all shadow-[0_0_20px_rgba(112,0,255,0.4)] tracking-[0.2em] uppercase">
                        INITIALIZE LOGIN
                    </button>

                    <div class="flex items-center my-6">
                        <div class="flex-grow border-t border-gray-800"></div>
                        <span class="mx-4 text-[10px] tracking-widest text-gray-600 font-black uppercase">OR QUICK SYNC</span>
                        <div class="flex-grow border-t border-gray-800"></div>
                    </div>

                    <button type="button" class="w-full flex items-center justify-center gap-3 bg-transparent border border-gray-800 hover:bg-gray-800/50 text-white text-[10px] font-black py-4 rounded-xl transition-all uppercase tracking-widest">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        Sync with Google
                    </button>

                    <div class="text-center mt-8 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                        New to the network? 
                        <a href="{{ route('register') }}" class="text-neonCyan font-black hover:underline ml-1">SIGN UP NOW</a>
                    </div>

                    <div class="text-center mt-6">
                        <a href="/" class="text-[10px] font-bold text-gray-600 hover:text-neonCyan tracking-[0.2em] uppercase transition-all flex items-center justify-center gap-2">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            BACK TO PORTAL CHOICE
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>