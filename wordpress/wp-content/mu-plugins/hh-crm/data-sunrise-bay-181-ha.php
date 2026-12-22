<?php
/**
 * The Sunrise Bay (Đa Phước): đổi chữ "170,7 ha" còn sót trong các ô đã lưu trên web sang 181,5 ha
 * theo điều chỉnh chủ trương 21/12/2026 (anh Hiệp duyệt "đăng" 22/12/2026). Chạy 1 lần.
 * Chạy trong lượt nhập dữ liệu (hh_su_after, cron) – không chạy lúc tải trang để không làm hỏng lần kiểm tra su-ping.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'hh_su_after',
	static function () {
		if ( get_option( 'hh_sunrise_bay_181' ) ) {
			return;
		}
		$p = get_page_by_path( 'the-sunrise-bay-da-phuoc', OBJECT, 'du-an' );
		if ( ! $p ) {
			update_option( 'hh_sunrise_bay_181', 'khong-thay', false );
			return;
		}
		$thay = array(
			'ở cửa sông Hàn: khoảng 170,7 ha, khoảng 4.481'  => 'ở cửa sông Hàn: khoảng 181,5 ha (điều chỉnh 21/12/2026), khoảng 4.481',
			'ở cửa sông Hàn, khoảng 170,7 ha, khoảng 4.481'  => 'ở cửa sông Hàn, khoảng 181,5 ha sau điều chỉnh 21/12/2026, khoảng 4.481',
			'Quy mô khoảng 170,7 ha, khoảng 4.481'           => 'Quy mô khoảng 181,5 ha (điều chỉnh 21/12/2026), khoảng 4.481',
		);
		wp_update_post(
			array(
				'ID'           => $p->ID,
				'post_excerpt' => strtr( $p->post_excerpt, $thay ),
			)
		);
		foreach ( array( 'hh_p_highlights', 'hh_p_faq', 'rank_math_description', 'rank_math_facebook_description', 'rank_math_twitter_description', 'hh_seo_desc' ) as $k ) {
			$v = get_post_meta( $p->ID, $k, true );
			if ( is_string( $v ) && '' !== $v && strtr( $v, $thay ) !== $v ) {
				update_post_meta( $p->ID, $k, strtr( $v, $thay ) );
			}
		}
		clean_post_cache( $p->ID );
		if ( function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( array( $p->ID ) );
		}
		update_option( 'hh_sunrise_bay_181', 1, false );
	},
	30
);
