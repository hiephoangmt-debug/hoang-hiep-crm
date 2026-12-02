<?php
/**
 * Khu Sale – bộ slide bài học 20 – 25 trang có hình minh hoạ (anh Hiệp 02/12/2026: "1 nội dung tầm 20-25 slide có hình minh hoạ chi tiết").
 * Mỗi bài: bìa → mục tiêu → nội dung buổi học → từng phần (trang mở phần có hình, trang hình minh hoạ lớn, các trang nội dung
 * có hình minh hoạ bên cạnh) → tóm tắt → thực hành → kiểm tra (câu hỏi + đáp án xáo mỗi lần) → kết thúc.
 * Hình minh hoạ: hình vẽ riêng của bài (khoá Marketing) + bộ biểu tượng tự vẽ chọn theo nội dung từng trang.
 */

defined( 'ABSPATH' ) || exit;

/** Bộ biểu tượng minh hoạ (SVG tự vẽ, 360×360). */
function hh_slide_icon( $k ) {
	$o = '#f2551d';
	$n = '#0e223a';
	$l = '#ffd9c4';
	$b = '#16304f';
	$i = array(
		'phone'    => '<rect x="120" y="60" width="120" height="230" rx="22" fill="' . $n . '"/><rect x="134" y="84" width="92" height="170" rx="8" fill="#fff"/><circle cx="180" cy="270" r="9" fill="' . $o . '"/><path d="M256 120c22 18 22 52 0 70M276 100c36 30 36 80 0 110" stroke="' . $o . '" stroke-width="10" fill="none" stroke-linecap="round"/><rect x="148" y="104" width="64" height="10" rx="5" fill="' . $l . '"/><rect x="148" y="124" width="48" height="10" rx="5" fill="' . $l . '"/>',
		'chat'     => '<rect x="50" y="70" width="190" height="120" rx="24" fill="' . $n . '"/><path d="M90 190l-10 40 50-40z" fill="' . $n . '"/><rect x="130" y="160" width="180" height="110" rx="24" fill="' . $o . '"/><path d="M270 270l10 36-46-36z" fill="' . $o . '"/><g fill="#fff"><circle cx="110" cy="130" r="10"/><circle cx="145" cy="130" r="10"/><circle cx="180" cy="130" r="10"/></g><rect x="160" y="200" width="120" height="12" rx="6" fill="#fff"/><rect x="160" y="224" width="80" height="12" rx="6" fill="#fff"/>',
		'camera'   => '<rect x="60" y="110" width="240" height="160" rx="22" fill="' . $n . '"/><rect x="130" y="84" width="90" height="40" rx="10" fill="' . $n . '"/><circle cx="180" cy="190" r="56" fill="#fff"/><circle cx="180" cy="190" r="38" fill="' . $o . '"/><circle cx="166" cy="176" r="10" fill="#fff" opacity=".8"/><circle cx="266" cy="134" r="9" fill="' . $o . '"/>',
		'video'    => '<rect x="50" y="90" width="210" height="160" rx="22" fill="' . $n . '"/><path d="M260 150l60-36v112l-60-36z" fill="' . $o . '"/><path d="M130 130l60 40-60 40z" fill="#fff"/><rect x="70" y="270" width="170" height="12" rx="6" fill="' . $l . '"/><rect x="70" y="270" width="90" height="12" rx="6" fill="' . $o . '"/>',
		'chart'    => '<rect x="60" y="60" width="240" height="240" rx="22" fill="#fff" stroke="' . $n . '" stroke-width="8"/><rect x="96" y="200" width="36" height="70" rx="6" fill="' . $b . '"/><rect x="152" y="160" width="36" height="110" rx="6" fill="' . $n . '"/><rect x="208" y="110" width="36" height="160" rx="6" fill="' . $o . '"/><path d="M96 160l60-40 50 20 56-50" stroke="' . $o . '" stroke-width="8" fill="none" stroke-linecap="round"/>',
		'money'    => '<rect x="50" y="110" width="260" height="150" rx="18" fill="' . $n . '"/><circle cx="180" cy="185" r="46" fill="' . $o . '"/><text x="180" y="203" text-anchor="middle" font-size="52" font-weight="800" fill="#fff" font-family="Arial">đ</text><circle cx="90" cy="150" r="10" fill="' . $l . '"/><circle cx="270" cy="220" r="10" fill="' . $l . '"/><rect x="70" y="276" width="220" height="14" rx="7" fill="' . $b . '"/>',
		'calendar' => '<rect x="60" y="80" width="240" height="220" rx="20" fill="#fff" stroke="' . $n . '" stroke-width="8"/><rect x="60" y="80" width="240" height="60" rx="20" fill="' . $n . '"/><g fill="' . $l . '"><rect x="90" y="166" width="40" height="34" rx="6"/><rect x="160" y="166" width="40" height="34" rx="6"/><rect x="90" y="226" width="40" height="34" rx="6"/><rect x="160" y="226" width="40" height="34" rx="6"/></g><rect x="230" y="166" width="40" height="34" rx="6" fill="' . $o . '"/><rect x="230" y="226" width="40" height="34" rx="6" fill="' . $l . '"/><rect x="110" y="60" width="16" height="44" rx="8" fill="' . $o . '"/><rect x="234" y="60" width="16" height="44" rx="8" fill="' . $o . '"/>',
		'target'   => '<circle cx="170" cy="190" r="120" fill="#fff" stroke="' . $n . '" stroke-width="10"/><circle cx="170" cy="190" r="80" fill="' . $l . '"/><circle cx="170" cy="190" r="42" fill="' . $o . '"/><path d="M170 190l120-120" stroke="' . $n . '" stroke-width="10" stroke-linecap="round"/><path d="M270 60l40-4-4 40-30 6z" fill="' . $n . '"/>',
		'shield'   => '<path d="M180 50l120 44v86c0 74-52 122-120 140-68-18-120-66-120-140V94z" fill="' . $n . '"/><path d="M180 84l86 32v62c0 54-38 90-86 104z" fill="' . $b . '"/><path d="M128 186l36 36 70-76" stroke="' . $o . '" stroke-width="18" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
		'people'   => '<circle cx="120" cy="130" r="40" fill="' . $b . '"/><rect x="70" y="180" width="100" height="100" rx="40" fill="' . $b . '"/><circle cx="240" cy="130" r="40" fill="' . $o . '"/><rect x="190" y="180" width="100" height="100" rx="40" fill="' . $o . '"/><circle cx="180" cy="110" r="46" fill="' . $n . '"/><rect x="122" y="166" width="116" height="124" rx="46" fill="' . $n . '"/>',
		'search'   => '<circle cx="150" cy="150" r="90" fill="#fff" stroke="' . $n . '" stroke-width="16"/><path d="M216 216l80 80" stroke="' . $n . '" stroke-width="26" stroke-linecap="round"/><rect x="104" y="128" width="92" height="14" rx="7" fill="' . $o . '"/><rect x="104" y="156" width="60" height="14" rx="7" fill="' . $l . '"/>',
		'doc'      => '<path d="M90 50h130l60 60v200H90z" fill="#fff" stroke="' . $n . '" stroke-width="8"/><path d="M220 50v60h60" fill="' . $l . '" stroke="' . $n . '" stroke-width="8"/><g fill="' . $b . '"><rect x="120" y="140" width="130" height="12" rx="6"/><rect x="120" y="170" width="130" height="12" rx="6"/><rect x="120" y="200" width="90" height="12" rx="6"/></g><circle cx="250" cy="260" r="34" fill="' . $o . '"/><path d="M234 260l12 12 22-24" stroke="#fff" stroke-width="8" fill="none" stroke-linecap="round"/>',
		'house'    => '<path d="M60 170l120-100 120 100" stroke="' . $n . '" stroke-width="18" fill="none" stroke-linejoin="round" stroke-linecap="round"/><rect x="90" y="160" width="180" height="140" fill="' . $n . '"/><rect x="156" y="220" width="48" height="80" rx="6" fill="' . $o . '"/><rect x="110" y="190" width="34" height="34" rx="4" fill="' . $l . '"/><rect x="216" y="190" width="34" height="34" rx="4" fill="' . $l . '"/>',
		'key'      => '<circle cx="130" cy="180" r="66" fill="' . $o . '"/><circle cx="130" cy="180" r="28" fill="#fff"/><rect x="186" y="166" width="130" height="28" rx="10" fill="' . $n . '"/><rect x="262" y="194" width="22" height="40" rx="6" fill="' . $n . '"/><rect x="292" y="194" width="22" height="30" rx="6" fill="' . $n . '"/>',
		'bulb'     => '<path d="M180 56c-62 0-102 48-102 100 0 40 24 64 42 84 10 12 14 24 14 36h92c0-12 4-24 14-36 18-20 42-44 42-84 0-52-40-100-102-100z" fill="' . $o . '"/><rect x="134" y="282" width="92" height="20" rx="8" fill="' . $n . '"/><rect x="146" y="308" width="68" height="16" rx="8" fill="' . $n . '"/><path d="M150 170l30 30 30-30" stroke="#fff" stroke-width="10" fill="none" stroke-linecap="round"/>',
		'link'     => '<rect x="50" y="140" width="150" height="80" rx="40" fill="none" stroke="' . $n . '" stroke-width="22"/><rect x="160" y="140" width="150" height="80" rx="40" fill="none" stroke="' . $o . '" stroke-width="22"/>',
	);
	return isset( $i[ $k ] ) ? '<svg viewBox="0 0 360 360" class="ico">' . '<circle cx="180" cy="180" r="176" fill="#eef2f7"/>' . $i[ $k ] . '</svg>' : '';
}

