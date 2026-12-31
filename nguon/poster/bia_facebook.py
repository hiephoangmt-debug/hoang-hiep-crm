# Anh bia Facebook TATI Collection, ban 4: chu va du an o y 170-480, phan duoi chi la canh pho nen anh dai dien che khong mat gi. 1640x924.
from playwright.sync_api import sync_playwright as P
I='file:///home/claude/tati/site/img/'
K=[('casamia-pho','Casamia Balanca','50% 50%'),('saphia-bien','Sun Saphia','50% 40%'),('fours-toa','FourS Tower','50% 40%'),('cora-tong','Cora Tower','50% 40%'),('hoiana-tong','Hoiana Beach Villas','50% 50%'),('fpt4-tong','FPT Plaza 4','50% 50%')]
k=''.join(f'<div class="k"><i style="background-image:url({I}{a}.jpg);background-position:{p}"></i><b>{n}</b></div>' for a,n,p in K)
h=f'''<meta charset=utf8><style>*{{margin:0;box-sizing:border-box}}body{{width:1640px;height:924px;position:relative;overflow:hidden;background:#fff;font-family:Montserrat}}
.n{{position:absolute;left:-2px;top:196px;width:1645px}}.m{{position:absolute;inset:0;background:linear-gradient(#fff 0 24%,#ffffffe0 38%,#ffffff70 50%,#fff0 60%)}}
.l{{position:absolute;left:470px;top:168px;width:700px}}h1{{position:absolute;left:0;right:0;top:248px;text-align:center;font:italic 600 39px Montserrat;color:#00573a}}
h2{{position:absolute;left:0;right:0;top:301px;text-align:center;font:500 21px Montserrat;color:#00573a}}
.r{{position:absolute;left:84px;right:84px;top:342px;display:flex;gap:18px}}.k{{flex:1;background:#fff;border-radius:12px;padding:6px 6px 0;height:174px;text-align:center;box-shadow:0 10px 26px #0b3b4a40;border-bottom:5px solid #00743F}}.k:nth-child(3n+1){{border-color:#CC1F30}}.k:nth-child(3n+2){{border-color:#FCB248}}
.k i{{display:block;height:125px;border-radius:8px;background-size:cover}}.k b{{display:block;font:600 17.5px/38px Montserrat;color:#00573a;white-space:nowrap}}</style>
<img class="n" src="{I}pho-song.jpg"><div class="m"></div><img class="l" src="{I}tc-mau.svg"><h1>Nhà bên sông, bên biển, bên nhau</h1><h2>Bộ sưu tập bất động sản Đà Nẵng, Hội An</h2><div class="r">{k}</div>'''
open('g4.html','w').write(h)
with P() as p:
    q=p.chromium.launch();g=q.new_page(viewport={'width':1640,'height':924},device_scale_factor=2);g.goto('file:///tmp/w/q7/g4.html');g.wait_for_timeout(900);g.screenshot(path='o4.png')
