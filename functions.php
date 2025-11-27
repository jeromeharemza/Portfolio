<?php

// Thème enfant OceanWP – Portfolio Jérôme Haremza

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// =======================================================
// 1. MENUS 
// =======================================================

function portfolio_jerome_register_menus() {
    register_nav_menus( array(
        'primary_child' => __( 'Menu Principal Portfolio', 'portfolio-jerome-haremza' ),
        'footer'        => __( 'Pied de page', 'portfolio-jerome-haremza' ),
    ) );
}
add_action( 'after_setup_theme', 'portfolio_jerome_register_menus' );

// =======================================================
// 2. STYLES ET SCRIPTS - TOUT FUSIONNÉ ICI
// =======================================================

add_action('wp_enqueue_scripts', function() {
    if (is_admin()) return; // empêche de casser l'éditeur WP/Elementor

    // ===== STYLES =====
    
    // Style parent 
    wp_enqueue_style(
        'oceanwp-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'portfolio-jerome-style',
        get_stylesheet_uri(),
        array('oceanwp-parent-style')
    );

    // CSS custom général
    wp_enqueue_style(
        'portfolio-jerome-custom',
        get_stylesheet_directory_uri() . '/custom-style.css',
        array('portfolio-jerome-style')
    );

    // CSS single projet
    wp_enqueue_style(
        'single-projet-style',
        get_stylesheet_directory_uri() . '/assets/css/single-projet.css',
        [],
        '1.0.0'
    );

    // ===== SCRIPTS =====
    
    // JavaScript Menu Toggle (pour tous les pages)
    wp_enqueue_script(
        'menu-toggle',
        get_stylesheet_directory_uri() . '/assets/js/menu-toggle.js',
        array(),
        '1.0.0',
        true 
    );

    // JS du single projet (uniquement sur les pages projet)
    if (is_singular('projets')) {
        wp_enqueue_script(
            'single-projet-script',
            get_stylesheet_directory_uri() . '/assets/js/script.js',
            [],
            '1.0.0',
            true 
        );
    }

}, 20);

// =======================================================
// 3. SHORTCODE AFFICHAGE PROJETS
// =======================================================

function projets_card_shortcode($atts) {
    $atts = shortcode_atts(array(
        'nombre' => 6
    ), $atts);
    
    $projets = new WP_Query(array(
        'post_type' => 'projets',
        'posts_per_page' => $atts['nombre'],
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
    ));
    
    ob_start();
    echo '<div class="projets-grid-accueil">';
    while ($projets->have_posts()) : $projets->the_post();
        ?>
        <div class="projet-card-horizontal">
            <div class="projet-card-image">
                <?php if (has_post_thumbnail()) : ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('large'); ?>
                    </a>
                <?php endif; ?>
            </div>
            <div class="projet-card-content">
                <h2 class="projet-card-title"><?php the_title(); ?></h2>
                <div class="projet-card-description">
                    <?php 
                    $description = get_post_meta(get_the_ID(), 'description', true);
                    $contexte = get_post_meta(get_the_ID(), 'contexte', true);
                    if (!empty($description)) {
                        echo wpautop($description);
                    } elseif (!empty($contexte)) {
                        echo wpautop($contexte);
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php
    endwhile;
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('projets_card', 'projets_card_shortcode');

