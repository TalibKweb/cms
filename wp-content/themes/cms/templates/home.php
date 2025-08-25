<?php

/**
 * Template Name: Home Page Temp
 */
get_header();
?>



<!-- New Main Hero-Section -->
<section>
    <div class="swiper banner-swiper">
        <div class="swiper-wrapper">

            <?php if (have_rows('spotlight_slides')): ?>
                <?php while (have_rows('spotlight_slides')): the_row(); ?>
                    <?php
                    $spotlight_image   = get_sub_field('spotlight_image');
                    $spotlight_video   = get_sub_field('spotlight_video');
                    ?>

                    <div class="swiper-slide hero-banner-slide homepage-banner">
                        <div class="banner-text-content mx-auto">

                            <?php if (get_sub_field('spotlight_title')):  ?>
                                <h3 class="text-white text-center fw-semibold">
                                    <?php echo the_sub_field('spotlight_title'); ?>
                                </h3>
                            <?php endif; ?>

                            <?php if (get_sub_field('spotlight_desc')):  ?>
                                <p class="text-white text-center fw-regular">
                                    <?php echo the_sub_field('spotlight_desc'); ?>
                                </p>
                            <?php endif; ?>

                            <a href="<?php echo the_sub_field('spotlight_explore_url'); ?>" class="border-btn text-center "><?php echo the_sub_field('spotlight_explore_txt'); ?></a>

                        </div>

                        <?php
                        // Media condition: video > image
                        if ($spotlight_video) {
                            if (is_string($spotlight_video)) {
                                echo wp_oembed_get($spotlight_video);
                            } elseif (is_array($spotlight_video) && isset($spotlight_video['url'])) {
                                echo '<video class="hero-video" autoplay muted loop playsinline> <source src="' . esc_url($spotlight_video['url']) . '" type="video/mp4"> </video>';
                            }
                        } elseif ($spotlight_image) {
                            echo wp_get_attachment_image($spotlight_image['ID'], 'full');
                        }
                        ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="swiper-slide hero-banner-slide">
                    <h3 class="text-white text-center fw-semibold">No Slides Found!</h3>
                </div>
            <?php endif; ?>

        </div>

        <!-- Swiper pagination -->
        <div class="swiper-pagination custom-pagination"></div>
    </div>
</section>



<!-- Expertise-Section -->
<section class="py-lg-4 expertise-section">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-6">
                <div class="left-content">

                    <?php if (get_field('cms_exp_title')):  ?>
                        <h2 class="text-red header-text"><?php echo the_field('cms_exp_title'); ?></h2>
                    <?php endif; ?>

                    <?php if (get_field('cms_exp_desc')):  ?>
                        <p class="text-black mt-1 subheader-text"><?php echo the_field('cms_exp_desc'); ?></p>
                    <?php endif; ?>

                    <a href="<?php echo get_field('cms_exp_read_more_url') ?>" class="cta-btn btn1 text-red text-uppercase text-decoration-none d-flex align-items-center gap-2 mt-5 yearbox fw-semibold w-25">
                        <span><?php echo get_field('cms_exp_read_more_btn') ?></span>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Red_Right_Arrow.svg" class="arrow-icon" />
                    </a>

                </div>
            </div>

            <div class="col-lg-5 ms-auto align-items-center position-relative">
                <div
                    class="d-flex flex-column justify-content-end align-items-end align-items-center align-items-xl-end yearbox">
                    <div class="d-flex flex-column align-items-center">

                        <img src="<?php echo get_field('fifty_plus_image')['url']; ?>" class="years_logo" />

                        <?php if (get_field('fifty_plus_text')):  ?>
                            <p class="text-black subheader-text fw-medium mb-0"><?php echo the_field('fifty_plus_text'); ?></p>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

        </div>

    </div>
</section>



