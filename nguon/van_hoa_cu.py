# Chuyen cu 2021 den 2025 tren page Tatiland
def them(T,TD):
    def b(s,ng,a,alt,t,m,bk,q): return dict(s=s,ng=ng,dgv='27/12/2026',a=a,alt=T(*alt),t=T(*t),m=T(*m),b=[(T(*h),[c(d) for d in ds]) for h,ds in bk],q=[(T(*x),T(*y)) for x,y in q]+[TD])
    def c(d):
        if isinstance(d,tuple): return T(*d)
        if 'luoi' in d: return dict(luoi=[(h,T(*n)) for h,n in d['luoi']])
        if 'trich' in d: return dict(trich=T(*d['trich']))
        if 'so' in d: return dict(so=[(x,T(*y)) for x,y in d['so']])
        return dict(hinh=d['hinh'],n=T(*d['n']))
    return [
b('tu-hao-30-4-tatiland','28/04/2025','co-do-30-4',('Đội ngũ Tatiland cầm cờ Tổ quốc trước văn phòng, tháng 4/2025','The Tatiland team with national flags outside the office, April 2025'),
 ('Lá cờ nhỏ trong tay, câu chuyện lớn của ông bà','A small flag in hand, a grandparent’s great story'),
 ('Tháng 4/2025, đúng 50 năm ngày đất nước thống nhất, đội ngũ Tatiland cầm cờ đứng trước văn phòng. Người trẻ nhất ở đó chưa từng biết tiếng bom.','In April 2025, fifty years after the country was reunified, the Tatiland team stood outside the office with flags. The youngest among them had never heard a bomb.'),
 [(('Những người sinh ra sau ngày hòa bình','Born after the peace'),[
   ('Phần lớn chúng tôi sinh sau năm 1975 rất lâu. Chiến tranh với tụi mình là một trang sách, một bộ phim, và một tấm ảnh đen trắng trên bàn thờ.','Most of us were born long after 1975. For us the war is a page in a book, a film, and a black-and-white photograph on the family altar.'),
   ('Nhiều nhà có chung một câu chuyện. Đứa cháu hỏi: sao chân ông đi cà nhắc vậy? Ông chỉ cười, bảo té xe. Lớn lên mới biết không phải té xe.','Many families have the same story. A child asks why grandfather limps. He smiles and says he fell off a bicycle. Only years later does the child learn it was not a bicycle.')]),
  (('Một buổi sáng nhuộm đỏ khoảng sân','A morning that turned the yard red'),[
   ('Sáng ấy khoảng sân trước văn phòng đỏ lên vì những lá cờ. Nhỏ thôi, cán bằng gỗ, cầm vừa một nắm tay.','That morning the yard turned red with flags. Small ones, on wooden sticks, just the size of a fist.'),
   ('Không ai được dặn phải đứng nghiêm. Vậy mà khi nhạc nổi lên, tất cả tự thẳng lưng.','Nobody was told to stand straight. When the music began, every back straightened by itself.')]),
  (('Nghề của chúng tôi có được là nhờ hòa bình','Our trade exists because of peace'),[
   ('Bán nhà nghĩa là tin rằng ngày mai vẫn còn đó. Rằng người ta sẽ dọn vào, treo rèm, trồng một chậu hoa và cãi nhau xem đặt ghế ở đâu. Những chuyện nhỏ xíu ấy, có thế hệ đã phải đánh đổi cả tuổi trẻ để đời sau được làm.','To sell homes is to believe tomorrow will still be there: that people will move in, hang curtains, plant a pot of flowers and argue about where the chair goes. A whole generation gave up its youth so that we could have such small things.'),
   dict(trich=('Cuối tuần này về hỏi ông bà một câu thôi: hồi đó ông bà thế nào? Rồi ngồi nghe.','This weekend ask your grandparents one thing: what was it like back then? Then sit and listen.'))])],
 [(('Hình ảnh trong bài chụp khi nào?','When were these pictures taken?'),('Tháng 4/2025, dịp kỷ niệm 50 năm ngày đất nước thống nhất, tại văn phòng Tatiland ở Đà Nẵng.','In April 2025, for the 50th anniversary of national reunification, at the Tatiland office in Da Nang.'))]),
b('xuan-gan-ket-tet-se-chia-hoa-bac','13/01/2025','hb-ca-doan',('Đội ngũ Tatiland trước nhà gươl ở Hòa Bắc, tháng 1/2025','The Tatiland team by a gươl house in Hòa Bắc, January 2025'),
 ('Chuyến xe chở Tết lên Hòa Bắc','The truck that carried Tết to Hòa Bắc'),
 ('Ngày 13/01/2025, một chuyến xe của Tatiland chạy lên xã Hòa Bắc, Đà Nẵng, chở những túi quà vàng. Người đi tưởng mình mang Tết lên. Hóa ra là mang Tết về.','On 13/01/2025 a Tatiland truck drove up to Hòa Bắc, Da Nang, loaded with yellow bags. The travellers thought they were taking Tết up the mountain. They ended up bringing it home.'),
 [(('Con đường hẹp dần','The road grew narrower'),[
   ('Ra khỏi phố, nhà thưa đi, sương dày thêm. Trong thùng xe, những túi quà màu vàng xếp chồng lên nhau, xóc theo từng khúc cua.','Beyond the city the houses thin out and the mist thickens. In the back, yellow bags are stacked high, jolting with every bend.'),
   dict(luoi=[('hb-xe-qua.jpg',('Chuyền quà từ thùng xe xuống','Passing gifts down from the truck')),('hb-ganh-qua.jpg',('Vác quà vào sân nhà gươl','Carrying gifts into the gươl courtyard'))])]),
  (('Dưới mái nhà gươl','Under the gươl roof'),[
   ('Mái lá, vách nan, bậc thang gỗ mòn nhẵn vì bao bàn chân. Bà con ngồi thành từng hàng, áo ấm cài kín cổ. Trời vùng cao tháng Chạp lạnh hơn dưới phố nhiều.','A thatched roof, woven walls, wooden steps worn smooth by many feet. People sit in rows, coats buttoned to the neck. December in the hills is far colder than in town.'),
   ('Trao một túi quà chỉ mất vài giây. Nhưng có những bàn tay cầm lấy rồi giữ thêm một chút. Bàn tay chai, ấm. Người trao tự nhiên quên mất câu chúc đã chuẩn bị.','Handing over a bag takes seconds. Yet some hands take it and hold on a little longer. Rough hands, warm ones. The giver forgets the greeting he had prepared.')]),
  (('Chuyến về im hơn chuyến đi','The way back was quieter'),[
   ('Lúc về thùng xe trống không, mà chẳng ai thấy nhẹ. Có người mở điện thoại gọi về nhà, hỏi mẹ một câu rất bình thường: Tết này mẹ cần mua gì không?','The truck was empty on the way back, yet nobody felt light. Someone rang home and asked their mother an ordinary question: do you need anything for Tết?'),
   dict(trich=('Cho đi một phần quà, nhận lại một câu hỏi: đã bao lâu rồi mình chưa hỏi han người ở nhà?','You give away a bag and receive a question: how long since you asked after those at home?'))])],
 [(('Chương trình Xuân gắn kết, Tết sẻ chia diễn ra ở đâu?','Where did the programme take place?'),('Tại xã Hòa Bắc, Đà Nẵng, ngày 13/01/2025.','In Hòa Bắc commune, Da Nang, on 13/01/2025.'))]),
b('chia-se-yeu-thuong-lan-toa-nu-cuoi-nui-thanh','18/11/2023','nt-chia-se',('Chương trình Chia sẻ yêu thương, lan tỏa nụ cười ở Núi Thành, tháng 11/2023','The sharing programme in Núi Thành, November 2023'),
 ('Một trăm phần quà và những câu cảm ơn rất khẽ','A hundred gifts and some very quiet thank-yous'),
 ('Tháng 11/2023, giữa lúc thị trường khó nhất, Tatiland trao 100 phần quà cho bà con Tam Hiệp và Núi Thành. Khi mình thiếu mà vẫn chia, món quà nặng hơn.','In November 2023, at the market’s hardest moment, Tatiland gave 100 gifts to people in Tam Hiệp and Núi Thành. A gift weighs more when the giver is short too.'),
 [(('Năm mà ai cũng thắt lưng buộc bụng','A year when everyone tightened their belts'),[
   ('Cuối năm 2023, nghề này buồn lắm. Nhiều sàn tắt đèn, nhiều người đổi việc. Hỏi mười khách thì chín người bảo: để qua năm rồi tính em ơi.','Late 2023 was a sad time for this trade. Many agencies turned off the lights, many people changed jobs. Ask ten clients and nine would say: let us talk next year.'),
   ('Đúng lúc ấy, có một danh sách được lập ra. Không phải danh sách khách hàng. Là tên của 100 gia đình.','That was when a list was drawn up. Not a list of clients. The names of a hundred families.')]),
  (('Căn phòng họp hôm ấy','The meeting room that day'),[
   dict(so=[('100',('gia đình nhận quà','families received gifts')),('2',('xã Tam Hiệp và thị trấn Núi Thành','places: Tam Hiệp commune and Núi Thành town'))]),
   ('Căn phòng thường ngày để bàn dự án, hôm ấy kín ghế nhựa. Các bác tới sớm, ngồi khép nép.','The room usually used for project talks was full of plastic stools. People came early and sat quietly.'),
   ('Nhận quà xong, nhiều người nói cảm ơn rất khẽ, như sợ làm phiền. Người trao lại thấy mình mới là người cần nói câu đó.','After receiving, many said thank you very softly, as if afraid to be a bother. It was the givers who felt they ought to say it.')]),
  (('Sống chậm lại một chút','Slowing down a little'),[
   ('Hôm sau mọi người lại đi làm, lại gọi điện, lại bị từ chối. Khó khăn vẫn y nguyên. Chỉ có mình là khác đi một chút.','The next day everyone went back to work, to calls and refusals. The hardship was the same. Only we had changed a little.'),
   dict(trich=('Lúc dư mà cho thì vui. Lúc thiếu mà vẫn cho thì nhớ cả đời.','Giving when you have plenty is pleasant. Giving when you have little stays with you for life.'))])],
 [(('Tatiland trao quà ở Núi Thành khi nào?','When did Tatiland give gifts in Núi Thành?'),('Tháng 11/2023, cho 100 hộ gia đình ở xã Tam Hiệp và thị trấn Núi Thành.','In November 2023, to 100 households in Tam Hiệp commune and Núi Thành town.'))]),
b('cong-troi-dong-giang-2023','21/07/2023','dg-thac',('Đội ngũ Tatiland bên thác nước ở Cổng trời Đông Giang, tháng 7/2023','The Tatiland team by a waterfall at Đông Giang Heaven Gate, July 2023'),
 ('Hôm ấy không ai hỏi doanh số','Nobody asked about sales that day'),
 ('Tháng 7/2023, cả đội Tatiland bỏ lại điện thoại và chỉ tiêu, lên Cổng trời Đông Giang. Giữa một năm rất khó, điều họ cần không phải lời khuyên, mà là một con thác.','In July 2023 the Tatiland team left phones and targets behind and went up to Đông Giang. In the middle of a hard year they did not need advice. They needed a waterfall.'),
 [(('Khi mệt, người ta hay im lặng','Tired people go quiet'),[
   ('Nửa đầu năm 2023, phòng làm việc ít tiếng cười hẳn. Không ai cãi nhau. Chỉ là ai cũng cắm mặt vào màn hình, và giờ cơm thì ăn vội.','In the first half of 2023 there was less laughter in the office. Nobody argued. People just stared at their screens and ate lunch in a hurry.'),
   ('Rồi một hôm có người nhắn vào nhóm: lên núi đi.','Then one day someone wrote in the group: let’s go up the mountain.')]),
  (('Lên tới nơi thì ai cũng là trẻ con','At the top, everyone is a child'),[
   dict(hinh='dg-vao-cong.jpg',n=('Cả đoàn đi dạo ở Cổng trời Đông Giang','The group strolling at Đông Giang Heaven Gate')),
   ('Người trầm tính nhất phòng hóa ra hét to nhất khi nước thác tạt vào người. Người khó tính nhất lại là người cầm dép cho cả nhóm.','The quietest person in the office shouted loudest when the spray hit. The strictest one ended up carrying everyone’s sandals.')]),
  (('Kết sức mạnh, nối thành công','Joining strength, linking success'),[
   ('Đêm đó có một sân khấu nhỏ, có trò chơi, có mấy cái ôm rất lâu. Người ta ôm nhau không phải vì chiến thắng nào. Chỉ vì cả hai vẫn còn ở đây.','That night there was a small stage, some games, and a few long hugs. Not for any victory. Only because both of them were still here.'),
   ('Nhìn lại, năm ấy không có con số nào đẹp để kể. Nhưng ai đã đứng dưới con thác đó, phần nhiều đều nhớ nó hơn mọi bảng xếp hạng.','Looking back, there were no fine figures to tell from that year. But those who stood under that waterfall tend to remember it better than any ranking.'),
   dict(trich=('Có những lúc đồng đội không cần bạn động viên. Họ chỉ cần bạn rủ đi chơi.','Sometimes a teammate does not need encouragement. They just need to be asked out.'))])],
 [(('Tatiland đi Cổng trời Đông Giang khi nào?','When did Tatiland visit Đông Giang?'),('Tháng 7/2023, trong chương trình team building với chủ đề Kết sức mạnh, nối thành công.','In July 2023, for a team building trip themed on joining strength.'))]),
b('tati-cafe-23-nguyen-phuoc-lan','09/12/2022','tati-cafe',('Ly giấy của TATI Café, mở cửa ngày 09/12/2022','TATI Café paper cups, opened on 09/12/2022'),
 ('Ly cà phê đặt xuống trước, chuyện nhà nói sau','Coffee first, houses later'),
 ('Ngày 09/12/2022, TATI Café mở cửa ngay dưới văn phòng ở 23 - 25 Nguyễn Phước Lan. Vì có những câu chuyện về nhà không thể bắt đầu bằng một bảng giá.','On 09/12/2022 TATI Café opened below the office at 23 - 25 Nguyễn Phước Lan. Some conversations about homes cannot begin with a price list.'),
 [(('Vì sao một công ty nhà đất lại đi bán cà phê?','Why would a property company sell coffee?'),[
   ('Khách bước vào sàn giao dịch thường ngồi rất thẳng lưng. Túi ôm trước ngực. Mắt nhìn quanh, như thể ai đó sắp bắt mình ký một thứ gì.','People entering a property office sit very straight, bags held to their chests, eyes darting, as if someone were about to make them sign something.'),
   ('Đưa họ một ly cà phê, vai hạ xuống. Mười phút sau, họ kể chuyện đứa con sắp cưới, chuyện mẹ già leo cầu thang không nổi nữa. Lúc ấy mình mới biết họ cần một căn nhà thế nào.','Give them a coffee and the shoulders drop. Ten minutes later they are telling you about a son who is getting married, or a mother who can no longer manage the stairs. Only then do you know what home they need.')]),
  (('Dòng chữ trên thân ly','The line on the cup'),[
   ('Trên ly có in một câu ngắn: cà phê và câu chuyện bất động sản. Hai thứ nghe chẳng liên quan. Nhưng thử nghĩ lại xem, bao nhiêu quyết định lớn trong đời bạn đã bắt đầu từ một ly cà phê?','The cup carries a short line: coffee and property stories. The two seem unrelated. Yet how many of your life’s big decisions began over a coffee?')]),
  (('Có người chỉ tới để ngồi','Some come just to sit'),[
   ('Không phải ai gọi nước cũng mua nhà. Có bác chỉ ghé đọc báo. Có bạn sinh viên ngồi nhờ học bài. Chẳng sao cả.','Not everyone who orders a drink buys a home. Some only stop to read the paper, some to study. That is fine.'),
   ('Một nơi khiến người ta muốn ngồi lại, dù không cần mua gì, có lẽ là nơi đáng tin.','A place where people want to stay without needing to buy anything is perhaps a place worth trusting.'),
   dict(trich=('Rủ một người ra uống cà phê đi. Đừng nói lý do. Cứ để ly nước nói trước.','Ask someone out for a coffee. Give no reason. Let the cup speak first.'))])],
 [(('TATI Café mở cửa khi nào?','When did TATI Café open?'),('Tuần khai trương từ ngày 09/12 đến 18/12/2022, tại 23 - 25 Nguyễn Phước Lan, Đà Nẵng.','Its opening week ran from 09/12 to 18/12/2022 at 23 - 25 Nguyễn Phước Lan, Da Nang.'))]),
b('hai-muoi-chiec-xe-dap-tren-san-golf','23/07/2022','golf-san',('Tatiland Championship 2022 tại sân golf Nam Hội An, ngày 23/07/2022','Tatiland Championship 2022 at the Nam Hội An golf course, 23/07/2022'),
 ('Hai mươi chiếc xe đạp trên sân golf','Twenty bicycles on a golf course'),
 ('Ngày 23/07/2022, giải golf Tatiland Championship mở màn bằng một việc chẳng liên quan tới golf: trao 20 chiếc xe đạp cho học trò vượt khó.','On 23/07/2022 the Tatiland Championship opened with something unrelated to golf: twenty bicycles for pupils who had studied well against the odds.'),
 [(('Trước cú đánh đầu tiên','Before the first shot'),[
   ('Cỏ xanh mướt, cờ bay, xe điện xếp hàng. Rồi giữa khung cảnh ấy, hai mươi chiếc xe đạp được dắt ra. Mới tinh, chuông còn sáng.','Green grass, flags, a row of buggies. Then into that scene came twenty bicycles, brand new, bells still shining.'),
   ('Chủ mới của chúng là học trò xã Bình Minh và Bình Dương, hai nơi còn nhiều khó khăn nằm ngay cạnh sân golf. Các em học giỏi, mà đường tới trường thì xa.','Their new owners were pupils from Bình Minh and Bình Dương, two communes of real hardship right beside the course. They did well at school, and school was far away.')]),
  (('Tiếng chuông hay nhất hôm đó','The finest bell that day'),[
   dict(hinh='golf-co.jpg',n=('Trên sân golf Nam Hội An trong ngày thi đấu','On the Nam Hội An course during the tournament')),
   ('Cả ngày có nhiều tiếng vỗ tay. Cho cú đánh xa, cho quả bóng lăn trúng lỗ. Nhưng có người nói, tiếng nhớ nhất là tiếng “kính coong” bấm thử, trước khi giải bắt đầu.','There was plenty of applause: for long drives, for putts that dropped. Yet the sound worth remembering was a single test ring of a bicycle bell, before play began.')]),
  (('Bốn năm sau','Four years later'),[
   ('Những chiếc xe ấy giờ chắc đã cũ. Có chiếc truyền lại cho em. Có người chủ đã đủ tuổi rời làng đi học xa.','Those bicycles must be old by now. Some have passed to a younger brother or sister. Some owners are old enough to have left the village to study.'),
   ('Chúng tôi không biết hết chuyện về sau. Chỉ mong mỗi sáng, hai cái bánh xe đã giúp con đường ngắn lại một chút.','We do not know how every story went. We only hope that each morning two wheels made the road a little shorter.'),
   dict(trich=('Ngày xưa ai chở bạn đi học? Gửi bài này cho người đó nhé.','Who took you to school when you were small? Send this to them.'))])],
 [(('Tatiland Championship 2022 tổ chức ở đâu?','Where was the Tatiland Championship 2022 held?'),('Tại sân Vinpearl Golf Nam Hội An, ngày 23/07/2022.','At Vinpearl Golf Nam Hội An, on 23/07/2022.'))]),
b('tet-que-gia-dinh-tatiland-2021','09/02/2021','tq-goi-banh',('Gói bánh chưng trong ngày Tết quê của Tatiland, đầu năm 2021','Wrapping rice cakes at Tatiland’s village Tết, early 2021'),
 ('Tết quê, và chiếc bánh gói méo mà ai cũng giành','A village Tết, and the lopsided cake everyone wanted'),
 ('Cuối năm 2020, sau một năm dịch bệnh, gia đình Tatiland rủ nhau gói bánh, nhảy bao, viết chữ. Không khách sạn, không sân khấu lớn. Chỉ một cái Tết như ở quê.','At the end of 2020, after a year of the pandemic, the Tatiland family wrapped cakes, raced in sacks and wrote calligraphy together. No hotel, no grand stage. Just a Tết like the ones back home.'),
 [(('Chạm nét hoài, vững bước xuân','A touch of the past, a steady step into spring'),[
   dict(hinh='tq-trang-tri.jpg',n=('Góc Tết quê với nong tre, cành đào và năm 2021','A village Tết corner with bamboo trays and blossoms, 2021')),
   ('Nong tre treo lên làm bảng. Chữ viết tay, nét to nét nhỏ. Một cành đào, mấy bông mai cắt giấy. Ai đi ngang cũng đứng lại, vì trông y hệt sân nhà ngoại.','Bamboo trays became signs, lettered by hand, some strokes thick, some thin. A branch of blossom, a few paper flowers. Everyone stopped, because it looked just like grandmother’s yard.')]),
  (('Mấy anh bán nhà gói bánh','Salesmen wrapping cakes'),[
   ('Tay quen gõ điện thoại, giờ loay hoay với lá dong. Cái thì phồng một góc, cái thì xổ dây. Cô ngồi cạnh nhìn, lắc đầu, rồi cầm tay chỉ lại từng nếp.','Hands used to phones now struggle with leaves. One cake bulges, another comes undone. A woman beside them watches, shakes her head, then takes their hands and shows each fold again.'),
   ('Vậy mà lúc vớt bánh, chiếc méo nhất lại có nhiều người giành nhất.','Yet when the cakes came out, the most lopsided one was the most fought over.'),
   dict(luoi=[('tq-nhay-bao.jpg',('Nhảy bao bố trên sân cỏ','The sack race on the grass')),('tq-ca-nha.jpg',('Gia đình Tatiland trong đêm cuối năm','The Tatiland family on the year-end night'))])]),
  (('Sau một năm không ai được ôm nhau','After a year without hugs'),[
   ('Năm 2020 dạy chúng tôi rằng ngồi cạnh nhau là một chuyện không hề hiển nhiên. Nên hôm ấy, ngồi quanh nồi bánh, ai cũng nán lại lâu hơn mức cần thiết.','2020 taught us that sitting side by side is not a given. So that day, around the pot, everyone stayed longer than they needed to.'),
   dict(trich=('Tết sắp tới rồi. Năm nay về sớm một ngày thôi, để kịp gói một chiếc bánh méo với mẹ.','Tết is coming. This year go home just one day early, in time to wrap a lopsided cake with your mother.'))])],
 [(('Tiệc cuối năm Tết quê của Tatiland tổ chức ở đâu?','Where was the village Tết party held?'),('Tại Nam Hội An City, dịp cuối năm 2020, đón xuân Tân Sửu 2021.','At Nam Hội An City, at the end of 2020, to welcome the Year of the Ox 2021.'))]),
]
