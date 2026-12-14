<?php
/**
 * Spana Tower – lịch thanh toán theo CSƯĐ 03/Spana Tower/SPG/06-2026 (từ 03/6/2026) và phiếu tính giá tháng 12/2026
 * (anh Hiệp gửi 14/12/2026). Mốc ngày tính từ ngày ký Hợp đồng thực hiện nguyện vọng (HĐTHNV).
 * Không đăng mã căn, không đăng tên đơn vị phân phối.
 *
 * @package HoangHiepCRM
 */

defined( 'ABSPATH' ) || exit;

function hh_spana_csbh_1226_meta() {
	return array(
		'hh_p_payment'     => implode(
			"\n",
			array(
				'Đặt cọc | 100 triệu (3PN 150 triệu) khi ký HĐTHNV | Mốc ngày bên dưới tính từ ngày ký HĐTHNV',
				'Spana Tower – Không vay (giãn 38 tháng) | 15% ngày 15 (gồm cọc, ký HĐMB) · 10% ngày 60 · 10% ngày 120 · 10% ngày 210 · 10% ngày 300 · 15% ngày 390 (đủ 70%, nhận nhà Sun Early Key) · 5% ngày 510 · 5% ngày 630 · 5% ngày 750 · 5% ngày 870 · 5% ngày 990 · 5% bàn giao hoàn thiện (dự kiến 30/06/2029) | Chiết khấu không vay 5% · nhận nhà sử dụng dự kiến 30/06/2027 khi đã trả đủ 70% · trả trước hạn được 8%/năm',
				'Spana Tower – Vay ngân hàng 70% | 15% ngày 10 (gồm cọc, ký HĐMB) · 70% ngân hàng giải ngân (trong 15 ngày từ ký HĐMB) · 10% ngày 60 · 5% bàn giao (dự kiến 30/06/2027) | Hỗ trợ lãi suất 24 tháng, không muộn hơn 30/6/2028; ân hạn gốc cùng thời gian',
				'Spana Tower – Thanh toán sớm 95% | 15% ngày 15 (gồm cọc, ký HĐMB) · 80% trước 25/12/2026 · 5% bàn giao (dự kiến 30/06/2027) | Chiết khấu thêm 5,5% (tháng 12/2026) cộng chiết khấu không vay 5%; không áp dụng cùng hỗ trợ lãi suất',
			)
		),
		'hh_p_price_table' => implode(
			"\n",
			array(
				'Studio | 31,1 m² thông thủy | Niêm yết khoảng 2,45 tỷ (gồm VAT, phí bảo trì) | Tham khảo 12/2026: không vay còn khoảng 2,25 tỷ; thanh toán sớm 95% còn khoảng 2,13 tỷ',
				'1PN, 2PN, 3PN, Dual Key | Theo tầng, hướng | Liên hệ | Nhận phiếu tính giá căn cụ thể qua Zalo 0904 567 009',
			)
		),
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'spana-tower' === ( $p['slug'] ?? '' ) ) {
				$projects[ $i ]['meta'] = array_merge( (array) ( $p['meta'] ?? array() ), hh_spana_csbh_1226_meta() );
			}
		}
		return $projects;
	},
	80
);
