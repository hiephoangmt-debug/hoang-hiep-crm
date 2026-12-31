# Moi chung nhan, danh hieu mot bai rieng
from tin_sau2 import EN,TK,_k,_t
BO=[]
def bai(s,tk,a,alt,t,st,m,k,B,q,n,da=''):
    TK[s]=tk;EN['Câu hỏi thường gặp về '+tk[0]]='Common questions about '+tk[1]
    EN[f"Nguồn: {n[0]} Thông tin mang tính tham khảo tại ngày đăng, có thể thay đổi."]=f"Sources: {n[1]} For reference at the date of posting and subject to change."
    # cau dau cua phan mo ta hien rieng o the tin
    EN[m[0].split('. ')[0].rstrip('.')+'.']=m[1].split('. ')[0].rstrip('.')+'.'
    BO.append(dict(s=s,ng='27/12/2026',dg='2026-12-27',dgv='27/12/2026',a=a,alt=_t(alt),da=da,t=_t(t),st=_t(st),m=_t(m),k=[_t(z) for z in k],b=[(_t(x),[_k(d) for d in ds]) for x,ds in B],q=[(_t(x),_t(y)) for x,y in q],n=n[0]))

bai('tatiland-doi-tac-phan-phoi-s-light-tower',('đối tác phân phối S-Light Tower','S-Light Tower’s distribution partner'),'bia-chung-nhan-s-light',
 ('Chứng nhận đối tác phân phối chính thức S-Light Tower của Tatiland','Tatiland’s certificate as official distribution partner of S-Light Tower'),
 ('S-Light Tower: tấm giấy có trước cả bóng tòa nhà','S-Light Tower: the paper that came before the building'),
 ('Tatiland, đối tác phân phối chính thức S-Light Tower','Tatiland, official distribution partner of S-Light Tower'),
 ('Sun Property chứng nhận Tatiland là đối tác phân phối chính thức S-Light Tower, ký ngày 24/06/2026. Đọc chuyện mua một căn nhà khi tòa nhà còn dưới mặt đất.','Sun Property certified Tatiland as official distribution partner of S-Light Tower on 24/06/2026. Read about buying a home while the building is still below ground.'),
 [('Chứng nhận S-Light Tower ký tại Hà Nội ngày 24/06/2026','The S-Light Tower certificate was signed in Hanoi on 24/06/2026'),('Bên cấp chứng nhận S-Light Tower là Sun Property, thành viên Sun Group','The S-Light Tower certificate was issued by Sun Property, a member of Sun Group'),('Tatiland theo dự án từ tháng ra mắt','Tatiland has been with the project since its launch month')],
 [(('Đối tác phân phối S-Light Tower từ những ngày đầu','S-Light Tower partner from the first days'),[
   ('Tháng 6/2026, S-Light Tower mới có phối cảnh, bản vẽ và một khu đất bên ngã ba sông Hòa Xuân. Tấm chứng nhận này được ký đúng tháng ấy.','In June 2026, S-Light Tower was renderings, drawings and a plot by the river junction in Hòa Xuân. This certificate was signed that very month.'),
   dict(hinh='chung-nhan-s-light.jpg',n=('Chứng nhận đối tác phân phối chính thức dự án S-Light Tower','Certificate of official distribution partner for S-Light Tower')),
   ('Trên giấy ghi rõ tên Tatiland, Công ty Cổ phần Đầu tư Địa ốc Tati. Người ký là Tổng Giám đốc Sun Property Nguyễn Cao Cường, có dấu đỏ của công ty.','It names Tatiland, Tati Real Estate Investment JSC. It is signed by Sun Property’s General Director Nguyễn Cao Cường and carries the company’s red seal.')]),
  (('Mua căn hộ S-Light Tower khi tòa nhà còn dưới mặt đất','Buying at S-Light Tower while it is still below ground'),[
   ('Tháng 11/2026, công trường vẫn đang làm phần ngầm. Người mua lúc này chưa có ban công để đứng thử, chưa có cánh cửa để mở. Thứ họ cầm được là bản vẽ, lịch thanh toán và lời của người ngồi đối diện.','In November 2026 the site was still working below ground. Buyers today have no balcony to stand on and no door to open. What they hold is a drawing, a payment schedule and the word of the person across the table.'),
   dict(hinh='da/sl-song.jpg',n=('Phối cảnh hai tòa S-Light Tower nhìn từ sông','Rendering of the two S-Light Tower blocks from the river')),
   ('Vì vậy lời ấy phải có chỗ dựa. Tấm chứng nhận là chỗ dựa đầu tiên.','So that word needs something to stand on. The certificate is the first thing.')]),
  (('Tatiland làm gì cho khách mua S-Light Tower?','What does Tatiland do for S-Light Tower buyers?'),[
   dict(h3=('Đi cùng khách tới Hòa Xuân','Going to Hòa Xuân with you')),
   ('Đứng ở góc 29 Tháng 3 và Nguyễn Đình Thi, nhìn hướng sông, nghe thử tiếng máy bay buổi tối. Điều nào chưa hợp, chúng tôi nói luôn tại đó.','Stand at the corner of 29 Tháng 3 and Nguyễn Đình Thi, look towards the river, listen for planes in the evening. If something does not suit you, we say so on the spot.'),
   dict(h3=('Đọc từng dòng trong lịch thanh toán','Reading every line of the payment schedule')),
   ('Ngày nào nộp bao nhiêu, ngân hàng vào từ lúc nào, tới mốc nào thì nhận nhà. Bạn hiểu hết rồi mới ký.','How much is due on which day, when the bank steps in, which milestone brings the keys. You sign only once it is all clear.'),
   dict(trich=('Nhà có thể chờ hai năm. Sự yên tâm thì cần có ngay hôm nay.','A home can wait two years. Peace of mind is needed today.'))])],
 [(('S-Light Tower ở đâu tại Đà Nẵng?','Where in Da Nang is S-Light Tower?'),('Góc đường 29 Tháng 3 và Nguyễn Đình Thi, phường Hòa Xuân.','At the corner of 29 Tháng 3 and Nguyễn Đình Thi, Hòa Xuân ward.')),
  (('Tatiland có phải đối tác chính thức của S-Light Tower không?','Is Tatiland an official partner of S-Light Tower?'),('Có. Chứng nhận do Sun Property cấp ngày 24/06/2026.','Yes. The certificate was issued by Sun Property on 24/06/2026.'))],
 ('Chứng nhận do Sun Property cấp ngày 24/06/2026; tài liệu dự án S-Light Tower.','certificate issued by Sun Property on 24/06/2026; S-Light Tower project documents.'),'s-light-tower')

