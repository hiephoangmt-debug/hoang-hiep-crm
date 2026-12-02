<?php
/**
 * Khu Sale – phần "chi tiết từng bước" cho 12 bài bán hàng nền tảng (anh Hiệp 02/12/2026: "càng chi tiết càng tốt để bạn sale
 * hiểu từng bước"). Nối thêm vào cuối mỗi bài: Làm từng bước, Kịch bản mẫu, Ví dụ tính, Lỗi hay gặp, Checklist + hình minh hoạ,
 * và thêm câu hỏi kiểm tra cho từng bài. Không sửa nội dung gốc trong khu-sale-dao-tao.php.
 */

defined( 'ABSPATH' ) || exit;

/** Hình minh hoạ đơn giản: dãy bước nối nhau. $steps = [[tiêu đề, dòng phụ], …]. */
function hh_ct_flow( $steps, $cap ) {
	$n   = count( $steps );
	$w   = 640;
	$bw  = (int) floor( ( $w - 20 - 12 * ( $n - 1 ) ) / $n );
	$col = array( '#0e223a', '#16304f', '#1f3d63', '#c2410c', '#f2551d', '#ff8a3d', '#0e223a', '#16304f' );
	$svg = '<svg viewBox="0 0 640 170" font-family="Inter,Arial,sans-serif">';
	foreach ( $steps as $i => $s ) {
		$x    = 10 + $i * ( $bw + 12 );
		$c    = $col[ $i % count( $col ) ];
		$svg .= '<rect x="' . $x . '" y="30" width="' . $bw . '" height="110" rx="12" fill="' . $c . '"/>';
		$svg .= '<circle cx="' . ( $x + 22 ) . '" cy="30" r="16" fill="#fff" stroke="' . $c . '" stroke-width="3"/><text x="' . ( $x + 22 ) . '" y="36" text-anchor="middle" font-size="15" font-weight="800" fill="' . $c . '">' . ( $i + 1 ) . '</text>';
		$svg .= '<text x="' . ( $x + $bw / 2 ) . '" y="80" text-anchor="middle" font-size="13" font-weight="700" fill="#fff">' . esc_html( $s[0] ) . '</text>';
		$svg .= '<text x="' . ( $x + $bw / 2 ) . '" y="104" text-anchor="middle" font-size="11" fill="#fff">' . esc_html( $s[1] ) . '</text>';
		if ( $i < $n - 1 ) {
			$svg .= '<path d="M' . ( $x + $bw + 1 ) . ' 85l10 0" stroke="#5d6b7c" stroke-width="2"/>';
		}
	}
	return '<figure class="mk-fig">' . $svg . '</svg><figcaption>' . esc_html( $cap ) . '</figcaption></figure>';
}

/** Hình minh hoạ: thanh tỷ lệ (VD các mốc thanh toán). $segs = [[%, nhãn, màu], …] cộng lại 100. */
function hh_ct_bar( $segs, $cap, $title ) {
	$svg = '<svg viewBox="0 0 640 170" font-family="Inter,Arial,sans-serif"><text x="20" y="30" font-size="15" font-weight="800" fill="#0e223a">' . esc_html( $title ) . '</text>';
	$x   = 20;
	foreach ( $segs as $s ) {
		$w    = 600 * $s[0] / 100;
		$svg .= '<rect x="' . $x . '" y="50" width="' . $w . '" height="56" fill="' . $s[2] . '"/>';
		$svg .= '<text x="' . ( $x + $w / 2 ) . '" y="84" text-anchor="middle" font-size="15" font-weight="800" fill="#fff">' . esc_html( $s[0] . '%' ) . '</text>';
		$svg .= '<text x="' . ( $x + $w / 2 ) . '" y="132" text-anchor="middle" font-size="12" fill="#334">' . esc_html( $s[1] ) . '</text>';
		$x   += $w;
	}
	return '<figure class="mk-fig">' . $svg . '</svg><figcaption>' . esc_html( $cap ) . '</figcaption></figure>';
}

add_filter(
	'hh_sale_core_lessons',
	static function ( $lessons ) {
		$add = array();

		$add['quy-trinh-cham-soc-khach'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'Gọi nhanh', 'trong 15 phút' ), array( 'Hỏi nhu cầu', '5 câu hỏi' ), array( 'Gửi 1–2 căn', 'link + phiếu giá' ), array( 'Hẹn xem', '2 khung giờ' ), array( 'Chốt', 'giữ chỗ / cọc' ), array( 'Hậu mãi', 'thanh toán, sổ' ) ),
			'6 bước chăm sóc một khách – mỗi bước có một việc cụ thể phải làm xong'
		) . '<h3>Làm từng bước trong cuộc gọi đầu tiên</h3>
