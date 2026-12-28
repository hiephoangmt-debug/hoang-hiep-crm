# Chien dich livestream FourS F2, tuan 1 (28/12/2026). So lieu theo thong bao cua Tatiland.
def _d(T,k):
    if isinstance(k,tuple): return T(*k)
    if 'trich' in k: return dict(trich=T(*k['trich']))
    if 'hinh' in k: return dict(hinh=k['hinh'],n=T(*k['n']))
    if 'so' in k: return dict(so=[(a if isinstance(a,str) else T(*a),T(*b)) for a,b in k['so']])
B=[
 (('Chiếc đèn bật lên, tim đập nhanh hơn','The light comes on, the heart beats faster'),[
  ('Ai từng nói trước điện thoại quay trực tiếp đều nhớ mấy giây đầu tiên. Màn hình hiện mặt mình. Con số người xem còn đứng ở hàng đơn vị. Câu mở đầu đã tập mười lần, tự nhiên bay đâu mất.','Anyone who has gone live on a phone remembers the first few seconds. Your own face on the screen. The viewer count still in single digits. The opening line you practised ten times has vanished.'),
  ('Rồi có một trái tim bay lên ở góc màn hình. Có người đã vào. Có người đang nghe. Bạn hít một hơi, và bắt đầu kể về tòa F2.','Then a little heart floats up the corner. Someone has joined. Someone is listening. You take a breath and begin to talk about tower F2.'),
  ('Tuần đầu của chiến dịch livestream FourS Tower trên trang Tatiland, Khối TATI Collection đã đi qua những giây ấy cùng nhau.','In the first week of the FourS Tower livestream campaign on Tatiland’s page, the TATI Collection division went through those seconds together.')]),
 (('Khối TATI Collection đứng đầu tuần 1','TATI Collection finishes first in week 1'),[
  dict(so=[(('6.100','6,100'),('lượt xem trong phiên livestream','views during the livestream')),('837',('lượt thích','likes')),('318',('bình luận','comments')),('232',('lượt chia sẻ','shares'))]),
  ('Ngày 28/12/2026, giữa sảnh văn phòng, cái tên TATI Collection hiện lên màn hình. Một bó hoa hướng dương, một chiếc phong bì trắng, ba người đứng sát vào nhau.','On 28/12/2026, in the office lobby, the name TATI Collection came up on the screen. A bunch of sunflowers, a white envelope, three people standing close together.'),
  dict(hinh='vh3-live-f2-ca-ba.jpg',n=('Trao thưởng tuần 1 tại sảnh Tatiland, ngày 28/12/2026, ảnh đã chỉnh màu','The week 1 award in the Tatiland lobby, 28/12/2026, photo colour corrected')),
  ('Trong bốn con số ấy, có lẽ 318 bình luận là con số ấm nhất. Thả tim chỉ mất một giây. Còn để gõ một câu hỏi, người ta phải dừng tay, nghĩ, và tin rằng ở đầu bên kia có người sẽ trả lời mình.','Of the four figures, perhaps the 318 comments are the warmest. A heart takes a second. To type a question, people have to stop, think, and trust that someone on the other side will answer.')]),
 (('Người đứng sau chiếc điện thoại','The people behind the phone'),[
  ('Khung hình chỉ vừa một hai người. Phía sau luôn có nhiều hơn thế. Có người canh ánh sáng. Có người ngồi đọc bình luận, chép vội câu hỏi ra giấy rồi giơ lên. Có người đứng ngoài cửa, ra dấu cho cả hành lang nói nhỏ lại.','The frame has room for one or two. There are always more behind it. Someone watches the light. Someone reads the comments, scribbles a question on paper and holds it up. Someone stands at the door, signalling the corridor to keep quiet.'),
  ('Người xem không biết tên họ. Nhưng một phiên live trôi chảy chính là lời giới thiệu của họ.','Viewers do not know their names. A livestream that runs smoothly is how they introduce themselves.'),
  dict(hinh='vh3-live-f2-bang-vinh-danh.jpg',n=('Bảng vinh danh Khối TATI Collection, phiên live F2 FourS Tower tuần 1','The honour board for TATI Collection, FourS Tower F2 livestream, week 1')),
  ('Phong bì rồi sẽ mở ra, hoa rồi sẽ héo. Chuyện ở lại là mình đã cùng nhau làm được một việc khó, và ai cũng có phần trong đó.','The envelope will be opened and the flowers will fade. What stays is that we did something hard together, and everyone had a part in it.')]),
 (('Vì sao người bán nhà nên học livestream?','Why should people who sell homes learn to go live?'),[
  ('Có những người muốn hỏi về một căn nhà mà ngại gọi điện. Họ sợ làm phiền, sợ bị gọi lại nhiều lần, sợ câu mình hỏi nghe ngớ ngẩn. Buổi tối, con ngủ rồi, họ mở điện thoại lên, để tiếng nhỏ, ngồi xem một mình.','Some people want to ask about a home but hesitate to call. They worry about being a bother, about getting called back again and again, about sounding foolish. At night, once the children are asleep, they open their phone, turn the sound down and watch alone.'),
  ('Livestream là cánh cửa mở sẵn cho những người như thế. Vào lúc nào cũng được, ra lúc nào cũng được, không ai hỏi vì sao.','A livestream is a door left open for them. They can come in at any time, leave at any time, and nobody asks why.'),
  ('Vì vậy người đứng trước máy không cần nói hay. Cần nói thật, nói chậm, và khi chưa chắc thì nhận rằng mình sẽ kiểm tra lại. Người xem im lặng ở đầu bên kia nghe ra hết.','So the person in front of the camera need not be eloquent. They need to be honest, to speak slowly, and to admit when something has to be checked. The quiet viewers on the other side can tell.')]),
 (('Mới là tuần đầu tiên','It is only the first week'),[
  ('Dẫn đầu tuần 1 là một niềm vui, và cũng là một lời nhắc. Tuần sau, con số người xem lại bắt đầu từ hàng đơn vị. Đèn lại bật. Tim lại đập nhanh.','Leading in week 1 is a joy, and also a reminder. Next week the viewer count starts again from single digits. The light comes on. The heart beats faster.'),
  ('Cảm ơn những người đã ngồi lại xem, đã hỏi, đã chia sẻ. Nếu một tối nào đó bạn vào mà chưa biết hỏi gì, cứ gửi một lời chào. Sẽ có người đọc tên bạn lên.','Thank you to everyone who stayed, asked and shared. If you join one evening and do not know what to ask, just say hello. Someone will read your name aloud.'),
  dict(trich=('Phía sau mỗi con số người xem là một người đang tìm nhà.','Behind every number in the viewer count is someone looking for a home.'))])]
