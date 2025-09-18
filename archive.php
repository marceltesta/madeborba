<?php
/**
 * The template for displaying Archive pages.
 *
 * Used to display archive-type pages if nothing more specific matches a query.
 * For example, puts together date-based pages if no date.php file exists.
 *
 * Learn more: http://codex.wordpress.org/Template_Hierarchy
 *
 * @package Tribo
 */
get_header(); ?>
<div class="container">
	<section class="row">
		<main id="main" class="site-main archive-main page-container col-xs-12" role="main">
			<section class="archive">		
				<?php
				if ( have_posts() ) : ?>
					<header class="main-header archive-header">
						<?php
							the_archive_title( '<h1 class="page-title">', '</h1>' );
							the_archive_description( '<div class="archive-description">', '</div>' );
						?>
					</header>
					<div class="page-content">
						<?php
							/* Since we called the_post() above, we need to rewind the loop back to the beginning that way we can run the loop properly, in full.*/
							rewind_posts();
							/* Run the loop for the archives page to output the posts. If you want to overload this in a child theme then include a file called loop-archives.php and that will be used instead.*/
							get_template_part( 'loop', 'archive' ); 
						?>
					</div>
				<?php else : ?>
					<header class="main-header archive-header">
						<h1 class="page-title"><?php _e( 'Nothing Found', 'tribo' ); ?></h1>
						<p><?php _e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'tribo' ); ?></p>
					</header>
					<div class="page-content">
						<?php get_search_form(); ?>	
					</div>
				<?php endif; ?>		
			</section>			
		</main>
		<?php get_sidebar(); ?>
	</section>
</div
<?php get_footer();