/** Chọn biểu tượng theo nội dung trang. */
function hh_slide_icon_pick( $text, $n = 0 ) {
	$t   = mb_strtolower( $text );
	$map = array(
		'phone'    => 'gọi|điện thoại|zalo|15 phút|nghe máy',
		'chat'     => 'tin nhắn|nhắn|trả lời|hỏi|kịch bản|mẫu câu|từ chối|băn khoăn',
		'camera'   => 'ảnh|chụp|hình',
		'video'    => 'video|tiktok|livestream|quay',
		'chart'    => 'chỉ số|cpl|ctr|cpm|số liệu|đo|pixel|utm|báo cáo|tỷ lệ',
		'money'    => 'giá|tiền|vốn|vay|lãi|thuế|phí|ngân sách|thanh toán|chiết khấu|cọc',
		'calendar' => 'lịch|tuần|ngày|tháng|tiến độ|thời hạn|hạn',
		'target'   => 'mục tiêu|đối tượng|tệp|nhắm|khách hàng tiềm năng|chân dung',
		'shield'   => 'pháp lý|luật|không được|quy định|bảo lãnh|an toàn|sổ',
		'people'   => 'khách|nhóm|người|việt kiều|nước ngoài',
		'search'   => 'google|tìm kiếm|từ khoá|seo',
		'doc'      => 'hợp đồng|hồ sơ|giấy tờ|tài liệu|biểu mẫu|form|công chứng',
		'house'    => 'căn|mặt bằng|dự án|nhà|tầng|bàn giao',
		'link'     => 'liên kết|link|web',
	);
	foreach ( $map as $k => $re ) {
		if ( preg_match( '/' . $re . '/u', $t ) ) {
			return $k;
		}
	}
	$def = array( 'bulb', 'key', 'target', 'people' );
	return $def[ $n % count( $def ) ];
}

