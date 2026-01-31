<?php
/**
 * Admin new order email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/admin-new-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woo.com/document/template-structure/
 * @package WooCommerce\Templates\Emails\HTML
 * @version 3.7.0
 */

defined( 'ABSPATH' ) || exit;

/*
 * @hooked WC_Emails::email_header() Output the email header
 */
do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<?php /* translators: %s: Customer billing full name */ ?>
<p><?php printf( esc_html__( 'You’ve received the following order from %s:', 'woocommerce' ), $order->get_formatted_billing_full_name() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
<?php
// Output shipping method
$shipping_method = $order->get_shipping_method();
echo "<p class='br-remove'><strong>" . esc_html__( 'Тип доставки:', 'woocommerce' ) . "</strong> " . $shipping_method . "</p>";
// Output payment method
$payment_method = $order->get_payment_method_title();
echo "<p class='br-remove'><strong>" . esc_html__( 'Способ оплаты:', 'woocommerce' ) . "</strong> " . $payment_method . "</p>";
/*
 * @hooked WC_Emails::order_meta() Shows order meta data.
 */
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );

/*
 * @hooked WC_Emails::customer_details() Shows customer details
 * @hooked WC_Emails::email_address() Shows email address
 */
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

/**
 * Show user-defined additional content - this is set in each email's settings.
 */
if ( $additional_content ) {
    echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}


// Output order items in your custom format
echo "<p><strong>" . esc_html__( 'Заказ:', 'woocommerce' ) . "</strong></p>";
foreach ( $order->get_items() as $item_id => $item ) {
    $product = $item->get_product();
    $quantity = $item->get_quantity();
    echo "<p>" . esc_html( $product->get_name() ) . " ({$quantity}) - " . wc_price( $product->get_price() ) . "</p>";
}

// Output order total and other details if needed
echo "<p><strong>" . esc_html__( 'Комментарий к заказу:', 'woocommerce' ) . "</strong> " . wp_kses_post( $order->get_customer_note() ) . "</p>";
echo "<p><strong>" . esc_html__( 'Количество приборов:', 'woocommerce' ) . "</strong> " . esc_html( $order->get_meta('utensils_quantity') ) . "</p>";
echo "<p><strong>" . esc_html__( 'Стоимость доставки:', 'woocommerce' ) . "</strong> " . wc_price( $order->get_shipping_total() ) . "</p>";
echo "<p><strong>" . esc_html__( 'Сумма:', 'woocommerce' ) . "</strong> " . wc_price( $order->get_total() ) . "</p>";

/*
 * @hooked WC_Emails::email_footer() Output the email footer
 */
do_action( 'woocommerce_email_footer', $email ); ?> 
<style>.br-remove br{
	display: none; }
img{
	display: none!important;}</style>
<?php
