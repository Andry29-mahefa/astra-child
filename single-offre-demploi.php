
<?php
get_header();

while (have_posts()) :
    the_post();

    $post_id = get_the_ID();

    /* =========================================
       1. ICÔNES SVG PROFESSIONNELLES
    ========================================= */

    $oe_icon = function ($name, $class = '') {

        $icons = array(

            'file' => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 10h8M8 14h5"/>',

            'map-pin' => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',

            'building' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 21V9h6v12M7 7h.01M17 7h.01M7 11h.01M17 11h.01"/>',

            'target' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',

            'home' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1Z"/>',

            'wallet' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 9h18M16 14h.01M7 5V3h12"/>',

            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',

            'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',

            'clock' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',

            'rocket' => '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09Z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 3c0 2.72-.78 7.5-5.05 11A22 22 0 0 1 12 15Z"/>',

            'check' => '<path d="m5 12 4 4L19 6"/>',

            'briefcase' => '<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18"/>',

            'external-link' => '<path d="M15 3h6v6M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',

            'user' => '<circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/>',

            'check-circle' => '<circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/>',

            'arrow-right' => '<path d="M5 12h14M12 5l7 7-7 7"/>',

            'info' => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>',
        );

        if (!isset($icons[$name])) {
            return '';
        }

        $svg = '<svg class="oe-icon ' . esc_attr($class) . '"
            xmlns="http://www.w3.org/2000/svg"
            width="20"
            height="20"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true">'
            . $icons[$name] .
        '</svg>';

        return wp_kses($svg, array(
            'svg' => array(
                'class' => true,
                'xmlns' => true,
                'width' => true,
                'height' => true,
                'viewBox' => true,
                'fill' => true,
                'stroke' => true,
                'stroke-width' => true,
                'stroke-linecap' => true,
                'stroke-linejoin' => true,
                'aria-hidden' => true,
            ),
            'rect' => array(
                'x' => true, 'y' => true,
                'width' => true, 'height' => true,
                'rx' => true, 'ry' => true,
            ),
            'path' => array('d' => true),
            'circle' => array(
                'cx' => true, 'cy' => true,
                'r' => true,
            ),
        ));
    };


    /* =========================================
       2. CHAMPS ACF
    ========================================= */

    $reference = get_field('reference', $post_id);

    $missions = get_field('missions', $post_id);

    $profil = get_field('profil_recherche', $post_id);

    $avantages = get_field('avantages', $post_id);

    $experience = get_field('niveau_experience', $post_id);

    $salaire_min = get_field('salaire_minimum', $post_id);

    $salaire_max = get_field('salaire_maximum', $post_id);

    $salaire_visible = get_field('salaire_affiche', $post_id);

    $teletravail = get_field('teletravail', $post_id);

    $date_debut = get_field('date_de_debut_souhaitee', $post_id);

    $date_limite = get_field('date_limite_de_candidature', $post_id);

    $email_cand = get_field('e-mail_de_candidature', $post_id);

    // Compatibilité avec un ancien nom de champ
    if (!$email_cand) {
        $email_cand = get_field('email_candidature', $post_id);
    }

    $email_cand = is_email($email_cand) ? $email_cand : '';

    $lien_externe = get_field('lien_de_candidature_externe', $post_id);


    /* =========================================
       3. TAXONOMIES
    ========================================= */

    $contrats = get_the_terms($post_id, 'type_de_contrat');

    $lieux = get_the_terms($post_id, 'lieu');

    $departements = get_the_terms($post_id, 'departement');

    $contrats = ($contrats && !is_wp_error($contrats)) ? $contrats : array();

    $lieux = ($lieux && !is_wp_error($lieux)) ? $lieux : array();

    $departements = ($departements && !is_wp_error($departements)) ? $departements : array();


    /* =========================================
       4. INFORMATIONS DES TAXONOMIES
    ========================================= */

    $terme_infos = function ($term, $icone_defaut) use ($oe_icon) {

        $lien = get_term_link($term);

        $icone = function_exists('get_field')
            ? get_field('icone', $term)
            : '';

        $couleur = function_exists('get_field')
            ? get_field('couleur', $term)
            : '';

        return array(
            'nom' => $term->name,
            'lien' => is_wp_error($lien) ? '' : $lien,
            'desc' => trim(wp_strip_all_tags(
                term_description($term->term_id, $term->taxonomy)
            )),
            'icone' => ($icone && is_string($icone))
                ? $icone
                : $icone_defaut,
            'couleur' => (
                $couleur &&
                preg_match('/^#[0-9a-fA-F]{3,8}$/', $couleur)
            ) ? $couleur : '',
            'count' => (int) $term->count,
        );
    };


    /* =========================================
       5. AFFICHAGE DES BADGES
    ========================================= */

    $rendre_badges = function (
        $terms,
        $classe,
        $icone_defaut
    ) use ($terme_infos, $oe_icon) {

        foreach ($terms as $term) {

            $info = $terme_infos($term, $icone_defaut);

            $style = $info['couleur']
                ? ' style="--oe-badge:' . esc_attr($info['couleur']) . ';"'
                : '';

            $title = $info['desc']
                ? ' title="' . esc_attr($info['desc']) . '"'
                : '';

            $tag = $info['lien'] ? 'a' : 'span';

            $href = $info['lien']
                ? ' href="' . esc_url($info['lien']) . '"'
                : '';

            echo '<' . $tag . $href .
                ' class="oe-badge ' . esc_attr($classe) . '"' .
                $style . $title . '>';

            echo '<span class="oe-badge-ico">';

            echo $oe_icon($icone_defaut);

            echo '</span>';

            echo esc_html($info['nom']);

            echo '</' . $tag . '>';
        }
    };


    /* =========================================
       6. GESTION DES DATES
    ========================================= */

    $normaliser_date = function ($date) {

        if (empty($date)) {
            return false;
        }

        $date = trim((string) $date);

        $formats = array(
            'Ymd',
            'Y-m-d',
            'd/m/Y',
            'd-m-Y',
        );

        foreach ($formats as $format) {

            $objet = DateTime::createFromFormat('!' . $format, $date);

            if ($objet && $objet->format($format) === $date) {
                return $objet;
            }
        }

        return false;
    };

    $formatter_date = function ($date) use ($normaliser_date) {

        $objet = $normaliser_date($date);

        return $objet
            ? wp_date('d/m/Y', $objet->getTimestamp())
            : '';
    };


    /* =========================================
       7. VÉRIFICATION DE L'EXPIRATION
    ========================================= */

    $est_expiree = false;

    $date_limite_objet = $normaliser_date($date_limite);

    if ($date_limite_objet) {

        $date_limite_comparable = $date_limite_objet->format('Y-m-d');

        $aujourdhui = current_time('Y-m-d');

        if ($date_limite_comparable < $aujourdhui) {
            $est_expiree = true;
        }
    }

    $date_debut_affichee = $formatter_date($date_debut);

    $date_limite_affichee = $formatter_date($date_limite);


    /* =========================================
       8. RÉMUNÉRATION
    ========================================= */

    $remuneration = '';

    $salaire_visible = in_array(
        $salaire_visible,
        array(true, 1, '1', 'yes', 'oui'),
        true
    );

    $a_salaire_min = $salaire_min !== '' && $salaire_min !== null;

    $a_salaire_max = $salaire_max !== '' && $salaire_max !== null;

    if ($salaire_visible && ($a_salaire_min || $a_salaire_max)) {

        $fmt = function ($nombre) {
            return number_format((float) $nombre, 0, ',', ' ');
        };

        if ($a_salaire_min && $a_salaire_max) {

            $remuneration = $fmt($salaire_min) .
                ' – ' . $fmt($salaire_max) . ' € / an';

        } elseif ($a_salaire_min) {

            $remuneration = 'À partir de ' .
                $fmt($salaire_min) . ' € / an';

        } else {

            $remuneration = "Jusqu'à " .
                $fmt($salaire_max) . ' € / an';
        }
    }


    /* =========================================
       9. DÉTAILS DES TAXONOMIES
    ========================================= */

    $details_termes = array();

    $groupes = array(
        array($contrats, 'file', 'Type de contrat'),
        array($lieux, 'map-pin', 'Lieu'),
        array($departements, 'building', 'Département'),
    );

    foreach ($groupes as $groupe) {

        foreach ($groupe[0] as $term) {

            $info = $terme_infos($term, $groupe[1]);

            if ($info['desc']) {

                $info['groupe'] = $groupe[2];

                $details_termes[] = $info;
            }
        }
    }

    ?>

    <style>

        /* =====================================
           VARIABLES
        ===================================== */

        .oe-single {
            --oe-primary: #2563eb;
            --oe-primary-dark: #1d4ed8;
            --oe-ink: #0f172a;
            --oe-muted: #64748b;
            --oe-line: #e2e8f0;
            --oe-bg: #f8fafc;
            --oe-radius: 16px;

            max-width: 1100px;
            margin: 2rem auto 4rem;
            padding: 0 1rem;

            color: var(--oe-ink);
            line-height: 1.65;
        }

        .oe-single *,
        .oe-single *::before,
        .oe-single *::after {
            box-sizing: border-box;
        }

        .oe-icon {
            display: inline-block;
            width: 26px;
            height: 26px;
            flex-shrink: 0;
            vertical-align: middle;
        }


        /* =====================================
           HERO
        ===================================== */

        .oe-hero {
            position: relative;
            overflow: hidden;

            padding: 2.5rem 2rem;

            border-radius: var(--oe-radius);

            background: linear-gradient(
                135deg,
                #1e3a8a 0%,
                #2563eb 55%,
                #38bdf8 100%
            );

            color: #fff;
            margin-bottom: 2rem;

            box-shadow: 0 20px 40px -20px rgba(37, 99, 235, .6);
        }

        .oe-hero::after {
            content: "";

            position: absolute;
            right: -80px;
            top: -80px;

            width: 280px;
            height: 280px;

            border-radius: 50%;

            background: rgba(255, 255, 255, .08);

            pointer-events: none;
        }

        .oe-ref {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            font-size: .8rem;
            letter-spacing: .04em;
            text-transform: uppercase;

            background: rgba(255, 255, 255, .16);

            padding: 6px 13px;
            border-radius: 999px;

            margin-bottom: 1rem;
        }

        .oe-ref .oe-icon {
            width: 26px;
            height: 26px;
        }

        .oe-titre {
            position: relative;
            z-index: 1;

            margin: 0 0 1.25rem;

            font-size: clamp(1.7rem, 4vw, 2.6rem);
            line-height: 1.15;

            color: #fff;
        }

        a.oe-btn {
    margin-bottom: 30px !important;
}
        
        .oe-badges {
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;

            position: relative;
            z-index: 1;
        }

        .oe-badge {
            display: inline-flex;
            align-items: center;
            gap: .45rem;

            padding: 7px 14px;

            border-radius: 999px;

            font-size: .85rem;
            font-weight: 600;

            background: rgba(255, 255, 255, .16);
            color: #fff;

            text-decoration: none;

            border: 1px solid rgba(255, 255, 255, .28);

            transition: background .2s, transform .2s;
        }

        .oe-badge-ico {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oe-badge-ico .oe-icon {
            width: 26px;
            height: 26px;
        }

        a.oe-badge:hover {
            background: rgba(255, 255, 255, .3);
            transform: translateY(-1px);
            color: #fff;
        }

        .oe-badge-contrat {
            background: #fff;
            color: #1e40af;
            border-color: #fff;
        }

        a.oe-badge-contrat:hover {
            background: #eff6ff;
            color: #1e40af;
        }

        .oe-badge[style] {
            border-color: var(--oe-badge);
        }

        .oe-expiree-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            margin-left: .5rem;

            background: #fecaca;
            color: #991b1b;

            padding: 5px 12px;
            border-radius: 999px;

            font-size: .8rem;
            font-weight: 700;
        }


        /* =====================================
           LAYOUT
        ===================================== */
        
        .oe-single {
    padding: 100px 0px !important;
}

        .oe-layout {
            display: grid;

            grid-template-columns: minmax(0, 1fr) 320px;

            gap: 2rem;
            align-items: start;
        }

        .oe-contenu {
            min-width: 0;
        }

        .oe-sidebar {
            position: sticky;
            top: 1.5rem;
        }


        /* =====================================
           CARTES
        ===================================== */

        .oe-card {
            background: #fff;

            border: 1px solid var(--oe-line);
            border-radius: var(--oe-radius);

            padding: 1.75rem;
            margin-bottom: 1.5rem;

            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        }

        .oe-card h2 {
            margin: 0 0 1.25rem;

            font-size: 1.25rem;

            display: flex;
            align-items: center;
            gap: .65rem;

            color: var(--oe-ink);
        }

        .oe-card h2::before {
            content: "";

            width: 4px;
            height: 1.2em;

            border-radius: 4px;

            background: var(--oe-primary);
        }

        .oe-richtext > *:first-child {
            margin-top: 0;
        }

        .oe-richtext > *:last-child {
            margin-bottom: 0;
        }

        .oe-richtext {
            color: #475569;
        }


        /* =====================================
           AVANTAGES
        ===================================== */

        .oe-avantages {
            list-style: none;

            margin: 0;
            padding: 0;

            display: grid;
            gap: .7rem;
        }

        .oe-avantages li {
            position: relative;

            display: flex;
            align-items: flex-start;
            gap: 12px;

            padding: .7rem .9rem;

            background: var(--oe-bg);
            border-radius: 10px;

            color: #334155;
        }

        .oe-avantages .oe-icon {
            width: 26px;
            height: 26px;

            color: #16a34a;

            margin-top: 3px;
        }


        /* =====================================
           DÉTAILS TAXONOMIES
        ===================================== */

        .oe-termes {
            display: grid;
            gap: .9rem;
        }

        .oe-terme {
            display: flex;
            align-items: flex-start;
            gap: .9rem;

            padding: 1rem;

            border-radius: 12px;

            background: var(--oe-bg);

            border: 1px solid var(--oe-line);
            border-left: 4px solid var(--oe-primary);
        }

        .oe-terme-ico {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 42px;
            height: 42px;

            flex-shrink: 0;

            border-radius: 10px;

            background: #eff6ff;
            color: var(--oe-primary);
        }

        .oe-terme-ico .oe-icon {
            width: 21px;
            height: 21px;
        }

        .oe-terme-groupe {
            display: block;

            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .05em;

            color: var(--oe-muted);
        }

        .oe-terme-nom {
            font-weight: 700;
            margin: .15rem 0;
            color: var(--oe-ink);
        }

        .oe-terme-nom a {
            color: inherit;
            text-decoration: none;
        }

        .oe-terme-nom a:hover {
            color: var(--oe-primary);
        }

        .oe-terme-desc {
            margin: .2rem 0 0;

            color: #475569;
            font-size: .92rem;
        }

        .oe-terme-count {
            font-size: .78rem;
            color: var(--oe-muted);

            margin-top: .35rem;
        }


        /* =====================================
           SIDEBAR
        ===================================== */

        .oe-recap {
            list-style: none;

            margin: 0;
            padding: 0;

            display: grid;
            gap: 1.15rem;
        }

        .oe-recap li {
            display: flex;
            align-items: flex-start;
            gap: .8rem;
        }

        .oe-recap-ico {
            display: flex;
            align-items: center;
            justify-content: center;

            flex: 0 0 42px;
            height: 42px;

            border-radius: 11px;

            background: #eff6ff;
            color: var(--oe-primary);
        }

        .oe-recap-ico .oe-icon {
            width: 26px;
            height: 26px;
        }

        .oe-recap-label {
            display: block;

            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .05em;

            color: var(--oe-muted);

            margin-bottom: 2px;
        }

        .oe-recap-val {
            display: block;

            font-weight: 600;
            font-size: .9rem;

            color: var(--oe-ink);
            overflow-wrap: anywhere;
        }

        .oe-recap-val a {
            color: var(--oe-primary);
            text-decoration: none;
        }

        .oe-recap-val a:hover {
            text-decoration: underline;
        }


        /* =====================================
           BOUTONS
        ===================================== */

        .oe-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            width: 100%;

            text-align: center;

            border: 0;
            cursor: pointer;

            background: var(--oe-primary);
            color: #fff !important;

            padding: 14px 24px;

            border-radius: 12px;

            font-weight: 700;
            font-size: 1rem;

            text-decoration: none !important;

            box-shadow: 0 10px 20px -10px rgba(37, 99, 235, .8);

            transition: background .2s, transform .2s;
        }

        .oe-btn .oe-icon {
            width: 26px;
            height: 26px;
        }

        .oe-btn:hover {
            background: var(--oe-primary-dark);
            transform: translateY(-2px);
            color: #fff !important;
        }

        .oe-btn-disabled {
            background: #cbd5e1;
            box-shadow: none;
            pointer-events: none;
        }

        .oe-btn-alt {
            background: #fff;
            color: var(--oe-primary) !important;

            border: 2px solid var(--oe-primary);

            box-shadow: none;
        }

        .oe-btn-alt:hover {
            background: #eff6ff;
            color: var(--oe-primary-dark) !important;
        }


        /* =====================================
           CANDIDATURE
        ===================================== */

        .oe-candidature-box {
            scroll-margin-top: 2rem;
        }

        .oe-expiree {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            padding: 1.25rem;

            background: #fef2f2;
            color: #991b1b;

            border-radius: 12px;

            font-weight: 600;
            text-align: center;
        }

        .oe-expiree .oe-icon {
            width: 21px;
            height: 21px;
        }

        .oe-postuler {
            text-align: center;
        }

        .oe-postuler-limite {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            margin: 0 0 1.5rem;

            color: #475569;
        }

        .oe-postuler-limite .oe-icon {
            color: var(--oe-primary);
        }

        .oe-postuler-actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .oe-postuler-actions .oe-btn {
            width: auto;
            min-width: 280px;
        }

        .oe-postuler-mail {
            margin: 0;

            font-size: .92rem;
            color: var(--oe-muted);
        }

        .oe-postuler-mail a {
            color: var(--oe-primary);
            font-weight: 600;
        }


        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 880px) {

            .oe-layout {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .oe-sidebar {
                position: static;
            }

        }

        @media (max-width: 600px) {

            .oe-single {
                margin-top: 1rem;
                padding: 0 .8rem;
            }

            .oe-hero {
                padding: 1.7rem 1.3rem;
                border-radius: 13px;
            }

            .oe-titre {
                font-size: 1.8rem;
            }

            .oe-card {
                padding: 1.25rem;
                border-radius: 13px;
            }

            .oe-badge {
                font-size: .78rem;
                padding: 6px 10px;
            }

            .oe-postuler-actions .oe-btn {
                width: 100%;
                min-width: 0;
            }

        }


        /* =====================================
           ACCESSIBILITÉ
        ===================================== */

        @media (prefers-reduced-motion: reduce) {

            .oe-single *,
            .oe-single *::before,
            .oe-single *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }

        }

    </style>


    <!-- =====================================
         CONTENU PRINCIPAL
    ===================================== -->

    <main id="primary" class="oe-single">

        <article id="post-<?php echo esc_attr($post_id); ?>"
                 class="oe-fiche-offre">


            <!-- =================================
                 HERO
            ================================== -->

            <header class="oe-hero">

                <?php if ($reference) : ?>

                    <span class="oe-ref">

                        <?php echo $oe_icon('file'); ?>

                        Réf. <?php echo esc_html($reference); ?>

                    </span>

                <?php endif; ?>


                <?php if ($est_expiree) : ?>

                    <span class="oe-expiree-tag">

                        <?php echo $oe_icon('clock'); ?>

                        Offre expirée

                    </span>

                <?php endif; ?>


                <h1 class="oe-titre">
                    <?php the_title(); ?>
                </h1>


                <div class="oe-badges">

                    <?php

                    $rendre_badges(
                        $contrats,
                        'oe-badge-contrat',
                        'file'
                    );

                    $rendre_badges(
                        $lieux,
                        'oe-badge-lieu',
                        'map-pin'
                    );

                    $rendre_badges(
                        $departements,
                        'oe-badge-dept',
                        'building'
                    );

                    ?>

                </div>

            </header>


            <!-- =================================
                 LAYOUT
            ================================== -->

            <div class="oe-layout">


                <!-- COLONNE PRINCIPALE -->

                <div class="oe-contenu">


                    <!-- MISSIONS -->

                    <?php if ($missions) : ?>

                        <section class="oe-card">

                            <h2>
                                Missions
                            </h2>

                            <div class="oe-richtext">

                                <?php echo wp_kses_post($missions); ?>

                            </div>

                        </section>

                    <?php endif; ?>


                    <!-- PROFIL RECHERCHÉ -->

                    <?php if ($profil) : ?>

                        <section class="oe-card">

                            <h2>
                                Profil recherché
                            </h2>

                            <div class="oe-richtext">

                                <?php echo wp_kses_post($profil); ?>

                            </div>

                        </section>

                    <?php endif; ?>


                    <!-- AVANTAGES -->

                    <?php if ($avantages) : ?>

                        <section class="oe-card">

                            <h2>
                                Avantages
                            </h2>

                            <ul class="oe-avantages">

                                <?php

                                $lignes_avantages = preg_split(
                                    '/\r\n|\r|\n/',
                                    (string) $avantages
                                );

                                $lignes_avantages = array_filter(
                                    array_map('trim', $lignes_avantages)
                                );

                                foreach ($lignes_avantages as $avantage) :

                                ?>

                                    <li>

                                        <?php echo $oe_icon('check-circle'); ?>

                                        <span>
                                            <?php echo esc_html($avantage); ?>
                                        </span>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        </section>

                    <?php endif; ?>


                    <!-- INFORMATIONS TAXONOMIES -->

                    <?php if ($details_termes) : ?>

                        <section class="oe-card">

                            <h2>
                                En savoir plus
                            </h2>

                            <div class="oe-termes">

                                <?php foreach ($details_termes as $detail) : ?>

                                    <div class="oe-terme"
                                        <?php
                                        echo $detail['couleur']
                                            ? 'style="border-left-color:' . esc_attr($detail['couleur']) . ';"'
                                            : '';
                                        ?>>

                                        <span class="oe-terme-ico">

                                            <?php
                                            echo $oe_icon($detail['icone']);
                                            ?>

                                        </span>

                                        <div>

                                            <span class="oe-terme-groupe">

                                                <?php echo esc_html($detail['groupe']); ?>

                                            </span>

                                            <p class="oe-terme-nom">

                                                <?php if ($detail['lien']) : ?>

                                                    <a href="<?php echo esc_url($detail['lien']); ?>">

                                                        <?php echo esc_html($detail['nom']); ?>

                                                    </a>

                                                <?php else : ?>

                                                    <?php echo esc_html($detail['nom']); ?>

                                                <?php endif; ?>

                                            </p>

                                            <p class="oe-terme-desc">

                                                <?php echo esc_html($detail['desc']); ?>

                                            </p>

                                            <?php if ($detail['count'] > 1) : ?>

                                                <div class="oe-terme-count">

                                                    <?php echo esc_html($detail['count']); ?>

                                                    offres associées

                                                </div>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        </section>

                    <?php endif; ?>


                </div>


                <!-- =================================
                     SIDEBAR
                ================================== -->

                <aside class="oe-sidebar">

                    <section class="oe-card">

                        <h2>
                            L'essentiel
                        </h2>

                        <ul class="oe-recap">


                            <!-- CONTRAT -->

                            <?php if ($contrats) : ?>

                                <li>

                                    <span class="oe-recap-ico">

                                        <?php echo $oe_icon('briefcase'); ?>

                                    </span>

                                    <div>

                                        <span class="oe-recap-label">
                                            Contrat
                                        </span>

                                        <span class="oe-recap-val">

                                            <?php

                                            echo esc_html(
                                                implode(
                                                    ', ',
                                                    wp_list_pluck($contrats, 'name')
                                                )
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </li>

                            <?php endif; ?>


                            <!-- LOCALISATION -->

                            <?php if ($lieux || $departements) : ?>

                                <li>

                                    <span class="oe-recap-ico">

                                        <?php echo $oe_icon('map-pin'); ?>

                                    </span>

                                    <div>

                                        <span class="oe-recap-label">
                                            Localisation
                                        </span>

                                        <span class="oe-recap-val">

                                            <?php

                                            $localisations = array_merge(
                                                wp_list_pluck($lieux, 'name'),
                                                wp_list_pluck($departements, 'name')
                                            );

                                            echo esc_html(
                                                implode(', ', $localisations)
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </li>

                            <?php endif; ?>


                            <!-- EXPÉRIENCE -->

                            <?php if ($experience !== '' && $experience !== null) : ?>

                                <li>

                                    <span class="oe-recap-ico">

                                        <?php echo $oe_icon('target'); ?>

                                    </span>

                                    <div>

                                        <span class="oe-recap-label">
                                            Niveau d'expérience
                                        </span>

                                        <span class="oe-recap-val">

                                            <?php echo esc_html($experience); ?>

                                        </span>

                                    </div>

                                </li>

                            <?php endif; ?>


                            <!-- TÉLÉTRAVAIL -->

                            <?php if ($teletravail !== '' && $teletravail !== null && $teletravail !== false) : ?>

                                <li>

                                    <span class="oe-recap-ico">

                                        <?php echo $oe_icon('home'); ?>

                                    </span>

                                    <div>

                                        <span class="oe-recap-label">
                                            Télétravail
                                        </span>

                                        <span class="oe-recap-val">

                                            <?php echo esc_html($teletravail); ?>

                                        </span>

                                    </div>

                                </li>

                            <?php endif; ?>


                            <!-- SALAIRE -->

                            <?php if ($remuneration) : ?>

                                <li>

                                    <span class="oe-recap-ico">

                                        <?php echo $oe_icon('wallet'); ?>

                                    </span>

                                    <div>

                                        <span class="oe-recap-label">
                                            Rémunération
                                        </span>

                                        <span class="oe-recap-val">

                                            <?php echo esc_html($remuneration); ?>

                                        </span>

                                    </div>

                                </li>

                            <?php endif; ?>


                            <!-- EMAIL -->

                            <?php if ($email_cand) : ?>

                                <li>

                                    <span class="oe-recap-ico">

                                        <?php echo $oe_icon('mail'); ?>

                                    </span>

                                    <div>

                                        <span class="oe-recap-label">
                                            E-mail de candidature
                                        </span>

                                        <span class="oe-recap-val">

                                            <a href="mailto:<?php echo esc_attr(antispambot($email_cand)); ?>">

                                                <?php echo esc_html(antispambot($email_cand)); ?>

                                            </a>

                                        </span>

                                    </div>

                                </li>

                            <?php endif; ?>


                            <!-- DATE DE DÉBUT -->

                            <?php if ($date_debut_affichee) : ?>

                                <li>

                                    <span class="oe-recap-ico">

                                        <?php echo $oe_icon('rocket'); ?>

                                    </span>

                                    <div>

                                        <span class="oe-recap-label">
                                            Date de début souhaitée
                                        </span>

                                        <span class="oe-recap-val">

                                            <?php echo esc_html($date_debut_affichee); ?>

                                        </span>

                                    </div>

                                </li>

                            <?php endif; ?>


                            <!-- DATE LIMITE -->

                            <?php if ($date_limite_affichee) : ?>

                                <li>

                                    <span class="oe-recap-ico">

                                        <?php echo $oe_icon('calendar'); ?>

                                    </span>

                                    <div>

                                        <span class="oe-recap-label">
                                            Date limite de candidature
                                        </span>

                                        <span class="oe-recap-val">

                                            <?php echo esc_html($date_limite_affichee); ?>

                                        </span>

                                    </div>

                                </li>

                            <?php endif; ?>


                        </ul>

                    </section>


                    <!-- BOUTON POSTULER -->

                    <?php if ($est_expiree) : ?>

                        <span class="oe-btn oe-btn-disabled">

                            <?php echo $oe_icon('clock'); ?>

                            Offre expirée

                        </span>

                    <?php elseif ($email_cand || $lien_externe) : ?>

                        <a class="oe-btn" href="#candidature">

                            <?php echo $oe_icon('mail'); ?>

                            Comment postuler

                            <?php echo $oe_icon('arrow-right'); ?>

                        </a>

                    <?php endif; ?>


                </aside>

            </div>


            <!-- =================================
                 CANDIDATURE
            ================================== -->

            <section class="oe-card oe-candidature-box"
                     id="candidature">

                <h2>
                    Postuler à cette offre
                </h2>


                <?php if ($est_expiree) : ?>

                    <div class="oe-expiree">

                        <?php echo $oe_icon('info'); ?>

                        Cette offre n'est plus disponible.

                    </div>


                <?php elseif ($email_cand || $lien_externe) : ?>

                    <div class="oe-postuler">


                        <?php if ($date_limite_affichee) : ?>

                            <p class="oe-postuler-limite">

                                <?php echo $oe_icon('calendar'); ?>

                                Date limite de candidature :

                                <strong>
                                    <?php echo esc_html($date_limite_affichee); ?>
                                </strong>

                            </p>

                        <?php endif; ?>


                        <div class="oe-postuler-actions">


                            <!-- CANDIDATURE EMAIL -->

                            <?php if ($email_cand) :

                                $sujet = 'Candidature : ' .
                                    get_the_title() .
                                    ($reference ? ' (' . $reference . ')' : '');

                            ?>

                                <a class="oe-btn"
                                   href="<?php
                                   echo esc_url(
                                       'mailto:' .
                                       $email_cand .
                                       '?subject=' .
                                       rawurlencode($sujet)
                                   );
                                   ?>">

                                    <?php echo $oe_icon('mail'); ?>

                                    Postuler par e-mail

                                </a>


                                <p class="oe-postuler-mail">

                                    Envoyez votre CV et votre lettre de motivation à

                                    <a href="mailto:<?php echo esc_attr(antispambot($email_cand)); ?>">

                                        <?php echo esc_html(antispambot($email_cand)); ?>

                                    </a>

                                </p>

                            <?php endif; ?>


                            <!-- CANDIDATURE EXTERNE -->

                            <?php if ($lien_externe && wp_http_validate_url($lien_externe)) : ?>

                                <a class="oe-btn oe-btn-alt"
                                   href="<?php echo esc_url($lien_externe); ?>"
                                   target="_blank"
                                   rel="noopener noreferrer">

                                    <?php echo $oe_icon('external-link'); ?>

                                    Postuler sur le site externe

                                </a>

                            <?php endif; ?>


                        </div>

                    </div>


                <?php else : ?>

                    <p>
                        Aucun moyen de candidature n'a été renseigné pour cette offre.
                    </p>

                <?php endif; ?>


            </section>


        </article>

    </main>


<?php
endwhile;

get_footer();
