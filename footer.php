</style>
<style>
/* Swiper navigation button color customization and positioning */
.client-logos-slider {
	position: relative;
	box-sizing: border-box;
}
.client-logos-slider .swiper-wrapper {
	align-items: center;
}
.client-logos-slider .swiper-slide {
	display: flex;
	align-items: center;
	justify-content: center;
}
.client-logos-slider .swiper-button-next,
.client-logos-slider .swiper-button-prev {
	color: #6d6e71;
	fill: #6d6e71;
	background: none;
	border: none;
	box-shadow: none;

	z-index: 10;
	opacity: 1;
}
.client-logos-slider .swiper-button-prev {
	left: 0;
}
.client-logos-slider .swiper-button-next {
	right: 0;
}
.client-logos-slider .swiper-button-next:after,
.client-logos-slider .swiper-button-prev:after {
	font-size: 40px;
	font-weight: 400;
	border-width: 2px;
}

</style>
<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the id=main div and all content
 * after.  Calls sidebar-footer.php for bottom widgets.
 *
 * @package Tribo
 */
?>
			</section><!-- #content -->

			<div class="container mb-5">
				<div class="sub-head mt-d mb-5">NOSSOS CLIENTES</div>
					<!-- Swiper -->
					<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
					<div class="swiper client-logos-slider">
						<div class="swiper-wrapper">
							<?php for ($i = 1; $i <= 22; $i++) { ?>
								<div class="swiper-slide">
									<img class="client-logo" src="<?php bloginfo('template_directory'); ?>/images/logos/<?php echo $i; ?>.svg"/>
								</div>
							<?php } ?>
						</div>
						<!-- Add Arrows -->
						<div class="swiper-button-prev"></div>
						<div class="swiper-button-next"></div>
					</div>
					<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
					<script>
						document.addEventListener('DOMContentLoaded', function() {
							new Swiper('.client-logos-slider', {
								slidesPerView: 2,
								spaceBetween: 20,
								loop: true,
								navigation: {
									nextEl: '.swiper-button-next',
									prevEl: '.swiper-button-prev',
								},
								breakpoints: {
									1200: {
										slidesPerView: 6
									},
									991: {
										slidesPerView: 4
									},
									767: {
										slidesPerView: 3
									}
								}
							});
						});
					</script>
				</div>
			</div>

			<div class="contact-box">
				<div class="container">
					<a href="/contato">
						<div class="sub-head">CONTATO</div>
						<h1 class="page-title">Como a Bittmark pode te ajudar?</h1>
					</a>
				</div>
			</div>


            <div class="container mb-5">
				<div class="sub-head mt-d mb-5">ÚLTIMAS NOTÍCIAS</div>
                <?php 
                    $recent_posts = get_posts('numberposts=3');
                    if($recent_posts) { ?>
                        <div class="row gx-5">
                            <?php foreach( $recent_posts as $recent ) { ?>
                                <div class="col-md-4">
                                    <p>
                                        <?php
                                            $categories = wp_get_post_categories($recent->ID);
                                            //print_r($categories);
                                            foreach( $categories as $category ) { ?>
                                                <a href="<?php echo get_category_link($category) ?>"><span class="badge rounded-pill text-bg-primary"><?php echo get_cat_name($category) ?></span></a>
                                            <?php } 
                                        ?>
                                    </p>
                                    <p class="mb-0"><a class="text-decoration-none cl-muted" href="<?php echo get_permalink($recent->ID); ?>"><?php echo mysql2date('d/m/Y', $recent->post_modified); ?></a></p>
                                    <p><a class="text-dark text-decoration-none" href="<?php echo get_permalink($recent->ID); ?>"><strong><?php echo $recent->post_title; ?></strong></a></p>
                                    <p><a class="text-decoration-none cl-muted" href="<?php echo get_permalink($recent->ID); ?>"><?php echo $recent->post_excerpt; ?></a></p>
                                    <p><a href="<?php echo get_permalink($recent->ID); ?>">Leia mais</a></p>
                                </div>
                            <?php } ?>
                        </div>
                <?php } ?>
                <!-- <a class="btn btn-outline-primary color-outline-primary mt-5 mb-4 px-4 py-2" href="<?php echo esc_url( home_url( '/' ) ); ?>blog" role="button">Mais publicações</a> -->
            </div>


