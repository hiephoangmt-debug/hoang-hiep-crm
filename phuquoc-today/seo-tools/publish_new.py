import json,subprocess,sys,os,re,time
sys.path.insert(0,os.path.dirname(os.path.abspath(__file__)))
from clean import clean,clean_meta
B='https://phuquoc-today.com/wp-json'
def call(url,body=None,method=None):
  a=['curl','-sS','-m','120','-H','X-PQ-Token: x']
  if body is not None: a+=['-H','Content-Type: application/json','--data-binary','@-']
  if method: a+=['-X',method]
  r=subprocess.run(a+[url],input=json.dumps(body) if body is not None else None,capture_output=True,text=True).stdout
  try: return json.loads(r)
  except Exception: return {'raw':r[:300]}
cats={c['slug']:c['id'] for c in call(B+'/wp/v2/categories?per_page=100&_fields=id,slug')}
def cat_id(cat,lang): return cats.get(cat if lang=='en' else f'{cat}-{lang}')
def slugify(s): 
  s=re.sub(r'[^a-z0-9-]+','-',s.lower()).strip('-'); return re.sub('-+','-',s)[:80]
mirror=[]
for key in sys.argv[1:]:
  d=f'new/{key}/'; meta=json.load(open(d+'meta.json'))
  idf=d+'ids.json'; ids=json.load(open(idf)) if os.path.exists(idf) else {}
  img=meta.get('image') or 'hero'
  if img=='FIG_MAIN' or not img: img='hero'
  if img.startswith('https://upload.wikimedia.org/'): mirror.append(img)
  for lang in ('vi','en','ko','ru','zh'):
    if lang in ('ru','zh') and not os.path.exists(d+f'{lang}.html'): continue
    if not os.path.exists(d+f'{lang}.html'): print(key,lang,'missing'); continue
    raw=open(d+f'{lang}.html').read()
    raw=re.sub(r'\{\{img:(\w+)\|([^}]*)\}\}',lambda g:f'<figure class="wide"><img src="{{{{img:{g.group(1)}}}}}" alt="{g.group(2)}" loading="lazy"><figcaption>{g.group(2)}</figcaption></figure>',raw)
    html=clean(raw,lang); m=clean_meta(meta[lang],lang)
    mirror+=re.findall(r'https://upload\.wikimedia\.org/[^"\s)]+',html)
    body={'title':m['title'],'content':html,'excerpt':m.get('excerpt',''),'status':'publish','categories':[cat_id(meta['cat'],lang)],'lang':lang}
    if m.get('slug'): body['slug']=slugify(m['slug'])
    if meta.get('date'): body['date']=meta['date']+'T09:00:00'
    if lang in ids: r=call(f'{B}/wp/v2/posts/{ids[lang]}',body)
    else: r=call(f'{B}/wp/v2/posts',body)
    if not r.get('id'): print(key,lang,'FAIL',str(r)[:200]); continue
    ids[lang]=r['id']; json.dump(ids,open(idf,'w'))
    mm={'ds_key':'n-'+key,'ds_image':img,'ds_summary':m.get('summary',[]),'ds_faq':m.get('faq',[]),'fill_images':True}
    r2=call(f'{B}/pqt/v1/post-meta/{r["id"]}',mm)
    print(key,lang,r['id'],r2.get('ok'),len(re.sub('<[^>]+>',' ',html).split()),r.get('link'))
  if len(ids)>1: print(' tr',call(f'{B}/pqt/v1/translations',{'translations':ids}).get('ok', 'x'))
if mirror:
  mirror=list(dict.fromkeys(u for u in mirror))
  for i in range(0,len(mirror),15):
    print('mirror',call(f'{B}/pqt/v1/mirror-images',{'extra':mirror,'offset':68+i,'limit':15}))
