# Temuan Uji Paket Enterprise (ranahku.web.id)

Tanggal uji: 2026-12-25. Akun: `enterprice@mail.com` (Owner enterprice, ONB-202612-0013). Paket: **Enterprise**, Rp 799.000/bulan, "Business ditambah Akuntansi, Keuangan, Aset Tetap, dan HRM untuk 25 pengguna dan 3 outlet", masa uji berakhir 08 Jan 2027, 1/25 pengguna, 1/3 cabang.
Skenario sama dengan paket Business (toko alat tulis, kertas HVS) agar bisa dibandingkan angka demi angka, ditambah pembukuan penuh. Data uji tidak dihapus.

## Data uji yang dibuat
| Dokumen | Isi | Hasil |
| --- | --- | --- |
| Kontak | PT Sinar Kertas Nusantara (pemasok), Toko Buku Mandiri Jaya (klien) | tersimpan |
| Produk | Kertas HVS A4 80gsm (rim), SKU HVS-A4-80, Pack, Rp 55.000, saluran bawaan "POS, Penjualan" | tersimpan |
| PO/2026/12/0001 | 100 x Rp 42.000 + PPN Masukan 11% | total Rp 4.662.000 (BENAR, beda dari Business) |
| GR/2026/12/0001 | terima 95, tolak 5 | stok +90; jurnal PJ-GR otomatis Dr Persediaan / Cr GR-IR Rp 3.780.000 |
| INV-P/2026/12/0001 | subtotal diubah ke 3.780.000 | pajak tetap 462.000, total 4.242.000 (lihat PE-002) |
| PAY-P/2026/12/0001 | Rp 2.000.000 Transfer Bank | jurnal otomatis Dr Utang Usaha / Cr Bank |
| SO/2026/12/0001 | 80 x Rp 55.000 + PPN Keluaran 11% | Rp 4.884.000 (benar) |
| DO/2026/12/0001 | 80 pack | stok 90 menjadi 10; HPP Rp 3.360.000 (benar) |
| INV-S/2026/12/0001 | Rp 4.884.000 | jurnal Dr Piutang 4.884.000 / Cr Penjualan 4.400.000 + PPN Keluaran 484.000 |
| PAY-S/2026/12/0001 | Rp 4.884.000 Transfer Bank | lunas |
| POS/2026/12/25/0001 | 3 pack tunai, Rp 165.000, bayar 200.000 | kembalian Rp 35.000; jurnal Kas 165.000 + HPP 126.000 |
| CS/2026/12/25/001 | saldo awal 200.000, hitung fisik 360.000 | selisih -5.000 masuk jurnal POS-VAR |
| JRN-202612-0001 | jurnal manual Beban Operasional Lainnya / Bank Rp 1.500.000 | diposting |

## Temuan

### PE-001 🟢 Faktur pembelian: pajak tidak ikut proporsional saat subtotal diubah
- Faktur Pembelian mengisi subtotal dari PO (Rp 4.200.000, tidak dari jumlah diterima) dan pajak dari PO (Rp 462.000). Bila subtotal diubah ke nilai barang yang benar-benar diterima (90 x 42.000 = Rp 3.780.000), **pajak tetap Rp 462.000** (seharusnya Rp 415.800), total menjadi Rp 4.242.000 (seharusnya Rp 4.195.800). Kelebihan Rp 46.200.
- Akibat: jurnal PJ-PI mencatat PPN Masukan Rp 462.000 dan Utang Usaha Rp 4.242.000 (terlalu besar), neraca dan kewajiban ke pemasok membengkak. Pajak hanya berupa saklar (tidak bisa diedit nominalnya).
- Pilihan "Tautkan ke penerimaan barang (opsional)" ada tetapi "hanya untuk pelacakan": subtotal dan pajak tidak mengikuti barang yang diterima, tidak ada pencocokan 3 arah (PO, GR, faktur).

> **Catatan perbaikan (Claude, 2026-12-25):** Pajak faktur mengikuti barang dan jumlahnya. `3cac4d31`

### PE-002 🟢 Jurnal penjualan harus diekspor manual, jurnal pembelian otomatis
- Pembelian: GR, Faktur, Pembayaran langsung berjurnal otomatis (`PJ-...`, "Diposting otomatis"). POS juga otomatis.
- Penjualan: Pengiriman (HPP), Faktur, dan Pembayaran **tidak** berjurnal sampai tombol "Ekspor ke Jurnal" ditekan satu per satu (3 klik dan konfirmasi per dokumen). Klien awam yang lupa akan mendapat Laba Rugi tanpa pendapatan dan Neraca tanpa piutang. Tidak ada peringatan "dokumen belum dijurnal" di faktur/dasbor.

> **Catatan perbaikan (Claude, 2026-12-25):** Jurnal penjualan otomatis untuk cabang baru; semua mode bisa mengekspor jurnal. `3cac4d31`, `e06f723a`

