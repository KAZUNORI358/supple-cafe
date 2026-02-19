<!-- instagram -->
<?php get_template_part('template/instagram'); ?>
<!-- end instagram -->

</main>

<!-- footer -->
<footer class="footer">
    <div class="l-container">
        <div class="footer-logo">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/logo-white.svg" width="200" height="26" alt="supple" loading="lazy" />
            </a>
        </div>

        <nav class="footer-shop-nav">
            <ul class="footer-shop-list">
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
                        <li class="footer-shop-item"><?php the_title(); ?></li>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <li class="footer-shop-item">準備中です。</li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="footer-company-info">
            <span>株式会社 SUPPLE</span>
            <span>〒123-4567 東京都渋谷区ABC</span>
        </div>

        <small class="footer-copyright">&copy; 2024 SUPPLE</small>
    </div>
</footer>
<!-- end footer -->
<?php wp_footer(); ?>
</body>

</html>