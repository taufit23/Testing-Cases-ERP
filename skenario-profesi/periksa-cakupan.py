"""Pastikan setiap halaman aplikasi tercantum di skenario profesi.

Pakai: python periksa-cakupan.py ../../FEAccounting/app/pages
Menulis 99-cakupan-halaman.id.md; keluar 1 bila ada halaman yang belum tercantum.
"""
import io
import os
import re
import sys

HERE = os.path.dirname(os.path.abspath(__file__))


def pages(root):
    found = set()
    for folder, _, files in os.walk(root):
        for name in files:
            if not name.endswith('.vue'):
                continue
            path = os.path.relpath(os.path.join(folder, name[:-4]), root).replace(os.sep, '/')
            # Halaman detail, tambah, ubah, dan potongan komponen ikut halaman daftarnya.
            if '[' in path or re.search(r'(^|/)(create|edit)$|(^|/)components/', path):
                continue
            found.add(re.sub(r'/index$', '', path))
    return sorted(found)


def mentions():
    used = {}
    for name in sorted(os.listdir(HERE)):
        if re.match(r'(0[1-9]|1\d|20)-.*\.md$', name):
            text = io.open(os.path.join(HERE, name), encoding='utf-8').read()
            for path in re.findall(r'`([a-z0-9\-/]+)`', text):
                used.setdefault(path, set()).add(name[:2])
    return used


def main():
    all_pages = pages(sys.argv[1])
    used = mentions()
    missing = [p for p in all_pages if p not in used]
    unknown = sorted(p for p in used if '/' in p and p not in all_pages)

    lines = [
        '# Cakupan halaman', '',
        'Dibuat otomatis oleh `periksa-cakupan.py`. Jangan disunting tangan.', '',
        '"Tercantum" berarti halaman punya baris di skenario, **bukan** sudah diuji.', '',
        f'- Halaman aplikasi: {len(all_pages)}',
        f'- Tercantum: {len(all_pages) - len(missing)}',
        f'- Belum tercantum: {len(missing)}', '',
        '| Halaman | Berkas |', '| --- | --- |',
    ]
    lines += [f"| `{p}` | {', '.join(sorted(used.get(p, []))) or 'BELUM'} |" for p in all_pages]
    io.open(os.path.join(HERE, '99-cakupan-halaman.id.md'), 'w', encoding='utf-8', newline='\n').write('\n'.join(lines) + '\n')

    print(f'{len(all_pages)} halaman, belum tercantum {len(missing)}')
    print('BELUM:', ' '.join(missing))
    print('DITULIS TAPI TIDAK ADA:', ' '.join(unknown))
    return 1 if missing else 0


if __name__ == '__main__':
    sys.exit(main())
