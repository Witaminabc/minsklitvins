<div class="modal modal_select_city fade" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
					<path d="M14 1.41L12.59 0L7 5.59L1.41 0L0 1.41L5.59 7L0 12.59L1.41 14L7 8.41L12.59 14L14 12.59L8.41 7L14 1.41Z" fill="#DDAE51"/>
					</svg>
				</button>

				<h3>Выберите город</h3>
				<p>Для проверки доступности меню и возможности доставки, вам необходимо выбрать ваш город</p>
				<div class="select_city_wrapp">

					<?php 
					// $second_categories = get_all_second_level_categories();
					// Вместо дочерних получаю родительские
					$second_categories = get_top_level_categories();
					$isActiveSet = false; // Флаг для отслеживания, был ли установлен активный элемент
					foreach ($second_categories as $cat_city): 
						$activeClass = '';
						if (!$isActiveSet) {
							$activeClass = ' active';
							$isActiveSet = true;
						}
					?>
						<div class="select_city_item">
							<button type="button" class="btn_city_edit<?php echo $activeClass; ?>" data-slug="<?php echo $cat_city->slug; ?>" data-address="<?php echo $cat_city->name; ?>">
								<!-- <span class="name"><?php the_field('city_name_restaurant', 'product_cat_' . $cat_city->term_id); ?></span> -->
								<span class="city">
									<?php 
										// $city_name = get_field('city_gorod_restaurant', 'product_cat_' . $cat_city->term_id);
										// $cleaned_term_id = str_replace('г.', '', $city_name);
										// echo $cleaned_term_id;
										echo $cat_city->name;
									 ?>
								</span>
								<!-- <span class="street"><?php the_field('city_street_restaurant', 'product_cat_' . $cat_city->term_id); ?></span> -->
							</button>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="select_city_foots">
					<div class="select_city_checks active">
						<label>
							<input type="checkbox" class="def_choice" checked>
							<span><i></i></span>
							Запомнить мой выбор
						</label>
					</div>
					<button type="button" class="select-city add_select_city">Выбрать</button>
				</div>
				
			</div>
		</div>
	</div>
</div>