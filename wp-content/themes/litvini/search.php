<?php
/**
 * Шаблон поиска (search.php)
 * @package WordPress
 * @subpackage your-clean-template-3
 */
get_header(); ?>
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

<div class="page_tittle">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1><?php printf('Поиск товаров: %s', get_search_query()); ?></h1>
            </div>
        </div>
    </div>
</div>

<div class="container page_customs">
	<div class="row">
        <div class="col-lg-3">
            <div class="sidebar_sticky">
                <div class="sidebar_nav">
                    <ul class="nav_page">
                        <li><a href="/catalog/varene/">Варенье</a></li>
                        <li><a href="/catalog/myod/">Мёд</a></li>
                        <li><a href="/catalog/poleznye-travy/">Полезные травы</a></li>
                        <li><a href="/catalog/chaj/">Чай</a></li>
                        <li><a href="/catalog/griby-sushyonye/">Грибы сушёные</a></li>
                    </ul>
                    <button class="btn_question"><span></span> Задать вопрос</button>
                </div>
               <div class="product_day">
                    <?php 
                        $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 1,
                        'post_status' => 'publish',
                        'orderby' => 'date',
                        'order' => 'DESC'
                        );
                        $style_sol = new WP_Query($args);
                                while ( $style_sol->have_posts() ) : $style_sol->the_post();
                                    get_template_part('loop-product');
                                endwhile;
                        wp_reset_postdata();
                    ?>
                </div>
            </div>
        </div>
		<div class="col-lg-9">
            <div class="sigle_lpost search_single">
                <div class="row">
                	<div class="col-lg-12">
                        <div class="catalog_nav">
                            <form role="search" method="get" class="search_form_catalog search-form form-inline" action="<?php echo home_url( '/' ); ?>">
                                <input type="search" id="search-field" placeholder="Поиск товара по названию" value="<?php echo get_search_query() ?>" name="s">
                                <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
                            </form>
                        </div>
                	</div>
                	<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                		<?php get_template_part('loop-product-search'); ?>
                	<?php endwhile;
                	else: echo '<div class="col-lg-12"><p>Товаров по вашему запросу не найдено.</p></div>'; endif; ?>
                	<div class="col-lg-12">
                		<?php pagination(); ?>
                	</div>
                </div>
                
            </div>
		</div>
	</div>
</div>

<?php get_footer(); ?>