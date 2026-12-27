<?php
/**
 * Spana Tower – ảnh tiến độ tháng 12/2026: 5 ảnh flycam công trường anh Hiệp gửi 27/12/2026
 * (img/spana-tower/spana-tower-tien-do-12-2026-*). Nối thêm vào danh sách ảnh trang Spana Tower (5 ảnh)
 * và trang Penthouse Spana Tower (2 ảnh), không đụng chỗ đã sửa tay. Không ghi số tầng: chưa có xác nhận.
 * Anh Hiệp duyệt "đăng" 27/12/2026.
 */

defined( 'ABSPATH' ) || exit;

/** Ảnh tiến độ 12/2026 cần thêm, theo slug dự án. */
function hh_spana_tien_do_12_2026_lines() {
		$img = static fn( $file, $alt ) => "plugin:img/spana-tower/spana-tower-tien-do-12-2026-$file.jpg | $alt (tiến độ 12/2026) | tiến độ";
		$add = array(
			'spana-tower'           => array(
				$img( 'hai-toa-ben-song-cam-le', 'Hai tòa Spana Tower đang thi công bên sông Cẩm Lệ, cạnh cầu Hòa Xuân' ),
				$img( 'nhin-doc-song-cam-le', 'Spana Tower nhìn dọc sông Cẩm Lệ, cẩu tháp và lưới an toàn phủ kín' ),
				$img( 'hai-ben-duong-dan-cau-hoa-xuan', 'Hai tòa S1, S2 Spana Tower hai bên đường dẫn cầu Hòa Xuân' ),
				$img( 'huong-ve-trung-tam', 'Spana Tower nhìn về hướng trung tâm Đà Nẵng qua sông Cẩm Lệ' ),
				$img( 'flycam-tu-tren-cao', 'Flycam từ trên cao: công trường Spana Tower và khu dân cư Hòa Xuân' ),
			),
			'penthouse-spana-tower' => array(
				$img( 'huong-ve-trung-tam', 'Công trường Spana Tower, nơi có penthouse tầng 22, nhìn về hướng trung tâm Đà Nẵng' ),
				$img( 'hai-toa-ben-song-cam-le', 'Hai tòa Spana Tower bên sông Cẩm Lệ, penthouse nằm ở tầng 22' ),
			),
		);
		return $add;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$add = hh_spana_tien_do_12_2026_lines();
		foreach ( $projects as $i => $p ) {
			$slug = $p['slug'] ?? '';
			if ( ! isset( $add[ $slug ] ) ) {
				continue;
			}
			$cur = (string) ( $p['meta']['hh_p_image_links'] ?? '' );
			if ( false !== strpos( $cur, 'tien-do-12-2026' ) ) {
				continue;
			}
			$projects[ $i ]['meta']['hh_p_image_links'] = trim( $cur . "\n" . implode( "\n", $add[ $slug ] ) );
			// Web đang có đúng danh sách ảnh cũ (chưa sửa tay) → thay bằng danh sách có thêm ảnh tháng 12.
			if ( '' !== $cur ) {
				$projects[ $i ]['fix_meta']['hh_p_image_links'] = array_merge( (array) ( $p['fix_meta']['hh_p_image_links'] ?? array() ), array( $cur ) );
			}
		}
		return $projects;
	},
	61
);

// Web đã sửa danh sách ảnh (bỏ mã căn…) nên fix_meta không khớp: ghi thẳng một lần vào meta đang có, rồi xếp hàng tải ảnh.
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_spana_tien_do_12_2026_apply' ) ) {
			return;
		}
		foreach ( hh_spana_tien_do_12_2026_lines() as $slug => $lines ) {
			$post = get_page_by_path( $slug, OBJECT, 'du-an' );
			if ( ! $post ) {
				continue;
			}
			$cur = (string) get_post_meta( $post->ID, 'hh_p_image_links', true );
			if ( false === strpos( $cur, 'tien-do-12-2026' ) ) {
				update_post_meta( $post->ID, 'hh_p_image_links', trim( $cur . "\n" . implode( "\n", $lines ) ) );
				update_post_meta( $post->ID, '_hh_data_touched', time() );
				if ( function_exists( 'hh_img_links_queue' ) ) {
					hh_img_links_queue( $post->ID );
				}
			}
		}
		update_option( 'hh_spana_tien_do_12_2026_apply', 1, false );
	},
	30
);
