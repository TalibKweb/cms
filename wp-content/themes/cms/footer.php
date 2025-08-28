<!-- Footer-Section -->
<footer class="footer text-white pt-5">
    <div class="footer-container">

        <!-- Newsletter Row -->
        <div class="row align-items-center mb-5">

            <div class="col-md-4 subscribe-box">

                <?php if (get_field('newsletter_title', 'option')):  ?>
                    <h5><?php echo the_field('newsletter_title', 'option'); ?></h5>
                <?php endif; ?>

                <?php if (get_field('newsletter_desc', 'option')):  ?>
                    <p><?php echo the_field('newsletter_desc', 'option'); ?></p>
                <?php endif; ?>

            </div>

            <div class="col-md-8" id="newsletter_form_comp">
                <?php echo do_shortcode('[contact-form-7 id="65955f3" title="Newsletter Form Footer" html_class="position-relative d-flex align-items-center px-2 py-1 rounded-pill"]'); ?>
            </div>

        </div>
        <hr class="border-secondary" />
        <div class="row justify-content-between pt-4">
            <div class="col-12 col-xl-auto mb-4 mb-md-0 footer-box">

                <a href="<?php echo site_url() ?>"><img src="<?php echo get_field('footer_logo', 'option')['url']; ?>" alt="<?php echo get_field('footer_logo', 'option')['alt']; ?>" style="width: 130px;" class="mb-2" /></a>

                <?php if (get_field('logo_desc', 'option')):  ?>
                    <p class="mt-4"><?php echo the_field('logo_desc', 'option'); ?></p>
                <?php endif; ?>

                <?php if (get_field('contact_btn', 'option')):  ?>
                    <a class="border-btn d-block " href="#"><?php echo the_field('contact_btn', 'option'); ?></a>
                <?php endif; ?>

                <hr class="mt-5 mb-5" />

                <div class="d-flex icons-list mt-4">

                    <?php
                    if (have_rows('social_links', 'option')):
                        while (have_rows('social_links', 'option')): the_row()
                    ?>
                            <a href="<?php echo get_sub_field('social_link', 'option') ?>"><img src="<?php echo get_sub_field('social_icon', 'option')['url'] ?>" height="20" /></a>
                        <?php
                        endwhile;
                    else:
                        ?>
                        <p>No Links Found!</p>
                    <?php endif; ?>

                </div>
            </div>

            <div class="col-12 col-xl-auto  ">

                <?php if (get_field('e-governance_title', 'option')):  ?>
                    <h6 class="footerTitle"><?php echo the_field('e-governance_title', 'option'); ?></h6>
                <?php endif; ?>

                <ul class="footer-list list-unstyled text-white">
                    <?php
                    if (have_rows('e-governance_links', 'option')):
                        while (have_rows('e-governance_links', 'option')): the_row()
                    ?>
                            <li><a href="<?php echo get_sub_field('e-gov_link_url', 'option') ?>"><?php echo get_sub_field('e-gov_link_text', 'option') ?></a></li>
                        <?php
                        endwhile;
                    else: ?>
                        <li>No Links Found!</li>
                    <?php endif; ?>
                </ul>

            </div>

            <div class="col-12 col-xl-auto">

                <?php if (get_field('offer_title', 'option')):  ?>
                    <h6 class="footerTitle"><?php echo the_field('offer_title', 'option'); ?></h6>
                <?php endif; ?>

                <ul class="footer-list list-unstyled text-white">
                    <?php
                    if (have_rows('offer_links', 'option')):
                        while (have_rows('offer_links', 'option')): the_row()
                    ?>
                            <li><a href="<?php echo get_sub_field('offer_link_url', 'option') ?>"><?php echo get_sub_field('offer_link_text', 'option') ?></a></li>
                        <?php
                        endwhile;
                    else: ?>
                        <li>No Links Found!</li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-12 col-xl-auto">

                <?php if (get_field('prods_title', 'option')):  ?>
                    <h6 class="footerTitle"><?php echo the_field('prods_title', 'option'); ?></h6>
                <?php endif; ?>

                <ul class="footer-list list-unstyled text-white">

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

                            <li><a href="<?php echo the_permalink(); ?>"><?php echo the_title(); ?></a></li>


                    <?php
                        endwhile;
                    endif;
                    ?>

                </ul>

            </div>
        </div>
        <hr class="border-line" />
        <p class="text-center footer-text small mb-0 mt-4">Copyright © <script>
                document.write(new Date().getFullYear())
            </script> CMS Computers. All Rights Reserved.</p>
    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
    crossorigin="anonymous"></script>

<script src="<?php echo get_template_directory_uri(); ?>/js/bootstrap.bundle.min.js"></script>

<!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
<script src="<?php echo get_template_directory_uri(); ?>/js/swiper-bundle.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<script>
    let $ = jQuery;
    var swiper = new Swiper(".case-study-swiper", {
        breakpoints: {
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            }
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        scrollbar: {
            el: ".swiper-scrollbar",
            hide: false,
        },
    });

    var swiper = new Swiper(".about-section-swiper", {
        breakpoints: {
            768: {
                slidesPerView: 4,
                spaceBetween: 30,
            },

            360: {
                slidesPerView: 2,
                spaceBetween: 20,
            }
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        scrollbar: {
            el: ".swiper-scrollbar",
            hide: false,
        },
    });

    var swiper = new Swiper(".banner-swiper", {
        // autoplay:true,
        loop: true,
        pagination: {
            el: '.swiper-pagination.custom-pagination',
            clickable: true,
        },
    });

    var swiper = new Swiper(".products-swiper", {
        slidesPerView: 1,
        spaceBetween: 20,
        spaceBetween: 30,
        scrollbar: {
            el: ".swiper-scrollbar",
            hide: false,
        },

        breakpoints: {

            626: {
                slidesPerView: 2,
            },

            768: {
                slidesPerView: 3,
                grid: {
                    rows: 2,
                    fill: 'row'
                },
            },
        },

    });

    $(document).ready(function() {
        $('.tab-button:first').addClass('active');
    })

    $('.tab-button').on('click', function() {
        $(this).siblings('.tab-button').removeClass('active');
        $(this).addClass('active');
        var title = $(this).attr('title');
        $('#' + title).siblings('.mainDiv').hide();
        $('#' + title).show();
    })

    function selectService(el) {
        document.querySelectorAll('.service-box').forEach(box => {
            box.classList.remove('active');
        });
        el.classList.add('active');
    }

    window.onload = () => {
        document.querySelectorAll('.service-box')[1]?.classList.add('active');
    };

    function toggleMenu() {
        const menu = document.getElementById("mobileMenu");
        const menuIcon = document.getElementById("menu-icon");
        const closeIcon = document.getElementById("close-icon");

        menu.classList.toggle("open");

        if (menu.classList.contains("open")) {
            menuIcon.style.display = "none";
            closeIcon.style.display = "block";
        } else {
            menuIcon.style.display = "block";
            closeIcon.style.display = "none";
        }
    }

    function toggleDropdown(element) {
        const menuItem = element.closest('.menu-item');
        menuItem.classList.toggle('open');
    }
</script>




</body>

</html>