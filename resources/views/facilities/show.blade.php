@extends('layouts.app')

@section('title', 'SchoolHub - Detail Fasilitas')

@section('content')
<div class="pt-28 pb-24 overflow-hidden min-h-screen bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 detail-fade-in opacity-0">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-amber-600 font-semibold transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Daftar Fasilitas</span>
            </a>
        </div>

        <div class="relative w-full h-[50vh] min-h-[400px] md:h-[65vh] rounded-[2.5rem] overflow-hidden shadow-2xl border border-slate-200/50 mb-16 group facility-hero opacity-0">
            
            <img src="{{ asset('storage/' . $facility->image) }}" 
                 alt="{{ $facility->name }}" 
                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                 id="hero-img">
            
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/40 to-transparent"></div>

            <div class="absolute bottom-0 left-0 w-full p-8 md:p-14 z-10 facility-title-slide">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-1.5 bg-amber-500 rounded-full"></div>
                    <span class="text-amber-400 font-bold tracking-widest text-sm uppercase drop-shadow-md">
                        Ruang Eksplorasi
                    </span>
                </div>
                <h1 class="text-4xl sm:text-5xl md:text-7xl font-black text-white leading-tight drop-shadow-xl">
                    {{ $facility->name }}
                </h1>
            </div>

            <div class="absolute top-8 right-8 w-24 h-24 border border-white/20 rounded-full flex items-center justify-center backdrop-blur-sm bg-white/5">
                <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </div>
        </div>

        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-12 md:gap-16 items-start relative facility-content opacity-0">
            
            <div class="absolute -top-10 -right-10 text-[12rem] font-black text-slate-100 -z-10 select-none hidden md:block">
                #
            </div>

            <div class="md:col-span-4 relative">
                <div class="md:sticky md:top-32 bg-white rounded-3xl p-8 shadow-xl border border-slate-200 flex flex-col items-center text-center">
                    
                    <div class="w-20 h-20 bg-amber-500/10 border border-amber-500/20 rounded-2xl flex items-center justify-center text-amber-500 mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Info Ruangan</h3>
                    <p class="text-slate-500 text-sm mb-6">Fasilitas utama yang didesain untuk kenyamanan, fokus, dan kolaborasi siswa.</p>
                    
                    <div class="w-full h-px bg-slate-200 mb-6"></div>
                    
                    <a href="#" class="w-full py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm transition shadow-lg shadow-slate-900/20">
                        Lihat Jadwal Penggunaan
                    </a>
                </div>
            </div>

            <div class="md:col-span-8">
                
                <h2 class="text-2xl font-bold text-slate-900 mb-6">
                    Mengenai Fasilitas Ini
                </h2>

                <div class="prose prose-lg prose-slate text-slate-600 leading-relaxed max-w-none">
                    <p class="text-xl text-slate-700 font-medium leading-relaxed mb-10">
                        {{ $facility->description }}
                    </p>
                    
                    <h3 class="text-lg font-bold text-slate-900 mt-12 mb-6 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-amber-500/20 text-amber-600 flex items-center justify-center">✨</span>
                        Keunggulan Fasilitas
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="p-6 rounded-2xl border border-slate-200 bg-white hover:border-amber-500 hover:shadow-md transition duration-300">
                            <h4 class="font-bold text-slate-900 mb-2 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Standar Industri
                            </h4>
                            <p class="text-sm text-slate-500">Peralatan dan tata ruang yang telah disesuaikan langsung dengan standar dunia kerja modern.</p>
                        </div>
                        <div class="p-6 rounded-2xl border border-slate-200 bg-white hover:border-amber-500 hover:shadow-md transition duration-300">
                            <h4 class="font-bold text-slate-900 mb-2 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Akses Kolaboratif
                            </h4>
                            <p class="text-sm text-slate-500">Mendukung kegiatan tim dan diskusi terbuka bagi siswa untuk menyelesaikan proyek akhir.</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection