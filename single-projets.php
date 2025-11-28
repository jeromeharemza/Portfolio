<?php
/**
 * Template pour afficher un projet unique
 * Template Post Type: projets
 */

if (!defined('ABSPATH')) exit;

get_header();

while (have_posts()) : the_post();
    $post_id = get_the_ID();
    $description = get_post_meta($post_id, 'description', true);
    $contexte = get_post_meta($post_id, 'contexte', true);
    $image_id = get_post_meta($post_id, 'image', true);
    $lien_github = get_post_meta($post_id, 'lien_github', true);
    $lien_site = get_post_meta($post_id, 'lien_site', true);
    
    // Navigation entre projets
    $prev_post = get_previous_post();
    $next_post = get_next_post();
?>

<main class="projet-container">
    
    <h1 class="projet-titre"><?php the_title(); ?></h1>
    
    <!-- GRILLE : 2 colonnes (Images à gauche / Accordéons à droite) -->
    <div class="projet-grid">
        
        <!-- COLONNE GAUCHE : IMAGES -->
        <div class="projet-images">
            
            <!-- IMAGE PRINCIPALE -->
            <?php if (has_post_thumbnail()) : ?>
                <div class="projet-image-principale">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>
            
            <!-- IMAGE SECONDAIRE -->
            <?php if (!empty($image_id) && is_numeric($image_id)) : 
                $image_url = wp_get_attachment_image_url($image_id, 'large');
                if ($image_url) : ?>
                    <div class="projet-image-secondaire">
                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                    </div>
                <?php endif; 
            endif; ?>
            
        </div>
        
        <!-- COLONNE DROITE : ACCORDÉONS + BOUTONS -->
        <div class="projet-accordeons">
            
            <!-- ACCORDÉON 1 : CONTEXTE -->
            <?php if (!empty($contexte)) : ?>
            <div class="accordeon-wrapper">
                <button class="accordeon-btn" aria-expanded="false">
                    Contexte :
                    <span class="accordeon-icon">
                        <svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 1L10 10L19 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
                <div class="accordeon-contenu">
                    <?php echo wp_kses_post($contexte); ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- ACCORDÉON 2 : DESCRIPTION -->
            <?php if (!empty($description)) : ?>
            <div class="accordeon-wrapper">
                <button class="accordeon-btn" aria-expanded="false">
                    Description :
                    <span class="accordeon-icon">
                        <svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 1L10 10L19 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
                <div class="accordeon-contenu">
                    <?php echo wp_kses_post($description); ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- BOUTONS CTA  -->
            <?php if (!empty($lien_github) || !empty($lien_site)) : ?>
            <div class="projet-cta">
                
                <?php if (!empty($lien_github)) : ?>
                <a href="<?php echo esc_url($lien_github); ?>" class="btn-cta btn-github" target="_blank" rel="noopener">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.477 2 2 6.477 2 12c0 4.42 2.865 8.17 6.839 9.49.5.092.682-.217.682-.482 0-.237-.008-.866-.013-1.7-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.463-1.11-1.463-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.831.092-.646.35-1.086.636-1.336-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.578 9.578 0 0112 6.836c.85.004 1.705.114 2.504.336 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.167 22 16.418 22 12c0-5.523-4.477-10-10-10z" fill="currentColor"/>
                    </svg>
                    Voir sur GitHub
                </a>
                <?php endif; ?>
                
                <?php if (!empty($lien_site)) : ?>
                <a href="<?php echo esc_url($lien_site); ?>" class="btn-cta btn-site" target="_blank" rel="noopener">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" fill="currentColor"/>
                    </svg>
                    Visiter le site
                </a>
                <?php endif; ?>
                
            </div>
            <?php endif; ?>
            
        </div>
        
    </div>
    
  <!-- NAVIGATION FLÈCHES -->
<div class="projet-navigation">
    <?php 
    
    $prev_post = get_previous_post();
    $next_post = get_next_post();
    
    // Si pas de post précédent, prendre le dernier post publié
    if (!$prev_post) {
        $args = array(
            'post_type' => get_post_type(),
            'posts_per_page' => 1,
            'order' => 'DESC',
            'post_status' => 'publish'
        );
        $last_post = get_posts($args);
        $prev_post = !empty($last_post) ? $last_post[0] : null;
    }
    
    // Si pas de post suivant, prendre le premier post publié
    if (!$next_post) {
        $args = array(
            'post_type' => get_post_type(),
            'posts_per_page' => 1,
            'order' => 'ASC',
            'post_status' => 'publish'
        );
        $first_post = get_posts($args);
        $next_post = !empty($first_post) ? $first_post[0] : null;
    }
    ?>
    
    <?php if ($prev_post) : ?>
        <a href="<?php echo get_permalink($prev_post); ?>" class="nav-arrow nav-prev" title="Projet précédent">
            <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M35 15L20 30L35 45" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
    <?php endif; ?>
    
    <?php if ($next_post) : ?>
        <a href="<?php echo get_permalink($next_post); ?>" class="nav-arrow nav-next" title="Projet suivant">
            <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M25 15L40 30L25 45" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
    <?php endif; ?>
</div>
</main>

<?php
endwhile;
get_footer();
?>
