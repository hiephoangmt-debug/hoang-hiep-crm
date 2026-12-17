"""Tự tổng hợp hiệu ứng âm thanh hài theo timeline (không cần tải gì). Ra sfx.wav"""
import json,numpy as np,wave
SR=48000;TL=json.load(open('timeline.json',encoding='utf-8'));IT=TL['items'];LEN=TL['len'];END=TL['end']
out=np.zeros(int(LEN*SR)+SR)
def env(n,a=.005,r=.1):t=np.arange(n)/SR;return np.minimum(1,t/a)*np.exp(-t/r)
def tone(f0,f1,d,r=.1,wave_='sin'):
    n=int(d*SR);f=np.linspace(f0,f1,n);ph=2*np.pi*np.cumsum(f)/SR
    w=np.sin(ph) if wave_=='sin' else (2*((ph/(2*np.pi))%1)-1)
    return w*env(n,.004,r)
def noise(d,r=.1):n=int(d*SR);return np.random.default_rng(1).standard_normal(n)*env(n,.002,r)
def bp(x,lo,hi):
    X=np.fft.rfft(x);f=np.fft.rfftfreq(len(x),1/SR);X[(f<lo)|(f>hi)]=0;return np.fft.irfft(X,len(x))
def mix(*xs):
    n=max(len(x) for x in xs);o=np.zeros(n)
    for x in xs:o[:len(x)]+=x
    return o
def add(t,x,g=1):s=int(t*SR);out[s:s+len(x)]+=x[:len(out)-s]*g
stamp=lambda:mix(tone(140,55,.25,.09),bp(noise(.08,.02),800,5000)*.5)
bloop=lambda:tone(380,950,.14,.06)
whoosh=lambda:bp(noise(.35,.12),300,3000)*np.sin(np.linspace(0,np.pi,int(.35*SR)))*1.2
ting=lambda:mix(tone(2400,2400,.7,.25)*.5,tone(3600,3600,.5,.15)*.25)
boing=lambda:tone(180,520,.45,.2)*np.sin(2*np.pi*14*np.arange(int(.45*SR))/SR)*.9
def crickets(d):
    n=int(d*SR);t=np.arange(n)/SR;c=np.sin(2*np.pi*4300*t)*(np.sin(2*np.pi*28*t)>0)*((t%0.55)<.22)
    return c*.12*np.minimum(1,np.minimum(t,d-t)/.1)
def dun(): return np.concatenate([tone(110,110,.32,.2,'saw')*.5,tone(104,104,.32,.2,'saw')*.5,tone(92,90,1.0,.6,'saw')*.6])
def kaching(): x=mix(tone(3000,3000,.6,.2)*.4,tone(4200,4200,.4,.12)*.3);y=bp(noise(.12,.04),2000,8000)*.4;x[:len(y)]+=y;return x
def tada():
    x=np.zeros(int(1.4*SR))
    for k,f in enumerate([523,659,784,1047]): y=tone(f,f,1.2,.5,'saw')*.12;s=int(k*.05*SR);x[s:s+len(y)]+=y[:len(x)-s]
    return x
S={3:'stamp',8:'stamp',10:'stamp',12:'stamp',14:'stamp',16:'stamp',21:'stamp'}
EMO=[1,3,5,9,10,11,13,17,18,19,20,22,23]
for i,k in S.items(): add(IT[i]['start']+.1,stamp(),.8)
for i in EMO: add(IT[i]['start']+.1,bloop(),.35)
for i in [2,9,16,18,20,21,22]: add(IT[i]['start']-.05,whoosh(),.5)
for i in [2,18,22]: add(IT[i]['start']+.3,ting(),.6)
add(IT[2]['end']+.05,crickets(IT[3]['start']-IT[2]['end']+.6),1)      # im lặng ngượng sau câu vô tri
add(IT[16]['end']+.05,crickets(1.1),1)
add(IT[9]['start']+.05,boing(),.6)                                      # "mà anh sợ nước"
add(IT[20]['start']-.1,dun(),.9)                                        # sốc: khách cọc
add(IT[21]['end']-.4,kaching(),.8)
add(END+.1,tada(),1);add(END+.1,bp(noise(.3,.08),500,6000),.4)
out=np.clip(out,-.95,.95)
w=wave.open('sfx.wav','wb');w.setnchannels(1);w.setsampwidth(2);w.setframerate(SR);w.writeframes((out*32767).astype(np.int16).tobytes());w.close();print('sfx ok')
