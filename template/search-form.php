<div class="shoplist-search-title">店舗検索</div>

<form class="shoplist-search-form" action="<?php echo esc_url(home_url('/shoplist')); ?>" method="get">
    <input type="hidden" name="post_type" value="shoplist">
    <input type="text" name="s" placeholder="検索" value="<?php echo get_search_query(); ?>">
    <select name="area">
        <option value="">
            <?php echo esc_html('---'); ?>
        </option>

        <?php
        $areas = get_terms([
            // カスタムタクソノミーのスラッグを指定
            'taxonomy' => 'shoplist_aria',
            // trueにすると空のターム(エリア)は表示されない
            // falseにすると空のターム(エリア)も表示される
            'hide_empty' => false,
        ]); ?>

        <?php foreach ($areas as $area): ?>

            <?php
            $is_selected = isset($_GET['area']) && $_GET['area'] === $area->slug;
            ?>
            <option value="<?php echo esc_attr($area->slug); ?>"
                <?php selected($is_selected, true); ?>>
                <?php echo esc_html($area->name); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="shoplist-search-form-submit" type="submit">検索</button>
</form>