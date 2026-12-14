<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiganaInformationSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $gempaId = DB::table('disaster_categories')->whereRaw("LOWER(name) LIKE 'gempa%'")->value('id');
        $banjirId = DB::table('disaster_categories')->whereRaw("LOWER(name) = 'banjir'")->value('id');

        $tips = [
            // Banjir - Sebelum
            [
                'category_id' => $banjirId,
                'phase' => 'Sebelum',
                'title' => 'Amankan Dokumen Penting dan Barang Elektronik',
                'content' => 'Masukkan KTP, Kartu Keluarga, ijazah, sertifikat, dan dokumen berharga ke dalam map kedap air, lalu simpan di tempat tinggi atau dalam tas siaga. Pindahkan peralatan elektronik serta stopkontak lantai bawah ke posisi yang lebih aman.',
            ],
            [
                'category_id' => $banjirId,
                'phase' => 'Sebelum',
                'title' => 'Bersihkan Saluran Air dan Cek Panel Listrik',
                'content' => 'Rutin bersihkan selokan, talang atap, dan lubang drainase di sekitar rumah agar aliran air tidak tersumbat saat hujan deras. Pastikan seluruh anggota keluarga tahu letak sakelar utama (MCB) listrik dan cara mematikannya dengan aman.',
            ],
            [
                'category_id' => $banjirId,
                'phase' => 'Sebelum',
                'title' => 'Tentukan Titik Kumpul dan Rute Evakuasi Banjir',
                'content' => 'Kenali lokasi dataran tinggi atau posko evakuasi resmi terdekat melalui menu Peta di SIGANA. Sepakati titik kumpul keluarga dan simpan nomor darurat agar komunikasi tetap terjaga saat sinyal terganggu.',
            ],
            // Banjir - Saat
            [
                'category_id' => $banjirId,
                'phase' => 'Saat',
                'title' => 'Matikan Aliran Listrik (MCB) dan Lepas Regulator Gas',
                'content' => 'Segera matikan sakelar utama listrik begitu air mulai mendekati lantai rumah atau stopkontak untuk mencegah sengatan listrik dan korsleting. Lepaskan regulator tabung gas dan letakkan di tempat tinggi agar tidak hanyut.',
            ],
            [
                'category_id' => $banjirId,
                'phase' => 'Saat',
                'title' => 'Hindari Menerjang Arus Banjir dengan Jalan Kaki atau Kendaraan',
                'content' => 'Air setinggi 15–30 cm yang mengalir deras sudah cukup kuat menjatuhkan orang dewasa, dan air setinggi 50 cm dapat menghanyutkan kendaraan. Jangan memaksakan diri melintasi jalan tergenang karena lubang, selokan terbuka, atau kabel putus tidak terlihat.',
            ],
            [
                'category_id' => $banjirId,
                'phase' => 'Saat',
                'title' => 'Pantau Ketinggian Air dan Evakuasi Lebih Awal',
                'content' => 'Gunakan fitur Pantau Air SIGANA untuk memperkirakan tinggi genangan secara cepat. Jika air mencapai level Siaga (≥50 cm) atau terus naik cepat, segera evakuasi anak-anak, lansia, ibu hamil, dan penyandang disabilitas ke tempat aman.',
            ],
            // Banjir - Sesudah
            [
                'category_id' => $banjirId,
                'phase' => 'Sesudah',
                'title' => 'Waspadai Penyakit Pasca-Banjir dan Air Tercemar',
                'content' => 'Jangan mengonsumsi air sumur atau makanan yang sempat terendam banjir. Cuci tangan dengan sabun, gunakan air bersih/matang untuk minum, dan segera periksakan diri ke fasilitas kesehatan jika mengalami demam, diare, atau luka terbuka yang terkena air banjir.',
            ],
            [
                'category_id' => $banjirId,
                'phase' => 'Sesudah',
                'title' => 'Bersihkan Lumpur dengan Pelindung dan Waspadai Hewan Berbahaya',
                'content' => 'Gunakan sepatu bot karet dan sarung tangan saat membersihkan sisa lumpur. Periksa sudut rumah, lemari, dan tumpukan barang dengan hati-hati karena ular, kalajengking, atau hewan berbisa lainnya sering mencari tempat berlindung setelah banjir.',
            ],

            // Gempa Bumi - Sebelum
            [
                'category_id' => $gempaId,
                'phase' => 'Sebelum',
                'title' => 'Kenali Titik Aman di Dalam Ruangan dan Jalur Keluar',
                'content' => 'Identifikasi tempat berlindung yang kokoh di setiap ruangan (seperti di bawah meja kuat atau dekat kolom struktur jauh dari kaca). Pastikan pintu keluar, koridor, dan tangga tidak terhalang barang.',
            ],
            [
                'category_id' => $gempaId,
                'phase' => 'Sebelum',
                'title' => 'Simpan Peralatan Darurat di Tempat Mudah Dijangkau',
                'content' => 'Siapkan senter, baterai cadangan, peluit (untuk memberi sinyal jika terjebak), kotak P3K, sepatu tertutup dekat tempat tidur, serta air minum kemasan di lokasi yang mudah diraih dalam gelap.',
            ],
            [
                'category_id' => $gempaId,
                'phase' => 'Sebelum',
                'title' => 'Lakukan Simulasi Evakuasi Gempa Bersama Keluarga',
                'content' => 'Latih gerakan Merunduk, Berlindung, dan Bertahan (Drop, Cover, Hold On) bersama seluruh anggota keluarga secara berkala. Tentukan siapa yang membantu anak kecil atau lansia saat evakuasi.',
            ],
            // Gempa Bumi - Saat
            [
                'category_id' => $gempaId,
                'phase' => 'Saat',
                'title' => 'Jauhi Kaca, Lemari Tinggi, dan Jangan Gunakan Lift',
                'content' => 'Saat guncangan terjadi di dalam gedung, jauhi jendela kaca, rak buku, lampu gantung, dan dinding luar. Jangan berlari keluar menggunakan lift karena listrik dapat padam mendadak; gunakan tangga darurat setelah guncangan mereda.',
            ],
            [
                'category_id' => $gempaId,
                'phase' => 'Saat',
                'title' => 'Tindakan Aman Saat Gempa di Luar Ruangan atau Kendaraan',
                'content' => 'Jika berada di luar ruangan, cari area terbuka jauh dari bangunan, tiang listrik, baliho, dan pohon besar. Jika sedang berkendara, tepikan kendaraan secara perlahan di area terbuka (hindari jembatan dan terowongan) lalu tetap di dalam sampai guncangan berhenti.',
            ],
            [
                'category_id' => $gempaId,
                'phase' => 'Saat',
                'title' => 'Waspadai Potensi Tsunami di Wilayah Pesisir',
                'content' => 'Jika Anda berada dekat pantai dan merasakan gempa kuat atau berlangsung lebih dari 20 detik, segera menuju dataran tinggi tanpa menunggu pengumuman resmi atau air laut surut.',
            ],
            // Gempa Bumi - Sesudah
            [
                'category_id' => $gempaId,
                'phase' => 'Sesudah',
                'title' => 'Periksa Keretakan Bangunan Sebelum Masuk Kembali',
                'content' => 'Gunakan fitur Scan Kerusakan di SIGANA untuk pengamatan visual awal sebelum memasuki bangunan. Jika terlihat dinding retak besar, kolom miring, atau bagian atap runtuh, tetap di luar dan tunggu pemeriksaan petugas berwenang.',
            ],
            [
                'category_id' => $gempaId,
                'phase' => 'Sesudah',
                'title' => 'Matikan Gas dan Listrik Jika Tercium Bau Gas atau Kabel Rusak',
                'content' => 'Jangan menyalakan korek api, lilin, atau sakelar listrik jika mencium bau gas atau melihat kabel terkelupas. Tutup katup gas, matikan MCB utama dari area aman, lalu segera menjauh dan laporkan ke petugas.',
            ],

            // Panduan Umum
            [
                'category_id' => null,
                'phase' => 'Sebelum',
                'title' => 'Daftar Isi Wajib Tas Siaga Bencana (72 Jam)',
                'content' => 'Siapkan 1 tas tahan air berisi: air minum (minimal 3 liter/orang), makanan siap saji tahan lama, kotak P3K & obat pribadi, senter + baterai cadangan, power bank, peluit, masker, pakaian ganti, selimut tipis, uang tunai secukupnya, dan salinan dokumen penting.',
            ],
            [
                'category_id' => null,
                'phase' => 'Saat',
                'title' => 'Manfaatkan Fitur Kabar Keluarga dan Laporan SIGANA',
                'content' => 'Gunakan menu Kabar Keluarga di SIGANA untuk membagikan status aman atau butuh bantuan lewat tautan khusus kepada kerabat agar mereka tidak panik. Hindari menelepon terlalu lama agar jaringan seluler tetap tersedia untuk panggilan darurat.',
            ],
            [
                'category_id' => null,
                'phase' => 'Sesudah',
                'title' => 'Pertolongan Pertama Luka Ringan dan Dukungan Psikologis',
                'content' => 'Bersihkan luka kecil dengan air bersih dan antiseptik, lalu tutup dengan perban steril. Tenangkan anak-anak dan lansia dengan informasi yang jujur dan tenang, serta hindari menyebarkan berita hoaks yang memicu kepanikan.',
            ],
        ];

        foreach ($tips as $tip) {
            DB::table('mitigations')->updateOrInsert(
                [
                    'category_id' => $tip['category_id'],
                    'phase' => $tip['phase'],
                    'title' => $tip['title'],
                ],
                [
                    'content' => $tip['content'],
                    'image' => null,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        $contacts = [
            [
                'name' => 'Gangguan Listrik & Kelistrikan Banjir',
                'agency' => 'PLN Contact Center',
                'phone' => '123',
                'address' => 'Nasional (24 Jam)',
                'description' => 'Laporkan tiang listrik miring, kabel putus, atau permintaan pemadaman listrik darurat saat banjir.',
            ],
            [
                'name' => 'Informasi Cuaca, Iklim & Gempa Bumi',
                'agency' => 'BMKG',
                'phone' => '196',
                'address' => 'Nasional (24 Jam)',
                'description' => 'Layanan informasi resmi prakiraan cuaca ekstrem, peringatan dini, dan pembaruan gempa bumi.',
            ],
            [
                'name' => 'Bantuan Kemanusiaan & Medis Darurat',
                'agency' => 'Palang Merah Indonesia (PMI)',
                'phone' => '021-7992325',
                'address' => 'Markas Pusat PMI, Jakarta',
                'description' => 'Koordinasi layanan ambulans, bantuan logistik darurat, dan pertolongan pertama kebencanaan.',
            ],
            [
                'name' => 'Informasi Lalu Lintas & Jalan Tol Terdampak',
                'agency' => 'Jasa Marga Call Center',
                'phone' => '14080',
                'address' => 'Nasional (24 Jam)',
                'description' => 'Cek kondisi genangan, pengalihan arus, atau bantuan derek darurat di ruas jalan tol.',
            ],
        ];

        foreach ($contacts as $contact) {
            DB::table('emergency_contacts')->updateOrInsert(
                ['phone' => $contact['phone'], 'name' => $contact['name']],
                [
                    'agency' => $contact['agency'],
                    'address' => $contact['address'],
                    'description' => $contact['description'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        $information = [
            [
                'title' => 'Mengenal SIGANA: Sistem Informasi Tanggap Bencana',
                'content' => "SIGANA adalah platform pemantauan dan kesiapsiagaan bencana yang berfokus pada kejadian banjir dan gempa bumi. Melalui SIGANA, masyarakat dapat memantau peta kejadian terverifikasi, mencari titik evakuasi resmi, memperkirakan ketinggian banjir melalui foto (Pantau Air), melakukan pengamatan awal kerusakan bangunan (Scan Kerusakan), serta mengirimkan status keselamatan kepada keluarga (Kabar Keluarga).\n\nSeluruh laporan bencana warga yang masuk diverifikasi oleh admin agar informasi di peta dan daftar kejadian tetap akurat dan dapat dipercaya.",
                'published_at' => $now->copy()->subDays(5),
            ],
            [
                'title' => 'Memahami Level Ketinggian Banjir di SIGANA',
                'content' => "Untuk membantu masyarakat mengambil keputusan cepat, fitur Pantau Air SIGANA mengelompokkan estimasi ketinggian genangan ke dalam 4 level bahaya:\n\n1. Tidak Berbahaya (< 20 cm): Genangan dangkal setinggi mata kaki. Masih bisa dilalui dengan hati-hati, namun tetap waspada jalan licin.\n2. Waspada (20–49 cm): Setinggi betis hingga bawah lutut. Berisiko membuat sepeda motor dan mobil rendah mogok; mulai amankan barang ke tempat tinggi.\n3. Siaga (50–99 cm): Setinggi lutut hingga pinggang. Tidak aman untuk kendaraan biasa, berisiko masuk rumah dan membawa arus; matikan listrik dan siapkan evakuasi.\n4. Berbahaya (≥ 100 cm): Di atas pinggang/dada. Akses lumpuh total dan berisiko tinggi terseret arus; segera evakuasi ke dataran tinggi dan hubungi 112.\n\nCatatan: Estimasi AI merupakan informasi awal; status siaga resmi tetap mengacu pada pengumuman BPBD setempat.",
                'published_at' => $now->copy()->subDays(4),
            ],
            [
                'title' => 'Panduan Lengkap Menyiapkan Tas Siaga Bencana Keluarga',
                'content' => "Tas Siaga Bencana (TSB) dirancang agar keluarga dapat bertahan secara mandiri selama minimal 72 jam (3 hari) pertama setelah bencana terjadi.\n\nChecklist isi utama:\n- Air minum kemasan (minimal 3 liter per orang) & makanan tahan lama siap santap.\n- Dokumen penting (KTP, KK, akta, BPJS, buku tabungan) dalam plastik/map kedap air.\n- Kotak P3K, obat rutin keluarga, masker, dan tisu basah/hand sanitizer.\n- Senter LED, baterai cadangan, power bank terisi penuh, dan peluit darurat.\n- Pakaian ganti, jas hujan/ponco, selimut tipis, serta uang tunai pecahan kecil.\n\nLetakkan tas di dekat pintu keluar rumah dan periksa masa kedaluwarsa makanan serta baterai setiap 6 bulan sekali.",
                'published_at' => $now->copy()->subDays(3),
            ],
            [
                'title' => 'Mengenal Skala Intensitas Gempa (MMI) dan Dampaknya',
                'content' => "Selain magnitudo, dampak gempa bumi di permukaan diukur dengan skala intensitas MMI (Modified Mercalli Intensity):\n\n- I–III MMI: Getaran lemah, dirasakan sebagian orang di dalam rumah, benda ringan bergoyang.\n- IV–V MMI: Dirasakan hampir semua orang, jendela/pintu berderik, benda tidak stabil dapat jatuh.\n- VI–VII MMI: Sulit berdiri, plester dinding retak, kerusakan ringan hingga sedang pada bangunan kurang kokoh.\n- VIII MMI ke atas: Kerusakan berat pada struktur bangunan, dinding atau atap berisiko runtuh.\n\nSetelah gempa kuat (≥ V MMI), segera keluar ke ruang terbuka setelah guncangan mereda dan waspadai gempa susulan.",
                'published_at' => $now->copy()->subDays(2),
            ],
            [
                'title' => 'Cara Melaporkan Bencana yang Akurat dan Bermanfaat',
                'content' => "Laporan warga sangat membantu mempercepat penyebaran informasi kepada masyarakat sekitar. Agar laporan cepat diverifikasi admin SIGANA:\n\n1. Ambil foto kondisi kejadian secara jelas dan aman (jangan membahayakan diri sendiri).\n2. Tuliskan nama lokasi selengkap mungkin (nama jalan, kelurahan/desa, kecamatan, kota/kabupaten).\n3. Cantumkan waktu kejadian yang sebenarnya dan deskripsi singkat kondisi lapangan (akses jalan, perkiraan tinggi air, atau dampak bangunan).\n4. Hindari mengirim informasi yang belum dipastikan kebenarannya atau foto lama dari kejadian lain.",
                'published_at' => $now->copy()->subDay(),
            ],
            [
                'title' => 'Menjaga Kesehatan dan Keselamatan di Pengungsian',
                'content' => "Saat berada di posko pengungsian atau pasca-banjir, risiko penyakit menular seperti diare, ISPA, leptospirosis, dan infeksi kulit meningkat.\n\nLangkah pencegahan utama:\n- Selalu minum air matang atau air kemasan tersegel.\n- Gunakan alas kaki tertutup saat berjalan di area becek atau berlumpur.\n- Cuci tangan dengan sabun sebelum makan dan setelah dari toilet.\n- Pastikan anak-anak, lansia, dan ibu hamil mendapat asupan gizi dan tempat istirahat yang kering.\n- Segera lapor ke posko kesehatan jika ada anggota keluarga yang demam tinggi, muntah, atau sesak napas.",
                'published_at' => $now,
            ],
        ];

        foreach ($information as $item) {
            DB::table('general_information')->updateOrInsert(
                ['title' => $item['title']],
                [
                    'content' => $item['content'],
                    'image' => null,
                    'published_at' => $item['published_at'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}
