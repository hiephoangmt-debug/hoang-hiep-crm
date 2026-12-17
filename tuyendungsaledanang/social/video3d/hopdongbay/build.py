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
ov('brand.png',0,END);ov('hook.png',0,3.4)
for k,a,b in ST:ov(f'st-{k}.png',a,b)
ov('end.png',END,LEN)
fc.append(f'[{cur}]format=yuv420p[vo]')
inp+=['-i','sfx.wav'];fc.append(f'[ca]aresample=48000,apad[na];[{n}:a]volume=0.8[fx];[na][fx]amix=inputs=2:duration=first:normalize=0,loudnorm=I=-15:TP=-3,alimiter=limit=0.6:level=false,afade=t=out:st={LEN-1.5}:d=1.5[ao]')
subprocess.run(['ffmpeg','-v','error','-y',*inp,'-filter_complex',';'.join(fc),'-map','[vo]','-map','[ao]','-c:v','libx264','-preset','medium','-crf','20','-c:a','aac','-b:a','160k','-t',str(LEN),'-movflags','+faststart','gacon-hop-dong-bay.mp4'],check=True);print('ok')
