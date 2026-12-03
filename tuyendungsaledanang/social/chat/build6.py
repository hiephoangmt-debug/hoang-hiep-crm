import html, subprocess, os
e=html.escape
CHATS=[
 ('z32','🏠',[('D','15:10 Hôm nay'),('L','Em ơi trời nắng quá, mai xem nhà được ko','15:10'),('R','Dạ được anh','15:11'),('L','Mai mưa thì sao','15:11'),('R','Dạ em mang dù cho anh ạ ☂️','15:12'),('L','Thế để mốt đi','15:14'),('R','Dạ mốt em vẫn rảnh ạ 🙂','15:14')]),
 ('z33','👩',[('D','20:00 Hôm nay'),('L','Dạo này nói chuyện với mẹ toàn “dạ anh”, “dạ chị” là sao','20:00'),('R','Dạ quen miệng ạ','20:01'),('L','Mẹ là mẹ con chứ ko phải khách','20:01'),('R','Dạ chị… à dạ mẹ 🥲','20:02')]),
 ('z34','📦',[('D','15:02 Hôm nay'),('L','Em ơi ra lấy hàng','15:02'),('R','Dạ anh ơi em đang tư vấn khách ạ, anh đợi em 5 phút được ko ạ 🙏','15:02'),('L','Ủa nói chuyện với shipper mà lễ phép dữ vậy','15:03'),('R','Dạ quen rồi anh, ai cũng là khách tiềm năng ạ 🙂','15:03')]),
 ('z35','🧑‍💼',[('D','08:45 Thứ Hai'),('L','Tháng này team chạy quảng cáo nhé, công ty hỗ trợ chi phí','08:45'),('R','Dạ hỗ trợ bao nhiêu anh','08:46'),('L','50–100%','08:46'),('R','…','08:46'),('R','Em đăng ký chạy 2 chiến dịch luôn ạ 🙋','08:46')]),
 ('z36','🧑',[('D','07:30 Chủ Nhật'),('L','M đi đâu mà mặc đẹp thế','07:30'),('R','Đi gặp khách','07:31'),('L','Hôm qua cũng gặp khách','07:31'),('R','Hôm nay khách khác','07:31'),('L','Nói thật đi, m có bồ đúng ko','07:32'),('R','Bồ t tên là… hoa hồng 🙂','07:32')]),
 ('z37','🏠',[('D','16:20 Hôm nay'),('L','Giá căn này còn bớt được ko em','16:20'),('R','Dạ để em xin thêm chính sách cho anh ạ','16:21'),('L','Bớt 50% được ko','16:22'),('I','Anh ơi 50% là hỗ trợ marketing của em, ko phải giá nhà 🥲')]),
 ('z38','🐣',[('D','17:45 Hôm nay'),('L','Anh ơi kịch bản gọi khách ở đâu ạ','17:45'),('R','Trên web có bài kịch bản telesale đó em','17:46'),('L','Em đọc 3 lần rồi','17:50'),('L','Mà cầm máy lên vẫn run 😭','17:50'),('R','Mai anh ngồi gọi cùng em 💪','17:51')]),
 ('z39','👨',[('D','21:00 Hôm nay'),('L','Làm sale có được nghỉ cuối tuần ko con','21:00'),('R','Dạ cuối tuần là lúc khách rảnh đi xem nhà ba ạ','21:01'),('L','Thế bao giờ con rảnh','21:01'),('R','Dạ khi nào khách bận 🙂','21:02')]),
 ('z40','👧',[('D','23:30 Hôm nay'),('L','Noel anh tặng em gì','23:30'),('R','Anh tặng em 1 lịch hẹn','23:31'),('L','Hẹn đi chơi hả 🥰','23:31'),('R','Hẹn đi xem nhà mẫu 🎄','23:32'),('L','?','23:35')]),
 ('z41','💎',[('D','10:15 Hôm nay'),('L','Em gửi anh thông tin dự án nhé','10:15'),('R','📎 Thong-tin-du-an.pdf','10:16'),('L','Dài quá em tóm tắt giùm anh','10:30'),('R','Dạ tóm lại: đẹp, anh nên đi xem ạ 🙂','10:31')]),
 ('z42','👥',[('D','09:10 Hôm nay'),('L','Tèo|Lương tháng này m nhiêu','09:10'),('R','Bí mật','09:11'),('L','Tí|Cty bắt bảo mật lương à','09:11'),('R','Ko, tại t chưa tính xong hoa hồng 🙂','09:12')]),
 ('z43','👩‍💼',[('D','16:40 Hôm nay'),('R','Chị ơi hoa hồng tháng này của em tính chưa ạ','16:40'),('L','Đang tính em','16:42'),('R','Dạ chị tính kỹ giúp em nha','16:42'),('L','Kỹ lắm rồi, tính tới cả số lẻ','16:43'),('R','Dạ số lẻ cũng là tiền ạ 🥹','16:43')]),
 ('z44','🧑',[('D','12:30 Hôm nay'),('L','Bên m có KPI ko','12:30'),('R','Có','12:31'),('L','Có áp lực ko','12:31'),('R','Có','12:31'),('L','Thế sao m vẫn làm','12:32'),('R','Vì có hoa hồng 🙂','12:32')]),
 ('z45','🧑‍💼',[('D','11:30 Hôm nay'),('L','Sáng nay gọi được mấy khách em','11:30'),('R','Dạ 20 ạ','11:31'),('L','Hẹn được ai chưa','11:31'),('R','Dạ được 1 anh hẹn… gọi lại sau Tết 🥲','11:32')]),
 ('z46','👧',[('D','19:40 Hôm nay'),('L','Anh ơi bạn em hỏi bên anh còn tuyển ko','19:40'),('R','Còn, bạn em có kinh nghiệm chưa','19:41'),('L','Chưa, nhưng nói nhiều hơn em','19:41'),('R','Vậy là đủ điều kiện rồi 🙂','19:42')]),
 ('z47','🏠',[('D','22:05 Hôm nay'),('L','Em ngủ chưa','22:05'),('R','Dạ chưa anh','22:05'),('L','Anh hỏi tí, căn góc còn ko em','22:06'),('R','Dạ còn ạ','22:06'),('L','Ok mai anh hỏi tiếp, anh ngủ đây 😴','22:07'),('R','🥲','22:07')]),
 ('z48','👥',[('D','17:00 Thứ Hai'),('L','Trưởng phòng|Ai chưa nộp báo cáo tuần','17:00'),('R','Em nộp rồi ạ','17:01'),('L','Trưởng phòng|Báo cáo em ghi “cuộc gọi: nhiều, khách: tiềm năng”','17:02'),('R','Dạ em ghi ngắn gọn ạ 🙂','17:02'),('L','Trưởng phòng|Mai ghi số giùm anh','17:03')]),
]
TEXTS=[('x14','Sale mới: sợ gọi điện.<br>Sale cũ: sợ khách<br>ko nghe máy :))'),
 ('x15','Làm sale BĐS Đà Nẵng:<br>view biển là của khách,<br>view lịch hẹn là của mình :))'),
 ('x16','Lương cứng: đủ để yên tâm.<br>Hoa hồng: đủ để… mơ :))'),
 ('x17','Khách nói “gửi anh qua Zalo”<br>= bài kiểm tra kiên nhẫn<br>chính thức bắt đầu :))'),
 ('x18','Nghề gì vừa học luật,<br>vừa học tâm lý,<br>vừa thuộc hết đường tắt?<br>Sale BĐS :))'),
 ('x19','Noel ko có người yêu cũng được.<br>Có khách hẹn xem nhà<br>là vui rồi :))'),
 ('x20','Dân văn phòng đếm ngày nhận lương.<br>Sale BĐS đếm<br>số khách hẹn :))'),
 ('x21','Ko cần CV đẹp.<br>Chỉ cần ko ngại nói<br>“Dạ anh ơi” :))'),
 ('x22','3 tháng xét lương 1 lần<br>= 1 năm có 4 lần<br>hy vọng :))'),
 ('x23','Cuối năm tổng kết:<br>gọi bao nhiêu cuộc thì ko nhớ,<br>khách nào chốt thì nhớ cả đời :))')]
