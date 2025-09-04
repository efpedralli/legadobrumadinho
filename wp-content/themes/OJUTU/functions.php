<?php
/**
 * Ojutu functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Ojutu
 */

if ( ! function_exists( 'ojutu_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function ojutu_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on Ojutu, use a find and replace
		 * to change 'ojutu' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'ojutu', get_template_directory() . '/languages' );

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

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus( array(
			'menu-1' => esc_html__( 'Primary', 'ojutu' ),
		) );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		// Set up the WordPress core custom background feature.
		add_theme_support( 'custom-background', apply_filters( 'ojutu_custom_background_args', array(
			'default-color' => 'ffffff',
			'default-image' => '',
		) ) );

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support( 'custom-logo', array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		) );
	}
endif;
add_action( 'after_setup_theme', 'ojutu_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function ojutu_content_width() {
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters( 'ojutu_content_width', 640 );
}
add_action( 'after_setup_theme', 'ojutu_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function ojutu_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'ojutu' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'ojutu' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'ojutu_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function ojutu_scripts() {
	wp_enqueue_style( 'ojutu-style', get_stylesheet_uri() );
	wp_enqueue_script( 'responsive', get_template_directory_uri() . '/js/responsive.js', array ( 'jquery' ), 1.1, true);
	wp_enqueue_script( 'ojutu-navigation', get_template_directory_uri() . '/js/navigation.js', array(), '20151215', true );
	wp_enqueue_script( 'ojutu-skip-link-focus-fix', get_template_directory_uri() . '/js/skip-link-focus-fix.js', array(), '20151215', true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ojutu_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

//Contador de visualização de posts
function setPostViews($postID) {
	$countKey = 'post_views_count';
	$count = get_post_meta($postID, $countKey, true);
	if($count==''){
		$count = 0;
		delete_post_meta($postID, $countKey);
		add_post_meta($postID, $countKey, '0');
	}else{
		$count++;
		update_post_meta($postID, $countKey, $count);
	}
}


//Remover o wp-block-library
function dm_remove_wp_block_library_css(){
	if ( is_home() ) {
		wp_dequeue_style( 'wp-block-library' );
	}	
}
add_action( 'wp_enqueue_scripts', 'dm_remove_wp_block_library_css' );

// REMOVE WP EMOJI
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );



//Ocultar a barra adm
function my_function_admin_bar(){
return false;
}
add_filter( 'show_admin_bar' , 'my_function_admin_bar');



//Exibir scripts e css de contato se houver shortcode na página
//USAR SEMPRE DENTRO DA PÁGINA O SHORTCODE
function rjs_lwp_contactform_css_js() {
	global $post;
	if( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'contact-form-7') ) {
		wp_enqueue_script('contact-form-7');
		wp_enqueue_style('contact-form-7');
		wp_enqueue_script('google-recaptcha');
		wp_enqueue_script( 'wpcf7-recaptcha' );     
		wp_enqueue_style( 'wpcf7-recaptcha' );

	}else{
		wp_dequeue_script( 'contact-form-7' );
		wp_dequeue_style( 'contact-form-7' );
		wp_dequeue_script('google-recaptcha');
		wp_dequeue_script( 'wpcf7-recaptcha' );     
		wp_dequeue_style( 'wpcf7-recaptcha' );
	}
}
add_action( 'wp_enqueue_scripts', 'rjs_lwp_contactform_css_js', 99);

//Se a página usar jquery, usar esse código para chamar o script
function theme_scripts() {
	wp_enqueue_script('jquery');
}
add_action('wp_enqueue_scripts', 'theme_scripts');

// Mover scripts para o rodapé
function js_to_footer() {
    wp_scripts()->add_data( 'jquery', 'group', 1 );
    wp_scripts()->add_data( 'jquery-core', 'group', 1 );
    wp_scripts()->add_data( 'jquery-migrate', 'group', 1 );
}
add_action( 'wp_enqueue_scripts', 'js_to_footer' );

function rel_next_prev() {
	global $paged;
	$default_posts_per_page = get_option( 'posts_per_page' );
	echo '<link rel="canonical" href="'.get_pagenum_link( $paged ).'">';

	if ( get_previous_posts_link() ) {
		echo '<link rel="prev" href="'.get_pagenum_link( $paged - 1 ).'" />';
	}


if ( get_next_posts_link(null, $default_posts_per_page) ) {
	echo '<link rel="next" href="'.get_pagenum_link( $paged + 1 ).'" />';

}

}
add_action( 'wp_head', 'rel_next_prev' );

function re_rewrite_rules() {
	global $wp_rewrite;
    // $wp_rewrite->author_base = $author_slug;
//  print_r($wp_rewrite);
	$wp_rewrite->author_base        = 'autor';
	$wp_rewrite->search_base        = 'buscar';
	$wp_rewrite->comments_base      = 'comentarios';
	$wp_rewrite->pagination_base    = 'pagina';
	$wp_rewrite->flush_rules();
}
add_action('init', 're_rewrite_rules');

// Register Custom Post Type
function banner() {

	$labels = array(
		'name'                  => 'banners',
		'singular_name'         => 'banner',
		'menu_name'             => 'Banners',
		'name_admin_bar'        => 'Banner',
		'archives'              => 'Arquivos',
		'attributes'            => 'Atributos',
		'parent_item_colon'     => 'Item Pai',
		'all_items'             => 'Todos os Itens',
		'add_new_item'          => 'Adicionar Novo Item',
		'add_new'               => 'Adicionar Novo',
		'new_item'              => 'Novo Item',
		'edit_item'             => 'Editar Item',
		'update_item'           => 'Atualizar Item',
		'view_item'             => 'Ver Item',
		'view_items'            => 'Ver Itens',
		'search_items'          => 'Buscar Item',
		'not_found'             => 'Não Encontrado',
		'not_found_in_trash'    => 'Não Encontrado na Lixeira',
		'featured_image'        => 'Imagem Destacada',
		'set_featured_image'    => 'Definir Imagem Destacada',
		'remove_featured_image' => 'Remover Imagem Destacada',
		'use_featured_image'    => 'Usar como Imagem Destacada',
		'insert_into_item'      => 'Inserir no Item',
		'uploaded_to_this_item' => 'Carregado Neste Item',
		'items_list'            => 'Lista de Itens',
		'items_list_navigation' => 'Lista de Navegação dos Itens',
		'filter_items_list'     => 'Filtrar Itens da Lista',
	);
	$args = array(
		'label'                 => 'banner',
		'description'           => 'banner',
		'labels'                => $labels,
		'supports'              => array( 'title' ),
		'hierarchical'          => false,
		'taxonomies'            => array( 'traducao' ),
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-images-alt',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'exclude_from_search'   => false,
		'publicly_queryable'    => false,
		'capability_type'       => 'page',
	);
	register_post_type( 'banner', $args );

}
add_action( 'init', 'banner', 0 );

add_post_type_support( 'page', 'excerpt' );

// Register Custom Post Type
function Serviços() {

	$labels = array(
		'name'                  => 'Serviços',
		'singular_name'         => 'Serviço',
		'menu_name'             => 'Serviços',
		'name_admin_bar'        => 'Serviços',
		'archives'              => 'Arquivos',
		'attributes'            => 'Atributos',
		'parent_item_colon'     => 'Item Pai',
		'all_items'             => 'Todos os Itens',
		'add_new_item'          => 'Adicionar Novo Item',
		'add_new'               => 'Adicionar Novo',
		'new_item'              => 'Novo Item',
		'edit_item'             => 'Editar Item',
		'update_item'           => 'Atualizar Item',
		'view_item'             => 'Ver Item',
		'view_items'            => 'Ver Itens',
		'search_items'          => 'Buscar Item',
		'not_found'             => 'Não Encontrado',
		'not_found_in_trash'    => 'Não Encontrado na Lixeira',
		'featured_image'        => 'Imagem Destacada',
		'set_featured_image'    => 'Definir Imagem Destacada',
		'remove_featured_image' => 'Remover Imagem Destacada',
		'use_featured_image'    => 'Usar como Imagem Destacada',
		'insert_into_item'      => 'Inserir no Item',
		'uploaded_to_this_item' => 'Carregado Neste Item',
		'items_list'            => 'Lista de Itens',
		'items_list_navigation' => 'Nevegação da Lista de Itens',
		'filter_items_list'     => 'Filtrar Lista de Itens',
	);
	$args = array(
		'label'                 => 'Serviço',
		'description'           => 'servicos',
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-hammer',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'servicos', $args );

}
add_action( 'init', 'Serviços', 0 );

// Register Custom Post Type
function portfolio() {

	$labels = array(
		'name'                  => 'Portfolios',
		'singular_name'         => 'Portfólio',
		'menu_name'             => 'Portfólio',
		'name_admin_bar'        => 'Portfólio',
		'archives'              => 'Arquivos',
		'attributes'            => 'Atributos',
		'parent_item_colon'     => 'Item Pai',
		'all_items'             => 'Todos os Itens',
		'add_new_item'          => 'Adicionar Novo Item',
		'add_new'               => 'Adicionar Novo',
		'new_item'              => 'Novo Item',
		'edit_item'             => 'Editar Item',
		'update_item'           => 'Atualizar Item',
		'view_item'             => 'Ver Item',
		'view_items'            => 'Ver Itens',
		'search_items'          => 'Buscar Item',
		'not_found'             => 'Não Encontrado',
		'not_found_in_trash'    => 'Não Encontrado na Lixeira',
		'featured_image'        => 'Imagem Destacada',
		'set_featured_image'    => 'Definir Imagem Destacada',
		'remove_featured_image' => 'Remover Imagem Destacada',
		'use_featured_image'    => 'Usar Como Imagem Destacada',
		'insert_into_item'      => 'Inserir no Item',
		'uploaded_to_this_item' => 'Carregado Neste Item',
		'items_list'            => 'Lista de Itens',
		'items_list_navigation' => 'Navegação da Lista de Itens',
		'filter_items_list'     => 'Filtrar Lista de Itens',
	);
	$args = array(
		'label'                 => 'Portfólio',
		'description'           => 'Portfólio',
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-table-row-after',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'portfolio', $args );

}
add_action( 'init', 'portfolio', 0 );

// Register Custom Post Type
function depoimentos() {

	$labels = array(
		'name'                  => 'Depoimentos',
		'singular_name'         => 'Depoimento',
		'menu_name'             => 'Depoimentos',
		'name_admin_bar'        => 'Depoimentos',
		'archives'              => 'Arquivos',
		'attributes'            => 'Atributos',
		'parent_item_colon'     => 'Item Pai',
		'all_items'             => 'Todos os Itens',
		'add_new_item'          => 'Adicionar Novo Item',
		'add_new'               => 'Adicionar Novo',
		'new_item'              => 'Novo Item',
		'edit_item'             => 'Editar Item',
		'update_item'           => 'Atualizar Item',
		'view_item'             => 'Ver Item',
		'view_items'            => 'Ver Itens',
		'search_items'          => 'Buscar Item',
		'not_found'             => 'Não Encontrado',
		'not_found_in_trash'    => 'Não Encontrado na Lixeira',
		'featured_image'        => 'Imagem Destacada',
		'set_featured_image'    => 'Definir Imagem Destacada',
		'remove_featured_image' => 'Remover Imagem Destacada',
		'use_featured_image'    => 'Usar Como Imagem Destacada',
		'insert_into_item'      => 'Inserir no Item',
		'uploaded_to_this_item' => 'Atualizado para este Item',
		'items_list'            => 'Lista de Itens',
		'items_list_navigation' => 'Navegação da Lista de Itens',
		'filter_items_list'     => 'Filtrar Lista de Itens',
	);
	$args = array(
		'label'                 => 'Depoimento',
		'description'           => 'Depoimentos',
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-microphone',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'Depoimentos', $args );

}
add_action( 'init', 'depoimentos', 0 );

// Register Custom Post Type
function videos() {

	$labels = array(
		'name'                  => 'Vídeos',
		'singular_name'         => 'Vídeo',
		'menu_name'             => 'Vídeos',
		'name_admin_bar'        => 'Vídeos',
		'archives'              => 'Arquivos',
		'attributes'            => 'Atributos',
		'parent_item_colon'     => 'Item pai',
		'all_items'             => 'Todos os itens',
		'add_new_item'          => 'Adicionar novo item',
		'add_new'               => 'Adicionar Novo',
		'new_item'              => 'Novo item',
		'edit_item'             => 'Editar item',
		'update_item'           => 'Atualizar item',
		'view_item'             => 'Ver item',
		'view_items'            => 'Ver itens',
		'search_items'          => 'Buscar item',
		'not_found'             => 'Não encontrado',
		'not_found_in_trash'    => 'Não encontrado na lixeira',
		'featured_image'        => 'Imagem destacada',
		'set_featured_image'    => 'Definir imagem destacada',
		'remove_featured_image' => 'Remover imagem destacada',
		'use_featured_image'    => 'Usar como imagem destacada',
		'insert_into_item'      => 'Inserir no item',
		'uploaded_to_this_item' => 'Atualizado neste item',
		'items_list'            => 'Lista de itens',
		'items_list_navigation' => 'Navegação da lista de itens',
		'filter_items_list'     => 'Filtrar lista de itens',
	);
	$args = array(
		'label'                 => 'Vídeo',
		'description'           => 'Vídeos',
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-format-video',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'videos', $args );

}
add_action( 'init', 'videos', 0 );