bai('tatiland-dai-ly-phan-phoi-sun-saphia-residence',('đại lý phân phối Sun Saphia Residence','Sun Saphia Residence’s distributor'),'bia-chung-nhan-sun-saphia',
 ('Chứng nhận đại lý phân phối chính thức Sun Saphia Residence của Tatiland','Tatiland’s certificate as official distributor of Sun Saphia Residence'),
 ('Sun Saphia Residence: tấm chứng nhận ký ngày biển gọi tên','Sun Saphia Residence: a certificate signed the day the sea was introduced'),
 ('Tatiland, đại lý phân phối chính thức Sun Saphia Residence','Tatiland, official distributor of Sun Saphia Residence'),
 ('Tatiland là đại lý phân phối chính thức Sun Saphia Residence theo chứng nhận của Sun Property ngày 23/10/2026. Cũng ngày ấy, căn hộ bên biển Sơn Thủy được giới thiệu.','Tatiland is official distributor of Sun Saphia Residence under a Sun Property certificate of 23/10/2026. On the same day the apartments by Sơn Thủy beach were introduced.'),
 [('Chứng nhận Sun Saphia Residence ký tại Đà Nẵng ngày 23/10/2026','The Sun Saphia Residence certificate was signed in Da Nang on 23/10/2026'),('Ngày ký trùng ngày chủ đầu tư giới thiệu Sun Saphia Residence','It was signed the day the developer introduced Sun Saphia Residence'),('Dự án cách bãi tắm Sơn Thủy khoảng 400 m','The project is about 400 m from Sơn Thủy beach')],
 [(('Đại lý phân phối Sun Saphia Residence từ ngày đầu tiên','Sun Saphia Residence distributor from day one'),[
   ('Ngày 23/10/2026, Sun Saphia Residence được giới thiệu tại Đà Nẵng. Trên tấm chứng nhận của Tatiland cũng là ngày ấy.','On 23/10/2026 Sun Saphia Residence was introduced in Da Nang. Tatiland’s certificate bears the same date.'),
   dict(hinh='chung-nhan-sun-saphia.jpg',n=('Chứng nhận đại lý phân phối chính thức dự án Sun Saphia Residence','Certificate of official distributor for Sun Saphia Residence')),
   ('Có mặt từ ngày đầu nghĩa là không được phép nói "để em hỏi lại" quá nhiều lần. Trước khi mời khách, đội ngũ phải thuộc mặt bằng từng tầng.','Being there from day one means you cannot say “let me check” too often. Before inviting a client, the team must know every floor plan.')]),
  (('Người mua căn hộ biển Sơn Thủy thường mang theo điều gì?','What do buyers by Sơn Thủy beach bring with them?'),[
   ('Ít ai mua một căn hộ biển chỉ vì những con số. Phía sau thường là một buổi sáng nào đó đứng trước sóng và nghĩ: giá mà mình được thức dậy ở đây.','Few people buy a seaside apartment for the numbers alone. Behind it there is often a morning in front of the waves and a thought: if only I could wake up here.'),
   dict(hinh='da/sa-bien.jpg',n=('Phối cảnh Sun Saphia Residence bên bờ biển Sơn Thủy','Rendering of Sun Saphia Residence by Sơn Thủy beach')),
   ('Việc của chúng tôi là giữ cho giấc mơ ấy đứng vững dưới ánh sáng ban ngày. Dự án có thời hạn 50 năm. Gió muối làm thiết bị mau cũ. Không phải căn nào cũng nhìn thẳng ra biển. Bạn cần nghe đủ những điều này trước, rồi hãy chọn.','Our job is to make sure that dream holds up in daylight. The project has a 50-year term. Salt wind ages equipment faster. Not every unit faces the sea. You should hear all of this first, and then choose.')]),
  (('Chọn căn Sun Saphia Residence cùng Tatiland','Choosing a Sun Saphia Residence unit with Tatiland'),[
   dict(h3=('Bắt đầu từ cách bạn sẽ ở','Start from how you will live')),
   ('Về nghỉ vài lần mỗi năm, ở lâu dài hay cho thuê là ba câu trả lời khác nhau, dẫn tới ba căn khác nhau trên cùng một tầng.','A few visits a year, living there for good, or renting it out: three different answers that lead to three different units on the same floor.'),
   dict(h3=('Đi bộ ra biển trước khi xem bảng giá','Walk to the beach before opening the price list')),
   ('Từ dự án ra bãi tắm Sơn Thủy khoảng 400 m. Hãy đi thử một lần, bằng chính đôi chân của mình.','It is about 400 m from the project to Sơn Thủy beach. Try it once, on your own two feet.'),
   dict(trich=('Biển thì ai cũng thấy đẹp. Người tư vấn tốt chỉ thêm cho bạn phần sự thật.','Everyone can see that the sea is beautiful. A good adviser simply adds the truth.'))])],
 [(('Tatiland được Sun Property chứng nhận ở Sun Saphia khi nào?','When did Sun Property certify Tatiland for Sun Saphia?'),('Ngày 23/10/2026, tại Đà Nẵng.','On 23/10/2026, in Da Nang.')),
  (('Từ Sun Saphia Residence ra biển bao xa?','How far is Sun Saphia Residence from the sea?'),('Khoảng 400 m tới bãi tắm Sơn Thủy, đi qua công viên ven biển.','About 400 m to Sơn Thủy beach, through the seaside park.'))],
 ('Chứng nhận do Sun Property cấp ngày 23/10/2026; tài liệu dự án Sun Saphia Residence.','certificate issued by Sun Property on 23/10/2026; Sun Saphia Residence project documents.'),'sun-saphia')

