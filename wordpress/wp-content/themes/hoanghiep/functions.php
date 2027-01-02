<?php
/**
 * Hoàng Hiệp theme setup.
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'HH_CRM_VERSION' ) ) {
	add_action(
		'admin_notices',
		fn() => print '<div class="notice notice-error"><p>Giao diện Hoàng Hiệp cần plugin <strong>Hoàng Hiệp CRM</strong>: vào <a href="' . esc_url( admin_url( 'plugin-install.php?tab=upload' ) ) . '">Plugin → Cài mới → Tải plugin lên</a>, chọn file <code>hoang-hiep-crm.zip</code> rồi bấm Kích hoạt.</p></div>'
	);
	// Ngoài website: hiện trang thông báo thay vì lỗi.
	add_filter( 'template_include', fn() => get_theme_file_path( 'no-plugin.php' ), 99 );
	return;
}

require get_theme_file_path( 'inc/customizer.php' );
require get_theme_file_path( 'inc/components.php' );
require get_theme_file_path( 'inc/project-extras.php' );
require get_theme_file_path( 'inc/lang-strings.php' );
require get_theme_file_path( 'inc/content-tables.php' );
require get_theme_file_path( 'inc/project-inline-css.php' );
require get_theme_file_path( 'inc/landing.php' );
require get_theme_file_path( 'inc/ban-giao-minh-hoa.php' );
require get_theme_file_path( 'inc/can-giua-luoi.php' );
require get_theme_file_path( 'inc/khu-vuc-thu-tu.php' );
require get_theme_file_path( 'inc/listing-detail.php' );
require get_theme_file_path( 'inc/seo.php' );

add_action( 'after_setup_theme', 'hoanghiep_setup' );
function hoanghiep_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 260, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'hh-card', 720, 480, true );
	add_image_size( 'hh-hero', 1920, 900, true );

	register_nav_menus(
		array(
			'primary' => 'Menu chính',
			'footer'  => 'Menu chân trang',
		)
	);
}

/**
 * Giao diện / plugin lên phiên bản mới → xoá toàn bộ bộ nhớ đệm LiteSpeed (cả bản điện thoại),
 * để khách không còn thấy trang cũ sau khi cập nhật.
 */
add_action( 'init', 'hoanghiep_purge_on_update', 99 );
function hoanghiep_purge_on_update() {
	$now = wp_get_theme()->get( 'Version' ) . '|' . ( defined( 'HH_CRM_VERSION' ) ? HH_CRM_VERSION : '' );
	if ( get_option( 'hoanghiep_cache_ver' ) === $now ) {
		return;
	}
	update_option( 'hoanghiep_cache_ver', $now, true );
	if ( function_exists( 'hh_cache_purge_full' ) ) {
		return; // Plugin Hoàng Hiệp CRM tự xoá đệm đúng trang sau mỗi lần cập nhật (không xoá toàn bộ mỗi bản).
	}
	do_action( 'litespeed_purge_all' );
}

add_action( 'wp_enqueue_scripts', 'hoanghiep_assets' );
function hoanghiep_assets() {
	$ver = wp_get_theme()->get( 'Version' );
	// Font Be Vietnam Pro / Playfair Display tự host trong assets/fonts (khai báo đầu main.css) – không gọi Google Fonts.
	// Thêm thời điểm sửa file vào phiên bản để trình duyệt / cache tải bản mới ngay sau khi cập nhật.
	wp_enqueue_style( 'hoanghiep', get_theme_file_uri( 'assets/css/main.css' ), array(), $ver . '.' . filemtime( get_theme_file_path( 'assets/css/main.css' ) ) );
	if ( is_singular( 'bat-dong-san' ) ) { // Trang chi tiết tin rao (17/11/2026).
		wp_enqueue_style( 'hoanghiep-tin-rao', get_theme_file_uri( 'assets/css/tin-rao.css' ), array( 'hoanghiep' ), $ver . '.' . filemtime( get_theme_file_path( 'assets/css/tin-rao.css' ) ) );
	}
	wp_enqueue_script( 'hoanghiep', get_theme_file_uri( 'assets/js/main.js' ), array(), $ver . '.' . filemtime( get_theme_file_path( 'assets/js/main.js' ) ), array( 'strategy' => 'defer' ) );
	// Trang dự án: giao diện kiểu landing (mẫu The Poet) – tắt từng dự án bằng "Giao diện trang" = "Giao diện cũ".
	if ( hoanghiep_du_an_moi() ) {
		wp_enqueue_style( 'hoanghiep-du-an-moi', get_theme_file_uri( 'assets/css/du-an-moi.css' ), array( 'hoanghiep' ), $ver . '.' . filemtime( get_theme_file_path( 'assets/css/du-an-moi.css' ) ) );
	}
}

