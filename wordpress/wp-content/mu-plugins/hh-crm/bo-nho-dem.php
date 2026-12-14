<?php
/**
 * Bộ nhớ đệm LiteSpeed: xoá đúng trang vừa đổi thay vì xoá toàn bộ, rồi tạo lại bản đệm ngay.
 *
 * - hh_cache_collect_start() / hh_cache_collect_stop(): gom ID bài / dự án có dữ liệu thật sự đổi
 *   (lưu bài, thêm / sửa / xoá meta) trong một đoạn xử lý, VD lượt nhập dữ liệu sau cập nhật.
 * - hh_cache_purge_ids(): xoá đệm các trang đó + trang chủ, trang danh sách; nạp lại ngay (máy tính + điện thoại)
 *   và cho LiteSpeed Crawler chạy lại.
 * - hh_cache_purge_full(): chỉ dùng khi giao diện chung đổi (HH_CACHE_FLUSH đổi giá trị, giao diện đổi).
 *
 * @package HoangHiepCRM
 */

defined( 'ABSPATH' ) || exit;

/** Meta nội bộ không ảnh hưởng nội dung trang – không tính là "đổi". */
function hh_cache_ignored_meta( $key ) {
	return (bool) preg_match( '/^(_edit_|_hh_import_sig$|_hh_img_links_tries$|_hh_img_links_err$|_hh_img_fail_|_wp_old_|_encloseme|_pingme|_litespeed)/', (string) $key );
}

function hh_cache_collect_add( $post_id ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 || ! isset( $GLOBALS['hh_cache_collect'] ) || ! is_array( $GLOBALS['hh_cache_collect'] ) ) {
		return;
	}
	$type = get_post_type( $post_id );
	if ( 'attachment' === $type ) {
		$parent = (int) wp_get_post_parent_id( $post_id );
		if ( $parent ) {
			$GLOBALS['hh_cache_collect'][ $parent ] = true;
		}
		return;
	}
	if ( ! $type || 'revision' === $type || 'nav_menu_item' === $type ) {
		return;
	}
	$GLOBALS['hh_cache_collect'][ $post_id ] = true;
}

function hh_cache_collect_meta( $meta_id, $object_id, $meta_key ) {
	if ( ! hh_cache_ignored_meta( $meta_key ) ) {
		hh_cache_collect_add( $object_id );
	}
}

function hh_cache_collect_save( $post_id ) {
	hh_cache_collect_add( $post_id );
}

function hh_cache_collect_start() {
	$GLOBALS['hh_cache_collect'] = array();
	add_action( 'save_post', 'hh_cache_collect_save', 1 );
	add_action( 'added_post_meta', 'hh_cache_collect_meta', 1, 3 );
	add_action( 'updated_post_meta', 'hh_cache_collect_meta', 1, 3 );
	add_action( 'deleted_post_meta', 'hh_cache_collect_meta', 1, 3 );
}

/** @return int[] ID các bài / dự án đã đổi. */
function hh_cache_collect_stop() {
	remove_action( 'save_post', 'hh_cache_collect_save', 1 );
	remove_action( 'added_post_meta', 'hh_cache_collect_meta', 1 );
	remove_action( 'updated_post_meta', 'hh_cache_collect_meta', 1 );
	remove_action( 'deleted_post_meta', 'hh_cache_collect_meta', 1 );
	$ids = array_map( 'intval', array_keys( (array) ( $GLOBALS['hh_cache_collect'] ?? array() ) ) );
	unset( $GLOBALS['hh_cache_collect'] );
	return $ids;
}

/** Trang chung luôn cần làm mới khi có dự án / bài đổi (danh sách, trang chủ). */
function hh_cache_common_urls() {
	$urls = array( home_url( '/' ), home_url( '/mua-ban/' ), home_url( '/tin-tuc/' ), home_url( '/du-an/' ) );
	return apply_filters( 'hh_cache_common_urls', $urls );
}

/**
 * Xoá đệm đúng các trang đã đổi + trang chung, rồi tạo lại bản đệm.
 *
 * @param int[]  $ids    ID bài / dự án.
 * @param string $reason Ghi chú (nhật ký).
 * @return int Số trang đã xoá đệm.
 */
function hh_cache_purge_ids( $ids, $reason = '' ) {
	$ids = array_values( array_unique( array_filter( array_map( 'intval', (array) $ids ) ) ) );
	if ( ! $ids ) {
		return 0;
	}
	$urls = array();
	foreach ( $ids as $id ) {
		if ( 'publish' !== get_post_status( $id ) ) {
			continue;
		}
		do_action( 'litespeed_purge_post', $id ); // LiteSpeed xoá luôn trang danh mục, thẻ liên quan theo quy tắc tự xoá.
		$link = get_permalink( $id );
		if ( $link ) {
			$urls[] = $link;
			// Bản dịch /en/…, /ko/… là đường dẫn riêng → xoá đệm luôn.
			$path = (string) wp_parse_url( $link, PHP_URL_PATH );
			foreach ( array( 'en', 'ko' ) as $lc ) {
				do_action( 'litespeed_purge_url', home_url( '/' . $lc . $path ) );
			}
		}
	}
	foreach ( hh_cache_common_urls() as $u ) {
		do_action( 'litespeed_purge_url', $u );
		$urls[] = $u;
	}
	hh_cache_warm( $urls );
	hh_cache_kick_crawler( false );
	return count( $ids );
}

/** Xoá toàn bộ – chỉ khi giao diện chung đổi. */
function hh_cache_purge_full( $reason = '' ) {
	do_action( 'litespeed_purge_all' );
	hh_cache_warm( hh_cache_common_urls() );
	hh_cache_kick_crawler( true );
}