bai('tatiland-dai-ly-phan-phoi-hoiana-beach-villas',('đại lý phân phối Hoiana Beach Villas','the Hoiana Beach Villas distributor'),'bia-chung-nhan-hoiana',
 ('Chứng nhận đại lý phân phối chính thức Hoiana Beach Villas của Tatiland','Tatiland’s certificate as official distributor of Hoiana Beach Villas'),
 ('Hoiana Beach Villas: đi về phía Nam, nơi biển còn yên','Hoiana Beach Villas: heading south, where the sea is still quiet'),
 ('Tatiland, đại lý phân phối chính thức Hoiana Beach Villas','Tatiland, official distributor of Hoiana Beach Villas'),
 ('Tatiland là đại lý phân phối chính thức Hoiana Beach Villas, 198 biệt thự biển trong Hoiana Resort & Golf. Tấm chứng nhận mở ra một chặng đường mới về phía Nam.','Tatiland is official distributor of Hoiana Beach Villas, 198 seaside villas within Hoiana Resort & Golf. The certificate opens a new road south.'),
 [('Tatiland phân phối Hoiana Beach Villas từ tháng 5/2026','Tatiland has distributed Hoiana Beach Villas since May 2026'),('Hoiana Beach Villas có 198 biệt thự trên khu đất 36,6 ha','Hoiana Beach Villas has 198 villas on 36.6 ha'),('Mật độ xây dựng 12%, bàn giao dự kiến quý I/2028','Building density of 12%, handover expected in the first quarter of 2028')],
 [(('Đại lý phân phối chính thức Hoiana Beach Villas','Official distributor of Hoiana Beach Villas'),[
   ('Từ Đà Nẵng đi về phía Nam, qua Hội An, phố thưa dần và tiếng sóng rõ hơn. Tháng 5/2026, tên Tatiland có mặt ở vùng biển ấy.','Heading south from Da Nang, past Hội An, the streets thin out and the waves grow clearer. In May 2026 the name Tatiland arrived on that coast.'),
   dict(hinh='chung-nhan-hoiana.jpg',n=('Chứng nhận đại lý phân phối chính thức dự án Hoiana Beach Villas','Certificate of official distributor for Hoiana Beach Villas')),
   ('Chứng nhận ghi Công ty Cổ phần Đầu tư Địa ốc Tati là đại lý phân phối chính thức dự án Hoiana Beach Villas, thuộc khu phức hợp nghỉ dưỡng Hoiana Resort & Golf. Người ký là Tổng Giám đốc điều hành Teo Aung Peng.','The certificate names Tati Real Estate Investment JSC as official distributor of Hoiana Beach Villas, within the Hoiana Resort & Golf complex. It is signed by Chief Executive Teo Aung Peng.')]),
  (('Hoiana Beach Villas có gì?','What is Hoiana Beach Villas?'),[
   [(('Nơi tọa lạc của khu biệt thự','Where the villas are'),('Xã Duy Nghĩa, thành phố Đà Nẵng, trong Hoiana Resort & Golf','Duy Nghĩa commune, Da Nang, within Hoiana Resort & Golf')),
    (('Số biệt thự','Number of villas'),('198 biệt thự, bảy mẫu thiết kế','198 villas in seven designs')),
    (('Khu đất biệt thự','Villa grounds'),('36,6 ha, mật độ xây dựng 12%','36.6 ha, building density of 12%')),
    (('Lối ra biển','Way to the sea'),('Đi thẳng ra bãi biển riêng','Direct access to a private beach')),
    (('Bàn giao biệt thự','Villa handover'),('Dự kiến quý I/2028, có đủ nội thất','Expected in the first quarter of 2028, fully furnished'))],
   ('Những con số trên lấy từ trang chính thức của Hoiana. Mật độ 12% là con số đáng để ý nhất: phần lớn khu đất dành cho cây, cát và khoảng lặng.','These figures come from Hoiana’s official site. The 12% density is the one to notice: most of the land is left to trees, sand and quiet.')]),
  (('Mua biệt thự biển Hội An, nên hỏi gì trước?','Buying a seaside villa near Hội An: what to ask first'),[
   dict(h3=('Ai sẽ chăm ngôi nhà khi bạn đi vắng?','Who looks after the villa when you are away?')),
   ('Một biệt thự biển cần người mở cửa mỗi ngày. Hãy hỏi kỹ phí quản lý, bảo trì và ai chịu trách nhiệm việc nào.','A seaside villa needs someone to open its doors every day. Ask about management fees, maintenance and who is responsible for what.'),
   dict(h3=('Hình thức sở hữu và thời hạn ra sao?','What form of ownership, and for how long?')),
   ('Đây là câu phải có câu trả lời bằng văn bản. Bạn xem hợp đồng mẫu của chủ đầu tư, chưa rõ dòng nào thì hỏi lại dòng đó.','This one needs an answer in writing. Read the developer’s sample contract and question any line that is unclear.'),
   dict(trich=('Có những nơi người ta không tới để khoe, mà tới để được yên.','Some places are not for showing. They are for being at peace.'))])],
 [(('Hoiana Beach Villas có bao nhiêu biệt thự?','How many villas are there at Hoiana Beach Villas?'),('198 biệt thự trên khu đất 36,6 ha, theo trang chính thức của Hoiana.','198 villas on 36.6 ha, according to Hoiana’s official site.')),
  (('Hoiana Beach Villas bàn giao khi nào?','When will Hoiana Beach Villas be handed over?'),('Dự kiến quý I/2028, bàn giao kèm nội thất.','Expected in the first quarter of 2028, furnished.'))],
 ('Chứng nhận của Hoiana Beach Villas; trang chính thức của Hoiana, xem ngày 27/12/2026; trang chính thức của Tatiland.','the Hoiana Beach Villas certificate; Hoiana’s official site, viewed on 27/12/2026; Tatiland’s official page.'))

