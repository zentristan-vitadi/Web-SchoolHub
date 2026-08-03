@extends('layouts.app')

@section('title', 'SchoolHub - Beranda')

@section('content')

<section class="relative bg-slate-900 text-white pt-32 pb-24 lg:pt-40 lg:pb-32 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-7">
                <span class="inline-block py-1 px-3 rounded-full bg-blue-800/60 text-amber-400 text-sm font-semibold mb-4 border border-blue-700">
                    Selamat Datang di SchoolHub
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6">
                    Membangun Generasi Unggul & <span class="text-amber-400">Berprestasi</span>
                </h1>

                <p class="text-lg sm:text-xl text-slate-300 mb-8 leading-relaxed">
                    Wadah informasi resmi sekolah, program keahlian, hingga kreativitas siswa dalam satu platform terintegrasi.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="#program" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold px-6 py-3 rounded-lg transition duration-200 shadow-lg shadow-amber-400/20">
                        Lihat Program Keahlian
                    </a>
                    <a href="#berita" class="bg-slate-800 hover:bg-slate-700 text-white font-medium px-6 py-3 rounded-lg border border-slate-700 transition duration-200">
                        Baca Artikel Terbaru
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative h-72 sm:h-96 w-full flex items-center justify-center">

                <div class="absolute w-64 h-64 bg-blue-600/10 rounded-full blur-2xl pointer-events-none"></div>

                <div class="badge badge1 absolute top-6 left-4 sm:left-8 flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-pointer" style="color: rgb(0, 189, 125);"></i>
                    <span class="bg-emerald-500 text-slate-950 font-bold text-xs sm:text-sm px-3.5 py-1.5 rounded-full shadow-lg shadow-emerald-500/20 border border-emerald-300/40">
                        RPL Sukses
                    </span>
                </div>

                <div class="badge badge2 absolute top-1/2 right-2 sm:right-6 -translate-y-1/2 flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-pointer" style="color: rgb(22, 93, 252);"></i>
                    <span class="bg-blue-600 text-white font-bold text-xs sm:text-sm px-3.5 py-1.5 rounded-full shadow-lg shadow-blue-600/20 border border-blue-400/40">
                        TKJ Expert
                    </span>
                </div>

                <div class="badge badge3 absolute bottom-6 left-12 sm:left-16 flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-pointer" style="color: rgb(255, 33, 87);"></i>
                    <span class="bg-rose-500 text-white font-bold text-xs sm:text-sm px-3.5 py-1.5 rounded-full shadow-lg shadow-rose-500/20 border border-rose-300/40">
                        Karya DKV
                    </span>
                </div>

            </div>

        </div>

    </div>

    <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-b from-transparent to-slate-50 pointer-events-none"></div>
</section>

<section class="bg-transparent py-12 border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="p-4">
                <p class="text-3xl sm:text-4xl font-extrabold text-blue-800">1,200+</p>
                <p class="text-sm font-medium text-slate-500 mt-1">Peserta Didik</p>
            </div>
            <div class="p-4">
                <p class="text-3xl sm:text-4xl font-extrabold text-blue-800">85+</p>
                <p class="text-sm font-medium text-slate-500 mt-1">Guru & Staf</p>
            </div>
            <div class="p-4">
                <p class="text-3xl sm:text-4xl font-extrabold text-blue-800">24</p>
                <p class="text-sm font-medium text-slate-500 mt-1">Fasilitas Sekolah</p>
            </div>
            <div class="p-4">
                <p class="text-3xl sm:text-4xl font-extrabold text-blue-800">100%</p>
                <p class="text-sm font-medium text-slate-500 mt-1">Terakreditasi A</p>
            </div>
        </div>
    </div>
</section>

