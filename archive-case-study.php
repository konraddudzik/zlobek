<?php
/**
 * archive-case-study.php — filtrowanie + wyszukiwanie + paginacja
 */

$templates = ['archive-case-study.twig', 'index-case-study.twig'];
$context = Timber::context();
$context['is_paged'] = is_paged();

/* ---------- 1. Tytuł ---------- */
if (is_post_type_archive()) {
    $context['title'] = post_type_archive_title('', false);
    array_unshift($templates, 'archive-' . get_post_type() . '.twig');
}

/* ---------- 2. Terminy do selectów ---------- */
$context['kategoria']      = Timber::get_terms('kategoria');

/* ---------- 3. Tax query ---------- */
$tax_query = [];

if (!empty($_GET['kategoria'])) {
    $tax_query[] = [
        'taxonomy' => 'kategoria',
        'field'    => 'slug',
        'terms'    => sanitize_text_field($_GET['kategoria']),
    ];
}

/* ---------- 4. Własne wyszukiwanie ---------- */
$search_term = !empty($_GET['search_term']) ? sanitize_text_field($_GET['search_term']) : '';

/* ---------- 5. Sortowanie ---------- */
$allowed_sorts = [
    'date_desc'  => ['orderby' => 'date', 'order' => 'DESC', 'label' => 'Najnowsze'],
    'date_asc'   => ['orderby' => 'date', 'order' => 'ASC',  'label' => 'Najstarsze'],
    'title_asc'  => ['orderby' => 'title','order' => 'ASC',  'label' => 'Tytuł A-Z'],
    'title_desc' => ['orderby' => 'title','order' => 'DESC', 'label' => 'Tytuł Z-A'],
];

$sort_key = isset($_GET['sort']) && isset($allowed_sorts[$_GET['sort']]) ? $_GET['sort'] : 'date_desc';
$sort_args = $allowed_sorts[$sort_key];

/* ---------- 6. Pagina ---------- */
$paged = max(1, (int)get_query_var('paged') ?: (int)get_query_var('page'));

/* ---------- 7. WP_Query ---------- */
$query_args = array_merge(
    $wp_query->query,
    [
        'orderby'   => $sort_args['orderby'],
        'order'     => $sort_args['order'],
        'paged'     => $paged,
        'tax_query' => $tax_query ?: null,
        's'         => $search_term ?: null,
    ]
);

$posts_query = new WP_Query($query_args);
$context['posts'] = Timber::get_posts($posts_query);
$context['allowed_sorts'] = $allowed_sorts;
$context['sort_key'] = $sort_key;

/* ---------- 8. Paginacja / info ---------- */
$total    = (int)$posts_query->found_posts;
$per_page = (int)$posts_query->query_vars['posts_per_page'];

if ($total && $per_page) {
    $start  = ($paged - 1) * $per_page + 1;
    $end    = min($total, $paged * $per_page);
    $context['pagination_info'] = "Wyświetlanie {$start}–{$end} z {$total} wyników";
} else {
    $context['pagination_info'] = 'Brak wyników';
}

Timber::render($templates, $context);
