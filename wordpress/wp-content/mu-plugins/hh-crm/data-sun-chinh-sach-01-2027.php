<?php
/**
 * Chiết khấu thanh toán sớm (TTS) tháng 01/2027 các dự án Sun Group Đà Nẵng – chủ đầu tư thông báo 26/12/2026,
 * điều chỉnh DUY NHẤT mức TTS trong tháng 01/2027 (thanh toán muộn nhất 25/01/2027); các ưu đãi khác giữ nguyên.
 * Chạy sau bộ lọc tháng 12/2026 (99) và S-Light (100): thay các dòng "Thanh toán sớm …" đang hiện trên web.
 * Giá trị đang có trên web (kết quả các bộ lọc trước) được thêm vào fix_meta để được phép thay.
 * Không ghi hoa hồng đại lý, mã căn.
 */

defined( 'ABSPATH' ) || exit;

/** slug => [ [ nhóm (rỗng nếu chung), [ [mức, %], … ] ], … ]. */
function hh_sun_tts_01_2027() {
	$f15 = array(
		array( 'Căn ký thủ tục trước 08/8/2026', array( array( '95%', '11,5%' ), array( '70%', '4,5%' ), array( '50%', '1%' ) ) ),
		array( 'Căn ký thủ tục từ 08/8/2026', array( array( '95%', '8%' ), array( '70%', '1,5%' ) ) ),
	);
	$f2  = array( array( 'Tòa F2', array( array( '95%', '10%' ), array( '70%', '3,5%' ), array( '50%', '1%' ) ) ) );
	return array(
		'symphony-5-sun-symphony-residence' => array( array( '', array( array( '95%', '9%' ), array( '70%', '2%' ) ) ) ),
		'fours-tower-f1-thap-tung'          => $f15,
		'fours-tower-f5-thap-cuc'           => $f15,
		'fours-tower-f2-thap-mai'           => array( array( '', $f2[0][1] ) ),
		'fours-tower'                       => array( array( 'Tòa F1, F5 – ' . mb_strtolower( $f15[0][0] ), $f15[0][1] ), array( 'Tòa F1, F5 – ' . mb_strtolower( $f15[1][0] ), $f15[1][1] ), $f2[0] ),
		'spana-tower'                       => array( array( '', array( array( '95%', '5%' ) ) ) ),
		'cora-tower'                        => array( array( 'Căn hộ & shop khối đế', array( array( '95%', '6,5%' ) ) ) ),
		's-light-tower'                     => array( array( '', array( array( '95%', '8,5%' ), array( '70%', '2%' ) ) ) ),
		'sun-solar-residence'               => array( array( '', array( array( '95%', '8,5%' ), array( '70%', '3%' ), array( '50%', '1%' ) ) ) ),
		'sun-symphony-residence'            => array(
			array( 'Căn hộ Symphony 1, 2, 3', array( array( '95%', '8%' ) ) ),
			array( 'Shop khối đế Symphony 1, 2, 3', array( array( '95%', '10%' ), array( '70%', '5%' ), array( '50%', '3,5%' ) ) ),
		),
		'the-sonata-sun-symphony'           => array( array( '', array( array( '95%', '3%' ) ) ) ),
		'sun-cosmo-residence'               => array( array( 'Shop khối đế The Panoma', array( array( '95%', '6%' ), array( '70%', '1%' ) ) ) ),
	);
}

/** Dòng chính sách: "Thanh toán sớm tháng 01/2027 (hạn 25/01)[ – nhóm]: 95% chiết khấu 9% · 70% chiết khấu 2%". */
function hh_sun_tts_01_lines( $groups ) {
	$out = array();
	foreach ( $groups as $g ) {
		$parts = array();
		foreach ( $g[1] as $r ) {
			$parts[] = $r[0] . ' chiết khấu ' . $r[1];
		}
		$out[] = 'Thanh toán sớm tháng 01/2027 (hạn 25/01)' . ( '' !== $g[0] ? ' – ' . $g[0] : '' ) . ': ' . implode( ' · ', $parts );
	}
	return $out;
}

/** Dòng bảng chiết khấu: "Phương án | Hạn thanh toán | Chiết khấu | Cách tính". */
function hh_sun_tts_01_rows( $groups ) {
	$out = array();
	foreach ( $groups as $g ) {
		foreach ( $g[1] as $r ) {
			$out[] = 'Thanh toán sớm ' . $r[0] . ( '' !== $g[0] ? ' (' . $g[0] . ')' : '' ) . ' | Trước 25/01/2027 | ' . $r[1] . ' thanh toán sớm | Cộng dồn với ưu đãi khác đang áp dụng theo phiếu tính giá';
		}
	}
	return $out;
}

