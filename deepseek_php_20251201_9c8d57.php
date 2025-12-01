<?php get_header(); ?>

<div class="container">
    <h1>Search Results for: <?php echo get_search_query(); ?></h1>
    
    <?php if (have_posts()) : ?>
        <div class="tools-grid">
            <?php while (have_posts()) : the_post(); ?>
                <div class="tool-card">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <?php the_excerpt(); ?>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p>No results found.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>