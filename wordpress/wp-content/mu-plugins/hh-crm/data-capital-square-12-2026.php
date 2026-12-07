<?php
/**
 * Capital Square Đà Nẵng – cập nhật 12/2026 theo thông tin dự án anh Hiệp gửi (07/12/2026):
 * 2 phân khu Capital State (CĐT Công ty TNHH Mega Assets) và Square District (CĐT Công ty TNHH SIH),
 * khu đất 61.368 m², mật độ xây dựng 49%, 1 tòa TMDV 7 tầng + 14 tòa căn hộ 24 – 29 tầng, 2 tầng hầm liên thông ~118.000 m²,
 * 88+ tiện ích; sở hữu lâu dài (người Việt) – 50 năm (người nước ngoài); tour 360 Kuula.
 * Link nội bộ (chính sách, bảng hàng, mẫu HĐ, quy trình book ký, danh mục bàn giao, Q&A, mặt bằng, marketing, video)
 * chỉ đưa vào Tài liệu Khu Sale (đăng nhập), không đăng ra trang công khai.
 */

defined( 'ABSPATH' ) || exit;

/** Giá trị mới cho trang dự án. */
function hh_capsq_1226_meta() {
	return array(
		'hh_p_developer'  => 'Capital State: Công ty TNHH Mega Assets · Square District: Công ty TNHH SIH',
		'hh_p_address'    => 'Đường Trần Hưng Đạo – Ngô Quyền – Nguyễn Công Trứ, phường An Hải, Đà Nẵng – ven sông Hàn',
		'hh_p_scale'      => '61.368 m² đất',
		'hh_p_density'    => '49%',
		'hh_p_blocks'     => '14 tòa căn hộ + 1 tòa thương mại dịch vụ 7 tầng',
		'hh_p_floors'     => '24 – 29 tầng; 2 tầng hầm liên thông rộng khoảng 118.000 m²',
		'hh_p_type'       => 'Căn hộ cao cấp 1PN – 2PN – 3PN, shophouse khối đế',
		'hh_p_ownership'  => 'Sở hữu lâu dài (người Việt Nam); 50 năm (người nước ngoài, trong hạn mức được phép)',
		'hh_p_zones'      => "Capital State | Căn hộ (CĐT Công ty TNHH Mega Assets) | Khoảng 31.960 m² đất, 7 tòa 26 – 28 tầng, 1.681 căn | Đang mở bán\nSquare District | Căn hộ (CĐT Công ty TNHH SIH) | Khoảng 29.427 m² đất, 7 tòa 24 – 29 tầng, 1.710 căn | Đang mở bán\nTòa thương mại dịch vụ | TMDV | 7 tầng | –",
		'hh_p_highlights' => "Đại đô thị ngay trung tâm Đà Nẵng, 3 mặt tiền Trần Hưng Đạo – Ngô Quyền – Nguyễn Công Trứ\nKhu đất 61.368 m², mật độ xây dựng 49%\n14 tòa căn hộ 24 – 29 tầng và 1 tòa thương mại dịch vụ 7 tầng\n2 tầng hầm liên thông rộng khoảng 118.000 m²\nHơn 88 tiện ích nội khu – số lượng lớn nhất hiện nay (theo chủ đầu tư)\nKhu hồ bơi rộng 1.800 m² với 550 m² mặt nước\nSở hữu lâu dài cho người Việt, 50 năm cho người nước ngoài",
		'hh_p_amenities_in' => "Hơn 88 tiện ích nội khu\nShophouse khối đế thương mại\nTuyến phố đi bộ trung tâm\nQuảng trường, sân khấu ngoài trời\nCổng vòm âm nhạc\nKhu hồ bơi rộng 1.800 m² (550 m² mặt nước), hồ bơi trẻ em\nSân thể thao, sân tập golf mini, sân bóng rổ mini\nChòi nghỉ, vườn cảnh quan, lối dạo\nKhu vui chơi, công viên nước trẻ em\nPhòng gym, yoga, spa\nSky lounge, vườn treo",
	);
}

/** Tour 360 Kuula anh Hiệp gửi. */
const HH_CAPSQ_1226_TOUR = 'https://kuula.co/post/hHsXn/collection/71xHh | Tour 360° toàn dự án | plugin:img/capital-square/capital-square-phoi-canh-toan-canh-ban-ngay.jpg';

