@extends('layouts.app_admin')

@section('title', 'Tambah Pendaftaran | Admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12">

        @include('components.header-admin', [
            'title' => 'Tambah Pendaftaran Baru',
            'description' => 'Pilih jenjang pendidikan untuk memulai pendaftaran siswa baru'
        ])

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 md:gap-10 mt-6 sm:mt-8">
            @include('components.admin-education-card', [
                'jenjang' => 'SD',
                'title' => 'Sekolah Dasar',
                'requirement' => 'Usia 6-7 tahun',
            ])
            @include('components.admin-education-card', [
                'jenjang' => 'SMP',
                'title' => 'Sekolah Menengah Pertama',
                'requirement' => 'Lulusan SD/MI',
            ])
            @include('components.admin-education-card', [
                'jenjang' => 'SMA',
                'title' => 'Sekolah Menengah Atas',
                'requirement' => 'Lulusan SMP/MTS',
            ])
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('admin.data_siswa') }}" class="text-slate-500 hover:text-slate-700 text-sm">
                &larr; Batal, kembali ke Data Pendaftaran
            </a>
        </div>
    </div>
</div>
@endsection