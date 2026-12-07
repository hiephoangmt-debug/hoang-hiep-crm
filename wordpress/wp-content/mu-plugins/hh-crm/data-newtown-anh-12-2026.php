<?php
/**
 * Newtown Diamond – 2 ảnh dự án anh Hiệp gửi 07/12/2026: toàn cảnh ven biển (sân golf, Cù Lao Chàm) và tòa tháp
 * nhìn dọc Trường Sa. Ảnh thứ 2 màu sắc đã chỉnh mạnh → ghi "ảnh minh hoạ", không ghi là ảnh thực tế.
 */

defined( 'ABSPATH' ) || exit;

function hh_newtown_anh_1226_lines() {
	$f = static fn( $n, $alt ) => "plugin:img/newtown/newtown-diamond-$n.jpg | $alt | thư viện";
	return array(
		$f( 'toan-canh-bien-san-golf-cu-lao-cham', 'Toàn cảnh khu vực Newtown Diamond: các tòa căn hộ gần biển Non Nước, sân golf ven sông, phía xa là Cù Lao Chàm' ),
		$f( 'toa-thap-ven-bien-truong-sa', 'Newtown Diamond nhìn dọc trục Trường Sa – biển phía trái, sân golf phía phải (ảnh minh hoạ)' ),
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'newtown-diamond-da-nang' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$cur = (string) ( $p['meta']['hh_p_image_links'] ?? '' );
			$add = array_filter( hh_newtown_anh_1226_lines(), static fn( $l ) => false === strpos( $cur, explode( ' | ', $l )[0] ) );
			if ( $add ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = trim( $cur . "\n" . implode( "\n", $add ) );
			}
		}
		return $projects;
	},
	99
);

function hh_newtown_anh_1226_apply() {
	if ( get_option( 'hh_newtown_anh_1226' ) ) {
		return;
	}
	$p = get_page_by_path( 'newtown-diamond-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$add   = array_filter( hh_newtown_anh_1226_lines(), static fn( $l ) => false === strpos( $links, explode( ' | ', $l )[0] ) );
	if ( $add ) {
		update_post_meta( $p->ID, 'hh_p_image_links', trim( $links . "\n" . implode( "\n", $add ) ) );
		if ( function_exists( 'hh_img_links_requeue_all' ) ) {
			hh_img_links_requeue_all();
		}
	}
	update_option( 'hh_newtown_anh_1226', 1, false );
}
add_action( 'init', 'hh_newtown_anh_1226_apply', 99 );