/**
 * Nạp lại ngay vài trang (bản máy tính + điện thoại) để có bản đệm mới, không chờ khách đầu tiên.
 * Gửi không chờ kết quả (không làm chậm lượt chạy).
 */
function hh_cache_warm( $urls ) {
	$urls = array_slice( array_values( array_unique( array_filter( (array) $urls ) ) ), 0, 40 );
	if ( ! $urls ) {
		return;
	}
	$agents = array(
		'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36 HHCacheWarm',
		'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 HHCacheWarm',
	);
	foreach ( $urls as $u ) {
		foreach ( $agents as $ua ) {
			wp_remote_get(
				$u,
				array(
					'timeout'    => 0.01,
					'blocking'   => false,
					'sslverify'  => false, // Gọi vào chính web này (loopback).
					'user-agent' => $ua,
				)
			);
		}
	}
}

/**
 * Cho LiteSpeed Crawler chạy lại từ đầu sitemap (Crawler đã bật trong LiteSpeed Cache).
 *
 * @param bool $reset Về đầu sitemap (sau khi xoá toàn bộ).
 */
function hh_cache_kick_crawler( $reset = false ) {
	try {
		if ( ! class_exists( '\LiteSpeed\Crawler' ) ) {
			return;
		}
		if ( $reset && method_exists( '\LiteSpeed\Crawler', 'cls' ) ) {
			$c = \LiteSpeed\Crawler::cls();
			if ( method_exists( $c, 'reset_pos' ) ) {
				$c->reset_pos();
			}
		}
		if ( ! wp_next_scheduled( 'litespeed_task_crawler' ) || wp_next_scheduled( 'litespeed_task_crawler' ) > time() + 120 ) {
			wp_schedule_single_event( time() + 60, 'litespeed_task_crawler' );
		}
	} catch ( \Throwable $e ) {
		// Bỏ qua: crawler là phần phụ, không được làm hỏng lượt cập nhật.
	}
}

/**
 * Tệp vừa cập nhật → trang cần xoá đệm.
 * - Trang landing của dự án (giao diện, landing/<slug>[--…].html) → đúng trang dự án đó.
 * - Giao diện chung (php, css, js của theme) → xoá toàn bộ.
 * - Code plugin khác: không xoá (dữ liệu đổi sẽ do lượt nhập phát hiện). Khi một bản đổi cách hiển thị chung,
 *   đổi HH_CACHE_FLUSH trong hh-crm.php → web xoá toàn bộ một lần.
 *
 * @param array $files Danh sách [nhóm, đường dẫn].
 * @return array{full:bool, ids:int[]}
 */
function hh_cache_targets_from_files( $files ) {
	$full = false;
	$ids  = array();
	foreach ( (array) $files as $f ) {
		list( $grp, $rel ) = array_pad( (array) $f, 2, '' );
		if ( 'p' === $grp ) {
			// Bảng dịch riêng của một trang: hh-crm/tr/<loại>/<slug>.json → trang đó (cả /en/, /ko/).
			if ( preg_match( '#(^|/)tr/([a-z0-9_-]+)/([a-z0-9-]+)\.json$#', $rel, $m ) && 'duong-dan' !== $m[2] ) {
				$tp = get_page_by_path( $m[3], OBJECT, $m[2] );
				if ( $tp ) {
					$ids[] = (int) $tp->ID;
				}
				continue;
			}
			$ids = array_merge( $ids, hh_cache_ids_from_data_file( $rel ) );
			continue;
		}
		if ( 't' !== $grp ) {
			continue;
		}
		if ( preg_match( '#^landing/([a-z0-9-]+?)(?:--[a-z0-9-]+)?\.html?$#', $rel, $m ) ) {
			$p = get_page_by_path( $m[1], OBJECT, 'du-an' );
			if ( $p ) {
				$ids[] = (int) $p->ID;
			}
			continue;
		}
		if ( preg_match( '/\.(php|css|js)$/i', $rel ) ) {
			$full = true;
		}
	}
	return array( 'full' => $full, 'ids' => array_values( array_unique( $ids ) ) );
}

/**
 * Tệp dữ liệu plugin (data-*.php) có thể đổi nội dung trang ngay lúc hiển thị (bộ lọc), không qua cơ sở dữ liệu
 * → xoá đệm các dự án / bài mà tệp nhắc tới. Tệp nhắc quá nhiều dự án (bộ dữ liệu chung) thì bỏ qua:
 * phần đó do lượt nhập dữ liệu phát hiện.
 *
 * @return int[]
 */
function hh_cache_ids_from_data_file( $rel ) {
	if ( ! preg_match( '#(^|/)data-[a-z0-9-]+\.php$#', $rel ) || ! function_exists( 'hh_su_roots' ) ) {
		return array();
	}
	$roots = hh_su_roots();
	$file  = isset( $roots['p'] ) ? $roots['p'] . '/' . $rel : '';
	if ( ! $file || ! is_readable( $file ) ) {
		return array();
	}
	$code = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	preg_match_all( "#(?:get_page_by_path\(\s*'|'slug'\s*=>\s*'|/du-an/)([a-z0-9][a-z0-9-]+)#", $code, $m );
	$slugs = array_values( array_unique( $m[1] ) );
	if ( ! $slugs || count( $slugs ) > 30 ) {
		return array();
	}
	$ids = array();
	foreach ( $slugs as $slug ) {
		foreach ( array( 'du-an', 'post', 'bat-dong-san' ) as $type ) {
			$p = get_page_by_path( $slug, OBJECT, $type );
			if ( $p ) {
				$ids[] = (int) $p->ID;
				break;
			}
		}
	}
	return $ids;
}
