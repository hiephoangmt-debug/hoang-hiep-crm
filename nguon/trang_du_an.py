from tin_chungnhan import DA as CNDA
import re
# Tao trang /du-an/<slug>/ tu bai_du_an.py. Goi tu tao.py
import json,os,html
from PIL import Image
E=lambda x:html.escape(str(x),quote=True)
def tao(G,W,ZL,P,TIN,BAI,fonts,css2,footer,DANG,kchat):
    js=open(G+'/nguon/trang-du-an.js',encoding='utf8').read();cs=open(G+'/nguon/trang-du-an.css',encoding='utf8').read()
    I=lambda a,t,c='',lz=1:f'<span class="im {c}"><img src="../../img/{a}.jpg" alt="{E(t)}"{" loading=lazy" if lz else ""}></span>'
    ps=lambda a:''.join(f'<p>{x}</p>' for x in a)
    dl=lambda a:'<dl class="bg">'+''.join(f'<div><dt>{x}</dt><dd>{y}</dd></div>' for x,y in a)+'</dl>'
    def luoi(a,l=''):
        n=len(a);R={1:[12],2:[6]*2,3:[4]*3,4:[6]*4 if l=='cs' else [3]*4,5:[4]*3+[6]*2 if l!='cs' else [6]*2+[4]*3,6:[4]*6,7:[4]*3+[3]*4,8:[3]*8}.get(n,[4]*n)
        return f'<dl class="ts {l}">'+''.join(f'<div class="c{s}"><dt>{x}</dt><dd>{y}</dd></div>' for s,(x,y) in zip(R,a))+'</dl>'
    ATQ={'casamia-balanca':('ca/phong-khach','Phòng khách nhìn ra sông'),'sun-solar':('da/so-ngay','Tòa tháp ban ngày'),'sun-galaxy':('da/gx-tren-cao','Toàn cảnh nhìn từ trên cao'),'s-light-tower':('da/sl-td2','Khu đất nhìn từ trên cao'),'sun-saphia':'da/sa-hb1'}
    def mui(t,a):
        # lich thanh toan: ba mui ten tom tat, duoi la tung lan dong tien mot dong
        R=[];tong=0;m_tr=0;m_t='';HA=lambda s:s[:1].upper()+s[1:]
        for x,y in a:
            m=re.match(r'^(\d+)%(?: x (\d+))?$',x);sl=int(m[2] or 1) if m else 1;pt=int(m[1]) if m else 0
            if not m and (z:=re.match(r'^Đủ (\d+)%$',x)): pt=int(z[1])-tong
            y0,*gh=[s.strip() for s in y.replace('1.330','1330').split(', ')]
            if re.match(r'^Ngày \d+$',y0):
                while gh and gh[0].isdigit(): y0+=', '+gh.pop(0)
            gh=', '.join(gh);kh=[]
            if (z:=re.match(r'^Từ ngày (\d+) đến ngày (\d+)$',y0)): A,B=int(z[1]),int(z[2]);kh=[('n',round(A+(B-A)*i/(sl-1))) for i in range(sl)]
            elif (z:=re.match(r'^Ngày(?: thứ)? (\d+(?:, \d+)*)$',y0)): kh=[('n',int(v)) for v in z[1].split(', ')]
            elif (z:=re.match(r'^(\d+)(?:/(\d{4}))? đến (\d+)/(\d{4})$',y0)):
                n1=int(z[2] or z[4])*12+int(z[1])-1;kh=[('t',f'{(n1+i)%12+1}/{(n1+i)//12}') for i in range(int(z[4])*12+int(z[3])-n1)]
            elif y.startswith('Mỗi ba tháng'): kh=[('m',3*i) for i in range(1,sl+1)];gh=''
            elif y.startswith('Khi ký'): kh=[('m',0)];gh=gh or 'Ký hợp đồng'
            elif re.match(r'^\d+/\d{4}$',y0): kh=[('t',y0)]
            elif re.match(r'^\d+/\d{4}$',gh.split(', ')[0]): kh=[('t',gh.split(', ')[0])];gh=', '.join([y0]+gh.split(', ')[1:])
            else: kh=[('c',y0)]
            if len(kh)!=sl: assert 0,(t,x,y,kh)
            for i,(lo,v) in enumerate(kh):
                tong+=pt;g=gh if i==len(kh)-1 else '';moc=bool(re.search('nhận nhà|bàn giao',(g+' '+(str(v) if lo=='c' else '')).lower()))
                if moc and not m_tr: m_tr=tong;m_t=v if lo=='t' else (g.split('dự kiến ')[-1] if 'dự kiến' in g else '')
                R.append((lo,v,pt,tong,g,moc,x if not m and not pt else ''))
        assert tong==100,(t,tong)
        o=''
        for lo,v,pt,tg,g,moc,chu in R:
            k={'n':f'Ngày {v}','m':'Ngày ký' if v==0 else f'Sau {v} tháng','t':str(v),'c':str(v)}[lo]
            o+=f'<li class="{"moc" if moc else ""}"'+(f' data-n="{v}"' if lo=='n' else f' data-th="{v}"' if lo=='m' else '')+f'><span class="kh1"><b>{k}</b></span><span class="dg"><b>{chu or f"{pt}%"}</b>'+(f'<i data-p="{pt}"></i>' if pt else '')+'</span><span class="gh">'+(f'<em>{HA(g)}</em>' if g else '')+(f'<small>Đã đóng {tg}%</small>' if tg else '')+f'</span><u><s style="width:{tg}%"></s></u></li>'
        tt=''
        if m_tr and m_tr<100: tt=f'<div class="tt3"><p><b>{m_tr}%</b><span>Đóng tới lúc nhận nhà</span></p><p class="moc"><b>Nhận nhà</b><span>{m_t or "Theo hợp đồng"}</span></p><p><b>{100-m_tr}%</b><span>Đóng sau khi nhận nhà</span></p></div>'
        elif m_tr: tt=f'<div class="tt3 hai"><p><b>{len(R)} lần</b><span>Chia nhỏ số tiền phải đóng</span></p><p class="moc"><b>Nhận nhà</b><span>{m_t or "Theo hợp đồng"}</span></p></div>'
        return f'<div><h3>{t}</h3>{tt}<ol class="mt">{o}</ol></div>'
    sz=lambda l:Image.open(f'{G}/site/img/lo/{l}.webp').size
    L4=lambda q,*n:[q+'-'+x if x else '' for x in n]
    LOA={'fours-tower':L4('fours','stu','1pnp','2pn','3pn',''),'sun-saphia':L4('saphia','stu','1pnp','2pn'),'symphony-5':L4('sym','stu','1pn','2pn',''),'s-light-tower':L4('slight','stu','1pnp','2pn',''),'spana-tower':L4('spana','stu','1pnp','2pn','3pn','ph'),'cora-tower':L4('cora','stu','1pnp','2pn','3pn',''),'sun-solar':L4('solar','stu','1pn','1pnp','2pn','3pn'),'fpt-plaza-3':L4('f3','2pn-lon','2pn-nho','2tang')}
    MAU={'casamia-balanca':('Nội thất tham khảo',[('ca-1','Phòng khách nhìn ra sông'),('ca-2','Bếp và bàn ăn'),('ca-3','Phòng ngủ chính'),('ca-4','Phòng ngủ Park Home'),('ca-5','Góc đọc sách Park Home'),('ca-6','Bếp ăn nhà mẫu, ảnh chụp 18/12/2026')]),
     'sun-saphia':('Phối cảnh nội thất căn hộ',[('sa-3','Studio, chỗ ngủ'),('sa-4','Studio, bếp'),('sa-1','Một phòng ngủ cộng, phòng khách'),('sa-2','Một phòng ngủ cộng, phòng ngủ'),('sa-5','Hai phòng ngủ, phòng khách'),('sa-6','Hai phòng ngủ, phòng ngủ chính')]),
     'symphony-5':('Ảnh căn hộ mẫu Sun Symphony',[('sy-5','Studio nhìn từ cửa vào'),('sy-4','Studio, chỗ ngủ'),('sy-6','Studio, bàn trang điểm'),('sy-1','Một phòng ngủ, bàn ăn và bếp'),('sy-3','Một phòng ngủ, phòng khách và ban công'),('sy-2','Một phòng ngủ, phòng ngủ')]),
     'fours-tower':('Phối cảnh 3D từng loại căn',[('fo-stu','Studio'),('fo-1pnp','Một phòng ngủ cộng'),('fo-2pn','Hai phòng ngủ'),('fo-3pn','Ba phòng ngủ')]),
     'spana-tower':('Phối cảnh căn penthouse',[('sp-1','Phòng khách thông tầng'),('sp-2','Nhìn từ tầng lửng'),('sp-3','Ban công hướng đông bắc'),('sp-4','Gợi ý nội thất, hình minh họa')]),
     'the-filmore-da-nang':('Ảnh căn hộ mẫu The Filmore',[('fm-1','Góc làm việc cạnh phòng khách'),('fm-2','Phòng ngủ nhìn ra sông'),('fm-3','Bàn ăn đón nắng'),('fm-4','Phòng tắm ốp đá')]),
     'fpt-plaza-3':('Phối cảnh căn mẫu FPT Plaza 3',[('f3-1','Phòng khách liền bàn ăn'),('f3-2','Bàn ăn cạnh ban công'),('f3-3','Phòng ngủ lớn'),('f3-4','Phòng ngủ nhỏ')]),
     'sun-solar':('Phối cảnh căn hộ và tầm nhìn',[('so-1','Căn hộ nhìn ra thành phố'),('so-2','Ban công nhìn ra cầu sông Hàn'),('so-3','Tầng cao nhìn ra sông Hàn')])}
    TDO={"fpt-plaza-4":[["td-fpt4-1","Công trường nhìn từ quảng trường","07/07/2025, đã chỉnh màu"],["td-fpt4-2","Khu đất, quảng trường và FPT Plaza 1, 2, 3","07/07/2025, đã chỉnh màu"]],"fpt-plaza-3":[["td-fpt3-1","Tòa nhà đang hoàn thiện mặt ngoài","07/07/2025, đã chỉnh màu"],["td-fpt3-2","FPT Plaza 3 giữa khu FPT City","07/07/2025, đã chỉnh màu"]],"casamia-balanca": [["td-casamia-balanca-1", "Clubhouse đã lên đủ hình khối", "18/12/2026"], ["td-casamia-balanca-2", "Clubhouse nhìn từ phía hồ bơi", "18/12/2026"], ["td-casamia-balanca-3", "Dãy nhà vườn phủ cây leo", "18/12/2026"]], "fours-tower": [["td-fours-tower-1", "Thi công sàn tầng 1", "12/2026"], ["td-fours-tower-2", "Khung tòa nhà đang dựng", "12/2026"], ["td-fours-tower-3", "Các khu đất nhìn về Ngũ Hành Sơn", "12/2026"]], "s-light-tower": [["td-s-light-tower-1", "Phần hầm của hai tòa tháp", "11/2026"], ["td-s-light-tower-2", "Công trường nhìn về trung tâm Hải Châu", "11/2026"], ["td-s-light-tower-3", "Công trường nhìn về sông Hàn và Sơn Trà", "11/2026"]], "spana-tower": [["td-spana-dep-1", "Hai tòa tháp cửa ngõ Hòa Xuân", "16/12/2026, đã chỉnh màu"], ["td-spana-dep-2", "Hai tòa tháp bên sông Cẩm Lệ", "11/2026, đã chỉnh màu"], ["td-spana-dep-3", "Tòa tháp nhìn chính diện", "11/2026, đã chỉnh màu"], ["td-spana-tower-4", "Hai tòa tháp và cầu Hòa Xuân", "Ảnh đã chỉnh màu"], ["td-spana-tower-5", "Trục đường giữa hai tòa tháp", "Ảnh đã chỉnh màu"], ["td-spana-tower-6", "Toàn cảnh khu Hòa Xuân ven sông", "Ảnh đã chỉnh màu"]], "sun-solar": [["td-sun-solar-1", "Lễ cất nóc trên mái tòa nhà", "17/12/2026"], ["td-sun-solar-2", "Sân khấu lễ cất nóc", "17/12/2026"]], "symphony-5": [["td-symphony-5-1", "Cẩu tháp và phần móng", "12/2026"], ["td-symphony-5-2", "Cọc và đài móng nhìn gần", "12/2026"], ["td-symphony-5-3", "Toàn cảnh khu đất nhìn từ trên cao", "12/2026"]]}
    GH=json.load(open(G+'/nguon/gioi-han.json',encoding='utf8'))
    GVD={'casamia-balanca':14,'sun-solar':4.5}
    us=[]
    F='Ảnh nền là flycam thật quanh khu đất. Bạn xoay đủ 360 độ, đổi tầng ở cột bên phải rồi bấm vào từng căn để xem loại căn và diện tích.'
    BA={'fours-tower':('3d/fours','fours/?embed=1&t=12','Mặt bằng 3D trên flycam 360',F),'sun-saphia':('3d/saphia','saphia/?embed=1','Mặt bằng 3D trên flycam 360',F),'cora-tower':('3d/cora','mb3d/?p=cora&t=25','Mặt bằng 3D trên flycam 360',F),'s-light-tower':('3d/slight','mb3d/?p=slight','Mặt bằng 3D trên flycam 360',F),'spana-tower':('3d/spana','mb3d/?p=spana','Mặt bằng 3D trên flycam 360',F),
     'symphony-5':('3d/sym2','mb3d/?p=symphony-5','Mặt bằng 3D trên ảnh vệ tinh','Tòa nhà dựng 3D đúng chỗ trên ảnh vệ tinh thật. Bạn xoay đủ 360 độ, đổi tầng rồi bấm vào từng căn để xem loại căn và diện tích.'),
     'casamia-balanca':('3d/casamia','ban-do/?p=casamia','Toàn khu 3D trên ảnh vệ tinh','Đủ 363 lô đặt khớp với khu đất trên ảnh vệ tinh thật. Bạn xoay 360 độ, phóng to rồi bấm vào từng căn để xem mã lô, dòng nhà và diện tích.'),
     'sun-solar':('3d/solar','ban-do/?p=solar','Mặt bằng 3D trên ảnh vệ tinh','Tòa tháp dựng 3D trên đúng lô đất số 9 Lê Duẩn, nhìn từ ảnh vệ tinh thật. Bạn xoay 360 độ, đổi tầng rồi bấm vào từng căn để xem loại căn và diện tích.'),
     'sun-galaxy':('3d/galaxy3','ban-do/?p=galaxy','Vị trí 3D bên sông Hàn','Khối tháp dựng minh họa, đặt đúng khu đất trên ảnh vệ tinh thật để bạn hình dung tầm nhìn ra sông.')}
    KU='https://kuula.co/share/%s&fs=0&vr=0&sd=1&thumbs=%d&chromeless=1&logo=0&info=0'
    VR={'cora-tower':[('Flycam 360 dự án',KU%('h21k4?',0)),('Flycam 360 khu vực',KU%('hwxDZ?',0))],'spana-tower':[('Flycam 360 dự án',KU%('hVKVY?',0))],'s-light-tower':[('Flycam 360 dự án',KU%('collection/7TqX8?',1))]}
    vr=lambda k,u3:'' if k not in VR else '<div class="loc" id="b3t" role="group" aria-label="Chọn kiểu xem"><button type="button" data-u="../../xem-3d/'+u3+'" aria-pressed="true">Chọn căn 3D</button>'+''.join(f'<button type="button" data-u="{E(y)}" aria-pressed="false">{x}</button>' for x,y in VR[k])+'</div>'
    for k,b in BAI.items():
        p=P[k];u=f'{W}du-an/{k}/';us.append(u);lat,lng=p['c'].split(',')
        muc=[('tong-quan','Tổng quan'),('vi-tri','Vị trí'),('tien-ich','Tiện ích')]+([('xem-3d','Xem 3D')] if k in BA else [])+([('mat-bang','Mặt bằng')] if b.get('mb') else [('loai-nha','Mẫu nhà')] if b.get('ten') else [])+([('gioi-han','Penthouse')] if k in GH else [])+([('gia','Giá')] if b.get('gia') else [])+([('chinh-sach','Chính sách')] if b.get('cs') else [])+[('hoi-dap','Hỏi đáp')]
        ld=[{'@context':'https://schema.org','@type':'Article','headline':b['tt'],'description':b['mo'],'image':[f'{W}img/{b["anh"]}.jpg'],'datePublished':DANG,'dateModified':DANG,'inLanguage':'vi','mainEntityOfPage':u,'author':{'@type':'Organization','name':'TATI Collection','url':W},'publisher':{'@type':'Organization','name':'TATI Collection','logo':{'@type':'ImageObject','url':W+'apple-touch-icon.png'}},
          'about':{'@type':'Residence','name':p['n'],'description':b['tq'][0],'url':u,'image':f'{W}img/{b["anh"]}.jpg','address':{'@type':'PostalAddress','streetAddress':p['l'],'addressLocality':'Đà Nẵng','addressCountry':'VN'},'geo':{'@type':'GeoCoordinates','latitude':float(lat),'longitude':float(lng)},'amenityFeature':[{'@type':'LocationFeatureSpecification','name':x,'value':True} for x,_ in b['noi']]}},
         {'@context':'https://schema.org','@type':'BreadcrumbList','itemListElement':[{'@type':'ListItem','position':1,'name':'Trang chủ','item':W},{'@type':'ListItem','position':2,'name':p['n'],'item':u}]},
         {'@context':'https://schema.org','@type':'FAQPage','mainEntity':[{'@type':'Question','name':x,'acceptedAnswer':{'@type':'Answer','text':y}} for x,y in b['q']]}]
        q=ATQ.get(k,b['hinh'][0][0]);hinh=b['hinh'] if isinstance(q,tuple) else [h for h in b['hinh'] if h[0]!=q];tqa=q if isinstance(q,tuple) else next((h[0],h[1]) for h in b['hinh'] if h[0]==q)
        H=[f'<section class="bia"><img src="../../img/{b["anh"]}.jpg" alt="{E(p["n"]+", "+p["l"])}"><div><h1>{p["n"]}</h1><p>{b["cau"]}</p></div></section>',
         '<div class="so">'+''.join(f'<div><b>{x}</b><span>{y}</span></div>' for x,y in b['so'])+'</div>',
         f'<section class="kh" id="tong-quan"><div class="tq">{I(tqa[0],tqa[1]+", "+p["n"])}<div class="tqc"><h2>Tổng quan {p["n"]}</h2><div class="doc">{ps(b["tq"])}</div></div></div>{luoi(b["bang"])}</section>',
         f'<section class="kh nhat" id="vi-tri"><h2>Vị trí {p["n"]}</h2><div class="doc">{ps(b["vt"])}</div>'+(I(*b['anh_vt'],'rong') if b.get('anh_vt') else '')+luoi(b['gan'],'kc')+f'<iframe title="Bản đồ {E(p["n"])}" src="https://maps.google.com/maps?q={p["c"]}&t=h&z=17&hl=vi&output=embed" loading="lazy"></iframe></section>',
         f'<section class="kh" id="tien-ich"><h2>Tiện ích trong và quanh khu</h2><div class="ti">'+''.join(f'<div><h3>{x}</h3><p>{y}</p></div>' for x,y in b['noi'])+'</div>'+(f'<h3 class="phu">Ra khỏi cổng</h3><ul class="ds">'+''.join(f'<li>{x}</li>' for x in b['ngoai'])+'</ul>' if b.get('ngoai') else '')+'<div class="ha h'+str(len(hinh))+'">'+''.join(f'<figure>{I(a,t+", "+p["n"])}<figcaption>{t}<small>{g}</small></figcaption></figure>' for a,t,g in hinh)+'</div></section>']
        kb=''
        if k in BA:
            a,u3,t3,g3=BA[k]
            H.append(f'<section class="kh" id="xem-3d"><h2>{t3}</h2><div class="doc"><p>{g3}</p></div>{vr(k,u3)}<div class="b3" id="b3" data-u="../../xem-3d/{u3}"><button type="button" class="b3m"><img src="../../img/{a}.jpg" alt="{E(t3+" "+p["n"])}" loading="lazy"><span class="btn f">Mở bản 3D</span></button></div></section>')
        if b.get('mb')=='casamia':
            lo=open(G+'/nguon/lo-casamia.json',encoding='utf8').read();d=json.loads(lo)
            H.append(f'''<section class="kh nhat" id="mat-bang"><h2>Chọn lô trên mặt bằng</h2><p class="dan">Bấm vào từng lô để xem mã lô và diện tích. Có đủ {len(d["z"])} lô.</p>
<div class="loc" id="loc" role="group" aria-label="Lọc theo dòng nhà"><button type="button" data-t="-1" aria-pressed="true">Tất cả</button>{"".join(f'<button type="button" data-t="{i}" aria-pressed="false"><i class="m{i}"></i>{t}</button>' for i,t in enumerate(d["T"]))}</div>
<div class="sd"><div class="sdk"><svg id="sd" viewBox="0 0 2699 2061" role="img" aria-label="Sơ đồ lô {E(p["n"])}"><image href="../../img/ca/so-do.webp" width="2699" height="2061"/><g id="lg"></g></svg><div class="zz"><button type="button" id="zc" aria-label="Phóng to">+</button><button type="button" id="zt" aria-label="Thu nhỏ">−</button><button type="button" id="zv" aria-label="Xem toàn khu">⤢</button></div></div>
<div class="lb"><div class="lc"><label>Dãy<select id="sday"></select></label><label>Lô<select id="slo"></select></label></div><div id="lt" aria-live="polite"><p>Chưa chọn lô nào. Bấm vào sơ đồ hoặc chọn dãy và lô ở trên.</p></div></div></div>
<p class="nt">Sơ đồ và diện tích theo tài liệu chủ đầu tư, mang tính tham khảo. Trang này không thể hiện lô nào còn hay đã bán, bạn hỏi trực tiếp để biết.</p></section>''')
            kb=f'const LO={lo};'
        elif b.get('mb'):
            T=[dict(t=t,i=f'../../img/{i}.webp',w=Image.open(f'{G}/site/img/{i}.webp').size[0],h=Image.open(f'{G}/site/img/{i}.webp').size[1],n=n) for t,i,n in b['mb']]
            H.append(f'''<section class="kh nhat" id="mat-bang"><h2>Chọn căn trên mặt bằng</h2><p class="dan">Chọn tầng, phóng to để đọc số căn và diện tích ghi trên bản vẽ.</p>
<div class="loc" id="tang" role="group" aria-label="Chọn tầng">{"".join(f'<button type="button" data-i="{i}" aria-pressed="{"true" if i==0 else "false"}">{x["t"]}</button>' for i,x in enumerate(T))}</div>
<div class="sd"><div class="sdk trang"><svg id="sd" viewBox="0 0 {T[0]["w"]} {T[0]["h"]}" role="img" aria-label="Mặt bằng {E(p["n"])}"><image id="mbi" href="{T[0]["i"]}" width="{T[0]["w"]}" height="{T[0]["h"]}"/></svg><div class="zz"><button type="button" id="zc" aria-label="Phóng to">+</button><button type="button" id="zt" aria-label="Thu nhỏ">−</button><button type="button" id="zv" aria-label="Xem cả tầng">⤢</button></div></div>
<div class="lb"><div id="lt"><div class="ma nho" id="tt">{T[0]["t"]}</div><p class="lo1" id="tn">{T[0]["n"]}</p><label class="scan">Căn bạn quan tâm<input id="can" maxlength="30" placeholder="Ví dụ: căn 12" autocomplete="off"></label><div id="dkt"></div></div></div></div>
<p class="nt">Bản vẽ của chủ đầu tư, thông số mang tính tương đối. Trang này không thể hiện căn nào còn hay đã bán.</p></section>''')
            kb=f'const TG={json.dumps(T,ensure_ascii=False)};'
        H.append('<section class="kh" id="loai-nha"><h2>'+(b.get('ten') or ('Các dòng nhà' if b.get('mb')=='casamia' else 'Các loại căn'))+'</h2><div class="ln">'+''.join('<article>'+(f'<button type="button" class="lo" data-lo="../../img/lo/{l}.webp" aria-label="{E("Phóng to layout "+x)}"><img src="../../img/lo/{l}.webp" alt="{E("Layout "+x+", "+p["n"])}" loading="lazy" width="{sz(l)[0]}" height="{sz(l)[1]}"></button>' if (l:=(LOA.get(k,[])+['']*9)[i]) else '')+f'<div><h3>{x}</h3><p class="sl">{y}</p><p class="dt">{z}</p><p>{t}</p></div></article>' for i,(x,y,z,t) in enumerate(b['loai']))+'</div>'+('<p class="nt">Layout theo bản vẽ chủ đầu tư, bấm vào hình để phóng to. Mỗi tầng có thể khác đôi chút.</p>' if k in LOA else '')+(f'<h3 class="phu">{MAU[k][0]}</h3><div class="cm c{len(MAU[k][1])}">'+''.join(f'<figure><button type="button" class="im" data-lo="../../img/lo/mau-{a}.webp" aria-label="{E("Phóng to ảnh "+c)}"><img src="../../img/lo/mau-{a}.webp" alt="{E(c+", "+p["n"])}" loading="lazy"></button><figcaption>{c}</figcaption></figure>' for a,c in MAU[k][1])+'</div>' if k in MAU else '')+'</section>')
        if k in GH:
            f4=lambda L,c,nen='':f'<div class="cm {c}">'+''.join(f'<figure><button type="button" class="{nen or "im"}" data-lo="../../img/lo/{a}.webp" aria-label="{E("Phóng to ảnh "+c1)}"><img src="../../img/lo/{a}.webp" alt="{E(c1+", "+p["n"])}" loading="lazy" width="{sz(a)[0]}" height="{sz(a)[1]}"></button><figcaption>{c1}</figcaption></figure>' for a,c1 in L)+'</div>'
            kh=lambda t,v:f'<div class="ghk"><h3 class="phu">{t}</h3><div class="doc"><p>{v[0]}</p></div>{luoi(v[1])}'+(f4(v[3],'') if len(v)>3 and v[3] else '')+f4(v[2],'c2','bvm')+'</div>'
            H.append(f'<section class="kh nhat" id="gioi-han"><h2>Penthouse và shophouse khối đế</h2>{kh("Penthouse",GH[k]["ph"])}{kh("Shophouse khối đế",GH[k]["sh"])}<p class="nt">Theo mặt bằng của chủ đầu tư, thông số mang tính tương đối. Bấm vào bản vẽ để phóng to đọc mã căn. Giá từng căn thay đổi theo đợt, bạn nhắn để nhận bảng mới nhất.</p><div class="row"><a class="btn f" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo nhận bảng giá</a><a class="btn" href="tel:0901654999">Gọi 0901 654 999</a></div></section>')
        if b.get('gia'): H.append(f'<section class="kh nhat" id="gia"><h2>Giá {p["n"]} tham khảo</h2><p class="dan">{b["gia_t"]}</p>{luoi(b['gia'],'gi')}<p class="nt">{b["gia_n"]}</p><div class="row"><a class="btn f" href="tel:0901654999">Gọi hỏi giá hôm nay</a><a class="btn" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo</a></div></section>')
        if b.get('cs'):
            h=f'<section class="kh" id="chinh-sach"><h2>Chính sách và lịch thanh toán</h2>{luoi(b['cs'],'cs')}<p class="nt">{b["cs_n"]}</p>'
            if b.get('lich'):
                L=b['lich'];cot=mui;co_ngay=any(' data-' in cot('',y) for x in L for y in x[1:] if y);co_th=any(re.search(' data-(n|th)=',cot('',y)) for x in L for y in x[1:] if y)
                h+=f'<div class="nky"><label>Giá nhà ví dụ (tỷ đồng)<input type="number" id="gnha" min="0.5" max="200" step="0.1" value="{GVD.get(k,3)}" inputmode="decimal"></label>'+(f'<label{"" if co_th else chr(32)+chr(115)+"tyle=display:none"}>Ngày ký dự kiến của bạn<input type="date" id="nky"></label>' if co_ngay else '')+'</div>'+('<div class="loc" id="lich"'+(' hidden' if len(L)<2 else '')+'>')+''.join(f'<button type="button" data-i="{i}" aria-pressed="{"true" if i==0 else "false"}">{x[0]}</button>' for i,x in enumerate(L))+'</div>'+''.join(f'<div class="lh"{" hidden" if i else ""}>{cot("Không vay" if len(x)>2 and x[2] else x[0],x[1])}{cot("Vay ngân hàng",x[2]) if len(x)>2 and x[2] else ""}</div>' for i,x in enumerate(L))+f'<p class="nt">{b["lich_n"]}</p><p class="nt">Số tiền tính theo giá ví dụ bạn nhập, chưa gồm chiết khấu, thuế và phí bảo trì.</p>'
            H.append(h+'</section>')
        H.append(f'<section class="kh nhat" id="phap-ly"><h2>Pháp lý</h2><div class="doc">{ps(b["pl"])}</div>'+(f'<div class="cnd"><button type="button" class="im" data-lo="../../img/chung-nhan-{CNDA[k][0]}.jpg" aria-label="{CNDA[k][2]}"><img src="../../img/chung-nhan-{CNDA[k][0]}.jpg" alt="{CNDA[k][2]}" loading="lazy"></button><p>{CNDA[k][1]}</p></div>' if k in CNDA else '')+'</section>')
        H.append(f'<section class="kh" id="tien-do"><h2>Tiến độ {p["n"]}</h2><div class="doc">{ps(b["td"])}</div>'+(f'<div class="cm c{len(TDO[k])}">'+''.join(f'<figure><button type="button" class="im" data-lo="../../img/lo/{a}.webp" aria-label="{E("Phóng to ảnh "+c)}"><img src="../../img/lo/{a}.webp" alt="{E(c+", "+p["n"])}" loading="lazy"></button><figcaption>{c}<small>{d}</small></figcaption></figure>' for a,c,d in TDO[k])+'</div>' if k in TDO else '')+'</section>')
        H.append(f'<section class="kh" id="ly-do"><h2>Năm lý do nên chọn {p["n"]}</h2><ol class="ldo">'+''.join(f'<li><h3>{x}</h3><p>{y}</p></li>' for x,y in b['ld'])+'</ol>'+(f'<div class="cn"><h3>Nên biết trước khi chọn</h3><ul>'+''.join(f'<li>{x}</li>' for x in b['can'])+'</ul></div>' if b.get('can') else '')+'</section>')
        tn=[t for t in TIN if t['da']==k]
        if tn: H.append(f'<section class="kh nhat" id="tin"><h2>Tin về {p["n"]}</h2>'+''.join(f'<a class="tl" href="../../tin-tuc/{t["s"]}/">{I(t["a"],t["alt"])}<span><time>{t["ng"]}</time><b>{t["t"]}</b><i>Đọc bài</i></span></a>' for t in tn)+'</section>')
        H.append(f'<section class="kh" id="hoi-dap"><h2>Hỏi nhanh về {p["n"]}</h2><div class="hd">'+''.join(f'<details{" open" if i==0 else ""}><summary>{x}</summary><p>{y}</p></details>' for i,(x,y) in enumerate(b['q']))+f'</div><p class="nt">Nguồn: {b["n"]} Cập nhật ngày {b.get("cap","25/12/2026")}. Thông tin để tham khảo, không thay cho tài liệu và hợp đồng của chủ đầu tư.</p></section>')
        H.append(f'<section class="ct" id="lien-he"><img src="../../img/{b.get("anh2",b["anh"])}.jpg" alt="" loading="lazy"><div><h2>Hẹn đi xem {p["n"]}</h2><p>Bạn chọn ngày, chúng tôi đưa đi xem tận nơi.</p><a class="tel" href="tel:0901654999">0901 654 999</a><div id="dkc"></div></div></section>')
        doc=f'''<!DOCTYPE html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{E(b['tt'])} | TATI Collection</title><meta name="description" content="{E(b['mo'])}"><link rel="canonical" href="{u}"><meta name="robots" content="index,follow,max-image-preview:large"><link rel="icon" href="../../favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="../../apple-touch-icon.png"><meta name="theme-color" content="#2CA095"><meta property="og:type" content="article"><meta property="og:site_name" content="TATI Collection"><meta property="og:url" content="{u}"><meta property="og:title" content="{E(b['tt'])}"><meta property="og:description" content="{E(b['mo'])}"><meta property="og:image" content="{W}img/{b['anh']}.jpg"><meta property="og:locale" content="vi_VN"><meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">{json.dumps(ld,ensure_ascii=False)}</script><style>{fonts}{css2}{cs}</style></head><body class="tda">
<header id="hd" class="on"><a class="lk" href="../../"><img src="../../img/tati-ngang.svg" alt="TATI Collection"></a><div class="nd">{"".join(f'<a href="#{a}">{t}</a>' for a,t in muc)}<a href="#lien-he">Liên hệ</a></div></header>
<main>{"".join(H)}</main>{footer}<script>const ZL="{ZL}",TDA="{E(p['n'])}",DAK="{k}";{kb}{js}</script>{kchat(k)}<script src="../../thu-vien/luot.js" defer></script></body></html>'''
        d=f'{G}/site/du-an/{k}';os.makedirs(d,exist_ok=True);open(d+'/index.html','w',encoding='utf8').write(doc)
    return us
