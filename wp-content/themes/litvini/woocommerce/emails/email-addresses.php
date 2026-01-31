<?php
/**
 * Email Addresses
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-addresses.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woo.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 5.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$text_align = is_rtl() ? 'right' : 'left';
$address    = $order->get_formatted_billing_address();
$shipping   = $order->get_formatted_shipping_address();

?><table id="addresses" cellspacing="0" cellpadding="0" style="width: 100%; vertical-align: top; margin-bottom: 40px; padding:0;" border="0">
	<tr>
		<td style="text-align:<?php echo esc_attr( $text_align ); ?>; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif; border:0; padding:0;" valign="top" width="50%">
			<h2>Контактные данные</h2>

			<address class="address">
				<?php echo wp_kses_post( $address ? $address : esc_html__( 'N/A', 'woocommerce' ) ); ?>
				<?php if ( $order->get_billing_phone() ) : ?>
					<br/><?php echo wc_make_phone_clickable( $order->get_billing_phone() ); ?>
				<?php endif; ?>
				<?php if ( $order->get_billing_email() ) : ?>
					<br/><?php echo esc_html( $order->get_billing_email() ); ?>
				<?php endif; ?>
				<?php 
					echo "<p><strong>" . esc_html__( 'Комментарий к заказу:', 'woocommerce' ) . "</strong> " . wp_kses_post( $order->get_customer_note() ) . "</p>";
					echo "<p><strong>" . esc_html__( 'Количество приборов:', 'woocommerce' ) . "</strong> " . esc_html( $order->get_meta('utensils_quantity') ) . "</p>";
					echo "<p><strong>" . esc_html__( 'Стоимость доставки:', 'woocommerce' ) . "</strong> " . wc_price( $order->get_shipping_total() ) . "</p>";
					echo "<p><strong>" . esc_html__( 'Сумма:', 'woocommerce' ) . "</strong> " . wc_price( $order->get_total() ) . "</p>";
				?>
			</address>
			<style>tfoot tr:last-child {
    display: none;
}</style>
		</td>
	</tr>
</table>
