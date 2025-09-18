<?php
/**
 * Template Name: Home
 *
 * A custom page template without sidebar.
 *
 * The "Template Name:" bit above allows this to be selectable
 * from a dropdown menu on the edit page screen.
 *
 * @package Tribo
 */
get_header(); ?>
	<section class="row">
		<main id="main" class="site-main page-main full-width col-xs-12 page page-container" role="main">

                    <?php while ( have_posts() ) : the_post(); ?>
					
                    <article id="page-<?php the_ID(); ?>" class = "page-main">

						<header class="main-header page-header">
							<div class="hero">
								<div class="hero-title">
									<div class="container">
										<div class="sub-head">NOSSA EMPRESA</div>
										<h2 class="page-title">Soluções customizadas para <span class="fw-color">serviços logísticos</span></h2>
										<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>nossa-empresa">SAIBA MAIS</a></p>
									</div>
								</div>
							</div>
						</header>


						<div class="container">

							<div class="sub-head mt-d">SERVIÇOS E SOLUÇÕES</div>
							<h1 class="page-title">Know-how e estrutura para transformar desafios em <span class="fw-color">resultados concretos</span></h1>

							<div class="row main-icons-row">
								<div class="col main-icon-group">
									<div class="main-icon">
										<a href="/servicos-e-solucoes/"><img src="<?php bloginfo('template_directory'); ?>/images/icons/armazenagem.svg"></a>
									</div>
									<a class="main-icon-p" href="/servicos-e-solucoes/">Armazenagem</a>
								</div>
								<div class="col main-icon-group">
									<div class="main-icon">
										<a href="/servicos-e-solucoes/"><img src="<?php bloginfo('template_directory'); ?>/images/icons/manuseio.svg"></a>
									</div>
									<a class="main-icon-p" href="/servicos-e-solucoes/">Manuseio</a>
								</div>
								<div class="col main-icon-group">
									<div class="main-icon">
										<a href="/servicos-e-solucoes/"><img src="<?php bloginfo('template_directory'); ?>/images/icons/eventos.svg"></a>
									</div>
									<a class="main-icon-p" href="/servicos-e-solucoes/">Eventos</a>
								</div>
							</div>

							<a class="btn-main" href="<?php echo esc_url( home_url( '/' ) ); ?>servicos-e-solucoes">TODOS OS SERVIÇOS</a>

						</div>


					<div class="entry-content">

						<?php the_content(); ?>
					</div>
					<footer id="post-comment" class="main-footer">
                        <div class="container">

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

</div>

					</footer>	
				</article>
			<?php endwhile; ?>
		</main>
	</section>
<?php get_footer();