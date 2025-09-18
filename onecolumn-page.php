<?php
/**
 * Template Name: Coluna única, sem barra lateral
 *
 * A custom page template without sidebar.
 *
 * The "Template Name:" bit above allows this to be selectable
 * from a dropdown menu on the edit page screen.
 *
 * @package Tribo
 */
get_header(); ?>
<div class="container">
	<section class="row">
		<main id="main" class="site-main page-main full-width col-xs-12 page page-container" role="main">
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="page-<?php the_ID(); ?>" class = "page-main">
					<header class="main-header page-header">
						<h1 class="page-title"><?php the_title(); ?></h1>
					</header>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
					<footer id="post-comment" class="main-footer">
						<nav>
							<?php wp_link_pages( array( 'before' => '<nav id="page-nav"><p>' . __( 'Pages:', 'tribo' ), 'after' => '</p></nav>' ) ); ?>				
						</nav>
						<?php edit_post_link( __( 'Edit', 'tribo' ), '<span class="edit-link">', '</span>' ); ?>
						<?php 
							// If comments are open, load up the comment template.
							if ( comments_open()) :
								comments_template();
							endif;
						?>
					</footer>	
				</article>
			<?php endwhile; ?>
		</main>
	</section>
</div>
<?php get_footer();