<ol><li><b>Chào và xưng tên</b>: nói rõ tên mình, bên Hoàng Hiệp, dự án khách vừa quan tâm.</li>
<li><b>Xin phép 2 phút</b>: "Anh/chị tiện nghe máy 2 phút không ạ?" – khách bận thì hẹn giờ gọi lại cụ thể.</li>
<li><b>Hỏi 5 câu nhu cầu</b> theo thứ tự ở bước 2, ghi lại ngay vào sổ tay / file của mình.</li>
<li><b>Tóm tắt lại</b>: "Như vậy anh/chị cần căn khoảng … để …, ngân sách …, đúng không ạ?"</li>
<li><b>Hẹn bước tiếp theo</b>: gửi Zalo 1–2 căn phù hợp ngay sau cuộc gọi và hẹn giờ trao đổi lại.</li></ol>
<h3>Kịch bản mẫu</h3>
<ul><li><b>Mở đầu:</b> "Dạ em chào anh/chị, em là … bên Hoàng Hiệp. Em thấy anh/chị vừa quan tâm dự án … nên gọi gửi anh/chị thông tin mới nhất ạ."</li>
<li><b>Khách không nghe máy:</b> nhắn Zalo ngay: "Em là … bên Hoàng Hiệp, em gửi anh/chị link dự án … Anh/chị tiện nghe máy lúc nào em gọi lại ạ?"</li>
<li><b>Kết thúc:</b> "Em gửi anh/chị 2 căn hợp nhất qua Zalo trong 10 phút, tối nay 8 giờ em gọi lại mình trao đổi thêm nhé."</li></ul>
<h3>Lỗi hay gặp</h3>
<ul><li>Đọc một mạch thông tin dự án, không hỏi khách câu nào.</li>
<li>Gửi cả kho tài liệu, khách không biết đọc từ đâu.</li>
<li>Kết thúc cuộc gọi mà không hẹn bước tiếp theo.</li>
<li>Không ghi lại nhu cầu, lần sau gọi lại hỏi lại từ đầu.</li></ul>
<h3>Checklist sau mỗi khách</h3>
<ul><li>Đã biết mục đích mua, ngân sách, loại căn, thời điểm cần nhà, người quyết định.</li>
<li>Đã gửi link trang dự án trên hiephoangmt.com và 1–2 căn phù hợp.</li>
<li>Đã hẹn ngày giờ liên hệ lại hoặc lịch xem dự án.</li></ul>';

		$add['phap-ly-nha-hinh-thanh-trong-tuong-lai'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_bar(
			array( array( 30, 'Lần đầu (gồm cọc)', '#0e223a' ), array( 40, 'Đến trước bàn giao', '#16304f' ), array( 25, 'Đến trước khi có sổ', '#c2410c' ), array( 5, 'Khi có sổ', '#f2551d' ) ),
			'Trần thanh toán theo Luật KDBĐS 2023 (doanh nghiệp trong nước): 30% → 70% → 95% → 100%',
			'Tiền khách nộp tối đa theo từng mốc'
		) . '<h3>Làm từng bước khi kiểm tra pháp lý trước khi tư vấn</h3>
<ol><li>Hỏi Hiệp / xem tab Học dự án: dự án đã có <b>văn bản Sở Xây dựng thông báo đủ điều kiện bán</b> chưa.</li>
<li>Tra thông tin dự án trên <b>thongtinbds.moc.gov.vn</b>.</li>
<li>Xem chủ đầu tư có <b>bảo lãnh ngân hàng</b> cho dự án chưa.</li>
<li>Đối chiếu lịch thanh toán của chính sách với trần 30% – 70% – 95%.</li>
<li>Chỉ sau khi đủ các bước trên mới hướng dẫn khách đặt cọc (tối đa 5% giá bán).</li></ol>
<h3>Ví dụ tính</h3>
<p>Ví dụ căn có giá trị hợp đồng 3 tỷ (doanh nghiệp trong nước):</p>
<ul><li>Đặt cọc tối đa 5%: <b>150 triệu</b>.</li>
<li>Lần đầu (đã gồm cọc) tối đa 30%: <b>900 triệu</b>.</li>
<li>Trước khi bàn giao tối đa 70%: <b>2,1 tỷ</b>.</li>
<li>Trước khi có sổ tối đa 95%: <b>2,85 tỷ</b>; 5% còn lại (<b>150 triệu</b>) nộp khi có sổ.</li></ul>
<h3>Kịch bản mẫu khi khách hỏi "Dự án có pháp lý chưa?"</h3>
<p>"Dạ dự án đã có văn bản của Sở Xây dựng xác nhận đủ điều kiện bán, anh/chị có thể tra trên cổng thông tin bất động sản của Bộ Xây dựng. Tiền anh/chị đóng theo đúng các mốc luật quy định, có bảo lãnh ngân hàng cho nghĩa vụ của chủ đầu tư. Em gửi anh/chị đường link tra cứu nhé."</p>
<p class="note">Chỉ nói câu này khi đã kiểm tra đúng là dự án có văn bản; chưa chắc thì nói "em kiểm tra và gửi lại anh/chị".</p>
<h3>Lỗi hay gặp</h3>
<ul><li>Nhận "giữ chỗ", "đặt cọc" khi dự án chưa đủ điều kiện bán.</li>
<li>Hướng dẫn khách chuyển tiền vào tài khoản cá nhân.</li>
<li>Nói "có sổ hồng ngay" khi dự án còn đang xây.</li></ul>';

		$add['thue-phi-mua-ban'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'Giá bán', 'đã gồm VAT' ), array( '− Chiết khấu', 'theo chính sách' ), array( '+ 2% bảo trì', 'trên giá chưa VAT' ), array( '+ 0,5% trước bạ', 'khi làm sổ' ), array( 'Phí quản lý', 'hằng tháng' ) ),
			'Các khoản khách phải trả khi mua căn hộ mới – báo đủ để khách không bất ngờ'
		) . '<h3>Làm từng bước: lập bảng tổng tiền cho khách</h3>
