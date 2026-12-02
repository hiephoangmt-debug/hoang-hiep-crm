import html, subprocess, os
# mỗi tin: ('L'|'R'|'T'(thời gian giữa)|'S'(đã xem), text)
CHATS=[
 dict(id='01',app='zalo',name='Mẹ ❤️',ava='👩',status='Vừa truy cập',msgs=[
  ('T','21:14'),
  ('L','Con làm việc gì mà tối nào cũng ôm điện thoại thế?'),
  ('R','Con làm sale bất động sản mẹ ạ'),
  ('L','Bán nhà à? Bán được căn nào chưa?'),
  ('R','Dạ… đang chốt ạ'),
  ('L','Thế bán luôn nhà mình đi, mẹ chán bà hàng xóm lắm rồi'),
  ('R','Mẹ ơi nhà mình đang thuê mà 🥲'),
  ('S','Đã xem'),
 ],punch='Không cần bán cho người nhà đâu. Khách có sẵn, công ty hỗ trợ 50–100% marketing 😌'),
 dict(id='02',app='messenger',name='Anh Khách Xem Căn 2PN',ava='🏠',status='Hoạt động 3 ngày trước',msgs=[
  ('T','Thứ Hai 09:02'),
  ('R','Dạ anh ơi, căn hôm qua anh thấy sao ạ?'),
  ('T','14:30'),
  ('R','Anh ơi 🥺'),
  ('T','20:15'),
  ('R','Anh ơi bên em vừa có chính sách mới ạ'),
  ('S','Đã xem lúc 20:16'),
  ('T','Thứ Năm 23:47'),
  ('L','Em ơi căn đó còn không'),
  ('R','CÒN ANH ƠIIIII 😭😭😭'),
 ],punch='Kỹ năng số 1 của sale: kiên nhẫn. Kỹ năng số 2: đừng ngủ quá sớm.'),
 dict(id='03',app='zalo',name='Trưởng nhóm',ava='🧑‍💼',status='Vừa truy cập',msgs=[
  ('T','17:30'),
  ('L','Hôm nay em gọi được bao nhiêu cuộc?'),
  ('R','Dạ 30 cuộc anh ạ'),
  ('L','Giỏi! Có khách nào quan tâm không?'),
  ('R','Dạ có 1 anh nói chuyện với em 45 phút luôn'),
  ('L','Ôi tốt quá. Anh ấy hỏi gì?'),
  ('R','Anh ấy mời em mua bảo hiểm ạ 🥲'),
  ('L','…mai anh ngồi nghe cùng em nhé'),
 ],punch='Người mới có người kèm những cuộc gọi đầu tiên. Đỡ bị khách "chốt ngược" 😂'),
 dict(id='04',app='messenger',name='Em iu 💕',ava='👧',status='Đang hoạt động',msgs=[
  ('T','23:02'),
  ('L','Anh đang làm gì đấy?'),
  ('R','Anh đang tư vấn cho khách em ạ'),
  ('L','Tư vấn gì mà 11 giờ đêm?'),
  ('R','Khách hỏi căn 2 phòng ngủ'),
  ('L','Thế bao giờ anh tư vấn cho em căn 2 phòng ngủ?'),
  ('R','Em đợi anh chốt xong căn này đã 😅'),
  ('L','😤'),
 ],punch='Muốn mua nhà cho người yêu thì… bắt đầu bằng việc bán nhà cho người khác 🏠'),
 dict(id='05',app='messenger',name='Thằng bạn công ty cũ',ava='🧑',status='Đang hoạt động',msgs=[
  ('T','12:05'),
  ('L','Nghe nói mày nghỉ văn phòng đi bán nhà hả?'),
  ('R','Ừ'),
  ('L','Lương cứng nhiêu?'),
  ('R','Pro Sales 7–10 củ'),
  ('L','Ít thế 😏'),
  ('R','Đó là khai vị thôi. Món chính là hoa hồng, tráng miệng là thưởng marketing đến 10 củ một deal'),
  ('L','…bên mày còn tuyển không 👀'),
 ],punch='Còn nha. Link nộp hồ sơ ở bình luận 👇'),
 dict(id='06',app='zalo',name='Hội cà phê sáng ☕',ava='👥',status='5 thành viên',group=True,msgs=[
  ('T','Thứ Bảy 07:12'),
  ('L','Tèo|Ê cuối tuần đi Bà Nà không tụi bây'),
  ('L','Tí|Đi!!!'),
  ('R','Tao có hẹn dẫn khách đi xem dự án'),
  ('L','Tèo|Tuần nào mày cũng hẹn khách 🙄'),
  ('R','Tại tuần nào khách cũng có tiền 💸'),
  ('L','Tí|…cho tao đi theo học với'),
 ],punch='Cuối tuần là "mùa" xem nhà. Làm nhiều được nhiều, có hoa hồng từng giao dịch.'),
]
CSS='''*{margin:0;box-sizing:border-box}body{font-family:'Be Vietnam Pro',-apple-system,sans-serif}
.c{width:1080px;height:1350px;position:relative;overflow:hidden;display:flex;flex-direction:column;margin-bottom:20px}
.zalo{background:#e2e9f1}.messenger{background:#fff}
.sb{height:62px;display:flex;justify-content:space-between;align-items:center;padding:0 46px;font-size:26px;font-weight:700}
.zalo .sb{background:#0068ff;color:#fff}.messenger .sb{color:#111}
.hd{display:flex;align-items:center;gap:20px;padding:14px 36px 22px}
.zalo .hd{background:#0068ff;color:#fff}.messenger .hd{border-bottom:2px solid #eee;color:#111}
.hd .bk{font-size:56px;font-weight:300;line-height:1}.zalo .hd .bk{color:#fff}.messenger .hd .bk{color:#0084ff}
.hd .av{width:84px;height:84px;border-radius:50%;background:#dbe3f0;display:flex;align-items:center;justify-content:center;font-size:46px;flex:none}
.hd .nm{flex:1}.hd .nm b{display:block;font-size:34px}.hd .nm span{font-size:23px;opacity:.85}
.messenger .hd .nm span{color:#65676b;opacity:1}
.hd .ic{font-size:36px;letter-spacing:22px}.messenger .hd .ic{color:#0084ff}
.body{flex:1;padding:26px 40px 0;display:flex;flex-direction:column;gap:14px}
.t{align-self:center;font-size:22px;font-weight:600;color:#65676b;margin:12px 0 4px}
.zalo .t{background:rgba(0,0,0,.18);color:#fff;padding:5px 16px;border-radius:99px}
.m{max-width:76%;font-size:34px;line-height:1.36;padding:18px 26px;border-radius:30px;font-weight:500}
.L{align-self:flex-start}.R{align-self:flex-end}
.messenger .L{background:#f0f0f0;color:#050505}.messenger .R{background:#0084ff;color:#fff}
.zalo .L{background:#fff;color:#081c36}.zalo .R{background:#e5efff;color:#081c36}
.zalo .m{border-radius:18px;box-shadow:0 1px 1px rgba(0,0,0,.08)}
.wrapL{display:flex;gap:14px;align-items:flex-end;align-self:flex-start;max-width:84%}
.wrapL .a{width:56px;height:56px;border-radius:50%;background:#dbe3f0;display:flex;align-items:center;justify-content:center;font-size:30px;flex:none}
.wrapL .m{max-width:none}.gn{display:block;font-size:22px;color:#8a94a6;font-weight:700;margin-bottom:4px}
.s{align-self:flex-end;font-size:22px;color:#8a94a6;font-weight:600;margin-top:-4px}
.in{display:flex;align-items:center;gap:22px;padding:18px 36px;font-size:36px}.zalo .in{background:#fff}.messenger .in{border-top:2px solid #eee}.in .x{flex:1;font-size:30px;color:#8a94a6;padding:16px 26px;border-radius:99px}.messenger .in .x{background:#f0f2f5}.zalo .in .x{padding-left:0}
.ft{background:#1B2D6B;color:#fff;padding:26px 46px 30px;display:flex;flex-direction:column;gap:14px}
.ft .p{font-size:31px;font-weight:800;line-height:1.35}
.ft .b{display:flex;justify-content:space-between;align-items:center;font-size:24px;font-weight:700;color:#c9d2ea}
.ft .b b{color:#f47c20}.ft .b span.r{background:#f47c20;color:#fff;padding:10px 20px;border-radius:12px}
'''
out=['<!doctype html><html><head><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@500;600;700;800&display=swap" rel="stylesheet"><style>'+CSS+'</style></head><body>']
for c in CHATS:
    e=html.escape
    ic='📞 📹' if c['app']=='messenger' else '📞 ☰'
    o=[f'<div class="c {c["app"]}" id="c{c["id"]}"><div class="sb"><span>{c["msgs"][0][1].split()[-1]}</span><span>📶 🔋</span></div>',
       f'<div class="hd"><span class="bk">‹</span><div class="av">{c["ava"]}</div><div class="nm"><b>{e(c["name"])}</b><span>{e(c["status"])}</span></div><span class="ic">{ic}</span></div><div class="body">']
    for k,t in c['msgs']:
        if k=='T': o.append(f'<div class="t">{e(t)}</div>')
        elif k=='S': o.append(f'<div class="s">{e(t)}</div>')
        elif k=='R': o.append(f'<div class="m R">{e(t)}</div>')
        else:
            if c.get('group'):
                n,t=t.split('|',1); o.append(f'<div class="wrapL"><div class="a">🙂</div><div class="m L"><span class="gn">{e(n)}</span>{e(t)}</div></div>')
            else:
                o.append(f'<div class="wrapL"><div class="a">{c["ava"]}</div><div class="m L">{e(t)}</div></div>')
    o.append(f'</div><div class="in">'+('➕ 📷 🖼️ <span class="x">Aa</span> 👍' if c['app']=='messenger' else '😊 <span class="x">Tin nhắn</span> 🎤 🖼️')+f'</div><div class="ft"><div class="p">{e(c["punch"])}</div><div class="b"><span>#ĐiLàmVui · Tuyển Sale BĐS Đà Nẵng · <b>Hoàng Hiệp</b></span><span class="r">tuyendungsaledanang.com</span></div></div></div>')
    out.append(''.join(o))
out.append('</body></html>')
open('chat.html','w',encoding='utf-8').write('\n'.join(out))
ids=[c['id'] for c in CHATS]
js="const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1350}});await p.goto('file://"+os.getcwd()+"/chat.html',{waitUntil:'networkidle'});await p.waitForTimeout(500);for(const i of "+str(ids)+"){await p.locator('#c'+i).screenshot({path:'tin-nhan-'+i+'.jpg',type:'jpeg',quality:88});}await b.close()})()"
subprocess.run(['node','-e',js],check=True)
