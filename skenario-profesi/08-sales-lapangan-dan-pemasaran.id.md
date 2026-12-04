# 08. Sales lapangan, supervisor lapangan, dan pemasaran

**Sales mengejar:** kunjungan, pesanan, pelanggan baru, tagihan. **Supervisor mengejar:** tahu tim benar-benar di lapangan. **Pemasaran mengejar:** calon pelanggan baru.

**Bekal:** berkas 02, 03, 07. Sales harus terhubung ke data karyawan. Uji dari ponsel.

## T1. Wilayah dan aturan (supervisor)

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `canvassing/territories`, `canvassing/routes` | Wilayah Timur, rute Senin | Rute memuat urutan toko |
| `canvassing/segments`, `canvassing/segment-assignments` | Segmen warung dan grosir | Pelanggan masuk segmen |
| `canvassing/work-policies`, `canvassing/visit-outcomes`, `canvassing/stop-purposes`, `canvassing/store-audit-templates` | Siapa boleh mengunjungi siapa; hasil kunjungan; daftar periksa | Dipakai saat check-in dan check-out |
| `canvassing/claim-components` | Komponen klaim: bensin, parkir, makan | Bisa dipilih saat klaim |
| `canvassing/field-tracking-configs`, `canvassing/claim-configs`, `canvassing/claim-policies` | Cara lacak dan batas klaim | Menentukan penolakan |
| `canvassing/sales-targets` | Target bulanan | Bisa dibandingkan |

## T2. Sehari di lapangan (sales)

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `canvassing/vehicle-inspections` | Periksa kendaraan | Wajib sebelum muat bila diatur |
| `canvassing/sales-stock-custodies`, `canvassing/sales-stock-custodies/balance` | Bawa 50 pcs | Stok gudang turun, stok di sales naik |
| `canvassing/field`, `canvassing/visits` | Check-in, foto, order, check-out | Lokasi dan waktu tercatat |
| `canvassing/photo-reports`, `canvassing/store-audits` | Foto toko, isi audit | Foto bercap waktu dan lokasi |
| `canvassing/collections` | Terima uang tagihan | Tidak boleh melebihi sisa faktur |
| `canvassing/competitors`, `canvassing/competitor-prices` | Catat harga pesaing | Masuk tren harga |
| `canvassing/leads`, `canvassing/ownerships` | Catat calon baru; minta pindah kepemilikan | Pemilik berubah hanya lewat permintaan |
| `canvassing/stock-settlements` | Hitung sisa, serahkan uang | Disetujui orang lain |
| `canvassing/claims` | Klaim bensin | Masuk persetujuan |

## T3. Memeriksa tim

| Buka | Pertanyaan |
| --- | --- |
| `canvassing/live-tracking`, `canvassing/work-sessions` | Di mana mereka, berapa lama? |
| `reports/field-daily-activity`, `reports/visit-effectiveness`, `reports/geofence-compliance`, `dashboard/canvassing` | Kunjungan nyata atau dari rumah? |
| `reports/field-distance-per-sales`, `reports/field-claim-vs-distance`, `reports/field-unrelated-stops`, `reports/field-exceptions`, `reports/claim-cost-per-lead` | Klaim masuk akal? |
| `canvassing/sales-targets/achievement`, `reports/field-collections`, `reports/competitor-price-trend` | Target, tagihan, harga pasar |

## T4. Mencari calon lewat email (pemasaran)

- **Apa:** prospek disimpan terpisah dari pelanggan sampai berhasil.
- **Kenapa:** daftar dingin tidak boleh mengotori data pelanggan.
- **Akibat:** yang berhenti berlangganan tidak boleh dikirimi lagi.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `outreach/configs`, `outreach/senders`, `outreach/industries` | Batas kirim, pengirim terverifikasi | Tanpa pengirim, kampanye tidak jalan |
| `outreach/prospects`, `outreach/prospects/import`, `outreach/prospects/area-search` | Impor; cari per daerah (aktifkan dulu) | Ganda dikenali |
| `outreach/templates`, `outreach/campaigns` | Kirim ke 2 email milikmu | Status kirim tercatat |
| `outreach/suppressions`, `reports/outreach-campaign-performance` | Klik berhenti berlangganan, kirim ulang | Alamat itu dilewati |

**Hati-hati:** kirim hanya ke alamatmu sendiri.

## Coba salah

1. Check-in jauh dari toko. **Harus** ditolak atau wajib alasan.
2. Setujui klaim sendiri. **Harus** ditolak.
3. Ambil pesanan dari calon yang belum jadi pelanggan. **Harus** ditolak.
4. Ubah kampanye yang sedang jalan. **Harus** ditolak.

## Lulus kalau

Uang tagihan, barang bawaan, dan barang kembali cocok saat penyelesaian harian, dan satu calon berubah menjadi pelanggan yang memesan.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Kampanye lewat WhatsApp massal.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [PM-01 Kampanye sampai pembayaran](kasus-uji/pemasaran/PM-01-dari-prospek-ke-uang.id.md)
- [PM-02 Menghormati yang tidak mau dikirimi](kasus-uji/pemasaran/PM-02-persetujuan-dan-berhenti.id.md)
- [PM-03 Dua sales mengaku pemilik](kasus-uji/pemasaran/PM-03-kepemilikan-pelanggan.id.md)
- [PN-03 Ponsel dan tablet](kasus-uji/peran/PN-03-layar-kecil.id.md)
