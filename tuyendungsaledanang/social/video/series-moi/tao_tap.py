"""Tạo kichban.json + thoai.json cho các tập. python3 tao_tap.py"""
import json,os,re
E={
2:dict(ten="Giá chót là bao nhiêu em?",icon="💸🥲",hook="Khách hỏi <span>“giá chót”</span> 5 lần<br>trong 10 phút… 🥲",tiep="Tập 3: Trực dự án ngày Noel 🎄",lat=[8],msgs=[
["TUNG","Có anh khách hỏi giá chót căn 2 phòng ngủ"],["TUNG","Em báo giá rồi. Anh hỏi: chót chưa em?"],["VY","Bình thường. Khách nào chả hỏi 🙂"],
["TUNG","Em nói chót rồi ạ. Anh hỏi: chót thật chưa?"],["TUNG","Lần thứ 5 rồi chị ơi 😵"],["STK","VY|😵‍💫|CHÓT CỦA CHÓT"],
["SEP","Hỏi anh ấy mua để ở hay đầu tư"],["TUNG","Anh ấy nói… anh cũng làm sale 🙂"],
["KH","Anh làm dự án bên kia đường. Bên em còn tuyển không em?"],["STK","SEP|😳|ỦA ALO"],["SEP","Tùng. Gửi anh ấy link ứng tuyển. Hỏi giá chót của… anh ấy luôn"],["VY","Khách chưa mua mà team sắp có thêm người 😂"]]),
3:dict(ten="Trực dự án ngày Noel",icon="🎄🏠",hook="Trực dự án ngày Noel,<br>cả ngày đúng <span>1 vị khách</span> 🎄",tiep="Tập 4: Cuộc gọi thứ 101 📞",lat=[8],msgs=[
["SEP","Noel cả team trực nhà mẫu nha 🎄"],["VY","Noel ai đi xem nhà hả sếp 🥲"],["TUNG","Em đội nón ông già Noel cho vui ạ"],
["TUNG","3 giờ chiều rồi. Chưa có ai 🥲"],["TUNG","Có 1 anh vào rồi!!!"],["TUNG","Anh hỏi… nhà vệ sinh ở đâu"],["STK","VY|🚽|KHÁCH VIP"],
["TUNG","Em dẫn anh đi, tiện giới thiệu luôn căn mẫu"],["KH","Nhà vệ sinh sạch vậy chắc nhà xây cũng kỹ. Mai anh dẫn vợ qua xem căn nha em"],
["STK","SEP|🎁|QUÀ NOEL"],["SEP","Mai ai trực nhà vệ sinh? 😌"],["VY","Em đăng ký lau gương 😂"]]),
4:dict(ten="Cuộc gọi thứ 101",icon="📞😵",hook="Gọi 100 cuộc không ai nghe.<br><span>Cuộc thứ 101</span> mới bất ngờ 📞",tiep="Tập 5: Khách lưu tên em là gì? 😳",lat=[7],msgs=[
["TUNG","Hôm nay em gọi đủ 100 cuộc rồi sếp ơi"],["SEP","Giỏi. Kết quả sao em?"],["TUNG","40 không nghe, 30 anh bận, 29 gửi qua Zalo đi em"],
["VY","Còn 1 cuộc?"],["TUNG","Khách hỏi em bán bảo hiểm hả 🥲"],["STK","VY|📵|100 CUỘC"],
["TUNG","Có người gọi lại em kìa!!!"],["ME","Con ăn cơm chưa? Cô Tư hàng xóm hỏi con bán căn hộ hả, cô đang tìm mua cho con gái"],
["STK","TUNG|😭|MẸ LÀ SỐ 1"],["SEP","Cuộc thứ 101 luôn là cuộc quan trọng nhất 😌"],["VY","Khách VIP đầu tiên của sale luôn là… mẹ 😂"]]),
5:dict(ten="Khách lưu tên em là gì?",icon="📱😳",hook="Lỡ thấy khách lưu tên mình<br>trong danh bạ là… 😳",tiep="Tập 6: Quên chìa khóa căn mẫu 🔑",lat=[9],msgs=[
["TUNG","Nãy khách nhờ em gọi thử máy anh ấy"],["TUNG","Em thấy tên em hiện lên 😳"],["VY","Lưu gì? Kể nhanh"],
["TUNG","“Tùng nhà đất – ĐỪNG BẮT MÁY” 🥲"],["STK","VY|💀|ĐỪNG BẮT MÁY"],["SEP","Bình thường. Tên anh từng là “Ông BĐS phiền”"],
["TUNG","Rồi em dẫn anh đi xem 3 căn, nói thật hết ưu nhược"],["TUNG","Tối anh gửi em tấm hình này 👇"],
["KH","Anh sửa tên em rồi nha: “Tùng – nói thật nhất”. Tuần sau dẫn anh xem tiếp"],["STK","TUNG|🥹|ĐƯỢC ĐỔI TÊN"],["VY","Từ “đừng bắt máy” lên “nói thật nhất” trong 1 buổi 😂"]]),
6:dict(ten="Quên chìa khóa căn mẫu",icon="🔑😱",hook="Dẫn khách tới tận cửa…<br>thì phát hiện <span>quên chìa khóa</span> 🔑",tiep="Tập 7: Học thuộc 40 trang bảng giá 📚",lat=[7],msgs=[
["TUNG","Em tới căn mẫu với khách rồi"],["TUNG","…Chìa khóa em để quên ở văn phòng 😱"],["VY","Chạy về lấy đi, 20 phút"],
["TUNG","Khách đứng chờ ngoài nắng rồi chị ơi 🥲"],["SEP","Bình tĩnh. Mời khách ly nước, anh mang qua"],["STK","VY|🥵|ĐỨNG HÌNH"],
["TUNG","Khách nói: để anh xem cái khóa"],["TUNG","30 giây sau… CỬA MỞ RỒI 😳"],["KH","Anh làm thợ khóa 20 năm. Cửa này xịn đó em. Căn này giá bao nhiêu?"],
["STK","SEP|🔓|MỞ KHÓA DEAL"],["SEP","Lần sau vẫn phải mang chìa khóa nha Tùng 😌"]]),
7:dict(ten="Học thuộc 40 trang bảng giá",icon="📚😵",hook="Thức tới 2 giờ sáng học bảng giá…<br>khách hỏi đúng <span>1 câu</span>",tiep="Tập 8: Giao thừa của sale 🎆",lat=[7],msgs=[
["TUNG","Mai em dẫn khách lớn. Em học thuộc 40 trang bảng giá rồi"],["VY","Hỏi thử: căn góc tầng 12 hướng gì?"],["TUNG","Đông Nam, 2 ban công, view sông 😎"],
["SEP","Ngủ đi em, 2 giờ sáng rồi"],["TUNG","Sáng nay em gặp khách rồi…"],["TUNG","Khách hỏi đúng 1 câu"],["STK","VY|😶|CÂU GÌ"],
["KH","Có chỗ để xe máy không em?"],["STK","TUNG|🛵|NGOÀI GIÁO TRÌNH"],["SEP","Trang 41: chỗ để xe. Mai học tiếp 😌"],["VY","Bảng giá 40 trang thua 1 chỗ để xe 😂"]]),
8:dict(ten="Giao thừa của sale",icon="🎆📱",hook="23:59 khách nhắn:<br><span>“Anh suy nghĩ xong rồi em”</span> 🎆",tiep="Tập 9: Mục tiêu năm mới 🎯",lat=[6],msgs=[
["VY","Chúc mừng năm mới cả nhà 🎉"],["TUNG","Khoan!!! Khách em vừa nhắn 😳"],["TUNG","“Anh suy nghĩ xong rồi em”"],["SEP","Mở đi, nín thở nè 😤"],["STK","VY|🥁|23:59"],
["TUNG","Đang gõ…"],["KH","…Năm sau anh suy nghĩ tiếp nha em. Chúc mừng năm mới!"],["STK","TUNG|🎆|PHÁO HOA"],
["VY","Vậy là năm mới có khách sẵn rồi 😌"],["SEP","Năm sau là… ngày mai. Sáng mai gọi lại chúc Tết 😂"]]),
9:dict(ten="Mục tiêu năm mới",icon="🎯😌",hook="Sếp hỏi mục tiêu năm mới…<br>câu của Tùng làm <span>cả phòng im lặng</span>",tiep="Tập 10: Khách hỏi phong thủy 🔮",lat=[6],msgs=[
["SEP","Năm mới, mỗi người 1 mục tiêu nha"],["VY","Em chốt thật nhiều căn 💅"],["HAI","Anh đổi xe 😎"],["SEP","Tùng?"],["TUNG","Dạ em chỉ mong 1 điều…"],["STK","VY|👀|NÓI ĐI"],
["TUNG","Khách hẹn là… đến ạ"],["STK","SEP|😶|IM LẶNG"],["SEP","Đây là mục tiêu khó nhất công ty"],["HAI","Anh làm 5 năm chưa đạt được 🥲"],["VY","Năm nay cả team chung 1 mục tiêu luôn 😂"]]),
10:dict(ten="Khách hỏi phong thủy",icon="🔮🏠",hook="Khách hỏi: <span>“căn này hợp tuổi anh không em?”</span> 🔮",tiep="Tập 11: Ngày đầu đi làm 📒",lat=[7],msgs=[
["TUNG","Khách hỏi căn này hợp tuổi anh không"],["TUNG","Em không biết phong thủy 😵"],["VY","Hỏi năm sinh, tối về tra"],["TUNG","Em tra cả đêm, soạn 2 trang luôn"],
["SEP","Gửi anh xem trước"],["TUNG","Sáng nay em gửi khách rồi…"],["STK","VY|🔮|KẾT QUẢ"],
["KH","Cảm ơn em. Anh hỏi cho vui thôi, anh mua cho mẹ vợ ở 😅"],["STK","TUNG|🤯|MẸ VỢ"],["SEP","Hỏi năm sinh mẹ vợ đi em 😌"],["VY","2 trang phong thủy chuyển sang tuổi mẹ vợ 😂"]]),
11:dict(ten="Ngày đầu đi làm",icon="📒🐣",hook="Ngày đầu đi làm sale,<br>được giao đúng <span>1 việc</span>…",tiep="Tập 12: Vy lén nói chuyện với khách của Tùng 👀",lat=[6],msgs=[
["MOI","Chào cả nhà, em là người mới ạ 🐥"],["MOI","Em mang sổ, bút, học thuộc dự án rồi ạ"],["SEP","Tốt. Hôm nay em làm 1 việc thôi"],["MOI","Dạ gọi khách ạ? Dẫn khách ạ?"],
["STK","VY|🤫|BÍ MẬT"],["SEP","Đi ăn trưa với cả team"],["STK","MOI|😳|HẢ"],["SEP","Ăn chung mới biết mai bí thì hỏi ai"],
["TUNG","Hồi đó ngày đầu của anh cũng vậy 😌"],["VY","Chị bao trà sữa. Mai em gọi điện, chị ngồi kèm 💅"]]),
12:dict(ten="Vy giành khách?",icon="👀💅",hook="Vy lén nói chuyện<br>với <span>khách của Tùng</span> 👀",tiep="Tập 13: Khách nói “OK, anh cọc” 😳",lat=[7],msgs=[
["TUNG","Chị Vy đang nói chuyện với khách của em 👀"],["HAI","Ui căng"],["TUNG","Em mới đi lấy nước 2 phút thôi"],["STK","HAI|🍿|CĂNG"],
["TUNG","Chị ấy còn ghi chép gì đó nữa"],["SEP","Đợi xem đã"],["TUNG","Chị Vy đưa em tờ giấy…"],
["VY","Mấy câu em quên hỏi nè: mua cho ai ở, cần mấy phòng, khi nào cần nhận nhà. Khách của em, chị chỉ nhắc bài 💅"],["STK","TUNG|🥹|CHỊ ĐẸP"],["SEP","Team mình giành nhau… nhắc bài 😌"]]),
13:dict(ten="Khách nói “OK, anh cọc”",icon="✍️😳",hook="Khách nói <span>“OK, anh cọc”</span>…<br>và Tùng đứng hình",tiep="Tập 14: Một tháng sau 🐣",lat=[6],msgs=[
["TUNG","SẾP ƠI KHÁCH NÓI ANH CỌC 😳"],["VY","Chúc mừng!!! Điền phiếu đi em"],["TUNG","…Phiếu điền sao ạ 😵"],["HAI","Ủa học rồi mà"],["TUNG","Run quá quên hết rồi"],["STK","VY|🫠|ĐỨNG HÌNH"],
["SEP","Ngồi yên đó. Anh qua"],["SEP","Lần đầu ai cũng vậy. Anh điền cùng em"],["STK","TUNG|🥹|DEAL ĐẦU TIÊN"],["VY","Ai cũng có 1 lần run như vậy 😌"],["HAI","Tối nay Tùng bao trà sữa 😂"]]),
14:dict(ten="Một tháng sau",icon="🐣➡️🐥",hook="Một tháng trước <span>Tùng sợ gọi điện</span>.<br>Hôm nay…",tiep="Mùa 2: có thêm người mới vào team 👀",lat=[6],msgs=[
["MOI","Anh Tùng ơi, em sợ gọi khách quá 🥲"],["TUNG","Hồi trước anh cũng vậy"],["MOI","Lỡ khách cúp máy thì sao anh?"],["TUNG","Thì gọi cuộc sau. Anh ngồi kèm em"],["STK","VY|🥹|LỚN RỒI"],
["SEP","Câu này nghe quen quá 😌"],["TUNG","Dạ câu sếp nói em tháng trước ạ"],["STK","SEP|🫶|TRUYỀN NGHỀ"],["VY","Team mình đang nhận người mới, có người kèm từ số 0 nha"],["TUNG","Bạn nào muốn thử thì vô đây, anh kèm 😎"]]),
}
# Bản rút gọn từ Tập 5 (25/12): mở đầu gây tò mò, lật kèo trước giây 20, khoảng 30 giây
E.update({5: {'ten': 'Khách lưu tên em là gì?', 'icon': '📱😳', 'hook': 'Khách lưu tên Tùng:<br><span>“ĐỪNG BẮT MÁY”</span><br>1 tuần sau thì sao? 😳', 'lat': [4], 'msgs': [['TUNG', 'Khách lưu tên em là “Tùng nhà đất – ĐỪNG BẮT MÁY” 🥲'], ['STK', 'VY|💀|ĐỪNG BẮT MÁY'], ['SEP', 'Bình thường. Tên anh từng là “Ông BĐS phiền”'], ['TUNG', 'Em vẫn dẫn anh xem 3 căn, nói thật hết ưu nhược'], ['KH', 'Anh đổi tên em rồi nha: “Tùng – nói thật nhất”. Tuần sau xem tiếp'], ['STK', 'TUNG|🥹|ĐƯỢC ĐỔI TÊN'], ['VY', 'Từ “đừng bắt máy” lên “nói thật nhất” trong 1 tuần 😂']], 'tiep': 'Tập 6: Quên chìa khóa căn mẫu 🔑'}, 6: {'ten': 'Quên chìa khóa căn mẫu', 'icon': '🔑😱', 'hook': 'Quên chìa khóa căn mẫu.<br>Khách nói: <span>“để anh”</span>… 😳', 'lat': [4], 'msgs': [['TUNG', 'Tới căn mẫu rồi… chìa khóa em để quên ở văn phòng 😱'], ['VY', 'Chạy về lấy đi, 20 phút'], ['TUNG', 'Khách nói: để anh xem cái khóa'], ['TUNG', '30 giây sau… CỬA MỞ RỒI 😳'], ['KH', 'Anh làm thợ khóa 20 năm. Cửa này xịn đó em. Căn này giá sao?'], ['STK', 'SEP|🔓|MỞ KHÓA DEAL'], ['SEP', 'Lần sau vẫn phải mang chìa khóa nha Tùng 😌']], 'tiep': 'Tập 7: Học thuộc 40 trang bảng giá 📚'}, 7: {'ten': 'Học thuộc 40 trang bảng giá', 'icon': '📚😵', 'hook': 'Thức tới 2 giờ sáng học 40 trang bảng giá.<br>Khách hỏi <span>đúng 1 câu</span>…', 'lat': [4], 'msgs': [['TUNG', 'Em học thuộc 40 trang bảng giá rồi 😎'], ['VY', 'Căn góc tầng 12 hướng gì?'], ['TUNG', 'Đông Nam, 2 ban công, view sông'], ['TUNG', 'Sáng nay gặp khách. Khách hỏi đúng 1 câu…'], ['KH', 'Có chỗ để xe máy không em?'], ['STK', 'TUNG|🛵|NGOÀI GIÁO TRÌNH'], ['SEP', 'Trang 41: chỗ để xe. Mai học tiếp 😌']], 'tiep': 'Tập 8: Giao thừa của sale 🎆'}, 8: {'ten': 'Giao thừa của sale', 'icon': '🎆📱', 'hook': '23:59 khách nhắn:<br><span>“Anh suy nghĩ xong rồi em”</span>… 🎆', 'lat': [3], 'msgs': [['TUNG', 'Khách em vừa nhắn: anh suy nghĩ xong rồi em 😳'], ['SEP', 'Mở đi, cả phòng nín thở nè 😤'], ['STK', 'VY|🥁|23:59'], ['KH', '…Năm sau anh suy nghĩ tiếp nha em. Chúc mừng năm mới!'], ['STK', 'TUNG|🎆|PHÁO HOA'], ['SEP', 'Năm sau là… ngày mai. Sáng mai gọi chúc Tết 😂']], 'tiep': 'Tập 9: Mục tiêu năm mới 🎯'}, 9: {'ten': 'Mục tiêu năm mới', 'icon': '🎯😌', 'hook': 'Sếp hỏi mục tiêu năm mới.<br>Câu của Tùng làm <span>cả phòng im lặng</span>', 'lat': [3], 'msgs': [['SEP', 'Năm mới mỗi người 1 mục tiêu nha'], ['VY', 'Em chốt thật nhiều căn 💅'], ['HAI', 'Anh đổi xe 😎'], ['TUNG', 'Em chỉ mong… khách hẹn là đến ạ'], ['STK', 'SEP|😶|IM LẶNG'], ['HAI', 'Anh làm 5 năm chưa đạt được 🥲'], ['VY', 'Mục tiêu khó nhất công ty luôn 😂']], 'tiep': 'Tập 10: Khách hỏi phong thủy 🔮'}, 10: {'ten': 'Khách hỏi phong thủy', 'icon': '🔮🏠', 'hook': 'Thức cả đêm tra phong thủy cho khách.<br>Khách trả lời <span>1 câu</span> 🔮', 'lat': [3], 'msgs': [['TUNG', 'Khách hỏi căn này hợp tuổi anh không 😵'], ['VY', 'Hỏi năm sinh, tối về tra'], ['TUNG', 'Em tra cả đêm, soạn 2 trang gửi khách rồi'], ['KH', 'Cảm ơn em. Anh mua cho mẹ vợ ở 😅'], ['STK', 'TUNG|🤯|MẸ VỢ'], ['SEP', 'Hỏi năm sinh mẹ vợ đi em 😌'], ['VY', '2 trang phong thủy, làm lại từ đầu 😂']], 'tiep': 'Tập 11: Ngày đầu đi làm 📒'}, 11: {'ten': 'Ngày đầu đi làm', 'icon': '📒🐣', 'hook': 'Ngày đầu đi làm sale,<br>sếp giao <span>đúng 1 việc</span>…', 'lat': [3], 'msgs': [['MOI', 'Em là người mới ạ. Em học thuộc dự án rồi 🐥'], ['SEP', 'Tốt. Hôm nay em làm 1 việc thôi'], ['MOI', 'Dạ gọi khách ạ? Dẫn khách ạ?'], ['SEP', 'Đi ăn trưa với cả team'], ['STK', 'MOI|😳|HẢ'], ['SEP', 'Ăn chung mới biết mai bí thì hỏi ai'], ['VY', 'Mai em gọi khách, chị ngồi kèm 💅']], 'tiep': 'Tập 12: Vy lén nói chuyện với khách của Tùng 👀'}, 12: {'ten': 'Vy giành khách?', 'icon': '👀💅', 'hook': 'Vy lén nói chuyện<br>với <span>khách của Tùng</span>… 👀', 'lat': [4], 'msgs': [['TUNG', 'Em đi lấy nước 2 phút, chị Vy đang nói chuyện với khách của em 👀'], ['HAI', 'Ui căng 🍿'], ['TUNG', 'Chị ấy còn ghi chép gì đó nữa'], ['TUNG', 'Chị Vy đưa em tờ giấy…'], ['VY', 'Mấy câu em quên hỏi nè: mua cho ai ở, cần mấy phòng, khi nào nhận nhà. Khách của em, chị chỉ nhắc bài 💅'], ['STK', 'TUNG|🥹|CHỊ ĐẸP'], ['SEP', 'Team mình giành nhau… nhắc bài 😌']], 'tiep': 'Tập 13: Khách nói “OK, anh cọc” 😳'}, 13: {'ten': 'Khách nói “OK, anh cọc”', 'icon': '✍️😳', 'hook': 'Khách nói <span>“OK, anh cọc”</span>…<br>Tùng đứng hình', 'lat': [3], 'msgs': [['TUNG', 'SẾP ƠI KHÁCH NÓI ANH CỌC 😳'], ['VY', 'Chúc mừng!!! Điền phiếu đi em'], ['TUNG', '…Phiếu điền sao ạ 😵 Run quá quên hết rồi'], ['SEP', 'Ngồi yên đó. Anh qua điền cùng em'], ['STK', 'TUNG|🥹|DEAL ĐẦU TIÊN'], ['VY', 'Ai cũng có 1 lần run như vậy 😌'], ['HAI', 'Tối nay Tùng bao trà sữa nha 😂']], 'tiep': 'Tập 14: Một tháng sau 🐣'}, 14: {'ten': 'Một tháng sau', 'icon': '🐣➡️🐥', 'hook': 'Một tháng trước <span>Tùng sợ gọi điện</span>.<br>Hôm nay…', 'lat': [3], 'msgs': [['MOI', 'Anh Tùng ơi, em sợ gọi khách quá 🥲'], ['MOI', 'Lỡ khách cúp máy thì sao anh?'], ['TUNG', 'Thì gọi cuộc sau. Anh ngồi kèm em'], ['SEP', 'Câu này nghe quen quá 😌'], ['TUNG', 'Dạ câu sếp nói em tháng trước ạ'], ['STK', 'SEP|🫶|TRUYỀN NGHỀ'], ['VY', 'Team mình đang nhận người mới, có người kèm từ số 0 nha']], 'tiep': 'Mùa 2: có thêm người mới vào team 👀'}})

