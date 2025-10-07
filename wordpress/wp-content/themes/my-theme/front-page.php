<?php
/**
 * Template Name: Головна сторінка
 * Front page template
 */

get_header();

$content_blocks = get_field('content_blocks');

if ($content_blocks) {
    foreach ($content_blocks as $block) {
        $layout = $block['acf_fc_layout'];
        
        switch ($layout) {
            case 'hero_slider':
                include get_template_directory() . '/blocks/hero-slider.php';
                break;
            case 'advantages':
                include get_template_directory() . '/blocks/advantages.php';
                break;
            case 'text_image':
                include get_template_directory() . '/blocks/text-image.php';
                break;
            case 'contact_form':
                include get_template_directory() . '/blocks/contact-form.php';
                break;
            case 'contacts':
                include get_template_directory() . '/blocks/contacts.php';
                break;
            case 'faq':
                include get_template_directory() . '/blocks/faq.php';
                break;
        }
    }
}
?>

<?php
// Include popup banner
my_theme_get_part('popup-banner');
?>

<?php
get_footer();
?>