<ol><li>Lấy <b>giá bán</b> của căn trên phiếu tính giá (thường đã gồm VAT).</li>
<li>Trừ <b>chiết khấu</b> theo chính sách khách chọn.</li>
<li>Cộng <b>kinh phí bảo trì 2%</b> (tính trên giá chưa VAT).</li>
<li>Ghi riêng <b>lệ phí trước bạ 0,5%</b> – nộp khi làm sổ.</li>
<li>Ghi <b>phí quản lý tháng</b> = diện tích thông thủy × đơn giá của dự án.</li>
<li>Gửi khách bảng tổng, ghi rõ chữ "tham khảo – theo phiếu tính giá chính thức".</li></ol>
<h3>Ví dụ tính</h3>
<p>Ví dụ (số làm tròn để dễ hiểu): giá chưa VAT 2 tỷ, giá đã gồm VAT 2,15 tỷ.</p>
<ul><li>Kinh phí bảo trì 2% × 2 tỷ = <b>40 triệu</b>.</li>
<li>Lệ phí trước bạ 0,5% (khi làm sổ, tính trên giá trị tính lệ phí) – ví dụ trên 2 tỷ là khoảng <b>10 triệu</b>.</li>
<li>Bán lại sau này với giá 2,5 tỷ: thuế TNCN 2% = <b>50 triệu</b>.</li></ul>
<h3>Kịch bản mẫu khi khách hỏi "Ngoài giá còn mất gì nữa không?"</h3>
<p>"Dạ ngoài giá căn đã gồm VAT, anh/chị đóng thêm 2% kinh phí bảo trì phần chung; khi làm sổ nộp lệ phí trước bạ 0,5%. Hằng tháng có phí quản lý theo diện tích. Em lập bảng tổng tiền cho căn anh/chị chọn để mình thấy rõ từng khoản nhé."</p>
<h3>Lỗi hay gặp</h3>
<ul><li>Báo giá chưa gồm 2% bảo trì, khách bất ngờ khi ký.</li>
<li>Tính 2% bảo trì trên giá đã gồm VAT.</li>
<li>Không nhắc phí quản lý hằng tháng với khách mua cho thuê.</li></ul>';

		$add['tinh-von-tu-co-khoan-vay'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_bar(
			array( array( 30, 'Vốn tự có', '#c2410c' ), array( 70, 'Ngân hàng cho vay', '#16304f' ) ),
			'Ví dụ vay 70%: khách tự chuẩn bị 30% cộng các khoản phí',
			'Chia giá căn: vốn tự có và khoản vay'
		) . '<h3>Làm từng bước khi tư vấn vay</h3>
<ol><li>Hỏi <b>thu nhập hằng tháng</b> của khách (cả vợ chồng nếu cùng trả).</li>
<li>Lấy tỷ lệ vay tối đa, số tháng hỗ trợ lãi, ân hạn gốc trong mục chính sách của dự án.</li>
<li>Tính <b>vốn tự có</b> = giá căn × (1 − tỷ lệ vay) + bảo trì 2% + phí khác.</li>
<li>Tính <b>tiền trả mỗi tháng sau hỗ trợ</b> = gốc tháng + lãi tháng.</li>
<li>So với thu nhập: trả hằng tháng khoảng 40–50% thu nhập trở xuống là an toàn hơn.</li>
<li>Gửi khách bảng tính, ghi rõ "lãi suất tham khảo, theo ngân hàng duyệt".</li></ol>
<h3>Ví dụ tính đầy đủ</h3>
<p>Ví dụ căn 3 tỷ, vay 70% = 2,1 tỷ, thời hạn 20 năm (240 tháng), lãi giả định 9%/năm sau thời gian hỗ trợ:</p>
<ul><li>Vốn tự có: 3 tỷ × 30% = <b>900 triệu</b> (chưa tính 2% bảo trì và phí).</li>
<li>Gốc mỗi tháng: 2,1 tỷ ÷ 240 ≈ <b>8,75 triệu</b>.</li>
<li>Lãi tháng đầu sau hỗ trợ: 2,1 tỷ × 9% ÷ 12 ≈ <b>15,75 triệu</b>.</li>
<li>Tháng đầu trả khoảng <b>24,5 triệu</b>; lãi giảm dần khi dư nợ giảm.</li>
<li>Trong thời gian chủ đầu tư hỗ trợ lãi và ân hạn gốc: khách chưa phải trả khoản này (theo đúng chính sách từng dự án).</li></ul>
<h3>Kịch bản mẫu</h3>
<p>"Dạ với căn 3 tỷ, anh/chị chuẩn bị khoảng 900 triệu, phần còn lại ngân hàng cho vay. Trong thời gian chủ đầu tư hỗ trợ lãi, mình chưa phải trả lãi. Hết hỗ trợ, ví dụ lãi 9%/năm, tháng đầu khoảng 24–25 triệu, giảm dần sau đó. Em gửi bảng tính chi tiết để anh/chị cân đối nhé."</p>
<h3>Lỗi hay gặp</h3>
<ul><li>Chỉ nói "vay 70%, lãi 0%" mà không nói hết hỗ trợ trả bao nhiêu.</li>
<li>Quên cộng 2% bảo trì vào vốn tự có.</li>
<li>Hứa chắc khách được vay – ngân hàng thẩm định độc lập.</li></ul>';

		$add['khach-nuoc-ngoai-can-ho-tmdv'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'Quốc tịch', 'thị thực hợp lệ' ), array( 'Loại dự án', 'nhà ở hay TMDV' ), array( 'Quota', '≤ 30% / tòa' ), array( 'Thời hạn', '≤ 50 năm' ), array( 'Thanh toán', 'ngân hàng tại VN' ) ),
			'5 điểm kiểm tra trước khi tư vấn khách nước ngoài'
		) . '<h3>Làm từng bước khi có khách nước ngoài hỏi mua</h3>
