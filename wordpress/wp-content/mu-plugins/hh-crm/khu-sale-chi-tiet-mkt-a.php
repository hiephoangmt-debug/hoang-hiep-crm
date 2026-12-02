<?php
/**
 * Khu Sale – phần chi tiết cho khoá Marketing BĐS bài 1 – 5 (anh Hiệp 02/12/2026: "càng chi tiết càng tốt để bạn sale hiểu từng bước").
 * Nối thêm vào cuối mỗi bài: làm từng thao tác, ví dụ mẫu sao chép được, lỗi hay gặp, checklist, bài tập; thêm câu hỏi kiểm tra.
 * Tên nút trên Facebook / Zalo có thể đổi theo bản cập nhật – bài mô tả theo ý nghĩa.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'hh_sale_core_lessons',
	static function ( $lessons ) {
		$fig = static fn( $svg, $cap ) => function_exists( 'hh_mkt_fig' ) ? hh_mkt_fig( $svg, $cap ) : '';
		$add = array();

		/* ---------------- MKT 1 ---------------- */
		$add['mkt-1-nen-tang'] = '
<h3>Làm từng thao tác: vẽ chân dung khách cho 1 dự án</h3>
<ol>
<li>Lấy 1 tờ giấy (hoặc ghi chú điện thoại), viết tên dự án ở trên cùng, VD: <b>[tên dự án]</b>.</li>
<li>Mở trang dự án trên hiephoangmt.com, ghi ra 3 loại căn chính và giá chỉ từ của từng loại.</li>
<li>Với mỗi loại căn, trả lời 4 câu: <b>Ai mua?</b> – <b>Mua để làm gì?</b> – <b>Có khoảng bao nhiêu tiền, vay hay trả thẳng?</b> – <b>Lo nhất điều gì?</b></li>
<li>Gạch chân 1 nỗi lo lớn nhất của mỗi nhóm (VD: "sợ không cho thuê được", "sợ chậm bàn giao").</li>
<li>Viết 1 câu trả lời ngắn cho nỗi lo đó, dựa trên thông tin dự án (tiến độ, chính sách, vị trí). Câu này sẽ là câu đầu của bài đăng, quảng cáo cho nhóm đó.</li>
</ol>
<table><tr><th>Loại căn</th><th>Ai mua</th><th>Mục đích</th><th>Lo nhất</th><th>Câu trả lời đưa vào bài</th></tr>
<tr><td>Studio</td><td>Người đi làm, nhà đầu tư vốn vừa</td><td>Cho thuê</td><td>Có người thuê không</td><td>Vị trí gần biển, gần khu du lịch, tiện ích cho khách thuê</td></tr>
<tr><td>2PN</td><td>Gia đình trẻ</td><td>Ở</td><td>Trường học, chợ, tiền trả hằng tháng</td><td>Kết nối tiện ích, lịch thanh toán chia nhỏ, hỗ trợ vay</td></tr>
<tr><td>Căn lớn / góc</td><td>Khách tài chính mạnh</td><td>Ở + tích luỹ</td><td>Pháp lý, độ hiếm</td><td>Pháp lý dự án, số lượng căn ít</td></tr></table>
<p class="mk-tip">Bảng trên là ví dụ cách điền – mỗi dự án anh chị tự điền lại theo thông tin thật của dự án đó.</p>
<h3>Ví dụ mẫu: kiểm tra 1 quảng cáo có vi phạm không</h3>
<table><tr><th>Câu trong bài</th><th>Được dùng?</th><th>Sửa lại</th></tr>
<tr><td>"Cam kết lời 12%/năm"</td><td>Không</td><td>"Tham khảo giá thuê khu vực, Hiệp gửi số liệu khi anh chị cần"</td></tr>
<tr><td>"Rẻ nhất Đà Nẵng"</td><td>Không</td><td>"Giá tham khảo chỉ từ …, xem bảng so sánh"</td></tr>
<tr><td>"Bảng giá chi tiết từng mã căn"</td><td>Không</td><td>"Nhắn Zalo để nhận bảng giá cập nhật"</td></tr>
<tr><td>Ảnh dựng 3D không ghi chú</td><td>Không</td><td>Ghi "Ảnh phối cảnh" lên ảnh hoặc ngay dưới ảnh</td></tr>
<tr><td>"Ảnh thật công trường tháng 11"</td><td>Được</td><td>Giữ nguyên, ghi rõ thời điểm chụp</td></tr></table>
<h3>Lỗi hay gặp và cách sửa</h3>
<ul>
<li><b>Nói với tất cả mọi người cùng một câu:</b> bài đăng chung chung, không ai thấy mình trong đó → viết riêng cho từng nhóm khách.</li>
<li><b>Chỉ lo tầng "Thấy":</b> chạy quảng cáo nhiều nhưng không ai gọi lại khách → lead chết ở tầng 3. Gọi trong 15 phút, hẹn xem nhà cụ thể.</li>
<li><b>Bỏ qua khách "để suy nghĩ":</b> khách ở tầng 2 – 3 cần được chăm thêm bằng tin mới (tiến độ, chính sách), không phải bỏ đi.</li>
<li><b>Dùng ảnh trên mạng:</b> dễ dính logo, chữ chìm của đơn vị khác, mất uy tín → dùng ảnh trong Tài liệu khu Sale hoặc ảnh tự chụp.</li>
</ul>
<h3>Checklist trước khi làm marketing cho 1 dự án</h3>
<ul>
<li>Đã kiểm tra dự án đủ điều kiện kinh doanh (hỏi anh Hiệp nếu chưa chắc).</li>
<li>Đã có chân dung 2 – 3 nhóm khách và nỗi lo của từng nhóm.</li>
<li>Đã chọn kênh cho từng tầng phễu.</li>
<li>Nội dung không có cam kết lợi nhuận, không giá từng căn, ảnh dựng có ghi "phối cảnh".</li>
</ul>
<h3>Bài tập</h3>
<p>Chọn 1 dự án đang bán, điền bảng chân dung khách như ví dụ ở trên cho 3 loại căn. Gửi ảnh chụp bảng vào nhóm để anh Hiệp góp ý.</p>';

		/* ---------------- MKT 2 ---------------- */
		$add['mkt-2-noi-dung'] = '
