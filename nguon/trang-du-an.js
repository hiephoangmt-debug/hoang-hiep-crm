const $=i=>document.getElementById(i);
if($('lich'))$('lich').onclick=e=>{const b=e.target.closest('button');if(!b)return;document.querySelectorAll('#lich button').forEach(x=>x.setAttribute('aria-pressed',x==b));document.querySelectorAll('.lh').forEach((x,i)=>x.hidden=i!=b.dataset.i)};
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
$('lt').innerHTML=`<div class="ma">${z[1]}</div><p class="lo1">${t}</p><dl><div><dt>Diện tích đất</dt><dd>${so(z[2])} m²</dd></div><div><dt>Dãy</dt><dd>${day(z[1])}</dd></div>${t=='Park Home'&&z[2]==178?'<div><dt>Giá tham khảo</dt><dd>Từ 13,86 tỷ</dd></div>':'<div><dt>Giá</dt><dd>Báo theo lô</dd></div>'}</dl><a class="btn f" href="tel:0901654999">Gọi hỏi lô này</a><button class="btn" type="button" id="hz">Hỏi qua Zalo</button><p class="bao" id="bao"></p>`;
$('hz').onclick=async()=>{const m=`Chào TATI, tôi muốn hỏi lô ${z[1]} (${t}, ${so(z[2])} m²) tại ${TDA}.`;try{await navigator.clipboard.writeText(m);$('bao').textContent='Đã chép sẵn câu hỏi. Bạn dán vào khung chat Zalo.'}catch(e){$('bao').textContent=m}window.open(ZL,'_blank','noopener')};
history.replaceState(0,'','#lo-'+z[1]);if(bay){const b=p.getBBox(),w=900;dat(b.x+b.width/2-w/2,b.y+b.height/2-w/ti()/2,w)}};
$('sday').onchange=e=>{dslo(e.target.value);const i=Z.findIndex(z=>day(z[1])==e.target.value);if(i>=0){const b=pt[i].getBBox();dat(b.x-550,b.y-550/ti(),1200)}};$('slo').onchange=e=>{if(e.target.value!=='')chon(+e.target.value,1)};
$('loc').onclick=e=>{const b=e.target.closest('button');if(!b)return;const t=+b.dataset.t;document.querySelectorAll('#loc button').forEach(x=>x.setAttribute('aria-pressed',x==b));g.classList.toggle('loc1',t>=0);pt.forEach((p,i)=>p.classList.toggle('ho',Z[i][0]==t))};
g.addEventListener('click',e=>{const p=e.target.closest('polygon');if(p&&xa<=5)chon(+p.dataset.i,v[2]>1600&&innerWidth<700)});
const h=decodeURIComponent(location.hash);if(h.startsWith('#lo-')){const i=Z.findIndex(z=>'#lo-'+z[1]==h);if(i>=0){chon(i,1);$('mat-bang').scrollIntoView()}}
}else{let ch=0;s.addEventListener('click',e=>{if(xa<=5&&v[2]>W*.7)zo(.45,...tr(e.clientX,e.clientY))});
$('tang').onclick=e=>{const b=e.target.closest('button');if(!b)return;ch=+b.dataset.i;const t=TG[ch];document.querySelectorAll('#tang button').forEach(x=>x.setAttribute('aria-pressed',x==b));W=t.w;H=t.h;const m=$('mbi');m.setAttribute('width',W);m.setAttribute('height',H);m.setAttribute('href',t.i);$('tt').textContent=t.t;$('tn').textContent=t.n;$('bao').textContent='';het()};
$('hz').onclick=async()=>{const c=$('can').value.trim(),m=`Chào TATI, tôi muốn hỏi ${c?c+', ':''}${TG[ch].t} tại ${TDA}.`;try{await navigator.clipboard.writeText(m);$('bao').textContent='Đã chép sẵn câu hỏi. Bạn dán vào khung chat Zalo.'}catch(e){$('bao').textContent=m}window.open(ZL,'_blank','noopener')}}
}
