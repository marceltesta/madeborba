<?php
/**
 * The template for displaying Search Results pages.
 *
 * @package Tribo
 */
get_header(); ?>

<div class="container">
	<div class="row">
		<main id="main" class="site-main search-main page-container col-xs-12" role="main">
			<section class="search-result">
				<?php if ( have_posts() ) : ?>
					<header class="main-header search-header">
						<h1 class="page-title"><?php printf( __( 'Search Results for: %s', 'tribo' ), '' . get_search_query() . '' ); ?></h1>
					</header>		
					<?php
					/* Run the loop for the search to output the results.
					* If you want to overload this in a child theme then include a file
					* called loop-search.php and that will be used instead.
					*/
					get_template_part( 'loop', 'search' );
					?>
				<?php else : ?>
					<header class="main-header search-header">
						<h2 class="page-title"><?php _e( 'Nothing Found', 'tribo' ); ?></h2>
						<p><?php _e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'tribo' ); ?></p>
						<?php get_search_form(); ?>
					</header>
				<?php endif; ?>	
			</section>
		</main>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php get_footer();
