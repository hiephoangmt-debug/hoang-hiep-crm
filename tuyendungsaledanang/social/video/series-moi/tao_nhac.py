"""Tự tổng hợp nhạc nền vui (không bản quyền): pluck + bass + trống nhẹ, 120 BPM, ~200s. Ra nhac-nen.mp3"""
import numpy as np,subprocess,wave
SR=44100;BPM=118;B=60/BPM;N=int(200*SR)
out=np.zeros(N)
def note(f,d,amp,kind):
    n=int(d*SR);t=np.arange(n)/SR
    if kind=='pluck': w=(np.sin(2*np.pi*f*t)+.4*np.sin(4*np.pi*f*t)+.15*np.sin(6*np.pi*f*t))*np.exp(-t*6)
    elif kind=='bass': w=np.sin(2*np.pi*f*t)*np.exp(-t*3)
    elif kind=='bell': w=(np.sin(2*np.pi*f*t)+.3*np.sin(2*np.pi*f*2.76*t))*np.exp(-t*4)
    return w*amp*np.minimum(1,t/.003)
def kick():t=np.arange(int(.25*SR))/SR;return np.sin(2*np.pi*np.cumsum(np.linspace(140,45,len(t)))/SR)*np.exp(-t*14)*.5
def hat():n=int(.05*SR);return np.random.default_rng(0).standard_normal(n)*np.exp(-np.arange(n)/SR*90)*.06
def put(s,w):k=int(s*SR);e=min(N,k+len(w));out[k:e]+=w[:e-k]
hz=lambda m:440*2**((m-69)/12)
chords=[[60,64,67],[55,59,62],[57,60,64],[53,57,60]]   # C G Am F
mel=[72,74,76,79,76,74,72,74, 71,74,79,74,71,67,71,74, 72,76,81,76,72,69,72,76, 69,72,77,72,69,65,69,72]
bar=4*B;t=0;i=0
while t<200-bar:
    c=chords[i%4]
    put(t,note(hz(c[0]-12),bar,.35,'bass'));put(t+2*B,note(hz(c[0]-12),2*B,.25,'bass'))
    for k in range(8):
        put(t+k*B/2,note(hz(c[k%3]),.4,.12,'pluck'))
        put(t+k*B/2,hat())
    for k in range(4):
        if k%2==0: put(t+k*B,kick())
    if (i//4)%2==1:
        for k in range(8): put(t+k*B/2,note(hz(mel[(i%4)*8+k]),.35,.09,'bell'))
    t+=bar;i+=1
out=out/np.abs(out).max()*.8
f=np.linspace(0,1,int(2*SR));out[:len(f)]*=f;out[-len(f):]*=f[::-1]
w=wave.open('/tmp/claude-0/s/434608189735/scratchpad/nhac.wav','wb');w.setnchannels(1);w.setsampwidth(2);w.setframerate(SR);w.writeframes((out*32767).astype(np.int16).tobytes());w.close()
subprocess.run(['ffmpeg','-v','error','-y','-i','/tmp/claude-0/s/434608189735/scratchpad/nhac.wav','-b:a','128k','nhac-nen.mp3'],check=True);print('ok')
