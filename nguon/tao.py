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
from bai_du_an import BAI as BD
lkd=lambda k:f'du-an/{k}/' if k in BD else f'#{k}'
the=''.join(f'<a class="th" href="{lkd(k)}" data-k="{k}">{im(p["h"],p["n"])}<h3>{p["n"]}</h3><p>{p["l"]}</p><small>{p["t"]}</small></a>' for k,p in P.items())
noi=''.join(x+'</a>' for x in the.split('</a>') if any(f'data-k="{k}"' in x for k in('sun-saphia','fours-tower','s-light-tower','casamia-balanca')))
# ban do: the trai, the phai
L=['symphony-5','spana-tower','cora-tower','fours-tower'];R=['sun-galaxy','s-light-tower','sun-saphia','casamia-balanca'];Y=[80,233,386,539]
D={'symphony-5':(502,55),'spana-tower':(472,459),'cora-tower':(507,489),'fours-tower':(586,546),'sun-galaxy':(545,303),'s-light-tower':(537,448),'sun-saphia':(678,471),'casamia-balanca':(700,606)}
Mb={'symphony-5':(38.7,6.06),'sun-galaxy':(47.46,49.43),'s-light-tower':(45.84,74.64),'spana-tower':(32.68,76.51),'cora-tower':(39.77,81.74),'sun-saphia':(74.57,78.69),'fours-tower':(55.78,91.74),'casamia-balanca':(88,96)}
so={k:n+1 for n,k in enumerate(P)}
ln=''.join(f'<path d="M{x} {Y[n]}L{D[k][0]} {D[k][1]}"/>' for A,x in((L,262),(R,878)) for n,k in enumerate(A))
pin=''.join(f'<a class="ch" href="#{k}" aria-label="{P[k]["n"]}" style="--x:{D[k][0]/11.4:.2f}%;--y:{D[k][1]/6.2:.2f}%;--a:{Mb[k][0]}%;--b:{Mb[k][1]}%"><i>{so[k]}</i></a>' for k in P)
def cd(k,s,n): p=P[k];return f'<a class="bc {s}" href="#{k}" style="--t:{Y[n]/6.2:.2f}%;order:{so[k]}"><i>{so[k]}</i><img src="img/{p["h"]}.jpg" alt="" loading="lazy"><b>{p["n"]}</b><small>{p["m"]}</small></a>'
KV=[('Bên sông Hàn',['symphony-5','sun-galaxy']),('Hòa Xuân',['s-light-tower','spana-tower','cora-tower','fours-tower']),('Ven biển',['sun-saphia','casamia-balanca'])]
bd='<div class="mpk"><div class="mps"><button type="button" data-b="dn" aria-pressed="true">Toàn cảnh</button>'+''.join(f'<h3>{t}</h3>'+''.join(f'<button type="button" data-b="{k}" aria-pressed="false">{P[k]["n"]}</button>' for k in ks) for t,ks in KV)+'</div><label class="mpc">Chọn dự án<select><option value="dn">Toàn cảnh</option>'+''.join(f'<optgroup label="{t}">'+''.join(f'<option value="{k}">{P[k]["n"]}</option>' for k in ks)+'</optgroup>' for t,ks in KV)+'</select></label><div class="mpm"><div id="bando"></div><div id="bdt" hidden></div></div></div><p class="nt">Vị trí Sun Galaxy Complex là tương đối.</p>'
import sys;sys.path.insert(0,G+'/nguon')
from tin import TIN,DANG
def the_tin(x,c='',l=1): return f'<a class="tn {c}" href="tin-tuc/{x["s"]}/">{im(x["a"],x["alt"],"",l)}<span class="tx"><time>{x["ng"]}</time><b>{x["t"]}</b><span>{x["m"].split(". ")[0].rstrip(".")}.</span><i>Đọc bài</i></span></a>'
tn=the_tin(TIN[0],'to',0)+''.join(the_tin(x) for x in TIN[1:7])+''.join(the_tin(x,'to ng') for x in TIN[7:])
tn2=''.join(the_tin(x) for x in TIN[:3])
def bang(a,b,h,p='50% 50%'): return f'<div class="tdb"><img src="img/{a}.jpg" alt="" style="object-position:{p}"><h2>{b}</h2><p>{h}</p></div>'
CH=[('vh2-hop','Cả đội trong buổi họp tại văn phòng Tatiland','Mỗi tuần bắt đầu bằng một lần ngồi lại','Đầu tuần, chúng tôi chào cờ rồi vào họp. Người vừa có giao dịch kể lại vì sao khách chọn mình. Người chưa có thì nói thẳng mình đang vướng ở đâu.','Không ai phải tự mò mẫm một mình. Dự án mới nào cũng có buổi đào tạo riêng, để ai ra gặp khách cũng hiểu rõ điều mình nói.'),
('vh2-co-vang','Đội ngũ Tatiland và những lá cờ vàng trong ngày ra quân','Ngày ra quân, cả đội là một','Áo giống nhau, cờ vàng giương cao, và một mục tiêu chung. Ngày ra quân luôn là ngày nhiều tiếng cười nhất, dù phía trước là những tuần bận nhất.','Người đi trước kéo người đi sau. Người mới được đứng cạnh người giỏi nhất ngay từ dự án đầu tiên.'),
('vh2-best-seller','Lễ vinh danh Best Seller năm 2025 của Tatiland','Nỗ lực được gọi tên','Cuối mỗi chặng, chúng tôi dừng lại để cảm ơn. Có hoa, có giấy khen, có cả hội trường đứng lên vỗ tay cho một người vừa vượt qua chính mình.','Phía sau mỗi cái tên trên sân khấu là nhiều tháng gọi điện, đi xem nhà giữa trưa nắng và những lần bị từ chối mà vẫn đi tiếp.'),
('vh2-chay-bo','Đội ngũ Tatiland chạy bộ cùng nhau trên đường phố Đà Nẵng','Khỏe cùng nhau thì mới đi xa','Có buổi chiều chúng tôi bỏ điện thoại lại, xỏ giày và chạy. Có hôm ra sân bóng, đỏ một bên, trắng một bên, thua thì mời nước.','Nghề này cần sức bền. Chúng tôi rèn nó trên đường chạy trước khi mang vào công việc.'),
('vh2-chung-tay','Các thành viên Tatiland chụm tay trong đêm tiệc','Và luôn có một bàn tay đặt lên tay mình','Chín năm qua có mùa thuận, có mùa ngược. Điều giữ chúng tôi ở lại không nằm trên bảng thành tích, mà ở những bữa cơm chung, những chuyến đi, những lần chụm tay hô to rồi cười.','Nếu bạn đang tìm một nơi để làm việc hết mình và được là chính mình, hãy đến ngồi thử với chúng tôi một buổi sáng thứ Hai.')]
chuyen=''.join(f'<article>{im(a,b)}<div><h3>{t}</h3><p>{x}</p><p>{y}</p></div></article>' for a,b,t,x,y in CH)
vh=[('vh2-bien','Cả đội bên bờ biển Đà Nẵng',''),('vh2-tong-ket','Hội nghị tổng kết',''),('vh2-khen-thuong','Khen thưởng tại văn phòng',''),('doi-ngu-dinh-son-tra','Đỉnh Sơn Trà','23/11/2026'),('vh2-bong-da','Giao hữu bóng đá',''),('vh2-len-duong','Lên đường đi cùng nhau',''),('vh2-bac-thang','Một ngày mặc áo trắng',''),('vh2-ra-quan-fpt','Ra quân dự án',''),('vh2-ky-ket','Lễ ký kết phân phối','')]
vv=''.join(f'<figure>{im(a,b)}<figcaption>{b}{f"<small>{c}</small>" if c else ""}</figcaption></figure>' for a,b,c in vh)
body=f'''<header id="hd"><a class="lk" href="#trang-chu"><img src="img/logo-ngang.svg" alt="TATI Collection"></a><nav aria-label="Menu chính">{nv}</nav><div id="np" role="navigation" aria-label="Mục trong trang dự án"><button type="button" data-t="p-tq">Tổng quan</button><button type="button" data-t="p-ha">Hình ảnh</button><button type="button" data-t="p-vt">Vị trí</button><button type="button" data-t="lien-he">Liên hệ</button></div><button id="mo" type="button" aria-haspopup="dialog">Menu<span class="bar"></span></button></header>
<dialog id="mn" aria-label="Menu"><div><button class="btn" id="dg" type="button">Đóng</button><a href="#trang-chu">Trang chủ</a>{nv}</div></dialog>
<main id="home">
<section class="hero" id="trang-chu"><img class="nen" src="img/da-nang-lon.jpg" alt="Sông Hàn, Cầu Rồng và thành phố Đà Nẵng nhìn từ trên cao" fetchpriority="high"><div class="ht"><h1>Nơi ở bên sông,<br>bên biển và giữa phố</h1><p>Bộ sưu tập nhà ở tuyển chọn tại Đà Nẵng và Hội An.</p><a class="btn f" href="#bo-suu-tap">Xem bộ sưu tập</a></div>
<div class="o3"><a href="#bo-suu-tap"><img src="img/o-song.jpg" alt="Sông Hàn và cầu Trần Thị Lý"><b>Bên sông</b></a><a href="#bo-suu-tap"><img src="img/cat-bien.jpg" alt="Bãi biển và rừng Sơn Trà nhìn từ trên cao"><b>Bên biển</b></a><a href="#bo-suu-tap"><img src="img/pho-song.jpg" alt="Phố ven sông Hàn" style="object-position:82% 50%"><b>Giữa phố</b></a></div></section>
<section class="band ab mo"><h2>Từ Đà Nẵng, chúng tôi đi chinh phục những đỉnh cao mới</h2><p class="ld">Chín năm, hơn một trăm con người, một lá cờ. TATI Collection gom về một mối những công trình xứng tầm nhất bên sông, bên biển và giữa lòng thành phố.</p><div class="row"><a class="btn" href="#gioi-thieu">Câu chuyện của chúng tôi</a></div></section>
<section class="band nb8"><h2>Dự án nổi bật</h2><p class="sp">Bên biển, giữa phố, ngã ba sông và rừng dừa Hội An: bốn cách sống khác nhau để bạn bắt đầu.</p><div class="lt">{noi}</div><div class="row"><a class="btn f" href="#bo-suu-tap">Xem cả tám dự án</a><a class="btn" href="#ban-do">Xem trên bản đồ</a></div></section>
<section class="hu"><h2>Cách chúng tôi đồng hành</h2><ol class="bc3"><li><b>Nghe trước</b><span>Bạn mua để ở, nghỉ dưỡng hay cho thuê, ngân sách bao nhiêu, có cần vay không.</span></li><li><b>Đặt cạnh nhau</b><span>Những căn hợp nhất nằm trên cùng một bảng: vị trí, diện tích, tiến độ, giá, điều khoản.</span></li><li><b>Đi xem thật</b><span>Hẹn ngày ra công trường hoặc nhà mẫu, xem tận mắt rồi mới quyết định.</span></li></ol></section>
<section class="band"><h2>Tin mới</h2><div class="tin">{tn2}</div><div class="row"><a class="btn" href="#su-kien">Xem tất cả tin</a></div></section>
<section class="dv"><img src="img/doi-ngu-dinh-son-tra.jpg" alt="Đội ngũ Tatiland trên đỉnh Sơn Trà" loading="lazy"><div><h2>Đi cùng những người dám đi xa</h2><div class="row"><a class="btn w" href="#van-hoa">Văn hóa và con người</a><a class="btn f" href="#tuyen-dung">Tuyển dụng tháng 12</a></div></div></section>
</main>
<section class="gt" data-v id="gioi-thieu" hidden><div class="gd"><img src="img/doi-ngu-dinh-son-tra.jpg" alt="Đội ngũ Tatiland trên đỉnh Sơn Trà, 23/11/2026"><h2>Từ Đà Nẵng, chúng tôi đi<br>chinh phục những đỉnh cao mới</h2></div>
<div class="gv"><p class="ld">Ngày 23/11/2017, chúng tôi bắt đầu ở Đà Nẵng với một niềm tin: người miền Trung hoàn toàn có thể dựng nên một thương hiệu bất động sản đứng ngang hàng với những tên tuổi lớn nhất cả nước.</p><p>Niềm tin ấy đưa chúng tôi đi qua chín năm. Có những mùa gió thuận, có những mùa phải chèo ngược dòng. Nhưng chưa năm nào chúng tôi cho phép mình đứng yên.</p></div>
<div class="ck"><article><div class="xe"><img src="img/pho-song.jpg" alt="Phố ven sông Hàn, Đà Nẵng" loading="lazy"></div><div><h3>Bắt đầu từ thành phố mình yêu</h3><p>Đà Nẵng có một dòng sông chảy giữa lòng phố, một bờ biển dài nhìn ra bán đảo Sơn Trà, và một nhịp sống khiến người đi xa muốn quay về. Chúng tôi lớn lên cùng thành phố này, đi qua từng con đường mới mở, từng cây cầu vừa nối nhịp.</p><p>Vì vậy, khi đưa bạn tới một căn nhà, chúng tôi không chỉ nói về diện tích và giá. Chúng tôi kể được buổi sáng ở đó có nắng từ hướng nào, chiều về nghe gió sông hay gió biển, vài năm nữa khu phố quanh nhà sẽ đổi khác ra sao.</p></div></article><article><div class="xe"><img src="img/vh-dao-tao.jpg" alt="Đội ngũ trong buổi đào tạo sản phẩm" loading="lazy"></div><div><h3>Vững vàng trong những ngày gió ngược</h3><p>Thị trường có lúc lặng đến mức chỉ còn tiếng điện thoại của chính mình. Những ngày ấy, chúng tôi chọn ngồi lại học: học pháp lý, học sản phẩm, học cách lắng nghe khách hàng kỹ hơn.</p><p>Nghề này không dành cho người muốn đi đường tắt. Ai ở lại được qua mùa khó thì khi mùa thuận tới sẽ đi rất xa. Đội ngũ của chúng tôi được rèn lên như thế.</p></div></article><article><div class="xe"><img src="img/vh-co.jpg" alt="Đội ngũ Tatiland cùng lá cờ trên đường lên Sơn Trà" loading="lazy"></div><div><h3>Hơn một trăm con người, một lá cờ</h3><p>Sinh nhật chín tuổi, cả đội cùng nhau đi bộ lên đỉnh Sơn Trà. Người đi nhanh chờ người đi chậm, người khỏe kéo người mệt, và tất cả cùng lên tới nơi. Chúng tôi làm việc cũng theo cách đó.</p><p>Ở đây có người đã nhiều năm trong nghề, có người vừa rời ghế nhà trường. Điểm chung là dám đặt một mục tiêu lớn hơn sức mình hôm nay, rồi lớn lên cho bằng mục tiêu ấy.</p></div></article><article><div class="xe"><img src="img/light-tong.jpg" alt="S-Light Tower bên ngã ba sông, phối cảnh" loading="lazy"></div><div><h3>TATI Collection, đỉnh cao tiếp theo</h3><p>TATI Collection ra đời khi chúng tôi muốn làm một điều khó hơn: không bán thật nhiều dự án, mà tuyển chọn. Mỗi công trình trong bộ sưu tập phải trả lời được ba câu hỏi. Vị trí này mười năm nữa còn quý không? Người ở có thật sự sống thoải mái không? Chủ đầu tư có đủ sức đi tới cùng không?</p><p>Từ căn hộ bên sông Hàn, tháp nhìn ra biển Sơn Thủy, tới những căn nhà nép giữa rừng dừa Hội An, chúng tôi muốn mỗi lựa chọn đều xứng đáng với công sức cả đời của người mua.</p></div></article></div>
<div class="ba"><div><h3>Tâm huyết</h3><p>Sau mỗi bản hợp đồng là tiền dành dụm của cả một gia đình. Vì thế chúng tôi đi tận công trường, hiểu tận chính sách, và nói thẳng khi căn nhà chưa hợp với bạn.</p></div><div><h3>Con người</h3><p>Những người trẻ dám đặt mục tiêu lớn và chịu đi đến cùng. Người mới bắt đầu từ con số không đã có người đi trước kèm từng bước. Giới hạn ở đây được đặt ra để vượt qua.</p></div><div><h3>Sản phẩm</h3><p>Chúng tôi đồng hành cùng những chủ đầu tư lớn như Sun Group, Đạt Phương, và chỉ đưa vào bộ sưu tập những dự án đủ tầm để đi cùng bạn nhiều năm.</p></div></div>
<div class="hu"><h2>Điều bạn có thể trông đợi</h2><ul><li>Được dẫn đi xem tận nơi trước khi quyết định.</li><li>Nghe cả điểm mạnh lẫn điểm chưa hợp của từng căn.</li><li>Biết rõ tiến độ thanh toán, chi phí và giấy tờ cần có.</li><li>Có một người theo cùng bạn từ lần xem đầu tới ngày nhận nhà.</li></ul></div>
<div class="gk"><p>Đích đến của chúng tôi: trở thành cái tên đầu tiên người ta nghĩ tới khi tìm một nơi ở tại miền Trung. Và chúng tôi sẽ đi tới đó cùng bạn.</p><a class="btn w" href="#bo-suu-tap">Xem bộ sưu tập</a></div></section>
<section class="muc" id="bo-suu-tap" data-v hidden>{bang('da-nang-lon','Bộ sưu tập','Bạn muốn mở cửa ra thấy sông, thấy biển hay thấy phố?','50% 60%')}<div class="band"><div class="lt">{the}</div></div></section>
<section class="muc" id="ban-do" data-v hidden>{bang('cat-bien','Các dự án đang phân phối','Chọn một dự án để phóng tới nơi.','50% 50%')}<div class="band">{bd}</div></section>
<section class="muc" id="su-kien" data-v hidden>{bang('pho-song','Tin tức và sự kiện','Chuyện của thành phố, của dự án và của người mua nhà','50% 62%')}<div class="band"><div class="tin">{tn}</div></div></section>
<section class="td muc" id="tuyen-dung" data-v hidden>{bang('da-nang-lon','Từ người mới đến người dẫn đầu','Không cần xuất thân trong nghề. Chúng tôi tìm người dám đặt mục tiêu cao và chịu đi đến cùng.','20% 80%')}<div class="band td">{im('vh-ao-xanh','Đội ngũ Tatiland trước văn phòng 23 - 25 Nguyễn Phước Lan')}<div class="th-ang" role="tablist" id="tt" aria-label="Tuyển dụng theo tháng"></div><div id="tb" role="tabpanel"></div><div class="row"><a class="btn f" href="tel:0904567009">Gọi ứng tuyển</a><a class="btn" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo 0904 567 009</a></div></div></section>
<section class="muc" id="van-hoa" data-v hidden>{bang('vh2-dong-doi','Văn hóa và con người','Học cùng nhau, ra quân cùng nhau, vui cùng nhau','50% 78%')}<div class="band"><p class="ld2">Một thương hiệu lớn được dựng lên từ những người chịu đi cùng nhau đủ lâu.</p>
<div class="cau">{chuyen}</div>
<h3 class="vhd">Những ngày bên nhau</h3><div class="vh">{vv}</div></div></section>
<main id="pj" hidden></main>
<section class="ct" id="lien-he"><img src="img/pho-song.jpg" alt="Sông Hàn buổi sáng" loading="lazy"><div><h2>Hẹn một buổi xem nhà</h2><p>Bạn kể nhu cầu, chúng tôi sắp lịch đi xem tận nơi.</p><a class="tel" href="tel:0901654999">0901 654 999</a><div class="row"><a class="btn f" href="tel:0901654999">Gọi ngay</a><a class="btn w" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo</a></div></div></section>
<footer><img src="img/logo-trang.svg" alt="TATI Collection"><dl><div><dt>Văn phòng</dt><dd>23 - 25 Nguyễn Phước Lan, Đà Nẵng</dd></div><div><dt>Hotline</dt><dd><a href="tel:0901654999">0901 654 999</a></dd></div><div><dt>Email</dt><dd><a href="mailto:lienhe@tati-collection.com">lienhe@tati-collection.com</a></dd></div></dl><p>Thuộc Công ty Cổ phần Đầu tư Địa ốc Tati (Tatiland). Hình phối cảnh mang tính minh họa. Thông tin dự án để tham khảo, không thay cho tài liệu của chủ đầu tư.</p></footer>
<div class="nb"><a href="{ZL}" target="_blank" rel="noopener" aria-label="Nhắn Zalo 0904 567 009">Zalo</a><a href="tel:0901654999" aria-label="Gọi 0901 654 999"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.6 1.6a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2.2 2A17 17 0 0 1 3 5.2 2 2 0 0 1 5 3z"/></svg></a></div>
<button id="cb" type="button" aria-expanded="false" aria-controls="cp" aria-label="Mở chat"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v12H9l-5 4z"/></svg><span>Chat</span></button>
<section id="cp" aria-label="Trợ lý TATI" hidden><header><b>Trợ lý TATI</b><button type="button" id="cx" aria-label="Đóng">×</button></header><div id="cl" aria-live="polite"></div><div id="cg"></div><form id="cf"><input id="ci" autocomplete="off" placeholder="Hỏi về dự án, vị trí, giá..." aria-label="Câu hỏi"><button>Gửi</button></form><small class="luu">Nội dung chat được lưu để đội tư vấn liên hệ lại khi bạn để số điện thoại.</small></section>
<script>
const P={json.dumps(P,ensure_ascii=False)},TR={json.dumps(list(BD))};
{js}
</script>
</body>
</html>'''
open(F,'w',encoding='utf8').write(head+css+mmcss+'</style>\n</head>\n<body>\n'+mm+'\n'+body)

