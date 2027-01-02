<?php
/**
 * M Riverside Đà Nẵng – cập nhật theo bộ tài liệu chủ đầu tư anh Hiệp gửi (02/01/2027, anh Hiệp: "Cập nhật hết"):
 * brochure, infographic công năng tầng, tờ rơi diện tích, Thông báo chính sách bán hàng số 02/2026/KH-MRDN
 * (hiệu lực 01/11/2026 – 31/01/2027), tiêu chuẩn bàn giao 30/3/2026, ảnh phối cảnh, nhà mẫu, layout 2.5D.
 * Đã lọc: không dùng poster có logo đại lý, không dùng mặt bằng tầng có mã căn, không dùng bảng hàng, giá rumor,
 * ảnh pháp lý, ảnh tiến độ cũ 7/2026. Số căn từng loại và giá/m² giữ theo báo chí 2026 (tài liệu không có).
 *
 * Anh Hiệp duyệt "đăng" 02/01/2027 (HH_MRIV_0127_DANG = true).
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'HH_MRIV_0127_DANG' ) ) {
	define( 'HH_MRIV_0127_DANG', true );
}

function hh_mriv_0127_img() {
	$d = 'plugin:img/m-riverside/m-riverside-da-nang-';
	return array(
		$d . 'hoang-hon-cau-rong.jpg | M Riverside Đà Nẵng bên sông Hàn lúc hoàng hôn, nhìn về cầu Rồng (phối cảnh chủ đầu tư) | đại diện',
		$d . 'toan-canh-binh-minh.jpg | Toàn cảnh M Riverside và sông Hàn từ trên cao lúc bình minh (phối cảnh chủ đầu tư) | thư viện',
		$d . 'nhin-tu-song-han.jpg | M Riverside nhìn từ sông Hàn (phối cảnh chủ đầu tư) | thư viện',
		$d . 've-dem-song-han.jpg | M Riverside về đêm bên sông Hàn (phối cảnh chủ đầu tư) | thư viện',
		$d . 've-dem-tren-cao.jpg | M Riverside về đêm nhìn từ trên cao (phối cảnh chủ đầu tư) | thư viện',
		$d . 'mat-tien-duong-2-9.jpg | Mặt tiền M Riverside trên đường 2/9 (phối cảnh chủ đầu tư) | thư viện',
		$d . 'phong-ngu-view-song-han.jpg | Phòng ngủ M Riverside nhìn sông Hàn lúc hoàng hôn (phối cảnh chủ đầu tư) | thư viện',
		$d . 'nha-mau-1pn-phong-khach.jpg | Nhà mẫu căn 1PN M Riverside: phòng khách và quầy bar (nội thất minh họa) | thư viện',
		$d . 'nha-mau-1pn-phong-ngu.jpg | Nhà mẫu căn 1PN M Riverside: phòng ngủ nhìn sông Hàn (nội thất minh họa) | thư viện',
		$d . 'nha-mau-2pn-phong-khach.jpg | Nhà mẫu căn 2PN M Riverside: phòng khách (nội thất minh họa) | thư viện',
		$d . 'nha-mau-2pn-bep-an.jpg | Nhà mẫu căn 2PN M Riverside: bếp và bàn ăn (nội thất minh họa) | thư viện',
		$d . 'sanh-don.jpg | Sảnh đón tầng 1 M Riverside (phối cảnh chủ đầu tư) | tiện ích | Sảnh đón',
		$d . 'khong-gian-lam-viec.jpg | Không gian làm việc nhìn ra sông Hàn tại M Riverside (phối cảnh chủ đầu tư) | tiện ích | Không gian làm việc',
		$d . 'ho-boi-vo-cuc-tang-thuong.jpg | Hồ bơi vô cực tầng thượng M Riverside nhìn sông Hàn (phối cảnh chủ đầu tư) | tiện ích | Hồ bơi vô cực',
		$d . 'nha-hang-view-song-han.jpg | Nhà hàng M Riverside nhìn ra sông Hàn (phối cảnh chủ đầu tư) | tiện ích | Nhà hàng',
		$d . 'phong-gym-yoga.jpg | Phòng gym – yoga M Riverside (phối cảnh chủ đầu tư) | tiện ích | Gym – yoga',
		$d . 'layout-studio-1.jpg | Layout căn studio M Riverside (phối cảnh 2.5D minh họa) | layout | Studio',
		$d . 'layout-1pn-1.jpg | Layout căn 1 phòng ngủ M Riverside (phối cảnh 2.5D minh họa) | layout | 1PN',
		$d . 'layout-2pn-1.jpg | Layout căn 2 phòng ngủ M Riverside (phối cảnh 2.5D minh họa) | layout | 2PN',
		$d . 'layout-studio-2.jpg | Layout căn studio M Riverside – kiểu 2, hai căn đối xứng (phối cảnh 2.5D minh họa) | thư viện',
		$d . 'layout-1pn-2.jpg | Layout căn 1 phòng ngủ M Riverside – kiểu 2 (phối cảnh 2.5D minh họa) | thư viện',
		$d . 'layout-2pn-2.jpg | Layout căn 2 phòng ngủ M Riverside – kiểu 2, hai căn đối xứng (phối cảnh 2.5D minh họa) | thư viện',
		$d . 'layout-2pn-3.jpg | Layout căn 2 phòng ngủ M Riverside – kiểu 3 (phối cảnh 2.5D minh họa) | thư viện',
	);
}

function hh_mriv_0127_meta() {
	return array(
		'hh_p_type'             => 'Căn hộ thương mại dịch vụ và căn hộ kết hợp văn phòng ven sông Hàn, mô hình Work – Live – Resort',
		'hh_p_scale'            => '1.853,25 m² đất',
		'hh_p_unit_area'        => 'Khoảng 31,1 – 99,3 m²',
		'hh_p_highlights'       => "Ba mặt tiền 2/9 – Bình Hiên – Đào Tấn, đối diện công viên APEC, cách cầu Rồng khoảng 300 m\nView trực diện sông Hàn, gần trung tâm tài chính quốc tế Đà Nẵng\nChủ đầu tư Nhật Bản Kyoritsu Maintenance – kinh nghiệm vận hành khách sạn, lưu trú\nMô hình Work – Live – Resort: co-working, nhà hàng, hồ bơi vô cực tầng thượng\nChính sách tới 31/01/2027: chiết khấu 17% khi thanh toán nhanh 95%, vay 70% lãi suất 0% trong 24 tháng\nTổng thầu Central, tư vấn quản lý dự án Artelia (Pháp)",
		'hh_p_design_desc'      => 'Tòa tháp 25 tầng nổi, 3 tầng hầm với 312 căn. Tầng 1 là sảnh đón và không gian làm việc chung; tầng 2 – 8 là căn hộ thương mại kết hợp văn phòng, tầng 6 có nhà hàng – café và phòng họp; tầng 9 – 25 là căn hộ thương mại dịch vụ; tầng thượng có hồ bơi vô cực, lounge – bar, gym – yoga, sauna. Theo tài liệu chủ đầu tư, tòa nhà dùng kính Low-E 2 lớp.',
		'hh_p_unit_types'       => "Studio (89 căn) | 31,1 – 45,7 m² | – | Khoảng 117 triệu/m² (tham khảo)\nCăn 1PN (129 căn) | 35,5 – 69,6 m² | 1 | Khoảng 126 triệu/m² (tham khảo)\nCăn 2PN (89 căn) | 76,8 – 99,3 m² | 2 | Khoảng 128 triệu/m² (tham khảo)\nCăn đặc biệt (5 căn) | – | – | Liên hệ",
		'hh_p_amenities_in'     => "Hồ bơi vô cực tầng thượng nhìn sông Hàn\nLounge – bar tầng thượng\nPhòng gym – yoga, sauna\nNhà hàng – café, phòng họp (tầng 6)\nSảnh đón, không gian làm việc chung (tầng 1)",
		'hh_p_ownership'        => 'Tài liệu chủ đầu tư ghi đất thương mại dịch vụ sử dụng lâu dài; căn hộ cấp giấy chứng nhận khi đủ điều kiện theo quy định (cần đối chiếu hợp đồng mua bán)',
		'hh_p_policy'           => "Chính sách bán hàng của chủ đầu tư, áp dụng từ 01/11/2026 đến 31/01/2027:\nĐặt chỗ, ký cọc sớm 50 căn đầu tiên: chiết khấu 3%\nĐặt chỗ, ký cọc căn thứ 51 – 180: chiết khấu 2%\nThanh toán nhanh 95%: chiết khấu 17%\nMua từ căn thứ 2: chiết khấu 1% (áp dụng cho 50 căn đầu tiên)\nKhông dùng bảo lãnh ngân hàng: chiết khấu 0,5%\nVay tới 70%, lãi suất 0% và ân hạn nợ gốc 24 tháng hoặc tới khi bàn giao (tùy mốc nào đến sau)\nMiễn phí quản lý 24 tháng từ ngày bàn giao thực tế\nCác mức chiết khấu không cộng dồn, tính lần lượt theo thứ tự",
		'hh_p_offer_title'      => 'Chiết khấu 17% khi thanh toán nhanh 95%',
		'hh_p_offer_note'       => 'Theo chính sách bán hàng của chủ đầu tư, áp dụng từ 01/11/2026 đến 31/01/2027. Các mức chiết khấu không cộng dồn.',
		'hh_p_offer_stats'      => "17% | Chiết khấu khi thanh toán nhanh 95%\n3% | Chiết khấu 50 căn đầu tiên\n0% | Lãi suất 24 tháng, vay tới 70%\n24 tháng | Miễn phí quản lý",
		'hh_p_payment'          => "Đặt chỗ | Khi chọn căn | 50 triệu\nĐặt cọc | Ký thỏa thuận đặt cọc | 100 triệu (studio, 1PN) – 200 triệu (2PN)\nĐợt 1 | 7 ngày sau đặt cọc | 10%\nĐợt 2 – 13 | Theo tiến độ, đợt 13 khoảng 18 tháng sau ký hợp đồng mua bán | 5% mỗi đợt, lũy kế 70%\nĐợt 14 | Nhận bàn giao căn hộ | 25%\nĐợt 15 | Nhận giấy chứng nhận | 5%",
		'hh_p_loan'             => 'Ngân hàng cho vay tới 70% giá trị căn, thời hạn tối đa 35 năm. Chủ đầu tư hỗ trợ lãi suất 0% và ân hạn nợ gốc 24 tháng hoặc tới khi bàn giao (tùy mốc nào đến sau), miễn phí tất toán trước hạn trong thời gian hỗ trợ. Giải ngân: tối đa 40% đợt đầu, 25% khi nhận nhà, 5% khi ra sổ. Giá căn đã gồm VAT, chưa gồm 2% kinh phí bảo trì.',
		'hh_p_handover_std'     => 'Hoàn thiện cơ bản (thương hiệu hoặc tương đương): sàn porcelain Vietceramics, sàn gỗ phòng ngủ An Cường, sơn Jotun, trần Vĩnh Tường; cửa chính chống cháy, khóa thông minh; thiết bị vệ sinh Innoci/Kohler, bình nóng lạnh Ferroli/Ariston; điều hòa âm trần LG Multi, chuông cửa có hình; tủ bếp An Cường, mặt đá thạch anh, bếp từ âm, hút mùi âm tủ, chậu rửa inox 304. Không gồm nội thất rời.',
		'rank_math_description' => 'M Riverside Đà Nẵng: 312 căn studio – 2PN bên sông Hàn, số 6 đường 2/9, Hải Châu. Xem ảnh nhà mẫu, layout và chính sách chiết khấu 17% tới 31/01/2027.',
	);
}

/** Ô chính sách đã lên web lúc 15:33 02/01/2027 (dòng 3% – 2% gộp nên khung chỉ hiện số 2%). */
function hh_mriv_0127_policy_v1() {
	return str_replace( "Đặt chỗ, ký cọc sớm 50 căn đầu tiên: chiết khấu 3%\nĐặt chỗ, ký cọc căn thứ 51 – 180: chiết khấu 2%\n", "Đặt chỗ, ký cọc sớm: chiết khấu 3% cho 50 căn đầu tiên, 2% cho căn thứ 51 – 180\n", hh_mriv_0127_meta()['hh_p_policy'] );
}

