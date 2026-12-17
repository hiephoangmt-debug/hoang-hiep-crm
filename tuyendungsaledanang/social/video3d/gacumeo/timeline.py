"""Xếp lịch thoại + cảnh quay + biên độ giọng (để mấp máy miệng). Ra timeline.json và voice_all.wav"""
import json,subprocess,numpy as np
L=json.load(open('thoai.json',encoding='utf-8'))
SPEED=1.12; FPS=24
# cảnh quay cho từng câu
SHOT=['cu','ga_o','cu','ga_o','cu','ga_o', 'ga_l','meo','ga_l','meo','ga_l','meo','ga_l','meo','ga_l','meo','ga_l', 'ga_o','cu','meo_phone','ga_phone','meo_phone','cu','ga_o']
MOOD={3:'flat',23:'flat',10:'confused',16:'awk',17:'sad',20:'shock',8:'eager',12:'eager',14:'eager',5:'eager'}
t=0.8;items=[];chunks=[]
for i,(who,txt,*_) in enumerate(L):
    raw=subprocess.run(['ffmpeg','-v','error','-i',f'voice/{i:02d}.wav','-af',f'adeclip,highpass=f=70,lowpass=f=9500,atempo={SPEED}','-ac','1','-ar','24000','-f','s16le','-'],capture_output=True).stdout
    a=np.frombuffer(raw,dtype=np.int16).astype(np.float32)/32768
    pk=float(np.max(np.abs(a))) or 1; a=a*(0.6/pk)  # mỗi câu đỉnh -4.4 dB, tránh vỡ tiếng
    d=len(a)/24000
    if i>0:
        t+=0.9 if SHOT[i].split('_')[0]!=SHOT[i-1].split('_')[0] or i in (6,17,19) else 0.3
    n=int(d*FPS)+1;env=[float(np.sqrt(np.mean(a[int(k/FPS*24000):int((k+1)/FPS*24000)]**2)+1e-9)) for k in range(n)]
    mx=max(env) or 1;env=[round(min(1,e/mx*1.3),2) for e in env]
    items.append(dict(i=i,who=who,txt=txt,start=round(t,2),end=round(t+d,2),shot=SHOT[i],mood=MOOD.get(i,''),env=env))
    chunks.append((t,a));t+=d
END=t+0.6;LEN=END+5.5
total=np.zeros(int(LEN*24000)+10,dtype=np.float32)
for st,a in chunks: s=int(st*24000);total[s:s+len(a)]+=a
import wave
w=wave.open('voice_all.wav','wb');w.setnchannels(1);w.setsampwidth(2);w.setframerate(24000);w.writeframes((np.clip(total,-0.98,0.98)*32767).astype(np.int16).tobytes());w.close()
json.dump(dict(items=items,end=round(END,2),len=round(LEN,2),fps=FPS),open('timeline.json','w',encoding='utf-8'),ensure_ascii=False)
print('end',round(END,1),'len',round(LEN,1))
