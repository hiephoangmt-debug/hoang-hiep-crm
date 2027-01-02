<?php
/**
 * Nhà ở xã hội An Trung 2 – kế hoạch tiếp nhận kỹ thuật và bàn giao khối A, B (anh Hiệp yêu cầu 02/01/2027).
 * Nguồn: TTXVN/VietnamPlus 30/12/2026 (lễ tiếp nhận kỹ thuật của Liên danh DMC-579).
 * Chỉ ghi mốc thời gian có trong nguồn; không thêm giá, diện tích.
 */

defined( 'ABSPATH' ) || exit;

function hh_an_trung_2_ban_giao_meta() {
	return array(
		'hh_p_handover'         => 'Khối A, B: tiếp nhận kỹ thuật 3 đợt từ 5 – 24/1/2027; dự kiến bàn giao chính thức cuối tháng 1/2027, trước Tết Đinh Mùi (sau khi có văn bản chấp thuận kết quả nghiệm thu).',
		'hh_p_highlights'       => "Gần trung tâm, phía Đông sông Hàn\n633 căn khối A, B dự kiến bàn giao cuối 1/2027\nKhối C đã sử dụng từ 2019",
		'hh_p_progress'         => "30/12/2026 | Chủ đầu tư tổ chức lễ tiếp nhận kỹ thuật, công bố kế hoạch bàn giao 633 căn khối A, B; tiếp nhận kỹ thuật 3 đợt từ 5 – 24/1/2027, bàn giao chính thức dự kiến cuối tháng 1/2027\n10/2026 | Khối C bàn giao từ 2019; khối A, B (633 căn) được Sở Xây dựng xác nhận đủ điều kiện bán 3/2025",
		'rank_math_title'       => 'Nhà ở xã hội An Trung 2: bàn giao 633 căn cuối 1/2027',
		'rank_math_description' => 'Nhà ở xã hội An Trung 2, An Hải (Sơn Trà), Đà Nẵng: 633 căn khối A, B tiếp nhận kỹ thuật 5 – 24/1/2027, dự kiến bàn giao trước Tết. Xem lịch từng bước.',
	);
}

function hh_an_trung_2_ban_giao_content( $old ) {
	$a = '<h2>Pháp lý &amp; tiến độ</h2>';
	$i = strpos( $old, $a );
	$j = false === $i ? false : strpos( $old, '</ul>', $i );
	if ( false === $j ) {
		return $old;
	}
	$new = '<h2>Lịch bàn giao khối A, B (cập nhật 02/01/2027)</h2>'
		. '<p>Ngày 30/12/2026, Liên danh DMC-579 tổ chức lễ tiếp nhận kỹ thuật và công bố kế hoạch bàn giao căn hộ khối A và B của <strong>nhà ở xã hội An Trung 2</strong> cho 633 khách hàng.</p>'
		. '<ul>'
		. '<li><strong>Tiếp nhận kỹ thuật:</strong> chia 3 đợt, từ ngày 5 đến 24/1/2027. Khách hàng kiểm tra hiện trạng, diện tích, chất lượng hoàn thiện và danh mục vật liệu theo hợp đồng mua bán; ghi nhận nội dung cần sửa chữa; khảo sát, đo đạc để chuẩn bị nội thất.</li>'
		. '<li><strong>Bàn giao chính thức:</strong> dự kiến cuối tháng 1/2027, trước Tết Nguyên đán Đinh Mùi – sau khi chủ đầu tư hoàn thành nghiệm thu, có văn bản chấp thuận kết quả nghiệm thu của cơ quan nhà nước và đủ điều kiện đưa công trình vào sử dụng.</li>'
		. '</ul>'
		. '<p><strong>Nhận định của Hoàng Hiệp:</strong> khách đã ký hợp đồng nên đi đủ buổi tiếp nhận kỹ thuật, chụp ảnh và ghi rõ từng lỗi vào biên bản để chủ đầu tư sửa trước ngày nhận nhà. Căn nhà ở xã hội vẫn bị hạn chế chuyển nhượng 5 năm theo quy định.</p>'
		. substr( $old, $i, $j - $i )
		. '<li>30/12/2026: công bố kế hoạch bàn giao 633 căn khối A, B (TTXVN/VietnamPlus).</li>'
		. substr( $old, $j );
	$new = str_replace(
		'Hồ sơ chỉ nộp theo thông báo chính thức của Sở Xây dựng và chủ đầu tư.</p>',
		'Hồ sơ chỉ nộp theo thông báo chính thức của Sở Xây dựng và chủ đầu tư.</p><p>Xem thêm: <a href="/nha-o-xa-hoi-sun-home-son-tra-104-can/">nhà ở xã hội Sun Home Sơn Trà 104 căn</a>, <a href="/khoi-cong-8-du-an-nha-o-xa-hoi-da-nang-2026/">8 dự án nhà ở xã hội Đà Nẵng khởi công 2026</a> và <a href="/khu-vuc/son-tra/">bất động sản Sơn Trà</a>. Liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo) để được tư vấn.</p>',
		$new
	);
	return $new;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'nha-o-xa-hoi-an-trung-2' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			foreach ( hh_an_trung_2_ban_giao_meta() as $k => $v ) {
				$projects[ $i ]['meta'][ $k ] = $v;
			}
			$projects[ $i ]['excerpt'] = 'Nhà ở xã hội 957 căn tại phường An Hải (Sơn Trà): 633 căn khối A, B tiếp nhận kỹ thuật 5 – 24/1/2027, dự kiến bàn giao cuối tháng 1/2027.';
			$projects[ $i ]['sources'] = array_merge( (array) ( $p['sources'] ?? array() ), array( 'https://www.vietnamplus.vn/da-nang-se-ban-giao-hon-630-can-ho-nha-o-xa-hoi-truoc-tet-nguyen-dan-post1157502.vnp' ) );
			$old = (string) ( $p['content'] ?? '' );
			$new = hh_an_trung_2_ban_giao_content( $old );
			if ( $new !== $old ) {
				$projects[ $i ]['content']     = $new;
				$projects[ $i ]['fix_content'] = array_merge( (array) ( $p['fix_content'] ?? array() ), array( $old ) );
			}
		}
		return $projects;
	},
	99
);

function hh_an_trung_2_ban_giao_apply() {
	if ( 1 <= (int) get_option( 'hh_an_trung_2_ban_giao' ) ) {
		return;
	}
	$p = get_page_by_path( 'nha-o-xa-hoi-an-trung-2', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	foreach ( hh_an_trung_2_ban_giao_meta() as $k => $v ) {
		update_post_meta( $p->ID, $k, $v );
	}
	$new = hh_an_trung_2_ban_giao_content( (string) $p->post_content );
	$upd = array( 'ID' => $p->ID, 'post_excerpt' => 'Nhà ở xã hội 957 căn tại phường An Hải (Sơn Trà): 633 căn khối A, B tiếp nhận kỹ thuật 5 – 24/1/2027, dự kiến bàn giao cuối tháng 1/2027.' );
	if ( $new !== $p->post_content && false === strpos( (string) $p->post_content, 'Lịch bàn giao khối A, B' ) ) {
		$upd['post_content'] = $new;
	}
	wp_update_post( wp_slash( $upd ) );
	update_option( 'hh_an_trung_2_ban_giao', 1, false );
	if ( function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $p->ID ), 'lịch bàn giao An Trung 2' );
	}
}
add_action( 'init', 'hh_an_trung_2_ban_giao_apply', 120 );
