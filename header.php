<?php
/**
 * Шаблон шапки темы bk-online
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo( 'charset' ); ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <link rel="profile" href="http://gmpg.org/xfn/11"/>
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>

    <header class="header">
        <div class="big-container">
            <div class="big-container__row">
                <!-- Динамический логотип со ссылкой на главную -->
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php bloginfo( 'name' ); ?>" class="header__logo" rel="home">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                </a>
                
                <div class="header__row">
                    <!-- Виджет/Блок новости дня (можно управлять через кастомные поля или последнюю запись) -->
                    <div class="header__match widget-match-day">
                        <p class="widget-match-day__text">Компания Winline устраивает очередную раздачу фрибетов — новый этап акции уже начался</p>
                        <a class="widget-match-day__link" href="<?php echo esc_url( home_url( '/news/kompaniya-winline-ustraivaet-ocherednuyu-razdachu-fribetov-novyj-etap-aktsii-uzhe-nachalsya/' ) ); ?>">Подробнее</a>
                    </div>

                    <!-- Правильная форма поиска WordPress -->
                    <form role="search" method="get" id="searchform" class="header__search-block" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <input type="text" value="<?php echo get_search_query(); ?>" name="s" id="s" placeholder="Поиск"/>
                        <label class="search-submit" for="s"></label>
                        <a href="#" class="header__search-btn" rel="nofollow">
                            <i class="icon-search"></i>
                        </a>
                    </form>

                    <!-- Динамические ссылки (редиректы и кнопки) -->
                    <a class="btn-green header__bonus" href="<?php echo esc_url( home_url( '/win-b-line-r/' ) ); ?>" rel="nofollow noopener" target="_blank">Фрибет 10 000 ₽</a>
                    <a class="btn-red header__entry" href="#">Вход</a>
                    <button class="btn-red icon-burger header__open-menu" type="button" aria-label="open-menu"></button>
                </div>
            </div>
        </div>

        <!-- Полноэкранное мобильное/всплывающее меню -->
        <div class="header__full-menu expand-menu">
            <div class="expand-menu__box menu">
                <div class="expand-menu__header">
                    <span>Меню</span>
                    <button class="expand-menu__close" type="button">
                        <i class="icon-close"></i>
                    </button>
                </div>
                <?php
                // Вывод динамического меню для мобильных устройств
                wp_nav_menu( array(
                    'theme_location' => 'main-menu', // Должно быть зарегистрировано в functions.php
                    'container'      => false,
                    'menu_class'     => 'expand-menu__menu',
                    'fallback_cb'    => '__return_false'
                ) );
                ?>
            </div>
        </div>
    </header>

    <div class="big-container">
        <div class="big-container__row">
            <?php get_template_part( 'template-parts/content-left'); ?>
			<div class="big-container__right-column">
				<main class="main">
                    <div class="main__row">
                        <div class="main__content">
