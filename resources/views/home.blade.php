@extends('layouts.app_home')

@section('title', "Beranda | Yayasan Mamba'ul Ma'arif")

@section('content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const errorElements = document.querySelectorAll('.alert-danger, .alert-error, [role="alert"]');

            if (errorElements.length > 0) {
                const firstError = errorElements[0];
                setTimeout(function() {
                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }, 100);
            }
        });
    </script>

    <!-- ================== FLOATING WHATSAPP BUTTON ================== -->
    <a href="https://wa.me/6285169407525?text=Halo%2C%20saya%20ingin%20menanyakan%20tentang%20pendaftaran%20PPDB"
        target="_blank" rel="noopener noreferrer"
        class="fixed right-4 sm:right-6 bottom-6 sm:bottom-8 w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-green-400 to-green-600 hover:from-green-500 hover:to-green-700 rounded-full shadow-lg hover:shadow-2xl transition-all duration-300 flex items-center justify-center z-40 group animate-bounce"
        title="Chat dengan kami via WhatsApp">
        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white group-hover:scale-110 transition-transform" fill="currentColor"
            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M12 0C5.373 0 0 5.373 0 12c0 2.251.627 4.366 1.711 6.18L0 24l6.519-2.133A11.95 11.95 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818c-1.846 0-3.637-.476-5.168-1.314l-.371-.204-3.866 1.263 1.289-3.738-.237-.378A9.818 9.818 0 0 1 2.182 12c0-5.391 4.391-9.782 9.818-9.782 5.391 0 9.782 4.391 9.782 9.782 0 5.391-4.391 9.818-9.782 9.818zm5.371-7.349c-.293-.146-1.734-.855-2.002-.952-.268-.098-.464-.146-.66.146-.195.292-.761.952-.93 1.151-.167.195-.342.219-.635.073-.293-.146-1.237-.457-2.359-1.456-.873-.774-1.461-1.732-1.633-2.026-.165-.292-.018-.451.128-.597.131-.131.293-.342.44-.512.146-.17.195-.293.293-.488.098-.195.049-.366-.025-.512-.073-.146-.66-1.587-.905-2.176-.238-.569-.479-.491-.66-.5-.171-.007-.366-.009-.561-.009-.195 0-.512.073-.78.365-.268.293-1.024.999-1.024 2.44 0 1.439 1.05 2.831 1.196 3.027.146.195 2.061 3.15 4.996 4.412.699.301 1.245.48 1.669.613.701.224 1.339.192 1.843.116.562-.084 1.731-.707 1.976-1.391.245-.683.245-1.268.171-1.391-.073-.122-.268-.195-.562-.341" />
        </svg>
        <div
            class="absolute -top-12 right-0 bg-gray-900 text-white text-xs sm:text-sm px-3 py-2 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
            Chat dengan kami
        </div>
    </a>

    <!-- ================== HERO SECTION ================== -->
    <section class="relative w-full" id="home">
        @if ($heroImage && $heroImage->image_path)
            {{-- Hero Image yang sudah ada --}}
            <div class="w-full overflow-hidden">
                <img id="heroImage" src="{{ asset($heroImage->image_path) }}" alt="Hero Banner" loading="eager"
                    fetchpriority="high" decoding="async" width="1200" height="600"
                    class="w-full h-auto min-h-[300px] md:min-h-[500px] lg:min-h-0 lg:max-h-none lg:h-[calc(100vh-var(--nav-h,0px))] object-cover object-top block">
            </div>
            <script>
                (function() {
                    function setNavHeight() {
                        var nav = document.querySelector('nav');
                        var h = 0;
                        if (nav && getComputedStyle(nav).position !== 'fixed') {
                            h = nav.offsetHeight;
                        }
                        document.documentElement.style.setProperty('--nav-h', h + 'px');
                    }
                    setNavHeight();
                    window.addEventListener('resize', setNavHeight);
                    window.addEventListener('load', setNavHeight);
                })();
            </script>
        @else
            {{-- Placeholder ketika tidak ada gambar --}}
            <div
                class="w-full aspect-video md:h-[95vh] md:max-h-screen bg-gradient-to-br from-[#31694E]/5 to-[#4a9b6f]/5
                        flex items-center justify-center overflow-hidden px-4">

                <div class="text-center max-w-sm md:max-w-md">

                    <div
                        class="mx-auto mb-4 md:mb-6 
                                w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24
                                rounded-2xl 
                                bg-gradient-to-br from-[#31694E]/10 to-[#4a9b6f]/20
                                flex items-center justify-center">

                        <svg class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 text-[#31694E]" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>

                    <h3 class="font-bold text-base sm:text-lg md:text-xl text-[#31694E] mb-1">
                        Belum ada poster
                    </h3>

                    <p class="text-gray-500 text-xs sm:text-sm md:text-base leading-relaxed">
                        Admin sedang menyiapkan poster
                    </p>

                </div>
            </div>
        @endif
    </section>

    <!-- ================== MAIN CONTENT (UNIFIED BACKGROUND #F7FAF8) ================== -->
    <div class="w-full bg-[#F7FAF8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- ================== INFO & ALUR ================== -->
            <section class="py-12 sm:py-16 lg:py-20">
                @include('components.section-header', [
                    'id' => 'info-alur',
                    'title' => 'Syarat & Alur Pendaftaran',
                    'subtitle' => 'Panduan lengkap untuk mendaftar PPDB',
                ])

                <div class="mt-8 sm:mt-10 space-y-6 sm:space-y-8">
                    {{-- BARIS 1: KARTU LANGKAH ALUR PENDAFTARAN (3 KOLOM) --}}
                    @if ($flows && $flows->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
                            @foreach ($flows as $flow)
                                @php
                                    $stepTitles = [
                                        1 => 'Isi Pendaftaran Online',
                                        2 => 'Cetak Bukti Pendaftaran',
                                        3 => 'Konfirmasi ke Lembaga',
                                    ];
                                    $cardTitle =
                                        $stepTitles[$flow->step_number] ?? 'Tahap Pendaftaran ' . $flow->step_number;
                                @endphp
                                <div
                                    class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg border border-slate-200/80 transition-all duration-300 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-4">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#31694E]/10 text-[#31694E]">
                                                Langkah {{ $flow->step_number }}
                                            </span>
                                            <div
                                                class="w-9 h-9 rounded-xl bg-[#31694E]/10 text-[#31694E] flex items-center justify-center flex-shrink-0">
                                                @if ($flow->step_number == 1)
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                @elseif ($flow->step_number == 2)
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                    </svg>
                                                @else
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                @endif
                                            </div>
                                        </div>

                                        <h3 class="font-bold text-lg text-[#31694E] mb-2">
                                            {{ $cardTitle }}
                                        </h3>
                                        <p class="text-slate-600 text-sm leading-relaxed">
                                            {{ $flow->text }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-200/80">
                            @include('components.empty-state', [
                                'icon' => 'lightning',
                                'title' => 'Belum ada alur pendaftaran',
                                'subtitle' => 'Admin sedang menyiapkan informasi',
                            ])
                        </div>
                    @endif

                    {{-- BARIS 2: KETENTUAN PENDAFTARAN & BERKAS YANG DIUNGGAH (2 KOLOM) --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">
                        {{-- Kolom Kiri (5/12): Ketentuan Pendaftaran --}}
                        <div
                            class="lg:col-span-5 bg-white rounded-2xl p-6 sm:p-8 shadow-md border border-slate-200/80 h-full">
                            <div class="flex items-center gap-3.5 pb-5 mb-5 border-b border-slate-100">
                                <div
                                    class="w-11 h-11 rounded-xl bg-[#31694E]/10 text-[#31694E] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg sm:text-xl text-[#31694E] leading-tight">
                                        Ketentuan Pendaftaran
                                    </h3>
                                    <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                                        Persyaratan umum calon peserta didik
                                    </p>
                                </div>
                            </div>

                            @php
                                $filteredRequirements = $requirements->filter(function ($req) {
                                    return stripos($req->text, 'Upload Berkas') === false;
                                });
                            @endphp

                            @if ($filteredRequirements->count() > 0)
                                <ul class="divide-y divide-slate-100">
                                    @foreach ($filteredRequirements as $req)
                                        <li class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3">
                                            <svg class="w-5 h-5 text-[#31694E] flex-shrink-0 mt-0.5" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span class="text-slate-700 text-sm leading-relaxed break-words">
                                                {!! preg_replace(
                                                    '/(https?:\/\/[^\s]+)/',
                                                    '<code class="px-1.5 py-0.5 rounded bg-slate-100 text-[#31694E] font-mono text-xs font-semibold">$1</code>',
                                                    e($req->text),
                                                ) !!}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                @include('components.empty-state', [
                                    'icon' => 'check',
                                    'title' => 'Belum ada syarat pendaftaran',
                                    'subtitle' => 'Admin sedang menyiapkan informasi',
                                ])
                            @endif
                        </div>

                        {{-- Kolom Kanan (7/12): Berkas yang Diunggah --}}
                        <div
                            class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 shadow-md border border-slate-200/80 h-full">
                            <div class="flex items-center gap-3.5 pb-5 mb-5 border-b border-slate-100">
                                <div
                                    class="w-11 h-11 rounded-xl bg-[#31694E]/10 text-[#31694E] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg sm:text-xl text-[#31694E] leading-tight">
                                        Berkas yang Diunggah
                                    </h3>
                                    <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                                        Format file PDF atau JPG yang terbaca jelas
                                    </p>
                                </div>
                            </div>

                            @php
                                $dokumenList = [
                                    [
                                        'nama' => 'Kartu Keluarga Berbarcode',
                                        'status' => 'Wajib',
                                        'type' => 'wajib',
                                        'icon' => 'doc',
                                    ],
                                    [
                                        'nama' => 'Akte Kelahiran',
                                        'status' => 'Wajib',
                                        'type' => 'wajib',
                                        'icon' => 'doc',
                                    ],
                                    ['nama' => 'KTP Ayah', 'status' => 'Wajib', 'type' => 'wajib', 'icon' => 'id'],
                                    ['nama' => 'KTP Ibu', 'status' => 'Wajib', 'type' => 'wajib', 'icon' => 'id'],
                                    [
                                        'nama' => 'Pas Foto 4x6 (Bg Merah)',
                                        'status' => 'Wajib',
                                        'type' => 'wajib',
                                        'icon' => 'photo',
                                    ],
                                    [
                                        'nama' => 'Piagam / Nilai Raport',
                                        'status' => 'Prestasi',
                                        'type' => 'prestasi',
                                        'icon' => 'award',
                                    ],
                                    [
                                        'nama' => 'Kartu KIP, KKS, atau PKH',
                                        'status' => 'Bila Ada',
                                        'type' => 'opsional',
                                        'icon' => 'card',
                                        'full' => true,
                                    ],
                                ];
                            @endphp

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($dokumenList as $dok)
                                    <div
                                        class="{{ !empty($dok['full']) ? 'sm:col-span-2' : '' }} flex items-center justify-between gap-3 p-3.5 rounded-xl bg-slate-50/80 border border-slate-200/80 hover:border-[#31694E]/40 hover:bg-[#31694E]/[0.03] transition-colors">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <span class="text-[#31694E] flex-shrink-0">
                                                @if ($dok['icon'] === 'id')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                                    </svg>
                                                @elseif ($dok['icon'] === 'photo')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                @elseif ($dok['icon'] === 'award')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                                    </svg>
                                                @elseif ($dok['icon'] === 'card')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                                    </svg>
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                @endif
                                            </span>
                                            <span class="text-slate-700 text-xs sm:text-sm font-medium truncate">
                                                {{ $dok['nama'] }}
                                            </span>
                                        </div>

                                        @if ($dok['type'] === 'wajib')
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#31694E]/15 text-[#31694E] flex-shrink-0">
                                                {{ $dok['status'] }}
                                            </span>
                                        @elseif ($dok['type'] === 'prestasi')
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800 flex-shrink-0">
                                                {{ $dok['status'] }}
                                            </span>
                                        @else
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200/80 text-slate-600 flex-shrink-0">
                                                {{ $dok['status'] }}
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================== PEMBATAS SECTION 1 ================== -->
            <div class="flex items-center justify-center" aria-hidden="true">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-[#31694E]/20 to-transparent"></div>
                <div class="mx-4 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#31694E]/25"></span>
                    <span class="w-2 h-2 rotate-45 bg-[#31694E]/45"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#31694E]/25"></span>
                </div>
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-[#31694E]/20 to-transparent"></div>
            </div>

            <!-- ================== INFO UNIT PENDIDIKAN ================== -->
            <section class="py-12 sm:py-16 lg:py-20">
                @include('components.section-header', [
                    'id' => 'info-unit-pendidikan',
                    'title' => 'Informasi Unit Pendidikan',
                    'subtitle' =>
                        "Pilih lembaga di bawah Yayasan Mamba'ul Ma'arif untuk melihat detail informasi atau menghubungi admin",
                ])

                <div class="mt-8 sm:mt-10">
                    @if ($units && $units->count() > 0)
                        <div id="unitGrid" class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                            @foreach ($units as $unit)
                                @php
                                    $isOddLast = $loop->last && $loop->odd;

                                    $wa_number = null;
                                    if ($unit->whatsapp_number) {
                                        $wa_number = preg_replace('/\D/', '', $unit->whatsapp_number);
                                        if (substr($wa_number, 0, 1) === '0') {
                                            $wa_number = '62' . substr($wa_number, 1);
                                        } elseif (substr($wa_number, 0, 2) !== '62') {
                                            $wa_number = '62' . $wa_number;
                                        }
                                    }
                                @endphp

                                <div
                                    class="unit-card {{ $loop->iteration > 3 ? 'hidden md:flex' : 'flex' }} {{ $isOddLast ? 'md:col-span-2' : '' }} bg-white rounded-2xl p-6 shadow-md hover:shadow-lg border border-slate-200/80 transition-all duration-300 flex-col justify-between">
                                    <div
                                        class="{{ $isOddLast ? 'md:flex md:items-center md:justify-between md:gap-6' : '' }}">
                                        {{-- Info Lembaga (Dinamis dari Admin + Default Badge/Deskripsi) --}}
                                        <div class="min-w-0">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#31694E]/10 text-[#31694E] mb-3">
                                                Unit Pendidikan
                                            </span>
                                            <h3 class="font-bold text-base sm:text-lg text-[#31694E] leading-snug">
                                                {{ $unit->name }}
                                            </h3>
                                            <p class="text-slate-500 text-xs sm:text-sm mt-1.5 leading-relaxed">
                                                Lembaga pendidikan resmi di bawah naungan Yayasan Mamba'ul Ma'arif Denanyar
                                                Jombang.
                                            </p>
                                        </div>

                                        {{-- Tombol Aksi --}}
                                        <div
                                            class="{{ $isOddLast ? 'mt-5 pt-4 border-t border-slate-100 md:mt-0 md:pt-0 md:border-t-0 flex-shrink-0' : 'mt-5 pt-4 border-t border-slate-100' }} flex flex-wrap items-center gap-2.5">
                                            @if ($wa_number)
                                                <a href="https://wa.me/{{ $wa_number }}?text=Halo%2C%20saya%20ingin%20menanyakan%20tentang%20pendaftaran%20PPDB%20{{ urlencode($unit->name) }}"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white text-xs sm:text-sm font-semibold shadow-sm hover:shadow transition-all duration-200 active:scale-95">
                                                    <svg class="w-4 h-4 text-white" fill="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path
                                                            d="M12 0C5.373 0 0 5.373 0 12c0 2.251.627 4.366 1.711 6.18L0 24l6.519-2.133A11.95 11.95 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818c-1.846 0-3.637-.476-5.168-1.314l-.371-.204-3.866 1.263 1.289-3.738-.237-.378A9.818 9.818 0 0 1 2.182 12c0-5.391 4.391-9.782 9.818-9.782 5.391 0 9.782 4.391 9.782 9.782 0 5.391-4.391 9.818-9.782 9.818zm5.371-7.349c-.293-.146-1.734-.855-2.002-.952-.268-.098-.464-.146-.66.146-.195.292-.761.952-.93 1.151-.167.195-.342.219-.635.073-.293-.146-1.237-.457-2.359-1.456-.873-.774-1.461-1.732-1.633-2.026-.165-.292-.018-.451.128-.597.131-.131.293-.342.44-.512.146-.17.195-.293.293-.488.098-.195.049-.366-.025-.512-.073-.146-.66-1.587-.905-2.176-.238-.569-.479-.491-.66-.5-.171-.007-.366-.009-.561-.009-.195 0-.512.073-.78.365-.268.293-1.024.999-1.024 2.44 0 1.439 1.05 2.831 1.196 3.027.146.195 2.061 3.15 4.996 4.412.699.301 1.245.48 1.669.613.701.224 1.339.192 1.843.116.562-.084 1.731-.707 1.976-1.391.245-.683.245-1.268.171-1.391-.073-.122-.268-.195-.562-.341" />
                                                    </svg>
                                                    <span>Chat Admin</span>
                                                </a>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-3.5 py-2 rounded-full bg-slate-100 text-slate-400 text-xs italic">
                                                    WA belum tersedia
                                                </span>
                                            @endif

                                            @if ($unit->google_drive_link)
                                                <a href="{{ $unit->google_drive_link }}" target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-[#31694E]/10 hover:bg-[#31694E] text-[#31694E] hover:text-white text-xs sm:text-sm font-semibold transition-all duration-200 active:scale-95">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span>Lihat Detail</span>
                                                </a>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-3.5 py-2 rounded-full bg-slate-100 text-slate-400 text-xs italic">
                                                    Detail belum tersedia
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Tombol Load More Mobile (+3 card per klik) --}}
                        @if ($units->count() > 3)
                            <div id="unitLoadMoreWrap" class="mt-7 flex justify-center md:hidden">
                                <button type="button" id="unitLoadMoreBtn"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#31694E] text-white text-xs sm:text-sm font-semibold shadow-sm transition-transform duration-200 active:scale-95">
                                    <span id="unitLoadMoreText">Lihat Unit Lainnya ({{ $units->count() - 3 }})</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>

                            <script>
                                (function() {
                                    const cards = Array.from(document.querySelectorAll('.unit-card'));
                                    const wrap = document.getElementById('unitLoadMoreWrap');
                                    const btn = document.getElementById('unitLoadMoreBtn');
                                    const textEl = document.getElementById('unitLoadMoreText');
                                    let visibleCount = 3;
                                    const step = 3;

                                    if (btn) {
                                        btn.addEventListener('click', function() {
                                            visibleCount += step;
                                            cards.forEach((card, idx) => {
                                                if (idx < visibleCount) {
                                                    card.classList.remove('hidden', 'md:flex');
                                                    card.classList.add('flex');
                                                }
                                            });

                                            const remaining = cards.length - visibleCount;
                                            if (remaining <= 0) {
                                                wrap.classList.add('hidden');
                                            } else if (textEl) {
                                                textEl.textContent = `Lihat Unit Lainnya (${remaining})`;
                                            }
                                        });
                                    }
                                })();
                            </script>
                        @endif
                    @else
                        <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-md border border-slate-200/80">
                            @include('components.empty-state', [
                                'icon' => 'building',
                                'title' => 'Belum ada unit pendidikan',
                                'subtitle' => 'Admin sedang menyiapkan informasi unit pendidikan',
                            ])
                        </div>
                    @endif
                </div>
            </section>

            <!-- ================== PEMBATAS SECTION 2 ================== -->
            <div class="flex items-center justify-center" aria-hidden="true">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-[#31694E]/20 to-transparent"></div>
                <div class="mx-4 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#31694E]/25"></span>
                    <span class="w-2 h-2 rotate-45 bg-[#31694E]/45"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#31694E]/25"></span>
                </div>
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-[#31694E]/20 to-transparent"></div>
            </div>

            <!-- ================== DAFTAR ASRAMA ================== -->
            <section class="py-12 sm:py-16 lg:py-20">
                @include('components.section-header', [
                    'id' => 'info-asrama',
                    'title' => 'Daftar Asrama',
                    'subtitle' => 'Temukan asrama pondok pesantren berdasarkan kategori atau pencarian nama',
                ])

                <div class="mt-8 sm:mt-10">
                    @if ($asramas && $asramas->count() > 0)
                        {{-- Filter & Search Bar --}}
                        <div
                            class="bg-white rounded-2xl p-4 sm:p-5 shadow-md border border-slate-200/80 mb-6 sm:mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5">
                            {{-- Filter Pills --}}
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" data-asrama-filter="all"
                                    class="asrama-filter-btn px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-[#31694E] text-white shadow-sm">
                                    Semua
                                </button>
                                <button type="button" data-asrama-filter="putra"
                                    class="asrama-filter-btn px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-[#31694E]/10 text-[#31694E] hover:bg-[#31694E]/20">
                                    Putra
                                </button>
                                <button type="button" data-asrama-filter="putri"
                                    class="asrama-filter-btn px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-[#31694E]/10 text-[#31694E] hover:bg-[#31694E]/20">
                                    Putri
                                </button>
                                <button type="button" data-asrama-filter="putra-putri"
                                    class="asrama-filter-btn px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-[#31694E]/10 text-[#31694E] hover:bg-[#31694E]/20">
                                    Putra &amp; Putri
                                </button>
                            </div>

                            {{-- Search Input & Counter --}}
                            <div class="flex items-center gap-3 w-full lg:w-auto">
                                <div class="relative flex-1 lg:w-64">
                                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input type="text" id="asramaSearchInput" placeholder="Cari nama asrama..."
                                        class="w-full pl-9 pr-4 py-1.5 sm:py-2 rounded-full border border-slate-200 focus:border-[#31694E] focus:ring-2 focus:ring-[#31694E]/20 outline-none text-xs sm:text-sm text-slate-700 placeholder-slate-400 transition">
                                </div>
                                <span class="text-xs sm:text-sm font-semibold text-slate-500 whitespace-nowrap">
                                    <span id="asramaVisibleCount">{{ $asramas->count() }}</span> Asrama
                                </span>
                            </div>
                        </div>

                        {{-- Grid Kartu Asrama (3 Kolom) --}}
                        <div id="asramaGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                            @foreach ($asramas as $asrama)
                                @php
                                    $lowerName = strtolower($asrama->name);
                                    $hasPutra = str_contains($lowerName, 'putra');
                                    $hasPutri = str_contains($lowerName, 'putri');

                                    if ($hasPutra && $hasPutri) {
                                        $kategoriSlug = 'putra-putri';
                                        $kategoriLabel = 'Putra & Putri';
                                    } elseif ($hasPutra) {
                                        $kategoriSlug = 'putra';
                                        $kategoriLabel = 'Putra';
                                    } elseif ($hasPutri) {
                                        $kategoriSlug = 'putri';
                                        $kategoriLabel = 'Putri';
                                    } else {
                                        $kategoriSlug = 'umum';
                                        $kategoriLabel = 'Asrama';
                                    }

                                    $wa_number = null;
                                    if ($asrama->whatsapp_number) {
                                        $wa_number = preg_replace('/\D/', '', $asrama->whatsapp_number);
                                        if (substr($wa_number, 0, 1) === '0') {
                                            $wa_number = '62' . substr($wa_number, 1);
                                        } elseif (substr($wa_number, 0, 2) !== '62') {
                                            $wa_number = '62' . $wa_number;
                                        }
                                    }

                                    $initialVisibility = 'flex';
                                    if ($loop->iteration > 6) {
                                        $initialVisibility = 'hidden';
                                    } elseif ($loop->iteration > 4) {
                                        $initialVisibility = 'hidden lg:flex';
                                    } elseif ($loop->iteration > 3) {
                                        $initialVisibility = 'hidden md:flex';
                                    }
                                @endphp

                                <div class="asrama-card {{ $initialVisibility }} bg-white rounded-2xl p-5 sm:p-6 shadow-md hover:shadow-lg border border-slate-200/80 transition-all duration-300 flex-col justify-between"
                                    data-kategori="{{ $kategoriSlug }}" data-nama="{{ $lowerName }}">
                                    {{-- Atas: Badge Kategori & Nama Asrama --}}
                                    <div>
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#31694E]/10 text-[#31694E] mb-3">
                                            {{ $kategoriLabel }}
                                        </span>
                                        <h3 class="font-bold text-base sm:text-lg text-[#31694E] leading-snug capitalize">
                                            {{ $asrama->name }}
                                        </h3>
                                    </div>

                                    {{-- Bawah: Tombol Chat & Detail --}}
                                    <div
                                        class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                                        @if ($wa_number)
                                            <a href="https://wa.me/{{ $wa_number }}?text=Halo%2C%20saya%20ingin%20menanyakan%20tentang%20asrama%20{{ urlencode($asrama->name) }}"
                                                target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 rounded-full bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white text-xs sm:text-sm font-semibold shadow-sm hover:shadow transition-all duration-200 active:scale-95">
                                                <svg class="w-3.5 h-3.5 text-white" fill="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 0C5.373 0 0 5.373 0 12c0 2.251.627 4.366 1.711 6.18L0 24l6.519-2.133A11.95 11.95 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818c-1.846 0-3.637-.476-5.168-1.314l-.371-.204-3.866 1.263 1.289-3.738-.237-.378A9.818 9.818 0 0 1 2.182 12c0-5.391 4.391-9.782 9.818-9.782 5.391 0 9.782 4.391 9.782 9.782 0 5.391-4.391 9.818-9.782 9.818zm5.371-7.349c-.293-.146-1.734-.855-2.002-.952-.268-.098-.464-.146-.66.146-.195.292-.761.952-.93 1.151-.167.195-.342.219-.635.073-.293-.146-1.237-.457-2.359-1.456-.873-.774-1.461-1.732-1.633-2.026-.165-.292-.018-.451.128-.597.131-.131.293-.342.44-.512.146-.17.195-.293.293-.488.098-.195.049-.366-.025-.512-.073-.146-.66-1.587-.905-2.176-.238-.569-.479-.491-.66-.5-.171-.007-.366-.009-.561-.009-.195 0-.512.073-.78.365-.268.293-1.024.999-1.024 2.44 0 1.439 1.05 2.831 1.196 3.027.146.195 2.061 3.15 4.996 4.412.699.301 1.245.48 1.669.613.701.224 1.339.192 1.843.116.562-.084 1.731-.707 1.976-1.391.245-.683.245-1.268.171-1.391-.073-.122-.268-.195-.562-.341" />
                                                </svg>
                                                <span>Chat</span>
                                            </a>
                                        @else
                                            <span class="text-slate-400 text-xs italic">
                                                Belum tersedia
                                            </span>
                                        @endif

                                        @if ($asrama->google_drive_link)
                                            <a href="{{ $asrama->google_drive_link }}" target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#31694E]/10 hover:bg-[#31694E] text-[#31694E] hover:text-white text-xs sm:text-sm font-semibold transition-all duration-200 active:scale-95">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                <span>Detail</span>
                                            </a>
                                        @else
                                            <span class="text-slate-400 text-xs italic">
                                                Belum tersedia
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Tombol Load More (Mobile: +3, Tablet: +4, Desktop: +6 / 2 baris) --}}
                        <div id="asramaLoadMoreWrap"
                            class="mt-7 sm:mt-8 {{ $asramas->count() > 6 ? 'flex' : ($asramas->count() > 3 ? 'flex lg:hidden' : 'hidden') }} justify-center">
                            <button type="button" id="asramaLoadMoreBtn"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#31694E] text-white text-xs sm:text-sm font-semibold shadow-sm transition-transform duration-200 active:scale-95">
                                <span id="asramaLoadMoreText">Lihat Asrama Lainnya</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>

                        {{-- Pesan jika hasil filter/pencarian kosong --}}
                        <div id="asramaEmptyFilter"
                            class="hidden bg-white rounded-2xl p-8 text-center shadow-md border border-slate-200/80">
                            <p class="font-bold text-[#31694E] text-base">Asrama tidak ditemukan</p>
                            <p class="text-slate-500 text-xs sm:text-sm mt-1">Coba pilih kategori lain atau ubah kata kunci
                                pencarian.</p>
                        </div>

                        <script>
                            (function() {
                                const filterBtns = document.querySelectorAll('.asrama-filter-btn');
                                const searchInput = document.getElementById('asramaSearchInput');
                                const cards = Array.from(document.querySelectorAll('.asrama-card'));
                                const countEl = document.getElementById('asramaVisibleCount');
                                const emptyEl = document.getElementById('asramaEmptyFilter');
                                const loadMoreWrap = document.getElementById('asramaLoadMoreWrap');
                                const loadMoreBtn = document.getElementById('asramaLoadMoreBtn');
                                const loadMoreText = document.getElementById('asramaLoadMoreText');

                                let activeFilter = 'all';

                                function getStepByScreen() {
                                    if (window.innerWidth >= 1024) return 6; // Desktop (3 kolom x 2 baris = 6)
                                    if (window.innerWidth >= 768) return 4; // Tablet (2 kolom x 2 baris = 4)
                                    return 3; // Mobile (1 kolom x 3 card = 3)
                                }

                                let currentLimit = getStepByScreen();

                                function applyAsramaFilter(resetLimit = true) {
                                    if (resetLimit) {
                                        currentLimit = getStepByScreen();
                                    }

                                    const keyword = (searchInput?.value || '').trim().toLowerCase();
                                    let matchedCount = 0;

                                    cards.forEach(card => {
                                        const matchKategori = activeFilter === 'all' || card.dataset.kategori === activeFilter;
                                        const matchNama = !keyword || card.dataset.nama.includes(keyword);

                                        if (matchKategori && matchNama) {
                                            matchedCount++;
                                            card.classList.remove('hidden', 'md:flex', 'lg:flex');
                                            if (matchedCount <= currentLimit) {
                                                card.classList.add('flex');
                                            } else {
                                                card.classList.add('hidden');
                                            }
                                        } else {
                                            card.classList.remove('flex', 'md:flex', 'lg:flex');
                                            card.classList.add('hidden');
                                        }
                                    });

                                    if (countEl) countEl.textContent = matchedCount;
                                    if (emptyEl) emptyEl.classList.toggle('hidden', matchedCount > 0);

                                    if (loadMoreWrap) {
                                        loadMoreWrap.classList.remove('hidden', 'flex', 'lg:hidden');
                                        const remaining = matchedCount - currentLimit;
                                        if (remaining > 0) {
                                            loadMoreWrap.classList.add('flex');
                                            if (loadMoreText) {
                                                loadMoreText.textContent = `Lihat Asrama Lainnya (${remaining})`;
                                            }
                                        } else {
                                            loadMoreWrap.classList.add('hidden');
                                        }
                                    }
                                }

                                // Inisialisasi label tombol sesuai ukuran layar saat halaman dimuat
                                applyAsramaFilter(true);

                                if (loadMoreBtn) {
                                    loadMoreBtn.addEventListener('click', function() {
                                        currentLimit += getStepByScreen();
                                        applyAsramaFilter(false);
                                    });
                                }

                                filterBtns.forEach(btn => {
                                    btn.addEventListener('click', function() {
                                        activeFilter = this.dataset.asramaFilter;

                                        filterBtns.forEach(b => {
                                            b.classList.remove('bg-[#31694E]', 'text-white', 'shadow-sm');
                                            b.classList.add('bg-[#31694E]/10', 'text-[#31694E]',
                                                'hover:bg-[#31694E]/20');
                                        });

                                        this.classList.remove('bg-[#31694E]/10', 'text-[#31694E]', 'hover:bg-[#31694E]/20');
                                        this.classList.add('bg-[#31694E]', 'text-white', 'shadow-sm');

                                        applyAsramaFilter(true);
                                    });
                                });

                                if (searchInput) {
                                    searchInput.addEventListener('input', function() {
                                        applyAsramaFilter(true);
                                    });
                                }
                            })();
                        </script>
                    @else
                        <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-md border border-slate-200/80">
                            @include('components.empty-state', [
                                'icon' => 'building',
                                'title' => 'Belum ada daftar asrama',
                                'subtitle' => 'Admin sedang menyiapkan informasi asrama',
                            ])
                        </div>
                    @endif
                </div>
            </section>

            <!-- ================== PEMBATAS SECTION 3 ================== -->
            <div class="flex items-center justify-center" aria-hidden="true">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-[#31694E]/20 to-transparent"></div>
                <div class="mx-4 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#31694E]/25"></span>
                    <span class="w-2 h-2 rotate-45 bg-[#31694E]/45"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#31694E]/25"></span>
                </div>
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-[#31694E]/20 to-transparent"></div>
            </div>

            <!-- ================== PILIH JENJANG PENDIDIKAN ================== -->
            <section class="py-12 sm:py-16 lg:py-20">
                @include('components.section-header', [
                    'id' => 'pendaftaran',
                    'title' => 'Pilih Jenjang Pendidikan',
                    'subtitle' => 'Silakan pilih jenjang pendidikan yang ingin Anda daftarkan',
                ])

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 mt-8 sm:mt-10">
                    @include('components.education-card', [
                        'jenjang' => 'SD',
                        'title' => 'Sekolah Dasar',
                        'requirement' => 'Usia 6-7 tahun',
                        'showButton' => $setting->show_register_button,
                    ])

                    @include('components.education-card', [
                        'jenjang' => 'SMP',
                        'title' => 'Sekolah Menengah Pertama',
                        'requirement' => 'Lulusan SD/MI',
                        'showButton' => $setting->show_register_button,
                    ])

                    @include('components.education-card', [
                        'jenjang' => 'SMA',
                        'title' => 'Sekolah Menengah Atas',
                        'requirement' => 'Lulusan SMP/MTS',
                        'showButton' => $setting->show_register_button,
                    ])
                </div>
            </section>

            <!-- ================== PEMBATAS SECTION 4 ================== -->
            <div class="flex items-center justify-center" aria-hidden="true">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-[#31694E]/20 to-transparent"></div>
                <div class="mx-4 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#31694E]/25"></span>
                    <span class="w-2 h-2 rotate-45 bg-[#31694E]/45"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#31694E]/25"></span>
                </div>
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-[#31694E]/20 to-transparent"></div>
            </div>

            <!-- ================== MAP ================== -->
            <section class="pt-12 pb-16 sm:pt-16 sm:pb-20 lg:pt-20 lg:pb-24">
                @include('components.section-header', [
                    'id' => 'lokasi',
                    'title' => "Lokasi Yayasan Mamba'ul Ma'arif Denanyar Jombang",
                    'subtitle' => "Lihat peta lokasi Yayasan Mamba'ul Ma'arif Denanyar Jombang",
                ])

                <div
                    class="w-full rounded-3xl overflow-hidden shadow-xl border border-slate-200/80 mt-8 sm:mt-10 h-80 sm:h-96">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.1702272161723!2d112.2163839!3d-7.5332757!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e783ff43fed5cb3%3A0x286ef025a0465ae8!2sMamba'ul%20Ma'arif!5e0!3m2!1sen!2sid!4v1702000000000!5m2!1sen!2sid"
                        class="w-full h-full" style="border:0;" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" title="Lokasi Yayasan Mamba'ul Ma'arif">
                    </iframe>
                </div>
            </section>

        </div>
    </div>
@endsection
