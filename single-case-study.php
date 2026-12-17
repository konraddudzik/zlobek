<?php
/**
 * The Template for displaying all single posts
 *
 * Methods for TimberHelper can be found in the /lib sub-directory
 *
 * @package  WordPress
 * @subpackage  Timber
 * @since    Timber 0.1
 */

$context         = Timber::context();
$timber_post     = Timber::get_post();
// Pobieramy termy z trzech taksonomii
$context['post'] = $post;
$context['herobtn'] = get_field('hero',$post->ID);
$context['kategoria'] = wp_get_post_terms($post->ID, 'kategoria');
$post->kategoria = $context['kategoria'];
$context['otherpost'] = Timber::get_posts([
    'post_type'      => 'case-study',
    'posts_per_page' => 3,
    'orderby'        => 'rand',
    'post__not_in'   => [get_the_ID()],
]);
$context['post'] = $timber_post;

if ( post_password_required( $timber_post->ID ) ) {
	Timber::render( 'single-password.twig', $context );
} else {
	Timber::render( array( 'single-' . $timber_post->ID . '.twig', 'single-' . $timber_post->post_type . '.twig', 'single-' . $timber_post->slug . '.twig', 'single.twig' ), $context );
}