/** Trang dự án dùng giao diện mới (kiểu landing) – mặc định bật. */
function hoanghiep_du_an_moi() {
	return is_singular( 'du-an' ) && 'chuan' === get_post_meta( get_queried_object_id(), 'hh_p_layout', true ); // Mặc định dùng mẫu landing tự động (inc/landing.php); "Chuẩn" = giao diện web kiểu mới.
}
add_filter(
	'body_class',
	static function ( $classes ) {
		if ( hoanghiep_du_an_moi() ) {
			$classes[] = 'du-an-moi';
		}
		// Màu hợp mệnh Mộc (thanh menu, chân trang, khối đăng ký xanh lá rừng): cả web khi bật trang chủ 2027, chỉ trang chủ khi xem thử ?giao-dien=2027.
		if ( ( defined( 'HH_HOME_2027' ) && HH_HOME_2027 ) || ( is_front_page() && function_exists( 'hh_home_2027' ) && hh_home_2027() ) ) {
			$classes[] = 'hh27';
		}
		return $classes;
	}
);

/** Tải trước font chữ chính (đoạn văn + tiêu đề) để chữ hiện ngay, không nhảy bố cục. */
add_action(
	'wp_head',
	static function () {
		foreach ( array( 'be-vietnam-pro-400-latin', 'be-vietnam-pro-400-vietnamese', 'playfair-display-700-latin' ) as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/' . $font . '.woff2' ) ) );
		}
	},
	2
);

/** Script theo dõi gửi dữ liệu về CRM (URL và data-key công khai theo thiết kế). In đúng 1 lần mỗi trang. */
add_action(
	'wp_head',
	static function () {
		static $done = false;
		if ( $done ) {
			return;
		}
		$done = true;
		// Trang được dựng sẵn khi rê chuột (tai-truoc-trang.php) chỉ gửi dữ liệu khi khách thật sự mở trang.
		echo '<script>(function(){function go(){var s=document.createElement("script");s.src="https://script.google.com/macros/s/AKfycbyMWXl47PShn-ikZKwrFONJb9z89NOmVG6yIioyjGxo55IEbLh4yP7KiREPsxgSbxBl/exec?js=1";s.async=true;s.setAttribute("data-key","mPkoCnOIiCnl");document.head.appendChild(s);}if(document.prerendering){document.addEventListener("prerenderingchange",go,{once:true});}else{go();}})();</script>' . "\n";
	},
	3
);

/**
 * Menu used until one is assigned in Giao diện → Menu.
 */
function hoanghiep_fallback_menu( $args = array() ) {
	$flat      = 1 === (int) ( $args['depth'] ?? 0 );
	$type_link = static function ( $slug, $fallback ) {
		$term = get_term_by( 'slug', $slug, 'loai-du-an' );
		return $term ? get_term_link( $term ) : $fallback;
	};
	$projects = get_post_type_archive_link( 'du-an' );
	$items    = array(
		array( 'Trang chủ', home_url( '/' ) ),
		array( 'Dự án', $projects, array(
			array( 'Tổ hợp dự án', $type_link( 'to-hop', $projects ) ),
			array( 'Cao tầng', $type_link( 'cao-tang', $projects ), array(
				array( 'Căn hộ sở hữu lâu dài', $type_link( 'can-ho-so-huu-lau-dai', $projects ) ),
				array( 'Căn hộ dịch vụ (50 năm)', $type_link( 'can-ho-dich-vu', $projects ) ),
			) ),
			array( 'Thấp tầng', $type_link( 'thap-tang', $projects ), array(
				array( 'Biệt thự sở hữu lâu dài', $type_link( 'biet-thu-lau-dai', $projects ) ),
				array( 'Biệt thự nghỉ dưỡng', $type_link( 'biet-thu', $projects ) ),
				array( 'Đất nền', $type_link( 'dat-nen', $projects ) ),
				array( 'Nhà phố – Shophouse', $type_link( 'shophouse', $projects ) ),
			) ),
			array( 'Nhà ở xã hội – thu nhập thấp', $type_link( 'nha-o-xa-hoi', $projects ) ),
			array( 'Căn hộ ven sông Hàn', home_url( '/can-ho-ven-song-han-da-nang/' ) ),
			array( 'Dự án căn hộ mới, sắp mở bán', home_url( '/du-an-can-ho-moi-da-nang/' ) ),
			array( 'Căn hộ khách sạn – condotel', home_url( '/can-ho-khach-san-condotel-da-nang/' ) ),
			hoanghiep_menu_cdt_item(),
		) ),
		array( 'Mua bán', hh_deal_url( 'ban' ) ),
		array( 'Cho thuê', hh_deal_url( 'thue' ) ),
		array( 'Tin tức', home_url( '/tin-tuc/' ) ),
		array( 'Chính sách & bảng tính', function_exists( 'hh_csbt_url' ) ? hh_csbt_url() : '' ),
		array( 'Bản đồ dự án', function_exists( 'hh_bdda_url' ) ? hh_bdda_url() : '' ),
		array( 'Thống kê đầu tư', function_exists( 'hh_tkdt_url' ) ? hh_tkdt_url() : '' ),
		array( 'Về Hiệp', home_url( '/gioi-thieu/' ) ),
		array( 'Liên hệ', home_url( '/lien-he/' ) ),
	);
	$items   = array_values( array_filter( $items, static fn( $it ) => '' !== (string) $it[1] ) );
	$current = untrailingslashit( home_url( strtok( add_query_arg( array() ), '?' ) ) );
	$render  = static function ( $items, $class ) use ( &$render, $current, $flat ) {
		printf( '<ul class="%s">', esc_attr( $class ) );
		foreach ( $items as $item ) {
			$classes = array();
			if ( ! empty( $item[2] ) && ! $flat ) {
				$classes[] = 'menu-item-has-children';
			}
			if ( untrailingslashit( $item[1] ) === $current ) {
				$classes[] = 'current-menu-item';
			}
			printf( '<li class="%s"><a href="%s">%s</a>', esc_attr( implode( ' ', $classes ) ), esc_url( $item[1] ), esc_html( $item[0] ) );
			if ( ! empty( $item[2] ) && ! $flat ) {
				$render( $item[2], 'sub-menu' );
			}
			echo '</li>';
		}
		echo '</ul>';
	};
	$render( $items, 'menu' );
}

