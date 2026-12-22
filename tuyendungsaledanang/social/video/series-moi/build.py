"""Dựng 1 tập (chạy trong thư mục tapNN): hook + từng tin + màn kết, có giọng Gemini nếu có voice/NN.wav.
thoai.json: dòng 0 = câu hook (người dẫn), dòng i+1 = tin thứ i trong kichban.json."""
import json,subprocess,numpy as np,wave,os,sys
SR=48000;K=json.load(open('kichban.json',encoding='utf-8'))
def load(f,peak=.6):
    raw=subprocess.run(['ffmpeg','-v','error','-i',f,'-af','adeclip,highpass=f=70,atempo=1.08','-ac','1','-ar',str(SR),'-f','s16le','-'],capture_output=True).stdout
    a=np.frombuffer(raw,np.int16).astype(np.float32)/32768;return a*(peak/(np.abs(a).max() or 1))
def tone(f0,f1,d,r):n=int(d*SR);t=np.arange(n)/SR;return np.sin(2*np.pi*np.cumsum(np.linspace(f0,f1,n))/SR)*np.minimum(1,t/.004)*np.exp(-t/r)
boing=lambda:tone(180,520,.45,.2)*np.sin(2*np.pi*14*np.arange(int(.45*SR))/SR)
whoosh=lambda:np.random.default_rng(1).standard_normal(int(.5*SR))*np.hanning(int(.5*SR))*.25
V=lambda k:f'voice/{k:02d}.wav' if os.path.exists(f'voice/{k:02d}.wav') else None
chunks=[(0.05,whoosh())];hd=2.4
if V(0): a=load(V(0));chunks.append((0.4,a));hd=max(hd,0.4+len(a)/SR+0.4)
seq=[['hook.png',hd]];t=hd
for i,(who,txt) in enumerate(K['msgs']):
    if who=='STK': d=1.6;chunks.append((t+.05,boing()*.5))
    else:
        d=1.0+len(txt)*0.045;chunks.append((t,tone(880,1320,.12,.05)*.22))
        if V(i+1): a=load(V(i+1));chunks.append((t+.15,a));d=max(d,.15+len(a)/SR+.35)
    if i in K['lat']: d+=1.0;chunks.append((t+d-.9,tone(1200,300,.6,.3)*.3))
    seq.append([f'st/{i:02d}.png',d]);t+=d
END=t;LEN=END+3.5;seq.append(['end.png',3.5]);chunks.append((END,whoosh()))
out=np.zeros(int((LEN+1)*SR))
for s,a in chunks:k=int(s*SR);out[k:k+len(a)]+=a[:len(out)-k]
w=wave.open('sfx.wav','wb');w.setnchannels(1);w.setsampwidth(2);w.setframerate(SR);w.writeframes((np.clip(out,-.95,.95)*32767).astype(np.int16).tobytes());w.close()
with open('list.txt','w') as f:
    for p,d in seq:f.write(f"file '{p}'\nduration {d:.3f}\n")
    f.write(f"file '{seq[-1][0]}'\n")
OUT=f"tap{K['tap']:02d}.mp4";MUS='/home/user/hoang-hiep-crm/tuyendungsaledanang/social/video/series-moi/nhac-nen.mp3'
subprocess.run(['ffmpeg','-v','error','-y','-f','concat','-i','list.txt','-i','sfx.wav','-ss',str(10+K['tap']*7),'-i',MUS,
 '-filter_complex',f"[0:v]fps=30,format=yuv420p[vo];[2:a]volume=0.10,atrim=0:{LEN:.2f}[m];[1:a][m]amix=inputs=2:duration=first:normalize=0,alimiter=limit=0.8:level=false,afade=t=out:st={LEN-1.2:.2f}:d=1.2[ao]",
 '-map','[vo]','-map','[ao]','-t',f'{LEN:.2f}','-c:v','libx264','-preset','medium','-crf','20','-c:a','aac','-b:a','160k','-movflags','+faststart',OUT],check=True)
os.remove('sfx.wav');os.remove('list.txt');print('ok',OUT,round(LEN,1))
