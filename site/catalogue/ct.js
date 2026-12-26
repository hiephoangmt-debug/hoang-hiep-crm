const $=(s,e=document)=>e.querySelector(s),$$=(s,e=document)=>[...e.querySelectorAll(s)];
/* the: bam the nao hien khoi do */
$$('.tab').forEach(t=>{const b=$$('button',t),p=b.map(x=>document.getElementById(x.dataset.k));const c=i=>b.forEach((x,j)=>{x.setAttribute('aria-selected',i==j);p[j].hidden=i!=j});b.forEach((x,i)=>x.onclick=()=>c(i));t.chon=c;c(+t.dataset.m||0)});
/* bam toa tren so do */
$$('.kt').forEach(g=>g.addEventListener('click',()=>$('#tab-toa').chon(+g.dataset.i)));
/* lich thanh toan: doi "Ngay N" thanh ngay thang nam theo ngay ky */
{const T=$$('.tt').filter(t=>$('[data-n]',t)),H=new Date(),iso=d=>new Date(d-d.getTimezoneOffset()*6e4).toISOString().slice(0,10),O2=[];
const tinh=v=>{const[y,m,d]=v.split('-').map(Number);if(!(y>2020&&y<2100))return;O2.forEach(o=>{if(o.value!=v)o.value=v});T.forEach(t=>$$('[data-n]',t).forEach(e=>{const x=new Date(y,m-1,d+ +e.dataset.n);e.textContent=[x.getDate(),x.getMonth()+1].map(n=>String(n).padStart(2,'0')).join('/')+'/'+x.getFullYear()}))};
T.forEach(t=>{const l=document.createElement('label');l.className='nk';l.textContent='Ngày ký ';const i=document.createElement('input');i.type='date';i.value=iso(H);i.oninput=()=>i.value&&tinh(i.value);O2.push(i);l.append(i);t.before(l)});if(T.length)tinh(iso(H))}
/* muc dang doc */
const L=$$('nav a');
const O=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting)L.forEach(a=>{const o=a.hash=='#'+x.target.id;a.classList.toggle('on',o);if(o)a.parentNode.scrollTo({left:a.offsetLeft-120})})}),{rootMargin:'-30% 0px -65%'});$$('section[id]').forEach(s=>O.observe(s));
/* xem 360 chi tai khi bam */
$$('.k360 button').forEach(b=>b.onclick=()=>{const f=document.createElement('iframe');f.src=b.dataset.s;f.title=b.textContent;f.allow='fullscreen';b.parentNode.append(f);b.remove()});
/* trac nghiem: moi lan mot bo cau khac */
const tron=a=>{a=[...a];for(let i=a.length;i>1;){const j=Math.random()*i--|0;[a[i],a[j]]=[a[j],a[i]]}return a};let cu=[];
function thi(){const k=$('#cau');k.textContent='';$('#kq').textContent='';let moi=tron(CAU.filter(c=>!cu.includes(c)));if(moi.length<8)moi=moi.concat(tron(cu));moi=moi.slice(0,8);cu=moi;let dung=0,xong=0;
moi.forEach((c,i)=>{const q=document.createElement('div');q.className='q';const h=document.createElement('b');h.textContent=`${i+1}. ${c[0]}`;q.append(h);const bs=tron(c.slice(1)).map(t=>{const b=document.createElement('button');b.type='button';b.textContent=t;b.onclick=()=>{bs.forEach(x=>{x.disabled=true;if(x.textContent==c[1])x.className='d'});if(t==c[1])dung++;else b.className='s';if(++xong==8)$('#kq').textContent=`Bạn đúng ${dung}/8 câu. `+(dung==8?'Nắm chắc dự án rồi!':dung>5?'Rất tốt, xem lại câu còn sai nhé.':'Đọc lại các phần trên rồi thử bộ khác nhé.')};q.append(b);return b});k.append(q)})}
$('#doi').onclick=()=>{thi();$('#thi').scrollIntoView()};thi();
/* chay ben trong CRM: an menu va chan trang, bao chieu cao va vi tri tung muc */
if(parent!==self&&/[?&]crm=1/.test(location.search)){document.documentElement.classList.add('crm');const K={'gioi-thieu':'gioi-thieu','tong-quan':'tong-quan','phap-ly':'phap-ly','vi-tri':'vi-tri','tien-ich':'tien-ich','mat-bang':'mat-bang','toa':'toa','can-ho':'layout','gia':'gia','chinh-sach':'chinh-sach','tien-do':'tien-do','hoi-dap':'hoi-dap','kiem-tra':'thi',penthouse:'penthouse',shop:'shop'};
const bao=()=>{const s={};for(const k in K){const e=document.getElementById(K[k]);if(e)s[k]=Math.round(e.getBoundingClientRect().top+scrollY)}parent.postMessage({ct:1,h:Math.ceil(document.body.getBoundingClientRect().height),s},'https://crm.tati-collection.com')};new ResizeObserver(bao).observe(document.body);addEventListener('load',bao)}
