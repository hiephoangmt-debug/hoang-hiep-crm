# Anh bia Facebook TATI Collection, ban 2: canh song Han + hang anh nho du an. 1640x924, phan may tinh hien y 158-765.
from playwright.sync_api import sync_playwright as P
I='file:///home/claude/tati/site/img/'
K=[('casamia-pho','Casamia Balanca','50% 50%'),('saphia-bien','Sun Saphia','50% 40%'),('fours-toa','FourS Tower','50% 40%'),('cora-tong','Cora Tower','50% 40%'),('hoiana-tong','Hoiana Beach Villas','50% 50%'),('fpt4-tong','FPT Plaza 4','50% 50%')]
k=''.join(f'<div class="k"><i style="background-image:url({I}{a}.jpg);background-position:{p}"></i><b>{n}</b></div>' for a,n,p in K)
D='M0 560 C 380 500 700 500 980 540 S 1460 590 1640 540'
C='M640 -10 C 760 170 770 380 660 600'
h=f'''<meta charset=utf8><style>*{{margin:0;box-sizing:border-box}}body{{width:1640px;height:924px;position:relative;overflow:hidden;background:#fff;font-family:Montserrat}}svg{{position:absolute;inset:0}}
.t{{position:absolute;left:64px;top:206px}}.t img{{width:560px;display:block}}h1{{font:600 33px/1.42 Montserrat;color:#00573a;margin-top:34px}}
.r{{position:absolute;left:62px;right:62px;top:468px;display:flex;gap:20px}}.k{{flex:1;text-align:center}}.k i{{display:block;height:146px;border-radius:14px;border:3px solid #fff;outline:2px solid #FCB248;background-size:cover;box-shadow:0 12px 26px #00251a73}}.k b{{display:block;font:600 19px Montserrat;color:#fff;margin-top:18px;white-space:nowrap}}
.p{{position:absolute;left:0;right:0;top:700px;text-align:center;font:500 22px Montserrat;color:#fff}}.p b{{font:700 27px Montserrat;color:#FCB248;margin:0 14px}}</style>
<svg viewBox="0 0 1640 924"><defs><clipPath id="a"><path d="{C}H1640V-10Z"/></clipPath><linearGradient id="g" x2="0" y2="1"><stop offset="0" stop-color="#00743F"/><stop offset="1" stop-color="#004f2c"/></linearGradient></defs>
<g clip-path="url(#a)"><image href="{I}pho-song.jpg" x="520" y="-50" width="1130" height="636"/></g><path d="{C}" fill="none" stroke="#FCB248" stroke-width="5"/>
<path d="{D}V924H0Z" fill="url(#g)"/><path d="{D}" fill="none" stroke="#FCB248" stroke-width="5"/></svg>
<div class="t"><img src="{I}tc-mau.svg"><h1>Bất động sản tuyển chọn<br>tại Đà Nẵng và Hội An</h1></div><div class="r">{k}</div><div class="p"><b>0901 654 999</b>tati-collection.com</div>'''
open('g2.html','w').write(h)
with P() as p:
    q=p.chromium.launch();g=q.new_page(viewport={'width':1640,'height':924},device_scale_factor=2);g.goto('file:///tmp/w/q7/g2.html');g.wait_for_timeout(900);g.screenshot(path='o2.png')
