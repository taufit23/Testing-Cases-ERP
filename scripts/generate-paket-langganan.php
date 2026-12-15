<?php
// Membuat ulang paket-langganan/ dari kode: php scripts/generate-paket-langganan.php
$be = __DIR__ . '/../../erpApiServices';
require "$be/vendor/autoload.php";
$out = __DIR__ . '/../paket-langganan';
$mods = (new ReflectionClass(Database\Seeders\ModulePackageSeeder::class))->getConstant('PACKAGES');
$price = require "$be/config/price_list.php";
$feat = array_filter(require "$be/config/plan_features.php", fn ($f) => isset($f['label']));
$open = array_keys(array_filter($feat, fn ($f) => empty($f['explicit_only'])));
$ev = ['event_management', 'event_participants', 'event_guest_app', 'event_messaging'];
$evAll = ['event_management', 'event_participants', 'event_guest_orders', 'event_guest_app', 'event_waivers', 'event_messaging'];

// modul => [nama, berkas kasus uji di sehat-sentosa-farma, langkah inti]
$M = [
 'pos' => ['POS', ['09-pos'], 'Buka shift, jual tunai dan QRIS, cetak struk, tutup shift'],
 'inventory' => ['Persediaan', ['06-persediaan'], 'Buat produk dan stok awal, transfer, penyesuaian, opname'],
 'purchasing' => ['Pembelian', ['05-pembelian'], 'PO, penerimaan barang, faktur, pembayaran'],
 'sales' => ['Penjualan', ['07-penjualan'], 'Penawaran, pesanan, pengiriman, faktur, pelunasan'],
 'accounting' => ['Akuntansi', ['14-akuntansi-dan-aset-tetap'], 'Jurnal manual, buku besar, neraca saldo, tutup periode'],
 'finance' => ['Keuangan', ['15-keuangan'], 'Kas masuk/keluar, rekonsiliasi bank'],
 'fixed-assets' => ['Aset Tetap', ['14-akuntansi-dan-aset-tetap'], 'Daftar aset dan jalankan penyusutan'],
 'hrm' => ['SDM', ['16-sdm'], 'Tambah karyawan, absensi, cuti, penggajian (bila fitur SDM penuh)'],
 'restaurant' => ['Restoran', ['10-restoran'], 'Pesanan meja sampai dapur dan pembayaran'],
 'rental' => ['Sewa', ['13-sewa'], 'Kontrak sewa, serah terima, pengembalian'],
 'canvassing' => ['Kanvasing', ['08-kanvasing'], 'Rencana kunjungan dan pesanan lapangan'],
 'manufacturing' => ['Manufaktur', ['11-manufaktur'], 'BOM, perintah produksi, hasil produksi'],
 'mining' => ['Pertambangan', ['12-pertambangan'], 'Catat produksi tambang sampai stok'],
 'projects' => ['Proyek & Tugas', ['17-proyek-dan-tugas'], 'Buat proyek, tugas, ubah status sampai selesai'],
 'partnerships' => ['Kerjasama', ['24-kerjasama'], 'Buat kerjasama dan bagi hasil'],
 'ga' => ['General Affairs', ['23-general-affairs'], 'Permintaan dan pengembalian barang umum'],
 'outreach' => ['Outreach', ['25-outreach'], 'Cari prospek dan catat tindak lanjut'],
 'chat' => ['Live Chat', [], 'Kirim pesan antar karyawan (perlu fitur live_chat dan saklar cabang menyala). Rujukan: manual book live-chat'],
 'events' => ['Acara', [], 'Buat acara, peserta, rundown (perlu fitur event_management). Belum ada berkas kasus uji khusus'],
];

