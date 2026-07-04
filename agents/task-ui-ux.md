# Task: Perbaikan UI/UX Dashboard & Alur Approval SK Pelatih

## Tujuan

Melakukan penyempurnaan tampilan dashboard serta memperbaiki alur penerbitan SK agar sesuai dengan hak akses masing-masing role.

---

# Scope

## Frontend

### 1. Perbaikan Tombol Tambah Data

Perbaiki seluruh tombol **Tambah Data** yang saat ini terlihat kurang presisi.

Hal yang perlu diperhatikan:

- Alignment horizontal dan vertical.
- Konsistensi padding.
- Tinggi tombol seragam.
- Radius mengikuti design system.
- Jarak terhadap heading dan filter konsisten.
- Responsive pada desktop dan mobile.

---

### 2. Perbaikan Active Menu Navbar

Saat ini menu yang sedang aktif menampilkan **double underline**.

Perbaiki sehingga:

- Hanya terdapat **satu indikator aktif**.
- Warna mengikuti primary color.
- Transisi tetap halus.
- Tidak ada garis bertumpuk.

---

### 3. Hapus Toggle Dark Mode

Dark mode belum menjadi kebutuhan aplikasi.

Lakukan:

- Hapus icon/tombol Dark Mode dari Navbar.
- Hapus logic toggle.
- Hapus state yang tidak digunakan.
- Pastikan layout tetap seimbang setelah icon dihapus.

---

### 4. Halaman Status SK Pelatih

Role Pelatih **tidak boleh membuat SK sendiri**.

Perubahan:

- Sembunyikan tombol:
    - Buat SK Baru

- Sisakan:
    - Informasi Status SK
    - Preview SK (jika tersedia)
    - Download PDF (jika sudah disetujui)

---

## Backend

### 1. Perubahan Workflow Penerbitan SK

Ubah proses penerbitan SK menjadi berbasis approval admin.

Alur baru:

1. Pelatih melakukan pendaftaran.
2. Data pelatih masuk ke dashboard Admin.
3. Sistem otomatis membuat draft/preview SK.
4. Admin membuka detail pelatih.
5. Admin melakukan pengecekan data.
6. Admin dapat melihat Preview SK.
7. Admin memilih:
    - Approve
    - Reject

8. Jika Approve:
    - Status menjadi **Aktif**
    - PDF dapat diunduh oleh pelatih.

9. Jika Reject:
    - Status menjadi **Ditolak**
    - Admin dapat memberikan catatan.

---

### 2. Preview SK

Tambahkan halaman Preview SK.

Preview harus menampilkan:

- Nomor SK
- Nama Pelatih
- Jabatan
- Tingkatan
- Lanah
- Masa Berlaku
- Tanggal Terbit
- Penandatangan
- Layout sama dengan PDF

Preview hanya dapat diakses Admin.

---

### 3. Status SK

Tambahkan status berikut:

- Draft
- Menunggu Review
- Disetujui
- Ditolak
- Aktif
- Berakhir

---

### 4. Approval SK

Halaman detail SK memiliki aksi:

- Preview
- Approve
- Reject

Saat Reject:

- Wajib mengisi alasan penolakan.

---

### 5. Notifikasi

Setelah Admin melakukan aksi:

Jika Approve:

- Status berubah menjadi Aktif.
- Tombol Download PDF muncul pada akun pelatih.

Jika Reject:

- Pelatih dapat melihat status Ditolak beserta alasan penolakan.

---

# Acceptance Criteria

## UI

- ✅ Seluruh tombol Tambah Data memiliki posisi dan ukuran yang konsisten.
- ✅ Navbar hanya memiliki satu indikator menu aktif.
- ✅ Icon Dark Mode sudah dihapus beserta seluruh logic terkait.
- ✅ Halaman Status SK pelatih tidak lagi menampilkan tombol Buat SK Baru.

## Workflow SK

- ✅ Pendaftaran pelatih otomatis menghasilkan Draft SK.
- ✅ Admin dapat melihat Preview SK sebelum approval.
- ✅ Admin dapat Approve atau Reject SK.
- ✅ Alasan penolakan tersimpan dan dapat dilihat pelatih.
- ✅ Setelah Approve, status berubah menjadi Aktif.
- ✅ Tombol Download PDF hanya muncul ketika SK telah disetujui.
- ✅ Pelatih tidak memiliki akses untuk membuat ataupun mengubah SK.
