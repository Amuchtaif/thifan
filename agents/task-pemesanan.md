# Task: Refactor Modul Pemesanan Seragam Berbasis Rekap Ukuran

## Tujuan

Menyederhanakan proses pemesanan seragam sehingga **Pelatih hanya memasukkan total kebutuhan seragam berdasarkan ukuran**, tanpa perlu memilih atau memasukkan data setiap Tamid.

Model ini lebih sesuai dengan proses produksi karena yang dibutuhkan adalah total jumlah seragam untuk setiap ukuran.

---

# Latar Belakang

Skema sebelumnya mengharuskan pelatih memilih Tamid satu per satu beserta ukuran seragamnya.

Proses tersebut dinilai tidak efisien karena:

- Input menjadi terlalu lama.
- Data Tamid tidak diperlukan pada proses produksi.
- Admin hanya membutuhkan rekap jumlah seragam berdasarkan ukuran.

Oleh karena itu, pemesanan diubah menjadi berbasis **rekap ukuran**.

---

# Scope

## Backend

### 1. Refactor Struktur Pemesanan

Pemesanan dimiliki oleh Pelatih.

Setiap pemesanan memiliki beberapa detail ukuran.

Contoh struktur:

```
Pemesanan Seragam

Pelatih
Tanggal
Status

↓

Detail Ukuran

XS : 2 pcs
S  : 4 pcs
M  : 8 pcs
L  : 5 pcs
XL : 10 pcs
XXL : 3 pcs
```

Tidak ada lagi relasi antara pemesanan dengan data Tamid.

---

### 2. Detail Pemesanan

Setiap detail minimal memiliki:

- Ukuran
- Jumlah (Qty)

Contoh:

| Ukuran | Jumlah |
| ------ | ------ |
| XS     | 2      |
| S      | 5      |
| M      | 12     |
| L      | 8      |
| XL     | 10     |
| XXL    | 1      |

---

### 3. API

Sesuaikan endpoint:

- List Pemesanan
- Detail Pemesanan
- Tambah Pemesanan
- Edit Pemesanan
- Hapus Pemesanan

Response minimal berisi:

- Nomor Pesanan
- Nama Pelatih
- Status
- Total Seragam
- Rekap Ukuran

---

## Frontend

### 1. Refactor Form Pemesanan

Form dibuat sederhana.

Data Header:

- Pelatih (otomatis dari akun login)
- Tanggal Pemesanan
- Catatan (opsional)

---

### 2. Input Rekap Ukuran

Tampilkan daftar ukuran dalam bentuk tabel.

Contoh:

| Ukuran | Jumlah |
| ------ | ------ |
| XS     | [ 0 ]  |
| S      | [ 0 ]  |
| M      | [ 0 ]  |
| L      | [ 5 ]  |
| XL     | [ 10 ] |
| XXL    | [ 2 ]  |

Pelatih cukup mengisi jumlah untuk ukuran yang dibutuhkan.

Ukuran yang tidak digunakan dapat bernilai **0** atau dikosongkan.

---

### 3. Layout Form

Perbaiki tampilan halaman.

Ketentuan:

- Gunakan container Full Width.
- Maksimalkan lebar konten pada desktop.
- Form lebih lega dan mudah diisi.
- Tabel ukuran memanfaatkan lebar layar secara optimal.
- Responsive pada tablet dan mobile.

---

### 4. Daftar Pemesanan

Kolom:

- Nomor Pesanan
- Pelatih
- Total Seragam
- Status
- Tanggal
- Aksi

---

### 5. Detail Pemesanan

Menampilkan:

Informasi Header

- Nomor Pesanan
- Nama Pelatih
- Tanggal
- Status

Rekap Ukuran

| Ukuran | Jumlah |
| ------ | ------ |
| XS     | 2 pcs  |
| S      | 5 pcs  |
| M      | 12 pcs |
| L      | 8 pcs  |
| XL     | 10 pcs |
| XXL    | 1 pcs  |

Total Keseluruhan:

```
Total Seragam : 38 pcs
```

---

# Acceptance Criteria

## Backend

- ✅ Pemesanan dimiliki oleh Pelatih.
- ✅ Tidak ada lagi relasi pemesanan dengan data Tamid.
- ✅ Detail pemesanan hanya menyimpan ukuran dan jumlah.
- ✅ API mengembalikan rekap ukuran beserta total keseluruhan.

## Frontend

- ✅ Form pemesanan hanya menampilkan input jumlah per ukuran.
- ✅ Pelatih tidak perlu memilih Tamid satu per satu.
- ✅ Layout menggunakan container full width pada desktop.
- ✅ Rekap ukuran mudah dibaca dan diedit.

## Bisnis Proses

- ✅ Satu pemesanan mewakili kebutuhan seluruh Tamid yang dibina oleh seorang pelatih.
- ✅ Admin dapat langsung melihat total kebutuhan produksi berdasarkan ukuran.
- ✅ Total keseluruhan seragam dihitung otomatis dari seluruh jumlah per ukuran.
