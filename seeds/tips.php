<?php
// Защита: запуск только через WP-CLI
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    die( 'Доступно только через WP-CLI' );
}

// Проверяем, активен ли плагин ACF
if ( ! function_exists( 'update_field' ) ) {
    WP_CLI::error( "Ошибка: Плагин Advanced Custom Fields (ACF) не установлен или не активирован!" );
}

$user_ids = get_users( array( 'role__in' => array( 'author' ), 'fields' => 'ID'  ) );
if ( empty( $user_ids ) ) {
    WP_CLI::error( "Пользователи не найдены!" );
    return;
}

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

/**
 * 2. WP-CLI СИДЕР ДЛЯ СОЗДАНИЯ ПРОГНОЗОВ С МЕТА-ПОЛЯМИ ACF
 */
// Получаем количество из флага --count (по умолчанию 15)
$count = isset( $assoc_args['count'] ) ? intval( $assoc_args['count'] ) : 15;

// Данные для генерации спортивных событий
$leagues = [
    'КХЛ' => ['ЦСКА', 'СКА', 'Металлург Мг', 'Трактор', 'Ак Барс', 'Локомотив', 'Динамо М'],
    'НХЛ' => ['Рейнджерс', 'Вашингтон', 'Тампа-Бэй', 'Колорадо', 'Эдмонтон', 'Флорида']
];

$outcomes = ['Победит Команда 1', 'Победит Команда 2', 'Тотал больше 4.5', 'Тотал меньше 5.5', 'Ничья в основном времени'];

WP_CLI::log( sprintf( "Запуск генерации %d прогнозов типа 'tips'...", $count ) );

// 1. Проверяем или создаем категорию спорта
$term_name = 'Футбол';
$sport_key = 'football'; // Получим 'hockey'
$term_id   = 0;
$term = term_exists( $term_name, 'sport_category' );
if ( ! $term ) {
    $term = wp_insert_term( $term_name, 'sport_category' );
}

if ( ! is_wp_error( $term ) ) {
    $term_id = intval( $term['term_id'] );
    update_field( 'sport_key', $sport_key, 'term_' . $term_id );
    
    WP_CLI::success( sprintf( "Категория '%s' обновлена. Ключ '%s' успешно записан!", $term_name, $sport_key ) );
} else {
    WP_CLI::error( "Ошибка при работе с категорией: " . $term->get_error_message() );
}

for ( $i = 0; $i < $count; $i++ ) {
    // Выбираем случайную лигу и пару команд
    $league = array_rand( $leagues );
    $teams_pool = $leagues[$league];
    shuffle( $teams_pool );
    
    $team_1 = $teams_pool[0];
    $team_2 = $teams_pool[1];

    $random_author_id = $user_ids[ array_rand( $user_ids ) ];
    $post_title = sprintf( "[%s] %s — %s", $league, $team_1, $team_2 );
    
    // Дата самого матча (в пределах следующих 10 дней)
    $match_timestamp = strtotime( '+' . rand( 1, 10 ) . ' days ' . rand( 12, 21 ) . ':00:00' );
    $match_date_acf = date( 'Y-m-d H:i:s', $match_timestamp ); // Формат даты для ACF DateTime Picker

    // 1. Создаем сам пост в таблице wp_posts
    $post_id = wp_insert_post( array(
        'post_title'   => wp_strip_all_tags( $post_title ),
        'post_content' => 'Детальный предматчевый разбор команд. Анализ последних очных встреч, текущей формы игроков и кадровых потерь перед игрой.',
        'post_status'  => 'publish',
        'post_type'    => 'tips',
        'post_author'  => $random_author_id,
    ) );

    if ( $post_id && ! is_wp_error( $post_id ) ) {
        // ПРИВЯЗКА КАТЕГОРИИ СПОРТА (таксономии)
        if ( $term_id ) {
            wp_set_post_terms( $post_id, array( $term_id ), 'sport_category' );
        }
        
        // 2. ЗАПОЛНЯЕМ МЕТА-ПОЛЯ ЧЕРЕЗ ACF (используем update_field)
        // Замените первый аргумент (клик-имя) на ваши реальные Slug полей из ACF
        update_field( 'home_team', $team_1, $post_id );
        update_field( 'away_team', $team_2, $post_id );
        update_field( 'league_name', $league, $post_id );
        update_field( 'event_date', $match_date_acf, $post_id );
        update_field( 'prediction_bet', $outcomes[ array_rand( $outcomes ) ], $post_id );
        update_field( 'odds', round( rand( 160, 350 ) / 100, 2 ), $post_id ); // Коэффициент, например, 1.85 или 2.40

        WP_CLI::line( sprintf( "✓ Создан тип записи 'tips' ID %d: %s", $post_id, $post_title ) );
    }
}

WP_CLI::success( "Все прогнозы 'tips' с мета-полями ACF успешно сгенерированы!" );
