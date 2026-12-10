<?php
/**
 * Template Name: Espace RH - Dashboard CRUD
 */

// 1. Sécurité : uniquement RH et Admin
if (!is_user_logged_in()) {
    wp_redirect(home_url('/connexion-rh/'));
    exit;
}

if (!oe_est_autorise_rh()) {
    wp_die('Accès refusé. <a href="' . esc_url(wp_logout_url(home_url('/connexion-rh/'))) . '">Changer de compte</a>');
}

// 2. Traitement des actions CRUD rapides (Publier, Dépublier, Supprimer)
if (isset($_GET['action'], $_GET['offre_id'], $_GET['_wpnonce'])) {
    $offre_id = intval($_GET['offre_id']);
    if (wp_verify_nonce($_GET['_wpnonce'], 'oe_crud_' . $offre_id)) {
        if ($_GET['action'] === 'depublier') {
            wp_update_post(['ID' => $offre_id, 'post_status' => 'draft']);
        } elseif ($_GET['action'] === 'publier') {
            wp_update_post(['ID' => $offre_id, 'post_status' => 'publish']);
        } elseif ($_GET['action'] === 'supprimer') {
            wp_trash_post($offre_id);
        }
        wp_redirect(add_query_arg('msg', $_GET['action'], home_url('/espace-rh/')));
        exit;
    }
}

// Appel du header privé RH
get_header('rh');

// 3. Requête CRUD (Read) : récupère toutes les offres
$query = new WP_Query([
    'post_type'      => 'offre-demploi', // Vérifie que c'est bien ton slug CPT exact
    'post_status'    => ['publish', 'draft'],
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);
?>

<div class="oe-dashboard">
    <?php if (isset($_GET['msg'])) : ?>
        <div class="oe-alert-success">
            <?php
            if ($_GET['msg'] === 'supprimer') echo 'L’offre a bien été supprimée.';
            elseif ($_GET['msg'] === 'depublier') echo 'L’offre a été passée en brouillon.';
            elseif ($_GET['msg'] === 'publier') echo 'L’offre est maintenant en ligne.';
            else echo 'Opération enregistrée avec succès.';
            ?>
        </div>
    <?php endif; ?>

    <div class="oe-dashboard-header">
        <div>
            <h1>Tableau de bord des offres</h1>
            <p class="oe-subtitle">Gérez, modifiez ou publiez vos annonces de recrutement.</p>
        </div>
        <a href="<?php echo esc_url(home_url('/ajouteemploi/')); ?>" class="oe-btn oe-btn-primary">+ Créer une offre</a>
    </div>

    <div class="oe-table-responsive">
        <table class="oe-table">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Intitulé du poste</th>
                    <th>Date limite</th>
                    <th>Statut</th>
                    <th>Actions CRUD</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post();
                    $id     = get_the_ID();
                    $ref    = get_field('reference', $id);
                    $limite = get_field('date_limite_de_candidature', $id);
                    $statut = get_post_status($id);
                    $nonce  = wp_create_nonce('oe_crud_' . $id);
                ?>
                <tr>
                    <td><strong><?php echo esc_html($ref ?: 'N/A'); ?></strong></td>
                    <td>
                        <a href="<?php the_permalink(); ?>" target="_blank" class="oe-post-title">
                            <?php the_title(); ?> ↗
                        </a>
                    </td>
                    <td><?php echo esc_html($limite ?: '-'); ?></td>
                    <td>
                        <?php if ($statut === 'publish') : ?>
                            <span class="oe-badge oe-badge-green">En ligne</span>
                        <?php else : ?>
                            <span class="oe-badge oe-badge-gray">Brouillon</span>
                        <?php endif; ?>
                    </td>
                    <td class="oe-actions">
                        <!-- UPDATE (Formulaire complet) -->
                        <a class="oe-btn-sm oe-btn-edit" href="<?php echo esc_url(add_query_arg('offre_id', $id, home_url('/modifier-offre/'))); ?>">Modifier</a>

                        <!-- UPDATE (Statut rapide) -->
                        <?php if ($statut === 'publish') : ?>
                            <a class="oe-btn-sm oe-btn-toggle" href="<?php echo esc_url(add_query_arg(['action' => 'depublier', 'offre_id' => $id, '_wpnonce' => $nonce], home_url('/espace-rh/'))); ?>">Dépublier</a>
                        <?php else : ?>
                            <a class="oe-btn-sm oe-btn-toggle" href="<?php echo esc_url(add_query_arg(['action' => 'publier', 'offre_id' => $id, '_wpnonce' => $nonce], home_url('/espace-rh/'))); ?>">Publier</a>
                        <?php endif; ?>

                        <!-- DELETE -->
                        <a class="oe-btn-sm oe-btn-delete" href="<?php echo esc_url(add_query_arg(['action' => 'supprimer', 'offre_id' => $id, '_wpnonce' => $nonce], home_url('/espace-rh/'))); ?>" onclick="return confirm('Confirmer la suppression définitive de cette offre ?');">Supprimer</a>
                    </td>
                </tr>
                <?php endwhile; wp_reset_postdata(); else : ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding: 30px;">Aucune offre d'emploi enregistrée pour le moment.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php get_footer('rh'); ?>
