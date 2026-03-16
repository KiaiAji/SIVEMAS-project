<?php

namespace Database\Seeders;

use App\Models\MediaMassa;
use App\Models\DokumenVerifikasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class MediaMassaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bersihkan database lama agar ID mulai dari 1 dan tidak ada duplikat user
        Schema::disableForeignKeyConstraints();
        User::truncate();
        MediaMassa::truncate();
        DokumenVerifikasi::truncate();
        Schema::enableForeignKeyConstraints();

        // 2. Buat User Admin Utama
        User::create([
            'name' => 'admin',
            'email' => 'admin@sivemas.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // 3. Gabungan Seluruh Data Media (Online, Cetak, Elektronik)
        $allMedia = [
            // --- MEDIA ONLINE (47 DATA) ---
            ['nama_perusahaan' => 'PT. Tribun Digital Online', 'nama' => 'Tribunnews.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Erika Oktaviani', 'alamat' => 'Jl. Palmerah Selatan Tanah Abang', 'telp' => '082371895338', 'link_media' => 'https://tribunnews.com'],
            ['nama_perusahaan' => 'PT. Bintang Nusantara Group', 'nama' => 'Beritarafflesia.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Apriansyah', 'alamat' => 'Jl. Merapi Ujung No. 06 Panorama', 'telp' => '081278566886', 'link_media' => 'https://beritarafflesia.com'],
            ['nama_perusahaan' => 'PT. Bintang Kurnia Media', 'nama' => 'narasiberita.co.id', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Evin Kurnia', 'alamat' => 'Jl. Merapi Ujung No. 06 Panorama', 'telp' => '081279011177', 'link_media' => 'https://narasiberita.co.id'],
            ['nama_perusahaan' => 'PT. Rakyat Independen Media', 'nama' => 'repoeblik.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Zacky Antoni', 'alamat' => 'Perumahan TR Blok G22 Kab. Bengkulu Tengah', 'telp' => '081272099276', 'link_media' => 'https://repoeblik.com'],
            ['nama_perusahaan' => 'PT. Peristiwa Nusantara Sejahtera', 'nama' => 'Nusantara.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Indra Syahputra', 'alamat' => 'Jl. Pariwisata Kel Anggut Dalam', 'telp' => '085269882560', 'link_media' => 'https://nusantara.com'],
            ['nama_perusahaan' => 'PT. ECW Realita Karya', 'nama' => 'realitakini.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Reka Fitri', 'alamat' => 'Jl. Pariwisata Kel Anggut Dalam', 'telp' => '-', 'link_media' => 'https://realitakini.com'],
            ['nama_perusahaan' => 'PT. Media Online Newsikal', 'nama' => 'newsikal.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Kartono Hadi', 'alamat' => 'Jl. Sukajadi No 020 Kel. Penurunan', 'telp' => '083876293890', 'link_media' => 'https://newsikal.com'],
            ['nama_perusahaan' => 'PT. Media Ridho Rizky', 'nama' => 'beritaterbit.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Wulan Ayu Fajrianti', 'alamat' => 'Jl. Kalibrantas No. 02 Padang Harapan', 'telp' => '085268595999', 'link_media' => 'https://beritaterbit.com'],
            ['nama_perusahaan' => 'PT. Media Solusi Berita', 'nama' => 'solusi-news.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Tasya Ameilia', 'alamat' => 'Jl. Kalibrantas No. 02 Padang Harapan', 'telp' => '085335353584', 'link_media' => 'https://solusi-news.com'],
            ['nama_perusahaan' => 'PT. Pena Rafflesia Bengkulu Online', 'nama' => 'Penarafflesia.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Oki Purnawan', 'alamat' => 'Perum Alfatindo Blok D No. 22 Sukarami', 'telp' => '085268416355', 'link_media' => 'https://penarafflesia.com'],
            ['nama_perusahaan' => 'PT. Sekundang Media Siber', 'nama' => 'beritakita1.click', 'jenis_media' => 'Online', 'nama_pimpinan' => 'SY. Sofian Efendi', 'alamat' => 'Jl. Kalibrantas No. 02 Padang Harapan', 'telp' => '082324242473', 'link_media' => 'https://beritakita1.click'],
            ['nama_perusahaan' => 'PT. Jurnal Bengkulu Online', 'nama' => 'jurnalbengkulu.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Ali Musafiin', 'alamat' => 'Jl. Kapuas I Blok D12', 'telp' => '082282577700', 'link_media' => 'https://jurnalbengkulu.com'],
            ['nama_perusahaan' => 'PT. Media Tuntas Online', 'nama' => 'TuntasOnline.id', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Repi Putra', 'alamat' => 'Jl. Raflesia No. 184 Nusa Indah Kota Bengkulu', 'telp' => '085357905841', 'link_media' => 'https://tuntasonline.id'],
            ['nama_perusahaan' => 'PT. Media Bersama Rakyat', 'nama' => 'Rakyat.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Rahmad Ramadhan', 'alamat' => 'Jl. Depati Payung Negara Kec. Selebar', 'telp' => '082371693320', 'link_media' => 'https://rakyat.com'],
            ['nama_perusahaan' => 'PT. Kabar Nusantara Online', 'nama' => 'nusantaraterkini.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Feri Sapran Edi w', 'alamat' => 'Jl. Mawar No.02 Kel. Nusa Indah', 'telp' => '082282733432', 'link_media' => 'https://nusantaraterkini.com'],
            ['nama_perusahaan' => 'PT. Garuda Journalism Bengkulu', 'nama' => 'garudadaily.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Donni Supardi', 'alamat' => 'Jl. A.Karim No.23 Kebun Kenanga', 'telp' => '082280099789', 'link_media' => 'https://garudadaily.com'],
            ['nama_perusahaan' => 'PT. Bengkulu Media Siber', 'nama' => 'bengkulutoday.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Wibowo Susilo', 'alamat' => 'Graha Siber Ruko Lt. 12 Tanah Patah', 'telp' => '08117327999', 'link_media' => 'https://bengkulutoday.com'],
            ['nama_perusahaan' => 'PT. Media Akurasi Ewarta', 'nama' => 'ewarta.co', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Tugiran', 'alamat' => 'Jl. Merawan 7 Blok 19 Sawah Lebar', 'telp' => '085366947777', 'link_media' => 'https://ewarta.co'],
            ['nama_perusahaan' => 'PT. Media Ridho Rizky', 'nama' => 'beritaterbit.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Wulan Ayu Fajrianti', 'alamat' => 'Jl. Kalibrantas No. 02 Padang Harapan', 'telp' => '085268595999', 'link_media' => 'https://beritaterbit.com'],
            ['nama_perusahaan' => 'PT. Realita Media Jaya', 'nama' => 'realitapost.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Dian Marfani', 'alamat' => 'Jl. M. Hasan RT 004 RW. 002', 'telp' => '082376262373', 'link_media' => 'https://realitapost.com'],
            ['nama_perusahaan' => 'PT. Interaktif Media Siber', 'nama' => 'Bengkuluninteraktif.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Riki Susanto', 'alamat' => 'Jl. Putri Gading Cempaka', 'telp' => '085268724987', 'link_media' => 'https://bengkuluninteraktif.com'],
            ['nama_perusahaan' => 'PT. Media Bersama Rakyat', 'nama' => 'Rakyat.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Rahmad Ramadhan', 'alamat' => 'Jl. Depati Payung Negara Kec. Selebar', 'telp' => '082371693320', 'link_media' => 'https://rakyat.com'],
            ['nama_perusahaan' => 'PT. Media Jurnalis Jaya', 'nama' => 'Jurnalisbengkulu.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Ujang Martin AP', 'alamat' => 'Jl. Telaga Dewa RT. 50 RW. 04 Pagar Dewa', 'telp' => '082377023260', 'link_media' => 'https://jurnalisbengkulu.com'],
            ['nama_perusahaan' => 'PT. Interaktif Media Siber', 'nama' => 'bengkuluninteraktif.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Riki Susanto', 'alamat' => 'Jl. Putri Gading Cempaka No. 18 Kel. Penurunan', 'telp' => '085268724987', 'link_media' => 'https://bengkuluninteraktif.com'],
            ['nama_perusahaan' => 'PT. Media Mitra Cyber', 'nama' => 'mitratoday.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Tetti Prianti Limbong', 'alamat' => 'Jl. WR. Supratman Kel. Bentiring', 'telp' => '081278307808', 'link_media' => 'https://mitratoday.com'],
            ['nama_perusahaan' => 'PT. Rizki Arya Media', 'nama' => 'tintabangsa.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Ahmad Junaidi', 'alamat' => 'Jl. Jaya Makmur 1 RT.018 RW.006 Betungan', 'telp' => '082384389083', 'link_media' => 'https://tintabangsa.com'],
            ['nama_perusahaan' => 'PT. Bengkulu News Online', 'nama' => 'bengkulunews.co.id', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Alwin Feraro', 'alamat' => 'Jl. Musium Raya No.07 Kota Bengkulu', 'telp' => '085764468807', 'link_media' => 'https://bengkulunews.co.id'],
            ['nama_perusahaan' => 'PT. Duta Metro.com', 'nama' => 'dutametro.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Mairizal', 'alamat' => 'Jl. Pariwisata Kel Anggut Dalam', 'telp' => '085364293616', 'link_media' => 'https://dutametro.com'],
            ['nama_perusahaan' => 'PT. Nenemo Idzaa Media', 'nama' => 'Nenemonews.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Suwardi', 'alamat' => 'Jl. Pariwisata Kel Anggut Dalam', 'telp' => '085269883423', 'link_media' => 'https://nenemonews.com'],
            ['nama_perusahaan' => 'PT. Wahana Bintang Media', 'nama' => 'klikwarta.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Dina Puspita Sari', 'alamat' => 'Jl. Sepakat RT.20 RW.03 Kel. Sawah Lebar', 'telp' => '085377688284', 'link_media' => 'https://klikwarta.com'],
            ['nama_perusahaan' => 'PT. Media Jejak Keadilan', 'nama' => 'jejakkeadilan.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Yoga Arbiansa', 'alamat' => 'Jl. Perum Bumi Nusa Sejahtera Sukarami', 'telp' => '082353153098', 'link_media' => 'https://jejakkeadilan.com'],
            ['nama_perusahaan' => 'PT. Benderang Media Menjulang', 'nama' => 'detaknusantaranews.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Ermi Yanti', 'alamat' => 'Jl. Kinibalu No. 36 Padang Jati', 'telp' => '081368195876', 'link_media' => 'https://detaknusantaranews.com'],
            ['nama_perusahaan' => 'PT. Bengkulu Network Mediatama', 'nama' => 'Bengkulunetwork.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Rio Nur Setiyadi', 'alamat' => 'Jl. Merawan Estate Blok E Sawah Lebar', 'telp' => '085268448019', 'link_media' => 'https://bengkulunetwork.com'],
            ['nama_perusahaan' => 'PT. Iko Bengkulu Mediatama', 'nama' => 'ikobengkulu.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Dedi Setiawan', 'alamat' => 'Jl. Merawan Estate Perumahan Sakinah', 'telp' => '085268448019', 'link_media' => 'https://ikobengkulu.com'],
            ['nama_perusahaan' => 'PT. Media Ternama Jaya', 'nama' => 'nuansabengkulu.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Eko Ririn Sabirin', 'alamat' => 'Jl. Mayor Salim Batu Bara', 'telp' => '082279723253', 'link_media' => 'https://nuansabengkulu.com'],
            ['nama_perusahaan' => 'Perum LKBN Antara', 'nama' => 'antarabengkulu.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Anom Prihantoro', 'alamat' => 'Jl. Pembangunan No.3 Padang Harapan', 'telp' => '08128888905', 'link_media' => 'https://antarabengkulu.com'],
            ['nama_perusahaan' => 'PT. Tribun Digital Bengkulu', 'nama' => 'Tribunbengkulu.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Komi Kendy', 'alamat' => 'Jalan Padang Jati Kota Bengkulu', 'telp' => '082371895338', 'link_media' => 'https://tribunbengkulu.com'],
            ['nama_perusahaan' => 'PT. Realita Media Jaya', 'nama' => 'realitapost.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Gustri Handayani', 'alamat' => 'Jl. M. Hasan Kel. Pasar Baru', 'telp' => '082376262373', 'link_media' => 'https://realitapost.com'],
            ['nama_perusahaan' => 'PT. Media Pusaran Mandiri', 'nama' => 'pusaranupdate.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Mardiansa', 'alamat' => 'Jl. Danau RT 1 RW 1 Dusun Besar', 'telp' => '085266768935', 'link_media' => 'https://pusaranupdate.com'],
            ['nama_perusahaan' => 'PT. Satu Juang Abadi', 'nama' => 'Satujuang.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Patri Rahmat Hidayat', 'alamat' => 'Jl. DP. Negara 3 No.31 Pagar Dewa', 'telp' => '08136090789', 'link_media' => 'https://satujuang.com'],
            ['nama_perusahaan' => 'PT. Media Loren Bersinar', 'nama' => 'sinarfakta.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Fitra Sunandar', 'alamat' => 'Jl. Pepaya Bumi Ayu', 'telp' => '081368594774', 'link_media' => 'https://sinarfakta.com'],
            ['nama_perusahaan' => 'PT. Cakrawala Media Informasi', 'nama' => 'sumaterapost.co', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Elkana Rio Adil', 'alamat' => 'Jl. Seruni No.59 Tanah Patah', 'telp' => '-', 'link_media' => 'https://sumaterapost.co'],
            ['nama_perusahaan' => 'PT. Gebrak Media Indonesia', 'nama' => 'gebraknews.co.id', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Iskandar Herli', 'alamat' => 'Jl. Pariwisata Kel Anggut Dalam', 'telp' => '-', 'link_media' => 'https://gebraknews.co.id'],
            ['nama_perusahaan' => 'PT. Ayu Novlin Bersaudara', 'nama' => 'infokrpri.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Nur Aina', 'alamat' => 'Jl. Pariwisata Kel Anggut Dalam', 'telp' => '081274460196', 'link_media' => 'https://infokrpri.com'],
            ['nama_perusahaan' => 'PT. Media Akurasi Ewarta Jaya', 'nama' => 'ewarta.co', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Tugiran', 'alamat' => 'Jl. Merawan 7 Sawah Lebar', 'telp' => '085366947777', 'link_media' => 'https://ewarta.co'],
            ['nama_perusahaan' => 'PT. Indarmen Syukur Bengkulu Media Group', 'nama' => 'ISBCenter.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Indarmen', 'alamat' => 'Jl. Perum Green View Kel. Betungan Kec. Selebar', 'telp' => '082181771062', 'link_media' => 'https://isbcenter.com'],
            ['nama_perusahaan' => 'PT. Berita Merdeka Mandiri', 'nama' => 'Beritamerdekaonline.com', 'jenis_media' => 'Online', 'nama_pimpinan' => 'Musda Mori Mudun', 'alamat' => 'Jl. Gang Remaja No.38 Kepahiang', 'telp' => '085758562451', 'link_media' => 'https://beritamerdekaonline.com'],

            // --- MEDIA CETAK (2 DATA) ---
            ['nama_perusahaan' => 'PT. Semarak Bengkulu Permai', 'nama' => 'Rakyat Bengkulu (RB)', 'jenis_media' => 'Cetak', 'nama_pimpinan' => 'Patris Muwardi', 'alamat' => 'Jl. P. Natadirja No.69 KM 6,5', 'telp' => '085367061074', 'link_media' => '-'],
            ['nama_perusahaan' => 'PT. Wahana Semesta Radar Utara', 'nama' => 'Radar Utara', 'jenis_media' => 'Cetak', 'nama_pimpinan' => 'Ependi', 'alamat' => 'Jl. Hatta No.007 B Rama Agung, Argamakmur', 'telp' => '08117360908', 'link_media' => '-'],

            // --- MEDIA ELEKTRONIK (3 DATA) ---
            ['nama_perusahaan' => 'LPP TVRI', 'nama' => 'TVRI Bengkulu', 'jenis_media' => 'Elektronik', 'nama_pimpinan' => 'Suryadi, S.Sos', 'alamat' => 'Jl. Basuki Rahmad No 05 Sawah Lebar Baru', 'telp' => '081271657547', 'link_media' => '-'],
            ['nama_perusahaan' => 'LP RRI', 'nama' => 'RRI', 'jenis_media' => 'Elektronik', 'nama_pimpinan' => 'Rozani, S.E', 'alamat' => 'Jl. Padang Jati Kota Bengkulu', 'telp' => '081906345132', 'link_media' => '-'],
            ['nama_perusahaan' => 'PT. Wahana Semesta Bengkulu Televisi', 'nama' => 'RBTV', 'jenis_media' => 'Elektronik', 'nama_pimpinan' => 'Tasron', 'alamat' => 'Jl. P. Natadija No. 69', 'telp' => '083177578629', 'link_media' => '-'],
        ];

        // 4. Eksekusi Input Data Media & Dokumen Checklist (11 Item)
        foreach ($allMedia as $item) {
            $media = MediaMassa::create(array_merge($item, ['periode' => '2026']));

            $docs = [
                'Terdaftar dan Terverifikasi Dewan Pers',
                'Penanggung Jawab Media & Redaksi Berkompetensi Wartawan Utama',
                'Memiliki Kantor Perwakilan di Provinsi/Kota/Kabupaten',
                'Akte Pendirian Perusahaan (Berbadan Hukum PT)',
                'Keputusan Menkumham tentang Pengesahan Badan Hukum',
                'Nomor Induk Berusaha (NIB)',
                'NPWP Perusahaan',
                'Sertifikat BPJS Ketenagakerjaan',
                'Daftar Gaji Karyawan/Wartawan',
                'Struktur Organisasi Perusahaan',
                'Surat Kuasa (Jika dikuasakan)'
            ];

            foreach ($docs as $doc) {
                $media->dokumen()->create([
                    'nama_dokumen' => $doc,
                    'status' => 'tidak'
                ]);
            }
        }
    }
}