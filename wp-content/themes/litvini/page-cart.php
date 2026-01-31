<?php
/**
 * Корзина
 * @package WordPress
 * @subpackage your-clean-template-3
 * Template Name: Корзина
 */
get_header();?>


<div class="page_tittle">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <a href="<?php echo get_site_url(); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="16" viewBox="0 0 19 16" fill="none">
                    <path d="M2 8.02393H17" stroke="#1D1D1D" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M8.05005 14.049L2 8.02499L8.05005 2" stroke="#1D1D1D" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <h1><?php the_title(); ?></h1>
            </div>
        </div>
    </div>
</div>

<div class="inner_breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumbs" typeof="BreadcrumbList" vocab="http://schema.org/">
                     <?php if(function_exists('bcn_display')) {bcn_display();}?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page_cart">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page_cart_wrapper_height">
                    <div class="page_cart_wrapper">
                        <?php if(is_order_received_page()) { ?>
                            <div class="page_checkout_thanks">
                                <h3>Ваш заказ принят!</h3>
                                <h4>Подтверждение отправлено на вашу почту!</h4>
                                <p>Мы уже обрабатываем заказ и начинаем готовить.</p>
                            </div>
                        <?php } elseif (isset($_GET['key']) && strpos($_GET['key'], 'wc_order') !== false){ ?>
                            <div class="page_checkout_thanks">
                                <h3>Оплата</h3>
                                <h4>Нажмите кнопку ниже, чтобы оплатить заказ.</h4>
                                <?php the_field('page_cart_checkout'); ?>
                                <p>Предупредите нас, если ваши планы поменяются.</p>
                            </div>
                        <?php } else{ ?>
                            <div class="page_cart_content">
                                <h3 class="title">Ваш заказ</h3>
                                <?php the_field('page_cart'); ?>
                            </div>
                            <div class="page_checkout_content">
                                <?php the_field('page_cart_checkout'); ?>
                            </div>
                        <?php } ?>

                        
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>