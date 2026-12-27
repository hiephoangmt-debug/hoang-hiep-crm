# Chuyen van hoa viet tu cac bai tren page Tatiland
def them(T,TD):
    def b(s,ng,a,alt,t,m,bk,q): return dict(s=s,ng=ng,dgv='27/12/2026',a=a,alt=T(*alt),t=T(*t),m=T(*m),b=[(T(*h),[c(d) for d in ds]) for h,ds in bk],q=[(T(*x),T(*y)) for x,y in q]+[TD])
    def c(d):
        if isinstance(d,tuple): return T(*d)
        if 'luoi' in d: return dict(luoi=[(h,T(*n)) for h,n in d['luoi']])
        if 'trich' in d: return dict(trich=T(*d['trich']))
        if 'so' in d: return dict(so=[(x,T(*y)) for x,y in d['so']])
        return dict(hinh=d['hinh'],n=T(*d['n']))
    return [
b('ghe-cam-thanh-ke-chuyen-casa','18/08/2026','ct-loi-xanh',('Hiển Vy đi giữa lối cây xanh trong bài dự thi Ghé Cẩm Thanh, kể chuyện Casa','Hiển Vy walking a green path in her entry for the Cẩm Thanh story contest'),
 ('Ba người đi qua cùng một rặng dừa','Three people walked past the same palms'),
 ('Cuộc thi “Ghé Cẩm Thanh, kể chuyện Casa” của Tatiland có ba giải và ba cách nhìn. Cùng một miền xanh, mỗi người mang về một điều khác.','Tatiland’s Cẩm Thanh story contest had three prizes and three ways of seeing. One green place, and each person brought back something different.'),
 [(('Đề bài chỉ có một dòng','The brief was a single line'),[
   ('Ghé Cẩm Thanh. Kể chuyện Casa. Không ai dặn phải nói bao nhiêu con số, cũng không ai đưa sẵn lời thoại.','Visit Cẩm Thanh. Tell the story of Casa. Nobody said how many figures to include. Nobody handed out a script.'),
   ('Với người làm sale, đó lại là đề khó. Quen nói về giá, về diện tích, giờ phải nói về điều mình thấy.','For a salesperson that is the harder brief. You are used to talking about price and area. Now you must talk about what you see.')]),
  (('Mỗi người nhìn thấy một Cẩm Thanh','Everyone saw a different Cẩm Thanh'),[
   ('Kiều Diễm thấy kiến trúc, thiên nhiên và văn hóa đứng cạnh nhau. Bàn tay nặn gốm, mái ngói Chùa Cầu, rồi mới tới căn phòng có cửa mở ra vườn. Phần kể ấy nhận giải Nhất.','Kiều Diễm saw architecture, nature and culture side by side: hands shaping clay, the roof of the Japanese Bridge, and only then a room opening onto a garden. Her telling took first prize.'),
   ('Bảo Duy kể về một nơi càng đi càng muốn ở lại, và nhận giải Nhì.','Bảo Duy told of a place where the further you go, the more you want to stay. He took second.'),
   dict(luoi=[('ct-thung.jpg',('Thuyền thúng len giữa rừng dừa Cẩm Thanh, trong bài của Hiển Vy','Basket boats among the Cẩm Thanh palms, from Hiển Vy’s entry')),('ct-duong-cay.jpg',('Con đường rợp cây trong khu, trong bài của Hiển Vy','A tree-lined road on site, from Hiển Vy’s entry'))]),
   ('Hiển Vy, giải Ba, gần như không nói gì nhiều. Một màu xanh, một dòng nước lặng, một nhịp sống chậm. Vậy mà xem xong, người ta ngồi yên thêm một lúc.','Hiển Vy, who came third, hardly said much. A green colour, still water, a slow rhythm. Yet when it ended, people sat quietly a little longer.')]),
  (('Điều cuộc thi để lại','What the contest left behind'),[
   dict(hinh='ct-hien-vy.jpg',n=('Hiển Vy kể chuyện Casa giữa bãi cỏ Casamia Balanca','Hiển Vy telling her story on the lawn at Casamia Balanca')),
   ('Giải thưởng rồi sẽ cất vào ngăn kéo. Nhưng ai đã một lần đứng trước rặng dừa và tự hỏi “mình thật sự thấy gì ở đây”, lần sau dẫn khách tới sẽ nói khác đi. Chậm hơn, và thật hơn.','Prizes end up in a drawer. But anyone who has stood before those palms and asked “what do I really see here” will speak differently to the next client. More slowly, and more truly.'),
   dict(trich=('Muốn kể cho người khác nghe về một nơi, trước hết phải để nơi ấy kể cho mình nghe.','To tell others about a place, first let the place tell you.'))])],
 [(('Ai đoạt giải cuộc thi Ghé Cẩm Thanh, kể chuyện Casa?','Who won the Cẩm Thanh story contest?'),('Kiều Diễm giải Nhất, Bảo Duy giải Nhì, Hiển Vy giải Ba. Cả ba là chuyên viên kinh doanh Tatiland.','Kiều Diễm came first, Bảo Duy second and Hiển Vy third. All three are sales advisers at Tatiland.'))]),
b('mot-ty-xanh-cu-lao-cham','17/06/2026','clc-dao',('Cù Lao Chàm nhìn từ trên mây','Cù Lao Chàm seen through the clouds'),
 ('Có những cái cây mình trồng mà không kịp ngồi dưới bóng','Some trees we plant will never shade us'),
 ('Ngày 17/6/2026, chiến dịch 1 Tỷ Xanh khởi động cho Cù Lao Chàm. Tatiland cùng lan tỏa lời hẹn: một cây xanh, một cam kết.','On 17/6/2026 the 1 Tỷ Xanh campaign began for Cù Lao Chàm. Tatiland helped spread its promise: one tree, one commitment.'),
 [(('Hòn đảo ở phía cuối chân trời Hội An','The island on Hội An’s horizon'),[
   ('Đứng ở biển Cửa Đại ngày trời trong, bạn sẽ thấy nó: một vệt xanh nằm im giữa biển. Cù Lao Chàm che gió cho phố cổ từ rất lâu, trước khi có ai nghĩ tới việc cảm ơn.','On a clear day at Cửa Đại beach you can see it: a still blue line on the sea. Cù Lao Chàm sheltered the old town from the wind long before anyone thought to thank it.'),
   dict(luoi=[('clc-rung.jpg',('Rừng và đá ven biển Cù Lao Chàm','Forest and rocks on the Cù Lao Chàm shore')),('clc-bien.jpg',('Bãi biển và thuyền cá dưới chân núi','Beach and fishing boats below the hills'))])]),
  (('Một tỷ này không phải để tiêu','A billion that is not for spending'),[
   ('1 Tỷ Xanh là chiến dịch của Tập đoàn Đạt Phương và Ban quản lý Khu dự trữ sinh quyển thế giới Cù Lao Chàm, Hội An. Một tỷ đồng tiền cây giống, cho giai đoạn 2026 đến 2030.','1 Tỷ Xanh is a campaign by Đạt Phương Group and the management board of the Cù Lao Chàm, Hội An World Biosphere Reserve: one billion đồng of saplings for 2026 to 2030.'),
   dict(so=[('500',('cây mù u và bàng vuông đầu tiên, trồng ngày 9/9/2026','first native trees, planted on 9/9/2026')),('25.000',('cây là mục tiêu ít nhất tới năm 2030','trees is the minimum goal by 2030')),('1',('tỷ đồng cây giống','billion đồng of saplings'))]),
   ('Chúng tôi là người bán nhà. Nói về cây nghe có vẻ lạc đề. Nhưng thử nghĩ xem, ai muốn mua một căn nhà ở nơi không còn bóng mát?','We sell homes. Talking about trees may sound off topic. But who would want a home in a place with no shade left?')]),
  (('Người trồng cây nghĩ tới ai?','Who does a tree planter think of?'),[
   ('Cây mù u lớn chậm. Người đặt nó xuống đất hôm nay có lẽ sẽ già trước khi nó thành bóng mát. Vậy mà họ vẫn đào hố, vẫn tưới, vẫn phủi đất trên tay rồi cười.','The mù u tree grows slowly. Whoever plants it today may be old before it gives shade. Still they dig, water, brush the soil from their hands and smile.'),
   ('Bố mẹ mình cũng từng làm những việc như thế. Chỉ là lúc đó mình chưa hiểu.','Our parents did things like that too. We just did not understand at the time.'),
   dict(trich=('Hãy gửi bài này cho người đã trồng cái cây mà hôm nay bạn đang ngồi dưới bóng.','Send this to the person who planted the tree whose shade you are sitting in today.'))])],
 [(('1 Tỷ Xanh là chiến dịch gì?','What is the 1 Tỷ Xanh campaign?'),('Chiến dịch trồng cây và phục hồi hệ sinh thái Cù Lao Chàm, Hội An của Tập đoàn Đạt Phương và Ban quản lý khu dự trữ sinh quyển, công bố ngày 17/6/2026.','A tree-planting and restoration campaign for Cù Lao Chàm, Hội An by Đạt Phương Group and the biosphere reserve board, launched on 17/6/2026.'))]),
b('play-the-balance-pickleball-hoi-an','24/05/2026','ptb-san-dau',('Sân đấu và lễ trao giải Play the Balance tại Casamia Balanca Hội An','Court and prize-giving at Play the Balance, Casamia Balanca Hội An'),
 ('Tiếng bóng nảy trên sân mới và những người chưa kịp biết tên','The sound of a ball on a new court, and people not yet introduced'),
 ('Tháng 5/2026, giải pickleball Play the Balance khai trương cụm sân ở Casamia Balanca, Hội An. Người ta tới để thi đấu, rồi ở lại để làm quen.','In May 2026 the Play the Balance pickleball tournament opened the courts at Casamia Balanca, Hội An. People came to compete and stayed to get to know each other.'),
 [(('Không cần chung tiếng nói','No shared language needed'),[
   ('Cốp. Cốp. Cốp. Tiếng bóng nhựa nảy trên mặt sân nghe rất vui tai. Bên này lưới là một anh người Hội An, bên kia là một vị khách mới tới từ xa. Không ai kịp hỏi tên nhau, chỉ kịp gật đầu rồi giao bóng.','Pock. Pock. Pock. A plastic ball on a court makes a cheerful sound. On one side a Hội An local, on the other a visitor from far away. No time for names, just a nod and a serve.'),
   ('Đánh hỏng, cả hai cùng cười. Hóa ra tiếng cười thì ở đâu cũng giống nhau.','A missed shot, and both laugh. It turns out laughter sounds the same everywhere.')]),
  (('Những người đứng ngoài đường biên','Those outside the lines'),[
   ('Quanh sân có người cầm chai nước, có người giữ hộ chiếc túi, có đứa nhỏ nhón chân nhìn qua hàng rào. Họ không có tên trong bảng đấu. Nhưng thiếu họ, một trận thắng nghe rất trống.','Around the court someone holds a water bottle, someone minds a bag, a child stands on tiptoe at the fence. Their names are not on the draw. Without them, a win sounds very empty.')]),
  (('Khi đèn sân tắt','When the court lights go off'),[
   ('Cúp đã trao, hoa đã tặng, nhạc đã dừng. Nhiều người vẫn ngồi lại. Có người xin số điện thoại, có người hẹn: cuối tuần sau nhé.','Cups handed out, flowers given, music off. Many still sat there. Some swapped numbers, some made plans: same time next weekend.'),
   ('Một khu ở thành nơi để sống bắt đầu từ những câu hẹn như vậy.','A development becomes a place to live from promises like that.'),
   dict(trich=('Bạn còn nhớ lần cuối rủ ai đó ra sân không? Gửi họ bài này, kèm một câu: cuối tuần này nhé.','Remember the last time you asked someone out to play? Send them this and add: this weekend?'))])],
 [(('Play the Balance tổ chức ở đâu?','Where was Play the Balance held?'),('Tại cụm sân pickleball trong khu Casamia Balanca, Hội An, tháng 5/2026.','At the pickleball courts within Casamia Balanca, Hội An, in May 2026.'))]),
b('khai-xuan-binh-ngo-tatiland','26/02/2026','kx-doi',('Đội ngũ Tatiland khai xuân Bính Ngọ 2026 trước văn phòng','The Tatiland team opening the Year of the Horse 2026 outside the office'),
 ('Tiếng trống lân đánh thức một con phố','The lion drum that woke a street'),
 ('Sáng khai xuân Bính Ngọ 2026, trống lân vang lên trước văn phòng Tatiland. Có người vừa xuống xe từ quê lên, áo còn thơm mùi nhà.','On the opening morning of 2026, lion drums sounded outside the Tatiland office. Some had just stepped off the bus from home, their shirts still smelling of it.'),
 [(('Ngày đầu tiên quay lại','The first day back'),[
   ('Trong cốp xe ai đó còn bó rau mẹ gói, mấy đòn bánh tét, một chai mắm. Sáng nay mặc vest, mà lòng vẫn còn ở hiên nhà.','In someone’s boot there is still a bundle of greens from their mother, some rice cakes, a bottle of fish sauce. This morning they wear a suit, but their heart is still on the porch.'),
   ('Rồi tiếng trống nổi lên. Tùng. Tùng. Cả con phố Nguyễn Phước Lan mở cửa ngó ra.','Then the drum begins. Boom. Boom. All along Nguyễn Phước Lan street, doors open.'),
   dict(luoi=[('kx-lan.jpg',('Lân sư trước Sàn giao dịch bất động sản Tatiland','Lion dance outside the Tatiland office')),('kx-san.jpg',('Cả công ty đứng xem múa lân đầu năm','The whole company watching the lion dance'))])]),
  (('Phong bao mỏng, lời chúc dày','A thin envelope, a full wish'),[
   ('Lì xì trao tay, ai cũng cầm bằng hai tay. Trong đó bao nhiêu không quan trọng lắm. Quan trọng là có một người nhìn thẳng vào mắt mình và nói: năm nay cố lên nhé.','Red envelopes are passed, and everyone takes theirs with both hands. How much is inside hardly matters. What matters is someone looking you in the eye and saying: do well this year.'),
   ('Người lớn rồi, ít ai còn được lì xì. Nên có người gấp chiếc phong bao lại, cất vào ví, để cả năm.','Adults seldom get envelopes any more. So some fold theirs, slip it into a wallet, and keep it all year.')]),
  (('Khi tiếng trống dừng','When the drum stops'),[
   ('Lân về, xác giấy còn trên sân. Mọi người vào bàn, mở máy, gọi cuộc điện thoại đầu tiên của năm. Không phải để bán. Để hỏi: Tết nhà mình vui không anh?','The lions leave and paper scraps stay on the ground. People sit down, open their laptops and make the first call of the year. Not to sell. To ask: did your family have a good Tết?'),
   dict(trich=('Có một người bạn chưa kịp chúc Tết. Vẫn chưa muộn đâu. Gọi đi.','There is someone you never wished a happy new year. It is not too late. Call.'))])],
 [(('Tatiland khai xuân năm 2026 ở đâu?','Where did Tatiland open the 2026 year?'),('Tại văn phòng 23 - 25 Nguyễn Phước Lan, Đà Nẵng, trong tháng 02/2026.','At the office, 23 - 25 Nguyễn Phước Lan, Da Nang, in February 2026.'))]),
b('champions-cup-2026-tatiland','07/02/2026','cup-chung-ta',('Đội cổ vũ và cầu thủ Tatiland ở Champions Cup 2026','Tatiland players and supporters at Champions Cup 2026'),
 ('Không có cái “tôi”, chỉ có “chúng ta” và một chiếc áo ướt mồ hôi','No “me”, only “us”, and a shirt soaked in sweat'),
 ('Ngày 07/02/2026, các đội của Tatiland ra sân ở Champions Cup. Sếp hay nhân viên mới, vào sân ai cũng chỉ còn lại số áo.','On 07/02/2026 the Tatiland teams took the field for the Champions Cup. Director or newcomer, on the pitch everyone is just a shirt number.'),
 [(('Trước giờ bóng lăn','Before kick-off'),[
   dict(hinh='cup-ra-san.jpg',n=('Hai đội xếp hàng trước trận, Champions Cup 2026','The two teams line up, Champions Cup 2026')),
   ('Hai hàng áo đứng cạnh nhau, giữa là trọng tài. Người vài hôm trước còn ngồi đối diện trong phòng họp, giờ kẻ xanh người đỏ. Bắt tay một cái, rồi tạm thôi làm đồng nghiệp.','Two rows of shirts with a referee between them. People who sat across a meeting table days ago now wear green and red. One handshake, and for a while they stop being colleagues.')]),
  (('Người ngã được kéo dậy bởi đội bên kia','The fallen were helped up by the other side'),[
   ('Có pha tranh bóng hơi mạnh. Người ngã nằm ôm chân, sân im đi một nhịp. Bàn tay đầu tiên chìa ra lại mặc áo khác màu.','A tackle goes in a little hard. Someone is down holding a leg, and the pitch falls silent. The first hand held out wears the other colour.'),
   dict(luoi=[('cup-xanh.jpg',('Đội áo xanh, có cả chị em ra sân','The green team, women included')),('cup-san.jpg',('Sân bóng ngày 07/02/2026 tại Đà Nẵng','The pitch in Da Nang, 07/02/2026'))]),
   ('Ngoài đường biên, chị em hát tới khản giọng. Có người chẳng hiểu luật việt vị là gì. Chỉ biết cứ đội mình có bóng là hét.','On the touchline, voices go hoarse. Some have no idea what offside means. They only know to shout when their side has the ball.')]),
  (('Tỷ số rồi ai cũng quên','Everyone forgets the score'),[
   ('Hỏi lại bây giờ, nhiều người không nhớ trận đó thắng mấy bàn. Nhưng họ nhớ ai đã chạy từ đầu sân về cuối sân để cứu một bóng, dù chân đã chuột rút.','Ask today and many cannot recall how many goals won it. They do remember who ran the whole pitch to save one ball with a cramped leg.'),
   ('Đi làm cũng vậy thôi. Hợp đồng rồi sẽ nối tiếp hợp đồng. Còn lại là người đã chạy về đỡ cho mình.','Work is the same. One contract follows another. What stays is the person who ran back to cover for you.'),
   dict(trich=('Gắn tên người từng chạy về đỡ cho bạn vào bài này. Họ xứng đáng được biết.','Tag the person who once ran back to cover for you. They deserve to know.'))])],
 [(('Champions Cup 2026 của Tatiland diễn ra khi nào?','When was Tatiland’s Champions Cup 2026?'),('Ngày 07/02/2026 tại Đà Nẵng.','On 07/02/2026 in Da Nang.'))]),
b('hanh-trinh-tro-ve-coi-nguon-2026','31/01/2026','vn-ho-nuoc',('Ngôi chùa bên hồ nước dưới chân núi đá, trong hành trình đầu năm 2026','A temple by the water below rock hills, on the early 2026 journey'),
 ('Trước khi đi xa, chúng tôi quay về','Before going far, we went back'),
 ('Cuối tháng 01/2026, cả đội Tatiland cùng đi một chuyến về nguồn. Không bàn doanh số. Chỉ đứng yên, chắp tay, và nhớ mình đã bắt đầu từ đâu.','At the end of January 2026 the whole Tatiland team travelled back to its roots. No talk of sales. Just standing still, hands together, remembering where it all began.'),
 [(('Một buổi sáng không ai nhìn điện thoại','A morning when nobody looked at a phone'),[
   dict(hinh='vn-chap-tay.jpg',n=('Cả đội Tatiland xếp hàng trong sân chùa','The Tatiland team lined up in the temple courtyard')),
   ('Nghề này điện thoại reo suốt. Vậy mà sáng ấy, hơn trăm người đứng trong sân chùa, không một tiếng chuông. Chỉ có gió đi qua hàng đèn lồng đỏ.','In this trade the phone never stops. Yet that morning more than a hundred people stood in a temple courtyard without a single ring. Only wind moving through red lanterns.')]),
  (('Mỗi người cầu một điều nhỏ','Everyone wished for something small'),[
   dict(hinh='vn-li-xi.jpg',n=('Bao lì xì vàng giơ cao trong sân chùa','Golden envelopes held high in the courtyard')),
   ('Không ai kể mình đã cầu gì. Nhưng nhìn những bàn tay chắp lại, bạn đoán được. Mẹ khỏe lại. Con ngoan. Năm nay đỡ chật vật hơn năm ngoái.','Nobody told what they wished for. Looking at the folded hands, you could guess. Let mother get well. Let the child be good. Let this year be gentler than the last.'),
   ('Những điều ước của người lớn thường rất ngắn, và hiếm khi dành cho chính mình.','Grown-up wishes are usually short, and seldom for oneself.')]),
  (('Về để đi tiếp','Going back to go on'),[
   dict(hinh='vn-hang.jpg',n=('Hàng dài áo trắng bên công viên tượng đá','A long line of white shirts beside the stone garden')),
   ('Có người mới vào nghề vài tháng, có người đã ở đây từ những ngày văn phòng chỉ có mấy chiếc bàn. Đứng chung một hàng, mặc chung một chiếc áo, tự nhiên thấy năm mới không đáng sợ nữa.','Some joined months ago. Some have been here since the office was a few desks. Standing in one line, in the same shirt, the new year stopped looking frightening.'),
   dict(trich=('Nếu hôm nay bạn thấy mệt và không nhớ vì sao mình bắt đầu, có lẽ đã tới lúc về nhà một chuyến.','If you are tired today and cannot remember why you started, perhaps it is time to go home for a visit.'))])],
 [(('Hành trình về nguồn 2026 của Tatiland diễn ra khi nào?','When was Tatiland’s 2026 journey?'),('Cuối tháng 01/2026, trước Tết Bính Ngọ.','At the end of January 2026, before the Year of the Horse.'))]),
]
