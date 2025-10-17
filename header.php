<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">

    <!-- ====== HEADER START ====== -->
    <header class="site-header">

        <!-- Top Bar -->
        <section class="top-bar">
            <div class="container">
                <div class="logo">
                    <?php 
                    // Shfaq logon nëse ekziston, përndryshe tregon emrin e faqes
                    if ( has_custom_logo() ) {
                        the_custom_logo();
                    } else { ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <span><?php bloginfo( 'name' ); ?></span>
                        </a>
                    <?php } ?>
                </div>

                <!-- Search Box -->
                <div class="searchbox">
                    <?php get_search_form(); ?>
                </div>
            </div>
        </section>

        <!-- Menu Area (mos shfaq për faqen landing-page) -->
        <?php if ( ! is_page( 'landing-page' ) ) : ?>
            <section class="menu-area">
                <div class="container">
                    <nav class="main-menu">
                        <button class="check-button" aria-label="Toggle Menu">
                            <div class="menu-icon">
                                <div class="bar1"></div>
                                <div class="bar2"></div>
                                <div class="bar3"></div>
                            </div>
                        </button>

                        <?php
                        // Shfaq menunë kryesore të regjistruar në functions.php
                        wp_nav_menu( array(
                            'theme_location' => 'wp_devs_main_menu',
                            'depth'          => 2,
                            'container'      => false,
                            'menu_class'     => 'nav-menu',
                        ) );
                        ?>
                    </nav>
                </div>
            </section>
        <?php endif; ?>
    </header>
    <!-- ====== HEADER END ====== -->