add_filter( 'excerpt_length', fn() => 26 );
add_filter( 'excerpt_more', fn() => '…' );

/** Mixed archives (khu vực, tìm kiếm) show projects and listings together. */
add_action( 'pre_get_posts', 'hoanghiep_tax_query' );
function hoanghiep_tax_query( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_tax( 'khu-vuc' ) ) {
		$q->set( 'posts_per_page', 12 );
	}
}

/**
 * Web chuyển từ giao diện cũ (Elementor / Elementor Pro theme builder): trang có mẫu Elementor gán sẵn
 * vẫn hiển thị bằng mẫu của Hoàng Hiệp cho trang chủ, dự án, nhà đất, tin tức, giới thiệu, liên hệ.
 */
/** Trang bảng tính căn /du-an/<dự án>/bang-tinh/. */
add_filter(
	'template_include',
	static fn( $template ) => function_exists( 'hh_is_units_page' ) && hh_is_units_page() ? get_theme_file_path( 'bang-tinh.php' ) : $template,
	97
);

/** Trang hub theo từ khoá: /can-ho-sun-group-da-nang/, /biet-thu-hoi-an/, /can-ho-chuyen-nhuong-da-nang/, /dat-nen-hoa-xuan/. */
add_filter(
	'template_include',
	static fn( $template ) => function_exists( 'hh_hub_key' ) && hh_hub_key() ? get_theme_file_path( 'hub.php' ) : $template,
	98
);

/** Trang chủ đầu tư: /chu-dau-tu/, /chu-dau-tu/<slug>/. */
add_filter(
	'template_include',
	static fn( $template ) => function_exists( 'hh_cdt_key' ) && hh_cdt_key() ? get_theme_file_path( 'chu-dau-tu.php' ) : $template,
	98
);

/** Trang tổng hợp /san-pham/shop-khoi-de/, /san-pham/penthouse/, /san-pham/duplex/. */
add_filter(
	'template_include',
	static fn( $template ) => function_exists( 'hh_special_key' ) && hh_special_key( (string) get_query_var( 'hh_sp' ) ) ? get_theme_file_path( 'san-pham.php' ) : $template,
	98
);

add_filter( 'template_include', 'hoanghiep_override_builder_template', 999 );
function hoanghiep_override_builder_template( $template ) {
	if ( false === strpos( wp_normalize_path( (string) $template ), '/plugins/elementor' ) ) {
		return $template;
	}
	$ours = '';
	if ( is_front_page() ) {
		$ours = get_front_page_template();
	} elseif ( is_home() ) {
		$ours = get_home_template();
	} elseif ( is_singular( array( 'du-an', 'bat-dong-san', 'post' ) ) && ! ( function_exists( 'hh_is_units_page' ) && hh_is_units_page() ) ) {
		$ours = get_single_template();
	} elseif ( is_page( array( 'gioi-thieu', 'lien-he', 'tin-tuc' ) ) ) {
		$ours = get_page_template();
	} elseif ( is_tax( array( 'loai-du-an', 'khu-vuc', 'loai-bds' ) ) ) {
		$ours = get_taxonomy_template();
	} elseif ( function_exists( 'hh_is_units_page' ) && hh_is_units_page() ) {
		$ours = get_theme_file_path( 'bang-tinh.php' );
	} elseif ( function_exists( 'hh_hub_key' ) && hh_hub_key() ) {
		$ours = get_theme_file_path( 'hub.php' );
	} elseif ( function_exists( 'hh_cdt_key' ) && hh_cdt_key() ) {
		$ours = get_theme_file_path( 'chu-dau-tu.php' );
	} elseif ( get_query_var( 'hh_sp' ) ) {
		$ours = get_theme_file_path( 'san-pham.php' );
	} elseif ( is_post_type_archive( array( 'du-an', 'bat-dong-san' ) ) || is_category() ) {
		$ours = is_category() ? get_category_template() : get_archive_template();
	}
	if ( $ours ) {
		$GLOBALS['hh_builder_override'] = true; // Trang Elementor nhưng hiển thị bằng mẫu của giao diện: không cần file Elementor.
	}
	return $ours ?: $template;
}

