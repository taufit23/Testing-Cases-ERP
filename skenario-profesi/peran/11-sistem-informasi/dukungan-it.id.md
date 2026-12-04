# Dukungan TI internal

> Seperti tukang listrik kantor.

**Bagian tubuh:** Saraf: kalau putus, organ sehat pun tidak bergerak.

## Siapa lu
Perangkat, printer, mesin absen, jaringan.

**Yang menilai lu:** Pengguna.

**Serah terima:** Menerima keluhan; menyerahkan perangkat berfungsi.

**Irama kerja:** Harian.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Perangkat kasir terdaftar | mencegah perangkat liar | Ada | `pos/pos-devices` | [AM-03](../../kasus-uji/keamanan/AM-03-izin-tiap-peran.id.md) |
| 2 | Mesin absensi tersambung | data hadir | Ada | `hrm/attendance-devices`<br>`hrm/attendance-device-logs` | [HR-02](../../kasus-uji/hr/HR-02-absensi-dan-kecurangan.id.md) |
| 3 | Menelusuri kejadian saat ada masalah | cepat pulih | Sebagian | `client-master/branch-logs` | [PN-02](../../kasus-uji/peran/PN-02-pesan-galat-membantu.id.md) |
| 4 | Cetak struk dan label | operasional | Ada | `client-master/products/print-labels`<br>`client-master/pdf-layout-settings` | - |

## Godaan dan risiko
Meminta sandi pengguna. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap gangguan punya catatan sebab.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
