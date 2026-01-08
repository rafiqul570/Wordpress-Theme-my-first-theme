<?php get_header(); ?>

<?php get_template_part('template-parts/hero', 'single'); ?>

<!-- Post Content -->
<div class="container my-5">
    <!-- row gap -->
    <div class="row g-4">

        <!-- Left Column -->
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-body">

                    <?php while(have_posts()): the_post(); ?>

                        <h1 class="card-title mb-2"><?php the_title(); ?></h1>

                        <p class="text-muted small mb-3">
                            Published on: <?php echo get_the_date(); ?>
                        </p>

                        <?php 
                        if ( has_post_thumbnail() ) {
                            the_post_thumbnail('large', [
                                'class' => 'img-fluid rounded mb-4',
                                'style' => 'width:100%; height:400px; object-fit:cover;'
                            ]);
                        }
                        ?>

                        <div class="card-text">
                            <?php the_content(); ?>
                        </div>

                    <?php endwhile; ?>

                </div>
            </div>

        </div>

        <!-- Right Sidebar -->
        <div class="col-lg-4">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-3">Project Info</h4>

                    <ul class="list-unstyled">
                        <li class="mb-2">✔ Project Type: Website</li>
                        <li class="mb-2">✔ Technology: WordPress</li>
                        <li class="mb-2">✔ Category: Portfolio</li>
                        <li class="mb-2">✔ Client: Demo Client</li>
                        <li class="mb-2">✔ Status: Completed</li>
                    </ul>

                </div>
            </div>

        </div>

    </div>
</div>

<?php get_footer(); ?>



