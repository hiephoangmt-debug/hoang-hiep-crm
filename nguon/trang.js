const $=i=>document.getElementById(i),ZL='https://zalo.me/0904567009',K=Object.keys(P);
/* TUYEN DUNG THEO THANG: them thang moi vao dau danh sach */
const TD=[['Tháng 12/2026',[['Nhân viên kinh doanh','Mới ra trường, chưa cần kinh nghiệm. Có người kèm tới giao dịch đầu tiên.','Đào tạo từ đầu'],['Chuyên viên kinh doanh','Đã quen nghề, muốn có thêm khách và bán đều hơn.','Hỗ trợ 50 - 100% marketing'],['Chuyên gia kinh doanh','Bán giỏi, muốn thu nhập đi theo năng lực. Có hoa hồng và thưởng theo giao dịch.','Lương 7 - 10 triệu'],['Trưởng nhóm kinh doanh','Kéo cả nhóm cùng thắng, dìu người mới trưởng thành.','Dẫn dắt đội'],['Trưởng phòng kinh doanh','Tự tay dựng và vận hành phòng kinh doanh của mình.','Lương 10 - 20 triệu']]],['Tháng 1/2027',[]]];
const thang=n=>{$('tt').innerHTML=TD.map((t,i)=>`<button type="button" role="tab" aria-selected="${i==n}" data-i="${i}">${t[0]}</button>`).join('');$('tb').innerHTML=TD[n][1].length?'<ol>'+TD[n][1].map((v,i)=>`<li style="--n:${i}"><b>${v[0]}</b><span>${v[1]}</span><em>${v[2]}</em></li>`).join('')+'</ol>':'<p>Đợt tuyển này mở vào đầu tháng. Bạn có thể gửi thông tin trước để giữ lịch trao đổi.</p>'};
thang(0);$('tt').onclick=e=>{const b=e.target.closest('button');if(b){thang(+b.dataset.i);$('tt').children[b.dataset.i].focus()}};
const V=[...document.querySelectorAll('[data-v]')],TT={'gioi-thieu':'Giới thiệu','bo-suu-tap':'Bộ sưu tập','ban-do':'Bản đồ dự án','su-kien':'Tin tức và sự kiện','tuyen-dung':'Tuyển dụng','van-hoa':'Văn hóa và con người','lien-he':'Liên hệ'};
const show=()=>{const h=location.hash.slice(1),p=P[h],r=TT[h]?h:'';$('home').hidden=!!p||!!r;$('pj').hidden=!p;V.forEach(v=>v.hidden=v.id!=r);$('lien-he').hidden=!!r&&r!='lien-he';document.querySelectorAll('nav a,#mn a').forEach(a=>a.classList.toggle('dc',a.hash=='#'+(p?'bo-suu-tap':r||'-')));if($('mn').open)$('mn').close();
 if(p){const k=K[(K.indexOf(h)+1)%K.length];document.title=p.n+' | TATI Collection';
 $('pj').innerHTML=`<section class="ph" style="--p:${p.o}"><img src="img/${p.h}.jpg" alt="${p.n}"><div><h1>${p.n}</h1><p>${p.l}</p></div></section>
<section class="band pf"><h2>Tổng quan</h2><p class="sp">${p.i}</p><div class="row"><a class="btn f" href="tel:0901654999">Gọi hỏi giá và quỹ căn</a><a class="btn" href="${ZL}" target="_blank" rel="noopener">Nhắn Zalo</a></div><dl>${p.f.map(f=>`<div><dt>${f[0]}</dt><dd>${f[1]}</dd></div>`).join('')}</dl><p class="nt">${p.x}</p></section>
<section class="gal">${p.g.map(g=>`<figure class="${g[2]?'x':''}"><span class="im"><img src="img/${g[0]}.jpg" alt="${g[1]}" loading="lazy"></span><figcaption>${g[1]}</figcaption></figure>`).join('')}</section>
<section class="band bdp ke"><h2>Vị trí</h2><p class="sp">${p.f[0][1]}</p><iframe title="Bản đồ ${p.n}" src="https://maps.google.com/maps?q=${p.c}&z=15&hl=vi&output=embed" loading="lazy"></iframe></section>
<a class="band nex" href="#${k}"><small>Dự án tiếp theo</small>${P[k].n}</a>`;scrollTo({top:0,behavior:'instant'})}
 else{document.title=r?TT[r]+' | TATI Collection':T0;scrollTo({top:0,behavior:'instant'})}bar()};
