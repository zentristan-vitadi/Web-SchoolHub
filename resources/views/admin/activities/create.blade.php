@extends('layouts.app')

@section('title', 'SchoolHub - Aktivitas')

@section('content')
<div class="pt-28 pb-24 overflow-hidden min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8 form-fade-in">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-amber-600 font-semibold text-sm transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Dashboard Admin</span>
            </a>
        </div>

        <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl p-6 sm:p-10 form-slide-up">

            <div class="mb-8 pb-6 border-b border-slate-800">
                <span class="text-amber-600 font-bold tracking-wider text-xs uppercase">Manajemen Data</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">
                    Tambah Aktivitas Baru
                </h1>
                <p class="text-slate-400 text-sm mt-1">
                    Lengkapi formulir di bawah ini untuk {{ isset($item) ? 'perbarui' : 'menambahkan' }} data ke dalam sistem.
                </p>
            </div>

            <form action="{{ route('activities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @if(isset($item))
                @method('PUT')
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    <div class="sm:col-span-2">
                        <label for="title" class="block text-sm font-semibold text-slate-200 mb-2">
                            Nama / Judul <span class="text-amber-500">*</span>
                        </label>
                        <input type="text"
                            name="title"
                            id="title"
                            value="{{ old('title', $item->title ?? '') }}"
                            required
                            class="w-full bg-slate-800/80 text-white placeholder-slate-500 rounded-xl px-4 py-3 border border-slate-700 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition text-sm">
                        @error('title')
                        <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="activity_date" class="block text-sm font-semibold text-slate-200 mb-2">
                            Tanggal Kegiatan / Event <span class="text-amber-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="date"
                                name="activity_date"
                                id="activity_date"
                                value="{{ old('activity_date', isset($item->activity_date) ? \Carbon\Carbon::parse($item->activity_date)->format('Y-m-d') : '') }}"
                                class="w-full bg-slate-800/80 text-white placeholder-slate-500 rounded-xl px-4 py-3 border border-slate-700 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition text-sm cursor-pointer [color-scheme:dark]">
                        </div>
                        @error('activity_date')
                        <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                        <div class="sm:col-span-2">
                            <label for="location" class="block text-sm font-semibold text-slate-200 mb-2">
                                Lokasi <span class="text-amber-500">*</span>
                            </label>
                            <input type="text"
                                name="location"
                                id="location"
                                value="{{ old('location', $item->location ?? '') }}"
                                required
                                class="w-full bg-slate-800/80 text-white placeholder-slate-500 rounded-xl px-4 py-3 border border-slate-700 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition text-sm">
                            @error('location')
                            <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-slate-200 mb-2">
                            Deskripsi <span class="text-amber-500">*</span>
                        </label>
                        <textarea name="description"
                            id="description"
                            rows="5"
                            placeholder="Tuliskan penjelasan detail mengenai program, biodata pengajar, atau fasilitas..."
                            required
                            class="w-full bg-slate-800/80 text-white placeholder-slate-500 rounded-xl p-4 border border-slate-700 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition text-sm leading-relaxed">{{ old('description', $item->description ?? $item->bio ?? '') }}</textarea>
                        @error('description')
                        <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-200 mb-2">
                            Upload Foto / Gambar Header
                        </label>

                        <div class="flex flex-col sm:flex-row items-center gap-6 p-4 rounded-2xl bg-slate-800/40 border border-slate-700/80 border-dashed">

                            <div class="w-32 h-32 rounded-xl bg-slate-900 border border-slate-700 overflow-hidden flex-shrink-0 flex items-center justify-center relative group">
                                <img id="image-preview"
                                    src="{{ isset($item) && ($item->image || $item->photo) ? asset($item->image ?? $item->photo) : '' }}"
                                    alt="Preview"
                                    class="{{ isset($item) && ($item->image || $item->photo) ? 'block' : 'hidden' }} w-full h-full object-cover">

                                <div id="preview-placeholder" class="{{ isset($item) && ($item->image || $item->photo) ? 'hidden' : 'flex' }} flex-col items-center justify-center text-slate-500 p-2 text-center">
                                    <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-[10px]">No Image</span>
                                </div>
                            </div>

                            <div class="flex-grow text-center sm:text-left">
                                <input type="file"
                                    name="image"
                                    id="image-input"
                                    accept="image/*"
                                    onchange="previewImage(event)"
                                    class="hidden">

                                <label for="image-input" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-amber-400 font-semibold text-sm border border-slate-700 cursor-pointer transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    <span>Pilih File Gambar</span>
                                </label>

                                <p class="text-xs text-slate-400 mt-2">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                                @error('image')
                                <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-800 flex flex-col-reverse sm:flex-row items-center justify-end gap-4">
                        <a href="{{ url()->previous() }}"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-center text-sm transition border border-slate-700">
                            Batal
                        </a>

                        <button type="submit"
                            class="w-full sm:w-auto px-8 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-center text-sm transition shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Data</span>
                        </button>
                    </div>

            </form>
        </div>
    </div>
</div>
@endsection