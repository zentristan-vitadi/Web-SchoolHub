<footer class="bg-slate-900 text-slate-300 pt-16 pb-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">

            <div class="space-y-4">
                <a href="/" class="text-2xl font-black tracking-tight text-white flex items-center gap-2">
                    <span class="w-3 h-3 bg-amber-400 rounded-full inline-block"></span>
                    School<span class="text-amber-400">Hub</span>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Platform informasi sekolah modern berbasis MVC & Blade Templating. Menyajikan berita terbaru, fasilitas, serta galeri kegiatan sekolah.
                </p>
            </div>

            <div>
                <h3 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Navigasi</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#" class="text-slate-400 hover:text-amber-400 transition">Beranda</a></li>
                    <li><a href="#program" class="text-slate-400 hover:text-amber-400 transition">Program Keahlian</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-amber-400 transition">Tenaga Pengajar</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-amber-400 transition">Fasilitas Sekolah</a></li>
                    <li><a href="#berita" class="text-slate-400 hover:text-amber-400 transition">Artikel & Blog</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Kontak Kami</h3>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Jl. Poras No. 7, Sindangbarang, Kecamatan Bogor Barat, Kota Bogor, Jawa Barat</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>smkpesat@schoolhub.sch.id</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1.1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>+62 6767 6969</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>&copy; {{ date('Y') }} <span class="text-slate-300 font-semibold">SchoolHub</span>. Seluruh Hak Cipta Dilindungi.</p>
        </div>

    </div>
</footer>