NAMES={'z32':('Anh Khách Xem Nhà','Vừa truy cập'),'z33':('Mẹ ❤️','Vừa truy cập'),'z34':('Anh Shipper 📦','Vừa truy cập'),'z35':('Trưởng phòng','Đang hoạt động'),'z36':('Bạn cùng phòng trọ','Vừa truy cập'),'z37':('Anh Khách Hỏi Giá','Đang hoạt động'),'z38':('Em sale mới 🐣','Vừa truy cập'),'z39':('Ba 👨','Vừa truy cập'),'z40':('Crush 😳','Vừa truy cập'),'z41':('Khách Hàng VIP 💎','Vừa truy cập'),'z42':('Hội cà phê sáng ☕','Nhóm'),'z43':('Chị Kế Toán 💰','Vừa truy cập'),'z44':('Thằng bạn cty cũ','Vừa truy cập'),'z45':('Trưởng nhóm','Vừa truy cập'),'z46':('Em gái 🎀','Vừa truy cập'),'z47':('Anh Khách 22h','Vừa truy cập'),'z48':('Đội KD Hoàng Hiệp 🔥','Nhóm')}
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
open('chat6.html','w',encoding='utf-8').write(''.join(o))
ids=[c[0] for c in CHATS]+[t[0] for t in TEXTS]
js="const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1350}});await p.goto('file://"+os.getcwd()+"/chat6.html',{waitUntil:'networkidle'});await p.waitForTimeout(500);for(const i of "+str(ids)+"){await p.locator('#'+i).screenshot({path:'ssn-'+i+'.jpg',type:'jpeg',quality:88});}await b.close()})()"
subprocess.run(['node','-e',js],check=True)
