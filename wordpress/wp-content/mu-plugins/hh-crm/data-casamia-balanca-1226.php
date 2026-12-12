<?php
/**
 * Casamia Balanca – số liệu chuẩn theo văn bản (anh Hiệp 12/12/2026: "lấy số liệu chuẩn theo văn bản"):
 * - Quyết định 553/QĐ-UBND ngày 04/3/2019 của UBND tỉnh Quảng Nam (điều chỉnh cục bộ QH chi tiết 1/500 KĐT Cồn Tiến):
 *   tổng 311.073,73 m²; đất ở 119.564,86 m² (38,4%, gồm 23.934,36 m² nhà ở xã hội); cây xanh 47.935,89 m² (15,4%,
 *   trong đó dừa nước 37.193,47 m² – bảo tồn toàn bộ dừa nước hiện trạng); mặt nước 42.272,33 m² (13,6%);
 *   thương mại – dịch vụ 28.009,34 m² (9,0%); nhà trẻ 3.352,55 m²; hạ tầng kỹ thuật 53.240,06 m² (17,1%).
 * - Q&A Casamia Balanca của chủ đầu tư (21/4/2026): đất cây xanh, mặt nước 90.613,8 m² (~29,1%); mật độ gộp ~23,1%;
 *   363 sản phẩm: Park Home 97, The Boutique 46, Park Villa 47, Forestside Villa 106, Waterside Villa 67;
 *   phân khu La Suna, La Palma, La Riva; 5 công viên Hill, Sport, Grand Central, Floral, Nipa; 7 sân pickleball;
 *   Clubhouse dự kiến 9/2026; hội nghị, khách sạn 5* dự kiến 2027; TTTM đang đàm phán; phí dịch vụ 10.000 đ/m² đất/tháng.
 * Thay số "8 ha / 3,6 ha" (feedback ngày 12/12) – văn bản không có hai số này.
 * Bản nhập dữ liệu chỉ điền ô trống, nên cập nhật một lần các ô đang có trên web.
 */

defined( 'ABSPATH' ) || exit;

