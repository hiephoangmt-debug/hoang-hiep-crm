"""30 status 1–15/1: FB đăng chữ, TikTok đăng thẻ chữ 1080x1920. Chạy: python3 jan.py"""
import json, os, subprocess, html
S=[
("Năm mới ai cũng có mục tiêu.\nSale BĐS có thêm một mục tiêu phụ: khách đã hẹn thì… đến :))","Năm nay bạn đặt mục tiêu gì? 👇"),
("Tháng 1 người ta lên kế hoạch năm.\nSale lên kế hoạch gọi lại cho khách hẹn \"sau Tết\" từ năm ngoái =))","Khách: \"Tết năm nào em?\" 🙂"),
("Kỹ năng đặc biệt của sale BĐS: nhìn bãi đất trống mà kể được cả khu phố tương lai :))","Khách: \"Em kể tiếp đi, anh đang hình dung\" 😌"),
("Đi làm sale mới hiểu: \"Để anh suy nghĩ\" có thể kéo dài từ 1 ngày tới 1 năm :))","Kỷ lục suy nghĩ lâu nhất bạn từng gặp? 👇"),
("Người ta sợ thứ Hai.\nSale BĐS sợ Chủ nhật khách… không đi xem nhà :))","Thứ Hai của sale là ngày gọi lại khách Chủ nhật 🥲"),
("Những thứ sale BĐS luôn mang theo:\n1. Sạc dự phòng","2. Áo mưa. Mọi người viết tiếp số 3 nha 👇"),
("Một ngày mưa ở Đà Nẵng của sale: 3 khách hủy hẹn, 1 cái áo mưa rách.\nNhưng có 1 khách hẹn lại cuối tuần :))","Mưa thì mưa, lịch hẹn vẫn phải có 💪"),
("Hồi mới vào nghề: \"Dạ anh ơi\" nói run run.\nGiờ: nói với cả mẹ, bạn thân lẫn anh shipper =))","Ai bị \"dạ anh ơi\" ngấm vào máu điểm danh 🙋"),
("Tag đứa bạn đi đâu cũng làm quen được với chủ quán, nó hợp làm sale lắm :))","Tag liền, kẻo nó đi làm chỗ khác 👇"),
("Làm sale BĐS ở Đà Nẵng: thuộc đường còn hơn tài xế công nghệ :))","Bạn thuộc bao nhiêu con kiệt rồi? 👇"),
("Hỏi: Làm sale có cần đẹp không?\nĐáp: Không cần đẹp, cần… nghe máy :))","Đẹp mà không nghe máy thì khách cũng đi 🙂"),
("Đi làm văn phòng: cuối tháng mới biết lương.\nSale BĐS: chốt deal là biết hoa hồng :))","Hoa hồng tính theo từng giao dịch, rõ từng con số 😌"),
("Sale mới: \"Khách chê đắt, em buồn quá.\"\nSale cũ: \"Chê đắt là đang quan tâm đó em\" 😌","Bạn đang là sale mới hay sale cũ? 👇"),
("Câu hỏi khó nhất đầu năm không phải \"có người yêu chưa\" mà là \"năm nay chốt được mấy căn\" :))","Câu nào khó trả lời hơn? 👇"),
("Người hợp làm sale BĐS:\n1. Thích nói chuyện","2. Bị từ chối vẫn cười được. Viết tiếp số 3 👇"),
("Đặt báo thức 6h để chạy bộ.\n6h01 khách nhắn. Thôi chạy sau :))","Sale chạy bộ = chạy đi gặp khách 🏃"),
("Lương cứng giúp sale yên tâm.\nHoa hồng giúp sale dám mơ :))","Bạn đang cần cái nào hơn? 👇"),
("Tháng đầu đi sale: đi xem dự án còn lạc.\nTháng thứ 6: chỉ đường cho cả khách lẫn shipper :))","Ai cũng từng lạc, quan trọng là có người dẫn 😌"),
("Có 3 loại khách: hỏi giá, hỏi giá rồi im, và hỏi giá rồi gửi cho 5 người bạn cùng hỏi :))","Bạn gặp loại nào nhiều nhất? 👇"),
("Sale BĐS cũng có mùa: mùa mưa đi xem nhà ướt, mùa nắng đi xem nhà… cháy :))","Mùa nào cũng đi, vì khách mùa nào cũng có 💪"),
("Ước mơ nhỏ của sale: khách nhắn \"em ơi anh chuyển cọc\" trước khi sale kịp nhắn :))","Ai từng được khách chủ động nhắn vậy chưa? 👇"),
("Bạn bè hỏi: Làm sale mệt không? Mệt.\nSao không nghỉ? Vì team vui :))","Tag team của bạn vào đây 👇"),
("Sau 3 tháng đi sale sẽ phân biệt được \"để anh suy nghĩ\" thật và \"để anh suy nghĩ\" lịch sự :))","Bạn phân biệt được chưa? 😌"),
("Ai đang chờ thưởng Tết thì cố lên.\nSale BĐS thì chờ khách ra quyết định trước Tết :))","Còn hơn 20 ngày, kịp mà 💪"),
("Năm cũ: sợ gọi điện.\nNăm mới: vẫn sợ, nhưng có người ngồi kèm rồi :))","Người mới ở đây có người kèm từ cuộc gọi đầu 😌"),
("Những câu khách nói nhiều nhất tháng 1:\n1. Sau Tết anh tính","2. Tết xong anh xem. Viết tiếp số 3 👇"),
("Đi làm sale: không biết hôm nay gặp ai, nhưng chắc chắn tối về có chuyện để kể :))","Kể chuyện khách lạ nhất bạn từng gặp đi 👇"),
("Khách hỏi: \"Em làm nghề này lâu chưa?\"\nSale mới: \"Dạ… lâu rồi ạ\" (3 tuần) =))","Ai từng nói dối kiểu này điểm danh 🙋"),
("Không có kinh nghiệm? Không sao.\nAi cũng từng có cuộc gọi đầu tiên run tay :))","Cuộc gọi đầu của bạn thế nào? 👇"),
("Thứ 7 người ta đi chơi.\nSale đi… dẫn khách đi chơi. Cũng là đi chơi mà :))","Cuối tuần của bạn là đi chơi hay đi làm? 👇"),
]
LINK="\n\n👉 Đội mình đang tuyển Sale BĐS Đà Nẵng, nhận cả người chưa có kinh nghiệm: https://www.tuyendungsaledanang.com/ung-tuyen"
json.dump([{"text":t,"fc":c+(LINK if i%2 else "")} for i,(t,c) in enumerate(S)],open('jan.json','w',encoding='utf-8'),ensure_ascii=False,indent=1)
e=html.escape
o=['<!doctype html><html><head><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@600;800;900&display=swap" rel="stylesheet"><style>*{margin:0;box-sizing:border-box}body{font-family:"Be Vietnam Pro",sans-serif}.x{width:1080px;height:1920px;background:#fdf6ec;position:relative;display:flex;align-items:center;padding:110px}.x .t{font-size:76px;font-weight:800;line-height:1.3;color:#1B2D6B;white-space:pre-line}.x .t b{color:#f47c20}.x img{position:absolute;bottom:170px;right:110px;width:240px}.x .q{position:absolute;top:260px;left:110px;font-size:200px;color:#f47c20;font-weight:900;line-height:1}</style></head><body>']
for i,(t,c) in enumerate(S):
    o.append(f'<div class="x" id="s{i+1:02d}"><div class="q">“</div><div class="t">{e(t)}</div><img src="../logo/logo-B-t.png"></div>')
open('jan.html','w',encoding='utf-8').write(''.join(o)+'</body></html>')
js="const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1920}});await p.goto('file://"+os.getcwd()+"/jan.html',{waitUntil:'networkidle'});await p.waitForTimeout(600);for(let i=1;i<=%d;i++){const id='s'+String(i).padStart(2,'0');await p.locator('#'+id).screenshot({path:'the-'+id+'.jpg',type:'jpeg',quality:88});}await b.close()})()"%len(S)
subprocess.run(['node','-e',js],check=True)
print(len(S))
