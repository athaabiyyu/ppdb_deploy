@extends('layouts.app_form')

@section('title', "Detail Biodata | Yayasan Mamba'ul Ma'arif")

@push('styles')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #F7FAF8 !important;
        }

        .gradient-bg {
            background: #31694E;
        }

        .section-card {
            transition: all 0.25s ease;
        }

        .section-card:hover {
            box-shadow: 0 10px 25px -5px rgba(49, 105, 78, 0.08);
        }

        .modal-content {
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slideUp {
            animation: slideUp 0.3s ease-out;
        }

        /* Custom Scrollbar */
        .overflow-y-auto::-webkit-scrollbar {
            width: 8px;
        }

        .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #10b981;
            border-radius: 10px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #059669;
        }

        /* Input Focus Glow Effect */
        .group input:focus,
        .group select:focus,
        .group textarea:focus {
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .file-input-wrapper-edit {
            position: relative;
            overflow: hidden;
            display: block;
            width: 100%;
        }

        .file-input-wrapper-edit input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label-edit {
            min-height: 60px;
            height: auto;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
        }

        .file-input-label-edit:hover {
            border-color: #2e7d32;
            background: #f0f9ff;
        }

        .file-input-label-edit.has-file {
            border-color: #2e7d32;
            background: #f1f8f4;
            border-style: solid;
        }

        .file-name-edit {
            font-size: 13px;
            flex: 1;
        }

        .file-name-edit.placeholder {
            color: #9ca3af;
        }

        @media (max-width: 640px) {
            .modal-container {
                padding: 10px;
            }

            .modal-content {
                width: 100% !important;
                margin: 0;
                border-radius: 1rem;
            }
        }
    </style>
@endpush

@section('content')
    @include('components.navbar-logout', [
        'currentStep' => 4,
        'stepTitle' => 'Pendaftaran Berhasil',
    ])

    @php
        $namaParts = preg_split('/\s+/', trim($student->nama ?? ''));
        $initials = '';
        foreach (array_slice($namaParts, 0, 2) as $part) {
            if ($part !== '') {
                $initials .= strtoupper(mb_substr($part, 0, 1));
            }
        }
        $initials = $initials ?: 'S';
    @endphp

    <!-- ================== MAIN CONTENT ================== -->
    <div class="min-h-screen bg-[#F7FAF8]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
            @if (session('success'))
                <div id="alert-success"
                    class="transition-all duration-500 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-xl shadow-sm">
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>

                <script>
                    setTimeout(function() {
                        const alert = document.getElementById('alert-success');
                        if (alert) {
                            alert.style.opacity = '0';
                            setTimeout(() => alert.remove(), 500);
                        }
                    }, 2000);
                </script>
            @endif

            <!-- HEADER PROFIL SISWA & TOMBOL AKSI -->
            <div
                class="flex flex-col md:flex-row md:items-center justify-between gap-5 pb-6 mb-7 border-b border-slate-200/80">
                <div class="flex items-center gap-4">
                    {{-- Avatar Foto / Inisial --}}
                    <div
                        class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#31694E] text-white flex items-center justify-center overflow-hidden flex-shrink-0 shadow-md ring-4 ring-white">
                        @if ($student->foto)
                            <img src="{{ asset($student->foto) }}" alt="Foto {{ $student->nama }}"
                                class="w-full h-full object-cover">
                        @else
                            <span class="text-xl sm:text-2xl font-bold tracking-wider">{{ $initials }}</span>
                        @endif
                    </div>

                    {{-- Nama, Badge Lembaga, NISN --}}
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-slate-900 capitalize truncate">
                                {{ $student->nama }}
                            </h1>
                            @if ($student->choice?->pilihan_1)
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#31694E]/10 text-[#31694E] border border-[#31694E]/20">
                                    {{ $student->choice->pilihan_1 }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1.5">
                            Detail Biodata <span class="mx-1.5 text-slate-300">•</span> NISN <span
                                class="font-semibold text-slate-700 font-mono">{{ $student->nisn ?? '-' }}</span>
                        </p>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="grid grid-cols-2 sm:flex sm:items-center gap-2.5 w-full md:w-auto">
                    <button type="button" onclick="openEditDokumenModal()"
                        class="order-1 whitespace-nowrap bg-white hover:bg-slate-50 text-slate-700 px-4 py-2.5 rounded-xl border border-slate-300 shadow-xs transition-all flex items-center justify-center gap-2 text-xs sm:text-sm font-semibold active:scale-95"
                        title="Edit Dokumen">
                        <svg class="w-4 h-4 text-slate-600 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <span>Dokumen</span>
                    </button>

                    <button type="button" onclick="openEditModal()"
                        class="order-3 sm:order-2 col-span-2 w-full sm:w-auto whitespace-nowrap bg-[#31694E] hover:bg-[#1f4533] text-white px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center justify-center gap-2 text-xs sm:text-sm font-semibold active:scale-95"
                        title="Edit Biodata">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        <span>Edit Biodata</span>
                    </button>

                    <a href="{{ route('cetak', ['id' => $student->id]) }}"
                        class="order-2 sm:order-3 whitespace-nowrap bg-amber-500 hover:bg-amber-600 text-slate-900 px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center justify-center gap-2 text-xs sm:text-sm font-semibold active:scale-95"
                        title="Cetak Kartu">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                        <span>Cetak</span>
                    </a>
                </div>
            </div>

            <!-- 1. SECTION CARD: DATA UTAMA -->
            <div class="section-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-7 mb-6">
                <div class="flex items-center gap-3.5 pb-4 mb-5 border-b border-slate-100">
                    <div
                        class="w-10 h-10 rounded-xl bg-[#31694E]/10 text-[#31694E] flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-800">Data Utama</h2>
                        <p class="text-xs text-slate-400">Periksa kembali data utama calon peserta didik</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">NISN</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 break-words font-mono">
                            {{ $student->nisn ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Jenis Kelamin</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 capitalize">
                            @if ($student->jenis_kelamin === 'L')
                                Laki-laki (L)
                            @elseif ($student->jenis_kelamin === 'P')
                                Perempuan (P)
                            @else
                                {{ $student->jenis_kelamin ?? '-' }}
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Agama</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 capitalize">
                            {{ $student->agama ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tempat, Tanggal Lahir
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">
                            @if ($student->tempat_lahir && $student->tanggal_lahir)
                                {{ ucfirst(strtolower($student->tempat_lahir)) }},
                                {{ \Carbon\Carbon::parse($student->tanggal_lahir)->translatedFormat('d F Y') }}
                            @else
                                -
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Hobi</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 capitalize">
                            {{ $student->hobi ? ucfirst(strtolower($student->hobi)) : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Cita-Cita</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 capitalize">
                            {{ $student->cita_cita ? ucfirst(strtolower($student->cita_cita)) : '-' }}
                        </p>
                    </div>

                    <div class="{{ !empty($student->choice?->pilihan_2) ? '' : 'sm:col-span-2 lg:col-span-3' }}">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            {{ !empty($student->choice?->pilihan_2) ? 'Pilihan Prioritas 1' : 'Pilihan Lembaga' }}
                        </p>
                        <p class="text-sm font-bold text-[#31694E] mt-1 break-words">
                            {{ $student->choice?->pilihan_1 ?? '-' }}
                        </p>
                    </div>

                    @if (!empty($student->choice?->pilihan_2))
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pilihan Prioritas 2
                            </p>
                            <p class="text-sm font-bold text-[#31694E] mt-1 break-words">
                                {{ $student->choice->pilihan_2 }}
                            </p>
                        </div>
                    @endif

                    @if ($student->choice?->jalur)
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Jalur Pendaftaran
                            </p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 capitalize">
                                {{ $student->choice->jalur }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 2. SECTION CARD: DATA DIRI LENGKAP -->
            <div class="section-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-7 mb-6">
                <div class="flex items-center gap-3.5 pb-4 mb-5 border-b border-slate-100">
                    <div
                        class="w-10 h-10 rounded-xl bg-[#31694E]/10 text-[#31694E] flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-800">Data Diri Lengkap</h2>
                        <p class="text-xs text-slate-400">Identitas kependudukan dan riwayat sekolah asal</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nomor KK</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 break-words font-mono">
                            {{ $student->no_kk ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">NIK</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 break-words font-mono">
                            {{ $student->nik ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Anak Ke / Jumlah
                            Saudara
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">
                            @if ($student->anak_ke && $student->jumlah_saudara)
                                Anak ke-{{ $student->anak_ke }} dari {{ $student->jumlah_saudara }} bersaudara
                            @elseif ($student->anak_ke)
                                Anak ke-{{ $student->anak_ke }}
                            @else
                                -
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tinggal Dengan</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 capitalize">
                            {{ $student->tinggal_dengan ? ucfirst(strtolower($student->tinggal_dengan)) : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Rencana Tempat Tinggal
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 capitalize">
                            {{ $student->rencana_tinggal ? ucfirst(strtolower($student->rencana_tinggal)) : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Jarak Tempat Tinggal
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">
                            {{ $student->jarak_tempat_tinggal ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Sekolah Asal</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 break-words capitalize">
                            {{ $student->sekolah_asal ? ucfirst(strtolower($student->sekolah_asal)) : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">NPSN / NSM</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 break-words font-mono">
                            {{ $student->npsn_nsm ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Alamat Sekolah Asal
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-1 break-words capitalize">
                            {{ $student->alamat_sekolah_asal ? ucfirst(strtolower($student->alamat_sekolah_asal)) : '-' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- 3. SECTION CARD: DATA WALI (Jika Tinggal dengan Wali) -->
            @if ($student->tinggal_dengan === 'Wali' && $student->guardian)
                <div class="section-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-7 mb-6">
                    <div class="flex items-center gap-3.5 pb-4 mb-5 border-b border-slate-100">
                        <div
                            class="w-10 h-10 rounded-xl bg-[#31694E]/10 text-[#31694E] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-800">Data Wali</h2>
                            <p class="text-xs text-slate-400">Informasi identitas dan alamat wali peserta didik</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nama Lengkap Wali
                            </p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                {{ $student->guardian->nama_wali ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">NIK Wali</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 break-words font-mono">
                                {{ $student->guardian->nik_wali ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tempat, Tanggal
                                Lahir
                            </p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 break-words">
                                @if ($student->guardian->tempat_lahir_wali && $student->guardian->tanggal_lahir_wali)
                                    {{ ucfirst(strtolower($student->guardian->tempat_lahir_wali)) }},
                                    {{ \Carbon\Carbon::parse($student->guardian->tanggal_lahir_wali)->translatedFormat('d F Y') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pendidikan
                                Terakhir
                            </p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 capitalize">
                                {{ $student->guardian->pendidikan_wali ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pekerjaan</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                {{ $student->guardian->pekerjaan_wali ? ucfirst(strtolower($student->guardian->pekerjaan_wali)) : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Penghasilan per
                                Bulan
                            </p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 break-words">
                                @if ($student->guardian && $student->guardian->penghasilan_wali)
                                    @php
                                        $income = $student->guardian->penghasilan_wali;
                                        if (
                                            stripos($income, 'juta') !== false ||
                                            stripos($income, 'ribu') !== false ||
                                            stripos($income, '-') !== false
                                        ) {
                                            echo $income;
                                        } else {
                                            $numeric = preg_replace('/[^\d]/', '', $income);
                                            if (is_numeric($numeric) && $numeric > 0) {
                                                echo 'Rp ' . number_format((float) $numeric, 0, ',', '.');
                                            } else {
                                                echo $income;
                                            }
                                        }
                                    @endphp
                                @else
                                    -
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">No. HP Wali</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 break-words font-mono">
                                {{ $student->guardian->hp_wali ?? '-' }}
                            </p>
                        </div>

                        <div class="sm:col-span-2">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Alamat Lengkap
                                Wali
                            </p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 break-words capitalize">
                                {{ $student->guardian->alamat ? ucfirst(strtolower($student->guardian->alamat)) : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Desa / Kelurahan
                            </p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                {{ $student->guardian->desa ? ucfirst(strtolower($student->guardian->desa)) : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kecamatan</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                {{ $student->guardian->kecamatan ? ucfirst(strtolower($student->guardian->kecamatan)) : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kabupaten / Kota
                            </p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                {{ $student->guardian->kabupaten ? ucfirst(strtolower($student->guardian->kabupaten)) : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Provinsi</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                {{ $student->guardian->provinsi ? ucfirst(strtolower($student->guardian->provinsi)) : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kode Pos</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 font-mono">
                                {{ $student->guardian->kode_pos ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- 4. SECTION CARD: DATA ORANG TUA -->
            @if ($student->parentInfo)
                <div class="section-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-7 mb-6">
                    <div class="flex items-center gap-3.5 pb-4 mb-5 border-b border-slate-100">
                        <div
                            class="w-10 h-10 rounded-xl bg-[#31694E]/10 text-[#31694E] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-800">
                                {{ $student->tinggal_dengan === 'Wali' ? 'Data Orang Tua Kandung' : 'Data Orang Tua' }}
                            </h2>
                            <p class="text-xs text-slate-400">Informasi identitas ayah dan ibu kandung</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <!-- KARTU DATA AYAH -->
                        <div class="bg-slate-50/70 rounded-xl border border-slate-200/80 p-5">
                            <div class="flex items-center justify-between gap-2 pb-3.5 mb-4 border-b border-slate-200/80">
                                <h3 class="text-sm sm:text-base font-bold text-slate-800">Data Ayah</h3>
                                @if ($student->parentInfo->status_ayah == 'Hidup')
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#31694E]/10 text-[#31694E]">
                                        Masih Hidup
                                    </span>
                                @elseif ($student->parentInfo->status_ayah == 'Meninggal')
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200/80 text-slate-600">
                                        Meninggal Dunia
                                    </span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4">
                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Nama Lengkap</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 capitalize break-words">
                                        {{ $student->parentInfo->nama_ayah ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">NIK</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 break-words font-mono">
                                        {{ $student->parentInfo->nik_ayah ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Tempat, Tanggal Lahir</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 break-words">
                                        @if ($student->parentInfo->tempat_lahir_ayah && $student->parentInfo->tanggal_lahir_ayah)
                                            {{ ucfirst(strtolower($student->parentInfo->tempat_lahir_ayah)) }},
                                            {{ \Carbon\Carbon::parse($student->parentInfo->tanggal_lahir_ayah)->translatedFormat('d F Y') }}
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Pendidikan Terakhir</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5">
                                        {{ $student->parentInfo->pendidikan_ayah ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Pekerjaan</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 capitalize break-words">
                                        {{ $student->parentInfo->pekerjaan_ayah ? ucfirst(strtolower($student->parentInfo->pekerjaan_ayah)) : '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Penghasilan per Bulan</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 break-words">
                                        @if ($student->parentInfo->penghasilan_ayah)
                                            @php
                                                $income = $student->parentInfo->penghasilan_ayah;
                                                if (
                                                    stripos($income, 'juta') !== false ||
                                                    stripos($income, 'ribu') !== false ||
                                                    stripos($income, '-') !== false
                                                ) {
                                                    echo $income;
                                                } else {
                                                    $numeric = preg_replace('/[^\d]/', '', $income);
                                                    if (is_numeric($numeric) && $numeric > 0) {
                                                        echo 'Rp ' . number_format((float) $numeric, 0, ',', '.');
                                                    } else {
                                                        echo $income;
                                                    }
                                                }
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>

                                <div class="sm:col-span-2">
                                    <p class="text-[11px] font-medium text-slate-400">No. HP</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 break-words font-mono">
                                        {{ $student->parentInfo->hp_ayah ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- KARTU DATA IBU -->
                        <div class="bg-slate-50/70 rounded-xl border border-slate-200/80 p-5">
                            <div class="flex items-center justify-between gap-2 pb-3.5 mb-4 border-b border-slate-200/80">
                                <h3 class="text-sm sm:text-base font-bold text-slate-800">Data Ibu</h3>
                                @if ($student->parentInfo->status_ibu == 'Hidup')
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#31694E]/10 text-[#31694E]">
                                        Masih Hidup
                                    </span>
                                @elseif ($student->parentInfo->status_ibu == 'Meninggal')
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200/80 text-slate-600">
                                        Meninggal Dunia
                                    </span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4">
                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Nama Lengkap</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 capitalize break-words">
                                        {{ $student->parentInfo->nama_ibu ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">NIK</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 break-words font-mono">
                                        {{ $student->parentInfo->nik_ibu ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Tempat, Tanggal Lahir</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 break-words">
                                        @if ($student->parentInfo->tempat_lahir_ibu && $student->parentInfo->tanggal_lahir_ibu)
                                            {{ ucfirst(strtolower($student->parentInfo->tempat_lahir_ibu)) }},
                                            {{ \Carbon\Carbon::parse($student->parentInfo->tanggal_lahir_ibu)->translatedFormat('d F Y') }}
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Pendidikan Terakhir</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5">
                                        {{ $student->parentInfo->pendidikan_ibu ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Pekerjaan</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 capitalize break-words">
                                        {{ $student->parentInfo->pekerjaan_ibu ? ucfirst(strtolower($student->parentInfo->pekerjaan_ibu)) : '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">Penghasilan per Bulan</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 break-words">
                                        @if ($student->parentInfo->penghasilan_ibu)
                                            @php
                                                $income = $student->parentInfo->penghasilan_ibu;
                                                if (
                                                    stripos($income, 'juta') !== false ||
                                                    stripos($income, 'ribu') !== false ||
                                                    stripos($income, '-') !== false
                                                ) {
                                                    echo $income;
                                                } else {
                                                    $numeric = preg_replace('/[^\d]/', '', $income);
                                                    if (is_numeric($numeric) && $numeric > 0) {
                                                        echo 'Rp ' . number_format((float) $numeric, 0, ',', '.');
                                                    } else {
                                                        echo $income;
                                                    }
                                                }
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>

                                <div class="sm:col-span-2">
                                    <p class="text-[11px] font-medium text-slate-400">No. HP</p>
                                    <p class="text-sm font-semibold text-slate-800 mt-0.5 break-words font-mono">
                                        {{ $student->parentInfo->hp_ibu ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 5. SECTION CARD: DATA ALAMAT ORANG TUA -->
                <div class="section-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-7 mb-6">
                    <div class="flex items-center gap-3.5 pb-4 mb-5 border-b border-slate-100">
                        <div
                            class="w-10 h-10 rounded-xl bg-[#31694E]/10 text-[#31694E] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-800">Data Alamat Orang Tua</h2>
                            <p class="text-xs text-slate-400">Alamat sesuai Kartu Keluarga dan domisili saat ini</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Alamat Sesuai KK
                            </p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 break-words capitalize">
                                {{ $student->parentInfo->alamat_kk ? ucfirst(strtolower($student->parentInfo->alamat_kk)) : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Alamat Domisili
                                Saat
                                Ini</p>
                            <p class="text-sm font-semibold text-slate-800 mt-1 break-words capitalize">
                                {{ $student->parentInfo->alamat ? ucfirst(strtolower($student->parentInfo->alamat)) : '-' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-4 pt-2">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Desa /
                                    Kelurahan
                                </p>
                                <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                    {{ $student->parentInfo->desa ? ucfirst(strtolower($student->parentInfo->desa)) : '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kecamatan</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                    {{ $student->parentInfo->kecamatan ? ucfirst(strtolower($student->parentInfo->kecamatan)) : '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kabupaten /
                                    Kota
                                </p>
                                <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                    {{ $student->parentInfo->kabupaten ? ucfirst(strtolower($student->parentInfo->kabupaten)) : '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Provinsi</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1 capitalize break-words">
                                    {{ $student->parentInfo->provinsi ? ucfirst(strtolower($student->parentInfo->provinsi)) : '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kode Pos</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1 font-mono">
                                    {{ $student->parentInfo->kode_pos ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- 6. SECTION CARD: DOKUMEN -->
            @if ($student->documents)
                <div class="section-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-7 mb-6">
                    <div class="flex items-center gap-3.5 pb-4 mb-5 border-b border-slate-100">
                        <div
                            class="w-10 h-10 rounded-xl bg-[#31694E]/10 text-[#31694E] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-800">Dokumen</h2>
                            <p class="text-xs text-slate-400">Kelengkapan berkas pendaftaran yang telah diunggah</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                        @php
                            $docsUmum = [
                                'kk' => 'Kartu Keluarga',
                                'akte' => 'Akte Kelahiran',
                                'ktp_ayah' => 'KTP Ayah',
                                'ktp_ibu' => 'KTP Ibu',
                                'foto_anak' => 'Foto Anak',
                                'prestasi' => 'Sertifikat Prestasi',
                                'kip_pkh' => 'KIP / PKH',
                            ];
                        @endphp

                        @foreach ($docsUmum as $key => $label)
                            <div
                                class="bg-slate-50/70 hover:bg-slate-100/70 border border-slate-200/80 rounded-xl px-4 py-3.5 flex items-center justify-between gap-3 transition-colors">
                                <span class="text-xs sm:text-sm font-semibold text-slate-700 truncate">
                                    {{ $label }}
                                </span>

                                @if ($student->documents->$key)
                                    <button type="button"
                                        onclick="openModal('{{ asset($student->documents->$key) }}', '{{ $label }}')"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#31694E] hover:bg-[#1f4533] text-white text-xs font-semibold transition-all shadow-xs active:scale-95 flex-shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Lihat</span>
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400 font-medium flex-shrink-0">
                                        Tidak ada
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- MODAL PREVIEW DOKUMEN (DARI KARTU DOKUMEN) -->
            <div id="docModal" class="fixed inset-0 hidden items-center justify-center z-50">
                <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" onclick="closeModal()">
                </div>
                <div
                    class="relative bg-white rounded-2xl shadow-2xl overflow-hidden max-w-3xl w-[90%] max-h-[90%] flex flex-col">
                    <button onclick="closeModal()"
                        class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 font-bold text-2xl z-10">&times;</button>
                    <div class="p-4 border-b border-gray-200">
                        <h3 id="modalTitle" class="text-lg font-semibold text-gray-800"></h3>
                    </div>
                    <div class="flex-1 overflow-auto p-4 flex justify-center items-center">
                        <img id="modalImage" src="" class="max-h-[80vh] object-contain rounded-lg shadow-lg">
                    </div>
                </div>
            </div>
        </div>

        <!-- ================== MODAL EDIT BIODATA ================== -->
        <div id="editModal" class="fixed inset-0 hidden z-50 flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-gradient-to-br from-black/60 to-black/40 backdrop-blur-md"
                onclick="closeEditModal()"></div>

            <div
                class="relative bg-white rounded-3xl shadow-2xl
               w-full max-w-6xl
               max-h-[90svh]
               flex flex-col overflow-hidden animate-slideUp">
                <!-- HEADER STICKY -->
                <div class="flex-shrink-0 bg-[#31694E] p-6 shadow-lg">
                    <div class="flex items-center justify-between text-white">
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold flex items-center gap-3">
                                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                                                   m-1.414-9.414a2 2 0 112.828 2.828
                                                                   L11.828 15H9v-2.828l8.586-8.586" />
                                </svg>
                                Edit Data Biodata
                            </h3>
                            <p class="text-xs sm:text-sm text-green-100 mt-2">
                                Perbarui informasi data siswa dengan mudah
                            </p>
                        </div>

                        <button onclick="closeEditModal()" class="hover:bg-white/20 p-2 rounded-full transition">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- FORM CONTENT -->
                <form action="{{ route('biodata.update', ['id' => $student->id]) }}" method="POST"
                    class="flex-1 overflow-y-auto overscroll-contain">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="mx-4 sm:mx-8 mt-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-xl">
                            <p class="text-red-700 font-semibold text-sm mb-2">Terdapat kesalahan:</p>
                            <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="p-4 sm:p-8 space-y-8">
                        <!-- DATA SISWA -->
                        <div
                            class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 border-2 border-green-100 shadow-sm">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-3 bg-[#31694E] rounded-xl">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-800">Data Siswa</h4>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Nama Lengkap
                                    </label>
                                    <input type="text" name="nama" value="{{ $student->nama }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        NISN
                                    </label>
                                    <input type="text" name="nisn" value="{{ $student->nisn }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Jenis Kelamin
                                    </label>
                                    <select name="jenis_kelamin"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                        <option value="L" {{ $student->jenis_kelamin == 'L' ? 'selected' : '' }}>
                                            Laki-laki</option>
                                        <option value="P" {{ $student->jenis_kelamin == 'P' ? 'selected' : '' }}>
                                            Perempuan</option>
                                    </select>
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Agama
                                    </label>
                                    <input type="text" name="agama" value="{{ $student->agama }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        NIK
                                    </label>
                                    <input type="text" name="nik" value="{{ $student->nik }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Nomor KK
                                    </label>
                                    <input type="text" name="no_kk" value="{{ $student->no_kk }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Tempat Lahir
                                    </label>
                                    <input type="text" name="tempat_lahir" value="{{ $student->tempat_lahir }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Tanggal Lahir
                                    </label>
                                    <input type="date" name="tanggal_lahir" value="{{ $student->tanggal_lahir }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Hobi
                                    </label>
                                    <input type="text" name="hobi" value="{{ $student->hobi }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Cita-Cita
                                    </label>
                                    <input type="text" name="cita_cita" value="{{ $student->cita_cita }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Anak Ke
                                    </label>
                                    <input type="number" name="anak_ke" value="{{ $student->anak_ke }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Jumlah Saudara
                                    </label>
                                    <input type="number" name="jumlah_saudara" value="{{ $student->jumlah_saudara }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Rencana Tempat Tinggal
                                    </label>
                                    <input type="text" name="rencana_tinggal" value="{{ $student->rencana_tinggal }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Jarak Tempat Tinggal
                                    </label>
                                    <input type="text" name="jarak_tempat_tinggal"
                                        value="{{ $student->jarak_tempat_tinggal }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Sekolah Asal
                                    </label>
                                    <input type="text" name="sekolah_asal" value="{{ $student->sekolah_asal }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        NPSN/NSM
                                    </label>
                                    <input type="text" name="npsn_nsm" value="{{ $student->npsn_nsm }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">
                                </div>

                                <div class="md:col-span-2 group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                        Alamat Sekolah Asal
                                    </label>
                                    <textarea name="alamat_sekolah_asal" rows="3"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-300">{{ $student->alamat_sekolah_asal }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- PILIHAN LEMBAGA & JALUR -->
                        <div
                            class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl p-6 border-2 border-indigo-100 shadow-sm">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-3 bg-indigo-600 rounded-xl">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                </div>
                                <h4 class="text-2xl font-bold text-gray-800">Pilihan Lembaga</h4>
                            </div>

                            @php
                                $jenjang = $student->jenjang;
                                $lembagas = [];
                                if ($jenjang === 'SMP') {
                                    $lembagas = ["SMP Mamba'ul Ma'arif", "MTs Mamba'ul Ma'arif", 'MTsN 4 Jombang'];
                                } elseif ($jenjang === 'SMA') {
                                    $lembagas = [
                                        "MA Mu'alimin Mu'alimat Mamba'ul Ma'arif",
                                        'SMK Bisri Syansuri',
                                        'MAN 4 Jombang',
                                    ];
                                } elseif ($jenjang === 'SD') {
                                    $lembagas = ["MI Mamba'ul Ma'arif"];
                                }
                            @endphp

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                                        Pilihan Prioritas 1
                                    </label>
                                    <select name="pilihan_1"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-indigo-300">
                                        <option value="">- Pilih Lembaga -</option>
                                        @foreach ($lembagas as $lembaga)
                                            <option value="{{ $lembaga }}"
                                                {{ ($student->choice?->pilihan_1 ?? '') === $lembaga ? 'selected' : '' }}>
                                                {{ $lembaga }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @if ($jenjang === 'SMA')
                                    <div class="group" id="jalurContainerEdit"
                                        style="display: {{ ($student->choice?->pilihan_1 ?? '') === 'MAN 4 Jombang' ? 'block' : 'none' }};">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                                            Jalur Pendaftaran
                                        </label>
                                        <select name="jalur"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-indigo-300">
                                            <option value="">- Pilih Jalur -</option>
                                            <option value="regular"
                                                {{ ($student->choice?->jalur ?? '') === 'regular' ? 'selected' : '' }}>
                                                Jalur Regular
                                            </option>
                                            <option value="prestasi"
                                                {{ ($student->choice?->jalur ?? '') === 'prestasi' ? 'selected' : '' }}>
                                                Jalur Prestasi
                                            </option>
                                        </select>
                                    </div>
                                @endif

                                <div class="group md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                        <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                                        Sumber Informasi
                                    </label>
                                    <select name="sumber_informasi"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-indigo-300"
                                        id="sumberInformasiEdit">
                                        <option value="">- Pilih Sumber -</option>
                                        <option value="Keluarga/Tetangga"
                                            {{ ($student->choice?->sumber_informasi ?? '') === 'Keluarga/Tetangga' ? 'selected' : '' }}>
                                            Keluarga / Tetangga
                                        </option>
                                        <option value="Alumni"
                                            {{ ($student->choice?->sumber_informasi ?? '') === 'Alumni' ? 'selected' : '' }}>
                                            Alumni
                                        </option>
                                        <option value="Media Sosial"
                                            {{ ($student->choice?->sumber_informasi ?? '') === 'Media Sosial' ? 'selected' : '' }}>
                                            Media Sosial
                                        </option>
                                        <option value="Lainnya"
                                            {{ ($student->choice?->sumber_informasi ?? '') === 'Lainnya' ? 'selected' : '' }}>
                                            Lainnya
                                        </option>
                                    </select>
                                </div>

                                <div class="group md:col-span-2" id="informasiLainnyaContainerEdit"
                                    style="display: {{ ($student->choice?->sumber_informasi ?? '') === 'Lainnya' ? 'block' : 'none' }};">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Informasi Lainnya</label>
                                    <input type="text" name="informasi_lainnya"
                                        value="{{ $student->choice?->informasi_lainnya ?? '' }}"
                                        placeholder="Tuliskan sumber informasi Anda"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-indigo-300">
                                </div>
                            </div>
                        </div>

                        @if ($student->parentInfo)
                            <!-- DATA ORANG TUA -->
                            <div
                                class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-6 border-2 border-blue-100 shadow-sm">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="p-3 bg-blue-600 rounded-xl">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                            </path>
                                        </svg>
                                    </div>
                                    <h4 class="text-2xl font-bold text-gray-800">Data Orang Tua</h4>
                                </div>

                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                    <!-- KOLOM AYAH -->
                                    <div class="space-y-4">
                                        <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-blue-200">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </svg>
                                            <h5 class="font-bold text-lg text-blue-800">Data Ayah</h5>
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Ayah</label>
                                            <input type="text" name="nama_ayah"
                                                value="{{ $student->parentInfo->nama_ayah }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">NIK Ayah</label>
                                            <input type="text" name="nik_ayah"
                                                value="{{ $student->parentInfo->nik_ayah }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat
                                                Lahir</label>
                                            <input type="text" name="tempat_lahir_ayah"
                                                value="{{ $student->parentInfo->tempat_lahir_ayah }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal
                                                Lahir</label>
                                            <input type="date" name="tanggal_lahir_ayah"
                                                value="{{ $student->parentInfo->tanggal_lahir_ayah }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label
                                                class="block text-sm font-semibold text-gray-700 mb-2">Pendidikan</label>
                                            <input type="text" name="pendidikan_ayah"
                                                value="{{ $student->parentInfo->pendidikan_ayah }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pekerjaan</label>
                                            <input type="text" name="pekerjaan_ayah"
                                                value="{{ $student->parentInfo->pekerjaan_ayah }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label
                                                class="block text-sm font-semibold text-gray-700 mb-2">Penghasilan</label>
                                            <input type="text" name="penghasilan_ayah"
                                                value="{{ $student->parentInfo->penghasilan_ayah }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                                            <input type="text" name="status_ayah"
                                                value="{{ $student->parentInfo->status_ayah }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">No HP</label>
                                            <input type="text" name="hp_ayah"
                                                value="{{ $student->parentInfo->hp_ayah }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                        </div>
                                    </div>

                                    <!-- KOLOM IBU -->
                                    <div class="space-y-4">
                                        <div class="flex items-center gap-2 mb-4 pb-2 border-b-2 border-pink-200">
                                            <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </svg>
                                            <h5 class="font-bold text-lg text-pink-800">Data Ibu</h5>
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Ibu</label>
                                            <input type="text" name="nama_ibu"
                                                value="{{ $student->parentInfo->nama_ibu }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">NIK Ibu</label>
                                            <input type="text" name="nik_ibu"
                                                value="{{ $student->parentInfo->nik_ibu }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat
                                                Lahir</label>
                                            <input type="text" name="tempat_lahir_ibu"
                                                value="{{ $student->parentInfo->tempat_lahir_ibu }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal
                                                Lahir</label>
                                            <input type="date" name="tanggal_lahir_ibu"
                                                value="{{ $student->parentInfo->tanggal_lahir_ibu }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                        </div>

                                        <div class="group">
                                            <label
                                                class="block text-sm font-semibold text-gray-700 mb-2">Pendidikan</label>
                                            <input type="text" name="pendidikan_ibu"
                                                value="{{ $student->parentInfo->pendidikan_ibu }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pekerjaan</label>
                                            <input type="text" name="pekerjaan_ibu"
                                                value="{{ $student->parentInfo->pekerjaan_ibu }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                        </div>

                                        <div class="group">
                                            <label
                                                class="block text-sm font-semibold text-gray-700 mb-2">Penghasilan</label>
                                            <input type="text" name="penghasilan_ibu"
                                                value="{{ $student->parentInfo->penghasilan_ibu }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                                            <input type="text" name="status_ibu"
                                                value="{{ $student->parentInfo->status_ibu }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">No HP</label>
                                            <input type="text" name="hp_ibu"
                                                value="{{ $student->parentInfo->hp_ibu }}"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-all hover:border-pink-300">
                                        </div>
                                    </div>
                                </div>

                                <!-- ALAMAT ORANG TUA -->
                                <div class="mt-8 bg-white/60 backdrop-blur-sm rounded-xl p-6 border-2 border-blue-200">
                                    <div class="flex items-center gap-2 mb-4">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                            </path>
                                        </svg>
                                        <h5 class="font-bold text-lg text-gray-800">Alamat Orang Tua</h5>
                                    </div>

                                    <div class="space-y-4">
                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Sesuai
                                                KK</label>
                                            <textarea name="alamat_kk" rows="2"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">{{ $student->parentInfo->alamat_kk }}</textarea>
                                        </div>

                                        <div class="group">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat
                                                Domisili</label>
                                            <textarea name="alamat_ortu" rows="2"
                                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">{{ $student->parentInfo->alamat }}</textarea>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="group">
                                                <label
                                                    class="block text-sm font-semibold text-gray-700 mb-2">Desa/Kelurahan</label>
                                                <input type="text" name="desa_ortu"
                                                    value="{{ $student->parentInfo->desa }}"
                                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                            </div>

                                            <div class="group">
                                                <label
                                                    class="block text-sm font-semibold text-gray-700 mb-2">Kecamatan</label>
                                                <input type="text" name="kecamatan_ortu"
                                                    value="{{ $student->parentInfo->kecamatan }}"
                                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                            </div>

                                            <div class="group">
                                                <label
                                                    class="block text-sm font-semibold text-gray-700 mb-2">Kabupaten/Kota</label>
                                                <input type="text" name="kabupaten_ortu"
                                                    value="{{ $student->parentInfo->kabupaten }}"
                                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                            </div>

                                            <div class="group">
                                                <label
                                                    class="block text-sm font-semibold text-gray-700 mb-2">Provinsi</label>
                                                <input type="text" name="provinsi_ortu"
                                                    value="{{ $student->parentInfo->provinsi }}"
                                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                            </div>

                                            <div class="group md:col-span-2">
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">Kode
                                                    Pos</label>
                                                <input type="text" name="kode_pos_ortu"
                                                    value="{{ $student->parentInfo->kode_pos }}"
                                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all hover:border-blue-300">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- DATA WALI -->
                        @if ($student->tinggal_dengan === 'Wali' && $student->guardian)
                            <div
                                class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 border-2 border-purple-100 shadow-sm">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="p-3 bg-purple-600 rounded-xl">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                    </div>
                                    <h4 class="text-2xl font-bold text-gray-800">Data Wali</h4>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Nama Wali
                                        </label>
                                        <input type="text" name="nama_wali"
                                            value="{{ $student->guardian->nama_wali }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            NIK Wali
                                        </label>
                                        <input type="text" name="nik_wali"
                                            value="{{ $student->guardian->nik_wali }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Tempat Lahir
                                        </label>
                                        <input type="text" name="tempat_lahir_wali"
                                            value="{{ $student->guardian->tempat_lahir_wali }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Tanggal Lahir
                                        </label>
                                        <input type="date" name="tanggal_lahir_wali"
                                            value="{{ $student->guardian->tanggal_lahir_wali }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Pendidikan
                                        </label>
                                        <input type="text" name="pendidikan_wali"
                                            value="{{ $student->guardian->pendidikan_wali }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Pekerjaan
                                        </label>
                                        <input type="text" name="pekerjaan_wali"
                                            value="{{ $student->guardian->pekerjaan_wali }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Penghasilan
                                        </label>
                                        <input type="text" name="penghasilan_wali"
                                            value="{{ $student->guardian->penghasilan_wali }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            No HP
                                        </label>
                                        <input type="text" name="hp_wali" value="{{ $student->guardian->hp_wali }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group md:col-span-2">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Alamat
                                        </label>
                                        <input type="text" name="alamat_wali"
                                            value="{{ $student->guardian->alamat }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Desa
                                        </label>
                                        <input type="text" name="desa_wali" value="{{ $student->guardian->desa }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Kecamatan
                                        </label>
                                        <input type="text" name="kecamatan_wali"
                                            value="{{ $student->guardian->kecamatan }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Kabupaten
                                        </label>
                                        <input type="text" name="kabupaten_wali"
                                            value="{{ $student->guardian->kabupaten }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Provinsi
                                        </label>
                                        <input type="text" name="provinsi_wali"
                                            value="{{ $student->guardian->provinsi }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>

                                    <div class="group">
                                        <label
                                            class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                            <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                            Kode Pos
                                        </label>
                                        <input type="text" name="kode_pos_wali"
                                            value="{{ $student->guardian->kode_pos }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all hover:border-purple-300">
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- FOOTER STICKY -->
                    <div
                        class="flex-shrink-0 sticky bottom-0 z-20
                           bg-white border-t border-gray-200
                           px-4 sm:px-6
                           py-3 sm:py-4
                           shadow-[0_-4px_20px_rgba(0,0,0,0.08)]">

                        <div class="flex justify-end gap-3 sm:gap-4">
                            <button type="button" onclick="closeEditModal()"
                                class="px-4 sm:px-6
                                   py-2.5 sm:py-3
                                   bg-red-600 hover:bg-red-700
                                   text-white
                                   text-sm sm:text-base
                                   font-semibold
                                   rounded-lg sm:rounded-xl
                                   transition-all
                                   flex items-center gap-2
                                   shadow-md">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Batal
                            </button>

                            <button type="submit"
                                class="px-4 sm:px-6
                                   py-2.5 sm:py-3
                                   bg-[#31694E] hover:bg-[#2a5a42]
                                   text-white
                                   text-sm sm:text-base
                                   font-semibold
                                   rounded-lg sm:rounded-xl
                                   transition-all
                                   flex items-center gap-2
                                   shadow-lg">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT DOKUMEN -->
        <div id="editDokumenModal" class="fixed inset-0 hidden z-50 flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeEditDokumenModal()"></div>

            <div
                class="relative bg-white rounded-2xl shadow-2xl w-full max-w-5xl
                   max-h-[85svh] sm:max-h-[90svh]
                   flex flex-col overflow-hidden">

                <div
                    class="flex-shrink-0 bg-[#31694E]
                       px-4 sm:px-6 py-3 sm:py-4
                       flex items-start justify-between text-white">

                    <div>
                        <h3 class="text-lg sm:text-2xl font-bold flex items-center gap-2 sm:gap-3">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                                               m-1.414-9.414a2 2 0 112.828 2.828
                                                               L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Dokumen
                        </h3>
                        <p class="text-xs sm:text-sm text-green-100 mt-1 sm:mt-2">
                            Upload file baru untuk mengganti dokumen (maks. 1MB)
                        </p>
                    </div>

                    <button type="button" onclick="closeEditDokumenModal()"
                        class="p-2 rounded-full hover:bg-white/20 transition">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="editDokumenForm" action="{{ route('biodata.update.dokumen', ['id' => $student->id]) }}"
                    method="POST" enctype="multipart/form-data"
                    class="flex-1 overflow-y-auto overscroll-contain
                       p-4 sm:p-6 space-y-6">

                    @csrf
                    @method('PUT')

                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-xl">
                        <div class="flex gap-3 text-xs sm:text-sm">
                            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01
                                                               M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <ul class="space-y-1 text-blue-800 list-disc list-inside">
                                <li>Maksimal ukuran file <strong>1MB</strong></li>
                                <li>Format: PDF, JPG, PNG</li>
                                <li>Upload hanya file yang ingin diganti</li>
                                <li>
                                    File besar?
                                    <a href="https://www.iloveimg.com/compress-image" target="_blank"
                                        class="underline font-semibold">
                                        Compress di sini
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-green-200">
                            Dokumen Umum
                        </h4>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @php
                                $docs = [
                                    'kk' => 'Kartu Keluarga',
                                    'akte' => 'Akta Kelahiran',
                                    'ktp_ayah' => 'KTP Ayah',
                                    'ktp_ibu' => 'KTP Ibu',
                                    'foto_anak' => 'Foto Anak (3x4)',
                                    'prestasi' => 'Sertifikat Prestasi',
                                    'kip_pkh' => 'Kartu KIP / PKH',
                                ];
                            @endphp

                            @foreach ($docs as $key => $label)
                                <div class="bg-gray-50 border rounded-xl p-4">
                                    <label class="text-sm font-medium text-gray-700 flex justify-between mb-2">
                                        {{ $label }}
                                        @if ($student->documents && $student->documents->$key)
                                            <span class="text-green-600 text-xs font-semibold">✓ Sudah ada</span>
                                        @endif
                                    </label>

                                    <input type="file" name="{{ $key }}" id="edit_{{ $key }}"
                                        class="hidden" accept=".pdf,.jpg,.jpeg,.png" onchange="validateEditFile(this)">

                                    <label for="edit_{{ $key }}"
                                        class="flex items-center gap-2 px-4 py-3 border-2 border-dashed
                                           rounded-lg cursor-pointer hover:border-[#31694E]
                                           transition text-sm text-gray-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6
                                                                           L16 6a5 5 0 011 9.9M15 13l-3-3
                                                                           m0 0l-3 3m3-3v12" />
                                        </svg>
                                        <span class="file-name-edit">Pilih file</span>
                                    </label>

                                    @if ($student->documents && $student->documents->$key)
                                        <button type="button"
                                            onclick="viewDocument('{{ asset($student->documents->$key) }}', '{{ $label }}')"
                                            class="mt-2 text-xs text-blue-600 hover:underline font-medium">
                                            Lihat dokumen saat ini
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </form>

                <div
                    class="flex-shrink-0 border-t bg-white
                       px-4 sm:px-6 py-3 sm:py-4
                       flex justify-end gap-3">
                    <button type="button" onclick="closeEditDokumenModal()"
                        class="px-4 sm:px-6 py-2.5 bg-red-600 hover:bg-red-700
                           text-white rounded-lg text-sm font-medium transition">
                        Batal
                    </button>

                    <button type="button" onclick="document.getElementById('editDokumenForm').submit()"
                        class="px-4 sm:px-6 py-2.5 bg-[#31694E] hover:bg-[#2a5a42]
                           text-white rounded-lg text-sm font-medium
                           flex items-center gap-2 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL PREVIEW DOKUMEN -->
        <div id="documentPreviewModal" class="fixed inset-0 hidden items-center justify-center z-[60]">
            <div class="absolute inset-0 bg-black bg-opacity-70 backdrop-blur-sm" onclick="closeDocumentPreview()"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl w-[95%] max-w-5xl max-h-[90vh] overflow-hidden">
                <div
                    class="sticky top-0 bg-white p-4 border-b border-gray-200 rounded-t-2xl z-10 flex items-center justify-between">
                    <h3 id="documentTitle" class="text-xl font-bold text-gray-800"></h3>
                    <button onclick="closeDocumentPreview()" class="text-gray-500 hover:text-gray-800">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>
                <div class="p-6 overflow-auto max-h-[calc(90vh-80px)]" id="documentContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center py-8 text-slate-500 text-xs sm:text-sm">
            <p>© {{ date('Y') }} Sistem Informasi Pendaftaran Siswa — Yayasan Mamba'ul Ma'arif Denanyar Jombang</p>
        </div>
    @endsection

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const pilihan1Select = document.querySelector('select[name="pilihan_1"]');
                const jalurContainer = document.getElementById('jalurContainerEdit');
                const sumberSelect = document.getElementById('sumberInformasiEdit');
                const informasiContainer = document.getElementById('informasiLainnyaContainerEdit');

                function toggleJalur() {
                    if (jalurContainer) {
                        const pilihan1 = pilihan1Select.value;
                        const manOption = "MAN 4 Jombang";

                        if (pilihan1 === manOption) {
                            jalurContainer.style.display = 'block';
                        } else {
                            jalurContainer.style.display = 'none';
                        }
                    }
                }

                if (pilihan1Select) {
                    pilihan1Select.addEventListener('change', toggleJalur);
                }

                if (sumberSelect) {
                    sumberSelect.addEventListener('change', function() {
                        if (this.value === 'Lainnya') {
                            informasiContainer.style.display = 'block';
                        } else {
                            informasiContainer.style.display = 'none';
                        }
                    });
                }
            });

            @if ($errors->any())
                openEditModal();
            @endif

            function closeEditModal() {
                document.getElementById('editModal').classList.add('hidden');
                document.getElementById('editModal').classList.remove('flex');
                document.body.style.overflow = 'auto';
            }

            function openEditModal() {
                document.getElementById('editModal').classList.remove('hidden');
                document.getElementById('editModal').classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function validateEditFile(input) {
                const label = input.nextElementSibling;
                const fileNameSpan = label.querySelector('.file-name-edit');
                const maxSizeMB = 1;
                const maxSizeBytes = maxSizeMB * 1024 * 1024;

                if (input.files && input.files[0]) {
                    const fileName = input.files[0].name;
                    const fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);

                    if (input.files[0].size > maxSizeBytes) {
                        const errorDiv = document.createElement('div');
                        errorDiv.className =
                            'bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mt-3 flex items-start gap-3 error-message-edit';
                        errorDiv.innerHTML = `
                <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v2m0-2h2m-2 0h-2m8-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1">
                    <p class="text-red-800 font-semibold text-sm">Ukuran file terlalu besar!</p>
                    <p class="text-red-700 text-xs mt-1">File "${fileName}" (${fileSize} MB) melebihi batas maksimal ${maxSizeMB}MB.</p>
                    <p class="text-red-700 text-xs mt-2">Silakan compress file Anda terlebih dahulu: <a href="https://www.iloveimg.com/compress-image" target="_blank" class="underline font-semibold hover:text-red-900">Compress Image di sini</a></p>
                </div>
            `;

                        const oldError = label.parentElement.querySelector('.error-message-edit');
                        if (oldError) oldError.remove();

                        label.parentElement.appendChild(errorDiv);

                        input.value = '';
                        fileNameSpan.textContent = 'Pilih file';
                        fileNameSpan.classList.add('placeholder');
                        label.classList.remove('has-file');
                    } else {
                        const oldError = label.parentElement.querySelector('.error-message-edit');
                        if (oldError) oldError.remove();

                        fileNameSpan.textContent = fileName + ' (' + fileSize + ' MB)';
                        fileNameSpan.classList.remove('placeholder');
                        label.classList.add('has-file');
                    }
                } else {
                    const oldError = label.parentElement.querySelector('.error-message-edit');
                    if (oldError) oldError.remove();

                    fileNameSpan.textContent = 'Pilih file';
                    fileNameSpan.classList.add('placeholder');
                    label.classList.remove('has-file');
                }
            }

            function closeEditDokumenModal() {
                document.getElementById('editDokumenModal').classList.add('hidden');
                document.getElementById('editDokumenModal').classList.remove('flex');
                document.body.style.overflow = 'auto';
            }

            function openEditDokumenModal() {
                document.getElementById('editDokumenModal').classList.remove('hidden');
                document.getElementById('editDokumenModal').classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function viewDocument(url, title) {
                const modal = document.getElementById('documentPreviewModal');
                const titleElement = document.getElementById('documentTitle');
                const contentElement = document.getElementById('documentContent');

                titleElement.textContent = title;

                const extension = url.split('.').pop().toLowerCase();

                if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
                    contentElement.innerHTML = `
            <div class="flex justify-center items-center">
                <img src="${url}" alt="${title}" class="max-w-full h-auto rounded-lg shadow-lg">
            </div>
        `;
                } else if (extension === 'pdf') {
                    contentElement.innerHTML = `
            <iframe src="${url}" class="w-full h-[70vh] rounded-lg shadow-lg" frameborder="0"></iframe>
        `;
                } else {
                    contentElement.innerHTML = `
            <div class="text-center py-8">
                <p class="text-gray-600 mb-4">Format file tidak dapat ditampilkan di preview.</p>
                <a href="${url}" target="_blank" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Download File
                </a>
            </div>
        `;
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeDocumentPreview() {
                const modal = document.getElementById('documentPreviewModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            function openModal(src, title = '') {
                const modal = document.getElementById('docModal');
                const img = document.getElementById('modalImage');
                const modalTitle = document.getElementById('modalTitle');

                img.src = src;
                modalTitle.textContent = title;

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                const modal = document.getElementById('docModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        </script>
    @endpush
