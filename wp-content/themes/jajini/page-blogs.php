<?php
/**
 * Template Name: Blogs Archive
 */

include get_template_directory() . '/header.php';
?>

<style>
.page-title-section {
    padding: 60px 0 !important;
    background-color: rgb(244, 244, 244) !important;
    background-image: none !important;
    min-height: auto !important;
    height: auto !important;
    display: block !important;
    margin-bottom: 40px !important;
}

.page-title-section::before {
    display: none !important;
}

.page-title-section .title-block {
    text-align: center !important;
    max-width: 100% !important;
    padding-left: 0 !important;
    margin: 0 auto !important;
}

.page-title-section .title-block h1 {
    font-family: 'Cormorant Garamond', serif !important;
    font-size: 44px !important;
    line-height: 1.2 !important;
    color: #000000 !important;
    font-weight: 700 !important;
    margin: 0 !important;
    text-align: center !important;
}

.blog-card,
.blog-card *:not(i),
.blog-card-title,
.blog-card-title a,
.blog-card-title h2,
.blog-card-title h3,
.blog-card-title h4,
.blog-card-excerpt,
.blog-card-description,
.blog-card-meta,
.blog-card-meta span,
.blog-card p,
.blog-card span,
.blog-card a,
.blog-card-readmore,
.blog-card-read-badge,
.pagination,
.pagination *:not(i),
.pagination a,
.pagination span {
    font-family: 'Manrope', sans-serif !important;
}

/* Ensure FontAwesome icons render correctly and are not overridden by wildcard font styles */
.blog-card i,
.blog-card-meta i,
.blog-card-read-badge i,
.blog-card-readmore i,
.pagination i,
i.fas, i.far, i.fab, i.fa, i[class*="fa-"] {
    font-family: 'Font Awesome 6 Free' !important;
    font-style: normal !important;
    font-variant: normal !important;
    text-rendering: auto !important;
    line-height: 1 !important;
}

i.far, i.fa-regular, .far {
    font-weight: 400 !important;
}

i.fas, i.fa-solid, .fas {
    font-weight: 900 !important;
}

i.fab, i.fa-brands, .fab {
    font-family: 'Font Awesome 6 Brands' !important;
    font-weight: 400 !important;
}


/* Card layout grid */
.blog-grid-container {
    max-width: 1200px !important;
    margin: 0 auto !important;
}

.blog-card {
    background: #ffffff;
    border: 1px solid #eef1f4;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    transition: all 0.3s ease;
    margin-bottom: 30px;
    width: 100%;
    max-width: 370px;
    margin-left: auto;
    margin-right: auto;
    display: flex;
    flex-direction: column;
}

.blog-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
}

.blog-card-image-link {
    display: block;
    width: 100%;
    height: 210px;
    overflow: hidden;
    position: relative;
}

.blog-card-image-link img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.blog-card:hover .blog-card-image-link img {
    transform: scale(1.05);
}

.blog-card-read-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    color: #ffffff;
    font-family: 'Manrope', sans-serif !important;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.04em;
    padding: 4px 10px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    z-index: 2;
    pointer-events: none;
}

.blog-card-read-badge i {
    color: #f8c8dc;
    font-size: 10px;
}

