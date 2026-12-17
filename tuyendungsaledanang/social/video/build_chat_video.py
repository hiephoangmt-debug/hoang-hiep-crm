"""Dựng video tin nhắn hiện dần (1080x1920) cho fanpage.
Chạy: python3 build_chat_video.py [id ...]   -> out/<id>.mp4
"""
import html, json, math, os, struct, subprocess, sys, wave

e = html.escape
HERE = os.path.dirname(os.path.abspath(__file__))
FPS_AUDIO = 44100

# (id, câu móc đầu video, tên lưu, avatar, tin nhắn, câu chốt cuối video)
# Tin: ('L', text) bên trái · ('R', text) bên phải · ('I', text) gõ dở chưa gửi
VIDEOS = [
 ('w01', 'Sale BĐS gặp lại người yêu cũ 😶', 'Người yêu cũ', '👩', [
   ('L', 'Dạo này anh sao rồi'),
   ('R', 'Anh ổn'),
   ('L', 'Em sắp cưới rồi'),
   ('R', 'Chúc mừng em'),
   ('P', 'Vợ chồng em mua nhà chưa? 🙂')], 'Tình có thể hết, nghề thì không :))'),
 ('w02', 'Khách hẹn 9h xem nhà… 🙂', 'Anh Khách Xem Nhà', '🏠', [
   ('L', '9h anh qua xem nhà nhé'),
   ('R', 'Dạ em đợi anh ở dự án ạ'),
   ('R', '9h30 rồi, anh tới đâu rồi ạ'),
   ('R', 'Anh ơi?'),
   ('L', 'Xin lỗi em, anh ngủ quên. Mai 9h nhé'),
   ('P', 'Dạ mai em… vẫn đợi ạ 🙂')], 'Kiên nhẫn của sale: không giới hạn :))'),
 ('w03', 'Sale BĐS xin nghỉ phép 🏖️', 'Trưởng phòng', '🧑‍💼', [
   ('R', 'Anh ơi mai em xin nghỉ 1 ngày'),
   ('L', 'Ok em, nghỉ cho khoẻ'),
   ('R', 'Anh ơi khách em hỏi căn góc, anh check giúp em'),
   ('L', 'Ủa em đang nghỉ mà?'),
   ('P', 'Dạ em nghỉ, điện thoại thì không ạ 🥲')], 'Sale nghỉ phép bản chính chủ :))'),
 ('w04', 'Tết về quê, mẹ hỏi con làm gì 🧧', 'Mẹ ❤️', '👩', [
   ('L', 'Họ hàng hỏi con làm gì thì mẹ nói sao'),
   ('R', 'Mẹ cứ nói con làm sale bất động sản'),
   ('L', 'Thế bác Hai hỏi có ai mua đất ko'),
   ('P', 'Mẹ hẹn bác mùng 2 giúp con 🙂')], 'Tết là mùa… gặp khách :))'),
 ('w05', 'Crush nhắn tin lúc 10h tối 🥺', 'Crush 😳', '👧', [
   ('L', 'Anh rảnh ko 🥺'),
   ('R', 'Rảnh!!'),
   ('L', 'Bạn em muốn mua nhà, anh tư vấn giúp nha'),
   ('R', '…'),
   ('P', 'Dạ anh gửi bảng giá ạ 🥲')], 'Tưởng được hẹn, hoá ra được… khách :))'),
 ('w06', 'Nhóm chat lớp đại học hỏi lương 👀', 'Lớp QTKD K15 🎓', '👥', [
   ('L', 'Hùng|Ê lương tụi mày giờ sao rồi'),
   ('L', 'Lan|Đủ sống'),
   ('L', 'Minh|Tạm tạm'),
   ('L', 'Hùng|Còn mày @Sale'),
   ('P', 'Tùy khách 🙂')], 'Câu trả lời thật nhất của sale :))'),
 ('w07', 'Khi mẹ hỏi con làm nghề gì 😅', 'Mẹ ❤️', '👩', [
   ('L', 'Con làm gì mà tối nào cũng ôm điện thoại thế'),
   ('R', 'Con làm sale bất động sản mẹ ạ'),
   ('L', 'Bán nhà à? Thế bán luôn nhà mình đi, mẹ chán bà hàng xóm lắm rồi'),
   ('R', 'Mẹ ơi nhà mình đang thuê mà'),
   ('PL', '🙂')], 'Mẹ chốt nhanh hơn con :))'),
 ('w08', 'Khách hỏi giảm giá 💸', 'Anh Khách Hỏi Giá', '💎', [
   ('L', 'Căn này bớt được ko em'),
   ('R', 'Dạ để em xin thêm chính sách cho anh ạ'),
   ('L', 'Bớt 50% được ko'),
   ('I', 'Anh ơi 50% là hỗ trợ marketing của em, ko phải giá nhà 🥲')], 'Khách nghe nhầm chính sách :))'),
 ('w09', 'Cuộc gọi đầu tiên của sale mới 📞', 'Trưởng nhóm', '🧑‍🏫', [
   ('L', 'Em gọi thử 1 khách đi'),
   ('R', 'Dạ'),
   ('R', 'Alo em chào anh, em là… em là…'),
   ('L', 'Em là ai?'),
   ('P', 'Dạ em run quá quên mất em là ai rồi 😭')], 'Ai cũng có cuộc gọi đầu tiên :))'),
 ('w10', 'Khách nhắn lúc 23h 🌙', 'Anh Khách VIP 💎', '💎', [
   ('L', 'Em ngủ chưa'),
   ('R', 'Dạ chưa ạ, anh cần em gửi bảng giá không ạ'),
   ('R', 'Em gửi luôn chính sách tháng này nha anh'),
   ('L', 'Ủa xin lỗi, anh nhắn nhầm người'),
   ('P', 'Dạ không sao, anh lưu số em luôn nha 🙂')], 'Sale không bỏ lỡ cơ hội nào :))'),
 ('w11', 'Hỏi bạn thân có mua nhà không 🤝', 'Bạn thân 🍻', '🍻', [
   ('R', 'Ê mày có định mua nhà không'),
   ('L', 'Tao đang nợ mày 200k nè'),
   ('R', 'Thôi khỏi trả'),
   ('L', 'Vậy là xong nợ hả'),
   ('P', 'Xong. Giờ mày nghe tao tư vấn 15 phút 🙂')], 'Tình bạn có giá… 200k :))'),
 ('w12', 'Ngày đầu đi làm sale 📚', 'Trưởng nhóm', '🧑‍🏫', [
   ('L', 'Hôm nay em học thuộc bảng giá nha'),
   ('R', 'Dạ em thuộc rồi ạ'),
   ('L', 'Giỏi! Căn B12 giá bao nhiêu?'),
   ('R', 'Dạ em mới thuộc… trang 1 ạ'),
   ('PL', 'Không sao, mai anh kèm em tiếp 😌')], 'Ở đây người mới có người kèm từ đầu :))'),
 ('w13', 'Sinh nhật của sale 🎂', 'Gia đình ❤️', '👨‍👩‍👧', [
   ('L', 'Thổi nến đi con, ước gì đi'),
   ('R', 'Con ước…'),
   ('L', 'Ước có người yêu hả'),
   ('P', 'Dạ ước khách cọc trước 30/12 ạ 🙏')], 'Điều ước của sale cuối năm :))'),
 ('w14', 'Cuối tháng của sale 📅', 'Team Sale 🔥', '👥', [
   ('L', 'Sếp|Tháng này bùng nổ nha cả nhà 🚀'),
   ('L', 'Lan|Dạ ngày 25 rồi sếp ơi'),
   ('L', 'Sếp|Còn 5 ngày, bùng nổ được'),
   ('L', 'Minh|Em vừa có khách cọc!!'),
   ('P', 'Thấy chưa, sếp nói là bùng nổ mà 😎')], 'Sếp nói bùng nổ là bùng nổ :))'),
 ('w15', 'Tổng kết năm của sale 🎉', 'Bản thân năm ngoái', '🙂', [
   ('L', 'Năm nay mày làm được gì'),
   ('R', 'Gọi 3.000 cuộc'),
   ('R', 'Đi 1 triệu bước xem nhà'),
   ('R', 'Uống 400 ly cà phê muối'),
   ('P', 'Và có nghề trong tay rồi 😌')], 'Năm sau, mình vào team cùng nhau nha :))'),
 ('w16', 'Mục tiêu năm mới của sale 🎯', 'Bản thân ngày 1/1', '🙂', [
   ('L', 'Năm nay mục tiêu là gì'),
   ('R', 'Dậy sớm'),
   ('R', 'Tập gym'),
   ('R', 'Bớt uống trà sữa'),
   ('L', 'Còn công việc?'),
   ('P', 'Khách hẹn là… phải đến 🙏')], 'Mục tiêu khiêm tốn nhất năm :))'),
 ('w17', 'Khách hẹn "sau Tết" 🧧', 'Anh Khách Sau Tết', '🏠', [
   ('R', 'Dạ anh ơi, căn hôm trước anh tính sao ạ'),
   ('L', 'Sau Tết nha em'),
   ('R', 'Dạ năm ngoái anh cũng nói vậy ạ'),
   ('L', 'Thì năm ngoái cũng có Tết mà'),
   ('P', 'Dạ… em đợi Tết này ạ 🙂')], 'Tết nào cũng là "sau Tết" :))'),
 ('w18', 'Ngày đi làm đầu năm 📅', 'Team Sale 🔥', '👥', [
   ('L', 'Sếp|Chúc mừng năm mới cả nhà 🎉'),
   ('L', 'Lan|Năm mới nhẹ nhàng nha sếp'),
   ('L', 'Sếp|Nhẹ nhàng: 30 lịch hẹn tháng 1 thôi'),
   ('L', 'Minh|Thôi ạ?'),
   ('P', 'Dạ nhẹ nhàng kiểu sale ạ 🙂')], 'Nhẹ nhàng bản sale BĐS :))'),
 ('w19', 'Hỏi bạn đi gym 🏋️', 'Thằng bạn gym', '💪', [
   ('L', 'Tối nay đi gym ko'),
   ('R', 'Thôi, hôm nay t đi đủ rồi'),
   ('L', 'Đi đâu'),
   ('R', '18.000 bước dẫn khách xem 3 dự án'),
   ('P', 'Gym của sale không cần thẻ thành viên 😎')], 'Sale BĐS: khỏi đóng tiền gym :))'),
 ('w20', 'Mưa Đà Nẵng và sale 🌧️', 'Anh Khách Mùa Mưa', '🏠', [
   ('L', 'Mưa quá em, hủy hẹn nha'),
   ('R', 'Dạ em mang áo mưa cho anh rồi ạ'),
   ('L', 'Thôi mai đi'),
   ('L', 'Mai nắng đẹp anh đi biển luôn'),
   ('P', 'Dạ… biển gần dự án lắm anh ơi 🙂')], 'Sale Đà Nẵng: mưa nắng gì cũng có cớ :))'),
 ('w21', 'Họ hàng hỏi lương 🧧', 'Đại gia đình 🏡', '👥', [
   ('L', 'Bác Hai|Năm nay lương con nhiêu'),
   ('R', 'Dạ lương cứng + hoa hồng ạ'),
   ('L', 'Bác Hai|Hoa hồng là sao'),
   ('R', 'Dạ bác mua nhà là con có hoa hồng ạ'),
   ('PL', 'Bác Hai|Thôi bác ko hỏi nữa 🙂')], 'Cách né câu hỏi lương ngày Tết :))'),
 ('w22', 'Crush hỏi kế hoạch năm mới 🥺', 'Crush 😳', '👧', [
   ('L', 'Năm mới anh có kế hoạch gì'),
   ('R', '30 lịch hẹn mỗi tháng'),
   ('L', 'Có lịch nào với em ko'),
   ('R', 'Có chứ'),
   ('P', 'Em muốn xem nhà mẫu thứ mấy? 🙂')], 'Sale hẹn hò cũng phải có lịch :))'),
 ('w23', 'Khách xem nhà lần thứ 5 🔁', 'Anh Khách Kỹ Tính', '🏠', [
   ('L', 'Mai anh qua xem lại nha em'),
   ('R', 'Dạ lần thứ 5 rồi anh ơi'),
   ('L', 'Lần này anh dẫn mẹ vợ'),
   ('R', 'Dạ em chuẩn bị ghế cho bác'),
   ('P', 'Lần 6 anh dẫn cả họ luôn ạ? 🙂')], 'Sale BĐS: hướng dẫn viên du lịch bất đắc dĩ :))'),
 ('w24', 'Bạn hỏi có nên làm sale không 🤔', 'Bạn cũ cùng cty', '🧑', [
   ('L', 'Chán việc quá m ơi'),
   ('L', 'T chưa làm sale bao giờ, vào được ko'),
   ('R', 'Bên t đào tạo từ 0'),
   ('R', 'Có người kèm từ cuộc gọi đầu tiên'),
   ('P', 'Nói nhiều như m là có lợi thế rồi 😌')], 'Ai cũng từng là người mới :))'),
 ('w25', 'Sale và ba 👨', 'Ba 👨', '👨', [
   ('L', 'Con ăn cơm chưa'),
   ('R', 'Dạ anh ơi em ăn rồi ạ'),
   ('L', '???'),
   ('R', 'Dạ con nhầm, ba ơi 🥲'),
   ('PL', 'Ba tưởng con bán luôn ba rồi 🙂')], 'Dạ anh ơi ngấm vào máu :))'),
 ('w26', 'Khách xin số tài khoản 💸', 'Anh Khách Quen', '🏠', [
   ('L', 'Em ơi cho anh xin số tài khoản'),
   ('R', 'Dạ!!! 🎉'),
   ('R', 'VCB 0123… ạ'),
   ('L', 'Anh chuyển rồi nha'),
   ('PL', 'Tiền cà phê hôm trước đó em 🙂')], 'Tim sale lên xuống như giá vàng :))'),
 ('w27', 'Tất niên của team 🍲', 'Team Sale 🔥', '👥', [
   ('L', 'Sếp|Tối nay tất niên nha cả nhà'),
   ('L', 'Lan|Ăn gì sếp'),
   ('L', 'Sếp|Lẩu'),
   ('L', 'Minh|Em có khách hẹn 7h'),
   ('P', 'Khách đi cùng ăn lẩu luôn ạ? 🙂')], 'Tất niên của sale: có khách là có tiệc :))'),
 ('w28', 'Ngày bị từ chối 12 lần 💔', 'Trưởng nhóm', '🧑‍💼', [
   ('R', 'Anh ơi hôm nay em bị 12 khách từ chối'),
   ('L', 'Khách thứ 13 sao'),
   ('R', 'Hẹn em thứ 7 đi xem nhà 😳'),
   ('L', '12 cái "không" đổi 1 cái "có"'),
   ('PL', 'Mai mình gọi tiếp nha 💪')], 'Bị từ chối là chuyện thường của nghề :))'),
 ('w29', 'Shipper gọi sale 📦', 'Anh Shipper 📦', '📦', [
   ('L', 'Em ơi ra lấy hàng'),
   ('R', 'Dạ anh chờ em 2 phút ạ'),
   ('R', 'À anh ơi nhà anh ở đâu ạ'),
   ('L', 'Hỏi chi vậy'),
   ('P', 'Dạ em hỏi xem anh có muốn đổi nhà ko ạ 🙂')], 'Sale BĐS: ai cũng là khách tiềm năng :))'),
 ('w30', 'Còn bao nhiêu ngày nữa Tết 🧧', 'Bản thân', '🙂', [
   ('L', 'Còn mấy ngày nữa Tết'),
   ('R', 'Hơn 20 ngày'),
   ('L', 'Kịp chốt deal ko'),
   ('R', 'Kịp nếu khách ko "sau Tết"'),
   ('P', 'Năm nay mình chốt trước Tết nha 💪')], 'Cuộc đua trước Tết của sale :))'),
]

