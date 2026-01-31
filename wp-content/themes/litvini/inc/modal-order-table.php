
<div class="modal modal_order_table fade" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
					<path d="M14 1.41L12.59 0L7 5.59L1.41 0L0 1.41L5.59 7L0 12.59L1.41 14L7 8.41L12.59 14L14 12.59L8.41 7L14 1.41Z" fill="#DDAE51"/>
					</svg>
				</button>
				<h2><?php the_field('oftable_title', 'option'); ?></h2>
				<?php if ($sub_tittle = get_field('oftable_subtitle', 'option')): ?>
					<p class="sub_tittle"><?php echo $sub_tittle; ?></p>
				<?php endif ?>
				<form  enctype="multipart/form-data" method="post" class="form_order_table">
					<h3 class="choice_restaurant_tittle"><?php the_field('oftable_select_rest', 'option'); ?></h3>
					<div class="choice_restaurant_wrapp">

						<?php 
						$second_categories = get_all_second_level_categories();
						$counter = 1; // Счетчик для уникальных ID радио-кнопок

						// global $globalCafeSlug;

						foreach ($second_categories as $cat_city) :
						    // Проверяем, совпадает ли слаг категории со слагом кафе
						    // $is_active = ($cat_city->slug === $globalCafeSlug) ? 'checked' : '';
						?>
						    <div class="choice_restaurant">
						        <input type="radio" name="choice_restaurant" id="choice_restaurant_<?php echo $counter; ?>" value="<?php the_field('city_name_restaurant', 'product_cat_' . $cat_city->term_id); ?>" <?php //echo $is_active; ?>>
						        <label for="choice_restaurant_<?php echo $counter; ?>">
						            <span class="name"><?php the_field('city_name_restaurant', 'product_cat_' . $cat_city->term_id); ?></span>
						            <span class="city"><?php the_field('city_gorod_restaurant', 'product_cat_' . $cat_city->term_id); ?></span>
						            <span class="adress"><?php the_field('city_street_restaurant', 'product_cat_' . $cat_city->term_id); ?></span>
						        </label>
						    </div>
						<?php
						    $counter++;
						endforeach;
						?>

					</div>

					<div class="booking_information">
						<h3><?php the_field('oftable_reservation_title', 'option'); ?></h3>
						<div class="booking_information_wrapp">
							<label>
								<span>Ваше имя</span>
								<input type="text" name="name" placeholder="" required>
							</label>
							<label>
								<span>Номер телефона</span>
								<input type="text" id="phone" name="phone" maxlength="15" required>
							</label>
							<label>
								<span>Выберите дату</span>
								<input type="text" id="datepicker" name="select_date_restaurant" size="30"  required>
							</label>
							<label>
								<span>Укажите время</span>
								<input type="text" name="time_restaurant" placeholder="Время прибытия в ресторан" required>
							</label>
							<label>
								<span>Количество человек</span>
								<input type="number" name="number_persons" placeholder="1" required>
							</label>
							<label style="margin-top: 20px; width: 100%;">
								<span>Комментарий</span>
								<textarea type="textarea" name="comment"></textarea>
							</label>
						</div>
					</div>

					<div class="booking_order">
						<?php if (get_field('oftable_no_call', 'option')): ?>
							<div class="booking_order_checks">
								<label>
									<input type="checkbox" name="booking_order_checks">
									<span><i></i></span>
									<?php the_field('oftable_no_call', 'option'); ?>
								</label>
							</div>
						<?php endif ?>
						<input type="hidden" name="tittle" value="Забронировать стол" style="display: none;">
						<button type="submit"><?php the_field('oftable_reservation_table', 'option'); ?></button>
					</div>
					
				</form>
			</div>
		</div>
	</div>
</div>


<div class="modal modal_order_thaks modal_thanks fade" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
					<path d="M14 1.41L12.59 0L7 5.59L1.41 0L0 1.41L5.59 7L0 12.59L1.41 14L7 8.41L12.59 14L14 12.59L8.41 7L14 1.41Z" fill="#DDAE51"/>
					</svg>
				</button>
				<h3><?php the_field('oftable_thank_title', 'option'); ?></h3>
				<p class="sub_tittle"><?php the_field('oftable_thank_text', 'option'); ?></p>
				<!-- <a href="/#<?php the_field('m_menu_id'); ?>"><?php the_field('oftable_thank_preorder_text', 'option'); ?></a> -->
			</div>
		</div>
	</div>
</div>

<script>
	document.getElementById('phone').addEventListener('input', function(event) {
        let inputValue = event.target.value;
        inputValue = inputValue.replace(/[^+\-()0-9]/g, '');
        inputValue = inputValue.substring(0, 15);
        event.target.value = inputValue;
    });
</script>