<?php
/**
 * Từ khoá liên quan + chẩn đoán chuẩn Rank Math cho bài viết (anh Hiệp 30/11/2026: "các bài viết trong Rank Math bị lỗi nhiều
 * không được chuẩn SEO, thêm nhiều từ khoá liên quan trong mục từ khoá").
 *  - Ô từ khoá Rank Math của mọi bài: giữ nguyên từ khoá chính và các từ khoá đang có, nối thêm từ khoá liên quan cho đủ 5
 *    (giới hạn bản Rank Math miễn phí). Chỉ nhận từ khoá có thật trong tiêu đề / nội dung bài; không lấy "giá …", "bảng giá …"
 *    (để trang dự án giữ các từ khoá đó, bài viết không tranh với trang dự án).
 *  - hh_seo_audit(): đếm lỗi kiểu Rank Math trên toàn bộ bài đã đăng (gọi từ xa qua self-update ?seo=1).
 */

defined( 'ABSPATH' ) || exit;

const HH_SEO_KW_V   = 4; // 4 (1/12/2026): mật độ ≤ 2,4% (chính + phụ); từ khoá chỉ định cho vài bài mật độ thấp / trùng từ khoá chính.
const HH_SEO_KW_MAX = 5;

/**
 * Từ khoá chỉ định theo bài (1/12/2026): 'from' + 'main' = đổi từ khoá chính trùng bài khác (chỉ khi ô đang đúng 'from');
 * 'extra' = từ khoá phụ ưu tiên (cụm có thật, lặp nhiều trong bài) để mật độ đạt 1 – 2,4%.
 */
function hh_seo_kw_force() {
	return array(
		'gia-nha-dat-da-nang-tuan-5-11-10-2026'        => array( 'extra' => array( 'giá rao', 'giá căn hộ', 'đất nền' ) ),
		'du-an-nguoi-nuoc-ngoai-duoc-mua-da-nang-2026' => array( 'extra' => array( 'người nước ngoài' ) ),
		'da-nang-de-xuat-7-du-an-cap-bach-2026-2030'   => array( 'extra' => array( 'cơ chế đặc thù', 'cao tốc nội thị' ) ),
		'hai-minh-tower-truong-sa-thoi-han-dat-50-nam' => array( 'extra' => array( 'thời hạn sử dụng đất' ) ),
		'thi-truong-bat-dong-san-da-nang-2026'         => array( 'from' => 'thị trường bất động sản Đà Nẵng', 'main' => 'thị trường bất động sản Đà Nẵng 2026' ),
		'thi-truong-bat-dong-san-da-nang-quy-3-2026'   => array( 'from' => 'thị trường bất động sản Đà Nẵng', 'main' => 'thị trường bất động sản Đà Nẵng quý 3', 'extra' => array( 'quý 3/2026' ) ),
	);
}

