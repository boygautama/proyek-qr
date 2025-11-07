<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\File; // Kita butuh ini untuk cek file

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeController extends Controller
{
    /**
     * Helper untuk mendapatkan daftar logo.
     * Kunci (key) adalah nama file di 'public/logos/'.
     * Nilai (value) adalah teks yang tampil di dropdown.
     */
    private function getAvailableLogos(): array
    {
        return [
            '' => 'Tanpa Logo', // Pilihan untuk tidak pakai logo
            'logo.jpg' => 'Logo DPRD',
            'logo2.jpg' => 'Logo Lainnya',
        ];
    }

    /**
     * Menampilkan view form input.
     */
    public function showForm()
    {
        // Data default untuk textarea
        $defaultData = "Nama Lengkap : H. FAHRUL HAJI
Tempat Lahir : Sumbawa
Tanggal Lahir : 16 Juni 1982
Jenis Kelamin : Laki-Laki
Agama : Islam
Alamat : Jl. Arteri Supadio Komp. Pondok Damai RT. 007 / Rw 010
Jabatan : ANGGOTA DPRD KAB. KUBU RAYA";

        return view('qr_form', [
            'defaultData' => $defaultData,
            'logos' => $this->getAvailableLogos() // Kirim daftar logo ke view
        ]);
    }

    /**
     * Memvalidasi data, membuat QR code, dan menampilkannya.
     */
    public function generateQr(Request $request)
    {
        $logoList = $this->getAvailableLogos();

        // 1. Validasi
        $validated = $request->validate([
            'data_text' => 'required|string',
            // Pastikan file logo yang dikirim ada di daftar kita
            'logo_file' => 'nullable|string|in:' . implode(',', array_keys($logoList)),
        ]);

        $dataText = $validated['data_text'];
        $logoFile = $validated['logo_file'] ?? null;

        // 2. Generate QR Code (Sintaks v5)
        $builder = Builder::create() // Kita simpan builder di variabel
            ->writer(new PngWriter())
            ->writerOptions([])
            ->data($dataText)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::High)
            ->size(300)
            ->margin(10)
            ->roundBlockSizeMode(RoundBlockSizeMode::Margin);

        // ===================================
        // TAMBAHAN LOGO SECARA KONDISIONAL
        // ===================================
        // Hanya tambahkan logo JIKA pengguna memilihnya
        if (!empty($logoFile)) {
            $logoPath = public_path('logos/' . $logoFile);

            // Cek apakah file benar-benar ada untuk menghindari error
            if (File::exists($logoPath)) {
                $builder->logoPath($logoPath)
                    ->logoResizeToWidth(100)
                    ->logoPunchoutBackground(true);
            }
        }
        // ===================================

        // Build QR code setelah semua opsi diset
        $result = $builder->build();

        // 3. Ubah ke Data URI
        $qrCodeDataUri = $result->getDataUri();

        // 4. Kembalikan ke view
        return view('qr_form', [
            'qrCode' => $qrCodeDataUri,
            'logos' => $logoList, // Kirim lagi daftar logo
            'defaultData' => $dataText, // Kirim kembali data yang disubmit
            'selectedLogo' => $logoFile // Kirim logo yang dipilih
        ]);
    }
}
