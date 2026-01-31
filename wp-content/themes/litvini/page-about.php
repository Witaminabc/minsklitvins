<?php
/**
 * О нас
 * @package WordPress
 * @subpackage your-clean-template-3
 * Template Name: О нас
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
                    
                    <?php 
                    // Получение ACF полей
                    $about_title = get_field('p_about_title');
                    $about_subtitle = get_field('p_about_subtitle');
                    $about_text_end = get_field('p_about_text_end');
                    ?>

                    <div class="page_about_quote">
                        <h2><?php echo $about_title; ?></h2>
                        <p><?php echo $about_subtitle; ?></p>
                    </div>
                    
                    <?php
                    // Проверка и вывод ACF повторителя (repeater) полей
                    if (have_rows('pr_about')):
                        $is_left = true; // Переменная для чередования классов
                        while (have_rows('pr_about')): the_row(); 
                            // Получение данных изображения
                            $image = get_sub_field('pr_about_img');
                            $description = get_sub_field('pr_about_des');
                            ?>
                            <div class="page_about_wrapp <?php echo $is_left ? 'num_left' : 'num_right'; ?>">
                                <?php if (!empty($image)): ?>
                                    <div class="image">
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="content">
                                    <?php echo $description; // WYSIWYG редактор выводит HTML ?>
                                </div>
                            </div>
                            <?php $is_left = !$is_left; // Переключение флага для следующего элемента
                        endwhile;
                    endif;
                    ?>
                    <div class="page_about_desc">
                        <p><?php echo $about_text_end; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>



<?php get_footer(); ?>