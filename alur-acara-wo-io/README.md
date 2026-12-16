# Alur Modul Acara: WO dan IO (yang sudah diimplementasikan)

Gambaran menyeluruh alur jasa acara untuk **WO** (Wedding Organizer) dan **IO** (penyelenggara outbound, seminar, dan kegiatan lain). Keduanya memakai **satu modul yang sama**; yang berbeda hanya istilah, jenis acara, dan siapa yang membayar.

Isi dokumen ini hanya yang sudah ada di kode (dicocokkan 2026-12-16 dengan manual book, rute API, dan status rencana). Sudah dikode **belum berarti sudah diuji di peramban**: halaman acara belum diuji manual di browser.

Daftar isi: [1. Gambar besar](#1-gambar-besar) · [2. Persiapan awal](#2-persiapan-awal) · [3. Peran](#3-peran) · [4. Calon klien](#4-calon-klien-sampai-menjadi-acara) · [5. Status acara](#5-status-acara) · [6. Persiapan acara](#6-persiapan-acara) · [7. Undangan dan RSVP](#7-tamu-undangan-dan-rsvp) · [8. Pesanan peserta](#8-pesanan-peserta-dan-penguncian) · [9. Hari-H](#9-hari-h) · [10. Keuangan](#10-keuangan) · [11. Portal klien](#11-portal-klien) · [12. Data pribadi](#12-data-pribadi-peserta) · [13. Beda WO dan IO](#13-beda-wo-dan-io) · [14. Saklar](#14-saklar-yang-mengubah-alur)

## 1. Gambar besar

```mermaid
flowchart LR
    A["Persiapan data master"] --> B["Calon klien<br/>(Pertanyaan Masuk / Etalase)"]
    B --> C["Acara + Proyek"]
    C --> D["Penawaran, DP, termin"]
    C --> E["Vendor, kru, tugas, rundown"]
    C --> F["Tamu, undangan, RSVP"]
    F --> G["Pesanan peserta"]
    G --> H["Kunci acara<br/>(hitung kebutuhan)"]
    E --> H
    H --> I["Hari-H<br/>check-in, rundown, insiden"]
    I --> J["Selesai<br/>pendapatan, laba"]
    D --> J
```

Setiap acara terhubung ke **satu proyek** yang menampung tugas, biaya, tagihan termin, dan laba.

## 2. Persiapan awal

```mermaid
flowchart TD
    P["Paket langganan memuat fitur acara<br/>+ peran punya izin Acara"] --> S["Pengaturan Acara: saklar utama, tamu,<br/>katalog pilihan, surat pernyataan"]
    S --> T["Pilih istilah: umum, pernikahan,<br/>luar ruang, seminar"]
    T --> J["Jenis acara<br/>(model pembayar bawaan)"]
    J --> K["Paket acara: harga, termin (total 100%),<br/>rincian layanan, rundown bawaan"]
    K --> L{"Terbitkan paket?"}
    L -->|"Ya"| M["Versi terbit, bisa tampil di etalase publik"]
    L -->|"Belum"| N["Draf"]
    K --> O["Master lain: kontak (klien, vendor),<br/>karyawan (kru), produk, pajak, pembayaran"]
```

Halaman **Daftar Periksa Master** menunjukkan master yang masih kosong sebelum acara pertama.

## 3. Peran

| Peran bawaan uji | Tahap utama menurut jabatan |
| --- | --- |
| WO - Wedding Planner | Calon klien, acara, paket, tamu |
| WO - Koordinator Lapangan WO | Rundown, vendor, hari-H |
| WO - Admin Keuangan Acara | DP, termin, laba |
| WO - Admin Vendor Acara | Pemesanan dan uang muka vendor |
| WO - Crew Hari-H | Rute, checkpoint, tugas lapangan |
| IO - Manajer Event Outbound | Calon klien, acara, kru |
| IO - Pemandu Lapangan | Rute, checkpoint, hari-H |
| IO - Petugas Registrasi Peserta | Peserta, check-in, permintaan perubahan |

Hak persis tiap peran dilihat di halaman Role. **Tanpa akun ERP:** klien (portal), tamu atau peserta (tautan pribadi), vendor dan kru (tautan hari-H).

## 4. Calon klien sampai menjadi acara

```mermaid
flowchart TD
    E["Etalase publik paket<br/>pilih paket, jumlah tamu, add-on, lihat perkiraan"] --> F["Formulir pertanyaan publik"]
    M["Staf mencatat sendiri"] --> Q
    F --> Q["Pertanyaan Masuk: Baru"]
    Q --> D["Dihubungi"] --> K["Konsultasi"] --> P["Penawaran"]
    P -->|"Jadikan acara"| W["Menang: acara tersimpan dan tertaut"]
    Q -->|"alasan wajib"| X["Kalah"]
    D --> X
    K --> X
    P --> X
```

- Status **Menang** hanya lewat **Jadikan acara**. Sesudah itu pertanyaan tidak bisa diubah atau dihapus.
- Acara juga bisa dibuat langsung tanpa Pertanyaan Masuk.
- Saat dibuat dari paket, isi paket **disalin** ke acara, termin dihitung mundur dari tanggal acara, dan tugas dari templat proyek dibuat mundur (H-90, H-7).
- Tombol **Buat penawaran** membuat satu Penawaran (modul Penjualan) per acara. Persetujuan dan konversinya mengikuti alur Penjualan biasa.

## 5. Status acara

```mermaid
stateDiagram-v2
    [*] --> Perencanaan
    Perencanaan --> Dikonfirmasi
    Dikonfirmasi --> Perencanaan
    Perencanaan --> Dikunci
    Dikonfirmasi --> Dikunci
    Dikonfirmasi --> Berlangsung
    Dikunci --> Berlangsung
    Berlangsung --> Selesai
    Perencanaan --> Dibatalkan
    Dikonfirmasi --> Dibatalkan
    Dikunci --> Dibatalkan
    Berlangsung --> Dibatalkan
    Dibatalkan --> Perencanaan
    Selesai --> [*]
```

## 6. Persiapan acara

```mermaid
flowchart TD
    A["Acara"] --> V["Tab Vendor: pesan vendor, biaya rencana"]
    V --> V1{"Vendor sama di tanggal sama?"}
    V1 -->|"Ya"| V2["Peringatan bentrok"]
    V --> V3["Bayar uang muka vendor"]
    V --> V4["Mundur: alasan, cabut tautan,<br/>rundown terdampak, saran pengganti"]
    A --> C["Tab Kru: tugaskan karyawan"]
    C --> C1["Periksa cuti, beban kerja, acara lain"]
    A --> R["Rundown: hari, jam, durasi, tempat,<br/>penanggung jawab, peringatan bentrok"]
    A --> T["Tugas di proyek"]
    A --> U["Pesanan ke vendor, sewa alat<br/>(modul Pembelian dan Rental)"]
    A --> W["Pesanan katering dari rencana makan"]
    A --> X["Rute dan checkpoint"]
    A --> Y["Sesi, kelompok atau meja"]
```

## 7. Tamu, undangan, dan RSVP

```mermaid
flowchart TD
    A["Tambah tamu: satu per satu, tempel banyak,<br/>impor Excel, atau dari portal klien"] --> B["Profil peserta<br/>(telepon atau surel sama = satu profil)"]
    B --> C["Pilih tema undangan, isi konten,<br/>pertanyaan RSVP, kuota"]
    C --> D["Terbitkan tautan pribadi + QR (PIN opsional)"]
    D --> E["Kirim: WhatsApp manual, salin,<br/>atau otomatis lewat penyedia pesan"]
    E --> F["Tamu membuka halaman undangan tanpa login"]
    F --> G{"Jawaban RSVP"}
    G -->|"Hadir"| H{"Kuota penuh?"}
    H -->|"Tidak"| I["Pendamping, diet, QR tiket"]
    H -->|"Ya, daftar tunggu menyala"| J["Masuk antrean, naik otomatis"]
    H -->|"Ya, daftar tunggu mati"| K["Ditolak dengan pesan"]
    G -->|"Mungkin / Tidak"| L["Tercatat"]
    F --> M["Ucapan (dengan moderasi), musik,<br/>peta, cetak, simpan ke kalender"]
    I --> N["Papan meja dan aturan duduk"]
```

Staf juga bisa mengisi **RSVP atas nama tamu** dan **mencabut tautan**.

## 8. Pesanan peserta dan penguncian

```mermaid
flowchart TD
    A["Tab Pilihan: nama, harga, kuota,<br/>siapa yang membayar"] --> B["Tamu memesan (satu pesanan aktif)"]
    B --> C{"Kuota, stok, ketersediaan sewa cukup?"}
    C -->|"Tidak"| D["Ditolak"]
    C -->|"Ya"| E["Pesanan"]
    E --> F["Bayar lewat mesin pembayaran<br/>atau ditandai lunas tunai oleh staf"]
    E --> G["Dibatalkan"]
    F --> H["Kunci acara"]
    H --> I["Hitung kebutuhan: makan, merchandise,<br/>sewa, vendor (tidak membuat pesanan beli)"]
    H --> J{"Tamu mau mengubah setelah kunci"}
    J -->|"Mode block (bawaan)"| K["Ditolak"]
    J -->|"Mode request"| L["Permintaan perubahan"]
    L -->|"Disetujui staf atau klien"| M["Perubahan dijalankan"]
    L -->|"Ditolak, dengan catatan"| N["Tidak berubah"]
```

## 9. Hari-H

```mermaid
sequenceDiagram
    participant S as Staf pintu
    participant T as Tamu
    participant V as Vendor dan kru
    participant E as Sistem
    participant M as Manajer
    T->>S: Menunjukkan QR
    S->>E: Pindai atau ketik kode (antrean luring bila putus)
    E-->>S: Hadir tercatat, tidak dobel
    V->>E: Buka tautan hari-H, lihat jadwal sendiri
    V->>E: Tepat waktu, terlambat, selesai, atau lapor insiden
    E-->>M: Notifikasi keterlambatan
    E-->>V: Pengingat rundown (bila menyala)
    E-->>M: Eskalasi bila belum diterima
```

Tim juga menandai butir rundown selesai, menandai **tiba** di tiap checkpoint, mencetak **Event Order** (ringkasan hari-H tanpa nomor telepon tamu), dan mencatat buku hadiah atau angpao (catatan saja).

## 10. Keuangan

```mermaid
flowchart TD
    A["Penawaran dari paket"] --> B["DP klien: Uang Muka Pihak"]
    B --> B1["Jurnal uang muka (bila menyala):<br/>Dr aset uang muka, Cr liabilitas uang muka"]
    A --> C["Termin = milestone proyek"]
    C --> D["Faktur penjualan"]
    D --> E["Bayar: portal / halaman bayar publik"]
    B --> F["Alokasi DP ke faktur"]
    D --> F
    G["Vendor: uang muka, faktur pembelian,<br/>biaya ke proyek (bila menyala)"] --> H["Tab Keuangan: termin, DP, biaya, laba,<br/>peringatan laba tipis"]
    E --> H
    F --> H
    H --> I["Acara Selesai"]
    I --> J["Akui pendapatan (otomatis atau tombol)"]
```

Acara yang pendapatannya sudah diakui tidak bisa dihapus. Termin lewat jatuh tempo muncul di **Hari Ini**, dan pengingat termin bisa dinyalakan.

## 11. Portal klien

```mermaid
flowchart LR
    T["Tautan portal proyek<br/>(izin per tautan)"] --> A["Lihat ringkasan acara dan progres"]
    T --> B["Kelola daftar tamu"]
    T --> C["Lihat faktur, tombol Bayar"]
    T --> D["Setujui permintaan perubahan"]
    T --> E["Lihat jadwal Gantt (bila dibagikan)"]
```

Klien tidak melihat biaya internal.

## 12. Data pribadi peserta

```mermaid
flowchart LR
    A["Permintaan orangnya (alasan wajib)"] --> C{"Masih ada acara mendatang?"}
    C -->|"Ya"| D["Ditolak"]
    C -->|"Tidak"| E["Anonimkan profil, cabut tautan"]
    B["Lewat masa simpan (mati bawaan)"] --> E
    E --> F["Pesanan, pembayaran, laporan tetap utuh"]
```

Anonimisasi tidak bisa dibalik.

## 13. Beda WO dan IO

| Hal | WO | IO (outbound, seminar, trip) |
| --- | --- | --- |
| Istilah | Pasangan, Tamu, Paket pernikahan | Peserta, Pemandu atau Penyelenggara, Klien |
| Model pembayar | Umumnya satu pembayar (klien) | Masing-masing peserta, atau campuran |
| Yang paling dipakai | Undangan, tema, RSVP, meja, angpao, vendor | Pendaftaran, pesanan peserta, waiver, rute, checkpoint |
| Perubahan setelah kunci | Bisa lewat permintaan dan persetujuan | Sama |

Istilah diganti per cabang; fiturnya sama untuk keduanya.

## 14. Saklar yang mengubah alur

Semua di **Acara > Pengaturan Acara**.

| Saklar | Bawaan |
| --- | --- |
| Kirim undangan otomatis, jurnal DP, jurnal DP vendor, akui pendapatan, pengingat termin | Mati |
| Penawaran otomatis dari paket, biaya vendor ke proyek | Mati |
| Formulir pertanyaan publik, etalase paket | Mati |
| Ucapan tamu, musik latar, peta tersemat, HTML sendiri, latar video | Mati |
| PIN tamu, buku hadiah, anonimisasi otomatis, pengingat rundown | Mati |
| Periksa bentrok kru, mode hari-H, tombol cetak, moderasi ucapan | Menyala |

## Belum ada

Tiket Apple/Google Wallet, pengiriman undangan lewat surel, galeri foto tamu, pelacak lokasi waktu nyata, OTP WhatsApp, tanda tangan tersertifikasi, serta menu dan bantuan yang berubah penuh menurut konteks halaman.

## Rujukan

Manual book: `erpApiServices/docs/manualBook/acara-dan-kegiatan/` (3 bab). Rencana: `erpApiServices/docs/plan/jasa-acara-wo/`.
