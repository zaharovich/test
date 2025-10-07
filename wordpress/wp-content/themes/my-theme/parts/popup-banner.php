<?php
/**
 * Popup Banner
 */

if (!defined('ABSPATH')) {
    exit;
}

$popup_enabled = get_field('popup_enabled', 'option');
$popup_image = get_field('popup_image', 'option');
$popup_trigger_type = get_field('popup_trigger_type', 'option');
$popup_scroll_percentage = get_field('popup_scroll_percentage', 'option');
$popup_delay_time = get_field('popup_delay_time', 'option');
$popup_show_once = get_field('popup_show_once', 'option');
$popup_pages = get_field('popup_pages', 'option');

$show_popup = false;
if ($popup_enabled && $popup_image) {
    if (in_array('all_pages', $popup_pages)) {
        $show_popup = true;
    } elseif (in_array('front_page', $popup_pages) && is_front_page()) {
        $show_popup = true;
    }
}
?>

<?php if ($show_popup): ?>
<!-- Popup Banner -->
<div id="popup-banner" class="popup-banner" style="display: none;" 
     data-trigger-type="<?php echo esc_attr($popup_trigger_type); ?>"
     data-scroll-percentage="<?php echo esc_attr($popup_scroll_percentage); ?>"
     data-delay-time="<?php echo esc_attr($popup_delay_time); ?>"
     data-show-once="<?php echo esc_attr($popup_show_once); ?>">
    <div class="popup-overlay"></div>
    <div class="popup-content">
        <button class="popup-close" id="popup-close">
            <span class="material-icons">close</span>
        </button>
        <div class="popup-image">
            <img src="<?php echo esc_url($popup_image); ?>" alt="Спеціальна пропозиція" />
        </div>
    </div>
</div>
<?php endif; ?>
