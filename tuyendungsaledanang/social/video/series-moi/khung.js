// Khung dọc 9:16 phủ kín (không nền đen). node khung.js -> st/NN.png, hook.png, end.png, cover.png
const {chromium}=require('playwright');const fs=require('fs');
const K=JSON.parse(fs.readFileSync('kichban.json','utf8'));
const LOGO='data:image/png;base64,'+fs.readFileSync('../../../tiktok/anh-dai-dien-tiktok.png').toString('base64');
const P={SEP:['Sếp','🧔','#ffd6a5'],TUNG:['Tùng Mới Vô','🐣','#fff3b0'],VY:['Vy Sale Lâu Năm','💅','#ffc8dd'],KH:['Khách (Tùng chụp màn hình)','🙎‍♂️','#d8f3dc'],ME:['Mẹ Tùng','👩‍🦳','#e0d4ff'],HAI:['Anh Hải','😎','#cde7ff'],MOI:['Bạn Mới','🐥','#fff3b0']};
const esc=s=>s.replace(/&/g,'&amp;').replace(/</g,'&lt;');
const pat=encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' width='300' height='300'><text x='20' y='90' font-size='70' opacity='.16'>🏠</text><text x='170' y='230' font-size='70' opacity='.16'>🔑</text></svg>`);
const FONT=`<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@500;700;800;900&display=swap" rel="stylesheet">`;
const css=`body{margin:0;width:1080px;height:1920px;font-family:'Be Vietnam Pro',sans-serif;overflow:hidden;background:#ffe2a8 url("data:image/svg+xml,${pat}");position:relative}
.top{position:absolute;left:0;right:0;top:0;height:300px;background:linear-gradient(#1B2D6B,#24408f);display:flex;flex-direction:column;justify-content:center;padding:40px 60px 0;box-sizing:border-box}
.ep{font-size:34px;font-weight:800;color:#ffd60a;letter-spacing:2px}.tt{font-size:64px;font-weight:900;color:#fff;line-height:1.15}
.hd{position:absolute;top:300px;left:0;right:0;display:flex;align-items:center;gap:20px;background:#fff4dc;padding:20px 40px;border-bottom:3px solid #f2c46b}
.hd .av{width:74px;height:74px;border-radius:50%;background:#f47c20;display:flex;align-items:center;justify-content:center;font-size:44px}.hd b{font-size:40px;font-weight:800;color:#3a2a00}
#ls{position:absolute;left:0;right:0;bottom:330px;top:420px;display:flex;flex-direction:column;justify-content:flex-end;overflow:hidden}
.m{display:flex;align-items:flex-end;padding:20px 40px 0}
.a{flex:none;width:84px;height:84px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:48px;margin-right:18px;border:3px solid #fff}
.n{font-size:30px;font-weight:700;color:#7a5a10;margin:0 0 6px 6px}
.b{background:#fff;border-radius:30px;padding:18px 30px;max-width:760px;font-size:50px;line-height:1.3;color:#111;font-weight:600;box-shadow:0 3px 0 rgba(0,0,0,.1)}
.kh .b{background:#e9fbe9;border:4px dashed #4caf50}
.new .b,.new .stk{animation:none;outline:6px solid #f47c20}
.stk{background:#fff;border-radius:30px;padding:14px 40px 20px;text-align:center}.stk .e{font-size:200px;line-height:1.05}.stk .c{font-size:72px;font-weight:900;color:#fff;-webkit-text-stroke:3px #111;text-shadow:0 5px 0 #111}
.wm{position:absolute;bottom:120px;left:60px;display:flex;align-items:center;gap:20px;font-size:38px;font-weight:900;color:#1B2D6B}.wm img{width:110px;height:110px;border-radius:50%;border:5px solid #f47c20}.wm small{display:block;font-size:28px;color:#f47c20}
.hook{position:absolute;inset:0;background:rgba(27,45,107,.93);display:flex;align-items:center;justify-content:center;text-align:center;padding:0 70px}
.hook div{font-size:96px;font-weight:900;color:#fff;line-height:1.2}.hook span{color:#ffd60a}`;
const top=`<div class="top"><div class="ep">PHÒNG SALE SỢ Ế · TẬP ${K.tap}</div><div class="tt">${esc(K.ten)}</div></div><div class="hd"><div class="av">🏠</div><b>Phòng Sale Sợ Ế 🏠🏠</b></div>`;
const wm=`<div class="wm"><img src="${LOGO}"><div>Đi Làm Vui<small>@dilamvui.danang</small></div></div>`;
const item=(it,isNew)=>{const [who,txt]=it;let w=who,body;
 if(who==='STK'){const [s,e,c]=txt.split('|');w=s;body=`<div class="stk"><div class="e">${e}</div><div class="c">${esc(c)}</div></div>`;}
 else body=`<div class="b">${esc(txt)}</div>`;const p=P[w];
 return `<div class="m ${who==='KH'?'kh':''} ${isNew?'new':''}"><div class="a" style="background:${p[2]}">${p[1]}</div><div><div class="n">${p[0]}</div>${body}</div></div>`;};
