<?php
/**
 * Bloc Gutenberg : Liste des offres d'emploi (avec filtres latéraux)
 *
 * Champs ACF utilisés :
 * reference, type_de_contrat, departement, lieu, missions, profil_recherche,
 * niveau_dexperience, salaire_minimum, salaire_maximum, salaire_affiche,
 * teletravail, date_limite_de_candidature
 *
 * Paramètres d'URL des filtres :
 * oe_q (recherche), oe_contrat[], oe_lieu, oe_dept, oe_tele, oe_exp, oe_pg (page)
 */

if (!defined('ABSPATH')) {
    exit;
}

// Slug du Custom Post Type des offres
$post_type_offres = 'offre-demploi';

$aujourdhui = current_time('Ymd');

// Paramètres du bloc
$nombre_offres = isset($attributes['perPage'])
    ? max(1, min(24, absint($attributes['perPage'])))
    : 6;


/* =========================================================
   OUTILS
========================================================= */

// Taxonomie réellement utilisée par un champ ACF de type Taxonomie
$taxonomie_du_champ = function ($champ) {

    if (!function_exists('acf_get_field')) {
        return '';
    }

    $f = acf_get_field($champ);

    if (!is_array($f) || empty($f['taxonomy'])) {
        return '';
    }

    $t = is_array($f['taxonomy']) ? reset($f['taxonomy']) : $f['taxonomy'];

    return is_string($t) ? $t : '';
};

// Choix d'un champ ACF (liste déroulante, boutons radio...)
$choix_du_champ = function ($champ) {

    if (!function_exists('acf_get_field')) {
        return array();
    }

    $f = acf_get_field($champ);

    return (is_array($f) && !empty($f['choices']) && is_array($f['choices']))
        ? $f['choices']
        : array();
};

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


/* =========================================================
   FILTRES : lecture de l'URL
========================================================= */

// Recherche
$recherche = isset($_GET['oe_q'])
    ? sanitize_text_field(wp_unslash($_GET['oe_q']))
    : '';

// Filtres par taxonomie (champ ACF => paramètre d'URL)
$filtres_tax = array(
    'oe_contrat' => array('champ' => 'type_de_contrat', 'titre' => 'Type de contrat', 'multiple' => true),
    'oe_lieu'    => array('champ' => 'lieu',            'titre' => 'Lieu',            'multiple' => false),
    'oe_dept'    => array('champ' => 'departement',     'titre' => 'Département',     'multiple' => false),
);

foreach ($filtres_tax as $cle => $f) {

    $taxonomie = $taxonomie_du_champ($f['champ']);

    $termes = $taxonomie
        ? get_terms(array('taxonomy' => $taxonomie, 'hide_empty' => false))
        : array();

    $brut = isset($_GET[$cle]) ? (array) wp_unslash($_GET[$cle]) : array();

    $filtres_tax[$cle]['termes']  = is_wp_error($termes) ? array() : $termes;
    $filtres_tax[$cle]['choisis'] = array_values(array_filter(array_map(
        'absint',
        array_filter($brut, 'is_scalar')
    )));
}

// Filtres par liste de choix (télétravail, expérience)
$filtres_choix = array(
    'oe_tele' => array('champ' => 'teletravail',         'titre' => 'Télétravail'),
    'oe_exp'  => array('champ' => 'niveau_dexperience',  'titre' => "Niveau d'expérience"),
);

foreach ($filtres_choix as $cle => $f) {

    $choix  = $choix_du_champ($f['champ']);
    $valeur = isset($_GET[$cle]) && is_scalar($_GET[$cle])
        ? sanitize_text_field(wp_unslash($_GET[$cle]))
        : '';

    // On n'accepte que les valeurs réellement proposées par le champ
    if ($valeur !== '' && !in_array($valeur, array_map('strval', array_keys($choix)), true)) {
        $valeur = '';
    }

    $filtres_choix[$cle]['choix']  = $choix;
    $filtres_choix[$cle]['choisi'] = $valeur;
}