bai('tatiland-trao-chung-nhan-phan-phoi-fpt-plaza-4',('phân phối căn hộ FPT Plaza 4','FPT Plaza 4 apartment distribution'),'chung-nhan-fpt-plaza-4',
 ('Tatiland trao chứng nhận đơn vị phân phối căn hộ FPT Plaza 4 tại Đà Nẵng','Tatiland presents FPT Plaza 4 distributor certificates in Da Nang'),
 ('FPT Plaza 4: hôm chúng tôi là người trao tấm giấy','FPT Plaza 4: the day we were the ones handing over the paper'),
 ('FPT Plaza 4: Tatiland trao chứng nhận phân phối','FPT Plaza 4: Tatiland presents distributor certificates'),
 ('Trên sân khấu FPT Plaza 4 Đà Nẵng, Tatiland trao chứng nhận cho tám đơn vị cùng phân phối căn hộ. Chuyện về lòng tin giữa những người làm nghề.','On the FPT Plaza 4 stage in Da Nang, Tatiland presented certificates to eight fellow distributors. A story about trust within the trade.'),
 [('Tatiland trao chứng nhận cho tám đơn vị phân phối FPT Plaza 4','Tatiland certified eight FPT Plaza 4 distributors'),('FPT Plaza 4 có 1.395 căn hộ, phường Ngũ Hành Sơn','FPT Plaza 4 has 1,395 apartments in Ngũ Hành Sơn ward'),('Tatiland phân phối chính thức cả FPT Plaza 3 và FPT Plaza 4','Tatiland is official distributor of both FPT Plaza 3 and FPT Plaza 4')],
 [(('Lễ trao chứng nhận đơn vị phân phối FPT Plaza 4','The FPT Plaza 4 distributor ceremony'),[
   ('Phần lớn những lần đứng trên sân khấu, chúng tôi là người nhận. Ngày 04/12/2025 thì khác. Màn hình phía sau ghi tên Tatiland ở hàng đầu, bên dưới là tám đơn vị bạn.','Most times on a stage, we are the ones receiving. 04/12/2025 was different. The screen behind showed Tatiland’s name at the top, with eight fellow companies below.'),
   ('Tám tấm chứng nhận lần lượt được trao. Từ hôm đó, tất cả cùng giới thiệu một tòa nhà tới người mua.','Eight certificates were handed over one by one. From that day, all of them have introduced the same building to buyers.')]),
  (('Căn hộ FPT Plaza 4 Đà Nẵng: thông tin chính','FPT Plaza 4 Da Nang apartments: key facts'),[
   [(('Nơi xây tòa nhà','Where it stands'),('Lô B5-3, đường Hoàng Minh Thắng, phường Ngũ Hành Sơn, Đà Nẵng','Lot B5-3, Hoàng Minh Thắng street, Ngũ Hành Sơn ward, Da Nang')),
    (('Doanh nghiệp đầu tư','Developer company'),('Công ty Cổ phần Đô thị FPT Đà Nẵng','FPT Da Nang Urban JSC')),
    (('Quy mô tòa nhà','Building size'),('20 tầng nổi, 3 tầng hầm, 1.395 căn hộ','20 floors, 3 basements, 1,395 apartments')),
    (('Ngày khởi công FPT Plaza 4','FPT Plaza 4 groundbreaking'),('19/03/2025','19/03/2025')),
    (('Đủ điều kiện mở bán','Cleared for sale'),('Công văn 9146/SXD-QLN của Sở Xây dựng Đà Nẵng, ngày 20/11/2025','Da Nang Department of Construction letter 9146/SXD-QLN of 20/11/2025')),
    (('Đưa vào sử dụng','Expected opening'),('Dự kiến quý IV/2027','Expected in the fourth quarter of 2027'))]]),
  (('Nhiều đại lý cùng bán một dự án, người mua được gì?','Many distributors, one project: what does the buyer gain?'),[
   ('Người mua thường sợ nhất cảnh hỏi ba nơi, nghe ba giá. Trao chứng nhận là cách để những người cùng bán nhận chung một trách nhiệm: đúng bảng hàng, đúng chính sách, đúng quy trình đặt cọc.','What buyers fear most is asking three places and hearing three prices. Certificates are how fellow sellers take on one shared duty: the right listing, the right policy, the right deposit process.'),
   ('Bạn hỏi ở đâu cũng nên nhận cùng một câu trả lời. Nếu nghe hai câu khác nhau, hãy yêu cầu xem văn bản của chủ đầu tư.','Wherever you ask, the answer should be the same. If you hear two different ones, ask to see the developer’s document.'),
   dict(trich=('Trong nghề này, có người để tin là một loại tài sản.','In this trade, having someone to trust is an asset in itself.'))])],
 [(('FPT Plaza 4 có bao nhiêu căn hộ?','How many apartments does FPT Plaza 4 have?'),('1.395 căn hộ trong tòa nhà 20 tầng nổi và 3 tầng hầm.','1,395 apartments in a building of 20 floors and 3 basements.')),
  (('Tatiland có phân phối FPT Plaza 4 không?','Does Tatiland distribute FPT Plaza 4?'),('Có. Tatiland là nhà phân phối chính thức FPT Plaza 3 và FPT Plaza 4, theo báo Thanh Niên.','Yes. Tatiland is official distributor of FPT Plaza 3 and FPT Plaza 4, according to Thanh Niên newspaper.'))],
 ('Hình ảnh lễ trao chứng nhận; báo Thanh Niên; Nhà Đầu Tư ngày 19/3/2025; Thư Viện Nhà Đất.','ceremony photo; Thanh Niên newspaper; Nhà Đầu Tư, 19/3/2025; Thư Viện Nhà Đất.'))

