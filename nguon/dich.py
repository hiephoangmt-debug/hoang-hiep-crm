"""Ban tieng Anh: doc cac trang tieng Viet da dung, thay chu theo en.json va en_js.json, ghi vao site/en/. Cau nao thieu thi in ra."""
import re,json,os,html,glob
VI=re.compile('[à-ỹÀ-ỸđĐăĂơƠưƯ]')
TH=['','January','February','March','April','May','June','July','August','September','October','November','December']
def chay(G,W,P):
    T=json.load(open(G+'/nguon/en.json',encoding='utf8'));from van_hoa import EN as VE;import muc_trang;from tin_sau2 import EN as TE;import bai_du_an,tts;T={**VE,**T,**TE,**tts.EN};J=json.load(open(G+'/nguon/en_js.json',encoding='utf8'));N='|'.join(re.escape(p['n']) for p in P.values());thieu=set()
    J=sorted(J.items(),key=lambda x:-len(x[0]))
    so=lambda s:s.translate(str.maketrans('.,',',.'))
    def ngay(s):
        s=re.sub(r'(?<![\d/])(\d{1,2})/(\d{1,2})/(\d{4})(?!\d)',lambda m:f'{int(m[1])} {TH[int(m[2])]} {m[3]}' if 1<=int(m[2])<=12 else m[0],s)
        return re.sub(r'(?<![\d/])(\d{1,2})/(\d{4})(?!\d)',lambda m:f'{TH[int(m[1])]} {m[2]}' if 1<=int(m[1])<=12 else m[0],s)
    MAU=[(rf'^Tiến độ ({N})$',r'Progress at \1'),(r'^Đã đóng (\d+)%$',r'\1% paid so far'),(r'^Sau (\d+) tháng$',r'After \1 months'),(r'^(\d+) lần$',r'\1 payments'),(r'^Cộng dồn (\d+)%$',r'\1% in total'),(rf'^Tổng quan ({N})$',r'Overview of \1'),(rf'^Vị trí ({N})$',r'Location of \1'),(rf'^Năm lý do nên chọn ({N})$',r'Five reasons to choose \1'),(rf'^Tin về ({N})$',r'News on \1'),(rf'^Hỏi nhanh về ({N})$',r'Quick questions about \1'),(rf'^Hẹn đi xem ({N})$',r'Visit \1'),(rf'^Bản đồ ({N})$',r'Map of \1'),(rf'^Mặt bằng ({N})$',r'Floor plan of \1'),(rf'^Sơ đồ lô ({N})$',r'Plot plan of \1'),(rf'^Giá ({N}) tham khảo$',r'\1 guide prices'),(rf'^Xem trang ({N})$',r'See \1'),(rf'^Phóng tới ({N})$',r'Go to \1')]
    MSO=[(r'^([\d.,]+) tỷ$',r'VND \1 billion'),(r'^([\d.,]+) triệu$',r'VND \1 million'),(r'^([\d.,]+) đến ([\d.,]+) tỷ$',r'VND \1 to \2 billion'),(r'^([\d.,]+) đến ([\d.,]+) m²$',r'\1 to \2 m²'),(r'^Từ (?:khoảng )?([\d.,]+) tỷ$',r'From VND \1 billion'),(r'^Khoảng ([\d.,]+) tỷ$',r'About VND \1 billion'),(r'^Khoảng ([\d.,]+) triệu$',r'About VND \1 million'),(r'^Khoảng ([\d.,]+) phút$',r'About \1 minutes'),(r'^([\d.,]+) phút$',r'\1 minutes'),(r'^Khoảng ([\d.,]+) (m²|m)$',r'About \1 \2'),(r'^Từ ([\d.,]+) m²$',r'From \1 m²'),(r'^Tới ([\d.,]+) m²$',r'Up to \1 m²'),(r'^([\d.,]+) căn$',r'\1 units'),(r'^([\d.,]+) tầng$',r'\1 floors'),(r'^Tầng ([\d]+[AB]?)$',r'Floor \1'),(r'^Ngày thứ (\d+)$',r'Day \1'),(r'^([\d.,]+) km, (\d+) ga$',r'\1 km, \2 stations'),(r'^([\d.,]+)( ?(?:m²|m|ha|%|km))?$',r'\1\2'),(r'^Studio ([\d.,]+ m²)$',r'Studio \1'),(r'^([\d.,/ ]+) tỷ$',r'VND \1 billion')]
    def tr(s,bao=1):
        g=re.sub(r'\s+',' ',s).strip()
        if not g: return s
        if g in T: r=T[g]
        elif g.endswith(' | TATI Collection') and g[:-18] in T: r=T[g[:-18]]+' | TATI Collection'
        elif re.match(r'^Ngày [\d, ]+$',g): r='Days '+g[5:] if ',' in g else 'Day '+g[5:]
        else:
            r=None
            for a,b in MAU:
                if re.match(a,g): r=re.sub(a,b,g);break
            if r is None:
                for a,b in MSO:
                    if re.match(a,g): r=re.sub(a,lambda m:re.sub(r'\\(\d)',lambda k:so(m[int(k[1])] or '') if re.search(r'\d',m[int(k[1])] or '') and not (m[int(k[1])] or '').count('.')==0==(m[int(k[1])] or '').count(',') else (m[int(k[1])] or ''),b),g);break
            if r is None and (m:=re.match(r'^Phóng to (?:ảnh|layout) (.*)$',g)): r='Enlarge: '+tr(m[1])
            if r is None and (m:=re.match(rf'^Layout (.*), ({N})$',g)): r='Layout, '+tr(m[1])+', '+m[2]
            if r is None:
                m=re.match(rf'^(.*), ({N})$',g)
                if m: r=(tr(m[1])+', '+m[2])
            if r is None:
                if VI.search(g):
                    if bao: thieu.add(g)
                    return s
                r=g
        r=ngay(r);return s.replace(s.strip(),r) if s.strip() else r
    def trjs(x):
        for a,b in J: x=x.replace(a,b)
        return x
    def di(o,k=''):
        if isinstance(o,str):
            if o.startswith(W): return o.replace(W,W+'en/',1) if not re.search(r'\.(jpg|png|webp|svg)$',o) and '/img/' not in o else o
            return 'en' if k=='inLanguage' else tr(o)
        if isinstance(o,list): return [di(i) for i in o]
        if isinstance(o,dict): return {a:di(b,a) for a,b in o.items()}
        return o
    TS=re.compile(r'''(["'(`])(?:\.\./)*(img/|font/|thu-vien/|xem-3d/|ho-so/|tro-ly/|favicon\.svg|apple-touch-icon\.png)''')
    F=['index.html']+[f'du-an/{k}/index.html' for k in P if os.path.exists(f'{G}/site/du-an/{k}/index.html')]+['gioi-thieu/index.html','bo-suu-tap/index.html','ban-do/index.html','tuyen-dung/index.html']+sorted(x[len(G)+6:] for x in glob.glob(G+'/site/tuyen-dung/*/index.html'))+['lien-he/index.html','tin-tuc/index.html']+[x for x in sorted(x[len(G)+6:] for x in glob.glob(G+"/site/tin-tuc/*/index.html")) if "chuyen-xe-cong-doan" not in x]+['van-hoa/index.html']+sorted(x[len(G)+6:] for x in glob.glob(G+'/site/van-hoa/*/index.html'))
    for f in F:
        t=open(f'{G}/site/{f}',encoding='utf8').read();duong=f[:-10];u=W+duong
        t=re.sub(r'<link rel="alternate" hreflang[^>]*>|<a class="nn"[^>]*>[^<]*</a>','',t)
        alt=f'<link rel="alternate" hreflang="vi" href="{u}"><link rel="alternate" hreflang="en" href="{W}en/{duong}"><link rel="alternate" hreflang="x-default" href="{u}">'
        nut=lambda h,n,l,a:f'<a class="nn" href="{h}" hreflang="{l}" lang="{l}" aria-label="{a}" onclick="this.href=this.href.split(\'#\')[0]+location.hash">{n}</a>'
        v=t.replace('<meta name="robots"',alt+'<meta name="robots"',1) if '<meta name="robots"' in t else t.replace('</title>','</title>'+alt,1)
        v=v.replace('</header>',nut('/en/'+duong,'EN','en','English version')+'</header>',1);open(f'{G}/site/{f}','w',encoding='utf8').write(v)
        phan=re.split(r'(<style.*?</style>|<script[^>]*>.*?</script>)',t,flags=re.S);ra=[]
        for p in phan:
            if p.startswith('<style'): ra.append(p);continue
            if p.startswith('<script'):
                if 'ld+json' in p[:60]:
                    a=p.index('>')+1;b=p.rindex('</script>');ra.append(p[:a]+json.dumps(di(json.loads(p[a:b])),ensure_ascii=False)+p[b:])
                else:
                    for moc in ('const P=','const TG='):
                        i=p.find(moc)
                        if i>=0:
                            i+=len(moc);o,n=json.JSONDecoder().raw_decode(p[i:]);p=p[:i]+json.dumps(di(o),ensure_ascii=False)+p[i+n:]
                    ra.append(trjs(p))
                continue
            p=re.sub(r'data-d="([^"]*)"',lambda m:'data-d="'+html.escape(json.dumps(di(json.loads(html.unescape(m[1]))),ensure_ascii=False),quote=True)+'"',p)
            p=re.sub(r'(\b(?:alt|title|placeholder|aria-label|content|label)=")([^"]*)"',lambda m:m[1]+html.escape(tr(html.unescape(m[2])),quote=True)+'"' if not m[2].startswith('http') else m[0],p)
            p=re.sub(r'>([^<>]+)(?=<|$)',lambda m:'>'+html.escape(tr(html.unescape(m[1])),quote=False),p)
            ra.append(p)
        e=''.join(ra);e=TS.sub(r'\1/\2',e)
        e=re.sub(r'(<label[^>]*>)Location(?=\s*<)',r'\1Position',e)
        e=re.sub(r'<b>(\d+) ('+'|'.join(TH[1:])+r') (\d{4})</b>',lambda m:f'<b>{m[1]} {m[2][:3]} {m[3]}</b>',e)
        e=e.replace('<html lang="vi">','<html lang="en" translate="no" class="notranslate">').replace('<meta charset="utf-8">','<meta charset="utf-8"><meta name="google" content="notranslate">',1).replace('content="vi_VN"','content="en_US"').replace('&hl=vi','&hl=en').replace("'name:vi'","'name:en'").replace(f'<link rel="canonical" href="{u}">',f'<link rel="canonical" href="{W}en/{duong}">').replace(f'property="og:url" content="{u}"',f'property="og:url" content="{W}en/{duong}"')
        e=e.replace('<base href="/">','<base href="/en/">');e=re.sub(r'(/img/cs-[a-z-]+)\.jpg',r'\1-en.jpg',e);e=re.sub(r'(data-u="/xem-3d/[^"]*)"',lambda m:m[1]+'&l=en"',e)
        e=e.replace('<meta name="robots"',alt+'<meta name="robots"',1) if '<meta name="robots"' in e else e.replace('</title>','</title>'+alt,1)
        e=e.replace('</header>',nut('/'+duong,'VI','vi','Bản tiếng Việt')+'</header>',1)
        d=f'{G}/site/en/{duong}';os.makedirs(d,exist_ok=True);open(d+'index.html','w',encoding='utf8').write(e)
    print('ban tieng Anh',len(F),'trang; cau thieu',len(thieu))
    for x in sorted(thieu): print('  THIEU:',x)
    # chu Viet con sot
    CHO=re.compile(r'Bản tiếng Việt|^×$|à-ỹ|/đ/g|Tôi là \$\{|Tôi ứng tuyển vị trí|Nhờ gửi giá')
    for f in F:
        e=open(f'{G}/site/en/{f}',encoding='utf8').read();e=re.sub(r'<style.*?</style>','',e,flags=re.S)
        for m in re.finditer(r'''[^"'`<>\n]*[à-ỹÀ-ỸđĐăĂơƠưƯ][^"'`<>\n]*''',e):
            if not CHO.search(m[0].strip()): yield_(f,m[0])
    for k,v in SOT.items(): print('  SOT',v,k[:150])
    return [W+'en/'+f[:-10] for f in F]
SOT={}
def yield_(f,s): SOT.setdefault(s.strip(),f)
