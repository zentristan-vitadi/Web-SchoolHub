@extends('layouts.app')

@section('title', 'SchoolHub - About')

@section('content')
<div class="pt-28 pb-20 overflow-hidden">
    
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center max-w-3xl mx-auto relative z-10">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-600 font-bold text-sm tracking-wide uppercase mb-6 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                Profil Sekolah
            </span>
            
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Mengenal Lebih Dekat <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-500 to-amber-600">SchoolHub</span>
            </h1>
            
            <p class="mt-6 text-lg sm:text-xl text-slate-600 leading-relaxed">
                Pusat pendidikan yang memadukan keahlian teknologi, kreativitas, dan karakter kuat untuk mencetak generasi pemimpin masa depan.
            </p>
        </div>
    </section>

    <section class="mt-24 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-amber-600 font-bold tracking-wider text-sm uppercase">01. Sejarah Kami</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">Jejak Langkah & Transformasi</h2>
            <p class="mt-4 text-slate-600">Perjalanan penting dalam membangun ekosistem pendidikan teknologi SchoolHub.</p>
        </div>

        <div class="relative border-l-4 border-amber-500/30 ml-4 sm:ml-32 space-y-12">
            <div class="relative pl-8 sm:pl-12 group">
                <div class="absolute -left-[11px] top-1.5 w-5 h-5 rounded-full bg-amber-500 border-4 border-white shadow-md group-hover:scale-125 transition duration-300"></div>
                <span class="sm:absolute -left-28 top-1 text-base font-extrabold text-amber-600">2015</span>
                
                <div class="bg-slate-900 text-white p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-800">
                    <h4 class="text-xl font-bold text-amber-400">Awal Berdiri & Pendirian Sekolah</h4>
                    <p class="mt-2 text-slate-300 text-sm sm:text-base leading-relaxed">
                        Pertama Kali Nya SMK Pesat berdiri sebagai lembaga pendidikan vokasi berbasis teknologi informasi, dengan fokus pada pengembangan keahlian praktis dan karakter siswa.
                    </p>
                </div>
            </div>

            <div class="relative pl-8 sm:pl-12 group">
                <div class="absolute -left-[11px] top-1.5 w-5 h-5 rounded-full bg-amber-500 border-4 border-white shadow-md group-hover:scale-125 transition duration-300"></div>
                <span class="sm:absolute -left-28 top-1 text-base font-extrabold text-amber-600">2020</span>
                
                <div class="bg-slate-900 text-white p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-800">
                    <h4 class="text-xl font-bold text-amber-400">Pengembangan Kurikulum & Mitra Industri</h4>
                    <p class="mt-2 text-slate-300 text-sm sm:text-base leading-relaxed">
                        SMK Pesat melakukan perombakan kurikulum menjadi berbasis proyek nyata (Project-Based Learning) dan memulai kerja sama dengan berbagai industri untuk memberikan pengalaman praktis kepada siswa.
                    </p>
                </div>
            </div>

            <div class="relative pl-8 sm:pl-12 group">
                <div class="absolute -left-[11px] top-1.5 w-5 h-5 rounded-full bg-amber-500 border-4 border-white shadow-md group-hover:scale-125 transition duration-300"></div>
                <span class="sm:absolute -left-28 top-1 text-base font-extrabold text-amber-600">2024</span>
                
                <div class="bg-slate-900 text-white p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-800">
                    <h4 class="text-xl font-bold text-amber-400">[Ekspansi Kampus Modern & Creative Hub]</h4>
                    <p class="mt-2 text-slate-300 text-sm sm:text-base leading-relaxed">
                        SMK Pesat meresmikan kampus baru yang dilengkapi fasilitas modern, laboratorium teknologi canggih, dan ruang kreatif untuk mendukung inovasi siswa. Sekolah ini juga menjadi pusat kegiatan komunitas teknologi dan kreatif di wilayahnya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-28 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-amber-600 font-bold tracking-wider text-sm uppercase">02. Arah & Tujuan</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">Visi & Misi Sekolah</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 p-8 sm:p-10 rounded-3xl bg-slate-900 text-white shadow-2xl border border-slate-800 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 mb-6 font-black text-2xl">
                        V
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Visi Kami</h3>
                    <p class="text-slate-300 leading-relaxed text-lg italic">
                        "Menjadi Sekolah Vokasi Informatika Terbaik yang menghasilkan lulusan berakhlak mulia, expert, dan profesional."
                    </p>
                </div>
                
                <div class="mt-8 pt-6 border-t border-slate-800">
                    <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Fokus: Keahlian & Karakter</span>
                </div>
            </div>

            <div class="lg:col-span-7 p-8 sm:p-10 rounded-3xl bg-slate-900 text-white shadow-2xl border border-slate-800">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 mb-6 font-black text-2xl">
                    M
                </div>
                <h3 class="text-2xl font-bold text-white mb-6">Misi Kami</h3>
                
                <ul class="space-y-4 text-slate-300">
                    <li class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-xs mt-0.5">1</span>
                        <span>Membentuk karakter siswa yang religius dan berakhlak mulia.</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-xs mt-0.5">2</span>
                        <span>Memberikan keahlian mendalam di bidang teknologi informasi.</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-xs mt-0.5">3</span>
                        <span>Membekali siswa dengan sertifikasi kompetensi tingkat nasional maupun internasional.</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-xs mt-0.5">4</span>
                        <span>Membangun portofolio karya level industri.</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="mt-28 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-amber-600 font-bold tracking-wider text-sm uppercase">03. Budaya & Karakter</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">Nilai Utama: <span class="text-amber-600">R.E.S.P.E.C.T</span></h2>
            <p class="mt-4 text-slate-600">
                Tujuh pilar budaya kerja dan perilaku yang menjadi fondasi dalam setiap aktivitas belajar di SchoolHub.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <div class="p-8 rounded-3xl bg-slate-900 text-white shadow-xl border border-slate-800 hover:border-amber-500/50 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 font-black text-2xl flex items-center justify-center mb-5">R</div>
                <h4 class="text-xl font-bold text-white mb-2">Rapi</h4>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Menjaga kerapian penampilan, tata letak ruang kerja, serta keteraturan dalam menyusun kode dan dokumentasi.
                </p>
            </div>

            <div class="p-8 rounded-3xl bg-slate-900 text-white shadow-xl border border-slate-800 hover:border-amber-500/50 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 font-black text-2xl flex items-center justify-center mb-5">E</div>
                <h4 class="text-xl font-bold text-white mb-2">Ekspresif</h4>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Berani menyampaikan ide kreatif, gagasan inovatif, dan solusi baru secara aktif dalam diskusi maupun karya.
                </p>
            </div>

            <div class="p-8 rounded-3xl bg-slate-900 text-white shadow-xl border border-slate-800 hover:border-amber-500/50 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 font-black text-2xl flex items-center justify-center mb-5">S</div>
                <h4 class="text-xl font-bold text-white mb-2">Sopan</h4>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Mengutamakan etika, santun dalam berkomunikasi, dan saling menghormati sesama siswa, guru, maupun mitra.
                </p>
            </div>

            <div class="p-8 rounded-3xl bg-slate-900 text-white shadow-xl border border-slate-800 hover:border-amber-500/50 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 font-black text-2xl flex items-center justify-center mb-5">P</div>
                <h4 class="text-xl font-bold text-white mb-2">Pause time</h4>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Tahu kapan harus istirahat untuk merehatkan pikiran, merefleksikan diri, dan menjaga kesejahteraan mental.
                </p>
            </div>

            <div class="p-8 rounded-3xl bg-slate-900 text-white shadow-xl border border-slate-800 hover:border-amber-500/50 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 font-black text-2xl flex items-center justify-center mb-5">E</div>
                <h4 class="text-xl font-bold text-white mb-2">Empati</h4>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Peka terhadap kendala rekan satu tim dan berkolaborasi dengan sikap saling mendukung dan membantu.
                </p>
            </div>

            <div class="p-8 rounded-3xl bg-slate-900 text-white shadow-xl border border-slate-800 hover:border-amber-500/50 transition duration-300">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 font-black text-2xl flex items-center justify-center mb-5">C</div>
                <h4 class="text-xl font-bold text-white mb-2">Clean</h4>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Menjaga kebersihan lingkungan belajar dan berfokus pada hasil kerja yang bersih, jujur, serta berkualitas.
                </p>
            </div>

            <div class="p-8 rounded-3xl bg-slate-900 text-white shadow-xl border border-slate-800 hover:border-amber-500/50 transition duration-300 sm:col-span-2 lg:col-span-2">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 font-black text-2xl flex items-center justify-center mb-5">T</div>
                <h4 class="text-xl font-bold text-white mb-2">on Time</h4>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Menghargai waktu, disiplin terhadap tenggat waktu (deadline), dan berkomitmen hadir tepat waktu dalam setiap kesempatan.
                </p>
            </div>

        </div>
    </section>

</div>
@endsection