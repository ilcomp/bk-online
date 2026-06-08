<?php
// Защита: запускать только через WP-CLI
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    die( 'Доступно только через WP-CLI' );
}

$user_ids = get_users( array( 'role__in' => array( 'author' ), 'fields' => 'ID'  ) );
if ( empty( $user_ids ) ) {
    WP_CLI::error( "Пользователи не найдены!" );
    return;
}

// Подключаем необходимые файлы для работы с медиафайлами в бэкенде
require_once( ABSPATH . 'wp-admin/includes/image.php' );
require_once( ABSPATH . 'wp-admin/includes/file.php' );
require_once( ABSPATH . 'wp-admin/includes/media.php' );

// 1. НАСТРОЙКА ДАННЫХ ДЛЯ СИДА (Массив статей)
// Вместо этого массива можно подключить чтение из JSON или CSV файла
$articles = [
    [
        'title'   => 'Первая статья через Сидер',
        'content' => '<!-- wp:paragraph --><p>Текст первой статьи. Можно использовать Гутенберг блоки или HTML.</p><!-- /wp:paragraph -->',
    ],
    [
        'title'   => 'Второй тестовый пост',
        'content' => '<!-- wp:paragraph --><p>Еще один автоматически сгенерированный текст.</p><!-- /wp:paragraph -->',
    ]
];
// Url для скачивания заглушки со спортивной тематикой
$image_url = "https://loremflickr.com/300/500/sport/";

WP_CLI::line( "Запуск сидера... Всего статей к добавлению: " . count($articles) );

// 2. ЦИКЛ ИМПОРТА
foreach ( $articles as $index => $data ) {
    WP_CLI::line( "----------------------------------------" );
    WP_CLI::line( sprintf( "[%d/%d] Обработка: %s", $index + 1, count($articles), $data['title'] ) );

    // Создаем массив поста
    $post_data = [
        'post_title'   => $data['title'],
        'post_content' => $data['content'],
        'post_status'  => 'publish',
        'post_author'  => $user_ids[ array_rand( $user_ids ) ],
        'post_type'    => 'post',
    ];

    // Вставляем пост в базу данных
    $post_id = wp_insert_post( $post_data );

    if ( is_wp_error( $post_id ) ) {
        WP_CLI::error( "Не удалось создать пост: " . $post_id->get_error_message(), false );
        continue;
    }

    WP_CLI::success( "Создан пост ID: $post_id" );

    // 3. ЗАГРУЗКА И ПРИВЯЗКА КАРТИНКИ
    WP_CLI::line( "Загрузка изображения: " . $image_url );
    $tmp = download_url( $image_url );
    if ( ! is_wp_error( $tmp ) ) {
        $file_array = [
            'name'     => "post-{$post_id}.jpg",
            'tmp_name' => $tmp,
        ];

        // Загружаем картинку к конкретному посту
        $attachment_id = media_handle_sideload( $file_array, $post_id );

        if ( is_string( $tmp ) && file_exists( $tmp ) ) {
            @unlink( $tmp );
        }

        if ( is_wp_error( $attachment_id ) ) {
            WP_CLI::warning( "Ошибка импорта медиа: " . $attachment_id->get_error_message() );
        } else {
            // Устанавливаем загруженную картинку как Featured Image (Миниатюру)
            set_post_thumbnail( $post_id, $attachment_id );
            WP_CLI::success( "Картинка успешно добавлена (Медиа ID: $attachment_id) и сделана миниатюрой." );
        }
    } else {
        WP_CLI::warning( "Ошибка скачивания картинки: " . $tmp->get_error_message() );
    }
}

WP_CLI::line( "----------------------------------------" );
WP_CLI::success( "Сид успешно завершен!" );
