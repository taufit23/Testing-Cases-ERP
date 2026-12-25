# Uji Ranahku: Paket Ultimate (semua modul)

Tanggal uji: 25 Desember 2026 (WIB). Diuji lewat browser pada akun uji paket **Ultimate** masa trial, sebagai Owner. Tidak ada perbaikan kode, pembayaran paket, upgrade, undangan pengguna, atau pesan yang dikirim.

**Status laporan: masih berjalan.** Modul POS dan pembayaran sudah diuji. Restoran dan modul lain menyusul.

Sumber harapan: `paket-langganan/README.md` dan `paket-langganan/05-tier-ultimate.id.md`.

## Ringkasan sementara

**Alur kasir jalan:** jual, pecah pembayaran (tunai + transfer), struk, tahan dan lanjutkan, refund sebagian, void, kas keluar, dan tutup sesi dengan selisih. Hitungan kas yang diharapkan benar (Rp 192.000).

Temuan lama yang sekarang sudah tertangani di POS:

- Bayar kurang dari total ditolak.
- Diskon melebihi jumlah baris ditolak.
- Diskon minus tidak lagi menaikkan harga.
- Produk tampil di terminal.

Yang perlu dibereskan sejauh ini ada di bagian Temuan (S1 s.d. R4). Belum ada temuan kritis.

## 1. Ketersediaan modul

Keterangan: **Jalan** = sesuai harapan. **Bermasalah** = ada tetapi gagal sebagian. **Belum diuji** = menunya ada, alurnya belum saya coba. **Tidak ditemukan** = belum saya temukan di menu.

| Modul (dokumen) | Di aplikasi | Status |
| --- | --- | --- |
| POS | Titik Penjualan | Jalan, lihat temuan |
| Restoran | Restoran | Belum diuji |
| Persediaan | Persediaan | Belum diuji |
| Pembelian | Pembelian | Belum diuji |
| Penjualan | Penjualan | Belum diuji |
| Akuntansi | Akuntansi | Belum diuji |
| Keuangan | Keuangan | Belum diuji |
| Aset Tetap | Aset Tetap | Belum diuji |
| SDM | HRM | Belum diuji |
| Sewa | Sewa | Belum diuji |
| Kanvasing | Canvassing | Belum diuji |
| Manufaktur | Manufaktur | Belum diuji |
| Pertambangan | Penambangan | Belum diuji |
| Proyek dan Tugas | Proyek dan tugas | Belum diuji |
| Kerjasama | belum ketemu | Tidak ditemukan (masih dicari) |
| General Affairs | Urusan Umum | Belum diuji |
| Outreach | Penjangkauan | Belum diuji |
| Live Chat | Obrolan | Belum diuji |
| Acara | Acara | Belum diuji |

Menu lain yang juga tampil: Hotel dan Reservasi, Meja Layanan, Layanan Internal, Manajemen Cabang, Persetujuan, Laporan.

Di pencarian menu (Ctrl+K) ada grup "Switched Off Features": Akun/Pengajuan/Pengaturan Portal, Aturan Cashback, Tingkat Member, Promosi, Diskon, Kurs, Jurnal Berulang, Anggaran. Semuanya mati secara bawaan dan bisa dinyalakan. Dokumen menulis loyalti dan portal sebagai "Tersedia", jadi klien baru tidak akan melihatnya sebelum dinyalakan.

## 2. Temuan

### Sedang

**S1. Dasbor Owner kosong dan menyuruh minta akses ke administrator.** Buka `/dashboard` sebagai Owner paket semua modul. Tampil "Anda belum memiliki Dashboard yang ditetapkan". Harapan: Owner langsung melihat dasbor. ![S1](screenshots-ultimate/01-dasbor-owner-kosong.png)

**S2. Mulai Cepat memuat terus.** Buka Mulai Cepat (`/getting-started`). Lebih dari 60 detik, dua kali muat, tetap berputar. Tombol "Sembunyikan" dan "Tampilkan kartu bilah sisi" tampil bersamaan. ![S2](screenshots-ultimate/02-mulai-cepat-memuat-terus.png)

**S3. Daftar transaksi menyesatkan untuk pecah pembayaran.** Jual Rp 36.000, bayar Tunai 20.000 + Transfer 16.000. Di daftar, kolom Metode Pembayaran hanya menulis "Tunai". Kolom berjudul "Laporan disimpan" isinya nomor sesi kas (mestinya "Sesi Kas"). Detail transaksi sudah benar. ![S3](screenshots-ultimate/06-daftar-transaksi-split-tampil-tunai-saja.png)

**S4. Jam struk beda dengan jam di detail transaksi.** Struk menulis 05:12, detail menulis 12:12 (WIB). Struk dan sesi kas mengikuti jam perangkat (browser uji memakai UTC), detail tidak. ![S4](screenshots-ultimate/05-pos-split-bayar-struk.png) ![S4 detail](screenshots-ultimate/14-refund-detail.png)

