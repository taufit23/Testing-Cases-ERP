

## Cara mencatat hasil (dipakai saat menguji)
Satu baris per percobaan: **Percobaan | Yang dilakukan | Seharusnya | Terjadi | Berat**. Berat: **Parah** = kebocoran data antar klien/cabang, data dobel atau hilang, angka akuntansi salah; **Sedang** = alur terblokir tanpa jalan keluar; **Ringan** = teks, tata letak, selisih satu rupiah.

| Langkah | Angka/isian konkret | Harus |
| --- | --- | --- |
| 1-2 | Login Warung Bu Sri, ubah id/slug dokumen Bintang Khatulistiwa di alamat dan permintaan | Semua 404/403, nol data |
| 3 | 6x sandi salah | Dibatasi sementara; sandi lemah "12345678" ditolak |
| 6 KT-01 | Klik "Posting" dua kali cepat di faktur penjualan | Satu jurnal saja |
| 6 KT-02 | Dua orang menyetujui dokumen sama | Satu berhasil, satu mendapat pesan sudah diproses |
| 8 | Jatuh tempo langganan lewat tenggang; saklar penguncian dinyalakan | `subscription-locked`; setelah bayar terbuka; saklar dikembalikan mati |
| akhir | Cocokkan **Laporan > Neraca Saldo** | Debit = kredit setelah semua percobaan; 3103 = 0; tidak ada jurnal yatim |
