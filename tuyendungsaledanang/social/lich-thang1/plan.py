"""Lịch 1–15/1/2027: FB + TikTok, 5 khung 8h·11h·14h·16h·19h. Chạy: python3 plan.py <commit>"""
import json, sys
C=sys.argv[1]
R=f"https://raw.githubusercontent.com/hiephoangmt-debug/hoang-hiep-crm/{C}/tuyendungsaledanang/social/"
LINK="\n\n👉 Đội mình đang tuyển Sale BĐS Đà Nẵng, nhận cả người chưa có kinh nghiệm: https://www.tuyendungsaledanang.com/ung-tuyen"
TTEND="\n\nĐội sale BĐS Đà Nẵng đang tuyển, chưa có kinh nghiệm vẫn nhận. Link ứng tuyển ở bio 👆\n\n#ĐiLàmVui #saleBĐS #ĐàNẵng #dânvănphòng "
FBEND="\n\n#ĐiLàmVui #TuyểnSaleĐàNẵng"
# (id, tiêu đề, caption, câu bình luận đầu, hashtag TikTok)
COM=[('j24','Mục tiêu năm mới 🎯','Mục tiêu năm mới của sale: gym bỏ, sách bỏ, còn mỗi gọi khách :))','Mục tiêu năm nay của bạn sống được mấy ngày? 👇','mụctiêu'),
('j25','Ngày đi làm đầu năm','Đầu năm nhẹ nhàng thôi… nhẹ nhàng kiểu sale :))','Tag sếp nhà bạn vào đây 👇','đầunăm'),
('j26','Lì xì sớm 🧧','Được khách lì xì sớm… một lời khuyên :))','Bạn từng nhận lì xì kiểu này chưa? 🧧','lìxì'),
('j27','Đà Nẵng mùa mưa 🌧️','Mưa thì khách hủy, nắng thì khách đi biển :))','Người Đà Nẵng điểm danh 🙋','mùamưa'),
('j28','Gym của sale 💪','Sale BĐS khỏi cần thẻ gym, 18.000 bước một ngày :))','Hôm nay bạn đi được bao nhiêu bước? 👇','gym'),
('j29','Xem phong thủy 🧭','Hợp tuổi anh, hợp tuổi chị, hợp luôn tuổi mẹ vợ :))','Sale nào từng tra tuổi cả nhà khách điểm danh 🙋','phongthủy'),
('j30','Hỏi tăng lương đầu năm','Có nơi 1 năm xét lương 1 lần, có nơi 3 tháng 1 lần :))','Chỗ bạn bao lâu xét lương một lần? 👇','tănglương'),
('j31','"Mai cả nhà anh đi xem"','Khách dắt cả nhà 11 người đi xem nhà :))','Kỷ lục khách dắt theo nhiều người nhất bạn gặp? 👇','xemnhà'),
('j32','Kế hoạch năm mới với crush 🥺','Hẹn crush cũng phải xếp lịch như hẹn khách :))','Tag đứa bạn hẹn hò mà như đi làm 👇','crush'),
('j33','Check-in dự án 📸','Chụp 87 tấm, khách đầu tiên của năm là mẹ :))','Mẹ bạn có phải fan cứng nhất không? 🥹','checkin'),
('j34','Khách xem nhà lần thứ 5','Lần 1 xem thử, lần 5 dẫn cả bạn của vợ :))','Khách của bạn xem nhiều nhất mấy lần? 👇','kháchhàng'),
('j35','Cuộc gọi đầu tiên 📞','Cuộc gọi đầu tiên: có người ngồi kèm, khách đồng ý hẹn… sau Tết :))','Ai cũng có cuộc gọi đầu tiên. Của bạn thế nào? 👇','ngườimới'),
('j36','Tất niên của team 🍲','Tất niên đang vui thì khách gọi :))','Tag team của bạn vào đây 🍲','tấtniên'),
('j37','Xin số tài khoản 💸','Khách xin số tài khoản, tim sale lên xuống như giá vàng :))','Ai từng mừng hụt kiểu này điểm danh 🙋','mừnghụt'),
('j38','Đếm ngược tới Tết 🧧','Khách muốn mua trước Tết… Tết năm sau :))','Còn bao nhiêu ngày nữa Tết nhỉ? 👇','Tết')]
CHAT=[('z49','Mục tiêu năm mới còn sống sót :))','Mục tiêu nào của bạn đã "để năm sau"? 👇','mụctiêu'),
('z50','Khách hẹn "sau Tết" từ năm ngoái :))','Khách: "thì giờ sắp Tết rồi đó em" 😌','sauTết'),
('z51','Mẹ dặn Tết về đừng tư vấn nhà cho cả xóm :))','Mẹ nào cũng là người quản lý giỏi nhất 🙂','mẹ'),
('z52','Mục tiêu năm mới: không bị khách "seen" nữa :))','Mục tiêu của bạn thực tế cỡ nào? 👇','mụctiêu'),
('z53','Mưa nắng gì sale cũng chuẩn bị, chỉ thiếu chữ ký của khách :))','Ai đi xem nhà mùa mưa điểm danh ☔','mùamưa'),
('z54','Tết về quê mang theo bảng giá :))','Tết này bạn về quê không? 👇','vềquê'),
('z55','Chốt trước Tết là có Tết :))','Bạn đang chờ thưởng Tết hay chờ khách chốt? 👇','thưởngTết'),
('z56','Hẹn crush xem phim sau lịch hẹn khách :))','Tag crush vào đây 🙂','crush'),
('z57','Gửi định vị xong khách đứng nhầm cổng :))','Lần nhầm đường nhất của bạn? 👇','chỉđường'),
('z58','12 cái "không" đổi 1 cái "có" 💪','Hôm nay bạn bị từ chối mấy lần rồi? 👇','ngườimới'),
('z59','Dạ anh ơi… à dạ ba ơi :))','Ai từng gọi nhầm người nhà là "anh/chị" 🙋','ba'),
('z60','View biển nhìn chếch 45 độ :))','Sale thật thà mới được khách tin 😌','viewbiển'),
('z61','Tất niên: ai chốt deal thì trả tiền :))','Team bạn tất niên chưa? 🍲','tấtniên'),
('z62','Rủ bạn chán việc qua làm sale :))','Tag đứa bạn đang chán việc 👇','chánviệc'),
('z63','Khách xin số tài khoản để… trả tiền cà phê :))','Ai từng mừng hụt điểm danh 🙋','mừnghụt')]
VID=[('w16','Mục tiêu năm mới của sale 🎯','Mục tiêu khiêm tốn nhất năm: khách hẹn là phải đến :))','Năm nay bạn có mục tiêu gì? 👇','mụctiêu'),
('w17','Khách hẹn "sau Tết" 🧧','Tết nào cũng là "sau Tết" :))','Khách bạn hẹn "sau Tết" mấy năm rồi? 👇','sauTết'),
('w18','Ngày đi làm đầu năm 📅','Nhẹ nhàng: 30 lịch hẹn tháng 1 thôi :))','Tag sếp nhà bạn 👇','đầunăm'),
('w19','Hỏi bạn đi gym 🏋️','Gym của sale không cần thẻ thành viên :))','Bạn đi gym hay đi dẫn khách? 👇','gym'),
('w20','Mưa Đà Nẵng và sale 🌧️','Mưa nắng gì sale cũng có cớ hẹn khách :))','Người Đà Nẵng điểm danh 🙋','mùamưa'),
('w21','Họ hàng hỏi lương 🧧','Cách né câu hỏi lương ngày Tết :))','Tết này bạn sợ câu hỏi nào nhất? 👇','Tết'),
('w22','Crush hỏi kế hoạch năm mới 🥺','Sale hẹn hò cũng phải có lịch :))','Tag crush vào đây 🙂','crush'),
('w23','Khách xem nhà lần thứ 5 🔁','Sale BĐS: hướng dẫn viên du lịch bất đắc dĩ :))','Khách xem nhiều nhất mấy lần? 👇','kháchhàng'),
('w24','Bạn hỏi có nên làm sale không 🤔','Ai cũng từng là người mới :))','Tag đứa bạn đang chán việc 👇','chánviệc'),
('w25','Sale và ba 👨','"Dạ anh ơi" ngấm vào máu :))','Ai từng nói nhầm như vầy 🙋','ba'),
('w26','Khách xin số tài khoản 💸','Tim sale lên xuống như giá vàng :))','Ai từng mừng hụt điểm danh 🙋','mừnghụt'),
('w27','Tất niên của team 🍲','Tất niên của sale: có khách là có tiệc :))','Team bạn tất niên ăn gì? 🍲','tấtniên'),
('w28','Ngày bị từ chối 12 lần 💔','Bị từ chối là chuyện thường của nghề, có người kèm thì đỡ run :))','Hôm nay bạn bị từ chối mấy lần? 👇','ngườimới'),
('w29','Shipper gọi sale 📦','Sale BĐS: ai cũng là khách tiềm năng :))','Bạn từng hỏi ai câu "có muốn đổi nhà không"? 👇','shipper'),
('w30','Còn bao nhiêu ngày nữa Tết 🧧','Cuộc đua trước Tết của sale :))','Năm nay chốt trước Tết nha 💪','Tết')]
ST=json.load(open('../status/jan.json',encoding='utf-8'))
fb=[];tt=[]
def add(d,h,fbx,ttx): fb.append(dict(dt=f"2027-01-{d:02d}T{h:02d}:00:00",**fbx)); tt.append(dict(dt=f"2027-01-{d:02d}T{h:02d}:00:00",**ttx))
for d in range(1,16):
    k=d-1
    j,ti,cap,fc,tag=COM[k]
    add(d,8,dict(text=f"{ti}\n\n{cap}{FBEND}",fc=fc+(LINK if k%2==0 else ""),media=[R+f"comic/cuoi-{j}.jpg"],type="POST"),
          dict(title=ti,text=f"{cap} {fc}{TTEND}#{tag}",media=[R+f"comic/slides/{j}-{n}.jpg" for n in range(1,5)],music=True))
    for h,si in ((11,2*k),(16,2*k+1)):
        s=ST[si]; first=s['text'].split('\n')[0][:60]
        add(d,h,dict(text=s['text']+FBEND,fc=s['fc'],media=[],type="POST"),
              dict(title=first,text=s['text'].replace('\n',' ')+" "+s['fc'].split('\n')[0]+TTEND+"#đilàm",media=[R+f"status/the-s{si+1:02d}.jpg"],music=True))
    z,cap,fc,tag=CHAT[k]
    add(d,14,dict(text=f"{cap}{FBEND}",fc=fc+(LINK if k%2 else ""),media=[R+f"chat/ssn-{z}.jpg"],type="POST"),
           dict(title=cap[:60],text=f"{cap} {fc}{TTEND}#{tag}",media=[R+f"chat/tt-{z}.jpg"],music=True))
    w,ti,cap,fc,tag=VID[k]
    add(d,19,dict(text=f"{cap}{FBEND}",fc=fc+(LINK if k%2==0 else ""),media=[R+f"video/out-nhac/{w}.mp4"],type="REEL"),
           dict(title=ti,text=f"{cap} {fc}{TTEND}#{tag}",media=[R+f"video/out-nhac/{w}.mp4"],music=False))