Q=[(('Chiến dịch livestream FourS Tower F2 xem ở đâu?','Where can I watch the FourS Tower F2 livestreams?'),('Trên trang Facebook chính thức của Tatiland. Bạn muốn xem lại nội dung về tòa F2 thì nhắn Zalo 0904 567 009.','On Tatiland’s official Facebook page. To catch up on tower F2, message Zalo 0904 567 009.')),
   (('Khối TATI Collection đạt kết quả gì trong tuần 1?','What did TATI Collection achieve in week 1?'),('Đứng đầu tuần, với khoảng 6.100 lượt xem, 837 lượt thích, 318 bình luận và 232 lượt chia sẻ.','First place for the week, with about 6,100 views, 837 likes, 318 comments and 232 shares.'))]
def gan(VH,T):
    VH.insert(0,dict(s='livestream-fours-tower-f2-tuan-1',ng='28/12/2026',dgv='28/12/2026',a='vh3-live-f2-tuan-1',alt=T('Khối TATI Collection nhận thưởng tuần 1 chiến dịch livestream FourS Tower F2, ngày 28/12/2026','TATI Collection receives the week 1 award in the FourS Tower F2 livestream campaign, 28/12/2026'),
     t=T('Khi đèn livestream bật lên, có người đang chờ nghe mình nói','When the livestream light comes on, someone is waiting to listen'),
     m=T('Khối TATI Collection đứng đầu tuần 1 chiến dịch livestream FourS Tower F2. Phía sau 6.100 lượt xem là những người đứng ngoài khung hình.','TATI Collection came first in week 1 of the FourS Tower F2 livestream campaign. Behind 6,100 views stand the people outside the frame.'),
     b=[(T(*h),[_d(T,k) for k in ds]) for h,ds in B],q=[(T(*a),T(*b)) for a,b in Q]))

    T('Đăng bởi TATI Collection ngày 28/12/2026. Các chi tiết đời thường trong bài được viết lại từ nhịp sống chung của đội ngũ, không nói về riêng một ai.','Published by TATI Collection on 28/12/2026. Everyday details in this story are drawn from the shared life of the team and are not about any one person.')
