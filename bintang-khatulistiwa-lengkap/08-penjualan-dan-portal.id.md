# Bab 8. Farhan menjual ke Toko Makmur

Akun: Farhan (penjualan), Umar (keuangan). Syarat: bab 3, 5, 7 selesai (stok keripik **215**, air mineral cukup). PPN **11%**.

## Target
- Penawaran sampai lunas tanpa ketik ulang.
- Batas kredit bekerja.
- Portal hanya menampilkan milik sendiri.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Penjualan > Konfigurasi Penjualan**, **Konfigurasi Jurnal Penjualan** (Dian) | Pemetaan: Piutang **1121**, Penjualan **4001**, Retur penjualan **4012**, PPN Keluaran **2190**, Beban pokok **5010**, Persediaan **1410**, Kas/bank **1103** (bukan akun induk 1101; catat sebagai temuan bila mengarah ke 1101). Kebijakan kelebihan bayar: **tolak**. Tab **Konfigurasi Penjualan**: urutan dokumen **Kirim dulu, baru faktur**; boleh faktur tanpa pengiriman: **mati**; wajib penawaran sebelum pesanan penjualan: **mati**; persentase bayar minimum sebelum kirim: **0%**; bukti bayar: **wajib** saat menandai tagihan dibayar; persetujuan: **penawaran** nyala, **pesanan penjualan** nyala, **pengiriman**, **faktur**, **pembayaran**, **retur** nyala; batas jatuh tempo ikut masa berlaku penawaran: nyala. Tab **Konfigurasi Jurnal**: mode jurnal faktur, pembayaran, dan retur = **Otomatis**; balik PPN keluaran proporsional pada retur: **nyala**; jurnal otomatis butuh persetujuan: **mati**. | Tersimpan. |
| 2 | **Penjualan > Penawaran** | Pelanggan **Toko Makmur**. Baris: **Air mineral 20 dus × 57.500** (harga khusus, ketik manual), **Keripik 100 g 200 bungkus × 8.000**. PPN 11%. Setujui. Lalu buka halaman publik **Minta Penawaran** dan kirim sebagai pemohon baru (Nama **Calon Pembeli**, email **calon@mail.com**, pesan **Minta harga air 50 dus**). | Subtotal 1.150.000 + 1.600.000 = 2.750.000; PPN 302.500; total **3.052.500**. Setelah disetujui menunggu jawaban pelanggan. Formulir publik tidak galat. |
| 3 | **Penjualan > Pesanan Penjualan** | Konversi penawaran jadi pesanan (klik sekali; coba klik dua kali cepat). Buat **pesanan kedua** Toko Makmur: **Obat batuk 100 botol × 17.000** + **Air mineral 320 botol × 2.500** = 2.500.000 (+ PPN). | Pesanan pertama tidak ganda. Pesanan kedua: 3.052.500 + 2.750.000 > batas kredit **5.000.000** → **tertahan** menunggu persetujuan. |
| 4 | **Penjualan > Pengiriman Penjualan** | Untuk pesanan pertama: kirim **60% dulu** (**12 dus air** dan **120 bungkus keripik**), lalu kirim sisanya. Hasil: pesanan berstatus **Terkirim sebagian** 60%, sisa 40% terbaca di laporan pesanan terbuka. | Sisa terlihat di **Laporan > Pesanan Penjualan Terbuka** sebelum kiriman kedua. Jurnal harga pokok seluruh pesanan: Dr 5010 / Cr 1410 = air 480 × 2.000 = 960.000 + keripik 200 × 1.920 = 384.000 = **1.344.000**. |
| 5 | **Penjualan > Dropship** | Satu baris dropship: **Obat batuk 10 botol**, pemasok **PT Tani Sejahtera**, dikirim langsung ke Warung Sari. Isi harga jual **15.000**/botol dan harga beli **10.000**/botol; stok gudang tidak berubah. | Stok gudang tidak bergerak. |
| 6 | **Penjualan > Faktur Penjualan**, **Tagihan Pembayaran Penjualan**, **Keuangan > Pembayaran Online** | Faktur penuh atas yang terkirim. Bayar **1.526.250** transfer BCA. Bayar sisa **1.526.250** lewat tautan bayar (mode uji). Coba ajukan faktur bernilai 0. | Faktur: Dr 1121 3.052.500; Cr 4001 2.750.000; Cr 2190 302.500. Status sebagian lalu lunas (Dr 1103 / Cr 1121). Faktur total nol tidak bisa diajukan. |
| 7 | **Penjualan > Retur Penjualan** | Retur **5 bungkus keripik** dari faktur tadi. Alasan retur **Kemasan rusak**; kembalikan stok ke **Gudang Toko**; retur 5 × harga jual keripik, nota kredit terbentuk. | 5 × 8.000 = 40.000 + PPN 4.400 = **44.400**: Dr 4012 40.000; Dr 2190 4.400; Cr 1121 44.400; stok kembali Dr 1410 / Cr 5010 = **9.600**. |
| 8 | **Penjualan > Faktur Penjualan** (valuta asing) | Pelanggan **CV Maju Jaya**, mata uang **USD**, baris **Jasa pasang 1 jam × 100 USD**, kurs **16.000** (= 1.600.000). Bayar saat kurs **16.200** (= 1.620.000). | Selisih **20.000** ke akun keuntungan selisih kurs; piutang USD nol. |
| 9 | **Manajemen Cabang > Akun Portal**, **Pengaturan Portal**, **Permohonan Portal** | Buat akun portal: **Toko Makmur** email **tokomakmur@mail.com**, sandi **Portal#2026**; pemasok **CV Mata Air** email **matair@mail.com**, sandi **Portal#2026**. Dari jendela lain buka halaman **Masuk Portal**. Sebagai Toko Makmur: lihat tagihan, **terima penawaran**, **pesan ulang** (Air mineral 10 dus), **ajukan retur** (Keripik 2 bungkus). Sebagai CV Mata Air: tanggapi pesanan, isi harga penawaran (air **2.000**), kirim faktur **INV-MA-009 1.000.000**. Tangani semua permohonan di **Permohonan Portal**. | Hanya data sendiri yang tampil. Setiap permintaan sampai ke staf dengan pemberitahuan. |
| 10 | **SDM > Aturan Komisi**, **Komisi** | Aturan **Komisi Penjualan**: **2%** dari penjualan bersih, penerima Farhan. Isi Nama aturan, Dasar **Penjualan bersih**, Persentase **2**, Penerima **Farhan**, berlaku mulai **hari ini**, status aktif. Hasil: setelah faktur dibayar, Komisi Farhan = 2% × penjualan bersih. | Komisi muncul untuk faktur lunas. |
| 11 | **Penjualan > Penagihan Piutang** (Farhan) | Untuk faktur Toko Makmur yang belum lunas dan lewat jatuh tempo: buat tindak lanjut tahap **1**, saluran **WhatsApp**, pesan **Mohon konfirmasi pembayaran faktur**, catatan **sudah dihubungi**; tandai **sudah ditindaklanjuti**. Lalu tahap **2**, saluran **Telepon**. | Riwayat tahap 1 dan 2 tercatat pada faktur itu; faktur lunas tidak muncul di daftar tagih. |

