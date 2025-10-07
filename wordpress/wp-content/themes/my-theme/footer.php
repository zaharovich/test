

<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <!-- Column 1: Logo + Social Networks -->
            <div class="footer-column">
                <div class="footer-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/logo.svg" alt="logo">
                </div>
                <div class="footer-social">
                    <a href="https://facebook.com" target="_blank" class="social-link">
                        <span class="material-icons">facebook</span>
                    </a>
                    <a href="https://instagram.com" target="_blank" class="social-link">
                        <span class="material-icons">photo_camera</span>
                    </a>
                    <a href="https://twitter.com" target="_blank" class="social-link">
                        <span class="material-icons">alternate_email</span>
                    </a>
                </div>
            </div>
            
            <!-- Column 2: Menu Items -->
            <div class="footer-column">
                <h3>Навігація</h3>
                <nav class="footer-nav">
                    <?php wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'nav-menu'
                    )); ?>
                </nav>
            </div>
            
            <!-- Column 3: Contact Phone + Button -->
            <div class="footer-column">
                <h3>Контакти</h3>
                <div class="footer-contact">
                    <div class="contact-phone">
                        <span class="material-icons">phone</span>
                        <a href="tel:+380123456789">+38 (012) 345-67-89</a>
                    </div>
                    <button class="request-btn" onclick="document.getElementById('contactForm').scrollIntoView({behavior: 'smooth'})">
                        <span class="material-icons">send</span>
                        Залишити заявку
                    </button>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Всі права захищені.</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