<!-- What-we-do-section -->
<section class="about-section py-lg-3">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 case-study-header-section ">
            <div>

                <?php if (get_field('what_we_do_title')):  ?>
                    <h3 class="fw-medium header-text text-white mb-1"><?php echo the_field('what_we_do_title'); ?></h3>
                <?php endif; ?>

                <?php if (get_field('what_we_do_desc')):  ?>
                    <p class="text-white subheader-text mb-0 mt-2"><?php echo the_field('what_we_do_desc'); ?></p>
                <?php endif; ?>

            </div>

            <a href="<?php echo get_field('what_we_do_view_all_url') ?>" class="cta-btn text-black text-uppercase text-decoration-none d-flex align-items-center gap-2">
                <span class="arrow-text text-white fw-semibold"><?php echo get_field('what_we_do_view_all_text') ?></span>
                <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon" />
            </a>

        </div>

        <div class="swiper about-section-swiper mt-5">
            <div class="swiper-wrapper">

                <?php
                $sectors_posts_arr = [
                    'post_type' => 'what_we_do',
                    'posts_per_page' => -1,
                    'order_by' => 'date',
                    'order' =>  'ASC'
                ];

                $sectors_fetch_query = new WP_Query($sectors_posts_arr);

                if ($sectors_fetch_query->have_posts()):
                    while ($sectors_fetch_query->have_posts()): $sectors_fetch_query->the_post();

                ?>
                        <div class="swiper-slide about-section-slider">
                            <div class="col-lg-12 work-card">
                                <div class="card bg-transparent text-white border-0">
                                    <img src="<?php echo the_post_thumbnail_url() ?>" class="card-img">
                                    <div class="overlay-card"></div>
                                    <div class="card-text-box">
                                        <div class="d-flex flex-column align-items-center">
                                            <h5 class="fw-semibold"><?php echo the_title() ?></h5>
                                            <a href="<?php echo get_permalink() ?>" class="border-btn">Explore More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php
                    endwhile;
                    wp_reset_postdata(); // very important to reset!
                else:
                    ?>
                    <h4 style="color: white;">No Slides Found!</h4>

                <?php
                endif;
                ?>

            </div>
            <div class="d-flex justify-content-between about-section-scroller">
                <div class="col-lg-10 col-9 position-relative">
                    <div class="swiper-scrollbar"></div>
                </div>
                <div class="col-auto case-study-swiper-bottom-right gap-2 mt-5">
                    <div class="swiper-button-prev circle-arrow-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_White_Left_Arrow.svg" class="slider_arrow_icons" />
                    </div>
                    <div class="swiper-button-next circle-arrow-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_White_Right_Arrow.svg" class="slider_arrow_icons" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Who-We-Serve-Section -->
<section class="py-2 py-lg-5">
    <div class="container py-5">
        <div class="row justify-content-between align-items-center">

            <div class="col-md-5 mb-4 mb-md-0">
                <div id="serve-card" class="position-relative rounded overflow-hidden">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Corporate-Section-Image.png" id="serve-image" class="img-fluid rounded" alt="Corporate">

                    <div class="position-absolute bottom-0 start-0 text-white p-4 w-100 d-none d-md-block">
                        <h5 id="serve-title">Corporate</h5>
                        <p id="serve-description" class="mb-0 mt-1">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon mt-4" />
                    </div>
                </div>
                <div class="text-black mt-3 d-block d-md-none">
                    <h5 id="serve-title-mobile">Corporate</h5>
                    <p id="serve-description-mobile" class="mb-0">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                    </p>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon mt-3" />
                </div>
            </div>

            <div class="col-md-6 serve-section">

                <?php if (get_field('who_we_serve_title')):  ?>
                    <h4 class="text-red fw-semibold mb-2 header-text"><?php echo the_field('who_we_serve_title'); ?></h4>
                <?php endif; ?>

                <?php if (get_field('who_we_serve_desc')):  ?>
                    <p class="text-black mb-4 subheader-text"><?php echo the_field('who_we_serve_desc'); ?></p>
                <?php endif; ?>


                <div class="d-flex flex-wrap gap-2 mb-4 tab-buttons-container">
                    <div class="text-black tab-button gap-2" onclick="updateServe('Corporate',this)">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Corporate_Icon.svg" />
                        <p class="mb-0 mt-1">Corporate</p>
                    </div>
                    <div class="text-black tab-button gap-2" onclick="updateServe('Government',this)">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Government_Icon.svg" />
                        <p class="mb-0 mt-1">Government</p>
                    </div>
                    <div class="text-black tab-button gap-2" onclick="updateServe('Banks',this)">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Bank_Cards_Icon.svg" />
                        <p class="mb-0 mt-1">Banks</p>
                    </div>
                    <div class="text-black tab-button gap-2" onclick="updateServe('Industries',this)">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Industries_Icon.svg" />
                        <p class="mb-0 mt-1">Industries</p>
                    </div>
                    <div class="text-black tab-button gap-2" onclick="updateServe('Corporate',this)">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Corporate_Icon.svg" />
                        <p class="mb-0 mt-1">Corporate</p>
                    </div>
                </div>

                <a href="<?php echo get_field('who_we_serve_view_all_url'); ?>"
                    class="cta-btn btn text-black text-uppercase text-decoration-none d-flex align-items-center gap-2 mt-5">
                    <span class="arrow-text text-red fw-semibold"><?php echo get_field('who_we_serve_view_all_txt'); ?></span>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Red_Right_Arrow.svg" class="arrow-icon" />
                </a>

            </div>

        </div>
    </div>
