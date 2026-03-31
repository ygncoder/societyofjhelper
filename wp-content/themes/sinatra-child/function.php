<?php

function child_theme_setup(){
        // Enqueue parent style
        wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );

        // Enqueue child style
        wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style') );
}

add_action('wp_enqueue_scripts','child_theme_setup');