### PE-003 🟢 Akun kas/bank tidak konsisten
- Penerimaan Transfer Bank dari pelanggan masuk ke 1101 Kas dan Setara Kas; pembayaran Transfer Bank ke pemasok keluar dari 1103 Bank. Hasil: Bank -Rp 2.000.000 (negatif), Kas Rp 4.884.000. Neraca memberi peringatan "1 akun memiliki saldo yang berlawanan dengan sisi normalnya" (bagus), tetapi penyebabnya konfigurasi default, bukan kesalahan pengguna.
- Menu Keuangan > Rekening Bank kosong dan pembayaran hanya memilih "Metode" (QRIS/Transfer Bank/Tunai), bukan rekening, sehingga rekonsiliasi bank tidak punya dasar.

> **Catatan perbaikan (Claude, 2026-12-25):** Tunai memakai akun Kas, metode lain akun Bank, untuk pemetaan baru. Pemetaan lama tidak diubah. `0f8676c5`

### PE-004 🟢 Neraca Saldo tidak menetralkan saldo akhir
- Kolom "Saldo Akhir" menampilkan debit dan kredit bruto sekaligus, mis. Piutang Usaha Debit 4.884.000 dan Kredit 4.884.000 (seharusnya 0), Persediaan Debit 3.780.000 dan Kredit 3.360.000 (seharusnya Debit 420.000). Total seimbang (23.150.000) tetapi tidak dapat dibaca akuntan konvensional.

> **Catatan perbaikan (Claude, 2026-12-25):** `bdfe4fe7`

### PE-005 🟡 Bagan akun bawaan kurang untuk usaha dagang
- 73 akun. Tidak ada: Beban Sewa, Listrik/Air/Telepon, Penyusutan (padahal ada modul Aset Tetap), Beban Bank/Bunga, Utang Bank, PPh Badan/PPh 25, Pendapatan Jasa. Pengguna harus menambah sendiri. Istilah: "Persediaan Dalam Perjalanan", "Persediaan Titipan Salesperson", "Biaya Penyedia Pembayaran Online" ada walau tak dipakai.

> **Catatan perbaikan (Claude, 2026-12-25):** Sebagian. Akun bawaan aset dan beban ditambah (`3cac4d31`); kelengkapan akun beban lain belum diperiksa satu per satu.

### PE-006 🟢 Pesan periode tertutup menyesatkan
- Klien baru mendapat periode Jan-Nov 2026 berstatus Tertutup (bagus: mencegah backdate). Saat tanggal jurnal Januari 2026 dipilih, tombol Simpan nonaktif dengan pesan "Tidak ada periode akuntansi yang mencakup tanggal fiskal ini. Buat periode akuntansi terlebih dahulu", padahal periodenya ada tetapi tertutup. Pesan seharusnya "Periode Januari 2026 sudah ditutup".
- Konsekuensi klien baru yang mulai di tengah tahun: tidak bisa memasukkan jurnal ke bulan sebelumnya, saldo awal harus lewat Saldo Bagan Akun.

> **Catatan perbaikan (Claude, 2026-12-25):** Diperiksa di kode terbaru: pesan sudah menyebut periodenya.

### PE-007 🟢 Status faktur pembelian "Sebagian" sebelum ada pembayaran
- Setelah Ajukan, INV-P berstatus "Sebagian" dengan Jumlah Dibayar Rp 0 (di pembayaran juga tertulis "Sebagian"). Seharusnya "Belum Dibayar" seperti faktur penjualan.

> **Catatan perbaikan (Claude, 2026-12-25):** Status sebagian dan penuh dibedakan. `b4e487bf`

### PE-008 🟢 Hal kecil lain
- Di daftar jurnal, menu aksi baris jurnal yang sudah diposting tetap memuat Ubah/Posting/Hapus (di halaman detail tombol Ubah dan Posting nonaktif dan dialog Posting menyebut "Gunakan Balik untuk koreksi"; penghapusan jurnal terposting sengaja tidak diuji karena data uji tidak boleh dihapus). Tombol "Buat Tugas" muncul pada faktur walau paket tidak punya modul Proyek (belum dipastikan).
- Jurnal manual berstatus "Tinjauan tertunda", tetapi pemilik bisa langsung memposting jurnalnya sendiri (tidak ada pemisahan tugas bagi owner; belum diuji dengan pengguna kedua).
- Kode jurnal manual otomatis JRN-202612-0001 (baik).

> **Catatan perbaikan (Claude, 2026-12-25):** Diperiksa di kode terbaru: menu baris jurnal terposting sudah terkunci, dan Buat Tugas hanya muncul bila modul Proyek dipakai.

