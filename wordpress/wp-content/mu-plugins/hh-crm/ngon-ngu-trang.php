<?php
/**
 * Trang tiếng Anh / tiếng Hàn chạy bằng code, không qua Google Dịch (anh Hiệp 26/11/2026).
 *
 * Mọi trang tiếng Việt có thêm 2 địa chỉ:
 * - https://hiephoangmt.com/en/<đường dẫn tiếng Việt>
 * - https://hiephoangmt.com/ko/<đường dẫn tiếng Việt>
 * Ví dụ: /en/du-an/premier-village-da-nang/.
 *
 * Web dựng đúng trang tiếng Việt rồi thay từng đoạn chữ bằng bản dịch viết sẵn trong tr/*.json, ngay trên máy chủ:
 * - tr/chung.json: nhãn dùng chung.
 * - tr/<loại>/<slug>.json: theo từng trang.
 * - Bảng thuật ngữ trong ngon-ngu.php.
 *
 * Các phần đi kèm:
 * - Tiêu đề mục ghép lại đúng trật tự từng thứ tiếng.
 * - Liên kết nội bộ giữ nguyên ngôn ngữ đang xem.
 * - Thẻ lang, canonical, hreflang cho SEO.
 *
 * Đoạn nào chưa có bản dịch thì giữ tiếng Việt, bổ sung dần vào bảng dịch.
 * Trang chủ /en/, /ko/ vẫn là trang giới thiệu riêng như cũ.
 */

defined( 'ABSPATH' ) || exit;

/** Ngôn ngữ trang dịch đang xem: 'en', 'ko' hoặc '' (trang tiếng Việt / trang khác). */
function hh_tl() {
	return (string) ( $GLOBALS['hh_tl'] ?? '' );
}

/** Ngôn ngữ xuất chữ: trang dịch /en/…, /ko/… hoặc trang giới thiệu /en/, /ko/ (dịch menu, chân trang theo cùng bảng dịch). */
function hh_tl_out() {
	return hh_tl() ?: (string) ( $GLOBALS['hh_tl_out'] ?? '' );
}

/** Đường dẫn tiếng Việt của trang đang xem (bỏ tiền tố /en, /ko), luôn bắt đầu bằng "/". */
function hh_tl_path() {
	if ( isset( $GLOBALS['hh_tl_path'] ) ) {
		return (string) $GLOBALS['hh_tl_path'];
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	return (string) ( wp_parse_url( $uri, PHP_URL_PATH ) ?: '/' );
}

/** Địa chỉ của trang đang xem ở ngôn ngữ $code ('vi', 'en', 'ko'). */
function hh_tl_url( $code ) {
	$path = hh_tl_path();
	if ( 'vi' === $code ) {
		return home_url( $path );
	}
	return home_url( '/' . $code . ( '/' === $path ? '/' : $path ) );
}

/** Đường dẫn có dịch được không (trang nội dung, không phải file, quản trị, API). */
function hh_tl_path_ok( $path ) {
	return '' !== trim( $path, '/' )
		&& ! preg_match( '#^/(wp-|xmlrpc|feed/|sitemap|[a-z0-9_-]*sitemap|robots\.txt|favicon|en/|ko/)#i', $path )
		&& ! preg_match( '#\.[a-z0-9]{2,5}$#i', $path );
}

/*
 * Nhận diện /en/…, /ko/… trước khi WordPress đọc đường dẫn: bỏ tiền tố để WordPress tìm đúng trang tiếng Việt,
 * ghi nhớ ngôn ngữ để dịch lúc xuất trang. /en/ và /ko/ (trang giới thiệu) giữ nguyên.
 */
add_filter(
	'do_parse_request',
	static function ( $do ) {
		if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return $do;
		}
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
		if ( preg_match( '#^/(en|ko)(/.+)$#', $path, $m ) && hh_tl_path_ok( $m[2] ) ) {
			$GLOBALS['hh_tl']      = $m[1];
			$GLOBALS['hh_tl_path'] = $m[2];
			$q                     = (string) wp_parse_url( $uri, PHP_URL_QUERY );
			$_SERVER['REQUEST_URI'] = $m[2] . ( '' !== $q ? '?' . $q : '' );
		}
		return $do;
	},
	1
);

