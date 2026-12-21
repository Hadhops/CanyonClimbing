<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Canyon
 */

$footerlinks = get_field('footer_links', 'options');

// Only an explicit "off" hides the menu, as with Show Main Menu in header.php
$show_footer_menu = false !== get_field('show_footer_menu', 'option');

?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="container">
			<div class="row justify-content-between site-footer__top">
				<div class="col-lg-3 col-md-6 col-12 site-footer__brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img class="site-footer__logo" src="<?= get_stylesheet_directory_uri(); ?>/static/logos/Canyon_Logo_Colour.svg" alt="Canyon Logo"></a>
					<?php get_template_part('template-parts/components/comp', 'social-icons'); ?>
				</div>
				<?php if ( $show_footer_menu ) : ?>
				<nav class="col-lg-6 col-md-6 col-12 site-footer__nav" aria-label="<?php esc_attr_e( 'Footer', 'canyon' ); ?>">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'fallback_cb'    => false,
						'depth'          => 1,
						'container'      => '',
						'menu_class'     => 'site-footer__menu',
					) );
					?>
				</nav>
				<?php endif; ?>
				<div class="col-lg-3 col-md-6 col-12 site-footer__contact">
					<?php the_field('footer_contact', 'options'); ?>
					<?= canyon_opening_hours_html( array( 'label' => 'Open hours', 'note' => false ) ); ?>
				</div>
			</div>
			<?php if ( $acknowledgement = get_field('footer_acknowledgement', 'options') ) : ?>
			<div class="row site-footer__acknowledgement">
				<div class="col-12"><p class="h4"><?= $acknowledgement; ?></p></div>
			</div>
			<?php endif; ?>
			<div class="row site-footer__bottom">
				<div class="col-12">
					<ul class="site-footer__list">
						<?php if ( $privacy_link = get_the_privacy_policy_link() ) : ?>
						<li><?= $privacy_link; ?></li>
						<?php endif; ?>
						<?php if ( $footerlinks ) : ?>
						<li><?= $footerlinks; ?></li>
						<?php endif; ?>
						<li>&copy; Copyright <?= date('Y'); ?></li>
					</ul>
				</div>
			</div>
		</div>

	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
