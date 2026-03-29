<?php while ( amp_loop('start') ) : ?>
<?php
    $video_id  = get_the_ID();
    $duration  = function_exists('tubesite_get_video_duration') ? tubesite_get_video_duration( $video_id ) : get_post_meta( $video_id, '_video_duration', true );
    $views     = function_exists('tubesite_get_video_views')    ? tubesite_get_video_views( $video_id )    : absint( get_post_meta( $video_id, '_video_views', true ) );
    $likes     = function_exists('tubesite_get_video_likes')    ? tubesite_get_video_likes( $video_id )    : absint( get_post_meta( $video_id, '_video_likes', true ) );
    $permalink = get_permalink();
    $title     = get_the_title();

    $views_fmt = function_exists('tubesite_format_number') ? tubesite_format_number( $views ) : ( $views >= 1000 ? round( $views / 1000, 1 ) . 'K' : $views );
    $date_fmt  = function_exists('tubesite_time_ago') ? tubesite_time_ago( get_the_time('U') ) : get_the_date('d.m.Y');

    $has_thumb = ampforwp_has_post_thumbnail();
    $thumb_url = $has_thumb ? ampforwp_get_post_thumbnail('url', 'medium') : '';
    $thumb_w   = $has_thumb ? (int) ampforwp_get_post_thumbnail('width', 'medium') : 320;
    $thumb_h   = $has_thumb ? (int) ampforwp_get_post_thumbnail('height', 'medium') : 180;
    if ( ! $thumb_w ) $thumb_w = 320;
    if ( ! $thumb_h ) $thumb_h = 180;

    $cats     = get_the_terms( $video_id, 'video_category' );
    if ( ! $cats || is_wp_error($cats) ) $cats = get_the_category();
    $cat_html = '';
    if ( $cats && ! is_wp_error($cats) ) {
        $first    = reset($cats);
        $cat_link = get_term_link($first);
        if ( ! is_wp_error($cat_link) ) {
            $cat_html = '<a href="' . esc_url($cat_link) . '" class="vc-category">' . esc_html($first->name) . '</a>';
        }
    }
?>
<div class="vc-wrap">
    <a href="<?php echo esc_url($permalink); ?>" class="vc-thumb-link" title="<?php echo esc_attr($title); ?>">
        <?php if ( $has_thumb && $thumb_url ) : ?>
            <amp-img
                src="<?php echo esc_url($thumb_url); ?>"
                width="16"
                height="9"
                layout="fill"
                alt="<?php echo esc_attr($title); ?>"
            ><noscript><img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>" style="width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;"></noscript></amp-img>
        <?php else : ?>
            <div class="vc-no-thumb"><span>&#9654;</span></div>
        <?php endif; ?>

        <?php if ( $duration ) : ?>
            <span class="vc-duration"><?php echo esc_html($duration); ?></span>
        <?php endif; ?>

        <span class="vc-play-icon" aria-hidden="true">&#9654;</span>
    </a>

    <div class="vc-info">
        <?php if ( $cat_html ) : ?>
            <div class="vc-cat"><?php echo $cat_html; ?></div>
        <?php endif; ?>

        <h2 class="vc-title">
            <a href="<?php echo esc_url($permalink); ?>" title="<?php echo esc_attr($title); ?>"><?php echo esc_html($title); ?></a>
        </h2>

        <div class="vc-meta">
            <?php if ( $views > 0 ) : ?>
                <span class="vc-views">&#128065; <?php echo esc_html($views_fmt); ?></span>
            <?php endif; ?>
            <?php if ( $likes > 0 ) : ?>
                <span class="vc-likes">&#10084; <?php echo esc_html( function_exists('tubesite_format_number') ? tubesite_format_number($likes) : $likes ); ?></span>
            <?php endif; ?>
            <span class="vc-date">&#128197; <?php echo esc_html($date_fmt); ?></span>
        </div>
    </div>
</div>
<?php endwhile; amp_loop('end'); ?>
<?php amp_pagination(); ?>
