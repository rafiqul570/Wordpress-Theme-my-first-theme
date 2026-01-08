<?php get_header(); ?>

<?php get_template_part('template-parts/hero', 'home'); ?>

<!-- Post Content -->
<div class="container my-5">
    <h1 class="mb-4">Latest Posts</h1>

    <div class="row">
        <?php
        // WP Query to get latest posts
        $args = [
            'post_type' => 'post',
            'posts_per_page' => 6, // number of posts to show
        ];
        $query = new WP_Query($args);

        if($query->have_posts()):
            while($query->have_posts()): $query->the_post();
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if(has_post_thumbnail()): ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium', ['class'=>'card-img-top']); ?>
                    </a>
                <?php endif; ?>

                <div class="card-body">
                    <h5 class="card-title text-center">
                        <a class="text-decoration-none text-dark" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h5>
                    <p class="card-text d-none"><?php echo wp_trim_words(get_the_content(), 20); ?></p>
                </div>
            </div>
        </div>
        <?php
            endwhile;
            wp_reset_postdata();
        else:
            echo '<p>No posts found.</p>';
        endif;
        ?>
    </div>
</div>

<?php get_footer(); ?>
