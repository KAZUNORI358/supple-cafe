<?php

/**
 * アイキャッチ表示
 */
add_theme_support('post-thumbnails');


/**
 * ブロックエディタにCSS適応
 */
function my_editor_suport()
{
    add_theme_support('editor-styles');
    add_editor_style('css/editor-style.css');
}
add_action('after_setup_theme', 'my_editor_suport');


/**
 * メニュー
 */
function my_nav_menus()
{
    register_nav_menus(
        array(
            'header-menu' => 'ヘッダーメニュー',
        )
    );
}
add_action('after_setup_theme', 'my_nav_menus');


/**
 * カスタム投稿「menu」と「shoplist」の個別詳細ページを404へ飛ばす
 */
function my_redirect_single_menu_to_404()
{
    // カスタム投稿「menu」と「shoplist」の個別詳細ページ(is_singular)である場合
    if (is_singular('menu') || is_singular('shoplist')) {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        nocache_headers();

        // 404テンプレートを読み込む
        include(get_query_template('404'));
        exit;
    }
}
add_action('template_redirect', 'my_redirect_single_menu_to_404');


/**
 * 店舗検索（shoplist）のキーワードとエリアをAND検索にする
 */
function my_shoplist_search_filter($query)
{
    if (! is_admin() && $query->is_main_query() && $query->is_search()) {

        // 投稿タイプが shoplist の時だけ動作させる
        $post_type = isset($_GET['post_type']) ? sanitize_text_field($_GET['post_type']) : '';

        if ($post_type === 'shoplist' && isset($_GET['area']) && $_GET['area'] !== '') {
            $tax_query = [
                [
                    // カスタムタクソノミーのスラッグを指定
                    'taxonomy' => 'shoplist_aria',
                    'field'    => 'slug',
                    'terms'    => sanitize_text_field($_GET['area']),
                    'operator' => 'IN',
                ],
            ];
            $query->set('tax_query', $tax_query);
        }
    }
}
add_action('pre_get_posts', 'my_shoplist_search_filter');


/**
 * セキュリティ対策
 * 参考記事：https://baigie.me/officialblog/2020/01/28/wordpress-security/
 */
remove_action('wp_head', 'wp_generator'); // WordPressのバージョン
remove_action('wp_head', 'wp_shortlink_wp_head'); // 短縮URLのlink
remove_action('wp_head', 'wlwmanifest_link'); // ブログエディターのマニフェストファイル
remove_action('wp_head', 'rsd_link'); // 外部から編集するためのAPI
remove_action('wp_head', 'feed_links_extra', 3); // フィードへのリンク
remove_action('wp_head', 'print_emoji_detection_script', 7); // 絵文字に関するJavaScript
remove_action('wp_head', 'rel_canonical'); // カノニカル
remove_action('wp_print_styles', 'print_emoji_styles'); // 絵文字に関するCSS
remove_action('admin_print_scripts', 'print_emoji_detection_script'); // 絵文字に関するJavaScript
remove_action('admin_print_styles', 'print_emoji_styles'); // 絵文字に関するCSS