### PE-009 🟢 Yang berfungsi baik (bandingkan dengan Business)
- PPN Masukan di PO benar "Pajak menambah total" (Rp 4.662.000) dan daftar pajak disaring sesuai transaksi (beli: PPN Masukan, PPh 15/22/23/26/4(2), PPnBM). **Bug PB-001 paket Business tidak muncul di Enterprise**, jadi penyebabnya konfigurasi pajak per paket.
- Faktur pembelian membawa pajak PO; "Catat Konfirmasi Pelanggan" langsung terlihat di SO; tidak ada banner "Siapkan Ini Terlebih Dahulu" yang salah; pilihan penerimaan barang di faktur ada.
- Jurnal otomatis dan nominal tepat: GR (3.780.000), HPP (3.360.000 = 80 x 42.000), faktur penjualan (4.884.000), pembayaran, POS (kas 165.000 dan HPP 126.000), selisih kas 5.000.
- Laba Rugi: Pendapatan 4.400.000, Beban 3.360.000, Laba 1.040.000 (cocok dengan hitungan manual). Neraca: Aset 3.766.000 = Liabilitas 2.726.000 + Ekuitas 1.040.000, "Neraca Seimbang".
- POS: katalog tampil (produk dibuat dengan saluran "POS, Penjualan"), kurang bayar ditolak ("Jumlah yang Masih Kurang Rp 65.000"), kembalian Rp 35.000, selisih kas dikonfirmasi tegas ("Selisih dicatat dalam jurnal selisih. Tetap tutup sesi?"), stok POS -3 tercatat. Dugaan penyebab katalog kosong di Business (PB-002): produk tersimpan tanpa saluran penjualan.
- Jurnal tidak seimbang ditolak server ("Jurnal Tidak Seimbang").


---

## Temuan lanjutan: HRM dan Aset Tetap (sesi 2026-12-25)

**Data uji tambahan (jangan dihapus):** departemen OPS "Operasional dan Gudang"; 21 jabatan standar; karyawan EMP/2026/0001 Budi Santoso (NIK 3273010101900001, TK/0, gaji pokok Rp 6.000.000); periode gaji Desember 2026 (Dibayar); aset FA/2026/0001 "Laptop Kantor Lenovo ThinkPad E14" Rp 12.000.000, umur 60 bulan, garis lurus.

### PE-010 🟢 PPh 21 gaji Rp 6.000.000 = Rp 405.000 (6,75%), tidak sesuai tabel TER
Karyawan TK/0 (TER kategori A), bruto Rp 6.000.000. Tabel TER yang tampil di Referensi Pajak Penggajian (halaman sendiri) menyebut rentang 5.950.001-6.300.000 = **0,75%** (Rp 45.000). Hasil proses gaji: PPh 21 **Rp 405.000**, gaji bersih Rp 5.595.000. Selisih Rp 360.000 (bruto potong 9x lipat). Jurnal akrual ikut salah: Utang PPh 21 405.000. Perlu diperiksa rumus (kemungkinan tarif dikali penghasilan tahunan, atau PTKP tidak dikurangkan, atau memakai tarif Pasal 17 tanpa PTKP). Ini salah nominal pada gaji nyata, prioritas tinggi.
BPJS Karyawan Rp 0 karena pengaturan BPJS kosong ("Tidak ada data" pada Tarif Kontribusi BPJS 2026): klien awam tidak diberi tahu bahwa BPJS belum aktif.

> **Catatan perbaikan (Claude, 2026-12-25):** Tabel TER sesuai PP 58/2023. `cf4a254a`

### PE-011 🟢 Slip gaji tidak terbit otomatis, dan tidak bisa dibuat setelah gaji "Dibayar"
Periode Desember 2026: Proses > Setujui > Tandai Dibayar (jurnal akrual HJ-PAYROLL-ACCRUAL dan HJ-PAYROLL-PAID terbentuk otomatis, seimbang: Dr Beban Gaji 5501 6.000.000 / Cr Utang Gaji 2108 5.595.000 / Cr Utang PPh 21 2109 405.000; lalu bayar Dr 2108 / Cr kas 5.595.000). Menu Slip Gaji tetap "Tidak ada data". Tombol "Buat Slip Gaji" menolak dengan "Tidak dapat diproses pada status saat ini" karena periode sudah Dibayar. Alur seharusnya: slip terbit saat Disetujui atau tetap bisa dibuat sesudah dibayar. Sekarang karyawan tidak punya slip untuk periode yang sudah selesai.

> **Catatan perbaikan (Claude, 2026-12-25):** Slip terbit saat periode diproses dan bisa dibuat setelah dibayar. `cf4a254a`, `7c77e033`

### PE-012 🟢 Buat Jabatan Standar: departemen harus diisi satu per satu di 21 baris
"Buat Jabatan Standar" mengisi 21 jabatan, tetapi simpan gagal "Departemen wajib diisi" sampai tiap baris dipilihkan departemen. Untuk klien awam sebaiknya ada pilihan "terapkan departemen ke semua baris" atau departemen opsional. Selain itu semua jabatan akhirnya berdepartemen sama (Operasional), padahal jabatan seperti Direktur atau Akuntan tidak cocok.

> **Catatan perbaikan (Claude, 2026-12-25):** Departemen bisa diisi sekaligus untuk baris yang kosong. `0c773eb6`, `6b128a80`

