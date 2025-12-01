        </main>
        
        <footer class="site-footer">
            <div class="container">
                <div class="footer-widgets">
                    <div class="footer-widget">
                        <h3>Quick Links</h3>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class' => 'footer-menu',
                        ));
                        ?>
                    </div>
                    
                    <div class="footer-widget">
                        <h3>Tool Categories</h3>
                        <ul>
                            <li><a href="#">Finance Tools</a></li>
                            <li><a href="#">Health Tools</a></li>
                            <li><a href="#">SEO Tools</a></li>
                            <li><a href="#">Text Tools</a></li>
                            <li><a href="#">Conversion Tools</a></li>
                            <li><a href="#">AI Tools</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-widget">
                        <h3>About</h3>
                        <p>Free SEO Tools for everyone. Improve your website with our tools.</p>
                    </div>
                </div>
                
                <div class="footer-bottom">
                    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved.</p>
                </div>
            </div>
        </footer>
        
        <?php wp_footer(); ?>
    </body>
</html>