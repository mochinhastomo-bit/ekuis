<?php

use App\Models\Quiz;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (Quiz::where('title', 'Proyek ESP32 DHT11 Kipas DC')->exists()) {
            return;
        }

        $quiz = new Quiz;
        $quiz->user_id = 1;
        $quiz->fill([
            'title' => 'Proyek ESP32 DHT11 Kipas DC',
            'description' => 'Kuis Pilihan Ganda: Proyek Pembacaan Sensor DHT11 dengan ESP32 untuk Pengendalian Kipas DC',
            'prodi_id' => 3,
            'matakuliah_id' => 2,
            'periode_id' => 3,
            'is_active' => false,
        ]);
        $quiz->save();

        $questions = [
            // Bagian 1 — Mikrokontroler ESP32 (1-7)
            [1, 'Tegangan logika pin GPIO pada ESP32 adalah …', ['5 V', '3,3 V', '12 V', '1,8 V'], 1],
            [2, 'Fitur komunikasi nirkabel yang sudah tersedia (built-in) pada ESP32 adalah …', ['Bluetooth saja', 'Zigbee dan LoRa', 'Wi-Fi saja', 'Wi-Fi dan Bluetooth'], 3],
            [3, 'Peran ESP32 dalam proyek pembacaan DHT11 dan pengendalian kipas DC adalah …', ['Sumber daya utama yang memberi arus untuk memutar kipas', 'Pengendali yang membaca sensor, memproses logika, dan memberi sinyal ke driver kipas', 'Penggerak motor yang langsung memutar baling-baling kipas', 'Sensor yang mengukur suhu dan kelembapan ruangan'], 1],
            [4, 'Pada ESP32, pin GPIO 34–39 tidak dapat dipakai untuk mengendalikan driver kipas karena …', ['Pin tersebut hanya dapat berfungsi sebagai input', 'Pin tersebut hanya dapat menghasilkan sinyal PWM', 'Pin tersebut bekerja pada tegangan 5 V', 'Pin tersebut khusus untuk antena Wi-Fi'], 0],
            [5, 'Dalam program Arduino untuk ESP32, fungsi setup() dijalankan …', ['Satu kali saat board pertama kali menyala atau di-reset', 'Setiap dua detik sekali secara otomatis', 'Hanya ketika terjadi error pembacaan sensor', 'Berulang terus-menerus selama board menyala'], 0],
            [6, 'Fungsi loop() pada program Arduino untuk ESP32 berjalan …', ['Hanya ketika Serial Monitor dibuka', 'Satu kali saat board pertama kali menyala', 'Hanya ketika tombol BOOT ditekan', 'Berulang terus-menerus selama board menyala'], 3],
            [7, 'Mahasiswa memakai papan ESP32 DevKit dan Arduino IDE. Pilihan board yang tepat di menu Tools → Board adalah …', ['Arduino Uno', 'ATtiny85', 'Arduino Mega 2560', 'ESP32 Dev Module'], 3],
            // Bagian 2 — Sensor DHT11 (8-16)
            [8, 'Besaran yang diukur oleh sensor DHT11 adalah …', ['Suhu dan tekanan udara', 'Suhu dan kelembapan relatif', 'Suhu dan kadar gas CO2', 'Kelembapan dan intensitas cahaya'], 1],
            [9, 'Rentang pengukuran suhu sensor DHT11 adalah …', ['−40–80 °C', '−55–125 °C', '0–50 °C', '0–100 °C'], 2],
            [10, 'Akurasi pengukuran suhu sensor DHT11 adalah sekitar …', ['±0,1 °C', '±5 °C', '±0,5 °C', '±2 °C'], 3],
            [11, 'Akurasi pengukuran kelembapan sensor DHT11 adalah sekitar …', ['±5% RH', '±20% RH', '±0,5% RH', '±1% RH'], 0],
            [12, 'Program pembacaan DHT11 diberi jeda minimal sekitar 1–2 detik antar pembacaan karena …', ['ESP32 akan panas jika membaca sensor terlalu sering', 'DHT11 hanya dapat memberikan data baru sekitar satu kali per detik', 'Kipas DC membutuhkan waktu 2 detik untuk berputar', 'Serial Monitor hanya dapat menerima data setiap 2 detik'], 1],
            [13, 'Sensor DHT11 berkomunikasi dengan ESP32 melalui …', ['Satu jalur data digital (single-wire)', 'Empat jalur SPI (MOSI, MISO, SCK, CS)', 'Dua jalur I2C (SDA dan SCL)', 'Sinyal analog yang dibaca melalui ADC'], 0],
            [14, 'Dalam satu kali pembacaan, DHT11 mengirimkan data sebanyak 40 bit. Bagian terakhir dari data tersebut berfungsi sebagai …', ['Alamat sensor agar dapat dibedakan dari sensor lain', 'Checksum untuk memeriksa apakah data diterima tanpa kesalahan', 'Nilai ambang suhu yang tersimpan di sensor', 'Perintah untuk menyalakan kipas'], 1],
            [15, 'Jika DHT11 dipakai dalam bentuk sensor 4 pin (bukan modul), jalur datanya perlu diberi resistor pull-up. Fungsi resistor tersebut adalah …', ['Meredam tegangan balik dari motor kipas', 'Menurunkan tegangan 5 V menjadi 3,3 V untuk sensor', 'Membatasi arus yang mengalir ke kipas DC', 'Menjaga jalur data tetap HIGH saat tidak ada komunikasi sehingga pembacaan stabil'], 3],
            [16, 'Sebuah kelompok ingin memakai sistem yang sama untuk memantau suhu ruang pendingin bersuhu −10 °C. Penilaian yang paling tepat adalah …', ['DHT11 tidak sesuai karena suhu −10 °C berada di luar rentang ukurnya', 'DHT11 sesuai karena akurasinya ±2 °C', 'DHT11 sesuai asalkan jeda pembacaan diperpendek', 'DHT11 sesuai asalkan diberi tegangan 5 V'], 0],
            // Bagian 3 — Rangkaian Driver Kipas DC (17-26)
            [17, 'Kipas DC tidak boleh dihubungkan langsung ke pin GPIO ESP32 karena …', ['Kipas DC hanya dapat bekerja dengan sinyal analog', 'Pin GPIO menghasilkan tegangan yang terlalu tinggi untuk kipas', 'Arus yang dibutuhkan kipas jauh melebihi kemampuan arus pin GPIO sehingga pin dapat rusak', 'Kipas DC akan mengganggu sinyal Wi-Fi ESP32'], 2],
            [18, 'Komponen yang dapat dipakai sebagai driver (saklar elektronik) kipas DC adalah …', ['LED indikator', 'Kapasitor elektrolit', 'Resistor pull-up', 'Transistor, MOSFET, atau relay'], 3],
            [19, 'Fungsi dioda flyback yang dipasang pada kipas DC adalah …', ['Membatasi arus dari GPIO ke basis transistor', 'Mengubah arus AC menjadi DC untuk kipas', 'Menaikkan kecepatan putar kipas', 'Meredam tegangan induksi balik (back-EMF) dari kumparan motor saat kipas dimatikan'], 3],
            [20, 'Cara pemasangan dioda flyback yang benar pada kipas DC yang dikendalikan transistor NPN adalah …', ['Paralel dengan kipas, katoda ke kolektor dan anoda ke positif catu daya', 'Seri dengan kipas, katoda menghadap ke ground', 'Paralel dengan kipas, katoda ke sisi positif catu daya dan anoda ke sisi kolektor', 'Seri dengan pin GPIO sebelum resistor basis'], 2],
            [21, 'Resistor yang dipasang antara pin GPIO dan basis transistor NPN berfungsi untuk …', ['Menjaga jalur data DHT11 tetap HIGH', 'Membatasi arus dari GPIO ke basis transistor', 'Menaikkan tegangan GPIO menjadi 12 V', 'Meredam tegangan balik dari motor kipas'], 1],
            [22, 'Kipas DC 12 V dikendalikan ESP32 melalui transistor dengan adaptor 12 V terpisah. Kode sudah benar, tetapi kipas tidak pernah menyala. Ternyata ground ESP32 dan ground adaptor tidak tersambung. Solusinya adalah …', ['Menambah jeda pembacaan sensor', 'Mengganti sensor DHT11 dengan sensor lain', 'Menghubungkan ground ESP32 dengan ground adaptor 12 V (common ground)', 'Menurunkan nilai ambang suhu'], 2],
            [23, 'Pada rangkaian low-side switching dengan transistor NPN, posisi kipas yang benar adalah …', ['Di antara emitor dan ground, sedangkan kolektor ke positif catu daya', 'Di antara positif catu daya dan kolektor, sedangkan emitor ke ground', 'Di antara pin GPIO dan basis transistor', 'Di antara pin data DHT11 dan ground'], 1],
            [24, 'MOSFET jenis logic-level lebih cocok dipakai bersama ESP32 karena …', ['Dapat langsung membaca suhu dari DHT11', 'Tidak memerlukan sambungan ground', 'Dapat menghantar penuh dengan tegangan gate 3,3 V dari ESP32', 'Membutuhkan tegangan gate minimal 12 V'], 2],
            [25, 'Kelompok berencana mengatur kecepatan kipas dengan PWM. Pilihan driver dan alasan yang paling tepat adalah …', ['Resistor biasa, karena dapat mengubah nilai hambatan sesuai duty cycle', 'Relay, karena kontak mekanisnya dapat berpindah ribuan kali per detik', 'Transistor/MOSFET, karena dapat berpindah ON-OFF dengan cepat sesuai sinyal PWM', 'Relay, karena menghasilkan putaran kipas paling halus'], 2],
            [26, 'Pada rangkaian low-side dengan transistor NPN, ketika pin GPIO yang terhubung ke basis diberi logika HIGH, maka …', ['Sensor DHT11 berhenti mengirim data', 'Transistor menghantar sehingga kipas menyala', 'Transistor terputus sehingga kipas mati', 'Kipas berputar terbalik'], 1],
            // Bagian 4 — Logika Kendali dan Flowchart (27-35)
            [27, 'Pada flowchart sistem, langkah "Suhu ≥ 30 °C?" digambarkan dengan simbol …', ['Oval (terminator)', 'Jajar genjang (input/output)', 'Persegi panjang (proses)', 'Belah ketupat (decision)'], 3],
            [28, 'Langkah "Baca suhu dan kelembapan dari DHT11" paling tepat digambarkan dengan simbol …', ['Lingkaran kecil (konektor)', 'Jajar genjang (input/output)', 'Belah ketupat (decision)', 'Oval (terminator)'], 1],
            [29, 'Simbol oval (terminator) pada flowchart digunakan untuk menandai …', ['Pengambilan keputusan', 'Proses perhitungan', 'Awal (Mulai) dan akhir (Selesai) alur', 'Data masukan dari sensor'], 2],
            [30, 'Pada flowchart sistem ini, setelah langkah "Tampilkan data" dan "Delay", alur program seharusnya …', ['Kembali ke langkah membaca sensor DHT11', 'Kembali ke langkah inisialisasi pin', 'Menuju simbol Selesai dan program berhenti', 'Langsung menyalakan kipas tanpa pengecekan'], 0],
            [31, 'Tujuan menerapkan histeresis (ambang ON dan OFF yang berbeda) pada kendali kipas adalah …', ['Meningkatkan akurasi sensor DHT11', 'Membuat kipas berputar lebih cepat', 'Mengurangi konsumsi daya ESP32 saat Wi-Fi aktif', 'Mencegah kipas hidup-mati berulang ketika suhu berfluktuasi di sekitar ambang'], 3],
            [32, 'Kipas diatur menyala saat suhu ≥ 30 °C dan mati saat suhu ≤ 28 °C. Kipas sedang menyala, lalu suhu turun menjadi 29 °C. Status kipas adalah …', ['Tetap menyala', 'Menyala lalu mati bergantian setiap detik', 'Mati', 'Berputar dengan kecepatan setengah'], 0],
            [33, 'Kipas diatur menyala saat suhu ≥ 30 °C dan mati saat suhu ≤ 28 °C. Kipas sedang mati, lalu suhu naik menjadi 29 °C. Status kipas adalah …', ['Berputar dengan kecepatan setengah', 'Menyala', 'Menyala lalu mati bergantian setiap detik', 'Tetap mati'], 3],
            [34, 'Sebuah kelompok hanya memakai satu ambang (kipas ON jika suhu ≥ 30 °C, OFF jika < 30 °C). Saat diuji, suhu berubah-ubah antara 29,9 °C dan 30,1 °C. Analisis yang paling tepat adalah …', ['Kipas akan sering hidup-mati (chattering) karena tidak ada histeresis', 'Kipas akan tetap menyala karena suhu pernah mencapai 30 °C', 'Kipas akan tetap mati karena suhu rata-rata di bawah 30 °C', 'Sensor DHT11 akan berhenti membaca karena suhu tidak stabil'], 0],
            [35, 'Pada flowchart, jika cabang "Data sensor valid?" bernilai Tidak, langkah yang paling tepat adalah …', ['Menghentikan program selamanya', 'Menampilkan pesan gagal baca, lalu kembali membaca sensor setelah jeda', 'Menghapus nilai ambang suhu dari program', 'Menganggap suhu 0 °C lalu membandingkannya dengan ambang'], 1],
            // Bagian 5 — Pemrograman (36-46)
            [36, 'Library yang umum digunakan untuk membaca sensor DHT11 pada Arduino IDE adalah …', ['LiquidCrystal', 'Servo', 'Stepper', 'DHT sensor library (Adafruit)'], 3],
            [37, 'Penulisan deklarasi objek sensor yang benar menggunakan library DHT Adafruit adalah …', ['dht.begin(DHTPIN, DHT11);', 'DHT11 dht = DHT(DHTPIN);', 'DHT dht(DHTPIN, DHT11);', 'DHT dht(DHT11);'], 2],
            [38, 'Fungsi untuk membaca suhu dalam satuan derajat Celsius dengan library DHT Adafruit adalah …', ['dht.readTemperature()', 'dht.readTemperature(true)', 'dht.readHumidity()', 'dht.begin()'], 0],
            [39, 'Fungsi isnan() pada program pembacaan DHT11 digunakan untuk …', ['Mengubah suhu Celsius menjadi Fahrenheit', 'Mengirim data suhu ke Serial Monitor', 'Memeriksa apakah pembacaan sensor gagal (nilainya NaN)', 'Membulatkan nilai suhu ke bilangan bulat'], 2],
            [40, 'Perintah pinMode(FAN_PIN, OUTPUT); di dalam setup() bertujuan untuk …', ['Mengatur pin kipas sebagai output agar dapat mengendalikan driver kipas', 'Membaca nilai suhu dari pin kipas', 'Menghubungkan ESP32 ke jaringan Wi-Fi', 'Mengatur kecepatan kipas menjadi maksimum'], 0],
            [41, 'Kipas dikendalikan transistor NPN dengan konfigurasi low-side. Perintah untuk menyalakan kipas adalah …', ['digitalWrite(FAN_PIN, LOW);', 'analogRead(FAN_PIN);', 'pinMode(FAN_PIN, INPUT);', 'digitalWrite(FAN_PIN, HIGH);'], 3],
            [42, 'Perintah Serial.begin(115200); berfungsi untuk …', ['Menunda program selama 115200 milidetik', 'Memulai komunikasi serial dengan kecepatan 115200 bps', 'Mengatur frekuensi PWM kipas menjadi 115200 Hz', 'Membaca sensor sebanyak 115200 kali'], 1],
            [43, 'Serial Monitor menampilkan karakter acak yang tidak terbaca, padahal program berjalan. Penyebab paling mungkin adalah …', ['Baud rate di Serial Monitor tidak sama dengan nilai pada Serial.begin()', 'Nilai ambang suhu terlalu tinggi', 'Sensor DHT11 rusak', 'Dioda flyback terpasang terbalik'], 0],
            [44, 'Kecepatan kipas diatur dengan PWM pada duty cycle 50%. Artinya …', ['Sensor dibaca 50 kali per detik', 'Tegangan catu daya kipas dinaikkan 50%', 'Sinyal bernilai HIGH selama separuh periode sehingga daya rata-rata ke kipas berkurang dan putarannya lebih lambat', 'Kipas menyala 50 detik lalu mati 50 detik'], 2],
            [45, 'Saat mengunggah program muncul pesan "Failed to connect to ESP32: Timed out waiting for packet header". Langkah yang paling tepat adalah …', ['Menekan dan menahan tombol BOOT pada ESP32 saat proses upload dimulai', 'Menambah nilai delay di dalam loop()', 'Menurunkan nilai ambang suhu kipas', 'Mengganti sensor DHT11 dengan yang baru'], 0],
            [46, 'Perintah delay(2000); di dalam program berarti …', ['Program diulang sebanyak 2000 kali', 'Program menunggu selama 2 detik', 'Program menunggu selama 2000 detik', 'Program menunggu selama 0,2 detik'], 1],
            // Bagian 6 — Pengujian dan Analisis (47-50)
            [47, 'Tujuan membandingkan pembacaan DHT11 dengan termometer/hygrometer pembanding saat pengujian adalah …', ['Menentukan baud rate Serial Monitor', 'Menguji kekuatan arus pin GPIO', 'Mengetahui besar error atau tingkat akurasi pembacaan sensor', 'Menaikkan akurasi DHT11 menjadi ±0,5 °C'], 2],
            [48, 'Saat pengujian akurasi, DHT11 membaca 31 °C, sedangkan termometer pembanding menunjukkan 30 °C. Besar error pembacaan (terhadap nilai pembanding) adalah …', ['3,23%', '1,00%', '3,33%', '0,33%'], 2],
            [49, 'Serial Monitor selalu menampilkan suhu "nan" walaupun program berhasil diunggah. Penyebab yang paling mungkin adalah …', ['Kabel data DHT11 tidak terhubung ke pin yang sesuai dengan program, atau pull-up tidak ada', 'Kipas DC yang dipakai terlalu besar', 'Dioda flyback belum dipasang pada kipas', 'Nilai ambang suhu kipas terlalu tinggi'], 0],
            [50, 'Serial Monitor menunjukkan suhu terbaca benar dan program memberi perintah kipas OFF, tetapi kipas tetap menyala. Bagian yang paling perlu diperiksa adalah …', ['Baud rate Serial Monitor', 'Rangkaian driver kipas, misalnya transistor rusak (kolektor-emitor terhubung singkat) atau salah pengkabelan', 'Versi library DHT yang digunakan', 'Sensor DHT11, karena pasti rusak'], 1],
        ];

        foreach ($questions as [$order, $text, $options, $correctIndex]) {
            $question = $quiz->questions()->create([
                'question_text' => $text,
                'time_limit' => 30,
                'order' => $order - 1,
            ]);

            foreach ($options as $i => $optText) {
                $question->options()->create([
                    'option_text' => $optText,
                    'is_correct' => $i === $correctIndex,
                ]);
            }
        }
    }

    public function down(): void
    {
        $quiz = Quiz::where('title', 'Proyek ESP32 DHT11 Kipas DC')->first();
        $quiz?->questions()->each(fn ($q) => $q->options()->delete());
        $quiz?->questions()->delete();
        $quiz?->delete();
    }
};
