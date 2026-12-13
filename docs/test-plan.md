# Test Plan ParkirPintar

## 1. Latar Belakang dan Tujuan

ParkirPintar adalah aplikasi parkir berbasis Laravel. Pengguna bisa memesan slot (booking), melakukan check-in dan check-out, lalu sistem menghitung tarif dan denda secara otomatis. Administrator mengelola area, slot, dan melihat laporan.

Dosen meminta tim menjalankan automated test yang terhubung ke pipeline Jenkins, sehingga build tidak boleh lanjut ke tahap build image, push, dan deploy kalau test gagal. Test plan ini menjelaskan apa saja yang akan diuji, bagaimana caranya, dan bukti apa yang akan dikumpulkan.

Tujuan pengujian:

1. Memastikan perhitungan tarif dan denda sesuai aturan bisnis.
2. Memastikan alur booking, check-in, dan check-out berjalan benar, termasuk saat datanya tidak valid.
3. Memastikan pembatasan hak akses antara tamu, pengguna, dan administrator.
4. Memenuhi syarat dosen: minimal 5 automated test, dengan minimal 2 test aturan bisnis.
5. Membuktikan bahwa test yang gagal menghentikan pipeline, dan pipeline bisa pulih setelah kesalahan diperbaiki.

## 2. Ruang Lingkup

Fitur yang diuji beserta berkas test yang sudah dibuat Backend:

| Fitur | Jenis uji | Berkas test |
| --- | --- | --- |
| Tarif parkir | Unit | `KalkulatorTarifTest` |
| Denda pelaku dan korban | Unit | `KalkulatorDendaTest` |
| Booking slot | Feature | `BookingTest`, `BookingAksesTest` |
| Check-in dan check-out | Feature | `CheckinBookingTest`, `CheckinTest`, `KarcisAksesTest` |
| Pemindahan booking | Feature | `PemindahanBookingTest` |
| Area dan slot | Feature | `AreaTest` |
| Laporan | Feature | `LaporanTest`, `LaporanDendaTest`, `HalamanAdminTest` |
| Autentikasi dan hak akses | Feature | `AutentikasiTest`, `AksesTest`, `AdminSeederTest` |
| Health check | Feature | `HealthTest` |
| Quality gate dan failure-recovery | Pipeline | Jenkinsfile |

Di luar cakupan: pengujian beban, pengujian keamanan lanjutan, tampilan antarmuka di berbagai perangkat, dan pembangunan Jenkins itu sendiri (tanggung jawab DevOps).

## 3. Aturan Bisnis yang Menjadi Acuan

Angka tarif dan denda di bawah ini diambil dari data uji pada `KalkulatorTarifTest` dan `KalkulatorDendaTest`. Aturan booking dan check-in disimpulkan dari nama-nama test di berkas Feature Test, jadi angka-angkanya masih perlu dikonfirmasi ke Backend.

**Tarif parkir**

| | Motor | Mobil |
| --- | --- | --- |
| Jam pertama | Rp 2.000 | Rp 5.000 |
| Jam berikutnya | Rp 1.000 | Rp 3.000 |
| Batas per 24 jam | Rp 20.000 | Rp 50.000 |

Selain itu, 15 menit pertama gratis (menit ke-16 sudah dikenai tarif jam pertama), durasi dibulatkan ke atas per jam, dan pecahan detik dihitung ke atas (15 menit 1 detik dihitung 16 menit). Batas harian berlaku per blok 24 jam, sehingga mobil yang parkir 25 jam dikenai Rp 55.000.

**Denda**

| | Motor | Mobil |
| --- | --- | --- |
| Pelaku per jam | Rp 10.000 | Rp 20.000 |
| Batas pelaku per 24 jam | Rp 50.000 | Rp 100.000 |
| Korban per jam | Rp 5.000 | Rp 10.000 |
| Batas korban per 24 jam | Rp 25.000 | Rp 50.000 |

Denda dibulatkan ke atas per jam. Kalau kendaraan keluar sebelum denda mulai, denda nol.

**Booking dan check-in** (dari nama test)

