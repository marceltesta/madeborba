<?php
/**
 * The Template for displaying all single posts
 *
 * @package Tribo
 */

$show_categories = true;
$show_category_link = false;
$show_category_blog = true;
$show_medium_style = true;
$show_category_separator = " - ";


get_header(); ?>
<div class="container">
	<section class="row">
		<main id="main" class="single-main page-container col-xs-12" role="main">
			<section class="post-single <?php if ($show_medium_style) {echo "medium";} ?>">			
				<?php while ( have_posts() ) : the_post(); ?>		
					<article id="post-<?php the_ID(); ?>" class = "post-main">	
						<header class="main-header post-header">
							<?php
								if ($show_categories) {
									$categories = get_the_category();
									$count = 0;
									$output = '';
									if ($show_category_blog) {$exclude = "0";} else {$exclude = "blog";}
									if ( ! empty( $categories ) ) {
										foreach( $categories as $category ) {
											if (strtolower($category->name) != $exclude) {
												if ($count > 0) {$output .= '<span class="cat-separator">'.$show_category_separator.'</span>';}
												$count++;
												$output .= '<span class="cat-pill">';
												if ($show_category_link) {
													$output .= '<a href="'. esc_url( get_category_link( $category->term_id ) ) . '" alt="' . esc_attr( sprintf( __( 'View all posts in %s', 'textdomain' ), $category->name ) ) . '">';
												}
												$output .= esc_html( $category->name );
												if ($show_category_link) {
													$output .= '</a>';
												}
												$output .= '</span>';
										    }
										}
										echo trim( $output, $show_category_separator );
									}

								}

                            ?>
							<h1 class="post-title"><?php the_title(); ?></h1>
							<time class="single-time" datetime="<?php the_time( 'Y-m-d' ); ?>" pubdate><?php the_date(); ?> <?php the_time(); ?></time>
							<?php if ( get_the_author_meta( 'description' ) ) : ?>
								<?php echo get_avatar( get_the_author_meta( 'user_email' ) ); ?>
								<h3>About <?php echo get_the_author() ; ?></h3>
								<?php the_author_meta( 'description' ); ?>
							<?php endif; ?>
						</header><!-- .page-header -->
						<div class="site-main">
							<div class="entry-content single_post-content">
								<?php the_content(); ?>
							</div>
							<footer id="info" class="main-footer">	
								<?php edit_post_link( __( 'Edit', 'tribo' ), '<span class="edit-link">', '</span>' ); ?>
								<?php 
									// If comments are open, load up the comment template.
									if ( comments_open()) :
										//comments_template();
									endif;
								?>
							</footer>
						</div>
						<?php get_sidebar(); ?>
					</article>
				<?php endwhile;?>
			</section>
		</main>

	</section>
</div>
<?php get_footer();