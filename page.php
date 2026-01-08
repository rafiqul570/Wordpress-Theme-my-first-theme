<?php get_header(); ?>

<div class="container my-5">
<?php while(have_posts()): the_post(); ?>
    <h1 class="d-none"><?php the_title(); ?></h1>

    <?php 
    if(has_post_thumbnail()){
        the_post_thumbnail('large', ['class'=>'img-fluid mb-3']);
    }
    ?>

    <?php the_content(); ?>
<?php endwhile; ?>
</div>

<?php get_footer(); ?>