- Durasi booking 1 sampai 8 jam, jam mulai harus jam bulat, tidak boleh di masa lalu, dan maksimal 7 hari ke depan.
- Booking harus di dalam jam operasional dan tidak boleh bentrok dengan booking lain di slot yang sama (jeda minimal 1 jam).
- Satu akun hanya boleh punya satu booking aktif, dan satu plat maksimal dua booking aktif.
- Jenis kendaraan harus sesuai jenis slot.
- Check-in diterima mulai 15 menit sebelum jam mulai sampai 30 menit sesudahnya. Lewat dari itu, booking hangus tanpa denda.
- Booking hanya bisa dibatalkan sebelum jam mulai.
- Kalau slot masih ditempati kendaraan lain, booking menunggu. Jika kendaraan penghalang belum keluar setelah 15 menit, booking dibatalkan sistem dan pelaku kena denda.

## 4. Strategi Pengujian

Pengujian memakai pendekatan black-box: kami memeriksa perilaku sistem terhadap aturan bisnis tanpa melihat detail implementasi. Alatnya PHPUnit yang sudah terpasang di Laravel.

Unit test dipakai untuk logika hitung tarif dan denda. Feature test dipakai untuk alur yang melibatkan database dan halaman, dan memakai `RefreshDatabase` sehingga tabel dibuat ulang di setiap test.

Teknik penyusunan test case yang dipakai adalah equivalence partitioning (data valid dan tidak valid) dan boundary value analysis (nilai di sekitar batas, misalnya 15, 16, 60, 61 menit).

Karena Backend sudah menulis 16 berkas test, kerja QA di sini bukan menambah jumlah file, melainkan memeriksa apakah test yang ada sudah mencakup aturan bisnis, mencatat bagian yang belum tercakup, lalu menjalankan dan mendokumentasikan hasilnya.

## 5. Lingkungan Pengujian

| Komponen | Keterangan |
| --- | --- |
| PHP dan framework | PHP 8.4, Laravel 13 (`composer.json` mensyaratkan PHP ^8.4) |
| Test framework | PHPUnit 12 |
| Database | MySQL 8.0.16 ke atas, database `parkirpintar_test` |
| Lingkungan lokal QA | Laragon: PHP 8.4.28, Composer 2.9.2, MySQL 8.4.3 |
| Branch | Dasar `jenkins-ci/cd` (commit `58ba2a4`), branch kerja lokal `qa-local-testing` |
| CI/CD | Jenkins, laporan JUnit di `build/test-results/junit.xml` |
| Perintah | `php artisan test` (lokal), `vendor/bin/phpunit --log-junit` (Jenkins) |

Test memakai MySQL, bukan SQLite, karena aplikasi memakai constraint CHECK dan kolom generated yang berbeda perilakunya di SQLite.

## 6. Skenario Pengujian

Detail data uji dan hasil yang diharapkan ada di `test-case.md`.

| ID | Skenario | Kategori | Jenis |
| --- | --- | --- | --- |
| TS-01 | Tarif motor | Berhasil | Unit |
| TS-02 | Tarif mobil | Berhasil | Unit |
| TS-03 | Gratis 15 menit | Berhasil | Unit |
| TS-04 | Pembulatan durasi | Berhasil | Unit |
| TS-05 | Batas tarif per 24 jam | Berhasil | Unit |
| TS-06 | Denda pelaku | Berhasil | Unit |
| TS-07 | Denda korban | Berhasil | Unit |
| TS-08 | Tanpa denda saat durasi nol atau negatif | Berhasil | Unit |
| TS-09 | Booking valid | Berhasil | Feature |
| TS-10 | Booking ditolak (waktu, durasi, bentrok, jenis kendaraan) | Gagal | Feature |
| TS-11 | Batas booking per akun dan per plat | Gagal | Feature |
| TS-12 | Booking hangus dan pembatalan | Berhasil dan gagal | Feature |
| TS-13 | Check-in valid | Berhasil | Feature |
| TS-14 | Check-in ditolak | Gagal | Feature |
| TS-15 | Check-out dan biaya | Berhasil | Feature |
| TS-16 | Slot terhalang, dibatalkan sistem, denda | Berhasil dan gagal | Feature |
| TS-17 | Autentikasi | Berhasil dan gagal | Feature |
| TS-18 | Hak akses per peran | Berhasil dan gagal | Feature |
| TS-19 | Health check (200 dan 503) | Berhasil dan gagal | Feature |
| TS-20 | Waktu keluar sebelum waktu masuk pada tarif | Gagal | Unit |
| TS-21 | Pipeline berhenti saat test gagal | Gagal | Pipeline |
| TS-22 | Pipeline pulih setelah diperbaiki | Berhasil | Pipeline |

