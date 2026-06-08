<?php
$author_id = $args['author_id'] ?? false;
if ( $author_id ) : 
    $author_link = get_author_posts_url( $author_id );
    $author_name = get_the_author_meta( 'display_name', $author_id );
    $author_avatar_url = get_avatar_url( $author_id, array( 'size' => 136 ) );
?>

<a href="<?php echo esc_url( $author_link ); ?>" class="block-author section-page">
    <?php if ( $author_avatar_url ) : ?>
        <img src="<?php echo esc_url( $author_avatar_url ); ?>" 
             data-src="<?php echo esc_url( $author_avatar_url ); ?>" 
             width="136" 
             height="136" 
             alt="<?php echo esc_attr( $author_name ); ?>" 
             loading="lazy" 
             class="block-author-avatar">
    <?php else : ?>
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/default-avatar.png" width="136" height="136" alt="avatar" class="block-author-avatar">
    <?php endif; ?>

    <p class="block-author-name icon-checkmarker"><?php echo esc_html( $author_name ); ?></p>
    <p class="block-author-anchor bg-green">Автор</p>
    <span class="block-author-button btn-red">Страница автора</span>
</a>

<?php endif; ?>
