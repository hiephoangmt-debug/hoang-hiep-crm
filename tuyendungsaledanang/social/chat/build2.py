import html, subprocess, os
e=html.escape
# (side, text, time) side: L/R/D(date pill)/N(đã nhận)/X(text-post)
CHATS=[
 ('z01','👩',[('D','21:14 Hôm nay'),('L','Con làm gì mà tối nào cũng ôm điện thoại thế','21:14'),('R','Con làm sale bất động sản mẹ ạ','21:15'),('L','Bán nhà à? Thế bán luôn nhà mình đi, mẹ chán bà hàng xóm lắm rồi','21:15'),('R','Mẹ ơi nhà mình đang thuê mà','21:16'),('L','🙂','21:20')]),
 ('z02','🏠',[('D','09:02 Thứ Hai'),('R','Dạ anh ơi căn hôm qua anh thấy sao ạ','09:02'),('R','Anh ơi 🥺','14:30'),('R','Anh ơi bên em vừa có chính sách mới ạ','20:15'),('N','Đã xem'),('D','23:47 Thứ Năm'),('L','Em ơi căn đó còn ko','23:47'),('R','CÒN ANH ƠIIIIII','23:47')]),
 ('z03','🧑‍💼',[('D','17:30 Hôm nay'),('L','Hôm nay gọi được bnhiu cuộc','17:30'),('R','Dạ 30 cuộc anh','17:31'),('L','Có khách nào quan tâm ko','17:31'),('R','Dạ có 1 anh nói chuyện với em 45 phút luôn ạ','17:32'),('R','Cuối cùng anh ấy mời em mua bảo hiểm','17:32'),('L','?','17:33'),('N','Đã nhận')]),
 ('z04','👧',[('D','23:02 Hôm nay'),('L','Anh đang làm gì đấy','23:02'),('R','Đang tư vấn cho khách em','23:03'),('L','11h đêm tư vấn cái gì','23:03'),('R','Khách hỏi căn 2 phòng ngủ','23:03'),('L','Thế bao giờ anh tư vấn cho em căn 2 phòng ngủ','23:04'),('R','Để anh chốt xong căn này đã','23:04'),('N','Đã xem')]),
 ('z05','🧑',[('D','12:05 Hôm nay'),('L','Nghe nói m nghỉ văn phòng đi bán nhà à','12:05'),('R','Ừ','12:06'),('L','Lương cứng nhiêu','12:06'),('R','Pro Sales 7-10tr','12:06'),('L','Ít thế :))','12:06'),('R','Còn hoa hồng từng deal với thưởng marketing đến 10tr 1 deal nữa','12:07'),('L','Bên m còn tuyển ko','12:09'),('N','Đã nhận')]),
 ('z06','🙂',[('D','07:12 Thứ Bảy'),('L','Tèo|Cuối tuần đi Bà Nà ko tụi m','07:12'),('L','Tí|Đi','07:12'),('R','T có hẹn dẫn khách đi xem dự án','07:13'),('L','Tèo|Tuần nào m cũng hẹn khách','07:13'),('R','Tại tuần nào khách cũng có tiền','07:14'),('L','Tí|Cho t đi theo học với','07:15')]),
]
TEXTS=[('x01','Người ta sợ thứ Hai.<br>Sale sợ khách nói “để anh suy nghĩ thêm” :))'),
       ('x02','Làm sale BĐS:<br>lương cứng để sống,<br>hoa hồng để sống sót :))')]
