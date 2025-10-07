<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <!-- Meta Tags -->
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?> | <?php echo get_the_title(); ?></title>
    <meta name="description" content="<?php echo get_bloginfo('description'); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo home_url($_SERVER['REQUEST_URI']); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?>">
    <meta property="og:description" content="<?php echo get_bloginfo('description'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo home_url($_SERVER['REQUEST_URI']); ?>">
    <meta property="og:site_name" content="<?php bloginfo('name'); ?>">
    <meta property="og:locale" content="uk_UA">
    
    
    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "<?php bloginfo('name'); ?>",
        "description": "<?php echo get_bloginfo('description'); ?>",
        "url": "<?php echo home_url(); ?>",
        "telephone": "+380671234567",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "UA",
            "addressLocality": "Київ"
        },
        "openingHours": "Mo-Fr 09:00-18:00",
        "sameAs": [
            "https://facebook.com",
            "https://instagram.com",
            "https://twitter.com"
        ]
    }
    </script>
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
    <div class="container">
        <a href="/" class="logo"><img src="<?php echo get_template_directory_uri(); ?>/img/logo.svg" alt="logo" ></a>
        
        <button class="burger-menu">
            <span class="burger-line"></span>
            <span class="burger-line"></span>
            <span class="burger-line"></span>
        </button>
        
        <div class="header-right">
            <nav class="nav">
                <?php wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'nav-menu'
                )); ?>
            </nav>
            <div class="phone">
                <a href="tel:+380671234567">+38(067)123-45-67</a>
                <span class="smooth-scroll-link" data-target="contact-form">Замовити дзвінок</span>
            </div>
        </div>
    </div>
</header>


