
<?php
/**
 * Bloc Gutenberg : Liste des offres d'emploi
 *
 * Champs ACF utilisés :
 * reference
 * type_de_contrat
 * departement
 * lieu
 * missions
 * niveau_experience
 * salaire_minimum
 * salaire_maximum
 * salaire_affiche
 * teletravail
 * date_limite_de_candidature
 */

// Vérification du contexte
if (!defined('ABSPATH')) {
    exit;
}

// IMPORTANT : remplacer "offre" par le slug réel
// de ton Custom Post Type si celui-ci est différent.
$post_type_offres = 'offre-demploi';

$aujourdhui = current_time('Ymd');

// Paramètres du bloc
$nombre_offres = isset($attributes['perPage'])
    ? max(1, min(24, absint($attributes['perPage'])))
    : 6;

// Requête : offres publiées et non expirées
$args = array(
    'post_type'      => $post_type_offres,
    'post_status'    => 'publish',
    'posts_per_page' => $nombre_offres,
    'orderby'        => 'date',
    'order'          => 'DESC',

    'meta_query' => array(
        'relation' => 'OR',

        // Pas de date limite
        array(
            'key'     => 'date_limite_de_candidature',
            'compare' => 'NOT EXISTS',
        ),

        // Date limite vide
        array(
            'key'     => 'date_limite_de_candidature',
            'value'   => '',
            'compare' => '=',
        ),

        // Date limite supérieure ou égale à aujourd'hui
        array(
            'key'     => 'date_limite_de_candidature',
            'value'   => $aujourdhui,
            'compare' => '>=',
            'type'    => 'NUMERIC',
        ),
    ),
);

$offres_query = new WP_Query($args);


// Fonction de récupération des termes ACF
$recuperer_termes = function ($champ, $id) {

    $valeur = get_field($champ, $id);

    if (empty($valeur)) {
        return array();
    }

    $valeurs = is_array($valeur) ? $valeur : array($valeur);
    $resultat = array();

    foreach ($valeurs as $element) {

        if ($element instanceof WP_Term) {

            $resultat[] = $element;

        } elseif (is_numeric($element)) {

            $terme = get_term((int) $element);

            if ($terme && !is_wp_error($terme)) {
                $resultat[] = $terme;
            }
        }
    }

    return $resultat;
};


// Fonction de formatage des dates
$formatter_date = function ($date) {

    if (empty($date)) {
        return '';
    }

    $date = (string) $date;

    foreach (array('Ymd', 'Y-m-d', 'd/m/Y', 'd-m-Y') as $format) {

        $objet = DateTime::createFromFormat('!' . $format, $date);

        if ($objet && $objet->format($format) === $date) {
            return $objet->format('d/m/Y');
        }
    }

    return '';
};


// Fonction de formatage du salaire
$formatter_salaire = function ($minimum, $maximum, $visible) {

    $visible = in_array(
        $visible,
        array(true, 1, '1', 'yes', 'oui'),
        true
    );

    if (!$visible) {
        return '';
    }

    $a_min = $minimum !== '' && $minimum !== null;
    $a_max = $maximum !== '' && $maximum !== null;

    if (!$a_min && !$a_max) {
        return '';
    }

    $fmt = function ($nombre) {
        return number_format((float) $nombre, 0, ',', ' ');
    };

    if ($a_min && $a_max) {
        return $fmt($minimum) . ' – ' . $fmt($maximum) . ' € / an';
    }

    if ($a_min) {
        return 'À partir de ' . $fmt($minimum) . ' € / an';
    }

    return "Jusqu'à " . $fmt($maximum) . ' € / an';
};


// Wrapper Gutenberg
$wrapper_attributes = get_block_wrapper_attributes(array(
    'class' => 'oe-listing-block'
));

?>

