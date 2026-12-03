import html, subprocess, os
e=html.escape
CHATS=[
 ('z17','👔',[('D','16:45 Hôm nay'),('R','Em xin nghỉ việc ạ','16:45'),('L','Sao vậy em','16:46'),('R','Em muốn thử làm sale BĐS','16:46'),('L','Sale bấp bênh lắm em','16:47'),('R','Dạ bên đó có lương cứng, HĐLĐ, BHYT, BHXH đầy đủ ạ','16:48'),('L','…','16:52'),('L','Bên đó còn tuyển ko em','16:53')]),
 ('z18','🏠',[('D','15:30 Hôm nay'),('L','Em tư vấn kỹ ghê','15:30'),('L','Làm nghề lâu chưa em','15:31'),('I','Dạ em mới làm được 3 tuần 🥲')]),
 ('z19','👩',[('D','20:10 Hôm nay'),('L','Tết này con có thưởng ko','20:10'),('R','Con có hoa hồng mẹ ạ','20:11'),('L','Khác gì nhau','20:11'),('R','Hoa hồng thì ko cần đợi Tết 🙂','20:12'),('L','Thế tháng này có ko','20:13'),('R','Dạ… đang chờ khách ký','20:15')]),
 ('z20','🧑',[('D','11:20 Hôm nay'),('L','Ê sếp vừa tuyển người mới lương cao hơn t','11:20'),('R','Thế m xin tăng lương đi','11:21'),('L','Xin rồi, sếp bảo cuối năm xét','11:21'),('R','Cuối năm nào','11:22'),('L','🙂','11:25'),('R','Qua bên t đi, 3 tháng xét lương 1 lần','11:25')]),
 ('z21','🧑‍💼',[('D','18:00 Hôm nay'),('L','Hôm nay chốt được gì chưa em','18:00'),('R','Dạ có ạ','18:01'),('L','Giỏi! Chốt gì','18:01'),('R','Dạ em chốt… cửa phòng họp, em về cuối ạ','18:02'),('L','🙂','18:03')]),
 ('z22','👥',[('D','21:00 Hôm nay'),('L','Tèo|T vừa thi TOEIC xong','21:00'),('R','T vừa có chứng chỉ môi giới BĐS','21:01'),('L','Tí|Thi khó ko m','21:01'),('R','Có bộ ôn thi với thi thử miễn phí trên web','21:02'),('L','Tí|Gửi link','21:02'),('L','Tèo|Sao TOEIC ko có cái nào free vậy 😭','21:03')]),
 ('z23','👩‍🦰',[('D','10:05 Hôm nay'),('L','Em ơi căn này hướng gì','10:05'),('R','Dạ hướng Đông Nam ạ','10:06'),('L','Chị mệnh Hỏa có hợp ko em','10:06'),('R','Dạ để em hỏi lại trưởng nhóm ạ','10:07'),('L','Thế trưởng nhóm em mệnh gì','10:07'),('R','🥲','10:09')]),
 ('z24','🧑',[('D','15:00 Ngày 28'),('L','Chiều nay trà sữa ko','15:00'),('R','Cuối tháng rồi','15:01'),('L','Thì sao','15:01'),('R','Lương cứng hết rồi, hoa hồng chưa về','15:02'),('L','Thế t bao','15:02'),('R','Đi liền 🏃','15:02')]),
 ('z25','🧑‍💼',[('D','08:30 Thứ Hai'),('L','Tháng này mục tiêu 2 giao dịch nhé em','08:30'),('R','Dạ','08:31'),('I','Tháng trước 0 giao dịch anh ơi 🥲')]),
 ('z26','👧',[('D','19:20 Hôm nay'),('L','Anh ơi tối nay rảnh ko','19:20'),('R','Anh có hẹn khách','19:21'),('L','Thế mai','19:21'),('R','Mai anh dẫn khách đi xem dự án','19:22'),('L','Thế bao giờ anh rảnh','19:22'),('R','Khi nào khách… ký hợp đồng 🙂','19:23')]),
 ('z27','🏠',[('D','09:40 Hôm nay'),('L','Vay ngân hàng được bao nhiêu % em','09:40'),('R','Dạ để em hỏi bên ngân hàng rồi báo anh ngay ạ','09:41'),('L','Em ko biết à','09:41'),('R','Dạ em ko biết, nhưng em biết hỏi ai ạ 😌','09:42')]),
 ('z28','👧',[('D','20:45 Hôm nay'),('L','Anh ơi cho em mượn 500k','20:45'),('R','Cuối tháng rồi em','20:46'),('L','Anh làm bất động sản mà','20:46'),('R','Anh BÁN bất động sản','20:47'),('R','Chứ anh ko phải LÀ bất động sản 🙂','20:47')]),
 ('z29','🏠',[('D','14:10 Chủ Nhật'),('L','Em ơi anh tới dự án rồi, em đâu','14:10'),('R','Dạ em tới rồi ạ','14:11'),('L','Anh ko thấy em','14:15'),('R','Dạ em đang… đi lạc trong dự án ạ 🥲','14:16')]),
 ('z30','👥',[('D','16:00 Hôm nay'),('L','Trưởng phòng|Tối nay ai chốt deal thì team bao trà sữa nhé','16:00'),('R','Em ạ!!!','16:01'),('L','Trưởng phòng|Chốt được rồi à em','16:01'),('R','Dạ em chốt… order trà sữa ạ 🧋','16:02')]),
]
TEXTS=[('x07','Ghi CV “giao tiếp tốt”.<br>Vào làm mới biết:<br>giao tiếp tốt = gọi 50 cuộc :))'),
 ('x08','Lương 5tr thì chờ thưởng Tết.<br>Sale BĐS thì chờ… khách ký :))'),
 ('x09','Người ta học TOEIC 990.<br>Sale BĐS học<br>“Dạ anh ơi” 990 kiểu :))'),
 ('x10','Ngày 1: “Tháng này em chốt 3 deal”.<br>Ngày 30: “Em chốt được 3…<br>lịch hẹn” :))'),
 ('x11','Năm mới đổi việc.<br>Đổi luôn “cuối năm xét lương”<br>thành “3 tháng xét lương” :))'),
 ('x12','Chọn việc ko cần kinh nghiệm<br>thì cũng phải có người dạy chứ :))'),
 ('x13','2026: than lương thấp.<br>2027: thử sale BĐS xem sao :))')]
