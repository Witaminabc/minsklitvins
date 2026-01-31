<?php
/**
 * Шаблон шапки (header.php)
 * @package WordPress
 * @subpackage your-clean-template-3
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width">
	<link rel="icon" href="" type="image/x-icon" data="" />
	<meta property="og:locale" content="ru_RU"/>
	<meta property="og:type" content="article"/>
	<meta property="og:title" content=""/>
	<meta property="og:description" content=""/>
	<meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/img/logo.jpg"/>
	<meta property="og:url" content="<?php echo get_site_url(); ?>"/>
	<meta property="og:site_name" content=""/>


	<!--[if lt IE 9]>
	<script src="//html5shiv.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->
<?php wp_head(); ?>
</head>
<body <?php if ( !is_front_page() && !is_home() ) { ?> class="body_inner" <?php } ?>>

<header <?php if ( !is_front_page() && !is_home() ) { ?>class="header_inner" <?php } ?>>
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<a href="<?php echo get_site_url(); ?>" class="h_logo">
					<img src="<?php the_field('h_white_logo', 'option'); ?>" class="no_lazy" alt="">
					<img src="<?php the_field('h_black_logo', 'option'); ?>" class="no_lazy" alt="">
				</a>
				<div class="h_menu">
					<?php $args = array( 
						'theme_location' => 'top',
						'container'=> false,
						'menu_id' => 'h_menu',
						'items_wrap' => '<ul id="%1$s">%3$s</ul>'
						);
						wp_nav_menu($args);
					?>
				</div>
				<div class="h_nav">
					<div class="h_nav_call">
						<button type="button" class="nav_call_btn">
							<span>Позвонить нам</span>
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
								<path d="M7.41 8.58008L12 13.1701L16.59 8.58008L18 10.0001L12 16.0001L6 10.0001L7.41 8.58008Z" fill="black"/>
							</svg>
						</button>
						<div class="nav_call_content">
							<?php if( have_rows('hr_callme', 'option') ): ?>
							    <?php while( have_rows('hr_callme', 'option') ): the_row(); 
							        $department = get_sub_field('hr_callme_depart');
							        $phone = get_sub_field('hr_callme_phone');
							    ?>
							    <p>
							        <span><?php echo $department; ?></span>
							        <a href="tel:<?php echo $phone; ?>"><?php echo $phone; ?></a>
							    </p>
							    <?php endwhile; ?>
							<?php endif; ?>

						</div>
					</div>

					<div class="h_cart_content">
						<div class="h_cart">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
								<path d="M19 5.99951H17C17 3.19951 14.8 0.999512 12 0.999512C9.2 0.999512 7 3.19951 7 5.99951H5C3.9 5.99951 3 6.89951 3 7.99951V19.9995C3 21.0995 3.9 21.9995 5 21.9995H19C20.1 21.9995 21 21.0995 21 19.9995V7.99951C21 6.89951 20.1 5.99951 19 5.99951ZM12 2.99951C13.7 2.99951 15 4.29951 15 5.99951H9C9 4.29951 10.3 2.99951 12 2.99951ZM19 19.9995H5V7.99951H19V19.9995ZM12 11.9995C10.3 11.9995 9 10.6995 9 8.99951H7C7 11.7995 9.2 13.9995 12 13.9995C14.8 13.9995 17 11.7995 17 8.99951H15C15 10.6995 13.7 11.9995 12 11.9995Z" fill="white"/>
							</svg>
							<?php if (WC()->cart->get_cart_contents_count() > 0) : ?>
							    <span class="number_products"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
							<?php endif; ?>
						</div>

						<div class="mini_cart" id="mini_carts">
							<h3 class="mini_cart_tittle">Ваш заказ</h3>
							<?php
							// Mini-cart content
							if ( ! defined( 'ABSPATH' ) ) {
							    exit; // Exit if accessed directly
							}

							?>

							<div class="widget_shopping_cart_content">
							    <?php woocommerce_mini_cart(); ?>
							</div>
						</div>
					</div>
					<button type="button" class="btn_mobile_menu open_menu">
						<span class="icon">
							<span></span>
							<span></span>
							<span></span>
						</span>
					</button>
				</div>
			</div>
		</div>
	</div>
</header>

<div class="menu_mobile">
	<button type="button" class="btn_close_menu open_menu">
		<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
		<path d="M14 1.41L12.59 0L7 5.59L1.41 0L0 1.41L5.59 7L0 12.59L1.41 14L7 8.41L12.59 14L14 12.59L8.41 7L14 1.41Z" fill="#DDAE51"/>
		</svg>
	</button>
	<div class="h_menu">
		<?php $args = array( 
			'theme_location' => 'top',
			'container'=> false,
			'menu_id' => 'h_menu',
			'items_wrap' => '<ul id="%1$s">%3$s</ul>'
			);
			wp_nav_menu($args);
		?>
	</div>
</div>
