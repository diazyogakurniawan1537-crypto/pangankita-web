# PANGANKITA

Aplikasi web dinamis berbasis framework **Laravel** untuk mengelola penyaluran dan transaksi bahan pangan pokok murah bersubsidi bagi masyarakat rumah tangga (Desil 1–4) dan pelaku UMKM Mikro.

Dibuat untuk memenuhi **Tugas Projek Mata Kuliah Desain dan Pemrograman Web (DPW)** — Universitas YARSI.

## Anggota Kelompok & Pembagian Tugas

| Nama | NPM | Peran | Branch | Tugas |
| :--- | :--- | :--- | :--- | :--- |
| **Diaz Yoga Kurniawan** | 1402025016 | Ketua | `fitur-transaksi` | Setup repo, database migration, layout utama, Login & Dashboard, Form Input Transaksi Penebusan (aturan subsidi & kuota), dan Riwayat Transaksi |
| **Ardiansah** | 1402025009 | Anggota | `fitur-komoditas` | Model, Controller, dan CRUD Master Komoditas (`Form_Input_Mst_Komoditas` & `Form_Edit_Mst_Komoditas`) |
| **Khoirul Kahfi** | 1402025028 | Anggota | `fitur-penerima` | Model, Controller, dan CRUD Master Penerima (`Form_Input_Mst_Penerima` & `Form_Edit_Mst_Penerima`) |

## Database (`db_pangan_subsidi`)

- **`mst_komoditas`** — data bahan pokok, satuan, harga normal, dan stok tersedia.
- **`mst_penerima`** — identitas NIK/NIB, nama penerima/usaha, kategori (`RT_Desil_1_2`, `RT_Desil_3_4`, `UMKM_Mikro`), sisa kuota bulanan, dan no. HP.
- **`trx_penebusan`** — transaksi penebusan pangan yang berelasi ke `mst_penerima` dan `mst_komoditas`.

## Aturan Subsidi Transaksi

- `RT_Desil_1_2` → potongan subsidi **50%**
- `RT_Desil_3_4` → potongan subsidi **30%**
- `UMKM_Mikro` → potongan subsidi **25%**
- Pembelian yang melebihi sisa kuota bulanan penerima tetap dihitung menggunakan harga normal.

## Cara Menjalankan Proyek

1. Buat database kosong di MySQL bernama `db_pangan_subsidi`.
2. Jalankan perintah berikut di terminal:
   ```bash
   git clone [https://github.com/diazyogakurniawan1537-crypto/pangankita-web.git](https://github.com/diazyogakurniawan1537-crypto/pangankita-web.git)
   cd pangankita-web
   composer install
   copy .env.example .env
