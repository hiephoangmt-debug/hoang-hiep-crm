<?php
/**
 * NHÁP – Dự án mới: FUTA Kim Phát (Khu C5B Liên Chiểu) – 171 nhà phố, shophouse, phường Hòa Khánh.
 * Nguồn: tài liệu FUTA Land gửi đại lý 16/12/2026 (thông báo nhà ở đủ điều kiện bán của Sở Xây dựng 23/12/2025,
 * slide đào tạo 07/01/2026, tiêu chí bàn giao 06/11/2025, mặt bằng tổng thể phân màu 171 căn).
 * Chưa đăng: file này CHƯA được require trong hh-crm.php. Chỉ thêm require khi anh Hiệp trả lời "đăng".
 * Không ghi giá, chính sách thanh toán, thời gian bàn giao (bảng giá 08/2026 và CSBH 07/2026 có thể đã cũ) – chờ anh Hiệp xác nhận.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_project_dataset', 'hh_dataset_futa_kim_phat_c5b', 20 );
function hh_dataset_futa_kim_phat_c5b( $projects ) {
	foreach ( $projects as $p ) {
		if ( 'futa-kim-phat-c5b-lien-chieu' === ( $p['slug'] ?? '' ) ) {
			return $projects;
		}
	}
	$img = 'plugin:img/futa-kim-phat/';
	$projects[] = array(
		'slug'    => 'futa-kim-phat-c5b-lien-chieu',
		'title'   => 'FUTA Kim Phát (C5B Liên Chiểu)',
		'type'    => 'shophouse',
		'area'    => 'lien-chieu',
		'excerpt' => 'FUTA Kim Phát (Khu C5B Liên Chiểu) – 171 nhà phố, shophouse 4 tầng trên khu đất 28.713 m², 5 mặt tiền Hoàng Thị Loan, Hồ Tùng Mậu, Đinh Đức Thiện, phường Hòa Khánh, Đà Nẵng. Sở hữu lâu dài, đã được Sở Xây dựng xác nhận đủ điều kiện bán.',
		'meta'    => array(
			'hh_p_status'        => 'sap-mo-ban',
			'hh_p_developer'     => 'Công ty CP Đầu tư Phương Trang (chủ đầu tư) – FUTA Land phát triển',
			'hh_p_designer'      => 'Viet ASIA (kiến trúc và cảnh quan)',
			'hh_p_type'          => 'Nhà phố liền kề, shophouse 4 tầng',
			'hh_p_address'       => 'Khu C5B – Khu đô thị Phương Trang, đường Hoàng Thị Loan, phường Hòa Khánh (Liên Chiểu cũ), Đà Nẵng',
			'hh_p_scale'         => 'Khu đất 28.713 m², thuộc Khu phức hợp đô thị, thương mại cao tầng Phương Trang (Khu E, F, C5b)',
			'hh_p_units'         => '171 căn nhà phố, shophouse (30 mẫu nhà)',
			'hh_p_unit_area'     => 'Đất từ 82 m² đến 247,28 m² (phổ biến 5 x 21,5 m = 107,5 m²)',
			'hh_p_floors'        => '4 tầng',
			'hh_p_ownership'     => 'Sở hữu lâu dài (người Việt Nam)',
			'hh_p_legal'         => "Sở Xây dựng Đà Nẵng có văn bản ngày 23/12/2025 xác nhận 171 nhà ở Khu C5b đủ điều kiện đưa vào kinh doanh\nĐã có quy hoạch 1/500, giấy chứng nhận quyền sử dụng đất, nghiệm thu hạ tầng kỹ thuật\nKhởi công Khu F và C5b ngày 14/11/2025",
			'hh_p_start'         => '14/11/2025 (khởi công Khu F và C5b)',
			'hh_p_handover_std'  => "Bàn giao thô, hoàn thiện mặt ngoài\nSơn ngoại thất, lan can kính cường lực, cửa nhôm kính sơn tĩnh điện\nCó bể nước ngầm, bể tự hoại, ống chờ điện – nước – điện nhẹ, chống mối, tiếp địa\nBên trong chưa hoàn thiện sàn, trần, cầu thang; chưa có tường ngăn, cửa trong, thiết bị vệ sinh, bếp",
			'hh_p_highlights'    => "5 mặt tiền: Hoàng Thị Loan (lộ giới 42 m), Hồ Tùng Mậu (20,5 m), Đinh Đức Thiện (16,5 m), Ngô Sĩ Liên, D19-c\n171 căn nhà phố, shophouse 4 tầng, 30 mẫu nhà\n2 khu cây xanh nội khu 596 m² và 430 m²\nThuộc Khu đô thị Phương Trang 117,4 ha\nSở hữu lâu dài, đã đủ điều kiện bán theo xác nhận của Sở Xây dựng",
			'hh_p_location_desc' => 'FUTA Kim Phát nằm trong Khu đô thị Phương Trang, phường Hòa Khánh (Liên Chiểu cũ). Khu C5B có 5 mặt tiền: Hoàng Thị Loan (lộ giới 42 m), Hồ Tùng Mậu (20,5 m), Đinh Đức Thiện (16,5 m), Ngô Sĩ Liên và đường D19-c, bên trong là các đường nội khu N11, N12 (12 m) và N13 (10,5 m).',
			'hh_p_connections'   => "Mặt tiền | Đường Hoàng Thị Loan lộ giới 42 m\nMặt tiền | Đường Hồ Tùng Mậu lộ giới 20,5 m\nMặt tiền | Đường Đinh Đức Thiện lộ giới 16,5 m",
			'hh_p_amenities_in'  => "Khu cây xanh 596 m²\nKhu cây xanh 430 m²\nĐường nội khu 10,5 – 12 m",
			'hh_p_unit_types'    => "Nhà phố LK4 (lô giữa) | 5 x 21,5 m = 107,5 m² | 4 tầng | Liên hệ\nNhà phố LK4.1 (lô giữa) | 5 x 18,5 m = 92,5 m² | 4 tầng | Liên hệ\nNhà phố LKB (lô cạnh cây xanh) | 92,5 – 186,19 m² | 4 tầng | Liên hệ\nNhà phố LKG (lô góc) | 104,33 – 130,44 m² | 4 tầng | Liên hệ\nShophouse SH4 | 105,5 – 129,36 m² | 4 tầng | Liên hệ\nShophouse góc SHG4 | 128,45 – 142,56 m² | 4 tầng | Liên hệ\nShophouse SH3 Hoàng Thị Loan | 7 x 20,5 m = 143,5 m² | Đang cập nhật | Liên hệ\nShophouse góc SHG3 | 82 – 247,28 m² | Đang cập nhật | Liên hệ",
			'hh_p_faq'           => "FUTA Kim Phát ở đâu? | Dự án là Khu C5B trong Khu đô thị Phương Trang, phường Hòa Khánh (Liên Chiểu cũ), Đà Nẵng, có mặt tiền Hoàng Thị Loan, Hồ Tùng Mậu, Đinh Đức Thiện.\nFUTA Kim Phát có bao nhiêu căn? | 171 căn nhà phố và shophouse, 30 mẫu nhà, trên khu đất 28.713 m².\nFUTA Kim Phát đã được phép bán chưa? | Ngày 23/12/2025 Sở Xây dựng Đà Nẵng có văn bản xác nhận 171 nhà ở Khu C5b đủ điều kiện đưa vào kinh doanh.\nNhà FUTA Kim Phát bàn giao thế nào? | Bàn giao thô, hoàn thiện mặt ngoài; bên trong khách tự hoàn thiện sàn, trần, cầu thang, vách ngăn và thiết bị.\nGiá FUTA Kim Phát bao nhiêu? | Hiệp sẽ cập nhật bảng giá và chính sách khi chủ đầu tư công bố đợt bán. Liên hệ Zalo 0904 567 009 để nhận bảng giá mới nhất.",
			'hh_p_image_links'   => $img . 'futa-kim-phat-c5b-phoi-canh-tong-the.jpg | Phối cảnh tổng thể FUTA Kim Phát (C5B Liên Chiểu) – 171 nhà phố, shophouse | thu-vien' . "\n"
				. $img . 'futa-kim-phat-c5b-phoi-canh-toan-khu.jpg | Phối cảnh toàn khu FUTA Kim Phát Hòa Khánh, Đà Nẵng | thu-vien' . "\n"
				. $img . 'futa-kim-phat-c5b-phoi-canh-tren-cao.jpg | FUTA Kim Phát nhìn từ trên cao – các dãy nhà phố C5B | thu-vien' . "\n"
				. $img . 'futa-kim-phat-c5b-shophouse-lo-goc.jpg | Shophouse lô góc FUTA Kim Phát C5B | thu-vien' . "\n"
				. $img . 'futa-kim-phat-c5b-nha-pho-lk4.jpg | Nhà phố LK4 4 tầng FUTA Kim Phát | thu-vien' . "\n"
				. $img . 'futa-kim-phat-c5b-nha-pho-lo-cay-xanh.jpg | Dãy nhà phố cạnh khu cây xanh FUTA Kim Phát | thu-vien' . "\n"
				. $img . 'futa-kim-phat-c5b-cong-vien-noi-khu.jpg | Khu cây xanh nội khu FUTA Kim Phát C5B | thu-vien' . "\n"
				. $img . 'futa-kim-phat-c5b-loi-di-cay-xanh.jpg | Lối đi cây xanh giữa các dãy nhà FUTA Kim Phát | thu-vien' . "\n"
				. $img . 'futa-kim-phat-c5b-mat-bang-tong-the-171-can.jpg | Mặt bằng tổng thể phân màu 171 căn FUTA Kim Phát Khu C5B (đã ẩn số lô) | mat-bang',
			'rank_math_title'       => 'FUTA Kim Phát C5B Liên Chiểu: 171 nhà phố, shophouse',
			'rank_math_description' => 'FUTA Kim Phát (C5B Liên Chiểu): 171 nhà phố, shophouse 4 tầng mặt tiền Hoàng Thị Loan, Hòa Khánh, Đà Nẵng. Sở hữu lâu dài, xem mặt bằng, mẫu nhà.',
		),
		'content' => '<p><strong>FUTA Kim Phát</strong> là tên thương mại của <strong>Khu C5B Liên Chiểu</strong> – 171 căn nhà phố và shophouse 4 tầng trong Khu đô thị Phương Trang, phường Hòa Khánh, Đà Nẵng. Chủ đầu tư là Công ty CP Đầu tư Phương Trang, FUTA Land phát triển dự án; kiến trúc và cảnh quan do Viet ASIA thiết kế.</p>
<h2>Vị trí FUTA Kim Phát – 5 mặt tiền Hòa Khánh</h2>
<p>Khu C5B rộng 28.713 m², có 5 mặt tiền: Hoàng Thị Loan (lộ giới 42 m), Hồ Tùng Mậu (20,5 m), Đinh Đức Thiện (16,5 m), Ngô Sĩ Liên và đường D19-c. Bên trong là các đường nội khu N11, N12 rộng 12 m và N13 rộng 10,5 m. Xem thêm các dự án và nhà đất khu vực <a href="/khu-vuc/lien-chieu/">Liên Chiểu</a> và <a href="/mua-ban/lien-chieu/">nhà đất bán Liên Chiểu</a>.</p>
<h2>Quy mô và mẫu nhà FUTA Kim Phát</h2>
<ul>
<li>171 căn nhà phố, shophouse với 30 mẫu nhà.</li>
<li>Nhà phố lô giữa phổ biến 5 x 21,5 m (107,5 m² đất), 4 tầng.</li>
<li>Shophouse mặt tiền Hồ Tùng Mậu, Đinh Đức Thiện 105,5 – 142,56 m²; dãy shophouse mặt tiền Hoàng Thị Loan 7 x 20,5 m (143,5 m²).</li>
<li>2 khu cây xanh nội khu 596 m² và 430 m², các lô cạnh cây xanh có thiết kế riêng.</li>
</ul>
<p>So sánh với các <a href="/mua-ban/nha-pho/">nhà phố đang bán tại Đà Nẵng</a> và <a href="/loai-du-an/shophouse/">dự án shophouse</a> khác.</p>
<h2>Pháp lý FUTA Kim Phát</h2>
<p>Ngày 23/12/2025, Sở Xây dựng Đà Nẵng có văn bản xác nhận 171 nhà ở Khu C5b đủ điều kiện đưa vào kinh doanh theo Luật Kinh doanh bất động sản 2023. Dự án đã có quy hoạch 1/500, giấy chứng nhận quyền sử dụng đất và nghiệm thu hạ tầng kỹ thuật; nhà ở sở hữu lâu dài. Khu F và C5b khởi công ngày 14/11/2025.</p>
<h2>Tiêu chuẩn bàn giao</h2>
<p>Nhà bàn giao thô, hoàn thiện mặt ngoài: sơn ngoại thất, lan can kính cường lực, cửa nhôm kính sơn tĩnh điện; có bể nước ngầm, bể tự hoại, ống chờ điện – nước – điện nhẹ, chống mối và tiếp địa. Bên trong khách tự hoàn thiện sàn, trần, cầu thang, vách ngăn và thiết bị.</p>
<h2>Chủ đầu tư FUTA</h2>
<p>FUTA Land cũng đang phát triển <a href="/du-an/futa-kim-an-da-nang/">FUTA Kim An</a> trên đường Võ Văn Kiệt và <a href="/du-an/times-square-da-nang/">Times Square Đà Nẵng</a> bên sông Hàn.</p>
<p>Bảng giá và chính sách bán hàng FUTA Kim Phát Hiệp sẽ cập nhật khi chủ đầu tư công bố đợt bán. Liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (Zalo) để nhận mặt bằng và thông tin mới nhất.</p>',
		'sources' => array(
			'Tài liệu FUTA Land gửi đại lý 16/12/2026: thông báo nhà ở đủ điều kiện bán của Sở Xây dựng Đà Nẵng (23/12/2025), slide đào tạo (07/01/2026), tiêu chí bàn giao (06/11/2025), mặt bằng tổng thể 171 căn',
		),
	);
	return $projects;
}

/** Link về trang FUTA Kim Phát từ 2 trang cùng đơn vị phát triển FUTA Land (anh Hiệp duyệt "đăng" 16/12/2026). */
function hh_kim_phat_backlinks_1226() {
	if ( get_option( 'hh_kim_phat_bl_1226b' ) || ! get_page_by_path( 'futa-kim-phat-c5b-lien-chieu', OBJECT, 'du-an' ) ) {
		return;
	}
	$old  = '<p>Cùng chủ đầu tư Phương Trang – FUTA Land: ';
	$para = '<p>Cùng đơn vị phát triển FUTA Land: <a href="/du-an/futa-kim-phat-c5b-lien-chieu/">FUTA Kim Phát (C5B Liên Chiểu)</a> – 171 nhà phố, shophouse 4 tầng tại Hòa Khánh, Đà Nẵng.</p>';
	$ids  = array();
	foreach ( array( 'futa-kim-an-da-nang', 'times-square-da-nang' ) as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		$c = preg_replace( '#\n?<p>Cùng chủ đầu tư Phương Trang – FUTA Land: .*?</p>#u', '', (string) $p->post_content );
		if ( false === strpos( $c, '/du-an/futa-kim-phat-c5b-lien-chieu/' ) ) {
			$c .= "\n" . $para;
		}
		if ( $c !== $p->post_content ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_content' => $c ) );
			$ids[] = $p->ID;
		}
	}
	update_option( 'hh_kim_phat_bl_1226b', 1, false );
	if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( $ids, 'link về FUTA Kim Phát' );
	}
}
add_action( 'init', 'hh_kim_phat_backlinks_1226', 100 );
