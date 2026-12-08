<?php
/**
 * Trang "Chính sách & bảng tính giá" (/chinh-sach-bang-tinh/): mỗi dự án một thẻ gồm chính sách bán hàng đang áp dụng,
 * nút mở bảng tính giá (/du-an/<dự án>/bang-tinh/) và danh sách bài "Chính sách bán hàng" theo từng tháng của dự án đó.
 * Kèm: phiếu tính giá Excel của chủ đầu tư đóng gói trong plugin (thư mục ptg/) được tự nạp vào bảng tính từng dự án
 * khi bấm "Nhập / cập nhật dữ liệu" (chỉ khi ô file của dự án còn trống hoặc vẫn là file web tự nạp lần trước).
 * Tự tạo trang một lần khi quản trị viên vào trang quản trị; xóa trang thì không tự tạo lại.
 */

defined( 'ABSPATH' ) || exit;

const HH_CSBT_SLUG = 'chinh-sach-bang-tinh';
const HH_CSBT_CAT  = 'Chính sách bán hàng';

/** Dự án hiện trên trang, theo thứ tự (dự án chưa có chính sách thì ẩn). */
function hh_csbt_projects() {
	return apply_filters(
		'hh_csbt_projects',
		array( 'sun-saphia-residence', 'spana-tower', 'cora-tower', 's-light-tower', 'fours-tower-f1-thap-tung', 'fours-tower-f5-thap-cuc', 'fours-tower-f2-thap-mai', 'sun-solar-residence', 'symphony-5-sun-symphony-residence', 'sun-symphony-residence', 'the-sonata-sun-symphony', 'sun-cosmo-residence', 'sun-costa-residence' )
	);
}

/**
 * Phiếu tính giá đóng gói trong plugin: slug dự án => danh sách file trong hh-crm/ptg/.
 * Đổi tên file (VD thêm tháng) khi có phiếu mới → web nạp lại.
 */
function hh_units_bundled_files() {
	return apply_filters( 'hh_units_bundled_files', array() );
}

