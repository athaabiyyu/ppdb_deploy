<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Bukti Pendaftaran PDF</title>
    <style>
        /* ====== RESET ====== */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            /* bg-gray-100 */
            padding: 30px;
        }

        /* ====== CONTAINER ====== */
        .card {
            max-width: 600px;
            margin: 0 auto;
            background: rgba(49, 105, 78, 0.1);
            /* bg-[#31694E]/10 */
            border: 1px solid #15803d;
            /* border-green-700 */
            border-radius: 18px;
            /* rounded-2xl */
            padding: 24px;
            /* p-6 */
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            /* shadow-xl */
        }

        /* ====== TITLE ====== */
        h1 {
            text-align: center;
            font-size: 26px;
            font-weight: 800;
            /* font-extrabold */
            margin-bottom: 4px;
            color: #31694E;
        }

        p.subtitle {
            text-align: center;
            font-weight: 600;
            margin-bottom: 20px;
            color: #31694E;
        }

        /* ====== FOTO SISWA ====== */
        .foto {
            text-align: center;
            margin-bottom: 25px;
        }

        .foto img {
            width: 130px;
            /* mirip w-32 */
            height: 165px;
            /* mirip h-40 */
            object-fit: cover;
            border: 2px solid #ccc;
            border-radius: 12px;
        }

        /* ====== INFO BOX ====== */
        .info-item {
            display: flex;
            justify-content: space-between;
            background: white;
            /* bg-gray-200 */
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        /* ====== INFO BOX DENGAN BORDER KIRI (untuk jalur) ====== */
        .info-item.highlight {
            border-left: 4px solid #31694E;
            padding-left: 14px;
        }

        /* ====== FOOTER ====== */
        .footer {
            text-align: center;
            font-size: 13px;
            color: #6b7280;
            margin-top: 30px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Bukti Pendaftaran</h1>
        <p class="subtitle">PPDB Online</p>
        <!-- Foto -->
        <div class="foto">
            <img src="{{ public_path($student->foto) }}" alt="Foto Siswa">
        </div>
        <!-- Data Siswa -->
        <div class="info-item">
            <span>No Registrasi:</span>
            <span>{{ $student->registration_number }}</span>
        </div>
        <div class="info-item">
            <span>Nama:</span>
            <span>{{ $student->nama }}</span>
        </div>
        <div class="info-item">
            <span>Jenjang:</span>
            <span>{{ $student->jenjang }}</span>
        </div>
        <div class="info-item">
            <span>{{ !empty($student->choice?->pilihan_2) ? 'Pilihan Prioritas 1:' : 'Pilihan Lembaga:' }}</span>
            <span>{{ $student->choice?->pilihan_1 ?? '-' }}</span>
        </div>

        @if (!empty($student->choice?->pilihan_2))
            <div class="info-item">
                <span>Pilihan Prioritas 2:</span>
                <span>{{ $student->choice->pilihan_2 }}</span>
            </div>
        @endif

        <!-- Tampilkan Jalur jika ada (untuk MAN) -->
        @if (
            ($student->choice?->pilihan_1 ?? '') === 'MAN 4 Jombang' ||
                ($student->choice?->pilihan_2 ?? '') === 'MAN 4 Jombang')
            @if ($student->choice?->jalur)
                <div class="info-item highlight">
                    <span>Jalur Pendaftaran:</span>
                    <span>
                        @if ($student->choice->jalur === 'regular')
                            Jalur Regular
                        @elseif ($student->choice->jalur === 'prestasi')
                            Jalur Prestasi
                        @else
                            {{ ucfirst($student->choice->jalur) }}
                        @endif
                    </span>
                </div>
            @endif
        @endif

        <!-- Footer -->
        <div class="footer">
            © Sistem PPDB Online - Simpan bukti ini untuk keperluan administrasi
        </div>
    </div>
</body>

</html>
