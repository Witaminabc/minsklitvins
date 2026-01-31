<?php
/**
 * Функции шаблона (function.php)
 * @package WordPress
 * @subpackage your-clean-template-3
 */

add_theme_support('title-tag');

add_theme_support('post-thumbnails');
set_post_thumbnail_size(250, 150);
add_image_size('big-thumb', 400, 400, true);


add_action('wp_footer', 'add_scripts');
if (!function_exists('add_scripts')) {
	function add_scripts() {
			if(is_admin()) return false;
			wp_enqueue_script("jquery");
			wp_enqueue_script('cookie', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.js','','',true);
			wp_enqueue_script('bootstrap', get_template_directory_uri().'/js/bootstrap.min.js','','',true);
			wp_enqueue_script('jquery.fancybox.min', get_template_directory_uri().'/js/jquery.fancybox.min.js','','',true);
			wp_enqueue_script('owl.carousel', get_template_directory_uri().'/js/owl.carousel.min.js','','',true);
			wp_enqueue_script('jquery-ui', get_template_directory_uri().'/js/jquery-ui.min.js?v=1','','',true);
			wp_enqueue_script('datepicker-ru.js', get_template_directory_uri().'/js/datepicker-ru.js','','',true);
			wp_enqueue_script('jquery.maskedinput.min', '//cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js','','',true);
			wp_enqueue_script('main', get_template_directory_uri().'/js/main.js?v=34','','',true);

			// Проверяем, находимся ли мы на странице оформления заказа
			if ( is_checkout() ) {
				wp_enqueue_script('checkout-script', get_template_directory_uri() . '/js/checkout.js?v=33', array('jquery'), '', true);
			}


			// Локализуем скрипт для передачи данных из PHP в JavaScript
			wp_localize_script('main', 'ajax_object', array(
					'ajax_url' => admin_url('admin-ajax.php'),
					'ajax_nonce' => wp_create_nonce('custom_nonce'), // Создание nonce
			));

			// Дополнительная локализация для передачи категории
			// Отправляю название категории и слаг по умолчанию в main.js для обновления заголовка меню и информера, после смены селекта
			// и клике по категории меню
			wp_localize_script('main', 'defaultCat', array(
				'Name' => get_term_by('slug', get_default_category_menu_slug(), 'product_cat')->name, // Передаю Имя по умолчанию
				'Slug' => get_term_by('slug', get_default_category_menu_slug(), 'product_cat')->slug // Передаю Слаг по умолчанию
			));
	}
}


add_action('wp_print_styles', 'add_styles');
if (!function_exists('add_styles')) {
	function add_styles() {
			if(is_admin()) return false;
			wp_enqueue_style( 'style', get_template_directory_uri().'/style.css?v=35' );
			wp_enqueue_style( 'main', get_template_directory_uri().'/main.css?v=33' );
	}
}

function isa_remove_jquery_migrate( &$scripts) {
		if(!is_admin()) {
				$scripts->remove( 'jquery');
				$scripts->add( 'jquery', false, array( 'jquery-core' ), '1.12.4' );
		}
}
add_filter( 'wp_default_scripts', 'isa_remove_jquery_migrate' );

// Вставка кода в Head и Body
function custom_code_insertion($location) {
	if ($location == 'head') {
		// Проверяем, существует ли поле ACF для кода в head
		if ($code_head = get_field('code_head', 'option')) {
			echo $code_head; // Вывод кода в head
		}
	} elseif ($location == 'body') {
		// Проверяем, существует ли поле ACF для кода в body
		if ($code_body = get_field('code_body', 'option')) {
			echo $code_body; // Вывод кода в body
		}
	}
}

add_action('wp_head', function() { custom_code_insertion('head'); }, 100);
add_action('wp_footer', function() { custom_code_insertion('body'); }, 100);


if( function_exists('acf_add_options_page') ) {
	
	acf_add_options_page(array(
		'page_title'  => 'Редактирование',
		'menu_title'  => 'Настройки темы',
		'menu_slug'   => 'theme-general-settings',
		'capability'  => 'edit_posts',
		'redirect'    => false
	));

}

register_nav_menus(array(
	'top' => 'Верхнее'
));

function true_add_post_columns($my_columns){
	 $slider = array( 'price' => 'Цена' );
	 $my_columns = array_slice( $my_columns, 0, 5, true ) + $slider + array_slice( $my_columns, 5, NULL, true );
	 return $my_columns;
 }
 function true_fill_post_columns( $column ) {
	 global $post;
	 switch ( $column ) {
		 case 'price':
		 echo '
';
		 break;
	 }
 }
 add_filter( 'manage_edit-product_columns', 'true_add_post_columns', 10, 1 ); // manage_edit-{тип поста}_columns
 add_action( 'manage_posts_custom_column', 'true_fill_post_columns', 10, 1 );
 function admin_scripts_basic() {  
	 wp_enqueue_script('jquery');
	 wp_enqueue_script('ajaxpostmeta', get_stylesheet_directory_uri() . '/ajax-post-meta.js', array('jquery'));
 }  
 add_action( 'admin_enqueue_scripts', 'admin_scripts_basic' );
 function updatePrice_callback(){ 
	 update_post_meta($_POST['product_id'], '_price', esc_attr($_POST['price_val']));
	 die();
 }
 if( is_admin() ) {
	 add_action('wp_ajax_updatePrice', 'updatePrice_callback');
	 // wp_ajax_nopriv_ не нужен, так как мы работаем в админке (а в админку не попадают незареганные пользователи)
}

add_filter( 'woocommerce_format_weight', 'custom_format_weight', 10, 2 );
function custom_format_weight( $weight, $args ) {
	return $weight; // Возвращает вес без единиц измерения и форматирования
}

if (!class_exists('bootstrap_menu')) {
	class bootstrap_menu extends Walker_Nav_Menu {
		private $open_submenu_on_hover;

		function __construct($open_submenu_on_hover = true) {
					$this->open_submenu_on_hover = $open_submenu_on_hover;
			}

		function start_lvl(&$output, $depth = 0, $args = array()) {
			$output .= "\n<ul class=\"dropdown-menu\">\n";
		}
		function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
			$item_html = '';
			parent::start_el($item_html, $item, $depth, $args);
			if ( $item->is_dropdown && $depth === 0 ) {
				 if (!$this->open_submenu_on_hover) $item_html = str_replace('<a', '<a class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"', $item_html);
				 $item_html = str_replace('</a>', ' <b class="caret"></b></a>', $item_html);
			}
			$output .= $item_html;
		}
		function display_element($element, &$children_elements, $max_depth, $depth = 0, $args, &$output) {
			if ( $element->current ) $element->classes[] = 'active';
			$element->is_dropdown = !empty( $children_elements[$element->ID] );
			if ( $element->is_dropdown ) {
					if ( $depth === 0 ) {
							$element->classes[] = 'dropdown';
							if ($this->open_submenu_on_hover) $element->classes[] = 'show-on-hover';
					} elseif ( $depth === 1 ) {
							$element->classes[] = 'dropdown-submenu';
					}
			}
			parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
		}
	}
}


