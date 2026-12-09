<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function parseDate(string $str): string
    {
        $bulan = [
            'Januari' => '01', 'Februari' => '02', 'Maret' => '03', 'April' => '04',
            'Mei' => '05', 'Juni' => '06', 'Juli' => '07', 'Agustus' => '08',
            'September' => '09', 'Oktober' => '10', 'November' => '11', 'Desember' => '12',
        ];
        preg_match('/(\d+)\s+(\w+)\s+(\d{4})/', trim($str), $m);
        $b = $bulan[$m[2]] ?? '01';
        return sprintf('%s-%s-%02d', $m[3], $b, (int) $m[1]);
    }

    private function parseTime(?string $t): ?string
    {
        if (!$t || $t === '-' || $t === '') return null;
        $t = str_replace(',', '.', trim($t));
        [$h, $m] = explode('.', $t . '.00');
        return sprintf('%02d:%02d:00', (int) $h, (int) $m);
    }

    public function up(): void
    {
        $now = now();

        // Peserta
        $peserta = [
            ['nama' => 'Fitri Stefani',           'kelas' => 'XI TPP2',    'departemen' => 'DSDI',  'tgl_mulai' => '2026-10-06', 'tgl_selesai' => '2026-12-31', 'pin' => '1234'],
            ['nama' => 'Ariqa Aflakhah Putri',     'kelas' => 'XII TPP 1',  'departemen' => 'BAUA',  'tgl_mulai' => '2026-08-26', 'tgl_selesai' => '2026-11-26', 'pin' => '2345'],
            ['nama' => 'Fatma Zumrothul Aisyaroh', 'kelas' => 'XII TPP 1',  'departemen' => 'DPPM',  'tgl_mulai' => '2026-08-26', 'tgl_selesai' => '2026-11-26', 'pin' => '3456'],
            ['nama' => 'Hanung Widya Pramesti',    'kelas' => 'XI TEI',     'departemen' => 'BAA',   'tgl_mulai' => '2026-10-05', 'tgl_selesai' => '2026-12-31', 'pin' => '4567'],
            ['nama' => 'Sabrina Khansa Prasetya',  'kelas' => 'XI TPP 1',   'departemen' => 'FEB',   'tgl_mulai' => '2026-10-05', 'tgl_selesai' => '2026-12-31', 'pin' => '5678'],
        ];

        foreach ($peserta as $p) {
            DB::table('magang_peserta')->insertOrIgnore(array_merge($p, [
                'sekolah'    => 'SMK Manbaul Ulum Kebomas',
                'aktif'      => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        $ids = DB::table('magang_peserta')->pluck('id', 'nama');

        // Normalisasi nama di CSV → nama di tabel
        $namaMap = [
            'fitri stefani'           => 'Fitri Stefani',
            'fitri  stefani'          => 'Fitri Stefani',
            'ariqa aflakhah putri'    => 'Ariqa Aflakhah Putri',
            'fatma zumrothul aisyaroh'=> 'Fatma Zumrothul Aisyaroh',
            'hanung widya pramesti'   => 'Hanung Widya Pramesti',
            'sabrina khansa prasetya' => 'Sabrina Khansa Prasetya',
        ];

        // Raw CSV data: [tanggal, nama, jam_masuk, jam_pulang, kegiatan]
        $rows = [
            ['2 Oktober 2026','Fatma Zumrothul Aisyaroh','','15.26','mendata artikel hki di sinta, men scan dokumen, membuat analisis biaya di exel'],
            ['15 Oktober 2026','Ariqa Aflakhah Putri','','15.20','scan dokumen, fotocopy dokumen, membantu mengambil barang permintaan habis pakai di gudang penyimpanan, membantu merefill gula dan kopi'],
            ['15 Oktober 2026','Fatma Zumrothul Aisyaroh','','15.25','mengurutkan dan merapikan dokumen sesuai nomer urut dan tanggal, memasukkan dokumen kedalam ordner, mengisi form penilaian hasil artikel'],
            ['15 Oktober 2026','Fitri Stefani','','15.11','merekap pengambilan kinerja tahunan pegawai UMG.'],
            ['16 Oktober 2026','Fitri Stefani','7.15','',''],
            ['19 Oktober 2026','Ariqa Aflakhah Putri','07.11','15.10','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, membantu merekap surat keluar & masuk, merekap surat keluhan sarpras, membantu staff bau merefill kopi & gula, mengantar stopkontak ke h1.02, mengantar paket dokumen, merekap paket dokumen ke excel.'],
            ['19 Oktober 2026','Fatma Zumrothul Aisyaroh','07.10','15.10','Men Scan dokumen HKI, Mendata link artikel program studi kkn'],
            ['19 Oktober 2026','Fitri Stefani','7.19','15.03','menata data penilaian kinerja'],
            ['19 Oktober 2026','Hanung Widya Pramesti','07.06','',''],
            ['19 Oktober 2026','Sabrina Khansa Prasetya','07.07','15.01','memberikan form ujian magang, print ba magang memberikan legalisir, memberikan ba skripsi dan buku panduan.'],
            ['20 Oktober 2026','Ariqa Aflakhah Putri','07.13','15.30','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, merekap surat keluhan sarpras, membantu staff bau merefill kopi & gula, mengantar paket dokumen, merekap paket dokumen ke excel, mengambil barang dari gudang untuk permintaan habis pakai, mencatat surat tugas driver, membantu scan dokumen.'],
            ['20 Oktober 2026','Fatma Zumrothul Aisyaroh','07.13','15.28','Men Scan dokumen, Mendata link laporan, hki, ttg, produk halal studi kkn, memasukkan nomor telp DPL, mendata nilai dan catatan artikel KKN'],
            ['20 Oktober 2026','Fitri Stefani','6.55','15.00','pemberkasan dan penyebaran undangan pelatihan sikap dasar profesional, merekap pengembalian kinerja tahunan pegawai UMG,dan pemilihan formulir sesuai nama.'],
            ['20 Oktober 2026','Hanung Widya Pramesti','07.07','',''],
            ['20 Oktober 2026','Sabrina Khansa Prasetya','07.07','15.00','memberikan form ujian magang, stampel legalisir ijazah dan transkrip,memberikan ba skripsi, memberikan kertar folio 260 lembar.'],
            ['21 Oktober 2026','Ariqa Aflakhah Putri','07.17','15.10','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, merekap surat keluhan sarpras, membantu staff baua untuk menata dokumen surat masuk, mengambilkan barang permintaan habis pakai digudang'],
            ['21 Oktober 2026','Fatma Zumrothul Aisyaroh','07.17','15.12','Men Scan dokumen study gender dan dokumen hki, membuat data LPJ study gender'],
            ['21 Oktober 2026','Fitri Stefani','7.12','',''],
            ['21 Oktober 2026','Hanung Widya Pramesti','07.09','',''],
            ['21 Oktober 2026','Sabrina Khansa Prasetya','07.11','15.01','memberikan form ujian magang, stampel legalisir ijazah dan transkrip,memberikan ba skripsi, memberikan kertar folio 260 lembar memberikan ba skripsi,mengantarkan surat ke lantai 7.'],
            ['22 Oktober 2026','Ariqa Aflakhah Putri','07.16','15.08','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, merekap surat keluhan sarpras, mengambilkan barang permintaan habis pakai digudang, mengantar paket dokumen & merekap paket dokumen tsb di excel.'],
            ['22 Oktober 2026','Fatma Zumrothul Aisyaroh','07.15','15.05','Men Scan dokumen, print dokumen, mengganti file pdf artikel kkn ke file word'],
            ['22 Oktober 2026','Fitri Stefani','7.12','15.00','merekap pengembalian kinerja tahunan pegawai UMG,dan menjaga daftar hadir meeting.'],
            ['22 Oktober 2026','Hanung Widya Pramesti','07.06','15.07','mendownload seleksi berkas khusus 99 mahasiswa dan mengubah rename scan transkrip angkatan 49 prodi (teknik industri, teknik informatika, kesehatan masyarakat, teknik kimia, pendidikan bahasa inggris, teknik elektro, psikologi, S2 bahasa inggris)'],
            ['22 Oktober 2026','Sabrina Khansa Prasetya','07.12','',''],
            ['23 Oktober 2026','Fitri Stefani','7.17','12.16','menjaga daftar hadir pelatihan sikap dasar profesional'],
            ['23 Oktober 2026','Hanung Widya Pramesti','07.18','12.14','mendownload seleksi berkas khusus 99 mahasiswa prodi pendidikan islam anak usia dini'],
            ['26 Oktober 2026','Ariqa Aflakhah Putri','07.19','15.10','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, merekap surat keluhan sarpras, mengambilkan barang permintaan habis pakai digudang, menginput surat keluar & masuk lalu memasukkan ke ordner, membantu staff baua merefill kopi dan gula untuk security'],
            ['26 Oktober 2026','Fitri Stefani','7.15','15.05','merekap pengembalian kinerja tahunan pegawai UMG,dan pemilihan formulir sesuai nama, pemberkasan kontrak kerja.'],
            ['26 Oktober 2026','Hanung Widya Pramesti','07.07','15.08','mengubah rename scan SKPI prodi (agribisnis, agroteknologi, akuntansi, budidaya perikanan, hukum, manajemen, teknik elektro) dan merekap data mahasiswa aktif & non aktif berdasar sistem siakad'],
            ['26 Oktober 2026','Sabrina Khansa Prasetya','07.15','15.01','memberikan form ujian magang, memberikan kertas folio, mengantarkan surat ke lantai 5, men scan Lpj keuangan Akutansi dan Kwu.'],
            ['27 Oktober 2026','Ariqa Aflakhah Putri','07.22','',''],
            ['27 Oktober 2026','Fitri Stefani','7.11','15.01','merekap pengembalian kinerja tahunan pegawai UMG,dan pemilihan formulir sesuai nama, pemberkasan pelatihan.'],
            ['27 Oktober 2026','Hanung Widya Pramesti','07.07','',''],
            ['27 Oktober 2026','Sabrina Khansa Prasetya','07.05','15.01','memberikan form ujian magang, memberikan kertas folio, mengantarkan surat ke lantai 5.'],
            ['28 Oktober 2026','Ariqa Aflakhah Putri','07.35','15.08','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, merekap surat keluhan sarpras, mengambilkan barang permintaan habis pakai digudang penyimpanan, membantu staff bau untuk scan dokumen, membantu staff bau untuk fotocopy dokumen, mengantarkan dokumen ke lantai 7.'],
            ['28 Oktober 2026','Fatma Zumrothul Aisyaroh','','15.07','Men Scan dokumen, menempel materai'],
            ['28 Oktober 2026','Fitri Stefani','7.09','15.01','merekap pengembalian kinerja tahunan pegawai UMG,dan pemilihan formulir sesuai nama, mengantar surat pembalasan data, mengantar formulir kinerja tahunan pegawai UMG.'],
            ['28 Oktober 2026','Hanung Widya Pramesti','07.05','15.05','mengubah rename scan SKPI prodi (ilmu keperawatan & kebidanan, ilmu gizi, industri, PBI, kebidanan, teknik industri, teknik informatika) dan memasukkan laporan data maba aktif dan lulus berdasarkan feeder di excel'],
            ['28 Oktober 2026','Sabrina Khansa Prasetya','07.12','15.03','memberikan form ujian magang, memberikan kertas folio, mengantarkan berkas ke lantai 3.'],
            ['29 Oktober 2026','Ariqa Aflakhah Putri','07.20','15.25','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, menulis surat disposisi, mengambilkan barang permintaan habis pakai digudang penyimpanan, menginput surat keluar & masuk lalu memasukkan ke ordner, merekap perlengkapan yg ada di lab Kampus'],
            ['29 Oktober 2026','Fatma Zumrothul Aisyaroh','','15.10','mendownload dan mendata link artikel kkn di spreadsheets'],
            ['29 Oktober 2026','Fitri Stefani','7.12','15.03','merekap pengembalian kinerja tahunan pegawai UMG,dan pemilihan formulir sesuai nama, mengantar surat kesepakatan kerja ke unit\' tertentu.'],
            ['29 Oktober 2026','Hanung Widya Pramesti','07.11','15.04','mengubah rename scan SKPI prodi (kesehatan masyarakat, psikologi, teknik elektro, pendidikan matematika, S2 b inggris, teknik mesin, kewirausahaan, sistem informasi) dan memahami isi buku tentang microsoft office serta mengerjakan latihan soalnya di word (memahami multilevel list & drop cap)'],
            ['29 Oktober 2026','Sabrina Khansa Prasetya','07.11','15.22','memberikan form ujian magang, memberikan kertas folio, mengambil barang ke lantai 3, mengantarkan barang ke lantai 8, men scan surat pengantar dan pai, mengantar berkas ke lantai 5, stampel legalisir ijazah.'],
            ['2 November 2026','Ariqa Aflakhah Putri','','15.26','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengambilkan barang permintaan habis pakai digudang penyimpanan, merekap perlengkapan yg ada di lab Kampus, merekap surat keluhan sarpras, merekap dan mengantarkan paket dokumen'],
            ['2 November 2026','Fatma Zumrothul Aisyaroh','06.55','',''],
            ['2 November 2026','Fitri Stefani','7.20','15.02','merekap pengembalian kinerja tahunan pegawai UMG,dan menata/memilah formulir evaluasi kinerja pegawai tenaga kependidikan tetap UMG, mengantar formulir penilaian kinerja,dan mengambil formulir penilaian kinerja.'],
            ['2 November 2026','Hanung Widya Pramesti','07.05','15.09','entry kehadiran para dosen bulan oktober di dsdi online dan mempelajari microsoft word & excel yang ada di buku'],
            ['2 November 2026','Sabrina Khansa Prasetya','07.06','15.05','memberikan kertas folio, mengantarkan surat ke lantai 5 & 7,memberikan surat pengantar magang, men scan uji kompetensi.'],
            ['3 November 2026','Ariqa Aflakhah Putri','','15.19','merekap perlengkapan yg ada di lab & ruangan Kampus, membantu membuat scan qr untuk sertifikat sosialisasi dan penggunaan apap/apar, mengambilkan barang permintaan habis pakai digudang, merekap paket dokumen ke excel.'],
            ['3 November 2026','Fatma Zumrothul Aisyaroh','06.59','15.20','Men Scan dokumen, mendata link dan doi artikel prosiding seminar hasil pengabdian'],
            ['3 November 2026','Fitri Stefani','7.23','15.02','mengantar surat perintah perjalanan dinas'],
            ['3 November 2026','Hanung Widya Pramesti','07.10','15.06','melanjutkan entry kehadiran para dosen teknik bulan oktober dan mengerjakan latian soal di buku desktop application training'],
            ['3 November 2026','Sabrina Khansa Prasetya','07.11','',''],
            ['4 November 2026','Ariqa Aflakhah Putri','','15.05','mengambilkan barang permintaan habis pakai digudang, merekap paket dokumen ke excel, mengantar paket dokumen, menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, menginput surat keluar masuk dan memasukkan ke ordner'],
            ['4 November 2026','Fatma Zumrothul Aisyaroh','07.19','15.10','Men Scan dokumen, mendata link dan doi artikel prosiding seminar hasil pengabdian'],
            ['4 November 2026','Fitri Stefani','7.13','15.02','menata formulir penilaian kinerja pegawai UMG, mengambil berkas penilaian kinerja'],
            ['4 November 2026','Hanung Widya Pramesti','07.10','15.08','melanjutkan belajar dan praktik latihan soal buku MS. Office dan belajar pelayanan pengambilan Ijazah mahasiswa'],
            ['4 November 2026','Sabrina Khansa Prasetya','07.10','15.08','memberikan kertas folio, memberikan Hdmi, mengantarkan berkas di lantai 2 & 5, menata absensi, memberikan surat pengantar magang.'],
            ['5 November 2026','Fatma Zumrothul Aisyaroh','06.50','15.10','Men Scan dokumen'],
            ['5 November 2026','Fitri Stefani','7.01','15.01','menyiapkan wawancara tenaga kependidikan, pemberkasan surat perjalanan dinas, mengambil formulir penilaian kinerja pegawai UMG.'],
            ['5 November 2026','Sabrina Khansa Prasetya','07.11','15.06','memberikan kertas folio, memberikan Hdmi, menata absensi, memberikan form ujianmagang, men scan uji kompetensi.'],
            ['9 November 2026','Ariqa Aflakhah Putri','07.06','15.07','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengambilkan barang permintaan habis pakai digudang, merekap paket dokumen ke excel, mengantar paket dokumen, merekap surat keluhan sarpras, mengantar majalah Muhammadiyah, membantu staff baua merefill kopi dan gula untuk security.'],
            ['9 November 2026','Fatma Zumrothul Aisyaroh','07.06','15.09','Men Scan dokumen'],
            ['10 November 2026','Ariqa Aflakhah Putri','07.03','15.08','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengambilkan barang permintaan habis pakai digudang, merekap surat keluhan sarpras'],
            ['10 November 2026','Fatma Zumrothul Aisyaroh','07.03','15.08','Mendata link dan doi artikel prosiding seminar hasil pengabdian, mendownload file artikel KKN, memasukkan dokumen ke order, men scan dokumen'],
            ['10 November 2026','Fitri Stefani','7.08','15.05','mengantar surat kesepakatan kerja dan mengantar surat perjalanan dinas'],
            ['10 November 2026','Hanung Widya Pramesti','07.04','15.08','mengkroscek total sks diakui mahasiswa RPL dan pindahan antara siakad dengan data yg akan dilaporkan ke PDDIKTI'],
            ['10 November 2026','Sabrina Khansa Prasetya','07.03','',''],
            ['11 November 2026','Ariqa Aflakhah Putri','07.07','15.12','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengantarkan paket dokumen lalu menginput di excel, membantu staff bau merefill kopi dan gula, scan dokumen, mengantarkan dokumen ke lantai 7.'],
            ['11 November 2026','Fatma Zumrothul Aisyaroh','07.07','15.13','Mendata link dan doi artikel prosiding seminar hasil pengabdian, men scan dokumen'],
            ['12 November 2026','Ariqa Aflakhah Putri','07.10','',''],
            ['12 November 2026','Fatma Zumrothul Aisyaroh','07.09','',''],
            ['12 November 2026','Fitri Stefani','7.12','15.03','merekap nilai kinerja'],
            ['12 November 2026','Hanung Widya Pramesti','07.01','15.09','mengantar buku ke lantai 3 dan perpus, menata ulang (ijazah, transkrip nilai, skpi 2025-2026) sesuai dgn nama dan prodi masing\''],
            ['12 November 2026','Sabrina Khansa Prasetya','07.12','',''],
            ['13 November 2026','Fitri Stefani','7.17','14.47','merekap nilai kinerja, pengarsipan berkas sppd 2026, pengarsipan berkas berita acaradan daftar rapat hadir.'],
            ['16 November 2026','Ariqa Aflakhah Putri','07.07','15.26','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengantarkan paket dokumen lalu menginput di excel, membantu staff bau merefill kopi dan gula, mengantarkan dokumen ke lantai 7, membantu staff baua menomori & memasukkan ke ordner surat keluar masuk, mengambilkan barang permintaan habis pakai di gudang penyimpanan'],
            ['16 November 2026','Fatma Zumrothul Aisyaroh','07.08','15.26','Mendata link dan doi artikel prosiding seminar hasil pengabdian, men scan dokumen, mengantarkan dokumen'],
            ['16 November 2026','Fitri Stefani','7.10','15.09','merekap nilai kinerja.'],
            ['16 November 2026','Hanung Widya Pramesti','07.08','15.06','mengurutkan arsip ijazah tahun 2024-2 dan 2025-1, serta mencatat surat masuk keluar BAA'],
            ['16 November 2026','Sabrina Khansa Prasetya','07.06','',''],
            ['17 November 2026','Ariqa Aflakhah Putri','07.08','15.12','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, membantu staff bau merefill kopi dan gula, mengambilkan barang permintaan habis pakai di gudang penyimpanan, scan dokumen, mencetak dan melaminating KIR (kartu inventaris ruangan)'],
            ['17 November 2026','Fatma Zumrothul Aisyaroh','07.08','15.13','Mendata hki di sinta verif, men scan dokumen'],
            ['17 November 2026','Fitri Stefani','7.15','',''],
            ['17 November 2026','Hanung Widya Pramesti','07.06','15.02','mengurutkan arsip ijazah tahun 2023-1 dan 2023-2'],
            ['17 November 2026','Sabrina Khansa Prasetya','07.04','',''],
            ['18 November 2026','Ariqa Aflakhah Putri','07.08','15.08','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, membantu staff bau merefill kopi dan gula, menuliskan surat tugas driver, menulis surat disposisi, mengantarkan paket dokumen dan merekap ke excel, mengambil materai di koprasi untuk BAUA'],
            ['18 November 2026','Fatma Zumrothul Aisyaroh','07.10','15.18','men scan dokumen, menempel materi'],
            ['18 November 2026','Fitri Stefani','7.03','15.11','pengarsipan berkas sppd 2025, pengarsipan berkas berita acara jafung, pengarsipan berkas jafung ajuan, memusnahkan berkas yang sudah tidak diperlukan.'],
            ['18 November 2026','Hanung Widya Pramesti','07.07','15.05','mengurutkan arsip ijazah transkrip 2022-1, membantu pelayanan pengambilan ijazah, melengkapi data jumlah mahasiswa aktif sesuai PDDikti untuk kemahasiswaan.'],
            ['18 November 2026','Sabrina Khansa Prasetya','07.07','',''],
            ['19 November 2026','Ariqa Aflakhah Putri','07.07','15.12','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, membantu staff bau merefill kopi dan gula, menuliskan surat tugas driver, mengantarkan paket dokumen dan merekap ke excel, mengambilkan barang habis pakai di gudang penyimpanan'],
            ['19 November 2026','Fatma Zumrothul Aisyaroh','07.08','15.13','Men Scan dokumen, Mendata link artikel kkn'],
            ['19 November 2026','Fitri Stefani','7.11','15.11','pengarsipan berkas sppd 2025, memusnahkan berkas, mengantar berkas ke fakultas teknik dan ke UMG kampus II.'],
            ['19 November 2026','Hanung Widya Pramesti','07.09','15.10','mengurutkan arsip ijazah transkrip 2022-2 dan mengentry nilai konversi 1 mahasiswa RPL susulan prodi manajemen'],
            ['19 November 2026','Sabrina Khansa Prasetya','07.10','',''],
            ['20 November 2026','Fitri Stefani','7.13','14.38','memusnahkan berkas yang sudah tidak diperlukan, memotong nama buat penilaian kinerja.'],
            ['23 November 2026','Ariqa Aflakhah Putri','07.08','15.13','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, membantu staff bau merefill kopi dan gula, mengantarkan paket dokumen dan merekap ke excel, mengambilkan barang habis pakai di gudang penyimpanan'],
            ['23 November 2026','Fatma Zumrothul Aisyaroh','07.08','15.13','Men Scan dokumen, Mengecek form penilaian dan kunjungan KKN, meng arsip dokumen ke dalam ordner'],
            ['23 November 2026','Fitri Stefani','7.10','15.03','memusnahkan berkas yang sudah tidak diperlukan, mengantar surat ke biro keuangan,dan memilah amplop coklat.'],
            ['23 November 2026','Hanung Widya Pramesti','07.04','15.07','mengurutkan arsip ijazah transkrip 2022-2 dan 2022-1, menghapus kelas perkuliahan yang pesertanya 0 di siakad, mencatat surat masuk BAA'],
            ['23 November 2026','Sabrina Khansa Prasetya','07.05','',''],
            ['24 November 2026','Ariqa Aflakhah Putri','07.09','15.09','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengantarkan paket dokumen dan merekap ke excel, mengambilkan barang habis pakai di gudang penyimpanan, scan dokumen, membantu memotong nametag meja jabatan'],
            ['24 November 2026','Fatma Zumrothul Aisyaroh','07.09','',''],
            ['24 November 2026','Fitri Stefani','','15.05','pemberkasan penilaian kinerja pegawai UMG, mengantar surat penilaian kinerja pegawai ke FEB,BPSI, KEMAHASISWAAN,BAUA, dan ADMISI.'],
            ['24 November 2026','Hanung Widya Pramesti','07.08','15.08','mengurutkan arsip ijazah transkrip 2021-2'],
            ['24 November 2026','Sabrina Khansa Prasetya','06.57','',''],
            ['25 November 2026','Ariqa Aflakhah Putri','07.09','15.09','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengantarkan dokumen & barang, mengambilkan barang habis pakai di gudang penyimpanan, scan dokumen, merekap surat keluar masuk lalu memasukkan ke ordner.'],
            ['25 November 2026','Fatma Zumrothul Aisyaroh','07.09','15.09','Men Scan dokumen, mengantar dokumen'],
            ['25 November 2026','Fitri Stefani','7.11','15.05','mengantar surat perjalanan dinas ke fakultas faperta'],
            ['25 November 2026','Hanung Widya Pramesti','07.05','15.08','mengurutkan arsip ijazah transkrip 2020-1 dan 2020-2'],
            ['25 November 2026','Sabrina Khansa Prasetya','07.11','',''],
            ['26 November 2026','Ariqa Aflakhah Putri','07.14','15.13','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengantarkan paket dokumen, mengambilkan barang habis pakai di gudang penyimpanan, merefill kopi dan gula untuk security'],
            ['26 November 2026','Fatma Zumrothul Aisyaroh','07.14','15.13','Men Scan dokumen, mengantar dokumen'],
            ['26 November 2026','Fitri Stefani','7.11','15.04','mengantar surat perjalanan dinas ke fakultas faperta, fakultas teknik, fakultas ekonomi dan bisnis,BAUA, menulis tanda terima.'],
            ['26 November 2026','Hanung Widya Pramesti','07.06','15.04','mengurutkan arsip ijazah transkrip tahun 2019-2'],
            ['26 November 2026','Sabrina Khansa Prasetya','07.05','',''],
            ['30 November 2026','Ariqa Aflakhah Putri','07.05','15.19','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengantarkan paket dokumen, mengambilkan barang habis pakai di gudang penyimpanan, merefill kopi dan gula untuk security, memotong kertas pengecekan apar, memberi nomor pada surat masuk lalu memasukkan ke ordner.'],
            ['30 November 2026','Fatma Zumrothul Aisyaroh','07.05','15.18','Men Scan dokumen'],
            ['30 November 2026','Hanung Widya Pramesti','','15.01','entry kehadiran dosen bulan november prodi S2 manajemen'],
            ['30 November 2026','Sabrina Khansa Prasetya','','15.12','men scan lpj keuangan prodi Akutan, manajemen, kwu, mengantarkan berkas ke lantai 3 & 7.'],
            ['1 Desember 2026','Ariqa Aflakhah Putri','07.09','15.16','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengambilkan barang habis pakai di gudang penyimpanan'],
            ['1 Desember 2026','Fatma Zumrothul Aisyaroh','07.09','15.16','Men Scan dokumen, mengentar dokumen, memberi stampel pada dokumen'],
            ['1 Desember 2026','Fitri Stefani','','15.09','mengantar surat perjalanan dinas ke fakultas hukum dan fakultas teknik, menulis tanda terima, mengantar surat ke BAUA dan KEUANGAN.'],
            ['1 Desember 2026','Hanung Widya Pramesti','','15.02','entry kehadiran dosen bulan november prodi hukum'],
            ['1 Desember 2026','Sabrina Khansa Prasetya','','15.11','membuat surat ijin penelitian skripsi, mengantarkan berkas prodi akutansi dan kwu di lantai 2, mengantarkan berkas ke lantai 7.'],
            // 2 Des Ariqa: 2 baris → merge (masuk 07.10, pulang 15.13)
            ['2 Desember 2026','Ariqa Aflakhah Putri','07.10','15.13','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengambilkan barang habis pakai di gudang penyimpanan, merefill kopi dan gula untuk security'],
            ['2 Desember 2026','Fatma Zumrothul Aisyaroh','07.10','15.13','Men Scan dokumen, memfotokopi dokumen, memberi stampel pada dokumen, mendata hki'],
            ['2 Desember 2026','Fitri Stefani','','15.00','mengantar contoh kain ke bu mila ( BAUA )'],
            ['2 Desember 2026','Hanung Widya Pramesti','','15.01','entry validasi pengambilan ijazah mahasiswa 2 desember 2026'],
            ['2 Desember 2026','Sabrina Khansa Prasetya','','15.10','memberikan Hdmi, stampel ka prodi, memberikan surat permohonan pengambilan ijazah, memberikan form pengajuan judul.'],
            ['3 Desember 2026','Fatma Zumrothul Aisyaroh','07.07','15.23','Mengarsip dokumen kedalam ordner'],
            ['3 Desember 2026','Fitri Stefani','','15.07','mengantar surat ke DHPKDN,BAUA,BPSI, KESEKRETARIATAN REKTOR, KEUANGAN,FKIP, FAKULTAS PSIKOLOGI,DSP2BU.'],
            ['3 Desember 2026','Hanung Widya Pramesti','','15.02','entry validasi pengambilan ijazah mahasiswa 3 desember 2026'],
            ['3 Desember 2026','Sabrina Khansa Prasetya','','15.10','meminjamkan Hdmi, meminjamkan remote tv, stampel ka prodi dan dekan, memberikan surat aktif, men scan uts akutansi, mengambil akrilik di bau lantai 3.'],
            ['7 Desember 2026','Fatma Zumrothul Aisyaroh','07.08','15.07','Menscan dokumen, memverifikasi SIM KKN dan mendata nilai KKN'],
            // 7 Des Fitri: 2 baris → merge (masuk 07.21, pulang 15.13)
            ['7 Desember 2026','Fitri Stefani','07.21','15.13','mengantar surat perjalanan dinas kemahasiswaan dan IRO, mengantar surat tugas ke sekretariatan,memilah formulir penilaian kinerja pernama.'],
            ['7 Desember 2026','Hanung Widya Pramesti','07.09','15.02','mengambil kertas untuk BAA di BAUA, mempelajari tentang excel dan mengerjakan latihan soal'],
            // 8 Des Fitri: 2 baris → merge (masuk 07.16, pulang 15.02)
            ['8 Desember 2026','Ariqa Aflakhah Putri','07.14','15.09','menulis daftar agenda perjalanan dinas dan daftar peminjaman ruangan, mengambilkan barang habis pakai di gudang penyimpanan, scan dokumen, menginput surat keluhan sarpras, memasukkan ke ordner surat barang habis pakai, menginput paket dokumen, membagi matan & suara Muhammadiyah.'],
            ['8 Desember 2026','Fatma Zumrothul Aisyaroh','07.15','15.09','Menscan dokumen, mendonwload dan mendata file surat keluar 2026'],
            ['8 Desember 2026','Fitri Stefani','07.16','15.02','mengantar surat perjalanan dinas ke fakultas teknik, fakultas FAI, FKIP, mengantar surat undangan ke bpsi, mengambil formulir penilaian kinerja pegawai UMG, memilah formulir penilaian kinerja pernama.'],
            ['8 Desember 2026','Hanung Widya Pramesti','07.09','15.05','merekap data mahasiswa non aktif semester ganjil, mencatat surat masuk BAA'],
            ['8 Desember 2026','Sabrina Khansa Prasetya','07.02','15.17','memberikan kertas folio, meminjamkan Hdmi, meminjamkan remote tv, mencatat surat keluar akutansi & kwu, memberikan surat observasi, men scan lpj keuangan prodi akutansi & fotocopy warna, mengambil tinta hitam di bau lantai 3, memberikan form ujian magang.'],
            ['9 Desember 2026','Ariqa Aflakhah Putri','07.13','',''],
            ['9 Desember 2026','Fatma Zumrothul Aisyaroh','07.13','',''],
            ['9 Desember 2026','Fitri Stefani','07.02','',''],
            ['9 Desember 2026','Hanung Widya Pramesti','07.05','',''],
            ['9 Desember 2026','Sabrina Khansa Prasetya','07.05','',''],
        ];

        foreach ($rows as [$tgl, $nama, $masuk, $pulang, $kegiatan]) {
            $namaKey = strtolower(trim($nama));
            $namaNormal = $namaMap[$namaKey] ?? $nama;
            $pesertaId = $ids[$namaNormal] ?? null;
            if (!$pesertaId) continue;

            $tanggal   = $this->parseDate($tgl);
            $jamMasuk  = $this->parseTime($masuk);
            $jamPulang = $this->parseTime($pulang);
            $kegiatan  = $kegiatan ?: null;

            $existing = DB::table('magang_absensi')
                ->where('magang_peserta_id', $pesertaId)
                ->where('tanggal', $tanggal)
                ->first();

            if ($existing) {
                $update = [];
                if (!$existing->jam_masuk && $jamMasuk)  $update['jam_masuk']  = $jamMasuk;
                if (!$existing->jam_pulang && $jamPulang) $update['jam_pulang'] = $jamPulang;
                if (!$existing->kegiatan && $kegiatan)    $update['kegiatan']   = $kegiatan;
                if ($update) {
                    $update['updated_at'] = $now;
                    DB::table('magang_absensi')->where('id', $existing->id)->update($update);
                }
            } else {
                DB::table('magang_absensi')->insert([
                    'magang_peserta_id' => $pesertaId,
                    'tanggal'           => $tanggal,
                    'jam_masuk'         => $jamMasuk,
                    'jam_pulang'        => $jamPulang,
                    'kegiatan'          => $kegiatan,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('magang_absensi')->truncate();
        DB::table('magang_peserta')->truncate();
    }
};