<ol><li>Hỏi quốc tịch, đang ở Việt Nam hay nước ngoài, có thị thực nhập cảnh hợp lệ không.</li>
<li>Kiểm tra dự án là <b>nhà ở thương mại</b> hay <b>căn hộ TMDV</b>; TMDV như Sun Saphia Residence thì không bán cho người nước ngoài.</li>
<li>Hỏi Hiệp / chủ đầu tư: tòa còn <b>quota 30%</b> cho người nước ngoài không – cần xác nhận bằng văn bản.</li>
<li>Giải thích thời hạn sở hữu tối đa <b>50 năm</b> kể từ khi cấp sổ, có thể gia hạn.</li>
<li>Hướng dẫn thanh toán qua tài khoản tại ngân hàng được phép hoạt động ở Việt Nam.</li>
<li>Gửi trang tiếng Anh của dự án trên hiephoangmt.com để khách đọc thêm.</li></ol>
<h3>Phân biệt nhanh 3 nhóm khách</h3>
<table><tr><th>Nhóm</th><th>Quyền mua</th><th>Lưu ý</th></tr>
<tr><td>Việt kiều còn quốc tịch VN</td><td>Như người trong nước</td><td>Cần giấy tờ chứng minh quốc tịch, VNeID / xác nhận cư trú</td></tr>
<tr><td>Việt kiều không còn quốc tịch VN</td><td>Như người nước ngoài</td><td>Quota 30%, thời hạn tối đa 50 năm</td></tr>
<tr><td>Người nước ngoài</td><td>Nhà ở thương mại trong dự án</td><td>Không mua căn TMDV; khu vực quốc phòng, an ninh bị loại trừ</td></tr></table>
<h3>Kịch bản mẫu (tiếng Anh ngắn gọn)</h3>
<p>"Foreigners can buy apartments in residential projects, up to 30% of units in each building, with ownership up to 50 years from the certificate date, renewable. This project is a commercial-service apartment, so it is not available to foreign buyers. Let me suggest projects that fit you."</p>
<h3>Lỗi hay gặp</h3>
<ul><li>Nhận cọc của người nước ngoài cho căn TMDV.</li>
<li>Nói "sở hữu lâu dài" với khách nước ngoài.</li>
<li>Không kiểm tra quota 30% trước khi giữ căn.</li></ul>';

		$add['xu-ly-tu-choi'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'Đồng cảm', '"Dạ em hiểu…"' ), array( 'Hỏi lại', 'băn khoăn nhất?' ), array( 'Thông tin', 'số liệu cụ thể' ), array( 'Bước nhỏ', 'hẹn, gửi, xem' ) ),
			'4 bước trả lời mọi câu từ chối – không cãi, không vội chốt'
		) . '<h3>Làm từng bước với một câu từ chối</h3>
<ol><li><b>Đồng cảm</b>: "Dạ em hiểu, nhiều anh chị cũng băn khoăn giống mình ạ."</li>
<li><b>Hỏi lại</b> để biết lý do thật: giá, vị trí, pháp lý, tiến độ hay người nhà chưa đồng ý.</li>
<li><b>Đưa thông tin cụ thể</b>: phiếu tính giá, ảnh tiến độ thật, văn bản pháp lý, ví dụ tính vay.</li>
<li><b>Đề xuất bước nhỏ</b>: xem dự án cuối tuần, gửi bảng so sánh, gọi lại vào ngày cụ thể.</li></ol>
<h3>Kịch bản mẫu chi tiết</h3>
<ul><li><b>"Giá cao quá":</b> "Dạ anh/chị đang so với dự án nào ạ? Em làm giúp mình bảng so sánh tổng tiền thực sau chiết khấu, cách thanh toán và pháp lý của hai bên để anh/chị dễ quyết."</li>
<li><b>"Để suy nghĩ thêm":</b> "Dạ vâng ạ. Anh/chị còn băn khoăn nhất điều gì để em chuẩn bị đúng thông tin đó? Thứ … em gọi lại mình nhé."</li>
<li><b>"Chưa đủ tiền":</b> "Dạ mình có thể vay theo chính sách, em tính giúp vốn tự có và tiền trả hằng tháng; hoặc em gợi ý căn diện tích nhỏ hơn."</li>
<li><b>"Sợ chậm tiến độ":</b> "Dạ em gửi anh/chị ảnh công trường tháng này và lịch thanh toán theo tiến độ, tiền đóng theo mốc luật quy định."</li></ul>
<h3>Lỗi hay gặp</h3>
<ul><li>Cãi lại khách hoặc nói xấu dự án khác.</li>
<li>Hứa lợi nhuận, hứa tăng giá để chốt nhanh.</li>
<li>Bỏ khách sau câu "để suy nghĩ" mà không hẹn ngày gọi lại.</li></ul>';

		$add['marketing-ca-nhan'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'T2', 'chia sẻ bài web' ), array( 'T3', 'story ảnh thật' ), array( 'T4', 'video 30 giây' ), array( 'T5', 'tiến độ / chính sách' ), array( 'T6', 'hỏi thăm khách cũ' ), array( 'Cuối tuần', 'dẫn đi xem' ) ),
			'Một tuần đăng bài cá nhân mẫu'
		) . '<h3>Làm từng bước: 1 tuần đăng bài cá nhân</h3>
<ol><li><b>Thứ 2</b>: chia sẻ 1 bài viết mới trên hiephoangmt.com kèm 2–3 dòng nhận xét của mình.</li>
<li><b>Thứ 3</b>: story ảnh thật công trường / nhà mẫu.</li>
<li><b>Thứ 4</b>: video ngắn 30 giây trả lời 1 câu khách hay hỏi.</li>
<li><b>Thứ 5</b>: bài tiến độ hoặc chính sách mới (ghi rõ nguồn).</li>
<li><b>Thứ 6</b>: nhắn hỏi thăm 5 khách cũ.</li>
<li><b>Cuối tuần</b>: ảnh / video dẫn khách đi xem (không lộ mặt, thông tin khách khi chưa được phép).</li></ol>
<h3>Bài đăng mẫu</h3>
<p><i>"Studio bên biển, vốn bao nhiêu thì mua được? 👉 Giá chỉ từ … (tham khảo, đã gồm VAT). 👉 Vay theo chính sách, chủ đầu tư hỗ trợ lãi … tháng. 👉 Ảnh thật công trường tháng này. Anh chị cần bảng tính vốn, nhắn em qua Zalo nhé."</i> – link trang dự án để ở bình luận đầu.</p>
<h3>Lỗi hay gặp</h3>
<ul><li>Đăng ảnh có logo, chữ chìm của đơn vị khác.</li>
<li>Viết "rẻ nhất", "lời chắc", "cam kết lợi nhuận".</li>
<li>Đăng mã căn, giá từng căn, thông tin khách hàng.</li>
<li>Đăng nhiều rồi bỏ cả tuần không đăng – nên đều mỗi ngày một ít.</li></ul>';

		$add['hoc-mot-du-an'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'Thị trường', 'giá khu vực' ), array( 'Chủ đầu tư', 'niềm tin' ), array( 'Sản phẩm', '3 lý do mua' ), array( 'Mặt bằng', 'chọn căn' ), array( 'Giá', 'tổng tiền' ), array( 'Tiến độ', 'ảnh thật' ), array( 'Q&A', 'khách hỏi' ) ),
			'Học dự án theo đúng thứ tự một buổi tư vấn'
		) . '<h3>Làm từng bước trong 1 buổi học dự án (khoảng 60 phút)</h3>
