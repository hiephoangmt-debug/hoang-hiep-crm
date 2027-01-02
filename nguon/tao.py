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
import sys;sys.path.insert(0,G+'/nguon')
from du_an_fpt import P as PFPT
P={k:v for k0,v0 in P.items() for k,v in ([(k0,v0)]+(list(PFPT.items()) if k0=='sun-solar' else []))}
from du_an_hoiana import P as PHOI,sap,rm
from du_an_filmore import P as PFM
P=sap({**P,**PHOI,**PFM})  # moi ra mat dung truoc
ZL='https://zalo.me/0904567009'
nav=[('gioi-thieu','Giới thiệu'),('bo-suu-tap','Bộ sưu tập'),('ban-do','Bản đồ'),('su-kien','Tin tức'),('tuyen-dung','Tuyển dụng'),('van-hoa','Văn hóa'),('lien-he','Liên hệ')]
nv=''.join(f'<a href="#{a}">{b}</a>' for a,b in nav)
def im(f,a,c='',l=1): return f'<span class="im {c}"><img src="img/{f}.jpg" alt="{a}"{" loading=lazy" if l else ""}></span>'
from bai_du_an import BAI as BD
lkd=lambda k:f'du-an/{k}/' if k in BD else f'#{k}'
the=''.join(f'<a class="th" href="{lkd(k)}" data-k="{k}">{im(p["h"],p["n"])}<h3>{p["n"]}</h3><p>{p["l"]}</p><small>{p["t"]}</small><small class="rm">{rm(k)}</small></a>' for k,p in P.items())
noi=''.join(x+'</a>' for x in the.split('</a>') if any(f'data-k="{k}"' in x for k in('sun-saphia','fours-tower','s-light-tower','casamia-balanca')))
# ban do: the trai, the phai
L=['symphony-5','spana-tower','cora-tower','fours-tower'];R=['sun-solar','sun-galaxy','s-light-tower','sun-saphia','casamia-balanca'];Y=[80,233,386,539,600]
D={'sun-solar':(505,190),'symphony-5':(502,55),'spana-tower':(472,459),'cora-tower':(507,489),'fours-tower':(586,546),'sun-galaxy':(545,303),'s-light-tower':(537,448),'sun-saphia':(678,471),'casamia-balanca':(700,606)}
Mb={'sun-solar':(38,25),'symphony-5':(38.7,6.06),'sun-galaxy':(47.46,49.43),'s-light-tower':(45.84,74.64),'spana-tower':(32.68,76.51),'cora-tower':(39.77,81.74),'sun-saphia':(74.57,78.69),'fours-tower':(55.78,91.74),'casamia-balanca':(88,96)}
so={k:n+1 for n,k in enumerate(P)}
ln=''.join(f'<path d="M{x} {Y[n]}L{D[k][0]} {D[k][1]}"/>' for A,x in((L,262),(R,878)) for n,k in enumerate(A))
pin=''.join(f'<a class="ch" href="#{k}" aria-label="{P[k]["n"]}" style="--x:{D[k][0]/11.4:.2f}%;--y:{D[k][1]/6.2:.2f}%;--a:{Mb[k][0]}%;--b:{Mb[k][1]}%"><i>{so[k]}</i></a>' for k in P if k in D)
def cd(k,s,n): p=P[k];return f'<a class="bc {s}" href="#{k}" style="--t:{Y[n]/6.2:.2f}%;order:{so[k]}"><i>{so[k]}</i><img src="img/{p["h"]}.jpg" alt="" loading="lazy"><b>{p["n"]}</b><small>{p["m"]}</small></a>'
KV=[('Bên sông Hàn',['sun-galaxy','symphony-5','sun-solar','the-filmore-da-nang']),('Hòa Xuân',['s-light-tower','fours-tower','cora-tower','spana-tower']),('Khu FPT City',['fpt-plaza-4','fpt-plaza-3']),('Ven biển',['sun-saphia','hoiana-beach-villas','casamia-balanca'])]
bd='<div class="mpk"><div class="mps"><button type="button" data-b="dn" aria-pressed="true">Toàn cảnh</button>'+''.join(f'<h3>{t}</h3>'+''.join(f'<button type="button" data-b="{k}" aria-pressed="false">{P[k]["n"]}</button>' for k in ks) for t,ks in KV)+'</div><label class="mpc">Chọn dự án<select><option value="dn">Toàn cảnh</option>'+''.join(f'<optgroup label="{t}">'+''.join(f'<option value="{k}">{P[k]["n"]}</option>' for k in ks)+'</optgroup>' for t,ks in KV)+'</select></label><div class="mpm"><div id="bando"></div><div id="bdt" hidden></div></div></div><p class="nt">Vị trí Hoiana Beach Villas là tương đối.</p>'
import sys;sys.path.insert(0,G+'/nguon')
from tin import TIN,DANG
def the_tin(x,c='',l=1): return f'<a class="tn {c}" href="tin-tuc/{x["s"]}/">{im(x["a"],x["alt"],"",l)}<span class="tx">{"<time>"+x["ng"]+"</time>" if x["ng"] else ""}<b>{x["t"]}</b><span>{x["m"].split(". ")[0].rstrip(".")}.</span><i>Đọc bài</i></span></a>'
tn=the_tin(TIN[0],'to',0)+''.join(the_tin(x) for x in TIN[1:10])+''.join(the_tin(x,'to ng' if i%2 else 'to') for i,x in enumerate(TIN[10:],1))
from tin_chungnhan import GT as CNGT
import viec_lam as VLM
import cam_nang as CNG
from van_hoa import VH,EN as VHEN
import tuyen_dung as TDg
def the_vh(x,c='',l=1): return f'<a class="tn {c}" href="van-hoa/{x["s"]}/">{im(x["a"],x["alt"],"",l)}<span class="tx"><time>{x["ng"] or x["lo"]}</time><b>{x["t"]}</b><span>{x["m"]}</span><i>Đọc câu chuyện</i></span></a>'
def vh_nam():
    """chia theo nam, moi nhat truoc; bai khong ro ngay gom vao cuoi"""
    nh={}
    for x in VH: nh.setdefault(x['ng'][6:] or '',[]).append(x)
    ks=sorted((k for k in nh if k),reverse=True)+([''] if '' in nh else [])
    ten=lambda k:f'Năm {k}' if k else 'Chuyện thường ngày'
    r='<div class="nam" role="group" aria-label="Chọn năm">'+''.join(f"""<button type="button" onclick="document.getElementById('n{k or 'tn'}').scrollIntoView({{behavior:'smooth'}})">{k or ten(k)}</button>""" for k in ks)+'</div>'
    for j,k in enumerate(ks):
        L=nh[k];n=len(L)
        if n==1: o=the_vh(L[0],'to');c=''
        elif n==2: o=''.join(map(the_vh,L));c=' hai'
        elif n%3==2 and n>5: o=the_vh(L[0],'to')+''.join(map(the_vh,L[1:-1]))+the_vh(L[-1],'to ng');c=''
        elif n%3==1: o=the_vh(L[0],'to')+''.join(map(the_vh,L[1:]));c=''
        else: o=''.join(map(the_vh,L));c=' nam5' if n%3==2 else ''
        r+=f'<h2 class="vhn" id="n{k or "tn"}">{ten(k)}</h2><div class="tin{c}">{o}</div>'
    return r
