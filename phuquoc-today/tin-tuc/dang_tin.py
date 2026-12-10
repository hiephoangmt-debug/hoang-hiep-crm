"""Đăng 1 tin lên phuquoc-today.com (5 ngôn ngữ) và nối bản dịch.
Thư mục bài: bai/<key>/ gồm meta.json + vi.html, en.html, ko.html (bắt buộc) và ru.html, zh.html (nên có).
meta.json: {"cat":"news","image":"<khoá ảnh của theme hoặc link upload.wikimedia.org>","nguon":["<link bài gốc>",...],
            "vi":{"title","slug","excerpt","summary":[...],"faq":[{"q","a"},...]}, "en":{...}, "ko":{...}, "ru":{...}, "zh":{...}}
Chạy: python3 dang_tin.py <key> [<key> ...]   (khoá X-PQ-Token do proxy tự gắn)
Ghi bai/<key>/ids.json và thêm link nguồn vào da_dang.json để lần sau không viết trùng."""
import json, subprocess, sys, os, re
HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
from clean import clean, clean_meta
B = 'https://phuquoc-today.com/wp-json'
def call(url, body=None, method=None):
    a = ['curl', '-sS', '-m', '180', '-H', 'X-PQ-Token: x']
    if body is not None: a += ['-H', 'Content-Type: application/json', '--data-binary', '@-']
    if method: a += ['-X', method]
    for _ in range(5):
        r = subprocess.run(a + [url], input=json.dumps(body) if body is not None else None, capture_output=True, text=True).stdout
        try: return json.loads(r)
        except Exception: last = r
    return {'raw': last[:300]}
cats = {c['slug']: c['id'] for c in call(B + '/wp/v2/categories?per_page=100&_fields=id,slug')}
def cat_id(cat, lang): return cats.get(cat if lang == 'en' else f'{cat}-{lang}')
def slugify(s):
    s = re.sub(r'[^a-z0-9-]+', '-', s.lower()).strip('-'); return re.sub('-+', '-', s)[:80]
dd_f = os.path.join(HERE, 'da_dang.json')
dd = json.load(open(dd_f)) if os.path.exists(dd_f) else {'nguon': [], 'bai': {}}
mirror = []
for key in sys.argv[1:]:
    d = os.path.join(HERE, 'bai', key) + '/'
    meta = json.load(open(d + 'meta.json'))
    idf = d + 'ids.json'; ids = json.load(open(idf)) if os.path.exists(idf) else {}
    img = meta.get('image') or 'hero'
    if img.startswith('https://upload.wikimedia.org/'): mirror.append(img)
    for lang in ('vi', 'en', 'ko', 'ru', 'zh'):
        if not os.path.exists(d + f'{lang}.html'):
            print(key, lang, 'thiếu file'); continue
        raw = open(d + f'{lang}.html').read()
        html = clean(raw, lang); m = clean_meta(meta[lang], lang)
        mirror += re.findall(r'https://upload\.wikimedia\.org/[^"\s)]+', html)
        body = {'title': m['title'], 'content': html, 'excerpt': m.get('excerpt', ''), 'status': 'publish',
                'categories': [cat_id(meta.get('cat', 'news'), lang)], 'lang': lang}
        if m.get('slug'): body['slug'] = slugify(m['slug'])
        r = call(f'{B}/wp/v2/posts/{ids[lang]}' if lang in ids else f'{B}/wp/v2/posts', body)
        if not r.get('id'):
            print(key, lang, 'LỖI', str(r)[:200]); continue
        ids[lang] = r['id']; json.dump(ids, open(idf, 'w'))
        mm = {'ds_key': 'n-' + key, 'ds_image': img, 'ds_summary': m.get('summary', []), 'ds_faq': m.get('faq', []), 'fill_images': True}
        r2 = call(f'{B}/pqt/v1/post-meta/{r["id"]}', mm)
        print(key, lang, r['id'], r2.get('ok'), len(re.sub('<[^>]+>', ' ', html).split()), 'chữ', r.get('link'))
    if len(ids) > 1: print(' nối bản dịch:', call(f'{B}/pqt/v1/translations', {'translations': ids}).get('ok', 'x'))
    for u in meta.get('nguon', []):
        if u not in dd['nguon']: dd['nguon'].append(u)
    dd['bai'][key] = ids
    json.dump(dd, open(dd_f, 'w'), ensure_ascii=False, indent=1)
if mirror:
    mirror = list(dict.fromkeys(mirror))
    base = call(f'{B}/pqt/v1/mirror-images', {'extra': mirror, 'offset': 10**6, 'limit': 1}).get('total', 0) - len(mirror)
    for i in range(0, len(mirror), 10):
        print('lưu ảnh về web:', call(f'{B}/pqt/v1/mirror-images', {'extra': mirror, 'offset': base + i, 'limit': 10}))
