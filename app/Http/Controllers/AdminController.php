<?php

namespace App\Http\Controllers;

use App\Models\Choice;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\Unit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AdminController extends Controller
{
    public function dashboard()
    {
        $counts = [
            'SD' => Student::where('jenjang', 'SD')->count(),
            'SMP' => Student::where('jenjang', 'SMP')->count(),
            'SMA' => Student::where('jenjang', 'SMA')->count(),
        ];

        $lembagaCounts = [];

        $students = Student::whereNotNull('selected_schools')->get();

        foreach ($students as $student) {
            if (is_array($student->selected_schools)) {
                foreach ($student->selected_schools as $lembaga) {
                    if (!empty($lembaga)) {
                        if (!isset($lembagaCounts[$lembaga])) {
                            $lembagaCounts[$lembaga] = 0;
                        }
                        $lembagaCounts[$lembaga]++;
                    }
                }
            }
        }

        $choices = Student::with('choice')->whereHas('choice')->get();

        foreach ($choices as $student) {
            if ($student->choice) {
                if (!empty($student->choice->pilihan_1)) {
                    $lembaga = $student->choice->pilihan_1;
                    if (!isset($lembagaCounts[$lembaga])) {
                        $lembagaCounts[$lembaga] = 0;
                    }
                    $lembagaCounts[$lembaga]++;
                }

                if (!empty($student->choice->pilihan_2)) {
                    $lembaga = $student->choice->pilihan_2;
                    if (!isset($lembagaCounts[$lembaga])) {
                        $lembagaCounts[$lembaga] = 0;
                    }
                    $lembagaCounts[$lembaga]++;
                }
            }
        }

        // ===== SORTING BERDASARKAN JENJANG =====
        $lembagaCounts = $this->sortLembagaByJenjang($lembagaCounts);

        // ===== STATISTIK PILIHAN PRIORITAS 1 =====
        $pilihan1Counts = [];
        $choices1 = Student::with('choice')
            ->whereHas('choice', function ($q) {
                $q->whereNotNull('pilihan_1');
            })
            ->get();

        foreach ($choices1 as $student) {
            if ($student->choice && !empty($student->choice->pilihan_1)) {
                $lembaga = $student->choice->pilihan_1;
                if (!isset($pilihan1Counts[$lembaga])) {
                    $pilihan1Counts[$lembaga] = 0;
                }
                $pilihan1Counts[$lembaga]++;
            }
        }

        $pilihan1Counts = $this->sortLembagaByJenjang($pilihan1Counts);

        // ===== STATISTIK PILIHAN PRIORITAS 2 =====
        $pilihan2Counts = [];
        $choices2 = Student::with('choice')
            ->whereHas('choice', function ($q) {
                $q->whereNotNull('pilihan_2');
            })
            ->get();

        foreach ($choices2 as $student) {
            if ($student->choice && !empty($student->choice->pilihan_2)) {
                $lembaga = $student->choice->pilihan_2;
                if (!isset($pilihan2Counts[$lembaga])) {
                    $pilihan2Counts[$lembaga] = 0;
                }
                $pilihan2Counts[$lembaga]++;
            }
        }

        $pilihan2Counts = $this->sortLembagaByJenjang($pilihan2Counts);

        return view('admin.dashboard', compact('counts', 'lembagaCounts', 'pilihan1Counts', 'pilihan2Counts'));
    }

    /**
     * Urutkan lembaga berdasarkan jenjang (SD -> SMP -> SMA)
     */
    private function sortLembagaByJenjang($lembagaCounts)
    {
        $sorted = [];
        $jenjangOrder = ['SD', 'SMP', 'SMA'];

        foreach ($jenjangOrder as $jenjang) {
            foreach ($lembagaCounts as $lembaga => $count) {
                // Cek apakah lembaga mengandung jenjang tersebut
                if ($this->isJenjang($lembaga, $jenjang)) {
                    $sorted[$lembaga] = $count;
                }
            }
        }

        return $sorted;
    }

    /**
     * Cek apakah lembaga termasuk jenjang tertentu
     */
    private function isJenjang($lembaga, $jenjang)
    {
        $jenjang = strtoupper($jenjang);
        $lembaga = strtoupper($lembaga);

        if ($jenjang === 'SD') {
            // SD / MI -> Cek "MI " (dengan spasi) atau dimulai/diakhiri "MI"
            // Ini sama seperti di ChartHelper
            return preg_match('/\b(SD|MI)\s|\b(SD|MI)$/i', $lembaga);
        } elseif ($jenjang === 'SMP') {
            // SMP / MTS / MTSN -> Hijau
            return preg_match('/\b(SMP|MTS|MTSN)\b/i', $lembaga);
        } elseif ($jenjang === 'SMA') {
            // SMA / MA / SMK / MAN -> Ungu
            // Tapi pastikan bukan MADRASAH
            if (preg_match('/\b(SMA|SMK|MAN)\b/i', $lembaga)) {
                return true;
            }
            // MA hanya jika bukan part dari MADRASAH
            if (
                preg_match('/\bMA\b/i', $lembaga) &&
                strpos($lembaga, 'MADRASAH') === false &&
                strpos($lembaga, 'MADDRASAH') === false
            ) {
                return true;
            }
            return false;
        }

        return false;
    }

    public function dataSiswa(Request $request)
    {
        $startTime = microtime(true);
        $perPage = 5;
        $q = trim((string) $request->query('q', ''));

        // Daftar lembaga unik dari tabel choices (pilihan_1 dan pilihan_2)
        $names = \App\Models\Choice::whereNotNull('pilihan_1')->distinct()->pluck('pilihan_1')
            ->merge(\App\Models\Choice::whereNotNull('pilihan_2')->distinct()->pluck('pilihan_2'))
            ->filter()
            ->unique();

        // Urutkan SD -> SMP -> SMA memakai fungsi yang sudah ada
        $orderedLembaga = array_keys($this->sortLembagaByJenjang($names->flip()->all()));

        $lembagaList = [];

        foreach ($orderedLembaga as $lembaga) {
            $query = Student::query()
                ->whereHas('choice', function ($c) use ($lembaga) {
                    $c->where('pilihan_1', $lembaga)->orWhere('pilihan_2', $lembaga);
                });

            if ($q !== '') {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                        ->orWhere('registration_number', 'like', "%{$q}%")
                        ->orWhere('nisn', 'like', "%{$q}%")
                        ->orWhere('sekolah_asal', 'like', "%{$q}%")
                        ->orWhere('id', $q);
                });
            }

            $pageName = 'p_' . substr(md5($lembaga), 0, 8);

            $paginator = $query->orderBy('id')
                ->paginate(
                    $perPage,
                    ['id', 'registration_number', 'nama', 'nisn', 'sekolah_asal', 'jenjang'],
                    $pageName
                )
                ->withQueryString()
                ->fragment('lembaga-' . substr(md5($lembaga), 0, 8));

            if ($paginator->total() > 0) {
                $lembagaList[$lembaga] = $paginator;
            }
        }

        Log::info('=== DIAGNOSTIC dataSiswa ===', [
            'total_waktu_controller' => round((microtime(true) - $startTime) * 1000, 2) . ' ms',
            'jumlah_lembaga' => count($lembagaList),
        ]);

        return view('admin.data-siswa.data-siswa', compact('lembagaList', 'q'));
    }

    // New method untuk mendapatkan detail student via AJAX
    public function getStudentDetail($id)
    {
        try {
            $student = Student::with(['parentInfo', 'guardian', 'choice', 'documents'])->findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Student not found'], 404);
        }

        $selected = is_array($student->selected_schools) ? implode(', ', $student->selected_schools) : $student->selected_schools;

        $p = $student->parentInfo;
        $w = $student->guardian;
        $doc = $student->documents;

        Log::info('Student Detail', [
            'student_id' => $student->id,
            'has_documents' => $doc ? 'Yes' : 'No',
            'documents' => $doc ? $doc->toArray() : 'null'
        ]);

        // Format dokumen untuk display
        $documents = [];
        if ($doc) {
            $docFields = [
                'kk' => 'Kartu Keluarga',
                'akte' => 'Akta Kelahiran',
                'ktp_ayah' => 'KTP Ayah',
                'ktp_ibu' => 'KTP Ibu',
                'surat_aktif' => 'Surat Aktif Sekolah',
                'prestasi' => 'Sertifikat Prestasi',
                'kip_pkh' => 'Kartu KIP/PKH',
                'foto_anak' => 'Foto Anak'
            ];

            foreach ($docFields as $field => $label) {
                if ($doc->{$field}) {
                    $documents[] = [
                        'label' => $label,
                        'path' => $doc->{$field},
                        'url' => asset($doc->{$field})
                    ];
                }
            }
        }

        Log::info('Formatted Documents', ['count' => count($documents), 'documents' => $documents]);

        return response()->json([
            'id' => $student->id,
            'registration_number' => $student->registration_number,
            'jenjang' => $student->jenjang,
            'selected_schools' => $selected,
            'selected_schools_array' => is_array($student->selected_schools) ? $student->selected_schools : [$student->selected_schools],
            'pilihan_1' => $student->choice?->pilihan_1 ?? null,
            'pilihan_2' => $student->choice?->pilihan_2 ?? null,
            'jalur' => $student->choice?->jalur ?? null,
            'nama' => $student->nama,
            'jenis_kelamin' => $student->jenis_kelamin,
            'agama' => $student->agama,
            'nisn' => $student->nisn,
            'hobi' => $student->hobi,
            'cita_cita' => $student->cita_cita,
            'no_kk' => $student->no_kk,
            'nik' => $student->nik,
            'tempat_lahir' => $student->tempat_lahir,
            'tanggal_lahir' => $student->tanggal_lahir?->format('d-m-Y') ?? '-',
            'anak_ke' => $student->anak_ke,
            'jumlah_saudara' => $student->jumlah_saudara,
            'tinggal_dengan' => $student->tinggal_dengan,
            'rencana_tinggal' => $student->rencana_tinggal,
            'jarak_tempat_tinggal' => $student->jarak_tempat_tinggal,
            'sekolah_asal' => $student->sekolah_asal,
            'alamat_sekolah_asal' => $student->alamat_sekolah_asal,
            'npsn_nsm' => $student->npsn_nsm,
            'documents' => $documents,

            // Parent Info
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

            // Guardian Info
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
        ]);
    }

    private function formatNama($text)
    {
        if (!$text) return '';
        return ucwords(strtolower($text));
    }

    private function formatNonNama($text)
    {
        if (!$text) return '';
        $text = strtolower($text);
        return ucfirst($text);
    }

    private function formatRupiah($value)
    {
        if (!$value || !is_numeric($value)) return $value;
        return number_format($value, 0, ',', '.');
    }

    public function exportCSV($lembaga)
    {
        $studentsA = Student::with(['parentInfo', 'guardian', 'choice'])
            ->whereJsonContains('selected_schools', $lembaga)
            ->get();

        $studentsB = Student::with(['parentInfo', 'guardian', 'choice'])
            ->whereHas('choice', function ($q) use ($lembaga) {
                $q->where('pilihan_1', $lembaga)
                    ->orWhere('pilihan_2', $lembaga);
            })
            ->get();

        $students = $studentsA->merge($studentsB)->unique('id')->values();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Siswa');

        $headers = [
            'ID',
            'No Registrasi',
            'Jenjang',
            'Pilihan Prioritas 1',
            'Pilihan Prioritas 2',
            'Jalur',
            'Nama',
            'Jenis Kelamin',
            'Agama',
            'NISN',
            'Hobi',
            'Cita-cita',
            'No KK',
            'NIK',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Anak Ke',
            'Jumlah Saudara',
            'Tinggal Dengan',
            'Rencana Tinggal',
            'Jarak Tempat Tinggal',
            'Sekolah Asal',
            'Alamat Sekolah Asal',
            'NPSN/NSM',
            'Nama Ayah',
            'NIK Ayah',
            'Tempat Lahir Ayah',
            'Tanggal Lahir Ayah',
            'Pendidikan Ayah',
            'Pekerjaan Ayah',
            'Penghasilan Ayah',
            'Status Ayah',
            'HP Ayah',
            'Nama Ibu',
            'NIK Ibu',
            'Tempat Lahir Ibu',
            'Tanggal Lahir Ibu',
            'Pendidikan Ibu',
            'Pekerjaan Ibu',
            'Penghasilan Ibu',
            'Status Ibu',
            'HP Ibu',
            'Alamat KK',
            'Alamat',
            'Desa',
            'Kecamatan',
            'Kabupaten',
            'Provinsi',
            'Kode Pos',
            'Nama Wali',
            'NIK Wali',
            'Tempat Lahir Wali',
            'Tanggal Lahir Wali',
            'Pendidikan Wali',
            'Pekerjaan Wali',
            'Penghasilan Wali',
            'HP Wali',
            'Alamat Wali',
            'Desa Wali',
            'Kecamatan Wali',
            'Kabupaten Wali',
            'Provinsi Wali',
            'Kode Pos Wali',
        ];

        foreach ($headers as $col => $header) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1);
            $sheet->setCellValue($columnLetter . '1', $header);
            $sheet->getStyle($columnLetter . '1')->getFont()->setBold(true);
            $sheet->getStyle($columnLetter . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFD3D3D3');
        }

        $row = 2;
        foreach ($students as $s) {
            $selected = is_array($s->selected_schools) ? implode(', ', $s->selected_schools) : $s->selected_schools;
            $p = $s->parentInfo;
            $w = $s->guardian;
            $c = $s->choice;

            // Format jalur
            $jalur = '-';
            if ($c && $c->jalur) {
                $jalur = $c->jalur === 'regular' ? 'Jalur Regular' : 'Jalur Prestasi';
            }

            $data = [
                $s->id,
                $this->formatNonNama($s->registration_number),
                $this->formatNonNama($s->jenjang),
                $c?->pilihan_1 ?? '-',
                $c?->pilihan_2 ?? '-',
                $jalur,
                $this->formatNama($s->nama),
                $this->formatNonNama($s->jenis_kelamin),
                $this->formatNonNama($s->agama),
                $s->nisn,
                $this->formatNonNama($s->hobi),
                $this->formatNonNama($s->cita_cita),
                $s->no_kk,
                $s->nik,
                $this->formatNonNama($s->tempat_lahir),
                $s->tanggal_lahir?->format('d-m-Y') ?? '',
                $s->anak_ke,
                $s->jumlah_saudara,
                $this->formatNonNama($s->tinggal_dengan),
                $this->formatNonNama($s->rencana_tinggal),
                $this->formatNonNama($s->jarak_tempat_tinggal),
                $this->formatNonNama($s->sekolah_asal),
                $this->formatNonNama($s->alamat_sekolah_asal),
                $s->npsn_nsm,
                $this->formatNama($p?->nama_ayah ?? ''),
                $p?->nik_ayah ?? '',
                $this->formatNonNama($p?->tempat_lahir_ayah ?? ''),
                $p?->tanggal_lahir_ayah?->format('d-m-Y') ?? '',
                $this->formatNonNama($p?->pendidikan_ayah ?? ''),
                $this->formatNonNama($p?->pekerjaan_ayah ?? ''),
                $this->formatRupiah($p?->penghasilan_ayah ?? ''),
                $this->formatNonNama($p?->status_ayah ?? ''),
                $p?->hp_ayah ?? '',
                $this->formatNama($p?->nama_ibu ?? ''),
                $p?->nik_ibu ?? '',
                $this->formatNonNama($p?->tempat_lahir_ibu ?? ''),
                $p?->tanggal_lahir_ibu?->format('d-m-Y') ?? '',
                $this->formatNonNama($p?->pendidikan_ibu ?? ''),
                $this->formatNonNama($p?->pekerjaan_ibu ?? ''),
                $this->formatRupiah($p?->penghasilan_ibu ?? ''),
                $this->formatNonNama($p?->status_ibu ?? ''),
                $p?->hp_ibu ?? '',
                $this->formatNonNama($p?->alamat_kk ?? ''),
                $this->formatNonNama($p?->alamat ?? ''),
                $this->formatNonNama($p?->desa ?? ''),
                $this->formatNonNama($p?->kecamatan ?? ''),
                $this->formatNonNama($p?->kabupaten ?? ''),
                $this->formatNonNama($p?->provinsi ?? ''),
                $p?->kode_pos ?? '',
                $this->formatNama($w?->nama_wali ?? ''),
                $w?->nik_wali ?? '',
                $this->formatNonNama($w?->tempat_lahir_wali ?? ''),
                $w?->tanggal_lahir_wali?->format('d-m-Y') ?? '',
                $this->formatNonNama($w?->pendidikan_wali ?? ''),
                $this->formatNonNama($w?->pekerjaan_wali ?? ''),
                $this->formatRupiah($w?->penghasilan_wali ?? ''),
                $w?->hp_wali ?? '',
                $this->formatNonNama($w?->alamat ?? ''),
                $this->formatNonNama($w?->desa ?? ''),
                $this->formatNonNama($w?->kecamatan ?? ''),
                $this->formatNonNama($w?->kabupaten ?? ''),
                $this->formatNonNama($w?->provinsi ?? ''),
                $w?->kode_pos ?? '',
            ];

            foreach ($data as $col => $value) {
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1);

                // Daftar index kolom yang harus dipaksa jadi String (Text)
                // 9: NISN, 12: No KK, 13: NIK, 23: NPSN, 25: NIK Ayah, dst.
                $stringColumns = [1, 9, 12, 13, 23, 25, 32, 34, 41, 48, 50, 56, 62];

                if (in_array($col, $stringColumns)) {
                    // Paksa menjadi string agar tidak berubah jadi scientific atau formula
                    $sheet->setCellValueExplicit(
                        $columnLetter . $row,
                        $value,
                        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                    );
                } else {
                    $sheet->setCellValue($columnLetter . $row, $value);
                }
            }

            $row++;
        }

        foreach (range(1, count($headers)) as $col) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            $sheet->getColumnDimension($columnLetter)->setAutoSize(true);
        }

        $fileName = "data_siswa_{$lembaga}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function updateUnitLink(Request $request, $id)
    {
        $request->validate([
            'google_drive_link' => 'nullable|url',
        ]);

        $unit = Unit::findOrFail($id);
        $unit->google_drive_link = $request->google_drive_link;
        $unit->save();

        return redirect()->back()->with('success', 'Link berhasil diperbarui!');
    }

    public function deleteStudentFromSchool(Request $request)
    {
        Log::info('Delete request received', [
            'student_id' => $request->student_id,
            'lembaga' => $request->lembaga
        ]);

        try {
            $request->validate([
                'student_id' => 'required|integer',
                'lembaga' => 'required|string',
            ]);

            $student = Student::find($request->student_id);

            if (!$student) {
                Log::error('Student not found', ['student_id' => $request->student_id]);
                return response()->json(['success' => false, 'error' => 'Siswa tidak ditemukan'], 404);
            }

            $lembagaToDelete = $request->lembaga;

            Log::info('Processing delete', [
                'student_id' => $student->id,
                'selected_schools_before' => $student->selected_schools,
                'lembaga_to_delete' => $lembagaToDelete
            ]);

            $hasOtherSchools = false;

            // Hapus dari selected_schools jika ada
            if (is_array($student->selected_schools)) {
                $updatedSchools = array_filter(
                    $student->selected_schools,
                    fn($school) => $school !== $lembagaToDelete
                );
                $student->selected_schools = count($updatedSchools) > 0 ? array_values($updatedSchools) : null;

                // Jika masih ada selected_schools, berarti student masih di lembaga lain
                if (!empty($student->selected_schools)) {
                    $hasOtherSchools = true;
                }
            }

            // Hapus dari choice jika ada
            if ($student->choice) {
                $choice = $student->choice;

                if ($choice->pilihan_1 === $lembagaToDelete) {
                    $choice->pilihan_1 = null;
                }
                if ($choice->pilihan_2 === $lembagaToDelete) {
                    $choice->pilihan_2 = null;
                }

                // Jika kedua pilihan kosong, hapus record choice
                if (empty($choice->pilihan_1) && empty($choice->pilihan_2)) {
                    $choice->delete();
                    Log::info('Choice record deleted');
                } else {
                    $choice->save();
                    Log::info('Choice record updated');
                    // Jika masih ada pilihan, berarti student masih di lembaga lain
                    $hasOtherSchools = true;
                }
            }

            // Cek apakah student masih punya data di lembaga lain
            if (!$student->selected_schools && !$hasOtherSchools) {
                // Student tidak ada di lembaga manapun lagi, hapus sepenuhnya termasuk dokumen
                $this->deleteStudentDocuments($student);
                $student->delete();
                Log::info('Student completely deleted with documents');

                return response()->json([
                    'success' => true,
                    'message' => 'Data siswa berhasil dihapus sepenuhnya',
                    'deleted_completely' => true
                ]);
            }

            // Student masih ada di lembaga lain, hanya update tanpa hapus dokumen
            $student->save();
            Log::info('Student record updated without deleting documents');

            return response()->json([
                'success' => true,
                'message' => 'Data siswa untuk lembaga ' . $lembagaToDelete . ' berhasil dihapus',
                'deleted_completely' => false
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error', ['errors' => $e->errors()]);
            return response()->json(['success' => false, 'error' => 'Validasi gagal', 'details' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Delete error', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }


    /**
     * Hapus semua siswa dari satu lembaga (super admin only, lihat routes).
     * Aturannya sama dengan deleteStudentFromSchool: siswa yang masih
     * terdaftar di lembaga lain hanya dilepas, sisanya dihapus total.
     */
    public function deleteAllFromSchool(Request $request)
    {
        try {
            $request->validate([
                'lembaga' => 'required|string',
            ]);

            $lembaga = $request->lembaga;

            // Query yang sama dengan daftar di halaman data siswa
            $students = Student::with('choice')
                ->whereHas('choice', function ($c) use ($lembaga) {
                    $c->where('pilihan_1', $lembaga)->orWhere('pilihan_2', $lembaga);
                })
                ->get();

            if ($students->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Tidak ada siswa di lembaga tersebut',
                ], 404);
            }

            $deletedCompletely = 0;
            $detached = 0;
            $regNumbersToCleanup = [];

            // Semua perubahan database dalam satu transaksi: kalau ada yang gagal, batal semua
            DB::transaction(function () use ($students, $lembaga, &$deletedCompletely, &$detached, &$regNumbersToCleanup) {
                foreach ($students as $student) {
                    $hasOtherSchools = false;

                    if (is_array($student->selected_schools)) {
                        $updatedSchools = array_values(array_filter(
                            $student->selected_schools,
                            fn($school) => $school !== $lembaga
                        ));
                        $student->selected_schools = count($updatedSchools) > 0 ? $updatedSchools : null;

                        if (!empty($student->selected_schools)) {
                            $hasOtherSchools = true;
                        }
                    }

                    $choice = $student->choice;
                    if ($choice) {
                        if ($choice->pilihan_1 === $lembaga) {
                            $choice->pilihan_1 = null;
                        }
                        if ($choice->pilihan_2 === $lembaga) {
                            $choice->pilihan_2 = null;
                        }

                        if (empty($choice->pilihan_1) && empty($choice->pilihan_2)) {
                            $choice->delete();
                        } else {
                            $choice->save();
                            $hasOtherSchools = true;
                        }
                    }

                    if (!$hasOtherSchools) {
                        $regNumbersToCleanup[] = $student->registration_number;
                        $student->delete();
                        $deletedCompletely++;
                    } else {
                        $student->save();
                        $detached++;
                    }
                }
            });

            // File dihapus SETELAH database sukses (file tidak bisa di-rollback)
            foreach ($regNumbersToCleanup as $regNumber) {
                $this->deleteStudentDocuments((object) ['id' => null, 'registration_number' => $regNumber]);
            }

            Log::warning('Delete all from school', [
                'lembaga' => $lembaga,
                'deleted_completely' => $deletedCompletely,
                'detached_only' => $detached,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Selesai: {$deletedCompletely} siswa dihapus total, {$detached} siswa dilepas dari {$lembaga}",
                'deleted_completely' => $deletedCompletely,
                'detached' => $detached,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'error' => 'Validasi gagal', 'details' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Delete all from school error', ['message' => $e->getMessage()]);
            return response()->json(['success' => false, 'error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    private function deleteStudentDocuments($student)
    {
        try {
            $regNumber = $student->registration_number;
            $uploadPath = public_path("uploads/uploads/{$regNumber}");

            // Cek apakah folder ada
            if (file_exists($uploadPath)) {
                // Hapus semua file di dalam folder
                $files = array_diff(scandir($uploadPath), array('.', '..'));
                foreach ($files as $file) {
                    $filePath = $uploadPath . '/' . $file;
                    if (is_file($filePath)) {
                        unlink($filePath);
                    }
                }
                // Hapus folder kosong
                if (is_dir($uploadPath)) {
                    rmdir($uploadPath);
                }
                Log::info('Student documents deleted', ['regNumber' => $regNumber, 'path' => $uploadPath]);
            }
        } catch (\Exception $e) {
            Log::warning('Error deleting student documents', [
                'student_id' => $student->id,
                'error' => $e->getMessage()
            ]);
            // Jangan throw error, lanjutkan proses penghapusan data
        }
    }

    /**
     * Admin Edit Form - Tampilkan halaman edit data siswa
     * Route: GET /admin/siswa/{id}/edit
     */
    public function adminEditForm($id)
    {
        try {
            $student = Student::with(['parentInfo', 'guardian', 'choice'])->findOrFail($id);
            $pendidikanOptions = Guardian::PENDIDIKAN_OPTIONS;

            return view('admin.siswa.edit', compact('student', 'pendidikanOptions'));
        } catch (\Exception $e) {
            Log::error('Student not found', ['student_id' => $id]);
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan');
        }
    }

    public function adminUpdateStudent(Request $request, $id)
    {
        try {
            $student = Student::findOrFail($id);

            // Rules yang sama seperti method updateBiodata di PPDBController
            $rules = [
                'nama' => 'nullable|string|max:255',
                'jenis_kelamin' => 'nullable|string',
                'agama' => 'nullable|string',
                'nisn' => 'nullable',
                'hobi' => 'nullable|string',
                'cita_cita' => 'nullable|string',
                'no_kk' => 'nullable',
                'nik' => 'nullable',
                'tempat_lahir' => 'nullable|string',
                'tanggal_lahir' => 'nullable|date',
                'anak_ke' => 'nullable|integer|min:1',
                'jumlah_saudara' => 'nullable|integer|min:0',
                'tinggal_dengan' => 'nullable|in:Orang Tua,Wali',
                'rencana_tinggal' => 'nullable|string',
                'jarak_tempat_tinggal' => 'nullable|string',
                'sekolah_asal' => 'nullable|string',
                'alamat_sekolah_asal' => 'nullable|string',
                'npsn_nsm' => 'nullable|string',
                'pilihan_1' => 'nullable|string',
                'pilihan_2' => 'nullable|string|different:pilihan_1',
                'jalur' => 'nullable|string|in:regular,prestasi',
                'sumber_informasi' => 'nullable|string',
                'informasi_lainnya' => 'nullable|string',
                'nama_ayah' => 'nullable|string|max:255',
                'nama_ibu' => 'nullable|string|max:255',
                'alamat_kk' => 'nullable|string',
                'alamat_ortu' => 'nullable|string',
                'desa_ortu' => 'nullable|string',
                'kecamatan_ortu' => 'nullable|string',
                'kabupaten_ortu' => 'nullable|string',
                'provinsi_ortu' => 'nullable|string',
                'kode_pos_ortu' => 'nullable|string',
                'nik_ayah' => 'nullable|string',
                'nik_ibu' => 'nullable|string',
                'tempat_lahir_ayah' => 'nullable|string',
                'tanggal_lahir_ayah' => 'nullable|date',
                'tempat_lahir_ibu' => 'nullable|string',
                'tanggal_lahir_ibu' => 'nullable|date',
                'pendidikan_ayah' => 'nullable|in:SD,SMP,SMA/SMK,Diploma (D1-D4),Sarjana (S1),Magister (S2),Doktoral (S3)',
                'pendidikan_ibu' => 'nullable|in:SD,SMP,SMA/SMK,Diploma (D1-D4),Sarjana (S1),Magister (S2),Doktoral (S3)',
                'pekerjaan_ayah' => 'nullable|string',
                'pekerjaan_ibu' => 'nullable|string',
                'penghasilan_ayah' => 'nullable|string',
                'penghasilan_ibu' => 'nullable|string',
                'status_ayah' => 'nullable|string',
                'status_ibu' => 'nullable|string',
                'hp_ayah' => 'nullable|string',
                'hp_ibu' => 'nullable|string',
                'nama_wali' => 'nullable|string',
                'nik_wali' => 'nullable|string',
                'tempat_lahir_wali' => 'nullable|string',
                'tanggal_lahir_wali' => 'nullable|date',
                'pendidikan_wali' => 'nullable|in:SD,SMP,SMA/SMK,Diploma (D1-D4),Sarjana (S1),Magister (S2),Doktoral (S3)',
                'pekerjaan_wali' => 'nullable|string',
                'penghasilan_wali' => 'nullable|string',
                'hp_wali' => 'nullable|string',
                'alamat_wali' => 'nullable|string',
                'desa_wali' => 'nullable|string',
                'kecamatan_wali' => 'nullable|string',
                'kabupaten_wali' => 'nullable|string',
                'provinsi_wali' => 'nullable|string',
                'kode_pos_wali' => 'nullable|string',
            ];
            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();

            // Update data siswa
            $studentData = array_filter([
                'nama' => $validated['nama'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'agama' => $validated['agama'] ?? null,
                'nisn' => $validated['nisn'] ?? null,
                'hobi' => $validated['hobi'] ?? null,
                'cita_cita' => $validated['cita_cita'] ?? null,
                'no_kk' => $validated['no_kk'] ?? null,
                'nik' => $validated['nik'] ?? null,
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'anak_ke' => $validated['anak_ke'] ?? null,
                'jumlah_saudara' => $validated['jumlah_saudara'] ?? null,
                'tinggal_dengan' => $validated['tinggal_dengan'] ?? null,
                'rencana_tinggal' => $validated['rencana_tinggal'] ?? null,
                'jarak_tempat_tinggal' => $validated['jarak_tempat_tinggal'] ?? null,
                'sekolah_asal' => $validated['sekolah_asal'] ?? null,
                'alamat_sekolah_asal' => $validated['alamat_sekolah_asal'] ?? null,
                'npsn_nsm' => $validated['npsn_nsm'] ?? null,
            ], function ($value) {
                return !is_null($value);
            });

            if (!empty($studentData)) {
                $student->update($studentData);
            }

            // Update pilihan lembaga
            if (
                isset($validated['pilihan_1']) || isset($validated['pilihan_2']) ||
                isset($validated['jalur']) || isset($validated['sumber_informasi'])
            ) {

                $choice = $student->choice ?? new Choice(['student_id' => $student->id]);

                $choiceData = array_filter([
                    'pilihan_1' => $validated['pilihan_1'] ?? null,
                    'pilihan_2' => $validated['pilihan_2'] ?? null,
                    'jalur' => $validated['jalur'] ?? null,
                    'sumber_informasi' => $validated['sumber_informasi'] ?? null,
                    'informasi_lainnya' => $validated['sumber_informasi'] === 'Lainnya' ? ($validated['informasi_lainnya'] ?? null) : null,
                ], function ($value) {
                    return !is_null($value);
                });

                if (!empty($choiceData)) {
                    $choice->student_id = $student->id;
                    $choice->fill($choiceData);
                    $choice->save();
                }
            }

            // Update parent info
            if ($student->parentInfo) {
                $parentData = array_filter([
                    'nama_ayah' => $validated['nama_ayah'] ?? null,
                    'nama_ibu' => $validated['nama_ibu'] ?? null,
                    'alamat_kk' => $validated['alamat_kk'] ?? null,
                    'alamat' => $validated['alamat_ortu'] ?? null,
                    'desa' => $validated['desa_ortu'] ?? null,
                    'kecamatan' => $validated['kecamatan_ortu'] ?? null,
                    'kabupaten' => $validated['kabupaten_ortu'] ?? null,
                    'provinsi' => $validated['provinsi_ortu'] ?? null,
                    'kode_pos' => $validated['kode_pos_ortu'] ?? null,
                    'nik_ayah' => $validated['nik_ayah'] ?? null,
                    'nik_ibu' => $validated['nik_ibu'] ?? null,
                    'tempat_lahir_ayah' => $validated['tempat_lahir_ayah'] ?? null,
                    'tanggal_lahir_ayah' => $validated['tanggal_lahir_ayah'] ?? null,
                    'tempat_lahir_ibu' => $validated['tempat_lahir_ibu'] ?? null,
                    'tanggal_lahir_ibu' => $validated['tanggal_lahir_ibu'] ?? null,
                    'pendidikan_ayah' => $validated['pendidikan_ayah'] ?? null,
                    'pendidikan_ibu' => $validated['pendidikan_ibu'] ?? null,
                    'pekerjaan_ayah' => $validated['pekerjaan_ayah'] ?? null,
                    'pekerjaan_ibu' => $validated['pekerjaan_ibu'] ?? null,
                    'penghasilan_ayah' => $validated['penghasilan_ayah'] ?? null,
                    'penghasilan_ibu' => $validated['penghasilan_ibu'] ?? null,
                    'status_ayah' => $validated['status_ayah'] ?? null,
                    'status_ibu' => $validated['status_ibu'] ?? null,
                    'hp_ayah' => $validated['hp_ayah'] ?? null,
                    'hp_ibu' => $validated['hp_ibu'] ?? null,
                ], function ($value) {
                    return !is_null($value);
                });

                if (!empty($parentData)) {
                    $student->parentInfo->update($parentData);
                }
            }

            // Update guardian
            if ($student->guardian && $student->tinggal_dengan === 'Wali') {
                $guardianData = array_filter([
                    'nama_wali' => $validated['nama_wali'] ?? null,
                    'nik_wali' => $validated['nik_wali'] ?? null,
                    'tempat_lahir_wali' => $validated['tempat_lahir_wali'] ?? null,
                    'tanggal_lahir_wali' => $validated['tanggal_lahir_wali'] ?? null,
                    'pendidikan_wali' => $validated['pendidikan_wali'] ?? null,
                    'pekerjaan_wali' => $validated['pekerjaan_wali'] ?? null,
                    'penghasilan_wali' => $validated['penghasilan_wali'] ?? null,
                    'hp_wali' => $validated['hp_wali'] ?? null,
                    'alamat' => $validated['alamat_wali'] ?? null,
                    'desa' => $validated['desa_wali'] ?? null,
                    'kecamatan' => $validated['kecamatan_wali'] ?? null,
                    'kabupaten' => $validated['kabupaten_wali'] ?? null,
                    'provinsi' => $validated['provinsi_wali'] ?? null,
                    'kode_pos' => $validated['kode_pos_wali'] ?? null,
                ], function ($value) {
                    return !is_null($value);
                });

                if (!empty($guardianData)) {
                    $student->guardian->update($guardianData);
                }
            }

            // Return JSON response
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data siswa berhasil diperbarui!'
                ], 200);
            }

            // Return redirect untuk request non-AJAX
            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil diperbarui!'
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Update student error', ['message' => $e->getMessage()]);
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function adminPrintPdf($id)
    {
        try {
            $student = Student::findOrFail($id);
            $pdf = Pdf::loadView('biodata.pdf', compact('student'));
            return $pdf->download('Bukti_Pendaftaran_' . $student->nama . '.pdf');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }

    public function createRegistrationForm()
    {
        Session::put('admin_creating_registration', true);

        return view('admin.pendaftaran.pilih-jenjang');
    }
}