### PE-013 🟢 Aset Tetap tidak punya akun Beban Penyusutan di Bagan Akun bawaan, dan menu samping hanya "Dasbor"
Dropdown Akun Beban Penyusutan hanya menawarkan 73 akun bawaan; tidak ada akun beban penyusutan (diisi 5502 Beban Operasional Lainnya sebagai pengganti). Akibatnya laporan laba rugi mencampur penyusutan dengan beban lain. Daftar akun juga memuat akun induk/grup (1-000, GRP15) yang tidak semestinya bisa dipilih untuk transaksi. Menu samping Aset Tetap hanya menampilkan dasbor dan dua folder (Pengaturan Akuntansi, Data Pendukung); halaman Daftar Aset (`/fixed-assets/assets`) dan Proses Penyusutan (`/fixed-assets/depreciation-runs`) hanya bisa dibuka dari tombol di halaman atau URL. Klien awam sulit menemukan tempat mendaftarkan aset.

> **Catatan perbaikan (Claude, 2026-12-25):** Akun beban penyusutan ada di bagan bawaan. `3cac4d31`

### PE-014 🟢 Jurnal perolehan aset tidak otomatis; tombol "Posting Jurnal Perolehan" nonaktif tanpa alasan
Setelah aset disimpan (Rp 12.000.000), tombol "Posting Jurnal Perolehan" nonaktif dan tidak ada penjelasan; kolom "Akun Lawan Perolehan Aset Tetap" hanya berlaku bila cabang mengaktifkan jurnal perolehan (tidak ada petunjuk di mana). Hasil: aset tercatat di register tetapi nilai Aset Tetap (1600) di neraca tidak bertambah, sementara penyusutan nanti akan mengkredit 1601 tanpa aset yang dicatat. Pelanggaran aturan CLAUDE.md "tombol terkunci wajib menyebut alasannya".

> **Catatan perbaikan (Claude, 2026-12-25):** Alasan tombol nonaktif tampil; jurnal perolehan mengikuti konfigurasi aset.

### PE-015 🟢 Proses Penyusutan
Tampilan benar: periode Januari 2027 menghitung Rp 200.000 (12 jt / 60), nilai buku Rp 11.800.000; periode Desember 2026 "Belum Dimulai" (aset diperoleh 25 Des, mulai bulan berikutnya). Eksekusi Januari 2027 ditolak server "Tidak dapat memproses penyusutan untuk periode di masa depan" (benar, hari ini 25 Des 2026). Kekurangan UI: tombol "Jalankan Penyusutan" tetap aktif dan status "Akan Disusutkan" untuk periode masa depan, bisa disembunyikan atau dinonaktifkan dengan alasan. Jurnal penyusutan sendiri belum bisa diuji sampai 1 Jan 2027 (bukan karena belum dicoba: ditolak oleh aturan sistem).

> **Catatan perbaikan (Claude, 2026-12-25):** Diperiksa di kode terbaru: bulan yang belum tiba terkunci dengan alasan.

### PE-016 🟢 Yang berfungsi baik (HRM)
Validasi NIK (harus 16 digit) tegas; NPWP otomatis diformat 12.345.678.9-012.345; form karyawan memberi banner "Siapkan Ini Terlebih Dahulu" yang benar; nomor karyawan EMP/2026/0001 otomatis; periode gaji dibuat dengan satu tombol; persetujuan gaji dan jurnal akrual/bayar otomatis dan seimbang.


### PE-017 🟢 Dasbor utama pemilik kosong
Membuka `/dashboard` sebagai Owner menampilkan "Anda belum memiliki Dashboard yang ditetapkan. Mintalah administrator Anda memberikan akses...", padahal akun ini pemilik dan submenu dasbor (Keuangan dan Pajak, Penjualan Pembelian dan Stok, Orang) ada. Klien baru paket Enterprise mendarat di halaman kosong yang menyuruhnya meminta akses kepada dirinya sendiri.

> **Catatan perbaikan (Claude, 2026-12-25):** `/dashboard` mengantar ke dasbor pertama yang boleh dibuka. `3beaa130`

### PE-018 🟢 Kelola Cabang (tambah cabang kedua): umpan balik buruk dan data wilayah tidak lengkap
Cabang "Outlet Bandung Dago" berhasil dibuat (kuota tampil 0/25 pengguna per cabang; paket menyebut 3 outlet, batas outlet tidak ditampilkan di halaman ini). Masalah: (a) setelah klik Buat, dialog tetap terbuka, tidak ada toast sukses dan daftar tidak langsung berubah; klik Buat kedua baru memberi "Nama sudah ada sebelumnya" (pencegahan duplikat bekerja, tetapi pengguna awam mengira gagal); (b) tombol Buat nonaktif tanpa petunjuk kolom mana yang kurang; (c) dropdown Kelurahan "Tidak ada data" untuk Kecamatan Coblong dan Andir (Kota Bandung), padahal Jawa Barat dan kota/kecamatan terisi: data wilayah tidak lengkap; (d) kolom Kota/Provinsi di daftar cabang tampil "—" untuk cabang yang baru dibuat.

