<?php
/**
 * Mặt bằng 3D (bản công khai, chép từ trang CRM – anh Hiệp yêu cầu 22/12/2026).
 * Trình xem ở hh-crm/360/mb3d/: chỉ hiện loại căn + diện tích, nút nhận giá qua Zalo Hoàng Hiệp;
 * không mã căn, không giá, không trạng thái đã bán, không số sale khác.
 * Mỗi dự án thêm 1 nút "Mặt bằng 3D" trong mục Xem 4D / 360 (hh_p_tour_360_more).
 */
defined( 'ABSPATH' ) || exit;

/** slug dự án trên web => mã trình xem. */
function hh_mb3d_map() {
	return array(
		'spana-tower'                         => 'spana',
		's-light-tower'                       => 'slight',
		'cora-tower'                          => 'cora',
		'symphony-5-sun-symphony-residence'   => 'symphony-5',
		'fpt-plaza-4'                         => 'fpt',
		'sun-saphia-residence'                => 'saphia', // tách căn theo màu trên mặt bằng tầng CĐT (23/12/2026)
		'danang-landmark'                     => 'landmark', // vẽ mới từ mặt bằng tầng + vị trí căn đã có trên web
		'fours-tower-f1-thap-tung'            => 'fours/index.html?tw=F1', // trang 360 FourS (bản công khai từ CRM, 23/12/2026)
		'fours-tower-f5-thap-cuc'             => 'fours/index.html?tw=F5',
		'sun-riverpolis'                      => 'lo-dat/index.html?p=sun-riverpolis', // bản đồ lô Nam Hòa Xuân (bản công khai từ CRM, 23/12/2026)
		'dat-nen-dam-sen-sun-riverpolis'      => 'lo-dat/index.html?p=sun-riverpolis',
		'casamia-balanca-hoi-an'              => 'lo-dat/index.html?p=casamia',
		'dat-nen-vo-chi-cong'                 => 'lo-dat/index.html?p=vo-chi-cong',
		'dat-nen-con-dau-hoa-xuan'            => 'lo-dat/index.html?p=neo-city-con-dau',
		'sun-neo-city'                        => 'lo-dat/index.html?p=neo-city-con-dau',
	);
}

function hh_mb3d_url( $pk ) {
	return false !== strpos( $pk, '/' ) ? '360/' . $pk . '&embed=1' : '360/mb3d/index.html?p=' . $pk . '&embed=1';
}

function hh_mb3d_poster( $pk ) {
	if ( 0 === strpos( $pk, 'lo-dat/' ) ) {
		return 'ban-do-lo-' . substr( $pk, strpos( $pk, 'p=' ) + 2 );
	}
	return 'mat-bang-3d-' . ( false !== strpos( $pk, '/' ) ? 'fours-' . strtolower( substr( $pk, -2 ) ) : $pk );
}

function hh_mb3d_line( $pk ) {
	$base  = defined( 'HH_CRM_URL' ) ? HH_CRM_URL : '';
	$label = 0 === strpos( $pk, 'lo-dat/' ) ? 'Bản đồ lô đất' : 'Mặt bằng 3D';
	return $base . hh_mb3d_url( $pk ) . ' | ' . $label . ' | plugin:img/mat-bang-3d/' . hh_mb3d_poster( $pk ) . '.jpg';
}

function hh_mb3d_add( $more, $pk ) {
	$more = (string) $more;
	if ( false !== strpos( $more, hh_mb3d_url( $pk ) ) ) {
		return $more;
	}
	return trim( $more . "\n" . hh_mb3d_line( $pk ) );
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$map = hh_mb3d_map();
		foreach ( $projects as $i => $p ) {
			$s = $p['slug'] ?? '';
			if ( isset( $map[ $s ] ) ) {
				$projects[ $i ]['meta']['hh_p_tour_360_more'] = hh_mb3d_add( $p['meta']['hh_p_tour_360_more'] ?? '', $map[ $s ] );
			}
		}
		return $projects;
	},
	99
);

// Gắn nút vào trang đã có (chạy trong lượt nhập dữ liệu, không chạy lúc tải trang).
add_action(
	'hh_su_after',
	static function () {
		if ( get_option( 'hh_mb3d_v6' ) ) {
			return;
		}
		$ids = array();
		foreach ( hh_mb3d_map() as $slug => $pk ) {
			$p = get_page_by_path( $slug, OBJECT, 'du-an' );
			if ( ! $p ) {
				continue;
			}
			$cur = (string) get_post_meta( $p->ID, 'hh_p_tour_360_more', true );
			$new = hh_mb3d_add( $cur, $pk );
			if ( $new !== $cur ) {
				update_post_meta( $p->ID, 'hh_p_tour_360_more', $new );
				$ids[] = $p->ID;
			}
		}
		if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( $ids );
		}
		update_option( 'hh_mb3d_v6', 1, false );
	},
	35
);
