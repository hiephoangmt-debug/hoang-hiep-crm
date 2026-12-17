"""Ghép khung hình 3D + nền + phụ đề + giọng + nhạc. Dùng: python3 build.py [thư-mục-khung-hình]"""
import json,subprocess,sys
F=sys.argv[1] if len(sys.argv)>1 else '/tmp/claude-0/s/434608189735/scratchpad/gcm-frames'
MUS='/tmp/claude-0/s/434608189735/scratchpad/music.wav'
TL=json.load(open('timeline.json',encoding='utf-8'));IT=TL['items'];END=TL['end'];LEN=TL['len']
inp=['-loop','1','-i','bg.png','-framerate','24','-i',f'{F}/%05d.jpg'];fc=['[0:v][1:v]overlay=0:560:shortest=1[v0]'];cur='v0';n=2
for k,it in enumerate(IT):
    nx=IT[k+1]['start'] if k+1<len(IT) else it['end']+0.6
    inp+=['-i',f"sub/{it['i']:02d}.png"];fc.append(f"[{cur}][{n}:v]overlay=0:0:enable='between(t,{it['start']:.2f},{min(nx,it['end']+0.6):.2f})'[v{n}]");cur=f'v{n}';n+=1
inp+=['-i','end.png'];fc.append(f"[{cur}][{n}:v]overlay=0:0:enable='gte(t,{END+1.2:.2f})',format=yuv420p[vo]");n+=1
inp+=['-i','voice_all.wav'];fc.append(f'[{n}:a]aresample=48000,apad[va]');n+=1
inp+=['-i','sfx.wav'];fc.append(f'[{n}:a]volume=0.9[fx]');n+=1
inp+=['-ss','30','-i',MUS];fc.append(f'[{n}:a]atrim=0:{LEN:.2f},volume=0.07,afade=t=out:st={LEN-2:.2f}:d=2[m]')
fc.append('[va][fx][m]amix=inputs=3:duration=first:normalize=0,loudnorm=I=-16:TP=-3:LRA=11,alimiter=limit=0.6:level=false,aresample=48000[ao]')
subprocess.run(['ffmpeg','-v','error','-y',*inp,'-filter_complex',';'.join(fc),'-map','[vo]','-map','[ao]','-r','24','-c:v','libx264','-preset','medium','-crf','21','-c:a','aac','-b:a','160k','-t',f'{LEN:.2f}','-movflags','+faststart','sale-vo-tri-tap1.mp4'],check=True)
print('ok')