> **Catatan perbaikan (Claude, 2026-12-25):** Data desa dilengkapi otomatis saat deploy; umpan balik form cabang diperbaiki. `0c773eb6`, `6b128a80`

### PE-019 🟢 Gaji dibayar dari Kas 1101, bukan Bank; kas dan bank bisa minus tanpa peringatan
Jurnal HJ-PAYROLL-PAID mengkredit 1101 Kas dan Setara Kas Rp 5.595.000. Digabung dengan PE-003 (pembelian dari Bank 1103, penjualan masuk 1101), setelah semua transaksi uji: **Kas 1101 = -Rp 551.000, Bank 1103 = -Rp 3.500.000**, total aset **-Rp 3.295.000** di Neraca. Sistem tidak memperingatkan saat pembayaran/gaji membuat saldo kas atau bank minus; hanya Neraca menampilkan "2 akun memiliki saldo yang berlawanan dengan sisi normalnya". Rekomendasi: peringatan (bukan blokir) saat saldo akun kas/bank akan minus, dan pemilihan rekening pembayaran gaji.

> **Catatan perbaikan (Claude, 2026-12-25):** Saldo kas atau bank minus diberi peringatan; penggajian baru memakai Bank. `0f8676c5`

### PE-020 🟢 Rekonsiliasi laporan akhir sesi (semua transaksi Enterprise)
| Laporan | Hasil | Cocok? |
| --- | --- | --- |
| Neraca Saldo | Debit = Kredit = Rp 36.541.000 | Ya |
| Laba Rugi | Pendapatan 4.565.000 (4.400.000 SO + 165.000 POS); Beban 10.991.000 (Gaji 6.000.000, Lainnya 1.500.000, HPP 3.486.000, Selisih Kas 5.000); Laba -6.426.000 | Ya, sama dengan hitungan manual |
| Neraca | Aset -3.295.000 = Liabilitas 3.131.000 (Utang Usaha 2.242.000, Utang Pajak 484.000, Utang PPh 21 405.000) + Ekuitas -6.426.000 | Seimbang |
| Persediaan | 3.780.000 - 3.486.000 = 294.000 = 7 pak x 42.000 | Ya |
Catatan: nominal benar, kecuali PPh 21 yang salah tarif (PE-010) dan PPN Masukan 462.000 pada faktur yang subtotalnya diubah (PE-001). Laporan Neraca Saldo memuat jurnal Desember saja karena Januari-November berstatus Tertutup.

### PE-021 🟢 Keamanan paket dan data
- **Kebocoran fitur paket:** `/chat` terbuka tetapi menampilkan "Chat belum diaktifkan untuk cabang ini" (digerbang benar). Dasbor/halaman Restoran, Proyek dan Tugas, Pengelola (`/core/users`) diblok dan dialihkan. Halaman Penyewaan, CRM, Manufaktur, Apotek, Lapangan, Marketplace tidak ada (404) untuk paket ini. Tidak ada kebocoran modul terbukti. Yang tersisa dari dugaan sebelumnya: laporan "Penjualan Resep" dan "Kinerja Kampanye Outreach" ikut tampil di katalog Laporan (belum dipastikan menampilkan data; dicatat untuk diperiksa BE).
- **Isolasi antar-klien:** membuka slug dokumen klien lain (PO, jurnal, aset, karyawan dari Akuntansi dan Ranahku) menghasilkan "tidak ditemukan"/kosong; tidak ada data bocor. Kekurangan sama seperti PA: tombol aksi (Ubah, Posting, Balikkan, Hapus, Buat Faktur) tetap tampil di atas pesan tidak ditemukan.
- **Validasi:** NIK harus 16 digit; nama cabang unik; jurnal tidak seimbang ditolak; penyusutan periode masa depan ditolak server.

---

## Status uji paket Enterprise (2026-12-25)

**Diuji dan dicatat:** peta menu dan kelengkapan; siklus beli (PO, GR, faktur, bayar) dan jual (SO, DO, faktur, bayar) dengan jurnal; POS (sesi, penjualan, selisih kas, tutup); jurnal manual dan periode tertutup; HRM (departemen, jabatan, karyawan, penggajian, jurnal gaji); aset tetap (daftar, penyusutan); cabang kedua; laporan keuangan; keamanan paket dan antar-klien.
**Tidak bisa dituntaskan karena aturan sistem:** jurnal penyusutan Januari 2027 (ditolak "periode di masa depan", hari ini 25 Des 2026). Slip gaji (PE-011) diblok oleh status periode.

### Ringkasan temuan
| Tingkat | Jumlah | ID |
| --- | --- | --- |
| 🔴 Tinggi | 2 | PE-001 (pajak faktur tidak proporsional), PE-010 (PPh 21 salah tarif) |
| 🟡 Sedang | 15 | PE-002 s/d PE-008, PE-011 s/d PE-015, PE-017 s/d PE-019 |
| 🟢 Baik | 4 | PE-009, PE-016, PE-020, PE-021 |