bai('tatiland-dai-ly-but-pha-2025-sun-property',('danh hiệu Đại lý Bứt phá 2025','the Breakthrough Agent 2025 title'),'tt-but-pha',
 ('Đội ngũ Tatiland nhận danh hiệu Đại lý Bứt phá 2025 tại Phú Quốc','The Tatiland team receiving Breakthrough Agent 2025 in Phú Quốc'),
 ('Đại lý Bứt phá 2025: chiếc cúp bên chậu lan vàng','Breakthrough Agent 2025: the trophy beside the yellow orchids'),
 ('Tatiland, Đại lý Bứt phá 2025 của Sun Property','Tatiland, Sun Property’s Breakthrough Agent 2025'),
 ('Ngày 12/1/2026 tại Phú Quốc, Sun Property vinh danh Tatiland là Đại lý Bứt phá 2025. Chiếc cúp nay đặt ở văn phòng, bên một chậu lan vàng.','On 12/1/2026 in Phú Quốc, Sun Property honoured Tatiland as Breakthrough Agent 2025. The trophy now stands in the office, beside yellow orchids.'),
 [('Đại lý Bứt phá 2025 trao tại Phú Quốc ngày 12/1/2026','Breakthrough Agent 2025 was presented in Phú Quốc on 12/1/2026'),('Chương trình: Gặp mặt đại lý phân phối Sun Property 2026','Event: Sun Property 2026 distributor gathering'),('Danh hiệu gồm một kỷ niệm chương pha lê và một bảng vinh danh','The title came with a crystal trophy and a plaque')],
 [(('Đại lý Bứt phá 2025, đêm Phú Quốc','Breakthrough Agent 2025, a night in Phú Quốc'),[
   ('Ngày 12/1/2026, tám người của Tatiland đứng trên sân khấu Phú Quốc. Một người cầm cúp, một người ôm hoa, một người giữ tấm bảng, những người còn lại nắm chặt tay.','On 12/1/2026, eight people from Tatiland stood on a stage in Phú Quốc. One held the trophy, one the flowers, one the plaque, and the others clenched their fists.'),
   ('Tấm ảnh chụp trong vài giây. Để có vài giây ấy là cả một năm gọi điện, đi xem nhà, bị từ chối rồi lại gọi.','The photo took a few seconds. Behind those seconds was a year of calls, viewings, refusals and calling again.')]),
  (('Cúp và bảng vinh danh của Sun Property','The Sun Property trophy and plaque'),[
   dict(hinh='vinh-danh-but-pha-2025-cup.jpg',n=('Kỷ niệm chương pha lê Đại lý Bứt phá 2025','The Breakthrough Agent 2025 crystal trophy')),
   ('Chiếc cúp trong suốt, đặt đâu cũng mang màu của nơi đó. Đặt cạnh chậu lan, nó có màu vàng của hoa.','The trophy is clear and takes on the colour of wherever it stands. Beside the orchids, it turns the yellow of the flowers.'),
   dict(hinh='vinh-danh-but-pha-2025-bang.jpg',n=('Bảng vinh danh Đại lý Bứt phá 2025 tại văn phòng Tatiland','The Breakthrough Agent 2025 plaque at the Tatiland office')),
   ('Tấm bảng do Tổng Giám đốc Sun Property Nguyễn Cao Cường ký. Nếu bạn ghé và hỏi về nó, chúng tôi sẽ kể ngắn thôi, rồi quay lại chuyện căn nhà của bạn.','The plaque is signed by Sun Property’s General Director Nguyễn Cao Cường. If you drop by and ask about it, we will keep the story short, then return to your own home search.')]),
  (('Bứt phá nghĩa là gì với một đại lý ở Đà Nẵng?','What does a breakthrough mean to a Da Nang agent?'),[
   ('Không phải chạy nhanh hơn người khác. Là qua được chính mình của năm trước: gọi thêm một cuộc khi đã muốn nghỉ, học thêm một dự án khi tưởng đã đủ.','It is not running faster than others. It is getting past who you were last year: one more call when you wanted to stop, one more project learned when you thought you knew enough.'),
   dict(trich=('Cúp để trên bàn. Còn việc thì sáng mai lại bắt đầu từ đầu.','The trophy stays on the table. The work starts over tomorrow morning.'))])],
 [(('Đại lý Bứt phá 2025 do ai trao?','Who awarded Breakthrough Agent 2025?'),('Sun Property, thành viên Sun Group, trao tại Phú Quốc ngày 12/1/2026.','Sun Property, a member of Sun Group, in Phú Quốc on 12/1/2026.'))],
 ('Bảng vinh danh và kỷ niệm chương của Sun Property; trang chính thức của Tatiland, 23/1/2026.','the Sun Property plaque and trophy; Tatiland’s official page, 23/1/2026.'))

