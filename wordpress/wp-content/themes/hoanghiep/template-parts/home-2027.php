<?php
/**
 * Trang chủ 2027 – kiểu web chủ đầu tư (anh Hiệp duyệt 02/01/2027), màu hợp mệnh Mộc của anh Hiệp.
 *
 * Xanh lá rừng, xanh ngọc, kem; nút liên hệ xanh dương; tiêu đề chữ có chân, điểm nhấn chữ viết tay.
 * Thứ tự: giới thiệu + con số → dự án nổi bật (khung lớn) → bộ sưu tập dự án (tab) → khu vực + bảng giá
 * → nhà đất mới (tab) → Hoàng Hiệp (ảnh polaroid, 4 bước) → tin tức → hẹn lịch xem nhà.
 * Chỉ hiện khi hh_home_2027() (xem thử: ?giao-dien=2027). CSS: khối "Trang chủ 2027 – kiểu web chủ đầu tư" trong main.css.
 */

$hh27_tab = static function ( $group, $tabs ) {
	if ( count( $tabs ) < 2 ) {
		return;
	}
	echo '<div class="h27-tabs" role="tablist" data-h27-tabs="' . esc_attr( $group ) . '">';
	$first = true;
	foreach ( $tabs as $key => $label ) {
		printf(
			'<button type="button" role="tab" id="h27-tab-%1$s" aria-controls="h27-panel-%1$s" aria-selected="%2$s"%3$s>%4$s</button>',
			esc_attr( $key ),
			$first ? 'true' : 'false',
			$first ? '' : ' tabindex="-1"',
			esc_html( $label )
		);
		$first = false;
	}
	echo '</div>';
};
$hh27_short = static fn( $t ) => trim( str_replace( ' Đà Nẵng', '', preg_replace( '/\s*\([^)]*\)/u', '', $t ) ) );
$hh27_place = static function ( $id, $meta ) {
	$t = get_the_terms( $id, 'khu-vuc' );
	return $t && ! is_wp_error( $t ) ? $t[0]->name : (string) hh_meta( $meta, $id );
};
$hh27_zalo = 'https://zalo.me/' . hoanghiep_tel( hoanghiep_opt( 'hh_zalo' ) );
$hh27_tel  = 'tel:' . hoanghiep_tel();
$hh27_img  = static function ( $path ) {
	return defined( 'HH_CRM_DIR' ) && is_file( HH_CRM_DIR . 'img/' . $path ) ? HH_CRM_URL . 'img/' . $path : '';
};
$hh27_noprice = static fn( $p ) => false !== mb_stripos( (string) $p, 'liên hệ' );
// Giá như thẻ dự án cũ: dự án đã bàn giao hiện giá chuyển nhượng.
$hh27_price = static function ( $id = null ) {
	if ( function_exists( 'hh_project_is_resale' ) && hh_project_is_resale( $id ) ) {
		$market = hh_project_market( $id );
		$range  = hh_meta( 'hh_p_resale_price', $id ) ?: ( $market['ban']['range'] ? hh_ucfirst( $market['ban']['range'] ) : 'Liên hệ' );
		return 'Chuyển nhượng: ' . hh_lcfirst( $range );
	}
	return hh_project_price( $id );
};

