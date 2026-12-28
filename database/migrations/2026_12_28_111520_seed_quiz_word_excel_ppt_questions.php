<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $userId = DB::table('users')->where('role', 'dosen')->value('id');

        $quizId = DB::table('quizzes')->insertGetId([
            'user_id' => $userId,
            'title' => 'Soal Pilihan Ganda Word, Excel, dan PowerPoint',
            'description' => '100 soal mencakup dasar Office, Word (Page Number, Mail Merge, Section), Excel (SUM, AVERAGE, MAX, MIN, VLOOKUP, PivotTable, Chart, IF), dan PowerPoint (Animation, Transition, Design).',
            'code' => 'WEXPPT',
            'is_active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questions = [
            // Bagian A - Pengenalan dasar (1-20)
            ['Microsoft Word utamanya digunakan untuk ...', 30, ['Mengolah angka dan perhitungan', 'Mengolah kata dan membuat dokumen teks', 'Membuat bahan presentasi', 'Mengedit video'], 1],
            ['Tombol pintas (shortcut) untuk membuat dokumen baru yang kosong di Word, Excel, maupun PowerPoint adalah ...', 30, ['Ctrl+O', 'Ctrl+S', 'Ctrl+N', 'Ctrl+P'], 2],
            ['Tombol pintas untuk membuka dokumen yang sudah pernah disimpan adalah ...', 30, ['Ctrl+O', 'Ctrl+N', 'Ctrl+W', 'Ctrl+Z'], 0],
            ['Langkah membuat dokumen Word baru yang kosong melalui menu adalah ...', 30, ['Insert > Blank Page', 'Home > Paste', 'View > New Window', 'File > New > Blank document'], 3],
            ['Ekstensi bawaan file Microsoft Word versi 2007 ke atas adalah ...', 30, ['.xlsx', '.docx', '.pptx', '.pdf'], 1],
            ['Perintah untuk menyimpan dokumen dengan nama atau lokasi yang berbeda dari sebelumnya adalah ...', 30, ['Save As', 'Save', 'Print', 'Share'], 0],
            ['Bagian jendela aplikasi Office yang berisi deretan tab seperti Home, Insert, dan Layout disebut ...', 30, ['Title Bar', 'Status Bar', 'Ruler', 'Ribbon'], 3],
            ['Microsoft Excel utamanya digunakan untuk ...', 30, ['Membuat bahan presentasi', 'Mengolah kata', 'Mengolah angka dan data dalam bentuk tabel', 'Membuat desain grafis'], 2],
            ['Sebuah file Microsoft Excel disebut ...', 30, ['Worksheet', 'Workbook', 'Slide', 'Cell'], 1],
            ['Pertemuan antara kolom dan baris pada lembar kerja Excel disebut ...', 30, ['Range', 'Row', 'Column', 'Cell'], 3],
            ['Penulisan alamat sel yang benar untuk kolom C baris ke-5 adalah ...', 30, ['C5', '5C', 'C:5', 'R5C'], 0],
            ['Name Box pada Excel menampilkan ...', 30, ['Isi rumus dari sel aktif', 'Alamat sel yang sedang aktif', 'Nama file workbook', 'Jumlah worksheet'], 1],
            ['Setiap penulisan rumus di Excel harus diawali dengan tanda ...', 30, ['#', '$', '=', '@'], 2],
            ['Ekstensi bawaan file Microsoft Excel versi 2007 ke atas adalah ...', 30, ['.docx', '.pptx', '.txt', '.xlsx'], 3],
            ['Microsoft PowerPoint utamanya digunakan untuk ...', 30, ['Mengolah angka', 'Membuat bahan presentasi berbentuk slide', 'Mengelola basis data', 'Mengirim email'], 1],
            ['Setiap halaman dalam file PowerPoint disebut ...', 30, ['Sheet', 'Page', 'Slide', 'Cell'], 2],
            ['Tombol pintas untuk menambahkan slide baru di PowerPoint adalah ...', 30, ['Ctrl+M', 'Ctrl+N', 'Ctrl+B', 'Ctrl+T'], 0],
            ['Ekstensi bawaan file Microsoft PowerPoint versi 2007 ke atas adalah ...', 30, ['.xlsx', '.docx', '.pptx', '.txt'], 2],
            ['Tombol pada keyboard untuk memulai Slide Show dari slide pertama adalah ...', 30, ['F1', 'F5', 'F7', 'F12'], 1],
            ['Tampilan (view) PowerPoint yang menampilkan semua slide dalam bentuk gambar kecil sehingga urutannya mudah diatur adalah ...', 30, ['Normal', 'Reading View', 'Notes Page', 'Slide Sorter'], 3],

            // Bagian B - Word: Page Number (21-27)
            ['Perintah Page Number untuk menyisipkan nomor halaman terdapat pada tab ...', 30, ['Home', 'Insert', 'Layout', 'References'], 1],
            ['Agar nomor halaman muncul di bagian bawah setiap halaman, pilihan yang digunakan pada menu Page Number adalah ...', 30, ['Top of Page', 'Current Position', 'Page Margins', 'Bottom of Page'], 3],
            ['Untuk mengubah format nomor halaman menjadi angka Romawi kecil (i, ii, iii), digunakan perintah ...', 30, ['Format Page Numbers', 'Remove Page Numbers', 'Page Setup', 'Columns'], 0],
            ['Agar halaman sampul (halaman pertama) tidak menampilkan nomor halaman, opsi yang diaktifkan adalah ...', 30, ['Link to Previous', 'Different Odd & Even Pages', 'Different First Page', 'Show Document Text'], 2],
            ['Agar nomor halaman pada Bab I dimulai lagi dari angka 1, pada kotak dialog Format Page Numbers dipilih ...', 30, ['Continue from previous section', 'Start at: 1', 'Include chapter number', 'Page Color'], 1],
            ['Nomor halaman pada Word diletakkan di area ...', 30, ['Header atau Footer', 'Margin kiri saja', 'Badan (isi) dokumen', 'Footnote'], 0],
            ['Untuk keluar dari mode pengeditan header dan footer, tombol yang diklik adalah ...', 30, ['Undo', 'Remove Header', 'Close Header and Footer', 'Save'], 2],

            // Bagian B - Word: Mail Merge (28-34)
            ['Fungsi utama fitur Mail Merge adalah ...', 30, ['Menggabungkan beberapa file Word menjadi satu file', 'Mengirim dokumen ke printer', 'Memeriksa ejaan pada surat', 'Membuat banyak surat dengan isi yang sama tetapi data penerima berbeda secara otomatis'], 3],
            ['Perintah-perintah Mail Merge terdapat pada tab ...', 30, ['Insert', 'References', 'Mailings', 'Review'], 2],
            ['File berisi daftar nama dan alamat penerima yang digunakan dalam Mail Merge disebut ...', 30, ['Main Document', 'Data Source', 'Template', 'Header'], 1],
            ['Perintah untuk memilih atau menghubungkan daftar penerima pada Mail Merge adalah ...', 30, ['Select Recipients', 'Start Mail Merge', 'Finish & Merge', 'Preview Results'], 0],
            ['Untuk menyisipkan data penerima seperti "Nama" atau "Alamat" ke dalam isi surat, digunakan perintah ...', 30, ['Rules', 'Insert Merge Field', 'Highlight Merge Fields', 'Match Fields'], 1],
            ['Untuk melihat tampilan surat yang sudah terisi data penerima sebelum dicetak, digunakan perintah ...', 30, ['Finish & Merge', 'Edit Recipient List', 'Preview Results', 'Start Mail Merge'], 2],
            ['Untuk menghasilkan seluruh surat hasil Mail Merge ke dalam satu dokumen baru yang dapat diedit, dipilih ...', 30, ['Finish & Merge > Edit Individual Documents', 'File > Save As', 'Preview Results', 'Select Recipients'], 0],

            // Bagian B - Word: Section (35-40)
            ['Perintah Breaks untuk menyisipkan Section Break terdapat pada tab ...', 30, ['Home', 'Insert', 'Layout', 'View'], 2],
            ['Jenis Section Break yang membuat section baru dimulai di halaman berikutnya adalah ...', 30, ['Continuous', 'Next Page', 'Even Page', 'Column'], 1],
            ['Jenis Section Break yang membuat section baru dimulai pada halaman yang sama adalah ...', 30, ['Next Page', 'Odd Page', 'Text Wrapping', 'Continuous'], 3],
            ['Pada skripsi, bagian awal bernomor i, ii, iii, sedangkan Bab I dan seterusnya bernomor 1, 2, 3. Cara yang paling tepat adalah ...', 30, ['Menyisipkan Section Break (Next Page) di antara bagian awal dan Bab I, lalu mengatur format nomor halaman tiap section', 'Membuat dua file yang terpisah', 'Mengetik nomor halaman secara manual di setiap halaman', 'Menyisipkan Page Break di antara bagian awal dan Bab I'], 0],
            ['Agar perubahan header/footer pada section 2 tidak ikut mengubah header/footer section 1, tombol yang harus dinonaktifkan adalah ...', 30, ['Different First Page', 'Link to Previous', 'Show Next', 'Page Borders'], 1],
            ['Sebuah dokumen berorientasi portrait memiliki satu halaman tabel lebar yang harus landscape. Cara yang tepat adalah ...', 30, ['Mengubah orientasi seluruh dokumen menjadi landscape', 'Memutar tabel menggunakan Text Direction', 'Menyisipkan Page Break sebelum dan sesudah halaman tersebut', 'Menyisipkan Section Break (Next Page) sebelum dan sesudah halaman tersebut, lalu mengubah orientasi khusus section itu'], 3],

            // Bagian C - Excel: SUM, AVERAGE, MAX, MIN (41-50)
            ['Fungsi Excel untuk menjumlahkan sekumpulan angka adalah ...', 30, ['COUNT', 'SUM', 'MAX', 'IF'], 1],
            ['Nama fungsi yang benar untuk menghitung nilai rata-rata di Excel adalah ...', 30, ['AVG', 'MEAN', 'AVERAGE', 'RATA'], 2],
            ['Fungsi Excel untuk mencari nilai terbesar dari sekumpulan angka adalah ...', 30, ['MAX', 'MIN', 'SUM', 'BIG'], 0],
            ['Fungsi Excel untuk mencari nilai terkecil dari sekumpulan angka adalah ...', 30, ['MAX', 'LOW', 'SMALLEST', 'MIN'], 3],
            ['Rumus yang benar untuk menjumlahkan isi sel A1 sampai A10 adalah ...', 30, ['=SUM(A1/A10)', '=SUM(A1:A10)', 'SUM(A1:A10)', '=TOTAL(A1:A10)'], 1],
            ['Sel B2 sampai B6 berisi angka 70, 85, 60, 90, dan 75. Hasil dari rumus =SUM(B2:B6) adalah ...', 30, ['380', '370', '390', '360'], 0],
            ['Sel B2 sampai B6 berisi angka 70, 85, 60, 90, dan 75. Hasil dari rumus =AVERAGE(B2:B6) adalah ...', 30, ['75', '80', '76', '85'], 2],
            ['Sel B2 sampai B6 berisi angka 70, 85, 60, 90, dan 75. Hasil dari rumus =MAX(B2:B6) adalah ...', 30, ['85', '75', '380', '90'], 3],
            ['Sel B2 sampai B6 berisi angka 70, 85, 60, 90, dan 75. Hasil dari rumus =MIN(B2:B6) adalah ...', 30, ['70', '60', '75', '90'], 1],
            ['Sel C1 sampai C4 berisi angka 10, 20, 30, dan 40. Hasil dari rumus =MAX(C1:C4)-MIN(C1:C4) adalah ...', 30, ['30', '50', '10', '40'], 0],

            // Bagian C - Excel: VLOOKUP (51-58)
            ['Fungsi VLOOKUP digunakan untuk ...', 30, ['Menjumlahkan data dalam satu kolom', 'Mengurutkan data dari terkecil ke terbesar', 'Mencari nilai pada kolom pertama sebuah tabel, lalu mengambil nilai dari kolom lain pada baris yang sama', 'Menghapus data yang ganda'], 2],
            ['Huruf "V" pada fungsi VLOOKUP merupakan singkatan dari ...', 30, ['Value', 'Vertical', 'Variable', 'Version'], 1],
            ['Susunan argumen fungsi VLOOKUP yang benar adalah ...', 30, ['=VLOOKUP(table_array, lookup_value, col_index_num, range_lookup)', '=VLOOKUP(col_index_num, table_array, lookup_value, range_lookup)', '=VLOOKUP(lookup_value, col_index_num, table_array, range_lookup)', '=VLOOKUP(lookup_value, table_array, col_index_num, range_lookup)'], 3],
            ['Argumen col_index_num pada VLOOKUP menunjukkan ...', 30, ['Nomor kolom pada tabel referensi yang nilainya akan diambil', 'Nomor baris data yang dicari', 'Jumlah seluruh data pada tabel', 'Nilai yang ingin dicari'], 0],
            ['Agar VLOOKUP hanya mengambil data yang nilainya persis sama dengan yang dicari, argumen range_lookup diisi ...', 30, ['TRUE', '1', 'FALSE', '2'], 2],
            ['Nilai yang dicari oleh VLOOKUP harus berada pada kolom ... dari tabel referensi.', 30, ['Paling kanan', 'Paling kiri (pertama)', 'Tengah', 'Mana saja'], 1],
            ['Jika nilai yang dicari tidak ditemukan pada pencarian persis (FALSE), VLOOKUP menghasilkan ...', 30, ['#DIV/0!', '#NAME?', '0', '#N/A'], 3],
            ['Agar alamat tabel referensi pada rumus VLOOKUP tidak bergeser saat rumus disalin ke bawah, penulisan yang tepat adalah ...', 30, ['#A2:#C10', 'A2:C10', '$A$2:$C$10', '(A2:C10)'], 2],

            // Bagian C - Excel: PivotTable (59-66)
            ['Fungsi utama PivotTable adalah ...', 30, ['Meringkas, mengelompokkan, dan menganalisis data dalam jumlah besar secara cepat', 'Membuat grafik tiga dimensi', 'Memeriksa ejaan pada sel', 'Mengunci sel agar tidak bisa diedit'], 0],
            ['Perintah untuk membuat PivotTable terdapat pada tab ...', 30, ['Home', 'Insert', 'Review', 'View'], 1],
            ['Pada panel PivotTable Fields, area untuk meletakkan field angka yang akan dihitung (misalnya dijumlahkan) adalah ...', 30, ['Rows', 'Columns', 'Filters', 'Values'], 3],
            ['Pada panel PivotTable Fields, area yang menampilkan kategori data sebagai baris-baris laporan adalah ...', 30, ['Values', 'Rows', 'Filters', 'Columns'], 1],
            ['Area PivotTable yang digunakan untuk menyaring seluruh laporan, misalnya hanya menampilkan data satu angkatan, adalah ...', 30, ['Filters', 'Rows', 'Values', 'Columns'], 0],
            ['Ketika field berisi angka dimasukkan ke area Values, perhitungan bawaan (default) yang digunakan adalah ...', 30, ['Average', 'Count', 'Sum', 'Max'], 2],
            ['Untuk mengubah perhitungan pada PivotTable dari Sum menjadi Average, digunakan menu ...', 30, ['Field List', 'Value Field Settings', 'Refresh', 'Sort'], 1],
            ['Jika data sumber diubah, agar hasil PivotTable ikut diperbarui, perintah yang digunakan adalah ...', 30, ['Undo', 'Save', 'Clear', 'Refresh'], 3],

            // Bagian C - Excel: Grafik/Chart (67-73)
            ['Menu untuk membuat grafik (chart) di Excel terdapat pada tab ...', 30, ['Insert', 'Data', 'Home', 'Formulas'], 0],
            ['Jenis grafik yang paling tepat untuk membandingkan jumlah mahasiswa per program studi adalah ...', 30, ['Pie', 'Line', 'Column', 'Scatter'], 2],
            ['Jenis grafik yang paling tepat untuk menunjukkan proporsi (persentase) setiap bagian terhadap keseluruhan adalah ...', 30, ['Line', 'Pie', 'Column', 'Area'], 1],
            ['Jenis grafik yang paling tepat untuk menunjukkan tren jumlah pasien dari bulan ke bulan adalah ...', 30, ['Pie', 'Doughnut', 'Radar', 'Line'], 3],
            ['Elemen grafik yang menjelaskan arti warna atau simbol setiap seri data disebut ...', 30, ['Axis Title', 'Legend', 'Data Labels', 'Gridlines'], 1],
            ['Elemen grafik yang menampilkan nilai angka langsung pada setiap batang atau potongan grafik disebut ...', 30, ['Data Labels', 'Legend', 'Chart Title', 'Axis'], 0],
            ['Jika angka pada data sumber sebuah grafik diubah, maka ...', 30, ['Grafik akan terhapus', 'Grafik harus dibuat ulang dari awal', 'Grafik otomatis ikut menyesuaikan dengan data yang baru', 'Excel menolak perubahan data tersebut'], 2],

            // Bagian C - Excel: IF (74-80)
            ['Susunan argumen fungsi IF yang benar adalah ...', 30, ['=IF(uji_logika, nilai_jika_benar, nilai_jika_salah)', '=IF(nilai_jika_benar, uji_logika, nilai_jika_salah)', '=IF(uji_logika, nilai_jika_salah, nilai_jika_benar)', '=IF(nilai_jika_salah, nilai_jika_benar, uji_logika)'], 0],
            ['Sel C2 berisi nilai 75. Hasil rumus =IF(C2>=70,"Lulus","Tidak Lulus") adalah ...', 30, ['Tidak Lulus', 'Lulus', '75', '#NAME?'], 1],
            ['Sel C2 berisi nilai 65. Hasil rumus =IF(C2>=70,"Lulus","Tidak Lulus") adalah ...', 30, ['Lulus', '65', 'Tidak Lulus', 'FALSE'], 2],
            ['Operator perbandingan "tidak sama dengan" pada uji logika fungsi IF ditulis ...', 30, ['!=', '><', '=/', '<>'], 3],
            ['Operator perbandingan "lebih besar atau sama dengan" pada Excel ditulis ...', 30, ['=>', '>=', '>>', '=>='], 1],
            ['Sel D2 berisi angka 45. Hasil rumus =IF(D2>50,"Tinggi","Rendah") adalah ...', 30, ['Tinggi', '45', 'Rendah', 'TRUE'], 2],
            ['Sel E2 berisi nilai 72. Hasil rumus =IF(E2>=80,"A",IF(E2>=70,"B","C")) adalah ...', 30, ['A', 'B', 'C', '#VALUE!'], 1],

            // Bagian D - PowerPoint: Animation (81-88)
            ['Fitur Animation pada PowerPoint digunakan untuk memberi efek pada ...', 30, ['Perpindahan dari satu slide ke slide berikutnya', 'Objek di dalam slide, seperti teks dan gambar', 'Ukuran file presentasi', 'Nama file presentasi'], 1],
            ['Perintah-perintah untuk memberi animasi pada objek terdapat pada tab ...', 30, ['Transitions', 'Design', 'Animations', 'Insert'], 2],
            ['Kelompok efek animasi yang digunakan saat objek mulai muncul di slide adalah ...', 30, ['Entrance', 'Emphasis', 'Exit', 'Motion Paths'], 0],
            ['Kelompok efek animasi untuk menonjolkan objek yang sudah tampil di slide (misalnya berdenyut atau berputar) adalah ...', 30, ['Entrance', 'Exit', 'Motion Paths', 'Emphasis'], 3],
            ['Kelompok efek animasi yang digunakan saat objek menghilang dari slide adalah ...', 30, ['Entrance', 'Exit', 'Emphasis', 'Morph'], 1],
            ['Kelompok efek animasi yang membuat objek bergerak mengikuti lintasan tertentu adalah ...', 30, ['Emphasis', 'Entrance', 'Motion Paths', 'Exit'], 2],
            ['Panel untuk melihat dan mengatur urutan seluruh animasi pada sebuah slide disebut ...', 30, ['Selection Pane', 'Animation Pane', 'Format Pane', 'Navigation Pane'], 1],
            ['Jika pilihan Start sebuah animasi diatur ke "With Previous", maka animasi tersebut ...', 30, ['Berjalan bersamaan dengan animasi sebelumnya', 'Berjalan setelah presenter mengklik mouse', 'Berjalan setelah animasi sebelumnya selesai', 'Tidak akan berjalan'], 0],

            // Bagian D - PowerPoint: Transition (89-94)
            ['Fitur Transition pada PowerPoint adalah ...', 30, ['Efek gerak pada teks di dalam slide', 'Efek suara pada gambar', 'Efek warna pada latar slide', 'Efek yang muncul saat perpindahan dari satu slide ke slide berikutnya'], 3],
            ['Perintah-perintah untuk memberi efek transisi terdapat pada tab ...', 30, ['Animations', 'Transitions', 'Design', 'Slide Show'], 1],
            ['Untuk menerapkan efek transisi yang sama ke seluruh slide sekaligus, tombol yang digunakan adalah ...', 30, ['Apply To All', 'Preview', 'Duration', 'Effect Options'], 0],
            ['Pengaturan Duration pada tab Transitions berfungsi untuk mengatur ...', 30, ['Arah datangnya efek transisi', 'Suara saat transisi', 'Lama waktu berlangsungnya efek transisi', 'Jumlah slide dalam presentasi'], 2],
            ['Agar slide berpindah otomatis setelah beberapa detik tanpa diklik, pada bagian Advance Slide dicentang pilihan ...', 30, ['On Mouse Click', 'Sound', 'Duration', 'After'], 3],
            ['Untuk mengatur arah efek transisi, misalnya muncul dari kiri atau dari kanan, digunakan ...', 30, ['Duration', 'Effect Options', 'Sound', 'Apply To All'], 1],

            // Bagian D - PowerPoint: Design (95-100)
            ['Tab yang digunakan untuk memilih tema desain slide adalah ...', 30, ['Design', 'Insert', 'Home', 'View'], 0],
            ['Kumpulan desain siap pakai yang berisi kombinasi warna, jenis huruf, dan latar slide yang seragam disebut ...', 30, ['Layout', 'Theme', 'Transition', 'Animation'], 1],
            ['Fitur pada tab Design untuk memilih variasi warna dari tema yang sama adalah ...', 30, ['Slide Size', 'Format Background', 'Variants', 'Customize'], 2],
            ['Untuk mengubah ukuran slide menjadi Widescreen (16:9) atau Standard (4:3), digunakan perintah ...', 30, ['Variants', 'Layout', 'Format Background', 'Slide Size'], 3],
            ['Untuk mengubah warna atau gambar latar pada slide, digunakan perintah ...', 30, ['Format Background', 'Slide Size', 'New Slide', 'Animation Pane'], 0],
            ['Fitur pada tab Design yang memberikan saran tata letak slide secara otomatis adalah ...', 30, ['Slide Sorter', 'Designer (Design Ideas)', 'Animation Pane', 'Outline View'], 1],
        ];

        $order = 0;
        foreach ($questions as [$body, $time, $options, $correct]) {
            $questionId = DB::table('questions')->insertGetId([
                'quiz_id' => $quizId,
                'question_text' => $body,
                'time_limit' => $time,
                'order' => $order++,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($options as $i => $text) {
                DB::table('options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $text,
                    'is_correct' => $i === $correct,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        $quiz = DB::table('quizzes')->where('code', 'WEXPPT')->first();
        if ($quiz) {
            $questionIds = DB::table('questions')->where('quiz_id', $quiz->id)->pluck('id');
            DB::table('options')->whereIn('question_id', $questionIds)->delete();
            DB::table('questions')->where('quiz_id', $quiz->id)->delete();
            DB::table('quizzes')->where('id', $quiz->id)->delete();
        }
    }
};
