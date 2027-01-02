<?php
get_header();

$featured_projects = new WP_Query(
	array(
		'post_type'      => 'du-an',
		'posts_per_page' => 5, // Dự án có poster (tâm điểm) được xếp đầu ngay trong truy vấn (thu-tu-du-an.php), không bị rơi khỏi 5 slide.
		'meta_query'     => array(
			array( 'key' => 'hh_p_featured', 'value' => '1' ),
			array(
				'relation' => 'OR',
				array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ),
				array( 'key' => 'hh_p_home_poster', 'value' => '', 'compare' => '!=' ),
			),
		),
	)
);
$hero_image = hoanghiep_opt( 'hh_hero_image' );
// Dự án có poster banner (VD Sun Saphia) lên slide đầu; còn lại giữ thứ tự.
$hh_poster = static function ( $id ) {
	$v = trim( (string) hh_meta( 'hh_p_home_poster', $id ) );
	if ( '' === $v ) {
		return '';
	}
	if ( 0 === strpos( $v, 'plugin:' ) ) {
		return defined( 'HH_CRM_URL' ) ? HH_CRM_URL . ltrim( substr( $v, 7 ), '/' ) : '';
	}
	return ctype_digit( $v ) ? (string) wp_get_attachment_image_url( (int) $v, 'full' ) : $v;
};
if ( $featured_projects->posts ) {
	$order = array_flip( wp_list_pluck( $featured_projects->posts, 'ID' ) );
	usort( $featured_projects->posts, static fn( $a, $b ) => array( '' === $hh_poster( $a->ID ), $order[ $a->ID ] ) <=> array( '' === $hh_poster( $b->ID ), $order[ $b->ID ] ) );
}
?>
<?php
// Video nền đầu trang chủ (biển – cát – hàng dừa, 02/01/2027): có tệp video thì thay ảnh nền từng slide; chữ, nút dự án vẫn trượt bên trên.
$hh_vname = is_file( get_theme_file_path( 'assets/video/bien-dua-2-1280.mp4' ) ) ? 'bien-dua-2' : 'bien-dua'; // bien-dua-2: nước xanh biển trong (02/01/2027).
$hh_video = $featured_projects->have_posts() && is_file( get_theme_file_path( 'assets/video/' . $hh_vname . '-1280.mp4' ) );
?>
<section class="hero<?php echo $hh_video ? ' hero--video' : ''; ?>" data-slider>
	<?php if ( $hh_video ) : ?>
		<?php $hh_v = get_theme_file_uri( 'assets/video/' ); ?>
		<div class="hero__media" aria-hidden="true">
			<picture><source media="(max-width: 700px)" srcset="<?php echo esc_url( $hh_v . $hh_vname . '-540.jpg' ); ?>"><img class="hero__still" src="<?php echo esc_url( $hh_v . $hh_vname . '-1280.jpg' ); ?>" alt="" width="1280" height="720" fetchpriority="high" decoding="async"></picture>
			<video class="hero__video" muted loop playsinline preload="none" tabindex="-1" data-src="<?php echo esc_url( $hh_v . $hh_vname . '-1280.mp4' ); ?>" data-src-m="<?php echo esc_url( $hh_v . $hh_vname . '-540.mp4' ); ?>"></video>
		</div>
		<p class="hero__credit">Video: Ruvim M, Jess Loiterton / Pexels</p>
	<?php endif; ?>
	<?php if ( $featured_projects->have_posts() && $hh_video && hh_home_2027() ) : ?>
		<?php // Trang chủ 2027 (tông 1989): 1 khung kính mờ cố định trên video, dự án nổi bật chuyển xuống khối riêng bên dưới. ?>
		<h1 class="sr-only"><?php echo esc_html( hoanghiep_opt( 'hh_person_name' ) . ' – ' . hoanghiep_opt( 'hh_person_title' ) ); ?></h1>
		<div class="hero__slide is-active">
			<div class="container hero__content h27-hero">
				<p class="h27-hand">Đà Nẵng · Hội An</p>
				<p class="h27-hero__title">Sống bên biển,<br>giữa lòng Đà Nẵng</p>
				<p class="h27-hero__text">Hiệp tư vấn căn hộ, biệt thự, đất nền các dự án Sun Group, Vinhomes, Masterise… Thông tin rõ ràng, giá tham khảo cập nhật.</p>
				<div class="hero__actions">
					<a class="btn btn--gold" href="tel:<?php echo esc_attr( hoanghiep_tel() ); ?>">Gọi <?php echo esc_html( hoanghiep_opt( 'hh_phone' ) ); ?></a>
					<a class="btn btn--ghost" href="#du-an-noi-bat">Khám phá dự án</a>
				</div>
			</div>
		</div>
		<?php wp_reset_postdata(); ?>
	<?php elseif ( $featured_projects->have_posts() ) : ?>
		<h1 class="sr-only"><?php echo esc_html( hoanghiep_opt( 'hh_person_name' ) . ' – ' . hoanghiep_opt( 'hh_person_title' ) ); ?></h1>
		<?php
		$i = 0;
		while ( $featured_projects->have_posts() ) :
			$featured_projects->the_post();
			$status = hh_option_label( hh_project_schema(), 'hh_p_status', hh_meta( 'hh_p_status' ) );
			?>
			<?php
			// Slide sau slide đầu: chưa tải ảnh (data-src), main.js tải khi slide sắp hiện – trang chủ mở nhanh hơn.
			$hh_defer = $hh_defer ?? static fn( $html, $n ) => $n ? preg_replace( '/\s(src|srcset)=/', ' data-$1=', $html ) : $html;
			?>
			<?php $poster = $hh_poster( get_the_ID() ); ?>
			<div class="hero__slide<?php echo 0 === $i ? ' is-active' : ''; ?><?php echo $poster ? ' hero__slide--poster' : ''; ?>">
				<?php if ( $hh_video ) : ?>
				<?php elseif ( $poster ) : ?>
					<?php ob_start(); ?><picture><source media="(max-width: 900px)" srcset="<?php echo esc_url( $poster ); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'hh-hero', array( 'class' => 'hero__bg hero__bg--poster', 'loading' => 0 === $i ? 'eager' : 'lazy', 'fetchpriority' => 0 === $i ? 'high' : 'low', 'alt' => '' ) ); } else { echo '<img class="hero__bg hero__bg--poster" src="' . esc_url( $poster ) . '" alt="" loading="' . ( 0 === $i ? 'eager' : 'lazy' ) . '">'; } ?></picture><?php echo $hh_defer( ob_get_clean(), $i ); // phpcs:ignore ?>
				<?php else : ?>
					<?php
					// Điện thoại (khung đứng): bản cắt dọc 1080×1440 WebP – nét và nhẹ hơn ảnh ngang 1920×900.
					$hh_m   = function_exists( 'hh_hero_mobile_url' ) ? hh_hero_mobile_url( get_post_thumbnail_id() ) : '';
					$hh_img = get_the_post_thumbnail( null, 'hh-hero', array( 'class' => 'hero__bg', 'loading' => 0 === $i ? 'eager' : 'lazy', 'fetchpriority' => 0 === $i ? 'high' : 'low', 'alt' => '', 'sizes' => '100vw' ) );
					if ( $hh_m ) {
						$hh_img = '<picture><source media="(max-width: 700px)" type="image/webp" srcset="' . esc_url( $hh_m ) . '">' . $hh_img . '</picture>';
					}
					echo $hh_defer( $hh_img, $i ); // phpcs:ignore
					?>
				<?php endif; ?>
				<div class="container hero__content<?php echo $poster ? ' hero__content--poster' : ''; ?>">
					<?php if ( $poster && ! $hh_video ) : ?><a class="hero__poster" href="<?php the_permalink(); ?>"><?php echo $hh_defer( '<img src="' . esc_url( $poster ) . '" alt="' . esc_attr( get_the_title() ) . '" width="1100" height="1430" loading="' . ( 0 === $i ? 'eager' : 'lazy' ) . '" decoding="async">', $i ); // phpcs:ignore ?></a><?php endif; ?>
					<p class="eyebrow eyebrow--light">Dự án nổi bật<?php echo $status ? ' · ' . esc_html( $status ) : ''; ?></p>
					<h2 class="hero__title"><?php the_title(); ?></h2>
					<?php if ( hh_meta( 'hh_p_address' ) ) : ?>
						<p class="hero__meta"><?php echo hh_icon( 'pin' ); // phpcs:ignore ?> <?php echo esc_html( hh_meta( 'hh_p_address' ) ); ?></p>
					<?php endif; ?>
					<p class="hero__price"><?php echo esc_html( hh_project_price() ); ?></p>
					<div class="hero__actions">
						<a class="btn btn--gold" href="<?php the_permalink(); ?>">Xem chi tiết dự án</a>
						<a class="btn btn--ghost" href="<?php the_permalink(); ?>#lien-he">Nhận bảng giá</a>
					</div>
				</div>
			</div>
			<?php
			++$i;
		endwhile;
		wp_reset_postdata();
		?>
		<?php if ( $i > 1 ) : ?>
			<div class="hero__dots">
				<?php for ( $d = 0; $d < $i; $d++ ) : ?>
					<button class="<?php echo 0 === $d ? 'is-active' : ''; ?>" aria-label="Slide <?php echo (int) $d + 1; ?>"></button>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	<?php else : ?>
		<div class="hero__slide is-active">
			<?php if ( $hero_image ) : ?>
				<img class="hero__bg" src="<?php echo esc_url( $hero_image ); ?>" alt=""<?php echo hh_img_size_attr( $hero_image ); // phpcs:ignore ?> fetchpriority="high" decoding="async">
			<?php endif; ?>
			<div class="container hero__content hero__content--person">
				<img class="hero__portrait" src="<?php echo esc_url( hoanghiep_photo( 'portrait2' ) ); ?>" alt="<?php echo esc_attr( hoanghiep_opt( 'hh_person_name' ) ); ?>" width="900" height="1350">
				<p class="eyebrow eyebrow--light"><?php echo esc_html( hoanghiep_opt( 'hh_person_title' ) ); ?></p>
				<h1 class="hero__title"><?php echo esc_html( hoanghiep_opt( 'hh_hero_title' ) ); ?></h1>
				<p class="hero__text"><?php echo esc_html( hoanghiep_opt( 'hh_hero_text' ) ); ?></p>
				<div class="hero__actions">
					<a class="btn btn--gold" href="<?php echo esc_url( get_post_type_archive_link( 'du-an' ) ); ?>">Xem dự án</a>
					<a class="btn btn--ghost" href="#lien-he">Nhận tư vấn miễn phí</a>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>

