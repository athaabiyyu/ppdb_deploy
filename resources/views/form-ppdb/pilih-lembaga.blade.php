@extends('layouts.app_home')

@section('title', "Pilih Lembaga | Yayasan Mamba'ul Ma'arif")

@section('content')
    <div class="min-h-screen w-full flex items-center justify-center p-4 py-8">
        <div class="w-full md:max-w-5xl">
            <div class="bg-white rounded-2xl md:rounded-3xl shadow-xl w-full md:max-w-5xl grid grid-cols-1 md:grid-cols-2 overflow-hidden">
                <!-- Left Panel -->
                <div class="relative p-6 md:p-10 flex flex-col justify-center text-white overflow-hidden bg-[#31694E] text-center order-1 md:order-1">
                    <div class="blob"></div>

                    <img src="{{ asset('assets/logo_yayasan.png') }}" class="w-24 sm:w-28 md:w-40 lg:w-44 mx-auto mb-4 md:mb-6 relative z-10 opacity-95"/>

                    <h1 class="text-3xl md:text-5xl font-bold leading-tight relative z-10 drop-shadow-lg">
                        Selamat Datang!
                    </h1>

                    @if ($jenjang === 'SD')
                        <p class="relative z-10 mt-3 md:mt-4 text-white/80 text-base md:text-lg">
                            Silakan isi informasi yang kamu dapatkan.
                        </p>
                    @else
                        <p class="relative z-10 mt-3 md:mt-4 text-white/80 text-base md:text-lg">
                            Silakan pilih lembaga untuk melanjutkan proses pendaftaran.
                        </p>
                    @endif
                </div>

                <!-- Right Panel -->
                <div class="p-6 md:p-10 order-1 md:order-2 flex flex-col justify-center">
                    @if ($jenjang !== 'SD')
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Pilih Lembaga</h2>
                        <p class="text-gray-500 mb-6 md:mb-8 text-sm md:text-base">
                            Silakan pilih lembaga yang ingin Anda tuju.
                        </p>
                    @endif

                    <!-- Alert Error Messages -->
                    @if ($errors->has('pilihan_1'))
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 md:p-6 rounded-lg" id="alertPilihan1">
                            <div class="flex items-start gap-2 md:gap-3">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs md:text-sm font-medium text-red-800 break-words">
                                        {{ $errors->first('pilihan_1') }}
                                    </p>
                                </div>
                                <button type="button" class="text-red-500 hover:text-red-700 flex-shrink-0 mt-1" onclick="document.getElementById('alertPilihan1').classList.add('hidden')">
                                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    @if ($errors->has('pilihan_2'))
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 md:p-6 rounded-lg" id="alertPilihan2">
                            <div class="flex items-start gap-2 md:gap-3">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs md:text-sm font-medium text-red-800 break-words">
                                        {{ $errors->first('pilihan_2') }}
                                    </p>
                                </div>
                                <button type="button" class="text-red-500 hover:text-red-700 flex-shrink-0 mt-1" onclick="document.getElementById('alertPilihan2').classList.add('hidden')">
                                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    @if ($errors->has('sumber_informasi'))
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 md:p-6 rounded-lg" id="alertSumber">
                            <div class="flex items-start gap-2 md:gap-3">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs md:text-sm font-medium text-red-800 break-words">
                                        {{ $errors->first('sumber_informasi') }}
                                    </p>
                                </div>
                                <button type="button" class="text-red-500 hover:text-red-700 flex-shrink-0 mt-1" onclick="document.getElementById('alertSumber').classList.add('hidden')">
                                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('pilih.lembaga') }}" method="POST" id="formLembaga">
                        @csrf
                        <input type="hidden" name="jenjang" value="{{ $jenjang }}">

                        <!-- Pilihan Lembaga untuk SMP & SMA dengan Dropdown -->
                        @if ($jenjang !== 'SD')
                            <!-- Pilihan Prioritas 1 -->
                            <div class="mb-6">
                                @include('components.form-select', [
                                    'name' => 'pilihan_1',
                                    'label' => 'Pilihan Prioritas 1',
                                    'required' => true,
                                    'placeholder' => 'Pilih Lembaga Prioritas 1',
                                    'options' => array_combine($lembaga, $lembaga),
                                    'selected' => old('pilihan_1'),
                                ])
                            </div>

                            <!-- Pilihan Prioritas 2 -->
                            <div class="mb-6">
                                @include('components.form-select', [
                                    'name' => 'pilihan_2',
                                    'label' => 'Pilihan Prioritas 2',
                                    'required' => true,
                                    'placeholder' => 'Pilih Lembaga Prioritas 2',
                                    'options' => array_combine($lembaga, $lembaga),
                                    'selected' => old('pilihan_2'),
                                ])
                            </div>

                            <!-- Jalur (hanya untuk SMA jika memilih MAN) -->
                            @if ($jenjang === 'SMA')
                                <div class="mb-6" id="jalurContainer" style="display: none;">
                                    @include('components.form-select', [
                                        'name' => 'jalur',
                                        'label' => 'Pilih Jalur',
                                        'required' => false,
                                        'placeholder' => 'Pilih Jalur Pendaftaran',
                                        'options' => [
                                            'regular' => 'Jalur Regular',
                                            'prestasi' => 'Jalur Prestasi'
                                        ],
                                        'selected' => old('jalur'),
                                    ])
                                </div>
                            @endif
                        @else
                            <!-- SD: Display lembaga name langsung -->
                            <div class="mb-6">
                                <p class="font-semibold mb-3 text-gray-700 text-sm md:text-base">
                                    Lembaga Pendidikan <span class="text-red-500">*</span>
                                </p>
                                
                                <div class="bg-gradient-to-r from-[#31694E]/10 to-[#4a9b6f]/10 border-2 border-[#31694E] rounded-xl md:rounded-2xl p-4 md:p-6">
                                    <div class="flex items-center gap-3">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs md:text-sm text-gray-600 font-medium">Sekolah Dasar</p>
                                            <p class="text-base md:text-lg font-bold text-[#31694E] break-words">{{ $lembaga[0] }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <input type="hidden" name="pilihan_1" value="{{ $lembaga[0] }}">
                            </div>
                        @endif

                        <!-- Sumber Informasi -->
                        <div class="mb-6 relative">
                            <div class="mb-6">
                                @include('components.form-select', [
                                    'name' => 'sumber_informasi',
                                    'label' => 'Mendapatkan informasi dari mana?',
                                    'required' => true,
                                    'placeholder' => 'Pilih Sumber Informasi',
                                    'options' => [
                                        'Keluarga/Tetangga' => 'Keluarga / Tetangga',
                                        'Alumni' => 'Alumni',
                                        'Media Sosial' => 'Media Sosial',
                                        'Lainnya' => 'Lainnya'
                                    ],
                                    'selected' => old('sumber_informasi'),
                                    'id' => 'sumberSelect'
                                ])
                            </div>

                            <input type="text" name="informasi_lainnya" id="lainnyaInput"
                                class="mt-2 w-full p-3 md:p-4 border border-gray-300 rounded-lg md:rounded-xl focus:ring-2 focus:ring-[#31694E] focus:border-[#31694E] hidden text-sm md:text-base"
                                placeholder="Tuliskan sumber informasi Anda"
                                value="{{ old('informasi_lainnya') }}">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full mt-4 md:mt-6 bg-[#31694E] hover:bg-[#2a5840] text-white font-semibold py-3 md:py-4 rounded-lg md:rounded-xl shadow-lg hover:shadow-xl transition text-sm md:text-base">
                            Selanjutnya
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const jenjang = "{{ $jenjang }}";
            const form = document.getElementById('formLembaga');
            const sumberSelect = document.getElementById('sumberSelect');
            const lainnyaInput = document.getElementById('lainnyaInput');
            const pilihan1Select = document.querySelector('select[name="pilihan_1"]');
            const pilihan2Select = document.querySelector('select[name="pilihan_2"]');

            // Toggle input "Lainnya" untuk sumber informasi
            function toggleLainnyaInput() {
                const select = document.querySelector('select[name="sumber_informasi"]');
                if (select.value === "Lainnya") {
                    document.getElementById('lainnyaInput').classList.remove('hidden');
                } else {
                    document.getElementById('lainnyaInput').classList.add('hidden');
                    document.getElementById('lainnyaInput').value = "";
                }
            }

            if (sumberSelect) {
                sumberSelect.addEventListener('change', toggleLainnyaInput);
                // Initialize on page load
                toggleLainnyaInput();
            }

            // Logika khusus untuk SMA - tampilkan jalur jika memilih MAN
            @if ($jenjang === 'SMA')
                const jalurContainer = document.getElementById('jalurContainer');
                const jalurSelect = document.querySelector('select[name="jalur"]');

                function toggleJalur() {
                    const pilihan1 = pilihan1Select.value;
                    const pilihan2 = pilihan2Select.value;
                    const manOption = "MAN 4 Jombang";

                    // Tampilkan jalur jika salah satu pilihan adalah MAN
                    if (pilihan1 === manOption || pilihan2 === manOption) {
                        jalurContainer.style.display = 'block';
                        if (jalurSelect) {
                            jalurSelect.setAttribute('required', 'required');
                        }
                    } else {
                        jalurContainer.style.display = 'none';
                        if (jalurSelect) {
                            jalurSelect.removeAttribute('required');
                            jalurSelect.value = '';
                        }
                    }
                }

                if (pilihan1Select) {
                    pilihan1Select.addEventListener('change', toggleJalur);
                }
                if (pilihan2Select) {
                    pilihan2Select.addEventListener('change', toggleJalur);
                }

                // Initialize on page load
                toggleJalur();
            @endif

            // Validasi saat submit
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const errorMessages = [];

                // Validasi untuk non-SD
                if (jenjang !== 'SD') {
                    const pilihan1 = pilihan1Select.value;
                    const pilihan2 = pilihan2Select.value;

                    if (!pilihan1) {
                        isValid = false;
                        showError('alertPilihan1', 'Silakan pilih lembaga prioritas 1!');
                    }

                    if (!pilihan2) {
                        isValid = false;
                        showError('alertPilihan2', 'Silakan pilih lembaga prioritas 2!');
                    }

                    // Validasi bahwa pilihan 1 dan 2 harus berbeda
                    if (pilihan1 && pilihan2 && pilihan1 === pilihan2) {
                        isValid = false;
                        showError('alertPilihan2', 'Pilihan prioritas 1 dan 2 harus berbeda!');
                    }

                    // Validasi jalur untuk SMA jika memilih MAN
                    @if ($jenjang === 'SMA')
                        const manOption = "MAN 4 Jombang";
                        if ((pilihan1 === manOption || pilihan2 === manOption) && !jalurSelect.value) {
                            isValid = false;
                            showError('alertJalur', 'Silakan pilih jalur pendaftaran!');
                        }
                    @endif
                }

                // Validasi sumber informasi
                const sumberInformasi = document.querySelector('select[name="sumber_informasi"]').value;
                if (!sumberInformasi) {
                    isValid = false;
                    showError('alertSumber', 'Silakan pilih sumber informasi!');
                }

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }

                return true;
            });

            // Fungsi untuk menampilkan error
            function showError(elementId, message) {
                let alertBox = document.getElementById(elementId);
                if (!alertBox) {
                    const form = document.getElementById('formLembaga');
                    const alertHTML = `
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 md:p-6 rounded-lg" id="${elementId}">
                            <div class="flex items-start gap-2 md:gap-3">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs md:text-sm font-medium text-red-800 break-words">${message}</p>
                                </div>
                                <button type="button" class="text-red-500 hover:text-red-700 flex-shrink-0 mt-1" onclick="document.getElementById('${elementId}').classList.add('hidden')">
                                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    `;
                    form.insertAdjacentHTML('beforebegin', alertHTML);
                } else {
                    alertBox.classList.remove('hidden');
                }
            }
        });
    </script>
@endpush

@push('styles')
    <style>
        .blob {
            position: absolute;
            width: 280px;
            height: 280px;
            background: rgba(255, 255, 255, 0.18);
            filter: blur(60px);
            border-radius: 50%;
            top: -60px;
            right: -40px;
        }

        @media (min-width: 768px) {
            .blob {
                width: 380px;
                height: 380px;
            }
        }

        @media (max-width: 640px) {
            .blob {
                width: 200px;
                height: 200px;
                top: -30px;
                right: -20px;
            }
        }
    </style>
@endpush