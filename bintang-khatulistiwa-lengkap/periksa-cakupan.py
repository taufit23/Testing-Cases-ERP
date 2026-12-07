"""Pastikan setiap halaman aplikasi disebut di cerita ini. Jalankan: python periksa-cakupan.py <folder app/pages>"""
import glob, io, os, re, sys
HERE = os.path.dirname(os.path.abspath(__file__))
pages = set()
for d, _, fs in os.walk(sys.argv[1]):
    for f in fs:
        if f.endswith('.vue') and '[' not in d + f:
            r = os.path.relpath(os.path.join(d, f), sys.argv[1]).replace(os.sep, '/')[:-4]
            r = re.sub(r'/index$', '', r)
            if not re.search(r'/(create|edit)$', r):
                pages.add(r)
chapters = sorted(f for f in glob.glob(os.path.join(HERE, '*.id.md')) if not f.endswith('99-peta-cakupan.id.md'))
where, written = {}, set()
for f in chapters:
    text = io.open(f, encoding='utf-8').read()
    for token in re.findall(r'`([^`\n]+)`', text):
        written.add(token)
        if token in pages:
            where.setdefault(token, []).append(os.path.basename(f)[:2])
missing = sorted(pages - set(where))
unknown = sorted(t for t in written if re.match(r'^[a-z-]+(/[a-z0-9-]+)+$', t) and t not in pages)
out = ['# Peta cakupan', '', 'Dibuat oleh `periksa-cakupan.py`. %d dari %d halaman disebut.' % (len(where), len(pages)), '',
       'Disebut berarti ada di cerita; kedalamannya berbeda: langkah rinci atau hanya "sapu halaman".', '', '| Halaman | Bab |', '| --- | --- |']
out += ['| `%s` | %s |' % (p, ', '.join(sorted(set(where[p])))) for p in sorted(where)]
if missing:
    out += ['', '## Belum disebut', ''] + ['- `%s`' % p for p in missing]
io.open(os.path.join(HERE, '99-peta-cakupan.id.md'), 'w', encoding='utf-8', newline='\n').write('\n'.join(out) + '\n')
print(len(where), 'dari', len(pages), '| belum:', missing, '| tidak dikenal:', unknown)
