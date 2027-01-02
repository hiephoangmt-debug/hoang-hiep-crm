"""Lịch thoại cho bản hoạt hình. Dùng: python3 tl.py ../series-moi/tap15  -> tap15/timeline.json, voice_all.wav, sfx.wav"""
import json,subprocess,numpy as np,wave,os,sys,re
SRC=sys.argv[1].rstrip('/');N=os.path.basename(SRC);os.makedirs(N,exist_ok=True)
K=json.load(open(f'{SRC}/kichban.json',encoding='utf-8'));SR=24000;FPS=30
def load(f):
    raw=subprocess.run(['ffmpeg','-v','error','-i',f,'-af','adeclip,highpass=f=70,atempo=1.08','-ac','1','-ar',str(SR),'-f','s16le','-'],capture_output=True).stdout
    a=np.frombuffer(raw,np.int16).astype(np.float32)/32768;return a*(.6/(np.abs(a).max() or 1))
def envl(a):
    n=int(len(a)/SR*FPS)+1;e=[float(np.sqrt(np.mean(a[int(k/FPS*SR):int((k+1)/FPS*SR)]**2)+1e-9)) for k in range(n)]
    m=max(e) or 1;return [round(min(1,x/m*1.4),2) for x in e]
clean=lambda s:re.sub(r'\s+',' ',re.sub(r'<[^>]+>',' ',s)).strip()
items=[];chunks=[];t=0.3
V=lambda k:f'{SRC}/voice/{k:02d}.wav' if os.path.exists(f'{SRC}/voice/{k:02d}.wav') else None
a=load(V(0)) if V(0) else np.zeros(int(2*SR))
items.append(dict(k='hook',who='N',txt=clean(K['hook']),hook=K['hook'],start=t,end=t+len(a)/SR,env=envl(a)));chunks.append((t,a));t+=len(a)/SR+.5
for i,(who,txt) in enumerate(K['msgs']):
    if who=='STK':
        w,emo,lab=txt.split('|');items.append(dict(k='stk',who=w,emo=emo,txt=lab,start=t,end=t+1.5,env=[]));t+=1.7;continue
    a=load(V(i+1)) if V(i+1) else np.zeros(int((1+len(txt)*.045)*SR))
    it=dict(k='line',who=who,txt=txt,start=t,end=t+len(a)/SR,env=envl(a),lat=i in K['lat'],i=i)
    if it['lat']: it['start']+=.5;it['end']+=.5
    items.append(it);chunks.append((it['start'],a));t=it['end']+(1.2 if it['lat'] else .35)
END=t+.3;LEN=END+3.5
out=np.zeros(int((LEN+1)*SR))
for s,a in chunks:k=int(s*SR);out[k:k+len(a)]+=a[:len(out)-k]
def wr(f,x,sr):
    w=wave.open(f,'wb');w.setnchannels(1);w.setsampwidth(2);w.setframerate(sr);w.writeframes((np.clip(x,-.95,.95)*32767).astype(np.int16).tobytes());w.close()
wr(f'{N}/voice_all.wav',out,SR)
# hiệu ứng âm thanh tự tổng hợp
S2=48000;fx=np.zeros(int((LEN+1)*S2))
def tone(f0,f1,d,r,saw=False):
    n=int(d*S2);tt=np.arange(n)/S2;ph=2*np.pi*np.cumsum(np.linspace(f0,f1,n))/S2
    w=(2*((ph/(2*np.pi))%1)-1) if saw else np.sin(ph);return w*np.minimum(1,tt/.004)*np.exp(-tt/r)
def noise(d,r):n=int(d*S2);tt=np.arange(n)/S2;return np.random.default_rng(2).standard_normal(n)*np.exp(-tt/r)
def add(s,x,g=1):k=int(s*S2);fx[k:k+len(x)]+=x[:len(fx)-k]*g
whoosh=lambda:np.random.default_rng(1).standard_normal(int(.35*S2))*np.hanning(int(.35*S2))*.3
prev=None
for it in items:
    if it['who']!=prev: add(it['start']-.18,whoosh(),.7)
    prev=it['who']
    if it['k']=='stk': add(it['start']+.05,tone(140,55,.25,.09),.9);add(it['start']+.05,tone(380,950,.14,.06),.4)
    if it.get('lat'):
        add(it['start']-.45,np.concatenate([tone(110,110,.15,.1,True),tone(92,90,.6,.4,True)])*.5,1)
        add(it['end']+.1,tone(180,520,.45,.2)*np.sin(2*np.pi*14*np.arange(int(.45*S2))/S2),.5)
for f,d in [(523,0),(659,.06),(784,.12),(1047,.18)]: add(END+d,tone(f,f,1.0,.4,True)*.12)
wr(f'{N}/sfx.wav',fx,S2)
json.dump(dict(tap=K['tap'],ten=K['ten'],items=items,end=round(END,2),len=round(LEN,2),fps=FPS),open(f'{N}/timeline.json','w',encoding='utf-8'),ensure_ascii=False)
print(N,'end',round(END,1),'len',round(LEN,1),[(x['k'],x['who'],round(x['start'],1)) for x in items])