function hh_casamia_balanca_1226_meta() {
	return array(
		'hh_p_type'         => 'Nhà liền kề (The Boutique), biệt thự song lập (Park Home, Park Villa), biệt thự song lập / đơn lập (Forestside Villa, Waterside Villa)',
		'hh_p_units'        => '363 sản phẩm thấp tầng: Park Home 97, The Boutique 46, Park Villa 47, Forestside Villa 106, Waterside Villa 67',
		'hh_p_unit_area'    => 'Đất 169 – 336 m²/căn; 2 – 3 tầng + tầng kỹ thuật',
		'hh_p_density'      => 'Mật độ xây dựng gộp khoảng 23,1% (theo chủ đầu tư)',
		'hh_p_designer'     => 'Quy hoạch: EnCity; kiến trúc & cảnh quan: KTS Võ Trọng Nghĩa; giám sát: Coninco – Thăng Long',
		'hh_p_manager'      => 'Bpmax – phí dịch vụ dự kiến 10.000 đ/m² đất/tháng',
		'hh_p_highlights'   => "Khu đô thị sinh thái 31,1 ha (311.073,73 m²) tại Cẩm Thanh, Hội An – bên sông Cổ Cò, hướng vịnh Cửa Đại\nCây xanh, mặt nước 90.613,8 m² (~29,1%) theo chủ đầu tư – khớp quy hoạch 1/500 (90.208 m²); đất dừa nước 3,72 ha, bảo tồn toàn bộ dừa nước hiện trạng\nMật độ xây dựng gộp khoảng 23,1%; nhà 2 – 3 tầng + tầng kỹ thuật\nLiền kề rừng dừa Bảy Mẫu (gần 100 ha) – vùng đệm Khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An\nCẩm Thanh: làng du lịch duy nhất của Việt Nam trong Top 50 làng đẹp nhất thế giới 2025 (Forbes, hạng 20)\n5 công viên chủ đề đã hoàn thành: Hill Park, Sport Park, Grand Central Park, Floral Park, Nipa Park\nCụm 7 sân pickleball, sân bóng rổ, trường mầm non; Clubhouse (nhà hàng, bể bơi vô cực, gym, game zone, co-working)\n363 sản phẩm: Park Home, The Boutique, Park Villa, Forestside Villa, Waterside Villa\nTrục ven biển Võ Chí Công – hướng sân bay Đà Nẵng và sân bay Chu Lai\nĐã cấp sổ hồng (giấy chứng nhận) cho các lô đất ở – tháng 8/2026",
		'hh_p_amenities_in' => "Hill Park, Sport Park, Grand Central Park, Floral Park, Nipa Park – 5 công viên chủ đề (đã hoàn thành)\nNipa Park: đường dạo rừng dừa nước, cầu cảng, lầu vọng cảnh\nĐất dừa nước 3,72 ha – bảo tồn toàn bộ dừa nước hiện trạng (quy hoạch 1/500)\nCụm 7 sân pickleball (tháng 5/2026), sân bóng rổ\nKhu vui chơi trẻ em, gym ngoài trời (đã hoàn thành)\nTrường mầm non (đã hoàn thành)\nClubhouse: nhà hàng, bể bơi vô cực, gym, game zone, co-working (chủ đầu tư dự kiến khai trương 9/2026)\nTrung tâm hội nghị, khách sạn 5* (dự kiến 2027)\nTrung tâm thương mại (chủ đầu tư đang đàm phán đối tác)\nLối vào du thuyền bằng đường thủy\nCổng chào hoa giấy",
		'hh_p_connections'  => "Rừng dừa Bảy Mẫu | Liền kề dự án – gần 100 ha, vùng đệm Khu dự trữ sinh quyển Cù Lao Chàm – Hội An\nVịnh Cửa Đại – sông Cổ Cò | Phía Đông Nam dự án: lối vào du thuyền, ra biển Cửa Đại, An Bàng\nSân bay Đà Nẵng – sân bay Chu Lai | Hai đầu trục ven biển Võ Chí Công – Trường Sa, nối Đà Nẵng – Hội An – Tam Kỳ – Chu Lai\nHành lang du lịch ven biển | Mỹ Khê – Ngũ Hành Sơn – phố cổ Hội An – Hoiana (Duy Xuyên) – Vinpearl Nam Hội An (Thăng Bình) – biển Tam Thanh (Tam Kỳ)\nPhố cổ Hội An | Di sản văn hóa thế giới UNESCO\nCổng chào hoa giấy | Lối vào chính từ đường Võ Chí Công",
		'hh_p_design_desc'  => "Tổng diện tích | 311.073,73 m² (31,1 ha) – Quyết định 553/QĐ-UBND ngày 04/3/2019\nĐất ở | 119.564,86 m² (38,4%) · gồm 23.934,36 m² đất nhà ở xã hội\nĐất cây xanh | 47.935,89 m² (15,4%) · dừa nước 37.193,47 m² · cây xanh 10.742,42 m²\nMặt nước | 42.272,33 m² (13,6%)\nThương mại – dịch vụ | 28.009,34 m² (9,0%)\nNhà trẻ | 3.352,55 m² (1,1%)\nHạ tầng kỹ thuật | 53.240,06 m² (17,1%) · bãi đỗ xe 3.119,38 m²\nMật độ xây dựng gộp | Khoảng 23,1% (theo chủ đầu tư)\nTầng cao | 2 – 3 tầng + tầng kỹ thuật; cao khoảng 10,2 – 13,5 m",
		'hh_p_zones'        => "Park Home | Song lập, 97 căn – đất 178 m², ven các công viên chủ đề | Full nội thất chỉ từ 13,86 tỷ (đã VAT) | CĐT thuê lại 50 triệu/tháng; chiết khấu 3,5 tỷ khi nhận thô\nThe Boutique | Liền kề, 46 căn – đất 169 – 178 m² | Theo bảng hàng | Liên hệ nhận bảng hàng\nPark Villa | Song lập, 47 căn – đất 208 – 218 m² | Theo bảng hàng | Liên hệ nhận bảng hàng\nForestside Villa | Song lập / đơn lập, 106 căn – đất 250 – 336 m², cạnh rừng dừa | Theo bảng hàng | CĐT thuê lại 60 triệu/tháng; chiết khấu 4 tỷ khi nhận thô\nWaterside Villa | Song lập / đơn lập, 67 căn – đất 250 – 336 m², ven kênh, sông | Theo bảng hàng | Liên hệ nhận bảng hàng",
	);
}

