<!-- Левая колонка с основным сайдбар-меню -->
<div class="big-container__left-column">
    <div class="big-container__left-column_inner">
        <nav class="menu">
            <div class="menu__caption">Меню</div>
            <?php
            // Вывод основного меню в сайдбаре
            wp_nav_menu( array(
                'theme_location' => 'main-menu', // Идентификатор меню
                'container'      => false,
                'menu_id'        => 'menu-menyu-1',
                'menu_class'     => 'menu__list',
                // Этот параметр автоматически добавит класс 'menu__link' к тегам <a>
                'before'         => '',
                'after'          => '',
                'link_before'    => '',
                'link_after'     => '',
            ) );
            ?>
        </nav>
    </div>
</div>