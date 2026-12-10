@extends('layouts.app_user')
@section('title', 'Cetak Bukti Pendaftaran')
@section('content')
<div class="min-h-screen flex items-start justify-center px-3 sm:px-4 py-8 sm:py-12">
    <div
        class="w-full max-w-lg
               bg-[#31694E]/10 border border-[#31694E]/30
               rounded-2xl shadow-xl
               p-4 sm:p-6">
        <!-- Judul -->
        <h1 class="text-2xl sm:text-3xl font-extrabold text-center text-[#31694E]">
            Bukti Pendaftaran
        </h1>
        <p class="text-center mt-1 mb-6 font-semibold text-[#31694E] text-sm sm:text-base">
            PPDB Online
        </p>
        <!-- Foto Siswa -->
        <div class="flex justify-center mb-6">
            <div class="p-1 rounded-xl shadow-inner bg-white">
                <img src="{{ asset($student->foto) }}"
                     alt="Foto Siswa"
                     class="w-28 h-36 sm:w-32 sm:h-40
                            object-cover rounded-lg border-2">
            </div>
        </div>
        <!-- Informasi Siswa -->
        <div class="space-y-3">
            <!-- Item -->
            <div class="bg-white rounded-lg shadow-sm p-3">
                <p class="text-xs text-gray-500">No Registrasi</p>
                <p class="font-semibold text-sm sm:text-base break-all">
                    {{ $student->registration_number }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-3">
                <p class="text-xs text-gray-500">Nama</p>
                <p class="font-semibold text-sm sm:text-base">
                    {{ $student->nama }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-3">
                <p class="text-xs text-gray-500">Jenjang</p>
                <p class="font-semibold text-sm sm:text-base">
                    {{ $student->jenjang }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-3">
                                <p class="text-xs text-gray-500">{{ !empty($student->choice?->pilihan_2) ? 'Pilihan Prioritas 1' : 'Pilihan Lembaga' }}</p>
                <p class="font-semibold text-sm sm:text-base break-words">
                    {{ $student->choice?->pilihan_1 ?? '-' }}
                </p>
            </div>
                        @if (!empty($student->choice?->pilihan_2))
                <div class="bg-white rounded-lg shadow-sm p-3">
                    <p class="text-xs text-gray-500">Pilihan Prioritas 2</p>
                    <p class="font-semibold text-sm sm:text-base break-words">
                        {{ $student->choice->pilihan_2 }}
                    </p>
                </div>
            @endif
            <!-- Tampilkan Jalur jika ada (untuk MAN) -->
            @if (($student->choice?->pilihan_1 ?? '') === 'MAN 4 Jombang' || ($student->choice?->pilihan_2 ?? '') === 'MAN 4 Jombang')
                @if ($student->choice?->jalur)
                    <div class="bg-white rounded-lg shadow-sm p-3 border-l-4 border-[#31694E]">
                        <p class="text-xs text-gray-500">Jalur Pendaftaran</p>
                        <p class="font-semibold text-sm sm:text-base capitalize">
                            @if ($student->choice->jalur === 'regular')
                                Jalur Regular
                            @elseif ($student->choice->jalur === 'prestasi')
                                Jalur Prestasi
                            @else
                                {{ $student->choice->jalur }}
                            @endif
                        </p>
                    </div>
                @endif
            @endif
        </div>
        <!-- Tombol -->
        <div
            class="mt-8 flex flex-col sm:flex-row gap-3 sm:gap-4 sm:justify-between">
            <a href="{{ route('biodata', $student->id) }}"
               class="w-full sm:w-auto text-center
                      px-6 py-3
                      bg-red-600 text-white font-semibold
                      rounded-lg shadow
                      hover:bg-red-500 transition">
                Kembali
            </a>
            <a href="{{ route('students.download', $student->id) }}"
               class="w-full sm:w-auto text-center
                      px-6 py-3
                      bg-green-700 text-white font-semibold
                      rounded-lg shadow
                      hover:bg-green-600 transition">
                Unduh PDF
            </a>
        </div>
        <!-- Footer -->
        <p class="text-center text-[#31694E] text-xs sm:text-sm mt-10">
            © Sistem PPDB Online – Simpan bukti ini untuk keperluan administrasi
        </p>
    </div>
</div>
@endsection