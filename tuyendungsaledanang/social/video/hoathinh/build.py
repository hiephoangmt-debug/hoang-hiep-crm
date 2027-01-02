"""Ghép khung hình + giọng + hiệu ứng + nhạc + màn kết. Dùng: python3 build.py tap15"""
import json,subprocess,sys
N=sys.argv[1];TL=json.load(open(f'{N}/timeline.json',encoding='utf-8'));END,LEN=TL['end'],TL['len']
F=f'/tmp/claude-0/s/434608189735/scratchpad/ht-{N}';MUS='../series-moi/nhac-nen.mp3';ENDP=f'../series-moi/{N}/end.png'
OUT=f'{N}/{N}-hoathinh.mp4'
subprocess.run(['ffmpeg','-v','error','-y','-framerate',str(TL['fps']),'-i',f'{F}/%05d.jpg','-loop','1','-i',ENDP,'-i',f'{N}/voice_all.wav','-i',f'{N}/sfx.wav','-ss',str((20+TL["tap"]*5)%60),'-i',MUS,
 '-filter_complex',f"[1:v]format=rgba,fade=t=in:st={END+.6:.2f}:d=0.4:alpha=1[e];[0:v][e]overlay=0:0:enable='gte(t,{END+.6:.2f})':shortest=1,format=yuv420p[vo];"
 f"[2:a]aresample=48000,apad[va];[3:a]volume=0.8[fx];[4:a]atrim=0:{LEN:.2f},volume=0.08,afade=t=out:st={LEN-1.5:.2f}:d=1.5[m];[va][fx][m]amix=inputs=3:duration=first:normalize=0,loudnorm=I=-15:TP=-2:LRA=11,alimiter=limit=0.8:level=false[ao]",
 '-map','[vo]','-map','[ao]','-t',f'{LEN:.2f}','-r',str(TL['fps']),'-c:v','libx264','-preset','medium','-crf','20','-c:a','aac','-b:a','160k','-movflags','+faststart',OUT],check=True)
print('ok',OUT)
