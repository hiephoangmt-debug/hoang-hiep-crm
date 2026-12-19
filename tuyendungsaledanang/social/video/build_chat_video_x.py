"""25 video tin nhắn không giọng thay bài lướt ảnh trên TikTok. Chạy: python3 build_chat_video_x.py [id ...] -> out/<id>.mp4"""
import os, sys
import build_chat_video as B
_page = B.page
B.page = lambda v: _page(v).replace('Link ứng tuyển ở bình luận 👇', 'Link ứng tuyển ở bio 👆')
X = [
 ('x01', 'Khách hỏi: gần trường không em? 🏫', 'Chị Khách Có Con Nhỏ', '👩', [
   ('L', 'Căn này gần trường không em'),
   ('R', 'Dạ gần lắm chị, 5 phút thôi ạ'),
   ('L', '5 phút đi bộ hả em'),
   ('R', 'Dạ…'),
   ('L', 'Hay 5 phút chạy xe'),
   ('P', 'Dạ tùy chị đi bằng gì ạ 🙂')], 'Sale linh hoạt nhất Đà Nẵng :))'),
 ('x02', 'Ngủ quên vì đêm qua chat khách 😴', 'Mẹ ❤️', '👩', [
   ('L', 'Con dậy chưa, 5 cái báo thức kêu rồi đó'),
   ('R', 'Con dậy rồi mẹ'),
   ('L', 'Dậy gì, nãy mẹ nghe con nói mớ'),
   ('R', 'Con nói gì vậy mẹ'),
   ('PL', '"Dạ anh ơi căn này view đẹp lắm ạ" 🙂')], 'Ngủ cũng không quên chốt sale :))'),
 ('x03', '"Họp nhanh 15 phút thôi" 🙂', 'Trưởng Phòng', '🧑‍💼', [
   ('L', 'Cả phòng họp nhanh 15 phút nha'),
   ('R', 'Dạ em vào liền'),
   ('R', '1 tiếng rồi anh ơi, khách em đang đợi'),
   ('L', 'Sắp xong rồi, còn 1 ý'),
   ('L', 'Ý cuối: mình phải tôn trọng thời gian của khách'),
   ('I', 'Dạ khách em đi về rồi anh 🥲')], '15 phút của sếp = 1 tiếng 20 :))'),
 ('x04', 'Gọi 100 cuộc, cuối cùng có người nghe máy 📞', 'Mẹ ❤️', '👩', [
   ('R', 'Alo anh ơi em gọi từ dự án ven biển ạ'),
   ('L', 'Ủa con hả'),
   ('R', 'Mẹ ơi con bấm nhầm 😭'),
   ('L', 'Gọi cả ngày chưa ai nghe à con'),
   ('R', '99 cuộc rồi mẹ'),
   ('PL', 'Thôi giới thiệu căn đó cho mẹ nghe đi, mẹ nghe hết 🥹')], 'Khách đầu tiên luôn là mẹ :))'),
 ('x05', '23h khách nhắn: "em ngủ chưa?" 😳', 'Anh Khách VIP', '💎', [
   ('L', 'Em ngủ chưa'),
   ('R', 'Dạ chưa anh! Em gửi anh bảng giá mới nhất ạ'),
   ('R', 'Em gửi luôn chính sách, tiến độ, pháp lý ạ'),
   ('L', '…'),
   ('PL', 'Xin lỗi em, anh nhắn nhầm, tin đó cho vợ anh 🙂')], 'Sale chưa bao giờ ngủ thật :))'),
 ('x06', 'Livestream bán nhà 2 tiếng 📱', 'Mẹ ❤️', '👩', [
   ('L', 'Con ơi mẹ xem live của con nãy giờ'),
   ('R', 'Ủa mẹ là người xem duy nhất hả'),
   ('L', 'Ừ, mẹ còn thả 300 tim'),
   ('R', 'Mẹ ơi 😭'),
   ('PL', 'Mẹ bình luận "chốt" rồi đó, con xem đi 🥹')], 'Fan cứng nhất của sale :))'),
 ('x07', 'Ngày đầu đi làm sale 📚', 'Trưởng Nhóm', '🧑‍🏫', [
   ('L', 'Hôm nay em học thuộc bảng giá nha'),
   ('R', 'Dạ em thuộc rồi anh!'),
   ('L', 'Giỏi vậy, 300 căn luôn hả'),
   ('R', '300 căn ạ?'),
   ('P', 'Dạ em mới thuộc trang 1 thôi 🥲')], 'Từ từ thôi, có người kèm mà :))'),
 ('x08', 'Khách hỏi phong thủy… phòng trọ 🧭', 'Bạn Thân', '🧑', [
   ('L', 'Mày làm BĐS mà, coi giùm tao hướng giường'),
   ('R', 'Ok để tao mở 3 app phong thủy'),
   ('R', 'Giường quay hướng Đông là tốt nhất'),
   ('L', 'Phòng trọ tao 9 mét vuông'),
   ('P', 'Vậy kê sao vừa thì kê 🙂')], 'Tư vấn hết mình, kể cả phòng trọ :))'),
 ('x09', 'Buổi học đầu của sale mới 📝', 'Lớp Đào Tạo Sale 🎓', '👥', [
   ('L', 'Thầy|Vì sao các em chọn làm sale BĐS?'),
   ('L', 'Lan|Dạ vì em thích kết nối con người'),
   ('L', 'Minh|Dạ vì em muốn phát triển bản thân'),
   ('L', 'Thầy|Còn em?'),
   ('P', 'Dạ vì em muốn có tiền mua nhà ạ 🙂')], 'Câu trả lời thật thà nhất lớp :))'),
 ('x10', 'Gửi định vị cho khách 📍', 'Anh Khách Xem Nhà', '🏠', [
   ('R', 'Em gửi định vị dự án cho anh nha'),
   ('L', 'Anh tới rồi, đẹp quá em'),
   ('R', 'Ủa em đứng ở cổng mà không thấy anh'),
   ('L', 'Anh đang ở dự án bên kia đường'),
   ('PL', 'Anh cọc bên đó luôn rồi, cảm ơn em nha 🙂')], 'Gửi định vị cũng phải kèm người :))'),
 ('x11', 'Khách lưu tên sale là gì? 📒', 'Vợ Anh Khách', '👩', [
   ('L', 'Em ơi chồng chị lưu số em là "Sale Dạ Anh"'),
   ('R', 'Dạ hihi'),
   ('L', 'Còn lưu thêm 1 số nữa là "Sale Dạ Anh 2"'),
   ('R', 'Dạ đó là số thứ 2 của em ạ'),
   ('PL', 'Còn "Sale Dạ Anh 3" thì sao em? 🙂')], 'Tên trong danh bạ nói lên tất cả :))'),
 ('x12', 'Mẹ: con bán cho mẹ 1 căn đi 🏠', 'Mẹ ❤️', '👩', [
   ('L', 'Con bán cho mẹ 1 căn đi'),
   ('R', 'Thật hả mẹ!! Mẹ muốn căn mấy phòng ngủ'),
   ('L', 'Căn nào cũng được'),
   ('R', 'Con gửi bảng giá liền nha mẹ'),
   ('PL', 'Bán cho mẹ để mẹ nói với hàng xóm con bán được căn rồi 🙂')], 'Mẹ chỉ muốn con vui :))'),
 ('x13', 'Khách hỏi giá chót 💸', 'Anh Khách Hỏi Giá', '💎', [
   ('L', 'Giá chót là bao nhiêu em'),
   ('R', 'Dạ đây là giá chót rồi anh'),
   ('L', 'Chót nữa được không'),
   ('R', 'Dạ chót rồi ạ'),
   ('L', 'Chót nữa nữa thì sao'),
   ('I', 'Dạ chót nữa nữa là em tặng luôn cái chìa khóa ạ 🥲')], 'Khách nào cũng có giá "chót nữa" :))'),
 ('x14', 'Đi Bà Nà, cấm nói chuyện công việc 🚠', 'Nhóm Đi Chơi 🎒', '👥', [
   ('L', 'Hà|Đi chơi nha, ai nói chuyện công việc phạt 100k'),
   ('L', 'Huy|Ok chốt'),
   ('L', 'Hà|Ủa Tú đâu rồi'),
   ('L', 'Huy|Nó ở cabin cáp treo phía sau, đang tư vấn cho 2 anh chị đi chung'),
   ('P', 'Phạt tao đi, khách hẹn thứ 7 xem nhà rồi 😎')], 'Đi đâu cũng gặp khách :))'),
 ('x15', 'Khách: "anh chuyển cọc rồi nha em" 🧋', 'Anh Khách', '🏠', [
   ('L', 'Anh chuyển cọc rồi nha em'),
   ('R', 'Dạ em cảm ơn anh!!'),
   ('R', 'Em vừa bao cả phòng trà sữa ăn mừng ạ'),
   ('R', 'Ủa anh ơi em chưa thấy tiền về ạ'),
   ('PL', 'Anh mới chuyển… trong đầu thôi, mai anh chuyển thật 🙂')], 'Đừng bao trà sữa sớm :))'),
 ('x16', 'Phát tờ rơi giữa trưa 🥵', 'Trưởng Nhóm', '🧑‍🏫', [
   ('L', 'Phát tờ rơi sao rồi em'),
   ('R', 'Dạ người ta nhận nhiệt tình lắm anh'),
   ('L', 'Giỏi vậy'),
   ('R', 'Trời 38 độ nên ai cũng lấy'),
   ('P', 'Lấy để làm quạt ạ 🥲')], 'Tờ rơi đa năng :))'),
 ('x17', 'Đi xem nhà mẫu với khách 🏠', 'Chị Khách', '👩', [
   ('L', 'Nhà mẫu đẹp quá em ơi'),
   ('R', 'Dạ căn thật cũng y vậy luôn chị'),
   ('L', 'Chị lấy đúng căn này được không'),
   ('R', 'Dạ đây là nhà mẫu ạ'),
   ('PL', 'Vậy chị mua nhà mẫu, kèm luôn cái sofa 🙂')], 'Mê quá thì mua luôn nhà mẫu :))'),
 ('x18', 'Bữa trưa của sale 🍱', 'Đồng Nghiệp', '🧑', [
   ('L', 'Ăn trưa chưa mày'),
   ('R', 'Ăn rồi, hiệp 1 lúc 11h'),
   ('L', 'Hiệp 1?'),
   ('R', 'Hiệp 2 lúc 1h sau khi dẫn khách, hiệp 3 lúc 3h'),
   ('P', 'Hộp cơm vẫn là hộp đó 🥲')], 'Cơm của sale ăn theo hiệp :))'),
 ('x19', 'Thầy nói năm nay gặp quý nhân 🔮', 'Thầy Bói', '🧙', [
   ('L', 'Năm nay con gặp quý nhân'),
   ('R', 'Dạ quý nhân là ai thầy'),
   ('L', 'Là người hỏi con căn hộ 2 phòng ngủ tuần sau'),
   ('R', 'Sao thầy biết hay vậy'),
   ('PL', 'Vì là thầy, con bớt cho thầy 10% nha 🙂')], 'Quý nhân cũng biết trả giá :))'),
 ('x20', 'Sếp nhắn: "mai đi sớm nha em" ⏰', 'Trưởng Phòng', '🧑‍💼', [
   ('L', 'Mai đi sớm nha em, có khách'),
   ('R', 'Dạ mấy giờ anh'),
   ('L', '6h'),
   ('R', '6h sáng ạ?'),
   ('PL', 'Khách đi tập thể dục xong ghé xem, anh đi cùng em 💪')], 'Khách dậy sớm, sếp dậy sớm hơn :))'),
 ('x21', 'Chỉ đường cho khách 🗺️', 'Anh Khách', '🧑', [
   ('L', 'Từ chỗ anh tới dự án bao xa em'),
   ('R', 'Dạ 15 phút thôi anh, em vẽ bản đồ cho anh nè'),
   ('R', 'Anh đi thẳng, qua cầu Rồng, quẹo phải'),
   ('L', 'Anh đang ở Hà Nội'),
   ('P', 'Dạ… 15 phút bay thêm 1 tiếng ạ 🙂')], 'Chỉ đường xa nhất của sale :))'),
 ('x22', 'Khách xem 9 căn trong 1 ngày 🚶', 'Anh Khách Kỹ Tính', '🧐', [
   ('L', 'Xem hết 9 căn rồi, anh chốt căn số 1'),
   ('R', 'Dạ đi 15.000 bước mới quay lại căn đầu ạ 🥲'),
   ('L', 'Ừ, căn đầu là đẹp nhất'),
   ('R', 'Dạ em lên hợp đồng nha anh'),
   ('PL', 'Mai em dẫn vợ anh xem lại 9 căn từ đầu nha 🙂')], 'Sale BĐS khỏi cần đi gym :))'),
 ('x23', 'Deal cuối tháng 🎉', 'Trưởng Phòng', '🧑‍💼', [
   ('L', 'Ngày 25: tháng này em bao nhiêu deal'),
   ('R', 'Dạ chắc 3 anh, tự tin!'),
   ('L', 'Ngày 29: sao rồi em'),
   ('R', 'Dạ… 0 anh 🥲'),
   ('L', '23h59 ngày 30?'),
   ('P', 'Dạ khách vừa chuyển cọc anh ơiiii 😭')], 'Tự tin, tự kỷ, rồi tự hào :))'),
 ('x24', 'Sinh nhật của sale 🎂', 'Nhóm Bạn Thân 🎉', '👥', [
   ('L', 'Linh|Thổi nến đi, ước gì nè'),
   ('L', 'Nam|Ước có người yêu đúng không'),
   ('L', 'Linh|Hay ước đi du lịch'),
   ('L', 'Nam|Nói đi mà'),
   ('P', 'Tao ước khách hôm qua cọc 🙂')], 'Điều ước của sale :))'),
 ('x25', 'Giao thừa của sale 🎆', 'Anh Khách Suy Nghĩ', '🤔', [
   ('L', 'Chúc mừng năm mới em nha'),
   ('R', 'Dạ em chúc anh năm mới an khang ạ!'),
   ('R', 'Năm mới anh quyết căn đó chưa anh 🥹'),
   ('L', 'Anh vẫn đang suy nghĩ thêm'),
   ('PL', 'Năm mới anh suy nghĩ tiếp nha em 🎆')], 'Chúc cả nhà năm mới khách nào cũng quyết nhanh :))'),
]
if __name__ == '__main__':
    outdir = os.path.join(B.HERE, 'out'); os.makedirs(outdir, exist_ok=True)
    want = sys.argv[1:]
    for v in X:
        if not want or v[0] in want: print(*B.build(v, outdir))
