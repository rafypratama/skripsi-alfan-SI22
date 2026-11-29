# Prompt Laravel: SPK Pemilihan E-Wallet Terbaik (SAW)

Kerjakan proyek ini **bertahap per fase** (lihat bagian 8). Selesaikan satu fase, tunggu saya cek, baru lanjut ke fase berikutnya. Jangan mengerjakan semua fase sekaligus.

Aplikasi ini untuk skripsi mahasiswa, jadi harus **sederhana, mudah dibaca, dan mudah dijelaskan saat sidang**. Jangan menambah fitur di luar yang tertulis di sini.

---

## 1. Keputusan final

- Judul: Sistem Pendukung Keputusan Pemilihan E-Wallet Terbaik pada Mahasiswa Universitas Bahaudin Mudhary Madura Menggunakan Metode Simple Additive Weighting (SAW).
- Alternatif: A1 DANA, A2 OVO, A3 GoPay, A4 ShopeePay.
- Kriteria:

| Kode | Kriteria | Atribut |
|---|---|---|
| C1 | Kemudahan Penggunaan | benefit |
| C2 | Manfaat/Fitur | benefit |
| C3 | Keamanan & Privasi | benefit |
| C4 | Biaya Admin | cost |
| C5 | Promo & Cashback | benefit |

- Bobot kriteria disimpan di database dan bisa diubah admin. Total bobot harus 100.
  **Nilai awal bobot di seeder adalah placeholder, ganti sesuai Tabel 3.2 di BAB III skripsi.** Placeholder: C1 30, C2 25, C3 20, C4 10, C5 15.
- Ada 2 peran: **admin** dan **mahasiswa** (responden).
- Aplikasi web biasa dengan halaman Blade. Bukan API, tidak perlu REST, tidak perlu JavaScript framework.

## 2. Stack

- Laravel 11, PHP 8.2+, MySQL.
- Tampilan: Blade + Bootstrap 5 (file CSS Bootstrap disimpan lokal di folder `public`, bukan CDN).
- Login memakai session bawaan Laravel (`Auth`), dibuat manual tanpa Breeze/Jetstream/Livewire.
- Tanpa Service, Repository, DTO, atau pola arsitektur lain. Logika cukup di controller.
- Semua konfigurasi dan rahasia (koneksi database, password admin awal) **dibaca dari `.env`**, jangan ditulis di kode. Siapkan `.env.example` dengan nilai kosong, termasuk `ADMIN_USERNAME` dan `ADMIN_PASSWORD` untuk seeder.

## 3. Skema database

Nama tabel dan kolom harus **persis sama dengan PDM**. Pakai migration.

**users**
- id_user (PK, increments)
- nama varchar(100)
- username varchar(50) unique
- password varchar(255)
- role enum('admin','mahasiswa')

**responden**
- id_responden (PK)
- id_user (FK ke users, unique, onDelete cascade)
- nama_responden varchar(100)
- npm varchar(20)
- program_studi varchar(50)
- fakultas varchar(50)
- tgl_isi datetime nullable (diisi saat kuesioner dikirim)

**alternatif**
- id_alternatif (PK)
- kode_alternatif varchar(5)
- nama_alternatif varchar(50)

**kriteria**
- id_kriteria (PK)
- kode_kriteria varchar(5)
- nama_kriteria varchar(100)
- atribut enum('benefit','cost')
- bobot decimal(5,2)

**penilaian**
- id_penilaian (PK)
- id_responden (FK, onDelete cascade)
- id_alternatif (FK)
- id_kriteria (FK)
- nilai tinyint (1 sampai 5)
- unique gabungan (id_responden, id_alternatif, id_kriteria)

**hasil_saw**
- id_hasil (PK)
- id_alternatif (FK)
- nilai_preferensi decimal(10,4)
- peringkat int
- tgl_hitung datetime

Model Eloquent: `User`, `Responden`, `Alternatif`, `Kriteria`, `Penilaian`, `HasilSaw`. Set `$table` dan `$primaryKey` sesuai nama di atas, `$timestamps = false`.

Seeder: 1 akun admin (dari `.env`), 4 alternatif, 5 kriteria.

## 4. Aturan bisnis

