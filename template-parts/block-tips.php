<?php
$tips = $args['tips'] ?? false;
$title = $args['title'] ?? '';
if ( ! empty( $tips ) && is_array( $tips ) ) : ?>
    <h2 class="section__caption"><?php echo esc_html( $title ); ?></h2>
    <div class="tips-list">
        <?php 
        $default_img = get_template_directory_uri() . '/img/icon.png';
        $default_img_alt = 'Нет изображения';

        foreach ( $tips as $post ) : setup_postdata( $post );
            $post_id = get_the_ID();

            $terms = get_the_terms( $post_id, 'sport_category' );
            if ( $terms && ! is_wp_error( $terms ) ) {
                $current_term = current( $terms );
                $sport_name = $current_term->name;
                $sport_key = get_field( 'sport_key', 'term_' . $current_term->term_id );
            } else {
                $sport_name = false;
            }

            $home_team_logo = get_post_meta( $post_id, 'home_team_logo', true ) ?: $default_img;
            $home_team_name = get_post_meta( $post_id, 'home_team', true );
            $away_team_logo = get_post_meta( $post_id, 'away_team_logo', true ) ?: $default_img;
            $away_team_name = get_post_meta( $post_id, 'away_team', true );
            
            $league_logo = get_post_meta( $post_id, 'league_logo', true );
            $league_name = get_post_meta( $post_id, 'league_name', true );
        ?>
            <a href="<?php the_permalink(); ?>" class="tips-item">
                <p class="tips-item-head">
                    <?php if ( $sport_name ) : ?>
                        <span class="tips-item-category"><i class="icon-<?php echo $sport_key; ?>"></i><?php echo esc_html( $sport_name ); ?></span>
                    <?php endif; ?>

                    <?php if ( $league_name ) : ?>
                        <span class="tips-item-league">
                            <?php if ( $league_logo ) : ?>
                                <img src="<?php echo esc_url( $league_logo ); ?>" width="13" height="13" loading="lazy" alt="Лого <?php echo esc_attr( $league_name ); ?>">
                            <?php endif; ?>
                            <?php echo esc_html( $league_name ); ?>
                        </span>
                    <?php endif; ?>
                </p>
                
                <p class="tips-item-team-home">
                    <img src="<?php echo esc_url( $home_team_logo ); ?>" width="35" height="35" alt="Лого <?php echo esc_attr( $home_team_name ); ?>">
                    <?php echo esc_html( $home_team_name ); ?>
                </p>
                
                <p class="tips-item-datetime">
                    <time class="tips-item-date" datetime="<?php echo get_the_date( 'c' ); ?>">
                        <?php echo get_the_date( 'd F' ); ?>
                    </time>
                    <time class="tips-item-time" datetime="<?php echo get_the_time( 'c' ); ?>">
                        <?php echo get_the_time( 'H:i' ); ?>
                    </time>
                </p>
                
                <p class="tips-item-team-away">
                    <img src="<?php echo esc_url( $away_team_logo ); ?>" width="35" height="35" alt="Лого <?php echo esc_attr( $away_team_name ); ?>">
                    <?php echo esc_html( $away_team_name ); ?>
                </p>
                
                <span class="tips-item-button btn-red">Читать прогноз</span>
            </a>
            
        <?php endforeach; wp_reset_postdata(); ?>
    </div>
<?php endif; ?>
