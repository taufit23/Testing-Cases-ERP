# Bab 4. Siapa boleh memutuskan apa

Akun: Dian (admin), Clara (pembelian, pemohon), Umar (keuangan, penyetuju). Sandi **Bintang#2026**.

## Target
- Aturan persetujuan sesuai nilai.
- Penyetuju tahu ada yang menunggu.
- Setiap keputusan berjejak.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Manajemen Cabang > Alur Persetujuan** dan **Batas Nominal Persetujuan** (Dian) | Alur **Permintaan Pembelian**: tingkat 1 peran **Pembelian**; tingkat 2 peran **Keuangan**. Batas nominal: di atas **10.000.000** wajib dua tingkat. Coba juga **Ubah Banyak** pada dua alur sekaligus. | Dokumen senilai **9.999.999** satu tingkat; **10.000.001** dua tingkat. |
| 2 | **Pembelian > Permintaan Pembelian** (Clara) | Buat permintaan: barang **Air mineral**, jumlah **20 dus**, tujuan **Gudang Pusat**. Ajukan. Prioritas **Normal**, tanggal dibutuhkan **7 hari lagi**, catatan **Stok menipis**. Ajukan lalu buka **Persetujuan > Permintaan Persetujuan** dengan akun Dian untuk menyetujui. | Status menunggu persetujuan; nomor berawalan PST. |
| 3 | **Persetujuan > Permintaan Persetujuan** (Umar) | Setujui permintaan Clara dari daftar. Ajukan dua permintaan lagi dari Clara: **tolak** satu dengan alasan **Anggaran belum ada**; **minta revisi** satu dengan catatan **Kurangi jumlah**. Coba tolak tanpa alasan. | Clara diberi tahu; tolak tanpa alasan ditolak sistem. |
| 4 | **Hari Ini** (Clara, Umar, Dian bergantian) | Buka halaman Hari Ini dengan tiga akun. Catat tiga hal: butir yang muncul, urutannya, dan apakah tombol di butir membawa ke halaman yang tepat. Clara melihat butir pembelian, Umar butir keuangan, Dian butir persiapan. | Tiap orang hanya melihat pekerjaannya; butir hilang setelah dikerjakan. |
| 5 | **Dasbor > Notifikasi** (Clara) | Buka notifikasi persetujuan, klik tautannya. Pastikan ada notifikasi **Permintaan pembelian menunggu persetujuan**; tautannya membuka dokumen itu langsung. Tandai dibaca: angka lencana berkurang. | Mengantar tepat ke dokumen; teks tidak mentah. |
| 6 | Konfirmasi aksi (Dian) | Coba: hapus satu master, setujui dokumen, balik satu jurnal, ubah status satu meja. Hasil: hapus master → muncul dialog ringkasan dampak; setujui dokumen → dialog konfirmasi; balik jurnal → minta alasan; ubah status meja → toast tanpa dialog (bisa dibalik). | Aksi berisiko menampilkan ringkasan dampak; tombol mati menyebut alasannya saat diarahkan. |
| 7 | Halaman buat dokumen (Clara) | Buka **Pembelian > Pesanan Pembelian > Tambah**: lihat panel prasyarat dan "cara mengisi"; klik ikon **?**; jalankan tur halaman. | Isi sesuai layar dan bahasa aktif. |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Clara menyetujui permintaan buatannya sendiri (pemisahan tugas aktif) | Ditolak |
| Penyetuju tingkat 2 menyetujui sebelum tingkat 1 | Ditolak |
| Ubah dokumen yang sudah disetujui | Ditolak |
| Kirim status lewat isian buatan sendiri | Diabaikan; status hanya lewat alurnya |
| Hapus dokumen yang sudah berdampak | Ditolak |
| Matikan alur saat ada dokumen menunggu | Dokumen tidak macet selamanya |

## Periksa halaman
**Laporan > Turnaround Persetujuan** (lama persetujuan cocok dengan uji tadi); **Dasbor > Karyawan** (ringkasan milik pribadi).

## Bukti akhir
Satu dokumen bisa diceritakan lengkap: siapa membuat, siapa menyetujui, kapan, dan catatannya.
