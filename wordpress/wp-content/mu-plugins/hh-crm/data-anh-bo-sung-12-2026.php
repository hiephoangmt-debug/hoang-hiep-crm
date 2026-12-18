<?php
/**
 * Ảnh bổ sung 12/2026 cho 7 dự án còn ít ảnh (anh Hiệp yêu cầu 18/12/2026: lấy ảnh từ trang dự án bên hoanggiaminh.com).
 * Đã lọc: bỏ ảnh trùng với ảnh sẵn có, bỏ mặt bằng có mã căn, bỏ ảnh có logo/số điện thoại bên khác và infographic tự vẽ.
 * NHÁP: chưa require, chờ anh Hiệp trả lời "đăng".
 */

defined( 'ABSPATH' ) || exit;

function hh_anh_bs_1226_map() {
	return array(
		'fours-tower' => array(
			'plugin:img/fours-tower/fours-tower-mat-bang-tong-the-4-toa.jpg | Mặt bằng tổng thể 4 tòa FourS Tower F1, F2, F3, F5 bên đường Nguyễn Phước Lan | tổng thể',
			'plugin:img/fours-tower/fours-tower-hai-toa-ben-dai-lo.jpg | Hai tòa FourS Tower bên đại lộ (phối cảnh minh họa) | thư viện',
			'plugin:img/fours-tower/fours-tower-pho-thuong-mai-khoi-de-2.jpg | Phố thương mại khối đế FourS Tower (phối cảnh minh họa) | tiện ích',
			'plugin:img/fours-tower/fours-tower-phoi-canh-tren-cao-khu-nha-pho.jpg | FourS Tower nhìn từ trên cao giữa khu nhà phố (phối cảnh minh họa) | thư viện',
			'plugin:img/fours-tower/fours-tower-toan-canh-vi-tri.jpg | Toàn cảnh vị trí FourS Tower và các kết nối xung quanh (phối cảnh minh họa) | tổng thể',
			'plugin:img/fours-tower/fours-tower-tong-the-trong-sun-riverpolis.jpg | FourS Tower trong khu đô thị Sun Riverpolis (phối cảnh minh họa) | tổng thể',
		),
		'fpt-plaza-5' => array(
			'plugin:img/fpt-plaza-5/fpt-plaza-5-phoi-canh-ve-dem.jpg | Tòa căn hộ FPT Plaza 5 về đêm (phối cảnh minh họa) | thư viện',
		),
		'm-riverside-da-nang' => array(
			'plugin:img/m-riverside/m-riverside-da-nang-ho-boi.jpg | Hồ bơi M Riverside Đà Nẵng (phối cảnh minh họa) | tiện ích',
			'plugin:img/m-riverside/m-riverside-da-nang-layout-can-studio.jpg | Layout căn studio M Riverside Đà Nẵng (minh họa bố trí nội thất) | layout',
		),
		'newtown-diamond-da-nang' => array(
			'plugin:img/newtown/newtown-diamond-da-nang-bar-cafe-tang-mai.jpg | Bar – cafe tầng mái Newtown Diamond nhìn ra biển (phối cảnh minh họa) | tiện ích',
			'plugin:img/newtown/newtown-diamond-da-nang-ho-boi-vo-cuc.jpg | Hồ bơi vô cực Newtown Diamond (phối cảnh minh họa) | tiện ích',
			'plugin:img/newtown/newtown-diamond-da-nang-khu-vui-choi-tre-em.jpg | Khu vui chơi trẻ em Newtown Diamond (phối cảnh minh họa) | tiện ích',
			'plugin:img/newtown/newtown-diamond-da-nang-layout-can-2pn.jpg | Layout căn 2 phòng ngủ Newtown Diamond (minh họa bố trí nội thất) | layout',
			'plugin:img/newtown/newtown-diamond-da-nang-layout-can-3pn.jpg | Layout căn 3 phòng ngủ Newtown Diamond (minh họa bố trí nội thất) | layout',
			'plugin:img/newtown/newtown-diamond-da-nang-pho-thuong-mai-khoi-de.jpg | Phố thương mại khối đế Newtown Diamond (phối cảnh minh họa) | tiện ích',
			'plugin:img/newtown/newtown-diamond-da-nang-phoi-canh-3-toa-thap.jpg | Ba tòa tháp Newtown Diamond (phối cảnh minh họa) | thư viện',
			'plugin:img/newtown/newtown-diamond-da-nang-phoi-canh-tu-san-golf.jpg | Newtown Diamond nhìn từ phía sân golf (phối cảnh minh họa) | thư viện',
			'plugin:img/newtown/newtown-diamond-da-nang-phong-gym.jpg | Phòng gym Newtown Diamond (phối cảnh minh họa) | tiện ích',
			'plugin:img/newtown/newtown-diamond-da-nang-phong-khach-can-2pn.jpg | Phòng khách căn 2 phòng ngủ Newtown Diamond nhìn ra biển (phối cảnh minh họa) | thư viện',
			'plugin:img/newtown/newtown-diamond-da-nang-sanh-le-tan.jpg | Sảnh lễ tân Newtown Diamond (phối cảnh minh họa) | tiện ích',
			'plugin:img/newtown/newtown-diamond-da-nang-toan-canh-ven-bien-truong-sa.jpg | Toàn cảnh Newtown Diamond ven biển đường Trường Sa (phối cảnh minh họa) | tổng thể',
		),
		'sun-costa-residence' => array(
			'plugin:img/sun-costa-residence/sun-costa-residence-ban-cong-view-bien.jpg | Ban công căn hộ Sun Costa Residence nhìn ra biển Mỹ Khê (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-costa-residence/sun-costa-residence-hai-thap-ve-dem.jpg | Hai tháp A1, A2 Sun Costa Residence về đêm (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-costa-residence/sun-costa-residence-ho-boi-tang-tien-ich.jpg | Hồ bơi tầng tiện ích Sun Costa Residence (phối cảnh minh họa) | tiện ích',
			'plugin:img/sun-costa-residence/sun-costa-residence-khoi-de-thuong-mai.jpg | Khối đế thương mại Sun Costa Residence (phối cảnh minh họa) | tiện ích',
			'plugin:img/sun-costa-residence/sun-costa-residence-phong-gym.jpg | Phòng gym Sun Costa Residence nhìn ra biển (phối cảnh minh họa) | tiện ích',
			'plugin:img/sun-costa-residence/sun-costa-residence-view-bien-my-khe-son-tra.jpg | Tầm nhìn từ Sun Costa Residence ra biển Mỹ Khê và bán đảo Sơn Trà (phối cảnh minh họa) | thư viện',
		),
		'sun-neo-city' => array(
			'plugin:img/sun-neo-city/sun-neo-city-duong-dao-vuon-canh-quan.jpg | Đường dạo vườn cảnh quan Sun NeO City (phối cảnh minh họa) | tiện ích',
			'plugin:img/sun-neo-city/sun-neo-city-cora-tower-ve-dem.jpg | Cora Tower – Sun NeO City về đêm (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-hai-toa-ben-cau.jpg | Hai tòa tháp Sun NeO City bên cầu, ven sông (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-ban-cong-nhin-khu-nha-pho.jpg | Ban công căn hộ Sun NeO City nhìn xuống khu nhà phố (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-cora-tower-ban-ngay.jpg | Cora Tower – Sun NeO City (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-cora-tower-hoang-hon.jpg | Cora Tower – Sun NeO City lúc chạng vạng (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-pho-di-bo-khoi-de-spana.jpg | Phố đi bộ khối đế tòa Spana – Sun NeO City (phối cảnh minh họa) | tiện ích',
			'plugin:img/sun-neo-city/sun-neo-city-spana-truc-duong.jpg | Tòa Spana trên trục đường ven sông – Sun NeO City (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-quang-truong-cay-xanh.jpg | Quảng trường cây xanh Sun NeO City (phối cảnh minh họa) | tiện ích',
			'plugin:img/sun-neo-city/sun-neo-city-s-light-ban-cong-view-cau.jpg | Ban công S-Light Tower nhìn ra cầu và sông (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-s-light-ban-cong-phao-hoa.jpg | Ban công S-Light Tower ngắm pháo hoa trên sông (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-s-light-canh-cau-vom.jpg | S-Light Tower cạnh cầu vòm (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-s-light-ve-dem-ben-song.jpg | S-Light Tower về đêm bên sông (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-neo-city/sun-neo-city-shophouse-khoi-de-spana.jpg | Shophouse khối đế tòa Spana – Sun NeO City (phối cảnh minh họa) | tiện ích',
			'plugin:img/sun-neo-city/sun-neo-city-vuon-canh-quan-noi-khu.jpg | Vườn cảnh quan nội khu Sun NeO City (phối cảnh minh họa) | tiện ích',
		),
		'sun-saphia-residence' => array(
			'plugin:img/sun-saphia/sun-saphia-residence-can-1pn-phong-khach.jpg | Phòng khách căn 1 phòng ngủ Sun Saphia Residence (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-saphia/sun-saphia-residence-can-1pn-phong-ngu.jpg | Phòng ngủ căn 1 phòng ngủ Sun Saphia Residence (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-saphia/sun-saphia-residence-can-1pn-phong-tam.jpg | Phòng tắm căn 1 phòng ngủ Sun Saphia Residence (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-saphia/sun-saphia-residence-phong-gym.jpg | Phòng gym Sun Saphia Residence (phối cảnh minh họa) | tiện ích',
			'plugin:img/sun-saphia/sun-saphia-residence-can-2pn-phong-khach.jpg | Phòng khách và bếp căn 2 phòng ngủ Sun Saphia Residence (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-saphia/sun-saphia-residence-can-2pn-phong-ngu-master.jpg | Phòng ngủ master căn 2 phòng ngủ Sun Saphia Residence (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-saphia/sun-saphia-residence-sanh-don.jpg | Sảnh đón Sun Saphia Residence (phối cảnh minh họa) | tiện ích',
			'plugin:img/sun-saphia/sun-saphia-residence-studio-bep.jpg | Bếp căn studio Sun Saphia Residence (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-saphia/sun-saphia-residence-studio-giuong-ngu.jpg | Khu giường ngủ căn studio Sun Saphia Residence (phối cảnh minh họa) | thư viện',
			'plugin:img/sun-saphia/sun-saphia-residence-sanh-thang-may.jpg | Sảnh thang máy Sun Saphia Residence (phối cảnh minh họa) | tiện ích',
		),
	);
}

function hh_anh_bs_1226_merge( $cur, $lines ) {
	$cur = (string) $cur;
	$add = array_filter( $lines, static fn( $l ) => false === strpos( $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$map = hh_anh_bs_1226_map();
		foreach ( $projects as $i => $p ) {
			$slug = $p['slug'] ?? '';
			if ( isset( $map[ $slug ] ) ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = hh_anh_bs_1226_merge( $p['meta']['hh_p_image_links'] ?? '', $map[ $slug ] );
			}
		}
		return $projects;
	},
	99
);

function hh_anh_bs_1226_apply() {
	if ( get_option( 'hh_anh_bs_1226' ) ) {
		return;
	}
	$ids = array();
	foreach ( hh_anh_bs_1226_map() as $slug => $lines ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$new   = hh_anh_bs_1226_merge( $links, $lines );
		if ( $new !== $links ) {
			update_post_meta( $p->ID, 'hh_p_image_links', $new );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
			$ids[] = $p->ID;
		}
	}
	update_option( 'hh_anh_bs_1226', 1, false );
	if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( $ids, 'ảnh bổ sung 12/2026' );
	}
}
add_action( 'init', 'hh_anh_bs_1226_apply', 99 );
