import html, subprocess, os
e=html.escape
CHATS=[
 ('z49','🧑',[('D','08:00 01/01'),('L','Năm mới m có mục tiêu gì','08:00'),('R','Tập gym, đọc sách, gọi 50 khách/ngày','08:01'),('L','Hôm nay làm được cái nào chưa','20:00'),('R','Gọi khách 💪','20:01'),('L','Còn gym với sách','20:01'),('R','Để năm sau 🙂','20:02')]),
 ('z50','🏠',[('D','09:15 Hôm nay'),('L','Em ơi căn hôm trước còn ko','09:15'),('R','Dạ còn anh ạ, anh qua xem lại ko ạ','09:15'),('L','Ok, sau Tết nha','09:16'),('R','Dạ năm ngoái anh cũng nói câu này ạ 🥲','09:16'),('L','Thì giờ sắp Tết rồi đó em 😌','09:17')]),
 ('z51','👩',[('D','19:30 Hôm nay'),('L','Tết này con về ko','19:30'),('R','Dạ về mẹ ơi','19:31'),('L','Về thì đừng tư vấn nhà cho cả xóm nha','19:31'),('R','Dạ… nếu họ hỏi thì sao ạ','19:32'),('L','Thì gửi giá cho mẹ trước 🙂','19:33')]),
 ('z52','🧑‍💼',[('D','08:05 Thứ Hai'),('L','Năm mới cả team lên mục tiêu nha','08:05'),('R','Dạ em lên rồi ạ','08:06'),('L','Mục tiêu gì','08:06'),('R','Ko bị khách “seen” nữa ạ','08:06'),('L','Mục tiêu thực tế hơn đi em 🙂','08:07')]),
 ('z53','🏠',[('D','15:40 Hôm nay'),('L','Mưa quá em, mai còn đi xem nhà ko','15:40'),('R','Dạ có anh, em mang áo mưa cho anh luôn ạ ☔','15:41'),('L','Mai nắng thì sao','15:41'),('R','Dạ em mang nón ạ 🧢','15:41'),('L','Em chuẩn bị kỹ ghê','15:42'),('R','Dạ em chỉ thiếu mỗi chữ ký của anh thôi ạ 🙂','15:42')]),
 ('z54','👥',[('D','12:10 Hôm nay'),('L','Hùng|Tết này đứa nào về quê','12:10'),('L','Lan|T về','12:10'),('R','T về, mà mang theo bảng giá','12:11'),('L','Hùng|Về quê bán nhà cho ai','12:11'),('R','Cho mấy bác hỏi “con làm ở đâu” đó 🙂','12:12')]),
 ('z55','🧑',[('D','21:00 Hôm nay'),('L','Bên m có thưởng Tết ko','21:00'),('R','Bên t có hoa hồng từng giao dịch','21:01'),('L','Thế Tết thì sao','21:01'),('R','Thì chốt trước Tết là có Tết 🙂','21:02')]),
 ('z56','👧',[('D','20:20 Hôm nay'),('L','Anh đi xem phim ko','20:20'),('R','Đi chứ, mấy giờ em','20:21'),('L','8h tối thứ 7','20:21'),('R','Thứ 7 anh có khách hẹn 5h…','20:22'),('R','…xem xong anh chạy qua liền 🏃','20:22'),('L','Nhớ đừng mang bảng giá vào rạp','20:23')]),
 ('z57','🏠',[('D','10:00 Hôm nay'),('L','Em gửi anh vị trí dự án','10:00'),('R','📍 Đã gửi vị trí','10:01'),('L','Anh tới rồi, ko thấy em','10:30'),('R','Dạ anh đứng chỗ nào ạ','10:30'),('L','Cổng dự án bên kia đường 🙂','10:31'),('R','Dạ anh đứng yên đó, em chạy qua ạ 🏃','10:31')]),
 ('z58','🐣',[('D','17:30 Hôm nay'),('L','Anh ơi hôm nay em bị 12 khách từ chối','17:30'),('R','Còn khách thứ 13 thì sao','17:31'),('L','Hẹn em đi xem nhà thứ 7 😳','17:31'),('R','Thấy chưa, 12 cái “ko” để đổi 1 cái “có” 💪','17:32')]),
 ('z59','👨',[('D','19:00 Hôm nay'),('L','Năm nay con định làm gì','19:00'),('R','Dạ con vẫn làm sale ba ạ','19:01'),('L','Vẫn suốt ngày “dạ anh ơi” hả','19:01'),('R','Dạ… ba ơi 🙂','19:02')]),
 ('z60','💎',[('D','14:00 Hôm nay'),('L','Căn này view gì em','14:00'),('R','Dạ view biển ạ 🌊','14:00'),('L','Thật ko','14:01'),('R','Dạ thật, anh đứng ban công nhìn chếch 45 độ là thấy ạ','14:01'),('L','Em thật thà ghê 😂','14:02'),('R','Dạ nên khách tin em ạ 🙂','14:02')]),
 ('z61','👥',[('D','18:00 Thứ Sáu'),('L','Trưởng phòng|Tối nay tất niên team nha cả nhà 🍲','18:00'),('L','Minh|Ai trả tiền anh','18:01'),('L','Trưởng phòng|Ai chốt deal tháng này trả','18:01'),('R','Em xin phép ăn ít thôi ạ 🥲','18:02'),('L','Trưởng phòng|Đùa đó, anh bao 😌','18:02')]),
 ('z62','🧑',[('D','22:30 Hôm nay'),('L','Chán việc quá m ơi','22:30'),('R','Qua bên t thử ko','22:31'),('L','T chưa làm sale bao giờ','22:31'),('R','Bên t đào tạo từ 0, có người kèm','22:31'),('L','Thế m kèm t hả','22:32'),('R','T kèm m đi ăn, sếp kèm m đi làm 😌','22:32')]),
 ('z63','🏠',[('D','11:45 Hôm nay'),('L','Em ơi cho anh xin số tài khoản','11:45'),('R','Dạ!!! 🎉 VCB 0123… ạ','11:45'),('L','Anh chuyển rồi nha','11:50'),('R','Dạ em cảm ơn anh, em gửi hợp đồng liền ạ','11:50'),('L','À anh trả tiền cà phê hôm trước thôi 🙂','11:51')]),
]
TEXTS=[]
NAMES={'z49':('Thằng bạn thân','Vừa truy cập'),'z50':('Anh Khách Sau Tết','Vừa truy cập'),'z51':('Mẹ ❤️','Vừa truy cập'),'z52':('Trưởng phòng','Đang hoạt động'),'z53':('Anh Khách Mùa Mưa','Vừa truy cập'),'z54':('Hội đồng hương 🏡','Nhóm'),'z55':('Bạn cùng lớp','Vừa truy cập'),'z56':('Crush 😳','Vừa truy cập'),'z57':('Anh Khách Xem Nhà','Đang hoạt động'),'z58':('Em sale mới 🐣','Vừa truy cập'),'z59':('Ba 👨','Vừa truy cập'),'z60':('Khách Hàng VIP 💎','Vừa truy cập'),'z61':('Team Sale 🔥','Nhóm'),'z62':('Bạn cũ cùng cty','Vừa truy cập'),'z63':('Anh Khách Quen','Vừa truy cập')}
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
.inp{margin:auto -40px -50px;background:#fff;display:flex;align-items:center;gap:20px;padding:26px 36px;font-size:40px;position:relative;z-index:1}.inp .tx{flex:1;font-size:38px;color:#081c36}.inp .tx i{display:inline-block;width:3px;height:40px;background:#0068ff;vertical-align:middle;margin-left:4px}.inp .sd{color:#0068ff;font-size:44px}
.x{width:1080px;height:1080px;background:#fff;display:flex;align-items:center;padding:90px;font-size:84px;font-weight:600;line-height:1.25;color:#111;position:relative;margin-bottom:20px}
'''
o=['<!doctype html><html><head><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;900&display=swap" rel="stylesheet"><style>'+CSS+'</style></head><body>']
for cid,ava,msgs in CHATS:
    nm,st=NAMES[cid]
    o.append(f'<div class="c" id="{cid}"><div class="hd"><span class="bk">‹</span><div class="av">{ava if cid!="z06" else "👥"}</div><div class="nm"><b>{e(nm)}</b><span>{e(st)}</span></div><span class="ic">📞 📹</span><img class="logo" src="../logo/logo-A-t.png"></div>')
    for m in msgs:
        k=m[0]
        if k=='D': o.append(f'<div class="d">{e(m[1])}</div>')
        elif k=='I': o.append(f'<div class="inp">😊<div class="tx">{e(m[1])}<i></i></div><span class="sd">➤</span></div>')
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
open('chat7.html','w',encoding='utf-8').write(''.join(o))
ids=[c[0] for c in CHATS]+[t[0] for t in TEXTS]
js="const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1350}});await p.goto('file://"+os.getcwd()+"/chat7.html',{waitUntil:'networkidle'});await p.waitForTimeout(500);for(const i of "+str(ids)+"){await p.locator('#'+i).screenshot({path:'ssn-'+i+'.jpg',type:'jpeg',quality:88});}await b.close()})()"
subprocess.run(['node','-e',js],check=True)