/** Từ khoá liên quan cho 1 bài (đã gồm các từ khoá đang có, từ khoá chính đứng đầu). */
function hh_seo_kw_expand_list( $post ) {
	$cur  = array_values( array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $post->ID, 'rank_math_focus_keyword', true ) ) ) ) );
	if ( ! $cur ) {
		return $cur;
	}
	// Rank Math cộng cả từ khoá phụ vào mật độ ("Focus Keyword and combinations"): giữ tổng ≤ 2,4% số từ.
	$body  = trim( preg_replace( '/\s+/u', ' ', hh_seo_lc( $post->post_content ) ) );
	$nword = '' === $body ? 0 : count( preg_split( '/\s+/u', $body ) );
	$cap   = 0.024 * $nword;
	$occ   = mb_substr_count( $body, mb_strtolower( $cur[0] ) );
	$force = hh_seo_kw_force()[ $post->post_name ] ?? array();
	if ( ! empty( $force['main'] ) && mb_strtolower( $cur[0] ) === mb_strtolower( $force['from'] ) ) {
		$cur[0] = $force['main'];
		$occ    = mb_substr_count( $body, mb_strtolower( $cur[0] ) );
	}
	$prev  = array_merge( (array) ( $force['extra'] ?? array() ), array_slice( $cur, 1 ) );
	$cur   = array( $cur[0] );
	$hay  = hh_seo_lc( $post->post_title . ' ' . $post->post_content . ( 'du-an' === $post->post_type && function_exists( 'hh_rm_project_text' ) ? ' ' . hh_rm_project_text( $post->ID ) : '' ) );
	$have = array_map( 'mb_strtolower', $cur );
	$cand = array();
	foreach ( (array) wp_get_post_tags( $post->ID, array( 'fields' => 'names' ) ) as $t ) {
		$cand[] = $t;
	}
	$proj = (int) get_post_meta( $post->ID, 'hh_post_project', true );
	if ( $proj && function_exists( 'hh_seo_project_short_name' ) ) {
		$name = hh_seo_project_short_name( $proj );
		if ( '' !== $name ) {
			$cand[] = $name;
			$cand[] = preg_match( '/Đà Nẵng$/u', $name ) ? $name : $name . ' Đà Nẵng';
		}
	}
	$main = $cur[0];
	if ( false !== mb_stripos( $main, 'Đà Nẵng' ) ) {
		$cand[] = trim( preg_replace( '/\s*Đà Nẵng\s*/u', ' ', $main ) );
	} else {
		$cand[] = $main . ' Đà Nẵng';
	}
	// Thực thể trong từ khoá chính (bỏ phần ý định: "mua", "chính sách bán hàng", "cho thuê"…) → "{thực thể}", "căn hộ {thực thể}", "dự án {thực thể}".
	$ent = trim( preg_replace( '/^(có nên mua|kinh nghiệm mua|chính sách bán hàng|bảng giá|giá bán|giá|mua|bán|cho thuê|thuê|mặt bằng|tiến độ|pháp lý|nội thất|review|đánh giá|đầu tư|tiện ích|vị trí|chủ đầu tư|căn hộ|dự án)\s+/iu', '', $main ) );
	$ent = trim( preg_replace( '/\s+(tháng\s+\d+.*|\d{4}.*|có nên.*|ở đâu.*|bao nhiêu.*)$/iu', '', $ent ) );
	if ( '' !== $ent && mb_strtolower( $ent ) !== mb_strtolower( $main ) && preg_match( '/\p{Lu}/u', $ent ) ) {
		array_push( $cand, $ent, 'căn hộ ' . $ent, 'dự án ' . $ent, 'mặt bằng ' . $ent, 'tiến độ ' . $ent );
	}
	if ( $proj && ! empty( $name ) ) {
		array_push( $cand, 'căn hộ ' . $name, 'dự án ' . $name, 'chính sách bán hàng ' . $name, 'mặt bằng ' . $name );
	}
	if ( 'du-an' === $post->post_type ) {
		$pn = trim( preg_replace( '/\s+(Đà Nẵng|Hội An|Quảng Nam)$/u', '', preg_replace( '/\s*\([^)]*\)/u', '', html_entity_decode( $post->post_title, ENT_QUOTES, 'UTF-8' ) ) ) );
		array_push( $cand, $pn . ' Đà Nẵng', 'căn hộ ' . $pn, 'dự án ' . $pn, 'mặt bằng ' . $pn, 'chính sách bán hàng ' . $pn, 'chủ đầu tư ' . $pn, 'tiến độ ' . $pn );
	}
	// Cụm tìm kiếm phổ biến – chỉ nhận khi bài thật sự có cụm đó.
	array_push( $cand, 'căn hộ ven biển Đà Nẵng', 'căn hộ ven sông Hàn', 'căn hộ Sun Group Đà Nẵng', 'cho thuê căn hộ Đà Nẵng', 'đất nền Đà Nẵng', 'nhà phố Đà Nẵng', 'biệt thự Đà Nẵng', 'căn hộ Đà Nẵng', 'bất động sản Đà Nẵng', 'nhà đất Đà Nẵng', 'quy hoạch Đà Nẵng', 'hạ tầng Đà Nẵng' );
	foreach ( 'post' === $post->post_type ? wp_get_post_categories( $post->ID, array( 'fields' => 'names' ) ) : array() as $c ) {
		if ( 'Uncategorized' !== $c && 'Chưa phân loại' !== $c ) {
			$cand[] = false !== mb_stripos( $c, 'Đà Nẵng' ) ? $c : $c . ' Đà Nẵng';
		}
	}
	foreach ( array_merge( $prev, $cand ) as $i => $c ) {
		$c  = trim( preg_replace( '/\s+/u', ' ', str_replace( ',', ' ', (string) $c ) ) );
		$lc = mb_strtolower( $c );
		$old = $i < count( $prev );
		if ( mb_strlen( $c ) < 3 || in_array( $lc, $have, true ) || ( ! $old && preg_match( '/^(bảng )?giá\s/u', $lc ) ) || ( ! $old && false === mb_strpos( $hay, $lc ) ) ) {
			continue;
		}
		$n = mb_substr_count( $body, $lc );
		if ( $nword && $occ + $n > $cap ) {
			continue; // Thêm cụm này làm mật độ vượt 2,4% → bỏ.
		}
		$occ   += $n;
		$cur[]  = $c;
		$have[] = $lc;
		if ( count( $cur ) >= HH_SEO_KW_MAX ) {
			break;
		}
	}
	return $cur;
}