// Perjalanan klien baru, berurutan menurut prasyarat: [modul yang diperlukan (null = semua paket), langkah, harapan, sudah diuji otomatis?]
$J = [
 [null, 'Daftar lewat halaman harga, pilih paket ini', 'Muncul halaman status pendaftaran', true],
 [null, 'Owner menyetujui di Onboarding Klien', 'Perusahaan, cabang, akun utama, dan data awal terbentuk', true],
 [null, 'Masuk dengan akun baru, buka Mulai Cepat', 'Tidak ada langkah wajib yang halamannya terkunci', false],
 ['accounting', 'Periksa Tahun Buku dan Periode Akuntansi', 'Sudah ada tahun berjalan; bulan ini terbuka, bulan lewat tertutup', true],
 ['pos', 'Wizard POS: jenis usaha, toko, produk contoh, metode bayar, kasir', 'Berstatus siap tanpa membuka halaman lain', true],
 ['pos', 'Buka shift, jual tunai, tutup shift', 'Ketiganya berhasil', true],
 [['sales', 'purchasing', 'inventory'], 'Buat produk dengan stok awal', 'Tersimpan; satuan dan gudang bawaan tersedia', true],
 ['purchasing', 'Buat pemasok, PO, lalu ajukan', 'Disetujui otomatis bila persetujuan mati', true],
 ['purchasing', 'Penerimaan barang lalu ajukan', 'Stok bertambah; tidak ditolak karena periode', true],
 ['purchasing', 'Faktur pembelian lalu pembayaran sampai lunas', 'Faktur disetujui, tagihan berstatus dibayar', true],
 ['sales', 'Buat pelanggan, pesanan, ajukan, tandai diterima pelanggan', 'Pesanan siap dikirim', true],
 ['sales', 'Pengiriman, faktur, lalu penerimaan pembayaran', 'Stok berkurang, faktur lunas', true],
 ['accounting', 'Jurnal manual seimbang bertanggal hari ini', 'Tersimpan', true],
 ['projects', 'Buat proyek dan tugas pertama', 'Keduanya tersimpan', true],
 ['hrm', 'Buat departemen, jabatan, karyawan', 'Ketiganya tersimpan', true],
 ['events', 'Buat acara pertama', 'Tersimpan (paket harus punya fitur acara)', true],
 ['restaurant', 'Area dan meja, pesanan meja, dapur, bayar', 'Tagihan lunas', false],
 ['rental', 'Aset sewa, kontrak, faktur, pengembalian', 'Alur selesai', false],
 ['manufacturing', 'BOM, perintah produksi, hasil', 'Stok barang jadi bertambah', false],
 ['mining', 'Lokasi dan pit, catat produksi', 'Stok bertambah', false],
 ['canvassing', 'Akun karyawan lapangan, rute, kunjungan', 'Kunjungan tercatat', false],
 ['finance', 'Rekening bank lalu rekonsiliasi', 'Selisih bisa ditutup', false],
 ['fixed-assets', 'Aset tetap pertama lalu penyusutan', 'Jurnal penyusutan terbentuk', false],
 ['ga', 'Kebijakan barang, permintaan, serah', 'Permintaan selesai', false],
 ['partnerships', 'Jenis kerjasama, proposal, perjanjian', 'Perjanjian aktif', false],
 ['outreach', 'Pengirim, templat, kampanye', 'Kampanye tersimpan', false],
 ['chat', 'Nyalakan saklar cabang, kirim pesan', 'Pesan sampai', false],
];

$pk = [];
foreach ($price['plans'] as $slug => $p) $pk[$p['package']] = ['name' => $p['name'], 'plan' => $slug, 'features' => $p['features'], 'src' => 'config/price_list.php', 'limits' => [$p['users'], $p['branches'], $p['employees']], 'price' => $p['price']];
$lim = fn ($d) => [$mods[$d][5]['users'] ?? null, $mods[$d][5]['branches'] ?? null, $mods[$d][5]['employees'] ?? null];
foreach ([
 'edisi-acara' => ['Event & Wedding Organizer', 'paket-edisi-acara', array_merge($open, $evAll), 'edisi-acara'],
 'wedding-organizer' => ['Wedding Organizer', 'paket-wedding-organizer', array_merge($open, $ev), 'edisi-acara'],
 'event-organizer' => ['Event Organizer', 'paket-event-organizer', array_merge($open, $evAll), 'edisi-acara'],
 'edisi-proyek-tugas' => ['Proyek & Tugas', 'paket-edisi-proyek-tugas', array_values(array_diff($open, ['hrm_full'])), 'edisi-proyek-tugas'],
] as $k => [$n, $plan, $f, $m]) $pk[$k] = ['name' => $n, 'plan' => $plan, 'features' => $f, 'src' => 'SubscriptionPlanSeeder', 'limits' => $lim($m), 'price' => null, 'mods' => $m];

