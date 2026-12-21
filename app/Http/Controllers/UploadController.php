<?php

namespace App\Http\Controllers;

use App\Support\IkpaImporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;

class UploadController extends Controller
{
    // Pengganti upload.php (tampilan form + riwayat)
    public function index()
    {
        $sekarang = Carbon::now(config('app.timezone', 'Asia/Jakarta'));
        $tahunSekarang = (int) $sekarang->format('Y');

        return view('upload', [
            'daftarTahun'    => range($tahunSekarang, $tahunSekarang - 5),
            'bulanMaksimal' => (int) $sekarang->format('m'),
            'riwayatUpload'  => DB::table('riwayat_upload')
                ->orderByDesc('tanggal_upload')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    // Pengganti aksi.php (proses upload)
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => ['required', 'regex:/^\d{4}$/'],
            'bulan' => ['required', 'regex:/^(0[1-9]|1[0-2])$/'],
            'file'  => ['required', 'file', 'extensions:xls,xlsx', 'max:20480'],
        ], [
            'tahun.required'   => 'Tahun harus dipilih.',
            'tahun.regex'      => 'Tahun harus dipilih.',
            'bulan.required'   => 'Bulan harus dipilih.',
            'bulan.regex'      => 'Bulan harus dipilih.',
            'file.required'    => 'File harus dipilih.',
            'file.extensions'  => 'File harus berformat Excel (.xls / .xlsx).',
            'file.max'         => 'Ukuran file maksimal 20 MB.',
            'file.uploaded'    => 'File gagal diupload. Cek batas upload_max_filesize di php.ini.',
        ]);

        // Periode selalu berasal dari form: "YYYY-MM" dan tidak boleh melewati bulan berjalan (WIB).
        $periode = $request->tahun . '-' . $request->bulan;
        $sekarang = Carbon::now(config('app.timezone', 'Asia/Jakarta'));
        $periodeSekarang = $sekarang->format('Y-m');

        if ($periode > $periodeSekarang) {
            return back()->withInput()->withErrors([
                'bulan' => 'Upload periode bulan yang akan datang belum diperbolehkan. Periode maksimal adalah ' . $sekarang->translatedFormat('F Y') . '.',
            ]);
        }

        $file = $request->file('file');

        // Nama file wajib mencantumkan periode yang sama dengan pilihan form.
        // Format yang diterima: YYYY-MM (mis. IKPA_2026-12.xlsx) atau nama bulan + tahun
        // (mis. IKPA Desember 2026.xlsx).
        $namaFile = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        $namaNormal = mb_strtolower($namaFile, 'UTF-8');
        $namaNormal = preg_replace('/[^a-z0-9]+/u', '', $namaNormal);

        $bulanFile = (int) $request->bulan;

        $bulanNama = [
            1 => 'januari',
            2 => 'februari',
            3 => 'maret',
            4 => 'april',
            5 => 'mei',
            6 => 'juni',
            7 => 'juli',
            8 => 'agustus',
            9 => 'september',
            10 => 'oktober',
            11 => 'november',
            12 => 'desember',
        ];

        $namaBulan = $bulanNama[$bulanFile];

        // Nama file harus diakhiri dengan nama bulan yang dipilih.
        if (!preg_match('/' . preg_quote($namaBulan, '/') . '$/', $namaNormal)) {
            return back()->withInput()->withErrors([
                'file' => 'Nama file tidak sesuai dengan periode yang dipilih. '
                    . 'File untuk periode ' . ucfirst($namaBulan)
                    . ' harus menggunakan akhiran nama bulan tersebut.'
            ]);
        }


        @set_time_limit(300);

        try {
            $reader = IOFactory::createReaderForFile($file->getRealPath());
            $sheetData = $reader->load($file->getRealPath())->getActiveSheet()->toArray();
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'file' => 'File Excel tidak dapat dibaca. Pastikan file .xls / .xlsx tidak rusak.',
            ]);
        }

        $hasil = DB::transaction(function () use ($sheetData, $periode, $file) {
            $hasil = IkpaImporter::import($sheetData, $periode);
            $totalBerhasil = $hasil['baru'] + $hasil['diperbarui'];

            if ($totalBerhasil > 0) {
                // Riwayat: satu baris per periode (YYYY-MM), diperbarui jika sudah ada
                DB::table('riwayat_upload')->updateOrInsert(
                    ['periode' => $periode],
                    [
                        'nama_file'      => $file->getClientOriginalName(),
                        'jumlah_data'    => $totalBerhasil,
                        'tanggal_upload' => Carbon::now(config('app.timezone', 'Asia/Jakarta'))->format('Y-m-d H:i:s'),
                    ]
                );
            } else {
                $hasil['galat'][] = 'Tidak ada data yang berhasil diupload.';
            }

            return $hasil;
        });

        $redirect = redirect()->route('upload');

        if ($hasil['baru'] + $hasil['diperbarui'] > 0) {
            $redirect->with('hasil', [
                'periode'    => formatLabelPeriode($periode),
                'baru'       => $hasil['baru'],
                'diperbarui' => $hasil['diperbarui'],
                'sama'       => $hasil['sama'],
            ]);
        }

        return $redirect->with('galat', $hasil['galat']);
    }

    // Pengganti ?hapus=... di upload.php
    public function destroy(string $periode)
    {
        DB::transaction(function () use ($periode) {
            DB::table('monitoring_ikpa')->where('periode', $periode)->delete();
            DB::table('riwayat_upload')->where('periode', $periode)->delete();
        });

        return redirect()->route('upload')->with(
            'pesan_sukses',
            'Data periode ' . formatLabelPeriode($periode) . ' berhasil dihapus.'
        );
    }
}
