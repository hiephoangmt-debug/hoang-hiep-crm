<?php
/**
 * Furama Villas – ảnh anh Hiệp gửi 08/12/2026: Furama Resort Đà Nẵng nhìn từ trên cao (khu phòng mái ngói đỏ,
 * hồ bơi, bãi biển Non Nước – Mỹ Khê), liền kề khu biệt thự Furama Villas. Ảnh thật, không logo/chữ chìm.
 */

defined( 'ABSPATH' ) || exit;

function hh_furama_anh_1226_lines() {
	return array(
		'plugin:img/furama/furama-resort-da-nang-toan-canh-bai-bien-non-nuoc.jpg | Furama Resort Đà Nẵng nhìn từ trên cao: khu phòng mái ngói đỏ giữa vườn dừa, hồ bơi và bãi biển Non Nước – Mỹ Khê, liền kề khu Furama Villas | thư viện',
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'furama-villas-da-nang' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$cur = (string) ( $p['meta']['hh_p_image_links'] ?? '' );
			$add = array_filter( hh_furama_anh_1226_lines(), static fn( $l ) => false === strpos( $cur, explode( ' | ', $l )[0] ) );
			if ( $add ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = trim( $cur . "\n" . implode( "\n", $add ) );
			}
		}
		return $projects;
	},
	99
);

function hh_furama_anh_1226_apply() {
	if ( get_option( 'hh_furama_anh_1226' ) ) {
		return;
	}
	$p = get_page_by_path( 'furama-villas-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$add   = array_filter( hh_furama_anh_1226_lines(), static fn( $l ) => false === strpos( $links, explode( ' | ', $l )[0] ) );
	if ( $add ) {
		update_post_meta( $p->ID, 'hh_p_image_links', trim( $links . "\n" . implode( "\n", $add ) ) );
		if ( function_exists( 'hh_img_links_requeue_all' ) ) {
			hh_img_links_requeue_all();
		}
	}
	update_option( 'hh_furama_anh_1226', 1, false );
}
add_action( 'init', 'hh_furama_anh_1226_apply', 99 );
