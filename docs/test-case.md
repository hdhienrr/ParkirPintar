# Test Case ParkirPintar

## 1. Pengantar

Dokumen ini berisi daftar test case untuk skenario yang ada di `test-plan.md`. Hasil aktual dan status lulus atau gagal dicatat terpisah di `test-result.md`.

Beberapa catatan cara membaca dokumen ini:

- Nilai tarif dan denda pada Bagian 2 dan 3 diambil dari data uji di `KalkulatorTarifTest` dan `KalkulatorDendaTest`.
- Test case feature pada Bagian 4 sampai 7 disusun dari nama test di berkas feature test. Isi detail berkas tersebut belum diperiksa satu per satu, jadi kolom cakupannya perlu dicocokkan lagi pada audit lanjutan.
- Kolom Cakupan berisi tiga kemungkinan: **Ada** (sudah ada automated test), **Belum** (belum ada test otomatisnya), dan **Manual** (diuji lewat Jenkins).

## 2. Perhitungan Tarif

Berkas: `tests/Unit/KalkulatorTarifTest.php`. Semua kasus dipanggil lewat `KalkulatorTarif::hitung` dengan tarif motor (jam pertama Rp 2.000, berikutnya Rp 1.000, batas Rp 20.000) dan tarif mobil (Rp 5.000, Rp 3.000, batas Rp 50.000).

| ID | Skenario | Data uji | Hasil yang diharapkan | Cakupan |
| --- | --- | --- | --- | --- |
| TC-01 | TS-03 | Motor, 15 menit | Rp 0 | Ada |
| TC-02 | TS-03 | Motor, 16 menit | Rp 2.000 | Ada |
| TC-03 | TS-01 | Motor, 60 menit | Rp 2.000 | Ada |
| TC-04 | TS-04 | Motor, 61 menit | Rp 3.000 (dibulatkan 2 jam) | Ada |
| TC-05 | TS-01 | Motor, 5 jam | Rp 6.000 | Ada |
| TC-06 | TS-05 | Motor, 23 jam | Rp 20.000 (kena batas) | Ada |
| TC-07 | TS-04 | Motor, 15 menit 1 detik | Durasi 16 menit, Rp 2.000 | Ada |
| TC-08 | TS-05 | Motor, tepat 24 jam | Rp 20.000 (perlu konfirmasi) | Belum |
| TC-09 | TS-03 | Mobil, 15 menit | Rp 0 | Ada |
| TC-10 | TS-02 | Mobil, 60 menit | Rp 5.000 | Belum |
| TC-11 | TS-04 | Mobil, 121 menit | Rp 11.000 (dibulatkan 3 jam) | Ada |
| TC-12 | TS-05 | Mobil, 16 jam | Rp 50.000 (tepat di batas) | Ada |
| TC-13 | TS-05 | Mobil, 20 jam | Rp 50.000 (kena batas) | Ada |
| TC-14 | TS-05 | Mobil, 25 jam | Rp 55.000 (1 blok 24 jam + 1 jam) | Ada |
| TC-15 | TS-20 | Waktu keluar 5 menit sebelum waktu masuk | Ditolak atau Rp 0, tidak boleh negatif (perlu konfirmasi) | Belum |

## 3. Perhitungan Denda

Berkas: `tests/Unit/KalkulatorDendaTest.php`. Denda pelaku motor Rp 10.000 per jam (batas Rp 50.000), pelaku mobil Rp 20.000 (batas Rp 100.000), korban motor Rp 5.000 (batas Rp 25.000), korban mobil Rp 10.000 (batas Rp 50.000).

| ID | Skenario | Data uji | Hasil yang diharapkan | Cakupan |
| --- | --- | --- | --- | --- |
| TC-16 | TS-06 | Pelaku motor, 1 menit | Rp 10.000 (dibulatkan 1 jam) | Ada |
| TC-17 | TS-06 | Pelaku motor, 60 menit | Rp 10.000 | Ada |
| TC-18 | TS-06 | Pelaku motor, 61 menit | Rp 20.000 | Ada |
| TC-19 | TS-06 | Pelaku motor, 8 jam | Rp 50.000 (kena batas) | Ada |
| TC-20 | TS-06 | Pelaku motor, 25 jam | Rp 60.000 (1 blok + 1 jam) | Ada |
| TC-21 | TS-06 | Pelaku motor, 48 jam | Rp 100.000 (2 blok penuh) | Ada |
| TC-22 | TS-06 | Pelaku mobil, 3 jam | Rp 60.000 | Ada |
| TC-23 | TS-07 | Korban mobil, 3 jam | Rp 30.000 | Ada |
| TC-24 | TS-07 | Korban mobil, 6 jam | Rp 50.000 (kena batas) | Ada |
| TC-25 | TS-07 | Korban motor, 30 menit | Rp 5.000 | Ada |
| TC-26 | TS-08 | Korban mobil, keluar sebelum denda mulai | Rp 0 | Ada |
| TC-27 | TS-08 | Korban mobil, keluar tepat saat denda mulai | Rp 0 | Ada |