</section>




<!-- New Who We Serve Section -->
<section class="py-lg-5">
    <div class="container py-5">
        <div class="row justify-content-between align-items-center">
            <div class="col-md-5 mb-4 mb-md-0">
                <div class="position-relative rounded overflow-hidden mainDiv" id="Corporate"
                    style="display: block;">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Corporate-Section-Image.png" class="img-fluid rounded" alt="Corporate">

                    <div class="position-absolute bottom-0 start-0 text-white p-4 w-100 d-none d-md-block">
                        <h5>Corporate</h5>
                        <p class="mb-0 mt-1">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                        </p>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon mt-4" />
                    </div>
                </div>

                <div class="position-relative rounded overflow-hidden mainDiv" id="Government">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Corporate-Section-Image.png" class="img-fluid rounded" alt="Corporate">

                    <div class="position-absolute bottom-0 start-0 text-white p-4 w-100 d-none d-md-block">
                        <h5>Government</h5>
                        <p class="mb-0 mt-1">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                        </p>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon mt-4" />
                    </div>
                </div>

                <div class="position-relative rounded overflow-hidden mainDiv" id="Banks">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Corporate-Section-Image.png" class="img-fluid rounded" alt="Corporate">

                    <div class="position-absolute bottom-0 start-0 text-white p-4 w-100 d-none d-md-block">
                        <h5>Banks</h5>
                        <p class="mb-0 mt-1">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                        </p>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon mt-4" />
                    </div>
                </div>

                <div class="position-relative rounded overflow-hidden mainDiv" id="Industries">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Corporate-Section-Image.png" class="img-fluid rounded" alt="Corporate">

                    <div class="position-absolute bottom-0 start-0 text-white p-4 w-100 d-none d-md-block">
                        <h5>Industries</h5>
                        <p class="mb-0 mt-1">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                        </p>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon mt-4" />
                    </div>
                </div>
            </div>

            <div class="col-md-6 serve-section">
                <h4 class="text-red fw-semibold mb-2 header-text">Who We Serve</h4>
                <p class="text-black mb-4 subheader-text">Serving Businesses, Entrepreneurs & Visionaries Alike</p>

                <div class="d-flex flex-wrap gap-2 mb-4 tab-buttons-container">
                    <div class="text-black tab-button gap-2 active" title="Corporate">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Corporate_Icon.svg" />
                        <p class="mb-0 mt-1">Corporate</p>
                    </div>
                    <div class="text-black tab-button gap-2" title="Government">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Government_Icon.svg" />
                        <p class="mb-0 mt-1">Government</p>
                    </div>
                    <div class="text-black tab-button gap-2" title="Banks">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Bank_Cards_Icon.svg" />
                        <p class="mb-0 mt-1">Banks</p>
                    </div>
                    <div class="text-black tab-button gap-2" title="Industries">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Industries_Icon.svg" />
                        <p class="mb-0 mt-1">Industries</p>
                    </div>
                    <div class="text-black tab-button gap-2" title="Corporate">
                        <img class="serve-tab-image" src="<?php echo get_template_directory_uri(); ?>/images/Corporate_Icon.svg" />
                        <p class="mb-0 mt-1">Corporate</p>
                    </div>
                </div>

                <a href="#"
                    class="cta-btn btn text-black text-uppercase text-decoration-none d-flex align-items-center gap-2 mt-5">
                    <span class="arrow-text text-red fw-semibold">View All</span>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Red_Right_Arrow.svg" class="arrow-icon" />
                </a>
            </div>
        </div>

    </div>
    </div>