<h3>Làm từng thao tác: viết 1 bài đăng trong 15 phút</h3>
<ol>
<li><b>Phút 1 – 3:</b> chọn 1 nhóm khách và 1 nỗi lo (lấy từ bài MKT 1).</li>
<li><b>Phút 3 – 5:</b> viết câu đầu có con số hoặc câu hỏi đúng nỗi lo đó.</li>
<li><b>Phút 5 – 9:</b> viết 3 – 5 gạch đầu dòng: vị trí, sản phẩm, giá chỉ từ, chính sách, tiến độ – mỗi dòng 1 ý, ghi nguồn khi có số liệu.</li>
<li><b>Phút 9 – 12:</b> chọn 3 – 5 ảnh: ảnh thật trước, phối cảnh sau (ghi "phối cảnh").</li>
<li><b>Phút 12 – 14:</b> viết lời mời: "Nhắn Zalo [số của bạn] để nhận bảng giá và mặt bằng".</li>
<li><b>Phút 14 – 15:</b> đọc lại 1 lượt theo checklist bên dưới rồi đăng; dán link trang dự án hiephoangmt.com vào bình luận đầu tiên.</li>
</ol>
<h3>Ví dụ mẫu: bài đăng sao chép được</h3>
<div class="mk-tip"><p><b>Mẫu 1 – khách cho thuê:</b><br>Studio bên biển, giá chỉ từ … – vốn bao nhiêu thì bắt đầu được?<br>• Vị trí: [mô tả ngắn vị trí dự án]<br>• Sản phẩm: studio từ … m², bàn giao [tiêu chuẩn]<br>• Giá tham khảo chỉ từ … (đã/chưa gồm VAT – ghi rõ)<br>• Chính sách tháng này: [ưu đãi theo văn bản chủ đầu tư]<br>Nhắn Zalo [số] để Hiệp gửi bảng tính vốn tự có cho anh chị.</p></div>
<div class="mk-tip"><p><b>Mẫu 2 – tin tiến độ:</b><br>Tiến độ [tên dự án] tháng [..]: [mô tả đúng điều thấy trong ảnh] (ảnh thật chụp ngày ..).<br>• Mốc tiếp theo: [theo thông báo chủ đầu tư]<br>• Bàn giao dự kiến: [..]<br>Xem thêm ảnh và tiến độ trên trang dự án – link ở bình luận.</p></div>
<h3>Làm từng thao tác: quay và dựng video 30 giây trên điện thoại</h3>
<ol>
<li>Viết trước 3 câu nói theo khung: câu móc (3 giây) – 3 ý chính – lời mời.</li>
<li>Quay dọc 9:16, cầm chắc tay hoặc dùng giá đỡ; quay mỗi cảnh 3 – 5 giây (mặt tiền, view, tiện ích, đường vào).</li>
<li>Mở CapCut → Dự án mới → chọn các đoạn vừa quay theo thứ tự.</li>
<li>Dùng chức năng tạo phụ đề tự động, sửa lại chữ sai (tên dự án, con số).</li>
<li>Thêm nhạc nền nhỏ, chữ "Ảnh phối cảnh" ở cảnh dựng 3D, tên "Hoàng Hiệp – BĐS Đà Nẵng" ở góc.</li>
<li>Xuất video, xem lại trên điện thoại 1 lần trước khi đăng.</li>
</ol>
<h3>Lỗi hay gặp và cách sửa</h3>
<ul>
<li><b>Câu đầu chào hỏi dài</b> ("Xin chào cả nhà, hôm nay em xin giới thiệu…") → vào thẳng con số / nỗi lo.</li>
<li><b>Quá nhiều chữ trên ảnh</b> → ảnh chỉ 1 ý, chữ để ở phần nội dung.</li>
<li><b>Ảnh mờ, nghiêng</b> → lau ống kính, bật lưới căn ngang trong cài đặt máy ảnh.</li>
<li><b>Không có lời mời</b> → người xem thích nhưng không biết làm gì tiếp; luôn kết bằng 1 hành động cụ thể.</li>
</ul>
<h3>Checklist trước khi đăng</h3>
<ul><li>Câu đầu có con số hoặc câu hỏi?</li><li>Mỗi gạch đầu dòng 1 ý, số liệu có nguồn?</li><li>Giá ghi "tham khảo / chỉ từ", ghi rõ đã gồm VAT hay chưa?</li><li>Ảnh dựng có ghi "phối cảnh", không có logo đơn vị khác?</li><li>Có lời mời và số Zalo?</li></ul>
<h3>Bài tập</h3>
<p>Viết 2 bài theo Mẫu 1 và Mẫu 2 cho 1 dự án, quay 1 video 30 giây. Gửi vào nhóm trước khi đăng để anh Hiệp duyệt.</p>';

		/* ---------------- MKT 3 ---------------- */
		$add['mkt-3-fanpage-zalo'] = '