## 4. Booking

Berkas: `BookingTest`, `BookingAksesTest`.

| ID | Skenario | Kondisi | Hasil yang diharapkan | Cakupan |
| --- | --- | --- | --- | --- |
| TC-28 | TS-09 | Booking slot yang bebas | Berhasil | Ada |
| TC-29 | TS-09 | Booking tepat 7 hari ke depan | Diterima | Ada |
| TC-30 | TS-09 | Jeda tepat 1 jam dengan booking lain, atau booking setelah booking sebelumnya selesai | Diterima | Ada |
| TC-31 | TS-10 | Slot sama bentrok, atau jeda kurang dari 1 jam | Ditolak | Ada |
| TC-32 | TS-10 | Sebelum jam buka, atau selesai setelah jam tutup | Ditolak | Ada |
| TC-33 | TS-10 | Durasi di bawah 1 jam atau di atas 8 jam | Ditolak | Ada |
| TC-34 | TS-10 | Booking di masa lalu atau lebih dari 7 hari ke depan | Ditolak | Ada |
| TC-35 | TS-10 | Jam mulai bukan jam bulat | Ditolak | Ada |
| TC-36 | TS-10 | Jenis kendaraan tidak sesuai slot, atau semua slot sudah terbooking | Ditolak | Ada |
| TC-37 | TS-11 | Akun masih punya booking aktif lalu booking lagi | Ditolak | Ada |
| TC-38 | TS-11 | Booking lagi setelah booking sebelumnya selesai, dibatalkan, hangus, atau dibatalkan sistem | Diterima | Ada |
| TC-39 | TS-11 | Plat sama pada booking aktif kedua | Diterima | Ada |
| TC-40 | TS-11 | Plat sama pada booking aktif ketiga | Ditolak | Ada |
| TC-41 | TS-12 | Tidak ada check-in sampai 30 menit setelah jam mulai | Booking hangus | Ada |
| TC-42 | TS-12 | Tepat 30 menit setelah jam mulai | Belum hangus | Ada |
| TC-43 | TS-12 | Pemilik membatalkan sebelum jam mulai | Berhasil | Ada |
| TC-44 | TS-12 | Pembatalan setelah jam mulai, atau oleh pengguna lain | Ditolak | Ada |

## 5. Check-in, Check-out, dan Slot Terhalang

Berkas: `CheckinBookingTest`, `CheckinTest`, `PemindahanBookingTest`.

| ID | Skenario | Kondisi | Hasil yang diharapkan | Cakupan |
| --- | --- | --- | --- | --- |
| TC-45 | TS-13 | Check-in 15 menit sebelum jam mulai | Diterima, karcis terbit | Ada |
| TC-46 | TS-13 | Check-in terlambat sampai 30 menit | Diterima | Ada |
| TC-47 | TS-14 | Check-in lebih awal dari 15 menit | Ditolak | Ada |
| TC-48 | TS-14 | Kode booking tidak ada, atau tanpa booking | Ditolak | Ada |
| TC-49 | TS-14 | Plat masih tercatat di dalam, slot terisi, atau area penuh | Ditolak | Ada |
| TC-50 | TS-14 | Jenis kendaraan tidak sesuai slot | Ditolak | Ada |
| TC-51 | TS-15 | Check-out | Durasi dan biaya dihitung dari waktu nyata | Ada |
| TC-52 | TS-15 | Check-out dua kali | Ditolak | Ada |
| TC-53 | TS-15 | Plat masuk lagi setelah check-out | Dicatat sebagai transaksi baru | Ada |
| TC-54 | TS-16 | Slot masih ditempati saat booking berikutnya tiba | Booking menunggu | Ada |
| TC-55 | TS-16 | Penghalang keluar dalam 15 menit | Booking berikutnya langsung check-in tanpa denda | Ada |
| TC-56 | TS-16 | Penghalang belum keluar setelah 15 menit | Booking berikutnya dibatalkan sistem | Ada |
| TC-57 | TS-16 | Tandai keluar dalam 15 menit setelah dibatalkan | Tanpa biaya | Ada |
| TC-58 | TS-16 | Tandai keluar setelah 15 menit | Kena denda korban per jam | Ada |
| TC-59 | TS-16 | Memindahkan booking ke slot bebas | Berhasil | Ada |
| TC-60 | TS-16 | Memindahkan ke slot bentrok, terisi, atau berjenis lain | Ditolak | Ada |

