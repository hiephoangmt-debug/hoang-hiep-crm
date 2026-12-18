<?php
/**
 * Wyndham Soleil Đà Nẵng (tên bán hàng mới: The Soleil Đà Nẵng) – cập nhật 18/12/2026 theo tài liệu anh Hiệp gửi:
 * mặt bằng tầng tòa Skyline D (5 – 22, 23, 24, 25, 26, 27 – 45) và tòa Skyline A1 (25 – 42), giỏ hàng mặt biển,
 * 6 phiếu tính giá / lịch thanh toán căn studio 31,73 m² tòa D.
 * Chỉ dùng 6 ảnh mặt bằng tòa D của chủ đầu tư (không giá, không logo đơn vị phân phối). Không đăng mã căn, bảng hàng.
 */
defined( 'ABSPATH' ) || exit;

function hh_soleil_1812_meta() {
	return array(
		'hh_p_price_from'     => 2960,
		'hh_p_price_m2'       => 'Tòa A1 khoảng 79 – 110 triệu/m², tòa D khoảng 93 – 136 triệu/m² (giá niêm yết chưa VAT và phí bảo trì, giỏ hàng 12/2026, tham khảo)',
		'hh_p_unit_area'      => 'Khoảng 28 – 163 m² (studio, 1PN, 2PN, Panorama, Hyper Panorama, S-Hyper Panorama)',
		'hh_p_unit_types'     => "Studio – tòa A1 | 28,10 – 38,28 m² | – | Khoảng 2,96 – 3,27 tỷ (tham khảo)\nCăn 1PN – tòa A1 | 54,72 – 58,15 m² | 1 | Khoảng 4,32 – 4,92 tỷ (tham khảo)\nCăn 2PN – tòa A1 | 74,51 – 107,47 m² | 2 | Khoảng 6,84 – 8,82 tỷ (tham khảo)\nPanorama, Hyper Panorama – tòa A1 | 83,67 – 112,76 m² | – | Từ khoảng 10,62 tỷ (tham khảo)\nStudio – tòa D | 30,14 – 38,15 m² | – | Khoảng 4,23 – 4,36 tỷ (tham khảo)\nCăn 1PN – tòa D | 54,69 – 59,91 m² | 1 | Từ khoảng 5,6 tỷ (tham khảo)\nPanorama – tòa D | 77,40 – 94,88 m² | – | Liên hệ\nCăn 2PN – tòa D | 90,23 m² | 2 | Liên hệ\nHyper Panorama – tòa D | 101,59 – 123,46 m² | – | Từ khoảng 15,51 tỷ (tham khảo)\nS-Hyper Panorama – tòa D | 160,52 – 163,18 m² | – | Liên hệ",
		'hh_p_offer_title'    => 'Tòa D: tổng chiết khấu đến 19% khi thanh toán sớm 95% và ủy thác cho thuê 2 năm; tòa A1 thanh toán 50% đến khi nhận nhà',
		'hh_p_offer_note'     => 'Theo phiếu tính giá và giỏ hàng The Soleil Đà Nẵng tháng 12/2026. Giá, chiết khấu từng căn có thể thay đổi – liên hệ Hoàng Hiệp để nhận phiếu tính giá căn cụ thể.',
		'hh_p_offer_stats'    => "19% | Tổng chiết khấu tối đa tòa D\n2% | Chiết khấu Năm Du lịch 2026\n50% | Thanh toán đến khi nhận nhà (tòa A1)\n100 triệu | Đặt cọc khi khóa căn",
		'hh_p_policy'         => "Chiết khấu \"Năm Du lịch 2026\": 2% giá bán (tòa A1 và tòa D)\nThanh toán theo tiến độ: chiết khấu thêm 1%\nThanh toán sớm 70%: chiết khấu thêm 3%\nThanh toán sớm 95%: chiết khấu thêm 5% (tòa D)\nTòa D – ủy thác lại căn hộ 2 năm: nhận trước 12% doanh thu trừ vào giá, tổng chiết khấu đến 19%\nTòa A1: chiết khấu thanh toán sớm 95% đến 11,5%; phương án thanh toán 50% đến khi nhận nhà\nPhương án 70% nhận nhà sớm: thanh toán 70% và phí bảo trì, 25% còn lại chia 3 đợt mỗi năm khoảng 8,33%\nPhương án hỗ trợ lãi suất: khách thanh toán 30%, ngân hàng giải ngân 40% và 25% khi bàn giao\n5% cuối thanh toán khi làm thủ tục cấp giấy chứng nhận",
		'hh_p_payment'        => "Đặt cọc | Trong 24 giờ khi khóa căn | 100 triệu đồng\nĐợt 1 – ký HĐMB | 10 ngày sau đặt cọc | 10% (gồm tiền cọc)\nĐợt 2 – 3 | Mỗi đợt cách nhau 30 ngày | 10% mỗi đợt\nĐợt 4 – 5 | Mỗi đợt cách nhau 30 ngày | 5% mỗi đợt\nĐợt 6 – 8 | Mỗi đợt cách nhau 30 ngày | 10% mỗi đợt\nĐợt 9 | 30 ngày sau đợt 8 | 25%, 100% phí bảo trì và VAT của 5% cuối\nĐợt 10 | Khi làm thủ tục cấp giấy chứng nhận | 5%",
		'hh_p_design_desc'    => 'Tổ hợp gồm 3 tòa căn hộ khách sạn và 1 tòa khách sạn, thiết kế bởi Aedas, nối bằng cầu kính trên cao. Tòa D (Skyline D) tầng 5 – 22 có 22 căn/tầng: 11 studio, 5 căn 1PN, 2 căn Panorama, 1 căn 2PN và 3 căn Hyper Panorama; từ tầng 26 căn góc mặt biển là S-Hyper Panorama 160 – 163 m². Tòa A1 (Skyline A1) tầng 25 – 42 có 24 căn/tầng, từ studio 28 m² đến Hyper Panorama 112,76 m².',
	);
}

