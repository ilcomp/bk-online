<?php
// Защита: запуск только через WP-CLI
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    die( 'Доступно только через WP-CLI' );
}

// Проверяем, активен ли плагин ACF
if ( ! function_exists( 'update_field' ) ) {
    WP_CLI::error( "Ошибка: Плагин Advanced Custom Fields (ACF) не установлен или не активирован!" );
}


// Списки для генерации реалистичных профилей
$countries = ['Россия', 'Беларусь', 'Казахстан', 'Армения', 'Узбекистан'];
$bios = [
    "Профессиональный каппер. Специализируюсь на хоккее (КХЛ, НХЛ). Опыт в аналитике более 5 лет.",
    "Аналитик футбольных матчей топ-лиг. Только глубокий разбор статистики и движения коэффициентов.",
    "Эксперт по теннису и баскетболу. Занимаюсь прогнозированием профессионально, строгий банк-менеджмент.",
    "Каппер со стажем. Прогнозы на основе математических моделей и инсайдерской информации.",
    "Спортивный журналист и аналитик. Прогнозы на хоккей и футбол с детальным описанием каждого исхода."
];

// 1. ДАННЫЕ ДЛЯ СИДА (Массив авторов с ACF-полями)
$authors_data = [
    [
        'login'    => 'ivan_expert',
        'email'    => 'ivan@example.com',
        'password' => 'SecurePass123!',
        'nicename' => 'Иван Экспертов',
        // Ваши кастомные поля ACF (замените ключи на свои)
        'acf_fields' => [
            'author_age'   => rand( 23, 45 ),
            'author_country' => $countries[ array_rand( $countries ) ],
            'author_vk'  => "https://vk.com/ivan_expert",
            'author_telegram'  => "https://t.me/ivan_expert",
            'author_youtube' => ""
        ]
    ]
];
// Url для скачивания заглушки со спортивной тематикой
$image_url = "https://loremflickr.com/300/300/man,manager,sport/";