/** Các trường riêng của S-Light và Spana (đặt ở bộ lọc tháng 12): đổi mức, hạn và ví dụ tính tiền. */
function hh_sun_tts_01_custom() {
	return array(
		's-light-tower' => array(
			'hh_p_offer_title'    => array( 'Thanh toán sớm 95% chiết khấu 9,5% – hạn 25/12/2026' => 'Thanh toán sớm 95% chiết khấu 8,5% – hạn 25/01/2027' ),
			'hh_p_offer_note'     => array(
				'thanh toán sớm 95% còn khoảng 2,73 tỷ; thanh toán sớm 70% khoảng 2,94 tỷ' => 'thanh toán sớm 95% (tháng 01/2027) còn khoảng 2,76 tỷ; thanh toán sớm 70% khoảng 2,95 tỷ',
			),
			'hh_p_discount_table' => array(
				'Thanh toán sớm 95% | Trước 25/12/2026 | ≈ 14,8% | Early Bird 3% → không vay 3% → thanh toán sớm 9,5%' => 'Thanh toán sớm 95% | Trước 25/01/2027 | ≈ 13,9% | Early Bird 3% → không vay 3% → thanh toán sớm 8,5%',
				'| Trước 25/12/2026 | ≈ 8,3% | Early Bird 3% → không vay 3% → thanh toán sớm 2,5%' => '| Trước 25/01/2027 | ≈ 7,8% | Early Bird 3% → không vay 3% → thanh toán sớm 2%',
			),
		),
		'spana-tower'   => array(
			'hh_p_payment'     => array(
				'80% trước 25/12/2026' => '80% trước 25/01/2027',
				'Chiết khấu thêm 5,5% (tháng 12/2026)' => 'Chiết khấu thêm 5% (tháng 01/2027)',
			),
			'hh_p_price_table' => array( 'thanh toán sớm 95% còn khoảng 2,13 tỷ' => 'thanh toán sớm 95% (tháng 01/2027) còn khoảng 2,14 tỷ' ),
		),
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$all    = hh_sun_tts_01_2027();
		$custom = hh_sun_tts_01_custom();
		foreach ( $projects as $i => $p ) {
			$slug = $p['slug'] ?? '';
			if ( empty( $all[ $slug ] ) ) {
				continue;
			}
			$changes = array();
			$cur_pol = (string) ( $p['meta']['hh_p_policy'] ?? '' );
			$changes['hh_p_policy'] = str_replace( 'Thông tin tham khảo 12/2026', 'Thông tin tham khảo 01/2027', hh_sun_tts_12_swap( $cur_pol, hh_sun_tts_01_lines( $all[ $slug ] ) ) );
			$cur_tab = (string) ( $p['meta']['hh_p_discount_table'] ?? '' );
			if ( '' !== trim( $cur_tab ) && empty( $custom[ $slug ]['hh_p_discount_table'] ) ) {
				$changes['hh_p_discount_table'] = hh_sun_tts_12_swap( $cur_tab, hh_sun_tts_01_rows( $all[ $slug ] ) );
			}
			foreach ( $custom[ $slug ] ?? array() as $key => $map ) {
				$cur = (string) ( $p['meta'][ $key ] ?? '' );
				if ( '' !== $cur ) {
					$changes[ $key ] = strtr( $cur, $map );
				}
			}
			foreach ( $changes as $key => $val ) {
				$cur = (string) ( $p['meta'][ $key ] ?? '' );
				if ( $val === $cur ) {
					continue;
				}
				$projects[ $i ]['meta'][ $key ] = $val;
				$old = array_filter( array_merge( (array) ( $p['fix_meta'][ $key ] ?? array() ), '' !== $cur ? array( $cur ) : array() ) );
				if ( $old ) {
					$projects[ $i ]['fix_meta'][ $key ] = array_values( array_unique( $old ) );
				}
			}
		}
		return $projects;
	},
	101
);

/**
 * Áp một lần lên dữ liệu đang có trên web (26/12/2026): bộ lọc trên chỉ thay khi giá trị trên web khớp đúng bản cũ,
 * một số trang lệch vài ký tự nên chưa được thay. Ở đây đọc giá trị thật của từng trang và thay các dòng "Thanh toán sớm …".
 */
add_action(
	'init',
	static function () {
		if ( 1 <= (int) get_option( 'hh_tts_01_2027_apply' ) ) {
			return;
		}
		$all    = hh_sun_tts_01_2027();
		$custom = hh_sun_tts_01_custom();
		foreach ( $all as $slug => $groups ) {
			$post = get_page_by_path( $slug, OBJECT, 'du-an' );
			if ( ! $post ) {
				continue;
			}
			$pol = (string) get_post_meta( $post->ID, 'hh_p_policy', true );
			if ( '' !== $pol ) {
				$new = str_replace( 'Thông tin tham khảo 12/2026', 'Thông tin tham khảo 01/2027', hh_sun_tts_12_swap( $pol, hh_sun_tts_01_lines( $groups ) ) );
				if ( $new !== $pol ) {
					update_post_meta( $post->ID, 'hh_p_policy', $new );
				}
			}
			$tab = (string) get_post_meta( $post->ID, 'hh_p_discount_table', true );
			if ( '' !== trim( $tab ) && empty( $custom[ $slug ]['hh_p_discount_table'] ) ) {
				$new = hh_sun_tts_12_swap( $tab, hh_sun_tts_01_rows( $groups ) );
				if ( $new !== $tab ) {
					update_post_meta( $post->ID, 'hh_p_discount_table', $new );
				}
			}
			foreach ( $custom[ $slug ] ?? array() as $key => $map ) {
				$cur = (string) get_post_meta( $post->ID, $key, true );
				$new = strtr( $cur, $map );
				if ( '' !== $cur && $new !== $cur ) {
					update_post_meta( $post->ID, $key, $new );
				}
			}
			clean_post_cache( $post->ID );
		}
		update_option( 'hh_tts_01_2027_apply', 1, false );
	},
	30
);
