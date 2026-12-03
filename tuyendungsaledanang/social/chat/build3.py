import html, subprocess, os
e=html.escape
CHATS=[
 ('z07','👨',[('D','20:30 Hôm nay'),('L','Làm sale BĐS lương bnhiu con','20:30'),('R','Lương cứng có, còn lại tùy con chăm ba ạ','20:31'),('L','Thế tháng này con chăm ko','20:31'),('R','Dạ tháng này con… đang học ạ','20:32'),('L','🙂','20:35')]),
 ('z08','🏠',[('D','10:12 Hôm nay'),('L','Căn này giá bao nhiêu em','10:12'),('R','Dạ em gửi anh bảng giá chi tiết ạ','10:13'),('R','📎 Bang-gia-moi-nhat.pdf','10:13'),('L','Sao đắt thế','10:20'),('R','Dạ vì view biển anh ạ','10:20'),('L','Thế có căn nào view… ví tiền của anh ko','10:21')]),
 ('z09','👥',[('D','14:05 Hôm nay'),('L','Trưởng phòng|Chiều nay ai có khách hẹn xem dự án','14:05'),('R','Em có 1 khách ạ','14:06'),('L','Trưởng phòng|Khách quan tâm căn nào','14:06'),('R','Dạ khách chưa nói, khách chỉ hỏi chỗ đậu xe','14:07'),('L','Trưởng phòng|Ok vậy là khách tới thật rồi 👍','14:07')]),
 ('z10','🧑',[('D','18:40 Hôm nay'),('L','Tối cà phê ko','18:40'),('R','Ok','18:41'),('L','Ủa sao m mặc vest đi cà phê','19:12'),('R','T vừa dẫn khách đi xem dự án về','19:12'),('L','Rồi chốt chưa','19:13'),('R','Chốt… lịch hẹn lần 2 🙂','19:13')]),
 ('z11','💎',[('D','06:15 Chủ Nhật'),('L','Em ơi','06:15'),('L','Anh muốn đi xem nhà','06:15'),('R','Dạ anh muốn xem lúc nào ạ','06:16'),('L','Bây giờ','06:16'),('R','Dạ em tới liền 🏃','06:16'),('N','Đã xem')]),
 ('z12','👧',[('D','22:10 Hôm nay'),('L','Anh làm nghề gì vậy','22:10'),('R','Anh làm bất động sản','22:11'),('L','Oa vậy chắc anh có nhiều nhà lắm','22:11'),('R','Có nhiều nhà… của khách 🙂','22:12'),('N','Đã xem')]),
 ('z13','👩',[('D','19:05 Hôm nay'),('L','Con ơi bác Tư muốn bán miếng đất','19:05'),('R','Dạ để con hỗ trợ bác','19:06'),('L','Bác hỏi phí bao nhiêu','19:06'),('R','Dạ phí theo quy định mẹ ạ','19:07'),('L','Bác bảo người nhà mà còn lấy phí à','19:09'),('R','🥲','19:10')]),
 ('z14','🧑‍💼',[('D','21:30 Hôm nay'),('L','Mai họp đầu ngày nhé','21:30'),('R','Dạ','21:30'),('L','Nhớ mang sổ ghi chép','21:31'),('R','Dạ','21:31'),('L','Nhớ sạc điện thoại','21:31'),('R','Dạ','21:31'),('L','Nhớ… đừng mang dép lào','21:32'),('R','Sao anh biết 😳','21:32')]),
 ('z15','🧑',[('D','09:00 Mùng 5'),('L','Lương tháng này về chưa m','09:00'),('R','Lương cứng về rồi','09:01'),('L','Còn hoa hồng','09:01'),('R','Đợi khách ký hợp đồng','09:02'),('L','Khi nào ký','09:02'),('R','Tuần sau… chắc vậy 🙂','09:03')]),
 ('z16','🏠',[('D','15:20 Thứ Bảy'),('L','Em ơi nhà mẫu đẹp quá','15:20'),('R','Dạ anh ưng căn nào ạ','15:21'),('L','Anh ưng hết','15:21'),('R','Dạ vậy mình chọn 1 căn trước nhé anh','15:21'),('L','Ko, anh chỉ ưng thôi 🙂','15:22')]),
]
TEXTS=[('x03','Lương 5tr thì sinh tồn.<br>Lương cứng + hoa hồng<br>thì… sống :))'),
       ('x04','Sale BĐS ko sợ bị từ chối.<br>Chỉ sợ khách… seen :))'),
       ('x05','Tuyển người thích nói chuyện.<br>Ko cần kinh nghiệm,<br>chỉ cần ko ngại nói nhiều :))'),
       ('x06','Tháng 12 rồi.<br>Người ta đếm ngày nghỉ Tết,<br>sale đếm… lịch hẹn khách :))')]
NAMES={'z07':('Ba 👨','Vừa truy cập'),'z08':('Anh Khách Hỏi Giá','Vừa truy cập'),'z09':('Đội KD Hoàng Hiệp 🔥','Nhóm'),'z10':('Bạn thân 👯','Vừa truy cập'),'z11':('Khách Hàng Tiềm Năng 💎','Vừa truy cập'),'z12':('Crush 😳','Vừa truy cập'),'z13':('Mẹ ❤️','Vừa truy cập'),'z14':('Trưởng nhóm','Vừa truy cập'),'z15':('Thằng bạn cty cũ','Vừa truy cập'),'z16':('Anh Khách Nhà Mẫu','Truy cập 2 giờ trước')}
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
open('chat3.html','w',encoding='utf-8').write(''.join(o))
ids=[c[0] for c in CHATS]+[t[0] for t in TEXTS]
js="const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1350}});await p.goto('file://"+os.getcwd()+"/chat3.html',{waitUntil:'networkidle'});await p.waitForTimeout(500);for(const i of "+str(ids)+"){await p.locator('#'+i).screenshot({path:'ssn-'+i+'.jpg',type:'jpeg',quality:88});}await b.close()})()"
subprocess.run(['node','-e',js],check=True)
