<?php
/**
 * The loop that displays posts.
 *
 * The loop displays the posts and the post content.  See
 * http://codex.wordpress.org/The_Loop to understand it and
 * http://codex.wordpress.org/Template_Tags to understand
 * the tags used in it.
 *
 * This can be overridden in child themes with loop.php or
 * loop-template.php, where 'template' is the loop context
 * requested by a template. For example, loop-index.php would
 * be used if it exists and we ask for the loop with:
 * <code>get_template_part( 'loop', 'index' );</code>
 *
 * @package Tribo
 */
?>


<?php
	// GLOBALS
	$pagination = true;
	$show_thumb = true; 
	$show_category = true;
	$show_comments = true;
	$show_posted = true;

	//CATEGORIA
	function category() {
		printf( __( 'Posted in %2$s', 'tribo' ), 'entry-utility-prep entry-utility-prep-cat-links', get_the_category_list( ' | ' ) );
	}

	//COMENTÁRIOS
	function comments() {
		//comments_popup_link( __( 'Leave a Comment' ), __( '1 Comment' ), __( '% Comments' ) );
	}

	//DATA
	function posted_on() {
		printf( __( '<span class="%1$s">Posted on</span> %2$s <span class="meta-sep">', 'tribo' ),
			'meta-prep meta-prep-author',
			sprintf( '<a href="%1$s" title="%2$s" rel="bookmark"><span class="entry-date">%3$s</span></a>',
				get_permalink(),
				esc_attr( get_the_time() ),
				get_the_date()
			),
			sprintf( '<span class="author vcard"><a class="url fn n" href="%1$s" title="%2$s">%3$s</a></span>',
				get_author_posts_url( get_the_author_meta( 'ID' ) ),
				sprintf( esc_attr__( 'View all posts by %s', 'twentyten' ), get_the_author() ),
				get_the_author()
			)
		);
	}


?>


<?php /* If there are no posts to display, such as an empty archive page */ ?>
<?php if ( ! have_posts() ) : ?>
		<h1><?php _e( 'Nothing Found' ); ?></h1>
		<p><?php _e( 'Apologies, but no results were found for the requested archive. Perhaps searching will help find a related post.' ); ?></p>
		<?php get_search_form(); ?>

<?php endif; ?>



<?php
	/* Start the Loop.
	 *
	 * In Twenty Ten we use the same loop in multiple contexts.
	 * It is broken into three main parts: when we're displaying
	 * posts that are in the gallery category, when we're displaying
	 * posts in the asides category, and finally all other posts.
	 *
	 * Additionally, we sometimes check for whether we are on an
	 * archive page, a search page, etc., allowing for small differences
	 * in the loop on each template without actually duplicating
	 * the rest of the loop that is shared.
	 *
	 * Without further ado, the loop:
	 */ ?>
<?php while ( have_posts() ) : the_post(); ?>

		<article id="post-<?php the_ID(); ?>" class="post-card">	
				<header class="post-header loop-item-header">	
					<?php
						if ( has_post_thumbnail() && $show_thumb ) {
							// get the src of the large size featured image
							$src = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'large' );
							$thumbnailSrc = $src[0];
							?>
							<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
							<img class = "post-thumb" src="<?php echo $thumbnailSrc; ?>" alt=""></a>
					<?php } //Thumbnail ?>				
						<h2 class="post-list-header">
							<a href="<?php the_permalink(); ?>" title="<?php printf( esc_attr__( 'Permalink to %s', 'twentyten' ), the_title_attribute( 'echo=0' ) ); ?>" rel="bookmark">
								<?php the_title(); ?>
							</a>
						</h2>
						<?php if ($show_posted) { ?>
							<div class="entry-posted">
								<?php posted_on(); ?>
							</div>
						<?php } ?>
				</header>
				
				<div class="entry-excerpt">
					<?php if ( is_archive() || is_search() ) : // Only display excerpts for archives and search. ?>
						<?php the_excerpt(); ?>
					<?php else : ?>
						<?php the_content( __( 'Continue reading &rarr;', 'twentyten' ) ); ?>
						<?php wp_link_pages( array( 'before' => '' . __( 'Pages:', 'twentyten' ), 'after' => '' ) ); ?>
					<?php endif; ?>
				</div>
				<?php if ($show_category) { ?>
					<div class="entry-category">
						<?php if ( count( get_the_category() ) ) : ?>
							<?php category(); ?>
						<?php endif; ?>
					</div>
				<?php } ?>
				
				<footer class="post-info">
						<?php
						$tags_list = get_the_tag_list( '', ', ' );
						if ( $tags_list ):
						?>
									<?php printf( __( 'Tagged %2$s', 'twentyten' ), 'entry-utility-prep entry-utility-prep-tag-links', $tags_list ); ?>
									|
						<?php endif; ?>
					<?php if ($show_comments) { ?>	
						<?php comments(); ?>
					<?php } ?>
						<?php edit_post_link( __( 'Edit', 'twentyten' ), '| ', '' ); ?>
					<?php if ($show_comments) { ?>	
						<?php comments_template( '', true ); ?>
					<?php } ?>
				</footer>
		</article>

<?php endwhile; // End the loop. Whew. ?>

<footer id="info">
		<?php /* Display navigation to next/previous pages when applicable */ ?>
		<?php if (  $wp_query->max_num_pages > 1 ) : ?>
			<?php if ($pagination) { ?>
				<?php echo paginate_links( $args ); ?>
			<?php } else { ?>
				<?php next_posts_link( __( 'Older posts', 'tribo' ) ); ?>
				<?php previous_posts_link( __( 'Newer posts', 'tribo' ) ); ?>
				
				<?php $args = array(
					'prev_text'          => __('« '),
					'next_text'          => __(' »'),
				); ?>
			<?php } ?> 
               			 
                
                
		<?php endif; ?>
</footer>