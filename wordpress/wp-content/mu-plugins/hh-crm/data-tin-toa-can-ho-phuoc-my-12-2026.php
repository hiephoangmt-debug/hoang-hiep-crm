<?php
/**
 * Tin bán tòa căn hộ dịch vụ 7 tầng lô góc Phước Mỹ 1 (Sơn Trà) – anh Hiệp gửi 17/12/2026.
 * Chỉ ghi thông số anh gửi; giá thuê lại là số người bán công bố – ghi rõ "theo thông tin người bán".
 * Ảnh: ảnh thực tế anh gửi, đã làm mờ người qua đường. NHÁP: chưa require trong plugin – chỉ nạp khi anh trả lời "đăng".
 * Nhập cùng nút Nhập dữ liệu (hh_import_single_listings); chạy lại không tạo trùng.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'hh_single_listing_dataset',
	static function ( $list ) {
		$title = 'Bán tòa căn hộ dịch vụ 7 tầng, 14 căn, hồ bơi rooftop – lô góc 2 mặt tiền Phước Mỹ 1, gần biển Mỹ Khê – 62 tỷ';
		$rows  = array(
			'Vị trí'        => 'Lô góc 2 mặt tiền đường Phước Mỹ 1, phường Sơn Trà, gần biển Mỹ Khê',
			'Diện tích đất' => '168 m²',
			'Quy mô'        => '7 tầng, 14 căn hộ khép kín',
			'Cơ cấu căn'    => '8 căn 1 phòng ngủ; 6 căn 2 phòng ngủ, 2 WC',
			'Tầng 1'        => 'Sảnh đón và quán café',
			'Tầng 7'        => 'Rooftop: hồ bơi và không gian café',
			'Dòng tiền'     => 'Đã có đơn vị thuê lại toàn bộ 250 triệu/tháng, khoảng 3 tỷ/năm (theo thông tin người bán)',
			'Giá'           => '62 tỷ – có thương lượng',
		);
		$tbl = '';
		foreach ( $rows as $th => $td ) {
			$tbl .= '<tr><th>' . esc_html( $th ) . '</th><td>' . esc_html( $td ) . '</td></tr>';
		}
		$list[] = array(
			'rev'     => 1,
			'slug'    => 'ban-toa-can-ho-7-tang-phuoc-my-1-son-tra',
			'title'   => $title,
			'excerpt' => 'Bán tòa căn hộ dịch vụ 7 tầng, 14 căn, lô góc 2 mặt tiền Phước Mỹ 1, Sơn Trà, gần biển Mỹ Khê – đất 168 m², hồ bơi rooftop, đã cho thuê lại 250 triệu/tháng. Giá 62 tỷ.',
			'kind'    => 'can-ho-dich-vu',
			'area'    => 'son-tra',
			'image'   => 'img/nha-dat/ban-toa-can-ho-7-tang-phuoc-my-1-son-tra.jpg',
			'alt'     => 'Bán tòa căn hộ Phước Mỹ 1 Sơn Trà 7 tầng lô góc 2 mặt tiền gần biển Mỹ Khê – ảnh thực tế',
			'meta'    => array(
				'hh_deal'               => 'ban',
				'hh_status'             => 'con-hang',
				'hh_price'              => 62000,
				'hh_negotiable'         => '1',
				'hh_address'            => 'Lô góc 2 mặt tiền đường Phước Mỹ 1, phường Sơn Trà, Đà Nẵng',
				'hh_map_address'        => 'Phước Mỹ 1, Sơn Trà, Đà Nẵng',
				'hh_area'               => 168,
				'hh_floors'             => 7,
				'hh_features'           => implode( "\n", array( 'Lô góc 2 mặt tiền Phước Mỹ 1, gần biển Mỹ Khê', '7 tầng, 14 căn hộ khép kín (8 căn 1PN, 6 căn 2PN)', 'Tầng 1 sảnh + café, rooftop hồ bơi + café', 'Đã cho thuê lại toàn bộ 250 triệu/tháng (theo người bán)' ) ),
				'rank_math_title'       => 'Bán tòa căn hộ Phước Mỹ 1: 7 tầng, 14 căn, thuê 250tr/tháng',
				'rank_math_description' => 'Bán tòa căn hộ Phước Mỹ 1, Sơn Trà: lô góc 168 m², 7 tầng, 14 căn, hồ bơi rooftop, đã cho thuê lại 250 triệu/tháng, gần biển Mỹ Khê. Giá 62 tỷ.',
				'rank_math_focus_keyword' => 'bán tòa căn hộ Phước Mỹ',
			),
			'content' => '<p>Bán tòa căn hộ dịch vụ <strong>7 tầng, 14 căn hộ khép kín</strong> trên lô góc 2 mặt tiền đường Phước Mỹ 1 (Sơn Trà), gần biển Mỹ Khê. Đất <strong>168 m²</strong>, tầng 1 làm sảnh đón và quán café, tầng 7 là rooftop có hồ bơi và không gian café. Tòa nhà đã có đơn vị thuê lại toàn bộ với giá <strong>250 triệu/tháng</strong> (khoảng 3 tỷ/năm, theo thông tin người bán) – chủ mới không cần tự vận hành. Giá <strong>62 tỷ</strong>, có thương lượng.</p>
<h2>Thông tin tòa căn hộ Phước Mỹ 1</h2>
<table><tbody>' . $tbl . '</tbody></table>
<h2>Trước khi xuống tiền mua tòa căn hộ cho thuê, cần kiểm tra</h2>
<ul>
<li><strong>Pháp lý</strong>: giấy chứng nhận, giấy phép xây dựng và hoàn công đúng 7 tầng hiện trạng; thẩm duyệt, nghiệm thu PCCC cho nhà nhiều căn hộ có hồ bơi trên mái.</li>
<li><strong>Hợp đồng thuê lại</strong>: thời hạn còn lại, giá thuê và mức tăng hằng năm, tiền cọc, điều khoản chấm dứt và việc hợp đồng có tiếp tục khi đổi chủ hay không.</li>
<li><strong>Hiện trạng</strong>: tòa nhà đang hoàn thiện mặt ngoài – kiểm tra hạng mục còn lại, thang máy, chống thấm hồ bơi, điện nước và nội thất từng căn.</li>
<li><strong>Thuế, phí chuyển nhượng</strong> và thuế cho thuê tài sản theo giá thuê thực tế.</li>
</ul>
<p>Xem thêm các tòa nhà cho thuê khác ở <a href="/mua-ban/can-ho-dich-vu/">mua bán căn hộ dịch vụ Đà Nẵng</a>, <a href="/mua-ban/khach-san/">mua bán khách sạn Đà Nẵng</a> và <a href="/mua-ban/son-tra/">nhà đất Sơn Trà</a>; tham khảo một tòa cùng quy mô gần biển: <a href="/nha-dat/ban-toa-can-ho-dich-vu-7-tang-11-phong-gan-bien-pham-van-dong-ho-nghinh/">tòa căn hộ dịch vụ 7 tầng gần biển Phạm Văn Đồng</a>.</p>
<p>Thông tin do người bán cung cấp tháng 12/2026; giá và tình trạng có thể thay đổi. Hoàng Hiệp kiểm tra pháp lý, hợp đồng thuê và hẹn xem thực tế – nhắn Zalo 0904 567 009.</p>',
		);
		return $list;
	}
);