bai('dai-ly-vuot-troi-sun-symphony-residence-2025',('danh hiệu Đại lý vượt trội Sun Symphony Residence','the Sun Symphony Residence Outperforming Agent title'),'bia-chung-nhan-symphony',
 ('Bảng vinh danh Đại lý vượt trội Sun Symphony Residence, tháng 4/2025','Outperforming Agent plaque, Sun Symphony Residence, April 2025'),
 ('Sun Symphony Residence: ba cái tên trên một tấm bảng','Sun Symphony Residence: three names on one plaque'),
 ('Đại lý vượt trội Sun Symphony Residence 2025','Sun Symphony Residence Outperforming Agent 2025'),
 ('Tháng 4/2025, Sun Property vinh danh Liên minh Đà Nẵng là Đại lý vượt trội Sun Symphony Residence. Trên tấm bảng có ba cái tên, Tatiland đứng giữa.','In April 2025 Sun Property honoured the Da Nang Alliance as Sun Symphony Residence Outperforming Agent. The plaque carries three names, with Tatiland in the middle.'),
 [('Đại lý vượt trội Sun Symphony Residence, giai đoạn 01/03 đến 30/04/2025','Sun Symphony Residence Outperforming Agent, 01/03 to 30/04/2025'),('Liên minh Đà Nẵng gồm Việt Xanh Miền Trung, Tatiland và SCD Group','The Da Nang Alliance: Việt Xanh Miền Trung, Tatiland and SCD Group'),('Bảng vinh danh ký tại Đà Nẵng ngày 29/04/2025','The plaque was signed in Da Nang on 29/04/2025')],
 [(('Đại lý vượt trội Sun Symphony Residence và Liên minh Đà Nẵng','The Da Nang Alliance at Sun Symphony Residence'),[
   ('Các sàn bất động sản thường được kể như những đối thủ. Tấm bảng này kể một chuyện khác: Việt Xanh Miền Trung, Tatiland và SCD Group cùng đứng dưới một cái tên, Liên minh Đà Nẵng.','Property agencies are usually described as rivals. This plaque tells another story: Việt Xanh Miền Trung, Tatiland and SCD Group under one name, the Da Nang Alliance.'),
   dict(hinh='vinh-danh-vuot-troi-symphony.jpg',n=('Bảng vinh danh Đại lý vượt trội Sun Symphony Residence','Outperforming Agent plaque for Sun Symphony Residence')),
   ('Sun Property ghi nhận kết quả của hai tháng, từ 01/03 đến 30/04/2025. Bảng ký ngày 29/04/2025.','Sun Property recognised two months of results, from 01/03 to 30/04/2025. The plaque is dated 29/04/2025.')]),
  (('Hai tháng bán Sun Symphony Residence bên sông Hàn','Two months selling Sun Symphony Residence by the Hàn River'),[
   ('Sun Symphony Residence nằm trên đường Trần Hưng Đạo và Lê Văn Duyệt, bờ đông sông Hàn. Ai từng đứng ở đó mùa pháo hoa đều hiểu vì sao người ta muốn có một ô cửa nhìn ra sông.','Sun Symphony Residence lies along Trần Hưng Đạo and Lê Văn Duyệt, on the east bank of the Hàn River. Anyone who has stood there in fireworks season understands why people want a window on the water.'),
   dict(hinh='sym-dem.jpg',n=('Sun Symphony bên bờ đông sông Hàn, Đà Nẵng','Sun Symphony on the east bank of the Hàn River, Da Nang'))]),
  (('Khi các đại lý bất động sản Đà Nẵng đi cùng nhau','When Da Nang agencies walk together'),[
   ('Đi chung thì phải nhường nhau, phải nói cho rõ, phải giữ lời với cả người không cùng công ty. Khó hơn đi một mình, nhưng đi được xa hơn.','Working together means giving way, speaking plainly and keeping your word to people outside your own company. It is harder than going alone, but it takes you further.'),
   ('Người mua là người được lợi sau cùng: cùng một thông tin, cùng một cách phục vụ, dù gặp ai trong ba bên.','In the end the buyer benefits: the same information and the same service, whichever of the three they meet.'),
   dict(trich=('Có những tấm bảng đẹp hơn vì trên đó không chỉ có tên mình.','Some plaques are finer because yours is not the only name on them.'))])],
 [(('Liên minh Đà Nẵng gồm những đơn vị nào?','Who is in the Da Nang Alliance?'),('Việt Xanh Miền Trung, Tatiland và SCD Group, theo bảng vinh danh ngày 29/04/2025.','Việt Xanh Miền Trung, Tatiland and SCD Group, as shown on the plaque of 29/04/2025.'))],
 ('Bảng vinh danh của Sun Property ngày 29/04/2025.','Sun Property plaque of 29/04/2025.'))

SG='sun-group-vinh-danh-tatiland-2025'
# ngay ghi tren tung giay, bang; Hoiana chi biet thang; FPT Plaza 4: album Kickoff chup va tai len ngay 04/12/2025
NGAY={'tatiland-dai-ly-phan-phoi-sun-saphia-residence':'23/10/2026','tatiland-doi-tac-phan-phoi-s-light-tower':'24/06/2026','tatiland-dai-ly-phan-phoi-hoiana-beach-villas':'05/2026','tatiland-dai-ly-but-pha-2025-sun-property':'12/01/2026','dai-ly-vuot-troi-sun-symphony-residence-2025':'29/04/2025','tatiland-trao-chung-nhan-phan-phoi-fpt-plaza-4':'04/12/2025'}
def khoa(x):
    n=x.get('xep') or x['ng']
    if len(n)==7: n='01/'+n
    return n[6:]+n[3:5]+n[:2]