### Prioritas perbaikan untuk Claude di VS Code
1. **PE-010** rumus PPh 21 TER (Rp 6.000.000 TK/0 harus Rp 45.000), lalu uji K/1, B, C dan bulan Desember (TER ke tarif Pasal 17).
2. **PE-001** pajak faktur pembelian harus dihitung ulang saat subtotal diubah.
3. **PE-014 dan PE-013** akun beban penyusutan bawaan, jurnal perolehan aset, alasan tombol nonaktif, menu Aset Tetap.
4. **PE-003 dan PE-019** konsistensi akun kas/bank di penjualan, pembelian, gaji; peringatan saldo minus.
5. **PE-011** slip gaji terbit otomatis dan bisa dibuat setelah dibayar.
6. **PE-002** peringatan dokumen belum terjurnal atau ekspor jurnal otomatis.
7. PE-004, PE-005, PE-006, PE-007, PE-012, PE-015, PE-017, PE-018 (UX dan data bawaan).


---

## Lanjutan uji Keuangan: rekening bank dan rekonsiliasi (sesi 2026-12-25, setelah laporan akhir)

**Data uji (jangan dihapus):** rekening "BCA Operasional" (Bank Central Asia, 0123456789, saldo awal Rp 10.000.000; jurnal JRN-OB-20261225-0001); impor rekening koran `bsi-20261225120348750` (3 baris, berkas Excel buatan sendiri).

### PE-022 🟢 Rekening bank hanya bisa dihubungkan ke akun Kas (1101/1102), akun 1103 Bank tidak ditawarkan
Dropdown "Bagan Akun" pada Buat Rekening Bank hanya berisi 1101 Kas dan Setara Kas dan 1102 Kas Kecil. Akun **1103 Bank** (yang ada di bagan akun dan dipakai pembayaran pembelian) tidak muncul. Akibatnya saldo awal rekening BCA masuk ke 1101 (Dr 1101 / Cr 3103 Ekuitas Saldo Awal Rp 10.000.000, jurnal seimbang), dan rekonsiliasi bank membandingkan rekening koran dengan **seluruh** akun 1101: transaksi tunai POS (Rp 165.000), selisih kas POS, dan gaji ikut muncul sebagai "transaksi buku yang tidak cocok". Ini akar PE-003 dan PE-019 (Kas dan Bank tercampur). Rekomendasi: tawarkan akun bertipe bank (1103) pada rekening bank, atau jadikan 1103 dipakai konsisten di seluruh modul.

> **Catatan perbaikan (Claude, 2026-12-25):** Akun Bank tersedia untuk rekening bank pada pembaruan sebelumnya. Mohon diuji ulang.

### PE-023 🟢 Ringkasan rekonsiliasi tidak konsisten dengan daftar
Setelah impor, bagian "Ada di Pembukuan, Tidak di Bank" menampilkan Rp 0 dan Transaksi 0, padahal daftar "Transaksi Buku yang Tidak Cocok" memuat 4 baris (SJ-SPB 4.884.000, POS 165.000, POS-VAR -5.000, gaji -5.595.000). "Cari Saran" menjawab "Saran Diperbarui" tanpa hasil, wajar karena tidak ada kecocokan nominal, tetapi pengguna tidak diberi tahu alasannya. Saldo Buku Rp 9.449.000 sudah benar (10.000.000 - 551.000).

> **Catatan perbaikan (Claude, 2026-12-25):** Transaksi buku di luar periode dan pencarian tanpa saran diberi keterangan. `0c773eb6`

### PE-024 🟢 Impor rekening koran
Berkas Excel dengan kolom Tanggal, Keterangan, Debit, Kredit, Saldo terdeteksi otomatis (kolom tanggal, uang masuk = Kredit, uang keluar = Debit, format tanggal Y-m-d, pratinjau baris benar), baris tersimpan 3 dari 3, nominal biaya admin tampil -15.000 dengan benar. Saldo rekening koran Rp 12.485.000 terbaca dari kolom Saldo. Pilihan bank di dropdown memuat 74 bank; "BCA" dan "BCA Syariah" berdekatan sehingga mudah salah pilih (tidak ada logo/kode bank).

### Yang belum dikerjakan di sesi ini (jujur)
Aturan bank (buat aturan lalu "Terapkan Aturan Bank"); pencocokan manual dan setujui saran; pusat biaya; retur beli dan jual; penawaran dan RFQ; transfer stok antar-cabang/gudang dan stok opname; modul Persetujuan; pengguna kedua dan pemisahan tugas; absensi, cuti, THR, klaim biaya; saldo awal Bagan Akun dan tutup buku; uji XSS dan duplikat kontak/SKU; ekspor PDF/Excel; konsistensi bantuan halaman dan tur. Ringkasan jumlah temuan di atas belum memasukkan PE-022 s/d PE-024: total kini 3 tinggi, 16 sedang.


