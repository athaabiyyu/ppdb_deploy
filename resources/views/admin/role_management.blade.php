@extends('layouts.app_admin')

@section('title', 'Manajemen Role Admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 sm:py-12">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-[#31694E]">Manajemen Role Admin</h1>
            <p class="text-slate-600 mt-2">Kelola role untuk setiap admin</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-6 py-4 rounded-xl mb-8">
                <div class="font-bold mb-2">Terjadi Kesalahan:</div>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-50 border border-green-300 text-green-700 px-6 py-4 rounded-xl mb-8">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-lg p-6 sm:p-8 mb-8">
            <h3 class="text-xl font-bold text-[#31694E] mb-6">Daftar Admin</h3>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-[#31694E] text-white">
                            <th class="px-6 py-4 text-left font-semibold">No</th>
                            <th class="px-6 py-4 text-left font-semibold">Username</th>
                            <th class="px-6 py-4 text-left font-semibold">Role</th>
                            <th class="px-6 py-4 text-left font-semibold">Dibuat</th>
                            <th class="px-6 py-4 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($admins as $admin)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-700">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $admin->username }}</td>
                                <td class="px-6 py-4">
                                    @if($admin->isSuperAdmin())
                                        <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-purple-100 text-purple-700 border border-purple-300">👑 Super Admin</span>
                                    @else
                                        <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-300">🏫 Admin Sekolah</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-600 text-sm">{{ $admin->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    @if(session('admin_id') !== $admin->id)
                                        <form action="{{ route('admin.updateRole', $admin->id) }}" method="POST" class="inline-flex items-center gap-2">
                                            @csrf
                                            <select name="role" class="px-3 py-2 rounded-lg border border-slate-300 text-sm">
                                                <option value="super_admin" {{ $admin->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                                <option value="admin_sekolah" {{ $admin->role === 'admin_sekolah' ? 'selected' : '' }}>Admin Sekolah</option>
                                            </select>
                                            <button type="submit" class="px-4 py-2 bg-[#31694E] text-white rounded-lg font-medium text-sm">Update</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-500 italic">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center px-6 py-8 text-slate-500">Tidak ada admin</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-purple-50 rounded-xl p-6 border border-purple-200">
                <h4 class="text-lg font-bold text-purple-800 mb-3">👑 Super Admin</h4>
                <ul class="text-sm text-purple-700 space-y-2">
                    <li>✓ Akses semua fitur</li>
                    <li>✓ Kelola data siswa</li>
                    <li>✓ Pengaturan halaman</li>
                    <li>✓ Kelola pengumuman</li>
                    <li>✓ Manajemen role</li>
                </ul>
            </div>

            <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                <h4 class="text-lg font-bold text-blue-800 mb-3">🏫 Admin Sekolah</h4>
                <ul class="text-sm text-blue-700 space-y-2">
                    <li>✓ Lihat dashboard</li>
                    <li>✓ Lihat data siswa</li>
                    <li>✓ Lihat detail siswa</li>
                    <li>✓ Cetak bukti</li>
                    <li>✓ Export CSV</li>
                </ul>
            </div>
        </div>

    </div>
</div>
@endsection