vhn=vh_nam()
tn2=''.join(the_tin(x) for x in TIN[:3])
def bang(a,b,h,p='50% 50%'): return f'<div class="tdb"><img src="img/{a}.jpg" alt="" style="object-position:{p}"><h2>{b}</h2><p>{h}</p></div>'
CH=[('vh2-hop','Cả đội trong buổi họp tại văn phòng Tatiland','Mỗi tuần bắt đầu bằng một lần ngồi lại','Đầu tuần, chúng tôi chào cờ rồi vào họp. Người vừa có giao dịch kể lại vì sao khách chọn mình. Người chưa có thì nói thẳng mình đang vướng ở đâu.','Không ai phải tự mò mẫm một mình. Dự án mới nào cũng có buổi đào tạo riêng, để ai ra gặp khách cũng hiểu rõ điều mình nói.'),
('vh3-co-vang','Đội ngũ Tatiland và những lá cờ vàng trong ngày ra quân','Ngày ra quân, cả đội là một','Áo giống nhau, cờ vàng giương cao, và một mục tiêu chung. Ngày ra quân luôn là ngày nhiều tiếng cười nhất, dù phía trước là những tuần bận nhất.','Người đi trước kéo người đi sau. Người mới được đứng cạnh người giỏi nhất ngay từ dự án đầu tiên.'),
('vh2-best-seller','Lễ vinh danh Best Seller năm 2025 của Tatiland','Nỗ lực được gọi tên','Cuối mỗi chặng, chúng tôi dừng lại để cảm ơn. Có hoa, có giấy khen, có cả hội trường đứng lên vỗ tay cho một người vừa vượt qua chính mình.','Phía sau mỗi cái tên trên sân khấu là nhiều tháng gọi điện, đi xem nhà giữa trưa nắng và những lần bị từ chối mà vẫn đi tiếp.'),
('vh2-chay-bo','Đội ngũ Tatiland chạy bộ cùng nhau trên đường phố Đà Nẵng','Khỏe cùng nhau thì mới đi xa','Có buổi chiều chúng tôi bỏ điện thoại lại, xỏ giày và chạy. Có hôm ra sân bóng, đỏ một bên, trắng một bên, thua thì mời nước.','Nghề này cần sức bền. Chúng tôi rèn nó trên đường chạy trước khi mang vào công việc.'),
('vh3-chung-tay','Các thành viên Tatiland chụm tay trong đêm tiệc','Và luôn có một bàn tay đặt lên tay mình','Chín năm qua có mùa thuận, có mùa ngược. Điều giữ chúng tôi ở lại không nằm trên bảng thành tích, mà ở những bữa cơm chung, những chuyến đi, những lần chụm tay hô to rồi cười.','Nếu bạn đang tìm một nơi để làm việc hết mình và được là chính mình, hãy đến ngồi thử với chúng tôi một buổi sáng thứ Hai.')]
chuyen=''.join(f'<article>{im(a,b)}<div><h3>{t}</h3><p>{x}</p><p>{y}</p></div></article>' for a,b,t,x,y in CH)
vh=[('doi-ngu-dinh-son-tra','Đỉnh Sơn Trà','23/11/2026'),('vh2-bien','Cả đội bên bờ biển Đà Nẵng',''),('vh3-tong-ket','Hội nghị tổng kết',''),('vh3-khen-thuong','Khen thưởng tại văn phòng',''),('vh3-bong-da','Giao hữu bóng đá',''),('vh3-len-duong','Lên đường đi cùng nhau',''),('vh2-bac-thang','Một ngày mặc áo trắng',''),('vh3-ra-quan-fpt','Ra quân dự án',''),('vh3-ky-ket','Lễ ký kết phân phối','')]
vv=''.join(f'<figure>{im(a,b)}<figcaption>{b}{f"<small>{c}</small>" if c else ""}</figcaption></figure>' for a,b,c in vh)
body=f'''<header id="hd"><a class="lk" href="#trang-chu"><img src="img/tc-mau.svg" alt="TATI Collection"></a><nav aria-label="Menu chính">{nv}</nav><div id="np" role="navigation" aria-label="Mục trong trang dự án"><button type="button" data-t="p-tq">Tổng quan</button><button type="button" data-t="p-ha">Hình ảnh</button><button type="button" data-t="p-vt">Vị trí</button><button type="button" data-t="lien-he">Liên hệ</button></div><button id="mo" type="button" aria-haspopup="dialog">Menu<span class="bar"></span></button></header>
<dialog id="mn" aria-label="Menu"><div><div class="mnd"><img src="img/tc-trang.svg" alt="TATI Collection"><button id="dg" type="button" aria-label="Đóng"></button></div><div class="mnl"><a href="#trang-chu">Trang chủ</a>{nv}</div><div class="mnc"><a class="btn w" href="tel:0904567009">0904 567 009</a><a class="btn f" href="https://zalo.me/0904567009" target="_blank" rel="noopener">Nhắn Zalo</a><p>23 - 25 Nguyễn Phước Lan, Đà Nẵng</p></div></div></dialog>
<main id="home">
<section class="hero" id="trang-chu"><img class="nen" src="img/da-nang-lon.jpg" alt="Sông Hàn, Cầu Rồng và thành phố Đà Nẵng nhìn từ trên cao" fetchpriority="high"><div class="ht"><h1 class="td3"><span class="t1">Sống trọn</span> <span class="t2">Đà Nẵng</span> <span class="t3">bên sông, bên biển và giữa phố</span></h1><p>Bộ sưu tập nhà ở tuyển chọn tại Đà Nẵng và Hội An.</p><a class="btn f" href="#bo-suu-tap">Xem bộ sưu tập</a></div>
<div class="o3"><a href="#bo-suu-tap"><img src="img/o-song.jpg" alt="Sông Hàn và cầu Trần Thị Lý"><b>Bên sông</b></a><a href="#bo-suu-tap"><img src="img/cat-bien.jpg" alt="Bãi biển và rừng Sơn Trà nhìn từ trên cao"><b>Bên biển</b></a><a href="#bo-suu-tap"><img src="img/pho-song.jpg" alt="Phố ven sông Hàn" style="object-position:82% 50%"><b>Giữa phố</b></a></div></section>
<section class="band ab mo"><h2>Từ Đà Nẵng, chúng tôi đi chinh phục những đỉnh cao mới</h2><p class="ld">Chín năm, hơn một trăm con người, một lá cờ. TATI Collection gom về một mối những công trình xứng tầm nhất bên sông, bên biển và giữa lòng thành phố.</p><div class="row"><a class="btn" href="#gioi-thieu">Câu chuyện của chúng tôi</a></div></section>
<section class="band nb8"><h2>Dự án nổi bật</h2><p class="sp">Bên biển, giữa phố, ngã ba sông và rừng dừa Hội An: bốn cách sống khác nhau để bạn bắt đầu.</p><div class="lt">{noi}</div><div class="row"><a class="btn f" href="#bo-suu-tap">Xem cả mười ba dự án</a><a class="btn" href="#ban-do">Xem trên bản đồ</a></div></section>
<section class="hu"><h2>Cách chúng tôi đồng hành</h2><ol class="bc3"><li><b>Nghe trước</b><span>Bạn mua để ở, nghỉ dưỡng hay cho thuê, ngân sách bao nhiêu, có cần vay không.</span></li><li><b>Đặt cạnh nhau</b><span>Những căn hợp nhất nằm trên cùng một bảng: vị trí, diện tích, tiến độ, giá, điều khoản.</span></li><li><b>Đi xem thật</b><span>Hẹn ngày ra công trường hoặc nhà mẫu, xem tận mắt rồi mới quyết định.</span></li></ol></section>
<section class="band"><h2>Tin mới</h2><div class="tin">{tn2}</div><div class="row"><a class="btn" href="#su-kien">Xem tất cả tin</a></div></section>
<section class="dv"><img src="img/vh3-co-vang.jpg" alt="Đội ngũ Tatiland ngày ra quân" loading="lazy"><div><h2>Đi cùng những người dám đi xa</h2><div class="row"><a class="btn w" href="#van-hoa">Văn hóa và con người</a><a class="btn f" href="#tuyen-dung">Tuyển dụng tháng 12</a></div></div></section>
</main>
<section class="gt" data-v id="gioi-thieu" hidden><div class="gd"><img src="img/doi-ngu-dinh-son-tra.jpg" alt="Đội ngũ Tatiland trên đỉnh Sơn Trà, 23/11/2026"><h2><span class="tay">Khát vọng</span>Từ Đà Nẵng, chúng tôi đi <br>chinh phục những đỉnh cao mới</h2></div>
<div class="gv"><p class="ld">Ngày 23/11/2017, chúng tôi bắt đầu ở Đà Nẵng với một niềm tin: người miền Trung hoàn toàn có thể dựng nên một thương hiệu bất động sản đứng ngang hàng với những tên tuổi lớn nhất cả nước.</p><p>Niềm tin ấy đưa chúng tôi đi qua chín năm. Có những mùa gió thuận, có những mùa phải chèo ngược dòng. Nhưng chưa năm nào chúng tôi cho phép mình đứng yên.</p></div>
<div class="ck"><article><div class="xe"><img src="img/pho-song.jpg" alt="Phố ven sông Hàn, Đà Nẵng" loading="lazy"><i class="lgx" aria-hidden="true"></i></div><div><h3>Bắt đầu từ thành phố mình yêu</h3><p>Đà Nẵng có một dòng sông chảy giữa lòng phố, một bờ biển dài nhìn ra bán đảo Sơn Trà, và một nhịp sống khiến người đi xa muốn quay về. Chúng tôi lớn lên cùng thành phố này, đi qua từng con đường mới mở, từng cây cầu vừa nối nhịp.</p><p>Vì vậy, khi đưa bạn tới một căn nhà, chúng tôi không chỉ nói về diện tích và giá. Chúng tôi kể được buổi sáng ở đó có nắng từ hướng nào, chiều về nghe gió sông hay gió biển, vài năm nữa khu phố quanh nhà sẽ đổi khác ra sao.</p></div></article><article><div class="xe"><img src="img/vh-dao-tao.jpg" alt="Đội ngũ trong buổi đào tạo sản phẩm" loading="lazy"><i class="lgx" aria-hidden="true"></i></div><div><h3>Vững vàng trong những ngày gió ngược</h3><p>Thị trường có lúc lặng đến mức chỉ còn tiếng điện thoại của chính mình. Những ngày ấy, chúng tôi chọn ngồi lại học: học pháp lý, học sản phẩm, học cách lắng nghe khách hàng kỹ hơn.</p><p>Nghề này không dành cho người muốn đi đường tắt. Ai ở lại được qua mùa khó thì khi mùa thuận tới sẽ đi rất xa. Đội ngũ của chúng tôi được rèn lên như thế.</p></div></article><article><div class="xe"><img src="img/vh-co.jpg" alt="Đội ngũ Tatiland cùng lá cờ trên đường lên Sơn Trà" loading="lazy"><i class="lgx" aria-hidden="true"></i></div><div><h3>Hơn một trăm con người, một lá cờ</h3><p>Sinh nhật chín tuổi, cả đội cùng nhau đi bộ lên đỉnh Sơn Trà. Người đi nhanh chờ người đi chậm, người khỏe kéo người mệt, và tất cả cùng lên tới nơi. Chúng tôi làm việc cũng theo cách đó.</p><p>Ở đây có người đã nhiều năm trong nghề, có người vừa rời ghế nhà trường. Điểm chung là dám đặt một mục tiêu lớn hơn sức mình hôm nay, rồi lớn lên cho bằng mục tiêu ấy.</p></div></article><article><div class="xe"><img src="img/light-tong.jpg" alt="S-Light Tower bên ngã ba sông, phối cảnh" loading="lazy"><i class="lgx" aria-hidden="true"></i></div><div><h3>TATI Collection, đỉnh cao tiếp theo</h3><p>TATI Collection ra đời khi chúng tôi muốn làm một điều khó hơn: không bán thật nhiều dự án, mà tuyển chọn. Mỗi công trình trong bộ sưu tập phải trả lời được ba câu hỏi. Vị trí này mười năm nữa còn quý không? Người ở có thật sự sống thoải mái không? Chủ đầu tư có đủ sức đi tới cùng không?</p><p>Từ căn hộ bên sông Hàn, tháp nhìn ra biển Sơn Thủy, tới những căn nhà nép giữa rừng dừa Hội An, chúng tôi muốn mỗi lựa chọn đều xứng đáng với công sức cả đời của người mua.</p></div></article></div>
<div class="ba"><div><h3>Tâm huyết</h3><p>Sau mỗi bản hợp đồng là tiền dành dụm của cả một gia đình. Vì thế chúng tôi đi tận công trường, hiểu tận chính sách, và nói thẳng khi căn nhà chưa hợp với bạn.</p></div><div><h3>Con người</h3><p>Những người trẻ dám đặt mục tiêu lớn và chịu đi đến cùng. Người mới bắt đầu từ con số không đã có người đi trước kèm từng bước. Giới hạn ở đây được đặt ra để vượt qua.</p></div><div><h3>Sản phẩm</h3><p>Chúng tôi đồng hành cùng những chủ đầu tư lớn như Sun Group, Đạt Phương, và chỉ đưa vào bộ sưu tập những dự án đủ tầm để đi cùng bạn nhiều năm.</p></div></div>
{CNGT}
<div class="hu"><h2>Điều bạn có thể trông đợi</h2><ul><li>Được dẫn đi xem tận nơi trước khi quyết định.</li><li>Nghe cả điểm mạnh lẫn điểm chưa hợp của từng căn.</li><li>Biết rõ tiến độ thanh toán, chi phí và giấy tờ cần có.</li><li>Có một người theo cùng bạn từ lần xem đầu tới ngày nhận nhà.</li></ul></div>
<figure style="max-width:640px;margin:clamp(34px,4vw,56px) auto clamp(52px,9vw,130px);padding:0 16px"><img width="1200" height="1500" src="/img/cs-nam-buoc-moi.jpg?v=2" alt="5 bước mua nhà cùng TATI Collection: lắng nghe nhu cầu, chọn nhà phù hợp, đi xem tận nơi, rõ chi phí và giấy tờ, theo tới ngày nhận nhà" loading="lazy" style="display:block;width:100%;height:auto"></figure>
<div class="gk"><p>Đích đến của chúng tôi: trở thành cái tên đầu tiên người ta nghĩ tới khi tìm một nơi ở tại miền Trung. Và chúng tôi sẽ đi tới đó cùng bạn.</p><a class="btn w" href="#bo-suu-tap">Xem bộ sưu tập</a></div></section>
<section class="muc" id="bo-suu-tap" data-v hidden>{bang('da-nang-lon','Bộ sưu tập','Bạn muốn mở cửa ra thấy sông, thấy biển hay thấy phố?','50% 60%')}<div class="band"><div class="gth"><p class="ld2">Mỗi người có một nơi muốn trở về. Chúng tôi giúp bạn tìm ra nơi đó.</p><p>Bộ sưu tập của TATI trải từ trung tâm Đà Nẵng xuống Hòa Xuân, ra biển Ngũ Hành Sơn và vào tới rừng dừa Hội An và bãi biển phía nam phố cổ. Có căn hộ nhỏ cho người mua nhà lần đầu, có biệt thự bên sông cho gia đình nhiều thế hệ. Dự án mới ra mắt đứng trước, bạn chọn một dự án để xem chi tiết.</p></div><div class="lt">{the}</div></div></section>
<section class="muc" id="ban-do" data-v hidden>{bang('cat-bien','Các dự án đang phân phối','Chọn một dự án để phóng tới nơi.','50% 50%')}<div class="band"><div class="gth"><p class="ld2">Chọn nhà, trước hết là chọn nơi mình muốn sống.</p><p>Các dự án nằm ở ba vùng: bên sông Hàn, khu đô thị Hòa Xuân và dải ven biển kéo về Hội An. Bạn bấm vào tên dự án, bản đồ sẽ đưa tới đúng nơi để xem quanh đó có gì, đường nào gần nhà, đường nào ra biển.</p></div>{bd}</div></section>
<section class="muc" id="su-kien" data-v hidden>{bang('pho-song','Tin tức và sự kiện','Chuyện của thành phố, của dự án và của người mua nhà','50% 62%')}<div class="band"><div class="gth"><p class="ld2">Tin nào cũng ghi rõ nguồn, ngày và điều gì còn chờ xác nhận.</p><p>Chúng tôi chọn những tin có ích cho người đang tìm nhà: dự án mới, hạ tầng sắp làm, trường học, du lịch và chính sách. Mỗi bài viết gọn, có con số để bạn tự đánh giá.</p></div><div class="tin">{tn}</div></div></section>
<section class="td muc" id="tuyen-dung" data-v hidden>{bang('da-nang-lon','<span class="tay">Bứt phá</span>Từ người mới đến người dẫn đầu',TDg.PH,'20% 80%')}<div class="band td">{TDg.NHANH}{TDg.GT}{im('vh3-ao-xanh','Đội ngũ Tatiland trước văn phòng 23 - 25 Nguyễn Phước Lan')}{TDg.BA}{TDg.VT}<div class="th-ang" role="tablist" id="tt" aria-label="Tuyển dụng theo tháng"></div><div id="tb" role="tabpanel">{VLM.bac()}</div>{TDg.SAU}<div class="bai tdb2">{CNG.muc()}</div><div class="hs" id="ho-so"><h2>{TDg.HS[0]}</h2><p>{TDg.HS[1]}</p><form id="hsf" novalidate><label>Họ tên<input name="ten" maxlength="60" autocomplete="name" required></label><label>Số Zalo<input name="so" type="tel" inputmode="tel" maxlength="16" autocomplete="tel" required></label><label>Email, nếu có<input name="email" type="email" maxlength="100" autocomplete="email"></label><label>Vị trí<select name="vt" id="hsv"></select></label><label class="ca">Lời nhắn, nếu có<textarea name="loi" rows="3" maxlength="800"></textarea></label><label class="ca tep" id="hst"><input name="tep" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"><b>Tệp hồ sơ, nếu có</b><span>PDF, Word hoặc ảnh, tối đa 8 MB</span></label><input class="bay" name="web" tabindex="-1" autocomplete="off" aria-hidden="true"><input type="hidden" name="ng"><button class="btn f ca">Gửi hồ sơ</button><p class="ca bao" id="hsb" aria-live="polite"></p></form><p class="nt">Hồ sơ chỉ dùng cho việc tuyển dụng của TATI Collection và được xóa khỏi máy chủ web sau 180 ngày.</p></div><p class="tdm ket">{TDg.KET}</p><div class="row"><button class="btn f" type="button" id="tds">{TDg.CSE}</button><a class="btn" href="tel:0904567009">Gọi ứng tuyển</a><a class="btn" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo</a></div></div></section>
<section class="muc" id="van-hoa" data-v hidden>{bang('vh3-dong-doi','<span class="tay">Cùng nhau</span>Văn hóa và con người','Học cùng nhau, ra quân cùng nhau, vui cùng nhau','50% 78%')}<div class="band"><div class="gth"><p class="ld2">Một thương hiệu lớn được dựng lên từ những người chịu đi cùng nhau đủ lâu.</p><p>Chín năm qua, đội ngũ của chúng tôi lớn lên qua từng dự án, từng mùa thị trường. Dưới đây là vài câu chuyện nhỏ về cách chúng tôi làm việc, ăn mừng và chăm nhau mỗi ngày.</p></div>
{vhn}
<h3 class="vhd">Những ngày bên nhau</h3><div class="vh">{vv}</div></div></section>
<main id="pj" hidden></main>
<section class="ct" id="lien-he"><img src="img/pho-song.jpg" alt="Sông Hàn buổi sáng" loading="lazy"><div><h2>Hẹn một buổi xem nhà</h2><p>Bạn kể nhu cầu, chúng tôi sắp lịch đi xem tận nơi.</p><a class="tel" href="tel:0904567009">0904 567 009</a><div class="row"><a class="btn f" href="tel:0904567009">Gọi ngay</a><a class="btn w" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo</a><a class="btn w" href="https://www.facebook.com/profile.php?id=61598431494652" target="_blank" rel="noopener">Trang Facebook</a></div></div></section>
<footer><img src="img/tc-trang.svg" alt="TATI Collection"><dl><div><dt>Văn phòng</dt><dd>23 - 25 Nguyễn Phước Lan, Đà Nẵng</dd></div><div><dt>Hotline</dt><dd><a href="tel:0904567009">0904 567 009</a></dd></div><div><dt>Email</dt><dd><a href="mailto:lienhe@tati-collection.com">lienhe@tati-collection.com</a></dd></div><div><dt>Facebook</dt><dd><a href="https://www.facebook.com/profile.php?id=61598431494652" target="_blank" rel="noopener">TATI Collection</a></dd></div></dl><p>Thuộc Công ty Cổ phần Đầu tư Địa ốc Tati (Tatiland). Hình phối cảnh mang tính minh họa. Thông tin dự án để tham khảo, không thay cho tài liệu của chủ đầu tư.</p></footer>
<div class="nb"><a class="fb" href="https://www.facebook.com/profile.php?id=61598431494652" target="_blank" rel="noopener" aria-label="Facebook TATI Collection">FB</a><a class="zl" href="{ZL}" target="_blank" rel="noopener" aria-label="Nhắn Zalo 0904 567 009">Zalo</a><a href="tel:0904567009" aria-label="Gọi 0904 567 009"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.6 1.6a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2.2 2A17 17 0 0 1 3 5.2 2 2 0 0 1 5 3z"/></svg></a></div><script>addEventListener('scroll',(y=>()=>{{const n=scrollY;if(Math.abs(n-y)>8){{document.body.classList.toggle('cuon',n>y&&n>200);y=n}}}})(scrollY),{{passive:true}})</script>
<button id="cb" type="button" aria-expanded="false" aria-controls="cp" aria-label="Mở chat"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v12H9l-5 4z"/></svg><span>Chat</span></button>
<section id="cp" aria-label="Trợ lý TATI" hidden><header><b>Trợ lý TATI</b><button type="button" id="cx" aria-label="Đóng">×</button></header><div id="cl" aria-live="polite"></div><div id="cg"></div><form id="cf"><input id="ci" autocomplete="off" placeholder="Hỏi về dự án, vị trí, giá..." aria-label="Câu hỏi"><button>Gửi</button></form><small class="luu">Nội dung chat được lưu để đội tư vấn liên hệ lại khi bạn để số điện thoại.</small></section>
<script>
const P={json.dumps(P,ensure_ascii=False)},TR={json.dumps(list(BD))},TV="";
{js}
</script>
<script>const CHAT={{da:"",ten:"",muc:TV||"trang-chu"}}</script><script src="/thu-vien/tro-ly.js?v=4" defer></script><script src="thu-vien/luot.js" defer></script></body>
</html>'''
DGG={'gioi-thieu':'gioi-thieu/','bo-suu-tap':'bo-suu-tap/','ban-do':'ban-do/','su-kien':'tin-tuc/','tuyen-dung':'tuyen-dung/','van-hoa':'van-hoa/','lien-he':'lien-he/','trang-chu':'./'}
body=re.sub(r'href="#([a-z-]+)"',lambda m:f'href="{DGG[m[1]]}"' if m[1] in DGG else m[0],body)
open(F,'w',encoding='utf8').write(head+css+mmcss+'</style>\n</head>\n<body>\n'+mm+'\n'+body)

