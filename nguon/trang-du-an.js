const $=i=>document.getElementById(i);
/* ban 3D: bam moi tai */
if($('b3')){const o=$('b3'),h=o.innerHTML,dong=()=>{o.classList.remove('to');document.body.classList.remove('khoa');o.innerHTML=h;gn()},gn=()=>o.querySelector('.b3m').onclick=()=>{o.innerHTML=`<iframe src="${o.dataset.u}" title="Bản 3D ${TDA}" allow="fullscreen"></iframe><div class="b3n"><button type="button">Toàn màn hình</button><button type="button">Đóng</button></div>`;const[a,b]=o.querySelectorAll('.b3n button'),thu=()=>{const t=o.classList.toggle('to');document.body.classList.toggle('khoa',t);a.textContent=t?'Thu nhỏ':'Toàn màn hình'};a.onclick=thu;b.onclick=()=>{dong();o.querySelector('.b3m').focus({preventScroll:true})};if(innerWidth<761)thu()};gn();const b3t=$('b3t');if(b3t)b3t.onclick=e=>{const b=e.target.closest('button');if(!b)return;b3t.querySelectorAll('button').forEach(x=>x.setAttribute('aria-pressed',x==b));dong();o.dataset.u=b.dataset.u;o.querySelector('.b3m').click()};
addEventListener('message',e=>{if(e.origin!=location.origin||!e.data||e.data.tati!='lo'||!window.chonLo)return;dong();chonLo(e.data.ma)});addEventListener('keydown',e=>{if(e.key=='Escape'&&o.classList.contains('to'))o.querySelector('.b3n button').click()})}
if($('lich'))$('lich').onclick=e=>{const b=e.target.closest('button');if(!b)return;document.querySelectorAll('#lich button').forEach(x=>x.setAttribute('aria-pressed',x==b));document.querySelectorAll('.lh').forEach((x,i)=>x.hidden=i!=b.dataset.i)};
/* Form ten + so Zalo: gui qua /tro-ly/ vao danh sach khach */
const FORM=n=>`<form class="dk" novalidate><label>Họ tên<input name="ten" maxlength="60" autocomplete="name" required></label><label>Số Zalo<input name="so" type="tel" inputmode="tel" maxlength="16" autocomplete="tel" required></label><button class="btn f">${n}</button><p class="hoac">hoặc</p><button class="btn nz" type="button">Nhắn Zalo</button><p class="bao" aria-live="polite"></p></form>`,
gan=(o,hoi)=>{const f=o.querySelector('form'),b=f.querySelector('.bao');
f.querySelector('.nz').onclick=async()=>{const m=`Chào TATI, tôi muốn hỏi ${hoi()}.`;try{await navigator.clipboard.writeText(m);b.textContent='Đã chép sẵn câu hỏi. Bạn dán vào khung chat Zalo.'}catch(e){b.textContent=m}window.open(ZL,'_blank','noopener')};
f.onsubmit=async e=>{e.preventDefault();const t=f.ten.value.trim(),d=f.so.value.replace(/[^\d+]/g,'').replace(/^\+?84/,'0');if(!t){b.textContent='Bạn điền họ tên giúp nhé.';f.ten.focus();return}if(!/^0[35789]\d{8}$/.test(d)){b.textContent='Số Zalo cần đủ 10 số, ví dụ 0901234567.';f.so.focus();return}
const n=f.querySelector('.btn.f'),c=n.textContent;n.disabled=true;n.textContent='Đang gửi';b.textContent='';let ok=0;
try{const r=await fetch('/tro-ly/',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({c:(Date.now().toString(36)+Math.random().toString(36).slice(2)).slice(0,20),da:DAK,dk:1,ls:[{v:'u',t:`Tôi là ${t}, số Zalo ${d}. Nhờ gửi giá và thông tin ${hoi()} qua Zalo.`}]})}),j=await r.json();ok=r.ok&&j.ok&&j.so}catch(e){}
if(ok)f.innerHTML=`<p class="xong"></p>`,f.firstChild.textContent=`Cảm ơn ${t}. Đội TATI sẽ nhắn Zalo ${d} để gửi thông tin ${hoi()}.`;else{n.disabled=false;n.textContent=c;b.textContent='Chưa gửi được. Bạn bấm Nhắn Zalo hoặc gọi 0901 654 999 giúp nhé.'}}};
if($('dkc')){$('dkc').innerHTML=FORM('Gửi đăng ký');gan($('dkc'),()=>'dự án '+TDA)}
if(document.querySelector('.nb')&&'IntersectionObserver'in window){const xem=new Set(),io=new IntersectionObserver(a=>{a.forEach(x=>x.isIntersecting?xem.add(x.target):xem.delete(x.target));document.body.classList.toggle('annut',xem.size>0&&innerWidth<761)},{rootMargin:'-35% 0px 0px 0px'});document.querySelectorAll('.lb,#dkc').forEach(x=>io.observe(x))}
if($('sd')){
const s=$('sd'),co=typeof LO!='undefined';let W=co?2699:TG[0].w,H=co?2061:TG[0].h,v=[0,0,W,H],di=0;
const ti=()=>{const r=s.getBoundingClientRect();return r.width/r.height},ve=()=>s.setAttribute('viewBox',v.map(x=>x.toFixed(1)).join(' ')),
dat=(x,y,w)=>{w=Math.min(W*1.02,Math.max(260,w));const h=w/ti();v=[Math.min(W-w*.4,Math.max(-w*.6,x)),Math.min(H-h*.4,Math.max(-h*.6,y)),w,h];ve()},
zo=(k,cx=v[0]+v[2]/2,cy=v[1]+v[3]/2)=>{const w=Math.min(W*1.02,Math.max(260,v[2]*k)),q=w/v[2];dat(cx-(cx-v[0])*q,cy-(cy-v[1])*q,w)},
het=()=>{const r=ti(),w=Math.max(W,H*r);v=[(W-w)/2,(H-w/r)/2,w,w/r];ve()};
$('zc').onclick=()=>zo(.62);$('zt').onclick=()=>zo(1.6);$('zv').onclick=het;
const tr=(x,y)=>{const r=s.getBoundingClientRect();return[v[0]+(x-r.left)/r.width*v[2],v[1]+(y-r.top)/r.height*v[3]]},ng=new Map();let xa=0,kc=0;
s.addEventListener('wheel',e=>{if(!e.ctrlKey)return;e.preventDefault();zo(e.deltaY>0?1.18:.85,...tr(e.clientX,e.clientY))},{passive:false});
s.onpointerdown=e=>{ng.set(e.pointerId,[e.clientX,e.clientY]);if(ng.size==1){xa=0;di=[e.clientX,e.clientY,...v]}else{const[a,b]=[...ng.values()];kc=Math.hypot(a[0]-b[0],a[1]-b[1]);xa=99}};
addEventListener('pointermove',e=>{if(!ng.has(e.pointerId))return;ng.set(e.pointerId,[e.clientX,e.clientY]);const r=s.getBoundingClientRect();if(ng.size==2){const[a,b]=[...ng.values()],k=Math.hypot(a[0]-b[0],a[1]-b[1]);zo(kc/k,...tr((a[0]+b[0])/2,(a[1]+b[1])/2));kc=k}else if(di){xa=Math.max(xa,Math.hypot(e.clientX-di[0],e.clientY-di[1]));if(xa>5){s.classList.add('keo');dat(di[2]-(e.clientX-di[0])/r.width*v[2],di[3]-(e.clientY-di[1])/r.height*v[3],v[2])}}});
const tha=e=>{ng.delete(e.pointerId);if(!ng.size){di=0;s.classList.remove('keo')}};addEventListener('pointerup',tha);addEventListener('pointercancel',tha);
s.addEventListener('touchmove',e=>{if(e.touches.length>1||v[2]<W*.9)e.preventDefault()},{passive:false});
het();addEventListener('resize',()=>dat(v[0],v[1],v[2]));
if(co){const g=$('lg'),Z=LO.z,NS='http://www.w3.org/2000/svg';let cu=-1;
const pt=Z.map((z,i)=>{const p=document.createElementNS(NS,'polygon');p.setAttribute('points',z[3]);p.dataset.i=i;g.append(p);return p});
const so=x=>x.toLocaleString('vi-VN'),day=m=>m.split('.')[0];
const DAY=[...new Set(Z.map(z=>day(z[1])))].sort((a,b)=>a.localeCompare(b,'vi',{numeric:true}));
$('sday').innerHTML='<option value="">Chọn</option>'+DAY.map(d=>`<option>${d}</option>`).join('');$('slo').innerHTML='<option value="">Chọn</option>';
const dslo=d=>$('slo').innerHTML='<option value="">Chọn</option>'+Z.map((z,i)=>day(z[1])==d?`<option value="${i}">${z[1].split('.')[1]}</option>`:'').join('');
const chon=(i,bay)=>{if(cu>=0)pt[cu].classList.remove('chon');cu=i;const z=Z[i],p=pt[i];p.classList.add('chon');g.append(p);const t=LO.T[z[0]];$('sday').value=day(z[1]);dslo(day(z[1]));$('slo').value=i;
$('lt').innerHTML=`<div class="ma">${z[1]}</div><p class="lo1">${t}</p><dl><div><dt>Diện tích đất</dt><dd>${so(z[2])} m²</dd></div><div><dt>Dãy</dt><dd>${day(z[1])}</dd></div>${t=='Park Home'&&z[2]==178?'<div><dt>Giá tham khảo</dt><dd>Từ 13,86 tỷ</dd></div>':'<div><dt>Giá</dt><dd>Báo theo lô</dd></div>'}</dl>${FORM('Nhận giá lô này')}`;gan($('lt'),()=>`lô ${z[1]} (${t}, ${so(z[2])} m²) tại ${TDA}`);
history.replaceState(0,'','#lo-'+z[1]);if(bay){const b=p.getBBox(),w=900;dat(b.x+b.width/2-w/2,b.y+b.height/2-w/ti()/2,w)}};
$('sday').onchange=e=>{dslo(e.target.value);const i=Z.findIndex(z=>day(z[1])==e.target.value);if(i>=0){const b=pt[i].getBBox();dat(b.x-550,b.y-550/ti(),1200)}};$('slo').onchange=e=>{if(e.target.value!=='')chon(+e.target.value,1)};
$('loc').onclick=e=>{const b=e.target.closest('button');if(!b)return;const t=+b.dataset.t;document.querySelectorAll('#loc button').forEach(x=>x.setAttribute('aria-pressed',x==b));g.classList.toggle('loc1',t>=0);pt.forEach((p,i)=>p.classList.toggle('ho',Z[i][0]==t))};
g.addEventListener('click',e=>{const p=e.target.closest('polygon');if(p&&xa<=5)chon(+p.dataset.i,v[2]>1600&&innerWidth<700)});
window.chonLo=m=>{const i=Z.findIndex(z=>z[1]==m);if(i>=0){chon(i,1);(innerWidth<900?$('lt'):$('mat-bang')).scrollIntoView({block:innerWidth<900?'center':'start'})}};const h=decodeURIComponent(location.hash);if(h.startsWith('#lo-')){const i=Z.findIndex(z=>'#lo-'+z[1]==h);if(i>=0){chon(i,1);$('mat-bang').scrollIntoView()}}
}else{let ch=0;s.addEventListener('click',e=>{if(xa<=5&&v[2]>W*.7)zo(.45,...tr(e.clientX,e.clientY))});
$('tang').onclick=e=>{const b=e.target.closest('button');if(!b)return;ch=+b.dataset.i;const t=TG[ch];document.querySelectorAll('#tang button').forEach(x=>x.setAttribute('aria-pressed',x==b));W=t.w;H=t.h;const m=$('mbi');m.setAttribute('width',W);m.setAttribute('height',H);m.setAttribute('href',t.i);$('tt').textContent=t.t;$('tn').textContent=t.n;het()};
$('dkt').innerHTML=FORM('Nhận giá căn này');gan($('dkt'),()=>{const c=$('can').value.trim();return (c?c+', ':'')+TG[ch].t+' tại '+TDA})}
}