/**
 * Tốc độ: trang dùng mẫu giao diện (kể cả trang từng dựng bằng Elementor) không tải CSS/JS Elementor;
 * tắt mã emoji của WordPress (trình duyệt đã có sẵn emoji).
 */
function hoanghiep_drop_builder_assets() {
	if ( empty( $GLOBALS['hh_builder_override'] ) && empty( $GLOBALS['hh_theme_tpl'] ) ) {
		return;
	}
	foreach ( array( wp_scripts(), wp_styles() ) as $deps ) {
		foreach ( (array) $deps->queue as $h ) {
			$src = (string) ( $deps->registered[ $h ]->src ?? '' );
			if ( preg_match( '/^(elementor|e-|swiper|jquery-numerator|font-awesome)/', $h ) || false !== strpos( $src, '/plugins/elementor' ) || false !== strpos( $src, '/uploads/elementor/' )
				// Font Google của bộ Elementor cũ (Roboto, Roboto Slab, Jost) – giao diện đã có font riêng, bỏ 3 file chặn hiển thị.
				|| ( false !== strpos( $src, 'fonts.googleapis.com' ) && preg_match( '/family=(Roboto|Jost)/', $src ) ) ) {
				$deps->dequeue( $h );
			}
		}
	}
}

/**
 * Trang hiển thị bằng mẫu của giao diện Hoàng Hiệp (trang chủ, dự án, bài viết, danh mục…) không cần CSS/JS Elementor,
 * kể cả khi Elementor tự nạp file chung (kit, mẫu đầu/cuối trang). Chừa trang thường dựng bằng Elementor còn hiển thị nội dung Elementor.
 */
add_filter(
	'template_include',
	static function ( $template ) {
		$t = wp_normalize_path( (string) $template );
		if ( false !== strpos( $t, '/themes/hoanghiep/' ) && ! ( is_page() && ! ( is_front_page() && str_ends_with( $t, '/front-page.php' ) ) && empty( $GLOBALS['hh_builder_override'] ) && 'builder' === get_post_meta( get_queried_object_id(), '_elementor_edit_mode', true ) ) ) {
			$GLOBALS['hh_theme_tpl'] = true;
		}
		return $template;
	},
	1000
);
/** File JS Elementor nạp muộn (sau bước gỡ ở trên) mà không có cấu hình đi kèm làm báo lỗi "elementorFrontendConfig is not defined": bỏ luôn thẻ script. */
add_filter(
	'script_loader_tag',
	static function ( $tag, $handle, $src ) {
		if ( ( ! empty( $GLOBALS['hh_builder_override'] ) || ! empty( $GLOBALS['hh_theme_tpl'] ) ) && ( false !== strpos( (string) $src, '/plugins/elementor' ) || preg_match( '/^(elementor|jquery-numerator)/', $handle ) ) ) {
			return '';
		}
		return $tag;
	},
	100,
	3
);
add_action( 'wp_print_styles', 'hoanghiep_drop_builder_assets', 100 );
add_action( 'wp_print_scripts', 'hoanghiep_drop_builder_assets', 100 );
add_action( 'wp_print_footer_scripts', 'hoanghiep_drop_builder_assets', 1 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );


/** Nhắc tắt các plugin chỉ chạy được với giao diện Houzez (gây lỗi nghiêm trọng khi đã đổi giao diện). */
add_action( 'admin_notices', 'hoanghiep_old_theme_plugins_notice' );
function hoanghiep_old_theme_plugins_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	$old = array_filter(
		(array) get_option( 'active_plugins', array() ),
		static fn( $p ) => 0 === strpos( $p, 'houzez-' ) || 0 === strpos( $p, 'redux-framework/' )
	);
	if ( $old ) {
		printf(
			'<div class="notice notice-error"><p><strong>Giao diện Hoàng Hiệp:</strong> hãy <a href="%s">vô hiệu hóa</a> các plugin của giao diện Houzez cũ (%s) – chúng gây lỗi nghiêm trọng khi không dùng giao diện Houzez.</p></div>',
			esc_url( admin_url( 'plugins.php?plugin_status=active' ) ),
			esc_html( implode( ', ', array_map( static fn( $p ) => dirname( $p ), $old ) ) )
		);
	}
}

/**
 * Menu chính: tự thêm các trang "Bảng giá thị trường" vào dưới mục Mua bán (khi mục đó chưa có menu con),
 * để menu đã tạo sẵn trên web cũ cũng có, không cần sửa tay.
 */
/** Khung soạn bài trong quản trị dùng cùng kiểu chữ, căn đều 2 bên như trang xem. */
add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/editor-style.css' );
	}
);

add_filter( 'wp_nav_menu_objects', 'hoanghiep_market_submenu', 10, 2 );
add_filter( 'wp_nav_menu_objects', 'hoanghiep_villa_submenu', 11, 2 );

/**
 * Menu chính đã tạo trên web: tự chèn "Biệt thự sở hữu lâu dài" vào mục Thấp tầng (trước "Biệt thự nghỉ dưỡng")
 * nếu menu chưa có link này – không cần sửa menu tay.
 */
