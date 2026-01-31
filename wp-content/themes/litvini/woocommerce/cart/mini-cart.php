<?php
/**
 * Mini-cart
 *
 * Contains the markup for the mini-cart, used by the cart widget.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/mini-cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.9.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' ); ?>

<?php if ( ! WC()->cart->is_empty() ) : ?>

	<ul class="woocommerce-mini-cart cart_list product_list_widget <?php echo esc_attr( $args['list_class'] ); ?>">
		<?php
		do_action( 'woocommerce_before_mini_cart_contents' );

		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

			if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				/**
				 * This filter is documented in woocommerce/templates/cart/cart.php.
				 *
				 * @since 2.1.0
				 */
				$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
				$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
				$product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
				$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
				?>
				<li class="woocommerce-mini-cart-item <?php echo esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key ) ); ?>">
					<?php
					echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						'woocommerce_cart_item_remove_link',
						sprintf(
							'<a href="%s" class="remove remove_from_cart_button" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M4.99984 15.8333C4.99984 16.2754 5.17543 16.6993 5.48799 17.0118C5.80055 17.3244 6.22448 17.5 6.6665 17.5H13.3332C13.7752 17.5 14.1991 17.3244 14.5117 17.0118C14.8242 16.6993 14.9998 16.2754 14.9998 15.8333V5.83333H4.99984V15.8333ZM6.6665 7.5H13.3332V15.8333H6.6665V7.5ZM12.9165 3.33333L12.0832 2.5H7.9165L7.08317 3.33333H4.1665V5H15.8332V3.33333H12.9165Z" fill="#E15113"/></a>',
							esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
							/* translators: %s is the product name */
							esc_attr( sprintf( __( 'Remove %s from cart', 'woocommerce' ), wp_strip_all_tags( $product_name ) ) ),
							esc_attr( $product_id ),
							esc_attr( $cart_item_key ),
							esc_attr( $_product->get_sku() )
						),
						$cart_item_key
					);
					?>
					<?php if ( empty( $product_permalink ) ) : ?>
						<div class="priduct_cart_wrapp">
							<div class="product_image">
								<?php echo $thumbnail; ?>
							</div>
							<div class="product_name">
								<?php echo $product_name; ?>
							</div>
						</div>
					<?php else : ?>
						<div class="priduct_cart_wrapp">
							<div class="product_image">
								<?php echo $thumbnail; ?>
							</div>
							<div class="product_name">
								<?php echo $product_name; ?>
							</div>
						</div>
						
					<?php endif; ?>
					<?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo apply_filters( 'woocommerce_widget_cart_item_quantity', '<span class="quantity">' . sprintf( '%s &times; %s', $cart_item['quantity'], $product_price ) . '</span>', $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					 <?php
					 $quantity = $cart_item['quantity'];

					 // Assuming $product_price is a string like "$15.99"
					 // Remove non-numeric characters (except decimal point)
					 $price = preg_replace('/[^0-9.]/', '', $product_price);

					 // Convert to float for accurate calculations with decimal numbers
					 $price = floatval($price);

					 // Multiply quantity and price
					 $total = $quantity * $price;

					 // Output the result
					 ?>
					 <div class="priduct_cart_bottom">
					 	<div class="quantity-buttons">
					 	    <button type="button" class="minus" data-cart_item_key="<?php echo esc_attr( $cart_item_key ); ?>">
					 	    	<svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					 	    	<path d="M6 12L18 12" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					 	    	</svg>
					 	    </button>
					 	    <span class="quantity"><?php echo esc_html( $cart_item['quantity'] ); ?></span>
					 	    <button type="button" class="plus" data-cart_item_key="<?php echo esc_attr( $cart_item_key ); ?>">
					 	    	<svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					 	    	<path d="M6 12H18M12 6V18" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					 	    	</svg>
					 	    </button>
					 	</div>
					 	<div class="priduct_cart_total">
					 		<p>
					 			<?php 
					 			    // Проверяем, есть ли акционная цена
					 			    $sale_price = $_product->get_sale_price();
					 			    $regular_price = $_product->get_regular_price();

					 			    // Показываем обычную цену, если акционная цена установлена и отличается от обычной
					 			    if (!empty($sale_price) && $sale_price !== $regular_price) {
					 			        echo '<i>' . wc_price($regular_price) . '</i>';
					 			    }
					 			?>
					 			<?php echo $total; ?> BYN
					 		</p>
					 		<?php
					 		   // Получаем объект продукта из элемента корзины
					 		   $_product = $cart_item['data'];

					 		   // Убедитесь, что объект продукта существует
					 		   if ( $_product && $_product->exists() ) {
					 		       // Получаем идентификатор продукта
					 		       $product_id = $_product->get_id();

					 		       // Используем ACF функцию get_field для получения веса продукта
					 		       $product_weight = get_field('product_weight_no_formating', $product_id);

					 		       // Проверяем, установлено ли поле веса продукта и выводим его
					 		       if( $product_weight ){
					 		           echo '<span>(' . $product_weight . ' г)</span>';
					 		       }
					 		   }
					 		   ?>

					 	</div>
					 </div>
					 
					 
					
				</li>
				<?php
			}
		}

		do_action( 'woocommerce_mini_cart_contents' );
		?>
	</ul>

	<p class="woocommerce-mini-cart__total total">
		<?php
		/**
		 * Hook: woocommerce_widget_shopping_cart_total.
		 *
		 * @hooked woocommerce_widget_shopping_cart_subtotal - 10
		 */
		do_action( 'woocommerce_widget_shopping_cart_total' );
		?>
	</p>

	<?php
	if ( ! WC()->cart->is_empty() ) {
	    echo '<p class="summ_total mini-cart-total">' . __('Сумма заказа', 'woocommerce') . ': ' . WC()->cart->get_cart_total() . '</p>';
	}
	?>

	<?php 
	if ( ! WC()->cart->is_empty() ) {
	    echo '<p class="summ_payment mini-cart-subtotal">' . __('К оплате', 'woocommerce') . ' ' . WC()->cart->get_cart_subtotal() . '</p>';
	}
	 ?>

	<?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>

	<a href="/checkout/" class="next_checkout">Оформить заказ</a>
	<!-- <p class="woocommerce-mini-cart__buttons buttons"><?php do_action( 'woocommerce_widget_shopping_cart_buttons' ); ?></p> -->

	<?php do_action( 'woocommerce_widget_shopping_cart_after_buttons' ); ?>

<?php else : ?>

	<p class="woocommerce-mini-cart__empty-message"><?php esc_html_e( 'No products in the cart.', 'woocommerce' ); ?></p>

<?php endif; ?>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>
