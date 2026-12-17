// Cắt truyện 4 khung thành bài ảnh lướt ngang TikTok 1080x1920 (4 ảnh / truyện)
// Chạy: node build_slides.js   -> slides/<id>-<n>.jpg
const {chromium}=require('playwright');
const HERE=__dirname;
(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1920}});
for(const f of ['jokes.html','comic.html']){
 await p.goto('file://'+HERE+'/'+f,{waitUntil:'networkidle'});await p.waitForTimeout(800);
 const ids=await p.$$eval('.pg',e=>e.map(x=>x.id));
 for(const id of ids){for(let i=0;i<4;i++){
  await p.evaluate(({id,i})=>{
   let s=document.getElementById('slide');if(s)s.remove();
   s=document.createElement('div');s.id='slide';
   s.style.cssText='position:fixed;left:0;top:0;width:1080px;height:1920px;background:#fdf6ec;z-index:99999;overflow:hidden';
   const pg=document.getElementById(id);const tt=pg.querySelector('.tt').cloneNode(true);
   const pn=pg.querySelector('.gr').children[i];const r=pn.getBoundingClientRect();const tr=pg.querySelector('.tt').getBoundingClientRect();
   const tw=document.createElement('div');const ts=900/tr.width;
   tw.style.cssText=`position:absolute;left:90px;top:260px;width:${tr.width}px;height:${tr.height}px;transform:scale(${ts});transform-origin:0 0`;
   tt.style.margin='0';tt.style.width=tr.width+'px';tw.appendChild(tt);s.appendChild(tw);
   const pw=document.createElement('div');const ps=900/r.width;
   pw.style.cssText=`position:absolute;left:90px;top:${260+tr.height*ts+36}px;width:${r.width}px;height:${r.height}px;transform:scale(${ps});transform-origin:0 0`;
   const pc=pn.cloneNode(true);pc.style.margin='0';pc.style.width=r.width+'px';pc.style.height=r.height+'px';pw.appendChild(pc);s.appendChild(pw);
   const ft=document.createElement('div');const y=260+tr.height*ts+36+r.height*ps+40;
   const last=i==3;
   ft.style.cssText=`position:absolute;left:90px;width:900px;top:${y}px;text-align:center;font-family:'Be Vietnam Pro',sans-serif;font-weight:800;font-size:46px;color:${last?'#f47c20':'#1B2D6B'}`;
   const dots=[0,1,2,3].map(k=>`<span style="display:inline-block;width:22px;height:22px;border-radius:50%;margin:0 8px;background:${k==i?'#f47c20':'#cfd5e3'}"></span>`).join('');
   ft.innerHTML=`<div style="margin-bottom:22px">${dots}</div>`+(last?'Đi Làm Vui 😌 · Link ứng tuyển ở bio':'Lướt sang xem tiếp 👉');
   s.appendChild(ft);document.body.appendChild(s);
  },{id,i});
  await p.waitForTimeout(60);
  await p.screenshot({path:`${HERE}/slides/${id}-${i+1}.jpg`,type:'jpeg',quality:86,clip:{x:0,y:0,width:1080,height:1920}});
 }}
}
await b.close()})();