/** Nối từ khoá liên quan vào ô Rank Math của 1 bài. Trả về số từ khoá đã thêm. */
function hh_seo_kw_expand( $id ) {
	$post = get_post( $id );
	if ( ! $post || ! in_array( $post->post_type, array( 'post', 'du-an' ), true ) ) {
		return 0;
	}
	$old  = (string) get_post_meta( $id, 'rank_math_focus_keyword', true );
	$list = hh_seo_kw_expand_list( $post );
	$new  = implode( ',', $list );
	$add  = 0;
	if ( '' !== $old && $new !== $old ) {
		$add = count( $list ) - count( array_filter( array_map( 'trim', explode( ',', $old ) ) ) );
		$GLOBALS['hh_seo_kw_writing'] = true;
		update_post_meta( $id, 'rank_math_focus_keyword', $new );
		unset( $GLOBALS['hh_seo_kw_writing'] );
		// Ô do web điền: nếu ô cũ là do web tự điền thì bản mới cũng coi là web tự điền (lần nhập dữ liệu sau vẫn được thay).
		$auto = (array) get_post_meta( $id, '_hh_news_meta_hash', true );
		if ( isset( $auto['rank_math_focus_keyword'] ) && md5( $old ) === $auto['rank_math_focus_keyword'] && function_exists( 'hh_seo_mark_auto' ) ) {
			hh_seo_mark_auto( $id, 'rank_math_focus_keyword', $new );
		}
	}
	update_post_meta( $id, '_hh_seo_kw_v', HH_SEO_KW_V );
	return max( 0, $add );
}

// Ô từ khoá bị đổi (nhập dữ liệu, anh sửa tay) → xét lại lần sau.
add_action(
	'updated_post_meta',
	static function ( $mid, $id, $key ) {
		if ( 'rank_math_focus_keyword' === $key && empty( $GLOBALS['hh_seo_kw_writing'] ) ) {
			delete_post_meta( $id, '_hh_seo_kw_v' );
		}
	},
	10,
	3
);

/** Chạy dần cho các bài chưa xử lý. */
function hh_seo_kw_run( $seconds = 10 ) {
	if ( get_transient( 'hh_seo_kw_lock' ) ) {
		return;
	}
	set_transient( 'hh_seo_kw_lock', 1, 60 );
	$ids   = get_posts(
		array(
			'post_type'      => array( 'post', 'du-an' ),
			'post_status'    => array( 'publish', 'future' ),
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'OR',
				array( 'key' => '_hh_seo_kw_v', 'compare' => 'NOT EXISTS' ),
				array( 'key' => '_hh_seo_kw_v', 'value' => HH_SEO_KW_V, 'compare' => '<', 'type' => 'NUMERIC' ),
			),
		)
	);
	$start = microtime( true );
	$added = (int) get_option( 'hh_seo_kw_added', 0 );
	foreach ( $ids as $id ) {
		if ( microtime( true ) - $start > $seconds ) {
			break;
		}
		$added += hh_seo_kw_expand( $id );
	}
	update_option( 'hh_seo_kw_added', $added, false );
	delete_transient( 'hh_seo_kw_lock' );
	if ( count( $ids ) >= 100 || microtime( true ) - $start > $seconds ) {
		wp_schedule_single_event( time() + 90, 'hh_seo_kw_cron' );
	}
}
add_action( 'hh_seo_kw_cron', static fn() => hh_seo_kw_run( 20 ) );
add_action(
	'admin_init',
	static function () {
		if ( wp_doing_ajax() || ! current_user_can( 'edit_posts' ) || get_option( 'hh_seo_kw_pass' ) === HH_CRM_VERSION ) {
			return;
		}
		hh_seo_kw_run( 6 );
		if ( ! wp_next_scheduled( 'hh_seo_kw_cron' ) ) {
			update_option( 'hh_seo_kw_pass', HH_CRM_VERSION, false );
		}
	},
	46
);
// Lên bản mới (cập nhật tự động không qua trang quản trị): hẹn chạy luôn.
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_seo_kw_sched' ) !== HH_CRM_VERSION ) {
			update_option( 'hh_seo_kw_sched', HH_CRM_VERSION, false );
			update_option( 'hh_seo_fix_pass', '', false );
			if ( ! wp_next_scheduled( 'hh_seo_kw_cron' ) ) {
				wp_schedule_single_event( time() + 30, 'hh_seo_kw_cron' );
			}
			if ( ! wp_next_scheduled( 'hh_seo_post_fix_cron' ) ) {
				wp_schedule_single_event( time() + 45, 'hh_seo_post_fix_cron' );
			}
		}
	}
);
add_action(
	'transition_post_status',
	static function ( $new, $old, $post ) {
		if ( 'publish' === $new && 'post' === $post->post_type && ! wp_next_scheduled( 'hh_seo_kw_cron' ) ) {
			wp_schedule_single_event( time() + 90, 'hh_seo_kw_cron' );
		}
	},
	10,
	3
);

