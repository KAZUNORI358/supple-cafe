<?php get_header(); ?>

<!-- page-kv -->
<div class="c-page-kv c-page-kv--shoplist">
    <div class="l-container-l">
        <h1 class="c-title-level1 c-title-level1--white">shoplist</h1>
    </div>
</div>
<!-- end page-kv -->

<!-- shoplist -->
<div class="u-ptb">
    <div class="l-container-l">

        <!-- 検索フォーム -->
        <?php get_template_part('template/search-form'); ?>
        <!-- end 検索フォーム -->

        <!-- 店舗一覧 -->
        <div class="shoplist-list">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <section class="shoplist-item">
                        <div class="shoplist-item-img">
                            <?php the_post_thumbnail('medium'); ?>
                        </div>

                        <div class="shoplist-item-info">
                            <h2 class="shoplist-item-name"><?php the_title(); ?></h2>

                            <p class="shoplist-item-adress"><?php the_field('address'); ?></p>
                            <p class="shoplist-item-tel"><?php the_field('tel'); ?></p>

                            <ul class="shoplist-item-detail">
                                <li class="shoplist-item-detail-item">営業時間／<?php the_field('open-hours'); ?> - <?php the_field('close-hours'); ?></li>
                                <li class="shoplist-item-detail-item">席数／<?php the_field('seats'); ?></li>
                                <li class="shoplist-item-detail-item">喫煙／<?php echo get_field('smoking') ? '可' : '不可'; ?></li>
                            </ul>
                        </div>
                    </section>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <p>検索条件にヒットする店舗はありません。</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- end shoplist -->
<?php get_footer(); ?>