function hoanghiep_villa_submenu( $items, $args ) {
	$term = get_term_by( 'slug', 'biet-thu-lau-dai', 'loai-du-an' );
	$low  = get_term_by( 'slug', 'thap-tang', 'loai-du-an' );
	if ( 'primary' !== ( $args->theme_location ?? '' ) || ! $term || ! $low ) {
		return $items;
	}
	$url    = untrailingslashit( get_term_link( $term ) );
	$parent = null;
	foreach ( $items as $item ) {
		if ( untrailingslashit( $item->url ) === $url ) {
			return $items; // Đã có trong menu.
		}
		if ( untrailingslashit( $item->url ) === untrailingslashit( get_term_link( $low ) ) ) {
			$parent = $item;
		}
	}
	if ( ! $parent ) {
		return $items;
	}
	$child                   = clone $parent;
	$child->ID               = -2001;
	$child->db_id            = $child->ID;
	$child->menu_item_parent = (string) $parent->ID;
	$child->title            = $term->name;
	$child->url              = get_term_link( $term );
	$child->classes          = array( 'menu-item' );
	$child->current          = is_tax( 'loai-du-an', 'biet-thu-lau-dai' );
	// Chèn ngay sau mục Thấp tầng (đứng đầu nhóm con).
	$out = array();
	foreach ( $items as $item ) {
		$out[] = $item;
		if ( $item === $parent ) {
			$out[] = $child;
		}
	}
	return $out;
}
function hoanghiep_market_submenu( $items, $args ) {
	if ( 'primary' !== ( $args->theme_location ?? '' ) || ! function_exists( 'hh_deal_url' ) || ! function_exists( 'hh_market_pages' ) ) {
		return $items;
	}
	$target = untrailingslashit( hh_deal_url( 'ban' ) );
	$parent = null;
	foreach ( $items as $item ) {
		if ( untrailingslashit( $item->url ) === $target && ! $item->menu_item_parent ) {
			$parent = $item;
		}
	}
	if ( ! $parent ) {
		return $items;
	}
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent === (int) $parent->ID ) {
			return $items; // Đã có menu con do bạn tự tạo.
		}
	}
	$parent->classes[] = 'menu-item-has-children';
	$i                 = 0;
	foreach ( hh_market_pages() as $slug => list( $name ) ) {
		$term = get_term_by( 'slug', $slug, 'loai-bds' );
		if ( ! $term ) {
			continue;
		}
		$child                   = clone $parent;
		$child->ID               = -1000 - ( ++$i );
		$child->db_id            = $child->ID;
		$child->menu_item_parent = (string) $parent->ID;
		$child->title            = 'Bảng giá ' . mb_strtolower( $name );
		$child->url              = hh_deal_term_url( 'ban', $term );
		$child->classes          = array( 'menu-item' );
		$child->current          = false;
		$items[]                 = $child;
	}
	return $items;
}

/** Mục menu "Chủ đầu tư" (dạng mảng của menu dự phòng): vài chủ đầu tư nhiều dự án nhất + "Tất cả chủ đầu tư". */
function hoanghiep_menu_cdt_item() {
	if ( ! function_exists( 'hh_cdt_all' ) || ! hh_cdt_all() ) {
		return array( 'Chủ đầu tư', home_url( '/chu-dau-tu/' ) );
	}
	$rank = array();
	foreach ( hh_cdt_all() as $slug => $d ) {
		$rank[ $slug ] = array( count( hh_cdt_projects( $slug ) ), count( (array) ( $d['projects'] ?? array() ) ) );
	}
	arsort( $rank );
	$kids = array();
	foreach ( array_slice( array_keys( $rank ), 0, 8 ) as $slug ) {
		$kids[] = array( trim( preg_replace( '/\s*\([^)]*\)\s*$/u', '', hh_cdt_all()[ $slug ]['name'] ) ), hh_cdt_url( $slug ) );
	}
	foreach ( function_exists( 'hh_cdt_groups' ) ? hh_cdt_groups() : array() as $gk => $g ) {
		$kids[] = array( $g['menu'], hh_cdt_url( $gk ) );
	}
	$kids[] = array( 'Tất cả chủ đầu tư (' . count( hh_cdt_all() ) . ')', hh_cdt_url() );
	return array( 'Chủ đầu tư', hh_cdt_url(), $kids );
}

