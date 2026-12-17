<?php

use Timber\Site;

/**
 * Class StarterSite
 */
class StarterSite extends Site {
	public function __construct() {
		$this->require_libs();
		add_action( 'after_setup_theme', array( $this, 'theme_supports' ) );
		add_action( 'init', array( $this, 'register_post_types' ) );
		add_action( 'init', array( $this, 'register_taxonomies' ) );

		add_filter( 'timber/context', array( $this, 'add_to_context' ) );
		add_filter( 'timber/twig', array( $this, 'add_to_twig' ) );
		add_filter( 'timber/twig/environment/options', [ $this, 'update_twig_environment_options' ] );
		add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);

		parent::__construct();
	}

	/**
	 * This is where you can register custom post types.
	 */
	public function register_post_types() {

	}

	/**
	 * This is where you can register custom taxonomies.
	 */
	public function register_taxonomies() {

	}

	/**
	 * This is where you add some context
	 *
	 * @param string $context context['this'] Being the Twig's {{ this }}.
	 */
	public function add_to_context( $context ) {
		$context['options'] = get_fields('options');
        $context['szablon'] = get_fields('options')['theme'];
		$context['menus'] = [
            'menu_header' => Timber::get_menu('menu_header'),
			'menu_header2' => Timber::get_menu('menu_header2'),
        ];
		$context['menu_fo1'] = [
            'menu_f1' => Timber::get_menu('menu_f1'),
        ];
		$context['menu_fo2'] = [
            'menu_f2' => Timber::get_menu('menu_f2'),
        ];
		$context['menu_fo3'] = [
            'menu_f3' => Timber::get_menu('menu_copy'),
        ];
		global $paged;
		if (!isset($paged) || !$paged) {
			$paged = 1;
		}


		$argsall = array(
			'post_type'           => 'post',
			'posts_per_page'      => 6,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'paged'               => $paged,
			'ignore_sticky_posts' => true,
		);
		if (is_category()) {
			$argsall['cat'] = get_queried_object_id();
		}
		$context['postsx'] = Timber::get_posts($argsall);
		


		$context['post_three'] = Timber::get_posts(array('post_type' => 'post', 'posts_per_page' => '3' ));


		$args5 = array(
			'post_type'           => 'post',
			'posts_per_page'      => 5,
			'meta_key'            => 'views',
			'orderby'             => 'meta_value_num',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
		);

		if (is_category()) {
			$args5['cat'] = get_queried_object_id();
		}
		$context['post_five'] = Timber::get_posts($args5);
		
		$paged = max(1, (int)get_query_var('paged') ?: (int)get_query_var('page'));
		$context['postsalltype'] = Timber::get_posts([
			'post_type'      => ['post'],
			'posts_per_page' => 9,
			'paged'     => $paged,
			'orderby'        => 'date',
			'order'          => 'DESC',
		]);



		$argswyr = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 1,
			'post__in'            => get_option('sticky_posts') ?: array(0),
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
		);

		if (is_category()) {
			$argswyr['cat'] = get_queried_object_id();
		}

		$context['featured_posts'] = Timber::get_posts($argswyr);

		// Fallback – losowy wpis
		if (count($context['featured_posts']) === 0) {
			$random_args = array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 1,
				'orderby'             => 'rand',
				'ignore_sticky_posts' => true,
			);

			if (is_category()) {
				$random_args['cat'] = get_queried_object_id();
			}

			$context['featured_posts'] = Timber::get_posts($random_args);
		}

		foreach ($context['post_five'] as $key => $post) {

			$content = get_post_field('post_content', $post->ID);

			$context['post_five'][$key]->reading_time = get_reading_time($content);
		}
		foreach ($context['featured_posts'] as $key => $post) {

			$content = get_post_field('post_content', $post->ID);

			$context['featured_posts'][$key]->reading_time = get_reading_time($content);
		}
		$context['foo']   = 'bar';
		$context['stuff'] = 'I am a value set in your functions.php file';
		$context['notes'] = 'These values are available everytime you call Timber::context();';
		$context['menu']  = Timber::get_menu();
		$context['site']  = $this;

		return $context;
	}

	public function theme_supports() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			)
		);

		/*
		 * Enable support for Post Formats.
		 *
		 * See: https://codex.wordpress.org/Post_Formats
		 */
		add_theme_support(
			'post-formats',
			array(
				'aside',
				'image',
				'video',
				'quote',
				'link',
				'gallery',
				'audio',
			)
		);

		add_theme_support( 'menus' );
	}

	/**
	 * his would return 'foo bar!'.
	 *
	 * @param string $text being 'foo', then returned 'foo bar!'.
	 */
	public function myfoo( $text ) {
		$text .= ' bar!';
		return $text;
	}

	/**
	 * This is where you can add your own functions to twig.
	 *
	 * @param Twig\Environment $twig get extension.
	 */
	public function add_to_twig( $twig ) {
		/**
		 * Required when you want to use Twig’s template_from_string.
		 * @link https://twig.symfony.com/doc/3.x/functions/template_from_string.html
		 */
		// $twig->addExtension( new Twig\Extension\StringLoaderExtension() );

		$twig->addFilter( new Twig\TwigFilter( 'myfoo', [ $this, 'myfoo' ] ) );

		return $twig;
	}
	private function require_libs(){
        require_once 'libs/options.php';
        require_once 'libs/menus.php';
        require_once 'libs/extends.php';
        require_once 'libs/cpt.php';
        // require_once 'libs/domy.php';
        require_once 'libs/gutenberg.php';
        require_once 'libs/render_blocks_acf.php';
    }

	
public function enqueue_scripts() {

    wp_enqueue_style(
        'style',
        get_template_directory_uri() . '/dist/style.css',
        [],
        $this->get_file_hash('/dist/style.css')
    );

    wp_enqueue_script(
        'scripts',
        get_template_directory_uri() . '/dist/script.js',
        [],
        $this->get_file_hash('/dist/script.js'),
        true
    );

    // Konfiguracja AJAX dla wyszukiwarki postów
    wp_localize_script( 'scripts', 'postsAutocomplete', [
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'posts_autocomplete_nonce' ),
    ] );

    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css',
        [],
        '6.6.0'
    );

}

	/**
	 * Updates Twig environment options.
	 *
	 * @link https://twig.symfony.com/doc/2.x/api.html#environment-options
	 *
	 * \@param array $options An array of environment options.
	 *
	 * @return array
	 */
	function update_twig_environment_options( $options ) {
	    // $options['autoescape'] = true;

	    return $options;
	}
}




add_action( 'wp_ajax_posts_autocomplete', 'posts_autocomplete' );
add_action( 'wp_ajax_nopriv_posts_autocomplete', 'posts_autocomplete' );

function posts_autocomplete() {

    check_ajax_referer( 'posts_autocomplete_nonce', 'nonce' );

    $search = isset( $_GET['term'] )
        ? sanitize_text_field( wp_unslash( $_GET['term'] ) )
        : '';

    if ( mb_strlen( $search ) < 3 ) {
        wp_send_json_success( [] );
    }

    $query = new WP_Query( [
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 5,
        's'                   => $search,
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    ] );

    $results = [];

    foreach ( $query->posts as $post ) {
        $results[] = [
            'title' => get_the_title( $post ),
            'url'   => get_permalink( $post ),
        ];
    }

    wp_send_json_success( $results );
}