if($('gnha')){const EN=document.documentElement.lang=='en',k=$('nky'),gn=$('gnha'),d2=x=>String(x).padStart(2,'0'),iso=d=>d.getFullYear()+'-'+d2(d.getMonth()+1)+'-'+d2(d.getDate()),ra=d=>EN?d.toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'}):d2(d.getDate())+'/'+d2(d.getMonth()+1)+'/'+d.getFullYear(),so=(x,n)=>x.toLocaleString(EN?'en-US':'vi-VN',{maximumFractionDigits:n});if(k)k.value=iso(new Date());
document.querySelectorAll('.mt .kh1 b').forEach(b=>b.dataset.g=b.textContent);
const tinh=()=>{const g=k?(k.value||iso(new Date())).split('-').map(Number):0,G=parseFloat(gn.value);document.querySelectorAll('.mt li').forEach(l=>{const n=l.dataset.n,th=l.dataset.th,b=l.querySelector('.kh1 b');if(g&&(n||th)){const d=n?new Date(g[0],g[1]-1,g[2]+ +n):new Date(g[0],g[1]-1+ +th,g[2]);b.textContent=ra(d);let e=l.querySelector('.kh1 em');if(!e){e=document.createElement('em');b.after(e)}e.textContent=b.dataset.g}
const i=l.querySelector('.dg i');if(i){const v=G*i.dataset.p/100;i.textContent=!(G>0)?'':v>=1?so(v,2)+(EN?' billion':' tỷ'):so(v*1000,0)+(EN?' million':' triệu')}})};if(k)k.onchange=k.oninput=tinh;gn.oninput=tinh;tinh()}
document.querySelectorAll('[data-lo]').forEach(b=>b.onclick=()=>{let d=$('lbx');if(!d){d=document.createElement('dialog');d.id='lbx';d.innerHTML='<button type="button">×</button><img alt=""><p></p>';document.body.append(d);d.onclick=e=>{if(e.target.tagName!='IMG')d.close()}}const m=b.querySelector('img');d.querySelector('button').setAttribute('aria-label',document.documentElement.lang=='en'?'Close':'Đóng');d.querySelector('img').src=b.dataset.lo;d.querySelector('p').textContent=m.alt;d.showModal()});
