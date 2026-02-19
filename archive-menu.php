<?php get_header(); ?>

<!-- page-kv -->
<div class="c-page-kv c-page-kv--menu">
    <div class="l-container-l">
        <h1 class="c-title-level1 c-title-level1--white">menu</h1>
    </div>
</div>
<!-- end page-kv -->

<!-- menu -->
<div class="u-ptb">
    <div class="l-container-s">
        <p class="menu-head-text">使用しているコーヒー豆を紹介します</p>
        <p class="menu-head-text02"><span>SUPPLEでは上質なコーヒー豆を</span><span>世界中から直接輸入しています。</span></p>

        <div class="u-mt">
            <div class="menu-list">
                <?php if (have_posts()) : ?>
                    <?php
                    $drip_posts = [];
                    $espresso_posts = [];
                    while (have_posts()) {
                        the_post();
                        if (has_term('drip', 'menu_category')) {
                            $drip_posts[] = $post;
                        } else if (has_term('espresso', 'menu_category')) {
                            $espresso_posts[] = $post;
                        }
                    }
                    ?>

                    <?php if (!empty($drip_posts)) : ?>
                        <h3 class="menu-title">drip</h3>
                        <?php foreach ($drip_posts as $post) : ?>
                            <?php setup_postdata($post); ?>
                            <section class="menu-item">
                                <div class="menu-item-img">
                                    <?php the_post_thumbnail('medium'); ?>
                                </div>

                                <div class="menu-item-info">
                                    <h2 class="menu-item-name"><?php the_title(); ?></h2>
                                    <p class="menu-item-price">
                                        <?php
                                        echo esc_html(get_field('price')) . '円'; ?>
                                    </p>
                                    <p class="menu-item-description"><?php the_content(); ?></p>
                                </div>
                            </section>
                        <?php endforeach; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php endif; ?>

                    <?php if (!empty($espresso_posts)) : ?>
                        <h3 class="menu-title">espresso</h3>
                        <?php foreach ($espresso_posts as $post) : ?>
                            <?php setup_postdata($post); ?>
                            <section class="menu-item">
                                <div class="menu-item-img">
                                    <?php the_post_thumbnail('medium'); ?>
                                </div>

                                <div class="menu-item-info">
                                    <h2 class="menu-item-name"><?php the_title(); ?></h2>
                                    <p class="menu-item-price">
                                        <?php echo esc_html(get_field('price')) . '円'; ?>
                                    </p>
                                    <p class="menu-item-description">
                                        <?php the_content(); ?>
                                    </p>
                                </div>
                            </section>
                        <?php endforeach; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php endif; ?>
                <?php else : ?>
                    <p>メニューがありません。</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<!-- end menu -->
<?php get_footer(); ?>