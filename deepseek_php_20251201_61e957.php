<form role="search" method="get" class="search-form" action="<?php echo home_url('/'); ?>">
    <input type="search" placeholder="Search tools..." value="<?php echo get_search_query(); ?>" name="s">
    <button type="submit">Search</button>
</form>