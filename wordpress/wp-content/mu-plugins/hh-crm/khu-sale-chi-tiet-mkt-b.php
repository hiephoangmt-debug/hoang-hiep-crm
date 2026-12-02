<?php
/**
 * Khu Sale – phần chi tiết bổ sung cho khoá Marketing BĐS bài 6 – 10 (anh Hiệp 02/12/2026: "càng chi tiết càng tốt để bạn
 * sale hiểu từng bước"). Nối thêm các mục: làm từng thao tác, ví dụ mẫu, lỗi hay gặp, checklist, bài tập + câu hỏi.
 * Tên nút trên Google Ads / TikTok / Facebook có thể đổi theo bản cập nhật – bài dạy theo ý nghĩa từng mục.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'hh_sale_core_lessons',
	static function ( $lessons ) {
		$fig = static fn( $k, $cap ) => function_exists( 'hh_mkt_fig' ) && function_exists( 'hh_mkt_svg' ) ? hh_mkt_fig( hh_mkt_svg( $k ), $cap ) : '';
		$raw = static fn( $svg, $cap ) => function_exists( 'hh_mkt_fig' ) ? hh_mkt_fig( $svg, $cap ) : '';
		$f   = 'font-family="Inter,Arial,sans-serif"';
		$add = array();

		/* ---------- MKT 6 – Google Tìm kiếm ---------- */
		$cau_truc = '<svg viewBox="0 0 640 230" ' . $f . '>'
			. '<rect x="20" y="10" width="600" height="56" rx="12" fill="#0e223a"/><text x="40" y="36" font-size="15" font-weight="800" fill="#fff">CHIẾN DỊCH TÌM KIẾM</text><text x="40" y="55" font-size="12.5" fill="#fff">ngân sách / ngày · khu vực · ngôn ngữ · chiến lược giá thầu</text>'
			. '<rect x="20" y="84" width="290" height="56" rx="12" fill="#16304f"/><text x="36" y="108" font-size="14" font-weight="800" fill="#fff">NHÓM 1: giá [tên dự án]</text><text x="36" y="127" font-size="12" fill="#fff">từ khoá cùng một ý</text>'
			. '<rect x="330" y="84" width="290" height="56" rx="12" fill="#16304f"/><text x="346" y="108" font-size="14" font-weight="800" fill="#fff">NHÓM 2: mua căn hộ [khu vực]</text><text x="346" y="127" font-size="12" fill="#fff">từ khoá cùng một ý</text>'
			. '<rect x="20" y="158" width="290" height="56" rx="12" fill="#c2410c"/><text x="36" y="182" font-size="13.5" font-weight="800" fill="#fff">Quảng cáo: tiêu đề nói "giá"</text><text x="36" y="201" font-size="12" fill="#fff">→ trang bảng giá dự án</text>'
			. '<rect x="330" y="158" width="290" height="56" rx="12" fill="#c2410c"/><text x="346" y="182" font-size="13.5" font-weight="800" fill="#fff">Quảng cáo: tiêu đề nói "khu vực"</text><text x="346" y="201" font-size="12" fill="#fff">→ trang dự án / bài viết khu vực</text>'
			. '<g stroke="#5d6b7c" stroke-width="2"><path d="M165 66v18M475 66v18M165 140v18M475 140v18"/></g></svg>';
		$add['mkt-6-google-ads'] = '<h3>Làm từng thao tác: tạo chiến dịch Tìm kiếm đầu tiên</h3>'
			. '<ol><li>Vào <b>ads.google.com</b>, đăng nhập bằng tài khoản Google của công ty (anh Hiệp cấp quyền, không tự tạo tài khoản riêng để chạy dự án).</li>'
			. '<li>Bấm <b>+ Chiến dịch mới</b> (nút dấu cộng màu xanh).</li>'
			. '<li>Màn hình hỏi mục tiêu: chọn <b>Khách hàng tiềm năng</b>. Loại chiến dịch: chọn <b>Tìm kiếm</b>.</li>'
			. '<li>Đặt tên chiến dịch rõ ràng, ví dụ: <code>TK – [tên dự án] – 12/2026</code>.</li>'
			. '<li><b>Mạng:</b> bỏ chọn "Mạng hiển thị" để tiền chỉ chạy trên kết quả tìm kiếm.</li>'
			. '<li><b>Vị trí:</b> chọn Việt Nam hoặc các tỉnh/thành khách hay mua; <b>ngôn ngữ:</b> Tiếng Việt (thêm Tiếng Anh nếu nhắm khách nước ngoài).</li>'
			. '<li><b>Ngân sách / ngày</b> và <b>giá thầu:</b> mới chạy để mức nhỏ, chiến lược tối đa hoá lượt bấm hoặc chuyển đổi theo hướng dẫn của anh Hiệp.</li>'
			. '<li>Tạo <b>nhóm quảng cáo</b>: mỗi nhóm một ý (xem hình), dán danh sách từ khoá của nhóm đó.</li>'
			. '<li>Viết quảng cáo: nhập đường dẫn trang đích, 15 tiêu đề, 4 mô tả (mẫu bên dưới).</li>'
			. '<li>Thêm tiện ích (đường dẫn, cuộc gọi), kiểm tra lại, bấm <b>Xuất bản</b>. Google duyệt quảng cáo trước khi chạy.</li></ol>'
			. $raw( $cau_truc, 'Cấu trúc chiến dịch Tìm kiếm: mỗi nhóm một ý từ khoá – quảng cáo nói đúng ý đó – trang đích đúng nội dung' )
			. '<h3>Ví dụ mẫu: danh sách từ khoá và từ khoá phủ định</h3>'
			. '<table><tr><th>Nhóm</th><th>Từ khoá mẫu (thay [tên dự án])</th></tr>'
			. '<tr><td>Giá</td><td>"giá [tên dự án]" · "bảng giá [tên dự án]" · [giá căn hộ [tên dự án]]</td></tr>'
			. '<tr><td>Mua</td><td>"mua căn hộ [tên dự án]" · "căn hộ [tên dự án] bán" · "mở bán [tên dự án]"</td></tr>'
			. '<tr><td>Khu vực</td><td>"căn hộ ven biển đà nẵng" · "căn hộ sơn trà" · "chung cư ngũ hành sơn"</td></tr>'
			. '<tr><td>Phủ định</td><td>tuyển dụng · việc làm · thuê phòng · cho thuê theo ngày · hình nền · mô hình · lừa đảo · review khách sạn</td></tr></table>'
			. '<div class="mk-tip">Ngoặc kép "…" = đối sánh cụm từ, ngoặc vuông […] = đối sánh chính xác, không ngoặc = đối sánh rộng. Mới chạy nên dùng cụm từ và chính xác để kiểm soát tiền.</div>'
			. '<h3>Ví dụ mẫu: tiêu đề và mô tả quảng cáo</h3>'
			. '<p><b>Tiêu đề (mỗi dòng ≤ 30 ký tự):</b></p><ul><li>[Tên dự án] Đà Nẵng</li><li>Nhận Bảng Giá 12/2026</li><li>Giá Chỉ Từ … Tỷ (Tham Khảo)</li><li>Mặt Bằng Từng Tầng Qua Zalo</li><li>Căn Hộ Bên Biển Đà Nẵng</li><li>Hỗ Trợ Vay Theo Chính Sách CĐT</li><li>Đặt Lịch Xem Dự Án</li></ul>'
			. '<p><b>Mô tả (mỗi dòng ≤ 90 ký tự):</b></p><ul><li>Nhận bảng giá, mặt bằng và chính sách mới nhất qua Zalo. Tư vấn chọn căn theo nhu cầu.</li><li>Vị trí, tiện ích, tiến độ thực tế cập nhật hằng tháng. Đặt lịch xem dự án cuối tuần.</li></ul>'
			. '<div class="mk-no">Không viết "rẻ nhất", "cam kết lợi nhuận", "chắc chắn tăng giá" – Google có thể từ chối quảng cáo và vi phạm quy tắc của đội.</div>'
			. '<h3>Lỗi hay gặp và cách sửa</h3>'
			. '<table><tr><th>Lỗi</th><th>Cách sửa</th></tr>'
			. '<tr><td>Tiền hết nhanh, không có lead</td><td>Xem báo cáo "cụm từ tìm kiếm" → thêm từ khoá phủ định cho các lượt tìm không liên quan.</td></tr>'
			. '<tr><td>Quảng cáo dẫn về trang chủ</td><td>Dẫn về đúng trang dự án / bài giá trên hiephoangmt.com.</td></tr>'
			. '<tr><td>Một nhóm chứa đủ loại từ khoá</td><td>Tách nhóm theo ý: giá, mua, khu vực.</td></tr>'
			. '<tr><td>Không biết lead đến từ đâu</td><td>Đặt chuyển đổi và gắn UTM (bài MKT 8).</td></tr></table>'
			. '<h3>Checklist và bài tập</h3>'
			. '<ul><li>☐ Đã tắt Mạng hiển thị.</li><li>☐ Mỗi nhóm một ý, có từ khoá phủ định.</li><li>☐ Đủ 15 tiêu đề, 4 mô tả, có tên dự án.</li><li>☐ Có tiện ích đường dẫn và cuộc gọi.</li><li>☐ Trang đích có form, nút Zalo.</li></ul>'
			. '<p><b>Bài tập:</b> lập 3 nhóm từ khoá (mỗi nhóm 5 từ) và 10 từ khoá phủ định cho 1 dự án đang bán, viết 7 tiêu đề, gửi anh Hiệp duyệt trước khi chạy.</p>';

		/* ---------- MKT 7 – TikTok, video, livestream ---------- */
		$kich_ban = '<svg viewBox="0 0 640 200" ' . $f . '>'
			. '<g font-size="12" fill="#fff">'
			. '<rect x="20" y="20" width="140" height="160" rx="12" fill="#c2410c"/><text x="90" y="46" text-anchor="middle" font-size="14" font-weight="800">CẢNH 1</text><text x="90" y="70" text-anchor="middle">0 – 3 giây</text><text x="90" y="100" text-anchor="middle">Flycam / cận</text><text x="90" y="118" text-anchor="middle">+ câu móc</text>'
			. '<rect x="175" y="20" width="140" height="160" rx="12" fill="#16304f"/><text x="245" y="46" text-anchor="middle" font-size="14" font-weight="800">CẢNH 2</text><text x="245" y="70" text-anchor="middle">3 – 12 giây</text><text x="245" y="100" text-anchor="middle">Vị trí, đường đi</text><text x="245" y="118" text-anchor="middle">bản đồ / biển</text>'
			. '<rect x="330" y="20" width="140" height="160" rx="12" fill="#0e223a"/><text x="400" y="46" text-anchor="middle" font-size="14" font-weight="800">CẢNH 3</text><text x="400" y="70" text-anchor="middle">12 – 25 giây</text><text x="400" y="100" text-anchor="middle">Căn mẫu, view,</text><text x="400" y="118" text-anchor="middle">giá chỉ từ</text>'
			. '<rect x="485" y="20" width="140" height="160" rx="12" fill="#f2551d"/><text x="555" y="46" text-anchor="middle" font-size="14" font-weight="800">CẢNH 4</text><text x="555" y="70" text-anchor="middle">25 – 30 giây</text><text x="555" y="100" text-anchor="middle">Mặt người nói</text><text x="555" y="118" text-anchor="middle">lời mời + Zalo</text>'
			. '</g></svg>';
		$add['mkt-7-tiktok-video'] = '<h3>Làm từng thao tác: quay và đăng 1 video TikTok</h3>'
			. '<ol><li>Viết kịch bản 4 cảnh (mẫu bên dưới) trên giấy hoặc ghi chú điện thoại.</li>'
			. '<li>Quay dọc 9:16, cầm điện thoại ngang ngực, quay mỗi cảnh 5 – 10 giây để dư khi cắt.</li>'
			. '<li>Mở CapCut → <b>Dự án mới</b> → chọn các cảnh theo thứ tự → cắt bớt chỗ thừa.</li>'
			. '<li>Bấm <b>Chữ → Phụ đề tự động</b>, sửa lại chính tả tên dự án, số liệu.</li>'
			. '<li>Thêm nhạc nhỏ (âm lượng thấp hơn giọng nói), chèn chữ "Phối cảnh" lên đoạn dùng ảnh dựng.</li>'
			. '<li>Xuất video, mở TikTok → dấu <b>+</b> → tải video → viết mô tả 1 – 2 câu + 3 – 5 hashtag (không cần nhiều).</li>'
			. '<li>Đăng xong ghim bình luận: "Nhận bảng giá qua Zalo: 0904 567 009" hoặc link trang dự án.</li>'
			. '<li>Sau 2 – 3 ngày xem số liệu: lượt xem, tỉ lệ xem hết, chia sẻ – ghi vào sổ.</li></ol>'
			. $raw( $kich_ban, 'Kịch bản 4 cảnh cho video 30 giây' )
			. '<h3>Ví dụ mẫu: 3 kịch bản copy dùng ngay</h3>'
			. '<table><tr><th>Dạng</th><th>Câu móc (0 – 3 giây)</th><th>Nội dung</th></tr>'
			. '<tr><td>Tiến độ</td><td>"Tháng 12 này [tên dự án] đã lên tới đâu?"</td><td>Flycam công trường, mốc tiến độ, bàn giao dự kiến.</td></tr>'
			. '<tr><td>Giải đáp</td><td>"Vốn bao nhiêu thì mua được căn ở [tên dự án]?"</td><td>Giá chỉ từ (tham khảo), tỷ lệ vay theo chính sách, ví dụ vốn tự có.</td></tr>'
			. '<tr><td>Dẫn đi xem</td><td>"Đi cùng Hiệp xem view từ căn mẫu [tên dự án]"</td><td>Đường vào, sảnh, căn mẫu, view; cuối video mời đặt lịch.</td></tr></table>'
			. '<h3>Làm từng thao tác: chuẩn bị livestream 30 phút</h3>'
			. '<ol><li>Trước 2 ngày: đăng bài báo lịch live, chuẩn bị 5 ý chính và 10 câu hỏi khách hay hỏi kèm câu trả lời.</li>'
			. '<li>Trước 30 phút: thử mạng, sạc pin, dùng giá đỡ điện thoại, micro cài áo, đèn nếu quay trong nhà.</li>'
			. '<li>Phút 0 – 3: chào, giới thiệu bản thân, nói hôm nay xem gì.</li>'
			. '<li>Phút 3 – 20: đi lần lượt vị trí → sản phẩm → tiến độ → chính sách (nói "tham khảo").</li>'
			. '<li>Phút 20 – 30: trả lời bình luận, nhắc cách nhận bảng giá; người thứ 2 ghi lại tên, câu hỏi của người xem.</li>'
			. '<li>Sau live: cắt 2 – 3 đoạn hay nhất thành video ngắn.</li></ol>'
			. '<h3>Lỗi hay gặp và cách sửa</h3>'
			. '<ul><li><b>3 giây đầu là logo, lời chào dài</b> → vào thẳng câu móc.</li><li><b>Không phụ đề</b> → luôn bật phụ đề tự động.</li><li><b>Dùng nhạc, video của người khác</b> → chỉ dùng nhạc trong thư viện của ứng dụng, cảnh tự quay hoặc tài liệu chủ đầu tư cho phép.</li><li><b>Đăng 1 lần rồi bỏ</b> → giữ lịch đều mỗi tuần.</li></ul>'
			. '<div class="mk-no">Không nói "lợi nhuận chắc chắn", không đọc mã căn, không quay mặt khách khi chưa xin phép.</div>'
			. '<h3>Checklist và bài tập</h3><ul><li>☐ Video dọc, có phụ đề, có chữ "Phối cảnh" khi cần.</li><li>☐ Câu móc trong 3 giây đầu.</li><li>☐ Ghim bình luận có số Zalo / link.</li></ul><p><b>Bài tập:</b> quay 1 video "Giải đáp" 30 giây cho dự án đang bán, gửi nhóm góp ý trước khi đăng.</p>';

		/* ---------- MKT 8 – Đo lường ---------- */
		$utm = '<svg viewBox="0 0 640 170" ' . $f . '>'
			. '<rect x="20" y="20" width="600" height="44" rx="10" fill="#fff" stroke="#d5dce6"/>'
			. '<text x="34" y="47" font-size="11.5" fill="#0e223a">…/du-an/[ten-du-an]/<tspan fill="#c2410c" font-weight="700">?utm_source=facebook</tspan><tspan fill="#16304f" font-weight="700">&amp;utm_medium=paid</tspan><tspan fill="#f2551d" font-weight="700">&amp;utm_campaign=du-an-12</tspan></text>'
			. '<g font-size="13" font-weight="700"><rect x="20" y="90" width="190" height="60" rx="10" fill="#c2410c"/><text x="115" y="116" text-anchor="middle" fill="#fff">utm_source</text><text x="115" y="136" text-anchor="middle" fill="#fff" font-weight="400" font-size="12">khách đến từ đâu</text>'
			. '<rect x="225" y="90" width="190" height="60" rx="10" fill="#16304f"/><text x="320" y="116" text-anchor="middle" fill="#fff">utm_medium</text><text x="320" y="136" text-anchor="middle" fill="#fff" font-weight="400" font-size="12">trả tiền hay tự nhiên</text>'
			. '<rect x="430" y="90" width="190" height="60" rx="10" fill="#f2551d"/><text x="525" y="116" text-anchor="middle" fill="#fff">utm_campaign</text><text x="525" y="136" text-anchor="middle" fill="#fff" font-weight="400" font-size="12">tên chiến dịch</text></g></svg>';
		$add['mkt-8-do-luong'] = '<h3>Làm từng thao tác: tạo link có UTM</h3>'
			. '<ol><li>Copy đường dẫn trang đích, ví dụ trang dự án trên hiephoangmt.com.</li>'
			. '<li>Thêm dấu <code>?</code> rồi lần lượt 3 phần: <code>utm_source</code> (nơi đăng), <code>utm_medium</code> (paid / social / zalo), <code>utm_campaign</code> (tên dự án + tháng).</li>'
			. '<li>Nối các phần bằng dấu <code>&amp;</code>, viết thường, không dấu, không khoảng trắng (dùng gạch nối).</li>'
			. '<li>Dán link vào ô "URL trang web" của quảng cáo hoặc vào bài đăng.</li>'
			. '<li>Bấm thử link trên điện thoại: trang phải mở đúng, form hoạt động.</li></ol>'
			. $raw( $utm, 'Một link có UTM gồm 3 phần chính' )
			. '<h3>Ví dụ mẫu: bảng đặt tên thống nhất</h3>'
			. '<table><tr><th>Nơi đăng</th><th>utm_source</th><th>utm_medium</th><th>utm_campaign (ví dụ)</th></tr>'
			. '<tr><td>Quảng cáo Facebook</td><td>facebook</td><td>paid</td><td>ten-du-an-12-2026</td></tr>'
			. '<tr><td>Bài đăng trang cá nhân</td><td>facebook</td><td>social</td><td>ten-du-an-12-2026</td></tr>'
			. '<tr><td>Quảng cáo Google</td><td>google</td><td>cpc</td><td>ten-du-an-12-2026</td></tr>'
			. '<tr><td>Gửi Zalo khách cũ</td><td>zalo</td><td>message</td><td>ten-du-an-12-2026</td></tr>'
			. '<tr><td>Video TikTok</td><td>tiktok</td><td>social</td><td>ten-du-an-12-2026</td></tr></table>'
			. '<div class="mk-tip">Cả nhóm dùng chung một cách đặt tên – nếu mỗi người viết một kiểu (Facebook, fb, FB) thì báo cáo bị tách vụn, không cộng lại được.</div>'
			. '<h3>Làm từng thao tác: đối chiếu lead cuối tuần</h3>'
			. '<ol><li>Mở báo cáo quảng cáo, ghi số lead của từng chiến dịch trong tuần.</li><li>Đếm số khách thật đã gọi được (nghe máy, đúng nhu cầu).</li><li>Ghi số khách hẹn xem dự án và đặt cọc.</li><li>So 3 con số; chênh nhiều thì báo anh Hiệp kiểm tra form, Pixel, số điện thoại ảo.</li></ol>'
			. '<h3>Lỗi hay gặp và cách sửa</h3>'
			. '<ul><li><b>Link UTM có dấu cách, chữ có dấu</b> → viết lại không dấu, dùng gạch nối.</li><li><b>Gửi khách link rút gọn không rõ nguồn</b> → luôn dùng link gốc có UTM.</li><li><b>Tự sửa mã Pixel trên web</b> → không tự sửa; web do anh Hiệp quản lý, báo lỗi để được xử lý.</li></ul>'
			. '<h3>Checklist và bài tập</h3><ul><li>☐ Mọi link quảng cáo đều có UTM đúng quy ước.</li><li>☐ Cuối tuần đã đối chiếu lead ↔ khách thật ↔ cọc.</li></ul><p><b>Bài tập:</b> tạo 5 link UTM cho 5 nơi đăng của cùng 1 dự án theo bảng mẫu, gửi nhóm kiểm tra.</p>';

		/* ---------- MKT 9 – Tệp khách nâng cao ---------- */
		$ab = '<svg viewBox="0 0 640 216" ' . $f . '>'
			. '<rect x="20" y="20" width="280" height="160" rx="14" fill="#fff" stroke="#16304f" stroke-width="2"/><rect x="20" y="20" width="280" height="36" rx="14" fill="#16304f"/><text x="160" y="44" text-anchor="middle" font-size="14" font-weight="800" fill="#fff">MẪU A</text>'
			. '<text x="40" y="84" font-size="13" fill="#0e223a">Ảnh: phối cảnh tòa tháp</text><text x="40" y="108" font-size="13" fill="#0e223a">Chữ: giống B</text><text x="40" y="132" font-size="13" fill="#0e223a">Đối tượng, ngân sách: giống B</text>'
			. '<rect x="340" y="20" width="280" height="160" rx="14" fill="#fff" stroke="#c2410c" stroke-width="2"/><rect x="340" y="20" width="280" height="36" rx="14" fill="#c2410c"/><text x="480" y="44" text-anchor="middle" font-size="14" font-weight="800" fill="#fff">MẪU B</text>'
			. '<text x="360" y="84" font-size="13" fill="#0e223a">Ảnh: <tspan font-weight="700" fill="#c2410c">ảnh thật view biển</tspan></text><text x="360" y="108" font-size="13" fill="#0e223a">Chữ: giống A</text><text x="360" y="132" font-size="13" fill="#0e223a">Đối tượng, ngân sách: giống A</text>'
			. '<text x="320" y="206" text-anchor="middle" font-size="12" fill="#5d6b7c">Chỉ khác ẢNH → mẫu nào có CPL và tỷ lệ chốt tốt hơn thì giữ</text></svg>';
		$add['mkt-9-tep-khach'] = '<h3>Làm từng thao tác: tạo tệp người xem video 50%</h3>'
			. '<ol><li>Trong Trình quản lý quảng cáo, mở mục <b>Đối tượng</b>.</li><li>Bấm <b>Tạo đối tượng → Đối tượng tuỳ chỉnh</b>.</li><li>Chọn nguồn <b>Video</b>, chọn mức "người đã xem ít nhất 50%".</li><li>Chọn các video của dự án, thời gian 30 – 90 ngày, đặt tên: <code>Xem50 – [tên dự án] – 90 ngày</code>.</li><li>Bấm Tạo; tệp cần đủ người mới dùng được, nếu báo "quá nhỏ" thì chờ thêm.</li></ol>'
			. '<h3>Làm từng thao tác: tạo đối tượng tương tự</h3>'
			. '<ol><li>Mục Đối tượng → <b>Tạo đối tượng → Đối tượng tương tự</b>.</li><li>Nguồn: tệp khách đã để lại số hoặc tệp xem video ở trên.</li><li>Vị trí: Việt Nam; kích thước: bắt đầu 1% (giống nhất).</li><li>Dùng tệp này ở tầng Nhóm quảng cáo của một chiến dịch mới, giữ nguyên quảng cáo đang tốt.</li></ol>'
			. '<h3>Ví dụ mẫu: thử A/B đúng cách</h3>'
			. $raw( $ab, 'Thử A/B: hai mẫu chỉ khác đúng một yếu tố' )
			. '<table><tr><th>Lần thử</th><th>Yếu tố đổi</th><th>Giữ nguyên</th></tr><tr><td>1</td><td>Ảnh (phối cảnh ↔ ảnh thật)</td><td>Chữ, đối tượng, ngân sách</td></tr><tr><td>2</td><td>Câu đầu tiên</td><td>Ảnh thắng ở lần 1, đối tượng</td></tr><tr><td>3</td><td>Câu hỏi lọc trong biểu mẫu</td><td>Ảnh, chữ đã thắng</td></tr></table>'
			. '<h3>Lỗi hay gặp và cách sửa</h3>'
			. '<ul><li><b>Đổi nhiều thứ cùng lúc</b> → không biết thứ gì tạo khác biệt; mỗi lần đổi 1 thứ.</li><li><b>Tệp nóng và tệp mới chạy chung một quảng cáo</b> → tách chiến dịch, nội dung riêng cho tệp nóng.</li><li><b>Chia sẻ file số điện thoại khách ra ngoài</b> → tuyệt đối không; dữ liệu khách chỉ dùng trong tài khoản công ty.</li></ul>'
			. '<h3>Checklist và bài tập</h3><ul><li>☐ Tên tệp rõ: nguồn – dự án – số ngày.</li><li>☐ Quảng cáo cho tệp nóng có thông tin mới.</li><li>☐ Thử A/B chỉ đổi 1 yếu tố, cùng ngân sách, cùng thời gian.</li></ul><p><b>Bài tập:</b> viết 2 nội dung bám đuổi cho tệp nóng của 1 dự án (1 về tiến độ, 1 về chính sách tháng), gửi anh Hiệp duyệt.</p>';

		/* ---------- MKT 10 – Kế hoạch tuần ---------- */
		$cham = '<svg viewBox="0 0 640 170" ' . $f . '>'
			. '<path d="M40 90h560" stroke="#d5dce6" stroke-width="6"/>'
			. '<g text-anchor="middle"><circle cx="70" cy="90" r="26" fill="#c2410c"/><text x="70" y="96" font-size="13" font-weight="800" fill="#fff">N1</text><text x="70" y="140" font-size="12" fill="#0e223a">Gọi + gửi link</text>'
			. '<circle cx="200" cy="90" r="26" fill="#16304f"/><text x="200" y="96" font-size="13" font-weight="800" fill="#fff">N3</text><text x="200" y="140" font-size="12" fill="#0e223a">Video tiến độ</text>'
			. '<circle cx="330" cy="90" r="26" fill="#0e223a"/><text x="330" y="96" font-size="13" font-weight="800" fill="#fff">N7</text><text x="330" y="140" font-size="12" fill="#0e223a">Mời xem / sự kiện</text>'
			. '<circle cx="460" cy="90" r="26" fill="#f2551d"/><text x="460" y="96" font-size="13" font-weight="800" fill="#fff">N14</text><text x="460" y="140" font-size="12" fill="#0e223a">Hỏi lại băn khoăn</text>'
			. '<circle cx="580" cy="90" r="26" fill="#ff8a3d"/><text x="580" y="96" font-size="12" font-weight="800" fill="#fff">Tháng</text><text x="580" y="140" font-size="12" fill="#0e223a">Tin mới</text></g>'
			. '<text x="320" y="36" text-anchor="middle" font-size="13" font-weight="700" fill="#c2410c">Lịch chạm khách sau cuộc gọi đầu</text></svg>';
		$add['mkt-10-ke-hoach'] = '<h3>Làm từng thao tác: lập kế hoạch 1 tháng cho 1 dự án</h3>'
			. '<ol><li>Chọn 1 dự án và 1 – 2 nhóm khách chính (bài MKT 1).</li><li>Liệt kê nội dung cả tháng: 12 bài đăng, 8 video ngắn, 4 bài chia sẻ link web.</li><li>Xếp lịch vào từng ngày theo mẫu tuần (bài này).</li><li>Chia ngân sách quảng cáo theo hướng dẫn của anh Hiệp: phần lớn cho kênh đã ra khách, phần nhỏ để thử.</li><li>Đặt trước mức "chi phí 1 khách cọc" chấp nhận được.</li><li>Mỗi chủ nhật ghi sổ: tiền chạy – lead – nghe máy – xem nhà – cọc.</li><li>Cuối tháng tổng kết: giữ cái hiệu quả, bỏ cái kém, lên kế hoạch tháng sau.</li></ol>'
			. '<h3>Ví dụ mẫu: bảng kế hoạch tuần</h3>'
			. '<table><tr><th>Ngày</th><th>Nội dung</th><th>Kênh</th><th>Ghi chú</th></tr>'
			. '<tr><td>Thứ 2</td><td>Xem số liệu tuần trước, tắt mẫu kém</td><td>Quảng cáo</td><td>Ghi sổ</td></tr>'
			. '<tr><td>Thứ 3</td><td>Quay 2 video: tiến độ + giải đáp</td><td>TikTok, Facebook</td><td>Có phụ đề</td></tr>'
			. '<tr><td>Thứ 4</td><td>Bài đăng tiến độ, ảnh thật</td><td>Trang cá nhân, Zalo</td><td>Link web có UTM</td></tr>'
			. '<tr><td>Thứ 5</td><td>Thử 1 mẫu quảng cáo mới</td><td>Facebook / Google</td><td>Đổi 1 yếu tố</td></tr>'
			. '<tr><td>Thứ 6</td><td>Gọi lại khách cũ (chạm lần 2, 3)</td><td>Điện thoại, Zalo</td><td>Ghi chú từng khách</td></tr>'
			. '<tr><td>Thứ 7</td><td>Dẫn khách xem dự án / nhà mẫu</td><td>Gặp trực tiếp</td><td>Hẹn trước 2 khung giờ</td></tr>'
			. '<tr><td>Chủ nhật</td><td>Tổng kết tuần</td><td>Sổ theo dõi</td><td>Lead → cọc</td></tr></table>'
			. '<h3>Làm từng thao tác: nuôi khách nhiều lần chạm</h3>'
			. $raw( $cham, 'Mỗi lần chạm có một lý do mới – không nhắn lặp lại' )
			. '<ul><li><b>Ngày 1:</b> gọi trong 15 phút khi có số, gửi link trang dự án.</li><li><b>Ngày 3:</b> gửi video tiến độ thật: "Em gửi anh/chị công trường tháng này ạ".</li><li><b>Ngày 7:</b> mời xem dự án hoặc sự kiện có lịch cụ thể.</li><li><b>Ngày 14:</b> hỏi băn khoăn còn lại, đưa thông tin đúng điểm đó.</li><li><b>Hằng tháng:</b> chính sách mới, tiến độ mới, bài viết hữu ích trên web.</li></ul>'
			. '<h3>Lỗi hay gặp và cách sửa</h3>'
			. '<ul><li><b>Làm dồn đầu tháng rồi bỏ</b> → chia đều theo tuần.</li><li><b>Không ghi sổ</b> → không biết kênh nào ra khách thật; ghi mỗi chủ nhật.</li><li><b>Nhắn khách cùng một câu nhiều lần</b> → mỗi lần chạm có thông tin mới.</li></ul>'
			. '<h3>Checklist và bài tập</h3><ul><li>☐ Có kế hoạch 4 tuần cho 1 dự án.</li><li>☐ Có mức chi phí 1 khách cọc chấp nhận được.</li><li>☐ Có sổ theo dõi tuần.</li></ul><p><b>Bài tập:</b> lập bảng kế hoạch tuần tới theo mẫu cho dự án đang bán, gửi anh Hiệp góp ý.</p>';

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
				// MKT 6.
				array( 'Mỗi mô tả trong quảng cáo tìm kiếm thích ứng dài tối đa bao nhiêu ký tự?', '90 ký tự', array( '30 ký tự', '15 ký tự', '300 ký tự' ), 'Tiêu đề ≤ 30 ký tự, mô tả ≤ 90 ký tự, tối đa 4 mô tả.', 'mkt-6-google-ads' ),
				array( 'Viết từ khoá "giá căn hộ" trong ngoặc kép là kiểu đối sánh nào?', 'Đối sánh cụm từ', array( 'Đối sánh chính xác', 'Đối sánh rộng', 'Từ khoá phủ định' ), 'Ngoặc kép = cụm từ, ngoặc vuông = chính xác, không ngoặc = rộng.', 'mkt-6-google-ads' ),
				array( 'Vì sao nên tách nhóm quảng cáo theo ý (giá, mua, khu vực)?', 'Để quảng cáo và trang đích nói đúng ý khách vừa tìm', array( 'Để tốn nhiều tiền hơn', 'Vì Google bắt buộc 3 nhóm', 'Để ẩn quảng cáo đối thủ' ), 'Từ khoá – quảng cáo – trang đích cùng một ý thì khách dễ để lại số.', 'mkt-6-google-ads' ),
				// MKT 7.
				array( 'Ghim bình luận sau khi đăng video nên ghi gì?', 'Số Zalo hoặc link trang dự án để nhận bảng giá', array( 'Mã căn đang trống', 'Cam kết lợi nhuận', 'Để trống' ), 'Người xem quan tâm cần thấy ngay cách liên hệ.', 'mkt-7-tiktok-video' ),
				array( 'Trước livestream 2 ngày nên làm gì?', 'Đăng bài báo lịch live và chuẩn bị câu hỏi – trả lời', array( 'Không cần chuẩn bị', 'Chỉ mua đèn mới', 'Xoá các video cũ' ), 'Báo trước để có người xem, chuẩn bị nội dung để không bị bí.', 'mkt-7-tiktok-video' ),
				// MKT 8.
				array( 'Trong link UTM, phần utm_source cho biết điều gì?', 'Khách đến từ đâu (facebook, google, zalo…)', array( 'Tên chiến dịch', 'Giá căn hộ', 'Tên sale' ), 'utm_source = nguồn, utm_medium = loại kênh, utm_campaign = tên chiến dịch.', 'mkt-8-do-luong' ),
				array( 'Vì sao cả nhóm phải đặt tên UTM thống nhất?', 'Để báo cáo cộng dồn đúng, không bị tách vụn', array( 'Để link đẹp hơn', 'Vì Google bắt buộc chữ in hoa', 'Không cần thống nhất' ), 'Facebook, fb, FB sẽ thành 3 nguồn khác nhau trong báo cáo.', 'mkt-8-do-luong' ),
				// MKT 9.
				array( 'Đặt tên tệp khách tuỳ chỉnh thế nào cho dễ quản lý?', 'Nguồn – dự án – số ngày, ví dụ "Xem50 – [tên dự án] – 90 ngày"', array( 'Đặt tên ngẫu nhiên', 'Dùng tên khách hàng', 'Không cần đặt tên' ), 'Tên rõ giúp chọn đúng tệp khi tạo quảng cáo.', 'mkt-9-tep-khach' ),
				array( 'Thử A/B lần 1 đổi ảnh, lần 2 nên làm gì?', 'Giữ ảnh đã thắng, chỉ đổi câu đầu tiên', array( 'Đổi lại tất cả', 'Quay về ảnh thua', 'Dừng thử nghiệm' ), 'Mỗi lần đổi 1 yếu tố, giữ những gì đã thắng.', 'mkt-9-tep-khach' ),
				// MKT 10.
				array( 'Ngày ghi sổ tổng kết trong tuần mẫu là ngày nào?', 'Chủ nhật', array( 'Thứ 2', 'Thứ 4', 'Không cần ghi' ), 'Chủ nhật tổng kết lead → cọc, thứ 2 dựa vào đó tắt mẫu kém.', 'mkt-10-ke-hoach' ),
				array( 'Khi chạm khách ngày 3 nên gửi gì?', 'Video tiến độ thật của dự án', array( 'Lặp lại tin nhắn ngày 1', 'Bảng mã căn', 'Không liên hệ' ), 'Mỗi lần chạm có lý do mới: tiến độ, sự kiện, chính sách.', 'mkt-10-ke-hoach' ),
			)
		);
	},
	20
);
