<?php
/**
 * Text Image Block Template
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Get block data
$title = $block['title'] ?? 'Lorem Ipsum Dolor';
$content = $block['content'] ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.';
$button_text = $block['button_text'] ?? 'Замовити';
$button_link = $block['button_link'] ?? '#';
$gallery = $block['gallery'] ?? array();
?>

<!-- Text-image Section -->
<section class="text-image-section" id="about">
    <div class="container">
        <div class="text-image-content">
            <div class="text-image-text">
                <h2><?php echo esc_html($title); ?></h2>
                <div class="text-content">
                    <?php echo wp_kses_post($content); ?>
                </div>
                <?php if ($button_link): ?>
                    <a href="#<?php echo esc_attr($button_link); ?>" class="button smooth-scroll-link"><?php echo esc_html($button_text); ?></a>
                <?php endif; ?>
            </div>
            
            <div class="text-image-gallery">
                <div class="gallery-slider">
                    <div class="swiper">
                        <div class="swiper-wrapper">
                            <?php if (!empty($gallery)): ?>
                                <?php foreach ($gallery as $image): ?>
                                    <div class="swiper-slide">
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?? 'Gallery Image'); ?>">
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <!-- Default gallery if no images are set -->
                                <div class="swiper-slide">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/slider-image.webp" alt="Gallery Image 1">
                                </div>
                                <div class="swiper-slide">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/slider-image-2.webp" alt="Gallery Image 2">
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Navigation -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        
                        <!-- Pagination -->
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