/** Nạp phiếu tính giá đóng gói vào bảng tính dự án (gọi cuối "Nhập / cập nhật dữ liệu"). Trả về số dự án đã nạp. */
function hh_units_import_bundled() {
	if ( ! function_exists( 'hh_units_refresh' ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$done = 0;
	foreach ( hh_units_bundled_files() as $slug => $files ) {
		$post = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $post ) {
			continue;
		}
		$key  = implode( ',', $files );
		$auto = (string) get_post_meta( $post->ID, '_hh_units_auto', true );
		$cur  = (string) get_post_meta( $post->ID, 'hh_p_units_file', true );
		$mine = (string) get_post_meta( $post->ID, '_hh_units_auto_ids', true );
		if ( $auto === $key || ( '' !== $cur && $cur !== $mine ) ) {
			continue; // Đã nạp bản này, hoặc anh đã tự chọn file khác.
		}
		$ids = array();
		foreach ( $files as $f ) {
			$src = HH_CRM_DIR . 'ptg/' . $f;
			if ( ! is_readable( $src ) ) {
				continue;
			}
			$up = wp_upload_bits( wp_basename( $f ), null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( ! empty( $up['error'] ) ) {
				continue;
			}
			$id = wp_insert_attachment(
				array(
					'post_mime_type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
					'post_title'     => preg_replace( '/\.xlsx?$/i', '', wp_basename( $f ) ),
					'post_status'    => 'inherit',
				),
				$up['file'],
				$post->ID
			);
			if ( $id && ! is_wp_error( $id ) ) {
				$ids[] = (int) $id;
			}
		}
		if ( ! $ids ) {
			continue;
		}
		update_post_meta( $post->ID, 'hh_p_units_file', implode( ',', $ids ) );
		update_post_meta( $post->ID, '_hh_units_auto_ids', implode( ',', $ids ) );
		update_post_meta( $post->ID, '_hh_units_auto', $key );
		hh_units_refresh( $post->ID );
		++$done;
	}
	return $done;
}

/** Bài "Chính sách bán hàng" của 1 dự án, mới nhất trước. */
function hh_csbt_posts( $project_id, $limit = 6 ) {
	$cat = get_term_by( 'name', HH_CSBT_CAT, 'category' );
	if ( ! $cat ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'cat'            => (int) $cat->term_id,
			'posts_per_page' => $limit,
			'meta_key'       => 'hh_post_project', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => (string) $project_id, // phpcs:ignore WordPress.DB.SlowDBQuery
			'no_found_rows'  => true,
		)
	);
}

/** Nhóm một dòng chính sách để trình bày theo khối (ưu đãi / thanh toán sớm / thanh toán & vay / khác). */
function hh_csbt_group( $line ) {
	$l = mb_strtolower( $line );
	if ( preg_match( '/^thanh toán sớm tháng/u', $l ) ) {
		return 'tts';
	}
	if ( preg_match( '/^(theo )?(csbh|csưđ|chính sách)|^(căn hộ|shop|penthouse)[^:]*– *(csbh|csưđ)/u', $l ) && ! preg_match( '/chiết khấu|quà|%/u', $l ) ) {
		return 'base';
	}
	if ( preg_match( '/^(vay ngân hàng|đặt cọc|giãn tiến độ|sun early key|thanh toán sớm hơn)/u', $l ) ) {
		return 'tt';
	}
	if ( preg_match( '/^chiết khấu tính trên/u', $l ) ) {
		return 'khac';
	}
	if ( preg_match( '/chiết khấu thêm|quà|ưu đãi|early bird|nội thất|tặng|đặc quyền|miễn phí|điểm thưởng|tích điểm/u', $l ) ) {
		return 'ud';
	}
	if ( preg_match( '/đặt cọc|vay ngân hàng|tiến độ|early key|bảo lãnh|ký quỹ|thanh toán sớm hơn/u', $l ) ) {
		return 'tt';
	}
	return preg_match( '/chiết khấu|hỗ trợ/u', $l ) ? 'ud' : 'khac';
}

/** Tách dòng "Thanh toán sớm tháng 12/2026 (hạn 25/12)[ – nhóm]: 95% chiết khấu 9,5% · …" → [ nhóm, [ [mức, %], … ] ]. */
function hh_csbt_parse_tts( $line ) {
	if ( ! preg_match( '/^Thanh toán sớm[^:–]*?(?:\s+–\s+([^:]+))?:\s*(.+)$/u', $line, $m ) ) {
		return null;
	}
	preg_match_all( '/(\d+%)\s*chiết khấu\s*([\d,]+%)/u', $m[2], $r, PREG_SET_ORDER );
	return $r ? array( trim( (string) $m[1] ), array_map( static fn( $x ) => array( $x[1], $x[2] ), $r ) ) : null;
}

/** Bảng tóm tắt chiết khấu thanh toán sớm của mọi dự án (đọc từ dòng "Thanh toán sớm tháng …" trong chính sách). */
function hh_csbt_tts_table( $cards ) {
	$rows  = array();
	$title = '';
	foreach ( $cards as $c ) {
		foreach ( $c['policy'] as $line ) {
			$t = hh_csbt_parse_tts( $line );
			if ( ! $t ) {
				continue;
			}
			if ( ! $title && preg_match( '/^(Thanh toán sớm tháng [^:–]+?)(?:\s+–|:)/u', $line, $tm ) ) {
				$title = $tm[1];
			}
			$cells = array();
			foreach ( $t[1] as $r ) {
				$cells[ $r[0] ] = $r[1];
			}
			$key = '' !== $t[0] ? $t[0] . '|' . wp_json_encode( $cells ) : $c['slug'];
			if ( '' !== $t[0] && isset( $rows[ $key ] ) ) { // Cùng nhóm, cùng mức (VD FourS F1, F5) → gộp 1 dòng.
				$rows[ $key ][3][] = $c;
				continue;
			}
			$rows[ $key ] = array( $c, $t[0], $cells, array( $c ) );
		}
	}
	if ( ! $rows ) {
		return '';
	}
	$out  = '<section class="hh-csbt__sum"><h2>' . esc_html( $title ? $title : 'Chiết khấu thanh toán sớm' ) . '</h2>';
	$out .= '<p class="hh-csbt__sum-note">Thanh toán sớm 95% / 70% / 50% giá trị căn được chiết khấu thêm theo bảng dưới, cộng dồn với ưu đãi khác của dự án. Ô trống: dự án không áp dụng mức đó.</p>';
	// Lưới div (không dùng <table>): giao diện tự đổi mọi bảng thành thẻ dọc trên điện thoại, bảng này cần giữ dạng hàng – cột.
	$out .= '<div class="hh-csbt__grid" role="table"><div class="hh-csbt__row hh-csbt__row--h" role="row"><span role="columnheader">Dự án</span><span role="columnheader">TT 95%</span><span role="columnheader">TT 70%</span><span role="columnheader">TT 50%</span></div>';
	foreach ( $rows as $r ) {
		$names = implode( ', ', array_map( static fn( $x ) => '<a href="#' . esc_attr( $x['slug'] ) . '">' . esc_html( $x['short'] ) . '</a>', $r[3] ) );
		$out  .= '<div class="hh-csbt__row" role="row"><span class="n" role="cell">' . $names . ( '' !== $r[1] ? '<small>' . esc_html( $r[1] ) . '</small>' : '' ) . '</span>';
		foreach ( array( '95%', '70%', '50%' ) as $k ) {
			$out .= isset( $r[2][ $k ] ) ? '<span class="v" role="cell">' . esc_html( $r[2][ $k ] ) . '</span>' : '<span class="e" role="cell">–</span>';
		}
		$out .= '</div>';
	}
	return $out . '</div></section>';
}

/** Khung kêu gọi liên hệ (Zalo + gọi), có đếm ngược tới hạn thanh toán sớm nếu có. */
function hh_csbt_cta( $zalo, $deadline, $head, $text ) {
	$phone = function_exists( 'hoanghiep_opt' ) ? hoanghiep_opt( 'hh_phone' ) : '0904 567 009';
	$tel   = function_exists( 'hoanghiep_tel' ) ? hoanghiep_tel() : '0904567009';
	$out   = '<div class="hh-csbt__cta">';
	if ( $deadline ) {
		$out .= '<p class="hh-csbt__cd" data-hh-deadline="' . esc_attr( $deadline ) . '">⏳ Hạn thanh toán sớm: <strong>' . esc_html( wp_date( 'd/m/Y', strtotime( $deadline ) ) ) . '</strong><span class="hh-csbt__left"></span></p>';
	}
	$out .= '<p class="hh-csbt__cta-h">' . esc_html( $head ) . '</p><p class="hh-csbt__cta-t">' . esc_html( $text ) . '</p>';
	$out .= '<p class="hh-csbt__cta-b"><a class="btn btn--gold" href="' . esc_url( $zalo ) . '" target="_blank" rel="noopener">Nhận phiếu tính giá qua Zalo</a><a class="btn btn--ghost" href="tel:' . esc_attr( $tel ) . '">Gọi ' . esc_html( $phone ) . '</a></p>';
	return $out . '</div>';
}

add_shortcode(
	'hh_chinh_sach_bang_tinh',
	static function () {
		$zalo  = 'https://zalo.me/' . preg_replace( '/\D/', '', function_exists( 'hoanghiep_opt' ) ? hoanghiep_opt( 'hh_zalo' ) : '0904567009' );
		$cat   = get_term_by( 'name', HH_CSBT_CAT, 'category' );
		$cards = array();
		foreach ( hh_csbt_projects() as $slug ) {
			$p = get_page_by_path( $slug, OBJECT, 'du-an' );
			if ( ! $p || 'publish' !== $p->post_status ) {
				continue;
			}
			$policy = array_values( array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $p->ID, 'hh_p_policy', true ) ) ) ) );
			if ( ! $policy ) {
				continue;
			}
			$title = get_the_title( $p );
			$short = trim( preg_replace( array( '/\s+(Đà Nẵng|Hòa Xuân)$/u', '/^FourS Tower (F\d).*$/u', '/\s+–\s+Sun Symphony Residence$/u' ), array( '', 'FourS $1', '' ), $title ) );
			$cards[] = array( 'p' => $p, 'slug' => $slug, 'title' => $title, 'short' => $short, 'policy' => $policy );
		}

		$out  = '<div class="hh-csbt">';
		$out .= '<p class="hh-csbt__intro">Chính sách bán hàng đang áp dụng của từng dự án, cập nhật theo tháng. Bấm <strong>Bảng tính giá</strong> để chọn phương án thanh toán và xem số tiền từng đợt. Thông tin tham khảo – liên hệ để nhận phiếu tính giá căn cụ thể.</p>';
		if ( $cards ) {
			$out .= '<nav class="hh-csbt__nav" aria-label="Chọn dự án">';
			foreach ( $cards as $c ) {
				$out .= '<a href="#' . esc_attr( $c['slug'] ) . '">' . esc_html( $c['short'] ) . '</a>';
			}
			$out .= '</nav>';
		}
		$deadline = '';
		foreach ( $cards as $c ) {
			foreach ( $c['policy'] as $line ) {
				if ( ! $deadline && preg_match( '/^Thanh toán sớm tháng \d+\/(\d{4}) \(hạn (\d{1,2})\/(\d{1,2})\)/u', $line, $dm ) ) {
					$deadline = sprintf( '%04d-%02d-%02d', $dm[1], $dm[3], $dm[2] );
				}
			}
		}
		if ( $deadline && strtotime( $deadline . ' 23:59:59' ) < time() ) {
			$deadline = ''; // Đã qua hạn – không đếm ngược.
		}
		$out .= hh_csbt_tts_table( $cards );
		$out .= hh_csbt_cta( $zalo, $deadline, 'Muốn biết căn mình chọn còn bao nhiêu sau chiết khấu?', 'Gửi Hiệp dự án và loại căn anh chị quan tâm – Hiệp gửi phiếu tính giá đã trừ đủ quà tặng, chiết khấu không vay và chiết khấu thanh toán sớm đang áp dụng, kèm số tiền từng đợt.' );

		foreach ( $cards as $c ) {
			$p     = $c['p'];
			$slug  = $c['slug'];
			$thumb = get_the_post_thumbnail_url( $p->ID, 'medium_large' );
			$calc  = function_exists( 'hh_units_data' ) && hh_units_data( $p->ID ) ? hh_units_url( $p->ID ) : '';
			$posts = hh_csbt_posts( $p->ID );
			if ( ! $posts && 'fours-tower-f5-thap-cuc' === $slug ) { // F1, F5 chung chính sách – dùng bài của F1.
				$f1    = get_page_by_path( 'fours-tower-f1-thap-tung', OBJECT, 'du-an' );
				$posts = $f1 ? hh_csbt_posts( $f1->ID ) : array();
			}
			$groups = array( 'base' => array(), 'tts' => array(), 'ud' => array(), 'tt' => array(), 'khac' => array() );
			foreach ( $c['policy'] as $line ) {
				$groups[ hh_csbt_group( $line ) ][] = $line;
			}
			$out .= '<section class="hh-csbt__card" id="' . esc_attr( $slug ) . '">';
			$out .= '<header class="hh-csbt__head">';
			if ( $thumb ) {
				$out .= '<a class="hh-csbt__img" href="' . esc_url( get_permalink( $p ) ) . '"><img src="' . esc_url( $thumb ) . '" alt="' . esc_attr( $c['title'] ) . '" loading="lazy"></a>';
			}
			$out .= '<div><h2><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $c['title'] ) . '</a></h2>';
			if ( $groups['base'] ) {
				$out .= '<p class="hh-csbt__base">' . esc_html( implode( ' · ', $groups['base'] ) ) . '</p>';
			}
			$out .= '<p class="hh-csbt__btns">' . ( $calc
				? '<a class="btn btn--gold" href="' . esc_url( $calc ) . '">Bảng tính giá</a>'
				: '<a class="btn btn--gold" href="' . esc_url( $zalo ) . '" target="_blank" rel="noopener">Báo giá căn đã trừ chiết khấu</a>' );
			$out .= '<a class="btn btn--ghost" href="' . esc_url( get_permalink( $p ) ) . '">Trang dự án</a></p></div></header>';

			foreach ( $groups['tts'] as $line ) {
				$t = hh_csbt_parse_tts( $line );
				if ( ! $t ) {
					$groups['ud'][] = $line;
					continue;
				}
				$head  = preg_match( '/^(Thanh toán sớm tháng [^:–]+?)(?:\s+–|:)/u', $line, $tm ) ? $tm[1] : 'Thanh toán sớm';
				$out  .= '<div class="hh-csbt__tts"><p>' . esc_html( $head ) . ( '' !== $t[0] ? ' · <strong>' . esc_html( $t[0] ) . '</strong>' : '' ) . '</p><div class="hh-csbt__chips">';
				foreach ( $t[1] as $r ) {
					$out .= '<span><small>Thanh toán ' . esc_html( $r[0] ) . '</small><b>' . esc_html( $r[1] ) . '</b></span>';
				}
				$out .= '</div></div>';
			}
			if ( $groups['ud'] ) {
				$out .= '<div class="hh-csbt__g"><h3>Ưu đãi</h3><ul>';
				foreach ( $groups['ud'] as $line ) {
					$out .= '<li>' . esc_html( $line ) . '</li>';
				}
				$out .= '</ul></div>';
			}
			$more = array_merge( $groups['tt'], $groups['khac'] );
			if ( $more ) {
				$out .= '<details class="hh-csbt__more"><summary>Thanh toán, vay & lưu ý (' . count( $more ) . ')</summary><ul>';
				foreach ( $more as $line ) {
					$out .= '<li>' . esc_html( $line ) . '</li>';
				}
				$out .= '</ul></details>';
			}
			if ( $posts ) {
				$out .= '<details class="hh-csbt__months"><summary>Chính sách các tháng (' . count( $posts ) . ' bài)</summary><ul>';
				foreach ( $posts as $post ) {
					$out .= '<li><a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a> <small>' . esc_html( get_the_date( 'd/m/Y', $post ) ) . '</small></li>';
				}
				$out .= '</ul></details>';
			}
			$out .= '</section>';
		}
		if ( $cards ) {
			$out .= hh_csbt_cta( $zalo, '', 'Chưa biết chọn dự án nào?', 'Nói Hiệp ngân sách và mục đích (ở, cho thuê hay đầu tư) – Hiệp so sánh giúp 2 – 3 căn phù hợp nhất theo chính sách đang áp dụng, gửi phiếu tính giá từng căn để anh chị cân nhắc.' );
			$out .= '<script>(function(){var e=document.querySelectorAll("[data-hh-deadline]");for(var i=0;i<e.length;i++){var d=new Date(e[i].getAttribute("data-hh-deadline")+"T23:59:59+07:00"),n=Math.ceil((d-new Date())/864e5),s=e[i].querySelector(".hh-csbt__left");if(n<0){e[i].style.display="none";}else if(s){s.textContent=n===0?" · hôm nay là ngày cuối":" · còn "+n+" ngày";}}})();</script>';
		}
		if ( $cat ) {
			$out .= '<p class="hh-csbt__all"><a href="' . esc_url( get_category_link( $cat ) ) . '">Xem tất cả bài Chính sách bán hàng →</a></p>';
		}
		return '<span id="hh-csbt-top"></span>' . $out . '</div>';
	}
);

