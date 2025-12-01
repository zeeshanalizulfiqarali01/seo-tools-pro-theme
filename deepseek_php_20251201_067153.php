<?php get_header(); ?>

<div class="container">
    <article class="single-tool">
        <h1><?php the_title(); ?></h1>
        
        <div class="tool-meta">
            <?php
            $categories = get_the_terms(get_the_ID(), 'tool_category');
            if ($categories) {
                echo '<div class="tool-categories">';
                foreach ($categories as $category) {
                    echo '<span class="tool-category">' . $category->name . '</span>';
                }
                echo '</div>';
            }
            ?>
        </div>
        
        <div class="tool-content">
            <?php the_content(); ?>
        </div>
        
        <div class="tool-usage">
            <h3>How to Use This Tool:</h3>
            <p>Enter your data and click calculate.</p>
        </div>
    </article>
</div>

<?php get_footer(); ?>