<?php get_header(); ?>

<div class="container">
    <h1><?php single_term_title(); ?> Tools</h1>
    
    <div class="tools-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="tool-card">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <?php the_excerpt(); ?>
                <a href="<?php the_permalink(); ?>" class="button">Use Tool</a>
            </div>
        <?php endwhile; endif; ?>
    </div>
</div>

<?php get_footer(); ?>