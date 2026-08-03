@extends('layouts.app')

@section('title', 'SchoolHub - Detail Program')

@section('content')
<div class="pt-32 pb-24 overflow-hidden min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 detail-fade-in opacity-0">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-amber-600 font-semibold transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Program Keahlian</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <div class="lg:col-span-5 relative detail-slide-up opacity-0">
                <div class="relative w-full rounded-3xl overflow-hidden bg-slate-900 shadow-2xl border border-slate-200/50 aspect-square md:aspect-[4/5] group">
                    
                    <img src="{{ asset('storage/' . $program->image) }}" 
                         alt="{{ $program->name }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-in-out">
                    
                    <div class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-slate-900/70 to-transparent pointer-events-none"></div>

                    <div class="absolute top-6 left-6">
                        <span class="inline-block bg-amber-500 text-slate-950 font-black text-sm px-4 py-2 rounded-xl uppercase tracking-widest shadow-lg shadow-amber-500/30">
                            {{ $program->code }}
                        </span>
                    </div>

                    <div class="absolute top-6 right-6">
                        @if($program->status == 1)
                            <span class="inline-flex items-center gap-2 bg-slate-900/80 border border-emerald-500/30 text-emerald-400 font-bold text-xs px-4 py-2 rounded-xl backdrop-blur-md shadow-lg">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                Pendaftaran Buka
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 bg-slate-900/80 border border-rose-500/30 text-rose-400 font-bold text-xs px-4 py-2 rounded-xl backdrop-blur-md shadow-lg">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                Kuota Penuh
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-amber-500/10 rounded-full blur-3xl pointer-events-none z-[-1]"></div>
            </div>


            <div class="lg:col-span-7 flex flex-col justify-center detail-slide-left opacity-0 lg:pl-6">
                
                <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6">
                    {{ $program->name }}
                </h1>
                
                <div class="w-20 h-1.5 bg-amber-500 rounded-full mb-8"></div>

                <div class="prose prose-lg prose-slate text-slate-600 leading-relaxed max-w-none mb-10">
                    <p>
                        {{ $program->description }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 mt-auto pt-8 border-t border-slate-200">
                    @if($program->status == 1)
                        <a href="#" class="px-8 py-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-center transition shadow-xl shadow-slate-900/20 flex items-center justify-center gap-2">
                            <span>Daftar Sekarang</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @else
                        <button disabled class="px-8 py-4 rounded-xl bg-slate-200 text-slate-500 font-bold text-center cursor-not-allowed">
                            Pendaftaran Ditutup
                        </button>
                    @endif
                    
                    <a href="#" class="px-8 py-4 rounded-xl bg-white hover:bg-slate-50 text-slate-900 font-bold border-2 border-slate-200 text-center transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span>Tanya Konselor</span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection