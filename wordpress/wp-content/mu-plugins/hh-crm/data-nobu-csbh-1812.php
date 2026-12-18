<?php
/**
 * Nobu Residences Đà Nẵng – chính sách bán hàng áp dụng 11/10/2026 – 31/03/2027 (4 ảnh anh Hiệp gửi 18/12/2026:
 * vay hỗ trợ lãi suất, thanh toán Chuẩn / Nhanh 50% / Nhanh 70% / Giãn 01 / Giãn 02). Chỉ lấy thông tin, không dùng ảnh
 * (ảnh có logo đơn vị phân phối). Chiết khấu chọn căn / 24 giờ / mua nhiều căn giữ theo tin 20/11/2026.
 * NHÁP: chưa require, chờ anh Hiệp trả lời "đăng".
 */
defined( 'ABSPATH' ) || exit;
function hh_nobu_csbh_1812_meta() {
	return array(
		'hh_p_offer_title'    => 'Chiết khấu theo phương thức thanh toán 7,5% – 14%, vay ân hạn gốc và hỗ trợ lãi suất 24 tháng',
		'hh_p_offer_deadline' => '31/03/2027',
		'hh_p_offer_note'     => 'Theo chính sách bán hàng Nobu Residences Đà Nẵng áp dụng từ 11/10/2026 đến hết 31/03/2027 – điều kiện chi tiết từng căn liên hệ Hoàng Hiệp.',
		'hh_p_offer_stats'    => "14% | Chiết khấu thanh toán nhanh 70%\n10% | Chiết khấu thanh toán chuẩn\n24 tháng | Ân hạn gốc, hỗ trợ lãi suất\n100 triệu | Đặt chỗ (không hoàn lại)",
		'hh_p_policy'         => "Áp dụng từ 11/10/2026 đến hết 31/03/2027\nThanh toán Chuẩn: chiết khấu 10%\nThanh toán Nhanh 50%: chiết khấu 12,5% (10% sau 7 ngày, 40% sau 30 ngày)\nThanh toán Nhanh 70%: chiết khấu 14% (10% sau 7 ngày, 60% sau 30 ngày; 25% khi bàn giao, 5% khi cấp sổ)\nThanh toán Giãn 01: chiết khấu 8,5% – trước bàn giao 70%, sau bàn giao 25% chia 3 đợt mỗi 90 ngày, 5% khi cấp sổ; chỉ áp dụng cho căn tham gia chương trình cho thuê\nThanh toán Giãn 02: chiết khấu 7,5% – khi bàn giao đóng tổng 55%, sau bàn giao 40% chia 4 đợt mỗi 90 ngày, 5% khi cấp sổ; chỉ áp dụng cho căn Studio và 1PN, bắt buộc tham gia chương trình cho thuê\nVay ngân hàng: ân hạn gốc, hỗ trợ lãi suất 24 tháng kể từ ngày giải ngân đầu tiên (khách đóng 5% mỗi đợt, ngân hàng giải ngân khoảng 70%)\nChiết khấu chọn căn 2%; quyết định trong 24 giờ thêm 0,5%; mua nhiều căn: 2 căn giảm 1%, 3 căn giảm 1,5%, từ 4 căn giảm 2% (theo chính sách 11/2026)",
		'hh_p_payment'        => "Đặt chỗ | Khi chọn căn (không hoàn lại) | 100 triệu đồng\nĐợt 1 | Sau đặt chỗ 7 ngày | 10%\nĐợt 2 | 60 ngày sau đợt 1 | 10%\nĐợt 3 – 6 | Mỗi đợt cách nhau 60 ngày | 5% mỗi đợt (tổng 20%)\nĐợt 7 | 60 ngày sau đợt 6 | 10%\nBàn giao | Khi nhận nhà | 45%\nCấp giấy chứng nhận | Khi nhận sổ | 5%",
	);
}
add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'nobu-da-nang' === ( $p['slug'] ?? '' ) ) {
				foreach ( hh_nobu_csbh_1812_meta() as $k => $v ) {
					$projects[ $i ]['meta'][ $k ] = $v;
				}
			}
		}
		return $projects;
	},
	99
);
function hh_nobu_csbh_1812_apply() {
	if ( get_option( 'hh_nobu_csbh_1812' ) ) {
		return;
	}
	$p = get_page_by_path( 'nobu-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	foreach ( hh_nobu_csbh_1812_meta() as $k => $v ) {
		update_post_meta( $p->ID, $k, $v );
	}
	update_option( 'hh_nobu_csbh_1812', 1, false );
	if ( function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $p->ID ), 'chính sách Nobu 18/12/2026' );
	}
}
add_action( 'init', 'hh_nobu_csbh_1812_apply', 120 );