def gan(T):
    """them 6 bai rieng; bai Sun Group chi con danh hieu Dai ly xuat sac 2025"""
    for x in reversed(BO):
        x['ng']=NGAY[x['s']]
        if 'fpt-plaza-4' in x['s']: x['da']='fpt-plaza-4'
        if 'hoiana' in x['s']: x['da']='hoiana-beach-villas'
        T.insert(0,x)
    x=next(a for a in T if a['s']==SG)
    x['t']=_t(('Đại lý xuất sắc 2025: Sun Property vinh danh Tatiland tại Đà Nẵng','Outstanding Agent 2025: Sun Property honours Tatiland in Da Nang'))
    x['st']=_t(('Tatiland, Đại lý xuất sắc 2025 của Sun Property','Tatiland, Sun Property’s Outstanding Agent 2025'))
    x['m']=_t(('Ngày 16/3/2026, Tatiland nhận kỷ niệm chương Đại lý xuất sắc 2025 của Sun Property tại Ariyana, Đà Nẵng. Câu chuyện của những người không đứng trên sân khấu.','On 16/3/2026 Tatiland received Sun Property’s Outstanding Agent 2025 trophy at Ariyana, Da Nang. The story of those who were not on stage.'))
    EN[x['m'].split('. ')[0]+'.']='On 16/3/2026 Tatiland received Sun Property’s Outstanding Agent 2025 trophy at Ariyana, Da Nang.'
    x['a']='tt-xuat-sac';x['alt']='Lễ vinh danh đại lý, đối tác 2025 của Sun Property tại Ariyana, Đà Nẵng, ngày 16/3/2026'
    x['k']=[z for z in x['k'] if 'Bứt phá' not in z]
    b=[]
    for h,ds in x['b']:
        if 'Bứt phá 2025' in h: continue
        if 'xuất sắc 2025: hai' in h: h=_t(('Đại lý xuất sắc 2025: một ngày ở Ariyana','Outstanding Agent 2025: the day at Ariyana'))
        ds=[d for d in ds if not(isinstance(d,dict) and d.get('hinh')=='tt-xuat-sac.jpg')]
        ds=[_t(('Chúng tôi treo tấm bảng ấy ở văn phòng để nhớ rằng năm sau phải làm tốt hơn.','We hang the plaque in the office to remember that next year must be better.')) if isinstance(d,str) and 'hai tấm bảng ấy' in d else d for d in ds]
        b.append((h,ds))
    x['b']=b
    x['q']=[(a,_t(('Đại lý xuất sắc 2025, trao ngày 16/3/2026 tại Đà Nẵng. Trước đó là Đại lý Bứt phá 2025, trao ngày 12/1/2026 tại Phú Quốc.','Outstanding Agent 2025, awarded on 16/3/2026 in Da Nang. Before that, Breakthrough Agent 2025, awarded on 12/1/2026 in Phú Quốc.')) if 'danh hiệu nào' in a else c) for a,c in x['q']]

def _khoi(lop,h,g,L):
    for v,e in (h,g): EN[v]=e
    r=''
    for a,s,v,e in L:
        (x,y),(x2,y2)=v.rsplit(', ',1),e.rsplit(', ',1);y=y[0].upper()+y[1:];y2=y2[0].upper()+y2[1:];EN[v]=e;EN[x]=x2;EN[y]=y2
        w=f'<span class="im"><img src="img/{a}.jpg" alt="{v}" loading="lazy"></span><b>{x}</b><small>{y}</small>'
        r+=f'<a href="/tin-tuc/{s}/">{w}</a>' if s else f'<div>{w}</div>'
    return f'<div class="cnp {lop}"><h2>{h[0]}</h2><p>{g[0]}</p><div>{r}</div></div>'
GT=_khoi('vd',('Danh hiệu của Tatiland','Honours received by Tatiland'),('Mỗi danh hiệu là một chặng đường, có người đi cùng và có người vỗ tay phía dưới.','Each honour marks a stretch of road, with people alongside and people applauding below.'),[
 ('dh-megalive-saphia','','Top 1 đại lý Megalive Sun Saphia, ngày 02/12/2026','Top agent, Sun Saphia Megalive, 02/12/2026'),
 ('dh-xuat-sac-2025',SG,'Đại lý xuất sắc 2025, ngày 16/03/2026','Outstanding Agent 2025, 16/03/2026'),
 ('vinh-danh-but-pha-2025-cup','tatiland-dai-ly-but-pha-2025-sun-property','Đại lý Bứt phá 2025, ngày 12/01/2026','Breakthrough Agent 2025, 12/01/2026'),
 ('dh-cora-top-1','','Top 1 đại lý Cora Tower, tháng 10/2025','Top agent, Cora Tower, October 2025'),
 ('vinh-danh-vuot-troi-symphony','dai-ly-vuot-troi-sun-symphony-residence-2025','Đại lý vượt trội Sun Symphony, ngày 29/04/2025','Sun Symphony Outperforming Agent, 29/04/2025'),
 ('dh-top-10-san','tatiland-top-10-san-giao-dich-bat-dong-san-tieu-bieu-viet-nam','Top 10 sàn giao dịch tiêu biểu Việt Nam 2019, ngày 27/06/2020','Top 10 outstanding property exchanges 2019, 27/06/2020')])
GT+=_khoi('bon',('Chứng nhận và lễ ký phân phối chính thức','Distribution certificates and signings'),('Những dự án chúng tôi được chủ đầu tư chọn làm đại lý, xếp từ mới tới cũ.','Projects for which developers have chosen us as an agent, newest first.'),[
 ('chung-nhan-sun-saphia','tatiland-dai-ly-phan-phoi-sun-saphia-residence','Sun Saphia Residence, ngày 23/10/2026','Sun Saphia Residence, 23/10/2026'),
 ('chung-nhan-s-light','tatiland-doi-tac-phan-phoi-s-light-tower','S-Light Tower, ngày 24/06/2026','S-Light Tower, 24/06/2026'),
 ('chung-nhan-hoiana','tatiland-dai-ly-phan-phoi-hoiana-beach-villas','Hoiana Beach Villas, từ tháng 5/2026','Hoiana Beach Villas, since May 2026'),
 ('cn-casamia','casamia-balanca-tong-dai-ly-tati-invest','Casamia Balanca, Tổng đại lý, ngày 03/04/2026','Casamia Balanca, master agency, 03/04/2026'),
 ('cn-fpt4','tatiland-trao-chung-nhan-phan-phoi-fpt-plaza-4','FPT Plaza 4, tháng 12/2025','FPT Plaza 4, December 2025'),
 ('cn-fpt3','','FPT Plaza 3, ngày 27/09/2024','FPT Plaza 3, 27/09/2024'),
 ('cn-filmore','','The Filmore Đà Nẵng, ngày 30/07/2024','The Filmore Da Nang, 30/07/2024'),
 ('cn-symphony','','Sun Symphony Residence, ngày 04/05/2024','Sun Symphony Residence, 04/05/2024')])