function hh_soleil_1812_img() {
	$d = 'plugin:img/wyndham-soleil/the-soleil-da-nang-mat-bang-toa-d-';
	return array(
		$d . 'tang-5-22.jpg | Mặt bằng tầng 5 – 22 tòa D (Skyline D) The Soleil Đà Nẵng: studio, 1PN, 2PN, Panorama, Hyper Panorama | mặt bằng | Tòa D · Tầng 5 – 22',
		$d . 'tang-23.jpg | Mặt bằng tầng 23 tòa D The Soleil Đà Nẵng | mặt bằng | Tòa D · Tầng 23',
		$d . 'tang-24.jpg | Mặt bằng tầng 24 tòa D The Soleil Đà Nẵng | mặt bằng | Tòa D · Tầng 24',
		$d . 'tang-25.jpg | Mặt bằng tầng 25 tòa D The Soleil Đà Nẵng | mặt bằng | Tòa D · Tầng 25',
		$d . 'tang-26.jpg | Mặt bằng tầng 26 tòa D The Soleil Đà Nẵng: căn góc S-Hyper Panorama 160,52 m² | mặt bằng | Tòa D · Tầng 26',
		$d . 'tang-27-45.jpg | Mặt bằng tầng 27 – 45 tòa D (Skyline D) The Soleil Đà Nẵng: căn S-Hyper Panorama 163,18 m² hướng biển Mỹ Khê | mặt bằng | Tòa D · Tầng 27 – 45',
	);
}