/** Cắt nội dung HTML 1 phần thành các khối cấp cao (p, ul, ol, table, div, figure). */
function hh_slide_blocks( $html ) {
	$html = trim( (string) $html );
	if ( '' === $html ) {
		return array();
	}
	$doc = new DOMDocument();
	libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="utf-8"?><div id="r">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();
	$root = $doc->getElementById( 'r' );
	$out  = array();
	if ( ! $root ) {
		return array( $html );
	}
	foreach ( iterator_to_array( $root->childNodes ) as $node ) {
		if ( XML_TEXT_NODE === $node->nodeType && '' === trim( $node->textContent ) ) {
			continue;
		}
		// Khung bước của khoá Marketing: lấy nội dung bên trong.
		if ( XML_ELEMENT_NODE === $node->nodeType && 'div' === $node->nodeName && false !== strpos( (string) $node->getAttribute( 'class' ), 'mk-b' ) ) {
			foreach ( iterator_to_array( $node->childNodes ) as $c ) {
				$h = trim( $doc->saveHTML( $c ) );
				if ( '' !== $h && 'h3' !== $c->nodeName ) {
					$out[] = $h;
				}
			}
			continue;
		}
		$out[] = trim( $doc->saveHTML( $node ) );
	}
	return array_values( array_filter( $out, 'strlen' ) );
}