GT+=_khoi('bon cuoi',('Những dự án đã đi cùng','Projects along the way'),('Từ những năm đầu, khi logo còn là mái nhà và lá cờ còn hai màu.','From the early years, when our logo was a roof and the flags had two colours.'),[
 ('qua-tumys','','Tumys Phú Mỹ, ngày 09/10/2023','Tumys Phú Mỹ, 09/10/2023'),
 ('qua-vinh-an-hoa','','Vịnh An Hòa City, tháng 2/2021','Vịnh An Hòa City, February 2021'),
 ('qua-nam-hoi-an','','Nam Hội An City, độc quyền, ngày 07/01/2021','Nam Hội An City, exclusive, 07/01/2021'),
 ('qua-shantira','','Shantira Beach Resort, ngày 22/10/2019','Shantira Beach Resort, 22/10/2019')])

EN.update({'Tatiland trao chứng nhận cho tám đơn vị cùng phân phối FPT Plaza 4, ngày 04/12/2025.':'Tatiland presented certificates to eight fellow distributors of FPT Plaza 4 on 04/12/2025.','Lễ trao chứng nhận phân phối FPT Plaza 4':'FPT Plaza 4 distributor certificate ceremony','Tin tháng':'News of','Đăng bởi TATI Collection ngày 27/12/2026.':'Published by TATI Collection on 27/12/2026.','Tatiland là đối tác phân phối chính thức dự án S-Light Tower, theo chứng nhận của Sun Property ngày 24/06/2026.':'Tatiland is an official distribution partner of S-Light Tower, certified by Sun Property on 24/06/2026.','Tatiland là đại lý phân phối chính thức dự án Sun Saphia Residence, theo chứng nhận của Sun Property ngày 23/10/2026.':'Tatiland is an official distributor of Sun Saphia Residence, certified by Sun Property on 23/10/2026.'})
DA={'hoiana-beach-villas':('hoiana','Tatiland là đại lý phân phối chính thức dự án Hoiana Beach Villas từ tháng 5/2026, theo chứng nhận của chủ đầu tư.','Chứng nhận phân phối Hoiana Beach Villas'),'fpt-plaza-4':('fpt-plaza-4','Tatiland trao chứng nhận cho tám đơn vị cùng phân phối FPT Plaza 4, ngày 04/12/2025.','Lễ trao chứng nhận phân phối FPT Plaza 4'),'s-light-tower':('s-light','Tatiland là đối tác phân phối chính thức dự án S-Light Tower, theo chứng nhận của Sun Property ngày 24/06/2026.','Chứng nhận phân phối S-Light Tower'),'sun-saphia':('sun-saphia','Tatiland là đại lý phân phối chính thức dự án Sun Saphia Residence, theo chứng nhận của Sun Property ngày 23/10/2026.','Chứng nhận phân phối Sun Saphia Residence')}
def bo_bai_gop(G):
    """bai gop cu: hosting khong xoa tep, nen thay bang trang chuyen ve Gioi thieu"""
    import os
    for l,v in (('vi',''),('en','/en')):
        d=f'{G}/site{v}/tin-tuc/tatiland-dai-ly-phan-phoi-chinh-thuc-2026';os.makedirs(d,exist_ok=True)
        open(d+'/index.html','w').write(f'<!doctype html><html lang="{l}"><meta charset="utf-8"><meta name="robots" content="noindex"><title>TATI Collection</title><link rel="canonical" href="https://tati-collection.com{v}/gioi-thieu/"><meta http-equiv="refresh" content="0;url={v}/gioi-thieu/"><a href="{v}/gioi-thieu/">TATI Collection</a></html>')
        # bai chuyen tu Van hoa sang Tin tuc (01/01/2027)
        s='loi-chuc-nam-moi-2027-gui-doi-tac';d=f'{G}/site{v}/van-hoa/{s}';u=f'{v}/tin-tuc/{s}/';os.makedirs(d,exist_ok=True)
        open(d+'/index.html','w').write(f'<!doctype html><html lang="{l}"><meta charset="utf-8"><title>TATI Collection</title><link rel="canonical" href="https://tati-collection.com{u}"><meta http-equiv="refresh" content="0;url={u}"><a href="{u}">TATI Collection</a></html>')
        # AN: bai van hoa tam an
        d=f'{G}/site{v}/van-hoa/chuc-mung-tran-van-vu-penthouse-spana-tower';os.makedirs(d,exist_ok=True)
        open(d+'/index.html','w').write(f'<!doctype html><html lang="{l}"><meta charset="utf-8"><meta name="robots" content="noindex"><title>TATI Collection</title><link rel="canonical" href="https://tati-collection.com{v}/van-hoa/"><meta http-equiv="refresh" content="0;url={v}/van-hoa/"><a href="{v}/van-hoa/">TATI Collection</a></html>')

for _v,_e in (('Hoiana Beach Villas','Hoiana Beach Villas'),('S-Light Tower','S-Light Tower'),('Sun Saphia Residence','Sun Saphia Residence')): EN['Chứng nhận phân phối '+_v]=_e+' distribution certificate'