# ---- trang tin tuc rieng, sitemap, robots, llms.txt ----
import html
W='https://tati-collection.com/';E=lambda x:html.escape(x,quote=True)
def rel(x): return re.sub(r'url\((font|img)/',r'url(../../\1/',x)
fonts=rel(head[head.index('<style>')+7:]);css2=rel(css)
def doan(d): return '<dl class="bg">'+''.join(f'<div><dt>{a}</dt><dd>{b}</dd></div>' for a,b in d)+'</dl>' if isinstance(d,list) else f'<p>{d}</p>'
iso=lambda n:f'{n[6:]}-{n[3:5]}-{n[:2]}'
for x in TIN:
    u=f'{W}tin-tuc/{x["s"]}/';pj=P.get(x['da'])
    ld=[{'@context':'https://schema.org','@type':'NewsArticle','headline':x['t'],'description':x['m'],'image':[f'{W}img/{x["a"]}.jpg'],'datePublished':DANG,'dateModified':DANG,'inLanguage':'vi','mainEntityOfPage':u,'author':{'@type':'Organization','name':'TATI Collection','url':W},'publisher':{'@type':'Organization','name':'TATI Collection','logo':{'@type':'ImageObject','url':W+'apple-touch-icon.png'}}},
     {'@context':'https://schema.org','@type':'BreadcrumbList','itemListElement':[{'@type':'ListItem','position':1,'name':'Trang chủ','item':W},{'@type':'ListItem','position':2,'name':'Tin tức','item':W+'tin-tuc/'},{'@type':'ListItem','position':3,'name':x['t'],'item':u}]},
     {'@context':'https://schema.org','@type':'FAQPage','mainEntity':[{'@type':'Question','name':a,'acceptedAnswer':{'@type':'Answer','text':b}} for a,b in x['q']]}]
    x['h']=f'''<main class="bai"><nav class="ddn" aria-label="Đường dẫn"><a href="../../">Trang chủ</a> / <a href="../">Tin tức</a></nav><h1>{x['t']}</h1><p class="ngay">Tin ngày <time datetime="{iso(x['ng'])}">{x['ng']}</time>. Đăng bởi TATI Collection ngày 25/12/2026.</p>
<span class="im"><img src="../../img/{x['a']}.jpg" alt="{E(x['alt'])}"></span>
<p class="mo1">{x['m']}</p><div class="dc1"><h2>Điểm chính</h2><ul>{''.join(f'<li>{k}</li>' for k in x['k'])}</ul></div>
{''.join(f'<section><h2>{h}</h2>'+''.join(map(doan,ds))+'</section>' for h,ds in x['b'])}
<section><h2>Câu hỏi thường gặp</h2>{''.join(f'<h3>{a}</h3><p>{b}</p>' for a,b in x['q'])}</section>
<p class="nt">Nguồn: {x['n']} Thông tin mang tính tham khảo tại ngày đăng, có thể thay đổi.</p>
<div class="row"><a class="btn f" href="tel:0901654999">Gọi 0901 654 999</a><a class="btn" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo</a>{f'<a class="btn" href="../../{lkd(x["da"])}">Xem trang {pj["n"]}</a>' if pj else ''}</div></main>'''
    x['ld']=ld;x['u']=u
