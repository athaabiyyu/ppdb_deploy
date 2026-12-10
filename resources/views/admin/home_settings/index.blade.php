@extends('layouts.app_admin')

@section('title', "Edit Home | Yayasan Mamba'ul Ma'arif")

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12 px-4">
        <div class="max-w-7xl mx-auto">

            {{-- Header Section --}}
            <div class="mb-10">
                @include('components.header-admin', [
                    'title' => 'Pengaturan Halaman Home',
                    'description' => 'Kelola konten dan pengaturan halaman utama pendaftar'
                ])
                

                {{-- Quick Stats --}}
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 px-4 sm:px-0">
                    <div class="bg-white p-4 lg:p-5 rounded-xl shadow-sm border border-[#31694E]/10 hover:border-[#31694E]/30 transition-all duration-200">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#31694E]/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider truncate">Gambar Poster</p>
                                <p class="text-base sm:text-lg font-bold text-[#31694E]">{{ $heroImage ? '1' : '0' }} <span class="text-xs sm:text-sm font-medium">Gambar</span></p>
                            </div>
                        </div>
                    </div>
                
                    <div class="bg-white p-4 lg:p-5 rounded-xl shadow-sm border border-[#31694E]/10 hover:border-[#31694E]/30 transition-all duration-200">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#31694E]/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider truncate">Syarat</p>
                                <p class="text-base sm:text-lg font-bold text-[#31694E]">{{ $requirements->count() }} <span class="text-xs sm:text-sm font-medium">Item</span></p>
                            </div>
                        </div>
                    </div>
                
                    <div class="bg-white p-4 lg:p-5 rounded-xl shadow-sm border border-[#31694E]/10 hover:border-[#31694E]/30 transition-all duration-200">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#31694E]/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider truncate">Alur</p>
                                <p class="text-base sm:text-lg font-bold text-[#31694E]">{{ $flows->count() }} <span class="text-xs sm:text-sm font-medium">Langkah</span></p>
                            </div>
                        </div>
                    </div>
                
                    <div class="bg-white p-4 lg:p-5 rounded-xl shadow-sm border border-[#31694E]/10 hover:border-[#31694E]/30 transition-all duration-200">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#31694E]/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider truncate">Unit</p>
                                <p class="text-base sm:text-lg font-bold text-[#31694E]">{{ $units->count() }} <span class="text-xs sm:text-sm font-medium">Unit</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-4 lg:p-5 rounded-xl shadow-sm border border-[#31694E]/10 hover:border-[#31694E]/30 transition-all duration-200">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#31694E]/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-wider truncate">Unit Pendidikan</p>
                                <p class="text-base sm:text-lg font-bold text-[#31694E]">{{ $units->count() }} <span class="text-xs sm:text-sm font-medium">Unit</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Flash Message --}}
            @if (session('success'))
                <div
                    class="mb-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-[#31694E] text-green-700 rounded-lg shadow-sm flex items-center gap-3 animate-fade-in">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Main Grid --}}
            {{-- ===================== HERO IMAGE ===================== --}}
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-[#31694E]/10 mb-12">
                    <div class="bg-[#31694E] p-4 sm:p-5 lg:p-6 transition-all duration-300">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 sm:w-5 h-5 lg:w-6 lg:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-lg lg:text-xl font-bold text-white truncate leading-tight">
                                        Gambar Poster
                                    </h2>
                                    <p class="text-[10px] sm:text-xs lg:text-sm text-white/70 truncate">
                                        Halaman utama
                                    </p>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="bg-white/20 text-white text-[10px] sm:text-xs font-bold px-2.5 py-1 sm:px-4 sm:py-1.5 rounded-full border border-white/10">
                                    {{ $heroImage ? '1' : '0' }}
                                </span>
                            </div>
                        </div>
                    </div>
                
                    <div class="p-5">
                        {{-- Upload Form --}}
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                            <label class="block mb-2 font-medium text-gray-700 text-sm">Unggah Gambar Hero (Hanya 1 Gambar)</label>
                            <form action="{{ route('admin.home_settings.hero.store') }}" method="POST"
                                enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <div class="flex items-center gap-3">
                                    <input type="file" name="image" accept="image/*" required
                                        class="flex-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-[#31694E]/10 file:text-[#31694E] hover:file:bg-[#31694E]/20">
                                    <button type="submit"
                                        class="bg-[#31694E] text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:from-[#25523a] hover:to-[#3d8560] transition-all duration-200 shadow-sm hover:shadow flex items-center gap-2 whitespace-nowrap">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                        Upload
                                    </button>
                                </div>
                                <p class="text-xs text-gray-400">Format: JPG, PNG, GIF • Max: 2MB • Ukuran optimal: 1200x600px</p>
                            </form>
                        </div>
                
                        {{-- Current Image Preview --}}
                        <div>
                            <h3 class="font-semibold text-[#31694E] mb-3">Gambar Saat Ini</h3>
                
                            @if ($heroImage)
                                <div class="bg-gray-50 rounded-lg border border-gray-200 overflow-hidden">
                                    <div class="w-full h-60 bg-gray-200 flex items-center justify-center overflow-hidden">
                                        <img src="{{ asset($heroImage->image_path) }}"
                                            alt="Hero Image"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div class="p-4 border-t border-gray-200">
                                        <div class="flex justify-between items-center mb-3">
                                            <div>
                                                <p class="text-sm font-medium text-gray-700">{{ basename($heroImage->image_path) }}</p>
                                                <p class="text-xs text-gray-500">Diupload: {{ \Carbon\Carbon::parse($heroImage->created_at)->format('d M Y - H:i') }}</p>
                                            </div>
                                        </div>
                
                                        <div class="flex gap-2">
                                            <form action="{{ route('admin.home_settings.hero.store') }}" method="POST"
                                                enctype="multipart/form-data" class="flex-1">
                                                @csrf
                                                <label class="block">
                                                    <span class="block text-xs font-medium text-gray-600 mb-2">Ganti dengan gambar baru?</span>
                                                    <div class="flex gap-2">
                                                        <input type="file" name="image" accept="image/*" required
                                                            id="newImageInput"
                                                            class="flex-1 text-sm text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                                                        <button type="submit"
                                                            class="bg-blue-500 text-white text-xs font-medium px-3 py-1.5 rounded hover:bg-blue-600 transition-all duration-200">
                                                            Ganti
                                                        </button>
                                                    </div>
                                                </label>
                                            </form>
                
                                            <form action="{{ route('admin.home_settings.hero.destroy') }}" method="POST"
                                                onsubmit="return confirm('Hapus gambar hero ini? Halaman akan menampilkan placeholder.')"
                                                class="flex-shrink-0">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition-colors duration-200 h-full">
                                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-gray-500 font-medium text-sm mb-2">Belum ada gambar hero</p>
                                    <p class="text-gray-400 text-xs">Unggah gambar di atas untuk menampilkan di halaman utama</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- ===================== UNIT PENDIDIKAN ===================== --}}
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-[#31694E]/10">
                    <div class="bg-[#31694E] p-4 sm:p-5 lg:p-6 transition-all duration-300">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-lg lg:text-xl font-bold text-white truncate leading-tight">
                                        Unit Pendidikan
                                    </h2>
                                    <p class="text-[10px] sm:text-xs lg:text-sm text-white/70 truncate">
                                        Lembaga pendidikan
                                    </p>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="bg-white/20 text-white text-[10px] sm:text-xs font-bold px-2.5 py-1 sm:px-4 sm:py-1.5 rounded-full border border-white/10">
                                    {{ $units->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                
                    <div class="p-5">
                        {{-- Add Form --}}
                        <form action="{{ route('admin.home_settings.units.store') }}" method="POST" class="mb-6">
                            @csrf
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Unit Pendidikan</label>
                                    <input type="text" name="name" placeholder="Nama unit..." required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
                                </div>
                                <button type="submit"
                                    class="w-full bg-[#31694E] text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:from-[#25523a] hover:to-[#3d8560] transition-all duration-200 shadow-sm hover:shadow flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Tambah Unit
                                </button>
                            </div>
                        </form>
                
                        {{-- List --}}
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-semibold text-[#31694E]">Daftar Unit</h3>
                            </div>
                
                            <div class="space-y-3 max-h-80 overflow-y-auto pr-2">
                                @forelse ($units as $unit)
                                    <div class="bg-gray-50 rounded-lg border border-gray-200 hover:border-[#31694E]/30 transition-colors duration-200 overflow-hidden">
                                        <div class="p-4">
                                            <div class="flex justify-between items-start mb-3">
                                                <h4 class="font-semibold text-[#31694E] text-sm">{{ $unit->name }}</h4>
                                                <div class="flex items-center gap-2 flex-shrink-0">
                                                    {{-- Edit Button --}}
                                                    <button type="button" onclick="openEditUnitDialog('{{ $unit->id }}', '{{ addslashes($unit->name) }}', '{{ $unit->whatsapp_number }}')"
                                                        class="text-amber-600 hover:text-amber-800 hover:bg-amber-50 p-2 rounded-lg transition-colors duration-200"
                                                        title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </button>
                            
                                                    {{-- Delete Button --}}
                                                    <form action="{{ route('admin.home_settings.units.destroy', $unit->id) }}"
                                                        method="POST" onsubmit="return confirm('Hapus unit ini?')" class="inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit"
                                                            class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition-colors duration-200"
                                                            title="Hapus">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                            
                                            {{-- Google Drive Link Form --}}
                                            <form action="{{ route('admin.home_settings.units.updateLink', $unit->id) }}"
                                                method="POST" class="space-y-2 mb-3">
                                                @csrf
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-700 mb-1">Google Drive Link</label>
                                                    <div class="flex gap-2">
                                                        <input type="url" name="google_drive_link"
                                                            value="{{ $unit->google_drive_link }}"
                                                            placeholder="https://drive.google.com/..."
                                                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
                                                        <button type="submit"
                                                            class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium px-3 py-2 rounded-lg transition-all duration-200 shadow-sm hover:shadow whitespace-nowrap">
                                                            Simpan
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                            
                                            {{-- WhatsApp Number Form --}}
                                            <form action="{{ route('admin.home_settings.units.updateWhatsapp', $unit->id) }}"
                                                method="POST" class="space-y-2">
                                                @csrf
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                                                    <div class="flex gap-2">
                                                        <input type="text" name="whatsapp_number"
                                                            value="{{ $unit->whatsapp_number }}"
                                                            placeholder="Contoh: 62812345678 atau 081234567890"
                                                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors"
                                                            pattern="^(\+62|62|0)[0-9]{9,12}$">
                                                        <button type="submit"
                                                            class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium px-3 py-2 rounded-lg transition-all duration-200 shadow-sm hover:shadow whitespace-nowrap">
                                                            Simpan
                                                        </button>
                                                    </div>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Format: 62xxxxx atau 0xxxxx (10-14 digit)
                                                    </p>
                                                </div>
                                            </form>
                            
                                            {{-- Link Preview --}}
                                            <div class="flex gap-2 mt-3 flex-wrap">
                                                @if ($unit->google_drive_link)
                                                    <a href="{{ $unit->google_drive_link }}" target="_blank"
                                                        class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 text-xs font-medium bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-all duration-200">
                                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                        Buka Drive
                                                    </a>
                                                @else
                                                    <span class="text-gray-400 italic text-xs bg-gray-100 px-3 py-1.5 rounded-lg">
                                                        Belum ada Drive link
                                                    </span>
                                                @endif
                            
                                                @if ($unit->whatsapp_number)
                                                    <a href="https://wa.me/{{ $unit->whatsapp_number }}"
                                                        target="_blank"
                                                        class="inline-flex items-center gap-2 text-green-600 hover:text-green-800 text-xs font-medium bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-lg transition-all duration-200">
                                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.251.627 4.366 1.711 6.18L0 24l6.519-2.133A11.95 11.95 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z" />
                                                        </svg>
                                                        Buka WA
                                                    </a>
                                                @else
                                                    <span class="text-gray-400 italic text-xs bg-gray-100 px-3 py-1.5 rounded-lg">
                                                        Belum ada WA
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                                        <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <p class="text-gray-500 font-medium text-sm">Belum ada unit pendidikan</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ===================== ASRAMA ===================== --}}
<div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-[#31694E]/10">
    <div class="bg-[#31694E] p-4 sm:p-5 lg:p-6 transition-all duration-300">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 3l3 3m0 0l3-3m-3 3V7" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-lg lg:text-xl font-bold text-white truncate leading-tight">
                        Asrama
                    </h2>
                    <p class="text-[10px] sm:text-xs lg:text-sm text-white/70 truncate">
                        Daftar asrama
                    </p>
                </div>
            </div>
            <div class="flex-shrink-0">
                <span class="bg-white/20 text-white text-[10px] sm:text-xs font-bold px-2.5 py-1 sm:px-4 sm:py-1.5 rounded-full border border-white/10">
                    {{ $asramas->count() }}
                </span>
            </div>
        </div>
    </div>

    <div class="p-5">
        {{-- Add Form (HANYA NAMA) --}}
        <form action="{{ route('admin.home_settings.asramas.store') }}" method="POST" class="mb-6">
            @csrf
            <div class="flex gap-2">
                <input type="text" name="name" placeholder="Nama asrama..." required
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
                <button type="submit"
                    class="bg-[#31694E] text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:from-[#25523a] hover:to-[#3d8560] transition-all duration-200 shadow-sm hover:shadow flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah
                </button>
            </div>
        </form>

        {{-- List --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-[#31694E]">Daftar Asrama</h3>
            </div>

            <div class="space-y-3 max-h-80 overflow-y-auto pr-2">
                @forelse ($asramas as $asrama)
                    <div class="bg-gray-50 rounded-lg border border-gray-200 hover:border-[#31694E]/30 transition-colors duration-200 overflow-hidden">
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-semibold text-[#31694E] text-sm">{{ $asrama->name }}</h4>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    {{-- Edit Button --}}
                                    <button type="button" onclick="openEditAsramaDialog('{{ $asrama->id }}', '{{ addslashes($asrama->name) }}', '{{ $asrama->whatsapp_number }}', '{{ $asrama->google_drive_link }}')"
                                        class="text-amber-600 hover:text-amber-800 hover:bg-amber-50 p-2 rounded-lg transition-colors duration-200"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    {{-- Delete Button --}}
                                    <form action="{{ route('admin.home_settings.asramas.destroy', $asrama->id) }}"
                                        method="POST" onsubmit="return confirm('Hapus asrama ini?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition-colors duration-200"
                                            title="Hapus">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Google Drive Link Form --}}
                            <form action="{{ route('admin.home_settings.asramas.updateLink', $asrama->id) }}"
                                method="POST" class="space-y-2 mb-3">
                                @csrf
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Google Drive Link</label>
                                    <div class="flex gap-2">
                                        <input type="url" name="google_drive_link"
                                            value="{{ $asrama->google_drive_link }}"
                                            placeholder="https://drive.google.com/..."
                                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
                                        <button type="submit"
                                            class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium px-3 py-2 rounded-lg transition-all duration-200 shadow-sm hover:shadow whitespace-nowrap">
                                            Simpan
                                        </button>
                                    </div>
                                </div>
                            </form>

                            {{-- WhatsApp Number Form --}}
                            <form action="{{ route('admin.home_settings.asramas.updateWhatsapp', $asrama->id) }}"
                                method="POST" class="space-y-2">
                                @csrf
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                                    <div class="flex gap-2">
                                        <input type="text" name="whatsapp_number"
                                            value="{{ $asrama->whatsapp_number }}"
                                            placeholder="Contoh: 62812345678 atau 081234567890"
                                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors"
                                            pattern="^(\+62|62|0)[0-9]{9,12}$">
                                        <button type="submit"
                                            class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium px-3 py-2 rounded-lg transition-all duration-200 shadow-sm hover:shadow whitespace-nowrap">
                                            Simpan
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Format: 62xxxxx atau 0xxxxx (10-14 digit)
                                    </p>
                                </div>
                            </form>

                            {{-- Link Preview --}}
                            <div class="flex gap-2 mt-3 flex-wrap">
                                @if ($asrama->google_drive_link)
                                    <a href="{{ $asrama->google_drive_link }}" target="_blank"
                                        class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 text-xs font-medium bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-all duration-200">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Buka Drive
                                    </a>
                                @else
                                    <span class="text-gray-400 italic text-xs bg-gray-100 px-3 py-1.5 rounded-lg">
                                        Belum ada Drive link
                                    </span>
                                @endif

                                @if ($asrama->whatsapp_number)
                                    @php
                                        $wa_number = $asrama->whatsapp_number;
                                        $wa_number = preg_replace('/\D/', '', $wa_number);
                                        if (substr($wa_number, 0, 1) === '0') {
                                            $wa_number = '62' . substr($wa_number, 1);
                                        } elseif (substr($wa_number, 0, 2) !== '62') {
                                            $wa_number = '62' . $wa_number;
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $wa_number }}"
                                        target="_blank"
                                        class="inline-flex items-center gap-2 text-green-600 hover:text-green-800 text-xs font-medium bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-lg transition-all duration-200">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.251.627 4.366 1.711 6.18L0 24l6.519-2.133A11.95 11.95 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z" />
                                        </svg>
                                        Buka WA
                                    </a>
                                @else
                                    <span class="text-gray-400 italic text-xs bg-gray-100 px-3 py-1.5 rounded-lg">
                                        Belum ada WA
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                        <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 3l3 3m0 0l3-3m-3 3V7" />
                        </svg>
                        <p class="text-gray-500 font-medium text-sm">Belum ada asrama</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Edit Asrama Dialog --}}
<div id="editAsramaDialog" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
        <div class="bg-[#31694E] p-6 flex items-center justify-between sticky top-0 z-10">
            <h3 class="text-lg font-bold text-white">Edit Asrama</h3>
            <button type="button" onclick="closeEditAsramaDialog()"
                class="text-white hover:bg-white/20 p-2 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="editAsramaForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Asrama</label>
                <input type="text" id="asramaName" name="name" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp</label>
                <input type="text" id="asramaWhatsapp" name="whatsapp_number"
                    placeholder="Contoh: 62812345678"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors"
                    pattern="^(\+62|62|0)[0-9]{9,12}$">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada. Format: 62xxxxx atau 0xxxxx</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Google Drive Link</label>
                <input type="url" id="asramaLink" name="google_drive_link"
                    placeholder="https://drive.google.com/..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada</p>
            </div>

            <div class="flex gap-3 justify-end pt-2">
                <button type="button" onclick="closeEditAsramaDialog()"
                    class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2.5 text-sm font-medium text-white bg-[#31694E] hover:bg-[#245139] rounded-lg transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditAsramaDialog(asramaId, asramaName, whatsappNumber, googleDriveLink) {
        const dialog = document.getElementById('editAsramaDialog');
        const form = document.getElementById('editAsramaForm');
        const nameInput = document.getElementById('asramaName');
        const whatsappInput = document.getElementById('asramaWhatsapp');
        const linkInput = document.getElementById('asramaLink');
        
        form.action = `/admin/home-settings/asramas/${asramaId}`;
        nameInput.value = asramaName;
        whatsappInput.value = whatsappNumber || '';
        linkInput.value = googleDriveLink || '';
        
        dialog.classList.remove('hidden');
        nameInput.focus();
    }

    function closeEditAsramaDialog() {
        document.getElementById('editAsramaDialog').classList.add('hidden');
    }

    document.getElementById('editAsramaDialog')?.addEventListener('click', function(e) {
        if (e.target === this) closeEditAsramaDialog();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeEditAsramaDialog();
    });
</script>
                
{{-- Edit Unit Dialog (Updated) --}}
<div id="editDialog" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
        <div class="bg-[#31694E] p-6 flex items-center justify-between sticky top-0 z-10">
            <h3 class="text-lg font-bold text-white">Edit Unit Pendidikan</h3>
            <button type="button" onclick="closeEditDialog()"
                class="text-white hover:bg-white/20 p-2 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="editForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Unit Pendidikan</label>
                <input type="text" id="unitName" name="name" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp</label>
                <input type="text" id="unitWhatsapp" name="whatsapp_number"
                    placeholder="Contoh: 62812345678"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors"
                    pattern="^(\+62|62|0)[0-9]{9,12}$">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada. Format: 62xxxxx atau 0xxxxx</p>
            </div>

            {{-- NEW: Google Drive Link Input --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Google Drive Link</label>
                <input type="url" id="unitLink" name="google_drive_link"
                    placeholder="https://drive.google.com/..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada</p>
            </div>

            <div class="flex gap-3 justify-end pt-2">
                <button type="button" onclick="closeEditDialog()"
                    class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2.5 text-sm font-medium text-white bg-[#31694E] hover:bg-[#245139] rounded-lg transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditUnitDialog(unitId, unitName, whatsappNumber, googleDriveLink) {
        const dialog = document.getElementById('editDialog');
        const form = document.getElementById('editForm');
        const nameInput = document.getElementById('unitName');
        const whatsappInput = document.getElementById('unitWhatsapp');
        const linkInput = document.getElementById('unitLink');  // NEW
        
        form.action = `/admin/home-settings/units/${unitId}`;
        nameInput.value = unitName;
        whatsappInput.value = whatsappNumber || '';
        linkInput.value = googleDriveLink || '';  // NEW
        
        dialog.classList.remove('hidden');
        nameInput.focus();
    }

    function closeEditDialog() {
        document.getElementById('editDialog').classList.add('hidden');
    }

    document.getElementById('editDialog')?.addEventListener('click', function(e) {
        if (e.target === this) closeEditDialog();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeEditDialog();
    });
</script>
                
                {{-- ===================== SYARAT PENDAFTARAN ===================== --}}
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-[#31694E]/10 mt-12">
                    
                    <div class="bg-[#31694E] p-4 sm:p-5 lg:p-6 transition-all duration-300">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-lg lg:text-xl font-bold text-white truncate leading-tight">
                                        Syarat Pendaftaran
                                    </h2>
                                    <p class="text-[10px] sm:text-xs lg:text-sm text-white/70 truncate">
                                        Persyaratan umum
                                    </p>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="bg-white/20 text-white text-[10px] sm:text-xs font-bold px-2.5 py-1 sm:px-4 sm:py-1.5 rounded-full border border-white/10">
                                    {{ $requirements->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                
                    <div class="p-5">
                        {{-- Add Form --}}
                        <form action="{{ route('admin.home_settings.requirement.store') }}" method="POST" class="mb-6">
                            @csrf
                            <div class="flex gap-2">
                                <input type="text" name="text" placeholder="Tambah syarat baru..." required
                                    class="flex-1 border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
                                <button type="submit"
                                    class="bg-[#31694E] text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:from-[#25523a] hover:to-[#3d8560] transition-all duration-200 shadow-sm hover:shadow flex items-center gap-2 whitespace-nowrap">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Tambah
                                </button>
                            </div>
                        </form>
                
                        {{-- List --}}
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-semibold text-[#31694E]">Daftar Syarat</h3>
                            </div>
                
                            <ul class="space-y-2 max-h-80 overflow-y-auto pr-2">
                                @forelse ($requirements as $req)
                                    <li class="flex justify-between items-center p-3 bg-gray-50 rounded-lg border border-gray-200 hover:border-[#31694E]/30 transition-colors duration-200">
    <div class="flex items-start gap-3 flex-1">
        <div class="w-6 h-6 rounded-full bg-[#31694E]/10 flex items-center justify-center flex-shrink-0">
            <span class="text-[#31694E] text-xs font-bold">{{ $loop->iteration }}</span>
        </div>
        <div class="text-gray-700 text-sm whitespace-pre-line break-words leading-relaxed flex-1">{{ trim($req->text) }}</div>
    </div>
    <div class="flex items-center gap-2 flex-shrink-0">
        {{-- Edit Button - GANTI DENGAN INI --}}
        <button type="button" 
            onclick="openEditRequirementDialog('{{ $req->id }}', {{ json_encode($req->text) }})"
            class="text-amber-600 hover:text-amber-800 hover:bg-amber-50 p-2 rounded-lg transition-colors duration-200"
            title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </button>

        {{-- Delete Button --}}
        <form action="{{ route('admin.home_settings.requirement.destroy', $req->id) }}" method="POST" class="inline">
            @csrf @method('DELETE')
            <button type="submit" onclick="return confirm('Hapus syarat ini?')"
                class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition-colors duration-200"
                title="Hapus">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                        clip-rule="evenodd" />
                </svg>
            </button>
        </form>
    </div>
</li>

                                @empty
                                    <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                                        <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-gray-500 font-medium text-sm">Belum ada syarat pendaftaran</p>
                                    </div>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div id="editRequirementDialog" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="bg-[#31694E] p-6 flex items-center justify-between sticky top-0 z-10">
            <h3 class="text-lg font-bold text-white">Edit Syarat Pendaftaran</h3>
            <button type="button" onclick="closeEditRequirementDialog()"
                class="text-white hover:bg-white/20 p-2 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="editRequirementForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Teks Syarat</label>
                <p class="text-xs text-gray-500 mb-2">Gunakan ENTER untuk membuat baris baru</p>
                <textarea id="requirementText" name="text" required rows="8"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors font-mono resize-none"
                    placeholder="Contoh:&#10;Upload file:&#10;• file 1&#10;• file 2"></textarea>
                    <p class="text-xs text-gray-500 mt-1">
                        <span id="charCount">0</span> / 10.000 karakter
                    </p>
                    
                    <script>
                        const textarea = document.getElementById('requirementText');
                        const counter = document.getElementById('charCount');
                        
                        textarea.addEventListener('input', function() {
                            counter.textContent = this.value.length;
                        });
                    </script>
            </div>

            {{-- Preview --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-xs font-semibold text-blue-900 mb-2">Preview:</p>
                <div id="requirementPreview" class="text-sm text-blue-800 whitespace-pre-wrap break-words leading-relaxed font-mono">
                    <span class="text-gray-400">Preview akan muncul di sini...</span>
                </div>
            </div>

            <div class="flex gap-3 justify-end pt-2">
                <button type="button" onclick="closeEditRequirementDialog()"
                    class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2.5 text-sm font-medium text-white bg-[#31694E] hover:bg-[#245139] rounded-lg transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditRequirementDialog(reqId, reqText) {
        const dialog = document.getElementById('editRequirementDialog');
        const form = document.getElementById('editRequirementForm');
        const textInput = document.getElementById('requirementText');
        
        // reqText sudah berupa string yang benar dari json_encode
        // Tinggal langsung set saja
        form.action = `/admin/home-settings/requirements/${reqId}/update`;
        textInput.value = reqText;
        
        // Update preview
        updateRequirementPreview();
        
        // Show dialog
        dialog.classList.remove('hidden');
        textInput.focus();
    }

    function closeEditRequirementDialog() {
        const dialog = document.getElementById('editRequirementDialog');
        dialog.classList.add('hidden');
    }

    function updateRequirementPreview() {
        const textInput = document.getElementById('requirementText');
        const preview = document.getElementById('requirementPreview');
        
        if (textInput.value.trim()) {
            preview.textContent = textInput.value;
        } else {
            preview.innerHTML = '<span class="text-gray-400">Preview akan muncul di sini...</span>';
        }
    }

    // Update preview saat user mengetik
    document.getElementById('requirementText')?.addEventListener('input', updateRequirementPreview);

    // Close dialog when clicking outside
    document.getElementById('editRequirementDialog')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditRequirementDialog();
        }
    });

    // Close dialog with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditRequirementDialog();
        }
    });
</script>

                {{-- ===================== ALUR PENDAFTARAN ===================== --}}
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-[#31694E]/10 mt-12">
                    
                    <div class="bg-[#31694E] p-4 sm:p-5 lg:p-6 transition-all duration-300">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-lg lg:text-xl font-bold text-white truncate leading-tight">
                                        Alur Pendaftaran
                                    </h2>
                                    <p class="text-[10px] sm:text-xs lg:text-sm text-white/70 truncate">
                                        Tahapan pendaftaran
                                    </p>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="bg-white/20 text-white text-[10px] sm:text-xs font-bold px-2.5 py-1 sm:px-4 sm:py-1.5 rounded-full border border-white/10">
                                    {{ $flows->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                
                    <div class="p-5">
                        {{-- Add Form --}}
                        <form action="{{ route('admin.home_settings.flow.store') }}" method="POST" class="mb-6">
                            @csrf
                            <div class="grid grid-cols-4 gap-3 mb-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Step</label>
                                    <input type="number" name="step_number" placeholder="1" min="1" required
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
                                </div>
                                <div class="col-span-3">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi</label>
                                    <input type="text" name="text" placeholder="Deskripsi langkah..." required
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
                                </div>
                            </div>
                            <button type="submit"
                                class="w-full bg-[#31694E] text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:from-[#25523a] hover:to-[#3d8560] transition-all duration-200 shadow-sm hover:shadow flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Tambah Langkah
                            </button>
                        </form>
                
                        {{-- List --}}
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-semibold text-[#31694E]">Daftar Alur</h3>
                                <span class="text-xs text-gray-500">Urutan langkah</span>
                            </div>
                
                            <ul class="space-y-2 max-h-80 overflow-y-auto pr-2">
                                @forelse ($flows->sortBy('step_number') as $flow)
                                    <li class="flex justify-between items-start p-3 bg-gray-50 rounded-lg border border-gray-200 hover:border-[#31694E]/30 transition-colors duration-200">
    <div class="flex items-start gap-3 flex-1">
        <div class="flex-shrink-0 flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-[#31694E] to-[#4a9b6f] text-white text-xs font-bold">
            {{ $flow->step_number }}
        </div>
        <div class="text-gray-700 text-sm whitespace-pre-line break-words leading-relaxed flex-1">{{ trim($flow->text) }}</div>
    </div>
    <div class="flex items-center gap-2 flex-shrink-0">
        {{-- Edit Button - GANTI DENGAN INI --}}
        <button type="button" 
            onclick="openEditFlowDialog('{{ $flow->id }}', '{{ $flow->step_number }}', {{ json_encode($flow->text) }})"
            class="text-amber-600 hover:text-amber-800 hover:bg-amber-50 p-2 rounded-lg transition-colors duration-200"
            title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </button>

        {{-- Delete Button --}}
        <form action="{{ route('admin.home_settings.flow.destroy', $flow->id) }}" method="POST" class="inline">
            @csrf @method('DELETE')
            <button type="submit" onclick="return confirm('Hapus langkah ini?')"
                class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition-colors duration-200"
                title="Hapus">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                        clip-rule="evenodd" />
                </svg>
            </button>
        </form>
    </div>
</li>
                                @empty
                                    <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                                        <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                        <p class="text-gray-500 font-medium text-sm">Belum ada alur pendaftaran</p>
                                    </div>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                
                {{-- Edit Flow Dialog --}}
<div id="editFlowDialog" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="bg-[#31694E] p-6 flex items-center justify-between sticky top-0 z-10">
            <h3 class="text-lg font-bold text-white">Edit Alur Pendaftaran</h3>
            <button type="button" onclick="closeEditFlowDialog()"
                class="text-white hover:bg-white/20 p-2 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="editFlowForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Langkah</label>
                <input type="number" id="flowStepNumber" name="step_number" min="1" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Langkah</label>
                <p class="text-xs text-gray-500 mb-2">Gunakan ENTER untuk membuat baris baru</p>
                <textarea id="flowText" name="text" required rows="6"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-[#31694E] focus:ring-1 focus:ring-[#31694E] focus:outline-none transition-colors font-mono resize-none"></textarea>
                    <p class="text-xs text-gray-500 mt-1">
                        <span id="charCount">0</span> / 10.000 karakter
                    </p>
                    
                    <script>
                        const textarea = document.getElementById('requirementText');
                        const counter = document.getElementById('charCount');
                        
                        textarea.addEventListener('input', function() {
                            counter.textContent = this.value.length;
                        });
                    </script>
            </div>

            {{-- Preview --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-xs font-semibold text-blue-900 mb-2">Preview:</p>
                <div id="flowPreview" class="text-sm text-blue-800 whitespace-pre-wrap break-words leading-relaxed font-mono">
                    <span class="text-gray-400">Preview akan muncul di sini...</span>
                </div>
            </div>

            <div class="flex gap-3 justify-end pt-2">
                <button type="button" onclick="closeEditFlowDialog()"
                    class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2.5 text-sm font-medium text-white bg-[#31694E] hover:bg-[#245139] rounded-lg transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditFlowDialog(flowId, stepNumber, flowText) {
        const dialog = document.getElementById('editFlowDialog');
        const form = document.getElementById('editFlowForm');
        const stepInput = document.getElementById('flowStepNumber');
        const textInput = document.getElementById('flowText');
        
        // flowText sudah berupa string yang benar dari json_encode
        // Tinggal langsung set saja
        form.action = `/admin/home-settings/flows/${flowId}/update`;
        stepInput.value = stepNumber;
        textInput.value = flowText;
        
        // Update preview
        updateFlowPreview();
        
        // Show dialog
        dialog.classList.remove('hidden');
        stepInput.focus();
    }

    function closeEditFlowDialog() {
        const dialog = document.getElementById('editFlowDialog');
        dialog.classList.add('hidden');
    }

    function updateFlowPreview() {
        const textInput = document.getElementById('flowText');
        const preview = document.getElementById('flowPreview');
        
        if (textInput.value.trim()) {
            preview.textContent = textInput.value;
        } else {
            preview.innerHTML = '<span class="text-gray-400">Preview akan muncul di sini...</span>';
        }
    }

    // Update preview saat user mengetik
    document.getElementById('flowText')?.addEventListener('input', updateFlowPreview);

    // Close dialog when clicking outside
    document.getElementById('editFlowDialog')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditFlowDialog();
        }
    });

    // Close dialog with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditFlowDialog();
        }
    });
</script>

            </div>

            {{-- ===================== PENGATURAN TOMBOL DAFTAR ===================== --}}
                <div
                    class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-[#31694E]/10 mt-12">
                    <div class="bg-[#31694E] p-4 sm:p-5 lg:p-6 transition-all duration-300">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 15l-2 5L9 9l11 4-5 2z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-lg lg:text-xl font-bold text-white truncate leading-tight">
                                        Status Pendaftaran
                                    </h2>
                                    <p class="text-[10px] sm:text-xs lg:text-sm text-white/70 truncate">
                                        Tombol utama
                                    </p>
                                </div>
                            </div>
                            <div
                                class="w-3 h-3 rounded-full {{ $setting->show_register_button ? 'bg-green-400' : 'bg-red-400' }}">
                            </div>
                        </div>
                    </div>
                

                    <div class="p-5">
                        <div class="space-y-4">
                            <div class="text-center">
                                <div class="inline-flex items-center gap-2 bg-gray-50 px-4 py-2 rounded-full mb-2">
                                    <span
                                        class="w-2 h-2 rounded-full {{ $setting->show_register_button ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                    <span
                                        class="text-sm font-medium {{ $setting->show_register_button ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $setting->show_register_button ? 'Pendaftaran DIBUKA' : 'Pendaftaran DITUTUP' }}
                                    </span>
                                </div>
                                <p class="text-gray-600 text-sm mb-4">
                                    {{ $setting->show_register_button
                                        ? 'Tombol "Daftar Sekarang" sedang aktif dan dapat diakses oleh calon pendaftar'
                                        : 'Tombol "Daftar Sekarang" tidak ditampilkan di halaman utama' }}
                                </p>
                            </div>

                            <form action="{{ route('admin.home_settings.toggle_register_button') }}" method="POST"
                                class="space-y-3">
                                @csrf
                                <button type="submit"
                                    class="w-full {{ $setting->show_register_button
                                        ? 'bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700'
                                        : 'bg-gradient-to-r from-[#31694E] to-[#4a9b6f] hover:from-[#25523a] hover:to-[#3d8560]' }} 
                                       text-white font-medium px-6 py-3.5 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg text-sm flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="{{ $setting->show_register_button ? 'M6 18L18 6M6 6l12 12' : 'M13 10V3L4 14h7v7l9-11h-7z' }}" />
                                    </svg>
                                    {{ $setting->show_register_button ? 'Tutup Pendaftaran' : 'Buka Pendaftaran' }}
                                </button>
                            </form>

                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0 mt-0.5">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600">
                                            <span class="font-medium">Catatan:</span>
                                            {{ $setting->show_register_button
                                                ? 'Jika ditutup, calon pendaftar tidak dapat mengakses formulir pendaftaran'
                                                : 'Jika dibuka, calon pendaftar dapat langsung mengakses formulir pendaftaran' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            {{-- Footer Note --}}
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-400">
                    Perubahan disimpan secara otomatis. Terakhir diperbarui:
                    <span class="font-medium">{{ \Carbon\Carbon::now()->format('d M Y, H:i') }}</span>
                </p>
            </div>
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }

        /* Custom scrollbar */
        .overflow-y-auto::-webkit-scrollbar {
            width: 4px;
        }

        .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
    </style>
@endsection

