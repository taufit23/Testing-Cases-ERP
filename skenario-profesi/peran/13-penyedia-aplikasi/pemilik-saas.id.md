# Pemilik aplikasi

> Seperti pemilik apartemen: unit terisi, iuran masuk, pintu terpisah.

**Bagian tubuh:** Pengelola gedung apartemen: banyak penghuni, satu gedung, dinding tidak boleh bocor.

## Siapa lu
Menjual dan mengelola aplikasi.

**Yang menilai lu:** Klien dan diri sendiri.

**Serah terima:** Menerima pendaftaran; menyerahkan layanan.

**Irama kerja:** Harian: galat. Bulanan: pendapatan dan yang berhenti.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Klien terpisah total | satu kebocoran mengakhiri usaha | Sebagian | `core/providers` | [AM-01](../../kasus-uji/keamanan/AM-01-isolasi-antar-klien.id.md) |
| 2 | Pendapatan langganan dan tunggakan | hidup usaha | Ada | `core/subscriptions`<br>`dashboard/subscriptions` | [SA-03](../../kasus-uji/saas/SA-03-tagihan-dan-terkunci.id.md) |
| 3 | Klien yang akan pergi terdeteksi | cegah berhenti | Sebagian | `core/activation-insights`<br>`core/trial-monitor` | [SA-01](../../kasus-uji/saas/SA-01-daftar-sampai-aktif.id.md) |
| 4 | Pembukuan pendapatan langganan otomatis | pembukuan sendiri | Belum | - | [SA-03](../../kasus-uji/saas/SA-03-tagihan-dan-terkunci.id.md) |

## Godaan dan risiko
Membuka data klien tanpa izin. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap pagi lu tahu klien mana bermasalah.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
