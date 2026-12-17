<div class="btcat">
    <?php
    $terms = get_terms([
        'taxonomy'   => 'kategoria',
        'hide_empty' => true,
    ]);

    $current_term = get_queried_object();
    $current_id = is_tax('kategoria') ? $current_term->term_id : 0;

    $term_ids = [];

    foreach ($terms as $term) {
        $term_ids[] = $term->term_id;
    }

    $all_terms = implode(" ", $term_ids);
    ?>

    <div class="btcat__item first <?php echo !is_tax('kategoria') ? 'active' : ''; ?>">
        <a href="/case-study/" class="cat-list_item cat-list_itemallcat"
           data-slug="<?php echo esc_attr($all_terms); ?>">
            Wszystkie
        </a>
    </div>

    <?php foreach ($terms as $term): ?>
        <?php
        $term_link = get_term_link($term);
        $is_active = ($current_id == $term->term_id) ? 'active' : '';
        ?>

        <div class="btcat__item <?php echo $is_active; ?>"
             data-id="<?php echo esc_attr($term->term_id); ?>">

            <a href="<?php echo esc_url($term_link); ?>"
               class="cat-list_item"
               data-slug="<?php echo esc_attr($term->slug); ?>">

                <?php echo esc_html($term->name); ?>
            </a>
        </div>

    <?php endforeach; ?>
</div>