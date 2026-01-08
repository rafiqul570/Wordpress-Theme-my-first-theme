<section class="hero-single text-white"
style="background-image:linear-gradient(
    rgba(0,0,0,.6),
    rgba(0,0,0,.6)
), url('<?php echo get_the_post_thumbnail_url(get_the_ID(),'large'); ?>');">

    <div class="container">
        <div class="row min-vh-50 align-items-center">

            <div class="col-lg-8">
                <h1 class="display-5 fw-bold">
                    <?php the_title(); ?>
                </h1>

                <p class="text-light mt-2">
                    Published on <?php echo get_the_date(); ?>
                </p>
            </div>

        </div>
    </div>
</section>