/** Menu chính (menu tạo trong Giao diện → Menu): thêm "Chủ đầu tư" vào cuối nhánh "Dự án" nếu menu chưa có link /chu-dau-tu/. */
add_filter(
	'wp_nav_menu_objects',
	static function ( $items, $args ) {
		if ( 'primary' !== ( $args->theme_location ?? '' ) || ! function_exists( 'hh_cdt_all' ) || ! hh_cdt_all() ) {
			return $items;
		}
		$parent = null;
		foreach ( $items as $it ) {
			if ( false !== strpos( (string) $it->url, '/chu-dau-tu/' ) ) {
				return $items; // Đã thêm tay trong menu.
			}
			if ( ! $parent && ! (int) $it->menu_item_parent && ( 'Dự án' === trim( wp_strip_all_tags( $it->title ) ) || untrailingslashit( (string) $it->url ) === untrailingslashit( (string) get_post_type_archive_link( 'du-an' ) ) ) ) {
				$parent = $it;
			}
		}
		if ( ! $parent ) {
			return $items;
		}
		// Vị trí chèn: sau mục con cuối cùng của "Dự án".
		$ids = array( (int) $parent->db_id );
		$pos = 0;
		foreach ( array_values( $items ) as $i => $it ) {
			if ( (int) $it->db_id === (int) $parent->db_id || in_array( (int) $it->menu_item_parent, $ids, true ) ) {
				$ids[] = (int) $it->db_id;
				$pos   = $i + 1;
			}
		}
		$make = static function ( $id, $parent_id, $title, $url, $has_kids = false ) {
			$current = untrailingslashit( home_url( add_query_arg( array() ) ) ) === untrailingslashit( $url );
			return (object) array(
				'ID'               => $id,
				'db_id'            => $id,
				'menu_item_parent' => $parent_id,
				'object_id'        => $id,
				'object'           => 'custom',
				'type'             => 'custom',
				'type_label'       => 'Liên kết tự tạo',
				'title'            => $title,
				'url'              => $url,
				'target'           => '',
				'attr_title'       => '',
				'description'      => '',
				'xfn'              => '',
				'status'           => 'publish',
				'classes'          => array_filter( array( 'menu-item', 'menu-item-type-custom', $has_kids ? 'menu-item-has-children' : '', $current ? 'current-menu-item' : '' ) ),
				'current'          => $current,
			);
		};
		$tree = hoanghiep_menu_cdt_item();
		$add  = array();
		$hubs = array(
			array( 'Căn hộ ven sông Hàn', '/can-ho-ven-song-han-da-nang/' ),
			array( 'Dự án căn hộ mới, sắp mở bán', '/du-an-can-ho-moi-da-nang/' ),
			array( 'Căn hộ khách sạn – condotel', '/can-ho-khach-san-condotel-da-nang/' ),
		);
		foreach ( $hubs as $i => $h ) {
			$found = false;
			foreach ( $items as $it ) {
				$found = $found || false !== strpos( (string) $it->url, $h[1] );
			}
			if ( ! $found ) {
				$add[] = $make( 989990 + $i, (int) $parent->db_id, $h[0], home_url( $h[1] ) );
			}
		}
		$add[] = $make( 990000, (int) $parent->db_id, $tree[0], $tree[1], ! empty( $tree[2] ) );
		foreach ( (array) ( $tree[2] ?? array() ) as $i => $kid ) {
			$add[] = $make( 990001 + $i, 990000, $kid[0], $kid[1] );
		}
		$items = array_values( $items );
		array_splice( $items, $pos, 0, $add );
		if ( ! in_array( 'menu-item-has-children', (array) $parent->classes, true ) ) {
			$parent->classes[] = 'menu-item-has-children';
		}
		return $items;
	},
	10,
	2
);

/** Menu chính (menu tạo trong Giao diện → Menu): thêm mục cấp 1 "Bản đồ dự án" trước "Về Hiệp" (hoặc cuối menu) nếu menu chưa có link này. */
add_filter(
	'wp_nav_menu_objects',
	static function ( $items, $args ) {
		if ( 'primary' !== ( $args->theme_location ?? '' ) || ! function_exists( 'hh_bdda_url' ) || ! hh_bdda_url() ) {
			return $items;
		}
		$url = hh_bdda_url();
		$pos = null;
		foreach ( array_values( $items ) as $i => $it ) {
			if ( false !== strpos( (string) $it->url, '/ban-do-du-an' ) ) {
				return $items;
			}
			if ( null === $pos && ! (int) $it->menu_item_parent && ( false !== strpos( (string) $it->url, '/gioi-thieu' ) || 'Về Hiệp' === trim( wp_strip_all_tags( $it->title ) ) ) ) {
				$pos = $i;
			}
		}
		$current = untrailingslashit( home_url( strtok( add_query_arg( array() ), '?' ) ) ) === untrailingslashit( $url );
		$item    = (object) array(
			'ID' => 991001, 'db_id' => 991001, 'menu_item_parent' => 0, 'object_id' => 991001, 'object' => 'custom', 'type' => 'custom',
			'type_label' => 'Liên kết tự tạo', 'title' => 'Bản đồ dự án', 'url' => $url, 'target' => '', 'attr_title' => '', 'description' => '',
			'xfn' => '', 'status' => 'publish', 'classes' => array_filter( array( 'menu-item', 'menu-item-type-custom', $current ? 'current-menu-item' : '' ) ), 'current' => $current,
		);
		$items = array_values( $items );
		array_splice( $items, null === $pos ? count( $items ) : $pos, 0, array( $item ) );
		return $items;
	},
	9,
	2
);

