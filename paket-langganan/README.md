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

## Temuan dari pembacaan kode (perlu dibuktikan saat uji)

1. **SDM penuh bisa terkunci.** `price_list.php` tidak mencantumkan `hrm_full`, sedangkan `pricing:apply-price-list` menimpa daftar fitur paket. `PlanHrmFullBackfillSeeder` menambahkannya, jadi bila daftar harga diterapkan sesudah seeder itu, penggajian dan cuti di Enterprise/Ultimate tampil terkunci di bagian C.
2. **Paket `paket-edisi-acara` tanpa fitur acara.** Daftar fiturnya kosong (semua fitur biasa), padahal fitur acara bersifat hanya-eksplisit. Bila tidak diisi manual, modul Acara terkunci walau modulnya ada di paket.

Data di server belum dicek (server sedang tidak bisa diakses), jadi keduanya baru dugaan dari kode.