<h3>Làm từng thao tác: chỉnh trang Facebook cá nhân / trang bán hàng</h3>
<ol>
<li>Vào trang của bạn → chọn chỉnh sửa ảnh đại diện → chọn ảnh chân dung rõ mặt, nền sáng, mặc áo lịch sự.</li>
<li>Chỉnh ảnh bìa: ảnh dự án đang bán (ảnh thật hoặc phối cảnh có ghi chú) + dòng chữ "BĐS Đà Nẵng – Zalo [số]".</li>
<li>Mục giới thiệu / tiểu sử: 1 câu "Tư vấn căn hộ, đất nền Đà Nẵng – Hoàng Hiệp" + số điện thoại + link hiephoangmt.com.</li>
<li>Với trang (fanpage): vào phần cài đặt hộp thư, bật tin nhắn chào tự động và tạo sẵn 3 – 5 câu hỏi thường gặp (giá, vị trí, bàn giao, vay).</li>
<li>Ghim 1 bài tốt nhất (bài dự án chủ lực) lên đầu trang.</li>
</ol>
<h3>Làm từng thao tác: chuẩn bị Zalo</h3>
<ol>
<li>Đổi tên hiển thị: "[Tên] – BĐS Đà Nẵng".</li>
<li>Tạo tin nhắn nhanh (gõ "/" để gọi ra): /chao, /link, /hengio, /giayto – mỗi cái 1 mẫu câu bên dưới.</li>
<li>Tạo nhãn: Mới, Đang chăm, Đã xem nhà, Đã cọc. Sau mỗi lần nói chuyện, gắn nhãn đúng bước.</li>
<li>Đăng nhật ký Zalo mỗi tuần 2 – 3 lần: tiến độ thật, chính sách mới, video ngắn.</li>
</ol>
<h3>Ví dụ mẫu: tin nhắn nhanh sao chép được</h3>
<table><tr><th>Phím tắt</th><th>Nội dung</th></tr>
<tr><td>/chao</td><td>Dạ em chào anh/chị, em là [tên] bên Hoàng Hiệp. Anh/chị đang quan tâm căn để ở hay đầu tư để em gửi đúng thông tin ạ?</td></tr>
<tr><td>/link</td><td>Em gửi anh/chị trang dự án [tên dự án]: có vị trí, mặt bằng, tiến độ, giá tham khảo. Anh/chị xem rồi cần gì em giải thích thêm ạ.</td></tr>
<tr><td>/hengio</td><td>Anh/chị tiện nghe máy lúc nào để em gọi 5 phút tư vấn ạ: 11h hay 17h hôm nay?</td></tr>
<tr><td>/giayto</td><td>Dạ khi đặt chỗ / ký hợp đồng anh/chị chuẩn bị CCCD; nếu đã kết hôn cần thêm giấy tờ của vợ/chồng – em gửi danh sách chi tiết khi đến bước đó ạ.</td></tr></table>
<h3>Lỗi hay gặp và cách sửa</h3>
<ul>
<li><b>Trả lời "Giá bao nhiêu?" bằng một con số rồi im</b> → báo "giá chỉ từ …" kèm 1 câu hỏi nhu cầu.</li>
<li><b>Gửi 10 file một lúc</b> → khách ngợp; gửi 1 link trang dự án + 1 – 2 căn phù hợp.</li>
<li><b>Tin nhắn trả lời sau nửa ngày</b> → khách đã nói chuyện với người khác; bật thông báo, trả lời trong 5 phút.</li>
<li><b>Xin số ngay câu đầu</b> → khách ngại; cho giá trị trước (link, bảng tính) rồi mới xin Zalo.</li>
</ul>
<h3>Bài tập</h3>
<p>Chỉnh lại ảnh đại diện, ảnh bìa, phần giới thiệu và tạo 4 tin nhắn nhanh như bảng mẫu. Chụp màn hình gửi nhóm.</p>';

		/* ---------------- MKT 4 ---------------- */
		$add['mkt-4-facebook-ads'] = '
