<?php

$context = Timber::context();
$term = Timber::get_term();
$context['term'] = $term;
$context['posts'] = Timber::get_posts();

// Pobieramy CPT powiązane z taksonomią
$post_types = $term->get_post_types();

// Upewniamy się, że $post_types jest tablicą
if ( ! is_array( $post_types ) ) {
    $post_types = [];
}

// Jeśli taksonomia NIE należy do CPT "case-study" → użyj normalnych plików WP
if ( ! in_array( 'case-study', $post_types ) ) {
    Timber::render([ 'taxonomy.twig', 'archive.twig' ], $context);
    return;
}

// Jeśli taksonomia dotyczy CPT "case-study" → ładujemy dedykowane Twig-i
$templates = [
    'taxonomy-' . $term->taxonomy . '.twig', // np. taxonomy-branza.twig
    'taxonomy-case-study.twig',              // wspólny dla case-study
    'taxonomy.twig',                         // ogólny fallback
];

Timber::render($templates, $context);
