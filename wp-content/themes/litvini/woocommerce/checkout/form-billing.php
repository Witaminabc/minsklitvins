<?php
/**
 * Checkout billing information form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-billing.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 * @global WC_Checkout $checkout
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="woocommerce-billing-fields">
	<?php if ( wc_ship_to_billing_address_only() && WC()->cart->needs_shipping() ) : ?>

		<!-- <h3><?php esc_html_e( 'Billing &amp; Shipping', 'woocommerce' ); ?></h3> -->

	<?php else : ?>

		<!-- <h3>Контактное лицо</h3> -->

	<?php endif; ?>

	<?php do_action( 'woocommerce_before_checkout_billing_form', $checkout ); ?>

	<div class="woocommerce-billing-fields__field-wrapper">
		<?php
		$fields = $checkout->get_checkout_fields( 'billing' );

		foreach ( $fields as $key => $field ) {
			woocommerce_form_field( $key, $field, $checkout->get_value( $key ) );
		}
		?>
	</div>

	<div class="cart_zone_dilevery">
		<p>Доставка осуществляется по адресам, расположенным в <a href="/delivery/">желтой</a> и <a href="/delivery/">зеленой зонах</a>.</p>
		<div class="icon">
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
			<g opacity="0.2">
			<path d="M11 9H13V7H11M12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM12 2C10.6868 2 9.38642 2.25866 8.17317 2.7612C6.95991 3.26375 5.85752 4.00035 4.92893 4.92893C3.05357 6.8043 2 9.34784 2 12C2 14.6522 3.05357 17.1957 4.92893 19.0711C5.85752 19.9997 6.95991 20.7362 8.17317 21.2388C9.38642 21.7413 10.6868 22 12 22C14.6522 22 17.1957 20.9464 19.0711 19.0711C20.9464 17.1957 22 14.6522 22 12C22 10.6868 21.7413 9.38642 21.2388 8.17317C20.7362 6.95991 19.9997 5.85752 19.0711 4.92893C18.1425 4.00035 17.0401 3.26375 15.8268 2.7612C14.6136 2.25866 13.3132 2 12 2ZM11 17H13V11H11V17Z" fill="black"/>
			</g>
			</svg>
		</div>
	</div>

	<div class="choice_restaurant_wrapp">

			<?php 
			$second_categories = array();
			// Получаем категории верхнего уровня
			$top_level_cats = get_top_level_categories();

			foreach ($top_level_cats as $parent_cat) {
				// Получаем дочерние категории
				$child_categories = get_terms(array(
					'taxonomy' => 'product_cat',
					'hide_empty' => true,
					'parent' => $parent_cat->term_id
				));

				// Если есть дочерние категории, добавляем их в массив
				if (!empty($child_categories)) {
					foreach ($child_categories as $child_cat) {
						// Добавляем слаг родительской категории к каждому дочернему элементу
						$child_cat->parent_slug = $parent_cat->slug;
						$second_categories[] = $child_cat;
					}
				}
			}

			$counter = 1;

			foreach ($second_categories as $cat_city) :
				// Проверяем, совпадает ли слаг категории со слагом кафе
				// $is_active = ($cat_city->slug === $globalCafeSlug) ? 'checked' : '';
			?>
				<div class="choice_restaurant" data-slug="<?php echo $parent_slug = $cat_city->parent_slug; ?>">
					<input type="radio" name="choice_restaurant" id="choices_restaurant_<?php echo $counter; ?>" value="<?php the_field('city_name_restaurant', 'product_cat_' . $cat_city->term_id); ?>" <?php //echo $is_active; ?>>
					<label for="choices_restaurant_<?php echo $counter; ?>">
						<span class="name"><?php the_field('city_name_restaurant', 'product_cat_' . $cat_city->term_id); ?></span>
						<span class="city"><?php the_field('city_gorod_restaurant', 'product_cat_' . $cat_city->term_id); ?></span>
						<span class="adress"><?php the_field('city_street_restaurant', 'product_cat_' . $cat_city->term_id); ?></span>
					</label>
				</div>
			<?php
				$counter++;
			endforeach;
			?>

	</div>


	<h3 class="data_and_time_speed_title">Время доставки</h3>

	<div class="data_and_time_speed">
		<input type="checkbox" name="data_and_time" id="inp_data_and_time_speen">
		<label for="inp_data_and_time_speen" class="label_data_and_time_speen">
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
			<g opacity="0.2">
			<path d="M11 9H13V7H11M12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM12 2C10.6868 2 9.38642 2.25866 8.17317 2.7612C6.95991 3.26375 5.85752 4.00035 4.92893 4.92893C3.05357 6.8043 2 9.34784 2 12C2 14.6522 3.05357 17.1957 4.92893 19.0711C5.85752 19.9997 6.95991 20.7362 8.17317 21.2388C9.38642 21.7413 10.6868 22 12 22C14.6522 22 17.1957 20.9464 19.0711 19.0711C20.9464 17.1957 22 14.6522 22 12C22 10.6868 21.7413 9.38642 21.2388 8.17317C20.7362 6.95991 19.9997 5.85752 19.0711 4.92893C18.1425 4.00035 17.0401 3.26375 15.8268 2.7612C14.6136 2.25866 13.3132 2 12 2ZM11 17H13V11H11V17Z" fill="black"/>
			</g>
			</svg>
			<p>Чем быстрее, тем лучше</p>
			<span><i></i></span>
		</label>
	</div>

	<div class="data_and_time_dilevery">
		<input type="checkbox" name="data_and_time" id="inp_data_and_time_dilevery">
		<label for="inp_data_and_time_dilevery" class="label_data_and_time_dilevery">
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
			<g opacity="0.2">
			<path d="M11 9H13V7H11M12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM12 2C10.6868 2 9.38642 2.25866 8.17317 2.7612C6.95991 3.26375 5.85752 4.00035 4.92893 4.92893C3.05357 6.8043 2 9.34784 2 12C2 14.6522 3.05357 17.1957 4.92893 19.0711C5.85752 19.9997 6.95991 20.7362 8.17317 21.2388C9.38642 21.7413 10.6868 22 12 22C14.6522 22 17.1957 20.9464 19.0711 19.0711C20.9464 17.1957 22 14.6522 22 12C22 10.6868 21.7413 9.38642 21.2388 8.17317C20.7362 6.95991 19.9997 5.85752 19.0711 4.92893C18.1425 4.00035 17.0401 3.26375 15.8268 2.7612C14.6136 2.25866 13.3132 2 12 2ZM11 17H13V11H11V17Z" fill="black"/>
			</g>
			</svg>
			<p>Заказ ко времени</p>
			<span><i></i></span>
		</label>

		<div class="data_and_time_dilevery_wrapp">
			<div class="data_and_time_dilevery_cont">
				<div class="triagle">
					<svg xmlns="http://www.w3.org/2000/svg" width="22" height="11" viewBox="0 0 22 11" fill="none">
					<path d="M11 0L21.3923 10.5H0.607696L11 0Z" fill="#F8F5F0"/>
					</svg>
				</div>
				<div class="cart_inp_field">
					<label>
						<span>Выберите дату</span>
						<input type="text" id="datepickers" name="date_diveleres" size="30"  required>
					</label>
					<label>
						<span>Время</span>
						<div class="checkout_time_select">
							<div class="select_wrapp_time">
								<div class="custom-selected_time">
									<div class="custom-select-selected_time">
										<span class="selected-option_time">Выберите удобное время доставки</span>
										<div class="ic">
										</div>
									</div>
									<ul class="options_time">

										<?php
										

										// Генерация и вывод интервалов времени
										$timeSlots = generateTimeSlots();
										foreach ($timeSlots as $slot) {
										    echo '<li data-value="' . $slot . '">' . $slot . '</li>' . "\n";
										}

										?>

									</ul>
								</div>
								<input type="hidden" class="selected-value_time" value="" name="time_dileverys" required>
							</div>
						</div>
					</label>
				</div>
			</div>
		</div>

	</div>
</div>

<?php if ( ! is_user_logged_in() && $checkout->is_registration_enabled() ) : ?>
	<div class="woocommerce-account-fields">
		<?php if ( ! $checkout->is_registration_required() ) : ?>

			<p class="form-row form-row-wide create-account">
				<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
					<input class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" id="createaccount" <?php checked( ( true === $checkout->get_value( 'createaccount' ) || ( true === apply_filters( 'woocommerce_create_account_default_checked', false ) ) ), true ); ?> type="checkbox" name="createaccount" value="1" /> <span><?php esc_html_e( 'Create an account?', 'woocommerce' ); ?></span>
				</label>
			</p>

		<?php endif; ?>

		<?php do_action( 'woocommerce_before_checkout_registration_form', $checkout ); ?>

		<?php if ( $checkout->get_checkout_fields( 'account' ) ) : ?>

			<div class="create-account">
				<?php foreach ( $checkout->get_checkout_fields( 'account' ) as $key => $field ) : ?>
					<?php woocommerce_form_field( $key, $field, $checkout->get_value( $key ) ); ?>
				<?php endforeach; ?>
				<div class="clear"></div>
			</div>

		<?php endif; ?>

		<?php do_action( 'woocommerce_after_checkout_registration_form', $checkout ); ?>
	</div>
<?php endif; ?>
	