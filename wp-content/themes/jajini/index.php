<?php
/**
 * index.php — Fallback Template
 *
 * WordPress requires this file to exist. It acts as the catch-all
 * template when no more-specific template (front-page.php, page.php,
 * single.php, archive.php, etc.) is found in the theme.
 *
 * Template hierarchy reference:
 * https://developer.wordpress.org/themes/basics/template-hierarchy/
 */

get_header(); ?>

<main id="site-main" class="site-main" role="main">
    <div class="container py-5">

        <?php if ( is_home() && ! is_front_page() ) : ?>
            <!-- Blog index heading (when Blog page is set in Settings → Reading) -->
            <header class="page-header mb-5">
                <h1 class="page-title"><?php single_post_title(); ?></h1>
            </header>
        <?php endif; ?>

        <?php if ( have_posts() ) : ?>

            <div class="row g-4">
                <?php while ( have_posts() ) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'col-12 col-md-6 col-lg-4' ); ?>>
                        <div class="card h-100 border-0 shadow-sm">

                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" class="d-block overflow-hidden" style="border-radius: 0.5rem 0.5rem 0 0;">
                                    <?php the_post_thumbnail( 'jajini-card', [ 'class' => 'card-img-top w-100', 'style' => 'object-fit:cover;height:220px;' ] ); ?>
                                </a>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column p-4">

                                <!-- Category label -->
                                <?php
                                $cats = get_the_category();
                                if ( $cats ) :
                                ?>
                                    <span class="text-uppercase fw-semibold mb-2" style="font-size:11px;letter-spacing:0.1em;color:#b06080;">
                                        <?php echo esc_html( $cats[0]->name ); ?>
                                    </span>
                                <?php endif; ?>

                                <!-- Post title -->
                                <h2 class="h5 fw-bold mb-2">
                                    <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark stretched-link">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

                                <!-- Meta: date + author -->
                                <p class="text-muted mb-3" style="font-size:12px;">
                                    <?php echo get_the_date(); ?> &middot; <?php the_author(); ?>
                                </p>

                                <!-- Excerpt -->
                                <p class="card-text text-muted flex-grow-1" style="font-size:15px;">
                                    <?php echo jajini_truncate( get_the_excerpt(), 20 ); ?>
                                </p>

                            </div><!-- .card-body -->
                        </div><!-- .card -->
                    </article>

                <?php endwhile; ?>
            </div><!-- .row -->

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                <?php
                the_posts_pagination( [
                    'mid_size'  => 2,
                    'prev_text' => '&laquo; ' . __( 'Previous', 'jajini' ),
                    'next_text' => __( 'Next', 'jajini' ) . ' &raquo;',
                ] );
                ?>
            </div>

        <?php else : ?>

            <!-- No posts found -->
            <div class="text-center py-5">
                <h2 class="mb-3"><?php esc_html_e( 'Nothing found', 'jajini' ); ?></h2>
                <p class="text-muted mb-4">
                    <?php esc_html_e( 'It looks like nothing was found at this location.', 'jajini' ); ?>
                </p>
                <?php get_search_form(); ?>
            </div>

        <?php endif; ?>

    </div><!-- .container -->
</main>

<?php get_footer(); ?>