<?php
/**
 * Theme functions
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Helper function to include template parts
 */
function my_theme_get_part($part_name, $args = array()) {
    if (!empty($args)) {
        extract($args);
    }
    include get_template_directory() . '/parts/' . $part_name . '.php';
}

/**
 * Enqueue assets
 */
function my_theme_assets() {
    wp_enqueue_style('my-theme-style', get_stylesheet_uri());
    wp_enqueue_style('my-theme-main', get_template_directory_uri() . '/dist/css/main.css', array(), time());
    
    // Google Icons
    wp_enqueue_style('google-icons', 'https://fonts.googleapis.com/icon?family=Material+Icons', array(), null);
    
    // Swiper CSS
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    
    // Swiper JS
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    
    // Input Mask JS
    wp_enqueue_script('input-mask', 'https://cdn.jsdelivr.net/npm/inputmask@5.0.8/dist/inputmask.min.js', array(), null, true);
    
    // Select2 CSS/JS
    wp_enqueue_style('select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', array(), null);
    wp_enqueue_script('select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', array('jquery'), null, true);
    
    // Sliders JS
    wp_enqueue_script('my-theme-sliders', get_template_directory_uri() . '/js/sliders.js', array('swiper-js'), time(), true);
    
    // Form JS
    wp_enqueue_script('my-theme-form', get_template_directory_uri() . '/js/form.js', array('input-mask', 'select2-js'), time(), true);
    
    // FAQ JS
    wp_enqueue_script('my-theme-faq', get_template_directory_uri() . '/js/faq.js', array(), time(), true);
    
    // Header JS
    wp_enqueue_script('my-theme-header', get_template_directory_uri() . '/js/header.js', array(), time(), true);
    
    // Smooth Scroll JS
    wp_enqueue_script('my-theme-smooth-scroll', get_template_directory_uri() . '/js/smooth-scroll.js', array(), time(), true);
    
    // Popup Banner JS
    wp_enqueue_script('my-theme-popup-banner', get_template_directory_uri() . '/js/popup-banner.js', array(), time(), true);
}
add_action('wp_enqueue_scripts', 'my_theme_assets');

/**
 * Theme support
 */
function my_theme_setup() {
    
    register_nav_menus(array(
        'primary' => 'Головне меню',
    ));
    
    add_theme_support('acf-blocks');
}
add_action('after_setup_theme', 'my_theme_setup');

/**
 * Register ACF blocks
 */
function my_theme_register_acf_blocks() {
    // Register advantages block
    acf_register_block_type(array(
        'name'              => 'advantages',
        'title'             => 'Переваги',
        'description'       => 'Блок з перевагами продукту',
        'render_template'   => get_template_directory() . '/blocks/advantages.php',
        'category'          => 'my-theme-blocks',
        'icon'              => 'star-filled',
        'keywords'          => array('переваги', 'advantages', 'features'),
        'supports'          => array(
            'align' => array('wide', 'full'),
            'className' => true,
        ),
    ));
    
    // Register text-image block
    acf_register_block_type(array(
        'name'              => 'text-image',
        'title'             => 'Текст + Галерея',
        'description'       => 'Блок з текстом та галереєю зображень',
        'render_template'   => get_template_directory() . '/blocks/text-image.php',
        'category'          => 'my-theme-blocks',
        'icon'              => 'format-image',
        'keywords'          => array('текст', 'галерея', 'text', 'gallery'),
        'supports'          => array(
            'align' => array('wide', 'full'),
            'className' => true,
        ),
    ));
    
    // Register contact-form block
    acf_register_block_type(array(
        'name'              => 'contact-form',
        'title'             => 'Форма зворотного зв\'язку',
        'description'       => 'Блок з формою зворотного зв\'язку',
        'render_template'   => get_template_directory() . '/blocks/contact-form.php',
        'category'          => 'my-theme-blocks',
        'icon'              => 'email-alt',
        'keywords'          => array('форма', 'контакт', 'form', 'contact'),
        'supports'          => array(
            'align' => array('wide', 'full'),
            'className' => true,
        ),
    ));
    
    // Register contacts block
    acf_register_block_type(array(
        'name'              => 'contacts',
        'title'             => 'Контакти',
        'description'       => 'Блок з контактною інформацією та картою',
        'render_template'   => get_template_directory() . '/blocks/contacts.php',
        'category'          => 'my-theme-blocks',
        'icon'              => 'location',
        'keywords'          => array('контакти', 'карта', 'contacts', 'map'),
        'supports'          => array(
            'align' => array('wide', 'full'),
            'className' => true,
        ),
    ));
    
    // Register FAQ block
    acf_register_block_type(array(
        'name'              => 'faq',
        'title'             => 'Часті питання',
        'description'       => 'Блок з часто задаваними питаннями',
        'render_template'   => get_template_directory() . '/blocks/faq.php',
        'category'          => 'my-theme-blocks',
        'icon'              => 'editor-help',
        'keywords'          => array('faq', 'питання', 'відповіді', 'questions'),
        'supports'          => array(
            'align' => array('wide', 'full'),
            'className' => true,
        ),
    ));
}
add_action('acf/init', 'my_theme_register_acf_blocks');

/**
 * Add custom fields to menu items
 */
function my_theme_add_menu_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_menu_fields',
            'title' => 'Menu Item Settings',
            'fields' => array(
                array(
                    'key' => 'field_menu_block_selector',
                    'label' => 'Выберите блок для скролла',
                    'name' => 'menu_block_selector',
                    'type' => 'select',
                    'instructions' => 'Выберите блок, к которому будет происходить плавный скролл при клике на пункт меню',
                    'choices' => array(
                        '' => 'Не выбрано',
                        'hero' => 'Hero Slider (Главная)',
                        'advantages' => 'Переваги',
                        'about' => 'О нас (Текст + Галерея)',
                        'contact-form' => 'Форма зворотного зв\'язку',
                        'contacts' => 'Контакти',
                        'faq' => 'Часті питання'
                    ),
                    'default_value' => '',
                    'allow_null' => 1,
                    'multiple' => 0,
                    'ui' => 1,
                    'ajax' => 0,
                    'return_format' => 'value',
                    'placeholder' => 'Выберите блок...'
                )
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'nav_menu_item',
                        'operator' => '==',
                        'value' => 'all'
                    )
                )
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label'
        ));
    }
}
add_action('acf/init', 'my_theme_add_menu_fields');

/**
 * Update menu item URL based on selected block
 */
function my_theme_update_menu_url($atts, $item, $args) {
    if (function_exists('get_field')) {
        $block_selector = get_field('menu_block_selector', $item->ID);
        if ($block_selector) {
            $atts['href'] = '#' . $block_selector;
            $atts['class'] = 'smooth-scroll-link';
        }
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'my_theme_update_menu_url', 10, 3);

/**
 * Add theme options page
 */
function my_theme_add_options_page() {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page(array(
        'page_title' => 'Налаштування теми',
        'menu_title' => 'Налаштування теми',
            'menu_slug' => 'theme-options',
            'capability' => 'edit_posts',
            'icon_url' => 'dashicons-admin-customizer',
            'position' => 2
        ));
    }
}
add_action('acf/init', 'my_theme_add_options_page');