# ---- trang tin tuc rieng, sitemap, robots, llms.txt ----
import html,glob
W='https://tati-collection.com/';E=lambda x:html.escape(x,quote=True)
def rel(x): return re.sub(r'url\((font|img)/',r'url(../../\1/',x)
fonts=rel(head[head.index('<style>')+7:]);css2=rel(css)
def dv_khoi(d):
    n=f'<figcaption>{d["n"]}</figcaption>' if d.get('n') else ''
    if 'cot' in d: mx=max(v for _,v,_ in d['cot']);return '<figure class="cotb">'+''.join(f'<div><span>{a}</span><b>{c}</b><i style="--w:{v/mx*100:.1f}%"></i></div>' for a,v,c in d['cot'])+n+'</figure>'
    if 'so' in d: return '<div class="so3">'+''.join(f'<div><b>{a}</b><span>{b}</span></div>' for a,b in d['so'])+'</div>'
    if 'dong' in d: return '<figure class="dongb"><ol>'+''.join(f'<li><b>{a}</b><span>{b}</span></li>' for a,b in d['dong'])+'</ol>'+n+'</figure>'
    if 'h3' in d: return f'<h3>{d["h3"]}</h3>'
    if 'trich' in d: return f'<blockquote class="tri"><p>{d["trich"]}</p></blockquote>'
    if 'luoi' in d: return '<div class="luoi">'+''.join(f'<figure class="hinhb"><img src="../../img/{h}" alt="{E(c)}" loading="lazy"><figcaption>{c}</figcaption></figure>' for h,c in d['luoi'])+'</div>'
    if 'vid' in d: return f'<figure class="vidb"><video controls preload="none" playsinline width="720" height="1280" poster="/video/{d["b"]}" src="/video/{d["vid"]}" aria-label="{E(d["n"])}"></video>{n}'+(f'<p class="fbk"><a href="{d["fb"]}" target="_blank" rel="noopener">{d["fbn"]}</a></p>' if d.get('fb') else '')+'</figure>'
    if 'hinh' in d: return f'<figure class="hinhb{" v" if d.get("v") else ""}"><img src="../../img/{d["hinh"]}" alt="{E(d["n"])}" loading="lazy">{n}</figure>'
    if 'map' in d: return f'<figure class="mapb"><div class="mapt" data-l="{d.get("l",0)}" data-d="{E(json.dumps(d["map"],ensure_ascii=False))}"><ul>'+''.join(f'<li>{x[0]}</li>' for x in d['map'])+'</ul></div>'+n+'</figure>'