CSS = '''*{margin:0;box-sizing:border-box}
body{width:1080px;height:1920px;overflow:hidden;font-family:'Be Vietnam Pro',-apple-system,sans-serif;background:#1B2D6B}
.top{height:330px;display:flex;align-items:center;justify-content:center;padding:40px 60px;text-align:center;color:#fff;font-size:64px;font-weight:900;line-height:1.2;text-wrap:balance}
.top span{color:#f47c20}
.ph{position:absolute;top:330px;left:40px;right:40px;bottom:200px;background:#dfe6ef;border-radius:44px;overflow:hidden;display:flex;flex-direction:column}
.hd{background:linear-gradient(90deg,#0068ff,#0a8cff);color:#fff;display:flex;align-items:center;gap:22px;padding:30px 34px;flex:none}
.hd .bk{font-size:64px;font-weight:300;line-height:1}.hd .av{width:92px;height:92px;border-radius:50%;background:#dbe3f0;display:flex;align-items:center;justify-content:center;font-size:50px;flex:none}
.hd .nm{flex:1}.hd .nm b{display:block;font-size:40px;font-weight:700}.hd .nm span{font-size:26px;opacity:.85}
.hd img{width:120px;height:120px;margin:-16px -10px -16px 0}
.bd{flex:1;position:relative;display:flex;flex-direction:column;gap:22px;padding:36px 34px;justify-content:flex-end;overflow:hidden}
.wm{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);opacity:.12;z-index:0}.wm img{width:460px;height:460px;border-radius:50%}
.m{position:relative;z-index:1;max-width:78%;font-size:46px;line-height:1.35;padding:24px 30px;border-radius:26px;border:2px solid rgba(0,0,0,.05);animation:pop .18s ease-out}
.R{align-self:flex-end;background:#d4ebff}.L{background:#fff}
.row{position:relative;z-index:1;display:flex;gap:16px;align-items:flex-start;max-width:86%}
.row .a{width:70px;height:70px;border-radius:50%;background:#c9d3e2;display:flex;align-items:center;justify-content:center;font-size:38px;flex:none}
.row .m{max-width:none}.gn{display:block;font-size:28px;color:#e8740c;font-weight:700;margin-bottom:4px}
.ty{font-size:46px;letter-spacing:8px;color:#8a94a6;padding:18px 30px}
.inp{background:#fff;display:flex;align-items:center;gap:20px;padding:28px 34px;font-size:44px;flex:none;position:relative;z-index:1}
.inp .tx{flex:1;font-size:42px;color:#081c36;min-height:56px}.inp .tx i{display:inline-block;width:3px;height:46px;background:#0068ff;vertical-align:middle;margin-left:4px}.inp .sd{color:#0068ff;font-size:48px}
.ft{position:absolute;left:0;right:0;bottom:0;height:200px;display:flex;align-items:center;justify-content:center;gap:22px;color:#fff;font-size:40px;font-weight:700}
.ft img{width:96px;height:96px;border-radius:50%;border:3px solid #f47c20}
.end{position:absolute;inset:0;z-index:10;background:#1B2D6B;display:none;flex-direction:column;align-items:center;justify-content:center;gap:50px;color:#fff;text-align:center;padding:80px}
.end .p{font-size:88px;font-weight:900;line-height:1.2}.end .s{font-size:44px;color:#f47c20;font-weight:700}
.end img{width:420px}
'''