if (!function_exists('pagination')) {
	function pagination() {
		global $wp_query;
		$big = 999999999;
		$links = paginate_links(array(
			'base' => str_replace($big,'%#%',esc_url(get_pagenum_link($big))),
			'format' => '?paged=%#%',
			'current' => max(1, get_query_var('paged')),
			'type' => 'array',
			'prev_text'    => '',
			'next_text'    => '',
			'total' => $wp_query->max_num_pages,
			'show_all'     => false,
			'end_size'     => 15,
			'mid_size'     => 15,
			'add_args'     => false,
			'add_fragment' => '',
			'before_page_number' => '',
			'after_page_number' => ''
		));
		if( is_array( $links ) ) {
				echo '<ul class="pagination">';
				foreach ( $links as $link ) {
					if ( strpos( $link, 'current' ) !== false ) echo "<li class='active'>$link</li>";
						else echo "<li>$link</li>"; 
				}
				echo '</ul>';
		 }
	}
}

remove_action('wp_head','start_post_rel_link',10,0);
remove_action('wp_head','index_rel_link');
remove_action('wp_head','adjacent_posts_rel_link_wp_head', 10, 0 );
remove_action('wp_head','wp_shortlink_wp_head', 10, 0 );
remove_action('wp_head', 'rest_output_link_wp_head');
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('template_redirect', 'rest_output_link_header', 11, 0 );
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action( 'wp_head', 'wlwmanifest' );
remove_action('wp_head','rel_canonical');
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

add_filter( 'emoji_svg_url', '__return_false' ); 
add_filter('show_admin_bar', '__return_false'); // отключить
add_filter('the_generator', '__return_empty_string');


add_filter( 'woocommerce_currencies', 'add_my_currency' );

function add_my_currency( $currencies ) {
	 $currencies['BYN'] = __( 'BYN', 'woocommerce' );
	 return $currencies;
}

add_filter('woocommerce_currency_symbol', 'add_my_currency_symbol', 10, 2);

function add_my_currency_symbol( $currency_symbol, $currency ) {
	 switch( $currency ) {
		  case 'BYN': $currency_symbol = 'BYN'; break;
	 }
	 return $currency_symbol;
}

add_filter( 'woocommerce_add_to_cart_fragments', 'iconic_cart_count_fragments', 10, 1 );

function iconic_cart_count_fragments( $fragments ) {
	$count = WC()->cart->get_cart_contents_count();
	if ($count > 0) {
		$fragments['span.number_products'] = '<span class="number_products active">' . $count . '</span>';
	} else {
		// Когда товаров нет, убедитесь, что элемент не будет добавлен
		$fragments['span.number_products'] = '';
	}
	return $fragments;
}

add_action( 'wp_ajax_get_cart_count', 'get_cart_count' );
add_action( 'wp_ajax_nopriv_get_cart_count', 'get_cart_count' );

function get_cart_count() {
	echo WC()->cart->get_cart_contents_count();
	wp_die(); // Это необходимо, чтобы корректно завершить выполнение AJAX запроса в WordPress
}



// Разрешить загрузку SVG
function allow_svg_upload($mimes) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter('upload_mimes', 'allow_svg_upload');