// Trang dịch: không để WordPress chuyển hướng về đường dẫn tiếng Việt.
add_filter( 'redirect_canonical', static fn( $url ) => hh_tl() ? false : $url, 1 );

/** Bảng dịch của trang đang xem: thuật ngữ + tr/chung.json + tr/<loại>/<slug>.json. */
function hh_tl_dict() {
	static $dict = null;
	if ( null !== $dict ) {
		return $dict;
	}
	$dict = array();
	if ( function_exists( 'hh_lang_glossary' ) ) {
		foreach ( hh_lang_glossary() as $vi => $tr ) {
			$dict[ $vi ] = array( (string) ( $tr[0] ?? '' ), (string) ( $tr[1] ?? '' ) );
		}
	}
	foreach ( hh_tl_pay_terms() as $vi => $tr ) {
		$dict[ $vi ] = $tr;
	}
	if ( function_exists( 'hh_lang_page_dict' ) ) {
		foreach ( hh_lang_page_dict() as $vi => $tr ) {
			$dict[ $vi ] = array( (string) ( $tr[0] ?? '' ), (string) ( $tr[1] ?? '' ) );
		}
	}
	return $dict;
}

/** Dịch 1 đoạn chữ (đã gộp khoảng trắng); '' nếu chưa có bản dịch. */
function hh_tl_text( $vi ) {
	$d = hh_tl_dict();
	$k = trim( preg_replace( '/\s+/u', ' ', (string) $vi ) );
	$i = 'ko' === hh_tl_out() ? 1 : 0;
	if ( '' !== $k && isset( $d[ $k ] ) ) {
		return (string) $d[ $k ][ $i ];
	}
	return '' !== $k ? hh_tl_pattern( $k, $i ) : '';
}

/**
 * Câu theo mẫu có tên dự án / ngày tháng (nút, nhãn lặp lại ở mọi trang dự án): "Thuê căn {tên}", "{ngày} · N phút đọc"…
 * Tên trong câu: có bản dịch thì dùng, không thì bỏ dấu như tên riêng.
 */
