<?php
/**
 * Главная
 * @package WordPress
 * @subpackage your-clean-template-3
 * Template Name: Главная
 */
get_header();
?>


<?php
// Проверяем, включен ли блок
if (get_field('m_oneblock_onn')) : 

$cat_cities = get_top_level_categories();
$second_categories = get_all_second_level_categories();

	// Получаем ID блока и логотип
	$oneblock_id = get_field('m_oneblock_id');
	$logo = get_field('m_oneblock_logo');
	$video = get_field('m_oneblock_video');

	// Проверяем, включено ли объявление
	$promo_on = get_field('m_oneblock_promo_onn');
	// Получаем заголовок объявления, текст и ссылку, если объявление включено
	if ($promo_on) {
		$promotitle = get_field('m_oneblock_promotitle');
		$promotext = get_field('m_oneblock_promotext');
		$promolink = get_field('m_oneblock_promolink');
	}

	// Ссылки на соц сети
	$instagram = get_field('m_oneblock_instagram');
	$telegram = get_field('m_oneblock_telegram');

?>

<div class="main_promo" id="<?php echo esc_attr($oneblock_id); ?>">
	<?php if ($video): ?>
		<video src="<?php echo $video; ?>" playsinline="" loop="" autoplay="autoplay" muted="" preload="auto" class="video_bg">
		    <source src="<?php echo $video; ?>" type='video/mp4; codecs="avc1.42E01E, mp4a.40.2"'/>
		    <source src="<?php echo get_template_directory_uri(); ?>/video/back_video.webm" type='video/webm; codecs="vp8, vorbis"' />
		   	<source src="<?php echo get_template_directory_uri(); ?>/video/back_video.ogv" type='video/ogg; codecs="theora, vorbis"' />
		 </video>
		
	<?php endif ?>
	<div class="main_promo_logo">
		<?php if ($logo): ?>
		<img src="<?php echo $logo['url']; ?>" alt="<?php echo $logo['alt'] ?>">
		<?php endif ?>
	</div>
	<div class="main_promo_wrapp">
		<div class="main_promo_content">

			<?php if ($promo_on): ?>
				<div class="informer_promo">
					<?php if ($promotitle): ?>
						<h3><?php echo $promotitle; ?></h3>
					<?php endif; ?>

					<?php if ($promotext): ?>
						<p><?php echo $promotext; ?></p>
					<?php endif; ?>

					<?php if ($promolink && is_array($promolink)): ?>
						<a href="<?php echo $promolink['url']; ?>" target="<?php echo $promolink['target']; ?>">
							<?php echo $promolink['title']; ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="main_promo_nav">

				<div class="main_promo_select">
					<div class="select_wrapp">
						<div class="custom-selected">
							<div class="custom-select-selected">
								<span class="selected-option"><?php echo $globalCafeAddress; ?></span>
								<div class="ic">
									<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
									<path d="M7.41 8.58008L12 13.1701L16.59 8.58008L18 10.0001L12 16.0001L6 10.0001L7.41 8.58008Z" fill="white"/>
									</svg>
								</div>
							</div>
							<ul class="options">
								<?php foreach ($cat_cities as $cat_city): ?>
									<li data-value="<?php echo $cat_city->slug; ?>"><?php echo $cat_city->name; ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<input type="hidden" class="selected-value" value="<?php echo $globalCafeSlug; ?>" name="cafe_address">
					</div>
				</div>

				<div class="main_promo_nav_btn">
					<a href="#main_menu">
						<span>Смотреть меню</span>
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
						<path d="M7.41 8.58008L12 13.1701L16.59 8.58008L18 10.0001L12 16.0001L6 10.0001L7.41 8.58008Z" fill="white"/>
						</svg>
					</a>
					<button type="button" data-toggle="modal" data-target=".modal_order_table">Забронировать стол</button>
				</div>
			</div>
			<div class="main_promo_social">
				<?php if ($instagram): ?>
					<a href="<?php echo $instagram; ?>" target="_blank">
						<svg enable-background="new 0 0 512 512" id="Layer_1" version="1.1" viewBox="0 0 512 512" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g><path d="M505,257c0,34.8-0.7,69.7,0.2,104.5c1.5,61.6-37.2,109.2-86.5,130.4c-19.8,8.5-40.6,13-62.1,13c-67.3,0.1-134.7,1-202-0.3   c-50.7-1-92.4-22.2-122.3-64c-15.7-22-23.2-47-23.2-74.1c0-71.7,0-143.3,0-215c0-58.5,28.5-99.4,79.1-126C110.2,14,134.1,9.1,159,9   c65.3,0,130.7-0.4,196,0.2c50.7,0.4,93,19.8,124.2,60.6c17.4,22.8,25.8,49,25.8,77.8C505,184,505,220.5,505,257z M46,257   c0,36.7,0,73.3,0,110c0,16.4,3.8,31.8,12.3,45.7c22.3,36.5,56,54.3,97.8,55c67.1,1,134.3,0.4,201.5,0.2c16.5,0,32.5-3.4,47.4-10.5   c40.6-19.4,63.3-50.3,63.1-96.7c-0.4-71-0.1-142-0.1-213c0-20.1-5.7-38.5-17.6-54.7c-23-31.1-54.8-46.4-92.8-46.8   c-67-0.8-134-0.3-201-0.2c-14.3,0-28.1,2.9-41.5,7.9c-36.8,13.7-71,48.4-69.4,99.5C46.9,188,46,222.5,46,257z"/><path d="M257.6,363c-64.5,0-116.5-51.4-116.6-115.4c-0.1-63,52.3-114.6,116.4-114.6c64.3-0.1,116.5,51.4,116.6,114.9   C374,311.3,321.9,362.9,257.6,363z M257.6,326c43.9,0,79.5-35.1,79.4-78.3c-0.1-42.8-35.7-77.8-79.4-77.8   c-43.9,0-79.7,34.9-79.7,78C178,291.1,213.7,326.1,257.6,326z"/><path d="M387.5,98c13.5,0,24.5,11.5,24.5,25.6c-0.1,14.1-11.2,25.5-24.7,25.4c-13.3-0.1-24.2-11.5-24.2-25.3   C363,109.6,374,98,387.5,98z"/></g></svg>
					</a>
				<?php endif ?>
				<?php if ($telegram): ?>
					<a href="<?php echo $telegram; ?>" target="_blank">
						<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
						  <path d="M29.919 6.163l-4.225 19.925c-0.319 1.406-1.15 1.756-2.331 1.094l-6.438-4.744-3.106 2.988c-0.344 0.344-0.631 0.631-1.294 0.631l0.463-6.556 11.931-10.781c0.519-0.462-0.113-0.719-0.806-0.256l-14.75 9.288-6.35-1.988c-1.381-0.431-1.406-1.381 0.288-2.044l24.837-9.569c1.15-0.431 2.156 0.256 1.781 2.013z"/>
						</svg>
					</a>
				<?php endif ?>
			</div>
		</div>
	</div>
