<?php
/**
 * Ảnh từ link (Google Drive hoặc link ảnh trực tiếp): dán link vào ô "Link ảnh" của dự án, máy chủ web tự tải ảnh về
 * Thư viện, gắn vào Thư viện ảnh / Ảnh tiện ích / Ảnh mặt bằng, và đặt ảnh đại diện nếu dự án chưa có.
 * Mỗi dòng: Link | Chú thích (alt) | Mục: thư viện (mặc định) / tiện ích / mặt bằng / tổng thể (sơ đồ mặt bằng tổng) / tiến độ (ảnh thực tế) / đại diện / layout (ảnh layout loại căn)
 *            | Tiêu đề ảnh (tuỳ chọn, VD tên tầng hiện trên tab mặt bằng).
 * Link Google Drive phải chia sẻ "Bất kỳ ai có đường liên kết"; link THƯ MỤC không tải được – dán link từng file.
 * Mỗi link chỉ tải một lần (ghi nhớ trong _hh_img_links).
 */

defined( 'ABSPATH' ) || exit;

/** Khóa ghi nhớ của 1 dòng: link web (đã làm sạch) hoặc ảnh đi kèm plugin dạng "plugin:img/…". */
function hh_img_link_key( $raw ) {
	$raw = trim( (string) $raw );
	if ( 0 === strpos( $raw, 'plugin:' ) ) {
		return 'plugin:' . ltrim( str_replace( array( '..', '\\' ), '', substr( $raw, 7 ) ), '/' );
	}
	return esc_url_raw( $raw );
}

/** Đường dẫn file của ảnh đi kèm plugin ("plugin:img/…"), '' nếu không phải / không có. */
function hh_img_link_local_path( $key ) {
	if ( 0 !== strpos( $key, 'plugin:' ) ) {
		return '';
	}
	$path = HH_CRM_DIR . substr( $key, 7 );
	return is_file( $path ) && preg_match( '/\.(jpe?g|png|webp)$/i', $path ) ? $path : '';
}

/** Link Drive / Docs → link tải trực tiếp; trả về '' nếu là link thư mục. */
function hh_img_link_download_url( $url ) {
	if ( preg_match( '#drive\.google\.com/drive/(u/\d+/)?folders/#', $url ) ) {
		return '';
	}
	if ( preg_match( '#drive\.google\.com/(?:file/d/|open\?id=|uc\?(?:[^"\s]*&)?id=)([\w-]{10,})#', $url, $m ) ) {
		return 'https://drive.google.com/uc?export=download&id=' . $m[1];
	}
	return $url;
}

