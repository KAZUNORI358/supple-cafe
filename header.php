<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="format-detection" content="telephone=no" />

    <!-- favicon/webclipicon -->
    <link rel="shortcut icon" href="<?php echo esc_url(get_template_directory_uri()); ?>/favicon.ico" />
    <link rel="apple-touch-icon" href="<?php echo esc_url(get_template_directory_uri()); ?>/webclip.png" />

    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Noto+Sans+JP&display=swap" rel="stylesheet" />

    <!-- css -->
    <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri()); ?>/css/style.css" />

    <!-- js -->
    <script src="<?php echo esc_url(get_template_directory_uri()); ?>/js/main.js" defer></script>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <!-- header -->
    <header class="header">
        <?php
        $is_top = is_front_page() ? 'h1' : 'div'; ?>
        <<?php echo esc_attr($is_top); ?> class="header-logo">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/logo.svg" width="200" height="26" alt="supple" loading="lazy" />
            </a>
        </<?php echo esc_attr($is_top); ?>>


        <a href="<?php echo esc_url('https://www.google.com/'); ?>" class="header-onlineshop" target="_blank" rel="noopener noreferrer">online shop</a>

        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'header-menu',
                'container'      => 'nav', // メニューを囲む要素
                'container_class' => 'header-nav', // メニューを囲む要素のクラス
                'menu_class' => 'header-list', // メニューのクラス
                'fallback_cb' => false, // メニューがない場合何も出さない
            )
        );
        ?>

    </header>
    <!-- end header -->
    <main>