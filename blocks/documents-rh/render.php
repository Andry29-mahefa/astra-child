<?php
/**
 * Bloc « Liste des documents RH » (type de contenu document + ACF).
 *
 * @var bool $is_preview Vrai dans l'éditeur.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Intranet : réservé aux utilisateurs connectés.
if ( ! is_user_logged_in() ) {
    if ( $is_preview ) {
        echo '<p>Ce bloc n\'est visible que pour les utilisateurs connectés.</p>';
    }
    return;
}

$service_filtre = get_field( 'service' ); // Champ du bloc : filtre facultatif.

$args = array(
    'post_type'      => 'document',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

if ( ! empty( $service_filtre ) ) {
    $args['meta_query'] = array(
        array(
            'key'     => 'service_concerne',
            'value'   => sanitize_text_field( $service_filtre ),
            'compare' => '=',
        ),
    );
}

$query = new WP_Query( $args );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'documents-rh' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
    <?php if ( $query->have_posts() ) : ?>
        <div class="documents-grid">
            <?php
            while ( $query->have_posts() ) :
                $query->the_post();
                $doc_id  = get_the_ID();
                $service = get_field( 'service_concerne', $doc_id );
                $desc    = get_field( 'description_document', $doc_id );
                $pdf     = get_field( 'fichier_pdf', $doc_id );
                $pdf_url = is_array( $pdf ) ? ( $pdf['url'] ?? '' ) : $pdf;
                ?>
                <div class="document-box">
                    <?php if ( $service ) : ?>
                        <span class="document-service">
                            Service : <?php echo esc_html( is_array( $service ) ? implode( ', ', $service ) : $service ); ?>
                        </span>
                    <?php endif; ?>

                    <h3 class="document-titre"><?php echo esc_html( get_the_title() ); ?></h3>

                    <?php if ( $desc ) : ?>
                        <p class="document-desc"><?php echo esc_html( $desc ); ?></p>
                    <?php endif; ?>

                    <?php if ( $pdf_url ) : ?>
                        <a class="document-lien" href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener">
                            📄 Télécharger le fichier PDF
                        </a>
                    <?php else : ?>
                        <p><em>Aucun fichier PDF joint.</em></p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p>Aucun document disponible pour le moment.</p>
    <?php endif; ?>
</div>