/** Menu chính (menu tạo trong Giao diện → Menu): thêm mục cấp 1 "Thống kê đầu tư" trước "Về Hiệp" (hoặc cuối menu) nếu menu chưa có link này. */
add_filter(
	'wp_nav_menu_objects',
	static function ( $items, $args ) {
		if ( 'primary' !== ( $args->theme_location ?? '' ) || ! function_exists( 'hh_tkdt_url' ) || ! hh_tkdt_url() ) {
			return $items;
		}
		$url = hh_tkdt_url();
		$pos = null;
		foreach ( array_values( $items ) as $i => $it ) {
			if ( false !== strpos( (string) $it->url, '/thong-ke-dau-tu' ) ) {
				return $items; // Đã thêm tay trong menu.
			}
			if ( null === $pos && ! (int) $it->menu_item_parent && ( false !== strpos( (string) $it->url, '/gioi-thieu' ) || 'Về Hiệp' === trim( wp_strip_all_tags( $it->title ) ) ) ) {
				$pos = $i;
			}
		}
		$current = untrailingslashit( home_url( strtok( add_query_arg( array() ), '?' ) ) ) === untrailingslashit( $url );
		$item    = (object) array(
			'ID'               => 991000,
			'db_id'            => 991000,
			'menu_item_parent' => 0,
			'object_id'        => 991000,
			'object'           => 'custom',
			'type'             => 'custom',
			'type_label'       => 'Liên kết tự tạo',
			'title'            => 'Thống kê đầu tư',
			'url'              => $url,
			'target'           => '',
			'attr_title'       => '',
			'description'      => '',
			'xfn'              => '',
			'status'           => 'publish',
			'classes'          => array_filter( array( 'menu-item', 'menu-item-type-custom', $current ? 'current-menu-item' : '' ) ),
			'current'          => $current,
		);
		$items = array_values( $items );
		array_splice( $items, null === $pos ? count( $items ) : $pos, 0, array( $item ) );
		return $items;
	},
	12,
	2
);

/** Chân trang: thêm link "Chủ đầu tư" (/chu-dau-tu/) vào menu Danh mục khi đã có hồ sơ chủ đầu tư. */
add_filter(
	'wp_nav_menu_items',
	static function ( $items, $args ) {
		if ( 'footer' !== ( $args->theme_location ?? '' ) || ! function_exists( 'hh_cdt_all' ) || ! hh_cdt_all() || false !== strpos( $items, '/chu-dau-tu/' ) ) {
			return $items;
		}
		return $items . '<li class="menu-item"><a href="' . esc_url( hh_cdt_url() ) . '">Chủ đầu tư</a></li>';
	},
	10,
	2
);

/** Menu chính: thêm mục cấp 1 "Chính sách & bảng tính" trước "Bản đồ dự án" / "Về Hiệp" (hoặc cuối menu) nếu menu chưa có link này. */
add_filter(
	'wp_nav_menu_objects',
	static function ( $items, $args ) {
		if ( 'primary' !== ( $args->theme_location ?? '' ) || ! function_exists( 'hh_csbt_url' ) || ! hh_csbt_url() ) {
			return $items;
		}
		$url = hh_csbt_url();
		$pos = null;
		foreach ( array_values( $items ) as $i => $it ) {
			if ( false !== strpos( (string) $it->url, '/chinh-sach-bang-tinh' ) ) {
				return $items;
			}
			if ( null === $pos && ! (int) $it->menu_item_parent && ( false !== strpos( (string) $it->url, '/ban-do-du-an' ) || false !== strpos( (string) $it->url, '/gioi-thieu' ) ) ) {
				$pos = $i;
			}
		}
		$current = untrailingslashit( home_url( strtok( add_query_arg( array() ), '?' ) ) ) === untrailingslashit( $url );
		$item    = (object) array(
			'ID' => 991003, 'db_id' => 991003, 'menu_item_parent' => 0, 'object_id' => 991003, 'object' => 'custom', 'type' => 'custom',
			'type_label' => 'Liên kết tự tạo', 'title' => 'Chính sách & bảng tính', 'url' => $url, 'target' => '', 'attr_title' => '', 'description' => '',
			'xfn' => '', 'status' => 'publish', 'classes' => array_filter( array( 'menu-item', 'menu-item-type-custom', $current ? 'current-menu-item' : '' ) ), 'current' => $current,
		);
		$items = array_values( $items );
		array_splice( $items, null === $pos ? count( $items ) : $pos, 0, array( $item ) );
		return $items;
	},
	10,
	2
);

/**
 * Căn đều 2 bên (justify) cho đoạn văn trên toàn web, kể cả trang landing dự án: chỉ áp cho đoạn đang canh trái
 * và đủ dài (từ 2 dòng); chữ canh giữa / phải, tiêu đề, nút, bảng, menu, form giữ nguyên.
 */
