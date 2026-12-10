import re
RU_FIX=[('с горячую линию','с нами'),('Написать горячую линию','Написать нам'),('напишите горячую линию','напишите нам'),('Напишите горячую линию','Напишите нам'),('позвоните горячую линию','позвоните нам')]
def clean(s,lang):
  if not isinstance(s,str): return s
  s=s.replace('0909 669 325','0904 567 009').replace('0909669325','0904567009').replace('84909669325','84904567009')
  # KakaoTalk not verified
  s=re.sub(r'\s*(?:또는|,|·)\s*(?:카카오톡|KakaoTalk)','',s)
  s=re.sub(r'(?:카카오톡|KakaoTalk)\s*(?:,|·|또는)\s*','',s)
  s=re.sub(r'\((?:카카오톡|KakaoTalk)\)','',s)
  if lang=='ko':
    s=re.sub(r'(?:반\s?쩐|Vân Trần)\s*\((?:반\s?쩐|Vân Trần)\)','핫라인',s)
    s=re.sub(r'반\s?쩐\s*\(Vân Trần,\s*','핫라인(',s)
    s=re.sub(r'반\s?쩐|Vân Trần|Van Tran','핫라인',s)
    s=re.sub(r'(핫라인\([^)]*\))에게',r'\1으로',s); s=s.replace('핫라인에게','핫라인으로').replace('핫라인에 ','핫라인으로 ')
  elif lang=='vi':
    s=re.sub(r'Chị Vân Trần','Hotline',s); s=re.sub(r'chị Vân Trần','hotline',s)
    s=re.sub(r'(?:Vân Trần|Van Tran)\s*[–-]\s*','hotline ',s)
    s=re.sub(r'(^|[.>!?]\s*)(?:Vân Trần|Van Tran)',r'\1Hotline',s)
    s=re.sub(r'Vân Trần|Van Tran','hotline',s)
  elif lang=='ru':
    s=re.sub(r'(?:Вань?\s?Ч[аэ]н|Ван\s?Тран|Vân Trần|Van Tran)(?:\s*\((?:Vân Trần|Van Tran)\))?','горячую линию',s)
  elif lang=='zh':
    s=re.sub(r'(?:陈云|阿云|云姐|陈女士|Vân Trần|Van Tran)(?:\s*[（(](?:Vân Trần|Van Tran)[)）])?','热线',s)
  else:
    s=re.sub(r'(?:Vân Trần|Van Tran)\s*[–-]\s*','our hotline ',s)
    s=re.sub(r'(^|[.>!?]\s*)(?:Vân Trần|Van Tran)',r'\1Our hotline',s)
    s=re.sub(r'Vân Trần|Van Tran','our hotline',s)
  if lang=='ru':
    for a,b in RU_FIX: s=s.replace(a,b)
  return s
def clean_meta(m,lang):
  m=dict(m)
  for k in ('title','excerpt'): m[k]=clean(m.get(k,''),lang)
  m['summary']=[clean(x,lang) for x in m.get('summary',[])]
  m['faq']=[{'q':clean(f['q'],lang),'a':clean(f['a'],lang)} for f in m.get('faq',[])]
  return m
