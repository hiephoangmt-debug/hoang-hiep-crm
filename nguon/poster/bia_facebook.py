# Anh bia Facebook TATI Collection, ban 3: Da Nang trai het chieu ngang, dai cong sau du an, logo giua. 1640x924, may tinh hien y 158-765.
from math import asin,sin,cos,degrees
from playwright.sync_api import sync_playwright as P
I='file:///home/claude/tati/site/img/'
R=4600;cx=820;cy=418-R;H=142;B=38
def pt(r,x): 
    a=asin((x-cx)/R); return cx+r*sin(a),cy+r*cos(a)
def seg(r1,r2,x1,x2):
    a,b,c,d=pt(r1,x1),pt(r1,x2),pt(r2,x2),pt(r2,x1)
    return f'M{a[0]:.1f} {a[1]:.1f}A{r1} {r1} 0 0 0 {b[0]:.1f} {b[1]:.1f}L{c[0]:.1f} {c[1]:.1f}A{r2} {r2} 0 0 1 {d[0]:.1f} {d[1]:.1f}Z'
K=[('casamia-pho',1049/589,'Casamia Balanca',0,0),('saphia-bien',1253/700,'Sun Saphia',-22,12),('fpt4-tong',16/9,'FPT Plaza 4',0,24),('cora-tong',16/9,'Cora Tower',0,24),('hoiana-tong',1800/1013,'Hoiana Beach Villas',0,0),('fours-toa',1253/706,'FourS Tower',-14,8)]
n=len(K);a0,a1=-40,1680;w=(a1-a0)/n;s=''
for i,(im,asp,t,dx,dy) in enumerate(K):
    x1=a0+i*w+3;x2=a0+(i+1)*w-3;m=(x1+x2)/2;px,py=pt(R+H/2,m);ang=-degrees(asin((m-cx)/R));ih=200;iw=ih*asp
    if iw<w+14: iw=w+14;ih=iw/asp
    d=seg(R,R+H,x1,x2);s+=f'<clipPath id="c{i}"><path d="{d}"/></clipPath><g clip-path="url(#c{i})"><image href="{I}{im}.jpg" x="{px-iw/2+dx:.0f}" y="{py-ih/2+dy:.0f}" width="{iw:.0f}" height="{ih:.0f}" transform="rotate({ang*0:.2f})" preserveAspectRatio="none"/></g>'
    qx,qy=pt(R+H+B/2+13,min(max(m,125),1515));s+=f'<text x="{qx:.0f}" y="{qy:.0f}" transform="rotate({ang:.2f} {qx:.0f} {qy:.0f})" text-anchor="middle" class="n">{t}</text>'
def arc(r,c,wd): 
    a,b=pt(r,-40),pt(r,1680);return f'<path d="M{a[0]} {a[1]}A{r} {r} 0 0 0 {b[0]} {b[1]}" fill="none" stroke="{c}" stroke-width="{wd}"/>'
a,b=pt(R,-60),pt(R,1700)
h=f'''<meta charset=utf8><style>*{{margin:0}}body{{width:1640px;height:924px;overflow:hidden;background:#fff}}.n{{font:600 19px Montserrat;fill:#fff}}</style>
<svg width="1640" height="924" viewBox="0 0 1640 924"><defs><linearGradient id="s" x2="0" y2="1"><stop offset="0" stop-color="#FCB248" stop-opacity=".0"/><stop offset="1" stop-color="#FCB248" stop-opacity="0"/></linearGradient></defs>
<image href="{I}pho-song.jpg" x="-2" y="-164" width="1645" height="926"/>
<path d="M{a[0]} {a[1]}A{R} {R} 0 0 0 {b[0]} {b[1]}V924H-60Z" fill="#fff"/>
<path d="{seg(R+H+2,R+H+B+4,-60,1700)}" fill="#00743F"/>{s}{arc(R-3,'#fff',6)}{arc(R+H+B+7,'#FCB248',6)}{arc(R+H+B+13,'#CC1F30',6)}
<image href="{I}tc-mau.svg" x="500" y="632" width="640" height="62.4"/>
<text x="820" y="736" text-anchor="middle" style="font:500 27px Montserrat" fill="#00573a">Bất động sản tuyển chọn tại Đà Nẵng và Hội An</text>
<text x="820" y="812" text-anchor="middle" style="font:600 23px Montserrat" fill="#CC1F30">0901 654 999</text></svg>'''
open('g3.html','w').write(h)
with P() as p:
    q=p.chromium.launch();g=q.new_page(viewport={'width':1640,'height':924},device_scale_factor=2);g.goto('file:///tmp/w/q7/g3.html');g.wait_for_timeout(900);g.screenshot(path='o3.png')