<section id="program" class="py-24 bg-transparent overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="text-amber-600 font-bold tracking-wider text-sm uppercase">Pilihan Jurusan</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">Program Keahlian</h2>
                <p class="text-slate-600 mt-2">Pilihan jurusan kompetitif yang siap menghadapi dunia kerja digital.</p>
            </div>
            <a href="#" class="text-slate-900 font-bold hover:text-amber-600 mt-4 md:mt-0 inline-flex items-center gap-2 transition duration-200">
                <span>Lihat Semua Jurusan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8" id="program-grid">
            @foreach ($programs as $program)
            <div class="program-card bg-slate-900 rounded-3xl overflow-hidden shadow-xl border border-slate-800 flex flex-col justify-between group hover:border-amber-500/50 transition duration-300">
                <div>
                    <div class="relative h-52 w-full overflow-hidden bg-slate-800">
                        <img src="{{ asset('storage/' . $program->image) }}"
                            alt="{{ $program->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-80"></div>

                        <div class="absolute top-4 left-4 bg-amber-500 text-slate-950 font-black text-xs px-3 py-1.5 rounded-lg uppercase tracking-wider shadow-md">
                            {{ $program->code }}
                        </div>

                        <div class="absolute top-4 right-4">
                            @if($program->status == 1)
                            <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 font-semibold text-xs px-3 py-1 rounded-full backdrop-blur-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Aktif
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 bg-rose-500/20 border border-rose-500/30 text-rose-400 font-semibold text-xs px-3 py-1 rounded-full backdrop-blur-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                Tutup
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-amber-400 transition duration-200">
                            {{ $program->name }}
                        </h3>
                        <p class="text-slate-300 text-sm leading-relaxed line-clamp-3">
                            {{ $program->description }}
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 sm:px-8 sm:pb-8 pt-0">
                    <hr class="border-slate-800 mb-4">
                    <a href="{{ route('programs.show', $program->id) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-amber-400 hover:text-amber-300 transition">
                        <span>Pelajari Program</span>
                        <span class="text-lg leading-none">&rarr;</span>
                    </a>
                </div>

            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="facilities" class="py-24 bg-transparent overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="max-w-3xl mb-20">
            <span class="text-amber-600 font-bold tracking-wider text-sm uppercase">Infrastruktur Kampus</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">Fasilitas Berstandar Industri</h2>
            <p class="text-slate-600 mt-4">
                Ruang eksplorasi tanpa batas yang dirancang khusus untuk mendukung proses belajar mengajar yang inovatif dan kolaboratif.
            </p>
        </div>

        <div class="space-y-24" id="facilities-container">
            @foreach ($facilities as $facility)
            <div class="facility-row flex flex-col lg:flex-row {{ $loop->even ? 'lg:flex-row-reverse' : '' }} gap-12 lg:gap-20 items-center">

                <div class="w-full lg:w-1/2 facility-image">
                    <div class="relative rounded-3xl overflow-hidden aspect-[4/3] group shadow-2xl border border-slate-200">
                        <div class="absolute inset-0 bg-amber-500/20 translate-x-4 translate-y-4 rounded-3xl z-[-1] transition-transform duration-500 group-hover:translate-x-6 group-hover:translate-y-6"></div>

                        <img src="{{ asset('storage/' . $facility->image) }}"
                            alt="{{ $facility->name }}"
                            class="relative w-full h-full object-cover z-10 group-hover:scale-105 transition-transform duration-700 ease-out">
                    </div>
                </div>

                <div class="w-full lg:w-1/2 facility-text relative {{ $loop->even ? 'lg:pr-8' : 'lg:pl-8' }}">

                    <span class="absolute -top-12 {{ $loop->even ? 'right-4 lg:right-auto lg:left-0' : 'left-4 lg:-left-4' }} text-8xl font-black text-slate-500 -z-10 select-none">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}

                    </span>

                    <div class="w-16 h-1.5 bg-amber-500 rounded-full mb-6"></div>

                    <h3 class="text-3xl font-extrabold text-slate-900 mb-4 leading-tight">
                        {{ $facility->name }}
                    </h3>

                    <p class="text-slate-600 text-lg leading-relaxed mb-6">
                        {{ $facility->description }}
                    </p>

                    <a href="{{ route('facilities.show', $facility->id) }}" class="inline-flex items-center gap-2 text-amber-600 font-bold hover:text-amber-700 transition">
                        <span>Jelajahi Ruangan</span>
                        <span class="text-xl leading-none">&rarr;</span>
                    </a>
                </div>

            </div>
            @endforeach
        </div>

    </div>
