// Khung chat cắt sát trên nền đen (kiểu video mẫu). Chạy: node khung.js -> st/NN.png, end.png
const {chromium}=require('playwright');const fs=require('fs');
const LOGO='data:image/png;base64,'+fs.readFileSync('../../tiktok/anh-dai-dien-tiktok.png').toString('base64');
const L=JSON.parse(fs.readFileSync('thoai.json','utf8'));
const P={SEP:['SẾPPPPPPP','🧔','#ffd6a5'],TUNG:['Tùng Mới Vô','🐣','#fff3b0'],VY:['Vy Sale Lâu Năm','💅','#ffc8dd'],HR:['HR Thảo','🌷','#cde7ff']};
const esc=s=>s.replace(/&/g,'&amp;').replace(/</g,'&lt;');
const pat=encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' width='260' height='260'><text x='20' y='80' font-size='64' opacity='.22'>🏠</text><text x='150' y='200' font-size='64' opacity='.22'>🐣</text></svg>`);
const css=`body{margin:0;width:1080px;height:1920px;background:#000;font-family:'Be Vietnam Pro',sans-serif;overflow:hidden;display:flex;align-items:center;justify-content:center}
#card{position:relative;width:1080px;background:#ffe9b8 url("data:image/svg+xml,${pat}");padding-bottom:26px;margin-top:-160px}
.wmc{position:absolute;left:50%;top:50%;width:520px;height:520px;transform:translate(-50%,-50%);border-radius:50%;opacity:.13;pointer-events:none}.wmb{position:absolute;right:18px;bottom:18px;width:120px;height:120px;border-radius:50%;border:4px solid #f47c20;opacity:.92}
.hd{display:flex;align-items:center;gap:20px;background:#fff4dc;padding:24px 30px;border-bottom:2px solid #f2d79c}
.hd .av{width:84px;height:84px;border-radius:50%;background:#f47c20;display:flex;align-items:center;justify-content:center;font-size:50px}
.hd b{font-size:44px;font-weight:800;color:#3a2a00;flex:1}.hd span{font-size:44px}
.m{display:flex;align-items:flex-end;padding:22px 30px 0}
.a{flex:none;width:80px;height:80px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:46px;margin-right:18px;border:3px solid #fff}
.n{font-size:30px;font-weight:700;color:#7a6a40;margin:0 0 6px 6px}
.b{background:#fff;border-radius:30px;padding:18px 30px;max-width:780px;font-size:48px;line-height:1.3;color:#111;font-weight:500;box-shadow:0 2px 0 rgba(0,0,0,.08)}
.stk{background:#fff;border-radius:30px;padding:18px 40px 22px;text-align:center}
.stk .e{font-size:230px;line-height:1.05}.stk .c{font-size:76px;font-weight:900;color:#fff;-webkit-text-stroke:3px #111;text-shadow:0 5px 0 #111;margin-top:-10px}
.wm{position:fixed;bottom:110px;left:0;right:0;display:flex;align-items:center;justify-content:center;gap:22px;color:#fff;font-size:40px;font-weight:900}.wm img{width:130px;height:130px;border-radius:50%;border:5px solid #f47c20}.wm small{display:block;font-size:30px;font-weight:700;color:#ffd60a}`;
const item=it=>{const [who,txt]=it;let w=who,body;
 if(who==='STK'){const [s,e,c]=txt.split('|');w=s;body=`<div class="stk"><div class="e">${e}</div><div class="c">${esc(c)}</div></div>`;}
 else body=`<div class="b">${esc(txt)}</div>`;const p=P[w];
 return `<div class="m"><div class="a" style="background:${p[2]}">${p[1]}</div><div><div class="n">${p[0]}</div>${body}</div></div>`;};
(async()=>{const b=await chromium.launch();const pg=await b.newPage({viewport:{width:1080,height:1920}});fs.mkdirSync('st',{recursive:true});
 const shown=[];
 for(let i=0;i<L.length;i++){
  if(['LAUGH','UA'].includes(L[i][0]))continue;shown.push(L[i]);
  const head=shown.length<=4?`<div class="hd"><span>‹</span><div class="av">🏠</div><b>Phòng Sale Sợ Ế 🏠🏠</b><span>📞</span><span>📹</span></div>`:'';
  await pg.setContent(`<html><head><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@500;700;800;900&display=swap" rel="stylesheet"><style>${css}</style></head><body><div id="card">${head}<div id="ls">${shown.map(item).join('')}</div><img class="wmc" src="${LOGO}"><img class="wmb" src="${LOGO}"></div><div class="wm"><img src="${LOGO}"><div>Đi Làm Vui<small>@dilamvui.danang</small></div></div></body></html>`,{waitUntil:'networkidle'});
  await pg.evaluate(()=>document.fonts.ready);
  await pg.evaluate(()=>{const ls=document.getElementById('ls');while(document.getElementById('card').offsetHeight>1150&&ls.children.length>1)ls.removeChild(ls.firstChild);});
  await pg.screenshot({path:`st/${String(i).padStart(2,'0')}.png`});}
 await pg.setContent(`<html><head><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@800;900&display=swap" rel="stylesheet"></head><body style="margin:0;width:1080px;height:1920px;background:transparent;font-family:'Be Vietnam Pro'">
 <div style="position:absolute;inset:0;background:rgba(0,0,0,.86);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center">
 <img src="${LOGO}" style="width:300px;height:300px;border-radius:50%;border:8px solid #f47c20;margin-bottom:60px">
 <div style="font-size:64px;font-weight:900;color:#fff;line-height:1.35;padding:0 70px">Team mình đang tuyển sale,<br>nhận cả người mới.<br><span style="color:#ffd60a">Có đàn anh kèm từ số 0 😌</span></div>
 <div style="margin-top:60px;font-size:52px;font-weight:900;color:#fff;background:#f47c20;border-radius:60px;padding:22px 60px">Link ứng tuyển ở bio 👆</div></div></body></html>`,{waitUntil:'networkidle'});
 await pg.evaluate(()=>document.fonts.ready);await pg.screenshot({path:'end.png',omitBackground:true});await b.close();})();
