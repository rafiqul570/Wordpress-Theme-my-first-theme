<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="site-header">
<!-- Bootstrap Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <!-- Logo / Brand -->
    <a class="navbar-brand" href="<?php echo home_url(); ?>">My Theme</a>

    <!-- Toggler for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
      aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- WordPress menu -->
    <?php
    wp_nav_menu([
        'theme_location' => 'primary_menu',
        'container' => 'div',
        'container_class' => 'collapse navbar-collapse',
        'container_id' => 'mainNav',
        'menu_class' => 'navbar-nav mx-auto mb-2 mb-lg-0', // Desktop center
        'fallback_cb' => '__return_false',
        'depth' => 2,
        'walker' => new bootstrap_5_wp_nav_menu_walker()
    ]);
    ?>
  </div>
</nav>


</header>


