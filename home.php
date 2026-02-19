<?php get_header(); ?>

<!-- page-kv -->
<div class="c-page-kv c-page-kv--blog">
    <div class="l-container-l">
        <h1 class="c-title-level1 c-title-level1--white">blog & news</h1>
    </div>
</div>
<!-- end page-kv -->

<!-- blog -->
<div class="u-ptb">
    <div class="l-container">
        <?php if (have_posts()) : ?>
            <div class="c-posts c-posts--col3">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="c-post">
                        <a href="<?php the_permalink(); ?>" class="c-post-thumbnail">
                            <img width="600" height="369" src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>" alt="<?php the_title(); ?>" loading="lazy" />
                        </a>
                        <div class="c-post-date">
                            <time datetime="<?php the_time('Y-m-d'); ?>" class="c-date"><?php the_time('Y/m/d'); ?></time>
                        </div>
                        <h2 class="c-post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p>記事がありません。</p>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
            </div>
    </div>
    <!-- pagination -->
    <?php
    the_posts_pagination(
        array(
            'mid_size'           => 1,
            'prev_text'          => '<',
            'next_text'          => '>',
            'screen_reader_text' => '…',
        )
    );
    ?>
</div>

<!-- end pagination -->
<!-- end blog -->
<?php get_footer(); ?>

<!-- <nav class="c-pagination">
    <a href="index.html" class="c-pagination-item c-pagination-item--prev"><span class="u-visually-hidden">前のページ</span></a>
    <a href="index.html" class="c-pagination-item">1<span class="u-visually-hidden">ページ目</span></a>
    <span class="c-pagination-item is-pagination-active"><span class="u-visually-hidden">現在のページ：</span>2<span class="u-visually-hidden">ページ目</span></span>
    <span class="c-pagination-item">…</span>
    <a href="index.html" class="c-pagination-item">10<span class="u-visually-hidden">ページ目</span></a>
    <a href="index.html" class="c-pagination-item c-pagination-item--next"><span class="u-visually-hidden">次のページ</span></a>
</nav> -->