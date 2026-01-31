<?php
/**
 * Запись в цикле (loop.php)
 * @package WordPress
 * @subpackage your-clean-template-3
 */ 
global $product;
?>

<div class="product_item_wrapp">
	<div class="product_item" id="post-<?php the_ID(); ?>">
		<?php if( has_post_thumbnail() ) { ?>
		<a href="<?php the_post_thumbnail_url( 'large' ); ?>" class="image" data-fancybox>
			<img src="<?php the_post_thumbnail_url( 'large' ); ?>" alt="">
		</a>
		<?php } else { ?>
			<div class="image">
				<img src="<?php echo get_template_directory_uri(); ?>/img/no-image.jpg" alt="">
			</div>
		<?php } ?>
		<div class="content">
			<h3><?php the_title(); ?></h3>

			<?php 
				$content = get_the_content('');
				$trimmed_content = wp_trim_words( $content, 28, '' );
				
			?>
			<?php if($trimmed_content) { ?>
			<p class="desc">
				<?php echo $trimmed_content; ?>
			</p>
			<?php } ?>
			<div class="product_item_nav">
				<div class="product_item_state">
					<?php if ( $price_html = $product->get_price_html() ) : ?>
						<p class="price"><?php echo $price_html; ?></p>
					<?php endif; ?>
					<?php 
						$product_id = wc_get_product(get_the_ID());
						$weight = $product_id->get_weight(); 
					?>
					<?php if( get_field('product_weight_no_formating') ): ?>
					<p class="gramm">(<?php the_field('product_weight_no_formating'); ?> г)</p>
					<?php endif; ?>
				</div>
				

				<?php // echo wc_get_stock_html( $product ); // WPCS: XSS ok.

				if ( $product->is_in_stock() ) { ?>

					<?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>

					<form class="cart" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data'>
						<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>

						<?php
						do_action( 'woocommerce_before_add_to_cart_quantity' );

						woocommerce_quantity_input(
							array(
								'min_value'   => apply_filters( 'woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product ),
								'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product ),
								'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(), // WPCS: CSRF ok, input var ok.
							)
						);

						do_action( 'woocommerce_after_add_to_cart_quantity' );
						?>

						<?php if ( $product && $product->get_id() ) { ?>

							<?php
								$term_slug  = 'lunch-menu';
								$taxonomy = 'product_cat';
							?>
							<?php if ( has_term( $term_slug, $taxonomy, $product->get_id() ) ) { ?>

								
								<?php 
								// Get start and end time from ACF fields
								$startHourACF = get_field('lunch_menu_start', 'option'); 
								$endHourACF = get_field('lunch_menu_end', 'option'); 

								// Use get_option to get the timezone string
								$timezone_string = get_option('timezone_string');
								$timezone_string = $timezone_string ? $timezone_string : 'UTC';

								// Create DateTime objects
								$date_start = new DateTime($startHourACF, new DateTimeZone($timezone_string));
								$date_end = new DateTime($endHourACF, new DateTimeZone($timezone_string));

								// Convert to Moscow Standard Time (UTC+3)
								$date_start->setTimezone(new DateTimeZone('Europe/Moscow'));
								$date_end->setTimezone(new DateTimeZone('Europe/Moscow'));

								// Get the current time in Moscow
								$currentDateTime = new DateTime('now', new DateTimeZone('Europe/Moscow'));

								// Format times for comparison
								$startTimeFormatted = $date_start->format('H:i'); 
								$endTimeFormatted = $date_end->format('H:i');
								$currentTimeFormatted = $currentDateTime->format('H:i');

								// Convert times to minutes for accurate comparison
								$startTimeInMinutes = intval($date_start->format('H')) * 60 + intval($date_start->format('i'));
								$endTimeInMinutes = intval($date_end->format('H')) * 60 + intval($date_end->format('i'));
								$currentTimeInMinutes = intval($currentDateTime->format('H')) * 60 + intval($currentDateTime->format('i'));
								?>

								<?php if ($currentTimeInMinutes >= $startTimeInMinutes && $currentTimeInMinutes < $endTimeInMinutes) { ?>
								    <button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="single_add_to_cart_button button alt<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>">Выбрать</button>
								<?php } else if (get_post_meta(get_the_ID(), '_stock_status', true) == 'outofstock') { ?>
								    <button type="button" class="single_add_to_cart_button_disabled">Выбрать</button>
								<?php } else {?>
									 <button type="button" class="single_add_to_cart_button_disabled">Выбрать</button>
								<?php } ?>

							<?php } elseif ( has_term( 'souvenirs', $taxonomy, $product->get_id() ) ) { ?>
								
								
								<?php 
								// Get start and end time from ACF fields
								$startHourACF = get_field('souvenirs_date_start', 'option'); 
								$endHourACF = get_field('souvenirs_date_end', 'option'); 

								// Use get_option to get the timezone string
								$timezone_string = get_option('timezone_string');
								$timezone_string = $timezone_string ? $timezone_string : 'UTC';

								// Create DateTime objects
								$date_start = new DateTime($startHourACF, new DateTimeZone($timezone_string));
								$date_end = new DateTime($endHourACF, new DateTimeZone($timezone_string));

								// Convert to Moscow Standard Time (UTC+3)
								$date_start->setTimezone(new DateTimeZone('Europe/Moscow'));
								$date_end->setTimezone(new DateTimeZone('Europe/Moscow'));

								// Get the current time in Moscow
								$currentDateTime = new DateTime('now', new DateTimeZone('Europe/Moscow'));

								// Format times for comparison
								$startTimeFormatted = $date_start->format('H:i'); 
								$endTimeFormatted = $date_end->format('H:i');
								$currentTimeFormatted = $currentDateTime->format('H:i');

								// Convert times to minutes for accurate comparison
								$startTimeInMinutes = intval($date_start->format('H')) * 60 + intval($date_start->format('i'));
								$endTimeInMinutes = intval($date_end->format('H')) * 60 + intval($date_end->format('i'));
								$currentTimeInMinutes = intval($currentDateTime->format('H')) * 60 + intval($currentDateTime->format('i'));
								?>

								<?php if ($currentTimeInMinutes >= $startTimeInMinutes && $currentTimeInMinutes < $endTimeInMinutes) { ?>
								    <button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="single_add_to_cart_button button alt<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>">Выбрать</button>
								<?php } else { ?>
								    <button type="button" class="single_add_to_cart_button_disabled">Выбрать</button>
								<?php } ?>

							<?php } else { ?>
								

								<?php 
								// Get start and end time from ACF fields
								$startHourACF = get_field('other_menu_start', 'option'); 
								$endHourACF = get_field('other_menu_end', 'option'); 

								// Use get_option to get the timezone string
								$timezone_string = get_option('timezone_string');
								$timezone_string = $timezone_string ? $timezone_string : 'UTC';

								// Create DateTime objects
								$date_start = new DateTime($startHourACF, new DateTimeZone($timezone_string));
								$date_end = new DateTime($endHourACF, new DateTimeZone($timezone_string));

								// Convert to Moscow Standard Time (UTC+3)
								$date_start->setTimezone(new DateTimeZone('Europe/Moscow'));
								$date_end->setTimezone(new DateTimeZone('Europe/Moscow'));

								// Get the current time in Moscow
								$currentDateTime = new DateTime('now', new DateTimeZone('Europe/Moscow'));

								// Format times for comparison
								$startTimeFormatted = $date_start->format('H:i'); 
								$endTimeFormatted = $date_end->format('H:i');
								$currentTimeFormatted = $currentDateTime->format('H:i');

								// Convert times to minutes for accurate comparison
								$startTimeInMinutes = intval($date_start->format('H')) * 60 + intval($date_start->format('i'));
								$endTimeInMinutes = intval($date_end->format('H')) * 60 + intval($date_end->format('i'));
								$currentTimeInMinutes = intval($currentDateTime->format('H')) * 60 + intval($currentDateTime->format('i'));
								?>

								<?php if ($currentTimeInMinutes >= $startTimeInMinutes && $currentTimeInMinutes < $endTimeInMinutes) { ?>
								    <button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="single_add_to_cart_button button alt<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>">Выбрать</button>
								<?php } else { ?>
								    <button type="button" class="single_add_to_cart_button_disabled">Выбрать</button>
								<?php } ?>

							<?php } ?>

						<?php } ?>


						

						<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
					</form>

					<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>

				<?php } else { ?>
					<form class="cart">
						<button type="button" class="single_add_to_cart_button_disabled">Выбрать</button>
					</form>
				<?php } ?>

			</div>
			
		</div>
	</div>
</div>