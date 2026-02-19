<?php get_header(); ?>

<!-- top-kv -->
<div class="top-kv"></div>
<!-- end top-kv -->

<!-- top-concept -->
<section class="top-concept u-ptb">
    <div class="l-container-s">
        <h2 class="c-title-level2 c-title-level2--center">concept</h2>

        <div class="u-mt">
            <div class="top-concept-img">
                <img width="1920" height="954" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/pic-top-concept.jpg" alt="" loading="lazy" />
            </div>

            <p class="top-concept-text u-mt">一杯一杯まごころをこめて調製し、新鮮な香りと豊かな 風味のコーヒーを提供します。</p>

            <p class="top-concept-text02"><span>親譲りの無鉄砲で小供の時から損ばかりしている。</span><span>小学校に居る時分学校の二階から飛び降りて一週間ほど腰を抜かした事がある。</span><span>なぜそんな無闇をしたと聞く人があるかも知れぬ。</span></p>

            <div class="u-mt">
                <a href="<?php echo esc_url(home_url('/concept')); ?>" class="c-button c-button--center">more</a>
            </div>
        </div>
    </div>
</section>
<!-- end top-concept -->

<!-- top-menu -->
<section class="top-menu u-ptb">
    <div class="l-container">
        <div class="top-menu-inner">
            <h2 class="c-title-level2 c-title-level2--white c-title-level2--center">menu</h2>

            <div class="top-menu-body u-mt">
                <section class="top-menu-block">
                    <h3 class="top-menu-list-title">drip</h3>
                    <ul class="top-menu-list">
                        <!-- ドリップメニューのみサブループを回す。リストに表示する。 -->
                        <?php
                        $drip_query = [
                            'post_type' => 'menu',
                            'posts_per_page' => -1,
                            'tax_query' => [
                                [
                                    'taxonomy' => 'menu_category',
                                    'field' => 'slug',
                                    'terms' => 'drip',
                                ],
                            ],
                        ];
                        $drip_query = new WP_Query($drip_query); ?>

                        <?php if ($drip_query->have_posts()) :
                            while ($drip_query->have_posts()) : $drip_query->the_post();
                        ?>

                                <li class="top-menu-item">
                                    <span class="top-menu-item-name"><?php the_title(); ?></span>
                                    <span class="top-menu-item-price">¥<?php echo esc_html(get_field('price')); ?></span>
                                </li>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php else : ?>
                            <li class="top-menu-item">
                                <span class="top-menu-item-name">準備中です。</span>
                            </li>
                        <?php endif; ?>

                    </ul>
                </section>

                <section class="top-menu-block">
                    <h3 class="top-menu-list-title">espresso</h3>
                    <ul class="top-menu-list">
                        <!-- エスプレッソメニューのみサブループを回す。リストに表示する。 -->
                        <?php
                        $espresso_query = [
                            'post_type' => 'menu',
                            'posts_per_page' => -1,
                            'tax_query' => [
                                [
                                    'taxonomy' => 'menu_category',
                                    'field' => 'slug',
                                    'terms' => 'espresso',
                                ],
                            ],
                        ];
                        $espresso_query = new WP_Query($espresso_query);
                        ?>

                        <?php if ($espresso_query->have_posts()) :
                            while ($espresso_query->have_posts()) : $espresso_query->the_post();
                        ?>
                                <li class="top-menu-item">
                                    <span class="top-menu-item-name"><?php the_title(); ?></span>
                                    <span class="top-menu-item-price">¥<?php echo esc_html(get_field('price')); ?></span>
                                </li>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php else : ?>
                            <li class="top-menu-item">
                                <span class="top-menu-item-name">準備中です。</span>
                            </li>
                        <?php endif; ?>
                    </ul>

                </section>
            </div>

            <div class="u-mt">
                <a href="<?php echo esc_url(home_url('/menu')); ?>" class="c-button c-button--white c-button--center">more</a>
            </div>
        </div>
    </div>
</section>
<!-- end top-menu -->

<!-- top-shoplist -->
<section class="top-shoplist u-ptb">
    <div class="l-container-s">
        <h2 class="c-title-level2 c-title-level2--center">shop list</h2>
        <p class="top-shoplist-copy"><span>首都圏を中心に6店舗展開しています。</span><span>お近くの店舗でお待ちしています。</span></p>

        <div class="u-mt">
            <ul class="top-shoplist-list">
                <?php
                $args = [
                    'post_type' => 'shoplist',
                    'posts_per_page' => -1,
                ];
                $query = new WP_Query($args);
                ?>
                <?php if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();
                ?>
                        <li class="top-shoplist-item"><?php the_title(); ?></li>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <li class="top-shoplist-item">準備中です。</li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="u-mt">
            <a href="<?php echo esc_url(home_url('/shoplist')); ?>" class="c-button c-button--center">more</a>
        </div>
    </div>
</section>
<!-- end top-shoplist -->

<!-- top-blog -->
<div class="top-blog">
    <section class="u-ptb">
        <div class="l-container-s">
            <h2 class="c-title-level2 c-title-level2--center">blog & news</h2>

            <div class="u-mt">
                <div class="c-posts c-posts--col3">
                    <?php
                    $args = array(
                        'post_type' => 'post',
                        'posts_per_page' => 3,
                    );
                    $query = new WP_Query($args);
                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>
                            <article class="c-post">
                                <a href="<?php echo esc_url(get_permalink()); ?>" class="c-post-thumbnail">
                                    <img width="600" height="369" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/thumb-post.jpg" alt="〇〇の写真。" loading="lazy" />
                                </a>
                                <div class="c-post-date">
                                    <time datetime="<?php the_time('Y-m-d'); ?>" class="c-date"><?php the_time('Y/m/d'); ?></time>
                                </div>
                                <h3 class="c-post-title">
                                    <a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a>
                                </h3>
                            </article>
                    <?php endwhile;
                    endif;
                    wp_reset_postdata(); ?>
                </div>
            </div>

            <div class="u-mt">
                <a href="<?php echo esc_url(get_post_type_archive_link('post')); ?>" class="c-button c-button--center">more</a>
            </div>
        </div>
    </section>
</div>
<!-- end top-blog -->


<?php get_footer(); ?>