## 7. Kriteria Lulus dan Gagal

Sebuah test case lulus kalau hasil aktualnya sama dengan hasil yang diharapkan, dan gagal kalau berbeda atau muncul error yang tidak diantisipasi. Secara keseluruhan, pengujian dianggap memenuhi syarat apabila:

1. Minimal 5 automated test bisa dijalankan dari terminal, dan minimal 2 di antaranya menguji aturan bisnis.
2. Jenkins menjalankan test sebelum build, push, dan deploy.
3. Test yang gagal membuat pipeline berhenti.
4. Bukti kondisi gagal dan pulih terdokumentasi.

## 8. Rencana Pengujian Gagal dan Pulih

Pengujian ini dilakukan di branch khusus atau lewat pull request yang sudah disepakati tim, tidak langsung di `main`. Tahapannya baru bisa jalan setelah stage Test di Jenkins sudah hijau, karena butuh database.

1. Jalankan pipeline pada kondisi normal sebagai pembanding. Hasil yang diharapkan: stage Test hijau.
2. Ubah sementara batas tarif per 24 jam sehingga tidak sesuai aturan, lalu jalankan pipeline.
3. Pastikan test di `KalkulatorTarifTest` gagal, Jenkins berhenti di stage Test, dan stage Build Image, Push Image, dan Deploy tidak berjalan.
4. Cek bahwa Docker Hub tidak mendapat tag baru dan aplikasi versi lama masih bisa diakses.
5. Kembalikan nilai yang benar dan jalankan ulang pipeline.
6. Pastikan semua stage hijau, termasuk Smoke Test `/health`, dan aplikasi bisa diakses.

## 9. Hasil Awal dan Celah Cakupan

Eksekusi awal di laptop QA (branch `qa-local-testing`, commit dasar `58ba2a4`) menghasilkan 176 test lulus dengan 406 assertion: 23 unit test dan 153 feature test.

Dari pembacaan dua berkas unit test, ada beberapa hal yang belum diuji:

1. Waktu keluar yang sama dengan atau lebih awal dari waktu masuk pada perhitungan tarif. Pada perhitungan denda kasus ini sudah ada.
2. Durasi tepat 24 jam. Yang diuji baru 23 jam dan 25 jam.
3. Tarif mobil untuk durasi 60 menit.

Ketiganya akan disampaikan ke Backend sebagai usulan test tambahan. Pembacaan ini baru mencakup dua berkas unit test, sedangkan isi berkas feature test belum diperiksa.

## 10. Risiko

| Risiko | Dampak | Penanganan |
| --- | --- | --- |
| Stage Test di Jenkins belum punya MySQL | 153 feature test gagal karena database, bukan karena kode | Minta DevOps dan Docker Engineer menyediakan MySQL dan database `parkirpintar_test` |
| User database untuk test punya hak terlalu luas | `RefreshDatabase` bisa menghapus data database lain bila konfigurasi keliru | Batasi hak akses hanya ke `parkirpintar_test`, pisahkan dari user aplikasi |
| Versi PHP dan ekstensi di image stage Test belum dipastikan | `composer install` atau test gagal | Pakai image PHP 8.4 dengan `pdo_mysql`, cek di build pertama |
| Build, Push, Deploy belum dibatasi ke branch utama | Simulasi gagal bisa menimpa image `latest` di Docker Hub | Batasi tiga stage itu ke branch utama sebelum simulasi |
| Aturan bisnis belum dikonfirmasi tertulis | Test case bisa tidak sesuai | Konfirmasi ke Backend |

## 11. Hasil Kerja

- `docs/test-plan.md`: dokumen ini.
- `docs/test-case.md`: daftar test case dan hasil yang diharapkan.
- `docs/test-result.md`: hasil aktual, termasuk bukti gagal dan pulih.
- Folder `tests/`: automated test.
- Screenshot PHPUnit, Jenkins (gagal dan berhasil), Docker Hub, dan aplikasi setelah deploy.
- Laporan JUnit dan log eksekusi sebagai lampiran.
