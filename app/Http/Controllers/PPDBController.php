<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ParentInfo;
use App\Models\Guardian;
use App\Models\Document;
use App\Models\Choice;
use App\Models\Asrama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use App\Models\RegistrationRequirement;
use App\Models\HomeSetting;
use App\Models\RegistrationFlow;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\SliderImage;
use App\Models\RegistrationStage;
use App\Models\Unit;
use Illuminate\Support\Str;

class PPDBController extends Controller
{
    
    public function loginForm()
{
    // Jika sudah login, langsung arahkan ke biodata
    if (Session::has('student_login_id')) {
        $studentId = Session::get('student_login_id');
        return redirect()->route('biodata', ['id' => $studentId]);
    }

    return view('auth.login-pendaftar');
}

/**
 * Proses login menggunakan NIK
 * Route: POST /login-pendaftar
 */
public function loginPendaftar(Request $request)
{
    // Validasi input NIK
    $validated = $request->validate([
        'nik' => 'required|string|size:16'
    ], [
        'nik.required' => 'NIK wajib diisi.',
        'nik.size' => 'NIK harus 16 karakter.'
    ]);

    // Cari student berdasarkan NIK di database
    $student = Student::where('nik', $validated['nik'])->first();

    // Jika NIK tidak ditemukan
    if (!$student) {
        return back()->withErrors([
            'nik' => 'NIK tidak ditemukan. Pastikan NIK yang Anda masukkan benar.'
        ])->withInput();
    }

    // Jika ditemukan, simpan ke session
    Session::put('student_login_id', $student->id);
    session(['ppdb_student_id' => $student->id]);

    // Arahkan ke halaman biodata
    return redirect()->route('biodata', ['id' => $student->id])
                     ->with('success', 'Berhasil login! Selamat datang kembali.');
}

/**
 * Logout pendaftar
 * Route: POST /logout-pendaftar
 */
public function logoutPendaftar()
{
    Session::forget('student_login_id');
    Session::forget('ppdb_student_id');

    return redirect()->route('home')
                     ->with('success', 'Berhasil logout.');
}






       public function index()
       {
            Session::forget('ppdb_registration');
            Session::forget('ppdb_session_id');
            Session::forget('ppdb_student_id');
              $setting = HomeSetting::first() ?? HomeSetting::create([]);
              $requirements = RegistrationRequirement::all();
              $flows = RegistrationFlow::orderBy('step_number')->get();
              $heroImage = SliderImage::first();
              $units = Unit::orderBy('name')->get();
              $asramas = Asrama::orderBy('name')->get();

              return view('home', compact('setting', 'requirements', 'flows', 'heroImage', 'units', 'asramas'));
       }

