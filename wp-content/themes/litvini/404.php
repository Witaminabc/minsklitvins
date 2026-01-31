<?php
/**
 * Страница 404 ошибки (404.php)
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
                <?php
                    $title = get_field('p_404_title', 'option');
                    if ($title) : ?>
                        <h1><?php echo  $title; ?></h1>
                    <?php else: ?>
                        <h1>Ошибка 404. Страница не найдена</h1>
                   <?php endif; ?>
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

<div class="page_single page_error">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <?php 
                // Получение текста ошибки 404 из ACF
                $error_text = get_field('p_404_text', 'option');
                if( !empty($error_text) ): 
                    echo $error_text;
                else: 
                ?>
                    <p>К сожалению, запрашиваемая Вами страница не найдена. Вероятно, Вы указали несуществующий адрес, страница была удалена, перемещена или сейчас она временно недоступна!</p>
                <?php endif; ?>

                <?php 
                // Получение данных кнопки из ACF
                $button = get_field('p_404_button', 'option');
                if( !empty($button) ): 
                    // Ссылка, заголовок и target кнопки
                    $button_url = $button['url'];
                    $button_title = $button['title'];
                    $button_target = $button['target'] ? $button['target'] : '_self';
                ?>
                    <a href="<?php echo $button_url; ?>" target="<?php echo $button_target; ?>" class="main_btn"><?php echo $button_title; ?></a>
                <?php else: ?>
                    <a href="<?php echo get_home_url(); ?>" class="main_btn">Вернуться на главную</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<?php get_footer(); ?>