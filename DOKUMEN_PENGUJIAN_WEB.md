# DOKUMEN PENGUJIAN WEB

**Nama:** 
**NIM:** 
**Mata Kuliah:** 
**Nama Sistem:** Neon Play - Rental Management System

---

## 01. Authentication

### a. Admin
| No | Skenario | Hasil yang Diharapkan | Screenshot Interface | Status |
|:---|:---------|:----------------------|:---------------------|:-------|
| 1 | Login Admin Valid | Sistem memvalidasi akun dan masuk ke Dashboard Admin | | |
| 2 | Login Admin Invalid | Sistem menolak akses dan menampilkan pesan kesalahan | | |
| 3 | Logout Admin | Sesi berakhir dan diarahkan kembali ke halaman login | | |

### b. User
| No | Skenario | Hasil yang Diharapkan | Screenshot Interface | Status |
|:---|:---------|:----------------------|:---------------------|:-------|
| 1 | Registrasi User | Akun baru tersimpan di database dan otomatis login | | |
| 2 | Login User Valid | Berhasil masuk ke halaman utama/katalog produk | | |
| 3 | Logout User | Sesi berakhir dan kembali ke landing page | | |

---

## 02. CRUD Data (Admin POV)

### a. Manajemen Konsol & Game
| No | Skenario | Hasil yang Diharapkan | Screenshot Interface | Status |
|:---|:---------|:----------------------|:---------------------|:-------|
| 1 | Tambah Data Baru | Produk baru muncul di katalog dan daftar inventaris | | |
| 2 | Update/Edit Data | Informasi produk (harga/stok) diperbarui sesuai input | | |
| 3 | Hapus Data | Produk hilang dari database dan tidak tampil di user | | |

### b. Manajemen Kategori
| No | Skenario | Hasil yang Diharapkan | Screenshot Interface | Status |
|:---|:---------|:----------------------|:---------------------|:-------|
| 1 | Tambah Kategori | Kategori baru dapat dipilih saat input produk | | |
| 2 | Hapus Kategori | Kategori terhapus dan produk terkait tetap aman/uncategorized | | |

---

## 03. Transaksi

### a. User (Penyewa)
| No | Skenario | Hasil yang Diharapkan | Screenshot Interface | Status |
|:---|:---------|:----------------------|:---------------------|:-------|
| 1 | Melakukan Booking | Pesanan tercatat dengan status "Pending/Awaiting Payment" | | |
| 2 | Lihat Riwayat Sewa | Menampilkan daftar transaksi yang pernah dilakukan | | |
| 3 | Upload Bukti Bayar | Status berubah menjadi "Waiting Confirmation" | | |

### b. Admin (Pengelola)
| No | Skenario | Hasil yang Diharapkan | Screenshot Interface | Status |
|:---|:---------|:----------------------|:---------------------|:-------|
| 1 | Verifikasi Bayar | Status transaksi berubah menjadi "Approved/On Rent" | | |
| 2 | Konfirmasi Kembali| Produk kembali tersedia dan status menjadi "Completed" | | |
| 3 | Laporan Transaksi | Data transaksi masuk ke rekap laporan bulanan | | |
