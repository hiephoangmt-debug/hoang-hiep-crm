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
 ('v01', 'Khi mẹ hỏi con làm nghề gì 😅', 'Mẹ ❤️', '👩', [
   ('L', 'Con làm gì mà tối nào cũng ôm điện thoại thế'),
   ('R', 'Con làm sale bất động sản mẹ ạ'),
   ('L', 'Bán nhà à? Thế bán luôn nhà mình đi, mẹ chán bà hàng xóm lắm rồi'),
   ('R', 'Mẹ ơi nhà mình đang thuê mà'),
   ('L', '🙂')], 'Mẹ chốt nhanh hơn con :))'),
 ('v02', 'Crush hỏi nghề 😳', 'Crush 😳', '👧', [
   ('L', 'Anh làm nghề gì vậy'),
   ('R', 'Anh bán nhà'),
   ('L', 'Wow, thế anh có nhà chưa'),
   ('R', 'Anh có…'),
   ('R', 'bảng giá 🙂'),
   ('L', '?')], 'Chưa có nhà nhưng có nghề :))'),
 ('v03', 'Sếp báo tin vui đầu tháng', 'Trưởng phòng', '🧑‍💼', [
   ('L', 'Tháng này chạy quảng cáo nha, công ty hỗ trợ đến 100%'),
   ('R', '100% là sao anh'),
   ('L', 'Là em ko mất đồng nào'),
   ('R', '…'),
   ('R', 'Anh ơi tối nay chạy luôn được ko 🏃')], 'Chỉ có sale mới hiểu niềm vui này :))'),
 ('v04', 'Ba hỏi thu nhập 👀', 'Ba 👨', '👨', [
   ('L', 'Làm sale có ổn ko con'),
   ('R', 'Dạ ổn ba, có hợp đồng, BHXH đầy đủ'),
   ('L', 'Thế lương?'),
   ('R', 'Dạ lương cứng + hoa hồng, tùy con chăm ạ'),
   ('L', 'Thế sao sáng nay ba thấy con ngủ tới 9h'),
   ('I', 'Dạ tối qua con trả lời khách tới 1h ạ 🥲')], 'Ba hỏi câu nào cũng trúng :))'),
 ('v05', 'Khách nhắn lúc 22h', 'Anh Khách 22h', '🏠', [
   ('L', 'Em ngủ chưa'),
   ('R', 'Dạ chưa anh'),
   ('L', 'Anh hỏi tí, căn góc còn ko em'),
   ('R', 'Dạ còn ạ!!'),
   ('L', 'Ok mai anh hỏi tiếp, anh ngủ đây 😴'),
   ('R', '🥲')], 'Khách ngủ ngon, sale thức tới sáng :))'),
 ('v06', 'Đứa bạn xin vào làm sale', 'Thằng bạn thân', '🧑', [
   ('L', 'Bên m còn tuyển ko'),
   ('R', 'Còn'),
   ('L', 'T chưa có kinh nghiệm'),
   ('R', 'Có người kèm'),
   ('L', 'T nói hơi nhiều'),
   ('R', 'Càng tốt'),
   ('L', 'T hơi lười'),
   ('R', '…'),
   ('R', 'Cái này thì phải sửa 🙂')], 'Điều kiện duy nhất: ko lười :))'),
 ('v07', 'Cuộc gọi đầu tiên của sale mới', 'Trưởng nhóm', '🧑‍🏫', [
   ('L', 'Em gọi thử 1 khách đi'),
   ('R', 'Dạ'),
   ('R', 'Alo em chào anh, em là… em là…'),
   ('L', 'Em là ai?'),
   ('R', 'Dạ em run quá quên mất em là ai rồi 😭'),
   ('L', 'Mai anh ngồi gọi cùng em 💪')], 'Ai cũng có cuộc gọi đầu tiên :))'),
 ('v08', 'Khách hỏi giảm giá', 'Anh Khách Hỏi Giá', '💎', [
   ('L', 'Căn này bớt được ko em'),
   ('R', 'Dạ để em xin thêm chính sách cho anh ạ'),
   ('L', 'Bớt 50% được ko'),
   ('I', 'Anh ơi 50% là hỗ trợ marketing của em, ko phải giá nhà 🥲')], 'Khách nghe nhầm chính sách :))'),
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
.row .m{max-width:none}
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
    o.append(f'<div class="ph"><div class="hd"><span class="bk">‹</span><div class="av">{ava}</div><div class="nm"><b>{e(name)}</b><span>Vừa truy cập</span></div><img src="../logo/logo-A-t.png"></div><div class="bd" id="bd"><div class="wm"><img src="../../img/fb-page-anh-dai-dien.jpg"></div></div><div class="inp">😊<div class="tx" id="tx"></div><span class="sd">➤</span></div></div>')
    o.append('<div class="ft"><img src="../../img/fb-page-anh-dai-dien.jpg">Tuyển Sale BĐS Đà Nẵng</div>')
    o.append(f'<div class="end" id="end"><div class="p">{e(punch)}</div><img src="../logo/logo-B-t.png"><div class="s">Link ứng tuyển ở bình luận 👇</div></div>')
    o.append('<script>const AVA=' + json.dumps(ava) + ';const bd=document.getElementById("bd");')
    o.append('''function add(k,t){let d;if(k=="R"){d=document.createElement("div");d.className="m R";d.textContent=t;bd.appendChild(d)}
else{d=document.createElement("div");d.className="row";d.innerHTML='<div class="a"></div><div class="m L"></div>';d.querySelector(".a").textContent=AVA;d.querySelector(".m").textContent=t;bd.appendChild(d)}return d}
function typing(on){const x=document.getElementById("ty");if(x)x.remove();if(on){const d=add("L","");d.id="ty";d.querySelector(".m").className="m L ty";d.querySelector(".m").textContent="•••"}}
function draft(t){document.getElementById("tx").innerHTML="";document.getElementById("tx").textContent=t;if(t!==null)document.getElementById("tx").insertAdjacentHTML("beforeend","<i></i>")}
function ending(){document.getElementById("end").style.display="flex"}
</script></body></html>''')
    return ''.join(o)