$v = fn ($x) => $x ?? 'tidak dibatasi';
$no = 0; $index = [];
foreach ($pk as $key => $d) {
    $no++;
    $have = $mods[$d['mods'] ?? $key][4];
    $miss = array_diff(array_keys($M), $have);
    [$u, $b, $e] = $d['limits'];
    $code = 'P' . $no;
    $t = "# Kasus uji paket {$d['name']}\n\nPaket langganan `{$d['plan']}` (sumber fitur: {$d['src']}). Batas: {$v($u)} pengguna, {$v($b)} cabang, {$v($e)} karyawan.\n\nSiapkan satu klien uji dengan paket ini (bukan platform owner, karena platform owner tidak dibatasi). Status: **belum diuji**.\n\n";
    $t .= "Urutan kerja: bagian 0 dulu (tiap langkah bergantung pada langkah di atasnya), lalu A sampai D.\n\n## 0. Perjalanan klien baru\n\nKolom **Otomatis**: \"lulus\" berarti langkah itu sudah dijalankan tes lewat API di database lokal pada 2026-12-14; tampilan di peramban tetap perlu diperiksa. \"belum\" berarti belum pernah dijalankan.\n\n| No | Langkah | Harapan | Otomatis | Hasil |\n| --- | --- | --- | --- | --- |\n";
    $i = 0;
    foreach ($J as [$need, $step, $expect, $auto]) {
        if ($need !== null && !array_intersect((array) $need, $have)) continue;
        $t .= "| $code-0" . str_pad((string) ++$i, 2, '0', STR_PAD_LEFT) . " | $step | $expect | " . ($key === 'tier-ultimate' && $need === 'events' ? 'belum' : ($auto ? 'lulus' : 'belum')) . " | |\n";
    }
    $t .= "\n## A. Modul yang harus tersedia\n\n| No | Modul | Langkah | Harapan | Kasus rinci | Hasil |\n| --- | --- | --- | --- | --- | --- |\n";
    $i = 0;
    foreach ($have as $m) {
        $links = implode(', ', array_map(fn ($f) => "[$f](../sehat-sentosa-farma/$f.id.md)", $M[$m][1])) ?: '-';
        $t .= "| $code-A" . (++$i) . " | {$M[$m][0]} | {$M[$m][2]} | Menu tampil, alur selesai tanpa gagal | $links | |\n";
    }
    $t .= "\n## B. Modul di luar paket harus terkunci\n\n| No | Modul | Harapan | Hasil |\n| --- | --- | --- | --- |\n"; $i = 0;
    foreach ($miss as $m) $t .= "| $code-B" . (++$i) . " | {$M[$m][0]} | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |\n";
    if (!$miss) $t .= "| - | Semua modul termasuk | - | |\n";
    $t .= "\n## C. Fitur opsional\n\nHanya fitur yang modulnya ada di paket ini yang perlu diperiksa halamannya.\n\n| No | Fitur | Harapan | Awalan izin | Hasil |\n| --- | --- | --- | --- | --- |\n"; $i = 0;
    foreach ($feat as $fk => $f) $t .= "| $code-C" . (++$i) . " | {$f['label']} (`$fk`) | " . (in_array($fk, $d['features'], true) ? '**Tersedia**' : 'Terkunci') . ' | ' . ($f['permission_prefixes'] ? '`' . implode('`, `', $f['permission_prefixes']) . '`' : '-') . " | |\n";
    $t .= "\n## D. Batas paket\n\n| No | Langkah | Harapan | Hasil |\n| --- | --- | --- | --- |\n";
    $i = 0;
    foreach (['pengguna' => $u, 'cabang' => $b, 'karyawan' => $e] as $what => $n) {
        if ($n === null) continue;
        $exp = $what === 'karyawan' ? 'Melewati kuota mengikuti aturan paket (tagihan kelebihan atau penolakan), dengan pesan jelas' : 'Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota';
        $t .= "| $code-D" . (++$i) . " | Tambah $what sampai $n, lalu satu lagi | $exp | |\n";
    }
    $t .= "| $code-D" . (++$i) . " | Ganti paket ke yang lebih rendah, lalu buka modul yang hilang | Data lama tidak terhapus; halaman terkunci | |\n";
    file_put_contents("$out/" . sprintf('%02d', $no) . "-$key.id.md", $t);
    $index[$key] = [$no, $d, $have];
}
$r = "# Kasus uji per paket langganan\n\nDibuat otomatis oleh `scripts/generate-paket-langganan.php`; jangan disunting tangan kecuali kolom Hasil (salin dulu sebelum membuat ulang).\n\nUrutan uji: A (modul ada), B (modul terkunci), C (fitur), D (batas).\n\n## Matriks modul\n\n| Modul | " . implode(' | ', array_map(fn ($x) => "[{$x[1]['name']}](" . sprintf('%02d', $x[0]) . '-' . array_search($x, $index, true) . '.id.md)', $index)) . " |\n| --- |" . str_repeat(' :-: |', count($index)) . "\n";
foreach ($M as $m => $info) $r .= "| {$info[0]} | " . implode(' | ', array_map(fn ($x) => in_array($m, $x[2], true) ? 'ya' : '-', $index)) . " |\n";
$r .= "| **Harga/bulan** | " . implode(' | ', array_map(fn ($x) => $x[1]['price'] ? 'Rp' . number_format($x[1]['price'], 0, ',', '.') : 'belum ada', $index)) . " |\n";
$r .= "\n## Hasil pemeriksaan 2026-12-14 (tes otomatis di database lokal, server produksi sedang mati)\n\n### Sudah diperbaiki, berlaku setelah deploy\n\n1. Klien berpaket Akuntansi tidak punya periode, sehingga penerimaan barang dan faktur pembelian ditolak di tengah alur. Sekarang tahun buku dan periode dibuat saat klien disetujui.\n2. Klien tanpa Akuntansi ditagih bagan akun, periode, dan pemetaan jurnal di Mulai Cepat. Sekarang disembunyikan.\n3. `pricing:apply-price-list` mencabut SDM penuh dari Enterprise dan Ultimate. `hrm_full` sudah masuk daftar harga.\n4. `paket-edisi-acara` tidak punya fitur acara. `SubscriptionPlanSeeder` sekarang mengisinya.\n\nKlien yang sudah ada tidak diubah: yang belum punya periode harus membuatnya lewat Periode Akuntansi.\n\n5. Ultimate kini mendapat fitur acara (diputuskan owner 2026-12-15). Jalankan `SubscriptionPlanSeeder`; buat acara di Ultimate belum diuji ulang.\n6. Data awal baru dihitung selesai di Mulai Cepat setelah klien menyimpannya sendiri (diputuskan owner). Metode bayar dan kasir yang dipilih di wizard POS sudah dihitung.\n\n### Belum ditangani\n\n1. Edisi Proyek & Tugas masih ditagih gudang dan metode pembayaran di Mulai Cepat.\n2. Menyimpan form master tanpa mengubah apa pun belum dihitung sebagai sudah diperiksa.\n";
file_put_contents("$out/README.md", $r);
echo $no, " paket\n";
