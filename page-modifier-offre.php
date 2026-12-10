<?php
/**
 * Template Name: Espace RH - Modifier Offre
 */

// 1. Sécurité : uniquement RH et Admin
if (!is_user_logged_in()) {
    wp_redirect(home_url('/connexion-rh/'));
    exit;
}

if (!oe_est_autorise_rh()) {
    wp_die('Accès refusé.');
}

// 2. Obligatoire TOUT EN HAUT avant get_header() pour que ACF sauvegarde la modification
if (function_exists('acf_form_head')) {
    acf_form_head();
}

get_header('rh');

$offre_id = isset($_GET['offre_id']) ? intval($_GET['offre_id']) : 0;
$post_offre = $offre_id ? get_post($offre_id) : null;
?>

<div class="oe-dashboard">
    <p><a href="<?php echo esc_url(home_url('/espace-rh/')); ?>" class="oe-btn-sm oe-btn-toggle">← Retour au tableau de bord RH</a></p>

    <?php if (!$post_offre) : ?>
        <div class="oe-alert-error">
            Offre introuvable (ID manquant ou invalide).
        </div>
    <?php else : ?>
        <div class="oe-dashboard-header">
            <div>
                <h1>Modifier l’offre : <?php echo esc_html($post_offre->post_title); ?></h1>
                <p class="oe-subtitle">Modifiez les informations ci-dessous puis cliquez sur enregistrer.</p>
            </div>
        </div>

        <?php
        acf_form([
            'post_id'      => $offre_id,
            'post_title'   => true,
            'post_content' => false, // Passe à false si ta description est dans un champ ACF
            'submit_value' => 'Enregistrer les modifications',
            'return'       => add_query_arg('msg', 'modif_ok', home_url('/espace-rh/')),
        ]);
        ?>
    <?php endif; ?>
</div>

<?php get_footer('rh'); ?>
