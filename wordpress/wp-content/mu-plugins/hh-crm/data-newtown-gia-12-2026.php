<?php
/**
 * Newtown Diamond – giá "chỉ từ", chính sách, thanh toán theo bộ tài liệu bán hàng anh Hiệp gửi 07/12/2026
 * (bảng hàng tòa The Diamond + The Ruby, phiếu tính giá quỹ chủ đầu tư 28/10/2026, CSBH 28/10 và 24/09/2026, Q&A).
 * Giá gồm VAT & phí bảo trì, trước chiết khấu. Không đăng mã căn, bảng hàng, số tài khoản, hoa hồng, tên đơn vị phân phối.
 */

defined( 'ABSPATH' ) || exit;

function hh_newtown_gia_1226_meta() {
	return array(
		'hh_p_price_from'    => 3504,
		'hh_p_unit_types'    => "Căn 1PN | 34,7 – 45,7 m² | 1 | Chỉ từ khoảng 3,50 tỷ\nCăn 1PN+1 | 68,1 m² | 1 + phòng đa năng | Chỉ từ khoảng 5,46 tỷ\nCăn 2PN | 73,3 – 94,4 m² | 2 | Chỉ từ khoảng 5,74 tỷ\nCăn 3PN | 88,1 – 131,5 m² | 3 | Chỉ từ khoảng 7,22 tỷ",
		'hh_p_price_table'   => "The Ruby | 44,9 – 98,4 m² | 3,71 – 9,03 tỷ | 1PN từ 3,71 tỷ, 2PN (bàn giao hoàn thiện) từ 5,74 tỷ, 3PN từ 7,22 tỷ\nThe Diamond | 34,7 – 131,5 m² | 3,50 – 14,20 tỷ | 1PN từ 3,50 tỷ, 1PN+1 từ 5,46 tỷ, 2PN từ 6,53 tỷ, 3PN từ 9,39 tỷ\nGhi chú | – | – | Giá tham khảo theo bảng hàng 12/2026, gồm VAT & phí bảo trì, chưa trừ chiết khấu; diện tích thông thủy. The Sapphire: liên hệ",
		'hh_p_offer_title'   => 'Căn 3PN quỹ chủ đầu tư: quà 380 triệu, vay 0% lãi 24 tháng hoặc thanh toán sớm chiết khấu 9%',
		'hh_p_offer_deadline' => '31/12/2026',
		'hh_p_policy'        => "Căn 3PN quỹ chủ đầu tư (tòa The Diamond) – áp dụng 28/10 – 31/12/2026: quà hoàn thiện không gian sống 380 triệu trừ vào giá\nThanh toán theo tiến độ: chiết khấu 5%; thanh toán sớm 95%: chiết khấu 9% (trên giá chưa VAT & phí bảo trì)\nVay đến 70% giá trị: hỗ trợ lãi suất 0% trong 24 tháng, miễn phí trả nợ trước hạn trong thời gian hỗ trợ\nMiễn phí dịch vụ quản lý 12 tháng; thẻ golf miễn phí thường niên (3PN 15 năm)\nCăn giá từ 8 tỷ: quyền dùng 1 chỗ đỗ ô tô, miễn phí gửi xe 5 năm\nCăn chuyển nhượng hợp đồng (The Diamond, The Ruby, The Sapphire): vay 0% lãi đến 24 tháng, ân hạn gốc đến 60 tháng; thanh toán sớm chiết khấu đến 13,5%; quà 100 – 150 triệu; gói hoàn thiện nội thất tòa The Diamond 120 – 350 triệu\nĐặt cọc 100 triệu/căn – chính sách thay đổi theo đợt, hỏi lại trước khi chốt",
		'hh_p_payment'       => "Đặt cọc | 100 triệu/căn | Ký thỏa thuận đặt cọc trong 2 ngày làm việc\nKý hợp đồng mua bán | Đủ 20% | Trong 15 ngày\nĐợt 2 – 4 | Mỗi đợt 5% | Cách nhau 45 ngày\nĐợt 5 – 11 | Mỗi đợt 5% | Cách nhau 30 ngày\nNhận nhà | 25% + phí bảo trì | Khi bàn giao\nNhận sổ | 5% | Khi có giấy chứng nhận",
		'hh_p_handover_std'  => 'Bàn giao thô hoặc hoàn thiện tùy căn. Thô: sàn, trần bê tông, tường xây chưa trát; khóa điện tử 4 chức năng, cửa gỗ chống cháy, cửa nhôm kính hộp, lan can kính cường lực, chuông hình; điện, nước, internet chờ sẵn đầu chờ. Hoàn thiện: thêm thiết bị vệ sinh Toto/American Standard hoặc tương đương, mặt lavabo đá, tủ bếp An Cường hoặc tương đương.',
		'hh_p_ownership'     => 'Sở hữu lâu dài (người Việt Nam). Người nước ngoài chỉ mua trực tiếp từ chủ đầu tư (trong hạn mức được phép)',
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'newtown-diamond-da-nang' === ( $p['slug'] ?? '' ) ) {
				foreach ( hh_newtown_gia_1226_meta() as $k => $v ) {
					$projects[ $i ]['meta'][ $k ] = $v;
				}
			}
		}
		return $projects;
	},
	99
);

function hh_newtown_gia_1226_apply() {
	if ( get_option( 'hh_newtown_gia_1226' ) ) {
		return;
	}
	$p = get_page_by_path( 'newtown-diamond-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	foreach ( hh_newtown_gia_1226_meta() as $k => $v ) {
		update_post_meta( $p->ID, $k, $v );
	}
	update_option( 'hh_newtown_gia_1226', 1, false );
}
add_action( 'init', 'hh_newtown_gia_1226_apply', 120 );