KC=body[body.index('<button id="cb"'):body.index('<script>',body.index('<button id="cb"'))]
chatjs=open(G+'/nguon/chat.js',encoding='utf8').read()
def kchat(da): return KC+f'<script>const CHAT={{da:"{da}",ten:"{P[da]["n"] if da else ""}"}};\n{chatjs}</script>'
def trang(tt,mo,u,anh,ld,noi_,sau='../../',da=''):
    f=fonts if sau=='../../' else fonts.replace('../../','../');c=css2 if sau=='../../' else css2.replace('../../','../')
    ft=body[body.index('<footer>'):body.index('<button id="cb"')].replace('src="img/',f'src="{sau}img/')
    return f'''<!DOCTYPE html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{E(tt)} | TATI Collection</title><meta name="description" content="{E(mo)}"><link rel="canonical" href="{u}"><meta name="robots" content="index,follow,max-image-preview:large"><link rel="icon" href="{sau}favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="{sau}apple-touch-icon.png"><meta name="theme-color" content="#2CA095"><meta property="og:type" content="article"><meta property="og:site_name" content="TATI Collection"><meta property="og:url" content="{u}"><meta property="og:title" content="{E(tt)}"><meta property="og:description" content="{E(mo)}"><meta property="og:image" content="{W}img/{anh}.jpg"><meta property="og:locale" content="vi_VN"><meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">{json.dumps(ld,ensure_ascii=False)}</script><style>{f}{c}</style></head><body class="tt1">
<header id="hd" class="on"><a class="lk" href="{sau}"><img src="{sau}img/logo-ngang.svg" alt="TATI Collection"></a><div class="nx"><a href="{sau}">Trang chủ</a><a href="{sau}tin-tuc/">Tin tức</a><a href="{sau}#lien-he">Liên hệ</a></div></header>
{noi_}
{ft}{kchat(da)}</body></html>'''
for x in TIN:
    d=f'{G}/site/tin-tuc/{x["s"]}';os.makedirs(d,exist_ok=True);open(d+'/index.html','w',encoding='utf8').write(trang(x['st'],x['m'],x['u'],x['a'],x['ld'],x['h'],da=x['da']))