add_action(
	'wp_footer',
	static function () {
		if ( is_admin() ) {
			return;
		}
		?>
<style>.hh-just{text-align:justify!important;text-justify:inter-word}
@media (max-width:640px){
.hh-stack{min-width:0!important;width:100%!important;border:0!important;background:none!important;table-layout:auto!important}
.hh-stack thead,.hh-stack .hh-stack-head,.hh-stack td.hh-empty{display:none!important}
.hh-stack,.hh-stack tbody,.hh-stack tr,.hh-stack td,.hh-stack th{display:block!important;width:auto!important}
.hh-stack tr{margin:0 0 12px!important;padding:12px 14px!important;border:1px solid rgba(160,130,90,.28)!important;border-radius:14px!important;background:#fff!important;box-shadow:0 2px 10px rgba(16,35,46,.05)}
.hh-stack td,.hh-stack tbody th{border:0!important;padding:5px 0!important;text-align:left!important;white-space:normal!important;min-width:0!important;background:none!important}
.hh-stack td+td{border-top:1px dashed rgba(160,130,90,.25)!important}
.hh-stack td[data-label]:not(:first-child){display:flex!important;align-items:baseline;justify-content:space-between;gap:14px;text-align:right!important;padding:7px 0!important}
.hh-stack td[data-label]:not(:first-child)::before{content:attr(data-label);flex:0 0 auto;max-width:48%;text-align:left;font-size:12px;letter-spacing:.04em;text-transform:uppercase;font-weight:600;color:#8a7a66;line-height:1.35}
.hh-stack td.hh-long[data-label]:not(:first-child){display:block!important;text-align:left!important}
.hh-stack td.hh-long[data-label]:not(:first-child)::before{display:block;max-width:none;margin-bottom:3px}
.hh-stack tr>:first-child{font-weight:700;font-size:1.04em;padding-top:0!important}
.hh-stack-wrap{overflow:visible!important;border:0!important;box-shadow:none!important;background:none!important}
}</style>
<script>
(function(){
	function tables(){
		// Bảng từ 3 cột: trên điện thoại hiện dạng thẻ (mỗi dòng một thẻ, nhãn cột trên từng ô) – không tràn ngang.
		var ts=document.querySelectorAll('table');
		for(var i=0;i<ts.length;i++){
			var t=ts[i]; if(t.closest('.hhc,[contenteditable]')||t.classList.contains('hh-stack')) continue;
			var hr=t.querySelector('thead tr')||t.querySelector('tr');
			if(!t.querySelector('thead')&&hr) hr.classList.add('hh-stack-head');
			if(!hr) continue;
			var hs=hr.querySelectorAll('th'); if(hs.length<3) continue;
			var lab=[]; for(var k=0;k<hs.length;k++) lab.push((hs[k].textContent||'').trim());
			var rows=t.querySelectorAll('tbody tr'); if(!rows.length) continue;
			for(var r=0;r<rows.length;r++){ if(rows[r]===hr) continue; var cs=rows[r].children; for(var c=0;c<cs.length;c++){ if(lab[c]&&!cs[c].hasAttribute('data-label')) cs[c].setAttribute('data-label',lab[c]); var tx=(cs[c].textContent||'').trim(); if(/^[\s–—-]*$/.test(tx)) cs[c].classList.add('hh-empty'); else if(tx.length>34) cs[c].classList.add('hh-long'); } }
			t.classList.add('hh-stack');
			var w=t.parentElement; if(w&&w.children.length===1&&w.tagName!=='BODY') w.classList.add('hh-stack-wrap');
		}
	}
	function run(){
		tables();
		var els=document.querySelectorAll('p, li, dd, blockquote');
		for(var i=0;i<els.length;i++){
			var el=els[i];
			if(el.closest('nav, button, table, form, header, .hero, .tbl-wrap, .hhc, [contenteditable]')) continue;
			if((el.textContent||'').trim().length<40) continue;
			var a=getComputedStyle(el).textAlign;
			if(a==='left'||a==='start') el.classList.add('hh-just');
		}
	}
	if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',run); else run();
})();
</script>
		<?php
	},
	99
);

/** Xoá bảng giá theo dự án đã lưu (template-parts/project-price-board.php) khi dự án / tin rao thay đổi. */
function hoanghiep_flush_price_boards() {
	foreach ( (array) get_option( 'hh_pboard_keys', array() ) as $key ) {
		delete_transient( $key );
	}
	delete_option( 'hh_pboard_keys' );
}
foreach ( array( 'save_post_du-an', 'save_post_bat-dong-san', 'deleted_post', 'trashed_post' ) as $hoanghiep_hook ) {
	add_action( $hoanghiep_hook, 'hoanghiep_flush_price_boards' );
}

/**
 * Trang chủ 2027 gọn (template-parts/home-2027.php, 02/01/2027).
 * Đã bật cho khách ngày 02/01/2027 (anh Hiệp: "Cập nhật hết"). Muốn quay lại trang chủ cũ thì đặt HH_HOME_2027 = false.
 */
if ( ! defined( 'HH_HOME_2027' ) ) {
	define( 'HH_HOME_2027', true );
}
function hh_home_2027() {
	return HH_HOME_2027 || ( isset( $_GET['giao-dien'] ) && '2027' === $_GET['giao-dien'] ); // phpcs:ignore WordPress.Security.NonceVerification
}