<ol><li><b>10 phút</b>: đọc phần Thị trường, Chủ đầu tư – ghi 3 ý quan trọng nhất.</li>
<li><b>15 phút</b>: đọc Sản phẩm, tập nói "3 lý do nên mua" thành tiếng.</li>
<li><b>15 phút</b>: mở Mặt bằng, chọn thử căn cho 3 kiểu khách (ở, cho thuê, đầu tư).</li>
<li><b>10 phút</b>: lấy 1 căn, tự lập bảng tổng tiền và vốn tự có.</li>
<li><b>5 phút</b>: đọc tiến độ mới nhất, Q&A.</li>
<li><b>5 phút</b>: làm "Kiểm tra dự án này", sai câu nào đọc lại phần đó.</li></ol>
<h3>Tự kiểm tra trước khi gọi khách</h3>
<ul><li>Nói được dự án ở đâu, của ai, bao nhiêu căn, bàn giao khi nào.</li>
<li>Nói được giá chỉ từ bao nhiêu (tham khảo) và chính sách đang chạy.</li>
<li>Trả lời được 3 câu khách hay hỏi nhất của dự án.</li>
<li>Biết gửi link trang dự án nào trên hiephoangmt.com.</li></ul>
<h3>Lỗi hay gặp</h3>
<ul><li>Chỉ học bảng giá, không hiểu vị trí, chủ đầu tư.</li>
<li>Dùng số liệu cũ, không xem ngày cập nhật chính sách.</li></ul>';

		$add['doc-mat-bang-chon-can'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'Hướng Bắc', 'la bàn' ), array( 'View', 'biển, sông…' ), array( 'Lõi', 'thang, phòng rác' ), array( 'Căn góc', '2 mặt thoáng' ), array( 'Diện tích', 'thông thủy' ), array( 'Ưu – nhược', 'ghi lại' ) ),
			'6 bước đọc một mặt bằng tầng'
		) . '<h3>Làm từng bước khi đọc một mặt bằng tầng</h3>
<ol><li>Tìm <b>la bàn / hướng Bắc</b> trên bản vẽ, xác định hướng từng dãy căn.</li>
<li>Xác định <b>view</b>: dãy nhìn biển, sông, công viên hay nhìn vào tòa khác.</li>
<li>Đánh dấu <b>lõi thang máy, phòng rác, thang thoát hiểm</b>.</li>
<li>Xem <b>căn góc</b> (2 mặt thoáng) và căn giữa.</li>
<li>Đối chiếu diện tích thông thủy từng loại căn.</li>
<li>Ghi ưu – nhược điểm từng dãy trước khi tư vấn.</li></ol>
<h3>Ghép căn theo 3 tình huống mẫu</h3>
<table><tr><th>Khách</th><th>Gợi ý</th><th>Vì sao</th></tr>
<tr><td>Cặp vợ chồng trẻ mua ở</td><td>1PN+ / 2PN tầng trung, xa phòng rác</td><td>Đủ chỗ khi có con, yên tĩnh</td></tr>
<tr><td>Nhà đầu tư cho thuê</td><td>Studio / 1PN view đẹp</td><td>Tổng tiền thấp, dễ cho thuê</td></tr>
<tr><td>Gia đình nhiều thế hệ</td><td>Căn góc 2PN – 3PN</td><td>Hai mặt thoáng, nhiều ánh sáng</td></tr></table>
<h3>Kịch bản mẫu khi giải thích chênh giá</h3>
<p>"Dạ hai căn cùng diện tích nhưng căn này là căn góc, hai mặt thoáng và nhìn thẳng ra biển nên đơn giá cao hơn. Nếu anh/chị ưu tiên giá, căn giữa cùng tầng vẫn đón gió tốt mà tổng tiền thấp hơn ạ."</p>
<h3>Lỗi hay gặp</h3>
<ul><li>So giá hai căn khác diện tích bằng tổng tiền thay vì đơn giá/m².</li>
<li>Không nhắc căn sát thang máy, phòng rác có thể ồn.</li>
<li>Gửi khách mặt bằng có mã căn khi chưa được phép.</li></ul>';

		$add['dung-khu-sale-va-web'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'Câu hỏi', 'hôm nay' ), array( 'Dự án', 'trọng điểm' ), array( 'Đào tạo', '1 bài' ), array( 'Kiểm tra', '10 câu' ), array( 'Tài liệu', 'dùng nội bộ' ) ),
			'20 phút mỗi ngày trong khu Sale'
		) . '<h3>Làm từng bước mỗi ngày trong khu Sale (khoảng 20 phút)</h3>