    public function pilihJenjang($jenjang)
    {
        $jenjang = strtoupper($jenjang);
    
        $lembaga = [];
        if ($jenjang === 'SMP') $lembaga = ["SMP Mamba'ul Ma'arif", "MTs Mamba'ul Ma'arif", "MTsN 4 Jombang"];
        if ($jenjang === 'SMA') $lembaga = ["MA Mu'alimin Mu'alimat Mamba'ul Ma'arif", "SMK Bisri Syansuri", "MAN 4 Jombang"];
        if ($jenjang === 'SD') $lembaga = ["MI Mamba'ul Ma'arif"];
    
        return view('form-ppdb.pilih-lembaga', compact('jenjang', 'lembaga'));
    }


public function pilihLembaga(Request $request)
{
    // JANGAN validasi jenjang terpisah - gabung dengan rules
    
    // Rules berdasarkan jenjang
    $rules = [
        'jenjang' => 'required|string|in:SD,SMP,SMA',
        'sumber_informasi' => 'required|string',
        'informasi_lainnya' => 'nullable|string'
    ];

    // Ambil jenjang dari request untuk conditional validation
    $jenjang = strtoupper($request->input('jenjang'));

    if ($jenjang !== 'SD') {
        $rules['pilihan_1'] = 'required|string';
        $rules['pilihan_2'] = 'required|string|different:pilihan_1';
    } else {
        $rules['pilihan_1'] = 'nullable|string';
    }

    // Validasi jalur khusus untuk SMA jika memilih MAN
    if ($jenjang === 'SMA') {
        $manOption = "MAN 4 Jombang";
        if ($request->pilihan_1 === $manOption || $request->pilihan_2 === $manOption) {
            $rules['jalur'] = 'required|string|in:regular,prestasi';
        } else {
            $rules['jalur'] = 'nullable|string';
        }
    }

    $messages = [
        'jenjang.required' => 'Jenjang harus dipilih.',
        'jenjang.in' => 'Jenjang tidak valid.',
        'pilihan_1.required' => 'Silakan pilih lembaga prioritas 1!',
        'pilihan_2.required' => 'Silakan pilih lembaga prioritas 2!',
        'pilihan_2.different' => 'Pilihan prioritas 1 dan 2 harus berbeda!',
        'sumber_informasi.required' => 'Silakan pilih sumber informasi!',
        'jalur.required' => 'Silakan pilih jalur pendaftaran!',
        'jalur.in' => 'Jalur yang dipilih tidak valid.'
    ];

    // VALIDASI SEKALI SAJA - jangan duplicate
    $validated = $request->validate($rules, $messages);

    // Gunakan hasil validated, bukan input asli
    $jenjang = strtoupper($validated['jenjang']);

    $sessionId = Str::uuid()->toString();
    Session::put('ppdb_registration', [
        'session_id' => $sessionId,
        'jenjang' => $jenjang,
        'pilihan_1' => $validated['pilihan_1'] ?? null,
        'pilihan_2' => $validated['pilihan_2'] ?? null,
        'jalur' => $validated['jalur'] ?? null,
        'source_info' => $validated['sumber_informasi'],
        'source_info_other' => $validated['sumber_informasi'] === 'Lainnya' ? $validated['informasi_lainnya'] : null,
        'data_pribadi' => null,
        'data_ortu' => null,
        'data_wali' => null,
        'dokumen' => null,
    ]);

    Session::put('ppdb_session_id', $sessionId);

    return redirect()->route('form.data.pribadi', [
        'id' => $sessionId,
        'jenjang' => $jenjang
    ]);
}

        
public function formDataPribadi($id, $jenjang)
{
    $pendidikanOptions = Guardian::PENDIDIKAN_OPTIONS;
    
    // Validasi session
    if (!Session::has('ppdb_registration') || Session::get('ppdb_registration.session_id') !== $id) {
        return redirect()->route('home')->with('error', 'Session expired');
    }

    // PASS $id KE BLADE
    return view('form-ppdb.form-data-pribadi', compact('jenjang', 'id', 'pendidikanOptions'));
}

public function storeDataPribadi(Request $request)
{
    // DEBUG: Tangkap semua data yang diterima
    $sessionId = $request->input('id');
    
    \Log::info('=== START storeDataPribadi ===');
    \Log::info('Request Input ID:', ['id' => $sessionId]);
    \Log::info('All Session Data:', Session::all());
    \Log::info('Request All:', $request->all());
    
    // CEK SESSION TERLEBIH DAHULU
    if (!Session::has('ppdb_registration')) {
        \Log::error('❌ GAGAL: ppdb_registration tidak ada di session');
        \Log::info('Session keys yang ada:', array_keys(Session::all()));
        return redirect()->route('home')
            ->with('error', 'Session expired - ppdb_registration tidak ada');
    }

    $ppdbSession = Session::get('ppdb_registration');
    \Log::info('ppdb_registration data:', $ppdbSession);
    
    if ($ppdbSession['session_id'] !== $sessionId) {
        \Log::error('❌ GAGAL: Session ID tidak cocok', [
            'dari_route' => $sessionId,
            'dari_session' => $ppdbSession['session_id']
        ]);
        return redirect()->route('home')
            ->with('error', 'Session ID tidak valid');
    }

    \Log::info('✅ Session valid, lanjut ke validasi data');

    // VALIDASI DATA
    $rules = [
        'id' => 'required|string',
        'jenjang' => 'string|nullable',
        'nama' => 'required|string|max:255',
        'jenis_kelamin' => 'required|string',
        'agama' => 'required|string',
        'nisn' => 'required|string',
        'hobi' => 'required|string',
        'cita_cita' => 'required|string',
        'no_kk' => 'required|string|size:16',
        'nik' => 'required|string|size:16|unique:students,nik',
        'tempat_lahir' => 'required|string',
        'tanggal_lahir' => 'required|date',
        'anak_ke' => 'required|integer|min:1',
        'jumlah_saudara' => 'required|integer|min:0',
        'tinggal_dengan' => 'required|in:Orang Tua,Wali',
        'rencana_tinggal' => 'required|string',
        'jarak_tempat_tinggal' => 'required|string',
        'sekolah_asal' => 'required|string',
        'alamat_sekolah_asal' => 'required|string',
        'npsn_nsm' => 'required|string',
    ];

    $tinggalDengan = $request->input('tinggal_dengan');
    
    if ($tinggalDengan === 'Wali') {
        $rules = array_merge($rules, [
            'nama_wali' => 'required|string|max:255',
            'nik_wali' => 'required|string|size:16',
            'tempat_lahir_wali' => 'required|string',
            'tanggal_lahir_wali' => 'required|date',
            'pendidikan_wali' => 'required|in:SD,SMP,SMA/SMK,Diploma (D1-D4),Sarjana (S1),Magister (S2),Doktoral (S3)',
            'pekerjaan_wali' => 'required|string',
            'penghasilan_wali' => 'required|string',
            'hp_wali' => 'required|string',
            'alamat_wali' => 'required|string',
            'desa_wali' => 'required|string',
            'kecamatan_wali' => 'required|string',
            'kabupaten_wali' => 'required|string',
            'provinsi_wali' => 'required|string',
            'kode_pos_wali' => 'required|string',
        ]);
    }

    $messages = [
        'required' => ':attribute wajib diisi.',
        'string' => ':attribute harus berupa teks.',
        'size' => ':attribute harus :size karakter.',
        'integer' => ':attribute harus angka.',
        'date' => ':attribute harus tanggal yang valid.',
        'min' => ':attribute minimal :min.',
        'in' => ':attribute pilihan tidak valid.',
        'nik.unique' => 'NIK ini sudah terdaftar. Jika sudah pernah mendaftar, silakan login menggunakan NIK Anda.',
    ];

    try {
        $req = $request->validate($rules, $messages);
        \Log::info('✅ Validasi berhasil');
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('❌ Validasi gagal', $e->errors());
        return redirect()->back()
            ->withErrors($e->validator)
            ->withInput();
    }

    // SIMPAN KE SESSION
    $ppdb = Session::get('ppdb_registration');
    
    $ppdb['data_pribadi'] = [
        'nama' => $req['nama'],
        'jenis_kelamin' => $req['jenis_kelamin'],
        'agama' => $req['agama'],
        'nisn' => $req['nisn'],
        'hobi' => $req['hobi'],
        'cita_cita' => $req['cita_cita'],
        'no_kk' => $req['no_kk'],
        'nik' => $req['nik'],
        'tempat_lahir' => $req['tempat_lahir'],
        'tanggal_lahir' => $req['tanggal_lahir'],
        'anak_ke' => $req['anak_ke'],
        'jumlah_saudara' => $req['jumlah_saudara'],
        'tinggal_dengan' => $req['tinggal_dengan'],
        'rencana_tinggal' => $req['rencana_tinggal'],
        'jarak_tempat_tinggal' => $req['jarak_tempat_tinggal'],
        'sekolah_asal' => $req['sekolah_asal'],
        'alamat_sekolah_asal' => $req['alamat_sekolah_asal'],
        'npsn_nsm' => $req['npsn_nsm'],
    ];

    if ($tinggalDengan === 'Wali') {
        $ppdb['data_wali'] = [
            'nama_wali' => $req['nama_wali'],
            'nik_wali' => $req['nik_wali'],
            'tempat_lahir_wali' => $req['tempat_lahir_wali'],
            'tanggal_lahir_wali' => $req['tanggal_lahir_wali'],
            'pendidikan_wali' => $req['pendidikan_wali'],
            'pekerjaan_wali' => $req['pekerjaan_wali'],
            'penghasilan_wali' => $req['penghasilan_wali'],
            'hp_wali' => $req['hp_wali'],
            'alamat' => $req['alamat_wali'],
            'desa' => $req['desa_wali'],
            'kecamatan' => $req['kecamatan_wali'],
            'kabupaten' => $req['kabupaten_wali'],
            'provinsi' => $req['provinsi_wali'],
            'kode_pos' => $req['kode_pos_wali'],
        ];
    }

    Session::put('ppdb_registration', $ppdb);
    \Log::info('✅ Data tersimpan di session');

    \Log::info('=== SELESAI - REDIRECT KE FORM ORTU ===');
    
    return redirect()->route('form.ortu', ['id' => $sessionId]);
}