1. Login memakai username dan password. Setelah login, admin ke halaman admin, mahasiswa ke halaman kuesioner. Mahasiswa tidak boleh membuka halaman admin, dan sebaliknya.
2. Mahasiswa bisa daftar sendiri lewat halaman registrasi (nama, NPM, program studi, fakultas, username, password). Saat daftar, sistem membuat 1 baris `users` (role mahasiswa) dan 1 baris `responden`.
3. Setiap mahasiswa mengisi kuesioner **satu kali**. Kuesioner berisi nilai 1 sampai 5 untuk setiap kombinasi alternatif x kriteria (4 x 5 = 20 isian). Semua isian wajib diisi. Setelah terkirim, halaman kuesioner hanya menampilkan pesan bahwa sudah mengisi, dan `tgl_isi` terisi.
4. Pada kriteria C4 (Biaya Admin, cost), nilai yang lebih besar berarti biaya lebih mahal. Tulis petunjuk ini di halaman kuesioner.
5. Admin tidak bisa menghapus alternatif atau kriteria yang sudah dipakai di tabel `penilaian`. Tampilkan pesan.
6. Perhitungan SAW (dijalankan admin lewat tombol "Hitung SAW"):
   - Matriks keputusan X: `xij` = rata-rata nilai semua responden untuk alternatif i pada kriteria j.
   - Normalisasi R: benefit `rij = xij / max(xj)`, cost `rij = min(xj) / xij`.
   - Preferensi: `Vi = jumlah dari (wj x rij)`, dengan `wj = bobot / 100`.
   - Urutkan Vi dari terbesar, peringkat 1 adalah e-wallet terbaik.
   - Sebelum hitung, cek: ada minimal 1 responden yang sudah mengisi, dan total bobot = 100. Kalau tidak, tampilkan pesan dan batalkan.
   - Hasil lama di `hasil_saw` dihapus, lalu hasil baru disimpan. Bulatkan 4 angka di belakang koma.
7. Halaman hasil perankingan bisa dilihat admin dan mahasiswa. Menampilkan: matriks keputusan X, matriks normalisasi R, tabel nilai preferensi dan peringkat, serta kalimat kesimpulan "E-wallet terbaik adalah ...".
8. Cetak laporan = halaman hasil dengan tombol "Cetak" (`window.print()`) dan CSS print sederhana (sembunyikan menu dan tombol). Tidak perlu PDF.

## 5. Daftar route

| Method | URL | Keterangan | Akses |
|---|---|---|---|
| GET/POST | /login | Login | tamu |
| GET/POST | /daftar | Registrasi mahasiswa | tamu |
| POST | /logout | Logout | login |
| GET | /admin | Beranda admin (jumlah alternatif, kriteria, responden) | admin |
| resource | /admin/alternatif | Tambah, ubah, hapus, daftar | admin |
| resource | /admin/kriteria | Tambah, ubah, hapus, daftar (termasuk bobot) | admin |
| GET | /admin/penilaian | Daftar responden dan status pengisian | admin |
| GET/PUT | /admin/penilaian/{id_responden} | Lihat dan ubah nilai satu responden | admin |
| DELETE | /admin/penilaian/{id_responden} | Hapus penilaian satu responden | admin |
| POST | /admin/hitung | Jalankan perhitungan SAW | admin |
| GET | /hasil | Hasil perankingan (dan tombol cetak) | admin, mahasiswa |
| GET/POST | /kuesioner | Isi kuesioner | mahasiswa |

Pakai middleware sederhana untuk cek role (boleh 1 middleware `role:admin` dan `role:mahasiswa`).

## 6. Spesifikasi tampilan

Tampilan harus polos seperti aplikasi kampus pada umumnya.

- Latar putih. Warna lain hanya abu-abu muda (`#f2f2f2`) untuk header tabel dan biru standar Bootstrap untuk tombol utama. Merah standar untuk tombol hapus.
- **Tidak ada warna gelap** (tidak ada navbar hitam, sidebar gelap, atau dark mode). Navbar pakai latar terang.
- **Tidak ada gradasi**, bayangan tebal, sudut membulat besar, animasi, atau efek hover yang mencolok.
- Font normal bawaan Bootstrap atau Arial, ukuran biasa. Jangan pakai Google Fonts. Jangan pakai icon library atau emoji.
- Susunan halaman: navbar atas berisi nama aplikasi dan menu teks biasa, lalu isi halaman di dalam container Bootstrap. Tanpa sidebar.
- Tabel Bootstrap biasa (`table table-bordered`). Form satu kolom, label di atas isian.
- Teks memakai bahasa Indonesia sehari-hari yang singkat. Contoh: "Data berhasil disimpan", "Username atau password salah". Jangan pakai kalimat promosi, slogan, atau kata seperti "Selamat datang di platform".
- Pesan sukses dan error tampil sebagai alert Bootstrap biasa di atas halaman.