def doan(d): return dv_khoi(d) if isinstance(d,dict) else '<dl class="bg">'+''.join(f'<div><dt>{a}</dt><dd>{b}</dd></div>' for a,b in d)+'</dl>' if isinstance(d,list) else f'<p>{d}</p>'
iso=lambda n:f'{n[3:]}-{n[:2]}' if len(n)==7 else f'{n[6:]}-{n[3:5]}-{n[:2]}'
ngay=lambda n:f'Tin {"tháng" if len(n)==7 else "ngày"} <time datetime="{iso(n)}">{n}</time>. ' if n else ''
import tin_sau2 as TS
import shutil
for v in('/site','/site/en'): shutil.rmtree(G+v+'/tin-tuc/tatiland-dai-ly-phan-phoi-chinh-thuc-2026',ignore_errors=True)
for v in('/site','/site/en'): shutil.rmtree(G+v+'/van-hoa/chuc-mung-tran-van-vu-penthouse-spana-tower',ignore_errors=True)
for x in TIN:
    lq=[y for y in TIN if y is not x and y['da'] and y['da']==x['da']];lq=(lq+[y for y in TIN if y is not x and y not in lq and not y['da']])[:3]
    u=f'{W}tin-tuc/{x["s"]}/';pj=P.get(x['da'])
    ld=[{'@context':'https://schema.org','@type':'NewsArticle','headline':x['t'],'description':x['m'],'image':[f'{W}img/{x["a"]}.jpg'],'datePublished':x.get('dg',DANG),'dateModified':x.get('sua',x.get('dg',DANG)),'inLanguage':'vi','mainEntityOfPage':u,'author':{'@type':'Organization','name':'TATI Collection','url':W},'publisher':{'@type':'Organization','name':'TATI Collection','logo':{'@type':'ImageObject','url':W+'apple-touch-icon.png?v=3'}}},
     {'@context':'https://schema.org','@type':'BreadcrumbList','itemListElement':[{'@type':'ListItem','position':1,'name':'Trang chủ','item':W},{'@type':'ListItem','position':2,'name':'Tin tức','item':W+'tin-tuc/'},{'@type':'ListItem','position':3,'name':x['t'],'item':u}]},
     {'@context':'https://schema.org','@type':'FAQPage','mainEntity':[{'@type':'Question','name':a,'acceptedAnswer':{'@type':'Answer','text':b}} for a,b in x['q']]}]
    if x.get('vid'): ld.append({'@context':'https://schema.org','@type':'VideoObject','name':x['t'],'description':x['m'],'thumbnailUrl':[W+'video/'+x['vid'][1]],'uploadDate':'2027-01-01T08:40:00+07:00','duration':x['vid'][2],'contentUrl':W+'video/'+x['vid'][0]})
    x['h']=f'''<main class="bai"><nav class="ddn" aria-label="Đường dẫn"><a href="../../">Trang chủ</a> / <a href="../">Tin tức</a></nav><h1>{x['t']}</h1><p class="ngay">{ngay(x['ng'])}Đăng bởi TATI Collection ngày {x.get('dgv','25/12/2026')}.</p><p class="tdfb"><a href="https://www.facebook.com/profile.php?id=61598431494652" target="_blank" rel="noopener">Theo dõi Facebook TATI Collection</a></p>
<span class="im"><img src="../../img/{x['a']}.jpg" alt="{E(x['alt'])}"></span>
<p class="mo1">{x['m']}</p><div class="dc1"><h2>Điểm chính</h2><ul>{''.join(f'<li>{k}</li>' for k in x['k'])}</ul></div>
{''.join(f'<section><h2>{h}</h2>'+''.join(map(doan,ds))+'</section>' for h,ds in x['b'])}
<section><h2>Câu hỏi thường gặp về {TS.TK[x['s']][0]}</h2><div class="hd">{''.join(f'<details{" open" if i==0 else ""}><summary><h3>{a}</h3></summary><p>{b}</p></details>' for i,(a,b) in enumerate(x['q']))}</div></section>
<p class="nt">Nguồn: {x['n']} Thông tin mang tính tham khảo tại ngày đăng, có thể thay đổi.</p>{'<p class="nt">'+TS.NG2[x['s']][0]+'</p>' if x['s'] in TS.NG2 else ''}
<section class="lq"><h2>Đọc thêm tin bất động sản Đà Nẵng</h2><ul>{''.join(f'<li><a href="../{y["s"]}/">{y["t"]}</a></li>' for y in lq)}</ul></section>
<div class="row"><a class="btn f" href="tel:0904567009">Gọi 0904 567 009</a><a class="btn" href="{ZL}" target="_blank" rel="noopener">Nhắn Zalo</a><a class="btn" href="https://www.facebook.com/profile.php?id=61598431494652" target="_blank" rel="noopener">Theo dõi trên Facebook</a>{f'<a class="btn" href="../../{lkd(x["da"])}">Xem trang {pj["n"]}</a>' if pj else ''}</div></main>'''
    x['ld']=ld;x['u']=u