</div>

<?php endif ?>

<?php
// Проверяем, включен ли блок
if (get_field('m_menu_onn')) : 

	$menu_block_id = get_field('m_menu_id');

	$delivtime_onn = get_field('informer_onn' , 'option');
	// Получаем заголовок объявления, текст и ссылку, если объявление включено
	if ($delivtime_onn) {
		$informer_text_all = get_field('informer_text_all', 'option');
		$informer_text_launch_menu = get_field('informer_text_launch_menu', 'option');
	}

?>

<div class="main_catalog" id="<?php echo esc_attr($menu_block_id); ?>">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div id="content_catalog">
					<?php 					

					// Получаю слаг категории "По умолчанию"
					$default_cat_slug = get_default_category_menu_slug();

					// Получаю название категории из объекта категории
					$default_category_name = get_term_by('slug', $default_cat_slug, 'product_cat')->name;
					$default_category_name = $default_cat_slug == 'menu' ? 'Все блюда' : $default_category_name;

					?>

					<h2 class="cat-name"><?php echo $default_category_name; ?></h2>
					<?php if ($delivtime_onn): ?>
						<div class="catalog_time inform_all active">
							<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none">
							<path d="M14.6666 20.5001H17.3333V23.1667H14.6666V20.5001ZM14.6666 9.83341H17.3333V17.8334H14.6666V9.83341ZM16 3.16675C8.62663 3.16675 2.66663 9.16675 2.66663 16.5001C2.66663 20.0363 4.07138 23.4277 6.57187 25.9282C7.80998 27.1663 9.27984 28.1484 10.8975 28.8185C12.5152 29.4885 14.249 29.8334 16 29.8334C19.5362 29.8334 22.9276 28.4287 25.428 25.9282C27.9285 23.4277 29.3333 20.0363 29.3333 16.5001C29.3333 14.7491 28.9884 13.0153 28.3184 11.3976C27.6483 9.77996 26.6662 8.31011 25.428 7.07199C24.1899 5.83388 22.7201 4.85175 21.1024 4.18169C19.4847 3.51162 17.7509 3.16675 16 3.16675ZM16 27.1667C13.171 27.1667 10.4579 26.0429 8.45749 24.0426C6.4571 22.0422 5.33329 19.3291 5.33329 16.5001C5.33329 13.6711 6.4571 10.958 8.45749 8.95761C10.4579 6.95722 13.171 5.83341 16 5.83341C18.8289 5.83341 21.542 6.95722 23.5424 8.95761C25.5428 10.958 26.6666 13.6711 26.6666 16.5001C26.6666 19.3291 25.5428 22.0422 23.5424 24.0426C21.542 26.0429 18.8289 27.1667 16 27.1667Z" fill="#B78F3F"/>
							</svg>
							<p><?php echo $informer_text_all; ?></p>
						</div>
					<?php endif ?>

					<?php if ($delivtime_onn): ?>
						<div class="catalog_time inform_lunch ">
							<svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none">
							<path d="M14.6666 20.5001H17.3333V23.1667H14.6666V20.5001ZM14.6666 9.83341H17.3333V17.8334H14.6666V9.83341ZM16 3.16675C8.62663 3.16675 2.66663 9.16675 2.66663 16.5001C2.66663 20.0363 4.07138 23.4277 6.57187 25.9282C7.80998 27.1663 9.27984 28.1484 10.8975 28.8185C12.5152 29.4885 14.249 29.8334 16 29.8334C19.5362 29.8334 22.9276 28.4287 25.428 25.9282C27.9285 23.4277 29.3333 20.0363 29.3333 16.5001C29.3333 14.7491 28.9884 13.0153 28.3184 11.3976C27.6483 9.77996 26.6662 8.31011 25.428 7.07199C24.1899 5.83388 22.7201 4.85175 21.1024 4.18169C19.4847 3.51162 17.7509 3.16675 16 3.16675ZM16 27.1667C13.171 27.1667 10.4579 26.0429 8.45749 24.0426C6.4571 22.0422 5.33329 19.3291 5.33329 16.5001C5.33329 13.6711 6.4571 10.958 8.45749 8.95761C10.4579 6.95722 13.171 5.83341 16 5.83341C18.8289 5.83341 21.542 6.95722 23.5424 8.95761C25.5428 10.958 26.6666 13.6711 26.6666 16.5001C26.6666 19.3291 25.5428 22.0422 23.5424 24.0426C21.542 26.0429 18.8289 27.1667 16 27.1667Z" fill="#B78F3F"/>
							</svg>
							<p><?php echo $informer_text_launch_menu; ?></p>
						</div>
					<?php endif ?>

					<?php 
					
					// $menu_cat = get_term_by('slug', 'menu', 'product_cat');
					// $menu_cat_id = $menu_cat ? $menu_cat->term_id : 0;
					// $menu_cat_slug = $menu_cat ? $menu_cat->slug : 'menu';

					global $globalCafeSlug;
					$product_categories = get_menu_product_categories('menu', $globalCafeSlug);

					?>
					<ul class="catalog_nav">
					   <!--  <?php if ($menu_cat_id): ?>
							<li>
								<button type="button" class="btn_filter_cats active" data-slug="<?php echo $menu_cat_slug; ?>" data-id="<?php echo $menu_cat_id; ?>">
									<span class="icon"><?php the_field('icon_menu_svg', 'product_cat_' . $menu_cat_id); ?></span>
									<span class="name">Все</span>
								</button>
							</li>
						<?php endif; ?> -->

						<?php

						$default_cat_slug = get_default_category_menu_slug();
						// echo '<pre>';
						// print_r($product_categories);
						// echo '</pre>'; 
						
						foreach ($product_categories as $category):
							$cats_name = $category->slug;
							if ($cats_name == 'menu') {
								continue;
							}

							$active = '';

							if ($default_cat_slug == $category->slug) {
								$active = ' active';
								// $cat_name = 'Все';
								$cat_name = $category->name;
							} else {
								$cat_name = $category->name;
							}
						?>

							<li>
								<button type="button" class="btn_filter_cats<?php echo $active; ?>" data-slug="<?php echo $category->slug; ?>" data-id="<?php echo $category->term_id; ?>">
									<span class="icon"><?php the_field('icon_menu_svg', 'product_cat_' . $category->term_id); ?></span>
									<span class="name"><?php echo $cat_name; ?></span>
								</button>
							</li>
						<?php endforeach; ?>
					</ul>

					<?php if( get_field('informer_text' , 'option') ): ?>


					<div class="catalog_informer" id="catalog_informer">
						<p>
							<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
							<path d="M12.6665 18.0001H15.3332V20.6667H12.6665V18.0001ZM12.6665 7.33341H15.3332V15.3334H12.6665V7.33341ZM13.9998 0.666748C6.6265 0.666748 0.666504 6.66675 0.666504 14.0001C0.666504 17.5363 2.07126 20.9277 4.57175 23.4282C5.80986 24.6663 7.27972 25.6484 8.89739 26.3185C10.5151 26.9885 12.2489 27.3334 13.9998 27.3334C17.5361 27.3334 20.9274 25.9287 23.4279 23.4282C25.9284 20.9277 27.3332 17.5363 27.3332 14.0001C27.3332 12.2491 26.9883 10.5153 26.3182 8.89763C25.6482 7.27996 24.666 5.81011 23.4279 4.57199C22.1898 3.33388 20.72 2.35175 19.1023 1.68169C17.4846 1.01162 15.7508 0.666748 13.9998 0.666748ZM13.9998 24.6667C11.1709 24.6667 8.45775 23.5429 6.45736 21.5426C4.45698 19.5422 3.33317 16.8291 3.33317 14.0001C3.33317 11.1711 4.45698 8.458 6.45736 6.45761C8.45775 4.45722 11.1709 3.33341 13.9998 3.33341C16.8288 3.33341 19.5419 4.45722 21.5423 6.45761C23.5427 8.458 24.6665 11.1711 24.6665 14.0001C24.6665 16.8291 23.5427 19.5422 21.5423 21.5426C19.5419 23.5429 16.8288 24.6667 13.9998 24.6667Z" fill="#B78F3F"/>
							</svg>
							<?php the_field('informer_text' , 'option'); ?>
						</p>
						<!-- <div id="countdownTimer"></div> -->
					</div>

					<!-- <script>
						function updateCountdown() {
							const now = new Date();

							// Adjust for Moscow Standard Time (UTC+3)
							const mskTime = new Date(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate(), now.getUTCHours() + 3, now.getUTCMinutes(), now.getUTCSeconds());
							
							// Set the countdown end time to 16:00 MSK
							const endTime = new Date(mskTime);
							endTime.setHours(<?php the_field('informer_date_end' , 'option'); ?>, 0, 0, 0);

							// Set the countdown start time to 15:00 MSK
							const startTime = new Date(endTime);
							startTime.setHours(<?php the_field('informer_date_start' , 'option'); ?>, 0, 0, 0);

							if (mskTime >= startTime && mskTime < endTime) {
								// Calculate the difference in milliseconds
								const diff = endTime - mskTime;

								// Convert milliseconds to minutes and seconds
								let minutes = Math.floor(diff / 1000 / 60);
								let seconds = Math.floor(diff / 1000) % 60;

								// Format the countdown string
								const countdownString = `${minutes}:${seconds}`;

								// Display the countdown
								document.getElementById('countdownTimer').textContent = countdownString;
							} else if (mskTime >= endTime) {
								// Countdown has ended, hide the catalog informer
								document.getElementById('catalog_informer').style.display = 'none';
								document.getElementById('countdownTimer').textContent = "00:00";
								return; // Stop the countdown
							} else {
								// Countdown hasn't started yet
								document.getElementById('catalog_informer').style.display = 'none';
								document.getElementById('countdownTimer').textContent = "00:00";
							}

							// Refresh every second
							setTimeout(updateCountdown, 1000);
						}

						// Initialize the countdown
						updateCountdown();
					</script> -->
					<?php endif; ?>

					<div class="catalog_product">
						<?php 
						global $globalCafeSlug;

						// Получаю слаг категории "По умолчанию"
						$default_cat = get_default_category_menu_slug();

						$posts_other = new WP_Query(array(
							"post_type" => "product",
							"post_status" => "publish",
							"posts_per_page" => 9999,
							"tax_query" => array(
								'relation' => 'AND', // Условие AND означает, что все элементы tax_query должны быть истинными
								array(
									'taxonomy' => 'product_cat',
									'field'    => 'slug',
									'terms'    => $globalCafeSlug,
								),
								array(
									'taxonomy' => 'product_cat',
									'field'    => 'slug',
									'terms'    => $default_cat,
								),
							),
						));

							if ($posts_other->have_posts()) :
								while ($posts_other->have_posts()) : $posts_other->the_post();
										get_template_part("loop-product");
								endwhile;
							endif;
							wp_reset_postdata();
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php endif ?>

