"""Ghép video nhóm chat kiểu mẫu: khung cắt sát, mỗi tin đọc giọng riêng, tiếng cười, câu chen ngang."""
import json,subprocess,numpy as np,wave,os
SR=48000;L=json.load(open('thoai.json',encoding='utf-8'))
def load(f,tempo=1.06,peak=.55):
    raw=subprocess.run(['ffmpeg','-v','error','-i',f,'-af',f'adeclip,highpass=f=70,lowpass=f=10000,atempo={tempo}','-ac','1','-ar',str(SR),'-f','s16le','-'],capture_output=True).stdout
    a=np.frombuffer(raw,np.int16).astype(np.float32)/32768;return a*(peak/(np.abs(a).max() or 1))
def tone(f0,f1,d,r):n=int(d*SR);t=np.arange(n)/SR;return np.sin(2*np.pi*np.cumsum(np.linspace(f0,f1,n))/SR)*np.minimum(1,t/.004)*np.exp(-t/r)
boing=lambda:tone(180,520,.45,.2)*np.sin(2*np.pi*14*np.arange(int(.45*SR))/SR)
t=0.3;seq=[];chunks=[];cur=None
for i,(who,txt,_) in enumerate(L):
    img=f'st/{i:02d}.png' if os.path.exists(f'st/{i:02d}.png') else None
    if img: chunks.append((t,tone(880,1320,.12,.05)*.22))
    if who=='STK': chunks.append((t+.05,boing()*.5));d=1.5
    elif who=='LAUGH': a=load(f'voice/{i:02d}.wav',1.0,.42)[:int(2.6*SR)];a[-int(.5*SR):]*=np.linspace(1,0,int(.5*SR));chunks.append((t,a));d=min(len(a)/SR,2.2)+.1
    elif who=='UA': a=load(f'voice/{i:02d}.wav',1.0,.6);chunks.append((t+.1,a));d=len(a)/SR+.5
    else:
        a=load(f'voice/{i:02d}.wav');chunks.append((t+.15,a));d=.15+len(a)/SR+.3
        if i+1<len(L) and L[i+1][0] in ('LAUGH','UA'): d+=.9          # ngừng sau cú lật cho người xem kịp cười
    if img: seq.append([img,d]);cur=img
    else: seq[-1][1]+=d
    t+=d
END=t+.5;LEN=END+3.8;seq[-1][1]+=LEN-t
out=np.zeros(int((LEN+1)*SR))
for s,a in chunks: k=int(s*SR);out[k:k+len(a)]+=a[:len(out)-k]
w=wave.open('audio.wav','wb');w.setnchannels(1);w.setsampwidth(2);w.setframerate(SR);w.writeframes((np.clip(out,-.95,.95)*32767).astype(np.int16).tobytes());w.close()
with open('list.txt','w') as f:
    for p,d in seq: f.write(f"file '{p}'\nduration {d:.3f}\n")
    f.write(f"file '{seq[-1][0]}'\n")
MUS='/tmp/claude-0/s/434608189735/scratchpad/music.wav'
subprocess.run(['ffmpeg','-v','error','-y','-f','concat','-i','list.txt','-loop','1','-i','end.png','-i','audio.wav','-ss',os.environ.get('MOFF','30'),'-i',MUS,
 '-filter_complex',f"[0:v]fps=30,format=rgba[c];[c][1:v]overlay=0:0:enable='gte(t,{END:.2f})',format=yuv420p[vo];[3:a]volume=0.07,atrim=0:{LEN:.2f}[m];[2:a][m]amix=inputs=2:duration=first:normalize=0,alimiter=limit=0.7:level=false,afade=t=out:st={LEN-1.5:.2f}:d=1.5[ao]",
 '-map','[vo]','-map','[ao]','-t',f'{LEN:.2f}','-c:v','libx264','-preset','medium','-crf','20','-c:a','aac','-b:a','160k','-movflags','+faststart',os.environ.get('OUT','video.mp4')],check=True)
print('ok',round(LEN,1))
