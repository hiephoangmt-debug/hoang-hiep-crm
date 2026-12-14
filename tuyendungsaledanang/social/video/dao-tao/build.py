"""Dựng Reel 9:16 'Đào tạo từ ban lãnh đạo' từ 2 video quay buổi đào tạo.
Chạy: python3 build.py <video1.mov> <video2.mov>  -> out/dao-tao.mp4"""
import sys, os, subprocess, json, html
V1, V2 = sys.argv[1], sys.argv[2]
OUT = 'out'; os.makedirs(OUT, exist_ok=True); T = os.path.join(OUT, 'tmp'); os.makedirs(T, exist_ok=True)
# (file, start, dur)
SEG = [(V1, 0, 9), (V2, 2, 8), (V1, 14, 7), (V2, 22, 7), (V1, 33, 8.5)]
HOOK = 'Sale BĐS ở đây được đào tạo thế này 👇'
# (from, to, caption)
CAP = [(0, 4.5, 'Không ai phải tự mò mẫm một mình'),
       (4.5, 10, 'Ban lãnh đạo trực tiếp <b>đứng lớp</b> chia sẻ, đào tạo'),
       (10, 17, 'Cả trăm anh em <b>cùng học</b>, cùng ra quân'),
       (17, 24, 'Chưa biết gì về BĐS? <b>Đào tạo từ con số 0</b>'),
       (24, 39.5, 'Có <b>người kèm</b> từ cuộc gọi đầu tới giao dịch đầu')]
END = 3.5
CSS = '''*{margin:0;box-sizing:border-box}body{width:1080px;height:1920px;font-family:"Be Vietnam Pro","Noto Sans",sans-serif;background:transparent}
.top{position:absolute;top:150px;left:60px;right:60px;text-align:center}
.top .br{display:inline-block;background:#f47c20;color:#fff;font-weight:800;font-size:30px;letter-spacing:2px;padding:10px 22px;border-radius:40px}
.top h1{margin-top:28px;color:#fff;font-size:68px;line-height:1.18;font-weight:800;text-shadow:0 4px 18px rgba(0,0,0,.55);text-wrap:balance}
.cap{position:absolute;left:90px;right:90px;top:1430px;text-align:center;text-wrap:balance}
.cap p{display:inline;background:#fff;color:#1B2D6B;font-size:54px;line-height:1.55;font-weight:700;padding:8px 18px;border-radius:14px;box-decoration-break:clone;-webkit-box-decoration-break:clone;box-shadow:0 10px 30px rgba(0,0,0,.25)}
.cap b{color:#f47c20}
.wm{position:absolute;right:50px;bottom:120px;width:230px;opacity:.95}
.end{width:1080px;height:1920px;background:linear-gradient(180deg,#1B2D6B,#15245A);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;color:#fff;padding:80px}
.end h2{font-size:76px;line-height:1.2;font-weight:800}.end h2 b{color:#f47c20}
.end img{width:560px;margin:60px 0}
.end .u{font-size:46px;font-weight:800;background:#f47c20;padding:20px 34px;border-radius:20px}
.end .s{margin-top:28px;font-size:36px;color:#DCE4F3}'''
LOGO = os.path.abspath('../../logo/logo-B-t.png')
def page(body): return f'<html><head><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@700;800&display=swap" rel="stylesheet"><style>{CSS}</style></head><body>{body}</body></html>'
pages = []
for i, (_, _, c) in enumerate(CAP):
    pages.append((f'cap{i}', page(f'<div class="top"><span class="br">TUYỂN SALE BĐS ĐÀ NẴNG</span><h1>{html.escape(HOOK)}</h1></div><div class="cap"><p>{c}</p></div><img class="wm" src="file://{LOGO}">'), True))
pages.append(('end', page(f'<div class="end"><h2>Muốn được đào tạo<br>như vậy? <b>Vào đội đi</b> 🙂</h2><img src="file://{LOGO}"><div class="u">tuyendungsaledanang.com</div><div class="s">Không cần kinh nghiệm · Có người kèm · HĐLĐ, BHXH</div></div>'), False))
for n, h, _ in pages: open(f'{T}/{n}.html', 'w', encoding='utf-8').write(h)
js = '''const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1920}});
for(const [n,t] of %s){await p.goto('file://'+process.cwd()+'/%s/'+n+'.html');await p.waitForTimeout(800);await p.screenshot({path:'%s/'+n+'.png',omitBackground:t});}await b.close()})();''' % (json.dumps([[n, t] for n, _, t in pages]), T, T)
open(f'{T}/r.js', 'w').write(js); subprocess.run(['node', f'{T}/r.js'], check=True)
# nền dọc: video ngang ở giữa, nền mờ phía sau
parts = []
for k, (f, ss, d) in enumerate(SEG):
    o = f'{T}/s{k}.mp4'; parts.append(o)
    subprocess.run(['ffmpeg', '-v', 'error', '-y', '-ss', str(ss), '-t', str(d), '-i', f, '-filter_complex',
        '[0:v]split[a][b];[a]scale=1080:1920:force_original_aspect_ratio=increase,crop=1080:1920,boxblur=30:3,eq=brightness=-0.12[bg];'
        '[b]scale=1080:-2[fg];[bg][fg]overlay=0:(H-h)/2-40,fps=30,format=yuv420p[v]',
        '-map', '[v]', '-map', '0:a', '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '20', '-c:a', 'aac', '-ar', '44100', '-ac', '2', o], check=True)
with open(f'{T}/l.txt', 'w') as fh: fh.writelines(f"file '{os.path.abspath(p)}'\n" for p in parts)
subprocess.run(['ffmpeg', '-v', 'error', '-y', '-f', 'concat', '-safe', '0', '-i', f'{T}/l.txt', '-c', 'copy', f'{T}/base.mp4'], check=True)
total = sum(d for _, _, d in SEG)
inp = ['-i', f'{T}/base.mp4']; fc = '[0:v]null[v0]'; last = 'v0'
for i, (a, b, _) in enumerate(CAP):
    inp += ['-i', f'{T}/cap{i}.png']
    fc += f';[{last}][{i+1}:v]overlay=0:0:enable=\'between(t,{a},{min(b,total)})\'[v{i+1}]'; last = f'v{i+1}'
n_end = len(CAP) + 1
inp += ['-loop', '1', '-t', str(END), '-i', f'{T}/end.png', '-f', 'lavfi', '-t', str(END), '-i', 'anullsrc=r=44100:cl=stereo']
fc += (f';[{n_end}:v]fps=30,format=yuv420p,fade=in:0:9[ev];[{last}]fade=out:st={total-0.4}:d=0.4[mv];'
       f'[0:a]afade=out:st={total-0.6}:d=0.6[ma];[mv][ma][ev][{n_end+1}:a]concat=n=2:v=1:a=1[vo][ao]')
subprocess.run(['ffmpeg', '-v', 'error', '-y', *inp, '-filter_complex', fc, '-map', '[vo]', '-map', '[ao]',
    '-c:v', 'libx264', '-preset', 'medium', '-crf', '21', '-c:a', 'aac', '-b:a', '128k', '-movflags', '+faststart', f'{OUT}/dao-tao.mp4'], check=True)
print('ok', f'{OUT}/dao-tao.mp4', total + END)
