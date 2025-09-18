<?php
/**
 * The template for displaying 404 pages (Not Found).
 *
 * @package Tribo
 */
get_header(); ?>
<div class="container">
	<section class="row">
		<main id="main" class="site-main 404-main page-container col-xs-12" role="main">
			<section class="error-404 not-found">
				<img class="default-img" src="<?php bloginfo('template_directory'); ?>/images/stock/404.svg" alt="404"/>
				<header class="main-header 404-header">
					<h1 class="page-title"><?php _e( 'Oops! That page can&rsquo;t be found.', 'tribo' ); ?></h1>
				</header><!-- .page-header -->
				<div class="page-content">
					<p><?php _e( 'It looks like nothing was found at this location. Maybe try a search?', 'tribo' ); ?></p>
					<br>
					<?php get_search_form(); ?>
				</div>
			</section>
		</main>
		<?php get_sidebar();?>
	</section>
</div>
<?php get_footer();