<h3>Làm từng thao tác: tạo chiến dịch đầu tiên (đi theo từng màn hình)</h3>
<ol>
<li><b>Màn hình chọn mục tiêu:</b> bấm nút tạo mới → chọn "Khách hàng tiềm năng" → Tiếp tục.</li>
<li><b>Tầng chiến dịch:</b> đặt tên theo quy tắc <code>[dự án]-[tháng]-[nhóm khách]</code>, VD: <code>saphia-12-chothue</code>. Nếu hệ thống hỏi danh mục quảng cáo đặc biệt → chọn Nhà ở.</li>
<li><b>Tầng nhóm quảng cáo:</b> chọn nơi nhận khách là <b>biểu mẫu tức thì</b>; chọn Trang Facebook của bạn.</li>
<li>Nhập ngân sách mỗi ngày (số tiền bạn chấp nhận tiêu cho thử nghiệm), ngày bắt đầu; để chạy liên tục.</li>
<li>Vị trí: thêm Đà Nẵng và các tỉnh/thành có khách mua; đối tượng để rộng; vị trí hiển thị để tự động.</li>
<li><b>Tầng quảng cáo:</b> chọn định dạng (1 ảnh, nhiều ảnh hoặc video) → tải ảnh/video → viết nội dung chính, tiêu đề, chọn nút "Đăng ký" hoặc "Gửi tin nhắn".</li>
<li><b>Tạo biểu mẫu:</b> đặt tên biểu mẫu → phần giới thiệu ngắn → câu hỏi: họ tên, số điện thoại (tự điền) + 1 câu hỏi lọc → link chính sách quyền riêng tư (trang của web) → lời cảm ơn có số Zalo.</li>
<li>Xem trước trên điện thoại → bấm Đăng → chờ duyệt.</li>
</ol>
<p class="mk-tip">Lần đầu nên nhờ anh Hiệp xem lại trước khi bấm Đăng: tên chiến dịch, vị trí, nội dung và biểu mẫu.</p>
<h3>Ví dụ mẫu: nội dung quảng cáo và câu hỏi lọc</h3>
<div class="mk-tip"><p><b>Nội dung chính:</b> [Tên dự án] – căn hộ [đặc điểm nổi bật] tại [khu vực]. Giá tham khảo chỉ từ …, thanh toán theo tiến độ. Để lại số để nhận mặt bằng, bảng tính vốn tự có và chính sách tháng này.<br><b>Tiêu đề:</b> Nhận bảng giá [tên dự án] tháng [..]</p></div>
<table><tr><th>Câu hỏi lọc trong biểu mẫu</th><th>Lựa chọn</th></tr>
<tr><td>Anh/chị mua để?</td><td>Ở · Đầu tư cho thuê · Chưa xác định</td></tr>
<tr><td>Ngân sách dự kiến?</td><td>Dưới 3 tỷ · 3 – 5 tỷ · Trên 5 tỷ</td></tr>
<tr><td>Khi nào anh/chị muốn xem dự án?</td><td>Tuần này · Tháng này · Chưa có kế hoạch</td></tr></table>
<p>Chỉ chọn <b>1</b> câu hỏi lọc; nhiều câu thì ít người điền.</p>
<h3>Lỗi hay gặp và cách sửa</h3>
<ul>
<li><b>Quảng cáo bị từ chối:</b> đọc lý do trong thông báo, thường do câu cam kết lợi nhuận, chữ quá nhiều, hoặc thiếu danh mục Nhà ở → sửa nội dung rồi gửi duyệt lại; không tạo tài khoản mới để lách.</li>
<li><b>Nhắm đối tượng quá hẹp</b> (vài sở thích nhỏ) → chi phí cao; để rộng cho máy tự tìm.</li>
<li><b>Đổi nội dung liên tục mỗi ngày</b> → máy phải học lại; chờ đủ 3 – 5 ngày.</li>
<li><b>Lead về mà không ai gọi</b> → bật thông báo, tải lead mỗi ngày, gọi trong 15 phút.</li>
</ul>
<h3>Checklist trước khi bấm Đăng</h3>
<ul><li>Dự án đủ điều kiện kinh doanh.</li><li>Mục tiêu: Khách hàng tiềm năng; danh mục Nhà ở nếu được hỏi.</li><li>Tên chiến dịch đúng quy tắc.</li><li>Nội dung không cam kết lợi nhuận, giá ghi "chỉ từ / tham khảo".</li><li>Biểu mẫu có 1 câu hỏi lọc, có lời cảm ơn kèm số Zalo.</li><li>Đã xem trước trên điện thoại.</li></ul>
<h3>Bài tập</h3>
<p>Tạo nháp 1 chiến dịch (chưa đăng) cho 1 dự án theo đúng các thao tác trên, chụp màn hình 3 tầng gửi anh Hiệp duyệt.</p>';

		/* ---------------- MKT 5 ---------------- */
		$add['mkt-5-doc-so-lieu'] = '
