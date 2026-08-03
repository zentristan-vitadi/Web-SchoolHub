@extends('layouts.app')

@section('title', 'SchoolHub - Dashboard')

@section('content')
<div class="pt-28 pb-24 overflow-hidden min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10 dashboard-fade">
            <div>
                <span class="text-amber-600 font-bold tracking-wider text-sm uppercase">Panel Kontrol</span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Admin Dashboard</h1>
                <p class="text-slate-600 text-sm sm:text-base mt-1">Kelola data program keahlian, pengajar, fasilitas, dan kegiatan sekolah.</p>
            </div>

            <div class="flex items-center gap-3">

            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-12 dashboard-fade">

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Total Program</p>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-3xl font-black text-white">6</span>
                    <span class="text-xs text-amber-400 font-semibold bg-amber-500/10 px-2 py-1 rounded-md">Jurusan</span>
                </div>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Tim Pengajar</p>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-3xl font-black text-white">12</span>
                    <span class="text-xs text-amber-400 font-semibold bg-amber-500/10 px-2 py-1 rounded-md">Guru/Mentor</span>
                </div>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Fasilitas Kampus</p>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-3xl font-black text-white">8</span>
                    <span class="text-xs text-amber-400 font-semibold bg-amber-500/10 px-2 py-1 rounded-md">Ruangan/Lab</span>
                </div>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Agenda Kegiatan</p>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-3xl font-black text-white">15</span>
                    <span class="text-xs text-amber-400 font-semibold bg-amber-500/10 px-2 py-1 rounded-md">Kegiatan</span>
                </div>
            </div>

        </div>


        <!-- PROGRAMS SECTION -->
        <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl overflow-hidden dashboard-slide-up">
            <div class="p-6 sm:p-8 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-white">Daftar Data Programs</h3>
                    <p class="text-slate-400 text-xs sm:text-sm mt-0.5">Menampilkan seluruh data program keahlian.</p>
                </div>

                <div class="relative min-w-[240px]">
                    <a href="{{ route('programs.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold transition shadow-lg shadow-amber-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Data Baru</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">

                    <thead class="bg-slate-950/60 text-slate-400 uppercase text-[11px] tracking-wider font-bold border-b border-slate-800">
                        <tr>
                            <th scope="col" class="px-6 py-4">Foto & Nama</th>
                            <th scope="col" class="px-6 py-4">Kode</th>
                            <th scope="col" class="px-6 py-4">Status / Info</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800/80">
                        @foreach ($programs as $program)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-slate-800 overflow-hidden border border-slate-700 flex-shrink-0">
                                        <img src="{{ asset('storage/' . $program->image) }}" alt="Item" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-white text-base">{{ $program->name }}</div>
                                        <div class="text-xs text-slate-400 line-clamp-1 max-w-xs">{{ $program->description }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="bg-amber-500/20 text-amber-400 font-bold text-xs px-3 py-1 rounded-lg border border-amber-500/30">
                                    {{ $program->code }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 text-emerald-400 text-xs font-semibold">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    Aktif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('programs.edit', $program->id) }}" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-amber-400 transition" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this program?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="p-2 rounded-lg bg-slate-800 hover:bg-rose-500/20 text-rose-400 transition" title="Hapus Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 sm:p-6 border-t border-slate-800 bg-slate-950/40 flex items-center justify-between text-xs text-slate-400">
            </div>
        </div>

        <!-- FACILITY SECTION -->
        <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl overflow-hidden dashboard-slide-up mt-5">
            <div class="p-6 sm:p-8 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-white">Daftar Data Fasilitas</h3>
                    <p class="text-slate-400 text-xs sm:text-sm mt-0.5">Menampilkan seluruh data fasilitas.</p>
                </div>

                <div class="relative min-w-[240px]">
                    <a href="{{ route('facilities.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold transition shadow-lg shadow-amber-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Data Baru</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">

                    <thead class="bg-slate-950/60 text-slate-400 uppercase text-[11px] tracking-wider font-bold border-b border-slate-800">
                        <tr>
                            <th scope="col" class="px-6 py-4">Nama Fasilitas</th>
                            <th scope="col" class="px-6 py-4">Deskripsi</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800/80">
                        @foreach ($facilities as $facility)


                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-slate-800 overflow-hidden border border-slate-700 flex-shrink-0">
                                        <img src="{{ asset('storage/' . $facility->image) }}" alt="Item" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-white text-base">{{ $facility->name }}</div>

                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-xs text-slate-400 line-clamp-2 max-w-xs">{{ $facility->description }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('facilities.edit', $facility->id) }}" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-amber-400 transition" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('facilities.destroy', $facility->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this facility?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="p-2 rounded-lg bg-slate-800 hover:bg-rose-500/20 text-rose-400 transition" title="Hapus Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 sm:p-6 border-t border-slate-800 bg-slate-950/40 flex items-center justify-between text-xs text-slate-400">
            </div>

        </div>

        <!-- ACTIVITY SECTION -->
        <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl overflow-hidden dashboard-slide-up mt-5">
            <div class="p-6 sm:p-8 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-white">Daftar Data Kegiatan</h3>
                    <p class="text-slate-400 text-xs sm:text-sm mt-0.5">Menampilkan seluruh data kegiatan dan event.</p>
                </div>

                <div class="relative min-w-[240px]">
                    <a href="{{ route('activities.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold transition shadow-lg shadow-amber-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Data Baru</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">

                    <thead class="bg-slate-950/60 text-slate-400 uppercase text-[11px] tracking-wider font-bold border-b border-slate-800">
                        <tr>
                            <th scope="col" class="px-6 py-4">Judul Aktivitas</th>
                            <th scope="col" class="px-6 py-4">Tanggal</th>
                            <th scope="col" class="px-6 py-4">Lokasi</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800/80">
                        @foreach ( $activities as $activity )

                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-slate-800 overflow-hidden border border-slate-700 flex-shrink-0">
                                        <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-white text-base">{{ $activity->title }}</div>
                                        <div class="text-xs text-slate-400 line-clamp-1 max-w-xs">{{ $activity->description }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="bg-amber-500/20 text-amber-400 font-bold text-xs px-3 py-1 rounded-lg border border-amber-500/30">
                                    {{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 text-emerald-400 text-xs font-semibold">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    {{ $activity->location }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="#" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-amber-400 transition" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this activity?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="p-2 rounded-lg bg-slate-800 hover:bg-rose-500/20 text-rose-400 transition" title="Hapus Data" type="submit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 sm:p-6 border-t border-slate-800 bg-slate-950/40 flex items-center justify-between text-xs text-slate-400">
            </div>

        </div>

        <!-- TEACHERS SECTION -->
        <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl overflow-hidden dashboard-slide-up mt-5">
            <div class="p-6 sm:p-8 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-white">Daftar Data Guru</h3>
                    <p class="text-slate-400 text-xs sm:text-sm mt-0.5">Menampilkan seluruh data program keahlian.</p>
                </div>

                <div class="relative min-w-[240px]">
                    <a href="{{ route('teachers.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold transition shadow-lg shadow-amber-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Data Baru</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">

                    <thead class="bg-slate-950/60 text-slate-400 uppercase text-[11px] tracking-wider font-bold border-b border-slate-800">
                        <tr>
                            <th scope="col" class="px-6 py-4">Item & Detail</th>
                            <th scope="col" class="px-6 py-4">Kategori / Kode</th>
                            <th scope="col" class="px-6 py-4">Status / Info</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800/80">

                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-slate-800 overflow-hidden border border-slate-700 flex-shrink-0">
                                        <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&q=80&w=200" alt="Item" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-white text-base">Rekayasa Perangkat Lunak</div>
                                        <div class="text-xs text-slate-400 line-clamp-1 max-w-xs">Pengembangan web, mobile app, dan sistem basis data.</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="bg-amber-500/20 text-amber-400 font-bold text-xs px-3 py-1 rounded-lg border border-amber-500/30">
                                    RPL
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 text-emerald-400 text-xs font-semibold">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    Aktif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="#" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-amber-400 transition" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button class="p-2 rounded-lg bg-slate-800 hover:bg-rose-500/20 text-rose-400 transition" title="Hapus Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="p-4 sm:p-6 border-t border-slate-800 bg-slate-950/40 flex items-center justify-between text-xs text-slate-400">
            </div>
        </div>

    </div>
</div>
@endsection