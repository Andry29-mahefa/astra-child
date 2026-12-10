<?php
/**
 * Template Name: Ajout Offre d'emploi
 */

acf_form_head();
get_header('rh');
?>

<div id="primary" class="content-area" style="width: 100%; max-width: 900px; margin: 0 auto; padding: 2rem 1rem;">
    <main id="content" class="site-content" role="main">
        <?php while ( have_posts() ) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header" style="text-align: center; margin-bottom: 2rem;">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                </header>

                <div class="entry-content">
                    <?php
                    // Affiche le message de confirmation après soumission
                    if ( isset( $_GET['updated'] ) && $_GET['updated'] === 'true' ) {
                        echo '<div class="oe-succes" style="padding:15px; margin-bottom:20px; background:#d1fae5; color:#065f46; border-radius:8px; font-weight:600;">
                                Votre offre d\'emploi a bien été enregistrée !
                              </div>';
                    }

                    acf_form( [
                        'id'           => 'acf-form',
                        'post_id'      => 'new_post',
                        'new_post'     => [
                            'post_type'   => 'offre-demploi',
                            'post_status' => 'publish',
                        ],
                        'post_title'   => true,
                        'field_groups' => [ 'group_6b1959684c4f9' ],
                        'submit_value' => 'Publier l\'offre d\'emploi',
                        'return'       => add_query_arg( 'updated', 'true', get_permalink() ),
                    ] );
                    ?>
                </div>
            </article>

        <?php endwhile; ?>
    </main><!-- #content -->
</div><!-- #primary -->

<?php
get_footer('rh');