<div <?php echo $wrapper_attributes; ?>>

    <div class="oe-listing-container">

        <?php if ($offres_query->have_posts()) : ?>

            <div class="oe-listing-grid">

                <?php while ($offres_query->have_posts()) :

                    $offres_query->the_post();

                    $offre_id = get_the_ID();

                    // Champs ACF
                    $reference = get_field('reference', $offre_id);

                    $missions = get_field('missions', $offre_id);

                    $experience = get_field(
                        'niveau_experience',
                        $offre_id
                    );

                    $teletravail = get_field(
                        'teletravail',
                        $offre_id
                    );

                    $salaire_min = get_field(
                        'salaire_minimum',
                        $offre_id
                    );

                    $salaire_max = get_field(
                        'salaire_maximum',
                        $offre_id
                    );

                    $salaire_visible = get_field(
                        'salaire_affiche',
                        $offre_id
                    );

                    $date_limite = get_field(
                        'date_limite_de_candidature',
                        $offre_id
                    );

                    // Taxonomies
                    $contrats = $recuperer_termes(
                        'type_de_contrat',
                        $offre_id
                    );

                    $lieux = $recuperer_termes(
                        'lieu',
                        $offre_id
                    );

                    $departements = $recuperer_termes(
                        'departement',
                        $offre_id
                    );

                    // Salaire
                    $remuneration = $formatter_salaire(
                        $salaire_min,
                        $salaire_max,
                        $salaire_visible
                    );

                    // Date limite
                    $date_limite_affichee = $formatter_date(
                        $date_limite
                    );

                    // Extrait des missions
                    $extrait = wp_trim_words(
                        wp_strip_all_tags(
                            strip_shortcodes((string) $missions)
                        ),
                        25,
                        '...'
                    );

                    // Localisation
                    $localisations = array_merge(
                        wp_list_pluck($lieux, 'name'),
                        wp_list_pluck($departements, 'name')
                    );

                    ?>

                    <article class="oe-offre-card">

                        <!-- En-tête -->
                        <div class="oe-offre-header">

                            <?php if ($reference) : ?>

                                <span class="oe-offre-reference">
                                    Réf. <?php echo esc_html($reference); ?>
                                </span>

                            <?php endif; ?>

                            <span class="oe-offre-date">
                                Publiée le
                                <?php echo esc_html(get_the_date('d/m/Y')); ?>
                            </span>

                        </div>


                        <!-- Titre -->
                        <h3 class="oe-offre-title">

                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>

                        </h3>


                        <!-- Badges -->
                        <div class="oe-offre-badges">

                            <?php foreach ($contrats as $contrat) : ?>

                                <span class="oe-offre-badge oe-badge-contrat">
                                    📄 <?php echo esc_html($contrat->name); ?>
                                </span>

                            <?php endforeach; ?>


                            <?php foreach ($lieux as $lieu) : ?>

                                <span class="oe-offre-badge">
                                    📍 <?php echo esc_html($lieu->name); ?>
                                </span>

                            <?php endforeach; ?>


                            <?php foreach ($departements as $departement) : ?>

                                <span class="oe-offre-badge">
                                    🏢 <?php echo esc_html($departement->name); ?>
                                </span>

                            <?php endforeach; ?>

                        </div>


                        <!-- Missions -->
                        <?php if ($extrait) : ?>

                            <div class="oe-offre-description">

                                <?php echo esc_html($extrait); ?>

                            </div>

                        <?php endif; ?>


                        <!-- Informations -->
                        <div class="oe-offre-infos">

                            <?php if ($experience !== '' && $experience !== null) : ?>

                                <div class="oe-offre-info">
                                    <span>🎯</span>
                                    <span>
                                        <?php echo esc_html($experience); ?>
                                    </span>
                                </div>

                            <?php endif; ?>


                            <?php if ($teletravail !== '' && $teletravail !== null && $teletravail !== false) : ?>

                                <div class="oe-offre-info">
                                    <span>🏠</span>
                                    <span>
                                        <?php echo esc_html($teletravail); ?>
                                    </span>
                                </div>

                            <?php endif; ?>


                            <?php if ($remuneration) : ?>

                                <div class="oe-offre-info oe-info-salaire">
                                    <span>💶</span>
                                    <span>
                                        <?php echo esc_html($remuneration); ?>
                                    </span>
                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- Pied de carte -->
                        <div class="oe-offre-footer">

                            <?php if ($date_limite_affichee) : ?>

                                <span class="oe-offre-limite">
                                    ⏳ Candidature avant le
                                    <?php echo esc_html($date_limite_affichee); ?>
                                </span>

                            <?php endif; ?>


                            <a class="oe-offre-link"
                               href="<?php the_permalink(); ?>">

                                Voir l'offre

                                <span aria-hidden="true">→</span>

                            </a>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

        <?php else : ?>

            <div class="oe-listing-empty">

                <span class="oe-empty-icon">📋</span>

                <h3>Aucune offre disponible</h3>

                <p>
                    Nous n'avons actuellement aucune offre d'emploi à proposer.
                    Revenez prochainement pour découvrir nos nouvelles opportunités.
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php

wp_reset_postdata();
?>
