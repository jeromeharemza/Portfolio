<?php
/**
 * Template Name: Mes Projets
 * Description: Page pour afficher tous les projets avec effet hover et titre personnalisé
 */

get_header();
?>

<main class="page-projets">
    
    <div class="container-projets">
        
        <h1 class="page-title">Mes Projets</h1>
        
        <?php
        // Récupération de tous les projets
        $projets = new WP_Query(array(
            'post_type' => 'projets',
            'posts_per_page' => -1, // Tous les projets
            'orderby' => 'date',
            'order' => 'DESC'
        ));

        if ($projets->have_posts()) :
            echo '<div class="projets-grid">';
            
            while ($projets->have_posts()) : $projets->the_post();
                $post_id = get_the_ID();
                $description = get_post_meta($post_id, 'description', true);
                $contexte = get_post_meta($post_id, 'contexte', true);
                $titre_carte = get_post_meta($post_id, 'titre_carte', true);
                ?>
                
                <div class="projet-card-horizontal">
                    
                    <!--  OVERLAY ET ICÔNE ŒIL -->
                    <div class="projet-card-image">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="image-link">
                                <?php the_post_thumbnail('large'); ?>
                                <div class="image-overlay">
                                    <svg class="eye-icon" width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="12" cy="12" r="3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- CONTENU : TITRE + DESCRIPTION -->
                    <div class="projet-card-content">
                        
                        <h2 class="projet-card-title">
                            <a href="<?php the_permalink(); ?>">
                                <?php 
                                // Titre personnalisé SCF ou titre WordPress par défaut
                                echo !empty($titre_carte) ? esc_html($titre_carte) : get_the_title();
                                ?>
                            </a>
                        </h2>
                        
                        <div class="projet-card-description">
                            <?php 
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
            
        else :
            echo '<p>Aucun projet trouvé.</p>';
        endif;
        ?>
        
    </div>
    
</main>

<?php
get_footer();
?>