const HH_CAPSQ_1226_EXCERPT = 'Đại đô thị Capital Square ngay trung tâm Đà Nẵng (Trần Hưng Đạo, phường An Hải): khu đất 61.368 m², 14 tòa căn hộ 24 – 29 tầng và 1 tòa thương mại 7 tầng, 88+ tiện ích; 2 phân khu Capital State và Square District, căn 1PN – 3PN.';

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'capital-square-da-nang' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			foreach ( hh_capsq_1226_meta() as $k => $v ) {
				$projects[ $i ]['meta'][ $k ] = $v;
			}
			$more = (string) ( $p['meta']['hh_p_tour_360_more'] ?? '' );
			if ( false === strpos( $more, 'kuula.co/post/hHsXn' ) ) {
				$projects[ $i ]['meta']['hh_p_tour_360_more'] = trim( $more . "\n" . HH_CAPSQ_1226_TOUR );
			}
			$projects[ $i ]['excerpt'] = HH_CAPSQ_1226_EXCERPT;
		}
		return $projects;
	},
	99
);

/** Tài liệu nội bộ cho Khu Sale (chỉ người đăng nhập thấy). */
function hh_capsq_1226_docs() {
	return array(
		array( 'Capital Square – Link tổng thể dự án', 'https://byvn.net/uk2s', 'Đào tạo dự án' ),
		array( 'Capital Square – Chính sách bán hàng', 'https://byvn.net/4Oyc', 'Bảng giá & chính sách' ),
		array( 'Capital Square – Bảng hàng', 'https://byvn.net/UdMh', 'Bảng giá & chính sách' ),
		array( 'Capital Square – Mẫu hợp đồng, văn bản', 'https://byvn.net/kKlp', 'Pháp lý' ),
		array( 'Capital Square – Quy trình thủ tục book, ký', 'https://byvn.net/PUun', 'Pháp lý' ),
		array( 'Capital Square – Danh mục bàn giao', 'https://byvn.net/aJMu', 'Mặt bằng & sản phẩm' ),
		array( 'Capital Square – Hỏi đáp (Q&A)', 'https://byvn.net/aMLn', 'Đào tạo dự án' ),
		array( 'Capital Square – Mặt bằng tầng', 'https://byvn.net/Zq2Q', 'Mặt bằng & sản phẩm' ),
		array( 'Capital Square – Bộ tài liệu marketing', 'https://byvn.net/Y1Qo', 'Mẫu bài đăng' ),
		array( 'Capital Square – Tour 360 dự án', 'https://kuula.co/post/hHsXn/collection/71xHh', 'Hình ảnh & video' ),
		array( 'Capital Square – Video dự án', 'https://byvn.net/dr4a', 'Hình ảnh & video' ),
	);
}

function hh_capsq_1226_apply() {
	if ( get_option( 'hh_capsq_1226' ) ) {
		return;
	}
	$p = get_page_by_path( 'capital-square-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	foreach ( hh_capsq_1226_meta() as $k => $v ) {
		update_post_meta( $p->ID, $k, $v );
	}
	$more = (string) get_post_meta( $p->ID, 'hh_p_tour_360_more', true );
	if ( false === strpos( $more, 'kuula.co/post/hHsXn' ) ) {
		update_post_meta( $p->ID, 'hh_p_tour_360_more', trim( $more . "\n" . HH_CAPSQ_1226_TOUR ) );
	}
	wp_update_post( array( 'ID' => $p->ID, 'post_excerpt' => HH_CAPSQ_1226_EXCERPT ) );

	if ( post_type_exists( 'hh-tai-lieu' ) ) {
		$have = get_posts( array( 'post_type' => 'hh-tai-lieu', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_hh_doc_project', 'meta_value' => $p->ID, 'fields' => 'ids' ) );
		$links = array_map( static fn( $id ) => (string) get_post_meta( $id, '_hh_doc_link', true ), $have );
		foreach ( hh_capsq_1226_docs() as $d ) {
			if ( in_array( $d[1], $links, true ) ) {
				continue;
			}
			$id = wp_insert_post( array( 'post_type' => 'hh-tai-lieu', 'post_status' => 'publish', 'post_title' => $d[0] ), true );
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			update_post_meta( $id, '_hh_doc_project', $p->ID );
			update_post_meta( $id, '_hh_doc_group', $d[2] );
			update_post_meta( $id, '_hh_doc_link', $d[1] );
		}
	}
	update_option( 'hh_capsq_1226', 1, false );
}
add_action( 'init', 'hh_capsq_1226_apply', 120 );
