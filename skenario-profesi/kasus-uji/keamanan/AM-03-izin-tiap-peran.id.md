# AM-03 Tombol disembunyikan belum tentu terkunci

**Peran:** peran "hanya lihat" · **Sumbu:** peran · **Teknik:** tabel keputusan

## Kenapa ini ada
Yang menentukan keamanan adalah server, bukan tampilan.

Buat peran yang hanya boleh melihat pesanan penjualan. Untuk tiap aksi (buat, ubah, hapus, setujui, ekspor, impor):

| Periksa | Harus |
| --- | --- |
| Tombol | mati dengan alasan |
| Ketik alamat halaman buat | ditolak |
| Ulangi permintaan simpan dari akun admin memakai sesi peran ini | ditolak server |
| Versi massal (`create-bulk`, `delete-bulk`) | ditolak juga |
| Cabut izin saat pengguna sedang login | berlaku tanpa perlu login ulang, atau catat lamanya |

Ulangi untuk pembelian, jurnal, penggajian, dan pengguna.

## Lulus kalau
Tidak ada aksi berhasil tanpa izin.
