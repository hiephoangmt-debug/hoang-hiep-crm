"""Ghép 4 đoạn Gemini + chữ dập + tiếng dập + màn kết. Dùng: python3 build.py"""
import subprocess,numpy as np,wave
SR=48000;LEN=41.5;END=37.5
ST=[('bay',3.6,5.2),('ui',5.8,7.2),('bonk',12.3,13.9),('tom',17.6,19.2),('uot',24.0,25.8),('khach',33.4,35.0),('chot',35.0,37.3)]
# tiếng "bụp" khi chữ dập hiện ra + ka-ching lúc chốt
out=np.zeros(int(LEN*SR))
def tone(f0,f1,d,r):n=int(d*SR);f=np.linspace(f0,f1,n);t=np.arange(n)/SR;return np.sin(2*np.pi*np.cumsum(f)/SR)*np.minimum(1,t/.004)*np.exp(-t/r)
for k,a,b in ST:
    x=tone(150,55,.25,.09);s=int(a*SR);out[s:s+len(x)]+=x*.7
for f,g in((3000,.35),(4200,.25)):x=tone(f,f,.6,.2);s=int(35.0*SR);out[s:s+len(x)]+=x*g
w=wave.open('sfx.wav','wb');w.setnchannels(1);w.setsampwidth(2);w.setframerate(SR);w.writeframes((np.clip(out,-.95,.95)*32767).astype(np.int16).tobytes());w.close()
inp=[];fc=[]
for i in range(4):inp+=['-i',f'd{i+1}.mp4']
fc.append(''.join(f'[{i}:v][{i}:a]' for i in range(4))+'concat=n=4:v=1:a=1[cv][ca]')
fc.append(f'[cv]scale=1080:1920:flags=lanczos,fps=30,tpad=stop_mode=clone:stop_duration={LEN-40+.1}[v0]')
n=4;cur='v0'
def ov(png,a,b):
    global n,cur;inp.extend(['-i',png]);fc.append(f"[{cur}][{n}:v]overlay=0:0:enable='between(t,{a},{b})'[v{n}]");cur=f'v{n}';n+=1
ov('brand.png',0,END)
for k,a,b in ST:ov(f'st-{k}.png',a,b)
KE=[0.3,4.0,6.9,11.0,15.4,20.2,23.3,27.9,30.8,33.8]
dur=lambda f:float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','csv=p=0',f]))
for i,a in enumerate(KE):ov(f'sub/{i:02d}.png',a,a+dur(f'voice/{i:02d}.wav')+0.3)
ov('end.png',END,LEN)
fc.append(f'[{cur}]format=yuv420p[vo]')
vn=[];vi=n
for i,a in enumerate(KE):
    inp.extend(['-i',f'voice/{i:02d}.wav']);ms=int(a*1000);fc.append(f'[{vi}:a]aresample=48000,adelay={ms}|{ms},apad[k{i}]');vn.append(f'[k{i}]');vi+=1
fc.append(''.join(vn)+f'amix=inputs={len(KE)}:duration=longest:normalize=0,volume=1.6,asplit=2[voi][sc]');n=vi
inp+=['-i','sfx.wav'];fc.append(f'[ca]aresample=48000,apad,volume=0.7[na0];[na0][sc]sidechaincompress=threshold=0.03:ratio=6:release=300[na];[{n}:a]volume=0.7[fx];[na][fx][voi]amix=inputs=3:duration=first:normalize=0,loudnorm=I=-15:TP=-3,alimiter=limit=0.6:level=false,afade=t=out:st={LEN-1.5}:d=1.5[ao]')
subprocess.run(['ffmpeg','-v','error','-y',*inp,'-filter_complex',';'.join(fc),'-map','[vo]','-map','[ao]','-c:v','libx264','-preset','medium','-crf','20','-c:a','aac','-b:a','160k','-t',str(LEN),'-movflags','+faststart','gacon-hop-dong-bay.mp4'],check=True);print('ok')
