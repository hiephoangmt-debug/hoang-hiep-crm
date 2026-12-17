"""Tạo ảnh cảnh bằng Gemini image. Dùng: python3 anh.py canh.json [model] (ONLY=id1,id2 để chọn)"""
import json,sys,base64,urllib.request,urllib.error,os,time
C=json.load(open(sys.argv[1],encoding='utf-8'));MODEL=sys.argv[2] if len(sys.argv)>2 else 'gemini-3.1-flash-image'
only=os.environ.get('ONLY');only=set(only.split(',')) if only else None
STYLE="Pixar style 3D animation still, cinematic, soft warm lighting, highly detailed fur and feathers, expressive cartoon faces, 16:9 wide shot. No text, no letters, no watermark."
CHAR={"GA":"a tiny cute fluffy yellow chick wearing a tiny white short-sleeve office shirt, a navy blue tie and a small yellow name badge, huge round innocent eyes",
"CU":"a round fluffy brown owl wearing huge round glasses, a white office shirt and an orange tie, smug sleepy wise expression",
"MEO":"a fat lazy orange tabby cat wearing sunglasses, a silky colorful patterned shirt and a thin gold chain"}
for k,v in C.items():
    if only and k not in only: continue
    if os.path.exists(f'hinh/{k}.png') and not only: continue
    p=v
    for c,d in CHAR.items(): p=p.replace('{'+c+'}',d)
    body={"contents":[{"parts":[{"text":p+" "+STYLE}]}],"generationConfig":{"responseModalities":["IMAGE"],"imageConfig":{"aspectRatio":"16:9"}}}
    req=urllib.request.Request(f"https://generativelanguage.googleapis.com/v1beta/models/{MODEL}:generateContent",data=json.dumps(body).encode(),headers={'Content-Type':'application/json'})
    for t in range(6):
        try: r=json.load(urllib.request.urlopen(req,timeout=180));break
        except urllib.error.HTTPError as e:
            msg=e.read().decode()[:400]
            if e.code in (429,500,503): print(' ',e.code,msg[:160],flush=True);time.sleep(30);continue
            print(e.code,msg);sys.exit(1)
    parts=r['candidates'][0]['content']['parts'];img=[x for x in parts if 'inlineData' in x]
    open(f'hinh/{k}.png','wb').write(base64.b64decode(img[0]['inlineData']['data']));print(k,'ok',flush=True)