</section>

<section id="activities" class="py-24 bg-transparent overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16">
            <div>
                <span class="text-amber-600 font-bold tracking-wider text-sm uppercase">Dinamika Kampus</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">Aktivitas & Agenda Siswa</h2>
                <p class="text-slate-600 mt-2">Berbagai momen berharga, workshop, kompetisi, dan keseruan di SchoolHub.</p>
            </div>
            <a href="#" class="text-slate-900 font-bold hover:text-amber-600 mt-4 md:mt-0 inline-flex items-center gap-2 transition duration-200">
                <span>Lihat Semua Agenda</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="activity-grid">
            @foreach ($activities as $activity)
            <div class="activity-card bg-slate-900 rounded-3xl overflow-hidden shadow-xl border border-slate-800 flex flex-col justify-between group hover:border-amber-500/50 transition duration-300">

                <div>
                    <div class="relative h-60 w-full overflow-hidden bg-slate-800">
                        <img src="{{ asset('storage/' . $activity->image) }}"
                            alt="{{ $activity->title }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-700 ease-out">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/30 to-transparent"></div>

                        <div class="absolute top-4 left-4 bg-slate-900/90 border border-slate-700 backdrop-blur-md rounded-2xl p-2.5 text-center min-w-[60px] shadow-lg">
                            <span class="block text-amber-400 font-black text-lg leading-none">
                                {{ \Carbon\Carbon::parse($activity->activity_date)->format('d') }}
                            </span>
                            <span class="block text-slate-300 text-[10px] font-bold uppercase tracking-wider mt-0.5">
                                {{ \Carbon\Carbon::parse($activity->activity_date)->format('M Y') }}
                            </span>
                        </div>

                        <div class="absolute bottom-4 right-4 max-w-[80%]">
                            <span class="inline-flex items-center gap-1.5 bg-amber-500/90 text-slate-950 font-bold text-xs px-3 py-1.5 rounded-xl shadow-md backdrop-blur-md">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="truncate">{{ $activity->location }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-amber-400 transition duration-200 line-clamp-2">
                            {{ $activity->title }}
                        </h3>
                        <p class="text-slate-400 text-sm leading-relaxed line-clamp-3">
                            {{ $activity->description }}
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 sm:px-8 sm:pb-8 pt-0">
                    <hr class="border-slate-800 mb-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium flex items-center gap-1">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('l, d F Y') }}
                        </span>

                        <a href="#" class="text-amber-400 font-bold hover:text-amber-300 transition flex items-center gap-1">
                            <span>Detail</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

            </div>
            @endforeach
        </div>

    </div>
</section>


<section id="teachers" class="py-24 bg-transparent overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-amber-600 font-bold tracking-wider text-sm uppercase">Tim Pendidik</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">Mentor & Pengajar Ahli</h2>
            <p class="text-slate-600 mt-4">
                Belajar langsung dari para praktisi dan pendidik berdedikasi tinggi yang siap membimbing Anda mencapai potensi maksimal.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="teacher-grid">

            @foreach ($teachers as $teacher)
            <div class="teacher-card bg-slate-900 rounded-3xl p-8 shadow-xl border border-slate-800 flex flex-col items-center text-center group hover:-translate-y-2 hover:border-amber-500/50 transition-all duration-300">

                <div class="relative w-32 h-32 mb-6">
                    <div class="absolute inset-0 bg-amber-500 rounded-full blur opacity-20 group-hover:opacity-40 transition duration-300"></div>

                    <img src="{{ asset('storage/' . $teacher->photo) }}"
                        alt="{{ $teacher->name }}"
                        class="relative w-full h-full object-cover rounded-full border-4 border-slate-800 group-hover:border-amber-500/50 transition duration-300 z-10">
                </div>

                <h3 class="text-xl font-bold text-white mb-1 group-hover:text-amber-400 transition duration-200">
                    {{ $teacher->name }}
                </h3>

                <p class="text-amber-500 font-semibold text-sm mb-4">
                    {{ $teacher->position }}
                </p>

                <span class="inline-block bg-slate-800 text-slate-300 text-xs font-bold px-4 py-1.5 rounded-full mb-6 border border-slate-700 shadow-inner">
                    📚 {{ $teacher->subject }}
                </span>

                <p class="text-slate-400 text-sm leading-relaxed line-clamp-4">
                    {{ $teacher->bio }}
                </p>

                <div class="w-12 h-1 bg-slate-800 rounded-full mt-6 group-hover:bg-amber-500/50 transition duration-300"></div>
            </div>

            @endforeach
        </div>

        <div class="mt-16 text-center">
            <a href="#" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white border-2 border-slate-200 text-slate-900 font-bold hover:bg-slate-50 hover:border-amber-500 hover:text-amber-600 transition shadow-sm">
                Lihat Semua Pengajar
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

    </div>
