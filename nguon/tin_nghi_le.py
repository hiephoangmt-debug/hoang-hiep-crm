# Thong bao nghi le
from tin_sau2 import EN,TK,_k,_t
def gan(T):
    s='lich-nghi-tet-duong-lich-2027-tatiland'
    TK[s]=('lịch nghỉ Tết Dương lịch 2027','the New Year holiday 2027');EN['Câu hỏi thường gặp về '+TK[s][0]]='Common questions about '+TK[s][1]
    n=('Thông báo lịch nghỉ Tết Dương lịch của Tatiland, tháng 12/2026.','Tatiland’s New Year holiday notice, December 2026.')
    EN[f"Nguồn: {n[0]} Thông tin mang tính tham khảo tại ngày đăng, có thể thay đổi."]=f"Sources: {n[1]} For reference at the date of posting and subject to change."
    m=('Văn phòng Tatiland nghỉ Tết Dương lịch thứ Sáu 01/01/2027 và làm việc lại thứ Bảy 02/01/2027. Bạn có hẹn xem nhà, ký hồ sơ hay đóng tiền quanh những ngày này, xem trước vài điều dưới đây.','The Tatiland office closes for New Year on Friday 01/01/2027 and reopens on Saturday 02/01/2027. If you have a viewing, a signing or a payment around these days, here are a few things to check first.')
    EN[m[0].split('. ')[0].rstrip('.')+'.']=m[1].split('. ')[0].rstrip('.')+'.'
    B=[(('Văn phòng Tatiland nghỉ và mở cửa lại ngày nào?','When does the Tatiland office close and reopen?'),[
      ('Văn phòng 23 - 25 Nguyễn Phước Lan, Đà Nẵng nghỉ đúng một ngày, thứ Sáu 01/01/2027. Sáng thứ Bảy 02/01/2027, mọi người có mặt trở lại.','The office at 23 - 25 Nguyen Phuoc Lan, Da Nang closes for one day only, Friday 01/01/2027. On the morning of Saturday 02/01/2027 everyone is back.'),
      dict(hinh='nghi-tet-duong-lich-2027.jpg',n=('Thông báo lịch nghỉ Tết Dương lịch 2027 của Tatiland','Tatiland’s New Year 2027 holiday notice'))]),
     (('Khách mua nhà ở Đà Nẵng cần để ý điều gì?','What should home buyers in Da Nang keep in mind?'),[
      dict(h3=('Lịch hẹn xem nhà','Viewing appointments')),
      ('Bạn muốn xem dự án vào cuối tuần đầu năm thì nhắn trước ngày 31/12/2026, để người tư vấn giữ giờ và chuẩn bị sẵn giấy tờ.','If you would like to view a project on the first weekend of the year, message us before 31/12/2026 so your adviser can hold a time and prepare the papers.'),
      dict(h3=('Mốc đóng tiền rơi vào ngày nghỉ','Payments due on the holiday')),
      ('Ngày lễ, tiền chuyển giữa các ngân hàng có thể tới chậm. Nếu hợp đồng của bạn có mốc quanh ngày 01/01, hãy chuyển sớm vài hôm và giữ lại biên nhận.','Bank transfers can be slower on public holidays. If your contract has a payment due around 01/01, send it a few days early and keep the receipt.'),
      dict(h3=('Hồ sơ cần ký','Papers to sign')),
      ('Hồ sơ cần dấu hoặc cần công chứng thì nên làm xong trong tuần này, vì nhiều nơi cùng nghỉ ngày 01/01.','Papers that need a seal or a notary are best finished this week, since many offices close on 01/01.')]),
     (('Lời chúc đầu năm 2027 từ Tatiland','A New Year wish from Tatiland'),[
      ('Cảm ơn bạn đã tin và đi cùng chúng tôi trong năm 2026. Ngày đầu năm, mong bạn có một buổi sáng không phải vội, một bữa cơm đủ người.','Thank you for your trust and company in 2026. On the first day of the year, we wish you an unhurried morning and a table with everyone around it.'),
      dict(trich=('Năm mới, mong nhà bạn sáng đèn và đông tiếng cười.','In the new year, may your home be bright and full of laughter.'))])]
    k=[('Tatiland nghỉ Tết Dương lịch một ngày, thứ Sáu 01/01/2027','Tatiland closes for one day, Friday 01/01/2027'),('Làm việc lại từ thứ Bảy 02/01/2027','Work resumes on Saturday 02/01/2027'),('Hẹn xem nhà đầu năm, bạn nhắn trước ngày 31/12/2026','For early January viewings, message before 31/12/2026')]
    q=[(('Tatiland nghỉ Tết Dương lịch 2027 mấy ngày?','How many days does Tatiland close for New Year 2027?'),('Một ngày, thứ Sáu 01/01/2027. Văn phòng làm việc lại thứ Bảy 02/01/2027.','One day, Friday 01/01/2027. The office reopens on Saturday 02/01/2027.')),
       (('Thứ Bảy 02/01/2027 có xem nhà được không?','Can I view a home on Saturday 02/01/2027?'),('Được. Bạn nhắn Zalo 0904 567 009 hoặc gọi 0901 654 999 trước ngày nghỉ để hẹn giờ.','Yes. Message Zalo 0904 567 009 or call 0901 654 999 before the holiday to set a time.'))]
    T.insert(0,dict(s=s,ng='28/12/2026',dg='2026-12-28',dgv='28/12/2026',a='bia-nghi-tet-duong-lich-2027',alt=_t(('Tatiland nghỉ Tết Dương lịch ngày 01/01/2027, làm việc lại ngày 02/01/2027','Tatiland closes on 01/01/2027 and reopens on 02/01/2027')),da='',
     t=_t(('Lịch nghỉ Tết Dương lịch 2027 của Tatiland','Tatiland’s New Year 2027 holiday schedule')),st=_t(('Lịch nghỉ Tết Dương lịch 2027 của Tatiland Đà Nẵng','Tatiland Da Nang: New Year 2027 holiday schedule')),m=_t(m),
     k=[_t(z) for z in k],b=[(_t(x),[_k(d) for d in ds]) for x,ds in B],q=[(_t(x),_t(y)) for x,y in q],n=n[0]))
EN['. Đăng bởi TATI Collection ngày 28/12/2026.']='. Published by TATI Collection on 28/12/2026.'