NAMES={'z17':('Sếp cty cũ','Vừa truy cập'),'z18':('Anh Khách Mới','Đang hoạt động'),'z19':('Mẹ ❤️','Vừa truy cập'),'z20':('Đồng nghiệp cty cũ','Vừa truy cập'),'z21':('Trưởng nhóm','Vừa truy cập'),'z22':('Hội bạn đại học 🎓','Nhóm'),'z23':('Chị Khách Hỏi Hướng Nhà','Vừa truy cập'),'z24':('Bạn thân 👯','Vừa truy cập'),'z25':('Trưởng phòng','Đang hoạt động'),'z26':('Crush 😳','Vừa truy cập'),'z27':('Anh Khách Hỏi Vay','Vừa truy cập'),'z28':('Em gái 🎀','Vừa truy cập'),'z29':('Anh Khách Xem Dự Án','Vừa truy cập'),'z30':('Đội KD Hoàng Hiệp 🔥','Nhóm')}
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
    o.append(f'<div class="c" id="{cid}"><div class="hd"><span class="bk">‹</span><div class="av">{ava if cid!="z06" else "👥"}</div><div class="nm"><b>{e(nm)}</b><span>{e(st)}</span></div><span class="ic">📞 📹</span><img class="logo" src="../logo/logo-A-t.png"></div><div class="wm"><img src="../../img/fb-page-anh-dai-dien.jpg"><b>Tuyển Sale BĐS Đà Nẵng</b></div>')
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
open('chat4.html','w',encoding='utf-8').write(''.join(o))
ids=[c[0] for c in CHATS]+[t[0] for t in TEXTS]
js="const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1350}});await p.goto('file://"+os.getcwd()+"/chat4.html',{waitUntil:'networkidle'});await p.waitForTimeout(500);for(const i of "+str(ids)+"){await p.locator('#'+i).screenshot({path:'ssn-'+i+'.jpg',type:'jpeg',quality:88});}await b.close()})()"
subprocess.run(['node','-e',js],check=True)