ds=(bang('pho-song','Tin tức và sự kiện','Chuyện của thành phố, của dự án và của người mua nhà','50% 62%')+f'<div class="band"><div class="tin">{tn}</div></div>').replace('src="img/','src="../img/').replace('href="tin-tuc/','href="').replace('<h2>Tin','<h1>Tin').replace('kiện</h2>','kiện</h1>')
open(G+'/site/tin-tuc/index.html','w',encoding='utf8').write(trang('Tin tức bất động sản Đà Nẵng, Hội An','Tin dự án, hạ tầng, du lịch và kinh nghiệm mua nhà tại Đà Nẵng, Hội An do TATI Collection tổng hợp, ghi rõ nguồn và ngày.',W+'tin-tuc/','pho-song',{'@context':'https://schema.org','@type':'CollectionPage','name':'Tin tức TATI Collection','url':W+'tin-tuc/','hasPart':[{'@type':'NewsArticle','headline':x['t'],'url':x['u']} for x in TIN]},'<main class="muc">'+ds+'</main>','../'))
from bai_du_an import BAI
import trang_du_an
usd=trang_du_an.tao(G,W,ZL,P,TIN,BAI,fonts,css2,body[body.index('<footer>'):body.index('<button id="cb"')].replace('src="img/','src="../../img/'),DANG,kchat)
us=[W]+usd+[W+'tin-tuc/']+[x['u'] for x in TIN]
open(G+'/site/sitemap.xml','w').write('<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'+''.join(f'<url><loc>{u}</loc><lastmod>{DANG}</lastmod></url>' for u in us)+'</urlset>\n')
open(G+'/site/robots.txt','w').write('User-agent: *\nAllow: /\n\n'+''.join(f'User-agent: {b}\nAllow: /\n\n' for b in('Googlebot','Bingbot','OAI-SearchBot','ChatGPT-User','GPTBot','PerplexityBot','ClaudeBot'))+f'Sitemap: {W}sitemap.xml\n')
open(G+'/site/llms.txt','w',encoding='utf8').write('# TATI Collection\n\n> Thương hiệu phân phối nhà ở của Công ty Cổ phần Đầu tư Địa ốc Tati (Tatiland) tại Đà Nẵng, Hội An. Văn phòng 23 - 25 Nguyễn Phước Lan, Đà Nẵng. Hotline 0901 654 999. Email lienhe@tati-collection.com.\n\n## Dự án đang giới thiệu\n'+''.join(f'- {p["n"]}: {p["l"]}. {p["t"]}.\n' for p in P.values())+'\n## Trang dự án\n'+''.join(f'- [{P[k]["n"]}]({W}du-an/{k}/): {b["mo"]}\n' for k,b in BAI.items())+'\n## Tin tức\n'+''.join(f'- [{x["t"]}]({x["u"]}): {x["m"]}\n' for x in TIN))

K='7c1e5b0a94f24d3e8a6fd2c95be0713a'
open(f'{G}/site/{K}.txt','w').write(K)  # khoa IndexNow (Bing), cong khai theo quy dinh