## 6. Autentikasi dan Hak Akses

Berkas: `AutentikasiTest`, `AksesTest`, `AdminSeederTest`, `KarcisAksesTest`, `BookingAksesTest`.

| ID | Skenario | Kondisi | Hasil yang diharapkan | Cakupan |
| --- | --- | --- | --- | --- |
| TC-61 | TS-17 | Mendaftar dengan data valid | Akun pengguna dibuat dan langsung masuk | Ada |
| TC-62 | TS-17 | Mendaftar dengan peran administrator | Tetap menjadi pengguna biasa | Ada |
| TC-63 | TS-17 | Kata sandi kurang dari 8 karakter | Ditolak | Ada |
| TC-64 | TS-17 | Kata sandi tersimpan | Dalam bentuk hash | Ada |
| TC-65 | TS-17 | Masuk dengan kata sandi benar dan salah | Berhasil dan ditolak | Ada |
| TC-66 | TS-17 | Terlalu banyak percobaan masuk yang gagal | Akses dikunci | Ada |
| TC-67 | TS-17 | Admin dibuat dari konfigurasi env, dan env kosong | Dibuat, dan tidak dibuat bila kosong | Ada |
| TC-68 | TS-18 | Tamu membuka halaman yang butuh login | Dialihkan ke halaman masuk | Ada |
| TC-69 | TS-18 | Pengguna biasa membuka halaman administrator | Ditolak | Ada |
| TC-70 | TS-18 | Administrator membuka halaman administrator | Berhasil | Ada |
| TC-71 | TS-18 | Pemilik membuka karcis dan bukti booking sendiri | Berhasil | Ada |
| TC-72 | TS-18 | Pengguna membuka karcis atau bukti booking orang lain | Ditolak | Ada |
| TC-73 | TS-18 | Administrator membuka karcis dan bukti booking siapa pun | Berhasil | Ada |

## 7. Health Check, Area, dan Laporan

| ID | Skenario | Kondisi | Hasil yang diharapkan | Berkas | Cakupan |
| --- | --- | --- | --- | --- | --- |
| TC-74 | TS-19 | Database terhubung | Respons 200 | `HealthTest` | Ada |
| TC-75 | TS-19 | Database tidak terhubung | Respons 503 | `HealthTest` | Ada |
| TC-76 | Area | Membuat area baru beserta slot | Berhasil | `AreaTest` | Ada |
| TC-77 | Area | Lantai sudah ada, atau jumlah slot bukan kelipatan zona | Ditolak | `AreaTest` | Ada |
| TC-78 | Area | Menghapus area yang punya riwayat parkir | Ditolak | `AreaTest` | Ada |
| TC-79 | Laporan | Pendapatan parkir tidak memasukkan denda | Denda dilaporkan terpisah per hari | `LaporanDendaTest` | Ada |
| TC-80 | Laporan | Okupansi dan pendapatan | Dijumlahkan per area, jenis, dan hari check-out | `LaporanTest` | Ada |

## 8. Pipeline (Quality Gate)

Dikerjakan manual lewat Jenkins di branch yang disepakati tim, dan baru bisa dijalankan setelah stage Test di Jenkins sudah punya database.

| ID | Skenario | Langkah | Hasil yang diharapkan | Cakupan |
| --- | --- | --- | --- | --- |
| TC-81 | TS-22 | Jalankan pipeline pada kondisi normal di branch pengujian | Semua test lulus (176), stage Test hijau, laporan JUnit terbaca | Manual |
| TC-82 | TS-21 | Ubah sementara batas tarif per 24 jam, commit ke branch pengujian, jalankan pipeline | Test di `KalkulatorTarifTest` gagal, stage Test merah, stage Build Image, Push Image, dan Deploy tidak berjalan, tidak ada tag baru di Docker Hub, aplikasi lama tetap berjalan | Manual |
| TC-83 | TS-22 | Kembalikan nilai yang benar, commit, jalankan ulang pipeline | Semua test lulus, semua stage hijau termasuk Smoke Test `/health`, tag baru muncul di Docker Hub, aplikasi bisa diakses | Manual |

## 9. Ringkasan

Dari 83 test case, 77 sudah punya automated test, 3 belum (TC-08, TC-10, TC-15), dan 3 dikerjakan manual lewat Jenkins (TC-81 sampai TC-83). Ketiga celah akan diusulkan ke Backend sebagai test tambahan. Status "Ada" pada bagian feature masih berdasarkan nama test dan akan diverifikasi lagi terhadap isi berkasnya.
