<?php
/**
 * Penthouse Spana Tower: thêm 1 ảnh "không gian trần cao 7 m" từ poster Sun Property anh Hiệp gửi 28/12/2026
 * (đã cắt bỏ logo và chữ quảng cáo). Không ghi "ảnh thực tế": công trường 16/12/2026 mới lên khoảng tầng 17, penthouse ở tầng 22.
 * NHÁP: chưa require trong hh-crm.php / packaging cho tới khi anh Hiệp trả lời "đăng".
 */

defined( 'ABSPATH' ) || exit;

function hh_penthouse_spana_tran7m_line() {
	return 'plugin:img/spana-tower/penthouse-spana-tower-khong-gian-tran-7m.jpg | Penthouse Spana Tower – không gian trần cao 7 m, cửa kính nhìn sông Cẩm Lệ và cầu Hòa Xuân (hình ảnh Sun Property công bố) | thư viện | Trần cao 7 m';
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'penthouse-spana-tower' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$cur = (string) ( $p['meta']['hh_p_image_links'] ?? '' );
			if ( false === strpos( $cur, 'khong-gian-tran-7m' ) ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = trim( $cur . "\n" . hh_penthouse_spana_tran7m_line() );
			}
		}
		return $projects;
	},
	62
);

// Ghi một lần vào danh sách ảnh đang có trên web, rồi xếp hàng tải ảnh.
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_penthouse_spana_tran7m' ) ) {
			return;
		}
		$found = get_posts( array( 'post_type' => 'du-an', 'name' => 'penthouse-spana-tower', 'post_status' => 'any', 'numberposts' => 1 ) );
		if ( $found ) {
			$id  = $found[0]->ID;
			$cur = (string) get_post_meta( $id, 'hh_p_image_links', true );
			if ( false === strpos( $cur, 'khong-gian-tran-7m' ) ) {
				update_post_meta( $id, 'hh_p_image_links', trim( $cur . "\n" . hh_penthouse_spana_tran7m_line() ) );
				if ( function_exists( 'hh_img_links_queue' ) ) {
					hh_img_links_queue( $id );
				}
				if ( function_exists( 'hh_cache_purge_ids' ) ) {
					hh_cache_purge_ids( array( $id ), 'ảnh trần 7 m penthouse Spana' );
				}
			}
		}
		update_option( 'hh_penthouse_spana_tran7m', 1, false );
	},
	133
);