// Инициализация глобальных переменных с куками или с значениями по умолчанию
function initialize_cafe_variables() {
	// Получение категорий
	// $second_categories = get_all_second_level_categories();
	$second_categories = get_top_level_categories();

	// Инициализация переменных
	$CafeAddress = '';
	$CafeSlug = '';

	// Установка значений из cookies или значения по умолчанию
	get_cookies_or_default($CafeAddress, $CafeSlug, $second_categories);

	// Установка глобальных переменных
	global $globalCafeAddress, $globalCafeSlug;
	$globalCafeAddress = $CafeAddress;
	$globalCafeSlug = $CafeSlug;
}

add_action('init', 'initialize_cafe_variables');



// Запоминание селекта адреса и устанавливаем куки
function save_cafe_address() {
	// Проверка nonce
	check_ajax_referer('custom_nonce', 'security');

	$cookie_time = time() + 3600; // 3600 секунд равняется 1 часу

	// Если чекбокс установлен, куки будут храниться 7 дней
	if (isset($_POST['checkbox_state']) && $_POST['checkbox_state'] === 'true') {
		$cookie_time = time() + (7 * 24 * 60 * 60);
	}

	if (isset($_POST['cafe_address']) && isset($_POST['cafe_slug'])) {
		setcookie('CafeAddress', $_POST['cafe_address'], $cookie_time, '/');
		setcookie('CafeSlug', $_POST['cafe_slug'], $cookie_time, '/');
		wp_send_json_success("Выбор сохранен");
	} else {
		wp_send_json_error("Ошибка при сохранении выбора");
	}
}
add_action('wp_ajax_save_cafe_address', 'save_cafe_address');
add_action('wp_ajax_nopriv_save_cafe_address', 'save_cafe_address');




// Получение значений кук или значения по умолчанию
function get_cookies_or_default(&$CafeAddress, &$CafeSlug, $second_categories) {

	if (!headers_sent() && isset($_COOKIE['CafeAddress']) && isset($_COOKIE['CafeSlug'])) {
		$CafeAddress = $_COOKIE['CafeAddress'];
		$CafeSlug = $_COOKIE['CafeSlug'];
	} else {
		$CafeAddress = $second_categories[0]->name;
		$CafeSlug = $second_categories[0]->slug;
	}	
}

// Проверка на установленные куки
function CheckCookiesSet() {
	
	return isset($_COOKIE['CafeAddress']) && isset($_COOKIE['CafeSlug']);
}



// Функции для работы с категориями
//__________________________________________________________________________

// Получение категорий верхнего уровня
function get_top_level_categories() {

		return get_terms(array(
				'taxonomy' => 'product_cat',
				'hide_empty' => true,
				'exclude' => array(43, 50),
				'parent' => 0
		));
}

// Получение дочерних категорий для верхних категорий
function get_all_second_level_categories() {

		$second_categories = array();
		// Получаем категории верхнего уровня с помощью функции get_top_level_categories
		$top_level_cats = get_top_level_categories();

		// Проходим по каждой категории верхнего уровня
		foreach ($top_level_cats as $parent_cat) {
				// Получаем дочерние категории для каждой категории верхнего уровня
				$child_categories = get_terms(array(
						'taxonomy' => 'product_cat',
						'hide_empty' => true,
						'parent' => $parent_cat->term_id
				));

				// Если есть дочерние категории, добавляем их в массив
				if (!empty($child_categories)) {
						$second_categories = array_merge($second_categories, $child_categories);
				}
		}
		return $second_categories;
}


// // Функция вывода категорий для кнопок в фильтре
// function get_menu_product_categories($menu_slug = 'menu') {
//     // Получаем категорию по слагу
//     $menu_cat = get_term_by('slug', $menu_slug, 'product_cat');
//     $menu_cat_id = $menu_cat ? $menu_cat->term_id : 0;

//     // Устанавливаем аргументы для получения терминов
//     $args = array(
//         'taxonomy'     => 'product_cat',
//         'child_of'     => $menu_cat_id, 
//         'hide_empty'   => true
//     );

//     // Получаем категории продуктов
//     return get_terms($args);
// }

// Обновленная функция получения НЕ ПУСТЫХ категорий с учетом ДВУХ категорий
function get_menu_product_categories($menu_slug = 'menu', $address_slug = '') {
	// Получаем родительскую категорию меню
	$menu_parent_category = get_term_by('slug', $menu_slug, 'product_cat');
	if (!$menu_parent_category) {
		return [];
	}

	// Получаем подкатегории меню
	$menu_subcategories = get_terms(array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false, // Сначала получаем все, даже пустые
		'parent'     => $menu_parent_category->term_id,
	));

	$non_empty_categories = [];
	foreach ($menu_subcategories as $subcategory) {
		// Проверяем, есть ли продукты в этой категории, которые также относятся к выбранному адресу
		$args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'tax_query'      => array(
				'relation' => 'AND',
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => $subcategory->slug,
				)
			)
		);

		if (!empty($address_slug)) {
			$args['tax_query'][] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => $address_slug,
			);
		}

		$query = new WP_Query($args);
		if ($query->have_posts()) {
			$non_empty_categories[] = $subcategory;
		}
	}

	// Добавляем родительскую категорию в результат, если есть подкатегории
	array_unshift($non_empty_categories, $menu_parent_category);

	return $non_empty_categories;
}

