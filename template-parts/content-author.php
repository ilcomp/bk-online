<?php
$author_id = $args['author_id'] ?? false;
$title = $args['title'] ?? '';
$categories = $args['categories'] ?? [];
?>
<section class="section-author section-page">
    <div class="section-author-header">
        <h1 class="section__caption"><?php echo $title ?> <i class="icon-checkmarker"></i></h1>

        <?php
        if ( ! empty( $categories ) ) : ?>
            <ul class="section-author-categories">
                <?php foreach ( $categories as $category ) :
                    $sport_name = $category->name;
                    $sport_key = get_field( 'sport_key', 'term_' . $category->term_id );
                ?>
                    <li>
                        <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
                            <i class="icon-<?php echo esc_attr( $sport_key ); ?>"></i> 
                            <?php echo esc_html( $sport_name ); ?>
                        </a>
                    </li>
                <?php endforeach;  ?>
            </ul>
        <?php endif; ?>
    </div>

    <?php
    $avatar_url = get_avatar_url( $author_id, array( 'size' => 240 ) );
    if ( $avatar_url ) : ?>
        <img src="<?php echo esc_url( $avatar_url ); ?>" width="240" height="240" alt="<?php echo esc_attr( $author_name ); ?>" class="section-author-avatar">
    <?php endif; ?>

    <div class="section-author-description">
        <dl class="section-author-personality">
            <?php
            $age = get_the_author_meta( 'author_age', $author_id ); 
            $country = get_the_author_meta( 'author_country', $author_id ); 
            
            if ( $age ) : ?>
                <dt>Возраст</dt>
                <dd><?php echo esc_html( $age ); ?></dd>
            <?php endif; ?>
            
            <?php if ( $country ) : ?>
                <dt>Страна</dt>
                <dd><?php echo esc_html( $country ); ?></dd>
            <?php endif; ?>
        </dl>

        <h2 class="section__caption">О себе</h2>
        <?php echo wpautop( wp_kses_post( get_the_author_meta( 'description', $author_id ) ) ); ?>

        <?php 
        $socials = [
            'vk'       => get_the_author_meta( 'author_vk', $author_id ),
            // 'telegram' => get_the_author_meta( 'author_telegram', $author_id ),
            'youtube'  => get_the_author_meta( 'author_youtube', $author_id ),
        ];
        $socials = array_filter( $socials );
        if ( ! empty( $socials ) ) : ?>
            <ul class="section-author-social">
                <?php foreach ( $socials as $class => $url ) : ?>
                    <li>
                        <a title="<?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="nofollow"><i class="icon-<?php echo esc_attr( $class ); ?>"></i></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>
