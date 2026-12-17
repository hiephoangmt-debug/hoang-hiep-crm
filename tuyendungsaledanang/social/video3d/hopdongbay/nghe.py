"""Nhờ Gemini nghe lại file giọng: chép lời và nhận xét giọng. Dùng: python3 nghe.py file.wav [...]"""
import sys,json,base64,urllib.request,urllib.error,time
for f in sys.argv[1:]:
    b=base64.b64encode(open(f,'rb').read()).decode()
    body={"contents":[{"parts":[{"inlineData":{"mimeType":"audio/wav","data":b}},
      {"text":"Chép lại chính xác từng chữ trong đoạn âm thanh này (tiếng nói gì ghi đúng như vậy, kể cả tiếng Anh). Sau đó 1 dòng nhận xét: giọng vùng miền nào, cảm xúc, tốc độ, có tự nhiên không."}]}]}
    req=urllib.request.Request("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent",data=json.dumps(body).encode(),headers={'Content-Type':'application/json'})
    for k in range(6):
        try: r=json.load(urllib.request.urlopen(req,timeout=120));break
        except urllib.error.HTTPError as e:
            if e.code not in (429,503): print(e.read()[:300]);raise
            time.sleep(30)
    print('==',f);print(r['candidates'][0]['content']['parts'][0]['text'].strip(),flush=True)