/** Tải các link chưa tải của một dự án. Trả về array( số ảnh mới, danh sách lỗi ). */
function hh_img_links_import( $post_id, $limit = 2 ) {
	$lines = hh_lines( 'hh_p_image_links', $post_id );
	if ( ! $lines ) {
		return array( 0, array() );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$done   = (array) get_post_meta( $post_id, '_hh_img_links', true );
	$title  = get_the_title( $post_id );
	$targets = array(
		'thu-vien' => 'hh_p_gallery',
		'tien-ich' => 'hh_p_amenities_img',
		'mat-bang' => 'hh_p_floorplans',
		'layout'   => 'hh_p_unit_layouts',
		'tong-the' => 'hh_p_masterplan_img',
		'tien-do'  => 'hh_p_progress_gallery',
	);
	$added  = 0;
	$tried  = 0;
	$errors = array();
	foreach ( $lines as $n => $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		$url   = hh_img_link_key( $parts[0] ?? '' );
		if ( $url && 'failed' === ( $done[ $url ] ?? '' ) && hh_img_link_local_path( $url ) ) {
			unset( $done[ $url ] ); // Ảnh plugin lỗi vì lúc đó file chưa tải về (tự cập nhật tải ảnh sau) – nay đã có: thử lại.
			delete_post_meta( $post_id, '_hh_img_fail_' . md5( $url ) );
		}
		if ( ! $url || isset( $done[ $url ] ) ) {
			continue;
		}
		if ( $tried >= $limit ) {
			$errors[] = 'Còn ảnh chưa tải – sẽ tải tiếp ở lượt sau.';
			break;
		}
		$alt    = $parts[1] ?? '';
		$where  = sanitize_title( remove_accents( $parts[2] ?? '' ) );
		$where  = preg_match( '/tong-the|so-do/', $where ) ? 'tong-the' : ( preg_match( '/tien-do|thuc-te|su-kien/', $where ) ? 'tien-do' : ( preg_match( '/tien-ich/', $where ) ? 'tien-ich' : ( preg_match( '/layout|loai-can/', $where ) ? 'layout' : ( preg_match( '/mat-bang/', $where ) ? 'mat-bang' : ( preg_match( '/dai-dien/', $where ) ? 'dai-dien' : 'thu-vien' ) ) ) ) );
		$source = hh_img_link_download_url( $url );
		if ( '' === $source ) {
			$errors[]     = 'Dòng ' . ( $n + 1 ) . ': link thư mục Drive không tải được – mở thư mục, bấm chuột phải từng ảnh → Chia sẻ → Sao chép đường liên kết.';
			$done[ $url ] = 'folder';
			continue;
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 90 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		++$tried;
		$local = hh_img_link_local_path( $url );
		if ( $local ) {
			// Ảnh đi kèm plugin: chép ra file tạm rồi đưa vào Thư viện như ảnh tải về.
			$tmp = wp_tempnam( basename( $local ) );
			if ( ! $tmp || ! copy( $local, $tmp ) ) {
				$tmp = new WP_Error( 'copy', 'không chép được ảnh có sẵn' );
			}
		} else {
			$tmp = download_url( $source, 30 );
		}
		if ( is_wp_error( $tmp ) ) {
			$errors[] = 'Dòng ' . ( $n + 1 ) . ': không tải được (' . $tmp->get_error_message() . ') – kiểm tra quyền chia sẻ "Bất kỳ ai có đường liên kết".';
			$fails = (int) get_post_meta( $post_id, '_hh_img_fail_' . md5( $url ), true ) + 1;
			update_post_meta( $post_id, '_hh_img_fail_' . md5( $url ), $fails );
			if ( $fails >= 2 ) {
				$done[ $url ] = 'failed'; // Bấm Cập nhật dự án để thử lại.
			}
			continue;
		}
		if ( @filesize( $tmp ) > 15 * MB_IN_BYTES ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
			wp_delete_file( $tmp );
			$errors[]     = 'Dòng ' . ( $n + 1 ) . ': ảnh lớn hơn 15 MB – giảm dung lượng rồi tải lên tay.';
			$done[ $url ] = 'too-big';
			continue;
		}
		$info = @getimagesize( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		$ext  = array( 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif' )[ $info['mime'] ?? '' ] ?? '';
		if ( ! $ext ) {
			wp_delete_file( $tmp );
			$errors[]     = 'Dòng ' . ( $n + 1 ) . ': file không phải ảnh (có thể là PDF / video) – bỏ qua.';
			$done[ $url ] = 'not-image';
			continue;
		}
		$name = sanitize_title( remove_accents( $alt ?: $title ) ) . '-' . ( count( array_filter( $done, 'is_int' ) ) + 1 ) . '.' . $ext;
		$id   = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), $post_id, $alt ?: $title );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			$errors[] = 'Dòng ' . ( $n + 1 ) . ': ' . $id->get_error_message();
			continue;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', $alt ?: $title );
		if ( $alt || ! empty( $parts[3] ) ) {
			// Cột 4 (tuỳ chọn): tiêu đề ảnh – VD tên tầng cho tab mặt bằng ("Tầng 8 – 19"), tên tiện ích.
			wp_update_post( array_filter( array( 'ID' => $id, 'post_excerpt' => $alt, 'post_title' => sanitize_text_field( $parts[3] ?? '' ) ) ) );
		}
		if ( 'dai-dien' === $where || ! has_post_thumbnail( $post_id ) || ( in_array( $where, array( 'thu-vien', 'tong-the' ), true ) && function_exists( 'hh_thumb_is_bia' ) && hh_thumb_is_bia( $post_id ) ) ) {
			set_post_thumbnail( $post_id, $id ); // Ảnh bìa chữ tự vẽ (img/du-an-bia) chỉ là tạm – có ảnh dự án thật thì thay (18/12/2026).
		}
		{
			$key = $targets[ 'dai-dien' === $where ? 'thu-vien' : $where ]; // Ảnh đại diện cũng vào Thư viện ảnh.
			$ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, $key, true ) ) ) );
			$ids[] = $id;
			update_post_meta( $post_id, $key, implode( ',', array_unique( $ids ) ) );
		}
		$done[ $url ] = (int) $id;
		++$added;
	}
	update_post_meta( $post_id, '_hh_img_links', $done );
	if ( $added && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $post_id ), 'gắn ảnh' ); // Chỉ trang dự án vừa có ảnh mới.
	}
	return array( $added, $errors );
}

