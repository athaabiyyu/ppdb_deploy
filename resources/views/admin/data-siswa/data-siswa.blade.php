@extends('layouts.app_admin')

@section('title', "Data Pendaftaran | Yayasan Mamba'ul Ma'arif")

@php
    $deleteRoute = '/admin/api/student/delete-from-school';

    $groupedByJenjang = [];
    foreach ($lembagaList as $lembaga => $students) {
        $jenjang = $students->first()?->jenjang ?? 'Lainnya';
        if (!isset($groupedByJenjang[$jenjang])) {
            $groupedByJenjang[$jenjang] = [];
        }
        $groupedByJenjang[$jenjang][$lembaga] = $students;
    }
@endphp

<style>
    .animate-fadeIn {
        animation: fadeIn 0.3s ease-out forwards;
    }

    #tabContent>div>div:nth-child(n+2) {
        animation: fadeIn 0.3s ease-out forwards;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }
</style>

@section('content')
    <div class="min-h-screen bg-[#F7FAF8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 sm:mb-8">
                <div class="[&>*]:!mb-0">
                    @include('components.header-admin', [
                        'title' => 'Data Pendaftar',
                        'description' => 'Lihat Detail dan Export Data Pendaftar',
                    ])
                </div>

                <a href="{{ route('admin.pendaftaran.create') }}"
                    class="inline-flex items-center justify-center gap-2 bg-[#31694E] hover:bg-[#1f4533] text-white px-5 py-3 rounded-xl font-bold transition-all duration-200 shadow-md hover:shadow-lg active:scale-95 text-sm sm:text-base self-start sm:self-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Pendaftaran
                </a>
            </div>

            {{-- Panel Pencarian & Filter Jenjang --}}
            <div class="mb-8 sm:mb-10 bg-[#31694E] rounded-2xl shadow-md p-4 sm:p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    {{-- Search Input --}}
                    <div class="flex-1 lg:max-w-xl">
                        <div class="relative flex items-center">
                            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 sm:w-5 sm:h-5 text-slate-400 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>

                            <input type="text" id="studentSearchInput"
                                placeholder="Cari nama, no. reg, NISN, asal sekolah... (tekan Enter)"
                                class="w-full pl-10 sm:pl-11 pr-28 py-2.5 sm:py-3 rounded-xl bg-white border border-transparent focus:border-white/60 focus:ring-2 focus:ring-white/30 outline-none transition text-xs sm:text-sm text-slate-700 placeholder-slate-400 shadow-sm">

                            {{-- Area Kanan Input: Tombol Hapus Merah + Badge Panduan Enter --}}
                            <div class="absolute right-2.5 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                                <button type="button" id="clearSearchBtn"
                                    class="hidden items-center justify-center w-6 h-6 rounded-lg bg-red-100 hover:bg-red-200 text-red-600 transition-all active:scale-95"
                                    title="Hapus pencarian">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>

                                <kbd
                                    class="pointer-events-none select-none inline-flex items-center gap-1 px-2 py-1 rounded-md bg-slate-100 border border-slate-200 text-[10px] sm:text-xs font-semibold text-slate-500">
                                    Enter ↵
                                </kbd>
                            </div>
                        </div>
                    </div>

                    {{-- Filter Jenjang Pills (Dinamis dari array_keys($groupedByJenjang)) --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs sm:text-sm font-medium text-white/80 mr-1">Jenjang:</span>
                        <button type="button"
                            class="filter-btn filter-all px-4 py-1.5 sm:py-2 rounded-full font-semibold transition-all duration-200 text-xs sm:text-sm bg-white text-[#31694E] shadow-sm"
                            data-filter="all">
                            Semua Jenjang
                        </button>
                        @foreach (array_keys($groupedByJenjang) as $jenjang)
                            <button type="button"
                                class="filter-btn px-4 py-1.5 sm:py-2 rounded-full font-semibold transition-all duration-200 text-xs sm:text-sm bg-white/15 text-white hover:bg-white/25"
                                data-filter="{{ str_replace(' ', '-', $jenjang) }}" data-jenjang="{{ $jenjang }}">
                                {{ $jenjang }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Content Jenjang --}}
            @foreach ($groupedByJenjang as $jenjang => $lembagaByJenjang)
                <div class="jenjang-section" data-jenjang="{{ str_replace(' ', '-', $jenjang) }}">

                    {{-- Tables per Lembaga --}}
                    @foreach ($lembagaByJenjang as $lembaga => $students)
                        <div id="lembaga-{{ substr(md5($lembaga), 0, 8) }}"
                            class="bg-white shadow-md rounded-2xl mb-8 sm:mb-10 border border-slate-200/80 overflow-hidden">

                            {{-- Card Header --}}
                            <div
                                class="p-5 sm:p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <h3 class="text-lg sm:text-xl font-bold text-[#31694E] truncate"
                                            title="{{ $lembaga }}">
                                            {{ $lembaga }}
                                        </h3>
                                        <span
                                            class="px-2.5 py-0.5 rounded-md text-xs font-bold uppercase bg-slate-100 text-slate-600">
                                            {{ $jenjang }}
                                        </span>
                                    </div>
                                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                                        Total: <span class="font-semibold text-[#31694E]">{{ $students->total() }}</span>
                                        siswa terdaftar
                                    </p>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-2.5 w-full lg:w-auto">
                                    <a href="{{ route('admin.export_csv', $lembaga) }}"
                                        class="w-full sm:w-auto text-center bg-orange-100 hover:bg-orange-200 text-orange-700 px-4 py-2 rounded-xl font-bold transition-all duration-200 active:scale-95 text-xs sm:text-sm flex items-center justify-center gap-2 whitespace-nowrap">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                        Export Data Siswa
                                    </a>

                                    @if (\App\Helpers\AdminHelper::isSuperAdmin())
                                        <button type="button"
                                            class="btn-delete-all w-full sm:w-auto text-center bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-xl font-bold transition-all duration-200 active:scale-95 text-xs sm:text-sm flex items-center justify-center gap-2 whitespace-nowrap"
                                            data-lembaga="{{ $lembaga }}" data-count="{{ $students->total() }}">
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                            Hapus Semua Data
                                        </button>
                                    @endif
                                </div>
                            </div>

                            {{-- Table --}}
                            <div class="overflow-x-auto">
                                <table class="w-full text-xs sm:text-sm">
                                    <thead>
                                        <tr class="bg-[#31694E] text-white text-[11px] sm:text-xs uppercase tracking-wider">
                                            <th class="px-4 sm:px-6 py-3.5 text-left font-bold">ID</th>
                                            <th class="px-4 sm:px-6 py-3.5 text-left font-bold">No. Registrasi</th>
                                            <th class="px-4 sm:px-6 py-3.5 text-left font-bold">Nama Siswa</th>
                                            <th class="hidden md:table-cell px-4 sm:px-6 py-3.5 text-left font-bold">
                                                NISN</th>
                                            <th class="hidden lg:table-cell px-4 sm:px-6 py-3.5 text-left font-bold">
                                                Asal Sekolah</th>
                                            <th class="px-4 sm:px-6 py-3.5 text-right font-bold">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody
                                        class="divide-y divide-slate-100 lembaga-table-{{ str_replace(' ', '-', $lembaga) }}"
                                        data-lembaga="{{ str_replace(' ', '-', $lembaga) }}">
                                        @forelse ($students as $s)
                                            <tr
                                                class="hover:bg-gradient-to-r hover:from-[#31694E]/5 hover:to-[#4a9b6f]/5 transition-colors duration-150">
                                                <td class="px-4 sm:px-6 py-3.5 font-medium text-slate-700">
                                                    <span
                                                        class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-[#31694E]/10 text-[#31694E] font-bold text-xs">
                                                        {{ $s->id }}
                                                    </span>
                                                </td>
                                                <td class="px-4 sm:px-6 py-3.5 text-slate-600 font-mono truncate">
                                                    {{ $s->registration_number }}</td>
                                                <td class="px-4 sm:px-6 py-3.5 font-semibold text-slate-800 uppercase">
                                                    {{ $s->nama }}</td>
                                                <td
                                                    class="hidden md:table-cell px-4 sm:px-6 py-3.5 text-slate-600 font-mono truncate">
                                                    {{ $s->nisn }}</td>
                                                <td
                                                    class="hidden lg:table-cell px-4 sm:px-6 py-3.5 text-slate-600 truncate">
                                                    {{ ucfirst(strtolower($s->sekolah_asal)) }}</td>
                                                <td class="px-4 sm:px-6 py-3.5">
                                                    <div
                                                        class="flex items-center justify-end gap-1.5 flex-wrap lg:flex-nowrap">
                                                        {{-- Tombol Detail --}}
                                                        <button type="button"
                                                            class="btn-detail
                                                               bg-blue-100 hover:bg-blue-200
                                                               text-blue-700
                                                               px-3 py-1.5
                                                               rounded-full font-semibold
                                                               transition-all duration-200
                                                               hover:shadow-sm active:scale-95
                                                               text-xs
                                                               inline-flex items-center justify-center gap-1"
                                                            data-student-id="{{ $s->id }}"
                                                            data-lembaga="{{ $lembaga }}">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                                </path>
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                                </path>
                                                            </svg>
                                                            <span>Detail</span>
                                                        </button>

                                                        {{-- Tombol Edit --}}
                                                        <button type="button"
                                                            class="btn-edit
                                                               bg-purple-100 hover:bg-purple-200
                                                               text-purple-700
                                                               px-3 py-1.5
                                                               rounded-full font-semibold
                                                               transition-all duration-200
                                                               hover:shadow-sm active:scale-95
                                                               text-xs
                                                               inline-flex items-center justify-center gap-1"
                                                            data-student-id="{{ $s->id }}">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                                </path>
                                                            </svg>
                                                            <span>Edit</span>
                                                        </button>

                                                        {{-- Tombol Cetak --}}
                                                        <a href="{{ route('admin.siswa.print', $s->id) }}"
                                                            target="_blank"
                                                            class="bg-green-100 hover:bg-green-200
                                                              text-green-700
                                                              px-3 py-1.5
                                                              rounded-full font-semibold
                                                              transition-all duration-200
                                                              hover:shadow-sm active:scale-95
                                                              text-xs
                                                              inline-flex items-center justify-center gap-1
                                                              no-print"
                                                            title="Cetak">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                                                </path>
                                                            </svg>
                                                            <span>Cetak</span>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="px-6 py-10 text-center text-slate-500 text-sm">
                                                    Tidak ada data siswa yang ditemukan pada lembaga ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Pagination Custom Seperti Gambar Referensi --}}
                            @if ($students->hasPages())
                                @php
                                    $currentPage = $students->currentPage();
                                    $lastPage = $students->lastPage();
                                    $elements = [];

                                    if ($lastPage <= 6) {
                                        for ($i = 1; $i <= $lastPage; $i++) {
                                            $elements[] = $i;
                                        }
                                    } else {
                                        if ($currentPage <= 3) {
                                            $elements = [1, 2, 3, 4, '...', $lastPage];
                                        } elseif ($currentPage >= $lastPage - 2) {
                                            $elements = [
                                                1,
                                                '...',
                                                $lastPage - 3,
                                                $lastPage - 2,
                                                $lastPage - 1,
                                                $lastPage,
                                            ];
                                        } else {
                                            $elements = [
                                                1,
                                                '...',
                                                $currentPage - 1,
                                                $currentPage,
                                                $currentPage + 1,
                                                '...',
                                                $lastPage,
                                            ];
                                        }
                                    }
                                @endphp

                                <div
                                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-5 sm:px-6 py-4 bg-white border-t border-slate-100">
                                    <div class="text-xs sm:text-sm text-slate-500 text-center sm:text-left">
                                        Menampilkan <span
                                            class="font-semibold text-slate-700">{{ $students->firstItem() }}–{{ $students->lastItem() }}</span>
                                        dari <span class="font-semibold text-slate-700">{{ $students->total() }}</span>
                                        siswa
                                    </div>

                                    <nav aria-label="Pagination"
                                        class="flex items-center justify-center sm:justify-end gap-1.5 flex-wrap">
                                        {{-- Tombol Previous (<) --}}
                                        @if ($students->onFirstPage())
                                            <span
                                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-300 flex items-center justify-center cursor-not-allowed">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </span>
                                        @else
                                            <a href="{{ $students->previousPageUrl() }}"
                                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 hover:border-[#31694E]/40 text-slate-600 flex items-center justify-center transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </a>
                                        @endif

                                        {{-- Nomor Halaman --}}
                                        @foreach ($elements as $el)
                                            @if ($el === '...')
                                                <span
                                                    class="px-1.5 text-slate-400 text-xs sm:text-sm select-none">...</span>
                                            @elseif ($el === $currentPage)
                                                <span
                                                    class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-[#31694E] text-white font-bold text-xs sm:text-sm flex items-center justify-center shadow-sm">
                                                    {{ $el }}
                                                </span>
                                            @else
                                                <a href="{{ $students->url($el) }}"
                                                    class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 hover:border-[#31694E]/40 text-slate-700 font-semibold text-xs sm:text-sm flex items-center justify-center transition-all">
                                                    {{ $el }}
                                                </a>
                                            @endif
                                        @endforeach

                                        {{-- Tombol Next (>) --}}
                                        @if ($students->hasMorePages())
                                            <a href="{{ $students->nextPageUrl() }}"
                                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 hover:border-[#31694E]/40 text-slate-600 flex items-center justify-center transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        @else
                                            <span
                                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-300 flex items-center justify-center cursor-not-allowed">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 5l7 7-7 7" />
                                                </svg>
                                            </span>
                                        @endif
                                    </nav>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <!-- Detail Modal dengan Tab System -->
    <div id="detailModal" class="fixed inset-0 bg-black/50 hidden z-50 overflow-y-auto p-4 sm:p-6">
        <div class="flex items-start justify-center min-h-screen py-6 sm:py-10">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[85vh] overflow-hidden flex flex-col">

                <!-- Modal Header -->
                <div class="sticky top-0 bg-[#31694E] text-white p-4 sm:p-6 shadow-lg z-40">
                    <div class="flex justify-between items-center gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div
                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/20 flex-shrink-0 flex items-center justify-center">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="truncate">
                                <h3 class="text-lg sm:text-2xl font-bold truncate" id="detailStudentName">Detail Siswa
                                </h3>
                                <p class="text-white/70 text-[10px] sm:text-xs tracking-wider uppercase"
                                    id="detailStudentReg">-</p>
                            </div>
                        </div>
                        <button type="button" id="closeModal"
                            class="text-white/80 hover:text-white hover:bg-white/20 p-2 rounded-lg transition-all flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="h-1 bg-white/10 rounded-full overflow-hidden mt-4">
                        <div id="detailProgressBar"
                            class="h-full bg-gradient-to-r from-yellow-400 to-orange-400 transition-all duration-500 ease-out"
                            style="width: 10%"></div>
                    </div>
                </div>

                <div
                    class="bg-white border-b border-slate-200 px-4 sm:px-8 py-3 sm:py-4 sticky top-[88px] sm:top-[104px] z-30 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200">
                                <span
                                    class="flex items-center justify-center w-5 h-5 rounded-full bg-[#31694E] text-white text-[10px] font-bold"
                                    id="detailCurrentPage">1</span>
                                <span class="text-[11px] sm:text-sm text-slate-600 font-medium">
                                    Bagian <span id="detailPageTitle" class="text-[#31694E] ml-1">Data Pribadi</span>
                                </span>
                            </div>
                            <span class="hidden xs:block text-xs text-slate-400">/ <span
                                    id="detailTotalPages">9</span></span>
                        </div>

                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="button" id="detailPrevBtn"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-white border border-slate-300 hover:border-[#31694E] hover:text-[#31694E] text-slate-700 transition-all text-xs font-bold disabled:opacity-30">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                                <span>Prev</span>
                            </button>
                            <button type="button" id="detailNextBtn"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#31694E] hover:bg-[#1f4533] text-white transition-all text-xs font-bold shadow-sm shadow-emerald-200 disabled:opacity-30">
                                <span>Next</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="flex-1 overflow-y-auto bg-gradient-to-b from-slate-50 to-white">
                    <div id="tabContent" class="p-6 sm:p-8">
                        <!-- Content akan di-generate oleh JavaScript -->
                    </div>
                </div>

                <!-- Modal Footer -->
                <div
                    class="sticky bottom-0 bg-white border-t border-slate-200 p-4 sm:p-6 flex flex-col sm:flex-row gap-3 justify-end">
                    <button type="button" id="closeModalBtn"
                        class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 bg-slate-300 hover:bg-slate-400 text-slate-800 text-sm sm:text-base order-2 sm:order-1">
                        Tutup
                    </button>

                    @if (\App\Helpers\AdminHelper::isSuperAdmin())
                        <button type="button" id="deleteBtn"
                            class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 bg-red-500 hover:bg-red-600 text-white text-sm sm:text-base flex items-center justify-center gap-2 order-1 sm:order-2"
                            data-student-id="" data-lembaga="">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                            Hapus Data
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal untuk Hapus -->
    <div id="confirmDeleteModal" class="fixed inset-0 bg-black/50 hidden z-[60] flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
            <!-- Confirmation Header -->
            <div class="bg-red-500 text-white p-4 sm:p-6">
                <h3 class="text-lg sm:text-xl font-bold">Konfirmasi Penghapusan</h3>
            </div>

            <!-- Confirmation Content -->
            <div class="p-4 sm:p-6">
                <p class="text-slate-700 text-sm sm:text-base mb-4">
                    Apakah Anda yakin ingin menghapus data siswa <strong id="confirmStudentName"></strong> dari lembaga
                    <strong id="confirmLembaga"></strong>?
                </p>
                <p class="text-slate-500 text-xs sm:text-sm italic">
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>

            <!-- Confirmation Footer -->
            <div class="bg-slate-100 border-t-2 border-slate-200 p-4 sm:p-6 flex flex-col sm:flex-row gap-3 justify-end">
                <button type="button" id="confirmCancelBtn"
                    class="px-4 sm:px-6 py-2 rounded-lg font-medium transition-all bg-slate-300 hover:bg-slate-400 text-slate-800 text-sm sm:text-base">
                    Batal
                </button>
                <button type="button" id="confirmDeleteBtn"
                    class="px-4 sm:px-6 py-2 rounded-lg font-medium transition-all bg-red-500 hover:bg-red-600 text-white text-sm sm:text-base">
                    Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Semua Data per Lembaga -->
    <div id="deleteAllModal"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs hidden z-[60] flex items-center justify-center p-4">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-200/80 animate-fadeIn">
            {{-- Header --}}
            <div
                class="bg-gradient-to-r from-red-600 to-red-700 text-white px-5 py-4 sm:px-6 sm:py-5 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold leading-tight">Hapus Semua Data</h3>
                        <p class="text-red-100 text-xs mt-0.5">Konfirmasi penghapusan permanen per lembaga</p>
                    </div>
                </div>

                <button type="button" id="deleteAllCloseIcon"
                    class="text-white/80 hover:text-white hover:bg-white/15 p-1.5 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="p-5 sm:p-6 space-y-4">
                {{-- Ringkasan Target Hapus --}}
                <div class="bg-red-50 border border-red-200/80 rounded-xl p-4 flex items-start gap-3">
                    <div
                        class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <div class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        <p>
                            Anda akan menghapus <span
                                class="inline-flex items-center px-2 py-0.5 rounded-md bg-red-600 text-white font-bold text-xs"><span
                                    id="deleteAllCount">0</span> siswa</span> dari lembaga:
                        </p>
                        <p class="font-bold text-red-700 text-sm sm:text-base mt-1" id="deleteAllLembaga">-</p>
                    </div>
                </div>

                {{-- Catatan Penting --}}
                <div
                    class="bg-slate-50 border border-slate-200/80 rounded-xl p-3.5 text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <p class="font-semibold text-slate-700 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Ketentuan Penghapusan:
                    </p>
                    <ul class="list-disc pl-5 space-y-1 text-slate-500">
                        <li>Siswa yang juga terdaftar di lembaga lain hanya akan dilepas dari lembaga ini.</li>
                        <li>Siswa yang hanya terdaftar di lembaga ini akan <span class="font-semibold text-red-600">dihapus
                                total beserta dokumennya</span> dan tidak dapat dibatalkan.</li>
                    </ul>
                </div>

                {{-- Input Konfirmasi --}}
                <div>
                    <label for="deleteAllInput" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-2">
                        Ketik <span
                            class="font-mono text-red-600 bg-red-50 px-1.5 py-0.5 rounded border border-red-200 select-all"
                            id="deleteAllLembagaHint">-</span> untuk konfirmasi:
                    </label>
                    <input type="text" id="deleteAllInput" autocomplete="off"
                        placeholder="Ketik persis nama lembaga di atas..."
                        class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:border-red-500 focus:ring-2 focus:ring-red-500/20 outline-none transition placeholder-slate-400">
                </div>
            </div>

            {{-- Footer --}}
            <div
                class="bg-slate-50 border-t border-slate-200/80 px-5 py-4 sm:px-6 flex flex-col-reverse sm:flex-row gap-2.5 sm:justify-end">
                <button type="button" id="deleteAllCancelBtn"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl font-semibold transition-all bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs sm:text-sm active:scale-95">
                    Batal
                </button>
                <button type="button" id="deleteAllConfirmBtn" disabled
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl font-bold transition-all bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm shadow-sm inline-flex items-center justify-center gap-2 disabled:opacity-40 disabled:cursor-not-allowed active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Hapus Semua Data
                </button>
            </div>
        </div>
    </div>

    <!-- Document Viewer Modal -->
    <div id="documentViewerModal" class="fixed inset-0 bg-black/50 hidden z-[70] flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col">
            <!-- Modal Header -->
            <div
                class="bg-gradient-to-r from-[#31694E] to-[#4a9b6f] text-white p-4 sm:p-6 flex justify-between items-center">
                <h3 class="text-lg sm:text-2xl font-bold" id="docViewerTitle">Lihat Dokumen</h3>
                <button type="button" id="closeDocViewer"
                    class="text-white hover:bg-white/20 p-2 rounded-lg transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="flex-1 overflow-y-auto p-4 sm:p-6 bg-slate-50 flex items-center justify-center">
                <img id="docImage" src="" alt="Document" class="max-w-full max-h-full object-contain">
            </div>

            <!-- Modal Footer -->
            <div class="bg-slate-100 border-t-2 border-slate-200 p-4 sm:p-6 flex justify-end">
                <button type="button" id="closeDocViewerBtn"
                    class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all bg-slate-300 hover:bg-slate-400 text-slate-800 text-sm sm:text-base">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Edit Modal dengan Tab System -->
    <div id="editModal" class="fixed inset-0 bg-black/50 hidden z-50 overflow-y-auto p-4 sm:p-6">
        <div class="flex items-start justify-center min-h-screen py-6 sm:py-10">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[85vh] overflow-hidden flex flex-col">

                <!-- Modal Header -->
                <div class="sticky top-0 bg-purple-600 text-white p-4 sm:p-6 shadow-lg z-40">
                    <div class="flex justify-between items-center gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div
                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/20 flex-shrink-0 flex items-center justify-center">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </div>
                            <div class="truncate">
                                <h3 class="text-lg sm:text-2xl font-bold truncate" id="editStudentName">Edit Siswa</h3>
                                <p class="text-white/70 text-[10px] sm:text-xs tracking-wider uppercase"
                                    id="editStudentReg">-</p>
                            </div>
                        </div>
                        <button type="button" id="closeEditModal"
                            class="text-white/80 hover:text-white hover:bg-white/20 p-2 rounded-lg transition-all flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="h-1 bg-white/10 rounded-full overflow-hidden mt-4">
                        <div id="editProgressBar"
                            class="h-full bg-gradient-to-r from-pink-400 to-purple-400 transition-all duration-500 ease-out"
                            style="width: 10%"></div>
                    </div>
                </div>

                <div
                    class="bg-white border-b border-slate-200 px-4 sm:px-8 py-3 sm:py-4 sticky top-[88px] sm:top-[104px] z-30 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200">
                                <span
                                    class="flex items-center justify-center w-5 h-5 rounded-full bg-purple-600 text-white text-[10px] font-bold"
                                    id="editCurrentPage">1</span>
                                <span class="text-[11px] sm:text-sm text-slate-600 font-medium">
                                    Bagian <span id="editPageTitle" class="text-purple-600 ml-1">Data Pribadi</span>
                                </span>
                            </div>
                            <span class="hidden xs:block text-xs text-slate-400">/ <span
                                    id="editTotalPages">9</span></span>
                        </div>

                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="button" id="editPrevBtn"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-white border border-slate-300 hover:border-purple-600 hover:text-purple-600 text-slate-700 transition-all text-xs font-bold disabled:opacity-30">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                                <span>Prev</span>
                            </button>
                            <button type="button" id="editNextBtn"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 text-white transition-all text-xs font-bold shadow-sm shadow-purple-200 disabled:opacity-30">
                                <span>Next</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="flex-1 overflow-y-auto bg-gradient-to-b from-slate-50 to-white">
                    <form id="editForm" class="p-6 sm:p-8">
                        @csrf
                        @method('PUT')
                        <div id="editTabContent">
                            <!-- Content akan di-generate oleh JavaScript -->
                        </div>
                    </form>
                </div>

                <!-- Modal Footer -->
                <div
                    class="sticky bottom-0 bg-white border-t border-slate-200 p-4 sm:p-6 flex flex-col sm:flex-row gap-3 justify-end">
                    <button type="button" id="closeEditModalBtn"
                        class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 bg-slate-300 hover:bg-slate-400 text-slate-800 text-sm sm:text-base order-2 sm:order-1">
                        Batal
                    </button>
                    <button type="submit" form="editForm"
                        class="px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 bg-purple-600 hover:bg-purple-700 text-white text-sm sm:text-base flex items-center justify-center gap-2 order-1 sm:order-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('detailModal');
        const closeModal = document.getElementById('closeModal');
        const confirmDeleteModal = document.getElementById('confirmDeleteModal');
        const documentViewerModal = document.getElementById('documentViewerModal');
        const deleteBtn = document.getElementById('deleteBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const confirmCancelBtn = document.getElementById('confirmCancelBtn');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        const closeDocViewer = document.getElementById('closeDocViewer');
        const closeDocViewerBtn = document.getElementById('closeDocViewerBtn');
        let currentStudentData = null;
        let currentDetailPage = 0;
        const editModal = document.getElementById('editModal');
        const closeEditModal = document.getElementById('closeEditModal');
        const closeEditModalBtn = document.getElementById('closeEditModalBtn');
        const editForm = document.getElementById('editForm');
        let currentEditPage = 0;
        let currentEditStudentId = null;
        let currentEditStudentData = null;

        const studentSearchInput = document.getElementById('studentSearchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');

        function getLembagaOptions(jenjang) {
            const jenjangUpper = String(jenjang).toUpperCase();

            if (jenjangUpper.includes('SMP')) {
                return ["SMP Mamba'ul Ma'arif", "MTs Mamba'ul Ma'arif", "MTsN 4 Jombang"];
            } else if (jenjangUpper.includes('SMA')) {
                return ["MA Mu'alimin Mu'alimat Mamba'ul Ma'arif", "SMK Bisri Syansuri", "MAN 4 Jombang"];
            } else if (jenjangUpper.includes('SD')) {
                return ["MI Mamba'ul Ma'arif"];
            }

            return [];
        }

        // Edit Pages
        const EDIT_PAGES = [{
                title: 'Data Pribadi',
                fields: [{
                        label: 'Nama Lengkap',
                        key: 'nama',
                        type: 'text'
                    },
                    {
                        label: 'Jenis Kelamin',
                        key: 'jenis_kelamin',
                        type: 'select',
                        options: ['L', 'P']
                    },
                    {
                        label: 'NISN',
                        key: 'nisn',
                        type: 'text'
                    },
                    {
                        label: 'NIK',
                        key: 'nik',
                        type: 'text'
                    },
                    {
                        label: 'No KK',
                        key: 'no_kk',
                        type: 'text'
                    },
                    {
                        label: 'Agama',
                        key: 'agama',
                        type: 'text'
                    },
                    {
                        label: 'Tempat Lahir',
                        key: 'tempat_lahir',
                        type: 'text'
                    },
                    {
                        label: 'Tanggal Lahir',
                        key: 'tanggal_lahir',
                        type: 'date'
                    },
                    {
                        label: 'Hobi',
                        key: 'hobi',
                        type: 'text'
                    },
                    {
                        label: 'Cita-cita',
                        key: 'cita_cita',
                        type: 'text'
                    },
                    {
                        label: 'Anak Ke',
                        key: 'anak_ke',
                        type: 'number'
                    },
                    {
                        label: 'Jumlah Saudara',
                        key: 'jumlah_saudara',
                        type: 'number'
                    },
                    {
                        label: 'Tinggal Dengan',
                        key: 'tinggal_dengan',
                        type: 'select',
                        options: ['Orang Tua', 'Wali']
                    },
                ]
            },
            {
                title: 'Sekolah Asal',
                fields: [{
                        label: 'Sekolah Asal',
                        key: 'sekolah_asal',
                        type: 'text'
                    },
                    {
                        label: 'NPSN/NSM',
                        key: 'npsn_nsm',
                        type: 'text'
                    },
                    {
                        label: 'Alamat Sekolah Asal',
                        key: 'alamat_sekolah_asal',
                        type: 'textarea'
                    },
                    {
                        label: 'Rencana Tinggal',
                        key: 'rencana_tinggal',
                        type: 'text'
                    },
                    {
                        label: 'Jarak Tempat Tinggal',
                        key: 'jarak_tempat_tinggal',
                        type: 'text'
                    },
                ]
            },
            {
                title: 'Pilihan Lembaga',
                isDynamic: true
            },
            {
                title: 'Data Ayah',
                fields: [{
                        label: 'Nama Ayah',
                        key: 'nama_ayah',
                        type: 'text'
                    },
                    {
                        label: 'NIK Ayah',
                        key: 'nik_ayah',
                        type: 'text'
                    },
                    {
                        label: 'Tempat Lahir Ayah',
                        key: 'tempat_lahir_ayah',
                        type: 'text'
                    },
                    {
                        label: 'Tanggal Lahir Ayah',
                        key: 'tanggal_lahir_ayah',
                        type: 'date'
                    },
                    {
                        label: 'Pendidikan Ayah',
                        key: 'pendidikan_ayah',
                        type: 'select',
                        options: ['SD', 'SMP', 'SMA/SMK', 'Diploma (D1-D4)', 'Sarjana (S1)', 'Magister (S2)',
                            'Doktoral (S3)', ''
                        ]
                    },
                    {
                        label: 'Pekerjaan Ayah',
                        key: 'pekerjaan_ayah',
                        type: 'text'
                    },
                    {
                        label: 'Penghasilan Ayah',
                        key: 'penghasilan_ayah',
                        type: 'text'
                    },
                    {
                        label: 'Status Ayah',
                        key: 'status_ayah',
                        type: 'text'
                    },
                    {
                        label: 'HP Ayah',
                        key: 'hp_ayah',
                        type: 'text'
                    },
                ]
            },
            {
                title: 'Data Ibu',
                fields: [{
                        label: 'Nama Ibu',
                        key: 'nama_ibu',
                        type: 'text'
                    },
                    {
                        label: 'NIK Ibu',
                        key: 'nik_ibu',
                        type: 'text'
                    },
                    {
                        label: 'Tempat Lahir Ibu',
                        key: 'tempat_lahir_ibu',
                        type: 'text'
                    },
                    {
                        label: 'Tanggal Lahir Ibu',
                        key: 'tanggal_lahir_ibu',
                        type: 'date'
                    },
                    {
                        label: 'Pendidikan Ibu',
                        key: 'pendidikan_ibu',
                        type: 'select',
                        options: ['SD', 'SMP', 'SMA/SMK', 'Diploma (D1-D4)', 'Sarjana (S1)', 'Magister (S2)',
                            'Doktoral (S3)', ''
                        ]
                    },
                    {
                        label: 'Pekerjaan Ibu',
                        key: 'pekerjaan_ibu',
                        type: 'text'
                    },
                    {
                        label: 'Penghasilan Ibu',
                        key: 'penghasilan_ibu',
                        type: 'text'
                    },
                    {
                        label: 'Status Ibu',
                        key: 'status_ibu',
                        type: 'text'
                    },
                    {
                        label: 'HP Ibu',
                        key: 'hp_ibu',
                        type: 'text'
                    },
                ]
            },
            {
                title: 'Alamat Orang Tua',
                fields: [{
                        label: 'Alamat KK',
                        key: 'alamat_kk',
                        type: 'textarea'
                    },
                    {
                        label: 'Alamat Sekarang',
                        key: 'alamat_ortu',
                        type: 'textarea'
                    },
                    {
                        label: 'Desa',
                        key: 'desa_ortu',
                        type: 'text'
                    },
                    {
                        label: 'Kecamatan',
                        key: 'kecamatan_ortu',
                        type: 'text'
                    },
                    {
                        label: 'Kabupaten',
                        key: 'kabupaten_ortu',
                        type: 'text'
                    },
                    {
                        label: 'Provinsi',
                        key: 'provinsi_ortu',
                        type: 'text'
                    },
                    {
                        label: 'Kode Pos',
                        key: 'kode_pos_ortu',
                        type: 'text'
                    },
                ]
            },
            {
                title: 'Data Wali',
                fields: [{
                        label: 'Nama Wali',
                        key: 'nama_wali',
                        type: 'text'
                    },
                    {
                        label: 'NIK Wali',
                        key: 'nik_wali',
                        type: 'text'
                    },
                    {
                        label: 'Tempat Lahir Wali',
                        key: 'tempat_lahir_wali',
                        type: 'text'
                    },
                    {
                        label: 'Tanggal Lahir Wali',
                        key: 'tanggal_lahir_wali',
                        type: 'date'
                    },
                    {
                        label: 'Pendidikan Wali',
                        key: 'pendidikan_wali',
                        type: 'select',
                        options: ['SD', 'SMP', 'SMA/SMK', 'Diploma (D1-D4)', 'Sarjana (S1)', 'Magister (S2)',
                            'Doktoral (S3)', ''
                        ]
                    },
                    {
                        label: 'Pekerjaan Wali',
                        key: 'pekerjaan_wali',
                        type: 'text'
                    },
                    {
                        label: 'Penghasilan Wali',
                        key: 'penghasilan_wali',
                        type: 'text'
                    },
                    {
                        label: 'HP Wali',
                        key: 'hp_wali',
                        type: 'text'
                    },
                    {
                        label: 'Alamat Wali',
                        key: 'alamat_wali',
                        type: 'textarea'
                    },
                    {
                        label: 'Desa Wali',
                        key: 'desa_wali',
                        type: 'text'
                    },
                    {
                        label: 'Kecamatan Wali',
                        key: 'kecamatan_wali',
                        type: 'text'
                    },
                    {
                        label: 'Kabupaten Wali',
                        key: 'kabupaten_wali',
                        type: 'text'
                    },
                    {
                        label: 'Provinsi Wali',
                        key: 'provinsi_wali',
                        type: 'text'
                    },
                    {
                        label: 'Kode Pos Wali',
                        key: 'kode_pos_wali',
                        type: 'text'
                    },
                ]
            }
        ];

        document.getElementById('editPrevBtn').addEventListener('click', prevEditPage);
        document.getElementById('editNextBtn').addEventListener('click', nextEditPage);
        closeEditModal.addEventListener('click', () => editModal.classList.add('hidden'));
        closeEditModalBtn.addEventListener('click', () => editModal.classList.add('hidden'));
        editModal.addEventListener('click', (e) => {
            if (e.target === editModal) editModal.classList.add('hidden');
        });
        editForm.addEventListener('submit', (e) => {
            e.preventDefault();
            submitEditForm();
        });

        function nextEditPage() {
            if (currentEditPage < EDIT_PAGES.length - 1) {
                currentEditPage++;
                renderEditPageContent();
            }
        }

        function prevEditPage() {
            if (currentEditPage > 0) {
                currentEditPage--;
                renderEditPageContent();
            }
        }

        function renderEditPageContent() {
            const tabContent = document.getElementById('editTabContent');
            const page = EDIT_PAGES[currentEditPage];
            document.getElementById('editCurrentPage').textContent = currentEditPage + 1;
            document.getElementById('editTotalPages').textContent = EDIT_PAGES.length;
            document.getElementById('editPageTitle').textContent = page.title;
            document.getElementById('editProgressBar').style.width = ((currentEditPage + 1) / EDIT_PAGES.length) * 100 +
                '%';
            document.getElementById('editPrevBtn').disabled = currentEditPage === 0;
            document.getElementById('editNextBtn').disabled = currentEditPage === EDIT_PAGES.length - 1;

            if (page.isDynamic && page.title === 'Pilihan Lembaga') {
                renderDynamicLembagaPage(tabContent);
            } else {
                let html =
                    `<div class="animate-fadeIn space-y-6"><div class="flex items-center gap-3 pb-2 border-b border-slate-100"><div class="w-8 h-8 rounded-lg bg-purple-600 flex items-center justify-center text-white font-bold text-sm">${currentEditPage + 1}</div><h4 class="text-lg font-bold text-slate-800">${page.title}</h4></div><div class="grid grid-cols-1 md:grid-cols-2 gap-6">`;

                page.fields.forEach((field, index) => {
                    const value = getFieldValue(field.key) || '';
                    let input = '';
                    if (field.type === 'select') {
                        input =
                            `<select name="${field.key}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">${field.options.map(opt => `<option value="${opt}" ${value === opt ? 'selected' : ''}>${opt || '-- Kosong --'}</option>`).join('')}</select>`;
                    } else if (field.type === 'textarea') {
                        input =
                            `<textarea name="${field.key}" rows="2" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">${value}</textarea>`;
                    } else {
                        input =
                            `<input type="${field.type}" name="${field.key}" value="${value}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">`;
                    }
                    html +=
                        `<div style="animation: slideUp 0.3s ease-out forwards; animation-delay: ${index * 40}ms; opacity: 0;"><label class="block text-sm font-semibold text-slate-700 mb-2">${field.label}</label>${input}</div>`;
                });
                html += `</div></div>`;
                tabContent.innerHTML = html;
            }
        }

        function renderDynamicLembagaPage(container) {
            const jenjang = currentEditStudentData?.jenjang || 'SD';
            const lembagas = getLembagaOptions(jenjang);

            const pilihan1 = getFieldValue('pilihan_1') || '';
            const jalur = getFieldValue('jalur') || '';
            const sumberInformasi = getFieldValue('sumber_informasi') || '';

            let html = `
        <div class="animate-fadeIn space-y-6">
            <div class="flex items-center gap-3 pb-2 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-purple-600 flex items-center justify-center text-white font-bold text-sm">
                    ${currentEditPage + 1}
                </div>
                <h4 class="text-lg font-bold text-slate-800">Pilihan Lembaga</h4>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div style="animation: slideUp 0.3s ease-out forwards; animation-delay: 0ms; opacity: 0;">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Pilihan Lembaga</label>
                    <select name="pilihan_1" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">
                        ${lembagas.map(lembaga => `<option value="${lembaga}" ${pilihan1 === lembaga ? 'selected' : ''}>${lembaga}</option>`).join('')}
                    </select>
                </div>

                ${jenjang === 'SMA' ? `
                        <div style="animation: slideUp 0.3s ease-out forwards; animation-delay: 80ms; opacity: 0;">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Jalur Pendaftaran</label>
                            <select name="jalur" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">
                                <option value="">-- Pilih Jalur --</option>
                                <option value="regular" ${jalur === 'regular' ? 'selected' : ''}>Jalur Regular</option>
                                <option value="prestasi" ${jalur === 'prestasi' ? 'selected' : ''}>Jalur Prestasi</option>
                            </select>
                        </div>
                        ` : ''}

                <div style="animation: slideUp 0.3s ease-out forwards; animation-delay: 120ms; opacity: 0;">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Sumber Informasi</label>
                    <select name="sumber_informasi" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition" id="sumberInformasiEdit">
                        <option value="">-- Pilih Sumber --</option>
                        <option value="Keluarga/Tetangga" ${sumberInformasi === 'Keluarga/Tetangga' ? 'selected' : ''}>Keluarga / Tetangga</option>
                        <option value="Alumni" ${sumberInformasi === 'Alumni' ? 'selected' : ''}>Alumni</option>
                        <option value="Media Sosial" ${sumberInformasi === 'Media Sosial' ? 'selected' : ''}>Media Sosial</option>
                        <option value="Lainnya" ${sumberInformasi === 'Lainnya' ? 'selected' : ''}>Lainnya</option>
                    </select>
                </div>

                <div id="informasiLainnyaContainerEdit" style="animation: slideUp 0.3s ease-out forwards; animation-delay: 160ms; opacity: 0; display: ${sumberInformasi === 'Lainnya' ? 'block' : 'none'};">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Informasi Lainnya</label>
                    <input type="text" name="informasi_lainnya" value="${getFieldValue('informasi_lainnya') || ''}" placeholder="Tuliskan sumber informasi Anda" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20 outline-none transition">
                </div>
            </div>
        </div>
    `;

            container.innerHTML = html;

            const sumberSelect = container.querySelector('#sumberInformasiEdit');
            if (sumberSelect) {
                sumberSelect.addEventListener('change', function() {
                    const informasiContainer = container.querySelector('#informasiLainnyaContainerEdit');
                    if (informasiContainer) {
                        informasiContainer.style.display = this.value === 'Lainnya' ? 'block' : 'none';
                    }
                });
            }
        }

        function getFieldValue(key) {
            const mapping = {
                'alamat_ortu': 'alamat',
                'desa_ortu': 'desa',
                'kecamatan_ortu': 'kecamatan',
                'kabupaten_ortu': 'kabupaten',
                'provinsi_ortu': 'provinsi',
                'kode_pos_ortu': 'kode_pos',
                'alamat_wali': 'alamat_wali',
                'desa_wali': 'desa_wali',
                'kecamatan_wali': 'kecamatan_wali',
                'kabupaten_wali': 'kabupaten_wali',
                'provinsi_wali': 'provinsi_wali',
                'kode_pos_wali': 'kode_pos_wali',
            };
            if (currentEditStudentData) {
                const actualKey = mapping[key] || key;
                return currentEditStudentData[actualKey] && currentEditStudentData[actualKey] !== '-' ?
                    currentEditStudentData[actualKey] : '';
            }
            return '';
        }

        function openEditModal(studentId, studentData) {
            currentEditStudentId = studentId;
            currentEditStudentData = studentData;
            currentEditPage = 0;
            editModal.classList.remove('hidden');
            document.getElementById('editStudentName').textContent = studentData.nama;
            document.getElementById('editStudentReg').textContent = `Reg: ${studentData.registration_number}`;
            editForm.reset();
            renderEditPageContent();
        }

        function submitEditForm() {
            const formData = new FormData(editForm);
            const data = Object.fromEntries(formData);
            fetch(`/admin/siswa/${currentEditStudentId}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(result => {
                    showSuccessNotification('Data berhasil diperbarui!');
                    editModal.classList.add('hidden');
                    setTimeout(() => location.reload(), 1500);
                })
                .catch(error => {
                    showErrorNotification('Gagal menyimpan data: ' + error.message);
                });
        }

        // Detail Pages
        const DETAIL_PAGES = [{
                title: 'Data Pribadi',
                fields: [{
                    label: 'No Registrasi',
                    key: 'registration_number'
                }, {
                    label: 'Jenjang',
                    key: 'jenjang'
                }, {
                    label: 'Nama Lengkap',
                    key: 'nama'
                }, {
                    label: 'No KK',
                    key: 'no_kk'
                }, {
                    label: 'NIK',
                    key: 'nik'
                }, {
                    label: 'NISN',
                    key: 'nisn'
                }, {
                    label: 'Tempat Lahir',
                    key: 'tempat_lahir'
                }, {
                    label: 'Tanggal Lahir',
                    key: 'tanggal_lahir'
                }, {
                    label: 'Jenis Kelamin',
                    key: 'jenis_kelamin'
                }, {
                    label: 'Agama',
                    key: 'agama'
                }, {
                    label: 'Hobi',
                    key: 'hobi'
                }, {
                    label: 'Cita-cita',
                    key: 'cita_cita'
                }, {
                    label: 'Anak Ke',
                    key: 'anak_ke'
                }, {
                    label: 'Jumlah Saudara',
                    key: 'jumlah_saudara'
                }, {
                    label: 'Tinggal Dengan',
                    key: 'tinggal_dengan'
                }, ]
            },
            {
                title: 'Pilihan Lembaga',
                fields: [{
                    label: 'Pilihan Prioritas 1',
                    key: 'pilihan_1'
                }, {
                    label: 'Pilihan Prioritas 2',
                    key: 'pilihan_2',
                    conditional: true
                }, {
                    label: 'Jalur Pendaftaran',
                    key: 'jalur',
                    conditional: true
                }, ],
                isChoice: true
            },
            {
                title: 'Rencana Tempat Tinggal',
                fields: [{
                    label: 'Rencana Tinggal',
                    key: 'rencana_tinggal'
                }, {
                    label: 'Jarak Tempat Tinggal',
                    key: 'jarak_tempat_tinggal'
                }, ]
            },
            {
                title: 'Sekolah Asal',
                fields: [{
                    label: 'Sekolah Asal',
                    key: 'sekolah_asal'
                }, {
                    label: 'NPSN/NSM',
                    key: 'npsn_nsm'
                }, {
                    label: 'Alamat Sekolah Asal',
                    key: 'alamat_sekolah_asal'
                }, ]
            },
            {
                title: 'Data Ayah',
                fields: [{
                    label: 'Nama Ayah',
                    key: 'nama_ayah'
                }, {
                    label: 'NIK Ayah',
                    key: 'nik_ayah'
                }, {
                    label: 'Tempat Lahir Ayah',
                    key: 'tempat_lahir_ayah'
                }, {
                    label: 'Tanggal Lahir Ayah',
                    key: 'tanggal_lahir_ayah'
                }, {
                    label: 'Pendidikan Terakhir Ayah',
                    key: 'pendidikan_ayah'
                }, {
                    label: 'Status Ayah',
                    key: 'status_ayah'
                }, {
                    label: 'Pekerjaan Ayah',
                    key: 'pekerjaan_ayah'
                }, {
                    label: 'Penghasilan Ayah',
                    key: 'penghasilan_ayah'
                }, {
                    label: 'HP Ayah',
                    key: 'hp_ayah'
                }, ]
            },
            {
                title: 'Data Ibu',
                fields: [{
                    label: 'Nama Ibu',
                    key: 'nama_ibu'
                }, {
                    label: 'NIK Ibu',
                    key: 'nik_ibu'
                }, {
                    label: 'Tempat Lahir Ibu',
                    key: 'tempat_lahir_ibu'
                }, {
                    label: 'Tanggal Lahir Ibu',
                    key: 'tanggal_lahir_ibu'
                }, {
                    label: 'Pendidikan Terakhir Ibu',
                    key: 'pendidikan_ibu'
                }, {
                    label: 'Status Ibu',
                    key: 'status_ibu'
                }, {
                    label: 'Pekerjaan Ibu',
                    key: 'pekerjaan_ibu'
                }, {
                    label: 'Penghasilan Ibu',
                    key: 'penghasilan_ibu'
                }, {
                    label: 'HP Ibu',
                    key: 'hp_ibu'
                }, ]
            },
            {
                title: 'Alamat Orang Tua',
                fields: [{
                    label: 'Alamat KK',
                    key: 'alamat_kk'
                }, {
                    label: 'Alamat',
                    key: 'alamat'
                }, {
                    label: 'Desa',
                    key: 'desa'
                }, {
                    label: 'Kecamatan',
                    key: 'kecamatan'
                }, {
                    label: 'Kabupaten',
                    key: 'kabupaten'
                }, {
                    label: 'Provinsi',
                    key: 'provinsi'
                }, {
                    label: 'Kode Pos',
                    key: 'kode_pos'
                }, ]
            },
            {
                title: 'Data Wali',
                fields: [{
                    label: 'Nama Wali',
                    key: 'nama_wali'
                }, {
                    label: 'NIK Wali',
                    key: 'nik_wali'
                }, {
                    label: 'Tempat Lahir Wali',
                    key: 'tempat_lahir_wali'
                }, {
                    label: 'Tanggal Lahir Wali',
                    key: 'tanggal_lahir_wali'
                }, {
                    label: 'Pendidikan Wali',
                    key: 'pendidikan_wali'
                }, {
                    label: 'Pekerjaan Wali',
                    key: 'pekerjaan_wali'
                }, {
                    label: 'Penghasilan Wali',
                    key: 'penghasilan_wali'
                }, {
                    label: 'HP Wali',
                    key: 'hp_wali'
                }, ]
            },
            {
                title: 'Dokumen',
                isDocument: true
            }
        ];

        function nextDetailPage() {
            if (currentDetailPage < DETAIL_PAGES.length - 1) {
                currentDetailPage++;
                renderDetailPageContent();
            }
        }

        function prevDetailPage() {
            if (currentDetailPage > 0) {
                currentDetailPage--;
                renderDetailPageContent();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Pencarian lewat server: tekan Enter untuk mencari di semua halaman
            const currentQ = new URLSearchParams(window.location.search).get('q') || '';

            if (studentSearchInput) {
                studentSearchInput.value = currentQ;
                if (currentQ) {
                    clearSearchBtn.classList.remove('hidden');
                    clearSearchBtn.classList.add('inline-flex');
                }

                studentSearchInput.addEventListener('input', function() {
                    if (this.value.trim()) {
                        clearSearchBtn.classList.remove('hidden');
                        clearSearchBtn.classList.add('inline-flex');
                    } else {
                        clearSearchBtn.classList.add('hidden');
                        clearSearchBtn.classList.remove('inline-flex');
                    }
                });

                studentSearchInput.addEventListener('keydown', function(e) {
                    if (e.key !== 'Enter') return;
                    e.preventDefault();

                    const term = this.value.trim();
                    const params = new URLSearchParams(window.location.search);

                    Array.from(params.keys())
                        .filter(k => k.startsWith('p_'))
                        .forEach(k => params.delete(k));

                    if (term) params.set('q', term);
                    else params.delete('q');

                    window.location.href = window.location.pathname +
                        (params.toString() ? '?' + params.toString() : '');
                });
            }

            if (clearSearchBtn) {
                clearSearchBtn.addEventListener('click', function() {
                    window.location.href = window.location.pathname;
                });
            }

            document.getElementById('detailNextBtn').addEventListener('click', nextDetailPage);
            document.getElementById('detailPrevBtn').addEventListener('click', prevDetailPage);

            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    filterJenjang(this);
                });
            });

            document.querySelector('.filter-all')?.click();

            if (location.hash) document.getElementById(location.hash.slice(1))?.scrollIntoView();

            bindRowButtons(document);

            closeModal.addEventListener('click', () => modal.classList.add('hidden'));
            closeModalBtn.addEventListener('click', () => modal.classList.add('hidden'));
            modal.addEventListener('click', (e) => {
                if (e.target === modal) modal.classList.add('hidden');
            });

            if (deleteBtn) {
                deleteBtn.addEventListener('click', function() {
                    if (currentStudentData) openConfirmDeleteModal(currentStudentData);
                });
            }

            confirmCancelBtn.addEventListener('click', () => confirmDeleteModal.classList.add('hidden'));
            confirmDeleteBtn.addEventListener('click', performDelete);

            closeDocViewer.addEventListener('click', () => documentViewerModal.classList.add('hidden'));
            closeDocViewerBtn.addEventListener('click', () => documentViewerModal.classList.add('hidden'));
            documentViewerModal.addEventListener('click', (e) => {
                if (e.target === documentViewerModal) documentViewerModal.classList.add('hidden');
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    modal.classList.add('hidden');
                    confirmDeleteModal.classList.add('hidden');
                    documentViewerModal.classList.add('hidden');
                    editModal.classList.add('hidden');
                }
            });
        });

        function filterJenjang(btn) {
            const filter = btn.dataset.filter;

            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-white', 'text-[#31694E]', 'shadow-sm');
                b.classList.add('bg-white/15', 'text-white', 'hover:bg-white/25');
            });

            btn.classList.remove('bg-white/15', 'text-white', 'hover:bg-white/25');
            btn.classList.add('bg-white', 'text-[#31694E]', 'shadow-sm');

            document.querySelectorAll('.jenjang-section').forEach(section => {
                if (filter === 'all') {
                    section.style.display = 'block';
                } else {
                    section.style.display = section.dataset.jenjang === filter ? 'block' : 'none';
                }
            });
        }

        function openDetailModal(data, studentId, lembaga) {
            currentStudentData = {
                data,
                studentId,
                lembaga
            };
            currentDetailPage = 0;

            modal.classList.remove('hidden');
            document.getElementById('detailStudentName').textContent = data.nama;
            document.getElementById('detailStudentReg').textContent = `Reg: ${data.registration_number}`;

            if (deleteBtn) {
                deleteBtn.dataset.studentId = studentId;
                deleteBtn.dataset.lembaga = lembaga;
            }

            renderDetailPageContent();
        }

        function openConfirmDeleteModal(studentInfo) {
            document.getElementById('confirmStudentName').textContent = studentInfo.data.nama;
            document.getElementById('confirmLembaga').textContent = studentInfo.lembaga;
            confirmDeleteModal.classList.remove('hidden');
        }

        function performDelete() {
            if (!deleteBtn) return;
            const studentId = deleteBtn.dataset.studentId;
            const lembaga = deleteBtn.dataset.lembaga;

            confirmDeleteBtn.disabled = true;
            const originalText = confirmDeleteBtn.innerHTML;
            confirmDeleteBtn.innerHTML = '<span class="animate-spin">⟳</span> Menghapus...';

            const url = new URL(window.location.origin + '/admin/api/student/delete-from-school');
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch(url.toString(), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token || ''
                    },
                    body: JSON.stringify({
                        student_id: studentId,
                        lembaga: lembaga
                    })
                })
                .then(response => {
                    if (response.status === 419) {
                        throw new Error('CSRF Token expired atau tidak valid. Silakan refresh halaman dan coba lagi.');
                    }
                    if (response.status === 404) {
                        throw new Error(
                            'Route tidak ditemukan (404). Pastikan route sudah terdaftar di routes/web.php');
                    }
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        return response.text().then(() => {
                            throw new Error('Server mengembalikan respons yang bukan JSON');
                        });
                    }
                    return response.json().then(json => ({
                        ok: response.ok,
                        data: json
                    }));
                })
                .then(({
                    ok,
                    data
                }) => {
                    confirmDeleteBtn.disabled = false;
                    confirmDeleteBtn.innerHTML = originalText;

                    if (!ok) {
                        showErrorNotification(data.error || data.message || 'Terjadi kesalahan saat menghapus data');
                        return;
                    }

                    if (data.success) {
                        showSuccessNotification(data.message);
                        confirmDeleteModal.classList.add('hidden');
                        modal.classList.add('hidden');

                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showErrorNotification(data.error || 'Terjadi kesalahan saat menghapus data');
                        confirmDeleteBtn.disabled = false;
                    }
                })
                .catch(error => {
                    confirmDeleteBtn.disabled = false;
                    confirmDeleteBtn.innerHTML = originalText;
                    showErrorNotification('Terjadi kesalahan: ' + error.message);
                });
        }

        function showSuccessNotification(message) {
            const notification = document.createElement('div');
            notification.className =
                'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-[70] animate-fadeIn';
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        function showErrorNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-[70]';
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 4000);
        }

        function renderDetailPageContent() {
            const tabContent = document.getElementById('tabContent');
            const page = DETAIL_PAGES[currentDetailPage];
            document.getElementById('detailCurrentPage').textContent = currentDetailPage + 1;
            document.getElementById('detailTotalPages').textContent = DETAIL_PAGES.length;
            document.getElementById('detailPageTitle').textContent = page.title;

            const progressPercentage = ((currentDetailPage + 1) / DETAIL_PAGES.length) * 100;
            document.getElementById('detailProgressBar').style.width = progressPercentage + '%';

            const prevBtn = document.getElementById('detailPrevBtn');
            const nextBtn = document.getElementById('detailNextBtn');
            prevBtn.disabled = currentDetailPage === 0;
            nextBtn.disabled = currentDetailPage === DETAIL_PAGES.length - 1;

            if (page.isDocument) {
                renderDocumentTab(tabContent);
            } else if (page.isChoice) {
                renderChoiceTab(tabContent, page);
            } else {
                let html = `
            <div class="animate-fadeIn space-y-6">
                <div class="flex items-center gap-3 pb-2 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-[#31694E] flex items-center justify-center font-bold text-sm text-white">
                        ${currentDetailPage + 1}
                    </div>
                    <h4 class="text-lg font-bold text-slate-800">${page.title}</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
        `;

                const totalFields = page.fields.length;
                const isOddTotal = totalFields % 2 !== 0;

                page.fields.forEach((field, index) => {
                    const value = currentStudentData.data[field.key] || '-';
                    const isLastField = index === totalFields - 1;
                    const isLastFieldOdd = isOddTotal && isLastField;
                    const colSpanClass = isLastFieldOdd ? 'md:col-span-2' : '';

                    html += `
                <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all duration-200 ${colSpanClass}" 
                     style="animation: slideUp 0.3s ease-out forwards; animation-delay: ${index * 40}ms; opacity: 0;">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        ${field.label}
                    </label>
                    <p class="text-sm sm:text-base text-slate-700 font-medium break-words leading-relaxed">
                        ${value}
                    </p>
                </div>
            `;
                });
                html += `
                </div>
            </div>
        `;
                tabContent.innerHTML = html;
            }
        }

        function renderChoiceTab(container, page) {
            const data = currentStudentData.data;

            let html = `
        <div class="animate-fadeIn space-y-6">
            <div class="flex items-center gap-3 pb-2 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-[#31694E] flex items-center justify-center text-white font-bold text-sm">
                    ${currentDetailPage + 1}
                </div>
                <h4 class="text-lg font-bold text-slate-800">${page.title}</h4>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all duration-200" 
                     style="animation: slideUp 0.3s ease-out forwards; animation-delay: 0ms; opacity: 0;">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        ${data.pilihan_2 ? 'Pilihan Prioritas 1' : 'Pilihan Lembaga'}
                    </label>
                    <p class="text-sm sm:text-base text-slate-700 font-medium break-words leading-relaxed">
                        ${data.pilihan_1 || '-'}
                    </p>
                </div>

                ${data.pilihan_2 ? `
                        <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all duration-200" 
                             style="animation: slideUp 0.3s ease-out forwards; animation-delay: 40ms; opacity: 0;">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                                Pilihan Prioritas 2
                            </label>
                            <p class="text-sm sm:text-base text-slate-700 font-medium break-words leading-relaxed">
                                ${data.pilihan_2}
                            </p>
                        </div>
                        ` : ''}
    `;

            if (data.jalur || (data.pilihan_1 && data.pilihan_1.includes('MAN')) || (data.pilihan_2 && data.pilihan_2
                    .includes('MAN'))) {
                html += `
                <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-all duration-200 md:col-span-2" 
                     style="animation: slideUp 0.3s ease-out forwards; animation-delay: 80ms; opacity: 0;">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        Jalur Pendaftaran
                    </label>
                    <p class="text-sm sm:text-base text-slate-700 font-medium break-words leading-relaxed capitalize">
                        ${data.jalur ? (data.jalur === 'regular' ? 'Jalur Regular' : 'Jalur Prestasi') : '-'}
                    </p>
                </div>
        `;
            }

            html += `
            </div>
        </div>
    `;

            container.innerHTML = html;
        }

        function renderDocumentTab(container) {
            if (!currentStudentData.data.documents || currentStudentData.data.documents.length === 0) {
                container.innerHTML = `
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <svg class="w-16 h-16 text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-slate-600 text-sm sm:text-base">Tidak ada dokumen yang diupload</p>
            </div>
        `;
                return;
            }

            let html = '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">';

            currentStudentData.data.documents.forEach(doc => {
                html += `
            <div class="bg-white p-4 rounded-xl border border-slate-200 hover:border-[#31694E] transition-all hover:shadow-md group">
                <div class="flex items-start gap-3 mb-3">
                    <div class="p-2 bg-[#31694E]/10 rounded-lg group-hover:bg-[#31694E]/20 transition-colors">
                        <svg class="w-5 h-5 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">${doc.label}</p>
                        <p class="text-xs text-slate-400 mt-1">Klik untuk lihat</p>
                    </div>
                </div>
                
                <div class="flex flex-col gap-2 pt-3 border-t border-slate-100">
                    <button type="button"
                        class="flex items-center justify-center gap-2 text-[#31694E] font-medium text-sm hover:bg-[#31694E]/10 px-3 py-2 rounded-lg transition-all duration-200 group/btn"
                        onclick="openDocumentViewer('${doc.url}', '${doc.label}')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <span>Lihat Dokumen</span>
                    </button>
                    
                    <a href="${doc.url}" 
                       download="${doc.label}"
                       class="flex items-center justify-center gap-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 font-medium text-sm px-3 py-2 rounded-lg transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <span>Download</span>
                    </a>
                </div>
            </div>
        `;
            });

            html += '</div>';
            container.innerHTML = html;
        }

        function openDocumentViewer(url, label) {
            document.getElementById('docViewerTitle').textContent = label;
            document.getElementById('docImage').src = url;
            documentViewerModal.classList.remove('hidden');
        }

        function fetchStudentDetail(studentId, lembaga) {
            fetch(`/admin/api/student/${studentId}/detail`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    openDetailModal(data, studentId, lembaga);
                })
                .catch(error => {
                    showErrorNotification('Gagal mengambil detail siswa: ' + error.message);
                });
        }

        function fetchStudentForEdit(studentId) {
            fetch(`/admin/api/student/${studentId}/detail`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    openEditModal(studentId, data);
                })
                .catch(error => {
                    showErrorNotification('Gagal mengambil data siswa: ' + error.message);
                });
        }

        // ========================================
        // PAGINASI TANPA REFRESH (AJAX)
        // ========================================
        function bindRowButtons(root) {
            root.querySelectorAll('.btn-detail').forEach(btn => {
                btn.addEventListener('click', function() {
                    fetchStudentDetail(this.dataset.studentId, this.dataset.lembaga);
                });
            });
            root.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    fetchStudentForEdit(this.dataset.studentId);
                });
            });
        }

        document.addEventListener('click', async function(e) {
            const link = e.target.closest('a');
            if (!link || !link.href || !link.closest('nav')) return;

            const card = link.closest('[id^="lembaga-"]');
            if (!card) return;

            e.preventDefault();
            card.style.opacity = '0.5';

            try {
                const res = await fetch(link.href, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);

                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                const newCard = doc.getElementById(card.id);
                if (!newCard) throw new Error('Kartu tidak ditemukan');

                card.replaceWith(newCard);
                bindRowButtons(newCard);
            } catch (err) {
                card.style.opacity = '';
                showErrorNotification('Gagal memuat halaman: ' + err.message);
            }
        });

        // ========================================
        // HAPUS SEMUA DATA PER LEMBAGA
        // ========================================
        (function() {
            const modalAll = document.getElementById('deleteAllModal');
            const inputAll = document.getElementById('deleteAllInput');
            const confirmAll = document.getElementById('deleteAllConfirmBtn');
            const cancelAll = document.getElementById('deleteAllCancelBtn');
            const closeIconAll = document.getElementById('deleteAllCloseIcon');
            let targetLembaga = '';

            function closeAll() {
                modalAll.classList.add('hidden');
                inputAll.value = '';
                confirmAll.disabled = true;
                targetLembaga = '';
            }

            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-delete-all');
                if (!btn) return;

                targetLembaga = btn.dataset.lembaga;
                document.getElementById('deleteAllLembaga').textContent = targetLembaga;
                document.getElementById('deleteAllLembagaHint').textContent = targetLembaga;
                document.getElementById('deleteAllCount').textContent = btn.dataset.count;
                inputAll.value = '';
                inputAll.placeholder = targetLembaga;
                confirmAll.disabled = true;
                modalAll.classList.remove('hidden');
                inputAll.focus();
            });

            inputAll.addEventListener('input', function() {
                confirmAll.disabled = this.value.trim() !== targetLembaga;
            });

            cancelAll.addEventListener('click', closeAll);
            if (closeIconAll) closeIconAll.addEventListener('click', closeAll);
            modalAll.addEventListener('click', (e) => {
                if (e.target === modalAll) closeAll();
            });

            confirmAll.addEventListener('click', function() {
                if (inputAll.value.trim() !== targetLembaga) return;

                const original = confirmAll.innerHTML;
                confirmAll.disabled = true;
                confirmAll.innerHTML = 'Menghapus...';

                fetch('/admin/api/lembaga/delete-all', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                ?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({
                            lembaga: targetLembaga
                        })
                    })
                    .then(r => r.json().then(json => ({
                        ok: r.ok,
                        data: json
                    })))
                    .then(({
                        ok,
                        data
                    }) => {
                        confirmAll.innerHTML = original;
                        if (!ok || !data.success) {
                            confirmAll.disabled = false;
                            showErrorNotification(data.error || data.message || 'Gagal menghapus data');
                            return;
                        }
                        showSuccessNotification(data.message);
                        closeAll();
                        setTimeout(() => location.reload(), 1500);
                    })
                    .catch(err => {
                        confirmAll.innerHTML = original;
                        confirmAll.disabled = false;
                        showErrorNotification('Terjadi kesalahan: ' + err.message);
                    });
            });
        })();
    </script>
@endsection
