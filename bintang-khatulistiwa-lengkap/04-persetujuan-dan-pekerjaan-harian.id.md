# Bab 4. Siapa boleh memutuskan apa

## Cerita
Pak Hendra berkata: "Belanja di atas sepuluh juta harus lewat gue." Dian harus menerjemahkan kalimat itu ke aplikasi.

## Target
- [ ] Aturan persetujuan sesuai nilai.
- [ ] Penyetuju tahu ada yang menunggu.
- [ ] Setiap keputusan berjejak.

## Langkah

### 1. Alur dan ambang
- **Apa ini:** siapa menyetujui, berurutan.
- **Kenapa ada:** satu orang tidak boleh membuat dan mengesahkan sendiri.
- **Kerjakan:** `client-master/approval-workflow-configs`, `client-master/approval-workflow-configs/edit-bulk`, `client-master/approval-amount-thresholds` (di atas 10.000.000 dua tingkat).
- **Harus:** nilai 9.999.999 satu tingkat, 10.000.001 dua tingkat. [JL-09](../skenario-profesi/kasus-uji/jual/JL-09-persetujuan-bertingkat.id.md)

### 2. Kotak persetujuan dan persetujuan cepat (**BARU**)
- **Kerjakan:** ajukan permintaan pembelian, cuti, dan klaim. Sebagai penyetuju buka `approvals/approval-requests`; setujui dari daftar, tolak satu dengan alasan, minta revisi satu.
- **Harus:** pemohon diberi tahu; tolak tanpa alasan ditolak sistem.

### 3. Halaman Hari Ini
- **Kerjakan:** buka `today` dengan tiga akun berbeda.
- **Harus:** tiap orang hanya melihat pekerjaannya; hilang setelah dikerjakan. [PN-04](../skenario-profesi/kasus-uji/peran/PN-04-pekerjaan-hari-ini.id.md)

### 4. Notifikasi
- **Kerjakan:** `dashboard/notifications`; buka tautannya.
- **Harus:** mengantar tepat ke dokumen; teks tidak mentah.

### 5. Tingkat konfirmasi aksi
- **Apa ini:** aksi berisiko minta konfirmasi, aksi rutin tidak.
- **Kerjakan:** hapus, setujui, balik jurnal, ubah status meja.
- **Harus:** aksi berisiko meringkas dampaknya; tombol mati menyebut alasannya saat diarahkan.

### 6. Cara mengisi dan bantuan (**BARU**)
- **Kerjakan:** di halaman buat dokumen, buka panduan prasyarat dan "cara mengisi". Klik ikon tanda tanya. Jalankan tur halaman.
- **Harus:** isi sesuai layar dan bahasa aktif.

## Coba salah
| Coba | Harus |
| --- | --- |
| Menyetujui buatan sendiri dengan pemisahan tugas aktif | ditolak |
| Tingkat dua menyetujui lebih dulu | ditolak |
| Ubah dokumen yang sudah disetujui | ditolak |
| Ubah status lewat isian buatan sendiri | diabaikan; status hanya lewat alurnya (**BARU**) |
| Hapus dokumen yang sudah berdampak | ditolak (**BARU**) |
| Matikan alur saat ada dokumen menunggu | dokumen tidak macet selamanya |

## Sapu halaman
| Halaman | Periksa |
| --- | --- |
| `reports/approval-turnaround` | lama persetujuan cocok dengan uji tadi |
| `dashboard/employee` | ringkasan milik pribadi |

## Bukti selesai
Satu dokumen bisa diceritakan lengkap: siapa membuat, siapa menyetujui, kapan, dan apa catatannya.