<?php
// Проверяем, включен ли блок
if (get_field('m_quote_onn')) : 

	// Получаем ID блока и логотип
	$quote_id = get_field('m_quote_id');

	$quote_text = get_field('m_quote_text');
	$quote_name = get_field('m_quote_name');
	$quote_job = get_field('m_quote_job');

?>
<div class="main_quote" id="<?php echo esc_attr($quote_id); ?>">
	<div class="main_quote_content">
		<h2><?php echo $quote_text; ?></h2>
		<p><strong><?php echo $quote_name; ?></strong> <?php echo $quote_job; ?></p>
	</div>
</div>

<?php endif ?>

<?php 
// Проверяем, включен ли блок
if (get_field('m_interior_onn')): 
	// Получаем ID блока, заголовок и текст
	$interior_id = get_field('m_interior_id');
	$title = get_field('m_interior_title');
	$text = get_field('m_interior_text');
	$gallery = get_field('m_interior_gallery');
?>

<div class="main_interior" id="<?php echo esc_attr($interior_id); ?>">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<?php if ($title): ?>
					<h2><?php echo esc_html($title); ?></h2>
				<?php endif; ?>

				<?php if ($text): ?>
					<p class="sub_tittle"><?php echo wp_kses_post($text); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php if ($gallery): ?>
		<div class="main_interior_container parallax-container">
			<div class="main_interior_scroll ">
				<?php foreach ($gallery as $image): 
					// Получаем скорость движения для текущего изображения
					$data_speed = get_field('m_media_data_speed', $image['ID']);
					// Если скорость не задана, можно использовать значение по умолчанию, например 2
					$data_speed = $data_speed ?: 2;
				?>
					<img src="<?php echo esc_url($image['sizes']['woocommerce_single']); ?>" class="parallax-item no_lazy" data-speed="<?php echo esc_attr($data_speed); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>