def page(v):
    vid, hook, name, ava, msgs, punch = v
    o = ['<!doctype html><html><head><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700;900&display=swap" rel="stylesheet"><style>', CSS, '</style></head><body>']
    o.append(f'<div class="top"><div>{e(hook)}</div></div>')
    o.append(f'<div class="ph"><div class="hd"><span class="bk">‹</span><div class="av">{ava}</div><div class="nm"><b>{e(name)}</b><span>Vừa truy cập</span></div><img src="../logo/logo-A-t.png"></div><div class="bd" id="bd"></div><div class="inp">😊<div class="tx" id="tx"></div><span class="sd">➤</span></div></div>')
    o.append('<div class="ft"><img src="../logo/logo-A-t.png">Đi Làm Vui 😌</div>')
    o.append(f'<div class="end" id="end"><div class="p">{e(punch)}</div><img src="../logo/logo-B-t.png"><div class="s">Link ứng tuyển ở bình luận 👇</div></div>')
    o.append('<script>const AVA=' + json.dumps(ava) + ';const bd=document.getElementById("bd");')
    o.append('''function add(k,t){let d;if(k=="R"){d=document.createElement("div");d.className="m R";d.textContent=t;bd.appendChild(d)}
else{d=document.createElement("div");d.className="row";d.innerHTML='<div class="a"></div><div class="m L"></div>';d.querySelector(".a").textContent=AVA;const mm=d.querySelector(".m");if(t.includes("|")){const [n,r]=t.split("|");mm.innerHTML='<span class="gn"></span>';mm.querySelector(".gn").textContent=n;mm.append(r)}else mm.textContent=t;bd.appendChild(d)}return d}
function typing(on){const x=document.getElementById("ty");if(x)x.remove();if(on){const d=add("L","");d.id="ty";d.querySelector(".m").className="m L ty";d.querySelector(".m").textContent="•••"}}
function draft(t){document.getElementById("tx").innerHTML="";document.getElementById("tx").textContent=t;if(t!==null)document.getElementById("tx").insertAdjacentHTML("beforeend","<i></i>")}
function punch(z,x,y){const p=document.querySelector(".ph");p.style.transform=`translate(${x}px,${y}px) scale(${z})`;const m=bd.lastElementChild;m.style.outline=z>1.05?"6px solid #f47c20":"none"}
function ending(){document.getElementById("end").style.display="flex"}
</script></body></html>''')
    return ''.join(o)