.blog-card-body {
    padding: 22px 22px 20px 22px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.blog-card-title {
    font-family: 'Manrope', sans-serif !important;
    font-size: 19px;
    font-weight: 700;
    line-height: 1.4;
    margin-top: 0;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 53px;
}

.blog-card-title a {
    color: #000000;
    text-decoration: none;
    transition: color 0.25s ease;
    font-family: 'Manrope', sans-serif !important;
}

.blog-card-title a:hover {
    color: rgb(192, 86, 109);
}

.blog-card-meta {
    font-family: 'Manrope', sans-serif !important;
    font-size: 12px;
    color: #888888;
    margin-bottom: 12px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.blog-card-meta i {
    color: rgb(192, 86, 109);
    margin-right: 4px;
}

/* ── Blog Card Author Link ── */
.blog-card-author-link {
    color: inherit !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
    display: inline-flex;
    align-items: center;
}

.blog-card-author-link:hover,
.blog-card-author-link:focus {
    color: rgb(192, 86, 109) !important;
    text-decoration: none !important;
}

.blog-card-author-link:hover i {
    color: rgb(176, 96, 128) !important;
}

.blog-card-description {
    font-family: 'Manrope', sans-serif !important;
    font-size: 13.5px;
    line-height: 1.6;
    color: #666666;
    margin-bottom: 18px;
    flex-grow: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.blog-card-readmore {
    font-family: 'Manrope', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    color: rgb(192, 86, 109) !important;
    text-transform: uppercase !important;
    text-decoration: none !important;
    letter-spacing: 0.05em !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: all 0.25s ease !important;
    margin-top: auto !important;
}

.blog-card-readmore .arrow-icon,
.blog-card-readmore i {
    font-size: 9px !important;
    color: rgb(192, 86, 109) !important;
    line-height: 1 !important;
    transition: transform 0.25s ease !important;
    display: inline-block !important;
}

.blog-card-readmore:hover {
    color: #000000 !important;
}

.blog-card-readmore:hover .arrow-icon,
.blog-card-readmore:hover i {
    color: #000000 !important;
    transform: translateX(4px) !important;
}

/* ── Breadcrumb Navigation ── */
.pageTitle {
    margin-top: 0 !important;
    padding-top: 62px !important;
    padding-bottom: 15px !important;
    background-color: #ffffff !important;
}

@media (max-width: 991.98px) {
    .pageTitle {
        padding-top: 55px !important;
        padding-bottom: 15px !important;
    }
}

.pageTitle,
.pageTitle *,
.pageTitle .breadcrumb-item {
    font-family: 'Manrope', sans-serif !important;
}

.pageTitle .breadcrumb {
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    display: flex !important;
    align-items: center !important;
    list-style: none !important;
}

.pageTitle .breadcrumb-item {
    font-size: 14px !important;
    color: #444444 !important;
}

.pageTitle .breadcrumb-item a {
    color: #444444 !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
}

.pageTitle .breadcrumb-item a:hover {
    color: rgb(176, 96, 128) !important;
}

.pageTitle .breadcrumb-item.active {
    color: rgb(176, 96, 128) !important;
    font-weight: 500 !important;
}

.pageTitle .breadcrumb-item + .breadcrumb-item::before {
    content: "/" !important;
    padding: 0 8px !important;
    color: #888888 !important;
}
</style>

<main>
    <nav class="pageTitle" aria-label="breadcrumb">
        <div class="custom-container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Blogs</li>
            </ol>
        </div>
    </nav>

    <section class="container-fluid page-title-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="title-block">
                        <h1>Blogs</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid mainContent pt-0 pb-5">
    <div class="container blog-grid-container">
        <div class="row animate-grid">
            <?php
            $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
            $args = array(
                'post_type'      => 'blog',
                'posts_per_page' => 9,
                'paged'          => $paged,
                'orderby'        => 'date',
                'order'          => 'DESC'
            );
            $query = new WP_Query( $args );

            if ( $query->have_posts() ) :
                while ( $query->have_posts() ) : $query->the_post();
                    if ( strtolower( trim( get_the_title() ) ) === 'hello world!' || strtolower( trim( get_the_title() ) ) === 'hello world' || get_post_field( 'post_name', get_the_ID() ) === 'hello-world' ) {
                        continue;
                    }
                    
                    // Card title
                    $card_title = get_post_meta( get_the_ID(), '_blog_card_title', true );
                    if ( empty( $card_title ) ) {
                        $card_title = get_the_title();
                    }

                    // Card date
                    $card_date = get_post_meta( get_the_ID(), '_blog_card_date', true );
                    if ( empty( $card_date ) ) {
                        $card_date = get_the_date();
                    }

                    // Card author
                    $card_author = get_post_meta( get_the_ID(), '_blog_card_author', true );
                    if ( empty( $card_author ) ) {
                        $card_author = get_the_author();
                    }

                    // Card author link
                    $card_author_url = '';
                    $card_doc_id     = (int) get_post_meta( get_the_ID(), '_blog_doctor_id', true );
                    if ( $card_doc_id && function_exists( 'jajini_get_doctor_data' ) ) {
                        $card_doc = jajini_get_doctor_data( $card_doc_id );
                        if ( ! empty( $card_doc['profile_url'] ) ) {
                            $card_author_url = $card_doc['profile_url'];
                        }
                    }
                    if ( empty( $card_author_url ) ) {
                        $custom_profile_url = get_post_meta( get_the_ID(), '_blog_doc_profile_url', true );
                        if ( ! empty( $custom_profile_url ) ) {
                            $card_author_url = $custom_profile_url;
                        }
                    }
                    if ( empty( $card_author_url ) && function_exists( 'jajini_get_doctor_data' ) ) {
                        $card_doc = jajini_get_doctor_data();
                        if ( ! empty( $card_doc['profile_url'] ) ) {
                            $card_author_url = $card_doc['profile_url'];
                        }
                    }
                    if ( empty( $card_author_url ) || untrailingslashit( $card_author_url ) === untrailingslashit( home_url( '/about' ) ) ) {
                        $card_author_url = home_url( '/about/jajini-susan-varghese/' );
                    }

                    // Card read time
                    $card_read_time = get_post_meta( get_the_ID(), '_blog_card_read_time', true );
                    if ( empty( $card_read_time ) ) {
                        $content = get_post_field( 'post_content', get_the_ID() );
                        $word_count = str_word_count( strip_tags( $content ) );
                        $card_read_time = ceil( $word_count / 200 );
                        if ( $card_read_time < 1 ) {
                            $card_read_time = 1;
                        }
                    }

                    // Card image
                    $card_image = get_post_meta( get_the_ID(), '_blog_card_image', true );
                    if ( empty( $card_image ) ) {
                        $card_image = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
                        $ext_url = get_post_meta( get_the_ID(), '_thumbnail_ext_url', true );
                        if ( ! $card_image && ! empty( $ext_url ) ) {
                            $card_image = $ext_url;
                        }
                    }
                    if ( empty( $card_image ) ) {
                        $card_image = get_template_directory_uri() . '/images/conditions/dense-breasts.webp';
                    }
                    ?>
                    <div class="col-12 col-md-6 col-lg-4 d-flex align-items-stretch" data-aos="fade-up">
                        <article class="blog-card">
                            <a href="<?php the_permalink(); ?>" class="blog-card-image-link">
                                <img src="<?php echo esc_url( $card_image ); ?>" alt="<?php echo esc_attr( $card_title ); ?>" loading="lazy" />
                                <span class="blog-card-read-badge">
                                    <i class="far fa-clock"></i>
                                    <?php echo esc_html( $card_read_time ); ?> min read
                                </span>
                            </a>
                            <div class="blog-card-body">
                                <h3 class="blog-card-title">
                                    <a href="<?php the_permalink(); ?>"><?php echo esc_html( $card_title ); ?></a>
                                </h3>
                                
                                <div class="blog-card-meta" style="justify-content: space-between;">
                                    <span><a href="<?php echo esc_url( $card_author_url ); ?>" class="blog-card-author-link"><i class="far fa-user"></i> By <?php echo esc_html( $card_author ); ?></a></span>
                                    <span style="margin-left: auto;"><i class="far fa-calendar-alt"></i> <?php echo esc_html( $card_date ); ?></span>
                                </div>

                                <div class="blog-card-description">
                                    <?php 
                                    if ( has_excerpt() ) {
                                        echo esc_html( wp_strip_all_tags( get_the_excerpt() ) );
                                    } else {
                                        // Use custom description field or post body excerpt
                                        $desc = get_post_meta( get_the_ID(), '_blog_main_description', true );
                                        if ( empty( $desc ) ) {
                                            $desc = get_the_content();
                                        }
                                        echo esc_html( wp_trim_words( $desc, 20, '...' ) );
                                    }
                                    ?>
                                </div>
                                
                                <a href="<?php the_permalink(); ?>" class="blog-card-readmore">
                                    Read More <span class="arrow-icon">&#9654;</span>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php 
                endwhile;
                ?>
                <div class="col-12 text-center mt-4">
                    <?php 
                    echo paginate_links( array(
                        'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                        'format'       => '?paged=%#%',
                        'current'      => max( 1, get_query_var( 'paged' ) ),
                        'total'        => $query->max_num_pages,
                        'prev_text'    => '<i class="fas fa-caret-left me-2"></i> Prev',
                        'next_text'    => 'Next <i class="fas fa-caret-right ms-2"></i>',
                        'type'         => 'list',
                        'class'        => 'pagination justify-content-center'
                    ) );
                    ?>
                </div>
                <?php
                wp_reset_postdata();
            else :
                ?>
                <div class="col-12 text-center py-5">
                    <h3>No blogs published yet.</h3>
                    <p>Please check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
include get_template_directory() . '/footer.php';
