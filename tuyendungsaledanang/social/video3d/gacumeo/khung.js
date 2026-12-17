// Khung series: nền cam, cửa sổ 16:9, phụ đề hộp vàng. Chạy: node khung.js
const {chromium}=require('playwright');const fs=require('fs');
const TL=JSON.parse(fs.readFileSync('timeline.json','utf8'));
const WY=560,WH=608,SUBY=WY+WH+50,NAME={GA:'🐥 Gà',CU:'🦉 Cú',MEO:'🐱 Mèo'};
const font=`<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@700;800;900&display=swap" rel="stylesheet">`;
const base=`body{margin:0;width:1080px;height:1920px;font-family:'Be Vietnam Pro',sans-serif;position:relative;overflow:hidden}`;
const ring=(e,side)=>`<div style="position:absolute;top:1590px;${side}:50px;width:170px;height:170px;border-radius:50%;background:#fff;border:8px solid #1B2D6B;display:flex;align-items:center;justify-content:center;font-size:100px">${e}</div>`;
const bg=`<div style="position:absolute;inset:0;background:linear-gradient(160deg,#ffe066 0%,#ffb347 55%,#ff8a3d 100%)"></div>
<div style="position:absolute;top:200px;left:0;right:0;text-align:center"><span style="background:#1B2D6B;color:#fff;font-weight:900;font-size:44px;padding:16px 38px;border-radius:44px">😂 ĐI LÀM VUI</span></div>
<div style="position:absolute;top:330px;left:60px;right:60px;text-align:center;font-weight:900;color:#1B2D6B;font-size:54px;line-height:1.25">Khách muốn nhà gần biển<br>mà sợ nước 🌊</div>
<div style="position:absolute;top:${WY-10}px;left:0;width:1080px;height:${WH+20}px;background:#1B2D6B"></div>
<div style="position:absolute;top:1560px;left:0;right:0;text-align:center;font-weight:900;color:#fff;font-size:84px;line-height:1;text-shadow:0 8px 0 #1B2D6B,0 -4px 0 #1B2D6B,5px 0 0 #1B2D6B,-5px 0 0 #1B2D6B">SALE VÔ TRI</div>
<div style="position:absolute;top:1690px;left:0;right:0;text-align:center;font-weight:900;color:#ffe066;font-size:80px;text-shadow:0 6px 0 #1B2D6B,0 -4px 0 #1B2D6B,4px 0 0 #1B2D6B,-4px 0 0 #1B2D6B">TẬP 1</div>
${ring('🐥','left')}${ring('🦉','right')}`;
(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1920}});
 const shot=async(html,f,tr)=>{await p.setContent(`<html><head>${font}<style>${base}</style></head><body${tr?' style="background:transparent"':''}>${html}</body></html>`,{waitUntil:'networkidle'});await p.evaluate(()=>document.fonts.ready);await p.screenshot({path:f,omitBackground:!!tr});};
 await shot(bg,'bg.png');fs.mkdirSync('sub',{recursive:true});
 for(const it of TL.items)
  await shot(`<div style="position:absolute;top:${SUBY}px;left:0;right:0;text-align:center"><div style="font-weight:900;font-size:38px;color:#1B2D6B;margin-bottom:8px">${NAME[it.who]}</div><span style="display:inline-block;max-width:960px;background:#ffd60a;color:#111;font-weight:800;font-size:48px;line-height:1.3;padding:12px 28px;border-radius:14px;border:4px solid #1B2D6B">${it.txt}</span></div>`,`sub/${String(it.i).padStart(2,'0')}.png`,1);
 await shot(`<div style="position:absolute;top:${WY}px;left:0;width:1080px;height:${WH}px;background:rgba(27,45,107,.8);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center">
  <div style="font-size:54px;font-weight:900;color:#fff;line-height:1.3;padding:0 60px">Ở team mình, dạy từ số 0,<br>có đàn anh kèm tận tay.<br><span style="color:#ffd60a">Đàn anh hơi vô tri chút thôi 😌</span></div>
  <div style="margin-top:36px;font-size:46px;font-weight:900;color:#fff;background:#f47c20;border-radius:60px;padding:16px 50px">Link ứng tuyển ở bio 👆</div></div>`,'end.png',1);
 await b.close();})();
