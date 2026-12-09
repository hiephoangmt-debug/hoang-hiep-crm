import json,subprocess,sys,os,re
sys.path.insert(0,os.path.dirname(os.path.abspath(__file__)))
from clean import clean,clean_meta
MAP={10:(11,12),13:(14,15),16:(17,18),19:(20,21),22:(23,24),25:(26,27),28:(29,30),31:(32,33),34:(35,36),37:(38,39),40:(41,42),57:(56,58),67:(65,69),73:(71,75)}
def call(url,body):
  r=subprocess.run(['curl','-sS','-m','90','-H','X-PQ-Token: x','-H','Content-Type: application/json','--data-binary','@-',url],input=json.dumps(body),capture_output=True,text=True).stdout
  try: return json.loads(r)
  except Exception: return {'raw':r[:200]}
if __name__=='__main__':
 for en in map(int,sys.argv[1:]):
  vi,ko=MAP[en]; d=f'{en}/'; meta=json.load(open(d+'meta.json'))
  for lang,pid in (('en',en),('vi',vi),('ko',ko)):
    html=open(d+f'{lang}.html').read(); m=meta[lang]
    html=clean(html,lang); m=clean_meta(m,lang)
    r=call(f'https://phuquoc-today.com/wp-json/wp/v2/posts/{pid}',{'content':html,'title':m['title'],'excerpt':m['excerpt']})
    mm={'ds_summary':m.get('summary',[]),'fill_images':True}
    if m.get('faq'): mm['ds_faq']=m['faq']
    r2=call(f'https://phuquoc-today.com/wp-json/pqt/v1/post-meta/{pid}',mm)
    words=len(re.sub('<[^>]+>',' ',html).split())
    print(en,lang,pid,r.get('id'),r2.get('ok'),words,r.get('link'))
