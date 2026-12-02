# Sơ đồ vị trí minh hoạ – vẽ theo ảnh vệ tinh (toạ độ pixel z17, khung 1280×1280), cắt khung 250..1280 × 230..1130
def P(pts):return ' '.join('%d,%d'%p for p in pts)
def Lp(pts):return 'M'+' L'.join('%d,%d'%p for p in pts)
def C(pts):  # đường cong mượt qua các điểm
    d='M%d,%d'%pts[0]
    for i in range(1,len(pts)):
        x0,y0=pts[i-1];x1,y1=pts[i];d+=' Q%d,%d %d,%d'%(x0,y0,(x0+x1)//2,(y0+y1)//2)
    return d+' L%d,%d'%pts[-1]
shore=[(735,0),(880,200),(960,400),(1000,560),(1100,700),(1180,900),(1240,1100),(1280,1280)]
sandin=[(680,0),(800,200),(900,400),(960,600),(1000,700),(1130,900),(1200,1100),(1250,1280)]
vng=[(395,0),(470,150),(560,330),(612,450),(725,740),(795,890),(970,1280)]
ndt=[(632,568),(475,635),(250,740),(0,857)]
mm=[(790,887),(640,935),(550,970),(320,1055),(150,1118),(0,1172)]
lvh=[(0,490),(160,780),(330,1080),(430,1280)]
nkv=[(588,600),(635,710),(700,865),(722,900)]
loc=[(500,640),(545,770),(610,950)]
park=[(785,823),(752,761),(987,637),(1019,699)]
VB='250 230 1030 900'
s=['<svg class="qsv" viewBox="%s" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Sơ đồ vị trí Sun Saphia Residence: ngay mặt đường Võ Nguyên Giáp – Trường Sa, đối diện công viên 2,45 ha, cách bãi tắm Sơn Thủy khoảng 350 m">'%VB,
'<defs><linearGradient id="qsea" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#2E9BD6"/><stop offset=".5" stop-color="#1873B5"/><stop offset="1" stop-color="#0B4F8A"/></linearGradient>'
'<linearGradient id="qsand" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#E9C46A"/><stop offset="1" stop-color="#F6DE9C"/></linearGradient>'
'<pattern id="qgrid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M40 0H0V40" fill="none" stroke="#14305A" stroke-width="1"/></pattern>'
'<filter id="qsh" x="-20%" y="-20%" width="140%" height="160%"><feDropShadow dx="0" dy="4" stdDeviation="5" flood-color="#000" flood-opacity=".35"/></filter></defs>',
'<rect x="0" y="0" width="1280" height="1280" fill="#0B2447"/><rect x="0" y="0" width="1280" height="1280" fill="url(#qgrid)" opacity=".55"/>',
'<path d="%s L1280,1280 L1280,0 Z" fill="url(#qsea)"/>'%C(shore),
'<path d="%s %s Z" fill="url(#qsand)"/>'%(C(sandin),' '.join('L%d,%d'%p for p in reversed(shore))),
]
# sóng trắng
for k,(off,op,w) in enumerate([(14,.95,4),(34,.8,3),(58,.6,2.5),(88,.45,2),(124,.3,2)]):
    pts=[(x+off+int(6*((i+k)%2)),y) for i,(x,y) in enumerate(shore)]
    s.append('<path d="%s" fill="none" stroke="#fff" stroke-width="%s" stroke-linecap="round" stroke-dasharray="%s" opacity="%s"/>'%(C(pts),w,'38 16' if k else '0',op))
s.append('<path d="%s" fill="none" stroke="#fff" stroke-width="6" opacity=".9"/>'%C(shore))
# đường
for pts,w in ((lvh,10),(ndt,12),(mm,12),(nkv,7),(loc,6),([(545,770),(640,730)],6),([(645,950),(690,1050),(720,1130)],7)):
    s.append('<path d="%s" fill="none" stroke="#2C4F82" stroke-width="%d" stroke-linecap="round" stroke-linejoin="round"/>'%(Lp(pts),w))
s.append('<path d="%s" fill="none" stroke="#E9C46A" stroke-width="22" stroke-linecap="round" stroke-linejoin="round" opacity=".95"/>'%Lp(vng))
s.append('<path d="%s" fill="none" stroke="#0B2447" stroke-width="2" stroke-dasharray="14 12" stroke-linejoin="round"/>'%Lp(vng))
# khu biệt thự resort
s.append('<path d="M830,860 L1015,740 L1120,900 L1170,1050 L960,1130 Z" fill="#163A6B" opacity=".9"/>')
# công viên
s.append('<polygon points="%s" fill="#2FA36B" stroke="#E9C46A" stroke-width="4" filter="url(#qsh)"/>'%P(park))
for i in range(1,6):
    a=park[1];b=park[2];c=park[0];t=i/6
    p=(a[0]+(b[0]-a[0])*t,a[1]+(b[1]-a[1])*t);q=(c[0]+(park[3][0]-c[0])*t,c[1]+(park[3][1]-c[1])*t)
    s.append('<circle cx="%d" cy="%d" r="9" fill="#5FD39A" opacity=".85"/>'%(((p[0]+q[0])/2),((p[1]+q[1])/2)))
# nhãn
T=lambda x,y,t,sz=22,c="#fff",w=700,a="start",r=0:'<text x="%d" y="%d" fill="%s" font-size="%d" font-weight="%d" text-anchor="%s"%s font-family="Be Vietnam Pro,Arial,sans-serif">%s</text>'%(x,y,c,sz,w,a,' transform="rotate(%s %d %d)"'%(r,x,y) if r else '',t)
s.append(T(560,420,'ĐƯỜNG VÕ NGUYÊN GIÁP',20,'#E9C46A',800,'middle',64))
s.append(T(800,1010,'ĐƯỜNG TRƯỜNG SA',20,'#E9C46A',800,'middle',66))
s.append(T(400,668,'Nguyễn Đức Thuận',17,'#9DB6D9',600,'middle',-22))
s.append(T(470,1022,'Minh Mạng',17,'#9DB6D9',600,'middle',-19))
s.append(T(1150,420,'BIỂN SƠN THỦY',30,'#fff',800,'middle',68))
s.append(T(1010,960,'Khu nghỉ dưỡng',16,'#9DB6D9',600,'middle',0))
# nhãn công viên
s.append('<g filter="url(#qsh)"><rect x="826" y="566" width="230" height="58" rx="14" fill="#2FA36B"/>'+T(841,592,'🌳 Công viên 2,45 ha',19)+T(841,614,'Ngay trước mặt · QĐ 2958',14,'#E8FFF1',600)+'</g>')
# bãi tắm
s.append('<circle cx="935" cy="440" r="10" fill="#fff" stroke="#1873B5" stroke-width="4"/>')
s.append('<g filter="url(#qsh)"><rect x="752" y="380" width="190" height="34" rx="17" fill="#fff"/>'+T(768,404,'🏖 Bãi tắm ~350 m',18,'#1873B5',800)+'</g>')
# Sun Saphia
sx,sy=632,600
s.append('<circle cx="%d" cy="%d" r="34" fill="#F7A13A" opacity=".25"><animate attributeName="r" values="22;44;22" dur="2.4s" repeatCount="indefinite"/><animate attributeName="opacity" values=".45;0;.45" dur="2.4s" repeatCount="indefinite"/></circle>'%(sx,sy))
s.append('<circle cx="%d" cy="%d" r="15" fill="#EE7B1E" stroke="#fff" stroke-width="5"/>'%(sx,sy))
s.append('<g filter="url(#qsh)"><rect x="%d" y="%d" width="214" height="50" rx="25" fill="#EE7B1E" stroke="#fff" stroke-width="3"/>'%(sx-250,sy-80)+T(sx-143,sy-48,'SUN SAPHIA',22,'#fff',800,'middle')+'</g>')
s.append('<path d="M%d,%d L%d,%d" stroke="#fff" stroke-width="3"/>'%(sx-60,sy-30,sx-12,sy-10))
# Ngũ Hành Sơn
s.append('<g filter="url(#qsh)"><rect x="300" y="1060" width="250" height="56" rx="14" fill="#E9C46A"/>'+T(316,1086,'⛰ Ngũ Hành Sơn ↓',19,'#0B2447',800)+T(316,1107,'~1,9 km · CV văn hóa 92 ha',14,'#0B2447',600)+'</g>')
# la bàn
s.append('<g transform="translate(320 300)"><circle r="30" fill="#0B2447" stroke="#E9C46A" stroke-width="2"/><path d="M0,-22 L8,6 L0,0 L-8,6 Z" fill="#E9C46A"/>'+T(0,22,'B',13,'#fff',800,'middle')+'</g>')
s.append('</svg>')
open('qh-map.svg','w').write(''.join(s))
