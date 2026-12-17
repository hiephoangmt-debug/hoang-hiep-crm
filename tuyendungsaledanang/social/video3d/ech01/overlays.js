// Vẽ các lớp chữ trong suốt 720x1280 cho video ếch tập 1
const {chromium}=require('playwright');
const L=[
 ['c1',{cap:'Cuộc gọi đầu tiên đi sale 📞'}],
 ['c1b',{cap:'Cuộc gọi đầu tiên đi sale 📞',bub:'Dạ em chào anh, em gọi từ…',by:900}],
 ['c1c',{cap:'Cuộc gọi đầu tiên đi sale 📞',bub:'…ủa em gọi từ đâu ta 😵',by:900}],
 ['c2',{cap:'Khách nghe tư vấn 30 giây:',bub:'Để anh hỏi vợ đã 🙂',by:420}],
 ['c2b',{cap:'Khách nghe tư vấn 30 giây:',bub:'Để anh hỏi vợ đã 🙂',by:420,tag:'📋 Hồ sơ khách: ĐỘC THÂN',ty:640}],
 ['c3',{cap:'Sale:',bub:'Anh có vợ hồi nào vậy anh 😭',by:230}],
 ['c4',{cap:'Dẫn khách xem nhà lúc 12h trưa ☀️',bub:'Gần lắm anh, đi bộ 5 phút thôi 😊',by:1010}],
 ['c4b',{cap:'45 phút sau…',bub:'Khách: Còn xa không em, anh hết dưa rồi 🍉',by:1010}],
 ['c5',{cap:'Hôm sau khách gọi lại…'}],
 ['c5b',{cap:'KHÁCH CỌC THẬT!! 🎉',big:1,bub:'Khách: Anh hỏi vợ rồi. Mới cưới hôm qua 💍',by:1010}],
 ['end',{end:1}],
];
const css=`body{margin:0;width:720px;height:1280px;background:transparent;font-family:'Be Vietnam Pro',sans-serif;position:relative}
.cap{position:absolute;top:110px;left:30px;right:30px;text-align:center;font-size:44px;font-weight:900;color:#fff;line-height:1.2;
text-shadow:0 4px 0 #1B2D6B,0 -3px 0 #1B2D6B,3px 0 0 #1B2D6B,-3px 0 0 #1B2D6B,0 8px 18px rgba(0,0,0,.45)}
.big{font-size:60px;color:#ffd23f}
.bub{position:absolute;left:50%;transform:translateX(-50%);background:#fff;border:5px solid #1B2D6B;border-radius:34px;padding:16px 28px;font-size:38px;font-weight:800;color:#1B2D6B;width:max-content;max-width:620px;text-align:center;line-height:1.25;box-shadow:0 6px 0 rgba(27,45,107,.3)}
.tag{position:absolute;left:50%;transform:translateX(-50%) rotate(-4deg);background:#ffd23f;border:5px solid #1B2D6B;border-radius:14px;padding:12px 22px;font-size:36px;font-weight:900;color:#1B2D6B;white-space:nowrap}
.brand{position:absolute;bottom:40px;left:0;right:0;text-align:center;font-size:24px;font-weight:800;color:rgba(255,255,255,.92);text-shadow:0 2px 6px rgba(0,0,0,.6)}
.end{position:absolute;inset:0;background:rgba(27,45,107,.55);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center}
.end .t{font-size:84px;font-weight:900;color:#fff;text-shadow:0 6px 0 #f47c20}
.end .s{margin:26px 30px 0;font-size:36px;font-weight:800;color:#1B2D6B;background:#fff;border-radius:28px;padding:18px 26px;border:5px solid #1B2D6B}
.end .c{margin-top:30px;font-size:38px;font-weight:900;color:#fff;background:#f47c20;border-radius:50px;padding:16px 40px}`;
(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:720,height:1280}});
 for(const [id,o] of L){let h='';
  if(o.end)h=`<div class="end"><div class="t">Đi Làm Vui 😌</div><div class="s">Đi sale: chưa chắc giàu nhanh,<br>nhưng chuyện kể thì nhiều =))</div><div class="c">Link ứng tuyển ở bio 👆</div></div>`;
  else{h=`<div class="cap ${o.big?'big':''}">${o.cap}</div>`;if(o.tag)h+=`<div class="tag" style="top:${o.ty}px">${o.tag}</div>`;if(o.bub)h+=`<div class="bub" style="top:${o.by}px">${o.bub}</div>`;h+=`<div class="brand">Đi Làm Vui · tập 1</div>`;}
  await p.setContent(`<html><head><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@800;900&display=swap" rel="stylesheet"><style>${css}</style></head><body>${h}</body></html>`,{waitUntil:'networkidle'});
  await p.evaluate(()=>document.fonts.ready);await p.screenshot({path:`ov-${id}.png`,omitBackground:true});}
 await b.close();})();
