<?php
/**
 * Функции и настройки темы bk-online
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Защита от прямого доступа
}

/**
 * 1. Инициализация базовых возможностей темы
 */
function bk_online_theme_setup() {
	// Автоматический вывод тега <title> через WordPress (и плагины вроде Yoast SEO)
	add_theme_support( 'title-tag' );

	// Поддержка миниатюр (Featured Images) для записей
	add_theme_support( 'post-thumbnails' );

	// Регистрация меню (если понадобятся в шапке или подвале)
	register_nav_menus( array(
		'main-menu'   => 'Главное меню',
		'footer-menu' => 'Меню в футере',
	) );
}
add_action( 'after_setup_theme', 'bk_online_theme_setup' );

/**
 * 2. Подключение стилей и скриптов
 */
function bk_online_enqueue_styles() {
    $styles_to_merge = array(
        get_template_directory() . '/css/main.css',
        get_template_directory() . '/css/block-articles.css',
        get_template_directory() . '/css/block-tips.css',
        get_template_directory() . '/css/block-author.css',
        get_template_directory() . '/css/content-author.css',
        get_template_directory() . '/css/content-author-statistica.css',
    );

	// Пути к файлам на сервере для проверки даты изменения
	$style_path  = get_template_directory() . '/css/style.css';
	$script_path = get_template_directory() . '/js/script.js';

	$need_rebuild = false;
	// 1. Проверяем, существует ли финальный файл
	if ( ! file_exists( $style_path ) ) {
        $need_rebuild = true;
    } else {
        // 2. Сравниваем время изменения финального файла и исходников
        $final_mtime = filemtime( $style_path );
        foreach ( $styles_to_merge as $src_file ) {
            if ( file_exists( $src_file ) && filemtime( $src_file ) > $final_mtime ) {
                $need_rebuild = true;
                break;
            }
        }
    }
	// 3. Если один из исходников обновился, склеиваем их заново
    if ( $need_rebuild ) {
        $merged_content = '';
        foreach ( $styles_to_merge as $src_file ) {
            if ( file_exists( $src_file ) ) {
                $merged_content .= "/* --- Merged: " . basename( $src_file ) . " --- */\n";
                $merged_content .= file_get_contents( $src_file ) . "\n\n";
            }
        }
        // Записываем контент в итоговый файл
        file_put_contents( $style_path, $merged_content );
        // Очищаем кэш состояния файлов, чтобы filemtime ниже вернул точное новое время
        clearstatcache( true, $style_path );
    }

	// Получаем время изменения или ставим дефолтную версию, если файла нет
	$style_ver  = file_exists( $style_path ) ? filemtime( $style_path ) : '1.0.0';
	$script_ver = file_exists( $script_path ) ? filemtime( $script_path ) : '1.0.0';

	// Подключение стилей с динамической версией
	wp_enqueue_style( 'bk-online-main-style', get_template_directory_uri() . '/css/style.css', array(), $style_ver );
	// Подключение скрипта с динамической версией
	wp_enqueue_script( 'bk-online-main-script', get_template_directory_uri() . '/js/script.js', array('jquery'), $script_ver, true );
}

add_action( 'wp_enqueue_scripts', 'bk_online_enqueue_styles' );

function bk_online_menu_link_class( $atts, $item, $args ) {
	if ( is_object( $args ) && isset( $args->theme_location ) && $args->theme_location === 'main-menu' ) {
		$atts['class'] = 'menu__link';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'bk_online_menu_link_class', 10, 3 );


/**
 * 1. РЕГИСТРАЦИЯ ТИПА ЗАПИСИ "TIPS" (ПРОГНОЗЫ)
 */
add_action( 'init', function() {
    // Регистрируем таксономию (Категорию спорта)
    if ( ! taxonomy_exists( 'sport_category' ) ) {
        register_taxonomy( 'sport_category', 'tips', array(
            'labels' => array(
                'name'              => 'Категории спорта',
                'singular_name'     => 'Категория спорта',
                'search_items'      => 'Искать категории',
                'all_items'         => 'Все категории',
                'parent_item'       => 'Родительская категория',
                'parent_item_colon' => 'Родительская категория:',
                'edit_item'         => 'Редактировать категорию',
                'update_item'       => 'Обновить категорию',
                'add_new_item'      => 'Добавить новую категорию',
                'new_item_name'     => 'Название новой категории',
                'menu_name'         => 'Категории спорта',
            ),
            'hierarchical'      => true, // Будет вести себя как стандартные рубрики
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
        ) );
    }

    // Регистрируем тип записи "Прогнозы"
    if ( ! post_type_exists( 'tips' ) ) {
        register_post_type( 'tips', array(
            'labels' => array(
                'name'          => 'Прогнозы',
                'singular_name' => 'Прогноз',
                'menu_name'     => 'Прогнозы (Tips)',
            ),
            'public'       => true,
            'has_archive'  => true,
            'supports'     => array( 'title', 'editor', 'author' ),
            'show_in_rest' => true,
            'taxonomies'   => array( 'sport_category' ), // Связываем с таксономией
        ) );
    }
} );

add_action( 'acf/init', function() {
    if ( function_exists( 'acf_add_local_field_group' ) ) {
        acf_add_local_field_group( array(
            'key'    => 'group_sport_category_fields',
            'title'  => 'Дополнительные настройки спорта',
            'fields' => array(
                array(
                    'key'       => 'field_sport_key',
                    'label'     => 'Ключ спорта (для интеграций)',
                    'name'      => 'sport_key', // Наш слаг для update_field
                    'type'      => 'text',
                    'required'  => 1, // Обязательное поле
                    'placeholder' => 'Например: football, hockey, tennis',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param'    => 'taxonomy',
                        'operator' => '==',
                        'value'    => 'sport_category', // Привязываем к вашей таксономии
                    ),
                ),
            ),
        ) );
    }
} );