<ol><li>Mở <b>Tổng quan</b>, làm "Câu hỏi hôm nay".</li>
<li>Xem <b>dự án trọng điểm</b> có chính sách mới không.</li>
<li>Vào <b>Đào tạo</b>, học tiếp 1 bài (hoặc xem lại slide).</li>
<li>Làm <b>Kiểm tra</b> 1 lượt 10 câu – sai câu nào đọc lại bài đó.</li>
<li>Tải tài liệu cần cho khách ở <b>Tài liệu</b> (chỉ dùng nội bộ, không chuyển tiếp ra ngoài).</li></ol>
<h3>Gửi link web cho khách đúng cách</h3>
<ul><li>Mở trang dự án trên hiephoangmt.com, sao chép đường link.</li>
<li>Gửi kèm 1 câu giới thiệu ngắn và 1 câu hỏi: "Anh/chị xem giúp em phần mặt bằng, mình thích dãy view biển hay view thành phố ạ?"</li>
<li>Có bài viết mới phù hợp (tiến độ, chính sách, hướng dẫn) thì gửi thêm bài đó.</li></ul>
<h3>Lỗi hay gặp</h3>
<ul><li>Gửi file nặng thay vì link trang dự án.</li>
<li>Chuyển tài liệu nội bộ cho khách hoặc người ngoài.</li>
<li>Không làm kiểm tra, không biết mình còn hổng phần nào.</li></ul>';

		$add['thu-tuc-nhan-moc-hoa-xuan-hoa-quy'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'Chuẩn bị', 'CCCD, sổ sao y' ), array( 'Ký mẫu', 'đơn + biên bản' ), array( 'Cọc vỉa hè', 'theo hiện trạng' ), array( 'Bàn giao', '7–10 ngày LV' ), array( 'Hoàn cọc', 'xây xong' ) ),
			'5 bước từ hồ sơ đến hoàn cọc vỉa hè'
		) . '<h3>Ví dụ tính tiền cọc vỉa hè</h3>
<p>Ví dụ vỉa hè trước lô đã lát gạch, diện tích ghi trên biên bản là 20 m²: cọc = 20 × 400.000 đ = <b>8 triệu đồng</b>. Nếu vỉa hè mới đổ bê tông, chưa lát gạch: 20 × 200.000 đ = <b>4 triệu đồng</b>. Diện tích thật lấy theo biên bản bàn giao.</p>
<h3>Kịch bản mẫu nhắn khách</h3>
<p>"Dạ trước khi xây, anh/chị cần nhận mốc và bàn giao mặt bằng. Mình chuẩn bị 3 bản sao y CCCD, 3 bản sao y sổ đỏ, ký đơn và biên bản tại văn phòng Ban QLDA, đặt cọc vỉa hè theo hiện trạng. Sau 7–10 ngày làm việc sẽ có lịch bàn giao thực địa. Xây xong làm đơn hoàn cọc ạ."</p>
<h3>Checklist trước khi khách đi làm thủ tục</h3>
<ul><li>Đủ 3 bản sao y CCCD và 3 bản sao y sổ đỏ / HĐ chuyển nhượng.</li>
<li>Đúng tài khoản nhận cọc của dự án (Hòa Xuân hoặc Hòa Quý) theo file hướng dẫn.</li>
<li>Nội dung chuyển khoản đúng mẫu: tên chủ đất + số CCCD + số lô + tên dự án.</li>
<li>Nhắc khách giữ vỉa hè nguyên trạng khi thi công để được hoàn cọc.</li></ul>';

		$add['hoi-dap-thu-tuc-hdmb-sun-property'] = '<h3>Sơ đồ nhanh</h3>' . hh_ct_flow(
			array( array( 'Gửi mẫu', 'HĐMB trước' ), array( 'Giấy tờ', 'CCCD, VNeID…' ), array( 'Kiểm tra', 'book, chiết khấu' ), array( 'Ký', 'nháy mọi trang' ), array( 'Theo dõi', 'xác nhận, hoá đơn' ) ),
			'5 việc sale làm quanh buổi ký HĐMB'
		) . '<h3>Làm từng bước 3 ngày trước buổi ký</h3>
