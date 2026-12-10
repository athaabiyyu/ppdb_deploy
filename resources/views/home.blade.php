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
       target="_blank"
       rel="noopener noreferrer"
       class="fixed right-4 sm:right-6 bottom-6 sm:bottom-8 w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-green-400 to-green-600 hover:from-green-500 hover:to-green-700 rounded-full shadow-lg hover:shadow-2xl transition-all duration-300 flex items-center justify-center z-40 group animate-bounce"
       title="Chat dengan kami via WhatsApp">
        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.251.627 4.366 1.711 6.18L0 24l6.519-2.133A11.95 11.95 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818c-1.846 0-3.637-.476-5.168-1.314l-.371-.204-3.866 1.263 1.289-3.738-.237-.378A9.818 9.818 0 0 1 2.182 12c0-5.391 4.391-9.782 9.818-9.782 5.391 0 9.782 4.391 9.782 9.782 0 5.391-4.391 9.818-9.782 9.818zm5.371-7.349c-.293-.146-1.734-.855-2.002-.952-.268-.098-.464-.146-.66.146-.195.292-.761.952-.93 1.151-.167.195-.342.219-.635.073-.293-.146-1.237-.457-2.359-1.456-.873-.774-1.461-1.732-1.633-2.026-.165-.292-.018-.451.128-.597.131-.131.293-.342.44-.512.146-.17.195-.293.293-.488.098-.195.049-.366-.025-.512-.073-.146-.66-1.587-.905-2.176-.238-.569-.479-.491-.66-.5-.171-.007-.366-.009-.561-.009-.195 0-.512.073-.78.365-.268.293-1.024.999-1.024 2.44 0 1.439 1.05 2.831 1.196 3.027.146.195 2.061 3.15 4.996 4.412.699.301 1.245.48 1.669.613.701.224 1.339.192 1.843.116.562-.084 1.731-.707 1.976-1.391.245-.683.245-1.268.171-1.391-.073-.122-.268-.195-.562-.341"/>
        </svg>
        <div class="absolute -top-12 right-0 bg-gray-900 text-white text-xs sm:text-sm px-3 py-2 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
            Chat dengan kami
        </div>
    </a>
    <!-- ================== HERO SECTION ================== -->
    <section class="relative w-full" id="home">
        @if ($heroImage && $heroImage->image_path)
            {{-- Hero Image yang sudah ada --}}
            <div class="w-full overflow-hidden">
                <img 
                    src="{{ asset($heroImage->image_path) }}"
                    alt="Hero Banner"
                    loading="eager"
                    fetchpriority="high"
                    decoding="async"
                    width="1200"
                    height="600"
                    class="w-full h-auto min-h-[300px] md:min-h-[500px] lg:min-h-screen lg:max-h-screen object-cover block">
            </div>
        @else
            {{-- Placeholder ketika tidak ada gambar --}}
            <div class="w-full aspect-video md:h-[95vh] md:max-h-screen bg-gradient-to-br from-[#31694E]/5 to-[#4a9b6f]/5
                        flex items-center justify-center overflow-hidden px-4">
                
                <div class="text-center max-w-sm md:max-w-md">
                    
                    <div class="mx-auto mb-4 md:mb-6 
                                w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24
                                rounded-2xl 
                                bg-gradient-to-br from-[#31694E]/10 to-[#4a9b6f]/20
                                flex items-center justify-center">
                        
                        <svg class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 text-[#31694E]"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

    <!-- ================== MAIN CONTENT ================== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- ================== INFO & ALUR ================== -->
<section class="py-8 sm:py-12 md:py-16 lg:py-20">
            @include('components.section-header', [
                'id' => 'info-alur',
                'title' => 'Syarat & Alur Pendaftaran',
                'subtitle' => 'Panduan lengkap untuk mendaftar PPDB'
            ])

            <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 md:p-10 lg:p-12 border-t-4 border-[#31694E] mt-6 sm:mt-8">
                <div class="grid md:grid-cols-2 gap-8 md:gap-10 lg:gap-12 mt-2">
                    {{-- Syarat Pendaftaran --}}
                    <div>
                        <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-gradient-to-br from-[#31694E]/10 to-[#4a9b6f]/20 flex items-center justify-center flex-shrink-0 transition-all">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        
                            <div class="min-w-0">
                                <h3 class="font-bold text-lg sm:text-xl md:text-2xl text-[#31694E] leading-tight truncate sm:whitespace-normal">
                                    Syarat Pendaftaran
                                </h3>
                                <p class="text-gray-500 text-xs md:text-sm">
                                    Persyaratan yang diperlukan
                                </p>
                            </div>
                        </div>

                        <ul class="space-y-4 pl-1 py-2">
                            @forelse ($requirements as $req)
                                @include('components.requirement-item', [
                                    'text' => $req->text,
                                    'number' => $loop->iteration
                                ])
                            @empty
                                @include('components.empty-state', [
                                    'icon' => 'check',
                                    'title' => 'Belum ada syarat pendaftaran',
                                    'subtitle' => 'Admin sedang menyiapkan informasi'
                                ])
                            @endforelse
                        </ul>
                    </div>

                    {{-- Alur Pendaftaran --}}
                    <div>
                        <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-gradient-to-br from-[#31694E]/10 to-[#4a9b6f]/20 flex items-center justify-center flex-shrink-0 transition-all duration-300">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-[#31694E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                        
                            <div class="min-w-0">
                                <h3 class="font-bold text-xl md:text-2xl text-[#31694E] leading-tight">
                                    Alur Pendaftaran
                                </h3>
                                <p class="text-gray-500 text-xs md:text-sm mt-0.5">
                                    Tahapan pendaftaran
                                </p>
                            </div>
                        </div>

                        <ol class="space-y-4 pl-1">
                            @forelse ($flows as $flow)
                                @include('components.flow-item', [
                                    'text' => $flow->text,
                                    'stepNumber' => $flow->step_number,
                                    'isLast' => $loop->last
                                ])
                            @empty
                                @include('components.empty-state', [
                                    'icon' => 'lightning',
                                    'title' => 'Belum ada alur pendaftaran',
                                    'subtitle' => 'Admin sedang menyiapkan informasi'
                                ])
                            @endforelse
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================== INFO UNIT PENDIDIKAN ================== -->
        <section class="py-8 sm:py-12 md:py-16 lg:py-20">
            @include('components.section-header', [
                'id' => 'info-unit-pendidikan',
                'title' => 'Informasi Unit Pendidikan',
                'subtitle' => 'Klik tombol Detail untuk melihat informasi lengkap tiap lembaga'
            ])
            <div class="bg-white rounded-2xl shadow-lg sm:shadow-xl p-4 sm:p-8 md:p-10 lg:p-12 border-t-4 border-[#31694E] mt-6 sm:mt-8">
                @if ($units && $units->count() > 0)
                    <div class="overflow-x-auto -mx-4 sm:mx-0">
                        <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                            <div class="overflow-hidden rounded-xl border border-gray-300">
                                <table class="w-full table-auto border-separate border-spacing-0">
                                <thead>
                                    <tr class="bg-[#31694E] text-white">
                                        <th class="py-3.5 px-4 text-center text-xs sm:text-sm font-semibold uppercase tracking-wider border-b border-r border-[#3d8361]">
                                            Unit Pendidikan
                                        </th>
                                        <th class="py-3.5 px-4 text-center text-xs sm:text-sm font-semibold uppercase tracking-wider border-b border-r border-[#3d8361]">
                                            WhatsApp
                                        </th>
                                        <th class="py-3.5 px-4 text-center text-xs sm:text-sm font-semibold uppercase tracking-wider border-b border-[#3d8361]">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    @foreach ($units as $unit)
                                        <tr class="hover:bg-gray-50 transition-colors duration-200 text-center">
                                            <td class="py-4 px-4 border-b border-r border-gray-300">
                                                <span class="font-bold text-[#31694E] text-xs sm:text-base capitalize block">
                                                    {{ $unit->name }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-4 border-b border-r border-gray-300">
                                                @if ($unit->whatsapp_number)
                                                    @php
                                                        // Konversi 0xxx menjadi 62xxx
                                                        $wa_number = $unit->whatsapp_number;
                                                        $wa_number = preg_replace('/\D/', '', $wa_number); // Hapus non-digit
                                                        
                                                        if (substr($wa_number, 0, 1) === '0') {
                                                            $wa_number = '62' . substr($wa_number, 1);
                                                        } elseif (substr($wa_number, 0, 2) !== '62') {
                                                            $wa_number = '62' . $wa_number;
                                                        }
                                                    @endphp
                                                    <a href="https://wa.me/{{ $wa_number }}?text=Halo%2C%20saya%20ingin%20menanyakan%20tentang%20pendaftaran%20PPDB%20{{ urlencode($unit->name) }}"
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       title="Chat via WhatsApp"
                                                       class="group inline-flex items-center justify-center
                                                              bg-gradient-to-br from-green-400 to-green-600
                                                              hover:from-green-500 hover:to-green-700
                                                              text-white shadow-md hover:shadow-lg
                                                              transition-all duration-300
                                                              active:scale-95
                                                              rounded-full
                                                              px-2.5 sm:px-4
                                                              py-2 gap-2
                                                              text-xs sm:text-sm font-semibold">
                                                    
                                                        <!-- WhatsApp Icon (SAMA PERSIS SEPERTI FLOATING) -->
                                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 group-hover:scale-110 transition-transform"
                                                             fill="currentColor"
                                                             viewBox="0 0 24 24"
                                                             xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.251.627 4.366 1.711 6.18L0 24l6.519-2.133A11.95 11.95 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818c-1.846 0-3.637-.476-5.168-1.314l-.371-.204-3.866 1.263 1.289-3.738-.237-.378A9.818 9.818 0 0 1 2.182 12c0-5.391 4.391-9.782 9.818-9.782 5.391 0 9.782 4.391 9.782 9.782 0 5.391-4.391 9.818-9.782 9.818zm5.371-7.349c-.293-.146-1.734-.855-2.002-.952-.268-.098-.464-.146-.66.146-.195.292-.761.952-.93 1.151-.167.195-.342.219-.635.073-.293-.146-1.237-.457-2.359-1.456-.873-.774-1.461-1.732-1.633-2.026-.165-.292-.018-.451.128-.597.131-.131.293-.342.44-.512.146-.17.195-.293.293-.488.098-.195.049-.366-.025-.512-.073-.146-.66-1.587-.905-2.176-.238-.569-.479-.491-.66-.5-.171-.007-.366-.009-.561-.009-.195 0-.512.073-.78.365-.268.293-1.024.999-1.024 2.44 0 1.439 1.05 2.831 1.196 3.027.146.195 2.061 3.15 4.996 4.412.699.301 1.245.48 1.669.613.701.224 1.339.192 1.843.116.562-.084 1.731-.707 1.976-1.391.245-.683.245-1.268.171-1.391-.073-.122-.268-.195-.562-.341"/>
                                                        </svg>
                                                    
                                                        <!-- Text hidden di mobile -->
                                                        <span class="hidden sm:inline">Chat</span>
                                                    </a>


                                                @else
                                                    <span class="text-gray-400 text-[11px] sm:text-xs italic">
                                                        Belum tersedia
                                                    </span>
                                                @endif
                                            </td>
                                            {{-- END KOLOM WHATSAPP --}}
                                            <td class="py-4 px-4 border-b border-gray-200">
                                                @if ($unit->google_drive_link)
                                                    <a href="{{ $unit->google_drive_link }}"
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       class="inline-flex items-center justify-center
                                                              bg-green-100 text-green-700 border border-green-300
                                                              hover:bg-green-700 hover:text-white
                                                              px-4 py-1.5 rounded-lg transition-all
                                                              duration-300 text-xs sm:text-sm font-medium">
                                                        <svg class="w-3.5 h-3.5 mr-1.5 hidden sm:block"
                                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5
                                                                     c4.478 0 8.268 2.943 9.542 7
                                                                     -1.274 4.057-5.064 7-9.542 7
                                                                     -4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                        Detail
                                                    </a>
                                                @else
                                                    <span class="text-gray-400 text-[11px] sm:text-xs italic">
                                                        Belum tersedia
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-3 md:gap-4 mt-4 sm:mt-6 md:mt-0 mb-2">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-gradient-to-br from-[#31694E]/10 to-[#4a9b6f]/20 flex items-center justify-center flex-shrink-0 transition-all">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-[#31694E]"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 10h18M3 14h18M10 3v18M14 3v18M4 4h16a1 1 0 011 1v14a1 1 0 01-1 1H4a1 1 0 01-1-1V5a1 1 0 011-1z" />
                            </svg>
                        </div>                   
                                    
                        <div class="min-w-0">
                            <h3 class="font-bold text-lg sm:text-xl md:text-2xl text-[#31694E] leading-tight truncate sm:whitespace-normal">
                                                Tabel Unit Pendidikan
                            </h3>
                            <p class="text-gray-500 text-xs md:text-sm">
                                                Informasi detail mengenai lembaga
                            </p>
                        </div>
                    </div>
                    <div class="py-6">
                        @include('components.empty-state', [
                            'icon' => 'building',
                            'title' => 'Belum ada unit pendidikan',
                            'subtitle' => 'Admin sedang menyiapkan informasi unit pendidikan'
                        ])
                    </div>
                @endif
        
            </div>
        </section>
        
        <!-- ================== TABEL ASRAMA ================== -->
        <section class="py-8 sm:py-12 md:py-16 lg:py-20">
            @include('components.section-header', [
                'id' => 'info-asrama',
                'title' => 'Daftar Asrama',
                'subtitle' => 'Lihat daftar asrama yang tersedia'
            ])
            <div class="bg-white rounded-2xl shadow-lg sm:shadow-xl p-4 sm:p-8 md:p-10 lg:p-12 border-t-4 border-[#31694E] mt-6 sm:mt-8">
                @if ($asramas && $asramas->count() > 0)
                    <div class="overflow-x-auto -mx-4 sm:mx-0">
                        <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                            <div class="overflow-hidden rounded-xl border border-gray-300">
                                <table class="w-full table-auto border-separate border-spacing-0">
                                    <thead>
                                        <tr class="bg-[#31694E] text-white">
                                            <th class="py-3.5 px-4 text-center text-xs sm:text-sm font-semibold uppercase tracking-wider border-b border-r border-[#3d8361]">
                                                Nama Asrama
                                            </th>
                                            <th class="py-3.5 px-4 text-center text-xs sm:text-sm font-semibold uppercase tracking-wider border-b border-r border-[#3d8361]">
                                                WhatsApp
                                            </th>
                                            <th class="py-3.5 px-4 text-center text-xs sm:text-sm font-semibold uppercase tracking-wider border-b border-[#3d8361]">
                                                Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        @foreach ($asramas as $asrama)
                                            <tr class="hover:bg-gray-50 transition-colors duration-200 text-center">
                                                <td class="py-4 px-4 border-b border-r border-gray-300">
                                                    <span class="font-bold text-[#31694E] text-xs sm:text-base capitalize block">
                                                        {{ $asrama->name }}
                                                    </span>
                                                </td>
                                                <td class="py-4 px-4 border-b border-r border-gray-300">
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
                                                        <a href="https://wa.me/{{ $wa_number }}?text=Halo%2C%20saya%20ingin%20menanyakan%20tentang%20asrama%20{{ urlencode($asrama->name) }}"
                                                           target="_blank"
                                                           rel="noopener noreferrer"
                                                           class="inline-flex items-center justify-center
                                                                  bg-green-100 text-green-700 border border-green-300
                                                                  hover:bg-green-700 hover:text-white
                                                                  px-3 py-1.5 rounded-lg transition-all
                                                                  duration-300 text-xs sm:text-sm font-medium gap-1.5">
                                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.251.627 4.366 1.711 6.18L0 24l6.519-2.133A11.95 11.95 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818c-1.846 0-3.637-.476-5.168-1.314l-.371-.204-3.866 1.263 1.289-3.738-.237-.378A9.818 9.818 0 0 1 2.182 12c0-5.391 4.391-9.782 9.818-9.782 5.391 0 9.782 4.391 9.782 9.782 0 5.391-4.391 9.818-9.782 9.818z" fill="currentColor" />
                                                            </svg>
                                                            <span class="hidden sm:inline">Chat</span>
                                                        </a>
                                                    @else
                                                        <span class="text-gray-400 text-[11px] sm:text-xs italic">
                                                            Belum tersedia
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="py-4 px-4 border-b border-gray-200">
                                                    @if ($asrama->google_drive_link)
                                                        <a href="{{ $asrama->google_drive_link }}"
                                                           target="_blank"
                                                           rel="noopener noreferrer"
                                                           class="inline-flex items-center justify-center
                                                                  bg-green-100 text-green-700 border border-green-300
                                                                  hover:bg-green-700 hover:text-white
                                                                  px-4 py-1.5 rounded-lg transition-all
                                                                  duration-300 text-xs sm:text-sm font-medium">
                                                            <svg class="w-3.5 h-3.5 mr-1.5 hidden sm:block"
                                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5
                                                                         c4.478 0 8.268 2.943 9.542 7
                                                                         -1.274 4.057-5.064 7-9.542 7
                                                                         -4.477 0-8.268-2.943-9.542-7z" />
                                                            </svg>
                                                            Detail
                                                        </a>
                                                    @else
                                                        <span class="text-gray-400 text-[11px] sm:text-xs italic">
                                                            Belum tersedia
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-3 md:gap-4 mt-4 sm:mt-6 md:mt-0 mb-2">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-gradient-to-br from-[#31694E]/10 to-[#4a9b6f]/20 flex items-center justify-center flex-shrink-0 transition-all">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 text-[#31694E]"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 10h18M3 14h18M10 3v18M14 3v18M4 4h16a1 1 0 011 1v14a1 1 0 01-1 1H4a1 1 0 01-1-1V5a1 1 0 011-1z" />
                            </svg>
                        </div>                    
                        <div class="min-w-0">
                            <h3 class="font-bold text-lg sm:text-xl md:text-2xl text-[#31694E] leading-tight truncate sm:whitespace-normal">
                                Daftar Asrama
                            </h3>
                            <p class="text-gray-500 text-xs md:text-sm">
                                Daftar dari asrama yang tersedia
                            </p>
                        </div>
                    </div>
                    <div class="py-6">
                        @include('components.empty-state', [
                            'icon' => 'building',
                            'title' => 'Belum ada daftar asrama',
                            'subtitle' => 'Admin sedang menyiapkan informasi asrama'
                        ])
                    </div>
                @endif
            </div>
        </section>

        <!-- ================== PILIH JENJANG PENDIDIKAN ================== -->
        <section class="py-8 sm:py-12 md:py-16 lg:py-20">
            @include('components.section-header', [
                'id' => 'pendaftaran',
                'title' => 'Pilih Jenjang Pendidikan',
                'subtitle' => 'Silakan pilih jenjang pendidikan yang ingin Anda daftarkan'
            ])

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 md:gap-10 mt-6 sm:mt-8">
                @include('components.education-card', [
                    'jenjang' => 'SD',
                    'title' => 'Sekolah Dasar',
                    'requirement' => 'Usia 6-7 tahun',
                    'showButton' => $setting->show_register_button
                ])

                @include('components.education-card', [
                    'jenjang' => 'SMP',
                    'title' => 'Sekolah Menengah Pertama',
                    'requirement' => 'Lulusan SD/MI',
                    'showButton' => $setting->show_register_button
                ])

                @include('components.education-card', [
                    'jenjang' => 'SMA',
                    'title' => 'Sekolah Menengah Atas',
                    'requirement' => 'Lulusan SMP/MTS',
                    'showButton' => $setting->show_register_button
                ])
            </div>
        </section>

        <!-- ================== MAP ================== -->
        <section class="py-8 sm:py-12 md:py-16 lg:py-20">
            @include('components.section-header', [
                'id' => 'lokasi',
                'title' => "Lokasi Yayasan Mamba'ul Ma'arif Denanyar Jombang",
                'subtitle' => "Lihat peta lokasi Yayasan Mamba'ul Ma'arif Denanyar Jombang"
            ])

            <div class="w-full rounded-3xl overflow-hidden shadow-2xl mt-6 sm:mt-8 h-96">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.1702272161723!2d112.2163839!3d-7.5332757!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e783ff43fed5cb3%3A0x286ef025a0465ae8!2sMamba'ul%20Ma'arif!5e0!3m2!1sen!2sid!4v1702000000000!5m2!1sen!2sid"
                    class="w-full h-full"
                    style="border:0;"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi Yayasan Mamba'ul Ma'arif">
                </iframe>
            </div>
        </section>
    </div>
@endsection