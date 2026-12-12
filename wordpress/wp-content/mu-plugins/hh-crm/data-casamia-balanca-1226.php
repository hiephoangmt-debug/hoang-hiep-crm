<?php
/**
 * Casamia Balanca – thống nhất thông số theo chủ đầu tư (anh Hiệp chuyển feedback 12/12/2026):
 * 8 ha cây xanh – mặt nước, 3,6 ha rừng dừa nước tự nhiên được bảo tồn, rừng dừa Bảy Mẫu liền kề,
 * vị trí trên hành lang du lịch ven biển Đà Nẵng – Hội An – Tam Thanh, sân bay Đà Nẵng / Chu Lai,
 * phía Đông Nam là vịnh Cửa Đại – sông Cổ Cò; tiện ích Clubhouse, pickleball.
 * Bản nhập dữ liệu chỉ điền ô trống, nên cập nhật một lần các ô đang có trên web.
 */

defined( 'ABSPATH' ) || exit;

function hh_casamia_balanca_1226_meta() {
	return array(
		'hh_p_highlights'   => "Khu đô thị sinh thái 31,1 ha tại Cẩm Thanh, Hội An – bên sông Cổ Cò, phía Đông Nam là vịnh Cửa Đại\n8 ha cây xanh – mặt nước, trong đó 3,6 ha rừng dừa nước tự nhiên được giữ nguyên, bảo tồn trong quy hoạch\nLiền kề rừng dừa Bảy Mẫu (gần 100 ha) – vùng đệm Khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An\nCẩm Thanh: làng du lịch duy nhất của Việt Nam trong Top 50 làng đẹp nhất thế giới 2025 (Forbes, hạng 20)\n5 công viên chủ đề: Wellness, Sport Park, Grand Central Park, Floral Park, Nipa Park\nClubhouse (fitness & pool), sân pickleball, bể bơi tiêu chuẩn Olympic, hồ vô cực\nKhách sạn 5*, sky bar, trung tâm hội nghị, bể bơi vô cực ven sông\nBiệt thự ven kênh có hồ bơi riêng, bến thuyền trước nhà\nTrục ven biển Võ Chí Công – hướng sân bay Đà Nẵng và sân bay Chu Lai\nĐã cấp sổ hồng (giấy chứng nhận) cho các lô đất ở – tháng 8/2026",
		'hh_p_amenities_in' => "Clubhouse: fitness & pool cho cư dân\nCông viên Wellness: vườn yoga, đường dạo sinh thái\nSport Park: sân bóng rổ, hệ thống sân Pickleball\nGrand Central Park: quảng trường, hồ vô cực, trạm đọc, co-working space, coffee & bistro, gym & fitness, zone game\nBể bơi tiêu chuẩn Olympic, khu vui chơi trẻ em, khu gym ngoài trời\nFloral Park: công viên hoa giấy\nNipa Park: đường dạo rừng dừa nước, cầu cảng, lầu vọng cảnh, tiểu cảnh check-in\n3,6 ha rừng dừa nước tự nhiên được bảo tồn\nCổng chào hoa giấy\nTrung tâm thương mại\nTrường mầm non quốc tế\nBungalow ven sông\nBể bơi vô cực\nKhách sạn 5*\nSky bar\nTrung tâm hội nghị\nBến du thuyền",
		'hh_p_connections'  => "Rừng dừa Bảy Mẫu | Liền kề dự án – gần 100 ha, vùng đệm Khu dự trữ sinh quyển Cù Lao Chàm – Hội An\nSông Cổ Cò – vịnh Cửa Đại | Phía Đông Nam dự án: bến thuyền, cầu cảng, ra biển Cửa Đại, An Bàng\nPhố cổ Hội An | Di sản văn hóa thế giới UNESCO\nĐường ven biển Võ Chí Công | Trục chính nối Đà Nẵng – Hội An – Tam Kỳ – Chu Lai\nSân bay quốc tế Đà Nẵng | Theo trục ven biển Võ Chí Công – Trường Sa về phía Bắc\nSân bay Chu Lai | Theo trục Võ Chí Công về phía Nam\nHành lang du lịch ven biển | Đà Nẵng – Hội An – Hoiana (Duy Xuyên) – Vinpearl Nam Hội An (Thăng Bình) – biển Tam Thanh (Tam Kỳ)\nCổng chào hoa giấy | Lối vào chính từ đường Võ Chí Công",
	);
}

function hh_casamia_balanca_1226_content( $html ) {
	if ( false !== strpos( $html, '3,6 ha rừng dừa' ) ) {
		return $html;
	}
	$add = <<<'HTML'

<h2>8 ha cây xanh – mặt nước, 3,6 ha rừng dừa được bảo tồn</h2>
<p>Theo thông số chủ đầu tư, Casamia Balanca dành <strong>8 ha cho cây xanh – mặt nước</strong>, trong đó có <strong>3,6 ha rừng dừa nước tự nhiên</strong> được giữ nguyên trong quy hoạch. Dự án nằm liền kề rừng dừa Bảy Mẫu (gần 100 ha) – vùng đệm Khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An – tại Cẩm Thanh, ngôi làng duy nhất của Việt Nam lọt Top 50 làng đẹp nhất thế giới 2025 do Forbes bình chọn (hạng 20).</p>

<h2>Vị trí trên hành lang du lịch ven biển</h2>
<ul>
<li><strong>Phía Đông Nam:</strong> vịnh Cửa Đại và sông Cổ Cò – bến thuyền, cầu cảng, ra biển Cửa Đại, An Bàng.</li>
<li><strong>Phía Bắc:</strong> theo trục ven biển Võ Chí Công – Trường Sa về trung tâm Đà Nẵng và sân bay quốc tế Đà Nẵng.</li>
<li><strong>Phía Nam:</strong> nối Hoiana (Duy Xuyên), Vinpearl Nam Hội An (Thăng Bình), biển Tam Thanh (Tam Kỳ) và sân bay Chu Lai.</li>
</ul>
HTML;
	$mark = '<h2>Nhận định của Hoàng Hiệp</h2>';
	if ( false !== strpos( $html, $mark ) ) {
		return str_replace( $mark, ltrim( $add ) . "\n\n" . $mark, $html );
	}
	return $html . $add;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'casamia-balanca-hoi-an' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$projects[ $i ]['meta'] = array_merge( (array) ( $p['meta'] ?? array() ), hh_casamia_balanca_1226_meta() );
			if ( isset( $p['content'] ) ) {
				$projects[ $i ]['content'] = hh_casamia_balanca_1226_content( (string) $p['content'] );
			}
		}
		return $projects;
	},
	61
);

function hh_casamia_balanca_1226_apply() {
	if ( get_option( 'hh_casamia_balanca_1226' ) ) {
		return;
	}
	$p = get_page_by_path( 'casamia-balanca-hoi-an', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	foreach ( hh_casamia_balanca_1226_meta() as $k => $v ) {
		update_post_meta( $p->ID, $k, $v );
	}
	$new = hh_casamia_balanca_1226_content( (string) $p->post_content );
	if ( $new !== $p->post_content && '' !== trim( (string) $p->post_content ) ) {
		wp_update_post(
			array(
				'ID'           => $p->ID,
				'post_content' => $new,
			)
		);
	}
	update_option( 'hh_casamia_balanca_1226', 1, false );
	do_action( 'litespeed_purge_all' );
}
add_action( 'init', 'hh_casamia_balanca_1226_apply', 99 );