</div>

<?php endif; ?>

<?php 
// Проверяем, включен ли блок
$souvenirs_on = get_field('m_souvenirs_onn');

if ($souvenirs_on):
	// Получаем ID блока, заголовок и текст
	$souvenirs_id = get_field('m_souvenirs_id');
	$souvenirs_title = get_field('m_souvenirs_title');
	$souvenirs_text = get_field('m_souvenirs_text');
?>

<div class="main_souvenirs" id="<?php echo esc_attr($souvenirs_id); ?>">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<?php if ($souvenirs_title): ?>
					<h2><?php echo esc_html($souvenirs_title); ?></h2>
				<?php endif; ?>

				<?php if ($souvenirs_text): ?>
					<p class="sub_tittle"><?php echo wp_kses_post($souvenirs_text); ?></p>
				<?php endif; ?>

				<div class="catalog_souvenirs">
					<?php 
					$posts_souvenirs = new WP_Query(array(
						"post_type"        => "product",
						"post_status"      => "publish",
						"posts_per_page"   => 9999,
						'tax_query' => array(
							  array(
								  'taxonomy' => 'product_cat',
								  'field'    => 'slug',
								  'terms'    => 'souvenirs',
							  ),
						),
					));

					if ($posts_souvenirs->have_posts()) :
						while ($posts_souvenirs->have_posts()) : $posts_souvenirs->the_post();
							get_template_part("loop-product");
						endwhile;
					endif;
					wp_reset_postdata();
					?>
					<div class="btn_souvenirs_wrap">
						<button type="button" class="btn_souvenirs_all">
							Показать еще
						</button>
					</div>
				</div>
				
			</div>
		</div>
	</div>