/** Đoạn thêm vào bài giới thiệu: tên mới + chính sách 12/2026. */
function hh_soleil_1812_content( $c ) {
	$c = str_replace(
		'<p><strong>Wyndham Soleil Đà Nẵng</strong> (còn gọi Soleil Ánh Dương Đà Nẵng)',
		'<p><strong>Wyndham Soleil Đà Nẵng</strong> (tên bán hàng mới The Soleil Đà Nẵng, trước đây gọi Soleil Ánh Dương Đà Nẵng)',
		$c
	);
	$add = '<h2>Chính sách bán hàng The Soleil Đà Nẵng tháng 12/2026</h2>
<p>Giỏ hàng mặt biển đang mở ở tòa Skyline A1 (tầng 25 – 48) và tòa Skyline D. Giá niêm yết chưa gồm VAT và 2% phí bảo trì; tòa A1 khoảng 79 – 110 triệu/m², tòa D khoảng 93 – 136 triệu/m² vì gần bàn giao hơn và nhiều căn góc nhìn thẳng biển Mỹ Khê.</p>
<ul>
<li>Chiết khấu "Năm Du lịch 2026" 2% cho cả hai tòa.</li>
<li>Thanh toán theo tiến độ chiết khấu thêm 1%; thanh toán sớm 70% thêm 3%; thanh toán sớm 95% thêm 5%.</li>
<li>Tòa D: ủy thác lại căn hộ 2 năm được nhận trước 12% doanh thu trừ vào giá, tổng chiết khấu đến 19%.</li>
<li>Tòa A1: chiết khấu thanh toán sớm 95% đến 11,5%, hoặc chỉ thanh toán 50% đến khi nhận nhà.</li>
<li>Có phương án vay: khách thanh toán 30%, ngân hàng giải ngân 40% và 25% khi bàn giao.</li>
</ul>
<p>Ví dụ căn studio 31,73 m² tầng cao tòa D, giá niêm yết khoảng 4,23 tỷ (chưa VAT, phí bảo trì). Giá cuối gồm VAT và phí bảo trì: khoảng 4,61 tỷ nếu thanh toán theo tiến độ, 4,53 tỷ nếu thanh toán sớm 70%, 4,44 tỷ nếu thanh toán sớm 95% và khoảng 3,98 tỷ nếu thanh toán 95% kèm ủy thác 2 năm – chênh khoảng 630 triệu giữa phương án đầu và cuối.</p>';
	$k = '<p>Liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> để nhận giỏ hàng';
	if ( false !== strpos( $c, $k ) && false === strpos( $c, 'Chính sách bán hàng The Soleil' ) ) {
		$c = str_replace( $k, $add . "\n" . $k, $c );
	}
	return $c;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'wyndham-soleil-da-nang' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			foreach ( hh_soleil_1812_meta() as $k => $v ) {
				$projects[ $i ]['meta'][ $k ] = $v;
			}
			$links = (string) ( $p['meta']['hh_p_image_links'] ?? '' );
			foreach ( hh_soleil_1812_img() as $l ) {
				if ( false === strpos( $links, strtok( $l, ' ' ) ) ) {
					$links .= ( '' === $links ? '' : "\n" ) . $l;
				}
			}
			$projects[ $i ]['meta']['hh_p_image_links'] = $links;
			if ( isset( $p['content'] ) ) {
				$old                              = $p['content'];
				$projects[ $i ]['content']        = hh_soleil_1812_content( $old );
				$projects[ $i ]['fix_content']    = array_merge( (array) ( $p['fix_content'] ?? array() ), array( $old ) );
			}
			$projects[ $i ]['sources'] = array_merge( (array) ( $p['sources'] ?? array() ), array( 'https://guland.vn/post/soleil-toa-d-nhan-12-doanh-thu-som-vao-gia-ban-377-trieu-khi-uy-thac-2-nam-so-luong-co-han-2311314' ) );
		}
		return $projects;
	},
	99
);

function hh_soleil_1812_apply() {
	if ( get_option( 'hh_soleil_1812' ) ) {
		return;
	}
	$p = get_page_by_path( 'wyndham-soleil-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	foreach ( hh_soleil_1812_meta() as $k => $v ) {
		update_post_meta( $p->ID, $k, $v );
	}
	$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$new   = $links;
	foreach ( hh_soleil_1812_img() as $l ) {
		if ( false === strpos( $new, strtok( $l, ' ' ) ) ) {
			$new .= ( '' === $new ? '' : "\n" ) . $l;
		}
	}
	if ( $new !== $links ) {
		update_post_meta( $p->ID, 'hh_p_image_links', $new );
		if ( function_exists( 'hh_img_links_queue' ) ) {
			hh_img_links_queue( $p->ID );
		}
	}
	$c = hh_soleil_1812_content( (string) $p->post_content );
	if ( $c !== $p->post_content ) {
		wp_update_post( array( 'ID' => $p->ID, 'post_content' => $c ) );
	}
	update_option( 'hh_soleil_1812', 1, false );
	if ( function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $p->ID ), 'The Soleil Đà Nẵng 18/12/2026' );
	}
}
add_action( 'init', 'hh_soleil_1812_apply', 120 );