</section>

<section id="berita" class="py-24 bg-transparent border-t border-slate-200/60 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-amber-600 font-bold tracking-wider text-sm uppercase">Jendela Informasi</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">Kabar & Artikel Terbaru</h2>
            <p class="text-slate-600 mt-4">
                Ikuti perkembangan informasi sekolah, ragam prestasi siswa, serta wawasan teknologi menarik lainnya.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8" id="blog-grid">
            <!-- FOR EACH -->
                <article class="blog-card relative h-[420px] rounded-3xl overflow-hidden group shadow-xl border border-slate-800 cursor-pointer">
                    
                    <img src="#" 
                         alt="Blog Post Image" 
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700 ease-in-out">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/80 to-transparent group-hover:via-slate-900/90 transition duration-500"></div>

                    <div class="absolute top-6 left-6 z-10">
                        <span class="bg-white/10 backdrop-blur-md text-white border border-white/20 text-[10px] font-bold px-4 py-1.5 rounded-full uppercase tracking-widest shadow-sm">
                            <!-- CATEGORY -->
                        </span>
                    </div>

                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 z-10 flex flex-col justify-end h-full">
                        
                        <div class="transform translate-y-12 group-hover:translate-y-0 transition-transform duration-500 ease-out">
                            
                            <div class="flex items-center gap-2 text-amber-400 text-xs font-semibold mb-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span></span>
                            </div>

                            <h3 class="text-xl font-bold text-white leading-snug mb-3 group-hover:text-amber-400 transition duration-300">
                                <!-- TITLE -->
                            </h3>

                            <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                <p class="text-slate-300 text-sm line-clamp-2 mb-5 leading-relaxed">
                                    <!-- EXCERPT -->
                                </p>
                                
                                <span class="inline-flex items-center gap-2 text-sm font-bold text-white group-hover:text-amber-500 transition">
                                    <span>Baca Selengkapnya</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </span>
                            </div>

                        </div>
                    </div>
                </article>
            <!-- END FOR EACH -->
        </div>

        <div class="mt-12 text-center">
            <a href="#" class="inline-flex items-center gap-2 text-slate-900 font-bold hover:text-amber-600 transition duration-200">
                <span>Lihat Indeks Berita</span>
                <span class="text-lg leading-none">&rarr;</span>
            </a>
        </div>

    </div>
</section>

<section class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="relative bg-slate-900 text-white rounded-3xl p-8 sm:p-12 lg:p-16 overflow-hidden shadow-2xl border border-slate-800 text-center">

        <div class="absolute -right-20 -top-20 w-72 h-72 bg-blue-600/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-4 leading-tight">
                Siap Menjadi Bagian dari <span class="text-amber-400">SchoolHub</span>?
            </h2>
            <p class="text-slate-300 text-base sm:text-lg mb-8 leading-relaxed">
                Dapatkan informasi lebih lanjut mengenai pendaftaran peserta didik baru, kegiatan sekolah, dan konsultasi program keahlian.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#kontak" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold px-8 py-3.5 rounded-xl transition duration-200 shadow-lg shadow-amber-400/20 text-sm sm:text-base">
                    Hubungi Kami Sekarang
                </a>
            </div>
        </div>

    </div>
</section>

@endsection