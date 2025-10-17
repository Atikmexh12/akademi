<?php
/*
Template Name: About Page
*/
get_header();
?>

<div id="content" class="site-content">
    <main id="main" class="site-main">
        <div class="container content-with-sidebar">

            <div class="main-content">

                <section class="about-hero">
                    <h1>About Us</h1>
                    <p>Welcome to our tech corner — where innovation meets explanation.</p>
                </section>

                <section class="about-intro">
                    <h2>Who We Are</h2>
                    <p>We are a team of developers, engineers, and tech enthusiasts who love to write about the fast-moving world of technology. From in-depth tutorials and product reviews to AI breakthroughs and coding best practices, we bring clarity to complexity.</p>
                </section>

                <section class="about-mission">
                    <h2>Our Mission</h2>
                    <p>Our goal is simple: to empower curious minds and passionate techies by delivering accurate, useful, and accessible content. Whether you're a seasoned developer or just getting started, we aim to be your go-to resource for tech knowledge.</p>
                </section>

                <section class="about-what-we-cover">
                    <h2>What We Cover</h2>
                    <ul>
                        <li>✅ Programming tutorials and tips</li>
                        <li>✅ Software and app reviews</li>
                        <li>✅ AI, machine learning, and data science insights</li>
                        <li>✅ Web development, DevOps, and cloud computing</li>
                        <li>✅ Trends in tech and industry news</li>
                    </ul>
                </section>

                <section class="about-contact">
                    <h2>Want to Connect?</h2>
                    <p>We love hearing from our readers! Reach out to us via our <a href="/contact">Contact page</a> or follow us on social media to stay updated.</p>
                </section>

            </div>

            <?php get_sidebar('blog'); ?> <!-- Sidebar i blogut -->

        </div>
    </main>
</div>

<?php get_footer(); ?>