KC=body[body.index('<button id="cb"'):body.index('<script>',body.index('<button id="cb"'))]
def kchat(da,muc=''): return KC+f'<script>const CHAT={{da:"{da}",ten:"{P[da]["n"] if da else ""}",muc:"{muc}"}}</script><script src="/thu-vien/tro-ly.js?v=4" defer></script>'
def trang(tt,mo,u,anh,ld,noi_,sau='../../',da='',muc='bai-tin'):
    f=fonts if sau=='../../' else fonts.replace('../../','../');c=css2 if sau=='../../' else css2.replace('../../','../')
    ft=body[body.index('<footer>'):body.index('<button id="cb"')].replace('src="img/',f'src="{sau}img/')
    return f'''<!DOCTYPE html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{E(tt)} | TATI Collection</title><meta name="description" content="{E(mo)}"><link rel="canonical" href="{u}"><meta name="robots" content="index,follow,max-image-preview:large"><link rel="icon" href="{sau}favicon.svg?v=3" type="image/svg+xml"><link rel="apple-touch-icon" href="{sau}apple-touch-icon.png?v=3"><meta name="theme-color" content="#2CA095"><meta property="og:type" content="article"><meta property="og:site_name" content="TATI Collection"><meta property="og:url" content="{u}"><meta property="og:title" content="{E(tt)}"><meta property="og:description" content="{E(mo)}"><meta property="og:image" content="{W}img/{anh}.jpg"><meta property="og:locale" content="vi_VN"><meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">{json.dumps(ld,ensure_ascii=False)}</script><style>{f}{c}</style></head><body class="tt1">
<header id="hd" class="on"><a class="lk" href="{sau}"><img src="{sau}img/tc-mau.svg" alt="TATI Collection"></a><div class="nx"><a href="{sau}">Trang chủ</a><a href="{sau}tin-tuc/">Tin tức</a><a href="{sau}lien-he/">Liên hệ</a></div></header>
{noi_}
{ft}{kchat('',muc)}<script src="{sau}thu-vien/ban-do-tin.js?v=2" defer></script><script src="{sau}thu-vien/luot.js" defer></script></body></html>'''
for x in TIN:
    d=f'{G}/site/tin-tuc/{x["s"]}';os.makedirs(d,exist_ok=True);open(d+'/index.html','w',encoding='utf8').write(trang(x['st'],x['m'],x['u'],x['a'],x['ld'],x['h'],da=x['da'],muc='he-so-k' if x['s']=='he-so-dieu-chinh-gia-dat-da-nang-2027' else 'bai-tin'))