<?php
/*
            <div class="newsletter color-dark py-5 mt-5 bg-dark">
				<div class="container">
					<div class="row text-white">
						<div class="col-lg-7">
							<h2 class="my-0">Assine nossa newsletter</h2>
							<p>Adicione o seu e-mail e receba nossas dicas, promoções e novidades</p>
						</div>
						<div class="col-lg-5 mt-3">

							<form class="row g-3" action="" method="post">
								<div class="col">
									<label for="mail" class="visually-hidden">Cadastre seu email</label>
									<input type="email" value="" name="EMAIL" class="required email form-control" id="mce-EMAIL" placeholder="Cadastre seu email">
								</div>

								<div id="mce-responses" class="col-auto">
									<input type="submit" value="Assine" name="subscribe" id="mc-embedded-subscribe" class="btn btn-outline-light mb-3">
								</div>
							</form>

						</div>
					</div>
				</div>
			</div>


*/ ?>

			
			<footer id="colophon" class="site-footer" role="contentinfo">
				<div class="container">



				<div class="row">
					<div class="col-12 col-lg-4 mb-lg-4">
						<div class="footer-branding position-relative mt-4 mb-5">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home">
								<img class="site-branding" src="<?php bloginfo('template_directory'); ?>/images/logo-bittmark.svg" alt="<?php bloginfo( 'name' ); ?>"/>
							</a>
						</div>
					</div>
					<div class="col-12 col-lg-8 mt-lg-4 mb-5">
						<p><img width="25em" src="<?php bloginfo('template_directory'); ?>/images/icons/i-phone.svg"> (11) 2601.4918<br>
						<a class="text-decoration-none text-black" href="https://wa.me/5511993293769?text=Olá! Estou navegando no site da BittMark e gostaria de mais informações"><img width="25em" src="<?php bloginfo('template_directory'); ?>/images/icons/i-wp.svg"> (11) 99329.3769</a></p>
						<p><img width="25em" src="<?php bloginfo('template_directory'); ?>/images/icons/i-map.svg"> Rua Ezequiel Ramos, 449, Mooca - São Paulo - CEP 03111-030</p>
					</div>
		
				</div>


					
					<div class="row">
						<div class="col-12 col-lg-4">
							<?php
								$locations = get_nav_menu_locations();

								if (isset($locations['primary'])) {
									$menu_id = $locations['primary'];
									$menu_items = wp_get_nav_menu_items($menu_id);

									if ($menu_items) {
										foreach ($menu_items as $item) {
											echo '<p><a class="footer-menu-text" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a></p>';
										}
									}
								}
							?>
						</div>
						<div class="col-12 col-lg-8 mb-4 mt-5 mt-lg-0">
							<p class="text-uppercase small">Certificações</p>
							<a href="https://www.gov.br/anvisa/pt-br" target="_blank"><img class="img1" src="<?php bloginfo('template_directory'); ?>/images/certificacoes/anvisa.svg" alt="ANVISA"></a>
							<a href="https://portal.crfsp.org.br/" target="_blank"><img class="img2" src="<?php bloginfo('template_directory'); ?>/images/certificacoes/crf.png" alt="CRF SP"></a>
							<a href="https://prefeitura.sp.gov.br/web/saude/w/vigilancia_em_saude/vigilancia_sanitaria/medicamentos" target="_blank"><img class="img3" src="<?php bloginfo('template_directory'); ?>/images/certificacoes/SP.svg" alt="Prefeitura SP"></a>

							<a href="https://www.linkedin.com/company/65752578" target="_blank"><img width="40px" class="float-end mt-5" src="<?php bloginfo('template_directory'); ?>/images/icons/i-in.svg" alt="LinkedIn"></a>

						</div>
					</div>

					<div class="footer_sidebar row">
						<?php //get_sidebar( 'footer' ); ?>
					</div>
					
					<div class="tribomkt"><a href="http://www.tribomkt.com.br" target="new">site por <svg class="tribologo" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 138.07"><defs><style>.cls-1{fill:#868787;}</style></defs><title>Tribo Logo</title><path class="cls-1" d="M313.93,69.58a42.33,42.33,0,0,0-8.76-14.38A39.31,39.31,0,0,0,291.7,46a44,44,0,0,0-17.28-3.31A43.48,43.48,0,0,0,257.32,46a40.16,40.16,0,0,0-13.56,9.25,40.73,40.73,0,0,0-7.1,10.22A38.72,38.72,0,0,0,231,55.54,32.17,32.17,0,0,0,219,46.36a39.19,39.19,0,0,0-16.36-3.22,44.32,44.32,0,0,0-9.59,1,46.17,46.17,0,0,0-8.59,2.81V3.71a93.64,93.64,0,0,1-24.63,9.5V129.09c2.2.66,4.74,1.3,7.6,1.9s5.87,1.13,9,1.57,6.34.8,9.59,1.07,6.36.42,9.34.42a53.36,53.36,0,0,0,19.17-3.23,37.68,37.68,0,0,0,21.67-20.23,41.52,41.52,0,0,0,7.26,11A38.81,38.81,0,0,0,257,130.91a44.53,44.53,0,0,0,17.43,3.31,45,45,0,0,0,17.6-3.31,38.81,38.81,0,0,0,13.48-9.34A40.75,40.75,0,0,0,314.09,107a56.31,56.31,0,0,0,3-18.76A53.25,53.25,0,0,0,313.93,69.58ZM210.45,106.11q-5.13,6.94-15.21,7c-2.2,0-4.24-.09-6.11-.25s-3.42-.36-4.63-.58V67.43a21.35,21.35,0,0,1,6-2.48,29.07,29.07,0,0,1,7.52-1q17.52,0,17.52,23.79Q215.57,99.18,210.45,106.11Zm76.95.25a14.76,14.76,0,0,1-13,6.7,15,15,0,0,1-13.06-6.7q-4.64-6.69-4.62-18.1t4.62-17.93a15.09,15.09,0,0,1,13.06-6.53q8.43,0,13,6.53t4.54,17.93Q291.94,99.66,287.4,106.36Z"/><path class="cls-1" d="M156.28,29.06c0,4.32-1.4,7.71-4.19,10.2a15,15,0,0,1-19.75,0c-2.79-2.49-4.19-5.88-4.19-10.2s1.4-7.72,4.19-10.2a15,15,0,0,1,19.75,0Q156.27,22.58,156.28,29.06Z"/><path class="cls-1" d="M141,50.39c-4.14,0-13.9-4-13.9-4a26.88,26.88,0,0,0-4.79-1.4c-1.87-.39-3.75-.72-5.62-1s-3.75-.49-5.62-.66-3.47-.24-4.79-.24a89.89,89.89,0,0,0-20.09,2.07,146.61,146.61,0,0,0-15.61,4.37V104.9c-4.82,2.4-11.51,5.35-11.51,5.35a41.67,41.67,0,0,1-7.68,2.06,46.7,46.7,0,0,1-8.18.75q-8.28,0-11-4.64T29.49,96V65.33a38.41,38.41,0,0,1,4.42-.79,45.45,45.45,0,0,1,5.54-.41A47.65,47.65,0,0,1,49,65c3,.61,5.57,1.18,7.77,1.74l4.13-20.34A26.88,26.88,0,0,0,56.14,45c-1.87-.39-3.75-.72-5.62-1s-3.75-.49-5.62-.66-3.47-.24-4.79-.24a102.64,102.64,0,0,0-10.62.52V10.57A98,98,0,0,1,4.86,15.42V96.36a69.57,69.57,0,0,0,1.57,15.37A28.26,28.26,0,0,0,12,123.55a26.14,26.14,0,0,0,10.58,7.6q6.62,2.73,16.7,2.73a57.92,57.92,0,0,0,13.39-1.32,69.12,69.12,0,0,0,9.63-3h0a31.06,31.06,0,0,0,8.31-4.26v6.63H95.2V65.45a33.23,33.23,0,0,1,4.88-.91,45.45,45.45,0,0,1,5.54-.41,47.65,47.65,0,0,1,9.58.91c1.44.29,2.79.58,4,.86s3,.8,4.6,1.29l6.05-14.84V131.9h24.63v-86A21.66,21.66,0,0,1,141,50.39Z"/></svg></a></div>
				</div>
			</footer>		
			<?php wp_footer(); ?>
		</div><!-- #page -->
	</body>
</html>

<script>
const swiper = new Swiper('.client-logos-slider', {
  slidesPerView: 6,
  navigation: {
    nextEl: '.slider-next',
    prevEl: '.slider-prev',
  },
  loop: true,
  spaceBetween: 20,
});
</script>