# Tao site/index.html. Chay: python3 nguon/tao.py
import re,json,os
G=os.path.dirname(os.path.dirname(os.path.abspath(__file__)));F=G+'/site/index.html'
old=open(G+'/nguon/khung.html',encoding='utf8').read()
head=old[:old.index(':root{')]
i=old.index('/* Man mo dau');mmcss=old[i:old.index('</style>',i)]
j=old.index('<div id="mm"') if '<div id="mm"' in old else old.rindex('<',0,old.index('id="mm"'))
mm=old[j:old.index('</script>',j)+9]
css=open(G+'/nguon/trang.css',encoding='utf8').read()
js=open(G+'/nguon/trang.js',encoding='utf8').read()
P=json.load(open(G+'/nguon/du-an.json',encoding='utf8'))
ZL='https://zalo.me/0904567009'
nav=[('gioi-thieu','Giới thiệu'),('bo-suu-tap','Bộ sưu tập'),('ban-do','Bản đồ'),('su-kien','Tin tức'),('tuyen-dung','Tuyển dụng'),('van-hoa','Văn hóa'),('lien-he','Liên hệ')]
nv=''.join(f'<a href="#{a}">{b}</a>' for a,b in nav)
def im(f,a,c='',l=1): return f'<span class="im {c}"><img src="img/{f}.jpg" alt="{a}"{" loading=lazy" if l else ""}></span>'
the=''.join(f'<a class="th" href="#{k}">{im(p["h"],p["n"])}<h3>{p["n"]}</h3><p>{p["l"]}</p><small>{p["t"]}</small></a>' for k,p in P.items())
# ban do: the trai, the phai
L=['symphony-5','spana-tower','cora-tower','fours-tower'];R=['sun-galaxy','s-light-tower','sun-saphia','casamia-balanca'];Y=[80,233,386,539]
D={'symphony-5':(502,55),'spana-tower':(472,459),'cora-tower':(507,489),'fours-tower':(586,546),'sun-galaxy':(545,303),'s-light-tower':(537,448),'sun-saphia':(678,471),'casamia-balanca':(700,606)}
Mb={'symphony-5':(38.7,6.06),'sun-galaxy':(47.46,49.43),'s-light-tower':(45.84,74.64),'spana-tower':(32.68,76.51),'cora-tower':(39.77,81.74),'sun-saphia':(74.57,78.69),'fours-tower':(55.78,91.74),'casamia-balanca':(88,96)}
so={k:n+1 for n,k in enumerate(P)}
ln=''.join(f'<path d="M{x} {Y[n]}L{D[k][0]} {D[k][1]}"/>' for A,x in((L,262),(R,878)) for n,k in enumerate(A))
pin=''.join(f'<a class="ch" href="#{k}" aria-label="{P[k]["n"]}" style="--x:{D[k][0]/11.4:.2f}%;--y:{D[k][1]/6.2:.2f}%;--a:{Mb[k][0]}%;--b:{Mb[k][1]}%"><i>{so[k]}</i></a>' for k in P)
def cd(k,s,n): p=P[k];return f'<a class="bc {s}" href="#{k}" style="--t:{Y[n]/6.2:.2f}%;order:{so[k]}"><i>{so[k]}</i><img src="img/{p["h"]}.jpg" alt="" loading="lazy"><b>{p["n"]}</b><small>{p["m"]}</small></a>'
bd=f'<div class="bdk"><picture><source media="(max-width:900px)" srcset="img/ban-do-dn-dt.webp"><img src="img/ban-do-dn.webp" alt="Bản đồ vị trí các dự án tại Đà Nẵng" loading="lazy"></picture><svg viewBox="0 0 1140 620" aria-hidden="true">{ln}</svg>{pin}<span class="bq">© OpenMapTiles, © OpenStreetMap</span></div><div class="bct">'+''.join(cd(k,'tr',n) for n,k in enumerate(L))+''.join(cd(k,'ph2',n) for n,k in enumerate(R))+'</div>'
tin=[('fours-toa','24/12/2026','Livestream: tòa F2 FourS Tower có gì trước mùa mua cuối năm'),('suntalk','11/12/2026','Tọa đàm "Cất cánh cùng Đà Nẵng 2027"'),('su-kien','05/12/2026','Sự kiện giới thiệu Sun Saphia Residence'),('casamia-clubhouse','04/12/2026','Casamia Balanca cập nhật tiến độ tháng 12')]
tn=''.join(f'<article>{im(a,"")}<time>{b}</time><h3>{c}</h3></article>' for a,b,c in tin)
vh=[('vh-co','Trekking bán đảo Sơn Trà','23/11/2026'),('gala-9-nam','Đêm tiệc kỷ niệm 9 năm','23/11/2026'),('vh-ra-quan','Ra quân dự án',''),('vh-dao-tao','Đào tạo sản phẩm',''),('vh-hop','Chào cờ, họp đầu tuần',''),('vh-hoiana','Gắn kết cùng đối tác','')]
vv=''.join(f'<figure>{im(a,b)}<figcaption>{b}{f"<small>{c}</small>" if c else ""}</figcaption></figure>' for a,b,c in vh)
body=f'''<header id="hd"><a class="lk" href="#trang-chu"><img src="img/logo-ngang.svg" alt="TATI Collection"></a><nav aria-label="Menu chính">{nv}</nav><button id="mo" type="button" aria-haspopup="dialog">Menu<span class="bar"></span></button></header>
<dialog id="mn" aria-label="Menu"><div><button class="btn" id="dg" type="button">Đóng</button><a href="#trang-chu">Trang chủ</a>{nv}</div></dialog>
<main id="home">
<section class="hero" id="trang-chu"><img class="nen" src="img/da-nang-lon.jpg" alt="Sông Hàn, Cầu Rồng và thành phố Đà Nẵng nhìn từ trên cao" fetchpriority="high"><div class="ht"><h1>Nơi ở bên sông,<br>bên biển và giữa phố</h1><p>Bộ sưu tập nhà ở tuyển chọn tại Đà Nẵng và Hội An.</p><a class="btn f" href="#bo-suu-tap">Xem bộ sưu tập</a></div>
<div class="o3"><a href="#bo-suu-tap"><img src="img/o-song.jpg" alt="Sông Hàn và cầu Trần Thị Lý"><b>Bên sông</b></a><a href="#bo-suu-tap"><img src="img/cat-bien.jpg" alt="Bãi biển và rừng Sơn Trà nhìn từ trên cao"><b>Bên biển</b></a><a href="#bo-suu-tap"><img src="img/pho-song.jpg" alt="Phố ven sông Hàn" style="object-position:82% 50%"><b>Giữa phố</b></a></div></section>
<section class="band ab mo"><h2>Từ Đà Nẵng, chúng tôi đi chinh phục những đỉnh cao mới</h2><p class="ld">Chín năm, hơn một trăm con người, một lá cờ. TATI Collection gom về một mối những công trình xứng tầm nhất bên sông, bên biển và giữa lòng thành phố.</p><div class="row"><a class="btn" href="#gioi-thieu">Câu chuyện của chúng tôi</a></div></section>
</main>
<section class="gt" data-v id="gioi-thieu" hidden><div class="gd"><img src="img/doi-ngu-dinh-son-tra.jpg" alt="Đội ngũ Tatiland trên đỉnh Sơn Trà, 23/11/2026"><h2>Từ Đà Nẵng, chúng tôi đi<br>chinh phục những đỉnh cao mới</h2></div>
<div class="gv"><p class="ld">Ngày 23/11/2017, chúng tôi bắt đầu ở Đà Nẵng với một niềm tin: người miền Trung hoàn toàn có thể dựng nên một thương hiệu bất động sản đứng ngang hàng với những tên tuổi lớn nhất cả nước.</p>
<p>Chín năm, hơn một trăm con người, một lá cờ. Chúng tôi đã đi qua cả những ngày thị trường đứng lại, và mỗi lần như vậy đội ngũ lại rắn rỏi hơn, đích đến lại được dời xa hơn.</p>
<p>TATI Collection là chặng leo tiếp theo: gom về một mối những công trình xứng tầm nhất bên sông, bên biển và giữa lòng thành phố, để giấc mơ về một nơi đáng sống không còn là chuyện của ngày mai.</p></div>
<div class="g3"><article><span><img src="img/vh-dao-tao.jpg" alt="Buổi đào tạo sản phẩm" loading="lazy"></span><h3>Tâm huyết</h3><p>Sau mỗi bản hợp đồng là tiền dành dụm của cả một gia đình. Vì thế chúng tôi đi tận công trường, hiểu tận chính sách, và nói thẳng khi căn nhà chưa hợp với bạn.</p></article><article><span><img src="img/vh-ra-quan.jpg" alt="Đội ngũ trong lễ ra quân" loading="lazy"></span><h3>Con người</h3><p>Những người trẻ dám đặt mục tiêu lớn và chịu đi đến cùng. Người mới bắt đầu từ con số không đã có người đi trước kèm từng bước. Giới hạn ở đây được đặt ra để vượt qua.</p></article><article><span><img src="img/cora-tong.jpg" alt="Phối cảnh Cora Tower" loading="lazy"></span><h3>Sản phẩm</h3><p>Chúng tôi đồng hành cùng những chủ đầu tư lớn như Sun Group, Đạt Phương, và chỉ đưa vào bộ sưu tập những dự án đủ tầm để đi cùng bạn nhiều năm.</p></article></div>
<div class="gk"><p>Đích đến của chúng tôi: trở thành cái tên đầu tiên người ta nghĩ tới khi tìm một nơi ở tại miền Trung.</p><a class="btn w" href="#bo-suu-tap">Xem bộ sưu tập</a></div></section>
<section class="band" id="bo-suu-tap" data-v hidden><h2>Bộ sưu tập</h2><p class="sp">Bạn muốn mở cửa ra thấy sông, thấy biển hay thấy phố?</p><div class="lt">{the}</div></section>
<section class="band" id="ban-do" data-v hidden><h2>Các dự án đang phân phối</h2><p class="sp">Bấm vào dự án để mở trang chi tiết.</p>{bd}</section>
<section class="band" id="su-kien" data-v hidden><h2>Tin tức và sự kiện</h2><div class="tin">{tn}</div></section>
<section class="band td" id="tuyen-dung" data-v hidden><h2>Từ người mới đến người dẫn đầu</h2><p class="sp">Không cần xuất thân trong nghề. Chúng tôi tìm người dám đặt mục tiêu cao và chịu đi đến cùng.</p>{im('vh-ao-xanh','Đội ngũ Tatiland trước văn phòng 23 - 25 Nguyễn Phước Lan')}<div class="th-ang" role="tablist" id="tt" aria-label="Tuyển dụng theo tháng"></div><div id="tb" role="tabpanel"></div><div class="row"><a class="btn f" href="tel:0904567009">Gọi ứng tuyển</a><a class="btn" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo 0904 567 009</a></div></section>
<section class="band" id="van-hoa" data-v hidden><h2>Văn hóa và con người</h2><p class="sp">Con người là nền tảng, gắn kết tạo giá trị.</p><div class="vh">{vv}</div></section>
<main id="pj" hidden></main>
<section class="ct" id="lien-he"><img src="img/pho-song.jpg" alt="Sông Hàn buổi sáng" loading="lazy"><div><h2>Hẹn một buổi xem nhà</h2><p>Bạn kể nhu cầu, chúng tôi sắp lịch đi xem tận nơi.</p><a class="tel" href="tel:0901654999">0901 654 999</a><div class="row"><a class="btn f" href="tel:0901654999">Gọi ngay</a><a class="btn w" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo</a></div></div></section>
<footer><img src="img/logo-trang.svg" alt="TATI Collection"><dl><div><dt>Văn phòng</dt><dd>23 - 25 Nguyễn Phước Lan, Đà Nẵng</dd></div><div><dt>Hotline</dt><dd><a href="tel:0901654999">0901 654 999</a></dd></div><div><dt>Email</dt><dd><a href="mailto:chamsockhachhang@tatiland.com.vn">chamsockhachhang@tatiland.com.vn</a></dd></div></dl><p>Thuộc Công ty Cổ phần Đầu tư Địa ốc Tati (Tatiland). Hình phối cảnh mang tính minh họa. Thông tin dự án để tham khảo, không thay cho tài liệu của chủ đầu tư.</p></footer>
<div class="nb"><a href="{ZL}" target="_blank" rel="noopener">Zalo</a><a href="tel:0901654999">Gọi</a></div>
<button id="cb" type="button" aria-expanded="false" aria-controls="cp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v12H9l-5 4z"/></svg><span>Chat</span></button>
<section id="cp" aria-label="Trợ lý TATI" hidden><header><b>Trợ lý TATI</b><button type="button" id="cx" aria-label="Đóng">×</button></header><div id="cl" aria-live="polite"></div><div id="cg"></div><form id="cf"><input id="ci" autocomplete="off" placeholder="Hỏi về dự án, vị trí, giá..." aria-label="Câu hỏi"><button>Gửi</button></form></section>
<script>
const P={json.dumps(P,ensure_ascii=False)};
{js}
</script>
</body>
</html>'''
open(F,'w',encoding='utf8').write(head+css+mmcss+'</style>\n</head>\n<body>\n'+mm+'\n'+body)