for i,x in enumerate(VH):
    u=f'{W}van-hoa/{x["s"]}/';x['u']=u
    ld=[{'@context':'https://schema.org','@type':'Article','headline':x['t'],'description':x['m'],'image':[f'{W}img/{x["a"]}.jpg'],'datePublished':DANG,'dateModified':DANG,'inLanguage':'vi','mainEntityOfPage':u,'author':{'@type':'Organization','name':'TATI Collection','url':W},'publisher':{'@type':'Organization','name':'TATI Collection','logo':{'@type':'ImageObject','url':W+'apple-touch-icon.png?v=3'}}},
     {'@context':'https://schema.org','@type':'BreadcrumbList','itemListElement':[{'@type':'ListItem','position':1,'name':'Trang chủ','item':W},{'@type':'ListItem','position':2,'name':'Văn hóa','item':W+'van-hoa/'},{'@type':'ListItem','position':3,'name':x['t'],'item':u}]},
     {'@context':'https://schema.org','@type':'FAQPage','mainEntity':[{'@type':'Question','name':a,'acceptedAnswer':{'@type':'Answer','text':b}} for a,b in x['q']]}]
    ng=f'<span>Ngày</span> <time datetime="{iso(x["ng"])}">{x["ng"]}</time>' if x['ng'] else f'<span>{x["lo"]}</span>'
    kh=[VH[(i+j)%len(VH)] for j in(1,2,3)]
    h=f'''<main class="bai"><nav class="ddn" aria-label="Đường dẫn"><a href="../../">Trang chủ</a> / <a href="../">Văn hóa</a></nav><h1>{x['t']}</h1><p class="ngay">{ng}</p>
<span class="im"><img src="../../img/{x['a']}.jpg" alt="{E(x['alt'])}"></span>
<p class="mo1">{x['m']}</p>
{''.join(f'<section><h2>{a}</h2>'+''.join(map(doan,b))+'</section>' for a,b in x['b'])}
<section><h2>Câu hỏi thường gặp</h2><div class="hd">{''.join(f'<details{" open" if k==0 else ""}><summary>{a}</summary><p>{b}</p></details>' for k,(a,b) in enumerate(x['q']))}</div></section>
<p class="nt">Đăng bởi TATI Collection ngày {x.get('dgv','25/12/2026')}. Các chi tiết đời thường trong bài được viết lại từ nhịp sống chung của đội ngũ, không nói về riêng một ai.</p>
{VLM.dan("../../")}
<div class="row"><button class="btn f" type="button" id="cse">Chia sẻ câu chuyện này</button><a class="btn" href="../../tuyen-dung/">Xem vị trí đang tuyển</a></div><p class="ngay" id="csb" role="status" hidden>Đã chép đường dẫn, bạn dán vào nơi muốn gửi</p><script>document.getElementById("cse").onclick=async()=>{{const u=location.origin+location.pathname;try{{if(navigator.share){{await navigator.share({{title:document.querySelector("h1").textContent,url:u}});return}}await navigator.clipboard.writeText(u);document.getElementById("csb").hidden=false}}catch(e){{}}}}</script></main>
<section class="band kha"><h2>Câu chuyện khác</h2><div class="tin">{''.join(the_vh(y) for y in kh).replace('src="img/','src="../../img/').replace('href="van-hoa/','href="../')}</div></section>'''
    d=f'{G}/site/van-hoa/{x["s"]}';os.makedirs(d,exist_ok=True);open(d+'/index.html','w',encoding='utf8').write(trang(x['t'],x['m'],u,x['a'],ld,h,muc='bai-vh').replace('<a href="../../tin-tuc/">Tin tức</a>','<a href="../../van-hoa/">Văn hóa</a>',1))