       public function formOrtu($id)
       {
              if (!Session::has('ppdb_registration') || Session::get('ppdb_registration.session_id') !== $id) {
                     return redirect()->route('home')->with('error', 'Session expired');
              }

              $pendidikanOptions = ParentInfo::PENDIDIKAN_OPTIONS;
              $showWaliAlert = false;
                if (!session('form_ortu_accessed_' . $id)) {
                    Session::put('form_ortu_accessed_' . $id, true);
                    $showWaliAlert = true;
                }
              return view('form-ppdb.form-ortu', compact('id', 'pendidikanOptions', 'showWaliAlert'));
       }

       public function storeOrtu(Request $request)
       {
              $sessionId = $request->session_id;

              if (!Session::has('ppdb_registration') || Session::get('ppdb_registration.session_id') !== $sessionId) {
                     return redirect()->route('home')->with('error', 'Session expired');
              }

              $rules = [
                     'session_id' => 'required|string',
                     'nama_ayah' => 'required|string|max:255',
                     'nama_ibu' => 'required|string|max:255',
                     'alamat_kk' => 'required|string',
                     'alamat' => 'required|string',
                     'desa' => 'required|string',
                     'kecamatan' => 'required|string',
                     'kabupaten' => 'required|string',
                     'provinsi' => 'required|string',
                     'kode_pos' => 'required|string',
                     'nik_ayah' => 'required|string|size:16',
                     'nik_ibu' => 'required|string|size:16',
                     'tempat_lahir_ayah' => 'required|string',
                     'tanggal_lahir_ayah' => 'required|date',
                     'tempat_lahir_ibu' => 'required|string',
                     'tanggal_lahir_ibu' => 'required|date',
                     'pendidikan_ayah' => 'required|in:SD,SMP,SMA/SMK,Diploma (D1-D4),Sarjana (S1),Magister (S2),Doktoral (S3)',
                     'pendidikan_ibu' => 'required|in:SD,SMP,SMA/SMK,Diploma (D1-D4),Sarjana (S1),Magister (S2),Doktoral (S3)',
                     'pekerjaan_ayah' => 'required|string',
                     'pekerjaan_ibu' => 'required|string',
                     'penghasilan_ayah' => 'required|string',
                     'penghasilan_ibu' => 'required|string',
                     'status_ayah' => 'required|string',
                     'status_ibu' => 'required|string',
                     'hp_ayah' => 'required|string',
                     'hp_ibu' => 'required|string',
              ];

              $messages = [
                     'required' => ':attribute wajib diisi.',
                     'string' => ':attribute harus berupa teks.',
                     'size' => ':attribute harus 16 karakter.',
                     'date' => ':attribute harus format tanggal yang valid.',
                     'in' => ':attribute pilihan tidak valid.',
              ];

              $req = $request->validate($rules, $messages);

              $ppdb = Session::get('ppdb_registration');
              $ppdb['data_ortu'] = $req;
              unset($ppdb['data_ortu']['session_id']);
              Session::put('ppdb_registration', $ppdb);

              return redirect()->route('form.dokumen', ['id' => $sessionId]);
       }