/** Khối nội dung số liệu theo văn bản (thay khối "8 ha" cũ nếu có). */
function hh_casamia_balanca_1226_block() {
	return <<<'HTML'
<h2>Số liệu quy hoạch 1/500: khoảng 9 ha cây xanh – mặt nước</h2>
<p>Theo bộ Q&amp;A của chủ đầu tư (4/2026), đất cây xanh, mặt nước là <strong>90.613,8 m² (~29,1%)</strong>, mật độ xây dựng gộp khoảng 23,1%. Đối chiếu Quyết định 553/QĐ-UBND ngày 04/3/2019 (điều chỉnh cục bộ quy hoạch chi tiết 1/500 Khu đô thị Cồn Tiến): dự án rộng 311.073,73 m², trong đó <strong>đất cây xanh 47.935,89 m²</strong> (15,4%) và <strong>mặt nước 42.272,33 m²</strong> (13,6%) – cộng lại khoảng <strong>9 ha, gần 29% diện tích</strong>. Riêng <strong>đất dừa nước 37.193,47 m² (khoảng 3,72 ha)</strong>, quy hoạch yêu cầu bảo tồn toàn bộ dừa nước hiện trạng.</p>
<p>Dự án nằm liền kề rừng dừa Bảy Mẫu (gần 100 ha) – vùng đệm Khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An – tại Cẩm Thanh, ngôi làng duy nhất của Việt Nam lọt Top 50 làng đẹp nhất thế giới 2025 do Forbes bình chọn (hạng 20).</p>

<h2>363 sản phẩm, 5 dòng nhà</h2>
<ul>
<li><strong>Park Home</strong> – song lập, 97 căn, đất 178 m².</li>
<li><strong>The Boutique</strong> – liền kề, 46 căn, đất 169 – 178 m².</li>
<li><strong>Park Villa</strong> – song lập, 47 căn, đất 208 – 218 m².</li>
<li><strong>Forestside Villa</strong> – song lập / đơn lập, 106 căn, đất 250 – 336 m².</li>
<li><strong>Waterside Villa</strong> – song lập / đơn lập, 67 căn, đất 250 – 336 m².</li>
</ul>

<h2>Vị trí trên hành lang du lịch ven biển</h2>
<ul>
<li><strong>Phía Đông Nam:</strong> vịnh Cửa Đại và sông Cổ Cò – lối vào du thuyền, ra biển Cửa Đại, An Bàng.</li>
<li><strong>Phía Bắc:</strong> theo trục ven biển Võ Chí Công – Trường Sa về trung tâm Đà Nẵng và sân bay quốc tế Đà Nẵng.</li>
<li><strong>Phía Nam:</strong> nối Hoiana (Duy Xuyên), Vinpearl Nam Hội An (Thăng Bình), biển Tam Thanh (Tam Kỳ) và sân bay Chu Lai.</li>
</ul>
HTML;
}