</div>

<?php endif; ?>



<?php 
// Проверяем, включен ли блок
$restaurants_on = get_field('m_restaurants_onn');

if ($restaurants_on):
	// Получаем ID блока и заголовок
	$restaurants_id = get_field('m_restaurants_id');
	$restaurants_title = get_field('m_restaurants_title');
?>

<div class="main_restaurants" id="<?php echo esc_attr($restaurants_id); ?>">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<h2><?php echo esc_html($restaurants_title); ?></h2>
				<div class="restaurants_wrapp">
					<?php if (have_rows('mr_restaurants')): ?>
						<?php while (have_rows('mr_restaurants')): the_row(); 
							// Получаем данные каждого ресторана
							$image = get_sub_field('mr_restaurants_img');
							$title = get_sub_field('mr_restaurants_title');
							$working_hours = get_sub_field('mr_restaurants_working');
							$address = get_sub_field('mr_restaurants_address');
							$phone = get_sub_field('mr_restaurants_phone');
							$card_link = get_sub_field('mr_restaurants_card_link');
							$virtual_link = get_sub_field('mr_restaurants_virtual_link');
						?>
							<div class="restaurants_item_wrapp">
								<div class="restaurants_item">
									<?php if($card_link): ?>
										<a href="<?php echo esc_url($card_link['url']); ?>" class="read_restaurants_maps" target="<?php echo esc_attr($card_link['target']); ?>"></a>
									<?php endif; ?>
									<div class="image">
										<?php if($image): ?>
											<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
										<?php endif; ?>
									</div>
									<div class="content">
										<h3><?php echo esc_html($title); ?></h3>
										<p class="time"><?php echo esc_html($working_hours); ?></p>
										<p class="adress"><?php echo esc_html($address); ?></p>
										<?php if($phone): ?>
											<a href="tel:<?php echo esc_html($phone); ?>" class="phone"><?php echo esc_html($phone); ?></a>
										<?php endif; ?>
									</div>
									<?php if($virtual_link): ?>
										<a href="<?php echo esc_url($virtual_link['url']); ?>" class="read_restaurants_tours" target="<?php echo esc_attr($virtual_link['target']); ?>"><?php echo esc_html($virtual_link['title']); ?></a>
									<?php endif; ?>
								</div>
							</div>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php endif; ?>