// Тоже самое только без возврата родительской категории
// function get_menu_product_categories($menu_slug = 'menu', $address_slug = '') {

// 	// Получаем подкатегории меню
// 		$menu_subcategories = get_terms(array(
// 			'taxonomy'   => 'product_cat',
// 			'hide_empty' => false, // Сначала получаем все, даже пустые
// 			'parent'     => get_term_by('slug', $menu_slug, 'product_cat')->term_id,
// 		));

// 		$non_empty_categories = [];
// 		foreach ($menu_subcategories as $subcategory) {
// 			// Проверяем, есть ли продукты в этой категории, которые также относятся к выбранному адресу
// 			$args = array(
// 				'post_type'      => 'product',
// 				'post_status' => 'publish',
// 				'posts_per_page' => -1,
// 				'tax_query'      => array(
// 					'relation' => 'AND',
// 					array(
// 						'taxonomy' => 'product_cat',
// 						'field'    => 'slug',
// 						'terms'    => $subcategory->slug,
// 					)
// 				)
// 			);

// 			if (!empty($address_slug)) {
// 				$args['tax_query'][] = array(
// 					'taxonomy' => 'product_cat',
// 					'field'    => 'slug',
// 					'terms'    => $address_slug,
// 				);
// 			}

// 			$query = new WP_Query($args);
// 			if ($query->have_posts()) {
// 				$non_empty_categories[] = $subcategory;
// 			}
// 		}

// 		return $non_empty_categories;
// }


// Функция получения категории с полем "Категория по умолчанию"
// Дополнительная отправка в main.js в wp_footer()
function get_default_category_menu_slug() {

	// Получение родительской категории по слагу
	$parent_category = get_term_by('slug', 'menu', 'product_cat');


	// Проверка, существует ли категория
	if ($parent_category) {
		// Получение ID родительской категории
		$parent_category_id = $parent_category->term_id;

		// Получение подкатегорий
		$categories = get_terms(array(
			'taxonomy' => 'product_cat',
			'hide_empty' => false,
			'child_of' => $parent_category_id
		));

		// Добавление родительской категории в начало списка
		array_unshift($categories, $parent_category);

		// Теперь $child_categories содержит и родительскую, и дочерние категории
	}

	$default_category_slug = $categories[0]->slug; // Значение по умолчанию

	foreach ($categories as $category) {
		$is_default = get_field('cat_menu_default', 'product_cat_' . $category->term_id);
		if ($is_default) {
			$default_category_slug = $category->slug;
			break;
		}
	}

	return $default_category_slug;
}


// Фильтр блюд
function filter_products_handler() {

	check_ajax_referer('custom_nonce', 'security');

	// Получение переменных из POST запроса
	$slug_address = isset($_POST['slug_address']) ? $_POST['slug_address'] : '';
	$slug_menu = isset($_POST['slug_menu']) ? $_POST['slug_menu'] : '';

	if (empty($slug_menu)) {
		$slug_menu = get_default_category_menu_slug();
	}

	$args = array(
		'post_type' => 'product',
		'post_status' => 'publish',
		'posts_per_page' => 9999,
		'tax_query' => array(
			'relation' => 'AND',
		),
	);

	// Проверка и добавление условий в tax_query
	if (!empty($slug_address)) {
		$args['tax_query'][] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $slug_address,
		);
	}

	if (!empty($slug_menu)) {
	   $args['tax_query'][] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $slug_menu,
		);
	}

	$posts_filter = new WP_Query($args);

	$productsHTML = '';
	$categoriesHTML = ''; // Здесь ваш код для генерации HTML категорий

	// Цикл для продуктов
	if ($posts_filter->have_posts()) :
		ob_start(); // Начало буферизации вывода
		while ($posts_filter->have_posts()) : $posts_filter->the_post();
			get_template_part('loop', 'product');
		endwhile;
		$productsHTML = ob_get_clean(); // Получение содержимого буфера и его очистка
	endif;


	// Генерация HTML для категорий
	ob_start(); // Начало буферизации вывода

	// Передаю в шаблон "ajax_update_menu" массив НЕ ПУСТЫХ подкатегорий меню с учетом двух категорий меню и адреса
	$args = array('product_categories' => get_menu_product_categories('menu', $slug_address));

	get_template_part('/inc/ajax_update_menu', null, $args);

	$categoriesHTML = ob_get_clean(); // Получение содержимого буфера и его очистка

	// Теперь переменная $categoriesHTML содержит HTML для списка категорий


	// Отправка JSON-ответа
	wp_send_json(array(
		'productsHTML' => $productsHTML,
		'categoriesHTML' => $categoriesHTML
	));

	wp_reset_postdata();
	wp_die();

}

add_action('wp_ajax_filter_products', 'filter_products_handler');
add_action('wp_ajax_nopriv_filter_products', 'filter_products_handler');


// This function adds the position field in the WordPress admin comment section
function add_position_field_to_comment($comment) {
	$position = get_comment_meta($comment->comment_ID, 'position', true);
	?>
	<p class="comment-form-position">
		<label for="position">Ресторан</label>
		<input type="text" name="position" value="<?php echo esc_attr($position); ?>">
	</p>
	<?php
}
add_action('add_meta_boxes_comment', 'add_position_field_to_comment');