/** Danh sách dài: chia đôi thành 2 trang. */
function hh_slide_split_list( $block, $max = 5 ) {
	if ( ! preg_match( '#^<(ul|ol)([^>]*)>(.*)</\1>$#isu', trim( $block ), $mm ) ) {
		return array( $block );
	}
	preg_match_all( '#<li[^>]*>.*?</li>#isu', $mm[3], $li );
	$items = $li[0];
	if ( count( $items ) <= $max ) {
		return array( $block );
	}
	$half = (int) ceil( count( $items ) / 2 );
	$a    = '<' . $mm[1] . $mm[2] . '>' . implode( '', array_slice( $items, 0, $half ) ) . '</' . $mm[1] . '>';
	$bstart = 'ol' === strtolower( $mm[1] ) ? ' start="' . ( $half + 1 ) . '"' : '';
	$b    = '<' . $mm[1] . $mm[2] . $bstart . '>' . implode( '', array_slice( $items, $half ) ) . '</' . $mm[1] . '>';
	return array( $a, $b );
}

/** Bộ slide bài học. Trả [tiêu đề, slides] như hh_slide_lesson(). */
function hh_slide_lesson_v2( $slug ) {
	$core = function_exists( 'hh_sale_core_lessons' ) ? hh_sale_core_lessons() : array();
	if ( ! isset( $core[ $slug ] ) ) {
		return null;
	}
	list( $title, $group, $body ) = $core[ $slug ];
	$body = preg_replace( array( '#<(style|script)\b[^>]*>.*?</\1>#is', '#<!--mko-->.*?<!--/mko-->#s', '#<!--mkc-->.*?<!--/mkc-->#s' ), '', (string) $body );
	// Bài có ô tính thử (script) – trên slide thay bằng ghi chú.
	$body = preg_replace( '#<div class="mk-calc">.*?</div>\s*</div>\s*</div>\s*<div class="mk-out"[^>]*></div>#is', '<p class="mk-tip">Ô tính thử CPL có trong bài học trên Khu Sale – mở bài để nhập số của bạn.</p>', $body );

	// Mục tiêu.
	$goal = '';
	if ( preg_match( '#<div class="mk-goal">(.*?)</div>#is', $body, $g ) ) {
		$goal = trim( wp_strip_all_tags( preg_replace( '#<b>[^<]*</b>#', '', $g[1] ) ) );
		$goal = mb_strtoupper( mb_substr( $goal, 0, 1 ) ) . mb_substr( $goal, 1 );
		$body = str_replace( $g[0], '', $body );
	}
	// Các phần theo tiêu đề nhỏ (h3).
	$parts = preg_split( '#<h3[^>]*>(.*?)</h3>#isu', $body, -1, PREG_SPLIT_DELIM_CAPTURE );
	$intro = trim( (string) array_shift( $parts ) );
	$secs  = array();
	for ( $i = 0; $i + 1 < count( $parts ); $i += 2 ) {
		$secs[] = array( trim( wp_strip_all_tags( $parts[ $i ] ) ), $parts[ $i + 1 ] );
	}
	// Bài không chia tiêu đề nhỏ: mỗi mục của danh sách chính (dl / ol / ul ≥ 4 mục) thành 1 phần.
	if ( count( $secs ) < 3 ) {
		$list = array();
		if ( preg_match( '#<dl[^>]*>(.*?)</dl>#isu', $body, $dl ) && preg_match_all( '#<dt[^>]*>(.*?)</dt>\s*<dd[^>]*>(.*?)</dd>#isu', $dl[1], $pp, PREG_SET_ORDER ) && count( $pp ) >= 3 ) {
			foreach ( $pp as $x ) {
				$list[] = array( trim( preg_replace( '/^\d+\.\s*/u', '', wp_strip_all_tags( $x[1] ) ) ), '<p>' . $x[2] . '</p>' );
			}
			$cut = $dl[0];
		} elseif ( preg_match( '#<(ol|ul)[^>]*>(.*?)</\1>#isu', $body, $ol ) && preg_match_all( '#<li[^>]*>(.*?)</li>#isu', $ol[2], $pp ) && count( $pp[1] ) >= 4 ) {
			foreach ( $pp[1] as $li ) {
				$t      = preg_match( '#^\s*<b>(.*?)</b>\s*[:–-]?\s*(.*)$#isu', $li, $bm ) ? array( wp_strip_all_tags( $bm[1] ), $bm[2] ) : array( hh_slide_cut( $li, 60 ), $li );
				$list[] = array( trim( $t[0], " :–-" ), '<p>' . $t[1] . '</p>' );
			}
			$cut = $ol[0];
		}
		if ( $list ) {
			$pos   = strpos( $body, $cut );
			$intro = trim( substr( $body, 0, $pos ) );
			$after = trim( substr( $body, $pos + strlen( $cut ) ) );
			$secs  = $list;
			if ( '' !== wp_strip_all_tags( $after ) ) {
				$secs[] = array( 'Ghi nhớ', $after );
			}
		}
	}
	if ( '' === $goal ) {
		$first = $intro ? $intro : ( $secs[0][1] ?? '' );
		$goal  = hh_slide_cut( $first, 200 );
	}

	$S   = array();
	$S[] = array( 'cover', $title, '<p class="eyb">Đào tạo sale · ' . esc_html( $group ) . '</p><h1>' . esc_html( $title ) . '</h1><p class="by">Hoàng Hiệp · Khu Sale</p>', '' );
	$S[] = array( 'ill', 'Mục tiêu buổi học', '<p class="big">' . esc_html( $goal ) . '</p>', '', hh_slide_icon( 'target' ) );
	if ( $secs ) {
		$half = (int) ceil( count( $secs ) / 2 );
		$col  = static fn( $a, $o ) => '<ol class="toc" start="' . ( $o + 1 ) . '">' . implode( '', array_map( static fn( $x ) => '<li>' . esc_html( preg_replace( '/^Bước \d+ – /u', '', $x[0] ) ) . '</li>', $a ) ) . '</ol>';
		$S[]  = array( 'sec', 'Nội dung buổi học', count( $secs ) > 4 ? '<div class="cols">' . $col( array_slice( $secs, 0, $half ), 0 ) . $col( array_slice( $secs, $half ), $half ) . '</div>' : $col( $secs, 0 ) );
	}
	if ( '' !== trim( wp_strip_all_tags( $intro ) ) && false === strpos( $goal, hh_slide_cut( $intro, 60 ) ) ) {
		$S[] = array( 'ill', $title, '<div class="rich">' . force_balance_tags( $intro ) . '</div>', '', hh_slide_icon( 'bulb' ) );
	}

	// Từng phần: trang mở phần (đủ chỗ thì), hình minh hoạ lớn, các trang nội dung có hình bên cạnh.
	// Bộ slide còn ngắn (dưới 20 trang): chia nội dung nhỏ hơn – ít chữ hơn mỗi trang, chữ to dễ đọc.
	$quiz0 = function_exists( 'hh_sale_core_questions' ) ? count( array_filter( hh_sale_core_questions(), static fn( $q ) => ( $q[4] ?? '' ) === $slug ) ) : 0;
	foreach ( array( array( 380, 5 ), array( 240, 3 ), array( 150, 2 ) ) as $lv ) {
	list( $lim, $lmax ) = $lv;
	$body_slides = array();
	$openers     = array();
	foreach ( $secs as $k => $sec ) {
		list( $st, $html ) = $sec;
		$name   = preg_replace( '/^Bước \d+ – /u', '', $st );
		$num    = $k + 1;
		$ico    = hh_slide_icon_pick( $st . ' ' . wp_strip_all_tags( $html ), $k );
		$openers[ count( $body_slides ) ] = array( 'part', $st, '<p class="eyb">Phần ' . $num . ' / ' . count( $secs ) . '</p><h1>' . esc_html( $name ) . '</h1>', '', hh_slide_icon( $ico ) );
		$text = array();
		$len  = 0;
		$flush = static function () use ( &$text, &$len, &$body_slides, $st, $ico ) {
			// Câu dẫn ngắn kết thúc bằng ":" ở cuối trang → chuyển sang trang sau cùng bảng / danh sách nó dẫn.
			$carry = array();
			if ( count( $text ) > 1 ) {
				$last = end( $text );
				$lt   = trim( wp_strip_all_tags( $last ) );
				if ( mb_strlen( $lt ) < 140 && ':' === mb_substr( $lt, -1 ) ) {
					$carry = array( array_pop( $text ) );
				}
			}
			if ( $text ) {
				$body_slides[] = array( 'ill', $st, '<div class="rich">' . force_balance_tags( implode( '', $text ) ) . '</div>', '', hh_slide_icon( $ico ) );
			}
			$text = $carry;
			$len  = $carry ? mb_strlen( wp_strip_all_tags( $carry[0] ) ) : 0;
		};
		foreach ( hh_slide_blocks( $html ) as $blk ) {
			if ( 0 === stripos( $blk, '<figure' ) ) {
				$flush();
				$cap           = preg_match( '#<figcaption>(.*?)</figcaption>#is', $blk, $c ) ? wp_strip_all_tags( $c[1] ) : '';
				$svg           = preg_match( '#<svg.*</svg>#is', $blk, $sv ) ? $sv[0] : '';
				$body_slides[] = array( 'fig', $st, '<div class="figbox">' . $svg . '</div>' . ( $cap ? '<p class="figcap">' . esc_html( $cap ) . '</p>' : '' ) );
				continue;
			}
			foreach ( hh_slide_split_list( $blk, $lmax ) as $piece ) {
				$l    = mb_strlen( wp_strip_all_tags( $piece ) );
				$tbl  = false !== stripos( $piece, '<table' );
				$lead = 1 === count( $text ) && $len < 220; // Câu dẫn ngắn đứng trước bảng: giữ chung 1 trang.
				if ( $text && ( $len + $l > $lim || ( $tbl && ! $lead ) ) ) {
					$flush();
				}
				$text[] = $piece;
				$len   += $l;
				if ( $tbl ) {
					$flush();
				}
			}
		}
		$flush();
	}
	if ( count( $S ) + count( $body_slides ) + count( $openers ) + 3 + min( $quiz0, 8 ) + ( $quiz0 ? 1 : 0 ) >= 20 ) {
		break;
	}
	}

	// Chèn trang mở phần khi bộ slide còn ngắn (mục tiêu 20 – 25 trang).
	$quiz = function_exists( 'hh_sale_core_questions' ) ? array_values( array_filter( hh_sale_core_questions(), static fn( $q ) => ( $q[4] ?? '' ) === $slug ) ) : array();
	shuffle( $quiz );
	$base = count( $S ) + count( $body_slides ) + 3 + ( $quiz ? 1 : 0 ); // + tóm tắt, thực hành, kết thúc (+ trang mở kiểm tra).
	$nq   = max( min( count( $quiz ), 5 ), min( count( $quiz ), 8, 30 - $base ) ); // Luôn giữ ít nhất 5 câu (nếu có), bộ slide tối đa khoảng 30 trang.
	$room = 20 - ( $base + $nq );
	$ins  = array();
	foreach ( $openers as $pos => $op ) {
		if ( $room <= 0 ) {
			break;
		}
		$ins[ $pos ] = $op;
		--$room;
	}
	$i = 0;
	foreach ( $body_slides as $pos => $sl ) {
		if ( isset( $ins[ $pos ] ) ) {
			$S[] = $ins[ $pos ];
		}
		$S[] = $sl;
		++$i;
	}
	if ( $secs ) {
		$S[] = array( 'key', 'Tóm tắt bài', hh_slide_ul( array_map( static fn( $x ) => $x[0], $secs ), 8, 110, true ) );
	}
	$S[] = array( 'ill', 'Thực hành ngay', hh_slide_ul( array( 'Chọn 1 dự án đang bán, áp dụng lần lượt từng phần vừa học.', 'Làm xong gửi kết quả (bài đăng, ảnh chụp màn hình, số liệu) vào nhóm để anh Hiệp góp ý.', 'Vào Khu Sale → bài học này → "Kiểm tra bài này", đạt từ 80%.' ), 3, 150, true ), '', hh_slide_icon( 'key' ) );
	if ( $nq ) {
		$S[] = array( 'part', 'Kiểm tra nhanh', '<p class="eyb">Kiểm tra</p><h1>Kiểm tra nhanh</h1><p class="sub">' . $nq . ' câu – cả nhóm trả lời trước, bấm tiếp để hiện đáp án.</p>', '', hh_slide_icon( 'doc' ) );
		foreach ( array_slice( $quiz, 0, $nq ) as $k => $q ) {
			$S[] = hh_slide_quiz( $q, $k + 1, $nq );
		}
	}
	$S[] = array( 'end', 'Kết thúc', '<h1>Hết bài!</h1><p class="sub">Vào Khu Sale → Đào tạo → "' . esc_html( $title ) . '" → Kiểm tra bài này.</p>', '' );
	return array( $title, $S );
}