Tagihan bersih Toko Makmur setelah retur: 3.052.500 − 44.400 = **3.008.100**.

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Terima bayaran **4.000.000** untuk tagihan 3.052.500 | Ditolak (kebijakan tolak). Ubah ke "uang muka": kelebihan tercatat di **Keuangan > Uang Muka**. Kembalikan ke tolak |
| Pelanggan portal mengubah alamat ke tagihan pelanggan lain | Tidak ditemukan |
| Tanggal sepakat sebelum tanggal penawaran | Ditolak |
| Retur **250 bungkus** (lebih dari yang dikirim) | Ditolak |
| Klik dua kali Konversi penawaran | Satu pesanan |

## Periksa laporan dan dasbor
**Dasbor > Penjualan**, **Laporan > Analisis Penjualan, Margin Kotor, Analisis Diskon, Efektivitas Promosi, Konversi Penawaran, Kinerja Tenaga Penjualan, Realisasi Target Penjualan, Analisis Retur Penjualan, Buku Besar Pelanggan, Umur Piutang, Kinerja Pengiriman, Pembayaran Komisi, Kewajiban Cashback**.

## Bukti akhir
Saldo Toko Makmur di aplikasi = yang terlihat di portalnya = **3.008.100**. **Laporan > Umur Piutang** dan 1121 cocok, dikurangi saldo awal piutang lama 4.000.000 (bab 3).
