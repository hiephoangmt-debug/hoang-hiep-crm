# Tạo giọng thoại tiếng Việt cho video ếch tập 1 (edge-tts)
import os, asyncio, edge_tts, subprocess, json
E=dict(voice='vi-VN-NamMinhNeural',pitch='+28Hz',rate='+12%')   # ếch con: giọng cao, nói nhanh, run
C=dict(voice='vi-VN-NamMinhNeural',pitch='-22Hz',rate='-18%')   # cóc: trầm, chậm, lười
N=dict(voice='vi-VN-HoaiMyNeural',pitch='+0Hz',rate='+5%')      # người dẫn
L=[('l1',0.8,dict(E,rate='+28%'),'Dạ alo anh ơi! Căn hộ view biển, sổ hồng sẵn, giá tốt, tặng nội thất, em gửi anh xem liền nha!'),
   ('l2',10.3,C,'Ừ… để anh hỏi vợ đã.'),
   ('l3',15.5,E,'Dạ… vậy chừng nào chị nhà rảnh ạ…'),
   ('l4',20.7,E,'Nhà đây anh! Gần biển, gần chợ, gần trường!'),
   ('l5',25.5,C,'Ừ, đẹp. Để anh… hỏi vợ đã.'),
   ('l6',30.5,E,'Anh hỏi vợ xong rồi hả anh?!'),
   ('l7',33.1,C,'Chưa. Vợ anh hỏi: sao giờ này chưa cọc?!'),
   ('l8',41.0,N,'Đi sale: kiên nhẫn chút thôi, vợ khách sẽ hỏi giùm mình!')]
async def main():
    for i,t,v,txt in L:
        await edge_tts.Communicate(txt,proxy=os.environ.get('HTTPS_PROXY') or os.environ.get('https_proxy'),**v).save(f'voice/{i}.mp3')
asyncio.run(main())
out=[]
for i,t,v,txt in L:
    d=float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','csv=p=0',f'voice/{i}.mp3']))
    out.append([i,t,round(d,2)]);print(i,t,round(d,2),txt)
json.dump(out,open('voice/timing.json','w'))