vs=body[body.index('<section class="muc" id="van-hoa"'):];vs=vs[vs.index('>')+1:vs.index('</section>')].replace('src="img/','src="../img/').replace('href="van-hoa/','href="').replace('<h2><span','<h1><span').replace('con người</h2>','con người</h1>')
open(G+'/site/van-hoa/index.html','w',encoding='utf8').write(trang('Văn hóa Tatiland: câu chuyện con người và công việc','Những câu chuyện về cách đội ngũ Tatiland học, ra quân, ăn mừng và chăm nhau tại Đà Nẵng.',W+'van-hoa/','vh3-dong-doi',{'@context':'https://schema.org','@type':'CollectionPage','name':'Văn hóa và con người','url':W+'van-hoa/','hasPart':[{'@type':'Article','headline':x['t'],'url':x['u']} for x in VH]},'<main class="muc" id="van-hoa">'+vs+'</main>','../').replace('<a href="../tin-tuc/">Tin tức</a>','<a href="../tuyen-dung/">Tuyển dụng</a>',1))
ds=(bang('pho-song','Tin tức và sự kiện','Chuyện của thành phố, của dự án và của người mua nhà','50% 62%')+f'<div class="band"><div class="gth"><p class="ld2">Tin nào cũng ghi rõ nguồn, ngày và điều gì còn chờ xác nhận.</p><p>Chúng tôi chọn những tin có ích cho người đang tìm nhà: dự án mới, hạ tầng sắp làm, trường học, du lịch và chính sách. Mỗi bài viết gọn, có con số để bạn tự đánh giá.</p></div><div class="tin">{tn}</div></div>').replace('src="img/','src="../img/').replace('href="tin-tuc/','href="').replace('<h2>Tin','<h1>Tin').replace('kiện</h2>','kiện</h1>')
open(G+'/site/tin-tuc/index.html','w',encoding='utf8').write(trang('Tin tức bất động sản Đà Nẵng, Hội An','Tin dự án, hạ tầng, du lịch và kinh nghiệm mua nhà tại Đà Nẵng, Hội An do TATI Collection tổng hợp, ghi rõ nguồn và ngày.',W+'tin-tuc/','pho-song',{'@context':'https://schema.org','@type':'CollectionPage','name':'Tin tức TATI Collection','url':W+'tin-tuc/','hasPart':[{'@type':'NewsArticle','headline':x['t'],'url':x['u']} for x in TIN]},'<main class="muc">'+ds+'</main>','../'))
# ---- moi muc mot trang rieng, co anh va loi gioi thieu rieng khi chia se ----
from muc_trang import MT
MTU=[]
for id_,duong,tt,mt in MT:
    h=open(F,encoding='utf8').read();u=W+duong+'/';MTU.append(duong+'/index.html')
    t0=re.search(r'<title>(.*?)</title>',h)[1];m0=re.search(r'name="description" content="(.*?)"',h)[1]
    h=h.replace('<meta charset="utf-8">','<meta charset="utf-8"><base href="/">',1).replace(t0,E(tt)+' | TATI Collection').replace(m0,E(mt)).replace(f'<link rel="canonical" href="{W}">',f'<link rel="canonical" href="{u}">').replace(f'property="og:url" content="{W}"',f'property="og:url" content="{u}"').replace(f'property="og:image" content="{W}img/chia-se-2.jpg"',f'property="og:image" content="{W}img/cs-{duong}.jpg"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image"')
    h=h.replace(mm,'',1).replace('TV="";',f'TV="{id_}";',1)
    i=h.index('<main id="home">');j=h.index('</main>',i);h=h[:i]+'<main id="home" hidden>'+h[j:]
    for k in ('gioi-thieu','bo-suu-tap','su-kien','van-hoa','ban-do','tuyen-dung'):
        a=re.search(rf'<section[^>]*id="{k}"[^>]*>',h)
        if k==id_: h=h[:a.start()]+a[0].replace(' hidden','')+h[a.end():]
        elif k in('gioi-thieu','bo-suu-tap','su-kien','van-hoa'): h=h[:a.start()]+a[0]+h[h.index('</section>',a.end()):] if k!='gioi-thieu' else h
    a=h.index(f'id="{id_}"');h=h[:a]+h[a:].replace('<h2>','<h1>',1).replace('</h2>','</h1>',1)
    assert TS.H1M[id_][0] in h,id_;h=TS.rut(h.replace(*TS.H1M[id_],1))
    if id_!='lien-he': h=h.replace('<section class="ct" id="lien-he">','<section class="ct" id="lien-he" hidden>',1)
    os.makedirs(f'{G}/site/{duong}',exist_ok=True);open(f'{G}/site/{duong}/index.html','w',encoding='utf8').write(h)
