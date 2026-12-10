<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KandraHub – Espace RH</title>
    <?php wp_head(); ?>
</head>
<body <?php body_class('oe-rh-body'); ?>>

<header class="oe-rh-navbar">
    <div class="oe-rh-nav-container">
        <div class="oe-rh-brand">
            <a href="<?php echo esc_url(home_url('/espace-rh/')); ?>">
                <img src="https://andry-n.42web.io/wp-content/uploads/2026/12/KandraHub-1.png" alt="KandraHub" width="44" height="44">
                <span class="oe-rh-pill">Espace RH</span>
            </a>
        </div>
        <nav class="oe-rh-nav-links">
            <a href="<?php echo esc_url(home_url('/espace-rh/')); ?>">MES OFFRES</a>
            <a href="<?php echo esc_url(home_url('/ajouteemploi/')); ?>" class="oe-nav-add">+ PUBLIER UNE OFFRE</a>
            <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank">SITE PUBLIC ↗</a>
            <a href="<?php echo esc_url(wp_logout_url(home_url('/connexion-rh/'))); ?>" class="oe-rh-logout">DÉCONNEXION</a>
        </nav>
    </div>
</header>

<main class="oe-rh-main">