        public function formDokumen($id)
            {
                if (!Session::has('ppdb_registration') || Session::get('ppdb_registration.session_id') !== $id) {
                    return redirect()->route('home')->with('error', 'Session expired');
                }
        
                return view('form-ppdb.form-dokumen', compact('id'));
            }

    public function storeDokumen(Request $request)
    {
        $sessionId = $request->session_id;
    
        if (!Session::has('ppdb_registration') || Session::get('ppdb_registration.session_id') !== $sessionId) {
            return redirect()->route('home')->with('error', 'Session expired');
        }
    
        $ppdb = Session::get('ppdb_registration');
        $jenjang = $ppdb['jenjang'];
    
        // 1. Validasi dengan custom messages dan attributes
        $rules = [
            'session_id' => 'required|string',
            'kk' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'akte' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'ktp_ayah' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'ktp_ibu' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'prestasi' => 'nullable|file|mimes:pdf|max:2048',
            'kip_pkh' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'foto_anak' => 'required|file|mimes:jpg,jpeg,png|image|max:2048',
        ];
    
        $messages = [
            'required' => ':attribute wajib diupload.',
            'file' => ':attribute harus berupa file.',
            'mimes' => ':attribute harus format JPG, JPEG, atau PNG.',
            'image' => ':attribute harus berupa gambar.',
            'max' => ':attribute maksimal 2MB.',
        ];
    
        $attributes = [
            'kk' => 'Kartu Keluarga (KK)',
            'akte' => 'Akte Kelahiran',
            'ktp_ayah' => 'KTP Ayah',
            'ktp_ibu' => 'KTP Ibu',
            'prestasi' => 'Sertifikat Prestasi',
            'kip_pkh' => 'KIP/PKH/KKS/SKTM',
            'foto_anak' => 'Foto Anak 3x4',
        ];
    
        $request->validate($rules, $messages, $attributes);
    
        // 2. Generate Registration Number
        $registrationNumber = 'PPDB-' . $jenjang . '-' . time();
        $mainFolder = 'uploads/uploads/' . $registrationNumber;
    
        // Buat directory jika belum ada
        if (!is_dir(public_path($mainFolder))) {
            mkdir(public_path($mainFolder), 0755, true);
        }
        
        // Cek NIK duplikat sebelum create
        $nikExist = Student::where('nik', $ppdb['data_pribadi']['nik'])->exists();
        if ($nikExist) {
            return redirect()->route('home')
                ->with('error', 'NIK sudah terdaftar. Silakan login menggunakan NIK Anda.');
        }
    
        // 3. Simpan Data Siswa & Ortu
        $student = Student::create([
            'registration_number' => $registrationNumber,
            'jenjang' => $ppdb['jenjang'],
            'nama' => $ppdb['data_pribadi']['nama'],
            'jenis_kelamin' => $ppdb['data_pribadi']['jenis_kelamin'],
            'agama' => $ppdb['data_pribadi']['agama'],
            'nisn' => $ppdb['data_pribadi']['nisn'],
            'hobi' => $ppdb['data_pribadi']['hobi'],
            'cita_cita' => $ppdb['data_pribadi']['cita_cita'],
            'no_kk' => $ppdb['data_pribadi']['no_kk'],
            'nik' => $ppdb['data_pribadi']['nik'],
            'tempat_lahir' => $ppdb['data_pribadi']['tempat_lahir'],
            'tanggal_lahir' => $ppdb['data_pribadi']['tanggal_lahir'],
            'anak_ke' => $ppdb['data_pribadi']['anak_ke'],
            'jumlah_saudara' => $ppdb['data_pribadi']['jumlah_saudara'],
            'tinggal_dengan' => $ppdb['data_pribadi']['tinggal_dengan'],
            'rencana_tinggal' => $ppdb['data_pribadi']['rencana_tinggal'],
            'jarak_tempat_tinggal' => $ppdb['data_pribadi']['jarak_tempat_tinggal'],
            'sekolah_asal' => $ppdb['data_pribadi']['sekolah_asal'],
            'alamat_sekolah_asal' => $ppdb['data_pribadi']['alamat_sekolah_asal'],
            'npsn_nsm' => $ppdb['data_pribadi']['npsn_nsm'],
        ]);
    
        if (!Session::has('admin_creating_registration')) {
            session(['ppdb_student_id' => $student->id]);
        }
    
        ParentInfo::create(['student_id' => $student->id, ...$ppdb['data_ortu']]);
        if ($ppdb['data_wali']) {
            Guardian::create(['student_id' => $student->id, ...$ppdb['data_wali']]);
        }
    
        // 4. Simpan pilihan lembaga (ke tabel choices)
        Choice::create([
            'student_id' => $student->id,
            'pilihan_1' => $ppdb['pilihan_1'],
            'pilihan_2' => $ppdb['pilihan_2'],
            'sumber_informasi' => $ppdb['source_info'],
            'informasi_lainnya' => $ppdb['source_info_other'],
        ]);
    
        // Simpan jalur untuk SMA jika ada
        if ($jenjang === 'SMA' && $ppdb['jalur']) {
            $choice = Choice::where('student_id', $student->id)->first();
            if ($choice) {
                $choice->update(['jalur' => $ppdb['jalur']]);
            }
        }
    
        // 5. Simpan Dokumen Utama
        $docData = ['student_id' => $student->id];
        $fields = ['kk', 'akte', 'ktp_ayah', 'ktp_ibu', 'prestasi', 'kip_pkh', 'foto_anak'];
    
        foreach ($fields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = $field . '_' . time() . '.' . $file->getClientOriginalExtension();
                
                // Pindahkan file
                $file->move(public_path($mainFolder), $filename);
                
                $pathInDb = $mainFolder . '/' . $filename;
                $docData[$field] = $pathInDb;
    
                if ($field === 'foto_anak') {
                    $student->update(['foto' => $pathInDb]);
                }
            }
        }
    