const T0=document.title,bar=()=>$('hd').classList.toggle('on',scrollY>60||$('home').hidden);
addEventListener('scroll',bar,{passive:true});addEventListener('hashchange',show);
$('mo').onclick=()=>$('mn').showModal();$('dg').onclick=()=>$('mn').close();$('mn').addEventListener('click',e=>{if(e.target.closest('a'))$('mn').close()});
/* TRO LY: tra loi theo du lieu du an tren trang */
const bo=s=>s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/đ/g,'d'),TK={'casamia-balanca':/casamia|balanca|biet thu|hoi an|lien ke/,'sun-saphia':/saphia|sun saphia/,'fours-tower':/four|bon mua/,'symphony-5':/symphony|sym ?5/,'s-light-tower':/s.?light/,'spana-tower':/spana/,'cora-tower':/cora/,'sun-galaxy':/galaxy|moon gate/};
let dang='';const noi=(t,c)=>{const p=document.createElement('p');if(c){p.className='t';p.textContent=t}else p.innerHTML=t;$('cl').append(p);$('cl').scrollTop=1e6},goi=a=>{$('cg').innerHTML='';a.forEach(x=>{const b=document.createElement('button');b.type='button';b.textContent=x;b.onclick=()=>hoi(x);$('cg').append(b)})},
da=k=>{const p=P[k];return `<b>${p.n}</b>\n${p.f.map(f=>f[0]+': '+f[1]).join('\n')}\n<a href="#${k}">Xem trang dự án</a>`},ds=a=>a.map(k=>`<a href="#${k}">${P[k].n}</a>: ${P[k].t}`).join('\n'),
lh=`Hotline <a href="tel:0901654999">0901 654 999</a>\nZalo <a href="${ZL}" target="_blank" rel="noopener">0904 567 009</a>`;
const hoi=q=>{noi(q,1);const s=bo(q),k=K.find(k=>TK[k].test(s));if(k)dang=k;let a,g=['Giá và quỹ căn','Hẹn xem nhà','Dự án khác'];
 if(/tuyen|ung tuyen|viec lam|luong/.test(s))a=`${TD[0][0]} đang tuyển: ${TD[0][1].map(v=>v[0].toLowerCase()).join(', ')}.\n<a href="#tuyen-dung">Xem mục tuyển dụng</a>\nỨng tuyển qua Zalo <a href="${ZL}" target="_blank" rel="noopener">0904 567 009</a>`;
 else if(/gia|bao nhieu|chiet khau|quy can|thanh toan|vay|ty\b/.test(s))a=`${dang?'Giá và chính sách của '+P[dang].n:'Giá và chính sách từng dự án'} thay đổi theo đợt. Bạn nhắn Zalo hoặc gọi để nhận bảng mới nhất:\n${lh}`;
 else if(/hen|xem nha|lien he|goi|zalo|tu van|so dien thoai/.test(s))a=`Bạn cho đội biết dự án quan tâm và ngày rảnh, đội sẽ sắp lịch đưa đi xem:\n${lh}`;
 else if(k)a=da(k);
 else if(/bien/.test(s))a='Bên biển có:\n'+ds(['sun-saphia']);
 else if(/song/.test(s))a='Bên sông có:\n'+ds(['symphony-5','s-light-tower','spana-tower','sun-galaxy','casamia-balanca']);
 else if(/pho|trung tam|hoa xuan/.test(s))a='Khu Hòa Xuân có:\n'+ds(['fours-tower','cora-tower','s-light-tower','spana-tower']);
 else if(/van phong|dia chi|o dau/.test(s))a=dang?P[dang].n+' ở '+P[dang].f[0][1]+'.':'Văn phòng ở 23 - 25 Nguyễn Phước Lan, Đà Nẵng.';
 else if(/du an|can ho|tat ca|khac|danh sach/.test(s)){a='Các dự án đang giới thiệu:\n'+ds(K);g=['Gần biển','Bên sông','Hẹn xem nhà']}
 else a=`Câu này mình chưa có thông tin chắc chắn. Bạn hỏi trực tiếp đội TATI nhé:\n${lh}`;
 setTimeout(()=>{noi(a);goi(g)},250)};
const mo=v=>{$('cp').hidden=!v;$('cb').setAttribute('aria-expanded',v);$('cb').hidden=v&&innerWidth<761;if(v){if(!$('cl').children.length){noi('Chào bạn, mình là trợ lý tự động của TATI Collection. Bạn muốn tìm nhà ở đâu?');goi(['Gần biển','Bên sông','Khu Hòa Xuân','Tất cả dự án','Tuyển dụng'])}if(innerWidth>760)$('ci').focus()}};
$('cb').onclick=()=>mo($('cp').hidden);$('cx').onclick=()=>{mo(false);$('cb').focus()};$('cf').onsubmit=e=>{e.preventDefault();const v=$('ci').value.trim();if(v){$('ci').value='';hoi(v)}};
$('cl').addEventListener('click',e=>{if(e.target.closest('a[href^="#"]')&&innerWidth<761)mo(false)});addEventListener('keydown',e=>{if(e.key=='Escape'&&!$('cp').hidden)mo(false)});
show();