def tone(freq, dur, vol):
    n = int(FPS_AUDIO * dur)
    return [vol * math.sin(2 * math.pi * freq * i / FPS_AUDIO) * math.exp(-i / (FPS_AUDIO * dur / 5)) for i in range(n)]


def cue_times(steps):
    """Mốc giây mỗi tin nhắn xuất hiện (theo thứ tự tin), để ghép giọng đọc."""
    out, t, in_draft = [], 0.0, False
    for js, d, _ in steps:
        if 'add("' in js and 'typing(true)' not in js:
            out.append(round(t, 2)); in_draft = False
        elif js.startswith('draft(') and not in_draft:
            out.append(round(t, 2)); in_draft = True
        t += d
    return out


def build(v, outdir):
    vid, msgs = v[0], v[4]
    work = os.path.join(outdir, vid + '_f')
    os.makedirs(work, exist_ok=True)
    htmlp = os.path.join(HERE, f'_{vid}.html')
    open(htmlp, 'w', encoding='utf-8').write(page(v))
    # kịch bản khung hình: (lệnh js, thời lượng giây, âm: None/'in'/'out')
    steps = [('', 1.2, None)]
    for k, t in msgs:
        read = 1.0 + len(t) / 22
        if k == 'L':
            steps.append(('typing(true)', 0.8, None))
            steps.append((f'typing(false);add("L",{json.dumps(t)})', read, 'in'))
        elif k == 'R':
            steps.append((f'add("R",{json.dumps(t)})', read, 'out'))
        elif k in ('P', 'PL'):
            side = 'R' if k == 'P' else 'L'
            if side == 'L':
                steps.append(('typing(true)', 0.8, None))
            steps.append(('typing(false);', 0.5, None))
            steps.append((f'add("{side}",{json.dumps(t)});punch(1.0,0,0)', 0.05, 'boom'))
            for dx, dy in [(-14, 6), (12, -8), (-8, 10), (10, -4), (-4, 4)]:
                steps.append((f'punch(1.04,{dx},{dy})', 0.05, None))
            steps.append(('punch(1.07,0,0)', 1.4 + len(t) / 22, None))
            steps.append(('punch(1.0,0,0)', 0.1, None))
        else:  # gõ dở, không gửi
            for j in range(1, 5):
                steps.append((f'draft({json.dumps(t[:len(t)*j//4])})', 0.45 if j < 4 else 2.4, None))
    steps.append(('', 0.8, None))
    steps.append(('ending()', 3.2, 'in'))
    cues = cue_times(steps)
    js = ("const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();"
          "const p=await b.newPage({viewport:{width:1080,height:1920}});"
          f"await p.goto('file://{htmlp}',{{waitUntil:'networkidle'}});await p.waitForTimeout(400);"
          f"const S={json.dumps([s[0] for s in steps])};"
          "for(let i=0;i<S.length;i++){if(S[i])await p.evaluate(S[i]);await p.waitForTimeout(120);"
          f"await p.screenshot({{path:'{work}/f'+String(i).padStart(3,'0')+'.png'}});}}await b.close()}})()")
    subprocess.run(['node', '-e', js], check=True)
    lst = os.path.join(work, 'list.txt')
    with open(lst, 'w') as f:
        for i, s in enumerate(steps):
            f.write(f"file 'f{i:03d}.png'\nduration {s[1]:.2f}\n")
        f.write(f"file 'f{len(steps)-1:03d}.png'\n")
    total = sum(s[1] for s in steps)
    audio = [0.0] * int(FPS_AUDIO * (total + 0.5))
    t = 0.0
    for s in steps:
        if s[2]:
            if s[2] == 'boom':
                snd = [a + b for a, b in zip(tone(70, 0.45, 0.9), tone(140, 0.45, 0.4))]
            elif s[2] == 'out':
                snd = tone(1320, 0.16, 0.35)
            else:
                snd = [a + b for a, b in zip(tone(880, 0.2, 0.3), tone(1760, 0.2, 0.12))]
            st = int(t * FPS_AUDIO)
            for i, a in enumerate(snd):
                if st + i < len(audio):
                    audio[st + i] += a
        t += s[1]
    wav = os.path.join(work, 'a.wav')
    with wave.open(wav, 'w') as w:
        w.setnchannels(1); w.setsampwidth(2); w.setframerate(FPS_AUDIO)
        w.writeframes(b''.join(struct.pack('<h', int(max(-1, min(1, a)) * 32000)) for a in audio))
    vdir = os.path.join(HERE, 'voice', vid)
    if os.path.isdir(vdir):
        files = sorted(f for f in os.listdir(vdir) if f[:2].isdigit())
        if files:
            ins, fl = ['-i', wav], ['[0]volume=0.5[a0]']
            for j, f in enumerate(files, 1):
                n = int(f[:2]) - 1
                if n < len(cues):
                    ins += ['-i', os.path.join(vdir, f)]
                    ms = int(cues[n] * 1000)
                    fl.append(f'[{j}]adelay={ms}|{ms},volume=1.6[a{j}]')
            k = len(fl)
            fl.append(''.join(f'[a{j}]' for j in range(k)) + f'amix=inputs={k}:duration=first:normalize=0[m]')
            mixed = os.path.join(work, 'mix.wav')
            subprocess.run(['ffmpeg', '-y', '-v', 'error', *ins, '-filter_complex', ';'.join(fl), '-map', '[m]', mixed], check=True)
            wav = mixed
    out = os.path.join(outdir, vid + '.mp4')
    subprocess.run(['ffmpeg', '-y', '-v', 'error', '-f', 'concat', '-safe', '0', '-i', lst, '-i', wav,
                    '-vf', 'fps=30,format=yuv420p', '-c:v', 'libx264', '-crf', '23', '-preset', 'medium',
                    '-c:a', 'aac', '-b:a', '128k', '-shortest', '-movflags', '+faststart', out], check=True)
    os.remove(htmlp)
    subprocess.run(['rm', '-rf', work])
    return out, total


if __name__ == '__main__':
    outdir = os.path.join(HERE, 'out')
    os.makedirs(outdir, exist_ok=True)
    want = sys.argv[1:]
    for v in VIDEOS:
        if not want or v[0] in want:
            print(*build(v, outdir))
