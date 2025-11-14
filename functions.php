<?php
add_action('wp_enqueue_scripts', 'study_pro_scripts');

function study_pro_scripts()
{
    wp_enqueue_style('study_pro_scripts-style', get_stylesheet_uri());

    wp_enqueue_script('study_pro_scripts-scripts', get_template_directory_uri() . '/js/app.min.js', array(), null, true);
}
;

add_theme_support('custom-logo');
add_theme_support('post-thumbnails');
add_theme_support('title-tag');


add_action('after_setup_theme', function ()
{
    register_nav_menus([
        'header-menu'     => 'Верхняя область',
        'header-mob-menu' => 'Мобильное меню',
        'footer-menu'     => 'Нижняя область',

    ]);
});

// Изменяет основные параметры меню
add_filter('wp_nav_menu_args', 'filter_wp_menu_args');


// Изменяем атрибут class у тега li
add_filter('nav_menu_css_class', 'filter_nav_menu_css_classes', 10, 4);

// Добавляем классы ссылкам
add_filter('nav_menu_link_attributes', 'filter_nav_menu_link_attributes', 10, 4);

function filter_wp_menu_args($args)
{
    if ($args['theme_location'] === 'header-menu') {
        $args['container']  = false;
        $args['items_wrap'] = '<ul class="%2$s">%3$s</ul>';
        $args['menu_class'] = 'header__nav-ul';
    }
    if ($args['theme_location'] === 'header-mob-menu') {
        $args['container']  = false;
        $args['items_wrap'] = '<ul class="%2$s">%3$s</ul>';
        $args['menu_class'] = 'header__nav-ul-mob';
    }
    return $args;
}



function filter_nav_menu_css_classes($classes, $item, $args, $depth)
{
    if ($args->theme_location === 'header-menu') {
        $classes = [
            'header__submenu-li',
            'header__submenu-li_lvl_' . ($depth + 1)
        ];
        if ($item->current) {
            $classes[] = 'header__nav-li--active';
        }
    }
    if ($args->theme_location === 'header-mob-menu') {
        $classes = [
            'header-mob__nav-li',
            'header-mob__nav-li_lvl_' . ($depth + 1)
        ];
        if ($item->current) {
            $classes[] = 'header-mob__nav-li--active';
        }
    }
    return $classes;
}



function filter_nav_menu_link_attributes($atts, $item, $args, $depth)
{
    if ($args->theme_location === 'header-menu') {
        $atts['class'] = 'header__nav-a';
        if ($item->current) {
            $atts['class'] .= ' header__nav-a--active';
        }
    }
    if ($args->theme_location === 'header-mob-menu') {
        $atts['class'] = 'header-mob__nav-link';
        if ($item->current) {
            $atts['class'] .= ' header-mob__nav-link--active';
        }
    }
    return $atts;
}



//Custom CSS Widget
add_action('admin_menu', 'custom_css_hooks');
add_action('save_post', 'save_custom_css');
add_action('wp_head', 'insert_custom_css');
function custom_css_hooks()
{
    add_meta_box(
        'custom_css',
        'Custom CSS',
        'custom_css_input',
        'post',
        'normal',
        'high'
    );
    add_meta_box(
        'custom_css',
        'Custom CSS',
        'custom_css_input',
        'page',
        'normal',
        'high'
    );
}
function custom_css_input()
{
    global $post;
    echo '<input type="hidden" name="custom_css_noncename" id="custom_css_noncename"
value="' . wp_create_nonce('custom-css') . '" />';
    echo '<textarea name="custom_css" id="custom_css" rows="5" cols="30"
style="width:100%;">' . get_post_meta($post->ID, '_custom_css', true) . '</textarea>';
}
function save_custom_css($post_id)
{
    if (!wp_verify_nonce($_POST['custom_css_noncename'], 'custom-css'))
        return $post_id;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        return $post_id;
    $custom_css = $_POST['custom_css'];
    update_post_meta($post_id, '_custom_css', $custom_css);
}
function insert_custom_css()
{
    if (is_page() || is_single()) {
        if (have_posts()):
            while (have_posts()):
                the_post();
                echo '<style type="text/css">' . get_post_meta(get_the_ID(), '_custom_css', true) . '
</style>';
            endwhile;
        endif;
        rewind_posts();
    }
}

add_action('init', 'admin_bar' );

function admin_bar(){

	if( is_user_logged_in() ){
		add_filter( 'show_admin_bar', '__return_true' , 1000 );
	}
}
?>


