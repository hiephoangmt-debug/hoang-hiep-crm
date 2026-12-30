<?php
/**
 * Thay ảnh trong thư viện (wp-content/uploads) bằng bản đã sửa đặt trong plugin, ngay khi xuất trang.
 * Dùng khi ảnh gốc có thông tin không được đăng (VD mã căn) – anh Hiệp 30/12/2026.
 * Mỗi dòng: tên file gốc (không đuôi, không kích thước) => đường dẫn ảnh mới trong hh-crm/img/.
 * Thay cả bản gốc, các bản thu nhỏ (-1024x724) và bản .webp.
 */

defined( 'ABSPATH' ) || exit;

function hh_anh_thay_upload_map() {
	return array(
		'mat-bang-tang-dien-hinh-toa-a1-cora-tower-20' => 'img/sun-neo-city/cora-tower-mat-bang-tang-3a-24-toa-a1.jpg',
		'mat-bang-tang-3a-24-toa-a2-cora-tower-24'     => 'img/sun-neo-city/cora-tower-mat-bang-tang-3a-24-toa-a2.jpg',
	);
}

/** Đổi mọi URL uploads của các ảnh trong danh sách sang ảnh mới. */
function hh_anh_thay_upload_html( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, '/wp-content/uploads/' ) ) {
		return $html;
	}
	foreach ( hh_anh_thay_upload_map() as $goc => $moi ) {
		if ( false === strpos( $html, $goc ) ) {
			continue;
		}
		$html = preg_replace(
			'#https?://[^"\'\s,)]*/wp-content/uploads/\d{4}/\d{2}/' . preg_quote( $goc, '#' ) . '(?:-\d+x\d+)?\.(?:jpe?g|png)(?:\.webp)?#i',
			HH_CRM_URL . $moi,
			$html
		);
	}
	return $html;
}

add_action(
	'template_redirect',
	static function () {
		if ( is_admin() || is_feed() || wp_doing_ajax() ) {
			return;
		}
		ob_start( 'hh_anh_thay_upload_html' );
	},
	-1
);
