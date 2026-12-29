<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Canyon
 */

//use alt header
$body_classes = '';

if(get_field('plain_header')):
    $body_classes .= 'plain-header';
endif;

// Hamburger and menu overlay. Only an explicit "off" hides them, so the menu
// stays put on a site where the field has not been set up or saved yet.
$show_main_menu = false !== get_field('show_main_menu', 'option');

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Tag Manager. The gtm.js event starts the container's page view triggers. -->
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
    </script>
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-NB998NP9"></script>
    <!-- End Google Tag Manager -->

    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="icon" type="image/png" href="<?php echo esc_url( get_template_directory_uri() . '/static/favicon.png' ); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://portal.canyonclimbing.com.au">

    <?php wp_head(); ?>

</head>

<body <?php body_class($body_classes); ?>>
    <div id="page" class="site">
        <header id="masthead" class="site-header">

            <nav class="header-nav" aria-label="<?php esc_attr_e( 'Header', 'canyon' ); ?>">
                <div class="container">
                    <div class="justify-content-end align-items-center flex-row d-flex position-relative">
                        <?php $header_button = get_field('header_button', 'option'); ?>
                        <?php if ( $header_button && ! empty( $header_button['url'] ) && ! empty( $header_button['title'] ) ) : ?>
                        <a href="<?= esc_url( $header_button['url'] ); ?>" class="header-nav__apply d-none d-md-block btn--inverse btn--no-arr btn--short"<?= $header_button['target'] ? ' target="' . esc_attr( $header_button['target'] ) . '" rel="noopener"' : ''; ?>><?= esc_html( $header_button['title'] ); ?></a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"
                            class="header-nav__logo col-md-4 col-6 text-center">
                            <img src="<?= get_stylesheet_directory_uri(); ?>/static/logos/Canyon_Logo_Colour.svg"
                                alt="Canyon Logo">
                        </a>
                        <div class="header-nav__right col-md-4 col-6">
                            <div class="header-nav__icons">

                                <?php
                                $header_icons = get_field('header_icons', 'option');
                                if ( ! empty( $header_icons['show'] ) && is_array( $header_icons['icons'] ?? null ) ) :
                                    foreach ( $header_icons['icons'] as $row ) :
                                        $icon_link = $row['link'] ?? null;
                                        $icon_id   = $row['icon'] ?? 0;
                                        if ( empty( $icon_link['url'] ) || ! $icon_id ) continue;
                                        $icon_file = get_attached_file( $icon_id );
                                ?>
                                <a href="<?= esc_url( $icon_link['url'] ); ?>" aria-label="<?= esc_attr( $icon_link['title'] ); ?>"<?= $icon_link['target'] ? ' target="' . esc_attr( $icon_link['target'] ) . '" rel="noopener"' : ''; ?>>
                                    <?php if ( 'image/svg+xml' === get_post_mime_type( $icon_id ) && $icon_file && is_readable( $icon_file ) ) : ?>
                                        <?= preg_replace( '/^.*?(?=<svg)/is', '', file_get_contents( $icon_file ) ); ?>
                                    <?php else : ?>
                                        <?= wp_get_attachment_image( $icon_id, 'thumbnail', false, array( 'alt' => '' ) ); ?>
                                    <?php endif; ?>
                                </a>
                                <?php endforeach; endif; ?>

                                <?php if ( $show_main_menu ) : ?>
                                <button data-toggle-main-menu class="btn btn--basic header-nav__hamburger"
                                    aria-expanded="false" aria-controls="main-menu-panel">
                                    <span class="header-nav__hamburger-label">Menu</span>
                                    <img src="<?= get_template_directory_uri() . '/static/hamburger.svg'; ?>" alt="">
                                </button>
                                <?php endif; ?>

                            </div>
                            <?php $header_menu = get_field('show_header_menu', 'option') ? get_field('header_menu', 'option') : array(); ?>
                            <?php if ( is_array( $header_menu ) && $header_menu ) : ?>
                            <ul class="header-nav__menu">
                                <?php foreach ( $header_menu as $row ) :
                                    $link = $row['link'] ?? null;
                                    if ( empty( $link['url'] ) || empty( $link['title'] ) ) continue;
                                ?>
                                <li><a href="<?= esc_url( $link['url'] ); ?>"<?= $link['target'] ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"' : ''; ?>><?= esc_html( $link['title'] ); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </nav>            
            
            <?php if ( $show_main_menu ) get_template_part('template-parts/components/comp', 'main-menu'); ?>

        </header><!-- #masthead -->

        <div id="content" class="site-content">

            <?php get_template_part('template-parts/components/comp', 'page-header'); ?>