function hh_tl_pattern( $k, $i ) {
	static $depth = 0;
	if ( $depth > 1 || ! preg_match( '/[^\x00-\x7F]/', $k ) ) {
		return '';
	}
	$pats = array(
		'#^Thuê căn (.+)$#u'                                  => array( 'Rent a unit at {1}', '{1} 임대' ),
		'#^Mua lại căn (.+)$#u'                               => array( 'Buy a resale unit at {1}', '{1} 재매매 매수' ),
		'#^Cần thuê căn (.+)$#u'                              => array( 'I want to rent at {1}', '{1} 임차 희망' ),
		'#^Cần mua lại căn (.+)$#u'                           => array( 'I want to buy a resale unit at {1}', '{1} 재매매 매수 희망' ),
		'#^Có căn (.+) cần cho thuê$#u'                       => array( 'I have a unit at {1} to rent out', '{1} 세대 임대 희망' ),
		'#^Có căn (.+) cần bán$#u'                            => array( 'I have a unit at {1} to sell', '{1} 세대 매도 희망' ),
		'#^Nhận thông tin dự án (.+)$#u'                      => array( 'Get information on {1}', '{1} 정보 받기' ),
		'#^(\d{1,2}/\d{1,2}/\d{4}) · (\d+) phút đọc$#u'       => array( '{1} · {2} min read', '{1} · {2}분 읽기' ),
		'#^(\d+) phút đọc$#u'                                => array( '{1} min read', '{1}분 읽기' ),
		'#^Giỏ hàng chuyển nhượng · cập nhật (\d{1,2}/\d{4})$#u' => array( 'Resale listings · updated {1}', '재매매 매물 · {1} 업데이트' ),
		'#^Ưu đãi đang áp dụng · cập nhật (\d{1,2}/\d{4})$#u'    => array( 'Current offers · updated {1}', '현재 혜택 · {1} 업데이트' ),
		'#^Ảnh thực tế công trường · (\d{1,2}/\d{4})$#u'         => array( 'Actual site photos · {1}', '현장 실사 · {1}' ),
		'#^Cập nhật (\d{1,2}/\d{1,2}/\d{4})$#u'                 => array( 'Updated {1}', '{1} 업데이트' ),
		'#^Khi nào (.+) bàn giao\?$#u'                          => array( 'When will {1} be handed over?', '{1} 인도 시기는 언제인가요?' ),
		'#^(.+) · bấm để phóng to\.$#u'                         => array( '{1} · tap to zoom.', '{1} · 눌러서 확대.' ),
		'#^(.+) · bấm vào từng căn để xem layout$#u'            => array( '{1} · tap a unit to see its layout', '{1} · 세대를 눌러 레이아웃 보기' ),
		'#^Căn ([A-Z0-9]{1,3}) tháp ([A-Za-z]+) – xem layout$#u' => array( 'Unit {1}, {2} Tower – view layout', '{2} 타워 {1} 세대 – 레이아웃 보기' ),
		'#^Căn ([A-Z0-9]{1,3}) tháp ([A-Za-z]+) – nhận layout căn này$#u' => array( 'Unit {1}, {2} Tower – request this layout', '{2} 타워 {1} 세대 – 레이아웃 요청' ),
		'#^Tòa ([A-Z0-9.]+) · Tầng ([0-9 –-]+)$#u'                => array( 'Tower {1} · Floors {2}', '{1}동 · {2}층' ),
		'#^Tháp ([A-Z][A-Za-z0-9]{1,20})$#u'                    => array( '{1} Tower', '{1} 타워' ),
		'#^(\d+) loại căn$#u'                                    => array( '{1} unit types', '{1}개 타입' ),
		'#^(\d+) mặt bằng$#u'                                   => array( '{1} floor plans', '평면도 {1}개' ),
		'#^Căn ([A-Z0-9]{1,4}) · ([\d,.]+ m²)$#u'                => array( 'Unit {1} · {2}', '{1} 타입 · {2}' ),
		'#^Duplex ([A-Z0-9 ]{2,10}) · tầng (\d+)$#u'             => array( 'Duplex {1} · floor {2}', '듀플렉스 {1} · {2}층' ),
		'#^([^·]{2,40}) · (\d{1,2}/\d{1,2}/\d{4})$#u'           => array( '{1} · {2}', '{1} · {2}' ),
	);
	foreach ( $pats as $re => $tr ) {
		if ( ! preg_match( $re, $k, $m ) ) {
			continue;
		}
		++$depth;
		$out  = $tr[ $i ];
		foreach ( array_slice( $m, 1 ) as $n => $v ) {
			$t = preg_match( '/^[\d\/]+$/', $v ) ? '' : hh_tl_text( $v );
			if ( '' === $t ) {
				$t = function_exists( 'remove_accents' ) ? remove_accents( $v ) : $v;
			}
			$out = str_replace( '{' . ( $n + 1 ) . '}', $t, $out );
		}
		--$depth;
		return $out;
	}
	return '';
}

/**
 * Dịch tiêu đề trang (thẻ title, og:title): có sẵn trong bảng dịch thì dùng; không thì dịch từng phần cách nhau bởi " | ", " – ", ": "
 * và mẫu "Tên: Bảng giá, chính sách 11/2026" của trang dự án. '' nếu vẫn còn phần chưa dịch được.
 */
