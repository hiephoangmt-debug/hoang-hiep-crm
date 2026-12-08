"""Build theme content/{vi,en,ko}.json from content_src/*.py and write meta.json."""
import importlib, json, os, sys
here = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, here)
out = os.path.join(here, '..', 'phuquoc-today', 'content')
META = {
    "duongdong":   {"cat": "culture", "image": "dinhcau",    "order": 3},
    "hamninh":     {"cat": "culture", "image": "boats",      "order": 7},
    "food":        {"cat": "food",    "image": "seafood",    "order": 2},
    "specialties": {"cat": "food",    "image": "fishsauce",  "order": 8},
    "north":       {"cat": "places",  "image": "grandworld", "order": 1},
    "south":       {"cat": "places",  "image": "islands",    "order": 4},
    "beaches":     {"cat": "places",  "image": "saobeach",   "order": 6},
    "wheretostay": {"cat": "plan",    "image": "beach",      "order": 10},
    "practical":   {"cat": "plan",    "image": "kembeach",   "order": 9},
    "itinerary":   {"cat": "plan",    "image": "coast",      "order": 5},
    "weather":     {"cat": "plan",    "image": "sunset",     "order": 0},
}
keys = None
for lang in ('vi', 'en', 'ko'):
    m = importlib.import_module(lang)
    assert set(m.A) == set(META), (lang, set(m.A) ^ set(META))
    k = set(m.UI)
    if keys is None: keys = k
    assert k == keys, (lang, k ^ keys)
    for a in m.A.values():
        assert {'title', 'excerpt', 'content', 'summary', 'facts', 'faq'} <= set(a)
    data = {'ui': m.UI, 'cats': m.CATS, 'articles': m.A}
    with open(os.path.join(out, lang + '.json'), 'w', encoding='utf-8') as f:
        json.dump(data, f, ensure_ascii=False, indent=1)
with open(os.path.join(out, 'meta.json'), 'w') as f:
    json.dump(META, f, indent=1)
for p in os.listdir(out):
    if p.endswith('-plus.json'):
        os.remove(os.path.join(out, p))
print('ok', sorted(os.listdir(out)))
