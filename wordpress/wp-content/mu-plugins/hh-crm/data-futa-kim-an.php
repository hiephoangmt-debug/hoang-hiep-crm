<?php
/**
 * Dự án mới: FUTA Kim An Đà Nẵng (tên dự án H&A Residence) – Võ Văn Kiệt, phường An Hải (anh Hiệp gửi phối cảnh 02/12/2026).
 * Số liệu theo Tạp chí Công Thương, thông tin khởi công của nhà thầu Phước Thành và trang dự án; số căn theo các trang bán hàng (ghi "khoảng").
 * Chưa có giá chính thức → không ghi giá, để "Liên hệ".
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_project_dataset', 'hh_dataset_futa_kim_an', 20 );
function hh_dataset_futa_kim_an( $projects ) {
	foreach ( $projects as $p ) {
		if ( 'futa-kim-an-da-nang' === ( $p['slug'] ?? '' ) ) {
			return $projects;
		}
	}
	$projects[] = array(
		'slug'    => 'futa-kim-an-da-nang',
		'title'   => 'FUTA Kim An Đà Nẵng (H&A Residence)',
		'type'    => 'can-ho-so-huu-lau-dai',
		'area'    => 'son-tra',
		'excerpt' => 'FUTA Kim An Đà Nẵng (H&A Residence) – tòa căn hộ 25 tầng nổi, 2 tầng hầm trên khu đất khoảng 1.200 m² mặt tiền Võ Văn Kiệt, phường An Hải, cách biển Mỹ Khê khoảng 300 m.',
		'meta'    => array(
			'hh_p_status'        => 'dang-mo-ban',
			'hh_p_developer'     => 'Công ty CP Đầu tư Bất động sản H&A (chủ đầu tư) – FUTA Land phát triển',
			'hh_p_builder'       => 'Công ty CP Xây dựng Phước Thành',
			'hh_p_type'          => 'Căn hộ chung cư 1 – 3 phòng ngủ',
			'hh_p_address'       => 'Lô 05 – A19 đường Võ Văn Kiệt, phường An Hải (Sơn Trà cũ), Đà Nẵng',
			'hh_p_scale'         => 'Khu đất khoảng 1.200 m², tổng diện tích sàn khoảng 17.000 m²',
			'hh_p_blocks'        => '1 tòa tháp',
			'hh_p_floors'        => '25 tầng nổi, 2 tầng hầm',
			'hh_p_units'         => 'Khoảng 133 căn hộ (theo thông tin bán hàng)',
			'hh_p_start'         => '06/09/2025 (khởi công)',
			'hh_p_highlights'    => "Mặt tiền Võ Văn Kiệt, cách biển Mỹ Khê khoảng 300 m\nTòa tháp 25 tầng nổi, 2 tầng hầm trên khu đất khoảng 1.200 m²\nQuy mô nhỏ, khoảng 133 căn hộ 1 – 3 phòng ngủ\nFUTA Land phát triển, Phước Thành thi công\nGần cầu Rồng, trung tâm Hải Châu và trục Võ Văn Kiệt – Ngô Quyền",
			'hh_p_location_desc' => 'FUTA Kim An nằm trên trục Võ Văn Kiệt, phường An Hải – đoạn nối cầu Rồng với biển Mỹ Khê. Từ dự án ra biển khoảng 300 m, qua cầu Rồng vào trung tâm Hải Châu chỉ vài phút.',
			'hh_p_connections'   => "Khoảng 300 m | Biển Mỹ Khê\nVài phút | Cầu Rồng, sông Hàn\nVài phút | Trung tâm Hải Châu",
			'hh_p_progress'      => "06/09/2025 | Khởi công dự án H&A Residence\n12/2026 | Giới thiệu phối cảnh tòa tháp 25 tầng",
			'hh_p_image_links'   => 'plugin:img/futa-kim-an/futa-kim-an-da-nang-phoi-canh-vo-van-kiet-bien-my-khe.jpg | Phối cảnh FUTA Kim An Đà Nẵng (H&A Residence) – tòa tháp 25 tầng trên đường Võ Văn Kiệt, nhìn ra biển Mỹ Khê và bán đảo Sơn Trà (ảnh minh họa phối cảnh) | đại diện | Phối cảnh tổng thể',
		),
		'content' => '<p><strong>FUTA Kim An Đà Nẵng</strong> (tên dự án <strong>H&amp;A Residence</strong>) là tòa căn hộ do Công ty CP Đầu tư Bất động sản H&amp;A làm chủ đầu tư và FUTA Land phát triển, tại lô 05 – A19 đường Võ Văn Kiệt, phường An Hải, Đà Nẵng. Dự án được xây trên khu đất khoảng 1.200 m², tổng diện tích sàn khoảng 17.000 m², gồm 25 tầng nổi và 2 tầng hầm.</p>
<h2>Vị trí FUTA Kim An – Võ Văn Kiệt</h2>
<p>Dự án nằm trên trục Võ Văn Kiệt nối cầu Rồng với biển Mỹ Khê, cách biển khoảng 300 m. Từ đây qua cầu Rồng vào trung tâm Hải Châu chỉ mất vài phút.</p>
<h2>Quy mô và sản phẩm</h2>
<ul>
<li>1 tòa tháp 25 tầng nổi, 2 tầng hầm.</li>
<li>Khoảng 133 căn hộ từ 1 đến 3 phòng ngủ (theo thông tin bán hàng).</li>
<li>Tổng thầu thi công: Công ty CP Xây dựng Phước Thành.</li>
</ul>
<h2>Tiến độ</h2>
<p>Dự án khởi công ngày 06/09/2025. Thời gian bàn giao, giá bán và chính sách thanh toán Hiệp sẽ cập nhật khi có thông tin chính thức từ chủ đầu tư.</p>
<p>Liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (Zalo) để nhận mặt bằng, giá và chính sách bán hàng FUTA Kim An mới nhất.</p>',
		'sources' => array(
			'https://tapchicongthuong.vn/da-nang--futa-kim-an-du-an-can-ho-boutique-doc-dao-thu-hut-su-quan-tam-cua-thi-truong-506590.htm',
			'https://phuocthanh.vn/tin-tuc/khoi-cong-du-an-ha-residence-tai-thanh-pho-da-nang/',
		),
	);
	return $projects;
}
