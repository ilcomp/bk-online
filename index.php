<?php
get_header();

global $post;
get_template_part( 'template-parts/content-tip-test');
get_template_part( 'template-parts/block-author', null, [
    'author_id' => $post->post_author
]);
 
get_footer();