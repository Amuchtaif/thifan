# Task: Role Pelatih (Portal Pelatih)

## Tujuan

Membuat role **Pelatih** dengan hak akses terbatas sehingga hanya dapat mengelola aktivitas yang menjadi tanggung jawabnya, yaitu:

- Input data Tamid
- Input data Lanah
- Pemesanan Seragam
- Melihat Status SK
- Mengunduh SK dalam format PDF

Seluruh menu lain harus disembunyikan dan tidak dapat diakses.

---

## Scope

### Backend

#### 1. Role & Permission

- Pastikan tersedia role `pelatih`.
- Terapkan middleware/authorization pada seluruh endpoint.
- Role `pelatih` hanya memiliki permission:
    - Input Data Tamid
    - Input Data Lanah
    - Pemesanan Seragam
    - Lihat Status SK
    - Download SK PDF

- Seluruh endpoint lain harus mengembalikan response **403 Forbidden**.

---

#### 2. API Data Tamid

Pelatih dapat:

- Melihat daftar tamid miliknya.
- Menambahkan data tamid.
- Mengubah data tamid.
- Menghapus data tamid (jika diperbolehkan oleh business rule).

---

#### 3. API Data Lanah

Pelatih dapat:

- Melihat daftar lanah miliknya.
- Menambah lanah.
- Mengubah lanah.
- Menghapus lanah.

> Data hanya milik akun pelatih yang sedang login.

---

#### 4. API Pemesanan Seragam

Pelatih dapat:

- Melihat daftar pemesanan.
- Membuat pemesanan baru.
- Melihat status pemesanan.
- Melihat riwayat pemesanan.

Status contoh:

- Menunggu Konfirmasi
- Diproses
- Siap Diambil
- Selesai
- Ditolak

---

#### 5. API Status SK

Sediakan endpoint untuk mengambil informasi SK pelatih.

Data yang ditampilkan:

- Nomor SK
- Nama Pelatih
- Jabatan
- Tingkatan
- Masa Berlaku
- Tanggal Terbit
- Status

Contoh Status:

- Belum Diproses
- Sedang Diproses
- Aktif
- Berakhir
- Ditolak

---

#### 6. Generate PDF SK

Tambahkan endpoint:

- Download SK dalam format PDF.

Ketentuan:

- Layout mengikuti template resmi organisasi.
- Menampilkan seluruh informasi SK.
- Memiliki QR Code atau nomor verifikasi (jika sistem sudah mendukung).
- Nama file mengikuti format:

```

SK\_Pelatih\_{NomorSK}.pdf

```

---

## Frontend

### 1. Sidebar Pelatih

Role `pelatih` hanya menampilkan menu berikut:

- Dashboard
- Tamid
- Lanah
- Pemesanan Seragam
- Status SK
- Profil

Menu berikut **tidak boleh muncul**:

- Dashboard Admin
- Master Data
- Manajemen Pengguna
- Approval
- Laporan
- Pengaturan
- Seluruh menu administrasi lainnya.

---

### 2. Dashboard Pelatih

Dashboard sederhana berisi:

- Jumlah Tamid
- Jumlah Lanah
- Status Pemesanan Seragam terakhir
- Status SK

---

### 3. Halaman Tamid

Fitur:

- Daftar Tamid
- Tambah
- Edit
- Hapus (jika diizinkan)

---

### 4. Halaman Lanah

Fitur:

- Daftar Lanah
- Tambah
- Edit
- Hapus

---

### 5. Halaman Pemesanan Seragam

Menampilkan:

- Riwayat pemesanan
- Status
- Detail ukuran
- Jumlah
- Tombol Buat Pemesanan Baru

---

### 6. Halaman Status SK

Menampilkan informasi:

- Nomor SK
- Status
- Jabatan
- Tingkatan
- Masa Berlaku
- Tanggal Terbit

Apabila SK sudah aktif, tampilkan tombol:

- **Download PDF**

Jika belum tersedia:

- Tombol download dinonaktifkan.
- Tampilkan badge status sesuai kondisi.

---

## Security

- Semua endpoint wajib melakukan validasi role.
- Pelatih hanya dapat melihat data miliknya sendiri.
- Tidak boleh mengakses data pelatih lain melalui manipulasi URL atau ID.
- Seluruh endpoint wajib melakukan ownership checking.

---

# Acceptance Criteria

## Hak Akses

- ✅ Role pelatih hanya melihat menu yang diperbolehkan.
- ✅ Menu administrasi tidak muncul.
- ✅ Endpoint admin tidak dapat diakses oleh pelatih.

## Tamid

- ✅ CRUD Tamid berjalan.
- ✅ Data hanya milik pelatih yang login.

## Lanah

- ✅ CRUD Lanah berjalan.
- ✅ Data hanya milik pelatih yang login.

## Pemesanan Seragam

- ✅ Pelatih dapat membuat pemesanan.
- ✅ Status pemesanan dapat dipantau.
- ✅ Riwayat tersimpan.

## Status SK

- ✅ Pelatih dapat melihat status SK.
- ✅ Informasi SK tampil lengkap.
- ✅ Tombol download hanya aktif jika SK tersedia.

## PDF

- ✅ SK berhasil diunduh dalam format PDF.
- ✅ Layout sesuai template resmi.
- ✅ File dapat dicetak tanpa perubahan format.

## Security

- ✅ Semua endpoint tervalidasi berdasarkan role.
- ✅ Tidak ada akses ke data milik pelatih lain.
- ✅ Semua menu selain hak akses pelatih disembunyikan.
