// Chữ dập, tiêu đề, màn kết (PNG trong suốt 1080x1920). Chạy: node overlays.js
const {chromium}=require('playwright');const fs=require('fs');
const font=`<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@800;900&display=swap" rel="stylesheet">`;
const base=`body{margin:0;width:1080px;height:1920px;font-family:'Be Vietnam Pro',sans-serif;position:relative;overflow:hidden;background:transparent}
.st{position:absolute;font-weight:900;color:#fff;background:#e53935;border:10px solid #fff;border-radius:24px;padding:10px 40px;box-shadow:0 12px 0 #1B2D6B;font-size:96px;white-space:nowrap}`;
const ST={bay:['BAY RỒI! 🌀',90,330,-7],ui:['ÚI!',620,760,8],bonk:['BONK! 💫',110,330,-6],tom:['TÕM! 💦',560,720,7],uot:['ƯỚT NHẸP 🥲',120,330,-5],khach:['+5 KHÁCH MỚI 😳',60,1420,-4],chot:['CHỐT! ✅',300,330,6]};
(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1920}});
 const shot=async(h,f)=>{await p.setContent(`<html><head>${font}<style>${base}</style></head><body>${h}</body></html>`,{waitUntil:'networkidle'});await p.evaluate(()=>document.fonts.ready);await p.screenshot({path:f,omitBackground:true});};
 await shot(`<div style="position:absolute;top:110px;left:0;right:0;text-align:center"><span style="background:#1B2D6B;color:#fff;font-weight:900;font-size:42px;padding:14px 34px;border-radius:40px">😂 ĐI LÀM VUI</span></div>`,'brand.png');
 await shot(`<div style="position:absolute;top:200px;left:50px;right:50px;text-align:center"><span style="display:inline-block;background:#ffd60a;color:#111;font-weight:900;font-size:58px;line-height:1.3;padding:14px 30px;border-radius:18px;border:5px solid #1B2D6B">Khách cầm bút định ký thì… 😶</span></div>`,'hook.png');
 for(const [k,[t,x,y,r]] of Object.entries(ST)) await shot(`<div class="st" style="left:${x}px;top:${y}px;transform:rotate(${r}deg)">${t}</div>`,`st-${k}.png`);
 await shot(`<div style="position:absolute;inset:0;background:rgba(27,45,107,.82);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center">
  <div style="font-size:64px;font-weight:900;color:#fff;line-height:1.35;padding:0 70px">Ở team mình, khách tin<br>vì mình nhiệt tình.<br><span style="color:#ffd60a">Ướt chút không sao 😌</span></div>
  <div style="margin-top:60px;font-size:52px;font-weight:900;color:#fff;background:#f47c20;border-radius:60px;padding:22px 60px">Link ứng tuyển ở bio 👆</div></div>`,'end.png');
 const K=JSON.parse(fs.readFileSync('ke.json','utf8'));fs.mkdirSync('sub',{recursive:true});
 for(let i=0;i<K.length;i++) await shot(`<div style="position:absolute;top:1640px;left:50px;right:50px;text-align:center"><span style="display:inline-block;background:#ffd60a;color:#111;font-weight:800;font-size:50px;line-height:1.3;padding:12px 28px;border-radius:16px;border:5px solid #1B2D6B">${K[i][1]}</span></div>`,`sub/${String(i).padStart(2,'0')}.png`);
 await b.close();})();