function hh_casamia_balanca_1226_content( $html ) {
	$html = str_replace(
		array(
			'Dự án gồm nhà phố vườn Park Home, biệt thự vườn Park Villa và các dãy biệt thự ven kênh có hồ bơi riêng, bến thuyền trước nhà.',
			'<li><strong>Công viên Wellness</strong> – vườn yoga, đường dạo sinh thái.</li>',
			'<li><strong>Sport Park</strong> – sân bóng rổ, hệ thống sân Pickleball.</li>',
			'<p>Cùng với đó là khách sạn 5*, sky bar, trung tâm hội nghị, bể bơi vô cực ven sông, trung tâm thương mại, trường mầm non quốc tế và khu bungalow.</p>',
		),
		array(
			'Dự án gồm 363 sản phẩm thấp tầng thuộc 5 dòng: Park Home, The Boutique, Park Villa, Forestside Villa và Waterside Villa.',
			'<li><strong>Hill Park</strong> – công viên chủ đề (đã hoàn thành).</li>',
			'<li><strong>Sport Park</strong> – sân bóng rổ, cụm 7 sân pickleball.</li>',
			'<p>Theo chủ đầu tư (4/2026): 5 công viên, sân bóng rổ, khu vui chơi, trường mầm non đã hoàn thành; Clubhouse (nhà hàng, bể bơi vô cực, gym, game zone, co-working) dự kiến khai trương 9/2026; trung tâm hội nghị và khách sạn 5* dự kiến 2027; trung tâm thương mại đang đàm phán đối tác.</p>',
		),
		$html
	);
	// Bỏ khối "8 ha" bản 2.20.463 nếu có.
	$a = strpos( $html, '<h2>8 ha cây xanh – mặt nước, 3,6 ha rừng dừa được bảo tồn</h2>' );
	if ( false !== $a ) {
		$b = strpos( $html, '</ul>', strpos( $html, '<h2>Vị trí trên hành lang du lịch ven biển</h2>', $a ) );
		if ( false !== $b ) {
			$html = substr( $html, 0, $a ) . ltrim( substr( $html, $b + 5 ) );
		}
	}
	// Bản 2.20.465: đoạn mở đầu lấy QĐ 553 làm chính – đổi sang Q&A làm chính, QĐ 553 để đối chiếu.
	$html = str_replace(
		array( '<p>Theo Quyết định 553/QĐ-UBND ngày 04/3/2019 (điều chỉnh cục bộ quy hoạch chi tiết 1/500 Khu đô thị Cồn Tiến), dự án rộng 311.073,73 m², trong đó', ' Bộ Q&amp;A của chủ đầu tư (4/2026) ghi đất cây xanh, mặt nước 90.613,8 m² (~29,1%) và mật độ xây dựng gộp khoảng 23,1%.</p>' ),
		array( '<p>Theo bộ Q&amp;A của chủ đầu tư (4/2026), đất cây xanh, mặt nước là <strong>90.613,8 m² (~29,1%)</strong>, mật độ xây dựng gộp khoảng 23,1%. Đối chiếu Quyết định 553/QĐ-UBND ngày 04/3/2019 (điều chỉnh cục bộ quy hoạch chi tiết 1/500 Khu đô thị Cồn Tiến): dự án rộng 311.073,73 m², trong đó', '</p>' ),
		$html
	);
	if ( false !== strpos( $html, '<h2>Số liệu quy hoạch 1/500' ) ) {
		return $html;
	}
	$mark = '<h2>Nhận định của Hoàng Hiệp</h2>';
	if ( false !== strpos( $html, $mark ) ) {
		return str_replace( $mark, hh_casamia_balanca_1226_block() . "\n\n" . $mark, $html );
	}
	return $html . "\n" . hh_casamia_balanca_1226_block();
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
	80 // Sau bản CSBH 09/2026 (70) để bảng phân khu không bị nối thêm dòng trùng.
);

function hh_casamia_balanca_1226_apply() {
	if ( get_option( 'hh_casamia_balanca_1226d' ) ) {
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
	update_option( 'hh_casamia_balanca_1226d', 1, false );
	do_action( 'litespeed_purge_all' );
}
add_action( 'init', 'hh_casamia_balanca_1226_apply', 99 );
