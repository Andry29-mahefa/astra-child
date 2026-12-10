<?php
add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_styles' );
function astra_child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style')
    );
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'astra-child-style',
        get_stylesheet_uri(),
        [],
        filemtime(get_stylesheet_directory() . '/style.css')
    );
}, 99);




add_action( 'init', function () {
    register_block_type( get_stylesheet_directory() . '/blocks/temoignage' );
} );

add_action( 'init', function () {
    register_block_type( get_stylesheet_directory() . '/blocks/documents-rh' );
} );



/**
 * Enregistrement du bloc Gutenberg ACF : Liste des offres
 */

add_action('init', function () {

    $block_path = get_stylesheet_directory() . '/blocks/liste-offres';

    if (file_exists($block_path . '/block.json')) {
        register_block_type($block_path);
    }

});


// Vérifie si l'utilisateur connecté est Admin ou RH
function oe_est_autorise_rh() {
    if (!is_user_logged_in()) {
        return false;
    }
    $user = wp_get_current_user();
    // Liste des rôles autorisés (on inclut les variantes courantes)
    $roles_autorises = ['administrator', 'rh', 'equipe_rh', 'um_rh'];
    return !empty(array_intersect($roles_autorises, (array) $user->roles));
}

// Cacher la barre noire WordPress en haut pour les non-admins
add_action('after_setup_theme', function () {
    if (is_user_logged_in() && !current_user_can('administrator')) {
        show_admin_bar(false);
    }
});

// Bloquer l'accès direct au /wp-admin uniquement pour les RH (pas les admins)
add_action('admin_init', function () {
    if (oe_est_autorise_rh() && !current_user_can('administrator') && !wp_doing_ajax()) {
        wp_redirect(home_url('/espace-rh/'));
        exit;
    }
});

// 1. Donner le droit au rôle RH de modifier/supprimer toutes les offres
add_action('init', function () {
    $role_rh = get_role('rh');
    if ($role_rh) {
        $role_rh->add_cap('edit_posts');
        $role_rh->add_cap('edit_others_posts');
        $role_rh->add_cap('edit_published_posts');
        $role_rh->add_cap('publish_posts');
        $role_rh->add_cap('delete_posts');
        $role_rh->add_cap('delete_others_posts');
        $role_rh->add_cap('delete_published_posts');
        $role_rh->add_cap('upload_files');
    }
});


