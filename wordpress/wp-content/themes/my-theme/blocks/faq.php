<?php
/**
 * FAQ Block Template
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

$title = $block['title'];
$faq_items = $block['faq_items'] ?? array();

// Generate FAQ
if (!empty($faq_items)) {
    $faq_schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array()
    );

    foreach ($faq_items as $faq) {
        $faq_schema['mainEntity'][] = array(
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text' => $faq['answer']
            )
        );
    }
    ?>
    
    <script type="application/ld+json">
    <?php echo json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
    </script>
    <?php
}
?>

<section class="faq-section" id="faq">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        
        <div class="faq-list">
            <?php foreach ($faq_items as $faq): ?>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3><?php echo esc_html($faq['question']); ?></h3>
                        <span class="material-icons">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p><?php echo esc_html($faq['answer']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