### PE-025 🟡 Persetujuan dan pengguna: bawaan tanpa kontrol, daftar pengguna kosong
- **Konfigurasi Alur Persetujuan kosong** ("Tidak ada data"; ada tombol Gunakan Template). Klien baru paket Enterprise (menu Persetujuan tersedia) tidak punya alur bawaan, sehingga PO, faktur, dan pembayaran yang diajukan otomatis disetujui pemilik. Untuk klien yang membeli paket karena butuh kontrol, sebaiknya ada template bawaan yang ditawarkan di Mulai Cepat atau peringatan "belum ada alur persetujuan".
- **Kelola Pengguna menampilkan "Tidak ada data / 0 dari 0"** padahal banner langganan menyebut pengguna 1/25 (pemilik). Pemilik tidak tampil di daftar; wajar bila disengaja, tetapi klien awam tidak tahu siapa saja yang punya akses.
- Pembuatan pengguna kedua (butuh kata sandi) sengaja tidak dilakukan penguji; uji pemisahan tugas (pembuat vs penyetuju, pengguna cabang A vs B) **belum dilakukan** dan perlu akun kedua dari pemilik.

> **Catatan perbaikan (Claude, 2026-12-25):** Bawaan tetap tanpa alur persetujuan. Alur yang saklarnya mati kini ditandai (`436dd587`).

### PE-026 🔴 Retur penjualan tidak membalik PPN Keluaran, dan tidak terhubung ke faktur
Retur RTN/2026/12/0001 (5 pak x Rp 55.000 = Rp 275.000) dari DO/2026/12/0001, diajukan lalu "Ekspor ke Jurnal" (SJ-RTN-20261225-0001, seimbang Rp 485.000): Dr 4012 Retur Penjualan 275.000 / Cr 1121 Piutang 275.000; Dr 1410 Persediaan 210.000 (5 x 42.000) / Cr 5010 HPP 210.000. Nominal stok/HPP benar. **Masalah:** pelanggan membeli dengan PPN 11% (faktur Rp 4.884.000 termasuk PPN Rp 484.000), jadi retur 5 pak harus membalik PPN Rp 30.250 (Dr 2190 Utang Pajak) dan mengkredit piutang Rp 305.250. Sistem hanya mengkredit piutang Rp 275.000 tanpa baris pajak, sehingga PPN Keluaran di SPT terlalu besar Rp 30.250 dan piutang pelanggan salah. Kolom "Faktur" pada retur kosong ("—"): retur dibuat dari pengiriman, bukan dari faktur, sehingga tidak ada nota kredit yang mengurangi faktur INV-S/2026/12/0001 (yang sudah lunas); kelebihan bayar pelanggan tidak punya alur pengembalian dana.

> **Catatan perbaikan (Claude, 2026-12-25):** Sebagian. PPN retur dibalik (`3cac4d31`). Alur pengembalian dana untuk faktur yang sudah lunas belum ada.

### PE-027 🟢 Salah label di form retur penjualan, dan satu kolom lagi
Di Buat Retur, kolom alasan retur berlabel **"Hapus permanen retur ini?"** (seharusnya "Alasan Retur"; teks konfirmasi hapus terpakai sebagai label). Kolom jumlah tidak memilih seluruh isi saat triple-click sehingga mudah menghasilkan angka 1005. Yang berfungsi: retur melebihi sisa (100 dari 80) ditolak dengan pesan "Kuantitas retur melebihi sisa kuantitas terkirim untuk item ini."; sisa dan "Sudah Diretur" tampil di bawah kolom jumlah; slug dokumen retur `...-rtn` tanpa nomor (tidak unik per dokumen, perlu dicek untuk retur kedua).

> **Catatan perbaikan (Claude, 2026-12-25):** Label alasan retur diluruskan, isian angka terpilih saat dimasuki. `adac35f6`

### PE-028 🟢 Transfer stok dan stok opname (gudang kedua "BACK")
Data uji (jangan dihapus): gudang BACK "Gudang Cadangan Belakang"; TRF/2026/12/0001 (2 pak MAIN ke BACK, pengiriman S1, diterima); STK/2026/12/0001 (BACK, sistem 2, aktual 1, selisih -1, selesai).
- Transfer: Ajukan (otomatis Disetujui) > Pengiriman Baru > Terima (kekurangan dicatat sebagai kerugian persediaan, kelebihan sebagai pendapatan lain, tertulis di dialog). Riwayat stok benar: MAIN 12 ke 10 (Transfer out), BACK 0 ke 2 (Transfer in). Jurnal IJ-TRF-OUT dan IJ-TRF-IN masing-masing Rp 84.000 (2 x 42.000), saling meniadakan. Jumlah melebihi stok otomatis dipotong ke maksimum (12).
- Opname: item terisi otomatis dari stok sistem; selisih -1 terhitung; saat Selesai terbentuk penyesuaian stok (BACK 2 ke 1) dan jurnal IJ-STK Rp 42.000 (1 x 42.000), seimbang.
- Stok retur (RTN) menambah MAIN 7 ke 12 dengan benar.

