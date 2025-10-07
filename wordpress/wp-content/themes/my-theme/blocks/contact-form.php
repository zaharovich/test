<?php
/**
 * Contact Form Block Template
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Get block data
$title = $block['title'] ?? 'Форма зворотного зв\'язку';
$email = $block['email'] ?? 'info@example.com';
$categories = $block['categories'] ?? array();

// Default categories if none are set
$default_categories = array(
    array('value' => 'gaming', 'label' => 'Геймінг'),
    array('value' => 'office', 'label' => 'Офісна робота'),
    array('value' => 'design', 'label' => 'Дизайн'),
    array('value' => 'other', 'label' => 'Інше')
);

$form_categories = !empty($categories) ? $categories : $default_categories;
?>

<!-- Contact Form Section -->
<section class="contact-form-section" id="contact-form">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        
        <form class="contact-form" id="contactForm" novalidate data-email="<?php echo esc_attr($email); ?>">
            <div class="form-columns">
                <!-- Left Column -->
                <div class="form-column">
                    <div class="form-group">
                        <label for="fullName">
                            <span class="material-icons">person</span>
                            ПІБ*
                        </label>
                        <input type="text" id="fullName" name="fullName" required>
                        <div class="error-message" id="fullName-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">
                            <span class="material-icons">phone</span>
                            Номер телефону*
                        </label>
                        <input type="tel" id="phone" name="phone" required>
                        <div class="error-message" id="phone-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">
                            <span class="material-icons">category</span>
                            Категорія
                        </label>
                        <select id="category" name="category" class="select2-custom">
                            <option value="">Оберіть категорію</option>
                            <?php foreach ($form_categories as $category): ?>
                                <option value="<?php echo esc_attr($category['value']); ?>">
                                    <?php echo esc_html($category['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="age">
                            <span class="material-icons">cake</span>
                            Вік
                        </label>
                        <input type="number" id="age" name="age" min="1" max="120" inputmode="numeric" pattern="[0-9]*">
                        <div class="error-message" id="age-error"></div>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="form-column">
                    <div class="form-group">
                        <label for="message">
                            <span class="material-icons">message</span>
                            Повідомлення
                        </label>
                        <textarea id="message" name="message" rows="12" placeholder="Опишіть ваші потреби..."></textarea>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="agreement" name="agreement" required>
                            <span class="checkmark"></span>
                            <span class="material-icons">verified_user</span>
                            Я погоджуюся з обробкою персональних даних*
                        </label>
                        <div class="error-message" id="agreement-error"></div>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <span class="material-icons">send</span>
                        <span id="submit-text">Відправити</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>
