<header class="fixed top-0 inset-x-0 z-50 pt-4 px-4 sm:px-6 lg:px-8 pointer-events-none">
    <nav class="max-w-7xl mx-auto bg-slate-900/80 backdrop-blur-md border border-slate-700/50 rounded-2xl px-5 sm:px-6 py-3.5 shadow-xl transition-all duration-300 pointer-events-auto">
        <div class="flex items-center justify-between">
            
            <a href="/" class="text-2xl font-black tracking-tight text-white flex items-center gap-2">
                <span class="w-3 h-3 bg-amber-400 rounded-full inline-block"></span>
                School<span class="text-amber-400">Hub</span>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="/" class="text-amber-400 transition font-semibold">Beranda</a>
                <a href="{{ route('about') }}" class="text-slate-300 hover:text-white transition">About Us</a>
                <a href="#" class="text-slate-300 hover:text-white transition">Guru</a>
                <a href="#" class="text-slate-300 hover:text-white transition">Fasilitas</a>
                <a href="#berita" class="text-slate-300 hover:text-white transition">Blog</a>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold px-5 py-2.5 rounded-xl text-sm transition duration-200 shadow-md shadow-amber-400/10">
                    Management
                </a>
            </div>

            <div class="md:hidden flex items-center">
                <button type="button" class="text-slate-300 hover:text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

        </div>
    </nav>
</header>