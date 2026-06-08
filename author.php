<?php
get_header();

$author_id = get_queried_object_id();
if ( $author_id ) :
	$author_name = get_the_author_meta( 'display_name', $author_id );
	$categories = get_the_terms( $author_id, 'sport_category' );
	$tips = get_posts([
		'author'         => $author_id,
		'post_type'      => 'tips',
		'posts_per_page' => 9,
		'post_status'    => 'publish'
	]);
	$articles = get_posts([
		'author'         => $author_id,
		'post_type'      => 'post',
		'posts_per_page' => 9,
		'post_status'    => 'publish'
	]);

	get_template_part( 'template-parts/content-author', null, [
		'author_id' => $author_id,
		'title' => $author_name,
		'categories' => $categories
	]);
	get_template_part( 'template-parts/content-author-statistica', null, [
		'author_id' => $author_id
	]);
	get_template_part( 'template-parts/block-tips', null, [
		'title' => $author_name . ' - последние прогнозы',
		'tips' => $tips
	]);
	get_template_part( 'template-parts/block-articles', null, [
		'title' => $author_name . ' - последние статьи',
		'articles' => $articles
	]);

else :
	get_template_part( 'template-parts/content', '404' );

endif;

get_footer();