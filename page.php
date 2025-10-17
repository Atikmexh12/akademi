<?php get_header(); ?>

<div id="content" class="site-content">
    <div id="primary" class="content-area">
        <main id="main" class="site-main">
            <div class="container content-with-sidebar">

                <div class="page-item main-content">
                    <?php 
                        while ( have_posts() ) : the_post();
                            get_template_part( 'parts/content', 'page' );

                            if ( comments_open() || get_comments_number() ) {
                                comments_template();
                            }
                        endwhile;
                    ?>                                
                </div>

                <?php get_sidebar('blog'); ?> <!-- Sidebar i blogut -->

            </div>
        </main>
    </div>
</div>

<?php get_footer(); ?>