def fbinfo(x): return {"autoPublish":True,"draft":False,"descendants":[],"hasNotReadNotes":False,"shortener":False,"providers":[{"network":"facebook"}],"publicationDate":{"dateTime":x['dt'],"timezone":"Asia/Saigon"},"text":x['text'],"firstCommentText":x['fc'],"media":x['media'],"mediaAltText":[],"facebookData":{"type":x['type']}}
def ttinfo(x):
    t={"privacyOption":"PUBLIC_TO_EVERYONE","commercialContentOwnBrand":True,"title":x['title'],"photoCoverIndex":0,"isAigc":False}
    if x['music']: t["autoAddMusic"]=True
    return {"autoPublish":True,"draft":False,"descendants":[],"hasNotReadNotes":False,"shortener":False,"providers":[{"network":"tiktok"}],"publicationDate":{"dateTime":x['dt'],"timezone":"Asia/Saigon"},"text":x['text'],"firstCommentText":"","media":x['media'],"mediaAltText":[],"tiktokData":t}
out=[(x['dt'],fbinfo(x)) for x in fb]+[(x['dt'],ttinfo(x)) for x in tt]
json.dump(out,open('/tmp/claude-0/s/434608189735/scratchpad/jan.json','w'),ensure_ascii=False)
assert all('Hiệp' not in json.dumps(i,ensure_ascii=False) for _,i in out)
print(len(out))