def tone(freq, dur, vol):
    n = int(FPS_AUDIO * dur)
    return [vol * math.sin(2 * math.pi * freq * i / FPS_AUDIO) * math.exp(-i / (FPS_AUDIO * dur / 5)) for i in range(n)]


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
        else:  # gõ dở, không gửi
            for j in range(1, 5):
                steps.append((f'draft({json.dumps(t[:len(t)*j//4])})', 0.45 if j < 4 else 2.4, None))
    steps.append(('', 0.8, None))
    steps.append(('ending()', 3.2, 'in'))
    js = ("const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();"
          "const p=await b.newPage({viewport:{width:1080,height:1920}});"
          f"await p.goto('file://{htmlp}',{{waitUntil:'networkidle'}});await p.waitForTimeout(400);"
          f"const S={json.dumps([s[0] for s in steps])};"
          "for(let i=0;i<S.length;i++){if(S[i])await p.evaluate(S[i]);await p.waitForTimeout(220);"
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
            snd = tone(1320, 0.16, 0.35) if s[2] == 'out' else [a + b for a, b in zip(tone(880, 0.2, 0.3), tone(1760, 0.2, 0.12))]
            st = int(t * FPS_AUDIO)
            for i, a in enumerate(snd):
                if st + i < len(audio):
                    audio[st + i] += a
        t += s[1]
    wav = os.path.join(work, 'a.wav')
    with wave.open(wav, 'w') as w:
        w.setnchannels(1); w.setsampwidth(2); w.setframerate(FPS_AUDIO)
        w.writeframes(b''.join(struct.pack('<h', int(max(-1, min(1, a)) * 32000)) for a in audio))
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
