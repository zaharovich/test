<?php
/**
 * Hero Slider Block Template
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Get block data
$title = $block['title'] ?? 'Mouse Gaming Wireless Logitech G502';
$subtitle = $block['subtitle'] ?? 'Найкраще рішення для вашої гри та роботи';
$button_text = $block['button_text'] ?? 'Переваги';
$button_link = $block['button_link'] ?? '#advantages';
$slides = $block['slides'] ?? array();
?>

<!-- Hero Section -->
<section class="hero-section" id="hero">
    <div class="hero-content">
        <h1><?php echo esc_html($title); ?></h1>
        <p><?php echo esc_html($subtitle); ?></p>
        <?php if ($button_link): ?>
            <a href="#<?php echo esc_attr($button_link); ?>" class="button smooth-scroll-link"><?php echo esc_html($button_text); ?></a>
        <?php endif; ?>
    </div>
    
    <div class="hero-slider">
        <div class="swiper">
            <div class="swiper-wrapper">
                <?php if (!empty($slides)): ?>
                    <?php foreach ($slides as $slide): ?>
                        <div class="swiper-slide">
                            <?php if ($slide['image']): ?>
                                <img src="<?php echo esc_url($slide['image']); ?>" alt="Slider Image">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
