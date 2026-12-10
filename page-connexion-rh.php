<?php
/**
 * Template Name: Espace RH - Connexion
 */

$erreur_connexion = '';

// Traitement uniquement quand on clique sur le bouton "Se connecter" (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['oe_login_nonce'])) {
    if (wp_verify_nonce($_POST['oe_login_nonce'], 'oe_login_action')) {
        $identifiant  = sanitize_text_field($_POST['log']);
        $mot_de_passe = $_POST['pwd'];
        $se_souvenir  = isset($_POST['rememberme']);

        $user = wp_signon([
            'user_login'    => $identifiant,
            'user_password' => $mot_de_passe,
            'remember'      => $se_souvenir,
        ], is_ssl());

        if (is_wp_error($user)) {
            $erreur_connexion = 'Identifiant ou mot de passe incorrect.';
        } else {
            // Vérification des rôles autorisés
            $roles_autorises = ['administrator', 'rh', 'equipe_rh', 'um_rh'];
            if (!empty(array_intersect($roles_autorises, (array) $user->roles))) {
                wp_redirect(home_url('/espace-rh/'));
                exit;
            } else {
                wp_logout();
                $erreur_connexion = 'Ce compte n’a pas accès à l’espace RH (Rôle détecté : ' . implode(', ', (array) $user->roles) . ').';
            }
        }
    } else {
        $erreur_connexion = 'Session expirée, veuillez réessayer.';
    }
}

get_header();
?>

<div class="ast-container">
    <div class="oe-login-wrapper">
        <div class="oe-login-box">
            <h1>Espace Recruteur / RH</h1>
            <p class="oe-login-subtitle">Connectez-vous pour gérer vos offres d'emploi.</p>

            <?php if (is_user_logged_in()) : ?>
                <?php if (oe_est_autorise_rh()) : ?>
                    <div class="oe-alert-success">
                        Vous êtes déjà connecté.
                    </div>
                    <a href="<?php echo esc_url(home_url('/espace-rh/')); ?>" class="oe-btn-submit" style="display:block; text-align:center; text-decoration:none;">
                        Accéder au tableau de bord RH →
                    </a>
                <?php else : ?>
                    <div class="oe-alert-error">
                        Vous êtes connecté avec un compte non autorisé ici.
                    </div>
                    <a href="<?php echo esc_url(wp_logout_url(home_url('/connexion-rh/'))); ?>" class="oe-btn-submit" style="display:block; text-align:center; text-decoration:none; background:#64748b;">
                        Se déconnecter pour changer de compte
                    </a>
                <?php endif; ?>

            <?php else : ?>
                <?php if (!empty($erreur_connexion)) : ?>
                    <div class="oe-alert-error"><?php echo esc_html($erreur_connexion); ?></div>
                <?php endif; ?>

                <form method="post" action="">
                    <?php wp_nonce_field('oe_login_action', 'oe_login_nonce'); ?>

                    <div class="oe-form-group">
                        <label for="oe_user_login">Identifiant ou adresse e-mail</label>
                        <input type="text" name="log" id="oe_user_login" required autocomplete="username">
                    </div>

                    <div class="oe-form-group">
                        <label for="oe_user_pass">Mot de passe</label>
                        <input type="password" name="pwd" id="oe_user_pass" required autocomplete="current-password">
                    </div>

                    <div class="oe-form-remember">
                        <label>
                            <input type="checkbox" name="rememberme" value="forever"> Se souvenir de moi
                        </label>
                    </div>

                    <button type="submit" class="oe-btn-submit">Se connecter</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
