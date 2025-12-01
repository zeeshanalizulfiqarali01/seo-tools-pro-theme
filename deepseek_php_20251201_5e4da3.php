<?php get_header(); ?>

<div class="container">
    <h1>Welcome to SEO Tools Pro</h1>
    <p>Free tools for Finance, Health, SEO, Text, Conversion, and AI</p>
    
    <!-- Categories Display -->
    <div class="categories-grid">
        <?php
        $categories = array(
            'Finance Tools' => '#4CAF50',
            'Health Tools' => '#2196F3',
            'SEO Tools' => '#FF9800',
            'Text Tools' => '#9C27B0',
            'Conversion Tools' => '#F44336',
            'AI Tools' => '#00BCD4'
        );
        
        foreach ($categories as $cat => $color) {
            echo '<div class="category-card" style="border-top: 4px solid ' . $color . '">';
            echo '<h3>' . $cat . '</h3>';
            echo '<p>Free online tools</p>';
            echo '<a href="#">View Tools</a>';
            echo '</div>';
        }
        ?>
    </div>
    
    <!-- Recent Tools -->
    <h2>Recent Tools</h2>
    <div class="tools-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="tool-card">
                <h3 class="tool-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>
                <div class="tool-excerpt">
                    <?php the_excerpt(); ?>
                </div>
                <div class="tool-meta">
                    <span class="tool-category">SEO Tools</span>
                </div>
            </div>
        <?php endwhile; endif; ?>
    </div>
</div>

<?php get_footer(); ?>