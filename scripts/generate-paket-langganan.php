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

$pk = [];
foreach ($price['plans'] as $slug => $p) $pk[$p['package']] = ['name' => $p['name'], 'plan' => $slug, 'features' => $p['features'], 'src' => 'config/price_list.php', 'limits' => [$p['users'], $p['branches'], $p['employees']], 'price' => $p['price']];
$lim = fn ($d) => [$mods[$d][5]['users'] ?? null, $mods[$d][5]['branches'] ?? null, $mods[$d][5]['employees'] ?? null];
foreach ([
 'edisi-acara' => ['Event & Wedding Organizer', 'paket-edisi-acara', $open, 'edisi-acara'],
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
    $t .= "## A. Modul yang harus tersedia\n\n| No | Modul | Langkah | Harapan | Kasus rinci | Hasil |\n| --- | --- | --- | --- | --- | --- |\n";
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
$r .= "\n## Temuan dari pembacaan kode (perlu dibuktikan saat uji)\n\n1. **SDM penuh bisa terkunci.** `price_list.php` tidak mencantumkan `hrm_full`, sedangkan `pricing:apply-price-list` menimpa daftar fitur paket. `PlanHrmFullBackfillSeeder` menambahkannya, jadi bila daftar harga diterapkan sesudah seeder itu, penggajian dan cuti di Enterprise/Ultimate tampil terkunci di bagian C.\n2. **Paket `paket-edisi-acara` tanpa fitur acara.** Daftar fiturnya kosong (semua fitur biasa), padahal fitur acara bersifat hanya-eksplisit. Bila tidak diisi manual, modul Acara terkunci walau modulnya ada di paket.\n\nData di server belum dicek (server sedang tidak bisa diakses), jadi keduanya baru dugaan dari kode.\n";
file_put_contents("$out/README.md", $r);
echo $no, " paket\n";
