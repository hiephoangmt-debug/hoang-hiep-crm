<?php
/**
 * Penthouse Cora Tower và Penthouse S-Light Tower: chiết khấu thanh toán sớm (TTS) tháng 01/2027 – anh Hiệp xác nhận 27/12/2026
 * mức chung của tòa áp dụng cho penthouse. Cora: TTS 95% chiết khấu 6,5%. S-Light: TTS 95% 8,5%, TTS 70% 2%. Hạn 25/01/2027.
 * Nội dung trên web có thể khác bản gốc (kses), nên sửa một lần trực tiếp vào bài và meta đang có; dataset cũng đổi theo để lần nhập sau đúng.
 * Anh Hiệp duyệt "đăng" 27/12/2026.
 */

defined( 'ABSPATH' ) || exit;

/** Các chỗ cần thay: slug => [ content => [cũ => mới], meta => [key => [cũ => mới]], faq_add => dòng FAQ ]. */
function hh_penthouse_ck_01_2027() {
	return array(
		'penthouse-cora-tower'    => array(
			'content' => array(
				'<li><strong>Không vay:</strong> có chiết khấu thêm theo chính sách từng đợt.</li>' =>
					'<li><strong>Không vay, thanh toán sớm:</strong> chính sách tháng 01/2027 chiết khấu 6,5% khi thanh toán sớm 95%, áp dụng đến hết 25/01/2027.</li>',
			),
			'meta'    => array(
				'hh_p_policy' => array( 'Không vay: chiết khấu thêm theo chính sách từng đợt' => 'Thanh toán sớm 95%: chiết khấu 6,5% (CSBH 01/2027, đến 25/01/2027)' ),
			),
			'faq_add' => 'Penthouse Cora Tower có chiết khấu thanh toán sớm không? | Có. Chính sách tháng 01/2027: thanh toán sớm 95% được chiết khấu 6,5%, áp dụng đến hết 25/01/2027.',
		),
		'penthouse-s-light-tower' => array(
			'content' => array(
				'Mức chiết khấu thanh toán sớm thay đổi theo tháng, chi tiết tại' =>
					'Chính sách tháng 01/2027: thanh toán sớm 95% được chiết khấu 8,5%, thanh toán sớm 70% được chiết khấu 2%, áp dụng đến hết 25/01/2027. Mức chiết khấu thay đổi theo tháng, chi tiết tại',
			),
			'meta'    => array(
				'hh_p_policy' => array( 'Thanh toán đủ 70% là nhận nhà' => "Thanh toán đủ 70% là nhận nhà\nThanh toán sớm 70%: chiết khấu 2%; thanh toán sớm 95%: chiết khấu 8,5% (CSBH 01/2027, đến 25/01/2027)" ),
			),
			// Web đang thiếu mục "Chính sách và thanh toán": chèn mục này trước phần so sánh nếu chưa có.
			'insert'  => array(
				'before' => '<h2>So sánh penthouse S-Light Tower với Spana và Cora</h2>',
				'html'   => "<h2>Chính sách và thanh toán penthouse S-Light Tower</h2>\n<p>Penthouse S-Light Tower áp dụng chính sách bán hàng 01/SL: đặt cọc 300 triệu, vay tối đa 70% có hỗ trợ lãi suất 24 tháng, thanh toán đủ 70% là nhận nhà (Sun Early Key). Chính sách tháng 01/2027: thanh toán sớm 95% được chiết khấu 8,5%, thanh toán sớm 70% được chiết khấu 2%, áp dụng đến hết 25/01/2027. Mức chiết khấu thay đổi theo tháng, chi tiết tại <a href=\"/chinh-sach-ban-hang-s-light-tower-thang-11-2026/\">chính sách bán hàng S-Light Tower</a>.</p>\n\n",
			),
			'faq_add' => 'Penthouse S-Light Tower có chiết khấu thanh toán sớm không? | Có. Chính sách tháng 01/2027: thanh toán sớm 95% được chiết khấu 8,5%, thanh toán sớm 70% được chiết khấu 2%, áp dụng đến hết 25/01/2027.',
		),
	);
}

/** Thay chuỗi một lần (không thay lại nếu chuỗi mới đã có). */
function hh_penthouse_ck_swap( $text, $pairs ) {
	foreach ( $pairs as $old => $new ) {
		if ( false === strpos( $text, $new ) ) {
			$text = str_replace( $old, $new, $text );
		}
	}
	return $text;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$all = hh_penthouse_ck_01_2027();
		foreach ( $projects as $i => $p ) {
			$c = $all[ $p['slug'] ?? '' ] ?? null;
			if ( ! $c ) {
				continue;
			}
			$projects[ $i ]['content'] = hh_penthouse_ck_swap( (string) ( $p['content'] ?? '' ), $c['content'] );
			foreach ( $c['meta'] as $key => $pairs ) {
				$projects[ $i ]['meta'][ $key ] = hh_penthouse_ck_swap( (string) ( $p['meta'][ $key ] ?? '' ), $pairs );
			}
			$faq = (string) ( $p['meta']['hh_p_faq'] ?? '' );
			if ( false === strpos( $faq, $c['faq_add'] ) ) {
				$projects[ $i ]['meta']['hh_p_faq'] = trim( $faq . "\n" . $c['faq_add'] );
			}
		}
		return $projects;
	},
	53
);

