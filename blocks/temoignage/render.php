<?php
$citation = get_field( 'citation' );
$auteur   = get_field( 'auteur' );

if ( empty( $citation ) || empty( $auteur ) ) {
    if ( $is_preview ) {
        echo '<p>Renseignez la citation et l\'auteur.</p>';
    }
    return;
}
?>
<figure <?php echo get_block_wrapper_attributes(); ?>>
    <blockquote><p><?php echo esc_html( $citation ); ?></p></blockquote>
    <figcaption><?php echo esc_html( $auteur ); ?></figcaption>
</figure>