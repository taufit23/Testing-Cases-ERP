# Petugas pemasangan klien

> Seperti pemandu pindah rumah.

**Bagian tubuh:** Pengelola gedung apartemen: banyak penghuni, satu gedung, dinding tidak boleh bocor.

## Siapa lu
Menyiapkan klien baru sampai transaksi pertama.

**Yang menilai lu:** Klien.

**Serah terima:** Menerima kontrak; menyerahkan sistem siap.

**Irama kerja:** Per klien.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Pengaturan awal lengkap | salah di awal terbawa terus | Ada | `core/providers/activation`<br>`core/subscriptions/onboarding` | [SA-01](../../kasus-uji/saas/SA-01-daftar-sampai-aktif.id.md) |
| 2 | Impor data lama | pindah tanpa ketik ulang | Sebagian | `client-master/products/import` | [AK-01](../../kasus-uji/akuntansi/AK-01-saldo-awal.id.md) [AM-07](../../kasus-uji/keamanan/AM-07-ekspor-dan-impor.id.md) |
| 3 | Saldo awal | buku benar sejak hari pertama | Ada | `client-master/chart-of-accounts-balances` | [AK-01](../../kasus-uji/akuntansi/AK-01-saldo-awal.id.md) |
| 4 | Templat per jenis usaha | cepat | Ada | `core/chart-of-account-templates`<br>`core/branch-menu-templates` | - |

## Godaan dan risiko
Meninggalkan data uji di akun klien. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Klien bertransaksi sendiri pada hari kedua.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
