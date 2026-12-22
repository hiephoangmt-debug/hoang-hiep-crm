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

add_action(
	'hh_su_after',
	static function () {
		if ( get_option( 'hh_sunrise_bay_181b' ) ) {
			return;
		}
		$p = get_page_by_path( 'the-sunrise-bay-da-phuoc', OBJECT, 'du-an' );
		if ( ! $p ) {
			update_option( 'hh_sunrise_bay_181b', 'khong-thay', false );
			return;
		}
		$legal = (string) get_post_meta( $p->ID, 'hh_p_legal', true );
		if ( '' !== $legal && false === strpos( $legal, 'Tin 21/12/2026' ) ) {
			$mark = '(thay Quyết định 1443/QĐ-UBND ngày 17/3/2017)';
			$line = "\nTin 21/12/2026: UBND TP tiếp tục chấp thuận điều chỉnh chủ trương đầu tư, diện tích lên khoảng 181,5 ha (cập nhật kết cấu kè vào phạm vi dự án)";
			$legal = false !== strpos( $legal, $mark ) ? str_replace( $mark, $mark . $line, $legal ) : $legal . $line;
			update_post_meta( $p->ID, 'hh_p_legal', $legal );
		}
		$prog = (string) get_post_meta( $p->ID, 'hh_p_progress', true );
		if ( '' !== $prog && false === strpos( $prog, '21/12/2026 |' ) ) {
			$line = '21/12/2026 | Chấp thuận điều chỉnh chủ trương: diện tích lên khoảng 181,5 ha (thêm phần kè)';
			$new  = preg_replace( '/^(12\/8\/2026 \|[^\n]*)$/m', '$1' . "\n" . $line, $prog, 1, $cnt );
			update_post_meta( $p->ID, 'hh_p_progress', $cnt ? $new : $prog . "\n" . $line );
		}
		clean_post_cache( $p->ID );
		if ( function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( array( $p->ID ) );
		}
		update_option( 'hh_sunrise_bay_181b', 1, false );
	},
	31
);

add_action(
	'hh_su_after',
	static function () {
		if ( get_option( 'hh_sunrise_bay_181c' ) ) {
			return;
		}
		$p = get_page_by_path( 'the-sunrise-bay-da-phuoc', OBJECT, 'du-an' );
		if ( $p ) {
			foreach ( array( 'hh_p_legal', 'hh_p_progress' ) as $k ) {
				$v = (string) get_post_meta( $p->ID, $k, true );
				if ( false !== strpos( $v, '\n' ) ) {
					update_post_meta( $p->ID, $k, str_replace( '\n', "\n", $v ) );
				}
			}
			clean_post_cache( $p->ID );
			if ( function_exists( 'hh_cache_purge_ids' ) ) {
				hh_cache_purge_ids( array( $p->ID ) );
			}
		}
		update_option( 'hh_sunrise_bay_181c', 1, false );
	},
	32
);

add_action(
	'hh_su_after',
	static function () {
		if ( get_option( 'hh_sunrise_bay_181d' ) ) {
			return;
		}
		$p = get_page_by_path( 'the-sunrise-bay-da-phuoc', OBJECT, 'du-an' );
		if ( $p ) {
			// Mỗi dòng pháp lý xuống hàng riêng (dữ liệu cũ bị dính liền: "…)Đang hoàn thiện…", "…)Chưa có thông báo…").
			$v = (string) get_post_meta( $p->ID, 'hh_p_legal', true );
			$n = preg_replace( '/\)\s*(Tin 21\/12\/2026|Đang hoàn thiện|Chưa có thông báo)/u', ")\n$1", $v );
			if ( is_string( $n ) && $n !== $v ) {
				update_post_meta( $p->ID, 'hh_p_legal', $n );
			}
			clean_post_cache( $p->ID );
			if ( function_exists( 'hh_cache_purge_ids' ) ) {
				hh_cache_purge_ids( array( $p->ID ) );
			}
		}
		update_option( 'hh_sunrise_bay_181d', 1, false );
	},
	33
);
