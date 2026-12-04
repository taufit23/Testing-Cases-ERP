# AM-10 Data pribadi secukupnya

**Peran:** penguji · **Sumbu:** peran · **Teknik:** tebak salah

Buka tab Jaringan, lalu periksa isi jawaban server (bukan hanya layar):

| Halaman | Tidak boleh ada |
| --- | --- |
| Dropdown karyawan | gaji, NIK, rekening, alamat |
| Daftar pengguna | hash sandi, token |
| Portal pelanggan | harga modal, catatan internal |
| Struk digital, halaman publik | data pelanggan lain |
| Pesan galat | nama tabel, kueri, jalur berkas |

Uji permintaan hapus data pribadi di `client-master/data-subject-requests`: transaksi keuangan harus tetap utuh.
