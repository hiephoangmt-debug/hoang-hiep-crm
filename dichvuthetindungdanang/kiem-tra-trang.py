import json,urllib.request,re,html,random,urllib.parse,concurrent.futures as cf
d=json.load(open('seo-backup/live-seo-2026-12-02.json'))
urls=[v['url'] for v in d.values()]+['https://www.the-tin-dung-da-nang.com/ngay-sao-ke-va-ngay-den-han']
def get(u):
    try:
        r=urllib.request.urlopen(urllib.request.Request(u,headers={'User-Agent':'Mozilla/5.0'}),timeout=30); return r.status, r.read().decode('utf-8','ignore')
    except urllib.error.HTTPError as e: return e.code,''
    except Exception as e: return str(e),''
pages={}
with cf.ThreadPoolExecutor(8) as ex:
    for u,(st,s) in zip(urls, ex.map(lambda u:get(u+'?v=%d'%random.randint(1,1e9)),urls)): pages[u]=(st,s)
links=set(); imgs=set(); issues=[]
for u,(st,s) in pages.items():
    g=lambda p:(lambda m:html.unescape(m.group(1)) if m else None)(re.search(p,s,re.S))
    t=g(r'<title>(.*?)</title>'); de=g(r'<meta name="description" content="([^"]*)"'); kw=g(r'<meta name="keywords" content="([^"]*)"')
    og=g(r'<meta property="og:image" content="([^"]*)"'); can=g(r'<link rel="canonical" href="([^"]*)"')
    h1=len(re.findall(r'<h1[\s>]',s)); ld=len(re.findall(r'application/ld\+json',s))
    forms=len(set(re.findall(r'id="(lead\d)"',s)))
    prob=[]
    if st!=200 or (t or '').startswith('404'): prob.append(f'HTTP {st} / {t}')
    if not de: prob.append('no description')
    if not kw: prob.append('no keywords')
    if not og: prob.append('no og:image')
    if not can: prob.append('no canonical')
    if h1!=1: prob.append(f'h1={h1}')
    if 'vt-fixed' not in s: prob.append('no sticky menu')
    if '__ttdChat' not in s: prob.append('no chatbox')
    if forms<3: prob.append(f'forms={forms}')
    leak=re.findall(r'0909[\s.]?669[\s.]?325|Vân Trần|zalo\.me|[Kk]m\.camvan',re.sub(r'<a id="ttdz".*?</a>','',re.sub(r'<script.*?</script>','',s,flags=re.S),flags=re.S))
    if leak: prob.append('LEAK '+str(set(leak)))
    print(('OK  ' if not prob else '!!  ')+u.replace('https://www.',''), '| desc',len(de or ''),'| kw',len(kw or ''),'| ld',ld,'| forms',forms, '' if not prob else '| '+'; '.join(prob))
    body=s.split('</head>',1)[-1]
    for h in re.findall(r'href="(https://www\.(?:the-tin-dung-da-nang|dichvuthetindungdanang)\.com[^"#]*)',body): links.add(h.rstrip('/') or h)
    for i in re.findall(r'<img[^>]+src="(https?://[^"]+)"',body): imgs.add(i)
print('\ninternal links:',len(links),' images:',len(imgs))
with cf.ThreadPoolExecutor(10) as ex:
    res=list(ex.map(lambda u:(u,get(u)),sorted(links|imgs)))
for u,(st,s) in res:
    bad = st!=200 or ('<title>404' in s[:3000])
    if bad: print('BROKEN',st,u)
print('checked',len(res),'links/images')
