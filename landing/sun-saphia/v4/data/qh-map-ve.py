# Sơ đồ vị trí: nền = ảnh vệ tinh đổi tông (đúng nét đường thật); lớp nhãn vẽ theo toạ độ pixel z17
IMG='https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/9b016d90d28aad9f9c3cc5229a9cae1f851be708/landing/sun-saphia/v4/img/so-do-vi-tri-ve-tinh'
park=[(785,823),(752,761),(987,637),(1019,699)]
def P(p):return ' '.join('%d,%d'%q for q in p)
F='font-family="Be Vietnam Pro,Arial,sans-serif"'
def T(x,y,t,sz=22,c="#fff",w=700,a="start",r=0,halo=True):
    return '<text x="%d" y="%d" fill="%s" font-size="%d" font-weight="%d" text-anchor="%s"%s %s%s>%s</text>'%(x,y,c,sz,w,a,' transform="rotate(%s %d %d)"'%(r,x,y) if r else '',F,' stroke="#06142B" stroke-width="5" stroke-linejoin="round" paint-order="stroke"' if halo else '',t)
s=['<svg class="qsv" viewBox="250 230 1030 900" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Sơ đồ vị trí Sun Saphia Residence trên ảnh vệ tinh: mặt đường Võ Nguyên Giáp – Trường Sa, đối diện công viên 2,45 ha, cách bãi tắm Sơn Thủy khoảng 350 m">',
'<defs><filter id="qsh" x="-20%" y="-20%" width="140%" height="160%"><feDropShadow dx="0" dy="4" stdDeviation="5" flood-color="#000" flood-opacity=".4"/></filter></defs>',
'<image href="%s.webp" x="250" y="230" width="1030" height="900" preserveAspectRatio="none"/>'%IMG,
'<polygon points="%s" fill="#2FA36B" fill-opacity=".78" stroke="#F6DE9C" stroke-width="4" filter="url(#qsh)"/>'%P(park)]
s.append(T(548,400,'ĐƯỜNG VÕ NGUYÊN GIÁP',19,'#F6DE9C',800,'middle',64))
s.append(T(828,1000,'ĐƯỜNG TRƯỜNG SA',19,'#F6DE9C',800,'middle',64))
s.append(T(420,660,'Nguyễn Đức Thuận',16,'#DCE8F6',700,'middle',-24))
s.append(T(470,1013,'Minh Mạng',16,'#DCE8F6',700,'middle',-20))
s.append(T(1170,430,'BIỂN SƠN THỦY',30,'#fff',800,'middle',67,False))
s.append(T(1005,860,'Khu nghỉ dưỡng',15,'#DCE8F6',700,'middle'))
s.append('<g filter="url(#qsh)"><rect x="826" y="566" width="230" height="58" rx="14" fill="#2FA36B"/>'+T(841,592,'🌳 Công viên 2,45 ha',19,halo=False)+T(841,614,'Ngay trước mặt · QĐ 2958',14,'#E8FFF1',600,halo=False)+'</g>')
s.append('<circle cx="935" cy="440" r="10" fill="#fff" stroke="#1873B5" stroke-width="4"/>')
s.append('<g filter="url(#qsh)"><rect x="752" y="380" width="190" height="34" rx="17" fill="#fff"/>'+T(768,404,'🏖 Bãi tắm ~350 m',18,'#1873B5',800,halo=False)+'</g>')
sx,sy=632,600
s.append('<circle cx="%d" cy="%d" r="34" fill="#F7A13A" opacity=".3"><animate attributeName="r" values="22;46;22" dur="2.4s" repeatCount="indefinite"/><animate attributeName="opacity" values=".5;0;.5" dur="2.4s" repeatCount="indefinite"/></circle>'%(sx,sy))
s.append('<circle cx="%d" cy="%d" r="15" fill="#EE7B1E" stroke="#fff" stroke-width="5"/>'%(sx,sy))
s.append('<g filter="url(#qsh)"><rect x="%d" y="%d" width="214" height="50" rx="25" fill="#EE7B1E" stroke="#fff" stroke-width="3"/>'%(sx-250,sy-80)+T(sx-143,sy-48,'SUN SAPHIA',22,'#fff',800,'middle',halo=False)+'</g>')
s.append('<path d="M%d,%d L%d,%d" stroke="#fff" stroke-width="3"/>'%(sx-60,sy-30,sx-12,sy-10))
s.append('<g filter="url(#qsh)"><rect x="300" y="1060" width="250" height="56" rx="14" fill="#E9C46A"/>'+T(316,1086,'⛰ Ngũ Hành Sơn ↓',19,'#0B2447',800,halo=False)+T(316,1107,'~1,9 km · CV văn hóa 92 ha',14,'#0B2447',600,halo=False)+'</g>')
s.append('<g transform="translate(320 300)"><circle r="30" fill="#0B2447" stroke="#E9C46A" stroke-width="2"/><path d="M0,-22 L8,6 L0,0 L-8,6 Z" fill="#E9C46A"/>'+T(0,22,'B',13,'#fff',800,'middle',halo=False)+'</g>')
s.append(T(1270,1122,'Ảnh nền: Esri World Imagery',11,'#fff',500,'end'))
s.append('</svg>')
open('qh-map.svg','w').write(''.join(s))