### PE-029 🟢 Kekurangan kecil di transfer, opname, dan retur
(a) Slug dokumen tanpa nomor urut: `...-trf`, `...-stk`, `...-rtn` (dokumen kedua berisiko bentrok atau diberi sufiks acak; perlu dicek dengan membuat dokumen kedua). (b) Setelah Simpan, transfer membuka halaman `/edit/` berjudul "Memuat" sebelum terisi. (c) Riwayat stok untuk Retur Penjualan menampilkan referensi "—" (bukan nomor RTN). (d) Opname yang sudah Selesai masih memiliki tombol Hapus (penghapusan tidak diuji; mengikuti aturan jangan hapus data uji); perlu dipastikan menghapus opname selesai membalik jurnal IJ-STK dan stok atau diblok. (e) Dialog "Selesaikan Stok Opname" memuat teks "Peringatan Penyelesaian Stok Opname" tanpa isi yang jelas bagi pengguna awam.

> **Catatan perbaikan (Claude, 2026-12-25):** Judul halaman ubah transfer diperbaiki. `adac35f6`

### PE-030 🟢 Retur pembelian tidak membalik PPN Masukan (pasangan PE-026)
Data uji: RTN-P/2026/12/0001 (3 pak x Rp 42.000 = Rp 126.000 dari GR/2026/12/0001). Ajukan, Selesaikan Retur; jurnal PJ-RTN-20261225-0001 terbentuk otomatis: Dr 2102 Utang Usaha 126.000 / Cr 1410 Persediaan 126.000 (seimbang). PO dibeli dengan PPN Masukan 11%, jadi retur harus mengkredit PPN Masukan Rp 13.860 dan mengurangi utang Rp 139.860; sistem hanya Rp 126.000 tanpa baris pajak sehingga PPN Masukan yang dapat dikreditkan terlalu besar. Tambahan: (a) retur pembelian terjurnal otomatis saat "Selesaikan Retur", sedangkan retur penjualan harus "Ekspor ke Jurnal" manual (inkonsisten, lihat PE-002); (b) label kolom alasan retur sama-sama salah "Hapus permanen retur ini?"; (c) kolom "Sisa" menampilkan 95 diterima, padahal 5 ditolak dan stok masuk hanya 90 (bisa meretur lebih dari stok layak); (d) pola slug berbeda: retur pembelian `...-rtn-20261225`, retur penjualan `...-rtn` (tidak seragam).

> **Catatan perbaikan (Claude, 2026-12-25):** PPN Masukan ikut dibalik. `3cac4d31`

### PE-031 🟢 Cuti dan absensi (HRM)
Data uji (jangan dihapus): LVR/2026/12/0001 Cuti Sakit Budi Santoso 28-30 Des 2026 (3 hari, status Disetujui).
- **Berfungsi:** 8 jenis cuti bawaan sesuai praktik Indonesia (tahunan 12 hari, duka 2, nikah 3, melahirkan 90, haji 40, ayah 2, sakit, tanpa bayar); saldo cuti tahunan karyawan baru 0 dan pengajuan ditolak "Tidak ada sisa saldo cuti untuk jenis cuti ini" (sesuai aturan masa kerja 12 bulan).
- **Cuti Sakit 3 hari langsung "Disetujui" tanpa lampiran surat dokter dan tanpa alur persetujuan** (lampiran 0, tombol "Unggah Berkas" opsional). Untuk cuti sakit lebih dari 2 hari praktik umum mensyaratkan surat dokter; sebaiknya wajib lampiran di atas ambang yang bisa dikonfigurasi. Tombol "Buat Tugas" ikut muncul (lihat PE-008).
- **Penggajian Desember diproses dan dibayar tanpa satu pun catatan absensi, dan hasilnya gaji pokok penuh Rp 6.000.000.** Sistem tidak memperingatkan "belum ada data kehadiran" sebelum Proses. Setelah itu menambah absensi Desember ditolak "Absensi terkunci karena periode gaji telah diproses" (penjaga sah, tetapi pesan tidak menyarankan langkah, mis. membuka kembali periode). Urutan yang benar bagi klien awam (absensi dulu, baru gaji) tidak dipandu.
- **Kolom jam di Tambah Absensi menerima teks mentah** dan menggabungkan ketikan ("00845AM0:00", "00:17:0000"); hanya benar bila isi lama dipilih semua lebih dulu lalu diketik "08:45". Format 12 jam/24 jam dan tanggal berbeda antarkolom (tanggal check-in terformat otomatis, tanggal selesai cuti tampil mentah "30122026" sampai blur).
- Cuti disetujui untuk tanggal 28-30 Des padahal periode gaji Desember sudah Dibayar: tidak ada penyesuaian gaji atau peringatan.

> **Catatan perbaikan (Claude, 2026-12-25):** Batas hari wajib surat keterangan bisa diatur per jenis cuti; tanpa lampiran tidak bisa disetujui. `0c773eb6`
