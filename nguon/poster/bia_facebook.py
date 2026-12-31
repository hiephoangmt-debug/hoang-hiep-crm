# Anh bia Facebook TATI Collection theo dung khung trang chu: Song tron Da Nang, anh Cau Rong, bon o nghieng. 1640x924, chu va o nam y 165-560.
from playwright.sync_api import sync_playwright as P
I='file:///home/claude/tati/site/img/';F='file:///home/claude/tati/site/font/'
ff=''.join(f'@font-face{{font-family:Rong;font-weight:100 900;font-stretch:62% 125%;src:url({F}a-{a}.woff2)}}' if 0 else f'@font-face{{font-family:Rong;font-weight:100 900;font-stretch:62% 125%;src:url({F}a-{a}.woff2);unicode-range:{u}}}' for a,u in (('v','U+0102-0103,U+0110-0111,U+0300-0303,U+1EA0-1EF9'),('l','U+0000-00FF')))
K=[('casamia-pho','Casamia Balanca',84,186,'50%'),('fours-toa','FourS Tower',46,366,'40%'),('saphia-bien','Sun Saphia',1286,186,'35%'),('hoiana-tong','Hoiana Beach Villas',1248,366,'50%')]
W,H,S=310,162,38
s=''
for i,(a,n,x,y,p) in enumerate(K):
    q=f'{x+S},{y} {x+W},{y} {x+W-S},{y+H} {x},{y+H}'
    asp={'casamia-pho':1049/589,'fours-toa':1253/706,'saphia-bien':1253/700,'hoiana-tong':1800/1013}[a];w=W+4;h0=w/asp;oy=(h0-H)*float(p[:-1])/100
    s+=f'<clipPath id="c{i}"><polygon points="{q}"/></clipPath><g filter="url(#b)"><polygon points="{q}" fill="#fff"/></g><g clip-path="url(#c{i})"><image href="{I}{a}.jpg" x="{x-2}" y="{y-oy:.0f}" width="{w}" height="{h0:.0f}"/><rect x="{x}" y="{y+H-62}" width="{W}" height="62" fill="url(#t)"/></g><polygon points="{q}" fill="none" stroke="#fff" stroke-width="5"/><text x="{x+W/2-14}" y="{y+H-17}" text-anchor="middle" style="font:italic 600 20px Montserrat" fill="#fff">{n}</text>'
h=f'''<meta charset=utf8><style>{ff}*{{margin:0;box-sizing:border-box}}body{{width:1640px;height:924px;position:relative;overflow:hidden;background:#fff;font-family:Montserrat;text-align:center}}
.n{{position:absolute;left:0;top:140px;width:1640px}}.m{{position:absolute;inset:0;background:linear-gradient(#fff 0 17%,#ffffffd9 34%,#ffffff8c 50%,#fff0 64%)}}svg{{position:absolute;inset:0}}
.t>*{{position:absolute;left:0;right:0}}.l{{width:400px;top:168px;left:620px!important;right:auto!important}}
.a{{top:219px;font:400 27px Montserrat;letter-spacing:.42em;text-indent:.42em;color:#00573a}}.b{{top:244px;padding-top:44px;font:800 128px/1.22 Rong;font-stretch:125%;letter-spacing:-.01em;background:linear-gradient(#009653,#005a31);-webkit-background-clip:text;color:transparent}}
.c{{top:442px;font:italic 600 41px Montserrat;color:#CC1F30}}.d{{top:503px;font:500 22px Montserrat;color:#0d3b2c}}</style>
<img class="n" src="{I}da-nang-lon.jpg"><div class="m"></div>
<svg viewBox="0 0 1640 924"><defs><linearGradient id="t" x2="0" y2="1"><stop offset="0" stop-color="#004527" stop-opacity="0"/><stop offset="1" stop-color="#004527" stop-opacity=".85"/></linearGradient><filter id="b" x="-20%" y="-20%" width="140%" height="150%"><feDropShadow dx="0" dy="9" stdDeviation="10" flood-color="#0b3b4a" flood-opacity=".28"/></filter></defs>{s}</svg>
<div class="t"><img class="l" src="{I}tc-mau.svg"><div class="a">SỐNG TRỌN</div><div class="b">ĐÀ NẴNG</div><div class="c">bên sông, bên biển và giữa phố</div><div class="d">Bộ sưu tập nhà ở tuyển chọn tại Đà Nẵng và Hội An</div></div>'''
open('g5.html','w').write(h)
with P() as p:
    q=p.chromium.launch();g=q.new_page(viewport={'width':1640,'height':924},device_scale_factor=2);g.goto('file:///tmp/w/q7/g5.html');g.wait_for_timeout(1200);g.screenshot(path='o5.png')
