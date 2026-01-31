<?php
/**
 * Запись в цикле (loop.php)
 * @package WordPress
 * @subpackage your-clean-template-3
 */ 
?>
<div class="col-lg-4">
	<div class="loop_article" id="post-<?php the_ID(); ?>">
		<a href="<?php the_permalink(); ?>" class="image"> 
			<img src="<?php the_post_thumbnail_url( 'large' ); ?>" alt="">
		</a>
		<div class="content">
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p>
				<?php 
					$content = get_the_content('');
					$trimmed_content = wp_trim_words( $content, 28, '' );
					echo $trimmed_content;
				?>
			</p>
		</div>
	</div>
</div>