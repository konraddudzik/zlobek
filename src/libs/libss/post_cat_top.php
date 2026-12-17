<div class="btcat">
    <?php
    $categories = get_categories();
    $category3 = get_category(get_query_var('cat'));

    if (is_single()) {
        $category_id = '999999999';
    } elseif (!is_home()) {
        $category_id = $category3->cat_ID;
    } else {
        $category_id = '999999999';
    }

    $cat_arr = [];

    foreach ($categories as $category) {
        $cat_arr[] = $category->term_id;
    }
    $all_posts_count = wp_count_posts('post')->publish;
    $all_cat = implode(" ", $cat_arr); // jeśli chcesz przecinki, zmień na ","
    ?>

    <div class="btcat__item first <?php echo is_home() ? 'active' : ''; ?>">
        <a href="/wiedza/" class="cat-list_item cat-list_itemallcat" data-slug="<?php echo esc_attr($all_cat); ?>">
            Wszystkie
            <span class="cat-count"><?php echo intval($all_posts_count); ?></span>
        </a>
    </div>

    <?php foreach ($categories as $category): ?>
        <?php if ($category->term_id != '999999'): ?>
            <?php
            $liczba = $category->count;
            $term_link = get_term_link($category->term_id);
            $is_active = ($category_id == $category->term_id) ? 'active' : '';
            ?>
            <div class="btcat__item <?php echo $is_active; ?>" data-id="<?php echo esc_attr($category->term_id); ?>">
                <a href="<?php echo esc_url($term_link); ?>" class="cat-list_item" data-slug="<?php echo esc_attr($category->term_id); ?>">
                    <?php echo esc_html($category->name); ?>
                    <span class="cat-count"><?php  echo intval($liczba); ?></span>
                </a>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
