<?php
/**
 * Khu Sale – Khoá "Marketing bất động sản" từ cơ bản đến nâng cao (anh Hiệp 02/12/2026: "đăng nhập vào sẽ có các bài đào tạo
 * từng bước, có câu hỏi đảo – cách MKT trong bất động sản, hình ảnh minh hoạ dễ nhất, chỉ từng bước nhất").
 * - 10 bài, mỗi bài chia Bước 1, 2, 3… có hình minh hoạ vẽ sẵn (SVG, không dùng ảnh chụp màn hình bên thứ ba).
 * - Cuối mỗi bài: "Kiểm tra bài này" – câu hỏi của bài, thứ tự câu và đáp án xáo lại mỗi lần làm (khu-sale-dao-tao.php).
 * - Câu hỏi cũng vào ngân hàng câu chung của bài kiểm tra 10 câu.
 * Tên nút, mục trong Trình quản lý quảng cáo Meta / Google Ads có thể đổi theo bản cập nhật của nền tảng – dạy theo ý nghĩa.
 */

defined( 'ABSPATH' ) || exit;

/** Khung "Bước n" + hình minh hoạ. */
function hh_mkt_step( $n, $title, $html ) {
	// Dấu <!--mko-->…<!--/mko--> / <!--mkc-->…<!--/mkc-->: trang trình chiếu bỏ phần khung này, giữ tiêu đề bước + nội dung.
	return '<!--mko--><div class="mk-step"><div class="mk-n">' . (int) $n . '</div><div class="mk-b"><!--/mko--><h3>Bước ' . (int) $n . ' – ' . esc_html( $title ) . '</h3>' . $html . '<!--mkc--></div></div><!--/mkc-->';
}

/** Khung hình minh hoạ có chú thích. */
function hh_mkt_fig( $svg, $cap ) {
	return '<figure class="mk-fig">' . $svg . '<figcaption>' . esc_html( $cap ) . '</figcaption></figure>';
}