/** Đưa dự án vào hàng chờ tải ảnh ngầm (WP-Cron) – không tải ngay để trang quản trị không bị quá thời gian. */
function hh_img_links_queue( $post_id ) {
	$queue = array_map( 'absint', (array) get_option( 'hh_img_links_queue', array() ) );
	if ( ! in_array( (int) $post_id, $queue, true ) ) {
		$queue[] = (int) $post_id;
		update_option( 'hh_img_links_queue', $queue, false );
	}
	if ( ! wp_next_scheduled( 'hh_img_links_cron' ) ) {
		wp_schedule_single_event( time() + 5, 'hh_img_links_cron' );
	}
}

/** Số link chưa tải của dự án. */
function hh_img_links_pending( $post_id ) {
	$done = (array) get_post_meta( $post_id, '_hh_img_links', true );
	$n    = 0;
	foreach ( hh_lines( 'hh_p_image_links', $post_id ) as $line ) {
		$url = hh_img_link_key( trim( explode( '|', $line )[0] ) );
		if ( $url && ( ! isset( $done[ $url ] ) || ( 'failed' === $done[ $url ] && hh_img_link_local_path( $url ) ) ) ) {
			++$n;
		}
	}
	return $n;
}

/** Mỗi lượt cron tải tối đa 2 ảnh, còn thì hẹn lượt sau. Link lỗi thử lại tối đa 3 lần. */
add_action(
	'hh_img_links_cron',
	static function () {
		$queue = array_values( array_filter( array_map( 'absint', (array) get_option( 'hh_img_links_queue', array() ) ) ) );
		if ( ! $queue ) {
			return;
		}
		// Khóa: hai lượt cron chạy cùng lúc (nhiều người vào web) từng tải một ảnh hai lần → tab mặt bằng bị lặp.
		if ( ! add_option( 'hh_img_links_lock', time(), '', 'no' ) ) {
			if ( time() - (int) get_option( 'hh_img_links_lock' ) < 300 ) {
				return;
			}
			update_option( 'hh_img_links_lock', time(), false );
		}
		$post_id = $queue[0];
		$tries   = (int) get_post_meta( $post_id, '_hh_img_links_tries', true );
		$before  = hh_img_links_pending( $post_id );
		try {
			list( , $errors ) = hh_img_links_import( $post_id, 2 );
			update_post_meta( $post_id, '_hh_img_links_err', $errors );
			$tries = hh_img_links_pending( $post_id ) < $before ? 0 : $tries + 1;
		} catch ( \Throwable $e ) {
			update_post_meta( $post_id, '_hh_img_links_err', array( 'Lỗi khi tải ảnh: ' . $e->getMessage() ) );
			$tries += 1;
		}
		hh_img_dedupe( $post_id );
		update_post_meta( $post_id, '_hh_img_links_tries', $tries );
		if ( 'du-an' !== get_post_type( $post_id ) || ! hh_img_links_pending( $post_id ) || $tries >= 3 ) {
			array_shift( $queue );
			delete_post_meta( $post_id, '_hh_img_links_tries' );
		}
		update_option( 'hh_img_links_queue', $queue, false );
		delete_option( 'hh_img_links_lock' );
		if ( $queue ) {
			wp_schedule_single_event( time() + 20, 'hh_img_links_cron' );
		}
	}
);

/**
 * Bỏ ảnh trùng khỏi các ô ảnh của dự án (cùng tiêu đề + chú thích + dung lượng file – do tải trùng trước đây).
 * Chỉ gỡ khỏi danh sách hiển thị, ảnh vẫn còn trong Thư viện.
 */
function hh_img_dedupe( $post_id ) {
	foreach ( array( 'hh_p_gallery', 'hh_p_amenities_img', 'hh_p_floorplans', 'hh_p_unit_layouts', 'hh_p_masterplan_img', 'hh_p_progress_gallery' ) as $key ) {
		$ids  = array_values( array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, $key, true ) ) ) ) );
		$keep = array();
		$seen = array();
		foreach ( $ids as $id ) {
			$att  = get_post( $id );
			$file = get_attached_file( $id );
			if ( $att && ( '' !== trim( $att->post_title ) || '' !== trim( $att->post_excerpt ) ) ) {
				$sig = mb_strtolower( trim( $att->post_title ) ) . '|' . trim( $att->post_excerpt ) . '|' . ( $file && is_file( $file ) ? filesize( $file ) : '' );
				if ( isset( $seen[ $sig ] ) ) {
					continue;
				}
				$seen[ $sig ] = true;
			}
			$keep[] = $id;
		}
		if ( count( $keep ) !== count( $ids ) ) {
			update_post_meta( $post_id, $key, implode( ',', $keep ) );
		}
	}
}