        Document::create($docData);
    
        Session::forget(['ppdb_registration', 'ppdb_session_id']);
        
        if (Session::pull('admin_creating_registration')) {
            return redirect()->route('admin.data_siswa')
                             ->with('success', 'Pendaftaran siswa "' . $student->nama . '" berhasil ditambahkan!');
        }
        
        return redirect()->route('biodata', ['id' => $student->id])
                         ->with('success', 'Pendaftaran berhasil! Dokumen telah tersimpan');
    }

       public function biodata($id)
       {
              $student = Student::with(['parentInfo', 'guardian', 'documents', 'choice'])->findOrFail($id);
              $pendidikanOptions = Guardian::PENDIDIKAN_OPTIONS;
              return view('biodata.biodata', compact('student', 'pendidikanOptions'));
       }

       public function cetak($id)
       {
              $student = Student::with(['parentInfo', 'guardian', 'documents', 'choice'])->findOrFail($id);
              return view('biodata.cetak', compact('student'));
       }

       public function downloadPdf($id)
       {
              $student = Student::findOrFail($id);
              $pdf = Pdf::loadView('biodata.pdf', compact('student'));
              return $pdf->download('Bukti_Pendaftaran_' . $student->nama . '.pdf');
       }

       public function updateBiodata(Request $request, $id)
        {
            $student = Student::findOrFail($id);
        
            $rules = [
                'nama' => 'nullable|string|max:255',
                'jenis_kelamin' => 'nullable|string',
                'agama' => 'nullable|string',
                'nisn' => 'nullable',
                'hobi' => 'nullable|string',
                'cita_cita' => 'nullable|string',
                'no_kk' => 'nullable',
                'nik' => 'nullable|string|size:16|unique:students,nik,' . $id,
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
        
            $validated = $request->validate($rules, [
                'nik.unique' => 'NIK ini sudah digunakan oleh pendaftar lain.',
                'nik.size' => 'NIK harus 16 karakter.',
                'pilihan_2.different' => 'Pilihan prioritas 1 dan 2 harus berbeda!',
            ]);
        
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
            if (isset($validated['pilihan_1']) || isset($validated['pilihan_2']) || 
                isset($validated['jalur']) || isset($validated['sumber_informasi'])) {
                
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
        
            return redirect()->route('biodata', ['id' => $student->id])
                ->with('success', 'Data berhasil diperbarui!');
        }

       public function updateDokumen(Request $request, $id)
    {
        $student = Student::findOrFail($id);
    
        $rules = [
            'kk' => 'nullable|file|max:5120',
            'akte' => 'nullable|file|max:5120',
            'ktp_ayah' => 'nullable|file|max:5120',
            'ktp_ibu' => 'nullable|file|max:5120',
            'prestasi' => 'nullable|file|max:5120',
            'kip_pkh' => 'nullable|file|max:5120',
            'foto_anak' => 'nullable|file|image|max:5120',
        ];
    
        $request->validate($rules, [
            'file' => ':attribute harus berupa file.',
            'image' => ':attribute harus berupa gambar.',
            'max' => ':attribute maksimal 5MB.',
        ]);
    
        $document = Document::where('student_id', $student->id)->first() ?? new Document(['student_id' => $student->id]);
    
        // Definisikan Path Folder
        $registrationNumber = $student->registration_number;
        $mainFolder = 'uploads/uploads/' . $registrationNumber;
    
        // Pastikan folder tujuan tersedia
        if (!is_dir(public_path($mainFolder))) {
            mkdir(public_path($mainFolder), 0755, true);
        }
    
        // Update Dokumen Utama (Tanpa Transkrip)
        foreach (['kk', 'akte', 'ktp_ayah', 'ktp_ibu', 'prestasi', 'kip_pkh', 'foto_anak'] as $field) {
            if ($request->hasFile($field)) {
                // Hapus file lama jika ada
                if ($document->$field && file_exists(public_path($document->$field))) {
                    unlink(public_path($document->$field));
                }
    
                // Simpan file baru dengan move()
                $file = $request->file($field);
                $filename = $field . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path($mainFolder), $filename);
                
                $pathInDb = $mainFolder . '/' . $filename;
                $document->$field = $pathInDb;
    
                // Update foto di tabel students jika fieldnya foto_anak
                if ($field === 'foto_anak') {
                    $student->foto = $pathInDb;
                    $student->save();
                }
            }
        }
    
        $document->save();
    
        return redirect()->route('biodata', ['id' => $student->id])
                         ->with('success', 'Dokumen berhasil diperbarui!');
    }
    
}