// Dự án nổi bật: dự án có poster trang chủ (VD Sun Saphia), không có thì dự án nổi bật đầu tiên.
$hh27_spot = get_posts( array( 'post_type' => 'du-an', 'numberposts' => 1, 'meta_query' => array( array( 'key' => 'hh_p_home_poster', 'value' => '', 'compare' => '!=' ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( ! $hh27_spot ) {
	$hh27_spot = get_posts( array( 'post_type' => 'du-an', 'numberposts' => 1, 'meta_key' => 'hh_p_featured', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
}
$hh27_spot = $hh27_spot ? $hh27_spot[0] : null;
// Ảnh thật tòa tháp thay cho ảnh đại diện dạng poster ưu đãi.
$hh27_photo    = array( 'sun-saphia-residence' => 'sun-saphia/sun-saphia-cdt-toa-thap-ngay.jpg' );
$hh27_spot_img = '';
if ( $hh27_spot ) {
	$hh27_spot_img = isset( $hh27_photo[ $hh27_spot->post_name ] ) ? $hh27_img( $hh27_photo[ $hh27_spot->post_name ] ) : '';
	$hh27_spot_img = $hh27_spot_img ?: (string) get_the_post_thumbnail_url( $hh27_spot, 'full' );
}

// Bộ sưu tập dự án theo nhóm.
$hh27_groups   = array(
	'to-hop'    => 'Tổ hợp',
	'cao-tang'  => 'Cao tầng',
	'thap-tang' => 'Thấp tầng',
);
$hh27_projects = array();
foreach ( $hh27_groups as $slug => $label ) {
	$group = get_term_by( 'slug', $slug, 'loai-du-an' );
	if ( ! $group ) {
		continue;
	}
	$q = hh_hot_query( 'du-an', array( 'limit' => 6, 'type_term' => $group->term_id ) );
	if ( $q->have_posts() ) {
		$hh27_projects[ $slug ] = array( $label, $q, get_term_link( $group ) );
	}
}
if ( ! $hh27_projects ) {
	$q = new WP_Query( array( 'post_type' => 'du-an', 'posts_per_page' => 6 ) );
	if ( $q->have_posts() ) {
		$hh27_projects['du-an'] = array( 'Dự án', $q, get_post_type_archive_link( 'du-an' ) );
	}
}

$hh27_stats  = hoanghiep_stats();
$hh27_n_proj = (int) wp_count_posts( 'du-an' )->publish;
$hh27_n_list = (int) wp_count_posts( 'bat-dong-san' )->publish;
?>
<div class="home-2027">

	<section class="h27-intro">
		<div class="container">
			<div class="h27-intro__grid">
				<div>
					<p class="h27-eyebrow"><?php echo esc_html( hoanghiep_opt( 'hh_person_name' ) ); ?></p>
					<span class="h27-rule"></span>
					<h2 class="h27-h2 h27-h2--xl">Hơn 15 năm đồng hành cùng người mua nhà tại Đà Nẵng</h2>
				</div>
				<p class="h27-intro__text">Vị trí, chủ đầu tư, pháp lý, tiến độ và giá bán của từng dự án được tóm gọn trên một trang. Anh chị cho Hiệp biết nhu cầu, Hiệp chọn vài sản phẩm phù hợp nhất để cùng đi xem thực tế.</p>
			</div>
			<p class="h27-note">Ở hay đầu tư, cùng Hiệp chọn cho đúng.</p>
			<div class="h27-nums">
				<?php if ( $hh27_stats ) : ?>
					<div class="h27-num"><b><?php echo esc_html( $hh27_stats[0][0] ); ?></b><span><?php echo esc_html( $hh27_stats[0][1] ); ?></span></div>
				<?php endif; ?>
				<?php if ( $hh27_n_proj ) : ?>
					<div class="h27-num"><b><?php echo esc_html( number_format_i18n( $hh27_n_proj ) ); ?></b><span>Dự án Đà Nẵng – Hội An có trang thông tin riêng</span></div>
				<?php endif; ?>
				<?php if ( $hh27_n_list ) : ?>
					<div class="h27-num"><b><?php echo esc_html( number_format_i18n( $hh27_n_list ) ); ?></b><span>Tin nhà đất bán và cho thuê trên trang</span></div>
				<?php endif; ?>
			</div>
		</div>
	</section>

<?php if ( $hh27_spot ) : ?>
	<?php
	$s_id     = $hh27_spot->ID;
	$s_status = hh_option_label( hh_project_schema(), 'hh_p_status', hh_meta( 'hh_p_status', $s_id ) );
	$s_dev    = trim( str_replace( 'Tập đoàn ', '', preg_replace( '/\s*\(.*$/u', '', (string) hh_meta( 'hh_p_developer', $s_id ) ) ) );
	$s_price  = $hh27_price( $s_id );
	$s_type   = trim( explode( ' · ', (string) hh_project_types_label( $s_id ) )[0] );
	?>
	<section class="h27-spot" id="du-an-noi-bat">
		<?php if ( $hh27_spot_img ) : ?>
			<img class="h27-spot__img" src="<?php echo esc_url( $hh27_spot_img ); ?>" alt="<?php echo esc_attr( get_the_title( $s_id ) ); ?> – phối cảnh tòa tháp" loading="lazy">
		<?php endif; ?>
		<div class="h27-spot__card">
			<p class="h27-eyebrow">Dự án nổi bật</p>
			<h2 class="h27-spot__name"><?php echo esc_html( $hh27_short( get_the_title( $s_id ) ) ); ?></h2>
			<p class="h27-spot__meta"><?php echo esc_html( implode( ' · ', array_filter( array( $hh27_place( $s_id, 'hh_p_address' ), $s_dev ) ) ) ); ?></p>
			<ul class="h27-spot__facts">
				<?php if ( $s_type ) : ?><li><span>Loại hình</span><b><?php echo esc_html( $s_type ); ?></b></li><?php endif; ?>
				<?php if ( $s_status ) : ?><li><span>Trạng thái</span><b><?php echo esc_html( $s_status ); ?></b></li><?php endif; ?>
				<li><span>Giá</span><b><?php echo esc_html( $hh27_noprice( $s_price ) ? 'Liên hệ nhận bảng giá' : $s_price ); ?></b></li>
			</ul>
			<div class="h27-btns">
				<a class="h27-btn h27-btn--act" href="<?php echo esc_url( get_permalink( $s_id ) ); ?>#lien-he">Nhận thông tin</a>
				<a class="h27-btn h27-btn--line" href="<?php echo esc_url( get_permalink( $s_id ) ); ?>">Xem dự án</a>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $hh27_projects ) : ?>
	<section class="h27-proj" id="du-an-tieu-bieu">
		<div class="container">
			<div class="h27-head">
				<div>
					<p class="h27-eyebrow">Bộ sưu tập</p>
					<span class="h27-rule"></span>
					<h2 class="h27-h2">Dự án tiêu biểu</h2>
				</div>
				<?php $hh27_tab( 'du-an', array_map( static fn( $p ) => $p[0], $hh27_projects ) ); ?>
			</div>
			<?php $first = true; ?>
			<?php foreach ( $hh27_projects as $key => list( $label, $q, $link ) ) : ?>
				<div class="h27-panel" role="tabpanel" id="h27-panel-<?php echo esc_attr( $key ); ?>" aria-labelledby="h27-tab-<?php echo esc_attr( $key ); ?>"<?php echo $first ? '' : ' hidden'; ?>>
					<div class="h27-grid3">
						<?php
						while ( $q->have_posts() ) :
							$q->the_post();
							$p_status = '1' === hh_meta( 'hh_p_sold_out' ) ? 'Đã bán hết' : hh_option_label( hh_project_schema(), 'hh_p_status', hh_meta( 'hh_p_status' ) );
							$p_price  = $hh27_price( get_the_ID() );
							?>
							<a class="h27-pc" href="<?php the_permalink(); ?>">
								<span class="h27-pc__img">
									<?php if ( $hh27_spot && get_the_ID() === $hh27_spot->ID && $hh27_spot_img ) : ?>
										<img src="<?php echo esc_url( $hh27_spot_img ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
									<?php elseif ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy', 'alt' => get_the_title(), 'sizes' => '(max-width: 900px) 80vw, 380px' ) ); ?>
									<?php endif; ?>
								</span>
								<span class="h27-pc__t">
									<small><?php echo esc_html( $hh27_place( get_the_ID(), 'hh_p_address' ) ); ?></small>
									<span class="h27-pc__name"><?php echo esc_html( $hh27_short( get_the_title() ) ); ?></span>
									<span class="h27-pc__meta"><span><?php echo esc_html( $p_status ); ?></span><span><?php echo esc_html( $hh27_noprice( $p_price ) ? '' : $p_price ); ?></span></span>
								</span>
							</a>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
					<p class="h27-center"><a class="h27-link" href="<?php echo esc_url( $link ); ?>">Xem tất cả <?php echo esc_html( 'Dự án' === $label ? 'dự án' : 'dự án ' . hh_lcfirst( $label ) ); ?> →</a></p>
				</div>
				<?php $first = false; ?>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php
$areas = get_terms( array( 'taxonomy' => 'khu-vuc', 'hide_empty' => true, 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) );
$city  = $hh27_img( 'da-nang/song-han-toan-canh-flycam-hai-bo-hai-chau-son-tra.jpg' );
?>
	<section class="h27-areas">
		<div class="h27-areas__grid">
			<div class="h27-areas__img"<?php echo $city ? ' style="background-image:url(' . esc_url( $city ) . ')"' : ''; ?> role="img" aria-label="Toàn cảnh sông Hàn, hai bờ Hải Châu – Sơn Trà nhìn từ trên cao"></div>
			<div class="h27-areas__body">
				<p class="h27-eyebrow h27-eyebrow--l">Địa bàn</p>
				<span class="h27-rule"></span>
				<h2 class="h27-h2">Nhà đất theo khu vực</h2>
				<p class="h27-areas__lead">Chọn khu vực để xem nhà đất đang bán, cho thuê và giá tham khảo từng tuyến đường.</p>
				<?php if ( $areas && ! is_wp_error( $areas ) ) : ?>
					<nav class="h27-alist" aria-label="Bất động sản theo khu vực">
						<?php foreach ( $areas as $t ) : ?>
							<?php
							$n_list = ( new WP_Query(
								array(
									'post_type'      => 'bat-dong-san',
									'posts_per_page' => 1,
									'fields'         => 'ids',
									'tax_query'      => array( array( 'taxonomy' => 'khu-vuc', 'terms' => $t->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
								)
							) )->found_posts;
							?>
							<a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><b><?php echo esc_html( $t->name ); ?></b><span><?php echo esc_html( $n_list ? number_format_i18n( $n_list ) . ' tin' : 'Dự án' ); ?></span></a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
				<?php if ( function_exists( 'hh_market_pages' ) && function_exists( 'hh_deal_term_url' ) ) : ?>
					<div class="h27-prices">
						<?php foreach ( hh_market_pages() as $slug => list( $name, $desc ) ) : ?>
							<?php $term = get_term_by( 'slug', $slug, 'loai-bds' ); ?>
							<?php if ( $term ) : ?>
								<a href="<?php echo esc_url( hh_deal_term_url( 'ban', $term ) ); ?>"><b><?php echo esc_html( $name ); ?></b><span><?php echo esc_html( $desc ); ?></span></a>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

<?php
$hh27_deals = array();
foreach ( array( 'ban' => 'Đang bán', 'thue' => 'Cho thuê' ) as $deal => $label ) {
	$q = hh_hot_query( 'bat-dong-san', array( 'limit' => 4, 'deal' => $deal ) );
	if ( $q->have_posts() ) {
		$hh27_deals[ 'nha-' . $deal ] = array( $label, $q, hh_deal_url( $deal ) );
	}
}
?>
<?php if ( $hh27_deals ) : ?>
	<section class="h27-list">
		<div class="container">
			<div class="h27-head">
				<div>
					<p class="h27-eyebrow">Chọn lọc</p>
					<span class="h27-rule"></span>
					<h2 class="h27-h2">Nhà đất mới</h2>
				</div>
				<?php $hh27_tab( 'nha-dat', array_map( static fn( $p ) => $p[0], $hh27_deals ) ); ?>
			</div>
			<?php $first = true; ?>
			<?php foreach ( $hh27_deals as $key => list( $label, $q, $link ) ) : ?>
				<div class="h27-panel" role="tabpanel" id="h27-panel-<?php echo esc_attr( $key ); ?>" aria-labelledby="h27-tab-<?php echo esc_attr( $key ); ?>"<?php echo $first ? '' : ' hidden'; ?>>
					<div class="h27-grid4">
						<?php
						while ( $q->have_posts() ) :
							$q->the_post();
							$l_area  = hh_meta( 'hh_area' ) ? ( function_exists( 'hh_vn_num' ) ? hh_vn_num( hh_meta( 'hh_area' ) ) : hh_meta( 'hh_area' ) ) . ' m²' : '';
							$l_thumb = has_post_thumbnail() ? get_post_thumbnail_id() : get_post_thumbnail_id( (int) hh_meta( 'hh_project' ) );
							?>
							<a class="h27-lc" href="<?php the_permalink(); ?>">
								<span class="h27-lc__img"><?php echo $l_thumb ? wp_get_attachment_image( $l_thumb, 'hh-card', false, array( 'loading' => 'lazy', 'alt' => get_the_title() ) ) : ''; // phpcs:ignore ?></span>
								<small><?php echo esc_html( implode( ' · ', array_filter( array( $hh27_place( get_the_ID(), 'hh_address' ), $l_area ) ) ) ); ?></small>
								<span class="h27-lc__title"><?php the_title(); ?></span>
								<span class="h27-lc__price"><?php echo esc_html( hh_listing_price() ); ?></span>
							</a>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
					<p class="h27-center"><a class="h27-link" href="<?php echo esc_url( $link ); ?>">Xem tất cả nhà đất <?php echo esc_html( hh_lcfirst( $label ) ); ?> →</a></p>
				</div>
				<?php $first = false; ?>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

	<section class="h27-about">
		<div class="container h27-about__grid">
			<figure class="h27-polaroid">
				<img src="<?php echo esc_url( hoanghiep_photo( 'portrait' ) ); ?>" alt="<?php echo esc_attr( hoanghiep_opt( 'hh_person_name' ) . ' – ' . hoanghiep_opt( 'hh_person_title' ) ); ?>" loading="lazy" width="900" height="1125">
				<figcaption><?php echo esc_html( hoanghiep_opt( 'hh_person_name' ) ); ?> · Đà Nẵng</figcaption>
			</figure>
			<div>
				<p class="h27-eyebrow">Người tư vấn</p>
				<span class="h27-rule"></span>
				<h2 class="h27-h2"><?php echo esc_html( hoanghiep_opt( 'hh_person_name' ) ); ?></h2>
				<p class="h27-quote">Hiệp có hơn 15 năm gắn bó với thị trường bất động sản Đà Nẵng và miền Trung. Đi lên từ trưởng nhóm, trưởng phòng, giám đốc sàn, giám đốc kinh doanh đến CEO, Hiệp hiểu rõ từng dự án, từng khu vực và cách chọn đúng sản phẩm cho nhu cầu ở hay đầu tư.</p>
				<ol class="h27-steps">
					<li><i>01</i><b>Lắng nghe nhu cầu</b><span>Ngân sách, khu vực, ở hay đầu tư.</span></li>
					<li><i>02</i><b>Chọn lọc &amp; dẫn xem</b><span>Danh sách phù hợp, xem thực tế.</span></li>
					<li><i>03</i><b>Đàm phán &amp; pháp lý</b><span>Thương lượng giá, kiểm tra giấy tờ.</span></li>
					<li><i>04</i><b>Công chứng &amp; bàn giao</b><span>Hỗ trợ vay, sang tên, nhận nhà.</span></li>
				</ol>
				<div class="h27-btns">
					<a class="h27-btn h27-btn--act" href="<?php echo esc_url( $hh27_zalo ); ?>" target="_blank" rel="noopener">Nhắn Zalo cho Hiệp</a>
					<a class="h27-btn h27-btn--line" href="<?php echo esc_attr( $hh27_tel ); ?>">Gọi <?php echo esc_html( hoanghiep_opt( 'hh_phone' ) ); ?></a>
				</div>
			</div>
		</div>
	</section>

<?php
$news = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 4, 'ignore_sticky_posts' => true ) );
if ( $news->have_posts() ) :
	$blog = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/tin-tuc/' );
	?>
	<section class="h27-news">
		<div class="container">
			<div class="h27-head">
				<div>
					<p class="h27-eyebrow">Thị trường</p>
					<span class="h27-rule"></span>
					<h2 class="h27-h2">Tin hạ tầng &amp; thị trường</h2>
				</div>
				<a class="h27-link" href="<?php echo esc_url( $blog ); ?>">Xem tất cả tin →</a>
			</div>
			<div class="h27-news__grid">
				<?php
				$n = 0;
				while ( $news->have_posts() ) :
					$news->the_post();
					$cat = get_the_category();
					if ( 0 === $n ) :
						?>
						<a class="h27-nbig" href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); ?>
							<small><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?><?php echo $cat ? ' · ' . esc_html( $cat[0]->name ) : ''; ?></small>
							<span class="h27-nbig__title"><?php the_title(); ?></span>
						</a>
						<div>
					<?php else : ?>
						<a class="h27-nrow" href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); ?>
							<span><small><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></small><span class="h27-nrow__title"><?php the_title(); ?></span></span>
						</a>
						<?php
					endif;
					++$n;
				endwhile;
				wp_reset_postdata();
				?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php $cta = $hh27_img( 'da-nang/cau-rong-song-han-hoang-hon.jpg' ); ?>
	<section class="h27-cta"<?php echo $cta ? ' style="--h27-cta:url(' . esc_url( $cta ) . ')"' : ''; ?>>
		<div class="container">
			<p class="h27-eyebrow h27-eyebrow--l">Tham quan dự án</p>
			<h2 class="h27-h2">Hẹn lịch xem nhà cùng Hiệp</h2>
			<p>Anh chị để lại nhu cầu, Hiệp gửi danh sách phù hợp và hẹn giờ xem thực tế.</p>
			<div class="h27-btns">
				<a class="h27-btn h27-btn--act" href="#lien-he">Để lại nhu cầu</a>
				<a class="h27-btn h27-btn--ghost" href="<?php echo esc_url( $hh27_zalo ); ?>" target="_blank" rel="noopener">Nhắn Zalo <?php echo esc_html( hoanghiep_opt( 'hh_phone' ) ); ?></a>
			</div>
		</div>
	</section>

</div>