# Mùa 2 (02/01/2027): kiểu "cả phòng điều tra, lật kèo cuối"
E.update({
15:dict(ten="Ai để khách chờ 3 ngày?",icon="🕵️❤️",hook="Khách chờ 3 ngày không ai trả lời.<br>Sếp mở cuộc <span>điều tra</span> 🕵️",tiep="Tập 16: Ai hẹn khách lúc 6 giờ sáng? ⏰",lat=[11,13],msgs=[
  ["SEP","Khách hỏi căn hộ từ thứ Hai. Hôm nay thứ Năm. Cả phòng đứng dậy hết cho anh!"],["TUNG","Thứ Hai em bận đi gặp khách ạ"],["SEP","Khách nào?"],["TUNG","Dạ… khách trên app hẹn hò ạ 🥲"],
  ["VY","Thứ Ba chị thấy tin rồi. Mà móng chị chưa khô 💅"],["HAI","Thứ Tư anh soạn xong tin trả lời rồi"],["SEP","Rồi sao không gửi?"],["HAI","Anh sửa cho hay hơn. Tới giờ vẫn đang sửa 😎"],
  ["STK","SEP|🕵️|ĐIỀU TRA"],["MOI","Dạ… em trả lời khách ngay giây đầu tiên luôn ạ"],["SEP","Trả lời gì?"],["MOI","Em thả tim ạ ❤️"],["STK","VY|💀|THẢ TIM"],
  ["KH","Thấy em thả tim, anh tưởng em đồng ý giá. Anh chuyển cọc rồi nha ❤️"],["STK","SEP|😳|CỌC?!"],["SEP","Từ mai… cả phòng thả tim hết cho anh!"],["HAI","Để anh soạn cái tim… cho hay hơn 😎"]]),
  16:dict(ten="Ai hẹn khách lúc 6 giờ sáng?",icon="⏰🥱",hook="6 giờ sáng cả team đứng ở dự án.<br><span>Ai hẹn khách giờ này?</span> ⏰",tiep="Tập 17: Ai đặt mật khẩu 123456? 🔐",lat=[6],msgs=[
["TUNG","6 giờ sáng rồi. Cả team đứng ngoài nhà mẫu 🥱"],["VY","Trời còn tối. Ai hẹn khách giờ này vậy?"],["HAI","Không phải anh. Anh còn chưa ăn sáng"],["TUNG","Em cũng không. Em chỉ đọc lịch trong nhóm"],
["STK","VY|🥱|6 GIỜ SÁNG"],["VY","Vậy ai ghi lịch vào nhóm?"],["TUNG","Tin nhắn lịch hẹn là của… sếp 😶"],["STK","TUNG|😶|ỦA SẾP"],
["SEP","Khách nói 6 giờ… chiều. Anh đọc thiếu chữ 🥲"],["KH","Sáng anh chạy bộ ngang qua thấy cả team đứng chờ. Chiều anh dẫn vợ qua xem nha"],["VY","Dậy sớm vẫn có khách 😂"]]),
17:dict(ten="Ai đặt mật khẩu 123456?",icon="🔐😎",hook="Cả danh sách khách trong CRM<br>bị đổi tên thành <span>“Anh Đẹp Trai”</span> 🔐",tiep="Follow để xem tập tiếp nha 👀",lat=[5],msgs=[
["SEP","Ai vào CRM đổi tên 200 khách thành Anh Đẹp Trai?"],["TUNG","Không phải em. Mật khẩu em 16 ký tự"],["VY","Chị còn cài vân tay 💅"],["HAI","Ai đặt mật khẩu 123456 thì người đó đó"],
["STK","SEP|🔐|ĐIỀU TRA"],["MOI","Dạ… tài khoản chung mật khẩu 123456. Sếp đặt ạ 🥲"],["STK","VY|😶|ỦA SẾP"],["SEP","…Ừ. Tối qua con trai anh mượn máy chơi 🥲"],
["TUNG","Mà lạ lắm sếp, tuần này khách trả lời tin nhắn nhanh gấp đôi"],["VY","Vì tin nào cũng mở đầu: Chào Anh Đẹp Trai 😂"],["SEP","…Đổi mật khẩu. Giữ tên 😌"]]),
})

for n,e in E.items():
    d=f'tap{n:02d}';os.makedirs(d,exist_ok=True)
    k=dict(tap=n,**e);json.dump(k,open(f'{d}/kichban.json','w'),ensure_ascii=False,indent=0)
    clean=lambda s:re.sub(r'[^\w\s,.!?…:;%\-]','',re.sub(r'<[^>]+>',' ',s)).replace('…','.').strip()
    th=[["N","",clean(e['hook'])]]+[[w,"","" if w=='STK' else clean(t)] for w,t in e['msgs']]
    json.dump(th,open(f'{d}/thoai.json','w'),ensure_ascii=False,indent=0)
print('ok',len(E))
