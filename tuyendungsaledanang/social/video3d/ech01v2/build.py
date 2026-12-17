"""Ghép tập 1 theo khung series. Dùng: python3 build.py <video-goc-720x1280> [music.wav]"""
import json,subprocess,sys
G=sys.argv[1]; M=sys.argv[2] if len(sys.argv)>2 else '/tmp/claude-0/s/434608189735/scratchpad/music.wav'
L=json.load(open('thoai.json',encoding='utf-8')); cfg=json.load(open('cfg.json',encoding='utf-8'))
dur=lambda f:float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','csv=p=0',f]))
# xếp lời nối tiếp, không chồng nhau
T=[];prev=0
for i,(t,who,txt) in enumerate(L):
    s=max(t,prev+0.12) if who!='N' else None
    if who=='N': s=max(41.0,prev+0.8)
    d=dur(f'voice/{i:02d}.mp3');T.append((s,s+d,who));prev=s+d
END=T[-1][0]-0.4; LEN=T[-1][1]+0.8
print('end card at',round(END,1),'len',round(LEN,1))
# cắt vuông theo cảnh
CROP=[(0,10,150),(10,14,300),(14,20,120),(20,30,520),(30,40,300)]
fc=[];inp=['-i',G]
for k,(a,b,y) in enumerate(CROP):
    fc.append(f'[0:v]trim={a}:{b},setpts=PTS-STARTPTS,crop=720:720:0:{y},scale={cfg["winH"]}:{cfg["winH"]}[p{k}]')
fc.append(''.join(f'[p{k}]' for k in range(len(CROP)))+f'concat=n={len(CROP)}:v=1:a=0,tpad=stop_mode=clone:stop_duration={LEN-40+0.1}[vid]')
inp+=['-loop','1','-i','bg.png'];bi=1
fc.append(f'[{bi}:v][vid]overlay=0:{cfg["winY"]}:shortest=1[v0]')
n=2;cur='v0'
for i,(s,e,who) in enumerate(T):
    if who=='N':continue
    inp+=['-i',f'sub/{i:02d}.png'];nx=T[i+1][0] if i+1<len(T) else e
    fc.append(f'[{cur}][{n}:v]overlay=0:0:enable=\'between(t,{s:.2f},{max(e+0.25,min(nx,e+0.6)):.2f})\'[v{n}]');cur=f'v{n}';n+=1
inp+=['-i','tag-nam.png'];fc.append(f'[{cur}][{n}:v]overlay=0:0:enable=\'between(t,20,22.8)\'[v{n}]');cur=f'v{n}';n+=1
inp+=['-i','end.png'];fc.append(f'[{cur}][{n}:v]overlay=0:0:enable=\'gte(t,{END:.2f})\',format=yuv420p[vo]');n+=1
fc.append(f'[0:a]volume=0.3,apad[a0]');mix='[a0]'
for i,(s,e,who) in enumerate(T):
    inp+=['-i',f'voice/{i:02d}.mp3'];ms=int(s*1000);fc.append(f'[{n}:a]adelay={ms}|{ms},volume=1.8[s{i}]');mix+=f'[s{i}]';n+=1
inp+=['-ss','30','-i',M];ms=int(END*1000)
fc.append(f'[{n}:a]atrim=0:{LEN-END+1:.2f},adelay={ms}|{ms},volume=0.28,afade=t=in:st={END:.2f}:d=0.4,afade=t=out:st={LEN-1.5:.2f}:d=1.5[m]')
fc.append(f'{mix}[m]amix=inputs={len(T)+2}:duration=longest:normalize=0,alimiter=limit=0.89[ao]')
subprocess.run(['ffmpeg','-v','error','-y',*inp,'-filter_complex',';'.join(fc),'-map','[vo]','-map','[ao]','-r','24','-c:v','libx264','-preset','medium','-crf','21','-c:a','aac','-b:a','160k','-t',f'{LEN:.2f}','-movflags','+faststart','ech-di-sale-tap1.mp4'],check=True)
