# JL-12 Komisi mengikuti penjualan nyata

**Peran:** supervisor, penggajian · **Sumbu:** integrasi · **Teknik:** tabel keputusan

## Kenapa ini ada
Komisi mendorong sales. Bila dihitung dari penjualan yang batal atau diretur, perusahaan membayar yang tidak diterima.

## Sebelum mulai
`hrm/commission-rules`: 1% dari penjualan.

| Kejadian | Pertanyaan yang dijawab |
| --- | --- |
| Faktur 4.000.000 disetujui, belum dibayar | Komisi sudah timbul? Menurut aturan yang mana? |
| Faktur lunas | Komisi 40.000? |
| Retur 200.000 | Komisi turun menjadi 38.000? |
| Faktur dibatalkan | Komisi hilang? |
| Komisi sudah dibayar lalu retur | Dipotong periode berikutnya? |

## Lulus kalau
Total `reports/commission-payouts` bisa kamu hitung ulang dari faktur bersih, dan masuk slip gaji.
