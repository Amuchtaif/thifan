# PRD - Sistem Manajemen Kepelatihan, Tamid dan Pemesanan Seragam

## 1. Ringkasan Produk

### Nama Sistem

Sistem Manajemen Kepelatihan dan Tamid

### Tujuan

Membangun sistem terpusat untuk:

- Manajemen data pelatih
- Manajemen data lanah
- Manajemen data tamid
- Pengelolaan Surat Keputusan (SK) pelatih
- Pemesanan seragam pelatih
- Monitoring data kepelatihan

Sistem ini bertujuan menggantikan proses administrasi manual yang saat ini tersebar pada dokumen, spreadsheet, dan grup komunikasi.

---

# 2. Role Pengguna

## 2.1 Super Admin

Hak akses:

- Kelola seluruh data
- Kelola user
- Kelola setting sistem
- Kelola master data

---

## 2.2 Admin Kepelatihan

Hak akses:

- Kelola pelatih
- Kelola lanah
- Kelola tamid
- Mengajukan SK
- Mengelola pesanan seragam
- Melihat laporan

---

## 2.3 Pimpinan / Mudir

Hak akses:

- Approval SK
- Monitoring pelatih
- Monitoring tamid
- Monitoring pesanan seragam

---

## 2.4 Pelatih

Hak akses:

- Melihat profil
- Melihat SK
- Mengelola data tamid yang diampu
- Mengajukan pemesanan seragam
- Melihat riwayat pesanan

---

# 3. Modul Manajemen Pelatih

## Tujuan

Menyimpan seluruh data pelatih secara terpusat.

---

## Data Pelatih

Field:

- Kode Pelatih (auto generate)
- Nama Lengkap
- NIK
- Tempat Lahir
- Tanggal Lahir
- Nomor HP
- Email
- Alamat
- Domisili
- Pendidikan Terakhir
- Foto
- Status Aktif

Status:

- Aktif
- Nonaktif

---

## Relasi Pelatih dan Lanah

Satu pelatih dapat mengampu lebih dari satu lanah.

Contoh:

Ustadz Ahmad

- Lanah Ikhwan A
- Lanah Ikhwan B
- Lanah Ikhwan C

---

# 4. Modul Manajemen Lanah

## Tujuan

Mengelola kelompok pembelajaran.

---

## Data Lanah

Field:

- Kode Lanah
- Nama Lanah
- Jenjang
- Keterangan
- Status

Status:

- Aktif
- Nonaktif

---

## Relasi

1 Lanah memiliki:

- Banyak Tamid
- Banyak Pelatih

---

# 5. Modul Manajemen Tamid

## Tujuan

Mengelola data murid atau peserta binaan.

---

## Data Tamid

Field:

- NIS Internal
- Nama Lengkap
- Jenis Kelamin
- Tempat Lahir
- Tanggal Lahir
- Nama Ayah
- Nama Ibu
- Nomor HP Orang Tua
- Alamat
- Lanah
- Status

Status:

- Aktif
- Nonaktif
- Alumni

---

# 6. Modul Surat Keputusan (SK)

## Tujuan

Mengelola proses penerbitan SK pelatih.

---

## Alur SK

Draft

↓

Menunggu Approval

↓

Disetujui

↓

SK Terbit

↓

Aktif

---

## Data SK

Field:

- Nomor SK
- Tahun
- Pelatih
- Daftar Lanah
- Tanggal Terbit
- Masa Berlaku Mulai
- Masa Berlaku Selesai
- Status

---

## Approval SK

### Tahap 1

Admin Kepelatihan mengajukan SK

### Tahap 2

Pimpinan melakukan approval

### Tahap 3

Sistem menerbitkan SK

---

## Generate Dokumen

Sistem harus mampu:

- Generate PDF SK
- Download SK
- Cetak SK

---

# 7. Modul Pemesanan Seragam

## Tujuan

Mengelola kebutuhan seragam pelatih.

---

## Master Produk Seragam

Field:

- Nama Produk
- Kategori
- Harga
- Status

Contoh:

- Kaos Pelatih
- Jaket Pelatih
- Rompi Pelatih

---

## Master Ukuran

Ukuran:

- S
- M
- L
- XL
- XXL
- XXXL

---

## Pengajuan Pesanan

Pelatih dapat melakukan pemesanan dengan mengisi:

- Produk
- Ukuran
- Jumlah
- Catatan

---

## Workflow Pesanan

Draft

↓

Menunggu Approval

↓

Disetujui

↓

Diproses

↓

Selesai

atau

↓

Ditolak

---

## Data Pesanan

Field:

- Nomor Pesanan
- Pelatih
- Tanggal Pesan
- Total Item
- Total Nominal
- Status

---

# 8. Dashboard

## Dashboard Admin

Menampilkan:

- Total Pelatih
- Total Lanah
- Total Tamid
- SK Aktif
- Pesanan Menunggu Approval

---

## Dashboard Pelatih

Menampilkan:

- Profil Pelatih
- Lanah yang Diampu
- Jumlah Tamid
- Status SK
- Riwayat Pesanan Seragam

---

# 9. Laporan

## Laporan Pelatih

Filter:

- Status
- Domisili
- Lanah

---

## Laporan Tamid

Filter:

- Lanah
- Status

---

## Laporan Seragam

Filter:

- Produk
- Tanggal
- Status

---

# 10. Notifikasi

Sistem mengirim notifikasi ketika:

- SK disetujui
- SK diterbitkan
- Pesanan disetujui
- Pesanan ditolak
- Pesanan selesai

Media:

- Notifikasi dalam sistem
- WhatsApp (opsional fase berikutnya)

---

# 11. MVP Release 1.0

Modul yang wajib tersedia:

✅ Login

✅ Dashboard

✅ Manajemen Pelatih

✅ Manajemen Lanah

✅ Manajemen Tamid

✅ Approval SK

✅ Generate PDF SK

✅ Pemesanan Seragam

✅ Laporan Dasar

---

# 12. Roadmap Release 1.1

Tambahan fitur:

- Absensi Pelatih
- Absensi Tamid
- QR Code Verifikasi SK
- Notifikasi WhatsApp
- Mutasi Pelatih
- Mutasi Tamid

---

# 13. Roadmap Release 2.0

Tambahan fitur lanjutan:

- Penilaian Tamid
- Target Hafalan
- Setoran Hafalan
- Rapor Tahfidz
- Inventory Seragam
- E-Signature SK
- Mobile App
- Integrasi WhatsApp Gateway
- Analitik Kepelatihan

---
