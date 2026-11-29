import json,re,math
exec(open('script2.py').read())
T=json.load(open('timing.json'))
D=json.loads(open('data.js').read()[len('window.DATA='):-1])
PROT="Đà Nẵng|Việt Nam|bất động sản|Liên Chiểu|Thuận Phước|Chu Lai|Trung ương|động lực|con số|cụ thể|thị trường|kinh tế|tăng trưởng|thương mại|tự do|tài chính|quốc tế|công nghiệp|bứt phá|hợp nhất|phía Bắc|phía Nam|thành phố|diện tích|chất lượng|lưu trú|giáo dục|làng đại học|sinh viên|công nghệ|thí nghiệm|bán dẫn|khởi công|vận hành|dự kiến|bến cảng|tổng vốn|dài hạn|quy hoạch|tầm nhìn|quy mô|tuy nhiên|tăng giá|phát triển|phân hóa|đáng chú ý|nhà ở|việc làm|khách sạn|căn hộ|dịch vụ|kinh doanh|thực chất|kho vận|hạ tầng|quan tâm|bình luận|du lịch|cảng biển|dân số|điểm qua|triển vọng|hàng đầu|cả nước|lượt khách|trực thuộc|lớn nhất|dự án|trung tâm|tăng tốc|thứ nhất|thứ hai|thứ ba|thứ tư|thứ năm|thứ sáu|thứ bảy|thứ tám|cao hơn|khu kinh tế|cầu Thuận Phước|phòng thí nghiệm".split('|')
key=lambda t:re.sub(r'[^\w]','',t.lower())
PROT=sorted([[key(x) for x in p.split()] for p in PROT],key=lambda p:-len(p))
caps=[]
for s in T:
    W=s['words']; wi=0; units=[]
    for g in S[s['id']]:
        if isinstance(g,str):
            toks=g.split(); j=0
            while j<len(toks):
                kt=[key(x) for x in toks[j:j+4]]; m=1
                for p in PROT:
                    if kt[:len(p)]==p and not any(re.search(r'[.,:?!]$',x) for x in toks[j:j+len(p)-1]): m=len(p);break
                units.append(dict(d=' '.join(toks[j:j+m]),n=m,i=wi)); wi+=m; j+=m
        else:
            n=len(g[0].split()); units.append(dict(d=g[1],n=n,i=wi)); wi+=n
    assert wi==len(W)
    ph=[];cur=[]
    for u in units:
        cur.append(u)
        if re.search(r'[.:?!,]$',u['d']): ph.append(cur);cur=[]
    if cur: ph.append(cur)
    wc=lambda p:sum(len(u['d'].split()) for u in p)
    mg=[]
    for p in ph:
        if mg and (wc(mg[-1])<=3 or wc(p)<=2) and wc(mg[-1])+wc(p)<=7 and not re.search(r'[.?!]$',mg[-1][-1]['d']): mg[-1]=mg[-1]+p
        elif mg and wc(mg[-1])<=2 and wc(mg[-1])+wc(p)<=7: mg[-1]=mg[-1]+p
        else: mg.append(p)
    for p in mg:
        tot=wc(p); k=max(1,math.ceil(tot/7)); tgt=tot/k
        parts=[];c=[];acc=0
        for u in p:
            x=len(u['d'].split())
            if c and acc+x>tgt*(len(parts)+1)+0.6 and len(parts)<k-1: parts.append(c);c=[]
            c.append(u);acc+=x
        parts.append(c)
        for c in parts:
            a=c[0]['i']; b=c[-1]['i']+c[-1]['n']-1
            caps.append(dict(t0=round(s['start']+W[a]['start'],3),t1=round(s['start']+W[b]['end']+.15,3),ws=[dict(w=u['d'],t=round(s['start']+W[u['i']]['start'],3)) for u in c]))
D['caps']=caps
open('data.js','w').write('window.DATA='+json.dumps(D,ensure_ascii=False)+';')
for c in caps: print(round(c['t0'],1),' | '.join(x['w'] for x in c['ws']))
