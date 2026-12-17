# Giọng thoại tập 1 bản "vô tri" (edge-tts). Chạy: SSL_CERT_FILE=<ca> python3 voice2.py
import os, asyncio, json, subprocess, edge_tts
E=dict(voice='vi-VN-NamMinhNeural',pitch='+28Hz',rate='+25%')   # Ếch con
C=dict(voice='vi-VN-NamMinhNeural',pitch='-24Hz',rate='+2%')   # Cóc khách
N=dict(voice='vi-VN-HoaiMyNeural',pitch='+0Hz',rate='+5%')      # Người dẫn
L=json.load(open('thoai.json',encoding='utf-8'))
V={'E':E,'C':C,'N':N}
P=os.environ.get('HTTPS_PROXY') or os.environ.get('https_proxy')
async def main():
    os.makedirs('voice',exist_ok=True)
    for i,(t,who,txt) in enumerate(L):
        await edge_tts.Communicate(txt.replace('…','... '),proxy=P,**V[who]).save(f'voice/{i:02d}.mp3')
asyncio.run(main())
for i,(t,who,txt) in enumerate(L):
    d=float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','csv=p=0',f'voice/{i:02d}.mp3']))
    print(f'{i:02d} {t:5.1f} -> {t+d:5.1f} {who} {txt}')