function hh_tl_title( $vi ) {
	$vi = trim( html_entity_decode( (string) $vi, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	$t  = hh_tl_text( $vi );
	if ( '' !== $t ) {
		return $t;
	}
	$ko    = 'ko' === hh_tl_out();
	$fixed = array(
		'Hoàng Hiệp' => $ko ? '호앙 히엡' : 'Hoang Hiep',
		'Đà Nẵng'    => $ko ? '다낭' : 'Da Nang',
	);
	$name = static function ( $n ) use ( $fixed ) {
		$t = hh_tl_text( $n );
		if ( '' !== $t ) {
			return $t;
		}
		$n = strtr( $n, $fixed );
		// Tên riêng (dự án, địa danh) chỉ còn chữ Latin có dấu: bỏ dấu cho cả 2 thứ tiếng như hướng dẫn dịch.
		return function_exists( 'remove_accents' ) ? remove_accents( $n ) : $n;
	};
	if ( preg_match( '#^(.+?): Bảng giá, chính sách (\d{1,2})/(\d{4})(?: \| Hoàng Hiệp)?$#u', $vi, $m ) ) {
		$when = $ko ? $m[3] . '년 ' . (int) $m[2] . '월' : gmdate( 'F', gmmktime( 0, 0, 0, (int) $m[2], 1, 2000 ) ) . ' ' . $m[3];
		return $name( $m[1] ) . ( $ko ? ': 분양가표·분양 정책 ' : ': Price list & sales policy ' ) . $when . ( $ko ? ' | 호앙 히엡' : ' | Hoang Hiep' );
	}
	$parts = preg_split( '#( \| | – | - |: )#u', $vi, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $i => $p ) {
		if ( 0 === $i % 2 ) {
			$t = isset( $fixed[ $p ] ) ? $fixed[ $p ] : hh_tl_text( $p );
			if ( '' === $t ) {
				return '';
			}
			$parts[ $i ] = $t;
		}
	}
	return implode( '', $parts );
}

/**
 * Trang đang xem (bản Việt tương ứng) có phải đường dẫn chính tắc không: bài / dự án, danh mục, khu vực, chủ đầu tư,
 * trang lưu trữ. Sai (VD thiếu dấu "/" cuối, có ?tham số, trang bị gộp) → không gắn hreflang.
 */
function hh_tl_is_canonical() {
	if ( is_paged() || ( isset( $_SERVER['QUERY_STRING'] ) && '' !== (string) $_SERVER['QUERY_STRING'] ) ) { // phpcs:ignore
		return false;
	}
	$obj = get_queried_object();
	$url = '';
	if ( function_exists( 'hh_cdt_key' ) && get_query_var( 'hh_cdt' ) ) { // Trang chủ đầu tư /chu-dau-tu/…/.
		$url = hh_cdt_key() ? hh_cdt_url( hh_cdt_key() ) : '';
	} elseif ( $obj instanceof WP_Post ) {
		if ( 'publish' !== $obj->post_status ) {
			return false;
		}
		$url = get_permalink( $obj );
	} elseif ( $obj instanceof WP_Term ) {
		$url = get_term_link( $obj );
	} elseif ( $obj instanceof WP_Post_Type ) {
		$url = get_post_type_archive_link( $obj->name );
	} elseif ( $obj instanceof WP_User ) {
		$url = get_author_posts_url( $obj->ID );
	}
	if ( ! $url || is_wp_error( $url ) ) {
		return false;
	}
	return untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) === untrailingslashit( hh_tl_path() ) && '/' === substr( hh_tl_path(), -1 );
}

/** Trang hiện tại có bảng dịch riêng không (để gắn hreflang ở bản tiếng Việt). */
function hh_tl_has_page_dict() {
	$key = preg_replace( '#[^a-z0-9_-]#', '', str_replace( '/', '__', strtolower( trim( hh_tl_path(), '/' ) ) ) );
	if ( '' !== $key && is_file( HH_CRM_DIR . 'tr/duong-dan/' . $key . '.json' ) ) {
		return true;
	}
	$obj = get_queried_object();
	if ( $obj instanceof WP_Post ) {
		return is_file( HH_CRM_DIR . 'tr/' . sanitize_key( $obj->post_type ) . '/' . sanitize_title( $obj->post_name ) . '.json' );
	}
	return is_post_type_archive( 'du-an' );
}

/* Xuất trang: gom HTML rồi dịch. */
add_action(
	'template_redirect',
	static function () {
		if ( ! hh_tl() && ! is_feed() && function_exists( 'hh_lang' ) && 'vi' !== hh_lang() ) {
			$GLOBALS['hh_tl_out'] = hh_lang(); // Trang giới thiệu /en/, /ko/: dịch menu, chân trang, liên kết sang trang dịch.
		}
		if ( hh_tl_out() && ! is_feed() ) {
			ob_start( 'hh_tl_translate_html' );
		}
	},
	0
);

/** Dịch toàn bộ HTML của trang. */
function hh_tl_translate_html( $html ) {
	if ( '' === $html || false === stripos( $html, '<html' ) ) {
		return $html;
	}
	// Lỗi bất kỳ khi dịch (VD trang quá lớn cho biểu thức chính quy): trả trang gốc thay vì lỗi 500.
	try {
		@ini_set( 'pcre.backtrack_limit', '10000000' ); // phpcs:ignore
		$out = hh_tl_translate_html_run( (string) $html );
		return is_string( $out ) && '' !== $out ? $out : $html;
	} catch ( \Throwable $err ) {
		return $html;
	}
}

/** Phần dịch chính của hh_tl_translate_html(). */
function hh_tl_translate_html_run( $html ) {
	$tl = hh_tl_out();
	$h  = static fn( $s ) => html_entity_decode( (string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$e  = static fn( $s ) => htmlspecialchars( (string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8', false );

	// 1) Tiêu đề "Tiền tố <em>Tên</em>" → mẫu câu đúng trật tự ("Premier Village at a glance").
	if ( function_exists( 'hh_lang_heading_patterns' ) ) {
		$pats = hh_lang_heading_patterns();
		$html = preg_replace_callback(
			'#(<h[1-3]\b[^>]*>)(\s*)([^<]+?)(\s*)<em\b([^>]*)>([^<]*)</em>#u',
			static function ( $m ) use ( $pats, $tl, $h, $e ) {
				$pre = trim( preg_replace( '/\s+/u', ' ', $h( $m[3] ) ) );
				$pat = $pats[ $pre ][ 'ko' === $tl ? 1 : 0 ] ?? '';
				if ( '' === $pat ) {
					return $m[0];
				}
				$name  = trim( $h( $m[6] ) );
				$tname = hh_tl_text( $name );
				$parts = explode( '{n}', $pat, 2 );
				return $m[1] . $m[2] . $e( $parts[0] ) . '<em' . $m[5] . '>' . $e( '' !== $tname ? $tname : $name ) . '</em>' . $e( $parts[1] ?? '' );
			},
			$html
		);
	}

	if ( ! is_string( $html ) ) {
		return '';
	}
	// 2) Tách thẻ / chữ; dịch từng đoạn chữ, thuộc tính chữ; giữ liên kết nội bộ trong cùng ngôn ngữ.
	$home  = home_url();
	$hosts = preg_quote( (string) wp_parse_url( $home, PHP_URL_HOST ), '#' );
	$parts = preg_split( '#(<!--.*?-->|<script\b.*?</script>|<style\b.*?</style>|<textarea\b.*?</textarea>|<svg\b.*?</svg>|<[^>]+>)#si', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return '';
	}
	$skip  = 0; // Đang trong vùng translate="no".
	$stack = array();
	foreach ( $parts as $i => $p ) {
		if ( '' === $p ) {
			continue;
		}
		if ( '<' === $p[0] ) {
			if ( preg_match( '#^<(script|style|textarea|svg|!--)#i', $p ) ) {
				// Sơ đồ SVG (bản đồ chọn căn): chỉ dịch chú thích <title> hiện khi rê chuột.
				if ( ! $skip && 0 === stripos( $p, '<svg' ) && false !== stripos( $p, '<title' ) ) {
					$parts[ $i ] = preg_replace_callback(
						'#(<title\b[^>]*>)(.*?)(</title>)#si',
						static function ( $tm2 ) use ( $h, $e ) {
							$t = hh_tl_text( $h( trim( $tm2[2] ) ) );
							return '' !== $t ? $tm2[1] . $e( $t ) . $tm2[3] : $tm2[0];
						},
						$p
					);
				}
				continue;
			}
			if ( preg_match( '#^<([a-z0-9]+)\b#i', $p, $tm ) ) {
				$tag = strtolower( $tm[1] );
				if ( '/' !== substr( $p, -2, 1 ) && ! in_array( $tag, array( 'br', 'img', 'input', 'meta', 'link', 'hr', 'source', 'wbr' ), true ) ) {
					$no = (bool) preg_match( '#\btranslate=["\']no["\']#i', $p );
					$stack[] = array( $tag, $no );
					$skip   += $no ? 1 : 0;
				}
				if ( $skip ) {
					continue;
				}
				// Thuộc tính chữ khách nhìn thấy.
				$p = preg_replace_callback(
					'#\b(placeholder|alt|title|aria-label)=(["\'])(.*?)\2#su',
					static function ( $am ) use ( $h, $e ) {
						$t = hh_tl_text( $h( $am[3] ) );
						return '' !== $t ? $am[1] . '=' . $am[2] . $e( $t ) . $am[2] : $am[0];
					},
					$p
				);
				// Liên kết nội bộ → cùng ngôn ngữ (trừ nút chọn ngôn ngữ có hreflang).
				if ( 'a' === $tag && false === stripos( $p, 'hreflang=' ) ) {
					$p = preg_replace_callback(
						'#\bhref=(["\'])(?:https?://' . $hosts . ')?(/[^"\'\#?]*)([^"\']*)\1#i',
						static function ( $lm ) use ( $tl ) {
							$path = $lm[2];
							if ( '/' === $path || ! hh_tl_path_ok( $path ) ) {
								return '/' === $path ? 'href=' . $lm[1] . home_url( '/' . $tl . '/' ) . $lm[1] : $lm[0];
							}
							return 'href=' . $lm[1] . home_url( '/' . $tl . $path ) . $lm[3] . $lm[1];
						},
						$p
					);
				}
				$parts[ $i ] = $p;
			} elseif ( preg_match( '#^</([a-z0-9]+)#i', $p, $tm ) ) {
				$tag = strtolower( $tm[1] );
				for ( $j = count( $stack ) - 1; $j >= 0; $j-- ) {
					if ( $stack[ $j ][0] === $tag ) {
						foreach ( array_splice( $stack, $j ) as $closed ) {
							$skip -= $closed[1] ? 1 : 0;
						}
						break;
					}
				}
			}
			continue;
		}
		if ( $skip || '' === trim( $p ) ) {
			continue;
		}
		$t = hh_tl_text( $h( $p ) );
		if ( '' !== $t ) {
			preg_match( '/^\s*/u', $p, $lead );
			preg_match( '/\s*$/u', $p, $trail );
			$parts[ $i ] = $lead[0] . $e( $t ) . $trail[0];
		}
	}
	$html = implode( '', $parts );

	// 3) Nút VI · EN · KO: đánh dấu ngôn ngữ đang xem, các nút còn lại trỏ sang cùng trang ở ngôn ngữ đó.
	$html = ! hh_tl() ? $html : preg_replace_callback(
		'#(<nav\b[^>]*\blang-switch\b[^>]*>)(.*?)(</nav>)#si',
		static function ( $m ) use ( $tl ) {
			$names = array( 'vi' => 'Tiếng Việt', 'en' => 'English', 'ko' => '한국어' );
			$out   = '';
			foreach ( $names as $code => $name ) {
				if ( 'vi' !== $code && ! preg_match( '#hreflang=["\']' . $code . '["\']|>\s*' . strtoupper( $code ) . '\s*<#', $m[2] ) && $code !== $tl ) {
					continue;
				}
				$out .= $code === $tl
					? '<span class="lang-switch__item is-active" aria-current="true">' . strtoupper( $code ) . '</span>'
					: '<a class="lang-switch__item" href="' . esc_url( hh_tl_url( $code ) ) . '" hreflang="' . $code . '" lang="' . $code . '" title="' . esc_attr( $name ) . '">' . strtoupper( $code ) . '</a>';
			}
			return $m[1] . $out . $m[3];
		},
		$html
	);

	if ( ! is_string( $html ) ) {
		return '';
	}
	// 4) Thẻ ngôn ngữ của trang.
	$locale = 'ko' === $tl ? 'ko-KR' : 'en-US';
	$html   = preg_replace( '#<html\b([^>]*)\blang=(["\'])[^"\']*\2#i', '<html$1lang="' . $locale . '"', $html, 1 );
	return $html;
}

/* SEO: tiêu đề, mô tả, canonical, og:locale của trang dịch; hreflang ở cả bản Việt lẫn bản dịch. */
foreach ( array( 'rank_math/frontend/title', 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/twitter/twitter_title', 'document_title' ) as $hh_f ) {
	add_filter(
		$hh_f,
		static function ( $v ) {
			if ( ! hh_tl() || ! is_string( $v ) ) {
				return $v;
			}
			$t = hh_tl_title( $v );
			if ( '' === $t && is_singular() ) {
				$t = hh_tl_text( get_the_title() ); // Tiêu đề SEO chưa có bản dịch: dùng tiêu đề bài đã dịch.
				$t = '' !== $t ? $t . ( 'ko' === hh_tl() ? ' | 호앙 히엡' : ' | Hoang Hiep' ) : '';
			}
			return '' !== $t ? $t : $v;
		},
		130
	);
}
foreach ( array( 'rank_math/frontend/description', 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_description' ) as $hh_f ) {
	add_filter(
		$hh_f,
		static function ( $v ) {
			if ( ! hh_tl() || ! is_string( $v ) ) {
				return $v;
			}
			$t = hh_tl_text( $v );
			if ( '' === $t && is_singular() ) {
				$t = hh_tl_text( trim( wp_strip_all_tags( get_the_excerpt() ) ) );
			}
			return '' !== $t ? $t : $v;
		},
		130
	);
}
unset( $hh_f );
add_filter( 'rank_math/frontend/canonical', static fn( $c ) => hh_tl() ? hh_tl_url( hh_tl() ) : $c, 130 );
add_filter( 'rank_math/opengraph/url', static fn( $u ) => hh_tl() ? hh_tl_url( hh_tl() ) : $u, 130 );
add_filter( 'rank_math/opengraph/facebook/og_locale', static fn( $l ) => hh_tl() ? ( 'ko' === hh_tl() ? 'ko_KR' : 'en_US' ) : $l, 130 );
add_action(
	'wp_head',
	static function () {
		// Bản Việt và bản /en/, /ko/ dùng CÙNG điều kiện → hreflang luôn hai chiều (kể cả trang danh mục, khu vực, chủ đầu tư).
		// Chỉ gắn khi trang đang xem là đường dẫn chính tắc (không gắn cho trang sẽ chuyển hướng / trang phụ).
		if ( is_front_page() || is_404() || is_search() || is_feed() || ( function_exists( 'hh_project_en_pair' ) && hh_project_en_pair() ) || ! hh_tl_path_ok( hh_tl_path() ) || ! hh_tl_is_canonical() ) {
			return;
		}
		foreach ( array( 'vi', 'en', 'ko' ) as $code ) {
			printf( "<link rel=\"alternate\" hreflang=\"%s\" href=\"%s\">\n", esc_attr( $code ), esc_url( hh_tl_url( $code ) ) );
		}
		printf( "<link rel=\"alternate\" hreflang=\"x-default\" href=\"%s\">\n", esc_url( hh_tl_url( 'vi' ) ) );
	},
	3
);

/*
 * Phần chèn bằng JavaScript sau khi tải trang (nút chat "Hỏi em nhé", khung chat, popup…): dịch tiếp theo cùng bảng dịch.
 * Chỉ gửi các câu ngắn dùng chung (≤ 80 ký tự) để trang nhẹ; nội dung chính đã dịch sẵn trên máy chủ.
 */
add_action(
	'wp_footer',
	static function () {
		if ( ! hh_tl_out() ) {
			return;
		}
		$i   = 'ko' === hh_tl_out() ? 1 : 0;
		$map = array();
		foreach ( hh_tl_dict() as $vi => $tr ) {
			if ( '' !== $tr[ $i ] && mb_strlen( $vi ) <= 80 ) {
				$map[ $vi ] = $tr[ $i ];
			}
		}
		?>
<script>
(function () {
	var map = <?php echo wp_json_encode( $map, JSON_UNESCAPED_UNICODE ); ?>;
	var norm = function ( s ) { return s.replace( /\s+/g, ' ' ).trim(); };
	var run = function ( root ) {
		if ( root.closest && root.closest( '[translate="no"], script, style' ) ) { return; }
		var w = document.createTreeWalker( root, NodeFilter.SHOW_TEXT ), n, list = [];
		while ( ( n = w.nextNode() ) ) { list.push( n ); }
		list.forEach( function ( t ) { var k = norm( t.nodeValue ); if ( map[ k ] ) { t.nodeValue = t.nodeValue.replace( k, map[ k ] ); } } );
		( root.querySelectorAll ? root.querySelectorAll( '[placeholder],[aria-label],[title]' ) : [] ).forEach( function ( el ) {
			[ 'placeholder', 'aria-label', 'title' ].forEach( function ( a ) { var v = el.getAttribute( a ); if ( v && map[ norm( v ) ] ) { el.setAttribute( a, map[ norm( v ) ] ); } } );
		} );
	};
	var go = function () {
		run( document.body );
		if ( window.MutationObserver ) {
			new MutationObserver( function ( ms ) { ms.forEach( function ( m ) { m.addedNodes.forEach( function ( a ) { if ( a.nodeType === 1 ) { run( a ); } else if ( a.nodeType === 3 && map[ norm( a.nodeValue ) ] ) { a.nodeValue = map[ norm( a.nodeValue ) ]; } } ); } ); } ).observe( document.body, { childList: true, subtree: true } );
		}
	};
	if ( document.readyState === 'loading' ) { document.addEventListener( 'DOMContentLoaded', go ); } else { go(); }
})();
</script>
		<?php
	},
	99
);

// Chuyển hướng nội bộ khi đang xem trang dịch (VD /en/nha-dat/ → /mua-ban/): giữ ngôn ngữ (/en/mua-ban/).
add_filter(
	'wp_redirect',
	static function ( $location ) {
		if ( ! hh_tl() || ! is_string( $location ) ) {
			return $location;
		}
		$p = wp_parse_url( $location );
		if ( ! empty( $p['host'] ) && wp_parse_url( home_url(), PHP_URL_HOST ) !== $p['host'] ) {
			return $location;
		}
		$path = (string) ( $p['path'] ?? '/' );
		if ( ! hh_tl_path_ok( $path ) ) {
			return $location;
		}
		return home_url( '/' . hh_tl() . $path ) . ( isset( $p['query'] ) ? '?' . $p['query'] : '' ) . ( isset( $p['fragment'] ) ? '#' . $p['fragment'] : '' );
	},
	99
);

/** Nhãn của lịch thanh toán (hh_payment_schedule): đợt, mốc, "Đã trả N%", "mỗi tháng × N". */
function hh_tl_pay_terms() {
	$t = array(
		'Đặt cọc:'  => array( 'Deposit:', '계약금:' ),
		'Đặt cọc'   => array( 'Deposit', '계약금' ),
		'Không Vay' => array( 'Without loan', '대출 없음' ),
		'Không vay' => array( 'Without loan', '대출 없음' ),
		'Vay'       => array( 'With bank loan', '은행 대출' ),
		'ký HĐMB'   => array( 'sign SPA', '매매계약 체결' ),
		'bàn giao'  => array( 'handover', '인도' ),
		'nhận GCN'  => array( 'title deed', '소유권 증서 수령' ),
		'mỗi tháng' => array( 'per month', '매월' ),
	);
	for ( $i = 1; $i <= 200; $i++ ) {
		$n                       = $i / 2;
		$vi                      = rtrim( rtrim( number_format( $n, 1, ',', '' ), '0' ), ',' );
		$en                      = rtrim( rtrim( number_format( $n, 1, '.', '' ), '0' ), '.' );
		$t[ 'Đã trả ' . $vi . '%' ] = array( 'Paid ' . $en . '%', '누계 ' . $en . '%' );
	}
	for ( $i = 2; $i <= 36; $i++ ) {
		$t[ 'mỗi tháng × ' . $i ] = array( 'per month × ' . $i, '매월 × ' . $i );
	}
	return $t;
}
