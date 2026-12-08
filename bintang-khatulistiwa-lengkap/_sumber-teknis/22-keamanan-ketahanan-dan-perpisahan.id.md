# Bab 22. Hari terburuk

## Cerita
Warung Bu Sri ternyata iseng, seorang karyawan keluar dengan marah, internet putus saat menyimpan, dan Grup Bintang Khatulistiwa telat membayar.

## Target
- [ ] Tidak ada kebocoran antar klien.
- [ ] Tidak ada data dobel atau hilang.
- [ ] Ada jalan kembali.

## Langkah
### 1. Warung Bu Sri mengintip
[AM-01](../skenario-profesi/kasus-uji/keamanan/AM-01-isolasi-antar-klien.id.md) lengkap: alamat dokumen, id di permintaan, ekspor, pencarian, asisten. **Satu kebocoran = hentikan dan laporkan.**
### 2. Cabang mengintip cabang
[AM-02](../skenario-profesi/kasus-uji/keamanan/AM-02-isolasi-antar-cabang.id.md) [AM-03](../skenario-profesi/kasus-uji/keamanan/AM-03-izin-tiap-peran.id.md)
### 3. Pintu masuk
`auth/login`: salah berulang, verifikasi dua langkah, sandi lemah, ganti sandi lalu cek perangkat lain. [AM-04](../skenario-profesi/kasus-uji/keamanan/AM-04-login-dan-sesi.id.md) [AM-05](../skenario-profesi/kasus-uji/keamanan/AM-05-ganti-sandi-sesi-lain.id.md)
- **Catat:** di halaman masuk tidak ditemukan tautan "lupa sandi". Tulis bagaimana karyawan yang lupa sandi dipulihkan.
### 4. Berkas dan data keluar
[AM-06](../skenario-profesi/kasus-uji/keamanan/AM-06-unggah-berkas.id.md) [AM-07](../skenario-profesi/kasus-uji/keamanan/AM-07-ekspor-dan-impor.id.md) [AM-10](../skenario-profesi/kasus-uji/keamanan/AM-10-data-pribadi.id.md); permintaan hapus data pribadi di `client-master/data-subject-requests`.
### 5. Curang lewat alur sah
[AM-08](../skenario-profesi/kasus-uji/keamanan/AM-08-penyalahgunaan-alur.id.md) [AM-09](../skenario-profesi/kasus-uji/keamanan/AM-09-jejak-audit.id.md)
### 6. Hal yang tidak ideal
[KT-01](../skenario-profesi/kasus-uji/ketahanan/KT-01-dobel-klik.id.md) dobel klik, [KT-02](../skenario-profesi/kasus-uji/ketahanan/KT-02-dua-orang-satu-dokumen.id.md) dua orang satu dokumen, [KT-03](../skenario-profesi/kasus-uji/ketahanan/KT-03-putus-di-tengah.id.md) putus, [KT-08](../skenario-profesi/kasus-uji/ketahanan/KT-08-hapus-master-terpakai.id.md) hapus master, [KT-09](../skenario-profesi/kasus-uji/ketahanan/KT-09-tanggal-dan-zona-waktu.id.md) tengah malam.
### 7. Sistem di belakang layar
[KT-05](../skenario-profesi/kasus-uji/ketahanan/KT-05-pekerjaan-latar.id.md) jadwal, [KT-06](../skenario-profesi/kasus-uji/ketahanan/KT-06-pihak-ketiga-mati.id.md) pihak ketiga mati, [KT-07](../skenario-profesi/kasus-uji/ketahanan/KT-07-pulihkan-dari-cadangan.id.md) pulihkan cadangan.
### 8. Telat bayar
`core/subscriptions`: jatuh tempo, tenggang, terkunci (`subscription-locked`), bayar, terbuka lagi.
- **Harus:** pekerjaan terjadwal tidak memproses klien yang ditangguhkan (**BARU**). Saklar penguncian bawaannya mati. [SA-03](../skenario-profesi/kasus-uji/saas/SA-03-tagihan-dan-terkunci.id.md)
### 9. Berhenti berlangganan
[SA-04](../skenario-profesi/kasus-uji/saas/SA-04-klien-berhenti.id.md)

## Bukti selesai
Daftar temuan lengkap dengan beratnya, dan tidak ada temuan Parah yang belum punya penanggung jawab.

## Keputusan akhir

| Pertanyaan | Jawab |
| --- | --- |
| Berapa temuan Parah, Sedang, Ringan? | |
| Bab mana yang paling sering mentok? | |
| Boleh dipakai klien sungguhan? | |
| Tiga hal yang harus dibereskan dulu? | |

Bandingkan dengan [prinsip ERP ideal](../PRINSIP-ERP-IDEAL.id.md).
