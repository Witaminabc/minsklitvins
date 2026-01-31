<?php
/**
 * Шаблон рубрики (category.php)
 * @package WordPress
 * @subpackage your-clean-template-3
 */
get_header(); ?> 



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
				<h1><?php single_cat_title(); ?></h1>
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

<div class="page_article">
	<div class="container">
		<?php global $wp_query; ?>
		<div class="row posts-container">
			<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
				<?php get_template_part('loop'); ?>
			<?php endwhile;
			else: echo '<div class="col-lg-12"><p class="not_found">Нет записей.</p></div>'; endif; ?>
		</div>
		<div class="row">
			<?php if ($wp_query->max_num_pages > 1) : ?>
			    <button id="load-more-button" data-maxpage="<?php echo $wp_query->max_num_pages; ?>">
			        Показать еще
			    </button>
			<?php endif; ?>
		</div>
	</div>
</div>

<?php get_footer(); ?>