<?php
/**
 * Peninsula Đà Nẵng – bổ sung 11/12/2026 từ thư mục Drive anh Hiệp gửi (bộ câu hỏi dự án, layout căn hộ):
 * 7 layout căn hộ tiêu biểu (đã xoá mã căn), thông số kỹ thuật, đơn vị thiết kế – thi công, tiêu chuẩn bàn giao chi tiết,
 * ngân hàng bảo lãnh, giá thuê tham khảo. Không đăng mã căn, số điện thoại / website đơn vị phân phối, hồ sơ pháp lý.
 * Bản nhập dữ liệu chỉ điền ô trống, nên cập nhật một lần lên web (ô đã có người sửa tay thì giữ nguyên, trừ tiêu chuẩn bàn giao bản cũ).
 */

defined( 'ABSPATH' ) || exit;

function hh_peninsula_1226_lines() {
	$im = static fn( $f, $alt, $title ) => "plugin:img/peninsula/peninsula-da-nang-$f.jpg | $alt | mặt bằng | $title";
	return array(
		$im( 'layout-1pn-45m2', 'Layout căn hộ 1 phòng ngủ 45,4 m² Peninsula Đà Nẵng', 'Layout 1PN 45 m²' ),
		$im( 'layout-1pn-48m2', 'Layout căn hộ 1 phòng ngủ 48,7 m² Peninsula Đà Nẵng', 'Layout 1PN 48 m²' ),
		$im( 'layout-2pn-62m2', 'Layout căn hộ 2 phòng ngủ 62,2 m² Peninsula Đà Nẵng', 'Layout 2PN 62 m²' ),
		$im( 'layout-2pn-72m2', 'Layout căn hộ 2 phòng ngủ 72 m² Peninsula Đà Nẵng', 'Layout 2PN 72 m²' ),
		$im( 'layout-2pn-77m2', 'Layout căn hộ 2 phòng ngủ 77,5 m² Peninsula Đà Nẵng', 'Layout 2PN 77 m²' ),
		$im( 'layout-2pn-96m2-can-goc', 'Layout căn góc 2 phòng ngủ 96,3 m² Peninsula Đà Nẵng', 'Layout 2PN góc 96 m²' ),
		$im( 'layout-3pn-106m2', 'Layout căn hộ 3 phòng ngủ 106,5 m² Peninsula Đà Nẵng', 'Layout 3PN 106 m²' ),
	);
}

function hh_peninsula_1226_meta() {
	return array(
		'hh_p_density'     => '44%',
		'hh_p_builder'     => 'Công ty CP Xây dựng CDC (tổng thầu)',
		'hh_p_designer'    => 'Thiết kế: Công ty CP Kỹ nghệ Việt Nam (VNCI) và Công ty CP Archivina; giám sát: Công ty TNHH CCU và Công ty CP Xây dựng PACIE',
		'hh_p_design_desc' => "Diện tích đất | 7.167,5 m²\nTổng diện tích sàn | 92.651,8 m²\nMật độ xây dựng | 44%\nQuy mô | 941 căn hộ · 30 tầng nổi · 3 tầng hầm (khoảng 19.000 m²)\nChiều cao căn hộ | 3,25 m\nThang máy | 14 thang tốc độ cao Mitsubishi / Otis / Fujitec · 2 thang hàng\nKính – nhôm | Nhôm hệ E100 · kính hộp Low-E dày 27,4 mm\nLan can ban công | Inox 304 và kính cường lực 17,5 mm · cao tối thiểu 1,4 m\nĐiện – nước | Máy phát dự phòng 100% công suất · hệ lọc nước tổng",
		'hh_p_handover_std' => 'Nội thất liền tường (theo chủ đầu tư): phòng khách lát gạch 60×120 Catalan / Viglacera / Vietceramics, phòng ngủ sàn gỗ Kronoswiss / Kronotex / Janmi; tủ bếp An Cường, mặt đá marble, bếp từ và hút mùi Bosch, chậu Hafele; điều hòa multi nối ống gió Mitsubishi Electric / Daikin; thiết bị điện Panasonic / Schneider; sơn Dryvit / Jotun; cửa chống cháy American Doors / An Cường.',
		'hh_p_manager'     => 'Phí quản lý dự kiến 15.000 đ/m²/tháng (điều chỉnh theo Hội nghị nhà chung cư sau khi có Ban quản trị)',
		'hh_p_loan'        => 'Ngân hàng bảo lãnh dự án: VietinBank. Vay tối đa 70% giá trị hợp đồng mua bán, thời hạn tối đa 35 năm, ân hạn gốc theo tiến độ xây dựng (tối đa 24 tháng); lãi suất theo chính sách ngân hàng từng thời kỳ.',
		'hh_p_rent_price'  => 'Tham khảo theo tài liệu dự án: 1PN khoảng 16 triệu, 2PN khoảng 23 triệu, 3PN khoảng 35 triệu đồng/tháng',
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'peninsula-da-nang' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			foreach ( hh_peninsula_1226_meta() as $k => $v ) {
				$projects[ $i ]['meta'][ $k ] = $v;
			}
			$cur = (string) ( $projects[ $i ]['meta']['hh_p_image_links'] ?? '' );
			$add = array_filter( hh_peninsula_1226_lines(), static fn( $l ) => false === strpos( $cur, explode( ' | ', $l )[0] ) );
			if ( $add ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = trim( $cur . "\n" . implode( "\n", $add ) );
			}
		}
		return $projects;
	},
	99
);

function hh_peninsula_1226_apply() {
	if ( get_option( 'hh_peninsula_1226' ) ) {
		return;
	}
	$p = get_page_by_path( 'peninsula-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$old_std = 'Bàn giao toàn bộ nội thất liền tường, thiết bị – vật liệu hạng sang (theo chủ đầu tư)';
	foreach ( hh_peninsula_1226_meta() as $k => $v ) {
		$cur = (string) get_post_meta( $p->ID, $k, true );
		if ( '' === trim( $cur ) || ( 'hh_p_handover_std' === $k && $cur === $old_std ) || ( 'hh_p_design_desc' === $k && false === strpos( $cur, ' | ' ) ) ) {
			update_post_meta( $p->ID, $k, $v );
		}
	}
	$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$add   = array_filter( hh_peninsula_1226_lines(), static fn( $l ) => false === strpos( $links, explode( ' | ', $l )[0] ) );
	if ( $add ) {
		update_post_meta( $p->ID, 'hh_p_image_links', trim( $links . "\n" . implode( "\n", $add ) ) );
		if ( function_exists( 'hh_img_links_requeue_all' ) ) {
			hh_img_links_requeue_all();
		}
	}
	update_option( 'hh_peninsula_1226', 1, false );
	do_action( 'litespeed_purge_all' );
}
add_action( 'init', 'hh_peninsula_1226_apply', 99 );
