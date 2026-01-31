<?php
/**
 * Шаблон подвала (footer.php)
 * @package WordPress
 * @subpackage your-clean-template-3
 */
?>

<footer>
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="f_info">
					<div class="f_logo">
						<img src="<?php the_field('f_logo', 'option')?>" alt="">
					</div>
					<?php if( have_rows('fr_callme', 'option') ): ?>
					    <?php 
					    // Перемещаемся к первой строке повторителя
					    if( the_row() ): 
					        $department = get_sub_field('fr_callme_depart');
					        $phone = get_sub_field('fr_callme_phone');
					    ?>
					    <div class="f_phone">
					        <a href="tel:<?php echo $phone; ?>"><?php echo $phone; ?></a>
					        <p><?php echo $department; ?></p>
					    </div>
					    <?php endif; ?>
					<?php endif; ?>
				</div>
				<div class="f_contacts">
					<?php if( have_rows('fr_callme', 'option') ): ?>
					    <?php 
					    $count = 0; // Инициализируем счетчик
					    while( have_rows('fr_callme', 'option') ): the_row(); 
					        $count++; // Увеличиваем счетчик на каждой итерации
					        if ($count == 0) continue; // Пропускаем первый элемент

					        // Получаем данные из полей
					        $department = get_sub_field('fr_callme_depart');
					        $phone = get_sub_field('fr_callme_phone');
					        $email = get_sub_field('fr_callme_email');
					    ?>
					        <div class="f_contacts_item">
					            <p><?php echo esc_html($department); ?></p>
					            <a href="tel:<?php echo $phone; ?>" class="phone"><?php echo $phone; ?></a>
					            <a href="mailto:<?php echo $email; ?>" class="email"><?php echo $email; ?></a>
					        </div>
					    <?php endwhile; ?>
					<?php endif; ?>

					<div class="f_contacts_item">
						<?php if (get_field('f_ordertable_text', 'option')): ?>
							<button type="button" class="f_btn_order" data-toggle="modal" data-target=".modal_order_table"><?php the_field('f_ordertable_text', 'option'); ?></button>
						<?php endif ?>
					</div>
				</div>
				<div class="payment-methods-footer desktop">
					<img src="https://litviny.by/wp-content/uploads/2024/03/paylogos.png">
				</div>
				<div class="footer_bottom">
					<p class="f_copyright">
						<?php the_field('f_copyright', 'option'); ?>
					</p>

					<?php 
						// Ссылки на соц сети
						$instagram = get_field('m_oneblock_instagram' , '13');
						$telegram = get_field('m_oneblock_telegram' , '13');
					?>
					<div class="payment-methods-footer mobile">
						<img src="https://litviny.by/wp-content/uploads/2024/03/paylogos.png">
					</div>
					<div class="main_promo_social">
						<?php if ($instagram): ?>
							<a href="<?php echo $instagram; ?>" target="_blank">
								<svg enable-background="new 0 0 512 512" id="Layer_1" version="1.1" viewBox="0 0 512 512" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g><path d="M505,257c0,34.8-0.7,69.7,0.2,104.5c1.5,61.6-37.2,109.2-86.5,130.4c-19.8,8.5-40.6,13-62.1,13c-67.3,0.1-134.7,1-202-0.3   c-50.7-1-92.4-22.2-122.3-64c-15.7-22-23.2-47-23.2-74.1c0-71.7,0-143.3,0-215c0-58.5,28.5-99.4,79.1-126C110.2,14,134.1,9.1,159,9   c65.3,0,130.7-0.4,196,0.2c50.7,0.4,93,19.8,124.2,60.6c17.4,22.8,25.8,49,25.8,77.8C505,184,505,220.5,505,257z M46,257   c0,36.7,0,73.3,0,110c0,16.4,3.8,31.8,12.3,45.7c22.3,36.5,56,54.3,97.8,55c67.1,1,134.3,0.4,201.5,0.2c16.5,0,32.5-3.4,47.4-10.5   c40.6-19.4,63.3-50.3,63.1-96.7c-0.4-71-0.1-142-0.1-213c0-20.1-5.7-38.5-17.6-54.7c-23-31.1-54.8-46.4-92.8-46.8   c-67-0.8-134-0.3-201-0.2c-14.3,0-28.1,2.9-41.5,7.9c-36.8,13.7-71,48.4-69.4,99.5C46.9,188,46,222.5,46,257z"/><path d="M257.6,363c-64.5,0-116.5-51.4-116.6-115.4c-0.1-63,52.3-114.6,116.4-114.6c64.3-0.1,116.5,51.4,116.6,114.9   C374,311.3,321.9,362.9,257.6,363z M257.6,326c43.9,0,79.5-35.1,79.4-78.3c-0.1-42.8-35.7-77.8-79.4-77.8   c-43.9,0-79.7,34.9-79.7,78C178,291.1,213.7,326.1,257.6,326z"/><path d="M387.5,98c13.5,0,24.5,11.5,24.5,25.6c-0.1,14.1-11.2,25.5-24.7,25.4c-13.3-0.1-24.2-11.5-24.2-25.3   C363,109.6,374,98,387.5,98z"/></g></svg>
							</a>
						<?php endif ?>
						<?php if ($telegram): ?>
							<a href="<?php echo $telegram; ?>" target="_blank">
								<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
								  <path d="M29.919 6.163l-4.225 19.925c-0.319 1.406-1.15 1.756-2.331 1.094l-6.438-4.744-3.106 2.988c-0.344 0.344-0.631 0.631-1.294 0.631l0.463-6.556 11.931-10.781c0.519-0.462-0.113-0.719-0.806-0.256l-14.75 9.288-6.35-1.988c-1.381-0.431-1.406-1.381 0.288-2.044l24.837-9.569c1.15-0.431 2.156 0.256 1.781 2.013z"/>
								</svg>
							</a>
						<?php endif ?>
					</div>
				</div>
				
			</div>
		</div>
	</div>
</footer>


<?php get_template_part('/inc/modal-order-table'); ?>
<?php

$CheckCookies = CheckCookiesSet();

if (!$CheckCookies):
	$cat_cities = get_top_level_categories();
	$second_categories = get_all_second_level_categories();

	get_template_part('/inc/modal-select-city');
		
endif ?>

<?php wp_footer(); ?>
</body>
</html>
