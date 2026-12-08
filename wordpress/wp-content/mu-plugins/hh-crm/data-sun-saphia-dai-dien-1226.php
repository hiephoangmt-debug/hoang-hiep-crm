<?php
/**
 * Sun Saphia Residence – ảnh đại diện mới anh Hiệp chọn 08/12/2026: poster "Chính thức công bố Early Bird 3%"
 * của chủ đầu tư (Sun Property), phối cảnh tòa tháp ven sông Hàn. Đặt làm ảnh đại diện (cũng vào Thư viện ảnh).
 */

defined( 'ABSPATH' ) || exit;

function hh_saphia_dai_dien_1226_lines() {
	return array(
		'plugin:img/sun-saphia/sun-saphia-residence-early-bird-3-phan-tram.jpg | Sun Saphia Residence Đà Nẵng chính thức công bố ưu đãi Early Bird 3% – phối cảnh tòa tháp ven sông Hàn | đại diện',
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'sun-saphia-residence' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$cur = (string) ( $p['meta']['hh_p_image_links'] ?? '' );
			$add = array_filter( hh_saphia_dai_dien_1226_lines(), static fn( $l ) => false === strpos( $cur, explode( ' | ', $l )[0] ) );
			if ( $add ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = trim( $cur . "\n" . implode( "\n", $add ) );
			}
		}
		return $projects;
	},
	99
);

function hh_saphia_dai_dien_1226_apply() {
	if ( get_option( 'hh_saphia_dai_dien_1226' ) ) {
		return;
	}
	$p = get_page_by_path( 'sun-saphia-residence', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$add   = array_filter( hh_saphia_dai_dien_1226_lines(), static fn( $l ) => false === strpos( $links, explode( ' | ', $l )[0] ) );
	if ( $add ) {
		update_post_meta( $p->ID, 'hh_p_image_links', trim( $links . "\n" . implode( "\n", $add ) ) );
		if ( function_exists( 'hh_img_links_requeue_all' ) ) {
			hh_img_links_requeue_all();
		}
	}
	update_option( 'hh_saphia_dai_dien_1226', 1, false );
}
add_action( 'init', 'hh_saphia_dai_dien_1226_apply', 99 );
