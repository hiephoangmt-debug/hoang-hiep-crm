<?php
/**
 * Thay ảnh bìa chữ tự vẽ (img/du-an-bia/{slug}.jpg, xem anh-dai-dien-du-an.php) bằng ảnh dự án thật (18/12/2026, anh Hiệp:
 * "thay hình chính đại diện"). Dự án nào đã có ảnh trong Tổng thể / Thư viện ảnh / Ảnh tiện ích thì lấy ảnh ngang đầu tiên
 * (ưu tiên Tổng thể → Thư viện → Tiện ích; không lấy layout, mặt bằng, ảnh tiến độ). Dự án chưa có ảnh thật giữ ảnh bìa.
 */

defined( 'ABSPATH' ) || exit;

/** Ảnh đại diện hiện tại có phải ảnh bìa chữ tự vẽ không. */
function hh_thumb_is_bia( $post_id ) {
	$tid = (int) get_post_thumbnail_id( $post_id );
	if ( ! $tid ) {
		return false;
	}
	return 0 === strpos( (string) get_post_meta( $tid, '_hh_img_src', true ), 'plugin:img/du-an-bia/' );
}

/** Chọn ảnh thật thay ảnh bìa: ảnh ngang đầu tiên trong Tổng thể → Thư viện → Tiện ích. */
function hh_thumb_pick_real( $post_id ) {
	$first = 0;
	foreach ( array( 'hh_p_masterplan_img', 'hh_p_gallery', 'hh_p_amenities_img' ) as $key ) {
		foreach ( array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, $key, true ) ) ) ) as $id ) {
			if ( 'attachment' !== get_post_type( $id ) || 0 === strpos( (string) get_post_meta( $id, '_hh_img_src', true ), 'plugin:img/du-an-bia/' ) ) {
				continue;
			}
			$m = wp_get_attachment_metadata( $id );
			$w = (int) ( $m['width'] ?? 0 );
			$h = (int) ( $m['height'] ?? 0 );
			if ( $w >= 800 && $w > $h ) {
				return $id;
			}
			$first = $first ?: $id;
		}
	}
	return $first;
}

add_action(
	'init',
	static function () {
		if ( get_option( 'hh_thay_bia_1812' ) ) {
			return;
		}
		$ids  = get_posts( array( 'post_type' => 'du-an', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) );
		$done = array();
		foreach ( $ids as $pid ) {
			if ( ! hh_thumb_is_bia( $pid ) ) {
				continue;
			}
			$real = hh_thumb_pick_real( $pid );
			if ( $real ) {
				set_post_thumbnail( $pid, $real );
				$done[] = (int) $pid;
			}
		}
		update_option( 'hh_thay_bia_1812', count( $done ), false );
		if ( $done && function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( $done, 'thay ảnh bìa chữ bằng ảnh dự án' );
		}
	},
	140
);