<?php 
// Проверяем, включен ли блок
$reviews_on = get_field('m_reviews_onn');

if ($reviews_on):
	// Получаем ID блока и заголовок
	$reviews_id = get_field('m_reviews_id');
	$reviews_title = get_field('m_reviews_title');
	$reviews_text = get_field('m_reviews_text');
?>

<div class="main_review" id="<?php echo esc_attr($reviews_id); ?>">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<h2><?php echo esc_html($reviews_title); ?></h2>
				<p class="sub_tittle"><?php echo wp_kses_post($reviews_text); ?></p>
				
				<div class="owl-carousel carousel_review">
					<?php
					$args = array(
						'status' => 'approve',
						'post_id' => get_the_ID(),
					);
					$comments = get_comments($args);
					foreach ($comments as $comment) { ?> 
						<?php $position = get_comment_meta($comment->comment_ID, 'position', true); ?>
						<div class="item">
							<div class="review_item_wrapp">
								<div class="review_item">
									<div class="reviews_desc_height_wrap">
										<div class="reviews_desc_height <?php if (mb_strlen($comment->comment_content) > 150) { ?> active <?php } ?>">
											<p class="reviews_desc">
												“<?php echo esc_html($comment->comment_content); ?>”
											</p>
										</div>
										<?php if (mb_strlen($comment->comment_content) > 150) { ?> 
											<button type="button" class="btn_all_reviews">Развернуть</button>
										<?php } ?>
									</div>

									<p class="review_author"><?php echo esc_html($comment->comment_author); ?></p>
									<p class="review_jobs"><?php echo esc_html($position) ?></p>
								</div>
							</div>
							
						</div>
					<?php } ?>
				</div>

				<div class="review_navs">
					<button type="button" class="btn_add_review" data-toggle="modal" data-target=".modal_review">Оставить отзыв</button>
					<div class="review_carousel_nav">
						<button type="button" class="review_prev">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M15.41 16.58L10.83 12L15.41 7.41L14 6L8.00003 12L14 18L15.41 16.58Z" fill="white"/>
							</svg>
						</button>
						<button type="button" class="review_next">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
							<path d="M8.58997 16.58L13.17 12L8.58997 7.41L9.99997 6L16 12L9.99997 18L8.58997 16.58Z" fill="white"/>
							</svg>
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal modal_review fade" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
					<path d="M14 1.41L12.59 0L7 5.59L1.41 0L0 1.41L5.59 7L0 12.59L1.41 14L7 8.41L12.59 14L14 12.59L8.41 7L14 1.41Z" fill="#DDAE51"/>
					</svg>
				</button>
				<h3><?php the_field('ofreview_title', 'option'); ?></h3>
				<p class="sub_tittle"><?php the_field('ofreview_subtitle', 'option'); ?></p>
				<div id="comment-form">
					<form action="<?php echo site_url('/wp-comments-post.php'); ?>" method="post" id="commentform">
						<div class="comment_form_wrapp">
							<label>
								<span><?php the_field('ofreview_name', 'option'); ?></span>
								<input type="text" name="author" id="author" placeholder="<?php the_field('ofreview_name_placeholder', 'option'); ?>" required>
							</label>
							<label>
								<span>Номер телефона</span>
								<input type="text" name="telefone" id="telefone" placeholder="" required>
							</label>
							<label>
								<span><?php the_field('ofreview_rest', 'option'); ?></span>
								<div class="checkout_time_select">
									<div class="select_wrapp_time">
										<div class="custom-selected_time">
											<div class="custom-select-selected_time">
												<span class="selected-option_time">Выберите ресторан</span>
												<div class="ic">
												</div>
											</div>
											<ul class="options_time">
												<?php 
												$second_categories = get_all_second_level_categories();
												$counter = 1; // Счетчик для уникальных ID радио-кнопок

												// global $globalCafeSlug;

												foreach ($second_categories as $cat_city) :
												    // Проверяем, совпадает ли слаг категории со слагом кафе
												    // $is_active = ($cat_city->slug === $globalCafeSlug) ? 'checked' : '';
													$city_name = get_field('city_name_restaurant', 'product_cat_' . $cat_city->term_id);
													$city_name_without_br = str_replace('<br>', '', $city_name);
													$city_name_without_br = str_replace('<br/>', '', $city_name_without_br);
													$city_name_without_br = str_replace('<br />', '', $city_name_without_br);
												?>
													<li data-value="<?php echo $city_name_without_br; ?>, <?php the_field('city_gorod_restaurant', 'product_cat_' . $cat_city->term_id); ?>">
														<?php echo $city_name_without_br; ?>, <?php the_field('city_gorod_restaurant', 'product_cat_' . $cat_city->term_id); ?>
													</li>
												<?php
												    $counter++;
												endforeach;
												?>
												
											</ul>
										</div>
										<input type="hidden" class="selected-value_time" value="" name="position" id="position" required>
									</div>
								</div>
							</label>
							<label>
								<span><?php the_field('ofreview_review', 'option'); ?></span>
								<textarea name="comment" id="comment" placeholder="<?php the_field('ofreview_review_placeholder', 'option'); ?>" required></textarea>
							</label>
						</div>
						<input type="hidden" name="comment_post_ID" value="<?php echo get_the_ID(); ?>" id="comment_post_ID">
						<input type="submit" name="submit" id="submit-comment" value="<?php the_field('ofreview_but_text', 'option'); ?>">
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal modal_review_thaks modal_thanks fade" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
					<path d="M14 1.41L12.59 0L7 5.59L1.41 0L0 1.41L5.59 7L0 12.59L1.41 14L7 8.41L12.59 14L14 12.59L8.41 7L14 1.41Z" fill="#DDAE51"/>
					</svg>
				</button>
				<h3><?php the_field('ofreview_thank_title', 'option'); ?></h3>
				<p class="sub_tittle"><?php the_field('ofreview_thank_subtitle','option'); ?></p>
				<!-- <a href="#">Сделать предзаказ</a> -->
			</div>
		</div>
	</div>
</div>

<?php endif; ?>

<?php get_footer(); ?>