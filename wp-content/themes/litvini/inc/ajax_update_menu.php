<?php

// $menu_cat = get_term_by('slug', 'menu', 'product_cat');
// $menu_cat_id = $menu_cat ? $menu_cat->term_id : 0;
// $menu_cat_slug = $menu_cat ? $menu_cat->slug : 'menu';

// Получаю $product_categories из аякс обработчика filter_products_handler в function.php
if ( isset( $args['product_categories'] ) ) {
	$product_categories = $args['product_categories'];
} else {
	// Задаем значение по умолчанию, если $args['product_categories'] не существует
	$product_categories = array();
}

?>

<!-- <?php if ($menu_cat_id): ?>
	<li>
		<button type="button" class="btn_filter_cats active" data-slug="<?php echo esc_attr($menu_cat_slug); ?>" data-id="<?php echo esc_attr($menu_cat_id); ?>">
			<span class="icon"><?php the_field('icon_menu_svg', 'product_cat_' . $menu_cat_id); ?></span>
			<span class="name">Все</span>
		</button>
	</li>
<?php endif; ?> -->


<?php

$default_cat_slug = get_default_category_menu_slug();

foreach ($product_categories as $category):

	$cats_name = $category->slug;
	if ($cats_name == 'menu') {
		continue;
	}

	$active = '';

	if ($default_cat_slug == $category->slug) {
		$active = ' active';
		$cat_name = $category->name;
		// $cat_name = 'Все';
	} else {
		$cat_name = $category->name;
	}
?>

	<li>
		<button type="button" class="btn_filter_cats<?php echo $active; ?>" data-slug="<?php echo $category->slug; ?>" data-id="<?php echo $category->term_id; ?>">
			<span class="icon"><?php the_field('icon_menu_svg', 'product_cat_' . $category->term_id); ?></span>
			<span class="name"><?php echo $cat_name; ?></span>
		</button>
	</li>
<?php endforeach; ?>