/** Dọn ảnh trùng của mọi dự án một lần sau khi cập nhật. */
add_action(
	'admin_init',
	static function () {
		if ( get_option( 'hh_img_dedupe_v1' ) || ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		update_option( 'hh_img_dedupe_v1', 1, false );
		foreach ( get_posts( array( 'post_type' => 'du-an', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $pid ) {
			hh_img_dedupe( $pid );
		}
	}
);

/** Sau khi lưu dự án (các ô đã ghi ở ưu tiên 10). */
add_action(
	'save_post_du-an',
	static function ( $post_id ) {
		if ( wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
			return;
		}
		// Lưu tay: thử lại các link trước đó tải lỗi.
		$done = (array) get_post_meta( $post_id, '_hh_img_links', true );
		$keep = array_filter( $done, static function ( $v ) { return 'failed' !== $v; } );
		if ( count( $keep ) !== count( $done ) ) {
			update_post_meta( $post_id, '_hh_img_links', $keep );
			foreach ( array_diff_key( $done, $keep ) as $url => $v ) {
				delete_post_meta( $post_id, '_hh_img_fail_' . md5( $url ) );
			}
		}
		if ( hh_img_links_pending( $post_id ) ) {
			hh_img_links_queue( $post_id );
		}
	},
	25
);

/** Thông báo trên trang sửa dự án. */
add_action(
	'admin_notices',
	static function () {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$post   = get_post();
		if ( ! $screen || 'du-an' !== $screen->post_type || 'post' !== $screen->base || ! $post ) {
			return;
		}
		$pending = hh_img_links_pending( $post->ID );
		$errors  = (array) get_post_meta( $post->ID, '_hh_img_links_err', true );
		$errors  = array_filter( $errors, static function ( $e ) { return is_string( $e ) && 0 !== strpos( $e, 'Còn ảnh chưa tải' ); } );
		$failed  = count( array_keys( (array) get_post_meta( $post->ID, '_hh_img_links', true ), 'failed', true ) );
		if ( $failed ) {
			$errors[] = $failed . ' link tải lỗi 2 lần – kiểm tra Google Drive đã chia sẻ "Bất kỳ ai có đường liên kết", rồi bấm Cập nhật để thử lại.';
		}
		if ( ! $pending && ! $errors ) {
			return;
		}
		$queued = in_array( (int) $post->ID, array_map( 'absint', (array) get_option( 'hh_img_links_queue', array() ) ), true );
		printf(
			'<div class="notice notice-%s"><p>Ảnh từ link: %s%s</p></div>',
			$errors ? 'warning' : 'info',
			$pending ? ( $queued ? 'đang tải ngầm ' . (int) $pending . ' ảnh (vài phút, tải lại trang để xem).' : 'còn ' . (int) $pending . ' ảnh chưa tải – bấm Cập nhật để tải tiếp.' ) : '',
			$errors ? '<br>' . implode( '<br>', array_map( 'esc_html', $errors ) ) : ''
		);
	}
);

/** Tổng số ảnh còn chờ tải của các dự án trong hàng chờ. */
function hh_img_links_queue_pending() {
	$n = 0;
	foreach ( array_filter( array_map( 'absint', (array) get_option( 'hh_img_links_queue', array() ) ) ) as $id ) {
		$n += hh_img_links_pending( $id );
	}
	return $n;
}

/**
 * Tải ngay ảnh trong hàng chờ (trang Nhập dữ liệu → nút "Tải ảnh ngay"): chạy liên tục khoảng 20 giây mỗi lượt,
 * trang tự tải lại cho đến khi hết – không phải chờ WP-Cron (web có bộ nhớ đệm thì cron chạy rất chậm).
 */
function hh_img_links_run_now( $seconds = 20 ) {
	$start = time();
	do {
		$queue = array_filter( array_map( 'absint', (array) get_option( 'hh_img_links_queue', array() ) ) );
		if ( ! $queue ) {
			break;
		}
		do_action( 'hh_img_links_cron' );
	} while ( time() - $start < $seconds );
	wp_clear_scheduled_hook( 'hh_img_links_cron' );
	if ( get_option( 'hh_img_links_queue' ) ) {
		wp_schedule_single_event( time() + 20, 'hh_img_links_cron' );
	}
	return hh_img_links_queue_pending();
}

/**
 * Sau khi tự cập nhật tải xong ảnh plugin: đưa các dự án còn ảnh chưa gắn (kể cả ảnh từng lỗi vì file chưa có) vào hàng chờ.
 */
function hh_img_links_requeue_all() {
	$ids = get_posts( array( 'post_type' => 'du-an', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => 'hh_p_image_links' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	$n   = 0;
	foreach ( $ids as $id ) {
		if ( hh_img_links_pending( $id ) ) {
			delete_post_meta( $id, '_hh_img_links_tries' );
			hh_img_links_queue( $id );
			++$n;
		}
	}
	return $n;
}
