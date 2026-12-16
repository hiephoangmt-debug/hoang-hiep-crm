<?php
/**
 * NHÁP (chưa nạp vào plugin – chờ anh Hiệp trả lời "đăng"): cập nhật trang Times Square Đà Nẵng
 * theo tài liệu chủ đầu tư anh Hiệp gửi 16/12/2026.
 * Nguồn số liệu (chỉ trích yếu, không công bố bản scan):
 * - CV 5552/SXD-QLN ngày 10/4/2026 của Sở Xây dựng Đà Nẵng: Tháp CT3 & CT7, đất 4.107 m²; CT3 24 tầng nổi,
 *   CT7 31 tầng nổi, 2 hầm; 575 căn hộ (tổng sàn căn hộ 32.208,51 m²); 569 căn đủ điều kiện bán (31.312,12 m²);
 *   bảo lãnh SHB; GPXD 1563/GPXD ngày 12/7/2017 (điều chỉnh 19/3/2024).
 * - Thông báo kết quả kiểm tra công tác nghiệm thu hoàn thành của Cục Giám định nhà nước về chất lượng công trình
 *   xây dựng – Bộ Xây dựng (2026): công trình cấp I; diện tích xây dựng ~2.203 m²; tổng sàn ~54.117 m²;
 *   CT3 cao 95 m, CT7 cao 118 m; 575 căn; biên bản kiểm tra ngày 21/4/2026.
 * - GPXD 07/GPXD ngày 20/3/2024 (nhà để xe CT6): 10.748 m² sàn, 2 hầm + 7 tầng nổi + lửng + tum, 348 chỗ ô tô cơ khí.
 * - Q&A chủ đầu tư (3/11/2025): đơn vị phát triển FUTA Land; thiết kế Humphrey & Partners, SWA, DWP, ONG&ONG;
 *   cảnh quan Belt Collins; kết cấu ACONS; giám sát APAVE; quản lý CBRE; phí quản lý dự kiến 25.000 – 30.000 đ/m²;
 *   CT7 295 căn (Studio 195, 1PN 50, 2PN 47, 3PN 2); 5 thang máy Mitsubishi; tiện ích; 15 shophouse 2.118 m².
 * - QĐ 944/QĐ-UBND ngày 09/5/2023: chuyển mục đích 1.716 m² đất TMDV (lô CT3, CT7) sang đất ở đô thị,
 *   thời hạn sử dụng đất đến 30/3/2056  → CHƯA ghi lên trang, chờ anh Hiệp xác nhận cách ghi thời hạn sở hữu.
 * - Tuổi Trẻ 14/5/2026: FUTA Residence hoàn tất nghiệm thu, bàn giao căn hộ.
 * Ảnh: phối cảnh, sảnh, gym của chủ đầu tư (ghi "phối cảnh / ảnh chủ đầu tư"); mặt bằng tầng CT7 đã xoá mã căn và logo.
 */

defined( 'ABSPATH' ) || exit;