// --- 0. РЕГИСТРАЦИЯ ГРУППЫ ПОЛЕЙ ACF ЧЕРЕЗ КОД ---
if ( function_exists( 'acf_add_local_field_group' ) ) {
    acf_add_local_field_group( array(
        'key'    => 'group_author_sport_data', // Уникальный ключ группы
        'title'  => 'Данные автора (спорт)',
        'fields' => array(
            array(
                'key'               => 'field_author_sport_categories', // Фиксированный ключ поля для сида
                'label'             => 'Категории спорта',
                'name'              => 'author_sport_categories', // Имя поля для get_field()
                'type'              => 'taxonomy',
                'taxonomy'          => 'sport_category', // Ваша таксономия
                'field_type'        => 'checkbox',       // Внешний вид: флажки
                'add_term'          => 1,                // Разрешить создание термов из интерфейса
                'save_terms'        => 1,                // КРИТИЧНО: сохранять в связи WP
                'load_terms'        => 1,
                'return_format'     => 'object',         // Возвращать объект терма в get_field()
                'multiple'          => 1,
            ),
            // Вы можете добавить сюда же поля для статистики, если они еще не созданы:
            /*
            array(
                'key'   => 'field_predictions_count',
                'label' => 'Всего прогнозов',
                'name'  => 'predictions_count',
                'type'  => 'number',
            ),
            */
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'user_role', // Привязываем к профилю пользователя
                    'operator' => '==',
                    'value'    => 'all',       // Показывать для всех ролей (или 'author')
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
    ) );
}

// Создаем или получаем ID термина "Футбол" в нашей таксономии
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

// 2. ЦИКЛ ИМПОРТА И ОБНОВЛЕНИЯ
foreach ( $authors_data as $index => $data ) {
    WP_CLI::line( "----------------------------------------" );
    WP_CLI::line( sprintf( "[%d/%d] Обработка автора: %s", $index + 1, count($authors_data), $data['login'] ) );

    // Проверяем, существует ли уже пользователь с таким email или логином
    $user_id = username_exists( $data['login'] ) ?: email_exists( $data['email'] );
    $username = $data['login'];

    if ( ! $user_id ) {
        // Создаем нового пользователя с ролью 'author'
        $user_id = wp_insert_user( [
            'user_login'   => $data['login'],
            'user_email'   => $data['email'],
            'user_pass'    => $data['password'],
            'display_name' => $data['nicename'],
            'role'         => 'author', // Назначаем роль Автора
        ] );

        if ( is_wp_error( $user_id ) ) {
            WP_CLI::warning( "Не удалось создать автора: " . $user_id->get_error_message() );
            continue;
        }
        WP_CLI::success( "Создан новый автор с ID: $user_id" );
    } else {
        WP_CLI::line( "Автор уже существует. ID: $user_id." );
    }

    WP_CLI::line( "Обновляем его ACF поля..." );
    // --- 1. ЛИЧНЫЕ ДАННЫЕ И СОЦСЕТИ (через update_user_meta) ---
    $age     = rand( 23, 45 );
    $country = $countries[ array_rand( $countries ) ];
    
    update_user_meta( $user_id, 'author_age', $age );
    update_user_meta( $user_id, 'author_country', $country );
    
    // Соцсети на основе логина пользователя
    update_user_meta( $user_id, 'author_vk', "https://vk.com/{$username}" );
    update_user_meta( $user_id, 'author_telegram', "https://t.me/{$username}" );
    update_user_meta( $user_id, 'author_youtube', "https://youtube.com/@{$username}" );

    // --- 2. БИОГРАФИЯ (description) ---
    $random_bio = $bios[ array_rand( $bios ) ];
    wp_update_user( array(
        'ID'          => $user_id,
        'description' => $random_bio
    ) );

    // --- 3. МАТЕМАТИЧЕСКАЯ СТАТИСТИКА (ACF / Meta) ---
    $total_predictions = rand( 15, 120 );
    $wins              = rand( 0, $total_predictions );
    $remains           = $total_predictions - $wins;
    $refunds           = rand( 0, $remains );
    $losses            = $remains - $refunds;

    $profit_factor = ( $wins * 1.85 ) - ( $losses * 1.0 ) - ( $wins + $losses );
    $profit        = round( $profit_factor * rand( 4, 12 ), 1 );

    $user_target = 'user_' . $user_id;

    update_field( 'predictions_count', $total_predictions, $user_target );
    update_field( 'wins_count', $wins, $user_target );
    update_field( 'refunds_count', $refunds, $user_target );
    update_field( 'losses_count', $losses, $user_target );
    update_field( 'total_profit', $profit, $user_target );
    update_field( 'author_sport_categories', [$term_id], $user_target );

    wp_set_object_terms( $user_id, array( $term_id ), 'sport_category', false );
    update_field( 'field_author_sport_categories', array( $term_id ), $user_target );


    // --- 4. АВАТАРКА (Скачивание и привязка к профилю) ---
    // Скачиваем файл во временную директорию и загружаем в медиатеку
    WP_CLI::line( "Загрузка изображения: " . $image_url );
    $tmp = download_url( $image_url );
    if ( ! is_wp_error( $tmp ) ) {

        $file_array = array(
            'name'     => "avatar-author-{$user_id}.jpg",
            'tmp_name' => $tmp,
        );

        // Загружаем картинку без привязки к конкретному посту (post_id = 0)
        $attachment_id = media_handle_sideload( $file_array, 0 );

        if ( is_string( $tmp ) && file_exists( $tmp ) ) {
            @unlink( $tmp );
        }

        if ( ! is_wp_error( $attachment_id ) ) {
            update_user_meta( $user_id, 'wp_user_avatar', $attachment_id );
            // update_user_meta( $user_id, 'author_custom_avatar', wp_get_attachment_url($attachment_id) );
        }
    } else {
        WP_CLI::warning( "Ошибка скачивания картинки: " . $tmp->get_error_message() );
    }
}

WP_CLI::line( "----------------------------------------" );
WP_CLI::success( "Сид ACF полей авторов успешно завершен!" );
