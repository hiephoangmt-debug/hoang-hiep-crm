// Vẽ khung kiểu "series lồng tiếng": nền cam, cửa sổ video vuông, phụ đề hộp vàng, tên series. Chạy: node khung.js
const {chromium}=require('playwright');const fs=require('fs');
const L=JSON.parse(fs.readFileSync('thoai.json','utf8'));const cfg=JSON.parse(fs.readFileSync('cfg.json','utf8'));
const font=`<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@700;800;900&display=swap" rel="stylesheet">`;
const base=`body{margin:0;width:1080px;height:1920px;font-family:'Be Vietnam Pro',sans-serif;position:relative;overflow:hidden}`;
const bg=`<div style="position:absolute;inset:0;background:linear-gradient(160deg,#ffe066 0%,#ffb347 55%,#ff8a3d 100%)"></div>
<svg style="position:absolute;left:0;top:0;opacity:.18" width="1080" height="1920"><g fill="none" stroke="#fff" stroke-width="10" stroke-linecap="round">
<path d="M60 150 q60-70 120 0 q60-70 120 0"/><path d="M760 230 q50-60 100 0 q50-60 100 0"/><path d="M80 1560 q60-70 120 0 q60-70 120 0"/><path d="M820 1500 q50-60 100 0"/></g></svg>
<div style="position:absolute;top:150px;left:0;right:0;text-align:center"><span style="background:#1B2D6B;color:#fff;font-weight:900;font-size:40px;padding:14px 34px;border-radius:40px">🐸 ĐI LÀM VUI</span></div>
<div style="position:absolute;top:1600px;left:0;right:0;text-align:center;font-weight:900;color:#fff;font-size:110px;line-height:1;
 text-shadow:0 8px 0 #1B2D6B,0 -4px 0 #1B2D6B,5px 0 0 #1B2D6B,-5px 0 0 #1B2D6B">${cfg.series}</div>
<div style="position:absolute;top:1730px;left:0;right:0;text-align:center;font-weight:900;color:#ffe066;font-size:84px;
 text-shadow:0 6px 0 #1B2D6B,0 -4px 0 #1B2D6B,4px 0 0 #1B2D6B,-4px 0 0 #1B2D6B">${cfg.tap}</div>
${cfg.heads.map((h,i)=>`<img src="data:image/png;base64,${fs.readFileSync(__dirname+'/'+h).toString('base64')}" style="position:absolute;top:1620px;${i?'right':'left'}:40px;width:190px;height:190px;border-radius:50%;object-fit:cover;border:8px solid #fff;box-shadow:0 8px 0 #1B2D6B">`).join('')}`;
(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1920}});
 const shot=async(html,f,tr)=>{await p.setContent(`<html><head>${font}<style>${base}</style></head><body${tr?' style="background:transparent"':''}>${html}</body></html>`,{waitUntil:'networkidle'});await p.evaluate(()=>document.fonts.ready);await p.screenshot({path:f,omitBackground:!!tr});};
 await shot(bg,'bg.png');
 fs.mkdirSync('sub',{recursive:true});
 for(let i=0;i<L.length;i++){const t=L[i][2];if(L[i][1]==='N')continue;
  await shot(`<div style="position:absolute;top:${cfg.subY}px;left:0;right:0;text-align:center"><span style="display:inline-block;max-width:960px;background:#ffd60a;color:#111;font-weight:800;font-size:46px;line-height:1.3;padding:10px 26px;border-radius:12px;box-shadow:0 4px 0 rgba(0,0,0,.25)">${t}</span></div>`,`sub/${String(i).padStart(2,'0')}.png`,1);}
 for(const [k,txt] of Object.entries(cfg.tags||{}))
  await shot(`<div style="position:absolute;top:${cfg.winY+30}px;left:40px"><span style="background:#1B2D6B;color:#fff;font-weight:900;font-size:44px;padding:12px 28px;border-radius:14px">${txt}</span></div>`,`tag-${k}.png`,1);
 await shot(`<div style="position:absolute;top:${cfg.winY}px;left:0;width:1080px;height:${cfg.winH}px;background:rgba(27,45,107,.72);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center">
  <div style="font-size:66px;font-weight:900;color:#fff;line-height:1.25;padding:0 60px">${cfg.endText}</div>
  <div style="margin-top:46px;font-size:54px;font-weight:900;color:#fff;background:#f47c20;border-radius:60px;padding:20px 56px">Link ứng tuyển ở bio 👆</div></div>`,'end.png',1);
 await b.close();})();
