from math import sin,cos,radians as R
from playwright.sync_api import sync_playwright as P
I='file:///home/claude/tati/site/img/'
cx,cy=600,960
def p(r,a): return f'{cx+r*cos(R(a)):.1f} {cy-r*sin(R(a)):.1f}'
W=[('13','dự án','tuyển chọn','cora-tong.jpg',560,.69,.5,345,14,-26),
('06','danh hiệu','được trao tặng','vinh-danh-but-pha-2025-cup.jpg',595,.47,.5,490,-10,-20),
('2017','khởi đầu','tại Đà Nẵng','pho-song.jpg',630,.66,.5,370,0,-40),
('08','chứng nhận','phân phối','chung-nhan-sun-saphia.jpg',595,.5,.5,315,2,-28),
('01','người theo bạn','tới khi nhận nhà','casamia-pho.jpg',560,.4,.42,430,20,-40)]
ASP={'cora-tong.jpg':16/9,'vinh-danh-but-pha-2025-cup.jpg':1,'pho-song.jpg':2200/1238,'chung-nhan-sun-saphia.jpg':1200/1240,'casamia-pho.jpg':1049/589}
s='';ri=212
for i,(n,a,b,im,ro,fx,fy,h,ex,ey) in enumerate(W):
    a1=180-i*36-1.1; a2=180-(i+1)*36+1.1; m=(a1+a2)/2
    d=f'M{p(ri,a1)}L{p(ro,a1)}A{ro} {ro} 0 0 1 {p(ro,a2)}L{p(ri,a2)}A{ri} {ri} 0 0 0 {p(ri,a1)}Z'
    rm=ro-125; mx=cx+rm*cos(R(m))+ex; my=cy-rm*sin(R(m))+ey+20; w=h*ASP[im]
    tr=335 if i in(0,4) else 338
    if i==2: tr=325
    tx=cx+tr*cos(R(m)); ty=cy-tr*sin(R(m))+(6 if i in(0,4) else 8)
    s+=f'<clipPath id="c{i}"><path d="{d}"/></clipPath><g clip-path="url(#c{i})"><image href="{I}{im}" x="{mx-w*fx:.0f}" y="{my-h*fy:.0f}" width="{w:.0f}" height="{h}" preserveAspectRatio="none"/><circle cx="{cx}" cy="{cy}" r="640" fill="url(#mo)"/></g><path d="{d}" fill="none" stroke="#FCB248" stroke-width="2.5"/>'
    s+=f'<g text-anchor="middle" fill="#fff"><text x="{tx:.0f}" y="{ty-8:.0f}" class="n">{n}</text><text x="{tx:.0f}" y="{ty+24:.0f}" class="c">{a}</text><text x="{tx:.0f}" y="{ty+52:.0f}" class="c">{b}</text></g>'
h=f'''<meta charset=utf8><style>body{{margin:0}}.n{{font:800 52px Montserrat;fill:#FCB248}}.c{{font:600 22px Montserrat}}text{{font-family:Montserrat}}</style>
<svg width="1200" height="1500" viewBox="0 0 1200 1500"><defs>
<radialGradient id="mo" gradientUnits="userSpaceOnUse" cx="{cx}" cy="{cy}" r="640"><stop offset=".6" stop-color="#05423d" stop-opacity=".97"/><stop offset=".66" stop-color="#05423d" stop-opacity=".8"/><stop offset=".76" stop-color="#05423d" stop-opacity="0"/></radialGradient>
<linearGradient id="d" x2="0" y2="1"><stop offset="0" stop-color="#0c5a53"/><stop offset="1" stop-color="#14776e"/></linearGradient>
<linearGradient id="v" x2="0" y2="1"><stop offset="0" stop-color="#ffd58c"/><stop offset=".55" stop-color="#FCB248"/><stop offset="1" stop-color="#e58f1e"/></linearGradient></defs>
<rect width="1200" height="1500" fill="url(#d)"/><image href="{I}van-nuoc.webp" width="1400" height="1000" x="-100" opacity=".55" preserveAspectRatio="xMidYMid slice"/>
<image href="{I}tc-trang.svg" x="400" y="56" width="400" height="39"/>
<text x="600" y="190" text-anchor="middle" style="font:600 32px Montserrat" fill="#fff">Chín năm giữa miền Trung</text>
<text x="600" y="262" text-anchor="middle" style="font:800 60px Montserrat" fill="#fff">Đi từng căn, nói từng điều thật</text>
{s}
<circle cx="{cx}" cy="{cy}" r="{ri-10}" fill="#05423d"/><circle cx="{cx}" cy="{cy}" r="{ri-10}" fill="none" stroke="#FCB248" stroke-width="2.5"/>
<text x="600" y="882" text-anchor="middle" style="font:800 148px Montserrat" fill="url(#v)">9</text><text x="600" y="928" text-anchor="middle" style="font:700 42px Montserrat" fill="#fff">NĂM</text>
<clipPath id="b"><rect y="950" width="1200" height="550"/></clipPath><g clip-path="url(#b)"><image href="{I}doi-ngu-dinh-son-tra.jpg" x="0" y="800" width="1200" height="736"/></g><rect y="948" width="1200" height="4" fill="#FCB248"/>
<rect y="1424" width="1200" height="76" fill="#05423d"/><text x="60" y="1473" style="font:600 27px Montserrat" fill="#fff">Hơn 100 con người, một lá cờ</text><text x="1140" y="1473" text-anchor="end" style="font:700 27px Montserrat" fill="#FCB248">0901 654 999</text>
</svg>'''
open('g.html','w').write(h)
with P() as q:
    b=q.chromium.launch();g=b.new_page(viewport={'width':1200,'height':1500},device_scale_factor=2);g.goto('file:///tmp/w/q5/g.html');g.wait_for_timeout(1500);g.screenshot(path='o.png')