<?php if ( ! hh_home_2027() ) : // Trang chủ 2027: bỏ ô tìm kiếm dưới video như mẫu đã duyệt (menu vẫn có trang tìm kiếm). ?>
<div class="container search-wrap">
	<?php hh_search_box(); ?>
</div>
<?php endif; ?>

<?php if ( hh_home_2027() ) : ?>
	<?php get_template_part( 'template-parts/home-2027' ); // Trang chủ 2027 gọn (02/01/2027). ?>
<?php else : ?>
<?php
// Dự án theo nhóm: Cao tầng, Thấp tầng (kèm các loại con).
$project_sections = array(
	'to-hop'    => array( 'Tổ hợp dự án', 'Khu đô thị · Khu phức hợp · Residence' ),
	'cao-tang'  => array( 'Dự án cao tầng', 'Căn hộ · Penthouse · Duplex · Shop khối đế' ),
	'thap-tang' => array( 'Dự án thấp tầng', 'Biệt thự · Đất nền · Shophouse' ),
);
$shown_projects   = 0;
$tint             = false;
foreach ( $project_sections as $slug => list( $title, $eyebrow ) ) :
	$group = get_term_by( 'slug', $slug, 'loai-du-an' );
	if ( ! $group ) {
		continue;
	}
	$projects = hh_hot_query( 'du-an', array( 'limit' => 6, 'type_term' => $group->term_id ) );
	if ( ! $projects->have_posts() ) {
		continue;
	}
	$shown_projects += $projects->post_count;
	$children        = get_terms( array( 'taxonomy' => 'loai-du-an', 'parent' => $group->term_id, 'hide_empty' => false, 'orderby' => 'term_id' ) );
	?>
	<section class="section<?php echo $tint ? ' section--tint' : ''; ?>">
		<div class="container">
			<?php hh_section_head( $eyebrow, $title, get_term_link( $group ), 'Xem tất cả' ); ?>
			<?php if ( $children && ! is_wp_error( $children ) ) : ?>
				<nav class="type-chips" aria-label="<?php echo esc_attr( $title ); ?>">
					<?php foreach ( $children as $child ) : ?>
						<a href="<?php echo esc_url( get_term_link( $child ) ); ?>"><?php echo esc_html( $child->name ); ?> <span><?php echo (int) $child->count; ?></span></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
			<div class="grid grid--3">
				<?php
				while ( $projects->have_posts() ) :
					$projects->the_post();
					get_template_part( 'template-parts/project-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
	$tint = ! $tint;
endforeach;

// Chưa phân loại dự án nào: hiện danh sách dự án chung.
if ( ! $shown_projects ) :
	$projects = new WP_Query( array( 'post_type' => 'du-an', 'posts_per_page' => 6 ) );
	if ( $projects->have_posts() ) :
		?>
		<section class="section">
			<div class="container">
				<?php hh_section_head( 'Dự án', 'Dự án Đà Nẵng', get_post_type_archive_link( 'du-an' ), 'Tất cả dự án' ); ?>
				<div class="grid grid--3">
					<?php
					while ( $projects->have_posts() ) :
						$projects->the_post();
						get_template_part( 'template-parts/project-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;
?>

<section class="section section--tint">
	<div class="container">
		<?php hh_section_head( 'Bảng giá', 'Bảng giá thị trường Đà Nẵng', hh_deal_url( 'ban' ), 'Xem trang Mua bán' ); ?>
		<?php hh_market_cards(); ?>
	</div>
</section>

<?php
foreach ( array( 'ban' => array( 'Mua bán', 'Nhà đất bán hot mới' ), 'thue' => array( 'Cho thuê', 'Nhà cho thuê hot mới' ) ) as $deal => list( $eyebrow, $title ) ) :
	$listings = hh_hot_query( 'bat-dong-san', array( 'limit' => 8, 'deal' => $deal ) );
	if ( ! $listings->have_posts() ) {
		continue;
	}
	?>
	<section class="section">
		<div class="container">
			<?php hh_section_head( $eyebrow, $title, hh_deal_url( $deal ) ); ?>
			<div class="grid grid--4">
				<?php
				while ( $listings->have_posts() ) :
					$listings->the_post();
					get_template_part( 'template-parts/listing-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endforeach; ?>

<?php
$news = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 5, 'ignore_sticky_posts' => true ) );
if ( $news->have_posts() ) :
	?>
	<section class="section">
		<div class="container">
			<?php hh_section_head( 'Tin tức', 'Tin tức mới nhất', get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '' ); ?>
			<div class="news-layout">
				<?php
				$n = 0;
				while ( $news->have_posts() ) :
					$news->the_post();
					if ( 0 === $n ) :
						?>
						<article class="news-lead">
							<a class="news-lead__media" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="media-placeholder"><?php echo hh_icon( 'file' ); // phpcs:ignore ?></span>
								<?php endif; ?>
							</a>
							<div class="news-lead__body">
								<p class="post-card__date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?><?php $cat = get_the_category(); echo $cat ? ' · ' . esc_html( $cat[0]->name ) : ''; ?></p>
								<h3 class="news-lead__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							</div>
						</article>
						<ul class="news-list">
					<?php else : ?>
						<li>
							<a class="news-list__media" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="media-placeholder"><?php echo hh_icon( 'file' ); // phpcs:ignore ?></span>
								<?php endif; ?>
							</a>
							<div>
								<p class="post-card__date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
								<a class="news-list__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</div>
						</li>
						<?php
					endif;
					++$n;
				endwhile;
				wp_reset_postdata();
				?>
				</ul>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section section--tint about-home">
	<div class="container about-home__grid">
		<div class="about-home__photo">
			<img src="<?php echo esc_url( hoanghiep_photo( 'portrait' ) ); ?>" alt="<?php echo esc_attr( hoanghiep_opt( 'hh_person_name' ) . ' – ' . hoanghiep_opt( 'hh_person_title' ) ); ?>" loading="lazy" width="900" height="1350">
			<p class="about-home__badge"><?php echo esc_html( hoanghiep_opt( 'hh_person_slogan' ) ); ?></p>
		</div>
		<div class="about-home__text">
			<p class="eyebrow">Về <?php echo esc_html( hoanghiep_opt( 'hh_person_name' ) ); ?></p>
			<h2 class="display">Hơn 15 năm đồng hành cùng thị trường Đà Nẵng – miền Trung</h2>
			<p class="lead"><?php echo esc_html( hoanghiep_opt( 'hh_person_bio' ) ); ?></p>
			<?php if ( hoanghiep_opt( 'hh_person_company' ) ) : ?>
				<p class="company-badge company-badge--dark">Hiện công tác tại <strong><?php echo esc_html( hoanghiep_opt( 'hh_person_company' ) ); ?></strong></p>
			<?php endif; ?>
			<?php $stats = hoanghiep_stats(); ?>
			<?php if ( $stats ) : ?>
				<dl class="stats">
					<?php foreach ( $stats as list( $num, $label ) ) : ?>
						<div><dt><?php echo esc_html( $num ); ?></dt><dd><?php echo esc_html( $label ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php else : ?>
				<ul class="promises">
					<li><?php echo hh_icon( 'shield' ); // phpcs:ignore ?><span><strong>Pháp lý minh bạch</strong>Kiểm tra giấy tờ trước khi giới thiệu</span></li>
					<li><?php echo hh_icon( 'search' ); // phpcs:ignore ?><span><strong>Khảo sát thực tế</strong>Thông tin, hình ảnh đúng hiện trạng</span></li>
					<li><?php echo hh_icon( 'handshake' ); // phpcs:ignore ?><span><strong>Đồng hành trọn vẹn</strong>Từ xem nhà đến công chứng, bàn giao</span></li>
				</ul>
			<?php endif; ?>
			<?php hh_highlights( 1, 'highlights highlights--inline' ); ?>
			<div class="about-home__actions">
				<a class="btn btn--navy" href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Tìm hiểu thêm</a>
				<a class="btn btn--outline" href="tel:<?php echo esc_attr( hoanghiep_tel() ); ?>"><?php echo hh_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( hoanghiep_opt( 'hh_phone' ) ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php
$areas = get_terms( array( 'taxonomy' => 'khu-vuc', 'hide_empty' => true, 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) );
if ( $areas && ! is_wp_error( $areas ) ) :
	?>
	<section class="section">
		<div class="container">
			<?php hh_section_head( 'Khu vực', 'Bất động sản theo khu vực Đà Nẵng' ); ?>
			<div class="area-grid">
				<?php foreach ( $areas as $t ) : ?>
					<a class="area-chip" href="<?php echo esc_url( get_term_link( $t ) ); ?>">
						<strong><?php echo esc_html( $t->name ); ?></strong>
						<span><?php echo (int) $t->count; ?> tin &amp; dự án</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section section--navy">
	<div class="container">
		<div class="section-head section-head--light">
			<div>
				<p class="eyebrow eyebrow--light">Quy trình</p>
				<h2 class="section-head__title">Làm việc cùng Hiệp như thế nào?</h2>
			</div>
		</div>
		<ol class="steps">
			<li><strong>Lắng nghe nhu cầu</strong><span>Ngân sách, khu vực, mục đích ở hay đầu tư.</span></li>
			<li><strong>Chọn lọc &amp; dẫn xem</strong><span>Gửi danh sách phù hợp, sắp xếp lịch xem thực tế.</span></li>
			<li><strong>Đàm phán &amp; pháp lý</strong><span>Thương lượng giá, kiểm tra giấy tờ, soạn hợp đồng.</span></li>
			<li><strong>Công chứng &amp; bàn giao</strong><span>Hỗ trợ vay, sang tên và nhận nhà trọn vẹn.</span></li>
		</ol>
	</div>
</section>

<?php endif; // hh_home_2027 ?>

<?php get_template_part( 'template-parts/cta' ); ?>
<?php
get_footer();