/** Tạo trang (một lần). */
function hh_csbt_ensure_page() {
	if ( get_option( 'hh_csbt_page_created' ) || ! current_user_can( 'publish_pages' ) ) {
		return;
	}
	if ( ! get_page_by_path( HH_CSBT_SLUG ) ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Chính sách bán hàng & bảng tính giá',
				'post_name'    => HH_CSBT_SLUG,
				'post_content' => '[hh_chinh_sach_bang_tinh]',
				'post_excerpt' => 'Chính sách bán hàng từng tháng và bảng tính giá căn hộ các dự án Sun Group Đà Nẵng: Sun Saphia, Spana, Cora, S-Light, FourS – chiết khấu, thanh toán sớm, vay ngân hàng, tiến độ.',
			),
			true
		);
		if ( is_wp_error( $id ) || ! $id ) {
			return;
		}
	}
	if ( function_exists( 'hh_news_category' ) ) {
		hh_news_category( HH_CSBT_CAT );
	}
	update_option( 'hh_csbt_page_created', 1, false );
}
add_action( 'admin_init', 'hh_csbt_ensure_page' );

/** Trang đã xuất bản thì trả về link, chưa có thì rỗng (menu không có link chết). */
function hh_csbt_url() {
	static $url = null;
	if ( null === $url ) {
		$page = get_page_by_path( HH_CSBT_SLUG );
		$url  = ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
	}
	return $url;
}