// Sửa một lần trên web: bài và meta đang có.
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_penthouse_ck_01_2027_apply' ) ) {
			return;
		}
		foreach ( hh_penthouse_ck_01_2027() as $slug => $c ) {
			$post = get_page_by_path( $slug, OBJECT, 'du-an' );
			if ( ! $post ) {
				continue;
			}
			$content = hh_penthouse_ck_swap( (string) $post->post_content, $c['content'] );
			if ( ! empty( $c['insert'] ) && false === strpos( $content, '01/2027' ) && false !== strpos( $content, $c['insert']['before'] ) ) {
				$content = str_replace( $c['insert']['before'], $c['insert']['html'] . $c['insert']['before'], $content );
			}
			if ( $content !== $post->post_content ) {
				wp_update_post( array( 'ID' => $post->ID, 'post_content' => $content ) );
			}
			foreach ( $c['meta'] as $key => $pairs ) {
				$cur = (string) get_post_meta( $post->ID, $key, true );
				$new = hh_penthouse_ck_swap( $cur, $pairs );
				if ( $new !== $cur ) {
					update_post_meta( $post->ID, $key, $new );
				}
			}
			$faq = (string) get_post_meta( $post->ID, 'hh_p_faq', true );
			if ( '' !== $faq && false === strpos( $faq, $c['faq_add'] ) ) {
				update_post_meta( $post->ID, 'hh_p_faq', trim( $faq . "\n" . $c['faq_add'] ) );
			}
			update_post_meta( $post->ID, '_hh_data_touched', time() );
			if ( function_exists( 'hh_cache_purge_ids' ) ) {
				hh_cache_purge_ids( array( $post->ID ), 'chiết khấu penthouse 01/2027' );
			}
		}
		update_option( 'hh_penthouse_ck_01_2027_apply', 1, false );
	},
	125
);

// 27/12 tối: lần sửa đầu chưa chèn được (trang con, get_page_by_path không thấy) mục "Chính sách và thanh toán" vào trang S-Light. Chèn lại một lần, chỉ khi trang chưa có mục này.
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_penthouse_ck_01_2027_insert_v3' ) ) {
			return;
		}
		$c    = hh_penthouse_ck_01_2027()['penthouse-s-light-tower']['insert'];
		// Trang con của S-Light Tower: get_page_by_path cần cả đường dẫn cha, nên tìm theo slug.
		$found = get_posts( array( 'post_type' => 'du-an', 'name' => 'penthouse-s-light-tower', 'post_status' => 'any', 'numberposts' => 1 ) );
		$post  = $found ? $found[0] : null;
		if ( $post ) {
			$content = (string) $post->post_content;
			if ( false === strpos( $content, 'Chính sách và thanh toán penthouse S-Light Tower' ) ) {
				$pos = strpos( $content, 'So sánh penthouse S-Light Tower với Spana và Cora' );
				$h2  = false === $pos ? false : strrpos( substr( $content, 0, $pos ), '<h2' );
				if ( false !== $h2 ) {
					$content = substr( $content, 0, $h2 ) . $c['html'] . substr( $content, $h2 );
					wp_update_post( array( 'ID' => $post->ID, 'post_content' => $content ) );
					if ( function_exists( 'hh_cache_purge_ids' ) ) {
						hh_cache_purge_ids( array( $post->ID ), 'chiết khấu penthouse S-Light 01/2027' );
					}
				}
			}
		}
		update_option( 'hh_penthouse_ck_01_2027_insert_v3', 1, false );
	},
	130
);

// Khối "Chính sách bán hàng" hiện số % cuối dòng: đổi thứ tự để số to là 8,5% (thanh toán sớm 95%).
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_penthouse_ck_01_2027_sl_line' ) ) {
			return;
		}
		$found = get_posts( array( 'post_type' => 'du-an', 'name' => 'penthouse-s-light-tower', 'post_status' => 'any', 'numberposts' => 1 ) );
		if ( $found ) {
			$id  = $found[0]->ID;
			$cur = (string) get_post_meta( $id, 'hh_p_policy', true );
			$new = str_replace( 'Thanh toán sớm 95%: chiết khấu 8,5%; 70%: 2% (CSBH 01/2027, đến 25/01/2027)', 'Thanh toán sớm 70%: chiết khấu 2%; thanh toán sớm 95%: chiết khấu 8,5% (CSBH 01/2027, đến 25/01/2027)', $cur );
			if ( $new !== $cur ) {
				update_post_meta( $id, 'hh_p_policy', $new );
				if ( function_exists( 'hh_cache_purge_ids' ) ) {
					hh_cache_purge_ids( array( $id ), 'chiết khấu penthouse S-Light 01/2027' );
				}
			}
		}
		update_option( 'hh_penthouse_ck_01_2027_sl_line', 1, false );
	},
	131
);
