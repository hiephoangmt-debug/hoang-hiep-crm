// Với mọi link trên trang: cuộn tới link rồi kiểm tra có bị phần tử khác che không
const {chromium}=require('playwright'); const path=require('path');
const files=process.argv.slice(2);
(async()=>{const b=await chromium.launch();
for(const f of files) for(const vw of [[1366,768],[390,800]]){
 const p=await b.newPage({viewport:{width:vw[0],height:vw[1]}}); await p.route('**/macros/s/**',r=>r.abort());
 await p.goto(f.startsWith('http')?f:'file://'+f,{waitUntil:'networkidle'});
 const bad=await p.evaluate(async()=>{const out=[];const as=[...document.querySelectorAll('a[href]')].filter(a=>a.offsetParent!==null&&!a.closest('#ttdc')&&!a.closest('.vt-mnav'));
  for(const a of as){document.documentElement.style.scrollBehavior='auto';a.scrollIntoView({block:'center',behavior:'instant'});await new Promise(r=>setTimeout(r,60));const r=a.getClientRects()[0];if(!r||!r.width)continue;
   const t=document.elementFromPoint(r.x+r.width/2,r.y+r.height/2);if(!(t===a||a.contains(t)))out.push((a.textContent||'').trim().slice(0,30)+' <- '+(t?t.tagName+'.'+(t.className||'')+'#'+t.id:'null'));}
  return [as.length,out]});
 console.log(vw[0], path.basename(f), 'links',bad[0],'covered',bad[1].length, bad[1].slice(0,6).join(' || '));
 await p.close();}
await b.close()})();
