<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - {{ $report->student->nama }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fff; color: #000; padding: 20px; font-size: 14px; }
        .print-container { max-width: 800px; margin: 0 auto; }
        .header-title { color: #d97706; font-weight: bold; text-align: center; }
        table.report-table { width: 100%; border-collapse: collapse; margin-top: 15px; border: 1px solid #000; }
        table.report-table th, table.report-table td { border: 1px solid #000; padding: 6px 10px; vertical-align: top; }
        .bullet-text { margin: 0; padding-left: 0; }
        .masukan-guru { font-style: italic; }
        
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .print-container { width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="text-center mb-4 no-print">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak Laporan</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>

    <div class="print-container">
        
        <div class="position-relative text-center mb-3">
            <img src="{{ asset('images/logo.png') }}" width="150" style="position: absolute; left: 5px; top: -40px;">
            <div class="header-title">
                <h5 class="mb-0 fw-bold">LAPORAN</h5>
                <h5 class="mb-0 fw-bold">AKTIVITAS MINGGUAN SISWA</h5>
                <h5 class="mb-0 fw-bold text-dark">TK Tri Pusoro Rini dan TPA-KB Puri Mentari</h5>
            </div>
        </div>

        <div class="text-center fw-bold mb-2">Nama : {{ $report->student->nama }}</div>
        <div class="text-center fw-bold mb-4">Kelas : {{ $report->student->kelas ?? '-' }}</div>

        <table class="report-table">
            <tr>
                <td width="50%">
                    Tema : {{ $report->tema }}<br>
                    Subtopik : {{ $report->subtema }}
                </td>
                <td width="50%">
                    Hari/Tgl : {{ \Carbon\Carbon::parse($report->tanggal_awal_minggu)->format('d') }}-{{ \Carbon\Carbon::parse($report->tanggal_akhir_minggu)->format('d M Y') }}<br>
                    Semester {{ $report->semester }} / Minggu {{ $report->minggu_ke }}
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="fw-bold text-center py-1" style="border-bottom: 2px solid #000;">Uraian Laporan</div>
                    <div class="bullet-text mt-2" style="min-height: 400px; line-height: 1.6;">
                        {!! nl2br(e($report->uraian_laporan ?? ($report->nilai_agama . "\n" . $report->jati_diri . "\n" . $report->dasar_literasi))) !!}
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="fst-italic py-1" style="border-top: 2px solid #000; border-bottom: 2px solid #000;">
                    Keterangan: uraian di atas menyangkut elemen - elemen: Nilai Agama dan Budi Pekerti, Jati Diri (Sosial Emosional dan Fisik), Dasar Literasi (Matematika, Sains dan Teknologi).
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="fw-bold">Masukan Guru :</div>
                    <div class="masukan-guru">{!! nl2br(e($report->masukan_guru)) !!}</div>
                </td>
            </tr>
        </table>

        <div class="text-end mt-2 me-4">
            Sleman, {{ \Carbon\Carbon::parse($report->tanggal_akhir_minggu)->format('d F Y') }}
        </div>
        
        <table style="width: 100%; text-align: center; margin-top: 15px;">
            <tr>
                <td width="50%">
                    Orang tua/Wali Siswa<br><br><br><br>
                    ( .......................................... )
                </td>
                <td width="50%">
                    Guru Kelas<br>
                    @if($report->ttd_digital_path)
                        <img src="{{ asset('storage/' . $report->ttd_digital_path) }}" height="60" style="margin-top: 5px;"><br>
                    @else
                        <br><br><br>
                    @endif
                    ( {{ Auth::user()->name }} )
                </td>
            </tr>
        </table>

    </div>
</body>
</html>