# ParkirPintar

Sistem Manajemen Parkir Gedung Perkantoran dengan Karcis Digital

ParkirPintar merupakan aplikasi manajemen parkir yang dirancang untuk membantu pengelolaan area parkir gedung perkantoran. Sistem ini menyediakan pengelolaan data parkir, transaksi kendaraan masuk dan keluar, pembayaran tarif parkir, serta pencatatan transaksi melalui karcis atau struk digital.


## Anggota:
| Nama | NIM | Peran Tubes 1 | Peran Tubes 2 |
|---|---|---|---|
| Dwiky Rahman Aji Putra | 102062400146 | Tech Lead / Backend | Cloud Lead |
| Muhammad Hadhie Nurrahman | 102062400076 | DevOps Engineer | PaaS Engineer |
| Muhammad Ihsan Ramadhan | 1204220101 | Container Engineer | IaaS Engineer |
| Hartita Wirastri | 102062400085 | QA Engineer & Tech Writer | Azure Challenge Engineer & Tech Writer |


## Tugas Besar 2: Deploy ke Azure (IaaS dan PaaS)

### URL Aplikasi
| Jalur | URL |
|---|---|
| IaaS (Azure VM + Docker Compose) | http://48.193.41.176/ |
| PaaS (Azure App Service) | https://web-k07-parkirpintar-cc-fhendxfmg9gnaqbt.indonesiacentral-01.azurewebsites.net/ |

### Cek Kesiapan Azure for Students
| Item | Hasil |
|---|---|
| Pemilik langganan | Dwiky Rahman Aji Putra (Cloud Lead) |
| Region | Indonesia Central |
| Sisa kredit | USD 79 |

### Progres per 14 Desember 2026
Target saat ini: minggu ke-2 (jalur IaaS, database terkelola, dan jalur PaaS). Sebagian pekerjaan minggu ke-3 sudah dikerjakan lebih awal.

| Minggu | Pekerjaan | Status | Keterangan |
|---|---|---|---|
| 1 | Cek Kesiapan Azure for Students dan pembagian peran | Selesai | Pemilik, region, dan sisa kredit tercatat di atas |
| 1 | Resource group, tag, Contributor, budget USD 10 | Selesai | Resource group, tag, role Contributor anggota, dan budget sudah dibuat |
| 1-2 | IaaS: Azure VM + Docker Compose | Selesai | Aplikasi online lewat IP publik, `/health` database `up`. Uji persistensi dan restart sudah dilakukan |
| 2 | Database terkelola (Flexible Server) | Sudah terhubung | Berhasil diuji pada 13 Desember, saat ini sengaja dimatikan. Firewall sudah diatur. Migrasi dan seeder masih diproses |
| 2 | PaaS: App Service + GitHub Actions | Sudah berjalan | Berhasil pada 13 Desember. Saat ini sengaja dimatikan, akan dinyalakan kembali saat penilaian |
| 3 | Tantangan Azure: Key Vault + Managed Identity | Selesai | Sudah diterapkan, bukti untuk laporan sedang dikumpulkan |
| 3 | Uji CI/CD (waktu push sampai live) | Belum | |
| 4 | Perbandingan IaaS vs PaaS, estimasi biaya, laporan PDF | Dalam proses | Masih draf |

### Resource Azure
| Resource | Nama |
|---|---|
| Resource group | `rg-k07-parkirpintar` |
| Virtual Machine | `vm-k07-parkirpintar` |
| App Service Plan | `asp-k07-parkirpintar` |
| Web App | `web-k07-parkirpintar-cc` |
| Database (Flexible Server) | `db-k07-parkirpintar` |
| Key Vault | `kv-k07-parkirpintar` |

### Tantangan Azure: Key Vault + Managed Identity
Kebutuhan bisnis: password database tidak boleh terlihat di konfigurasi.

Penerapan:
1. Web App memakai system-assigned managed identity.
2. Identity tersebut diberi role *Key Vault Secrets User* pada Key Vault.
3. Password database disimpan sebagai secret di Key Vault.
4. App setting `DB_PASSWORD` hanya berisi Key Vault reference.

### Rencana Selanjutnya
- [ ] Menyalakan kembali layanan PaaS dan menguji semua fitur serta `/health` sebelum penilaian
- [ ] Mengumpulkan bukti tantangan Key Vault untuk laporan
- [ ] Melengkapi bukti tata kelola: screenshot tag dan role assignment, serta budget
- [ ] Uji CI/CD dan catat waktu dari push sampai live
- [ ] Menyelesaikan tabel IaaS vs PaaS, estimasi biaya, dan rekomendasi
- [ ] Menyusun laporan PDF
- [ ] Stop (deallocate) VM dan Flexible Server setelah pengujian


## Tech Stack
- Backend: Laravel 13, PHP 8.3
- Database: MySQL
- Container: Docker, Docker Compose
- CI/CD: Jenkins, GitHub Webhook, Ngrok, Docker Hub, GitHub Actions
- Cloud: Azure VM, Azure App Service, Azure Database for MySQL Flexible Server, Azure Key Vault
- Testing: PHPUnit (laporan JUnit XML)
- AI: ChatGPT, Claude


## Fitur
- [x] CRUD area parkir dan kapasitas per jenis kendaraan
- [x] Check-in kendaraan (plat nomor, jenis)
- [x] Check-out dengan perhitungan tarif
- [x] Laporan okupansi dan pendapatan


## Aturan Bisnis
- Tarif motor/mobil, pembulatan jam ke atas, tarif maksimal harian
- 15 menit pertama gratis
- Check-in ditolak jika area penuh atau plat masih di dalam