// This function adds the telefone field in the WordPress admin comment section
function add_telefone_field_to_comment($comment) {
	$telefone = get_comment_meta($comment->comment_ID, 'telefone', true);
	?>
	<p class="comment-form-telefone">
		<label for="telefone">Телефон</label>
		<input type="text" name="telefone" value="<?php echo esc_attr($telefone); ?>">
	</p>
	<?php
}
add_action('add_meta_boxes_comment', 'add_telefone_field_to_comment');

// This function saves the position field when a comment is posted or updated
function save_comment_meta_data($comment_id) {
	if (isset($_POST['position'])) {
		update_comment_meta($comment_id, 'position', sanitize_text_field($_POST['position']));
	}

	if (isset($_POST['telefone'])) {
		update_comment_meta($comment_id, 'telefone', sanitize_text_field($_POST['telefone']));
	}
}
add_action('comment_post', 'save_comment_meta_data');   // For new comments
add_action('edit_comment', 'save_comment_meta_data');    // For edited comments


function load_more_posts_handler() {
	check_ajax_referer('custom_nonce', 'security');

	$args = json_decode(stripslashes($_POST['query']), true);

	$args['paged'] = intval($_POST['page']) + 1;
	$args['post_status'] = 'publish';

	$query = new WP_Query($args);
	if ($query->have_posts()) :
		while ($query->have_posts()) : $query->the_post();
			get_template_part('loop', get_post_format());
		endwhile;
		wp_reset_postdata();
	else :
		echo ''; // Возвращаем пустой ответ, если больше нет постов
	endif;
	
	die;
}

add_action('wp_ajax_load_more_posts', 'load_more_posts_handler');
add_action('wp_ajax_nopriv_load_more_posts', 'load_more_posts_handler');


// AJAX handler for updating the cart quantity
add_action( 'wp_ajax_update_mini_cart_quantity', 'update_mini_cart_quantity' );
add_action( 'wp_ajax_nopriv_update_mini_cart_quantity', 'update_mini_cart_quantity' );
function update_mini_cart_quantity() {
	$cart_item_key = $_POST['cart_item_key'];
	$new_quantity = $_POST['new_quantity']; // The new quantity passed from jQuery

	// Check if the cart item exists
	if( isset( WC()->cart->get_cart()[$cart_item_key] ) ) {
		WC()->cart->set_quantity( $cart_item_key, $new_quantity, true );
	}

	wc()->cart->calculate_totals(); // Recalculate cart totals after updating the quantity

	// Return the mini-cart HTML
	echo wc_get_template('woocommerce/cart/mini-cart.php');
	die();
}


// Редирект в меню, при удалении товаров из корзины
function redirect_empty_cart_to_home() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart->is_empty() || ! ( is_cart() || is_checkout() ) || is_wc_endpoint_url( 'order-received' ) ) {
		return;
	}

	$block_on = get_field('m_menu_onn', 13);
	$block_id = get_field('m_menu_id', 13);

	$redirect_url = ($block_on && $block_id) ? home_url('/#' . $block_id) : home_url();

	wp_safe_redirect($redirect_url);
	exit;
}
add_action('template_redirect', 'redirect_empty_cart_to_home');

function wpgid_get_cart_subtotal_and_discount() {

	global $woocommerce;

	$discount_total = 0;
		// Перебираем товары по акции и суммируем скидку
		foreach ( $woocommerce->cart->get_cart() as $cart_item_key => $values) {
			$_product = $values['data'];
			if ( $_product->is_on_sale() && !empty($_product->get_sale_price()) && is_numeric($_product->get_sale_price() ) ) {
				$regular_price = $_product->get_regular_price();
				$sale_price = $_product->get_sale_price();
				$discount = ($regular_price - $sale_price) * $values['quantity'];
				$discount_total += $discount;
			}
		}
		// Записываем значения в переменные в зависимости от того есть скидки или их нету
		if ( $discount_total > 0 || $woocommerce->cart->discount_cart > 0 ) {
			$discount = $discount_total + $woocommerce->cart->discount_cart;
			$discount_sale = $discount_total;
			$subtotal = $discount_total + $woocommerce->cart->get_subtotal();
		} else {
			$discount = '';
			$discount_sale = '';
			$subtotal =  $woocommerce->cart->get_subtotal();
		}

		// Собираем значения в массив
		$array = [
			'subtotal'      => $subtotal,
			'discount_all'  => $discount,
			'discount_sale' => $discount_sale,
			
		];

	return $array;

}

