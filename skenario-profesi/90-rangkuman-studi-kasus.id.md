# Rangkuman studi kasus yang sudah ada

Folder lama di repo ini **tidak perlu dibaca dari awal**. Pakai sebagai **data variasi**: ulangi skenario profesi dengan jenis usaha lain untuk mencari masalah yang tidak muncul di toko biasa.

## Per jenis usaha (akuntansi)

| Folder | Usaha | Yang membuatnya berbeda | Pakai untuk berkas |
| --- | --- | --- | --- |
| [accounting](../accounting/) | Retail (PT Retail Nusantara Jaya) | Dasar: akun, periode, saldo awal | 10 |
| [accounting-retail-tahun-berjalan](../accounting-retail-tahun-berjalan/) | Retail yang sama, 20 bulan | Lintas tahun, tutup buku berulang | 10 |
| [accounting-pos-retail](../accounting-pos-retail/) | Minimarket 2 toko | Hanya modul Accounting dan POS, tanpa pembelian dan penjualan | 05, 10 |
| [accounting-construction](../accounting-construction/) | Konstruksi | Pendapatan bertahap, uang muka, retensi | 10, 17 |
| [accounting-ecommerce](../accounting-ecommerce/) | Toko daring | Volume tinggi, banyak penyedia bayar, refund | 09, 10 |
| [accounting-education](../accounting-education/) | Yayasan sekolah | Unit per jenjang | 10 |
| [accounting-fnb-kafe](../accounting-fnb-kafe/) | Kafe 3 gerai | Transaksi kecil sangat banyak | 05, 06, 10 |
| [accounting-hospitality](../accounting-hospitality/) | Hotel | Bayar di muka, pendapatan ditangguhkan, USD | 09, 10 |
| [accounting-klinik-gigi](../accounting-klinik-gigi/) | Klinik gigi 3 cabang | Komisi dokter, piutang asuransi, periode mingguan | 10, 12 |
| [accounting-klinik-umum](../accounting-klinik-umum/) | Klinik 6 cabang | Kapitasi BPJS, farmasi, dokter paruh waktu | 10, 12 |
| [accounting-rumah-sakit](../accounting-rumah-sakit/) | Rumah sakit | Klaim asuransi, fee dokter, pinjaman bank | 09, 10 |
| [accounting-manufaktur](../accounting-manufaktur/), [accounting-manufaktur-2](../accounting-manufaktur-2/) | Pabrik makanan dan minuman | Impor valas, periode kuartalan | 10, 14 |
| [accounting-ngo](../accounting-ngo/) | Lembaga nirlaba | Dana terikat ditiru dengan akun dan unit; tidak ada entitas donor | 10 |
| [accounting-nusatech](../accounting-nusatech/) | Konsultan TI + toko elektronik | 3 unit bisnis | 10, 17 |
| [accounting-service-agency](../accounting-service-agency/) | Agensi jasa | Tagihan berulang, tanpa persediaan | 07, 17 |

## Per alur transaksi

| Folder | Isi | Pakai untuk berkas |
| --- | --- | --- |
| [purchasing](../purchasing/), [purchasing-nusatech](../purchasing-nusatech/), [purchasing-coretax](../purchasing-coretax/) | Permintaan sampai pesanan | 04 |
| [sales](../sales/), [sales-nusatech](../sales-nusatech/), [sales-coretax](../sales-coretax/) | Penawaran sampai pesanan | 07 |
| [accounting-coretax](../accounting-coretax/) | Memakai data awal bawaan seeder | 10 |
| [inventory-nusatech](../inventory-nusatech/) | Stok awal, opname, lot dan serial | 03 |
| [hrm-nusatech](../hrm-nusatech/) | 30 karyawan: absensi, gaji, cuti, komisi | 11, 12 |
| [global-testing](../global-testing/) | Cara menguji akuntansi dari sudut bisnis | 10 |

## Paket lengkap dan khusus

| Folder | Isi |
| --- | --- |
| [medika-nusantara-sejahtera](../medika-nusantara-sejahtera/) | Semua fitur, satu perusahaan, ada peta jalan dan lembar centang |
| [sehat-sentosa-farma](../sehat-sentosa-farma/) | Semua modul dan bab manual, usaha kesehatan |
| [ranahku](../ranahku/) | Urutan kerja satu kunjungan per halaman |
| [penjualan-sewa-aplikasi](../penjualan-sewa-aplikasi/) | Aplikasi sebagai produk langganan, termasuk mitra (berkas 01, 18) |
| [asisten-ai-agen](../asisten-ai-agen/) | Kemampuan lanjutan asisten AI (uji lewat berkas 02 dan 19) |
| [cloud-prompts](../cloud-prompts/), [scripts](../scripts/), [SharingPlants](../SharingPlants/) | Alat bantu dan rancangan, bukan skenario uji |
| [_deferred-integrated](../_deferred-integrated/) | Ditunda: umur piutang dan utang terintegrasi, kini tercakup di berkas 04, 07, 09 |

Folder yang akhiran namanya sama dengan jenis usaha **bukan** berarti aplikasi punya fitur khusus industri itu. Contoh: klinik dan rumah sakit diuji dengan modul umum.