/** Bản đã lên web lúc 15:33 02/01/2027 – mục nhận định nằm trong "Pháp lý và tiến độ" nên bị giao diện ẩn cùng mục đó. */
function hh_mriv_0127_content_v1() {
	return '<p><strong>M Riverside Đà Nẵng</strong> (M Riverside Danang) là tòa tháp 25 tầng nổi, 3 tầng hầm tại số 6 đường 2/9, phường Hải Châu, trên khu đất 1.853,25 m² có ba mặt tiền 2/9 – Bình Hiên – Đào Tấn, liền kề sông Hàn và đối diện công viên APEC. Dự án do Kyoritsu Maintenance Việt Nam (Nhật Bản) phát triển cùng Sao Mai Việt (HNX: UNI), tổng thầu Central, tư vấn quản lý dự án Artelia.</p>
<h2>Công năng từng tầng</h2>
<ul>
<li>Tầng 1: sảnh đón và không gian làm việc chung.</li>
<li>Tầng 2 – 8: căn hộ thương mại kết hợp văn phòng; tầng 6 có nhà hàng – café và phòng họp.</li>
<li>Tầng 9 – 25: căn hộ thương mại dịch vụ.</li>
<li>Tầng thượng: hồ bơi vô cực nhìn sông Hàn, lounge – bar, gym – yoga, sauna.</li>
</ul>
<p>Theo tài liệu chủ đầu tư, tòa nhà dùng kính Low-E 2 lớp, vận hành theo tiêu chuẩn khách sạn 5 sao; đất thương mại dịch vụ sử dụng lâu dài.</p>
<h2>Quy mô và các loại căn hộ</h2>
<p>M Riverside có 312 căn hộ (số căn từng loại theo báo chí 2026, diện tích theo tài liệu chủ đầu tư):</p>
<ul>
<li>89 căn studio 31,1 – 45,7 m², khoảng 117 triệu/m² (tham khảo).</li>
<li>129 căn 1 phòng ngủ 35,5 – 39,8 m², căn lớn 69,6 m² ở tầng 6 – 8; khoảng 126 triệu/m².</li>
<li>89 căn 2 phòng ngủ 76,8 – 80,2 m², căn lớn 99,3 m² ở tầng 6 – 8; khoảng 128 triệu/m².</li>
<li>5 căn đặc biệt – liên hệ để nhận thông tin.</li>
</ul>
<p>Giá chào bán tham khảo từ khoảng 3,5 tỷ/căn, khoảng 104 – 136 triệu/m² tùy hướng nhìn thành phố, sông Hàn hay trực diện sông – biển. Giá đã gồm VAT, chưa gồm 2% kinh phí bảo trì.</p>
<h2>Chính sách bán hàng tới 31/01/2027</h2>
<p>Theo thông báo chính sách bán hàng của chủ đầu tư, áp dụng từ 01/11/2026 đến 31/01/2027:</p>
<ul>
<li>Đặt chỗ, ký cọc sớm: chiết khấu 3% cho 50 căn đầu tiên, 2% cho căn thứ 51 – 180.</li>
<li>Thanh toán nhanh 95%: chiết khấu 17%.</li>
<li>Mua từ căn thứ 2: chiết khấu 1% (áp dụng cho 50 căn đầu tiên).</li>
<li>Không dùng bảo lãnh ngân hàng: chiết khấu 0,5%.</li>
<li>Vay tới 70%, lãi suất 0% và ân hạn nợ gốc 24 tháng hoặc tới khi bàn giao (tùy mốc nào đến sau); miễn phí tất toán trước hạn trong thời gian hỗ trợ.</li>
<li>Miễn phí quản lý 24 tháng từ ngày bàn giao thực tế.</li>
</ul>
<p>Các mức chiết khấu không cộng dồn mà tính lần lượt theo thứ tự.</p>
<h2>Lịch thanh toán</h2>
<p>Đặt chỗ 50 triệu; đặt cọc 100 triệu với studio, 1PN và 200 triệu với 2PN. Phương án thanh toán chuẩn chia 15 đợt:</p>
<ul>
<li>Đợt 1 (7 ngày sau đặt cọc): 10%.</li>
<li>Đợt 2 – 13: mỗi đợt 5%; tới đợt 13 (khoảng 18 tháng sau ký hợp đồng mua bán) đạt 70%.</li>
<li>Đợt 14 – nhận bàn giao: 25%.</li>
<li>Đợt 15 – nhận giấy chứng nhận: 5%.</li>
</ul>
<p>Khách chọn thanh toán nhanh đóng 95% ở đợt 1 và được chiết khấu 17%. Khách vay, ngân hàng giải ngân tối đa 40% ở đợt đầu, 25% khi nhận nhà và 5% khi ra sổ; thời hạn vay tối đa 35 năm.</p>
<h2>Tiêu chuẩn bàn giao</h2>
<p>Căn hộ bàn giao hoàn thiện cơ bản theo bảng tiêu chuẩn của chủ đầu tư (thương hiệu hoặc tương đương):</p>
<ul>
<li>Sàn porcelain Vietceramics, sàn gỗ phòng ngủ An Cường, sơn Jotun, trần Vĩnh Tường.</li>
<li>Cửa chính chống cháy, khóa thông minh.</li>
<li>Thiết bị vệ sinh Innoci hoặc Kohler, bình nóng lạnh Ferroli hoặc Ariston.</li>
<li>Điều hòa âm trần LG Multi, chuông cửa có hình.</li>
<li>Tủ bếp An Cường, mặt đá thạch anh, bếp từ âm, máy hút mùi âm tủ, chậu rửa inox 304.</li>
</ul>
<p>Không bàn giao nội thất rời như giường, sofa, bàn ăn. Nội thất trong ảnh nhà mẫu chỉ mang tính minh họa.</p>
<h2>Pháp lý và tiến độ</h2>
<p>Dự án đã có giấy phép môi trường (11/2023) và giấy phép xây dựng số 18/GPXD (8/2024). Căn hộ được cấp giấy chứng nhận khi đủ điều kiện theo quy định. Tháng 7/2026 khai trương nhà mẫu, phần hầm thi công hoàn thiện; tháng 9/2026 dự án triển khai bán hàng.</p>
<p><strong>Nhận định của Hoàng Hiệp:</strong> M Riverside hợp với khách cần căn nhỏ ở trung tâm, sát sông Hàn, để ở hoặc cho chuyên gia, khách công tác thuê. Chính sách hiện tại còn hiệu lực tới 31/01/2027; khách muốn hưởng mức 3% cho 50 căn đầu nên hỏi Hiệp số căn còn trong nhóm này trước khi đặt chỗ.</p>
<p>Xem thêm: <a href="/m-riverside-da-nang-gia-chinh-sach/">giá và chính sách M Riverside</a>, <a href="/chon-can-ho-m-riverside-da-nang/">cách chọn căn hộ M Riverside</a>, <a href="/khu-vuc/hai-chau/">dự án khu Hải Châu</a>, <a href="/loai-du-an/can-ho-so-huu-lau-dai/">căn hộ sở hữu lâu dài Đà Nẵng</a>.</p>
<p>Liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> để nhận bảng giá chi tiết, căn đẹp theo view và chính sách mới nhất của M Riverside Đà Nẵng.</p>';
}

