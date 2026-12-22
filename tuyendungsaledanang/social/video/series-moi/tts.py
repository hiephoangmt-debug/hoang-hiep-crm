"""Tạo giọng thoại bằng Gemini TTS. Dùng: python3 tts.py thoai.json [model]
Key được proxy gắn vào header x-goog-api-key, không nằm trong code."""
import json,sys,base64,subprocess,urllib.request,urllib.error,os,time
L=json.load(open(sys.argv[1],encoding='utf-8'));MODEL=sys.argv[2] if len(sys.argv)>2 else 'gemini-2.5-flash-preview-tts'
ST='standard Northern Vietnamese accent, like an expressive funny TikTok voiceover, exaggerated and playful'
VO={'SEP':('Charon',f'as a dramatic boss, loud and theatrical, {ST}'),
    'TUNG':('Puck',f'as a naive cheerful new young salesman, quick, {ST}'),
    'VY':('Aoede',f'as a sassy young saleswoman, whiny and teasing, {ST}'),
    'HR':('Leda',f'as a sweet but sly HR girl, innocent tone, {ST}'),
    'KH':('Orus',f'as a calm middle-aged male customer, amused, {ST}'),
    'ME':('Leda',f'as a warm caring Vietnamese mother, {ST}'),
    'HAI':('Fenrir',f'as a cool confident senior salesman, {ST}'),
    'MOI':('Zephyr',f'as a nervous brand new trainee, {ST}'),
    'N':('Kore',f'as a dramatic storyteller hooking the audience, {ST}'),
    'LAUGH':('Fenrir','as a group of people bursting into loud laughter, real laughing sounds only'),
    'UA':('Zephyr',f'as a shocked bystander, short and surprised, {ST}')}
import re
os.makedirs('voice',exist_ok=True)
only=set(os.environ.get('ONLY','').split(',')) if os.environ.get('ONLY') else None
SPK={'LAUGH':'Ha ha ha ha ha ha!','UA':'Ủa? Gì vậy?'}
for i,(who,_,txt) in enumerate(L):
    note=[];txt=SPK.get(who,txt)
    if only and str(i) not in only: continue
    if not only and os.path.exists(f'voice/{i:02d}.wav'): continue
    if who not in VO: continue
    txt=re.sub(r'[^\w\s,.!?…:;\'"-]','',txt).strip()
    v,desc=VO[who];extra=(' '+note[0]) if note else ''
    prompt=(f"Say in Vietnamese, {desc}.{extra}\n\n{txt}" if "lite" not in MODEL and "3." not in MODEL else f"[{desc}{extra}] {txt}")
    body={"contents":[{"parts":[{"text":prompt}]}],"generationConfig":{"responseModalities":["AUDIO"],
      "speechConfig":{"voiceConfig":{"prebuiltVoiceConfig":{"voiceName":v}}}}}
    req=urllib.request.Request(f"https://generativelanguage.googleapis.com/v1beta/models/{MODEL}:generateContent",data=json.dumps(body).encode(),headers={'Content-Type':'application/json'})
    pcm=None
    for k in range(10):
        try: r=json.load(urllib.request.urlopen(req,timeout=120))
        except urllib.error.HTTPError as e:
            if e.code not in (429,500,503): raise
            if e.code==429 and 'PerDay' in e.read().decode(errors='ignore'): print('HẾT LƯỢT NGÀY',MODEL,flush=True);sys.exit(3)
            print('  bận, đợi 35s',flush=True);time.sleep(35);continue
        try: pcm=base64.b64decode(r['candidates'][0]['content']['parts'][0]['inlineData']['data']);break
        except (KeyError,IndexError): print('  không có tiếng, thử lại',flush=True);time.sleep(5)
    open('voice/tmp.pcm','wb').write(pcm)
    subprocess.run(['ffmpeg','-v','error','-y','-f','s16le','-ar','24000','-ac','1','-i','voice/tmp.pcm','-af','silenceremove=start_periods=1:start_threshold=-45dB,areverse,silenceremove=start_periods=1:start_threshold=-45dB,areverse',f'voice/{i:02d}.wav'],check=True)
    d=float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','csv=p=0',f'voice/{i:02d}.wav']))
    print(f'{i:02d} {who:3} {d:4.1f}s {txt}',flush=True)
os.remove('voice/tmp.pcm') if os.path.exists('voice/tmp.pcm') else None
