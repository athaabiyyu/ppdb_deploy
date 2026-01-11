<div class="bg-white shadow-lg rounded-xl p-4 sm:p-8 mb-12 sm:mb-16 border-t-4 border-[#31694E] overflow-hidden">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 sm:mb-8 pb-4 sm:pb-6 border-b-2 border-slate-200 gap-4">
        <div>
            <h3 class="text-lg sm:text-2xl font-bold text-[#31694E]">{{ $lembaga }}</h3>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Total: <span class="font-semibold text-[#31694E]">{{ $students->count() }}</span> siswa</p>
        </div>
        <a href="{{ route('admin.export_csv', $lembaga) }}"
            class="w-full sm:w-auto text-center bg-orange-100 hover:bg-orange-200 text-orange-700 px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-200 hover:scale-105 text-sm sm:text-base">
            Export Data Siswa
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg mb-4 sm:mb-6">
        <table class="w-full text-xs sm:text-sm">
            <thead>
                <tr class="bg-gradient-to-r from-[#31694E] to-[#4a9b6f] text-white">
                    <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">ID</th>
                    <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Reg. Number</th>
                    <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Nama Siswa</th>
                    <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Jenis Kelamin</th>
                    <th class="hidden md:table-cell px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">NISN</th>
                    <th class="hidden lg:table-cell px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Asal Sekolah</th>
                    <th class="hidden md:table-cell px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Tanggal Lahir</th>
                    <th class="px-2 sm:px-6 py-3 sm:py-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 lembaga-table-{{ str_replace(' ', '-', $lembaga) }}">
                @foreach ($students as $s)
                    @php
                        $selected = is_array($s->selected_schools) ? implode(', ', $s->selected_schools) : $s->selected_schools;
                        $p = $s->parentInfo;
                        $w = $s->guardian;
                        
                        $studentData = [
                            'registration_number' => $s->registration_number,
                            'jenjang' => $s->jenjang,
                            'selected_schools' => $selected,
                            'nama' => $s->nama,
                            'jenis_kelamin' => $s->jenis_kelamin,
                            'agama' => $s->agama,
                            'nisn' => $s->nisn,
                            'hobi' => $s->hobi,
                            'cita_cita' => $s->cita_cita,
                            'no_kk' => $s->no_kk,
                            'nik' => $s->nik,
                            'tempat_lahir' => $s->tempat_lahir,
                            'tanggal_lahir' => $s->tanggal_lahir?->format('d-m-Y') ?? '-',
                            'anak_ke' => $s->anak_ke,
                            'jumlah_saudara' => $s->jumlah_saudara,
                            'tinggal_dengan' => $s->tinggal_dengan,
                            'rencana_tinggal' => $s->rencana_tinggal,
                            'jarak_tempat_tinggal' => $s->jarak_tempat_tinggal,
                            'sekolah_asal' => $s->sekolah_asal,
                            'alamat_sekolah_asal' => $s->alamat_sekolah_asal,
                            'npsn_nsm' => $s->npsn_nsm,
                            'nama_ayah' => $p?->nama_ayah ?? '-',
                            'nik_ayah' => $p?->nik_ayah ?? '-',
                            'tempat_lahir_ayah' => $p?->tempat_lahir_ayah ?? '-',
                            'tanggal_lahir_ayah' => $p?->tanggal_lahir_ayah?->format('d-m-Y') ?? '-',
                            'pendidikan_ayah' => $p?->pendidikan_ayah ?? '-',
                            'pekerjaan_ayah' => $p?->pekerjaan_ayah ?? '-',
                            'penghasilan_ayah' => $p?->penghasilan_ayah ?? '-',
                            'status_ayah' => $p?->status_ayah ?? '-',
                            'hp_ayah' => $p?->hp_ayah ?? '-',
                            'nama_ibu' => $p?->nama_ibu ?? '-',
                            'nik_ibu' => $p?->nik_ibu ?? '-',
                            'tempat_lahir_ibu' => $p?->tempat_lahir_ibu ?? '-',
                            'tanggal_lahir_ibu' => $p?->tanggal_lahir_ibu?->format('d-m-Y') ?? '-',
                            'pendidikan_ibu' => $p?->pendidikan_ibu ?? '-',
                            'pekerjaan_ibu' => $p?->pekerjaan_ibu ?? '-',
                            'penghasilan_ibu' => $p?->penghasilan_ibu ?? '-',
                            'status_ibu' => $p?->status_ibu ?? '-',
                            'hp_ibu' => $p?->hp_ibu ?? '-',
                            'alamat_kk' => $p?->alamat_kk ?? '-',
                            'alamat' => $p?->alamat ?? '-',
                            'desa' => $p?->desa ?? '-',
                            'kecamatan' => $p?->kecamatan ?? '-',
                            'kabupaten' => $p?->kabupaten ?? '-',
                            'provinsi' => $p?->provinsi ?? '-',
                            'kode_pos' => $p?->kode_pos ?? '-',
                            'nama_wali' => $w?->nama_wali ?? '-',
                            'nik_wali' => $w?->nik_wali ?? '-',
                            'tempat_lahir_wali' => $w?->tempat_lahir_wali ?? '-',
                            'tanggal_lahir_wali' => $w?->tanggal_lahir_wali?->format('d-m-Y') ?? '-',
                            'pendidikan_wali' => $w?->pendidikan_wali ?? '-',
                            'pekerjaan_wali' => $w?->pekerjaan_wali ?? '-',
                            'penghasilan_wali' => $w?->penghasilan_wali ?? '-',
                            'hp_wali' => $w?->hp_wali ?? '-',
                            'alamat_wali' => $w?->alamat ?? '-',
                            'desa_wali' => $w?->desa ?? '-',
                            'kecamatan_wali' => $w?->kecamatan ?? '-',
                            'kabupaten_wali' => $w?->kabupaten ?? '-',
                            'provinsi_wali' => $w?->provinsi ?? '-',
                            'kode_pos_wali' => $w?->kode_pos ?? '-',
                        ];
                    @endphp
                    <tr class="hover:bg-gradient-to-r hover:from-[#31694E]/5 hover:to-[#4a9b6f]/5 transition-colors duration-150 border-b border-slate-200">
                        <td class="px-2 sm:px-6 py-3 sm:py-4 font-medium text-slate-700">
                            <span class="inline-flex items-center justify-center w-6 sm:w-8 h-6 sm:h-8 rounded-full bg-[#31694E]/10 text-[#31694E] font-bold text-xs">
                                {{ $s->id }}
                            </span>
                        </td>
                        <td class="px-2 sm:px-6 py-3 sm:py-4 text-slate-600 font-mono truncate">{{ $s->registration_number }}</td>
                        <td class="px-2 sm:px-6 py-3 sm:py-4 font-semibold text-slate-800 capitalize">{{ $s->nama }}</td>
                        <td class="px-2 sm:px-6 py-3 sm:py-4">
                            <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-xs font-medium {{ $s->jenis_kelamin === 'Laki-laki' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                                {{ $s->jenis_kelamin === 'Laki-laki' ? 'L' : 'P' }}
                            </span>
                        </td>
                        <td class="hidden md:table-cell px-2 sm:px-6 py-3 sm:py-4 text-slate-600 font-mono truncate">{{ $s->nisn }}</td>
                        <td class="hidden lg:table-cell px-2 sm:px-6 py-3 sm:py-4 text-slate-600 truncate">{{ ucfirst(strtolower($s->sekolah_asal))}}</td>
                        <td class="hidden md:table-cell px-2 sm:px-6 py-3 sm:py-4 text-slate-600">
                            {{ \Carbon\Carbon::parse($s->tanggal_lahir)->format('d M Y') }}
                        </td>
                        <td class="px-2 sm:px-6 py-3 sm:py-4">
                            <button type="button" 
                                class="btn-detail bg-[#31694E] hover:bg-[#1f4533] text-white px-3 sm:px-4 py-2 rounded-lg font-medium transition-all duration-200 hover:shadow-lg text-xs sm:text-sm"
                                data-student="{{ json_encode($studentData) }}"
                                data-student-id="{{ $s->id }}"
                                data-lembaga="{{ $lembaga }}">
                                Detail
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($students->count() > 5)
        @php $lembagaKey = str_replace(' ', '-', $lembaga); @endphp
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-3 sm:px-4 py-4 bg-slate-50 rounded-lg border border-slate-200">
            <div class="text-xs sm:text-sm text-slate-600 text-center sm:text-left">
                Menampilkan <span class="font-semibold pagination-current-{{ $lembagaKey }}">1-5</span> dari <span class="font-semibold">{{ $students->count() }}</span> siswa
            </div>

            <div class="flex flex-wrap items-center justify-center sm:justify-end gap-1 sm:gap-2">
                <button type="button" 
                    class="pagination-prev-btn px-2 sm:px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-200 transition-all disabled:opacity-50 disabled:cursor-not-allowed text-xs sm:text-sm font-medium whitespace-nowrap"
                    data-lembaga="{{ $lembagaKey }}"
                    data-total="{{ $students->count() }}">
                    ← Sebelumnya
                </button>

                <div class="flex items-center gap-1 overflow-x-auto max-w-xs">
                    @for ($i = 0; $i < ceil($students->count() / 5); $i++)
                        <button type="button"
                            class="pagination-page-btn w-8 sm:w-10 h-8 sm:h-10 rounded-lg border transition-all text-xs sm:text-sm font-medium flex-shrink-0 {{ $i === 0 ? 'bg-[#31694E] text-white border-[#31694E]' : 'border-slate-300 hover:bg-slate-100' }}"
                            data-lembaga="{{ $lembagaKey }}"
                            data-page="{{ $i + 1 }}">
                            {{ $i + 1 }}
                        </button>
                    @endfor
                </div>

                <button type="button"
                    class="pagination-next-btn px-2 sm:px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-200 transition-all disabled:opacity-50 disabled:cursor-not-allowed text-xs sm:text-sm font-medium whitespace-nowrap"
                    data-lembaga="{{ $lembagaKey }}"
                    data-total="{{ $students->count() }}">
                    Selanjutnya →
                </button>
            </div>
        </div>
    @endif
</div>