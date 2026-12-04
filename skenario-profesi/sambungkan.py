"""Tambahkan daftar kasus mendalam ke berkas profesi dan buat indeks kasus."""
import glob, io, os, re
MAP = {
 '01': 'saas/SA keamanan/AM-01', '02': 'konfigurasi/KF keamanan/AM-02 keamanan/AM-03 ketahanan/KT-08 peran/PN-02',
 '03': 'stok/SK', '04': 'beli/BL', '05': 'kasir/KS', '06': 'restoran/RS', '07': 'jual/JL',
 '08': 'pemasaran/PM peran/PN-03', '09': 'akuntansi/AK-05 jual/JL-04 beli/BL-05',
 '10': 'akuntansi/AK keamanan/AM-09 laporan/LP', '11': 'hr/HR', '12': 'hr/HR-03 hr/HR-04 hr/HR-05 hr/HR-06',
 '13': 'gudang-umum/GA', '14': 'produksi/PR', '15': 'tambang/TB', '16': 'sewa/SW', '17': 'proyek/PY',
 '18': 'kolaborasi/KL-03', '19': 'laporan/LP peran/PN-01 peran/PN-04', '20': 'keamanan/AM-11 restoran/RS-03',
}
def find(key):
    return sorted(p.replace(os.sep, '/') for p in glob.glob('kasus-uji/' + key + '*.id.md'))
def title(p):
    return io.open(p, encoding='utf-8').readline().lstrip('# ').strip()
for num, keys in MAP.items():
    target = glob.glob(num + '-*.id.md')[0]
    text = io.open(target, encoding='utf-8').read().split('\n## Kasus mendalam')[0].rstrip()
    files = [f for k in keys.split() for f in find(k)]
    assert files, num
    text += '\n\n## Kasus mendalam\n\nDengan data, angka, dan hasil yang diharapkan:\n\n' + ''.join('- [%s](%s)\n' % (title(f), f) for f in files)
    io.open(target, 'w', encoding='utf-8', newline='\n').write(text)
groups = {}
for f in find('*/'):
    groups.setdefault(f.split('/')[1], []).append(f)
out = ['# Indeks kasus uji', '', '[Cara membaca](00-cara-membaca.id.md). Dibuat oleh `python sambungkan.py`.', '']
total = 0
for g, files in sorted(groups.items()):
    out += ['## %s (%d)' % (g, len(files)), '']
    out += ['- [%s](%s)' % (title(f), f.split('/', 1)[1]) for f in files] + ['']
    total += len(files)
out.insert(3, 'Jumlah kasus: **%d**.\n' % total)
io.open('kasus-uji/README.md', 'w', encoding='utf-8', newline='\n').write('\n'.join(out))
broken = []
for f in [p for p in glob.glob('**/*.md', recursive=True) if '_sumber' not in p]:
    for link in re.findall(r'\]\(([^)#]+\.md)\)', io.open(f, encoding='utf-8').read()):
        if not link.startswith('http') and not os.path.exists(os.path.join(os.path.dirname(f), link)):
            broken.append((f, link))
print('kasus:', total, 'tautan putus:', broken)