NAMES={'z01':('Mẹ ❤️','Vừa truy cập'),'z02':('Anh Khách Xem Căn 2PN','Truy cập 3 ngày trước'),'z03':('Trưởng nhóm','Vừa truy cập'),'z04':('Em iu 💕','Vừa truy cập'),'z05':('Thằng bạn cty cũ','Vừa truy cập'),'z06':('Hội cà phê sáng ☕','5 thành viên')}
CSS='''*{margin:0;box-sizing:border-box}body{font-family:'Be Vietnam Pro',-apple-system,sans-serif;background:#888}
.c{width:1080px;min-height:1080px;background:#dfe6ef;position:relative;overflow:hidden;padding:40px 40px 50px;display:flex;flex-direction:column;gap:18px;margin-bottom:20px}
.hd{margin:-40px -40px 10px;background:linear-gradient(90deg,#0068ff,#0a8cff);color:#fff;display:flex;align-items:center;gap:20px;padding:30px 36px}.hd .bk{font-size:60px;font-weight:300;line-height:1}.hd .av{width:84px;height:84px;border-radius:50%;background:#dbe3f0;display:flex;align-items:center;justify-content:center;font-size:44px;flex:none}.hd .nm{flex:1}.hd .nm b{display:block;font-size:36px;font-weight:700}.hd .nm span{font-size:24px;opacity:.85}.hd .ic{font-size:36px;letter-spacing:24px}
img.logo{position:static!important;width:112px;height:112px;margin:-14px -10px -14px 0;opacity:1}img.logo.lb{position:absolute!important;margin:0;top:auto;bottom:40px;right:40px;width:250px;height:auto}
.wm{position:absolute;left:50%;top:54%;transform:translate(-50%,-50%);text-align:center;opacity:.13;pointer-events:none;z-index:0}.wm img{width:440px;height:440px;border-radius:50%;display:block;margin:0 auto 14px;filter:grayscale(.2)}.wm b{display:block;font-size:46px;font-weight:900;color:#1B2D6B;white-space:nowrap}
.d,.m,.n,.row{position:relative;z-index:1}
.logo{position:absolute;top:190px;right:40px;text-align:right;line-height:1;font-weight:900;color:#f47c20;font-size:44px;opacity:.85}.logo small{display:block;font-size:17px;letter-spacing:2px;color:#1B2D6B;margin-top:4px}
.d{align-self:center;background:rgba(80,90,110,.35);color:#fff;font-size:28px;font-weight:600;padding:10px 26px;border-radius:99px;margin:10px 0}
.m{position:relative;max-width:74%;font-size:38px;line-height:1.35;padding:22px 28px 16px;border-radius:22px;border:2px solid rgba(0,0,0,.05)}
.m .t{display:block;font-size:24px;color:#8a94a6;margin-top:10px}
.R{align-self:flex-end;background:#d4ebff}.L{background:#fff}
.row{display:flex;gap:16px;align-items:flex-start;max-width:84%}
.row .a{width:64px;height:64px;border-radius:50%;background:#c9d3e2;display:flex;align-items:center;justify-content:center;font-size:34px;flex:none}
.row .m{max-width:none}.gn{display:block;font-size:24px;color:#e8740c;font-weight:700;margin-bottom:4px}
.n{align-self:flex-end;background:rgba(80,90,110,.25);color:#fff;font-size:24px;padding:6px 16px;border-radius:99px;margin-top:-6px}
.x{width:1080px;height:1080px;background:#fff;display:flex;align-items:center;padding:90px;font-size:84px;font-weight:600;line-height:1.25;color:#111;position:relative;margin-bottom:20px}
'''
o=['<!doctype html><html><head><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;900&display=swap" rel="stylesheet"><style>'+CSS+'</style></head><body>']
for cid,ava,msgs in CHATS:
    nm,st=NAMES[cid]
    o.append(f'<div class="c" id="{cid}"><div class="hd"><span class="bk">‹</span><div class="av">{ava if cid!="z06" else "👥"}</div><div class="nm"><b>{e(nm)}</b><span>{e(st)}</span></div><span class="ic">📞 📹</span><img class="logo" src="../logo/logo-A-t.png"></div><div class="wm"><img src="../../img/fb-page-anh-dai-dien.jpg"><b>Tuyển Sale BĐS Đà Nẵng</b></div>')
    for m in msgs:
        k=m[0]
        if k=='D': o.append(f'<div class="d">{e(m[1])}</div>')
        elif k=='N': o.append(f'<div class="n">✓✓ {e(m[1])}</div>')
        elif k=='R': o.append(f'<div class="m R">{e(m[1])}<span class="t">{m[2]}</span></div>')
        else:
            t=m[1]; gn=''
            if '|' in t: n,t=t.split('|',1); gn=f'<span class="gn">{e(n)}</span>'
            o.append(f'<div class="row"><div class="a">{ava}</div><div class="m L">{gn}{e(t)}<span class="t">{m[2]}</span></div></div>')
    o.append('</div>')
for xid,t in TEXTS:
    o.append(f'<div class="x" id="{xid}"><div class="wm" style="top:50%;opacity:.08"><img src="../../img/fb-page-anh-dai-dien.jpg"><b>Tuyển Sale BĐS Đà Nẵng</b></div><div style="position:relative;z-index:1">{t}</div><img class="logo lb" src="../logo/logo-B-t.png"></div>')
o.append('</body></html>')
open('chat2.html','w',encoding='utf-8').write(''.join(o))
ids=[c[0] for c in CHATS]+[t[0] for t in TEXTS]
js="const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1350}});await p.goto('file://"+os.getcwd()+"/chat2.html',{waitUntil:'networkidle'});await p.waitForTimeout(500);for(const i of "+str(ids)+"){await p.locator('#'+i).screenshot({path:'ssn-'+i+'.jpg',type:'jpeg',quality:88});}await b.close()})()"
subprocess.run(['node','-e',js],check=True)