/** CSS riêng của khoá (chèn 1 lần ở đầu mỗi bài). */
function hh_mkt_css() {
	return '<style>
.mk-step{display:flex;gap:14px;align-items:flex-start;margin:18px 0;padding-top:14px;border-top:1px dashed #e3e8ef}
.mk-n{flex:0 0 38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#f2551d,#ff8a3d);color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;font-size:17px}
.mk-b{flex:1;min-width:0}.mk-b h3{margin:4px 0 6px !important}
.mk-fig{margin:10px 0;background:#f7f9fc;border:1px solid #e3e8ef;border-radius:12px;padding:12px;overflow-x:auto}
.mk-fig svg{display:block;width:100%;max-width:720px;height:auto;margin:0 auto}
.mk-fig figcaption{font-size:13px;color:#5d6b7c;text-align:center;margin-top:6px}
.mk-goal{background:#0e223a;color:#fff;border-radius:12px;padding:12px 16px;margin:6px 0 4px}.mk-goal b{color:#ffb38a}
.mk-tip{background:#fff7f2;border:1px solid #ffd9c4;border-radius:10px;padding:10px 14px;margin:10px 0;font-size:14.5px}
.mk-no{background:#fdecea;border:1px solid #f5c2bd;border-radius:10px;padding:10px 14px;margin:10px 0;font-size:14.5px}
.mk-calc{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px;margin:10px 0}
.mk-calc label{font-size:13px;color:#5d6b7c;display:block}.mk-calc input{width:100%;padding:8px 10px;border:1.5px solid #e3e8ef;border-radius:8px;font:inherit}
.mk-out{background:#e8f7ee;border-radius:10px;padding:10px 14px;font-weight:600}
</style>';
}

/** Thư viện hình minh hoạ (SVG tự vẽ). */
function hh_mkt_svg( $k ) {
	$f = 'font-family="Inter,Arial,sans-serif"';
	switch ( $k ) {
		case 'pheu':
			return '<svg viewBox="0 0 640 300" ' . $f . '><g text-anchor="middle" font-size="15" font-weight="700" fill="#fff">'
				. '<path d="M40 20h560l-50 52H90z" fill="#0e223a"/><text x="320" y="52">1. THẤY – quảng cáo, bài đăng, Google</text>'
				. '<path d="M95 78h450l-45 52H140z" fill="#16304f"/><text x="320" y="110">2. QUAN TÂM – xem web, video, hỏi giá</text>'
				. '<path d="M145 136h350l-40 52H185z" fill="#c2410c"/><text x="320" y="168">3. ĐỂ LẠI SỐ (lead)</text>'
				. '<path d="M190 194h260l-35 48H225z" fill="#f2551d"/><text x="320" y="224">4. XEM NHÀ MẪU / DỰ ÁN</text>'
				. '<path d="M230 248h180l-30 44h-120z" fill="#ff8a3d"/><text x="320" y="276">5. ĐẶT CỌC</text></g></svg>';
		case 'khach':
			$c = static fn( $x, $t1, $t2, $col ) => '<g transform="translate(' . $x . ',20)"><rect width="140" height="190" rx="14" fill="#fff" stroke="#e3e8ef"/><circle cx="70" cy="52" r="26" fill="' . $col . '"/><rect x="40" y="82" width="60" height="44" rx="18" fill="' . $col . '"/><text x="70" y="152" text-anchor="middle" font-size="14" font-weight="700" fill="#0e223a">' . $t1 . '</text><text x="70" y="172" text-anchor="middle" font-size="12" fill="#5d6b7c">' . $t2 . '</text></g>';
			return '<svg viewBox="0 0 640 230" ' . $f . '>' . $c( 10, 'Mua để ở', 'gần trường, chợ', '#0e223a' ) . $c( 170, 'Đầu tư', 'chờ tăng giá', '#c2410c' ) . $c( 330, 'Cho thuê', 'studio, gần biển', '#f2551d' ) . $c( 490, 'Ở xa / Việt kiều', 'HN, HCM, nước ngoài', '#16304f' ) . '</svg>';
		case 'baidang':
			return '<svg viewBox="0 0 760 330" ' . $f . '><rect x="150" y="10" width="340" height="310" rx="14" fill="#fff" stroke="#d5dce6"/>'
				. '<circle cx="180" cy="40" r="14" fill="#0e223a"/><rect x="202" y="30" width="110" height="9" rx="4" fill="#0e223a"/><rect x="202" y="44" width="70" height="7" rx="3" fill="#b9c6d6"/>'
				. '<rect x="166" y="66" width="250" height="11" rx="5" fill="#f2551d"/><rect x="166" y="84" width="290" height="8" rx="4" fill="#b9c6d6"/><rect x="166" y="98" width="270" height="8" rx="4" fill="#b9c6d6"/><rect x="166" y="112" width="200" height="8" rx="4" fill="#b9c6d6"/>'
				. '<rect x="166" y="130" width="308" height="140" rx="8" fill="#16304f"/><path d="M180 255l60-60 40 40 50-70 70 90z" fill="#ff8a3d" opacity=".85"/><circle cx="430" cy="160" r="14" fill="#ffd9c4"/>'
				. '<rect x="166" y="282" width="140" height="26" rx="13" fill="#f2551d"/><text x="236" y="300" text-anchor="middle" font-size="12" font-weight="700" fill="#fff">Nhắn Zalo nhận giá</text>'
				. '<g font-size="13" font-weight="700" fill="#c2410c"><text x="500" y="76">① Câu đầu: lợi ích / con số</text><text x="500" y="106">② 3 – 5 ý ngắn, có nguồn</text><text x="500" y="205">③ Ảnh thật trước</text><text x="500" y="299">④ Lời mời rõ ràng</text></g>'
				. '<g stroke="#c2410c" stroke-width="1.5"><path d="M420 72h76"/><path d="M460 102h36"/><path d="M476 200h20"/><path d="M310 295h186"/></g>'
				. '<g font-size="13" font-weight="700" fill="#0e223a" text-anchor="end"><text x="140" y="44">Tên trang</text><text x="140" y="200">1 ảnh = 1 ý</text></g></svg>';
		case 'video':
			$b = static fn( $x, $w, $col, $t, $s ) => '<rect x="' . $x . '" y="60" width="' . $w . '" height="60" rx="10" fill="' . $col . '"/><text x="' . ( $x + $w / 2 ) . '" y="88" text-anchor="middle" font-size="14" font-weight="700" fill="#fff">' . $t . '</text><text x="' . ( $x + $w / 2 ) . '" y="106" text-anchor="middle" font-size="11" fill="#fff">' . $s . '</text>';
			return '<svg viewBox="0 0 640 170" ' . $f . '><text x="20" y="36" font-size="14" font-weight="700" fill="#0e223a">Video 30 giây</text>'
				. $b( 20, 150, '#c2410c', 'GIÂY 0 – 3', 'câu móc gây chú ý' ) . $b( 176, 300, '#16304f', 'GIÂY 3 – 25', 'vị trí → sản phẩm → giá chỉ từ' ) . $b( 482, 138, '#f2551d', 'GIÂY 25 – 30', 'lời mời + số Zalo' )
				. '<text x="20" y="150" font-size="12" fill="#5d6b7c">Quay dọc 9:16 · có phụ đề (nhiều người xem không bật tiếng) · ghi rõ "phối cảnh" khi dùng ảnh dựng</text></svg>';
		case 'tang-ads':
			$r = static fn( $y, $col, $t, $s ) => '<rect x="20" y="' . $y . '" width="600" height="62" rx="12" fill="' . $col . '"/><text x="40" y="' . ( $y + 28 ) . '" font-size="16" font-weight="800" fill="#fff">' . $t . '</text><text x="40" y="' . ( $y + 49 ) . '" font-size="13" fill="#fff">' . $s . '</text>';
			return '<svg viewBox="0 0 640 260" ' . $f . '>' . $r( 10, '#0e223a', 'TẦNG 1 · CHIẾN DỊCH', 'Chọn MỤC TIÊU: Khách hàng tiềm năng (nhận số điện thoại)' ) . '<path d="M320 72v14" stroke="#5d6b7c" stroke-width="2"/>'
				. $r( 90, '#16304f', 'TẦNG 2 · NHÓM QUẢNG CÁO', 'NGÂN SÁCH / ngày · KHU VỰC · ĐỘ TUỔI · VỊ TRÍ HIỂN THỊ · LỊCH CHẠY' ) . '<path d="M320 152v14" stroke="#5d6b7c" stroke-width="2"/>'
				. $r( 170, '#c2410c', 'TẦNG 3 · QUẢNG CÁO', 'ẢNH / VIDEO · NỘI DUNG CHỮ · NÚT BẤM · BIỂU MẪU thu số' ) . '<text x="320" y="252" text-anchor="middle" font-size="12" fill="#5d6b7c">1 chiến dịch → nhiều nhóm → mỗi nhóm nhiều quảng cáo</text></svg>';
		case 'muc-tieu':
			$o = static fn( $y, $t, $on ) => '<rect x="40" y="' . $y . '" width="300" height="34" rx="8" fill="' . ( $on ? '#fff1ea' : '#fff' ) . '" stroke="' . ( $on ? '#f2551d' : '#d5dce6' ) . '" stroke-width="' . ( $on ? 2.5 : 1 ) . '"/><circle cx="60" cy="' . ( $y + 17 ) . '" r="7" fill="' . ( $on ? '#f2551d' : '#fff' ) . '" stroke="#5d6b7c"/><text x="78" y="' . ( $y + 22 ) . '" font-size="14" fill="#0e223a"' . ( $on ? ' font-weight="700"' : '' ) . '>' . $t . '</text>';
			return '<svg viewBox="0 0 640 290" ' . $f . '><rect x="20" y="10" width="600" height="270" rx="14" fill="#fff" stroke="#d5dce6"/><text x="40" y="40" font-size="15" font-weight="800" fill="#0e223a">Chọn mục tiêu chiến dịch</text>'
				. $o( 54, 'Nhận biết', false ) . $o( 92, 'Lưu lượng truy cập', false ) . $o( 130, 'Lượt tương tác', false ) . $o( 168, 'Khách hàng tiềm năng', true ) . $o( 206, 'Quảng bá ứng dụng', false ) . $o( 244, 'Doanh số', false )
				. '<text x="370" y="180" font-size="14" font-weight="700" fill="#c2410c">← Bán BĐS: chọn mục này</text><text x="370" y="202" font-size="12" fill="#5d6b7c">Facebook tìm người hay điền form,</text><text x="370" y="220" font-size="12" fill="#5d6b7c">để lại số điện thoại</text></svg>';
		case 'form':
			return '<svg viewBox="0 0 640 330" ' . $f . '><rect x="200" y="10" width="240" height="310" rx="22" fill="#0e223a"/><rect x="212" y="30" width="216" height="276" rx="12" fill="#fff"/>'
				. '<text x="320" y="58" text-anchor="middle" font-size="13" font-weight="800" fill="#0e223a">Nhận bảng giá dự án</text>'
				. '<g font-size="11" fill="#5d6b7c"><text x="226" y="84">Họ tên</text><text x="226" y="130">Số điện thoại</text><text x="226" y="176">Anh/chị mua để?</text></g>'
				. '<g fill="#f4f6f9" stroke="#d5dce6"><rect x="226" y="90" width="188" height="26" rx="6"/><rect x="226" y="136" width="188" height="26" rx="6"/></g>'
				. '<g font-size="11" fill="#0e223a"><rect x="226" y="184" width="90" height="24" rx="12" fill="#fff1ea" stroke="#f2551d"/><text x="271" y="200" text-anchor="middle">Ở</text><rect x="324" y="184" width="90" height="24" rx="12" fill="#fff" stroke="#d5dce6"/><text x="369" y="200" text-anchor="middle">Đầu tư</text></g>'
				. '<text x="226" y="236" font-size="10.5" fill="#5d6b7c">Đồng ý để được gọi tư vấn</text><rect x="226" y="262" width="188" height="30" rx="15" fill="#f2551d"/><text x="320" y="282" text-anchor="middle" font-size="13" font-weight="700" fill="#fff">Gửi</text>'
				. '<g font-size="13" font-weight="700" fill="#c2410c"><text x="456" y="110">Facebook tự điền sẵn</text><text x="456" y="128">tên, số → khách chỉ bấm</text><text x="456" y="200">1 câu hỏi lọc khách</text><text x="456" y="282">Ít ô = nhiều lead</text></g>'
				. '<g font-size="13" font-weight="700" fill="#0e223a" text-anchor="end"><text x="186" y="150">Biểu mẫu</text><text x="186" y="168">tức thì</text></g></svg>';
		case 'chi-so':
			$k = static fn( $x, $t, $s, $col ) => '<g transform="translate(' . $x . ',20)"><rect width="145" height="120" rx="12" fill="' . $col . '"/><text x="72" y="44" text-anchor="middle" font-size="22" font-weight="800" fill="#fff">' . $t . '</text><text x="72" y="72" text-anchor="middle" font-size="11.5" fill="#fff">' . $s[0] . '</text><text x="72" y="90" text-anchor="middle" font-size="11.5" fill="#fff">' . $s[1] . '</text></g>';
			return '<svg viewBox="0 0 640 160" ' . $f . '>' . $k( 10, 'CPM', array( 'tiền / 1.000 lượt', 'hiển thị' ), '#0e223a' ) . $k( 167, 'CTR', array( 'số lượt bấm ÷', 'lượt hiển thị' ), '#16304f' ) . $k( 324, 'CPL', array( 'tổng tiền ÷', 'số lead (số điện thoại)' ), '#c2410c' ) . $k( 481, 'CHỐT', array( 'số cọc ÷ số lead', '→ chỉ số quan trọng nhất' ), '#f2551d' ) . '</svg>';
		case 'google':
			return '<svg viewBox="0 0 820 250" ' . $f . '><rect x="20" y="10" width="780" height="230" rx="14" fill="#fff" stroke="#d5dce6"/>'
				. '<rect x="40" y="26" width="420" height="34" rx="17" fill="#fff" stroke="#b9c6d6"/><text x="60" y="48" font-size="14" fill="#0e223a">giá căn hộ sun saphia residence</text>'
				. '<text x="40" y="88" font-size="11" font-weight="700" fill="#0e223a">Được tài trợ</text><text x="40" y="104" font-size="12" fill="#167a3e">hiephoangmt.com › du-an</text>'
				. '<text x="40" y="128" font-size="17" fill="#1a0dab">Sun Saphia Residence | Nhận bảng giá 12/2026</text>'
				. '<text x="40" y="150" font-size="12.5" fill="#5d6b7c">Căn hộ bên biển Sơn Thủy. Nhận mặt bằng qua Zalo.</text>'
				. '<g font-size="12.5" fill="#1a0dab"><text x="40" y="176">Bảng giá</text><text x="120" y="176">Mặt bằng</text><text x="205" y="176">Tiến độ</text><text x="280" y="176">Gọi ngay</text></g>'
				. '<g font-size="12.5" font-weight="700" fill="#c2410c"><text x="470" y="48">← TỪ KHOÁ khách gõ</text><text x="560" y="128">← TIÊU ĐỀ (≤ 30 ký tự/ý)</text><text x="560" y="150">← MÔ TẢ (≤ 90 ký tự)</text><text x="560" y="176">← TIỆN ÍCH đường dẫn, gọi</text></g>'
				. '<text x="40" y="220" font-size="12" fill="#5d6b7c">Quảng cáo Tìm kiếm hiện cho người ĐANG tìm → ý định mua cao nhất</text></svg>';
		case 'doi-sanh':
			$m = static fn( $x, $t, $kw, $ex, $col ) => '<g transform="translate(' . $x . ',16)"><rect width="196" height="170" rx="12" fill="#fff" stroke="' . $col . '" stroke-width="2"/><rect width="196" height="36" rx="12" fill="' . $col . '"/><text x="98" y="24" text-anchor="middle" font-size="14" font-weight="800" fill="#fff">' . $t . '</text><text x="98" y="62" text-anchor="middle" font-size="13" font-weight="700" fill="#0e223a">' . $kw . '</text>' . $ex . '</g>';
			$l = static fn( $lines ) => implode( '', array_map( static fn( $i, $t ) => '<text x="14" y="' . ( 92 + 20 * $i ) . '" font-size="12" fill="#334">' . $t . '</text>', array_keys( $lines ), $lines ) );
			return '<svg viewBox="0 0 640 200" ' . $f . '>'
				. $m( 10, 'ĐỐI SÁNH RỘNG', 'căn hộ đà nẵng', $l( array( '✓ chung cư gần biển', '✓ thuê căn hộ đà nẵng', '→ rộng, dễ tốn tiền' ) ), '#5d6b7c' )
				. $m( 222, 'ĐỐI SÁNH CỤM TỪ', '"căn hộ đà nẵng"', $l( array( '✓ giá căn hộ đà nẵng', '✓ mua căn hộ đà nẵng 2026', '→ cân bằng' ) ), '#16304f' )
				. $m( 434, 'ĐỐI SÁNH CHÍNH XÁC', '[căn hộ đà nẵng]', $l( array( '✓ căn hộ đà nẵng', '✓ căn hộ ở đà nẵng', '→ hẹp, chính xác' ) ), '#c2410c' ) . '</svg>';
		case 'pixel':
			$n = static fn( $x, $t, $s, $col ) => '<g transform="translate(' . $x . ',40)"><rect width="150" height="80" rx="12" fill="' . $col . '"/><text x="75" y="36" text-anchor="middle" font-size="14" font-weight="800" fill="#fff">' . $t . '</text><text x="75" y="58" text-anchor="middle" font-size="11.5" fill="#fff">' . $s . '</text></g>';
			return '<svg viewBox="0 0 640 170" ' . $f . '>' . $n( 10, 'Quảng cáo', 'khách bấm', '#16304f' ) . $n( 245, 'Trang web', 'khách điền form', '#0e223a' ) . $n( 480, 'Facebook / Google', 'nhận "1 lead"', '#c2410c' )
				. '<g stroke="#f2551d" stroke-width="3" fill="none"><path d="M162 80h80"/><path d="M397 80h80"/></g><path d="M236 74l8 6-8 6z M471 74l8 6-8 6z" fill="#f2551d"/>'
				. '<text x="437" y="30" text-anchor="middle" font-size="12.5" font-weight="700" fill="#c2410c">Pixel / thẻ Google báo về</text><text x="320" y="150" text-anchor="middle" font-size="12" fill="#5d6b7c">Có báo về → máy tự tìm thêm người giống người đã để lại số</text></svg>';
		case 'tep':
			return '<svg viewBox="0 0 640 220" ' . $f . '><g text-anchor="middle">'
				. '<circle cx="140" cy="110" r="90" fill="#16304f"/><text x="140" y="100" font-size="14" font-weight="800" fill="#fff">TỆP NÓNG</text><text x="140" y="120" font-size="11.5" fill="#fff">đã xem video 50%,</text><text x="140" y="136" font-size="11.5" fill="#fff">nhắn tin, vào web</text>'
				. '<circle cx="320" cy="110" r="70" fill="#c2410c"/><text x="320" y="104" font-size="14" font-weight="800" fill="#fff">KHÁCH CŨ</text><text x="320" y="124" font-size="11.5" fill="#fff">đã để lại số</text>'
				. '<circle cx="510" cy="110" r="95" fill="#f2551d" opacity=".9"/><text x="510" y="100" font-size="14" font-weight="800" fill="#fff">TƯƠNG TỰ 1%</text><text x="510" y="120" font-size="11.5" fill="#fff">người giống khách cũ</text><text x="510" y="136" font-size="11.5" fill="#fff">nhất (Lookalike)</text></g></svg>';
		case 'tuan':
			$d = static fn( $x, $t, $s ) => '<g transform="translate(' . $x . ',20)"><rect width="84" height="150" rx="10" fill="#fff" stroke="#d5dce6"/><rect width="84" height="30" rx="10" fill="#0e223a"/><text x="42" y="20" text-anchor="middle" font-size="13" font-weight="800" fill="#fff">' . $t . '</text>' . implode( '', array_map( static fn( $i, $l ) => '<text x="42" y="' . ( 56 + 18 * $i ) . '" text-anchor="middle" font-size="11" fill="#334">' . $l . '</text>', array_keys( $s ), $s ) ) . '</g>';
			return '<svg viewBox="0 0 640 190" ' . $f . '>' . $d( 10, 'T2', array( 'xem số liệu', 'tuần trước', 'tắt QC kém' ) ) . $d( 100, 'T3', array( 'quay 2', 'video mới' ) ) . $d( 190, 'T4', array( 'đăng bài', 'tiến độ', 'ảnh thật' ) ) . $d( 280, 'T5', array( 'thử 1 mẫu', 'quảng cáo', 'mới' ) ) . $d( 370, 'T6', array( 'gọi lại', 'lead cũ', '(chạm lần 2)' ) ) . $d( 460, 'T7', array( 'dẫn khách', 'xem dự án' ) ) . $d( 550, 'CN', array( 'tổng kết', 'lead → cọc' ) ) . '</svg>';
	}
	return '';
}

add_filter(
	'hh_sale_core_lessons',
	static function ( $lessons ) {
		$css = hh_mkt_css();
		$st  = 'hh_mkt_step';
		$fg  = static fn( $k, $cap ) => hh_mkt_fig( hh_mkt_svg( $k ), $cap );
		$cb  = 'Marketing BĐS · Cơ bản';
		$nc  = 'Marketing BĐS · Nâng cao';

		$lessons['mkt-1-nen-tang'] = array(
			'MKT 1 – Marketing bất động sản hoạt động thế nào',
			$cb,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> hiểu khách đi qua 5 bước trước khi đặt cọc, biết mình đang làm bước nào và không vi phạm quy định khi quảng cáo.</div>'
			. $st( 1, 'Hiểu "phễu" khách hàng', '<p>Không ai thấy quảng cáo lần đầu rồi đặt cọc ngay. Khách đi qua 5 tầng, mỗi tầng rơi bớt người. Việc của marketing là đưa thật nhiều người đúng vào miệng phễu; việc của sale là giữ họ đi xuống đến đáy.</p>' . $fg( 'pheu', 'Phễu bán bất động sản: càng xuống càng ít người, càng gần đặt cọc' ) )
			. $st( 2, 'Vẽ chân dung khách trước khi làm bất cứ thứ gì', '<p>Mỗi dự án hợp vài nhóm khách khác nhau. Viết ra trên giấy: <b>ai mua – mua để làm gì – có bao nhiêu tiền – lo lắng điều gì</b>. Nội dung và quảng cáo phải nói đúng nỗi lo của nhóm đó.</p>' . $fg( 'khach', '4 nhóm khách thường gặp ở Đà Nẵng' ) . '<div class="mk-tip">Ví dụ: studio gần biển → nhóm <b>cho thuê</b> quan tâm giá thuê, công suất, phí quản lý; căn 2PN → nhóm <b>mua để ở</b> quan tâm trường học, chợ, hướng nắng.</div>' )
			. $st( 3, 'Chọn kênh theo tầng phễu', '<table><tr><th>Tầng</th><th>Kênh hiệu quả</th></tr><tr><td>Thấy</td><td>Quảng cáo Facebook/TikTok, video ngắn</td></tr><tr><td>Quan tâm</td><td>Trang dự án trên hiephoangmt.com, bài viết, video chi tiết</td></tr><tr><td>Để lại số</td><td>Biểu mẫu Facebook, Google Tìm kiếm, Zalo</td></tr><tr><td>Xem nhà / cọc</td><td>Gọi điện, Zalo, dẫn khách đi xem</td></tr></table>' )
			. $st( 4, 'Nhớ 5 điều KHÔNG được làm', '<div class="mk-no"><ol><li>Quảng cáo nhận cọc khi dự án <b>chưa đủ điều kiện kinh doanh</b>.</li><li>Cam kết lợi nhuận, "chắc chắn tăng giá", "rẻ nhất thị trường".</li><li>Đăng giá sai hoặc bảng giá từng căn; chỉ đăng "giá tham khảo", "chỉ từ …".</li><li>Dùng ảnh có logo, chữ chìm của đơn vị khác; ảnh dựng phải ghi "phối cảnh".</li><li>Đăng thông tin nội bộ, hoa hồng, ảnh, số điện thoại khách hàng.</li></ol></div>' ),
		);

		$lessons['mkt-2-noi-dung'] = array(
			'MKT 2 – Làm nội dung: bài đăng, ảnh, video ngắn',
			$cb,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> tự viết 1 bài đăng chuẩn và quay 1 video 30 giây bằng điện thoại.</div>'
			. $st( 1, 'Viết bài theo khung 4 phần', '<p>Mọi bài đăng bán hàng đều có 4 phần như hình. Câu đầu tiên quyết định người ta có đọc tiếp hay lướt qua.</p>' . $fg( 'baidang', 'Khung 1 bài đăng: câu móc – thông tin – ảnh – lời mời' ) . '<div class="mk-tip"><b>Mẫu câu đầu:</b> "Studio bên biển Sơn Thủy, giá chỉ từ … – vốn bao nhiêu thì mua được?" · "Tiến độ tháng 11: dự án đã lên tầng 11 (ảnh flycam thật)".</div>' )
			. $st( 2, 'Chụp ảnh bằng điện thoại', '<ul><li>Lau ống kính, chụp ngang cho web, dọc cho story/TikTok.</li><li>Chụp lúc 7–9h sáng hoặc 15–17h chiều, ánh sáng mềm.</li><li>Mỗi ảnh một ý: mặt tiền, view, tiện ích, đường vào.</li><li>Ảnh thật để trước, phối cảnh chủ đầu tư để sau và ghi rõ "phối cảnh".</li></ul>' )
			. $st( 3, 'Quay video 30 giây theo khung 3 đoạn', $fg( 'video', 'Khung video ngắn: 3 giây đầu giữ người xem, giữa là thông tin, cuối là lời mời' ) . '<p>Quay xong dùng CapCut thêm phụ đề tự động, nhạc nhỏ, logo/tên Hoàng Hiệp ở góc.</p>' )
			. $st( 4, 'Lên lịch đều đặn', '<p>Đều đặn quan trọng hơn nhiều. Tối thiểu mỗi tuần: 3 bài đăng, 2 video ngắn, 1 bài chia sẻ link bài viết trên web (bài viết giúp khách tin và giúp web lên Google).</p>' ),
		);

		$lessons['mkt-3-fanpage-zalo'] = array(
			'MKT 3 – Fanpage, Zalo và trả lời tin nhắn',
			$cb,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> có trang Facebook, Zalo chỉn chu và trả lời khách nhắn đúng cách.</div>'
			. $st( 1, 'Chuẩn bị trang Facebook', '<ol><li>Tên trang dễ nhớ, ảnh đại diện chân dung rõ mặt (khách tin người hơn tin logo).</li><li>Ảnh bìa: dự án đang bán + số Zalo.</li><li>Mục Giới thiệu: khu vực bán, số điện thoại, link hiephoangmt.com.</li><li>Bật trả lời tự động tin nhắn đầu tiên.</li></ol>' )
			. $st( 2, 'Chuẩn bị Zalo', '<ul><li>Ảnh đại diện giống Facebook, tên có chữ "BĐS Đà Nẵng".</li><li>Tạo sẵn tin nhắn nhanh: lời chào, gửi link dự án, xin giờ gọi.</li><li>Gắn nhãn khách: Mới / Đang chăm / Đã xem nhà / Đã cọc.</li></ul>' )
			. $st( 3, 'Trả lời tin nhắn trong 5 phút', '<p>Khách nhắn hỏi giá thường hỏi nhiều nơi cùng lúc – ai trả lời trước, rõ hơn thì giữ được khách.</p><div class="mk-tip"><b>Mẫu:</b> "Dạ em chào anh/chị, em là … Em gửi anh/chị thông tin dự án … ạ. Anh/chị đang tìm căn để ở hay đầu tư để em lọc căn phù hợp?" – luôn kết thúc bằng <b>một câu hỏi</b> để khách trả lời tiếp.</div>' )
			. $st( 4, 'Xin số điện thoại khéo', '<p>Đưa lý do có lợi cho khách: "Bảng giá theo tầng dài, em gửi qua Zalo cho anh/chị dễ xem nhé, anh/chị cho em xin số Zalo ạ".</p>' ),
		);

		$lessons['mkt-4-facebook-ads'] = array(
			'MKT 4 – Chạy quảng cáo Facebook từng bước (lần đầu)',
			$cb,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> tự tạo 1 chiến dịch Facebook thu số điện thoại khách cho 1 dự án.</div>'
			. $st( 1, 'Hiểu 3 tầng của quảng cáo Facebook', $fg( 'tang-ads', 'Mọi quảng cáo Facebook đều có 3 tầng: Chiến dịch → Nhóm quảng cáo → Quảng cáo' ) )
			. $st( 2, 'Vào Trình quản lý quảng cáo', '<ol><li>Mở <b>business.facebook.com</b> → Trình quản lý quảng cáo.</li><li>Thêm phương thức thanh toán (thẻ) cho tài khoản quảng cáo.</li><li>Bấm nút <b>+ Tạo</b>.</li></ol>' )
			. $st( 3, 'Chọn mục tiêu', $fg( 'muc-tieu', 'Bán bất động sản → chọn "Khách hàng tiềm năng"' ) . '<div class="mk-tip">Nếu Facebook hỏi <b>Danh mục quảng cáo đặc biệt</b>, quảng cáo nhà đất chọn <b>Nhà ở</b>. Khi đó một số tuỳ chọn nhắm độ tuổi, giới tính, bán kính sẽ bị giới hạn – đó là quy định của Facebook, không phải lỗi.</div>' )
			. $st( 4, 'Nhóm quảng cáo: ngân sách và đối tượng', '<ul><li><b>Ngân sách:</b> bắt đầu nhỏ, đều mỗi ngày, chạy ít nhất 3–5 ngày rồi mới đánh giá.</li><li><b>Vị trí:</b> Đà Nẵng và các tỉnh/thành có nhiều khách mua (Hà Nội, TP.HCM…).</li><li><b>Đối tượng:</b> mới chạy nên để rộng, để Facebook tự tìm; không chọn quá nhiều sở thích nhỏ lẻ.</li><li><b>Vị trí hiển thị:</b> để tự động (Advantage+).</li></ul>' )
			. $st( 5, 'Quảng cáo: ảnh/video + chữ + biểu mẫu', '<p>Dùng bài viết theo khung ở bài MKT 2. Chọn nơi nhận thông tin là <b>Biểu mẫu tức thì</b>:</p>' . $fg( 'form', 'Biểu mẫu tức thì: khách bấm là có tên, số – càng ít ô càng nhiều người gửi' ) )
			. $st( 6, 'Xuất bản và gọi khách ngay', '<p>Bấm <b>Đăng</b>. Facebook duyệt thường trong vài giờ. Lead về: tải từ Trung tâm khách hàng tiềm năng của trang (hoặc kết nối về khu Sale), <b>gọi trong 15 phút</b>.</p><div class="mk-no">Không tạo nhiều tài khoản để lách duyệt, không dùng chữ "cam kết lợi nhuận" – dễ bị khoá tài khoản quảng cáo.</div>' ),
		);

		$lessons['mkt-5-doc-so-lieu'] = array(
			'MKT 5 – Đọc số liệu: khi nào tắt, khi nào tăng tiền',
			$cb,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> đọc được 4 chỉ số, biết quảng cáo nào đang hiệu quả.</div>'
			. $st( 1, 'Biết 4 chỉ số chính', $fg( 'chi-so', '4 chỉ số cần nhìn mỗi ngày' ) )
			. $st( 2, 'Tự tính thử', '<p>Nhập số của chiến dịch (số dưới đây chỉ là ví dụ):</p><div class="mk-calc"><div><label for="mkc-tien">Tổng tiền đã chạy (đ)</label><input id="mkc-tien" type="number" value="3000000"></div><div><label for="mkc-lead">Số lead nhận được</label><input id="mkc-lead" type="number" value="20"></div><div><label for="mkc-coc">Số khách đặt cọc</label><input id="mkc-coc" type="number" value="1"></div></div><div class="mk-out" id="mkc-out"></div><script>(function(){function v(i){return parseFloat(document.getElementById(i).value)||0}function r(){var t=v("mkc-tien"),l=v("mkc-lead"),c=v("mkc-coc");document.getElementById("mkc-out").textContent="Chi phí 1 lead (CPL): "+(l?Math.round(t/l).toLocaleString("vi-VN")+" đ":"–")+" · Tỷ lệ chốt: "+(l?(100*c/l).toFixed(1)+"%":"–")+" · Chi phí 1 khách cọc: "+(c?Math.round(t/c).toLocaleString("vi-VN")+" đ":"–")}["mkc-tien","mkc-lead","mkc-coc"].forEach(function(i){document.getElementById(i).addEventListener("input",r)});r()})()</script>' )
			. $st( 3, 'Quy tắc ra quyết định', '<ul><li>Chưa đủ 3–5 ngày hoặc chưa tiêu hết khoảng 2–3 lần CPL mong muốn: <b>đừng tắt vội</b>.</li><li>Quảng cáo có CPL cao gấp đôi các mẫu khác sau khi đủ dữ liệu: <b>tắt mẫu đó</b>.</li><li>Mẫu tốt: tăng ngân sách từ từ, mỗi lần khoảng 20–30%, tăng mạnh dễ làm Facebook học lại.</li><li>Lead rẻ nhưng không ai nghe máy, không ai mua → lead kém; xem lại câu hỏi lọc trong biểu mẫu.</li></ul>' )
			. $st( 4, 'Ghi sổ mỗi tuần', '<p>Bảng đơn giản: tuần – tiền chạy – lead – lead nghe máy – xem nhà – cọc. Sau 1 tháng sẽ thấy rõ kênh nào, mẫu nào ra khách thật.</p>' ),
		);

		$lessons['mkt-6-google-ads'] = array(
			'MKT 6 – Quảng cáo Google Tìm kiếm',
			$cb,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> hiểu vì sao Google ra khách "nóng" và tạo được 1 chiến dịch Tìm kiếm cơ bản.</div>'
			. $st( 1, 'Google khác Facebook ở đâu', '<p>Facebook <b>đưa</b> quảng cáo tới người có thể quan tâm. Google hiện quảng cáo cho người <b>đang tự tìm</b> – ví dụ gõ "giá căn hộ Sun Saphia Residence". Ít người hơn nhưng ý định mua cao hơn.</p>' . $fg( 'google', 'Một quảng cáo Tìm kiếm gồm: tiêu đề, đường dẫn, mô tả, tiện ích' ) )
			. $st( 2, 'Chọn từ khoá có ý định mua', '<ul><li>Tốt: "giá [tên dự án]", "mua căn hộ [khu vực]", "bảng giá [tên dự án]".</li><li>Thêm <b>từ khoá phủ định</b> để không tốn tiền: "tuyển dụng", "thuê phòng giá rẻ", "việc làm", "hình nền".</li></ul>' . $fg( 'doi-sanh', '3 kiểu đối sánh từ khoá: rộng → cụm từ → chính xác' ) )
			. $st( 3, 'Viết quảng cáo', '<p>Quảng cáo tìm kiếm thích ứng cho nhập tối đa <b>15 tiêu đề</b> (mỗi tiêu đề ≤ 30 ký tự) và <b>4 mô tả</b> (≤ 90 ký tự); Google tự ghép thử. Có tên dự án trong tiêu đề, có "giá chỉ từ" hoặc "nhận bảng giá", có lời mời.</p>' )
			. $st( 4, 'Thêm tiện ích và đo chuyển đổi', '<ul><li>Tiện ích đường dẫn: Bảng giá, Mặt bằng, Tiến độ.</li><li>Tiện ích cuộc gọi: số Zalo/điện thoại.</li><li>Đặt <b>chuyển đổi</b> = khách gửi form hoặc bấm gọi (xem bài MKT 8).</li><li>Trang đích: trang dự án trên hiephoangmt.com (có form, nút Zalo).</li></ul>' ),
		);

		$lessons['mkt-7-tiktok-video'] = array(
			'MKT 7 – TikTok, video dài và livestream',
			$nc,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> có kế hoạch kênh video và biết khi nào chạy quảng cáo TikTok.</div>'
			. $st( 1, 'Chọn 3 dạng video lặp lại', '<ol><li><b>Tiến độ thật</b>: flycam, công trường theo tháng.</li><li><b>Giải đáp</b>: 1 câu khách hay hỏi / 1 video (vay bao nhiêu, phí quản lý…).</li><li><b>Dẫn đi xem</b>: nhà mẫu, view, đường vào dự án.</li></ol>' )
			. $st( 2, 'Đăng đều, xem số liệu', '<p>Xem tỉ lệ xem hết và lượt chia sẻ – video nào giữ người xem lâu thì làm thêm cùng chủ đề.</p>' )
			. $st( 3, 'Chạy quảng cáo TikTok', '<ul><li>Dùng lại video tự nhiên đang có tương tác tốt (thường hiệu quả hơn video quá "quảng cáo").</li><li>Mục tiêu thu số: chọn mục tiêu thu khách hàng tiềm năng với biểu mẫu tức thì, tương tự Facebook.</li><li>Cùng quy tắc: không cam kết lợi nhuận, ghi "phối cảnh" với ảnh dựng.</li></ul>' )
			. $st( 4, 'Livestream mở bán / sự kiện', '<p>Chuẩn bị kịch bản 20–30 phút: chào – giới thiệu dự án – trả lời câu hỏi bình luận – nhắc cách đăng ký. Có người thứ 2 trả lời bình luận và ghi lại số khách.</p>' ),
		);

		$lessons['mkt-8-do-luong'] = array(
			'MKT 8 – Đo lường: Pixel, thẻ Google, UTM',
			$nc,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> hiểu vì sao phải đo chuyển đổi và kiểm tra được quảng cáo nào ra lead.</div>'
			. $st( 1, 'Pixel là gì', $fg( 'pixel', 'Pixel / thẻ Google báo về nền tảng mỗi khi khách để lại số trên web' ) . '<p>Không có báo về, Facebook/Google chỉ biết ai bấm, không biết ai để lại số → máy tối ưu sai.</p>' )
			. $st( 2, 'Pixel Facebook + API chuyển đổi', '<p>Pixel chạy trên trình duyệt; <b>API chuyển đổi (Conversions API)</b> gửi từ máy chủ web – bù cho trường hợp trình duyệt chặn. Web hiephoangmt.com do anh Hiệp quản lý cài đặt; sale chỉ cần dùng đúng link.</p>' )
			. $st( 3, 'Gắn UTM vào link', '<p>Thêm đuôi vào link để biết khách đến từ đâu, VD: <code>?utm_source=facebook&amp;utm_medium=paid&amp;utm_campaign=sun-saphia-12</code>. Mỗi chiến dịch một tên rõ ràng.</p>' )
			. $st( 4, 'Đối chiếu với số thật', '<p>Cuối tuần so: số lead trên Facebook/Google ↔ số khách thật trong khu Sale ↔ số khách nghe máy, xem nhà, cọc. Lệch nhiều → kiểm tra lại form, số điện thoại ảo.</p>' ),
		);

		$lessons['mkt-9-tep-khach'] = array(
			'MKT 9 – Tệp khách nâng cao: bám đuổi, tương tự, thử A/B',
			$nc,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> dùng lại người đã quan tâm để có lead rẻ hơn, nhiều hơn.</div>'
			. $st( 1, 'Tạo đối tượng tuỳ chỉnh (tệp nóng)', '<p>Trong Facebook: Đối tượng → Tạo đối tượng tuỳ chỉnh từ người xem video ≥ 50%, người nhắn tin trang, người vào web (qua Pixel), người đã mở biểu mẫu.</p>' . $fg( 'tep', '3 tệp khách nâng cao' ) )
			. $st( 2, 'Bám đuổi (retargeting)', '<p>Chạy quảng cáo riêng cho tệp nóng với nội dung khác: chính sách mới, tiến độ thật, lịch sự kiện – vì họ đã biết dự án rồi.</p>' )
			. $st( 3, 'Đối tượng tương tự 1%', '<p>Từ danh sách khách cũ (đúng quy định bảo vệ dữ liệu, chỉ dùng trong tài khoản quảng cáo của công ty), Facebook tìm người giống họ nhất – <b>1%</b> là giống nhất, % càng lớn càng rộng.</p>' )
			. $st( 4, 'Thử A/B: mỗi lần đổi 1 thứ', '<p>Hai quảng cáo giống hệt, chỉ khác <b>một</b> yếu tố (ảnh, câu đầu, hoặc câu hỏi trong form). Chạy cùng ngân sách, cùng thời gian, giữ mẫu có CPL và tỷ lệ chốt tốt hơn.</p>' ),
		);

		$lessons['mkt-10-ke-hoach'] = array(
			'MKT 10 – Kế hoạch tuần, ngân sách và nuôi khách',
			$nc,
			$css . '<div class="mk-goal"><b>Học xong bài này:</b> tự lập kế hoạch marketing 1 tháng cho 1 dự án.</div>'
			. $st( 1, 'Lịch làm việc mỗi tuần', $fg( 'tuan', 'Một tuần marketing mẫu cho 1 sale' ) )
			. $st( 2, 'Chia ngân sách', '<ul><li>Phần lớn cho kênh đã ra khách thật (theo sổ ở bài MKT 5).</li><li>Một phần nhỏ để thử mẫu / kênh mới.</li><li>Đặt trước mức "chi phí 1 khách cọc" chấp nhận được, vượt thì dừng xem lại.</li></ul>' )
			. $st( 3, 'Nuôi khách nhiều lần chạm', '<p>Phần lớn khách không mua ở lần gọi đầu. Lịch chạm gợi ý: ngày 1 gọi + gửi link → ngày 3 gửi video tiến độ → ngày 7 mời sự kiện / xem nhà → mỗi tháng gửi tin mới (chính sách, tiến độ). Ghi chú từng lần vào sổ theo dõi khách của bạn.</p>' )
			. $st( 4, 'Dùng web hiephoangmt.com làm "nhà"', '<p>Mọi quảng cáo, bài đăng nên dẫn về trang dự án hoặc bài viết trên hiephoangmt.com: khách tin hơn, Pixel đo được, web lên Google. Bài mới có trên web → chia sẻ ngay lên trang cá nhân, nhóm Zalo khách cũ.</p>' ),
		);
		return $lessons;
	}
);

add_filter(
	'hh_sale_core_questions',
	static function ( $qs ) {
		$add = array(
			// MKT 1
			array( 'Khách đi qua các bước nào trước khi đặt cọc (phễu)?', 'Thấy → Quan tâm → Để lại số → Xem nhà → Đặt cọc', array( 'Đặt cọc → Xem nhà → Thấy', 'Thấy → Đặt cọc ngay', 'Để lại số → Thấy → Quan tâm' ), 'Phễu 5 tầng: càng xuống càng ít người, càng gần đặt cọc.', 'mkt-1-nen-tang' ),
			array( 'Việc nên làm đầu tiên trước khi viết nội dung, chạy quảng cáo?', 'Vẽ chân dung khách: ai mua, để làm gì, bao nhiêu tiền, lo gì', array( 'Chọn màu logo', 'Mua nhiều tài khoản quảng cáo', 'Đăng thật nhiều bài một ngày' ), 'Nội dung phải nói đúng nỗi lo của nhóm khách mục tiêu.', 'mkt-1-nen-tang' ),
			array( 'Khi nào KHÔNG được chạy quảng cáo nhận đặt cọc dự án?', 'Khi dự án chưa đủ điều kiện kinh doanh', array( 'Khi đang cuối tuần', 'Khi ngân sách dưới 1 triệu', 'Khi dự án đã có văn bản đủ điều kiện bán' ), 'Chỉ nhận cọc, quảng cáo bán khi dự án đã đủ điều kiện đưa vào kinh doanh.', 'mkt-1-nen-tang' ),
			array( 'Câu nào được phép dùng trong quảng cáo?', '"Giá tham khảo chỉ từ …, liên hệ nhận bảng giá"', array( '"Cam kết lợi nhuận 15%/năm"', '"Rẻ nhất thị trường, chắc chắn tăng giá"', '"Bảng giá chi tiết từng mã căn"' ), 'Không cam kết lợi nhuận, không khẳng định rẻ nhất; chỉ đăng giá tham khảo "chỉ từ".', 'mkt-1-nen-tang' ),
			array( 'Dùng ảnh dựng 3D của chủ đầu tư trong bài đăng cần lưu ý gì?', 'Ghi rõ là "phối cảnh"', array( 'Ghi là ảnh thật', 'Chèn logo đơn vị khác lên', 'Không cần ghi gì' ), 'Ảnh dựng phải ghi "phối cảnh"; ảnh thật đặt trước.', 'mkt-1-nen-tang' ),
			// MKT 2
			array( 'Phần quan trọng nhất của một bài đăng bán hàng là?', 'Câu đầu tiên – lợi ích hoặc con số', array( 'Số lượng hashtag', 'Câu cuối cùng', 'Phông chữ' ), 'Câu đầu quyết định người đọc dừng lại hay lướt qua.', 'mkt-2-noi-dung' ),
			array( 'Trong video 30 giây, 3 giây đầu dùng để làm gì?', 'Câu móc giữ người xem: con số, câu hỏi', array( 'Giới thiệu tên công ty thật dài', 'Chiếu logo đứng yên', 'Để trống chờ nhạc' ), 'Khung: 0–3 giây câu móc, 3–25 giây thông tin, 25–30 giây lời mời.', 'mkt-2-noi-dung' ),
			array( 'Vì sao nên thêm phụ đề cho video ngắn?', 'Nhiều người xem không bật tiếng', array( 'Để video dài hơn', 'Vì nền tảng bắt buộc', 'Để che ảnh xấu' ), 'Phụ đề giúp người xem không bật tiếng vẫn hiểu nội dung.', 'mkt-2-noi-dung' ),
			array( 'Thứ tự ảnh nên đặt trong bài đăng dự án?', 'Ảnh thật trước, phối cảnh sau', array( 'Phối cảnh trước, ảnh thật không cần', 'Chỉ dùng ảnh mạng', 'Ảnh có logo đơn vị khác' ), 'Ảnh thật tạo niềm tin; phối cảnh ghi rõ "phối cảnh".', 'mkt-2-noi-dung' ),
			// MKT 3
			array( 'Khách nhắn hỏi giá trên Facebook, nên trả lời trong bao lâu?', 'Trong 5 phút', array( 'Cuối ngày', 'Hôm sau', 'Khi rảnh' ), 'Khách thường hỏi nhiều nơi cùng lúc – trả lời trước, rõ hơn thì giữ được khách.', 'mkt-3-fanpage-zalo' ),
			array( 'Tin nhắn trả lời khách nên kết thúc thế nào?', 'Bằng một câu hỏi để khách trả lời tiếp', array( 'Bằng "OK"', 'Gửi 20 file tài liệu', 'Không cần kết thúc' ), 'Câu hỏi mở (để ở hay đầu tư…) giúp cuộc trò chuyện tiếp tục.', 'mkt-3-fanpage-zalo' ),
			array( 'Ảnh đại diện trang cá nhân / Zalo bán BĐS nên là?', 'Chân dung rõ mặt', array( 'Ảnh phong cảnh', 'Ảnh hoạt hình', 'Để trống' ), 'Khách tin người thật hơn logo hay ảnh phong cảnh.', 'mkt-3-fanpage-zalo' ),
			// MKT 4
			array( 'Quảng cáo Facebook có mấy tầng, theo thứ tự nào?', 'Chiến dịch → Nhóm quảng cáo → Quảng cáo', array( 'Quảng cáo → Chiến dịch', 'Chỉ có 1 tầng', 'Nhóm → Trang → Bài viết' ), 'Chiến dịch chọn mục tiêu; nhóm chọn ngân sách, đối tượng; quảng cáo là nội dung.', 'mkt-4-facebook-ads' ),
			array( 'Muốn thu số điện thoại khách, chọn mục tiêu chiến dịch nào?', 'Khách hàng tiềm năng', array( 'Nhận biết', 'Lượt tương tác', 'Quảng bá ứng dụng' ), 'Mục tiêu Khách hàng tiềm năng tối ưu cho người hay điền biểu mẫu.', 'mkt-4-facebook-ads' ),
			array( 'Ngân sách, khu vực, độ tuổi được cài ở tầng nào?', 'Nhóm quảng cáo', array( 'Chiến dịch', 'Quảng cáo', 'Trang Facebook' ), 'Tầng 2 – Nhóm quảng cáo: ngân sách, đối tượng, vị trí hiển thị, lịch.', 'mkt-4-facebook-ads' ),
			array( 'Facebook hỏi "Danh mục quảng cáo đặc biệt" khi quảng cáo nhà đất, chọn gì?', 'Nhà ở', array( 'Không chọn để nhắm được nhiều hơn', 'Tín dụng', 'Chính trị' ), 'Quảng cáo nhà đất thuộc danh mục Nhà ở; một số tuỳ chọn nhắm bị giới hạn theo quy định.', 'mkt-4-facebook-ads' ),
			array( 'Biểu mẫu thu số nên có bao nhiêu ô?', 'Càng ít càng tốt: tên, số, 1 câu hỏi lọc', array( 'Càng nhiều ô càng tốt', 'Bắt khách nhập CCCD', 'Không cần số điện thoại' ), 'Ít ô thì nhiều người gửi; 1 câu hỏi lọc giúp lead chất lượng hơn.', 'mkt-4-facebook-ads' ),
			array( 'Lead từ quảng cáo về, sale cần làm gì?', 'Gọi trong 15 phút', array( 'Đợi khách gọi lại', 'Gửi email sau 3 ngày', 'Chỉ nhắn 1 tin rồi thôi' ), 'Gọi càng nhanh tỷ lệ chốt càng cao.', 'mkt-4-facebook-ads' ),
			// MKT 5
			array( 'CPL là gì?', 'Chi phí cho 1 khách để lại số (tổng tiền ÷ số lead)', array( 'Chi phí 1.000 lượt hiển thị', 'Tỷ lệ bấm', 'Tiền hoa hồng' ), 'CPL = cost per lead.', 'mkt-5-doc-so-lieu' ),
			array( 'CTR là gì?', 'Số lượt bấm ÷ số lượt hiển thị', array( 'Tổng tiền ÷ số lead', 'Số cọc ÷ số lead', 'Tiền / 1.000 lượt hiển thị' ), 'CTR cao: nội dung thu hút người xem bấm vào.', 'mkt-5-doc-so-lieu' ),
			array( 'Chạy 3 triệu ra 20 lead, CPL bằng bao nhiêu?', '150.000 đ', array( '60.000 đ', '300.000 đ', '1.500.000 đ' ), '3.000.000 ÷ 20 = 150.000 đ.', 'mkt-5-doc-so-lieu' ),
			array( 'Mẫu quảng cáo đang tốt, nên tăng ngân sách thế nào?', 'Tăng từ từ, khoảng 20–30% mỗi lần', array( 'Tăng gấp 5 ngay', 'Tắt rồi bật lại', 'Đổi hết nội dung' ), 'Tăng mạnh đột ngột dễ làm hệ thống học lại, chi phí tăng.', 'mkt-5-doc-so-lieu' ),
			array( 'Chỉ số quan trọng nhất cuối cùng là gì?', 'Số khách đặt cọc / chi phí 1 khách cọc', array( 'Số lượt thích', 'Số lượt hiển thị', 'Số bình luận' ), 'Lead rẻ mà không ai mua thì vẫn là lead kém.', 'mkt-5-doc-so-lieu' ),
			// MKT 6
			array( 'Quảng cáo Google Tìm kiếm hiện cho ai?', 'Người đang tự gõ tìm từ khoá liên quan', array( 'Mọi người dùng Facebook', 'Chỉ người đã like trang', 'Người xem TikTok' ), 'Google Tìm kiếm bắt người đang có nhu cầu – ý định mua cao.', 'mkt-6-google-ads' ),
			array( 'Từ khoá phủ định dùng để làm gì?', 'Chặn các lượt tìm không liên quan để khỏi tốn tiền', array( 'Tăng giá thầu', 'Ẩn quảng cáo đối thủ', 'Thêm từ khoá mới tự động' ), 'VD phủ định "tuyển dụng", "việc làm", "hình nền".', 'mkt-6-google-ads' ),
			array( 'Kiểu đối sánh từ khoá nào hẹp và chính xác nhất?', 'Đối sánh chính xác [từ khoá]', array( 'Đối sánh rộng', 'Đối sánh cụm từ', 'Không có kiểu nào' ), 'Rộng → cụm từ → chính xác: càng về sau càng hẹp.', 'mkt-6-google-ads' ),
			array( 'Quảng cáo tìm kiếm thích ứng cho nhập tối đa bao nhiêu tiêu đề?', '15 tiêu đề', array( '3 tiêu đề', '5 tiêu đề', '30 tiêu đề' ), 'Tối đa 15 tiêu đề (≤ 30 ký tự) và 4 mô tả (≤ 90 ký tự).', 'mkt-6-google-ads' ),
			// MKT 7
			array( 'Dạng video nào nên làm lặp lại cho dự án đang xây?', 'Tiến độ thật theo tháng (flycam, công trường)', array( 'Video nhảy theo trend không liên quan', 'Video chỉ có logo', 'Video copy của trang khác' ), 'Tiến độ thật tạo niềm tin và có nội dung mới mỗi tháng.', 'mkt-7-tiktok-video' ),
			array( 'Video nào thường hợp để chạy quảng cáo TikTok?', 'Video tự nhiên đang có tương tác tốt', array( 'Video mới quay chưa ai xem', 'Video dài 20 phút', 'Video không có tiếng, không phụ đề' ), 'Video tự nhiên đã chứng minh giữ người xem thường quảng cáo hiệu quả hơn.', 'mkt-7-tiktok-video' ),
			// MKT 8
			array( 'Pixel Facebook dùng để làm gì?', 'Báo cho Facebook biết ai đã để lại số trên web', array( 'Tăng độ phân giải ảnh', 'Chặn bình luận xấu', 'Tạo trang Facebook mới' ), 'Có báo về, Facebook tối ưu tìm thêm người giống người đã để lại số.', 'mkt-8-do-luong' ),
			array( 'API chuyển đổi (Conversions API) khác Pixel ở điểm nào?', 'Gửi dữ liệu từ máy chủ web, bù khi trình duyệt chặn', array( 'Chỉ dùng cho TikTok', 'Là tên khác của biểu mẫu', 'Dùng để thanh toán quảng cáo' ), 'Pixel chạy trên trình duyệt; API chuyển đổi gửi từ máy chủ.', 'mkt-8-do-luong' ),
			array( 'UTM trong link dùng để?', 'Biết khách đến từ kênh, chiến dịch nào', array( 'Làm link ngắn hơn', 'Tăng tốc web', 'Ẩn giá' ), 'VD ?utm_source=facebook&utm_campaign=…', 'mkt-8-do-luong' ),
			// MKT 9
			array( 'Đối tượng tương tự (Lookalike) 1% nghĩa là?', 'Nhóm người giống khách nguồn nhất', array( 'Chỉ 1% khách cũ', 'Giảm giá 1%', 'Nhóm rộng nhất' ), '% càng nhỏ càng giống, càng lớn càng rộng.', 'mkt-9-tep-khach' ),
			array( 'Bám đuổi (retargeting) là chạy quảng cáo cho ai?', 'Người đã quan tâm: xem video, nhắn tin, vào web', array( 'Người chưa từng biết dự án', 'Đối thủ cạnh tranh', 'Chỉ người trên 60 tuổi' ), 'Tệp nóng đã biết dự án nên dùng nội dung mới: chính sách, tiến độ, sự kiện.', 'mkt-9-tep-khach' ),
			array( 'Thử A/B đúng cách là?', 'Hai mẫu chỉ khác một yếu tố, cùng ngân sách, cùng thời gian', array( 'Đổi ảnh, chữ, đối tượng cùng lúc', 'Chạy mẫu A tuần này, mẫu B năm sau', 'Chỉ chạy 1 mẫu' ), 'Đổi 1 yếu tố mới biết yếu tố nào tạo khác biệt.', 'mkt-9-tep-khach' ),
			// MKT 10
			array( 'Phần lớn ngân sách nên dành cho đâu?', 'Kênh/mẫu đã ra khách thật theo sổ theo dõi', array( 'Kênh mới chưa thử', 'Chia đều mọi kênh', 'Kênh nhiều lượt thích nhất' ), 'Giữ phần nhỏ để thử, phần lớn cho cái đã chứng minh hiệu quả.', 'mkt-10-ke-hoach' ),
			array( 'Vì sao cần "nuôi khách" nhiều lần chạm?', 'Phần lớn khách không mua ở lần gọi đầu', array( 'Để khách bực mà mua', 'Vì quy định bắt buộc', 'Không cần, gọi 1 lần là đủ' ), 'Lịch chạm: gọi + link → video tiến độ → mời xem nhà → tin mới hằng tháng.', 'mkt-10-ke-hoach' ),
			array( 'Quảng cáo, bài đăng nên dẫn khách về đâu?', 'Trang dự án / bài viết trên hiephoangmt.com', array( 'Trang của đơn vị khác', 'Không dẫn đi đâu', 'File Drive nội bộ' ), 'Khách tin hơn, đo được bằng Pixel, giúp web lên Google.', 'mkt-10-ke-hoach' ),
		);
		$add = array_merge(
			$add,
			array(
				array( 'Giờ chụp ảnh dự án đẹp nhất bằng điện thoại?', '7 – 9h sáng hoặc 15 – 17h chiều', array( '12h trưa nắng gắt', '22h đêm không đèn', 'Giờ nào cũng như nhau' ), 'Ánh sáng mềm buổi sáng, chiều cho ảnh đẹp, ít chói.', 'mkt-2-noi-dung' ),
				array( 'Mỗi tuần tối thiểu nên làm bao nhiêu nội dung?', '3 bài đăng, 2 video ngắn, 1 bài chia sẻ link web', array( '1 bài mỗi tháng', '20 bài mỗi ngày', 'Chỉ đăng khi có khách hỏi' ), 'Đều đặn quan trọng hơn nhiều.', 'mkt-2-noi-dung' ),
				array( 'Xin số Zalo khách khéo nhất là?', 'Đưa lý do có lợi cho khách: gửi bảng giá theo tầng qua Zalo cho dễ xem', array( 'Bắt buộc khách cho số mới tư vấn', 'Không cần xin số', 'Hỏi số ngay câu đầu tiên' ), 'Khách cho số khi thấy lợi ích rõ ràng.', 'mkt-3-fanpage-zalo' ),
				array( 'Gắn nhãn khách trên Zalo để làm gì?', 'Biết khách đang ở bước nào: mới, đang chăm, đã xem nhà, đã cọc', array( 'Để khách thấy nhãn', 'Để chặn khách', 'Không có tác dụng' ), 'Nhãn giúp chăm đúng khách, đúng lúc.', 'mkt-3-fanpage-zalo' ),
				array( 'Ảnh bìa trang Facebook bán BĐS nên có gì?', 'Dự án đang bán và số Zalo', array( 'Ảnh phong cảnh không liên quan', 'Logo đơn vị khác', 'Để trống' ), 'Ảnh bìa là "biển hiệu" – nói rõ bán gì, liên hệ ở đâu.', 'mkt-3-fanpage-zalo' ),
				array( 'Quảng cáo Google Tìm kiếm nên dẫn khách về đâu?', 'Trang dự án trên hiephoangmt.com có form, nút Zalo', array( 'Trang chủ Google', 'File PDF nặng', 'Trang của đối thủ' ), 'Trang đích phù hợp từ khoá thì khách dễ để lại số.', 'mkt-6-google-ads' ),
				array( 'Tiện ích cuộc gọi trong Google Ads giúp gì?', 'Khách bấm gọi thẳng từ quảng cáo', array( 'Tăng số tiêu đề', 'Giảm giá thầu', 'Ẩn quảng cáo' ), 'Rất hợp với khách tìm trên điện thoại.', 'mkt-6-google-ads' ),
				array( 'Chỉ số nào cho biết video giữ chân người xem?', 'Tỉ lệ xem hết', array( 'Số người theo dõi trang', 'Độ dài tên video', 'Số hashtag' ), 'Video nào giữ người xem lâu thì làm thêm cùng chủ đề.', 'mkt-7-tiktok-video' ),
				array( 'Livestream mở bán nên có thêm ai?', 'Người thứ 2 trả lời bình luận và ghi số khách', array( 'Không cần ai', 'Người phát nhạc to', 'Người đọc thơ' ), 'Một người nói, một người trả lời bình luận và ghi lại khách.', 'mkt-7-tiktok-video' ),
				array( 'Quảng cáo TikTok thu số điện thoại khách tương tự Facebook dùng gì?', 'Mục tiêu thu khách hàng tiềm năng với biểu mẫu tức thì', array( 'Chỉ mục tiêu lượt xem', 'Không thu số được', 'Gửi email cho từng người' ), 'Cùng nguyên tắc: ít ô, có câu hỏi lọc, gọi trong 15 phút.', 'mkt-7-tiktok-video' ),
				array( 'Số lead trên Facebook lệch nhiều so với khách thật trong sổ, nên làm gì?', 'Kiểm tra lại biểu mẫu, số điện thoại ảo, cách đo', array( 'Bỏ qua', 'Tăng ngân sách ngay', 'Xoá tài khoản quảng cáo' ), 'Đối chiếu hằng tuần: lead nền tảng ↔ khách thật ↔ nghe máy ↔ cọc.', 'mkt-8-do-luong' ),
				array( 'Không có Pixel báo về thì máy quảng cáo tối ưu theo gì?', 'Chỉ theo lượt bấm – dễ tối ưu sai', array( 'Theo số khách đặt cọc', 'Theo số lượt thích trang', 'Theo màu ảnh' ), 'Có báo về chuyển đổi thì máy mới tìm đúng người hay để lại số.', 'mkt-8-do-luong' ),
				array( 'Nội dung quảng cáo cho tệp nóng nên khác gì?', 'Thông tin mới: chính sách, tiến độ thật, lịch sự kiện', array( 'Lặp lại y nguyên quảng cáo cũ', 'Giới thiệu chung chung', 'Không cần nội dung' ), 'Tệp nóng đã biết dự án – cần lý do mới để hành động.', 'mkt-9-tep-khach' ),
				array( 'Dùng danh sách khách cũ để tạo đối tượng tương tự cần lưu ý?', 'Đúng quy định bảo vệ dữ liệu, chỉ dùng trong tài khoản quảng cáo của công ty', array( 'Bán danh sách cho bên khác', 'Đăng công khai lên nhóm', 'Gửi cho đối thủ' ), 'Dữ liệu khách là thông tin cá nhân – không chia sẻ ra ngoài.', 'mkt-9-tep-khach' ),
				array( 'Lịch chạm khách gợi ý sau cuộc gọi đầu?', 'Ngày 3 gửi video tiến độ, ngày 7 mời xem nhà / sự kiện, hằng tháng gửi tin mới', array( 'Gọi 10 lần trong ngày đầu', 'Không liên lạc lại', 'Chỉ nhắn khi khách hỏi' ), 'Nhiều lần chạm có giá trị, không làm phiền.', 'mkt-10-ke-hoach' ),
				array( 'Vì sao phải đặt trước mức "chi phí 1 khách cọc" chấp nhận được?', 'Để biết khi nào dừng, xem lại kênh hoặc mẫu quảng cáo', array( 'Để khoe với khách', 'Vì nền tảng bắt buộc', 'Không cần đặt' ), 'Vượt mức đã đặt → dừng, xem lại trước khi tiêu thêm.', 'mkt-10-ke-hoach' ),
			)
		);
		return array_merge( $qs, $add );
	}
);
