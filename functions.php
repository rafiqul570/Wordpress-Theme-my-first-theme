<?php

// Elementor support
add_theme_support('elementor');

// Post thumbnail support (Elementor এর জন্য দরকার)
add_theme_support('post-thumbnails');

// Title support
add_theme_support('title-tag');


// Register CSS+bootstrap
function mytheme_assets(){
 wp_enqueue_style('style', get_stylesheet_uri());
 
 wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');

 wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js', [], null, true);
}
add_action('wp_enqueue_scripts','mytheme_assets');


// Register Menu
function mytheme_setup() {
    register_nav_menus([
        'primary_menu' => 'Primary Menu',
    ]);

// Featured image support
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'mytheme_setup');


// Bootstrap 5 Nav Walker
class bootstrap_5_wp_nav_menu_walker extends Walker_Nav_menu {
    function start_lvl(&$output, $depth = 0, $args = array()) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        $li_class = ($args->walker->has_children) ? 'nav-item dropdown' : 'nav-item';
        $a_class = ($args->walker->has_children) ? 'nav-link dropdown-toggle' : 'nav-link';
        $attributes = 'class="'.$a_class.'"';
        $attributes .= ' href="'.$item->url.'"';
        $attributes .= ($args->walker->has_children) ? ' role="button" data-bs-toggle="dropdown" aria-expanded="false"' : '';
        $output .= $indent . '<li class="'.$li_class.'">';
        $output .= '<a '.$attributes.'>'.$item->title.'</a>';
    }

    function end_el(&$output, $item, $depth = 0, $args = array()) {
        $output .= "</li>\n";
    }
}



