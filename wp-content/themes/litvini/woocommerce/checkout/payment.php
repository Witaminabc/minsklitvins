<?php
/**
 * Checkout Payment Section
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/payment.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! wp_doing_ajax() ) {
	do_action( 'woocommerce_review_order_before_payment' );
}
?>
<div id="payment" class="woocommerce-checkout-payment">
	<?php if ( WC()->cart->needs_payment() ) : ?>
		<div class="wc_payment_methods payment_methods methods">
			<?php
			if ( ! empty( $available_gateways ) ) {
				foreach ( $available_gateways as $gateway ) {
					wc_get_template( 'checkout/payment-method.php', array( 'gateway' => $gateway ) );
				}
			} else {
				echo '<li>';
				wc_print_notice( apply_filters( 'woocommerce_no_available_payment_methods_message', WC()->customer->get_billing_country() ? esc_html__( 'Sorry, it seems that there are no available payment methods. Please contact us if you require assistance or wish to make alternate arrangements.', 'woocommerce' ) : esc_html__( 'Please fill in your details above to see available payment methods.', 'woocommerce' ) ), 'notice' ); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment
				echo '</li>';
			}
			?>
		</div>
	<?php endif; ?>

	<!-- <?php
	if ( ! WC()->cart->is_empty() ) {
	    echo '<p class="summ_total mini-cart-total">' . __('Сумма заказа:', 'woocommerce') . ': ' . WC()->cart->get_cart_total() . '</p>';
	}
	?> -->

	<?php $cart_data = wpgid_get_cart_subtotal_and_discount(); ?>

	<?php $total = WC()->cart->get_total('edit'); ?>
	<p class="summ_total mini-cart-total">
		Сумма заказа:
		<span><?php echo number_format($cart_data['subtotal'], 2); ?> BYN</span>
	</p>
	<?php
	// Получаем сумму доставки
	$shipping_total = WC()->cart->get_shipping_total();

	// Выводим сумму доставки, если она больше нуля
	if ($shipping_total > 0) {
		?>
		<p class="summ_total mini-cart-total">
			Сумма доставки:
			<span><?php echo number_format($shipping_total, 2); ?> BYN</span>
		</p>
		<?php
	}
	?>
	<?php 
	    $chosen_methods = WC()->session->get('chosen_shipping_methods');
	    $chosen_shipping = $chosen_methods[0];
	    $has_discount = ($cart_data['discount_all'] > 0);
	    $is_local_pickup = (strpos($chosen_shipping, 'local_pickup') === 0);

	    if ($has_discount || $is_local_pickup) {
	        $summ_total = number_format($cart_data['subtotal'], 2);
	        $itogo_discount = number_format($summ_total - $total, 2);
	        ?>
	        <?php if($itogo_discount == 0.00) {?>
	        
	    	<?php } else{ ?>
	    		<p class="summ_sale">
	    		    Скидка
	    		    <span><?php echo $itogo_discount; ?> BYN</span>
	    		</p>
	    	<?php } ?>
	        <?php
	    }
	?>


	<p class="summ_payment mini-cart-subtotal">
		К оплате
		<span><?php echo $total; ?> BYN</span>
	</p>
	<!-- <?php 
	if ( ! WC()->cart->is_empty() ) {
	    echo '<p class="summ_payment mini-cart-subtotal">' . __('К оплате', 'woocommerce') . ' ' . WC()->cart->get_cart_subtotal() . '</p>';
	}
	 ?> -->
	<div class="form-row place-order">
		<noscript>
			<?php
			/* translators: $1 and $2 opening and closing emphasis tags respectively */
			printf( esc_html__( 'Since your browser does not support JavaScript, or it is disabled, please ensure you click the %1$sUpdate Totals%2$s button before placing your order. You may be charged more than the amount stated above if you fail to do so.', 'woocommerce' ), '<em>', '</em>' );
			?>
			<br/><button type="submit" class="button alt<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="woocommerce_checkout_update_totals" value="<?php esc_attr_e( 'Update totals', 'woocommerce' ); ?>"><?php esc_html_e( 'Update totals', 'woocommerce' ); ?></button>
		</noscript>

		<?php wc_get_template( 'checkout/terms.php' ); ?>

		<?php do_action( 'woocommerce_review_order_before_submit' ); ?>

		<?php echo apply_filters( 'woocommerce_order_button_html', '<button type="submit" class="button alt' . esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ) . '" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr( $order_button_text ) . '" data-value="' . esc_attr( $order_button_text ) . '">Оформить заказ</button>' ); // @codingStandardsIgnoreLine ?>

		<?php do_action( 'woocommerce_review_order_after_submit' ); ?>

		<?php wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' ); ?>
	</div>
</div>
<?php
if ( ! wp_doing_ajax() ) {
	do_action( 'woocommerce_review_order_after_payment' );
}
