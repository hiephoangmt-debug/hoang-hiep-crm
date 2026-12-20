<?php
/**
 * Sửa giá tin rao theo bảng "Giá BĐS từ Zalo 17-20/12/2026" (anh Hiệp duyệt 20/12/2026).
 * HH46262 – Chuyển nhượng Studio Sun Cosmo Residence: 1,8 – 2,5 tỷ → 3,5 – 4,1 tỷ (tin chuyển nhượng 18–19/12/2026).
 * Chạy 1 lần: đổi giá, sửa chữ giá trong nội dung / mô tả / SEO, xoá bộ đệm trang.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		if ( get_option( 'hh_gia_zalo_2012' ) ) {
			return;
		}
		$p = get_post( 46262 );
		if ( ! $p || 'bat-dong-san' !== $p->post_type ) {
			update_option( 'hh_gia_zalo_2012', 'khong-thay', false );
			return;
		}
		$thay = array(
			'1,8 – 2,5 tỷ'            => '3,5 – 4,1 tỷ',
			'1,8 - 2,5 tỷ'            => '3,5 – 4,1 tỷ',
			'(10/2026)'               => '(12/2026)',
			'tin rao công khai tháng 10/2026' => 'tin rao công khai tháng 12/2026',
		);
		update_post_meta( $p->ID, 'hh_price', 3500 );
		update_post_meta( $p->ID, 'hh_price_max', 4100 );
		wp_update_post(
			array(
				'ID'           => $p->ID,
				'post_content' => strtr( $p->post_content, $thay ),
				'post_excerpt' => strtr( $p->post_excerpt, $thay ),
			)
		);
		foreach ( array( 'rank_math_title', 'rank_math_description', 'hh_seo_desc' ) as $k ) {
			$v = get_post_meta( $p->ID, $k, true );
			if ( is_string( $v ) && '' !== $v ) {
				update_post_meta( $p->ID, $k, strtr( $v, $thay ) );
			}
		}
		clean_post_cache( $p->ID );
		if ( function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( array( $p->ID ) );
		}
		update_option( 'hh_gia_zalo_2012', 1, false );
	},
	99
);
