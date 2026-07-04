# Task: Membuat Landing Page Website Thifan Po Khan

## Tujuan

Membuat Landing Page publik sebagai halaman utama website Thifan Po Khan yang berfungsi sebagai media informasi, branding, dokumentasi kegiatan, serta pintu masuk pendaftaran calon pelatih.

Landing page harus memiliki desain modern, responsif, cepat diakses, dan mudah dikelola melalui panel admin.

---

# Scope Pekerjaan

## 1. Routing

Buat halaman publik baru:

```
/
```

Landing page ini dapat diakses tanpa login.

---

# 2. Hero Section

Menampilkan:

* Judul utama
* Subjudul
* Background image atau video
* Tombol:

  * Daftar Menjadi Pelatih
  * Tentang Kami

Konten hero harus dapat diubah melalui panel admin.

---

# 3. Tentang Thifan Po Khan

Section yang menjelaskan:

* Sejarah singkat
* Visi
* Misi
* Nilai-nilai organisasi
* Tujuan pembinaan

Tambahkan foto pendukung.

Semua konten dikelola dari Admin Panel.

---

# 4. Profil Organisasi

Menampilkan informasi seperti:

* Tahun berdiri
* Jumlah Lanah
* Jumlah Pelatih
* Jumlah Santri
* Wilayah Pembinaan

Gunakan card statistic yang menarik.

---

# 5. Program Kepelatihan

Menampilkan daftar program yang dimiliki.

Contoh:

* Tahsin
* Tahfidz
* Tarbiyah
* Pembinaan Akhlaq
* Leadership
* Kegiatan Outdoor

Setiap program memiliki:

* Icon
* Judul
* Deskripsi singkat

---

# 6. Dokumentasi Kegiatan

Buat section galeri.

Fitur:

* Grid Gallery
* Lightbox Preview
* Pagination / Load More

Data berasal dari database.

Field:

* Judul
* Foto
* Deskripsi
* Tanggal

Admin dapat CRUD dokumentasi.

---

# 7. Testimoni

Menampilkan testimoni dari:

* Pelatih
* Orang Tua
* Santri

Field:

* Nama
* Foto
* Jabatan
* Isi Testimoni

Menggunakan slider/carousel.

---

# 8. Statistik

Menampilkan counter animasi.

Contoh:

* Jumlah Pelatih
* Jumlah Santri
* Jumlah Lanah
* Jumlah Kegiatan
* Tahun Pengabdian

Counter menggunakan animasi saat section muncul.

---

# 9. Call To Action

Section khusus mengajak pengunjung menjadi pelatih.

Isi:

* Judul
* Penjelasan
* Tombol Daftar Pelatih

---

# 10. Formulir Pendaftaran Pelatih

Landing page menyediakan formulir pendaftaran online.

Field minimal:

## Data Pribadi

* Nama Lengkap
* Tempat Lahir
* Tanggal Lahir
* Jenis Kelamin
* Nomor WhatsApp
* Email
* Alamat Lengkap
* Domisili

---

## Data Kepelatihan

* Pendidikan Terakhir
* Pekerjaan
* Pengalaman Mengajar
* Hafalan Al-Qur'an
* Kemampuan Tahsin
* Lanah yang diminati (multi select)
* Motivasi Menjadi Pelatih

---

## Upload Dokumen

* Foto Diri
* KTP
* CV (opsional)

---

## Validasi

* Semua field wajib divalidasi.
* Upload file memiliki batas ukuran.
* Nomor WhatsApp harus unik.
* Email harus unik.

---

## Setelah Submit

Status otomatis:

```
Menunggu Verifikasi
```

Data masuk ke tabel pendaftaran pelatih.

Belum langsung menjadi data pelatih aktif.

---

# 11. Alur Pendaftaran

Landing Page

↓

Isi Form

↓

Submit

↓

Status:
Menunggu Verifikasi

↓

Admin Review

↓

Approve / Reject

↓

Jika Approve

↓

Generate Data Pelatih

↓

Generate Draft SK

↓

Approval SK

↓

Pelatih Aktif

---

# 12. Footer

Berisi:

* Logo
* Tentang singkat
* Menu Navigasi
* Kontak
* Email
* Nomor WhatsApp
* Alamat
* Google Maps
* Sosial Media
* Copyright

---

# Admin Panel

Tambahkan menu baru:

## Landing Page

* Hero
* Tentang
* Profil Organisasi
* Program
* Statistik
* Dokumentasi
* Testimoni
* Footer

Semua dapat diubah tanpa mengubah source code.

---

## Dokumentasi

CRUD:

* Tambah
* Edit
* Hapus

Field:

* Judul
* Deskripsi
* Foto
* Tanggal

---

## Testimoni

CRUD:

* Nama
* Foto
* Jabatan
* Isi

---

# Database

Tambahkan tabel:

## landing_settings

Untuk menyimpan seluruh konfigurasi landing page.

---

## galleries

Dokumentasi kegiatan.

---

## testimonials

Data testimoni.

---

## trainer_registrations

Data calon pelatih.

Status:

* Pending
* Approved
* Rejected

---

# Non Functional Requirement

* Responsive Mobile First
* SEO Friendly
* Lazy Load Image
* Optimasi performa
* Clean UI
* Modern Design
* Animasi ringan (AOS atau setara)
* Form validation client & server
* Upload file aman
* Kompresi gambar otomatis
* Struktur kode mengikuti standar project yang telah digunakan.

---

# Acceptance Criteria

* Landing page dapat diakses tanpa login.
* Seluruh konten landing page dapat dikelola melalui Admin Panel.
* Dokumentasi kegiatan tampil dalam galeri yang menarik.
* Form pendaftaran pelatih dapat diisi oleh publik.
* Data pendaftaran masuk ke database dengan status **Pending**.
* Admin dapat melakukan verifikasi pendaftaran.
* Setelah disetujui, data dapat diproses ke modul Pelatih dan proses pembuatan SK tanpa input ulang.
* Seluruh halaman responsif di desktop, tablet, dan mobile.
