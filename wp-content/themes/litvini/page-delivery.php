<?php
/**
 * Доставка
 * @package WordPress
 * @subpackage your-clean-template-3
 * Template Name: Доставка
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




<div class="page_information">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="page_information_content">
					<?php 
					// Проверяем, есть ли данные в повторителе 'pr_delivery'
					if( have_rows('pr_delivery') ):

						// Проходим по каждой строке повторителя
						while ( have_rows('pr_delivery') ) : the_row(); 
							$city = get_sub_field('pr_delivery_city');
							$des = get_sub_field('pr_delivery_des');
							$map = get_sub_field('pr_delivery_map');
							?>
							
							<div class="zone_dilevery">
								<h2><?php echo $city; ?></h2> <!-- Выводим город -->
								<div class="zone_dilevery_wrapp">

									<?php
									if( have_rows('pr_delivery_type') ):

										// Проходим по каждой строке повторителя
										while ( have_rows('pr_delivery_type') ) : the_row();
											$title = get_sub_field('pr_delivery_type_title'); // Получаем заголовок типа доставки на русском
											$description = get_sub_field('pr_delivery_type_des'); // Получаем описание
											$service_time = get_sub_field('pr_delivery_type_servtime'); // Получаем время обслуживания
											$zone = get_sub_field('pr_delivery_type_zone');

											?>
											<div class="zone_dilevery_color">
												<span class="zone_color <?php echo $title['value']; ?>"><?php echo $title['label']; ?></span>
												<?php if($service_time): ?>
													<span class="zone_text"><?php echo $service_time; ?></span>
												<?php endif; ?>
												<p><?php echo $description; ?></p>
											</div>

										<?php endwhile; ?>
									<?php endif; ?>

								</div>
								<?php if ($des): ?>
									<div class="desc">
										<?php echo $des; ?> <!-- Выводим условия доставки -->
									</div>
								<?php endif ?>
								
								<?php if ($map): ?>
									<div id="map" class="iframe">
										<?php echo $map; ?>
									</div>
								<?php endif ?>

							</div>

						<?php endwhile; ?>
					<?php endif; ?>

					<?php if (get_field('p_delivery_payment')) : ?>
						<div class="zone_description">
							<?php the_field('p_delivery_payment'); ?>
						</div>
					<?php endif ?>
				</div>
			</div>
		</div>
	</div>
</div>



<?php get_footer(); ?>