function hh_ts_1226_meta() {
	return array(
		'hh_p_status'        => 'dang-ban-giao',
		'hh_p_developer'     => 'Công ty CP Kim Long Nam (chủ đầu tư) – phát triển: FUTA Land (Tập đoàn Phương Trang)',
		'hh_p_type'          => 'Căn hộ chung cư (Studio, 1PN, 2PN, 3PN), shophouse khối đế',
		'hh_p_scale'         => 'Tổ hợp Đà Nẵng Times Square 21.538 m²; Tháp CT3 & CT7 (FUTA Residence) trên khu đất 4.107 m²',
		'hh_p_blocks'        => 'Tháp CT3 (Tower A) và CT7 (Tower B) – đã nghiệm thu; nhà để xe cao tầng CT6',
		'hh_p_floors'        => 'CT3: 24 tầng nổi (cao 95 m) · CT7: 31 tầng nổi (cao 118 m) · chung 2 tầng hầm',
		'hh_p_units'         => '575 căn hộ (569 căn đủ điều kiện bán theo Sở Xây dựng 10/4/2026) và 15 shophouse khối đế',
		'hh_p_unit_area'     => 'Thông thủy: Studio ~45 m² · 1PN ~46 – 47 m² · 2PN ~85 m² · 3PN 202,01 m²',
		'hh_p_unit_types'    => "Studio | 45,1 – 45,5 m² thông thủy (CT7: 195 căn) | 0 | Liên hệ\n1PN | 46,4 – 46,9 m² thông thủy (CT7: 50 căn) | 1 | Liên hệ\n2PN | 84,6 – 84,9 m² thông thủy (CT7: 47 căn) | 2 | Liên hệ\n3PN | 202,01 m² thông thủy (CT7: 2 căn tầng 30) | 3 | Liên hệ",
		'hh_p_density'       => 'Khối đế 53,6% · khối tháp 48,6%; cây xanh cảnh quan CT3 & CT7 khoảng 1.244 m²',
		'hh_p_designer'      => 'Kiến trúc, nội thất: Humphrey & Partners, SWA, DWP, ONG&ONG; cảnh quan: Belt Collins; kết cấu: ACONS; giám sát: APAVE',
		'hh_p_manager'       => 'CBRE – phí quản lý dự kiến 25.000 – 30.000 đ/m²/tháng (theo chủ đầu tư)',
		'hh_p_legal'         => "Quyết định chủ trương đầu tư 2939/QĐ-UBND ngày 12/7/2018 (điều chỉnh 2021, 2022, 12/2025)\nGiấy phép xây dựng 1563/GPXD ngày 12/7/2017 (điều chỉnh 19/3/2024)\nSở Xây dựng xác nhận 569 căn hộ đủ điều kiện bán (Công văn 5552/SXD-QLN, 10/4/2026), bảo lãnh ngân hàng SHB\nCục Giám định chất lượng công trình – Bộ Xây dựng kiểm tra nghiệm thu hoàn thành Tháp CT3 & CT7 (biên bản 21/4/2026)",
		'hh_p_handover'      => 'Đã nghiệm thu hoàn thành (4/2026), đang bàn giao căn hộ từ tháng 5/2026',
		'hh_p_handover_std'  => 'Bàn giao hoàn thiện cơ bản, nội thất liền tường; trần phòng khách, phòng ngủ 2,7 m; cửa chính gỗ lõi chống cháy (khoảng 60 phút), khóa từ; cửa kính hộp Low-E dày 26 mm khung nhôm sơn tĩnh điện; điều hòa trung tâm VRF Mitsubishi Electric (CT7); nước nóng cho phòng tắm và bếp; đồng hồ điện, nước riêng từng căn; internet, truyền hình cáp',
		'hh_p_highlights'    => "Mặt tiền đường Võ Nguyên Giáp, trực diện công viên Biển Đông và biển Mỹ Khê; khu đất 4 mặt tiền (Võ Nguyên Giáp, Phạm Văn Đồng, Dương Đình Nghệ, Hồ Nghinh)\nĐã nghiệm thu hoàn thành, đang bàn giao – nhận nhà khai thác ngay\n575 căn hộ CT3 & CT7, phần lớn Studio – 1PN phù hợp cho thuê\nQuản lý vận hành CBRE; máy phát điện dự phòng 100% công suất\nNhà để xe cao tầng CT6: 348 chỗ ô tô cơ khí, cất nóc 16/12/2026",
		'hh_p_amenities_in'  => "Hồ bơi ngoài trời (khu người lớn sâu 1,4 m, khu trẻ em sâu 0,8 m)\nNhà hàng hướng biển, quầy bar, café bể bơi\nPhòng gym\nSpa, chăm sóc sức khỏe\nKhu vui chơi trẻ em, nhà trẻ\nKhu BBQ ngoài trời\nPhòng sinh hoạt cộng đồng\n15 shophouse khối đế (tổng 2.118 m²)\nĐỗ xe tầng hầm + nhà để xe cao tầng CT6 (348 chỗ ô tô, 2.827 m² đỗ xe máy, xe đạp)\nCamera an ninh 24/24, kiểm soát ra vào hầm và thang máy",
		'hh_p_location_desc' => 'Times Square Đà Nẵng (FUTA Residence) nằm mặt tiền đường Võ Nguyên Giáp, phường An Hải (Phước Mỹ cũ), trực diện công viên Biển Đông và bãi biển Mỹ Khê. Khu đất có 4 mặt tiền Võ Nguyên Giáp, Phạm Văn Đồng, Dương Đình Nghệ và Hồ Nghinh; mặt chính hướng Đông ra biển.',
		'hh_p_connections'   => "2 km | Trung tâm hành chính thành phố\n4 km | TTTM Lotte\n6,5 km | Sân bay quốc tế Đà Nẵng\n7 km | Chùa Linh Ứng Sơn Trà\n8,2 km | Ngũ Hành Sơn\n25,7 km | Hội An\n39,5 km | Bà Nà Hills",
		'hh_p_progress'      => "12/7/2018 | Quyết định chủ trương đầu tư 2939/QĐ-UBND\n20/3/2024 | Cấp phép xây dựng nhà để xe cao tầng CT6\n10/4/2026 | Sở Xây dựng xác nhận 569 căn hộ CT3 & CT7 đủ điều kiện bán\n21/4/2026 | Bộ Xây dựng kiểm tra nghiệm thu hoàn thành Tháp CT3 & CT7\n5/2026 | Bàn giao căn hộ FUTA Residence\n16/12/2026 | Cất nóc nhà để xe cao tầng CT6",
		'hh_p_faq'           => "Chủ đầu tư Times Square Đà Nẵng là ai? | Công ty CP Kim Long Nam; đơn vị phát triển là FUTA Land (Tập đoàn Phương Trang).\nTimes Square Đà Nẵng có bao nhiêu căn hộ? | Tháp CT3 & CT7 có 575 căn hộ, trong đó 569 căn được Sở Xây dựng xác nhận đủ điều kiện bán (10/4/2026).\nDự án đã bàn giao chưa? | Tháp CT3 & CT7 đã được Bộ Xây dựng kiểm tra nghiệm thu hoàn thành (4/2026) và bàn giao căn hộ từ tháng 5/2026.\nCăn hộ có những loại nào? | Studio (~45 m² thông thủy), 1PN (~46 – 47 m²), 2PN (~85 m²) và 3PN 202,01 m² ở tầng 30 tòa CT7.\nMỗi căn được đăng ký bao nhiêu chỗ đỗ xe? | Theo chủ đầu tư, mỗi căn đăng ký 1 chỗ ô tô và 2 chỗ xe máy; ô tô bố trí ở hầm B2 và nhà để xe cao tầng CT6.\nPhí quản lý bao nhiêu? | Dự kiến 25.000 – 30.000 đ/m²/tháng, đơn vị quản lý CBRE (theo chủ đầu tư).\nTiện ích nội khu có thu phí không? | Theo chủ đầu tư, cư dân và khách sử dụng tiện ích nội khu không mất phí.",
	);
}