const page=inner=>`<html><head>${FONT}<style>${css}</style></head><body>${inner}</body></html>`;
(async()=>{const b=await chromium.launch();const pg=await b.newPage({viewport:{width:1080,height:1920}});fs.mkdirSync('st',{recursive:true});
 const shot=async(html,path)=>{await pg.setContent(page(html),{waitUntil:'networkidle'});await pg.evaluate(()=>document.fonts.ready);
  await pg.evaluate(()=>{const ls=document.getElementById('ls');if(!ls)return;while(ls.scrollHeight>ls.clientHeight&&ls.children.length>1)ls.removeChild(ls.firstChild);});await pg.screenshot({path});};
 await shot(`${top}<div id="ls"></div>${wm}<div class="hook"><div>${K.hook}</div></div>`,'hook.png');
 for(let i=0;i<K.msgs.length;i++) await shot(`${top}<div id="ls">${K.msgs.slice(0,i+1).map((m,j)=>item(m,j===i)).join('')}</div>${wm}`,`st/${String(i).padStart(2,'0')}.png`);
 await shot(`<div style="position:absolute;inset:0;background:linear-gradient(160deg,#1B2D6B,#2b4aa0);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:0 70px">
  <img src="${LOGO}" style="width:260px;height:260px;border-radius:50%;border:8px solid #f47c20;margin-bottom:50px">
  <div style="font-size:60px;font-weight:900;color:#fff;line-height:1.3">Theo dõi <span style="color:#ffd60a">Đi Làm Vui</span><br>để xem tập sau nha 👇</div>
  <div style="margin-top:60px;font-size:34px;font-weight:800;color:#ffd60a;letter-spacing:2px">TẬP SAU</div>
  <div style="margin-top:10px;font-size:62px;font-weight:900;color:#1B2D6B;background:#ffd60a;border-radius:40px;padding:26px 50px;line-height:1.25">${esc(K.tiep)}</div></div>`,'end.png');
 await shot(`<div style="position:absolute;inset:0;background:#ffe2a8 url('data:image/svg+xml,${pat}');display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:0 70px">
  <div style="font-size:46px;font-weight:900;color:#fff;background:#1B2D6B;border-radius:40px;padding:14px 44px">PHÒNG SALE SỢ Ế · TẬP ${K.tap}</div>
  <div style="font-size:150px;margin:40px 0 10px">${K.icon||'🙎‍♂️💬'}</div>
  <div style="font-size:100px;font-weight:900;color:#1B2D6B;line-height:1.1;-webkit-text-stroke:2px #1B2D6B">${esc(K.ten)}</div>
  <div style="margin-top:40px;font-size:56px;font-weight:800;color:#f47c20">…và cú lật không ai ngờ 😳</div></div>${wm}`,'cover.png');
 await b.close();})();
