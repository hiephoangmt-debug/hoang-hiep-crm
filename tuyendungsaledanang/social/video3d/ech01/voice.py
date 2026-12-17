# Tạo giọng thoại tiếng Việt cho video ếch tập 1 (edge-tts)
import os, asyncio, edge_tts, subprocess, json
E=dict(voice='vi-VN-NamMinhNeural',pitch='+28Hz',rate='+12%')   # ếch con: giọng cao, nói nhanh, run
C=dict(voice='vi-VN-NamMinhNeural',pitch='-22Hz',rate='-18%')   # cóc: trầm, chậm, lười
N=dict(voice='vi-VN-HoaiMyNeural',pitch='+0Hz',rate='+5%')      # người dẫn
L=[('l1',2.0,E,'Dạ em chào anh, em gọi từ…'),
   ('l2',6.1,E,'Ủa… em gọi từ đâu ta?'),
   ('l3',10.4,C,'Để anh… hỏi vợ đã.'),
   ('l4',14.6,E,'Anh có vợ hồi nào vậy anh?!'),
   ('l5',20.6,E,'Gần lắm anh, đi bộ năm phút thôi!'),
   ('l6',25.2,C,'Còn xa không em… anh hết dưa rồi.'),
   ('l7',33.2,C,'Anh hỏi vợ rồi. Mới cưới hôm qua.'),
   ('l8',37.0,E,'Dạ chúc mừng anh! Em chốt nha!'),
   ('l9',40.3,N,'Đi sale, chưa chắc giàu nhanh, nhưng chuyện kể thì nhiều!')]
async def main():
    for i,t,v,txt in L:
        await edge_tts.Communicate(txt,proxy=os.environ.get('HTTPS_PROXY') or os.environ.get('https_proxy'),**v).save(f'voice/{i}.mp3')
asyncio.run(main())
out=[]
for i,t,v,txt in L:
    d=float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','csv=p=0',f'voice/{i}.mp3']))
    out.append([i,t,round(d,2)]);print(i,t,round(d,2),txt)
json.dump(out,open('voice/timing.json','w'))
