const $=(s,e=document)=>e.querySelector(s),$$=(s,e=document)=>[...e.querySelectorAll(s)];
/* the: bam the nao hien khoi do */
$$('.tab').forEach(t=>{const b=$$('button',t),p=b.map(x=>document.getElementById(x.dataset.k));const c=i=>b.forEach((x,j)=>{x.setAttribute('aria-selected',i==j);p[j].hidden=i!=j});b.forEach((x,i)=>x.onclick=()=>c(i));t.chon=c;c(+t.dataset.m||0)});
/* bam toa tren so do */
$$('.kt').forEach(g=>g.addEventListener('click',()=>$('#tab-toa').chon(+g.dataset.i)));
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
