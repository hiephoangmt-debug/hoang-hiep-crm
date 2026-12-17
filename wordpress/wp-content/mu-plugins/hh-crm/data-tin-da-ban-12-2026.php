<?php
/**
 * Đánh dấu tin rao đã bán (anh Hiệp báo). Chạy 1 lần mỗi danh sách: đặt Tình trạng = Đã giao dịch
 * (tin vẫn mở được, tự ẩn khỏi danh sách đang bán) và xoá bộ đệm trang.
 * 17/12/2026: tòa căn hộ – khách sạn 37 phòng Dương Đình Nghệ, Sơn Trà.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		$ds = array( 'ban-toa-khach-san-can-ho-duong-dinh-nghe-son-tra-37-phong-gan-bien-my-khe' );
		if ( get_option( 'hh_da_ban_1712' ) ) {
			return;
		}
		foreach ( $ds as $slug ) {
			$p = get_page_by_path( $slug, OBJECT, 'bat-dong-san' );
			if ( $p ) {
				update_post_meta( $p->ID, 'hh_status', 'da-giao-dich' );
				clean_post_cache( $p->ID );
				if ( function_exists( 'hh_cache_purge_ids' ) ) {
					hh_cache_purge_ids( array( $p->ID ) );
				}
			}
		}
		update_option( 'hh_da_ban_1712', 1, false );
	},
	99
);