**S5. Pesan salah berbahasa teknis saat tambah produk.** Isi stok atau harga minus. Muncul "Skus.0.stocks.0.stock_qty minimal bernilai 0." atau "Skus.0.prices.0.price minimal bernilai 0.", dan hanya satu kesalahan per kali simpan. Penolakannya sudah benar. ![S5 stok](screenshots-ultimate/03-produk-stok-negatif-pesan-teknis.png) ![S5 harga](screenshots-ultimate/04-harga-negatif-pesan-teknis.png)

**S6. Perlu dicek: kolom Harga Satuan terbaca sebagai kolom kata sandi.** Di keranjang POS, browser uji menutup isi Harga Satuan (kotak abu-abu), begitu juga kolom jumlah pertama saat pecah pembayaran. Saya tidak bisa memastikan apa yang dilihat kasir. Cek di perangkat asli apakah angkanya terlihat. ![S6](screenshots-ultimate/12-diskon-terlalu-besar-ditolak.png)

### Rendah

- **R1.** Diskon baris diisi `-5000` berubah diam-diam menjadi 5000, tanpa pemberitahuan.
- **R2.** Terminal POS menampilkan kategori "Lain-lain (0)" padahal satu-satunya produk tidak berkategori.
- **R3.** Pencarian Ctrl+K menampilkan "Recently Opened" dari akun lain yang sebelumnya dipakai di browser yang sama. Riwayat tidak dipisah per akun.
- **R4.** Bawaan akun berbahasa Inggris. Saat diganti ke Indonesia, sempat tampil "Not available right now." selama memuat.

## 3. Uji POS dan pembayaran

| Uji | Hasil |
| --- | --- |
| Buka sesi sebelum ada stok | Ditolak: "Gudang ini tidak memiliki stok yang dapat dijual" |
| Saldo awal minus | Ditolak |
| Buka sesi saldo awal Rp 200.000 | Jalan |
| Diskon baris melebihi harga | Ditolak, tombol Bayar mati ([gambar](screenshots-ultimate/12-diskon-terlalu-besar-ditolak.png)) |
| Bayar tunai kurang | Ditolak, tampil kekurangan ([gambar](screenshots-ultimate/13-bayar-kurang-ditolak.png)) |
| Pecah pembayaran tunai + transfer | Jalan ([struk](screenshots-ultimate/05-pos-split-bayar-struk.png)) |
| Refund melebihi jumlah dibeli | Dibatasi otomatis ke jumlah beli, alasan wajib |
| Refund 1 dari 2 barang (Rp 18.000) | Jalan ([gambar](screenshots-ultimate/14-refund-detail.png)) |
| Kas keluar ke akun kas POS | Ditolak: "Akun lawan tidak boleh menjadi akun kas POS." |
| Kas keluar Rp 500.000, isi laci Rp 202.000 | Ditolak ([gambar](screenshots-ultimate/07-kas-keluar-melebihi-laci-ditolak.png)) |
| Kas keluar Rp 10.000 | Jalan, kas diharapkan jadi Rp 192.000 ([gambar](screenshots-ultimate/08-kas-keluar-tercatat.png)) |
| Tahan dan lanjutkan pesanan | Jalan ([gambar](screenshots-ultimate/09-pesanan-tertahan.png)) |
| Void penjualan | Jalan, alasan wajib, total hari ini ikut berkurang ([gambar](screenshots-ultimate/10-void-penjualan.png)) |
| Tutup sesi tanpa hitungan kas | Ditolak |
| Tutup sesi kurang Rp 2.000 | Ada peringatan selisih, lalu tertutup ([gambar](screenshots-ultimate/11-tutup-sesi-selisih.png)) |

Belum diuji di POS:

- QRIS (tombolnya mati di layar bayar; kemungkinan perlu pengaturan pembayaran online).
- Jual melebihi stok.
- Kirim struk lewat WhatsApp atau email (dimatikan di konfigurasi POS).
- Cetak struk, mode offline, diskon dari daftar promo, member.

## 4. Data yang saya tambahkan atau ubah

- Bahasa tampilan akun diganti Inggris ke Indonesia, bilah sisi diciutkan.
- Produk **UJI Kopi Susu 250ml** (SKU UJI-KS250), stok awal 20, harga Rp 18.000.
- Sesi kas **CS/2026/12/25/001**: saldo awal Rp 200.000, ditutup dengan hitungan Rp 190.000 (selisih -Rp 2.000, tercatat di jurnal selisih).
- Penjualan **POS/2026/12/25/0001** Rp 36.000, lalu refund Rp 18.000.
- Penjualan **POS/2026/12/25/0002** Rp 18.000, lalu di-void.
- Kas keluar Rp 10.000 "UJI beli galon air".

Semua pembayaran hanya catatan di aplikasi uji. Tidak ada yang dihapus.
