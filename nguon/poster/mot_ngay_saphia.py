# Mau 5: mot canh lon + ba khung nho so le. Kho 4:5, xuat gap doi.
import sys
from playwright.sync_api import sync_playwright as P
I='file:///home/claude/tati/site/img/';N='file:///tmp/w/q6/nen.jpg'
K=[('saphia-ho-boi.jpg','Sáng','bơi một vòng',664,120,'50% 60%'),('saphia-khach.jpg','Trưa','cơm nhà mình nấu',634,524,'40% 62%'),('saphia-ngu.jpg','Tối','ngủ một giấc tròn',664,928,'50% 70%')]
k=''.join(f'<div class="k" style="left:{x}px;top:{y}px"><i style="background-image:url({I}{a});background-position:{p}"></i><p><b>{t}</b>{c}</p></div>' for a,t,c,x,y,p in K)
C='M0 392 C 260 330 520 330 760 400 S 1080 470 1200 420'
h=f'''<meta charset=utf8><style>*{{margin:0;box-sizing:border-box}}body{{width:1200px;height:1500px;position:relative;overflow:hidden;font-family:Montserrat;color:#fff;background:#0f655d}}
svg{{position:absolute;inset:0}}.k{{position:absolute;width:476px;height:366px;border:3px solid #FCB248;border-radius:22px;overflow:hidden;background:#0c5a53;box-shadow:0 16px 36px #0326226b}}
.k i{{display:block;height:296px;background-size:cover}}.k p{{height:64px;display:flex;align-items:center;justify-content:center;gap:12px;font:500 25px Montserrat}}.k b{{font:italic 800 30px Montserrat;color:#FCB248}}
.t{{position:absolute;left:64px;top:160px;width:560px}}.t small{{font:500 32px Montserrat;display:block}}.t h1{{font:800 78px/1.08 Montserrat;margin-top:8px;letter-spacing:-1px;white-space:nowrap}}
.c{{position:absolute;left:0;right:0;bottom:0;height:88px;background:#0c5a53;border-top:3px solid #FCB248;display:flex;align-items:center;justify-content:space-between;padding:0 64px;font:500 23px Montserrat}}.c b{{font:800 30px Montserrat;color:#FCB248}}</style>
<svg viewBox="0 0 1200 1500"><defs><clipPath id="a"><path d="{C}V1500H0Z"/></clipPath></defs>
<image href="{I}van-nuoc.webp" width="1400" height="700" x="-100" opacity=".5" preserveAspectRatio="xMidYMid slice"/>
<g clip-path="url(#a)"><image href="{N}" x="-742" y="327" width="1942" height="1085"/></g><path d="{C}" fill="none" stroke="#FCB248" stroke-width="3"/></svg>
<img src="{I}tc-trang.svg" style="position:absolute;left:64px;top:56px;height:32px">
<div class="t"><small>Một ngày thong thả ở</small><h1>Sun Saphia</h1></div>{k}
<div class="c"><span>Sun Saphia Residence, Đà Nẵng. Hình phối cảnh.</span><b>0901 654 999</b></div>'''
open('/tmp/w/q6/g.html','w').write(h)
with P() as p:
    b=p.chromium.launch();g=b.new_page(viewport={'width':1200,'height':1500},device_scale_factor=2);g.goto('file:///tmp/w/q6/g.html');g.wait_for_timeout(900);g.screenshot(path='/tmp/w/q6/o.png')
