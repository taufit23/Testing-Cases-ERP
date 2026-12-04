"""Bangun berkas peran dari *.txt dan periksa halaman serta kode kasus. Jalankan: python bangun.py <folder app/pages>"""
import glob, io, os, re, sys
HERE = os.path.dirname(os.path.abspath(__file__))
OUT = os.path.dirname(HERE)
KASUS = os.path.join(os.path.dirname(OUT), 'kasus-uji')
pages = set()
for d, _, fs in os.walk(sys.argv[1]):
    for f in fs:
        if f.endswith('.vue'):
            r = os.path.relpath(os.path.join(d, f), sys.argv[1]).replace(os.sep, '/')[:-4]
            pages.add(r)
            pages.add(re.sub(r'/index$', '', r))
cases = {}
for f in glob.glob(os.path.join(KASUS, '*', '*.id.md')):
    cases['-'.join(os.path.basename(f).split('-')[:2])] = os.path.relpath(f, OUT).replace(os.sep, '/')
STATUS = {'A': 'Ada', 'S': 'Sebagian', 'B': 'Belum'}


def put(path, text):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    io.open(path, 'w', encoding='utf-8', newline='\n').write(text.rstrip() + '\n')


bad, divisions, gaps, tally = [], [], [], {'A': 0, 'S': 0, 'B': 0}
for src in sorted(glob.glob(os.path.join(HERE, '*.txt'))):
    blocks = io.open(src, encoding='utf-8').read().split('\n== ')
    slug, name, organ = [x.strip() for x in blocks[0].lstrip('# ').split('|')]
    roles = []
    for b in blocks[1:]:
        lines = [l for l in b.split('\n') if l.strip()]
        rid, title, analogy = [x.strip() for x in lines[0].split('|', 2)]
        field = {l[0]: l[3:].strip() for l in lines[1:] if l[0] != 'T'}
        md = ['# ' + title, '', '> ' + analogy, '', '**Bagian tubuh:** ' + organ + '.', '', '## Siapa lu', field['D'], '',
              '**Yang menilai lu:** ' + field['N'], '', '**Serah terima:** ' + field['M'], '', '**Irama kerja:** ' + field['I'], '',
              '## Peta target', '', '| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |', '| --- | --- | --- | --- | --- | --- |']
        count = {'A': 0, 'S': 0, 'B': 0}
        for n, l in enumerate([l for l in lines[1:] if l[0] == 'T'], 1):
            target, why, st, pg, cs = [x.strip() for x in l[3:].split('|')]
            count[st] += 1
            tally[st] += 1
            plist = [] if pg == '-' else [p.strip() for p in pg.split(',')]
            bad += [(rid, p) for p in plist if p not in pages]
            clist = [] if cs == '-' else cs.split()
            bad += [(rid, c) for c in clist if c not in cases]
            md.append('| %d | %s | %s | %s | %s | %s |' % (
                n, target, why, STATUS[st], '<br>'.join('`%s`' % p for p in plist) or '-',
                ' '.join('[%s](../%s)' % (c, cases[c]) for c in clist if c in cases) or '-'))
            if st == 'B':
                gaps.append('| %s | [%s](%s/%s.id.md) | %s |' % (name, title, slug, rid, target))
        md += ['', '## Godaan dan risiko', field['R'] + ' Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.', '',
               '## Lulus kalau', field['L'], '', '## Catatan hasil', '', '| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |', '| --- | --- | --- |', '| | | |']
        put(os.path.join(OUT, slug, rid + '.id.md'), '\n'.join(md))
        roles.append((rid, title, count))
    divisions.append((slug, name, organ, roles))

total = sum(len(d[3]) for d in divisions)
idx = [io.open(os.path.join(HERE, 'pengantar.md'), encoding='utf-8').read().rstrip(), '', '## Daftar peran', '',
       '%d peran, %d target: %d ada, %d sebagian, %d belum.' % (total, sum(tally.values()), tally['A'], tally['S'], tally['B']), '']
for slug, name, organ, roles in divisions:
    idx += ['### ' + name, '', '_%s._' % organ, '', '| Peran | Ada | Sebagian | Belum |', '| --- | --- | --- | --- |']
    idx += ['| [%s](%s/%s.id.md) | %d | %d | %d |' % (t, slug, r, c['A'], c['S'], c['B']) for r, t, c in roles] + ['']
put(os.path.join(OUT, 'README.md'), '\n'.join(idx))
put(os.path.join(OUT, '99-yang-belum-didukung.id.md'), '\n'.join(
    ['# Yang belum didukung, per peran', '', '"Belum" berarti halaman atau kodenya tidak ditemukan; belum dibuktikan dengan menjalankan aplikasi.', '',
     '| Bagian | Peran | Target yang belum |', '| --- | --- | --- |'] + gaps))
print('peran:', total, 'target:', tally, 'salah rujuk:', bad)