</section>





<!-- Products & Platforms - Section -->
<section class="about-section py-0 py-lg-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 case-study-header-section ">
            <div>

                <?php if (get_field('prods_title')):  ?>
                    <h3 class="fw-medium text-white mb-1 header-text"><?php echo the_field('prods_title'); ?></h3>
                <?php endif; ?>

                <!-- <p class="text-white mb-0 mt-2 subheader-text">
                    Ideas that spark innovation and drive lasting transformation
                <p class="text-white mb-0 subheader-text">transformation</p>
                </p> -->

                <?php if (get_field('prods_desc')):  ?>
                    <p class="text-white mb-0 mt-2 subheader-text"><?php echo the_field('prods_desc'); ?> </p>
                <?php endif; ?>

            </div>

            <a href="<?php echo get_field('prods_title_view_all_url') ?>"
                class="cta-btn text-black text-uppercase text-decoration-none d-flex align-items-center gap-2">
                <span class="arrow-text text-white fw-semibold"><?php echo get_field('prods_title_view_all_txt') ?></span>
                <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow.svg" class="arrow-icon" />
            </a>

        </div>

        <div class="swiper products-swiper">
            <div class="swiper-wrapper  ">

                <?php
                $prods_platform_posts_arr = [
                    'post_type' => 'products_platforms',
                    'posts_per_page' => -1,
                    'order_by' => 'date',
                    'order' =>  'ASC'
                ];

                $prods_platform_fetch_query = new WP_Query($prods_platform_posts_arr);

                if ($prods_platform_fetch_query->have_posts()):
                    while ($prods_platform_fetch_query->have_posts()): $prods_platform_fetch_query->the_post();
                ?>
                        <div class="swiper-slide products-slide">
                            <a href="<?php echo get_permalink() ?>">

                                <div class="service-box h-100 rounded-4 position-relative" onclick="selectService(this)">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow_Black.svg" class="top-right-arrow"
                                        alt="Arrow" />
                                    <img src="<?php echo get_field('image_one')['url'] ?>" class="mb-3 icon-img" alt="<?php echo get_field('image_one')['alt'] ?>" />
                                    <img src="<?php echo get_field('image_two')['url'] ?>" class="mb-3 icon-black-img" alt="<?php echo get_field('image_one')['alt'] ?>"
                                        alt="Smart Energy" />
                                    <h5><?php echo the_title() ?></h5>
                                    <p><?php echo the_excerpt()  ?></p>
                                </div>
                            </a>
                        </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                else:
                    ?>
                    <h4 style="color: white;">No Slides Found!</h4>
                <?php
                endif;
                ?>

            </div>

            <div class="col-lg-3 position-relative products-scroller mx-auto mt-5">
                <div class="swiper-scrollbar"></div>
            </div>
        </div>

    </div>
</section>



