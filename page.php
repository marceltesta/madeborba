<?php
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the wordpress construct of pages
 * and that other 'pages' on your wordpress site will use a
 * different template.
 *
 * @package Tribo
 */

get_header(); ?>
					
    <header class="main-header page-header color-dark py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php the_title(); ?></li>
                </ol>
            </nav>
			<h1 class="page-title"><?php the_title(); ?></h1>
        </div>
	</header>

    <div class="container">

		<main id="main" class="site-main page-main page-container col-xs-12" role="main">			
			<?php while ( have_posts() ) : the_post(); ?>

				<article id="page-<?php the_ID(); ?>" class = "page-main">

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

		<?php get_sidebar(); ?>

    </div>

<?php get_footer();