/** Bản hiện hành: nhận định, link liên quan và liên hệ tách thành mục riêng để không bị ẩn cùng mục Pháp lý. */
function hh_mriv_0127_content() {
	return str_replace( '<p><strong>Nhận định của Hoàng Hiệp:</strong> ', "<h2>Nhận định của Hoàng Hiệp</h2>\n<p>", hh_mriv_0127_content_v1() );
}

/** Bản gốc (data-m-riverside.php) – chỉ thay ô nào trên web vẫn đúng bằng bản gốc, không đè chỗ anh Hiệp tự sửa. */
function hh_mriv_0127_orig() {
	$all = function_exists( 'hh_dataset_m_riverside' ) ? hh_dataset_m_riverside( array() ) : array();
	return $all[0] ?? array();
}

function hh_mriv_0127_merge( $cur, $lines ) {
	$cur = (string) $cur;
	$add = array_filter( $lines, static fn( $l ) => false === strpos( $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		if ( ! HH_MRIV_0127_DANG ) {
			return $projects;
		}
		foreach ( $projects as $i => $p ) {
			if ( 'm-riverside-da-nang' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			foreach ( hh_mriv_0127_meta() as $k => $v ) {
				if ( isset( $p['meta'][ $k ] ) && $p['meta'][ $k ] !== $v ) {
					$projects[ $i ]['fix_meta'][ $k ] = array_merge( (array) ( $p['fix_meta'][ $k ] ?? array() ), array( $p['meta'][ $k ] ) );
				}
				$projects[ $i ]['meta'][ $k ] = $v;
			}
			$projects[ $i ]['meta']['hh_p_image_links'] = hh_mriv_0127_merge( $p['meta']['hh_p_image_links'] ?? '', hh_mriv_0127_img() );
			$old = (string) ( $p['content'] ?? '' );
			$projects[ $i ]['content']     = hh_mriv_0127_content();
			$projects[ $i ]['fix_content'] = array_merge( (array) ( $p['fix_content'] ?? array() ), array( $old, hh_mriv_0127_content_v1() ) );
		}
		return $projects;
	},
	99
);

function hh_mriv_0127_apply() {
	if ( ! HH_MRIV_0127_DANG || get_option( 'hh_mriv_0127' ) ) {
		return;
	}
	$p = get_page_by_path( 'm-riverside-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$orig = hh_mriv_0127_orig();
	foreach ( hh_mriv_0127_meta() as $k => $v ) {
		$cur = (string) get_post_meta( $p->ID, $k, true );
		if ( '' === $cur || $cur === (string) ( $orig['meta'][ $k ] ?? "\0" ) ) {
			update_post_meta( $p->ID, $k, $v );
		}
	}
	$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$new   = hh_mriv_0127_merge( $links, hh_mriv_0127_img() );
	if ( $new !== $links ) {
		update_post_meta( $p->ID, 'hh_p_image_links', $new );
		if ( function_exists( 'hh_img_links_queue' ) ) {
			hh_img_links_queue( $p->ID );
		}
	}
	$norm = static fn( $s ) => preg_replace( '/\s+/', '', (string) $s );
	if ( isset( $orig['content'] ) && $norm( $p->post_content ) === $norm( $orig['content'] ) ) {
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => hh_mriv_0127_content() ) ) );
	}
	update_post_meta( $p->ID, '_hh_data_touched', time() );
	if ( function_exists( 'hh_rm_sync_project_title' ) ) {
		hh_rm_sync_project_title( get_post( $p->ID ) );
	}
	update_option( 'hh_mriv_0127', 1, false );
	if ( function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $p->ID ), 'cập nhật M Riverside 01/2027' );
	}
}
add_action( 'init', 'hh_mriv_0127_apply', 120 );

