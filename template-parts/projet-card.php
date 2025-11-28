<?php
/**
 * Template Part - Carte Projet Horizontale
 */

$post_id = get_the_ID();
$description = get_post_meta($post_id, 'description', true);
?>

<div class="projet-card-horizontal">
    
    <!-- GAUCHE -->
    <div class="projet-card-image">
        <?php if (has_post_thumbnail()) : ?>
            <a href="<?php the_permalink(); ?>" class="image-link">
                <?php the_post_thumbnail('large'); ?>
                <div class="image-overlay">
                    <svg class="eye-icon" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </div>
            </a>
        <?php endif; ?>
    </div>
    
    <!-- DROITE -->
    <div class="projet-card-content">
        
        <h2 class="projet-card-title">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h2>
        
        <div class="projet-card-description">
            <?php 
            if (!empty($description)) {
                echo wpautop($description);
            }
            ?>
        </div>
        
    </div>
    
</div>
