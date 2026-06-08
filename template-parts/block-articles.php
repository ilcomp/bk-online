<?php 
$articles = $args['articles'] ?? false;
$title = $args['title'] ?? '';
if ( ! empty( $articles ) && is_array( $articles ) ) : ?>
    <h2 class="section__caption"><?php echo esc_html( $title ); ?></h2>
    <div class="articles-list">
        <?php foreach ( $articles as $post ) : setup_postdata( $post ); ?>
            <a href="<?php the_permalink(); ?>" class="articles-item">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( array( 480, 270 ), array( 'class' => 'articles-item-image', 'alt' => get_the_title() ) ); ?>
                <?php else : ?>
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/icon.png" width="480" height="270" class="articles-item-image" alt="Нет изображения">
                <?php endif; ?>

                <div class="articles-item-content">
                    <?php 
                    $categories = get_the_category();
                    if ( ! empty( $categories ) ) : ?>
                        <p class="articles-item-category"><?php echo esc_html( $categories[0]->name ); ?></p>
                    <?php endif; ?>

                    <p class="articles-item-title">
                        <?php echo esc_html(get_the_title()); ?>
                    </p>

                    <span class="articles-item-button btn-red" aria-hidden="true">Подробнее</span>
                </div>
            </a>
        <?php endforeach; wp_reset_postdata(); ?>
    </div>
<?php endif; ?>