add_action('woocommerce_cart_calculate_fees', 'discount_for_local_pickup', 20, 1);
function discount_for_local_pickup($cart) {
	if (is_admin() && !defined('DOING_AJAX')) {
		return;
	}

	$chosen_methods = WC()->session->get('chosen_shipping_methods');
	$chosen_shipping = $chosen_methods[0];

	// Проверяем, выбран ли способ доставки "Самовывоз"
	if (strpos($chosen_shipping, 'local_pickup') === 0) {
		$total_discount = 0;

		foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
			$product = $cart_item['data'];
			$product_id = $product->get_id();

			// Получаем цену из ACF поля или стандартную цену, если ACF поле не заполнено
			$local_pickup_price = get_field('price_local_pickup', $product_id);
			$regular_price = $product->get_regular_price();
			
			// Если цена для самовывоза установлена и меньше регулярной цены, рассчитываем скидку
			if (!empty($local_pickup_price) && $local_pickup_price < $regular_price) {
				$total_discount += ($regular_price - $local_pickup_price) * $cart_item['quantity'];
			}
		}

		if ($total_discount > 0) {
			// Применяем общую скидку на заказ
			$cart->add_fee('Скидка за самовывоз', -$total_discount);
		}
	}
}

add_filter('woocommerce_available_payment_gateways', 'disable_payment_method_for_local_pickup');

function disable_payment_method_for_local_pickup($available_gateways) {
	// Проверяем, установлены ли способы доставки
	if (WC()->session) {
		$chosen_shipping_methods = WC()->session->get('chosen_shipping_methods');
		$chosen_shipping = $chosen_shipping_methods[0];

		// Проверяем, выбран ли способ доставки "Самовывоз"
		if (strpos($chosen_shipping, 'local_pickup') === 0) {
			// Если выбран "Самовывоз", отключаем способ оплаты "Платежный чек"
			unset($available_gateways['cheque']);
		}
	}

	return $available_gateways;
}

// Стилизация страницы входа в админку
function my_custom_login_styles() {
	$logo_url = get_field('h_black_logo', 'option');
	if (!$logo_url) {
		$logo_url = home_url() . '/wp-admin/images/wordpress-logo.svg';
	}

	echo '<style type="text/css">
		body.login { background-color: rgba(221, 174, 81, 0.1); }
		.login h1 a { background-image: url(' . esc_url($logo_url) . '); background-size: contain; width: auto; }

		.login input,
		 .login input:hover,
		 .login input:hover,
		 .login input:active,{
			overflow: none;
			border: none;
		}
		
		/* Стили для иконки "глазика" */
		.wp-core-ui .button.wp-hide-pw,
		.wp-core-ui .button.wp-hide-pw:hover,
		.wp-core-ui .button.wp-hide-pw.hover,
		.wp-core-ui .button.wp-hide-pw:focus {
			color: #3c434a; /* Цвет иконки "глазика" */
		}

		/* Стили для чекбокса "Запомнить меня" */
		.login .input[type="checkbox"]:checked:before {
			color: rgb(221, 174, 81); /* Цвет иконки чекбокса */
		}

		input[type=checkbox]:focus, input[type=color]:focus, input[type=date]:focus, input[type=datetime-local]:focus, input[type=datetime]:focus, input[type=email]:focus, input[type=month]:focus, input[type=number]:focus, input[type=password]:focus, input[type=radio]:focus, input[type=search]:focus, input[type=tel]:focus, input[type=text]:focus, input[type=time]:focus, input[type=url]:focus, input[type=week]:focus, select:focus, textarea:focus {
/*            border-color: rgb(221, 174, 81);*/
			outline: none;
			
		 }

		/* Стили для кнопки "Войти" */
		.login .button-primary {
			background-color: rgb(221, 174, 81);
			border-radius: 94px;
			color: #fff; /* Белый текст на кнопке */
			border: none; /* Убрать рамки */
				transition: all 0.3s;
		}
		.login .button-primary:hover, 
		.login .button-primary:active {
			background-color: rgba(221, 174, 81, 0.1);
			color: #B78F3F; /* Текст цвета при наведении */
		}

		/* Стили для кнопки "Изменить" (Изменить язык) */
		.language-switcher .button {
			background-color: rgb(221, 174, 81);
			border-radius: 94px;
			color: #fff; /* Белый текст на кнопке */
			border: none; /* Убрать рамки */
			transition: all 0.3s;
		}
		.language-switcher .button:hover,
		.language-switcher .button:active {
			background-color: rgba(221, 174, 81, 0.1);
			color: #B78F3F; /* Текст цвета при наведении */
		}

		.login #nav,
		.login #backtoblog {
			text-align: center;
		}
		/* Стили для ссылок "Забыли пароль?" и "← Перейти к Литвины" */
		.login #nav a, .login #backtoblog a {
			color: #3c434a; /* Цвет текста ссылок rgb(221, 174, 81) */
		}
		.login #nav a:hover, .login #backtoblog a:hover {
			color: #B78F3F; /* Цвет текста ссылок при наведении */
		}

		/* Стили для выпадающего списка при наведении */
		#language-switcher-locales,
		#language-switcher-locales:hover {
			background-color: #E7EAEC; /* Цвет фона при наведении */
			color: #3c434a; /* Цвет текста при наведении */
		}


		/* Скрыть селектор языков и ссылку "Перейти к Литвины" */
		.language-switcher,
		#backtoblog {
			display: none !important;
		}



		/* Стили автозаполнения для Chrome и Safari #3c434a*/
		input:-webkit-autofill,
		input:-webkit-autofill:hover,
		input:-webkit-autofill:focus,
		input:-webkit-autofill:active {
			-webkit-box-shadow: 0 0 0 30px rgba(221, 174, 81, 0.1) inset !important;
			box-shadow: 0 0 0 30px rgba(221, 174, 81, 0.1) inset !important;
		}

		/* Стили автозаполнения для Firefox */
		input:-moz-ui-invalid {
			box-shadow: 0 0 0 30px rgb(221, 174, 81) inset !important;
		}

	</style>';
}
add_action('login_head', 'my_custom_login_styles');