## 7. Gaya penulisan kode

Kode harus terlihat seperti ditulis mahasiswa, bukan hasil generator.

- Nama variabel dan fungsi singkat, mengikuti nama tabel (`$alternatif`, `$kriteria`, `$nilai`). Tidak perlu nama panjang yang berlebihan.
- Komentar sedikit, bahasa Indonesia, hanya di bagian yang perlu (misalnya langkah normalisasi). Jangan pakai docblock panjang pada setiap method.
- Satu controller per fitur. Perhitungan SAW ditulis berurutan dalam satu method `hitung` di `HasilController` supaya mudah diikuti dan dijelaskan.
- Validasi pakai `$request->validate()` dengan pesan error bahasa Indonesia sederhana.
- Jangan tambah package di luar bawaan Laravel.

## 8. Fase pengerjaan

Setiap fase selesai kalau kriteria selesainya terpenuhi. Setelah itu berhenti dan laporkan singkat apa yang sudah dibuat.

**Fase 1. Dasar proyek dan login**
- Buat proyek, migration semua tabel, model, seeder (admin, alternatif, kriteria), `.env.example`.
- Halaman login, registrasi mahasiswa, logout, middleware role, layout dasar.
- Selesai jika: `php artisan migrate --seed` berjalan tanpa error, admin bisa login, mahasiswa bisa daftar lalu login, dan masing-masing diarahkan ke halaman yang benar.

**Fase 2. Data master**
- CRUD alternatif dan kriteria (bobot ikut diubah di sini), aturan nomor 5 di bagian 4.
- Selesai jika: data bisa ditambah, diubah, dihapus; data yang sudah dipakai penilaian tidak bisa dihapus; total bobot ditampilkan di halaman kriteria.

**Fase 3. Kuesioner dan data penilaian**
- Halaman kuesioner mahasiswa (20 isian), simpan ke `penilaian`, isi `tgl_isi`.
- Halaman admin: daftar responden, lihat, ubah, dan hapus penilaian.
- Selesai jika: mahasiswa tidak bisa mengisi dua kali, isian kosong ditolak, dan admin bisa melihat serta mengubah nilai responden.

**Fase 4. Perhitungan SAW, hasil, dan cetak**
- Tombol hitung, halaman hasil (matriks X, matriks R, nilai preferensi, peringkat, kesimpulan), tombol cetak.
- Selesai jika: hasil sama dengan contoh uji di bagian 9, dan hasil lama tertimpa saat dihitung ulang.

**Fase 5. Perapian dan pengujian**
- Cek semua alur di bagian 9, rapikan tampilan sesuai bagian 6, tulis `README.md` pendek (cara install, migrate, akun admin dari `.env`).
- Selesai jika: semua daftar uji manual lolos.

## 9. Pengujian

**Contoh uji perhitungan** (pakai bobot 30, 25, 20, 10, 15 dan matriks X berikut, tanpa membaca dari responden). Buat satu feature test yang memeriksa hasil ini.

| | C1 | C2 | C3 | C4 | C5 |
|---|---|---|---|---|---|
| A1 DANA | 4 | 4 | 4 | 2 | 4 |
| A2 OVO | 3 | 3 | 4 | 2 | 3 |
| A3 GoPay | 5 | 4 | 3 | 3 | 5 |
| A4 ShopeePay | 4 | 5 | 5 | 4 | 3 |

Hasil yang benar: A3 GoPay 0,8367 (peringkat 1), A4 ShopeePay 0,8300 (2), A1 DANA 0,8200 (3), A2 OVO 0,6800 (4).

**Uji manual:**
1. Login admin benar dan salah.
2. Mahasiswa daftar, login, mengisi kuesioner, lalu mencoba mengisi lagi (harus ditolak).
3. Mahasiswa membuka `/admin` (harus ditolak). Admin membuka `/kuesioner` (harus ditolak).
4. Hapus alternatif yang sudah dinilai (harus ditolak).
5. Hitung SAW saat belum ada responden (harus muncul pesan). Hitung SAW saat total bobot bukan 100 (harus muncul pesan).
6. Hitung SAW dua kali berturut-turut (hasil tidak dobel).
7. Tombol cetak menampilkan hasil tanpa menu dan tombol.

## 10. Di luar cakupan

Jangan dibuat: API/token, notifikasi, email, lupa password, upload foto, grafik, ekspor Excel/PDF, multi bahasa, dark mode, dashboard berisi banyak kartu statistik, fitur kelola user oleh admin, dan metode selain SAW.
