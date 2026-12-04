# Fase pengujian, aktor, dan cara menilai

## 19 aktor dan berkasnya

Pasangan staf dan manajer memakai berkas yang sama: **staf mengerjakan transaksi**, **manajer memutuskan dan membaca laporan** dengan akun yang berbeda.

| Aktor | Target | Berkas dan bagian |
| --- | --- | --- |
| Business Owner | Memantau performa | 19 (T1, T2) |
| Director | Mengawasi pencapaian | 19 (T2, T3), 11 (T5 OKR) |
| Finance Manager | Mengendalikan arus keuangan | 09 (T5), 10 (T4) |
| Accountant | Akurasi pencatatan | 10 |
| Procurement Manager | Mengendalikan pengadaan | 04 (T1, T7), 02 (T4) |
| Procurement Staff | Menyelesaikan pembelian | 04 (T2 sampai T6) |
| Warehouse Manager | Mengendalikan persediaan | 03 (T4, T6) |
| Warehouse Staff | Akurasi stok | 03 (T2, T3, T5) |
| Sales Manager | Performa penjualan | 07 (T4, T5), 08 (T3) |
| Sales Staff | Menyelesaikan penjualan | 07 (T2), 08 (T2) |
| Marketing Manager | Keberhasilan kampanye | 08 (T4), 05 (T3) |
| Cashier | Transaksi kasir | 05 (T2) |
| Restaurant Manager | Operasional restoran | 06 |
| HR Manager | Mengelola SDM | 11 (T5, T7) |
| HR Staff | Administrasi karyawan | 11 (T1 sampai T4) |
| Payroll Staff | Perhitungan gaji | 12 |
| Project Manager | Mengendalikan proyek | 17 |
| System Administrator | Konfigurasi dan akses | 02 |
| SaaS Administrator | Tenant dan langganan | 01 |

Aktor tambahan yang ada di aplikasi tapi tidak di tabel: urusan umum (13), produksi dan mutu (14), tambang (15), sewa (16), kerjasama (18), pihak luar (20).

## 9 fase

| Fase | Fokus | Yang dikerjakan | Boleh lanjut bila |
| --- | --- | --- | --- |
| 1 | Per modul | Hanya T pertama dan kedua tiap berkas profesi: bisa diisi, disimpan, tampil | Tidak ada halaman yang galat saat dibuka |
| 2 | Per peran | Seluruh berkas 01 sampai 20, tiap berkas dengan akun perannya | Setiap aktor bisa selesai tanpa meminjam akun admin |
| 3 | Skenario bisnis | [30](30-proses-bisnis-ujung-ke-ujung.id.md) P01 sampai P12 | Tiap proses punya hasil |
| 4 | Lintas modul | Ulangi P01, P02, P05; cek tiap serah terima | Tidak ada data diketik ulang atau tercatat dobel |
| 5 | Validasi uang | Tabel di bawah | Neraca seimbang dan angka cocok dengan hitungan tangan |
| 6 | Kondisi tidak normal | Semua "Coba salah" | Semua ditolak dengan alasan yang bisa dipahami |
| 7 | Multi perusahaan | Dua klien dan dua cabang | Tidak ada data bocor antar klien |
| 8 | SaaS | 01 (T1, T2, T4, T5) | Daftar sampai terkunci dan aktif lagi berjalan |
| 9 | Manajemen | 19, semua `reports/` | Laporan cocok dengan transaksi fase 3 |

**Saran:** majukan fase 7 tepat setelah fase 2. Kebocoran data antar klien adalah kerusakan paling mahal, jangan menunggu urutan.

## Fase 5: dampak akuntansi yang harus kamu lihat

| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Terima barang dan faktur pemasok | Persediaan, PPN masukan | Utang |
| Bayar pemasok | Utang | Kas atau bank |
| Faktur penjualan | Piutang | Pendapatan, PPN keluaran |
| Barang terkirim | Harga pokok | Persediaan |
| Terima bayaran | Kas atau bank | Piutang |
| Penyusutan | Beban penyusutan | Akumulasi penyusutan |
| Gaji diakui | Beban gaji | Utang gaji, utang pajak dan BPJS |

Ini pola akuntansi umum. Akun dan waktu pengakuan di aplikasi mengikuti pemetaan serta mode jurnal tiap modul (mode manual menahan jurnal sampai diposting). Bila beda dari tabel, periksa pemetaannya dulu sebelum menyebutnya salah.

## Fase 7: daftar periksa dua klien

1. Login klien B, ketik alamat detail dokumen klien A. Harus ditolak.
2. Cari nama pelanggan, barang, dan karyawan klien A dari klien B. Harus kosong.
3. Nomor dokumen kedua klien boleh sama tanpa bentrok.
4. Menu pemilik aplikasi tidak muncul di klien mana pun.
5. Dalam satu klien: pengguna cabang Toko tidak melihat data cabang Pusat kecuali diberi.

## Cara menilai satu uji

| Kolom | Isi |
| --- | --- |
| Peran | Akun yang dipakai |
| Syarat awal | Data yang harus sudah ada |
| Langkah | Berkas dan target |
| Diharapkan | Dari kolom "Harus terjadi" |
| Terjadi | Apa yang kamu lihat |
| Hasil | Lulus, gagal, atau mentok |
| Berat | **Parah** (uang salah, data bocor, data hilang), **Sedang** (alur macet, ada jalan memutar), **Ringan** (teks, tampilan) |

Satu proses dinyatakan **diterima** bila tidak ada temuan Parah, dan setiap temuan Sedang punya jalan memutar yang kamu setujui.

## Referensi yang kamu berikan, dan cara dipakai

| Referensi | Dipakai untuk | Seberapa gue baca |
| --- | --- | --- |
| [SAP Process Navigator](https://me.sap.com/processnavigator) | Bentuk skrip uji: peran, langkah, hasil diharapkan, lulus/gagal | Hanya ringkasan hasil pencarian; portalnya butuh akun |
| [Dynamics 365 business processes](https://learn.microsoft.com/en-us/dynamics365/guidance/business-processes/overview) | Pembagian proses ujung ke ujung dan ketergantungan hulu-hilir | Ringkasan hasil pencarian |
| [ISTQB Acceptance Testing](https://istqb.org/certifications/certified-tester-acceptance-testing-ct-act/) | Uji penerimaan diturunkan dari proses bisnis | Ringkasan; silabus lengkap belum dibaca |
| [Oracle Cloud ERP](https://docs.oracle.com/en/cloud/saas/) | Integrasi keuangan lintas modul | **Belum dibaca** |
| [ERPNext](https://docs.frappe.io/erpnext) | Praktik penerapan | **Belum dibaca** |

Klasifikasi berat dan syarat "diterima" di atas adalah usulan gue, bukan kutipan dari referensi.
