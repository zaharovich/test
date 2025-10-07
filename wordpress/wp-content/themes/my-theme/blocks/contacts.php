<?php
/**
 * Contacts Block Template
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Get block data
$title = $block['title'] ?? 'Контакти';
$map_iframe = $block['map_iframe'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5079.3252472746535!2d30.56200383755595!3d50.42939088680862!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40d4cf75fefe75bd%3A0x32e34e0e4c533f4e!2z0KHQv9GW0LLQvtGH0LU!5e1!3m2!1sru!2sua!4v1759766934688!5m2!1sru!2sua';
$phone = $block['phone'] ?? '+38 (012) 345-67-89';
$email = $block['email'] ?? 'info@example.com';
$address = $block['address'] ?? 'вулиця Лаврська, 31, Київ, 02000';
$social_links = $block['social_links'] ?? array();

// Default social links if none are set
$default_social = array(
    array('icon' => 'facebook', 'url' => 'https://facebook.com'),
    array('icon' => 'photo_camera', 'url' => 'https://instagram.com'),
    array('icon' => 'alternate_email', 'url' => 'https://twitter.com')
);

$social_networks = !empty($social_links) ? $social_links : $default_social;
?>

<!-- Contacts Section -->
<section class="contacts-section" id="contacts">
    <div class="contacts-container">
        <!-- Map Section -->
        <div class="map-section">
            <iframe src="<?php echo esc_url($map_iframe); ?>" 
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        
        <!-- Contacts Section -->
        <div class="contacts-content">
            <h2 class="section-title"><?php echo esc_html($title); ?></h2>
            
            <div class="contacts-grid">
                <!-- Phone and Email Row -->
                <div class="contact-row">
                    <div class="contact-item">
                        <a href="tel:<?php echo esc_attr($phone); ?>" class="contact-link">
                            <span class="material-icons">phone</span>
                            <div class="contact-info">
                                <h3>Номер телефону</h3>
                                <p><?php echo esc_html($phone); ?></p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="contact-item">
                        <a href="mailto:<?php echo esc_attr($email); ?>" class="contact-link">
                            <span class="material-icons">email</span>
                            <div class="contact-info">
                                <h3>Email</h3>
                                <p><?php echo esc_html($email); ?></p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Address and Social Row -->
                <div class="contact-row">
                    <div class="contact-item">
                        <a href="https://maps.google.com" target="_blank" class="contact-link">
                            <span class="material-icons">location_on</span>
                            <div class="contact-info">
                                <h3>Адреса</h3>
                                <p><?php echo esc_html($address); ?></p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="social-links">
                        <?php foreach ($social_networks as $social): ?>
                            <a href="<?php echo esc_url($social['url']); ?>" target="_blank" class="social-link">
                                <span class="material-icons"><?php echo esc_attr($social['icon']); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