function hh_ts_1226_lines() {
	$f = static fn( $n, $alt, $cat = 'thư viện' ) => "plugin:img/times-square/times-square-$n.jpg | $alt | $cat";
	return array(
		$f( 'phoi-canh-hoang-hon-bien-my-khe', 'Phối cảnh Times Square Đà Nẵng lúc hoàng hôn bên biển Mỹ Khê (chủ đầu tư)', 'tổng thể' ),
		$f( 'phoi-canh-dem-tren-cao', 'Phối cảnh Tháp CT3 & CT7 Times Square Đà Nẵng về đêm nhìn từ trên cao (chủ đầu tư)' ),
		$f( 'phoi-canh-mat-tien-khoi-de', 'Phối cảnh mặt tiền khối đế và shophouse Times Square Đà Nẵng (chủ đầu tư)' ),
		$f( 'phoi-canh-ho-boi-khoi-de', 'Phối cảnh hồ bơi trên khối đế Times Square Đà Nẵng (chủ đầu tư)' ),
		$f( 'sanh-don-cu-dan', 'Sảnh đón cư dân FUTA Residence – Times Square Đà Nẵng (ảnh chủ đầu tư)', 'tiện ích' ),
		$f( 'sanh-le-tan', 'Sảnh lễ tân FUTA Residence – Times Square Đà Nẵng (ảnh chủ đầu tư)', 'tiện ích' ),
		$f( 'phong-gym', 'Phòng gym FUTA Residence – Times Square Đà Nẵng (ảnh chủ đầu tư)', 'tiện ích' ),
		$f( 'mat-bang-tang-ct7', 'Mặt bằng tầng điển hình tháp CT7 Times Square Đà Nẵng: Studio, 1PN, 2PN', 'mặt bằng' ),
		$f( 'san-mai-nha-do-xe-cau-thap-12-2026', 'Nhà để xe cao tầng CT6 Times Square Đà Nẵng ngày cất nóc 16/12/2026 (ảnh thực tế)', 'tiến độ' ),
	);
}