// Lần 2 (02/01/2027): trang đã nhận bản v1.
// – Ô nhiều dòng trên web lưu xuống dòng kiểu \r\n nên lần 1 không khớp bản gốc (điểm nổi bật, tiện ích, loại căn) → so khớp bỏ \r.
// – Loại hình bỏ ngoặc (thẻ Tổng quan cắt chữ ở dấu ngoặc); ô chính sách tách dòng 3% và 2%.
// – Tách mục "Nhận định của Hoàng Hiệp" (lần 1 nằm trong mục Pháp lý nên bị ẩn cùng).
// – Ảnh layout: trang dự án gắn ảnh theo thứ tự bảng loại căn → xếp studio, 1PN, 2PN mới lên đầu, bỏ ảnh layout studio cũ khỏi mục layout.
function hh_mriv_0127_apply_b() {
	if ( ! HH_MRIV_0127_DANG || ! get_option( 'hh_mriv_0127' ) || get_option( 'hh_mriv_0127b' ) ) {
		return;
	}
	$p = get_page_by_path( 'm-riverside-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$nl   = static fn( $s ) => trim( str_replace( "\r", '', (string) $s ) );
	$orig = hh_mriv_0127_orig();
	foreach ( hh_mriv_0127_meta() as $k => $v ) {
		$cur  = $nl( get_post_meta( $p->ID, $k, true ) );
		$v1   = array(
			'hh_p_policy' => hh_mriv_0127_policy_v1(),
			'hh_p_type'   => 'Căn hộ thương mại kết hợp văn phòng (tầng 2 – 8) và căn hộ thương mại dịch vụ (tầng 9 – 25) ven sông Hàn, mô hình Work – Live – Resort',
		);
		$olds = array( $nl( $orig['meta'][ $k ] ?? "\0" ), isset( $v1[ $k ] ) ? $nl( $v1[ $k ] ) : "\0" );
		if ( $cur !== $nl( $v ) && ( '' === $cur || in_array( $cur, $olds, true ) ) ) {
			update_post_meta( $p->ID, $k, $v );
		}
	}
	$norm = static fn( $s ) => preg_replace( '/\s+/', '', (string) $s );
	if ( $norm( $p->post_content ) === $norm( hh_mriv_0127_content_v1() ) ) {
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => hh_mriv_0127_content() ) ) );
	}
	$done  = (array) get_post_meta( $p->ID, '_hh_img_links', true );
	$key   = static fn( $f ) => 'plugin:img/m-riverside/m-riverside-da-nang-' . $f . '.jpg';
	$first = array_values( array_filter( array_map( static fn( $f ) => is_int( $done[ $key( $f ) ] ?? null ) ? $done[ $key( $f ) ] : 0, array( 'layout-studio-1', 'layout-1pn-1', 'layout-2pn-1' ) ) ) );
	if ( 3 === count( $first ) ) {
		$oldly = is_int( $done[ $key( 'layout-can-studio' ) ] ?? null ) ? $done[ $key( 'layout-can-studio' ) ] : 0;
		$cur   = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $p->ID, 'hh_p_unit_layouts', true ) ) ) );
		$rest  = array_diff( $cur, $first, array( $oldly ) );
		update_post_meta( $p->ID, 'hh_p_unit_layouts', implode( ',', array_merge( $first, $rest ) ) );
		update_option( 'hh_mriv_0127b', 1, false );
	}
	if ( function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $p->ID ), 'M Riverside: sửa lần 2' );
	}
}
add_action( 'init', 'hh_mriv_0127_apply_b', 121 );