function my_custom_login_url() {
	return home_url(); // URL, который будет использоваться для ссылки логотипа
}
add_filter('login_headerurl', 'my_custom_login_url');



// Функция для генерации интервалов времени
 // Установка часового пояса Москвы

// Функция для генерации интервалов времени

function generateTimeSlots() {

    $testTime = '01:01';

    date_default_timezone_set('Europe/Moscow');
    $currentTime = new DateTime();

    $currentHour = $currentTime->format('H');
    $currentMinute = $currentTime->format('i');

    // Установка начального времени
    if ($currentHour == 10 && $currentMinute < 30) {
        // Начало с 10:00, если текущее время между 10:00 и 10:29
        $startTime = new DateTime($currentTime->format('Y-m-d 10:00:00'));
    } else if ($currentHour >= 10 && $currentHour < 22) {
        // Округление до следующего 30-минутного интервала
        $roundedMinutes = ceil($currentMinute / 30) * 30;
        if ($roundedMinutes >= 60) {
            $currentTime->modify('+1 hour');
            $roundedMinutes = 0;
        }

        $currentTime->setTime($currentTime->format('H'), $roundedMinutes);
        $startTime = $currentTime;

        // Если до следующего интервала меньше 30 минут, переходим к следующему интервалу
        if ($currentMinute + 60 > $roundedMinutes) {
        	$startTime->modify('+1 hour');
            // $startTime->modify('+30 minutes');
        }
    } else {
        // Вне интервала 10:00 - 22:00, показываем полный интервал
        $startTime = new DateTime($currentTime->format('Y-m-d 10:00:00'));
    }

    // Конечное время всегда 22:00
    $endTime = new DateTime($currentTime->format('Y-m-d 21:59:00'));

    // Генерация интервалов времени
    $timeSlots = [];
    while ($startTime <= $endTime) {
        $endInterval = clone $startTime;
        $endInterval->modify('+30 minutes');

        // Форматирование интервала
        $slot = $startTime->format('H:i') . '-' . $endInterval->format('H:i');
        array_push($timeSlots, $slot);

        $startTime->modify('+30 minutes');
    }

    return $timeSlots;
}

add_filter('gettext', 'translate_text');
add_filter('ngettext', 'translate_text');
 
function translate_text($translated) {
$translated = str_ireplace('Подытог', 'Сумма', $translated);
return $translated;
}


// Зоны доставки на странице доставки
// function yandex_maps_zone_delivery() {
// 	if (is_page(184)) {
// 		wp_enqueue_script('yandex-maps-api', 'https://api-maps.yandex.ru/2.1/?lang=ru_RU&apikey=5dc61988-367c-4690-aac9-d56255324344');
// 		wp_enqueue_script('yandex-maps-init', get_template_directory_uri() . '/js/yandex-maps-init.js', array('yandex-maps-api'), null, true);

// 		$zones = array('green' => [], 'yellow' => [], 'red' => []);
// 		$map_center = [53.902292, 27.561821]; // значения по умолчанию
// 		$map_zoom = 10; // значение по умолчанию

// 		if (have_rows('pr_delivery')) {
// 			while (have_rows('pr_delivery')) {
// 				the_row();

// 				// Получаем центр карты и зум из репитера, если они есть
// 				$center_field = get_sub_field('pr_delivery_map_center');
// 				if ($center_field) {
// 					$map_center = explode(',', $center_field);
// 					$map_center = array_map('trim', $map_center);
// 					$map_center = array_map('floatval', $map_center);
// 				}
// 				$zoom_field = get_sub_field('pr_delivery_map_zoom');
// 				if ($zoom_field) {
// 					$map_zoom = intval($zoom_field);
// 				}

// 				if (have_rows('pr_delivery_type')) {
// 					while (have_rows('pr_delivery_type')) {
// 						the_row();
// 						$zone_type_field = get_sub_field('pr_delivery_type_title');
// 						$zone_type = $zone_type_field['value'];
// 						$zone_coords_text = get_sub_field('pr_delivery_type_zone');
// 						$zones[$zone_type] = array_merge($zones[$zone_type], format_coords($zone_coords_text));
// 					}
// 				}
// 			}
// 		}

// 		// Передаем данные в JavaScript
// 		wp_localize_script('yandex-maps-init', 'polygonData', array(
// 			'zones' => $zones,
// 			'center' => $map_center,
// 			'zoom' => $map_zoom
// 		));
// 	}
// }
// add_action('wp_enqueue_scripts', 'yandex_maps_zone_delivery');

// Форматирую и преобразую координаты из текстового поля в массив
// function format_coords($coords_text) {
// 	$processed_coords = [];
// 	$coords_text = strip_tags($coords_text); // Удаляем HTML-теги
// 	$lines = explode("\n", $coords_text);
// 	foreach ($lines as $line) {
// 		$coords = explode(',', trim($line));
// 		if (count($coords) == 2) {
// 			$processed_coords[] = [floatval(trim($coords[0])), floatval(trim($coords[1]))];
// 		}
// 	}
// 	return $processed_coords;
// }

