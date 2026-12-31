# Anh bia Facebook TATI Collection: khung 1640x924 (dien thoai thay het), dai giua y 158-765 la phan may tinh hien.
from playwright.sync_api import sync_playwright as P
I='file:///home/claude/tati/site/img/'
S=190 # do nghieng
def pa(x,w): return f'M{x+S} 0H{x+S+w}L{x+w} 924H{x}Z'
R,Y,G='#CC1F30','#FCB248','#00743F'
b='';x=562
for c,w in((R,58),(Y,40),(G,58),(R,24)): b+=f'<path d="{pa(x,w)}" fill="{c}"/>';x+=w+9
h=f'''<meta charset=utf8><style>*{{margin:0}}body{{width:1640px;height:924px;position:relative;overflow:hidden;background:#fff;font-family:Montserrat}}svg{{position:absolute;inset:0}}
.t{{position:absolute;left:72px;top:318px;width:580px}}.t img{{width:560px;display:block}}h1{{font:700 35px/1.4 Montserrat;color:{G};margin-top:42px}}i{{display:block;width:96px;height:5px;background:{Y};margin:26px 0 24px}}
.p{{font:800 34px Montserrat;color:{R}}}.w{{font:500 24px Montserrat;color:#23423a;margin-top:8px}}</style>
<svg viewBox="0 0 1640 924"><defs><clipPath id="a"><path d="M{x+S} 0H1640V924H{x}Z"/></clipPath></defs><image clip-path="url(#a)" href="{I}pho-song.jpg" x="372" y="-1" width="1645" height="926"/>{b}</svg>
<div class="t"><img src="{I}tc-mau.svg"><h1>Bất động sản tuyển chọn<br>tại Đà Nẵng và Hội An</h1><i></i><div class="p">0901 654 999</div><div class="w">tati-collection.com</div></div>'''
open('g.html','w').write(h)
with P() as p:
    q=p.chromium.launch();g=q.new_page(viewport={'width':1640,'height':924},device_scale_factor=2);g.goto('file:///tmp/w/q7/g.html');g.wait_for_timeout(800);g.screenshot(path='o.png')