<h3>Làm từng thao tác: xem số liệu mỗi sáng trong 5 phút</h3>
<ol>
<li>Mở Trình quản lý quảng cáo → chọn khoảng thời gian <b>7 ngày qua</b>.</li>
<li>Chuyển sang xem ở tầng <b>Quảng cáo</b> (để so từng mẫu).</li>
<li>Chọn các cột cần xem: Số tiền đã chi tiêu, Lượt hiển thị, CTR, Số khách hàng tiềm năng, Chi phí mỗi khách hàng tiềm năng.</li>
<li>Sắp xếp theo chi phí mỗi khách hàng tiềm năng từ thấp đến cao.</li>
<li>Ghi 3 mẫu tốt nhất và 1 mẫu kém nhất vào sổ theo dõi.</li>
</ol>
<h3>Ví dụ mẫu: đọc bảng số liệu</h3>
<table><tr><th>Mẫu QC</th><th>Đã chi</th><th>Lead</th><th>CPL</th><th>Nghe máy</th><th>Quyết định</th></tr>
<tr><td>Ảnh view biển</td><td>2.000.000 đ</td><td>16</td><td>125.000 đ</td><td>11</td><td>Giữ, tăng ngân sách từ từ</td></tr>
<tr><td>Video tiến độ</td><td>2.000.000 đ</td><td>10</td><td>200.000 đ</td><td>8</td><td>Giữ thêm vài ngày – lead nghe máy tốt</td></tr>
<tr><td>Ảnh nhiều chữ</td><td>2.000.000 đ</td><td>5</td><td>400.000 đ</td><td>2</td><td>Tắt</td></tr></table>
<p class="mk-tip">Số trong bảng chỉ là <b>ví dụ</b> để tập đọc. Mỗi dự án, mỗi thời điểm có mức chi phí khác nhau – so các mẫu với nhau trong cùng chiến dịch.</p>
<h3>Làm từng thao tác: ghi sổ theo dõi tuần</h3>
<ol>
<li>Tạo bảng tính với các cột: Tuần · Kênh · Tiền chạy · Lead · Nghe máy · Hẹn xem · Xem nhà · Cọc.</li>
<li>Mỗi cuối tuần điền số của tuần đó; "Nghe máy", "Xem nhà", "Cọc" lấy từ ghi chép chăm sóc của bạn.</li>
<li>Thêm 2 cột tính: CPL = Tiền ÷ Lead; Chi phí 1 khách cọc = Tiền ÷ Cọc.</li>
<li>Sau 4 tuần, so các kênh: kênh nào ra khách xem nhà và cọc với chi phí thấp nhất thì dồn ngân sách.</li>
</ol>
<h3>Lỗi hay gặp và cách sửa</h3>
<ul>
<li><b>Chỉ nhìn lượt thích, bình luận</b> → không phải khách mua; nhìn lead, nghe máy, cọc.</li>
<li><b>Tắt quảng cáo sau 1 ngày</b> → chưa đủ dữ liệu; chờ 3 – 5 ngày.</li>
<li><b>Tăng ngân sách gấp nhiều lần một lúc</b> → chi phí dễ tăng; tăng từ từ.</li>
<li><b>Không ghi sổ</b> → cuối tháng không biết tiền đi đâu; ghi mỗi tuần, 10 phút.</li>
</ul>
<h3>Bài tập</h3>
<p>Dùng ô tính thử ở trên với số của 1 chiến dịch thật (hoặc số ví dụ), tính CPL, tỷ lệ chốt, chi phí 1 khách cọc. Tạo sổ theo dõi tuần theo mẫu và điền tuần này.</p>';

		foreach ( $add as $slug => $html ) {
			if ( isset( $lessons[ $slug ] ) ) {
				$lessons[ $slug ][2] .= $html;
			}
		}
		return $lessons;
	},
	20
);