from bai_du_an import BAI
import trang_du_an
usd=trang_du_an.tao(G,W,ZL,P,TIN,BAI,fonts,css2,body[body.index('<footer>'):body.index('<button id="cb"')].replace('src="img/','src="../../img/'),DANG,kchat)
us=[W]+[W+d+'/' for _,d,_,_ in MT if d not in('tin-tuc','van-hoa')]+VLM.tao(G,W,trang)+CNG.tao(G,W,trang)+usd+[W+'tin-tuc/']+[x['u'] for x in TIN]+[W+'van-hoa/']+[x['u'] for x in VH]
for f_ in glob.glob(G+'/site/du-an/*/index.html'):
    k_=f_.split('/')[-2];h=open(f_,encoding='utf8').read()
    if k_ in P: open(f_,'w',encoding='utf8').write(TS.duan(h,P[k_]['n']))
h=TS.rut(open(F,encoding='utf8').read()).replace('<h2>Dự án nổi bật</h2>','<h2>Dự án nổi bật tại Đà Nẵng, Hội An</h2>').replace('<h2>Tin mới</h2>','<h2>Tin bất động sản Đà Nẵng mới</h2>');open(F,'w',encoding='utf8').write(h)
import dich;us+=dich.chay(G,W,P)
open(G+'/site/sitemap.xml','w').write('<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'+''.join(f'<url><loc>{u}</loc><lastmod>{DANG}</lastmod></url>' for u in us)+'</urlset>\n')
open(G+'/site/robots.txt','w').write('User-agent: *\nAllow: /\n\n'+''.join(f'User-agent: {b}\nAllow: /\n\n' for b in('Googlebot','Bingbot','OAI-SearchBot','ChatGPT-User','GPTBot','PerplexityBot','ClaudeBot'))+f'Sitemap: {W}sitemap.xml\n')
open(G+'/site/llms.txt','w',encoding='utf8').write('# TATI Collection\n\n> Thương hiệu phân phối nhà ở của Công ty Cổ phần Đầu tư Địa ốc Tati (Tatiland) tại Đà Nẵng, Hội An. Văn phòng 23 - 25 Nguyễn Phước Lan, Đà Nẵng. Hotline 0904 567 009. Email lienhe@tati-collection.com.\n\n## Dự án đang giới thiệu\n'+''.join(f'- {p["n"]}: {p["l"]}. {p["t"]}.\n' for p in P.values())+'\n## Trang dự án\n'+''.join(f'- [{P[k]["n"]}]({W}du-an/{k}/): {b["mo"]}\n' for k,b in BAI.items())+'\n## Tin tức\n'+''.join(f'- [{x["t"]}]({x["u"]}): {x["m"]}\n' for x in TIN)+'\n## Văn hóa\n'+''.join(f'- [{x["t"]}]({x["u"]}): {x["m"]}\n' for x in VH)+f'\n## English\n\nEnglish version of every page: {W}en/\n')

K='7c1e5b0a94f24d3e8a6fd2c95be0713a'
open(f'{G}/site/{K}.txt','w').write(K)  # khoa IndexNow (Bing), cong khai theo quy dinh
for f_ in glob.glob(G+'/site/**/index.html',recursive=True):
    if re.search('catalogue|xem-3d|tro-ly',f_): continue
    h=open(f_,encoding='utf8').read();open(f_,'w',encoding='utf8').write(TS.ktanh(h,os.path.dirname(f_),G+'/site'))
from tin_chungnhan import bo_bai_gop
bo_bai_gop(G)

# moi thu muc trang: trinh duyet luon hoi lai ban moi (khong dat o goc site vi may chu co the da co .htaccess rieng)
for _d in ('tin-tuc','van-hoa','du-an','en')+tuple(d for _,d,_,_ in MT if d):
    _p=f'{G}/site/{_d}'
    if os.path.isdir(_p): open(_p+'/.htaccess','w').write('<IfModule mod_headers.c>\n<FilesMatch "\\.html$">\nHeader set Cache-Control "no-cache"\n</FilesMatch>\n</IfModule>\n')

# ma Google Ads cho moi trang (xem nguon/gads.py)
import gads;gads.gan(G)
