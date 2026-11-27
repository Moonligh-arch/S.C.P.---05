<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\SpesifikasiProduk;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk mengisi tabel spesifikasi_produk.
 * Jalankan setelah KatalogSeeder.
 */
class SpesifikasiSeeder extends Seeder
{
    /**
     * Mapping: nama produk → array spesifikasi [nama_spek => nilai_spek]
     */
    private array $data = [

        'Xiaomi 14 Ultra' => [
            ['Layar',         '6.73 inci LTPO AMOLED, 120Hz, 3200×1440 piksel'],
            ['Chipset',       'Qualcomm Snapdragon 8 Gen 3 (4 nm)'],
            ['Kamera Utama',  '50 MP Leica 1" (OIS) + 50 MP Ultrawide + 50 MP Telephoto + 50 MP Periscope'],
            ['Kamera Depan',  '32 MP'],
            ['Baterai',       '5000 mAh, 90W HyperCharge Kabel, 80W Wireless'],
            ['OS',            'Android 14, Xiaomi HyperOS'],
            ['Ketahanan',     'IP68 — tahan air hingga 1.5 m selama 30 menit'],
            ['Fitur Tambahan','NFC, Stereo Speakers, In-display Fingerprint, Wi-Fi 7'],
            ['Dimensi',       '161.4 × 75.3 × 9.2 mm'],
            ['Berat',         '222 gram'],
        ],

        'Xiaomi Redmi Note 13' => [
            ['Layar',         '6.67 inci AMOLED FHD+, 120Hz, 2400×1080 piksel'],
            ['Chipset',       'Qualcomm Snapdragon 685 (6 nm)'],
            ['Kamera Utama',  '108 MP + 8 MP Ultrawide + 2 MP Macro'],
            ['Kamera Depan',  '16 MP'],
            ['Baterai',       '5000 mAh, 33W Fast Charging'],
            ['OS',            'Android 13, MIUI 14'],
            ['Ketahanan',     'IP54 — tahan percikan air dan debu'],
            ['Fitur Tambahan','NFC, Jack Audio 3.5mm, Dual SIM'],
            ['Dimensi',       '161.1 × 74.95 × 7.6 mm'],
            ['Berat',         '174.5 gram'],
        ],

        'POCO F6 Pro' => [
            ['Layar',         '6.67 inci Flow AMOLED WQHD+ (3200×1440), 120Hz, Dolby Vision'],
            ['Chipset',       'Qualcomm Snapdragon 8 Gen 2 (4 nm)'],
            ['Kamera Utama',  '50 MP OIS + 8 MP Ultrawide + 2 MP Macro'],
            ['Kamera Depan',  '16 MP'],
            ['Baterai',       '5000 mAh, 120W HyperCharge (penuh dalam 19 menit)'],
            ['OS',            'Android 14, Xiaomi HyperOS'],
            ['Pendingin',     'LiquidCool Technology 4.0 dengan Iceloop'],
            ['Fitur Tambahan','NFC, Dual Speakers Dolby Atmos, Wi-Fi 6, Bluetooth 5.3'],
            ['Dimensi',       '160.9 × 75 × 8.21 mm'],
            ['Berat',         '209 gram'],
        ],

        'POCO M6 Pro' => [
            ['Layar',         '6.67 inci Flow AMOLED FHD+, 120Hz'],
            ['Chipset',       'MediaTek Helio G99-Ultra (6 nm)'],
            ['Kamera Utama',  '64 MP OIS + 8 MP Ultrawide + 2 MP Macro'],
            ['Kamera Depan',  '16 MP'],
            ['Baterai',       '5000 mAh, 67W Turbo Charging'],
            ['OS',            'Android 14, Xiaomi HyperOS'],
            ['Fitur Tambahan','NFC, IR Blaster, Dual Speakers, Jack Audio 3.5mm'],
            ['Dimensi',       '161.1 × 75 × 8 mm'],
            ['Berat',         '179 gram'],
        ],

        'OPPO Find X7 Ultra' => [
            ['Layar',         '6.82 inci BOE AMOLED LTPO 2K, 120Hz, 2800×1260 piksel'],
            ['Chipset',       'Qualcomm Snapdragon 8 Gen 3 (4 nm)'],
            ['Kamera Utama',  'Quad 50 MP — Hasselblad Natural Colour Calibration'],
            ['Kamera Depan',  '32 MP'],
            ['Baterai',       '5000 mAh, 100W SUPERVOOC, 50W Air VOOC Wireless'],
            ['OS',            'Android 14, ColorOS 14'],
            ['Ketahanan',     'IP68 tahan air dan debu'],
            ['Fitur Tambahan','NFC, Stereo Speakers, Satellite Communication, Wi-Fi 7'],
            ['Dimensi',       '164.3 × 76.2 × 9.5 mm'],
            ['Berat',         '221 gram'],
        ],

        'OPPO Reno 12 Pro' => [
            ['Layar',         '6.7 inci AMOLED FHD+, 120Hz, Ceramic Shield'],
            ['Chipset',       'MediaTek Dimensity 9200+ (4 nm)'],
            ['Kamera Utama',  '50 MP OIS + 50 MP Telephoto 2x + 8 MP Ultrawide'],
            ['Kamera Depan',  '50 MP Sony LYT-600'],
            ['Baterai',       '5000 mAh, 80W SUPERVOOC'],
            ['OS',            'Android 14, ColorOS 14.1'],
            ['Ketahanan',     'IP65 tahan air dan debu'],
            ['Fitur Tambahan','NFC, AI Eraser, AI Portrait, Dual Speakers'],
            ['Dimensi',       '161.5 × 74.8 × 8.2 mm'],
            ['Berat',         '185 gram'],
        ],

        'vivo X100 Pro' => [
            ['Layar',         '6.78 inci LTPO AMOLED, 120Hz, 2800×1260 piksel'],
            ['Chipset',       'MediaTek Dimensity 9300 (4 nm)'],
            ['Kamera Utama',  '50 MP OIS + 50 MP Periscope ZEISS 4.3x + 50 MP Ultrawide'],
            ['Kamera Depan',  '32 MP'],
            ['Baterai',       '5400 mAh, 120W FlashCharge, 50W Wireless'],
            ['OS',            'Android 14, Funtouch OS 14 / OriginOS 4'],
            ['Ketahanan',     'IP68 tahan air'],
            ['Fitur Tambahan','NFC, V3+ Imaging Chip, Eye Tracking AF'],
            ['Dimensi',       '164.07 × 75.26 × 9.5 mm'],
            ['Berat',         '221 gram'],
        ],

        'vivo Y200t' => [
            ['Layar',         '6.67 inci FHD+ AMOLED, 120Hz'],
            ['Chipset',       'Qualcomm Snapdragon 4 Gen 2 (4 nm)'],
            ['Kamera Utama',  '50 MP OIS + 2 MP Bokeh'],
            ['Kamera Depan',  '8 MP'],
            ['Baterai',       '5000 mAh, 44W FlashCharge'],
            ['OS',            'Android 14, Funtouch OS 14'],
            ['Ketahanan',     'IP54 tahan debu dan percikan air'],
            ['Fitur Tambahan','NFC, Dual SIM 5G, Quick Share'],
            ['Dimensi',       '164.26 × 75.63 × 7.69 mm'],
            ['Berat',         '187 gram'],
        ],

        'Samsung Galaxy S24 Ultra' => [
            ['Layar',         '6.8 inci Dynamic AMOLED 2X, 120Hz LTPO, QHD+, Corning Gorilla Armor'],
            ['Chipset',       'Qualcomm Snapdragon 8 Gen 3 for Galaxy (4 nm)'],
            ['Kamera Utama',  '200 MP OIS + 50 MP Periscope 5× + 10 MP Telephoto 3× + 12 MP Ultrawide'],
            ['Kamera Depan',  '12 MP'],
            ['Baterai',       '5000 mAh, 45W Fast Charging'],
            ['OS',            'Android 14, One UI 6.1'],
            ['Ketahanan',     'IP68 tahan air dan debu'],
            ['Fitur Tambahan','S-Pen terintegrasi, Galaxy AI, NFC, Wi-Fi 7, UWB'],
            ['Dimensi',       '162.3 × 79 × 8.6 mm'],
            ['Berat',         '232 gram'],
        ],

        'Samsung Galaxy A55 5G' => [
            ['Layar',         '6.6 inci Super AMOLED FHD+, 120Hz, HDR10+'],
            ['Chipset',       'Samsung Exynos 1480 dengan GPU AMD Xclipse 530'],
            ['Kamera Utama',  '50 MP OIS + 12 MP Ultrawide + 5 MP Macro'],
            ['Kamera Depan',  '32 MP'],
            ['Baterai',       '5000 mAh, 25W Fast Charging'],
            ['OS',            'Android 14, One UI 6.1'],
            ['Ketahanan',     'IP67 tahan air hingga 1 meter selama 30 menit'],
            ['Fitur Tambahan','Samsung Knox Vault, NFC, Wi-Fi 6, Bluetooth 5.3'],
            ['Dimensi',       '161.1 × 77.4 × 8.2 mm'],
            ['Berat',         '213 gram'],
        ],

        'Realme GT 6' => [
            ['Layar',         '6.78 inci 8T LTPO AMOLED, 120Hz, 6000 nits peak brightness'],
            ['Chipset',       'Qualcomm Snapdragon 8s Gen 3 (4 nm)'],
            ['Kamera Utama',  '50 MP Sony LYT-808 OIS + 50 MP Telephoto 2× + 8 MP Ultrawide'],
            ['Kamera Depan',  '32 MP Sony IMX882 AF'],
            ['Baterai',       '5500 mAh, 120W SUPERVOOC (50% dalam 10 menit)'],
            ['OS',            'Android 14, Realme UI 5.0'],
            ['Pendingin',     'Dual VC Cooling System'],
            ['Fitur Tambahan','NFC, Stereo Speakers, Geek Power Tuning, Wi-Fi 7'],
            ['Dimensi',       '161.7 × 74.7 × 8.9 mm'],
            ['Berat',         '199 gram'],
        ],

        'Realme C67' => [
            ['Layar',         '6.72 inci FHD+ IPS LCD, 90Hz'],
            ['Chipset',       'Qualcomm Snapdragon 685 (6 nm)'],
            ['Kamera Utama',  '108 MP 3× In-sensor Zoom + 2 MP Depth'],
            ['Kamera Depan',  '8 MP'],
            ['Baterai',       '5000 mAh, 33W SUPERVOOC'],
            ['OS',            'Android 14, Realme UI 5.0'],
            ['Ketahanan',     'IP54 tahan percikan air dan debu'],
            ['Fitur Tambahan','Mini Capsule 2.0, Stereo Speakers, Dual SIM'],
            ['Dimensi',       '165.6 × 76.1 × 7.59 mm (tertipis di kelasnya)'],
            ['Berat',         '185 gram'],
        ],
    ];

    public function run(): void
    {
        foreach ($this->data as $namaProduk => $speksArray) {
            $produk = Produk::where('nama', $namaProduk)->first();

            if (! $produk) {
                $this->command->warn("Produk '{$namaProduk}' tidak ditemukan, lewati.");
                continue;
            }

            // Hindari duplikat saat seeder dijalankan ulang
            if ($produk->spesifikasi()->count() > 0) {
                continue;
            }

            foreach ($speksArray as $urutan => [$namaSpek, $nilaiSpek]) {
                SpesifikasiProduk::create([
                    'produk_id'  => $produk->id,
                    'nama_spek'  => $namaSpek,
                    'nilai_spek' => $nilaiSpek,
                    'urutan'     => $urutan,
                ]);
            }

            $this->command->line("  ✓ Spesifikasi untuk '{$namaProduk}' ditambahkan.");
        }
    }
}