add_filter(
	'hh_sale_core_questions',
	static function ( $qs ) {
		return array_merge(
			$qs,
			array(
				array( 'Khi vẽ chân dung khách, cần trả lời 4 câu nào?', 'Ai mua – mua để làm gì – có bao nhiêu tiền – lo nhất điều gì', array( 'Tên – tuổi – quê – nghề', 'Màu yêu thích – cung hoàng đạo', 'Số con – số xe – số nhà' ), 'Nỗi lo lớn nhất của nhóm khách là câu đầu của bài đăng cho nhóm đó.', 'mkt-1-nen-tang' ),
				array( 'Câu "Cam kết lời 12%/năm" nên sửa thành gì?', '"Tham khảo giá thuê khu vực, Hiệp gửi số liệu khi anh chị cần"', array( '"Chắc chắn lời 15%"', '"Lãi suất ngân hàng không bằng"', 'Giữ nguyên' ), 'Không cam kết lợi nhuận; chỉ đưa số liệu tham khảo có nguồn.', 'mkt-1-nen-tang' ),
				array( 'Lead về nhưng không ai gọi lại thì khách "chết" ở tầng nào của phễu?', 'Tầng 3 – Để lại số', array( 'Tầng 1 – Thấy', 'Tầng 5 – Đặt cọc', 'Không tầng nào' ), 'Gọi trong 15 phút, hẹn xem nhà cụ thể để khách đi tiếp xuống phễu.', 'mkt-1-nen-tang' ),
				array( 'Link trang dự án nên để ở đâu trong bài đăng Facebook?', 'Bình luận đầu tiên', array( 'Không bao giờ đưa link', 'Chèn vào giữa ảnh', 'Gửi riêng cho từng người like' ), 'Đặt link ở bình luận đầu giúp nội dung chính gọn, khách vẫn bấm được.', 'mkt-2-noi-dung' ),
				array( 'Quay video bất động sản ngắn trên điện thoại nên quay mỗi cảnh bao lâu?', 'Khoảng 3 – 5 giây', array( '1 phút mỗi cảnh', 'Dưới nửa giây', 'Quay 1 cảnh duy nhất 30 giây' ), 'Nhiều cảnh ngắn giữ người xem tốt hơn một cảnh dài.', 'mkt-2-noi-dung' ),
				array( 'Câu đầu bài đăng nào tốt hơn?', '"Studio bên biển, giá chỉ từ … – vốn bao nhiêu thì bắt đầu được?"', array( '"Xin chào cả nhà, hôm nay em xin giới thiệu…"', '"Ai quan tâm inbox"', '"Hàng hot hàng hot hàng hot"' ), 'Vào thẳng con số / nỗi lo của khách.', 'mkt-2-noi-dung' ),
				array( 'Tin nhắn nhanh trên Zalo dùng để làm gì?', 'Gửi nhanh mẫu câu đã soạn sẵn (chào, gửi link, hẹn giờ gọi)', array( 'Gửi tin quảng cáo hàng loạt cho người lạ', 'Xoá tin nhắn khách', 'Ẩn số điện thoại' ), 'Soạn sẵn giúp trả lời nhanh, đúng, đều tay.', 'mkt-3-fanpage-zalo' ),
				array( 'Khách hỏi "Giá bao nhiêu?", trả lời thế nào tốt nhất?', 'Báo "giá chỉ từ …" kèm 1 câu hỏi nhu cầu', array( 'Gửi toàn bộ bảng giá từng căn', 'Bảo khách tự tìm trên mạng', 'Chỉ trả lời "Liên hệ"' ), 'Giá chỉ từ + câu hỏi nhu cầu giúp cuộc trò chuyện tiếp tục.', 'mkt-3-fanpage-zalo' ),
				array( 'Khi mới nói chuyện, nên gửi khách tài liệu thế nào?', '1 link trang dự án + 1 – 2 căn phù hợp', array( '10 file cùng lúc', 'Không gửi gì', 'Gửi file nặng qua email' ), 'Ít mà đúng nhu cầu thì khách mới đọc.', 'mkt-3-fanpage-zalo' ),
				array( 'Tên chiến dịch nên đặt theo quy tắc nào?', '[dự án]-[tháng]-[nhóm khách], VD saphia-12-chothue', array( 'Để tên mặc định của Facebook', 'Đặt tên ngẫu nhiên', 'Tên người chạy' ), 'Đặt tên rõ ràng để sau này đọc số liệu, so sánh dễ.', 'mkt-4-facebook-ads' ),
				array( 'Quảng cáo bị Facebook từ chối, nên làm gì?', 'Đọc lý do, sửa nội dung rồi gửi duyệt lại', array( 'Tạo tài khoản mới để lách', 'Bỏ luôn quảng cáo Facebook', 'Gửi lại y nguyên nhiều lần' ), 'Lách duyệt dễ bị khoá tài khoản quảng cáo.', 'mkt-4-facebook-ads' ),
				array( 'Biểu mẫu tức thì nên có bao nhiêu câu hỏi lọc?', '1 câu', array( '5 câu', '10 câu', 'Không được có' ), 'Nhiều câu thì ít người điền; 1 câu đủ để phân loại khách.', 'mkt-4-facebook-ads' ),
				array( 'Xem số liệu để so từng mẫu quảng cáo thì xem ở tầng nào?', 'Tầng Quảng cáo', array( 'Tầng Chiến dịch', 'Trang cá nhân', 'Hộp thư' ), 'Ở tầng Quảng cáo mới thấy mẫu nào tốt, mẫu nào kém.', 'mkt-5-doc-so-lieu' ),
				array( 'Mẫu QC chi 2 triệu ra 5 lead, 2 người nghe máy, so với các mẫu khác ra 10 – 16 lead cùng tiền – nên?', 'Tắt mẫu đó', array( 'Tăng gấp đôi ngân sách mẫu đó', 'Xoá cả chiến dịch', 'Không làm gì' ), 'CPL cao gấp nhiều lần và ít người nghe máy → mẫu kém.', 'mkt-5-doc-so-lieu' ),
				array( 'Sổ theo dõi tuần cần có các cột nào?', 'Tiền chạy, lead, nghe máy, hẹn xem, xem nhà, cọc', array( 'Chỉ lượt thích', 'Chỉ số bình luận', 'Tên người bình luận' ), 'Sổ cho biết kênh nào ra khách thật để dồn ngân sách.', 'mkt-5-doc-so-lieu' ),
			)
		);
	},
	20
);