// Combien de filtres sont actifs ?
$nb_filtres = ($recherche !== '') ? 1 : 0;

foreach ($filtres_tax as $f) {
    $nb_filtres += count($f['choisis']);
}
foreach ($filtres_choix as $f) {
    $nb_filtres += ($f['choisi'] !== '') ? 1 : 0;
}

$page_courante = isset($_GET['oe_pg']) ? max(1, absint($_GET['oe_pg'])) : 1;


/* =========================================================
   REQUÊTE
========================================================= */

// Offres publiées et non expirées
$meta_query = array(
    'relation' => 'AND',

    array(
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

// Taxonomies : lues dans la valeur ACF (fonctionne même si « Enregistrer les termes » est désactivé).
// Un champ à choix unique stocke « 12 », un champ à choix multiple stocke un tableau sérialisé contenant "12".
foreach ($filtres_tax as $f) {

    if (empty($f['choisis'])) {
        continue;
    }

    $groupe = array('relation' => 'OR');

    foreach ($f['choisis'] as $id_terme) {

        $groupe[] = array(
            'key'     => $f['champ'],
            'value'   => (string) $id_terme,
            'compare' => '=',
        );

        $groupe[] = array(
            'key'     => $f['champ'],
            'value'   => '"' . $id_terme . '"',
            'compare' => 'LIKE',
        );
    }

    $meta_query[] = $groupe;
}

foreach ($filtres_choix as $f) {

    if ($f['choisi'] === '') {
        continue;
    }

    $meta_query[] = array(
        'key'     => $f['champ'],
        'value'   => $f['choisi'],
        'compare' => '=',
    );
}

$args = array(
    'post_type'      => $post_type_offres,
    'post_status'    => 'publish',
    'posts_per_page' => $nombre_offres,
    'paged'          => $page_courante,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'meta_query'     => $meta_query,
);

// Recherche : titre + contenu, mais aussi missions, profil et référence (champs ACF)
if ($recherche !== '') {

    $base_recherche = array(
        'post_type'      => $post_type_offres,
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
    );

    $ids_titre = get_posts(array_merge($base_recherche, array('s' => $recherche)));

    $ids_champs = get_posts(array_merge($base_recherche, array(
        'meta_query' => array(
            'relation' => 'OR',
            array('key' => 'missions',         'value' => $recherche, 'compare' => 'LIKE'),
            array('key' => 'profil_recherche', 'value' => $recherche, 'compare' => 'LIKE'),
            array('key' => 'reference',        'value' => $recherche, 'compare' => 'LIKE'),
        ),
    )));

    $ids = array_values(array_unique(array_merge($ids_titre, $ids_champs)));

    $args['post__in'] = $ids ? $ids : array(0);
}

$offres_query = new WP_Query($args);


/* =========================================================
   URLs
========================================================= */

$parametres_filtres = array_merge(
    array('oe_q', 'oe_pg'),
    array_keys($filtres_tax),
    array_keys($filtres_choix)
);

$url_reinit = remove_query_arg($parametres_filtres);

// Wrapper Gutenberg
$wrapper_attributes = get_block_wrapper_attributes(array(
    'class' => 'oe-listing-block'
));

$uid = wp_unique_id('oe-filtres-');

?>

<div <?php echo $wrapper_attributes; ?>>

    <div class="oe-listing-container">

        <div class="oe-listing-layout">

            <!-- =============== FILTRES =============== -->
            <aside class="oe-filtres-col" aria-label="Filtrer les offres">

                <details class="oe-filtres" id="<?php echo esc_attr($uid); ?>" <?php echo $nb_filtres ? 'open' : ''; ?>>

                    <summary>
                        <span>🔎 Filtrer les offres</span>
                        <?php if ($nb_filtres) : ?>
                            <span class="oe-filtres-count"><?php echo esc_html($nb_filtres); ?></span>
                        <?php endif; ?>
                    </summary>

                    <form method="get" action="<?php echo esc_url($url_reinit); ?>" class="oe-filtres-form">

                        <div class="oe-f-groupe">
                            <label for="<?php echo esc_attr($uid); ?>-q">Recherche</label>
                            <input type="search"
                                   id="<?php echo esc_attr($uid); ?>-q"
                                   name="oe_q"
                                   value="<?php echo esc_attr($recherche); ?>"
                                   placeholder="Poste, mot-clé, référence…">
                        </div>

                        <?php foreach ($filtres_tax as $cle => $f) : ?>

                            <?php if (empty($f['termes'])) { continue; } ?>

                            <?php if ($f['multiple']) : ?>

                                <fieldset class="oe-f-groupe">
                                    <legend><?php echo esc_html($f['titre']); ?></legend>

                                    <?php foreach ($f['termes'] as $terme) : ?>
                                        <label class="oe-f-check">
                                            <input type="checkbox"
                                                   name="<?php echo esc_attr($cle); ?>[]"
                                                   value="<?php echo esc_attr($terme->term_id); ?>"
                                                   <?php checked(in_array((int) $terme->term_id, $f['choisis'], true)); ?>>
                                            <span><?php echo esc_html($terme->name); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </fieldset>

                            <?php else : ?>

                                <div class="oe-f-groupe">
                                    <label for="<?php echo esc_attr($uid . '-' . $cle); ?>"><?php echo esc_html($f['titre']); ?></label>
                                    <select id="<?php echo esc_attr($uid . '-' . $cle); ?>" name="<?php echo esc_attr($cle); ?>">
                                        <option value="">Tous</option>
                                        <?php foreach ($f['termes'] as $terme) : ?>
                                            <option value="<?php echo esc_attr($terme->term_id); ?>"
                                                <?php selected(in_array((int) $terme->term_id, $f['choisis'], true)); ?>>
                                                <?php echo esc_html($terme->name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                            <?php endif; ?>

                        <?php endforeach; ?>

                        <?php foreach ($filtres_choix as $cle => $f) : ?>

                            <?php if (empty($f['choix'])) { continue; } ?>

                            <div class="oe-f-groupe">
                                <label for="<?php echo esc_attr($uid . '-' . $cle); ?>"><?php echo esc_html($f['titre']); ?></label>
                                <select id="<?php echo esc_attr($uid . '-' . $cle); ?>" name="<?php echo esc_attr($cle); ?>">
                                    <option value="">Tous</option>
                                    <?php foreach ($f['choix'] as $valeur => $libelle) : ?>
                                        <option value="<?php echo esc_attr($valeur); ?>"
                                            <?php selected((string) $valeur, $f['choisi']); ?>>
                                            <?php echo esc_html($libelle); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                        <?php endforeach; ?>

                        <div class="oe-f-actions">
                            <button type="submit" class="oe-f-btn">Appliquer</button>

                            <?php if ($nb_filtres) : ?>
                                <a class="oe-f-reset" href="<?php echo esc_url($url_reinit); ?>">Réinitialiser</a>
                            <?php endif; ?>
                        </div>

                    </form>

                </details>

            </aside>


            <!-- =============== RÉSULTATS =============== -->
            <div class="oe-listing-main">

                <?php if ($offres_query->have_posts()) : ?>

                    <p class="oe-listing-count">
                        <strong><?php echo esc_html($offres_query->found_posts); ?></strong>
                        <?php echo $offres_query->found_posts > 1 ? 'offres trouvées' : 'offre trouvée'; ?>
                    </p>

                    <div class="oe-listing-grid">

                        <?php while ($offres_query->have_posts()) :

                            $offres_query->the_post();

                            $offre_id = get_the_ID();

                            // Champs ACF
                            $reference       = get_field('reference', $offre_id);
                            $missions        = get_field('missions', $offre_id);
                            $experience      = get_field('niveau_dexperience', $offre_id);
                            $teletravail     = get_field('teletravail', $offre_id);
                            $salaire_min     = get_field('salaire_minimum', $offre_id);
                            $salaire_max     = get_field('salaire_maximum', $offre_id);
                            $salaire_visible = get_field('salaire_affiche', $offre_id);
                            $date_limite     = get_field('date_limite_de_candidature', $offre_id);

                            // Taxonomies
                            $contrats     = $recuperer_termes('type_de_contrat', $offre_id);
                            $lieux        = $recuperer_termes('lieu', $offre_id);
                            $departements = $recuperer_termes('departement', $offre_id);

                            // Salaire
                            $remuneration = $formatter_salaire($salaire_min, $salaire_max, $salaire_visible);

                            // Date limite
                            $date_limite_affichee = $formatter_date($date_limite);

                            // Extrait des missions
                            $extrait = wp_trim_words(
                                wp_strip_all_tags(strip_shortcodes((string) $missions)),
                                25,
                                '...'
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

                                    <?php if ($experience !== '' && $experience !== null && $experience !== false) : ?>
                                        <div class="oe-offre-info">
                                            <span>🎯</span>
                                            <span><?php echo esc_html(is_array($experience) ? ($experience['label'] ?? '') : $experience); ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($teletravail !== '' && $teletravail !== null && $teletravail !== false) : ?>
                                        <div class="oe-offre-info">
                                            <span>🏠</span>
                                            <span><?php echo esc_html(is_array($teletravail) ? ($teletravail['label'] ?? '') : $teletravail); ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($remuneration) : ?>
                                        <div class="oe-offre-info oe-info-salaire">
                                            <span>💶</span>
                                            <span><?php echo esc_html($remuneration); ?></span>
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

                                    <a class="oe-offre-link" href="<?php the_permalink(); ?>">
                                        Voir l'offre
                                        <span aria-hidden="true">→</span>
                                    </a>

                                </div>

                            </article>

                        <?php endwhile; ?>

                    </div>

                    <?php
                    $pagination = paginate_links(array(
                        'base'      => add_query_arg('oe_pg', '%#%'),
                        'format'    => '',
                        'current'   => $page_courante,
                        'total'     => $offres_query->max_num_pages,
                        'prev_text' => '←',
                        'next_text' => '→',
                    ));

                    if ($pagination) :
                        ?>
                        <nav class="oe-listing-pagination" aria-label="Pagination des offres">
                            <?php echo $pagination; ?>
                        </nav>
                    <?php endif; ?>

                <?php else : ?>

                    <div class="oe-listing-empty">

                        <span class="oe-empty-icon"><?php echo $nb_filtres ? '🔍' : '📋'; ?></span>

                        <?php if ($nb_filtres) : ?>

                            <h3>Aucune offre ne correspond</h3>

                            <p>
                                Essayez de retirer un filtre ou de modifier votre recherche.
                            </p>

                            <a class="oe-f-btn oe-f-btn-lien" href="<?php echo esc_url($url_reinit); ?>">
                                Réinitialiser les filtres
                            </a>

                        <?php else : ?>

                            <h3>Aucune offre disponible</h3>

                            <p>
                                Nous n'avons actuellement aucune offre d'emploi à proposer.
                                Revenez prochainement pour découvrir nos nouvelles opportunités.
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<script>
(function () {
    var d = document.getElementById('<?php echo esc_js($uid); ?>');
    if (!d) { return; }

    var mq = window.matchMedia('(min-width: 981px)');

    // Sur grand écran le panneau reste ouvert ; sur mobile il se replie
    function sync() { if (mq.matches) { d.open = true; } }
    sync();
    if (mq.addEventListener) { mq.addEventListener('change', sync); }

    // Applique les filtres dès qu'on change une liste ou une case
    var form = d.querySelector('form');
    d.querySelectorAll('select, input[type="checkbox"]').forEach(function (el) {
        el.addEventListener('change', function () { form.submit(); });
    });
})();
</script>

<?php
wp_reset_postdata();