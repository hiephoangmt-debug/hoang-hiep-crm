// Vẽ từng trạng thái nhóm chat (tin hiện dần). Chạy: node khung.js -> st/NN.png, end.png
const {chromium}=require('playwright');const fs=require('fs');
const L=JSON.parse(fs.readFileSync('thoai.json','utf8'));
const P={SEP:['Sếp Bánh Vẽ','🧔','#ffd6a5','#d35400'],GA:['Gà Mới (Sale)','🐣','#fff3b0','#b8860b'],
 LL:['Chị Lão Làng (Sale)','💅','#ffc8dd','#c2185b'],KT:['Kế Toán Khó Tính','🧮','#cde7ff','#1565c0']};
const esc=s=>s.replace(/&/g,'&amp;').replace(/</g,'&lt;');
const css=`body{margin:0;width:1080px;height:1920px;font-family:'Be Vietnam Pro',sans-serif;background:#dfe7f1;overflow:hidden;position:relative}
.hd{position:absolute;top:0;left:0;right:0;height:190px;background:#1a73e8;color:#fff;display:flex;align-items:center;padding:40px 40px 0;box-sizing:border-box}
.hd .av{width:96px;height:96px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;font-size:58px;margin:0 26px 0 14px}
.hd b{font-size:46px;font-weight:800;display:block}.hd small{font-size:32px;opacity:.85}
.list{position:absolute;top:190px;bottom:150px;left:0;right:0;display:flex;flex-direction:column;justify-content:flex-end;padding:0 36px 30px;box-sizing:border-box;overflow:hidden}
.m{display:flex;align-items:flex-start;margin-top:28px}
.a{flex:none;width:92px;height:92px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:54px;margin-right:22px;border:4px solid #fff}
.b{background:#fff;border-radius:30px;padding:20px 30px 24px;max-width:800px;box-shadow:0 3px 0 rgba(0,0,0,.06)}
.n{font-size:32px;font-weight:800;margin-bottom:6px}.t{font-size:46px;line-height:1.32;color:#111;font-weight:600}
.new .b{animation:none;outline:6px solid rgba(26,115,232,.18)}
.sys{align-self:center;margin-top:34px;background:rgba(0,0,0,.45);color:#fff;font-size:38px;font-weight:700;padding:12px 34px;border-radius:40px}
.stk{font-size:220px;line-height:1;text-align:center}.stk2{font-size:90px;font-weight:900;text-align:center;color:#e53935;-webkit-text-stroke:4px #111}
.ft{position:absolute;bottom:0;left:0;right:0;height:150px;background:#fff;display:flex;align-items:center;padding:0 40px;box-sizing:border-box;gap:24px}
.ft .in{flex:1;height:84px;border-radius:44px;background:#eef1f5;color:#999;font-size:36px;display:flex;align-items:center;padding-left:34px}
.wm{position:absolute;right:30px;top:95px;background:#1B2D6B;color:#fff;font-size:30px;font-weight:900;padding:10px 24px;border-radius:30px;opacity:.9}`;
const msg=(it,isNew)=>{const [who,txt]=it;if(who==='SYS')return `<div class="sys">${esc(txt)}</div>`;
 let w=who,body;if(who==='STK'){const [s,e,c]=txt.split('|');w=s;body=`<div class="stk">${e}</div><div class="stk2">${esc(c)}</div>`;}else body=`<div class="t">${esc(txt)}</div>`;
 const p=P[w];return `<div class="m${isNew?' new':''}"><div class="a" style="background:${p[2]}">${p[1]}</div><div class="b"><div class="n" style="color:${p[3]}">${p[0]}</div>${body}</div></div>`;};
(async()=>{const b=await chromium.launch();const pg=await b.newPage({viewport:{width:1080,height:1920}});fs.mkdirSync('st',{recursive:true});
 const shot=async(inner,f)=>{await pg.setContent(`<html><head><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@600;700;800;900&display=swap" rel="stylesheet"><style>${css}</style></head><body>
 <div class="hd"><span style="font-size:50px">←</span><div class="av">🏠</div><div><b>Đội Sale – Dự Án Biển 🌊</b><small>8 thành viên</small></div></div>
 <div class="list">${inner}</div><div class="wm">😂 Đi Làm Vui</div><div class="ft"><span style="font-size:52px">😊</span><div class="in">Tin nhắn</div><span style="font-size:52px">🎤</span></div></body></html>`,{waitUntil:'networkidle'});await pg.evaluate(()=>document.fonts.ready);await pg.screenshot({path:f});};
 await shot('','st/start.png');
 for(let i=0;i<L.length;i++) await shot(L.slice(0,i+1).map((it,k)=>msg(it,k===i)).join(''),`st/${String(i).padStart(2,'0')}.png`);
 await pg.setContent(`<html><head><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@800;900&display=swap" rel="stylesheet"><style>body{margin:0;width:1080px;height:1920px;background:transparent;font-family:'Be Vietnam Pro'}</style></head><body>
 <div style="position:absolute;inset:0;background:rgba(27,45,107,.9);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center">
 <div style="font-size:66px;font-weight:900;color:#fff;line-height:1.35;padding:0 70px">Ở team mình, người mới<br>cũng chốt được.<br><span style="color:#ffd60a">Có đàn anh kèm từ số 0 😌</span></div>
 <div style="margin-top:60px;font-size:52px;font-weight:900;color:#fff;background:#f47c20;border-radius:60px;padding:22px 60px">Link ứng tuyển ở bio 👆</div></div></body></html>`,{waitUntil:'networkidle'});await pg.evaluate(()=>document.fonts.ready);await pg.screenshot({path:'end.png',omitBackground:true});
 await b.close();})();
