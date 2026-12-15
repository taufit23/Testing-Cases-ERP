# Kasus uji per paket langganan

Dibuat otomatis oleh `scripts/generate-paket-langganan.php`; jangan disunting tangan kecuali kolom Hasil (salin dulu sebelum membuat ulang).

Urutan uji: A (modul ada), B (modul terkunci), C (fitur), D (batas).

## Matriks modul

| Modul | [Starter](01-tier-starter.id.md) | [Akuntansi](02-accounting-finance.id.md) | [Business](03-tier-business.id.md) | [Enterprise](04-tier-enterprise.id.md) | [Ultimate](05-tier-ultimate.id.md) | [Event & Wedding Organizer](06-edisi-acara.id.md) | [Wedding Organizer](07-wedding-organizer.id.md) | [Event Organizer](08-event-organizer.id.md) | [Proyek & Tugas](09-edisi-proyek-tugas.id.md) |
| --- | :-: | :-: | :-: | :-: | :-: | :-: | :-: | :-: | :-: |
| POS | ya | - | ya | ya | ya | - | - | - | - |
| Persediaan | - | - | ya | ya | ya | - | - | - | - |
| Pembelian | - | - | ya | ya | ya | ya | ya | ya | - |
| Penjualan | - | - | ya | ya | ya | ya | ya | ya | - |
| Akuntansi | - | ya | - | ya | ya | ya | ya | ya | - |
| Keuangan | - | ya | - | ya | ya | ya | ya | ya | - |
| Aset Tetap | - | ya | - | ya | ya | - | - | - | - |
| SDM | - | - | - | ya | ya | ya | ya | ya | ya |
| Restoran | - | - | - | - | ya | - | - | - | - |
| Sewa | - | - | - | - | ya | - | - | - | - |
| Kanvasing | - | - | - | - | ya | - | - | - | - |
| Manufaktur | - | - | - | - | ya | - | - | - | - |
| Pertambangan | - | - | - | - | ya | - | - | - | - |
| Proyek & Tugas | - | - | - | - | ya | ya | ya | ya | ya |
| Kerjasama | - | - | - | - | ya | - | - | - | - |
| General Affairs | - | - | - | - | ya | - | - | - | - |
| Outreach | - | - | - | - | ya | ya | ya | ya | - |
| Live Chat | - | - | - | - | ya | ya | ya | ya | ya |
| Acara | - | - | - | - | ya | ya | ya | ya | - |
| **Harga/bulan** | Rp150.000 | Rp219.000 | Rp399.000 | Rp799.000 | Rp1.999.000 | belum ada | belum ada | belum ada | belum ada |

## Hasil pemeriksaan 2026-12-14 (tes otomatis di database lokal, server produksi sedang mati)

### Sudah diperbaiki, berlaku setelah deploy

1. Klien berpaket Akuntansi tidak punya periode, sehingga penerimaan barang dan faktur pembelian ditolak di tengah alur. Sekarang tahun buku dan periode dibuat saat klien disetujui.
2. Klien tanpa Akuntansi ditagih bagan akun, periode, dan pemetaan jurnal di Mulai Cepat. Sekarang disembunyikan.
3. `pricing:apply-price-list` mencabut SDM penuh dari Enterprise dan Ultimate. `hrm_full` sudah masuk daftar harga.
4. `paket-edisi-acara` tidak punya fitur acara. `SubscriptionPlanSeeder` sekarang mengisinya.

Klien yang sudah ada tidak diubah: yang belum punya periode harus membuatnya lewat Periode Akuntansi.

5. Ultimate kini mendapat fitur acara (diputuskan owner 2026-12-15). Jalankan `SubscriptionPlanSeeder`; buat acara di Ultimate belum diuji ulang.
6. Data awal baru dihitung selesai di Mulai Cepat setelah klien menyimpannya sendiri (diputuskan owner). Metode bayar dan kasir yang dipilih di wizard POS sudah dihitung.

### Belum ditangani

1. Edisi Proyek & Tugas masih ditagih gudang dan metode pembayaran di Mulai Cepat.
2. Menyimpan form master tanpa mengubah apa pun belum dihitung sebagai sudah diperiksa.
