<?php
/**
 * Advantages Block Template
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}


$title = $block['title'];
$advantages_list = $block['advantages_list'] ?? array();
?>

<section class="advantages-section" id="advantages">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        
        <div class="advantages-grid">
            <?php if (!empty($advantages_list)): ?>
                <?php foreach ($advantages_list as $advantage): ?>
                    <div class="advantage-card">
                        <div class="advantage-icon material-icons"><?php echo esc_attr($advantage['icon'] ?? 'star'); ?></div>
                        <h3><?php echo esc_html($advantage['title'] ?? ''); ?></h3>
                        <p><?php echo esc_html($advantage['description'] ?? ''); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
