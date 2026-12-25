<?php
/**
 * Danang Landmark Tower – bảng giá đợt 4 (15/12/2026) và mặt bằng tầng điển hình 6 – 29 anh Hiệp gửi 18/12/2026 ("lên dự án này").
 * Chỉ lấy giá "chỉ từ", khoảng giá/m², diện tích theo loại căn. Không đăng bảng hàng, mã căn, số căn còn trống, ảnh bảng hàng.
 * Giá trong bảng chưa gồm VAT và 2% kinh phí bảo trì.
 */

defined( 'ABSPATH' ) || exit;

function hh_landmark_gia_1812_meta() {
	return array(
		'hh_p_price_from'   => 6170,
		'hh_p_price_m2'     => 'Khoảng 100 – 168 triệu/m² (bảng giá đợt 4 ngày 15/12/2026, chưa gồm VAT và 2% kinh phí bảo trì; tùy tầng, tòa và hướng view)',
		'hh_p_unit_area'    => 'Căn điển hình khoảng 55,85 – 68,7 m²; căn lớn tầng 10, 16 khoảng 129,68 – 248 m²; penthouse 145,72 – 167,40 m²; duplex 217 – 390,47 m²',
		'hh_p_unit_types'   => "Căn 2PN loại A, B (view sông Hàn, núi, cầu Rồng) | Khoảng 61,34 – 64,47 m² | 2 | Chỉ từ khoảng 6,17 tỷ\nCăn 2PN loại C, D, E | Khoảng 55,85 – 56,65 m² | 2 | Chỉ từ khoảng 7,2 tỷ\nCăn 2PN loại F, G, H | Khoảng 64,36 – 68,7 m² | 2 | Chỉ từ khoảng 8,53 tỷ\nCăn diện tích lớn tầng 10, 16 tòa Dragon | Khoảng 129,68 – 248 m² | – | Liên hệ\nPenthouse V, PE tầng 31 Phoenix | 145,72 – 167,40 m² | 2 – 3 | Liên hệ\nDuplex 01, 02, 03 tầng 38 – 39 Dragon | 217 – 390,47 m² | 2 – 3 | Liên hệ",
		'hh_p_design_desc'  => 'Mặt bằng tầng điển hình 6 – 29 (trừ tầng 10, 14, 16, 20): mỗi tòa 8 căn/tầng, loại A – H. Tòa Phoenix: A 64,47 m², B 61,73 m², C 56,11 m², D 56,65 m², E 55,87 m², F 64,55 m², G 68,5 m², H 67,5 m². Tòa Dragon: A 64,47 m², B 61,34 m², C 56,04 m², D 56,56 m², E 55,85 m², F 64,36 m², G 68,7 m², H 67,43 m². Hướng nhìn sông Hàn – đường Bạch Đằng, công viên APEC – cầu Rồng, cầu Trần Thị Lý và núi. Tầng 14 và 20 là tầng lánh nạn – đài quan sát; tầng 10 và 16 tòa Dragon có căn diện tích lớn 129,68 – 248 m². Penthouse tầng 31 tòa Phoenix (V 167,40 m², PE 145,72 m²) và 3 duplex tầng 38 – 39 tòa Dragon (217 – 390,47 m² thông thủy theo catalogue chủ đầu tư).',
		'hh_p_amenities_in' => "Hồ bơi và hồ bơi trẻ em giữa hai tòa tháp\nPhòng gym (khoảng 123,5 m²), xông hơi sauna\nPhòng tập golf\nPhòng sinh hoạt cộng đồng\nNhà trẻ, sân chơi trẻ em\nTrung tâm thương mại, shophouse khối đế\nSky bar & lounge, nhà hàng, đài ngắm cảnh\nBãi đỗ xe 2 tầng hầm",
		// 25/12/2026: diện tích penthouse, duplex theo catalogue bản vẽ kỹ thuật chủ đầu tư (anh Hiệp duyệt).
		'hh_p_penthouse_desc' => '2 căn penthouse trên tầng 31 tòa Phoenix: căn V 167,40 m² (3 phòng ngủ) và căn PE 145,72 m² (2 phòng ngủ), tầm nhìn sông Hàn và công viên APEC; giá bán liên hệ.',
		'hh_p_duplex_desc'    => 'Tầng 38 – 39 tòa Dragon có 3 căn duplex thông tầng (Duplex 01, 02, 03), thông thủy 217 – 390,47 m², 2 – 3 phòng ngủ – nhóm căn lớn nhất dự án; giá bán liên hệ.',
		'hh_p_duplex_table'   => 'Duplex tầng 38 – 39 tòa Dragon | Khoảng 217 – 390,47 m² | 2 – 3 | Liên hệ',
		'hh_p_offer_note'   => 'Giá theo bảng giá đợt 4 ngày 15/12/2026, chưa gồm VAT và 2% kinh phí bảo trì – giá đúng căn và căn còn trống liên hệ Hoàng Hiệp.',
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'danang-landmark' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			foreach ( hh_landmark_gia_1812_meta() as $k => $v ) {
				$projects[ $i ]['meta'][ $k ] = $v;
			}
			$old = (string) ( $p['content'] ?? '' );
			$new = str_replace(
				'<li>Căn hộ 2 phòng ngủ từ khoảng 56 m², căn 61 – 68 m² được chào bán khoảng 5,95 – 6,7 tỷ (tham khảo).</li>',
				'<li>Căn hộ 2 phòng ngủ khoảng 55,85 – 68,7 m², giá chỉ từ khoảng 6,17 tỷ theo bảng giá đợt 4 ngày 15/12/2026 (chưa gồm VAT và 2% kinh phí bảo trì).</li>',
				$old
			);
			if ( $new !== $old ) {
				$projects[ $i ]['content']     = $new;
				$projects[ $i ]['fix_content'] = array_merge( (array) ( $p['fix_content'] ?? array() ), array( $old ) );
			}
		}
		return $projects;
	},
	99
);

function hh_landmark_gia_1812_apply() {
	if ( 2 <= (int) get_option( 'hh_landmark_gia_1812' ) ) { // 2: cập nhật diện tích penthouse, duplex 25/12/2026.
		return;
	}
	$p = get_page_by_path( 'danang-landmark', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	foreach ( hh_landmark_gia_1812_meta() as $k => $v ) {
		update_post_meta( $p->ID, $k, $v );
	}
	update_option( 'hh_landmark_gia_1812', 2, false );
	if ( function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $p->ID ), 'giá Danang Landmark 15/12/2026' );
	}
}
add_action( 'init', 'hh_landmark_gia_1812_apply', 120 );