<!-- Case-Study-Section -->
<section class="case-study">
    <div class="container">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-lg-4 case-study-header-section ">
            <div>

                <?php if (get_field('case_study_title')): ?>
                    <h3 class="fw-medium text-red mb-1 header-text"><?php echo the_field('case_study_title'); ?></h3>
                <?php endif; ?>

                <?php if (get_field('case_study_desc')): ?>
                    <p class="text-black mb-0 subheader-text"><?php echo the_field('case_study_desc'); ?></p>
                <?php endif; ?>

            </div>

            <a href="<?php echo get_field('case_study_view_all_url') ?>"
                class="cta-btn text-black text-uppercase text-decoration-none d-flex align-items-center gap-2">
                <span class="arrow-text fw-semibold"><?php echo get_field('case_study_view_all_txt') ?></span>
                <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Right_Arrow_Black.svg" class="arrow-icon" />
            </a>

        </div>

        <!-- Swiper Slider -->
        <div class="swiper case-study-swiper">
            <div class="swiper-wrapper">

                <?php
                $case_studies_posts_arr = [
                    'post_type' => 'case_studies',
                    'posts_per_page' => -1,
                    'order_by' => 'date',
                    'order' =>  'ASC'
                ];

                $case_studies_fetch_query = new WP_Query($case_studies_posts_arr);

                if ($case_studies_fetch_query->have_posts()):
                    while ($case_studies_fetch_query->have_posts()): $case_studies_fetch_query->the_post();
                ?>
                        <!-- Slide n -->
                        <div class="swiper-slide case-study-slider  ">
                            <p class="text-red fw-medium">Tag Name | <?php echo get_the_date() ?></p>
                            <a class="text-black" href="<?php echo get_permalink() ?>">
                                <h6 class="fw-medium text-black subheader-text"><?php echo the_title(); ?></h6>
                            </a>
                        </div>
                    <?php
                    endwhile;
                    wp_reset_postdata(); // very important to reset!
                else:
                    ?>
                    <h4 style="color: #A21E21;">No Case Studies Found!</h4>

                <?php
                endif;
                ?>

            </div>

            <div class="d-flex justify-content-between client-section-scroller case-study-scroller">
                <div class="col-xl-10 col-9 position-relative">
                    <div class="swiper-scrollbar"></div>
                </div>
                <div class="col-auto case-study-swiper-bottom-right gap-2 mt-5">
                    <div class="swiper-button-prev circle-arrow-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Black_Left_Arrow.svg" class="slider_arrow_icons" />
                    </div>
                    <div class="swiper-button-next circle-arrow-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Black_Right_Arrow.svg" class="slider_arrow_icons" />
                    </div>
                </div>
            </div>
            <!-- Swiper Arrows -->

        </div>
    </div>
</section>



<!-- Career-Section -->
<section>
    <div class="row g-0 align-items-center">
        <div class="col-md-6 mb-4 mb-md-0 left-image-section">
            <div class="overflow-hidden">
                <img src="<?php echo get_field('careers_side_img')['url'] ?>" alt="<?php echo get_field('careers_side_img')['alt'] ?>" class="img-fluid w-100" />
            </div>
        </div>

        <div class="col-md-6 right-content">

            <div class="footer-container">

                <?php if (get_field('careers_title')): ?>
                    <h4 class="mb-3 text-red fw-medium header-text"><?php echo the_field('careers_title'); ?></h4>
                <?php endif; ?>

                <?php if (get_field('careers_sub_title')): ?>
                    <h5 class="mb-2 text-black"><?php echo the_field('careers_sub_title'); ?></h5>
                <?php endif; ?>

                <?php if (get_field('careers_desc')): ?>
                    <p class="mb-4 subheader-text"><?php echo the_field('careers_desc'); ?></p>
                <?php endif; ?>

                <a href="<?php get_field('careers_join_url') ?>"
                    class="cta-btn btn2 text-black text-uppercase text-decoration-none d-flex align-items-center gap-2">
                    <span class="arrow-text text-red fw-semibold"><?php echo get_field('careers_join_txt') ?></span>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Chevron_Red_Right_Arrow.svg" class="arrow-icon" />
                </a>

            </div>

        </div>
    </div>
</section>



<?php
get_footer();
?>