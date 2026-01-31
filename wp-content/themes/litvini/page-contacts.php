<?php
/**
 * Контакты
 * @package WordPress
 * @subpackage your-clean-template-3
 * Template Name: Контакты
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



<?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>
<div class="page_information">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
            	<div class="page_information_content">
                    <div class="contacts_nav">
                        <?php 
                        $i = 0;
                        if( have_rows('pr_contacts_addr_cafe') ): 
                            while( have_rows('pr_contacts_addr_cafe') ): the_row(); 
                                $i++;
                                $name = get_sub_field('pr_contacts_addr_cafe_name');
                                $address = get_sub_field('pr_contacts_addr_cafe_address');
                                $phone = get_sub_field('pr_contacts_addr_cafe_phone');
                        ?>
                            <div class="contacts_nav_item">
                                <button type="button" data-target-tab="contacts_tabs_item_<?php echo $i; ?>" class="<?php if($i == 1) echo 'active'; ?>">
                                    <span class="name"><?php echo $name; ?></span>
                                    <span class="adress"><?php echo $address; ?></span>
                                    <span class="phone"><?php echo $phone; ?></span>
                                </button>
                            </div>
                        <?php endwhile; endif; ?>
                    </div>

                    <div class="contacts_tabs">
                        <?php 
                        $i = 0;
                        if( have_rows('pr_contacts_addr_cafe') ): 
                            $oreder_table = get_field('p_contacts_button_order_table');
                            while( have_rows('pr_contacts_addr_cafe') ): the_row(); 
                                $i++;
                                $map = get_sub_field('pr_contacts_addr_cafe_map');
                                $description = get_sub_field('pr_contacts_addr_cafe_des');
                        ?>
                            <div class="contacts_tabs_item" id="contacts_tabs_item_<?php echo $i; ?>">
                                <div class="contacts_tabs_item_info">
                                    <?php if ($map): ?>
                                        <div class="contacts_tabs_item_iframe">
                                            <?php echo $map; ?>
                                        </div>
                                    <?php endif ?>
                                    <div class="contacts_tabs_item_content">
                                        <?php if( have_rows('pr_contacts_phones') ): ?>
                                            <?php while( have_rows('pr_contacts_phones') ): the_row(); 
                                                // Получение значений полей
                                                $department = get_sub_field('pr_contacts_depart');
                                                $phone = get_sub_field('pr_contacts_phone');
                                                $email = get_sub_field('pr_contacts_email');
                                            ?>
                                                <div class="boxs">
                                                    <p><?php echo $department; ?></p>
                                                    <a href="tel:<?php echo $phone; ?>" class="phone"><?php echo $phone; ?></a>
                                                    <a href="mailto:<?php echo $email; ?>" class="email"><?php echo $email; ?></a>
                                                </div>
                                        <?php endwhile; endif; ?>

                                        <?php if ($oreder_table): ?>
                                            <div class="boxs">
                                                <button type="button" class="f_btn_order" data-toggle="modal" data-target=".modal_order_table"><?php echo $oreder_table; ?></button>
                                            </div>
                                        <?php endif ?>
                                    </div>
                                </div>
                                <?php if ($description): ?>
                                    <div class="contacts_tabs_item_description">
                                        <?php echo $description; ?>
                                    </div>
                                <?php endif ?>
                            </div>
                        <?php endwhile; endif; ?>
                    </div>

            	</div>
            	</div>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>


<?php get_footer(); ?>