add_action(
	'wp_head',
	static function () {
		if ( ! is_page( HH_CSBT_SLUG ) ) {
			return;
		}
		echo '<style id="hh-csbt">'
			. '.hh-csbt{--c1:#0b2545;--c2:#f26b1d;--bg:#f5f7fb;--ln:#e3e8f0;text-align:left}.hh-csbt li,.hh-csbt p{text-align:left!important;hyphens:none}'
			. '.hh-csbt__intro{font-size:16px;margin:0 0 14px}'
			. '.hh-csbt__nav{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 18px}.hh-csbt__nav a{padding:7px 12px;border:1px solid var(--ln);border-radius:999px;background:#fff;font-size:14px;font-weight:600;color:var(--c1);text-decoration:none}.hh-csbt__nav a:hover{border-color:var(--c2);color:var(--c2)}'
			. '.hh-csbt__sum{background:var(--bg);border-radius:14px;padding:16px;margin:0 0 22px}.hh-csbt__sum h2{margin:0 0 4px;font-size:21px}.hh-csbt__sum-note{font-size:14px;color:#556;margin:0 0 10px}'
			. '.hh-csbt__grid{background:#fff;border-radius:10px;overflow:hidden;font-size:15px}.hh-csbt__row{display:grid;grid-template-columns:minmax(0,1fr) 72px 72px 72px;align-items:center;border-top:1px solid var(--ln)}.hh-csbt__row>span{padding:8px}'
			. '.hh-csbt__row--h{background:var(--c1);color:#fff;font-weight:600;border-top:0}.hh-csbt__row--h span{text-align:center;white-space:nowrap}.hh-csbt__row--h span:first-child{text-align:left}'
			. '.hh-csbt__row .n a{font-weight:600;color:var(--c1)}.hh-csbt__row .n small{display:block;color:#667;font-size:12.5px;line-height:1.3}.hh-csbt__row .v{text-align:center;font-weight:700;color:var(--c2);font-size:16px;white-space:nowrap}.hh-csbt__row .e{text-align:center;color:#bbb}'
			. '.hh-csbt__card{background:#fff;border:1px solid var(--ln);border-radius:14px;box-shadow:0 4px 14px rgba(11,37,69,.05);padding:12px;margin:0 0 14px;scroll-margin-top:90px}'
			. '.hh-csbt__head{display:grid;grid-template-columns:150px 1fr;gap:12px;align-items:center;margin:0 0 10px}.hh-csbt__img img{width:100%;height:96px;object-fit:cover;border-radius:10px;display:block}.hh-csbt__head h2{margin:0 0 4px;font-size:19px;line-height:1.25}'
			. '.hh-csbt__base{margin:0 0 6px;font-size:13px;color:#667;line-height:1.4}.hh-csbt__btns{display:flex;gap:6px;flex-wrap:wrap;margin:0}.hh-csbt__btns .btn{padding:7px 12px;font-size:13.5px}'
			. '.hh-csbt__tts{background:#fff5ee;border:1px solid #fbd5bd;border-radius:10px;padding:8px 10px;margin:0 0 8px;display:flex;flex-wrap:wrap;align-items:center;gap:6px 10px}.hh-csbt__tts p{margin:0;font-weight:600;color:var(--c1);font-size:13.5px;flex:1 1 100%}'
			. '.hh-csbt__chips{display:flex;flex-wrap:wrap;gap:6px}.hh-csbt__chips span{background:#fff;border:1px solid #fbd5bd;border-radius:8px;padding:3px 9px;display:flex;align-items:baseline;gap:5px}.hh-csbt__chips small{font-size:12px;color:#667}.hh-csbt__chips b{font-size:17px;color:var(--c2)}'
			. '.hh-csbt__g{background:var(--bg);border-radius:10px;padding:8px 10px;margin:0 0 8px}.hh-csbt__g h3{margin:0 0 4px;font-size:12px;letter-spacing:.04em;text-transform:uppercase;color:var(--c2)}'
			. '.hh-csbt__g ul,.hh-csbt__more ul{margin:0;padding-left:18px}.hh-csbt__g li,.hh-csbt__more li{margin:2px 0;font-size:14px;line-height:1.45}'
			. '.hh-csbt__more,.hh-csbt__months{margin:0 0 6px;font-size:14px;border:1px solid var(--ln);border-radius:10px;padding:7px 10px}.hh-csbt__more summary,.hh-csbt__months summary{cursor:pointer;font-weight:600;color:var(--c1)}.hh-csbt__more ul,.hh-csbt__months ul{margin-top:6px}.hh-csbt__months ul{padding-left:18px}.hh-csbt__months small{color:#777}'
			. '@media(max-width:700px){.hh-csbt__head{grid-template-columns:96px 1fr;gap:10px;align-items:start}.hh-csbt__img img{height:84px}.hh-csbt__head h2{font-size:17px}.hh-csbt__btns .btn{padding:6px 10px;font-size:13px}.hh-csbt__sum{padding:12px;margin-left:-4px;margin-right:-4px}.hh-csbt__grid{font-size:14px}.hh-csbt__row{grid-template-columns:minmax(0,1fr) 54px 54px 54px}.hh-csbt__row>span{padding:6px 5px}.hh-csbt__row--h span{font-size:12.5px}.hh-csbt__row .v{font-size:15px}.hh-csbt__nav a{padding:5px 10px;font-size:13px}}'
			. '.hh-csbt__cta{background:linear-gradient(135deg,#0b2545,#163a66);color:#fff;border-radius:14px;padding:16px;margin:0 0 20px;box-shadow:0 8px 22px rgba(11,37,69,.18)}.hh-csbt__cta p{margin:0}'
			. '.hh-csbt__cd{display:inline-block;background:#f26b1d;color:#fff;border-radius:999px;padding:4px 12px;font-size:13.5px;margin:0 0 10px!important}.hh-csbt__cd strong{color:#fff}'
			. '.hh-csbt__cta-h{font-size:19px;font-weight:700;line-height:1.3;margin:0 0 6px!important;color:#fff}.hh-csbt__cta-t{font-size:14.5px;line-height:1.5;color:#dbe4f0;margin:0 0 12px!important}'
			. '.hh-csbt__cta-b{display:flex;flex-wrap:wrap;gap:8px}.hh-csbt__cta-b .btn{padding:10px 16px;font-size:15px}.hh-csbt__cta-b .btn--ghost{background:transparent;color:#fff;border:1px solid rgba(255,255,255,.6)}'
			. '@media(max-width:700px){.hh-csbt__cta{padding:14px;margin-left:-4px;margin-right:-4px}.hh-csbt__cta-h{font-size:17px}.hh-csbt__cta-b .btn{flex:1 1 100%;text-align:center}}'
			. '</style>' . "\n";
	}
);
