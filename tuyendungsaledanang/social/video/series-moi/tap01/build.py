"""Ghép video không giọng: hook 2.4s -> từng tin (thời gian đọc) -> màn kết. Tiếng pop + nhạc nền."""
import json,subprocess,numpy as np,wave
SR=48000;K=json.load(open('kichban.json',encoding='utf-8'))
def tone(f0,f1,d,r):n=int(d*SR);t=np.arange(n)/SR;return np.sin(2*np.pi*np.cumsum(np.linspace(f0,f1,n))/SR)*np.minimum(1,t/.004)*np.exp(-t/r)
boing=lambda:tone(180,520,.45,.2)*np.sin(2*np.pi*14*np.arange(int(.45*SR))/SR)
whoosh=lambda:np.random.randn(int(.5*SR))*np.hanning(int(.5*SR))*.25
seq=[['hook.png',2.4]];chunks=[(0.05,whoosh()),(0.1,tone(500,1500,.35,.15)*.3)];t=2.4
for i,(who,txt) in enumerate(K['msgs']):
    if who=='STK': d=1.6;chunks.append((t+.05,boing()*.5))
    else: d=1.0+len(txt)*0.045;chunks.append((t,tone(880,1320,.12,.05)*.25))
    if i in K['lat']: d+=1.2;chunks.append((t+.2,tone(1200,300,.6,.3)*.35))
    seq.append([f'st/{i:02d}.png',d]);t+=d
END=t;LEN=END+3.5;seq.append(['end.png',3.5]);chunks.append((END,whoosh()))
out=np.zeros(int((LEN+1)*SR))
for s,a in chunks:k=int(s*SR);out[k:k+len(a)]+=a[:len(out)-k]
w=wave.open('sfx.wav','wb');w.setnchannels(1);w.setsampwidth(2);w.setframerate(SR);w.writeframes((np.clip(out,-.95,.95)*32767).astype(np.int16).tobytes());w.close()
with open('list.txt','w') as f:
    for p,d in seq:f.write(f"file '{p}'\nduration {d:.3f}\n")
    f.write(f"file '{seq[-1][0]}'\n")
MUS='/tmp/claude-0/s/434608189735/scratchpad/music.wav'
subprocess.run(['ffmpeg','-v','error','-y','-f','concat','-i','list.txt','-i','sfx.wav','-ss','30','-i',MUS,
 '-filter_complex',f"[0:v]fps=30,format=yuv420p[vo];[2:a]volume=0.22,atrim=0:{LEN:.2f}[m];[1:a][m]amix=inputs=2:duration=first:normalize=0,alimiter=limit=0.8:level=false,afade=t=out:st={LEN-1.2:.2f}:d=1.2[ao]",
 '-map','[vo]','-map','[ao]','-t',f'{LEN:.2f}','-c:v','libx264','-preset','medium','-crf','20','-c:a','aac','-b:a','160k','-movflags','+faststart','tap01-de-anh-hoi-vo-da.mp4'],check=True)
print('ok',round(LEN,1))