/** Chẩn đoán kiểu Rank Math trên toàn bộ bài đã đăng (chỉ dữ liệu công khai: slug, từ khoá, lỗi). */
function hh_seo_audit( $all = false ) {
	$ids   = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true ) );
	$home  = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$count = array();
	$rows  = array();
	$mains = array();
	$low   = 0;
	$nokw  = 0;
	$kwn   = array();
	foreach ( $ids as $id ) {
		$kws = array_values( array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $id, 'rank_math_focus_keyword', true ) ) ) ) );
		$kwn[ min( 5, count( $kws ) ) ] = ( $kwn[ min( 5, count( $kws ) ) ] ?? 0 ) + 1;
		if ( $kws ) {
			$mains[ mb_strtolower( $kws[0] ) ][] = $id;
		}
	}
	foreach ( $ids as $id ) {
		$p   = get_post( $id );
		$kws = array_values( array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $id, 'rank_math_focus_keyword', true ) ) ) ) );
		$sc  = get_post_meta( $id, 'rank_math_seo_score', true );
		if ( '' !== $sc && (int) $sc < 50 ) {
			++$low;
		}
		if ( ! $kws ) {
			++$nokw;
			$count['khong_tu_khoa'] = ( $count['khong_tu_khoa'] ?? 0 ) + 1;
			continue;
		}
		$kw    = mb_strtolower( $kws[0] );
		$title = (string) get_post_meta( $id, 'rank_math_title', true );
		$title = '' !== $title ? str_replace( array( '%sep%', '%sitename%', '%title%' ), array( '-', '', $p->post_title ), $title ) : $p->post_title;
		$desc  = (string) get_post_meta( $id, 'rank_math_description', true );
		$desc  = '' !== $desc ? $desc : $p->post_excerpt;
		$html  = (string) $p->post_content;
		$text  = trim( preg_replace( '/\s+/u', ' ', hh_seo_lc( $html ) ) );
		$words = '' === $text ? 0 : count( preg_split( '/\s+/u', $text ) );
		$e     = array();
		if ( ! hh_seo_has( $title, $kw ) ) {
			$e[] = 'tieu_de_thieu_tu_khoa';
		} elseif ( 0 !== mb_strpos( hh_seo_lc( $title ), $kw ) ) {
			$e[] = 'tieu_de_khong_bat_dau_bang_tu_khoa';
		}
		if ( ! hh_seo_has( $desc, $kw ) ) {
			$e[] = 'mo_ta_thieu_tu_khoa';
		}
		if ( false === strpos( $p->post_name, sanitize_title( $kw ) ) ) {
			$e[] = 'url_thieu_tu_khoa';
		}
		if ( false === mb_strpos( mb_substr( $text, 0, max( 120, (int) ( mb_strlen( $text ) * 0.1 ) ) ), $kw ) ) {
			$e[] = '10pt_dau_thieu_tu_khoa';
		}
		$sub = false;
		if ( preg_match_all( '/<h[23][^>]*>(.*?)<\/h[23]>/isu', $html, $hm ) ) {
			foreach ( $hm[1] as $h ) {
				$sub = $sub || hh_seo_has( $h, $kw );
			}
		}
		if ( ! $sub ) {
			$e[] = 'tieu_de_phu_thieu_tu_khoa';
		}
		$alt = false;
		if ( preg_match_all( '/<img\b[^>]*\balt="([^"]*)"/i', $html, $am ) ) {
			foreach ( $am[1] as $a ) {
				$alt = $alt || hh_seo_has( $a, $kw );
			}
		}
		$thumb = (int) get_post_thumbnail_id( $id ); // Rank Math tính cả alt ảnh đại diện.
		$alt   = $alt || ( $thumb && hh_seo_has( (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ), $kw ) );
		if ( ! $alt && false === strpos( $html, '<!--hh-img:' ) ) { // Ảnh chèn bằng hh-img: alt do web sinh lúc hiển thị.
			$e[] = 'anh_alt_thieu_tu_khoa';
		}
		if ( $words ) {
			$occ = 0;
			foreach ( $kws as $k ) { // Rank Math: "Focus Keyword and combinations" – cộng cả từ khoá phụ.
				$occ += mb_substr_count( $text, mb_strtolower( $k ) );
			}
			$den = 100 * $occ / $words; // Số lần xuất hiện / tổng số từ.
			if ( $den < 1 ) {
				$e[] = 'mat_do_thap';
			} elseif ( $den > 2.5 ) {
				$e[] = 'mat_do_cao';
			}
		}
		if ( $words < 600 ) {
			$e[] = 'duoi_600_tu';
		}
		$int = false;
		$ext = false;
		if ( preg_match_all( '/<a\s[^>]*href="([^"]+)"[^>]*>/i', $html, $lm, PREG_SET_ORDER ) ) {
			foreach ( $lm as $l ) {
				$h = (string) wp_parse_url( html_entity_decode( $l[1] ), PHP_URL_HOST );
				if ( '' === $h || $h === $home || 'www.' . $h === $home || $h === 'www.' . $home ) {
					$int = true;
				} elseif ( false === stripos( $l[0], 'nofollow' ) ) {
					$ext = true;
				}
			}
		}
		if ( ! $int && ! get_post_meta( $id, 'hh_post_project', true ) ) { // Bài gắn dự án: web tự chèn liên kết về trang dự án lúc hiển thị.
			$e[] = 'khong_lien_ket_noi_bo';
		}
		if ( ! $ext ) {
			$e[] = 'khong_lien_ket_ngoai_dofollow';
		}
		if ( ! preg_match( '/\d/u', $title ) ) {
			$e[] = 'tieu_de_khong_co_so';
		}
		if ( count( $mains[ $kw ] ?? array() ) > 1 ) {
			$e[] = 'tu_khoa_chinh_trung_bai_khac';
		}
		foreach ( $e as $k ) {
			$count[ $k ] = ( $count[ $k ] ?? 0 ) + 1;
		}
		$rows[] = array( 'slug' => $p->post_name, 'kw' => $kws[0], 'so_tu_khoa' => count( $kws ), 'tu' => $words, 'mat_do' => $words ? round( $den, 2 ) : 0, 'diem_rm' => '' === $sc ? null : (int) $sc, 'loi' => $e );
	}
	arsort( $count );
	usort( $rows, static fn( $a, $b ) => count( $b['loi'] ) <=> count( $a['loi'] ) ?: $a['tu'] <=> $b['tu'] );
	ksort( $kwn );
	return array(
		'v'               => HH_CRM_VERSION,
		'bai'             => count( $ids ),
		'loi'             => $count,
		'so_tu_khoa'      => $kwn,
		'diem_rm_duoi_50' => $low,
		'tu_khoa_da_them' => (int) get_option( 'hh_seo_kw_added', 0 ),
		'chua_xet_tu_khoa' => count( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true, 'meta_query' => array( array( 'key' => '_hh_seo_kw_v', 'compare' => 'NOT EXISTS' ) ) ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		'chua_sua_noi_dung' => count( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true, 'meta_query' => array( 'relation' => 'OR', array( 'key' => '_hh_seo_fix_v', 'compare' => 'NOT EXISTS' ), array( 'key' => '_hh_seo_fix_v', 'value' => defined( 'HH_SEO_POST_FIX_V' ) ? HH_SEO_POST_FIX_V : 0, 'compare' => '<', 'type' => 'NUMERIC' ) ) ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		'te_nhat'         => $all ? array_values( array_filter( $rows, static fn( $r ) => array_diff( $r['loi'], array( 'url_thieu_tu_khoa' ) ) ) ) : array_slice( $rows, 0, 30 ),
	);
}