function hh_ts_1226_merge_links( $cur ) {
	$add = array_filter( hh_ts_1226_lines(), static fn( $l ) => false === strpos( (string) $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'times-square-da-nang' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$projects[ $i ]['excerpt'] = 'Times Square Đà Nẵng (FUTA Residence): tháp CT3 & CT7 mặt tiền Võ Nguyên Giáp, trực diện biển Mỹ Khê, 575 căn hộ đã nghiệm thu, bàn giao từ 5/2026.';
			$projects[ $i ]['meta']    = array_merge( (array) ( $p['meta'] ?? array() ), hh_ts_1226_meta() );
			$projects[ $i ]['meta']['hh_p_image_links'] = hh_ts_1226_merge_links( (string) ( $p['meta']['hh_p_image_links'] ?? '' ) );
			unset( $projects[ $i ]['meta']['hh_p_resale_price'], $projects[ $i ]['meta']['hh_p_rent_price'], $projects[ $i ]['meta']['hh_p_resale_note'] ); // Anh Hiệp 16/12: bỏ giá từ tin rao.
			$projects[ $i ]['sources'] = array( 'https://tuoitre.vn/futa-residence-hoan-tat-nghiem-thu-chinh-thuc-ban-giao-can-ho-tai-tam-diem-bien-da-nang-20260514132041285.htm', 'https://tapchicongthuong.vn/futa-residence-hoan-tat-nghiem-thu-cong-trinh--gia-tang-nguon-cung-luu-tru-cao-cap-tai-da-nang-517448.htm' ); // Gỡ nguồn trang môi giới khác.
		}
		return $projects;
	},
	99
);

function hh_ts_1226_apply() {
	if ( get_option( 'hh_ts_1226a' ) ) {
		return;
	}
	$p = get_page_by_path( 'times-square-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	foreach ( hh_ts_1226_meta() as $k => $v ) {
		update_post_meta( $p->ID, $k, $v );
	}
	foreach ( array( 'hh_p_resale_price', 'hh_p_rent_price', 'hh_p_resale_note' ) as $k ) {
		delete_post_meta( $p->ID, $k );
	}
	update_post_meta( $p->ID, 'hh_p_sources', implode( "\n", array( 'https://tuoitre.vn/futa-residence-hoan-tat-nghiem-thu-chinh-thuc-ban-giao-can-ho-tai-tam-diem-bien-da-nang-20260514132041285.htm', 'https://tapchicongthuong.vn/futa-residence-hoan-tat-nghiem-thu-cong-trinh--gia-tang-nguon-cung-luu-tru-cao-cap-tai-da-nang-517448.htm' ) ) );
	$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$new   = hh_ts_1226_merge_links( $links );
	if ( $new !== $links ) {
		update_post_meta( $p->ID, 'hh_p_image_links', $new );
		if ( function_exists( 'hh_img_links_queue' ) ) {
			hh_img_links_queue( $p->ID );
		}
	}
	wp_update_post( array( 'ID' => $p->ID, 'post_excerpt' => 'Times Square Đà Nẵng (FUTA Residence): tháp CT3 & CT7 mặt tiền Võ Nguyên Giáp, trực diện biển Mỹ Khê, 575 căn hộ đã nghiệm thu, bàn giao từ 5/2026.' ) );
	update_option( 'hh_ts_1226a', 1, false );
	if ( function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $p->ID ), 'cập nhật Times Square 12/2026' );
	}
}
add_action( 'init', 'hh_ts_1226_apply', 99 );
