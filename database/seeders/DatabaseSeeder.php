<?php

namespace Database\Seeders;

use App\Models\ModelKebun;
use App\Models\ModelUser;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
        ]);

        $admin = ModelUser::where('email', 'admin@smartkebun.id')->first();
        $petugas = ModelUser::where('email', 'petugas@smartkebun.id')->first();

        $dataSektor = [
            // Data Kebun: Sawit, Kelapa, Kakao, Teh, Kopi
            ['kode_wilayah' => 'KBN-SWT-01', 'nama_wilayah' => 'Blok Kebun Sawit 01', 'lokasi' => 'Kec. Galang, Deli Serdang', 'luas_hektar' => 24.50, 'komoditas' => 'Sawit', 'kategori' => 'Perkebunan', 'status' => 'Aktif', 'user_id' => $admin?->id, 'catatan' => 'Komoditas kebun sawit.'],
            ['kode_wilayah' => 'KBN-KLP-02', 'nama_wilayah' => 'Blok Kebun Kelapa 02', 'lokasi' => 'Kec. Pantai Labu, Deli Serdang', 'luas_hektar' => 15.00, 'komoditas' => 'Kelapa', 'kategori' => 'Perkebunan', 'status' => 'Panen', 'user_id' => $petugas?->id, 'catatan' => 'Komoditas kebun kelapa.'],
            ['kode_wilayah' => 'KBN-KKO-03', 'nama_wilayah' => 'Blok Kebun Kakao 03', 'lokasi' => 'Kec. Tanjung Morawa, Deli Serdang', 'luas_hektar' => 11.25, 'komoditas' => 'Kakao', 'kategori' => 'Perkebunan', 'status' => 'Aktif', 'user_id' => $petugas?->id, 'catatan' => 'Komoditas kebun kakao.'],
            ['kode_wilayah' => 'KBN-THE-04', 'nama_wilayah' => 'Blok Kebun Teh 04', 'lokasi' => 'Kec. Sibolangit, Deli Serdang', 'luas_hektar' => 9.80, 'komoditas' => 'Teh', 'kategori' => 'Perkebunan', 'status' => 'Aktif', 'user_id' => $admin?->id, 'catatan' => 'Komoditas kebun teh.'],
            ['kode_wilayah' => 'KBN-KPI-05', 'nama_wilayah' => 'Blok Kebun Kopi 05', 'lokasi' => 'Kec. Sibolangit, Deli Serdang', 'luas_hektar' => 8.60, 'komoditas' => 'Kopi', 'kategori' => 'Perkebunan', 'status' => 'Panen', 'user_id' => $petugas?->id, 'catatan' => 'Komoditas kebun kopi.'],

            // Data Pertanian: Padi, Gandum
            ['kode_wilayah' => 'PTN-PDI-01', 'nama_wilayah' => 'Lahan Pertanian Padi 01', 'lokasi' => 'Kec. Percut Sei Tuan, Deli Serdang', 'luas_hektar' => 18.00, 'komoditas' => 'Padi', 'kategori' => 'Pertanian', 'status' => 'Panen', 'user_id' => $petugas?->id, 'catatan' => 'Komoditas pertanian padi.'],
            ['kode_wilayah' => 'PTN-GDM-02', 'nama_wilayah' => 'Lahan Pertanian Gandum 02', 'lokasi' => 'Kec. Beringin, Deli Serdang', 'luas_hektar' => 7.40, 'komoditas' => 'Gandum', 'kategori' => 'Pertanian', 'status' => 'Masa Tanam', 'user_id' => $admin?->id, 'catatan' => 'Komoditas pertanian gandum.'],

            // Data Peternakan: Sapi, Lembu, Domba, Kambing
            ['kode_wilayah' => 'PTK-SPI-01', 'nama_wilayah' => 'Kawasan Ternak Sapi 01', 'lokasi' => 'Kec. Lubuk Pakam, Deli Serdang', 'luas_hektar' => 6.50, 'komoditas' => 'Sapi', 'kategori' => 'Peternakan', 'status' => 'Aktif', 'user_id' => $petugas?->id, 'catatan' => 'Komoditas peternakan sapi.'],
            ['kode_wilayah' => 'PTK-LMB-02', 'nama_wilayah' => 'Kawasan Ternak Lembu 02', 'lokasi' => 'Kec. Lubuk Pakam, Deli Serdang', 'luas_hektar' => 5.20, 'komoditas' => 'Lembu', 'kategori' => 'Peternakan', 'status' => 'Aktif', 'user_id' => $admin?->id, 'catatan' => 'Komoditas peternakan lembu.'],
            ['kode_wilayah' => 'PTK-DMB-03', 'nama_wilayah' => 'Kawasan Ternak Domba 03', 'lokasi' => 'Kec. Sunggal, Deli Serdang', 'luas_hektar' => 4.10, 'komoditas' => 'Domba', 'kategori' => 'Peternakan', 'status' => 'Aktif', 'user_id' => $petugas?->id, 'catatan' => 'Komoditas peternakan domba.'],
            ['kode_wilayah' => 'PTK-KMB-04', 'nama_wilayah' => 'Kawasan Ternak Kambing 04', 'lokasi' => 'Kec. Sunggal, Deli Serdang', 'luas_hektar' => 3.75, 'komoditas' => 'Kambing', 'kategori' => 'Peternakan', 'status' => 'Aktif', 'user_id' => $petugas?->id, 'catatan' => 'Komoditas peternakan kambing.'],
        ];

        foreach ($dataSektor as $item) {
            ModelKebun::updateOrCreate(
                ['kode_wilayah' => $item['kode_wilayah']],
                $item
            );
        }
    }
}