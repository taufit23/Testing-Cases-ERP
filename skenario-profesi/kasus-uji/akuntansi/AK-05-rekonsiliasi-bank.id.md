# AK-05 Rekonsiliasi bank dengan kejanggalan

**Peran:** keuangan · **Sumbu:** akurasi · **Teknik:** tabel keputusan

## Mutasi uji
Setoran 2.000.000; tarik 500.000; biaya admin 15.000; bunga 5.000; satu transfer masuk tak dikenal 100.000.

| Kejadian | Tindakan yang diharapkan |
| --- | --- |
| Ada di bank dan buku | cocokkan |
| Admin dan bunga | aturan bank membuat jurnal |
| Satu setoran untuk tiga faktur | satu-ke-banyak |
| Dana tak dikenal | dicatat sebagai titipan, bukan pendapatan |
| Cek di buku belum cair | tetap sebagai pos terbuka |
| Mutasi diunggah dua kali | baris lama dilewati |
| Total tidak sama | ditolak |

## Lulus kalau
Saldo bank = saldo buku + pos terbuka yang bisa kamu sebut satu per satu.
