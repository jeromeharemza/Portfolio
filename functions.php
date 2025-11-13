<?php
function portfolio_jerome_enqueue_styles() {
    wp_enqueue_style('oceanwp-parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('portfolio-jerome-style', get_stylesheet_directory_uri() . '/style.css', array('oceanwp-parent-style'));
}
add_action('wp_enqueue_scripts', 'portfolio_jerome_enqueue_styles');
?>
