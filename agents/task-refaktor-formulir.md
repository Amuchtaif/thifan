# Task: Refactor Formulir Pendaftaran Pelatih (Sederhanakan Kolom Data)

## Latar Belakang

Formulir pendaftaran pelatih saat ini masih memiliki terlalu banyak field yang tidak diperlukan pada proses registrasi awal. Hal ini membuat proses pendaftaran menjadi lebih lama dan meningkatkan kemungkinan calon pelatih membatalkan pengisian formulir.

Formulir perlu disederhanakan agar hanya berisi data yang benar-benar dibutuhkan pada tahap registrasi.

---

# Tujuan

* Menyederhanakan proses pendaftaran pelatih.
* Mengurangi waktu pengisian formulir.
* Menghilangkan field yang tidak digunakan pada proses approval.
* Memberikan fleksibilitas kepada pelatih untuk mengisi Lanah sesuai kondisi di lapangan tanpa bergantung pada master data.

---

# Scope Pekerjaan

## 1. Refactor Form Pendaftaran Pelatih

Formulir hanya berisi field berikut:

| Field                       | Tipe                           | Wajib |
| --------------------------- | ------------------------------ | ----- |
| Nama Lengkap                | Text                           | ✅     |
| NIAT / NIK                  | Text                           | ✅     |
| Tempat, Tanggal Lahir (TTL) | Tempat (Text) + Tanggal (Date) | ✅     |
| Alamat                      | Textarea                       | ✅     |
| Domisili                    | Text                           | ✅     |
| Tahun Latihan               | Number / Year                  | ✅     |
| Tingkatan                   | Select                         | ✅     |
| Lanah                       | Multi Input (Tag Input)        | ✅     |

---

## 2. Perubahan Field Lanah

Field **Lanah** tidak lagi menggunakan data master atau dropdown pilihan.

Implementasi yang diinginkan:

* Pelatih menginput sendiri nama Lanah.
* Mendukung lebih dari satu Lanah.
* Menggunakan komponen **Tag Input / Multi Input**, sehingga pengguna dapat menambahkan beberapa Lanah secara dinamis.
* Contoh pengisian:

  * Lanah Cirebon
  * Lanah Indramayu
  * Lanah Kuningan

Setiap Lanah disimpan sebagai item terpisah dalam satu field (misalnya JSON/array) atau pada tabel relasi, sesuai arsitektur aplikasi.

---

## 3. Hapus Field yang Tidak Digunakan

Hapus seluruh field selain:

* Nama Lengkap
* NIAT/NIK
* TTL
* Alamat
* Domisili
* Tahun Latihan
* Tingkatan
* Lanah

Pastikan field yang dihapus juga tidak lagi digunakan pada:

* Form Create
* Form Edit
* Validasi
* Request
* Model
* Migration baru (jika diperlukan)
* Seeder
* Factory

---

## 4. Validasi

Minimal validasi:

* Nama Lengkap wajib diisi.
* NIAT/NIK wajib diisi.
* TTL wajib diisi.
* Alamat wajib diisi.
* Domisili wajib diisi.
* Tahun Latihan wajib diisi.
* Tingkatan wajib dipilih.
* Minimal mengisi 1 Lanah.

---

## 5. Database

Sesuaikan penyimpanan data Lanah agar mendukung banyak nilai.

Implementasi dapat menggunakan salah satu pendekatan:

* JSON / Array pada satu kolom.
* Tabel relasi (`trainer_lanahs`) apabila diperlukan untuk pengembangan ke depan.

Pastikan data dapat ditampilkan kembali pada halaman Edit dengan format yang sama seperti saat diinput.

---

# Acceptance Criteria

* Form hanya memiliki 8 field:

  * Nama Lengkap
  * NIAT/NIK
  * TTL
  * Alamat
  * Domisili
  * Tahun Latihan
  * Tingkatan
  * Lanah
* Tidak ada field tambahan pada halaman Create maupun Edit.
* Field Lanah berupa **Tag Input / Multi Input**, bukan dropdown atau select.
* Pelatih dapat menambahkan lebih dari satu Lanah.
* Minimal satu Lanah wajib diisi.
* Data Lanah tersimpan dan dapat diedit kembali tanpa kehilangan data.
* Form menjadi lebih ringkas, sederhana, dan mudah digunakan.
