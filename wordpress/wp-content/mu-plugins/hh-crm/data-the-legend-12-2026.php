<?php
/**
 * The Legend Đà Nẵng – cập nhật tiến độ 1/12/2026: 3 ảnh flycam công trường anh Hiệp gửi
 * (kết cấu thân đã lên trên tầng 11 theo số tầng đánh dấu trên lưới che).
 * Chạy sau data-the-legend-11-2026.php (ưu tiên 98): ô tiến độ / danh sách ảnh đang đúng bản cũ thì thay; anh đã sửa tay thì giữ.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$im   = static fn( $f, $alt, $where, $title = '' ) => "plugin:img/the-legend/the-legend-da-nang-$f.jpg | $alt | $where" . ( $title ? " | $title" : '' );
		$imgs = array(
			$im( 'tien-do-12-2026-flycam-cau-rong-song-han', 'Tiến độ The Legend Đà Nẵng 12/2026 – flycam công trường bên cầu Rồng và sông Hàn, kết cấu thân đã lên trên tầng 11', 'tiến độ', 'Thực tế 12/2026' ),
			$im( 'tien-do-12-2026-flycam-mat-tien-vo-van-kiet', 'Tiến độ The Legend 12/2026 – khối công trình mặt tiền Võ Văn Kiệt, hướng cầu Rồng', 'tiến độ', 'Thực tế 12/2026' ),
			$im( 'tien-do-12-2026-flycam-nhin-ve-hai-chau', 'Tiến độ The Legend 12/2026 – công trường bên cầu Rồng, nhìn qua sông Hàn về trung tâm Hải Châu', 'tiến độ', 'Thực tế 12/2026' ),
		);
		$progress = "28/2/2025 | Khởi công\nTháng 6/2025 | Thi công tầng hầm (ảnh flycam thực tế)\nTháng 10/2025 | Hoàn thành khoảng 70% dầm, sàn, cột, vách hầm B2; thi công đào hầm B3\n1/12/2026 | Kết cấu thân đã lên trên tầng 11 (ảnh flycam thực tế)\n31/12/2026 | Cất nóc (dự kiến theo chính sách bán hàng)\nQuý IV/2027 | Hoàn thành (dự kiến)\n31/3/2028 | Bàn giao căn hộ (dự kiến)";
		foreach ( $projects as $i => $p ) {
			if ( 'the-legend-da-nang' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			foreach ( array( 'hh_p_progress', 'hh_p_image_links' ) as $k ) {
				$cur                 = (string) ( $p['meta'][ $k ] ?? '' );
				$p['fix_meta'][ $k ] = (array) ( $p['fix_meta'][ $k ] ?? array() );
				if ( '' !== $cur ) {
					$p['fix_meta'][ $k ][] = $cur; // Bản cũ (web tự nhập) → được thay.
				}
			}
			$p['meta']['hh_p_progress']    = $progress;
			$p['meta']['hh_p_image_links'] = trim( (string) ( $p['meta']['hh_p_image_links'] ?? '' ) . "\n" . implode( "\n", $imgs ) );
			$projects[ $i ] = $p;
		}
		return $projects;
	},
	99
);