<ol><li>Gửi khách mẫu HĐMB và hồ sơ đính kèm để đọc trước.</li>
<li>Nhắc khách chuẩn bị CCCD, VNeID, đăng ký kết hôn hoặc xác nhận độc thân.</li>
<li>Kiểm tra thông tin nơi cấp CCCD trên VNeID – lỗi hay gặp nhất.</li>
<li>Kiểm tra booking đúng tên, đúng căn, đủ chiết khấu.</li>
<li>Vợ/chồng ở xa: chọn trước cách ký (online, ủy quyền, giấy từ chối tài sản) theo hướng dẫn của chủ đầu tư.</li></ol>
<h3>Trong buổi ký</h3>
<ul><li>Hướng dẫn ký nháy tất cả các trang, ký chính ở trang có tên.</li>
<li>Giữ lại giấy tờ mang về: phiếu hẹn, phiếu tính giá, thông báo nộp tiền.</li>
<li>Giải thích ngắn: VAT không tròn 10% vì không tính trên tiền sử dụng đất.</li></ul>
<h3>Sau buổi ký</h3>
<ul><li>Nhắc khách kiểm tra email xác nhận nộp tiền (có thể vào thư rác).</li>
<li>Ghi lại các mốc thanh toán tiếp theo để nhắc khách đúng hạn.</li></ul>
<h3>Lỗi hay gặp</h3>
<ul><li>Book sai thông tin CCCD, phải làm lại.</li>
<li>Một vợ/chồng đứng tên nhưng thiếu giấy từ chối tài sản của người còn lại.</li>
<li>Hứa khách chắc chắn được ngân hàng cho vay.</li></ul>';

		// Bài gốc không có tiêu đề nhỏ: đổi danh sách chính thành từng phần (mỗi mục 1 tiêu đề) để slide chia đúng phần,
		// rồi mới nối phần chi tiết phía sau.
		$to_h3 = static function ( $body ) {
			if ( false !== stripos( $body, '<h3' ) ) {
				return $body;
			}
			if ( preg_match( '#<dl[^>]*>(.*?)</dl>#isu', $body, $dl ) ) {
				$secs = preg_replace_callback( '#<dt[^>]*>(.*?)</dt>\s*<dd[^>]*>(.*?)</dd>#isu', static fn( $x ) => '<h3>' . trim( preg_replace( '/^\d+\.\s*/u', '', $x[1] ) ) . '</h3><p>' . $x[2] . '</p>', $dl[1] );
				return str_replace( $dl[0], $secs, $body );
			}
			if ( preg_match( '#<(ol|ul)[^>]*>(.*?)</\1>#isu', $body, $ol ) ) {
				$secs = preg_replace_callback( '#<li[^>]*>\s*<b>(.*?)</b>\s*[:–-]?\s*(.*?)</li>#isu', static fn( $x ) => '<h3>' . trim( wp_strip_all_tags( $x[1] ) ) . '</h3><p>' . $x[2] . '</p>', $ol[2] );
				if ( false !== stripos( $secs, '<li' ) ) {
					return $body; // Có mục không bắt đầu bằng chữ đậm – giữ nguyên.
				}
				return str_replace( $ol[0], $secs, $body );
			}
			return $body;
		};
		foreach ( array( 'xu-ly-tu-choi', 'hoc-mot-du-an', 'dung-khu-sale-va-web' ) as $slug ) {
			if ( isset( $lessons[ $slug ] ) ) {
				$lessons[ $slug ][2] = $to_h3( $lessons[ $slug ][2] );
			}
		}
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
		$q   = 'quy-trinh-cham-soc-khach';
		$l   = 'phap-ly-nha-hinh-thanh-trong-tuong-lai';
		$t   = 'thue-phi-mua-ban';
		$v   = 'tinh-von-tu-co-khoan-vay';
		$n   = 'khach-nuoc-ngoai-can-ho-tmdv';
		$x   = 'xu-ly-tu-choi';
		$m   = 'marketing-ca-nhan';
		$h   = 'hoc-mot-du-an';
		$d   = 'doc-mat-bang-chon-can';
		$w   = 'dung-khu-sale-va-web';
		$mc  = 'thu-tuc-nhan-moc-hoa-xuan-hoa-quy';
		$hd  = 'hoi-dap-thu-tuc-hdmb-sun-property';
		$add = array(
			array( 'Cuộc gọi đầu tiên nên kết thúc thế nào?', 'Hẹn rõ bước tiếp theo: gửi căn qua Zalo và giờ gọi lại', array( 'Chào rồi cúp máy', 'Đợi khách tự gọi lại', 'Gửi toàn bộ tài liệu dự án' ), 'Mỗi cuộc gọi phải có bước tiếp theo cụ thể.', $q ),
			array( 'Sau khi hỏi nhu cầu, việc nên làm ngay là gì?', 'Tóm tắt lại nhu cầu để khách xác nhận', array( 'Báo giá căn đắt nhất', 'Kể về các dự án khác', 'Chuyển sang nói chuyện riêng' ), 'Tóm tắt giúp chắc mình hiểu đúng và khách thấy được lắng nghe.', $q ),
			array( 'Căn hợp đồng 3 tỷ, đặt cọc tối đa bao nhiêu?', '150 triệu', array( '300 triệu', '900 triệu', '30 triệu' ), 'Cọc tối đa 5% giá bán: 3 tỷ × 5% = 150 triệu.', $l ),
			array( 'Căn hợp đồng 3 tỷ, trước khi có sổ chủ đầu tư thu tối đa bao nhiêu?', '2,85 tỷ', array( '2,1 tỷ', '3 tỷ', '2,7 tỷ' ), 'Tối đa 95%: 3 tỷ × 95% = 2,85 tỷ; 5% còn lại khi có sổ.', $l ),
			array( 'Khi khách hỏi pháp lý mà mình chưa chắc, nên nói gì?', '"Em kiểm tra và gửi lại anh/chị"', array( '"Dự án có sổ ngay"', '"Pháp lý chuẩn 100%"', 'Đổi sang chủ đề khác' ), 'Không khẳng định điều chưa kiểm tra.', $l ),
			array( 'Kinh phí bảo trì 2% tính trên giá nào?', 'Giá bán chưa VAT', array( 'Giá đã gồm VAT', 'Giá sau khi cộng phí quản lý', 'Giá thuê hằng tháng' ), 'KPBT 2% giá bán căn hộ chưa VAT.', $t ),
			array( 'Bán lại căn giá 2,5 tỷ, thuế TNCN 2% là bao nhiêu?', '50 triệu', array( '25 triệu', '12,5 triệu', '100 triệu' ), '2,5 tỷ × 2% = 50 triệu.', $t ),
			array( 'Vay 2,1 tỷ trong 240 tháng, gốc trả đều mỗi tháng khoảng bao nhiêu?', '8,75 triệu', array( '15,75 triệu', '4,2 triệu', '21 triệu' ), '2,1 tỷ ÷ 240 ≈ 8,75 triệu.', $v ),
			array( 'Tiền trả hằng tháng nên ở mức nào so với thu nhập để an toàn hơn?', 'Khoảng 40–50% thu nhập trở xuống', array( '90% thu nhập', 'Không cần so', 'Gấp đôi thu nhập' ), 'Giữ phần còn lại cho chi tiêu và dự phòng.', $v ),
			array( 'Khi tư vấn "lãi 0%", điều bắt buộc phải nói thêm là?', 'Hết thời gian hỗ trợ khách trả lãi theo ngân hàng', array( 'Ngân hàng không bao giờ thu lãi', 'Khách được miễn gốc', 'Không cần nói gì thêm' ), 'Nói rõ để khách cân đối dòng tiền sau hỗ trợ.', $v ),
			array( 'Việt kiều không còn quốc tịch Việt Nam mua nhà theo điều kiện nào?', 'Như người nước ngoài', array( 'Như người trong nước', 'Không được mua', 'Chỉ mua đất nền' ), 'Không còn quốc tịch VN thì áp dụng điều kiện như người nước ngoài.', $n ),
			array( 'Trước khi giữ căn cho người nước ngoài cần kiểm tra gì?', 'Tòa còn quota 30% – xác nhận bằng văn bản', array( 'Khách có xe hơi không', 'Khách có biết tiếng Việt không', 'Không cần kiểm tra' ), 'Người nước ngoài sở hữu không quá 30% số căn của một tòa.', $n ),
			array( '4 bước trả lời câu từ chối theo thứ tự là?', 'Đồng cảm → Hỏi lại → Thông tin cụ thể → Bước nhỏ tiếp theo', array( 'Cãi lại → Giảm giá → Chốt', 'Im lặng → Cúp máy', 'Hứa lợi nhuận → Chốt ngay' ), 'Không cãi, không vội chốt.', $x ),
			array( 'Khách nói "để suy nghĩ thêm", nên làm gì?', 'Hỏi băn khoăn lớn nhất và hẹn ngày gọi lại', array( 'Bỏ qua khách', 'Gọi liên tục mỗi giờ', 'Hứa giảm giá ngay' ), 'Biết đúng điểm vướng để chuẩn bị thông tin.', $x ),
			array( 'Link trang dự án trong bài đăng Facebook cá nhân nên để ở đâu?', 'Bình luận đầu tiên', array( 'Không cần link', 'Trong ảnh', 'Gửi riêng cho từng người' ), 'Bài chính giữ nội dung, link để ở bình luận đầu.', $m ),
			array( 'Ảnh dẫn khách đi xem dự án cần lưu ý gì?', 'Không lộ mặt, thông tin khách khi chưa được phép', array( 'Ghi rõ tên, số điện thoại khách', 'Đăng cả CCCD khách', 'Không cần lưu ý' ), 'Tôn trọng thông tin cá nhân của khách.', $m ),
			array( 'Học xong một dự án, bước cuối cùng nên làm?', 'Làm "Kiểm tra dự án này", sai câu nào đọc lại phần đó', array( 'Gọi khách ngay không cần kiểm tra', 'Chỉ đọc bảng giá', 'In toàn bộ tài liệu' ), 'Kiểm tra giúp biết mình còn hổng phần nào.', $h ),
			array( 'Trước khi gọi khách của một dự án, tối thiểu phải nói được gì?', 'Vị trí, chủ đầu tư, quy mô, bàn giao, giá chỉ từ, chính sách', array( 'Chỉ tên dự án', 'Chỉ số điện thoại chủ đầu tư', 'Tên các sàn khác' ), 'Đó là những câu khách hỏi đầu tiên.', $h ),
			array( 'Việc đầu tiên khi đọc mặt bằng tầng?', 'Tìm la bàn / hướng Bắc để xác định hướng từng dãy căn', array( 'Đếm số thang máy', 'Xem màu bản vẽ', 'Tìm căn đắt nhất' ), 'Hướng quyết định nắng, gió và view.', $d ),
			array( 'Khách là nhà đầu tư cho thuê, gợi ý căn nào?', 'Studio / 1PN view đẹp', array( 'Căn 3PN lớn nhất', 'Căn sát phòng rác cho rẻ', 'Penthouse' ), 'Tổng tiền thấp, dễ cho thuê.', $d ),
			array( 'Gửi thông tin dự án cho khách nên gửi gì?', 'Link trang dự án trên hiephoangmt.com kèm 1 câu hỏi', array( 'File nặng hàng trăm MB', 'Tài liệu nội bộ', 'Không gửi gì' ), 'Link nhẹ, khách xem được mặt bằng, giá tham khảo, tiến độ.', $w ),
			array( 'Mỗi ngày trong khu Sale nên làm tối thiểu?', 'Câu hỏi hôm nay, học 1 bài, kiểm tra 1 lượt', array( 'Chỉ đăng nhập rồi thoát', 'Tải hết tài liệu về máy', 'Không cần vào' ), 'Khoảng 20 phút mỗi ngày.', $w ),
			array( 'Vỉa hè đã lát gạch 20 m², tiền cọc vỉa hè là bao nhiêu?', '8 triệu đồng', array( '4 triệu đồng', '20 triệu đồng', '400 nghìn đồng' ), '20 m² × 400.000 đ = 8 triệu.', $mc ),
			array( 'Thời gian bàn giao mặt bằng, mốc chỉ giới là bao lâu?', '7 – 10 ngày làm việc kể từ khi đăng ký đặt lịch', array( '1 ngày', '3 tháng', '1 năm' ), 'Không tính Chủ nhật, lễ, tết.', $mc ),
			array( 'Thông tin nào hay bị book sai nhất khi chuẩn bị ký HĐMB?', 'Nơi cấp CCCD', array( 'Màu căn hộ', 'Số tầng tòa nhà', 'Tên dự án' ), 'Kiểm tra nơi cấp trên VNeID trước khi book.', $hd ),
			array( 'Khi ký HĐMB, khách cần ký thế nào?', 'Ký nháy tất cả các trang, ký chính ở trang có tên', array( 'Chỉ ký trang cuối', 'Không cần ký nháy', 'Ký bằng bút chì' ), 'Theo hướng dẫn của chủ đầu tư.', $hd ),
		);
		return array_merge( $qs, $add );
	},
	20
);