// // Register new status
// function register_in_progress_order_status() {
//     register_post_status( 'wc-in-progress', array(
//         'label'                     => 'Оплачен',
//         'public'                    => true,
//         'show_in_admin_status_list' => true,
//         'show_in_admin_all_list'    => true,
//         'exclude_from_search'       => false,
//         'label_count'               => _n_noop( 'Оплачено (%s)', 'Оплачено (%s)' )
//     ) );
// }
// // Add custom status to order status list
// function add_in_progress_to_order_statuses( $order_statuses ) {
//     $new_order_statuses = array();
//     foreach ( $order_statuses as $key => $status ) {
//         $new_order_statuses[ $key ] = $status;
//         if ( 'wc-processing' === $key ) {
//             $new_order_statuses['wc-in-progress'] = 'Оплачен';
//         }
//     }
//     return $new_order_statuses;
// }
// add_action( 'init', 'register_in_progress_order_status' );
// add_filter( 'wc_order_statuses', 'add_in_progress_to_order_statuses' );


// function   tb_custom_woocommerce_change_order_status( $order_id ) {  
//                 if ( ! $order_id ) {return;}            
//                 $order = wc_get_order( $order_id );
//                 if( 'pending'== $order->get_status() ) {
//                     $order->update_status( 'wc-in-progress' );
//                 }
// }
// add_action('woocommerce_thankyou','tb_custom_woocommerce_change_order_status');
// 
// 
// add_filter('woocommerce_cart_shipping_method_full_label', 'remove_shipping_method_cost', 10, 2);


function prefix_add_discount_line( $cart ) {
    // Check if local pickup is chosen
    $chosen_shipping_methods = WC()->session->get( 'chosen_shipping_methods' );
    $chosen_shipping_method = explode( ':', $chosen_shipping_methods[0] );

    // Make sure it's local pickup
    if ( 'local_pickup' === $chosen_shipping_method[0] ) {
        // Define the discount percentage
        $discount_rate = 0.15;
        $discount_total = 0;

        // Loop through cart items
        foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
            $product_id = $cart_item['product_id'];
            $product = wc_get_product( $product_id );

            // Check if the product is not in specific categories
            $excluded_categories = array( 45, 50, 61, 57 );
            $product_categories = $product->get_category_ids();

            if ( empty( array_intersect( $product_categories, $excluded_categories ) ) ) {
                // Calculate discount for this item
                $item_subtotal = $cart_item['line_subtotal'];
                $item_discount = $item_subtotal * $discount_rate;

                // Add discount to the total
                $discount_total += $item_discount;
            }
        }

        // Add discount if total discount is greater than 0
        if ( $discount_total > 0 ) {
            // Apply discount to cart
            $cart->add_fee( __( 'Collection discount applied', 'yourtext-domain' ), -$discount_total );
        }
    }
}
add_action( 'woocommerce_cart_calculate_fees', 'prefix_add_discount_line' );


add_action( 'wp_footer', 'check_order_total_and_output_css' );
function check_order_total_and_output_css() {
    // Проверяем, что мы находимся на странице оформления заказа (чекаута) WooCommerce
    if ( is_checkout() ) {
        // Получаем общую сумму заказа
        $order_total = WC()->cart->get_total();
        // Преобразуем сумму в числовой формат
        $order_total = floatval( preg_replace( '#[^\d.]#', '', $order_total ) );
        // Проверяем, если общая сумма заказа меньше 15
        if ( $order_total < 15 ) {
            // Выводим стили в футер
            echo '<style>
			.choice_restaurant_wrapp { display: flex !important; }
			.cart_zone_dilevery { display: none !important; }
			p#billing_address_1_field { display: none !important; }
			p#billing_corpus_field { display: none !important; }
			p#billing_podezd_field { display: none !important; }
			p#billing_etaz_field { display: none !important; }
			h4#billing__adress_title_field { display: none !important; }
			h3.data_and_time_speed_title::after {
				content: "Время самовывоза";
				font-size: 24px!important;
			}
			h3.data_and_time_speed_title{
				font-size: 0px;
			}
			</style>';

        }
    }
}

// Step 2: Save the utensils quantity value in order meta data
add_action('woocommerce_checkout_create_order', 'save_utensils_quantity_to_order_meta');
function save_utensils_quantity_to_order_meta($order) {
    if (!empty($_POST['utensils_quantity'])) {
        $order->update_meta_data('utensils_quantity', sanitize_text_field($_POST['utensils_quantity']));
        $order->save();
    }
}

// Step 3: Display the utensils quantity value on the order edit page in admin
add_action('woocommerce_admin_order_data_after_billing_address', 'display_utensils_quantity_on_order_edit_page');
function display_utensils_quantity_on_order_edit_page($order) {
    $utensils_quantity = $order->get_meta('utensils_quantity');
    if (!empty($utensils_quantity)) {
        echo '<p><strong>' . esc_html__('Количество приборов:', 'woocommerce') . '</strong> ' . esc_html($utensils_quantity) . '</p>';
    }
}
